<?php
require_once __DIR__ . '/data-produk.php';

function formatRupiah($angka)
{
    return 'Rp' . number_format($angka, 0, ',', '.');
}

function menuAktif($nama, $aktif, $biasa)
{
    return basename($_SERVER['SCRIPT_NAME'], '.php') === $nama ? $aktif : $biasa;
}
