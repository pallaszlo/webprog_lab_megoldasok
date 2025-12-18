<?php
$url = 'https://fakestoreapi.com/products';

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
$response = curl_exec($ch);
curl_close($ch);

$products = json_decode($response, true);
//print_r($products);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Termékek</title>
</head>
<body>
    <h2>Termékek listája</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Terméknév</th>
            <th>Ár</th>
            <th>Kategória</th>
            <th>Kép</th>
        </tr>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?php echo $product['id']; ?></td>
                <td><?php echo $product['title']; ?></td>
                <td><?php echo $product['price']; ?></td>
                <td><?php echo $product['category']; ?></td>
                <td><img src="<?php echo $product['image']; ?>" width="50" height="50"></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
