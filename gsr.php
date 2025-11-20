<?php
// Enable error reporting
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED); // Report all errors except notices and warnings
ini_set('display_errors', 1);
ini_set('memory_limit', '256M'); // Increase to 256MB or more if needed
session_start();
include('init.php');
include('func/fn_common.php');
include('func/fn_route.php');

function getAllObjectData($ms, $date) {
    // Query to get all object data
    $q = "SELECT gs_objects.*, gs_user_objects.*, gs_user_object_groups.*
          FROM gs_objects
          INNER JOIN gs_user_objects ON gs_objects.imei = gs_user_objects.imei
          LEFT JOIN gs_user_object_groups ON gs_user_objects.group_id = gs_user_object_groups.group_id";

    $result = mysqli_query($ms, $q);
    if (!$result) {
        return false; // Query failed
    }

    $objects = [];
    while ($row = mysqli_fetch_assoc($result)) {

        if($row['user_id'] == null || $row['active'] == false) continue;
        $object = $row;
        $min_stop_duration = 0;
        $imei = $object['imei'];
        $min_stop_duration = 0;
        $route = getRoute($object['user_id'], $imei, convUserUTCTimezone(date('Y-m-d 00:00:00', $date)), convUserUTCTimezone(date('Y-m-d 23:59:59', $date)), $min_stop_duration, true);

        $results = array();
        $results['gsr'] = '0.2v';
        $results['imei'] = $imei;
        $results['name'] = $object['name'];
        $results['route'] = base64_encode(gzcompress(json_encode($route,JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK)));
        $objects[] = $results;
        $temp_dir = __DIR__ . "/tempw_folder/";
        if (!is_dir($temp_dir)) {
            mkdir($temp_dir, 0755, true);
        }
        saveObjectAsJsonFile($results, $temp_dir);

    }
    return $objects;
}
function saveObjectAsJsonFile($object, $backup_path) {
        $imei = $object['imei'];
        $json_data = json_encode($object, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);
        $file_path = $backup_path . $imei . '.gsr';
        file_put_contents($file_path, $json_data);
}
function createBackupZip($backup_path, $temp_dir, $date) {
    $yesterday_date = date('Y-m-d', $date);
    $zip_filename = $backup_path . $yesterday_date . '.zip';
    if (file_exists($zip_filename)) {
        return "Done";
    } else {
        $zip = new ZipArchive();
        echo "creating zip file\n <br>";
        if ($zip->open($zip_filename, ZipArchive::CREATE) === TRUE) {
            $folder_name_in_zip = $yesterday_date;
            $zip->addEmptyDir($folder_name_in_zip);

            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($temp_dir),
                RecursiveIteratorIterator::SELF_FIRST
            );

            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    echo "adding folder to zip file $folder_name_in_zip\n <br>";
                    $zip->addFile($file->getRealPath(), $folder_name_in_zip . '/' . $iterator->getSubPathName());
                }
            }

            $zip->close();

            // Clean up
            $files = array_diff(scandir($temp_dir), array('.', '..'));
            foreach ($files as $file) {
                $file_path = $temp_dir . $file;
                if (is_file($file_path)) {
                    unlink($file_path);
                } elseif (is_dir($file_path)) {
                    rmdir($file_path);
                }
            }
            rmdir($temp_dir);

            return "Created ZIP file: " . $zip_filename;
        } else {
            return "Failed to create ZIP file.";
        }
    }
}
if ($_REQUEST['refresh'] == 'refresh') {
        $backup_path = __DIR__ . "/gsr_backup/";

        $files = glob($backup_path . "*.zip");

        $file_data = [];

        foreach ($files as $file) {
            $file_data[] = [
                'name' => basename($file),
                'size' => number_format(filesize($file) / (1024 * 1024), 2) . " MB",
                'created_at' => date("Y-m-d H:i:s", filemtime($file)),
                'path' => $file
            ];
        }
        echo json_encode($file_data);
        exit();
}
if ($_REQUEST['delete'] == 'delete') {
    if (isset($_REQUEST['fileName'])) {
        $backup_path = __DIR__ . "/gsr_backup/";

        if ($_REQUEST['fileName'] == '0') {
            // Delete all files in the backup directory
            $files = glob($backup_path . "*.zip");
            foreach ($files as $file) {
                unlink($file); // Delete the file
            }
        } else {
            // Delete the specific file that matches with $_REQUEST['fileName']
            $file_to_delete = $backup_path . basename($_REQUEST['fileName']);
            if (file_exists($file_to_delete)) {
                unlink($file_to_delete); // Delete the file
            }
        }

        // After deletion, return the updated list of files
        $files = glob($backup_path . "*.zip");

        $file_data = [];

        foreach ($files as $file) {
            $file_data[] = [
                'name' => basename($file),
                'size' => number_format(filesize($file) / (1024 * 1024), 2) . " MB",
                'created_at' => date("Y-m-d H:i:s", filemtime($file)),
                'path' => $file
            ];
        }
        echo json_encode($file_data);
        exit();
    }
}

if ($_REQUEST['backup'] == 'backup') {
    if ($gsValues['SERVER_GSR_BACKUP'] == true) {
        $backup_path = __DIR__ . "/gsr_backup/";
        $temp_dir = __DIR__ . "/tempw_folder/";
        if (!is_dir($temp_dir)) {
            mkdir($temp_dir, 0755, true);
        }
    $day = '-1 day';
    if(isset($_REQUEST['day'])){    $day = '-'.$_REQUEST['day'].' day';
}
        $yesterday_date = date('Y-m-d', strtotime($day));
        $zip_filename = $backup_path . $yesterday_date . '.zip';

        if (file_exists($zip_filename)) {
            echo "File exists\n";
        }else{
            $objects = getAllObjectData($ms,strtotime($day));

            if ($objects !== false) {
                echo createBackupZip($backup_path, $temp_dir,strtotime($day));
            } else {
                echo "Failed to retrieve object data.\n";
            }
        }
    }
}
exit();
?>
