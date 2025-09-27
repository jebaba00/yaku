<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gradient-to-br from-yellow-50 via-white to-yellow-100 text-gray-900">
    <div class="max-w-4xl mx-auto p-8 mt-12 rounded-3xl shadow-2xl bg-white/80">
        <!-- Title -->
        <div class="flex flex-col items-center justify-center mb-8">
            <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight drop-shadow text-center">
                Search Results for: <span class="text-yellow-500">"{{ $query }}"</span>
            </h2>
        </div>

        <!-- Category Results -->
        @if($categories->count() > 0)
            <div class="mb-10">
                <h3 class="text-xl font-semibold mb-4 text-gray-700">Matching Categories:</h3>
                <div class="flex flex-wrap gap-6 justify-start">
                    @foreach($categories as $cat)
                        @php
                            $categoryRoutes = [
                                'Women Clothing' => route('shop.women'),
                                'Men Clothing' => route('shop.men'),
                                'Kids' => route('shop.kids'),
                                'Shoes' => route('shop.shoes'),
                                'Jewelry & Accessories' => route('shop.jewels'),
                                'Bags' => route('shop.bags'),
                            ];
                            $catRoute = $categoryRoutes[$cat] ?? route('shop');
                        @endphp
                        <a href="{{ $catRoute }}" class="bg-yellow-100 rounded-xl px-8 py-5 shadow-lg text-yellow-800 font-bold text-lg flex items-center border-2 border-yellow-300 hover:bg-yellow-200 transition">
                            <svg class="w-7 h-7 mr-3 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/></svg>
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Product Results -->
        @if($products->count() > 0)
            <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
                @foreach($products as $product)
                    <li class="border-2 border-yellow-100 rounded-2xl p-7 bg-white shadow-xl hover:shadow-yellow-400 transition flex flex-col items-center">
                        <a href="{{ route('product.show', $product->id) }}" class="w-32 h-32 mb-4 flex items-center justify-center bg-yellow-50 rounded-xl overflow-hidden border-2 border-yellow-200 hover:scale-105 transition-all duration-200">
                            @if(!empty($product->image))
                                <img src="{{ asset('pics/' . $product->image) }}" alt="{{ $product->name }}" class="object-contain w-full h-full" />
                            @else
                                <img src="{{ asset('pics/bag.png') }}" alt="No image" class="object-contain w-20 h-20 opacity-40" />
                            @endif
                        </a>
                        <a href="{{ route('product.show', $product->id) }}" class="font-bold text-xl text-yellow-700 mb-1 text-center hover:underline block">
                            {{ $product->name }}
                        </a>
                        <p class="text-gray-600 text-sm mb-2 text-center">
                            {{ $product->description }}
                        </p>
                        <span class="text-yellow-500 font-extrabold text-lg mb-2">
                            ${{ number_format($product->price, 2) }}
                        </span>
                            <a href="{{ route('product.show', $product->id) }}" class="mt-2 px-5 py-2 bg-gradient-to-r from-yellow-400 to-yellow-500 text-white rounded-full font-semibold shadow hover:from-yellow-500 hover:to-yellow-600 transition">View</a>
                            <form method="POST" action="{{ route('cart.add', $product->id) }}" class="mt-2 w-full flex justify-center">
                                @csrf
                                <button type="submit" class="px-5 py-2 bg-yellow-500 text-white rounded-full font-semibold shadow hover:bg-yellow-600 transition">Add to Cart</button>
                            </form>
                    </li>
                @endforeach
            </ul>
        @else
            @if($categories->count() == 0)
                <p class="text-gray-600 text-lg text-center mt-10">No products or categories found.</p>
            @endif
        @endif

        <!-- Back button -->
        <div class="flex justify-center mt-10">
                <a href="{{ route('shop') }}" 
                   class="inline-block px-8 py-3 bg-yellow-500 text-white font-medium rounded-full shadow-lg hover:bg-yellow-600 transition text-lg">
                    Back to Shop
                </a>
        </div>
    </div>
</body>
</html>
