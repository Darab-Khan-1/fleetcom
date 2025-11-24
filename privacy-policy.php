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
	<title><? echo $gsValues['NAME']; ?> - Privacy Policy</title>
	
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
		.privacy-container {
			background-color: #fff;
			padding: 40px;
			border-radius: 8px;
			box-shadow: 0 2px 4px rgba(0,0,0,0.1);
		}
		h1 {
			color: #2c3e50;
			border-bottom: 3px solid #3498db;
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
		li {
			margin-bottom: 8px;
		}
		.last-updated {
			color: #7f8c8d;
			font-style: italic;
			margin-bottom: 30px;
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
	<div class="privacy-container">
		<h1>Privacy Policy</h1>
		<p class="last-updated">Last Updated: <? echo date('F j, Y'); ?></p>
		
		<h2>1. Introduction</h2>
		<p>This Privacy Policy describes how <? echo htmlspecialchars($gsValues['NAME']); ?> ("we," "our," or "us") collects, uses, and protects your personal information when you use our GPS tracking services. We are committed to protecting your privacy and ensuring the security of your personal data.</p>
		
		<h2>2. Information We Collect</h2>
		<p>We collect the following types of information:</p>
		<ul>
			<li><strong>Account Information:</strong> Username, email address, password (encrypted), and other account details you provide during registration.</li>
			<li><strong>Location Data:</strong> GPS coordinates, timestamps, speed, direction, and other location-related information from tracked devices.</li>
			<li><strong>Device Information:</strong> Device identifiers, device type, operating system, and technical specifications.</li>
			<li><strong>Usage Data:</strong> Information about how you use our services, including login times, feature usage, and system interactions.</li>
			<li><strong>Communication Data:</strong> Messages, reports, and other communications sent through our platform.</li>
			<li><strong>Technical Data:</strong> IP addresses, browser type, access times, and other technical information.</li>
		</ul>
		
		<h2>3. How We Use Your Information</h2>
		<p>We use the collected information for the following purposes:</p>
		<ul>
			<li>To provide and maintain our GPS tracking services</li>
			<li>To authenticate users and manage accounts</li>
			<li>To process and display location data and tracking information</li>
			<li>To send notifications, alerts, and reports</li>
			<li>To improve our services and develop new features</li>
			<li>To monitor system performance and troubleshoot issues</li>
			<li>To comply with legal obligations and enforce our terms of service</li>
			<li>To protect the security and integrity of our platform</li>
		</ul>
		
		<h2>4. Data Storage and Security</h2>
		<p>We implement appropriate technical and organizational measures to protect your personal information:</p>
		<ul>
			<li>Data encryption for sensitive information in transit and at rest</li>
			<li>Secure authentication mechanisms</li>
			<li>Regular security assessments and updates</li>
			<li>Access controls and user authentication</li>
			<li>Regular backups of data</li>
		</ul>
		<p>However, no method of transmission over the Internet or electronic storage is 100% secure. While we strive to use commercially acceptable means to protect your data, we cannot guarantee absolute security.</p>
		
		<h2>5. Data Sharing and Disclosure</h2>
		<p>We do not sell your personal information. We may share your information only in the following circumstances:</p>
		<ul>
			<li><strong>Service Providers:</strong> With trusted third-party service providers who assist in operating our platform, subject to confidentiality agreements</li>
			<li><strong>Legal Requirements:</strong> When required by law, court order, or government regulation</li>
			<li><strong>Business Transfers:</strong> In connection with a merger, acquisition, or sale of assets, with notice to users</li>
			<li><strong>Protection of Rights:</strong> To protect our rights, property, or safety, or that of our users</li>
			<li><strong>With Your Consent:</strong> When you explicitly authorize us to share your information</li>
		</ul>
		
		<h2>6. Data Retention</h2>
		<p>We retain your personal information for as long as necessary to provide our services and fulfill the purposes outlined in this policy, unless a longer retention period is required or permitted by law. Location data and tracking history are retained according to your account settings and subscription plan.</p>
		
		<h2>7. Your Rights and Choices</h2>
		<p>You have the following rights regarding your personal information:</p>
		<ul>
			<li><strong>Access:</strong> Request access to your personal data</li>
			<li><strong>Correction:</strong> Request correction of inaccurate or incomplete data</li>
			<li><strong>Deletion:</strong> Request deletion of your personal data, subject to legal and operational requirements</li>
			<li><strong>Objection:</strong> Object to processing of your personal data</li>
			<li><strong>Data Portability:</strong> Request transfer of your data to another service</li>
			<li><strong>Account Management:</strong> Update your account information and preferences through your account settings</li>
		</ul>
		<p>To exercise these rights, please contact us using the information provided in the "Contact Us" section below.</p>
		
		<h2>8. Cookies and Tracking Technologies</h2>
		<p>We use cookies and similar tracking technologies to enhance your experience, analyze usage patterns, and maintain your session. You can control cookie preferences through your browser settings, though this may affect some functionality of our services.</p>
		
		<h2>9. Third-Party Links</h2>
		<p>Our services may contain links to third-party websites or services. We are not responsible for the privacy practices of these external sites. We encourage you to review the privacy policies of any third-party sites you visit.</p>
		
		<h2>10. Children's Privacy</h2>
		<p>Our services are not intended for individuals under the age of 18. We do not knowingly collect personal information from children. If we become aware that we have collected information from a child, we will take steps to delete such information promptly.</p>
		
		<h2>11. International Data Transfers</h2>
		<p>Your information may be transferred to and processed in countries other than your country of residence. These countries may have different data protection laws. By using our services, you consent to the transfer of your information to these countries.</p>
		
		<h2>12. Changes to This Privacy Policy</h2>
		<p>We may update this Privacy Policy from time to time. We will notify you of any material changes by posting the new Privacy Policy on this page and updating the "Last Updated" date. You are advised to review this Privacy Policy periodically for any changes.</p>
		
		<!-- <h2>13. Contact Us</h2>
		<p>If you have any questions, concerns, or requests regarding this Privacy Policy or our data practices, please contact us:</p>
		<ul>
			<li>Email: <? echo isset($gsValues['SUPPORT_EMAIL']) ? htmlspecialchars($gsValues['SUPPORT_EMAIL']) : 'support@example.com'; ?></li>
			<li>Website: <? echo htmlspecialchars($gsValues['URL_ROOT']); ?></li>
		</ul> -->
		
		<!-- <a href="<? echo $gsValues['URL_ROOT']; ?>" class="back-link">← Back to Home</a> -->
	</div>
</body>
</html>

