<?php
session_start();
include('../init.php');
include('fn_common.php');

checkUserSession();
loadLanguage($_SESSION["language"], $_SESSION["units"]);
function haversineDistance($lat1, $lng1, $lat2, $lng2) {
    $earth_radius = 6371000; // Radius of the Earth in meters

    $lat_from = deg2rad($lat1);
    $lng_from = deg2rad($lng1);
    $lat_to = deg2rad($lat2);
    $lng_to = deg2rad($lng2);

    $lat_delta = $lat_to - $lat_from;
    $lng_delta = $lng_to - $lng_from;

    $a = sin($lat_delta / 2) ** 2 +
        cos($lat_from) * cos($lat_to) *
        sin($lng_delta / 2) ** 2;

    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    return $earth_radius * $c;
}
function processBatch($origins, $imeiMap, $destination, $googleApiKey, $radius, &$result) {
    $url = "https://maps.googleapis.com/maps/api/distancematrix/json?origins=" . implode("|", $origins) . "&destinations=$destination&key=$googleApiKey";
    $response = file_get_contents($url);

    if ($response === FALSE) {
        echo json_encode(array('message' => 'Error retrieving data from Google API'));
        exit();
    }

    $data = json_decode($response, true);

    if ($data['status'] == 'OK') {
        foreach ($data['rows'] as $index => $row) {
            if (isset($row['elements'][0]['distance']['value']) && isset($row['elements'][0]['duration']['text'])) {
                $distance = $row['elements'][0]['distance']['value']; // distance in meters
                $duration = $row['elements'][0]['duration']['text']; // duration in text format

                if ($distance <= $radius) {
                    $result[] = array(
                        'imei' => $imeiMap[$index],
                        'distance' => $distance,
                        'duration' => $duration,
                        'location' => $origins[$index]
                    );
                }
            }
        }
    } else {
        echo json_encode(array('message' => 'Error from Google API: ' . json_encode($data)));
        exit();
    }
}
$googleApiKey = $gsValues['MAP_GOOGLE_KEY']; // Replace with your actual Google API Key
if(isset($_REQUEST['form_date'])){

// Check privileges
if ($_SESSION["privileges"] == 'subuser') {
    $user_id = $_SESSION["manager_id"];
} else {
    $user_id = $_SESSION["user_id"];
}

// Fetch only the necessary fields
$q = "SELECT gso.imei, gso.lat, gso.lng FROM `gs_user_objects` guo
      JOIN `gs_objects` gso ON guo.imei = gso.imei 
      WHERE guo.user_id='".$user_id."' AND gso.active = 'true'
      ORDER BY guo.imei ASC";
$r = mysqli_query($ms, $q);

$result = array();
    if (!isset($_REQUEST['form_date']) || !isset($_REQUEST['to_date'])) {
        echo json_encode(array('message' => 'Both form_date and to_date are required'));
        exit();
    }

// Sanitize input dates
    $form_date = mysqli_real_escape_string($ms, $_REQUEST['form_date']);
    $to_date = mysqli_real_escape_string($ms, $_REQUEST['to_date']);

// Validate date format (Y-m-d H:i:s)
    function isValidDateFormat($date) {
        $d = DateTime::createFromFormat('Y-m-d H:i:s', $date);
        return $d && $d->format('Y-m-d H:i:s') === $date;
    }

    if (!isValidDateFormat($form_date) || !isValidDateFormat($to_date)) {
        echo json_encode(array('message' => 'Invalid date format. Expected Y-m-d H:i:s.'));
        exit();
    }

// Check if form_date is earlier than to_date
    if (strtotime($form_date) > strtotime($to_date)) {
        echo json_encode(array('message' => 'form_date must be earlier than to_date.'));
        exit();
    }
    
    $to_date = date('Y-m-d H:i:s', strtotime($to_date) + 86400);

    $radius = $_REQUEST['radius'] ?? 100;
    $formattedLocation = $_REQUEST['lat'] . "," . $_REQUEST['lng'];
    list($centerLat, $centerLng) = explode(",", $formattedLocation);
    while ($row = mysqli_fetch_array($r)) {
        $route = "SELECT lat,lng,dt_tracker FROM gs_object_data_{$row['imei']} WHERE dt_tracker > '$form_date' and dt_tracker < '$to_date'";
        $sw = mysqli_query ($ms, $route);
        while($rs = mysqli_fetch_array($sw)) {

            $lat = $rs['lat'];
            $lng = $rs['lng'];
            $distance = haversineDistance($centerLat, $centerLng, $lat, $lng);
            if ($distance < $radius + 20) {
                $result[] = array(
                    'imei' => $row['imei'],
                    'dt_tracker' => convUserTimezone($rs['dt_tracker']),
                    'location' => $lat . "," . $lng
                );
            }
        }

    }
    json_return("Success", $result);
    exit();
}



$location = $_REQUEST["location"]; // location in formatted address
$radius = $_REQUEST["radius"] * 1000; // radius in meters


function json_return($message, $data = null) {
    if ($data !== null) {
        $response = array('success' => $message);
        $response['data'] = $data;
    }else{
        $response = array('message' => $message);
    }
    echo json_encode($response);
}

if (empty($location)) {
    json_return("Location is Undefined");
    exit();
}
if (empty($radius)) {
    json_return("Radius is Undefined");
    exit();
}
$q = "SELECT gso.imei, gso.lat, gso.lng FROM `gs_user_objects` guo
      JOIN `gs_objects` gso ON guo.imei = gso.imei 
      WHERE guo.user_id='".$user_id."' AND gso.active = 'true'
      ORDER BY guo.imei ASC";
$r = mysqli_query($ms, $q);
$result = array();


// Convert the formatted address to latitude and longitude using Google Geocoding API
$geocodeUrl = "https://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($location)."&key=".$googleApiKey;
$geocodeResponse = file_get_contents($geocodeUrl);
$geocodeData = json_decode($geocodeResponse, true);

if ($geocodeData['status'] == 'OK') {
    $lat = $geocodeData['results'][0]['geometry']['location']['lat'];
    $lng = $geocodeData['results'][0]['geometry']['location']['lng'];
    $formattedLocation = $lat . "," . $lng;
} else {
    json_return("Failed to convert address to coordinates.");
    exit();
}

$origins = [];
$imeiMap = [];
while ($row = mysqli_fetch_array($r)) {
    $origins[] = $row['lat'] . "," . $row['lng'];
    $imeiMap[] = $row['imei'];

    // Process in batches of 25 origins
    if (count($origins) == 25) {
        processBatch($origins, $imeiMap, $formattedLocation, $googleApiKey, $radius, $result);
        $origins = [];
        $imeiMap = [];
    }
}

// Process any remaining origins
if (!empty($origins)) {
    processBatch($origins, $imeiMap, $formattedLocation, $googleApiKey, $radius, $result);
}

if (!empty($result)) {
    json_return("Success", $result);
} else {
    json_return("No objects found within the specified radius.");
}


?>
