<?php
	// Include session check logic (username + role access)
	require_once(__DIR__ . '/../../includes/session_check.php');

    if ($role !== 'Admin') {
        echo "<p class='error-message'>Access denied. Only admins can upload SQL files.</p>";
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload SQL File</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data" class="view-form">
		<h1 class="form-title">Upload SQL File (Admin Only)</h1>
        <input type="hidden" name="MAX_FILE_SIZE" value="1000000" />
		
        <div>
            <label for="userfile">Select a .sql file:</label>
            <input type="file" name="userfile" id="userfile" accept=".sql" required />
        </div>
		
        <div class="button-row">
            <button type="submit" class="button-link">Upload File</button>
            <a href="../auth/afterLogin.php" class="button-link">Return to Action Menu</a>
        </div>
		
		<div class="message-block">
			<?php
			if ($_SERVER['REQUEST_METHOD'] === 'POST') {
				if ($_FILES['userfile']['error'] > 0) {
					echo '<p class="error-message">Upload error: ';
					switch ($_FILES['userfile']['error']) {
						case 1: echo  'File exceeded server limit.'; break;
						case 2: echo  'File exceeded browser limit.'; break;
						case 3: echo  'File only partially uploaded.'; break;
						case 4: echo  'No file uploaded.'; break;
						case 6: echo  'Missing temp directory.'; break;
						case 7: echo  'Failed to write file.'; break;
						default: echo 'Unknown error.'; break;
					}
					echo '</p>';
					exit;
				}

				$fileName = $_FILES['userfile']['name'];
				$fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
				if (strtolower($fileExt) !== 'sql') {
					echo '<p class="error-message">Invalid file type. Only .sql allowed.</p>';
					exit;
				}

				$uploadPath = __DIR__ . '/../../uploads/' . basename($fileName);

				if (!move_uploaded_file($_FILES['userfile']['tmp_name'], $uploadPath)) {
					echo '<p class="error-message">Failed to move uploaded file.</p>';
					exit;
				}

				echo "<p class='success-message'>File uploaded successfully.</p>";

				$sql = file_get_contents($uploadPath);
				try {
					if ($dbc->multi_query($sql)) {
						do {
							if ($result = $dbc->store_result()) {
								$result->free();
							}
						} while ($dbc->next_result());
						echo "<p class='success-message'>SQL file '<strong>" . htmlspecialchars($fileName) . "</strong>' executed successfully.</p>";
					} else {
						throw new Exception($dbc->error);
					}
				} catch (Exception $e) {
					echo "<p class='error-message'>SQL execution error: " . htmlspecialchars($e->getMessage()) . "</p>";
				}
			}
			?>
		</div>
	</form>
</body>

