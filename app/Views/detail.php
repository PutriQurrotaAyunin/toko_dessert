<?= $this->extend('template') ?>

<?= $this->section('content') ?>
<div class="container mx-auto px-4 py-8">
    <div class="hero min-h-screen bg-pink-50 rounded-3xl">
        <div class="hero-content flex-col lg:flex-row gap-12">
            <!-- Product Image -->
            <div class="w-full lg:w-1/2">
                <div class="w-full h-96 bg-pink-200 rounded-3xl flex items-center justify-center">
                    <span class="text-9xl">🍰</span>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="w-full lg:w-1/2">
                <h1 class="text-5xl font-bold text-pink-cute mb-4"><?= $product['name'] ?></h1>
                <p class="text-3xl font-bold text-pink-cute mb-6">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                
                <p class="text-gray-700 text-lg mb-6 leading-relaxed">
                    <?= $product['description'] ?>
                </p>
                
                <div class="space-y-4 mb-8">
                    <div class="badge badge-lg badge-pink text-black p-4">✨ Bahan Premium</div>
                    <div class="badge badge-lg badge-pink text-black p-4">🎀 Desain Cute</div>
                    <div class="badge badge-lg badge-pink text-black p-4">💖 Fresh Daily</div>
                </div>
                
                <!-- Order Form -->
                <form action="<?= base_url('cart/add') ?>" method="POST" class="card bg-white shadow-xl">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <div class="card-body">
                        <h3 class="card-title text-pink-cute mb-4">Pesan Sekarang! 🛒</h3>

                        <div class="form-control mb-4">
                            <label class="label">
                                <span class="label-text text-pink-cute font-bold">Jumlah</span>
                            </label>
                            <div class="join">
                                <button type="button" class="btn join-item bg-pink-100 text-pink-cute" id="decrease-btn">-</button>
                                <input type="number" name="quantity" id="quantity-input" class="input input-bordered join-item text-center w-20" value="1" min="1" />
                                <button type="button" class="btn join-item bg-pink-100 text-pink-cute" id="increase-btn">+</button>
                            </div>
                        </div>

                        <div class="form-control mb-4">
                            <label class="label">
                                <span class="label-text text-pink-cute font-bold">Catatan Khusus</span>
                            </label>
                            <textarea name="notes" class="textarea textarea-bordered bg-white" placeholder="Contoh: Tambah sprinkles warna pink..."></textarea>
                        </div>

                        <div class="card-actions">
                            <button type="submit" class="btn btn-pink flex-1">
                                💖 Tambah ke Keranjang
                            </button>
                            <a href="<?= base_url('cart') ?>" class="btn btn-outline btn-pink flex-1">
                                🛒 Lihat Keranjang
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const decreaseBtn = document.getElementById('decrease-btn');
    const increaseBtn = document.getElementById('increase-btn');
    const quantityInput = document.getElementById('quantity-input');

    decreaseBtn.addEventListener('click', function() {
        let currentValue = parseInt(quantityInput.value);
        if (currentValue > 1) {
            quantityInput.value = currentValue - 1;
        }
    });

    increaseBtn.addEventListener('click', function() {
        let currentValue = parseInt(quantityInput.value);
        quantityInput.value = currentValue + 1;
    });
});
</script>
