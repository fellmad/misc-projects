<?php

/* Intro to PHP
 * Lesson05   Quiz02
 * July 17, 2010
 * Dwight Fellman
 * home url: http://localhost/IntroToPHP/Lesson05/quiz02/solution.php
 */
?>

<?php

////////////////////////////////////////////////////////////////////////////////
// subtotal()
// for the given product price and shipping rate, calculate the subtotals amount:
//
//  price + shipping amount + tax amount
//
// the sales tax rate is currently hardcoded...
////////////////////////////////////////////////////////////////////////////////
function subtotal($product_price, $shipping_rate = .10) {
    $tax_rate = 0.08;
    $tax_amount = $product_price * $tax_rate;
    $shipping_amount = $shipping_rate * $product_price;
    $subtotal = $product_price + $tax_amount + $shipping_amount;
    return $subtotal;
}

////////////////////////////////////////////////////////////////////////////////
// print_lineitem()
// we are in the middle of an HTML unordered list.
// we are given a product name and price.
// emit an HTML list item that has only the product name and price.
////////////////////////////////////////////////////////////////////////////////
function print_lineitem($product_name, $price) {
    echo "<li>" . $product_name . ": $" . number_format($price, 2);
}

print('<B>Checkout</B><br />');
print('Below is a summary of the products you wish to purchase, along with totals:');
print('<br /><ul>');

$grand_total = 0.0;

$product_name = "Candle Holder";
$price = 12.95;
$shipping_rate = 0.0;
$grand_total += subtotal($price, $shipping_rate);
print_lineitem($product_name, $price);

$product_name = "Coffee Table";
$price = 99.50;
$shipping_rate = 0.10;
$grand_total += subtotal($price, $shipping_rate);
print_lineitem($product_name, $price);

$product_name = "Lamp";
$price = 42.99;
$shipping_rate = 0.10;
$grand_total += subtotal($price, $shipping_rate);
print_lineitem($product_name, $price);

print('</ul>');
print('<hr>');
print('<br />');
print('<B>Total (including tax and shipping): $');
print(number_format($grand_total, 2));
print('</B>');
?>
