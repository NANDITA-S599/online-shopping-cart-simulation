<?php
session_start();

$products = [
    1 => ["name" => "T-Shirt", "price" => 499],
    2 => ["name" => "Jeans", "price" => 999],
    3 => ["name" => "Shoes", "price" => 1499],
    4 => ["name" => "Cap", "price" => 299],
    5 => ["name" => "Jacket", "price" => 1999],
    6 => ["name" => "Socks (Pack of 5)", "price" => 249],
    7 => ["name" => "Sweater", "price" => 1299],
    8 => ["name" => "Backpack", "price" => 899],
    9 => ["name" => "Belt", "price" => 399],
    10 => ["name" => "Sunglasses", "price" => 799],
    11 => ["name" => "Watch", "price" => 2499],
    12 => ["name" => "Shoes Laces (Pack of 2)", "price" => 149]
];

$cart = $_SESSION['cart'] ?? [];

/* Remove item */
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit;
}

/* Clear cart */
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Your Cart</h1>

<?php if (empty($cart)) { ?>
    <p>Cart is empty. <a href="index.php">Shop Now</a></p>
<?php } else { ?>

<table>
<tr>
    <th>Product</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php
$grand = 0;
foreach ($cart as $id => $qty) {

    if (!isset($products[$id])) continue;

    $price = $products[$id]['price'];
    $total = $price * $qty;
    $grand += $total;
?>
<tr>
    <td><?php echo $products[$id]['name']; ?></td>
    <td>₹<?php echo number_format($price); ?></td>
    <td><?php echo $qty; ?></td>
    <td>₹<?php echo number_format($total); ?></td>
    <td><a href="cart.php?remove=<?php echo $id; ?>">Remove</a></td>
</tr>
<?php } ?>

</table>

<h2>Grand Total: ₹<?php echo number_format($grand); ?></h2>
<a href="index.php">Continue Shopping</a> |
<a href="cart.php?clear=1">Clear Cart</a>

<?php } ?>

</body>
</html>