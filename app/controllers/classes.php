<?php 

namespace Controller;

defined('ROOTPATH') OR exit('Access Denied!');

/**
 * classes class
 */
class Classes
{
	use MainController;
	public function index()
	{
		$ses = new \Core\Session;
		$video = new \Model\Video;

		

		$this->view('header');
		
		
	}


	

}
