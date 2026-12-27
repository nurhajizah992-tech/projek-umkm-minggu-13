<?php
require_once __DIR__ . '/includes/functions.php';
$judul = "Katalog | Zijah Sweet Treats";
$kategori = $_GET['kategori'] ?? null;
if (is_string($kategori) && $kategori !== '') {
    $stmt = $pdo->prepare('SELECT * FROM produk WHERE kategori = ?');
    $stmt->execute([$kategori]);
    $dataProduk = $stmt->fetchAll();
}
require __DIR__ . '/includes/header.php';
?>


<main class="max-w-[1100px] mx-auto px-5 py-[35px]">
  <h1 class="text-center text-3xl font-bold text-[#843f55] dark:text-pink-300 mb-2">Katalog Dessert</h1>
  <p class="text-center mb-6">Cari, filter, dan urutkan dessert favoritmu.</p>

  <section class="bg-white dark:bg-gray-800 rounded-[14px] shadow-md p-4 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
      <div class="md:col-span-2">
        <label for="cari" class="block text-sm font-bold mb-1">Cari produk</label>
        <input id="cari" type="search" placeholder="Contoh: tiramisu" class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg px-3 py-2">
      </div>
      <div>
        <label for="filter-kategori" class="block text-sm font-bold mb-1">Kategori</label>
        <select id="filter-kategori" class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg px-3 py-2"><option value="semua">Semua kategori</option></select>
      </div>
      <div>
        <label for="urut-harga" class="block text-sm font-bold mb-1">Urutkan</label>
        <select id="urut-harga" class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg px-3 py-2">
          <option value="bawaan">Bawaan</option>
          <option value="termurah">Harga termurah</option>
          <option value="termahal">Harga termahal</option>
        </select>
      </div>
    </div>
    <div class="flex justify-between items-center flex-wrap gap-2 mt-3">
      <p id="jumlah-hasil" class="text-sm font-bold">Memuat produk...</p>
      <button id="reset-filter" type="button" class="text-sm underline cursor-pointer">Reset</button>
    </div>
  </section>

  <p id="status-muat" class="text-center mb-4">Memuat produk...</p>
  <div id="daftar-produk" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[22px]">
<?php foreach ($dataProduk as $p): ?>
    <article class="bg-white dark:bg-gray-800 rounded-[14px] overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition">
      <div class="relative">
        <img class="block w-full h-[190px] object-contain" src="<?= htmlspecialchars($p['gambar']) ?>" alt="<?= htmlspecialchars($p['nama']) ?>">
        <?php if ($p['badge'] !== ''): ?><span class="absolute top-2 left-2 bg-[#a6536a] text-white text-xs font-bold px-3 py-1 rounded-full shadow"><?= htmlspecialchars($p['badge']) ?></span><?php endif; ?>
      </div>
      <div class="p-4">
        <p class="text-xs font-bold uppercase opacity-70 mb-1"><?= htmlspecialchars($p['kategori']) ?></p>
        <h3 class="text-lg font-bold text-[#843f55] dark:text-pink-300 mb-2"><?= htmlspecialchars($p['nama']) ?></h3>
        <p class="text-sm leading-normal min-h-[42px] mb-2"><?= htmlspecialchars($p['deskripsi']) ?></p>
        <p class="text-[19px] font-bold text-[#a6536a] dark:text-pink-300 mb-2"><?= formatRupiah($p['harga']) ?></p>
        <?php if ($p['stok'] === 0): ?><p class="text-sm font-bold text-red-500 mb-2">Stok habis</p><?php endif; ?>
        <a class="block text-center bg-[#a6536a] text-white px-5 py-3 rounded-lg hover:bg-[#843f55] transition" href="detail-produk.php?id=<?= $p['id'] ?>">Lihat Detail</a>
      </div>
    </article>
<?php endforeach; ?>
</div>
  <p id="pesan-kosong" class="hidden text-center font-bold mt-6">Produk tidak ditemukan. Coba kata kunci atau kategori lain.</p>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
<script src="assets/js/produk.js"></script>
<script>halamanKatalog();</script>
</body>
</html>
