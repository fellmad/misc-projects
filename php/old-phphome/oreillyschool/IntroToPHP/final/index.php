<?php
require_once("./product.php");
require_once("./cart.php");

$cart = new Cart();
$cart->add("MILK", 2);
$cart->add("EGGS", 4);

$tot = $cart->getTotal(.06);

$q = $cart->getQuantity("EGGS");

echo 'total: ' . $tot;

?>
