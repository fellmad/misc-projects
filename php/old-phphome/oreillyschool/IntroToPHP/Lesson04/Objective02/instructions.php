<?php

// home url (notebook):
// http://localhost/oreillyschool/IntroToPHP/Lesson04/Objective02/instructions.php

echo "<pre>";
for ($row = 0; $row < 15; $row++) {
    for ($column = 0; $column < 10; $column++) {
        if (($row < 2 || $row >= 13) || ($column < 2 || $column >= 8)) {
            echo "*";
        } else
            echo " ";
    }
    echo "\n"; //the newline character starts the next row
}
echo "</pre>";
?>