<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title></title>
    </head>
    <body>
        <?php

        function spell_me($mystring) {
            for ($i = 0; $i < strlen($mystring); $i++) {
                if ($i == 0) {
                    echo strtoupper($mystring[$i]);
                } else {
                    echo " - " . strtoupper($mystring[$i]);
                }
            }
        }

        $string_1 = "bologna";
        $string_2 = "oscar mayer";
        $space_index = strpos($string_2, " ");

        //let's spell boloney how we really say it...
        echo "My " . str_replace('gna', 'ney', $string_1) . " has a first name, it's ";
        spell_me(substr($string_2, 0, $space_index));
        echo "<br/>";


        echo "My $string_1 has a second name, it's ";
        spell_me(substr($string_2, $space_index + 1)); //notice this has only two parameters
        echo "<br/>";
        ?>

        Oh I love to eat it every day, <br/>
        And if you ask me, why I'll say...<br/>

        <?php
        //we're tired of putting in the HTML <br/> tags...
        echo "That $string_2 " . nl2br("has a way With ");
        spell_me($string_1);
        echo "!";

        $sale_price = 1;  //a dollar
        echo "<br/>On sale for " . number_format($sale_price, 2) . "!";
        ?>

    </body>
</html>