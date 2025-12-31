<!DOCTYPE html>
<?php
	
	$user = 'root';
	$password = '';
	$database = 'madisoncc';
	$servername='localhost:3306';
	$mysqli = new mysqli($servername, $user, $password, $database);
	if ($mysqli->connect_error) {
		die('Connect Error (' .
		$mysqli->connect_errno . ') '.
		$mysqli->connect_error);
	}
	$sql = " SELECT * FROM events WHERE category='Library' AND date >= CURDATE() ORDER BY date ASC LIMIT 4";
	$result = $mysqli->query($sql);
	$mysqli->close();
?>
<html lang="en">
	<script>
		function libraryCatalog(){
			window.open("/../madisoncc/modules/library/display/library_catalog_version3.php");
		}
		function libbyApp(){
			window.open("https://libbyapp.com/interview/welcome#doYouHaveACard");
		}
		function libraryCard(){
			window.open("/../madisoncc/modules/library/forms/library_card_request.php");
		}
		function bookMobile(){
			window.open("/../madisoncc/modules/library/display/library_book_mobile.php");
		}
		function mplFriends(){
			window.open("https://www.friendsofthemadisonpubliclibrary.com/");
		}
		function bookClubs(){
			window.open("/../madisoncc/modules/library/display/library_book_clubs.php");
		}
		function libraryResources(){
			window.open("https://library.sd.gov/LIB/ERD/complete.aspx");
		}
	</script>
	<head>
		<meta charset="UTF-8">
		<title>Madison Public Library</title>
		<link rel="stylesheet" href="/madisoncc/styles/style.css">
	</head>
	
	<body class="library-page">
		<!-- Header with site navigation -->
		<header class="main-header">
			<div class="logo">
				<img src="/madisoncc/images/shared/libraryLogo.jpg" alt="libraryLogo" />
			</div>
			<h2>Madison Public Library</h2>
			<div class="header-nav-wrapper"> <!-- Same CSS as main style sheet -->
				<nav class="header-nav">
				  <a href="/madisoncc/index.php">Home</a>
				  <a href="/madisoncc/modules/humanitarian/HumanitarianPage.php">Humanitarian</a>
				  <a href="/madisoncc/modules/library/library-home.php">Library</a>
				  <a href="/madisoncc/modules/education/Education.php">Education</a>
				</nav>
			</div>
		</header>
	
	
	
		<!-- Home page body. -->
		<div class="split-container"> <!-- Like main-content -->
			<!-- First div is for left column. -->
			<!-- <div class="side"> Like left-column -->
			<div class="split-left">
				<Style>h3 {text-align: center}</Style>
				<h3>Hours</h3>
				<table class="center">
					<tr>
						<td>Monday</td>
						<td>9:00 am - 8:00pm</td>
					</tr>
					<tr>
						<td>Tuesday</td>
						<td>9:00 am - 8:00pm</td>
					</tr>
					<tr>
						<td>Wednesday</td>
						<td>9:00 am - 8:00pm</td>
					</tr>
					<tr>
						<td>Thursday</td>
						<td>9:00 am - 8:00pm</td>
					</tr>
					<tr>
						<td>Friday</td>
						<td>9:00 am - 5:00pm</td>
					</tr>
					<tr>
						<td>Saturday</td>
						<td>9:00 am - 5:00pm</td>
					</tr>
					<tr>
						<td>Sunday</td>
						<td>Closed</td>
					</tr>
				</table>
				<h3>Events at the Library</h3>
					<table class="center">
						<tr>
							<th>Name</th>
							<th>Date</th>
							<th>Time</th>							
						</tr>
						<?php 
							while($rows=$result->fetch_assoc())
							{
						?>
						<tr class="center">
							<td class="center"><?php echo $rows['name'];?></td>							
							<td class="center"><?php echo $rows['date'];?></td>
							<td class="center"><?php echo $rows['time'];?></td>
						</tr>
						<?php
							}
						?>
					</table>
				<p></p>
				<img class="board" src="/madisoncc/images/library/libraryBoard.jpeg" alt="libraryBoard" width="300" height="300">
			</div>
			
			
			<!-- Center / Main body of the home page -->
			<div class="split-right">
				<div class="btn-group" style="width:100%">
						<button onclick="libraryCatalog()" style="width:33.3%">Library Catalog</button>
						<button onclick="libbyApp()" style="width:33.3%">Get the Libby App</button>
						<button onclick="bookMobile()" style="width:33.3%">Book Mobile Schedule</button>
				</div>
				<div class="btn-group" style="width:100%">
						<button onclick="libraryCard()" style="width:25%">Apply for a Library Card</button></a>
						<button onclick="mplFriends()" style="width:25%">Friends of the Library</button>
						<button onclick="libraryResources()" style="width:25%">Library Resources</button>
						<button onclick="bookClubs()" style="width:25%">Book Clubs</button>
				</div>
				<div class="image-slideshow">
					<div>
						<img src="/madisoncc/images/library/BookClub.jpeg" alt="BookClub" width="1500px" height="700px">
					</div>
					<div>
						<img src="/madisoncc/images/library/notBooks.jpeg" alt="notBooks" width="1500px" height="700px">
					</div>
					<div>
						<img src="/madisoncc/images/library/libraryDRR.jpeg" alt="libraryDRR" width="1500px" height="700px">
					</div>
				</div>
				
			</div>
		</div>
		
		
		
		<!-- Footer of the page. -->
		<?php
			$contactCategory = 'Library';
			include_once(__DIR__ . '/../../includes/footer.php');
		?>
		
		
	</body>
</html>