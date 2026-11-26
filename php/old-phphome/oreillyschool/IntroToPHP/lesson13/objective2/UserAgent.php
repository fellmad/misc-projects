<?php
////////////////////////////////////////////////////////////////////////////////
// class UserAgent
// from lesson 10
//
// added get_plugin_type() and get_os_type() for lesson 13; handir helpers
////////////////////////////////////////////////////////////////////////////////

class UserAgent {
    const PLUGIN_DOWNLOAD_TYPE_UNDEFINED = -1;
    const PLUGIN_DOWNLOAD_TYPE_MAC_FIREFOX = 0;
    const PLUGIN_DOWNLOAD_TYPE_WIN_IE = 1;
    const OS_TYPE_UNDEFINED = -1;
    const OS_TYPE_MAC = 0;
    const OS_TYPE_WINDOWS = 1;

    ////////////////////////////////////////////////////////////////////////////
    //  public function get_os_type()
    // return the OS type of the end-user's environment...mac, window, or other
    ////////////////////////////////////////////////////////////////////////////
    public function get_os_type($user_agent) {
        if ($this->is_windows($user_agent)) {
            return UserAgent::OS_TYPE_WINDOWS;
        }
        if ($this->is_mac_os($user_agent)) {
            return UserAgent::OS_TYPE_MAC;
        }
        return UserAgent::OS_TYPE_UNDEFINED;
    }

    ////////////////////////////////////////////////////////////////////////////
    // public function get_plugin_type()
    //
    // for the given 'server user agent', return the plugin type that the end-
    // user will download...
    ////////////////////////////////////////////////////////////////////////////
    public function get_plugin_type($user_agent) {
        // return this by default:
        $plugin_type = UserAgent::PLUGIN_DOWNLOAD_TYPE_UNDEFINED;

        switch ($this->get_os_type($user_agent)) {
            case UserAgent::OS_TYPE_MAC:
                if ($this->is_mac_firefox($user_agent)) {
                    $plugin_type = UserAgent::PLUGIN_DOWNLOAD_TYPE_MAC_FIREFOX;
                }
                break;

            case UserAgent::OS_TYPE_WINDOWS:
                if ($this->is_windows_ie($user_agent)) {
                    $plugin_type = UserAgent::PLUGIN_DOWNLOAD_TYPE_WIN_IE;
                }
                break;
        }
        return $plugin_type;
    }

    /*
    * use the data found at this website to create some functions
    * used for lesson 10 objective 2
    *
    * http://www.useragentstring.com/pages/Firefox/
    * http://www.zytrax.com/tech/web/browser_ids.htm
    *
    * THIS WEBSITE IS AWESOME!!! http://www.txt2re.com/
    */

    // for the given user agent string, return TRUE if it looks like the client
    // is running some flavor of windows with IE.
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
    public function is_windows_ie($user_agent) {
        define(REGEX_CONTAINS_MSIE, "/MSIE\\s\\d\\.\\d/");
        $matches_IE = preg_match(REGEX_CONTAINS_MSIE, $user_agent);
        return $matches_IE != 0;
    }

    // for the given user agent string, return TRUE if it looks like the client
    // is running some flavor of mac OS with any flavor of firefox.
    //
    // examples:
    //  Mozilla/5.0 (Macintosh; U; Intel Mac OS X 10.6; en-US; rv:1.9.2)
    //      Gecko/20091218 Firefox 3.6b5
    //  Mozilla/5.0 (Macintosh; U; PPC Mac OS X 10.5; en-US; rv:1.9.2.4)
    //      Gecko/20100611 Firefox/3.6.4 GTB7.0
    // Mozilla/5.0 (Macintosh; U; Intel Mac OS X 10.7; en-US; rv:1.9.2.2)
    //      Gecko/20100316 Firefox/3.6.2
    // Mozilla/5.0 (Macintosh; U; PPC Mac OS X Mach-O; en-US; rv:1.8)
    //      Gecko/20060322 Firefox/2.0a1
    public function is_mac_firefox($user_agent) {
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

    // Mozilla/5.0 (compatible; MSIE 8.0; Windows NT 5.1; Trident/4.0; SLCC1; .NET CLR 3.0.4506.2152; .NET CLR 3.5.30729; .NET CLR 1.1.4322)
    public function is_windows($user_agent) {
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

    // Mozilla/5.0 (Macintosh; U; Intel Mac OS X; en-US; rv:1.8.1.8pre) Gecko/20071001 Firefox/2.0.0.7 Navigator/9.0RC1
    public function is_mac_os($user_agent) {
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

    function is_valid_remote_ip_address($address) {
        $isvalid = false;
        $ip_parts = explode('.', $address);
        $isvalid = $ip_parts[0] != '202';
        return $isvalid;
    }
}

?>