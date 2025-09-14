<?php 

namespace Controller;

defined('ROOTPATH') OR exit('Access Denied!');

/**
 * popular class
 */
class Popular
{
	use MainController;

	public function index()
	{
		$ses = new \Core\Session;
		$video = new \Model\Video;

		$limit = 24;
		$data['videos'] = $video->query("select v.*, p.playlist_name, p.slug as playlist_slug from videos as v join playlists as p on v.playlist_id = p.id order by v.popularity desc limit $limit");

		$this->view('popular',$data);
	}

}
