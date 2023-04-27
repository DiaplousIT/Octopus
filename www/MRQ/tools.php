<?php

//---------------------------------------------------------------------------
//- Name	:	tools.php													-
//- Descript:	Werkzeuge fuer die Ruchi Anwendung							-
//- created	:	? - ?														-
//- change	:	 9.06.2010 - B. Fischer										-
//-					- database_connection()			geaendert				-
//-				10.11.2010 - B. Fischer										-
//-					- database_connection()			geaendert				-
//-				27.05.2014 - B. Fischer										-
//-					- database_connection()			geaendert				-
//-				 7.11.2014 - B. Fischer										-
//-					- sqlPrepareDate()				geaendert				-
//---------------------------------------------------------------------------

require_once('lib/GlbFunctions.php');								// Lib Funktionen
require_once('lib/cl_db_mysqli.php');
require_once('lib/cl_dbi.php');
require_once('lib/functions.php');

// $sLibPath=('/var/www/html/LuSGlobal/pincl/GlbFunctions.php');
// require_once($sLibPath);

define('SEKUNDEN_AM_TAG', 86400);


function testx($text, $wert)
{
	echo "TESTAUSGABE ".$text." : ".$wert."<br>";
} // testx()


function add_message(&$message,$new)
{
	if ($message == "")
		$message = $new;
	else
		$message.=",<br>".$new;
} // add_message()


function DatumVonTimestamp($d)
{
	return strftime("%d.%m.%Y",$d);
} // DatumVonTimestamp()



function FromLocaleDateToTimestamp($d)								// macht aus einer lokalen Datumsangabe einen Timestamp
{
	$x = date_parse($d);
 	return mktime(0, 0, 0, $x[\MONTH], $x[\DAY], $x[\YEAR]);
} // FromLocaleDateToTimestamp()


function LocaleDateToGermanDate($d)
{
	$x = date_parse($d);											// erst das timestamp ermitteln
	$x = mktime(0, 0, 0, $x[\MONTH], $x[\DAY], $x[\YEAR]);

	$sRet = strftime("%d.%m.%Y",$x);								// und jetzt auf deutsch...
	return $sRet;
} // LocaleDateToGermanDate()


/*
 * Wandelt den uebergebenen String so um, dass der (hoffentlich) per SQL in die DB geschrieben werden kann.
 * Aktuell vorgenommene Modifikation: Jedes Hochkomma wird gemaess Spezifikation maskiert (verdoppelt).
 */
function sqlPrepareText($sText)
{
	//$sText = str_replace("'", "''", $sText);
	// ggf. weitere Modifikationen ...

	return $sText;
} // sqlPrepareText()



function BlankToNull($s)											// bevor wir in die Datenbank reinschreiben...
{
	if ($s == "")
		return "NULL";
	else
		return $s;
} // BlankToNull()



// ----------------------------------------------------------------
//  ---------- zahl vorbereiten fuer den sql-server

// ----------------------------------------------------------------

/*
 * Zahl aus einem Formular fuer den sql-server vorbereiten
 * ---- tausenderpunkt rausnehmen
 * ---- kommat durch punkt ersetzen...
 *
 */
//---------------------------------------------------------------------------
//- Name:	 	sqlPrepareNumber											-
//- Descript:	Zahl aus Formular fuer sql-Server vorbereiten				-
//-					Tausender Punkt herausnehmen							-
//-					Komma durch Punkt ersetzen								-
//- Args:		(string) $number		- String mit der Zahl				-
//-				(string) $handle0		- Leeres feld wird NULL / 0			-
//- Ret-Values:	(string) $number		- Bereinigter Wert					-
//- created:	 ??															-
//- change:																	-
//---------------------------------------------------------------------------

function sqlPrepareNumber($number, $handle0 = "NULL")
{
//---
//- tausenderpunkte rausmachen, oder was das immer ist...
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
} // sqlPrepareNumber()


function xnz($n)
{
	if ($n == "")
		return 0;
	else
		return $n;
} // xnz()


function date_mssql_show($datum)									// zeigt gegenwaertig auf deutsch formatiertes datum aus dem sql-server
{
	return date_mssql2german($datum);
} // date_mssql_show()


function date_mssql2german($datum)									// zeigt ein 'auf deutsch' formatiertes Daten aus dem SQL-Server auf Deutsch an...
{
	[$tag, $monat, $jahr] = explode(".", $datum);

	if (($tag + $monat + $jahr) == 0)
		return "";
	else
	{
		setlocale(LC_TIME, ['de_DE', 'German_Germany']);        // Deutsche Gebietseinstellung waehlen ...
		return strftime("%x", mktime(0, 0, 0, $monat, $tag, $jahr));
	}
} // date_mssql2german()


// ----------------------------------------------------------------
//  ---------- Formatiere Zahl fuer Ausgabe
// ----------------------------------------------------------------

function myNumberFormat($sum, $numberOfCommatas, $handle0 = "")
{
	if ($sum == "")
	{
		if ($handle0 == "0")
			return "0";
		else
			return "";
	}

	if (is_numeric($sum))
	{
		if ($sum == 0)
		{
			if ($handle0 == 0)
				return "0";
			elseif ($handle0 != "")
				return $handle0;
			else
				return $sum;
		}
	}  // numerisch

	$s = number_format($sum, $numberOfCommatas, ",", ".");			// tausenderpunkte,komma als dezimaltrennzeichen

	if ($s != "" )
	{
		return $s;
	}
	else															// s war so wenig...
	{
		if ($handle0 == 0)
			return "0";
	 	else
	 		return $handle0;
	}
} // myNumberFormat()


// ----------------------------------------------------------------
//  ---------- Nuetzliche String-Funktionen
// ----------------------------------------------------------------

function endsWith($str, $sub)
{
	return (substr((string) $str, strlen((string) $str) - strlen((string) $sub)) == $sub);
} // endsWith()


function startsWith($str, $sub)
{
	return (str_starts_with($str, $sub));
} // startsWith


?>
