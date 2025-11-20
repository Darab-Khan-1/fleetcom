<?php
include '../../init.php';
include '../../func/fn_common.php';
include '../../func/fn_route.php';

function aconvUserUTCTimezone($dt, $user_timezone, $dst, $dst_start, $dst_end)
{
    if (strtotime($dt) > 0)
    {
        // Adjust timezone offset
        if (substr($user_timezone, 0, 1) == "+")
        {
            $timezone_diff = str_replace("+", "-", $user_timezone);
        }
        else
        {
            $timezone_diff = str_replace("-", "+", $user_timezone);
        }

        // Convert date and time according to the timezone offset
        $dt = gmdate("Y-m-d H:i:s", strtotime($dt.$timezone_diff));

        // DST adjustment
        if ($dst === 'true')
        {
            $dt_ = gmdate('m-d H:i:s', strtotime($dt));
            $dst_start = $dst_start . ':00';
            $dst_end =  $dst_end . ':00';

            // Check if the date falls within DST range
            if (isDateInRange(convDateToNum($dt_), convDateToNum($dst_start), convDateToNum($dst_end)))
            {
                // Adjust for DST by subtracting 1 hour
                $dt = gmdate("Y-m-d H:i:s", strtotime($dt . '- 1 hour'));
            }
        }
    }

    return $dt;
}

if(isset($_REQUEST['imei'])){
    file_put_contents("error.log", $_REQUEST['imei'] . "\n", FILE_APPEND);
    // Fetch user_id based on imei
    $user_id_sql = "SELECT user_id FROM gs_user_objects WHERE imei = '{$_REQUEST['imei']}'";
    $user_result = mysqli_query($ms, $user_id_sql);

    if ($user_result && mysqli_num_rows($user_result) > 0) {
        $user_row = mysqli_fetch_assoc($user_result);
        $user_id = $user_row['user_id'];

        // Fetch user details based on user_id
        $sql = "SELECT * FROM gs_users WHERE id = '$user_id'";
        $r = mysqli_query($ms, $sql);
        if ($r && mysqli_num_rows($r) > 0) {
            $data = mysqli_fetch_assoc($r);
            setUserSession($data['id']);
            setUserSessionSettings($data['id']);
            setUserSessionCPanel($data['id']);

            // Print the current time for the user
            echo "UserTimezone: " . $data['timezone'] . "<br>";
            echo "Daylight Saving: " . $data['dst'] . "<br>";
            echo "Daylight Time Starts: " . $data['dst_start'] . "<br>";
            echo "Daylight Time Ends: " . $data['dst_end'] . "<br>";
            echo "Server Time: " . date("Y-m-d H:i:s") . "<br>";
            echo "Current time of USER: " . convUserTimezone(date("Y-m-d H:i:s")) . "<br>";
            $r = 0;
            if(isset($_REQUEST['r'])){
                $r = $_REQUEST['r'];
            }
            $form_date = convUserTimezone(date("Y-m-d", time() - $r*24*3600));
            echo "From Date " . date("Y-m-d", strtotime($form_date)). "<br>";
            echo "To Date " . date("Y-m-d", strtotime($form_date) + 24*3600). "<br>";

            echo "<pre>";
            echo "Today's Mileage Data: ";
            $user_form_date = date("Y-m-d", strtotime($form_date));
            // Convert the server time and next day time to user's UTC timezone
            echo "From Date (UTC)" .  $start_time = convUserUTCTimezone(date("Y-m-d", strtotime($form_date))). "<br>";
            echo "To Date (UTC)" .  $end_time = convUserUTCTimezone(date("Y-m-d", strtotime($form_date) + 24*3600)). "<br>";

            // Fetch route with converted times
            $route = getRoute($user_id, $_REQUEST['imei'], $start_time, $end_time, 0, true);
            if($route['route_length'] == ''){
                $route['route_length'] = 0;
            }
            $database = "SELECT * FROM gs_object_daily_mileage WHERE `date`='$user_form_date' and imei = '{$_REQUEST['imei']}' and user_id='{$data['id']}'";
            $r = mysqli_query($ms, $database);
            if(mysqli_num_rows($r) > 0) {
                echo $sql = "UPDATE gs_object_daily_mileage SET mileage = '{$route['route_length']}' WHERE  `date`='$user_form_date' and imei = '{$_REQUEST['imei']}' and user_id='{$data['id']}'";
                mysqli_query($ms, $sql);
            }else{
                echo $sql = "INSERT INTO gs_object_daily_mileage(`date`, imei, user_id, mileage) 
                VALUES('$user_form_date','{$_REQUEST['imei']}','{$data['id']}', '{$route['route_length']}')";
                        mysqli_query($ms, $sql);

            }
        } else {
            echo "No user found with user_id: $user_id";
        }
    } else {
        echo "No user found for the provided IMEI.";
    }
}
?>
