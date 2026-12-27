<?php
require_once __DIR__ . '/../includes/functions.php';
$base = '../';
$judul = "Edit Produk | Admin Zijah Sweet Treats";
$judulHalaman = "Edit Produk";
require __DIR__ . '/../includes/admin-header.php';
?>
<main class="p-6 flex-1">
      <p class="mb-4 text-sm opacity-80">ID produk: 1 (contoh tampilan edit untuk Brownies Cokelat)</p>
      <form id="form-produk" class="bg-white dark:bg-gray-800 rounded-[14px] shadow-md p-6 max-w-2xl" novalidate>
        <label for="nama" class="block font-bold mb-1">Nama Produk</label>
        <input id="nama" type="text" value="Brownies Cokelat" placeholder="Contoh: Brownies Cokelat" class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg px-3 py-2 mb-4">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4">
          <div>
            <label for="harga" class="block font-bold mb-1">Harga (Rp)</label>
            <input id="harga" type="text" inputmode="numeric" value="25000" placeholder="25000" class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg px-3 py-2 mb-4">
          </div>
          <div>
            <label for="stok" class="block font-bold mb-1">Stok</label>
            <input id="stok" type="number" value="20" placeholder="20" class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg px-3 py-2 mb-4">
          </div>
          <div>
            <label for="kategori" class="block font-bold mb-1">Kategori</label>
            <select id="kategori" class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg px-3 py-2 mb-4"><option selected>Brownies</option><option>Dessert</option><option>Donat</option><option>Lainnya</option></select>
          </div>
          <div>
            <label for="status" class="block font-bold mb-1">Status</label>
            <select id="status" class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg px-3 py-2 mb-4"><option selected>Aktif</option><option>Draft</option><option>Habis</option></select>
          </div>
        </div>

        <label for="foto" class="block font-bold mb-1">Alamat Foto (URL)</label>
        <input id="foto" type="text" value="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80" placeholder="https://..." class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg px-3 py-2 mb-4">

        <label for="deskripsi" class="block font-bold mb-1">Deskripsi</label>
        <textarea id="deskripsi" rows="4" placeholder="Tulis deskripsi singkat produk" class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg px-3 py-2 mb-4">Brownies cokelat lembut dan nikmat.</textarea>

        <p id="pesan-form" class="hidden text-sm font-bold mb-4"></p>

        <div class="flex gap-3 flex-wrap">
          <button type="submit" class="bg-[#218c50] text-white px-5 py-2.5 rounded-lg font-bold cursor-pointer hover:bg-green-800 transition">Simpan Perubahan</button>
          <a href="produk.php" class="bg-gray-200 dark:bg-gray-700 px-5 py-2.5 rounded-lg font-bold hover:bg-gray-300 dark:hover:bg-gray-600 transition">Batal</a>
        </div>
      </form>
    </main>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>

</body>
</html>
