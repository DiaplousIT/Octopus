<?php
//---------------------------------------------------------------------------
//- Name	:	ContractDetailsPdf.php										-
//- Descript:	Contract Details PDF erzeugen								-
//- created	:	24.04.2013 - B. Fischer										-
//- change	:	25.04.2013 - B. Fischer										-
//-					- Methode Footer zugefuegt. Default ueberschreiben		-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
CreateContractDetailsPdf();
DeleteHtmlBR();
WritePdf();
zeigePdf();
*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen
require_once ('lib/ContractDetailsFunctions.php');					// Lib Funktionen fuer Contract Details
require_once ('lib/fpdf/fpdf.php');
require_once ('lib/fpdi/fpdi.php');
require_once ('lib/cl_ContractDetailsPdf.php');						// Klasse PDF fuer Contract Details

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

//ShowGET();
//ShowPOST();


//---
//- HTML Ueberparameter auswerten
//---
isset($_POST['AddInfoChk'])		&& $_POST['AddInfoChk'] 	== "1"	? $nAddInfoChk		= 1 								 : $nAddInfoChk   = 0;
isset($_POST['ViaPortsChk'])	&& $_POST['ViaPortsChk'] 	== "1" 	? $nViaPortsChk		= 1 								 : $nViaPortsChk  = 0;
isset($_POST['StatementChk'])	&& $_POST['StatementChk'] 	== "1"	? $nStatementChk	= 1 								 : $nStatementChk = 0;
isset($_POST['TermsChk'])		&& $_POST['TermsChk'] 		== "1"	? $nTermsChk		= 1 								 : $nTermsChk 	  = 0;
isset($_POST['nMail'])			&& $_POST['nMail'] 			== "1"	? $nMail			= 1 								 : $nMail 	 	  = 0;
isset($_POST['Comment'])		&& $_POST['Comment'] 		!= ""	? $sComment			= SecureInput($_POST['Comment']) 	 : $sComment 	  = "";
isset($_POST['MailAdresse'])	&& $_POST['MailAdresse'] 	!= ""	? $sMailAdr			= SecureInput($_POST['MailAdresse']) : $sMailAdr 	  = "";
isset($_POST['CoId']) 	 		&& $_POST['CoId'] 			!= ""	? $nCoId			= SecureInput($_POST['CoId'])		 : $nCoId 	 	  = 0;

//DebugArrayPdf($_POST, "Postdaten");
//protocPdf("nMail", $nMail);


$pdf = new PDF();
CreateContractDetailsPdf($pdf, $nCoId, $nAddInfoChk, $nViaPortsChk, $nStatementChk, $nTermsChk, $sComment);
zeigePdf($pdf);



//---
//- Funktionen ----------------------------------------
//--- 


?>