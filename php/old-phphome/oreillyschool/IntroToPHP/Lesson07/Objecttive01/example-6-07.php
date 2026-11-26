<?php

/*
  from "Learning PHP 5"
  "Example 6-7. Using a hidden parameter to indicate form submission"
 */

// Logic to do the right thing based on the hidden _submit_check parameter
if ($_POST['_submit_check']) {
    process_form();
} else {
    show_form();
}

// Do something when the form is submitted
function process_form() {
    print "Hello, " . $_POST['my_name'];
}

// Display the form
function show_form() {
    print<<<_HTML_
<form method="POST" action="$_SERVER[PHP_SELF]">
Your name: <input type="text" name="my_name">
<br/>
<input type="submit" value="Say Hello">
<input type="hidden" name="_submit_check" value="1">
</form>
_HTML_;
}
?>
