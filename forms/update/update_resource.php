<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables
	$success_message = '';
	$error_message = '';

	$resource_id = $_POST['resource_id'] ?? '';
	$resource_name = '';
	
	$data_fetched = false;

	// Handle fetching event data when resource_id is submitted
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_resource'])) {
		if (empty($resource_id)) {
			$error_message = "Please enter the resource ID.";
		} else {
			try {
				require_once(__DIR__ . '/../../config/DB_Connection.php');

				$sql = "SELECT resource_name FROM resources WHERE resource_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("i", $resource_id);
				$stmt->execute();
				$result = $stmt->get_result();

				if ($result->num_rows === 0) {
					$error_message = "No resource found with that ID.";
				} else {
					$row = $result->fetch_assoc();
					$resource_name = $row['resource_name'];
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
	<title>Update Resource</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
	<form action="" method="post" class="view-form">
		<h1 class="form-title">Update Resource</h1>

		<div>
			<label for="resource_id">Resource ID:</label>
			<input type="number" id="resource_id" name="resource_id" value="<?= htmlspecialchars($resource_id) ?>" required>
			<div class="button-row">
				<button type="submit" name="fetch_resource" value="1" class="button-link">Fetch Resource</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
			</div>
		</div>

		<?php if ($error_message): ?>
			<span class="error-message"><?= htmlspecialchars($error_message) ?></span>
		<?php endif; ?>
	</form>

	<?php if ($data_fetched): ?>
	<form action="../../handlers/handle_update_resource.php" method="post" class="view-form">
		<input type="hidden" name="resource_id" value="<?= htmlspecialchars($resource_id) ?>">

		<div>
			<label for="resource_name">Resource Name:</label>
			<input type="text" id="resource_name" name="resource_name" value="<?= htmlspecialchars($resource_name) ?>" required>
		</div>

		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" name="update_resource" value="1" class="button-link">Submit</button>
			<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
		</div>
	</form>
	<?php endif; ?>
</body>
</html>
