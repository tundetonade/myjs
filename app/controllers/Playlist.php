<?php 

namespace Controller;

defined('ROOTPATH') OR exit('Access Denied!');

/**
 * playlist class
 */
use \Core\Request;
use \Core\Session;

class Playlist
{
	use MainController;

	public function index()
	{
		$ses = new Session;
		$req = new Request;
		$playlist = new \Model\Playlist;
		
		if($ses->user('role') != 'admin')
			redirect('login');
		$data = [];
		
		$this->view('playlist',$data);
	}

}
