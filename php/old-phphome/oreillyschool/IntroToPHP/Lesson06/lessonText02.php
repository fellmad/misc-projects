<!--
home url: http://localhost/IntroToPHP/Lesson06/lessonText02.php
-->

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>2nd part of lesson text</title>
    </head>
    <body>
        <?php
        $weekly_pills = array(
            "S" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"),
            "M" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"),
            "T" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"),
            "W" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"),
            "Th" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"),
            "F" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"),
            "Sa" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"));

        echo "<pre>";
        print_r($weekly_pills);
        echo "</pre>";

        echo "What pill should I pop right now? ...";
        print($weekly_pills['Th']['6pm']);

        print('<br />');
        print('<br />');
        $names = array("scott", "kendell", "Trish", "Tony", "Mike", "Debra", "Curt");
        echo "There are " . count($names) . " names in the \$names array.<br/>";
        for ($i = 0; $i < count($names); $i++) {
            echo "Dialing index " . $i . "...";
            echo "Hey there, " . $names[$i] . "!!<br/>";
        }

        ?>
    </body>
</html>
