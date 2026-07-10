<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roti & Rasa - Product Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f6f0f8;
        }
    </style>
</head>
<body class="text-gray-700 antialiased">

    <div class="bg-white shadow-sm border-b border-purple-100 py-4 mb-6">
        <div class="max-w-[1600px] mx-auto px-6 flex justify-between items-center">
            <h2 class="font-bold text-xl text-purple-900 flex items-center gap-2">
                🍞 Roti & Rasa - Product Management
            </h2>
            <div class="flex items-center gap-4">
                <a href="/pos" class="text-sm font-bold text-purple-600 hover:underline">➡️ Buka Halaman Kasir (POS)</a>
            </div>
        </div>
    </div>

    <div class="max-w-[1600px] mx-auto px-6 pb-12">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-purple-100">
            
            <div class="flex justify-between items-center mb-6 border-b border-gray-100 pb-4">
                <h3 class="text-lg font-bold text-purple-950 flex items-center gap-2">
                    🍰 Daftar Produk Roti & Rasa
                </h3>
                <button class="text-white px-4 py-2 rounded-xl text-xs font-bold transition opacity-90 hover:opacity-100 shadow-sm" style="background-color: #c084fc;">
                    + Add Product
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                
                <div class="border border-purple-100/70 rounded-2xl p-5 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-gray-800 text-base mb-1">Signature Sourdough</h4>
                        <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 45.000</p>
                        <p class="text-[11px] text-gray-400 mb-4">Stok: 10 pcs</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="w-full py-2.5 rounded-xl text-xs font-bold border border-purple-200 text-purple-700 hover:bg-purple-50" style="background-color: #f3e8ff;">Edit</button>
                        <button class="px-4 py-2.5 rounded-xl text-xs font-bold border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                    </div>
                </div>

                <div class="border border-purple-100/70 rounded-2xl p-5 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-gray-800 text-base mb-1">Butter Croissant</h4>
                        <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 22.000</p>
                        <p class="text-[11px] text-gray-400 mb-4">Stok: 25 pcs</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="w-full py-2.5 rounded-xl text-xs font-bold border border-purple-200 text-purple-700 hover:bg-purple-50" style="background-color: #f3e8ff;">Edit</button>
                        <button class="px-4 py-2.5 rounded-xl text-xs font-bold border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                    </div>
                </div>

                <div class="border border-purple-100/70 rounded-2xl p-5 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-gray-800 text-base mb-1">Choco Chip Softie</h4>
                        <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 15.000</p>
                        <p class="text-[11px] text-gray-400 mb-4">Stok: 40 pcs</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="w-full py-2.5 rounded-xl text-xs font-bold border border-purple-200 text-purple-700 hover:bg-purple-50" style="background-color: #f3e8ff;">Edit</button>
                        <button class="px-4 py-2.5 rounded-xl text-xs font-bold border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                    </div>
                </div>

                <div class="border border-purple-100/70 rounded-2xl p-5 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-gray-800 text-base mb-1">NY Cheesecake Slice</h4>
                        <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 35.000</p>
                        <p class="text-[11px] text-gray-400 mb-4">Stok: 12 pcs</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="w-full py-2.5 rounded-xl text-xs font-bold border border-purple-200 text-purple-700 hover:bg-purple-50" style="background-color: #f3e8ff;">Edit</button>
                        <button class="px-4 py-2.5 rounded-xl text-xs font-bold border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                    </div>
                </div>

                <div class="border border-purple-100/70 rounded-2xl p-5 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-gray-800 text-base mb-1">Buttery Brioche Bread</h4>
                        <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 38.000</p>
                        <p class="text-[11px] text-gray-400 mb-4">Stok: 3996 pcs</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="w-full py-2.5 rounded-xl text-xs font-bold border border-purple-200 text-purple-700 hover:bg-purple-50" style="background-color: #f3e8ff;">Edit</button>
                        <button class="px-4 py-2.5 rounded-xl text-xs font-bold border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                    </div>
                </div>

                <div class="border border-purple-100/70 rounded-2xl p-5 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-gray-800 text-base mb-1">Pistachio Cromboloni</h4>
                        <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 28.000</p>
                        <p class="text-[11px] text-gray-400 mb-4">Stok: 2997 pcs</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="w-full py-2.5 rounded-xl text-xs font-bold border border-purple-200 text-purple-700 hover:bg-purple-50" style="background-color: #f3e8ff;">Edit</button>
                        <button class="px-4 py-2.5 rounded-xl text-xs font-bold border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                    </div>
                </div>

                <div class="border border-purple-100/70 rounded-2xl p-5 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-gray-800 text-base mb-1">Matcha Cream Bun</h4>
                        <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 20.000</p>
                        <p class="text-[11px] text-gray-400 mb-4">Stok: 1996 pcs</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="w-full py-2.5 rounded-xl text-xs font-bold border border-purple-200 text-purple-700 hover:bg-purple-50" style="background-color: #f3e8ff;">Edit</button>
                        <button class="px-4 py-2.5 rounded-xl text-xs font-bold border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                    </div>
                </div>

                <div class="border border-purple-100/70 rounded-2xl p-5 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-gray-800 text-base mb-1">Almond Croissant</h4>
                        <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 26.000</p>
                        <p class="text-[11px] text-gray-400 mb-4">Stok: 2999 pcs</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="w-full py-2.5 rounded-xl text-xs font-bold border border-purple-200 text-purple-700 hover:bg-purple-50" style="background-color: #f3e8ff;">Edit</button>
                        <button class="px-4 py-2.5 rounded-xl text-xs font-bold border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                    </div>
                </div>

                <div class="border border-purple-100/70 rounded-2xl p-5 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-gray-800 text-base mb-1">Korean Garlic Bread</h4>
                        <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 25.000</p>
                        <p class="text-[11px] text-gray-400 mb-4">Stok: 2999 pcs</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="w-full py-2.5 rounded-xl text-xs font-bold border border-purple-200 text-purple-700 hover:bg-purple-50" style="background-color: #f3e8ff;">Edit</button>
                        <button class="px-4 py-2.5 rounded-xl text-xs font-bold border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                    </div>
                </div>

                <div class="border border-purple-100/70 rounded-2xl p-5 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-gray-800 text-base mb-1">Classic Cinnamon Roll</h4>
                        <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 22.000</p>
                        <p class="text-[11px] text-gray-400 mb-4">Stok: 2499 pcs</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="w-full py-2.5 rounded-xl text-xs font-bold border border-purple-200 text-purple-700 hover:bg-purple-50" style="background-color: #f3e8ff;">Edit</button>
                        <button class="px-4 py-2.5 rounded-xl text-xs font-bold border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>