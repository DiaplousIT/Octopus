<?php

//---------------------------------------------------------------------------
//- Name	: 	MyBrokers.php												-
//- Descript:	Aufbau der HTML My Brokers [for Ship Manager]				-
//- created	:	18.01.2013 - A.Bruckardt									-
//- change	:	 2.10.2013 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				 2.01.2014 - B. Fischer										- 
//-					- SOURCE BEAUTIFY										-
//-				20.10.2014 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-																			-
//-				13.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
DeleteMe();
DisplayReeder();
DisplayRows();
OwnHtmlBody();
OwnHtmlBodyFoot();
OwnHtmlTabHeader();
ReadReeder();
SelectFilter();
SelectReeder();
UnDeleteMe();
*/


require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen

//ShowGET();
//ShowPOST();

$bSqlExecAUS = false;												// speichern der Datensaetze


//---
//- Vars belegen
//---
$nUID			= $_SESSION['UID'];									// User ID
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "MyBrokers";										// Name HTML Funktion
$sHelpFile		= "MyBrokers";										// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET["mode"];									// Modus uebernehmen
$nDsnr			= $_GET["key1"];									// Datensatznummer
$sLogTable		= "My Brokers";										// Logfile Tabelle
$sTitle			= "My Brokers";										// Tabellentitel
$aColumnheader	= ["No", "Company Name", "Town", "Zip Code", "Street", "Country", "Bank", "Contact Person", "Phone", 'Mobile', "eMail", 'enabled'];
$aDbFields		= ["LfdNr", "Name", "Town", "ZipCode", "Street", "Country", "Bankname", "Contact", "TelNr", 'TelNr2', "Email", 'deleted'];
$sDbOrder		= "ORDER BY ";
$bReadOnly		= true;												// Default nur Tabelle anzeigen
$nSeite			= 0;												// Seitenzahl
$nMaxRows 		= 20;												// Max Anzahl Zeile pro Seite
$nAnzahl		= 0;												// Anzahl Datensaetze aus DB
$nReceiveID		= 0;
$nFilter		= $_GET['filter'] ?? '';
$nClientID		= $_GET['u'] ?? 0;
$bClientFix		= false;


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");

$aUserData		= GetUserDetailsByUserId($nUID);

if (isset($aUserData[1]['fk_company']) && $aUserData[1]['fk_company'] != '')	// ein Reeder darf hier nur seine eigenen Daten sehen
{
	$nClientID = $aUserData[1]['fk_company'];
	$bClientFix = true;
} 

if ($bClientFix && $nClientID > 0)
	$sTitle = "Brokers of " . htmlentities((string) ReadReeder($nClientID));


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['orderby']) && $_GET['orderby'] != "" ? $sDbOrder .= $_GET['orderby'] : $sDbOrder = "";
if ($sDbOrder == '' && isset($_POST['orderby']))					// gemerkte Sortierung wieder verwenden
	$sDbOrder = SecureInput($_POST['orderby']);

if ($nFilter == '' && isset($_POST['filter']))
	$nFilter = SecureInput($_POST['filter']);

if ($nFilter == '')
	$nFilter = 1; 													// default = active


if (isset($_GET['Seite']) && $_GET['Seite'] != "")
	$nSeite = $_GET['Seite'];
else
{
	isset($_POST['Seite']) && $_POST['Seite'] != "" ? $nSeite = SecureInput($_POST['Seite']) : $nSeite = 0;

	if ($sMode == "next")
		$nSeite++;

	if ($sMode == "previous")
		$nSeite--;
}

switch ($sMode) 
{
	case 'edit': 													// obsolet
		$bReadOnly = false;											// Felder freigeben
		break;

	case 'delete':
		$sMsg = DeleteMe($nDsnr, $nUID);
		$nDsnr = 0;
		break;

	case 'undelete':
		$sMsg = UnDeleteMe($nDsnr);
		$nDsnr = 0;
		break;

	default:
		$nDsnr = 0;
		break;
} // switch


//---
//- JavaScript
//---
$sJs =  "

			var popup = null; // dies ist das Detailfenster falls nicht null

			function FilterChanged(obj)
			{
				 var idx=obj.selectedIndex;
				 var selected=obj.options[idx].value;
				 var o = document.getElementById('reading');

				 if (o)
				 	o.innerHTML = 'reading data ...';

				 self.location='". $sOriginalFile ."?B=". $nMenuID ."&u=". $nClientID ."&filter=' + selected; 
			} // FilterChanged()

			function ClientChanged(obj)
			{
				 var idx=obj.selectedIndex;
				 var selected=obj.options[idx].value;
				 var o = document.getElementById('reading');

				 if (o)
				 	o.innerHTML = 'reading data ...';

				 self.location='". $sOriginalFile ."?B=". $nMenuID ."&filter=". $nFilter ."&u=' + selected; 
			} // ClientChanged()


			function perform(mode, key1, key2)
			{
				var menu = '". $_GET['m'] ."';

				if (mode == 'delete') 
				{
					if (!confirm('Do you really want to deactivate this broker?') == true)
						return;
				}

				if (mode == 'details') 
				{
					popup = window.open('MyBrokersDetails.php?B=". $nMenuID ."&lst=". $sOriginalFile ."&u=". $nClientID ."&r=".CLIENT_BROKER."&key1='+key1+'&key2='+key2, 'MyBrokersDetails', 'scrollbars=yes, dependent=no, resizable=yes, left=80, width=918, height=650');
					return;
				}

				if (mode == 'terms') // ?????????????????????
				{
					popup = window.open('ClientTerms.php?B=". $nMenuID ."&lst=". $sOriginalFile ."&u=". $nClientID ."&m=close&r=".CLIENT_BROKER."&client='+key1, 'ClientTerms', 'scrollbars=yes, dependent=no, resizable=yes, left=80, width=1100, height=650');
					return;
				}

				if (mode == 'insert') 
				{
					popup = window.open('MyBrokersDetails.php?B=". $nMenuID ."&lst=". $sOriginalFile ."&u=". $nClientID ."&r=".CLIENT_BROKER."&mode=edit&key1=0', 'MyBrokersDetails', 'scrollbars=yes, dependent=no, resizable=yes, left=80, width=918, height=650');
					return;
				}

				document.cc.action='$sOriginalFile?B=$nMenuID&u=$nClientID&filter=$nFilter&mode='+mode+'&key1='+key1+'&key2='+key2+'&m='+menu;
				document.cc.submit();
			} // perform()


			function funUnloadMe() 
			{
				// 	wenn das Detailfenster noch geoeffnet ist, dann wird es nun geschlossen 
				if (popup && !popup.closed)
					popup.close();

				document.cc.action='Menu.php';
				document.cc.submit();
			} // funUnloadMe()

		";


//---
//- DB Vars
//---
$sDbFilter = '';
switch ($nFilter) 
{
	case 0: 														// all
		break;

	case 1: 														// active
		$sDbFilter = "AND cc.deleted IS NULL";
		break;

	case 2: 														// non active
		$sDbFilter = "AND cc.deleted IS NOT NULL";
		break;
} // switch


$sSql		= " SELECT cc.*,
					lov_clients.role,
					lov_clients.LfdNr,
					lov_clients.Name,
					lov_clients.Town,
					lov_clients.ZipCode,
					lov_clients.Street,
					lov_clients.HouseNo,
					lov_clients.Country,
					lov_clients.Bankname,
					lov_clients.Contact		AS BaseContact,
					lov_clients.TelNr		AS BaseTelNr, 
					lov_clients.TelNr2		AS BaseTelNr2, 
					lov_clients.Email		AS BaseEmail 
					FROM client_clients		AS cc
					LEFT JOIN lov_clients ON lov_clients.ID = cc.fk_client
					WHERE cc.fk_owner = ". $nClientID ." 
					". $sDbFilter ."
					". $sDbOrder ." 
			;";
//ProtocN("MyBrokers: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
$db  	 = new db();
$aDbData = $db->GetDBAssoc($sSql);
unset($db);
$nAnzahl = sizeof($aDbData);


//---
//- HTML Start Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);		// HTML Header aufbauen (lib)
OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, $nDsnr, $_GET['m'], $nReceiveID);	// HTML Body mit Buttons erzeugen (lib)

if ($bClientFix)
	SelectFilter($nMenuID, $nFilter, $sOriginalFile, 'broker');
else
	SelectReeder($nMenuID, $nClientID, $sOriginalFile, $nFilter, 'broker');

echo "<TR><TD>\n";

if ($nClientID > 0)													// Tabelle anzeigen
{
	OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, $sMode, $bReadOnly, 3, $nFilter);


//---
//- Agent Eigener Daten-/Tabellenbereich
//---
	DisplayRows($aBerechtigung, $nBerID, $nMenuID, $aDbData, $aDbFields, $aColumnheader, $bReadOnly, $nDsnr, false);


//---
//- HTML End Bereich erzeugen
//---
	HtmlTabHeaderFoot();
}

OwnHtmlBodyFoot($nSeite, $sDbOrder, $nFilter);						// Body Ende
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 

//---------------------------------------------------------------------------
//- Name		:	DisplayRows												-
//- Descript	:	HTML Tabelle fuer Reeder Verwaltung erzeugen			-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(array)	 $aOrigDbData	- Assoziat. Array aus DB Daten	-
//-					(array)  $aDbFields		- DB Feldnamen (tab.namen)		-
//-					(array)  $aColumnheader - Tabellenbezeichnungen			-
//-					(bool)	 $bReadOnly		- Datenfelder nur lesen / edit	-
//-					(int)	 $nDsnr			- Datensatznummer fuer Edit		-
//-					(bool)	 $bTerms		- Button Terms anzeigen			-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.4.2011 - B. Fischer									-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//-					10.12.2012 - B. Fischer									-
//-						- button_tiny gegen button_border ausgetauscht		-
//---------------------------------------------------------------------------

function DisplayRows($aBerechtigung, $nBerID, $nMenuID, $aOrigDbData, $aDbFields, $aColumnheader, $bReadOnly, $nDsnr, $bTerms = false)
{
	$sOriginalFile  = basename(__FILE__);
	$nZeile 		= 0;
	$nOffset 		= 0;

	$aDbData = $aOrigDbData;	
	foreach($aDbData as $nDbKey => $aDbEntry)
	{
		echo "	<TR>\n";
		$nId1 = $aDbEntry['ID'];									// ID
		$nId2 = $aDbEntry['fk_client'];								// client ID

		foreach ($aDbFields as $nKey => $sFn)
		{
			$sType 		= "text";									// default Textfeld
			$sText		= "";										// Ausgabetext
			$sStyle2 	= "";										// Style
			$sOption 	= "";										// Option
			$nShowArt	= 0;										// 0 = Anzeige, 1 = Inputfield

			if ($nZeile % 2 == 0)
				$sStyleFirst = "'";
			else 
				$sStyleFirst = "'background-color:Gainsboro;";

			$sText = $aDbEntry[$sFn];		

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "ID":
					$sStyle2 	= "width:30px;";
					break;

				case "LfdNr":
					$sStyle2 	= "width:30px;";
					$sText		= $aDbEntry['role'] . $sText;
					break;

				case "Name":
					$sText		= htmlentities((string) $sText);
					$sStyle2 	= "width:300px;";
					break;

				case 'Street':										// separate Hausnummer anhaengen
					$sText .= ' ' . $aDbEntry['HouseNo'];
					break;

				case "deleted":
					$sStyle2 	= "width:30px;";
					break;

				case 'TelNr':
				case 'TelNr2':
					$sText = str_replace('/', ' ', (string) $sText);

				default:
					$sStyle2 	= "width:100px;white-space:nowrap;";
					break;
			} // switch

			$sStyle = "style=". $sStyleFirst . $sStyle2 ."'";
			switch ($sFn) 
			{
				case 'deleted':
					if ($sText != '')
						echo "<TD ". $sStyle ." align=center><img src=\"images/nok.jpg\" border=0></TD>\n";
					else
						echo "<TD ". $sStyle ." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";
					break;

				default:
					echo "<TD ". $sStyle .">". $sText ."</TD>\n";
					break;
			} // switch $sFn

		} // foreach

		$sM = isset($_GET['m']) && $_GET['m'] != '' ? $_GET['m'] : '0';
		$sStyle = "style=". $sStyleFirst . "'";

		// Button Details
		echo "<TD class='width_button_bordero' ". $sStyle .">\n";
		echo "<input class='button_border' ". $sStyle ." type='button' value='Details' name='Details' onclick=\"javascript:perform('details', '". $nId1 ."', '". $nId2 ."');\">\n";
		echo "</TD>\n";

		if ($bTerms)												// Button Terms
		{
			echo "<TD class='width_button_bordero' ". $sStyle .">\n";
			echo "<input class='button_border' ". $sStyle ." type='button' value='Terms' name='Terms' onclick=\"javascript:perform('terms', '". $nId1 ."', '". $nId2 ."');\">\n";
			echo "</TD>\n";
		}

		if ($aBerechtigung[$nBerID]['RW'] == 1)	
		{
			//echo "<TD class='width_button_bordero' $sStyle><a href='javascript:perform(\"delete\",\"". $nId1 ."\",\"". $sM ."\");'>delete</a></TD>\n";
			echo "<TD class='width_button_bordero' ". $sStyle .">\n";

			if ($aDbEntry['deleted'] == '')
				echo "<input class='button_border' ". $sStyle ." type='button' value='disable' name='delete' onclick=\"javascript:perform('delete', '". $nId1 ."', '". $nId2 ."');\">\n";
			else
				echo "<input class='button_border' ". $sStyle ." type='button' value='enable' name='activate' onclick=\"javascript:perform('undelete', '". $nId1 ."', '". $nId2 ."');\">\n";

			echo "</TD>\n";
		} 
		else 
		{
			echo "<TD class='width_button_bordero' ". $sStyle .">&nbsp;</TD>\n";
		}

		echo "	</TR>\n";
		$nZeile++;
	} // foreach

} // DisplayRows()


//---------------------------------------------------------------------------
//- Name		:	DeleteMe												-
//- Descript	:	Datensatz als geloescht kennzeichnen					-
//- Args		:	(int)	 $nDsnr		- Datensatznummer					-
//- 			:	(int)	 $nUID		- User ID							-
//- Ret-Values	:	(string) $sRetValue	- Fehlertext oder leer wenn ok		-
//- created		:	  6.04.2011 - B. Fischer								-
//- changes		:															-
//---------------------------------------------------------------------------

function DeleteMe($nDsnr, $nUID)
{
	global $bSqlExecAUS;

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");

	$sRetValue = "";
	$sSql 		= "UPDATE client_clients SET deleted = CURRENT_TIMESTAMP, deletedBy = ". $nUID ." WHERE ID = ". $nDsnr .";";
	//ProtocN("MyBrokers: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);
	}

	return $sRetValue;
} // DeleteMe()


//---------------------------------------------------------------------------
//- Name		:	UnDeleteMe												-
//- Descript	:	Loeschmarkierung beim DS zuruecksetzen					-
//- Args		:	(int)	 $nDsnr		- Datensatznummer					-
//- Ret-Values	:	(string) $sRetValue	- Fehlertext oder leer wenn ok		-
//- created		:	18.01.2013 - A.Bruckardt								-
//- changes		:															-
//---------------------------------------------------------------------------

function UnDeleteMe($nDsnr)
{
	global $bSqlExecAUS;

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");

	$sRetValue = "";
	$sSql 		= "UPDATE client_clients SET deleted = NULL, deletedBy = NULL WHERE ID = ". $nDsnr .";";
	//ProtocN("MyBrokers: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);
	} 

	return $sRetValue;
} // UnDeleteMe()


//---------------------------------------------------------------------------
//- Name		: 	OwnHtmlBody												-
//- Descript	:	HTML Body erzeugen										-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion.. -
//- 				(string) $sTitle		- HTML Seitentitel				-
//-					(bool) 	 $sMode			- Bearbeitungsmodus				-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(string) $sHelpFile		- Hilfetext Dateiname			-
//-					(string) $sMsg			- Message (optional)			-
//-         	    (string) $sBodyFunction - Funktion, wird mit BODY aufger-
//-					(string) $nWert			- Wert fuer JS Funktion			-
//-					(int)	 $nReceiveID	- Neue ID aus Insert in DB		-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.04.2011 - B. Fischer									-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//-					 2.10.2013 - B. Fischer									-
//-						- Separate Helpfiles je Role 						-
//-					20.10.2014 - B. Fischer									-
//-						- $bMrqHelp, $bPmscHelp, $bSmHelp zugefuegt			-
//---------------------------------------------------------------------------

function OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile = "", $sMsg = "", $sWert = "", $sMenu = "", $nReceiveID)
{
	$sBodyFunction = null;
 global $sBgColor;
	global $sBgColor2;
	global $bMrqHelp;
	global $bPmscHelp;
	global $bSmHelp;
	$nDefIdx = 1;

	$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);			// Userdaten in Array ablegen
	//DebugArray($aUserData, "aUserData");							// Debug Ausgabe
	$sRoleID	= $aUserData[$nDefIdx]['role'];						// Role ID merken

	if ($sBodyFunction == "")
	{
		if ($sBgColor2 != "")
			echo "<body style='background:linear-gradient(". $sBgColor .", ". $sBgColor2 .") no-repeat; background-size: 100% auto; min-height: 100%;'>\n";
		else
			echo "<body style='background-color:". $sBgColor .";'>\n";
	}
	else 
		echo $sBodyFunction;

	echo "		<form name='cc' method=post action=". $sOriginalFile .">\n";
	echo "<table class=ohne_rahmen>\n";

	echo "	<TR>\n";
	echo "		<TD class=ohne_rahmen>&nbsp;\n";
	if ($sMode != "edit" && $sMode != "insert")
		echo "			<input type='button' value='Back' class='button'  onclick=\"return funUnloadMe();\">\n";

	if ($aBerechtigung[$nBerID]['RW'] == 1)
		if ($sMode != "edit" && $sMode != "insert")
			echo "			<input type='button' value='Add new broker' class='button' onclick=\"return perform('insert', 'wonder1', 'wonder2');\">\n";

	if ($sHelpFile != "")
	{
		$sHelpFileName = match ($sRoleID) {
      CLIENT_REEDER, CLIENT_BROKER => $bSmHelp == true ? "S_".$sHelpFile : "",
      CLIENT_PMSC => $bPmscHelp == true ? "P_".$sHelpFile : "",
      default => $bMrqHelp == true ? "M_".$sHelpFile : "",
  }; // switch

		if ($sHelpFileName != "")
			echo "<input type='button' value='Help' class='menu_help' onclick=\"window.open('help/". $sHelpFileName .".pdf');\">\n";
	}

	echo "		</TD>\n";
	echo "	</TR>\n";

	echo "	<TR>\n";
	echo "		<TD class='ohne_rahmen' height='40' valign='bottom'>\n";
	echo "			<span class='title text_schatten' id='title'>&nbsp;&nbsp;". $sTitle ."</span>\n";
	echo "		</TD>\n";
	echo "	</TR>\n";
	echo "	<TR>\n";

	if ($sMsg != "")
	{
		echo "		<TD class='ohne_rahmen' height='40px' valign='bottom'>\n";
		echo "			<span class='error' id='error'> ". $sMsg ." </span>\n";
		echo "		</TD>\n";
	}
	echo "	</TR>\n";
} // OwnHtmlBody()


//---------------------------------------------------------------------------
//- Name		:	OwnHtmlTabHeader										-
//- Descript	:	Tabellen Header fuer HTML Page erzeugen					-
//-					bzw. Spaltenueberschriften erzeugen.					-
//-																			-
//-				ACHTUNG. Aufgrund der vielen speziellen Besonderheiten		-
//-							kann nicht auf die LIB Funktion zurueck-		-
//-							gegriffen werden, sondern gibt es hier die 		-
//-							eigene Version									-
//-																			- 
//- Args		:	(string) $sName			- Name der HTML Page/Funktion...-
//- 				(array)  $aColumnheader	- Spaltenueberschriften			-
//-					(array)	 $aDbFields		- Datenbankfelder				-
//-					(bool)	 $bReadOnly		- Nur Anzeige					-
//-					(string) $sFilter		- Filterwert fuer evtl. sort	-
//-					(bool)	 $bExport		- File Format					-
//- Ret-Values	:	keine (void)											-
//- created		:	  6.04.2011 - B. Fischer								-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//---------------------------------------------------------------------------

function OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, $sMode, $bReadOnly = false, $nAnzahlLeer = 2, $sFilter = "", $bExport = false)
{
	$bExport == true ? $nBorder = 1 : $nBorder = 0;
	$sMode == "insert" ? $bReadOnly = false : '';
	echo "<table class='table' style='margin-top:10px' border=". $nBorder .">\n";
 	echo "	<thead ><TR>\n";


//---
//- Tabellenspalten (Ueberschriften) ausgeben
//---
 	foreach ($aColumnheader as $nKey => $sHeader) 
 	{
 		switch ($aDbFields[$nKey])
 		{
 			default:
 				$sFn = $aDbFields[$nKey];
 				break;
 		} // switch

		echo "<TH class='tabheader' style='vertical-align:top;text-align:left;'>". $sHeader ."";
 		echo "<div  align='right' style='border-top-style:solid;border-top-width:1px;border-top-color:Gainsboro;'>".
				 "<a href=\"javascript:funOrder_Company('". $sFn ."','". $sFilter ."','". $_GET['m'] ."');\"><img src='images/pfeil_oben_b.gif' border=0></a>".
				 "&nbsp;<a href=\"javascript:funOrder_Company('". $sFn ."%20DESC','". $sFilter ."','". $_GET['m'] ."');\"><img src='images/pfeil_unten_b.gif' border=0></a>".
				 "</div>";
		echo "</TH>\n";
 	} // foreach


//---
//- Tabellenverlaengerung fuer z.B. Buttons 
//---
	echo "	<TH class='tabheader' colspan='$nAnzahlLeer' style='vertical-align: top;'>&nbsp;</TH>\n";

	echo "	</TR></thead>\n";
} // OwnHtmlTabHeader()


//---------------------------------------------------------------------------
//- Name		: 	OwnHtmlBodyFoot											-
//- Descript	:	HTML Tab Header Ende									-
//- Args		:	(int) $nSeite		- aktuelle Seitennummer				-
//- Ret-Values	:	keine (void)											-
//- created		:	 1.07.2009 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function OwnHtmlBodyFoot($nSeite, $sDbOrder = '', $sFilter = '')
{
	echo "		</TABLE>\n";
	echo "<input type='hidden' name='Seite' id='Seite' value=". $nSeite .">\n";

	if ($sDbOrder != '')											// aktuelle Sortierung merken
		echo "<input type='hidden' name='orderby' id='orderby' value='". $sDbOrder ."'>\n";

	if ($sDbOrder != '')											// aktuellen Filter merken
		echo "<input type='hidden' name='filter' id='filter' value='". $sFilter ."'>\n";

	echo "		</form>\n";
	echo "	</body>\n";
} // OwnHtmlBodyFoot()


//---------------------------------------------------------------------------
//- Name		:	SelectFilter											-
//- Descript	:	Filter Selektion										-
//- Args		:	(int)	$nMenuID		- Menu ID						-
//-					(int)	 $nFilerID		- Filter ID						-
//-					(string) $sOriginalFile - Dieses File 					-
//-					(string) $sWhat			- Filter						-
//- Ret-Values	:	keine (void)											-
//- created		:	 1.07.2009 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SelectFilter($nMenuID, $nFilterID, $sOriginalFile, $sWhat)
{
	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)

	$aData = ['all', 'enabled', 'disabled'];

	echo "<TR><TD class='norm_text ohne_rahmen'>Show ". $sWhat .":\n";
	echo "<SELECT class='width_100px' name='filter' id='filter' onchange='FilterChanged(this);'>\n";

	foreach ($aData AS $nKey => $sText)
	{
		$sSelect = $nFilterID == $nKey ? 'selected' : '';
		echo "<OPTION value='$nKey' $sSelect>$sText</OPTION>\n";
	} // foreach

	echo "</select>\n";
	echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
	echo "</TD>\n";
	echo "</TR>\n";
} // SelectFilter()


//---------------------------------------------------------------------------
//- Name		:	SelectReeder											-
//- Descript	:	HTML Selectionsbox (DropDown) Reeder					-
//- Args		:	(int) 	 $nMenuID		- Menue ID						-
//-					(int) 	 $nUserID		- User ID						-
//-					(string) $sOriginalFile	- Dieser Filename hier			-
//- Ret-Values	:	keine (void)											-
//- created		:	31.08.2010 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SelectReeder($nMenuID, $nReederID, $sOriginalFile, $nFilterID, $sWhat)
{
	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)

	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		deleted IS NULL 
								AND activated IS NOT NULL 
								AND role = '" . CLIENT_REEDER . "' 
					ORDER BY	Name
				;";	
	//ProtocN("MyBrokers: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aDatas	= $db->GetDBAssoc($sSql);
	unset($db);

	echo "<TR><TD class='norm_text ohne_rahmen'> Select ship manager:\n";
	echo "<SELECT class='width_180px' name='reeder' id='reeder' onchange='ClientChanged(this);'>\n";
	echo "<OPTION value=''>&nbsp;</OPTION>\n";

	$bSelected = false;

	foreach ($aDatas AS $aData)
	{
		if ($nReederID == $aData['ID']) 
		{
			$sSelect = " selected";
			$bSelected = true;
		}
		else
			$sSelect = "";

		echo "<OPTION value='". $aData['ID'] ."' ". $sSelect ."> ". htmlentities((string) $aData['Name']) ."</OPTION>\n";
	} // foreach

	echo "</select>\n";

	$aData = ['all', 'enabled', 'disabled'];	
	echo "&nbsp;&nbsp;Show ". $sWhat .":\n";
	echo "<SELECT class='width_100px' name='filter' id='filter' onchange='FilterChanged(this);'>\n";

	foreach ($aData AS $nKey => $sText)
	{
		$sSelect = $nFilterID == $nKey ? 'selected' : '';
		echo "<OPTION value='". $nKey ."' ". $sSelect .">". $sText ."</OPTION>\n";
	} // foreach
	echo "</select>\n";

	echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
	echo "</TD></TR>\n";
} // SelectReeder()


//---------------------------------------------------------------------------
//- Name		:	ReadReeder												-
//- Descript	:	Reeder aus DB lesen										-
//- Args		:	(int) 	 $nReederID		- Reeder ID						-
//- Ret-Values	:	(string) Reedername										-											-
//- created		:	31.08.2010 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function ReadReeder($nReederID)
{

	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		role = '" . CLIENT_REEDER . "' 
					AND 		ID = ". $nReederID ."
				;";	
	//ProtocN("MyBrokers: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aData[1]['Name'];
} // ReadReeder()


//---------------------------------------------------------------------------
//- Name		:	DisplayReeder											-
//- Descript	:	Reeder anzeigen											-
//- Args		:	(int) 	 $nReederID		- Reeder ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	31.08.2010 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function DisplayReeder($nReederID)
{
	echo "<TR>";
	echo "<TD class='text_bold ohne_rahmen'>";
	echo htmlentities((string) ReadReeder($nReederID));
	echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
	echo "</TD>";
	echo "</TR>\n";
} // DisplayReeder()


?>