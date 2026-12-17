
<?php
session_start();
require_once 'includes/products.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gadget Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-content">
        <a href="index.php" class="logo">Gadget<span>Store.</span></a>

        <nav>
            <a href="index.php">Beranda</a>
            <a href="#produk">Produk</a>
            <a href="login.php">Login</a>
            <a href="register.php">Daftar</a>
            <a href="cart.php" class="cart-link">
                🛒 Keranjang (<?= array_sum($_SESSION['cart']); ?>)
            </a>
        </nav>
    </div>
</header>

<main>
    <section class="hero">
        <div class="container hero-content">
            <div>
                <p class="hero-label">WELCOME TO GADGET STORE</p>

                <h1>Lengkapi Gadget-mu dengan Aksesoris Terbaik</h1>

                <p>
                    Temukan berbagai aksesoris gadget berkualitas
                    dengan harga terjangkau.
                </p>

                <a href="#produk" class="btn-primary">
                    Belanja Sekarang
                </a>
            </div>

            <div class="hero-icon">📱</div>
        </div>
    </section>

    <section class="products-section container" id="produk">
        <div class="section-heading">
            <div>
                <p class="section-label">KOLEKSI KAMI</p>
                <h2>Produk Pilihan</h2>
            </div>

            <p>Temukan aksesoris favoritmu.</p>
        </div>

        <div class="product-grid">

            <?php foreach ($products as $product): ?>

                <div class="product-card">
                    <div class="product-image">
                        <?= $product['icon']; ?>
                    </div>

                    <div class="product-info">
                        <span class="category">
                            <?= htmlspecialchars($product['category']); ?>
                        </span>

                        <h3>
                            <?= htmlspecialchars($product['name']); ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($product['description']); ?>
                        </p>

                        <div class="product-bottom">
                            <strong>
                                Rp <?= number_format($product['price'], 0, ',', '.'); ?>
                            </strong>

                            <form action="cart.php" method="POST">
                                <input type="hidden" name="product_id"
                                       value="<?= $product['id']; ?>">

                                <button type="submit" class="add-cart">
                                    + Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>
    </section>
</main>

<footer>
    <p>&copy; 2026 Gadget Store. All Rights Reserved.</p>
</footer>

<script src="js/script.js"></script>

</body>
</html>
