<?php 

// if (file_exists("C:/fischer7.par")) 
// 	define('DBHOST','127.0.0.1');
// else
// 	define('DBHOST','localhost');

if (file_exists("C:/fischer7.par"))
{
	define('DBHOST','127.0.0.1');
	define('DBPORT', 3306);
}
else
{
	define('DBHOST','localhost');
	define('DBPORT', 3306);
}

?>