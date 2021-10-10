<?php

//---------------------------------------------------------------
//- Name:	 	cl_createPW.php									-
//- Descript:	Password Creation Klasse						-
//- created:	25.05.2007 - B. Fischer							-
//- history:													-
//---------------------------------------------------------------

class cl_createpw
{
	PUBLIC static function GetRandomPassword($nLen)
	{
		$password = (string)'';

		for ($i = 1; $i <= $nLen; $i++)
		{
			Switch (mt_rand(0, 2))
			{
				case 0:
					$password .= mt_rand(0, 9);
					break;
				case 1:
					$password .= chr(mt_rand(97, 122));
					break;
				case 2:
					$password .= chr(mt_rand(65, 90));
					break;
			} // switch
		} // for
		$password = str_shuffle($password);
		return $password;
	} // GetRandomPassword()
} // clase cl_createpw

?>