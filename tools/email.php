<?

use PHPMailer\PHPMailer\PHPMailer;

function sendEmailQueue($email, $subject, $message, $no_reply = false)
	{
		global $ms;
		
		$q = "INSERT INTO `gs_email_queue` 	(`dt_email`,
							`email`,
							`subject`,
							`message`, 
							`no_reply`)
							VALUES
							('".gmdate("Y-m-d H:i:s")."',
							'".$email."',
							'".mysqli_real_escape_string($ms, $subject)."',
							'".mysqli_real_escape_string($ms, $message)."',
							'".$no_reply."')";
		$r = mysqli_query($ms, $q);
		
		if ($r)
		{
				// multiple emails
				$emails = explode(",", $email);
				return count($emails);
		}
		else
		{
				return false;
		}
	}

function sendEmail($email, $subject, $message, $no_reply = false, $att_name = false, $att_str = false, $log = false)
{
    require_once 'phpmailer/src/PHPMailer.php';
    require_once 'phpmailer/src/SMTP.php';
    require_once 'phpmailer/src/Exception.php';

    global $gsValues;

    $logEntries = []; // Initialize log array
    $debugOutput = ''; // Initialize debug output string

    // Append signature
    $signature = "\r\n\r\n" . $gsValues['EMAIL_SIGNATURE'];
    $message .= $signature;
    $message = str_replace("\\n", "\n", $message);

    $mail = new PHPMailer();
    $logEntries[] = 'PHPMailer instance created';

    // Configure SMTP if enabled
    if ($gsValues['EMAIL_SMTP'] === 'true')
    {
        $mail->isSMTP();
        $mail->Host       = $gsValues['EMAIL_SMTP_HOST'];
        $mail->Port       = $gsValues['EMAIL_SMTP_PORT'];
        $mail->SMTPAuth   = $gsValues['EMAIL_SMTP_AUTH'];
        $mail->SMTPSecure = $gsValues['EMAIL_SMTP_SECURE'];
        $mail->SMTPAutoTLS = false;
        $mail->Username   = $gsValues['EMAIL_SMTP_USERNAME'];
        $mail->Password   = $gsValues['EMAIL_SMTP_PASSWORD'];

        // Conditionally capture debug output
        if ($log)
        {
            $mail->SMTPDebug = 2; // Verbose debug output
            $mail->Debugoutput = function($str, $level) use (&$debugOutput) {
                $debugOutput .= "Debug level $level: $str\n";
            };
            $logEntries[] = 'SMTP settings configured with debug enabled';
        }
        else
        {
            $mail->SMTPDebug = 0; // No debug output
            $logEntries[] = 'SMTP settings configured without debug';
        }
    }
    else
    {
        $logEntries[] = 'SMTP not enabled';
        return $log ? ['logs' => $logEntries, 'debug' => $debugOutput] : false;
    }

    $email_from = $no_reply && $gsValues['EMAIL_NO_REPLY'] ? $gsValues['EMAIL_NO_REPLY'] : $gsValues['EMAIL'];

    $mail->setFrom($email_from, $gsValues['NAME']);
    $mail->addReplyTo($email_from, $gsValues['NAME']);
    $logEntries[] = 'From and Reply-To set';

    // Handle multiple emails
    $emails = array_map('trim', explode(",", $email));
    foreach (array_slice($emails, 0, 5) as $email)
    {
        $mail->addAddress($email);
    }
    $logEntries[] = 'Addresses added: ' . implode(', ', array_slice($emails, 0, 5));

    // Handle attachment
    if ($att_name && $att_str)
    {
        $mail->addStringAttachment($att_str, $att_name);
        $logEntries[] = 'Attachment added: ' . $att_name;
    }

    $mail->Subject = $subject;
    $mail->Body    = $message;
    $logEntries[] = 'Subject and Body set';

    // Send email
    if (!$mail->send())
    {
        $logEntries[] = 'Mail send failed: ' . $mail->ErrorInfo;
        if ($log) {
            $logEntries[] = 'Debug Output: ' . $debugOutput;
        }
        return $log ? ['logs' => $logEntries, 'debug' => $debugOutput] : false;
    }
    else
    {
        $logEntries[] = 'Mail sent successfully';
        if ($log) {
            $logEntries[] = 'Debug Output: ' . $debugOutput;
        }
        return $log ? ['logs' => $logEntries, 'debug' => $debugOutput] : count($emails);
    }
}


?>