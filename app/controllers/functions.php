<?php 

namespace Controller;

defined('ROOTPATH') OR exit('Access Denied!');

/**
 * home class
 */
class Functions
{
	use MainController;
	public function index()
	{
		$ses = new \Core\Session;
		$video = new \Model\Video;

		

		$this->view('header');
		
		
	}


	

}
