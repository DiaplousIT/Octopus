<?php

//---------------------------------------------------------------------------
//- Name	:	ShowPdfFile.php												-
//- Descript:	PDF Anzeige mit Concat mehrerer PDF Dateien					-
//- created	:	11.11.2013 - B. Fischer										-
//- change	:	14.01.2014 - B. Fischer										-
//-					- Invoice Filename wird uebergeben und nicht mehr aus	-
//-						SESSION Var genommen								-
//-				29.01.2014 - B. Fischer										-
//-					- ShowPdfFileOnly()					zugefuegt			-
//-				 9.10.2014 - B. Fischer										-
//-					- switch ($sTyp)	eingebunden							-
//-					- ShowPersWaiverPdf()				zugefuegt			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ShowPersWaiverPdf();
ShowPdfFileOnly();
ShowPdfFileOut();
*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen

require_once ('lib/PrintDivFunctions.php');							// Lib Funktionen Print
require_once ('lib/fpdf/fpdf.php');
require_once ('lib/fpdi/fpdi.php');
require_once ('lib/cl_PrintDivPdf.php');							// Klasse PDF fuer Print Details


//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "ShowPdfFile";								// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "ShowPdfFile";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sStep 				= $_GET['step'];								// Blaetterfunktion
$nContractRefId		= $_GET['key'];									// Datensatznummer
$sInvoiceFileName	= $_GET['f'];									// Invoice Filename
$nFix				= $_GET['Fix'];									// Fix Cost (Ohne Timesheet)
$sTyp				= $_GET['Typ'];									// FileTyp
$sTitle				= "Show PDF File";								// Fenstertitel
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
$sRoleID	= $_SESSION['Role'];									// Role ID merken

clearstatcache();													// Cache loeschen


//---
//- HTML Ueberparameter auswerten
//---
switch ($sTyp)
{
	case 'TFPW':														// Transit Folder Personal Waiver
		isset($_GET['p'])	&& $_GET['p'] 	!= "" ? $nPcaspId	= $_GET['p']	: $nPcaspId 	= 0;
		ShowPersWaiverPdf($nPcaspId, $nContractRefId);
		break;

	default:
		if ($nFix == 1)
			ShowPdfFileOnly($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nContractRefId, $sInvoiceFileName, $nFix);
		else
			ShowPdfFileOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nContractRefId, $sInvoiceFileName, $nFix);
		break;
} // switch



//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	ShowPersWaiverPdf										-
//- Descript	:	Anzeigen des personal Waiver als PDF					-
//- Args		:	(int)	 $nPcaspId			- PCASP ID					-
//-					(int)	 $nContractRefId	- Contract Ref ID 			-
//- Ret-Values	:	keine (void)											-
//- created		:	 9.10.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ShowPersWaiverPdf($nPcaspId, $nContractRefId)
{
	require_once ('lib/PrintMissionFolder.php');

	$pdf  = new PDF();
	PrintPcaspIndividualWaiver($pdf, "", $nPcaspId, $nContractRefId);
	$pdf->Output("PcaspMissionFolder", 'I');						// File anzeigen
} // ShowPersWaiverPdf()


//---------------------------------------------------------------------------
//- Name		:	ShowPdfFileOnly											-
//- Descript	:	PDF Anzeigen											-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Name der HTML Page		-
//-					(string) $sOriginalFile		- Original Dateiname		-
//-					(int)	 $nContractRefId	- Contract Ref ID 			-
//-					(string) $sFileName			- Filename					-
//-					(int)	 $nFix				- Nur PDF					-
//- Ret-Values	:	keine (void)											-
//- created		:	29.01.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ShowPdfFileOnly($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nContractRefId, $sFileName, $nFix)
{
	$sPdfFile = "Documents/Contracts/".$nContractRefId."/".$sFileName;
	$pdf 	  = new concat_pdf();

	$pdf->setFiles([$sPdfFile]);									// File Array erzeugen
	$pdf->concat("invoice");											// PDF aneinanderhaengen
	$pdf->Output("Invoice.pdf", "I");									// PDF anzeigen
} // ShowPdfFileOnly


//---------------------------------------------------------------------------
//- Name		:	ShowPdfFileOut											-
//- Descript	:	PDF + Timesheet erzeugen / anzeigen						-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Name der HTML Page		-
//-					(string) $sOriginalFile		- Original Dateiname		-
//-					(int)	 $nContractRefId	- Contract Ref ID 			-
//-					(string) $sInvoiceFileName	- Invoice Filename			-
//-					(int)	 $nFix				- Nur PDF					-
//- Ret-Values	:	keine (void)											-
//- created		:	11.1.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ShowPdfFileOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nContractRefId, $sInvoiceFileName, $nFix)
{
	$sPdfFile = "Documents/Contracts/".$nContractRefId."/".$sInvoiceFileName;
	$pdf 	  = new concat_pdf();
	$aTmpArg  = [];

	$aTmpArg['nContractRefId']	= $nContractRefId;
	PrintDiv('TimeSheet', $aTmpArg, true);
	$sTmpFile = "Documents/Contracts/".$nContractRefId."/ts".$nContractRefId.".pdf";
	$nTimeout = 8;
   	$nStart   = date('s'); 
   	$nEnde 	  = $nStart + $nTimeout;

   	while (! file_exists($sTmpFile)) 
	{
    	if (date('s') >= $nEnde) 
    	{
        	protoc("ShowPdfFile - ErrInfo=Time Out erreicht", "", "Err.log");    
        	exit;
    	}
    	usleep(2_000_000); 											//2 Sek warten
	} // while

	$pdf->setFiles([$sPdfFile, $sTmpFile]);					// File Array erzeugen
	$pdf->concat("invoice");										// PDF aneinanderhaengen
 	$pdf->Output("Invoice.pdf", "I");								// PDF anzeigen
} // ShowPdfFileOut()



?>