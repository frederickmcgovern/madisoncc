<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$event_name = $_POST['event_name'] ?? '';
	$description = $_POST['description'] ?? '';
	$date = $_POST['date'] ?? '';
	$time = $_POST['time'] ?? '';
	$category = $_POST['category'] ?? '';
	$location = $_POST['location'] ?? '';
	$phone_number = $_POST['phone_number'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($event_name)) {
			$error_message = "Please enter the event name.";
			$okay = false;
		}

		if (!empty($date) && !strtotime($date)) {
			$error_message = "Please enter a valid date.";
			$okay = false;
		}

		if (!empty($time) && !preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $time)) {
			$error_message = "Please enter a valid time (HH:MM in 24-hour format).";
			$okay = false;
		}

		if (empty($category)) {
			$error_message = "Please select a category.";
			$okay = false;
		}

		if (empty($location)) {
			$error_message = "Please enter the location.";
			$okay = false;
		}
		
		if (!empty($phone_number) && !preg_match('/^\d{3}-\d{3}-\d{4}$/', $phone_number)) {
			$error_message = "Please enter a valid phone number (e.g., 123-456-7890) or leave it blank.";
			$okay = false;
		}

		// If all validations passed, we can then insert the event
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO events (name, description, date, time, category, location, phone_number, created_by) 
						VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("sssssssi", $event_name, $description, $date, $time, $category, $location, $phone_number, $user_id);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "Event submitted successfully!";
					// Clear the form fields on success
					$event_name = '';
					$description = '';
					$date = '';
					$time = '';
					$category = '';
					$location = '';
					$phone_number = '';
				} else {
					$error_message = "Failed to insert the event.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "The event already exists.";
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
    <title>Insert New Event</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validateEvent(this)" novalidate>
        <h1 class="form-title">Insert New Event</h1>
		
        <div>
            <label for="event_name">Event Name:</label>
            <input type="text" id="event_name" name="event_name" value="<?= htmlspecialchars($event_name) ?>" required="required">
        </div>
		
        <div>
            <label for="description">Description:</label><br>
            <textarea id="description" name="description" rows="4" cols="50"><?= htmlspecialchars($description) ?></textarea>
        </div>
		
        <div>
            <label for="date">Date:</label>
            <input type="date" id="date" name="date" value="<?= htmlspecialchars($date) ?>" required="required">
        </div>
		
        <div>
            <label for="time">Time:</label>
            <input type="time" id="time" name="time" value="<?= htmlspecialchars($time) ?>" required="required">
        </div>
		
        <div>
            <label for="category">Category:</label>
            <select id="category" name="category" required="required">
                <option value="">-- Select a Category --</option>
                <option value="Homepage" <?= $category === 'Homepage' ? 'selected' : '' ?>>Homepage</option>
                <option value="Library" <?= $category === 'Library' ? 'selected' : '' ?>>Library</option>
                <option value="Education" <?= $category === 'Education' ? 'selected' : '' ?>>Education</option>
                <option value="Humanitarian" <?= $category === 'Humanitarian' ? 'selected' : '' ?>>Humanitarian</option>
            </select>
        </div>
		
        <div>
            <label for="location">Location:</label>
            <input type="text" id="location" name="location" value="<?= htmlspecialchars($location) ?>" required="required">
        </div>
		
	    <div>
			<label for="phone_number">Phone Number (include dashes):</label>
			<input type="tel" id="phone_number" name="phone_number" pattern="^\d{3}-\d{3}-\d{4}$" placeholder="123-456-7890" 
				   value="<?= htmlspecialchars($phone_number) ?>">
		</div>
		
		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" class="button-link">Submit</button>
			<a href="../../view/form_selectors/insert_selector.php" class="button-link">Return to Insert Menu</a>
		</div>
    </form>
</body>
</html>