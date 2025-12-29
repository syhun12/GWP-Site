<?php
/*include $_SERVER['DOCUMENT_ROOT']."/lib_inc.php";
include $_SERVER['DOCUMENT_ROOT']."/vendor/autoload.php";

ini_set('display_errors', '1');

$client = new Google_Client();
$client->setAuthConfigFile('client_secret_inxight.json');
$client->setRedirectUri('https://kdp.modulabs.co.kr/mng/oauth2callback.php');
$client->addScope(Google_Service_Calendar::CALENDAR_READONLY);

if (! isset($_GET['code'])) {
    $auth_url = $client->createAuthUrl();
    header('Location: ' . filter_var($auth_url, FILTER_SANITIZE_URL));
} else {
    $client->authenticate($_GET['code']);
    $_SESSION['access_token'] = $client->getAccessToken();
    $redirect_uri = 'https://kdp.modulabs.co.kr/mng/space_rental_update.php';
    header('Location: ' . filter_var($redirect_uri, FILTER_SANITIZE_URL));
}*/
?>