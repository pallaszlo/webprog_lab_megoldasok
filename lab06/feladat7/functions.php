<?php
// Kosár-függvények - MEGOLDÁS
//
// $_SESSION['cart'] = [
//     1 => ['quantity' => 2, 'name' => 'Laptop', 'price' => 250000],
//     3 => ['quantity' => 1, 'name' => 'Billentyűzet', 'price' => 15000],
// ];

function addToCart($productId, $productData)
{
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity']++;
    } else {
        $_SESSION['cart'][$productId] = [
            'name' => $productData['name'],
            'price' => $productData['price'],
            'quantity' => 1,
        ];
    }
}

function removeFromCart($productId)
{
    unset($_SESSION['cart'][$productId]);
}

function changeQuantity($productId, $delta)
{
    if (!isset($_SESSION['cart'][$productId])) {
        return;
    }

    $_SESSION['cart'][$productId]['quantity'] += $delta;

    if ($_SESSION['cart'][$productId]['quantity'] <= 0) {
        removeFromCart($productId);
    }
}

function getCartTotal()
{
    $total = 0;
    foreach ($_SESSION['cart'] ?? [] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function getCartItemCount()
{
    $count = 0;
    foreach ($_SESSION['cart'] ?? [] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}
