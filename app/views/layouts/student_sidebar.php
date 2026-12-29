
<?php
/** @var string $activePage */
?>

<aside class="student-sidebar">

    <div class="sidebar-brand">
        <div class="sidebar-logo">
            <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                <path d="M4 23L32 10L60 23L32 36L4 23Z" fill="#1e40af"/>
                <path d="M17 30V42C17 42 24 49 32 49C40 49 47 42 47 42V30L32 37L17 30Z" fill="#2563eb"/>
                <path d="M58 24V43" stroke="#1e40af" stroke-width="3" stroke-linecap="round"/>
                <circle cx="58" cy="46" r="3" fill="#f59e0b"/>
            </svg>
        </div>
        <h2>Attendify</h2>
        <p>Student Portal</p>
    </div>

    <div class="sidebar-menu">
        <p class="sidebar-heading">MENU UTAMA</p>

        <a href="/attendify/student/dashboard"
           class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="3" width="8" height="8" rx="2"/>
                    <rect x="14" y="3" width="7" height="5" rx="2"/>
                    <rect x="14" y="11" width="7" height="10" rx="2"/>
                    <rect x="3" y="14" width="8" height="7" rx="2"/>
                </svg>
            </span>
            <span>Dashboard</span>
        </a>

        <a href="/attendify/student/classroom"
           class="<?= $activePage === 'classroom' ? 'active' : '' ?>">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M3 21V7L12 3L21 7V21"/>
                    <path d="M3 10H21M8 21V15H16V21"/>
                    <path d="M8 7H8.01M12 7H12.01M16 7H16.01"/>
                </svg>
            </span>
            <span>Ruang Kelas</span>
        </a>

        <a href="/attendify/student/schedules"
           class="<?= $activePage === 'schedules' ? 'active' : '' ?>">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="5" width="18" height="16" rx="3"/>
                    <path d="M7 3V7M17 3V7M3 10H21"/>
                    <path d="M8 14H8.01M12 14H12.01M16 14H16.01"/>
                </svg>
            </span>
            <span>Jadwal Kuliah</span>
        </a>

        <a href="/attendify/student/attendance"
           class="<?= $activePage === 'attendance' ? 'active' : '' ?>">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M8 3H16L20 7V20H4V3H8Z"/>
                    <path d="M8 12L11 15L17 9"/>
                    <path d="M8 7H12"/>
                </svg>
            </span>
            <span>Absensi</span>
        </a>

        <a href="/attendify/student/profile"
           class="<?= $activePage === 'profile' ? 'active' : '' ?>">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21C4 16.6 7.6 14 12 14C16.4 14 20 16.6 20 21"/>
                </svg>
            </span>
            <span>Profil Saya</span>
        </a>
    </div>

</aside>
