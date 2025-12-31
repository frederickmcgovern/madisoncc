<head>
			<title>EdHandler</title>
			<link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>

<?php

	// Include database connection and date validation functions
	require_once(__DIR__ . '/../../../config/DB_Connection.php');
	require_once(__DIR__ . '/../../../includes/functions.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$name = $_POST['name'] ?? '';
	$email = $_POST['email'] ?? '';
	$phone_number = $_POST['num'] ?? '';
	$address = $_POST['address'] ?? '';
	$comments = $_POST['comments'] ?? '';
	
	
	
	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$okay = true; }
	
	//Check email
	if (empty($email)) {
			$error_message = "Please enter an email address.";
			$okay = false;
		} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$error_message = "Please enter a valid email address.";
			$okay = false;
		}
		
		
		//Check phone number
		if (!empty($phone_number) && !preg_match('/^\d{3}-\d{3}-\d{4}$/', $phone_number)) {
			$error_message = "Please enter a valid phone number (e.g., 123-456-7890) or leave it blank.";
			$okay = false;
		}
		
		//Check name 
		if (empty($name)) {
			$error_message = "Please enter a name.";
			$okay = false;
		} 
		
		
		//Check address 
		if (empty($address)) {
			$error_message = "Please enter a name.";
			$okay = false;
		} 
		
		
	// If all validations passed, we can then insert into the EducationHandler page
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO education (name, email, phone_number, address, comments) 
						VALUES (?, ?, ?, ?,?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("sssss", $name, $email, $phone_number,$address, $comments);

				$stmt->execute(); // Execute the statement
				
				
				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "Education Info Request submitted successfully!";
					// Clear the form fields on success
					$name = '';
					$email = '';
					$phone_number = '';
					$address = '';
					$comments = '';
				} 
				
				else {
					$error_message = "Failed to submit your Education form.";
					}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				$error_message = "An unexpected error occurred: " . htmlspecialchars($e->getMessage());
			}
		}
	echo '<div class="result-block">';
	echo '<br><p>Below is 
	the recorded information:<b></p>';
	'/n';
	echo '<b>Name: </b>'.$name.'<br /><hr />';
	echo '<b>Address: </b>'.$address.'<br /><hr />';
	echo "Email: \n".$email.'<br /><hr />';
	echo "Phone#: ".$phone_number.'<br /><hr />';
	
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if the dropdown value is set
    if (isset($_POST['item'])) {
        // Retrieve the selected value
        $selected_value = $_POST['item'];
        // Display the selected value
        echo "You selected: " . htmlspecialchars($selected_value); } 
		
		else {echo "No option selected.";}
}
	
	echo '<br><hr />';
	//Check Comments
	
	
	echo "Comments: ".$comments.'<br /><hr />';
	
echo '<h2>Thank you for your your information.</h2><br />';
echo '<p>If you have any questions or concerns, please contact the person below:</p>';
	
echo '</div>';

?>
<div class="button-row">
	<a href="/madisoncc/modules/education/Education.php" class="button-link">Close</a>
</div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Tag Example</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        } 
        .footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px 20px;
            position: relative;
        }
        .footer a {
            color: #00aaff;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
		.education-page,
		.education-page p,
		.education-page b,
		.education-page h2 {
			color: white;
		}
    </style>
</head>
<body>
	<header class="education-page" style="text-align:center">
		<p>Gerald Gridiron<br> gerald.gridiron@trojans.dsu.edu<br><b>Phone#:</b>661-123-4567</p>
	</header>

	<main class="education-page" style="text-align:center">
		<h2>About Us</h2>
		<h2>"Acheive Academic Excellence"</h2>
	</main>

    <!-- Footer Section -->
    <footer class="footer">
        <p>&copy; 2025 All Rights Reserved.</p>
        <p>
            <a href="/privacy-policy.html">Privacy Policy</a> | 
            <a href="/terms-of-service.html">Terms of Service</a>
        </p>
        <p>
            Follow us: 
            <a href="https://www.facebook.com" target="_blank">Facebook</a> | 
            <a href="https://www.twitter.com" target="_blank">Twitter</a> | 
            <a href="https://www.instagram.com" target="_blank">Instagram</a>
        </p>
    </footer>
	<!-- Footer of the page. -->


</body>
</html>
	
	
