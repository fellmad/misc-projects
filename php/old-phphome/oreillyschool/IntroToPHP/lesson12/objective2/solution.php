<?php

require("./template_top.inc"); // html template for top of page
require("./UserAgent.php"); // my UserAgent class from lesson 10

define(PLUGIN_DOWNLOAD_TYPE_UNDEFINED, -1);
define(PLUGIN_DOWNLOAD_TYPE_MAC_FIREFOX, 0);
define(PLUGIN_DOWNLOAD_TYPE_WIN_IE, 1);

define(MAC_FIREFOX_PLUGIN_NAME, 'plugins/mac_firefox_plugin.txt');
define(WIN_IE_PLUGIN_NAME, 'plugins/win_ie_plugin.txt');

// generate HTML markup for a submit button
function input_submit($element_name, $label) {
    print '<input type="submit" name="' . $element_name . '" value="';
    print htmlentities($label) . '"/>';
}

// Do something when the form is submitted
function process_form() {
    switch ($_POST['_plugin_download_type']) {
        case PLUGIN_DOWNLOAD_TYPE_UNDEFINED:
            echo 'undefined download type';
            break;
        case PLUGIN_DOWNLOAD_TYPE_MAC_FIREFOX:
            echo '<br />';
            echo '<a href="' . PLUGIN_DOWNLOAD_TYPE_MAC_FIREFOX . '">click here to download a plugin for mac running firefox</a>';
            echo '<br />';
            break;

        case PLUGIN_DOWNLOAD_TYPE_WIN_IE:
            echo '<br />';
            echo '<a href="' . WIN_IE_PLUGIN_NAME . '">click here to download a plugin for a PC running IE</a>';
            echo '<br />';
            break;
    }
}

// the standard 'form processing' pattern from 'learning php5', chapter 6.
function show_form() {
    echo '<form method="post" action="' . $_SERVER["PHP_SELF"] . '">';

    // a 'while' loop just to allow break's.
    do {
        $userAgent = new UserAgent(); // has methods to calulate client environment

        // first, get the user's IP address. Is it OK?
        $user_ip_address = $_SERVER['REMOTE_ADDR'];
        if (!$userAgent->is_valid_remote_ip_address($user_ip_address)) {
            echo("sorry; you have a bad IP address");
            break;
        }

        // get the user's 'agent'. This includes their OS and browser information.
        $server_user_agent = $_SERVER['HTTP_USER_AGENT'];

        // when we process the form, we'll want to know which plugin to download:
        $plugin_download_type = PLUGIN_DOWNLOAD_TYPE_UNDEFINED;

        if ($userAgent->is_mac_os($server_user_agent)) {
            if ($userAgent->is_mac_firefox($server_user_agent)) {
                input_submit("download_mac_firefox_plugin", "Press here to download mac firefox plugin now...");
                $plugin_download_type = PLUGIN_DOWNLOAD_TYPE_MAC_FIREFOX;
            } else {
                echo("sorry. you're running a mac...but need to run Firefox to get the plugin.");
            }
            break;
        }

        if ($userAgent->is_windows($server_user_agent)) {
            if ($userAgent->is_windows_ie($server_user_agent)) {
                input_submit("download_windows_IE_plugin", "Press here to download the IE plugin now...");
                $plugin_download_type = PLUGIN_DOWNLOAD_TYPE_WIN_IE;
            } else {
                echo("sorry. you're running windows...but need to run Internet Explorer to get the plugin.");
            }
            break;
        }
        echo("sorry. you're not running a mac or windows; nothing to download");
    } while (false);

    // the hidden _submit_check variable
    echo '<input type="hidden" name="_submit_check" value="1"/>';
    echo '<input type="hidden" name="_plugin_download_type" value="' . "$plugin_download_type" . '"/>';
    echo '</form>';
}

if ($_POST['_submit_check']) {
    process_form();
} else {
    show_form();
}

require("./template_bot.inc");

?>
