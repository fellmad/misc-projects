<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title></title>
    </head>
    <body>
        <?php
        $lamp_l = "Linux";
        $lamp_a = "Apache";
        $lamp_m = "MySQL";
        $lamp_p = "PHP";
        echo "<br/>The stack begins with " . $lamp_l . ", and goes on to include "
        . $lamp_a . ", " . $lamp_m . ", and " . $lamp_p . "!<br/>";

        //These supposedly simple strings are hiding something...

        echo "Gimme an L!  " . $lamp_l[0] . "!<br/>";
        echo "Gimme an A!  " . $lamp_a[0] . "!<br/>";
        echo "Gimme an M!  " . $lamp_m[0] . "!<br/>";
        echo "Gimme a P!  " . $lamp_p[0] . "!<br/>";
        ?>
    </body>
</html>



