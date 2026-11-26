<?php

// dlf: did not test locally. here for example only.

$filepath = $_SERVER['DOCUMENT_ROOT'] . "/.php_files/acme_brochure.pdf";

if (file_exists($filepath)) {
    header("Content-Type: application/force-download");
    header("Content-Disposition:filename=\"brochure.pdf\"");
    $fd = fopen($filepath, 'rb');
    fpassthru($fd);
    fclose($fd);
}
?>
