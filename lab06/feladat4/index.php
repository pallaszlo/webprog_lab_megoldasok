<?php
// Bevásárlókosár sütivel

$products = [
    ['id' => 1, 'name' => 'Laptop', 'price' => 250000],
    ['id' => 2, 'name' => 'Egér', 'price' => 5000],
    ['id' => 3, 'name' => 'Billentyűzet', 'price' => 15000],
    ['id' => 4, 'name' => 'Monitor', 'price' => 80000],
    ['id' => 5, 'name' => 'Fejhallgató', 'price' => 12000]
];

// Kosár betöltése sütikből
$cart = [];
if (isset($_COOKIE['cart'])) {
    $cart = json_decode($_COOKIE['cart'], true) ?? [];
}

// Form feldolgozása
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_to_cart'])) {
        $product_id = (int)$_POST['product_id'];

        // Termék keresése
        $product_found = false;
        foreach ($products as $product) {
            if ($product['id'] === $product_id) {
                $product_found = true;

                // Kosárban van-e már?
                $found = false;
                foreach ($cart as &$item) {
                    if ($item['id'] === $product_id) {
                        $item['qty']++;
                        $found = true;
                        break;
                    }
                }

                if (!$found) {
                    $cart[] = ['id' => $product_id, 'qty' => 1];
                }
                break;
            }
        }

        setcookie('cart', json_encode($cart), time() + (24 * 60 * 60));
    } elseif (isset($_POST['remove'])) {
        $product_id = (int)$_POST['product_id'];
        $cart = array_filter($cart, function($item) use ($product_id) {
            return $item['id'] !== $product_id;
        });
        $cart = array_values($cart);
        setcookie('cart', json_encode($cart), time() + (24 * 60 * 60));
    } elseif (isset($_POST['clear_cart'])) {
        $cart = [];
        setcookie('cart', '', time() - 3600);
    }

    header('Location: index.php');
    exit;
}

// Kosár összértékének kiszámítása
$total = 0;
$cart_items = [];
foreach ($cart as $cart_item) {
    foreach ($products as $product) {
        if ($product['id'] === $cart_item['id']) {
            $cart_items[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'qty' => $cart_item['qty']
            ];
            $total += $product['price'] * $cart_item['qty'];
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Bevásárlókosár</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h1>Bevásárlókosár</h1>

    <h2>Termékek</h2>
    <table>
        <tr>
            <th>Termék</th>
            <th>Ár (Ft)</th>
            <th>Akció</th>
        </tr>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?php echo $product['name']; ?></td>
                <td><?php echo number_format($product['price'], 0, ',', ' '); ?></td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <button type="submit" name="add_to_cart">Kosárba</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Kosár (<?php echo count($cart_items); ?> tétel)</h2>
    <?php if (empty($cart_items)): ?>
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
            <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td><?php echo $item['name']; ?></td>
                    <td><?php echo number_format($item['price'], 0, ',', ' '); ?></td>
                    <td><?php echo $item['qty']; ?></td>
                    <td><?php echo number_format($item['price'] * $item['qty'], 0, ',', ' '); ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" name="remove">Törlés</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <p><strong>Végösszeg: <?php echo number_format($total, 0, ',', ' '); ?> Ft</strong></p>

        <form method="POST">
            <button type="submit" name="clear_cart">Kosár ürítése</button>
        </form>
    <?php endif; ?>
</body>
</html>
