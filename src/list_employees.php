<?php

// File: api/list_employees.php
include 'koneksi.php';

try {
    $stmt = $pdo->query("SELECT * FROM employees ORDER BY name ASC");
    $employees = $stmt->fetchAll();

    echo json_encode(['isSuccess' => true, 'message' => 'Data pegawai berhasil diambil.', 'data' => $employees]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['isSuccess' => false, 'message' => 'Gagal mengambil data: ' . $e->getMessage()]);
}
