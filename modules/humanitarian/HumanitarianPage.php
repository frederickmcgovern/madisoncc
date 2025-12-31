<html>

	<head>
		<title> Madison Humanitarian Resources </title>
		<!-- Common external CSS -->
		<link rel="stylesheet" href="/madisoncc/styles/style.css">
	</head>
	
	<body class="humanitarian-page">
		<!-- Common Header -->
		<?php
			$pageTitle = "Madison Humanitarian Resources";
			$pageHeading = "Madison SD Humanitarian Page";
			$noticeMessage = false;
			$showLogin = false;
			
			include __DIR__ . '/../../includes/header.php';
		?>
		<p class="top-image">
		<img src="/madisoncc/images/humanitarian/madisonLogo.png" alt="Madison logo" style="float:left; width:300px; height:100px; padding-bottom: 50px;">
		<br>
		
		<!-- Site links direct you to different locations within the site -->
		<a href="#information" style="color:white; float:right; padding:10px;">Information</a>
		<a href="#testimonials" style="color:white; float:right; padding:10px;">Testimonials  </a>
		<a href="#resources" style="color:white; float:right; padding:10px;">Resources  </a>
		<a href="#aboutUs" style="color:white; float:right; padding:10px;">About us  </a>
		</p>
		
		<!-- Main picture -->
		<img src="/madisoncc/images/humanitarian/humanitarian-group.jpg" alt="group holding hands" style=" float:center; padding-left: 250px; padding-bottom: 5px;">
		
		<!-- Main page -->
		<td>
			<table border="1", style="background-color: #dce8f2; border: 2px solid black; padding: 3px; border-collapse:collapse;">
			<tr>
				<th>
				<h2 id="aboutUs" class="titleinfo">ABOUT US</h2>
				
				<p class="subtitleinfo">Welcome</p>
				<p class="textinfo">Welcome to our Humanitarian Page, where our team is dedicated to making a lasting impact by addressing the
					pressing needs of our communities and beyond. Our mission is to foster compassion, provide critical
					resources, and create opportunities for individuals to come together and support one another. Through our
					efforts in blood donations, food donations, and volunteering, we aim to make a tangible difference in the lives
					of those who need it the most. </p>
				<p class="subtitleinfo">Our Mission</p>
				<p class="textinfo">We believe in the power of people coming together to uplift one another. Whether it's donating blood to save
					lives, providing food to those facing hunger, or offering your time and skills as a volunteer, every act of kindness
					helps create a stronger, more compassionate world. </p>
				<p class="subtitleinfo">Join Our Team</p>
				<p class="textinfo">There are many ways you can help, whether it's through financial contributions, blood or food donations, or by
					volunteering your time. We believe that every effort, big or small, has the power to create a ripple effect of
					kindness that transforms lives. Together, we can build a future fil led with compassion, hope, and a shared
					sense of responsibility for one another. Join us in making the world a better place, one donation at a time. </p>
				</th>			
			</tr>
			
			<tr>
				<th>
				<h2 id="resources" class="titleinfo">Resources</h2>
				
				<!-- Scrolling images -->
				<div class="carousel-wrapper" style="background-color: #dce8f2; position: relative;">
					<div class="carousel-track">
						<div class="carousel-slide"><img src="/madisoncc/images/humanitarian/blood1.jpg" alt="Slide 1"></div>
						<div class="carousel-slide"><img src="/madisoncc/images/humanitarian/food1.jpg" alt="Slide 2"></div>
						<div class="carousel-slide"><img src="/madisoncc/images/humanitarian/volunteer1.jpg" alt="Slide 3"></div>
						<div class="carousel-slide"><img src="/madisoncc/images/humanitarian/blood3.jpg" alt="Slide 4"></div>
						<div class="carousel-slide"><img src="/madisoncc/images/humanitarian/food3.jpg" alt="Slide 5"></div>
						<div class="carousel-slide"><img src="/madisoncc/images/humanitarian/volunteer3.jpg" alt="Slide 6"></div>
						<div class="carousel-slide"><img src="/madisoncc/images/humanitarian/blood4.png" alt="Slide 6"></div>
					</div>
				</div>
				<br>
	
				</th>			
			</tr>
			<tr>
				<th>
				<p class="subtitleinfo">Blood Donations</p>
				<a href="https://www.lifesouth.org/find-a-blood-drive/" target="_blank">
				<p class="textinfo"><img src="/madisoncc/images/humanitarian/blood2.jpg" alt="blood donation image" style="float:left; width:100px; height:100px">
				</a>
					Donating blood is a simple yet life-saving act that can make a world of difference for
					someone in need. Each donation has the potential to save multiple lives, offering critical
					support to patients undergoing surgeries, battling illnesses, or recovering from
					emergencies. Your donation can be the lifeline someone desperately needs—every drop
					truly matters. <br>
					<!-- List of upcoming blood drives -->
					<a href="/madisoncc/modules/humanitarian/display/humanitarian_event.php">
					<span style="font-style:italic;">Upcoming blood drives</span> </a>
				</p>
				</br>
				<br>
				<p class="subtitleinfo">Food Donations</p>
				<a href="https://foodpantries.org/ci/sd-madison" target="_blank">
				<p class="textinfo"><img src="/madisoncc/images/humanitarian/food2.png" alt="food donation image" style="float:left; width:100px; height:100px">
				</a>
					Donating food is a powerful way to fight hunger and provide nourishment to those in
					need. Your contributions help ensure that families and individuals have access to
					nutritious meals, making a tangible impact in the fight against food insecurity. Every can,
					box, or bag donated brings hope and relief to someone facing hardship. <br>
					<span style="font-style:italic;">Food Donations: Open every day from 9am – 5pm</span>
				</p>
				</br>
				<br>
				<p class="subtitleinfo">Volunteer</p>
				<a href="https://www.americantowns.com/madison-sd/volunteer-organizations/" target="_blank">
				<p class="textinfo"><img src="/madisoncc/images/humanitarian/volunteer2.png" alt="volunteer image" style="float:left; width:100px; height:100px">
				</a>
					Volunteering is an incredible way to give back to your community and make a real difference
					in the lives of others. Whether you’re offering your time, skills, or simply a helping hand,
					every volunteer effort helps create a stronger, more compassionate world. Your
					commitment to helping others can inspire positive change and build lasting connections. <br>
					<!-- Volunteer form -->
					<a href="/madisoncc/forms/public/volunteer.php">
					<span style="font-style:italic;"> Register to volunteer</span>
					</a>
				</p>
				
				</br>
				
				<h2 id="testimonials" class="titleinfo">Testimonials</h2>
				<p class="testimonialinfo">"I’ve been donating blood for years, but it wasn’t until I realized how crucial my donations were that I truly
					understood their importance. Last year, I found out that a friend of mine had been in a car accident and needed
					a blood transfusion. Thanks to the generosity of donors like me, she’s alive today. The Madison Community
					Resources site made it easy for me to donate regularly and knowing that my blood might help someone else
					gives me peace of mind. It’s a small act that can save lives, and I’m proud to be a part of it." <br>
					<span style="font-weight:bold;"> - Sarah L.,</span> Regular Blood Donor
				</p>
				<p class="testimonialinfo">"I first started donating food when I saw a flyer from Madison Community Resources asking for non-perishable
					items to support families during the holiday season. It opened my eyes to the ongoing need in my community.
					Since then, I’ve been collecting food for their food drives, and it’s amazing to see the direct impact we have.
					Every time I drop off my donations, I know that it’s going to someone who truly needs it. Together, we can make
					sure no one has to go to bed hungry." <br>
					<span style="font-weight:bold; text-align:right;"> - James P.,</span> Food Donor & Volunteer
				</p>
				<p class="testimonialinfo">"Volunteering for my community has been one of the most rewarding experiences of my life. From helping with
					local food banks to organizing local blood donation sites, I’ve been able to contribute my time and skills to
					support people in need. The team here is incredible, and the opportunities are endless. It’s been humbling to see
					how much of a difference we can make when we work together. I encourage anyone looking to give back to get
					involved—you won’t regret it!" <br>
					<span style="font-weight:bold;"> - Emily T.,</span> Volunteer Coordinator
				</p>
				
				<h2 id="information" class="titleinfo">Information</h2>
				
				
				<p style="text-align:right; color: float:right; font-size:14px; font-weight:normal; padding:1px;">
					<!-- Common Footer -->
					<?php
						$contactCategory = 'Humanitarian';
						include __DIR__ . '/../../includes/footer.php';
					?>
				</p>				
			</tr>	
		</td>	
	</body>
</html>