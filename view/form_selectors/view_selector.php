<?php
	// Include session check logic (username + role access)
	require_once(__DIR__ . '/../../includes/session_check.php');


	// Get the list of resources assigned to the role
	if (isset($_SESSION['resources'])) {
		$resources = $_SESSION['resources'];
	} else {
		$resources = array();
	}

	// Get a list of views available to the Admin
	$adminOnlyViews = array(
		'view_book_recommendations_summary'     => 'Book Recommendations (Admin)',
		'view_contacts_summary'                 => 'Contacts (Admin)',
		'view_education_info_request_summary'   => 'Education Info Requests (Admin)',
		'view_events_summary'                   => 'Events (Admin)',
		'view_featured_articles_summary'        => 'Featured Articles (Admin)',
		'view_library_card_requests_summary'    => 'Library Card Requests (Admin)',
		'view_library_catalog_summary'          => 'Library Catalog (Admin)',
		'view_notices_summary'                  => 'Notices (Admin)',
		'view_resources_summary'                => 'Resources (Admin)',
		'view_roles_summary' 					=> 'Roles (Admin)',
		'view_users_summary'                    => 'Users (Admin)',
		'view_user_with_resource'               => 'Users Resource Map (Admin)',
		'view_user_with_role'                   => 'Users Role Map (Admin)',
		'view_volunteers_summary'               => 'Volunteers (Admin)'
	);

	// Get a list of views available to each resource
	$roleViews = array(
		'Homepage'     => array(
			'view_active_events'                  => 'Active Events',
			'view_active_featured_articles'       => 'Active Featured Articles',
			'view_active_notices'                 => 'Active Notices',
			'view_active_volunteers'              => 'Active Volunteers',
			'view_events_homepage'                => 'Events (Homepage)',
			'view_featured_articles_homepage'     => 'Featured Articles (Homepage)',
			'view_notices_homepage'               => 'Notices (Homepage)'
		),
		'Humanitarian' => array(
			'view_active_events'                  => 'Active Events',
			'view_active_featured_articles'       => 'Active Featured Articles',
			'view_active_notices'                 => 'Active Notices',
			'view_active_volunteers'              => 'Active Volunteers',
			'view_events_blood_donation'          => 'Events (Blood Donation)'
		),
		'Education'    => array(
			'view_active_events'                  => 'Active Events',
			'view_active_featured_articles'       => 'Active Featured Articles',
			'view_active_notices'                 => 'Active Notices',
		    'view_education_info_request_summary' => 'Education Info Requests (Admin)'
		),
		'Library'      => array(
			'view_active_book_recommendations'    => 'Active Book Recommendations',
			'view_active_events'                  => 'Active Events',
			'view_active_featured_articles'       => 'Active Featured Articles',
			'view_active_library_card_requests'   => 'Active Library Cards',
			'view_active_notices'                 => 'Active Notices',
			'view_events_bookmobile'              => 'Events (Bookmobile)',
			'view_events_library'                 => 'Events (Library)',
			'view_library_catalog_summary'        => 'Library Catalog'
		),
	);

	// Get a list of all views a the current user has access to based on user role
	$allowedViews = array();

	if ($role === 'Admin') {
		$allowedViews = $adminOnlyViews;
		foreach ($roleViews as $viewList) {
			$allowedViews += $viewList;
		}
	} else {
		foreach ($resources as $resource) {
			if (isset($roleViews[$resource])) {
				$allowedViews += $roleViews[$resource];
			}
		}
	}

	// Sort by label
	asort($allowedViews);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Select a View</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
	<form action="../../handlers/handle_view_data.php" method="get" class="view-form">
	    <h1 class="form-title">Select a View to Display</h1>
        <label for="view_name">Choose a view:</label>
		
        <select name="view_name" id="view_name" required>
            <option value="">Choose a view</option>
            <?php foreach ($allowedViews as $viewKey => $label): ?>
                <option value="<?= htmlspecialchars($viewKey) ?>">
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