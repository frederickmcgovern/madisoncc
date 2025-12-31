<?php
	include_once(__DIR__ . "/../model/DBModel.php");
	
	class Controller {
		public $model;
		public function __construct()
			{
				$this->model = new Model();
			}
		public function invoke()
		{
			/* it call the getlogin() function of model class and 
			store the return value of this function into the result variable.*/
			
			$result = $this->model->getlogin(); 
			if($result == 'login')
			{
				include __DIR__ . '/../view/auth/afterLogin.php';
				
			}
			else
			{
				include __DIR__ . '/../view/auth/login.php';
			}
		}
	}
?>

