<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gradient-to-br from-yellow-50 via-white to-yellow-100 text-gray-900">
    <div class="max-w-3xl mx-auto p-8 mt-12 rounded-3xl shadow-2xl bg-white/80">
        <h2 class="text-3xl font-extrabold text-gray-800 mb-8 text-center">Your Cart</h2>
        @php $cart = session('cart', []); @endphp
        @if(count($cart) > 0)
            <table class="w-full mb-8">
                <thead>
                    <tr class="text-left text-yellow-700 font-bold">
                        <th class="pb-2">Product</th>
                        <th class="pb-2">Price</th>
                        <th class="pb-2">Qty</th>
                        <th class="pb-2">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $item)
                        <tr class="border-b border-yellow-100">
                            <td class="py-4 flex items-center">
                                <img src="{{ asset('pics/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-12 h-12 object-contain rounded mr-4">
                                <span class="font-semibold text-gray-800">{{ $item['name'] }}</span>
                            </td>
                            <td class="py-4">${{ number_format($item['price'], 2) }}</td>
                            <td class="py-4">{{ $item['quantity'] }}</td>
                            <td class="py-4 font-bold text-yellow-700">${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                            <td class="py-4">
                                <form method="POST" action="{{ route('cart.remove', $item['id']) }}">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded-full text-xs font-semibold hover:bg-red-600 transition">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="text-right mb-8">
                <span class="text-xl font-bold text-yellow-700">Total: ${{ number_format(collect($cart)->sum(function($i){return $i['price']*$i['quantity'];}), 2) }}</span>
            </div>
            <div class="flex justify-between">
                <a href="{{ route('shop') }}" class="px-6 py-2 bg-yellow-500 text-white rounded-full font-semibold shadow hover:bg-yellow-600 transition">Continue Shopping</a>
                <a href="#" class="px-6 py-2 bg-green-500 text-white rounded-full font-semibold shadow hover:bg-green-600 transition">Checkout</a>
            </div>
        @else
            <p class="text-gray-600 text-lg text-center mt-10">Your cart is empty.</p>
            <div class="flex justify-center mt-8">
                <a href="{{ route('shop') }}" class="px-8 py-3 bg-yellow-500 text-white font-medium rounded-full shadow-lg hover:bg-yellow-600 transition text-lg">Back to Shop</a>
            </div>
        @endif
    </div>
</body>
</html>
