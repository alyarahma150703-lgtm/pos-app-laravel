<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roti & Rasa - POS Lilac Theme</title>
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
                🍞 Roti & Rasa - Point of Sale
            </h2>
            <div class="flex items-center gap-4">
                <a href="/products" class="text-sm font-bold text-purple-600 hover:underline">📋 Kelola Produk</a>
                <span class="text-xs bg-purple-100 text-purple-700 px-3 py-1.5 rounded-full font-semibold">Kasir Mode</span>
            </div>
        </div>
    </div>

    <div class="max-w-[1600px] mx-auto px-6 pb-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <div class="lg:col-span-7 xl:col-span-8 bg-white p-6 rounded-2xl shadow-sm border border-purple-100">
                <div class="flex justify-between items-center mb-6 border-b border-gray-100 pb-4">
                    <h3 class="text-lg font-bold text-purple-950 flex items-center gap-2">
                        🍰 Daftar Menu
                    </h3>
                    <span class="text-xs font-semibold bg-gray-100 text-gray-500 px-2.5 py-1 rounded-md">10 Items Ready</span>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    
                    <div class="border border-purple-100/70 rounded-2xl p-4 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 text-base mb-1">Signature Sourdough</h4>
                            <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 45.000</p>
                            <p class="text-[11px] text-gray-400 mb-4">Stok: 10 pcs</p>
                        </div>
                        <button onclick="addToCart('Signature Sourdough', 45000)" class="w-full text-white py-2.5 rounded-xl text-xs font-bold transition opacity-90 hover:opacity-100 shadow-sm" style="background-color: #d8b4fe; color: #581c87;">+ Tambah</button>
                    </div>

                    <div class="border border-purple-100/70 rounded-2xl p-4 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 text-base mb-1">Butter Croissant</h4>
                            <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 22.000</p>
                            <p class="text-[11px] text-gray-400 mb-4">Stok: 25 pcs</p>
                        </div>
                        <button onclick="addToCart('Butter Croissant', 22000)" class="w-full text-white py-2.5 rounded-xl text-xs font-bold transition opacity-90 hover:opacity-100 shadow-sm" style="background-color: #d8b4fe; color: #581c87;">+ Tambah</button>
                    </div>

                    <div class="border border-purple-100/70 rounded-2xl p-4 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 text-base mb-1">Choco Chip Softie</h4>
                            <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 15.000</p>
                            <p class="text-[11px] text-gray-400 mb-4">Stok: 40 pcs</p>
                        </div>
                        <button onclick="addToCart('Choco Chip Softie', 15000)" class="w-full text-white py-2.5 rounded-xl text-xs font-bold transition opacity-90 hover:opacity-100 shadow-sm" style="background-color: #d8b4fe; color: #581c87;">+ Tambah</button>
                    </div>

                    <div class="border border-purple-100/70 rounded-2xl p-4 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 text-base mb-1">NY Cheesecake Slice</h4>
                            <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 35.000</p>
                            <p class="text-[11px] text-gray-400 mb-4">Stok: 12 pcs</p>
                        </div>
                        <button onclick="addToCart('NY Cheesecake Slice', 35000)" class="w-full text-white py-2.5 rounded-xl text-xs font-bold transition opacity-90 hover:opacity-100 shadow-sm" style="background-color: #d8b4fe; color: #581c87;">+ Tambah</button>
                    </div>

                    <div class="border border-purple-100/70 rounded-2xl p-4 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 text-base mb-1">Buttery Brioche Bread</h4>
                            <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 38.000</p>
                            <p class="text-[11px] text-gray-400 mb-4">Stok: 3996</p>
                        </div>
                        <button onclick="addToCart('Buttery Brioche Bread', 38000)" class="w-full text-white py-2.5 rounded-xl text-xs font-bold transition opacity-90 hover:opacity-100 shadow-sm" style="background-color: #d8b4fe; color: #581c87;">+ Tambah</button>
                    </div>

                    <div class="border border-purple-100/70 rounded-2xl p-4 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 text-base mb-1">Pistachio Cromboloni</h4>
                            <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 28.000</p>
                            <p class="text-[11px] text-gray-400 mb-4">Stok: 2997</p>
                        </div>
                        <button onclick="addToCart('Pistachio Cromboloni', 28000)" class="w-full text-white py-2.5 rounded-xl text-xs font-bold transition opacity-90 hover:opacity-100 shadow-sm" style="background-color: #d8b4fe; color: #581c87;">+ Tambah</button>
                    </div>

                    <div class="border border-purple-100/70 rounded-2xl p-4 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 text-base mb-1">Matcha Cream Bun</h4>
                            <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 20.000</p>
                            <p class="text-[11px] text-gray-400 mb-4">Stok: 1996</p>
                        </div>
                        <button onclick="addToCart('Matcha Cream Bun', 20000)" class="w-full text-white py-2.5 rounded-xl text-xs font-bold transition opacity-90 hover:opacity-100 shadow-sm" style="background-color: #d8b4fe; color: #581c87;">+ Tambah</button>
                    </div>

                    <div class="border border-purple-100/70 rounded-2xl p-4 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 text-base mb-1">Almond Croissant</h4>
                            <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 26.000</p>
                            <p class="text-[11px] text-gray-400 mb-4">Stok: 2999</p>
                        </div>
                        <button onclick="addToCart('Almond Croissant', 26000)" class="w-full text-white py-2.5 rounded-xl text-xs font-bold transition opacity-90 hover:opacity-100 shadow-sm" style="background-color: #d8b4fe; color: #581c87;">+ Tambah</button>
                    </div>

                    <div class="border border-purple-100/70 rounded-2xl p-4 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 text-base mb-1">Korean Garlic Bread</h4>
                            <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 25.000</p>
                            <p class="text-[11px] text-gray-400 mb-4">Stok: 2999</p>
                        </div>
                        <button onclick="addToCart('Korean Garlic Bread', 25000)" class="w-full text-white py-2.5 rounded-xl text-xs font-bold transition opacity-90 hover:opacity-100 shadow-sm" style="background-color: #d8b4fe; color: #581c87;">+ Tambah</button>
                    </div>

                    <div class="border border-purple-100/70 rounded-2xl p-4 bg-white hover:border-purple-300 hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 text-base mb-1">Classic Cinnamon Roll</h4>
                            <p class="text-xs text-purple-600 font-semibold mb-1">Harga: Rp 22.000</p>
                            <p class="text-[11px] text-gray-400 mb-4">Stok: 2499</p>
                        </div>
                        <button onclick="addToCart('Classic Cinnamon Roll', 22000)" class="w-full text-white py-2.5 rounded-xl text-xs font-bold transition opacity-90 hover:opacity-100 shadow-sm" style="background-color: #d8b4fe; color: #581c87;">+ Tambah</button>
                    </div>

                </div>
            </div>

            <div class="lg:col-span-5 xl:col-span-4 bg-white p-6 rounded-2xl shadow-sm border border-purple-100 flex flex-col justify-between h-fit lg:sticky lg:top-6">
                <div>
                    <h3 class="text-lg font-bold mb-4 border-b border-gray-100 pb-3 text-purple-950 flex items-center gap-2">
                        🛍️ Struk Belanja
                    </h3>
                    <div class="grid grid-cols-12 text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2 px-1">
                        <div class="col-span-6">Item</div>
                        <div class="col-span-2 text-center">Qty</div>
                        <div class="col-span-4 text-right">Total</div>
                    </div>
                    <div id="cart-container" class="space-y-3 mb-6 max-h-[320px] overflow-y-auto pr-1"></div>
                </div>

                <div class="border-t border-gray-100 pt-4 space-y-4">
                    <div class="p-4 rounded-xl space-y-1" style="background-color: #f3e8ff;">
                        <span class="text-xs font-bold uppercase tracking-wide text-purple-700 block">Total Harus Dibayar</span>
                        <span id="summary-total" class="text-2xl font-extrabold text-purple-950">Rp 0</span>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wide block">Jumlah Uang Pembayaran</label>
                        <input type="number" id="cash-input" oninput="calculateChange()" class="w-full px-4 py-3 rounded-xl border border-purple-100 focus:outline-none focus:ring-2 focus:ring-purple-300 text-base font-semibold" placeholder="Masukkan nominal uang...">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-gray-500 uppercase tracking-wide block">Kembalian</label>
                        <div id="change-display" class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-100 text-base font-bold text-gray-400">Rp 0</div>
                    </div>
                    <button onclick="processPayment()" class="w-full text-white py-3.5 rounded-xl font-bold mt-2 shadow-sm transition hover:opacity-95 text-sm tracking-wide bg-purple-600">
                        💳 Proses Bayar & Cetak
                    </button>
                </div>
            </div>

        </div>
    </div>

    <script>
        let cart = [];
        let grandTotal = 0;

        function formatRupiah(number) { return 'Rp ' + number.toLocaleString('id-ID'); }

        function addToCart(name, price) {
            const existingItem = cart.find(item => item.name === name);
            if (existingItem) { existingItem.quantity += 1; } 
            else { cart.push({ name, price, quantity: 1 }); }
            renderCart();
        }

        function removeFromCart(name) {
            cart = cart.filter(item => item.name !== name);
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cart-container');
            container.innerHTML = '';
            if (cart.length === 0) {
                container.innerHTML = `<div class="text-center py-12 text-gray-400 text-xs italic">Keranjang Kosong</div>`;
                grandTotal = 0;
                document.getElementById('summary-total').innerText = 'Rp 0';
                calculateChange();
                return;
            }
            let total = 0;
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                const row = document.createElement('div');
                row.className = 'grid grid-cols-12 items-center text-xs text-gray-700 py-1 border-b border-gray-50/50';
                row.innerHTML = `
                    <div class="col-span-6 pr-2">
                        <span class="font-semibold text-gray-800 block">${item.name}</span>
                        <span class="text-[10px] text-gray-400">${formatRupiah(item.price)}</span>
                    </div>
                    <div class="col-span-2 text-center font-medium text-gray-600">${item.quantity}</div>
                    <div class="col-span-4 text-right font-bold text-gray-800 flex items-center justify-end gap-1.5">
                        <span>${formatRupiah(itemTotal)}</span>
                        <button onclick="removeFromCart('${item.name}')" class="text-gray-300 hover:text-red-500 text-[10px]">✕</button>
                    </div>`;
                container.appendChild(row);
            });
            grandTotal = total;
            document.getElementById('summary-total').innerText = formatRupiah(grandTotal);
            calculateChange();
        }

        function calculateChange() {
            const cashInput = document.getElementById('cash-input').value;
            const changeDisplay = document.getElementById('change-display');
            if (!cashInput || cart.length === 0) {
                changeDisplay.innerText = 'Rp 0';
                changeDisplay.className = "w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-100 text-base font-bold text-gray-400";
                return;
            }
            const cashAmount = parseFloat(cashInput);
            const change = cashAmount - grandTotal;
            if (change >= 0) {
                changeDisplay.innerText = formatRupiah(change);
                changeDisplay.className = "w-full px-4 py-3 bg-emerald-50 rounded-xl border border-emerald-100 text-base font-bold text-emerald-600";
            } else {
                changeDisplay.innerText = 'Uang Tidak Cukup';
                changeDisplay.className = "w-full px-4 py-3 bg-red-50 rounded-xl border border-red-100 text-base font-bold text-red-500";
            }
        }

        function processPayment() {
            if (cart.length === 0) return alert('Keranjang masih kosong.');
            const cashInput = document.getElementById('cash-input').value;
            if (!cashInput || parseFloat(cashInput) < grandTotal) return alert('Uang pembayaran kurang.');
            alert('Transaksi Berhasil!');
            document.getElementById('cash-input').value = '';
            cart = []; renderCart();
        }
        renderCart();
    </script>
</body>
</html>