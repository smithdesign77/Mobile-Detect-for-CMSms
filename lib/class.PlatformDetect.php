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
    private static array $browser_names = [
        '/msie/i'       => 'Internet Explorer',
        '/firefox/i'    => 'Firefox',
        '/safari/i'     => 'Safari',
        '/chrome/i'     => 'Chrome',
        '/opera/i'      => 'Opera',
        '/netscape/i'   => 'Netscape',
        '/maxthon/i'    => 'Maxthon',
        '/konqueror/i'  => 'Konqueror',
        '/mobile/i'     => 'Handheld Browser',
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
        foreach (self::$operating_systems as $regex => $value) {
            if (preg_match($regex, $agent)) {
                return $value;
            }
        }
        return null;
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
