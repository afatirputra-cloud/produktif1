<?php

function startSession()
{
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1); // Cookie session tidak bisa diakses JS
        ini_set('session.use_strict_mode', 1); // Tolak session ID yang tidak dikenal
        session_start();
    }
}



function setVisitorSession($current_page)
{
    startSession();

    // Catat waktu kunjungan pertama
    if (!isset($_SESSION['visitor_first_visit'])) {
        $_SESSION['visitor_first_visit'] = date('Y-m-d H:i:s');
    }

    // Update waktu dan halaman kunjungan terakhir
    $_SESSION['visitor_last_visit'] = date('Y-m-d H:i:s');
    $_SESSION['visitor_last_page']  = $current_page;

    // Hitung jumlah halaman yang dikunjungi dalam sesi ini
    if (!isset($_SESSION['visitor_page_count'])) {
        $_SESSION['visitor_page_count'] = 0;
    }
    $_SESSION['visitor_page_count']++;
}

/**
 * Cek apakah admin sudah login via session
 * @return bool
 */
function isAdminLoggedIn()
{
    startSession();
    return isset($_SESSION['admin_id']) && $_SESSION['role'] === 'admin';
}


function setAdminSession($admin_data)
{
    startSession();
    session_regenerate_id(true); // Buat session ID baru, cegah session fixation
    $_SESSION['admin_id']   = $admin_data['id'];
    $_SESSION['username']   = $admin_data['username'];
    $_SESSION['role']       = $admin_data['role'];
    $_SESSION['login_time'] = date('Y-m-d H:i:s');
}


function destroyAdminSession()
{
    startSession();
    $_SESSION = []; // Kosongkan semua variabel session
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();
}


if (basename($_SERVER['PHP_SELF']) !== 'session.php') {
    return; // Dihentikan jika sedang di-include
}

// Jalankan demo
startSession();

// 1. MENYIMPAN data ke session
$_SESSION['demo_username'] = 'admin_alendra';
$_SESSION['demo_role']     = 'admin';

// 2. MENGAKSES data session
$demo_username = $_SESSION['demo_username'];
$demo_role     = $_SESSION['demo_role'];



// 3. MENAMPILKAN nilai session
echo "<strong>Username (session):</strong> " . htmlspecialchars($demo_username) . "<br>";
echo "<strong>Role (session):</strong> " . htmlspecialchars($demo_role) . "<br>";
echo "<strong>Session ID:</strong> " . session_id() . "<br><br>";

// 4. SET session tracking pengunjung (simulasi)
setVisitorSession('session.php (demo)');
echo "<strong>Data Session Pengunjung:</strong><br>";
echo "- Kunjungan pertama: <strong>" . $_SESSION['visitor_first_visit'] . "</strong><br>";
echo "- Kunjungan terakhir: <strong>" . $_SESSION['visitor_last_visit'] . "</strong><br>";
echo "- Halaman terakhir: <strong>" . $_SESSION['visitor_last_page'] . "</strong><br>";
echo "- Halaman ke-<strong>" . $_SESSION['visitor_page_count'] . "</strong> dalam sesi ini<br><br>";

// 5. CEK status admin session
echo "<strong>Status Admin Session:</strong><br>";
if (isAdminLoggedIn()) {
    echo "- Admin sedang login: <em>" . htmlspecialchars($_SESSION['username']) . "</em><br>";
} else {
    echo "- Tidak ada admin yang sedang login.<br>";
    echo "- Session admin akan aktif setelah login di halaman <a href='admin/login.php'>Admin Login</a>.<br>";
}

echo "<br><hr>";
echo "<small>Catatan: Session disimpan di server. Cookie di browser hanya menyimpan ID session-nya (PHPSESSID).</small><br>";
echo "<small>Catatan: Session otomatis berakhir saat browser ditutup (kecuali diperpanjang secara manual).</small>";
echo "</body></html>";