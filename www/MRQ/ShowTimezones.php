<?php

//---------------------------------------------------------------------------
//- Name	:	ShowTimezones.php											-
//- Descript:	Zeitzonen anzeigen											-
//- created	:	26.07.2013 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------

define('AUTOSUGGEST', true); 										// Autosuggest einbinden
define('XBTOOLTIP', true); 											// XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ShowTimezonesOut();
SelectTimeZone();
GetTimezone();
*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "ShowTimezones";								// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "ShowTimezones";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sStep 				= $_GET['step'];								// Blaetterfunktion
$sCoId				= $_GET['key'];									// Datensatznummer
$sTitle				= "Timezones";									// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- Userdaten festhalten
//---
$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);				// Userdaten in Array ablegen


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['z']) && $_GET['z'] != "" ? $nZone	= $_GET['z'] : $nZone = "";


//---
//- JavaScript
//---
$sJs =  "

			function SelTimezone(sZone)
			{
				self.location='ShowTimezones.php?B=". $nMenuID ."&z='+sZone+'';
			} 


		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile);
ShowTimezonesOut($aBerechtigung, $nBerID, $nMenuID, $sName, $nZone);

//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		:	ShowTimezonesOut										-
//- Descript	:	Anzeigen der Zeitzonen 									-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sZone			- Zone							-
//- Ret-Values	:	keine (void)											-
//- created		:	26.07.2012 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ShowTimezonesOut($aBerechtigung, $nBerID, $nMenuID, $sName, $nZone)
{
	SelectTimeZone($nZone);

	if ($nZone != "")
	{
		$aZonen = GetTimezone();

		HTMLSpaceline("ohne_rahmen", 2, 0, 5);													// Leerzeile
		HtmlTrOpen();																			// TR oeffnen
		HtmlMakeLabel("Continent", "ohne_rahmen text_bold contract_info_bg"); 					// Label Continent
		HtmlMakeLabel($aZonen[$nZone]['continent'], "ohne_rahmen text_bold contract_info_bg");	// Continent
		HtmlTrClose();																			// TR schliessen

		HtmlTrOpen();																			// TR oeffnen
		HtmlMakeLabel("City", "ohne_rahmen text_bold contract_info_bg"); 						// Label City
		HtmlMakeLabel($aZonen[$nZone]['city'], "ohne_rahmen text_bold contract_info_bg");		// City
		HtmlTrClose();																			// TR schliessen

		HtmlTrOpen();																			// TR oeffnen
		HtmlMakeLabel("Subcity", "ohne_rahmen text_bold contract_info_bg");						// Label Subcity
		HtmlMakeLabel($aZonen[$nZone]['subcity'], "ohne_rahmen text_bold contract_info_bg");	// Subcity
		HtmlTrClose();																			// TR schliessen

		HtmlTrOpen();																			// TR oeffnen
		HtmlMakeLabel("Date", "ohne_rahmen text_bold contract_info_bg");						// Label Date
		HtmlMakeLabel($aZonen[$nZone]['Tag'], "ohne_rahmen text_bold contract_info_bg");		// Date
		HtmlTrClose();																			// TR schliessen

		HtmlTrOpen();																			// TR oeffnen
		HtmlMakeLabel("Time", "ohne_rahmen text_bold contract_info_bg");						// Label Time
		HtmlMakeLabel($aZonen[$nZone]['Zeit'], "ohne_rahmen text_bold contract_info_bg");		// Time
		HtmlTrClose();																			// TR schliessen

		HtmlTrOpen();																			// TR oeffnen
		HtmlMakeLabel("GMT", "ohne_rahmen text_bold contract_info_bg");							// Label GMT
		HtmlMakeLabel($aZonen[$nZone]['GMT'], "ohne_rahmen text_bold contract_info_bg");		// GMT
		HtmlTrClose();																			// TR schliessen
	}
} // ShowTimezonesOut()


//---------------------------------------------------------------------------
//- Name		:	GetTimezone												-
//- Descript	:	Erzeugen des Zeitzonen Arrays							-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array) $aZonen			- Array mit Zeitzonen			-
//- created		:	26.07.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetTimezone()
{
	$aZonen = [];
 $i = 1;

	$aAllTimeZones = DateTimeZone::listIdentifiers();

	foreach ($aAllTimeZones as $sZeitzone) 
	{
		$zeitpunktzone = new DateTimeZone($sZeitzone);
		$jetzt = new DateTime(null, $zeitpunktzone);

		$sZeitzone = explode('/', $sZeitzone);
		$aZonen[$i]['continent'] = $sZeitzone[0] ?? '';
		$aZonen[$i]['city'] = $sZeitzone[1] ?? '';
		$aZonen[$i]['subcity'] = $sZeitzone[2] ?? '';
		$aZonen[$i]['Tag'] = $jetzt->format('d.m.Y');
		$aZonen[$i]['Zeit'] = $jetzt->format('H:i:s');
		$aZonen[$i]['GMT'] = $jetzt->format('P');
		$i++;
	} // foreach()

	return $aZonen;
} // GetTimezone()


//---------------------------------------------------------------------------
//- Name		:	SelectTimeZone											-
//- Descript	:	Zeitzone selektieren									-
//- Args		:	(int) $nZone		- Zonen ID							-
//- Ret-Values	:	keine (void)											-
//- created		:	26.07.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SelectTimeZone($nZone)
{
	$aZonen = GetTimezone();

	HtmlTrOpen();
	echo "<TD colspan='2' class='norm_text ohne_rahmen'> Timezone:\n";
	echo "<SELECT name='z' id='z' onchange=\"SelTimezone(this.options[this.selectedIndex].value);\">\n";
	echo "<OPTION value='0'></OPTION>\n";

	foreach ($aZonen AS $nKey => $sZeitzone) 
	{
		if ($sZeitzone['continent'] == 'Africa' || 
			$sZeitzone['continent'] == 'America' || 
			$sZeitzone['continent'] == 'Antarctica' || 
			$sZeitzone['continent'] == 'Arctic' || 
			$sZeitzone['continent'] == 'Asia' || 
			$sZeitzone['continent'] == 'Atlantic' || 
			$sZeitzone['continent'] == 'Australia' || 
			$sZeitzone['continent'] == 'Europe' || 
			$sZeitzone['continent'] == 'Indian' || 
			$sZeitzone['continent'] == 'Pacific')
		{ 
			if (!isset($sSelectcontinent)) 
				echo "<optgroup label='". $sZeitzone['continent'] ."'>". $sZeitzone['continent'] ."</optgroup>\n";
			elseif($sSelectcontinent != $sZeitzone['continent'])
				echo "<optgroup label='". $sZeitzone['continent'] ."'>". $sZeitzone['continent'] ."</optgroup>\n";

			if ($sZeitzone['city'])
			{
				$sCity = $sZeitzone['subcity'] != "" ? $sZeitzone['city'] ." / ". $sZeitzone['subcity'] : $sZeitzone['city'];
				$sSelected = ($nKey == $nZone) ? " selected" : "";
				echo "<OPTION value='". $nKey ."' ". $sSelected ."> ". $sCity ."</OPTION>\n";
			}

			$sSelectcontinent = $sZeitzone['continent'];
		}
	} // foreach
	echo "</SELECT>";
	HtmlTrClose();
} // SelectTimeZone()


?>