<?php

//---------------------------------------------------------------------------
//- Name	:	ContractPostReports.php										-
//- Descript:	Contract Post Reports anzeigen/aendern						-
//- created	:	24.03.2014 - B. Fischer										-
//- change	:	 2.04.2014 - B. Fischer										-
//-					- PostReportsOut()						geaendert		-
//-					- PostAssessment()						zugefuegt		-
//-					- GetPostReportAssessmentDaten()		zugefuegt		-
//-					- SaveAssessment()						zugefuegt		-
//-				 4.04.2014 - B. Fischer										-
//-					- Contract ID in Title zugefuegt						-
//-				22.04.2014 - B. Fischer										-
//-					- PostAssessment() -> PostAssessmentSo() umbenannt		-
//-					- PostAssessmentPmsc()					zugefuegt		-
//-					- PostReportsOut()						geaendert		-
//-					- SaveAssessment()						geaendert		-
//-				 6.05.2014 - B. Fischer										-
//-					- SaveAssessment()						geaendert		-
//-					- PostAssessmentSo()					geaendert		-
//-					- PostAssessmentPmsc()					geaendert		-
//-				24.09.2014 - B. Fischer										-
//-					- SaveAssessment()						geaendert		-
//-																			-
//-				14.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
PostReportsOut();
PostAssessmentPmsc();
PostAssessmentSo();
DeletePostReport();
GetPostReportDaten();
GetPostReportAssessmentDaten();
SaveAssessment();
*/


require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen


$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$nUID				= $_SESSION['UID'];								// User ID
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "ContractPostReports";						// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "ContractPostReports";						// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'] ?? "";	// Modus uebernehmen
$nDsnr				= $_GET['key'];									// Datensatz ID
$sTitle				= "Contract Post Reports";						// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nClientId			= -1;											// Client ID
$nDefIdx			= 1;											// Default Index
$nReederID			= 0;											// Reeder ID
$aTmpArg			= [];										// Temp Array

//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- Userdaten festhalten
//---
$aUserData	= GetUserDetailsByUserId($nUID);						// Userdaten in Array ablegen
$sRoleID	= $_SESSION['Role'];									// Role ID merken


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['li']) 		&& $_GET['li'] 		!= "" ? $nList			= $_GET['li']		: $nList 			= 0;
isset($_GET['c'])		&& $_GET['c'] 		!= "" ? $nContractRefId	= $_GET['c']		: $nContractRefId 	= 0;
isset($_GET['CRep'])	&& $_GET['CRep'] 	!= "" ? $nBack2Report	= $_GET['CRep']	: $nBack2Report = "0";

$sContractId = GetContractIdByContractDbId($nContractRefId);
//ProtocN("ContractPostReports: sContractId", $sContractId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
$sTitle = $sTitle." - Contract ID: ".$sContractId;

$aTmpArg['nList'] 			= $nList;
$aTmpArg['nContractRefId']	= $nContractRefId;
$aTmpArg['Back2Report'] 	= $nBack2Report;

if ($sMode == "PrDel")												// Mission Folder Pcasp loeschen
	$sMsg = DeletePostReport($_POST, $nDsnr, $nContractRefId);

if ($sMode == "AssS")												// Mission Folder Pcasp loeschen
	$sMsg = SaveAssessment($_POST, $nContractRefId, $sRoleID);



//---
//- JavaScript
//---
$sJs =  "

			function ContractPostReportsClose()
			{
				window.close();
			} // ContractPostReportsClose()


			function ContractPostReportsEdit()
			{
				document.data.action='ContractPostReports.php?B=". $nMenuID ."&mode=edit&c=". $nContractRefId ."&li=". $nList ."';
				document.data.submit();
			} // ContractPostReportsEdit()


			function ContractPostReportsSave(key)
			{
				document.data.action='ContractPostReports.php?B=". $nMenuID ."&mode=AssS&key='+key+'&c=". $nContractRefId ."&li=". $nList ."';
				document.data.submit();
			} // ContractPostReportsSave()


			function CprUpload(nMenuID, nListe, sFileKat, PcaspId, nContractId, sOriginalfile)
			{
				//alert('ToDo! Upload zur PCASP ID ('+PcaspId+') / Contract ID ('+nContractId+'). nMenuID=('+nMenuID+'), nListe=('+nListe+'), sOriginalfile=('+sOriginalfile+')');
				return window.open('SimpleUpload.php?B='+nMenuID+'&lst='+sOriginalfile+'&filekat='+sFileKat+'&client='+nContractId+'&pc='+PcaspId+'&li='+nListe+'', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=300');
			} // MfPcaspUpload()


			function DeleteFile(nMenuID, nDsnr, nContractId, sOriginalFile)
			{
				//alert('DeleteFile. nDsnr=('+nDsnr+'), nContractId=('+nContractId+'), sOriginalFile=('+sOriginalFile+')');
				document.data.action='ContractPostReports.php?B='+nMenuID+'&mode=PrDel&key='+nDsnr+'&c='+nContractId+'&li=". $nList ."';
				document.data.submit();
			} // DeleteFile()


			function OpenWindowShowFile(nMenuId, sPath, sFile, bPic, nClientId)
			{
				//alert('OpenWindowShowFile: nMenuId=('+nMenuId+'), sPath=('+sPath+'), sFile=('+sFile+'), bPic=('+bPic+'), nPmscId=('+nPmscId+')');

				if (bPic == true)
				{
					var width	= 500;
					var height	= 350;
			 		var left	= (screen.width  - width) / 2;
					var top		= (screen.height - height) / 2;

					window.open('ShowPic.php?B='+nMenuId+'&t=PCASP&fn='+sFile+'&c='+nClientId+'', 'ShowPic', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no,dependent=no,');
				}
				else
				{
					sOpenFile = sPath+sFile;
					//alert('Upload_File: sOpenFile=('+sOpenFile+')');
					window.open(sOpenFile, 'Name');
				}
			} // OpenWindowShowfile()


			function SendAssessment()
			{
				document.data.action='ContractPostReports.php?B=". $nMenuID ."&mode=AssS&c=". $nContractRefId ."&li=". $nList ."';
				document.data.submit();
			} // SendAssessment()

		";


//---
//- HTML Header Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);		// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "", "", "", "", $sBodyJSFileName, 100, $aTmpArg);


//---
//- Eigener Daten-/Tabellenbereich 
//---
PostReportsOut($aBerechtigung, $nBerID, $nMenuID, $sMode, $nContractRefId, $nList, $sRoleID, $sOriginalFile);		// Mission Folder anzeigen


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);
HtmlFoot($sName);



//---
//- Funktionen --------------------------------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	PostReportsOut											-
//- Descript	:	Post Reports anzeigen									-
//- Args		:	(array)	 $aBerechtigung			- Berechtigungsarray	-
//-					(int)	 $nBerID				- Berechtigungs ID		-
//-					(int) 	 $nMenuID				- Menue ID				-
//-					(string) $sMode					- Modus					-
//-					(int)	 $nContractRefId		- Contract Ref ID		-
//-					(int)	 $nList					- Listen Art			-
//-					(string) $sRoleID				- Role ID				-
//-					(string) $sOriginalFile			- Dieses php file		-
//- Ret-Values	:	keine (void)											-
//- created		:	24.03.2014 - B. Fischer									-
//- change		:	 2.04.2014 - B. Fischer									-
//-						- PostAssessment() eingebunden						-
//-					22.04.2014 - B. Fischer									-
//-						- PostAssessment() -> PostAssessmentSo() umbenannt	-
//-						- PostAssessmentPmsc()	eingebunden					-
//---------------------------------------------------------------------------

function PostReportsOut($aBerechtigung, $nBerID, $nMenuID, $sMode, $nContractRefId, $nList, $sRoleID, $sOriginalFile)
{
	$nDefIdx	= 1;												// Default Index
	$nAnzTabs	= 10;												// Anzahl Tabs
	$nPirPmsc	= 0;
	$nPmrPmsc	= 0;
	$nPirReeder = 0;
	$nPmrReeder = 0;
	$nMaxUpload	= 3;
	$sMfPath 	= "uploads/Contracts/". $nContractRefId ."/MF/";

	//printf("nContractRefId=(%s), nList=(%s)<br>\n", $nContractRefId, $nList);


//---
//- Pmsc
//---
	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "PostReport");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");

	if ($nList == CONCLUDED_CONTRACTS)								// Nur anzeigen, wenn concluded
	{

//---
//- Pir PMSC
//---
		$aPrData = GetPostReportDaten($nContractRefId, "PirPmsc");	// Post Report Daten aus DB holen
		//DebugArray($aPrData);

		HtmlTrOpen();												// TR oeffnen
		HtmlMakeLabel("Post Incident Report PMSC", "ohne_rahmen text_norm", "", 3);
		if ((($sRoleID == CLIENT_PMSC) &&							// PMSC darf uploaden
			((is_countable($aPrData) ? count($aPrData) : 0) < $nMaxUpload)) &&
			($aBerechtigung[$nBerID]['RW'] == 1))
			HtmlMakeInputField("UploadPirPmsc",	"button", "button_border", "Upload", true, "", "", "onclick=\"javascript:CprUpload('". $nMenuID ."', '". $nList ."', 'PirPmsc', '0', '". $nContractRefId ."', '". $sOriginalFile ."');\"", 1, "class='ohne_rahmen'");
		else
			HtmlLeerTd(1, "ohne_rahmen");							// Leere Tab Felder

		foreach ($aPrData AS $aPrEntry)
		{
			if ($aPrEntry['PirPmsc'] != "")
			{
				HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sMfPath, $aPrEntry['PirPmsc'], 15, 15, 0), "width_40px ohne_rahmen text_norm", "text-align:center;", 1);
				if ($sRoleID == CLIENT_PMSC)
					HtmlMakeInputField("DelPirPmsc", "button", "button_border", "Delete", true, "", "", "onclick=\"javascript:DeleteFile('". $nMenuID ."', '". $aPrEntry['ID'] ."', '". $nContractRefId ."', '". $sOriginalFile ."');\"", 1, "class='ohne_rahmen'");
				else
					HtmlLeerTd(1, "ohne_rahmen");					// Leere Tab Felder
			}
			else
				HtmlLeerTd(2, "ohne_rahmen");						// Leere Tab Felder
		} // foreach

		HtmlTrClose();												// TR schliessen


//---
//- Pmr PMSC
//---
		$aPrData = GetPostReportDaten($nContractRefId, "PmrPmsc");	// Post Report Daten aus DB holen
		//DebugArray($aPrData);

		HtmlTrOpen();												// TR oeffnen
		HtmlMakeLabel("Post Transit Report PMSC", "ohne_rahmen text_norm", "", 3);
		if ((($sRoleID == CLIENT_PMSC) &&							// PMSC darf uploaden
			((is_countable($aPrData) ? count($aPrData) : 0) < $nMaxUpload)) &&
			($aBerechtigung[$nBerID]['RW'] == 1))
			HtmlMakeInputField("UploadPmrPmsc",	"button", "button_border", "Upload", true, "", "", "onclick=\"javascript:CprUpload('". $nMenuID ."', '". $nList ."', 'PmrPmsc', '0', '". $nContractRefId ."', '". $sOriginalFile ."');\"", 1, "class='ohne_rahmen'");
		else
			HtmlLeerTd(1, "ohne_rahmen");							// Leere Tab Felder

		foreach ($aPrData AS $aPrEntry)
		{
			if ($aPrEntry['PmrPmsc'] != "")
			{
				HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sMfPath, $aPrEntry['PmrPmsc'], 15, 15, 0), "width_40px ohne_rahmen text_norm", "text-align:center;", 1);
				if ($sRoleID == CLIENT_PMSC)
					HtmlMakeInputField("DelPmrPmsc", "button", "button_border", "Delete", true, "", "", "onclick=\"javascript:DeleteFile('". $nMenuID ."', '". $aPrEntry['ID'] ."', '". $nContractRefId ."', '". $sOriginalFile ."');\"", 1, "class='ohne_rahmen'");
				else
					HtmlLeerTd(1, "ohne_rahmen");					// Leere Tab Felder
			}
			else
				HtmlLeerTd(2, "ohne_rahmen");						// Leere Tab Felder
		} // foreach

		HtmlTrClose();												// TR schliessen

		PostAssessmentPmsc($nContractRefId, $sMode, $nList, $sRoleID);
		HtmlSubTableEnd();


//---
//- Reeder
//---
		HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "PostReport");
		HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");


//---
//- Pir Reeder
//---
		$aPrData = GetPostReportDaten($nContractRefId, "PirReeder"); // Post Report Daten aus DB holen
		//DebugArray($aPrData);

		HtmlTrOpen();												// TR oeffnen
		HtmlMakeLabel("Post Incident Report Captain", "ohne_rahmen text_norm", "", 3);
		if ((($sRoleID == CLIENT_REEDER)	&&						// Reeder darf uploaden
			((is_countable($aPrData) ? count($aPrData) : 0) < $nMaxUpload)) &&
			($aBerechtigung[$nBerID]['RW'] == 1))
			HtmlMakeInputField("UploadPirReeder",	"button", "button_border", "Upload", true, "", "", "onclick=\"javascript:CprUpload('". $nMenuID ."', '". $nList ."', 'PirReeder', '0', '". $nContractRefId ."', '". $sOriginalFile ."');\"", 1, "class='ohne_rahmen'");
		else
			HtmlLeerTd(1, "ohne_rahmen");							// Leere Tab Felder

		foreach ($aPrData AS $aPrEntry)
		{
			if ($aPrEntry['PirReeder'] != "")
			{
				HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sMfPath, $aPrEntry['PirReeder'], 15, 15, 0), "width_40px ohne_rahmen text_norm", "text-align:center;", 1);
				if ($sRoleID == CLIENT_REEDER)
					HtmlMakeInputField("DelPirReeder", "button", "button_border", "Delete", true, "", "", "onclick=\"javascript:DeleteFile('". $nMenuID ."', '". $aPrEntry['ID'] ."', '". $nContractRefId ."', '". $sOriginalFile ."');\"", 1, "class='ohne_rahmen'");
				else
					HtmlLeerTd(1, "ohne_rahmen");					// Leere Tab Felder
			}
			else
				HtmlLeerTd(2, "ohne_rahmen");						// Leere Tab Felder
		} // foreach

		HtmlTrClose();												// TR schliessen


//---
//- Pmr Reeder
//---
		$aPrData = GetPostReportDaten($nContractRefId, "PmrReeder"); // Post Report Daten aus DB holen
		//DebugArray($aPrData);

		HtmlTrOpen();												// TR oeffnen
		HtmlMakeLabel("Post Transit Report Captain", "ohne_rahmen text_norm", "", 3);
		if ((($sRoleID == CLIENT_REEDER)	&&						// Reeder darf uploaden
			((is_countable($aPrData) ? count($aPrData) : 0) < $nMaxUpload)) &&
			($aBerechtigung[$nBerID]['RW'] == 1))
			HtmlMakeInputField("UploadPmrReeder",	"button", "button_border", "Upload", true, "", "", "onclick=\"javascript:CprUpload('". $nMenuID ."', '". $nList ."', 'PmrReeder', '0', '". $nContractRefId ."', '". $sOriginalFile ."');\"", 1, "class='ohne_rahmen'");
		else
			HtmlLeerTd(1, "ohne_rahmen");							// Leere Tab Felder

		foreach ($aPrData AS $aPrEntry)
		{
			if ($aPrEntry['PmrReeder'] != "")
			{
				HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sMfPath, $aPrEntry['PmrReeder'], 15, 15, 0), "width_40px ohne_rahmen text_norm", "text-align:center;", 1);
				if ($sRoleID == CLIENT_REEDER)
					HtmlMakeInputField("DelPmrReeder", "button", "button_border", "Delete", true, "", "", "onclick=\"javascript:DeleteFile('". $nMenuID ."', '". $aPrEntry['ID'] ."', '". $nContractRefId ."', '". $sOriginalFile ."');\"", 1, "class='ohne_rahmen'");
				else
					HtmlLeerTd(1, "ohne_rahmen");					// Leere Tab Felder
			}
			else
				HtmlLeerTd(2, "ohne_rahmen");						// Leere Tab Felder
		} // foreach

		HtmlTrClose();												// TR schliessen
	}

	PostAssessmentSo($nContractRefId, $sMode, $nList, $sRoleID);
	HtmlSubTableEnd();

} // PostReportsOut()


//---------------------------------------------------------------------------
//- Name		:	PostAssessmentPmsc										-
//- Descript	:	Post Reports PostAssessment PMSC (Bewertung) Anzeigen	-
//- Args		:	(int)	 $nContractRefId		- Contract Ref ID		-
//-					(string) $sMode					- Modus					-
//-					(int)	 $nList					- Listen Art			-
//-					(string) $sRoleID				- Role ID				-
//- Ret-Values	:	keine (void)											-
//- created		:	22.04.2014 - B. Fischer									-
//- change		:	 6.05.2014 - B. Fischer									-
//-						- DB Assessmentbezeichnungen geaendert				-
//---------------------------------------------------------------------------

function PostAssessmentPmsc($nContractRefId, $sMode, $nList, $sRoleID)
{
	$nDefIdx	= 1;												// Default Index
	$nAnzTabs	= 9;												// Anzahl Tabs
	$bReadOnly	= true;												// Readonly

	$aPrData = GetPostReportAssessmentDaten($nContractRefId);
	//DebugArray($aPrData, "PostAssessment - aPrData");

	//	ProtocN("ContractPosrtReports: sMode", $sMode, false, __FUNCTION__, __LINE__);
	//	ProtocN("ContractPosrtReports: nList", $nList, false, __FUNCTION__, __LINE__);
	//	ProtocN("ContractPosrtReports: sRoleID", $sRoleID, false, __FUNCTION__, __LINE__);

	if (($sMode == "edit") &&										// Nur wenn edit concluded
		($nList == CONCLUDED_CONTRACTS) &&							//		Contract concluded
		($sRoleID == CLIENT_PMSC))									//		Pmsc
		$bReadOnly = false;


	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "PostAssessmentPmsc");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("Assessment", "ohne_rahmen text_bold", "", $nAnzTabs);
	HtmlTrClose();													// TR schliessen

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 10);					// Leerzeile

	HtmlTrOpen();													// TR oeffnen
	HtmlLeerTd(1, "");												// Leere Tab Felder
	HtmlMakeLabel("Cooperation Master/ Crew", "text_norm", "", 2);
	HtmlMakeLabel("Communication", "text_norm", "", 2);
	HtmlMakeLabel("Implementation of the <BR>Ship Protection Measures", "text_norm", "", 2);
	HtmlMakeLabel("Accomodation and Food", "text_norm", "", 2);
	HtmlTrClose();													// TR schliessen

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);					// Leerzeile

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("excellent", "text_norm", "", 1);
	if ($bReadOnly == true)
	{
		$sImg = $aPrData[$nDefIdx]['CooperationExcellent']	  == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['CommunicationExcellent']  == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['ImplementationExcellent'] == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['AccomodationExcellent']	  == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
	}
	else
	{
		$bChk = $aPrData[$nDefIdx]['CooperationExcellent']	  == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Cooperation' id='Cooperation' type='radio' value='CooperationExcellent' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['CommunicationExcellent']  == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Communication' id='Communication' type='radio' value='CommunicationExcellent' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['ImplementationExcellent'] == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Implementation' id='Implementation' type='radio' value='ImplementationExcellent' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['AccomodationExcellent']	  == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Accomodation' id='Accomodation' type='radio' value='AccomodationExcellent' ". $bChk ."></TD>\n";
	}
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("good", "text_norm", "", 1);
	if ($bReadOnly == true)
	{
		$sImg = $aPrData[$nDefIdx]['CooperationGood'] 	 == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['CommunicationGood']	 == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['ImplementationGood'] == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['AccomodationGood']	 == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
	}
	else
	{
		$bChk = $aPrData[$nDefIdx]['CooperationGood']	 == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Cooperation' id='Cooperation' type='radio' value='CooperationGood' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['CommunicationGood']	 == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Communication' id='Communication' type='radio' value='CommunicationGood' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['ImplementationGood'] == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Implementation' id='Implementation' type='radio' value='ImplementationGood' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['AccomodationGood']	 == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Accomodation' id='Accomodation' type='radio' value='AccomodationGood' ". $bChk ."></TD>\n";
	}
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("acceptable", "text_norm", "", 1);
	if ($bReadOnly == true)
	{
		$sImg = $aPrData[$nDefIdx]['CooperationAcceptable']		== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['CommunicationAcceptable']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['ImplementationAcceptable']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['AccomodationAcceptable']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
	}
	else
	{
		$bChk = $aPrData[$nDefIdx]['CooperationAcceptable']		== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Cooperation' id='Cooperation' type='radio' value='CooperationAcceptable' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['CommunicationAcceptable']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Communication' id='Communication' type='radio' value='CommunicationAcceptable' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['ImplementationAcceptable']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Implementation' id='Implementation' type='radio' value='ImplementationAcceptable' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['AccomodationAcceptable']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Accomodation' id='Accomodation' type='radio' value='AccomodationAcceptable' ". $bChk ."></TD>\n";
	}
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("poor", "ohne_rahmen text_norm", "", 1);
	if ($bReadOnly == true)
	{
		$sImg = $aPrData[$nDefIdx]['CooperationPoor']	 == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "ohne_rahmen text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['CommunicationPoor']	 == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "ohne_rahmen text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['ImplementationPoor'] == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "ohne_rahmen text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['AccomodationPoor']	 == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "ohne_rahmen text_norm", "", 2);
	}
	else
	{
		$bChk = $aPrData[$nDefIdx]['CooperationPoor']	 == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2' class='ohne_rahmen text_norm'><INPUT name='Cooperation' id='Cooperation' type='radio' value='CooperationPoor' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['CommunicationPoor']	 == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2' class='ohne_rahmen text_norm'><INPUT name='Communication' id='Communication' type='radio' value='CommunicationPoor' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['ImplementationPoor'] == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2' class='ohne_rahmen text_norm'><INPUT name='Implementation' id='Implementation' type='radio' value='ImplementationPoor' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['AccomodationPoor']	 == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2' class='ohne_rahmen text_norm'><INPUT name='Accomodation' id='Accomodation' type='radio' value='AccomodationPoor' ". $bChk ."></TD>\n";
	}
	HtmlTrClose();													// TR schliessen

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 10);					// Leerzeile

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("Remarks:", "ohne_rahmen text_norm", "", 1);
	HtmlMakeInputField("PmscAssessmentRemarks", "text", "text_norm width_600px", $aPrData[$nDefIdx]['PmscAssessmentRemarks'], $bReadOnly, "", "", "", ($nAnzTabs - 2), "class='ohne_rahmen'");
	HtmlMakeInputField("ID", "hidden", "", $aPrData[$nDefIdx]['ID'], true, "", "", "", 1);
	HtmlMakeInputField("ContractRefID", "hidden", "", $nContractRefId, true, "", "", "", 1);
	HtmlTrClose();													// TR schliessen

	HtmlSubTableEnd();
} // PostAssessmentPmsc()


//---------------------------------------------------------------------------
//- Name		:	PostAssessmentSo										-
//- Descript	:	Post Reports PostAssessment SO (Bewertung) Anzeigen		-
//- Args		:	(int)	 $nContractRefId		- Contract Ref ID		-
//-					(string) $sMode					- Modus					-
//-					(int)	 $nList					- Listen Art			-
//-					(string) $sRoleID				- Role ID				-
//- Ret-Values	:	keine (void)											-
//- created		:	 2.04.2014 - B. Fischer									-
//- change		:	 6.05.2014 - B. Fischer									-
//-						- DB Assessmentbezeichnungen geaendert				-
//---------------------------------------------------------------------------

function PostAssessmentSo($nContractRefId, $sMode, $nList, $sRoleID)
{
	$nDefIdx	= 1;												// Default Index
	$nAnzTabs	= 11;												// Anzahl Tabs
	$bReadOnly	= true;												// Readonly

	$aPrData = GetPostReportAssessmentDaten($nContractRefId);
	//DebugArray($aPrData, "PostAssessment - aPrData");

	//	ProtocN("ContractPosrtReports: sMode", $sMode, false, __FUNCTION__, __LINE__);
	//	ProtocN("ContractPosrtReports: nList", $nList, false, __FUNCTION__, __LINE__);
	//	ProtocN("ContractPosrtReports: sRoleID", $sRoleID, false, __FUNCTION__, __LINE__);

	if (($sMode == "edit") &&										// Nur wenn edit concluded
		($nList == CONCLUDED_CONTRACTS) &&							//		Contract concluded
		($sRoleID == CLIENT_REEDER))								//		Ship Owner
		$bReadOnly = false;


	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "PostAssessmentSo");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("Assessment", "ohne_rahmen text_bold", "", $nAnzTabs);
	HtmlTrClose();													// TR schliessen

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 10);					// Leerzeile

	HtmlTrOpen();													// TR oeffnen
	HtmlLeerTd(1, "");												// Leere Tab Felder
	HtmlMakeLabel("Vessel Preparation", "text_norm", "", 2);
	HtmlMakeLabel("Citadel Plan and Preparation", "text_norm", "", 2);
	HtmlMakeLabel("Watch Routine", "text_norm", "", 2);
	HtmlMakeLabel("Training and Drills", "text_norm", "", 2);
	HtmlMakeLabel("Overall Security Service", "text_norm", "", 2);
	HtmlTrClose();													// TR schliessen

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);					// Leerzeile

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("excellent", "text_norm", "", 1);
	if ($bReadOnly == true)
	{
		$sImg = $aPrData[$nDefIdx]['VesselPrepExcellent']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['CitadelPlanExcellent']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['WatchRoutineExcellent']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['TrainingExcellent']		== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['SecServiceExcellent']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
	}
	else
	{
		$bChk = $aPrData[$nDefIdx]['VesselPrepExcellent']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='VesselPrep' id='VesselPrep' type='radio' value='VesselPrepExcellent' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['CitadelPlanExcellent']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='CitadelPlan' id='CitadelPlan' type='radio' value='CitadelPlanExcellent' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['WatchRoutineExcellent']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='WatchRoutine' id='WatchRoutine' type='radio' value='WatchRoutineExcellent' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['TrainingExcellent']		== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Training' id='Training' type='radio' value='TrainingExcellent' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['SecServiceExcellent']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='SecService' id='SecService' type='radio' value='SecServiceExcellent' ". $bChk ."></TD>\n";
	}
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("good", "text_norm", "", 1);
	if ($bReadOnly == true)
	{
		$sImg = $aPrData[$nDefIdx]['VesselPrepGood']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['CitadelPlanGood']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['WatchRoutineGood']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['TrainingGood']		== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['SecServiceGood']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
	}
	else
	{
		$bChk = $aPrData[$nDefIdx]['VesselPrepGood']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='VesselPrep' id='VesselPrep' type='radio' value='VesselPrepGood' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['CitadelPlanGood']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='CitadelPlan' id='CitadelPlan' type='radio' value='CitadelPlanGood' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['WatchRoutineGood']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='WatchRoutine' id='WatchRoutine' type='radio' value='WatchRoutineGood' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['TrainingGood']		== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Training' id='Training' type='radio' value='TrainingGood' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['SecServiceGood']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='SecService' id='SecService' type='radio' value='SecServiceGood' ". $bChk ."></TD>\n";
	}
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("acceptable", "text_norm", "", 1);
	if ($bReadOnly == true)
	{
		$sImg = $aPrData[$nDefIdx]['VesselPrepAcceptable']	 == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['CitadelPlanAcceptable']	 == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['WatchRoutineAcceptable'] == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['TrainingAcceptable']	 == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['SecServiceAcceptable']	 == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "text_norm", "", 2);
	}
	else
	{
		$bChk = $aPrData[$nDefIdx]['VesselPrepAcceptable']	 == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='VesselPrep' id='VesselPrep' type='radio' value='VesselPrepAcceptable' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['CitadelPlanAcceptable']	 == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='CitadelPlan' id='CitadelPlan' type='radio' value='CitadelPlanAcceptable' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['WatchRoutineAcceptable'] == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='WatchRoutine' id='WatchRoutine' type='radio' value='WatchRoutineAcceptable' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['TrainingAcceptable']	 == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='Training' id='Training' type='radio' value='TrainingAcceptable' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['SecServiceAcceptable']	 == 1 ? " checked='checked' " : "";
		echo "<TD colspan='2'><INPUT name='SecService' id='SecService' type='radio' value='SecServiceAcceptable' ". $bChk ."></TD>\n";
	}
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("poor", "ohne_rahmen text_norm", "", 1);
	if ($bReadOnly == true)
	{
		$sImg = $aPrData[$nDefIdx]['VesselPrepPoor']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "ohne_rahmen text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['CitadelPlanPoor']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "ohne_rahmen text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['WatchRoutinePoor']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "ohne_rahmen text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['TrainingPoor']		== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "ohne_rahmen text_norm", "", 2);
		$sImg = $aPrData[$nDefIdx]['SecServicePoor']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
		HtmlMakeLabel($sImg, "ohne_rahmen text_norm", "", 2);
	}
	else
	{
		$bChk = $aPrData[$nDefIdx]['VesselPrepPoor']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2' class='ohne_rahmen text_norm'><INPUT name='VesselPrep' id='VesselPrep' type='radio' value='VesselPrepPoor' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['CitadelPlanPoor']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2' class='ohne_rahmen text_norm'><INPUT name='CitadelPlan' id='CitadelPlan' type='radio' value='CitadelPlanPoor' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['WatchRoutinePoor']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2' class='ohne_rahmen text_norm'><INPUT name='WatchRoutine' id='WatchRoutine' type='radio' value='WatchRoutinePoor' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['TrainingPoor']		== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2' class='ohne_rahmen text_norm'><INPUT name='Training' id='Training' type='radio' value='TrainingPoor' ". $bChk ."></TD>\n";
		$bChk = $aPrData[$nDefIdx]['SecServicePoor']	== 1 ? " checked='checked' " : "";
		echo "<TD colspan='2' class='ohne_rahmen text_norm'><INPUT name='SecService' id='SecService' type='radio' value='SecServicePoor' ". $bChk ."></TD>\n";
	}
	HtmlTrClose();													// TR schliessen

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 10);					// Leerzeile

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("Remarks:", "ohne_rahmen text_norm", "", 1);
	HtmlMakeInputField("SoAssessmentRemarks", "text", "text_norm width_600px", $aPrData[$nDefIdx]['SoAssessmentRemarks'], $bReadOnly, "", "", "", ($nAnzTabs - 2), "class='ohne_rahmen'");
	HtmlMakeInputField("ID", "hidden", "", $aPrData[$nDefIdx]['ID'], true, "", "", "", 1);
	HtmlMakeInputField("ContractRefID", "hidden", "", $nContractRefId, true, "", "", "", 1);
	HtmlTrClose();													// TR schliessen

	HtmlSubTableEnd();
} // PostAssessmentSo()


//---------------------------------------------------------------------------
//- Name		:	DeletePostReport										-
//- Descript	:	Post Reports loeschen									-
//- Args		:	(array)	 $aPostData			- Post Daten				-
//-					(int)	 $nDsnr				- Datensatz Nr				-
//-					(int)	 $nContractRefId	- Contract Ref ID			-
//- Ret-Values	:	(string) $sMsg				- Fehlertext				-
//- created		:	24.03.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function DeletePostReport($aPostData, $nDsnr, $nContractRefId)
{
	$sSqlPr = null;
 global $bSqlExecAUS;
	$sMsg = "";

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");

	$sSql = "UPDATE ContractPostReports SET PrActive = 0 WHERE ID = ". $nDsnr ." AND ContractRefID = ". $nContractRefId .";";
	//ProtocN("ContractPostReports: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("ContractPostReports: Problems occurred when saving", $sSqlPr, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "ContractPostReports - DeletePostReport: Problems occurred when saving<br>";
		}
	}
	else
		ProtocN("ContractPostReports: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // DeletePostReport()


//---------------------------------------------------------------------------
//- Name		:	GetPostReportDaten										-
//- Descript	:	Post Report Daten aus DB lesen							-
//- Args		:	(int)	 $nContractRefId		- Contract Ref ID		-
//-					(string) $sType				- Datentyp					-
//- Ret-Values	:	(array) $aMfData			- array mit Mission F. Daten-
//- created		:	24.03.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetPostReportDaten($nContractRefId, $sType)
{
	$sSql = "	SELECT		cpr.ID
							, cpr.". $sType ."
							, cpr.PrActive
				FROM		ContractPostReports		AS	cpr
				WHERE		cpr.ContractRefID = ". $nContractRefId ."
							AND cpr.". $sType ." IS NOT NULL
							AND cpr.PrActive = 1
			;";
	//ProtocN("ContractPostReports: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aMfData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aMfData;	
} // GetPostReportDaten()


//---------------------------------------------------------------------------
//- Name		:	GetPostReportAssessmentDaten							-
//- Descript	:	Post Report Assessment Daten aus DB lesen				-
//- Args		:	(int)	$nContractRefId		- Contract Ref ID			-
//- Ret-Values	:	(array) $aMfData			- array mit Mission F. Daten-
//- created		:	 2.04.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetPostReportAssessmentDaten($nContractRefId)
{
	$sSql = "	SELECT		cpr.*
							, cpr.PrActive
				FROM		ContractPostReports		AS	cpr
				WHERE		cpr.ContractRefID = ". $nContractRefId ."
							AND cpr.PrActive = 1
				LIMIT		1
			;";
	//ProtocN("ContractPostReports: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aMfData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aMfData;	
} // GetPostReportAssessmentDaten()


//---------------------------------------------------------------------------
//- Name		:	SaveContractPostReport									-
//- Descript	:	Post Report Daten speichern								-
//- Args		:	(array)  $aPostData			- POST Daten				-
//-					(int)	 $nContractRefId	- Contract Ref Id			-
//- Ret-Values	:	(string) $sMsg				- Message bei Fehler		-
//- created		:	24.03.2014 - B. Fischer									-
//- change		:	22.04.2014 - B. Fischer									-
//-						- Cooperation, Implementation, Accomodation +		-
//-							Communication fuer Speichern Assessment PMSC	-
//-							zugefuegt										-
//-					 6.05.2014 - B. Fischer									-
//-						- DB Assessmentbezeichnungen geaendert				-
//-					24.09.2014 - B. Fischer									-
//-						- Accessment Datum mit speichern					-
//---------------------------------------------------------------------------

function SaveAssessment($aPostData, $nContractRefId, $sRoleID)
{
	$sSqlPr = null;
 global $bSqlExecAUS;
	$sMsg	= "";

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
		ProtocN("ContractPostReports: sRoleID", $sRoleID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		DebugArray($aPostData, "PostData");
	}

	$sId					= SecureInput($aPostData['ID']);
	$sContractRefID			= SecureInput($aPostData['ContractRefID']);

	$sSoAssessmentRemarks	= SecureInput($aPostData['SoAssessmentRemarks']);

	$sVesselPrepExcellent		= isset($aPostData['VesselPrep']) && $aPostData['VesselPrep'] == "VesselPrepExcellent"	? 1 : 0;
	$sVesselPrepGood 			= isset($aPostData['VesselPrep']) && $aPostData['VesselPrep'] == "VesselPrepGood" 		? 1 : 0;
	$sVesselPrepAcceptable		= isset($aPostData['VesselPrep']) && $aPostData['VesselPrep'] == "VesselPrepAcceptable"	? 1 : 0;
	$sVesselPrepPoor			= isset($aPostData['VesselPrep']) && $aPostData['VesselPrep'] == "VesselPrepPoor"		? 1 : 0;

	$sCitadelPlanExcellent		= isset($aPostData['CitadelPlan']) && $aPostData['CitadelPlan'] == "CitadelPlanExcellent"	? 1 : 0;
	$sCitadelPlanGood 			= isset($aPostData['CitadelPlan']) && $aPostData['CitadelPlan'] == "CitadelPlanGood" 		? 1 : 0;
	$sCitadelPlanAcceptable		= isset($aPostData['CitadelPlan']) && $aPostData['CitadelPlan'] == "CitadelPlanAcceptable" 	? 1 : 0;
	$sCitadelPlanPoor			= isset($aPostData['CitadelPlan']) && $aPostData['CitadelPlan'] == "CitadelPlanPoor" 		? 1 : 0;

	$sWatchRoutineExcellent		= isset($aPostData['WatchRoutine']) && $aPostData['WatchRoutine'] == "WatchRoutineExcellent" 	? 1 : 0;
	$sWatchRoutineGood 			= isset($aPostData['WatchRoutine']) && $aPostData['WatchRoutine'] == "WatchRoutineGood" 		? 1 : 0;
	$sWatchRoutineAcceptable	= isset($aPostData['WatchRoutine']) && $aPostData['WatchRoutine'] == "WatchRoutineAcceptable"	? 1 : 0;
	$sWatchRoutinePoor			= isset($aPostData['WatchRoutine']) && $aPostData['WatchRoutine'] == "WatchRoutinePoor" 		? 1 : 0;

	$sTrainingExcellent			= isset($aPostData['Training']) && $aPostData['Training'] == "TrainingExcellent" 	? 1 : 0;
	$sTrainingGood 				= isset($aPostData['Training']) && $aPostData['Training'] == "TrainingGood" 		? 1 : 0;
	$sTrainingAcceptable		= isset($aPostData['Training']) && $aPostData['Training'] == "TrainingAcceptable" 	? 1 : 0;
	$sTrainingPoor				= isset($aPostData['Training']) && $aPostData['Training'] == "TrainingPoor" 		? 1 : 0;

	$sSecServiceExcellent		= isset($aPostData['SecService']) && $aPostData['SecService'] == "SecServiceExcellent" 	? 1 : 0;
	$sSecServiceGood 			= isset($aPostData['SecService']) && $aPostData['SecService'] == "SecServiceGood" 		? 1 : 0;
	$sSecServiceAcceptable		= isset($aPostData['SecService']) && $aPostData['SecService'] == "SecServiceAcceptable" ? 1 : 0;
	$sSecServicePoor			= isset($aPostData['SecService']) && $aPostData['SecService'] == "SecServicePoor" 		? 1 : 0;


	$sPmscAssessmentRemarks	= SecureInput($aPostData['PmscAssessmentRemarks']);

	$sCooperationExcellent		= isset($aPostData['Cooperation']) && $aPostData['Cooperation'] == "CooperationExcellent"	? 1 : 0;
	$sCooperationGood 			= isset($aPostData['Cooperation']) && $aPostData['Cooperation'] == "CooperationGood" 		? 1 : 0;
	$sCooperationAcceptable		= isset($aPostData['Cooperation']) && $aPostData['Cooperation'] == "CooperationAcceptable"	? 1 : 0;
	$sCooperationPoor			= isset($aPostData['Cooperation']) && $aPostData['Cooperation'] == "CooperationPoor"		? 1 : 0;

	$sImplementationExcellent	= isset($aPostData['Implementation']) && $aPostData['Implementation'] == "ImplementationExcellent" 	? 1 : 0;
	$sImplementationGood 		= isset($aPostData['Implementation']) && $aPostData['Implementation'] == "ImplementationGood" 		? 1 : 0;
	$sImplementationAcceptable	= isset($aPostData['Implementation']) && $aPostData['Implementation'] == "ImplementationAcceptable" ? 1 : 0;
	$sImplementationPoor		= isset($aPostData['Implementation']) && $aPostData['Implementation'] == "ImplementationPoor" 		? 1 : 0;

	$sAccomodationExcellent		= isset($aPostData['Accomodation']) && $aPostData['Accomodation'] == "AccomodationExcellent" 	? 1 : 0;
	$sAccomodationGood 			= isset($aPostData['Accomodation']) && $aPostData['Accomodation'] == "AccomodationGood" 		? 1 : 0;
	$sAccomodationAcceptable	= isset($aPostData['Accomodation']) && $aPostData['Accomodation'] == "AccomodationAcceptable" 	? 1 : 0;
	$sAccomodationPoor			= isset($aPostData['Accomodation']) && $aPostData['Accomodation'] == "AccomodationPoor" 		? 1 : 0;

	$sCommunicationExcellent	= isset($aPostData['Communication']) && $aPostData['Communication'] == "CommunicationExcellent" 	? 1 : 0;
	$sCommunicationGood 		= isset($aPostData['Communication']) && $aPostData['Communication'] == "CommunicationGood"			? 1 : 0;
	$sCommunicationAcceptable	= isset($aPostData['Communication']) && $aPostData['Communication'] == "CommunicationAcceptable"	? 1 : 0;
	$sCommunicationPoor			= isset($aPostData['Communication']) && $aPostData['Communication'] == "CommunicationPoor" 			? 1 : 0;

	if ($sId == "")													// Insert
	{
		if ($sRoleID == CLIENT_REEDER)
		{
			$sSqlPr = "INSERT INTO ContractPostReports
									(
										ContractRefID
										, VesselPrepExcellent
										, VesselPrepGood
										, VesselPrepAcceptable
										, VesselPrepPoor
										, CitadelPlanExcellent
										, CitadelPlanGood
										, CitadelPlanAcceptable
										, CitadelPlanPoor
										, WatchRoutineExcellent
										, WatchRoutineGood
										, WatchRoutineAcceptable
										, WatchRoutinePoor
										, TrainingExcellent
										, TrainingGood
										, TrainingAcceptable
										, TrainingPoor
										, SecServiceExcellent
										, SecServiceGood
										, SecServiceAcceptable
										, SecServicePoor
										, SoAssessmentRemarks
										, AssessmentDate
										)
								VALUES
									(
										". $sContractRefID ."
										, ". $sVesselPrepExcellent ."
										, ". $sVesselPrepGood ."
										, ". $sVesselPrepAcceptable ."
										, ". $sVesselPrepPoor ."
										, ". $sCitadelPlanExcellent ."
										, ". $sCitadelPlanGood ."
										, ". $sCitadelPlanAcceptable ."
										, ". $sCitadelPlanPoor ."
										, ". $sWatchRoutineExcellent ."
										, ". $sWatchRoutineGood ."
										, ". $sWatchRoutineAcceptable ."
										, ". $sWatchRoutinePoor ."
										, ". $sTrainingExcellent ."
										, ". $sTrainingGood ."
										, ". $sTrainingAcceptable ."
										, ". $sTrainingPoor ."
										, ". $sSecServiceExcellent ."
										, ". $sSecServiceGood ."
										, ". $sSecServiceAcceptable ."
										, ". $sSecServicePoor ."
										, '". $sSoAssessmentRemarks ."'
										, CURRENT_TIMESTAMP
									)
					;";
		}
		elseif ($sRoleID == CLIENT_PMSC)
		{
			$sSqlPr = "INSERT INTO ContractPostReports
									(
										ContractRefID
										, CooperationExcellent
										, CooperationGood
										, CooperationAcceptable
										, CooperationPoor
										, ImplementationExcellent
										, ImplementationGood
										, ImplementationAcceptable
										, ImplementationPoor
										, AccomodationExcellent
										, AccomodationGood
										, AccomodationAcceptable
										, AccomodationPoor
										, CommunicationExcellent
										, CommunicationGood
										, CommunicationAcceptable
										, CommunicationPoor
										, PmscAssessmentRemarks
										)
								VALUES
									(
										". $sContractRefID ."
										, ". $sCooperationExcellent ."
										, ". $sCooperationGood ."
										, ". $sCooperationAcceptable ."
										, ". $sCooperationPoor ."
										, ". $sImplementationExcellent ."
										, ". $sImplementationGood ."
										, ". $sImplementationAcceptable ."
										, ". $sImplementationPoor ."
										, ". $sAccomodationExcellent ."
										, ". $sAccomodationGood ."
										, ". $sAccomodationAcceptable ."
										, ". $sAccomodationPoor ."
										, ". $sCommunicationExcellent ."
										, ". $sCommunicationGood ."
										, ". $sCommunicationAcceptable ."
										, ". $sCommunicationPoor ."
										, '". $sPmscAssessmentRemarks ."'
									)
					;";
		}
	}
	else															// Update
	{
		if ($sRoleID == CLIENT_REEDER)
		{
			$sSqlPr = "	UPDATE 	ContractPostReports
						SET				VesselPrepExcellent			= ". $sVesselPrepExcellent ."
										, VesselPrepGood			= ". $sVesselPrepGood ."    
										, VesselPrepAcceptable		= ". $sVesselPrepAcceptable ."    
										, VesselPrepPoor			= ". $sVesselPrepPoor ."
										, CitadelPlanExcellent		= ". $sCitadelPlanExcellent ."
										, CitadelPlanGood			= ". $sCitadelPlanGood ."    
										, CitadelPlanAcceptable		= ". $sCitadelPlanAcceptable ."    
										, CitadelPlanPoor			= ". $sCitadelPlanPoor ."
										, WatchRoutineExcellent		= ". $sWatchRoutineExcellent ."  
										, WatchRoutineGood			= ". $sWatchRoutineGood ."      
										, WatchRoutineAcceptable	= ". $sWatchRoutineAcceptable ."      
										, WatchRoutinePoor			= ". $sWatchRoutinePoor ."  
										, TrainingExcellent			= ". $sTrainingExcellent ."        
										, TrainingGood				= ". $sTrainingGood ."            
										, TrainingAcceptable		= ". $sTrainingAcceptable ."            
										, TrainingPoor				= ". $sTrainingPoor ."        
										, SecServiceExcellent		= ". $sSecServiceExcellent ."        
										, SecServiceGood			= ". $sSecServiceGood ."            
										, SecServiceAcceptable		= ". $sSecServiceAcceptable ."            
										, SecServicePoor			= ". $sSecServicePoor ."        
										, SoAssessmentRemarks		= '". $sSoAssessmentRemarks ."' 
					WHERE	ID = ". $sId ."
				;";
		}
		elseif ($sRoleID == CLIENT_PMSC)
		{
			$sSqlPr = "	UPDATE 	ContractPostReports
						SET				CooperationExcellent		= ". $sCooperationExcellent ."
										, CooperationGood			= ". $sCooperationGood ."    
										, CooperationAcceptable		= ". $sCooperationAcceptable ."    
										, CooperationPoor			= ". $sCooperationPoor ."
										, ImplementationExcellent	= ". $sImplementationExcellent ."
										, ImplementationGood		= ". $sImplementationGood ."    
										, ImplementationAcceptable	= ". $sImplementationAcceptable ."    
										, ImplementationPoor		= ". $sImplementationPoor ."
										, AccomodationExcellent		= ". $sAccomodationExcellent ."  
										, AccomodationGood			= ". $sAccomodationGood ."      
										, AccomodationAcceptable	= ". $sAccomodationAcceptable ."      
										, AccomodationPoor			= ". $sAccomodationPoor ."  
										, CommunicationExcellent	= ". $sCommunicationExcellent ."        
										, CommunicationGood			= ". $sCommunicationGood ."            
										, CommunicationAcceptable	= ". $sCommunicationAcceptable ."            
										, CommunicationPoor			= ". $sCommunicationPoor ."        
										, PmscAssessmentRemarks		= '". $sPmscAssessmentRemarks ."' 
					WHERE	ID = ". $sId ."
				;";
		}
	}
	//ProtocN("ContractPostReports: sSqlPr", $sSqlPr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSqlPr);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("ContractPostReports: Problems occurred when saving Post Reports", $sSqlPr, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "ContractPostReports: Problems occurred when saving Post Reports.<br>";
		}
	}
	else
		ProtocN("ContractPostReports: sSqlPr", $sSqlPr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // SaveAssessment()



?>