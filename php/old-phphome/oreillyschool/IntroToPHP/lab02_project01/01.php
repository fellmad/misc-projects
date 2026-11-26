<?php
/* Introduction to PHP

Date: Jun 5, 2010

Lab 2, Project 1

Here are your instructions:

Create a PHP program that prints out a receipt for a restaurant meal.
Include the following:

   1. String variables for each course: appetizer, drink, entree, dessert, etc.
      Each course variable should contain the customer's menu choice (ie.
      "hamburger").
   2. A numerical variable (float or integer) in dollars for each course price.
   3. A float variable for the 8% sales tax, and another one for the customer's
      15% tip amount.

Use echo statements to list out the meal items and prices, the subtotal,
tax, tip, and grand total. Use comments to explain your code. When you're
finished, hand in your completed PHP file for grading. Good luck!

*/

$SALES_TAX_RATE = .08; // NOT minnesota...some other place.
$TIP_RATE = .15; // groups of zero or more. hah!

$appetizer_name = "Shrimp Curls";
$appetizer_price = 7.95;
$drink_name = "Extra Pale Ale";
$drink_price = 6.95;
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

// todo: use arrays; make this a separate function
echo "items:" . "<br/>";
echo $appetizer_name . ": " . $appetizer_price . "<br/>";
echo $drink_name . ": " . $drink_price . "<br/>";
echo $entree_name . ": " . $entree_price . "<br/>";
echo $dessert_name . ": " . $dessert_price . "<br/>";

// todo: learn about PHP numeric formatting...
echo  "<br/>";
echo "subtotal:    " . $subtotal . "<br/>";
echo "tax:         " . $tax_amount . "<br/>";
echo "tip:         " . $tip_amount . "<br/>";

echo  "<br/>";
echo "grand total: " . $grand_total . "<br/>";

?>