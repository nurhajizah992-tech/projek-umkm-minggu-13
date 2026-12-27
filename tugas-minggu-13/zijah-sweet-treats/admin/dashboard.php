<?php
require_once __DIR__ . '/../includes/functions.php';
$base = '../';
$judul = "Dashboard | Admin Zijah Sweet Treats";
$judulHalaman = "Dashboard";
require __DIR__ . '/../includes/admin-header.php';
?>
<main class="p-6 flex-1">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-[14px] shadow-md p-5 border-l-4 border-[#a6536a] flex items-center gap-4 hover:shadow-xl hover:-translate-y-1 transition"><div class="text-3xl">📦</div><div><p class="text-2xl font-bold">4</p><p class="text-sm opacity-80">Total Produk</p></div></div>
        <div class="bg-white dark:bg-gray-800 rounded-[14px] shadow-md p-5 border-l-4 border-blue-500 flex items-center gap-4 hover:shadow-xl hover:-translate-y-1 transition"><div class="text-3xl">🛒</div><div><p class="text-2xl font-bold">12</p><p class="text-sm opacity-80">Pesanan Baru</p></div></div>
        <div class="bg-white dark:bg-gray-800 rounded-[14px] shadow-md p-5 border-l-4 border-green-500 flex items-center gap-4 hover:shadow-xl hover:-translate-y-1 transition"><div class="text-3xl">💰</div><div><p class="text-2xl font-bold">Rp1.250.000</p><p class="text-sm opacity-80">Pendapatan Bulan Ini</p></div></div>
        <div class="bg-white dark:bg-gray-800 rounded-[14px] shadow-md p-5 border-l-4 border-red-500 flex items-center gap-4 hover:shadow-xl hover:-translate-y-1 transition"><div class="text-3xl">⚠️</div><div><p class="text-2xl font-bold">1</p><p class="text-sm opacity-80">Produk Habis</p></div></div>
      </div>
      <p class="text-xs opacity-70 -mt-3 mb-6">*Angka di atas masih data contoh untuk tampilan.</p>

      <div class="bg-white dark:bg-gray-800 rounded-[14px] shadow-md p-5 mb-6 tab-wadah">
        <div class="flex gap-2 flex-wrap border-b border-gray-300 dark:border-gray-600 mb-4" role="tablist">
          <button type="button" class="tab-tombol px-4 py-2 font-bold cursor-pointer -mb-px border-b-2 border-transparent transition" data-target="tab-pesanan" aria-selected="false">Pesanan Terbaru</button>
          <button type="button" class="tab-tombol px-4 py-2 font-bold cursor-pointer -mb-px border-b-2 border-transparent transition" data-target="tab-stok" aria-selected="false">Stok Produk</button>
        </div>
        <div id="tab-pesanan" class="tab-panel">
        <div class="flex justify-end mb-2"><a href="produk.php" class="text-sm underline">Lihat produk &rarr;</a></div>
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead><tr><th class="px-4 py-3 text-left text-sm font-bold bg-[#f3c6c6] dark:bg-gray-700 text-[#513b3b] dark:text-gray-100 whitespace-nowrap">ID</th><th class="px-4 py-3 text-left text-sm font-bold bg-[#f3c6c6] dark:bg-gray-700 text-[#513b3b] dark:text-gray-100 whitespace-nowrap">Pelanggan</th><th class="px-4 py-3 text-left text-sm font-bold bg-[#f3c6c6] dark:bg-gray-700 text-[#513b3b] dark:text-gray-100 whitespace-nowrap">Produk</th><th class="px-4 py-3 text-left text-sm font-bold bg-[#f3c6c6] dark:bg-gray-700 text-[#513b3b] dark:text-gray-100 whitespace-nowrap">Total</th><th class="px-4 py-3 text-left text-sm font-bold bg-[#f3c6c6] dark:bg-gray-700 text-[#513b3b] dark:text-gray-100 whitespace-nowrap">Status</th></tr></thead>
            <tbody>
<tr><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">#ZST-101</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Rina</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Brownies Cokelat x2</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Rp50.000</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm"><span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">Baru</span></td></tr>
<tr><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">#ZST-100</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Dewi</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Tiramisu Cup x1</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Rp18.000</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm"><span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">Diproses</span></td></tr>
<tr><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">#ZST-099</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Ayu</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Donat Mini x3</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Rp45.000</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm"><span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Selesai</span></td></tr>
<tr><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">#ZST-098</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Sinta</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Dessert Stroberi x2</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Rp40.000</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm"><span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">Dibatalkan</span></td></tr>
            </tbody>
          </table>
        </div>
        </div>
        <div id="tab-stok" class="tab-panel hidden">
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead><tr><th class="px-4 py-3 text-left text-sm font-bold bg-[#f3c6c6] dark:bg-gray-700 text-[#513b3b] dark:text-gray-100 whitespace-nowrap">Produk</th><th class="px-4 py-3 text-left text-sm font-bold bg-[#f3c6c6] dark:bg-gray-700 text-[#513b3b] dark:text-gray-100 whitespace-nowrap">Stok</th><th class="px-4 py-3 text-left text-sm font-bold bg-[#f3c6c6] dark:bg-gray-700 text-[#513b3b] dark:text-gray-100 whitespace-nowrap">Status</th></tr></thead>
              <tbody>
<tr><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Brownies Cokelat</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">20</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm"><span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Aktif</span></td></tr>
<tr><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Dessert Stroberi</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">15</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm"><span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Aktif</span></td></tr>
<tr><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Tiramisu Cup</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">0</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm"><span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">Habis</span></td></tr>
<tr><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">Donat Mini</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">30</td><td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm"><span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Aktif</span></td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="bg-white dark:bg-gray-800 rounded-[14px] shadow-md p-5">
        <h2 class="text-lg font-bold text-[#843f55] dark:text-pink-300 mb-3">Pintasan</h2>
        <div class="flex gap-3 flex-wrap">
          <a href="tambah-produk.php" class="bg-[#a6536a] text-white px-4 py-2 rounded-lg hover:bg-[#843f55] transition">+ Tambah Produk</a>
          <a href="produk.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Kelola Produk</a>
        </div>
      </div>
    </main>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>

</body>
</html>
