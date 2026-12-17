
<?php
session_start();
require_once 'includes/products.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Menambahkan produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $id = (int) $_POST['product_id'];

    foreach ($products as $product) {
        if ($product['id'] === $id) {
            $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
            break;
        }
    }

    header('Location: cart.php');
    exit;
}

// Memperbarui jumlah produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
    $id = (int) $_POST['update_id'];
    $quantity = (int) ($_POST['quantity'] ?? 1);

    if (isset($_SESSION['cart'][$id])) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = min($quantity, 99);
        }
    }

    header('Location: cart.php');
    exit;
}

// Menghapus produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_id'])) {
    $id = (int) $_POST['remove_id'];
    unset($_SESSION['cart'][$id]);

    header('Location: cart.php');
    exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Gadget Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-content">
        <a href="index.php" class="logo">Gadget<span>Store.</span></a>

        <nav>
            <a href="index.php">Beranda</a>
            <a href="index.php#produk">Produk</a>
            <a href="cart.php">Keranjang</a>
        </nav>
    </div>
</header>

<main class="container cart-section">

    <h1>Keranjang Belanja</h1>
    <p class="cart-subtitle">Periksa produk yang ingin kamu beli.</p>

    <?php if (empty($_SESSION['cart'])): ?>

        <div class="empty-cart">
            <div style="font-size:65px;">🛒</div>
            <h2>Keranjang masih kosong</h2>
            <p>Silakan pilih produk terlebih dahulu.</p>

            <a href="index.php#produk" class="btn-primary">
                Mulai Belanja
            </a>
        </div>

    <?php else: ?>

        <div class="cart-list">

            <?php foreach ($_SESSION['cart'] as $id => $quantity): ?>

                <?php
                $selectedProduct = null;

                foreach ($products as $product) {
                    if ($product['id'] == $id) {
                        $selectedProduct = $product;
                        break;
                    }
                }

                if (!$selectedProduct) {
                    continue;
                }

                $subtotal = $selectedProduct['price'] * $quantity;
                $total += $subtotal;
                ?>

                <div class="cart-item">

                    <div class="cart-product-icon">
                        <?= $selectedProduct['icon']; ?>
                    </div>

                    <div class="cart-product-info">
                        <h3>
                            <?= htmlspecialchars($selectedProduct['name']); ?>
                        </h3>

                        <p>
                            Rp <?= number_format($selectedProduct['price'], 0, ',', '.'); ?>
                        </p>
                    </div>

                    <form method="POST" class="quantity-form">
                        <input type="hidden" name="update_id"
                               value="<?= $id; ?>">

                        <input type="number" name="quantity"
                               value="<?= $quantity; ?>"
                               min="1" max="99" required>

                        <button type="submit" class="update-btn">
                            Update
                        </button>
                    </form>

                    <strong class="subtotal">
                        Rp <?= number_format($subtotal, 0, ',', '.'); ?>
                    </strong>

                    <form method="POST">
                        <input type="hidden" name="remove_id"
                               value="<?= $id; ?>">

                        <button type="submit" class="remove-btn">
                            Hapus
                        </button>
                    </form>

                </div>

            <?php endforeach; ?>

        </div>

        <div class="cart-summary">
            <h2>Ringkasan Belanja</h2>

            <div class="total-row">
                <span>Total Pembayaran</span>

                <strong>
                    Rp <?= number_format($total, 0, ',', '.'); ?>
                </strong>
            </div>

            <a href="checkout.php" class="btn-primary checkout-btn">
                Lanjut Checkout
            </a>

            <a href="index.php#produk" class="continue-shopping">
                ← Lanjut Belanja
            </a>
        </div>

    <?php endif; ?>

</main>

<footer>
    <p>&copy; 2026 Gadget Store. All Rights Reserved.</p>
</footer>

</body>
</html>
