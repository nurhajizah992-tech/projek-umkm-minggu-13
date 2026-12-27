<?php
require_once __DIR__ . '/koneksi.php';

$dataProduk = $pdo->query('SELECT * FROM produk ORDER BY id')->fetchAll();
