<?php
session_start();

// ===== ADATOK =====
$products = [
    1 => ['name' => 'Laptop', 'price' => 250000],
    2 => ['name' => 'Egér', 'price' => 5000],
    3 => ['name' => 'Billentyűzet', 'price' => 15000],
    4 => ['name' => 'Monitor', 'price' => 80000],
    5 => ['name' => 'Fejhallgató', 'price' => 12000]
];

// ===== FÜGGVÉNYEK =====
function addToCart($productId, $productData) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity']++;
    } else {
        $_SESSION['cart'][$productId] = [
            'name' => $productData['name'],
            'price' => $productData['price'],
            'quantity' => 1
        ];
    }
}

function removeFromCart($productId) {
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
}

function getCartTotal() {
    $total = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }
    }
    return $total;
}

function getCartItemCount() {
    $count = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $count += $item['quantity'];
        }
    }
    return $count;
}

// ===== FORM FELDOLGOZÁS =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_to_cart'])) {
        $product_id = (int)$_POST['product_id'];
        if (isset($products[$product_id])) {
            addToCart($product_id, $products[$product_id]);
        }
    } elseif (isset($_POST['remove'])) {
        $product_id = (int)$_POST['product_id'];
        removeFromCart($product_id);
    } elseif (isset($_POST['clear_cart'])) {
        $_SESSION['cart'] = [];
    }

    header('Location: index.php');
    exit;
}

// ===== ADATOK ELŐKÉSZÍTÉSE =====
$cart = $_SESSION['cart'] ?? [];
$cart_total = getCartTotal();
$cart_count = getCartItemCount();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Bevásárlókosár - Munkamenet</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>
<h1>Bevásárlókosár - Munkamenet</h1>

<h2>Termékek</h2>
<table>
    <tr>
        <th>Termék</th>
        <th>Ár (Ft)</th>
        <th>Akció</th>
    </tr>
    <?php foreach ($products as $id => $product): ?>
        <tr>
            <td><?= $product['name'] ?></td>
            <td><?= number_format($product['price'], 0, ',', ' ') ?></td>
            <td>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="product_id" value="<?= $id ?>">
                    <button type="submit" name="add_to_cart">Kosárba</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Kosár (<?= $cart_count ?> tétel)</h2>

<?php if (empty($cart)): ?>
    <p>A kosár üres.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Termék</th>
            <th>Ár (Ft)</th>
            <th>Mennyiség</th>
            <th>Összesen (Ft)</th>
            <th>Akció</th>
        </tr>
        <?php foreach ($cart as $product_id => $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= number_format($item['price'], 0, ',', ' ') ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['price'] * $item['quantity'], 0, ',', ' ') ?></td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="product_id" value="<?= $product_id ?>">
                        <button type="submit" name="remove">Törlés</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><strong>Végösszeg: <?= number_format($cart_total, 0, ',', ' ') ?> Ft</strong></p>

    <form method="POST">
        <button type="submit" name="clear_cart">Kosár ürítése</button>
    </form>
<?php endif; ?>
</body>
</html>