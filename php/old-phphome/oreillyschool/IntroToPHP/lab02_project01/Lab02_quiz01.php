<?php
    $product_name = "Area Rug";
    $description = "8x10 area rug, \"eggplant\" chenille";
    $price = 250.00;
    $rebate = 50;
    $shipping = 15; //$15 flat shipping rate
    $tax_rate = 0.08;
?>

Thank you for your purchase. Product details follow:<br></br>
<b>
<?php echo $product_name . ':'; ?>
</b>
<?php echo $description; ?>

<br>
Base Price: $<?php echo $price; ?><br>
Rebate: $<?php echo $rebate; ?><br>
Subtotal: $

<?php
    $subtotal = $price - $rebate;
    echo $subtotal;
?>

<br>
Tax @ 8%: $

<?php
    /* tax is calculated after rebate is applied. */
    $tax = ($price - $rebate) * $tax_rate;
    echo $tax;
?>

<br>
Shipping: $<?php echo $shipping; ?><br>
<b>Total: $<?php echo ($price - $rebate) + $tax + $shipping; ?></b>
