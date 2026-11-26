<?php
/* Intro to PHP
 * Lesson06 Quiz01a : redo of quiz01
 * July 30, 2010
 * Dwight Fellman
 * home url: http://localhost/IntroToPHP/Lesson06/quiz01a/solution.php
 *
 * instructions:
 *
 * Keep your functions, and add a two-dimensional array that acts as a product
 * database -- it should contain the name, price, and shipping price for every
 * product -- and use list() and each() to traverse the database. Your results
 * should be the same as the original code. Don't forget to comment your code
 * to explain!
 */
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>dwight fellman Intro to PHP Lesson 6 Quiz01a: rework using lesson 5 quiz function subtotal()</title>
</head>

<body>
    <?php

    // constants for entire scope
    define("TAX_RATE", 0.08);
    define("PRICE_NAME", "price");
    define("SHIPPING_RATE_NAME", "shipping rate");

    // original function subtotal for quiz rework:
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

    ////////////////////////////////////////////////////////////////////////////
    // print_lineitem()
    //
    // for the given product database (a 2-dim array) and product name,
    // emit an HTML list item that has only the product name and price.
    ////////////////////////////////////////////////////////////////////////////
    function print_lineitem($product_db, $product_name) {
        // get the price from the nested array:
        $product_price = $product_db[$product_name][PRICE_NAME];
        echo "<li>" . $product_name . ": $" . number_format($product_price, 2);
    }

    ////////////////////////////////////////////////////////////////////////////
    // create an in-memory database of products implemented as a two-dimensional
    // PHP array object.
    //
    // the primary key is the product name...but this key is unnamed.
    // each product has a nested PHP array consisting of named array items:
    // "price" and "shipping rate".
    ////////////////////////////////////////////////////////////////////////////
    $product_db = array(
        "Candle Holder" => array(
            PRICE_NAME => 12.95,
            SHIPPING_RATE_NAME => 0.0),
        "Coffee Table" => array(
            PRICE_NAME => 99.50,
            SHIPPING_RATE_NAME => 0.10),
        "Lamp" => array(
            PRICE_NAME => 42.99,
            SHIPPING_RATE_NAME => 0.10)
    );

    print('<B>Checkout</B><br />');
    print('Below is a summary of the products you wish to purchase, along with totals:');
    print('<br /><ul>');

    $grand_total = 0.0;

    // traverse the product database. for each product, accumulate the grand
    // total, and print each line item.
    while (list($key, $value) = each($product_db)) {
        // for compatability with existing functions, get the product name from
        // the array:
        $product_name = $key;
        $product_price = $product_db[$product_name][PRICE_NAME];
        $shipping_rate = $product_db[$product_name][SHIPPING_RATE_NAME];

        // pass the entire product database into these two functions along with
        // the product name:
        $grand_total += subtotal($product_price, $shipping_rate);
        print_lineitem($product_db, $product_name);
    }

    print('</ul>');
    print('<hr>');
    print('<br />');
    print('<B>Total (including tax and shipping): $');
    print(number_format($grand_total, 2));
    print('</B>');
    ?>

</body>
