<?php
// Cron job version - runs without web requests
ini_set('memory_limit', '256M');
date_default_timezone_set('UTC');
file_put_contents('/var/www/html/gpsr/backup_cron.log', "Cron running at: " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
ini_set('display_errors', 1);

// Database and core includes
include('init.php');
include('func/fn_common.php');
include('func/fn_route.view.php');
include('./config.custom.php');

try {
    // Function to get active objects
    function getActiveObjects($ms)
    {
        $q = "SELECT gs_objects.imei, gs_objects.name, gs_user_objects.user_id 
              FROM gs_objects
              INNER JOIN gs_user_objects ON gs_objects.imei = gs_user_objects.imei";

        $result = mysqli_query($ms, $q);
        if (!$result) {
            logMessage("DB Error: " . mysqli_error($ms), true);
            return false;
        }

        $objects = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $objects[] = $row;
        }
        return $objects;
    }

    // Function to send backup email
   function sendBackupEmail($email, $subject, $body, $attachment_path)
{
    global $gsValues;

    require_once 'tools/phpmailer/src/PHPMailer.php';
    require_once 'tools/phpmailer/src/SMTP.php';
    require_once 'tools/phpmailer/src/Exception.php';

    if (!file_exists($attachment_path)) {
        logMessage("Attachment not found: $attachment_path", true);
        return false;
    }

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $gsValues['EMAIL_SMTP_HOST'];
        $mail->Port = $gsValues['EMAIL_SMTP_PORT'];
        $mail->SMTPAuth = ($gsValues['EMAIL_SMTP_AUTH'] == 'true');
        $mail->Username = $gsValues['EMAIL_SMTP_USERNAME'];
        $mail->Password = $gsValues['EMAIL_SMTP_PASSWORD'];
        $mail->SMTPSecure = $gsValues['EMAIL_SMTP_SECURE'];
        $mail->Timeout = 30;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom($gsValues['EMAIL_SMTP_USERNAME'], 'Backup System');
        $mail->Subject = $subject;
        $mail->Body = $body;

        // Add attachment from file path
        $mail->addAttachment($attachment_path);

        // Validate and add recipient
        $email = trim($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            logMessage("Invalid email address: $email", true);
            return false;
        }

        $mail->addAddress($email);

        if ($mail->send()) {
            logMessage("Backup email sent to: $email");
            return true;
        }

    } catch (Exception $e) {
        $file_size = filesize($attachment_path);
        $file_name = basename($attachment_path);
        logMessage("Backup email send failed to $email. Error: " . $e->getMessage() .
                   " | Attachment: $file_name ($file_size bytes)", true);
        return false;
    }
}



    // Custom logging for cron jobs
    function logMessage($message, $isError = false)
    {
        $prefix = $isError ? "[ERROR] " : "[INFO] ";
        $logEntry = date('Y-m-d H:i:s') . $prefix . $message . PHP_EOL;

        // Output to console when run manually
        if (php_sapi_name() === 'cli') {
            echo $logEntry;
        }

        // Always write to log file
        file_put_contents(__DIR__ . '/backup_cron.log', $logEntry, FILE_APPEND);
    }

    // Generate history reports
    function reportsGenerateHistory($imei, $dtf, $dtt, $user_id)
    {
        return getRoute($user_id, $imei, convUserUTCTimezone($dtf), convUserUTCTimezone($dtt), 1, true);
    }

    // Main backup process
    function runBackup($dayOffset = 1)
    {
        global $ms, $gsValues;

        $backup_path = __DIR__ . "/gsr_backup/";
        $temp_dir = __DIR__ . "/temp_history_folder/";

        // =====================================================
        // FIXED PERMISSIONS HANDLING
        // =====================================================

        // Create directories with proper permissions
        if (!is_dir($backup_path)) {
            if (!mkdir($backup_path, 0755, true)) {
                logMessage("Failed to create backup directory: $backup_path", true);
                return;
            }
        } else {
            // Ensure directory is writable
            if (!is_writable($backup_path)) {
                if (!chmod($backup_path, 0755)) {
                    logMessage("Backup directory not writable: $backup_path", true);
                    return;
                }
            }
        }

        if (!is_dir($temp_dir)) {
            if (!mkdir($temp_dir, 0755, true)) {
                logMessage("Failed to create temp directory: $temp_dir", true);
                return;
            }
        } else {
            // Ensure directory is writable
            if (!is_writable($temp_dir)) {
                if (!chmod($temp_dir, 0755)) {
                    logMessage("Temp directory not writable: $temp_dir", true);
                    return;
                }
            }
        }

        // Calculate backup date
        $timestamp = strtotime("-$dayOffset days");
        $date_str = date('Y-m-d', $timestamp);
        $zip_filename = $backup_path . 'backup_' . $date_str . '.zip';

        // Skip if backup exists
        if (file_exists($zip_filename)) {
            logMessage("Backup already exists for $date_str");
            return;
        }

        // Get active objects
        $objects = getActiveObjects($ms);
        if (!$objects || count($objects) === 0) {
            logMessage("No active objects found");
            return;
        }

        logMessage("Starting backup for $date_str with " . count($objects) . " objects");

        // Process each object
        foreach ($objects as $object) {
            $imei = $object['imei'];
            $user_id = $object['user_id'];
            $name = $object['name'];

            logMessage("Processing: $name ($imei)");

            try {
                // Generate history data
                $dtf = date('Y-m-d 00:00:00', $timestamp);
                $dtt = date('Y-m-d 23:59:59', $timestamp);
                $route = reportsGenerateHistory($imei, $dtf, $dtt, $user_id);

                if (!$route) {
                    logMessage("No route data for $imei on $date_str");
                    continue;
                }

                // Prepare and save backup
                $backupData = [
                    'gsr' => '0.2v',
                    'imei' => $imei,
                    'name' => $name,
                    'route' => json_encode($route, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK)
                ];

                $file_path = $temp_dir . $imei . '_' . $date_str . '.gsr';
                file_put_contents($file_path, json_encode($backupData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK));
            } catch (Exception $e) {
                logMessage("Error processing $imei: " . $e->getMessage(), true);
            }
        }

        // =====================================================
        // FIXED ZIP CREATION WITH PROPER PERMISSIONS
        // =====================================================

        // 1. Get all files to zip
        $files_to_zip = glob($temp_dir . '/*.gsr');
        if (count($files_to_zip) === 0) {
            logMessage("No files found to zip in $temp_dir", true);
            return;
        }

        // 2. Create temporary ZIP path in temp directory
        $zip_temp_path = $temp_dir . '/temp_backup_' . uniqid() . '.zip';

        // 3. Escape paths for shell
        $escaped_temp_dir = escapeshellarg($temp_dir);
        $escaped_zip_temp = escapeshellarg($zip_temp_path);

        // 4. Create ZIP using system command
        $command = "cd $escaped_temp_dir && zip -r $escaped_zip_temp *";
        exec($command, $output, $return_var);

        // 5. Check if ZIP creation succeeded
        if ($return_var !== 0 || !file_exists($zip_temp_path)) {
            logMessage("Failed to create ZIP using system command. Return code: $return_var", true);
            logMessage("Command output: " . implode("\n", $output), true);
            @unlink($zip_temp_path);
            return;
        }

        // 6. Move ZIP to final location
        if (!rename($zip_temp_path, $zip_filename)) {
            logMessage("Failed to move temporary ZIP to final location", true);
            @unlink($zip_temp_path);
            return;
        }

        logMessage("Successfully created ZIP: " . basename($zip_filename));
        logMessage("ZIP file size: " . round(filesize($zip_filename) / (1024 * 1024), 2) . "MB");

        // 7. Cleanup temp files
        foreach ($files_to_zip as $file) {
            if (file_exists($file)) {
                unlink($file);
            }
        }

        if (is_dir($temp_dir)) {
            rmdir($temp_dir);
        }

        // 8. Send email if configured
        if (!empty($gsValues['SERVER_GSR_BACKUP_EMAIL'])) {
            $email = $gsValues['SERVER_GSR_BACKUP_EMAIL'];
            $subject = "History Backup - $date_str";
            $body = "Attached is the history backup for $date_str";

            if (sendBackupEmail($email, $subject, $body, $zip_filename)) {
                logMessage("Email sent to $email");
            }
        }
    }

    // print_r($gsValues['SERVER_GSR_BACKUP'] . "\n" . $gsValues['SERVER_GSR_BACKUP_EMAIL']);die();
    // Run the backup (default to yesterday's data)
    $dayOffset = isset($argv[1]) ? intval($argv[1]) : 1;
    if ($gsValues['SERVER_GSR_BACKUP'] === 'true') {
        runBackup($dayOffset);
        logMessage("CRONJOB EXECUTED " . date('Y-m-d H:i:s',strtotime('now')) );
    }
} catch (\Throwable $th) {
    // Proper error handling for exceptions
    $errorMsg = "CRITICAL ERROR: " . $th->getMessage();
    logMessage($errorMsg, true);
    die($errorMsg);
}
