<?php

//---------------------------------------------------------------------------
//- Name	: 	lov_ship_type.php											-
//- Descript:	Aufbau der HTML Page ship type Erfassung					-
//- created	:	??		- A. Bruckardt										-
//-	change	:	16.12.2012 - B. Fischer										-
//-					- ID aus Tabelle entfernt								-
//-					- Default Sortierung nach Schiffstyp Alphabetisch		-
//-																			-
//- 			 8.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
DisplayRows();
SaveMe();
DeleteMe();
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
$sName			= "shiptypes";										// Name HTML Funktion
$sHelpFile		= "shiptypes";										// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET["mode"];									// Modus uebernehmen
$nDsnr			= $_GET["key"];										// Datensatznummer
$sTable			= "lov_ship_types";									// DB Tabellenname
$sLogTable		= "Ship Types";										// Logfile Tabelle
$sTitle			= "Ship Types";										// Tabellentitel
$sJSFileName	= "lov_ship_types";									// JavaScript File
$aColumnheader	= ["Type"];
$aDbFields		= ["ShipType"];
$sDbOrder		= "ORDER BY ";
$bReadOnly		= true;												// Default nur Tabelle anzeigen
$nSeite			= 0;												// Seitenzahl
$nMaxRows 		= 20;												// Max Anzahl Zeile pro Seite
$nAnzahl		= 0;												// Anzahl Datensaetze aus DB
$nReceiveID		= 0;

if (!isset($_GET['m']) && isset($_POST['menu']))					 // gemerkte Menuekennung wieder verwenden
	$_GET['m'] = SecureInput($_POST['menu']);


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");

//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['orderby']) && $_GET['orderby'] != "" ? $sDbOrder .= $_GET['orderby'] : $sDbOrder = " ORDER BY ShipType";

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

if ($sMode == "edit") {												// Edit aktiviert?
	$bReadOnly = false;												// Felder freigeben
}

if ($sMode == "save") {												// Save Modus?
	$nReceiveID = SaveMe($_POST, $nDsnr, $aDbFields, $sTable, $sLogTable);	// Aenderungen speichern
}

if ($sMode == "delete") {
	$sMsg = DeleteMe($nDsnr, $sTable, $nUID);
}
if ($sMode != 'edit' && $sMode != 'insert') {
	$nDsnr = 0;
	$bSort = true;
} else {
	$bSort = false;
}


//---
//- JavaScript
//---
$sJs =  "


	function SubmitShipTypes(mode, key) {
		document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&Seite=$nSeite&m=". $_GET['m'] ."&key='+key+'&mode='+mode;
		document.data.submit();
	} // SubmitShipTypes

	function perform(mode, key) {
		PerformShipTypes(mode, key);
	} // SubmitMe

";


//---
//- DB Vars
//---
$sSql = "SELECT * FROM $sTable WHERE deleted IS NULL ";

if ((int)$nDsnr != 0)
{
	$sSql .= " AND ID = ". $nDsnr .""; 
}
$sSql .= $sDbOrder.";";

//ProtocN("lov_ship_types: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
$db  	 = new db();
$aDbData = $db->GetDBAssoc($sSql);
unset($db);
$nAnzahl 		= sizeof($aDbData);


//---
//- HTML Start Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);		// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, '', $nDsnr, $_GET['m'], '', '', $sJSFileName);	// HTML Body mit Buttons erzeugen (lib)
HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, '', 3, '', '', $bSort, $bReadOnly);


if ($sMode == "insert")												// Neuen Satz einfuegen
{
	echo "<TD> &nbsp; </TD>\n";
	echo "<TD> <input style='width:300px;' type='text' name='ShipType'	id='ShipType'   	 	value=''>				 </TD>\n";
	echo "<TD class='width_button_bordero' $sStyle>\n";
	echo "<input class='button_border' $sStyle type='button' value='save' name='save' onclick=\"javascript:perform('save','". $nId ."');\">\n";
	echo "</TD>\n";
	echo "<TD class='width_button_bordero' $sStyle>\n";
	echo "<input class='button_border' $sStyle type='button' value='cancel' name='cancel' onclick=\"javascript:perform('cancel','". $nId ."');\">\n";
	echo "</TD>\n";
	echo "<TD class='info' id='checking'>&nbsp;</TD>\n";
	$nDsnr = -1; 													// Kennzeichen fuer DisplayRows dass es sich um ein INSERT handelt
}


//---
//- Eigener Daten-/Tabellenbereich
//---
DisplayRows($aBerechtigung, $nBerID, $nMenuID, $aDbData, $aDbFields, $aColumnheader, $bReadOnly, $nDsnr, $position, $nSeite, $nAnzahl, $nMaxRows, $nReceiveID);


//---
//- HTML End Bereich erzeugen
//---
HtmlTabHeaderFoot();
HtmlMakeInputField("menu", "hidden", "", $_GET['m'], true);			// Menuekennung merken
HtmlBodyFoot($sName);												// Body Ende
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	DisplayRows												-
//- Descript	:	HTML Tabelle fuer Agent Verwaltung erzeugen				-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(array)	 $aOrigDbData	- Assoziat. Array aus DB Daten	-
//-					(array)  $aDbFields		- DB Feldnamen (tab.namen)		-
//-					(array)  $aColumnheader - Tabellenbezeichnungen			-
//-					(bool)	 $bReadOnly		- Datenfelder nur lesen / edit	-
//-					(int)	 $nDsnr			- Datensatznummer fuer Edit		-
//-					(string) $sPosition		- Position fuer Rechte			-
//-					(int)	 $nSeite		- Seitenzahl (blaettern)		-
//-					(int)	 $nAnzahl		- Ges Anzahl Datensaetze		-
//-					(int)	 $nMaxRows		- Max Anzahl Zeilen anzeigen	-
//-					(int)	 $nReceiveID	- Agent ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.4.2011 - B. Fischer									-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//---------------------------------------------------------------------------

function DisplayRows($aBerechtigung, $nBerID, $nMenuID, $aOrigDbData, $aDbFields, $aColumnheader, $bReadOnly, $nDsnr, $sPosition, $nSeite, $nAnzahl, $nMaxRows, $nReceiveID)
{
	$sOriginalFile  = basename(__FILE__);
	$nZeile 		= 0;
	$nOffset 		= 0;

	$aDbData = $aOrigDbData;

	foreach($aDbData as $nDbKey => $aDbEntry)
	{
		echo "	<TR>\n";
		$nId		= $aDbEntry['ID'];								// Bnr ID

		foreach ($aDbFields as $nKey => $sFn)
		{
			$sType 		= "text";									// default Textfeld
			$sText		= "";										// Ausgabetext
			$sStyle2 	= "";										// Style
			$sOption 	= "";										// Option
			$nShowArt	= $bReadOnly ? 0 : 1;						// 0 = nur Anzeige, 1 = Inputfield

			if ($nZeile % 2 == 0)
				$sStyleFirst = "'";
			else 
				$sStyleFirst = "'background-color:Gainsboro;";

			$sText = $aDbEntry[$sFn];		

			switch ($sFn)											// Auswerten den Feldnamens
			{
				default:
					$sStyle2 	= "width:300px;white-space:nowrap;";
					break;
			} // switch

			$sStyle = "style=". $sStyleFirst . $sStyle2 ."'";

			if ($nShowArt == 0)
			{
				echo "<TD ". $sStyle .">". $sText ."</TD>\n";
			}
			else
			{
				if ($nDsnr == $nId)
				{
					echo "<TD><input type=text ". $sStyle ." name='". $sFn ."' id='". $sFn ."' value='". $sText ."' ". $sOption ."></TD>\n";
				}
				else
					echo "<TD ". $sStyle .">". $sText ."</TD>\n";
			}
		} // foreach

		$sStyle = "style=". $sStyleFirst . "'";
		if ($bReadOnly == true)
		{
			if ($aBerechtigung[$nBerID]['RW'] == 1 && $nDsnr == 0)
			{
				echo "<TD class='width_button_bordero' $sStyle>\n";
				echo "<input class='button_border' $sStyle type='button' value='edit' name='edit' onclick=\"javascript:perform('edit','". $nId ."');\">\n";
				echo "</TD>\n";
				echo "<TD class='width_button_bordero' $sStyle>\n";
				echo "<input class='button_border' $sStyle type='button' value='delete' name='delete' onclick=\"javascript:perform('delete','". $nId ."');\">\n";
				echo "</TD>\n";
			} else {
				echo "<TD class='width_button_bordero' $sStyle colspan='3'>&nbsp;</TD>\n";
			}
		}
		else
		{
			if ($nDsnr == $nId)
			{
				// save
				echo "<TD class='width_button_bordero' $sStyle>\n";
				echo "<input class='button_border' $sStyle type='button' value='save' name='save' onclick=\"javascript:perform('save','". $nId ."');\">\n";
				echo "</TD>\n";
				// cancel
				echo "<TD class='width_button_bordero' $sStyle>\n";
				echo "<input class='button_border' $sStyle type='button' value='cancel' name='cancel' onclick=\"javascript:perform('cancel','". $nId ."');\">\n";
				echo "</TD>\n";
				// checking data
				echo "<TD ". $sStyle ." class='info' id='checking'>&nbsp;</TD>\n";
			} else {
				echo "<TD class='width_button_bordero' $sStyle colspan='3'>&nbsp;</TD>\n";
			}
		}	
		echo "	</TR>\n";
		$nZeile++;
	} // foreach

	echo "<input type='hidden' name='Seite' id='Seite' value=". $nSeite .">";
	echo "<input type='hidden' name='receiveid' id='receiveid' value=". $nReceiveID .">";
} // DisplayRows()


//---------------------------------------------------------------------------
//- Name		:	SaveMe													-
//- Descript	:	Im HTML Formular erfasste Daten in DB Speichern			-
//- Args		:	(array)	 $aPostData		- Daten aus Formular (POST)		-
//-					(int)	 $nDsnr			- Datensatznummer				-
//-					(array)  $aDbFields		- DB Feldnamen (tab.namen)		-
//-					(string) $sTable		- DB Tabellenname				-
//-					(string) $sLogTable		- fuer Stammdatenprotokoll		-
//- Ret-Values	:	(bool) true = ok, false = Datenbankfehler				-
//- created		:	 6.04.2011 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SaveMe($aPostData, $nDsnr, $aDbFields, $sTable, $sLogTable)
{
	$nReceiveId = null;
    global $bSqlExecAUS;
	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");

	//DebugArray($aPostData);										// Debugausgabe des Arrays

	$sType		= SecureInput($aPostData['ShipType']);
	$sType		= trim((string) $sType);

	if (($nDsnr == 0 || $nDsnr == "") && $sType != '')
	{

		$sSql = "INSERT INTO ". $sTable ." 
							(	
								ShipType 
							) 
					VALUES 	(	
								'". $sType ."'
							);";
		//ProtocN("lov_ship_types: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			$nReceiveId	= $db->insert_id();
			unset($db);

			if ($aDbResult == false)
				return 0;
		}

		WriteStProt("Table: ". $sLogTable ." ". $sType ." created");
		return $nReceiveId;
	}
	else
	{
		$sSql = "UPDATE 	". $sTable ."  
					SET 	ShipType 	= '". $sType ."'
					WHERE 	ID=". $nDsnr .";";

		//protoc("SaveMe UPDATE: sSql", $sSql, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			unset($db);

			if ($aDbResult == false)
				return 0;
		}

		WriteStProt("Table: ". $sLogTable ." ". $sType ." changed");
		return 0;
	}
} // SaveMe()


//---------------------------------------------------------------------------
//- Name		:	DeleteMe												-
//- Descript	:	Ship Type Eintrag als geloescht kennzeichnen			-
//- Args		:	(int)	 $nDsnr		- Datensatznummer					-
//-  			:	(string) $sTable	- Tabellenname						-
//-  			:	(int) 	$nUID		- User ID							-
//- Ret-Values	:	(string) $sRetValue	- Fehlertext oder leer wenn ok		-
//- created		:	  6.04.2011 - B. Fischer								-
//- changes		:															-
//---------------------------------------------------------------------------

function DeleteMe($nDsnr, $sTable, $nUID)
{
	global $bSqlExecAUS;

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");

	$sRetValue = "";
	//printf("DeleteMe: nDsnr=(%s)<br>\n", $nDsnr);

	$sSql 		= "UPDATE $sTable SET deleted = CURRENT_TIMESTAMP, deletedBy = $nUID WHERE ID = $nDsnr;";
	//ProtocN("lov_ship_types: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);
	}

	return $sRetValue;
} // DeleteMe()

?>