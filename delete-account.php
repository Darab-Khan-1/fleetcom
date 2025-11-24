<?
	session_start();
	include ('init.php');
	include ('func/fn_common.php');
	
	loadLanguage($gsValues['LANGUAGE']);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="robots" content="index, follow">
	<title><? echo $gsValues['NAME']; ?> - Delete Account</title>
	
	<?
		if (file_exists('favicon.png'))
		{
			echo '<link rel="shortcut icon" href="'.$gsValues['URL_ROOT'].'/favicon.png" type="image/x-icon">';
		}
		else
		{
			echo '<link rel="shortcut icon" href="'.$gsValues['URL_ROOT'].'/favicon.ico" type="image/x-icon">';
		}	
	?>
	
	<link type="text/css" href="theme/jquery-ui.css?v=<? echo $gsValues['VERSION_ID']; ?>" rel="Stylesheet" />
	<link type="text/css" href="theme/style.css?v=<? echo $gsValues['VERSION_ID']; ?>" rel="Stylesheet" />
	<link type="text/css" href="theme/style.custom.php?v=<? echo $gsValues['VERSION_ID']; ?>" rel="Stylesheet" />
	
	<style>
		html, body {
			overflow: auto !important;
			height: auto !important;
			min-height: 100%;
		}
		body {
			font-family: Arial, sans-serif;
			line-height: 1.6;
			color: #333;
			max-width: 900px;
			margin: 0 auto;
			padding: 20px;
			background-color: #f5f5f5;
			overflow-y: auto !important;
			overflow-x: hidden !important;
		}
		.delete-account-container {
			background-color: #fff;
			padding: 40px;
			border-radius: 8px;
			box-shadow: 0 2px 4px rgba(0,0,0,0.1);
		}
		h1 {
			color: #2c3e50;
			border-bottom: 3px solid #e74c3c;
			padding-bottom: 10px;
			margin-bottom: 30px;
		}
		h2 {
			color: #34495e;
			margin-top: 30px;
			margin-bottom: 15px;
		}
		p {
			margin-bottom: 15px;
			text-align: justify;
		}
		ul {
			margin-bottom: 15px;
			padding-left: 30px;
		}
		ol {
			margin-bottom: 15px;
			padding-left: 30px;
		}
		li {
			margin-bottom: 8px;
		}
		.steps-box {
			background-color: #f8f9fa;
			border-left: 4px solid #e74c3c;
			padding: 20px;
			margin: 20px 0;
			border-radius: 4px;
		}
		.steps-box ol {
			margin: 0;
			padding-left: 25px;
		}
		.steps-box li {
			margin-bottom: 12px;
			font-size: 16px;
		}
		.warning-box {
			background-color: #fff3cd;
			border: 1px solid #ffc107;
			border-left: 4px solid #ff9800;
			padding: 20px;
			margin: 20px 0;
			border-radius: 4px;
		}
		.warning-box strong {
			color: #856404;
		}
		.info-box {
			background-color: #d1ecf1;
			border: 1px solid #bee5eb;
			border-left: 4px solid #17a2b8;
			padding: 20px;
			margin: 20px 0;
			border-radius: 4px;
		}
		.back-link {
			display: inline-block;
			margin-top: 30px;
			padding: 10px 20px;
			background-color: #3498db;
			color: #fff;
			text-decoration: none;
			border-radius: 4px;
		}
		.back-link:hover {
			background-color: #2980b9;
		}
	</style>
</head>

<body>
	<div class="delete-account-container">
		<h1>Delete Account</h1>
		
		<h2>How to Delete Your Account</h2>
		<p>If you wish to delete your <? echo htmlspecialchars($gsValues['NAME']); ?> account, please follow these steps:</p>
		
		<div class="steps-box">
			<ol>
				<li>Open the <? echo htmlspecialchars($gsValues['NAME']); ?> app</li>
				<li>Go to <strong>Settings</strong></li>
				<li>Navigate to <strong>Profile</strong></li>
				<li>Select <strong>Delete Account</strong></li>
				<li>Confirm the deletion when prompted</li>
			</ol>
		</div>
		
		<div class="warning-box">
			<strong>⚠️ Important Warning:</strong>
			<p>Deleting your account is a permanent action that cannot be undone. When you delete your account:</p>
			<ul>
				<li>All your account data will be permanently deleted</li>
				<li>All tracked objects and their location history will be removed</li>
				<li>All routes, zones, and markers will be deleted</li>
				<li>All reports and saved data will be permanently lost</li>
				<li>All sub-accounts associated with your account will also be deleted</li>
				<li>You will lose access to all billing and subscription information</li>
			</ul>
			<p><strong>Please make sure you have exported or backed up any important data before proceeding with account deletion.</strong></p>
		</div>
		
		<h2>What Happens After Deletion?</h2>
		<p>Once you confirm the deletion of your account:</p>
		<ul>
			<li>Your account will be immediately deactivated</li>
			<li>All associated data will be permanently removed from our systems</li>
			<li>You will no longer be able to log in or access any account features</li>
			<li>Any active subscriptions or billing plans will be cancelled</li>
			<li>You will receive a confirmation email (if applicable) once the deletion is complete</li>
		</ul>
		
		<h2>Data Retention</h2>
		<p>In accordance with our Privacy Policy and legal obligations, some data may be retained for a limited period after account deletion for:</p>
		<ul>
			<li>Legal compliance and regulatory requirements</li>
			<li>Dispute resolution</li>
			<li>Fraud prevention and security purposes</li>
		</ul>
		<p>However, this retained data will not be accessible through your account and will be permanently deleted once the retention period expires.</p>
		
		<h2>Alternative Options</h2>
		<p>Before deleting your account, consider these alternatives:</p>
		<ul>
			<li><strong>Deactivate your account temporarily:</strong> Contact support if you need a temporary break from the service</li>
			<li><strong>Export your data:</strong> Download your reports, routes, and location history before deletion</li>
			<li><strong>Remove specific objects:</strong> Instead of deleting the entire account, you can remove individual tracked objects</li>
			<li><strong>Change account settings:</strong> Adjust notification preferences or privacy settings to better suit your needs</li>
		</ul>
		
		<div class="info-box">
			<strong>Need Help?</strong>
			<p>If you're experiencing issues with your account or have questions about the deletion process, please contact our support team before proceeding. We're here to help and may be able to resolve your concerns without deleting your account.</p>
			<p>Contact us at: <? echo isset($gsValues['SUPPORT_EMAIL']) ? htmlspecialchars($gsValues['SUPPORT_EMAIL']) : 'support@example.com'; ?></p>
		</div>
		
		<!-- <h2>Contact Support</h2>
		<p>If you have any questions or need assistance with account deletion, please don't hesitate to contact us:</p>
		<ul>
			<li>Email: <? echo isset($gsValues['SUPPORT_EMAIL']) ? htmlspecialchars($gsValues['SUPPORT_EMAIL']) : 'support@example.com'; ?></li>
			<li>Website: <? echo htmlspecialchars($gsValues['URL_ROOT']); ?></li>
		</ul> -->
		
		<!-- <a href="<? echo $gsValues['URL_ROOT']; ?>" class="back-link">← Back to Home</a> -->
	</div>
</body>
</html>

