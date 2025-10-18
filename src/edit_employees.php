<?php

// File: api/edit_employee.php
include 'koneksi.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->id) || !isset($data->name) || !isset($data->role) || !isset($data->phone) || !isset($data->email) || !isset($data->department)) {
    http_response_code(400);
    echo json_encode(['isSuccess' => false, 'message' => 'Semua data pegawai (id, name, role, phone, email, department) dibutuhkan.']);
    exit();
}

try {
    $stmt = $pdo->prepare("UPDATE employees SET name = ?, role = ?, phone = ?, email = ?, department = ? WHERE id = ?");
    $stmt->execute([$data->name, $data->role, $data->phone, $data->email, $data->department, $data->id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['isSuccess' => true, 'message' => 'Data pegawai berhasil diubah.']);
    } else {
        http_response_code(404);
        echo json_encode(['isSuccess' => false, 'message' => 'ID Pegawai tidak ditemukan.']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['isSuccess' => false, 'message' => 'Gagal mengubah data: ' . $e->getMessage()]);
}
