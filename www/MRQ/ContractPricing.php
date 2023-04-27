<?php

//---------------------------------------------------------------------------
//- Name	:	ContractPricing.php											-
//- Descript:	Contract Pricing erfassen/anzeigen							-
//- Notice	:	Die urspruengliche Version von ContractPricing	 			-
//-						wurde geloescht und durch diese hier komplett neu 	-
//-						ersetzt.											-
//- created	:	27.07.2015 - B. Fischer										-
//- change	:	29.07.2015 - B. Fischer										-
//-					- SelectTaxExemption() -> LIB							-
//-				 2.11.2015 - B. Fischer										-
//-					- ContractPricingOut() 						geaendert	-
//-				19.09.2016 - B. Fischer										-
//-					- split() gegen preg_split() ausgetauscht				-
//-				17.04.2019 - B. Fischer										-
//-					- ContractPricingSave()						geaendert	-
//-				 2.07.2019 - B. Fischer										-
//-					- ContractPricingOut()						geaendert	-
//-					- ContractPricingSave()						geaendert	-
//-				10.07.2019 - B. Fischer										-
//-					- ContractPricingOut()						geaendert	-
//-				22.10.2019 - B. Fischer										-
//-					- ContractPricingOut()						geaendert	-
//-					- ContractPricingSave()						geaendert	-
//-				18.02.2020 - B. Fischer										-
//-					- ContractPricingOut()						geaendert	-
//-				 5.03.2020 - B. Fischer										-
//-					- FileUpload Button eingefuegt							-
//-					- JS:ContractPricingUpload()				zugefuegt	-
//-					- JS:ToggleProposalUplApprove()				zugefuegt	-
//-					- GetUploadedPricingFile()					zugefuegt	-
//-					- ContractPricingOut()						geaendert	-
//-					- ToggleUplApprove()						zugefuegt	-
//---------------------------------------------------------------------------

define('XBTOOLTIP',   true); 										// XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ContractPricingOut();
ContractPricingSave();
GetContractData();
GetPricingData();
GetUploadedPricingFile();
IsContractConcluded();
ToggleUplApprove();
*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen
require_once ('lib/email.php');										// Lib Funktionen

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

//  ShowGET();
//  ShowPOST();

define('USD', 			1); 										// USD


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "ContractPricing";							// Name HTML Funktion
$sJSFileName		= "ContractPricing";							// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "ContractPricing";							// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nContractRefId		= $_GET['key'];									// Datensatznummer
$sTitle				= "Contract Pricing Details";					// Fenstertitel
$bDeb				= false;										// Debugschalter
$sReadOnly			= true;											// Read Only Flag
$bExport 			= false;										// Export (Print)
$bProvisional		= false;										// Proposal
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index
$nPricingId			= 0;											// Pricing ID Default 0
$bContractStatus 	= false;										// Contract Status
$bTs			 	= false;										// Aus Timesheet aufgerufen


$aInvLabel = ['Other'];


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");

$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);				// Userdaten in Array ablegen
$sRoleID	= $aUserData[$nDefIdx]['role'];							// Role ID merken


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['r']) 		&& $_GET['r']		!= ""  ? $nRole			= $_GET['r'] 		: $nRole		= 0;
isset($_GET['li']) 		&& $_GET['li']		!= ""  ? $nList			= $_GET['li'] 		: $nList		= 0;
isset($_GET['mo']) 		&& $_GET['mo']		== "1" ? $bMo			= true 				: $bMo			= false;
isset($_GET['tsl']) 	&& $_GET['tsl']		== "1" ? $bTs			= true 				: $bTs			= false;
isset($_GET['PId']) 	&& $_GET['PId']		!= ""  ? $nApprPricId	= $_GET['PId'] 		: $nApprPricId	= 0;
isset($_GET['FId']) 	&& $_GET['FId']		!= ""  ? $nFileId		= $_GET['FId'] 		: $nFileId		= 0;
isset($_GET['tp']) 		&& $_GET['tp']		!= ""  ? $nToggleAppr	= $_GET['tp'] 		: $nToggleAppr	= 0;
//ProtocN("ContractPricing: bMo", $bMo, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

if ($sRoleID == CLIENT_PMSC)
{
	$bContractStatus = IsContractConcluded($nContractRefId);
	if ($bContractStatus == true)
		$nList = CONCLUDED_CONTRACTS;
}

if (isset($_GET['pi']))
{
	if ($_GET['pi'] != "")
	{
		$aTmp = preg_split('/[\:]+/', (string) $_GET['pi'], -1, PREG_SPLIT_DELIM_CAPTURE); 
		$nPricingId = $aTmp[0];
		$nPricingLabel = $aTmp[1];
	}
	else
		$nPricingId	= 0;
}
elseif ($_GET['pid'] != "")
{
	$nPricingId		= $_GET['pid'];
	$bProvisional	= true;
}

if ($sMode == "sa")
{
	ToggleUplApprove($nFileId, $nApprPricId, $nToggleAppr);
}

$sMode = (($nPricingId > 0) && ($sRoleID == CLIENT_PMSC) && ($sMode == "rn")) ? "save" : $sMode;

if ($sMode == "save")
{
	$aRet = ContractPricingSave($_POST, $nContractRefId, $nPricingId, $nPricingLabel, $bTs, $aUserData);	// Aenderungen speichern
	$sMsg = $aRet['Msg'];

	if ($sMsg == "")
	{
		$nPricingId 	= $aRet['ID'];
		$aAnzPricings 	= GetAnzPricingDetails($nContractRefId);

		foreach ($aAnzPricings AS $nKey => $aAnzPricingEntry)
		{
			if ($aAnzPricingEntry['ID'] == $nPricingId)
				$nPricingLabel = $nKey;
		}
		$aTmpArg['pi'] = $nPricingId.":".$nPricingLabel;

		if ($bSqlExecAUS == false)
			echo "<script type='text/javascript'> alert('Proposal data has been saved'); </script>";
	}

	$sMode = (($nPricingId > 0) && ($sRoleID == CLIENT_PMSC) && ($sMode == "save")) ? "edit" : $sMode;
}
else
	$aTmpArg['pi'] = $_GET['pi'];


$aTmpArg['PricingId']		= $nPricingId;
$aTmpArg['Role']			= $nRole;
$aTmpArg['ContractRefId']	= $nContractRefId;
$aTmpArg['li']				= $nList;
$aTmpArg['bTs']				= $bTs;
$aTmpArg['pi']				= $_GET['pi'];

$sMode == "print" ? $bExport = true : "";
$sMode = (($nPricingId == 0) && ($sRoleID == CLIENT_PMSC) && ($sMode != "rn")) ? "edit" : $sMode;

$sTitelAdd = $nPricingId > 0 ? $nPricingLabel : "New";
if ($bProvisional == false)
	$sTitle .= " - Proposal ".$sTitelAdd;							// Proposal in Headling aufnehmen
else
	$sTitle = "Provisional Invoice";

if ($bTs == true)
	$sTitle .= " - <span class='text_titel_rot_bold'> Please complete time related other cost and/or Final alteration </span>";


//---
//- JavaScript
//---
$sJs =  "";


HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName, "", "", $bMo);		// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $sRoleID, "", "", "", $sBodyJSFileName, 100, $aTmpArg);


//---
//- Eigener Daten-/Tabellenbereich
//---
ContractPricingOut($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile, $_POST, $sRoleID, $aInvLabel, $nContractRefId, $nPricingId, $sMode, $bExport, $bTs, $aTmpArg);


//---
//- HTML End Bereich erzeugen
//---
if ($bExport == false)
{
	HtmlBodyFoot($sName);											// Body Ende
	HtmlFoot($sName);												// HTML Seitenende (lib)
}



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	ContractPricingOut										-
//- Descript	:	Contract Terms editieren								-
//-					Die urspruengliche Version von ContractPricingOut 		-
//-						vom 8.01.2013 wurde geloescht und durch diese hier	-
//-						komplett neu ersetzt.								-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(array)	 $aPostData			- POST Daten				-
//-					(string) $sRoleID			- Role						-
//-					(array)	 $aInvLabel			- Invoice Label				-
//-					(int)	 $nContractRefId	- Contract Ref ID			-
//-					(int)	 $nPricingId		- Pricing Details ID		-
//-					(string) $sMode				- Modus						-
//-					(bool)	 $bExport			- Export					-
//-					(bool)	 $bTs				- Aus Timesheet aufgerufen	-
//-					(array)	 $aTmpArg			- Arg Array					-
//- Ret-Values	:	keine (void)											-
//- created		:	27.07.2015 - B. Fischer									-
//- change		:	02.11.2015 - B. Fischer									-
//-						- JS:Punkt2Komma() eingebunden						-
//-						- Days Erfassung mit einer Nachkommastelle moeglich	-
//-					 2.07.2019 - B. Fischer									-
//-						- Embarkation/Disembarkaten -> Entry/Exit umbenannt	-
//-						- GetOceanRegionByContractId()	eingebunden			-
//-						- $nWaIoRegion eingebunden (Westafrica Region)		-
//-					10.07.2019 - B. Fischer									-
//-						- Westafrica Term bei Indian Ocean uebergehen		-
//-					22.10.2019 - B. Fischer									-
//-						- Feld PaymentDue eingebunden						-
//-					18.02.2020 - B. Fischer									-
//-						- TaxDutyPercent mit myNumberFormat()				-
//-					 5.03.2020 - B. Fischer									-
//-						- GetUploadedPricingFile() eingebunden				-
//-						- Bereich Uploaded Files zugefuegt					-
//---------------------------------------------------------------------------

function ContractPricingOut($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile, $aPostData, $sRoleID, $aInvLabel, $nContractRefId, $nPricingId, $sMode, $bExport, $bTs, $aTmpArg)
{
	$aPricing = [];
 $aTermMrq = null;
 $aUplFile = null;
 $sFixSum = null;
 $sValueSum = null;
 $sValueGrandTotal = null;
 global $nPostCurrency;											// Global Nachkommastellen

	$nAnzTabs 		 = 9;											// Anz Tab Spalten
	$nDefIdx		 = 1;											// Default Index
	$aPricingData 	 = [];										// Pricing Array
	$sReadOnly		 = true;										// Read Only
	$nTabIndex		 = 0;											// Tabindex
	$sPricingRemarks = "";											// Buffer Remark
	$bFix		 	 = false;										// Fixkost Flag

	echo "<script type='text/javascript'> var aInvLabel = ". json_encode($aInvLabel, JSON_THROW_ON_ERROR) ."; </script>";

	$nWaIoRegion = GetOceanRegionByContractId($nContractRefId);		// Ocean Region aus Contract lesen
	//ProtocN("ContractPricing: nWaIoRegion", $nWaIoRegion, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($sMode == "rn")
	{
		$bFix				= true;
		$sMode 				= "edit";
		$sFixSum 			= SecureInput($aPostData['FixCost']);
		$sValueGrandTotal 	= SecureInput($aPostData['GrandTotal']);
		$sPricingRemarks 	= SecureInput($aPostData['PricingRemarks']);
	}

	$sReadOnly = (($sMode == "edit") && ($bTs == false)) ? false : true;

	if ($nPricingId > 0)											// bestehende Pricing ID
	{
		$aPricing = GetPricingData($nContractRefId, $nPricingId);	// Pricing Data aus DB lesen
		//DebugArray($aPricing, "ContractPricing - ". __FUNCTION__ ." - ". __LINE__ ." - aPricing", DEBUG_LOGFILE);	// Debugausgabe des Arrays

		$aUplFile = GetUploadedPricingFile($nPricingId);			// Pricing Upload File laden
		//DebugArray($aUplFile, "ContractPricing - ". __FUNCTION__ ." - ". __LINE__ ." - aUplFile", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}
	$aContractData = GetContractData($nContractRefId);				// Contract Daten aus DB lesen
	//DebugArray($aContractData, "ContractPricing - ". __FUNCTION__ ." - ". __LINE__ ." - ContractPricingOut", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	if ($aPricing[$nDefIdx]['FixCost'] > 0)							// Festpreis vorhanden?
		$bFix = true;												// Fix setzen


//---
//- Pricing Header
//---
	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;");	// Sub Table oeffen
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");					// Anz Tab formatieren

	HtmlTrOpen();													// TR oeffnen
	HtmlLeerTd(6, "ohne_rahmen");									// leere Tabs
	echo "<TD colspan='3' style='text-align:center;' class='td_ohneRahmen'><img border='0' src='images/companies/". $aContractData[$nDefIdx]['ImageFile'] ."' height='70'></TD>\n";
	HtmlTrClose();													// TR schliessen
	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 10);					// Leerzeile

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("Contract: ".$aContractData[$nDefIdx]['ContractID'], "ohne_rahmen text_bold", "", 3);
	HtmlMakeLabel("Entry Point: ".$aContractData[$nDefIdx]['Embarkation'], "ohne_rahmen text_bold", "", 3);
	HtmlMakeLabel("Exit Point: ".$aContractData[$nDefIdx]['Disembarkation'], "ohne_rahmen text_bold", "", 3);
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("Estimated Date / Time : ", "ohne_rahmen text_bold", "", 3);
	HtmlMakeLabel($aContractData[$nDefIdx]['BoardingDate'] ." / ". $aContractData[$nDefIdx]['BoardingTime'], "ohne_rahmen text_bold", "", 3);
	HtmlMakeLabel($aContractData[$nDefIdx]['DropOffDate'] ." / ". $aContractData[$nDefIdx]['DropOffTime'], "ohne_rahmen text_bold", "", 3);
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR oeffnen
	$sUserName	 = $nPricingId > 0 ? GetUserLoginNameById($aPricing[$nDefIdx]['UserId']) : GetUserLoginNameById($_SESSION['UID']);
	$sCreateDate = $nPricingId > 0 ? $aPricing[$nDefIdx]['PricingDate'] : "";
	HtmlMakeLabel("Ship: ".$aContractData[$nDefIdx]['VesselName'], "ohne_rahmen text_bold", "", 3);
	HtmlMakeLabel("Created from: ".$sUserName, "ohne_rahmen text_bold", "", 3);
	HtmlMakeLabel("at: ".$sCreateDate, "ohne_rahmen text_bold", "", 3);
	HtmlTrClose();													// TR schliessen

	HtmlSubTableEnd();												// Sub Table schliessen


//---
//- Terms
//---
	global $aUseContract;
	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;");	// Sub Table oeffen
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");					// Anz Tab formatieren

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("Based on conditions of:", "ohne_rahmen text_bold", "", 2);
	$aTermsMrq  = GetTermsByCompanyId(0, 0);													// MRQ Terms aus DB lesen
	//DebugArray($aTermsMrq, "ContractPricing - ". __FUNCTION__ ." - ". __LINE__ ." - aTermsMrq", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	$aTermsSo   = GetTermsByCompanyId($aContractData[$nDefIdx]['CompanyID'], 0);				// SO Terms aus DB lesen
	//DebugArray($aTermsSo, "ContractPricing - ". __FUNCTION__ ." - ". __LINE__ ." - aTermsSo", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	$aTermsPmsc = GetTermsByCompanyId($aContractData[$nDefIdx]['fk_pmsc'], 0);					// PMSC Terms aus DB lesen
	//DebugArray($aTermsPmsc, "ContractPricing - ". __FUNCTION__ ." - ". __LINE__ ." - aTermsPmsc", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	if ($nWaIoRegion != WESTAFRICA)									// Mobilisation + Demobilisation nicht in Westafrica
	{
		if (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&								// SO Terms vorhanden
			((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&								// UND PMSC Terms vorhanden
			(($aTermMrq === null ? 0 : count($aTermMrq)) > 0))									// UND MRQ Terms vorhanden
		{
			$aUseContr = $aUseContract;								// Array komplett uebernehem
		}
		elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&							// SO Terms vorhanden
				((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) == 0) &&						// ABER keine PMSC Terms vorhanden
				(($aTermMrq === null ? 0 : count($aTermMrq)) == 0))							// UND keine MRQ Terms vorhanden
		{
			$aUseContr = ['', 'X', 'Ship Manager', 'X'];		// Nur SO Terms
		}
		elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) == 0) &&							// Keine SO Terms vorhanden
				((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&							// ABER PMSC Terms vorhanden
				(($aTermMrq === null ? 0 : count($aTermMrq)) == 0))							// UND keine MRQ Terms vorhanden
		{
			$aUseContr = ['', 'X', 'X', 'PMSC'];				// Nur PMSC Terms
		}
		elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) == 0) &&							// Keine SO Terms vorhanden
				((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) == 0) &&						// UND keine PMSC Terms vorhanden
				(($aTermMrq === null ? 0 : count($aTermMrq)) > 0))								// ABER MRQ Terms vorhanden
		{
			$aUseContr = ['', 'MRQ', 'X', 'X'];				// Nur MRQ Terms
		}
		elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&							// SO Terms vorhanden
				((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&							// UND PMSC Terms vorhanden
				(($aTermMrq === null ? 0 : count($aTermMrq)) == 0))							// ABER keine MRQ Terms vorhanden
		{
			$aUseContr = ['', 'X', 'Ship Manager', 'PMSC'];	// Nur SO + PMSC Terms
		}
		elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&							// SO Terms vorhanden
				((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) == 0) &&						// ABER keine PMSC Terms vorhanden
				(($aTermMrq === null ? 0 : count($aTermMrq)) > 0))								// ABER MRQ Terms vorhanden
		{
			$aUseContr = ['', 'MRQ', 'Ship Manager', 'X'];		// Nur SO + MRQ Terms
		}
		elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) == 0) &&							// Keine SO Terms vorhanden
				((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&							// ABER kPMSC Terms vorhanden
				(($aTermMrq === null ? 0 : count($aTermMrq)) > 0))								// UND MRQ Terms vorhanden
		{
			$aUseContr = ['', 'MRQ', 'X', 'PMSC'];				// Nur PMSC + MRQ Terms
		}
		//DebugArray($aUseContr, "ContractPricing - ". __FUNCTION__ ." - ". __LINE__ ." - aUseContr", DEBUG_LOGFILE);	// Debugausgabe des Arrays

		$bFirst = true;
		$bSetDiv = false;

		foreach ($aUseContr AS $nContrKey => $aUseContrEntry)
		{
			if (($nContrKey == 0) ||								// Erstes Element 
				($aUseContrEntry == 'X'))							// 	+ leeres Element uebergehen
				continue;

			if ($bFirst == false)
			{
				if ($bSetDiv == false)
				{
					echo "<TD class='ohne_rahmen text_norm' colspan='2'>";
					echo "<DIV class='inputdiv'>";
					echo "<SPAN id='termchange' class='ohne_rahmen text_bold_rot'>";

					if ($aPricing[$nDefIdx]['TermsChanged'] == "1")
						echo "terms changed";

					echo "</SPAN>\n";
					echo "</DIV>";
					echo "</TD>\n";
				}
				else
					HtmlLeerTd(2, "ohne_rahmen");					// leere Tabs
				$bSetDiv = true;
			}
			else
				$bFirst = false;

			if ($nPricingId > 0)									// Bestehendes Pricing
				$nContrKey == $aPricing[$nDefIdx]['TermsCondition'] ? $sTermChecked = " checked='checked' " : $sTermChecked = "";
			else													// Neues Pricing
				$nContrKey == $aContractData[$nDefIdx]['UseCondition'] ? $sTermChecked = " checked='checked' " : $sTermChecked = "";

			$sJs = "onchange=\"CheckTerm(this, '". $aContractData[$nDefIdx]['UseCondition'] ."');\"";
			echo "<TD class='ohne_rahmen text_norm' style='text-align:right; colspan='1'> ". $aUseContrEntry.": <INPUT ". $sTermChecked ." class='ohne_rahmen text_norm' style='text-align:right;' name='Condition' id='Condition' type='radio' value='". $nContrKey ."' ". $sJs ."></TD>\n";

			switch ($nContrKey)
			{
				case 1:												// MRQ Terms
					$aTerms = $aTermsMrq;
					break;
				case 2:												// SO Terms
					$aTerms = $aTermsSo;
					break;
				case 3:												// PMSC Terms
					$aTerms = $aTermsPmsc;
					break;
			} // switch

			for ($nTermNr = 1; $nTermNr <= 4; $nTermNr++)
			{
				if ($aTerms[$nTermNr]['ButtonID'] == 4)				// Westafrica Term 
					continue;										// uebergehen

				if (((is_countable($aTerms) ? count($aTerms) : 0) > 0) &&							// Button anzeigen, wenn Term vorhanden
					($aTerms[$nTermNr]['ID'] != ""))
				{
					HtmlMakeInputField("Terms".$nContrKey.".".$nTermNr,   "button", "button_border", $aTerms[$nTermNr]['ButtonText'], true, "", "", "onclick=\"javascript:ViewTerms('". $aTerms[$nTermNr]['path'] ."', '". $aTerms[$nTermNr]['filename'] ."');\"", 2, "class='ohne_rahmen'");
					HtmlMakeInputField("TermsId".":".$nContrKey.":".$nTermNr, "hidden", "", $aTerms[$nTermNr]['ID'], true, "", "", "", 1);
				}
				else
				{
					if ($nTermNr <= 3)
						HtmlLeerTd(2, "ohne_rahmen");				// Leeres Tab
				}
			} // for

			HtmlTrClose();											// TR schliessen
			HtmlTrOpen();											// TR oeffnen
		} // foreach
	}
	else															// Westafrica
	{
		$sTermFeldName = "PmscTermsId";								// Feldnamen erzeugen
		//ProtocN("ContractPricing: sTermFeldName", $sTermFeldName, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		//DebugArray($aContractData, "ContractPricing - ". __FUNCTION__ ." - ". __LINE__ ." - aContractData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
		$nTermId = $aContractData[$nDefIdx][$sTermFeldName];		// TermID ermitteln
		//ProtocN("ContractPricing: nTermId", $nTermId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$aPmscTerm = $nTermId != "" ? GetTermsById($nTermId) : [];	// Meine Terms aus DB lesen
		//DebugArray($aPmscTerm, "ContractPricing - ". __FUNCTION__ ." - ". __LINE__ ." - aPmscTerm", DEBUG_LOGFILE);	// Debugausgabe des Arrays
		HtmlMakeInputField("PmscTerms",   "button", "button_border", $aPmscTerm[$nDefIdx]['ButtonText'], true, "", "", "onclick=\"javascript:ViewTerms('". $aPmscTerm[$nDefIdx]['path'] ."', '". $aPmscTerm[$nDefIdx]['filename'] ."');\"", 2, "class='ohne_rahmen'");
		HtmlMakeInputField("PmscTermsId", "hidden", "", $nTermId);
		HtmlMakeInputField("Condition", "hidden", "", ($nPricingId > 0 ? $aPricing[$nDefIdx]['TermsCondition'] : $aContractData[$nDefIdx]['UseCondition']));
		HtmlLeerTd(4, "ohne_rahmen");								// Leeres Tab
	}

	$nTermChanged = $aPricing[$nDefIdx]['TermsChanged'] == "" ? 0 : $aPricing[$nDefIdx]['TermsChanged'];
	HtmlMakeInputField("TermsChanged", "hidden", "", $nTermChanged);
	HtmlTrClose();													// TR schliessen


//---
//- Uploaded Files
//---
	if ((is_countable($aUplFile) ? count($aUplFile) : 0) > 0)										// Upload File Daten vorhanden ?
	{
		$sPath = "uploads/Pricing/";								// Path festlegen

		foreach ($aUplFile AS $UplFileKey => $aUplFileEntry)
		{
			HtmlTrOpen();											// TR oeffnen

			if ($UplFileKey == 1)									// Vor erstem File das Label setzen
				HtmlMakeLabel("Uploaded Files:", "ohne_rahmen text_bold", "", 2);	// Labe anzeigen
			else 
				HtmlLeerTd(2, "ohne_rahmen");						// Leeres Tab

			$nFileOk = ($aUplFileEntry['Approved'] == 1 || $sRoleID == CLIENT_MRQ ) ? true : false;	// Nur Approved anzeigen lassen
			$sUserInfo = $nFileOk == true ? $aUplFileEntry['FileName'] : 'Not approved';
			$sText = GetExtensionSymbol($nMenuID, $sPath, $aUplFileEntry['FileName'], 15, 15, 0, $nFileOk, $sUserInfo); // File Info einlesen

			HtmlMakeLabel($sText, "ohne_rahmen", "text-align:center;");	// File anzeigen

			if ($sRoleID == CLIENT_MRQ)								// MRQ
			{
				$sChk = $aUplFileEntry['Approved'] == 1 ? "checked" : '';	// Check setzen
				$sToggleJs	= "onchange=\"javascript:ToggleProposalUplApprove(this, '". $nMenuID ."', '". $aUplFileEntry['ID'] ."', '". $nPricingId ."', '". $sOriginalFile ."', '". $nContractRefId ."', '". $aTmpArg['li'] ."', '". $aTmpArg['pi'] ."', '". $aTmpArg['Role'] ."');\"";	// Toggle JS
				HtmlMakeInputField("SetPropUplAppr".$aUplFileEntry['ID'], "checkbox", "", $aUplFileEntry['Approved'], false, "", $sChk, $sToggleJs, 1, "class='ohne_rahmen text_toggle'", "", false, 0, false, false, "Approved:");	// No Pmsc + Abrechnung Schalter
				HtmlLeerTd(($nAnzTabs - 2), "ohne_rahmen");			// Leeres Tab
			}
			else
				HtmlLeerTd(($nAnzTabs - 3), "ohne_rahmen");			// Leeres Tab

			HtmlTrClose();											// TR schliessen
		}
	}
	HtmlSubTableEnd();												// Sub Table schliessen


//---
//- Pricing Daten
//---
	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;");	// Subtable starten
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");								// Spalten formatieren


//---
//- Pricing Remarks
//---
	$sTextAreaAdd = $sReadOnly == true	?	"class='background_inactive' readonly" : "";
	$sPricingRemarks == "" ? $sPricingRemarks = $aPricing[$nDefIdx]['Remarks'] : "";
	HtmlTrOpen();														// TR oeffnen
	HtmlMakeLabel("Notice/Remarks:", "ohne_rahmen text_bold", "", 2);	// Label Notice History
	echo "<TD class='ohne_rahmen' colspan=". ($nAnzTabs - 2) .">\n";
	echo "<textarea name='PricingRemarks' id='PricingRemarks' cols='150' rows='5' wrap='soft' tabindex='". ++$nTabIndex ."' ". $sTextAreaAdd .">". $sPricingRemarks ."</textarea>\n";
	echo "</TD>\n";
	HtmlTrClose();


//---
//- Festpreis
//---
	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);					// Leerzeile
	HtmlTrOpen();													// TR Oeffnen
	$sFixSum == "" ? $sFixSum = myNumberFormat($aPricing[$nDefIdx]['FixCost'], $nPostCurrency) : "";
	HtmlMakeLabel("Lump sum agreement:", "ohne_rahmen text_bold", "", 2);	// Headline
	HtmlLeerTd(($nAnzTabs - 2), "ohne_rahmen");						// Leere Tabs
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlLeerTd(2, "ohne_rahmen");									// Leere Tabs
	$aPmscPortData		= GetPmscPortDataByContractId($nContractRefId);
	$aOnBoardTime		= CalculateTimeDiff($aPmscPortData[$nDefIdx]['BoardingEta'], $aPmscPortData[$nDefIdx]['BoardingTime'], $aPmscPortData[$nDefIdx]['DropOffEta'], $aPmscPortData[$nDefIdx]['DropOffTime']);
	$nSecTeamHoursDez 	= GetSecTeamHoursDez($aOnBoardTime['Std'], $aOnBoardTime['Min']);
	$nDays = $nSecTeamHoursDez / 24;
	HtmlMakeLabel("The transit time is calculated by Ship Manager with about ". myNumberFormat($nDays, $nPostCurrency) ." days", "ohne_rahmen text_norm", "", 7);			// Headline
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlLeerTd(2, "ohne_rahmen");									// Leere Tabs
	HtmlMakeLabel("Transit Prices are calculated on a basis of ", "ohne_rahmen text_norm", "", 2);		// Headline
	$sButtonText = ""; 
	$nTage = $aPricing[$nDefIdx]['SecTeamPriceUp2Days'] != "" ? $aPricing[$nDefIdx]['SecTeamPriceUp2Days'] : "";	//$nDays;
	HtmlMakeInputField("SecTeamPriceUp2Days", "text", "text_bold", $nTage, $sReadOnly, "text-align:right;", "tabindex='". ++$nTabIndex ."' size='2' maxlength='4'", "onchange=\"Punkt2Komma(this);CheckUp2Days(this);\"", 2, "class='ohne_rahmen text_norm'", "days".$sButtonText);
	HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 1);			// Currency
	HtmlMakeInputField("FixCost", "text", "", $sFixSum, $sReadOnly, "text-align:right;", "tabindex='". ++$nTabIndex ."'", "onchange=\"SumFixCost(this);\"", 1, "class='ohne_rahmen'");
	HtmlLeerTd(1, "ohne_rahmen");									// leere Tabs
	HtmlTrClose();													// TR Schliessen


//---
//- Additional Team Cost Info
//---
	if (($aPricing[$nDefIdx]['SecTeamLeaderUsd24'] > 0) ||			// Alter Datensatz
		($aPricing[$nDefIdx]['SecTeamStandByLeaderUsd24'] > 0))		//	wegen Kompatibilitaet umrechnen
	{
		$nTeamPreis    = ($aPricing[$nDefIdx]['SecTeamLeaderUsd24'] * $aPricing[$nDefIdx]['SecTeamLeaderUsd24Anz']) + ($aPricing[$nDefIdx]['SecTeamMembersUsd24'] * $aPricing[$nDefIdx]['SecTeamMembersUsd24Anz']);
		$nStandbyPreis = ($aPricing[$nDefIdx]['SecTeamStandByLeaderUsd24'] * $aPricing[$nDefIdx]['SecTeamLeaderUsd24Anz']) + ($aPricing[$nDefIdx]['SecTeamStandByMemberUsd24'] * $aPricing[$nDefIdx]['SecTeamMembersUsd24Anz']);
	}
	else
	{
		$nTeamPreis    = $aPricing[$nDefIdx]['TeamPerDay'];			// Neuer Datensatz
		$nStandbyPreis = $aPricing[$nDefIdx]['StandbyPerDay'];		// direkt aus DB uebernehmen
	}

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);					// Leerzeile
	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Any additional day:", "ohne_rahmen text_bold", "", 2);	// Headline
	HtmlLeerTd(($nAnzTabs - 2), "ohne_rahmen");						// Leere Tabs
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlLeerTd(2, "ohne_rahmen");									// Leere Tabs
	HtmlMakeLabel("Costs per day", "ohne_rahmen text_norm", "", 2);	// Headline
	HtmlLeerTd(2, "ohne_rahmen");									// leere Tabs
	HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 1);			// Currency
	HtmlMakeInputField("TeamPerDay", "text", "",  myNumberFormat($nTeamPreis, $nPostCurrency),	$sReadOnly, "text-align:right;", "tabindex='". ++$nTabIndex ."'", "onchange=\"CalcSecTeam(this);\"", 1, "class='ohne_rahmen'");
	HtmlLeerTd(1, "ohne_rahmen");									// Leere Tabs
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	$sButtonText = "";
	HtmlLeerTd(2, "ohne_rahmen");									// Leere Tabs
	HtmlMakeLabel("Stand by rates per day ".$sButtonText, "ohne_rahmen text_norm", "", 2);	// Headline
	HtmlLeerTd(2, "ohne_rahmen");									// leere Tabs
	HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 1);			// Currency
	HtmlMakeInputField("StandbyPerDay", "text", "", myNumberFormat($nStandbyPreis, $nPostCurrency),	$sReadOnly, "text-align:right;", "tabindex='". ++$nTabIndex ."'", "onchange=\"CalcSecTeam(this);\"", 1, "class='ohne_rahmen'");
	HtmlLeerTd(1, "ohne_rahmen");									// Leere Tabs
	HtmlTrClose();													// TR Schliessen


//---
//- Team Total
//---
	HtmlTrOpen();													// TR Oeffnen
	HtmlLeerTd(2, "ohne_rahmen");									// Leere Tabs
	HtmlMakeLabel("Total", "ohne_rahmen text_norm", "", 4);			// Headline
	HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 2);			// Headline
	HtmlMakeInputField("SecTeamTotal", 		"text",		"text_bold", myNumberFormat($aPricing[$nDefIdx]['SecTeamTotal'], $nPostCurrency), true, "text-align:right;", "", "", 1, "class='ohne_rahmen'");
	HtmlMakeInputField("SecTeamTotalSave",	"hidden",	"text_bold", myNumberFormat($aPricing[$nDefIdx]['SecTeamTotal'], $nPostCurrency), $sReadOnly, "", "", "", 1);
	HtmlTrClose();													// TR Schliessen


	if ($nWaIoRegion != WESTAFRICA)									// Mobilisation + Demobilisation nicht in Westafrica
	{
//---
//- Mobilisation
//---
		HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);				// Leerzeile
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Mobilisation fees:", "ohne_rahmen text_bold", "", 2);	// Headline
		HtmlMakeLabel("Total", "ohne_rahmen text_norm", "", 4);		// Headline
		HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 2);		// Headline
		HtmlMakeInputField("MobiliTotal", 		"text",		"text_bold", myNumberFormat($aPricing[$nDefIdx]['MobiliTotal'], $nPostCurrency), $sReadOnly, "text-align:right;", "tabindex='". ++$nTabIndex ."'", "onchange=\"javascript:CalcSecTeam(this);\"", 1, "class='ohne_rahmen'");
		HtmlMakeInputField("MobiliTotalSave",	"hidden",	"text_bold", myNumberFormat($aPricing[$nDefIdx]['MobiliTotal'], $nPostCurrency), $sReadOnly, "", "", "", 1);
		HtmlTrClose();												// TR Schliessen


//---
//- Demobilisation
//---
		HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);				// Leerzeile
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Demobilisation fees:", "ohne_rahmen text_bold", "", 2);	// Headline
		HtmlMakeLabel("Total", "ohne_rahmen text_norm", "", 4);		// Headline
		HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 2);		// Headline
		HtmlMakeInputField("DemobiliTotal", 	"text",		"text_bold", myNumberFormat($aPricing[$nDefIdx]['DemobiliTotal'], $nPostCurrency), $sReadOnly, "text-align:right;", "tabindex='". ++$nTabIndex ."'", "onchange=\"javascript:CalcSecTeam(this);\"", 1, "class='ohne_rahmen'");
		HtmlMakeInputField("DemobiliTotalSave",	"hidden",	"text_bold", myNumberFormat($aPricing[$nDefIdx]['DemobiliTotal'], $nPostCurrency), $sReadOnly, "", "", "", 1);
		HtmlTrClose();												// TR Schliessen
	}


//---
//- Invoice Zeilen Other anzeigen
//---
	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);					// Leerzeile
	$sInvLabel = "Other";
	$aInvPart = GetInvPart($sInvLabel);								// Invoice Part Array einlesen
	$sJsArrayName = "a".$sInvLabel."Part";
	echo "<script type='text/javascript'> var ". $sJsArrayName ." = ". json_encode($aInvPart, JSON_THROW_ON_ERROR) ."; </script>";

	//DebugArray($aInvPart, "ContractPricing - ". __FUNCTION__ ." - ". __LINE__ ." - aInvPart", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	//ProtocN("ContractPricing: count(aInvPart)", count($aInvPart), false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if (($sRoleID == CLIENT_REEDER) &&								// Reeder bekommt bei
		($bFix == true))											// Festpreis keine Einzelaufstellung
	{
		;
	}
	else
	{
		foreach ($aInvPart AS $nInvPartKey => $aInvPartEntry)		// Jeden Invoice Array Eintrag
		{
			if ($nInvPartKey == 0)									// Erste Zeile ?
			{
				if ($aInvPart[$nInvPartKey]['Name'] != "")			// Part Name enthalten?
				{
					HtmlTrOpen();									// TR Oeffnen
					$sJsInfo = "onclick=\"javascript:OtherFeesInfo();\"";				// JS
					$sButtonText = "&nbsp;&nbsp;&nbsp;&nbsp;<img src='images/InfoButton1.jpg' width='20px' border='0' ". $sJsInfo .">";
					HtmlMakeLabel($aInvPart[$nInvPartKey]['Name']." ".$sButtonText, "ohne_rahmen text_bold", "", 2);	// Part anzeigen
				}
			}


//---
//- Nicht ausgefuellte Felder bei der Anzeige unterdruecken
//---
			if (($aPricing[$nDefIdx][$aInvPart[$nInvPartKey]['Field']] == "") && ($sReadOnly == true))
				continue;


//---
//- Ausgefuellte Felder anzeigen
//---
			if ($nInvPartKey > 1)									// 2te Zeile
			{
				HtmlTrOpen();										// TR Oeffnen
				HtmlLeerTd(2, "ohne_rahmen");						// Leere Tabs
			}

			if ($nInvPartKey > 0)
			{
				if (($sInvLabel == "Other") && ($aInvPart[$nInvPartKey]['Text'] == "-input-"))
				{
					$sFieldname = $sInvLabel.$nInvPartKey."Text";

					if ($nPricingId > 0)
						$sTextValue = $aPricing[$nDefIdx][$aInvPart[$nInvPartKey]['Field']."Text"];

					HtmlMakeInputField($sFieldname, "text", "width_300px", $sTextValue, $sReadOnly, "", "tabindex='". ++$nTabIndex ."'", "onchange=\"CheckOtherCostText(this, '". $sInvLabel ."', '". $nInvPartKey ."');\"", 4, "class='ohne_rahmen'", "", $bExport);
				}

				HtmlMakeLabel($aInvPart[$nInvPartKey]['Step'], "ohne_rahmen text_norm", "", 1);

				$sValue = myNumberFormat($aPricing[$nDefIdx][$aInvPart[$nInvPartKey]['Field']], $nPostCurrency);
				$sNurLesen = $sReadOnly;

				HtmlMakeInputField($aInvPart[$nInvPartKey]['Field'], "text", "", $sValue, $sNurLesen, "text-align:right;", "tabindex='". ++$nTabIndex ."'", "onchange=\"CalcOther(this, '". $sInvLabel ."');\"", 1, "class='ohne_rahmen'", "", $bExport);

				HtmlLeerTd(1, "ohne_rahmen");						// Leere Tabs
				HtmlTrClose();										// TR Schliessen
			}
		} // foreach

		HtmlTrOpen();												// TR Oeffnen
		HtmlLeerTd(2, "ohne_rahmen");								// Leere Tabs

		$sNurLesen = true;
		$sTotalText = "Total";
		HtmlMakeLabel($sTotalText, "ohne_rahmen text_norm", "", 4);	// Total Zeile
		HtmlLeerTd(2, "ohne_rahmen");								// Leere Tabs
		$sFieldname = $sInvLabel."Sum";

		if ($nPricingId > 0)
			$sValueSum 	= myNumberFormat($aPricing[$nDefIdx][$sFieldname], $nPostCurrency);

		HtmlMakeInputField($sFieldname, "text", "text_bold", $sValueSum, $sNurLesen, "text-align:right;", "", "", 1, "class='ohne_rahmen text_bold'", "", $bExport);

		HtmlTrClose();												// TR Schliessen
		HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);				// Leerzeile
	}


//---
//- Tax (Steuern)
//---
	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Tax:", "ohne_rahmen text_bold", "", 2);			// Tax Zeile
	HtmlMakeLabel("exemption:", "ohne_rahmen text_norm", "", 1);	// Steuerbefreiung

	if ($sReadOnly == false)
		SelectTaxExemption($nTabIndex, $aPricing[$nDefIdx]['TaxExemption']);	// Exemption sektieren
	else
		HtmlMakeLabel($aPricing[$nDefIdx]['TaxExemption'], "ohne_rahmen text_norm", "", 1);	// Steuertext

	HtmlLeerTd(5, "ohne_rahmen");									// Leere Tabs
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlLeerTd(2, "ohne_rahmen");									// Leere Tabs
	HtmlMakeLabel("duty:", "ohne_rahmen text_norm", "", 1);			// Steuerbefreiung
	HtmlMakeInputField("TaxDutyText", "text", "width_300px text_norm", $aPricing[$nDefIdx]['TaxDutyText'], $sReadOnly, "text-align:left;", "tabindex='". ++$nTabIndex ."'", "", 3, "class='ohne_rahmen text_norm'", "", $bExport);
	HtmlMakeLabel("%", "ohne_rahmen text_norm", "", 1);				// % Feld
	HtmlMakeInputField("TaxDutyPercent", "text", "text_norm", myNumberFormat($aPricing[$nDefIdx]['TaxDutyPercent'], $nPostCurrency), $sReadOnly, "text-align:right;", "tabindex='". ++$nTabIndex ."'", "onchange=\"javascript:ComputeTax();\"", 1, "class='ohne_rahmen text_norm'", "", $bExport);
	$nTaxDutySum = myNumberFormat($aPricing[$nDefIdx]['TaxDutySum'], $nPostCurrency);
	HtmlMakeInputField("TaxDutySum", "text", "text_bold", $nTaxDutySum, true, "text-align:right;", "tabindex='". ++$nTabIndex ."'", "", 1, "class='ohne_rahmen text_bold'", "", $bExport);
	HtmlTrClose();													// TR Schliessen


//---
//- Payment due
//---
	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Payment due:", "ohne_rahmen text_bold", "", 2);	// Tax Zeile
	if ($sReadOnly == true)
		HtmlMakeInputField("PaymentDue", "text", "width_100px text_norm", $aPricing[$nDefIdx]['PaymentDue'], true, "text-align:left;", "", "", 1, "class='ohne_rahmen text_norm'", "", $bExport);
	else
		SelectPaymentDue($aPricing[$nDefIdx]['PaymentDue']);
	HtmlTrClose();													// TR Schliessen


//---
//- Grand Total
//---
	if ($nPricingId > 0)
		$sValueGrandTotal = myNumberFormat($aPricing[$nDefIdx]['GrandTotal'], $nPostCurrency);

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Grand Total:", "ohne_rahmen text_bold", "", 2);	// Headline
	HtmlMakeLabel("", "ohne_rahmen text_norm", "", 4);				// Headline
	HtmlLeerTd(2, "ohne_rahmen");									// leere Tabs
	HtmlMakeInputField("GrandTotal", "text", "text_bold", $sValueGrandTotal, true, "text-align:right;border:0;", "", "", 1, "class='ohne_rahmen text_bold'", "", $bExport);
	HtmlTrClose();													// TR Schliessen


//---
//- Comment
//---
	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 10);					// Leerzeile
	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Comment:", "ohne_rahmen text_bold", "", 2);		// Headline
	$sComment = "All monetary amounts mentioned are in USD.<br>";	// Kommentartext 
	HtmlMakeLabel($sComment, "ohne_rahmen text_norm", "", 8);		// Headline
	HtmlTrClose();													// TR Schliessen

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);					// Leerzeile

	HtmlTrOpen();													// TR Oeffnen
	HtmlLeerTd(2, "ohne_rahmen");									// leere Tabs
	$sComment = "The above is NO PRELIMINARY INVOICE.<br>The above proposal does not bind the PMSC until finally confirmed from either side.";
	HtmlMakeLabel($sComment, "ohne_rahmen text_norm", "", 8);		// Headline
	HtmlTrClose();													// TR Schliessen

	HtmlSubTableEnd();
} // ContractPricingOut()


//---------------------------------------------------------------------------
//- Name		:	ContractPricingSave										-
//- Descript	:	Speichern der erfassten Contract Pricing Details		-
//- Args		:	(array)	 $aPostData			- POST Daten				-
//-					(int)	 $nContractRefId	- Contract Ref ID			-
//-					(int)	 $nPricingId		- Pricing Details Id		-
//-					(int)	 $nPricingLabel		- Pricing Label				-
//-					(bool)	 $bTs				- Aufruf aus Timesheet		-
//-					(array)	 $aUserData			- User Data Array			-
//- Ret-Values	:	(string) $sMsg				- Fehlermessage				-
//- created		:	27.07.2015 - B. Fischer									-
//- change		:	17.04.2019 - B. Fischer									-
//-						- $aUserData zugefuegt								-
//-						- SendEmailAlert() inkl. Reisedaten + Preis			-
//-					 2.07.2019 - B. Fischer									-
//-						- $sPmscTermsId eingebunden							-
//-					22.10.2019 - B. Fischer									-
//-						- PaymentDue eingebunden							-
//---------------------------------------------------------------------------

function ContractPricingSave($aPostData, $nContractRefId, $nPricingId, $nPricingLabel, $bTs, $aUserData)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$aRet 			= [];										// Return Array
	$aRet['Msg'] 	= "";
	$aRet['ID'] 	= "";
	$bSendAlert		= false;										// eMail Alert senden
	$nDefIdx		= 1;											// Default Index

	$nPricingLabel == 0 ? $nPricingLabel = 1 : "";

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData, "ContractPricingSave: aPostData");	// Debugausgabe des Arrays
	}
	//DebugArray($aPostData);										// Debugausgabe des Arrays


//---
//- Einlesen und ueberpruefen der POST Daten
//---
	$sSecTeamPriceUp2Days		=	SecureInput(sqlPrepareNumber($aPostData['SecTeamPriceUp2Days']));
	$sFixCost					=	SecureInput(sqlPrepareNumber($aPostData['FixCost']));
	$sSecTeamMembersUsd24		=	SecureInput(sqlPrepareNumber($aPostData['TeamPerDay']));
	$sSecTeamStandByMemberUsd24	=	SecureInput(sqlPrepareNumber($aPostData['StandbyPerDay']));
	$sSecTeamSum				=	SecureInput(sqlPrepareNumber($aPostData['SecTeamTotal']));
	$sMobiliSum					=	SecureInput(sqlPrepareNumber($aPostData['MobiliTotal']));
	$sDemobiliSum				=	SecureInput(sqlPrepareNumber($aPostData['DemobiliTotal']));
	$sOther1Text				=	trim(SecureInput($aPostData['Other1Text']));
	$sOther1					=	SecureInput(sqlPrepareNumber($aPostData['Other1']));
	$sOther2Text				=	trim(SecureInput($aPostData['Other2Text']));
	$sOther2					=	SecureInput(sqlPrepareNumber($aPostData['Other2']));
	$sOther3Text				=	trim(SecureInput($aPostData['Other3Text']));
	$sOther3					=	SecureInput(sqlPrepareNumber($aPostData['Other3']));
	$sOther4Text				=	trim(SecureInput($aPostData['Other4Text']));
	$sOther4					=	SecureInput(sqlPrepareNumber($aPostData['Other4']));
	$sOtherSum					=	SecureInput(sqlPrepareNumber($aPostData['OtherSum']));
	$sTaxExemption				=	trim(SecureInput($aPostData['TaxExemption']));
	$sTaxDutyText				=	trim(SecureInput($aPostData['TaxDutyText']));
	$sTaxDutyPercent			=	SecureInput(sqlPrepareNumber($aPostData['TaxDutyPercent']));
	$sTaxDutySum				=	SecureInput(sqlPrepareNumber($aPostData['TaxDutySum']));
	$sGrandTotal				=	SecureInput(sqlPrepareNumber($aPostData['GrandTotal']));
	$sPricingRemarks			=	trim(MSSqlRealEscapeString(SecureInput($aPostData['PricingRemarks'])));
	$sTermsCondition			=	SecureInput($aPostData['Condition']);
	$sTermName1					=	"TermsId:". $aPostData['Condition'] .":1";
	$sTermName2					=	"TermsId:". $aPostData['Condition'] .":2";
	$sTermName3					=	"TermsId:". $aPostData['Condition'] .":3";
	$sTermsId1					=	SecureInput(sqlPrepareNumber($aPostData[$sTermName1]));
	$sTermsId2					=	SecureInput(sqlPrepareNumber($aPostData[$sTermName2]));
	$sTermsId3					=	SecureInput(sqlPrepareNumber($aPostData[$sTermName3]));
	$sPmscTermsId				=	SecureInput(sqlPrepareNumber($aPostData['PmscTermsId']));
	$sTermsChanged				=	SecureInput(sqlPrepareNumber($aPostData['TermsChanged']));
	$sPaymentDue 				=	SecureInput($aPostData['PaymentDue']);

	$sSecTeamPriceUp2Days == "" ? $sSecTeamPriceUp2Days = 0 : "";


//---
//- Pricing aendern
//---
	if ($nPricingId > 0)											// Update
	{
		$sSqlPricing = "	UPDATE 	ContractPricing
							SET		FixCost						= ". $sFixCost ."
									, SecTeamMembersUsd24		= ". $sSecTeamMembersUsd24 ."
									, SecTeamSum				= ". $sSecTeamSum ."
									, SecTeamStandByMemberUsd24	= ". $sSecTeamStandByMemberUsd24 ."
									, SecTeamPriceUp2Days		= ". $sSecTeamPriceUp2Days ."
									, MobiliSum					= ". $sMobiliSum ."
									, DemobiliSum				= ". $sDemobiliSum ."
									, Other1Text				= '". $sOther1Text ."'
									, Other1					= ". $sOther1 ."
									, Other2Text				= '". $sOther2Text ."'
									, Other2					= ". $sOther2 ."
									, Other3Text				= '". $sOther3Text ."'
									, Other3					= ". $sOther3 ."
									, Other4Text				= '". $sOther4Text ."'
									, Other4					= ". $sOther4 ."
									, OtherSum					= ". $sOtherSum ."
									, TaxExemption				= '". $sTaxExemption ."'
									, TaxDutyText				= '". $sTaxDutyText ."'
									, TaxDutyPercent			= ". $sTaxDutyPercent ."
									, TaxDutySum				= ". $sTaxDutySum ."
									, GrandTotal				= ". $sGrandTotal ."
									, PrincingDateChange		= CURRENT_TIMESTAMP
									, PaymentDue				= '". $sPaymentDue ."'
									, UserIdLastChange			= ". $_SESSION['myid'] ."
									, Remarks					= '". $sPricingRemarks ."'
									, TermsCondition			= ". $sTermsCondition ."
									, TermsId1					= ". $sTermsId1 ."
									, TermsId2					= ". $sTermsId2 ."
									, TermsId3					= ". $sTermsId3 ."
									, PmscTermsId				= ". $sPmscTermsId ."
									, TermsChanged				= ". $sTermsChanged ."

							WHERE	ID 	  						= ". $nPricingId ."
									AND ContractRefID			= ". $nContractRefId ."
			;";
		$aRet['ID'] = $nPricingId;
	}
	else															// Insert
	{
//---
//- Pricing einfuegen
//---
		$sSqlPricing = "	INSERT INTO ContractPricing
										(
											ContractRefID
											, FixCost
											, SecTeamMembersUsd24
											, SecTeamSum
											, SecTeamStandByMemberUsd24
											, SecTeamPriceUp2Days
											, MobiliSum
											, DemobiliSum
											, Other1Text
											, Other1
											, Other2Text
											, Other2
											, Other3Text
											, Other3
											, Other4Text
											, Other4
											, OtherSum
											, TaxExemption
											, TaxDutyText
											, TaxDutyPercent
											, TaxDutySum
											, GrandTotal
											, PricingDate
											, PaymentDue
											, UserId
											, PrincingDateChange
											, UserIdLastChange
											, Remarks
											, TermsCondition
											, TermsId1
											, TermsId2
											, TermsId3
											, PmscTermsId
											, TermsChanged
										)
										VALUES
										(
											". $nContractRefId ."
											, ". $sFixCost ."
											, ". $sSecTeamMembersUsd24 ."
											, ". $sSecTeamSum ."
											, ". $sSecTeamStandByMemberUsd24 ."
											, ". $sSecTeamPriceUp2Days ."
											, ". $sMobiliSum ."
											, ". $sDemobiliSum ."
											, '". $sOther1Text ."'
											, ". $sOther1 ."
											, '". $sOther2Text ."'
											, ". $sOther2 ."
											, '". $sOther3Text ."'
											, ". $sOther3 ."
											, '". $sOther4Text ."'
											, ". $sOther4 ."
											, ". $sOtherSum ."
											, '". $sTaxExemption ."'
											, '". $sTaxDutyText ."'
											, ". $sTaxDutyPercent ."
											, ". $sTaxDutySum ."
											, ". $sGrandTotal ."
											, CURRENT_TIMESTAMP
											, '". $sPaymentDue ."'
											, ". $_SESSION['myid'] ."
											, CURRENT_TIMESTAMP
											, ". $_SESSION['myid'] ."
											, '". $sPricingRemarks ."'
											, ". $sTermsCondition ."
											, ". $sTermsId1 ."
											, ". $sTermsId2 ."
											, ". $sTermsId3 ."
											, ". $sPmscTermsId ."
											, ". $sTermsChanged ."
										)
						;";
	}
	//ProtocN("ContractPricing: sSqlPricing", $sSqlPricing, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSqlPricing);

		if ($nPricingId == 0)										// War INSERT
		{
			$aRet['ID']	= $db->insert_id();							// Neue ID merken
			InsertContractLastAction($nContractRefId, "Create New Proposal ");		//.$nPricingLabel);
		}
		else
		{
			InsertContractLastAction($nContractRefId, "Change Proposal ".$nPricingLabel);
		}

		if ($aDbResult == false)
		{
			ProtocN("ContractPricing: Problems occurred when saving", $sSqlPricing, false, __FUNCTION__, __LINE__, "Err.log");
			$aRet['Msg'] .= "ContractPricing: Problems occurred when saving <br>";
		}
		else
			$bSendAlert = true;

		unset($db);
	}
	else
		ProtocN("ContractPricing: sSqlPricing", $sSqlPricing, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$bSendAlert = true;

	$sNoticeUserName	= "";
	$sNoticeCompanyName = "";

	if ($bSendAlert == true)
	{
		$aContractData = GetContractData($nContractRefId);			// Contract Daten aus DB lesen
		//DebugArray($aContractData, "ContractPricing - ". __FUNCTION__ ." - ". __LINE__ ." - aContractData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
		//DebugArray($aUserData, "ContractPricing - ". __FUNCTION__ ." - ". __LINE__ ." - aUserData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
		//ProtocN("ContractPricing: sGrandTotal", $sGrandTotal, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		$sNoticeUserName 	= GetUserNameById($_SESSION['myid']);
		$sNoticeCompanyName = GetCompanyNameById(GetCompanyIdByUserId($_SESSION['myid']));
		$sNoticeText = $sNoticeCompanyName ." : ". $sNoticeUserName ." : ". ChangeDegreeSign($aContractData[$nDefIdx]['Embarkation']) ." : ". ChangeDegreeSign($aContractData[$nDefIdx]['Disembarkation']) ." : US$ ". $sGrandTotal;

		$aAddArgs = [];										// Argumentenarray anlegen
		$aAddArgs['RemText'] = $sNoticeText;						// Remark Text

		if ($aRet['Msg'] == "")										// Wenn kein Fehler vorlag, senden
			SendEmailAlert(2, $nContractRefId, "", "", __FUNCTION__, __LINE__, $aAddArgs); 	// Proposal
	}

	return $aRet;
} // ContractPricingSave()


//---------------------------------------------------------------------------
//- Name		:	GetContractData											-
//- Descript	:	Contract Daten aus DB lesen								-
//- Args		:	(int)	 $nContractRefId	- Contract Ref ID			-
//- Ret-Values	:	(array)  $aContractData		- Array mit Contract Daten	-
//- created		:	27.07.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetContractData($nContractRefId)
{
	$sSql = "	SELECT		c.*
							, cbd.BoardingPoint								AS	Embarkation
							, cbd.DropOffPoint								AS	Disembarkation
							, lu.UserName									AS	UserName
							, lc.ImageFile									AS	ImageFile
							, DATE_FORMAT(cbd.BoardingEta, '%d.%m.%Y')		AS	BoardingDate
							, DATE_FORMAT(cbd.BoardingEta, '%H:%i:%s')		AS	BoardingTime
							, DATE_FORMAT(cbd.DropOffEta, '%d.%m.%Y')		AS	DropOffDate
							, DATE_FORMAT(cbd.DropOffEta, '%H:%i:%s')		AS	DropOffTime

				FROM		Contracts										AS	c
				LEFT JOIN	ContractBoardingDropoff							AS	cbd	ON	cbd.ContractRefID = c.ID
				LEFT JOIN	lov_clients										AS	lc	ON	lc.ID = c.fk_pmsc
				LEFT JOIN	lov_user										AS	lu	ON	lu.User_ID = c.UserID
				WHERE		c.ID = ". $nContractRefId ."
			;";
	//ProtocN("ContractPricing: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aContractData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aContractData;
} // GetContractData()


//---------------------------------------------------------------------------
//- Name		:	GetPricingData											-
//- Descript	:	Pricing Daten aus DB holen								-
//- Args		:	(int) 	$nContractRefId	- Contract Ref Id				-
//-					(int) 	$nPricingId		- Pricing Id					-
//- Ret-Values	:	(array) $aPrincing		- Pricing Daten aus DB			-
//- created		:	27.07.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetPricingData($nContractRefId, $nPricingId)
{
	$aPricings = [];

	$sSql = "	SELECT 		cp.*
							, cp.SecTeamMembersUsd24					AS	TeamPerDay
							, cp.SecTeamStandByMemberUsd24				AS	StandbyPerDay
							, cp.SecTeamSum								AS	SecTeamTotal
							, cp.MobiliSum								AS	MobiliTotal
							, cp.DemobiliSum							AS	DemobiliTotal
							, DATE_FORMAT(cp.PricingDate, '%d.%m.%Y')	AS	PricingDate
				FROM 		ContractPricing								AS cp
				WHERE 		cp.ContractRefID = ". $nContractRefId ."
							AND cp.ID = ". $nPricingId ."
			;";														// Query String
	//ProtocN("ContractPricing: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();											// Neues DB Object
	$aPricings	= $db->GetDBAssoc($sSql);							// Query
	unset($db);														// DB Object zerstoeren

	return $aPricings;
} // GetPricingData()


//---------------------------------------------------------------------------
//- Name		:	GetUploadedPricingFile									-
//- Descript	:	Uploaded Pricing File aus DB lesen						-
//- Args		:	(int)	$nPricingId		- Pricing ID					-
//- Ret-Values	:	(array) $aUplFile		- Uploaded File Array			-
//- created		:	 3.05.2020 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetUploadedPricingFile($nPricingId)
{
	$aUplFile = [];											// Upload File Array anlegen
	$sSql = "	SELECT 		*
							, DATE_FORMAT(Datum, '%d.%m.%Y')	AS	UplDate
				FROM 		PricingUploads
				WHERE 		PricingID = ". $nPricingId ."
			;";														// Query String
	//ProtocN("ContractPricing: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();											// Neues DB Object
	$aUplFile	= $db->GetDBAssoc($sSql);							// Query
	unset($db);														// DB Object zerstoeren

	return $aUplFile;												// Zurueck mit Upload File Daten
} // GetUploadedPricingFile()


//---------------------------------------------------------------------------
//- Name		:	IsContractConcluded										-
//- Descript	:	Conclude Status des Contractes ermitteln				-
//-						Zur Ueberpruefung, ob der Contract zwischenzeitlich	-
//-						concluded wurde und Proposal nicht mehr geaendert	-
//-						werden darf.										-
//- Args		:	(int) $nContractRefId	- Contract Ref ID				-
//- Ret-Values	:	(bool $bConcluded		- true = concluded				-
//- created		:	27.07.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function IsContractConcluded($nContractRefId)
{
	$nDefIdx	= 1;
	$bConcluded = false;

	$sSql = "SELECT ConcludedByPmsc, ConcludedBySo FROM Contracts WHERE ID = ". $nContractRefId .";";
	//ProtocN("ContractPricing: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aStatus	= $db->GetDBAssoc($sSql);
	unset($db);

	if (($aStatus[$nDefIdx]['ConcludedByPmsc'] != "") ||
		($aStatus[$nDefIdx]['ConcludedBySo'] != ""))
		$bConcluded = true;

	return $bConcluded;
} // IsContractConcluded()


//---------------------------------------------------------------------------
//- Name		:	ToggleUplApprove										-
//- Descript	:	Uploaded Files Approved Flag schalten					-
//- Args		:	(int)	$nFileId		- File ID						-
//-					(int)	$nApprPricId	- Pricing ID					-
//-					(int)	$nToggleAppr	- Toggle Modus					-
//- Ret-Values	:	keine (void)											-
//- created		:	 5.03.2020 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ToggleUplApprove($nFileId, $nApprPricId, $nToggleAppr)
{
	$aRet = [];
 global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sSql = "	UPDATE 	PricingUploads
				SET		Approved	= ". $nToggleAppr ."
				WHERE	ID 	  			= ". $nFileId ."
						AND PricingID	= ". $nApprPricId ."
			;";														// Query String
	//ProtocN("ContractPricing: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();										// Neues DB Object
		$aDbResult	= $db->execute($sSql);							// Query

		if ($aDbResult == false)
		{
			ProtocN("ContractPricing: Problems occurred when toggle", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$aRet['Msg'] .= "ContractPricing: Problems occurred when toggle <br>";
		}

		unset($db);
	}
	else
		ProtocN("ContractPricing: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
} // ToggleUplApprove()


?>