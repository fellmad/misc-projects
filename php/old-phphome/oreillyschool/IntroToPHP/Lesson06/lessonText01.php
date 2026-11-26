<!--
home url: http://localhost/IntroToPHP/Lesson06/lessonText01.php
-->

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title></title>
    </head>
    <body>
        <?php
        $names = array("scott", "kendell", "Trish", "Tony", "Mike", "Debra", "Curt");
        echo "<pre>";
        print_r($names);
        echo "</pre>";
        ?>

        <?php
        $weekly_pills = array("S" => "vitamin C",
            "M" => "Echinacea",
            "T" => "antibiotic",
            "W" => "calcium",
            "Th" => "zinc",
            "F" => "multivitamin",
            "Sa" => "alka seltzer");

        echo "<pre>";
        print_r($weekly_pills);
        echo "</pre>";

        //assign a new pill to Thursday
        $weekly_pills["Th"] = 'aspirin';

        //Does Thursday correspond to index 4?  Let's see...
        $weekly_pills[4] = 'garlic';

        //Let's be lazy and see what happens...
        $weekly_pills[] = 'glucose';

        echo "<pre>";
        print_r($weekly_pills);
        echo "</pre>";
        ?>

        <?php
        $months_of_the_year = array(1 => "January", "February", 4 => "April", 3 => "March",
            "May", "June", "July", "August", "September", 12 => "December",
            10 => "October", 11 => "November", "dwight");
        $months_of_the_year[] = "another";

        echo "<pre>";
        print_r($months_of_the_year);
        echo "</pre>";
        ?>

    </body>
</html>
