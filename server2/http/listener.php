<?
ob_start();
echo "OK";
//header("Content-length: " . (string)ob_get_length());
ob_end_flush();

chdir('../');
include ('s_insert.php');
//$json = '';


$data = json_decode(file_get_contents("php://input"), true);

$position = $data['position'];
$device = $data['device'];

$speedFact = 1.852;
$speed = $position['speed'] * $speedFact;

$posId =$position['id'];
$deviceId =$position['deviceId'];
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
$groupId = $device["groupId"];
$name = $device["name"];
$uniqueId = $device["uniqueId"];
$status = $device["status"];

$paramValues = array();

$eventVal= '';

foreach ($posAttributes as $key => $value) {
    if(is_bool($value)){
        if($value){
            $value = 1;
        }else{
            $value = 0;
        }
    }

    if($key == "ignition"){
           //$eventVal = $value;
           $paramValues["acc"] = (string)$value;
           $paramValues[$key] = (string)$value;
    }else{
        $paramValues[$key] = (string)$value;
    }

    if($key == "alarm"){
        if($value == "powerCut"){
            $eventVal = "pwrcut";
        }else{
            $eventVal = $value;
        }
    }

    if($key == "event"){
        $eventVal = $value;
    }

    if (!array_key_exists("alarm",$paramValues)){
        $paramValues["alarm"]="no";
    }

    if (!array_key_exists("event",$paramValues)){
        $paramValues["event"]="no";
    }

//    if($key == "overspeed"){
//        $eventVal = $value;
//    }
//    if($key == "geofence"){
//        $eventVal = $value;
//    }
//    if($key == "geofenceEnter"){
//        $eventVal = $value;
//    }
//    if($key == "geofenceExit"){
//        $eventVal = $value;
//    }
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
//    $results = print_r($loc, true);
//    file_put_contents("data.txt",$results,FILE_APPEND);
    insert_db_loc($loc);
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
    insert_db_noloc($loc);
}

mysqli_close($ms);
die;
?>
