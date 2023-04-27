<?php

//---------------------------------------------------------------------------
//- Name	:	MyPcasp.php													-
//- Descript:	PCASP Stammdaten Verwaltung									-
//- created	:	30.08.2013 - B. Fischer										-
//- change	:	 2.09.2013 - B. Fischer										-
//-					- PcaspStammSave()		zugefuegt						-
//-					- PcaspListenOut()		zugefuegt						-
//-					- SetDropdownBox()		zugefuegt						-
//-				 3.09.2013 - B. Fischer										-
//-					- SetDropdownBox()		geaendert						-
//-					- JS:funOpenUpload()	zugefuegt						-
//-				 4.09.2013 - B. Fischer										-
//-					- $nPmscId zugefuegt									-
//-					- JS:PmscSelect()		zugefuegt						-
//-					- PcaspListenOut()		geaendert						-
//-					- PcaspStammSave()		geaendert						-
//-					- SelectPMSC()			zugefuegt						-
//-				 1.10.2013 - B. Fischer										-
//-					- ShowStructure()		geaendert						-
//-				18.12.2013 - B. Fischer										-
//-					- ShowStructure()				geaendert				-
//-					- GetInputStructur()			geaendert				-
//-					- JS:OpenWindowShowFile()		geaendert				-
//-				19.12.2013 - B. Fischer										-
//-					- PcaspStammSave()				geaendert				-
//-					- GetPcaspFiles()				zugefuegt				-
//-					- $nBack2Report zugefuegt								-
//-				31.01.2014 - B. Fischer										-
//-					- ShowStructure()				geaendert				-
//-					- JS:OpenWindowShowFile()		geaendert				-
//-						Anzeige von Dokumenten und Bildern getrennt			-
//-							Bilder werden mit ShowPic.php proportional		-
//-							dargestellt										-
//-				 3.02.2014 - B. Fischer										-
//-					- PcaspListenOut()				geaendert				-
//-				 4.02.2014 - B. Fischer										-
//-					- GetInputStructur()			geaendert				-
//-					- PcaspStammOut()				geaendert				-
//-					- ShowStructure()				geaendert				-
//-				 5.02.2014 - B. Fischer										-
//-					- MyPcasp JS File angelegt und Funktionen dahin verschob-
//-					- PcaspStammOut()				geaendert				-
//-					- PcaspStammSave()				geaendert				-
//-					- GetMaxVaccinationKey()		zugefuegt				-
//-					- GetPcaspVaccinationDetails()	zugefuegt				-
//-				 6.02.2014 - B. Fischer										-
//-					- PcaspStammOut()				geaendert				-
//-					- GetInputStructur()			geaendert				-
//-					- GetMaxVisaKey()				zugefuegt				-
//-					- GetPcaspVisaDetails()			zugefuegt				-
//-					- PcaspStammSave()				geaendert				-
//-					- GetPcaspQualificationDetails()	zugefuegt			-
//-					- GetMaxQualificationKey()		zugefuegt				-
//-				10.02.2014 - B. Fischer										-
//-					- PcaspDelete()					zugefuegt				-
//-					- JS:DeleteEntry()				zugefuegt				-
//-					- PcaspStammSave()				geaendert				-
//-				18.02.2014 - B. Fischer										-
//-					- $nContrMissionF + $nContractId zugefuegt				-
//-						Selektion PCASP aus Contract (Mission Folder)		-
//-					- PcaspListenOut()				geaendert				-
//-				26.02.2014 - B. Fischer										-
//-					- GetPcaspStammdaten() -> LIB							-
//-					- GetPcaspVisaDetails() -> LIB							-
//-					- GetPcaspVaccinationDetails() -> LIB					-
//-				 6.03.2014 - B. Fischer										-
//-					- PcaspStammSave()						geaendert		-
//-				 7.03.2014 - B. Fischer										-
//-					- PcaspStammOut()						geaendert		-
//-					- GetInputStructur()					geaendert		-
//-					- PcaspStammSave()						geaendert		-
//-				30.04.2014 - B. Fischer										-
//-					- Rueckgabewert von PcaspStammSave() von $sMsg nach		-
//-						$aMsg geaendert. Dadurch verbleiben wir bei einer	-
//-						Neuanlage auf dem gerade erfassten PCASP			-
//-				 6.05.2014 - B. Fischer										-
//-					- PcaspStammOut()						geaendert		-
//-					- GetInputStructur()					geaendert		-
//-					- GetMaxSmbKey()						zugefuegt		-
//-					- PcaspStammSave()						geaendert		-
//-				15.05.2014 - B. Fischer										-
//-					- PcaspStammOut()						geaendert		-
//-				 2.06.2014 - B. Fischer										-
//-					- ShowStructure()						geaendert		-
//-				14.06.2014 - B. Fischer										-
//-					- GetInputStructur()					geaendert		-
//-				23.06.2014 - B. Fischer										-
//-					- PcaspStammOut()						geaendert		-
//-					- GetInputStructur()					geaendert		-
//-				24.06.2014 - B. Fischer										-
//-					- PcaspListenOut()						geaendert		-
//-				19.08.2014 - B. Fischer										-
//-					- GetMaxVisaKey()						geaendert		-
//-					- GetInputStructur()					geaendert		-
//-					- PcaspStammSave()						geaendert		-
//-					- PcaspStammOut()						geaendert		-
//-				20.08.2014 - B. Fischer										-
//-					- PcaspListenOut()						geaendert		-
//-					- SelectPcaspPass()						zugefuegt		-
//-				22.08.2014 - B. Fischer										-
//-					- PcaspDelete()							geaendert		-
//-					- GetMaxSmCardKey()						zugefuegt		-
//-					- PcaspStammOut()						geaendert		-
//-					- PcaspStammSave()						geaendert		-
//-				25.08.2014 - B. Fischer										-
//-					- PcaspStammSave()						geaendert		-
//-				27.08.2014 - B. Fischer										-
//-					- JS:SetS10Aktiv()						zugefuegt		-
//-					- $bS10 zugefuegt										-
//-					- PcaspStammOut()						geaendert		-
//-					- PcaspStammSave()						geaendert		-
//-				 3.09.2014 - B. Fischer										-
//-					- PcaspStammOut()						geaendert		-
//-					- PcaspStammSave()						geaendert		-
//-				 9.09.2014 - B. Fischer										-
//-					- PcaspStammSave()						geaendert		-
//-					- Messagebox bei Delete eingebunden						-
//-				24.09.2014 - B. Fischer										-
//-					- GetInputStructur()					geaendert		-
//-					- PcaspStammSave()						geaendert		-
//-				29.09.2014 - B. Fischer										-
//-					- JS:SetS10Aktiv()						geloescht		-
//-					- JS:FlagReqView()						zugefuegt		-
//-					- JS:SetFlagstateAktiv()				zugefuegt		-
//-					- GetFlagstateReq()						zugefuegt		-
//-					- GetQualiTypStamm()					zugefuegt		-
//-					- SwitchFlagAktiv()						zugefuegt		-
//-					- PcaspStammOut()						geaendert		-
//-					- PcaspStammSave()						geaendert		-
//-				30.09.2014 - B. Fischer										-
//-					- GetInputStructur()					geaendert		-
//-					- JS:AddRow() geaendert (Typ Lang zugefuegt)			-
//-					- JS:CreatePcaspInputField() geaendert (Lang zugefuegt)	-
//-					- PcaspStammOut()						geaendert		-
//-					- GetMaxLangKey()						zugefuegt		-
//-					- PcaspStammSave()						geaendert		-
//-				01.10.2014 - B. Fischer										-
//-					- GetFlagstateReq()						geaendert		-
//-					- SwitchFlagApproved()					zugefuegt		-
//-					- JS:SetFlagstateApproved()				zugefuegt		-
//-					- PcaspStammOut()						geaendert		-
//-					- GetQualiTypStamm() -> LIB								-
//-				07.10.2014 - B. Fischer										-
//-					- SetFlagBoxStatus()					zugefuegt		-
//-					- $nViewFlagTyp + $nViewFlagBox	zugefuegt				-
//-				08.10.2014 - B. Fischer										-
//-					- PcaspStammOut()						geaendert		-
//-					- ShowStructure()						geaendert		-
//-				 9.10.2014 - B. Fischer										-
//-					- PcaspStammOut()						geaendert		-
//-					- ShowStructure()						geaendert		-
//-					- GetInputStructur()					geaendert		-
//-				16.10.2014 - B. Fischer										-
//-					- PcaspStammSave()						geaendert		-
//-				 7.11.2014 - B. Fischer										-
//-					- PcaspStammSave()						geaendert		-
//-					- GetInputStructur()					geaendert		-
//-					- PcaspStammOut()						geaendert		-
//-				14.11.2014 - B. Fischer										-
//-					- PcaspStammOut()						geaendert		-
//-					- PcaspListenOut()						geaendert		-
//-					- SelectPMSC()							geaendert		-
//-					- SelectPcaspAktivFilter()				zugefuegt		-
//-					- DeaktivatePcasp()						zugefuegt		-
//-				 3.12.2014 - B. Fischer										-
//-					- JS:funOpenUpload() geaendert nQualiTypId zugefuegt	-
//-					- PcaspStammOut()						geaendert		-
//-					- PcaspStammSave()						geaendert		-
//-				 8.01.2015 - B. Fischer										-
//-					- ShowStructure()						geaendert		-
//-																			-
//-				13.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				16.01.2015 - B. Fischer										-
//-					- PcaspListenOut()						geaendert		-
//-				 4.02.2015 - B. Fischer										-
//-					- $sChM zugefuegt (Edit Modus beibehalten beim			-
//-						oeffnen + schliessen der Quali Boxen				-
//-				 5.08.2015 - B. Fischer										-
//-					- IsPcaspIntQualiApproved()				zugefuegt		-
//-					- PcaspListenOut()						geaendert		-
//-				 8.10.2015 - B. Fischer										-
//-					- GetFlagstateReq() -> LIB								-
//-				30.10.2015 - B. Fischer										-
//-					- PcaspStammOut()						geaendert		-
//-					- ShowStructure()						geaendert		-
//-				 5.11.2015 - B. Fischer										-
//-					- $aStatusOption  Expired zugefuegt						-
//-					- PcaspListenOut()						geaendert		-
//-					- SetDropdownBox()						geaendert		-
//-				10.11.2015 - B. Fischer										-
//-					- PcaspListenOut()						geaendert		-
//-				19.01.2018 - B. Fischer										-
//-					- MyGetDepotPmscId()					zugefuegt		-
//-					- PcaspStammOut()						geaendert		-
//-					- PcaspListenOut()						geaendert		-
//-				22.01.2018 - B. Fischer										-
//-					- PcaspListenOut()						geaendert		-
//-				 6.02.2018 - B. Fischer										-
//-					- PcaspStammSave()						geaendert		-
//-					- MyGetPcaspStatus()					zugefuegt		-
//-					- SetDropdownBox()						geaendert		-
//-				 7.02.2018 - B. Fischer										-
//-					- PcaspStammSave()						geaendert		-
//-					- PcaspStammOut()						geaendert		-
//-				16.04.2019 - B. Fischer										-
//-					- PcaspStammSave()						geaendert		-
//-				12.11.2019 - B. Fischer										-
//-					- PcaspStammSave()						geaendert		-
//-					- PcaspListenOut()						geaendert		-
//-				 8.01.2020 - B. Fischer										-
//-					- PcaspStammSave()						geaendert		-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
PcaspListenOut();
PcaspStammOut();
DeaktivatePcasp();
GetInputStructur();
GetMaxLangKey();
GetMaxQualificationKey();
GetMaxSmbKey();
GetMaxSmCardKey();
GetMaxVaccinationKey();
GetMaxVisaKey();
MyGetDepotPmscId();
MyGetPcaspStatus();
GetPcaspFiles();
IsPcaspIntQualiApproved();
NewInputLine();
PcaspDelete();
PcaspStammSave();
SelectPcaspAktivFilter();
SelectPcaspPass();
SelectPMSC();
SetDropdownBox();
SetFlagBoxStatus();
ShowStructure();
SwitchFlagAktiv();
SwitchFlagApproved();
*/

require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');									// Lib Funktionen
require_once ('lib/email.php');										// Lib Funktionen

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

// ShowGET();
// ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "PcaspStamm";									// Name HTML Funktion
$sJSFileName		= "MyPcasp";									// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "PcaspStamm";									// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sDsId				= $_GET['key'];									// Datensatznummer
$sTitle				= "PCASP";										// Fenstertitel
$nDefIdx			= 1;											// Default Index
$nPmscId			= 0;											// Default Pmsc Id 
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$sChMode			= "";
$aTmpArg 			= [];										// Body Args
$aStatusOption 		= ["pending", "positive", "concerns", "negative", "expired"];
$nAktivFilter		= 1;


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- Userdaten festhalten
//---
$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);				// Userdaten in Array ablegen
$sRoleID	= $_SESSION['Role'];									// Role ID merken

if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '') 
	$nPmscId = $aUserData[$nDefIdx]['fk_company'];


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['key']) 	&& $_GET['key']		!= "" ? $sDsId			= $_GET['key'] 	: $sDsId 		= 0;
isset($_GET['p']) 		&& $_GET['p']		!= "" ? $nPmscId		= $_GET['p'] 	: "";
isset($_GET['CRep'])	&& $_GET['CRep'] 	!= "" ? $nBack2Report	= $_GET['CRep']	: $nBack2Report = "0";
isset($_GET['cmf'])		&& $_GET['cmf'] 	!= "" ? $nContrMissionF	= $_GET['cmf']	: $nContrMissionF = 0;
isset($_GET['bl'])		&& $_GET['bl'] 		!= "" ? $sBlock			= $_GET['bl']	: $sBlock 		= "";
isset($_GET['EId'])		&& $_GET['EId'] 	!= "" ? $nEntryId		= $_GET['EId']	: $nEntryId 	= "0";
isset($_GET['c'])		&& $_GET['c'] 		!= "" ? $nContractId	= $_GET['c']	: $nContractId 	= 0;
isset($_GET['a'])		&& $_GET['a'] 		!= "" ? $nAnzPcasp		= $_GET['a']	: $nAnzPcasp 	= 3;
isset($_GET['vft'])		&& $_GET['vft'] 	!= "" ? $nViewFlagTyp	= $_GET['vft']	: $nViewFlagTyp = 0; //$nViewFlagTyp = "";
isset($_GET['vfb'])		&& $_GET['vfb'] 	!= "" ? $nViewFlagBox	= $_GET['vfb']	: $nViewFlagBox = 0;
isset($_GET['Typ'])		&& $_GET['Typ'] 	!= "" ? $nFlagTyp		= $_GET['Typ']	: $nFlagTyp 	= -1;
isset($_GET['bk'])		&& $_GET['bk'] 		!= "" ? $nBackFromUpl	= $_GET['bk']	: $nBackFromUpl = 0;
isset($_GET['chm'])		&& $_GET['chm'] 	!= "" ? $sChM			= $_GET['chm']	: $sChM 		= "";
isset($_GET['stid'])	&& $_GET['stid'] 	!= "" ? $nStammPmscId	= $_GET['stid']	: $nStammPmscId = 0; 

isset($_GET['S10'])		&& $_GET['S10'] 	== "1" ? $bS10			= true	: $bS10 = false;
isset($_GET['FS'])		&& $_GET['FS'] 		== "1" ? $bFS			= true	: $bFS  = false;

isset($_POST['p']) 			 && $_POST['p']				!= "" ? $nPmscId		= SecureInput($_POST['p']) 				: "";
isset($_POST['AktivFilter']) && $_POST['AktivFilter']	!= "" ? $nAktivFilter	= SecureInput($_POST['AktivFilter']) 	: "";


// ProtocN("MyPcasp: nViewFlagBox", $nViewFlagBox, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("MyPcasp: nStammPmscId", $nStammPmscId, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("MyPcasp: nPmscId", $nPmscId, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

if ($nBackFromUpl == 0)
{
	if ($sDsId == 0)
		SetFlagBoxStatus(0, 0);
	else
		SetFlagBoxStatus($nViewFlagTyp, $nViewFlagBox);
}
//DebugArray($_SESSION, "MyPcasp - ". __FUNCTION__ ." - ". __LINE__ ." - SESSION", DEBUG_LOGFILE);	// Debugausgabe des Arrays

$nContrMissionF == 1 ? $nBack2Report = 1 : "";
$aTmpArg['Back2Report']		= $nBack2Report;
$aTmpArg['MissionFolder']	= $nContrMissionF;
$aTmpArg['StammPmscId']		= $nStammPmscId;

$_SESSION[$sName] = "B=". $nMenuID ."";

if ($sMode == "swapp")
{
	$aMsg = SwitchFlagApproved($bFS, $nFlagTyp, $sDsId, $sRoleID);
	$sMsg = $aMsg['Text'];
	$sMode = "save";
	$sChMode = "edit";
}

if ($sMode == "swsave")
{
	$aMsg = SwitchFlagAktiv($bFS, $nFlagTyp, $sDsId, $sRoleID);
	$sMsg = $aMsg['Text'];
	$sMode = "save";
	$sChMode = "edit";
}

if (($sMode == "save") &&
	($sMsg == ""))
{

	$aMsg = PcaspStammSave($sDsId, $sRoleID, $_POST, $nFlagTyp);
	$sMsg = $aMsg['Text'];

//	ProtocN("MyPcasp: bFS", $bFS, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//	ProtocN("MyPcasp: nViewFlagTyp", $nViewFlagTyp, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//	ProtocN("MyPcasp: sChM", $sChM, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if (($sChMode == "edit") ||
		($sChM == "edit"))
		$sMode = "edit";
	else
		$sDsId = $aMsg['NewId'];

//	$sMode = "";
}	

if ($sMode == "delete")
	$sMsg = PcaspDelete($sDsId, $_POST, $sBlock, $nEntryId);	

if ($sMode == "rem")
{
	isset($_GET['wy'])	&& $_GET['wy'] 	!= "" ? $nWay	= $_GET['wy']	: "";
	$sMsg = DeaktivatePcasp($sDsId, $nWay, $_POST);
	$sDsId = 0;
}	


//---
//- JavaScript
//---
$sJs =  "

			var nVacLine   = 0;
			var nVacIdx    = 0;
			var nVisaLine  = 0;
			var nVisaIdx   = 0;
			var nVisa2Line = 0;
			var nVisa2Idx  = 0;
			var nQualiLine = 0;
			var nQualiIdx  = 0;
			var nLanguageZeilen = 0;
			var nLangIdx  = 0;
			var nMfLine    = parseInt(". $nAnzPcasp .");
			var nMfIdx     = parseInt(". ($nAnzPcasp - 1) .");


			function DeleteEntry(sBlock, nEntryId)
			{
				//alert('DeleteEntry: sBlock=('+sBlock+'), nEntryId=('+nEntryId+')');
				var messagebox = 'Are you sure you want to delete this entry?';
				if (confirm(messagebox) == false)
					return;

				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode=delete&bl='+sBlock+'&EId='+nEntryId+'&key=". $sDsId ."&p=". $nPmscId ."&CRep=". $nBack2Report ."'; 
				document.data.submit();
			} // DeleteEntry()


			function funPcasp(mode, nDsId, nFlag)	
			{
				//alert('funPcasp. mode=('+mode+'), nDsId=('+nDsId+'), nFlag=('+nFlag+')');

				switch (mode) 
				{
					case 'Back':
						//RefreshOpener() // das wird bereits beim Speichern gemacht
						if (nDsId > 0)
							self.location='". $sOriginalFile ."?". $_SESSION[$sName] ."&p=". $nPmscId ."';
						else
							self.location='Menu.php';
						break;

					case 'cancel':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&key='+nDsId+'&p=". $nPmscId ."&CRep=". $nBack2Report ."&vft=". $nViewFlagTyp ."&vfb=". $nViewFlagBox ."'; 
						document.data.submit();
						break;

					case 'Close':
						window.close();								// Fenster schliessen
						break;

					case 'delete':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&key='+nDsId+'&mode=rem&wy='+nFlag+''; 
						document.data.submit();
						break;

					case 'edit':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&key=". $sDsId ."&p=". $nPmscId ."&CRep=". $nBack2Report ."&vft=". $nViewFlagTyp ."&vfb=". $nViewFlagBox ."&mode=edit&stid='+nFlag+'';
						document.data.submit();
						break;

					case 'new':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&vft=". $nViewFlagTyp ."&vfb=". $nViewFlagBox ."&key=0&mode=new&stid='+nFlag+'';
						document.data.submit();
						break;

					case 'save':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&key=". $sDsId ."&p=". $nPmscId ."&CRep=". $nBack2Report ."&vft=". $nViewFlagTyp ."&vfb=". $nViewFlagBox ."&stid='+nFlag+''; 
						document.data.submit();
						break;

					case 'view':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&key='+nDsId+'&p=". $nPmscId ."&CRep=". $nBack2Report ."&stid='+nFlag+''; 
						document.data.submit();
						break;
				} // switch
			} // funClientDetails()


			function funOpenUpload(nMenuId, sFileKat, nKey, sOriginalfile, nPcaspId, nQualiTypId) 
			{
				//alert('funOpenUpload. nMenuId=('+nMenuId+'), sFileKat=('+sFileKat+'), nKey=('+nKey+'), sOriginalfile=('+sOriginalfile+'), nPcaspId=('+nPcaspId+'), nQualiTypId=('+nQualiTypId+')');
				return window.open('SimpleUpload.php?B='+nMenuId+'&lst='+sOriginalfile+'&filekat='+sFileKat+'&key='+nKey+'&client=". $nPmscId ."&pc='+nPcaspId+'&qt='+nQualiTypId+'&t=PCASP', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=300');
			} // funOpenUpload()


		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $sDsId, "", "", "", $sBodyJSFileName, 100, $aTmpArg);


if (($sDsId > 0) || 
	($sMode == "new") ||
	($sMode == "save"))
{
	PcaspStammOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nPmscId, $sRoleID, $sMode, $sDsId, $nViewFlagTyp, $nViewFlagBox, $aStatusOption, $nBack2Report, $nAktivFilter, $nStammPmscId);
}
else
{
	PcaspListenOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nPmscId, $sRoleID, $sMode, $aStatusOption, $nContrMissionF, $nContractId, $nAktivFilter);
}


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		:	PcaspListenOut											-
//- Descript	:	Auflisten der PCASP										-
//- Args		:	(array)	 $aBerechtigung			- Berechtigungsarray	-
//-					(int)	 $nBerID				- Berechtigungs ID		-
//-					(int) 	 $nMenuID				- Menue ID				-
//-					(string) $sName					- Name dieses Progs.	-
//-					(string) $sOriginalFile			- Dieses php file		-
//-					(int)	 $nPmscId				- PMSC ID				-
//-					(string) $sRoleID				- Role ID				-
//-					(string) $sMode					- Modus					-
//-					(array)	 $aStatusOption			- Status Optionen		-
//-					(int)	 $nContrMissionF		- Mission Folder selekt	-
//-					(int)	 $nContractId			- Contract Ref ID		-
//-					(int)	 $nAktivFilter			- De-/Aktiv Filter		-
//- Ret-Values	:	keine (void)											-
//- created		:	 2.09.2013 - B. Fischer									-
//- change		:	 4.09.2013 - B. Fischer									-
//-						- SelectPMSC()	eingebunden							-
//-					 3.02.2014 - B. Fischer									-
//-						- Layout geaendert. 2 Spaltiger Aufbau neu organis.	-
//-					 6.02.2014 - B. Fischer									-
//-						- Family Name in Tabelle zugefuegt					-
//-					18.02.2014 - B. Fischer									-
//-						- $nContrMissionF + $nContractId zugefuegt			-
//-					24.06.2014 - B. Fischer									-
//-						- Box Jobs ueber Schalter $bJobsBoxAktiv deaktiviert-
//-					20.08.2014 - B. Fischer									-
//-						- case "UsePassport"  + SelectPcaspPass() zugefuegt	-
//-					14.11.2014 - B. Fischer									-
//-						- $nAktivFilter zugefuegt							-
//-						- SelectPcaspAktivFilter()		eingebunden			-
//-						- Button fuer Select PCASP zugefuegt				-
//-					15.01.2015 - B. Fischer									-
//						- Negativ PCASP aus Selektion fuer Transit			-
//-							Folder ausschliessen							-
//-					 5.08.2015 - B. Fischer									-
//-						- IsPcaspIntQualiApproved()	eingebunden				-
//-					 5.11.2015 - B. Fischer									-
//-						- Farbe fuer expired zugefuegt						-
//-						- Status expired bei Auswahl (View) ausschliessen	-
//-					10.11.2015 - B. Fischer									-
//-						- PMSC darf PCASP aktivieren / deaktivieren			-
//-					19.01.2018 - B. Fischer									-
//-						- MyGetDepotPmscId() eingebunden					-
//-					22.01.2018 - B. Fischer									-
//-						- $nPcaspStammAnz (Array Counter) zugefuegt			-
//-					12.11.2019 - B. Fischer									-
//-						- PCASP mit CheckUrgent werden Rot dargestellt		-
//---------------------------------------------------------------------------

function PcaspListenOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nPmscId, $sRoleID, $sMode, $aStatusOption, $nContrMissionF, $nContractId, $nAktivFilter)
{
	$nPmscID = null;
    $bJobsBoxAktiv	= false;
	$nDefIdx		= 1;											// Default Index

	$aDbFields	= ["FamilyName", "GivenNames", "Birthday", "TeamLeader", "TeamLeader2nd", "TeamMember", "Medical", "Status", "View"];
	$aPcaspStamm = GetPcaspStammdaten($nPmscId, 0, $nAktivFilter);	// Stammdaten einlesen
	$nPcaspStammAnz = is_countable($aPcaspStamm) ? count($aPcaspStamm) : 0;


//---
//- PCASP aus Depot Verwaltung anhaengen
//---
	$aDepot = MyGetDepotPmscId($nPmscId);
	//DebugArray($aDepot, "MyPcasp - ". __FUNCTION__ ." - ". __LINE__ ." - aDepot", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	if ((is_countable($aDepot) ? count($aDepot) : 0) > 0)											// Depot Daten vorhanden ?
	{
		foreach ($aDepot AS $aDepotEntry)
		{
			$aDepotPcasp = GetPcaspStammdaten($aDepotEntry['PmscStammID'], 0, $nAktivFilter);	// Stammdaten einlesen

			foreach ($aDepotPcasp AS $nDepKey => $aDepotPcaspEntry)
			{
				if ((is_countable($aDepotPcaspEntry) ? count($aDepotPcaspEntry) : 0) > 0)					// Daten vorhanden ?
				{
					$aPcaspStamm[++$nPcaspStammAnz] = $aDepotPcaspEntry;	//	an PCASP Stammdaten Array anhaengen
				}
			} // foreach
		} // foreach
	}

	if ($nContrMissionF == 0)										// Nicht aus Contract Mission Folder
	{
		HtmlSubTableStart(5, "width_50pr", "border:0;");			// Subtable oeffen
		HtmlTrOpen();												// TR Oeffnen

		if ($sRoleID == "")											// MRQ ?
			SelectPMSC($nMenuID, $nPmscId, $sOriginalFile);			// PMSC auswaehlen
		else 
			HtmlLeerTd(1, "ohne_rahmen");							// Leere Tab Spalte

		SelectPcaspAktivFilter($nMenuID, $nPmscID, $sOriginalFile, $nAktivFilter);
		HtmlMakeInputField("SelPmsc", "button", "button_border", "select", true, "", "", "onclick=\"javascript:PmscSelect('". $nMenuID ."', '". $sOriginalFile ."');\"", 1, "class='ohne_rahmen'");
		echo "<TD colspan='2' id='reading' class='ohne_rahmen info'>&nbsp;</TD>\n";
		HtmlTrClose();												// TR schliessen
		HtmlSubTableEnd();											// Subtable schliessen
	}

	if ($bJobsBoxAktiv == true)
		$nRowSpan = 2;
	else
		$nRowSpan = 1;

	HtmlTrOpen();
	echo "<TD class='ohne_rahmen'>\n";								// Spalte anlegen	
	echo "<TABLE class='table' style='margin-top:10px; border:solid 1px;'>\n";		// Eine eigene Tabelle je Spalte
	HtmlTrOpen();
	echo "<TH class='tabheader' style='vertical-align:bottom;' rowspan='". $nRowSpan ."'> Family Name </TH>\n";
	echo "<TH class='tabheader' style='vertical-align:bottom;' rowspan='". $nRowSpan ."'> Given Name </TH>\n";
	echo "<TH class='tabheader' style='vertical-align:bottom;' rowspan='". $nRowSpan ."'> Birth </TH>\n";

	if ($bJobsBoxAktiv == true)
		echo "<TH class='tabheader' style='text-align:center; vertical-align:bottom;' colspan='4'> Jobs </TH>\n";

	echo "<TH class='tabheader' style='vertical-align:bottom;' rowspan='". $nRowSpan ."'> Status </TH>\n";


	if ($nContrMissionF == 0)
		echo "<TH class='tabheader' style='vertical-align:bottom;' rowspan='". $nRowSpan ."'> &nbsp; </TH>\n";
	else
	{
		echo "<TH class='tabheader' style='vertical-align:bottom;' rowspan='". $nRowSpan ."'> Select for Transit Folder </TH>\n";
	}

	HtmlTrClose();

	if ($bJobsBoxAktiv == true)
	{
		HtmlTrOpen();
		echo "<TH class='tabheader' style='vertical-align:bottom;'> Team Leader </TH>\n";
		echo "<TH class='tabheader' style='vertical-align:bottom;'> Deputy Team leader </TH>\n";
		echo "<TH class='tabheader' style='vertical-align:bottom;'> Member </TH>\n";
		echo "<TH class='tabheader' style='vertical-align:bottom;'> Medical </TH>\n";
		HtmlTrClose();
	}


	foreach($aPcaspStamm AS $aDbEntry)
	{
		HtmlTrOpen();

		foreach ($aDbFields AS $sFn)
		{
			$nId			= $aDbEntry['ID'];						// Datensatz ID
			$sStyle2		= "";									// zus. Style
			$sCssClass		= "norm_text";							// CSS
			$bDontShow		= false;								// Nicht anzeigen (OFF)

			if ($nZeile % 2 == 0)
				$sStyleFirst = "background-color:Gainsboro;";
			else 
				$sStyleFirst = "background-color: #FFFFFF; ";

			$sFn != "" ? $sText = $aDbEntry[$sFn] : "";

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "TeamLeader":
				case "TeamLeader2nd":
				case "TeamMember":
				case "Medical":
					if ($bJobsBoxAktiv == false)
						$bDontShow = true;

					$sStyle2 = "text-align:right;";
					break;

				case "FamilyName":
				case "GivenNames":
				case "Birthday":
					if ($aDbEntry['CheckUrgent'] == 1)
						$sCssClass = "text_bold_rot";
					break;

				case "Status":
					$sStyle2 = match ($aDbEntry['Status']) {
         "0" => "background-color:#0000FF;color:#FFFFFF",
         "1" => "background-color:#00FF00;",
         "2" => "background-color:#FFFF00;",
         "3" => "background-color:#FF0000;",
         "4" => "background-color:#00FFFF;",
         default => "background-color:Gainsboro;",
     }; // switch

					$sText = $aStatusOption[$aDbEntry['Status']];
					break;

				case "View":
					if ($nContrMissionF == 1)
					{
						if ((($aDbEntry['Status'] == 0) ||				// Pending ausschliessen
							($aDbEntry['Status'] == 3)	||				// Negativ ausschliessen
							($aDbEntry['Status'] == 4))	||				// Expired ausschliessen
							(IsPcaspIntQualiApproved($nId) == false))	// PCASP Int Quali not approved
							$sText = "";
						else
						{
							echo "<script type='text/javascript'> var aPcaspStamm = ". json_encode($aPcaspStamm, JSON_THROW_ON_ERROR) ."; </script>";
							$sJs = "onclick=\"javascript:MissionSelect(this, '". $nId ."', '". $nContractId ."', '". (is_countable($aPcaspStamm) ? count($aPcaspStamm) : 0) ."', aPcaspStamm);\"";
							$sText = "<INPUT type='checkbox' name='Sel4MissionF' id='Sel4MissionF' value='' ". $sJs .">\n";
							$sStyle2 = "text-align:center;";
						}
					}
					else
					{
						$sJs = "onclick=\"javascript:funPcasp('view', '". $nId ."', '". $aDbEntry['PcaspStammID'] ."');\"";
						$sText = "<input type='button' value='view' class='button_small' ". $sJs .">\n";

						if ($nPmscId == $aDbEntry['PcaspStammID'])		// Depot Daten nicht loeschen
						{
							if ($aDbEntry[\PCASPAKTIV] == 1)
							{
								$sJs2 = "onclick=\"javascript:funPcasp('delete', '". $nId ."', '0');\"";
								$sText .= "<input type='button' value='delete' class='button_small' ". $sJs2 .">\n";
							}
							else
							{
								$sJs3 = "onclick=\"javascript:funPcasp('delete', '". $nId ."', '1');\"";
								$sText .= "<input type='button' value='Undelete' class='button_small' ". $sJs3 .">\n";
							}
						}
					}
					break;

				default:											// Alles andere default
					$sStyle2 = "";
					break;
			} // switch

			$sStyle = $sStyleFirst . $sStyle2;

			if ($bDontShow == false)
				HtmlMakeLabel($sText, $sCssClass, $sStyle);
		} // foreach

		HtmlTrClose();
		$nZeile++;													// Zeilenzaehler erhoehen
	} // foraech

	HtmlTabHeaderFoot();											// Tabelle schliessen
} // PcaspListenOut()


//---------------------------------------------------------------------------
//- Name		:	PcaspStammOut											-
//- Descript	:	HTML Maske fuer Stammdatenerfassung						-
//- Notice		:	Jeden Block einzeln ausfuehren, damit evtl. 			-
//-						individuelle Anpassungen im Block vorgenommen 		-
//-						werden koennen.										-
//- Args		:	(array)	 $aBerechtigung			- Berechtigungsarray	-
//-					(int)	 $nBerID				- Berechtigungs ID		-
//-					(int) 	 $nMenuID				- Menue ID				-
//-					(string) $sName					- Name dieses Progs.	-
//-					(array)	 $sOriginalFile			- Dieses php file		-
//-					(int)	 $nPmscId				- PMSC ID				-
//-					(string) $sRoleID				- Role ID				-
//-					(string) $sMode					- Modus					-
//-					(int)	 $nDsId					- Datensatz ID			-
//-					(int)	 $nViewFlagTyp			- Anzeige Flag Box		-
//-					(int)	 $nViewFlagBox,			- Flag Box Status		- 					
//-					(array)	 $aStatusOption			- Status Optionen		-
//-					(int)	 $nBack2Report			- Ruecksprung StatusRep.-
//-					(int)	 $nAktivFilter			- De-/Aktiv Filter		-
//-					(int))	 $nStammPmscId			- Pmsc Stamm ID			-
//- Ret-Values	:	keine (void)											-
//- created		:	30.08.2013 - B. Fischer									-
//- change		:	 3.09.2013 - B. Fischer									-
//-						- JS:funOpenUpload()	eingebunden					-
//-					 4.02.2014 - B. Fischer									-
//-						- Ausgabe der Tabellenspalten  links / rechts		-
//-							neu aufgeteilt (erst alle links, dann rechts)	-
//-						- Block HomeAdress rausgenommen (auskommentiert)	-
//-						- Block JobsDone -> MrqApproval umbenannt			-
//-					 5.02.2014 - B. Fischer									-
//-						- Block Vaccination in Vaccination Old geaendert 	-
//-							und auskommentiert.								-
//-						- Block Vaccination New angelegt (neue Ausgabe)		- 
//-							Aus der Struct Vaccinations wird nur noch der	-
//-								Header verwendet.							-
//-					 6.02.2014 B. Fischer									-
//-						- Anzeige + Upload Vacciantion Page 1 + 2 zugefuegt	-
//-						- Block Visa zugefuegt								-
//-						- Block Qualification zugefuegt						-
//-					10.02.2014 - B. Fischer									-
//-						- JS:DeleteEntry() eingebunden						-
//-					 4.03.2014 - B. Fischer									-
//-						- Visa, Vaccination + Qualification mit interner	-
//-							Tabellenheadline								-
//-					 6.03.2014 - B. Fischer									-
//-						- Qualification in Def Quali + eigene Quali getrennt-
//-					 7.03.2014 - B. Fischer									-
//-						- Block Section 10 zugefuegt						-
//-					 6.05.2014 - B. Fischer									-
//-						- Block Insurance deaktiviert (auskommentiert)		-
//-						- Block Seamansbook zugefuegt						-
//-					15.05.2014 - B. Fischer									-
//-						- Bei Neuanlage nur Block Passport Details anzeigen - 
//-					23.06.2014 - B. Fischer									-
//-						- Block JobQuali deaktiviert (auskommentiert)		-
//-					19.08.2014 - B. Fischer									-
//-						- Block Pass Details 2 + Visa 2 zugefuegt			-
//-					22.08.2014 - B. Fischer									-
//-						- Block Seamans Card zugefuegt						-
//-					27.08.2014 - B. Fischer									-
//-						- $bS10Aktiv zugefuegt.								-
//-								Ein-/Ausblenden des Sektion 10 Blocks		-
//-					 3.09.2014 - B. Fischer									-
//-						- SmCardValidFrom + SmCardUntil zugefuegt			-
//-					29.09.2014 - B. Fischer									-
//-						- Block Flagstate requirements zugefuegt			-
//-					30.09.2014 - B. Fischer									-
//-						- Block Language zugefuegt							-
//-					01.10.2014 - B. Fischer									-
//-						- Language in Box Rechts verschoben					-
//-						- Default Qualification in Box Rechts verschoben	-
//-						- Qualification Approved (checkbox) zugefuegt		-
//-					08.10.2014 - B. Fischer									-
//-						- $nViewFlagTyp + $nViewFlagBox zugefuegt fuer		-
//-							klappbare Qualification Boxen (ueber SESSION)	-
//-					 9.10.2014 - B. Fischer									-
//-						- Buttons fuer Klapptechnik jetzt Grafikbuttons		-
//-					 7.11.2014 - B. Fischer									-
//-						- GetNewPcaspFlagQualification() eingebunden		-
//-						- Block CV (Lebenslauf) zugefuegt					-
//-					14.11.2014 - B. Fischer									-
//-						- $nAktivFilter zugefuegt							-
//-					 3.12.2014 - B. Fischer									-
//-						- PCASP_DEFQUALI + PCASP_QUALIFLAG  geaendert.		-
//-							Aufruf JS mit QualiTyp							-
//-					30.10.2015 - B. Fischer									-
//-						- Upload fuer MRQ freigegeben						-
//-					19.01.2018 - B. Fischer									-
//-						- $nStammPmscId zugefuegt (Pmsc ID wechsel aus Depot)-
//-					 7.02.2018 - B. Fischer									-
//-						- CheckUrgent eingebunden							-
//---------------------------------------------------------------------------

function PcaspStammOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nPmscId, $sRoleID, $sMode, $nDsId, $nViewFlagTyp, $nViewFlagBox, $aStatusOption, $nBack2Report, $nAktivFilter, $nStammPmscId)
{
	$aSmbDetails = [];
    $aSmCardDetails = [];
    $bPic = null;
    $aVaccinationEntry = [];
    $nTabIndex	 = 0;												// Tabfeld Index
	$nDefIdx	 = 1;												// Default Index
	$nInputCols	 = 1;
	$bUpload	 = false;											// Upload 
	$aPcaspStamm = [];											// Leeres Stammdaten Array
	$sJsDatum	 = "onchange=\"javascript:CheckDatum(this.value, this, 0);\"";		// JS Datumspruefung

	//ProtocN("MyPcasp: nDsId",	$nDsId, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	//ProtocN("MyPcasp: nStammPmscId",	$nStammPmscId, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	//ProtocN("MyPcasp: orig nPmscId",	$nPmscId, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$nPmscId = ($nPmscId != $nStammPmscId && $nStammPmscId > 0)? $nStammPmscId : $nPmscId;	// StammPmscId wird PmscId
	$sPath 		 = "uploads/Client/". $nPmscId ."/PCASP/";			// Upload Pfad
	$sReadOnly	= ((($sRoleID == CLIENT_PMSC) || ($sRoleID == CLIENT_MRQ)) && (($sMode == "edit") || ($sMode == "new"))) ? false : true;

	if ((($sRoleID == CLIENT_PMSC) || ($sRoleID == CLIENT_MRQ)) &&
		($aBerechtigung[$nBerID]['RW'] == 1) &&						// Schreibberechtigt
		($sReadOnly == true))
		$bUpload = true;

	if ($nDsId > 0)
		$aPcaspStamm = GetPcaspStammdaten($nPmscId, $nDsId, $nAktivFilter);	// Stammdaten einlesen


//---
//- Hauptrahmen Anfang
//---
	HtmlTrOpen();
	echo "<TD class='width_100pr ohne_rahmen'>\n";
	echo "<TABLE class='width_100pr' id='Rahmen' cellSpacing='0' cellPadding='0' border='0'>\n"; //style='border 1px;'>\n";
	HtmlMakeInputField("PmscId", "hidden", "", $nPmscId, true);
	HtmlMakeInputField("StammPmscId", "hidden", "", $nStammPmscId, true);


//---
//- Links
//---
	HtmlTrOpen("valign='top'");
	echo "<TD valign='top' class='width_50pr ohne_rahmen' style='background-color:Gainsboro;'>\n";


//---
//- Photo
//---
	echo "<TABLE class='width_100pr' id='Foto' cellSpacing='0' cellPadding='0' border='0'>\n";
	HtmlTrOpen();
	HtmlMakeLabel('Picture', "ohne_rahmen text_bold", "", 2);
	HtmlTrClose();
	HtmlTrOpen();

	$sPicFile = ($aPcaspStamm[$nDefIdx]['PicFileName'] != "") ? $sPath.$aPcaspStamm[$nDefIdx]['PicFileName'] : "images/spacer.gif";
	$nWidth  = 136;
	$nHeight = 175;
	echo "<TD width='80%' class='ohne_rahmen' align='center'><img alt='' src='". $sPicFile ."' width='". $nWidth ."' height='". $nHeight ."' border='1'></TD>\n";	// width='240'

	if ($bUpload == true)											// Upload erlaubt
		HtmlMakeInputField("PicButton", "button", "button_border", "Upload Picture", true, "", "", "onclick=\"javascript:funOpenUpload('". $nMenuID ."', 'PCASP_PIC', '". $nDsId ."', '". $sOriginalFile ."', '');\"", 1, "width='20%' class='ohne_rahmen'");
	else
		HtmlLeerTd(1, "ohne_rahmen");

	HtmlTrClose();
	echo "</TABLE>\n";


//---
//-	Check Urgent
//---
	echo "<TABLE class='width_100pr' id='Urgent' cellSpacing='0' cellPadding='0' border='1'>\n";	// TABLE oeffnen
	HtmlEmptyTabColums(8, "ohne_rahmen");							// Anz Tab formatieren
	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("Check Urgent", "ohne_rahmen text_bold", "", 1);

	if ($sReadOnly == false)
	{
		$bChk = $aPcaspStamm[$nDefIdx]['CheckUrgent'] == 1 ? " checked " : "";
		HtmlMakeInputField("CheckUrgent", "checkbox", "width_70px", $aPcaspStamm[$nDefIdx]['CheckUrgent'], $sReadOnly, "", $bChk, "", 1, "class='ohne_rahmen width_70px'");
	}
	else 
	{
		$sText = $aPcaspStamm[$nDefIdx]['CheckUrgent'] == 1 ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
		HtmlMakeLabel($sText, "ohne_rahmen text_norm", "text-align:center;");
	}

	HtmlLeerTd(6, "ohne_rahmen");									// leere Tabs auffuellen
	HtmlTrClose();													// TR schliessen
	echo "</TABLE>\n";												// TABLE schliessen

//---
//- Passport Details
//---
	$aInputStruct = GetInputStructur("PassportDetails");
	//DebugArray($aInputStruct, "MyPcasp - ". __FUNCTION__ ." - ". __LINE__ ." - aInputStruct", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	echo "<TABLE class='width_100pr' id='Family' cellSpacing='0' cellPadding='0' border='1'>\n";
	HtmlEmptyTabColums($aInputStruct[0]['MaxTab'], "ohne_rahmen");	// Anz Tab formatieren

	HtmlTrOpen();
	HtmlMakeLabel($aInputStruct[0]['Structname'], "ohne_rahmen text_bold", "", $aInputStruct[0]['MaxTab']);
	HtmlTrClose();

	$nLine = 1;														// Line default = 1
	$nTab = 0;														// Tabanzahl default = 0
	HtmlTrOpen();													// TR oeffen

	foreach ($aInputStruct AS $nKey => $aInputStructEntry)
	{
		if ($nKey > 0)												// Erster Satz = Infos - Auslassen
		{
 			NewInputLine($nLine, $aInputStruct, $nKey, $nTab);		// neue Zeile ?
 			ShowStructure($aBerechtigung, $nBerID, $nMenuID, $aInputStruct, $nKey, $nTab, $nTabIndex, $aPcaspStamm, $sReadOnly, $aStatusOption, $sRoleID, $sMode, $nDsId);
		}
	} //foreach

	HtmlLeerTd(($aInputStruct[0]['MaxTab'] - $nTab), "ohne_rahmen");	// leere Tabs auffuellen
	HtmlTrClose();													// TR schliessen
	echo "</TABLE>\n";


//---
//- Bei Neuanlage werden nur die Stammdaten abgefragt.
//-		Alle anderen Daten dann mit edit
//---
	if ($sMode != "new")
	{
//---
//- Visa zu Passport 1
//---
		$nVisaZeilen = 0;
		$nMaxVisaKey = 0;

		$aInputStruct = GetInputStructur("Visa");
		//DebugArray($aInputStruct, "aInputStruct");

		if ($sMode != "new")
		{
			$aVisaDetails = GetPcaspVisaDetails($aPcaspStamm[$nDefIdx]['ID'], 0);
			//DebugArray($aVisaDetails, "MyPcasp - ". __FUNCTION__ ." - ". __LINE__ ." - aVisaDetails", DEBUG_LOGFILE);	// Debugausgabe des Arrays

			$nVisaZeilen = is_countable($aVisaDetails) ? count($aVisaDetails) : 0;
			//protoc("nVisaZeilen", $nVisaZeilen);

			$nMaxVisaKey = GetMaxVisaKey($aPcaspStamm[$nDefIdx]['ID'], 0, 1);
		}

		$nVisaIdx = $nMaxVisaKey > 0 ? $nMaxVisaKey :  0;
		//protoc("nVisaIdx", $nVisaIdx);

		echo "<TABLE class='width_100pr' id='Visa' cellSpacing='0' cellPadding='0' border='1'>\n";

		HtmlTrOpen();												// Headline
		HtmlMakeLabel($aInputStruct[0]['Structname'],  "ohne_rahmen text_bold width_180px", "", 1);
		HtmlMakeLabel("Valid From",  "ohne_rahmen text_bold width_70px", "", 1);
		HtmlMakeLabel("Until", 		 "ohne_rahmen text_bold width_70px", "", 1);
		HtmlMakeLabel("Document", 	 "ohne_rahmen text_bold width_70px", "", 1);
		HtmlMakeLabel("Approved", 	 "ohne_rahmen text_bold width_70px", "", 1);

		if ((($sRoleID == CLIENT_PMSC) || ($sRoleID == CLIENT_MRQ)) &&
			($aBerechtigung[$nBerID]['RW'] == 1) &&					// Schreibberechtigt
			($sReadOnly == false))
			HtmlMakeInputField("VisaAdd", "button", "button_border", "Add", true, "", "", "onclick=\"javascript:AddRow(this, 'Visa');\"", 2, "class='ohne_rahmen text_right'");
		else
			HtmlLeerTd(2, "ohne_rahmen", "width:1%;");				// Leeres Feld anzeigen

		HtmlTrClose();

		//ProtocN("MyPcasp: nVisaZeilen", $nVisaZeilen, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($nVisaZeilen > 0)
		{
			foreach ($aVisaDetails AS $nVisaKey => $aVisaEntry)
			{
				HtmlTrOpen();										// TR oeffen
				HtmlMakeInputField("Visa[". $aVisaEntry['VisaKey'] ."]", "text", "width_180px", $aVisaEntry['Visa'], $sReadOnly, "", "", "", 1, "class='ohne_rahmen width_180px'");
				HtmlMakeInputField("VisaValidFrom[". $aVisaEntry['VisaKey'] ."]", "text", "width_70px", $aVisaEntry['VisaValidFrom'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_70px'");
				HtmlMakeInputField("VisaUntil[". $aVisaEntry['VisaKey'] ."]", "text", "width_70px", $aVisaEntry['VisaUntil'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_70px'");

				if ($aVisaEntry['VisaFileName'] != "")
					HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $aVisaEntry['VisaFileName'], 15, 15, $nPmscId), "width_70px ohne_rahmen text_norm", "text-align:center;");
				else
					HtmlLeerTd(1, "ohne_rahmen");					// Leeres Feld anzeigen

				$bNurLesen = $sMode == "edit" ? false : true;		// Lese-/Schreibberechtigung	

				if (($sRoleID != CLIENT_MRQ) ||
					($bNurLesen == true))
				{
					$sText = $aVisaEntry['VisaApproved'] == 1 ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
					HtmlMakeLabel($sText, "ohne_rahmen text_norm", "text-align:center;");
				}
				else
				{
					$bChk = $aVisaEntry['VisaApproved'] == 1 ? " checked " : "";
					HtmlMakeInputField("VisaApproved[". $aVisaEntry['VisaKey'] ."]", "checkbox", "width_70px", $aVisaEntry['VisaApproved'], $bNurLesen, "", $bChk, "", 1, "class='ohne_rahmen width_70px'");
				}

				$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."','PCASP_VISA', '". $nDsId ."', '". $sOriginalFile ."', '". $aVisaEntry['ID'] ."');\"";
				$bUpload == true ? $bShowButton = true : $bShowButton = false;

				if ($bShowButton == true)
					HtmlMakeInputField("VisaUpl", "button", "button_border width_60px", "Upload", true, "", "", $sJs, $nInputCols, "class='ohne_rahmen width_60px'");
				else
					HtmlLeerTd(1, "ohne_rahmen width_12px");		// Leeres Feld anzeigen

				if ($bUpload == true)								// Upload erlaubt
					HtmlMakeInputField("VisaDel", "button", "button_border width_60px", "Delete", true, "", "", "onclick=\"javascript:DeleteEntry('Visa', '". $aVisaEntry['ID'] ."');\"", 1, "class='ohne_rahmen width_60px'");
				else
					HtmlLeerTd(1, "ohne_rahmen width_12px");		// Leeres Feld anzeigen

				HtmlTrClose();										// TR schliessen
			} // foreach
		}

		echo "<script type='text/javascript'> nVisaIdx  = ". json_encode($nVisaIdx, JSON_THROW_ON_ERROR) ."; </script>";
		echo "<script type='text/javascript'> nVisaLine = ". json_encode(($nVisaZeilen), JSON_THROW_ON_ERROR) ."; </script>";
		echo "</TABLE>\n";


//---
//- Passport 2 Details
//---
		$aInputStruct = GetInputStructur("PassportDetails2");
		echo "<TABLE class='width_100pr' id='Pass2' cellSpacing='0' cellPadding='0' border='1'>\n";
		HtmlEmptyTabColums($aInputStruct[0]['MaxTab'], "ohne_rahmen");	// Anz Tab formatieren

		HtmlTrOpen();
		HtmlMakeLabel($aInputStruct[0]['Structname'], "ohne_rahmen text_bold", "", $aInputStruct[0]['MaxTab']);
		HtmlTrClose();

		$nLine = 1;													// Line default = 1
		$nTab = 0;													// Tabanzahl default = 0
		HtmlTrOpen();												// TR oeffen

		foreach ($aInputStruct AS $nKey => $aInputStructEntry)
		{
			if ($nKey > 0)											// Erster Satz = Infos - Auslassen
			{
				NewInputLine($nLine, $aInputStruct, $nKey, $nTab);	// neue Zeile ?
				ShowStructure($aBerechtigung, $nBerID, $nMenuID, $aInputStruct, $nKey, $nTab, $nTabIndex, $aPcaspStamm, $sReadOnly, $aStatusOption, $sRoleID, $sMode, $nDsId);
			}
		} //foreach

		HtmlLeerTd(($aInputStruct[0]['MaxTab'] - $nTab), "ohne_rahmen");	// leere Tabs auffuellen
		HtmlTrClose();												// TR schliessen
		echo "</TABLE>\n";


//---
//- Visa zu Passport 2
//---
		$nVisa2Zeilen = 0;
		$nMaxVisa2Key = 0;

		$aInputStruct = GetInputStructur("Visa2");

		if ($sMode != "new")
		{
			$aVisa2Details = GetPcaspVisaDetails($aPcaspStamm[$nDefIdx]['ID'], 0, 2);
			$nVisa2Zeilen = is_countable($aVisa2Details) ? count($aVisa2Details) : 0;
			$nMaxVisa2Key = GetMaxVisaKey($aPcaspStamm[$nDefIdx]['ID'], 0, 2);
		}

		$nVisa2Idx = $nMaxVisa2Key > 0 ? $nMaxVisa2Key :  0;

		echo "<TABLE class='width_100pr' id='Visa2' cellSpacing='0' cellPadding='0' border='1'>\n";

		HtmlTrOpen();												// Headline
		HtmlMakeLabel($aInputStruct[0]['Structname'],  "ohne_rahmen text_bold width_180px", "", 1);
		HtmlMakeLabel("Valid From",  "ohne_rahmen text_bold width_70px", "", 1);
		HtmlMakeLabel("Until", 		 "ohne_rahmen text_bold width_70px", "", 1);
		HtmlMakeLabel("Document", 	 "ohne_rahmen text_bold width_70px", "", 1);
		HtmlMakeLabel("Approved", 	 "ohne_rahmen text_bold width_70px", "", 1);

		if ((($sRoleID == CLIENT_PMSC) || ($sRoleID == CLIENT_MRQ)) &&
			($aBerechtigung[$nBerID]['RW'] == 1) &&					// Schreibberechtigt
			($sReadOnly == false))
			HtmlMakeInputField("Visa2Add", "button", "button_border", "Add", true, "", "", "onclick=\"javascript:AddRow(this, 'Visa2');\"", 2, "class='ohne_rahmen text_right'");
		else
			HtmlLeerTd(2, "ohne_rahmen", "width:1%;");				// Leeres Feld anzeigen

		HtmlTrClose();

		if ($nVisa2Zeilen > 0)
		{
			foreach ($aVisa2Details AS $nVisa2Key => $aVisa2Entry)
			{
				HtmlTrOpen();										// TR oeffen
				HtmlMakeInputField("Visa2[". $aVisa2Entry['VisaKey'] ."]", "text", "width_180px", $aVisa2Entry['Visa'], $sReadOnly, "", "", "", 1, "class='ohne_rahmen width_180px'");
				$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('Visa2ValidFrom[". $aVisa2Entry['VisaKey'] ."]')\"><img src='images/calendar.png' border='0'></a>" : "";
				HtmlMakeInputField("Visa2ValidFrom[". $aVisa2Entry['VisaKey'] ."]", "text", "width_70px", $aVisa2Entry['VisaValidFrom'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_70px'", $sTdAddText);
				$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('Visa2Until[". $aVisa2Entry['VisaKey'] ."]')\"><img src='images/calendar.png' border='0'></a>" : "";
				HtmlMakeInputField("Visa2Until[". $aVisa2Entry['VisaKey'] ."]", "text", "width_70px", $aVisa2Entry['VisaUntil'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_70px'", $sTdAddText);

				if ($aVisa2Entry['VisaFileName'] != "")
					HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $aVisa2Entry['VisaFileName'], 15, 15, $nPmscId), "width_70px ohne_rahmen text_norm", "text-align:center;");
				else
					HtmlLeerTd(1, "ohne_rahmen");					// Leeres Feld anzeigen

				$bNurLesen = $sMode == "edit" ? false : true;		// Lese-/Schreibberechtigung	

				if (($sRoleID != CLIENT_MRQ) ||
					($bNurLesen == true))
				{
					$sText = $aVisa2Entry['VisaApproved'] == 1 ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
					HtmlMakeLabel($sText, "ohne_rahmen text_norm", "text-align:center;");
				}
				else
				{
					$bChk = $aVisa2Entry['VisaApproved'] == 1 ? " checked " : "";
					HtmlMakeInputField("Visa2Approved[". $aVisa2Entry['VisaKey'] ."]", "checkbox", "width_70px", $aVisa2Entry['VisaApproved'], $bNurLesen, "", $bChk, "", 1, "class='ohne_rahmen width_70px'");
				}

				$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."','PCASP_VISA', '". $nDsId ."', '". $sOriginalFile ."', '". $aVisa2Entry['ID'] ."');\"";
				$bUpload == true ? $bShowButton = true : $bShowButton = false;

				if ($bShowButton == true)
					HtmlMakeInputField("Visa2Upl", "button", "button_border width_60px", "Upload", true, "", "", $sJs, $nInputCols, "class='ohne_rahmen width_60px'");
				else
					HtmlLeerTd(1, "ohne_rahmen width_12px");		// Leeres Feld anzeigen

				if ($bUpload == true)								// Upload erlaubt
					HtmlMakeInputField("Visa2Del", "button", "button_border width_60px", "Delete", true, "", "", "onclick=\"javascript:DeleteEntry('Visa', '". $aVisaEntry['ID'] ."');\"", 1, "class='ohne_rahmen width_60px'");
				else
					HtmlLeerTd(1, "ohne_rahmen width_12px");		// Leeres Feld anzeigen

				HtmlTrClose();										// TR schliessen
			} // foreach
		}

		echo "<script type='text/javascript'> nVisa2Idx  = ". json_encode($nVisa2Idx, JSON_THROW_ON_ERROR) ."; </script>";
		echo "<script type='text/javascript'> nVisa2Line = ". json_encode(($nVisa2Zeilen), JSON_THROW_ON_ERROR) ."; </script>";
		echo "</TABLE>\n";


//---
//- Seamansbook
//---
		$nSmbZeilen = 0;
		$nMaxSmbKey = 0;

		$aInputStruct = GetInputStructur("Seamansbook");

		if ($sMode != "new")
		{
			$aSmbDetails = GetPcaspSmbDetails($aPcaspStamm[$nDefIdx]['ID'], 0);
			$nSmbZeilen = is_countable($aSmbDetails) ? count($aSmbDetails) : 0;
			$nMaxSmbKey = GetMaxSmbKey($aPcaspStamm[$nDefIdx]['ID'], 0);
		}

		$nSmbIdx = $nMaxSmbKey > 0 ? $nMaxSmbKey :  0;
		echo "<TABLE class='width_100pr' id='Seamansbook' cellSpacing='0' cellPadding='0' border='1'>\n";

		HtmlTrOpen();												// Headline
		HtmlMakeLabel($aInputStruct[0]['Structname'],  "ohne_rahmen text_bold width_180px", "", 1);
		HtmlMakeLabel("Valid From",  "ohne_rahmen text_bold width_70px", "", 1);
		HtmlMakeLabel("Until", 		 "ohne_rahmen text_bold width_70px", "", 1);
		HtmlMakeLabel("Document", 	 "ohne_rahmen text_bold width_70px", "", 1);
		HtmlMakeLabel("Approved", 	 "ohne_rahmen text_bold width_70px", "", 1);
		HtmlLeerTd(2, "ohne_rahmen", "width:1%;");					// Leeres Feld anzeigen
		HtmlTrClose();

		HtmlTrOpen();												// TR oeffen
		HtmlMakeInputField("Smb", "text", "width_180px", $aSmbDetails[$nDefIdx]['Smb'], $sReadOnly, "", "", "", 1, "class='ohne_rahmen width_180px'");
		$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('SmbValidFrom')\"><img src='images/calendar.png' border='0'></a>" : "";
		HtmlMakeInputField("SmbValidFrom", "text", "width_70px", $aSmbDetails[$nDefIdx]['SmbValidFrom'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_70px'", $sTdAddText);
		$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('SmbUntil')\"><img src='images/calendar.png' border='0'></a>" : "";
		HtmlMakeInputField("SmbUntil", "text", "width_70px", $aSmbDetails[$nDefIdx]['SmbUntil'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_70px'", $sTdAddText);

		if ($aSmbDetails[$nDefIdx]['SmbFileName'] != "")
			HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $aSmbDetails[$nDefIdx]['SmbFileName'], 15, 15, $nPmscId), "width_70px ohne_rahmen text_norm", "text-align:center;");
		else
			HtmlLeerTd(1, "ohne_rahmen");							// Leeres Feld anzeigen

		$bNurLesen = $sMode == "edit" ? false : true;				// Lese-/Schreibberechtigung	

		if (($sRoleID != CLIENT_MRQ) ||
			($bNurLesen == true))
		{
			$sText = $aSmbDetails[$nDefIdx]['SmbApproved'] == 1 ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
			HtmlMakeLabel($sText, "ohne_rahmen text_norm", "text-align:center;");
		}
		else
		{
			$bChk = $aSmbDetails[$nDefIdx]['SmbApproved'] == 1 ? " checked " : "";
			HtmlMakeInputField("SmbApproved[". $aSmbDetails[$nDefIdx]['SmbKey'] ."]", "checkbox", "width_70px", $aSmbDetails[$nDefIdx]['SmbApproved'], $bNurLesen, "", $bChk, "", 1, "class='ohne_rahmen width_70px'");
		}

		$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."','PCASP_SMB', '". $nDsId ."', '". $sOriginalFile ."', '". $aSmbDetails[$nDefIdx]['ID'] ."');\"";
		$bUpload == true ? $bShowButton = true : $bShowButton = false;

		if ($bShowButton == true)
			HtmlMakeInputField("SmbUpl", "button", "button_border width_60px", "Upload", true, "", "", $sJs, $nInputCols, "class='ohne_rahmen width_60px'");
		else
			HtmlLeerTd(1, "ohne_rahmen width_12px");				// Leeres Feld anzeigen

		if (($aSmbDetails[$nDefIdx]['SmbFileName'] != "") && 
			($bUpload == true))										// Delete erlaubt
			HtmlMakeInputField("SmbDel", "button", "button_border width_60px", "Delete", true, "", "", "onclick=\"javascript:DeleteEntry('Smb', '". $aSmbDetails[$nDefIdx]['ID'] ."');\"", 1, "class='ohne_rahmen width_60px'");
		else
			HtmlLeerTd(1, "ohne_rahmen width_12px");				// Leeres Feld anzeigen

		HtmlTrClose();												// TR schliessen


//---
//- Seamans Card
//---
		$nSmCardZeilen = 0;
		$nMaxSmCardKey = 0;

		$aInputStruct = GetInputStructur("Seamansbook");

		if ($sMode != "new")
		{
			$aSmCardDetails = GetPcaspSmCardDetails($aPcaspStamm[$nDefIdx]['ID'], 0);
			$nSmCardZeilen = is_countable($aSmbDetails) ? count($aSmbDetails) : 0;
			$nMaxSmCardKey = GetMaxSmCardKey($aPcaspStamm[$nDefIdx]['ID'], 0);
		}

		$nSmCardIdx = $nMaxSmCardKey > 0 ? $nMaxSmCardKey :  0;

		HtmlTrOpen();												// TR oeffen
		HtmlMakeInputField("SmCard", "text", "width_180px", $aSmCardDetails[$nDefIdx]['SmCard'], $sReadOnly, "", "", "", 1, "class='ohne_rahmen width_180px'");
		$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('SmCardValidFrom')\"><img src='images/calendar.png' border='0'></a>" : "";
		HtmlMakeInputField("SmCardValidFrom", "text", "width_70px", $aSmCardDetails[$nDefIdx]['SmCardValidFrom'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_70px'", $sTdAddText);
		$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('SmCardUntil')\"><img src='images/calendar.png' border='0'></a>" : "";
		HtmlMakeInputField("SmCardUntil", "text", "width_70px", $aSmCardDetails[$nDefIdx]['SmCardUntil'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_70px'", $sTdAddText);

		if ($aSmCardDetails[$nDefIdx]['SmCardFileName'] != "")
			HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $aSmCardDetails[$nDefIdx]['SmCardFileName'], 15, 15, $nPmscId), "width_70px ohne_rahmen text_norm", "text-align:center;");
		else
			HtmlLeerTd(1, "ohne_rahmen");							// Leeres Feld anzeigen

		$bNurLesen = $sMode == "edit" ? false : true;				// Lese-/Schreibberechtigung	

		if (($sRoleID != CLIENT_MRQ) ||
			($bNurLesen == true))
		{
			$sText = $aSmCardDetails[$nDefIdx]['SmCardApproved'] == 1 ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
			HtmlMakeLabel($sText, "ohne_rahmen text_norm", "text-align:center;");
		}
		else
		{
			$bChk = $aSmCardDetails[$nDefIdx]['SmCardApproved'] == 1 ? " checked " : "";
			HtmlMakeInputField("SmCardApproved[". $aSmCardDetails[$nDefIdx]['SmCardKey'] ."]", "checkbox", "width_70px", $aSmCardDetails[$nDefIdx]['SmCardApproved'], $bNurLesen, "", $bChk, "", 1, "class='ohne_rahmen width_70px'");
		}

		$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."','PCASP_SMCARD', '". $nDsId ."', '". $sOriginalFile ."', '". $aSmCardDetails[$nDefIdx]['ID'] ."');\"";
		$bUpload == true ? $bShowButton = true : $bShowButton = false;

		if ($bShowButton == true)
			HtmlMakeInputField("SmCardUpl", "button", "button_border width_60px", "Upload", true, "", "", $sJs, $nInputCols, "class='ohne_rahmen width_60px'");
		else
			HtmlLeerTd(1, "ohne_rahmen width_12px");				// Leeres Feld anzeigen

		if (($aSmCardDetails[$nDefIdx]['SmCardFileName'] != "") &&
			($bUpload == true))										// Delete erlaubt
			HtmlMakeInputField("SmCardDel", "button", "button_border width_60px", "Delete", true, "", "", "onclick=\"javascript:DeleteEntry('SmCard', '". $aSmCardDetails[$nDefIdx]['ID'] ."');\"", 1, "class='ohne_rahmen width_60px'");
		else
			HtmlLeerTd(1, "ohne_rahmen width_12px");				// Leeres Feld anzeigen

		HtmlTrClose();												// TR schliessen

		echo "</TABLE>\n";


//---
//- CV (Lebenslauf)
//---
		$aInputStruct = GetInputStructur("CV");
		echo "<TABLE class='width_100pr' id='CV' cellSpacing='0' cellPadding='0' border='1'>\n";

		HtmlTrOpen();												// Headline
		HtmlMakeLabel($aInputStruct[0]['Structname'],  "ohne_rahmen text_bold width_180px", "", 1);
		HtmlMakeLabel("Valid From",  "ohne_rahmen text_bold width_70px", "", 1);
		HtmlMakeLabel("", 		 	 "ohne_rahmen text_bold width_77px", "", 1);
		HtmlMakeLabel("Document", 	 "ohne_rahmen text_bold width_70px", "", 1);
		HtmlMakeLabel("Approved", 	 "ohne_rahmen text_bold width_70px", "", 1);
		HtmlLeerTd(2, "ohne_rahmen", "width:1%;");					// Leeres Feld anzeigen
		HtmlTrClose();

		HtmlTrOpen();												// TR oeffen
		$sCvText = $aPcaspStamm[$nDefIdx]['CvName'] == "" ? "CV" : $aPcaspStamm[$nDefIdx]['CvName'];
		HtmlMakeInputField("Cv", "text", "width_180px", $sCvText, true, "", "", "", 1, "class='ohne_rahmen width_180px'");
		$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('CvValidFrom')\"><img src='images/calendar.png' border='0'></a>" : "";
		HtmlMakeInputField("CvValidFrom", "text", "width_70px", $aPcaspStamm[$nDefIdx]['CvValidFrom'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_70px'", $sTdAddText);
		HtmlLeerTd(1, "ohne_rahmen width_77px", "");				// Leeres Feld anzeigen

		if ($aPcaspStamm[$nDefIdx]['CvFileName'] != "")
			HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $aPcaspStamm[$nDefIdx]['CvFileName'], 15, 15, $nPmscId), "width_70px ohne_rahmen text_norm", "text-align:center;");
		else
			HtmlLeerTd(1, "ohne_rahmen");							// Leeres Feld anzeigen

		$bNurLesen = $sMode == "edit" ? false : true;				// Lese-/Schreibberechtigung	

		if (($sRoleID != CLIENT_MRQ) ||
			($bNurLesen == true))
		{
			$sText = $aPcaspStamm[$nDefIdx]['CvApproved'] == 1 ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
			HtmlMakeLabel($sText, "ohne_rahmen text_norm", "text-align:center;");
		}
		else
		{
			$bChk = $aPcaspStamm[$nDefIdx]['CvApproved'] == 1 ? " checked " : "";
			HtmlMakeInputField("CvApproved", "checkbox", "width_70px", $aPcaspStamm[$nDefIdx]['CvApproved'], $bNurLesen, "", $bChk, "", 1, "class='ohne_rahmen width_70px'");
		}

		$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."','PCASP_CV', '". $nDsId ."', '". $sOriginalFile ."', '". $aPcaspStamm[$nDefIdx]['ID'] ."');\"";
		$bUpload == true ? $bShowButton = true : $bShowButton = false;

		if ($bShowButton == true)
			HtmlMakeInputField("CvUpl", "button", "button_border width_60px", "Upload", true, "", "", $sJs, $nInputCols, "class='ohne_rahmen width_60px'");
		else
			HtmlLeerTd(1, "ohne_rahmen width_12px");				// Leeres Feld anzeigen

		if ($bNurLesen == true)										// edit mode
		{
			if ($sRoleID == CLIENT_MRQ)
				HtmlLeerTd(1, "ohne_rahmen width_12px");			// Leeres Feld anzeigen
			else
				HtmlMakeLabel("&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;", "ohne_rahmen text_norm width_60px", "width:60px;");
		}
		else
			HtmlLeerTd(1, "ohne_rahmen width_12px");				// Leeres Feld anzeigen

		HtmlTrClose();												// TR schliessen

		echo "</TABLE>\n";


//---
//- Vaccination
//---
		$nVacZeilen = 0;
		$nMaxVacKey = 0;

		$aInputStruct = GetInputStructur("Vaccination");

		if ($sMode != "new")
		{
			$aVaccinationDetails = GetPcaspVaccinationDetails($aPcaspStamm[$nDefIdx]['ID'], 0);
			$nVacZeilen = is_countable($aVaccinationDetails) ? count($aVaccinationDetails) : 0;
			$nMaxVacKey = GetMaxVaccinationKey($aPcaspStamm[$nDefIdx]['ID'], 0);
		}

		$nVacIdx = $nMaxVacKey > 0 ? $nMaxVacKey :  0;

		echo "<TABLE class='width_100pr' id='Vaccination' cellSpacing='0' cellPadding='0' border='1'>\n";
		HtmlTrOpen();
		HtmlMakeLabel($aInputStruct[0]['Structname'], "ohne_rahmen text_bold width_180px", "", 1);
		HtmlMakeLabel("Page", "ohne_rahmen text_norm width_70px", "text-align:right;", 1);

		$s1stPageFileName = $aPcaspStamm[$nDefIdx]['Vac1stPage'];	// First Page ermitteln
		$sExtension = GetExtension($s1stPageFileName);				// Extension First Page
		if ((strtoupper($sExtension) == "GIF") ||
			(strtoupper($sExtension) == "JPG") ||
			(strtoupper($sExtension) == "JPEG"))
			$bPic = true;											// Pic kennzeichnen

		if ($s1stPageFileName != "") 								// First Page vorhanden
		{
			$sJs = "onclick=\"javascript:OpenWindowShowFile('". $nMenuID ."', '". $sPath ."', '". $s1stPageFileName ."', '". $bPic ."', '". $aPcaspStamm[$nDefIdx]['PmscID'] ."');\"";
			HtmlMakeInputField("VacView1stPage", "button", "button_border width_70px", "View 1st", true, "", "", $sJs, 1, "class='ohne_rahmen'");
		}
		else														// Keine First Page 
			HtmlLeerTd(1, "ohne_rahmen");							// Leeres Feld anzeigen

		if ($bUpload == true)
		{
			$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."','PCASP_VAC1', '". $nDsId ."', '". $sOriginalFile ."', '". $aVaccinationEntry['ID'] ."');\"";
			HtmlMakeInputField("VacUpl1stPage", "button", "button_border width_70px", "Upload 1st", true, "", "", $sJs, 1, "class='ohne_rahmen'");
		}
		else														// Keine First Page 
			HtmlLeerTd(1, "ohne_rahmen");							// Leeres Feld anzeigen

		$s2ndPageFileName = $aPcaspStamm[$nDefIdx]['Vac2ndPage'];	// Second Page ermitteln
		$sExtension = GetExtension($s2ndPageFileName);				// Extension Second Page
		if ((strtoupper($sExtension) == "GIF") ||
			(strtoupper($sExtension) == "JPG") ||
			(strtoupper($sExtension) == "JPEG"))
			$bPic = true;											// Pic kennzeichnen

		if ($s1stPageFileName != "")								// First Page vorhanden
		{
			if ($s2ndPageFileName != "")							// Second Page vorhanden
			{
				$sJs = "onclick=\"javascript:OpenWindowShowFile('". $nMenuID ."', '". $sPath ."', '". $s2ndPageFileName ."', '". $bPic ."', '". $aPcaspStamm[$nDefIdx]['PmscID'] ."');\"";
				HtmlMakeInputField("VacView2ndPage", "button", "button_border width_60px", "View 2nd", true, "", "", $sJs, 1, "class='ohne_rahmen'");
			}
			else													// Keine Second Page 
				HtmlLeerTd(1, "ohne_rahmen width_12px");			// Leeres Feld anzeigen

			if ($bUpload == true)
			{
				$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."','PCASP_VAC2', '". $nDsId ."', '". $sOriginalFile ."', '". $aVaccinationEntry['ID'] ."');\"";
				HtmlMakeInputField("VacUpl2ndPage", "button", "button_border width_70px", "Upload 2nd", true, "", "", $sJs, 2, "class='ohne_rahmen'");
			}
			else													// Keine Second Page
			{ 
				if ((($sRoleID == CLIENT_PMSC) || ($sRoleID == CLIENT_MRQ)) &&					// PMSC
					($aBerechtigung[$nBerID]['RW'] == 1) &&			// Schreibberechtigt
					($sReadOnly == false))							// Edit Mode
					HtmlMakeInputField("VacAdd", "button", "button_border", "Add", true, "", "", "onclick=\"javascript:AddRow(this, 'Vaccination');\"", 2, "class='ohne_rahmen text_right'");
				else
					HtmlLeerTd(2, "ohne_rahmen width_12px", "width:1%;");	// Leeres Feld anzeigen
			}
		}
		else
			HtmlLeerTd(5, "ohne_rahmen");							// Leeres Feld anzeigen

		HtmlTrClose();

		if ($s1stPageFileName != "")								// First Page vorhanden
		{
			$nLine = 1;												// Line default = 1
			$nTab  = $aInputStruct[0]['MaxTab'];					// Tabanzahl default = 0

			if ($nVacZeilen > 0)
			{
				HtmlTrOpen();										// Headline
				HtmlLeerTd(1, "ohne_rahmen width_180px", "");		// Leeres Feld anzeigen
				HtmlMakeLabel("Valid From",  "ohne_rahmen text_bold width_70px", "", 1);
				HtmlMakeLabel("Until", 		 "ohne_rahmen text_bold width_70px", "", 1);
				HtmlMakeLabel("Document", 	 "ohne_rahmen text_bold width_70px", "", 1);
				HtmlMakeLabel("Approved", 	 "ohne_rahmen text_bold width_70px", "", 1);
				HtmlLeerTd(2, "ohne_rahmen", "");					// Leeres Feld anzeigen
				HtmlTrClose();

				foreach ($aVaccinationDetails AS $nVacKey => $aVaccinationEntry)
				{
					HtmlTrOpen();									// TR oeffen
					HtmlMakeInputField("Vaccination[". $aVaccinationEntry['VacKey'] ."]", "text", "width_180px", $aVaccinationEntry['Vaccination'], $sReadOnly, "", "", "", 1, "class='ohne_rahmen width_180px'");
					$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('VacValidFrom[". $aVaccinationEntry['VacKey'] ."]')\"><img src='images/calendar.png' border='0'></a>" : "";
					HtmlMakeInputField("VacValidFrom[". $aVaccinationEntry['VacKey'] ."]", "text", "width_70px", $aVaccinationEntry['VacValidFrom'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_70px'", $sTdAddText);
					$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('VacUntil[". $aVaccinationEntry['VacKey'] ."]')\"><img src='images/calendar.png' border='0'></a>" : "";
					HtmlMakeInputField("VacUntil[". $aVaccinationEntry['VacKey'] ."]", "text", "width_70px", $aVaccinationEntry['VacUntil'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_70px'", $sTdAddText);

					if ($aVaccinationEntry['VacFileName'] != "")
						HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $aVaccinationEntry['VacFileName'], 15, 15, $nPmscId), "width_70px ohne_rahmen text_norm", "text-align:center;");
					else
						HtmlLeerTd(1, "ohne_rahmen");				// Leeres Feld anzeigen

					$bNurLesen = $sMode == "edit" ? false : true;	// Lese-/Schreibberechtigung	

					if (($sRoleID != CLIENT_MRQ) ||
						($bNurLesen == true))
					{
						$sText = $aVaccinationEntry['VacApproved'] == 1 ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
						HtmlMakeLabel($sText, "ohne_rahmen text_norm", "text-align:center;");
					}
					else
					{
						$bChk = $aVaccinationEntry['VacApproved'] == 1 ? " checked " : "";
						HtmlMakeInputField("VacApproved[". $aVaccinationEntry['VacKey'] ."]", "checkbox", "width_70px", $aVaccinationEntry['VacApproved'], $bNurLesen, "", $bChk, "", 1, "class='ohne_rahmen width_70px'");
					}

					$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."','PCASP_VAC', '". $nDsId ."', '". $sOriginalFile ."', '". $aVaccinationEntry['ID'] ."');\"";
					$bUpload == true ? $bShowButton = true : $bShowButton = false;

					if ($bShowButton == true)
						HtmlMakeInputField("VacUpl", "button", "button_border width_60px", "Upload", true, "", "", $sJs, $nInputCols, "class='ohne_rahmen width_60px'");
					else
						HtmlLeerTd(1, "ohne_rahmen width_12px");	// Leeres Feld anzeigen

					if ($bUpload == true)							// Upload erlaubt
						HtmlMakeInputField("VacDel", "button", "button_border width_60px", "Delete", true, "", "", "onclick=\"javascript:DeleteEntry('Vaccination', '". $aVaccinationEntry['ID'] ."');\"", 1, "class='ohne_rahmen width_60px'");
					else
						HtmlLeerTd(1, "ohne_rahmen width_12px");	// Leeres Feld anzeigen

					HtmlTrClose();									// TR schliessen
				} // foreach
			}
		}

		echo "<script type='text/javascript'> nVacIdx  = ". json_encode($nVacIdx, JSON_THROW_ON_ERROR) ."; </script>";
		$nVacZeilen > 0 ? $nVacZeilen++ : "";
		echo "<script type='text/javascript'> nVacLine = ". json_encode($nVacZeilen, JSON_THROW_ON_ERROR) ."; </script>";
		echo "</TABLE>\n";

		echo "</TD>\n";												// Tabelle Links - ENDE

//---
//- Rechts
//---
		echo "<TD valign='top' class='width_50pr ohne_rahmen' style='background-color:Gainsboro;'>\n";


//---
//- WorkRelation
//---
		$aInputStruct = GetInputStructur("WorkRelation");
		echo "<TABLE class='width_100pr' id='WorkRelation' cellSpacing='0' cellPadding='0' border='1'>\n";
		HtmlEmptyTabColums($aInputStruct[0]['MaxTab'], "ohne_rahmen");	// Anz Tab formatieren

		HtmlTrOpen();
		HtmlMakeLabel($aInputStruct[0]['Structname'], "ohne_rahmen text_bold", "", $aInputStruct[0]['MaxTab']);

		HtmlTrClose();

		$nLine = 1;													// Line default = 1
		$nTab = 0;													// Tabanzahl default = 0
		HtmlTrOpen();												// TR oeffen

		foreach ($aInputStruct AS $nKey => $aInputStructEntry)
		{
			if ($nKey > 0)											// Erster Satz = Infos - Auslassen
			{
				NewInputLine($nLine, $aInputStruct, $nKey, $nTab);	// neue Zeile ?
				ShowStructure($aBerechtigung, $nBerID, $nMenuID, $aInputStruct, $nKey, $nTab, $nTabIndex, $aPcaspStamm, $sReadOnly, $aStatusOption, $sRoleID, $sMode, $nDsId);
			}
		} //foreach

		HtmlLeerTd(($aInputStruct[0]['MaxTab'] - $nTab), "ohne_rahmen");	// leere Tabs auffuellen
		HtmlTrClose();														// TR schliessen
		echo "</TABLE>\n";


//---
//- Language
//---
		$nLanguageZeilen = 0;
		$nMaxLangKey 	 = 0;

		$aInputStruct = GetInputStructur("Language");
		//DebugArray($aInputStruct, "aInputStruct");

		if ($sMode != "new")
		{
			$aLangDetails = GetPcaspLanguageDetails($aPcaspStamm[$nDefIdx]['ID'], 0);
			$nLanguageZeilen = is_countable($aLangDetails) ? count($aLangDetails) : 0;
			$nMaxLangKey = GetMaxLangKey($aPcaspStamm[$nDefIdx]['ID'], 0);
		}

		$nLangIdx = $nMaxLangKey > 0 ? $nMaxLangKey :  0;
		echo "<TABLE class='width_100pr' id='Lang' cellSpacing='0' cellPadding='0' border='1'>\n";

		HtmlTrOpen();												// Headline
		HtmlMakeLabel($aInputStruct[0]['Structname'],  "ohne_rahmen text_bold width_180px", "", 1);
		HtmlMakeLabel("fluent",		"ohne_rahmen text_bold width_70px", "", 1);
		HtmlMakeLabel("moderate",	"ohne_rahmen text_bold width_70px", "", 1);
		HtmlMakeLabel("basic",		"ohne_rahmen text_bold width_70px", "", 1);

		if ((($sRoleID == CLIENT_PMSC) || ($sRoleID == CLIENT_MRQ)) &&
			($aBerechtigung[$nBerID]['RW'] == 1) &&					// Schreibberechtigt
			($sReadOnly == false))
			HtmlMakeInputField("LangAdd", "button", "button_border", "Add", true, "", "", "onclick=\"javascript:AddRow(this, 'Lang');\"", 3, "class='ohne_rahmen text_right'");
		else
			HtmlLeerTd(3, "ohne_rahmen", "width:40%;");				// Leeres Feld anzeigen

		HtmlTrClose();

		if ($nLanguageZeilen > 0)
		{
			foreach ($aLangDetails AS $nLangKey => $aLangEntry)
			{
				$sLangFluent	= "";
				$sLangModerate	= "";
				$sLangBasic		= "";

				HtmlTrOpen();										// TR oeffen
				HtmlMakeInputField("Lang[". $aLangEntry['LangKey'] ."]", "text", "width_180px", $aLangEntry['Lang'], $sReadOnly, "", "", "", 1, "class='ohne_rahmen width_180px'");

				$bNurLesen 		= $sMode == "edit" ? false : true;	// Lese-/Schreibberechtigung

				if ($bNurLesen == true)
				{
					$sLangFluent 	= $aLangEntry['LangFluent']		== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
					$sLangModerate	= $aLangEntry['LangModerate']	== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
					$sLangBasic		= $aLangEntry['LangBasic']		== 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";

					HtmlMakeLabel($sLangFluent,		"ohne_rahmen text_bold width_70px", "", 1);
					HtmlMakeLabel($sLangModerate,	"ohne_rahmen text_bold width_70px", "", 1);
					HtmlMakeLabel($sLangBasic,		"ohne_rahmen text_bold width_70px", "", 1);
				}
				else
				{
					$sFluentChk 	= $aLangEntry['LangFluent']		== 1 ? " checked='checked' " : "";
					$sModerateChk	= $aLangEntry['LangModerate']	== 1 ? " checked='checked' " : "";
					$sBasicChk		= $aLangEntry['LangBasic']		== 1 ? " checked='checked' " : "";

					HtmlMakeInputField("LangQuali[". $aLangEntry['LangKey'] ."]", "radio", "ohne_rahmen text_norm", "Fluent", 	false, "", $sFluentChk, 	"", 1, "class='ohne_rahmen text_norm' style='text-align:center;'", "", false, 0, true, false);
					HtmlMakeInputField("LangQuali[". $aLangEntry['LangKey'] ."]", "radio", "ohne_rahmen text_norm", "Moderate",	false, "", $sModerateChk,	"", 1, "class='ohne_rahmen text_norm' style='text-align:center;'", "", false, 0, true, false);
					HtmlMakeInputField("LangQuali[". $aLangEntry['LangKey'] ."]", "radio", "ohne_rahmen text_norm", "Basic'",	false, "", $sBasicChk,		"", 1, "class='ohne_rahmen text_norm' style='text-align:center;'", "", false, 0, true, false);
				}
				HtmlLeerTd(3, "ohne_rahmen", "width:40%;");			// Leeres Feld anzeigen
				HtmlTrClose();										// TR schliessen
			} // foreach
		}

		echo "<script type='text/javascript'> nLangIdx  = ". json_encode($nLangIdx, JSON_THROW_ON_ERROR) ."; </script>";
		echo "<script type='text/javascript'> nLanguageZeilen = ". json_encode(($nLanguageZeilen), JSON_THROW_ON_ERROR) ."; </script>";
		echo "</TABLE>\n";


//---
//- Qualification
//---
		$nQualiZeilen = 0;
		$nMaxQualiKey = 0;
		$sReadOnly	= ((($sRoleID == CLIENT_PMSC) || ($sRoleID == CLIENT_MRQ)) && (($sMode == "edit") || ($sMode == "new"))) ? false : true;

		$aInputStruct = GetInputStructur("Qualification");
		$nPcaspId = $sMode != "new" ? $aPcaspStamm[$nDefIdx]['ID'] : 0;

		$aDefQualiDetails = GetPcaspFlagQualification($nPmscId, $nPcaspId, 1, 0);
		$aNewDefQualiDetails = GetNewPcaspFlagQualification($nPmscId, $nPcaspId, 1, 0);
		$aDefQualiDetails = array_merge($aDefQualiDetails, $aNewDefQualiDetails);
		$nDefQualiZeilen = count($aDefQualiDetails);

		if ($sMode != "new")
		{
			$aQualiDetails = GetPcaspQualificationDetails($aPcaspStamm[$nDefIdx]['ID'], 0);
			$nQualiZeilen = is_countable($aQualiDetails) ? count($aQualiDetails) : 0;
			$nMaxQualiKey = GetMaxQualificationKey($aPcaspStamm[$nDefIdx]['ID'], 0);
		}

		$nQualiIdx = $nMaxQualiKey > 0 ? $nMaxQualiKey :  0;


//---
//- Quali Default (International)
//---
		$aFlagReq = GetFlagstateReq(-1);
		$aQualiTypStamm = GetQualiTypStamm($nPcaspId, $aFlagReq[$nDefIdx]['ID']);
		$bFlagAktiv = $aQualiTypStamm[$nDefIdx]['Aktiv'];
		$bFlagApproved = $aQualiTypStamm[$nDefIdx]['Approved'];

		if (($bFlagAktiv == true) &&
			(count($aDefQualiDetails) == 0))
		{
			$aDefQualiDetails = GetPcaspFlagQualification(0, 0, 1, 0);
			$nDefQualiZeilen = is_countable($aDefQualiDetails) ? count($aDefQualiDetails) : 0;
		}

		echo "<TABLE class='width_100pr' id='DefQualification' cellSpacing='0' cellPadding='0' border='1'>\n";
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel($aFlagReq[$nDefIdx]['TypBezeichnung'],  "ohne_rahmen text_bold width_250px", "", 1);
		$bNurLesen 		= $sMode == "edit" ? false : true;			// Lese-/Schreibberechtigung

		if ($sReadOnly == false)
		{
			$bChkAktiv = $bFlagAktiv == true ? " checked " : "";
			$sJsAktiv = "onclick=\"javascript:SetFlagstateAktiv(this, '". $nMenuID ."', '". $nPmscId ."', '". $nPcaspId ."', '". $aFlagReq[$nDefIdx]['ID'] ."', '". $sOriginalFile ."', $nBack2Report, '". $nStammPmscId ."');\"";
			HtmlMakeLabel("active: ",  "ohne_rahmen text_bold width_90px", "", 1);
			HtmlMakeInputField("FsAktiv", "checkbox", "width_90px", $bFlagAktiv, $bNurLesen, "", $bChkAktiv, $sJsAktiv, 1, "class='ohne_rahmen width_90px'");

			if (($sRoleID == CLIENT_MRQ) &&							// MRQ
				($bNurLesen == false))								// darf aendern
			{
				$bChkApproved = $bFlagApproved == true ? " checked " : "";
				$sJsApproved = "onclick=\"javascript:SetFlagstateApproved(this, '". $nMenuID ."', '". $nPmscId ."', '". $nPcaspId ."', '". $aFlagReq[$nDefIdx]['ID'] ."', '". $sOriginalFile ."', $nBack2Report, '". $nStammPmscId ."');\"";
				HtmlMakeLabel("approved: ",  "ohne_rahmen text_bold width_60px", "", 1);
				HtmlMakeInputField("FsApproved", "checkbox", "width_60px", $bFlagApproved, $bNurLesen, "", $bChkApproved, $sJsApproved, 1, "class='ohne_rahmen width_60px'");
			}
			else
			{
				$sApprovedText = $bFlagApproved == true ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
				HtmlMakeLabel("approved: ",  "ohne_rahmen text_bold width_60px", "", 1);
				HtmlMakeLabel($sApprovedText,  "ohne_rahmen text_bold width_60px", "", 1);
			}
		}
		else
		{
			$sAktivText = $bFlagAktiv == true ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
			HtmlMakeLabel("active: ",   "ohne_rahmen text_bold width_90px", "", 1);
			HtmlMakeLabel($sAktivText,  "ohne_rahmen text_bold width_90px", "", 1);

			if (($sRoleID == CLIENT_MRQ) &&							// MRQ
				($bNurLesen == false))								// darf aendern
			{
				$bChkApproved = $bFlagApproved == true ? " checked " : "";
				$sJsApproved = "onclick=\"javascript:SetFlagstateApproved(this, '". $nMenuID ."', '". $nPmscId ."', '". $nPcaspId ."', '". $aFlagReq[$nDefIdx]['ID'] ."', '". $sOriginalFile ."', $nBack2Report, '". $nStammPmscId ."');\"";
				HtmlMakeLabel("approved: ",  "ohne_rahmen text_bold width_60px", "", 1);
				HtmlMakeInputField("FsApproved", "checkbox", "width_60px", $bFlagApproved, $bNurLesen, "", $bChkApproved, $sJsApproved, 1, "class='ohne_rahmen width_60px'");
			}
			else
			{
				$sApprovedText = $bFlagApproved == true ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
				HtmlMakeLabel("approved: ",  "ohne_rahmen text_bold width_60px", "", 1);
				HtmlMakeLabel($sApprovedText,  "ohne_rahmen text_bold width_60px", "", 1);
			}
		}


		if ($_SESSION['FlagBox'][$aFlagReq[$nDefIdx]['ID']]['OnOff'] == 1)
		{
			$nViewFlagBox = 0;
			$sJsPM = "onclick=\"javascript:FlagReqView('". $nMenuID ."', '". $sOriginalFile ."', '". $sMode ."', '". $nPmscId ."', '". $nPcaspId ."', '". $aFlagReq[$nDefIdx]['ID'] ."', '". $nBack2Report ."', '". $nViewFlagBox ."');\"";
			$sButtonText = "<img src='images/MinusButton.png' width='30px' border='0' ". $sJsPM .">";
		}
		else
		{
			$nViewFlagBox = 1;
			$sJsPM = "onclick=\"javascript:FlagReqView('". $nMenuID ."', '". $sOriginalFile ."', '". $sMode ."', '". $nPmscId ."', '". $nPcaspId ."', '". $aFlagReq[$nDefIdx]['ID'] ."', '". $nBack2Report ."', '". $nViewFlagBox ."');\"";
			$sButtonText = "<img src='images/PlusButton.png' width='30px' border='0' ". $sJsPM .">";
		} 			

		HtmlMakeLabel("view: ",  "ohne_rahmen text_bold width_30px", "", 1);
		HtmlMakeLabel($sButtonText,  "ohne_rahmen text_bold width_10px", "", 1);
		HtmlTrClose();												// TR Schliessen

		if ($_SESSION['FlagBox'][$aFlagReq[$nDefIdx]['ID']]['OnOff'] == 1)
		{
			HtmlTrOpen();											// Headline
			HtmlMakeLabel($aInputStruct[0]['Structname'],  "ohne_rahmen text_bold width_250px", "", 1);
			HtmlMakeLabel("Valid From",  "ohne_rahmen text_bold width_90px", "", 1);
			HtmlMakeLabel("Until", 		 "ohne_rahmen text_bold width_90px", "", 1);
			HtmlMakeLabel("Document", 	 "ohne_rahmen text_bold width_60px", "", 1);
			HtmlMakeLabel("Approved", 	 "ohne_rahmen text_bold width_60px", "", 1);

			if ((($sRoleID == CLIENT_PMSC) || ($sRoleID == CLIENT_MRQ)) &&
				($aBerechtigung[$nBerID]['RW'] == 1) &&				// Schreibberechtigt
				($sReadOnly == false))
				HtmlMakeInputField("QualiAdd", "button", "button_border", "Add", true, "", "", "onclick=\"javascript:AddRow(this, 'Qualification');\"", 2, "class='ohne_rahmen text_right' style='width:1%;'");
			else
				HtmlLeerTd(2, "ohne_rahmen");						// Leeres Feld anzeigen

			HtmlTrClose();											// TR schliessen

			foreach ($aDefQualiDetails AS $nDefQualiKey => $aDefQualiEntry)
			{
				$nFlagQualiId = $aDefQualiEntry['ID'] == "" ? $aDefQualiEntry['NewID'] : $aDefQualiEntry['QualiID'];

				HtmlTrOpen();										// TR oeffen
				HtmlMakeInputField("DefMdId[". $nDefQualiKey ."]", "hidden", "", $nFlagQualiId, true, "", "", "", 1);
				HtmlMakeInputField("DefQualification[". $nDefQualiKey ."]", "text", "width_250px", $aDefQualiEntry['QualiBezeichnung'], true, "", "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($aDefQualiEntry['QualiBezeichnung'])) ."');\" onmouseout='UnTip();'", 1, "class='ohne_rahmen width_250px'");
				$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('DefQualiValidFrom[". $nDefQualiKey ."]')\"><img src='images/calendar.png' border='0'></a>" : "";
				HtmlMakeInputField("DefQualiValidFrom[". $nDefQualiKey ."]", "text", "width_70px", $aDefQualiEntry['ValidFrom'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_90px'", $sTdAddText);
				$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('DefQualiUntil[". $nDefQualiKey ."]')\"><img src='images/calendar.png' border='0'></a>" : "";
				HtmlMakeInputField("DefQualiUntil[". $nDefQualiKey ."]", "text", "width_70px", $aDefQualiEntry['Until'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_90px'", $sTdAddText);
				HtmlMakeInputField("DefQualiId[". $nDefQualiKey ."]", 	"hidden", "", 			$nFlagQualiId, true, "", "", "", 1);
				HtmlMakeInputField("DefTypId[". $nDefQualiKey ."]", 	"hidden", "", 			$aDefQualiEntry['QualiTypID'], true, "", "", "", 1);

				if ($aDefQualiEntry['QualiFileName'] != "")
					HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $aDefQualiEntry['QualiFileName'], 15, 15, $nPmscId), "width_60px ohne_rahmen text_norm", "text-align:center;");
				else
					HtmlLeerTd(1, "ohne_rahmen");					// Leeres Feld anzeigen

				$bNurLesen = $sMode == "edit" ? false : true;		// Lese-/Schreibberechtigung	

				if (($sRoleID != CLIENT_MRQ) ||
					($bNurLesen == true))
				{
					$sText = $aDefQualiEntry['QualiApproved'] == 1 ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
					HtmlMakeLabel($sText, "ohne_rahmen text_norm width_60px", "text-align:center;");
				}
				else
				{
					$bChk = $aDefQualiEntry['QualiApproved'] == 1 ? " checked " : "";
					HtmlMakeInputField("DefQualiApproved[". $nDefQualiKey ."]", "checkbox", "width_60px", $aDefQualiEntry['QualiApproved'], $bNurLesen, "", $bChk, "", 1, "class='ohne_rahmen width_60px'");
				}

				$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."','PCASP_DEFQUALI', '". $nFlagQualiId ."', '". $sOriginalFile ."', '". $aPcaspStamm[$nDefIdx]['ID'] ."', '". $aDefQualiEntry['QualiTypID'] ."');\"";
				$bUpload == true ? $bShowButton = true : $bShowButton = false;

				if ($bShowButton == true)
					HtmlMakeInputField("DefQualiUpl", "button", "button_border width_60px", "Upload", true, "", "", $sJs, $nInputCols, "class='ohne_rahmen width_60px'");
				else
					HtmlLeerTd(1, "ohne_rahmen");					// Leeres Feld anzeigen

				HtmlLeerTd(1, "ohne_rahmen");						// Leeres Feld anzeigen
				HtmlTrClose();										// TR schliessen
			} // foreach

			echo "</TABLE>\n";
		}


//---
//- Quali Eigene
//---
		if ($_SESSION['FlagBox'][$aFlagReq[$nDefIdx]['ID']]['OnOff'] == 1)
		{
			echo "<TABLE class='width_100pr' id='Qualification' cellSpacing='0' cellPadding='0' border='1'>\n";
			HtmlTrOpen();											// TR oeffnen
			HtmlMakeLabel("",  "ohne_rahmen text_bold width_250px", "", 1);
			HtmlMakeLabel("",  "ohne_rahmen text_bold width_90px", "", 1);
			HtmlMakeLabel("",  "ohne_rahmen text_bold width_90px", "", 1);
			HtmlMakeLabel("",  "ohne_rahmen text_bold width_60px", "", 1);
			HtmlMakeLabel("",  "ohne_rahmen text_bold width_60px", "", 1);
			HtmlMakeLabel("",  "ohne_rahmen text_bold width_30px", "", 1);
			HtmlMakeLabel("",  "ohne_rahmen text_bold width_10px", "", 1);
			HtmlTrClose();											// TR schliessen

			if ($nQualiZeilen > 0)
			{
				foreach ($aQualiDetails AS $nQualiKey => $aQualiEntry)
				{
					HtmlTrOpen();									// TR oeffen
					HtmlMakeInputField("Qualification[". $aQualiEntry['QualiKey'] ."]", "text", "width_250px", $aQualiEntry['Qualification'], $sReadOnly, "", "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($aQualiEntry['Qualification'])) ."');\" onmouseout='UnTip();'", 1, "class='ohne_rahmen width_250px'");
					$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('QualiValidFrom[". $aQualiEntry['QualiKey'] ."]')\"><img src='images/calendar.png' border='0'></a>" : "";
					HtmlMakeInputField("QualiValidFrom[". $aQualiEntry['QualiKey'] ."]", "text", "width_70px", $aQualiEntry['QualiValidFrom'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_90px'", $sTdAddText);
					$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('QualiUntil[". $aQualiEntry['QualiKey'] ."]')\"><img src='images/calendar.png' border='0'></a>" : "";
					HtmlMakeInputField("QualiUntil[". $aQualiEntry['QualiKey'] ."]", "text", "width_70px", $aQualiEntry['QualiUntil'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_90px'", $sTdAddText);

					if ($aQualiEntry['QualiFileName'] != "")
						HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $aQualiEntry['QualiFileName'], 15, 15, $nPmscId), "width_60px ohne_rahmen text_norm", "text-align:center;");
					else
						HtmlLeerTd(1, "ohne_rahmen");				// Leeres Feld anzeigen

					$bNurLesen = $sMode == "edit" ? false : true;	// Lese-/Schreibberechtigung	

					if (($sRoleID != CLIENT_MRQ) ||
						($bNurLesen == true))
					{
						$sText = $aQualiEntry['QualiApproved'] == 1 ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
						HtmlMakeLabel($sText, "ohne_rahmen text_norm width_60px", "text-align:center;");
					}
					else
					{
						$bChk = $aQualiEntry['QualiApproved'] == 1 ? " checked " : "";
						HtmlMakeInputField("QualiApproved[". $aQualiEntry['QualiKey'] ."]", "checkbox", "width_60px", $aQualiEntry['QualiApproved'], $bNurLesen, "", $bChk, "", 1, "class='ohne_rahmen width_60px'");
					}

					$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."','PCASP_QUALI', '". $nDsId ."', '". $sOriginalFile ."', '". $aQualiEntry['ID'] ."');\"";
					$bUpload == true ? $bShowButton = true : $bShowButton = false;

					if ($bShowButton == true)
						HtmlMakeInputField("QualiUpl", "button", "button_border width_60px", "Upload", true, "", "", $sJs, $nInputCols, "class='ohne_rahmen width_60px'");
					else
						HtmlLeerTd(1, "ohne_rahmen");				// Leeres Feld anzeigen

					if ($bUpload == true)							// Delete erlaubt
						HtmlMakeInputField("QualiDel", "button", "button_border width_60px", "Delete", true, "", "", "onclick=\"javascript:DeleteEntry('Qualification', '". $aQualiEntry['ID'] ."');\"", 1, "class='ohne_rahmen width_60px'");
					else
						HtmlLeerTd(1, "ohne_rahmen");				// Leeres Feld anzeigen

					HtmlTrClose();									// TR schliessen
				} // foreach
			}

			echo "<script type='text/javascript'> nQualiIdx  = ". json_encode($nQualiIdx, JSON_THROW_ON_ERROR) ."; </script>";
			echo "<script type='text/javascript'> nQualiLine = ". json_encode($nQualiZeilen, JSON_THROW_ON_ERROR) ."; </script>";
			echo "</TABLE>\n";
		}


//---
//- Flagstate requirements
//---
		$aFlagReq = GetFlagstateReq();
		//DebugArray($aFlagReq, "MyPcasp - ". __FUNCTION__ ." - ". __LINE__ ." - aFlagReq", DEBUG_LOGFILE);

		$bNurLesen 		= $sMode == "edit" ? false : true;			// Lese-/Schreibberechtigung

		foreach ($aFlagReq AS $aFlagReqEntry)
		{
			$aQualiTypStamm = GetQualiTypStamm($nPcaspId, $aFlagReqEntry['ID']);
			$bFlagAktiv = $aQualiTypStamm[$nDefIdx]['Aktiv'];
			$bFlagApproved = $aQualiTypStamm[$nDefIdx]['Approved'];
			$sFlagImage = "<img src='images/flags/tiny/". $aFlagReqEntry['flag'] ."' title='". $aFlagReqEntry['flag'] ."' alt='". $aFlagReqEntry['flag'] ."' border=0>";
			echo "<TABLE class='width_100pr' id='Section10' cellSpacing='0' cellPadding='0' border='1'>\n";

			HtmlTrOpen();											// TR Oeffnen
			HtmlMakeLabel($sFlagImage." ".$aFlagReqEntry['TypBezeichnung'],  "ohne_rahmen text_bold width_250px", "", 1);

			if ($sReadOnly == false)
			{
				$bChkAktiv = $bFlagAktiv == true ? " checked " : "";
				$sJsAktiv = "onclick=\"javascript:SetFlagstateAktiv(this, '". $nMenuID ."', '". $nPmscId ."', '". $nPcaspId ."', '". $aFlagReqEntry['ID'] ."', '". $sOriginalFile ."', $nBack2Report, '". $nStammPmscId ."');\"";
				HtmlMakeLabel("active: ",  "ohne_rahmen text_bold width_90px", "", 1);
				HtmlMakeInputField("FsAktiv", "checkbox", "width_90px", $bFlagAktiv, $bNurLesen, "", $bChkAktiv, $sJsAktiv, 1, "class='ohne_rahmen width_90px'");

				if (($sRoleID == CLIENT_MRQ) &&						// MRQ
					($bNurLesen == false))							// darf aendern
				{
					$bChkApproved = $bFlagApproved == true ? " checked " : "";
					$sJsApproved = "onclick=\"javascript:SetFlagstateApproved(this, '". $nMenuID ."', '". $nPmscId ."', '". $nPcaspId ."', '". $aFlagReqEntry['ID'] ."', '". $sOriginalFile ."', $nBack2Report, '". $nStammPmscId ."');\"";
					HtmlMakeLabel("approved: ",  "ohne_rahmen text_bold width_60px", "", 1);
					HtmlMakeInputField("FsApproved", "checkbox", "width_60px", $bFlagApproved, $bNurLesen, "", $bChkApproved, $sJsApproved, 1, "class='ohne_rahmen width_60px'");
				}
				else
				{
					$sApprovedText = $bFlagApproved == true ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
					HtmlMakeLabel("approved: ",  "ohne_rahmen text_bold width_60px", "", 1);
					HtmlMakeLabel($sApprovedText,  "ohne_rahmen text_bold width_60px", "", 1);
				}
			}
			else
			{
				$sAktivText = $bFlagAktiv == true ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
				HtmlMakeLabel("active: ",  "ohne_rahmen text_bold width_90px", "", 1);
				HtmlMakeLabel($sAktivText, "ohne_rahmen text_bold width_90px", "", 1);

				if (($sRoleID == CLIENT_MRQ) &&						// MRQ
					($bNurLesen == false))							// darf aendern
				{
					$bChkApproved = $bFlagApproved == true ? " checked " : "";
					$sJsApproved = "onclick=\"javascript:SetFlagstateApproved(this, '". $nMenuID ."', '". $nPmscId ."', '". $nPcaspId ."', '". $aFlagReqEntry['ID'] ."', '". $sOriginalFile ."', $nBack2Report, '". $nStammPmscId ."');\"";
					HtmlMakeLabel("approved: ",  "ohne_rahmen text_bold width_60px", "", 1);
					HtmlMakeInputField("FsApproved", "checkbox", "width_60px", $bFlagApproved, $bNurLesen, "", $bChkApproved, $sJsApproved, 1, "class='ohne_rahmen width_60px'");
				}
				else
				{
					$sApprovedText = $bFlagApproved == true ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
					HtmlMakeLabel("approved: ",  "ohne_rahmen text_bold width_60px", "", 1);
					HtmlMakeLabel($sApprovedText,  "ohne_rahmen text_bold width_60px", "", 1);
				}
			}

			if ($_SESSION['FlagBox'][$aFlagReqEntry['ID']]['OnOff'] == 1)
			{
				$nViewFlagBox = 0;
				$sJsPM = "onclick=\"javascript:FlagReqView('". $nMenuID ."', '". $sOriginalFile ."', '". $sMode ."', '". $nPmscId ."', '". $nPcaspId ."', '". $aFlagReqEntry['ID'] ."', '". $nBack2Report ."', '". $nViewFlagBox ."');\"";
				$sButtonText = "<img src='images/MinusButton.png' width='30px' border='0' ". $sJsPM .">";
			}
			else
			{
				$nViewFlagBox = 1;
				$sJsPM = "onclick=\"javascript:FlagReqView('". $nMenuID ."', '". $sOriginalFile ."', '". $sMode ."', '". $nPmscId ."', '". $nPcaspId ."', '". $aFlagReqEntry['ID'] ."', '". $nBack2Report ."', '". $nViewFlagBox ."');\"";
				$sButtonText = "<img src='images/PlusButton.png' width='30px' border='0' ". $sJsPM .">";
			}
			HtmlMakeLabel("view: ",  "ohne_rahmen text_bold width_30px", "", 1);
			HtmlMakeLabel($sButtonText,  "ohne_rahmen text_bold width_10px", "", 1);
			HtmlTrClose();											// TR Schliessen

			if ($_SESSION['FlagBox'][$aFlagReqEntry['ID']]['OnOff'] == 1)
			{
				$nPcaspId = $sMode != "new" ? $aPcaspStamm[$nDefIdx]['ID'] : 0;
				$aFlagQuali = GetPcaspFlagQualification($nPmscId, $nPcaspId, $aFlagReqEntry['ID']);
				$aNewFlagQuali = GetNewPcaspFlagQualification($nPmscId, $nPcaspId, $aFlagReqEntry['ID']);
				$aFlagQuali = array_merge($aFlagQuali, $aNewFlagQuali);

				if (count($aFlagQuali) == 0)
					$aFlagQuali = GetFlagQualificationById($aFlagReqEntry['ID']);

				HtmlTrOpen();										// Headline
				HtmlMakeLabel("Qualification",  "ohne_rahmen text_bold width_250px", "", 1);
				HtmlMakeLabel("Valid From",  	"ohne_rahmen text_bold width_90px", "", 1);
				HtmlMakeLabel("Until", 		 	"ohne_rahmen text_bold width_90px", "", 1);
				HtmlMakeLabel("Document", 	 	"ohne_rahmen text_bold width_60px", "", 1);
				HtmlMakeLabel("Approved", 	 	"ohne_rahmen text_bold width_60px", "", 1);
				HtmlMakeLabel("",  "ohne_rahmen text_bold width_30px", "", 1);
				HtmlMakeLabel("",  "ohne_rahmen text_bold width_10px", "", 1);
				HtmlTrClose();										// TR schliessen

				foreach ($aFlagQuali AS $nFlagQualiKey => $aFlagQualiEntry)
				{
					$nFlagQualiId = $aFlagQualiEntry['ID'] == "" ? $aFlagQualiEntry['NewID'] : $aFlagQualiEntry['QualiID'];

					HtmlTrOpen();									// TR oeffen
					HtmlMakeInputField("FlagQualiId[". $nFlagQualiKey ."]", 			"hidden", "", 			$nFlagQualiId, true, "", "", "", 1);
					HtmlMakeInputField("FlagTypId[". $nFlagQualiKey ."]", 				"hidden", "", 			$aFlagReqEntry['ID'], true, "", "", "", 1);
					HtmlMakeInputField("FlagQualiBezeichnung[". $nFlagQualiKey ."]",	"text", "width_250px", 	$aFlagQualiEntry['QualiBezeichnung'], true, "", "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($aFlagQualiEntry['QualiBezeichnung'])) ."');\" onmouseout='UnTip();'", 1, "class='ohne_rahmen width_250px'");
					$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('FlagQualiValidFrom[". $nFlagQualiKey ."]')\"><img src='images/calendar.png' border='0'></a>" : "";
					HtmlMakeInputField("FlagQualiValidFrom[". $nFlagQualiKey ."]", 		"text", "width_70px", 	$aFlagQualiEntry['ValidFrom'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_90px'", $sTdAddText);
					$sTdAddText = $sReadOnly == false ? "<a href=\"javascript:OpenKalender('FlagQualiUntil[". $nFlagQualiKey ."]')\"><img src='images/calendar.png' border='0'></a>" : "";
					HtmlMakeInputField("FlagQualiUntil[". $nFlagQualiKey ."]", 			"text", "width_70px", 	$aFlagQualiEntry['Until'], $sReadOnly, "", "", $sJsDatum, 1, "class='ohne_rahmen width_90px'", $sTdAddText);

					if ($aFlagQualiEntry['QualiFileName'] != "")
						HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $aFlagQualiEntry['QualiFileName'], 15, 15, $nPmscId), "width_60px ohne_rahmen text_norm", "text-align:center;");
					else
						HtmlLeerTd(1, "ohne_rahmen");				// Leeres Feld anzeigen

					$bNurLesen = $sMode == "edit" ? false : true;	// Lese-/Schreibberechtigung	

					if (($sRoleID != CLIENT_MRQ) ||
						($bNurLesen == true))
					{
						$sText = $aFlagQualiEntry['QualiApproved'] == 1 ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
						HtmlMakeLabel($sText, "ohne_rahmen text_norm width_60px", "text-align:center;");
					}
					else
					{
						$bChk = $aFlagQualiEntry['QualiApproved'] == 1 ? " checked " : "";
						HtmlMakeInputField("FlagQualiApproved[". $nFlagQualiKey ."]", "checkbox", "width_60px", $aFlagQualiEntry['QualiApproved'], $bNurLesen, "", $bChk, "", 1, "class='ohne_rahmen width_60px'");
					}

					$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."', 'PCASP_QUALIFLAG', '". $nFlagQualiId ."', '". $sOriginalFile ."', '". $aPcaspStamm[$nDefIdx]['ID'] ."', '". $aFlagQualiEntry['QualiTypID'] ."');\"";
					$bUpload == true ? $bShowButton = true : $bShowButton = false;

					if ($bShowButton == true)
						HtmlMakeInputField("DefS10Upl", "button", "button_border width_60px", "Upload", true, "", "", $sJs, 2, "class='ohne_rahmen width_60px'");
					else
						HtmlLeerTd(2, "ohne_rahmen");				// Leeres Feld anzeigen

					HtmlTrClose();									// TR schliessen
				} // foreach
			}
			echo "</TABLE>\n";

		} // foreach


//---
//- MrqApproval
//---
		$aInputStruct = GetInputStructur("MrqApproval");
		echo "<TABLE class='width_100pr' id='MrqApproval' cellSpacing='0' cellPadding='0' border='1'>\n";
		HtmlEmptyTabColums($aInputStruct[0]['MaxTab'], "ohne_rahmen");	// Anz Tab formatieren

		HtmlTrOpen();
		HtmlMakeLabel($aInputStruct[0]['Structname'], "ohne_rahmen text_bold", "", $aInputStruct[0]['MaxTab']);
		HtmlTrClose();

		$nLine = 1;													// Line default = 1
		$nTab = 0;													// Tabanzahl default = 0
		HtmlTrOpen();												// TR oeffen

		foreach ($aInputStruct AS $nKey => $aInputStructEntry)
		{
			if ($nKey > 0)											// Erster Satz = Infos - Auslassen
			{
				NewInputLine($nLine, $aInputStruct, $nKey, $nTab);	// neue Zeile ?
				ShowStructure($aBerechtigung, $nBerID, $nMenuID, $aInputStruct, $nKey, $nTab, $nTabIndex, $aPcaspStamm, $sReadOnly, $aStatusOption, $sRoleID, $sMode, $nDsId);
			}
		} //foreach

		HtmlLeerTd(($aInputStruct[0]['MaxTab'] - $nTab), "ohne_rahmen");	// leere Tabs auffuellen
		HtmlTrClose();														// TR schliessen
		echo "</TABLE>\n";

		echo "</TD>\n";													// Tabelle Rechts - ENDE
		HtmlTrClose();

 	} // Mode != new


//---
//- Hauptrahmen Ende
//---
	echo "</TABLE>\n";
	echo "</TD>\n";
	HtmlTrClose();
} // PcaspStammOut()


//---------------------------------------------------------------------------
//- Name		:	DeaktivatePcasp											-
//- Descript	:	PCASP aktivieren / deaktivieren							-
//- Args		:	(int)	 $sDsId			- Datensatz (PCASP) ID			-
//-					(int)	 $nWay			- Aktivieren / Deaktivieren		-
//-					(array)	 $aPostData		- POST Daten					-
//- Ret-Values	:	keine (void)											-
//- created		:	14.11.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function DeaktivatePcasp($sDsId, $nWay, $aPostData)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData);										// Debugausgabe des Arrays
	}

	$sSqlRemPcasp = 	"	UPDATE		PcaspStammdaten
							SET			PcaspAktiv = ". $nWay ."
							WHERE		ID = ". $sDsId ."
						;";
	//ProtocN("MyPcasp: sSqlRemPcasp", $sSqlRemPcasp, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)										// Speichern aktiviert ?
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSqlRemPcasp);
		unset($db);

		if ($aDbResult == false)									// Query fehler
		{
			ProtocN("MyPcasp - PcaspStammSave: Problems occurred when saving", $sSqlRemPcasp, false, __FUNCTION__, __LINE__, "Err.log");
		}
	}
	else
		ProtocN("MyPcasp: sSqlRemPcasp", $sSqlRemPcasp, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
} // DeaktivatePcasp()


//---------------------------------------------------------------------------
//- Name		:	GetInputStructur										-
//- Descript	:	Array mit Eingabefeldinformationen erstellen			-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array) $aStructLabel	- Array mit Inputfeld Infos		-
//- created		:	30.08.2013 - B. Fischer									-
//- change		:	19.12.2013 - B. Fischer									-
//-						- $aPassportDetails  ViewPass + UploadPass zugefuegt-
//-					 4.02.2014 - B. Fischer									-
//-						- aJobsDone -> aMrqApproval umbenannt				-
//-						- Cols aufgeteilt in LabelCols + InputCols			-
//-					 6.02.2014 - B. Fischer									-
//-						- aVisa zugefuegt									-
//-						- $aQualification zugefuegt							-
//-					 7.03.2014 - B. Fischer									-
//-						- $aSection10 zugefuegt								-
//-					 6.05.2014 - B. Fischer									-
//-						- $aSeamansbook zugefuegt							-
//-					13.06.2014 - B. Fischer									-
//-						- Jobs Feldnamen geaendert							-
//-					23.06.2014 - B. Fischer									-
//-						- $aWorkRelation No Jobs auskommentiert				-
//-					19.08.2014 - B. Fischer									-
//-						- $aPassportDetails2 zugefuegt						-
//-						- $aVisa2 zugefuegt									-
//-					24.09.2014 - B. Fischer									-
//-						- $aFlagstate zugefuegt								-
//-					30.09.2014 - B. Fischer									-
//-						- $aLanguage zugefuegt								-
//-					 9.10.2014 - B. Fischer									-
//-						- PmscRemark in a$MrqApproval zugefuegt				-
//-					 7.11.2014 - B. Fischer									-
//-						- $aCV (Lebenslauf)	zugefuegt						-
//---------------------------------------------------------------------------

function GetInputStructur($sStructName)
{
	$aStructLabel = "a".$sStructName;


//---
//- aWorkRelation
//---
	$aWorkRelation = [];
	$aWorkRelation[0]['Structname'] = "Work Relation";
	$aWorkRelation[0]['MaxTab'] 	= 4;

	$aWorkRelation[1]['FName'] 		= "Employee since";
	$aWorkRelation[1]['DbName']		= "EmployeeSince";
	$aWorkRelation[1]['Size'] 		= 70;
	$aWorkRelation[1]['Type']		= "Date";
	$aWorkRelation[1]['Line']		= 1;

//	$aWorkRelation[2]['FName']		= "No. Jobs";
//	$aWorkRelation[2]['DbName']		= "EmployeeNrJobs";
//	$aWorkRelation[2]['Size'] 		= 30;
//	$aWorkRelation[2]['Type']		= "Number";
//	$aWorkRelation[2]['Line']		= 1;

	$aWorkRelation[3]['FName']		= "Contractor since";
	$aWorkRelation[3]['DbName']		= "ContractorSince";
	$aWorkRelation[3]['Size'] 		= 70;
	$aWorkRelation[3]['Type']		= "Date";
	$aWorkRelation[3]['Line']		= 1;

//	$aWorkRelation[4]['FName']		= "No. Jobs";
//	$aWorkRelation[4]['DbName']		= "ContractorNrJobs";
//	$aWorkRelation[4]['Size'] 		= 30;
//	$aWorkRelation[4]['Type']		= "Number";
//	$aWorkRelation[4]['Line']		= 2;

	$aWorkRelation[5]['FName']		= "Email address";
	$aWorkRelation[5]['DbName']		= "EmailAdr";
	$aWorkRelation[5]['Size'] 		= 150;
	$aWorkRelation[5]['Type']		= "Text";
	$aWorkRelation[5]['Line']		= 2;

	$aWorkRelation[6]['FName']		= "Mobile phone";
	$aWorkRelation[6]['DbName']		= "MobilePhone";
	$aWorkRelation[6]['Size'] 		= 110;
	$aWorkRelation[6]['Type']		= "Text";
	$aWorkRelation[6]['Line']		= 2;

//	$aWorkRelation[7]['FName']		= "DateIssued";
//	$aWorkRelation[7]['DbName']		= "DateIssued";
//	$aWorkRelation[7]['Size'] 		= 70;
//	$aWorkRelation[7]['Type']		= "Date";
//	$aWorkRelation[7]['Line']		= 5;
//	$aWorkRelation[8]['FName']		= "Valid until";
//	$aWorkRelation[8]['DbName']		= "ValidUntil";
//	$aWorkRelation[8]['Size'] 		= 70;
//	$aWorkRelation[8]['Type']		= "Date";
//	$aWorkRelation[8]['Line']		= 6;


//---
//- aPassportDetails - Pass 1
//---
	$aPassportDetails = [];
	$aPassportDetails[0]['Structname']	= "Passport 1 Details";
	$aPassportDetails[0]['MaxTab'] 		= 4;

	$aPassportDetails[1]['FName']		= "Family Name";
	$aPassportDetails[1]['DbName']		= "FamilyName";
	$aPassportDetails[1]['Size']		= 200;
	$aPassportDetails[1]['Type']		= "Text";
	$aPassportDetails[1]['Line']		= 1;

	$aPassportDetails[2]['FName']		= "Given Names";
	$aPassportDetails[2]['DbName']		= "GivenNames";
	$aPassportDetails[2]['Size']		= 200;
	$aPassportDetails[2]['Type']		= "Text";
	$aPassportDetails[2]['Line']		= 1;

	$aPassportDetails[3]['FName'] 		= "Date of Birth";
	$aPassportDetails[3]['DbName']		= "Birthday";
	$aPassportDetails[3]['Size'] 		= 70;
	$aPassportDetails[3]['Type']		= "Date";
	$aPassportDetails[3]['Line']		= 2;

	$aPassportDetails[4]['FName']		= "Place of Birth";
	$aPassportDetails[4]['DbName']		= "Birthplace";
	$aPassportDetails[4]['Size'] 		= 200;
	$aPassportDetails[4]['Type']		= "Text";
	$aPassportDetails[4]['Line']		= 2;

	$aPassportDetails[5]['FName']		= "Nationality at Birth";
	$aPassportDetails[5]['DbName']		= "BirthNationality";
	$aPassportDetails[5]['Size'] 		= 200;
	$aPassportDetails[5]['Type']		= "Text";
	$aPassportDetails[5]['Line']		= 3;

	$aPassportDetails[6]['FName']		= "Nationality Now";
	$aPassportDetails[6]['DbName']		= "NowNationality";
	$aPassportDetails[6]['Size'] 		= 200;
	$aPassportDetails[6]['Type']		= "Text";
	$aPassportDetails[6]['Line']		= 3;

	$aPassportDetails[7]['FName']		= "Passport number";
	$aPassportDetails[7]['DbName']		= "PassportNumber";
	$aPassportDetails[7]['Size'] 		= 200;
	$aPassportDetails[7]['Type']		= "Text";
	$aPassportDetails[7]['Line']		= 4;

	$aPassportDetails[8]['FName']		= "Place Issued";
	$aPassportDetails[8]['DbName']		= "PlaceIssued";
	$aPassportDetails[8]['Size'] 		= 200;
	$aPassportDetails[8]['Type']		= "Text";
	$aPassportDetails[8]['Line']		= 4;

	$aPassportDetails[9]['FName']		= "Date Issued";
	$aPassportDetails[9]['DbName']		= "PassDateIssued";
	$aPassportDetails[9]['Size'] 		= 70;
	$aPassportDetails[9]['Type']		= "Date";
	$aPassportDetails[9]['Line']		= 5;

	$aPassportDetails[10]['FName']		= "Valid until";
	$aPassportDetails[10]['DbName']		= "PassValidUntil";
	$aPassportDetails[10]['Size'] 		= 70;
	$aPassportDetails[10]['Type']		= "Date";
	$aPassportDetails[10]['Line']		= 5;

	$aPassportDetails[11]['FName']		= "Passport";
	$aPassportDetails[11]['DbName']		= "";
	$aPassportDetails[11]['Size'] 		= 80;
	$aPassportDetails[11]['Type']		= "Label";
	$aPassportDetails[11]['Line']		= 6;

	$aPassportDetails[12]['FName']		= "View";
	$aPassportDetails[12]['DbName']		= "ViewPass";
	$aPassportDetails[12]['Size'] 		= 80;
	$aPassportDetails[12]['Type']		= "Button";
	$aPassportDetails[12]['Line']		= 6;

	$aPassportDetails[13]['FName']		= "Upload";
	$aPassportDetails[13]['DbName']		= "UploadPass";
	$aPassportDetails[13]['Size'] 		= 80;
	$aPassportDetails[13]['Type']		= "Button";
	$aPassportDetails[13]['Line']		= 6;
	$aPassportDetails[13]['InputCols']	= 2;


//---
//- aPassportDetails - Pass 2
//---
	$aPassportDetails2 = [];
	$aPassportDetails2[0]['Structname']	= "Passport 2 Details";
	$aPassportDetails2[0]['MaxTab'] 	= 4;

	$aPassportDetails2[1]['FName']		= "Passport number";
	$aPassportDetails2[1]['DbName']		= "PassportNumber2";
	$aPassportDetails2[1]['Size'] 		= 200;
	$aPassportDetails2[1]['Type']		= "Text";
	$aPassportDetails2[1]['Line']		= 1;

	$aPassportDetails2[2]['FName']		= "Place Issued";
	$aPassportDetails2[2]['DbName']		= "PlaceIssued2";
	$aPassportDetails2[2]['Size'] 		= 200;
	$aPassportDetails2[2]['Type']		= "Text";
	$aPassportDetails2[2]['Line']		= 1;

	$aPassportDetails2[3]['FName']		= "Date Issued";
	$aPassportDetails2[3]['DbName']		= "PassDateIssued2";
	$aPassportDetails2[3]['Size'] 		= 70;
	$aPassportDetails2[3]['Type']		= "Date";
	$aPassportDetails2[3]['Line']		= 2;

	$aPassportDetails2[4]['FName']		= "Valid until";
	$aPassportDetails2[4]['DbName']		= "PassValidUntil2";
	$aPassportDetails2[4]['Size'] 		= 70;
	$aPassportDetails2[4]['Type']		= "Date";
	$aPassportDetails2[4]['Line']		= 2;

	$aPassportDetails2[5]['FName']		= "Passport";
	$aPassportDetails2[5]['DbName']		= "";
	$aPassportDetails2[5]['Size'] 		= 80;
	$aPassportDetails2[5]['Type']		= "Label";
	$aPassportDetails2[5]['Line']		= 3;

	$aPassportDetails2[6]['FName']		= "View";
	$aPassportDetails2[6]['DbName']		= "ViewPass2";
	$aPassportDetails2[6]['Size'] 		= 80;
	$aPassportDetails2[6]['Type']		= "Button";
	$aPassportDetails2[6]['Line']		= 3;

	$aPassportDetails2[7]['FName']		= "Upload";
	$aPassportDetails2[7]['DbName']		= "UploadPass2";
	$aPassportDetails2[7]['Size'] 		= 80;
	$aPassportDetails2[7]['Type']		= "Button";
	$aPassportDetails2[7]['Line']		= 3;
	$aPassportDetails2[7]['InputCols']	= 2;


//---
//- aHomeAdress
//---
	$aHomeAdress = [];
	$aHomeAdress[0]['Structname']	= "Home Adress";
	$aHomeAdress[0]['MaxTab'] 		= 4;

	$aHomeAdress[1]['FName']		= "Country";
	$aHomeAdress[1]['DbName']		= "Country";
	$aHomeAdress[1]['Size']			= 200;
	$aHomeAdress[1]['Type']			= "Text";
	$aHomeAdress[1]['Line']			= 1;

	$aHomeAdress[2]['FName'] 		= "City";
	$aHomeAdress[2]['DbName']		= "City";
	$aHomeAdress[2]['Size'] 		= 200;
	$aHomeAdress[2]['Type']			= "Text";
	$aHomeAdress[2]['Line']			= 2;

	$aHomeAdress[3]['FName']		= "Postal Code";
	$aHomeAdress[3]['DbName']		= "PostCode";
	$aHomeAdress[3]['Size'] 		= 60;
	$aHomeAdress[3]['Type']			= "Text";
	$aHomeAdress[3]['Line']			= 3;

	$aHomeAdress[4]['FName']		= "Street";
	$aHomeAdress[4]['DbName']		= "Street";
	$aHomeAdress[4]['Size'] 		= 200;
	$aHomeAdress[4]['Type']			= "Text";
	$aHomeAdress[4]['Line']			= 4;

	$aHomeAdress[5]['FName']		= "Number";
	$aHomeAdress[5]['DbName']		= "Number";
	$aHomeAdress[5]['Size'] 		= 30;
	$aHomeAdress[5]['Type']			= "Text";
	$aHomeAdress[5]['Line']			= 5;

	$aHomeAdress[6]['FName']		= "Phone";
	$aHomeAdress[6]['DbName']		= "Phone";
	$aHomeAdress[6]['Size'] 		= 110;
	$aHomeAdress[6]['Type']			= "Text";
	$aHomeAdress[6]['Line']			= 6;

	$aHomeAdress[7]['FName']		= "Maritial status";
	$aHomeAdress[7]['DbName']		= "MaritialStatus";
	$aHomeAdress[7]['Size'] 		= 80;
	$aHomeAdress[7]['Type']			= "Text";
	$aHomeAdress[7]['Line']			= 7;


//---
//- aVisa - zu Pass 1
//---
	$aVisa = [];
	$aVisa[0]['Structname']			= "Visa to Passport 1";
	$aVisa[0]['MaxTab'] 			= 7;


//---
//- aVisa - zu Pass 2
//---
	$aVisa2 = [];
	$aVisa2[0]['Structname']		= "Visa to Passport 2";
	$aVisa2[0]['MaxTab'] 			= 7;


//---
//- aSeamansbook
//---
	$aSeamansbook = [];
	$aSeamansbook[0]['Structname']	= "Seamans Book";
	$aSeamansbook[0]['MaxTab'] 		= 7;


//---
//- aQualification
//---
	$aQualification 				 = [];
	$aQualification[0]['Structname'] = "Qualification";
	$aQualification[0]['MaxTab'] 	 = 6;


//---
//- aVaccination
//---
	$aVaccination = [];
	$aVaccination[0]['Structname']	= "Vaccination";
	$aVaccination[0]['MaxTab'] 		= 7;


//---
//- aInsurance
//---
	$aInsurance = [];
	$aInsurance[0]['Structname']	= "Insurance";
	$aInsurance[0]['MaxTab'] 		= 4;

	$aInsurance[1]['FName'] 		= "Live details";
	$aInsurance[1]['DbName']		= "LiveDetails";
	$aInsurance[1]['Size'] 			= 300;
	$aInsurance[1]['InputCols']		= 2;
	$aInsurance[1]['Type']			= "Text";
	$aInsurance[1]['Line']			= 1;

	$aInsurance[2]['FName'] 		= "Accident details";
	$aInsurance[2]['DbName']		= "AccidentDetails";
	$aInsurance[2]['Size'] 			= 300;
	$aInsurance[2]['InputCols']		= 2;
	$aInsurance[2]['Type']			= "Text";
	$aInsurance[2]['Line']			= 2;

	$aInsurance[3]['FName']			= "Health details";
	$aInsurance[3]['DbName']		= "HealthDetails";
	$aInsurance[3]['Size'] 			= 300;
	$aInsurance[3]['InputCols']		= 2;
	$aInsurance[3]['Type']			= "Text";
	$aInsurance[3]['Line']			= 3;


//---
//- aJobQuali
//---
	$aJobQuali = [];
	$aJobQuali[0]['Structname']		= "Jobs";
	$aJobQuali[0]['MaxTab'] 		= 4;

	$aJobQuali[1]['FName'] 			= "Team Leader transit";
	$aJobQuali[1]['DbName']			= "TeamLeader";
	$aJobQuali[1]['Size'] 			= 30;
	$aJobQuali[1]['Type']			= "Number";
	$aJobQuali[1]['Line']			= 1;

	$aJobQuali[2]['FName'] 			= "Deputy Team Leader transit";
	$aJobQuali[2]['DbName']			= "TeamLeader2nd";
	$aJobQuali[2]['Size'] 			= 30;
	$aJobQuali[2]['Type']			= "Number";
	$aJobQuali[2]['Line']			= 1;

	$aJobQuali[3]['FName']			= "Team Member transit";
	$aJobQuali[3]['DbName']			= "TeamMember";
	$aJobQuali[3]['Size'] 			= 30;
	$aJobQuali[3]['Type']			= "Number";
	$aJobQuali[3]['Line']			= 2;

	$aJobQuali[4]['FName']			= "Medic transit";
	$aJobQuali[4]['DbName']			= "Medical";
	$aJobQuali[4]['Size'] 			= 30;
	$aJobQuali[4]['Type']			= "Number";
	$aJobQuali[4]['Line']			= 2;


//---
//- aMrqApproval
//---
	$aMrqApproval = [];
	$aMrqApproval[0]['Structname']	= "MRQ approval / comment";
	$aMrqApproval[0]['MaxTab'] 		= 4;

	$aMrqApproval[1]['FName'] 		= "Status";
	$aMrqApproval[1]['DbName']		= "Status";
	$aMrqApproval[1]['Size'] 		= 150;
	$aMrqApproval[1]['InputCols']	= 2;
	$aMrqApproval[1]['Type']		= "DropDown";
	$aMrqApproval[1]['Line']		= 1;

	$aMrqApproval[2]['FName'] 		= "Status Remark";
	$aMrqApproval[2]['DbName']		= "StatusRemark";
	$aMrqApproval[2]['Size'] 		= 300;
	$aMrqApproval[2]['InputCols']	= 2;
	$aMrqApproval[2]['Type']		= "Text";
	$aMrqApproval[2]['Line']		= 2;

	$aMrqApproval[3]['FName'] 		= "PMSC Remark";
	$aMrqApproval[3]['DbName']		= "PmscRemark";
	$aMrqApproval[3]['Size'] 		= 300;
	$aMrqApproval[3]['InputCols']	= 2;
	$aMrqApproval[3]['Type']		= "Text";
	$aMrqApproval[3]['Line']		= 3;


//---
//- aSection10
//---
	$aSection10 				 	= [];
	$aSection10[0]['Structname'] 	= "Section 10 German Ordinance";
	$aSection10[0]['MaxTab'] 	 	= 6;


//---
//- aFlagstate
//---
	$aFlagstate 				 	= [];
	$aFlagstate[0]['Structname'] 	= "Flagstate requirements";
	$aFlagstate[0]['MaxTab'] 	 	= 6;


//---
//- aLanguage
//---
	$aLanguage 				 		= [];
	$aLanguage[0]['Structname'] 	= "Language";
	$aLanguage[0]['MaxTab'] 	 	= 7;


//---
//- CV (Lebenslauf)
//---
	$aCV							= [];
	$aCV[0]['Structname']			= "Curriculum Vitae";
	$aCV[0]['MaxTab']				= 7;


	return ${$aStructLabel};
} // GetInputStructur()


//---------------------------------------------------------------------------
//- Name		:	GetMaxLangKey											-
//- Descript	:	Hoechsten LangKey aus DB lesen							-
//- Args		:	(int)	$nPcaspId		- Pcasp ID						-
//-					(int)	$nDsId			- Datensatz ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	30.09.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetMaxLangKey($nPcaspId, $nDsId)
{
	$sWhereAdd = "";												// Where Add string
	$sLangKey  = "";												// Language Key

	if ($nDsId > 0)													// Datensatz mit ID lesen
		$sWhereAdd = "AND pl.ID = ". $nDsId ."";					// WHERE erweitern

	$sSql = "	SELECT	MAX(pl.LangKey) 	AS LangKey
				FROM	PcaspLanguage		AS pl 
				WHERE	pl.PcaspID  = ". $nPcaspId ."
						". $sWhereAdd ." 
			;";
	//ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $sLangKey);
	unset($db);

	return $sLangKey;
} // GetMaxLangKey()


//---------------------------------------------------------------------------
//- Name		:	GetMaxQualificationKey									-
//- Descript	:	Hoechsten QualificationKey (QualiKey) aus DB lesen		-
//- Args		:	(int)	$nPmscId		- Pmsc ID						-
//-					(int)	$nDsId			- Datensatz ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.02.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetMaxQualificationKey($nPmscId, $nDsId)
{
	$sWhereAdd = "";												// Where Add string
	$sQualiKey = "";												// Vaccination Key

	if ($nDsId > 0)													// Datensatz mit ID lesen
		$sWhereAdd = "AND pq.ID = ". $nDsId ."";					// WHERE erweitern

	$sSql = "	SELECT	MAX(pq.QualiKey)	AS QualiKey
				FROM	PcaspQualification	AS pq 
				WHERE	pq.PcaspID = ". $nPmscId ."
						". $sWhereAdd ." 
			;";
	//ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $sQualiKey);
	unset($db);

	return $sQualiKey;
} // GetMaxQualificationKey()


//---------------------------------------------------------------------------
//- Name		:	GetMaxSmbKey											-
//- Descript	:	Hoechsten SmbKey (SmbKey) aus DB lesen					-
//- Args		:	(int)	$nPmscId		- Pmsc ID						-
//-					(int)	$nDsId			- Datensatz ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.05.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetMaxSmbKey($nPmscId, $nDsId)
{
	$sWhereAdd = "";												// Where Add string
	$sSmbKey  = "";													// Smb Key

	if ($nDsId > 0)													// Datensatz mit ID lesen
		$sWhereAdd = "AND pv.ID = ". $nDsId ."";					// WHERE erweitern

	$sSql = "	SELECT	MAX(pv.SmbKey) 		AS SmbKey
				FROM	PcaspSmb 			AS pv 
				WHERE		pv.PcaspID = ". $nPmscId ."
							". $sWhereAdd ." 
			;";
	//ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $sSmbKey);
	unset($db);

	return $sSmbKey;
} // GetMaxSmbKey()


//---------------------------------------------------------------------------
//- Name		:	GetMaxSmCardKey											-
//- Descript	:	Hoechsten SmCardKey (SmCardKey) aus DB lesen			-
//- Args		:	(int)	$nPmscId		- Pmsc ID						-
//-					(int)	$nDsId			- Datensatz ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	22.08.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetMaxSmCardKey($nPmscId, $nDsId)
{
	$sWhereAdd = "";												// Where Add string
	$sSmCardKey  = "";												// Smb Key

	if ($nDsId > 0)													// Datensatz mit ID lesen
		$sWhereAdd = "AND pv.ID = ". $nDsId ."";					// WHERE erweitern

	$sSql = "	SELECT	MAX(pv.SmCardKey) 	AS SmCardKey
				FROM	PcaspSmb 			AS pv 
				WHERE		pv.PcaspID = ". $nPmscId ."
							". $sWhereAdd ." 
			;";
	//ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $sSmCardKey);
	unset($db);

	return $sSmCardKey;
} // GetMaxSmCardKey()


//---------------------------------------------------------------------------
//- Name		:	GetMaxVaccinationKey									-
//- Descript	:	Hoechsten VaccinationKey (VacKey) aus DB lesen			-
//- Args		:	(int)	$nPmscId		- Pmsc ID						-
//-					(int)	$nDsId			- Datensatz ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	 5.02.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetMaxVaccinationKey($nPmscId, $nDsId)
{
	$sWhereAdd = "";												// Where Add string
	$sVacKey   = "";												// Vaccination Key

	if ($nDsId > 0)													// Datensatz mit ID lesen
		$sWhereAdd = "AND pv.ID = ". $nDsId ."";					// WHERE erweitern

	$sSql = "	SELECT	MAX(pv.VacKey) AS VacKey
				FROM	PcaspVaccination AS pv 
				WHERE		pv.PcaspID = ". $nPmscId ."
							". $sWhereAdd ." 
			;";
	//ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $sVacKey);
	unset($db);

	return $sVacKey;
} // GetMaxVaccinationKey()


//---------------------------------------------------------------------------
//- Name		:	GetMaxVisaKey											-
//- Descript	:	Hoechsten VisaKey (VisaKey) aus DB lesen				-
//- Args		:	(int)	$nPmscId		- Pmsc ID						-
//-					(int)	$nDsId			- Datensatz ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.02.2014 - B. Fischer									-
//- change		:	19.08.2014 - B. Fischer									-
//-						- nPass zugefuegt									-
//---------------------------------------------------------------------------

function GetMaxVisaKey($nPmscId, $nDsId, $nPass)
{
	$sWhereAdd = "";												// Where Add string
	$sVisaKey  = "";												// Visa Key

	if ($nDsId > 0)													// Datensatz mit ID lesen
		$sWhereAdd = "AND pv.ID = ". $nDsId ."";					// WHERE erweitern

	$sSql = "	SELECT	MAX(pv.VisaKey) 	AS VisaKey
				FROM	PcaspVisa 			AS pv 
				WHERE		pv.PcaspID  = ". $nPmscId ."
							AND Pass	= ". $nPass ."
							". $sWhereAdd ." 
			;";
	//ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $sVisaKey);
	unset($db);

	return $sVisaKey;
} // GetMaxVisaKey()


//---------------------------------------------------------------------------
//- Name		:	GetPcaspFiles											-
//- Descript	:	PCASP Uploaded Files aus DB lesen						-
//- Args		:	(int)	$nPmscId			- PMSC ID					-
//-					(int)	$nPcaspId			- PCASP ID					-
//-					(int)	$nFileTyp			- File Typ (optional)		-
//- Ret-Values	:	(array) $aPcaspFiles		- array mit PCASP Files		-
//- created		:	19.12.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetPcaspFiles($nPmscId, $nPcaspId, $nFileTyp = 0)
{
	$sAddWhere = $nFileTyp > 0 ? " AND FileTyp = ". $nFileTyp ." " : "";

	$sSql = "	SELECT	FileName
						, FileComment
						, FileTyp
						, DATE_FORMAT(DateUpload, '%d.%m.%Y')	AS	DateUpload
				FROM 	PcaspFiles
				WHERE	PcaspID = ". $nPcaspId ."
						AND PmscID = ". $nPmscId ."
						". $sAddWhere ."
			;";
	//ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aPcaspFiles	= $db->GetDBAssoc($sSql);
	unset($db);

	return 	$aPcaspFiles;
} // GetPcaspFiles()


//---------------------------------------------------------------------------
//- Name		:	IsPcaspIntQualiApproved									-
//- Descript	:	Abfrage, ob Int Qualifications des Pcasp Approved ist	-
//- Args		:	(int)	 $nPcaspId		- Pcasp ID						-
//- Ret-Values	:	(bool) 	 true = Approved / false = Not approved			-
//- created		:	 5.08.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function IsPcaspIntQualiApproved($nPcaspId)
{
	$sId = "";

	$sSql = " 	SELECT 		p.ID
				FROM 		PcaspQualiTypStamm		AS	p
				WHERE 		p.QualiTypID	= 1
							AND p.Approved	= 1
							AND p.PcaspID	= ". $nPcaspId ."
			;";
	//ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	 = new db();
	$aDbData = $db->GetSqlValue($sSql, $sId);
	unset($db);


	return $sId > 0 ? true : false;
} // IsPcaspIntQualiApproved()


//---------------------------------------------------------------------------
//- Name		:	GetDepotPmscId											-
//- Descript	:	Depot Pmsc ID aus DB lesen								-
//- Args		:	(int)  	 $nPmscId		- Pmsc ID						-
//- Ret-Values	:	(array)	 $aDepot		- Array mit Depot Daten			-
//- created		:	19.01.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MyGetDepotPmscId($nPmscId)
{
	$sSqlDepot = "	SELECT 		pd.StammPmscID		AS	PmscStammID
					FROM 		PmscDeposit			AS	pd
					WHERE		pd.LendPmscID = ". $nPmscId ."
				;";
	//ProtocN("MyPcasp: sSqlDepot", $sSqlDepot, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();												// Neues DB Object
	$aDepot	= $db->GetDBAssoc($sSqlDepot);							// Query
	unset($db);														// DB Object zerstoeren
	return $aDepot;
} // GetDepotPmscId()


//---------------------------------------------------------------------------
//- Name		: 	MyGetPcaspStatus										-
//- Descript	:	PCASP Status aus DB lesen								-
//- Args		:	(int)	$nPcaspId		- PCASP ID						-
//- Ret-Values	:	(int)	$nStatus		- Akt. Status					-
//- created		:	 6.02.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MyGetPcaspStatus($nPcaspId)
{
	$nStatus = "";

	$sSql = "	SELECT  Status
				FROM	PcaspStammdaten
				WHERE	ID = ". $nPcaspId ."
			;";
	//ProtocN("StatusReport: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$dummy	= $db->GetSqlValue($sSql, $nStatus);
	unset($db);

	return $nStatus;
} // MyGetPcaspStatus()


//---------------------------------------------------------------------------
//- Name		:	NewInputLine											-
//- Descript	:	Zeilenschaltung der Erfassungsfelder					-
//- Args		:	(int)	$nLine			- (Adresse) Zeile				-
//-					(array) $aInputStruct	- Struktur der Inputfelder		- 
//-					(int)	$nKey			- Array Element	(Index)			-
//-					(int)	$nTab			- (Adresse) Anz. Tabs			-
//- Ret-Values	:	keine (void)											-
//- created		:	30.08.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function NewInputLine(&$nLine, $aInputStruct, $nKey, &$nTab)
{
	if ($aInputStruct[$nKey]['Line'] > $nLine)						// naechste Zeile ?
	{
		$nLine++;													// Zeile zaehlen
		HtmlLeerTd(($aInputStruct[0]['MaxTab'] - $nTab), "ohne_rahmen");	// Leere TD einfuegen
		$nTab = 0;													// Tabanzahl zuruecksetzen
		HtmlTrClose();												// TR schliessen
		HtmlTrOpen();												// TR oeffen
	}
} //NewInputLine()


//---------------------------------------------------------------------------
//- Name		:	PcaspDelete												-
//- Descript	:	Setzt einen Pcasp Eintrag auf inaktiv					-
//- Args		:	(int)	 $sDsId			- Datensatz ID					-
//-					(array)  $aPostData		- POST Daten					- 
//-					(string) $sBlock		- Blockbezeichnung				-
//-					(int) 	 $nEntryId		- DB Index						-
//- Ret-Values	:	(string) $sMsg			- Fehlernachricht				-
//- created		:	10.02.2014 - B. Fischer									-
//- change		:	22.08.2014 - B. Fischer									-
//-						- case "Smb" + "SmCard" zugefuegt					-
//---------------------------------------------------------------------------

function PcaspDelete($sDsId, $aPostData, $sBlock, $nEntryId)
{
	$sTable = null;
 $sSet = null;
 global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";

	switch ($sBlock)
	{
		case "Qualification":
			$sTable = "PcaspQualification";
			$sSet = "active";
			break;

		case "Smb":
			$sTable = "PcaspSmb";
			$sSet = "SmbActive";
			break;

		case "SmCard":
			$sTable = "PcaspSmb";
			$sSet = "SmCardActive";
			break;

		case "Vaccination":
			$sTable = "PcaspVaccination";
			$sSet = "active";
			break;

		case "Visa":
			$sTable = "PcaspVisa";
			$sSet = "active";
			break;

		default:
			break;
	} // switch

	$sSqlDel = 	"	UPDATE 	". $sTable ."
					SET		". $sSet ." = 0
					WHERE	ID = ". $nEntryId ."
				;";
	//ProtocN("MyPcasp: sSqlDel", $sSqlDel, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)										// Speichern aktiviert ?
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSqlDel);
		unset($db);

		if ($aDbResult == false)									// Query fehler
		{
			ProtocN("MyPcasp: Problems occurred when delete (". $sBlock .")", $sSqlDel, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg = "MyPcasp - PcaspDelete: Problems occurred when delete (". $sBlock .")<br>";
		}
	}
	else
		ProtocN("MyPcasp: sSqlDel", $sSqlDel, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // PcaspDelete()


//---------------------------------------------------------------------------
//- Name		:	PcaspStammSave											-
//- Descript	:	Speichern der PCASP Stammdaten							-
//- Args		:	(array)   $aPostData	- POST Daten					-
//-					(string)  $sRoleID		- Role ID						-
//- Ret-Values	:	(array)   $aMsg			- Message array					-
//- created		:	02.09.2013 - B. Fischer									-
//- change		:	 4.09.2013 - B. Fischer									-
//-						$nPmscId  zugefuegt									-
//-					19.12.2013 - B. Fischer									-
//-						- Button Eintraege beim Speichern ignorieren		-
//-					 5.02.2014 - B. Fischer									-
//-						- Bereich "Vaccinations speichern" neu zugefuegt	-
//-					 6.02.2014 - B. Fischer									-
//-						- Bereich "Visa speichern" neu zugefuegt			-
//-						- Bereich "Qualification speichern" neu zugefuegt	-
//-					10.02.2014 - B. Fischer									-
//-						- Leere Visa, Qualifiaction, Vaccination werden		-
//-							nicht gespeichert								-
//-					 6.03.2014 - B. Fischer									-
//-						- Bereich DefQualification zugefuegt				-
//-						- $sRoleID zugefuegt								-
//-					 7.03.2014 - B. Fischer									-
//-						- Bereich Section 10 zugefuegt						-
//-					30.04.2014 - B. Fischer									-
//-						- $sMsg zu $aMsg geaendert							-
//-					 6.05.2014 - B. Fischer									-
//-						- Bereich Seamansbook speichern neu zugefuegt		-
//-					19.08.2014 - B. Fischer									-
//-						- Speichern Visa 2 zugefuegt						-
//-					22.08.2014 - B. Fischer									-
//-						- Speichern Seamans Card zugefuegt					-
//-					25.08.2014 - B. Fischer									-
//-						- Aenderung an den Daten durch PMSC setzt PCASP		-
//-							auf Pending										-
//-					27.08.2014 - B. Fischer									-
//-						- Speichern $sS10Aktiv eingebunden					-
//-					 3.09.2014 - B. Fischer									-
//-						- SmCardValidFrom + SmCardUntil zugefuegt			-
//-					 9.09.2014 - B. Fischer									-
//-						- Datensatz ID bei Update Stammdaten merken fuer	-
//-							Ruecksprung auf Details Seite nach Save			-
//-					24.09.2014 - B. Fischer									-
//-						- Speichern $sFS_Aktiv eingebunden					-
//-					29.09.2014 - B. Fischer									-
//-						- Block Flagstate Req eingebunden					-
//-					30.09.2014 - B. Fischer									-
//-						- Block Language eingebunden						-
//-					16.10.2014 - B. Fischer									-
//-						- MSSqlRealEscapeString() eingebunden				-
//-					 7.11.2014 - B. Fischer									-
//-						- CV (Lebenslauf) speichern eingebunden				-
//-					 3.12.2014 - B. Fischer									-
//-						- Speichern Qualifications Fehler behoben			-
//-					 6.02.2018 - B. Fischer									-
//-						- StatusChanged + StatusChangedBy eingebunden		-
//-						- MyGetPcaspStatus() eingebunden					-
//-					 7.02.2018 - B. Fischer									-
//-						- CheckUrgent eingebunden							-
//-					16.04.2019 - B. Fischer									-
//-						- GetPcaspIntQualiApprovedFlag() eingebunden		-
//-					11.11.2019 - B. Fischer									-
//-						- SendEmailAlert(18, ...) PcaspCheckUrgentMail Alert-
//-					 8.01.2020 - B. Fischer									-
//-						- WriteStProt() eingebunden							-
//---------------------------------------------------------------------------

function PcaspStammSave($nDsId, $sRoleID, $aPostData, $nFlagTyp)
{
	$sSqlUpdAdd = null;
 $sSetCvApproved = null;
 $sSetCvApprovedKey = null;
 $sSetCvApprovedVal = null;
 global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$bFirst		 = true;											// Erster Eintrag ohne Komma
	$sKomma		 = ", ";											// Komma String
	$sInputKey	 = "";												// Input Keys
	$sInputValue = "";												// Input Values
	$sSqlUpd	 = "";												// Update Query
	$sSqlInpKeys = "";												// Input Key Query
	$sSqlInpVals = "";												// Input Value Query
	$aMsg 		 = [];											// Fehlertext
	$aMsg['Text'] = "";
	$aMsg['NewId'] = 0;

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData, "MyPcasp". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

	$nPmscId 			 = SecureInput($aPostData['PmscId']);		// Pmsc ID
	$aPcaspStructurLabel = ['WorkRelation', 'PassportDetails', 'PassportDetails2', 'HomeAdress', 'Insurance', 'JobQuali', 'MrqApproval'];


	if ($nDsId > 0)
	{
		$nIntQualiAppr = GetPcaspIntQualiApprovedFlag($nDsId);		// Int. Quali Approved Flag aus DB lesen

		if ((($aPostData['Status'] == '1') ||						// Status positiv
			($aPostData['Status'] == '2')) &&						//	oder concerns
			($nIntQualiAppr == 0))									// Int. Quali. nicht Approved 
		{
			$aMsg['Text'] = "To change this status, the International Qualification approval is missing.";
			$aMsg['NewId'] = $nDsId;
			return $aMsg;											// Und zurueck mit Fehlertext
		}
	}

	foreach ($aPcaspStructurLabel AS $sPcaspStructurEntry)			// Pcasp Structuren durchlaufen 
	{
		$aInputStruct = GetInputStructur($sPcaspStructurEntry);

		foreach ($aInputStruct AS $nKey => $aInputStructEntry)		// Structur zerlegen
		{
			if ($nKey > 0)											// Info nicht beachten
			{
				$sInputKey = $aInputStructEntry['DbName'];			// Key uebernehmen

				if (($aInputStructEntry['Type'] == "Label") ||		// Label Eintraege ignorieren
					($aInputStructEntry['Type'] == "Button"))		// Button Eintraege ignorieren
					continue;

				if ($aInputStructEntry['Type'] == "Date")			// Typ Datum
					$sInputValue = sqlPrepareDate(SecureInput($aPostData[$aInputStructEntry[\DBNAME]]));
				else
				{
					if (($aInputStructEntry['Type'] == "Number") ||	// Typ Numeric
						($aInputStructEntry['Type'] == "DropDown"))
						$sInputValue = SecureInput(sqlPrepareNumber($aPostData[$aInputStructEntry[\DBNAME]], "0"));
					elseif ($aInputStructEntry['Type'] == "Text")	// Typ Text
						$sInputValue = "'". trim(MSSqlRealEscapeString(SecureInput($aPostData[$aInputStructEntry[\DBNAME]]))) ."'";
					else											// Typ gibt es nicht
						$sInputValue = "err";						// Fehler
				}

 				if (($sPcaspStructurEntry == "MrqApproval") &&		// Approval Struct
 					($aInputStructEntry['DbName'] == "Status"))		//	Feld 'Status'
 				{
 					if ($sRoleID == CLIENT_PMSC)					// PMSC aendert
 					{
 						//ProtocN("MyPcasp: Status Change PMSC", "status", false, __FUNCTION__, __LINE__, "test.log");
 						$sSqlUpd .= $sKomma . " StatusChanged = " . "CURRENT_TIMESTAMP";
 						$sSqlUpd .= $sKomma . " StatusChangedBy = " . $_SESSION['UID'];
 						$sInputValue = 0;							// immer auf pending setzen
 					}
 					elseif ($sRoleID == CLIENT_MRQ)					// MRQ aendert
 					{
 						if ($nDsId > 0)								// bestehender PCASP ?
 						{
	 						//ProtocN("MyPcasp: Status Change MRQ - sInputValue", $sInputValue, false, __FUNCTION__, __LINE__, "test.log");
 							$nOldStatus = MyGetPcaspStatus($nDsId);	// Alten Status aus DB lesen
 							//ProtocN("MyPcasp: Status Change MRQ - nOldStatus", $nOldStatus, false, __FUNCTION__, __LINE__, "test.log");
 							if ($sInputValue == $nOldStatus)		// es wurde nichts am Status geaendert
 							{
 								//ProtocN("MyPcasp: Change MRQ -> Pending - sInputValue", $sInputValue, false, __FUNCTION__, __LINE__, "test.log");
 								$sSqlUpd .= $sKomma . " StatusChanged = " . "CURRENT_TIMESTAMP";
 								$sSqlUpd .= $sKomma . " StatusChangedBy = " . $_SESSION['UID'];
 								$sInputValue = 0;					// 	sondern irgendwas anderes, also pending
 							}
 							else 
 							{
 								//ProtocN("MyPcasp: Change MRQ -> Status - sInputValue", $sInputValue, false, __FUNCTION__, __LINE__, "test.log");
 								$sSqlUpd .= $sKomma . " StatusChanged = " . "CURRENT_TIMESTAMP";
 								$sSqlUpd .= $sKomma . " StatusChangedBy = " . $_SESSION['UID'];
 							}
 						}
 					}
 				}

				if ($nDsId > 0)											// Update Query erzeugen
				{
					$sSqlUpd .= $sKomma . $sInputKey ." = ". $sInputValue;	// Query String erzeugen
				}
				else													// Insert Query erzeugen
				{
					$sSqlInpKeys .= $sKomma . $sInputKey;				// Key Query erzeugen
					$sSqlInpVals .= $sKomma . $sInputValue;				// Value Query erzeugen
				}
			}
		} // foreach
	} // foreach

	$nDsId > 0 ? $bInsert = false : $bInsert = true;

	$sCv 			= SecureInput($aPostData['Cv']);				// Pmsc ID
	trim($sCv) == "" ? $sCv = "CV" : '';
	$sCvValidFrom	= sqlPrepareDate(SecureInput($aPostData['CvValidFrom']));

	if ($sRoleID == CLIENT_MRQ)
	{
		isset($aPostData['CvApproved']) ? $sCvApproved = 1 : $sCvApproved = 0;

		if ($bInsert == false)
			$sSetCvApproved = ", CvApproved	= ". $sCvApproved ."";
		else
		{
			$sSetCvApprovedKey = ", CvApproved ";
			$sSetCvApprovedVal = ", ". $sCvApproved ."";
		}
	}
	else
		$sSetCvApproved = "";


//---
//- Check Urgent
//---
	isset($aPostData['CheckUrgent']) ? $nCheckUrgent = 1 : $nCheckUrgent = 0;

	if ($bInsert == false)											// Update
	{
		$sSqlUpd .= $sKomma . " CheckUrgent = ". $nCheckUrgent;
	}
	else															// Insert
	{
		$sSqlInpKeys .= $sKomma . " CheckUrgent ";					// Key Query erzeugen
		$sSqlInpVals .= $sKomma . $nCheckUrgent;					// Value Query erzeugen
	}



	if ($bInsert == false)											// Update
	{
		$sSqlUpdAdd .= "	, CvName		= '". $sCv ."'
							, CvValidFrom	= ". $sCvValidFrom ."
							". $sSetCvApproved ." 
						";

		$sSqlPcaspStamm = 	"	UPDATE 	PcaspStammdaten
								SET		PmscID 		= ". $nPmscId ."
										". $sSqlUpd ."
										". $sSqlUpdAdd ."
								WHERE	ID = ". $nDsId ."
							;";
	}
	else															// Insert
	{
		$sSqlInpKeysAdd =	"	, CvName
								, CvValidFrom
								". $sSetCvApprovedKey ."
							";
		$sSqlInpValsAdd	=	"	, '". $sCv ."'
								, ". $sCvValidFrom ."
								". $sSetCvApprovedVal ."
							";

		$sSqlPcaspStamm = 	"	INSERT INTO PcaspStammdaten
										(
											PmscID
											". $sSqlInpKeys ."
											". $sSqlInpKeysAdd ."
										)
									VALUES
										(
											". $nPmscId ."
											". $sSqlInpVals ."
											". $sSqlInpValsAdd ."
										)
							;";
	}
	//ProtocN("MyPcasp: sSqlPcaspStamm", $sSqlPcaspStamm, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)										// Speichern aktiviert ?
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSqlPcaspStamm);

		if ($aDbResult == false)									// Query fehler
		{
			ProtocN("MyPcasp: Problems occurred when saving (Stamm)", $sSqlPcaspStamm, false, __FUNCTION__, __LINE__, "Err.log");
			$aMsg['Text'] = "MyPcasp - PcaspStammSave: Problems occurred when saving (Stamm)<br>";
		}
		else
		{
			if ($bInsert == true)
				$nDsId = $db->insert_id();

			$aMsg['NewId'] = $nDsId;
			WriteStProt("Stammdaten Pcasp ID ". $nDsId ." changed");
		}

		unset($db);
	}
	else
		ProtocN("MyPcasp: sSqlPcaspStamm", $sSqlPcaspStamm, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- Vaccinations speichern
//---
	if (($aMsg['Text'] == "") && (isset($aPostData['Vaccination'])))
	{
		foreach ($aPostData['Vaccination'] AS $nVacKey => $aVacEntry)
		{
			$sVaccination 	= SecureInput($aPostData['Vaccination'][$nVacKey]);
			$sVacValidFrom 	= sqlPrepareDate(SecureInput($aPostData['VacValidFrom'][$nVacKey]));
			$sVacUntil 		= sqlPrepareDate(SecureInput($aPostData['VacUntil'][$nVacKey]));

			if ($sRoleID == CLIENT_MRQ)
			{
				isset($aPostData['VacApproved'][$nVacKey]) ? $sVacApproved = 1 : $sVacApproved = 0;
				$sSetVacApproved = ", VacApproved	= ". $sVacApproved ."";
			}
			else
				$sSetVacApproved = "";

			if ($sVaccination != "")								// Leere Felder nicht speichern
			{
				$sDbSatzId	= "";
				$sSqlTest	= "SELECT ID FROM PcaspVaccination WHERE PcaspID = ". $nDsId ." AND PmscID = ". $nPmscId ." AND VacKey = ". $nVacKey .";";
				//ProtocN("MyPcasp: sSqlTest", $sSqlTest, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				$db 	= new db();
				$aDummy	= $db->GetSqlValue($sSqlTest, $sDbSatzId);
				unset($db);

				//ProtocN("MyPcasp: sDbSatzId", $sDbSatzId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($sDbSatzId > 0)									// Bestehenden Satz aendern / Update
				{
					$sSqlPcaspVac = 	"	UPDATE 	PcaspVaccination
											SET		Vaccination = '". $sVaccination ."'
													, VacValidFrom	= ". $sVacValidFrom ."
													, VacUntil		= ". $sVacUntil ."
													". $sSetVacApproved ."
											WHERE	ID = ". $sDbSatzId ."
										;";
				}
				else
				{
					$sSqlPcaspVac = 	"	INSERT INTO PcaspVaccination
													(
														PcaspID
														, PmscID
														, VacKey
														, Vaccination
														, VacValidFrom
														, VacUntil
													)
												VALUES
													(
														". $nDsId ."
														, ". $nPmscId ."
														, ". $nVacKey ."
														, '". $sVaccination ."'
														, ". $sVacValidFrom ."
														, ". $sVacUntil ."
													)
										;";
				}
				//ProtocN("MyPcasp: sSqlPcaspVac", $sSqlPcaspVac, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($bSqlExecAUS == false)							// Speichern aktiviert ?
				{
					$db 		= new db();
					$aDbResult	= $db->execute($sSqlPcaspVac);
					unset($db);

					if ($aDbResult == false)						// Query fehler
					{
						ProtocN("MyPcasp: PcaspStammSave: Problems occurred when saving (Vac)", $sSqlPcaspVac, false, __FUNCTION__, __LINE__, "Err.log");
						$aMsg['Text'] .= "MyPcasp - PcaspStammSave: Problems occurred when saving (Vac)<br>";
					}
				}
				else
					ProtocN("MyPcasp: sSqlPcaspVac", $sSqlPcaspVac, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			} // foreach 
		}
	}


//---
//- Language speichern
//---
	if (($aMsg['Text'] == "") && (isset($aPostData['Lang'])))
	{
		foreach ($aPostData['Lang'] AS $nLangKey => $aLangEntry)
		{
			$sLanguage	 	= SecureInput($aPostData['Lang'][$nLangKey]);
			$sLangQuali 	= SecureInput($aPostData['LangQuali'][$nLangKey]);

			if ($sLanguage != "")									// Leere Felder nicht speichern
			{
				$sDbSatzId	= "";
				$sSqlTest	= "SELECT ID FROM PcaspLanguage WHERE PcaspID = ". $nDsId ." AND PmscID = ". $nPmscId ." AND LangKey = ". $nLangKey .";";
				//ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				$db 	= new db();
				$aDummy	= $db->GetSqlValue($sSqlTest, $sDbSatzId);
				unset($db);

				//ProtocN("MyPcasp: sDbSatzId", $sDbSatzId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				switch ($sLangQuali)
				{
					case "Fluent":
							$sLangFluent	= 1;
							$sLangModerate	= 0;
							$sLangBasic		= 0;
						break;

					case "Moderate":
							$sLangFluent	= 0;
							$sLangModerate	= 1;
							$sLangBasic		= 0;
						break;

					case "Basic":
							$sLangFluent	= 0;
							$sLangModerate	= 0;
							$sLangBasic 	= 1;
						break;

					default:
							$sLangFluent	= 0;
							$sLangModerate	= 0;
							$sLangBasic 	= 0;
						break;
				} // switch

				if ($sDbSatzId > 0)									// Bestehenden Satz aendern / Update
				{
					$sSqlPcaspLang = 	"	UPDATE 	PcaspLanguage
											SET		Lang			= '". $sLanguage ."'
													,LangFluent 	= ". $sLangFluent ."
													, LangModerate	= ". $sLangModerate ."
													, LangBasic		= ". $sLangBasic ."
											WHERE	ID = ". $sDbSatzId ."
										;";
				}
				else
				{
					$sSqlPcaspLang = 	"	INSERT INTO PcaspLanguage
													(
														PcaspID
														, PmscID
														, LangKey
														, Lang
														, LangFluent
														, LangModerate
														, LangBasic
													)
												VALUES
													(
														". $nDsId ."
														, ". $nPmscId ."
														, ". $nLangKey ."
														, '". $sLanguage ."'
														, ". $sLangFluent ."
														, ". $sLangModerate ."
														, ". $sLangBasic ."
													)
										;";
				}
				//ProtocN("MyPcasp: sSqlPcaspLang", $sSqlPcaspLang, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($bSqlExecAUS == false)							// Speichern aktiviert ?
				{
					$db 		= new db();
					$aDbResult	= $db->execute($sSqlPcaspLang);
					unset($db);

					if ($aDbResult == false)						// Query fehler
					{
						ProtocN("MyPcasp: PcaspStammSave: Problems occurred when saving (Lang)", $sSqlPcaspLang, false, __FUNCTION__, __LINE__, "Err.log");
						$aMsg['Text'] .= "MyPcasp - PcaspStammSave: Problems occurred when saving (Lang)<br>";
					}
				}
				else
					ProtocN("MyPcasp: sSqlPcaspLang", $sSqlPcaspLang, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			} // foreach 
		}
	}


//---
//- Smb (Seamansbook) speichern
//-
	$sDbSatzId			= 0;
	$sSmb 				= SecureInput($aPostData['Smb']);
	$sSmbValidFrom		= sqlPrepareDate(SecureInput($aPostData['SmbValidFrom']));
	$sSmbUntil			= sqlPrepareDate(SecureInput($aPostData['SmbUntil']));
	$nSmbKey			= 1;
	$sSmCard			= SecureInput($aPostData['SmCard']);
	$sSmCardValidFrom	= sqlPrepareDate(SecureInput($aPostData['SmCardValidFrom']));
	$sSmCardUntil		= sqlPrepareDate(SecureInput($aPostData['SmCardUntil']));
	$nSmCardKey			= 1;

	if ($sRoleID == CLIENT_MRQ)
	{
		isset($aPostData['SmbApproved']) ? $sSmbApproved = 1 : $sSmbApproved = 0;
		$sSetSmbApproved = ", SmbApproved	= ". $sSmbApproved ."";
		isset($aPostData['SmCardApproved']) ? $sSmCardApproved = 1 : $sSmCardApproved = 0;
		$sSetSmCardApproved = ", SmCardApproved	= ". $sSmCardApproved ."";
	}
	else
	{
		$sSetSmbApproved = "";
		$sSetSmCardApproved = "";
	}

	$sSqlTest	= "SELECT ID FROM PcaspSmb WHERE PcaspID = ". $nDsId ." AND PmscID = ". $nPmscId .";";
	//ProtocN("MyPcasp: sSqlTest", $sSqlTest, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSqlTest, $sDbSatzId);
	unset($db);

	//ProtocN("MyPcasp: sDbSatzId", $sDbSatzId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($nDsId > 0)
	{
		if ($sDbSatzId > 0)											// Bestehenden Satz aendern / Update
		{
			$sSmb != "" 	? $nSmbAktiv 	= 1 : $nSmbAktiv 	= 0;
			$sSmCard != ""	? $nSmCardAktiv = 1 : $nSmCardAktiv = 0;

			$sSqlPcaspSmb = 	"	UPDATE 	PcaspSmb
									SET		Smb 				= '". $sSmb ."'
											, SmbValidFrom		= ". $sSmbValidFrom ."
											, SmbUntil			= ". $sSmbUntil ."
											". $sSetSmbApproved ."
											, SmbActive			= ". $nSmbAktiv ."
											, SmCard 			= '". $sSmCard ."'
											, SmCardValidFrom	= ". $sSmCardValidFrom ."
											, SmCardUntil		= ". $sSmCardUntil ."
											". $sSetSmCardApproved ."
											, SmCardActive		= ". $nSmCardAktiv ."
									WHERE	ID = ". $sDbSatzId ."
								;";
		}
		else
		{
			$sSqlPcaspSmb = 	"	INSERT INTO PcaspSmb
											(
												PcaspID
												, PmscID
												, SmbKey
												, Smb
												, SmbValidFrom
												, SmbUntil
												, SmCard
												, SmCardValidFrom
												, SmCardUntil
												, SmCardKey
											)
										VALUES
											(
												". $nDsId ."
												, ". $nPmscId ."
												, ". $nSmbKey ."
												, '". $sSmb ."'
												, ". $sSmbValidFrom ."
												, ". $sSmbUntil ."
												, '". $sSmCard ."'
												, ". $sSmCardValidFrom ."
												, ". $sSmCardUntil ."
												, ". $nSmCardKey ."
											)
								;";
		}
		//ProtocN("MyPcasp: sSqlPcaspSmb", $sSqlPcaspSmb, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)										// Speichern aktiviert ?
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSqlPcaspSmb);
			unset($db);

			if ($aDbResult == false)									// Query fehler
			{
				ProtocN("MyPcasp: Problems occurred when saving (Seamansbook)", $sSqlPcaspSmb, false, __FUNCTION__, __LINE__, "Err.log");
				$aMsg['Text'] .= "MyPcasp - PcaspStammSave: Problems occurred when saving (Seamansbook)<br>";
			}
		}
		else
			ProtocN("MyPcasp: sSqlPcaspSmb", $sSqlPcaspSmb, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	}


//---
//- Visa 1 speichern
//---
	$sDbSatzId		= 0;

	if (($aMsg['Text'] == "") && (isset($aPostData['Visa'])))
	{
		foreach ($aPostData['Visa'] AS $nVisaKey => $aVisaEntry)
		{
			$sVisa 			= SecureInput($aPostData['Visa'][$nVisaKey]);
			$sVisaValidFrom = sqlPrepareDate(SecureInput($aPostData['VisaValidFrom'][$nVisaKey]));
			$sVisaUntil 	= sqlPrepareDate(SecureInput($aPostData['VisaUntil'][$nVisaKey]));

			if ($sRoleID == CLIENT_MRQ)
			{
				isset($aPostData['VisaApproved'][$nVisaKey]) ? $sVisaApproved = 1 : $sVisaApproved = 0;
				$sSetVisaApproved = ", VisaApproved	= ". $sVisaApproved ."";
			}
			else
				$sSetVisaApproved = "";

			if ($sVisa != "")										// Leere Felder nicht speichern
			{
				$sDbSatzId	= "";
				$sSqlTest	= "	SELECT 	ID 
								FROM 	PcaspVisa 
								WHERE 	PcaspID = ". $nDsId ." 
										AND PmscID = ". $nPmscId ." 
										AND VisaKey = ". $nVisaKey ."
										AND Pass = 1
							;";
				//ProtocN("MyPcasp: sSqlTest", $sSqlTest, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				$db 	= new db();
				$aDummy	= $db->GetSqlValue($sSqlTest, $sDbSatzId);
				unset($db);
				//ProtocN("MyPcasp: sDbSatzId", $sDbSatzId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($sDbSatzId > 0)									// Bestehenden Satz aendern / Update
				{
					$sSqlPcaspVisa = 	"	UPDATE 	PcaspVisa
											SET		Visa = '". $sVisa ."'
													, VisaValidFrom = ". $sVisaValidFrom ."
													, VisaUntil		= ". $sVisaUntil ."
													, Pass			= 1
													". $sSetVisaApproved ."
											WHERE	ID = ". $sDbSatzId ."
										;";
				}
				else
				{
					$sSqlPcaspVisa = 	"	INSERT INTO PcaspVisa
													(
														PcaspID
														, PmscID
														, Pass
														, VisaKey
														, Visa
														, VisaValidFrom
														, VisaUntil
													)
												VALUES
													(
														". $nDsId ."
														, ". $nPmscId ."
														, 1
														, ". $nVisaKey ."
														, '". $sVisa ."'
														, ". $sVisaValidFrom ."
														, ". $sVisaUntil ."
													)
										;";
				}
				//ProtocN("MyPcasp: sSqlPcaspVisa", $sSqlPcaspVisa, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($bSqlExecAUS == false)							// Speichern aktiviert ?
				{
					$db 		= new db();
					$aDbResult	= $db->execute($sSqlPcaspVisa);
					unset($db);

					if ($aDbResult == false)						// Query fehler
					{
						ProtocN("MyPcasp: Problems occurred when saving (Visa)", $sSqlPcaspVisa, false, __FUNCTION__, __LINE__, "Err.log");
						$aMsg['Text'] .= "MyPcasp - PcaspStammSave: Problems occurred when saving (Visa)<br>";
					}
				}
				else
					ProtocN("MyPcasp: sSqlPcaspVisa", $sSqlPcaspVisa, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			} // foreach
		} 
	}


//---
//- Visa 2 speichern
//---
	$sDbSatzId		= 0;

	if (($aMsg['Text'] == "") && (isset($aPostData['Visa2'])))
	{
		foreach ($aPostData['Visa2'] AS $nVisa2Key => $aVisa2Entry)
		{
			$sVisa2 		 = SecureInput($aPostData['Visa2'][$nVisa2Key]);
			$sVisa2ValidFrom = sqlPrepareDate(SecureInput($aPostData['Visa2ValidFrom'][$nVisa2Key]));
			$sVisa2Until 	 = sqlPrepareDate(SecureInput($aPostData['Visa2Until'][$nVisa2Key]));

			if ($sRoleID == CLIENT_MRQ)
			{
				isset($aPostData['Visa2Approved'][$nVisa2Key]) ? $sVisa2Approved = 1 : $sVisa2Approved = 0;
				$sSetVisa2Approved = ", VisaApproved	= ". $sVisa2Approved ."";
			}
			else
				$sSetVisa2Approved = "";

			if ($sVisa2 != "")										// Leere Felder nicht speichern
			{
				$sDbSatzId	= "";
				$sSqlTest	= "	SELECT 	ID 
								FROM 	PcaspVisa 
								WHERE 	PcaspID = ". $nDsId ." 
										AND PmscID = ". $nPmscId ." 
										AND VisaKey = ". $nVisa2Key ."
										AND Pass = 2
							;";
				//ProtocN("MyPcasp: sSqlTest", $sSqlTest, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				$db 	= new db();
				$aDummy	= $db->GetSqlValue($sSqlTest, $sDbSatzId);
				unset($db);
				//ProtocN("MyPcasp: sDbSatzId", $sDbSatzId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($sDbSatzId > 0)									// Bestehenden Satz aendern / Update
				{
					$sSqlPcaspVisa2 = 	"	UPDATE 	PcaspVisa
											SET		Visa = '". $sVisa2 ."'
													, VisaValidFrom = ". $sVisa2ValidFrom ."
													, VisaUntil		= ". $sVisa2Until ."
													, Pass			= 2
													". $sSetVisa2Approved ."
											WHERE	ID = ". $sDbSatzId ."
										;";
				}
				else
				{
					$sSqlPcaspVisa2 = 	"	INSERT INTO PcaspVisa
													(
														PcaspID
														, PmscID
														, Pass
														, VisaKey
														, Visa
														, VisaValidFrom
														, VisaUntil
													)
												VALUES
													(
														". $nDsId ."
														, ". $nPmscId ."
														, 2
														, ". $nVisa2Key ."
														, '". $sVisa2 ."'
														, ". $sVisa2ValidFrom ."
														, ". $sVisa2Until ."
													)
										;";
				}
				//ProtocN("MyPcasp: sSqlPcaspVisa2", $sSqlPcaspVisa2, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($bSqlExecAUS == false)							// Speichern aktiviert ?
				{
					$db 		= new db();
					$aDbResult	= $db->execute($sSqlPcaspVisa2);
					unset($db);

					if ($aDbResult == false)						// Query fehler
					{
						ProtocN("MyPcasp: Problems occurred when saving (Visa2)", $sSqlPcaspVisa2, false, __FUNCTION__, __LINE__, "Err.log");
						$aMsg['Text'] .= "MyPcasp - PcaspStammSave: Problems occurred when saving (Visa2)<br>";
					}
				}
				else
					ProtocN("MyPcasp: sSqlPcaspVisa2", $sSqlPcaspVisa2, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			} // foreach
		} 
	}


//---
//- Default Qualification speichern
//---
	if (($aMsg['Text'] == "") && (isset($aPostData['DefQualification'])))
	{
		foreach ($aPostData['DefQualification'] AS $nDefQualiKey => $aDefQualiEntry)
		{
			$sQualificationId 	= SecureInput($aPostData['DefMdId'][$nDefQualiKey]);
			$sDefQualiValidFrom = sqlPrepareDate(SecureInput($aPostData['DefQualiValidFrom'][$nDefQualiKey]));
			$sDefQualiUntil		= sqlPrepareDate(SecureInput($aPostData['DefQualiUntil'][$nDefQualiKey]));
			$DefQualiId			= SecureInput($aPostData['DefQualiId'][$nDefQualiKey]);
			$sDefQualiTypId		= SecureInput($aPostData['DefTypId'][$nDefQualiKey]);

			if ($sRoleID == CLIENT_MRQ)
			{
				isset($aPostData['DefQualiApproved'][$nDefQualiKey]) ? $sDefQualiApproved = 1 : $sDefQualiApproved = 0;
				$sSetDefQualiApproved = ", QualiApproved = ". $sDefQualiApproved ."";
			}
			else
				$sSetDefQualiApproved = "";

			if ($sQualificationId != "")							// Leere Felder nicht speichern
			{
				$sDbSatzId	= "";
				$sSqlTest	= "SELECT ID FROM PcaspFlagQualification WHERE QualiID = ". $sQualificationId ." AND QualiPcaspID = ". $nDsId ." AND QualiPmscID = ". $nPmscId .";";
				//ProtocN("MyPcasp: sSqlTest", $sSqlTest, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				$db 	= new db();
				$aDummy	= $db->GetSqlValue($sSqlTest, $sDbSatzId);
				unset($db);
				//ProtocN("MyPcasp: sDbSatzId", $sDbSatzId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($sDbSatzId > 0)									// Bestehenden Satz aendern / Update
				{
					$sSqlPcaspDefQuali = 	"	UPDATE 	PcaspFlagQualification
												SET		QualiValidFrom  = ". $sDefQualiValidFrom ."
														, QualiUntil	= ". $sDefQualiUntil ."
														". $sSetDefQualiApproved ."
												WHERE	ID = ". $sDbSatzId ."
											;";
				}
				else
				{
					$sSqlPcaspDefQuali = 	"	INSERT INTO PcaspFlagQualification
													(
														QualiID
														, QualiTypId
														, QualiPcaspID
														, QualiPmscID
														, QualiValidFrom
														, QualiUntil
													)
												VALUES
													(
														". $DefQualiId."
														, ". $sDefQualiTypId ."
														, ". $nDsId ."
														, ". $nPmscId ."
														, ". $sDefQualiValidFrom ."
														, ". $sDefQualiUntil ."
													)
										;";
				}
				//ProtocN("MyPcasp: sSqlPcaspDefQuali", $sSqlPcaspDefQuali, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($bSqlExecAUS == false)							// Speichern aktiviert ?
				{
					$db 		= new db();
					$aDbResult	= $db->execute($sSqlPcaspDefQuali);
					unset($db);

					if ($aDbResult == false)						// Query fehler
					{
						ProtocN("MyPcasp: Problems occurred when saving (Def Qualification)", $sSqlPcaspDefQuali, false, __FUNCTION__, __LINE__, "Err.log");
						$aMsg['Text'] .= "MyPcasp - PcaspStammSave: Problems occurred when saving (Def Qualification)<br>";
					}
				}
				else
					ProtocN("MyPcasp: sSqlPcaspDefQuali", $sSqlPcaspDefQuali, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			} // foreach
		} 
	}


//---
//- Eigene Qualification speichern
//---
	if (($aMsg['Text'] == "") && (isset($aPostData['Qualification'])))
	{
		foreach ($aPostData['Qualification'] AS $nQualiKey => $aQualiEntry)
		{
			$sQualification	 = SecureInput($aPostData['Qualification'][$nQualiKey]);
			$sQualiValidFrom = sqlPrepareDate(SecureInput($aPostData['QualiValidFrom'][$nQualiKey]));
			$sQualiUntil	 = sqlPrepareDate(SecureInput($aPostData['QualiUntil'][$nQualiKey]));
			$sFlagQualiId 	 = SecureInput($aPostData['FlagQualiId'][$nQualiKey]);
			$sFlagQualiTypId = SecureInput($aPostData['FlagTypId'][$nQualiKey]);

			if ($sRoleID == CLIENT_MRQ)
			{
				isset($aPostData['QualiApproved'][$nQualiKey]) ? $sQualiApproved = 1 : $sQualiApproved = 0;
				$sSetQualiApproved = ", QualiApproved	 = ". $sQualiApproved ."";
			}
			else
				$sSetQualiApproved = "";

			if ($sQualification != "")								// Leere Felder nicht speichern
			{
				$sDbSatzId	= "";
				$sSqlTest	= "SELECT ID FROM PcaspQualification WHERE PcaspID = ". $nDsId ." AND PmscID = ". $nPmscId ." AND QualiKey = ". $nQualiKey .";";
				//ProtocN("MyPcasp: sSqlTest", $sSqlTest, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				$db 	= new db();
				$aDummy	= $db->GetSqlValue($sSqlTest, $sDbSatzId);
				unset($db);
				//ProtocN("MyPcasp: sDbSatzId", $sDbSatzId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($sDbSatzId > 0)									// Bestehenden Satz aendern / Update
				{
					$sSqlPcaspQuali = 	"	UPDATE 	PcaspQualification
											SET		Qualification 	 = '". $sQualification ."'
													, QualiValidFrom = ". $sQualiValidFrom ."
													, QualiUntil	 = ". $sQualiUntil ."
													". $sSetQualiApproved ."
											WHERE	ID = ". $sDbSatzId ."
										;";
				}
				else
				{
					$sSqlPcaspQuali = 	"	INSERT INTO PcaspQualification
													(
														PcaspID
														, PmscID
														, QualiKey
														, Qualification
														, QualiValidFrom
														, QualiUntil
													)
												VALUES
													(
														". $nDsId ."
														, ". $nPmscId ."
														, ". $nQualiKey ."
														, '". $sQualification ."'
														, ". $sQualiValidFrom ."
														, ". $sQualiUntil ."
													)
										;";
				}
				//ProtocN("MyPcasp: sSqlPcaspQuali", $sSqlPcaspQuali, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($bSqlExecAUS == false)							// Speichern aktiviert ?
				{
					$db 		= new db();
					$aDbResult	= $db->execute($sSqlPcaspQuali);
					unset($db);

					if ($aDbResult == false)						// Query fehler
					{
						ProtocN("MyPcasp: Problems occurred when saving (Qualification)", $sSqlPcaspQuali, false, __FUNCTION__, __LINE__, "Err.log");
						$aMsg['Text'] .= "MyPcasp - PcaspStammSave: Problems occurred when saving (Qualification)<br>";
					}
				}
				else
					ProtocN("MyPcasp: sSqlPcaspQuali", $sSqlPcaspQuali, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			} // foreach
		} 
	}


//---
//- Default Flag Qualification speichern
//---
	if (($aMsg['Text'] == "") && (isset($aPostData['FlagQualiBezeichnung'])))
	{
		foreach ($aPostData['FlagQualiBezeichnung'] AS $nFlagQualiKey => $aFlagQualiEntry)
		{
			$sFlagQualiId 			= SecureInput($aPostData['FlagQualiId'][$nFlagQualiKey]);
			$sFlagQualiTypId 		= SecureInput($aPostData['FlagTypId'][$nFlagQualiKey]);
			$sFlagQualiValidFrom	= sqlPrepareDate(SecureInput($aPostData['FlagQualiValidFrom'][$nFlagQualiKey]));
			$sFlagQualiUntil		= sqlPrepareDate(SecureInput($aPostData['FlagQualiUntil'][$nFlagQualiKey]));

			if ($sRoleID == CLIENT_MRQ)
			{
				isset($aPostData['FlagQualiApproved'][$nFlagQualiKey]) ? $sFlagQualiApproved = 1 : $sFlagQualiApproved = 0;
				$sSetFlagQualiApproved = ", QualiApproved = ". $sFlagQualiApproved ."";
			}
			else
				$sSetFlagQualiApproved = "";

			if ($sFlagQualiId != "")								// Leere Felder nicht speichern
			{
				$sDbSatzId	= "";
				$sSqlTest	= "SELECT ID FROM PcaspFlagQualification WHERE QualiID = ". $sFlagQualiId ." AND QualiPcaspID = ". $nDsId ." AND QualiPmscID = ". $nPmscId .";";
				//ProtocN("MyPcasp: sSqlTest", $sSqlTest, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				$db 	= new db();
				$aDummy	= $db->GetSqlValue($sSqlTest, $sDbSatzId);
				unset($db);
				//ProtocN("MyPcasp: sDbSatzId", $sDbSatzId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($sDbSatzId > 0)									// Bestehenden Satz aendern / Update
				{
					$sSqlPcaspFlagReq = 	"	UPDATE		PcaspFlagQualification
												SET			QualiValidFrom	= ". $sFlagQualiValidFrom ."
															, QualiUntil	= ". $sFlagQualiUntil ."
															". $sSetFlagQualiApproved ."
												WHERE		ID = ". $sDbSatzId ."
											;";
				}
			}

			if (($sFlagQualiId == "") ||
				($sDbSatzId == 0))
			{
				$sSqlPcaspFlagReq = 	"	INSERT INTO PcaspFlagQualification
												(
													QualiID
													, QualiTypId
													, QualiPcaspID
													, QualiPmscID
													, QualiValidFrom
													, QualiUntil
												)
											VALUES
												(
													". $sFlagQualiId."
													, ". $sFlagQualiTypId ."
													, ". $nDsId ."
													, ". $nPmscId ."
													, ". $sFlagQualiValidFrom ."
													, ". $sFlagQualiUntil ."
												)
									;";
			}
			//ProtocN("MyPcasp: sSqlPcaspFlagReq", $sSqlPcaspFlagReq, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

			if ($bSqlExecAUS == false)								// Speichern aktiviert ?
			{
				$db 		= new db();
				$aDbResult	= $db->execute($sSqlPcaspFlagReq);
				unset($db);

				if ($aDbResult == false)							// Query fehler
				{
					ProtocN("MyPcasp: Problems occurred when saving (Flag requirements)", $sSqlPcaspFlagReq, false, __FUNCTION__, __LINE__, "Err.log");
					$aMsg['Text'] .= "MyPcasp - PcaspStammSave: Problems occurred when saving (Flag requirements)<br>";
				}
			}
			else
				ProtocN("MyPcasp: sSqlPcaspFlagReq", $sSqlPcaspFlagReq, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		} // foreach
	} 

	if ($bSqlExecAUS == false)										// Debug OFF
	{
		if ($nCheckUrgent == 1)										// Dringende Ueberpruefung gefordert
		{
			//ProtocN("MyPcasp: nCheckUrgent - hier email", $nCheckUrgent, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			$aAddArgs 					= [];					// Argumentenarray anlegen
			$aAddArgs['PmscId']			= SecureInput($aPostData['PmscId']);		// Pmsc ID
			$aAddArgs['PcaspName']		= SecureInput($aPostData['FamilyName']);	// Pcasp Name
			//DebugArray($aAddArgs,	"NotApprovedInvoices - ". __FUNCTION__ ." - ". __LINE__ ." - aAddArgs", DEBUG_LOGFILE);	// Debugausgabe des Arrays
			$sMsg = SendEmailAlert(18, 0, "", "", __FUNCTION__, __LINE__, $aAddArgs); // 18 = PcaspCheckUrgentMail Alert
		}
	}

	return $aMsg;													// Und zurueck mit Fehlertext
} // PcaspStammSave()


//---------------------------------------------------------------------------
//- Name		:	SelectPcaspAktivFilter									-
//- Descript	:	HTML Selectionsbox (DropDown) PMSC						-
//- Args		:	(int) 	 $nMenuID			- Menue ID					-
//-					(int) 	 $nPmscID			- PMSC ID					-
//-					(string) $sOriginalFile		- Dieses php file			-
//-					(int)	 $nAktivFilter		- De-/Aktiv Filter			-
//- Ret-Values	:	keine (void)											-
//- created		:	14.11.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SelectPcaspAktivFilter($nMenuID, $nPmscID, $sOriginalFile, $nAktivFilter)
{
	$aAktivStatus = ["deactivated", "activ", "all"];

	echo "<TD class='norm_text ohne_rahmen width_240px'> PCASP Status:\n";
	echo "<SELECT name='AktivFilter' id='AktivFilter'>\n";

	foreach ($aAktivStatus AS $nKey => $aAktivStatusEntry)
	{
		$nAktivFilter == $nKey ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $nKey ."' ". $sSelect .">". $aAktivStatusEntry ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "</TD>\n";
} // SelectPcaspAktivFilter()


//---------------------------------------------------------------------------
//- Name		:	SelectPcaspPass											-
//- Descript	:	Selektieren der PCASP Passdaten 1 / 2					-
//- Args		:	(int) 	 $nPcaspId			- PCASP ID					-
//-					(int) 	 $sStyleFirst		- Style (css)				-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.09.2013 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SelectPcaspPass($nPcaspId, $sStyleFirst)
{
	$nDefIdx = 1;
	$aPass = ['1', '2'];

//---
//- Passdaten aus DB lesen
//---
	$sSql	= 	"	SELECT		PassportNumber	AS PassportNumber1
								, PassportNumber2
								, PassDateIssued2
								, PassValidUntil2
								, Pass2FileName
								, PlaceIssued2
					FROM		PcaspStammdaten
					WHERE		ID = ". $nPcaspId ."
				;";	
	//ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aPcasp	= $db->GetDBAssoc($sSql);
	unset($db);
	//DebugArray($aPcasp, "MyPcasp - SelectPcaspPass - aPcasp");	// Debug Ausgabe

	if (($aPcasp[$nDefIdx]['PassportNumber2'] != "") &&
		($aPcasp[$nDefIdx]['PassDateIssued2'] != "") &&
		($aPcasp[$nDefIdx]['PassValidUntil2'] != "") &&
		($aPcasp[$nDefIdx]['Pass2FileName'] != "")	 &&
		($aPcasp[$nDefIdx]['PlaceIssued2'] != ""))					// Nur wenn Pass 2 Daten vorhande
	{
		echo "<TD class='norm_text' style='". $sStyleFirst ."'>\n";
		echo "<SELECT name='Pass' id='Pass'>\n";					// Pass selektieren

		foreach ($aPass AS $nKey => $aPassEntry)
		{
			$sTmp = "PassportNumber".($nKey + 1);
			//ProtocN("MyPcasp: sTmp", $sTmp, false, __FUNCTION__, __LINE__, "test.log");

			$sText = $aPcasp[$nDefIdx][$sTmp];
			//ProtocN("MyPcasp: sText", $sText, false, __FUNCTION__, __LINE__, "test.log");

			echo "<OPTION value='". ($nKey + 1) ."'>". $sText ."</OPTION>\n";
		} // foreach

		echo "</SELECT>\n";
		echo "</TD>\n";
	}
	else															// Pass 1 anzeigen
	{
		HtmlMakeLabel($aPcasp[$nDefIdx]['PassportNumber1'], "norm_text", $sStyleFirst);
	}
} // SelectPcaspPass()


//---------------------------------------------------------------------------
//- Name		:	SelectPMSC												-
//- Descript	:	HTML Selectionsbox (DropDown) PMSC						-
//- Args		:	(int) 	 $nMenuID			- Menue ID					-
//-					(int) 	 $nPmscID			- PMSC ID					-
//-					(string) $sOriginalFile		- Dieses php file			-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.09.2013 - B. Fischer									-
//- changes		:	14.11.2014 - B. Fischer									-
//-						- Autoselect deaktiviert							-
//---------------------------------------------------------------------------

function SelectPMSC($nMenuID, $nPmscID, $sOriginalFile)
{
	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		role = '" . CLIENT_PMSC . "'
								AND deleted IS NULL
								AND activated IS NOT NULL 
					ORDER BY	Name
				;";	
	//ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aPmsc	= $db->GetDBAssoc($sSql);
	unset($db);

	echo "<TD class='norm_text ohne_rahmen'>PMSC:\n";
	echo "<SELECT name='p' id='p'>\n";
	echo "<OPTION value='0'> </OPTION>\n";

	foreach ($aPmsc AS $aPmscEntry)
	{
		$nPmscID == $aPmscEntry['ID'] ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aPmscEntry['ID'] ."' ". $sSelect .">". $aPmscEntry['Name'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "</TD>\n";
} // SelectPMSC()


//---------------------------------------------------------------------------
//- Name		:	SetDropdownBox											-
//- Descript	:	Erzeugen einer Dropdownbox								-
//- Args		:	(array)	 $aInputStruct	- Struktur der Inputfelder		-
//-					(int)	 $nKey			- Array Element	(Index)			-
//-					(int)	 $nTabIndex		- (Adresse) Tab Index			-
//-					(array)  $aPcaspStamm	- Datenarray aus DB				-
//-					(string) $sReadOnly		- Read Only						-
//-					(array)	 $aStatusOption	- Status Optionen				-
//-					(string) $sRoleId		- Role ID						-
//-					(string) $sMode			- Modus							-
//-					(int)	 $nTab			- Anz Tabs (Referenz)			-
//- Ret-Values	:	keine (void)											-
//- created		:	 2.09.2013 - B. Fischer									-
//- change		:	 3.09.2013 - B. Fischer									-
//-						- Status darf nur MRQ einstellen					-
//-					 5.11.2015 - B. Fischer									-
//-						- Farbe fuer Expired zugefuegt						-
//-					 6.02.2018 - B. Fischer									-
//-						- $nTab (Referenz) zugefuegt						-
//-						- Changed By an Status angefuegt					-
//---------------------------------------------------------------------------

function SetDropdownBox($aInputStruct, $nKey, $nTabIndex, $aPcaspStamm, $sReadOnly, $aStatusOption, $sRoleId, $sMode, &$nTab)
{
	$nDefIdx = 1;													// Default Index
	$sStyle	 = "";													// Style String

	if ($aInputStruct[$nKey]['DbName'] == "Status")					// Dropdownbox Status
	{
		switch ($aPcaspStamm[$nDefIdx][$aInputStruct[$nKey]['DbName']])
		{
			case "0":												// pending - Blau
				$sStyle = "background-color:#0000FF;color:#FFFFFF";
				break;

			case "1":												// Positiv - OK - Gruen
				$sStyle = "background-color:#00FF00;";
				break;

			case "2":												// Concerns - Geht so - Gelb
				$sStyle = "background-color:#FFFF00;";
				break;

			case "3":												// Negativ - No Go - Rot
				$sStyle = "background-color:#FF0000;";
				break;

			case "4":												// Expired - Cyan
				$sStyle = "background-color:#00FFFF;"; //#FF8C00;";
				break;

			default:												// default
				$sStyle = "background-color:Gainsboro;";
				break;
		} // switch
	}


	if (($sMode == "edit") && ($sRoleId == ""))						// Nur MRQ
	{
		echo "<TD class='ohne_rahmen text_norm'><SELECT name='". $aInputStruct[$nKey]['DbName'] ."' id='". $aInputStruct[$nKey]['DbName'] ."' tabindex='". $nTabIndex ."'>\n";

		foreach ($aStatusOption AS $nOptionKey => $aOptionEntry)
		{
			$sSelected = $aPcaspStamm[$nDefIdx][$aInputStruct[$nKey]['DbName']] == $nOptionKey ? " selected" : "";
			echo "<OPTION value='". $nOptionKey ."' ". $sSelected ."> ". $aOptionEntry ."</OPTION>\n";
		} // foreach

		echo "</SELECT></TD>\n";
	}
	else
	{
		if ($aInputStruct[$nKey]['DbName'] != "Status")
		{
			HtmlMakeLabel($aStatusOption[$aPcaspStamm[$nDefIdx][$aInputStruct[$nKey]['DbName']]], "ohne_rahmen text_bold", $sStyle);
		}
		else														// Status mit Changed By Anzeigt 
		{
			//DebugArray($aPcaspStamm, "MyPcasp - ". __FUNCTION__ ." - ". __LINE__ ." - aPcaspStamm", DEBUG_LOGFILE);	// Debugausgabe des Arrays
			HtmlMakeLabel($aStatusOption[$aPcaspStamm[$nDefIdx][$aInputStruct[$nKey]['DbName']]], "ohne_rahmen text_bold", $sStyle);

			if ($aPcaspStamm[$nDefIdx]['StatusChanged'] != "" && $aPcaspStamm[$nDefIdx]['StatusChangedBy'] != "")
			{
				$sLabelText = "changed: ". $aPcaspStamm[$nDefIdx]['StatusChanged'] ." by ". GetUserNameById($aPcaspStamm[$nDefIdx]['StatusChangedBy']);
				HtmlMakeLabel($sLabelText, "ohne_rahmen text_norm", "", 2);	// Label Name
			}
			else 
				HtmlLeerTd(2, "ohne_rahmen");						// Leeres Feld anzeigen

			$nTab+=2;												// Tab Zaehler erhoehen
		}

		HtmlMakeInputField($aInputStruct[$nKey]['DbName'], "hidden", "", $aPcaspStamm[$nDefIdx][$aInputStruct[$nKey]['DbName']], true, "", "", "", 1);
	}
} // SetDropdownBox()


//---------------------------------------------------------------------------
//- Name		:	SetFlagBoxStatus										-
//- Descript	:	Speichern des Status der Flag Qualification Boxen		-
//- Args		:	(int)	 $nBox			- Box ID						-
//-					(int)	 $nBoxStatus	- Box Status					-
//- Ret-Values	:	keine (void)											-
//- created		:	 7.10.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SetFlagBoxStatus($nBox, $nBoxStatus)
{
	if (($nBox == 0) &&
		($nBoxStatus == 0))
	{
		$sSql = " SELECT DISTINCT ID FROM PcaspMdTypen;";
		//ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db  		= new db();
		$aMdTypen	= $db->GetDBAssoc($sSql);
		unset($db);

		foreach ($aMdTypen AS $aMdTypenEntry)
		{
			$_SESSION['FlagBox'][$aMdTypenEntry['ID']]['OnOff'] = 0;
		} // foreach
	}
	else
	{
		$_SESSION['FlagBox'][$nBox]['OnOff'] = $nBoxStatus;
	}

	//DebugArray($_SESSION['FlagBox'], "SESSION");
} // SetFlagBoxStatus()


//---------------------------------------------------------------------------
//- Name		:	ShowStructure											-
//- Descript	:	Struktur der Erfassungsfelder anzeigen					-
//- Args		:	(array)	 $aBerechtigung			- Berechtigungsarray	-
//-					(int)	 $nBerID				- Berechtigungs ID		-
//-					(int) 	 $nMenuID				- Menue ID				-
//-					(array)	 $aInputStruct	- Struktur der Inputfelder		-
//-					(int)	 $nKey			- Array Element	(Index)			-
//-					(int)	 $nTab			- (Adresse) Anz. Tabs			-
//-					(int)	 $nTabIndex		- (Adresse) Tab Index			-
//-					(array)  $aPcaspStamm	- Datenarray aus DB				-
//-					(string) $sReadOnly		- Read Only						-
//-					(array)	 $aStatusOption	- Status Optionen				-
//-					(string) $sRoleId		- Role ID						-
//-					(string) $sMode			- Modus							-
//-					(int)	 $nDsId			- Datensatz Nr.					-
//- Ret-Values	:	keine (void)											-
//- created		:	30.08.2013 - B. Fischer									-
//- change		:	 1.10.2013 - B. Fischer									-
//-						- Sonderfaelle + Anmerkungen eingebunden 			-
//-						- Sonderfall StatusRemark zugefuegt (Nur MRQ)		-
//-						- Anmerkung Alter zugefuegt							-
//-					18.12.2013 - B. Fischer									-
//-						- $nDsId zugefuegt									-
//-						- Type Button zugefuegt								-
//-						- Button nur anzeigen, wenn Link vorhanden			-
//-					31.01.2014 - B. Fischer									-
//-						- $aBerechtigung, $nBerID, $nMenuID zugefuegt		-
//-						- Anzeige Bilder / Dokumente getrennt				-
//-					 4.02.2014 - B. Fischer									-
//-						- nCols aufgeteilt in nLabelCols + nInputCols		-
//-					 2.06.2014 - B. Fischer									-
//-						- Rahmen (Subtable) bei New um die Passport Daten	-
//-					 8.10.2014 - B. Fischer									-
//-						- PMSC darf Status lesen, wenn concerns				-
//-					 9.10.2014 - B. Fischer									-
//-						- Sonderfall PMSC Remark eingebunden				-
//-					 8.01.2015 - B. Fischer									-
//-						- Status Remark wird PMSC auch bei negativ angezeigt-
//-					30.10.2015 - B. Fischer									-
//-						- Upload fuer MRQ freigegeben						-
//---------------------------------------------------------------------------

function ShowStructure($aBerechtigung, $nBerID, $nMenuID, $aInputStruct, $nKey, &$nTab, &$nTabIndex, $aPcaspStamm, $sReadOnly, $aStatusOption, $sRoleId, $sMode, $nDsId)
{
	$bExport = null;
 $nDefIdx 		= 1;											// Default Index
	$sJs	 		= "";											// Javascript String
	$sTdAdd	 		= "";											// TD Add
	$sOriginalFile  = basename(__FILE__);							// Original Filename
	$sPath			= "uploads/Client/". $aPcaspStamm[$nDefIdx]['PmscID'] ."/PCASP/";
	$bShowButton	= true;
	$bPic			= false;
	$bSubTable		= false;
	$nLabelCols		= 1;
	$nInputCols		= 1;
	$sTextColor = "text_norm";

	if (isset($aInputStruct[$nKey]['LabelCols']))
		$nLabelCols = $aInputStruct[$nKey]['LabelCols'];

	if (isset($aInputStruct[$nKey]['InputCols']))
		$nInputCols = $aInputStruct[$nKey]['InputCols'];

	if (($sMode == "new") &&
		($aInputStruct[$nKey]['DbName'] == "PassportNumber"))
	{
 		HtmlEmptyTabColums($aInputStruct[0]['MaxTab'], "ohne_rahmen");	// Anz Tab formatieren
	}

	if ($aInputStruct[$nKey]['Type'] == "Label")
	{
		if (($sMode == "new") &&
			($aInputStruct[$nKey]['FName'] == "Passport"))
			HtmlLeerTd(1, "ohne_rahmen");							// Leeres Feld anzeigen
		else
			HtmlMakeLabel($aInputStruct[$nKey]['FName'], "ohne_rahmen text_norm", "", $nLabelCols);	// Label Name
		$nTab++;
	}
	else
	{
		$aInputStruct[$nKey]['Type'] == "Number"	? $sJs = "onchange=\"javascript:my_isNumber(this);\"" 				: "";

		if ($aInputStruct[$nKey]['Type'] == "Date")					// Datumsfeld
		{
			$sJs = "onchange=\"javascript:CheckDatum(this.value, this, 0);\"";
			if ($sReadOnly == false)
				$sTdAdd = "<a href=\"javascript:OpenKalender('". $aInputStruct[$nKey]['DbName'] ."')\"><img src='images/calendar.png' border='0'></a>";


			if (($aInputStruct[$nKey]['DbName'] == "Birthday") && ($sRoleId == ""))		// Feld Birthday
			{
				$sGebJahr = date('Y', strtotime($aPcaspStamm[$nDefIdx][$aInputStruct[$nKey]['DbName']]));
				$sAktJahr = date('Y');

				if ((($sAktJahr - $sGebJahr) >= 45) || (($sAktJahr - $sGebJahr) <= 18))
					$sTextColor = "text_norm_rot"; 
			}
		}


//---
//- Sonderfaelle
//---
		if (($aInputStruct[$nKey]['DbName'] == "StatusRemark") ||	// Sonderfall Status Remark
			($aInputStruct[$nKey]['DbName'] == "PmscRemark"))		// Sonderfall Pmsc Remark
		{
			if (($sRoleId == CLIENT_MRQ) ||							// Nur MRQ
				(($sRoleId == CLIENT_PMSC) &&						// PMSC
				(($aPcaspStamm[$nDefIdx]['Status'] == 2) ||			// darf concerns 
				 ($aPcaspStamm[$nDefIdx]['Status'] == 3))))			//   oder negativ Status lesen und text schreiben 

			{
				HtmlMakeLabel($aInputStruct[$nKey]['FName'], "ohne_rahmen text_norm", "", $nLabelCols);	// Label Name
				$nTab++;
			}
		}
		else														// Normal Fall
		{
			if ($aInputStruct[$nKey]['Type'] != "Button")			// Button
			{
				HtmlMakeLabel($aInputStruct[$nKey]['FName'], "ohne_rahmen text_norm", "", $nLabelCols);	// Label Name
			}
			$nTab++;
		}
		$nTabIndex++;

		if ($aInputStruct[$nKey]['Type'] == "DropDown")				// Dropdown Box
		{
			SetDropdownBox($aInputStruct, $nKey, $nTabIndex, $aPcaspStamm, $sReadOnly, $aStatusOption, $sRoleId, $sMode, $nTab);
			$nTab++;
		}
		elseif ($aInputStruct[$nKey]['Type'] == "Button")			// Button
		{
			switch ($aInputStruct[$nKey]['DbName'])
			{
				case "UploadPass":									// Passport 1 Upload
					$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."','PCASP_PASS', '". $nDsId ."', '". $sOriginalFile ."', '');\"";
					($sReadOnly == false) || ($aBerechtigung[$nBerID]['RW'] == 0) ? $bShowButton = false : "";
					(($sRoleId != CLIENT_PMSC) && ($sRoleId != CLIENT_MRQ)) ? $bShowButton = false : "";
					break;

				case "UploadPass2":									// Passport 2 Upload
					$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."','PCASP_PASS2', '". $nDsId ."', '". $sOriginalFile ."', '');\"";
					($sReadOnly == false) || ($aBerechtigung[$nBerID]['RW'] == 0) ? $bShowButton = false : "";
					(($sRoleId != CLIENT_PMSC) && ($sRoleId != CLIENT_MRQ)) ? $bShowButton = false : "";
					break;

				case "UploadVacDocs":								// Vaccination Upload
					$sJs = "onclick=\"javascript:funOpenUpload('". $nMenuID ."','PCASP_VAC', '". $nDsId ."', '". $sOriginalFile ."', '". $aPcaspStamm[$nDefIdx]['ID'] ."');\"";
					($sReadOnly == false) || ($aBerechtigung[$nBerID]['RW'] == 0) ? $bShowButton = false : "";
					(($sRoleId != CLIENT_PMSC) && ($sRoleId != CLIENT_MRQ)) ? $bShowButton = false : "";
					break;

				case "ViewPass":									// View Pass 1
					$sPassFileName = $aPcaspStamm[$nDefIdx]['PassFileName'];
					$sExtension = GetExtension($sPassFileName);
					if ((strtoupper($sExtension) == "GIF") ||
						(strtoupper($sExtension) == "JPG") ||
						(strtoupper($sExtension) == "JPEG"))
						$bPic = true;

					if ($sPassFileName != "")
						$sJs = "onclick=\"javascript:OpenWindowShowFile('". $nMenuID ."', '". $sPath ."', '". $sPassFileName ."', '". $bPic ."', '". $aPcaspStamm[$nDefIdx]['PmscID'] ."');\"";
					else 
						$bShowButton = false;
					break;

				case "ViewPass2":									// View Pass 2
					$sPass2FileName = $aPcaspStamm[$nDefIdx]['Pass2FileName'];
					$sExtension = GetExtension($sPass2FileName);
					if ((strtoupper($sExtension) == "GIF") ||
						(strtoupper($sExtension) == "JPG") ||
						(strtoupper($sExtension) == "JPEG"))
						$bPic = true;

					if ($sPass2FileName != "")
						$sJs = "onclick=\"javascript:OpenWindowShowFile('". $nMenuID ."', '". $sPath ."', '". $sPass2FileName ."', '". $bPic ."', '". $aPcaspStamm[$nDefIdx]['PmscID'] ."');\"";
					else 
						$bShowButton = false;
					break;

			} // switch

			if ($bShowButton == true)
				HtmlMakeInputField($aInputStruct[$nKey]['DbName'], "button", "button_border", $aInputStruct[$nKey]['FName'], true, "", "", $sJs, $nInputCols, "width='20%' class='ohne_rahmen'");
			else
				HtmlLeerTd($nInputCols, "ohne_rahmen");				// Leeres Feld anzeigen

			$nTab++;
		}
		else
		{															// Input Feld


//---
//- Sonderfaelle
//---
			if ($aInputStruct[$nKey]['DbName'] == "StatusRemark")	// Sonderfall Status Remark
			{
				if ($sRoleId == CLIENT_MRQ)							// Nur MRQ
				{
					$bNurLesen = $sMode == "edit" ? false : true;	// Lese-/Schreibberechtigung				
					HtmlMakeInputField($aInputStruct[$nKey]['DbName'], "text", "width_". $aInputStruct[$nKey]['Size'] ."px", $aPcaspStamm[$nDefIdx][$aInputStruct[$nKey]['DbName']], $bNurLesen, "", "", $sJs, $nInputCols, "class='ohne_rahmen'", $sTdAdd, $bExport, $nTabIndex);
					$nTab++;
				}
				elseif (($sRoleId == CLIENT_PMSC) &&				// PMSC
						(($aPcaspStamm[$nDefIdx]['Status'] == 2) ||	// darf concerns 
						 ($aPcaspStamm[$nDefIdx]['Status'] == 3)))	//   oder negativ Status lesen und text schreiben 
				{
					HtmlMakeInputField($aInputStruct[$nKey]['DbName'], "text", "width_". $aInputStruct[$nKey]['Size'] ."px", $aPcaspStamm[$nDefIdx][$aInputStruct[$nKey]['DbName']], true, "", "", $sJs, $nInputCols, "class='ohne_rahmen'", $sTdAdd, $bExport, $nTabIndex);
					$nTab++;
				}
			}
			elseif ($aInputStruct[$nKey]['DbName'] == "PmscRemark")	// Sonderfall PMSC Remark
			{
				if ($sRoleId == CLIENT_MRQ)							// Nur MRQ
				{
					HtmlMakeInputField($aInputStruct[$nKey]['DbName'], "text", "width_". $aInputStruct[$nKey]['Size'] ."px", $aPcaspStamm[$nDefIdx][$aInputStruct[$nKey]['DbName']], true, "", "", $sJs, $nInputCols, "class='ohne_rahmen'", $sTdAdd, $bExport, $nTabIndex);
					$nTab++;
				}
				elseif (($sRoleId == CLIENT_PMSC) &&				// PMSC
						($aPcaspStamm[$nDefIdx]['Status'] == 2))	// darf concerns Status lesen und text schreiben
				{
					HtmlMakeInputField($aInputStruct[$nKey]['DbName'], "text", "width_". $aInputStruct[$nKey]['Size'] ."px", $aPcaspStamm[$nDefIdx][$aInputStruct[$nKey]['DbName']], $sReadOnly, "", "", $sJs, $nInputCols, "class='ohne_rahmen'", $sTdAdd, $bExport, $nTabIndex);
					$nTab++;
				}
			}
			else													// Normal Fall
			{
				HtmlMakeInputField($aInputStruct[$nKey]['DbName'], "text", "width_". $aInputStruct[$nKey]['Size'] ."px ".$sTextColor, $aPcaspStamm[$nDefIdx][$aInputStruct[$nKey]['DbName']], $sReadOnly, "", "", $sJs, $nInputCols, "class='ohne_rahmen'", $sTdAdd, $bExport, $nTabIndex);
				$nTab++;
			}
		}
	}

	if (($sMode == "new") &&
		($aInputStruct[$nKey]['DbName'] == "UploadPass") &&
		($bSubTable == true))
		HtmlSubTableEnd();											// Subtable schliessen	
} // ShowStructure()


//---------------------------------------------------------------------------
//- Name		:	SwitchFlagAktiv											-
//- Descript	:	Pcasp Flag Qualification Aktiv/Deaktiv setzen			-
//- Args		:	(bool)	 $bFS			- Switch Kennzeichen			-
//-					(int)	 $nFlagTyp		- Flagstate Typ ID				-
//-					(int) 	 $nPcaspId		- PCASP ID						-
//-					(string) $sRoleId		- Role ID						-
//- Ret-Values	:	(array)  $aMsg			- Message Array					-
//- created		:	29.09.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SwitchFlagAktiv($bFS, $nFlagTyp, $nPcaspId, $sRoleID)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$aMsg = [];

	$nDsId = "";

	$sSqlFS 	= "	SELECT	ID
					FROM	PcaspQualiTypStamm
					WHERE	PcaspID = ". $nPcaspId ."
							AND QualiTypID = ". $nFlagTyp ."
				;";
	//ProtocN("MyPcasp: sSqlFS", $sSqlFS, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSqlFS, $nDsId);
	unset($db);

	$nDsId > 0 ? $bInsert = false : $bInsert = true;
	$bFS == true ? $nAktiv = 1 : $nAktiv = 0;

	if ($bInsert == false)											// Update
	{
		$sSql = 	"	UPDATE 	PcaspQualiTypStamm
						SET		Aktiv 	= ". $nAktiv ."
						WHERE	ID = ". $nDsId ."
					;";
	}
	else															// Insert
	{
		$sSql = 	"	INSERT INTO PcaspQualiTypStamm
									(
										QualiTypID
										, PcaspID
										, Aktiv
									)
								VALUES
									(
										". $nFlagTyp ."
										, ". $nPcaspId ."
										, ". $nAktiv ."
									)
					;";
	}
	//ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)										// Speichern aktiviert ?
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)									// Query fehler
		{
			ProtocN("MyPcasp: Problems occurred when saving (SwitchFlagAktiv)", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$aMsg['Text'] = "MyPcasp - PcaspStammSave: Problems occurred when saving<br>";
		}
	}
	else
		ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $aMsg;
} // SwitchFlagAktiv()


//---------------------------------------------------------------------------
//- Name		:	SwitchFlagApproved										-
//- Descript	:	Pcasp Flag Qualification Approved/non Approved setzen	-
//- Args		:	(bool)	 $bFS			- Switch Kennzeichen			-
//-					(int)	 $nFlagTyp		- Flagstate Typ ID				-
//-					(int) 	 $nPcaspId		- PCASP ID						-
//-					(string) $sRoleId		- Role ID						-
//- Ret-Values	:	(array)  $aMsg			- Message Array					-
//- created		:	01.10.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SwitchFlagApproved($bFS, $nFlagTyp, $nPcaspId, $sRoleID)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$aMsg = [];

	$nDsId = "";

	$sSqlFS 	= "	SELECT	ID
					FROM	PcaspQualiTypStamm
					WHERE	PcaspID = ". $nPcaspId ."
							AND QualiTypID = ". $nFlagTyp ."
				;";
	//ProtocN("MyPcasp: sSqlFS", $sSqlFS, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSqlFS, $nDsId);
	unset($db);

	$nDsId > 0 ? $bInsert = false : $bInsert = true;
	$bFS == true ? $nApproved = 1 : $nApproved = 0;

	if ($bInsert == false)											// Update
	{
		$sSql = 	"	UPDATE 	PcaspQualiTypStamm
						SET		Approved 	= ". $nApproved ."
						WHERE	ID = ". $nDsId ."
					;";
	}
	else															// Insert
	{
		$sSql = 	"	INSERT INTO PcaspQualiTypStamm
									(
										QualiTypID
										, PcaspID
										, Approved
									)
								VALUES
									(
										". $nFlagTyp ."
										, ". $nPcaspId ."
										, ". $nApproved ."
									)
					;";
	}
	//ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)										// Speichern aktiviert ?
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)									// Query fehler
		{
			ProtocN("MyPcasp: Problems occurred when saving (SwitchFlagApproved)", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$aMsg['Text'] = "MyPcasp - PcaspStammSave: Problems occurred when saving<br>";
		}
	}
	else
		ProtocN("MyPcasp: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $aMsg;
} // SwitchFlagApproved()


?>