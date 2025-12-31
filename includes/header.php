<?php

	// Changed to _DIR_ to resolve navigation issues
	require_once(__DIR__ . '/../config/DB_Connection.php');

	// Run query if Notice flag is set to see if there are any notices
	$noticeMessage = '';
	if (!empty($showNotice)) {
		$sql = "SELECT message
				FROM view_notices_homepage";

		if ($res = mysqli_query($dbc, $sql)) {
			if ($row = mysqli_fetch_assoc($res)) {
				$noticeMessage = $row['message'];
			}
			mysqli_free_result($res);
		}
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
	<header class="main-header">
		<!-- Display Logo and passed in Header title -->
		<div class="logo">
			<?php if (isset($contactCategory) && $contactCategory === 'Library'): ?>
				<img src="/madisoncc/images/shared/LibraryLogo.jpg" alt="City of Madison SD Library Logo" class="footer-logo-img">

			<?php else: ?>
				<img src="/madisoncc/images/shared/MadisonSDLogo.png" alt="City of Madison SD Logo">
			<?php endif; ?>
		</div>
		<div class="header-title">
			<h2><?= htmlspecialchars($pageHeading) ?></h2>
		</div>
		
		<!-- If Notice exists then display it -->
		<?php if ($noticeMessage): ?>
			<div class="header-notice">
				<?= htmlspecialchars($noticeMessage) ?>
			</div>
		<?php endif; ?>
		
		<!-- Display Nav Menu -->
		<div class="header-nav-wrapper">
			<nav class="header-nav">
				<a href="/madisoncc/index.php">Home</a>
				<a href="/madisoncc/modules/humanitarian/HumanitarianPage.php">Humanitarian</a>
				<a href="/madisoncc/modules/library/library-home.php">Library</a>
				<a href="/madisoncc/modules/education/Education.php">Education</a>
				<!-- Display Login  -->
				<?php if (!empty($showLogin)): ?>
					<a href="/madisoncc/login_index.php">Login</a>
				<?php endif; ?>
			</nav>
		</div>
	</header>
</body>
</html>