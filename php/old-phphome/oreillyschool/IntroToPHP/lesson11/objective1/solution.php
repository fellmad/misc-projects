<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <title>intro to php lesson 11 objective 1 dwight fellman: calculate days until holiday</title>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    </head>
    <body style="font-family: Arial, Helvetica, sans-serif">

        <?php

        class DateCalc {

            // for the given holiday name and year, return a date. the return value
            // is an 'epoch timestamp'. units are seconds. we use the handy php function
            // strtotime() for most of these.
            public function get_holiday_date($holiday_name, $holiday_year) {
                switch ($holiday_name) {
                    case 'easter':
                        $datestring = date("Y-m-d", easter_date($holiday_year));
                        break;

                    case 'christmas':
                        // xmas is always on dec 25:
                        $datestring = sprintf("%04d-12-25", $holiday_year);
                        break;

                    case "new years day":
                        // always jan 01
                        $datestring = sprintf("%04d-01-01", $holiday_year);
                        break;

                    case "halloween":
                        // always oct 31
                        $datestring = sprintf("%04d-10-31", $holiday_year);
                        break;

                    case "fourth of july":
                        // always jul 04
                        $datestring = sprintf("%04d-07-04", $holiday_year);
                        break;

                    case "labor day":
                        $datestring = sprintf("first monday september %d", $holiday_year);
                        break;

                    case 'thanksgiving':
                        // we found a bug in both php 5.2 and 5.3. the thursday in 2012
                        // are whacked. for example, 'first thursday 2012' yields
                        // november 8, 2010. BAD. this is REALLY SCARY.
                        if ($holiday_year == 2012) {
                            $datestring = sprintf("first thursday november %d +2 week", $holiday_year);
                        } else {
                            $datestring = sprintf("fourth thursday november %d", $holiday_year);
                        }
                        break;

                    case "memorial day":
                        // memorial day: first monday june 2010 -1 week
                        $datestring = sprintf("first monday june %d -1 week", $holiday_year);
                        break;
                }
                $holiday_date = strtotime($datestring);
                return $holiday_date;
            }

            // for the start and end dates..'epochs' in seconds...return the number of
            // days between the two dates. the result is a floating point number and
            // might be negative.
            public function days_difference($start_date, $end_date) {
                $seconds_difference = $end_date - $start_date;
                $seconds_per_day = 60.0 * 60.0 * 24.0;
                $days_difference = $seconds_difference / $seconds_per_day;
                return $days_difference;
            }
        }

        // i live in minnesota:
        date_default_timezone_set("America/Chicago");

        define("YEARS_ARRAY_SIZE", 10);

        $holiday_names = array(
            "christmas",
            "thanksgiving",
            "new years day",
            "halloween",
            "easter",
            "fourth of july",
            "memorial day",
            "labor day");

        // generate HTML markup for a submit button
        function input_submit($element_name, $label) {
            print '<input type="submit" name="' . $element_name . '" value="';
            print htmlentities($label) . '"/>';
        }

        // generate HTML markup for a <select> menu...a single or multiple-
        // selection listbox
        function input_select($element_name, $selected, $options, $multiple = false) {
            // print out the <select> tag
            print '<select name="' . $element_name;

            // if multiple choices are permitted, add the multiple attribute
            // and add a [ ] to the end of the tag name
            if ($multiple) {
                print '[ ]" multiple="multiple';
            }
            print '">';

            // set up the list of things to be selected
            $selected_options = array();
            if ($multiple) {
                foreach ($selected[$element_name] as $val) {
                    $selected_options[$val] = true;
                }
            } else {
                $selected_options[$selected[$element_name]] = true;
            }

            // print out the <option> tags
            foreach ($options as $option => $label) {
                print '<option value="' . htmlentities($option) . '"';
                if ($selected_options[$option]) {
                    print ' selected="selected"';
                }
                print '>' . htmlentities($label) . '</option>';
            }
            print '</select>';
        }

        // return an array of years like "2010", "2011"...for the given number
        // of years...starting with the current year. this is indexed with an
        // ordinal starting at zero.
        function get_years($number_of_years) {
            $today = getdate();
            $current_year = $today["year"];
            $years = array();
            for ($count = 0; $count < $number_of_years; $count++) {
                $years[] = intval($current_year) + $count;
            }
            return $years;
        }

        function process_form() {
            global $holiday_names;
            $holiday_index = $_POST['holiday'];
            $holiday_name = $holiday_names[$holiday_index];

            $year_index = $_POST['year'];
            $years = get_years(YEARS_ARRAY_SIZE);
            $holiday_year = $years[$year_index];

            $datecalc = new DateCalc();
            $holiday_date = $datecalc->get_holiday_date($holiday_name, $holiday_year);
            $holiday_message = sprintf(
                            "In %d, %s falls on %s",
                            $holiday_year,
                            $holiday_name,
                            date("l, F j", $holiday_date));
            echo("<br /> <br />");
            echo $holiday_message;

            $days_difference = $datecalc->days_difference(strtotime("now"), $holiday_date);
            if ($days_difference < 0) {
                $days_message = sprintf("that is %s days ago", number_format(abs($days_difference), 2));
            } else {
                $days_message = sprintf("that is %s days from now", number_format($days_difference), 2);
            }
            echo("<br /> <br />");
            echo $days_message;
        }

        function show_form() {
            global $holiday_names;
            $years = get_years(YEARS_ARRAY_SIZE);

            print("<form method=\"POST\" action=\"$_SERVER[PHP_SELF]\">");
            input_select("holiday", $holiday_names[0], $holiday_names);
            echo("&nbsp;");

            input_select("year", $years[0], $years);
            echo("<br /> <br />");

            input_submit("submit_button", " calculate... ");
            print '<input type="hidden" name="_submit_check" value="1"/>';
            print('</form>');
        }

        ////////////////////////////////////////////////////////////////////////
        // main()
        ////////////////////////////////////////////////////////////////////////

        if ($_POST['_submit_check']) {
            process_form();
        } else {
            show_form();
        }
        ?>

    </body>
</html>
