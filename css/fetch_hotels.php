<?php
header("Content-Type: application/json");

$booking_api_key = "613be94c75mshd53941d6af8f8abp1425b1jsn5d9cb1623c16";
$booking_api_host = "booking-com15.p.rapidapi.com";

$location = isset($_GET["location"]) ? trim($_GET["location"]) : "mumbai";

if (empty($location)) {
    echo json_encode(["error" => "Location is required"]);
    exit;
}

// Step 1: Get Destination ID from Booking API
function getDestinationID($city) {
    global $booking_api_key, $booking_api_host;

    $url = "https://booking-com15.p.rapidapi.com/api/v1/hotels/searchDestination?query=" . urlencode($city) . "&languagecode=en-us";

    $options = [
        "http" => [
            "header" => "X-RapidAPI-Key: $booking_api_key\r\n" . 
                        "X-RapidAPI-Host: $booking_api_host\r\n",
            "method" => "GET"
        ]
    ];

    $context = stream_context_create($options);
    $response = file_get_contents($url, false, $context);
    $data = json_decode($response, true);

    return $data['data'][0]['dest_id'] ?? null;
}

// Step 2: Get Hotels Using Destination ID
function fetchHotels($dest_id) {
    global $booking_api_key, $booking_api_host;

    if (!$dest_id) {
        return ["error" => "Invalid location"];
    }

    $url = "https://booking-com15.p.rapidapi.com/api/v1/hotels/searchHotels?dest_id=$dest_id&search_type=CITY&page_number=1&languagecode=en-us";

    $options = [
        "http" => [
            "header" => "X-RapidAPI-Key: $booking_api_key\r\n" . 
                        "X-RapidAPI-Host: $booking_api_host\r\n",
            "method" => "GET"
        ]
    ];

    $context = stream_context_create($options);
    $response = file_get_contents($url, false, $context);
    $data = json_decode($response, true);

    return $data['data']['hotels'] ?? [];
}

// Get Destination ID and Fetch Hotels
$dest_id = getDestinationID($location);
$hotels = fetchHotels($dest_id);

// Return JSON
echo json_encode($hotels);
