<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bags - Yaku Shop</title>
  {{-- Vite CSS --}}
  @vite('resources/css/app.css')
  {{-- Fallback if Vite is not running --}}
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-gray-50 text-gray-900">
  {{-- Display errors if any --}}
  @if ($errors->any())
    <div style="color: red; background: #fff3f3; padding: 1em; margin: 1em 0;">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

<!-- Navbar -->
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
      <a href="{{ url('/#contact') }}" class="hover:text-yellow-500 transition font-medium">Contact</a>

    </div>
  </div>
</header>


<!-- Hero Banner -->
<section class="relative bg-cover bg-center h-72 flex items-center justify-center pt-28"
         style="background-image: url({{ asset('pics/shoes.png') }});">
  <div class="absolute inset-0 bg-black/40"></div>
  <div class="relative z-10 text-center text-white">
    <h1 class="text-4xl font-extrabold mb-2">Bags</h1>
    <p class="text-lg">Fresh thrifted styles just for you</p>

<a href="{{ route('shop') }}" 
   class="inline-block bg-yellow-400 text-gray-900 font-medium px-6 py-3 mt-4 rounded-full shadow-md hover:bg-yellow-500 hover:shadow-lg transition">
   Back to Shop
</a>


  </div>
</section>


<!-- Product Grid -->
<section class="py-20 px-6">
  <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 max-w-7xl mx-auto">

    <!-- Example Product -->
    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl p-4 transition flex flex-col">
      <img src="{{ asset('pics/bk.webp') }}" alt="Floral Blouse" class="h-56 object-cover rounded-lg mb-4">
      <h3 class="font-bold text-lg mb-2">Bundle 1 (for Kids)</h3>
      <p class="text-gray-600 mb-2">₱500 (15 pieces)</p>
      <form method="POST" action="{{ route('cart.add', 101) }}" class="mt-2 w-full flex justify-center">
        @csrf
  <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-black py-2 rounded-full font-medium transition w-10/12 mx-auto text-center">Add to Cart</button>
      </form>
    </div>

    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl p-4 transition flex flex-col">
      <img src="{{ asset('pics/bm.webp') }}" alt="Casual Tee" class="h-56 object-cover rounded-lg mb-4">
      <h3 class="font-bold text-lg mb-2">Bundle 2 (for Men)</h3>
      <p class="text-gray-600 mb-2">₱1000 (20 pieces)</p>
      <form method="POST" action="{{ route('cart.add', 102) }}" class="mt-2 w-full flex justify-center">
        @csrf
  <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-black py-2 rounded-full font-medium transition w-10/12 mx-auto text-center">Add to Cart</button>
      </form>
    </div>

    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl p-4 transition flex flex-col">
      <img src="{{ asset('pics/bw.jpg') }}" alt="Casual Tee" class="h-56 object-cover rounded-lg mb-4">
      <h3 class="font-bold text-lg mb-2">Bundle 3 (for Women)</h3>
      <p class="text-gray-600 mb-2">₱1500 (20 pieces)</p>
      <form method="POST" action="{{ route('cart.add', 103) }}" class="mt-2 w-full flex justify-center">
        @csrf
  <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-black py-2 rounded-full font-medium transition w-10/12 mx-auto text-center">Add to Cart</button>
      </form>
    </div>

  </div>
</section>


<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 py-10 text-center">
  <p>&copy; 2025 Yaku Shop. All rights reserved.</p>
</footer>

</body>
</html>
