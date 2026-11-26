<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title></title>
    </head>
    <body>
        <?php

        function spell_me($mystring) {
            $i = 0;
            while ($mystring[$i] != null) {
                if ($i == 0) {
                    echo $mystring[$i];
                } else {
                    echo " - " . $mystring[$i];
                }
                $i++;
            }
        }

        $string_1 = "bologna";
        $string_2 = "oscar";
        $string_3 = $string_2;

        $string_3[0] = 'm';
        $string_3[1] = 'a';
        $string_3[2] = 'y';
        $string_3[3] = 'e';

        echo "My $string_1 has a first name, it's ";  //we took out the concat operators
        spell_me($string_2);
        echo "<br/>";


        echo "My $string_1 has a second name, it's ";
        spell_me($string_3);
        echo "<br/>";
        ?>

        Oh I love to eat it every day, <br/>
        And if you ask me, why I'll say...<br/>

        <?php
        echo "That $string_2 $string_3 has a way<br/> With ";
        spell_me($string_1);
        echo "!";
        ?>

    </body>
</html>