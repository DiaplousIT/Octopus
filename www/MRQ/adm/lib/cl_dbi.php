<?php
require_once('lib/db_constant.php');

// class db extends db_mysql
// {
// 	PROTECTED $db_user ='root';
// 	PROTECTED $db_pass ='icoms()1';
// 	PROTECTED $db_server = DBHOST;

// 	PUBLIC function __construct($datenbank = 'MRQ')
// 	{
// 		parent::__construct($datenbank);
// 	}
// }

class db extends db_mysqli
{
	PROTECTED $db_server = DBHOST;
	PROTECTED $db_port = DBPORT;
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


class dbpw extends db_mysqli
{
	PROTECTED $db_server = DBHOST;
	PROTECTED $db_port = DBPORT;
	PROTECTED $db_user ='root';
	PROTECTED $db_pass ='';
// 	PROTECTED $db_user ='gwc';
// 	PROTECTED $db_pass ='Yf.H#KYJN2hJ';

	PUBLIC function __construct($datenbank = 'MRQPW')
	{
		if ((file_exists("mrq_demo.par")) ||
			(file_exists("lx_demo.par")))
			$datenbank = 'MRQPW_Demo';
		elseif ((file_exists("mrq_play.par")) ||
				(file_exists("lx_play.par")))
			$datenbank = 'MRQPW_Play';
		else
			$datenbank = 'MRQPW';

		parent::__construct($datenbank);
	}
}


?>
