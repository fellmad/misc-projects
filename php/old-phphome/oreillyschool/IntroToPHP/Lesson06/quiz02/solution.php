<?php

// Check out this array code:
$silly_array = array(
    3 => "a",
    "b",
    6 => "c",
    "d",
    10 => "e",
    "f"
);

$silly_array[8] = "g";
$silly_array[] = "h";

foreach ($silly_array as $key => $value) {
    var_dump($key);
    print(" ");
    var_dump($value);
    print("<br />");
}

// What array key corresponds to the value "b"? Why?
//
// 4 (an integer). PHP created an array...that was indexed by integers...because
// the first key was 3. PHP syntax for the second value entry in the array
// incremented the index to 4, and the value 'b' was placed at that index.
//
// How about "h"? Why?
//
// 12 (an integer). After creating the array...and adding the entry
//
//      $silly_array[8] = "g";
//
// $silly_array contained seven element. However, the index for 'f' was 11 (an
// integer). So, when PHP extended the array with this statement
//
//      $silly_array[] = "h";
//
// the index was incremented to 12 for the new value 'h'.
//
?>
