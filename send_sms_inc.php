<?php

$defaultSdkVersion = 'php/4.0.2';
$defaultOsPlatform = PHP_OS . ' | ' . phpversion();

$config = array(
    "apiKey" => "NCSCBFHUQSRNCH5G",
    "apiSecret" => "C1ZFY3UTCEWPLHZADGYJ8UHENPXWC4I4",
    "protocol" => "https",
    "domain" => "api.solapi.com",
    "prefix" => ""
);

// printr(PHP_OS);

function get_header()
{
    global $config;
    $apiKey = $config["apiKey"];
    $apiSecret = $config["apiSecret"];
    date_default_timezone_set('Asia/Seoul');
    $date = date('Y-m-d\TH:i:s.Z\Z', time());
    $salt = uniqid();
    $signature = hash_hmac('sha256', $date . $salt, $apiSecret);
    return "Authorization: HMAC-SHA256 apiKey={$apiKey}, date={$date}, salt={$salt}, signature={$signature}";
}

function getExactMicroTime()
{
    return array_sum(explode(' ', microtime()));
}

function debug_request($method, $resource, $data, $headers = null)
{
    global $config;
    $url = "{$config['protocol']}://{$config['domain']}";
    if ($config['prefix']) {
        $url .= $config['prefix'];
    }
    $url .= $resource;

    date_default_timezone_set('Asia/Seoul');

    $startTime = getExactMicroTime();
    $formattedStartTime = date("Y-m-d H:i:s", $startTime);

    // printr($url);

    error_log($url, 3, "./solapi.log.php");

    error_log("\n\n----- REQUEST PARAMETER: ${formattedStartTime} -----\n", 3, "./solapi.log.php");
    error_log(json_encode($data), 3, "./solapi.log.php");
    error_log("\n", 3, "./solapi.log.php");

    $result = request($method, $resource, $data, $headers);

    $endTime = getExactMicroTime();
    $formattedEndTime = date("Y-m-d H:i:s", $endTime);

    error_log("\n----- HTTP RESPONSE: ${formattedEndTime} -----\n", 3, "./solapi.log.php");
    error_log(json_encode($result), 3, "./solapi.log.php");

    error_log("\n", 3, "./solapi.log.php");

    $duration = $endTime - $startTime;
    error_log("\n----- Duration(Seconds): ${duration} -----\n\n", 3, "./solapi.log.php");

    return $result;
}

function request($method, $resource, $data = false, $headers = null)
{
    global $config;
    $url = "{$config['protocol']}://{$config['domain']}";
    if ($config['prefix']) {
        $url .= $config['prefix'];
    }
    $url .= $resource;

    try {
        // printr($data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
        switch ($method) {
            case "POST":
            case "PUT":
            case "DELETE":
                if ($data) {
                    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
                }
                break;
            default: // GET
                if ($data) {
                    $url = sprintf("%s?%s", $url, http_build_query($data));
                }
        }
        $http_headers = array(get_header(), "Content-Type: application/json", "X-Solapi-Debug: true");
        if (is_array($headers)) {
            $http_headers = array_merge($http_headers, $headers);
        }
        // printr($http_headers);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $http_headers);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSLVERSION, 0);
        if (curl_error($curl)) {
            print curl_error($curl);
        }
        $result = curl_exec($curl);
        // printr($result);
        curl_close($curl);
        return json_decode($result);
    } catch (Exception $err) {
        print $err->getTraceAsString();
        return $err->getMessage();
    }
}

function send_messages($messages, $allowDuplicates = false, $debugMode = false)
{
    global $defaultSdkVersion, $defaultOsPlatform;
    $params = array(
        "agent" => array(
            "sdkVersion" => $defaultSdkVersion,
            "osPlatform" => $defaultOsPlatform
        ),
        "messages" => $messages,
        "allowDuplicates" => $allowDuplicates
    );
    if ($debugMode) {
        return debug_request("POST", "/messages/v4/send-many", $params);
    } else {
        return request("POST", "/messages/v4/send-many", $params);
    }
}
