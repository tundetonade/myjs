<?php 

namespace Controller;

defined('ROOTPATH') OR exit('Access Denied!');

/**
 * latest class
 */
class Latest
{
	use MainController;

	public function index()
	{
		$ses = new \Core\Session;
		$video = new \Model\Video;

		$limit = 24;
		$data['videos'] = $video->query("select v.*, p.playlist_name, p.slug as playlist_slug from videos as v join playlists as p on v.playlist_id = p.id order by v.id desc limit $limit");

		$this->view('latest',$data);
	}

}
