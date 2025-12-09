<?= $this->extend('template') ?>

<?= $this->section('content') ?>
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-pink-cute mb-8 text-center">💳 Checkout</h1>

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

        <?php if (isset($errors) && !empty($errors)): ?>
        <div class="alert alert-error mb-6">
            <span class="text-red-600 font-bold">✗</span>
            <ul class="text-red-700">
                <?php foreach ($errors as $error): ?>
                <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Order Summary -->
            <div class="bg-white rounded-3xl shadow-xl p-6">
                <h2 class="text-2xl font-bold text-pink-cute mb-6">📋 Ringkasan Pesanan</h2>

                <div class="space-y-4">
                    <?php foreach ($cart as $item): ?>
                    <div class="flex justify-between items-center border-b border-pink-100 pb-4">
                        <div class="flex-1">
                            <h3 class="font-bold text-pink-cute"><?= $item['name'] ?></h3>
                            <p class="text-sm text-gray-600">Jumlah: <?= $item['quantity'] ?> x Rp <?= number_format($item['price'], 0, ',', '.') ?></p>
                            <?php if (!empty($item['notes'])): ?>
                            <p class="text-sm text-gray-500">Catatan: <?= $item['notes'] ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="text-lg font-bold text-pink-cute">
                            Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-6 pt-6 border-t border-pink-200">
                    <div class="flex justify-between items-center text-2xl font-bold text-pink-cute">
                        <span>Total:</span>
                        <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>

            <!-- Informasi pelanggan -->
            <div class="bg-white rounded-3xl shadow-xl p-6">
                <h2 class="text-2xl font-bold text-pink-cute mb-6">👤 Informasi Pelanggan</h2>

                <form action="<?= base_url('checkout') ?>" method="POST">
                    <div class="space-y-4">
                        <div class="form-control">
                            <label class="label">
                                <span class="label-text text-pink-cute font-bold">Nama Lengkap *</span>
                            </label>
                            <input type="text" name="customer_name" value="<?= old('customer_name') ?>"
                                   class="input input-bordered bg-white" placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="form-control">
                            <label class="label">
                                <span class="label-text text-pink-cute font-bold">Email *</span>
                            </label>
                            <input type="email" name="customer_email" value="<?= old('customer_email') ?>"
                                   class="input input-bordered bg-white" placeholder="email@example.com" required>
                        </div>

                        <div class="form-control">
                            <label class="label">
                                <span class="label-text text-pink-cute font-bold">Nomor Telepon *</span>
                            </label>
                            <input type="tel" name="customer_phone" value="<?= old('customer_phone') ?>"
                                   class="input input-bordered bg-white" placeholder="081234567890" required>
                        </div>

                        <div class="form-control">
                            <label class="label">
                                <span class="label-text text-pink-cute font-bold">Catatan Tambahan</span>
                            </label>
                            <textarea name="notes" class="textarea textarea-bordered bg-white h-24"
                                      placeholder="Catatan khusus untuk pesanan Anda..."><?= old('notes') ?></textarea>
                        </div>
                    </div>

                    <div class="mt-8 space-y-4">
                        <button type="submit" class="btn btn-pink btn-lg w-full">
                            💖 Buat Pesanan
                        </button>

                        <a href="<?= base_url('cart') ?>" class="btn btn-ghost w-full">
                            ← Kembali ke Keranjang
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
