<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thrift Shop</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-900">


<!-- navbar-->
<header class="fixed w-full top-0 left-0 z-50 bg-white shadow">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
    <!-- Left: Logo -->
    <a href="{{ url('/') }}" class="text-2xl font-extrabold text-yellow-500">Yaku</a>


<!-- Search Bar -->
<div class="flex-1 max-w-xl mx-6">
  <form action="{{ route('search') }}" method="GET" class="relative">
    <input 
      type="text" 
      name="query"
      placeholder="Search products..." 
      value="{{ request('query') }}"
      class="w-full border rounded-full py-2 pl-4 pr-10 focus:outline-none focus:ring-2 focus:ring-yellow-400"
    />
    <button type="submit" class="absolute right-3 top-2.5 text-gray-500 hover:text-yellow-500">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" 
           stroke="currentColor" class="w-5 h-5">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
              d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 3a7.5 7.5 0 006.15 13.65z" />
      </svg>
    </button>
  </form>
</div>



    <!-- Right: Icons -->
    <div class="flex items-center space-x-6">
      <!-- User -->
      <a href="#" class="hover:text-yellow-500 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A7.5 7.5 0 0112 15a7.5 7.5 0 016.879 2.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
      </a>

      <!-- Cart -->
      <a href="{{ route('cart.view') }}" class="relative hover:opacity-80 transition">
        <img src="{{ asset('pics/cart.png') }}" alt="Cart" class="w-6 h-6 object-contain">
        @php $cart = session('cart', []); $cartCount = collect($cart)->sum('quantity'); @endphp
        @if($cartCount > 0)
          <span class="absolute -top-2 -right-2 bg-yellow-500 text-white text-xs rounded-full px-2 py-0.5 font-bold">{{ $cartCount }}</span>
        @endif
      </a>

      <!-- Wishlist -->
      <a href="#" class="hover:text-yellow-500 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 21l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 6.02 3.99 4 6.5 4c1.74 0 3.41.81 4.5 2.09C12.09 4.81 13.76 4 15.5 4 18.01 4 20 6.02 20 8.5c0 3.78-3.4 6.86-8.55 11.18L12 21z"/>
        </svg>
      </a>

      <!-- Contact -->
      <a href="#contact" class="hover:text-yellow-500 transition font-medium">Contact</a>
    </div>
  </div>
</header>

<script>
  // Toggle mobile menu
  document.getElementById("menu-btn")?.addEventListener("click", function () {
    document.getElementById("mobile-menu").classList.toggle("hidden");
  });
</script>



<!-- Hero Section -->
<section class="relative bg-cover bg-center h-screen flex items-center justify-center" 
         style="background-image: url('{{ asset('pics/bg.jpg') }}');">
    <div class="absolute inset-0 bg-black/50"></div>

    <div class="relative z-10 text-center text-white max-w-2xl">
        <h1 class="text-5xl font-extrabold mb-4">Discover Hidden Treasures at Yaku</h1>
        <p class="text-lg mb-6">Trendy thrift finds at affordable prices — shop sustainably today.</p>
        <a href="{{ url('/shop') }}" class="bg-yellow-400 hover:bg-yellow-500 text-black px-6 py-3 rounded-full font-bold shadow-lg transition">
            Shop Now
        </a>
    </div>
</section>

<!-- Why Shop With Us (full width, light gray background) -->
<section id="shop" class="py-20 px-6 text-center bg-gray-100">
  <h2 class="text-3xl font-bold mb-10">Why Shop With Us?</h2>
  <div class="grid md:grid-cols-2 gap-10 max-w-6xl mx-auto">
      <div class="bg-white shadow-lg rounded-2xl p-6 hover:shadow-2xl transition">
          <img src="https://img.icons8.com/color/96/cheap.png" class="mx-auto mb-4" alt="Affordable Finds" />
          <h3 class="font-bold text-xl mb-2">Affordable Finds</h3>
          <p>Get fashionable items without breaking the bank.</p>
      </div>
      <div class="bg-white shadow-lg rounded-2xl p-6 hover:shadow-2xl transition">
          <img src="https://img.icons8.com/color/96/clothes.png" class="mx-auto mb-4" alt="Unique Style" />
          <h3 class="font-bold text-xl mb-2">Unique Style</h3>
          <p>Stand out with one-of-a-kind thrifted pieces.</p>
      </div>
  </div>
</section>


<!-- Testimonials (full width, slightly darker gray background) -->
<section class="py-20 px-6 text-center bg-gray-200">
  <h2 class="text-3xl font-bold mb-10">What Our Customers Say</h2>
  <div class="grid md:grid-cols-2 gap-10 max-w-6xl mx-auto">
      <div class="bg-white shadow-lg rounded-2xl p-6">
          <p class="italic">"Yaku has the best thrift finds! I love how unique every piece is."</p>
          <h3 class="mt-4 font-bold">– Aljen M.</h3>
      </div>
      <div class="bg-white shadow-lg rounded-2xl p-6">
          <p class="italic">"Affordable and stylish. I’ve recommended Yaku to all my friends."</p>
          <h3 class="mt-4 font-bold">– Chaither J.</h3>
      </div>
  </div>
</section>



<!-- Contact Section -->
<section class="bg-yellow-400 py-20 px-6" id="contact">
    <h2 class="text-4xl font-bold mb-6 text-center">Get in Touch</h2>
    <form action="#" method="POST" class="bg-white rounded-2xl shadow-lg p-8 max-w-lg mx-auto">
        <input type="text" placeholder="Your Name" class="w-full mb-4 px-4 py-3 rounded-lg border outline-none" required>
        <input type="email" placeholder="Your Email" class="w-full mb-4 px-4 py-3 rounded-lg border outline-none" required>
        <textarea placeholder="Your Message" rows="4" class="w-full mb-4 px-4 py-3 rounded-lg border outline-none"></textarea>
        <button type="submit" class="bg-black text-white px-6 py-3 rounded-full hover:bg-gray-800 w-full">
            Send Message
        </button>
    </form>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 py-10 text-center">
    <p>&copy; 2025 Yaku Shop. All rights reserved.</p>
</footer>

</body>
</html>
