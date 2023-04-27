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
			Switch (random_int(0, 2))
			{
				case 0:
					$password .= random_int(0, 9);
					break;
				case 1:
					$password .= chr(random_int(97, 122));
					break;
				case 2:
					$password .= chr(random_int(65, 90));
					break;
			} // switch
		} // for
		$password = str_shuffle($password);
		return $password;
	} // GetRandomPassword()
} // clase cl_createpw

?>