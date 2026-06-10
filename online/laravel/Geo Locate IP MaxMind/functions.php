<?php
function get_ip_address(){
    if (isset($_SERVER)) {
        if (isset($_SERVER["HTTP_X_FORWARDED_FOR"]) && ip2long($_SERVER["HTTP_X_FORWARDED_FOR"]) !== false) {
            $ipadres = $_SERVER["HTTP_X_FORWARDED_FOR"];
        } elseif (isset($_SERVER["HTTP_CLIENT_IP"])  && ip2long($_SERVER["HTTP_CLIENT_IP"]) !== false) {
            $ipadres = $_SERVER["HTTP_CLIENT_IP"];
        } else {
            $ipadres = $_SERVER["REMOTE_ADDR"];
        }
    } else {
        if (getenv('HTTP_X_FORWARDED_FOR') && ip2long(getenv('HTTP_X_FORWARDED_FOR')) !== false) {
            $ipadres = getenv('HTTP_X_FORWARDED_FOR');
        } elseif (getenv('HTTP_CLIENT_IP') && ip2long(getenv('HTTP_CLIENT_IP')) !== false) {
            $ipadres = getenv('HTTP_CLIENT_IP');
        } else {
            $ipadres = getenv('REMOTE_ADDR');
        }
    }
    return $ipadres;
}

function GeoPlugin($ip,$que){
    $url="http://www.geoplugin.net/php.gp?ip=";
    $geo = unserialize(file_get_contents($url.$ip));
    return $geo[$que];
}

function IpGeolocation($ip,$que){
    $url="https://api.ipgeolocationapi.com/geolocate/";
    $geo=json_decode(file_get_contents($url.$ip),TRUE);
    return $geo[$que];
}

function prefered_language(array $available_languages, $http_accept_language) {

    $available_languages = array_flip($available_languages);

    $langs;
    preg_match_all('~([\w-]+)(?:[^,\d]+([\d.]+))?~', strtolower($http_accept_language), $matches, PREG_SET_ORDER);
    foreach($matches as $match) {

        list($a, $b) = explode('-', $match[1]) + array('', '');
        $value = isset($match[2]) ? (float) $match[2] : 1.0;

        if(isset($available_languages[$match[1]])) {
            $langs[$match[1]] = $value;
            continue;
        }

        if(isset($available_languages[$a])) {
            $langs[$a] = $value - 0.1;
        }

    }
    arsort($langs);

    return $langs;
}
?>