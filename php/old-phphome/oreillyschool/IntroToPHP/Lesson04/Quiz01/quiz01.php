<?php

// home url (notebook):
// http://localhost/oreillyschool/IntroToPHP/Lesson04/Quiz01/quiz01.php

$move = 0;
$color = "red";
$turns = 0;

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
    print_vars();
    if ($turns > 100) {
        #oops, infinite loop!
        echo "Abort!";
        break;
//    } else if ($move < 4 && $turns < 2) {
    } else if (True) {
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

print("--------------<br />");
print_vars();
?>
