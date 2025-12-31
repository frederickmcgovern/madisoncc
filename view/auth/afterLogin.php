<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Select a View</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script>
		function handleAdminAction() {
			const selected = document.querySelector('input[name="admin_action"]:checked');
			if (!selected) return;

			const action = selected.value;

			switch (action) {
				case 'create':
					window.location.href = "/madisoncc/view/access/upload_sql.php";
					break;
				case 'drop':
					if (confirm("Are you sure you want to delete a table or view? This action cannot be undone.")) {
						window.location.href = "/madisoncc/view/access/upload_sql.php";
					}
					break;
				case 'view':
					window.location.href = "/madisoncc/view/form_selectors/view_selector.php";
					break;
				case 'insert':
					window.location.href = "/madisoncc/view/form_selectors/insert_selector.php";
					break;
				case 'update':
					window.location.href = "/madisoncc/view/form_selectors/update_selector.php";
					break;
			}
		}
	</script>
</head>
<body>
	<div class="dashboard">
		<form onsubmit="event.preventDefault(); handleAdminAction();" class="view-form">
			<?php
				echo '<h1 class="form-title">Welcome ' . htmlspecialchars($username) . '. Your role is ' . htmlspecialchars($role) . '.</h1>';
				echo '<h3 class="form-subtitle">' . htmlspecialchars($role) . ' Actions</h3>';
				
				$actions_by_role = [
					'Admin' => [
						'create' => 'Create a new database table or view',
						'drop'   => 'Delete an existing database table or view',
						'view'   => 'View data from an existing view',
						'insert' => 'Insert data into a table',
						'update' => 'Update data in a table'
					],
					'Editor' => [
						'view'   => 'View data from an existing view',
						'insert' => 'Insert data into a table',
						'update' => 'Update data in a table'
					],
					'Volunteer' => [
						'view'   => 'View data from an existing view'
					]
				];

				if (array_key_exists($role, $actions_by_role)) {
					foreach ($actions_by_role[$role] as $value => $label) {
						$required = $value === array_key_first($actions_by_role[$role]) ? 'required' : '';
						echo "<label><input type=\"radio\" name=\"admin_action\" value=\"$value\" $required> $label</label><br>";
					}
				} else {
					echo "<p style='color:gray;'>You do not have any actions assigned.</p>";
				}
			?>
			
			<div class="button-row">
				<?php if (array_key_exists($role, $actions_by_role)): ?>
					<button type="submit" class="button-link">Continue</button>
				<?php endif; ?>
				<a href="/madisoncc/login_index.php" class="button-link">Return to Login</a>
			</div>
		</form>
	</div>
</body>
</html>