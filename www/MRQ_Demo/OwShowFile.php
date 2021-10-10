<?php
//---------------------------------------------------------------------------
//- Name	:	OwShowfile.php												-
//- Descript:	Open Window Show File (Office Files anzeigen)				-
//- created	:	24.03.2014 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
GetFileName();
SelectRegion();
*/

require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');									// Lib Funktionen

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "OwShowFile";										// Name HTML Funktion
$sHelpFile		= "";												// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET['mode'];									// Modus uebernehmen
$nDsnr			= $_GET['key'];										// Datensatznummer
$sTitle			= "OpenWindowShowFile";								// Fenstertitel
$bDeb			= false;											// Debugschalter
$sReadOnly		= true;												// Read Only Flag
$sMsg			= "";												// Fehlernachrichten
$nDefIdx		= 1;												// Default Index


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['p']) 	&& $_GET['p']	!= "" ? $sPath 	= $_GET['p'] 	: $sPath = "";
isset($_GET['f']) 	&& $_GET['f']	!= "" ? $sFile 	= $_GET['f'] 	: $sFile = "";
$sFileName = $sPath.$sFile; 

//---
//- JavaScript
//---
$sJs =  "
		";

sleep(2);
Send2Export($sFileName);
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);		// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sOriginalFile, $sMode, $sHelpFile, $sMsg, $sBodyFunction);

//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)


?>