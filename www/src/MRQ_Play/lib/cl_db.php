<?php
require_once('db_constant.php');


class db extends db_mysql
{
	PROTECTED $db_server = DBHOST;
 	PROTECTED $db_user ='gwc';
 	PROTECTED $db_pass ='Yf.H#KYJN2hJ';

	PUBLIC function __construct($datenbank = 'MRQ')
	{
		if ((file_exists("mrq_demo.par")) ||
			(file_exists("lx_demo.par")))
			$datenbank = 'MRQ_Demo';
		elseif ((file_exists("mrq_play.par")) ||
				(file_exists("lx_play.par")))
			$datenbank = 'MRQ_Play';
		else
			$datenbank = 'MRQ';

		parent::__construct($datenbank);
	}
}



?>