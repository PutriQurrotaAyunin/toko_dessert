<?= $this->extend('template') ?>

<?= $this->section('content') ?>
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-pink-cute mb-8 text-center">🛒 Keranjang Belanja</h1>

        <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success mb-6">
            <span class="text-green-600 font-bold">✓</span>
            <span class="text-green-700"><?= session()->getFlashdata('success') ?></span>
        </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error mb-6">
            <span class="text-red-600 font-bold">✗</span>
            <span class="text-red-700"><?= session()->getFlashdata('error') ?></span>
        </div>
        <?php endif; ?>

        <?php if (empty($cart)): ?>
        <div class="text-center py-16">
            <div class="text-8xl mb-4">🛒</div>
            <h2 class="text-2xl font-bold text-gray-600 mb-4">Keranjang Kosong</h2>
            <p class="text-gray-500 mb-8">Belum ada produk di keranjang belanja Anda</p>
            <a href="<?= base_url('products') ?>" class="btn btn-pink">Mulai Belanja 🎀</a>
        </div>
        <?php else: ?>
        <form action="<?= base_url('cart/update') ?>" method="POST" class="mb-8">
            <div class="bg-white rounded-3xl shadow-xl p-6 mb-6">
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr class="text-pink-cute">
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $index => $item): ?>
                            <tr class="hover">
                                <td>
                                    <div class="flex items-center space-x-3">
                                        <div class="avatar">
                                            <div class="mask mask-squircle w-12 h-12 bg-pink-200 flex items-center justify-center">
                                                <span class="text-2xl">🍰</span>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="font-bold text-pink-cute"><?= $item['name'] ?></div>
                                            <?php if (!empty($item['notes'])): ?>
                                            <div class="text-sm text-gray-500">Catatan: <?= $item['notes'] ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-pink-cute font-bold">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                <td>
                                    <input type="number" name="quantity[<?= $index ?>]" value="<?= $item['quantity'] ?>"
                                           class="input input-bordered input-sm w-20" min="1">
                                </td>
                                <td class="text-pink-cute font-bold">Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                                <td>
                                    <a href="<?= base_url('cart/remove/' . $index) ?>" class="btn btn-ghost btn-sm text-red-500">
                                        🗑️ Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-between items-center mt-6">
                    <button type="submit" class="btn btn-outline btn-pink" id="update-cart-btn">🔄 Perbarui Keranjang</button>
                    <div class="text-right">
                        <div class="text-lg text-gray-600">Total:</div>
                        <div class="text-3xl font-bold text-pink-cute">Rp <?= number_format($total, 0, ',', '.') ?></div>
                    </div>
                </div>
            </div>

            <div class="flex justify-between">
                <a href="<?= base_url('products') ?>" class="btn btn-ghost">← Lanjut Belanja</a>
                <a href="<?= base_url('checkout') ?>" class="btn btn-pink btn-lg">Checkout 💳</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const updateCartBtn = document.getElementById('update-cart-btn');

    updateCartBtn.addEventListener('click', function(e) {
        e.preventDefault();

        // Show loading state
        const originalText = updateCartBtn.innerHTML;
        updateCartBtn.innerHTML = '⏳ Memperbarui...';
        updateCartBtn.disabled = true;

        // Submit the form
        const form = updateCartBtn.closest('form');
        form.submit();
    });
});
</script>
