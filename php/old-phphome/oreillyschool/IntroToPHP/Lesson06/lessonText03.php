<!--
home url: http://localhost/IntroToPHP/Lesson06/lessonText03.php
-->

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>3rd part of lesson text</title>
    </head>
    <body>
        <?php
        $weekly_pills = array("Sunday" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"),
            "Monday" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"),
            "Tuesday" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"),
            "Wednesday" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"),
            "Thursday" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"),
            "Friday" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"),
            "Saturday" => array("8am" => "vitamin C",
                "1pm" => "antibiotic",
                "6pm" => "zinc",
                "11pm" => "alka seltzer"));

        while (list($key, $value) = each($weekly_pills)) {
            echo "Here's what you should take on " . $key . ":<br/>";
            echo "<pre>";
            print_r($value);
            echo "</pre>";
        }

        print("<br />");
        print("<br />");

        $test_array = array(
            "key1" => "value1",
            "key2" => "value2",
            "key3" => "value3");

        //start with the beginning
        $new_array1 = each($test_array);

        echo "<pre>";
        print_r($new_array1);
        echo "</pre>";
        ?>


    </body>
</html>
