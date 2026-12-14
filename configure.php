<?php
// Tạo database và trỏ .env sang MySQL (tài khoản mặc định của XAMPP: root, không mật khẩu)
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS cvstudio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
} catch (PDOException $e) {
    fwrite(STDERR, "Khong ket noi duoc MySQL (da Start trong XAMPP chua?): {$e->getMessage()}\n");
    exit(1);
}
$file = __DIR__.'/cvstudio/.env';
$env = preg_replace('/^#?\s*(APP_NAME|DB_[A-Z]+)=.*\R?/m', '', file_get_contents($file));
$env .= "\nAPP_NAME=\"CV Studio\"\nDB_CONNECTION=mysql\nDB_HOST=127.0.0.1\nDB_PORT=3306\nDB_DATABASE=cvstudio\nDB_USERNAME=root\nDB_PASSWORD=\n";
file_put_contents($file, $env);
