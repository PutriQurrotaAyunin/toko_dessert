<?= $this->extend('template') ?>

<?= $this->section('content') ?>
<!-- Hero Section -->
<section class="hero min-h-screen" style="background-image: url(https://images.unsplash.com/photo-1555507036-ab794f27d2e9?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80);">
    <div class="hero-overlay bg-opacity-60 bg-pink-500"></div>
    <div class="hero-content text-center text-white">
        <div class="max-w-md">
            <h1 class="mb-5 text-5xl font-bold">Selamat Datang di Sweet Delights!</h1>
            <p class="mb-5">Tempatnya dessert enak yang gemecc dan super lezat! Setiap gigitan bikin hati happy~</p>
            <a href="<?= base_url('products') ?>" class="btn bg-pink-500 border-pink-500 text-white hover:bg-pink-600">
                Lihat Menu
            </a>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-16 bg-pink-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-pink-cute mb-4">Produk Andalan Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Dessert-dessert terfavorit yang selalu bikin customers kami ketagihan!</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($featured as $product): ?>
            <div class="card bg-white shadow-xl hover:shadow-2xl transition-all duration-300">
                <figure class="px-4 pt-4">
                    <div class="w-full h-48 bg-pink-200 rounded-xl relative overflow-hidden flex items-center justify-center group">

                        <?php if (!empty($product['image'])): ?>
                            <img src="<?= base_url('images/' . $product['image']) ?>" 
                                alt="<?= $product['name'] ?>" 
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                            <span class="text-6xl hidden">🍰</span>
                        <?php else: ?>
                            <span class="text-6xl">🍰</span>
                        <?php endif; ?>

                    </div>
                </figure>

                <div class="card-body">
                    <h3 class="card-title text-pink-cute"><?= $product['name'] ?></h3>
                    <p class="text-gray-600 text-sm"><?= substr($product['description'], 0, 80) ?>...</p>
                    <div class="card-actions justify-between items-center mt-4">
                        <span class="text-lg font-bold text-pink-cute">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                        <a href="<?= base_url('detail/' . $product['id']) ?>" class="btn btn-pink">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-pink-cute mb-4">Kategori Dessert</h2>
            <p class="text-gray-600">Pilih dessert favoritmu dari berbagai kategori yang ada!</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="card bg-pink-100 border-pink-cute border-2 text-center py-8 rounded-2xl hover:scale-105 transition-transform">
                <div class="text-4xl mb-4">🧁</div>
                <h3 class="font-bold text-pink-cute">Cupcakes</h3>
            </div>
            <div class="card bg-pink-100 border-pink-cute border-2 text-center py-8 rounded-2xl hover:scale-105 transition-transform">
                <div class="text-4xl mb-4">🍪</div>
                <h3 class="font-bold text-pink-cute">Cookies</h3>
            </div>
            <div class="card bg-pink-100 border-pink-cute border-2 text-center py-8 rounded-2xl hover:scale-105 transition-transform">
                <div class="text-4xl mb-4">🎂</div>
                <h3 class="font-bold text-pink-cute">Cakes</h3>
            </div>
            <div class="card bg-pink-100 border-pink-cute border-2 text-center py-8 rounded-2xl hover:scale-105 transition-transform">
                <div class="text-4xl mb-4">🍩</div>
                <h3 class="font-bold text-pink-cute">Donuts</h3>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-16 bg-pink-50">
    <div class="container mx-auto px-4">
        <div class="hero">
            <div class="hero-content flex-col lg:flex-row">
                <div class="w-full lg:w-1/2">
                    <div class="w-full h-96 bg-pink-200 rounded-2xl flex items-center justify-center">
                        <span class="text-8xl">🎀</span>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 lg:pl-12">
                    <h2 class="text-4xl font-bold text-pink-cute mb-6">Tentang Sweet Delights</h2>
                    <p class="text-gray-700 mb-4">
                        Sweet Delights adalah toko dessert impian yang mengusung tema pink yang super cute! 
                        Kami percaya bahwa dessert yang lucu tidak hanya enak dimata tapi juga enak di hati 💖
                    </p>
                    <p class="text-gray-700 mb-6">
                        Setiap dessert dibuat dengan bahan-bahan premium dan penuh cinta. 
                        Dari cupcake sampai donut, semuanya didesain khusus untuk membuat harimu lebih berwarna!
                    </p>
                    <div class="flex gap-4">
                        <div class="stats shadow bg-white">
                            <div class="stat">
                                <div class="stat-figure text-pink-cute">
                                    <span class="text-3xl">🍰</span>
                                </div>
                                <div class="stat-title">Produk</div>
                                <div class="stat-value text-pink-cute">5+</div>
                            </div>
                        </div>
                        <div class="stats shadow bg-white">
                            <div class="stat">
                                <div class="stat-figure text-pink-cute">
                                    <span class="text-3xl">😊</span>
                                </div>
                                <div class="stat-title">Customers</div>
                                <div class="stat-value text-pink-cute">1000+</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-pink-cute mb-4">Hubungi Kami</h2>
            <p class="text-gray-600">Pesan sekarang atau tanya-tanya dulu yuk!</p>
        </div>
        
        <div class="max-w-2xl mx-auto">
            <div class="card bg-pink-50 shadow-xl">
                <div class="card-body">
                    <form class="space-y-4">
                        <div class="form-control">
                            <label class="label">
                                <span class="label-text text-pink-cute font-bold">Nama</span>
                            </label>
                            <input type="text" placeholder="Nama kamu" class="input input-bordered bg-white" />
                        </div>
                        <div class="form-control">
                            <label class="label">
                                <span class="label-text text-pink-cute font-bold">Email</span>
                            </label>
                            <input type="email" placeholder="email@example.com" class="input input-bordered bg-white" />
                        </div>
                        <div class="form-control">
                            <label class="label">
                                <span class="label-text text-pink-cute font-bold">Pesan</span>
                            </label>
                            <textarea class="textarea textarea-bordered h-24 bg-white" placeholder="Tulis pesan kamu di sini..."></textarea>
                        </div>
                        <div class="form-control mt-6">
                            <button type="submit" class="btn btn-pink">
                                Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>