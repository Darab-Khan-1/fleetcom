<?php
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

include ('../init.php');
include ('../func/fn_common.php');
require 'vendor/autoload.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Path to the service account key
$serviceAccountPath = 'fs.json';

// Initialize Firebase Messaging
$factory = (new Factory())->withServiceAccount($serviceAccountPath);
$messaging = $factory->createMessaging();
function sendMessage($testTokens){
    global $messaging;
    foreach ($testTokens as $token) {
        $data = [
            'title' => "Good Luck All Users",
            'body' => "GPScom",
            'route' => "1155",
            'type' => 'message',
            'sound' => "alarm1", // Specify the sound dynamically
            'click_action' => 'FLUTTER_NOTIFICATION_CLICK' // Required for action buttons
        ];
        $message = CloudMessage::withTarget('token', $token)
            ->withData($data) // optional
            ->withAndroidConfig([
                'notification' => [
                    'sound' => "alarm1",
                    'channel_id' => 'high_importance_channel_2alarm1',
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK', // Required for action buttons
                ],
            ])
            ->withApnsConfig([
                'payload' => [
                    'aps' => [
                        "mutable-content" => 1,
                        "content-available" => 1,
                        'sound' => "default",
                    ],
                ],
            ]);
        try {
            $messaging->send($message);
            echo "Test FCM sent to token {$token} successfully.\n";
        } catch (Exception $e) {
            echo "Error sending message to token {$token}: " . $e->getMessage()."\n";
        }
    }
}
function checkOverspeedInBatches($objects, $googleApiKey, $batchSize = 100) {
    return false;
    $overspeedingObjects = [];
    $batches = array_chunk($objects, $batchSize); // Split the objects into batches

    foreach ($batches as $batch) {
        // Prepare the path parameter by concatenating lat,lng pairs
        $points = [];
        foreach ($batch as $object) {
            if ($object['lat'] != 0 && $object['lng'] != 0 && $object['active'] === 'true') {
                $lat = $object['lat'];
                $lng = $object['lng'];
                $points[] = "$lat,$lng";
            }
        }

        // Join the points with '|' to send multiple points in a single request
        $path = implode('|', $points);
        echo $snapUrl = "https://roads.googleapis.com/v1/speedLimits?path=$path&key=$googleApiKey";

        // Send the batch request to Google API
        $response = @file_get_contents($snapUrl);

        if ($response === FALSE) {
            // Handle API request failure
            echo "Error fetching data from Google API for batch\n";
            continue;
        }

        $data = json_decode($response, true);

        if (isset($data['speedLimits'])) {
            foreach ($data['speedLimits'] as $index => $speedLimitInfo) {
                $roadSpeedLimit = $speedLimitInfo['speedLimit']; // Speed limit in m/s
                $roadSpeedLimitKmH = $roadSpeedLimit * 3.6; // Convert to km/h

                // Get the corresponding object from the batch
                $object = $batch[$index];
                $speed = $object['speed'];

                // Compare the object's speed with the road speed limit
                if ($speed > $roadSpeedLimitKmH) {
                    // Add to overspeedingObjects array if overspeed
                    $overspeedingObjects[] = $object;
                }
            }
        }

        // Add a small delay between batches to avoid API rate limits
        usleep(200000); // 200 milliseconds (adjust as needed)
    }

    // Return objects that are overspeeding
    return $overspeedingObjects;
}



// Fetch active users
$users = mysqli_query($ms, "SELECT id, email, lastEvent, fcm_token, push_notify_mobile FROM gs_users WHERE active = 'true'");
if (!$users) {
    die("Error fetching users: " . mysqli_error($ms));
}
while ($user = mysqli_fetch_assoc($users)) {
    $testTokens = json_decode($user['fcm_token'], true);
    $lastEvent = intval($user['lastEvent']);
    $id = $user['id'];
    $push_notify_mobile = $user['push_notify_mobile'];

    // Fetch new events for the user
    $events = mysqli_query($ms, "SELECT * FROM `gs_user_last_events_data` WHERE `user_id` = '$id' and `event_id` > '$lastEvent' order by event_id ASC");
    if (!$events) {
        echo "Error fetching events for user $id: " . mysqli_error($ms)."\n";
        continue;
    }
    $lastEventValue = mysqli_fetch_assoc(mysqli_query($ms, "SELECT event_id  FROM `gs_user_last_events_data` ORDER BY `event_id` DESC LIMIT 1"));
    $updatedEvent = $lastEventValue['event_id'];
    mysqli_query($ms, "UPDATE gs_users SET `lastEvent` = '$updatedEvent' WHERE id = '$id'");

    if (mysqli_num_rows($events) > 0) {
        if ($push_notify_mobile == true) {
            while ($event = mysqli_fetch_assoc($events)) {
                file_put_contents("x.json",json_encode($event,JSON_PRETTY_PRINT));
                if ($event['notify_push'] && $event['notify_push'] != "false") {

                    $sound = 'alarm1';
                    if ($event['notify_system']) {
                        $sTs = explode(",", $event['notify_system']);
                        if (!$sTs[2]) {
                            continue;
                        }
                        if (isset($sTs[3]) && $sTs[3] != '') {
                            $sound = explode(".", strtolower($sTs[3]))[0];
                        }
                    }
                    $eventId = $event['event_id'];
                    foreach ($testTokens as $i => $token) {
                        $data = [
                            'title' => $event['name'],
                            'body' => $event['event_desc'],
                            'route' => "$eventId",
                            'user_id' => "$id",
                            "type" => "event",
                            'sound' => $sound, // Specify the sound dynamically
                            'click_action' => 'FLUTTER_NOTIFICATION_CLICK' // Required for action buttons
                        ];
                        $message = CloudMessage::withTarget('token', $token)
                            ->withData($data) // optional
                            ->withAndroidConfig([
                                'notification' => [
                                    'sound' => $sound,
                                    'channel_id' => 'high_importance_channel_2' . $sound,
                                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK', // Required for action buttons
                                ],
                            ])
                            ->withApnsConfig([
                                'payload' => [
                                    'aps' => [
                                        "mutable-content" => 1,
                                        "content-available" => 1,
                                        'sound' => $sound,
                                    ],
                                ],
                            ]);
                        try {
                            $messaging->send($message);
                            echo "Message sent to token {$token} successfully.\n";
                        } catch (Exception $e) {
                            echo "Error sending message to token {$token}: " . $e->getMessage() . "\n";
                        }
                    }
                }
            }
        }
    }

    /**
    $id = mysqli_real_escape_string($ms, $id); // Escaping $id for safety

    $objects_query = "SELECT gs_objects.*, gs_user_objects.*, gs_user_object_groups.*
    FROM gs_user_objects
    INNER JOIN gs_objects ON gs_user_objects.imei = gs_objects.imei
    LEFT JOIN gs_user_object_groups ON gs_user_objects.group_id = gs_user_object_groups.group_id
    WHERE gs_user_objects.user_id = $id;";

    $result_objects = mysqli_query($ms, $objects_query);

    if ($result_objects) {
    $objects = [];
    while ($row = mysqli_fetch_assoc($result_objects)) {
    // Assuming 'active' is a boolean or status indicating activity
    if (!$row['active']) continue;
    //            echo json_encode($row, true);
    //            echo "<br><br>";
    $objects[] = $row;
    }

    if($objects){
    $overSpeeds = checkOverspeedInBatches($objects, $gsValues['MAP_GOOGLE_KEY_NOLANG'], 50);
    echo '<pre>';
    echo json_encode($overSpeeds, true);
    echo '</pre>';
    }

    // Print the entire array of objects after the loop
    } else {
    // Error handling if query fails
    echo "Query failed: " . mysqli_error($ms);
    }
     *
     * */


}
echo "Updated at : " . date("Y-m-d H:i:s") ."\n";
