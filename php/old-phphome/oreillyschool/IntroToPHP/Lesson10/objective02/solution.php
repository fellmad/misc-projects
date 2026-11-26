<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>download form - intro to php lesson 10 objective 2 - dwight fellman</title>
    </head>
    <body style="font-family: Arial, Helvetica, sans-serif">
        <?php
        /*
         * use the data found at this website to create some functions
         * used for lesson 10 objective 2
         *
         * http://www.useragentstring.com/pages/Firefox/
         * http://www.zytrax.com/tech/web/browser_ids.htm
         */

        // for the given user agent string, return TRUE if it looks like the
        // client is running some flavor of windows with IE.
        //
        // look for things like this:
        // dwight's Win7 / Firefox:
        //  Mozilla/5.0 (Windows; U; Windows NT 6.1; en-US; rv:1.9.2.8)
        //  Gecko/20100722 Firefox/3.6.8 ( .NET CLR 3.5.30729; .NET4.0E)
        //
        // dwight's Win7 / IE:
        // Mozilla/4.0 (compatible; MSIE 8.0; Windows NT 6.1; WOW64; Trident/4.0;
        // SLCC2; .NET CLR 2.0.50727; .NET CLR 3.5.30729; .NET CLR 3.0.30729;
        // Media Center PC 6.0; .NET4.0C; .NET4.0E)
        function is_windows_ie($user_agent) {
            define(REGEX_CONTAINS_MSIE, "/MSIE\\s\\d\\.\\d/");
            $matches_IE = preg_match(REGEX_CONTAINS_MSIE, $user_agent);
            return $matches_IE != 0;
        }

        // for the given user agent string, return TRUE if it looks like the client
        // is running some flavor of mac OS with any flavor of firefox.
        //
        // examples. should return TRUE with any of these...
        //  Mozilla/5.0 (Macintosh; U; Intel Mac OS X 10.6; en-US; rv:1.9.2)
        //      Gecko/20091218 Firefox 3.6b5
        //  Mozilla/5.0 (Macintosh; U; PPC Mac OS X 10.5; en-US; rv:1.9.2.4)
        //      Gecko/20100611 Firefox/3.6.4 GTB7.0
        // Mozilla/5.0 (Macintosh; U; Intel Mac OS X 10.7; en-US; rv:1.9.2.2)
        //      Gecko/20100316 Firefox/3.6.2
        // Mozilla/5.0 (Macintosh; U; PPC Mac OS X Mach-O; en-US; rv:1.8)
        //      Gecko/20060322 Firefox/2.0a1
        function is_mac_firefox($user_agent) {
            $is_macfirefox = false;
            $re1 = '.*?'; # Non-greedy match on filler
            $re2 = 'Macintosh'; # Word 1
            $re3 = '.*?'; # Non-greedy match on filler
            $re4 = 'Firefox'; # Word 2
            $count = preg_match_all("/" . $re1 . $re2 . $re3 . $re4 . "/s", $user_agent, $matches);
            if ($count) {
                $is_macfirefox = true;
            }
            return $is_macfirefox;
        }

        // return TRUE if the client seems to be running version of windows XP or later
        function is_windows($user_agent) {
            $is_windows = false;
            $re1 = '.*?'; # Non-greedy match on filler
            $re2 = '(Windows)'; # Word 1
            $re3 = '.*?'; # Non-greedy match on filler
            $re4 = '(NT)'; # Word 2
            $re5 = '.*?'; # Non-greedy match on filler
            $re6 = '(\\d+)'; # Integer Number 1
            $re7 = '(\\.)'; # Any Single Character 1
            $re8 = '(\\d+)'; # Integer Number 2
            $count = preg_match_all("/" . $re1 . $re2 . $re3 . $re4 . $re5 . $re6 . $re7 . $re8 . "/s", $user_agent, $matches);
            if ($count) {
                $is_windows = true;
            }
            return $is_windows;
        }

        // return TRUE if the user seems to be running a MAC.
        function is_mac_os($user_agent) {
            $is_mac_os = false;
            $re1 = '.*?'; # Non-greedy match on filler
            $re2 = '(Mac)'; # Word 1
            $re3 = '( )'; # White Space 1
            $re4 = '(OS)'; # Word 2
            $re5 = '( )'; # White Space 2
            $re6 = '(X)'; # Variable Name 1
            $count = preg_match_all("/" . $re1 . $re2 . $re3 . $re4 . $re5 . $re6 . "/s", $user_agent, $matches);
            if ($count) {
                $is_mac_os = true;
            }
            return $is_mac_os;
        }

        // generate HTML markup for a submit button
        function input_submit($element_name, $label) {
            print '<input type="submit" name="' . $element_name . '" value="';
            print htmlentities($label) . '"/>';
        }

        ////////////////////////////////////////////////////////////////////////
        // requirements state that we need to filter out a bad range of IP
        // addresses.
        // return TRUE if the give IP address is valid.
        ////////////////////////////////////////////////////////////////////////
        function is_valid_remote_ip_address($address) {
            $isvalid = false;
            $ip_parts = explode('.', $address);
            $isvalid = $ip_parts[0] != '202';
            return $isvalid;
        }

        ////////////////////////////////////////////////////////////////////////
        // main()
        ////////////////////////////////////////////////////////////////////////
        // first, get the user's IP address. Is it OK?
        $user_ip_address = $_SERVER['REMOTE_ADDR'];
        if (!is_valid_remote_ip_address($user_ip_address)) {
            exit("sorry; you have a bad IP address");
        }

        // get the user's 'agent'. This includes their OS and browser information.
        $user_agent = $_SERVER['HTTP_USER_AGENT'];

        if (is_mac_os($user_agent)) {
            if (is_mac_firefox($user_agent)) {
                input_submit("download_mac_firefox_plugin", "Press here to download mac firefox plugin now...");
            } else {
                exit("sorry. you're running a mac...but need to run Firefox to get the plugin.");
            }
            exit;
        }

        if (is_windows($user_agent)) {
            if (is_windows_ie($user_agent)) {
                input_submit("download_windows_IE_plugin", "Press here to download the IE plugin now...");
            } else {
                exit("sorry. you're running windows...but need to run Internet Explorer to get the plugin.");
            }
            exit;
        }

        exit("sorry. you're not running a mac or windows; nothing to download");
        ?>

    </body>
</html>
