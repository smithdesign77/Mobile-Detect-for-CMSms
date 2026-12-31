<?php
/**
 * PlatformDetect class
 * Detects browser name and operating system from the HTTP User-Agent.
 *
 * Originally embedded in function.mobiledetect.php by Goran Ilic.
 * Extracted to standalone file for MobileDetect module.
 */
class PlatformDetect
{
    // most specific first: nearly every browser also claims to be Chrome or Safari
    private static array $browser_names = [
        '/edg(e|a|ios)?\//i'         => 'Edge',
        '/opr\/|opios|opera/i'       => 'Opera',
        '/samsungbrowser/i'          => 'Samsung Internet',
        '/firefox|fxios/i'           => 'Firefox',
        '/msie|trident/i'            => 'Internet Explorer',
        '/konqueror/i'               => 'Konqueror',
        '/maxthon/i'                 => 'Maxthon',
        '/netscape/i'                => 'Netscape',
        '/chrome|crios|crmo/i'       => 'Chrome',
        '/safari/i'                  => 'Safari',
        '/mobile/i'                  => 'Handheld Browser',
    ];

    private static array $operating_systems = [
        '/windows nt 10.0/i'                       => 'Windows 10',
        '/windows nt 6.2/i'                        => 'Windows 8',
        '/windows nt 6.1/i'                        => 'Windows 7',
        '/windows nt 6.0/i'                        => 'Windows Vista',
        '/windows nt 5.2/i'                        => 'Windows Server 2003/XP x64',
        '/windows nt 5.1/i'                        => 'Windows XP',
        '/windows xp/i'                            => 'Windows XP',
        '/windows phone os|xblwp7|zunewp7/i'       => 'Windows Phone',
        '/macintosh|mac os x/i'                    => 'Mac OS X',
        '/mac_powerpc/i'                           => 'Mac OS 9',
        '/linux/i'                                 => 'Linux',
        '/ubuntu/i'                                => 'Ubuntu',
        '/iphone/i'                                => 'iPhone',
        '/ipod/i'                                  => 'iPod',
        '/ipad/i'                                  => 'iPad',
        '/android/i'                               => 'Android',
        '/blackberry/i'                            => 'BlackBerry',
        '/webos/i'                                 => 'Mobile',
    ];

    public function getOperatingSystem(): ?string
    {
        $agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        // the tables are ordered from generic to specific, so the last match wins
        // (an iPhone also says "Mac OS X", Android also says "Linux")
        $found = null;
        foreach (self::$operating_systems as $regex => $value) {
            if (preg_match($regex, $agent)) {
                $found = $value;
            }
        }
        return $found;
    }

    public function getBrowser(): ?string
    {
        $agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        foreach (self::$browser_names as $regex => $value) {
            if (preg_match($regex, $agent)) {
                return $value;
            }
        }
        return null;
    }
}
