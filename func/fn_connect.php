<?
	session_start();
// error_reporting(E_ALL ^ E_DEPRECATED);
// ini_set('display_errors', 1);
	include ('../init.php');
	include ('fn_common.php');

if (version_compare(PHP_VERSION, '5.5.0', '>=')) { include ('../tools/email.php'); } else { include ('../tools/email52.php'); }

	loadLanguage($gsValues['LANGUAGE']);
function updateUserFcm($user_id, $token, $ms){
    mysqli_query($ms, "UPDATE gs_users SET fcm_token = '[]' WHERE fcm_token = ''");
    $result = mysqli_query($ms, "SELECT fcm_token FROM gs_users WHERE id = '$user_id'");
    if ($result) {
        $get_tokens = mysqli_fetch_assoc($result);
        $tokens = json_decode($get_tokens['fcm_token'], true);
        if (!is_array($tokens)) {
            $tokens = [];
        }

        if (!in_array($token, $tokens)) {
            $tokens[] = $token;
        }
        $fcm_token = json_encode($tokens, true);
        mysqli_query($ms, "UPDATE gs_users SET fcm_token = '$fcm_token' WHERE id = '$user_id'");
    }
}

	if(@$_REQUEST['cmd'] == 'session_check_2')
	{
		$session_id = $_REQUEST['sc'] ?? md5(rand());
		$sql = "SELECT * FROM `gs_user_logged_in` WHERE session_id = '$session_id'";
		$sw = mysqli_query($ms, $sql);
		if (mysqli_num_rows($sw) > 0)
		{
			echo 'true';
		}
		else
		{
			echo 'false';
		}
		die;
	}
	if(@$_REQUEST['cmd'] == 'session_check')
	{
		checkUserSession();

		if (checkUserSession2() == true)
		{
			echo 'true';
		}
		else
		{
			echo 'false';
		}
		die;
	}
	if(@$_REQUEST['cmd'] == 'load_messages')
	{
		$user_id = $_SESSION['user_id'];
		if(!$user_id) exit();
		$user_last_message = "SELECT lastMessage FROM gs_users WHERE id = '$user_id'";
		$result = mysqli_query($ms, $user_last_message);
		$row = mysqli_fetch_assoc($result);
		$user_last_message = $row['lastMessage'];

		// load new messages
		$messages = "SELECT * FROM gs_masseges WHERE user_id = '$user_id' and id > '$user_last_message'";
		$result = mysqli_query($ms, $messages);
		$mss = [];
		while($row = mysqli_fetch_assoc($result)){
			$mss[] = $row;
			$update = "UPDATE gs_masseges SET status = 'sent' WHERE id = '{$row['id']}'";
			mysqli_query($ms, $update);
			$update = "UPDATE gs_users SET lastMessage = '{$row['id']}' WHERE id = '$user_id'";
			mysqli_query($ms, $update);
		}
		echo json_encode(array('messages' => $mss));
		exit();
	}

	if(@$_REQUEST['cmd'] == 'login')
	{

		$username = strtolower($_REQUEST["username"]);
		$username = substr($username, 0, 50);
		$username = str_replace("\\", "", $username);
		$username = str_replace("/", "", $username);
		$username = str_replace("|", "", $username);
		$username = str_replace("(", "", $username);
		$username = str_replace(")", "", $username);
		$username = str_replace("'", "", $username);
		$username = str_replace('"', "", $username);
		$username = str_replace('`', "", $username);

		$password = $_REQUEST["password"];
		$remember_me = $_REQUEST["remember_me"];
		$mobile = $_REQUEST["mobile"];
		$fcmToken = $_REQUEST["fcmToken"];

		// check failed logins limit
		$q = "SELECT * FROM `gs_user_failed_logins` WHERE `ip`='".$_SERVER['REMOTE_ADDR']."' AND dt_login > DATE_SUB(UTC_TIMESTAMP(), INTERVAL 30 MINUTE)";
		$r = mysqli_query($ms, $q);

		if (!empty(mysqli_num_rows($r)) >= 5)
		{
			echo 'ERROR_MANY_FAILED_LOGIN_ATTEMPTS';

			//write log
			writeLog('user_access', 'User login: too many failed login attempts. Username: "'.$username.'"');
		}
		else
		{
			$q = "SELECT * FROM `gs_users` WHERE `username`='".$username."' AND `password`='".md5($password)."' LIMIT 1";
			$r = mysqli_query($ms, $q);

			if ($row = mysqli_fetch_array($r))
			{
				if ($row['active'] == 'true')
				{
					if ($remember_me == 'true')
					{
					}
					setUserSessionHash($row['id']);

					// reset session array
					$_SESSION = array();
					$sac = md5(rand().time());
					$slso = "INSERT INTO `gs_user_logged_in` (`id`, `user_id`, `session_id`) VALUES (NULL, " . $row['id'] . ", '$sac')";
					$_SESSION['sac'] = $sac;
					mysqli_query($ms, $slso);
					setUserSession($row['id']);
					setUserSessionSettings($row['id']);
					setUserSessionCPanel($row['id']);

					if (($gsValues['PAGE_AFTER_LOGIN'] == 'cpanel') && ($_SESSION["cpanel_privileges"] != false))
					{
						echo 'LOGIN_CPANEL';
					}
					else
					{
						echo 'LOGIN_TRACKING';
					}

					//write log
					writeLog('user_access', 'User login: successful');
                    if($fcmToken != ""){
					    updateUserFcm($row['id'], $fcmToken, $ms);
					}					//update user usage
					updateUserUsage($row['id'], 1, false, false, false, false);
				}
				else
				{
					echo 'ERROR_ACCOUNT_LOCKED';

					//write log
					writeLog('user_access', 'User login: account locked. Username: "'.$username.'"');
				}
			}
			else
			{
				// insert failed login
//				$q = "INSERT INTO `gs_user_failed_logins` (`ip`, `dt_login`) VALUES ('".$_SERVER['REMOTE_ADDR']."','".gmdate("Y-m-d H:i:s")."')";
//				$r = mysqli_query($ms, $q);

				echo 'ERROR_USERNAME_PASSWORD_INCORRECT';

				//write log
				writeLog('user_access', 'User login: unsuccessful. Username: '.$username);
			}
		}

		die;
	}
	if(@$_REQUEST['cmd'] == 'login_mobile')
	{

		$username = strtolower($_REQUEST["username"]);
		$username = substr($username, 0, 50);
		$username = str_replace("\\", "", $username);
		$username = str_replace("/", "", $username);
		$username = str_replace("|", "", $username);
		$username = str_replace("(", "", $username);
		$username = str_replace(")", "", $username);
		$username = str_replace("'", "", $username);
		$username = str_replace('"', "", $username);
		$username = str_replace('`', "", $username);

		$password = $_REQUEST["password"];
		$remember_me = $_REQUEST["remember_me"];
		$mobile = $_REQUEST["mobile"];
		$fcmToken = $_REQUEST["fcmToken"];

		// check failed logins limit
		$q = "SELECT * FROM `gs_user_failed_logins` WHERE `ip`='".$_SERVER['REMOTE_ADDR']."' AND dt_login > DATE_SUB(UTC_TIMESTAMP(), INTERVAL 30 MINUTE)";
		$r = mysqli_query($ms, $q);

		if (!empty(mysqli_num_rows($r)) >= 5)
		{
			echo 'ERROR_MANY_FAILED_LOGIN_ATTEMPTS';

			//write log
			writeLog('user_access', 'User login: too many failed login attempts. Username: "'.$username.'"');
		}
		else
		{
			$q = "SELECT * FROM `gs_users` WHERE `username`='".$username."' AND `password`='".md5($password)."' LIMIT 1";
			$r = mysqli_query($ms, $q);

			if ($row = mysqli_fetch_array($r))
			{
				if ($row['active'] == 'true')
				{
					if ($remember_me == 'true')
					{
						setUserSessionHash($row['id']);
					}

					// reset session array
					$_SESSION = array();
					$sac = md5(rand().time());
					$slso = "INSERT INTO `gs_user_logged_in` (`id`, `user_id`, `session_id`) VALUES (NULL, " . $row['id'] . ", '$sac')";
					$_SESSION['sac'] = $sac;
					mysqli_query($ms, $slso);
					setUserSession($row['id']);
					setUserSessionSettings($row['id']);
					setUserSessionCPanel($row['id']);

					if (($gsValues['PAGE_AFTER_LOGIN'] == 'cpanel') && ($_SESSION["cpanel_privileges"] != false))
					{
						echo json_encode([$sac,$row['id']]);
					}
					else
					{
						echo json_encode([$sac,$row['id']]);
					}

					//write log
					writeLog('user_access', 'User login: successful');
                    if($fcmToken != ""){
					    updateUserFcm($row['id'], $fcmToken, $ms);
					}					//update user usage
					updateUserUsage($row['id'], 1, false, false, false, false);
				}
				else
				{
					echo 'ERROR_ACCOUNT_LOCKED';

					//write log
					writeLog('user_access', 'User login: account locked. Username: "'.$username.'"');
				}
			}
			else
			{
				// insert failed login
//				$q = "INSERT INTO `gs_user_failed_logins` (`ip`, `dt_login`) VALUES ('".$_SERVER['REMOTE_ADDR']."','".gmdate("Y-m-d H:i:s")."')";
//				$r = mysqli_query($ms, $q);

				echo 'ERROR_USERNAME_PASSWORD_INCORRECT';

				//write log
				writeLog('user_access', 'User login: unsuccessful. Username: '.$username);
			}
		}

		die;
	}
	if ($_REQUEST['cmd'] == 'logout')
	{

		//write log
		writeLog('user_access', 'User logout');
		if (isset($_SESSION["user_id"]))
		{
			deleteUserSessionHash($_SESSION["user_id"]);
		}
		if(isset($_SESSION['sac']) && isset($_SESSION['privileges_logout_from_all_devices']) && $_SESSION['privileges_logout_from_all_devices'] == 1) {
			$ssql = "SELECT * FROM `gs_user_logged_in` WHERE session_id = '{$_SESSION['sac']}'";
			$m = mysqli_query($ms, $ssql);
			if(mysqli_num_rows($m) > 0){
				$row = mysqli_fetch_assoc($m);
				$user_id = $row['user_id'];
				$delete = "DELETE FROM `gs_user_logged_in` WHERE user_id = $user_id";
				mysqli_query($ms, $delete);
			}
		}

		session_unset();
		session_destroy();

		echo $gsValues['URL_LOGIN'];

		die;
	}

	if (@$_REQUEST['cmd'] == 'recover_url')
	{
		$email = $_REQUEST['email'];
		$token = $_REQUEST['token'];

		if ($email != "")
		{
			if ($token == $_SESSION["token"] || $token == 'msTkn')
			{
				$email = strtolower($email);

				$q = "SELECT * FROM `gs_user_account_recover` WHERE `email`='".$email."' AND dt_recover > DATE_SUB(UTC_TIMESTAMP(), INTERVAL 5 MINUTE)";
				$r = mysqli_query($ms, $q);
				$count = mysqli_num_rows($r);

				if ($count > 0)
				{
					echo 'ERROR_MANY_LOGIN_RECOVERY_ATTEMPTS';
				}
				else
				{
					$q = "SELECT * FROM `gs_users` WHERE `email`='".$email."' LIMIT 1";
					$r = mysqli_query($ms, $q);
					$num = mysqli_num_rows($r);

					if ($num > 0)
					{
						$row = mysqli_fetch_array($r);

						$token = genAccountRecoverToken($email);

						$url_recover = $gsValues['URL_ROOT'].'/index.php?cmd=recover&token='.$token;

						$template = getDefaultTemplate('account_recover_url', $gsValues['LANGUAGE']);

						$subject = $template['subject'];
						$message = $template['message'];

						$subject = str_replace("%SERVER_NAME%", $gsValues['NAME'], $subject);
						$subject = str_replace("%URL_RECOVER%", $url_recover, $subject);

						$message = str_replace("%SERVER_NAME%", $gsValues['NAME'], $message);
						$message = str_replace("%URL_RECOVER%", $url_recover, $message);

						if (sendEmail($email, $subject, $message))
						{
							// inset token
							$q = "INSERT INTO `gs_user_account_recover` (`token`, `email`, `dt_recover`) VALUES ('".$token."','".$email."','".gmdate("Y-m-d H:i:s")."')";
							$r = mysqli_query($ms, $q);

							echo 'OK';

							//write log
							writeLog('user_access', 'User recover: URL sent. E-mail: '.$email);
						}
						else
						{
							echo 'ERROR_NOT_SENT';
						}
					}
					else
					{
						echo 'ERROR_EMAIL_NOT_FOUND';

						//write log
						writeLog('user_access', 'User recover: no such e-mail. E-mail: '.$email);
					}
				}
			}
		}

		die;
	}

	if (@$_REQUEST['cmd'] == 'recover')
	{
		$token = $_REQUEST['token'];

		$q = "SELECT * FROM `gs_user_account_recover` WHERE `token`='".$token."' LIMIT 1";
		$r = mysqli_query($ms, $q);
		$num = mysqli_num_rows($r);

		if ($num > 0)
		{
			$row = mysqli_fetch_array($r);

			$email = $row['email'];

			$q = "SELECT * FROM `gs_users` WHERE `email`='".$email."' LIMIT 1";
			$r = mysqli_query($ms, $q);
			$num = mysqli_num_rows($r);

			if ($num > 0)
			{
				$row = mysqli_fetch_array($r);

				$new_password = genAccountPassword();

				$template = getDefaultTemplate('account_recover', $gsValues['LANGUAGE']);

				$subject = $template['subject'];
				$message = $template['message'];

				$subject = str_replace("%SERVER_NAME%", $gsValues['NAME'], $subject);
				$subject = str_replace("%URL_LOGIN%", $gsValues['URL_LOGIN'], $subject);
				$subject = str_replace("%EMAIL%", $email, $subject);
				$subject = str_replace("%USERNAME%", $row['username'], $subject);
				$subject = str_replace("%PASSWORD%", $new_password, $subject);

				$message = str_replace("%SERVER_NAME%", $gsValues['NAME'], $message);
				$message = str_replace("%URL_LOGIN%", $gsValues['URL_LOGIN'], $message);
				$message = str_replace("%EMAIL%", $email, $message);
				$message = str_replace("%USERNAME%", $row['username'], $message);
				$message = str_replace("%PASSWORD%", $new_password, $message);

				if (sendEmail($email, $subject, $message))
				{
					$q = "UPDATE gs_users SET password='".md5($new_password)."' WHERE email='".$email."'";
					$r = mysqli_query($ms, $q);

					$q = "DELETE FROM `gs_user_account_recover` WHERE `token`='".$token."'";
					$r = mysqli_query($ms, $q);

					echo 'OK';

					//write log
					writeLog('user_access', 'User recover: successful. E-mail: '.$email);
				}
				else
				{
					echo 'ERROR_NOT_SENT';
				}
			}
			else
			{
				echo 'ERROR_EMAIL_NOT_FOUND';

				//write log
				writeLog('user_access', 'User recover: no such e-mail. E-mail: '.$email);
			}
		}
		else
		{
			echo 'ERROR_RECOVER_EXPIRED';
		}

		die;
	}

	if ((@$_REQUEST['cmd'] == 'register') && ($gsValues['ALLOW_REGISTRATION'] == "true"))
	{
		$email = $_REQUEST['email'];
		$token = $_REQUEST['token'];

		if ($email != '')
		{
			if ($token == @$_SESSION["token"])
			{
				$account_expire = $gsValues['ACCOUNT_EXPIRE'];
				$account_expire_dt = '';

				if ($account_expire == 'true')
				{
					$account_expire_dt = gmdate("Y-m-d", strtotime(gmdate("Y-m-d").' + '.$gsValues['ACCOUNT_EXPIRE_PERIOD'].' days'));
				}

				$privileges = array();
				$privileges['type'] = 'user';
				$privileges['map_osm'] = stringToBool($gsValues['USER_MAP_OSM']);
				$privileges['map_bing'] = stringToBool($gsValues['USER_MAP_BING']);
				$privileges['map_google'] = stringToBool($gsValues['USER_MAP_GOOGLE']);
				$privileges['map_google_street_view'] = stringToBool($gsValues['USER_MAP_GOOGLE_STREET_VIEW']);
				$privileges['map_google_traffic'] = stringToBool($gsValues['USER_MAP_GOOGLE_TRAFFIC']);
				$privileges['map_mapbox'] = stringToBool($gsValues['USER_MAP_MAPBOX']);
				$privileges['map_arcgis'] = stringToBool($gsValues['USER_MAP_ARCGIS']);
				$privileges['map_yandex'] = stringToBool($gsValues['USER_MAP_YANDEX']);
				$privileges['kml'] = stringToBool($gsValues['KML']);
				$privileges['dashboard'] = stringToBool($gsValues['DASHBOARD']);
				$privileges['history'] = stringToBool($gsValues['HISTORY']);
				$privileges['reports'] = stringToBool($gsValues['REPORTS']);
				$privileges['tachograph'] = stringToBool($gsValues['TACHOGRAPH']);
				$privileges['tasks'] = stringToBool($gsValues['TASKS']);
				$privileges['rilogbook'] = stringToBool($gsValues['RILOGBOOK']);
				$privileges['dtc'] = stringToBool($gsValues['DTC']);
				$privileges['maintenance'] = stringToBool($gsValues['MAINTENANCE']);
				$privileges['expenses'] = stringToBool($gsValues['EXPENSES']);
				$privileges['object_control'] = stringToBool($gsValues['OBJECT_CONTROL']);
				$privileges['image_gallery'] = stringToBool($gsValues['IMAGE_GALLERY']);
				$privileges['chat'] = stringToBool($gsValues['CHAT']);
				$privileges['subaccounts'] = stringToBool($gsValues['SUBACCOUNTS']);
				$privileges = json_encode($privileges);

				$result = addUser('true', 'true', $account_expire, $account_expire_dt, $privileges, '', $email, $email, '', $gsValues['OBJ_ADD'], $gsValues['OBJ_LIMIT'], $gsValues['OBJ_LIMIT_NUM'], $gsValues['OBJ_DAYS'], $gsValues['OBJ_DAYS_NUM'], $gsValues['OBJ_EDIT'], $gsValues['OBJ_DELETE'], $gsValues['OBJ_HISTORY_CLEAR']);

				echo $result;
			}
		}

		die;
	}
?>
