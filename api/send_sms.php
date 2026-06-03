<?php

$number = "8310223255"; // Receiver number

$message = "Emergency Alert! Help is needed immediately.";

$fields = array(
    "message" => $message,
    "language" => "english",
    "route" => "q",
    "numbers" => $number,
);

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => "https://www.fast2sms.com/dev/bulkV2",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_SSL_VERIFYHOST => 0,
    CURLOPT_SSL_VERIFYPEER => 0,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => json_encode($fields),
    CURLOPT_HTTPHEADER => array(
        "authorization: oV1DmxjE8QaX9zyZ5M2Bnwh3JHYIUeGNtpA6gs7brSqWvLRFlOfm2Z9GnXHULEkBsdDCoaVqe87xM4Jg",
        "accept: */*",
        "cache-control: no-cache",
        "content-type: application/json"
    ),
));

$response = curl_exec($curl);

$err = curl_error($curl);

curl_close($curl);

if ($err) {

    echo "cURL Error #:" . $err;

} else {

    echo "SMS Sent Successfully";
}
?>