<?php
//---------------------------------------------------------------------------
//- Name	:	InvoicePrint.php											-
//- Descript:	Invoice PDF erzeugen										-
//- created	:	14.08.2013 - B. Fischer										-
//- change	:	16.08.2013 - B. Fischer										-
//-					- SetIssue2Invoice()			zugefuegt				-
//-				20.08.2013 - B. Fischer										-
//-					- SetIssue2Invoice()			geaendert				-
//-				17.10.2013 - B. Fischer										-
//-					- SetIssue2Invoice() -> LIB verschoben					-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*

*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen
require_once ('lib/InvoiceFunctions.php');							// Lib Funktionen fuer Invoice
require_once ('lib/fpdf/fpdf.php');
require_once ('lib/fpdi/fpdi.php');
require_once ('lib/cl_InvoiceDetailsPdf.php');						// Klasse PDF fuer Invoice Details

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "InvoicePrint";								// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "InvoicePrint";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nCoId				= $_GET['key'];									// Datensatznummer
$nInvoiceId			= $_GET['iId'];									// Invoice ID
$sTitle				= "Invoices";									// Fenstertitel
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index
$sDefaultFileName	= '.pdf';										// PDF Extension


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['f'])	&& $_GET['f'] 	== "1"	? $bFinal	= true 	: $bFinal	= false;
isset($_GET['d'])	&& $_GET['d'] 	== "1"	? $bDraf	= true 	: $bDraft 	= false;
isset($_GET['i'])	&& $_GET['i'] 	== "1"	? $bIssue	= true	: $bIssue 	= false;

//DebugArrayPdf($_POST, "Postdaten");
//protocPdf("bIssue", $bIssue);

InvoicePrint($bIssue, $bDraft, $nInvoiceId, $nCoId, $bFinal);




//---
//- Funktionen ----------------------------------------
//--- 



?>