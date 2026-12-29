<?php

require_once __DIR__ . '/../../vendor/autoload.php';

class GoogleAuth
{
    public function client()
    {
        $config = require __DIR__ . '/google.local.php';

        $client = new Google\Client();

        $client->setClientId($config['client_id']);
        $client->setClientSecret($config['client_secret']);

        $redirectUri = ($_SERVER['HTTP_HOST'] === 'localhost')
            ? 'http://localhost/attendify/google/callback'
            : 'https://attendify-upb.rf.gd/attendify/google/callback';

        $client->setRedirectUri($redirectUri);

        $client->addScope('openid');
        $client->addScope('email');
        $client->addScope('profile');

        $client->setAccessType('online');

        return $client;
    }
}


