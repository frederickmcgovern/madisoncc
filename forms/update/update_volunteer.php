<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	$volunteer_id = $_POST['volunteer_id'] ?? '';
	$name = '';
	$email = '';
	$phone_number = '';
	$availability = '';
	$preferred_contact_method = '';
	$comments = '';
	$is_active = '';

	$data_fetched = false;

	// Handle fetching data
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_volunteer'])) {
		if (empty($volunteer_id)) {
			$error_message = "Please enter the volunteer ID.";
		} else {
			try {
				$sql = "SELECT name, email, phone_number, availability, preferred_contact_method, comments, is_active
						FROM volunteers
						WHERE volunteer_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("i", $volunteer_id);
				$stmt->execute();
				$result = $stmt->get_result();

				if ($result->num_rows === 0) {
					$error_message = "No volunteer found with that ID.";
				} else {
					$row = $result->fetch_assoc();
					$name = $row['name'];
					$email = $row['email'];
					$phone_number = $row['phone_number'];
					$availability = $row['availability'];
					$preferred_contact_method = $row['preferred_contact_method'];
					$comments = $row['comments'];
					$is_active = $row['is_active'];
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
	<title>Update Volunteer</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form">
		<h1 class="form-title">Update Volunteer</h1>

		<div>
			<label for="volunteer_id">Volunteer ID:</label>
			<input type="number" id="volunteer_id" name="volunteer_id" value="<?= htmlspecialchars($volunteer_id) ?>" required>
			<div class="button-row">
				<button type="submit" name="fetch_volunteer" value="1" class="button-link">Fetch Volunteer</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
			</div>	
		</div>

		<?php if ($error_message): ?>
			<span class="error-message"><?= htmlspecialchars($error_message) ?></span>
		<?php endif; ?>
	</form>

	<?php if ($data_fetched): ?>
	<form action="../../handlers/handle_update_volunteers.php" method="post" class="view-form" onsubmit="return validateVolunteer(this)">
		<input type="hidden" name="volunteer_id" value="<?= htmlspecialchars($volunteer_id) ?>">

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
				<option value="">-- Select --</option>
				<option value="Phone" <?= $preferred_contact_method === 'Phone' ? 'selected' : '' ?>>Phone</option>
				<option value="Email" <?= $preferred_contact_method === 'Email' ? 'selected' : '' ?>>Email</option>
				<option value="Text" <?= $preferred_contact_method === 'Text' ? 'selected' : '' ?>>Text</option>
			</select>
		</div>

		<div>
			<label for="comments">Comments:</label>
			<input type="text" id="comments" name="comments" value="<?= htmlspecialchars($comments) ?>">
		</div>

		<div>
			<label for="is_active">Active?</label>
			<select id="is_active" name="is_active" required="required">
				<option value="">-- Select --</option>
				<option value="1" <?= $is_active === 1 || $is_active === '1' ? 'selected' : '' ?>>Yes</option>
				<option value="0" <?= $is_active === 0 || $is_active === '0' ? 'selected' : '' ?>>No</option>
			</select>
		</div>

		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" name="update_volunteer" value="1" class="button-link">Submit</button>
			<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
		</div>
	</form>
	<?php endif; ?>
</body>
</html>
