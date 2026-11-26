<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<!--
dwight fellman
Intro to PHP
Lesson 6
Objective 2
home url: http://localhost/IntroToPHP/Lesson06/Objective02/solution.php

Modify the previous project to list out your weekly schedule, using a
two-dimensional array. Be sure to include the day of the week in your list.

-->

<html xmlns="http://www.w3.org/1999/xhtml" >
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <title>dwight fellman Intro to PHP Lesson 6 Objective 2</title>
    </head>
    <body>
        <?php

        ////////////////////////////////////////////////////////////////////////
        // function print_weekly_schedule()
        // 
        // print each key/value pair as a line in an HTML table:
        ////////////////////////////////////////////////////////////////////////
        function print_weekly_schedule($weekly_schedule) {
            print("weekly schedule:<br />");
            print("<br >");
            print('<table class="style1">');
            foreach ($weekly_schedule as $day => $daily_schedule) {
                print('<tr>');
                print("<td>$day</td>");
                print('<tr>');
                foreach ($daily_schedule as $hour => $task) {
                    print('<tr>');
                    print("<td></td> <td>$hour</td> <td>$task</td>");
                    print('<tr>');
                }
            }
            print('</table>');
        }

        $weekly_schedule = array(
            "Sunday" => array(
                "10:00" => "mocha + read newspaper",
                "12:00" => "lunch",
                "13:00" => "'intro to php' coursework",
                "14:00" => "'intro to php' coursework",
                "15:00" => "'intro to php' coursework"),
            "Monday" => array(
                "09:00" => "review email",
                "10:30" => "printer driver scrum",
                "12:00" => "lunch: view tech blogs",
                "13:00" => "work on printer driver",
                "14:00" => "fix bugs on camera software",
                "16:00" => "mentor shu-ling or kevin on c++ techniques"),
            "Tuesday" => array(
                "08:00" => "review email",
                "10:30" => "printer driver scrum",
                "12:00" => "lunch: view tech blogs",
                "14:00" => "fix bugs on camera software",
                "15:00" => "review email"),
            "Wednesday" => array(
                "10:00" => "review email",
                "10:30" => "printer driver scrum",
                "12:00" => "lunch: view tech blogs",
                "13:00" => "work on printer driver",
                "15:00" => "review email",
                "16:00" => "mentor shu-ling or kevin on c++ techniques"),
            "Thursday" => array(
                "10:00" => "review email",
                "10:30" => "printer driver scrum",
                "14:00" => "fix bugs on camera software",
                "15:00" => "review email"),
            "Friday" => array(
                "08:00" => "ride bike to work",
                "10:30" => "printer driver scrum",
                "13:00" => "work on printer driver",
                "15:00" => "mentor shu-ling or kevin on c++ techniques",
                "17:00" => "start relaxing for weekend"),
            "Saturday" => array(
                "08:00" => "granola",
                "10:00" => "review email",
                "13:00" => "'intro to php' coursework",
                "14:00" => "'intro to php' coursework",
                "15:00" => "'intro to php' coursework"));

        print_weekly_schedule($weekly_schedule);
        ?>
    </body>
</html>
