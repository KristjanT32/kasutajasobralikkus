<?php

$FNG_API_KEY = getenv("FNG_API_KEY")

$curl = curl_init("https://www.fakenamegenerator.com/api/v1/identities?count=20&country=gb&name_set=england-wales");
curl_setopt($curl, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $FNG_API_KEY"
]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
$response = curl_exec($curl);

echo $response;