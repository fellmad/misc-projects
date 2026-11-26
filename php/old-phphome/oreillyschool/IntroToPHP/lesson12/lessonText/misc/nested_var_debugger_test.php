<?php

function g($h) {
    $i = $h;
    echo $i;
}

function a($b, $c, $d) {
    echo $b;
    $f = $d;

    g($f);
}

a('a b string', 2, 'a d string');
a(4, 5, 6);

?>