<?php 

namespace Controller;

defined('ROOTPATH') OR exit('Access Denied!');

/**
 * logout class
 */
use \Core\Session;

class Logout
{
	use MainController;

	public function index()
	{

		$ses = new Session;
		$ses->logout(); 
		redirect('login');
	}

}
