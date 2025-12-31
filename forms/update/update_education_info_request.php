<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	$edu_id = $_POST['edu_id'] ?? '';
	$name = '';
	$email = '';
	$phone_number = '';
	$address = '';
	$vendor = '';
	$comments = '';

	$data_fetched = false;

	// Handle fetching education info request data when edu_id is submitted
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_request'])) {
		if (empty($edu_id)) {
			$error_message = "Please enter the edu ID.";
		} else {
			try {
				$sql = "SELECT name, email, phone_number, address, vendor, comments 
						FROM education 
						WHERE edu_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("i", $edu_id);
				$stmt->execute();
				$result = $stmt->get_result();

				if ($result->num_rows === 0) {
					$error_message = "No request found with that ID.";
				} else {
					$row = $result->fetch_assoc();
					$name = $row['name'];
					$email = $row['email'];
					$phone_number = $row['phone_number'];
					$address = $row['address'];
					$vendor = $row['vendor'];
					$comments = $row['comments'];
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
	<title>Update Education Info Request</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form">
		<h1 class="form-title">Update Education Info Request</h1>

		<div>
			<label for="edu_id">Request ID:</label>
			<input type="number" id="edu_id" name="edu_id" value="<?= htmlspecialchars($edu_id) ?>" required>
			<div class="button-row">
				<button type="submit" name="fetch_request" value="1" class="button-link">Fetch Request</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
			</div>	
		</div>

		<?php if ($error_message): ?>
			<span class="error-message"><?= htmlspecialchars($error_message) ?></span>
		<?php endif; ?>
	</form>

	<?php if ($data_fetched): ?>
	<form action="../../handlers/handle_update_education_info_request.php" method="post" class="view-form" onsubmit="return validateEducationInfoRequest(this)">
		<input type="hidden" name="edu_id" value="<?= htmlspecialchars($edu_id) ?>">

		<div>
			<label for="name">Full Name:</label>
			<input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required="required">
		</div>

		<div>
			<label for="email">Email Address:</label>
			<input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
		</div>

		<div>
			<label for="phone_number">Phone Number (include dashes):</label>
			<input type="tel" id="phone_number" name="phone_number" pattern="^\d{3}-\d{3}-\d{4}$" placeholder="123-456-7890" 
				   value="<?= htmlspecialchars($phone_number) ?>">
		</div>

		<div>
			<label for="address">Address:</label>
			<input type="text" id="address" name="address" value="<?= htmlspecialchars($address) ?>" required="required">
		</div>

		<div>
			<label for="vendor">Select a Vendor</label>
			<select id="vendor" name="vendor" required>
				<option value="" disabled>Select an option</option>
				<option value="Gridstone Inc" <?= $vendor === 'Gridstone Inc' ? 'selected' : '' ?>>Gridstone Inc</option>
				<option value="Valley Strong" <?= $vendor === 'Valley Strong' ? 'selected' : '' ?>>Valley Strong</option>
				<option value="Bison" <?= $vendor === 'Bison' ? 'selected' : '' ?>>Bison</option>
				<option value="Fremont" <?= $vendor === 'Fremont' ? 'selected' : '' ?>>Fremont</option>
			</select>
		</div>

		<div>
			<label for="comments">Comments:</label>
			<input type="text" id="comments" name="comments" value="<?= htmlspecialchars($comments) ?>" required="required">
		</div>

		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" name="update_education_info_request" value="1" class="button-link">Submit</button>
			<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
		</div>
	</form>
	<?php endif; ?>
</body>
</html>
