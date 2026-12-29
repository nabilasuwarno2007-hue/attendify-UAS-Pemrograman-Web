
<?php

require_once 'app/config/GoogleAuth.php';
require_once 'app/config/Database.php';

class GoogleAuthController
{
    public function login()
    {
        $google = new GoogleAuth();
        $client = $google->client();

        $_SESSION['google_oauth_state'] = bin2hex(random_bytes(16));
        $client->setState($_SESSION['google_oauth_state']);

        header('Location: ' . $client->createAuthUrl());
        exit;
    }

    public function callback()
    {
        if (
            empty($_GET['state']) ||
            empty($_SESSION['google_oauth_state']) ||
            !hash_equals($_SESSION['google_oauth_state'], $_GET['state'])
        ) {
            unset($_SESSION['google_oauth_state']);
            die('Permintaan login tidak valid.');
        }

        unset($_SESSION['google_oauth_state']);

        if (empty($_GET['code'])) {
            die('Login Google dibatalkan.');
        }

        $google = new GoogleAuth();
        $client = $google->client();

        $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

        if (isset($token['error'])) {
            die('Login Google gagal.');
        }

        $payload = $client->verifyIdToken($token['id_token']);

        if (!$payload || empty($payload['email_verified'])) {
            die('Email Google belum terverifikasi.');
        }

        $email = $payload['email'];

        $database = new Database();
        $conn = $database->connect();

        $query = $conn->prepare(
            "SELECT * FROM users
             WHERE email = :email AND role = 'student'
             LIMIT 1"
        );

        $query->execute(['email' => $email]);
        $user = $query->fetch();

        if (!$user) {
            die('Email Google belum terdaftar di Attendify.');
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['class_id'] = $user['class_id'];

        header('Location: /attendify/student/dashboard');
        exit;
    }
}
