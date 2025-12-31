<?php
	class Model {
		public function getlogin()
		{
			if(isset($_POST['username']) && isset($_POST['password'])){				
				$username = $_POST['username'];
				$password = $_POST['password'];		
				
				require_once(__DIR__ . '/../config/DB_Connection.php');	
				
				$viewQuery1 = "SELECT u.user_id, u.username, u.password_hash, r.role_name
							  FROM users u
							  INNER JOIN user_roles ur ON u.user_id = ur.user_id
							  INNER JOIN roles r ON ur.role_id = r.role_id
							  WHERE u.username = '$username'";

				
				if ($result1 = mysqli_query($dbc, $viewQuery1)){				
					$row = mysqli_fetch_array($result1);		

					if ($row && password_verify($password, $row['password_hash'])) {
						// Start the session if the session isnt started
						if (session_status() === PHP_SESSION_NONE) {
							session_start();
						}
						
						// Set session variables 
						$_SESSION['user_id'] = $row['user_id'];
						$_SESSION['username'] = $row['username'];
						$_SESSION['role'] = $row['role_name'];
						
						
						// Set the resurce variables
						$resources = [];
						
						$viewQuery2 = "SELECT r.resource_name
									  FROM user_resources ur
									  INNER JOIN resources r
									  ON ur.resource_id = r.resource_id
									  WHERE ur.user_id = {$row['user_id']}";
		 	 
						if ($result2 = mysqli_query($dbc, $viewQuery2)){
							while ($row = mysqli_fetch_assoc($result2)) {
								$resources[] = $row['resource_name'];
							}
							mysqli_free_result($result2);
						}
						
						$_SESSION['resources'] = $resources;
						
						mysqli_free_result($result1);
						mysqli_close($dbc);
						
						return 'login';
					} else{
						mysqli_free_result($result1);
						mysqli_close($dbc);
						
						return 'Invalid User.';
					}
				}else{
					return 'DB Error.';
				}				
				
				mysqli_close($dbc);					
			} else{
				return 'Invalid User.';
			}
		}
	}
?>