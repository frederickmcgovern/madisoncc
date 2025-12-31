<!-- Display success or error message below the form -->
<?php if ($success_message): ?>
    <p class="success-message"><?= $success_message ?></p>
<?php elseif ($error_message): ?>
    <p class="error-message"><?= $error_message ?></p>
<?php endif; ?>
<script>
	function closeTab(){
		window.close();
	}
</script>
<div class="button-row">
	<a href="/madisoncc/modules/library/library-home.php" class="button-link" onclick="closeTab()">Close</a>
</div>