@extends('layouts.app')

@section('header', 'Transaksi Penjualan Baru')

@section('content')
    <div class="grid grid-cols-3 gap-6">
        <!-- Form Produk -->
        <div class="col-span-2">
            <div class="card mb-6">
                <h3 class="text-lg font-bold text-primary mb-4">Pilih Produk</h3>
                <form id="add-product-form" class="space-y-4">
                    <div>
                        <label for="product_id" class="block text-sm font-medium text-primary mb-2">Produk</label>
                        <select id="product_id" class="form-control" required>
                            <option value="">Pilih produk...</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}">
                                    {{ $product->code }} - {{ $product->name }} (Rp {{ number_format($product->selling_price, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="quantity" class="block text-sm font-medium text-primary mb-2">Jumlah</label>
                        <input type="number" id="quantity" class="form-control" min="1" value="1" required>
                    </div>

                    <button type="submit" class="btn-primary w-full">Tambah ke Keranjang</button>
                </form>
            </div>

            <!-- Keranjang -->
            <div class="card">
                <h3 class="text-lg font-bold text-primary mb-4">Keranjang</h3>
                <div id="cart-items" class="space-y-3">
                    <p class="text-secondary text-center py-8">Keranjang kosong</p>
                </div>
            </div>
        </div>

        <!-- Summary -->
        <div class="col-span-1">
            <form action="{{ route('transactions.store') }}" method="POST" class="card sticky top-20">
                @csrf

                <h3 class="text-lg font-bold text-primary mb-6">Ringkasan Transaksi</h3>

                <!-- Member Selection -->
                <div class="mb-4">
                    <label for="member_id" class="block text-sm font-medium text-primary mb-2">Member (Opsional)</label>
                    <select id="member_id" name="member_id" class="form-control">
                        <option value="">Non-Member</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" data-discount="{{ $member->getDiscountPercentage() }}">
                                {{ $member->member_number }} - {{ $member->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Summary Info -->
                <div class="space-y-3 border-t border-b border-border py-4 mb-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-secondary">Subtotal:</span>
                        <span class="font-semibold text-primary" id="subtotal">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-secondary">Diskon (<span id="discount-percent">0</span>%):</span>
                        <span class="font-semibold text-red-600" id="discount-amount">- Rp 0</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold">
                        <span class="text-primary">Total:</span>
                        <span class="text-primary" id="total">Rp 0</span>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="mb-4">
                    <label for="payment_method" class="block text-sm font-medium text-primary mb-2">Metode Pembayaran</label>
                    <select name="payment_method" class="form-control" required>
                        <option value="cash">Tunai</option>
                        <option value="card">Kartu Kredit</option>
                        <option value="transfer">Transfer Bank</option>
                    </select>
                </div>

                <!-- Hidden Items Input -->
                <input type="hidden" id="items-input" name="items" value="[]">

                <button type="submit" class="btn-primary w-full" id="checkout-btn" disabled>Proses Transaksi</button>
            </form>
        </div>
    </div>

    <script>
        let cartItems = [];

        document.getElementById('add-product-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const productId = document.getElementById('product_id').value;
            const quantity = parseInt(document.getElementById('quantity').value);
            const select = document.getElementById('product_id');
            const option = select.options[select.selectedIndex];
            const price = parseFloat(option.dataset.price);
            const productName = option.text;

            const existingItem = cartItems.find(item => item.product_id == productId);
            
            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                cartItems.push({
                    product_id: productId,
                    quantity: quantity,
                    unit_price: price,
                    subtotal: price * quantity,
                    name: productName
                });
            }

            updateCart();
            document.getElementById('add-product-form').reset();
        });

        function updateCart() {
            const cartDiv = document.getElementById('cart-items');
            
            if (cartItems.length === 0) {
                cartDiv.innerHTML = '<p class="text-secondary text-center py-8">Keranjang kosong</p>';
                document.getElementById('checkout-btn').disabled = true;
                return;
            }

            cartDiv.innerHTML = cartItems.map((item, index) => `
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded border border-border">
                    <div class="flex-1">
                        <p class="font-semibold text-sm text-primary">${item.name}</p>
                        <p class="text-xs text-secondary">${item.quantity} x Rp ${item.unit_price.toLocaleString('id-ID')}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-primary">Rp ${item.subtotal.toLocaleString('id-ID')}</p>
                        <button type="button" onclick="removeItem(${index})" class="text-red-600 text-xs hover:underline">Hapus</button>
                    </div>
                </div>
            `).join('');

            updateSummary();
            document.getElementById('checkout-btn').disabled = false;
        }

        function removeItem(index) {
            cartItems.splice(index, 1);
            updateCart();
        }

        function updateSummary() {
            const subtotal = cartItems.reduce((sum, item) => sum + item.subtotal, 0);
            const discountPercent = parseFloat(document.getElementById('member_id').options[document.getElementById('member_id').selectedIndex].dataset.discount || 0);
            const discountAmount = (subtotal * discountPercent) / 100;
            const total = subtotal - discountAmount;

            document.getElementById('subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('discount-percent').textContent = discountPercent.toFixed(0);
            document.getElementById('discount-amount').textContent = '- Rp ' + discountAmount.toLocaleString('id-ID');
            document.getElementById('total').textContent = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('items-input').value = JSON.stringify(cartItems);
        }

        document.getElementById('member_id').addEventListener('change', updateSummary);
    </script>
@endsection