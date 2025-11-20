<?php
// Run the scheduled reports
ini_set('memory_limit', '512M');
date_default_timezone_set('UTC');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
ini_set('display_errors', 1);

session_start();
ini_set('log_errors', 1);
ini_set('error_log', '/var/www/html/gpsr/report_cron.log');
try {
    file_put_contents('/var/www/html/gpsr/report_cron.log', "Cron running at: " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);
    // Scheduled Reports Cron Job - Self-Contained Version


    file_put_contents('/var/www/html/gpsr/report_cron.log', "Step 2: Before init.php\n", FILE_APPEND);

    require_once('/var/www/html/gpsr/init.php');

    file_put_contents('/var/www/html/gpsr/report_cron.log', "Step 3: After init.php\n", FILE_APPEND);

    require_once('/var/www/html/gpsr/func/fn_reports.gen.php');

    file_put_contents('/var/www/html/gpsr/report_cron.log', "Step 4: After fn_reports.gen.php\n", FILE_APPEND);

    include('/var/www/html/gpsr/config.custom.php');

    file_put_contents('/var/www/html/gpsr/report_cron.log', "Step 5: After config.custom.php\n", FILE_APPEND);


    function logMessage($message, $isError = false)
    {
        $prefix = $isError ? "[ERROR] " : "[INFO] ";
        $logEntry = date('Y-m-d H:i:s') . $prefix . $message . PHP_EOL;

        if (php_sapi_name() === 'cli') {
            echo $logEntry;
        }

        file_put_contents(__DIR__ . '/report_cron.log', $logEntry, FILE_APPEND);
    }

    // Function to send report email
    // function sendReportEmail($emails, $subject, $body, $attachment_content, $filename)
    // {
    //     global $gsValues;

    //     require_once 'tools/phpmailer/src/PHPMailer.php';
    //     require_once 'tools/phpmailer/src/SMTP.php';
    //     require_once 'tools/phpmailer/src/Exception.php';

    //     $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    //     try {
    //         $mail->isSMTP();
    //         $mail->Host = $gsValues['EMAIL_SMTP_HOST'];
    //         $mail->Port = $gsValues['EMAIL_SMTP_PORT'];
    //         $mail->SMTPAuth = ($gsValues['EMAIL_SMTP_AUTH'] == 'true');
    //         $mail->Username = $gsValues['EMAIL_SMTP_USERNAME'];
    //         $mail->Password = $gsValues['EMAIL_SMTP_PASSWORD'];
    //         $mail->SMTPSecure = $gsValues['EMAIL_SMTP_SECURE'];
    //         $mail->Timeout = 30;
    //         $mail->CharSet = 'UTF-8';

    //         $mail->setFrom($gsValues['EMAIL_SMTP_USERNAME'], 'Report System');
    //         $mail->Subject = $subject;
    //         $mail->Body = $body;

    //         // Add string attachment
    //         $mail->addStringAttachment($attachment_content, $filename);

    //         // Add recipients
    //         $recipients = explode(',', $emails);
    //         $validRecipients = 0;

    //         foreach ($recipients as $email) {
    //             $email = trim($email);
    //             if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    //                 $mail->addAddress($email);
    //                 $validRecipients++;
    //             }
    //         }

    //         if ($validRecipients === 0) {
    //             logMessage("No valid email addresses found: $emails", true);
    //             return false;
    //         }
    //         // var_dump($recipients);
    //         // var_dump($mail->send());die();
    //         if ($mail->send()) {
    //             logMessage("Report sent to: $emails");
    //             return true;
    //         }
    //     } catch (Exception $e) {
    //         logMessage("Email send failed: " . $e->getMessage(), true);
    //         return false;
    //     }
    // }

    function sendReportEmail($emails, $subject, $body, $attachment_content, $filename = null)
    {
        global $gsValues;

        require_once 'tools/phpmailer/src/PHPMailer.php';
        require_once 'tools/phpmailer/src/SMTP.php';
        require_once 'tools/phpmailer/src/Exception.php';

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

            $mail->SMTPAutoTLS = false;

            // $mail->SMTPDebug = 2; // 0 = off, 1 = client messages, 2 = client/server, 3 = verbose, 4 = all
            // $mail->Debugoutput = function ($str, $level) {
            //     logMessage("SMTP Debug [$level]: $str");
            // };

            $mail->setFrom($gsValues['EMAIL_SMTP_USERNAME'], 'Report System');
            $mail->Subject = $subject;
            $mail->Body = $body;

            // Handle single attachment (backward compatible)
            if (!is_array($attachment_content)) {
                $mail->addStringAttachment($attachment_content, $filename);
            }
            // Handle multiple attachments
            else {
                foreach ($attachment_content as $attachment) {
                    $mail->addStringAttachment($attachment['content'], $attachment['filename']);
                }
            }

            // Add recipients
            $recipients = explode(',', $emails);
            $validRecipients = 0;

            foreach ($recipients as $email) {
                $email = trim($email);
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $mail->addAddress($email);
                    $validRecipients++;
                }
            }

            if ($validRecipients === 0) {
                logMessage("No valid email addresses found: $emails", true);
                return false;
            }

            if ($mail->send()) {
                $attachmentCount = is_array($attachment_content) ? count($attachment_content) : 1;
                logMessage("Report ($attachmentCount files) sent to: $emails");
                return true;
            }
        } catch (Exception $e) {
            logMessage("Email send failed: " . $e->getMessage(), true);
            return false;
        }
    }

    // Function to validate IMEIs for a user (replaces session-based checks)
    function validateImeisForUser($user_id, $imeiList)
    {
        global $ms;
        $validImeis = array();

        foreach ($imeiList as $imei) {
            if (checkObjectActive($imei)) {
                if (checkUserToObjectPrivileges($user_id, $imei)) {
                    $validImeis[] = $imei;
                }
            }
        }

        return $validImeis;
    }

    function generateReport($report, $user_id, $dtf, $dtt)
    {
        global $ms, $gsValues;

        // Convert comma-separated values to arrays
        $imeiList = explode(',', $report['imei']);
        $markerIds = !empty($report['marker_ids']) ? explode(',', $report['marker_ids']) : array();
        $zoneIds = !empty($report['zone_ids']) ? explode(',', $report['zone_ids']) : array();
        $sensorNames = !empty($report['sensor_names']) ? explode(',', $report['sensor_names']) : array();
        $dataItems = !empty($report['data_items']) ? explode(',', $report['data_items']) : array();

        // Validate IMEIs
        $validImeis = validateImeisForUser($user_id, $imeiList);
        if (empty($validImeis)) {
            throw new Exception("No valid IMEIs found for user $user_id");
        }

        // Process 'other' parameter based on report type
        $other = processOtherParameter($report['type'], $report['other']);

        // If single IMEI, return single report (backward compatible)
        if (count($validImeis) == 1) {
            $reportContent = reportsGenerateLoop(
                $report['type'],
                $validImeis,
                $dtf,
                $dtt,
                $report['ignore_empty_reports'],
                $report['speed_limit'],
                $report['stop_duration'],
                $report['show_coordinates'],
                $report['show_addresses'],
                $report['markers_addresses'],
                $report['zones_addresses'],
                $report['marker_ids'],
                $report['zone_ids'],
                $report['sensor_names'],
                $dataItems,
                $other
            );

            require_once 'tools/html2pdf.php';

            if ($report['format'] === 'gsr') {
                if ($report['type'] != "history") {
                    $reportContent = convertHTMLToGSR($reportContent);
                }
            } elseif ($report['format'] === 'pdf') {
                $reportContent = html2pdf($reportContent);
            }
            $reportContent = json_decode($reportContent);
            $reportContent->imei = $imei;
            $reportContent->gsr = '0.2v';
            $reportContent = json_encode($reportContent, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);

            $filename = strtolower($report['name']) . '_' . date('Y-m-d', strtotime($dtf)) . '_' . date('Y-m-d', strtotime($dtt)) . '.' . $report['format'];

            return array(
                'content' => $reportContent,
                'filename' => $filename
            );
        } else {
            $allReports = array();

            foreach ($validImeis as $imei) {
                // var_dump($imei, $report['type'],
                //     array($imei),
                //     $dtf,
                //     $dtt,
                //     $report['ignore_empty_reports'],
                //     $report['speed_limit'],
                //     $report['stop_duration'],
                //     $report['show_coordinates'],
                //     $report['show_addresses'],
                //     $report['markers_addresses'],
                //     $report['zones_addresses'],
                //     $report['marker_ids'],
                //     $report['zone_ids'],
                //     $report['sensor_names'],
                //     $dataItems,
                //     $other);die();

                $reportContent = reportsGenerateLoop(
                    $report['type'],
                    array($imei),
                    $dtf,
                    $dtt,
                    $report['ignore_empty_reports'],
                    $report['speed_limit'],
                    $report['stop_duration'],
                    $report['show_coordinates'],
                    $report['show_addresses'],
                    $report['markers_addresses'],
                    $report['zones_addresses'],
                    $report['marker_ids'],
                    $report['zone_ids'],
                    $report['sensor_names'],
                    $dataItems,
                    $other
                );

                require_once 'tools/html2pdf.php';

                if ($report['format'] === 'gsr') {
                    if ($report['type'] != "history") {
                        $reportContent = convertHTMLToGSR($reportContent);
                    }
                } elseif ($report['format'] === 'pdf') {
                    $reportContent = html2pdf($reportContent);
                }
                $reportContent = json_decode($reportContent);
                $reportContent->imei = $imei;
                $reportContent->gsr = '0.2v';
                $reportContent = json_encode($reportContent, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);
                // print_r( $reportContent );die();

                $filename = strtolower($report['name']) . '_' . $imei . '_' . date('Y-m-d', strtotime($dtf)) . '_' . date('Y-m-d', strtotime($dtt)) . '.' . $report['format'];

                $allReports[] = array(
                    'content' => $reportContent,
                    'filename' => $filename
                );
            }

            return $allReports;
        }
    }
    // Helper function to process 'other' parameter
    function processOtherParameter($type, $other)
    {
        if ($type === 'travel_sheet_dn') {
            $default = array(
                'dn_starts_hour' => '22',
                'dn_starts_minute' => '00',
                'dn_ends_hour' => '06',
                'dn_ends_minute' => '00'
            );

            if (empty($other) || json_decode($other, true) === null) {
                return $default;
            }

            $other = json_decode($other, true);
            return array_merge($default, $other);
        } elseif ($type === 'rag' || $type === 'rag_driver') {
            $default = array('low_score' => 0, 'high_score' => 5);

            if (empty($other) || json_decode($other, true) === null) {
                return $default;
            }

            $other = json_decode($other, true);
            return array_merge($default, $other);
        }

        return $other;
    }

    // Main scheduled reports function
    function processScheduledReports()
    {
        global $ms;

        $now = time();
        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));


        // Get reports that need processing
        $q = "SELECT * FROM gs_user_reports 
          WHERE schedule_period != '' 
          AND schedule_email_address != ''
          AND report_id = 82
          AND (schedule_period LIKE '%d%' OR schedule_period LIKE '%w%')";

        $result = mysqli_query($ms, $q);
        if (!$result) {
            logMessage("DB Error: " . mysqli_error($ms), true);
            return;
        }

        $reports = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $reports[] = $row;
        }
        // print_r($reports);die();

        if (empty($reports)) {
            logMessage("No scheduled reports found");
            return;
        }

        logMessage("Processing " . count($reports) . " scheduled reports");

        foreach ($reports as $report) {
            $reportId = $report['report_id'];
            $userId = $report['user_id'];
            $emails = $report['schedule_email_address'];
            $period = $report['schedule_period'];
            // print_r($reportId);
            try {
                // Process daily reports
                if (strpos($period, 'd') !== false) {
                    $lastDaily = strtotime($report['dt_schedule_d']);
                    $shouldSendDaily = !$lastDaily || date('Y-m-d', $lastDaily) != $today;
                    // print_r(date('Y-m-d', $lastDaily));die();

                    // print_r($reports);die();
                    if ($shouldSendDaily) {
                        logMessage("Processing daily report: {$report['name']} (ID: $reportId)");

                        // Date range for daily report (yesterday)
                        $dtf = $yesterday . ' 00:00:00';
                        $dtt = $yesterday . ' 23:59:59';

                        $reportData = generateReport($report, $userId, $dtf, $dtt);

                        $subject = "Daily Report: {$report['name']} - " . date('M j, Y', strtotime($yesterday));
                        $body = "Attached is your scheduled daily report for {$report['name']}";

                        // Handle single report (backward compatible)
                        if (isset($reportData['content'])) {
                            if (sendReportEmail($emails, $subject, $body, $reportData['content'], $reportData['filename'])) {
                                $update = "UPDATE gs_user_reports 
                                        SET dt_schedule_d = NOW() 
                                        WHERE report_id = $reportId";
                                mysqli_query($ms, $update);
                                logMessage("Daily report sent and database updated");
                            }
                        }
                        // Handle multiple reports
                        elseif (is_array($reportData)) {
                            // Modified sendReportEmail function to handle multiple attachments
                            if (sendReportEmail($emails, $subject, $body, $reportData)) {
                                $update = "UPDATE gs_user_reports 
                                    SET dt_schedule_d = NOW() 
                                    WHERE report_id = $reportId";
                                mysqli_query($ms, $update);
                                logMessage("Daily reports sent and database updated");
                            }
                        }
                    }
                }
                // die();
                // Process weekly reports (send on Monday for previous week)
                if (strpos($period, 'w') !== false && date('N') == 1) {
                    $lastWeekly = strtotime($report['dt_schedule_w']);
                    $shouldSendWeekly = !$lastWeekly || $now - $lastWeekly > (6 * 86400);

                    if ($shouldSendWeekly) {
                        logMessage("Processing weekly report: {$report['name']} (ID: $reportId)");

                        // Date range for weekly report (previous Monday to Sunday)
                        $monday = date('Y-m-d', strtotime('last monday'));
                        $sunday = date('Y-m-d', strtotime('last sunday'));

                        $dtf = $monday . ' 00:00:00';
                        $dtt = $sunday . ' 23:59:59';

                        $reportData = generateReport($report, $userId, $dtf, $dtt);

                        $subject = "Weekly Report: {$report['name']} - " . date('M j, Y', strtotime($yesterday));
                        $body = "Attached is your scheduled daily report for {$report['name']}";

                        // Handle single report (backward compatible)
                        if (isset($reportData['content'])) {
                            if (sendReportEmail($emails, $subject, $body, $reportData['content'], $reportData['filename'])) {
                                $update = "UPDATE gs_user_reports 
                                        SET dt_schedule_w = NOW() 
                                        WHERE report_id = $reportId";
                                mysqli_query($ms, $update);
                                logMessage("Daily report sent and database updated");
                            }
                        }
                        // Handle multiple reports
                        elseif (is_array($reportData)) {
                            // Modified sendReportEmail function to handle multiple attachments
                            if (sendReportEmail($emails, $subject, $body, $reportData)) {
                                $update = "UPDATE gs_user_reports 
                                    SET dt_schedule_w = NOW() 
                                    WHERE report_id = $reportId";
                                mysqli_query($ms, $update);
                                logMessage("Daily reports sent and database updated");
                            }
                        }
                    }
                }
            } catch (Exception $e) {
                logMessage("Error processing report $reportId: " . $e->getMessage(), true);
            }
        }
    }


    logMessage("Scheduled reports processing...");
    processScheduledReports();
    file_put_contents('/var/www/html/gpsr/report_cron.log', "Cron running completed: " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

    logMessage("Scheduled reports processing completed");
} catch (Exception $e) {
    logMessage("CRITICAL ERROR: " . $e->getMessage(), true);
}
