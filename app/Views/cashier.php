<?= $this->extend('template') ?>

<?= $this->section('content') ?>
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-pink-cute mb-8 text-center">💰 Kasir</h1>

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

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Order Details -->
            <div class="bg-white rounded-3xl shadow-xl p-6">
                <h2 class="text-2xl font-bold text-pink-cute mb-6">📋 Detail Pesanan #<?= $order['id'] ?></h2>

                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="font-bold text-pink-cute">Status:</span>
                        <span class="badge badge-lg
                            <?php
                            switch($order['status']) {
                                case 'pending': echo 'badge-warning'; break;
                                case 'confirmed': echo 'badge-info'; break;
                                case 'paid': echo 'badge-success'; break;
                                case 'completed': echo 'badge-success'; break;
                                case 'cancelled': echo 'badge-error'; break;
                            }
                            ?>">
                            <?php
                            switch($order['status']) {
                                case 'pending': echo 'Menunggu'; break;
                                case 'confirmed': echo 'Dikonfirmasi'; break;
                                case 'paid': echo 'Dibayar'; break;
                                case 'completed': echo 'Selesai'; break;
                                case 'cancelled': echo 'Dibatalkan'; break;
                            }
                            ?>
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="font-bold text-pink-cute">Nama:</span>
                        <span><?= $order['customer_name'] ?></span>
                    </div>

                    <div class="flex justify-between">
                        <span class="font-bold text-pink-cute">Email:</span>
                        <span><?= $order['customer_email'] ?></span>
                    </div>

                    <div class="flex justify-between">
                        <span class="font-bold text-pink-cute">Telepon:</span>
                        <span><?= $order['customer_phone'] ?></span>
                    </div>

                    <div class="flex justify-between">
                        <span class="font-bold text-pink-cute">Tanggal:</span>
                        <span><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
                    </div>

                    <?php if (!empty($order['notes'])): ?>
                    <div class="border-t border-pink-100 pt-4">
                        <span class="font-bold text-pink-cute">Catatan:</span>
                        <p class="mt-2 text-gray-600"><?= $order['notes'] ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-3xl shadow-xl p-6">
                <h2 class="text-2xl font-bold text-pink-cute mb-6">🛒 Item Pesanan</h2>

                <div class="space-y-4">
                    <?php foreach ($orderItems as $item): ?>
                    <div class="flex justify-between items-center border-b border-pink-100 pb-4">
                        <div class="flex-1">
                            <h3 class="font-bold text-pink-cute"><?= $item['product_name'] ?></h3>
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
                        <span>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cashier Actions -->
        <div class="mt-8 bg-white rounded-3xl shadow-xl p-6">
            <h2 class="text-2xl font-bold text-pink-cute mb-6 text-center">🎯 Aksi Kasir</h2>

            <?php if ($order['status'] === 'pending'): ?>
            <div class="alert alert-info mb-6">
                <span class="text-blue-600 font-bold">ℹ️</span>
                <span class="text-blue-700">Pesanan menunggu konfirmasi. Silakan konfirmasi pesanan terlebih dahulu.</span>
            </div>
            <?php elseif ($order['status'] === 'confirmed'): ?>
            <div class="alert alert-warning mb-6">
                <span class="text-yellow-600 font-bold">⚠️</span>
                <span class="text-yellow-700">Pesanan telah dikonfirmasi. Silakan proses pembayaran.</span>
            </div>
            <?php elseif ($order['status'] === 'paid'): ?>
            <div class="alert alert-success mb-6">
                <span class="text-green-600 font-bold">✅</span>
                <span class="text-green-700">Pembayaran telah berhasil diproses!</span>
            </div>
            <?php endif; ?>

            <div class="flex justify-center space-x-4">
                <?php if ($order['status'] === 'pending'): ?>
                <form action="<?= base_url('cashier/' . $order['id']) ?>" method="POST" class="inline">
                    <input type="hidden" name="action" value="confirm">
                    <button type="submit" class="btn btn-info btn-lg">
                        ✅ Konfirmasi Pesanan
                    </button>
                </form>
                <?php endif; ?>

                <?php if (in_array($order['status'], ['pending', 'confirmed'])): ?>
                <form action="<?= base_url('cashier/' . $order['id']) ?>" method="POST" class="inline">
                    <input type="hidden" name="action" value="pay">
                    <button type="submit" class="btn btn-success btn-lg">
                        💰 Proses Pembayaran
                    </button>
                </form>
                <?php endif; ?>

                <a href="<?= base_url('/') ?>" class="btn btn-ghost btn-lg">
                    🏠 Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
