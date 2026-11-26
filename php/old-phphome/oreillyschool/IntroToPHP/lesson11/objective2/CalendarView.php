<?php

/**
 * CalendarView class.
 *
 * Generate the HTML for one calendar month. Special events are hightlighted.
 * The month, year, and list of events is passed-in in the constructor.
 *
 * @author dwight fellman
 * august 22, 2010
 */
class CalendarView {

    // constructor. the month and year are both integers. mooth: 1..12; year is
    // four digits.
    //
    // The list of events is a nested Array...like this:
    //Array
    //(
    //    [10] => Array             // 10 == october
    //    (
    //        [17] => Array         // 17 == day of month
    //        (
    //            [0] => dwight's birthday
    //            [1] => san francisco earthquake       // strings...
    //        )
    //        [31] => Array
    //        (
    //            [0] => halloween
    //        )
    //        [10] => Array
    //        (
    //            [0] => dwight and roberta's annivesary
    //        )
    //    )
    //)
    // private member data:
    var $month;
    var $event_list;
    var $days_in_month;
    var $first_weekday_of_month;

    public function CalendarView($month, $year, $event_list) {
        $this->month = $month;
        $this->event_list = $event_list;
        $this->days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $this->first_weekday_of_month = $this->calculate_first_weekday_of_month($month, $year);
    }

    // get the first day of the month.
    private function calculate_first_weekday_of_month($month, $year) {
        $firstday_timestamp = mktime(0, 0, 0, $month, 1, $year);
        $firstDayOfWeek = date("w", $firstday_timestamp);
        $firstDayOfWeek = intval($firstDayOfWeek);
        return $firstDayOfWeek;
    }

    private function generate_empty_cell_html() {
        return "<td>&nbsp;</td>";
    }

    // return TRUE if the given day number is to be hightlighted in the HTML
    // markup. The 'event list' array is a now a member data item of this class.
    private function is_highlight_day($day_number) {
        // if this item it NOT NULL...it means that there IS at least one entry
        // in our event list for the given day.
        if ($this->event_list[$this->month][$day_number]) {
            return true;
        }
        return false;
    }

    private function generate_day_markup($day_number) {
        if ($this->is_highlight_day($day_number)) {
            $markup = sprintf('<td style="background-color: #00FFFF">%d', $day_number);

            foreach ($this->event_list[$this->month][$day_number] as $event_name) {
                $markup .= '<br />' . $event_name;
            }

            $markup .= "</td>";
        } else {
            $markup = sprintf("<td>%d</td>", $day_number);
        }
        return $markup;
    }

    private function generate_row_start() {
        return "<tr>";
    }

    private function generate_row_end() {
        return "</tr>";
    }

    // create an HTML table element with all the rows and columns. return all
    // the HTML markup as one big string.
    public function GenerateHTML() {
        // we work with an internal grid that has 7 columns (one for each day
        // of the week), and 7 rows (one row for headings, and 6 rows for
        // calendar entries.)
        //
        // table start...with headings:
        $rows = array();
        $rows[] = <<<EOT
   <table rules="all" style="border-style: solid; font-family: Arial, Helvetica, sans-serif;">
      <tr>
         <td>
            Sunday
         </td>
         <td>
            Monday
         </td>
         <td>
            Tuesday
         </td>
         <td>
            Wednesday
         </td>
         <td>
            Thursday
         </td>
         <td>
            Friday
         </td>
         <td>
            Saturday
         </td>
      </tr>
EOT;

        // construct the data rows. for each cell that is a 'special' day,
        // hightlight it.
        $slot = 0;

        // start with row ONE...row ZERO is the heading row:
        for ($row = 1; $row < 7; $row++) {
            for ($col = 0; $col < 7; $col++) {
                if ($col == 0) {
                    // sunday
                    $rows[$row] .= $this->generate_row_start();
                }

                if ($slot < $this->first_weekday_of_month) {
                    // padding at beginning of month
                    $rows[$row] .= $this->generate_empty_cell_html();
                } else if ($slot >= $this->days_in_month + $this->first_weekday_of_month) {
                    // padding at END of month
                    $rows[$row] .= $this->generate_empty_cell_html();
                } else {
                    // this is an actual calendar day:
                    $day_number = $slot - $this->first_weekday_of_month + 1;
                    $rows[$row] .= $this->generate_day_markup($day_number);
                }

                if ($col == 6) {
                    // saturday
                    $rows[$row] .= $this->generate_row_end();
                }

                $slot++;
            }
        }

        foreach ($rows as $row) {
            $html .= $row;
        }

        $html .= "</table>";
        return $html;
    }
}
?>
