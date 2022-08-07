<?php
//---------------------------------------------------------------------------
//- Name	:	AdmStartSystem.php											-
//- Descript:	Gesperrtes System wieder eroeffnen							-
//- created	:	15.05.2014 - B. Fischer										-
//- change	:	13.10.2014 - B. Fischer										-
//-					- ShowSystemMsg()	eingebunden							-
//-																			-
//-				12.12.2014 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*

*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen


//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "AdmStartSystem";									// Name HTML Funktion
$sJSFileName	= "";												// JavaScript File
$sHelpFile		= "";												// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET['mode'];									// Modus uebernehmen
$nLsId			= $_GET['key'];										// Datensatznummer
//$sTitle			= "System";// restart";									// Fenstertitel
$sReadOnly		= true;												// Read Only Flag
$sMsg			= "";												// Fehlernachrichten


$aConf   = GetConfig();												// Konfig Daten lesen
$sSysMsg = ShowSystemMsg();											// System Msg vorhanden?
//DebugArray($aConf);												// Debugausgabe des Arrays
$aTmpArg['system_activ'] = $aConf['system_activ'];
$aTmpArg['SysMsg'] 		 = $sSysMsg;


//---
//- BerechtigungsID ermitteln
//---
$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);				// Userdaten in Array ablegen
//DebugArray($aUserData, "AdmStartSystem - aUserData");


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['aSS'])	&& $_GET['aSS'] 	!= "" ? $nStartSystem	= SecureInput($_GET['aSS'])	: $nStartSystem = 0;

if ($nStartSystem == 1)
{
	SystemOeffnen();												// System oeffnen
	header("Location:Menu.php");									// SysInfo ausgeben
}


HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);		// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $sRoleID, "", "", "", "", 60, $aTmpArg);

if ($aConf['system_activ'] == 0)
{	
	if ($sSysMsg != "")
	{
		echo "<TR>\n";
		HtmlMakeLabel($sSysMsg, "sysinfo_text_rot", "", $nSpaltenAnz);			// Label anzeigen
		echo "</TR>\n";
	}

	HtmlMakeLabel("System stopped", "title text_schatten", "", 3);		// Label anzeigen
//	$sTitle	= "System stopped";										// Fenstertitel
}
else
	HtmlMakeLabel("System restarted", "title text_schatten", "", 3);		// Label anzeigen
//	$sTitle	= "System restarted";									// Fenstertitel



//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//--- 


?>