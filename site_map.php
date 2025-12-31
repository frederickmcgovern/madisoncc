<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>City of Madison Community Site</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
    <!-- Display Header -->
	<?php
		$pageTitle = "Madison SD Site Map";
		$pageHeading = "Madison SD Site Map";
		$showNotice = false;
		$showLogin = false;
		
		include __DIR__ . '/includes/header.php';
	?>
	
	<div class="view-form">
		<h1 class="form-title">Site Map</h1>

		<ul>
			<li><a href="/madisoncc/index.php">Home</a>
				<ul>
					<li><a href="/madisoncc/view/auth/login.php">Login</a></li>
					<li><a href="/madisoncc/forms/public/volunteer.php">Volunteer</a></li>
				</ul>
			</li>	
			</br>
			<li><a href="/madisoncc/modules/library/library-home.php">Library</a>
				<ul>
					<li><a href="/madisoncc/modules/library/display/library_catalog_version3.php">Library Catalog</a></li>
					<li><a href="/madisoncc/modules/library/forms/library_catalog_search.php">Library Catalog Search</a></li>
					<li><a href="https://libbyapp.com/interview/welcome#doYouHaveACard">Get the Libby App</a></li>
					<li><a href="/madisoncc/modules/library/display/library_book_mobile.php">Book Mobile Schedule</a></li>
					<li><a href="/madisoncc/modules/library/forms/library_card_request.php">Apply for a Library Card</a></li>
					<li><a href="https://www.friendsofthemadisonpubliclibrary.com/">Friends of the Library</a></li>
					<li><a href="https://library.sd.gov/LIB/ERD/complete.aspx">Library Resources</a></li>
					<li><a href="/madisoncc/modules/library/display/library_book_clubs.php">Book Clubs</a></li>				
				</ul>
			</li>
			</br>
			<li><a href="/madisoncc/modules/education/Education.php">Education</a>
				<ul>
					<li><a href="/madisoncc/modules/education/Education.php#information">Information</a></li>
				</ul>
			</li>
			</br>
			<li><a href="/madisoncc/modules/humanitarian/HumanitarianPage.php">Humanitarian</a>
				<ul>
					<li><a href="/madisoncc/modules/humanitarian/HumanitarianPage.php#aboutUs">About Us</a></li>
					<li><a href="/madisoncc/modules/humanitarian/HumanitarianPage.php#information">Information</a></li>
					<li><a href="/madisoncc/modules/humanitarian/HumanitarianPage.php#resources">Resources</a></li>
					<li><a href="/madisoncc/modules/humanitarian/HumanitarianPage.php#testimonials">Testimonials</a></li>
					<li><a href="/madisoncc/modules/humanitarian/display/humanitarian_event.php">Upcoming Blood Drives</a></li>
					<li><a href="/madisoncc/forms/public/volunteer.php">Volunteer</a></li>
				</ul>
			</li>
			</br>
			<li>Social Media
				<ul>
					<li><a href="https://facebook.com" target="_blank">Facebook</a></li>
					<li><a href="https://twitter.com" target="_blank">Twitter</a></li>
					<li><a href="https://instagram.com" target="_blank">Instagram</a></li>
				</ul>
			</li>
		</ul>
	</div>

    <!-- Display Footer -->
    <?php
		$contactCategory = 'Homepage';
		include __DIR__ . '/includes/footer.php';
	?>
</body>
</html>