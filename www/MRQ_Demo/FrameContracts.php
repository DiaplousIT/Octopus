<?php
//---------------------------------------------------------------------------
//- Name	:	FrameContracts.php											-
//- Descript:	Rahmenvertraege auflisten									-
//- created	:	22.05.2013 - B. Fischer										-
//- change	:																-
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
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sRoleID			= GetUserRoleByUserId($_SESSION['UID']);		// Client Role
$sName				= "FrameContracts";								// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "";											// JavaScript File
$sHelpFile			= "FrameContracts";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nCoId				= $_GET['key'];									// Datensatznummer
$sTitle				= "Instruction Notice";							// Fenstertitel
$sBodyFunction		= "";											// Body Funktion
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");

if ($sRoleID != CLIENT_REEDER)										// Nur fuer Reeder zugelassen
	die("Not authorized to use!!");

$nCompanyId = GetCompanyIdByUserId($_SESSION['UID']);


//---
//- HTML Ueberparameter auswerten
//---


//---
//- JavaScript
//---
$sJs =  "

			function FrameContractsUnload()
			{
				window.close();
			} // FrameContractsUnload()

		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, "", $sOriginalFile, $sHelpFile, $sMsg, $sBodyFunction, $nCoId, "", "", "", "", 100);


HtmlBodyFoot($sName);												// Body Ende
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 




?>