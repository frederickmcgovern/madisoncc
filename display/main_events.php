<?php
    // Changed to _DIR_ to resolve navigation issues
    require_once(__DIR__ . '/../config/DB_Connection.php');

    // Run query to see if there are any notices
    $sql = "SELECT event_name, description, date, time, location 
            FROM view_events_homepage"; 

	$events = [];
    if ($res = mysqli_query($dbc, $sql)) {
        while ($row = mysqli_fetch_assoc($res)) {
            $events[] = $row;
        }
        mysqli_free_result($res);
    }
?>
<section class="event-section">
    <h2>Upcoming Events</h2>
	
    <div class="event-list">
        <?php if (!empty($events)): ?>
		
            <?php foreach ($events as $event): ?>	
                <div class="event-item">
                    <p class="event-name"><?= htmlspecialchars($event['event_name']) ?></p>
                    <p class="event-description"><?= htmlspecialchars($event['description']) ?></p>
                    <p class="event-date-time"><?= htmlspecialchars($event['date']) . ' @ ' . htmlspecialchars($event['time']) ?></p>
                    <p class="event-location"><?= htmlspecialchars($event['location']) ?></p>
                </div>	
            <?php endforeach; ?>
			
        <?php else: ?>
            <p>No upcoming events available.</p>
        <?php endif; ?>
    </div>
</section>


