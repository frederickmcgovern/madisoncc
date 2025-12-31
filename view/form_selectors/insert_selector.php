<?php
	// Include session check logic (username + role access)
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Get the list of resources assigned to the role
	if (isset($_SESSION['resources'])) {
		$resources = $_SESSION['resources'];
	} else {
		$resources = array();
	}

	// List of tables that Admin has access to insert new records
	$adminOnlyTables = array(
		'insert_book_recommendation'     => 'Book Recommendations',
		'insert_contact'                 => 'Contacts',
		'insert_education_info_request'  => 'Education Info Requests',
		'insert_event'                   => 'Events',
		'insert_featured_article'        => 'Featured Articles',
		'insert_library_card_request'    => 'Library Card Requests',
		'insert_library_catalog'         => 'Library Catalog',
		'insert_notice'                  => 'Notices',
		'insert_resource'				 => 'Resources',
		'insert_role'                    => 'Role',
		'insert_user'                    => 'Users',
		'insert_user_resource'           => 'User Resource Map',
		'insert_user_role'               => 'User Role Map',
		'insert_volunteer'               => 'Volunteers'
	);

	// List of tables that various resources has access to insert new records
	$roleTables = array(
		'Homepage'     => array(
			'insert_event'                  => 'Events',
			'insert_featured_article'       => 'Featured Articles',
			'insert_notice'                 => 'Notices',
			'insert_volunteer'              => 'Volunteers'
		),
		'Humanitarian' => array(
			'insert_event'                  => 'Events',
			'insert_featured_article'       => 'Featured Articles',
			'insert_notice'                 => 'Notices',
			'insert_volunteer'              => 'Volunteers'
		),
		'Education'    => array(
			'insert_education_info_request' => 'Education Info Requests',
			'insert_event'               	=> 'Events',
			'insert_featured_article'		=> 'Featured Articles',
			'insert_notice'               	=> 'Notices'
		),
		'Library'      => array(
			'insert_book_recommendation'    => 'Book Recommendations',
			'insert_event'                  => 'Events',
			'insert_featured_article'       => 'Featured Articles',
			'insert_library_card_request'   => 'Library Card Requests',
			'insert_library_catalog'        => 'Library Catalog',
			'insert_notice'                 => 'Notices'
		),
	);

	// Get a list of all tables the current user has access to insert data into based on user role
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
	<title>Select Table to Insert Data</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script>
		function selectInsertForm() {
			const selection = document.getElementById('insert_target').value;
			if (selection) {
				window.location.href = `../../forms/insert/${selection}.php`;
			}
		}
	</script>
</head>
<body>
	<form onsubmit="event.preventDefault(); selectInsertForm();" class="view-form">
		<h1 class="form-title">Select a Table to Insert Into</h1>
		<label for="insert_target">Choose a table:</label>
		
		<select name="insert_target" id="insert_target" required>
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
