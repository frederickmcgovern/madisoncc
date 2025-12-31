<!doctype html>
<html>
	<head>
		<Title> Education </Title>
		<link rel="stylesheet" href="css/default_style.css">
		
		<Style>
		
		
		 /* Navigation Bar */
        nav {
            background-color: #003366;
            padding: 10px 20px;
        }

        /* Navigation Links */
        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center; /* Center the menu items */
            gap: 20px; /* Spacing between items */
        }

        nav ul li {
            display: inline;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            padding: 10px 15px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        nav ul li a:hover {
            background-color: #FFD700; /* Highlight on hover */
        }
		
		
       
       
    <!-- Background of header section -->
		
		h1 one {text-align:center}
		.top-section {
				background-image: url("/madisoncc/images/education/education.jpg");
				background-size: cover;
				
				}
		
		
				
		.mid-section {
		  padding: 20px; /* Add 20px padding inside the container */
		  border-radius: 8px; /* Optional: Round the corners */
		 background-color:#003366}
			
			 .flex-container {
            display: flex; /* Use Flexbox layout */
            justify-content: space-between; /* Space out items */
            align-items: center; /* Align items vertically */
            gap: 20px; /* Add spacing between the text and image */
        }

        .flex-container .text {
            flex: 1; /* Allow text to take up available space */
            font-size: 16px; /* Adjust text size */
			padding-left: 250px;
        }

        .flex-container img {
            width: 500px; /* Set the image size */
            height: auto; /* Maintain aspect ratio */
			 padding: 20px; /* Add 20px padding inside the border */
			  background-color: #f0f0f0; /* Optional: Add a background for the padding area */
			  padding-left: 300px
        }
		
		<!-- Pictures -->
		    /* Container for the pictures */
        .picture-container {
            display: flex; /* Use flexbox to align pictures side by side */
            justify-content: space-between; /* Add space between pictures */
            align-items: center; /* Center pictures vertically */
            flex-wrap: wrap; /* Wrap to the next line on smaller screens */
            gap: 10px; /* Add gap between pictures */
            margin: 20px;
        }

        /* Individual picture styling */
        .picture-container img {
            width: 200px; /* Fixed width */
            height: 150px; /* Fixed height */
            object-fit: cover; /* Keeps the image within the dimensions and crops excess */
            border-radius: 10px; /* Add rounded corners */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2); /* Add a shadow */
            transition: transform 0.3s ease; /* Add hover effect */
        }

        /* Hover effect */
        .picture-container img:hover {
            transform: scale(1.05); /* Slightly enlarge the image */
        }

        /* Responsive design: stack pictures on smaller screens */
        @media (max-width: 768px) {
            .picture-container img {
                width: 48%; /* Two pictures per row on smaller screens */
                height: auto; /* Adjust height proportionally */
            }
        }

        @media (max-width: 480px) {
            .picture-container img {
                width: 100%; /* One picture per row on very small screens */
                height: auto; /* Adjust height proportionally */
            }
        }
			
		
	
	<!-- /* General form container styling */ --!>
        body bottom{
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #003366;
			justify-content: center; /* Center horizontally */
			
        }
		
				
        .form-container {
            width: 100%;
            max-width: 400px;
            background: transparent;
            padding: 20px;
            text-align: center;
        }

        .form-container h2 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            background-color: transparent;
            border: none;
            border-bottom: 1px solid #003366;
            outline: none;
            transition: border-color 0.3s;
        }
			<!--Active form input text styles -->
        .form-group input:focus,
        .form-group select:focus {
            border-bottom: 4px solid #003366;
        }

        .submit-btn {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            font-weight: bold;
            color: #fff;
            background-color: #003366;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #0056b3;
        }
		
		
		
		<!--Slide show of words styles --!>
		
		 .bodymid {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f4f4f4;
				}
		
		 .slideshow-container {
            width: 100%;
            max-width: 1000px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .slide {
            display: none;
            font-size: 1.5rem;
            color: #333;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .active {
            display: block;
        }

        /* Fade-in animation */
        .fade {
            animation: fadeEffect 1s;
        }

        @keyframes fadeEffect {
            from { opacity: 0; }
            to { opacity: 1; }
        }
		
		
		
		
		<!-- Mid section of content side by side -->
		 .bodyside {
            font-family: Arial, sans-serif;  
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
			
            min-height: 100vh;      /* Full viewport height */
            background-color: orange;
        }

		.container {
			display: flex;
			justify-content: center;
			align-items: stretch;
			flex-wrap: wrap;
			gap: 20px;
			width: 100%;
			max-width: 1200px;
			margin: 0 auto;
		}

        .content-box {
            flex: 1; /* Equal width for all boxes */
            margin: 0 10px; /* Add spacing between boxes */
            padding: 20px;
            background-color: #fff;
            border: 2px solid #333;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .content-box h2 {
            margin-bottom: 10px;
            font-size: 1.5rem;
            color: #333;
        }

        .content-box p {
            font-size: 1rem;
            color: #666;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                flex-direction: column; /* Stack content vertically on smaller screens */
            }

            .content-box {
                margin: 10px 0; /* Add vertical spacing between boxes */
            }
        }
		
		
		<!--   Form Styles -->
		 bodybot2 {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        /* Main container for layout */
        .container2 {
            display: flex; /* Enable Flexbox */
            justify-content: space-between; /* Space between form and content */
            align-items: flex-start; /* Align items to the top */
            width: 100%; /* Full width of the page */
            max-width: 1200px; /* Limit maximum width */
            margin: 0 auto; /* Center the container horizontally */
            padding: 20px; /* Add padding around the container */
            gap: 20px; /* Space between the form and the content */
            box-sizing: border-box; /* Include padding in dimensions */
            background-color: #fff; /* White background for the container */
            border-radius: 8px; /* Optional: Rounded corners */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        /* Form styling */
        .form-container2 {
            flex: 1; /* Allow the form to take up 1 part of the space */
            padding: 20px; /* Add padding inside the form */
            background-color: #f9f9f9; /* Light background for the form */
            border: 1px solid #ddd; /* Border for the form */
            border-radius: 8px; /* Rounded corners */
            box-sizing: border-box;
        }

        .form-container2 h2 {
            margin-bottom: 10px;
            font-size: 1.5rem;
            color: #333;
        }

        .form-container2 label {
            display: block;
            margin-bottom: 5px;
            font-size: 1rem;
            color: #666;
        }

        .form-container2 input, .form-container textarea, .form-container button {
            width: 100%;
            margin-bottom: 15px;
            padding: 10px;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .form-container2 button {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .form-container2 button:hover {
            background-color: #0056b3;
        }

        /* Content styling */
        .content-container {
            flex: 1; /* Allow the content to take up 1 part of the space */
            padding: 20px; /* Add padding inside the content */
            box-sizing: border-box;
        }

        .content-container h2 {
            margin-bottom: 10px;
            font-size: 1.5rem;
            color: #333;
        }

        .content-container p {
            margin-bottom: 10px;
            font-size: 1rem;
            color: #666;
            line-height: 1.5; /* Improve readability */
        }

        /* Responsive Design: Stack form and content vertically on smaller screens */
        @media (max-width: 768px) {
            .container {
                flex-direction: column; /* Stack form and content */
            }

            .form-container2, .content-container {
                flex: none; /* Remove flex property */
                width: 100%; /* Full width for both sections */
            }
        } 
    </style>
		
		
		
    </style>
		
		
		
		</head>
		
		<div class="top-section">
		
			<Body>
		<h1 class="one" style="text-align:center; color:white">
		Welcome to Madison SD Education Services </h1>
		
		<nav>
			<ul>
				<li><a href="/madisoncc/index.php">Home</a></li>
				<li><a href="/madisoncc/modules/humanitarian/HumanitarianPage.php">Humanitarian</a></li>
				<li><a href="/madisoncc/modules/library/library-home.php">Library Services</a></li>
				<li><a href="/madisoncc/modules/education/Education.php">Education</a>		</li>
			</ul>
		</nav>
		
		<br> </br>
		
		<br> </br>
		
		
		</Body>
		<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
		<br>
		<br>
		<br>
		<br>
		<br>
		<br>
		<br><br>
			
			
		</div>
		
		
		<div class="bodymid">
		<div class="slideshow-container">
		
		<div class="slide fade">Gridstone Inc.</div>
		<div class="slide fade">Gridstone Inc leads the nation in increaseing compentency level in our youth K-12!</div>
        <div class="slide fade">Gridstone Inc wants your child to reach their highest potential!</div>
		<div class="slide fade">Valley Strong</div>
		<div class="slide fade">Valley Strong specialize in STEM. We have the solutions!</div>
		<div class="slide fade">Bison</div>
		<div class="slide fade">Bison tutors grades K-8 in Science subjects. We have the solutions!</div>
		<div class="slide fade">Fremont Inc.</div>
		<div class="slide fade">Fremont tutors grades 6-12 in English and Reading. Knowledge is power.</div>
		<div class="slide fade">Fremont, educational nonprofit of the month in December 2024 in Madison.</div>
        <div class="slide fade">Contact us for more information!</div>
		
		</div>
		
		</div>
		
		<script>
        let currentIndex = 0;
        const slides = document.querySelectorAll('.slide');

        function showSlides() {
            // Hide all slides
            slides.forEach(slide => slide.classList.remove('active'));

            // Increment index
            currentIndex = (currentIndex + 1) % slides.length;

            // Show the current slide
            slides[currentIndex].classList.add('active');
        }

        // Show the first slide initially
        slides[currentIndex].classList.add('active');

        // Change slides every 4 seconds
        setInterval(showSlides, 4000);
    </script>
		
		
		
		
		<div class="mid-section" style="display: flex; justify-content: center; align-items: center; gap: 40px; padding: 20px;">

			<!-- Left Side: Text Block -->
			<div style="text-align: center;">
				<h1><b style="color:white;">"Your future is our Mission"</b></h1>
				<h1 style="color:red;">Achieve</h1>
				<h1 style="color:gray;">Academic</h1>
				<h1 style="color:green;">Excellence</h1>
			</div>

			<!-- Right Side: Image Block -->
			<div style="text-align: center;">
				<img src="/madisoncc/images/education/edu2.jpeg" alt="Image 2" style="max-width: 400px; height: auto;">
			</div>

		</div>
		
		<br><br>
		<!-- Section for side by side content -->	
		<!-- Content Area 1 -->	
	<div class="container">
		<div class="content-box">
			<h2>Our Objective for Math</h2>
			<p>To help students build strong mathematical understanding and problem-solving skills, boost their confidence</p>
		</div>
		
		<!-- Content Area 2 -->
		<div class="content-box">
			<h2>Our Objective for English</h2>
			<p>To develop students' reading, writing speaking, and critical thinking skills through personalized English intervention.</p>
		</div>
		
		<!-- Content Area 3 -->
		<div class="content-box">
			<h2>Overall Outcome</h2>
			<p>They will gain greater confidence in expressing ideas both verbally and in writing. Students will strengthen their understanding of mathematical concepts and improve their problem-solving skills.</p>
		</div>
		<div class="content-box">
			<h2>Testimonial</h2>
			<p>My son enrolled into the Gridstone Inc program for mathematics. He's now performing on top of class in math.<br>***** Parks, 7th Grade son</p>
		</div>
	</div>
	
		
		
		
		
		
		
<!-- End of Side by side content -->	
		
		<br>
		<h1 style = "color: black; text-align: center;text:bold; margin: 40px 20px 60px 80px;">  Our vendors provide excellent service in Mathematics and English. Their 
		goal is to make sure your child's compentency is set for their grade level.</h1>
		
		<h1 style = "color: black; text-align: center;text:bold; margin: 40px 20px 60px 80px;"> We want our youth to become and remain Academically competitive</h1>
		
	
	

	 <!-- Picture Container -->
	<div style="width: 100%; display: flex; justify-content: center;">
		<div class="picture-container">
			<img src="/madisoncc/images/education/edu2.jpeg" alt="Picture 1">
			<img src="/madisoncc/images/education/edu3.jpeg" alt="Picture 2">
			<img src="/madisoncc/images/education/edu4.jpeg" alt="Picture 3">
			<img src="/madisoncc/images/education/edu5.jpeg" alt="Picture 5">
			<img src="/madisoncc/images/education/edu6.jpeg" alt="Picture 6">
			<img src="/madisoncc/images/education/edu7.jpeg" alt="Picture 7">
			<img src="/madisoncc/images/education/edu8.jpeg" alt="Picture 8">
		</div>
	</div>

	
		
	<!--Application Form -->
		 
		<body class="bodybot2">

    <div class="container2">
        
		
		<!-- Form Section --> 
		
        <div class="form-group">
            <h2 id="information">Fill out the information below so we can service <br>your educational needs </h2>
        <form action="forms/EdHandler.php" method="post">
            <!-- Full Name -->
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            </div>

            <!-- Email Address -->
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
			
			<!-- Number -->
            <div class="form-group">
                <label for="name">Number</label>
                <input type="text" id="num" name="num" placeholder="Enter your phone number" required>
            </div>
			
			<!-- Address -->
            <div class="form-group">
                <label for="name">Address</label>
                <input type="text" id="address" name="address" placeholder="Enter your address" required>
            </div>

            <!-- Dropdown Menu -->
            <div class="form-group">
                <label for="item">Select an Vendor</label>
                <select id="item" name="item" required>
                    <option value="" disabled selected>Select an option</option>
                    <option value="Gridstone Inc">Gridstone Inc</option>
                    <option value="Valley Strong">Valley Strong</option>
                    <option value="Bison">Bison</option>
                    <option value="Fremont Inc">Fremont Inc</option>
                </select>
            </div>
			
			
			
			
			<!-- Comments -->
            <div class="form-group">
                <label for="name">Comments</label>
                <input type="textarea" id="comments" name="comments" placeholder="Please lets us know if you have any additional questions" required>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn">Submit</button>
        </form>
        </div>

        <!-- Content Section -->
		
        <div class="content-container">
            <h2 style="text-align:center">About Our Services</h2>
            <p style="text-align:center">
                We offer a wide range of services to meet your educational needs.
            </p>
			
			<p style="text-align:center">
                Contact us today to learn more about how we can help your childe achieve success. 
                We are committed to providing high-quality service and building lasting relationships within our community.
            </p>
			
			 <header style="text-align:center">
        <p>Gerald Gridiron<br> gerald.gridiron@trojans.dsu.edu<br><b>Phone#:</b>661-123-4567</p>
        <p><br>Office Hours<br>Monday - Friday: 8am - 5pm<br>Email to schedule an appointment</p>
			<img src="/madisoncc/images/education/MadisonSDLogo.png" alt="Madison Logo">
			</header>
            
        </div>
    </div>

</body>
	
	</html>
	
	