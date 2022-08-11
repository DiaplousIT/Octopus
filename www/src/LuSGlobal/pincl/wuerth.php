<?php 

// display_errors

//---------------------------------------------------------------------------
//- Name	:	wuerth.php													-
//- Descript:	Div. Funktionen, Tools, Lib.... 							-
//- created	:	30.06.2009 - B. Fischer										-
//- change	: 	30.06.2009 - B. Fischer										-
//-				15.02.2010 - B. Fischer			geaendert					-
//-					- Globale Funktionen von programmspezifischen 			-
//-						Funktionen getrennt und dieses File in wuerth.php	-
//-						umbenannt. Dieses File liegt zukuenftig fuer alle	-
//-						Programme unter xampp/php/PEAR						-
//-				 3.03.2010 - B. Fischer										-
//-					- GetSQLDbArray()			zugefuegt					-
//-				27.05.2010 - B. Fischer										-
//-					- MyRound()					zugefuegt					-
//-				27.07.2011 - B. Fischer										-
//-					- ArrayMultiUnique()		zugefuegt					-
//-				31.01.2012 - B. Fischer										-
//-					- GetSqlDbRow()				zugefuegt					-
//-				 2.02.2012 - B. Fischer										-
//-					- GetSqlDbObject(()			zugefuegt					-
//-				21.02.2012 - B. Fischer										-
//-					- MyMultiArrayAdd()			zugefuegt					-
//-				 7.06.2012 - B. Fischer										-
//-					- DebugArray()				zugefuegt					-
//-				27.09.2012 - B. Fischer										-
//-					- CleanArray()				zugefuegt					-
//-				11.10.2012 - B. Fischer										-
//-					- SetExportHeader()			geaendert					-
//-				29.10.2012 - B. Fischer										-
//-					- FormatCurrency()			geaendert					-
//-				23.01.2014 - B. Fischer										-
//-					- SaveGetValues()			zugefuegt					-
//-				28.03.2014 - B. Fischer										-
//-					- ProtocN()					zugefuegt					-
//-				15.10.2014 - B. Fischer										-
//-					- MSSqlRealEscapeString()	zugefuegt					-
//-				 7.11.2014 - B. Fischer										-
//-					- MyEscapeString()			zugefuegt					-
//-				21.06.2016 - B. Fischer										-
//-					- RemoveInvalidChars()		zugefuegt					-
//-				 5.01.2017 - B. Fischer										-
//-					- Double2SingleQuotation()	zugefuegt					-
//-				18.01.2017 - B. Fischer										-
//-					- ProtocN()					geaendert					-
//---------------------------------------------------------------------------

/* In dieser Lib enthaltene Funktionen

ArrayMultiUnique();
	assoc_array_search();
CleanArray();
DebugArray();
Double2SingleQuotation();
	fetch_assoc_array();
	fetch_db_array();
FormatCurrency();
FormatMssqlDateTime();
GetFirstWordFromString();
	// GetSqlArray();
	// GetSQLDbArray();
	// GetSqlDbObject();
	// GetSqlDbRow();
	// GetSqlSingleValue();
in_assoc_array();
MakeTimestamp();
	// MSSqlExecute();
	// MSSqlFetchAssocArray();
	// MSSqlInsertId();
	// mssql_insert_id();
MSSqlRealEscapeString();
MyEscapeString();
MyMultiArrayAdd();
MyRound();
protoc();
ProtocN();
RemoveInvalidChars();
SaveGetValues();
SetExportHeader();
ShowGET();
ShowPOST();
StrImArray();
Str2Hex();

*/


//---------------------------------------------------------------------------
//- Name		: 	ArrayMultiUnique										-
//- Descript	:	Erstellt aus einem Multidemensionalen Array ein 		-
//-					Array mit einmaligen Elemente. (Filtert doppelte raus)	-
//-																			-
//- Beispiel	:   (array) $aArray = ArrayMultiUnique($aMultiArr, "SlKey")	-
//-						Sucht alle Elemente mit dem Namen "SlKey" im 		-
//-						aMultiArr und kopiert diese, wenn noch nicht		-
//-						vorhanden, in ein aUniqueArray.						- 
//-																			-
//- Args		:	(array)  $aMultiArray	- Multidimensionales Array		-
//-					(string) $sKey			- Array	Element (optional)		-
//- Ret-Values	:	(array)  $aUniqueArray	- Array ohne doppelte Eintraege	-
//- created		:	 27.07.2011 - B. Fischer								-
//- change		:															-
//---------------------------------------------------------------------------

function ArrayMultiUnique($aMultiArray, $sKey = '')
{
  /* array_unique() fuer multidimensionale Arrays
   * @param    array    $multiArray = array(array(..), array(..), ..)
   * @return   array    Array mit einmaligen Elementen
  **/
	$aUniqueArray = [];

	foreach($aMultiArray as $aSubArray)										// alle Array-Elemente durchgehen
	{
		if ($sKey != '')
		{
			if (!in_assoc_array($aSubArray[$sKey], $aUniqueArray, $sKey))	// pruefen, ob Element bereits im Unique-Array
				$aUniqueArray[] = $aSubArray;								// Element hinzufuegen, wenn noch nicht drin
		}
		else
	  	{
			if(!in_array($subArray, $uniqueArray))							// pruefen, ob Element bereits im Unique-Array
				$aUniqueArray[] = $aSubArray;								// Element hinzufuegen, wenn noch nicht drin
		}
	} // foreach
	//DebugArray($aUniqueArray, "aUniqueArray");
	return $aUniqueArray;
} // ArrayMultiUnique()


//---------------------------------------------------------------------------
//- Name		: 	assoc_array_search										-
//- Descript	:	Ueberprueft, ob ein uebergebener String in einem 		-
//-					uebergebenene Assoziativem Array enthalten ist			-
//-					und gibt die Keyposition zurueck, wenn vorhanden		-
//-					oder false, wenn nicht vorhanden						-
//-																			-
//- Beispiel	:   (int) $nPos = assoc_array_search('test', $aArray)		-
//-																			-
//- Args		:	(string) $sSuchString	- Suchmuster					-
//-					(array)	 $aAssArray		- Assoziatives Array			-
//- Ret-Values	:	(int) $nKey = Pos im Array, false = Wert nicht gefunden	-
//- created		:	 12.11.2009 - B. Fischer								-
//- change		:															-
//---------------------------------------------------------------------------

function assoc_array_search($sSuchString, $aAssArray)
{
	if (!is_array($aAssArray))
		return false;

	foreach($aAssArray AS $nKey => $sValue)
	{
		if (is_array($sValue))
			$match = assoc_array_search($sSuchString, $sValue);
		if ($sValue == $sSuchString)
			$match = true;
		if ($match)
			return $nKey;
	} // foreach
	return false;
} // assoc_array_search()


//---------------------------------------------------------------------------
//- Name		:   CleanArray												-
//- Descript	:   Leere Array Elemente entfernen					 		-
//- Args		:	(array) $aOrig			- Original Array				-	
//- Ret-Values	:   (array) $aOrig			- Bereinigtes Array				-
//- created		:   27.09.2012 - Bernd Fischer								-
//- change		:															-
//---------------------------------------------------------------------------

function CleanArray($aOrig)
{
	foreach ($aOrig as $key => $value) 
	{
		if ($value == '') 
			unset($aOrig[$key]);
	} // foreach
	return $aOrig;
} // CleanArray()


// //---------------------------------------------------------------------------
// //- Name		:   DebugArray												-
// //- Descript	:   Gibt ein Array formatiert zu Testzwecken auf den 		-
// //-						Bildschirm aus										-
// //- Args		:	(void) keine											-	
// //-					(string) $sInfoText	- Informationstext zum Array		-	
// //- Ret-Values	:   (void) keine											-
// //- created		:   13.08.2010 - Bernd Fischer								-
// //- change		:	24.02.2011 - B. Fischer									-
// //-						- $sInfoText zugefuegt								-
// //---------------------------------------------------------------------------

// function DebugArray($aArray, $sInfoText = "")
// {
// 	echo "<pre>\n";
// 	if ($sInfoText != "")
// 		printf("%s:\n", $sInfoText);

// 	printf("Array=(%s)<br>\n", print_r($aArray));
// 	echo "</pre>\n";
// } // DebugArray()


//---------------------------------------------------------------------------
//-	Name		:	DebugArray												-
//-	Descript	:	Gibt ein Array in eine Log Datei aus					-
//-																			-
//-	Beispiel	:	DebugArrayPdf($aArray, "InfoText");						-
//-																			-
//- Args		:	(array)  $aArray		- Array							-
//-					(string) $sInfoText		- Infotext						-
//-	Ret-Values	:	(void) keine											-
//- created		:	14.08.2013 - B. Fischer									-
//-	Changes		:	12.02.2014 - B. Fischer									-
//-						- Wenn kein Logfile, zurueck (Logfile muss sein),	-
//-							da diese Funktion NUR in File ausgiebt			-
//---------------------------------------------------------------------------

function DebugArray($aArray, $sInfoText = "", $sPrFile = "", $nProtUser = 0)
{
	if ($nProtUser > 0 && $_SESSION['UID'] != $nProtUser)
		return;
	//ProtocN("login: sPrFile", $sPrFile, false, __FUNCTION__, __LINE__, "test.log");

	if ($sPrFile == "")
	{
		echo "<pre>\n";

		if ($sInfoText != "")
			printf("%s\t - %s:\n", date('d.m.Y - H:i:s'), $sInfoText);

		printf("Array=(%s)<br>\n", print_r($aArray));
		echo "</pre>\n";
	}
	else 
	{
		$fp = fopen($sPrFile, 'a+');

		if ($sInfoText != "")
			fprintf($fp, "%s\t - %s:\n", date('d.m.Y - H:i:s'), $sInfoText);

		fprintf($fp, "Array=(%s)\n", print_r($aArray, true));
		fclose($fp);
	}
} // DebugArray()


//---------------------------------------------------------------------------
//- Name		: 	Double2SingleQuotation									-
//- Descript	:	Umwandeln den '' Zeichens zu '							-
//-																			-
//- Beispiel	:   $sMyString = "Miller''s"								-
//-					$sMyString = Double2SingleQuotation($sMyString);		-
//-					Ergebnis = Inhalt von $sMyString ist Miller's			-
//-																			-
//- Args		:	(string) $sMyString		- String 						-
//- Ret-Values	:	(string) $sMyString		- Maskierter String				-
//- created		:	 5.01.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function Double2SingleQuotation($sVar)
{
	return str_replace("''", "'", (string) $sVar);
} // Double2SingleQuotation()


// //---------------------------------------------------------------------------
// //- Name		: 	fetch_assoc_array										-
// //- Descript	:	assoziatives Array aus DB Daten erzeugen				-
// //-																			-
// //-	Beispiel	:	$aDbResult  	= sqlexecute($sSql);					-
// //-					$aBeispielArray = fetch_assoc_array($aDbResult);		-
// //-																			-
// //- Args		:	(array) $aDbResult	- querystring aus sql				-	
// //- Ret-Values	:	(array) $array		- assoziatives Array aus DB			-
// //- created		:	30.06.2009 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function fetch_assoc_array($aDbResult)
// {
// 	$i=1;
// 	while($array[$i] = mssql_fetch_assoc($aDbResult))
// 	{
// 		++$i;
// 	}
// 	mssql_free_result($aDbResult);
// 	unset($array[$i]);
// 	return $array;
// } // fetch_assoc_array()


// //---------------------------------------------------------------------------
// //- Name		: 	fetch_db_array											-
// //- Descript	:	Erzeugen eines Arrays mit den kompletten Daten aus dem 	-
// //-					DB Result von query.									-		
// //- Args		:		(string) $DbResult		- Result als db query		-
// //- Ret-Values	:	(array) $array			- Array	mit kompl. Dateninhalt	-
// //- created		:	 3.07.2009 - B. Fischer									-
// //- change		:		 													-
// //---------------------------------------------------------------------------

// function fetch_db_array($DbResult)
// {
// 	$i = 1;
// 	while($array[$i] = mssql_fetch_array($DbResult))
// 	{
// 		++$i;
// 	}
// 	unset($array[$i]);
// 	return $array;
// } // fetch_db_array()


//---------------------------------------------------------------------------
//-  Name		:   FormatCurrency											-
//-  Descript	:   Formatiert eine Zahlenfolge mit '.' + ',' in einen		-
//-					Europaeischen Waehrungsformat um						-
//-  Args		:   (string) $sAmount	- Waehrungsstring					-
//-					(string) $sHandle0	- Leeren Betrag als 0 zurueckgeben	-
//-  Ret-Values	:   (string) $sAmount	- Bereinigter Waehrungsstring		-
//-  created	:   10.12.2009 - B. Fischer									-
//-  change		:	29.10.2012 - B. Fischer									-
//-						- $sHandle0 eingebunden								-
//---------------------------------------------------------------------------

function FormatCurrency($sAmount, $sHandle0 = "")
{
	$sAmountum = null;
 if ($sAmount == "") 
	{
		if ($sHandle0 == "0")
			return "0";  
	}

	$sZeichen = substr((string) $sAmount, -3, 1);
	if ($sZeichen == '.' || $sZeichen == ',')
	{
		$sLastTwo	= substr((string) $sAmount, strlen((string) $sAmountum) - 2, strlen((string) $sAmount));
		$sFirst 	= substr((string) $sAmount, 0, strlen((string) $sAmount) - 3);
		$sFirst		= str_replace('.', '', $sFirst);
		$sFirst		= str_replace(',', '', $sFirst);
		//printf("tmformat: sFirst=(%s), sLastTwo=(%s)<br>\n", $sFirst, $sLastTwo);
		$sAmount = $sFirst . "." . $sLastTwo;
	}
	else
	{
		$sAmount = str_replace('.', '', (string) $sAmount);
		$sAmount = str_replace(',', '', $sAmount);
		$sAmount .= ".00";
	}
	return $sAmount;
} // FormatCurrency()


//---------------------------------------------------------------------------
//-  Name		:   FormatMssqlDateTime										-
//-  Descript	:   Datum Uhrzeit aus msSQL Format in das deutsche			-
//-						Format umwandeln.  									-
//-						ACHTUNG: Die Zeit muss aus msSQL mit				-
//-								   convert(varchar, <variable>, 120)		-
//-								 gelesen werden, damit sie dem geforderten	-
//-								Format entspricht.							- 
//-  Args		:   (string) $sDateTime	- ssSQL Datumsstring				-
//-  Ret-Values	:   (string) Datum / Uhrzeit im Form DD.MM.YYYY MM:SS:ss	-
//-  created	:   13.07.2009 - B. Fischer									-
//-  change		:															-
//---------------------------------------------------------------------------

function FormatMssqlDateTime($sDateTime)
{
	$sJahr = "";
	$sMon  = "";
	$sRest = "";
	$sTag  = "";
	$sZeit = "";
	$sStd  = "";
	$sMin  = "";
	$sSek  = "";

	[$sJahr, $sMon, $sRest] = explode("-", (string) $sDateTime);
	[$sTag, $sZeit] = explode(" ", $sRest);
	[$sStd, $sMin, $sSek] = explode(":", $sZeit);
	if (($sTag + $sMon + $sJahr) == 0)
		return "";
	else 
	{
		setlocale(LC_TIME, ['de_DE', 'German_Germany']);
//		printf("sTag=(%s), sMon=(%s), sJahr=(%s), sStd=(%s), sMin=(%s), sSek=(%s)<br>\n", $sTag, $sMon, $sJahr, $sStd, $sMin, $sSek);
		return strftime("%c", mktime($sStd, $sMin, $sSek, $sMon, $sTag, $sJahr));
	}
} // FormatMssqlDateTime()


//---------------------------------------------------------------------------
//- Name		: 	GetFirstWordFromString									-
//- Descript	:	Sucht das erste Blank im String und gibt das erste		-
//-						Wort des Textstrings zurueck						-
//- Args		:	(string) $sString	- Sql Query String					-
//-					(int)    $nMaxLen	- Max Laenge zurueck gegeb. Wort	-
//- Ret-Values	:	(string) $sWord		- Das Wort oder den String selbst	-
//- created		:	 8.12.2009 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetFirstWordFromString($sString, $nMaxLen)
{
	if (($nPos = strpos((string) $sString, ' ')) != false)
	{
		if ($nPos > $nMaxLen)
			$nPos = $nMaxLen;
		$sWord = substr((string) $sString, 0, $nPos);
		return $sWord;
	}
	return $sString;
} // GetFirstWordFromString()


// //---------------------------------------------------------------------------
// //- Name		: 	GetSqlArray												-
// //- Descript	:	Einen Array Eintrag aus DB Daten holen					-
// //- Args		:	(string) $sSql		- Sql Query String					-	
// //- Ret-Values	:	(array) $array		- Array aus DB						-
// //- created		:	30.06.2009 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function GetSqlArray($sSql, $connection="")
// {
// 	$result = "";
// 	if ($connection != "") 
// 	{
// 		$result = mssql_query($sSql, $connection = "");
// 	} else {
// 	 	$result = mssql_query($sSql);
// 	}
// 	return mssql_fetch_array($result);
// } // GetSqlArray()


// //---------------------------------------------------------------------------
// //- Name		: 	GetSQLDbArray											-
// //- Descript	:	Ein komplettes Array aus DB Daten holen					-
// //- Args		:	(string) $sSql		- Sql Query String					-	
// //- Ret-Values	:	(array) $array		- Array aus DB						-
// //- created		:	30.06.2009 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function GetSQLDbArray($sSql, $connection = "")
// {
// 	$result = "";
// 	if ($connection != "") 
// 		$result = mssql_query($sSql, $connection = "");
// 	else
// 	 	$result = mssql_query($sSql);

// 	$i = 1;
// 	while ($array[$i] = mssql_fetch_array($result))
// 	{
// 		++$i;
// 	} // while
// 	unset($array[$i]);
// 	return $array;
// } // GetSQLDbArray()


// //---------------------------------------------------------------------------
// //- Name		: 	GetSqlDbObject											-
// //- Descript	:	Eine Zeile als Object Daten aus DB holen				-
// //- Args		:	(string) $sSql		- Sql Query String					-	
// //- Ret-Values	:	(array) $array		- Array aus DB						-
// //- created		:	 2.02.2012 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function GetSqlDbObject($sSql, $connection="")
// {
// 	$result = "";
// 	if ($connection != "") 
// 	{
// 		$result = mssql_query($sSql, $connection = "");
// 	} else {
// 	 	$result = mssql_query($sSql);
// 	}
// 	return mssql_fetch_object($result);
// } // GetSqlDbObject()


// //---------------------------------------------------------------------------
// //- Name		: 	GetSqlDbRow												-
// //- Descript	:	Eine Zeile als numerisches Arrayaus DB Daten holen		-
// //- Args		:	(string) $sSql		- Sql Query String					-	
// //- Ret-Values	:	(array) $array		- Array aus DB						-
// //- created		:	31.01.2012 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function GetSqlDbRow($sSql, $connection="")
// {
// 	$result = "";
// 	if ($connection != "") 
// 	{
// 		$result = mssql_query($sSql, $connection = "");
// 	} else {
// 	 	$result = mssql_query($sSql);
// 	}
// 	return mssql_fetch_row($result);
// } // GetSqlDbRow()


// //---------------------------------------------------------------------------
// //  Name		:   GetSqlSingleValue										-
// //  Descript	:   Ein einzelnes Feld aus einer Datenbank lesen			-
// //																			-
// //						Uebernommen und abgespeckt aus der 					-
// //						sqlGetSingleValue von Dr. Wuerth					-
// //																			-
// //  Beispiel	:   $sString = "";											-
// //					GetSqlSingleValue($sSql, $sString, $connection);		-
// //					printf("sString=(%s)\n", $sString);						-
// //																			-
// //  Args		:   (string) $sSql	- Sql Query String						-
// //					(string) Referenz auf $sRetValue - Returnwert			-
// //															mit DB Daten	-
// //						(??)	 $connection	- Db Verbindung				-
// //  Ret-Values	:   (bool) false = Fehler, true = ok						-
// //							+ sRetValue in Referenz 						-
// //  created		:   15.07.2009 - B. Fischer									-
// //  change		:                                                       	-
// //---------------------------------------------------------------------------

// function GetSqlSingleValue($sSql, &$sRetValue = "", $connection = "")
// {
// 	try 
// 	{
// 		$sResourceID = MSSqlExecute($sSql, $connection);

// //---
// //-  Den nachfolgenden  IF Part  rausgenommen, da die Funktion auf Fehler laeuft, obwohl Datenbankeintraege gefunden werden
// //---

// //---
// //- keine zeile zurueckbekommen...
// //---
// //		if (mssql_num_rows($sResourceID) == 0)
// //		{
// //			$sRetValue = "";
// //			return false;
// //		} 
// //		else 
// //		{
// 			$aDbData = mssql_fetch_array($sResourceID);
// 			$sRetValue = $aDbData[0];
// 			return true;
// //		}
// 	} 
// 	catch (Exception $e) 
// 	{
// 		$sRetValue = "";
// 		return false;
// 	}
// } // GetSqlSingleValue()


//---------------------------------------------------------------------------
//- Name		: 	in_assoc_array											-
//- Descript	:	Ueberprueft, ob ein uebergebener String in einem 		-
//-					uebergebenene Assoziativem Array enthalten ist			-
//-					Mit dem optionalen sKey kann angegeben werden, ob nur 	-
//-					ein	bestimmtes Arrayfeld durchsucht werden soll.		-
//-																			-
//-  Beispiel	:   (bool) $bErg = in_assoc_array(10, $aArray, "ID")		-
//-						sucht den Wert '10' in $aArray['xy']['ID']			-
//-																			-
//- Args		:	(string) $sSuchString	- Suchmuster					-
//-					(array)	 $aAssArray		- Assoziatives Array			-
//-					(string) $sKey			- Nur diesen Array Key beachten	-
//- Ret-Values	:	(bool) true = Wert gefunden, false = Wert nicht gefunden-
//- created		:	  5.11.2009 - B. Fischer								-
//- change		:															-
//---------------------------------------------------------------------------

function in_assoc_array($sSuchString, $aAssArray, $sKey = '')
{ 
	if (!is_array($aAssArray))
		return false;

	foreach ($aAssArray AS $nKey1 => $sValue1) 
	{ 
		foreach ($sValue1 AS $nKey2 => $sValue2) 
		{
			if ($sKey != '') 
			{
				if (($sValue2 == $sSuchString) && ($nKey2 == $sKey))
					return true; 
			}
			else
			{
				if ($sValue2 == $sSuchString)
					return true; 
			}
		} // foreach
	} // foreach
	return false; 
} // in_assoc_array()


//---------------------------------------------------------------------------
//- Name		:	MakeTimestamp											-
//- Descript	:	Erzeugt aus einem Datum im Format (dd.mm.yyyy)			-
//-					einen Zeitstempel im Unix Format (sec seit 1970)		-
//-																			- 
//-	Beispiel	:	echo "-". MakeTimestamp("01.09.2009") ."-";				-
//-						gibt -1251756000- aus								-
//-																			-
//- Args		:	(string) $sDate		- Datum im Format d.m.Y				-
//- Ret-Values	:	(string) timestamp	- Zeitstempel im unix format		-
//-								  oder false, wenn keine gueltiges Datum	-
//- created		:	 1.09.2009 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MakeTimestamp($sDate)
{
	if ($sDate == "")
		return false;

	$aDate = explode(".", (string) $sDate, 3);
	//protoc("aDate", print_r($aDate, true));

	if (checkdate($aDate[1], $aDate[0], $aDate[2]))
		return (mktime(0, 0, 0, $aDate[1], $aDate[0], $aDate[2]));
	else
		return false;
} // MakeTimestamp()


// //---------------------------------------------------------------------------
// //- Name		: 	MSSqlExecute											-
// //- Descript	:	Ausfuehren des MSSQL Querys							 	-
// //-																			-
// //- Beispiel	:   $aDbResult	= MSSqlExecute($sSql);						-
// //-																			-
// //- Args		:	(string) $sSql 			- Sql Query String				-
// //-					(??)	 $connection	- VerbindungsID					-
// //- Ret-Values	:	(array)  $Ergebnis des Querys							-
// //- created		:	25.11.2009 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function MSSqlExecute($sSql, $connection = "")
// {
// 	ini_set('display_errors', 0);
// //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
// //protoc("MSSqlExecute - sSql", $sSql, "test.log");

// //	try 
// //	{
// 		if ($connection != "") 
// 			return mssql_query($sSql, $connection);
// 		else 
// 			return mssql_query($sSql);
// //	} 
// //	catch (Exception $d) 
// //	{
// //		return "";
// //	}
// } // MSSqlExecute()


// //---------------------------------------------------------------------------
// //- Name		: 	MSSqlFetchAssocArray									-
// //- Descript	:	assoziatives Array aus DB Daten erzeugen				-
// //-																			-
// //-	Beispiel	:	$aDbResult  	= sqlexecute($sSql);					-
// //-					$aBeispielArray = fetch_assoc_array($aDbResult);		-
// //-																			-
// //- Args		:	(array) $aDbResult	- querystring aus sql				-	
// //- Ret-Values	:	(array) $array		- assoziatives Array aus DB			-
// //- created		:	30.06.2009 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function MSSqlFetchAssocArray($aDbResult)
// {
// 	$i = 1;
// 	while ($array[$i] = mssql_fetch_assoc($aDbResult))
// 	{
// 		++$i;
// 	}
// 	mssql_free_result($aDbResult);
// 	unset($array[$i]);
// 	return $array;
// } // MSSqlFetchAssocArray()


// //---------------------------------------------------------------------------
// //- Name		: 	MSSqlInsertId											-
// //- Descript	:	Gibt nach dem Einfuegen eines Datensatzes mit INSERT in -
// //-					die DB, die neu Erzeugte ID zurueck					 	-
// //-																			-
// //- Beispiel	:   $sSql = "insert into xyz (Datum, Betrag) values			-
// //-									 ('". date("d.m.Y") ."', '1.23');";		-
// //-					if (sqlexecute($sSql) != false)							-
// //-						printf("ins_id=(%s)\n", MSSqlInsertId());			-
// //-																			-
// //- Args		:	keine (void)											-	
// //- Ret-Values	:	(int) $nId		- ID des neuen Datensatzes				-
// //- created		:	29.01.2013 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function MSSqlInsertId() 
// {
// 	$nId = "";
// 	$result = mssql_query("SELECT @@identity AS id");
// 	if ($row = mssql_fetch_row($result)) 
// 	{
// 		$nId = trim($row[0]);
// 	}
// 	mssql_free_result($result);

// 	return $nId;
// } // MSSqlInsertId()


// //---------------------------------------------------------------------------
// //- Name		: 	mssql_insert_id											-
// //- Descript	:	Gibt nach dem Einfuegen eines Datensatzes mit INSERT in -
// //-					die DB, die neu Erzeugte ID zurueck					 	-
// //-																			-
// //- Beispiel	:   $sSql = "insert into xyz (Datum, Betrag) values			-
// //-									 ('". date("d.m.Y") ."', '1.23');";		-
// //-					if (sqlexecute($sSql) != false)							-
// //-						printf("ins_id=(%s)\n", mssql_insert_id());			-
// //-																			-
// //- Args		:	keine (void)											-	
// //- Ret-Values	:	(int) $nId		- ID des neuen Datensatzes				-
// //- created		:	30.06.2009 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function mssql_insert_id() 
// {
// 	$nId = "";
// 	$result = mssql_query("SELECT @@identity AS id");
// 	if ($row = mssql_fetch_row($result)) 
// 	{
// 		$nId = trim($row[0]);
// 	}
// 	mssql_free_result($result);

// 	return $nId;
// } // mssql_insert_id()


//---------------------------------------------------------------------------
//- Name		: 	MSSqlRealEscapeString									-
//- Descript	:	Maskieren des ' Zeichens fuer korrekte Speicherung		-
//-					in die MS SQL DB										-
//-					Im uebergebenen String wird das ' Zeichen maskiert		-
//-					wieder zurueckgegeben.									-
//-																			-
//- Beispiel	:   $sMyString = "Miller's"									-
//-					$sMyString = MSSqlRealEscapeString($sMyString);			-
//-					Ergebnis = Inhalt von $sMyString ist Miller''s			-
//-																			-
//- Args		:	(string) $sMyString		- String 						-	
//- Ret-Values	:	(string) $sMyString		- Maskierter String				-
//- created		:	16.10.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MSSqlRealEscapeString($sVar)
{
	return str_replace("'", "''", (string) $sVar);
} // MSSqlRealEscapeString()


//---------------------------------------------------------------------------
//- Name		: 	MyEscapeString											-
//- Descript	:	Maskieren des ' Zeichens 								-
//-					Im uebergebenen String wird das ' Zeichen maskiert		-
//-					wieder zurueckgegeben.									-
//-																			-
//- Beispiel	:   $sMyString = "Miller's"									-
//-					$sMyString = MyEscapeString($sMyString);				-
//-					Ergebnis = Inhalt von $sMyString ist Miller''s			-
//-																			-
//- Args		:	(string) $sMyString		- String 						-	
//- Ret-Values	:	(string) $sMyString		- Maskierter String				-
//- created		:	 7.11.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MyEscapeString($sVar)
{
	return str_replace("'", "\'", (string) $sVar);
} // MyEscapeString()


//---------------------------------------------------------------------------
//- Name		: 	MyMultiArrayAdd											-
//- Descript	:	Aneinanderhaengen eines Arrays an ein Array				-
//-						erstellt.											-
//-																			-
//- Beispiel	:   $aDbData = MyMultiArrayAdd($aDbData, $aDbDataNeu);		-
//-						haengt das Array $aDbDataNeu an das Array $aDbData  -
//-																			-
//- Args		:	(array)	$aDbArrayResult		- aufnehmendes Array		-
//-					(array)	$aDbArrayNewEntries	- Anzufuegendes Array		-
//- Ret-Values	:	(array) $aDbArrayResult		- neues Array				-
//- created		:	21.02.2012 - B. Fischer									-
//- change:																	-
//---------------------------------------------------------------------------

function MyMultiArrayAdd($aDbArrayResult, $aDbArrayNewEntries)
{
	//DebugArray($aDbArrayResult, "LIB - MyMultiArrayAdd: aDbArrayResult");
	//DebugArray($aDbArrayNewEntries, "LIB - MyMultiArrayAdd: aDbArrayNewEntries");

	$nArrayAnz = sizeof($aDbArrayResult);
	//$nArrayAnzNeu = sizeof($aDbArrayNewEntries);
	//protoc("LIB - MyMultiArrayAdd - nArrayAnz", $nArrayAnz);
	//protoc("LIB - MyMultiArrayAdd - nArrayAnzNeu", $nArrayAnzNeu);

	foreach($aDbArrayNewEntries AS $nDBNewKey => $aDbNewVar)
	{
		$nArrayAnz++;
		$aDbArrayResult[$nArrayAnz] = $aDbNewVar;
	} // foreach

	return $aDbArrayResult;
} // MyMultiArrayAdd()


//---------------------------------------------------------------------------
//- Name		: 	MyRound													-
//- Descript	:	In der php round() steckt ein BUG, deshalb eigene 		-
//-						MyRound() erstellt.									-
//- Args		:	(float)	$fNumber		- zu rundende Summe				-
//-					(int)	$nNachkomma		- Anzahl Nachkommestellen		-
//-					(float) $fFuzz			- Rundungskorrektur				-
//- Ret-Values	:	(float) gerundete Summe									-
//- created		:	26.05.2010 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MyRound($fNumber, $nNachkomma = 2, $fFuzz = 0.00000000001)
{
	return sprintf("%.".$nNachkomma."f", (($fNumber >= 0) ? ($fNumber + $fFuzz) : ($fNumber - $fFuzz)));
	//   return sprintf("%.2f", (($nNumber >= 0) ? ($nNumber + $fFuzz) : ($nNumber - $fFuzz)));
} // MyRound()


//---------------------------------------------------------------------------
//  Funktion/Name   :   protoc                                              -
//  Description     :   Protokollausgabe                                    -
//  Values          :   (string) $sProtFile     - Protokolldateiname        -
//                      (int) $nFlag            - Ausgabeart 1 Protokoll    -
//                                                          0 Bildschirm    -
//                      (string) sText          - Optional Ausgabestring    -
//  Returnvalue     :   (void) keine                                        -
//  Author          :   Bernd Fischer                                       -
//  Date-Written    :   23.03.2008                                          -
//  Changes         :                                                       -
//---------------------------------------------------------------------------
/*
function protoc($sProtFile, $nFlag, $sText = "")
{
    if ($nFlag == 0)
        printf("%s", $sText);

    if ($nFlag == 1)
    {
        $fp = fopen($sProtFile, 'a+');
        fputs($fp, $sText);
        fclose($fp);
    }
} // protoc()
*/

//---------------------------------------------------------------------------
//-	Name		:	protoc													-
//-	Descript	:	Protokollausgabe										-
//-																			-
//-	Beispiel	:	protoc("sTest", $sTest[, "test.txt"]);					-
//-					gibt  sTest=(xyz)  auf dem Bildschirm					-
//-					oder  Datum Uhrzeit	sTest=(xyz) in Datei test.txt aus	-
//-																			-
//- Args		:	(string) $sText		- Beschreibung						-
//-					(string) $sWert		- Variable							-
//-					(string) $sPrFile	- Protokolldatei Name				-
//-	Ret-Values	:	(void) keine											-
//- created		:	 7.07.2009 - B. Fischer									-
//-	Changes		:															-
//---------------------------------------------------------------------------

function protoc($sText, $sWert, $sPrFile = "")
{
	if ($sPrFile != "")
	{
        $fp = fopen($sPrFile, 'a+');
        fprintf($fp, "%s\t %s=(%s)\n", date('d.m.Y - H:i:s'), $sText, $sWert);
//        fputs($fp, $sText);
        fclose($fp);
	}
	else
		printf("%s=(%s)<br>\n", $sText, $sWert);
} // protoc()


//---------------------------------------------------------------------------
//-	Name		:	ProtocN													-
//-	Descript	:	Protokollausgabe	(NEU)								-
//-																			-
//-	Beispiel	:	protoc("sTest", $sTest[, "test.txt"]);					-
//					ProtocN("Prog: sTest", $sTest, __FUNCTION__, __LINE__);	-
//-					gibt  sTest=(xyz)  auf dem Bildschirm					-
//-					oder  Datum Uhrzeit	sTest=(xyz) in Datei 				-
//-						mit Funktionsname + Zeilennummer aus				-
//-																			-
//- Args		:	(string) $sText		- Beschreibung						-
//-					(string) $sWert		- Variable							-
//-					(bool)	 $bInt		- Ausgabe als Int statt string		-
//-					(string) $sFunction	- Funktionsname						-
//-					(string) $sLine		- Zeile								-
//-					(string) $sPrFile	- Protokolldatei Name				-
//-					(int)	 $nProtUser	- User ID							-
//-	Ret-Values	:	(void) keine											-
//- created		:	28.03.2014 - B. Fischer									-
//-	Changes		:	18.01.2018 - B. Fischer									-
//-						$nProtUser zugefuegt. (Zeigt nur dem User die		-
//-							Protoc Meldung an. -> Zum Test auf Live			-
//---------------------------------------------------------------------------

function ProtocN($sText, $sWert, $bInt = false, $sFunction = "", $sLine = "", $sPrFile = "", $nProtUser = 0)
{
	if ($nProtUser > 0 && $_SESSION['UID'] != $nProtUser)
		return;

	if ($sPrFile != "")
	{
		$fp = fopen($sPrFile, 'a+');

		if ($bInt == false)
			fprintf($fp, "%s %s()\t %s - %s=(%s)\n", date('d.m.Y - H:i:s'), $sFunction, $sLine, $sText, $sWert);
		else
			fprintf($fp, "%s %s()\t %s - %s=(%d)\n", date('d.m.Y - H:i:s'), $sFunction, $sLine, $sText, $sWert);

        fclose($fp);
	}
	else
	{
		if ($bInt == false)
			printf("%s() - %s - %s=(%s)<br>\n", $sFunction, $sLine, $sText, $sWert);
		else
			printf("%s() - %s - %s=(%d)<br>\n", $sFunction, $sLine, $sText, $sWert);
	}
} // ProtocN()


//---------------------------------------------------------------------------
//-	Name		:	RemoveInvalidChars										-
//-	Descript	:	Ungueltige Zeichen gegen _ austauschen					-
//-					Gueltige Zeichen sind: 0 - 9, a - z, A - Z und die 		-
//-						Zeichen Blank '-', '_', '.' 						-
//- Args		:	(string)  $sInputString		- Eingangsstring			-
//-	Ret-Values	:	(string)  $sInputString		- Korrigierter String		-
//- created		:	21.06.2016 - B. Fischer									-
//-	Changes		:															-
//---------------------------------------------------------------------------

function RemoveInvalidChars($sInputString)
{
	return preg_replace("/[^0-9a-zA-Z \-\_\.]/", "_", $sInputString);
} // RemoveInvalidChars()


//---------------------------------------------------------------------------
//-	Name		:	SaveGetValues											-
//-	Descript	:	Get Values in einen String uebernehmen					-
//- Args		:	(array)  $aGetData		- GET Variablen					-
//-	Ret-Values	:	(string) $sGetStr		- GET Variablen als Get String	-
//- created		:	21.01.2014 - B. Fischer									-
//-	Changes		:															-
//---------------------------------------------------------------------------

function SaveGetValues($aGetData)
{
	$sGetStr	= "";
	$bFirst 	= true;
	$aCheckArr	= [];

	foreach($aGetData as $nKey => $sValue)
	{
//		printf("\t<li>%s: (%s)</li>\n", $nKey, print_r($sValue, true));
		if (($sValue != "") &&										// Value vorhanden 
			(in_array($sValue, $aCheckArr) == false))				// und noch nicht im String)
		{
			$aCheckArr[] = $nKey;
			$sVorzeichen = $bFirst == true ? '?' : '&';
			$sGetStr .= $sVorzeichen.$nKey."=".$sValue;
			$bFirst = false;
		}
	} // foreach

	return $sGetStr;
} // SaveGetValues()


//---------------------------------------------------------------------------
//-	Name		:	SetExportHeader											-
//-	Descript	:	Export benoetigt einen speziellen HTML Header			-
//- Args		:	(void) keine											-
//-	Ret-Values	:	(void) keine											-
//- created		:	15.09.2009 - B. Fischer									-
//-	Changes		:	11.10.2012 - B. Fischer									-
//-						- $sTitel + $nColspan zugefuegt						-
//---------------------------------------------------------------------------

function SetExportHeader($sTitel = "", $nColspan = 0)
{
	header('Pragma: private');
	header('Cache-control: private, must-revalidate');
//	header("Content-type: application/octet-stream"); 
	header("Content-type: application/vnd.ms-excel"); 
//	header("Content-type: application/msexcel"); 
	header("Content-Disposition: attachment; filename=export.xls"); // xls
//	header("Content-Transfer-Encoding: binary");
	header("Expires: 0");

	if ($sTitel != "")
	{
		$nColspan > 0 ? $sColspan = "colspan='". $nColspan ."'" : $sColspan = "";

		echo "<TABLE class='exporttable' style='margin-top:10px; border:solid 0px;'>\n";
//		HtmlSubTableStart(3);

		if ($sTitel == "Declaration")
			echo "<TR><TD $sColspan><H3> ". $sTitel ." </H3></TD></TR><TR><TD>&nbsp;</TD></TR>\n";
		else 
			echo "<TR><TD $sColspan><H3> ". $sTitel ." </H3></TD></TR>\n";

//		HtmlSubTableEnd();
//		echo "<TABLE class='table' style='margin-top:10px; border:solid 0px;'>\n";
	}	
} // SetExportHeader()


function MySetExportHeader($sTitel = "")
{
	header('Pragma: private');
	header('Cache-control: private, must-revalidate');
	header("Content-type: application/vnd-ms-excel"); 
	header("Content-Disposition: attachment; filename=export.xls");
// 	if ($sTitel != "")
// 		echo "<H2> ". $sTitel ." </H2>\n";	
} // SetExportHeader()


//---------------------------------------------------------------------------
//-	Name		:	ShowGET													-
//-	Descript	:	Ausgabe der HTML GET Variablen in Listenform			-
//- Args		:	keine (void)											-
//-	Ret-Values	:	keine (void)											-
//- created		:	12.11.2009 - B. Fischer									-
//-	Changes		:															-
//---------------------------------------------------------------------------

function ShowGET()
{
	printf("<br><H3>GET</H3>\n");
	printf("<ol>\n");
	foreach($_GET as $nKey => $sValue)
		printf("\t<li>%s: (%s)</li>\n", $nKey, print_r($sValue, true));
	printf("</ol>\n");
	printf("<br><hr><br>\n");
} // ShowGET()


//---------------------------------------------------------------------------
//-	Name		:	ShowPOST												-
//-	Descript	:	Ausgabe der HTML POST Variablen in Listenform			-
//- Args		:	keine (void)											-
//-	Ret-Values	:	keine (void)											-
//- created		:	12.11.2009 - B. Fischer									-
//-	Changes		:															-
//---------------------------------------------------------------------------

function ShowPOST()
{
	printf("<br><H3>POST</H3>\n");
	printf("<ol>\n");
	foreach($_POST as $nKey => $sValue)
		printf("\t<li>%s: (%s)</li>\n", $nKey, print_r($sValue, true));
	printf("</ol>\n");
	printf("<br><hr><br>\n");
} // ShowPOST()


//---------------------------------------------------------------------------
//- Name		:	StrImArray												-
//- Descript	:	Pruefen, ob ein Eintrag (string) bereits in einem Array -
//-					vorhanden ist.											-
//-																			-
//- Beispiel	:   foreach($aDbData As $sProd)								-
//-						$aCompGrp[] = strtoupper($sProd['Produktgruppe']);	-
//-					if (StrImArray($sNewProductGroup, $aCompGrp))			-
//-						printf("Eintrag bereits im Array");					-
//-																			-
//- Args		:	(string) $sNeedle	- String der im Array gesucht wird	-
//-					(array)  $aCompAr	- Array in dem geprueft wird		-
//- Ret-Values	:	(bool)				- TRUE = im Array gefunden,			-
//-									  FALSE = Eintrag im Array nicht gef.	-
//- created		:	 7.07.2009 - B. Fischer									-
//- change		:		 													-
//---------------------------------------------------------------------------

function StrImArray($sNeedle, $aCompAr)
{
	return (in_array(strtoupper((string) $sNeedle), $aCompAr));
} // NichtImArray()


//---------------------------------------------------------------------------
//- Name		: 	Str2Hex													-
//- Descript	:	Wandelt einen Textstring in eine Hex-Kette um			-
//-																			-
//- Beispiel	:   $s = "Das ist ein Test";								-
//-					printf("hex->%s<br>\n", Str2Hex($s);					-
//-					hex->44-61-73-20-69-73-74-20-65-69-6e-20-54-65-73-74	-
//-																			-
//- Args		:	(string) $sStr	- String der in Hex umgewandelt wird	-
//- Ret-Values	:	(string) $xHex	- Hex-Kette als String					-
//- created		:	 8.07.2009 - B. Fischer									-
//- change		:		 													-
//---------------------------------------------------------------------------

function Str2Hex($sStr)
{
	if (trim((string) $sStr) != "")
	{
		$xHex = "";
		$nLength = strlen((string) $sStr);

		for ($i = 0; $i < $nLength; $i++)
		{
			if ($i > 0)
				$bound = "-";
			else 
				$bound = "";
			$xHex .= $bound.str_pad(dechex(ord($sStr[$i])), 2, 0, STR_PAD_LEFT);
		}
		return $xHex;
	}
} // string2hex()


?>
