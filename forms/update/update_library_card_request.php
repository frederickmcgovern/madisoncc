<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables
	$success_message = '';
	$error_message = '';

	$request_id = $_POST['request_id'] ?? '';
	$full_name = '';
	$email = '';
	$phone_number = '';
	$address = '';
	$is_active = '';
	
	$data_fetched = false;

	// Handle fetching event data when request_id is submitted
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_request'])) {
		if (empty($request_id)) {
			$error_message = "Please enter the request ID.";
		} else {
			try {
				require_once(__DIR__ . '/../../config/DB_Connection.php');

				$sql = "SELECT full_name, email, phone_number, address, is_active
						FROM library_card_requests
						WHERE request_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("i", $request_id);
				$stmt->execute();
				$result = $stmt->get_result();

				if ($result->num_rows === 0) {
					$error_message = "No request found with that ID.";
				} else {
					$row = $result->fetch_assoc();
					$full_name = $row['full_name'];
					$email = $row['email'];
					$phone_number = $row['phone_number'];
					$address = $row['address'];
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
	<title>Update Library Card Request</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form">
		<h1 class="form-title">Update Library Card Request</h1>

		<div>
			<label for="request_id">Request ID:</label>
			<input type="number" id="request_id" name="request_id" value="<?= htmlspecialchars($request_id) ?>" required>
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
	<form action="../../handlers/handle_update_library_card_request.php" method="post" class="view-form" onsubmit="return validateLibraryCard(this)">
		<input type="hidden" name="request_id" value="<?= htmlspecialchars($request_id) ?>">

		<div>
			<label for="full_name">Full Name:</label>
			<input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($full_name) ?>" required>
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
			<input type="text" id="address" name="address" value="<?= htmlspecialchars($address) ?>" required>
		</div>

		<div>
			<label for="is_active">Active Request?</label>
			<select id="is_active" name="is_active" required>
				<option value="">-- Select --</option>
				<option value="1" <?= $is_active == 1 ? 'selected' : '' ?>>Yes</option>
				<option value="0" <?= $is_active == 0 ? 'selected' : '' ?>>No</option>
			</select>
		</div>

		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" name="update_library_card_request" value="1" class="button-link">Submit</button>
			<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
		</div>
	</form>
	<?php endif; ?>
</body>
</html>