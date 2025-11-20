<?
	ob_start();
	//echo "OK";
	//header("Content-length: " . (string)ob_get_length());
	ob_end_flush();
	
	chdir('../');
	include ('s_insert.php');
//file_put_contents("data.txt",file_get_contents('php://input'),FILE_APPEND);
//file_put_contents("data.txt","\n\n\n",FILE_APPEND);
//   $json = '{"event":{"id":2727,"attributes":{"alarm":"sos"},"deviceId":72,"type":"alarm","eventTime":"2023-02-06T09:21:55.000+00:00","positionId":120937,"geofenceId":0,"maintenanceId":0},"position":{"id":120937,"attributes":{"batteryLevel":81.0,"alarm":"sos","distance":0.0,"totalDistance":0.0,"motion":false},"deviceId":72,"protocol":"osmand","serverTime":"2023-02-06T09:21:56.171+00:00","deviceTime":"2023-02-06T09:21:55.000+00:00","fixTime":"2023-02-06T09:21:55.000+00:00","outdated":false,"valid":true,"latitude":12.892959,"longitude":80.080545,"altitude":36.3707160949707,"speed":0.0,"course":0.0,"address":null,"accuracy":21.94404028941644,"network":null},"device":{"id":72,"attributes":{},"groupId":1,"name":"123456","uniqueId":"123456","status":"online","lastUpdate":"2023-02-06T09:21:56.172+00:00","positionId":120882,"geofenceIds":null,"phone":null,"model":null,"contact":null,"category":null,"disabled":false,"expirationTime":null}}';
	$json = file_get_contents('php://input');
	$data = json_decode($json, true);
	//$data = json_decode(file_get_contents("php://input"), true);

	$event = $data['event'];
	$position = $data['position'];
	$device = $data['device'];
file_put_contents("position.json", json_encode($position, JSON_PRETTY_PRINT));
file_put_contents("device.json", json_encode($device, JSON_PRETTY_PRINT));

$speedFact = 1.852;
$speed = $position['speed'] * $speedFact;

$posId =$position['id'];
$deviceId =$device['id'];
$protocol=$position['protocol'];
$serverTime =date_format(new DateTime($position['serverTime']),"Y-m-d H:i:s");
$deviceTime=date_format(new DateTime($position['deviceTime']),"Y-m-d H:i:s");
$fixTime =date_format(new DateTime($position['fixTime']), "Y-m-d H:i:s");
$outdated =$position['outdated'];
$valid=$position['valid'];
$latitude =(string)$position['latitude'];
$longitude =(string)$position['longitude'];
$altitude=(string)$position['altitude'];
$speed=(string)number_format((float)$speed, 1, '.', '');
$course=(string)$position['course'];
$address=$position['address'];
$accuracy=$position['accuracy'];
$network=$position['network'];
$posAttributes=$position['attributes'];

$deviceAttributes = $device["attributes"];
$eventAttributes = $event["attributes"];
$groupId = $device["groupId"];
$name = $device["name"];
$uniqueId = $device["uniqueId"];
$status = $device["status"];

$eventVal = "";

	if($event['type'] == 'alarm'){
		foreach ($eventAttributes as $key => $value) {
			if($key == 'alarm'){
				$eventVal = $value;
			}
		}
	}else{
		$eventVal = $event['type'];
	}

$paramValues = array();

foreach ($posAttributes as $key => $value) {
	if(is_bool($value)){
		if($value){
			$value = 1;
		}else{
			$value = 0;
		}
	}

	if($key == "ignition"){
		$paramValues["acc"] = (string)$value;
		$paramValues[$key] = (string)$value;
	}else{
		$paramValues[$key] = (string)$value;
	}
}

$loc = array();

if($valid) {
	$loc['op'] = 'loc';
	$loc['imei'] = $uniqueId;
	$loc['dt_tracker'] = $fixTime;
	$loc['dt_server'] = $serverTime;
	$loc['lat'] = $latitude;
	$loc['lng'] = $longitude;
	$loc['altitude'] = $altitude;
	$loc['speed'] = $speed;
	$loc['angle'] = $course;
	$loc['protocol'] = $protocol;
	$loc['net_protocol'] = 'tcp';
	$loc['params'] = paramsToArray(json_encode($paramValues));
	$loc['loc_valid'] = 1;
	$loc['event'] = $eventVal;
	$loc['ip'] = '';
	$loc['port'] = '';
	$loc['deviceId'] = $deviceId;
	$loc['status'] = $status;
    $results = print_r($loc, true);
   // file_put_contents("data.txt",$results,FILE_APPEND);
	//insert_db_loc($loc);
  //  file_put_contents("data.txt",$results,FILE_APPEND);
}else{
	$loc['op'] = 'noloc';
	$loc['imei'] = $uniqueId;
	$loc['dt_tracker'] = $fixTime;
	$loc['dt_server'] = $serverTime;
	$loc['protocol'] = $protocol;
	$loc['net_protocol'] = 'tcp';
	$loc['params'] = paramsToArray(json_encode($paramValues));
	$loc['event'] = $eventVal;
	$loc['ip'] = '';
	$loc['port'] = '';
	$loc['deviceId'] = $deviceId;
	$loc['status'] = $status;
	$loc['loc_valid'] = 0;
	//insert_db_noloc($loc);
}

mysqli_close($ms);
die;
?>
