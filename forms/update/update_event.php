<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	
	$event_id = $_POST['event_id'] ?? '';
	$name = '';
	$date = '';
	$time = '';
	$category = '';
	$location = '';
	$phone_number = '';
	
	$data_fetched = false;

	// Handle fetching event data when event_id is submitted
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_event'])) {
		if (empty($event_id)) {
			$error_message = "Please enter an event ID.";
		} else {
			try {
				$sql = "SELECT name, date, time, category, location, phone_number FROM events WHERE event_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("i", $event_id);
				$stmt->execute();
				$result = $stmt->get_result();

				if ($result->num_rows === 0) {
					$error_message = "No event found with the provided ID.";
				} else {
					$event = $result->fetch_assoc();
					$name = $event['name'];
					$date = $event['date'];
					$time = $event['time'];
					$category = $event['category'];
					$location = $event['location'];
					$phone_number = $event['phone_number'];
					$data_fetched = true;
				}
				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$error_message = "An unexpected error occurred: " . htmlspecialchars($e->getMessage());
			}
		}
		$dbc->close();
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Update Event</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form">
		<h1 class="form-title">Update Event</h1>
		
		<div>
			<label for="event_id">Event ID:</label>
			<input type="number" id="event_id" name="event_id" value="<?= htmlspecialchars($event_id) ?>" required>
			<div class="button-row">
				<button type="submit" name="fetch_event" value="1" class="button-link">Fetch Event</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
			</div>
		</div>
		
		<?php if ($error_message): ?>
			<span class="error-message"><?= htmlspecialchars($error_message) ?></span>
		<?php endif; ?>
	</form>

	<?php if ($data_fetched): ?>
		<form action="../../handlers/handle_update_event.php" method="post" class="view-form" onsubmit="return validateEvent(this)">
	
			<input type="hidden" name="event_id" value="<?= htmlspecialchars($event_id) ?>">
			
			<div>
				<label for="name">Event Name:</label>
				<input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>">
			</div>
			
			<div>
				<label for="date">Date:</label>
				<input type="date" id="date" name="date" value="<?= htmlspecialchars($date) ?>">
			</div>
			
			<div>
				<label for="time">Time:</label>
				<input type="time" id="time" name="time" value="<?= htmlspecialchars($time) ?>">
			</div>
			
			<div>
				<label for="category">Category:</label>
				<select id="category" name="category">
					<option value="">-- Select a Category --</option>
					<option value="Homepage" <?= $category === 'Homepage' ? 'selected' : '' ?>>Homepage</option>
					<option value="Library" <?= $category === 'Library' ? 'selected' : '' ?>>Library</option>
					<option value="Education" <?= $category === 'Education' ? 'selected' : '' ?>>Education</option>
					<option value="Humanitarian" <?= $category === 'Humanitarian' ? 'selected' : '' ?>>Humanitarian</option>
				</select>
			</div>
			
			<div>
				<label for="location">Location:</label>
				<input type="text" id="location" name="location" value="<?= htmlspecialchars($location) ?>">
			</div>
			
			<div>
				<label for="phone_number">Phone Number (optional):</label>
				<input type="tel" id="phone_number" name="phone_number" value="<?= htmlspecialchars($phone_number) ?>">
			</div>

			<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>
			
            <div class="button-row">
                <button type="submit" name="update_event" value="1" class="button-link">Submit</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
            </div>
		</form>
	<?php endif; ?>
</body>
</html>
