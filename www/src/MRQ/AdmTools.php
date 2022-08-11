<?php

//---------------------------------------------------------------------------
//- Name	:	AdmTools.php												-
//- Descript:	Admin Tools Seite											-
//- created	:	 9.04.2014 - B. Fischer										-
//- change	:	 8.01.2018 - B. Fischer										-
//-					- DeleteLoginImage() zugefuegt							-
//-					- JS:AdmToolsDeleteLoginImage() zugefuegt				-
//-					- AdminToolsOut()						geaendert		-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
AdminToolsOut();
DeleteLoginImage();
*/


require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/cl_db_mysqli.php');								// Class MySql Methoden
require_once('lib/cl_dbi.php');										// Class MySql Access
require_once('lib/functions.php');									// Funktionslib


//ShowGET();
//ShowPOST();


$bSqlExecAUS = false;												// speichern der Datensaetze (Global)


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sRoleID			= $_SESSION['Role'];							// Role ID 
$sName				= "AdminTools";									// Name HTML Funktion
$sJSFileName		= "AdminTools";									// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "AdminTools";									// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nDsnr				= $_GET['key'];									// Client ID
$sListe				= $_GET['lst'];									// zugehoeriges Listenformular von dem der Aufruf stammt
$sTitle				= "Admin Tools";								// Fenstertitel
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

if ($sRoleID != CLIENT_MRQ)											// Nur MRQ
	die("Not authorized to use!!");

strtoupper((string) GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) != "ADMIN" ? header("Location:menu.php") : "";

//ProtocN("AdmTools: ", "", false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['Dli']) && $_GET['Dli'] != "" ? $bDelLoginImage   = true		: $bDelLoginImage = false;

if ($bDelLoginImage == true)
	DeleteLoginImage();


//---
//- JavaScript
//---
$sJs =  "";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nDsnr, "", "", "", "", 40, $aTmpArg);
AdminToolsOut($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		:	AdminToolsOut											-
//- Descript	:	Ausgabe der Admin Tools									-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//- Ret-Values	:	keine (void)											-
//- created		:	 9.04.2014 - B. Fischer									-
//- change		:	 8.01.2018 - B. Fischer									-
//-						- Login Image zugefuegt								-
//---------------------------------------------------------------------------

function AdminToolsOut($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile)
{
	$nAnzTabs		= 5;
	$bAdmHtmlTxtEd	= true;

	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "AdmTools");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");					// Tab Spalten festlegen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Help Files:", "ohne_rahmen text_bold", "", 2);	// Label
	HtmlMakeInputField("UplHelpFiles", "button", "button_border", "Upload", true, "", "", "onclick=\"javascript:AdmToolsUploadHelpfiles('". $nMenuID ."', '". $sOriginalFile ."', 'AdmHelpFiles', 'Helpfiles');\"", 1, "class='ohne_rahmen'");
	HtmlLeerTd(2, "or");											// Leere Tabs
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Edit Email Alerts:", "ohne_rahmen text_bold", "", 2);	// Label
	HtmlMakeInputField("EmailAlertConf", "button", "button_border", "eMail Alert", true, "", "", "onclick=\"javascript:AdmToolsEmailAlert('". $nMenuID ."');\"", 1, "class='ohne_rahmen'");
	HtmlLeerTd(2, "or");											// Leere Tabs
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Report History:", "ohne_rahmen text_bold", "", 2);	// Label
	HtmlMakeInputField("ReportHistory", "button", "button_border", "View", true, "", "", "onclick=\"javascript:AdmToolsReportHistory('". $nMenuID ."');\"", 1, "class='ohne_rahmen'");
	HtmlLeerTd(2, "or");											// Leere Tabs
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Guardcon Page 1:", "ohne_rahmen text_bold", "", 2);	// Label
	HtmlMakeInputField("GuardconPage1", "button", "button_border", "Change", true, "", "", "onclick=\"javascript:AdmGuardconP1Change('". $nMenuID ."');\"", 1, "class='ohne_rahmen'");
	HtmlLeerTd(2, "or");											// Leere Tabs
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Login image:", "ohne_rahmen text_bold", "", 2);	// Label
	HtmlMakeInputField("UplLoginImage", "button", "button_border", "Upload", true, "", "", "onclick=\"javascript:AdmToolsUploadLoginImage('". $nMenuID ."', '". $sOriginalFile ."', 'AdmLoginImage', 'LoginImage');\"", 1, "class='ohne_rahmen'");
	HtmlMakeInputField("DelLoginImage", "button", "button_border", "Delete", true, "", "", "onclick=\"javascript:AdmToolsDeleteLoginImage('". $nMenuID ."', '". $sOriginalFile ."');\"", 1, "class='ohne_rahmen'");
	HtmlLeerTd(1, "or");											// Leere Tabs
	HtmlTrClose();													// TR Schliessen

	if ($bAdmHtmlTxtEd == true)
	{
		HtmlTrOpen();													// TR Oeffnen
		HtmlMakeLabel("HTML Text Edit:", "ohne_rahmen text_bold", "", 2);	// Label
		HtmlMakeInputField("HtmlTextEdit", "button", "button_border", "Open", true, "", "", "onclick=\"javascript:HtmlTxtEdit('". $nMenuID ."');\"", 1, "class='ohne_rahmen'");
		HtmlLeerTd(2, "or");											// Leere Tabs
		HtmlTrClose();													// TR Schliessen
	}

	HtmlSubTableEnd();												// Subtable 1te Reportzeile schliessen
} // AdminToolsOut()


//---------------------------------------------------------------------------
//- Name		:	DeleteLoginImage										-
//- Descript	:	Login Image File loeschen								-
//- Args		:	keine (void)											-
//- Ret-Values	:	keine (void)											-
//- created		:	 8.01.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function DeleteLoginImage()
{
	global $bSqlExecAUS;											// Debug Modus

	$sDelFileName = "";												// Buffer fuer Filename
	$sLoginImage1 = "images/Login.png";								// heisst entweder so
	$sLoginImage2 = "images/Login.jpg";								// oder so

	if (file_exists($sLoginImage1))									// File vorhanden ?
		$sDelFileName = $sLoginImage1;								// File zum loeschen benennen
	elseif (file_exists($sLoginImage2))								// File vorhanden ?
		$sDelFileName = $sLoginImage2;								// File zum loeschen benennen

	if ($sDelFileName != "")										// File vorhanden
	{
		if ($bSqlExecAUS == true)									// Debug Modus
			ProtocN("AdmHtmlTxtEd: sDelFileName", $sDelFileName, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		else
			unlink($sDelFileName);									// Altes Bild loeschen
	}
} // DeleteLoginImage()


?>
