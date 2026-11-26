<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title></title>
    </head>
    <body>

        <?php

        //here's a simple function to check Regex patterns against string parameters
        function check_regex($myregex, $mystring) {
            if (preg_match("/$myregex/", $mystring)) {
                echo "The pattern '$myregex' is found in $mystring.<br/>";
            } else {
                echo "The pattern '$myregex' is NOT found in $mystring.<br/>";
            }
        }

        $regex_1 = "log";
        $string_1 = "bologna";
        check_regex($regex_1, $string_1);



        $regex_1 = "cat(a|e)+[a-z]{2,5}";

        $string_1 = "concatenate";
        check_regex($regex_1, $string_1);

        $string_2 = "catalog";
        check_regex($regex_1, $string_2);

        $string_3 = "catamaran";
        check_regex($regex_1, $string_3);

        $string_4 = "scathing";
        check_regex($regex_1, $string_4);

        $string_5 = "pontificates";
        check_regex($regex_1, $string_5);
        ?>
    </body>
</html>