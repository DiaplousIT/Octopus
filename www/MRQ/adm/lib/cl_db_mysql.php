<?php
//---------------------------------------------------------------
//- Name:	 	db_mysql.php									-
//- Descript:	mySQL DB Klasse									-
//- created:	21.05.2007 - B. Fischer							-
//- history:	30.05.2007 - B. Fischer							-
//-					- GetDBAssoc()		zugefuegt				-
//-					- GetDBArray()		zugefuegt				-
//-					- GetDBRow()		zugefuegt				-
//-					- GetSqlValue()		zugefuegt				-
//-				15.01.2010 - B. Fischer							-
//-					- GetFieldType()	zugefuegt				-
//---------------------------------------------------------------


class db_mysql
{
	PROTECTED $db_user;
	PROTECTED $db_pass;
	PROTECTED $db_server;
	PROTECTED $insert_id;
	PROTECTED $affected_rows;
	PROTECTED $num_rows;
	PROTECTED STATIC $con;
	PROTECTED STATIC $queries;
	PROTECTED STATIC $verbindungen;

	PUBLIC function __construct($datenbank)
	{
		if (!is_resource(self::$con))
		{
			self::$con = mysql_connect
				($this->db_server, $this->db_user, $this->db_pass);
			++self::$verbindungen;
		}

		mysql_select_db($datenbank, self::$con)
			OR die('Fehler beim Verbinden zur Datenbank - '.$datenbank);
	}


	PUBLIC function prepare($var)
	{
		return mysql_real_escape_string($var);
	} // prepare()


	PUBLIC function execute($sSql)
	{
		$array = [];
  ++self::$queries;
		$erg = mysql_query($sSql, self::$con);

		if ($erg == false)
			return false;

		$this->affected_rows = mysql_affected_rows(self::$con);
		$this->num_rows = @mysql_num_rows($erg);
		if ($this->num_rows)
		{
			$i = 1;
			while($array[$i] = mysql_fetch_assoc($erg))
			{
				++$i;
			} // while
			mysql_free_result($erg);
			unset($array[$i]);
			return $array;
		}

		$this->insert_id = mysql_insert_id(self::$con);
		return true;
	} // execute()


//---------------------------------------------------------------------------
//- Name:	 	GetDBAssoc													-
//- Descript:	Erzeugen eines Assoziativen Arrays aus dem DB Result von 	-
//-					query.													-		
//- Args:		(string) $sSql			- Sql query String					-
//- Ret-Values:	(array)  $array			- Assoziative Array					-
//- created:	30.05.2007 - B. Fischer										-
//- change:		 															-
//---------------------------------------------------------------------------

	PUBLIC function GetDBAssoc($sSql)
	{
		$array = [];
  ++self::$queries;
		$erg = mysql_query($sSql, self::$con);

		if ($erg == false)
			return false;

		$this->affected_rows = mysql_affected_rows(self::$con);
		$this->num_rows = @mysql_num_rows($erg);

		if ($this->num_rows == 0)
			return [];

		if ($this->num_rows)
		{
			$i = 1;

			while ($array[$i] = mysql_fetch_assoc($erg))
			{
				++$i;
			} // while

			mysql_free_result($erg);
			unset($array[$i]);

			return $array;
		}

		$this->insert_id = mysql_insert_id(self::$con);
		return true;
	} // GetDBAssoc()


//---------------------------------------------------------------------------
//- Name:	 	GetDBArray													-
//- Descript:	Erzeugen eines Arrays mit den kompletten Daten aus dem 		-
//-					DB Result von query.									-		
//- Args:		(string) $sSql			- Sql query String					-
//- Ret-Values:	(array) $array			- Array	mit kompl. Dateninhalt		-
//- created:	30.05.2007 - B. Fischer										-
//- change:		 															-
//---------------------------------------------------------------------------

//	PUBLIC function GetDBArray($sSql)
//	{
//		++self::$queries;
//		$erg = mysql_query($sSql, self::$con);
//		$this->affected_rows = mysql_affected_rows(self::$con);
//		$this->num_rows = @mysql_num_rows($erg);
//		if ($this->num_rows)
//		{
//			$i = 1;
//			while ($array[$i] = mysql_fetch_array($erg))
//			{
//				++$i;
//			} // while
//			mysql_free_result($erg);
//			unset($array[$i]);
//			return $array;
//		}
//
//		$this->insert_id = mysql_insert_id(self::$con);
//		return true;
//	} // GetDBArray()


//---------------------------------------------------------------------------
//- Name:	 	GetDBArray													-
//- Descript:	Erzeugen eines Arrays mit den kompletten Daten aus dem 		-
//-					DB Result von query.									-		
//- Args:		(string) $sSql			- Sql query String					-
//- Ret-Values:	(array) $array			- Array	mit kompl. Dateninhalt		-
//- created:	30.05.2007 - B. Fischer										-
//- change:		 															-
//---------------------------------------------------------------------------

	PUBLIC function GetDBArray($sSql)
	{
		$array = [];
  ++self::$queries;
		$erg = mysql_query($sSql, self::$con);

		if ($erg == false)
			return false;

		$this->affected_rows = mysql_affected_rows(self::$con);
		$this->num_rows = @mysql_num_rows($erg);

		if ($this->num_rows() == 0)
			return [];

		if ($this->num_rows)
		{
			$i = 1;
			while ($array[$i] = mysql_fetch_array($erg, MYSQL_ASSOC))
			{
				++$i;
			} // while
			mysql_free_result($erg);
			unset($array[$i]);

			$aDbData = [];
			foreach($array[1] AS $nKey => $sVar)
			{
				//printf("nKey=(%s), sVar=(%s)<br>\n", $nKey, $sVar);
				$aDbData[$nKey] = $sVar;
			} // foreach

			return $aDbData;
		}

		$this->insert_id = mysql_insert_id(self::$con);
		return true;
	} // GetDBArray()


//---------------------------------------------------------------------------
//- Name:	 	GetDBRow													-
//- Descript:	Erzeugen eines Arrays mit nur einem Eintrag	aus dem			-
//-					DB Result von query.									-		
//- Args:		(string) $sSql			- Sql query String					-
//- Ret-Values:	(array) $array			- Array	mit kompl. Dateninhalt		-
//- created:	30.05.2007 - B. Fischer										-
//- change:		 															-
//---------------------------------------------------------------------------

	PUBLIC function GetDBRow($sSql)
	{
		++self::$queries;
		$erg = mysql_query($sSql, self::$con);

		if ($erg == false)
			return false;

		$this->affected_rows = mysql_affected_rows(self::$con);
		$this->num_rows = @mysql_num_rows($erg);
		if ($this->num_rows)
		{
			$row = mysql_fetch_array($erg);
			mysql_free_result($erg);
			return $row;
		}

		$this->insert_id = mysql_insert_id(self::$con);
		return true;
	} // GetDBArray()


//---------------------------------------------------------------------------
//- Name:	 	GetSqlValue													-
//- Descript:	Auslesen eines einzelnen Wertes aus einer Tabelle			-
//-																			-
//- Example:	$sString = "";												-
//				$db->GetSqlValue($sSql, $sString);							-
//				printf("sString=(%s)\n", $sString);							-
//																			-
//- Args:		(string) $sSql			- Sql query String					-
//-				(string) Referenz auf $sRetValue - Returnwert mit DB Daten	-
//- Ret-Values:	(bool) false = Fehler, true = ok							-
//-					+  $sRetValue in Referenz								-
//- created:	30.05.2007 - B. Fischer										-
//- change:		 															-
//---------------------------------------------------------------------------

	PUBLIC function GetSqlValue($sSql, &$sRetValue = "")
	{
		$aDbData = [];
		++self::$queries;
		$erg = mysql_query($sSql, self::$con);

		if ($erg == false)
			return false;

		$this->affected_rows = mysql_affected_rows(self::$con);
		$this->num_rows = @mysql_num_rows($erg);
		$aDbData = @mysql_fetch_array($erg);
		$sRetValue = $aDbData[0];
		return true;
	} // GetSqlValue()


	PUBLIC function insert_id()
	{
		return $this->insert_id;
	} // insert_id()


	PUBLIC function affected_rows()
	{
		return $this->affected_rows;
	} // affected_rows()


	PUBLIC function num_rows()
	{
		return $this->num_rows;
	} // num_rows()


	PUBLIC function queries()
	{
		return self::$queries;
	} // queries()


	PUBLIC function verbindungen()
	{
		return self::$verbindungen;
	} // verbindungen()


//---------------------------------------------------------------------------
//- Name:	 	GetFieldType												-
//- Descript:	Ermitteln der Feldtypen										-
//- Args:		(string) $sSql			- Sql query String					-
//- Ret-Values:	(array) $array			- Array	mit Feldtypen				-
//- created:	15.01.2010 - B. Fischer										-
//- change:		 															-
//---------------------------------------------------------------------------

	PUBLIC function GetFieldType($sSql)
	{
		$array = [];
  ++self::$queries;
		$erg 	= mysql_query($sSql, self::$con);
		$nFields = mysql_num_fields($erg);
		$this->affected_rows = mysql_affected_rows(self::$con);
		$this->num_rows = @mysql_num_rows($erg);
		$table 	= mysql_field_table($erg, 0);

		for ($i = 0; $i < $nFields; $i++)
		{
			$sType  = mysql_field_type($erg, $i);
			$sName  = mysql_field_name($erg, $i);
			$nLen   = mysql_field_len($erg, $i);
			$sFlags = mysql_field_flags($erg, $i);
			//printf("type=(%s), name=(%s), len=(%s), flags=(%s)<br>\n", $sType, $sName, $nLen, $sFlags);
			$array[$i] = $sType;
		}
		mysql_free_result($erg);
		return $array;
	} // GetFieldType()


}//Ende class db_mysql

?>