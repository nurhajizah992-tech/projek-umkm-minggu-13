<?php
require_once __DIR__ . '/includes/functions.php';
$judul = "Beranda | Zijah Sweet Treats";
require __DIR__ . '/includes/header.php';
?>


<section class="text-center px-5 py-[55px] bg-[#ffe6e2] dark:bg-gray-800">
  <h1 class="text-[28px] sm:text-4xl font-bold text-[#843f55] dark:text-pink-300 my-4">Sweet Moments, Sweet Treats!</h1>
  <p class="leading-[1.7] mb-5">Dessert lezat untuk menemani hari-harimu.<br>Pilih camilan manis favoritmu di sini!</p>
  <a href="katalog.php" class="inline-block bg-[#a6536a] text-white px-5 py-3 rounded-lg shadow-md cursor-pointer hover:bg-[#843f55] hover:shadow-lg hover:-translate-y-0.5 transition">Lihat Katalog</a>
</section>

<main>
<section class="max-w-[1100px] mx-auto px-5 py-[35px]">
  <h2 class="text-center text-2xl font-bold text-[#843f55] dark:text-pink-300 mb-6">Kenapa Zijah Sweet Treats?</h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-[22px]">
    <div class="bg-white dark:bg-gray-800 rounded-[14px] overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition p-5 text-center"><div class="text-4xl mb-2">🍰</div><h3 class="font-bold text-[#843f55] dark:text-pink-300 mb-1">Dibuat Segar</h3><p class="text-sm">Dibuat setiap hari dengan bahan pilihan.</p></div>
    <div class="bg-white dark:bg-gray-800 rounded-[14px] overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition p-5 text-center"><div class="text-4xl mb-2">💰</div><h3 class="font-bold text-[#843f55] dark:text-pink-300 mb-1">Harga Bersahabat</h3><p class="text-sm">Mulai dari Rp15.000 per porsi.</p></div>
    <div class="bg-white dark:bg-gray-800 rounded-[14px] overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition p-5 text-center"><div class="text-4xl mb-2">💬</div><h3 class="font-bold text-[#843f55] dark:text-pink-300 mb-1">Pesan Mudah</h3><p class="text-sm">Cukup pesan lewat WhatsApp.</p></div>
  </div>
</section>

<section class="max-w-[1100px] mx-auto px-5 py-[35px]">
  <h2 class="text-center text-2xl font-bold text-[#843f55] dark:text-pink-300 mb-6">Produk Unggulan</h2>
  <div id="produk-unggulan" class="grid grid-cols-1 sm:grid-cols-2 gap-[22px]"></div>
</section>

<section class="max-w-[1100px] mx-auto px-5 py-[35px]">
  <h2 class="text-center text-2xl font-bold text-[#843f55] dark:text-pink-300 mb-6">Kata Pelanggan</h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-[22px]">
    <blockquote class="bg-white dark:bg-gray-800 rounded-[14px] overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition p-5"><p class="mb-3">"Brownies-nya lembut banget, cokelatnya terasa!"</p><footer class="text-sm font-bold text-[#843f55] dark:text-pink-300">- Rina, Ketapang</footer></blockquote>
    <blockquote class="bg-white dark:bg-gray-800 rounded-[14px] overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition p-5"><p class="mb-3">"Tiramisu cup-nya enak dan tidak terlalu manis."</p><footer class="text-sm font-bold text-[#843f55] dark:text-pink-300">- Dewi, Ketapang</footer></blockquote>
    <blockquote class="bg-white dark:bg-gray-800 rounded-[14px] overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition p-5"><p class="mb-3">"Pesan lewat WhatsApp gampang, sampainya cepat."</p><footer class="text-sm font-bold text-[#843f55] dark:text-pink-300">- Ayu, Ketapang</footer></blockquote>
  </div>
</section>

<section class="mx-5 mb-10 max-w-[1100px] md:mx-auto bg-[#f3c6c6] dark:bg-gray-800 rounded-[14px] p-8 text-center shadow-md">
  <h2 class="text-2xl font-bold text-[#843f55] dark:text-pink-300 mb-2">Siap memesan?</h2>
  <p class="mb-4">Hubungi kami sekarang untuk pesan dessert favoritmu.</p>
  <a href="kontak.php" class="inline-block bg-[#a6536a] text-white px-5 py-3 rounded-lg shadow-md cursor-pointer hover:bg-[#843f55] hover:shadow-lg hover:-translate-y-0.5 transition">Pesan Sekarang</a>
</section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
<script src="assets/js/produk.js"></script>
<script>halamanBeranda();</script>
</body>
</html>
