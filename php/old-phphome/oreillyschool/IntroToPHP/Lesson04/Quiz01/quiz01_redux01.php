<?php

// home url (main computer):
// http://localhost/e_php/oreillyschool/IntroToPHP/Lesson04/Quiz01/quiz01_redux01.php

$move = 0;
$color = "red";
$turns = 0;

//dlftest
function print_vars() {
    global $move;
    global $color;
    global $turns;

    print('$move: ' . $move . "<br />");
    print('$color: ' . $color . "<br />");
    print('$turns: ' . $turns . "<br />");
    print("<br />");
}

while ($move <= 10) {
    print_vars();   //dlftest
    if ($turns > 100) {
        #oops, infinite loop!
        echo "Abort!";
        break;
    } else if ($move >= 0 && $turns >= 2) {
        $move += 3;
        $color = "green";
    } else if ($move == 8 AND $color == "red") {
        $move--;
        $color = "yellow";
    } else if ($color == "yellow" XOR $move >= 7) {
        $move++;
        $color = "blue";
    } else {
        $move += 2;
        $color = "red";
    }
    $turns++;
}

//dlftest:
print("--------------<br />");
print_vars();
?>
