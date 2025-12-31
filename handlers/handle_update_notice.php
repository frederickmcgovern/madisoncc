<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	// Form submission handling for updating notice
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_notice'])) {
		$notice_id = $_POST['notice_id'] ?? '';
		$message = $_POST['message'] ?? '';
		$start_date = $_POST['start_date'] ?? '';
		$end_date = $_POST['end_date'] ?? '';
		
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($notice_id)) {
			$error_message = "Notice ID is missing.";
			$okay = false;
		}
		
		if (empty($message)) {
			$error_message = "Please enter the notice message.";
			$okay = false;
		}
		
		if (empty($start_date)) {
			$error_message = "Please enter the start date.";
			$okay = false;
		}
		
		if (empty($end_date)) {
			$error_message = "Please enter the end date.";
			$okay = false;
		}

		if (!empty($start_date) && !empty($end_date)) {
			$start = strtotime($start_date);
			$end = strtotime($end_date);
			if ($end < $start) {
				$error_message = "End date cannot be before start date.";
				$okay = false;
			}
		}

		// If all validations passed, update the notice
		if ($okay) {
			try {
				require_once(__DIR__ . '/../config/DB_Connection.php');

				$sql = "UPDATE notices 
						SET message = ?, start_date = ?, end_date = ?, updated_at = CURRENT_TIMESTAMP, updated_by = ? 
						WHERE notice_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("sssii", $message, $start_date, $end_date, $user_id, $notice_id);

				$stmt->execute();

				if ($stmt->affected_rows > 0) {
					$success_message = "Notice updated successfully!";
				} else {
					$error_message = "No changes made or notice ID not found.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = '';
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "A notice with these dates already exists.";
				} else {
					$error_message = "An unexpected error occurred: " . htmlspecialchars($e->getMessage());
				}
			}
			$dbc->close();
		}
	} else {
		$error_message = "Invalid request.";
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Update Notice Result</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
	<div class="result-container">
		<h1 class="form-title">Update Notice Result</h1>

		<?php require_once(__DIR__ . '/../includes/display_message.php'); ?>

		<div class="button-row">
			<a href="../forms/update/update_notice.php" class="button-link">Update Another Notice</a>
			<a href="../view/form_selectors/update_selector.php" class="button-link">Return to Update Selector</a>
		</div>
	</div>
</body>
</html>
