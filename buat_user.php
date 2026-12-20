<?php
// Jalankan sekali melalui browser: http://localhost/catering-ai/buat_user.php
// Setelah berhasil, HAPUS file ini demi keamanan.
require_once __DIR__ . '/config/database.php';

$accounts = [
    ['Petugas 1', 'petugas1', 'GantiPassword1!'],
    ['Petugas 2', 'petugas2', 'GantiPassword2!'],
    ['Petugas 3', 'petugas3', 'GantiPassword3!'],
    ['Petugas 4', 'petugas4', 'GantiPassword4!'],
];

try {
    $stmt = $pdo->prepare(
        'INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)
' .
        'ON DUPLICATE KEY UPDATE nama = VALUES(nama), password = VALUES(password), role = VALUES(role)'
    );

    foreach ($accounts as [$nama, $username, $password]) {
        $stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT), 'admin']);
    }

    echo '<h2>Berhasil: empat akun petugas sudah disiapkan.</h2>';
    echo '<p>Gunakan username petugas1 dan password GantiPassword1!</p>';
    echo '<p>Setelah berhasil login, hapus file buat_user.php.</p>';
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Gagal menyiapkan akun. Periksa database db_catering dan tabel users.';
}
