<?php

require_once("./UserAgent.php"); // UserAgent class from lesson 10
require_once("./formhelpers.php"); // from textbook...see source

define(MAC_FIREFOX_PLUGIN_NAME, 'plugins/mac_firefox_plugin.bin');
define(WIN_IE_PLUGIN_NAME, 'plugins/win_ie_plugin.bin');
define(SESSION_DOWNLOAD_COUNT_NAME, 'session_download_count');

////////////////////////////////////////////////////////////////////////////////
// function process_form()
//
// user has submitted the form...passed all validations...let them download a
// plugin.
////////////////////////////////////////////////////////////////////////////////
function process_form() {
    require_once("./template_top.inc"); // html template for top of page

    $server_user_agent = $_SERVER['HTTP_USER_AGENT']; // end-user environment
    $userAgent = new UserAgent(); // helper class from lesson 10
    $plugin_type = $userAgent->get_plugin_type($server_user_agent);

    switch ($plugin_type) {
        case UserAgent::PLUGIN_DOWNLOAD_TYPE_UNDEFINED:
            echo 'undefined download type';
            break;

        case UserAgent::PLUGIN_DOWNLOAD_TYPE_MAC_FIREFOX:
            echo '<br />';
            echo '<a href="' . MAC_FIREFOX_PLUGIN_NAME . '">click here to download a plugin for mac running firefox</a>';
            echo '<br />';
            break;

        case UserAgent::PLUGIN_DOWNLOAD_TYPE_WIN_IE:
            echo '<br />';
            echo '<a href="' . WIN_IE_PLUGIN_NAME . '">click here to download a plugin for a PC running IE</a>';
            echo '<br />';
            break;
    }
    require_once("./template_bot.inc");
}

////////////////////////////////////////////////////////////////////////////////
// function show_form()
// following the 'form processing' pattern from 'learning php5', chapter 6.
////////////////////////////////////////////////////////////////////////////////
function show_form($errors = '') {
    require_once("./template_top.inc");

    echo '<form method="post" action="' . $_SERVER["PHP_SELF"] . '">';

    if ($errors) {
        print implode('</li><li>', $errors);
        print '</li></ul>';
        print '<br/>';
    }

    print('email address:&nbsp;');
    input_text('email_address', $_POST);
    print '<br/>';
    print '<br/>';

    input_submit("submit_button", "submit");

    // the hidden _submit_check variable
    echo '<input type="hidden" name="_submit_check" value="1"/>';
    echo '</form>';

    require_once("./template_bot.inc");
}

////////////////////////////////////////////////////////////////////////////////
//  function validate_form()
//
// this project is using only ONE FORM. we do ALL VALIDATION for the ENTIRE
// project HERE.
//
// return an array of error strings...if there are ANY ERRORS. the array is
// empty if all is good.
//
// this ALSO includes the session check needed for lesson 13 objective 2
////////////////////////////////////////////////////////////////////////////////
function validate_form() {
    $errors = array();

    $email_address = trim($_POST['email_address']);
    if (!strlen($email_address)) {
        $errors[] = 'email address is required.';
        return $errors;
    }

    if (!filter_var($email_address, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'invalid email address.';
        return $errors;
    }

    $userAgent = new UserAgent(); // from lesson 10: browser / IP helpers
    $user_ip_address = $_SERVER['REMOTE_ADDR'];
    if (!$userAgent->is_valid_remote_ip_address($user_ip_address)) {
        $errors[] = "your IP address is invalid.";
        return $errors;
    }

    // get the user's 'agent'. This includes their OS and browser information.
    $server_user_agent = $_SERVER['HTTP_USER_AGENT'];

    $os_type = $userAgent->get_os_type($server_user_agent);
    switch ($os_type) {
        case UserAgent::OS_TYPE_MAC:
            if (!$userAgent->is_mac_firefox($server_user_agent)) {
                $errors[] = "sorry. you're running a mac...but need to run Firefox to get the plugin.";
            }
            break;

        case UserAgent::OS_TYPE_WINDOWS:
            if (!$userAgent->is_windows_ie($server_user_agent)) {
                $errors[] = "sorry. you're running windows...but need to run Internet Explorer to get the plugin.";
            }
            break;

        default:
            $errors[] = "sorry. you're not running a mac or windows; nothing to download.";
            break;
    }

    if ($errors) {
        return $errors;
    }

    // rule: if the user has downloaded the plugin already...in the current
    // browser session...consider that an error.
    //
    // use can exit the browser and try again...or use a different browser.
    session_start();
    if ($_SESSION[SESSION_DOWNLOAD_COUNT_NAME] > 0) {
        $errors[] = "sorry. you can only download the plugin once per session.";
    } else {
        $_SESSION[SESSION_DOWNLOAD_COUNT_NAME]++;
    }

    return $errors;
}

////////////////////////////////////////////////////////////////////////////////
// main()
////////////////////////////////////////////////////////////////////////////////
if ($_POST['_submit_check']) {
    // user submitted the form:
    if ($form_errors = validate_form()) {
        show_form($form_errors); // we've got some kind of error.
    } else {
        process_form();
    }
} else {
    show_form(); // first time here.
}

?>
