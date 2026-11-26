<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<!--
dwight fellman
Intro to PHP
Lesson 6
Objective 1
home url: http://localhost/IntroToPHP/Lesson06/Objective01/solution.php

Create a PHP program that lists out your daily schedule, for every hour from 9AM
to 5PM. Store your schedule in an associative or numerical array, and traverse
the array with a loop to print out the time and task for each hour.

Want to show off? Create an HTML form to update your schedule too! (This last
part is optional by the way.)
-->

<html xmlns="http://www.w3.org/1999/xhtml" >
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <title>dwight fellman Intro to PHP Lesson 6 Objective 1</title>
    </head>
    <body>
        <?php
        $tasks = array(
            "09:00" => "drive to work"
            , "10:00" => "review email"
            , "11:00" => "printer driver scrum"
            , "12:00" => "lunch: view tech blogs"
            , "13:00" => "work on printer driver"
            , "14:00" => "fix bugs on camera software"
            , "15:00" => "review email"
            , "16:00" => "mentor shu-ling or kevin on c++ techniques"
            , "17:00" => "drive home"
        );
        print("daily schedule:");
        print("<br >");
        print('<table class="style1">');

        // print each key/value pair as a line in an HTML table:
        foreach ($tasks as $key => $value) {
            print('<tr>');
            print("<td>$key</td><td>$value</td>");
            print('<tr>');
        }
        print('</table>');
        ?>
    </body>
</html>
