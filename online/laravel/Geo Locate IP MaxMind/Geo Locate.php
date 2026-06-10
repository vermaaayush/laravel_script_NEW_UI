<?php
include_once('functions.php');
$IpAddress = get_ip_address();
try{
    $region = GeoPlugin($IpAddress,"geoplugin_regionName");
    $country= IpGeolocation($IpAddress,"name");
    $countrylang=IpGeolocation($IpAddress,"languages_official")["0"];
    $coord = "(".IpGeolocation($IpAddress,"geo")["latitude"].",".IpGeolocation($IpAddress,"geo")["longitude"].")";
} catch (Exception $e) {
    $countrylang= isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2) : 'en';
}
?>
<style>
    /*GTranslate css*/
    font font {
        /*display: none !important;/**/
    }

    .goog-te-gadget-simple {
        background-color: #4a2a22 !important;
        border: 1px solid #4a2a22 !important;
        padding: 3px !important;
        border-radius: 10px !important;
        font-size: 1rem !important;
        line-height: 2rem !important;
        display: inline-block;
        cursor: pointer;
        zoom: 1;
    }

    .goog-te-menu-value,
    a.goog-te-menu2-item div span.text {
        color: white !important;
        /*el color del texto del boton, los del menu quien sabe como se cambian*/
    }

    .goog-te-gadget-icon {
        /*esto es el icono*/
        background-image: url("https://img.icons8.com/color/32/000000/translate-text.png") !important;
        background-position: 0px 0px;
        height: 32px !important;
        width: 32px !important;
        /*display: none;/**/
        /*margin-right: 5px !important;/**/
    }


    .goog-te-menu-value span:nth-child(5),
    .goog-te-menu-value span:nth-child(3),
    .goog-te-menu-value img,
    .goog-te-gadget-simple img {
        /*esto elimina la flechita hacia abajo y el icono default*/
        display: none;
        border: none !important;
    }


    .goog-te-banner-frame.skiptranslate {
        display: none !important;
    }

    body {
        top: 0px !important;
    }


    .skiptranslate+font font {
        display: none !important;
        /**/
    }

    .goog-te-combo {
        background-color: #4a2a22 !important;
        border: 1px solid #4a2a22 !important;
        padding: 3px !important;
        border-radius: 10px !important;
        font-size: 1rem !important;
        line-height: 2rem !important;
        display: inline-block;
        cursor: pointer;
        zoom: 1;
        color: white;
    }

    .goog-logo-link {
        display: none !important;
    }

    .goog-te-gadget {
        color: transparent !important;
    }

</style>
<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            IncludedLanguage: 'es',
            autoDisplay: true,
            includedLanguages: '' //si esto lo dejas en '' te pone todos en el orden que los pongas 'de,fr,es'
        }, 'google_translate_element');
    }
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<script src="https://code.jquery.com/jquery-latest.min.js"></script>
<div id="google_translate_element" style="text-align:center !important; margin-top: 20px;"></div>