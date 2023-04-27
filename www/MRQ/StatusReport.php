<?php

//---------------------------------------------------------------------------
//- Name	:	StatusReport.php											-
//- Descript:	Reportanzeige fuer Status des Contract Programmes			-
//- Notice	:	Diese Seite fuehrt einen automatischen Refresh aus			-
//- created	:	18.12.2013 - B. Fischer										-
//- change	:	19.12.2013 - B. Fischer										-
//-					- GetPendingPcasp()						zugefuegt		-
//-					- JS:OpenPcasp()						zugefuegt		-
//-					- StatusReportOut()						geaendert		-
//-				15.01.2014 - B. Fischer										-
//-					- StatusReportOut()						geaendert		-
//-					- GetContractData()						geaendert		-
//-				16.01.2014 - B. Fischer										-
//-					- StatusReportOut()						geaendert		-
//-				13.03.2014 - B. Fischer										-
//-					- JS:OpenPuI()							zugefuegt		-
//-					- GetNotApprovedPuI()					zugefuegt		-
//-					- StatusReportOut()						geaendert		-
//-				 2.04.2014 - B. Fischer										-
//-					- StatusReportOut() in MrqStatusReportOut() geaendert	-
//-				 3.04.2014 - B. Fischer										-
//-					- GetAssessmentData()					zugefuegt		-
//-					- MrqStatusReportOut()					geaendert		-
//-				 4.04.2014 - B. Fischer										-
//-					- $aUserData Abfrage eingebunden						-
//-					- PmscStatusReportOut()					zugefuegt		-
//-					- SoStatusReportOut()					zugefuegt		-
//-					- GetContractData()						geaendert		-
//-				11.04.2014 - B. Fischer										-
//-					- MrqStatusReportOut()					geaendert		-
//-					- SoStatusReportOut()					geaendert		-
//-					- PmscStatusReportOut()					zugefuegt		-
//-				22.04.2014 - B. Fischer										-
//-					- GetAssessmentData()					geaendert		-
//-				25.04.2014 - B. Fischer										-
//-					- Bezeichnung Ship Owner -> Ship Manager geaendert		-
//-				28.04.2014 - B. Fischer										-
//-					- GetNotApprovedTerms()					zugefuegt		-
//-					- GetClientIdsByRole()					zugefuegt		-
//-					- MrqStatusReportOut()					geaendert		-
//-				29.04.2014 - B. Fischer										-
//-					- MrqStatusReportOut()					geaendert		-
//-					- SoStatusReportOut()					geaendert		-
//-					- PmscStatusReportOut()					geaendert		-
//-				30.04.2014 - B. Fischer										-
//-					- GetAssessmentData()					geaendert		-
//-					- MrqStatusReportOut()					geaendert		-
//-					- SoStatusReportOut()					geaendert		-
//-					- PmscStatusReportOut()					geaendert		-
//-				 6.05.2014 - B. Fischer										-
//-					- GetAssessmentData()					geaendert		-
//-				12.05.2014 - B. Fischer										-
//-					- GetContractData()						geaendert		-
//-				19.05.2014 - B. Fischer										-
//-					- GetPersContractRequest()				zugefuegt		-
//-					- MrqStatusReportOut()					geaendert		-
//-				26.08.2014 - B. Fischer										-
//-					- GetNotApprovedPcaspFiles()			zugefuegt		-
//-					- MrqStatusReportOut()					geaendert		-
//-				27.08.2014 - B. Fischer										-
//-					- MrqStatusReportOut()					geaendert		-
//-					- GetNotApprovedPcaspFiles()			geaendert		-
//-				12.09.2014 - B. Fischer										-
//-					- GetContractData()						geaendert		-
//-				20.10.2014 - B. Fischer										-
//-					- GetProposalByContractID()				zugefuegt		-
//-					- MrqStatusReportOut()					geaendert		-
//-					- SoStatusReportOut()					geaendert		-
//-					- PmscStatusReportOut()					geaendert		-
//-				13.11.2014 - B. Fischer										-
//-					- $nStatusReportRefresh	zugefuegt						-
//-																			-
//-				12.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				15.01.2015 - B. Fischer										-
//-					- GetPendingPcasp()						geaendert		-
//-				 2.02.2015 - B. Fischer										-
//-					- $sFilterClient zugefuegt								-
//-					- GetContractData()						geaendert		-
//-					- SelectFilter()						zugefuegt		-
//-					- MrqStatusReportOut()					geaendert		-
//-				 3.02.2015 - B. Fischer										-
//-					- $sFilterVessel zugefuegt								-
//-					- SelectFilter()						geaendert		-
//-					- MrqStatusReportOut()					geaendert		-
//-					- PmscStatusReportOut()					geaendert		-
//-					- SoStatusReportOut()					geaendert		-
//-				11.06.2015 - B. Fischer										-
//-					- MrqStatusReportOut()					geaendert		-
//-					- PmscStatusReportOut()					geaendert		-
//-					- SoStatusReportOut()					geaendert		-
//-					- GetBW_ReportData()					zugefuegt		-
//-				15.06.2015 - B. Fischer										-
//-					- MrqStatusReportOut()					geaendert		-
//-				19.06.2015 - B. Fischer										-
//-					- GetContractIdsWithSameSCNo()			zugefuegt		-
//-					- GetListSameContractNo()				zugefuegt		-
//-					- MrqStatusReportOut()					geaendert		-
//-					- JS:OpenContract() geaendert  nSCNo zugefuegt			-
//-				22.06.2015 - B. Fischer										-
//-					- MrqStatusReportOut()					geaendert		-
//-					- SoStatusReportOut()					geaendert		-
//-				21.08.2015 - B. Fischer										-
//-					- GetNotApprovedTerms()					geaendert		-
//-				 8.09.2015 - B. Fischer										-
//-					- GetContractIdsWithSameSCNo()			geaendert		-
//-					- JS:OpenNotApprovedInvoices()			zugefuegt		-
//-					- MrqStatusReportOut()					geaendert		-
//-					- GetNotApprovedInvoices()				zugefuegt		-
//-				13.07.2017 - B. Fischer										-
//-					- GetAccess4()							zugefuegt		-
//-					- MrqStatusReportOut()					geaendert		-
//-					- PmscStatusReportOut()					geaendert		-
//-					- SoStatusReportOut()					geaendert		-
//-					- GetContractData()						geaendert		-
//-					- GetListSameContractNo()				geaendert		-
//-				20.10.2017 - B. Fischer										-
//-					- GetPendingWeapons()					zugefuegt		-
//-					- MrqStatusReportOut()					geaendert		-
//-					- PmscStatusReportOut()					geaendert		-
//-				29.01.2018 - B. Fischer										-
//-					- GetContractData()						geaendert		-
//-					- GetContractIdsWithSameSCNo()			geaendert		-
//-				 7.02.2018 - B. Fischer										-
//-					- MrqStatusReportOut()					geaendert		-
//-				20.06.2018 - B. Fischer										-
//-					- GetAccess4() aus LIB									-
//-				24.01.2019 - B. Fischer										-
//-					- GetContractData()						geaendert		-
//-				17.04.2019 - B. Fischer										-
//-					- MrqStatusReportOut()					geaendert		-
//-					- PmscStatusReportOut()					geaendert		-
//-					- SoStatusReportOut()					geaendert		-
//-				12.11.2019 - B. Fischer										-
//-					- MrqStatusReportOut()					geaendert		-
//-				 6.07.2021 - B. Fischer										-
//-					- GetPendingPcasp()						geaendert		-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
MrqStatusReportOut();
PmscStatusReportOut();
SoStatusReportOut();
//GetAccess4();
GetAssessmentData();
GetBW_ReportData();
GetClientIdsByRole();
GetContractIdsWithSameSCNo();
GetContractData();
GetListSameContractNo();
GetNotApprovedInvoices();
GetNotApprovedPcaspFiles();
GetNotApprovedPuI();
GetNotApprovedTerms();
GetOpenToDoEntries();
GetPendingPcasp();
GetPendingWeapons();
GetPersContractRequest();
GetProposalByContractID();
MyHtmlHeader();
SelectFilter();
*/


require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');


// ShowGET();
// ShowPOST();


$bSqlExecAUS = false;												// speichern der Datensaetze (Global)


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sRoleID			= $_SESSION['Role'];							// Role ID 
$sName				= "StatusReport";								// Name HTML Funktion
$sJSFileName		= "StatusReport";								// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "StatusReport";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nDsnr				= $_GET['key'];									// Client ID
$sListe				= $_GET['lst'];									// zugehoeriges Listenformular von dem der Aufruf stammt
$sTitle				= "Status Report";								// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index
$aAccess4			= [];										// Leeres Array Access for
$bStatusTimeColor	= false;											// Farbschaltungen nach Zeit


global $nStatusReportRefresh;
$nRefreshSek = $nStatusReportRefresh == 0 ? 30 : $nStatusReportRefresh;


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");

$nCompanyId = null;
$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);				// Userdaten in Array ablegen
if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '') 
	$nCompanyId = $aUserData[$nDefIdx]['fk_company'];


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['fc'])		&& $_GET['fc']		!= ""	? $sFilterClient		 = $_GET['fc']		: $sFilterClient	= "";
isset($_POST['fc'])		&& $_POST['fc']		!= ""	? $sFilterClient		 = $_POST['fc']		: "";
isset($_GET['fv'])		&& $_GET['fv']		!= ""	? $sFilterVessel		 = $_GET['fv']		: $sFilterVessel	= "";
isset($_POST['fv'])		&& $_POST['fv']		!= ""	? $sFilterVessel		 = $_POST['fv']		: "";

$aAccess4 = GetAccess4($nCompanyId);


//---
//- JavaScript
//---
$sJs =  "

			function funFilter(obj, sOriginalFile, nMenuId)
			{
				var ClientId	= GetDocumentValueById('fc', 0);
				var VesselId	= GetDocumentValueById('fv', 0);
				var o			= document.getElementById('reading');
				//alert('funFilter - ClientId=('+ClientId+'), VesselId=('+VesselId+')');

				if (o)
					o.innerHTML = 'reading data ...';

				self.location=sOriginalFile+'?B='+nMenuId+'&fc='+ClientId+'&fv='+VesselId+''; 
			} // funFilter()

		";


//---
//- HTML Ausgabe
//---
MyHtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $nRefreshSek, $sJs, $sJSFileName);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nDsnr, "", "", "", $sBodyJSFileName, 100, $aTmpArg);

switch ($sRoleID)
{
	case CLIENT_MRQ:
		SelectFilter($nMenuID, $sRoleID, $nCompanyId, $sOriginalFile, $sFilterClient, $sFilterVessel);
		MrqStatusReportOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $sRoleID, $nCompanyId, $aAccess4, $sFilterClient, $sFilterVessel);
		break;

	case CLIENT_PMSC:
		SelectFilter($nMenuID, $sRoleID, $nCompanyId, $sOriginalFile, $sFilterClient, $sFilterVessel);
		PmscStatusReportOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $sRoleID, $nCompanyId, $aAccess4, $sFilterClient);
		break;

	case CLIENT_REEDER:
		SelectFilter($nMenuID, $sRoleID, $nCompanyId, $sOriginalFile, $sFilterClient, $sFilterVessel);
		SoStatusReportOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $sRoleID, $nCompanyId, $aAccess4, $sFilterVessel);
		break;
} // switch


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	MrqStatusReportOut										-
//- Descript	:	Ausgabe der Status Report HTML Seite - MRQ Version		-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Prog Name					-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(string) $sMode				- Modus						-
//-					(string) $sRoleID			- Role ID					-
//-					(int)	 $nCompanyId		- Company ID 				-
//-					(array)	 $aAccess4			- Access for				-
//-					(string) $sFilterClient		- Filter Client				-
//- Ret-Values	:	keine (void)											-
//- created		:	18.12.2013 - B. Fischer									-
//- change		:	19.12.2013 - B. Fischer									-
//-						- PCASP eingebunden									-
//-					15.01.2014 - B. Fischer									-
//-						- Button in Concluded Contracts wechselt die Farbe	-
//-							je nach ueberschreiten des Disembarkation Date	-
//-					16.01.2014 - B. Fischer									-
//-						- Box 'Declined by PMSC' zugefuegt					-
//-						- Buttons in den Boxen 2 Spaltig auflisten			-
//-						- Button in Proposed + Concluded by So wechselt die -
//-							Farbe je nach ueberschreiten des Date			-
//-					13.03.2014 - B. Fischer									-
//-						- Box 'ToDo' gegen 'PuI Not Approved' ausgetauscht	-
//-					 3.04.2014 - B. Fischer									-
//-						- 3te Status Report Zeile eingefuegt				-
//-					 4.04.2014 - B. Fischer									-
//-						- $nCompanyId zugefuegt								-
//-					11.04.2014 - B. Fischer									-
//-						- Buttonfarben in Variablen gelegt					-
//-					28.04.2014 - B. Fischer									-
//-						- Boxen Terms Shipmanager + Terms PMSC gefuellt		-
//-					29.04.2014 - B. Fischer									-
//-						- Mouseover Tip fuer Contractbuttons eingebunden	-
//-					30.04.2014 - B. Fischer									-
//-						- GetAssessmentData() mit RoleId + CompanyId		-
//-							aufrufen										-
//-					19.05.2014 - B. Fischer									-
//-						- Block "PersContact" zugefuegt						-
//-					26.08.2014 - B. Fischer									-
//-						- Block PCASP aufgeteilt in 						-
//-								PCASP - Pendig								-
//-								PCASP - Not Approved Files					-
//-					27.08.2014 - B. Fischer									-
//-						- doppelte Eintr. in Pending + Not Approved filtern	-
//-					24.09.2014 - B. Fischer									-
//-						- Accessment Anzeige laeuft nach einer Woche ab		-
//-					20.10.2014 - B. Fischer									-
//-						- GetProposalByContractID() eingebunden				-
//-						- Neue Spalte Proposed with Proposal eingefuegt.	-
//-					 2.02.2015 - B. Fischer									-
//-						- $sFilterClient zugefuegt							-
//-					 3.02.2015 - B. Fischer									-
//-						- $sFilterVessel zugefuegt							-
//-					11.06.2015 - B. Fischer									-
//-						- Biannual / Weekly Report zugefuegt				-
//-					15.06.2015 - B. Fischer									-
//-						- P&I Club deaktiviert (auskommentiert				-
//-						- Terms SO deaktiviert (auskommentiert)				-
//-					19.06.2015 - B. Fischer									-
//-						- Proposed zeigt gruppierte Button mit Schiffsname	-
//-							+ ETA Datum und springt in Contract ID Liste	-
//-						- Proposed with pricing zeigt gruppierte Buttons	-
//-							und springt in Contract ID Liste				-
//-					 8.09.2015 - B. Fischer									-
//-						- Block Invoices (Zeile 3 Spalte 2) eingebunden		-
//-					13.07.2017 - B. Fischer									-
//-						- $aAccess4 zugefuegt								-
//-					20.10.2017 - B. Fischer									-
//-						- Bereich Weapons zugefuegt							-
//-						- JS:OpenWeapon() eingebunden						-
//-					 7.02.2018 - B. Fischer									-
//-						- PCASP Button in Grau, CheckUrgent in Rot			-
//-					17.04.2019 - B. Fischer									-
//-						- $bStatusTimeColor eingebunden						-
//-						- ExistMissionFolder() eingebunden					-
//-					12.11.2019 - B. Fischer									-
//-						- Block PCASP Pending Button bei Urgent rot			-
//---------------------------------------------------------------------------

function MrqStatusReportOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $sRoleID, $nCompanyId, $aAccess4, $sFilterClient, $sFilterVessel)
{
	global $bStatusTimeColor;										// Global Farbschaltung nach Zeit

	$nDefIdx  = 1;													// Default Index
	$nAnzTabs = 4;													// Anzahl Tabs
	$sNowDate = date('d.m.Y');										// Datum Jetzt
	$sNowTime = date('H:i');										// Zeit Jetzt

	if ($bStatusTimeColor == true)									// Farbschaltung nach Zeit aktiv ?
	{
		$sButtonColorGrau  = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
		$sButtonColorRot   = "background-color:#FA463C;color:#000000;";	// Button Farbe Rot
		$sButtonColorGelb  = "background-color:#FFFF00;color:#000000;";	// Button Farbe Gelb
		$sButtonColorGruen = "background-color:#00FF00;color:#000000;";	// Button Farbe Gruen
	}
	else
	{
		$sButtonColorGrau  = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
		$sButtonColorRot   = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
		$sButtonColorGelb  = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
		$sButtonColorGruen = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
	}

	$aContractData = GetContractData($sRoleID, $nCompanyId, $aAccess4, $sFilterClient, $sFilterVessel);		// Contract Daten aus DB lesen
	$aSoClients 	= GetClientIdsByRole(CLIENT_REEDER);			// Reeder Client IDs aus DB lesen
	$aPmscClients	= GetClientIdsByRole(CLIENT_PMSC);				// Pmsc Client IDs aus DB lesen


//---
//- 1te Report Zeile
//---
	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "Report1");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");								// Tab Spalten festlegen
	HtmlTrOpen();																// TR Oeffnen
	HtmlMakeLabel("New", "ohne_rahmen text_titel", "valign:baseline;");			// Box Titel
	HtmlMakeLabel("Proposal", "ohne_rahmen text_titel", "valign:baseline;");	// Box Titel
	HtmlMakeLabel("Concluded by Ship Manager", "ohne_rahmen text_titel");		// Box Titel
	HtmlMakeLabel("Concluded", "ohne_rahmen text_titel");						// Box Titel
	HtmlTrClose();																// TR Schliessen


//---
//- Spalten - 1te Report Zeile
//---
	HtmlTrOpen();													// TR Oeffnen


//---
//- Proposed Contracts
//---
	echo "<TD class='mit_rahmen tabtop'> \n";
	echo "<TABLE id='Proposed' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";
	$sButtonColor = $sButtonColorGrau;
	$nEintrag = 0;

	$aSameContracts = GetListSameContractNo($sRoleID, $sFilterClient, $aAccess4, $sFilterVessel);	// Gruppierte Liste aus DB

	foreach ($aSameContracts AS $nKey => $aContractEntry)			// Gruppierung durchlaufen
	{
		$sColorInfo = "";
		$bDontShowHere = false;
		$aContractIds = GetContractIdsWithSameSCNo($aContractEntry['SCNo']);	// Contracte mit gleicher SCNo einlesen

		if ((is_countable($aContractIds) ? count($aContractIds) : 0) > 0)								// Nur durchlaufen, wenn Daten vorhanden
		{
			foreach ($aContractIds AS $aContractIdsEntry)
			{
		 		$aProposals = GetProposalByContractID($aContractIdsEntry['ID']);

	 			if ((is_countable($aProposals) ? count($aProposals) : 0) == 0)						// Nur durchlaufen, wenn Daten vorhanden
	 			{
					$nList = PROPOSED_CONTRACTS;
					$sContractId = $aContractEntry['ContractID'];
					$sContrRefId = $aContractEntry['ID'];

					$aProposedTimeDiff = CalculateTimeDiff($aContractEntry['Proposed'], $aContractEntry['ProposedTime'], $sNowDate, $sNowTime);

					if ($aProposedTimeDiff['Std'] < 4) 				// Im Zeitraum
					{
						$sButtonColor = $sButtonColorGrau;			// Button Grau
						$sColorInfo	  = "0 - 4 hours";
					}
					elseif (($aProposedTimeDiff['Std'] >= 4) &&		// aelter als 4 Std
							($aProposedTimeDiff['Std'] < 8))		// aber juenger als 8 Std
					{
						$sButtonColor = $sButtonColorGelb;			// Button Gelb
						$sColorInfo	  = "4 - 8 hours";
					}
					elseif ($aProposedTimeDiff['Std'] >= 8)			// Aelter als 8 Std
					{
						$sButtonColor = $sButtonColorRot;			// Button Rot
						$sColorInfo	  = "more than 8 hours";
					}

					$sColorInfo .= " | ". $aContractEntry['VesselName'] ." | ". MyEscapeString(GetCompanyNameById($aContractEntry['CompanyID'])) ." / ". MyEscapeString(GetCompanyNameById($aContractEntry['PmscID'])) ." / ". $sContractId;
	 			}
	 			else 
	 				$bDontShowHere = true;
			} // foreach
		}
		else														// Leere Contracte
			$bDontShowHere = true;									//	nicht anzeigen

		if ($bDontShowHere == false)								// Min einer hat Proposal - Im Proposal Feld anzeigen
		{
			if ($nEintrag % 2 == 0)									// Max 2 Buttons pro Zeile
				HtmlTrOpen();										// TR Oeffnen

			$sButtonText = $aContractEntry['VesselName']. " ".$aContractEntry['BoardingEta'];

			HtmlMakeInputField("Proposed:".$nKey, "button", "button_small", $sButtonText, true, $sButtonColor, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sColorInfo)) ."');\" onmouseout='UnTip()'; onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."', '". $aContractEntry['SCNo'] ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)									// Max 2 Buttons pro Zeile
				HtmlTrClose();										// TR Schliessen

			$nEintrag++;
		}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Proposed with Pricing
//---
	echo "<TD class='mit_rahmen tabtop'> \n";
	echo "<TABLE id='ProposedWithPricing' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";
	$sButtonColor = $sButtonColorGrau;
	$nEintrag = 0;
	$nList = PROPOSED_CONTRACTS;

	$aSameContracts = GetListSameContractNo($sRoleID, $sFilterClient, $aAccess4, $sFilterVessel);	// Gruppierte Liste aus DB

	foreach ($aSameContracts AS $nKey => $aContractEntry)			// Gruppierung durchlaufen
	{
		$sColorInfo 	= "";
		$bDontShowHere	= true;
		$nCountProposal = 0;
		$aContractIds	= GetContractIdsWithSameSCNo($aContractEntry['SCNo']);	// Contracte mit gleicher SCNo einlesen

	 	if (($aContractEntry['ConcludedByPmsc'] == "") &&			// Noch nicht Concluded by PMSC
	 		($aContractEntry['ConcludedBySo'] == ""))				//		oder ShipManager
	 	{
			if ((is_countable($aContractIds) ? count($aContractIds) : 0) > 0)							// Nur durchlaufen, wenn Daten vorhanden
			{
		 		foreach ($aContractIds AS $aContractIdsEntry)
				{
					$aProposals = GetProposalByContractID($aContractIdsEntry['ID']);

					if ((is_countable($aProposals) ? count($aProposals) : 0) > 0)						// Proposal vorhanden
					{
						$nCountProposal++;							// Proposalzaehler erhoehen
						$bDontShowHere = false;						// Anzeigen
					}
				} // foreach
			}
			else 													// Leere Contracte
				$bDontShowHere = true;								//	nicht Anzeigen

			if ($bDontShowHere == false)							// Min einer hat Proposal - Im Proposal Feld anzeigen
			{
				if ($nEintrag % 2 == 0)								// Max 2 Buttons pro Zeile
					HtmlTrOpen();									// TR Oeffnen

				$sPrButtonColorGelb  = "background-color:#FFFF00;color:#000000;";	// Button Farbe Gelb
				$sPrButtonColorGruen = "background-color:#00FF00;color:#000000;";	// Button Farbe Gruen

				if ((is_countable($aContractIds) ? count($aContractIds) : 0) == $nCountProposal)		// Es liegen fuer alle Proposals vor
				{
					$sButtonColor = $sPrButtonColorGruen;			// Button Gruen
					$sColorInfo	  = "All proposals submitted";		// Button Info
				}
				else												// Kontrakte ohne Proposal vorhanden
				{
					$sButtonColor = $sPrButtonColorGelb;			// Button Gelb
					$sColorInfo	  = " Proposals missing";			// Button Info
				}

				$sButtonText = $aContractEntry['VesselName']. " ".$aContractEntry['BoardingEta'];

				HtmlMakeInputField("Proposed:".$nKey, "button", "button_small", $sButtonText, true, $sButtonColor, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sColorInfo)) ."');\" onmouseout='UnTip()'; onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."', '". $aContractEntry['SCNo'] ."');\"", 1, "class='ohne_rahmen'");

				if ($nEintrag % 2 != 0)								// Max 2 Buttons pro Zeile
					HtmlTrClose();									// TR Schliessen

				$nEintrag++;										// Buttonzaehler erhoehen
			}
	 	}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Concluded by SO
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='ConcludedSo' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";
	$sButtonColor = $sButtonColorGrau;
	$nEintrag = 0;

	foreach ($aContractData AS $nKey => $aContractEntry)
	{
		$sColorInfo = "";

		if (($aContractEntry['ConcludedBySo'] != "") && 
			($aContractEntry['ConcludedByPmsc'] == "") &&
			($aContractEntry['Withdrawn'] == "") &&
			($aContractEntry['DeclinedBySo'] == "") &&
			($aContractEntry['DeclinedByPmsc'] == ""))
		{
			$nList = PROPOSED_CONTRACTS; //CONCLUDED_CONTRACTS;
			$sContractId = $aContractEntry['ContractID'];
			$sContrRefId = $aContractEntry['ID'];

			$aConcludeSoTimeDiff = CalculateTimeDiff($aContractEntry['ConcludedBySo'], $aContractEntry['ConcludedBySoTime'], $sNowDate, $sNowTime);

			if ($aConcludeSoTimeDiff['Std'] < 4) 					// Im Zeitraum
			{
				$sButtonColor = $sButtonColorGrau;					// Button Grau
				$sColorInfo	  = "0 - 4 hours";
			}
			elseif (($aConcludeSoTimeDiff['Std'] >= 4) &&			// aelter als 4 Std
					($aConcludeSoTimeDiff['Std'] < 8))				// aber juenger als 8 Std
			{
				$sButtonColor = $sButtonColorGelb;					// Button Gelb
				$sColorInfo	  = "4 - 8 hours";
			}
			elseif ($aConcludeSoTimeDiff['Std'] >= 8)				// Aelter als 8 Std
			{
				$sButtonColor = $sButtonColorRot;					// Button Rot
				$sColorInfo	  = "more than 8 hours";
			}

			$sColorInfo .= " | ". $aContractEntry['VesselName'] ." | ". MyEscapeString(GetCompanyNameById($aContractEntry['CompanyID'])) ." / ". MyEscapeString(GetCompanyNameById($aContractEntry['PmscID']));

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			HtmlMakeInputField("ConcludedSo:".$nKey, "button", "button_small", $sContractId, true, $sButtonColor, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sColorInfo)) ."');\" onmouseout='UnTip()'; onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Concluded
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='Concluded' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";
	$nEintrag = 0;

	foreach ($aContractData AS $nKey => $aContractEntry)
	{
		$sColorInfo = "";

		if (($aContractEntry['ConcludedBySo'] != "") && 
			($aContractEntry['ConcludedByPmsc'] != "") &&
			($aContractEntry['Withdrawn'] == "") &&
			($aContractEntry['DeclinedBySo'] == "") &&
			($aContractEntry['DeclinedByPmsc'] == ""))
		{
			$nList = CONCLUDED_CONTRACTS;
			$sContractId = $aContractEntry['ContractID'];
			$sContrRefId = $aContractEntry['ID'];
			$sButtonColor = $sButtonColorGrau;

//---
//- Farbschaltung auf Grund Zeit Ablauf
//---
			$aEmbTimeDiff = CalculateTimeDiff($aContractEntry['EmbarkationDate'], $aContractEntry['EmbarkationTime'], $sNowDate, $sNowTime);
			$aDisEmbTimeDiff = CalculateTimeDiff($aContractEntry['DisembarkationDate'], $aContractEntry['DisembarkationTime'], $sNowDate, $sNowTime);

			if ($aEmbTimeDiff['Std'] < 0)							// Noch vor Embarkation
			{
				$sButtonColor = $sButtonColorGrau;					// Button Grau
				$sColorInfo	  = "before Embarkation";
			}
			elseif ($aDisEmbTimeDiff['Std'] < 0) 					// Im Zeitraum
			{
				$sButtonColor = $sButtonColorGruen;					// Button Gruen
				$sColorInfo	  = "Voyage";
			}
			elseif ($aDisEmbTimeDiff['Std'] < (10 * 24))			// unter 10 Tage
			{
				$sButtonColor = $sButtonColorGelb;					// Button Gelb
				$sColorInfo	  = "within 10 days after Disembarkation";
			}
			elseif ($aDisEmbTimeDiff['Std'] >= (10 * 24))			// Aelter als 10 Tage
			{
				$sButtonColor = $sButtonColorRot;					// Button Rot
				$sColorInfo	  = "more than 10 days after Disembarkation";
			}

//---
//- Farbschaltung auf Grund Mission Folder Daten
//---			
			if (ExistMissionFolder($sContrRefId) > 0)				// Existiert ein Mission Folder
				$sButtonColor = "background-color:#00FF00;";		// Farbe auf Gruen setzen
			else
				$sButtonColor = $sButtonColorGrau;					// Sonst bleibt es grau

			$sColorInfo .= " | ". $aContractEntry['VesselName'] ." | ". MyEscapeString(GetCompanyNameById($aContractEntry['CompanyID'])) ." / ". MyEscapeString(GetCompanyNameById($aContractEntry['PmscID'])) ." / ". $sContractId;

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			HtmlMakeInputField("Concluded:".$nKey, "button", "button_small", $sContractId, true, $sButtonColor, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sColorInfo)) ."');\" onmouseout='UnTip()'; onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";



	HtmlTrClose();													// TR Schliessen
	HtmlSubTableEnd();												// Subtable 1te Reportzeile schliessen


//---
//- 2te Report Zeile
//---
	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "Report2");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");					// Tab Spalten festlegen
	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Declined",	"ohne_rahmen text_titel");						// Box Titel
	HtmlMakeLabel("Weapon",		"ohne_rahmen text_titel", "valign:baseline;");	// Box Titel
	HtmlMakeLabel("PCASP", 		"ohne_rahmen text_titel");						// Box Titel
	HtmlMakeLabel("Assessment", "ohne_rahmen text_titel", "valign:baseline;");	// Box Titel
	HtmlTrClose();													// TR Schliessen


//---
//- Spalten - 2te Report Zeile
//---
	HtmlTrOpen();													// TR Oeffnen


//---
//- Declined
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='Declined' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	$sButtonColor = $sButtonColorGrau;
	$nEintrag = 0;

	foreach ($aContractData AS $nKey => $aContractEntry)
	{
		if (($aContractEntry['ConcludedBySo'] == "") && 
			($aContractEntry['ConcludedByPmsc'] == "") &&
			($aContractEntry['Withdrawn'] == "") &&
			(($aContractEntry['DeclinedBySo'] != "") ||
			($aContractEntry['DeclinedByPmsc'] != "")))
		{
			$nList = CONCLUDED_CONTRACTS;
			$sContractId = $aContractEntry['ContractID'];
			$sContrRefId = $aContractEntry['ID'];

			if ($aContractEntry['ApproveDeclineByPmsc'] == 0)		// Nicht approved
				$sButtonColor = $sButtonColorGrau;					//$sButtonColorRot;					// Button Rot
			else
				$sButtonColor = $sButtonColorGrau;					// Button grau

			if ($aContractEntry['DeclinedByPmsc'] != "")
				$aTimeDiff = CalculateTimeDiff($aContractEntry['DeclinedByPmsc'], $aContractEntry['DeclinedByPmscTime'], $sNowDate, $sNowTime);
			else
				$aTimeDiff = CalculateTimeDiff($aContractEntry['DeclinedBySo'], $aContractEntry['DeclinedBySoTime'], $sNowDate, $sNowTime);

			if ($aTimeDiff['Std'] < (7 * 24))						// und Juenger als 1 Woche
			{
				if ($nEintrag % 2 == 0)
					HtmlTrOpen();									// TR Oeffnen

				HtmlMakeInputField("ConcludedSo:".$nKey, "button", "button_small", $sContractId, true, $sButtonColor, "", "onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

				if ($nEintrag % 2 != 0)
					HtmlTrClose();									// TR Schliessen

				$nEintrag++;
			}
		}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Weapon 
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='Weapon' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	$nEintrag = 0;
	$aWeapons = GetPendingWeapons(0);								// Waffen Daten aus DB holen

	if (is_countable($aWeapons > 0) ? count($aWeapons > 0) : 0)										// Pending Weapons vorhanden ?
	{
		foreach ($aWeapons AS $nWeaponsKey => $aWeaponsEntry)
		{
			$sButtontext = GetCompanyNameById($aWeaponsEntry['PmscID'])." - ". $aWeaponsEntry['SerialNo'];

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			HtmlMakeInputField("Weapon:".$aWeaponsEntry['ID'], "button", "button_small", $sButtontext, true, $sButtonColorRot, "", "onclick=\"javascript:OpenWeapon('". $nMenuID ."', '". $aWeaponsEntry['PmscID'] ."', '". $aWeaponsEntry['ID'] ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		} // foreach
	}
	else
	{
		HtmlTrOpen();												// TR Oeffnen
		HtmlLeerTd(1, "ohne_rahmen");								// Leeres Feld anzeigen
		HtmlTrClose();												// TR Schliessen
	}

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- PCASP - Pending
//---
	$sUrgentButtonColorGrau  = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
	$sUrgentButtonColorRot   = "background-color:#FA463C;color:#000000;";	// Button Farbe Rot

	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='PCASP' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	$nEintrag = 0;
	$aPcasp = GetPendingPcasp();

	if (is_countable($aPcasp > 0) ? count($aPcasp > 0) : 0)											// Pending PCASP vorhanden ?
	{
		foreach ($aPcasp AS $nPcaspKey => $aPcaspEntry)
		{
			$sButtontext = GetCompanyNameById($aPcaspEntry['PmscID'])." - ". $aPcaspEntry['GivenNames'];

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			$sButtonColor = $aPcaspEntry['CheckUrgent'] == 1 ? $sUrgentButtonColorRot : $sUrgentButtonColorGrau;
			HtmlMakeInputField("Pcasp:".$aPcaspEntry['FamilyName']." - ".$aPcaspEntry['GivenNames'], "button", "button_small", $sButtontext, true, $sButtonColor, "", "onclick=\"javascript:OpenPcasp('". $nMenuID ."', '". $aPcaspEntry['PmscID'] ."', '". $aPcaspEntry['ID'] ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		} // foreach
	}
	else
	{
		HtmlTrOpen();												// TR Oeffnen
		HtmlLeerTd(1, "ohne_rahmen");								// Leeres Feld anzeigen
		HtmlTrClose();												// TR Schliessen
	}


	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Assessment
//---
	$nEintrag = 0;
	echo "<TD class='mit_rahmen tabtop'> \n";
	echo "<TABLE id='Assessment' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	$aAssessment = GetAssessmentData($sRoleID, $nCompanyId);		// Assessment Daten aus DB holen

	if (is_countable($aAssessment > 0) ? count($aAssessment > 0) : 0)									// Poor oder VeryPoor Assessment vorhanden ?
	{
		foreach ($aAssessment AS $nAssessmentKey => $aAssessmentEntry)
		{
			$sButtontext = $aAssessmentEntry['ContractID'];

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			$aTimeDiff = CalculateTimeDiff($aAssessmentEntry['AssessmentDatum'], $aAssessmentEntry['AssessmentZeit'], $sNowDate, $sNowTime);

			if ($aTimeDiff['Std'] < (7 * 24))						// und Juenger als 1 Woche
				HtmlMakeInputField("Assessment:".$aAssessmentEntry['ContractID'], "button", "button_small", $sButtontext, true, $sButtonColorRot, "", "onclick=\"javascript:OpenContractPostReports('". $nMenuID ."', '". $aAssessmentEntry['ContractRefID'] ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		} // foreach
	}

	echo "</TABLE>\n";
	echo "</TD>\n";



	HtmlTrClose();													// TR Schliessen
	HtmlSubTableEnd();												// Subtable 2te Reportzeile schliessen



//---
//- 3te Report Zeile
//---
	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "Report2");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");					// Tab Spalten festlegen
	HtmlTrOpen();																// TR Oeffnen
	HtmlMakeLabel("Terms PMSC",						"ohne_rahmen text_titel");	// Box Titel
	HtmlMakeLabel("Invoices",						"ohne_rahmen text_titel");	// Box Titel
	HtmlMakeLabel("Security Reports",				"ohne_rahmen text_titel");	// Box Titel
	HtmlMakeLabel("Personal Contact Request Info",	"ohne_rahmen text_titel");	// Box Titel
	HtmlTrClose();																// TR Schliessen


//---
//- Spalten - 3te Report Zeile
//---
	HtmlTrOpen();													// TR Oeffnen


//---
//- Terms PMSC
//---
	$nEintrag = 0;
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='TermPmsc' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	foreach ($aPmscClients AS $aPmscClientsEntry)
	{
		for ($i = 1; $i <= 3; $i++)									// Fuer jeden moeglichen Button
		{
			$aPmscTerms = GetNotApprovedTerms($aPmscClientsEntry['ID'], $i);

			if ((is_countable($aPmscTerms) ? count($aPmscTerms) : 0) > 0)
			{
				if ($nEintrag % 2 == 0)
					HtmlTrOpen();									// TR Oeffnen

				HtmlMakeInputField("ClientTerm", "button", "button_small", $aPmscTerms[$nDefIdx]['ButtonText'], true, $sButtonColorRot, "", "onclick=\"javascript:OpenTerm('". $nMenuID ."', '". CLIENT_PMSC ."', '". $aPmscTerms[$nDefIdx]['ClientID'] ."');\"", 1, "class='ohne_rahmen'");

				if ($nEintrag % 2 != 0)
					HtmlTrClose();									// TR Schliessen
				$nEintrag++;
			}
		} // for
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Invoices
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='Invoices' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	$aInvoices = GetNotApprovedInvoices();							// Not approved Invoices aus DB lesen

	if (is_countable($aInvoices > 0) ? count($aInvoices > 0) : 0)										// Not Approved Invoices vorhanden ?
	{
		foreach ($aInvoices AS $aInvoicesEntry)						// Alle Eintraege durchlaufen
		{
			$sButtontext = "INV_".GetContractIdByContractDbId($aInvoicesEntry['ContractRefID']);

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			HtmlMakeInputField("Invoice:".$aInvoicesEntry['ContractRefID'], "button", "button_small", $sButtontext, true, $sButtonColorRot, "", "onclick=\"javascript:OpenNotApprovedInvoices('". $nMenuID ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen

			$nEintrag++;
		} // foreach
	}

	HtmlTrOpen();													// TR Oeffnen
	HtmlLeerTd(1, "ohne_rahmen");									// Leeres Feld anzeigen
	HtmlTrClose();													// TR Schliessen

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Biannual / Weekly Report
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='BW_Report' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	HtmlTrOpen();													// TR Oeffnen
	$aBiannualReports = GetBW_ReportData("B");
	$sB_ButtonText = "Security Report ".$aBiannualReports[$nDefIdx]['ReportDate'];
	$aWeeklyReports = GetBW_ReportData("W");
	$sW_ButtonText = "Weekly Report ".$aWeeklyReports[$nDefIdx]['ReportDate'];

 	HtmlMakeInputField("BiannualReport", "button", "button_small", $sB_ButtonText, true, $sButtonColorRot, "", "onclick=\"javascript:OpenBW_Report('". $aBiannualReports[$nDefIdx]['Path'] ."', '". $aBiannualReports[$nDefIdx]['Filename'] ."');\"", 1, "class='ohne_rahmen'");
 	HtmlMakeInputField("WeeklyReport",	 "button", "button_small", $sW_ButtonText, true, $sButtonColorRot, "", "onclick=\"javascript:OpenBW_Report('". $aWeeklyReports[$nDefIdx]['Path'] ."', '". $aWeeklyReports[$nDefIdx]['Filename'] ."');\"",   1, "class='ohne_rahmen'");
	HtmlLeerTd(1, "ohne_rahmen");									// Leeres Feld anzeigen
	HtmlTrClose();													// TR Schliessen

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- PersContact
//---
	$nEintrag = 0;
	$nPersContactInfoAktivStd = 48;

	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='PersContact' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	$aPersContactData = GetPersContractRequest();					// Pers Contact Request Daten aus DB holen

	if (is_countable($aPersContactData > 0) ? count($aPersContactData > 0) : 0)								// Pers Contact Daten vorhanden ?
	{
		foreach ($aPersContactData AS $nPersContactKey => $aPersContactEntry)
		{
			$sButtontext = $aPersContactEntry['UserName'];

			$aPersContactTimeDiff = CalculateTimeDiff($aPersContactEntry['PersContactDate'], $aPersContactEntry['PersContactTime'], $sNowDate, $sNowTime);

			if ($aPersContactTimeDiff['Std'] < $nPersContactInfoAktivStd)	// und Juenger als n Std
			{
				if ($nEintrag % 2 == 0)
					HtmlTrOpen();									// TR Oeffnen

				HtmlMakeInputField("PersContact:".$aPersContactEntry['ID'], "button", "button_small", $sButtontext, true, $sButtonColorGrau, "", "onclick=\"javascript:OpenPersContactInfo('". $nMenuID ."', '". $aPersContactEntry['ID'] ."');\"", 1, "class='ohne_rahmen'");

				if ($nEintrag % 2 != 0)
					HtmlTrClose();									// TR Schliessen
				$nEintrag++;
			}
		} // foreach
	}

	echo "</TABLE>\n";
	echo "</TD>\n";


	HtmlTrClose();													// TR Schliessen
	HtmlSubTableEnd();												// Subtable 3te Reportzeile schliessen
} // MrqStatusReportOut()


//---------------------------------------------------------------------------
//- Name		:	PmscStatusReportOut										-
//- Descript	:	Ausgabe der Status Report HTML Seite - PmSC Version		-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Prog Name					-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(string) $sMode				- Modus						-
//-					(string) $sRoleID			- Role ID					-
//-					(int)	 $nCompanyId		- Company ID 				-
//-					(array)	 $aAccess4			- Access for				-
//-					(string) $sFilterClient		- Filter Client				-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.04.2014 - B. Fischer									-
//- change		:	11.04.2014 - B. Fischer									-
//-						- Buttonfarben in Variablen gelegt					-
//-					29.04.2014 - B. Fischer									-
//-						- Mouseover Tip fuer Contractbuttons eingebunden	-
//-					30.04.2014 - B. Fischer									-
//-						- GetAssessmentData() mit RoleId + CompanyId		-
//-							aufrufen										-
//-					20.10.2014 - B. Fischer									-
//-						- GetProposalByContractID() eingebunden				-
//-						- Neue Spalte Proposed with Proposal eingefuegt.	-
//-					 3.02.2015 - B. Fischer									-
//-						- $sFilterClient zugefuegt							-
//-					11.06.2015 - B. Fischer									-
//-						- Biannual / Weekly Report zugefuegt				-
//-					13.07.2017 - B. Fischer									-
//-						- $aAccess4 zugefuegt								-
//-					20.10.2017 - B. Fischer									-
//-						- Bereich Weapon zugefuegt							-
//---------------------------------------------------------------------------

function PmscStatusReportOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $sRoleID, $nCompanyId, $aAccess4, $sFilterClient)
{
	global $bStatusTimeColor;										// Global Farbschaltung nach Zeit

	$nDefIdx  = 1;													// Default Index
	$nAnzTabs = 4;													// Anzahl Tab Spalten
	$sNowDate = date('d.m.Y');										// Datum Jetzt
	$sNowTime = date('H:i');										// Zeit Jetzt

	if ($bStatusTimeColor == true)							// Farbschaltung nach Zeit aktiv ?
	{
		$sButtonColorGrau  = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
		$sButtonColorRot   = "background-color:#FA463C;color:#000000;";	// Button Farbe Rot
		$sButtonColorGelb  = "background-color:#FFFF00;color:#000000;";	// Button Farbe Gelb
		$sButtonColorGruen = "background-color:#00FF00;color:#000000;";	// Button Farbe Gruen
	}
	else
	{
		$sButtonColorGrau  = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
		$sButtonColorRot   = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
		$sButtonColorGelb  = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
		$sButtonColorGruen = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
	}

	$aContractData = GetContractData($sRoleID, $nCompanyId, $aAccess4);		// Contract Daten aus DB lesen


//---
//- 1te Report Zeile
//---
	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "Report1");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");								// Tab Spalten festlegen
	HtmlTrOpen();																// TR Oeffnen
	HtmlMakeLabel("New", "ohne_rahmen text_titel", "valign:baseline;");			// Box Titel
	HtmlMakeLabel("Proposal", "ohne_rahmen text_titel", "valign:baseline;");	// Box Titel
	HtmlMakeLabel("Concluded by Ship Manager", "ohne_rahmen text_titel");		// Box Titel
	HtmlMakeLabel("Concluded", "ohne_rahmen text_titel");						// Box Titel
	HtmlTrClose();																// TR Schliessen


//---
//- Spalten - 1te Report Zeile
//---
	HtmlTrOpen();													// TR Oeffnen


//---
//- Proposed Contracts - NEW
//---
	echo "<TD class='mit_rahmen tabtop'> \n";
	echo "<TABLE id='Proposed' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";
	$sButtonColor = $sButtonColorGrau;
	$nEintrag = 0;

	foreach ($aContractData AS $nKey => $aContractEntry)
	{
		$sColorInfo = "";
		$aProposals = GetProposalByContractID($aContractEntry['ID']);

		if (($aContractEntry['ConcludedBySo'] == "") && 
			($aContractEntry['ConcludedByPmsc'] == "") &&
			($aContractEntry['Withdrawn'] == "") &&
			($aContractEntry['DeclinedBySo'] == "") &&
			($aContractEntry['DeclinedByPmsc'] == "") &&
			((is_countable($aProposals) ? count($aProposals) : 0) == 0))
		{
			$nList = PROPOSED_CONTRACTS;
			$sContractId = $aContractEntry['ContractID'];
			$sContrRefId = $aContractEntry['ID'];

			$aProposedTimeDiff = CalculateTimeDiff($aContractEntry['Proposed'], $aContractEntry['ProposedTime'], $sNowDate, $sNowTime);

			if ($aProposedTimeDiff['Std'] < 4) 						// Im Zeitraum
			{
				$sButtonColor = $sButtonColorGrau;					// Button Grau
				$sColorInfo	  = "0 - 4 hours";
			}
			elseif (($aProposedTimeDiff['Std'] >= 4) &&				// aelter als 4 Std
					($aProposedTimeDiff['Std'] < 8))				// aber juenger als 8 Std
			{
				$sButtonColor = $sButtonColorGelb;					// Button Gelb
				$sColorInfo	  = "4 - 8 hours";
			}
			elseif ($aProposedTimeDiff['Std'] >= 8)					// Aelter als 8 Std
			{
				$sButtonColor = $sButtonColorRot;					// Button Rot
				$sColorInfo	  = "more than 8 hours";
			}

			$sColorInfo .= " | ". $aContractEntry['VesselName'] ." | ". MyEscapeString(GetCompanyNameById($aContractEntry['CompanyID'])) ." / ". MyEscapeString(GetCompanyNameById($aContractEntry['PmscID']));

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			HtmlMakeInputField("Proposed:".$nKey, "button", "button_small", $sContractId, true, $sButtonColor, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sColorInfo)) ."');\" onmouseout='UnTip()'; onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";

//---
//- Proposed with Pricing
//---
	echo "<TD class='mit_rahmen tabtop'> \n";
	echo "<TABLE id='ProposedWithPricing' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";
	$sButtonColor = $sButtonColorGrau;
	$nEintrag = 0;

	foreach ($aContractData AS $nKey => $aContractEntry)
	{
		$sColorInfo = "";
		$aProposals = GetProposalByContractID($aContractEntry['ID']);

		if (($aContractEntry['ConcludedBySo'] == "") && 
			($aContractEntry['ConcludedByPmsc'] == "") &&
			($aContractEntry['Withdrawn'] == "") &&
			($aContractEntry['DeclinedBySo'] == "") &&
			($aContractEntry['DeclinedByPmsc'] == "") &&
			((is_countable($aProposals) ? count($aProposals) : 0) > 0))
		{
			$nList = PROPOSED_CONTRACTS;
			$sContractId = $aContractEntry['ContractID'];
			$sContrRefId = $aContractEntry['ID'];
			$aProposedTimeDiff = CalculateTimeDiff($aContractEntry['Proposed'], $aContractEntry['ProposedTime'], $sNowDate, $sNowTime);

			if ($aProposedTimeDiff['Std'] < 4) 						// Im Zeitraum
			{
				$sButtonColor = $sButtonColorGrau;					// Button Grau
				$sColorInfo	  = "0 - 4 hours";
			}
			elseif (($aProposedTimeDiff['Std'] >= 4) &&				// aelter als 4 Std
					($aProposedTimeDiff['Std'] < 8))				// aber juenger als 8 Std
			{
				$sButtonColor = $sButtonColorGelb;					// Button Gelb
				$sColorInfo	  = "4 - 8 hours";
			}
			elseif ($aProposedTimeDiff['Std'] >= 8)					// Aelter als 8 Std
			{
				$sButtonColor = $sButtonColorRot;					// Button Rot
				$sColorInfo	  = "more than 8 hours";
			}

			$sColorInfo .= " | ". $aContractEntry['VesselName'] ." | ". MyEscapeString(GetCompanyNameById($aContractEntry['CompanyID'])) ." / ". MyEscapeString(GetCompanyNameById($aContractEntry['PmscID']));

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			HtmlMakeInputField("Proposed:".$nKey, "button", "button_small", $sContractId, true, $sButtonColor, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sColorInfo)) ."');\" onmouseout='UnTip()'; onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Concluded by SO
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='ConcludedSo' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";
	$sButtonColor = $sButtonColorGrau;
	$nEintrag = 0;

	foreach ($aContractData AS $nKey => $aContractEntry)
	{
		$sColorInfo = "";

		if (($aContractEntry['ConcludedBySo'] != "") && 
			($aContractEntry['ConcludedByPmsc'] == "") &&
			($aContractEntry['Withdrawn'] == "") &&
			($aContractEntry['DeclinedBySo'] == "") &&
			($aContractEntry['DeclinedByPmsc'] == ""))
		{
			$nList = PROPOSED_CONTRACTS;
			$sContractId = $aContractEntry['ContractID'];
			$sContrRefId = $aContractEntry['ID'];

			$aConcludeSoTimeDiff = CalculateTimeDiff($aContractEntry['ConcludedBySo'], $aContractEntry['ConcludedBySoTime'], $sNowDate, $sNowTime);

			if ($aConcludeSoTimeDiff['Std'] < 4) 					// Im Zeitraum
			{
				$sButtonColor = $sButtonColorGrau;					// Button Grau
				$sColorInfo	  = "0 - 4 hours";
			}
			elseif (($aConcludeSoTimeDiff['Std'] >= 4) &&			// aelter als 4 Std
					($aConcludeSoTimeDiff['Std'] < 8))				// aber juenger als 8 Std
			{
				$sButtonColor = $sButtonColorGelb;					// Button Gelb
				$sColorInfo	  = "4 - 8 hours";
			}
			elseif ($aConcludeSoTimeDiff['Std'] >= 8)				// Aelter als 8 Std
			{
				$sButtonColor = $sButtonColorRot;					// Button Rot
				$sColorInfo	  = "more than 8 hours";
			}

			$sColorInfo .= " | ". $aContractEntry['VesselName'] ." | ". MyEscapeString(GetCompanyNameById($aContractEntry['CompanyID'])) ." / ". MyEscapeString(GetCompanyNameById($aContractEntry['PmscID']));

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			HtmlMakeInputField("ConcludedSo:".$nKey, "button", "button_small", $sContractId, true, $sButtonColor, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sColorInfo)) ."');\" onmouseout='UnTip()'; onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Concluded
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='Concluded' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";
	$nEintrag = 0;

	foreach ($aContractData AS $nKey => $aContractEntry)
	{
		$sColorInfo = "";

		if (($aContractEntry['ConcludedBySo'] != "") && 
			($aContractEntry['ConcludedByPmsc'] != "") &&
			($aContractEntry['Withdrawn'] == "") &&
			($aContractEntry['DeclinedBySo'] == "") &&
			($aContractEntry['DeclinedByPmsc'] == ""))
		{
			$nList = CONCLUDED_CONTRACTS;
			$sContractId = $aContractEntry['ContractID'];
			$sContrRefId = $aContractEntry['ID'];
			$sButtonColor = $sButtonColorGrau;
			$aEmbTimeDiff = CalculateTimeDiff($aContractEntry['EmbarkationDate'], $aContractEntry['EmbarkationTime'], $sNowDate, $sNowTime);
			$aDisEmbTimeDiff = CalculateTimeDiff($aContractEntry['DisembarkationDate'], $aContractEntry['DisembarkationTime'], $sNowDate, $sNowTime);

			if ($aEmbTimeDiff['Std'] < 0)							// Noch vor Embarkation
			{
				$sButtonColor = $sButtonColorGrau;					// Button Grau
				$sColorInfo	  = "before Embarkation";
			}
			elseif ($aDisEmbTimeDiff['Std'] < 0) 					// Im Zeitraum
			{
				$sButtonColor = $sButtonColorGruen;					// Button Gruen
				$sColorInfo	  = "Voyage";
			}
			elseif ($aDisEmbTimeDiff['Std'] < (10 * 24))			// unter 10 Tage
			{
				$sButtonColor = $sButtonColorGelb;					// Button Gelb
				$sColorInfo	  = "within 10 days after Disembarkation";
			}
			elseif ($aDisEmbTimeDiff['Std'] >= (10 * 24))			// Aelter als 10 Tage
			{
				$sButtonColor = $sButtonColorRot;					// Button Rot
				$sColorInfo	  = "more than 10 days after Disembarkation";
			}

			$sColorInfo .= " | ". $aContractEntry['VesselName'] ." | ". MyEscapeString(GetCompanyNameById($aContractEntry['CompanyID'])) ." / ". MyEscapeString(GetCompanyNameById($aContractEntry['PmscID']));

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			HtmlMakeInputField("Concluded:".$nKey, "button", "button_small", $sContractId, true, $sButtonColor, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sColorInfo)) ."');\" onmouseout='UnTip()'; onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";


	HtmlTrClose();													// TR Schliessen
	HtmlSubTableEnd();												// Subtable schliessen


//---
//- 2te Report Zeile
//---
	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "Report2");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");					// Tab Spalten festlegen
	HtmlTrOpen();																				// TR Oeffnen
	HtmlMakeLabel("Declined by Ship Manager",	"ohne_rahmen text_titel");						// Box Titel
	HtmlMakeLabel("Assessment", 				"ohne_rahmen text_titel", "valign:baseline;");	// Box Titel
	HtmlMakeLabel("Security Reports",			"ohne_rahmen text_titel");						// Box Titel
	HtmlMakeLabel("Weapons",					"ohne_rahmen text_titel");						// Box Titel
	HtmlTrClose();																				// TR Schliessen


//---
//- Spalten - 2te Report Zeile
//---
	HtmlTrOpen();													// TR Oeffnen


//---
//- Declined by ShipOwner
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='DeclinedBySO' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	$sButtonColor = $sButtonColorGrau;
	$nEintrag = 0;

	foreach ($aContractData AS $nKey => $aContractEntry)
	{
		if (($aContractEntry['ConcludedBySo'] == "") && 
			($aContractEntry['ConcludedByPmsc'] == "") &&
			($aContractEntry['Withdrawn'] == "") &&
			($aContractEntry['DeclinedBySo'] != "") &&
			($aContractEntry['DeclinedByPmsc'] == ""))
		{
			$nList = CONCLUDED_CONTRACTS;
			$sContractId = $aContractEntry['ContractID'];
			$sContrRefId = $aContractEntry['ID'];

			if ($aContractEntry['ApproveDeclineByPmsc'] == 0)		// Nicht approved
				$sButtonColor = $sButtonColorRot;					// Button Rot
			else
				$sButtonColor = $sButtonColorGrau;					// Button grau

			$aTimeDiff = CalculateTimeDiff($aContractEntry['DeclinedBySo'], $aContractEntry['DeclinedBySoTime'], $sNowDate, $sNowTime);

			if ($aTimeDiff['Std'] < (7 * 24))						// und Juenger als 1 Woche
			{
				if ($nEintrag % 2 == 0)
					HtmlTrOpen();									// TR Oeffnen

				HtmlMakeInputField("ConcludedSo:".$nKey, "button", "button_small", $sContractId, true, $sButtonColor, "", "onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

				if ($nEintrag % 2 != 0)
					HtmlTrClose();									// TR Schliessen

				$nEintrag++;
			}
		}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Assessment
//---
	$nEintrag = 0;
	echo "<TD class='mit_rahmen tabtop'> \n";
	echo "<TABLE id='Assessment' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	$aAssessment = GetAssessmentData($sRoleID, $nCompanyId);		// Assessment Daten aus DB holen

	if (is_countable($aAssessment > 0) ? count($aAssessment > 0) : 0)									// Poor oder VeryPoor Assessment vorhanden ?
	{
		foreach ($aAssessment AS $nAssessmentKey => $aAssessmentEntry)
		{
			$sButtontext = $aAssessmentEntry['ContractID'];

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			$aTimeDiff = CalculateTimeDiff($aAssessmentEntry['AssessmentDatum'], $aAssessmentEntry['AssessmentZeit'], $sNowDate, $sNowTime);

			if ($aTimeDiff['Std'] < (7 * 24))						// und Juenger als 1 Woche
				HtmlMakeInputField("Assessment:".$aAssessmentEntry['ContractID'], "button", "button_small", $sButtontext, true, $sButtonColorRot, "", "onclick=\"javascript:OpenContractPostReports('". $nMenuID ."', '". $aAssessmentEntry['ContractRefID'] ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		} // foreach
	}

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Biannual / Weekly Report
//---
	$nBAccess = -1;																// Zugang zu Report default AUS
	$nWAccess = -1;																// Zugang zu Report default AUS
	$nBiannualMenuId = GetMenuID("BiannualReports.php", $sRoleID);				// MenueID der Biannual Reports ermitteln
	$nBiannualBerId  = GetBerechtigungsID($aBerechtigung, $nBiannualMenuId);	// Berechtigung pruefen
	$nBAccess		 = $aBerechtigung[$nBiannualBerId]['Activ'];
	$sB_ButtonColor = $nBAccess == 0 ? $sButtonColorGrau : $sButtonColorRot;

	$nWeeklyMenuId = GetMenuID("WeeklyReports.php",   $sRoleID);				// MenueID der Weekly Reports ermitteln
	$nWeeklyBerId  = GetBerechtigungsID($aBerechtigung, $nWeeklyMenuId);		// Berechtigung pruefen
	$nWAccess	   = $aBerechtigung[$nWeeklyBerId]['Activ'];
	$sW_ButtonColor = $nWAccess == 0 ? $sButtonColorGrau : $sButtonColorRot;

	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='BW_Report' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	HtmlTrOpen();													// TR Oeffnen
	$aBiannualReports = GetBW_ReportData("B");
	$sB_ButtonText = "Security Report ".$aBiannualReports[$nDefIdx]['ReportDate'];
	$aWeeklyReports = GetBW_ReportData("W");
	$sW_ButtonText = "Weekly Report ".$aWeeklyReports[$nDefIdx]['ReportDate'];

	HtmlMakeInputField("BiannualReport", "button", "button_small", $sB_ButtonText, true, $sB_ButtonColor, "", "onclick=\"javascript:OpenBW_Report('". $aBiannualReports[$nDefIdx]['Path'] ."', '". $aBiannualReports[$nDefIdx]['Filename'] ."', '". $nBAccess ."');\"",   1, "class='ohne_rahmen'");
	HtmlMakeInputField("WeeklyReport",   "button", "button_small", $sW_ButtonText, true, $sW_ButtonColor, "", "onclick=\"javascript:OpenBW_Report('". $aWeeklyReports[$nDefIdx]['Path'] ."'  , '". $aWeeklyReports[$nDefIdx]['Filename'] ."'  , '". $nWAccess ."');\"",   1, "class='ohne_rahmen'");
	HtmlLeerTd(1, "ohne_rahmen");									// Leeres Feld anzeigen
	HtmlTrClose();													// TR Schliessen

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Weapon
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='Weapon' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	$nEintrag = 0;
	$aWeapons = GetPendingWeapons($nCompanyId);						// Waffen Daten aus DB holen

	if (is_countable($aWeapons > 0) ? count($aWeapons > 0) : 0)										// Pending Weapons vorhanden ?
	{
		foreach ($aWeapons AS $nWeaponsKey => $aWeaponsEntry)
		{
			$sButtontext = GetCompanyNameById($aWeaponsEntry['PmscID'])." - ". $aWeaponsEntry['SerialNo'];

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			HtmlMakeInputField("Weapon:".$aWeaponsEntry['ID'], "button", "button_small", $sButtontext, true, $sButtonColorRot, "", "onclick=\"javascript:OpenWeapon('". $nMenuID ."', '". $aWeaponsEntry['PmscID'] ."', '". $aWeaponsEntry['ID'] ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		} // foreach
	}
	else
	{
		HtmlTrOpen();												// TR Oeffnen
		HtmlLeerTd(1, "ohne_rahmen");								// Leeres Feld anzeigen
		HtmlTrClose();												// TR Schliessen
	}

	echo "</TABLE>\n";
	echo "</TD>\n";


	HtmlTrClose();													// TR Schliessen
	HtmlSubTableEnd();												// Subtable 3te Reportzeile schliessen
} // PmscStatusReportOut()


//---------------------------------------------------------------------------
//- Name		:	SoStatusReportOut										-
//- Descript	:	Ausgabe der Status Report HTML Seite - SO Version		-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Prog Name					-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(string) $sMode				- Modus						-
//-					(string) $sRoleID			- Role ID					-
//-					(int)	 $nCompanyId		- Company ID 				-
//-					(array)	 $aAccess4			- Access for				-
//-					(string) $sFilterVessel		- Filter Vessel				-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.04.2014 - B. Fischer									-
//- change		:	11.04.2014 - B. Fischer									-
//-						- Buttonfarben in Variablen gelegt					-
//-					29.04.2014 - B. Fischer									-
//-						- Mouseover Tip fuer Contractbuttons eingebunden	-
//-					30.04.2014 - B. Fischer									-
//-						- GetAssessmentData() mit RoleId + CompanyId		-
//-							aufrufen										-
//-					20.10.2014 - B. Fischer									-
//-						- GetProposalByContractID() eingebunden				-
//-						- Neue Spalte Proposed with Proposal eingefuegt.	-
//-					 3.02.2015 - B. Fischer									-
//-						- $sFilterVessel zugefuegt							-
//-					11.06.2015 - B. Fischer									-
//-						- Biannual / Weekly Report zugefuegt				-
//-					22.06.2015 - B. Fischer									-
//-						- Proposed zeigt gruppierte Button mit Schiffsname	-
//-							+ ETA Datum und springt in Contract ID Liste	-
//-						- Proposed with pricing zeigt gruppierte Buttons	-
//-							und springt in Contract ID Liste				-
//-					13.07.2017 - B. Fischer									-
//-						- $aAccess4 zugefuegt								-
//---------------------------------------------------------------------------

function SoStatusReportOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $sRoleID, $nCompanyId, $aAccess4, $sFilterVessel)
{
	global $bStatusTimeColor;										// Global Farbschaltung nach Zeit

	$nDefIdx  = 1;													// Default Index
	$nAnzTabs = 4;													// Anzahl Tab Spalten
	$sNowDate = date('d.m.Y');										// Datum Jetzt
	$sNowTime = date('H:i');										// Zeit Jetzt

	if ($bStatusTimeColor == true)							// Farbschaltung nach Zeit aktiv ?
	{
		$sButtonColorGrau  = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
		$sButtonColorRot   = "background-color:#FA463C;color:#000000;";	// Button Farbe Rot
		$sButtonColorGelb  = "background-color:#FFFF00;color:#000000;";	// Button Farbe Gelb
		$sButtonColorGruen = "background-color:#00FF00;color:#000000;";	// Button Farbe Gruen
	}
	else
	{
		$sButtonColorGrau  = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
		$sButtonColorRot   = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
		$sButtonColorGelb  = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
		$sButtonColorGruen = "background-color:#DCDCDC;color:#000000;";	// Button Farbe Grau
	}

	$aContractData = GetContractData($sRoleID, $nCompanyId, $aAccess4);		// Contract Daten aus DB lesen


//---
//- 1te Report Zeile
//---
	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "Report1");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");								// Tab Spalten festlegen
	HtmlTrOpen();																// TR Oeffnen
	HtmlMakeLabel("New", "ohne_rahmen text_titel", "valign:baseline;");			// Box Titel
	HtmlMakeLabel("Proposal", "ohne_rahmen text_titel", "valign:baseline;");	// Box Titel
	HtmlMakeLabel("Concluded by Ship Manager", "ohne_rahmen text_titel");		// Box Titel
	HtmlMakeLabel("Concluded", "ohne_rahmen text_titel");						// Box Titel
	HtmlTrClose();																// TR Schliessen


//---
//- Spalten - 1te Report Zeile
//---
	HtmlTrOpen();													// TR Oeffnen


//---
//- Proposed (New) Contracts
//---
	echo "<TD class='mit_rahmen tabtop'> \n";
	echo "<TABLE id='Proposed' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";
	$sButtonColor = $sButtonColorGrau;
	$nEintrag = 0;

	$aSameContracts = GetListSameContractNo($sRoleID, $nCompanyId, $aAccess4, $sFilterVessel);	// Gruppierte Liste aus DB

	foreach ($aSameContracts AS $nKey => $aContractEntry)			// Gruppierung durchlaufen
	{
		$sColorInfo = "";
		$bDontShowHere = false;
		$aContractIds = GetContractIdsWithSameSCNo($aContractEntry['SCNo']);	// Contracte mit gleicher SCNo einlesen

		if ((is_countable($aContractIds) ? count($aContractIds) : 0) > 0)								// Nur durchlaufen, wenn Daten vorhanden
		{
			foreach ($aContractIds AS $aContractIdsEntry)
			{
				$aProposals = GetProposalByContractID($aContractIdsEntry['ID']);

				if ((is_countable($aProposals) ? count($aProposals) : 0) == 0)
				{
					$nList = PROPOSED_CONTRACTS;
					$sContractId = $aContractEntry['ContractID'];
					$sContrRefId = $aContractEntry['ID'];

					$aProposedTimeDiff = CalculateTimeDiff($aContractEntry['Proposed'], $aContractEntry['ProposedTime'], $sNowDate, $sNowTime);

					if ($aProposedTimeDiff['Std'] < 4) 				// Im Zeitraum
					{
						$sButtonColor = $sButtonColorGrau;			// Button Grau
						$sColorInfo	  = "0 - 4 hours";
					}
					elseif (($aProposedTimeDiff['Std'] >= 4) &&		// aelter als 4 Std
							($aProposedTimeDiff['Std'] < 8))		// aber juenger als 8 Std
					{
						$sButtonColor = $sButtonColorGelb;			// Button Gelb
						$sColorInfo	  = "4 - 8 hours";
					}
					elseif ($aProposedTimeDiff['Std'] >= 8)			// Aelter als 8 Std
					{
						$sButtonColor = $sButtonColorRot;			// Button Rot
						$sColorInfo	  = "more than 8 hours";
					}

					$sColorInfo .= " | ". $aContractEntry['VesselName'] ." | ". MyEscapeString(GetCompanyNameById($aContractEntry['CompanyID'])) ." / ". MyEscapeString(GetCompanyNameById($aContractEntry['PmscID']));
				}
				else
					$bDontShowHere = true;
			} // foreach
		}
		else														// Leere Contracte
			$bDontShowHere = true;									//	nicht anzeigen

		if ($bDontShowHere == false)								// Min einer hat Proposal - Im Proposal Feld anzeigen
		{
			if ($nEintrag % 2 == 0)									// Max 2 Buttons pro Zeile
				HtmlTrOpen();										// TR Oeffnen

			$sButtonText = $aContractEntry['VesselName']. " ".$aContractEntry['BoardingEta'];
			HtmlMakeInputField("Proposed:".$nKey, "button", "button_small", $sButtonText, true, $sButtonColor, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sColorInfo)) ."');\" onmouseout='UnTip()'; onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."', '". $aContractEntry['SCNo'] ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)									// Max 2 Buttons pro Zeile
				HtmlTrClose();										// TR Schliessen

			$nEintrag++;
		}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Proposed with Pricing
//---
echo "<TD class='mit_rahmen tabtop'> \n";
echo "<TABLE id='ProposedWithPricing' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";
$sButtonColor = $sButtonColorGrau;
$nEintrag = 0;
$nList = PROPOSED_CONTRACTS;

$aSameContracts = GetListSameContractNo($sRoleID, $nCompanyId, $aAccess4, $sFilterVessel);	// Gruppierte Liste aus DB

foreach ($aSameContracts AS $nKey => $aContractEntry)			// Gruppierung durchlaufen
{
	$sColorInfo 	= "";
	$bDontShowHere	= true;
	$nCountProposal = 0;
	$aContractIds	= GetContractIdsWithSameSCNo($aContractEntry['SCNo']);	// Contracte mit gleicher SCNo einlesen

 	if (($aContractEntry['ConcludedByPmsc'] == "") &&				// Noch nicht Concluded by PMSC
 		($aContractEntry['ConcludedBySo'] == ""))					//		oder ShipManager
 	{
		if ((is_countable($aContractIds) ? count($aContractIds) : 0) > 0)								// Nur durchlaufen, wenn Daten vorhanden
		{
	 		foreach ($aContractIds AS $aContractIdsEntry)
			{
				$aProposals = GetProposalByContractID($aContractIdsEntry['ID']);

				if ((is_countable($aProposals) ? count($aProposals) : 0) > 0)							// Proposal vorhanden
				{
					$nCountProposal++;								// Proposal Zaehler erhoehen
					$bDontShowHere = false;							// Anzeigen
				}
			} // foreach
		}
		else														// Leere Contracte
			$bDontShowHere = true;									//	nicht anzeigen

		if ($bDontShowHere == false)								// Min einer hat Proposal - Im Proposal Feld anzeigen
		{
			if ($nEintrag % 2 == 0)									// Max 2 Buttons pro Zeile
				HtmlTrOpen();										// TR Oeffnen

			$sPrButtonColorGelb  = "background-color:#FFFF00;color:#000000;";	// Button Farbe Gelb
			$sPrButtonColorGruen = "background-color:#00FF00;color:#000000;";	// Button Farbe Gruen

			if ((is_countable($aContractIds) ? count($aContractIds) : 0) == $nCountProposal)			// Es liegen fuer alle Proposals vor
			{
				$sButtonColor = $sPrButtonColorGruen;				// Button Gruen
				$sColorInfo	  = "All proposals submitted";			// Button Info
			}
			else													// Kontrakte ohne Proposal vorhanden
			{
				$sButtonColor = $sPrButtonColorGelb;				// Button Gelb
				$sColorInfo	  = " Proposals missing";				// Button Info
			}

			$sButtonText = $aContractEntry['VesselName']. " ".$aContractEntry['BoardingEta'];
			HtmlMakeInputField("Proposed:".$nKey, "button", "button_small", $sButtonText, true, $sButtonColor, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sColorInfo)) ."');\" onmouseout='UnTip()'; onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."', '". $aContractEntry['SCNo'] ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)									// Max 2 Buttons pro Zeile
				HtmlTrClose();										// TR Schliessen

			$nEintrag++;											// Buttonzaehler erhoehen
		}
 	}
} // foreach

echo "</TABLE>\n";
echo "</TD>\n";


//---
//- Concluded by SO
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='ConcludedSo' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";
	$sButtonColor = $sButtonColorGrau;
	$nEintrag = 0;

	foreach ($aContractData AS $nKey => $aContractEntry)
	{
		$sColorInfo = "";

		if (($aContractEntry['ConcludedBySo'] != "") && 
			($aContractEntry['ConcludedByPmsc'] == "") &&
			($aContractEntry['Withdrawn'] == "") &&
			($aContractEntry['DeclinedBySo'] == "") &&
			($aContractEntry['DeclinedByPmsc'] == ""))
		{
			$nList = PROPOSED_CONTRACTS; //CONCLUDED_CONTRACTS;
			$sContractId = $aContractEntry['ContractID'];
			$sContrRefId = $aContractEntry['ID'];

			$aConcludeSoTimeDiff = CalculateTimeDiff($aContractEntry['ConcludedBySo'], $aContractEntry['ConcludedBySoTime'], $sNowDate, $sNowTime);

			if ($aConcludeSoTimeDiff['Std'] < 4) 					// Im Zeitraum
			{
				$sButtonColor = $sButtonColorGrau;					// Button Grau
				$sColorInfo	  = "0 - 4 hours";
			}
			elseif (($aConcludeSoTimeDiff['Std'] >= 4) &&			// aelter als 4 Std
					($aConcludeSoTimeDiff['Std'] < 8))				// aber juenger als 8 Std
			{
				$sButtonColor = $sButtonColorGelb;					// Button Gelb
				$sColorInfo	  = "4 - 8 hours";
			}
			elseif ($aConcludeSoTimeDiff['Std'] >= 8)				// Aelter als 8 Std
			{
				$sButtonColor = $sButtonColorRot;					// Button Rot
				$sColorInfo	  = "more than 8 hours";
			}

			$sColorInfo .= " | ". $aContractEntry['VesselName'] ." | ". MyEscapeString(GetCompanyNameById($aContractEntry['CompanyID'])) ." / ". MyEscapeString(GetCompanyNameById($aContractEntry['PmscID']));

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			HtmlMakeInputField("ConcludedSo:".$nKey, "button", "button_small", $sContractId, true, $sButtonColor, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sColorInfo)) ."');\" onmouseout='UnTip()'; onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Concluded
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='Concluded' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";
	$nEintrag = 0;

	foreach ($aContractData AS $nKey => $aContractEntry)
	{
		$sColorInfo = "";

		if (($aContractEntry['ConcludedBySo'] != "") && 
			($aContractEntry['ConcludedByPmsc'] != "") &&
			($aContractEntry['Withdrawn'] == "") &&
			($aContractEntry['DeclinedBySo'] == "") &&
			($aContractEntry['DeclinedByPmsc'] == ""))
		{
			$nList = CONCLUDED_CONTRACTS;
			$sContractId = $aContractEntry['ContractID'];
			$sContrRefId = $aContractEntry['ID'];
			$sButtonColor = $sButtonColorGrau;
			$aEmbTimeDiff = CalculateTimeDiff($aContractEntry['EmbarkationDate'], $aContractEntry['EmbarkationTime'], $sNowDate, $sNowTime);
			$aDisEmbTimeDiff = CalculateTimeDiff($aContractEntry['DisembarkationDate'], $aContractEntry['DisembarkationTime'], $sNowDate, $sNowTime);

			if ($aEmbTimeDiff['Std'] < 0)							// Noch vor Embarkation
			{
				$sButtonColor = $sButtonColorGrau;					// Button Grau
				$sColorInfo	  = "before Embarkation";
			}
			elseif ($aDisEmbTimeDiff['Std'] < 0) 					// Im Zeitraum
			{
				$sButtonColor = $sButtonColorGruen;					// Button Gruen
				$sColorInfo	  = "Voyage";
			}
			elseif ($aDisEmbTimeDiff['Std'] < (10 * 24))			// unter 10 Tage
			{
				$sButtonColor = $sButtonColorGelb;					// Button Gelb
				$sColorInfo	  = "within 10 days after Disembarkation";
			}
			elseif ($aDisEmbTimeDiff['Std'] >= (10 * 24))			// Aelter als 10 Tage
			{
				$sButtonColor = $sButtonColorRot;					// Button Rot
				$sColorInfo	  = "more than 10 days after Disembarkation";
			}

			$sColorInfo .= " | ". $aContractEntry['VesselName'] ." | ". MyEscapeString(GetCompanyNameById($aContractEntry['CompanyID'])) ." / ". MyEscapeString(GetCompanyNameById($aContractEntry['PmscID']));

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			HtmlMakeInputField("Concluded:".$nKey, "button", "button_small", $sContractId, true, $sButtonColor, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sColorInfo)) ."');\" onmouseout='UnTip()'; onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";


	HtmlTrClose();													// TR Schliessen
	HtmlSubTableEnd();												// Subtable schliessen


//---
//- 2te Report Zeile
//---
	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "Report2");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");					// Tab Spalten festlegen
	HtmlTrOpen();																				// TR Oeffnen
	HtmlMakeLabel("Declined by PMSC", 			"ohne_rahmen text_titel");						// Box Titel
	HtmlMakeLabel("Assessment", 				"ohne_rahmen text_titel", "valign:baseline;");	// Box Titel
	HtmlMakeLabel("Security Reports",			"ohne_rahmen text_titel");						// Box Titel
	HtmlMakeLabel("empty", 						"ohne_rahmen text_titel");						// Box Titel
	HtmlTrClose();																				// TR Schliessen


//---
//- Spalten - 2te Report Zeile
//---
	HtmlTrOpen();													// TR Oeffnen


//---
//- Declined by PMSC
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='DeclinedByPMSC' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	$sButtonColor = $sButtonColorGrau;
	$nEintrag = 0;

	foreach ($aContractData AS $nKey => $aContractEntry)
	{
		if (($aContractEntry['ConcludedBySo'] == "") && 
			($aContractEntry['ConcludedByPmsc'] == "") &&
			($aContractEntry['Withdrawn'] == "") &&
			($aContractEntry['DeclinedBySo'] == "") &&
			($aContractEntry['DeclinedByPmsc'] != ""))
		{
			$nList = CONCLUDED_CONTRACTS;
			$sContractId = $aContractEntry['ContractID'];
			$sContrRefId = $aContractEntry['ID'];

			if ($aContractEntry['ApproveDeclineByPmsc'] == 0)		// Nicht approved
				$sButtonColor = $sButtonColorRot;					// Button Rot
			else
				$sButtonColor = $sButtonColorGrau;					// Button grau

			$aTimeDiff = CalculateTimeDiff($aContractEntry['DeclinedByPmsc'], $aContractEntry['DeclinedByPmscTime'], $sNowDate, $sNowTime);

			if ($aTimeDiff['Std'] < (7 * 24))						// und Juenger als 1 Woche
			{
				if ($nEintrag % 2 == 0)
					HtmlTrOpen();									// TR Oeffnen

				HtmlMakeInputField("ConcludedSo:".$nKey, "button", "button_small", $sContractId, true, $sButtonColor, "", "onclick=\"javascript:OpenContract('". $nMenuID ."', '". $sContractId ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

				if ($nEintrag % 2 != 0)
					HtmlTrClose();									// TR Schliessen

				$nEintrag++;
			}
		}
	} // foreach

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Assessment
//---
	$nEintrag = 0;
	echo "<TD class='mit_rahmen tabtop'> \n";
	echo "<TABLE id='Assessment' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	$aAssessment = GetAssessmentData($sRoleID, $nCompanyId);		// Assessment Daten aus DB holen

	if (is_countable($aAssessment > 0) ? count($aAssessment > 0) : 0)									// Poor oder VeryPoor Assessment vorhanden ?
	{
		foreach ($aAssessment AS $nAssessmentKey => $aAssessmentEntry)
		{
			$sButtontext = $aAssessmentEntry['ContractID'];

			if ($nEintrag % 2 == 0)
				HtmlTrOpen();										// TR Oeffnen

			$aTimeDiff = CalculateTimeDiff($aAssessmentEntry['AssessmentDatum'], $aAssessmentEntry['AssessmentZeit'], $sNowDate, $sNowTime);

			if ($aTimeDiff['Std'] < (7 * 24))						// und Juenger als 1 Woche
				HtmlMakeInputField("Assessment:".$aAssessmentEntry['ContractID'], "button", "button_small", $sButtontext, true, $sButtonColorRot, "", "onclick=\"javascript:OpenContractPostReports('". $nMenuID ."', '". $aAssessmentEntry['ContractRefID'] ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");

			if ($nEintrag % 2 != 0)
				HtmlTrClose();										// TR Schliessen
			$nEintrag++;
		} // foreach
	}

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- Biannual / Weekly Report
//---
	$nBAccess = -1;																// Zugang zu Report default AUS
	$nWAccess = -1;																// Zugang zu Report default AUS
	$nBiannualMenuId = GetMenuID("BiannualReports.php", $sRoleID);				// MenueID der Biannual Reports ermitteln
	$nBiannualBerId  = GetBerechtigungsID($aBerechtigung, $nBiannualMenuId);	// Berechtigung pruefen
	$nBAccess		 = $aBerechtigung[$nBiannualBerId]['Activ'];
	$sB_ButtonColor = $nBAccess == 0 ? $sButtonColorGrau : $sButtonColorRot;

	$nWeeklyMenuId = GetMenuID("WeeklyReports.php",   $sRoleID);				// MenueID der Weekly Reports ermitteln
	$nWeeklyBerId  = GetBerechtigungsID($aBerechtigung, $nWeeklyMenuId);		// Berechtigung pruefen
	$nWAccess	   = $aBerechtigung[$nWeeklyBerId]['Activ'];
	$sW_ButtonColor = $nWAccess == 0 ? $sButtonColorGrau : $sButtonColorRot;

	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='BW_Report' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	HtmlTrOpen();													// TR Oeffnen
	$aBiannualReports = GetBW_ReportData("B");
	$sB_ButtonText = "Security Report ".$aBiannualReports[$nDefIdx]['ReportDate'];
	$aWeeklyReports = GetBW_ReportData("W");
	$sW_ButtonText = "Weekly Report ".$aWeeklyReports[$nDefIdx]['ReportDate'];

	HtmlMakeInputField("BiannualReport", "button", "button_small", $sB_ButtonText, true, $sB_ButtonColor, "", "onclick=\"javascript:OpenBW_Report('". $aBiannualReports[$nDefIdx]['Path'] ."', '". $aBiannualReports[$nDefIdx]['Filename'] ."', '". $nBAccess ."');\"",   1, "class='ohne_rahmen'");
	HtmlMakeInputField("WeeklyReport",   "button", "button_small", $sW_ButtonText, true, $sW_ButtonColor, "", "onclick=\"javascript:OpenBW_Report('". $aWeeklyReports[$nDefIdx]['Path'] ."'  , '". $aWeeklyReports[$nDefIdx]['Filename'] ."'  , '". $nWAccess ."');\"",   1, "class='ohne_rahmen'");
	HtmlLeerTd(1, "ohne_rahmen");									// Leeres Feld anzeigen
	HtmlTrClose();													// TR Schliessen

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- empty
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='empty3.3' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	HtmlTrOpen();													// TR Oeffnen
	HtmlLeerTd(1, "ohne_rahmen");									// Leeres Feld anzeigen
	HtmlTrClose();													// TR Schliessen

	echo "</TABLE>\n";
	echo "</TD>\n";


//---
//- empty
//---
	echo "<TD class='mit_rahmen tabtop'>\n";
	echo "<TABLE id='empty3.4' cellSpacing='1' cellPadding='1' class='reporttabelle'>\n";

	HtmlTrOpen();													// TR Oeffnen
	HtmlLeerTd(1, "ohne_rahmen");									// Leeres Feld anzeigen
	HtmlTrClose();													// TR Schliessen

	echo "</TABLE>\n";
	echo "</TD>\n";


	HtmlTrClose();													// TR Schliessen
	HtmlSubTableEnd();												// Subtable 3te Reportzeile schliessen
} // SoStatusReportOut()


//---------------------------------------------------------------------------
//- Name		:	GetAssessmentData										-
//- Descript	:	Assessment Daten aus DB lesen							-
//- Args		:	(string) $sRoleID		- Role ID						-
//-					(int)	 $nCompanyId	- Company ID					-
//- Ret-Values	:	(array)  $aAssessment	- Array mit Assessment Daten	-
//- created		:	 3.04.2014 - B. Fischer									-
//- change		:	22.04.2014 - B. Fischer									-
//-						- Cooperation, Implementation, Accomodation +		-
//-							Communication zugefuegt							-
//-					30.04.2014 - B. Fischer									-
//-						- $sRoleId, $nCompanyId zugefuegt					-
//-					 6.05.2014 - B. Fischer									-
//-						- DB Assessmentbezeichnungen geaendert				-
//---------------------------------------------------------------------------

function GetAssessmentData($sRoleId, $nCompanyId)
{
	$sAddWhere = null;
 switch ($sRoleId)
	{
		case CLIENT_MRQ:
			$sAddWhere = "";
			break;

		case CLIENT_REEDER:
			$sAddWhere = " AND c.CompanyID = ". $nCompanyId ." ";
			break;

		case CLIENT_PMSC:
			$sAddWhere = " AND c.fk_pmsc = ". $nCompanyId ." ";
			break;
	} // switch

	$sSql = "	SELECT		cpr.*
							, c.ContractID
							, DATE_FORMAT(cpr.AssessmentDate, '%d.%m.%Y')	AS	AssessmentDatum
							, DATE_FORMAT(cpr.AssessmentDate, '%H:%i:%s')	AS	AssessmentZeit

				FROM		ContractPostReports		AS	cpr 
				LEFT JOIN	Contracts				AS	c	ON	c.ID = cpr.ContractRefID
				WHERE		cpr.PrActive = 1
							". $sAddWhere ."
							AND (VesselPrepAcceptable = 1 
								OR VesselPrepPoor = 1
								OR CitadelPlanAcceptable = 1
								OR CitadelPlanPoor = 1
								OR WatchRoutineAcceptable = 1
								OR WatchRoutinePoor = 1
								OR TrainingAcceptable = 1
								OR TrainingPoor = 1
								OR SecServiceAcceptable != ''
								OR SecServicePoor = 1 
								OR CooperationAcceptable = 1
								OR CooperationPoor = 1
								OR ImplementationAcceptable = 1
								OR ImplementationPoor = 1
								OR AccomodationAcceptable = 1
								OR AccomodationPoor = 1
								OR CommunicationAcceptable = 1
								OR CommunicationPoor = 1
								OR PmscAssessmentRemarks != ''
								)
			;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aAssessment	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aAssessment;
} // GetAssessmentData()


//---------------------------------------------------------------------------
//- Name		:	GetBW_ReportData										-
//- Descript	:	Biannual / Weekly Report Daten aus DB lesen				-
//- Args		:	(string) $sType			- B = Biannual / W = Weekly		-
//- Ret-Values	:	keine (void)											-
//- created		:	11.06.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetBW_ReportData($sType = "B")
{
	$aReports  = [];
	$sTable    = $sType == "B" ? "BiannualReports" : "WeeklyReports";
	$sDate	   = date('Ym01', mktime(0, 0, 0, (date("m") - 2), 1, date("Y")));

	$sSql = "	SELECT 		r.*
							, DATE_FORMAT(r.ReportDate, '%d.%m.%Y')		AS	ReportDate
							, DATE_FORMAT(r.UploadedDate, '%d.%m.%Y')	AS	UploadedDate
				FROM 		". $sTable ."								AS	r
				WHERE 		DATE_FORMAT(r.ReportDate, '%Y%m%d')	>= ". $sDate ."
							AND r.Aktiv = 1
				ORDER BY	r.ReportDate DESC
				LIMIT		1
			;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();											// Neues DB Object
	$aReports	= $db->GetDBAssoc($sSql);							// Query
	unset($db);														// Object zerstoeren

	return $aReports;
} // GetBW_ReportData()


//---------------------------------------------------------------------------
//- Name		:	GetClientIdsByRole										-
//- Descript	:	Client IDs Anhand der Role ID ermitteln					-
//- Args		:	(string) $sRoleID		- Role ID						-
//- Ret-Values	:	(array)  $aDbClients	- Array mit Client Ids			-
//- created		:	28.04.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetClientIdsByRole($sRoleId)
{
	$sSql = "	SELECT	ID FROM	lov_clients WHERE role = '". $sRoleId ."';";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aDbClients	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbClients;
} // GetClientIdsByRole()


//---------------------------------------------------------------------------
//- Name		:	GetContractIdsWithSameSCNo								-
//- Descript	:	Contract IDs mit Same Contract No aus DB lesen			-
//- Args		:	(int)	 $nContractRefId	- Contract ID				-
//-					(int)	 $nCtrWithoutPmsc	- Contr ohne PMSC			-
//- Ret-Values	:	(array)  $aContractIds		- Array mit Contract Ids	-
//- created		:	19.06.2015 - B. Fischer									-
//- change		:	 8.09.2015 - B. Fischer									-
//-						- Declined + Withdrawn nicht mit beruecksichtigen	-
//-					29.01.2018 - B. Fischer									-
//-						- $nCtrWithoutPmsc zugefuegt						-
//---------------------------------------------------------------------------

function GetContractIdsWithSameSCNo($nContractRefId, $nCtrWithoutPmsc = 0)
{
	$sAddWhere = null;
 $sAddWhere .= $nCtrWithoutPmsc == 0 ? " AND CtrWithoutPmsc = 0 " : " AND CtrWithoutPmsc = 1 ";

	$sSql = "	SELECT		ID
				FROM		Contracts
				WHERE		SCNo = ". $nContractRefId ."
							AND DeclinedByPmsc IS NULL
							AND DeclinedBySo IS NULL
							AND Withdrawn IS NULL
							". $sAddWhere ."
			;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aContractIds	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aContractIds;
} // GetContractIdsWithSameSCNo()


//---------------------------------------------------------------------------
//- Name		:	GetContractData											-
//- Descript	:	Contract Daten aus DB lesen								-
//- Args		:	(string) $sRoleID		- Role ID						-
//-					(int)	 $nCompanyId	- Company ID					-
//-					(array)	 $aAccess4		- Access for					-
//-					(string) $sFilterClient	- Filter client					-
//- Ret-Values	:	(array)  $aContractData	- Array mit Contract Daten		-
//- created		:	18.12.2013 - B. Fischer									-
//- change		:	15.01.2014 - B. Fischer									-
//-						- EmbarkationDate, EmbarkationTime,					-
//-							DisembarkationDate, DisembarkationTime zugef.	-
//-					 4.04.2014 - B. Fischer									-
//-						- $sRoleID, $nCompanyId zugefuegt					-
//-					12.05.2014 - B. Fischer									-
//-						- DISTINCT zugefuegt (Jeden DB Satz nur einmal)		-
//-					12.09.2014 - B. Fischer									-
//-						- Completed Contracts ausschliessen					-
//-					 2.02.2015 - B. Fischer									-
//-						- $sFilterClient zugefuegt							-
//-						- Daten eines nur eines Client aus DB lesen			-
//-					 3.02.2015 - B. Fischer									-
//-						- $sFilterVessel zugefuegt							-
//-					13.07.2017 - B. Fischer									-
//-						- $aAccess4 zugefuegt								-
//-					29.01.2018 - B. Fischer									-
//-						- CtrWithoutPmsc rausfiltern						-
//-					24.01.2019 - B. Fischer									-
//-						- AND Withdrawn IS NULL zugefuegt					-
//-							(Suchzeit betraegt statt 105 nun 8 Sek.)		-
//---------------------------------------------------------------------------

function GetContractData($sRoleID, $nCompanyId, $aAccess4, $sFilterClient = "", $sFilterVessel = "")
{
	$nPostKey = null;
 $sVessels = null;
 $sWhereAdd = "";

	switch ($sRoleID)
	{
		case CLIENT_MRQ:
			if ($sFilterClient != "")
			{
				$aTmp 	= preg_split('/[\:]+/', (string) $nPostKey, -1, PREG_SPLIT_DELIM_CAPTURE);
				$nId 	= $aTmp[0];
				$sRole	= $aTmp[1];

				switch ($sRole)
				{
					case "A":
					case "B":
						$sWhereAdd = " AND c.CompanyID = ". $nId ." ";
						break;

					case "C":
						$sWhereAdd = " AND c.fk_pmsc = ". $nId ." ";
						break;
				}
			}

			break;

		case CLIENT_REEDER:
			if ((is_countable($aAccess4) ? count($aAccess4) : 0) > 0)
			{
				$sCompanies = $nCompanyId.",";

				foreach ($aAccess4 AS $aAccess4Entry)
				{
					$sCompanies .= $aAccess4Entry['fk_client'].", ";
					$sVessels	.= $aAccess4Entry['fk_vessel'].", ";
				} // foreach

				$sCompanies = substr_replace($sCompanies, "", -2);	// letztes Komma entfernen
				$sVessels = substr_replace($sVessels, "", -2);		// letztes Komma entfernen
				$sWhereAdd = "AND (c.CompanyID = ". $nCompanyId ." OR (c.CompanyID IN (". $sCompanies .") AND cv.fk_vessel IN (". $sVessels ."))) ";
			}
			else
				$sWhereAdd = "AND c.CompanyID = ". $nCompanyId ." ";

			break;

		case CLIENT_PMSC:
			$sWhereAdd = " AND c.fk_pmsc = ". $nCompanyId ." ";

			if ($sFilterClient > 0)
				$sWhereAdd .= " AND c.CompanyID = ". $sFilterClient ." ";
			break;
	} // switch

	if ($sFilterVessel)
	{
		$sWhereAdd .= "AND c.IMO = ". $sFilterVessel ." ";
	}

	$sSql = "	SELECT		DISTINCT
							c.ID
							, c.ContractID
							, c.IMO
							, c.VesselName
							, c.PortOrigin
							, c.PortDestination
							, c.RegionID
							, c.CompanyID
							, c.fk_pmsc														AS	PmscID
							, c.Additionals
							, c.ActFreeboard
							, c.ActSpeed
							, c.ActInformation
							, c.OwnerBrokerTermsID
							, c.UseCondition
							, c.MrqTermsID1
							, c.MrqTermsID2
							, c.MrqTermsID3
							, c.BySo
							, c.ConcludeWithPricingID
							, c.ByPmsc
							, c.ApproveDeclineByPmsc
							, c.CtrWithoutPmsc

							, DATE_FORMAT(c.VoyageStart, '%d.%m.%Y')						AS	VoyageStart
							, DATE_FORMAT(c.VoyageEnd, '%d.%m.%Y')							AS	VoyageEnd
							, DATE_FORMAT(c.Proposed, '%d.%m.%Y')							AS	Proposed
							, DATE_FORMAT(c.Proposed, '%H:%i:%s')							AS	ProposedTime
							, DATE_FORMAT(c.Withdrawn, '%d.%m.%Y')							AS	Withdrawn
							, DATE_FORMAT(c.Withdrawn, '%H:%i:%s')							AS	WithdrawnTime
							, DATE_FORMAT(c.ConcludedByPmsc, '%d.%m.%Y')					AS	ConcludedByPmsc
							, DATE_FORMAT(c.ConcludedByPmsc, '%H:%i:%s')					AS	ConcludedByPmscTime
							, DATE_FORMAT(c.ConcludedBySo, '%d.%m.%Y')						AS	ConcludedBySo
							, DATE_FORMAT(c.ConcludedBySo, '%H:%i:%s')						AS	ConcludedBySoTime
							, DATE_FORMAT(c.DeclinedByPmsc, '%d.%m.%Y')						AS	DeclinedByPmsc
							, DATE_FORMAT(c.DeclinedByPmsc, '%H:%i:%s')						AS	DeclinedByPmscTime
							, DATE_FORMAT(c.DeclinedBySo, '%d.%m.%Y')						AS	DeclinedBySo
							, DATE_FORMAT(c.DeclinedBySo, '%H:%i:%s')						AS	DeclinedBySoTime
							, DATE_FORMAT(c.DateCreate, '%d.%m.%Y')							AS	DateCreate
							, DATE_FORMAT(c.DateTime72, '%d.%m.%Y')							AS	Date72
							, DATE_FORMAT(c.DateTime72, '%H:%i:%s')							AS	Time72
							, DATE_FORMAT(c.DateTime48, '%d.%m.%Y')							AS	Date48
							, DATE_FORMAT(c.DateTime48, '%H:%i:%s')							AS	Time48
							, DATE_FORMAT(c.DateTime24, '%d.%m.%Y')							AS	Date24
							, DATE_FORMAT(c.DateTime24, '%H:%i:%s')							AS	Time24
							, DATE_FORMAT(cbd.BoardingEta, '%d.%m.%Y')						AS	EmbarkationDate
							, DATE_FORMAT(cbd.BoardingEta, '%H:%i:%s')						AS	EmbarkationTime
							, DATE_FORMAT(cbd.DropOffEta, '%d.%m.%Y')						AS	DisembarkationDate
							, DATE_FORMAT(cbd.DropOffEta, '%H:%i:%s')						AS	DisembarkationTime

							, CASE	WHEN DATE_ADD(c.Save24, INTERVAL 1 HOUR) < CURRENT_TIMESTAMP
									THEN 1 
									ELSE 0
							  END															AS  DateTime24Close 
							, lcl.Name														AS	CompanyName
							, lu.UserName													AS	UserName
							, lu.eMail														AS	UserMail
							, lu.Phone														AS	UserPhone
							, lv.year_of_building											AS	YearOfBuild
							, lv.length														AS	VesselLength
							, lv.width														AS	VesselWidth
							, lv.speed														AS	VesselSpeed
							, lv.fk_flag													AS	VesselFlag
							, lc.flag														AS	Flagge
							, lc.country													AS	FlagCountry
							, lst.ShipType													AS	VesselType
							, la.Name														AS	RegionName
				FROM		Contracts														AS	c
				LEFT JOIN	lov_vessels														AS	lv	ON	lv.IMO				= c.IMO
				LEFT JOIN	lov_ship_types													AS	lst	ON	lst.ID				= lv.fk_type
				LEFT JOIN	lov_areas														AS	la	ON	la.ID				= c.RegionID
				LEFT JOIN	client_vessels													AS	cv	ON	cv.fk_vessel		= lv.ID
				LEFT JOIN	lov_countries													AS	lc	ON	lc.ID				= lv.fk_flag
				LEFT JOIN	lov_clients														AS	lcl	ON	lcl.ID 				= c.CompanyID
				LEFT JOIN	lov_user														AS	lu	ON	lu.User_ID			= c.UserID
				LEFT JOIN	ContractBoardingDropoff											AS	cbd	ON	cbd.ContractRefID 	= c.ID
				WHERE		Canceled IS NULL
							AND Completed IS NULL
							AND Withdrawn IS NULL
							AND CtrWithoutPmsc = 0
							". $sWhereAdd ."
				ORDER BY	c.ID
			;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aContractData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aContractData;
} // GetContractData()


//---------------------------------------------------------------------------
//- Name		:	GetListSameContractNo									-
//- Descript	:	Daten fuer Contract Listen mit Same Contract No	aus		-
//-						DB lesen											-
//- Args		:	(string) $sRoleID			- Role ID					-
//-					(string) $sFilterClient		- Company Filter			-
//-					(array)	 $aAccess4			- Access for				-
//-					(string) $sFilterVessel		- Vessel Filter				-
//- Ret-Values	:	(array)  $aSameContracts	- Contract Daten			-
//- created		:	19.06.2015 - B. Fischer									-
//- change		:	13.07.2017 - B. Fischer									-
//-						- $aAccess4 zugefuegt								-
//---------------------------------------------------------------------------

function GetListSameContractNo($sRoleID, $sFilterClient, $aAccess4, $sFilterVessel)
{
	$sAddWhere = null;
 $sVessels = null;
 $nCompanyId = null;
 $sAddWhere .= "	WHERE Proposed IS NOT NULL
					AND Completed IS NULL
					AND Withdrawn IS NULL
					AND DeclinedBySo IS NULL
					AND DeclinedByPmsc IS NULL
					AND (ConcludedBySo IS NULL OR ConcludedByPmsc IS NULL)
				  ";

	switch ($sRoleID)
	{
		case CLIENT_MRQ:
			if ($sFilterClient != "")
			{
				$aTmp	= preg_split('/[\:]+/', (string) $sFilterClient, -1, PREG_SPLIT_DELIM_CAPTURE);
				$nId 	= $aTmp[0];
				$sRole	= $aTmp[1];

				switch ($sRole)
				{
					case "A":
					case "B":
						$sAddWhere .= " AND c.CompanyID = ". $nId ." ";
						break;

					case "C":
						$sAddWhere .= " AND c.fk_pmsc = ". $nId ." ";
						break;
				}
			}

			break;

		case CLIENT_REEDER:
			if ((is_countable($aAccess4) ? count($aAccess4) : 0) > 0)
			{
				$sCompanies = $sFilterClient.",";

				foreach ($aAccess4 AS $aAccess4Entry)
				{
					$sCompanies .= $aAccess4Entry['fk_client'].", ";
					$sVessels	.= $aAccess4Entry['fk_vessel'].", ";
				} // foreach

				$sCompanies = substr_replace($sCompanies, "", -2);	// letztes Komma entfernen
				$sVessels = substr_replace($sVessels, "", -2);		// letztes Komma entfernen
				$sAddWhere .= "AND (c.CompanyID = ". $sFilterClient ." OR (c.CompanyID IN (". $sCompanies .") AND cv.fk_vessel IN (". $sVessels ."))) ";
			}
			else
				$sAddWhere .= " AND c.CompanyID = ". $sFilterClient ." ";

			break;

		case CLIENT_PMSC:
			$sAddWhere .= " AND c.fk_pmsc = ". $nCompanyId ." ";

			if ($sFilterClient > 0)
				$sAddWhere .= " AND c.CompanyID = ". $sFilterClient ." ";
			break;
	} // switch

	if ($sFilterVessel)
	{
		$sAddWhere .= "AND c.IMO = ". $sFilterVessel ." ";
	}


//---
//- Daten aus DB lesen
//---
	$sSqlSCNo = "	SELECT		DISTINCT
								c.SCNo										AS	SCNo
								, c.CompanyID								AS	CompanyID
								, lc.Name									AS	CompanyName
								, c.VesselName								AS	VesselName
								, lv.IMO									AS	IMO
								, cbd.BoardingPoint							AS	BoardingPoint
								, cbd.DropOffPoint							AS	DropOffPoint
								, DATE_FORMAT(c.Proposed, '%Y%m%d')			AS	Proposedxy
								, DATE_FORMAT(c.Proposed, '%d.%m.%Y')		AS	Proposed
								, DATE_FORMAT(c.Proposed, '%H:%i')			AS	ProposedTime
								, DATE_FORMAT(cbd.BoardingEta, '%d.%m.%Y')	AS	BoardingEta
								, DATE_FORMAT(cbd.DropOffEta, '%d.%m.%Y')	AS	DropOffEta
								, DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')	AS	BoardingEtaSort
								, DATE_FORMAT(cbd.DropOffEta, '%Y%m%d')		AS	DropOffEtaSort
								, DATE_FORMAT(c.ConcludedByPmsc, '%d.%m.%Y')					AS	ConcludedByPmsc
								, DATE_FORMAT(c.ConcludedBySo, '%d.%m.%Y')						AS	ConcludedBySo

					FROM		Contracts									AS	c
					LEFT JOIN	lov_vessels									AS	lv	ON	lv.IMO		 		= c.IMO
					LEFT JOIN	lov_clients									AS	lc	ON	lc.ID		 		= c.CompanyID
					LEFT JOIN	ContractBoardingDropoff						AS	cbd	ON	cbd.ContractRefID	= c.ID
					LEFT JOIN 	client_vessels								AS	cv	ON	cv.fk_vessel 		= lv.ID
					". $sAddWhere ."
					GROUP BY 	c.SCNo, c.CompanyID, lc.Name, c.VesselName, lv.IMO, cbd.BoardingPoint, cbd.DropOffPoint, c.Proposed, cbd.BoardingEta, cbd.DropOffEta, c.ConcludedByPmsc, c.ConcludedBySo
					ORDER BY	BoardingEtaSort
				;";
	//ProtocN("Contracts: sSqlSCNo", $sSqlSCNo, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aSameContracts	= $db->GetDBAssoc($sSqlSCNo);
	unset($db);

	return $aSameContracts;
} // GetListSameContractNo


//---------------------------------------------------------------------------
//- Name		:	GetNotApprovedInvoices									-
//- Descript	:	Invoices aus DB lesen (Provisional + Final)				-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array)  $aInvoices		- Array mit Invoices			-
//- created		:	 8.09.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetNotApprovedInvoices()
{
	$sAddWhere 		= "";
	$aOpenInvoices	= [];

	$sSql = "	SELECT 		fi.*
							, c.VesselName
							, c.IMO
							, lc.Name							AS	SoName
							, lc2.Name							AS	PmscName
							, DATE_FORMAT(Issued, '%d.%m.%Y')	AS	IssueDate

				FROM 		InvoiceFinal						AS	fi
				LEFT JOIN	Contracts							AS 	c	ON	c.ID 	= fi.ContractRefID
				LEFT JOIN	lov_clients							AS	lc	ON	lc.ID	= c.CompanyID
				LEFT JOIN	lov_clients							AS	lc2	ON	lc2.ID	= c.fk_pmsc
				WHERE 		FilenameSo IS NULL
							AND InvoiceDateSo IS NULL
							AND FilenamePmsc IS NULL
							AND InvoiceDatePmsc IS NULL
							AND FilenameMrq IS NULL
							AND InvoiceDateMrq IS NULL
							AND Approved = 0
			;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aInvoices	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aInvoices;
} // GetNotApprovedInvoices()


//---------------------------------------------------------------------------
//- Name		:	GetNotApprovedPcaspFiles								-
//- Descript	:	PCASP mit Not Approved Files aus DB lesen				-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array)  $aPcaspNotApprovedFiles2	- Pcasp Daten Array	-
//- created		:	26.08.2014 - B. Fischer									-
//- change		:	27.08.2014 - B. Fischer									-
//-						- Sektion 10 nur Auswerten, wenn aktiv				-
//---------------------------------------------------------------------------

function GetNotApprovedPcaspFiles()
{
	$aPcaspNotApprovedFiles = [];

	$sSqlVisa = "	SELECT  	pv.*
								, pst.GivenNames	AS	GivenName
					FROM		PcaspVisa			AS	pv
					LEFT JOIN	PcaspStammdaten		AS	pst	ON	pst.ID = pv.PcaspID
					WHERE		pv.active = 1
								AND pv.VisaFileName IS NOT NULL
								AND pv.VisaApproved = 0
				;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aVisa	= $db->GetDBAssoc($sSqlVisa);
	unset($db);

	$sSqlSmb =	"	SELECT		ps.*
								, pst.GivenNames	AS	GivenName
					FROM		PcaspSmb			AS	ps
					LEFT JOIN	PcaspStammdaten		AS	pst	ON	pst.ID = ps.PcaspID
					WHERE		(SmbActive = 1
								AND ps.SmbFileName IS NOT NULL
								AND ps.SmbApproved = 0)
								OR (ps.SmCardActive = 1
									AND ps.SmCardFileName IS NOT NULL
									AND ps.SmCardApproved = 0)
				;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aSmb	= $db->GetDBAssoc($sSqlSmb);
	unset($db);

	$sSqlVac = "	SELECT  	pv.*
								, pst.GivenNames	AS	GivenName
					FROM		PcaspVaccination	AS	pv
					LEFT JOIN	PcaspStammdaten		AS	pst	ON	pst.ID = pv.PcaspID
					WHERE		pv.active = 1
								AND pv.VacFileName IS NOT NULL
								AND pv.VacApproved = 0
				;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aVac	= $db->GetDBAssoc($sSqlVac);
	unset($db);

	$sSqlQuali = "	SELECT  	pq.*
								, pst.GivenNames	AS	GivenName
					FROM		PcaspQualification	AS	pq
					LEFT JOIN	PcaspStammdaten		AS	pst	ON	pst.ID = pq.PcaspID
					WHERE		pq.active = 1
								AND pq.QualiFileName IS NOT NULL
								AND pq.QualiApproved = 0
				;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aQuali	= $db->GetDBAssoc($sSqlQuali);
	unset($db);

	$sSqlDefQuali = "	SELECT  	pdq.*
									, pst.GivenNames		AS	GivenName
						FROM		PcaspDefQualification	AS	pdq
						LEFT JOIN	PcaspStammdaten			AS	pst	ON	pst.ID = pdq.DefPcaspID
						WHERE		pdq.DefQualiFileName IS NOT NULL
									AND pdq.DefQualiApproved = 0
					;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aDefQuali	= $db->GetDBAssoc($sSqlDefQuali);
	unset($db);

	$sSqlDefS10	= "	SELECT  	pds.*
								, pst.GivenNames	AS	GivenName
								, pst.S10Aktiv		AS	S10Aktiv
					FROM		PcaspDefSection10	AS	pds
					LEFT JOIN	PcaspStammdaten		AS	pst	ON	pst.ID = pds.S10DefPcaspID
					WHERE		pds.S10DefFileName IS NOT NULL
								AND pds.S10DefApproved = 0
					;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aDefS10	= $db->GetDBAssoc($sSqlDefS10);
	unset($db);

	$i = 0;
	if ((is_countable($aVisa) ? count($aVisa) : 0) > 0)
	{
		$i++;

		foreach ($aVisa AS $aVisaEntry)
		{
			$aPcaspNotApprovedFiles[$i]['PmscID']		= $aVisaEntry['PmscID'];
			$aPcaspNotApprovedFiles[$i]['PcaspID']		= $aVisaEntry['PcaspID'];
			$aPcaspNotApprovedFiles[$i]['GivenName'] 	= $aVisaEntry['GivenName'];
			$aPcaspNotApprovedFiles[$i]['Type'] 		= "Visa";
		} // foreach
	}

	if ((is_countable($aSmb) ? count($aSmb) : 0) > 0)
	{
		$i++;

		foreach ($aSmb AS $aSmbEntry)
		{
			$aPcaspNotApprovedFiles[$i]['PmscID']		= $aSmbEntry['PmscID'];
			$aPcaspNotApprovedFiles[$i]['PcaspID']		= $aSmbEntry['PcaspID'];
			$aPcaspNotApprovedFiles[$i]['GivenName'] 	= $aSmbEntry['GivenName'];
			$aPcaspNotApprovedFiles[$i]['Type'] 		= "Smb";
		} // foreach
	}

	if ((is_countable($aVac) ? count($aVac) : 0) > 0)
	{
		$i++;

		foreach ($aVac AS $aVacEntry)
		{
			$aPcaspNotApprovedFiles[$i]['PmscID']		= $aVacEntry['PmscID'];
			$aPcaspNotApprovedFiles[$i]['PcaspID']		= $aVacEntry['PcaspID'];
			$aPcaspNotApprovedFiles[$i]['GivenName'] 	= $aVacEntry['GivenName'];
			$aPcaspNotApprovedFiles[$i]['Type'] 		= "Vac";
		} // foreach
	}

	if ((is_countable($aQuali) ? count($aQuali) : 0) > 0)
	{
		$i++;

		foreach ($aQuali AS $aQualiEntry)
		{
			$aPcaspNotApprovedFiles[$i]['PmscID']		= $aQualiEntry['PmscID'];
			$aPcaspNotApprovedFiles[$i]['PcaspID']		= $aQualiEntry['PcaspID'];
			$aPcaspNotApprovedFiles[$i]['GivenName'] 	= $aQualiEntry['GivenName'];
			$aPcaspNotApprovedFiles[$i]['Type'] 		= "Quali";
		} // foreach
	}

	if ((is_countable($aDefQuali) ? count($aDefQuali) : 0) > 0)
	{
		$i++;

		foreach ($aDefQuali AS $aDefQualiEntry)
		{
			$aPcaspNotApprovedFiles[$i]['PmscID']		= $aDefQualiEntry['DefPmscID'];
			$aPcaspNotApprovedFiles[$i]['PcaspID']		= $aDefQualiEntry['DefPcaspID'];
			$aPcaspNotApprovedFiles[$i]['GivenName'] 	= $aDefQualiEntry['GivenName'];
			$aPcaspNotApprovedFiles[$i]['Type'] 		= "DefQuali";
		} // foreach
	}

	if ((is_countable($aDefS10) ? count($aDefS10) : 0) > 0)
	{
		$i++;

		foreach ($aDefS10 AS $aDefS10Entry)
		{
			if ($aDefS10Entry['S10Aktiv'] == 1)						// Nur Auswerten wenn Sektion 10 Aktiv
			{
				$aPcaspNotApprovedFiles[$i]['PmscID']		= $aDefS10Entry['S10DefPmscID'];
				$aPcaspNotApprovedFiles[$i]['PcaspID']		= $aDefS10Entry['S10DefPcaspID'];
				$aPcaspNotApprovedFiles[$i]['GivenName'] 	= $aDefS10Entry['GivenName'];
				$aPcaspNotApprovedFiles[$i]['Type'] 		= "S10Quali";
			}
		} // foreach
	}

	$aPcaspNotApprovedFiles2 = ArrayMultiUnique($aPcaspNotApprovedFiles, 'PcaspID');		// Eindeutiges Array erzeugen

	return $aPcaspNotApprovedFiles2;
} // GetNotApprovedPcaspFiles()


//---------------------------------------------------------------------------
//- Name		: 	GetNotApprovedPuI										-
//- Descript	:	Not Approved P&I Saetze ermitteln						-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array) $aDbData		- Array mit PCASP Daten			-
//- created		:	13.03.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetNotApprovedPuI()
{
	$sSql = "	SELECT	ID
						, PuIName
						, ClientID
				FROM	PuI
				WHERE	Approved = 0
						AND PuIActiv = 1
			;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData;
} // GetNotApprovedPuI()


//---------------------------------------------------------------------------
//- Name		: 	GetNotApprovedTerms										-
//- Descript	:	Nicht approved Terms ermitteln							-
//- Args		:	(int)	 $nClientId		- Client ID						-
//-					(int)	 $nButtonNr		- Button Nr						-
//- Ret-Values	:	(array)  $aDbData		- Array mit Terms Daten			-
//- created		:	28.04.2014 - B. Fischer									-
//- change		:	21.08.2015 - B. Fischer									-
//-						- Active Abfrage eingebunden						-
//---------------------------------------------------------------------------

function GetNotApprovedTerms($nClientId, $nButtonNr)
{
		$sSql = "	SELECT		ct.ID
								, ct.approved								AS	Approved
								, ct.filename 
								, ct.path
								, ct.ContractButtonID						AS	ContractButtonID
								, ct.ButtonText								AS	ButtonText
								, lc.ID										AS	ClientID
								, DATE_FORMAT(ct.validfrom, '%d.%m.%Y')		AS	datefrom

					FROM		client_terms								AS	ct
					LEFT JOIN	lov_clients									AS	lc	ON lc.ID = ct.fk_client 
					WHERE		ct.fk_client = '". $nClientId ."'
								AND ct.ContractButtonID = ". $nButtonNr ."
								AND ct.category = 1
								AND ((ct.validfrom <= CURRENT_TIMESTAMP)
									OR (ct.validfrom IS NULL))
								AND ct.approved IS NULL
								AND ct.Active = 1
					LIMIT		1
				;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData;
} // GetNotApprovedTerms()


//---------------------------------------------------------------------------
//- Name		: 	GetOpenToDoEntries										-
//- Descript	:	Anzahl der Offenen To Do Eintraege aus DB lesen			-
//- Args		:	keine (void)											-
//- Ret-Values	:	(int) $nAnz				- Offene To Do Eintraege		-
//- created		:	18.12.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetOpenToDoEntries()
{
	$sAccount = $_SESSION['ManAcc'] == "0" ? "" : " AND Account = '". $_SESSION['ManAcc'] ."' ";

	$sSql	= "	SELECT		COUNT(ID)
				FROM		MrqToDo	AS	m
				WHERE		DoneDate IS NULL
							AND UserID IS NULL
							". $sAccount ."
			;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	return ($aDbData[1]['computed']);
} // GetOpenToDoEntries()


//---------------------------------------------------------------------------
//- Name		: 	GetPendingPcasp											-
//- Descript	:	Pending PCASP aus DB lesen								-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array) $aDbData		- Array mit PCASP Daten			-
//- created		:	19.12.2013 - B. Fischer									-
//- change		:	15.01.2015 - B. Fischer									-
//-						- geloeschte PCASP werden ueberlesen				-
//-					 6.07.2021 - B. Fischer									-
//-						- Suche auf Aktive PMCS eingeschraenkt				-
//---------------------------------------------------------------------------

function GetPendingPcasp()
{
// 	$sSql = "	SELECT  *
// 						, ID	AS	PcaspID
// 				FROM	PcaspStammdaten
// 				WHERE	Status = 0
// 						AND PcaspAktiv = 1
// 			";

	$sSql = "	SELECT  	ps.*
							, ps.ID					AS	PcaspID
				FROM		PcaspStammdaten			AS	ps
				LEFT JOIN	lov_clients				AS	lc	ON	lc.ID = ps.PmscID
				WHERE		ps.Status = 0
							AND ps.PcaspAktiv = 1
				            AND lc.deleted IS NULL
			;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData;
} // GetPendingPcasp()


//---------------------------------------------------------------------------
//- Name		: 	GetPendingWeapons										-
//- Descript	:	Pending Weapons aus DB lesen							-
//- Args		:	(int)	 $nPmscId		- Pmsc ID						-
//- Ret-Values	:	(array)	 $aDbData		- Array mit Weapon Daten		-
//- created		:	20.10.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetPendingWeapons($nPmscId = 0)
{
	$sAddWhere = $nPmscId > 0 ? " AND PmscId = ". $nPmscId ." " : "";

	$sSql = "	SELECT		*
				FROM		Weapons
				WHERE		Status = 0
							AND Aktiv = 1
							". $sAddWhere ."
			;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData;
} // GetPendingWeapons()


//---------------------------------------------------------------------------
//- Name		: 	GetPersContractRequest									-
//- Descript	:	Personal Contact Request Info aus DB lesen				-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array) $aPersContactData	- Array mit Info Daten		-
//- created		:	19.05.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetPersContractRequest()
{
	$sSql = "	SELECT		pci.*
							, DATE_FORMAT(pci.Datum, '%d.%m.%Y')	AS	PersContactDate
							, DATE_FORMAT(pci.Datum, '%H:%i:%s')	AS	PersContactTime
				FROM		PersContactInfo							AS	pci	
				LEFT JOIN	lov_user								AS	lu	ON	lu.User_ID = pci.UserID
				LEFT JOIN	lov_clients								AS	lc	ON	lc.ID = lu.fk_company
				WHERE		lc.role IN ('A', 'C')
							AND pci.Aktiv = 1
			;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  				= new db();
	$aPersContactData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aPersContactData;
} // GetPersContractRequest()


//---------------------------------------------------------------------------
//- Name		:	GetProposalByContractID									-
//- Descript	:	Sucht alle Proposals zu einem Contract aus der DB		-
//- Args		:	(int)	 $nContractRefId	- Contract Ref ID			-
//- Ret-Values	:	(array)	 $aProposals		- Arract mit Proposal IDs	-
//- created		:	20.10.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetProposalByContractID($nContractRefId)
{
	$sSql = "	SELECT		ID
				FROM		ContractPricing
				WHERE		ContractRefID = ". $nContractRefId ."
			;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aProposals	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aProposals;
} // GetProposalByContractID()


//---------------------------------------------------------------------------
//- Name		:	MyHtmlHeader											-
//- Descript	:	Eigene HTML Header Version da abweichend von LIB Version-
//- Args		:	(string)	$sName			- Prog Name					-
//-					(string)	$sOriginalFile	- PHP File Name (Dieser)	-
//-					(string)	$sTitle			- Prog. Titel				-
//-					(int)		$nMenu			- Menu ID					-
//-					(int)		$nRefreshSek	- Refresh Time in Sek		-
//-					(string)	sFunction		- JS Funktionen				-
//-					(string)	sJSFile			- Add. JS File				-
//- Ret-Values	:	keine (void)											-
//- created		:	18.12.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MyHtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $nRefreshSek, $sFunction = "", $sJSFile = "")
{
	echo "<!DOCTYPE html PUBLIC '-//W3C//DTD HTML 4.01 Transitional//EN' 'http://www.w3.org/TR/html4/loose.dtd'>";
	echo "\n<HTML>\n";
	echo "	<HEAD>\n";
	echo "	<TITLE> ". $sTitle ."</title>\n";
	echo "	<META http-equiv='X-UA-Compatible' content='IE=8' />\n";
	echo "	<META http-equiv=Content-Type content=\"text/html; charset=iso-8859-1\">\n";
	echo "	<META name='author' content='C@mper' />\n";
	echo "	<META name='robots' content='noindex' />\n";
	echo "	<link rel=\"stylesheet\" type=\"text/css\" href=\"css/lus.css\">\n";

	if ($nRefreshSek > 0)
		echo "	<META http-equiv='refresh' content='". $nRefreshSek ."'>\n";

	echo "	<script type=text/javascript src=jscript/jstools.js></script>\n";
	echo "	<script type=text/javascript src=jscript/ajax.js></script>\n";

	if ($sJSFile != "")
		echo "	<script type=text/javascript src=jscript/". $sJSFile .".js></script>\n";

	echo "	<script type=text/javascript>\n";
	echo "	<!--\n";
	echo "	

			". $sFunction ."

		 ";
	echo "	-->\n";
	echo "	</script>\n";
	echo "	</HEAD>\n";
} // MyHtmlHeader()


//---------------------------------------------------------------------------
//- Name		: 	SelectFilter											-
//- Descript	:	Filter Auswahl											-
//- Args		:	(int) 	 $nMenuId			- Menu ID					-
//-					(int)	 $sRoleId			- Role ID					-
//-					(int)	 $nCompanyId		- Company ID				-
//-					(string) $sOriginalFile		- Dieses File hier			-
//-					(int)	 $sFilterClient		- Filter Client				-
//-					(int)	 $sFilterVessel		- Filter Vessel				-
//- Ret-Values	:	keine (void)											-
//- created		:	 2.02.2015 - B. Fischer									-
//- change		:	 3.02.2015 - B. Fischer									-
//-						- $sFilterVessel zugefuegt							-
//-						- Separate Filter fuer PMSC + Reeder zugefuegt		-
//---------------------------------------------------------------------------

function SelectFilter($nMenuId, $sRoleId, $nCompanyId, $sOriginalFile, $sFilterClient, $sFilterVessel)
{
	$nAnzTabs  = 8;
	$sAddWhere = "";

	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "Report1");	// Sub Table starten
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");
	HtmlTrOpen();												// TR oeffnen


//---
//- Filter: Client
//---
	if ($sRoleId == CLIENT_MRQ)										// Client Auswahl nur MRQ
	{
		$sSql = "	SELECT 		ID				AS	ClientID
								, role			AS	Role
								, Name			AS	ClientName
					FROM 		lov_clients		AS	c
					WHERE 		role IN ('A', 'B', 'C')
					ORDER BY	ClientName
				;";
		//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db  		= new db();
		$aClients	= $db->GetDBAssoc($sSql);
		unset($db);

		echo "<TD class='norm_text ohne_rahmen' colspan='3'> For Contract Data only - Select Client:\n";
		echo "<SELECT name='fc' id='fc'>\n";
		echo "<OPTION value='0'>All</OPTION>\n";

		foreach ($aClients AS $nKey => $aClientsEntry)
		{
			$sSelect = $sFilterClient == $aClientsEntry['ClientID'].":".$aClientsEntry['Role'] ? 'selected' : '';
			echo "<OPTION value='". $aClientsEntry['ClientID'] .":". $aClientsEntry['Role'] ."' ". $sSelect ."> ". $aClientsEntry['ClientName'] ." </OPTION>\n";
		} // foreach

		echo "</SELECT>\n";
		echo "</TD>\n";

		$nRestTabs = $nAnzTabs - 3;
	}
	else
		$nRestTabs = 8;


//---
//- Filter: Vessel
//---
	if (($sRoleId == CLIENT_MRQ) ||									// Client Auswahl nur MRQ
		($sRoleId == CLIENT_REEDER))								//		und ShipManager
	{
		if ($nCompanyId > 0)
			$sAddWhere = " WHERE fk_client = ". $nCompanyId ." ";

		$sSql = "	SELECT 		cv.ID 				AS 	ID 
								, lv.ID				AS	VesselID
								, lv.IMO			AS 	VesselIMO
								, lv.name 			AS 	VesselName 
					FROM 		client_vessels 		AS 	cv 
					LEFT JOIN 	lov_vessels			AS 	lv		ON 	lv.ID = cv.fk_vessel
					". $sAddWhere ."
					ORDER BY 	VesselName 
					;";
		//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db  		= new db();
		$aVessels	= $db->GetDBAssoc($sSql);
		unset($db);

		echo "<TD class='norm_text ohne_rahmen' colspan='3'> Select Vessel:\n";
		echo "<SELECT name='fv' id='fv'>\n";
		echo "<OPTION value='0'>All</OPTION>\n";

		foreach ($aVessels AS $nKey => $aVesselsEntry)
		{
			$sSelect = $sFilterVessel == $aVesselsEntry['VesselIMO'] ? 'selected' : '';
			echo "<OPTION value='". $aVesselsEntry['VesselIMO'] ."' ". $sSelect ."> ". $aVesselsEntry['VesselName'] ." </OPTION>\n";
		} // foreach

		echo "</SELECT>\n";
		echo "</TD>\n";

		$nRestTabs = $nRestTabs - 3;
	}


//---
//- Filter: ShipManager
//---
	if ($sRoleId == CLIENT_PMSC)									// ShipManager Auswahl nur PMSC
	{

		$sSql = "	SELECT 		DISTINCT
								CompanyID
								, Name			AS 	CompanyName
					FROM 		Contracts		AS 	c 
					LEFT JOIN 	lov_clients		AS 	lc		ON 	lc.ID	= c.CompanyID
					WHERE 		fk_pmsc = ". $nCompanyId ."
					;";
		//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db 	= new db();
		$aSm	= $db->GetDBAssoc($sSql);
		unset($db);

		echo "<TD class='norm_text ohne_rahmen' colspan='3'> Select Ship Manager:\n";
		echo "<SELECT name='fc' id='fc'>\n";
		echo "<OPTION value='0'>All</OPTION>\n";

		foreach ($aSm AS $nKey => $aSmEntry)
		{
			$sSelect = $sFilterVessel == $aSmEntry['CompanyID'] ? 'selected' : '';
			echo "<OPTION value='". $aSmEntry['CompanyID'] ."' ". $sSelect ."> ". $aSmEntry['CompanyName'] ." </OPTION>\n";
		} // foreach

		echo "</SELECT>\n";
		echo "</TD>\n";

		$nRestTabs = $nRestTabs - 3;
	}


//---
//- Filter: Button
//---
	HtmlMakeInputField("SetFilter", "button", "button_border", "Show", true, "", "", "onclick=\"javascript:funFilter(this, '". $sOriginalFile ."', '". $nMenuId ."');\"", $nRestTabs, "class='ohne_rahmen'", "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>");

	HtmlTrClose();													// TR schliessen
	HtmlSubTableEnd();												// Sub Table schliessen
} // SelectFilter()



?>