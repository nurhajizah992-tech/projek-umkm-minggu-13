<?php
require_once __DIR__ . '/includes/functions.php';
$judul = "Kontak | Zijah Sweet Treats";
require __DIR__ . '/includes/header.php';
?>


<main class="max-w-[700px] mx-auto px-5 py-[35px]">
  <h1 class="text-center text-3xl font-bold text-[#843f55] dark:text-pink-300 mb-2">Hubungi Kami</h1>
  <p class="text-center mb-6">Isi pesan di bawah, lalu kirim lewat WhatsApp.</p>
  <form id="form-kontak" class="bg-white dark:bg-gray-800 rounded-[14px] overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition p-6" novalidate>
    <label for="nama" class="block font-bold mb-1">Nama</label>
    <input id="nama" type="text" placeholder="Nama kamu" class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg px-3 py-2 mb-4">
    <label for="pesan" class="block font-bold mb-1">Pesan</label>
    <textarea id="pesan" rows="4" maxlength="200" placeholder="Mau pesan apa?" class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg px-3 py-2 mb-1"></textarea>
    <p id="penghitung" class="text-sm opacity-70 mb-4">0 / 200 karakter</p>
    <p id="pesan-kontak" class="hidden text-sm font-bold mb-3"></p>
    <button type="submit" class="w-full bg-[#218c50] text-white rounded-lg p-3.5 cursor-pointer font-bold hover:bg-green-800 transition">Kirim via WhatsApp</button>
  </form>
  <div class="bg-white dark:bg-gray-800 rounded-[14px] overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition p-6 mt-6 text-center">
    <p class="font-bold text-[#843f55] dark:text-pink-300">Zijah Sweet Treats</p>
    <p>Ketapang, Kalimantan Barat</p>
    <p>Buka setiap hari, pesan lewat WhatsApp</p>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
<script src="assets/js/produk.js"></script>
</body>
</html>
