<?php

include $_SERVER['DOCUMENT_ROOT']."/lib_inc.php";
include $_SERVER['DOCUMENT_ROOT']."/vendor/autoload.php";

//composer install --ignore-platform-reqs
//PHP 버전문제로 위에 처럼 재설치해야함

ini_set('display_errors', '1');

// Get the API client and construct the service object.
// putenv('GOOGLE_APPLICATION_CREDENTIALS='.__DIR__.'/mng/client_secret_876542025607.json');
// // putenv('GOOGLE_APPLICATION_CREDENTIALS='.__DIR__.'/mng/inxight-92297-477835edb852.json');
// $client = new Google\Client();
// $client->useApplicationDefaultCredentials();

// use Google\Client;
// use Google\Service\Calendar;

// $client = new Google\Client();
// $client->setAuthConfigFile('./client_secret.json');
// $client->setRedirectUri('https://gwpacific.com/mng/test2.php');
// // $client->setApprovalPrompt('consent');
// // $client->setIncludeGrantedScopes(true);
// $client->addScope("https://www.googleapis.com/auth/calendar.events");
// $service = new Google\Service\Calendar($client);

// if (! isset($_GET['code'])) {
//     $auth_url = $client->createAuthUrl();
//     header('Location: ' . filter_var($auth_url, FILTER_SANITIZE_URL));
// } else {
//     $client->authenticate($_GET['code']);
//     $_SESSION['access_token'] = $client->getAccessToken();

//     printr($_SESSION['access_token']);
// }

// printr($client);

// $event = new Google_Service_Calendar_Event(array(
//     'summary' => 'Google I/O 2015',
//     'location' => '800 Howard St., San Francisco, CA 94103',
//     'description' => 'A chance to hear more about Google\'s developer products.',
//     'start' => array(
//       'dateTime' => '2023-04-20T09:00:00-07:00',
//       'timeZone' => 'Asis/Seoul',
//     ),
//   ));

// $calendarId = 'inxight.co.kr@gmail.com';
// $event = $service->events->insert($calendarId, $event);
// printr('Event created: %s\n', $event->htmlLink);

// $service = new Calendar($client);


// printr($client);

// // Print the next 10 events on the user's calendar.
// try {
//     $calendarId = 'inxight.co.kr@gmail.com';
//     $optParams = array(
//         'maxResults' => 10,
//         'orderBy' => 'startTime',
//         'singleEvents' => true,
//         'timeMin' => date('c'),
//     );
//     $results = $service->events->listEvents($calendarId, $optParams);
// } catch(Exception $e) {
//     // TODO(developer) - handle error appropriately
//     echo 'Message: ' .$e->getMessage();
// }
// // [END calendar_quickstart]



$client = new Google_Client();
$client->setAuthConfig('client_secret_inxight.json');
$client->addScope(Google_Service_Calendar::CALENDAR_READONLY);

if (isset($_SESSION['access_token']) && $_SESSION['access_token']) {
    $client->setAccessToken($_SESSION['access_token']);

    // Print the next 10 events on the user's calendar.
    $calendarId = 'inxight.co.kr@gmail.com';
    $optParams = array(
      'maxResults' => 10,
      'orderBy' => 'startTime',
      'singleEvents' => true,
      'timeMin' => date('c'),
    );

    $service = new Google_Service_Calendar($client);
    $results = $service->events->listEvents($calendarId, $optParams);

    if (count($results->getItems()) == 0) {
        print "No upcoming events found.\n";
    } else {
        print "Upcoming events:\n";
        foreach ($results->getItems() as $event) {
            $start = $event->start->dateTime;
            if (empty($start)) {
                $start = $event->start->date;
            }
            printf("%s (%s)\n", $event->getSummary(), $start);
        }
    }
} else {
    $redirect_uri = 'https://kdp.modulabs.co.kr/mng/oauth2callback.php';
    header('Location: ' . filter_var($redirect_uri, FILTER_SANITIZE_URL));
}

include $_SERVER['DOCUMENT_ROOT']."/tail.inc.php";
