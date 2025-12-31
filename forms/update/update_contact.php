<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	
	$contact_id = $_POST['contact_id'] ?? '';
	$contact_category = '';
	$name = '';
	$address1 = '';
	$address2 = '';
	$phone_number = '';
	$email = '';
	
	$data_fetched = false;

	// Handle fetching contact data when contact_id is submitted
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_contact'])) {
		if (empty($contact_id)) {
			$error_message = "Please enter a contact ID.";
		} else {
			try {
				$sql = "SELECT contact_category, name, address1, address2, phone_number, email 
						FROM contacts WHERE contact_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("i", $contact_id);
				$stmt->execute();
				$result = $stmt->get_result();

				if ($result->num_rows === 0) {
					$error_message = "No contact found with the provided ID.";
					$contact_category = '';
					$name = '';
					$address1 = '';
					$address2 = '';
					$phone_number = '';
					$email = '';
				} else {
					$contact = $result->fetch_assoc();
					$contact_category = $contact['contact_category'];
					$name = $contact['name'];
					$address1 = $contact['address1'];
					$address2 = $contact['address2'];
					$phone_number = $contact['phone_number'];
					$email = $contact['email'];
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
    <title>Fetch Contact for Update</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
    <form action="" method="post" class="view-form">
        <h1 class="form-title">Update Contact</h1>
		
        <div>
            <label for="contact_id">Contact ID:</label>
            <input type="number" id="contact_id" name="contact_id" value="<?= htmlspecialchars($contact_id) ?>" required>
			<div class="button-row">
				<button type="submit" name="fetch_contact" value="1" class="button-link">Fetch Contact</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
			</div>	
        </div>
		
        <?php if ($error_message): ?>
            <span class="error-message"><?= htmlspecialchars($error_message) ?></span>
        <?php endif; ?>
    </form>

    <?php if ($data_fetched): ?>
		<form action="../../handlers/handle_update_contact.php" method="post" class="view-form" onsubmit="return validateContact(this)">

            <input type="hidden" name="contact_id" value="<?= htmlspecialchars($contact_id) ?>">
			
            <div>
                <label for="contact_category">Category:</label>
                <select id="contact_category" name="contact_category">
                    <option value="">-- Select a Category --</option>
                    <option value="Homepage" <?= $contact_category === 'Homepage' ? 'selected' : '' ?>>Homepage</option>
                    <option value="Library" <?= $contact_category === 'Library' ? 'selected' : '' ?>>Library</option>
                    <option value="Education" <?= $contact_category === 'Education' ? 'selected' : '' ?>>Education</option>
                    <option value="Humanitarian" <?= $contact_category === 'Humanitarian' ? 'selected' : '' ?>>Humanitarian</option>
                </select>
            </div>
			
            <div>
                <label for="name">Contact Name:</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>">
            </div>
			
            <div>
                <label for="address1">Street:</label>
                <input type="text" id="address1" name="address1" value="<?= htmlspecialchars($address1) ?>">
            </div>
			
            <div>
                <label for="address2">City State, Zipcode:</label>
                <input type="text" id="address2" name="address2" value="<?= htmlspecialchars($address2) ?>">
            </div>
			
            <div>
                <label for="phone_number">Phone Number (include dashes):</label>
                <input type="tel" id="phone_number" name="phone_number" pattern="^\d{3}-\d{3}-\d{4}$" placeholder="123-456-7890" 
                       value="<?= htmlspecialchars($phone_number) ?>">
            </div>
			
            <div>
                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
            </div>
			
			<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>
			
            <div class="button-row">
                <button type="submit" name="update_contact" value="1" class="button-link">Submit</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
            </div>
        </form>
    <?php endif; ?>
</body>
</html>
