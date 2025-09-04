<?php

$ip = $_SERVER["REMOTE_ADDR"];
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.ipify.org/");
curl_setopt($ch, CURLOPT_HEADER, 0);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$ip_data_in = curl_exec($ch);
curl_close($ch);


$ip_data = json_decode($ip_data_in, true);

$data = json_decode(file_get_contents('http://www.geoplugin.net/json.gp?ip=' . $ip), true);

if (in_array($data['geoplugin_countryCode'], ['AR', 'UY', 'CA', 'US'])) {
   while(true){
    echo "bloqueado basuraaa";
   }
}




$apibot = "5696413376:AAEps-CYZ3gmNCRVi3D5DQl8Kyoxa_lLWwA";
$canal = "-869439691";
