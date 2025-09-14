<?php 

defined('ROOTPATH') OR exit('Access Denied!');

if($_SERVER['SERVER_NAME'] == 'localhost')
{
	/** database config **/
	define('DBNAME', 'videowebsite_db');
	define('DBHOST', 'localhost');
	define('DBUSER', 'root');
	define('DBPASS', '');
	define('DBDRIVER', 'mysql');
	
	define('ROOT', 'http://localhost/myjs/public');

}else
{
	/** database config **/
	define('DBNAME', 'my_db');
	define('DBHOST', 'localhost');
	define('DBUSER', 'root');
	define('DBPASS', '');
	define('DBDRIVER', 'mysql');

	define('ROOT', 'https://www.yourwebsite.com');

}

define('APP_NAME', "My Javascript Website");
define('APP_DESC', "Best javascript website on the planet");

/** true means show errors **/
define('DEBUG', true);
