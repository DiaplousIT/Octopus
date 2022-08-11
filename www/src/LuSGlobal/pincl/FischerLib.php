<?php
//---------------------------------------------------------------------------
//- Name	:	FischerLib.php												-
//- Descript:	Div. Funktionen, Tools, Lib.... 							-
//- created	:	28.01.2013 - B. Fischer										-
//- change	: 	14.05.2013 - B. Fischer										-
//-					- InAssocArray()				zugefuegt				-
//-				15.05.2013 - B. Fischer										-
//-					- MakeMaxStringLen()			zugefuegt				-
//-					- ArrayMultiUnique()			zugefuegt				-
//-				10.06.2013 - B. Fischer										-
//-					- SqlPrepareDate()				zugefuegt				-
//-					- LocaleDateToGermanDate()		zugefuegt				-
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
//-				16.08.2016 - B. Fischer										-
//-					- sqlPrepareDate()			geaendert					-
//-					- SqlPrepareNumber()		geaendert					-
//-				 5.01.2017 - B. Fischer										-
//-					- Double2SingleQuotation()	zugefuegt					-
//---------------------------------------------------------------------------

/* In dieser Lib enthaltene Funktionen

ArrayMultiUnique();
AssocArraySearch();
DebugArray();
Double2SingleQuotation();
FormatMssqlDateTime();
InAssocArray();
LocaleDateToGermanDate();
MakeMaxStringLen();
		// MSSqlExecute();
		// MSSqlFetchAssocArray();
		// MSSqlGetSingleValue();
		// MSSqlInsertId();
MSSqlRealEscapeString();
MyEscapeString();
protoc();
ProtocN();
RemoveInvalidChars();
SaveGetValues();
SecureInput();
ShowGET();
ShowPOST();
sqlPrepareDate();
SqlPrepareNumber();
*/



//---
//- Funktionen --------------------------------------------------------------
//--- 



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
			if (!InAssocArray($aSubArray[$sKey], $aUniqueArray, $sKey))		// pruefen, ob Element bereits im Unique-Array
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
//- Name		: 	AssocArraySearch										-
//- Descript	:	Ueberprueft, ob ein uebergebener String in einem 		-
//-					uebergebenene Assoziativem Array enthalten ist			-
//-					und gibt die Keyposition zurueck, wenn vorhanden		-
//-					oder false, wenn nicht vorhanden						-
//-																			-
//- Beispiel	:   (int) $nPos = AssocArraySearch('test', $aArray)			-
//-																			-
//- Args		:	(string) $sSuchString	- Suchmuster					-
//-					(array)	 $aAssArray		- Assoziatives Array			-
//- Ret-Values	:	(int) $nKey = Pos im Array, false = Wert nicht gefunden	-
//- created		:	 12.11.2009 - B. Fischer								-
//- change		:															-
//---------------------------------------------------------------------------

function AssocArraySearch($sSuchString, $aAssArray)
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
} // AssocArraySearch()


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

function DebugArray($aArray, $sInfoText = "", $sPrFile = "")
{
	//ProtocN("login: sPrFile", $sPrFile, false, __FUNCTION__, __LINE__, "test.log");

	if ($sPrFile == "")
	{
		echo "<pre>\n";
		if ($sInfoText != "")
			printf("%s:\n", $sInfoText);

		printf("Array=(%s)<br>\n", print_r($aArray));
		echo "</pre>\n";
	}
	else
	{
		$fp = fopen($sPrFile, 'a+');

		if ($sInfoText != "")
			fprintf($fp, "%s:\n", $sInfoText);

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


//---------------------------------------------------------------------------
//- Name		: 	InAssocArray											-
//- Descript	:	Ueberprueft, ob ein uebergebener String in einem 		-
//-					uebergebenene Assoziativem Array enthalten ist			-
//-					Mit dem optionalen sKey kann angegeben werden, ob nur 	-
//-					ein	bestimmtes Arrayfeld durchsucht werden soll.		-
//-																			-
//-  Beispiel	:   (bool) $bErg = InAssocArray(10, $aArray, "ID")			-
//-						sucht den Wert '10' in $aArray['xy']['ID']			-
//-																			-
//- Args		:	(string) $sSuchString	- Suchmuster					-
//-					(array)	 $aAssArray		- Assoziatives Array			-
//-					(string) $sKey			- Nur diesen Array Key beachten	-
//- Ret-Values	:	(bool) true = Wert gefunden, false = Wert nicht gefunden-
//- created		:	  5.11.2009 - B. Fischer								-
//- change		:															-
//---------------------------------------------------------------------------

function InAssocArray($sSuchString, $aAssArray, $sKey = '')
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
} // InAssocArray()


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


//---------------------------------------------------------------------------
//- Name		: 	LocaleDateToGermanDate									-
//- Descript	:	Local Date in German Date umwandeln				 		-
//-																			-
//-  Beispiel	:   $sDate = LocaleDateToGermanDate($sDatum)				-
//-																			-
//- Args		:	(string) $sDate		- Local Datum String				-
//- Ret-Values	:	(String) Datumsstring im deutschen Format				-
//- created		:	 10.06.2013 - B. Fischer								-
//- change		:															-
//---------------------------------------------------------------------------

function LocaleDateToGermanDate($sDate)
{
	// erst das timestamp ermitteln
	$x = date_parse($sDate);
	$x = mktime(0, 0, 0, $x[\MONTH], $x[\DAY], $x[\YEAR]);
	// und jetzt auf deutsch...
	return strftime("%d.%m.%Y", $x);
} // LocaleDateToGermanDate()


//---------------------------------------------------------------------------
//- Name		: 	String auf Max Laenge einkuerzen						-
//- Descript	:	Damit ein String noch Sinn ergibt, wird ein durch Kommas-
//-						separierter String zunaechst auf die Max laenge	und -
//-						dann bis vor das letzte Komma verkuerzt				-
//- Args		:	(string)  $sTextString	 - Textstring 					-
//-					(int)	  $nMaxStrLen	 - Max. Stringlaenge			-
//-					(string)  $sTrennzeichen - (optional) Trennzeichen		-
//-					(bool)	  $bUseSeparator - Flag fuer Sep. Benutzung		-
//- Ret-Values	:	(string)  $sTextString	 - gekuerzter String			-
//- created		:	31.01.2012 - B. Fischer									-
//- change		:	 1.02.2012 - B. Fischer									-
//-						- sTrennzeichen zugefuegt							-
//-					20.04.2012 - B. Fischer									-
//-						- bUseSeparator zugefuegt (String einfach abschneid.-
//---------------------------------------------------------------------------

function MakeMaxStringLen($sTextString, $nMaxStrLen, $sTrennzeichen = ",", $bUseSeparator = true)
{
	//printf("Original: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));

	if ($bUseSeparator == true)							// Trennen mit Separator
	{
		if (($nPos = strrpos((string) $sTextString, (string) $sTrennzeichen, -1)) > 0)
		{
			$sTextString = substr((string) $sTextString, 0, $nPos);
			//printf("letztes Komma weg: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));
		}


		if (strlen((string) $sTextString) > $nMaxStrLen)
		{
			//printf("vorher: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));
			$sTextString = substr((string) $sTextString, 0, $nMaxStrLen);
			//printf("nach kuerzen: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));

			if (($nPos = strrpos($sTextString, (string) $sTrennzeichen, -1)) > 0)
			{
				$sTextString = substr($sTextString, 0, $nPos);
				//printf("nach kuerzen bis letztem Blank: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));
			}
			elseif (($nPos = strrpos($sTextString, (string) $sTrennzeichen, -1)) > 0)
			{
				$sTextString = substr_replace($sTextString, '', strlen($sTextString) - 1, 1);
				//printf("nach letzem Komma entfernen: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));
			}
		}
	}
	else												// String einfach abschneiden
	{
		$sTextString = substr((string) $sTextString, 0, $nMaxStrLen);
	}
	//printf("nachher: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));
	return $sTextString;
} // MakeMaxStringLen()


// //---------------------------------------------------------------------------
// //- Name		: 	MSSqlExecute											-
// //- Descript	:	Ausfuehren des MSSQL Querys							 	-
// //-																			-
// //- Beispiel	:   $aDbResult	= MSSqlExecute($sSql);						-
// //-																			-
// //- Args		:	(string) $sSql 			- Sql Query String				-
// //-					(??)	 $connection	- VerbindungsID					-
// //- Ret-Values	:	(array)  $Ergebnis des Querys							-
// //- created		:	29.01.2013 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------
//
// function MSSqlExecute($sSql, $connection = "")
// {
// 	ini_set('display_errors', 0);
//
// 	if ($connection != "") 
// 		return mssql_query($sSql, $connection);
// 	else 
// 		return mssql_query($sSql);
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
// //- created		:	29.01.2013 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------
//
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
// //  Name		:   MSSqlGetSingleValue										-
// //  Descript	:   Ein einzelnes Feld aus einer Datenbank lesen			-
// //																			-
// //						Uebernommen und abgespeckt aus der 					-
// //						sqlGetSingleValue von Dr. Wuerth					-
// //																			-
// //  Beispiel	:   $sString = "";											-
// //					MSSqlGetSingleValue($sSql, $sString, $connection);		-
// //					printf("sString=(%s)\n", $sString);						-
// //																			-
// //  Args		:   (string) $sSql	- Sql Query String						-
// //					(string) Referenz auf $sRetValue - Returnwert			-
// //															mit DB Daten	-
// //						(??)	 $connection	- Db Verbindung				-
// //  Ret-Values	:   (bool) false = Fehler, true = ok						-
// //							+ sRetValue in Referenz 						-
// //  created		:   29.01.2013 - B. Fischer									-
// //  change		:                                                       	-
// //---------------------------------------------------------------------------
//
// function MSSqlGetSingleValue($sSql, &$sRetValue = "", $connection = "")
// {
// 	try 
// 	{
// 		$sResourceID = MSSqlExecute($sSql, $connection);
//
// 		$aDbData = mssql_fetch_array($sResourceID);
// 		$sRetValue = $aDbData[0];
// 		return true;
// 	} 
// 	catch (Exception $e) 
// 	{
// 		$sRetValue = "";
// 		return false;
// 	}
// } // MSSqlGetSingleValue()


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
//
// function MSSqlInsertId() 
// {
// 	$nId = "";
// 	$result = mssql_query("SELECT @@identity AS id");
// 	if ($row = mssql_fetch_row($result)) 
// 	{
// 		$nId = trim($row[0]);
// 	}
// 	mssql_free_result($result);
//
// 	return $nId;
// } // MSSqlInsertId()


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
        fclose($fp);
	}
	else
		printf("%s=(%s)<br>\n", $sText, $sWert);
} // protoc()


//---------------------------------------------------------------------------
//-	Name		:	ProtocN													-
//-	Descript	:	Protokollausgabe	(NEU)								-
//-																											-
//-	Beispiel	:	ProtocN("<ProgName>: Text", <Variable>, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);	-
//-					Gibt Funktion - Zeilennummer - ProgName - Text=(Variable) auf dem Bildschirm aus		-
//-					oder bei Ausgabe in Datei																-
//-					schreibt Datum - Uhrzeit - Funktion - Zeilennummer - ProgName - Text=(Variable)			-
//-																											-
//- Args		:	(string) $sText		- Beschreibung						-
//-					(string) $sWert		- Variable							-
//-					(bool)	 $bInt		- Ausgabe als Int statt string		-
//-					(string) $sFunction	- Funktionsname						-
//-					(string) $sLine		- Zeile								-
//-					(string) $sPrFile	- Protokolldatei Name				-
//-	Ret-Values	:	(void) keine											-
//- created		:	28.03.2014 - B. Fischer									-
//-	Changes		:															-
//---------------------------------------------------------------------------

function ProtocN($sText, $sWert, $bInt = false, $sFunction = "", $sLine = "", $sPrFile = "")
{
	if ($sPrFile != "")
	{
		$fp = fopen($sPrFile, 'a+');

		if ($bInt == false)
			fprintf($fp, "%s()\t %s - %s - %s=(%s)\n", date('d.m.Y - H:i:s'), $sFunction, $sLine, $sText, $sWert);
		else
			fprintf($fp, "%s()\t %s - %s - %s=(%d)\n", date('d.m.Y - H:i:s'), $sFunction, $sLine, $sText, $sWert);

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
//- Name		: 	SecureInput												-
//- Descript	:	Entfernen aller Sonderzeichen und Tags aus dem 			-
//-						per HTML eingegeben String, um Manipulationen		-
//-						wie z.B. Ausfuehren von eingegebenen Script in den 	-
//-						Feldern zu unterbinden								-
//- Args		:	(string)  $sPostVar		- Post Variable					-
//- Ret-Values	:	(string)  gereinigte Eingabe							-
//- created		:	19.11.2010 - B. Fischer									-
//- change		: 															-
//---------------------------------------------------------------------------

function SecureInput($sPostVar)
{
	//$sPostVar = mysql_real_escape_string($sPostVar); 
	//return strip_tags(stripslashes($sPostVar));
	return MSSqlRealEscapeString(strip_tags(stripslashes((string) $sPostVar)));
} // SecureInput()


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
//- Name		:	sqlPrepareDate											-
//- Descript	:	gibt einen String zurueck, mit dem ein Datum direkt in	-
//-					die SQL DB geschrieben werden kann.						-
//-					Es wird das Datum im deutschen format Erwartet!			-
//-																			-
//-	Beispiel	:	sqlPrepareDate("7.1.2015 4:5:6							-
//-					Erzeugt  2015-01-07 04:05:06							-
//-																			-
//- Args		:	(string) $date		- Datum								-
//-					(string) $sAddTime	- Additional Time					-
//-					(bool	 $bDateOnly	- Nur Datum zurueck	= true			-
//- Ret-Values	:	(string) $sRet		- Datum/Zeit im SQL Format			-
//- created		:	 7.01.2015 - B. Fischer									-
//- change		:	16.08.2016 - B. Fischer									-
//-						- von split() auf preg_split() umgestellt			-
//-						- $bDateOnly zugefuegt								-
//---------------------------------------------------------------------------


function sqlPrepareDate($sDate, $sAddTime = "", $bDateOnly = false)
{
	//ProtocN("LIB: sDate", $sDate, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	//ProtocN("LIB: sAddTime", $sAddTime, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if (trim((string) $sDate) == "")
		$sRet = "NULL";
	else
	{
		$aDatum = preg_split('/[\:\.\-\/]+/', (string) $sDate, -1, PREG_SPLIT_DELIM_CAPTURE);
		//DebugArray($aDatum, "LIB - ". __FUNCTION__ ." - ". __LINE__ ." - aDatum", DEBUG_LOGFILE);	// Debugausgabe des Arrays

		if ($bDateOnly == false)
			$aZeit = preg_split('/[\:\.\-\/]+/', (string) $sAddTime, -1, PREG_SPLIT_DELIM_CAPTURE);
		//DebugArray($aZeit, "LIB - ". __FUNCTION__ ." - ". __LINE__ ." - aZeit", DEBUG_LOGFILE);	// Debugausgabe des Arrays


// --- Als String speichern in MySql, String in die einzelnen INSERT/UPDATE Funktionen gelegt.
		if ($bDateOnly == false)
			$sRet = sprintf("'%04d-%02d-%02d %02d:%02d:%02d'", $aDatum[2], $aDatum[1], $aDatum[0], $aZeit[0], $aZeit[1], $aZeit[2]);
		else 
			$sRet = sprintf("'%04d-%02d-%02d'", $aDatum[2], $aDatum[1], $aDatum[0]);
	}
	return $sRet;
} // sqlPrepareDate()


//---------------------------------------------------------------------------
//- Name		:	SqlPrepareNumber										-
//- Descript	:	Zahl aus Formular fuer sql-Server vorbereiten			-
//-						Tausender Punkt herausnehmen						-
//-						Komma durch Punkt ersetzen							-
//- Args		:		(string) $number		- String mit der Zahl		-
//-					(string) $handle0		- Leeres feld wird NULL / 0		-
//- Ret-Values	:	(string) $number		- Bereinigter Wert				-
//- created		:	 ??														-
//- change		:															-
//---------------------------------------------------------------------------

function SqlPrepareNumber($number, $handle0 = "NULL")
{
//---
//- tausenderpunkte rausnehmen, oder was das immer ist...
//---
	$number = str_replace(".", "", (string) $number);

//---
//- komma mit punkt ersetzen
//---
	$number = str_replace(",", ".", $number);

	if ($number == "")
	{
		if ($handle0 == "")
			$number = "NULL";
		else
			$number = $handle0;
	}

	return $number;
} // SqlPrepareNumber()


// //---------------------------------------------------------------------------
// //- Name		:	SqlPrepareDate											-
// //- Descript	:	Datum im SQL Format konvertieren						-
// //- Args		:	(string)    $sDate		- Datumsstring					-
// //-					(string)	$sCode		- SQL Format Code				-
// //-					(string)	$sAddTime	- Add Time						-
// //- Ret-Values	:	Sql formatierter String									-
// //- created		:	10.06.2013 - B. Fischer									-
// //- changes		:															-
// //---------------------------------------------------------------------------

// function SqlPrepareDate($sDate, $sCode = "", $sAddTime = "") 
// {
// 	$sCode == "" ? $sCode = ", 104" : $sCode = ", ".$sCode;
// 	if ($sDate == "")
// 		return "NULL";
// 	else
// 		return "convert(Datetime, '". LocaleDateToGermanDate($sDate)."". $sAddTime ."' $sCode)";
// } // SqlPrepareDate()

// function sqlPrepareDate($sDate, $sAddTime = "")
// {
// 	//ProtocN("LIB: sDate", $sDate, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// 	//ProtocN("LIB: sAddTime", $sAddTime, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//
// 	if (trim($sDate) == "")
// 		$sRet = "NULL";
// 	else
// 	{
// 		list ($nTag, $nMonat, $nJahr) = split('[/.-]', $sDate);
// 		//printf("nTag=(%d), nMonat=(%d), nJahr=(%d)<br>\n", $nTag, $nMonat, $nJahr);
//
// 		list ($nStd, $nMin, $nSek) = split('[:/.-]', $sAddTime);
// 		//printf("nStd=(%d), nMin=(%d), nSek=(%d)<br>\n", $nStd, $nMin, $nSek);
//
//
// 		$sRet = sprintf("'%04d-%02d-%02d %02d:%02d:%02d'", $nJahr, $nMonat, $nTag, $nStd, $nMin, $nSek);
// 		// --- Als String speichern in MySql, String in die einzelnen INSERT/UPDATE Funktionen gelegt.
//
// 		//$sRet = sprintf("%04d-%02d-%02d %02d:%02d:%02d", $nJahr, $nMonat, $nTag, $nStd, $nMin, $nSek);
// 	}
// 	return $sRet;
// } // sqlPrepareDate()


?>
