<?php
	// Include database connection and date validation functions
	require_once(__DIR__ . '/../../config/DB_Connection.php');
	require_once(__DIR__ . '/../../includes/functions.php');


	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$name = $_POST['name'] ?? '';
	$email = $_POST['email'] ?? '';
	$phone_number = $_POST['phone_number'] ?? '';
	$availability = $_POST['availability'] ?? '';
	$preferred_contact_method = $_POST['preferred_contact_method'] ?? '';
	$comments = $_POST['comments'] ?? '';
	$month = $_POST['month'] ?? '';
	$day = $_POST['day'] ?? '';
	$year = $_POST['year'] ?? '';
	$is_active = 1;

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;

		// Complete all validation checks
		if (empty($name)) {
			$error_message = "Please enter your full name.";
			$okay = false;
		}

		if (empty($email)) {
			$error_message = "Please enter an email address.";
			$okay = false;
		} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$error_message = "Please enter a valid email address.";
			$okay = false;
		}

		if (!empty($phone_number) && !preg_match('/^\d{3}-\d{3}-\d{4}$/', $phone_number)) {
			$error_message = "Please enter a valid phone number (e.g., 123-456-7890) or leave it blank.";
			$okay = false;
		}

		if (empty($preferred_contact_method)) {
			$error_message = "Please select a preferred contact method.";
			$okay = false;
		} 
		
		if ($preferred_contact_method === 'Phone' && empty($phone_number)) {
			$error_message = "You selected Phone as your preferred contact method, but did not enter a phone number.";
			$okay = false;
		}

		// Validate birthdate
		if (empty($month) || empty($day) || empty($year)) {
			$error_message = "Please select your full birthdate (month, day, and year).";
			$okay = false;
		} else {
			$month = (int)$month;
			$day = (int)$day;
			$year = (int)$year;		
			// Validate date using isValidDate
			if (!isValidDate($month, $day, $year, $error_message)) {
				$okay = false;
			} else {
				// Check year and age
				$current_year = (int)date('Y');
				$current_month = (int)date('m');
				$current_day = (int)date('d');
				if ($year > $current_year || ($year == $current_year && ($month > $current_month || ($month == $current_month && $day > $current_day))))  {
					$error_message = "Birth year cannot be in the future.";
					$okay = false;
				} else {
					$age = $current_year - $year;
					if ($current_month < $month || ($current_month == $month && $current_day < $day)) {
						$age--;
					}
					if ($age < 16) {
						$error_message = "You must be at least 16 years old to volunteer.";
						$okay = false;
					}
				}
			}
		}

		// If all validations passed, we can then insert the volunteer
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO volunteers (name, email, phone_number, availability, preferred_contact_method, comments, is_active) 
						VALUES (?, ?, ?, ?, ?, ?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssssi", $name, $email, $phone_number, $availability, $preferred_contact_method, $comments, $is_active);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "Volunteer application submitted successfully!";
					// Clear the form fields on success
					$name = '';
					$email = '';
					$phone_number = '';
					$availability = '';
					$preferred_contact_method = '';
					$comments = '';
					$month = '';
					$day = '';
					$year = '';
				} else {
					$error_message = "Failed to submit the volunteer application.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "A volunteer application with this email already exists.";
				} else {
					$error_message = "An unexpected error occurred: " . htmlspecialchars($e->getMessage());
				}
			}
		}
		$dbc->close();
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Volunteer Registration</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/js/validation.js"></script>
</head>
<body>
    <?php if ($success_message): ?>
        <div class="view-form-small">
            <h1 class="form-title">Thank You!</h1>
            <p class="success-message">Thank you for registering as a volunteer! Someone will contact you shortly with further details.</p>
			<div class="button-row single-button-row">
				<a href="/madisoncc/index.php" class="button-link">Close</a>
			</div>
        </div>
    <?php else: ?>
		<form action="" method="post" class="view-form" onsubmit="return validateVolunteer(this)" novalidate>
            <h1 class="form-title">Volunteer Registration</h1>
            <div>
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required="required">
            </div>
            <div>
                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required="required">
            </div>
            <div>
                <label for="phone_number">Phone Number (include dashes):</label>
				<input type="tel" id="phone_number" name="phone_number" pattern="^\d{3}-\d{3}-\d{4}$" placeholder="123-456-7890" 
				       value="<?= htmlspecialchars($phone_number) ?>">
            </div>
            <div>
                <label for="availability">Availability:</label>
                <input type="text" id="availability" name="availability" value="<?= htmlspecialchars($availability) ?>">
            </div>
            <div>
                <label for="preferred_contact_method">Preferred Contact Method:</label>
                <select id="preferred_contact_method" name="preferred_contact_method" required="required">
                    <option value="">-- Select Contact Method --</option>
                    <option value="Phone" <?= $preferred_contact_method === 'Phone' ? 'selected' : '' ?>>Phone</option>
                    <option value="Email" <?= $preferred_contact_method === 'Email' ? 'selected' : '' ?>>Email</option>
                    <option value="Text" <?= $preferred_contact_method === 'Text' ? 'selected' : '' ?>>Text</option>
                </select>
            </div>
            <div>
                <label for="comments">Comments:</label><br>
                <textarea id="comments" name="comments" rows="4" cols="50"><?= htmlspecialchars($comments) ?></textarea>
            </div>
            <div>
                <label>Date of Birth (for age verification):</label><br>
                <span class="birthdate-field">
                    <label for="month">Month</label>
                    <select name="month" id="month" required="required">
                        <option value="">Month</option>
                        <option value="1" <?= $month === '1' ? 'selected' : '' ?>>January</option>
                        <option value="2" <?= $month === '2' ? 'selected' : '' ?>>February</option>
                        <option value="3" <?= $month === '3' ? 'selected' : '' ?>>March</option>
                        <option value="4" <?= $month === '4' ? 'selected' : '' ?>>April</option>
                        <option value="5" <?= $month === '5' ? 'selected' : '' ?>>May</option>
                        <option value="6" <?= $month === '6' ? 'selected' : '' ?>>June</option>
                        <option value="7" <?= $month === '7' ? 'selected' : '' ?>>July</option>
                        <option value="8" <?= $month === '8' ? 'selected' : '' ?>>August</option>
                        <option value="9" <?= $month === '9' ? 'selected' : '' ?>>September</option>
                        <option value="10" <?= $month === '10' ? 'selected' : '' ?>>October</option>
                        <option value="11" <?= $month === '11' ? 'selected' : '' ?>>November</option>
                        <option value="12" <?= $month === '12' ? 'selected' : '' ?>>December</option>
                    </select>
                </span>
                <span class="birthdate-field">
                    <label for="day">Day</label>
                    <select name="day" id="day" required="required">
                        <option value="">Day</option>
                        <?php
                            for ($i = 1; $i <= 31; $i++) {
                                echo "<option value=\"$i\" " . ($day === (string)$i ? 'selected' : '') . ">$i</option>\n";
                            }
                        ?>
                    </select>
                </span>
                <span class="birthdate-field">
                    <label for="year">Year</label>
                    <input type="text" name="year" id="year" placeholder="e.g., 1990" size="4" value="<?= htmlspecialchars($year) ?>" required="required">
                </span>
            </div>
			<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>
			<div class="button-row">
				<button type="submit" class="button-link">Submit</button>
				<a href="/madisoncc/index.php" class="button-link">Close</a>
			</div>
        </form>
    <?php endif; ?>
</body>
</html>