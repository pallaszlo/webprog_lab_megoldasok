<?php
// Bevásárlókosár munkamenettel - MEGOLDÁS
// (tanári megoldás)

session_start();
require_once 'products.php';    // $products tömb - kész
require_once 'functions.php';   // kosár-függvények

// ---------------------------------------------------------------
// Műveletek feldolgozása (POST). Minden gomb 'action' névvel küld értéket:
//   add / increase / decrease / remove / clear
// A termék azonosítója a 'product_id' rejtett mezőben érkezik.
// ---------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = (int)($_POST['product_id'] ?? 0);

    switch ($action) {
        case 'add':
            if (isset($products[$productId])) {
                addToCart($productId, $products[$productId]);
            }
            break;

        case 'increase':
            changeQuantity($productId, 1);
            break;

        case 'decrease':
            changeQuantity($productId, -1);
            break;

        case 'remove':
            removeFromCart($productId);
            break;

        case 'clear':
            $_SESSION['cart'] = [];
            break;
    }

    // Átirányítás (Post/Redirect/Get): frissítéskor (F5) így nem megy el még egyszer a POST kérés,
    // vagyis nem kerül kétszer a kosárba ugyanaz a termék.
    header('Location: index.php');
    exit;
}

// Megjelenítéshez szükséges adatok
$cart = $_SESSION['cart'] ?? [];
$cartTotal = getCartTotal();
$cartCount = getCartItemCount();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Bevásárlókosár</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 0 10px; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        form { display: inline; }
        .badge { background: #1565c0; color: #fff; border-radius: 12px; padding: 2px 10px; font-size: 0.8em; }
    </style>
</head>
<body>
<h1>Webshop</h1>

<h2>Termékek</h2>
<table>
    <tr><th>Termék</th><th>Ár (Ft)</th><th></th></tr>
    <?php foreach ($products as $id => $product): ?>
        <tr>
            <td><?= htmlspecialchars($product['name']) ?></td>
            <td><?= number_format($product['price'], 0, ',', ' ') ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="product_id" value="<?= $id ?>">
                    <button type="submit" name="action" value="add">Kosárba</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Kosár <span class="badge"><?= $cartCount ?> tétel</span></h2>

<?php if (empty($cart)): ?>
    <p>A kosár üres.</p>
<?php else: ?>
    <table>
        <tr><th>Termék</th><th>Ár (Ft)</th><th>Mennyiség</th><th>Összesen (Ft)</th><th></th></tr>
        <?php foreach ($cart as $id => $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= number_format($item['price'], 0, ',', ' ') ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?= $id ?>">
                        <button type="submit" name="action" value="decrease">−</button>
                        <?= $item['quantity'] ?>
                        <button type="submit" name="action" value="increase">+</button>
                    </form>
                </td>
                <td><?= number_format($item['price'] * $item['quantity'], 0, ',', ' ') ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?= $id ?>">
                        <button type="submit" name="action" value="remove">Törlés</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <th colspan="3">Végösszeg</th>
            <th colspan="2"><?= number_format($cartTotal, 0, ',', ' ') ?> Ft</th>
        </tr>
    </table>

    <form method="POST">
        <button type="submit" name="action" value="clear">Kosár ürítése</button>
    </form>
<?php endif; ?>
</body>
</html>
