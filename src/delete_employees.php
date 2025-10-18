<?php

// File: api/delete_employee.php
include 'koneksi.php';

// Ambil ID dari query parameter (e.g., delete_employee.php?id=3)
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['isSuccess' => false, 'message' => 'ID Pegawai dibutuhkan.']);
    exit();
}

try {
    $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->execute([$_GET['id']]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['isSuccess' => true, 'message' => 'Data pegawai berhasil dihapus.']);
    } else {
        http_response_code(404);
        echo json_encode(['isSuccess' => false, 'message' => 'ID Pegawai tidak ditemukan.']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['isSuccess' => false, 'message' => 'Gagal menghapus data: ' . $e->getMessage()]);
}
