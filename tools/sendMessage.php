<?php
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

require 'vendor/autoload.php';

error_reporting(E_ALL);
// Path to the service account key
$serviceAccountPath = __DIR__.'/fs.json';

// Initialize Firebase Messaging
$factory = (new Factory())->withServiceAccount($serviceAccountPath);
$messaging = $factory->createMessaging();
function sendMessage($id, $subject, $message){
    global $ms;
    $sql = "SELECT fcm_token FROM gs_users WHERE id = $id";
    $r = mysqli_query($ms, $sql);
    $res = mysqli_fetch_array($r);
    $token = $res['fcm_token'];
    if(!empty($token)){
        $tokens = json_decode($token, true);
    }
    //store messages to gs_messages
    $sql = "INSERT INTO `gs_masseges` (`id`, `user_id`, `subject`, `message`, `sent_time`, `status`) VALUES (NULL, '$id', '$subject', '$message', CURRENT_TIMESTAMP, 'pending')";
    $d = mysqli_query($ms, $sql);
    if(count($tokens) > 0){
        sendMobileMessage($tokens, $subject, $message, $d, $id);
    }
}
function sendMobileMessage($testTokens, $subject, $body, $messageId = 1, $user_id = -1){
    global $messaging, $ms;
    foreach ($testTokens as $key => $token) {
        $data = [
            'title' => $subject,
            'body' => $body,
            'route' => $messageId,
            'user_id' => $user_id,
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
        } catch (Exception $e) {
            echo "Failed for the key: $token";
            if($user_id != - 1){
                unset($testTokens[$key]);
                $tokens = json_encode($testTokens, true);
                $sql = "UPDATE `gs_users` SET `fcm_token` = '$tokens' WHERE id = $user_id";
                $d = mysqli_query($ms, $sql);
            }
        }
    }
}