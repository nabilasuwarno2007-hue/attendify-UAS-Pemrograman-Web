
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
        <div>
            <h2>Attendify</h2>
            <p>Admin Portal</p>
        </div>
    </div>

    
<div class="sidebar-menu">
    <p class="sidebar-heading">MENU UTAMA</p>

    <a href="/attendify/dashboard"
       class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">
        <span class="sidebar-icon">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="5" rx="2"/><rect x="13" y="10" width="8" height="11" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/></svg>
        </span>
        Dashboard
    </a>

    <a href="/attendify/students"
       class="<?= $activePage === 'students' ? 'active' : '' ?>">
        <span class="sidebar-icon">
            <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </span>
        Data Mahasiswa
    </a>

    <a href="/attendify/classes"
       class="<?= $activePage === 'classes' ? 'active' : '' ?>">
        <span class="sidebar-icon">
            <svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/><path d="M9 9h.01M15 9h.01"/></svg>
        </span>
        Data Kelas
    </a>

    <a href="/attendify/courses"
       class="<?= $activePage === 'courses' ? 'active' : '' ?>">
        <span class="sidebar-icon">
            <svg viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/><path d="M4 5.5v16M8 7h8M8 11h8"/></svg>
        </span>
        Mata Kuliah
    </a>

    <a href="/attendify/schedules"
       class="<?= $activePage === 'schedules' ? 'active' : '' ?>">
        <span class="sidebar-icon">
            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h3M8 17h5"/></svg>
        </span>
        Jadwal Kuliah
    </a>

    <a href="/attendify/attendances"
       class="<?= $activePage === 'attendances' ? 'active' : '' ?>">
        <span class="sidebar-icon">
            <svg viewBox="0 0 24 24"><path d="M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z"/><path d="m7 12 3.5 3.5L17 9"/></svg>
        </span>
        Data Absensi
    </a>
</div>

    <div class="sidebar-bottom">
        <a href="/attendify/logout">
            <span>↪</span> Logout
        </a>
    </div>

</aside>
