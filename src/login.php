<?php

// File: api/login.php
include 'koneksi.php';

$data = json_decode(file_get_contents("php://input"));


if (!isset($data->username) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(['isSuccess' => false, 'message' => 'Username atau password tidak boleh kosong.']);
    exit();
}

try {
    // DIUBAH: Mencari berdasarkan 'username'
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$data->username]);
    $user = $stmt->fetch();

    if ($user && password_verify($data->password, $user['password'])) {
        unset($user['password']);

        echo json_encode([
            'isSuccess' => true,
            'message' => 'Login berhasil.',
            'data' => $user
        ]);
    } else {
        http_response_code(401);
        // DIUBAH: Pesan error
        echo json_encode(['isSuccess' => false, 'message' => 'Username atau password salah.']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['isSuccess' => false, 'message' => 'Login gagal: ' . $e->getMessage()]);
}
