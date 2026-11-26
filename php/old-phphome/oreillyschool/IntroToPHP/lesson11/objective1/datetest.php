<?php

function get_line_separator() {
    if ($_SERVER['SERVER_ADDR']) {
        $separator = "<br />";
    } else {
        $separator = "\n";
    }
    return $separator;
}

$eol = get_line_separator();

// this ALL worked on ORS:
echo "fourth sat march 2008: " . date("Y.m.d", strtotime("fourth sat march 2008"));
echo $eol;
echo "last sat march 2008: " . date("Y.m.d", strtotime("last sat march 2008"));
echo $eol;
echo "now: " . date("Y.m.d", strtotime("now"));
echo $eol;
echo "first tuesday july 2008: " . date("Y.m.d", strtotime("first tuesday july 2008"));
echo $eol;
echo "first tuesday aug 2010: " . date("Y.m.d", strtotime("first tuesday aug 2010"));
echo $eol;
////////////////////////////////////////////////////////////////////////////////
//echo cal_days_in_month(CAL_GREGORIAN, 8, 2010); echo "\n";
//echo cal_days_in_month(CAL_GREGORIAN, 2, 2010); echo "\n";
//echo cal_days_in_month(CAL_GREGORIAN, 2, 2008); echo "\n";

echo "easter 2010: ";
echo date("Y.m.d", easter_date(2010)) . $eol;
echo "easter 2009: ";
echo date("Y.m.d", easter_date(2009)) . $eol;
echo "easter 2011: ";
echo date("Y.m.d", easter_date(2011)) . $eol;

echo "4th of july: ";
echo date("Y.m.d", strtotime("july 4 2010")) . $eol;
echo "4th of july 2011: ";
echo date("Y.m.d", strtotime("july 4 2011")) . $eol;

echo "9/11: ";
echo date("D Y.m.d", strtotime("sep 11 2001")) . $eol;

echo "thanksgiving: ";
echo date("D Y.m.d", strtotime("fourth thursday november 2010")) . $eol;
echo "thanksgiving 2009: ";
echo date("D Y.m.d", strtotime("fourth thursday november 2009")) . $eol;
echo "thanksgiving 2011: ";
echo date("D Y.m.d", strtotime("fourth thursday november 2011")) . $eol;
echo "thanksgiving 2012: ";
echo date("D Y.m.d", strtotime("fourth thursday november 2012")) . $eol;
echo "thanksgiving 2012: ";
echo date("D Y.m.d", strtotime("first thursday november 2012 +2 week")) . $eol;

echo "first thursday november 2012";
echo date("D Y.m.d", strtotime("first thursday november 2012")) . $eol;


echo "labor day: ";
echo date("D Y.m.d", strtotime("first monday september 2010")) . $eol;
echo "labor day 2009: ";
echo date("D Y.m.d", strtotime("first monday september 2009")) . $eol;
echo "labor day 2011: ";
echo date("D Y.m.d", strtotime("first monday september 2011")) . $eol;

echo "last monday may 2010: ";
echo date("D Y.m.d", strtotime("last monday may 2010")) . $eol;
echo "fouth monday may 2010: ";
echo date("D Y.m.d", strtotime("fourth monday may 2010")) . $eol;
echo "fifth monday may 2010: ";
echo date("D Y.m.d", strtotime("fifth monday may 2010")) . $eol;

echo "memorial day: first monday june 2010 -1 week: ";
echo date("D Y.m.d", strtotime("first monday june 2010 -1 week")) . $eol;



exit();

echo date("Y.m.d", strtotime("last monday august 2010")), "\n";
echo date("Y.m.d", strtotime("fourth thu november 2010")), "\n";
echo date("Y.m.d", strtotime("fourth thursday november 2009")), "\n";
echo date("Y.m.d", strtotime("fourth thursday november 2008")), "\n";
echo date("Y.m.d", strtotime("last sat July 2008")), "\n";
?>
