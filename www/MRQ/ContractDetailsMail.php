<?php

//---------------------------------------------------------------------------
//- Name	:	ContractDetailsMail.php										-
//- Descript:	Contract Details versenden									-
//- created	:	23.04.2013 - B. Fischer										-
//- change	:	 8.05.2013 - B. Fischer										-
//-					- ContractDetailsMailOut()				geaendert		-
//-																			-
//-				13.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ListContracts();
ContractDetailsMailOut();
GetConcludedVesselsByCompanyId();
GetContracts();
SelectVessel();
*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen
require_once ('lib/ContractDetailsFunctions.php');					// Lib Funktionen fuer Contract Details
require_once ('lib/fpdf/fpdf.php');
require_once ('lib/fpdi/fpdi.php');
require_once ('lib/cl_ContractDetailsPdf.php');						// Klasse PDF fuer Contract Details
require_once ('lib/email.php');										// Lib Funktionen

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sRoleID			= GetUserRoleByUserId($_SESSION['UID']);		// Client Role
$sName				= "ContractDetailsMail";						// Name HTML Funktion
$sJSFileName		= "ContractDetails";							// JavaScript File
$sBodyJSFileName	= "";											// JavaScript File
$sHelpFile			= "ContractDetailsMail";						// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nCoId				= $_GET['key'];									// Datensatznummer
$sTitle				= "Contract Details Mail";						// Fenstertitel
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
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
isset($_GET['i']) 		&& $_GET['i'] 		!= ""	? $nImo	 = $_GET['i']	: $nImo  = 0;
isset($_GET['prev'])	&& $_GET['prev']	== "1"	? $bPdf	 = true			: $bPdf  = false;
isset($_GET['mail'])	&& $_GET['mail']	== "1"	? $bMail = true			: $bMail  = false;

isset($_POST['AddInfoChk']) 									? $nAddInfoChk		= 1 								 : $nAddInfoChk 	 = 0;
isset($_POST['ViaPortsChk']) 									? $nViaPortsChk		= 1 								 : $nViaPortsChk  = 0;
isset($_POST['StatementChk']) 									? $nStatementChk	= 1 								 : $nStatementChk = 0;
isset($_POST['TermsChk']) 										? $nTermsChk		= 1 								 : $nTermsChk 	 = 0;
isset($_POST['Comment']) 	 && $_POST['Comment'] 		!= ""	? $sComment			= SecureInput($_POST['Comment']) 	 : $sComment 	 = "";
isset($_POST['MailAdresse']) && $_POST['MailAdresse'] 	!= ""	? $sMailAdr			= SecureInput($_POST['MailAdresse']) : $sMailAdr 	 = "";

//---
//- Preview gibt Postdaten weiter 
//---
if ($bPdf == true)
{
	if ($sBgColor2 != "")
	{
		$sBodyFunction = "	<BODY style='background:linear-gradient(". $sBgColor .", ". $sBgColor2 .") no-repeat; background-size: 100% auto; min-height: 100%;' onload='document.autocert.submit()'>
							<form action='ContractDetailsPdf.php?B=". $nMenuID ."&key=". $nCoId. "' name='autocert' method='post' target='_blank'>
								<input type='hidden' name='CoId' 			value='". $nCoId ."'>
								<input type='hidden' name='AddInfoChk' 		value='". $nAddInfoChk ."'>
								<input type='hidden' name='ViaPortsChk' 	value='". $nViaPortsChk ."'>
								<input type='hidden' name='StatementChk' 	value='". $nStatementChk ."'>
								<input type='hidden' name='TermsChk' 		value='". $nTermsChk ."'>
								<input type='hidden' name='Comment' 		value='". $sComment ."'>
								<input type='hidden' name='MailAdresse' 	value='". $sMailAdr ."'>
								<input type='hidden' name='nMail' 			value='". $nMail ."'>
							</form>\n";
	}
	else 
	{
		$sBodyFunction = "	<BODY style='background-color:". $sBgColor .";' onload='document.autocert.submit()'>
							<form action='ContractDetailsPdf.php?B=". $nMenuID ."&key=". $nCoId. "' name='autocert' method='post' target='_blank'>
								<input type='hidden' name='CoId' 			value='". $nCoId ."'>
								<input type='hidden' name='AddInfoChk' 		value='". $nAddInfoChk ."'>
								<input type='hidden' name='ViaPortsChk' 	value='". $nViaPortsChk ."'>
								<input type='hidden' name='StatementChk' 	value='". $nStatementChk ."'>
								<input type='hidden' name='TermsChk' 		value='". $nTermsChk ."'>
								<input type='hidden' name='Comment' 		value='". $sComment ."'>
								<input type='hidden' name='MailAdresse' 	value='". $sMailAdr ."'>
								<input type='hidden' name='nMail' 			value='". $nMail ."'>
							</form>\n";
	}	
}


//---
//- JavaScript
//---
$sJs =  "";


//---
//- HTML Ausgabe
//---
if ($nCoId > 0)
	$sTitle = "";

if ($bMail == true)													// PDF erzeugen + als Mail versenden
{
	$pdf = new PDF();
	CreateContractDetailsPdf($pdf, $nCoId, $nAddInfoChk, $nViaPortsChk, $nStatementChk, $nTermsChk, $sComment);
	zeigePdf($pdf, $sMailAdr, $nCoId);
}

HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, "", $sOriginalFile, $sHelpFile, $sMsg, $sBodyFunction, $nCoId, "", "", "", "", 100);

if ($nCoId > 0)
	ContractDetailsMailOut($aBerechtigung, $nBerID, $nMenuID, $sName, $nCoId, $nAddInfoChk, $nViaPortsChk, $nStatementChk, $nTermsChk, $sComment);
else
{
	SelectVessel($nMenuID, $nCompanyId, $nImo);
	ListContracts($aBerechtigung, $nBerID, $nMenuID, $sName, $nCompanyId, $nImo);
}

HtmlBodyFoot($sName);											// Body Ende
HtmlFoot($sName);												// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	ListContracts											-
//- Descript	:	Auflistung der Contracts								-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(int)	 $sName			- Programm Name					-
//-					(int)	 $nCompanyId	- Company Id					-
//-					(int)	 $nImo			- IMO							-
//- Ret-Values	:	keine (void)											-
//- created		:	23.04.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ListContracts($aBerechtigung, $nBerID, $nMenuID, $sName, $nCompanyId, $nImo)
{
	$aColumnheader	= ["Contract ID", "Vessel", "IMO", "PMSC", "Boarding Point", "Boarding ETA", "Drop Off Point", "Drop Off ETA"];
	$aDbFields		= ["ContractID", "VesselName", "IMO", "PmscName", "BoardingPoint", "BoardingEta", "DropOffPoint", "DropOffEta"];

	HtmlTabHeader($sName, $aColumnheader, $aDbFields);				// Tabelle mit Ueberschrift erzeugen (lib)

	$aListContract = GetContracts($nCompanyId, $nImo);				// Contract Daten aus DB lesen

	foreach($aListContract AS $aDbEntry)							// Contracte auflisten
	{
		HtmlTrOpen();

		foreach ($aDbFields AS $sFn)
		{
			$nId			= $aDbEntry['ContractID'];				// Contract ID
			$nCoId			= $aDbEntry['ID'];						// Contract DB ID
			$nTotal			= 0;
			$sStyle2		= "";

			if ($nZeile % 2 == 0)
				$sStyleFirst = "background-color:Gainsboro;";
			else 
				$sStyleFirst = "background-color: #FFFFFF; ";

			$sFn != "" ? $sText = $aDbEntry[$sFn] : "";

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "ContractID":
					$sText = "<input type='button' value='". $nId ."' class='button_small' style='width:150px' onclick=\"javascript:SelectContractDetails('". $nMenuID ."', '". $nCoId ."');\">\n";
					break;

				default:											// Alles andere default
					$sStyle2 = "";
					break;
			} // switch

			$sStyle = $sStyleFirst . $sStyle2;
			HtmlMakeLabel($sText, "norm_text", $sStyle);
		} // foreach

		HtmlTrClose();
		$nZeile++;													// Zeilenzaehler erhoehen

	} // foraech
} // ListContracts()


//---------------------------------------------------------------------------
//- Name		:	ContractDetailsMailOut									-
//- Descript	:	Ausgabe der Selektion fuer Contract Details				-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(int)	 $sName			- Programm Name					-
//-					(int)	 $nCoId			- Contract Id					-
//-					(int)	 $nAddInfoChk	- Checkbox Additional Infos		-
//-					(int)	 $nViaPortsChk	- Checkbox Via Ports			-
//-					(int)	 $nStatementChk	- CheckBox Statement			-
//-					(int)	 $nTermsChk		- Checkbox Terms				-
//-					(string) $sComment		- Comment						-
//- Ret-Values	:	keine (void)											-
//- created		:	23.04.2013 - B. Fischer									-
//- change		:	 8.05.2013 - B. Fischer									-
//-						- Statement Label geaendert (Captain Statement)		-
//---------------------------------------------------------------------------

function ContractDetailsMailOut($aBerechtigung, $nBerID, $nMenuID, $sName, $nCoId, $nAddInfoChk, $nViaPortsChk, $nStatementChk, $nTermsChk, $sComment)
{
	$nDefIdx = 1;
	$nCols	 = 9;


//---
//- Contract Daten aus DB holen
//---
	$aContractDetails = GetContractDetails($nCoId);					// Contract Daten aus DB lesen
	//DebugArray($aContractDetails, "aContractDetails");
	$aContractViaPorts = GetContractViaPorts($nCoId);				// Via Ports aus DB lesen
	//DebugArray($aContractViaPorts, "aContractViaPorts");
	$aContractStatements = GetContractStatements($nCoId);			// Contract Statements aus DB lesen
	//DebugArray($aContractStatements, "aContractStatements");
	$aContractTerms = GetMyContractTerms($nCoId);					// Contract Terms aus DB lesen
	//DebugArray($aContractTerms, "aContractTerms");


//---
//- Vertragskopf anzeigen
//---
	HtmlSubTableStart($nCols, "width_100pr", "border:dotted black 1px;", "", "ContractDetailsMail");
	HtmlTrOpen();
	HtmlEmptyTabColums($nCols);										// Tab Spaltenanzahl festlegen
	HTMLSpaceline("ohne_rahmen", $nCols, 1, 15);					// Leerzeile ausgeben (Abstand)

	HtmlTrOpen();
	HtmlMakeLabel("Contract", "ohne_rahmen text_label");								// Label Contract ID
	HtmlLeerTd(($nCols - 1), "ohne_rahmen");											// Leer
	HtmlTrClose();

	HtmlTrOpen();
	HtmlMakeLabel("ID:", "ohne_rahmen text_bold");										// Label Contract ID
	HtmlMakeLabel($aContractDetails[$nDefIdx]['ContractID'], "ohne_rahmen text_norm");	// Contract ID
	HtmlLeerTd(($nCols - 2), "ohne_rahmen");											// Leer
	HtmlTrClose();

	HtmlTrOpen();
	HtmlMakeLabel("Ship:", "ohne_rahmen text_bold");									// Label Ship
	HtmlMakeLabel($aContractDetails[$nDefIdx]['VesselName'], "ohne_rahmen text_norm");	// Vessel Name
	HtmlMakeLabel("IMO:", "ohne_rahmen text_bold");										// Label IMO
	HtmlMakeLabel($aContractDetails[$nDefIdx]['IMO'], "ohne_rahmen text_norm");			// IMO
	HtmlLeerTd(($nCols - 4), "ohne_rahmen");											// Leer
	HtmlTrClose();


//---
//- Additional Informations
//---
	HTMLSpaceline("ohne_rahmen", $nCols, 1, 15);					// Leerzeile ausgeben (Abstand)
	HtmlTrOpen();
	$sChk = $nAddInfoChk == 1 ? "checked" : "";
	echo "<TD class='ohne_rahmen text_bold' colspan='". $nCols ."'> <INPUT type='checkbox' name='AddInfoChk' id='AddInfoChk' value='' ". $sChk ."> <span class='text_label'> Additional Informations </span></TD>\n";
	HtmlTrClose();

	HtmlTrOpen();
	HtmlMakeLabel("Other information:", "ohne_rahmen text_bold");							// Label Add Infos
	HtmlMakeLabel($aContractDetails[$nDefIdx]['AddInfos'], "ohne_rahmen text_norm");		// Add Informations
	HtmlMakeLabel("Speed:", "ohne_rahmen text_bold");										// Label Add Speed
	HtmlMakeLabel($aContractDetails[$nDefIdx]['AddSpeed'], "ohne_rahmen text_norm");		// IMO
	HtmlMakeLabel("Freeboard:", "ohne_rahmen text_bold");									// Label Add Freeboard
	HtmlMakeLabel($aContractDetails[$nDefIdx]['AddFreeboard'], "ohne_rahmen text_norm");	// IMO
	HtmlLeerTd(($nCols - 6), "ohne_rahmen");												// Leer
	HtmlTrClose();


//---
//- Boarding Region
//---
	HTMLSpaceline("ohne_rahmen", $nCols, 1, 15);					// Leerzeile ausgeben (Abstand)
	HtmlTrOpen();
	HtmlMakeLabel("Embarkation Details", "ohne_rahmen text_label");	// Label Boarding regions
	HtmlLeerTd(($nCols - 1), "ohne_rahmen");						// Leer
	HtmlTrClose();

	HtmlTrOpen();
	HtmlMakeLabel("PMSC:", "ohne_rahmen text_bold");										// Label PMSC
	HtmlMakeLabel($aContractDetails[$nDefIdx]['PmscName'], "ohne_rahmen text_norm");		// PMSC Name
	HtmlMakeLabel("Embarkation Point:", "ohne_rahmen text_bold");							// Label Boarding Point
	HtmlMakeLabel($aContractDetails[$nDefIdx]['BoardingPoint'], "ohne_rahmen text_norm");	// Boarding Point
	HtmlMakeLabel("ETA:", "ohne_rahmen text_bold");											// Label Boarding ETA
	HtmlMakeLabel($aContractDetails[$nDefIdx]['BoardingEta'], "ohne_rahmen text_norm");		// Boarding ETA
	HtmlMakeLabel("Time (local):", "ohne_rahmen text_bold");								// Label Boarding Time
	HtmlMakeLabel($aContractDetails[$nDefIdx]['BoardingEtaTime'], "ohne_rahmen text_norm");	// Boarding ETA Time
	HtmlLeerTd(($nCols - 8), "ohne_rahmen");												// Leer
	HtmlTrClose();

	HtmlTrOpen();
	HtmlLeerTd(2, "ohne_rahmen");															// Leer
	HtmlMakeLabel("Disembarkation Point:", "ohne_rahmen text_bold");						// Label Dropoff Point
	HtmlMakeLabel($aContractDetails[$nDefIdx]['DropOffPoint'], "ohne_rahmen text_norm");	// Dropoff Point
	HtmlMakeLabel("ETA:", "ohne_rahmen text_bold");											// Label Dropoff ETA
	HtmlMakeLabel($aContractDetails[$nDefIdx]['DropOffEta'], "ohne_rahmen text_norm");		// Dropoff ETA
	HtmlMakeLabel("Time (local):", "ohne_rahmen text_bold");								// Label Dropoff Time
	HtmlMakeLabel($aContractDetails[$nDefIdx]['DropOffEtaTime'], "ohne_rahmen text_norm");	// Dropoff ETA Time
	HtmlLeerTd(($nCols - 8), "ohne_rahmen");												// Leer
	HtmlTrClose();


//---
//- Via Ports
//---
	if ((is_countable($aContractViaPorts) ? count($aContractViaPorts) : 0) > 0)								// Viaports vorhanden?
	{
		HTMLSpaceline("ohne_rahmen", $nCols, 1, 15);				// Leerzeile ausgeben (Abstand)
		HtmlTrOpen();
		$sChk = $nViaPortsChk == 1 ? "checked" : "";
		echo "<TD class='ohne_rahmen text_bold' colspan='". $nCols ."'> <INPUT type='checkbox' name='ViaPortsChk' id='ViaPortsChk' value='' ". $sChk ."> <span class='text_label'> Via Ports </span></TD>\n";
		HtmlTrClose();

		foreach ($aContractViaPorts AS $aViaEntry)					// Alle Via Ports ausgeben
		{
			HtmlTrOpen();
			HtmlMakeLabel("Port:", "ohne_rahmen text_bold");				// Label Via Ports
			HtmlMakeLabel($aViaEntry['Port'], "ohne_rahmen text_norm");		// Via Port
			HtmlMakeLabel("ETA:", "ohne_rahmen text_bold");					// Label Via ETA
			HtmlMakeLabel($aViaEntry['ViaEta'], "ohne_rahmen text_norm");	// Via ETA
			HtmlMakeLabel("ETD:", "ohne_rahmen text_bold");					// Label Via ETD
			HtmlMakeLabel($aViaEntry['ViaEtd'], "ohne_rahmen text_norm");	// Via ETD
			HtmlLeerTd(($nCols - 6), "ohne_rahmen");						// Leer
			HtmlTrClose();
		} // foreach
	}


//---
//- Statements
//---
	if ((is_countable($aContractStatements) ? count($aContractStatements) : 0) > 0)							// Contract Statements vorhanden ?
	{
		HTMLSpaceline("ohne_rahmen", $nCols, 1, 15);				// Leerzeile ausgeben (Abstand)
		HtmlTrOpen();
		$sChk = $nStatementChk == 1 ? "checked" : "";
		echo "<TD class='ohne_rahmen text_bold' colspan='". $nCols ."'> <INPUT type='checkbox' name='StatementChk' id='StatementChk' value='' ". $sChk ."> <span class='text_label'> Captain Statements </span></TD>\n";
		HtmlTrClose();

		HtmlTrOpen();
		HtmlMakeLabel("Captain Boarding", "ohne_rahmen text_bold", "", 3);	// Label Statements
		HtmlMakeLabel("Captain Leaving", "ohne_rahmen text_bold", "", 6);	// Label Statements
		HtmlTrClose();

		HtmlTrOpen();
		HtmlMakeLabel("Port", "ohne_rahmen text_bold");				// Label Port
		HtmlMakeLabel("Date", "ohne_rahmen text_bold");				// Label Date
		HtmlMakeLabel("Time", "ohne_rahmen text_bold");				// Label Time
		HtmlMakeLabel("Port", "ohne_rahmen text_bold");				// Label Port
		HtmlMakeLabel("Date", "ohne_rahmen text_bold");				// Label Date
		HtmlMakeLabel("Time", "ohne_rahmen text_bold");				// Label Time
		HtmlMakeLabel("Hours", "ohne_rahmen text_bold");			// Label Hours
		HtmlLeerTd(($nCols - 7), "ohne_rahmen");					// Leer
		HtmlTrClose();

		foreach ($aContractStatements AS $aStateEntry)				// Contract Statements ausgeben
		{
			HtmlTrOpen();
			HtmlMakeLabel($aStateEntry['CaptBoardPort'], "ohne_rahmen text_norm");	// Capt Boarding Port
			HtmlMakeLabel($aStateEntry['CaptBoardDate'], "ohne_rahmen text_norm");	// Capt Boarding Date
			HtmlMakeLabel($aStateEntry['CaptBoardTime'], "ohne_rahmen text_norm");	// Capt Boarding Time
			HtmlMakeLabel($aStateEntry['CaptLeavePort'], "ohne_rahmen text_norm");	// Capt Leaving Port
			HtmlMakeLabel($aStateEntry['CaptLeaveDate'], "ohne_rahmen text_norm");	// Capt Boarding Date
			HtmlMakeLabel($aStateEntry['CaptLeaveTime'], "ohne_rahmen text_norm");	// Capt Leaving Time
			HtmlMakeLabel($aStateEntry['CaptHours'], "ohne_rahmen text_norm");		// Capt Hours
			HtmlLeerTd(($nCols - 7), "ohne_rahmen");								// Leer
			HtmlTrClose();
		} // foreach
	}


//---
//- Terms
//---
	if ((is_countable($aContractTerms) ? count($aContractTerms) : 0) > 0)									// Contract Terms vorhanden ?
	{
		HTMLSpaceline("ohne_rahmen", $nCols, 1, 15);				// Leerzeile ausgeben (Abstand)
		HtmlTrOpen();
		$sChk = $nTermsChk == 1 ? "checked" : "";
		echo "<TD class='ohne_rahmen text_bold' colspan='". $nCols ."'> <INPUT type='checkbox' name='TermsChk' id='TermsChk' value='' ". $sChk ."> <span class='text_label'> Specific contract modifications </span></TD>\n";
		HtmlTrClose();

		foreach ($aContractTerms AS $aTermEntry)					// Contract Terms ausgeben
		{
			HtmlTrOpen();
			HtmlMakeLabel($aTermEntry['ContractTermsText'], "ohne_rahmen text_norm", "", $nCols);	// Contract Terms
			HtmlTrClose();
		} // foreach
	}


//---
//- Kommentar
//---
	HTMLSpaceline("ohne_rahmen", $nCols, 1, 15);					// Leerzeile ausgeben (Abstand)
	HtmlTrOpen();
	HtmlMakeLabel("Comment", "ohne_rahmen text_label");				// Label Comment
	HtmlLeerTd(($nCols - 1), "ohne_rahmen");						// Leer
	HtmlTrClose();

	HtmlTrOpen();
	echo "<TD class='ohne_rahmen' colspan=". $nCols ."> <textarea name='Comment' id='Comment' cols='150' rows='5' wrap='soft'>". $sComment ."</textarea></TD>\n";
	HtmlTrClose();

	HtmlMakeInputField("MailAdresse", "hidden", "", "",	true, "", "", "", 1);

	HtmlSubTableEnd();
} // ContractDetailsMailOut()


//---------------------------------------------------------------------------
//- Name		:	GetConcludedVesselsByCompanyId							-
//- Descript	:	Alle Vesselnames + IMO aus Concluded Contracts einer	-
//-					Company	aus DB lesen									-
//- Args		:	(int)	 $nCompanyId	- Company ID					-
//- Ret-Values	:	(array)	 $aVessels		- Array mit Vessel Namen		-
//- created		:	23.04.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetConcludedVesselsByCompanyId($nCompanyId)
{
	$sSql = "	SELECT		DISTINCT
							c.VesselName,
							c.IMO
				FROM		Contracts		AS	c
				WHERE		c.CompanyID = ". $nCompanyId ."
							AND ConcludedBySo IS NOT NULL 
							AND ConcludedByPmsc IS NOT NULL
				ORDER BY	c.VesselName
			;";
	//ProtocN("ContractDetailsMail: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aVessels	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aVessels;
} // GetConcludedVesselsByCompanyId()


//---------------------------------------------------------------------------
//- Name		:	GetContracts											-
//- Descript	:	Alle Concluded Contracts einer Company aus DB lesen		-
//- Args		:	(int)	 $nCompanyId	- Company ID					-
//-					(int)	 $nImo			- IMO							-
//- Ret-Values	:	(array)	 $aDbData		- Datenbank Array				-
//- created		:	23.04.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetContracts($nCompanyId, $nImo)
{
	//printf("nCompanyId=(%s), nImo=(%s)<br>\n", $nCompanyId, $nImo);

	$sWhereImo 		= $nImo 		!= 0 ? "AND c.IMO = '". $nImo ."'" 			: "";

	$sSql = "	SELECT		c.ID 										AS ID 
							, c.ContractID								AS ContractID 
							, c.CompanyID								AS CompanyID
							, c.VesselName								AS VesselName 
							, lv.IMO									AS IMO 
							, c.fk_pmsc									AS PmscID 
							, lc2.Name									AS PmscName 
							, cbd.BoardingPoint							AS BoardingPoint 
							, cbd.DropOffPoint							AS DropOffPoint
							, DATE_FORMAT(cbd.BoardingEta, '%d.%m.%Y')	AS	BoardingEta
							, DATE_FORMAT(cbd.DropOffEta, '%d.%m.%Y')	AS	DropOffEta

				FROM		Contracts									AS c 
				LEFT JOIN	lov_vessels									AS lv	ON	lv.IMO = c.IMO 
				LEFT JOIN	lov_clients									AS lc	ON	lc.ID = c.CompanyID 
				LEFT JOIN	lov_clients									AS lc2	ON	lc2.ID = c.fk_pmsc 
				LEFT JOIN	ContractBoardingDropoff						AS cbd	ON	cbd.ContractRefID = c.ID 
				WHERE		c.CompanyID = '". $nCompanyId ."' 
							". $sWhereImo ."
							AND ConcludedBySo IS NOT NULL 
							AND ConcludedByPmsc IS NOT NULL
				ORDER BY	c.ID DESC 
			;";
	//ProtocN("ContractDetailsMail: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	 = new db();
	$aDbData = $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData;
} // GetContracts()


//---------------------------------------------------------------------------
//- Name		:	SelectVessel											-
//- Descript	:	HTML Selectionsbox (DropDown) Vessel					-
//-						Es werden nur Vessel ausgewaehlt, die in den 		-
//-						Contracten fuer diesen Reedeer enthalten sind		-
//- Args		:	(int)	$nMenuID		- Menu ID						-
//-					(int) 	$nCompanyId		- Company ID					-
//-					(int) 	$nImo			- IMO							-
//- Ret-Values	:	keine (void)											-
//- created		:	23.04.2013 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SelectVessel($nMenuID, $nCompanyId, $nImo)
{
	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)

	$aVessels = GetConcludedVesselsByCompanyId($nCompanyId);
	//DebugArray($aVessels, "ContractDetailsMail - SelectVessel - aVessels");	// Debug Ausgabe

	HtmlTrOpen();
	echo "<TD class='norm_text ohne_rahmen'> Select Vessel / IMO:\n";
	echo "<SELECT class='width_250px' name='VesselImo' id='VesselImo' onchange=\"SelVessel(this, '". $nMenuID ."');\">\n";
	echo "<OPTION value='0'>all</OPTION>\n";

	foreach ($aVessels AS $aVesselEntry)
	{
		$sSelected = $nImo == $aVesselEntry['IMO'] ? " selected" : "";
		echo "<OPTION value='". $aVesselEntry['IMO'] ."' ". $sSelected ."> ". htmlentities((string) $aVesselEntry['VesselName']) ." / ". $aVesselEntry['IMO'] ." </OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
	echo "</TD>\n";
	HtmlTrClose();
} // SelectVessel()

?>