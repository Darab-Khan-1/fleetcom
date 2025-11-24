<?
	session_start();
ini_set('memory_limit', '256M'); // or higher as needed

	include ('../init.php');
	include ('fn_common.php');
include ('fn_route.view.php');
	checkUserSession();
if($_REQUEST['cmd'] == 'save_widget_sortings'){
    $data = $_REQUEST['widgetSortings'];
    $data = json_decode($data, true);
    $user_id = $_SESSION['user_id'];
    $data = json_encode($data, true);
    $user_widget_data = "UPDATE gs_users SET `widget_data` = '$data' WHERE `id` = '$user_id'";
    mysqli_query($ms, $user_widget_data);
    echo "Saved";
    exit();
}
if (@$_POST['cmd'] === 'load_mileage_data') {
    $result = [];
    $userTimeZoneDate = convUserIDTimezone($_SESSION['user_id'], gmdate("Y-m-d H:i:s"));
    $curr_dt = gmdate("Y-m-d", strtotime($userTimeZoneDate));
    $mileages = [];
    for ($i = 0; $i < 5; $i++) {
        $result['date']['mileage_dt_' . ($i + 1)] = gmdate("m-d", strtotime("$curr_dt - $i day"));
        $mileages['mileage_'. ($i + 1)] = gmdate("Y-m-d", strtotime("$curr_dt - $i day"));
    }

    $q2 = "SELECT imei, active FROM `gs_objects`";
    $r2 = mysqli_query($ms, $q2);

    if (!$r2) {
        // Handle error: log and return an error response
        error_log(mysqli_error($ms));
        echo json_encode(['error' => 'Database query failed.']);
        die;
    }

    while ($row2 = mysqli_fetch_array($r2)) {
        if ($row2['active'] === 'true') {
            $imei = $row2['imei'];
            $sql = "SELECT * FROM gs_object_daily_mileage WHERE imei = '$imei' and `date` = '{$mileages['mileage_1']}'";
            $rw = mysqli_query($ms,$sql);
            $rg = mysqli_fetch_assoc($rw);
            $result[$imei]['mileage_1'] = number_format(convDistanceUnits($rg['mileage'], 'km', $_SESSION["unit_distance"]), 2);

            
            $sql = "SELECT * FROM gs_object_daily_mileage WHERE imei = '$imei' and `date` = '{$mileages['mileage_2']}'";
            $rw = mysqli_query($ms,$sql);
            $rg = mysqli_fetch_assoc($rw);
            $result[$imei]['mileage_2'] = number_format(convDistanceUnits($rg['mileage'], 'km', $_SESSION["unit_distance"]),2);

            
            $sql = "SELECT * FROM gs_object_daily_mileage WHERE imei = '$imei' and `date` = '{$mileages['mileage_3']}'";
            $rw = mysqli_query($ms,$sql);
            $rg = mysqli_fetch_assoc($rw);
            $result[$imei]['mileage_3'] = number_format(convDistanceUnits($rg['mileage'], 'km', $_SESSION["unit_distance"]),2);

            
            $sql = "SELECT * FROM gs_object_daily_mileage WHERE imei = '$imei' and `date` = '{$mileages['mileage_4']}'";
            $rw = mysqli_query($ms,$sql);
            $rg = mysqli_fetch_assoc($rw);
            $result[$imei]['mileage_4'] = number_format(convDistanceUnits($rg['mileage'], 'km', $_SESSION["unit_distance"]),2);

            
            $sql = "SELECT * FROM gs_object_daily_mileage WHERE imei = '$imei' and `date` = '{$mileages['mileage_5']}'";
            $rw = mysqli_query($ms,$sql);
            $rg = mysqli_fetch_assoc($rw);
            $result[$imei]['mileage_5'] = number_format(convDistanceUnits($rg['mileage'], 'km', $_SESSION["unit_distance"]),2);
        }
    }
    header('Content-type: application/json');
    echo json_encode($result);
    die;
}




if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['command']) && $_POST['command'] == 'delete_image') {
    $user_id = $_SESSION['user_id']; // Assuming the user is logged in and session is started
    $imei = $_POST['imei'];

            // Check if data already exists for the same IMEI
            $checkQuery = "SELECT data FROM widget_user_saves WHERE imei = '$imei' and data_type = 'photo'";
            $respons = mysqli_query($ms, $checkQuery);
            $row = mysqli_fetch_assoc($respons);
            if(isset($row['data']) && file_exists($row['data'])){
                unlink($row['data']);
            }
$db_clear = mysqli_query($ms, "DELETE FROM widget_user_saves WHERE imei = '$imei' and data_type = 'photo'");

}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['command']) && $_POST['command'] == 'save_image') {
    $user_id = $_SESSION['user_id']; // Assuming the user is logged in and session is started
    $imei = $_POST['imei'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image'];

        // Validate and process the uploaded image
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($image['type'], $allowedTypes)) {
            die('Invalid image type.');
        }

        // Generate a unique file name and save the image
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = $imei . '-' . basename($image['name']);
        $filePath = $uploadDir . $fileName;

        if(file_exists($filePath)){
            unlink($filePath);
        }

        if (move_uploaded_file($image['tmp_name'], $filePath)) {
            // Save image details to the database (e.g., file path, user ID, IMEI)
            // Assuming you have a database connection `$ms`

            $insertQuery = "INSERT INTO widget_user_saves (user_id, data_type, data, created_at, updated_at, imei) VALUES ($user_id, 'photo', '$filePath', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '$imei')";
            $r = mysqli_query($ms, $insertQuery);

            if ($r) {
                $response = array("status" => "success", "message" => "Data inserted successfully ". $r);
                $last_id = mysqli_fetch_assoc(mysqli_query($ms, "SELECT id FROM widget_user_saves WHERE imei = '$imei' ORDER BY id DESC LIMIT 1"))['id'];
                $db_clear = mysqli_query($ms, "DELETE FROM widget_user_saves WHERE  imei = '$imei' and id != '$last_id'");

            } else {
                $response = array("status" => "error", "message" => "Error inserting data: " . mysqli_error($ms));
            }
        } else {
            echo 'Failed to move uploaded file.';
        }
    } else {
        echo 'No image uploaded or upload error.';
    }
exit();
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['command']) && $_POST['command'] == 'gs_us_get'){
            // Check if data already exists for the same IMEI
            $checkQuery = "SELECT * FROM widget_user_saves";
            $respons = mysqli_query($ms, $checkQuery);
            $response = [];
            while($row = mysqli_fetch_assoc($respons)){
            if($row['data_type'] == 'note'){
                $row['data'] = str_replace("\\n","\n",$row['data']);
                $row['data'] = str_replace("\'","'",$row['data']);
            }
            $response[] = $row;
            }
}
// Check if the request is POST and has the required command
else if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['command']) && $_POST['command'] == 'gs_us_save') {
    // Get the JSON data from the POST data

    // Validate JSON data
    if (isset($_POST['notes']) && isset($_POST['imei'])) {
        $notes = $_POST['notes'];
        $imei = $_POST['imei'];

        // Escape the input data to prevent SQL injection
        $notes = mysqli_real_escape_string($ms, $notes);
        $imei = mysqli_real_escape_string($ms, $imei);
        $user_id = $_SESSION['user_id'];
        // Check if data already exists for the same IMEI
        $checkQuery = "SELECT id FROM widget_user_saves WHERE imei = '$imei' and data_type = 'note' LIMIT 1";
        $checkResult = mysqli_query($ms, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            // Data exists, update the existing record
            $row = mysqli_fetch_assoc($checkResult);
            $id = $row['id'];
            $updateQuery = "UPDATE widget_user_saves SET data = '$notes', updated_at = CURRENT_TIMESTAMP WHERE id = $id";
            $r = mysqli_query($ms, $updateQuery);

            if ($r) {
                $response = array("status" => "success", "message" => "Data updated successfully");
            } else {
                $response = array("status" => "error", "message" => "Error updating data: " . mysqli_error($ms));
            }
        } else {
            // Data does not exist, insert a new record
            $insertQuery = "INSERT INTO widget_user_saves (user_id, data_type, data, created_at, updated_at, imei) VALUES ($user_id, 'note', '$notes', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '$imei')";
            $r = mysqli_query($ms, $insertQuery);

            if ($r) {
                $response = array("status" => "success", "message" => "Data inserted successfully");
            } else {
                $response = array("status" => "error", "message" => "Error inserting data: " . mysqli_error($ms));
            }
        }
    } else {
        $response = array("status" => "error", "message" => "Invalid input");
    }
} else {
    $response = array("status" => "error", "message" => "Invalid request");
}

// Return the JSON response
header('Content-Type: application/json');
echo json_encode($response, true);
?>
