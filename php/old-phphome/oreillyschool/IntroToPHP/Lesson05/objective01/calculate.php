<?php

$SALES_TAX_RATE = .08;
$TIP_RATE = .15;

$drink_prices = array(
    "none" => 0,
    "beer" => 5.00,
    "coke" => 1.50,
    "tea" => 3.00,
    "red wine" => 6.29
);

$entree_price = array(
    0 => 0.00,
    1 => 13.00,
    2 => 14.00,
    3 => 15.00,
    4 => 16.00
);

$entree_name = array(
    0 => "none",
    1 => "steak",
    2 => "salmon",
    3 => "barbecued pork",
    4 => "chicken"
);

function select_beverage($dinner) {
    $drink_name = "none";
    switch ($dinner) {
        case 1:
            $drink_name = "beer";
            break;
        case 2:
            $drink_name = "coke";
            break;
        case 3:
            $drink_name = "tea";
            break;
        case 4:
            $drink_name = "red wine";
    }
    return $drink_name;
}

$entree_selection = $_GET["entree_selection"];
$drink_name = select_beverage($entree_selection);

$appetizer_name = "Shrimp Curls";
$appetizer_price = 7.95;
$drink_price = $drink_prices[$drink_name];
$dessert_name = "Chocolate Volcano";
$dessert_price = 8.95;

$subtotal =
        $appetizer_price +
        $drink_price +
        $entree_price[$entree_selection] +
        $dessert_price;

$tax_amount = $subtotal * $SALES_TAX_RATE;
$tip_amount = $subtotal * $TIP_RATE;
$grand_total = $subtotal + $tax_amount + $tip_amount;

print('<body style="font-family: Helvetica,Arial,sans-serif;">');

echo "items:" . "<br/>";
echo $appetizer_name . ": " . $appetizer_price . "<br/>";
echo $drink_name . ": " . $drink_price . "<br/>";
echo $entree_name[$entree_selection] . ": " . $entree_price[$entree_selection] . "<br/>";
echo $dessert_name . ": " . $dessert_price . "<br/>";

// todo: learn about PHP numeric formatting...
echo "<br/>";
echo "subtotal:    " . $subtotal . "<br/>";
echo "tax:         " . $tax_amount . "<br/>";
echo "tip:         " . $tip_amount . "<br/>";

echo "<br/>";
echo "grand total: " . $grand_total . "<br/>";

print('</body>');
?>