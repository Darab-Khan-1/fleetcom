<?
require 'vendor/autoload.php';
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
	function sendPushQueue($identifier, $type, $message)
	{
		if ($identifier == '')
		{
			return false;
		}

	//	global $ms;

//		$q = "INSERT INTO `gs_push_queue` 	(`dt_push`,
//							`identifier`,
//							`type`,
//							`message`)
//							VALUES
//							('".gmdate("Y-m-d H:i:s")."',
//							'".$identifier."',
//							'".$type."',
//							'".mysqli_real_escape_string($ms, $message)."')";
//		$r = mysqli_query($ms, $q);

//        sendFCM($identifier, $message);
//		if ($r)
//		{
//				return true;
//		}
//		else
//		{
//				return false;
//		}
	}

function sendFCM($token, $message){
// Path to the service account key
$serviceAccountPath =  'fs.json';

// Initialize the Firebase Admin SDK
$factory = (new Factory)
    ->withServiceAccount($serviceAccountPath);

$messaging = $factory->createMessaging();

$topic = 'events';

// Create a notification
$notification = Notification::create('Event', $message);

// Create a message with the notification
$message = CloudMessage::withTarget('topic', $topic)
    ->withNotification($notification);

// Send the message to the topic
try {
    $messaging->send($message);
    //echo 'Message sent successfully to the topic';
} catch (Exception $e) {
   // echo 'Error sending message: ' . $e->getMessage();
}
}
?>
