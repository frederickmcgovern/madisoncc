<?php
	// Include session check logic (username + role access)
	require_once(__DIR__ . '/../../includes/session_check.php');


	// Get the list of resources assigned to the role
	if (isset($_SESSION['resources'])) {
		$resources = $_SESSION['resources'];
	} else {
		$resources = array();
	}

	// List of tables that Admin has access to update records on
	$adminOnlyTables = array(
		'update_book_recommendation'        => 'Book Recommendations',
		'update_contact'   		            => 'Contacts',
		'update_education_info_request'     => 'Education Info Requests',
		'update_event'   		            => 'Events',
		'update_featured_article'           => 'Featured Articles',
		'update_library_card_request'       => 'Library Card Requests',
		'update_library_catalog'            => 'Library Catalog',
		'update_notice'                     => 'Notices',
		'update_password_admin'             => 'Password',
		'update_resource'                   => 'Resources',
		'update_role'                       => 'Roles',
		'update_user'                       => 'Users',
		'update_user_resource'              => 'User Resoruces',
		'update_user_role'                  => 'User Roles',
		'update_volunteer'                  => 'Volunteers'
	);

	// List of tables that various resources has access to update data
	$roleTables = array(
		'Homepage' => array(
			'update_event'   		        => 'Events',
			'update_featured_article'       => 'Featured Articles',
		    'update_notice'                 => 'Notices',
			'update_password'               => 'Password',
			'update_volunteer'              => 'Volunteers'
		),
		'Humanitarian' => array(
			'update_event'   		        => 'Events',
			'update_featured_article'       => 'Featured Articles',
		    'update_notice'                 => 'Notices',
			'update_password'               => 'Password',
			'update_volunteer'              => 'Volunteers'
		),
		'Education' => array(
			'update_education_info_request' => 'Education Info Requests',
			'update_event'   		        => 'Events',
			'update_featured_article'       => 'Featured Articles',
			'update_notice'                 => 'Notices',
			'update_password'               => 'Password',
			'update_volunteer'              => 'Volunteers'
		),
		'Library' => array(
			'update_book_recommendation'    => 'Book Recommendations',
			'update_event'   		        => 'Events',
			'update_featured_article'       => 'Featured Articles',
			'update_library_card_request'   => 'Library Card Requests',
			'update_library_catalog'        => 'Library Catalog',
			'update_notice'                 => 'Notices',
			'update_password'     		    => 'Password',
			'update_volunteer'              => 'Volunteers'
		),
	);

	// Get a list of all tables the current user has access to update data based on user role
	$allowedTables = array();

	if ($role === 'Admin') {
		$allowedTables = $adminOnlyTables;
	} else {
		foreach ($resources as $resource) {
			if (isset($roleTables[$resource])) {
				$allowedTables += $roleTables[$resource];
			}
		}
	}

	asort($allowedTables);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Select Table to Update</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
	<!-- Javascript to open a specific php form based on selected table-->
	<script>
		function selectUpdateForm() {
			const selection = document.getElementById('update_target').value;
			if (selection) {
				window.location.href = `../../forms/update/${selection}.php`;
			}
		}
	</script>
</head>
<body>
	<!-- Select a table to update and execute function when user clicks submit button-->
	<form onsubmit="event.preventDefault(); selectUpdateForm();" class="view-form">
		<h1 class="form-title">Select a Table to Update</h1>
		<label for="update_target">Choose a table:</label>
		
		<select name="update_target" id="update_target" required>
			<option value="">Choose a table</option>
			<?php foreach ($allowedTables as $fileName => $label): ?>
				<option value="<?= htmlspecialchars($fileName) ?>">
					<?= htmlspecialchars($label) ?>
				</option>
			<?php endforeach; ?>
		</select>
		
        <div class="button-row">
            <button type="submit" class="button-link">Submit</button>
			<a href="../auth/afterLogin.php" class="button-link">Return to Action Menu</a>
        </div>
	</form>
</body>
</html>
