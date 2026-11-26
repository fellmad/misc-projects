<?php
// home url (notebook):
// http://localhost/oreillyschool/IntroToPHP/Lesson04/Objective02/objective02.php
//
// instructions:
//"Here's a fun one. Use for loops, while loops,
//and and/or control structures to make a 10 x 15
//design of the letter "T". Here's an example
//of how we'd do something similar with a capital "O":

$letter_height_rows = 15;
$letter_width_columns = 10;
$render_character = '*';

echo "<pre>";
for ($row = 0; $row < $letter_height_rows; $row++) {
    for ($column = 0; $column < $letter_width_columns; $column++) {
        switch ($row) {
            case 0:
            case 1:
            case 2:
                print($render_character);
                break;

            default:
                switch ($column) {
                    case 4:
                    case 5:
                        print($render_character);
                        break;
                    default:
                        print (' ');
                }
        }
    }
    echo "\n"; //the newline character starts the next row
}
echo "</pre>";
?>
