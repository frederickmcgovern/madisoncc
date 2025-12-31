<?php
    // Changed to _DIR_ to resolve navigation issues
	require_once(__DIR__ . '/../config/DB_Connection.php');

    // Run query to see if there are any notices
    $sql = "SELECT title, content_url 
            FROM view_featured_articles_homepage";

    $articles = [];
    if ($res = mysqli_query($dbc, $sql)) {
        while ($row = mysqli_fetch_assoc($res)) {
            $articles[] = $row;
        }
        mysqli_free_result($res);
    }
?>
<section class="article-section">
    <h2>Popular Posts</h2>
	
    <div class="article-list">
        <?php if (!empty($articles)): ?>
		
            <?php foreach ($articles as $article): ?>
				<div class="article-item">
					<a href="<?= htmlspecialchars($article['content_url']) ?>" class="article-link">
						<?= htmlspecialchars(strip_tags($article['title'])) ?>
					</a>
				</div>
            <?php endforeach; ?>
			
        <?php else: ?>
            <p>No featured articles available.</p>
        <?php endif; ?>
    </div>
</section>