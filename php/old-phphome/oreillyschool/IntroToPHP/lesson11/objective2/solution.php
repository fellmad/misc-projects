<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <title>october 2010 - dwight fellman intro to PHP lesson 11 objective 2</title>
    </head>
    <body>
        <?php
        include 'CalendarView.php';

        // we need to allow for multiple events on the same day. so, use a
        // nested array.
        // in the future, we can nest this another level for years.
        $event_list = array(
            // october
            10 => array(
                17 => array(
                    "dwight's birthday",
                    "san francisco earthquake - 1989"
                ),
                31 => array(
                    "halloween"
                ),
                10 => array(
                    "dwight and roberta's annivesary"
                )
            )
        );

        $calendar_view = new CalendarView(10, 2010, $event_list);
        echo $calendar_view->GenerateHTML();
        ?>
    </body>
</html>
