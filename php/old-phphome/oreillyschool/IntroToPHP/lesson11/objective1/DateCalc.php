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

?>
