<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Login</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
	<form action="" method="POST">
		<h1 class="form-title">Login to Community Center</h1>
		
		<!-- Display error message if one occurs at login -->
		<?php
			if ($_SERVER['REQUEST_METHOD'] === 'POST') {
				if ($result === 'Invalid User.' || $result === 'DB error.') {
					echo "<p class='error-message' id='resultMessage'>" . $result . " Please try again.</p>";
				} else {
					echo $result;
				}
			}
		?>
		
		<div class="form-group">
			<label for="username" class="form-label">Username:</label>
			<input id="username" name="username" type="text" required>
		</div>
		
		<div class="form-group">
			<label for="password">Password:</label>
			<input id="password" name="password" type="password" required>
		</div>
		
		<div class="button-row centered">
			<button type="submit" name="submit" class="button-link">Login</button>
			<a href="/madisoncc/index.php" class="button-link">Close</a>
			<button type="reset" id="reset-button" class="button-link">Reset</button
		</div>

	</form>
	
	<!-- Javascript to remove error message when reset button clicked -->
	<script>
		document.getElementById('reset-button').addEventListener('click', function () {
			const resultElement = document.getElementById('resultMessage');
			if (resultElement) resultElement.remove();
		});
	</script>
</body>
</html>
