<?= $this->extend('template') ?>

<?= $this->section('content') ?>
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-5xl font-bold text-pink-cute mb-4">🎀 Menu Dessert Kami</h1>
        <p class="text-gray-600 text-lg">Pilih dessert favoritmu dari koleksi kami yang super cute!</p>
    </div>

    <!-- Category Filter -->
    <div class="flex flex-wrap gap-2 justify-center mb-8">
        <a href="<?= base_url('products') ?>" class="btn <?= !$category ? 'btn-pink' : 'btn-ghost' ?>">
            Semua
        </a>
        <?php foreach ($categories as $cat): ?>
        <a href="<?= base_url('products/' . $cat['category']) ?>" 
           class="btn <?= $category == $cat['category'] ? 'btn-pink' : 'btn-ghost' ?>">
            <?= $cat['category'] ?>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <?php foreach ($products as $product): ?>
        <div class="card bg-white shadow-lg hover:shadow-2xl transition-all duration-300">
            <figure class="px-6 pt-6">
                <div class="w-full h-48 bg-pink-100 rounded-2xl relative overflow-hidden flex items-center justify-center group">
                    
                    <?php if (!empty($product['image'])): ?>
                        <img src="<?= base_url('images/' . $product['image']) ?>" 
                            alt="<?= $product['name'] ?>" 
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            
                        <span class="text-6xl hidden">🍰</span>
                        
                    <?php else: ?>
                        <span class="text-6xl">🍰</span>
                    <?php endif; ?>

                    <div class="badge badge-secondary absolute top-2 right-2 z-10">New</div>
                </div>
            </figure>
            <div class="card-body">
                <h2 class="card-title text-pink-cute"><?= $product['name'] ?></h2>
                <p class="text-gray-600 text-sm"><?= $product['description'] ?></p>
                <div class="card-actions justify-between items-center mt-4">
                    <div>
                        <span class="text-2xl font-bold text-pink-cute">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                    </div>
                    <div class="flex gap-2">
                        <a href="<?= base_url('detail/' . $product['id']) ?>" class="btn btn-outline btn-pink btn-sm">
                            Beli Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Empty State -->
    <?php if (empty($products)): ?>
    <div class="text-center py-12">
        <div class="text-6xl mb-4">😢</div>
        <h3 class="text-2xl font-bold text-gray-600 mb-2">Produk tidak ditemukan</h3>
        <p class="text-gray-500">Coba pilih kategori lain atau hubungi kami untuk info lebih lanjut</p>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>