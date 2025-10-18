<?php

// File: api/register.php
include 'koneksi.php';

$data = json_decode(file_get_contents("php://input"));

// DIUBAH: Meminta 'username'
if (!isset($data->username) || !isset($data->password) || !isset($data->nama_staf)) {
    http_response_code(400);
    echo json_encode(['isSuccess' => false, 'message' => 'Data tidak lengkap (username, password, nama_staf dibutuhkan).']);
    exit();
}

$username = $data->username;
$password = password_hash($data->password, PASSWORD_BCRYPT);
$nama_staf = $data->nama_staf;

try {
    // DIUBAH: Cek duplikat 'username'
    $stmtCheck = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmtCheck->execute([$username]);
    if ($stmtCheck->fetch()) {
        http_response_code(409);
        echo json_encode(['isSuccess' => false, 'message' => 'Username sudah terdaftar.']);
        exit();
    }

    // DIUBAH: Insert 'username'
    $stmt = $pdo->prepare("INSERT INTO users (username, password, nama_staf) VALUES (?, ?, ?)");
    $stmt->execute([$username, $password, $nama_staf]);

    http_response_code(201);
    echo json_encode(['isSuccess' => true, 'message' => 'Registrasi staf berhasil.']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['isSuccess' => false, 'message' => 'Registrasi gagal: ' . $e->getMessage()]);
}
