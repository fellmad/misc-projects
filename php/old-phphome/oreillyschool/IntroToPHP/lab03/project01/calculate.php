<?php

$SALES_TAX_RATE = .08; // NOT minnesota...some other place.
$TIP_RATE = .15; // groups of zero or more. hah!

$entree_selection = $_GET["entree_selection"];

$drink_prices = array(
    "none" => 0,
    "beer" => 5.00,
    "coke" => 1.50,
    "tea" => 3.00,
    "red wine" => 6.29
);

$drink_name = "none";
if (1 == $entree_selection) {
    // steak
    $drink_name = "beer";
} else if (2 == $entree_selection) {
    // salmon
    $drink_name = "coke";
} else if (3 == $entree_selection) {
    // barbecued pork
    $drink_name = "tea";
} else if (4 == $entree_selection) {
    // chicken
    $drink_name = "red wine";
}

$appetizer_name = "Shrimp Curls";
$appetizer_price = 7.95;
$drink_price = $drink_prices[$drink_name];
$entree_name = "Chicken Fried Steak";
$entree_price = 15.95;
$dessert_name = "Chocolate Volcano";
$dessert_price = 8.95;

$subtotal =
        $appetizer_price +
        $drink_price +
        $entree_price +
        $dessert_price;

$tax_amount = $subtotal * $SALES_TAX_RATE;
$tip_amount = $subtotal * $TIP_RATE;
$grand_total = $subtotal + $tax_amount + $tip_amount;

print('<body style="font-family: Helvetica,Arial,sans-serif;">');

// todo: use arrays; make this a separate function
echo "items:" . "<br/>";
echo $appetizer_name . ": " . $appetizer_price . "<br/>";
echo $drink_name . ": " . $drink_price . "<br/>";
echo $entree_name . ": " . $entree_price . "<br/>";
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