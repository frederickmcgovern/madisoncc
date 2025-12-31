<?php
	// Changed to _DIR_ to resolve navigation issues
	require_once(__DIR__ . '/../config/DB_Connection.php');
	require_once(__DIR__ . '/../includes/functions.php');

	// Call function to retrieve contact information
	$contact = getContactByCategory($dbc, $contactCategory);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
	<title>Footer</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
	<footer class="main-footer">
		<div class="footer-container">
			<div class="footer-logo">
				<?php if (isset($contactCategory) && $contactCategory === 'Library'): ?>
					<img src="/madisoncc/images/shared/LibraryLogo.jpg" alt="City of Madison SD Library Logo" class="footer-logo-img">

				<?php else: ?>
					<img src="/madisoncc/images/shared/MadisonSDLogo.png" alt="City of Madison SD Logo">
				<?php endif; ?>
			</div>
			<div class="footer-contact">
			  <h4>Contact Us</h4>
			  <?php if ($contact): ?>
				<address>
				  <?= htmlspecialchars($contact['contact_name'])?><br>
				  <?= htmlspecialchars($contact['address1']) ?><br>
				  <?= htmlspecialchars($contact['address2']) ?><br>
				  <?= htmlspecialchars($contact['phone_number']) ?><br>
				  <?= htmlspecialchars($contact['email']) ?><br>
				</address>
			  <?php else: ?>
				<p>No contact information available.</p>
			  <?php endif; ?>
			</div>				
			<div class="footer-links-group">
				<div class="footer-section footer-links">
					<h4>Quick Links</h4>
					<ul>
						<li><a href="/madisoncc/modules/humanitarian/HumanitarianPage.php">Humanitarian</a></li>
						<li><a href="/madisoncc/modules/library/library-home.php">Library</a></li>
						<li><a href="/madisoncc/modules/education/Education.php">Education</a></li>
					</ul>
				</div>
				<div class="footer-section footer-helpful-links">
					<h4>Helpful Links</h4>
					<ul>
						<li><a href="/madisoncc/forms/public/volunteer.php">Volunteer</a></li>
						<li>
							<a href="https://www.cityofmadisonsd.com/DocumentCenter/View/1774/City-of-Madison-Privacy-Policy-PDF?bidId=" 
								target="_blank">Privacy Policy</a>
						</li>
						<?php if (isset($contactCategory) && $contactCategory === 'Homepage'): ?>
							<li><a href="/madisoncc/site_map.php">Site Map</a></li>
						<?php else: ?>
							<li><a href="/madisoncc/login_index.php">Login</a></li>
						<?php endif; ?>
					</ul>
				</div>
			</div>
		</div>
	</footer>
</body>
</html>