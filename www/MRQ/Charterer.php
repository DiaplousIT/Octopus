<?php
//---------------------------------------------------------------------------
//- Name	:	Charterer.php												-
//- Descript:	Stammdaten Charterer										-
//- created	:	12.11.2015 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------

//define('AUTOSUGGEST', true); 										// Autosuggest einbinden
//define('XBTOOLTIP', true); 										// XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ChartererOut();
ChartererSave();
SelectReeder();
*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

// ShowGET();
// ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "Charterer";									// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "Charterer";									// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sStep 				= $_GET['step'];								// Blaetterfunktion
$sDsId				= $_GET['key'];									// Datensatznummer
$sTitle				= "Alternative Guardcon Address";				// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index
$nReederID			= 0;											// Reeder ID


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- Userdaten festhalten
//---
$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);				// Userdaten in Array ablegen
$sRoleID	= $_SESSION['Role'];									// Role ID merken
//DebugArray($aUserData, "Charterer - ". __FUNCTION__ ." - ". __LINE__ ." - aUserData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '')
	$nReederID = $aUserData[$nDefIdx]['fk_company'];


clearstatcache();													// Cache loeschen


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['c'])	&& $_GET['c'] 	!= ""	? $nReederID	= SecureInput($_GET['c'])	: "";

$nAktivFilter = 0;													// alle anzeigen

$aTmpArg['key']			= $sDsId;
$aTmpArg['ReederId']	= $nReederID;


if ($sMode == "save")												// Save Modus
	$sMsg = ChartererSave($_POST, $sDsId);							// Daten Speichern

clearstatcache();													// Cache loeschen


//---
//- JavaScript
//---
$sJs =  "

			function perform(key, nReederId, mode)	
			{
				switch (mode) 
				{
					case 'save':
					case 'edit':
					case 'new':
					case 'cancel':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&key='+key+'&mode='+mode+'&c='+nReederId+'';
						document.data.submit();
						break;
				} // switch
			}

		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "", "", "", "", "", 70, $aTmpArg);

if ($_SESSION['Role'] == CLIENT_MRQ)								// MRQ
	SelectReeder($nMenuID, $nReederID, $sRoleID, $sOriginalFile);

if ($nReederID > 0)
	ChartererOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sMode, $sOriginalFile, $sRoleID, $sDsId, $nReederID, $nAktivFilter);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	ChartererOut											-
//- Descript	:	Ausgabe der Datenerfassungsmaske fuer Charterer			-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Programm Name				-
//-					(string) $sMode				- Modus						-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(string) $sRoleID			- Role ID					-
//-					(string) $sDsId				- Datensatz ID				-
//-					(int)	 $nReederID			- Reeder ID					-
//-					(int)	 $nAktivFilter		- Filter					-
//- Ret-Values	:	keine (void)											-
//- created		:	12.11.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ChartererOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sMode, $sOriginalFile, $sRoleID, $sDsId, $nReederID, $nAktivFilter)
{
    $nZeile = 0;
	$sStyle = null;
    $aColumnheader	= ["Name", "Town", "ZipCode", "Street", "Country", "Contact", "Phone", "Email", "Active"];
	$aDbFields		= ["ChartererName", "Town", "ZipCode", "Street", "Country", "Contact", "TelNr", "Email", "Aktiv"];
	$bEditMode 		= $sMode == "edit" ? true : false;				// Edit Modus

	$aCharterer = GetCharterer($nReederID, $nAktivFilter);			// Charterer Daten einlesen
	//DebugArray($aCharterer, "Charterer - ". __FUNCTION__ ." - ". __LINE__ ." - aCharterer", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	if (((is_countable($aCharterer) ? count($aCharterer) : 0) > 0) ||									// Daten vorhanden ?
		($sMode == "new"))											//  oder Neu
	{
		HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "", 2);	// Tabelle mit Ueberschrift erzeugen (lib)

		if ($sMode == "new")												// Neuen Satz einfuegen
		{
			HtmlMakeInputField("ChartererName", "text", 	"", "", false, "", "", 			"", 1, "class='ohne_rahmen'");
			HtmlMakeInputField("Town", 			"text", 	"", "", false, "", "", 			"", 1, "class='ohne_rahmen'");
			HtmlMakeInputField("ZipCode", 		"text", 	"", "", false, "", "", 			"", 1, "class='ohne_rahmen'");
			HtmlMakeInputField("Street", 		"text", 	"", "", false, "", "", 			"", 1, "class='ohne_rahmen'");
			HtmlMakeInputField("Country", 		"text", 	"", "", false, "", "", 			"", 1, "class='ohne_rahmen'");
			HtmlMakeInputField("Contact", 		"text", 	"", "", false, "", "", 			"", 1, "class='ohne_rahmen'");
			HtmlMakeInputField("TelNr", 		"text", 	"", "", false, "", "", 			"", 1, "class='ohne_rahmen'");
			HtmlMakeInputField("Email", 		"text", 	"", "", false, "", "", 			"", 1, "class='ohne_rahmen'");
			HtmlMakeInputField("Aktiv", 		"checkbox", "", "", false, "", "checked", 	"", 1, "class='ohne_rahmen'");
			HtmlMakeInputField("save", 	 "button", "button_border", "save",   true, "", "", "onclick=\"javascript:perform('-1', '". $nReederID ."', 'save');\"", 1, "class='ohne_rahmen' style='". $sStyle ."'");
			HtmlMakeInputField("cancel", "button", "button_border", "cancel", true, "", "", "onclick=\"javascript:perform('-1', '". $nReederID ."', 'cancel');\"", 1, "class='ohne_rahmen' style='". $sStyle ."'");
			$bEditMode = true;
			$nDsnr = -1; 													// Kennzeichen fuer DisplayRows dass es sich um ein INSERT handelt
		}

		foreach($aCharterer AS $nChartererKey => $aChartererEntry)
		{
			HtmlTrOpen();											// TR Oeffnen

			foreach ($aDbFields AS $sFn)
			{
				$nId			= $aChartererEntry['ID'];			// Charterer ID
				$sStyle2		= "";								// Style
				$bCheckBox		= false;							// Checkbox type
				$sChk			= "";

				if ($nZeile % 2 == 0)
					$sStyleFirst = "background-color:Gainsboro;";
				else
					$sStyleFirst = "background-color: #FFFFFF; ";

				$sFn != "" ? $sText = $aChartererEntry[$sFn] : "";	// Wert uebernehmen

				switch ($sFn)										// Auswerten den Feldnamens
				{
					case "Aktiv":
						$bCheckBox = true;

						if ($bEditMode == true)
							$sText == 1 ? $sChk = "checked" : $sChk = "";
						break;

					default:										// Alles andere default
						$sStyle2 = "";
						break;
				} // switch

				$sStyle = $sStyleFirst . $sStyle2;					// Style

				if ($bEditMode == false)							// Nur Anzeigen
				{
					if ($bCheckBox == true)
						$sText == "1" ? $sText = "<img src='images/checkbox_checked.jpg' border=0>" : $sText = "<img src='images/checkbox_unchecked.jpg' border=0>";

					HtmlMakeLabel($sText, "norm_text ohne_rahmen", $sStyle);	// Anzeigen
				}
				else
				{
					if (($sDsId == $nId) &&							// lfd Id + Datensatz identisch
						($aBerechtigung[$nBerID]['RW'] == 1))		// Berechtigt?
					{
						$sType = $bCheckBox == true ? "checkbox" : "text";
						HtmlMakeInputField($sFn, $sType, "", $sText, false, "", $sChk, "", 1, "class='ohne_rahmen' style='". $sStyle ."'");
					}
					else
					{ 
						if ($bCheckBox == true)						// Checkbox ?
							$sText == "1" ? $sText = "<img src='images/checkbox_checked.jpg' border=0>" : $sText = "<img src='images/checkbox_unchecked.jpg' border=0>";

						HtmlMakeLabel($sText, "norm_text ohne_rahmen", $sStyle);	// Anzeigen
					}
				}
			} // foreach

			if ($bEditMode == false)								// Nur Anzeigen
				HtmlMakeInputField("edit", "button", "button_border", "edit", true, "", "", "onclick=\"javascript:perform('". $nId ."', '". $nReederID ."', 'edit');\"", 1, "class='ohne_rahmen' style='". $sStyle ."'");
			elseif (($sDsId == $nId) &&
					($aBerechtigung[$nBerID]['RW'] == 1))			// Berechtigt?
			{
				HtmlMakeInputField("save", "button", "button_border", "save", true, "", "", "onclick=\"javascript:perform('". $nId ."', '". $nReederID ."', 'save');\"", 1, "class='ohne_rahmen' style='". $sStyle ."'");
				HtmlMakeInputField("cancel", "button", "button_border", "cancel", true, "", "", "onclick=\"javascript:perform('". $nId ."', '". $nReederID ."', 'cancel');\"", 1, "class='ohne_rahmen' style='". $sStyle ."'");
			}
			else
				HtmlLeerTd(2, "ohne_rahmen", $sStyle);				// Leeres Feld

			HtmlMakeInputField("reeder", "hidden", "", $nReederID, true, "", "", "", 1);	// Reeder ID merken

			$nZeile++;												// Zeilenzaehler erhoehen
			HtmlTrClose();											// TR schliessen
		} // foreach
	}
	else
		HtmlMakeLabel("no alternative Guardcon Address found", "text_bold_rot ohne_rahmen", "");		// Anzeigen

	HtmlTabHeaderFoot();											// Tabelle schliessen
} // ChartererOut()


//---------------------------------------------------------------------------
//- Name		:	ChartererSave											-
//- Descript	:	Speichern der Charterer Daten							-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//-					(int)	 $nDsId			- Datensatz ID					-
//- Ret-Values	:	(string) $sMsg			- Fehlernachricht				-
//- created		:	12.11.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ChartererSave($aPostData, $nDsId)
{
	$sMsg = null;
    global $bSqlExecAUS;
	$sMg = "";

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData, "Charterer - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

	$nReederId		= SecureInput($aPostData['reeder']);
	$sChartererName	= SecureInput($aPostData['ChartererName']);
	$sTown			= SecureInput($aPostData['Town']);
	$sZipCode		= SecureInput($aPostData['ZipCode']);
	$sStreet		= SecureInput($aPostData['Street']);
	$sCountry		= SecureInput($aPostData['Country']);
	$sContact		= SecureInput($aPostData['Contact']);
	$sTelNr			= SecureInput($aPostData['TelNr']);
	$sEmail			= SecureInput($aPostData['Email']);

	isset($aPostData['Aktiv']) ? $nAktive = 1 : $nAktive = 0;

	if ($nDsId > 0)													// Aendern - Update
	{
		$sSql = "	UPDATE 		Charterer
						SET 	ChartererName	= '". $sChartererName ."'
								, Town			= '". $sTown ."'
								, ZipCode		= '". $sZipCode ."'
								, Street		= '". $sStreet ."'
								, Country		= '". $sCountry ."'
								, Contact		= '". $sContact ."'
								, TelNr			= '". $sTelNr ."'
								, Email			= '". $sEmail ."'
								, Aktiv			= ". $nAktive ."
						WHERE 	ID = ". $nDsId ."
								AND ClientID = ". $nReederId ."
					;";
	}
	else															// Neu Anlegen - Insert
	{
		$sSql = "INSERT INTO Charterer
							(	
								  ClientID
								, ChartererName
								, Town
								, ZipCode
								, Street
								, Country
								, Contact
								, TelNr
								, Email
								, Aktiv
							)
					VALUES 	(	
								  ". $nReederId ."
								, '". $sChartererName ."'
								, '". $sTown ."'
								, '". $sZipCode ."'
								, '". $sStreet ."'
								, '". $sCountry ."'
								, '". $sContact ."'
								, '". $sTelNr ."'
								, '". $sEmail ."'
								, ". $nAktive ."
							)
				;";
	}

	if ($bSqlExecAUS == false)										// Speichern aktiviert ?
	{
		$db = new db();
		$aDbResult = $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)									// Fehler ?
		{
			ProtocN("Charterer: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg = "Charterer: Problems occurred when saving<br>";
		}
	}
	else
		ProtocN("Charterer: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // ChartererSave()


//---------------------------------------------------------------------------
//- Name		:	SelectReeder											-
//- Descript	:	Reeder auswaehlen										-
//- Args		:	(int)	 $nMenuID		- Menue ID						-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(string) $sRoleID		- Role							-
//-					(string) $sOriginalFile	- Dieses php File				-
//- Ret-Values	:	keine (void)											-
//- created		:	12.11.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SelectReeder($nMenuID, $nReederID, $sRoleID, $sOriginalFile)
{
	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)

	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		deleted IS NULL
								AND activated IS NOT NULL
								AND role = '" . CLIENT_REEDER . "'
					ORDER BY	Name
				;";
	//ProtocN("ClientTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aDatas	= $db->GetDBAssoc($sSql);
	unset($db);
	//DebugArray($aDatas, "Charterer - ". __FUNCTION__ ." - ". __LINE__ ." - aDatas", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	HtmlTrOpen();
	echo "<TD class='norm_text ohne_rahmen'> Select ship manager:\n";
	echo "<SELECT class='width_180px' name='reeder' id='reeder' onChange=\"self.location='". $sOriginalFile ."?B=". $nMenuID ."&amp;r=". $sRoleID ."&amp;c=' + this.options[this.selectedIndex].value; return true;\">\n";
	echo "<OPTION value=''>&nbsp;</OPTION>\n";

	foreach ($aDatas AS $aData)
	{
		$sSelect = ($nReederID == $aData['ID']) ? " selected" : "";
		echo "<OPTION value='". $aData['ID'] ."' ". $sSelect ."> ". htmlentities((string) $aData['Name']) ."</OPTION>\n";
	} // foreach
	echo "</select>\n";

	echo "</TD>\n";
	HtmlTrClose();
} // SelectReeder()

?>