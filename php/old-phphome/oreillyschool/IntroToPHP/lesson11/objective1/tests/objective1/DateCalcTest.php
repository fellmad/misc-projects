<?php

require_once 'PHPUnit/Framework.php';
require_once dirname(__FILE__) . '/../../DateCalc.php';

class DateCalcTest extends PHPUnit_Framework_TestCase {

    protected $object;

    protected function setUp() {
        $this->object = new DateCalc;
    }

    protected function tearDown() {

    }

    public function testGet_holiday_date() {
        $xmas = "2010-12-25";
        $xmas_timestamp = $this->object->get_holiday_date('christmas', 2010);
        $xmas_formatted = date("Y-m-d", $xmas_timestamp);
        $this->assertEquals($xmas, $xmas_formatted);

        $newyears = "2011-01-01";
        $newyears_timestamp = $this->object->get_holiday_date('new years day', 2011);
        $newyears_formatted = date("Y-m-d", $newyears_timestamp);
        $this->assertEquals($newyears, $newyears_formatted);

        $halloween = "2010-10-31";
        $halloween_timestamp = $this->object->get_holiday_date('halloween', 2010);
        $halloween_formatted = date("Y-m-d", $halloween_timestamp);
        $this->assertEquals($halloween, $halloween_formatted);

        $july4th = "2011-07-04";
        $july4th_timestamp = $this->object->get_holiday_date('fourth of july', 2011);
        $july4th_formatted = date("Y-m-d", $july4th_timestamp);
        $this->assertEquals($july4th, $july4th_formatted);

        $laborDay = "2010-09-06";
        $laborDay_timestamp = $this->object->get_holiday_date('labor day', 2010);
        $laborDay_formatted = date("Y-m-d", $laborDay_timestamp);
        $this->assertEquals($laborDay, $laborDay_formatted);

        $thanksgiving = "2009-11-26";
        $thanksgiving_timestamp = $this->object->get_holiday_date('thanksgiving', 2009);
        $thanksgiving_formatted = date("Y-m-d", $thanksgiving_timestamp);
        $this->assertEquals($thanksgiving, $thanksgiving_formatted);

        $thanksgiving = "2010-11-25";
        $thanksgiving_timestamp = $this->object->get_holiday_date('thanksgiving', 2010);
        $thanksgiving_formatted = date("Y-m-d", $thanksgiving_timestamp);
        $this->assertEquals($thanksgiving, $thanksgiving_formatted);

        $thanksgiving = "2012-11-22";
        $thanksgiving_timestamp = $this->object->get_holiday_date('thanksgiving', 2012);
        $thanksgiving_formatted = date("Y-m-d", $thanksgiving_timestamp);
        $this->assertEquals($thanksgiving, $thanksgiving_formatted);

        $memorialDay = "2010-05-31";
        $memorialDay_timestamp = $this->object->get_holiday_date('memorial day', 2010);
        $memorialDay_formatted = date("Y-m-d", $memorialDay_timestamp);
        $this->assertEquals($memorialDay, $memorialDay_formatted);

        $memorialDay = "2007-05-28";
        $memorialDay_timestamp = $this->object->get_holiday_date('memorial day', 2007);
        $memorialDay_formatted = date("Y-m-d", $memorialDay_timestamp);
        $this->assertEquals($memorialDay, $memorialDay_formatted);

        $memorialDay = "2012-05-28";
        $memorialDay_timestamp = $this->object->get_holiday_date('memorial day', 2012);
        $memorialDay_formatted = date("Y-m-d", $memorialDay_timestamp);
        $this->assertEquals($memorialDay, $memorialDay_formatted);

        $memorialDay = "2013-05-27";
        $memorialDay_timestamp = $this->object->get_holiday_date('memorial day', 2013);
        $memorialDay_formatted = date("Y-m-d", $memorialDay_timestamp);
        $this->assertEquals($memorialDay, $memorialDay_formatted);

        $easter = "2010-04-04";
        $easter_timestamp = $this->object->get_holiday_date('easter', 2010);
        $easter_formatted = date("Y-m-d", $easter_timestamp);
        $this->assertEquals($easter, $easter_formatted);

        $easter = "2011-04-24";
        $easter_timestamp = $this->object->get_holiday_date('easter', 2011);
        $easter_formatted = date("Y-m-d", $easter_timestamp);
        $this->assertEquals($easter, $easter_formatted);
    }

    public function testDays_difference() {
        $date1 = mktime(0, 0, 0, 3, 9, 2010);
        $date2 = mktime(0, 0, 0, 3, 10, 2010);
        $this->assertEquals(1.0, $this->object->days_difference($date1, $date2));

        $date1 = mktime(0, 0, 0, 3, 9, 2010);
        $date2 = mktime(6, 0, 0, 3, 9, 2010);
        $this->assertEquals(.25, $this->object->days_difference($date1, $date2));

        $date1 = mktime(0, 0, 0, 8, 19, 2010);
        $date2 = mktime(0, 0, 0, 8, 29, 2010);
        $this->assertEquals(10.0, $this->object->days_difference($date1, $date2));

        $date1 = mktime(0, 0, 0, 8, 19, 2010);
        $date2 = mktime(0, 0, 0, 8,  9, 2010);
        $this->assertEquals(-10.0, $this->object->days_difference($date1, $date2));
    }

}

?>
