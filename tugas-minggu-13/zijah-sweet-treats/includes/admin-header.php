<?php require __DIR__ . '/head.php'; ?>
<body class="m-0 font-sans bg-gray-100 text-[#513b3b] dark:bg-gray-900 dark:text-gray-100 transition-colors">
<div class="flex flex-col md:flex-row min-h-screen">

  <aside class="md:w-60 shrink-0 bg-[#843f55] dark:bg-gray-800 text-white p-4 md:min-h-screen">
    <div class="flex justify-between items-center">
      <div>
        <div class="text-xl font-bold">Zijah Admin 🧁</div>
        <p class="text-xs opacity-80">Panel pengelola toko</p>
      </div>
      <button id="tombol-menu" type="button" aria-expanded="false" aria-controls="menu-utama" class="md:hidden bg-white/20 px-3 py-1.5 rounded-lg font-bold cursor-pointer">☰ Menu</button>
    </div>
    <nav id="menu-utama" class="hidden md:flex flex-col gap-2 mt-4">
      <a href="dashboard.php" class="block px-3 py-2 rounded-lg text-white no-underline transition <?= menuAktif('dashboard', 'bg-white/25 font-bold', 'hover:bg-white/10') ?>">📊 Dashboard</a>
      <a href="produk.php" class="block px-3 py-2 rounded-lg text-white no-underline transition <?= menuAktif('produk', 'bg-white/25 font-bold', 'hover:bg-white/10') ?>">📦 Produk</a>
      <a href="tambah-produk.php" class="block px-3 py-2 rounded-lg text-white no-underline transition <?= menuAktif('tambah-produk', 'bg-white/25 font-bold', 'hover:bg-white/10') ?>">➕ Tambah Produk</a>
      <a href="../index.php" class="block px-3 py-2 rounded-lg text-white no-underline transition hover:bg-white/10">🌐 Lihat Website</a>
      <a href="login.php" class="block px-3 py-2 rounded-lg text-white no-underline transition <?= menuAktif('login', 'bg-white/25 font-bold', 'hover:bg-white/10') ?>">🚪 Keluar</a>
      
    </nav>
  </aside>

  <div class="flex-1 flex flex-col min-w-0">
    <header class="bg-white dark:bg-gray-800 shadow px-6 py-4 flex justify-between items-center flex-wrap gap-2">
      <h1 class="text-xl font-bold text-[#843f55] dark:text-pink-300"><?= $judulHalaman ?></h1>
      <div class="flex items-center gap-3">
        <span class="text-sm">Halo, Admin</span>
        <button id="tombol-gelap" class="bg-gray-100 dark:bg-gray-700 text-[#843f55] dark:text-pink-300 font-bold px-3 py-1.5 rounded-lg shadow cursor-pointer hover:shadow-lg transition">🌙 Mode Gelap</button>
      </div>
    </header>

    