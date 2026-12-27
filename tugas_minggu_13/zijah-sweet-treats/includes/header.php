<?php require __DIR__ . '/head.php'; ?>
<body class="m-0 font-sans bg-[#fff8f5] text-[#513b3b] dark:bg-gray-900 dark:text-gray-100 transition-colors">

<header class="bg-[#f3c6c6] dark:bg-gray-800 px-[7%] py-5 flex justify-between items-center flex-wrap gap-2.5 shadow-md">
  <a href="index.php" class="text-[25px] font-bold text-[#843f55] dark:text-pink-300 no-underline">Zijah Sweet Treats 🧁</a>
  <button id="tombol-menu" type="button" aria-expanded="false" aria-controls="menu-utama" class="md:hidden ml-auto bg-white dark:bg-gray-700 text-[#843f55] dark:text-pink-300 font-bold px-3 py-1.5 rounded-lg shadow cursor-pointer">☰ Menu</button>
  <nav id="menu-utama" class="hidden md:flex flex-col md:flex-row items-start md:items-center gap-3 md:gap-4 w-full md:w-auto">
    <a href="index.php" class="text-[#843f55] dark:text-pink-300 transition <?= menuAktif('index', 'font-bold underline', 'hover:underline') ?>">Beranda</a>
    <a href="katalog.php" class="text-[#843f55] dark:text-pink-300 transition <?= menuAktif('katalog', 'font-bold underline', 'hover:underline') ?>">Katalog</a>
    <a href="tentang.php" class="text-[#843f55] dark:text-pink-300 transition <?= menuAktif('tentang', 'font-bold underline', 'hover:underline') ?>">Tentang</a>
    <a href="kontak.php" class="text-[#843f55] dark:text-pink-300 transition <?= menuAktif('kontak', 'font-bold underline', 'hover:underline') ?>">Kontak</a>
    <button id="tombol-gelap" class="bg-white dark:bg-gray-700 text-[#843f55] dark:text-pink-300 font-bold px-3 py-1.5 rounded-lg shadow cursor-pointer hover:shadow-lg transition">🌙 Mode Gelap</button>
  </nav>
</header>