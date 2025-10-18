<?php

// File: api/add_employee.php
include 'koneksi.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->name) || !isset($data->role) || !isset($data->phone) || !isset($data->email) || !isset($data->department)) {
    http_response_code(400);
    echo json_encode(['isSuccess' => false, 'message' => 'Semua data pegawai (name, role, phone, email, department) dibutuhkan.']);
    exit();
}

try {
    $stmt = $pdo->prepare("INSERT INTO employees (name, role, phone, email, department) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$data->name, $data->role, $data->phone, $data->email, $data->department]);

    http_response_code(201);
    echo json_encode(['isSuccess' => true, 'message' => 'Data pegawai berhasil ditambahkan.']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['isSuccess' => false, 'message' => 'Gagal menambahkan data: ' . $e->getMessage()]);
}
