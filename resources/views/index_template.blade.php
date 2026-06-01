<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Konser Musik Sederhana</title>
  <!-- Tailwind via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- AOS CSS -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>html { scroll-behavior: smooth; }</style>
</head>
<body class="font-sans bg-white text-gray-900">

  <!-- Navbar -->
  <nav class="fixed top-0 w-full bg-white/80 backdrop-blur shadow flex justify-center space-x-8 py-4 z-50">
    <a href="#about" class="hover:text-pink-600">Tentang</a>
    <a href="#lineup" class="hover:text-pink-600">Line-up</a>
    <a href="#gallery" class="hover:text-pink-600">Galeri</a>
    <a href="#contact" class="hover:text-pink-600">Tiket</a>
  </nav>

  <!-- Hero -->
  <!-- <section class="h-screen bg-cover bg-center flex items-center justify-center text-white" style="background-image:url('https://images.unsplash.com/photo-1507874457470-272b3c8d8ee2?auto=format&fit=crop&w=1600&q=80')">
    <div class="bg-black/50 p-10 rounded-lg text-center" data-aos="fade-up">
      <h1 class="text-6xl font-bold">Konser Musik Sederhana 2026</h1>
      <p class="mt-4 text-xl">Sebuah malam penuh musik dan cahaya</p>
      <a href="#about" class="mt-6 inline-block bg-pink-600 px-6 py-3 rounded-lg hover:bg-pink-700 transition">Lihat Detail</a>
    </div>
  </section> -->
<!-- Hero dengan Video -->
<section class="relative h-screen w-full overflow-hidden">
  <!-- Video Background -->
  <video autoplay muted loop playsinline class="absolute top-0 left-0 w-full h-full object-cover">
    <source src="video-konser.mp4" type="video/mp4">
    Browser Anda tidak mendukung video.
  </video>

  <!-- Overlay -->
  <div class="absolute top-0 left-0 w-full h-full bg-black/50"></div>

  <!-- Konten -->
  <div class="relative z-10 flex flex-col items-center justify-center h-full text-center text-white" data-aos="fade-up">
    <h1 class="text-6xl font-bold">Konser Musik Sederhana 2026</h1>
    <p class="mt-4 text-xl">Sebuah malam penuh musik dan cahaya</p>
    <a href="#about" class="mt-6 inline-block bg-pink-600 px-6 py-3 rounded-lg hover:bg-pink-700 transition">Lihat Detail</a>
  </div>
</section>


  <!-- About -->
  <section id="about" class="py-20 text-center bg-gray-100">
    <h2 class="text-4xl font-bold mb-6" data-aos="fade-down">Tentang Acara</h2>
    <p class="max-w-2xl mx-auto text-gray-700" data-aos="fade-up">
      Konser musik sederhana dengan nuansa eksklusif, menghadirkan artis indie dan akustik terbaik.
    </p>
  </section>

  <!-- Line-up -->
  <section id="lineup" class="py-20 bg-white">
    <h2 class="text-4xl font-bold text-center mb-10" data-aos="zoom-in">Line-up</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto px-4">
      <div class="bg-gray-100 p-6 rounded-lg shadow hover:shadow-lg transition" data-aos="fade-right">
        <h3 class="text-xl font-semibold">Band Indie A</h3>
        <p class="mt-2 text-gray-600">Pop Rock</p>
      </div>
      <div class="bg-gray-100 p-6 rounded-lg shadow hover:shadow-lg transition" data-aos="fade-up">
        <h3 class="text-xl font-semibold">Solo Akustik B</h3>
        <p class="mt-2 text-gray-600">Folk</p>
      </div>
      <div class="bg-gray-100 p-6 rounded-lg shadow hover:shadow-lg transition" data-aos="fade-left">
        <h3 class="text-xl font-semibold">DJ C</h3>
        <p class="mt-2 text-gray-600">Electronic</p>
      </div>
    </div>
  </section>

  <!-- Gallery -->
  <section id="gallery" class="py-20 bg-gray-50">
    <h2 class="text-4xl font-bold text-center mb-10" data-aos="flip-up">Galeri</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto px-4">
      <img src="{{ url('assets-template/img/img4.jpg') }}" class="rounded-lg shadow" data-aos="zoom-in" />
      <img src="{{ url('assets-template/img/img2.jpg') }}" class="rounded-lg shadow" data-aos="zoom-in" />
      <img src="{{ url('assets-template/img/img3.jpg') }}" class="rounded-lg shadow" data-aos="zoom-in" />
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="py-20 bg-gray-900 text-white text-center">
    <h2 class="text-4xl font-bold mb-6" data-aos="fade-down">Pesan Tiket</h2>
    <form class="max-w-md mx-auto space-y-4 px-4" data-aos="fade-up">
      <input type="text" placeholder="Nama" class="w-full p-3 rounded text-black" />
      <input type="email" placeholder="Email" class="w-full p-3 rounded text-black" />
      <button class="w-full bg-pink-600 py-3 rounded-lg font-semibold hover:bg-pink-700 transition">Kirim</button>
    </form>
  </section>

  <!-- Footer -->
  <footer class="bg-black text-white text-center py-6">
    <p>&copy; 2026 Konser Musik Sederhana | Dibuat dengan ❤️ dan Tailwind</p>
    <div class="mt-2 space-x-4">
      <a href="#" class="hover:text-pink-500">Instagram</a>
      <a href="#" class="hover:text-pink-500">Facebook</a>
      <a href="#" class="hover:text-pink-500">Twitter</a>
    </div>
  </footer>

  <!-- AOS JS -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 1000, // durasi animasi
      once: true      // animasi hanya sekali saat scroll
    });
  </script>
</body>
</html>
