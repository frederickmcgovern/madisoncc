<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>City of Madison Community Site</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
    <!-- Display Header -->
	<?php
		$pageTitle = "Madison SD Community Center";
		$pageHeading = "Madison SD Community Center";
		$showNotice = true;
		$showLogin = true;
		
		include __DIR__ . '/includes/header.php';
	?>

    <!-- Main Content -->
    <main class="main-content">
	
		<!-- Section for left controls -->
        <section class="left-column">
            <!-- Display the upcoming events -->
            <?php include __DIR__ . '/display/main_events.php'; ?>
        </section>
        
        <!-- Section for center controls -->
        <section class="center-column">
            <div class="carousel-wrapper">
                <div class="carousel-track">
                    <div class="carousel-slide"><img src="/madisoncc/images/home/carousel/image1.jpg" alt="Slide 1"></div>
                    <div class="carousel-slide"><img src="/madisoncc/images/home/carousel/image2.jpg" alt="Slide 2"></div>
                    <div class="carousel-slide"><img src="/madisoncc/images/home/carousel/image3.jpg" alt="Slide 3"></div>
                    <div class="carousel-slide"><img src="/madisoncc/images/home/carousel/image4.jpg" alt="Slide 4"></div>
                    <div class="carousel-slide"><img src="/madisoncc/images/home/carousel/image5.jpg" alt="Slide 5"></div>
                    <div class="carousel-slide"><img src="/madisoncc/images/home/carousel/image6.jpg" alt="Slide 6"></div>
                    <div class="carousel-slide"><img src="/madisoncc/images/home/carousel/image7.jpg" alt="Slide 7"></div>
                    <div class="carousel-slide"><img src="/madisoncc/images/home/carousel/image8.jpg" alt="Slide 8"></div>
                    <div class="carousel-slide"><img src="/madisoncc/images/home/carousel/image9.jpg" alt="Slide 9"></div>
                    <div class="carousel-slide"><img src="/madisoncc/images/home/carousel/image10.jpg" alt="Slide 10"></div>
                </div>
            </div>
			
            <!-- Mission Section -->
            <div class="mission">
                <h2>Our Mission</h2>
                <p>To foster a connected and informed community by promoting access to essential resources, events, and local services for 
				   all residents of Madison, South Dakota.</p>
            </div>

            <!-- History Section -->
            <div class="history">
                <h2>City History</h2>
                <p>Founded in the 1880s, Madison has grown into a vibrant community rooted in education and civic engagement. 
                   The Madison Public Library, established in 1905, and community services launched in the 1980s have long 
                   supported local needs. Today, our resources continue to serve the public with pride and purpose.</p>
            </div>
        </section>

        <!-- Section for right side controls -->
        <section class="right-column">
            <!-- Display the features articles -->
            <?php include __DIR__ . '/display/main_featured_articles.php'; ?>

            <!-- Put Social Media and Volunteer Next to each other-->
            <div class="social-volunteer-row">
                <!-- Social Media Section -->
                <section class="social-section">
                    <h2>Social Media</h2>
                    <div class="social-links">
                        <a href="https://www.facebook.com/p/Community-Center-Madison-SD-100063475302688/"><img src="/madisoncc/images/home/facebook_icon.png" alt="Facebook"></a> 
                        <a href="https://www.instagram.com/madisonsdcommunitycenter/"><img src="/madisoncc/images/home/instagram_icon.png" alt="Instagram"></a>
                    </div>
                </section>

                <!-- Volunteer Section -->
                <section class="volunteer-section">
                    <img src="https://www.kindpng.com/picc/m/789-7892706_volunteering-clipart-transparent-transparent-volunteer-clipart-hd-png.png" alt="Volunteering Clipart Transparent - Transparent Volunteer Clipart HD">
                    <div class="volunteer-button-container">
                        <a href="/madisoncc/forms/public/volunteer.php" class="button-link">Become a Volunteer</a>
                    </div>
                </section>
            </div>
        </section>
    </main>

    <!-- Display Footer -->
    <?php
		$contactCategory = 'Homepage';
		include __DIR__ . '/includes/footer.php';
	?>
</body>
</html>
