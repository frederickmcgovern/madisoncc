<!-- Display success or error message below the form -->
<?php if ($success_message): ?>
    <p class="success-message"><?= $success_message ?></p>
<?php elseif ($error_message): ?>
    <p class="error-message"><?= $error_message ?></p>
<?php endif; ?>
<div class="button-row">
	<button type="submit" class="button-link">Submit</button>
	<a href="/madisoncc/index.php" class="button-link">Close</a>
</div>