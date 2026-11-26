<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>IDWorks BuildSystem: Verify build script launch</title>
    </head>

    <body style="font-family: Arial, Helvetica, sans-serif">
        <?php
        /*
         * dwight fellman
         * intro to PHP
         * lesson 09 objective 01
         * Fri 07/30/2010
         */

        function boldit($string) {
            return("<b>" . $string . "</b>" );
        }

        // create local variables from the superglobal $_POST variable:
        extract($_POST, EXTR_PREFIX_SAME, "post");

        print("you have chosen to submit the following script: &nbsp;");
        print(boldit($script_name));
        print("<br /><br />");

        print("from this VSS database: &nbsp;");
        print(boldit($vss_database_select));
        print("<br /><br />");

        print("using this version label: &nbsp;");
        print(boldit($version_label_text));
        print("<br /><br />");

        print("using this folder for build artifacts: &nbsp;");
        print(boldit($working_folder));
        print("<br /><br />");

        print("build script will use this version of visual studio: &nbsp;");
        print(boldit($toolset_selection));
        print("<br /><br />");

        if ("low_priority" == $priority_group) {
            print("build script will run in the background at a lower priority");
        } else {
            print("build script will run at normal job priority");
        }
        print("<br /><br />");

        if ("on" == $send_results_checkbox) {
            print("you will be notified when the build is finished at this email address: &nbsp;");
            print(boldit($email_address));
        } else {
            print("you will NOT be notified via email when the build is finished.");
        }
        ?>
    </body>
</html>
