<?php

//---------------------------------------------------------------------------
//- Name	:	Contracts.php												-
//- Descript:	Contract Datenerfassung										-
//- created	:	30.11.2012 - B. Fischer										-
//- change	:	11.12.2012 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- ContractsSave()					geaendert			-
//-				12.12.2012 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- GetTermsByCompanyId() 			zugefuegt			-
//-				13.12.2012 - B. Fischer										-
//-					- GetContractData()					geaendert			-
//-					- GetViaPorts()						zugefuegt			-
//-				14.12.2012 - B. Fischer										-
//-					- GetGmtTimeDiff()					zugefuegt			-
//-				19.12.2012 - B. Fischer										-
//-					- GetTermsById()					zugefuegt			-
//-					- ContractsSave()					geaendert			-
//-					- ContractsOut()					geaendert			-
//-				20.12.2012 - B. Fischer										-
//-					- CalculateTimeDiff()				zugefuegt			-
//-					- CreateTimestamp()					zugefuegt			-
//-					- ContractsOut()					geaendert			-
//-					- OwnHtmlBody()						geaendert			-
//-					- ConvertStr()						zugefuegt			-
//-				21.12.2012 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- ContractsSave()					geaendert			-
//-					- CheckContractData()				zugefuegt			-
//-				27.12.2012 - B. Fischer										-
//-					- ListContracts()					zugefuegt			-
//-					- OwnHtmlBody()						geaendert			-
//-					- $bBack (Close)					zugefuegt			-
//-					- GetLastSCNoFromContracts()		zugefuegt			-
//-					- ContractsSave()					geaendert			-
//-					- GetLfdContractNoByCompanyId()		zugefuegt			-
//-					- CreateContractID()				zugefuegt			-
//-					- CheckContractData()				geaendert			-
//-					- ContractsOut()					geaendert			-
//-				11.01.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-				14.01.2013 - B. Fischer										-
//-					- ContractsSave()					geaendert			-
//-					- ContractsOut()					geaendert			-
//-					- GetContractData()					geaendert			-
//-					- CheckContractData()				geaendert			-
//-				15.01.2013 - B. Fischer										-
//-					- CheckContractData()				geaendert			-
//-				16.01.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-				17.01.2013 - B. Fischer										-
//-					- WithdrawnContract()				zugefuegt			-
//-					- DeclineContract()					zugefuegt			-
//-					- ConcludeContract()				zugefuegt			-
//-					- ContractsOut()					geaendert			-
//-					- ReopenContract()					zugefuegt			-
//-				18.01.2013 - B. Fischer										-
//-					- OwnHtmlBody()						geaendert			-
//-					- GetContractData()					geaendert			-
//-					- $bPricing	 zugefuegt									-
//-				 7.03.2013 - B. Fischer										-
//-					- Erstansicht auf Listenmodus umgestellt				-
//-					- Concluded Contracts aktiviert							-
//-					- ContractsOut()					geaendert			-
//-					- OwnHtmlBody()						geaendert			-
//-					- $nReederID	zugefuegt								-
//-					- SelectReeder()					zugefuegt			-
//-				 8.03.2013 - B. Fischer										-
//-					- $sBodyJSFileName zugefuegt							-
//-					- ContractsOut()					geaendert			-
//-				10.04.2013 - B. Fischer										-
//-					- GetCompanyIdByUserId()	in LIB verschoben			-
//-				19.04.2013 - B. Fischer										-
//-					- GetStatements()					zugefuegt			-
//-					- ContractsSave()					geaendert			-
//-					- ContractsOut()					geaendert			-
//-				22.04.2013 - B. Fischer										-
//-					- SelectReeder() nur auf der Listenseite				-
//-				29.04.2013 - B. Fischer										-
//-					- SetzeContractsMitSameContrIdWithdrawn() zugefuegt		-
//-					- ConcludeContract()				geaendert			-
//-					- ListContracts()					geaendert			-
//-					- GetContractStatus()				zugefuegt			-
//-				 7.05.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-				 8.05.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- GetContractData()					geaendert			-
//-					- SendContractInfoMail()			zugefuegt			-
//-				22.05.2013 - B. Fischer										-
//-					- SendContractInfoMail()			geaendert			-
//-					- ListContracts()					geaendert			-
//-					- $nCancelFilter					zugefuegt			-
//-					- CancelFilter()					zugefuegt			-
//-				31.05.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-				 3.06.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- ContractsSave()					geaendert			-
//-				 4.06.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- GetStatements()					geaendert			-
//-					- ContractsSave()					geaendert			-
//-				 1.07.2013 - B. Fischer										-
//-					- CheckContractData()				geaendert			-
//-					- ContractsOut()					geaendert			-
//-				 5.07.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- ConcludeContract()				geaendert			-
//-				 8.07.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-				 9.07.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- CancelFilter()					geaendert			-
//-				10.07.2013 - B. Fischer										-
//-					- GetContractStatus()				geaendert			-
//-					- GetListContracts()				zugefuegt			-
//-					- ListContracts()					geaendert			-
//-					- SendContractInfoMail()			geaendert			-
//-					- ContractsSave()					geaendert			-
//-					- OwnHtmlBody()						geaendert			-
//-					- CheckContractData()				geaendert			-
//-				11.07.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-				12.07.2013 - B. Fischer										-
//-					- ContractsSave()					geaendert			-
//-					- CheckContractData()				geaendert			-
//-					- ContractsOut()					geaendert			-
//-				15.07.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- ContractsSave()					geaendert			-
//-					- GetContractData()					geaendert			-
//-					- GetViaPorts()						geaendert			-
//-					- CheckContractData()				geaendert			-
//-				16.07.2013 - B. Fischer										-
//-					- ReopenContract()					geaendert			-
//-					- ContractsOut()					geaendert			-
//-					- SendContractInfoMail()			geaendert			-
//-				18.07.2013 - B. Fischer										-
//-					- OwnHtmlBody()						geaendert			-
//-					- Temp Session fuer EIN Contract eingebunden			-
//-					- ContractsOut()					geaendert			-
//-				19.07.2013 - B. Fischer										-
//-					- GetNotExpiredAccessByContractId()	zugefuegt			-
//-					- ListContracts()					geaendert			-
//-				22.07.2013 - B. Fischer										-
//-					- GetCompanyNameById() in LIB verschoben				-
//-				24.07.2013 - B. Fischer										-
//-					- GetContractData()					geaendert			-
//-					- ContractsSave()					geaendert			-
//-					- CheckContractData()				geaendert			-
//-					- ContractsOut()					geaendert			-
//-				25.07.2013 - B. Fischer										-
//-					- ContractsSave()					geaendert			-
//-					- ContractsOut()					geaendert			-
//-				26.07.2013 - B. Fischer										-
//-					- OwnHtmlBody()						geaendert			-
//-				 1.08.2013 - B. Fischer										-
//-					- ContractsSave()					geaendert			-
//-					- $bLock  zugefuegt										-
//-					- IsLockedBy()						zugefuegt			-
//-					- LockContract()					zugefuegt			-
//-					- ContractsOut()					geaendert			-
//-				 8.08.2013 - B. Fischer										-
//-					- UnLockStatement()					zugefuegt			-
//-				13.08.2013 - B. Fischer										-
//-					- LockContract()					geaendert			-
//-					- ConcludeContract()				geaendert			-
//-				15.08.2013 - B. Fischer										-
//-					- GetContractStatus() in LIB verschoben					-
//-					- LockContract()					geaendert			-
//-				24.09.2013 - B. Fischer										-
//-					- OwnHtmlBody()						geaendert			-
//-				 2.10.2013 - B. Fischer										-
//-					- OwnHtmlBody()						geaendert			-
//-				10.10.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-				11.10.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- CheckContractData()				geaendert			-
//-				18.10.2013 - B. Fischer										-
//-					- SendContractInfoMail()			geaendert			-
//-					- ConcludeContract()				geaendert			-
//-				21.10.2013 - B. Fischer										-
//-					- GetSameContractIDs()				zugefuegt			-
//-					- ReopenContract()					geaendert			-
//-					- ContractsOut()					geaendert			-
//-				25.10.2013 - B. Fischer										-
//-					- CreateSortOptions()				zugefuegt			-
//-					- SendContractInfoMail()			geaendert			-
//-					- LockContract()					geaendert			-
//-				28.10.2013 - B. Fischer										-
//-					- Mit $bUseStatements  Statement Erfassung/Verarbeitung	-
//-						deaktiviert (in jeder betreffenden Funktion)		-
//-				29.10.2013 - B. Fischer										-
//-					- ListContracts()					geaendert			-
//-					- ContractCancelation()				zugefuegt			-
//-					- ContractsOut()					geaendert			-
//-				 4.11.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- GetContractData()					geaendert			-
//-				12.11.2013 - B. Fischer										-
//-					- LockContract()					geaendert			-
//-					- Nach Save eines New Contracts wechselt die Ansicht	-
//-						in Listenmodus Proposed Contracts					-
//-					- OwnHtmlBody()						geaendert			-
//-					- GetListContracts()				geaendert			-
//-					- ListContracts()					geaendert			-
//-					- OwnHtmlBody()						geaendert			-
//-					- ContractsOut()					geaendert			-
//-				13.11.2013 - B. Fischer										-
//-					- GetTermsByCompanyId()				geaendert			-
//-					- GetTermsById()					geaendert			-
//-					- GetContractData()					geaendert			-
//-					- ContractsOut()					geaendert			-
//-					- CheckContractData()				geaendert			-
//-					- ContractsSave()					geaendert			-
//-				14.11.2013 - B. Fischer										-
//-					- GetContractData()					geaendert			-
//-					- ContractsOut()					geaendert			-
//-					- ContractsSave()					geaendert			-
//-				26.11.2013 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- ContractsSave()					geaendert			-
//-					- GetContractData()					geaendert			-
//-					- SelectUseCondition()				zugefuegt			-
//-					- GetTermCompany()					zugefuegt			-
//-					- GetTermsByCompanyId() in LIB ausgelagert				-
//-				27.11.2013 - B. Fischer										-
//-					- SelectUseCondition()				geaendert			-
//-					- ContractsOut()					geaendert			-
//-				 6.12.2013 - B. Fischer										-
//-					- SendContractInfoMail() -> LIB verschoben				-
//-				 9.12.2013 - B. Fischer										-
//-					- ConcludeContract()				geaendert			-
//-				15.01.2014 - B. Fischer										-
//-					- ListContracts()					geaendert			-
//-				16.01.2014 - B. Fischer										-
//-					- SetApprovedDeclinedByPmsc()		zugefuegt			-
//-					- $nApproveDeclineByPmsc zugefuegt						-
//-					- GetListContracts()				geaendert			-
//-					- ListContracts()					geaendert			-
//-					- DeclineContract()					geaendert			-
//-				21.01.2014 - B. Fischer										-
//-					- $bLockFix zugefuegt									-
//-					- LockFixContract()					zugefuegt			-
//-					- ContractsOut()					geaendert			-
//-				27.01.2014 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- CheckContractData()				geaendert			-
//-					- ContractsSave()					geaendert			-
//-				28.01.2014 - B. Fischer										-
//-					- OwnHtmlBody()						geaendert			-
//-				17.02.2014 - B. Fischer										-
//-					- CheckContractData()				geaendert			-
//-					- ContractsSave()					geaendert			-
//-					- ContractsOut()					geaendert			-
//-				20.02.2014 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-				12.03.2014 - B. Fischer										-
//-					- OwnHtmlBody()						geaendert			-
//-				14.03.2014 - B. Fischer										-
//-					- GetTermsById() -> LIB									-
//-				17.03.2014 - B. Fischer										-
//-					- CheckContractData()				geaendert			-
//-					- ContractsSave()					geaendert			-
//-					- ContractsOut()					geaendert			-
//-					- GetContractData()					geaendert			-
//-				24.03.2014 - B. Fischer										-
//-					- OwnHtmlBody()						geaendert			-
//-				25.03.2014 - B. Fischer										-
//-					- OwnHtmlBody()						geaendert			-
//-				31.03.2014 - B. Fischer										-
//-					- GetContractData()					geaendert			-
//-					- ContractsOut()					geaendert			-
//-					- ContractsSave()					geaendert			-
//-					- CheckContractData()				geaendert			-
//-				 4.04.2014 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-				11.04.2014 - B. Fischer										-
//-					- OwnHtmlBody()						geaendert			-
//-				10.06.2014 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- GetContractData()					geaendert			-
//-				16.06.2014 - B. Fischer										-
//-					- CancelFilter()					geaendert			-
//-					- GetListContracts()				geaendert			-
//-				19.06.2014 - B. Fischer										-
//-					- ListContracts()					geaendert			-
//-					- GetListContracts()				geaendert			-
//-					- DateFilter()						zugefuegt			-
//-				24.06.2014 - B. Fischer										-
//-					- ConcludeContract()				geaendert			-
//-					- GetPricingTerms()					zugefuegt			-
//-					- GetUsedContractTerms()			zugefuegt			-
//-				25.07.2014 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-				19.08.2014 - B. Fischer										-
//-					- CheckContractData()				geaendert			-
//-					- ContractsSave()					geaendert			-
//-				10.09.2014 - B. Fischer										-
//-					- $sDbOrder zugefuegt									-
//-					- OwnHtmlTabHeader()				zugefuegt			-
//-					- GetListContracts()				geaendert			-
//-					- ListContracts()					geaendert			-
//-					- OwnHtmlBody()						geaendert			-
//-				12.09.2014 - B. Fischer										-
//-					- GetListContracts()				geaendert			-
//-				19.09.2014 - B. Fischer										-
//-					- LockContract()					geaendert			-
//-				25.09.2014 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- CheckContractData()				geaendert			-
//					- ContractsSave()					geaendert			-
//-					- GetContractData()					geaendert			-
//-				 6.10.2014 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- ContractsSave()					geaendert			-
//-				14.10.2014 - B. Fischer										-
//-					- ConcludeContract()				geaendert			-
//-				20.10.2014 - B. Fischer										-
//-					- OwnHtmlBody()						geaendert			-
//-				 5.11.2014 - B. Fischer										-
//-					- ConvertStr(); -> LIB				verschoben			-
//-					- LockContract()					geaendert			-
//-				10.11.2014 - B. Fischer										-
//-					- LockContract()					geaendert			-
//-				20.11.2014 - B. Fischer										-
//-					- ConcludeContract()				geaendert			-
//-				17.12.2014 - B. Fischer										-
//-					- ContractsOut()					geaendert			-
//-					- GetTextTemplateText()				zugefuegt			-
//-				19.12.2014 - B. Fischer										-
//-					- CheckContractData()				geaendert			-
//-					- ContractsOut()					geaendert			-
//-				12.01.2015 - B. Fischer										-
//-					- OwnHtmlHeader()					geaendert			-
//-																			-
//-				15.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

define('AUTOSUGGEST', true); 										// Autosuggest einbinden
define('XBTOOLTIP',   true); 										// XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ContractsOut();
CancelFilter();
CheckContractData();
ConcludeContract();
ContractCancelation();
ContractsSave();
CreateContractID();
CreateSortOptions();
DateFilter();
DeclineContract();
GetContractData();
GetLastSCNoFromContracts();
GetLfdContractNoByCompanyId();
GetListContracts();
GetNotExpiredAccessByContractId();
GetPricingTerms();
GetSameContractIDs();
GetStatements();
GetTermCompany();
GetTextTemplateText();
GetUsedContractTerms();
GetViaPorts();
ListContracts();
LockContract();
LockFixContract();
MakeAutoVesselSelect();
OwnHtmlBody();
OwnHtmlHeader();
OwnHtmlTabHeader();
ReopenContract();
SelectReeder();
SelectRegion();
SelectUseCondition();
SetApprovedDeclinedByPmsc();
SetzeContractsMitSameContrIdWithdrawn();
UnLockStatement();
WithdrawnContract();

*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen
require_once ('lib/email.php');										// Lib Funktionen

require_once ('lib/InvoiceFunctions.php');							// Lib Funktionen fuer Invoice
require_once ('lib/fpdf/fpdf.php');
require_once ('lib/fpdi/fpdi.php');
require_once ('lib/cl_InvoiceDetailsPdf.php');						// Klasse PDF fuer Invoice Details


$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

// ShowGET();
// ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "Contracts";									// Name HTML Funktion
$sJSFileName		= "Contracts";									// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "Contracts";									// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sStep 				= $_GET['step'];								// Blaetterfunktion
$sCoId				= $_GET['key'];									// Datensatznummer
$sTitle				= "Contract";									// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nCancelFilter		= 0;											// Cancelfilter
$nDefIdx			= 1;											// Default Index
$nReOpenId			= 0;											// Contract ID Reopen
$nCwdId				= 0;											// Contract Withdrawn ID
$nDecId				= 0;											// Contract Decline ID
$nConId				= 0;											// Contract Conclude ID
$sDbOrder			= "";											// Sort Option
$bUseStatements		= false;										// Statements deaktiviert
$sStartDate			= date('d.m.Y', mktime(0, 0, 0, (date("m") - 3), date("d"), date("Y")));	// Heute - 3 Monat als Timestamp


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- Userdaten festhalten
//---
$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);				// Userdaten in Array ablegen
//DebugArray($aUserData, "aUserData");								// Debug Ausgabe
//$sRoleID	= $aUserData[$nDefIdx]['role'];							// Role ID merken
$sRoleID	= $_SESSION['Role'];									// Role ID merken

if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '')
	$nReederID = $aUserData[$nDefIdx]['fk_company'];


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['li']) 		&& $_GET['li'] 		!= ""	? $nList			= $_GET['li']		: $nList = 0;
isset($_GET['CoId'])	&& $_GET['CoId'] 	!= ""	? $sCoId			= $_GET['CoId']		: "";
isset($_GET['cl'])		&& $_GET['cl'] 		== "0"	? $bBack			= false				: $bBack = true;
isset($_GET['p'])		&& $_GET['p'] 		== "1"	? $bPricing			= true				: $bPricing = false;
isset($_GET['sm'])		&& $_GET['sm'] 		!= ""	? $nReederID		= $_GET['sm']		: "";
isset($_GET['cf'])		&& $_GET['cf'] 		!= "" 	? $nCancelFilter	= $_GET['cf']		: "";
isset($_GET['CRep'])	&& $_GET['CRep'] 	!= "" 	? $nBack2Report		= $_GET['CRep']		: $nBack2Report = "";
isset($_GET['fix'])		&& $_GET['fix'] 	== "1" 	? $bLockFix			= true				: $bLockFix = false;
isset($_GET['mfrm'])	&& $_GET['mfrm'] 	!= "" 	? $nMfRemove		= $_GET['mfrm']		: $nMfRemove = 0;
isset($_GET['sw'])		&& $_GET['sw'] 		!= "" 	? $sWho				= $_GET['sw']		: $sWho = "";

isset($_GET['orderby']) && $_GET['orderby'] != "" 	? $sDbOrder .= $_GET['orderby'] : $sDbOrder .= "c.ID DESC";

isset($_GET['cwd'])		&& $_GET['cwd'] 	!= ""	? $nCwdId	 = $_GET['cwd']		: "";
isset($_GET['dec'])		&& $_GET['dec'] 	!= ""	? $nDecId	 = $_GET['dec']		: "";
isset($_GET['con'])		&& $_GET['con'] 	!= ""	? $nConId	 = $_GET['con']		: "";
isset($_GET['rewdr'])	&& $_GET['rewdr'] 	!= ""	? $nReOpenId = $_GET['rewdr']	: "";
isset($_GET['redec'])	&& $_GET['redec'] 	!= ""	? $nReOpenId = $_GET['redec']	: "";
isset($_GET['recon'])	&& $_GET['recon'] 	!= ""	? $nReOpenId = $_GET['recon']	: "";
isset($_GET['ul']) 		&& $_GET['ul'] 		!= ""	? $sUnlock	 = $_GET['ul']		: $sUnlock = "";
isset($_GET['l']) 		&& $_GET['l'] 		== "1"	? $bLock	 = true				: $bLock   = false;
isset($_GET['st']) 		&& $_GET['st'] 		== "1"	? $bStart	 = true				: $bStart  = false;

isset($_POST['CompanyID'])	&& $_POST['CompanyID'] 	!= "" ? $nCompanyID		= SecureInput($_POST['CompanyID'])	: $nCompanyID = GetCompanyIdByUserId($_SESSION['UID']);
isset($_POST['CoId'])		&& $_POST['CoId'] 		!= "" ? $sCoId			= SecureInput($_POST['CoId'])		: "";
isset($_POST['cDbId'])		&& $_POST['cDbId'] 		!= "" ? $nCDBID			= SecureInput($_POST['cDbId'])		: "";
isset($_POST['cf'])			&& $_POST['cf'] 		!= "" ? $nCancelFilter	= SecureInput($_POST['cf'])			: "";
isset($_POST['reeder'])		&& $_POST['reeder'] 	!= "" ? $nReederID		= SecureInput($_POST['reeder'])		: "";
isset($_POST['DateFrom'])	&& $_POST['DateFrom'] 	!= "" ? $sDateFrom		= SecureInput($_POST['DateFrom'])	: $sDateFrom 	= $sStartDate;
isset($_POST['DateTo'])		&& $_POST['DateTo'] 	!= "" ? $sDateTo		= SecureInput($_POST['DateTo'])		: $sDateTo 		= "";

isset($_POST['li']) 		&& $_POST['li'] 		!= ""  && $nList == 0	? $nList		= SecureInput($_POST['li'])	: "";
isset($_POST['ApproveDeclineByPmsc']) && $_POST['ApproveDeclineByPmsc'] != "" ? $nApproveDeclineByPmsc	= SecureInput($_POST['ApproveDeclineByPmsc']) : $nApproveDeclineByPmsc = 0;


//---
//- Approved Declined By Pmsc setzen
//---
if ($nApproveDeclineByPmsc > 0)
	SetApprovedDeclinedByPmsc($nApproveDeclineByPmsc);


//---
//- Temp Session fuer EIN Contract ?  Berechtigungen anpassen
//---
if ((isset($_SESSION['TmpShow']) && $_SESSION['TmpShow'] == 1) &&
	((isset($_SESSION['TmpContract']) && $_SESSION['TmpContract'] != "")))
{
	$aTmpContractData = GetContractTmpShowDatenByContractId($_SESSION['TmpContract']);
	$nCtrStatWithdrawn 		= ($aTmpContractData[$nDefIdx]['Withdrawn'] 		!= "") 	? true	: false;
	$nCtrStatDeclineBySo	= ($aTmpContractData[$nDefIdx]['DeclinedBySo']		!= "")	? true	: false;
	$nCtrStatDeclideByPmsc 	= ($aTmpContractData[$nDefIdx]['DeclinedByPmsc']	!= "")	? true	: false;
	$nCtrStatConcludeByPmsc	= ($aTmpContractData[$nDefIdx]['ConcludedByPmsc']	!= "")	? true	: false;
	$nCtrStatConcludeBySo	= ($aTmpContractData[$nDefIdx]['ConcludedBySo']		!= "")	? true	: false;

	if ((($nCtrStatConcludeByPmsc == true) && 
		($nCtrStatConcludeBySo == true)) ||
		(($nCtrStatDeclideByPmsc == true) || 
		 ($nCtrStatDeclineBySo == true) ||
		 ($nCtrStatWithdrawn == true)))
		$nList = CONCLUDED_CONTRACTS;
	else
		$nList = PROPOSED_CONTRACTS;

	$sCoId = $_SESSION['TmpContract'];
	$bBack = false;
}


if (($nCDBID == "") && ($sCoId != ""))
{
	$sSql = " SELECT ID FROM Contracts WHERE ContractID = '". $sCoId ."';";
	//ProtocN("Conracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $nCDBID);
	unset($db);
}

$aTmpArg['CoId']		 = $sCoId;
$aTmpArg['cDbId']		 = $nCDBID;
$aTmpArg['CompanyID']	 = $nCompanyID;
$aTmpArg['CancelFilter'] = $nCancelFilter;
$aTmpArg['Back2Report']  = $nBack2Report;
$aTmpArg['DbOrder']  	 = $sDbOrder;


//---
//- Modus auswerten
//---
switch ($nList)
{
	case NEW_VOYAGE:												// 1
		$sCoId = "";
		$sTitle = "New contract";
		break;

	case CONTRACTED_VOYAGES:										// 3
	case PROPOSED_CONTRACTS:										// 3
		$sTitle = "Proposed contracts";
		break;

	case CONCLUDED_CONTRACTS:										// 4
		if ($nCancelFilter == 5)
			$sTitle = "Declined Contracts";
		else
			$sTitle = "Concluded Contracts";
		break;

	case DECLINED_CONTRACTS:										// 5
		$sTitle = "Declined Contracts";
		break;

	case ACCEPTED_CONTRACTS:										// 6
		$sCoId = "";
		$sTitle = "Accepted contracts";
		break;

	case COMPLETED_CONTRACTS:										// 7
//		$sCoId = "";
		$sTitle = "Completed Contracts";
		break;

	default:
		die();
		break;
} // switch

if (($sMode == "edit") && ($nList == CONCLUDED_CONTRACTS))
	$sMode = "edit_concluded";

if ($bLock == true)													// wurde TimeSheet gelockt ?
{
	if ($bLockFix == true)
		$sMsg = LockFixContract($_POST);							// Contract Lock
	else
		$sMsg = LockContract($_POST);								// TimeSheet Daten verarbeiten
}


if ($sMode == "save")												// Daten speichern 
{
	$aMsg = ContractsSave($_POST, $_GET, $aUserData);				// Aenderungen speichern
	//DebugArray($aMsg, "aMsg");

	if ($aMsg['Err'] == "")
	{
		$sMsg = SendContractInfoMail('ContractInfo', $aMsg['CRefId'], $sCoId, $sRoleID, $nList);
		if (($sMsg == "") && ($nList == NEW_VOYAGE))
		{
			$nList = PROPOSED_CONTRACTS;
			$sTitle = "Proposed contracts";
		}
	}
	else
		$sMsg = $aMsg['Err'];

	if ($sMsg == "")
		$sMsg = $aMsg['Warn']; 
}

if ($sMode == "cwd")
{
	SecureInput($_POST['WithdrawnChange'] == "1") ? InsertContractLastAction($nCwdId, "Contract Withdrawn") : "";
	$sMsg = WithdrawnContract($nCwdId, $sWho);
}

if ($sMode == "dec")
{
	SecureInput($_POST['DeclinedSoChange'] == "1") 	 ? InsertContractLastAction($nDecId, "Contract Declined by Ship Manager") : "";
	SecureInput($_POST['DeclinedPmscChange'] == "1") ? InsertContractLastAction($nDecId, "Contract Declined by PMSC") 		: "";
	$sMsg = DeclineContract($nDecId, $sWho);
}

if ($sMode == "con")
{
	SecureInput($_POST['ConcludeSoChange'] == "1") 	 ? InsertContractLastAction($nConId, "Contract Concluded by Ship Manager") : "";
	SecureInput($_POST['ConcludePmscChange'] == "1") ? InsertContractLastAction($nConId, "Contract Concluded by PMSC") 	  	 : "";
	$nPricingId = $_POST[\CONCLUDEWITHPROPOSAL] == "" && $_POST[\CONCLUDEWITHPRICINGID] != "" ? SecureInput($_POST[\CONCLUDEWITHPRICINGID]) : SecureInput($_POST[\CONCLUDEWITHPROPOSAL]);
	$sMsg = ConcludeContract($nConId, $sWho, $nPricingId, $sCoId, $sRoleID, $nList);
}

if (($sMode == "rewdr") ||
	($sMode == "redec") ||
	($sMode == "recon"))
	$sMsg = ReopenContract($nReOpenId, $sMode);

if ($bUseStatements == true)
{
	if (($sRoleID == "") && ($sUnlock != ""))
		UnLockStatement($nCDBID, $sUnlock, true);
}

$sMode == "can" ? $bCancelContract = true : $bCancelContract = false;


//---
//- JavaScript
//---
$sJs =  "
			var nLfdPortNr = 2;
			var nLfdStateNr = 4;

			function funOrderTab(s_spalte, sFilter, sShow, sAddStr)
			{
				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&li=". $nList ."&mode=order&orderby='+s_spalte+'&filter='+sFilter+'&a='+sShow+sAddStr+'';
				document.data.submit();
			}  // funOrderTab()

		";


//---
//- HTML Ausgabe
//---
OwnHtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);		// HTML Header aufbauen (lib)
OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sRoleID, $sName, $sTitle, $sMode, $nList, $sCoId, $sOriginalFile, $sHelpFile, $sMsg, "", $sBodyJSFileName, $bBack, $bPricing, $aTmpArg);

//if (($sRoleID == "" || $nReederID == "") &&						// Nur MRQ 
//	(($sCoId == "") && ($nList != NEW_VOYAGE)))						// Nur auf der Listenseite

HtmlEmptyTabColums(10, "ohne_rahmen");
HtmlTrOpen();
HTMLSpaceline("ohne_rahmen", 10, 1, 15);							// Leerzeile ausgeben (Abstand)

if ((($sRoleID == CLIENT_MRQ) ||									// MRQ
 	 ($sRoleID == CLIENT_PMSC)) &&									// PMSC
	 ($sCoId == "") && 
	 ($nList != NEW_VOYAGE))										// Nur auf der Listenseite
		SelectReeder($nMenuID, $nReederID, $nList, $nCancelFilter);		// Reeder auswaehlen


//---
//- Eigener Daten-/Tabellenbereich
//---
if (($sCoId == "") && ($nList != NEW_VOYAGE))
{
//ProtocN("Contracts: nList", $nList, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//ProtocN("Contracts: nCancelFilter", $nCancelFilter, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($nList == DECLINED_CONTRACTS)								// Filter nur in Concluded Contracts
		CancelFilter($nList, $nMenuID, $nCancelFilter, $nReederID);

	DateFilter($nList, $nMenuID, $nCancelFilter, $nReederID, $sDateFrom, $sDateTo);
	HtmlTrClose();
	ListContracts($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nList, $nCompanyID, $sRoleID, $nReederID, $nCancelFilter);
}
elseif ($nList > 0)
{
	HtmlTrClose();
	ContractsOut($aBerechtigung, $nBerID, $nMenuID, $nCompanyID, $sRoleID, $sOriginalFile, $_POST, $sMode, $sMsg, $sStep, $nList, $sCoId, $nCDBID, $bBack, $bPricing, $bCancelContract, $nCancelFilter, $aUseContract, $nReederID, $nBack2Report, $aTmpArg);
}


//---
//- HTML End Bereich erzeugen
//---
if ($bExport == false)
{
	HtmlBodyFoot();											// Body Ende
	HtmlFoot();												// HTML Seitenende (lib)
}



//---
//- Funktionen ----------------------------------------
//--- 

//---------------------------------------------------------------------------
//- Name		:	ContractsOut											-
//- Descript	:	Ausgabe der Datenerfassungsmaske fuer Contract Daten	-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(int)	 $nCompanyID		- Company ID				-
//-					(string) $sRoleID			- Role ID					-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(array)	 $aPostData			- POST Daten				-
//-					(string) $sMode				- Modus						-
//-					(string) $sMsg				- Message					-
//-					(string) $sStep				- Blaetterfunktion			-
//-					(int)	 $nList				- Listenart					-
//-					(string) $sCoId				- Contract ID				-
//-					(int)	 $nCDBID			- Datenbank ID				-
//-					(bool)	 $bBack				- Ruecksprung / close		-
//-					(bool)	 $bPricing			- Pricing					-
//-					(bool)	 $bCancelContract	- Contract canceln			-
//-					(int)	 $nCancelFilter		- Cancel Filter				-
//-					(array)	 $aUseContract		- Use Contract Array		-
//-					(int)	 $nBack2Report		- Zurueck zu Status Report	-
//-					(int)	 $nReederID			- Reeder ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	30.11.2012 - B. Fischer									-
//- change		:	11.12.2012 - B. Fischer									-
//-						- IMO Laenge auf max 7 festgelegt					-
//-						- Voyage start + end (ETA) aus Erfassung raus		-
//-						- Vessel Detailsanzeige verschoben					-
//-					12.12.2012 - B. Fischer									-
//-						- Terms angebunden + dyn. Editfelder neu aufbereitet-
//-						- GetTermsByCompanyId()	eingebunden					-
//-					13.12.2012 - B. Fischer									-
//-						- GetViaPorts()	eingebunden + Via Ports	Erfassung	-
//-					19.12.2012 - B. Fischer									-
//-						- Freitext fuer additional travel data zugefuegt	-
//-						- Contract Erzeuger anzeigen						-
//-						- GetTermsById() eingebunden + TermIDs speichern	-
//-					20.12.2012 - B. Fischer									-
//-						- Berechnung der Onboard Zeit eingebunden. Hierfuer	-
//-						- CalculateTimeDiff(), CreateTimestamp() + 			-
//-							 DiffTime() eingebunden							-
//-					21.12.2012 - B. Fischer									-
//-						- Mandatory Fields gekennzeichnet					-
//-						- Bei fehlenden Werten nach Save, Felder mit		-
//-							bisherigen Eingaben wieder vorbelegen			-
//-					27.12.2012 - B. Fischer									-
//-						- Vertragsbuttons zugefuegt							-
//-						- Withdrawn eingebunden								-
//-					11.01.2013 - B. Fischer									-
//-						- JS:ContractDateOk() eingebunden					-
//-						- JS:CheckContractDate() eingebunden				-
//-						- nTabIndex fuer Eingabefeld Reihenfolge eingebunden-
//-					14.01.2013 - B. Fischer									-
//-						- Atd1 in ActFreeboard geaendert					-
//-						- Atd2 in ActSpeed geaendert						-
//-						- Atd3 in ActInformation geaendert					-
//-						- Layout Term Buttons umgestellt					-
//-						- Atd4 - 8 rausgenommen								-
//-					16.01.2013 - B. Fischer									-
//-						- FlagState als Input Feld ausgelegt				-
//-						- PMSC Daten bleiben bei SaveFehler erhalten		-
//-					17.01.2013 - B. Fischer									-
//-						- Conclude, Decline, Withdrawn logik eingefuegt		-
//-						- JS:ContractConcluded() eingebunden				-
//-						- JS:ContractDeclined()  eingebunden				-
//-						- JS:ContractWithdrawn() eingebunden				-
//-						- JS:ContractReOpen() eingebunden					-
//-					 7.03.2013 - B. Fischer									-
//-						- Button Pricing Details neben MRQ Terms gesetzt	-
//-					 8.03.2013 - B. Fischer									-
//-						- Specific Modifications Button in gruen wenn Terms	-
//-							vorliegen und Tooltip auf Button gelegt.		-
//-					19.04.2013 - B. Fischer									-
//-						- Contract Statements zugefuegt						-
//-					 7.05.2013 - B. Fischer									-
//-						- Bei New Contracts, keine Statements				-
//-						- Via Port Name mit none vorbelegt					-
//-						- Edit laesst nur Notice Aenderung zu				-
//-						- Ueberpruefung der Schreibberechtigung eingebunden	- 
//-					 8.05.2013 - B. Fischer									-
//-						- Contract Creator anzeigen							-
//-					31.05.2013 - B. Fischer									-
//-						- Pricing Buttons umgestellt (mehrere Buttons)		-
//-					 3.06.2013 - B. Fischer									-
//-						- StateCaptStandByHours + StatePmscStandByHours		-
//-							in Statement zugefuegt							-
//-					 4.06.2013 - B. Fischer									-
//-						- StateCaptStandByDate + StateCaptStandByTime  und	-
//-						- StatePmscStandByDate + StatePmscStandByDate		-
//-							neu in Statement zugefuegt						-
//-						- StatePmscHours -> StatePmscOnBoardHours geaendert	-
//-						- StateCaptHours -> StateCaptOnBoardHours geaemdert	-
//-					 1.07.2013 - B. Fischer									-
//-						- Dropdown Label "Boarding region" umbenannt in		-
//-							"Select PMSC"									-
//-					 5.07.2013 - B. Fischer									-
//-						- JS:ActivateConcludeButton() eingebunden			-
//-						- Dropdown fuer Conclude Proposol (Auswahl aktiviert-
//-							den Conclude Button)							-
//-					 8.07.2013 - B. Fischer									-
//-						- Add Proposal Button nur bei Propose Contracts		-
//-					 9.07.2013 - B. Fischer									-
//-						- Bei Concluded Contracts, Proposal Buttons einge-	-
//-							faerbt. Concluded Proposal gruen, ungueltiges	-
//-							Proposal rot									-
//-					11.07.2013 - B. Fischer									-
//-						- GetContractSpecTermsOpenStatus() eingebunden		-
//-							Sperren des Conclude Buttons, solange noch	 	-
//-							unbearbeitete Specific Terms vorhanden sind		-
//-					12.07.2013 - B. Fischer									-
//-						- Embarkation Time Update mit $sDate72, $sTime72,	-
//-							$sDate48, $sTime48, $sDate24 + $sTime24 zugef.	-
//-					15.07.2013 - B. Fischer									-
//-						- $bAprxUpdateReadonly24 wird 1 Std nach letzter	-
//-							Aenderung gesperrt								-
//-						- ConcludeSoChange, DeclinedSoChange, 				-
//-							WithdrawnChange, ConcludePmscChange +			-
//-							DeclinedPmscChange  zugefuegt					-
//-						- JS:CheckConcludeWithProposal()	eingebunden		-
//-						- Layout Umstellung. Button Block vor Statements	-
//-						- ViaPortApxEta zugefuegt							-
//-						- Der Conclude Button bleibt fuer PMSC solange		-
//-							gesperrt, bis der Reeder concluded hat			-
//-					16.07.2013 - B. Fischer									-
//-						- ReOpenChange zugefuegt							-
//-					18.07.2013 - B. Fischer									-
//-						- $_SESSION['TmpShow'] eingebunden					-
//-					24.07.2013 - B. Fischer									-
//-						- StatementLockSo + StatementLockPmsc zugefuegt		-
//-						- StateLockButton eingebunden						-
//-					25.07.2013 - B. Fischer									-
//-						- Statement SO + PMSC Standby + Board Zeiten 		-
//-							Schreibgeschuetzt. (Werden berechnet)			-
//-					 8.08.2013 - B. Fischer									-
//-						- StateLockButton eingebunden						-
//-					10.10.2013 - Proposal Button bei aktiven Contract 		-
//-									default in Gelb							-
//-					11.10.2013 - B. Fischer									-
//-						- GetGmtTimeDiff() auskommentiert. Zeiten werden	-
//-							nicht mehr berechnet, sondern in GMT erfasst	-
//-						- Statements + Embarkation Time Update  nur noch 	-
//-							anzeigen, wenn Contract	concluded				-
//-					21.10.2013 - B. Fischer									-
//-						- ExistProvisionalInvoice() eingebunden				-
//-					29.10.2013 - B. Fischer									-
//-						- ContractCancelation()	eingebunden					-
//-					 4.11.2013 - B. Fischer									-
//-						- Notice Aenderung auch nach conclude moeglich		-
//-						- IsTimeSheetLocked()		eingebunden				-
//-						- $sHinweisSo + $sHinweisPmsc mit Uhrzeit ausgeben	-
//-					12.11.2013 - B. Fischer									-
//-						- $nCancelFilter zugefuegt							-
//-					13.11.2013 - B. Fischer									-
//-						- MRQ Terms mit 3 Buttons anzeigen					-
//-					14.11.2013 - B. Fischer									-
//-						- GetNoticeHistory() eingebunden					-
//-					26.11.2013 - B. Fischer									-
//-						- Region Data Tab Spalte 'Use the conditions of'	-
//-							zugefuegt.										-
//-						- Parameter  aUseContract (array) zugefuegt			-
//-					27.11.2013 - B. Fischer									-
//-						- $nReederID zugefuegt								-
//-					16.12.2013 - B. Fischer									-
//-						- Hiddenfield FlagId zugefuegt						-
//-					21.01.2014 - B. Fischer									-
//-						- $sFixCost zugefuegt (Contract Lock weil Festpreis -
//-								und kein Timesheet							-
//-					27.01.2014 - B. Fischer									-
//-						- Natiaonality Captain, Officers, Crew zugefuegt	-
//-						- $sBmp4YesNo zugefuegt								-
//-					17.02.2014 - B. Fischer									-
//-						- Vesseldaten Zeile 3 (P&I Daten) eingebunden		-
//-					20.02.2014 - B. Fischer									-
//-						- Vesseldaten Zeile 3 in Zeile 2 eingebunden +		-
//-						- Vessel conform in Actual Zeile eingebunden, um	-
//-							Contract Seite zu kuerzen.						-
//-					17.03.2014 - B. Fischer									-
//-						- $sFaYesNo (Fire arms)	zugefuegt					-
//-					31.03.2014 - B. Fischer									-
//-						- $sDate120 + $sTime120 + $sDate96 + $sTime96		-
//-								zugefuegt									-
//-					 4.04.2014 - B. Fischer									-
//-						- $nBack2Report zugefuegt							-
//-					10.06.2014 - B. Fischer									-
//-						- Charterer zugefuegt								-
//-					25.07.2014 - B. Fischer									-
//-						- Term Button Text mit Mouseover anzeigen			-
//-					25.09.2014 - B. Fischer									-
//-						- $sOperationsSo + $sOperationsPmsc zugefuegt		-
//-					 6.10.2014 - B. Fischer									-
//-						- DropOff Point editierbar							-
//-					17.12.2014 - B. Fischer									-
//-						- Button TextTemplates in Remarks zugefuegt			-
//-					19.12.2014 - B. Fischer									-
//-						- Wenn Fehler beim Speichern, Selektion PMSC		-
//-								wieder zulassen								-
//---------------------------------------------------------------------------

function ContractsOut($aBerechtigung, $nBerID, $nMenuID, $nCompanyID, $sRoleID, $sOriginalFile, $aPostData, $sMode, $sMsg, $sStep, $nList, $sCoId, $nCDBID, $bBack, $bPricing, $bCancelContract, $nCancelFilter, $aUseContract, $nReederID, $nBack2Report, $aTmpArg)
{
	$nCtrStatConcludeBySo = null;
 $nCtrStatConcludeByPmsc = null;
 $sVesselFlag = null;
 $sFlagCountry = null;
 $sOnMouseOver = null;
 $sBmp4YesChecked = null;
 $sBmp4NoChecked = null;
 $sFaChecked = null;
 $sFaNoChecked = null;
 $nRegionId = null;
 $sRegionName = null;
 $i = null;
 $nCtrStatWithdrawn = null;
 $nCtrStatDeclineBySo = null;
 $nCtrStatDeclideByPmsc = null;
 $nProposalNr = null;
 $nAnzPricingDetails = null;
 $nAnzOpenTerms = null;
 $sReButton = null;
 $sEditNewFields = null;
 $sTabindex = null;
 $sContractText = null;
 $aPmscPortData = null;
 $nDefIdx		= 1;
	$nAnzTabs		= 10;
	$nTabIndex		= 0;
	$aContractData 	= [];
	$bExport		= false;
	$sReadOnly		= true;
	$bMandatory 	= false;

	$bUseStatements	= false;										// Statements deaktiviert

	if ($nList == NEW_VOYAGE)
	{
		$bMandatory = true;											// Pflichtfeld ON
		$sReadOnly = false;											// Schreibrecht ON
	}
	elseif ($sMode == "edit")
	{
		$bMandatory = true;											// Pflichtfeld ON

		if ($sRoleID == CLIENT_PMSC)								// PMSC
			$sReadOnly = true;										// Schreibrecht OFF
	}
	//protoc("nList", $nList);
	//protoc("nCompanyID", $nCompanyID);
	//protoc("sRoleID", $sRoleID);

	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "PmscTab");

	if ($bMandatory == true)
		echo "<TR><TD colspan='". $nAnzTabs ."' class='MandantoryField ohne_rahmen'> * = mandatory fields </TD></TR>\n";

	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");

	HtmlMakeInputField("li", "hidden", "", $nList, true, "", "", "", 1);
	HtmlTrOpen();

	if (($nList != NEW_VOYAGE) ||
		($nList == CONTRACTED_VOYAGES) ||
		($nList == CONCLUDED_CONTRACTS))
	{
		$aContractData = GetContractData($sRoleID);
		//DebugArray($aContractData, "aContractData");

		$nCDBID 				= $aContractData[$nDefIdx]['ID'];
		$nCtrStatWithdrawn 		= ($aContractData[$nDefIdx]['Withdrawn'] != "") 		? true	: false;
		$nCtrStatDeclineBySo	= ($aContractData[$nDefIdx]['DeclinedBySo'] != "")		? true	: false;
		$nCtrStatDeclideByPmsc 	= ($aContractData[$nDefIdx]['DeclinedByPmsc'] != "")	? true	: false;
		$nCtrStatConcludeByPmsc	= ($aContractData[$nDefIdx]['ConcludedByPmsc'] != "")	? true	: false;
		$nCtrStatConcludeBySo	= ($aContractData[$nDefIdx]['ConcludedBySo'] != "")		? true	: false;
		//printf("nCtrStatWithdrawn=(%d), nCtrStatDeclineBySo=(%d), nCtrStatDeclideByPmsc=(%d), nCtrStatConcludeByPmsc=(%d), nCtrStatConcludeBySo=(%d)<br>\n", $nCtrStatWithdrawn, $nCtrStatDeclineBySo, $nCtrStatDeclideByPmsc, $nCtrStatConcludeByPmsc, $nCtrStatConcludeBySo);

//		if ((($nCtrStatWithdrawn == true) ||
//			($nCtrStatDeclineBySo == true) ||
//			($nCtrStatDeclideByPmsc == true)) &&
//			($sMode != "edit") && 
//			($sMode != "edit_concluded") &&
//			($nBack2Report == 0))
//		{
//			//ProtocN("Contracts: 1- Disable nBack2Report", $nBack2Report, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//			echo "<script type='text/javascript'> DisableButton('Edit', 'true', '". __LINE__ ."'); </script>";
//		}


//---
//- Contract ID / User Info
//---
		$nGesperrt = (($sMode == "edit") || ($bBack == false) || ($nBack2Report == 1)) ? true : false;
		$nTabIndex++;
		HtmlMakeLabel("Contract ID:", "ohne_rahmen text_norm");		// Contract ID
		HtmlMakeInputField("CoId", "text", "width_180px", $aContractData[$nDefIdx]['ContractID'], $nGesperrt, "", "", "onchange=\"document.data.action='". $sOriginalFile ."?B=". $nMenuID ."';submit();\"", 2, "class='ohne_rahmen'", "", $bExport, $nTabIndex);

		HtmlMakeLabel("Created by: ".$aContractData[$nDefIdx]['CompanyName'], "ohne_rahmen text_bold", "", 3);
		$sUserInfo = "Name: ".$aContractData[$nDefIdx]['UserName']."\n"."eMail: ".$aContractData[$nDefIdx]['UserMail']."\n"."Phone: ".$aContractData[$nDefIdx]['UserPhone'];
		HtmlMakeLabel("from User: ".$aContractData[$nDefIdx]['UserName'], "ohne_rahmen text_bold", "", 2, 0);
		HtmlMakeLabel("at: ".$aContractData[$nDefIdx]['DateCreate'], "ohne_rahmen text_bold");

		HtmlLeerTd(($nAnzTabs - 9), "ohne_rahmen");
	}
	else
	{
		HtmlMakeLabel("Contract ID:", "ohne_rahmen text_norm");		// Contract ID
		HtmlMakeInputField("CoId", "text", "width_180px", $aContractData[$nDefIdx]['ContractID'], true, "", "", "", 3, "class='ohne_rahmen'");

		$sOperationsSo = GetOperationsByClientId($nCompanyID);
		HtmlMakeLabel("Operations:", "ohne_rahmen text_norm");		// Operations Shipmanager
		HtmlMakeInputField("OperationsSo", "text", "width_250px", $sOperationsSo, false, "", "", "", 2, "class='ohne_rahmen'");

		HtmlLeerTd(($nAnzTabs - 7), "ohne_rahmen");
	}

	HtmlTrClose();


//---
//- Proposed
//---
	if ($aContractData[$nDefIdx]['Proposed'] != "")
	{
		HtmlTrOpen();
		HtmlMakeLabel("Proposed:", "ohne_rahmen text_norm");		// Contract ID
		HtmlMakeInputField("Proposed", "text", "width_80px", $aContractData[$nDefIdx]['Proposed'], true, "", "", "", 1, "class='ohne_rahmen'");
		HtmlMakeLabel("by:", "ohne_rahmen text_norm");				// Contract ID
		HtmlMakeInputField("ProposedComp", "text", "width_130px", GetCompanyNameById($aContractData[$nDefIdx]['CompanyID']), true, "", "", "", 1, "class='ohne_rahmen'");

		$bReadWriteSo = $bReadWritePmsc = $sReadOnly;

		if (($sRoleID == CLIENT_BROKER) ||							// und Broker
			($sRoleID == CLIENT_REEDER) &&							// oder Reeder
			($sMode == "edit") &&									// Edit Mode
			($nCtrStatConcludeBySo == false))						// aber nur wenn noch nicht concluded
			$bReadWriteSo = false;

		$sOperationsSo = trim($aContractData[$nDefIdx]['OperationsSo']) == "" ? GetOperationsByClientId($aContractData[$nDefIdx]['CompanyID']) : $aContractData[$nDefIdx]['OperationsSo'];
		HtmlMakeLabel("Operations:", "ohne_rahmen text_norm");		// Operations Shipmanager
		HtmlMakeInputField("OperationsSo", "text", "width_250px", $sOperationsSo, $bReadWriteSo, "", "", "", 2, "class='ohne_rahmen'");

		if (($sRoleID == CLIENT_PMSC) &&							// PMSC
			($sMode == "edit") &&									// Edit Mode
			($nCtrStatConcludeByPmsc == false))						// aber nur wenn noch nicht concluded
			$bReadWritePmsc = false;

		$sOperationsPmsc = trim($aContractData[$nDefIdx]['OperationsPmsc']) == "" ? GetOperationsByClientId($aContractData[$nDefIdx]['fk_pmsc']) : $aContractData[$nDefIdx]['OperationsPmsc'];
		HtmlMakeLabel("Operations PMSC:", "ohne_rahmen text_norm");	// Operations Pmsc
		HtmlMakeInputField("OperationsPmsc", "text", "width_250px", $sOperationsPmsc, $bReadWritePmsc, "", "", "", 2, "class='ohne_rahmen'");

		HtmlTrClose();
	}

	HtmlMakeInputField("cDbId",		"hidden", "", $aContractData[$nDefIdx]['ID'], true, "", "", "", 1);
	HtmlMakeInputField("CompanyID",	"hidden", "", $nCompanyID, true, "", "", "", 1);
	HtmlMakeInputField("RoleID",	"hidden", "", $sRoleID, true, "", "", "", 1);


//---
//- Contract Withdrawn / Kennzeichnen
//---
	if (($aContractData[$nDefIdx]['Withdrawn'] != "") &&
		(($sRoleID == CLIENT_BROKER) ||								// oder Broker
		 ($sRoleID == CLIENT_REEDER) ||								// oder Reeder
		 ($sRoleID == CLIENT_PMSC)))								// Pmsc
	{
		//protoc("aContractData[$nDefIdx]['Withdrawn']", $aContractData[$nDefIdx]['Withdrawn']);
		echo "<script type='text/javascript'> ShowTitleAdd(' - Withdrawn at ". $aContractData[$nDefIdx]['Withdrawn'] ."', 'TitleAdd'); </script>";

		if ((($nList == CONTRACTED_VOYAGES) && ($sMode != "edit")) &&
			(($sCoId != "") && ($nList != NEW_VOYAGE)) &&
			($nBack2Report == 0))
		{
			//ProtocN("Contracts: 2- Disable nBack2Report", $nBack2Report, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			echo "<script type='text/javascript'> DisableButton('Edit', 'true', '". __LINE__ ."'); </script>";
		}
	}


//---
//- Contract Declined / Edit sperren
//---
	if ((($aContractData[$nDefIdx]['DeclinedBySo'] != "") ||
		 ($aContractData[$nDefIdx]['DeclinedByPmsc'] != "")) &&
		(($sRoleID == CLIENT_BROKER) ||								// oder Broker
		 ($sRoleID == CLIENT_REEDER) ||								// oder Reeder
		 ($sRoleID == CLIENT_PMSC)))								// Pmsc
	{
		//protoc("aContractData[$nDefIdx]['DeclinedBySo']", $aContractData[$nDefIdx]['DeclinedBySo']);
		echo "<script type='text/javascript'> ShowTitleAdd(' - Declined ', 'TitleAdd'); </script>";

		if ((($nList == CONTRACTED_VOYAGES) && ($sMode != "edit")) &&
			(($sCoId != "") && ($nList != NEW_VOYAGE)) &&
			($nBack2Report == 0))
		{
			//ProtocN("Contracts: 3- Disable nBack2Report", $nBack2Report, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			echo "<script type='text/javascript'> DisableButton('Edit', 'true', '". __LINE__ ."'); </script>";
		}
	}


//---
//- Contract Concluded / Edit sperren
//---
	if (($aContractData[$nDefIdx]['ConcludedByPmsc'] != "") &&		// Concluded by PMSC
		($sRoleID == CLIENT_PMSC))									// Pmsc
	{
		//protoc("aContractData[$nDefIdx]['ConcludedByPmsc']", $aContractData[$nDefIdx]['ConcludedByPmsc']);
		echo "<script type='text/javascript'> ShowTitleAdd(' - Concluded at ". $aContractData[$nDefIdx]['ConcludedByPmsc'] ."', 'TitleAdd'); </script>";

		if ((($nList == CONTRACTED_VOYAGES) && ($sMode != "edit")) &&
			(($sCoId != "") && ($nList != NEW_VOYAGE)) &&
			($nBack2Report == 0))
		{
			//ProtocN("Contracts: 4- Disable nBack2Report", $nBack2Report, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			echo "<script type='text/javascript'> DisableButton('Edit', 'true', '". __LINE__ ."'); </script>";
		}
	}

	if (($aContractData[$nDefIdx]['ConcludedBySo'] != "") &&
		 (($sRoleID == CLIENT_BROKER) ||							// oder Broker
		 ($sRoleID == CLIENT_REEDER)))								// oder Reeder
	{
		//protoc("aContractData[$nDefIdx]['ConcludedBySo']", $aContractData[$nDefIdx]['ConcludedBySo']);
		echo "<script type='text/javascript'> ShowTitleAdd(' - Concluded at ". $aContractData[$nDefIdx]['ConcludedBySo'] ."', 'TitleAdd'); </script>";

		if ((($nList == CONTRACTED_VOYAGES) && ($sMode != "edit")) &&
			(($sCoId != "") && ($nList != NEW_VOYAGE)) &&
			($nBack2Report == 0))
		{
			//ProtocN("Contracts: 5- Disable nBack2Report", $nBack2Report, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			echo "<script type='text/javascript'> DisableButton('Edit', 'true', '". __LINE__ ."'); </script>";
		}
	}


//---
//- Daten zuweisen. Aus Postdata oder DB
//---
	if (($sMode == "save") && ($sMsg != ""))
	{
		$sPortOrigin 		= SecureInput($aPostData['PortOrigin']);
		$sPortDestination	= SecureInput($aPostData['PortDestination']); 
		$sVesselName		= SecureInput($aPostData['VesselInContract']);
		$sImo				= SecureInput($aPostData['IMO']);
		$sYearBuild			= SecureInput($aPostData['YearBuild']);
		$sVesselType		= SecureInput($aPostData['VesselType']);
		$sVesselLength		= SecureInput($aPostData['VesselLength']);
		$sVesselWidth		= SecureInput($aPostData['VesselWidth']);
//		$sVesselFlag		= SecureInput($aPostData['Flagge']);
		$sVesselSpeed		= SecureInput($aPostData['VesselSpeed']);
		$sPuIClub			= SecureInput($aPostData['PuIClub']);
		$sPuIFrom			= SecureInput($aPostData['PuIFrom']);
		$sPuIUntil			= SecureInput($aPostData['PuIUntil']);
		$nActFreeboard		= SecureInput($aPostData['ActFreeboard']);
		$sActSpeed			= SecureInput($aPostData['ActSpeed']);
		$sNatCaptain 		= SecureInput($aPostData['NatCaptain']);
		$sNatOfficers 		= SecureInput($aPostData['NatOfficers']);
		$sNatCrew			= SecureInput($aPostData['NatCrew']);
		$sBmp4YesNo			= SecureInput($aPostData['Bmp4YesNo']);
		$sFaYesNo			= SecureInput($aPostData['FaYesNo']);
		$sActInformation	= SecureInput($aPostData['ActInformation']);
		$sContractText		= SecureInput($aPostData['contract_notice']);
		$sDate120			= SecureInput($aPostData['Date120']);
		$sTime120			= SecureInput($aPostData['Time120']);
		$sDate96			= SecureInput($aPostData['Date96']);
		$sTime96			= SecureInput($aPostData['Time96']);
		$sDate72			= SecureInput($aPostData['Date72']);
		$sTime72			= SecureInput($aPostData['Time72']);
		$sDate48			= SecureInput($aPostData['Date48']);
		$sTime48			= SecureInput($aPostData['Time48']);
		$sDate24			= SecureInput($aPostData['Date24']);
		$sTime24			= SecureInput($aPostData['Time24']);
//		$sAtd4				= SecureInput($aPostData['Atd4']);
//		$sAtd5				= SecureInput($aPostData['Atd5']);
//		$sAtd6				= SecureInput($aPostData['Atd6']);
//		$sAtd7				= SecureInput($aPostData['Atd7']);
//		$sAtd8				= SecureInput($aPostData['Atd8']);
	}
	else
	{
		$sPortOrigin		= $aContractData[$nDefIdx]['PortOrigin'] != "" ? $aContractData[$nDefIdx]['PortOrigin'] : ""; 
		$sPortDestination	= $aContractData[$nDefIdx]['PortDestination'] != "" ? $aContractData[$nDefIdx]['PortDestination'] : "";
		$sVesselName		= $aContractData[$nDefIdx]['VesselName'];
		$sImo				= $aContractData[$nDefIdx]['IMO'];
		$sYearBuild			= $aContractData[$nDefIdx]['YearOfBuild'];
		$sVesselType		= $aContractData[$nDefIdx]['VesselType'];
		$sVesselLength		= $aContractData[$nDefIdx]['VesselLength'];
		$sVesselWidth		= $aContractData[$nDefIdx]['VesselWidth'];
		$sVesselFlag		= $aContractData[$nDefIdx]['Flagge'];
		$sFlagCountry		= $aContractData[$nDefIdx]['FlagCountry'];
		$sVesselSpeed		= $aContractData[$nDefIdx]['VesselSpeed'];
		$sPuIClub			= $aContractData[$nDefIdx]['PuIClub'];
		$sPuIFrom			= $aContractData[$nDefIdx]['PuIFrom'];
		$sPuIUntil			= $aContractData[$nDefIdx]['PuIUntil'];
		$nActFreeboard		= $aContractData[$nDefIdx]['ActFreeboard'];
		$sActSpeed			= $aContractData[$nDefIdx]['ActSpeed'];
		$sNatCaptain 		= $aContractData[$nDefIdx]['NatCaptain'];
		$sNatOfficers 		= $aContractData[$nDefIdx]['NatOfficers'];
		$sNatCrew			= $aContractData[$nDefIdx]['NatCrew'];
		$sBmp4YesNo			= strval($aContractData[$nDefIdx]['Bmp4YesNo']);
		$sFaYesNo			= strval($aContractData[$nDefIdx]['FaYesNo']);
		$sActInformation	= ltrim($aContractData[$nDefIdx]['ActInformation']);
		$sDate120			= $aContractData[$nDefIdx]['Date120'];
		$sTime120			= $aContractData[$nDefIdx]['Time120'];
		$sDate96			= $aContractData[$nDefIdx]['Date96'];
		$sTime96			= $aContractData[$nDefIdx]['Time96'];
		$sDate72			= $aContractData[$nDefIdx]['Date72'];
		$sTime72			= $aContractData[$nDefIdx]['Time72'];
		$sDate48			= $aContractData[$nDefIdx]['Date48'];
		$sTime48			= $aContractData[$nDefIdx]['Time48'];
		$sDate24			= $aContractData[$nDefIdx]['Date24'];
		$sTime24			= $aContractData[$nDefIdx]['Time24'];
//		$sAtd4				= ltrim($aContractData[$nDefIdx]['Atd4']);
//		$sAtd5				= ltrim($aContractData[$nDefIdx]['Atd5']);
//		$sAtd6				= ltrim($aContractData[$nDefIdx]['Atd6']);
//		$sAtd7				= ltrim($aContractData[$nDefIdx]['Atd7']);
//		$sAtd8				= ltrim($aContractData[$nDefIdx]['Atd8']);

		if ($sDate120 == '01.01.1900')
		{
			$sDate120 = "";
			$sTime120 = "";
		}

		if ($sDate96 == '01.01.1900')
		{
			$sDate96 = "";
			$sTime96 = "";
		}

		if ($sDate72 == '01.01.1900')
		{
			$sDate72 = "";
			$sTime72 = "";
		}

		if ($sDate48 == '01.01.1900')
		{
			$sDate48 = "";
			$sTime48 = "";
		}

		if ($sDate24 == '01.01.1900')
		{
			$sDate24 = "";
			$sTime24 = "";
		}
	}


//---
//- Voyage from - to
//---
	HtmlTrOpen();
	$nTabIndex++;
	HtmlMakeLabel("Port Origin:", "ohne_rahmen text_norm");			// Port Origin
	HtmlMakeInputField("PortOrigin", "text", "width_130px", $sPortOrigin, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);

//	HtmlMakeLabel("Voyage start:", "ohne_rahmen text_norm");		// Startdatum
//	$sVoyageStart = $aContractData[$nDefIdx]['VoyageStart'] != "" ? $aContractData[$nDefIdx]['VoyageStart'] : ""; 
//	HtmlMakeInputField("VoyageStart", "text", "width_80px", $sVoyageStart, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'");

	$nTabIndex++;
	HtmlMakeLabel("Port Destination:", "ohne_rahmen text_norm");	// Port Destination
	HtmlMakeInputField("PortDestination", "text", "width_130px", $sPortDestination, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);

//	HtmlMakeLabel("Voyage end (ETA):", "ohne_rahmen text_norm");	// Enddatum
//	$sVoyageEnd = $aContractData[$nDefIdx]['VoyageEnd'] != "" ? $aContractData[$nDefIdx]['VoyageEnd'] : ""; 
//	HtmlMakeInputField("VoyageEnd", "text", "width_80px", $sVoyageEnd, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'");
	$nTabIndex++;
	HtmlMakeLabel("Charterer:", "ohne_rahmen text_norm");			// Contract ID
	HtmlMakeInputField("Charterer", "text", "width_250px", $aContractData[$nDefIdx]['Charterer'], $sReadOnly, "", "", "", 2, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
	HtmlLeerTd(($nAnzTabs - 7), "ohne_rahmen");
	HtmlTrClose();


//---
//- My Vessel / Ship
//---
	HtmlTrOpen();
	$nTabIndex++;
	HtmlMakeLabel("My Ship:", "ohne_rahmen text_norm", "", 1, $bMandatory);		// Label Vessel
	MakeAutoVesselSelect(0, 'VesselInContract', $sVesselName, $sReadOnly, $nTabIndex);		// Vessel selektieren (autosuggest)

	$nTabIndex++;
	HtmlMakeLabel("IMO:", "ohne_rahmen text_norm", "", 1, $bMandatory);			// IMO
	HtmlMakeInputField("IMO", "text", "width_60px", $sImo, $sReadOnly, "", "maxlength=7", "onchange=\"javascript:ajax_call_back('vessel', this.value);\"", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
	HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");
	HtmlTrClose();


	if ($bCancelContract == false)									// Anzeigen, wenn nicht im Modus Cancel
	{
//---
//- Vessel Data Zeile 1  (Build, Type, Flag
//---
		HtmlTrOpen();
		HtmlMakeLabel("Ship build:", "ohne_rahmen text_norm contract_info_bg");	// Label Year of Building
		HtmlMakeInputField("YearBuild", "text", "width_40px contract_info_bg", $sYearBuild, true, "text-align:right;", "", "", 1, "class='ohne_rahmen contract_info_bg'");

		HtmlMakeLabel("Ship type:", "ohne_rahmen text_norm contract_info_bg");	// Label Vessel Type
		HtmlMakeInputField("VesselType", "text", "width_100px contract_info_bg", $sVesselType, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

		HtmlMakeLabel("Flag State:", "ohne_rahmen text_norm contract_info_bg"); //  "", 1, false, "rowspan='2'");

		if ($nList == NEW_VOYAGE)
			$sFlagge = "";
		else
			$sFlagge = "<img src='images/flags/tiny/". $sVesselFlag ."' title='". $sFlagCountry ."' alt='". $sFlagCountry ."' border='0'>";
//	$sFlaggeImg = "<img src=\"images/flags/medium/".$sVesselFlag."\" title=\"".$sVesselFlag."\" alt=\"".$sVesselFlag."\" border=0>";
//	$sFlaggeImg = htmlentities($sFlaggeImg, ENT_QUOTES);
//	$sOnMouseOver = "onmouseover=\"XBT(this, {text: '".$sFlaggeImg."', className: 'xbtooltip'})\""; 
		echo "<TD class='ohne_rahmen text_norm contract_info_bg' $sOnMouseOver>\n";
		echo "<INPUT readonly='readonly' class='background_inactive contract_info_bg' style='text-align:center;' name='VesselFlag' id='VesselFlag' type='text' title='". $sFlagCountry ."' value='". $sFlagCountry ."'>\n";
		echo "</TD>\n";
		if ($sFlagge != "")
			HtmlMakeLabel($sFlagge, "ohne_rahmen text_norm contract_info_bg", "text-align:center;", 2, false);
		else
			HtmlLeerTd(2, "ohne_rahmen contract_info_bg");
//	HtmlMakeLabel($sFlagge." ".$sFlagCountry, "ohne_rahmen text_norm contract_info_bg", "text-align:center;", 1, false, $sOnMouseOver);// "rowspan='2'");
		$nFId = SecureInput($aPostData['FlagId']) != "" ? SecureInput($aPostData['FlagId']) : "0"; 
//		HtmlMakeInputField("FlagId", "hidden", "", "0");			// Flag ID
		HtmlMakeInputField("FlagId", "hidden", "", $nFId);			// Flag ID

		HtmlLeerTd(($nAnzTabs - 8), "ohne_rahmen");
		HtmlTrClose();


//---
//- Vessel Data Zeile 2 (Length, witdh, Speed)
//---
		HtmlTrOpen();
		HtmlMakeLabel("Ship length:", "ohne_rahmen text_norm contract_info_bg");	// Label Vessel Laenge
		HtmlMakeInputField("VesselLength", "text", "width_40px  contract_info_bg", $sVesselLength, true, "text-align:right;", "", "", 1, "class='ohne_rahmen contract_info_bg'");

		HtmlMakeLabel("Ship width:", "ohne_rahmen text_norm contract_info_bg");		// Label Vessel Breite
		HtmlMakeInputField("VesselWidth", "text", "width_40px  contract_info_bg", $sVesselWidth, true, "text-align:right;", "", "", 1, "class='ohne_rahmen contract_info_bg'");

		HtmlMakeLabel("Vessel speed:", "ohne_rahmen text_norm contract_info_bg");	// Label Vessel Speed
		HtmlMakeInputField("VesselSpeed", "text", "width_40px  contract_info_bg", $sVesselSpeed, true, "text-align:right;", "", "", 1, "class='ohne_rahmen contract_info_bg'");

		HtmlMakeLabel("P&I Club:", "ohne_rahmen text_norm contract_info_bg");		// Label P&I Club
		HtmlMakeInputField("PuIClub", "text", "contract_info_bg", $sPuIClub, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

		HtmlLeerTd(($nAnzTabs - 8), "ohne_rahmen");
		HtmlTrClose();


//---
//- Vessel Data Zeile 3 (P&I Club Daten)
//---
//		HtmlTrOpen();
//		HtmlMakeLabel("P&I Club:", "ohne_rahmen text_norm contract_info_bg");		// Label P&I Club
//		HtmlMakeInputField("PuIClub", "text", "contract_info_bg", $sPuIClub, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//		HtmlMakeLabel("P&I From:", "ohne_rahmen text_norm contract_info_bg");		// Label P&I From
//		HtmlMakeInputField("PuIFrom", "text", "contract_info_bg", $sPuIFrom, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//		HtmlMakeLabel("P&I Until:", "ohne_rahmen text_norm contract_info_bg");		// Label P&I Until
//		HtmlMakeInputField("PuIUntil", "text", "contract_info_bg", $sPuIUntil, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//		HtmlLeerTd(($nAnzTabs - 6), "ohne_rahmen");
//		HtmlTrClose();


//---
//- Additionals Zeile 4, 5, 6 + 7 (Freitext fuer additional travel data)
//---
		$nAddInfoTabs = 8;
		HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "", "text_bold ohne_rahmen", $nAddInfoTabs);
		HtmlEmptyTabColums($nAddInfoTabs, "ohne_rahmen");
		HtmlTrOpen();
		HtmlMakeLabel("Additional information for this voyage", "ohne_rahmen text_bold", "", $nAddInfoTabs);
		HtmlTrClose();

		HtmlTrOpen();
		$nTabIndex++;
		HtmlMakeLabel("Actual:", "ohne_rahmen text_norm", "", 1, $bMandatory);	// Actual Freeboard
		HtmlMakeLabel("freeboard (meter):", "ohne_rahmen text_norm", "text-align:right;", 1, $bMandatory);	// Actual Freeboard
		HtmlMakeInputField("ActFreeboard", "text", "width_60px", $nActFreeboard, $sReadOnly, "", "", "onchange=\"javascript:CheckFreeboard(this.value, this.id);\"", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);

		$nTabIndex++;
		HtmlMakeLabel("max. Speed (knots):", "ohne_rahmen text_norm", "text-align:right;", 1, $bMandatory);		// Actual Speed
		HtmlMakeInputField("ActSpeed", "text", "width_60px", $sActSpeed, $sReadOnly, "", "", "onchange=\"javascript:CheckSpeed(this.value, this.id);\"", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
		HtmlLeerTd(($nAnzTabs - 5), "ohne_rahmen");
		HtmlTrClose();

		HtmlTrOpen();
		HtmlMakeLabel("Nationality:", "ohne_rahmen text_norm", "", 1);							// Nationalitaet
		HtmlMakeLabel("Captain:", "ohne_rahmen text_norm", "text-align:right;", 1);				// Captain
		HtmlMakeInputField("NatCaptain", "text", "", $sNatCaptain, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);

		HtmlMakeLabel("Officers:", "ohne_rahmen text_norm", "text-align:right;", 1);			// Offiziere
		HtmlMakeInputField("NatOfficers", "text", "", $sNatOfficers, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);

		HtmlMakeLabel("Crew:", "ohne_rahmen text_norm", "text-align:right;", 1);				// Crew
		HtmlMakeInputField("NatCrew", "text", "width_85pr", $sNatCrew, $sReadOnly, "", "", "", 2, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
		HtmlTrClose();

		HtmlTrOpen();
		HtmlMakeLabel("BMP4 adequately applied:", "ohne_rahmen text_norm", "", 1, $bMandatory);	// Vessel Conform BMP4

		if ($sReadOnly == true)
		{
			if (($sBmp4YesNo == "Yes") || ($sBmp4YesNo == 1))
			{
				$sBmp4Yes = "Yes: <img src='images/radio_on.png' border=0>"; 
				$sBmp4No  = "No: <img src='images/radio_off.png' border=0>";
				HtmlMakeInputField("Bmp4YesNo", "hidden", "", "Yes");
			}
			else
			{
				$sBmp4Yes = "Yes: <img src='images/radio_off.png' border=0>";
				$sBmp4No  = "No: <img src='images/radio_on.png' border=0>"; 
				HtmlMakeInputField("Bmp4YesNo", "hidden", "", "No");
			} 

			HtmlMakeLabel($sBmp4Yes, "ohne_rahmen text_norm", "text-align:right;", 1);
			HtmlMakeLabel($sBmp4No,  "ohne_rahmen text_norm", "", 1);
		}
		else
		{
			($sBmp4YesNo == 'Yes') || ($sBmp4YesNo == 1) ? $sBmp4YesChecked = " checked='checked' " : ""; 
			($sBmp4YesNo == 'No')  || ($sBmp4YesNo == 1) ? $sBmp4NoChecked  = " checked='checked' "	: "";
			HtmlMakeInputField("Bmp4YesNo", "radio", "ohne_rahmen text_norm", "Yes", false, "text-align:right;", $sBmp4YesChecked, "", 1, "class='ohne_rahmen text_norm' style='text-align:right;'");
			HtmlMakeInputField("Bmp4YesNo", "radio", "ohne_rahmen text_norm", "No",  false, "", $sBmp4NoChecked,  "", 1, "class='ohne_rahmen text_norm'");
		}

		HtmlMakeLabel("Fire arms requested?:", "ohne_rahmen text_norm", "text-align:right;", 1, $bMandatory);	// Fire Arms
		if ($sReadOnly == true)
		{
			if (($sFaYesNo == "Yes") || ($sFaYesNo == 1))
			{
				$sFaYes = "Yes: <img src='images/radio_on.png' border=0>"; 
				$sFaNo  = "No: <img src='images/radio_off.png' border=0>";
				HtmlMakeInputField("FaYesNo", "hidden", "", "Yes");
			}
			else
			{
				$sFaYes = "Yes: <img src='images/radio_off.png' border=0>";
				$sFaNo  = "No: <img src='images/radio_on.png' border=0>"; 
				HtmlMakeInputField("FaYesNo", "hidden", "", "No");
			} 

			HtmlMakeLabel($sFaYes, "ohne_rahmen text_norm", "", 1);
			HtmlMakeLabel($sFaNo,  "ohne_rahmen text_norm", "", 1);
		}
		else
		{
			($sFaYesNo == 'Yes') || ($sFaYesNo == 1) ? $sFaChecked = " checked='checked' " : ""; 
			($sFaYesNo == 'No')  || ($sFaYesNo == 1) ? $sFaNoChecked  = " checked='checked' "	: "";
			HtmlMakeInputField("FaYesNo", "radio", "ohne_rahmen text_norm", "Yes", false, "", $sFaChecked, "", 1, "class='ohne_rahmen text_norm'");
			HtmlMakeInputField("FaYesNo", "radio", "ohne_rahmen text_norm", "No",  false, "", $sFaNoChecked,  "", 1, "class='ohne_rahmen text_norm'");
		}
		HtmlLeerTd(($nAnzTabs - 6), "ohne_rahmen");
		HtmlTrClose();

		HtmlTrOpen();
		$nTabIndex++;
		HtmlMakeLabel("Any other information:", "ohne_rahmen text_norm", "", 2);	// Any other information
		HtmlMakeInputField("ActInformation", "text", "width_95pr", $sActInformation, $sReadOnly, "", "", "", 6, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
		HtmlTrClose();

//	HtmlTrOpen();
//	$nTabIndex++;
//	HtmlMakeLabel("Special cargo:", "ohne_rahmen text_norm");						// Special Cargo
//	HtmlMakeInputField("Atd3", "text", "width_160px", $sAtd3, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
//
//	$nTabIndex++;
//	HtmlMakeLabel("Special comments:", "ohne_rahmen text_norm");					// Special Comments
//	HtmlMakeInputField("Atd4", "text", "width_160px", $sAtd4, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
//	HtmlTrClose();
//
//	HtmlTrOpen();
//	$nTabIndex++;
//	HtmlMakeLabel("Free additional 1:", "ohne_rahmen text_norm");					// Free additional 1
//	HtmlMakeInputField("Atd5", "text", "width_160px", $sAtd5, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
//
//	$nTabIndex++;
//	HtmlMakeLabel("Free additional 2:", "ohne_rahmen text_norm");					// Free additional 2
//	HtmlMakeInputField("Atd6", "text", "width_160px", $sAtd6, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
//	HtmlTrClose();
//
//	HtmlTrOpen();
//	$nTabIndex++;
//	HtmlMakeLabel("Free additional 3:", "ohne_rahmen text_norm");					// Free additional 3
//	HtmlMakeInputField("Atd7", "text", "width_160px", $sAtd7, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
//
//	$nTabIndex++;
//	HtmlMakeLabel("Free additional 4:", "ohne_rahmen text_norm");					// Free additional 4
//	HtmlMakeInputField("Atd8", "text", "width_160px", $sAtd8, $sReadOnly, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
//	HtmlTrClose();

		HtmlSubTableEnd();
	}


//---
//- Region
//---
	HtmlTrOpen();
	HtmlMakeLabel("Select PMSC:", "ohne_rahmen text_norm", "", 1, $bMandatory);	// Label Region

	if (($sMode == "save") && 										// Komme aus Save
		($sMsg != "") &&											// Fehler erkannt
		($aPostData['PmscId'] != ""))								// Pmsc gefuellt
	{
		$nRegionId   = SecureInput($aPostData['Region']);			// Region ID aus Postdata lesen
		$sRegionName = GetRegionById($nRegionId);					// Region Name ermitteln
	}

	if (($sReadOnly == false) && ($sMode != "edit"))
	{
		if ($nRegionId != 0)										// Wenn Region bereits erfasst, nur noch anzeigen
		{
			HtmlMakeInputField("RegionName", "text", "width_200px", $sRegionName, true, "text-align:right;", "", "", 2, "class='ohne_rahmen'");
			HtmlMakeInputField("Region", "hidden", "", $nRegionId);
		}
		else														// keine Region vorhanden, also auswaehlen
		{
			$nTabIndex++;
			SelectRegion($nMenuID, $aContractData[$nDefIdx]['RegionID'], $nTabIndex); // , $nVesselFlag);
		}
	}
	else															// Anzeigemodus
		HtmlMakeInputField("Region", "text", "width_200px", $aContractData[$nDefIdx]['RegionName'], true, "text-align:right;", "", "", 2, "class='ohne_rahmen'");

	HtmlLeerTd(($nAnzTabs - 3), "ohne_rahmen");
	HtmlTrClose();


//---
//- Region Data - PMSC Tabelle
//---
	echo "<script type='text/javascript'> var aUseContract = ". json_encode($aUseContract, JSON_THROW_ON_ERROR) ."; </script>";

	HtmlTrOpen();
	HtmlLeerTd(1, "ohne_rahmen");
	echo "<TD colspan=". ($nAnzTabs - 1) ." class='ohne_rahmen'>\n";
	echo "<TABLE id='PmscTable'>\n";								// PMSC Tabelle anlegen
	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("PMSC",										"ohne_rahmen text_bold contract_info_bg");	// Label Headline PMSC
	HtmlMakeLabel("Embarkation Point",							"ohne_rahmen text_bold contract_info_bg");	// Label Headline Boarding Point
	HtmlMakeLabel("Embarkation Date <br>(GMT dd.mm.YYYY)",		"ohne_rahmen text_bold contract_info_bg");	// Label Headline Boarding ETA
	HtmlMakeLabel("Embarkation Time <br>(GMT hh:mm)",	 		"ohne_rahmen text_bold contract_info_bg");	// Label Headline Boarding Time
	HtmlMakeLabel("Disembarkation Point",		 				"ohne_rahmen text_bold contract_info_bg");	// Label Headline DropOff Point
	HtmlMakeLabel("Disembarkation Date <br>(GMT dd.mm.YYYY)",	"ohne_rahmen text_bold contract_info_bg");	// Label Headline DropOff Eta
	HtmlMakeLabel("Disembarkation Time <br>(GMT hh:mm)",		"ohne_rahmen text_bold contract_info_bg");	// Label Headline DropOff Time
	HtmlMakeLabel("Use the<br>conditions of",					"ohne_rahmen text_bold contract_info_bg width_80px");	// Label Headline Use Condition
//	HtmlMakeLabel("Additionals",		 	"ohne_rahmen text_bold contract_info_bg");		// Label Additionals

	if (($sReadOnly == true) || ($sMode == "edit"))
	{
		HtmlMakeLabel("Total Time (h:m)",	"ohne_rahmen text_bold contract_info_bg");	// Label Headline Total Time
		//HtmlMakeLabel("Terms", 			"ohne_rahmen text_bold contract_info_bg");	// Label Additionals
	}

	HtmlTrClose();													// TR schliessen

	if (($sReadOnly == true) || ($sMode == "edit"))
	{
		if ((is_countable($aContractData) ? count($aContractData) : 0) > 0)
		{
			$aPmscPortData = GetPmscPortDataByContractId($aContractData[$nDefIdx]['ID']);
			//DebugArray($aPmscPortData, "aPmscPortData");

			foreach ($aPmscPortData AS $aPmscPortEntry)
			{
				if ($sMode != "edit")
					$nMyId = $aPmscPortEntry['DropOffPointID'];
				HtmlTrOpen();
				HtmlMakeInputField("PmscName[". $nMyId ."]", 		"text",   "contract_info_bg", $aPmscPortEntry['PmscName'], 		true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlMakeInputField("BoardingPoint[". $nMyId ."]",	"text",   "contract_info_bg", $aPmscPortEntry['BoardingPoint'], true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlMakeInputField("BoardingEta[". $nMyId ."]",		"text",   "contract_info_bg", $aPmscPortEntry['BoardingEta'],	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlMakeInputField("BoardingTime[". $nMyId ."]",	"text",   "contract_info_bg", $aPmscPortEntry['BoardingTime'],	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

				if (($sMode == "edit") &&							// Edit Mode
					($nCtrStatConcludeBySo == false))				// aber nur wenn noch nicht concluded
				{
					$bReadOnlyDropOff = false;						// Feld oeffnen
					$sAddClass = "";								// Hintergrundfarbe aendern
				}
				else
				{
					$bReadOnlyDropOff = true;						// Feld sperren
					$sAddClass = "contract_info_bg";				// Hintergrundfarbe aendern
				}				

				HtmlMakeInputField("DropOffPoint[". $nMyId ."]",	"text",   $sAddClass, $aPmscPortEntry['DropOffPoint'],	$bReadOnlyDropOff, "", "", "", 1, "class='ohne_rahmen ". $sAddClass ."'");
				HtmlMakeInputField("DropOffEta[". $nMyId ."]",		"text",   "contract_info_bg", $aPmscPortEntry['DropOffEta'],	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlMakeInputField("DropOffTime[". $nMyId ."]",		"text",   "contract_info_bg", $aPmscPortEntry['DropOffTime'],	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//				HtmlMakeInputField("UseCondition[". $nMyId ."]",	"text",   "contract_info_bg", $aContractData[$nDefIdx]['UseCondition'],	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

				if (($sMode == "edit") &&							// Edit Mode
					($nCtrStatConcludeBySo == false))				// aber nur wenn noch nicht concluded
				{
					SelectUseCondition($aUseContract, $aContractData[$nDefIdx]['UseCondition'], $nMyId, $aContractData[$nDefIdx]['CompanyID'], $aPmscPortEntry['fk_pmsc']);
				}
				else												// Nur anzeigen
				{
					HtmlMakeInputField("UseConditionText[". $nMyId ."]",	"text",   "contract_info_bg width_80px", $aUseContract[$aContractData[$nDefIdx]['UseCondition']],	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
					HtmlMakeInputField("UseCondition[". $nMyId ."]",		"hidden", "", $aContractData[$nDefIdx]['UseCondition'],	true);
				}
				//$sReadOnly == false ? $sGesperrt = "" : $sGesperrt = "class='background_inactive' readonly";
				//$sRemark = $aContractData[$nDefIdx]['Additionals'];
				//echo "<TD class='contract_info_bg' style='border:0px solid;'> 
				//<textarea class='contract_info_bg' name='PmscText[]' id='PmscText' ". $sGesperrt ." cols='30' rows='1' wrap='soft'>". $sRemark."</textarea></TD>\n";

				// $aGmtTimes = GetGmtTimeDiff($aPmscPortEntry['PmscPointsID'], $aPmscPortEntry['DropOffPointID']);
				//DebugArray($aGmtTimes, "aGmtTimes");
				// $aOnBoardTime = CalculateTimeDiff($aPmscPortEntry['BoardingEta'], $aPmscPortEntry['BoardingTime'], $aPmscPortEntry['DropOffEta'], $aPmscPortEntry['DropOffTime'], $aGmtTimes);
				$aOnBoardTime = CalculateTimeDiff($aPmscPortEntry['BoardingEta'], $aPmscPortEntry['BoardingTime'], $aPmscPortEntry['DropOffEta'], $aPmscPortEntry['DropOffTime']);

				HtmlMakeInputField("TotalTime[". $nMyId ."]",		"text",   "contract_info_bg", $aOnBoardTime['Std'].":".$aOnBoardTime['Min'],	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlMakeInputField("PmscId[". $nMyId ."]", 			"hidden", "contract_info_bg", $aPmscPortEntry['fk_pmsc'], 						true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlMakeInputField("PmscDbId[". $nMyId ."]", 		"hidden", "contract_info_bg", $aPmscPortEntry['PmscPointsID'], 					true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				//$aTerms = GetTermsById($aContractData[$nDefIdx]['PmscTermsID']);	// PMSC Terms ermitteln
				//DebugArray($aTerms, "aTerms");
				//HtmlMakeInputField("PmscTerms", 	"button", "button_border", "View terms", true, "", "", "onclick=\"javascript:ViewTerms('". $aTerms[$nDefIdx]['path'] ."', '". $aTerms[$nDefIdx]['filename'] ."');\"", 1, "class='ohne_rahmen contract_info_bg'");
				//HtmlMakeInputField("PmscTermsId", "hidden", "", $aTerms[$nDefIdx]['ID'], $sReadOnly, "", "", "", 1);
				HtmlTrClose();
			} // foreach
		}
	}
	elseif (($sMode == "save") && ($sMsg != ""))
	{
		if ($aPostData['PmscId'] != "")
		{
			foreach ($aPostData['PmscId'] AS $nPdKey => $aPmscEntry)
			{
				$sPmscName		= SecureInput($aPostData['PmscName'][$nPdKey]);
				$sBoardingPoint	= SecureInput($aPostData['BoardingPoint'][$nPdKey]);
				$sBoardingEta	= SecureInput($aPostData['BoardingEta'][$nPdKey]);
				$sBoardingTime	= SecureInput($aPostData['BoardingTime'][$nPdKey]);
				$sDropOffPoint	= SecureInput($aPostData['DropOffPoint'][$nPdKey]);
				$sDropOffEta	= SecureInput($aPostData['DropOffEta'][$nPdKey]);
				$sDropOffTime	= SecureInput($aPostData['DropOffTime'][$nPdKey]);
				$sUseCondition	= SecureInput($aPostData['UseCondition'][$nPdKey]);
				$sUseCondition == "" ? $sUseCondition = 3 : "";
				$sPmscId		= SecureInput($aPostData['PmscId'][$nPdKey]);
				$sPmscDbId		= SecureInput($aPostData['PmscDbId'][$nPdKey]);

				HtmlTrOpen();
				HtmlMakeInputField("PmscName[". $nPdKey ."]", 		"text",   "contract_info_bg", $sPmscName, 		true,  "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlMakeInputField("BoardingPoint[". $nPdKey ."]",	"text",   "contract_info_bg", $sBoardingPoint,	true,  "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlMakeInputField("BoardingEta[". $nPdKey ."]",	"text",   "", 				  $sBoardingEta,	false, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlMakeInputField("BoardingTime[". $nPdKey ."]",	"text",   "", 				  $sBoardingTime,	false, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlMakeInputField("DropOffPoint[". $nPdKey ."]",	"text",   "", 				  $sDropOffPoint,	false, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlMakeInputField("DropOffEta[". $nPdKey ."]",		"text",   "",				  $sDropOffEta,		false, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlMakeInputField("DropOffTime[". $nPdKey ."]",	"text",   "", 				  $sDropOffTime,	false, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
	//			HtmlMakeInputField("UseCondition[". $nPdKey ."]",	"text",   "", 				  $sUseCondition,	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				SelectUseCondition($aUseContract, $sUseCondition, $nPdKey, $nReederID, $sPmscId);
				HtmlMakeInputField("PmscId[". $nPdKey ."]", 		"hidden", "contract_info_bg", $sPmscId, 		true,  "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlMakeInputField("PmscDbId[". $nPdKey ."]", 		"hidden", "contract_info_bg", $sPmscDbId, 		true,  "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				HtmlTrClose();
			} // foreach
		}
	}

	echo "</TABLE>\n";												// PMSC Tabelle Ende
	echo "</TD>\n";
	HtmlTrClose();

//	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 1);					// Leerzeile



	if ($bCancelContract == false)									// Anzeigen, wenn nicht im Modus Cancel
	{


//---
//- Embarkation Time Update
//---
		if ($nList == CONCLUDED_CONTRACTS)							// Nur anzeigen, wenn concluded
		{
			if (($nList == CONCLUDED_CONTRACTS) &&					// Nur bei Concluded Contracts
				($sMode == "edit_concluded") &&						// und Edit Conclude
				(($sRoleID == CLIENT_BROKER) ||						// und Broker
				 ($sRoleID == CLIENT_REEDER))) 						// oder Reeder
			{
				$bAprxUpdateReadonly120 = (($sDate96 != "") && ($sTime96 != "")) ? true : false;
				$bAprxUpdateReadonly96  = (($sDate72 != "") && ($sTime72 != "")) ? true : false;
				$bAprxUpdateReadonly72  = (($sDate48 != "") && ($sTime48 != "")) ? true : false;
				$bAprxUpdateReadonly48  = (($sDate24 != "") && ($sTime24 != "")) ? true : false;
				$bAprxUpdateReadonly24  = $aContractData[$nDefIdx]['DateTime24Close'] == 1 ? true : false;
			}
			else
			{
				$bAprxUpdateReadonly120 = $bAprxUpdateReadonly96 = $bAprxUpdateReadonly72 = $bAprxUpdateReadonly48 = $bAprxUpdateReadonly24 = true;
			}

			HtmlTrOpen();
			HtmlMakeLabel("Embarkation ETA Update:", "ohne_rahmen text_norm");
			echo "<TD colspan='". ($nAnzTabs - 1) ."' class='ohne_rahmen'>\n";
			echo "<TABLE id='TimeUpdateTable' style='border:1px dotted Gray;'>\n";

			HtmlTrOpen();
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Approx. 120 hour notice</TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Approx. 96 hour notice</TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Approx. 72 hour notice</TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Approx. 48 hour notice</TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Approx. 24 hour notice</TH>\n";
			HtmlTrClose();

			HtmlTrOpen();
			HtmlMakeLabel("ETA Date", "ohne_rahmen text_bold contract_info_bg width_70px");	// Label 120 Std Date
			HtmlMakeLabel("ETA Time", "ohne_rahmen text_bold contract_info_bg width_70px");	// Label 120 Std Time 
			HtmlMakeLabel("ETA Date", "ohne_rahmen text_bold contract_info_bg width_70px");	// Label 96 Std Date
			HtmlMakeLabel("ETA Time", "ohne_rahmen text_bold contract_info_bg width_70px");	// Label 96 Std Time 
			HtmlMakeLabel("ETA Date", "ohne_rahmen text_bold contract_info_bg width_70px");	// Label 72 Std Date
			HtmlMakeLabel("ETA Time", "ohne_rahmen text_bold contract_info_bg width_70px");	// Label 72 Std Time 
			HtmlMakeLabel("ETA Date", "ohne_rahmen text_bold contract_info_bg width_70px");	// Label 48 Std Date
			HtmlMakeLabel("ETA Time", "ohne_rahmen text_bold contract_info_bg width_70px");	// Label 48 Std Time
			HtmlMakeLabel("ETA Date", "ohne_rahmen text_bold contract_info_bg width_70px");	// Label 24 Std Date
			HtmlMakeLabel("ETA Time", "ohne_rahmen text_bold contract_info_bg width_70px");	// Label 24 Std Time
			HtmlTrClose();

			HtmlTrOpen();
			HtmlMakeInputField("Date120", "text", "width_70px", $sDate120, $bAprxUpdateReadonly120, "", "", "onchange=\"javascript:CheckDatum(this.value, this, 0);\"",	1, "class='ohne_rahmen'");
			HtmlMakeInputField("Time120", "text", "width_40px", $sTime120, $bAprxUpdateReadonly120, "", "", "onchange=\"javascript:CheckZeit(this.value, this);\"",		1, "class='ohne_rahmen'");
			HtmlMakeInputField("Date96", "text", "width_70px", $sDate96, $bAprxUpdateReadonly96, "", "", "onchange=\"javascript:CheckDatum(this.value, this, 0);\"",	1, "class='ohne_rahmen'");
			HtmlMakeInputField("Time96", "text", "width_40px", $sTime96, $bAprxUpdateReadonly96, "", "", "onchange=\"javascript:CheckZeit(this.value, this);\"",		1, "class='ohne_rahmen'");
			HtmlMakeInputField("Date72", "text", "width_70px", $sDate72, $bAprxUpdateReadonly72, "", "", "onchange=\"javascript:CheckDatum(this.value, this, 0);\"",	1, "class='ohne_rahmen'");
			HtmlMakeInputField("Time72", "text", "width_40px", $sTime72, $bAprxUpdateReadonly72, "", "", "onchange=\"javascript:CheckZeit(this.value, this);\"",		1, "class='ohne_rahmen'");
			HtmlMakeInputField("Date48", "text", "width_70px", $sDate48, $bAprxUpdateReadonly48, "", "", "onchange=\"javascript:CheckDatum(this.value, this, 0);\"",	1, "class='ohne_rahmen'");
			HtmlMakeInputField("Time48", "text", "width_40px", $sTime48, $bAprxUpdateReadonly48, "", "", "onchange=\"javascript:CheckZeit(this.value, this);\"",		1, "class='ohne_rahmen'");
			HtmlMakeInputField("Date24", "text", "width_70px", $sDate24, $bAprxUpdateReadonly24, "", "", "onchange=\"javascript:CheckDatum(this.value, this, 0);\"",	1, "class='ohne_rahmen'");
			HtmlMakeInputField("Time24", "text", "width_40px", $sTime24, $bAprxUpdateReadonly24, "", "", "onchange=\"javascript:CheckZeit(this.value, this);\"", 		1, "class='ohne_rahmen'");
			HtmlTrClose();

			echo "</TABLE>\n";
			echo "</TD>\n";
			HtmlTrClose();
		}


//---
//- Transit via Ports
//---
		HtmlTrOpen();
		HtmlMakeInputField("ViaPortApxChange", "hidden", "", "0");		// Status Merker
		HtmlMakeLabel("Transit via ports:", "ohne_rahmen text_norm");	// Label Via Ports
		echo "<TD colspan='". ($nAnzTabs - 1) ."' class='ohne_rahmen'>\n";
		echo "<TABLE id='ViaPortTable' style='border:1px dotted Gray;'>\n";

		HtmlTrOpen();
		HtmlMakeLabel("Port", "ohne_rahmen text_bold contract_info_bg"); // Label Port
		HtmlMakeLabel("ETA", "ohne_rahmen text_bold contract_info_bg");	 // Label ETA
		HtmlMakeLabel("ETD", "ohne_rahmen text_bold contract_info_bg");	 // Label ETD
		HtmlTrClose();

		if (($sReadOnly == false) && ($sMode != "edit"))			// Via Ports erfassen
		{
			if (($sMode == "save") && ($sMsg != ""))
			{
				foreach ($aPostData['ViaPort'] AS $nViaKey => $aViaEntry)
				{
					HtmlTrOpen();
					//printf("nViaKey=(%s), aViaEntry=(%s), ViaPort=(%s)<br>\n", $nViaKey, print_r($aViaEntry, true), $aPostData['ViaPort'][$nViaKey]);
					//printf("nViaKey=(%s), ViaPort=(%s), ViaEta=(%s), ViaEtd=(%s)<br>\n", $nViaKey, $aPostData['ViaPort'][$nViaKey], $aPostData['ViaPortEta'][$nViaKey], $aPostData['ViaPortEtd'][$nViaKey]);
					HtmlMakeInputField("ViaPort[". $nViaKey ."]",	 	"text", "", $aPostData['ViaPort'][$nViaKey], 		false, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
					HtmlMakeInputField("ViaPortEta[". $nViaKey ."]", 	"text", "", $aPostData['ViaPortEta'][$nViaKey],		false, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
					HtmlMakeInputField("ViaPortEtd[". $nViaKey ."]", 	"text", "", $aPostData['ViaPortEtd'][$nViaKey], 	false, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
					HtmlTrClose();
				} // foreach
			}
			else
			{
				HtmlTrOpen();
				$nTabIndex++;
				HtmlMakeInputField("ViaPort[]",			"text", "", "none",	false, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, ($nTabIndex++));
				HtmlMakeInputField("ViaPortEta[]",		"text", "", "",		false, "", "", "onchange=\"javascript:CheckContractDate(this.value, this);\"", 1, "class='ohne_rahmen'", "", $bExport, ($nTabIndex++));
				HtmlMakeInputField("ViaPortEtd[]",		"text", "", "",		false, "", "", "onchange=\"javascript:ContractDateOk(this);\"", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
				HtmlMakeInputField("ViaPortButton", "button", "button_border", "add", true, "", "", "onclick=\"javascript:AddViaPortField();\"", 1, "class='ohne_rahmen'");
				HtmlTrClose();
			}
		}
		else														// Via Port auflisten
		{
			$aViaPorts = GetViaPorts($nCDBID);						// Via Pors aus DB holen
			//DebugArray($aViaPorts, "aViaPorts");

			foreach ($aViaPorts AS $aViaPortEntry)					// Alle Via Ports durchlaufen
			{
				HtmlTrOpen();
				if ($sReadOnly == false)							// Edit
				{
					$nTabIndex++;
					HtmlMakeInputField("ViaPort[". $aViaPortEntry['ViaLfdNr'] ."]",			"text", "", $aViaPortEntry['Port'],		false, "", "", "", 1, "class='ohne_rahmen'", "", $bExport, ($nTabIndex++));
					HtmlMakeInputField("ViaPortEta[". $aViaPortEntry['ViaLfdNr'] ."]",		"text", "", $aViaPortEntry['Eta'], 		false, "", "", "onchange=\"javascript:CheckContractDate(this.value, this);\"", 1, "class='ohne_rahmen'", "", $bExport, ($nTabIndex++));
					HtmlMakeInputField("ViaPortEtd[". $aViaPortEntry['ViaLfdNr'] ."]",		"text", "", $aViaPortEntry['Etd'], 		false, "", "", "onchange=\"javascript:ContractDateOk(this);\"", 1, "class='ohne_rahmen'", "", $bExport, $nTabIndex);
				}
				else
				{ 
					HtmlMakeInputField("ViaPort[". $aViaPortEntry['ViaLfdNr'] ."]",			"text", "contract_info_bg", $aViaPortEntry['Port'], 	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
					HtmlMakeInputField("ViaPortEta[". $aViaPortEntry['ViaLfdNr'] ."]",		"text", "contract_info_bg", $aViaPortEntry['Eta'], 		true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
					HtmlMakeInputField("ViaPortEtd[". $aViaPortEntry['ViaLfdNr'] ."]",		"text", "contract_info_bg", $aViaPortEntry['Etd'], 		true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
				}
				HtmlTrClose();
			} // foreach
		}

		echo "</TABLE>\n";
		echo "</TD>\n";
		HtmlTrClose();
	}

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 1);					// Leerzeile
	HtmlSubTableEnd();


	if ($bCancelContract == false)									// Anzeigen, wenn nicht im Modus Cancel
	{


//---
//- Buttonblock
//---
		HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "Buttonblock");
		HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");


//---
//- Pricing
//---
		//printf("sRoleID=(%s), bPricing=(%d), nList=(%s)<br>\n", $sRoleID, $bPricing, $nList);

		if ((($sRoleID != "") || 
			($bPricing == true)) &&
			($nList != NEW_VOYAGE))
		{
			$aPricings = GetAnzPricingDetails($nCDBID);
			//DebugArray($aPricings, "aPricings");

			$nAnzPricingDetails = is_countable($aPricings) ? count($aPricings) : 0;
			HtmlTrOpen();
			HtmlMakeLabel("Pricing Details", "ohne_rahmen text_bold", "text-align:left;", 3);	// Label Pricing Details

			if (($sRoleID == CLIENT_PMSC) &&						// Nur PMSC
				(($nList == CONTRACTED_VOYAGES) ||					// Nur bei Proposed
				 ($nList == PROPOSED_CONTRACTS)) &&
				(($aContractData[$nDefIdx]['ConcludedByPmsc'] == "") &&
				 ($aContractData[$nDefIdx]['ConcludedBySo'] == "")))						// -"-
				HtmlMakeInputField("AddPricingDetails", "button", "button_border", "Add Proposal", true, "", "", "onclick=\"javascript:ContractPricingDetails('". $nMenuID ."', '". $sRoleID ."', '0:0');\"", 1, "class='ohne_rahmen'");
			else
				HtmlLeerTd(1, "ohne_rahmen");

			foreach ($aPricings AS $nKey => $aPricingEntry)
			{
				//if (($aContractData[$nDefIdx]['ConcludedByPmsc'] != "") && ($aContractData[$nDefIdx]['ConcludedBySo'] != ""))
				if ($aContractData[$nDefIdx]['ConcludedBySo'] != "")
				{
					if ($aPricingEntry['ID'] == $aContractData[$nDefIdx]['ConcludeWithPricingID'])
						$sPricingButtonColor = "background-color:#00FF00;";
					else
						$sPricingButtonColor = "background-color:#FF0000;";
				}
				else
				{
					if (($aContractData[$nDefIdx]['DeclinedByPmsc'] == "") &&
				 		($aContractData[$nDefIdx]['DeclinedBySo'] == "") &&
				 		($aContractData[$nDefIdx]['Withdrawn'] == ""))
						$sPricingButtonColor = "background-color:#FFFF00;";
					else
						$sPricingButtonColor = "";
				}

				HtmlMakeInputField("PricingDetails", "button", "button_border", "Proposal ".$nKey, true, $sPricingButtonColor, "", "onclick=\"javascript:ContractPricingDetails('". $nMenuID ."', '". $sRoleID ."', '". $aPricingEntry['ID'].":".$nKey ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");
			} // foreach

//		for ($i = 1; $i <= $nAnzPricingDetails; $i++)
//		{
//			HtmlMakeInputField("PricingDetails", "button", "button_border", "Proposal ".$i, true, "", "", "onclick=\"javascript:ContractPricingDetails('". $nMenuID ."', '". $sRoleID ."', '". $aPricings[$i]['ID'].":".$i ."', '". $nList ."');\"", 1, "class='ohne_rahmen'");
//		} // for

			HtmlLeerTd((($nAnzTabs - $i) - 1), "ohne_rahmen");
			HtmlTrClose();
		}


//---
//- MRQ Terms
//---
		HtmlTrOpen();												// TR Oeffnen
		$sMrqTermText = "This contract is subject to following Terms.";
		HtmlMakeLabel($sMrqTermText, "ohne_rahmen text_bold", "text-align:left;", 3);	// Label Button ShipOwner/Broker Terms

		for ($nTermNr = 1; $nTermNr <= 3; $nTermNr++)
		{
//			if ($nList == NEW_VOYAGE)								// Neuer Contract
//				$aTerms = GetTermsByCompanyId(0, $nTermNr);			// Terms ermitteln
//			else													// Bestehender Contract
//			{
				$sTermFeldName = "MrqTermsID".$nTermNr;							// Feldnamen erzeugen
				$nTermId = $aContractData[$nDefIdx][$sTermFeldName];			// TermID ermitteln
				$aTerms = $nTermId != "" ? GetTermsById($nTermId) : [];	// Meine Terms aus DB lesen
//			}

			if ((is_countable($aTerms) ? count($aTerms) : 0) > 0)									// Button anzeigen, wenn Term vorhanden 
			{
				$sTermText = $aTerms[$nDefIdx]['ButtonText'];
				HtmlMakeInputField("MRQTerms".$nTermNr, "button", "button_border", $aTerms[$nDefIdx]['ButtonText'], true, "", "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sTermText)) ."');\" onmouseout='UnTip();' onclick=\"javascript:ViewTerms('". $aTerms[$nDefIdx]['path'] ."', '". $aTerms[$nDefIdx]['filename'] ."');\"", 2, "class='ohne_rahmen'");
				HtmlMakeInputField("MrqTermsId".$nTermNr, "hidden", "", $aTerms[$nDefIdx]['ID'], $sReadOnly, "", "", "", 1);
			}
			else
				HtmlLeerTd(2, "ohne_rahmen");						// Leeres Tab
		} // for

		HtmlLeerTd(1, "ohne_rahmen");								// Leeres Tab
		HtmlTrClose();												// TR Schliessen


//---
//- My Terms
//---
		if (($nList != NEW_VOYAGE) && 
			($sMode != "edit") &&
			($aContractData[$nDefIdx]['Withdrawn'] == ""))
		{
			$sButtonText = "Specific contract modifications";
			HtmlTrOpen();
			HtmlMakeLabel("Following Specific Modifications to the Standard terms apply:", "ohne_rahmen text_bold", "", 3);	
			$aContractTerms = GetContractTerms($nCDBID);				// Contract Terms aus DB lesen
			//DebugArray($aContractTerms, "ContractTerms - ContractTermsOut: aContractTerms");

			$nAnzOpenTerms = GetContractSpecTermsOpenStatus($sRoleID, $aContractData[$nDefIdx]['ContractRefID']); // Anz nicht concluded Term ermitteln
			//protoc("nAnzOpenTerms", $nAnzOpenTerms);
			HtmlMakeInputField("AnzOpenTerms", "hidden", "", $nAnzOpenTerms, true);		// Sperren wenn nicht alle Terms concluded

			if ((is_countable($aContractTerms) ? count($aContractTerms) : 0) > 0)
			{
				$sRemarkText = "There are Specific Modifications";
				$sRemarkStyle = "background-color:#00FF00";
			}
			else
			{
				$sRemarkText = "There are no Specific Modifications";
				$sRemarkStyle = "";
			}

			HtmlMakeInputField("Terms", "button", "button_border", $sButtonText, true, $sRemarkStyle, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sRemarkText)) ."');\" onmouseout='UnTip();' onclick=\"javascript:OpenTerms('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', '". $_GET['p'] ."', '". $sCoId ."', '". $aTmpArg['Back2Report'] ."');\"", 2, "class='ohne_rahmen'");
			HtmlLeerTd(($nAnzTabs - 5), "ohne_rahmen");
			HtmlTrClose();
		}


//---
//- Vertragsbuttons
//---
		$nColAnz 		= 0;
		$bConcludeSO	= false;
		$bDeclineSO		= false;
		$bConcludePmsc	= false;
		$bDeclinePmsc	= false;
		$bWithdrawn		= false;
		$sHinweisSo		= "";
		$sHinweisPmsc	= "";

		HtmlTrOpen();

		if ((($nList != NEW_VOYAGE) &&								// bestehender Contract
			($sMode != "edit")) &&									// Anzeigemodus (nicht edit)
			(($sRoleID == CLIENT_PMSC) ||							// Pmsc
			 ($sRoleID == CLIENT_BROKER) ||							// oder Broker
			 ($sRoleID == CLIENT_REEDER)))							// oder Reeder
		{
			if (($nList == CONCLUDED_CONTRACTS) ||
				($aContractData[$nDefIdx]['ConcludedBySo'] != ""))
			{
				foreach ($aPricings AS $nKey => $aPricingEntry)
				{
					if ($aPricingEntry['ID'] == $aContractData[$nDefIdx]['ConcludeWithPricingID'])
					{
						$nProposalNr = $nKey;
						HtmlMakeInputField("ConcludeWithPricingId", "hidden", "", $aPricingEntry['ID']);	// Pricing ID Merker
					}
				} // foreach

//			HtmlMakeInputField("ConcludeWithProposal", "text", "", "Conclude with Proposal", true, "", "", "", 3, "class='ohne_rahmen'");

				if (($nCtrStatWithdrawn == false) &&
					($nCtrStatDeclineBySo == false) &&
					($nCtrStatDeclideByPmsc == false))
					echo "<TD colspan='3' class='ohne_rahmen text_bold'>Contract:&nbsp; Concluded with Proposal ". $nProposalNr ." </TD>\n";
				else
					echo "<TD colspan='3' class='ohne_rahmen text_bold'>Contract:&nbsp;</TD>\n";
			}
			else
			{
				if (($sRoleID == CLIENT_BROKER) ||					// Nur Broker
				 	($sRoleID == CLIENT_REEDER))					// oder Reeder
				{
					echo "<TD colspan='3' class='ohne_rahmen text_bold'>Contract:&nbsp;\n";
					$aSelProposal = [];

					for ($i = 1; $i <= $nAnzPricingDetails; $i++)
					{
						$sTmpText = "Conclude with Proposal ".$i;
						$aSelProposal[] = $sTmpText;
						//	HtmlMakeInputField("PricingDetails", "button", "button_border", "Proposal ".$i, true, "", "", "onclick=\"javascript:ContractPricingDetails('". $nMenuID ."', '". $sRoleID ."', '". $aPricings[$i]['ID'].":".$i ."');\"", 1, "class='ohne_rahmen'");
					} // for

					if (!isset($_SESSION['TmpShow']))
					{
						echo "<SELECT name='ConcludeWithProposal' id='ConcludeWithProposal' onChange=\"javascript:CheckConcludeWithProposal(this.options[this.selectedIndex].value); return true;\">\n";
						echo "<OPTION value=0></OPTION>\n";

						foreach ($aSelProposal AS $nKey => $sSelProposal)
						{
							echo "<OPTION value='". $aPricings[($nKey + 1)]['ID'] ."'> ". $sSelProposal ." </OPTION>\n";
						} // foreach

						echo "</SELECT>";
					}
					echo "</TD>\n";
				}
				else
					HtmlMakeLabel("Contract:", "ohne_rahmen text_bold", "", 3);	
			}

		//printf("SO - Declined=(%s), Withdrawn=(%s)<br>\n", $aContractData[$nDefIdx]['DeclinedBySo'], $aContractData[$nDefIdx]['Withdrawn']);

			if ($aContractData[$nDefIdx]['Withdrawn'] != "")		// SO hat withdrawn
			{
				$bWithdrawn  = false;								// Withdrawn button nein
				$bConcludeSO = false;								// Conclude SO Button nein
				$bDeclineSO	 = false;								// Decline SO Button nein
				$sHinweisSo = "Withdrawn by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['Withdrawn']." / ".$aContractData[$nDefIdx]['WithdrawnTime'];
			}
			elseif (($sRoleID == CLIENT_BROKER) ||					// Ship Owner
				 	($sRoleID == CLIENT_REEDER))
			{
				if ($aContractData[$nDefIdx]['ConcludedBySo'] == "") // SO hat nicht concluded
				{
				 	$bConcludeSO = true;							// Conclude SO Button ja
					$bWithdrawn  = true;							// Withdrawn button ja
					$bDeclineSO  = true;							// Decline SO button ja
				}
				else
					$sHinweisSo = "Concluded by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['ConcludedBySo']." / ".$aContractData[$nDefIdx]['ConcludedBySoTime'];

				if ($aContractData[$nDefIdx]['DeclinedBySo'] != "")	// SO hat declined
				{
					$bWithdrawn  = false;							// Withdrawn button nein
					$bConcludeSO = false;							// Conclude SO Button nein
					$bDeclineSO	 = false;							// Decline SO Button nein
					$sHinweisSo = "Declined by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['DeclinedBySo']." / ".$aContractData[$nDefIdx]['DeclinedBySoTime'];
				}			

				if ($aContractData[$nDefIdx]['ConcludedByPmsc'] != "")		// PMSC hat concluded
					$sHinweisPmsc = "Concluded by ". $aContractData[$nDefIdx]['ByPmsc'] .": ".$aContractData[$nDefIdx]['ConcludedByPmsc']." / ".$aContractData[$nDefIdx]['ConcludedByPmscTime'];

				if ($aContractData[$nDefIdx]['DeclinedByPmsc'] != "")	// PMSC hat declined
				{
					$bWithdrawn  = false;								// Withdrawn button nein
					$bConcludeSO = false;								// Conclude SO Button nein
					$bDeclineSO	 = false;								// Decline SO Button nein
					$sHinweisSo = "Declined by ". $aContractData[$nDefIdx]['ByPmsc'] .": ".$aContractData[$nDefIdx]['DeclinedByPmsc']." / ".$aContractData[$nDefIdx]['DeclinedByPmscTime'];
				}
			}
			elseif ($sRoleID == CLIENT_PMSC)							// PMSC
			{
				if ($aContractData[$nDefIdx]['ConcludedBySo'] != "")	// SO hat concluded
				{
				 	$bConcludePmsc	= true;								// Conclude PMSC Button ja
					$bWithdrawn		= false;							// Withdrawn button ja
					$bDeclinePmsc	= true;								// Decline PMSC button ja
					$sHinweisSo = "Concluded by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['ConcludedBySo']." / ".$aContractData[$nDefIdx]['ConcludedBySoTime'];
				}
				else
				{
					$bConcludePmsc	= true;								// Conclude PMSC Button ja
					$bWithdrawn		= false;							// Withdrawn button ja
					$bDeclinePmsc	= true;								// Decline PMSC button ja

					if ($aContractData[$nDefIdx]['DeclinedBySo'] != "")	// SO hat Declined
					{
					 	$bConcludePmsc	= false;						// Conclude PMSC Button nein
						$bWithdrawn		= false;						// Withdrawn button ja
						$bDeclinePmsc	= false;						// Decline PMSC button nein
						$sHinweisSo = "Declined by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['DeclinedBySo']." / ".$aContractData[$nDefIdx]['DeclinedBySoTime'];
					}
				}

				if ($aContractData[$nDefIdx]['ConcludedByPmsc'] != "")	// PMSC hat concluded
				{
					$bConcludePmsc	= false;							// Conclude PMSC Button ja
					$bWithdrawn		= false;							// Withdrawn button ja
					$bDeclinePmsc	= false;							// Decline PMSC button ja
					$sHinweisPmsc = "Concluded by ". $aContractData[$nDefIdx]['ByPmsc'] .": ".$aContractData[$nDefIdx]['ConcludedByPmsc']." / ".$aContractData[$nDefIdx]['ConcludedByPmscTime'];
				}
				elseif ($aContractData[$nDefIdx]['DeclinedByPmsc'] != "")	// PMSC hat declined
				{
					$bConcludePmsc	= false;							// Conclude PMSC Button ja
					$bWithdrawn		= false;							// Withdrawn button ja
					$bDeclinePmsc	= false;							// Decline PMSC button ja
					$sHinweisSo = "Declined by ". $aContractData[$nDefIdx]['ByPmsc'] .": ".$aContractData[$nDefIdx]['DeclinedByPmsc']." / ".$aContractData[$nDefIdx]['DeclinedByPmscTime'];
				} 
			}

			if ($sHinweisSo != "")
				HtmlMakeLabel($sHinweisSo, "ohne_rahmen text_bold", "", 3);		// Label Hinweis So

			if ($sHinweisPmsc != "")
			{
				if ($sHinweisSo == "")
					HtmlLeerTd(3, "ohne_rahmen");								// Leeres Feld anzeigen
				HtmlMakeLabel($sHinweisPmsc, "ohne_rahmen text_bold", "", 3);	// Label Hinweis Pmsc
			}

//		if (($sHinweisSo == "") && ($sHinweisPmsc == ""))			// Keine Hinweise vorhanden
//			HtmlLeerTd(3, "ohne_rahmen");							// Leeres Feld anzeigen

			if ($aBerechtigung[$nBerID]['RW'] == 1)
			{
				if ($nList != CONCLUDED_CONTRACTS)
				{
					if ($bConcludeSO == true)
					{
						HtmlMakeInputField("ConcludeSoChange", "hidden", "", "0");	// Status Merker
						HtmlMakeInputField("Concluded",  "button", "button_border width_80px", "Conclude",  true, "", "", "onclick=\"javascript:ChkLastAction('ConcludeSoChange');ContractConcluded('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', 'SO');\"",		1, "class='ohne_rahmen width_100px'");
						echo "<script type='text/javascript'> ActivateConcludeButton(true); </script>";
					}

					if ($bDeclineSO == true)
					{
						HtmlMakeInputField("DeclinedSoChange", "hidden", "", "0");	// Status Merker
						HtmlMakeInputField("Declined",   "button", "button_border width_80px", "Decline",   true, "", "", "onclick=\"javascript:ChkLastAction('DeclinedSoChange');ContractDeclined('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', 'SO');\"",  	1, "class='ohne_rahmen width_100px'");
					}

					if ($bWithdrawn == true)
					{
						HtmlMakeInputField("WithdrawnChange", "hidden", "", "0");	// Status Merker
						HtmlMakeInputField("Withdrawn",  "button", "button_border width_80px", "Withdraw", true, "", "", "onclick=\"javascript:ChkLastAction('WithdrawnChange');ContractWithdrawn('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', 'SO');\"", 	1, "class='ohne_rahmen width_100px'");
					}

					if ($bConcludePmsc == true)
					{
						HtmlMakeInputField("ConcludePmscChange", "hidden", "", "0");	// Status Merker
						HtmlMakeInputField("Concluded",  "button", "button_border width_80px", "Conclude",  true, "", "", "onclick=\"javascript:ChkLastAction('ConcludePmscChange');ContractConcluded('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', 'PMSC');\"",	1, "class='ohne_rahmen width_100px'");
						if (($nAnzOpenTerms > 0) || ($nCtrStatConcludeBySo == false))
							echo "<script type='text/javascript'> ActivateConcludeButton(true); </script>";
					}

					if ($bDeclinePmsc == true)
					{
						HtmlMakeInputField("DeclinedPmscChange", "hidden", "", "0");	// Status Merker
						HtmlMakeInputField("Declined", 	 "button", "button_border width_80px", "Decline",   true, "", "", "onclick=\"javascript:ChkLastAction('DeclinedPmscChange');ContractDeclined('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', 'PMSC');\"",	1, "class='ohne_rahmen width_100px'");
					}
				}
			}
		}


//---
//- Entsperr Button fuer MRQ
//---
		if ($sRoleID == "")											// MRQ
		{
			if (($nList == CONCLUDED_CONTRACTS) ||
				($aContractData[$nDefIdx]['ConcludedBySo'] != ""))
			{
				foreach ($aPricings AS $nKey => $aPricingEntry)
				{
					if ($aPricingEntry['ID'] == $aContractData[$nDefIdx]['ConcludeWithPricingID'])
					{
						$nProposalNr = $nKey;
						HtmlMakeInputField("ConcludeWithPricingId", "hidden", "", $aPricingEntry['ID']);	// Pricing ID Merker
					}
				} // foreach
//			HtmlMakeInputField("ConcludeWithProposal", "text", "", "Conclude with Proposal", true, "", "", "", 3, "class='ohne_rahmen'");

				if (($nCtrStatWithdrawn == false) &&
					($nCtrStatDeclineBySo == false) &&
					($nCtrStatDeclideByPmsc == false))
					echo "<TD colspan='3' class='ohne_rahmen text_bold'>Contract:&nbsp; Concluded with Proposal ". $nProposalNr ." </TD>\n";
				else
					echo "<TD colspan='3' class='ohne_rahmen text_bold'>Contract:&nbsp; </TD>\n";
			}
			else
				HtmlMakeLabel("Contract:", "ohne_rahmen text_bold", "", 3);

			if ($aContractData[$nDefIdx]['Withdrawn'] != "")
			{
				$sHinweisSo = "Withdrawn by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['Withdrawn']." / ".$aContractData[$nDefIdx]['WithdrawnTime'];
				$sReButton	= "rewdr";
			}
			else
			{
				if ($aContractData[$nDefIdx]['DeclinedBySo'] != "")
				{
					$sHinweisSo = "Declined by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['DeclinedBySo']." / ".$aContractData[$nDefIdx]['DeclinedBySoTime'];
					$sReButton	= "redec";
				}

				if ($aContractData[$nDefIdx]['DeclinedByPmsc'] != "")
				{
					$sHinweisPmsc = "Declined by ". $aContractData[$nDefIdx]['ByPmsc'] .": ".$aContractData[$nDefIdx]['DeclinedByPmsc']." / ".$aContractData[$nDefIdx]['DeclinedByPmscTime'];
					$sReButton	= "redec";
				}

				if ($aContractData[$nDefIdx]['ConcludedBySo'] != "")
				{
					$sHinweisSo = "Concluded by ". $aContractData[$nDefIdx]['BySo'] .": ".$aContractData[$nDefIdx]['ConcludedBySo']." / ".$aContractData[$nDefIdx]['ConcludedBySoTime'];
					$sReButton	= "recon";
				}

				if ($aContractData[$nDefIdx]['ConcludedByPmsc'] != "")
				{
					$sHinweisPmsc = "Concluded by ". $aContractData[$nDefIdx]['ByPmsc'] .": ".$aContractData[$nDefIdx]['ConcludedByPmsc']." / ".$aContractData[$nDefIdx]['ConcludedByPmscTime'];
					$sReButton	= "recon";
				}
			}

			if ($sHinweisSo != "")
				HtmlMakeLabel($sHinweisSo, "ohne_rahmen text_bold", "", 3);		// Label Hinweis So

			if ($sHinweisPmsc != "")
			{
				if ($sHinweisSo == "")
					HtmlLeerTd(3, "ohne_rahmen");								// Leeres Feld anzeigen
				HtmlMakeLabel($sHinweisPmsc, "ohne_rahmen text_bold", "", 3);	// Label Hinweis Pmsc
			}
// TODO - Reopen im Moment nicht moeglich, da Prov Invoice automatisch erstellt wird. Reopen muss Prov Invoice vernichten, wenn keine Final vorhanden ist
			HtmlMakeInputField("ReOpenChange", "hidden", "", "0");				// Status Merker
			if ((($sHinweisSo != "") || ($sHinweisPmsc != "")) && ($sReButton != ""))
			{
				if (ExistProvisionalInvoice($nCDBID) == "")						// Kein Reopen, wenn Prov. Invoice existiert
				{
					if ($aBerechtigung[$nBerID]['RW'] == 1)
						HtmlMakeInputField("ReOpen", "button", "button_border width_80px", "reopen", true, "", "", "onclick=\"javascript:ContractReOpen('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', '". $sReButton ."');\"", 1, "class='ohne_rahmen width_100px'");
				}
			}
		}

		HtmlLeerTd(($nAnzTabs - $nColAnz), "ohne_rahmen");
		HtmlTrClose();												// TR schliessen
		HtmlSubTableEnd();											// Subtable schliessen


//---
//- Time Sheet
//---
		HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "TsTab");

		if ($nList == CONCLUDED_CONTRACTS)							// Nur anzeigen, wenn concluded
		{
			if ($nCtrStatWithdrawn == false)						// Anzeigen nur, wenn nicht withdrawn
			{
				HtmlTrOpen();										// TR oeffnen

				if (IsTimeSheetLocked($nCDBID) == "")				// Lock Status aus TimeSheet lesen
				{
					$bContractLocked = false;						// Nicht gelocked
					$sTsButtonColor = "background-color:#FFFF00;";	// Unlocked = Gelb
				}
				else
				{
					$bContractLocked = true;						// Locked
					$sTsButtonColor = "background-color:#00FF00;";	// Locked = gruen
				}

				if ($aContractData[$nDefIdx]['ConcludeWithPricingID'] > 0)
				{
					$sFixCost = "";
					$sSql = " SELECT FixCost FROM ContractPricing WHERE ID = ". $aContractData[$nDefIdx]['ConcludeWithPricingID'] .";";
					//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
					$db 	= new db();
					$aDummy	= $db->GetSqlValue($sSql, $sFixCost);
					unset($db);
				}

//				if ($sFixCost > 0)
//				{
//					HtmlMakeLabel("Lupsum Agreement:", "ohne_rahmen text_norm");
//					if (($bContractLocked == false) && ($sRoleID == CLIENT_PMSC))
//						HtmlMakeInputField("LockContract", "button", "button_border width_100px", "Lock Contract", true, $sTsButtonColor, "", "onclick=\"javascript:LockLumpsumAgreement('". $nMenuID ."', '". $nList ."', '". $nCDBID ."');\"", ($nAnzTabs - 1), "class='ohne_rahmen width_100px'");
//					else
//						echo "<TD class='ohne_rahmen text_norm'> <span style='". $sTsButtonColor ."'> Contract Locked </span> </TD>\n";
//				}
//				else
//				{
					HtmlMakeLabel("Time sheet:", "ohne_rahmen text_norm");	// Label Time on board
					HtmlMakeInputField("TimeSheet", "button", "button_border width_80px", "Time sheet", true, $sTsButtonColor, "", "onclick=\"javascript:OpenTimeSheet('". $nMenuID ."', '". $nCDBID ."', '". $nList ."', '". $aTmpArg['Back2Report'] ."');\"", ($nAnzTabs - 1), "class='ohne_rahmen width_100px'");
//				}
				HtmlTrClose();
			}

if ($bUseStatements == true)
{
			$nStateTabs = 19;
			HtmlTrOpen();
			HtmlMakeLabel("Statements time:", "ohne_rahmen text_norm");	// Label Time on board
			echo "<TD colspan='". ($nAnzTabs - 1) ."' class='ohne_rahmen'>\n";
			echo "<TABLE id='StateActTimeOnBoard' style='border:1px dotted Gray;'>\n";
			HtmlTrOpen();
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='10'>Ship Manager</TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='9'>PMSC</TH>\n";
//		echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='1'></TH>\n";
			HtmlTrClose();

			HtmlTrOpen();
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Stand By</TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='3'>Embarkation</TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='3'>Disembarkation</TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='1'></TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='1'></TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Stand By</TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Embarkation</TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='2'>Disembarkation</TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='1'></TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='1'></TH>\n";
			echo "<TH class='ohne_rahmen text_bold contract_info_bg' colspan='1'></TH>\n";
			HtmlTrClose();

			HtmlTrOpen();
			HtmlMakeLabel("Date<br>(GMT)",	"ohne_rahmen text_bold contract_info_bg width_70px");	// Label Captain Stand By Date
			HtmlMakeLabel("Time<br>(GMT)",	"ohne_rahmen text_bold contract_info_bg width_40px");	// Label Captain Stand By Time 
			HtmlMakeLabel("Port",			"ohne_rahmen text_bold contract_info_bg");				// Label Captain Port boarding
			HtmlMakeLabel("Date<br>(GMT)",	"ohne_rahmen text_bold contract_info_bg width_70px");	// Label Captain Date boarding
			HtmlMakeLabel("Time<br>(GMT)",	"ohne_rahmen text_bold contract_info_bg width_40px");	// Label Captain Time boarding
			HtmlMakeLabel("Port",			"ohne_rahmen text_bold contract_info_bg");				// Label Captain Port leaving
			HtmlMakeLabel("Date<br>(GMT)",	"ohne_rahmen text_bold contract_info_bg width_70px");	// Label Captain Date leaving
			HtmlMakeLabel("Time<br>(GMT)",	"ohne_rahmen text_bold contract_info_bg width_40px");	// Label Captain Time leaving
			HtmlMakeLabel("Stand By hours",	"ohne_rahmen text_bold contract_info_bg width_50px");	// Label Captain Hours Standby
			HtmlMakeLabel("On Board hours", "ohne_rahmen text_bold contract_info_bg width_50px");	// Label Captain Hours On Board

			HtmlMakeLabel("Date<br>(GMT)",	"ohne_rahmen text_bold contract_info_bg width_70px");	// Label PMSC Stand By Date
			HtmlMakeLabel("Time<br>(GMT)",	"ohne_rahmen text_bold contract_info_bg width_40px");	// Label PMSC Stand By Time
			HtmlMakeLabel("Date<br>(GMT)",	"ohne_rahmen text_bold contract_info_bg width_70px");	// Label PMSC Date boarding
			HtmlMakeLabel("Time<br>(GMT)",	"ohne_rahmen text_bold contract_info_bg width_40px");	// Label PMSC Time boarding
			HtmlMakeLabel("Date<br>(GMT)",	"ohne_rahmen text_bold contract_info_bg width_70px");	// Label PMSC Date leaving
			HtmlMakeLabel("Time<br>(GMT)",	"ohne_rahmen text_bold contract_info_bg width_40px");	// Label PMSC Time leaving
			HtmlMakeLabel("Stand By hours",	"ohne_rahmen text_bold contract_info_bg width_50px");	// Label PMSC Hours Standby
			HtmlMakeLabel("On Board hours", "ohne_rahmen text_bold contract_info_bg width_50px");	// Label PMSC Hours On Board
			HtmlLeerTd(1, "ohne_rahmen text_bold contract_info_bg");
			HtmlTrClose();

			HtmlTrOpen();
			HtmlMakeInputField("StatementChange", "hidden", "", "0");		// Status Merker
			HtmlMakeInputField("StatementLockSo", "hidden", "", "0");		// Status Merker
			HtmlMakeInputField("StatementLockPmsc", "hidden", "", "0");		// Status Merker
			HtmlMakeInputField("StatementUnLockSo", "hidden", "", "0");		// Status Merker
			HtmlMakeInputField("StatementUnLockPmsc", "hidden", "", "0");	// Status Merker
			HtmlTrClose();

			if ($nList == CONCLUDED_CONTRACTS)
			{
				$aStatements = GetStatements($nCDBID);				// Statements aus DB holen
				//DebugArray($aStatements, "aStatements");

				$bSmReadOnly = true;
				$bPmscReadOnly = true;
				$bShowAddButton = false;

				if (($sMode == "save") && ($sMsg != ""))
				{
					foreach ($aPostData['StateCaptBoardPort'] AS $nStateKey => $aStateEntry)
					{
						HtmlTrOpen();
						//printf("nStateKey=(%s), aStateEntry=(%s), StateCaptBoardPort=(%s)<br>\n", $nStateKey, print_r($aStateEntry, true), $aPostData['StateCaptBoardPort'][$nStateKey]);
						HtmlMakeInputField("StateCaptStandByDate[". $nStateKey ."]",	"text", "width_70px contract_info_bg", $aPostData['StateCaptStandByDate'][$nStateKey],  true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptStandByTime[". $nStateKey ."]",	"text", "width_40px contract_info_bg", $aPostData['StateCaptStandByTime'][$nStateKey],  true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptBoardPort[". $nStateKey ."]",		"text", "contract_info_bg", $aPostData['StateCaptBoardPort'][$nStateKey],  	 true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptBoardDate[". $nStateKey ."]",		"text", "width_70px contract_info_bg", $aPostData['StateCaptBoardDate'][$nStateKey],  	 true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptBoardTime[". $nStateKey ."]",		"text", "width_40px contract_info_bg", $aPostData['StateCaptBoardTime'][$nStateKey],  	 true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptLeavePort[". $nStateKey ."]",		"text", "contract_info_bg", $aPostData['StateCaptLeavePort'][$nStateKey],  	 true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptLeaveDate[". $nStateKey ."]",		"text", "width_70px contract_info_bg", $aPostData['StateCaptLeaveDate'][$nStateKey],  	 true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptLeaveTime[". $nStateKey ."]",		"text", "width_40px contract_info_bg", $aPostData['StateCaptLeaveTime'][$nStateKey],  	 true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

						if (($aPostData['StateCaptStandByDate'][$nStateKey] != "")	&&
							(($aPostData['StateCaptStandByTime'][$nStateKey] != "")	&& ($aPostData['StateCaptStandByTime'][$nStateKey] != "00:00")) &&
							($aPostData['StateCaptBoardDate'][$nStateKey] != "") 	&&
							(($aPostData['StateCaptBoardTime'][$nStateKey] != "")	&& ($aPostData['StateCaptBoardTime'][$nStateKey] != "00:00")))
						{
							$aCaptStandby = CalculateTimeDiff($aPostData['StateCaptStandByDate'][$nStateKey], $aPostData['StateCaptStandByTime'][$nStateKey], $aPostData['StateCaptBoardDate'][$nStateKey], $aPostData['StateCaptBoardTime'][$nStateKey]);
							$sCaptStandby = $aCaptStandby['Std'].":".$aCaptStandby['Min'];
						}
						else
							$sCaptStandby = "";

						if (($aPostData['StateCaptBoardDate'][$nStateKey] != "")	&&
							(($aPostData['StateCaptBoardTime'][$nStateKey] != "")	&& ($aPostData['StateCaptBoardTime'][$nStateKey] != "00:00")) &&
							($aPostData['StateCaptLeaveDate'][$nStateKey] != "")	&&
							(($aPostData['StateCaptLeaveTime'][$nStateKey] != "") 	&& ($aPostData['StateCaptLeaveTime'][$nStateKey] != "00:00")))
						{
							// $aCaptOnBoard = CalculateTimeDiff($aPostData['StateCaptBoardDate'][$nStateKey], $aPostData['StateCaptBoardTime'][$nStateKey], $aPostData['StateCaptLeaveDate'][$nStateKey], $aPostData['StateCaptLeaveTime'][$nStateKey], $aGmtTimes);
							$aCaptOnBoard = CalculateTimeDiff($aPostData['StateCaptBoardDate'][$nStateKey], $aPostData['StateCaptBoardTime'][$nStateKey], $aPostData['StateCaptLeaveDate'][$nStateKey], $aPostData['StateCaptLeaveTime'][$nStateKey]);
							$sCaptOnBoard = $aCaptOnBoard['Std'].":".$aCaptOnBoard['Min'];
						}
						else
							$sCaptOnBoard = "";

						HtmlMakeInputField("StateCaptStandByHours[". $nStateKey ."]",	"text", "width_40px contract_info_bg", $sCaptStandby, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptOnBoardHours[". $nStateKey ."]",	"text", "width_40px contract_info_bg", $sCaptOnBoard, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//						HtmlMakeInputField("StateCaptStandByHours[". $nStateKey ."]",	"text", "contract_info_bg", $aPostData['StateCaptStandByHours'][$nStateKey], true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//						HtmlMakeInputField("StateCaptOnBoardHours[". $nStateKey ."]",	"text", "contract_info_bg", $aPostData['StateCaptOnBoardHours'][$nStateKey], true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

//						HtmlMakeInputField("StatePmscBoardPort[". $nStateKey ."]",		"text", "width_70px contract_info_bg", $aPostData['StatePmscBoardPort'][$nStateKey],  	 true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscStandByDate[". $nStateKey ."]",	"text", "width_70px contract_info_bg", $aPostData['StatePmscStandByDate'][$nStateKey],  true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscStandByTime[". $nStateKey ."]",	"text", "width_40px contract_info_bg", $aPostData['StatePmscStandByTime'][$nStateKey],  true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscBoardDate[". $nStateKey ."]",		"text", "width_70px contract_info_bg", $aPostData['StatePmscBoardDate'][$nStateKey],  	 true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscBoardTime[". $nStateKey ."]",		"text", "width_40px contract_info_bg", $aPostData['StatePmscBoardTime'][$nStateKey],  	 true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//						HtmlMakeInputField("StatePmscLeavePort[". $nStateKey ."]",		"text", "contract_info_bg", $aPostData['StatePmscLeavePort'][$nStateKey],  	 true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscLeaveDate[". $nStateKey ."]",		"text", "width_70px contract_info_bg", $aPostData['StatePmscLeaveDate'][$nStateKey],  	 true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscLeaveTime[". $nStateKey ."]",		"text", "width_40px contract_info_bg", $aPostData['StatePmscLeaveTime'][$nStateKey],	 true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

						if (($aPostData['StatePmscStandByDate'][$nStateKey]	 != "")	&&
							(($aPostData['StatePmscStandByTime'][$nStateKey] != "") && ($aPostData['StatePmscStandByTime'][$nStateKey] != "00:00")) &&
							($aPostData['StatePmscBoardDate'][$nStateKey]	 != "")	&&
							(($aPostData['StatePmscBoardTime'][$nStateKey]	 != "") && ($aPostData['StatePmscBoardTime'][$nStateKey] != "00:00")))
						{
							$aPmscStandby = CalculateTimeDiff($aPostData['StatePmscStandByDate'][$nStateKey], $aPostData['StatePmscStandByTime'][$nStateKey], $aPostData['StatePmscBoardDate'][$nStateKey], $aPostData['StatePmscBoardTime'][$nStateKey]);
							$sPmscStandby = $aPmscStandby['Std'].":".$aPmscStandby['Min'];
						}
						else
							$sPmscStandby = "";

						if (($aPostData['StatePmscBoardDate'][$nStateKey]	 != "")	&&
							(($aPostData['StatePmscBoardTime'][$nStateKey]	 != "")	&& ($aPostData['StatePmscBoardTime'][$nStateKey] != "00:00")) &&
							($aPostData['StatePmscLeaveDate'][$nStateKey]	 != "")	&&
							(($aPostData['StatePmscLeaveTime'][$nStateKey]	 != "")	&& ($aPostData['StatePmscLeaveTime'][$nStateKey] != "00:00")))
						{
							// $aPmscOnBoard = CalculateTimeDiff($aPostData['StatePmscBoardDate'][$nStateKey], $aPostData['StatePmscBoardTime'][$nStateKey], $aPostData['StatePmscLeaveDate'][$nStateKey], $aPostData['StatePmscLeaveTime'][$nStateKey], $aGmtTimes);
							$aPmscOnBoard = CalculateTimeDiff($aPostData['StatePmscBoardDate'][$nStateKey], $aPostData['StatePmscBoardTime'][$nStateKey], $aPostData['StatePmscLeaveDate'][$nStateKey], $aPostData['StatePmscLeaveTime'][$nStateKey]);
							$sPmscOnBoard = $aPmscOnBoard['Std'].":".$aPmscOnBoard['Min'];
						}
						else
							$sPmscOnBoard = "";

						HtmlMakeInputField("StatePmscStandByHours[". $nStateKey ."]",	"text", "width_50px contract_info_bg", $sPmscStandby, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscOnBoardHours[". $nStateKey ."]",	"text", "width_50px contract_info_bg", $sPmscOnBoard, true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//						HtmlMakeInputField("StatePmscStandByHours[". $nStateKey ."]",	"text", "contract_info_bg", $aPostData['StatePmscStandByHours'][$nStateKey], true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//						HtmlMakeInputField("StatePmscOnBoardHours[". $nStateKey ."]",	"text", "contract_info_bg", $aPostData['StatePmscOnBoardHours'][$nStateKey], true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlLeerTd(1, "contract_info_bg");
						HtmlTrClose();
					} // foreach
				}
				elseif ($sMode == "edit_concluded")
		 		{
			 		if ((($sRoleID == CLIENT_BROKER) ||				// oder Broker
						($sRoleID == CLIENT_REEDER)) &&				// oder Reeder
						$aContractData[$nDefIdx]['StatementsLockDateSo'] == "")	// noch nicht gelockt
					{
						$bSmReadOnly = false;						// Reeder Schreibberechtigung
						$sEditNewFields = "capt";
						$bShowAddButton = true;
					}
					elseif (($sRoleID == CLIENT_PMSC) &&			// Pmsc
							$aContractData[$nDefIdx]['StatementsLockDatePmsc'] == "")	// noch nicht gelockt
					{
						$bPmscReadOnly = false;						// Pmsc Schreibberechtigung
						$sEditNewFields = "pmsc";
						$bShowAddButton = true;
					}

					if ((is_countable($aStatements) ? count($aStatements) : 0) == 0)
					{
						HtmlTrOpen();
						$nTabIndex++;
						HtmlMakeInputField("StateCaptStandByDate[]",	"text", "width_70px",	"",  $bSmReadOnly,	 "", "", "onChange=\"javascript:CheckDatum(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StateCaptStandByTime[]",	"text", "width_40px",	"",  $bSmReadOnly,	 "", "", "onChange=\"javascript:CheckZeit(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StateCaptBoardPort[]",		"text", "", 			"",  $bSmReadOnly, 	 "", "", "onChange=\"javascript:ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StateCaptBoardDate[]",		"text", "width_70px",	"",  $bSmReadOnly,	 "", "", "onChange=\"javascript:CheckDatum(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StateCaptBoardTime[]",		"text", "width_40px",	"",  $bSmReadOnly,	 "", "", "onChange=\"javascript:CheckZeit(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StateCaptLeavePort[]",		"text", "", 			"",  $bSmReadOnly,	 "", "", "onChange=\"javascript:ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StateCaptLeaveDate[]",		"text", "width_70px",	"",  $bSmReadOnly,	 "", "", "onChange=\"javascript:CheckDatum(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StateCaptLeaveTime[]",		"text", "width_40px",	"",  $bSmReadOnly,	 "", "", "onChange=\"javascript:CheckZeit(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StateCaptStandByHours[]",	"text", "width_50px",	"",  true,	 "", "", "", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StateCaptOnBoardHours[]",	"text", "width_50px",	"",  true,	 "", "", "", 1, "class='ohne_rahmen'");
//						HtmlMakeInputField("StateCaptStandByHours[]",	"text", "width_40px",	"",  $bSmReadOnly,	 "", "", "", 1, "class='ohne_rahmen'");
//						HtmlMakeInputField("StateCaptOnBoardHours[]",	"text", "width_40px",	"",  $bSmReadOnly,	 "", "", "", 1, "class='ohne_rahmen'");

//						HtmlMakeInputField("StatePmscBoardPort[]",		"text", "", 			"",  $bPmscReadOnly, "", "", "", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StatePmscStandByDate[]",	"text", "width_70px",	"",  $bPmscReadOnly, "", "", "onChange=\"javascript:CheckDatum(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StatePmscStandByTime[]",	"text", "width_40px",	"",  $bPmscReadOnly, "", "", "onChange=\"javascript:CheckZeit(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StatePmscBoardDate[]",		"text", "width_70px",	"",  $bPmscReadOnly, "", "", "onChange=\"javascript:CheckDatum(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StatePmscBoardTime[]",		"text", "width_40px",	"",  $bPmscReadOnly, "", "", "onChange=\"javascript:CheckZeit(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
//						HtmlMakeInputField("StatePmscLeavePort[]",		"text", "", 			"",  $bPmscReadOnly, "", "", "", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StatePmscLeaveDate[]",		"text", "width_70px",	"",  $bPmscReadOnly, "", "", "onChange=\"javascript:CheckDatum(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StatePmscLeaveTime[]",		"text", "width_40px",	"",  $bPmscReadOnly, "", "", "onChange=\"javascript:CheckZeit(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StatePmscStandByHours[]",	"text", "width_50px",	"",  true, "", "", "", 1, "class='ohne_rahmen'");
						HtmlMakeInputField("StatePmscOnBoardHours[]",	"text", "width_50px",	"",	 true, "", "", "", 1, "class='ohne_rahmen'");
//						HtmlMakeInputField("StatePmscStandByHours[]",	"text", "width_40px",	"",  $bPmscReadOnly, "", "", "", 1, "class='ohne_rahmen'");
//						HtmlMakeInputField("StatePmscOnBoardHours[]",	"text", "width_40px",	"",	 $bPmscReadOnly, "", "", "", 1, "class='ohne_rahmen'");

						if ($bShowAddButton == true)
							HtmlMakeInputField("StateButton", "button", "button_border", "xxadd", true, "", "", "onclick=\"javascript:AddStateField('4', '". $sEditNewFields ."');\"", 1, "class='ohne_rahmen'");
						else
							HtmlLeerTd(1, "ohne_rahmen");

						HtmlTrClose();
					}
					else
					{
						$i = 1;
						foreach ($aStatements AS $aStatementsEntry)		// Alle Statements durchlaufen
						{
							$sCaptStandByDate	= $aStatementsEntry['CaptStandByDate']	== "01.01.1900" ? "" 	: $aStatementsEntry['CaptStandByDate'];
							$sCaptStandByTime	= $aStatementsEntry['CaptStandByTime']	== "00:00" ? "" 		: $aStatementsEntry['CaptStandByTime'];
							$sPmscStandByDate	= $aStatementsEntry['PmscStandByDate']	== "01.01.1900" ? "" 	: $aStatementsEntry['PmscStandByDate'];
							$sPmscStandByTime	= $aStatementsEntry['PmscStandByTime']	== "00:00" ? "" 		: $aStatementsEntry['PmscStandByTime'];
							$sCaptBoardDate 	= $aStatementsEntry['CaptBoardDate']	== "01.01.1900" ? "" 	: $aStatementsEntry['CaptBoardDate'];
							$sCaptBoardTime		= $aStatementsEntry['CaptBoardTime']	== "00:00" ? "" 		: $aStatementsEntry['CaptBoardTime'];
							$sPmscBoardDate		= $aStatementsEntry['PmscBoardDate']	== "01.01.1900" ? ""	: $aStatementsEntry['PmscBoardDate'];
							$sPmscBoardTime		= $aStatementsEntry['PmscBoardTime']	== "00:00" ? "" 		: $aStatementsEntry['PmscBoardTime'];
							$sCaptLeaveDate		= $aStatementsEntry['CaptLeaveDate']	== "01.01.1900" ? "" 	: $aStatementsEntry['CaptLeaveDate'];
							$sCaptLeaveTime		= $aStatementsEntry['CaptLeaveTime']	== "00:00" ? "" 		: $aStatementsEntry['CaptLeaveTime'];
							$sPmscLeaveDate		= $aStatementsEntry['PmscLeaveDate']	== "01.01.1900" ? ""	: $aStatementsEntry['PmscLeaveDate'];
							$sPmscLeaveTime		= $aStatementsEntry['PmscLeaveTime']	== "00:00" ? "" 		: $aStatementsEntry['PmscLeaveTime'];

							HtmlTrOpen();
							HtmlMakeInputField("StateCaptStandByDate[". $aStatementsEntry['ID'] ."]",	"text", "width_70px", 	$sCaptStandByDate, 						$bSmReadOnly, 	"", "", "onChange=\"javascript:CheckDatum(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StateCaptStandByTime[". $aStatementsEntry['ID'] ."]",	"text", "width_40px", 	$sCaptStandByTime, 						$bSmReadOnly, 	"", "", "onChange=\"javascript:CheckZeit(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StateCaptBoardPort[". $aStatementsEntry['ID'] ."]",		"text", "", 			$aStatementsEntry['CaptBoardPort'], 	$bSmReadOnly, 	"", "", "onChange=\"javascript:ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StateCaptBoardDate[". $aStatementsEntry['ID'] ."]",		"text", "width_70px", 	$sCaptBoardDate, 						$bSmReadOnly, 	"", "", "onChange=\"javascript:CheckDatum(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StateCaptBoardTime[". $aStatementsEntry['ID'] ."]",		"text", "width_40px", 	$sCaptBoardTime, 						$bSmReadOnly, 	"", "", "onChange=\"javascript:CheckZeit(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StateCaptLeavePort[". $aStatementsEntry['ID'] ."]",		"text", "", 			$aStatementsEntry['CaptLeavePort'], 	$bSmReadOnly, 	"", "", "onChange=\"javascript:ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StateCaptLeaveDate[". $aStatementsEntry['ID'] ."]",		"text", "width_70px", 	$sCaptLeaveDate, 						$bSmReadOnly, 	"", "", "onChange=\"javascript:CheckDatum(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StateCaptLeaveTime[". $aStatementsEntry['ID'] ."]",		"text", "width_40px", 	$sCaptLeaveTime, 						$bSmReadOnly, 	"", "", "onChange=\"javascript:CheckZeit(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StateCaptStandByHours[". $aStatementsEntry['ID'] ."]",	"text", "width_50px", 	$aStatementsEntry['CaptStandByHours'], 	true, 	"", "", "onChange=\"javascript:ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StateCaptOnBoardHours[". $aStatementsEntry['ID'] ."]",	"text", "width_50px", 	$aStatementsEntry['CaptOnBoardHours'], 	true, 	"", "", "onChange=\"javascript:ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
//							HtmlMakeInputField("StateCaptStandByHours[". $aStatementsEntry['ID'] ."]",	"text", "width_40px", 	$aStatementsEntry['CaptStandByHours'], 	$bSmReadOnly, 	"", "", "onChange=\"javascript:ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
//							HtmlMakeInputField("StateCaptOnBoardHours[". $aStatementsEntry['ID'] ."]",	"text", "width_40px", 	$aStatementsEntry['CaptOnBoardHours'], 	$bSmReadOnly, 	"", "", "onChange=\"javascript:ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");

							HtmlMakeInputField("StatePmscStandByDate[". $aStatementsEntry['ID'] ."]",	"text", "width_70px", 	$sPmscStandByDate, 						$bPmscReadOnly, "", "", "onChange=\"javascript:CheckDatum(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StatePmscStandByTime[". $aStatementsEntry['ID'] ."]",	"text", "width_40px", 	$sPmscStandByTime, 						$bPmscReadOnly, "", "", "onChange=\"javascript:CheckZeit(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
//							HtmlMakeInputField("StatePmscBoardPort[". $aStatementsEntry['ID'] ."]",		"text", "", 			$aStatementsEntry['PmscBoardPort'], 	$bPmscReadOnly, "", "", "", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StatePmscBoardDate[". $aStatementsEntry['ID'] ."]",		"text", "width_70px", 	$sPmscBoardDate, 						$bPmscReadOnly, "", "", "onChange=\"javascript:CheckDatum(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StatePmscBoardTime[". $aStatementsEntry['ID'] ."]",		"text", "width_40px", 	$sPmscBoardTime, 						$bPmscReadOnly, "", "", "onChange=\"javascript:CheckZeit(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
//							HtmlMakeInputField("StatePmscLeavePort[". $aStatementsEntry['ID'] ."]",		"text", "", 			$aStatementsEntry['PmscLeavePort'], 	$bPmscReadOnly, "", "", "", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StatePmscLeaveDate[". $aStatementsEntry['ID'] ."]",		"text", "width_70px", 	$sPmscLeaveDate, 						$bPmscReadOnly, "", "", "onChange=\"javascript:CheckDatum(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StatePmscLeaveTime[". $aStatementsEntry['ID'] ."]",		"text", "width_40px",	$sPmscLeaveTime, 						$bPmscReadOnly, "", "", "onChange=\"javascript:CheckZeit(this.value, this, 0);ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StatePmscStandByHours[". $aStatementsEntry['ID'] ."]",	"text", "width_50px", 	$aStatementsEntry['PmscStandByHours'], 	true, "", "", "", 1, "class='ohne_rahmen'");
							HtmlMakeInputField("StatePmscOnBoardHours[". $aStatementsEntry['ID'] ."]",	"text", "width_50px", 	$aStatementsEntry['PmscOnBoardHours'], 	true, "", "", "", 1, "class='ohne_rahmen'");
//							HtmlMakeInputField("StatePmscStandByHours[". $aStatementsEntry['ID'] ."]",	"text", "width_40px", 	$aStatementsEntry['PmscStandByHours'], 	$bPmscReadOnly, "", "", "onChange=\"javascript:ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");
//							HtmlMakeInputField("StatePmscOnBoardHours[". $aStatementsEntry['ID'] ."]",	"text", "width_40px", 	$aStatementsEntry['PmscOnBoardHours'], 	$bPmscReadOnly, "", "", "onChange=\"javascript:ChkLastAction('StatementChange');\"", 1, "class='ohne_rahmen'");

							if (($i == 1) && ($bShowAddButton == true))
								HtmlMakeInputField("StateButton", "button", "button_border", "add", true, "", "", "onclick=\"javascript:AddStateField('". ((is_countable($aStatements) ? count($aStatements) : 0) + 4) ."', '". $sEditNewFields ."');\"", 1, "class='ohne_rahmen'");
							else
								HtmlLeerTd(1, "ohne_rahmen");
							$i++;
							HtmlTrClose();
						} // foreach
					}
		 		}
				else
				{
					foreach ($aStatements AS $aStatementsEntry)		// Alle Statements durchlaufen
					{
						$sCaptStandByDate = $aStatementsEntry['CaptStandByDate'] == "01.01.1900" ? "" 	: $aStatementsEntry['CaptStandByDate'];
						$sCaptStandByTime = $aStatementsEntry['CaptStandByTime'] == "00:00" ? "" 		: $aStatementsEntry['CaptStandByTime'];
						$sPmscStandByDate = $aStatementsEntry['PmscStandByDate'] == "01.01.1900" ? ""	: $aStatementsEntry['PmscStandByDate'];
						$sPmscStandByTime = $aStatementsEntry['PmscStandByTime'] == "00:00" ? "" 		: $aStatementsEntry['PmscStandByTime'];
						$sCaptBoardDate = $aStatementsEntry['CaptBoardDate'] == "01.01.1900" ? "" 	: $aStatementsEntry['CaptBoardDate'];
						$sCaptBoardTime = $aStatementsEntry['CaptBoardTime'] == "00:00" ? "" 		: $aStatementsEntry['CaptBoardTime'];
						$sPmscBoardDate = $aStatementsEntry['PmscBoardDate'] == "01.01.1900" ? ""	: $aStatementsEntry['PmscBoardDate'];
						$sPmscBoardTime = $aStatementsEntry['PmscBoardTime'] == "00:00" ? "" 		: $aStatementsEntry['PmscBoardTime'];
						$sCaptLeaveDate = $aStatementsEntry['CaptLeaveDate'] == "01.01.1900" ? "" 	: $aStatementsEntry['CaptLeaveDate'];
						$sCaptLeaveTime = $aStatementsEntry['CaptLeaveTime'] == "00:00" ? "" 		: $aStatementsEntry['CaptLeaveTime'];
						$sPmscLeaveDate = $aStatementsEntry['PmscLeaveDate'] == "01.01.1900" ? ""	: $aStatementsEntry['PmscLeaveDate'];
						$sPmscLeaveTime = $aStatementsEntry['PmscLeaveTime'] == "00:00" ? "" 		: $aStatementsEntry['PmscLeaveTime'];

						HtmlTrOpen();
						HtmlMakeInputField("StateCaptStandByDate[". $aStatementsEntry['ID'] ."]",	"text", "width_70px contract_info_bg", 	$sCaptStandByDate, 						true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptStandByTime[". $aStatementsEntry['ID'] ."]",	"text", "width_40px contract_info_bg", 	$sCaptStandByTime, 						true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptBoardPort[". $aStatementsEntry['ID'] ."]",		"text", "contract_info_bg", 			$aStatementsEntry['CaptBoardPort'], 	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptBoardDate[". $aStatementsEntry['ID'] ."]",		"text", "width_70px contract_info_bg", 	$sCaptBoardDate, 						true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptBoardTime[". $aStatementsEntry['ID'] ."]",		"text", "width_40px contract_info_bg", 	$sCaptBoardTime, 						true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptLeavePort[". $aStatementsEntry['ID'] ."]",		"text", "contract_info_bg", 			$aStatementsEntry['CaptLeavePort'], 	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptLeaveDate[". $aStatementsEntry['ID'] ."]",		"text", "width_70px contract_info_bg", 	$sCaptLeaveDate, 						true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptLeaveTime[". $aStatementsEntry['ID'] ."]",		"text", "width_40px contract_info_bg", 	$sCaptLeaveTime, 						true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptStandByHours[". $aStatementsEntry['ID'] ."]",	"text", "width_50px contract_info_bg", 	$aStatementsEntry['CaptStandByHours'], 	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StateCaptOnBoardHours[". $aStatementsEntry['ID'] ."]",	"text", "width_50px contract_info_bg", 	$aStatementsEntry['CaptOnBoardHours'], 	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");

						HtmlMakeInputField("StatePmscStandByDate[". $aStatementsEntry['ID'] ."]",	"text", "width_70px contract_info_bg", 	$sPmscStandByDate, 						true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscStandByTime[". $aStatementsEntry['ID'] ."]",	"text", "width_40px contract_info_bg", 	$sPmscStandByTime, 						true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//						HtmlMakeInputField("StatePmscBoardPort[". $aStatementsEntry['ID'] ."]",		"text", "contract_info_bg", 			$aStatementsEntry['PmscBoardPort'], 	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscBoardDate[". $aStatementsEntry['ID'] ."]",		"text", "width_70px contract_info_bg", 	$sPmscBoardDate, 						true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscBoardTime[". $aStatementsEntry['ID'] ."]",		"text", "width_40px contract_info_bg", 	$sPmscBoardTime, 						true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
//						HtmlMakeInputField("StatePmscLeavePort[". $aStatementsEntry['ID'] ."]",		"text", "contract_info_bg", 			$aStatementsEntry['PmscLeavePort'], 	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscLeaveDate[". $aStatementsEntry['ID'] ."]",		"text", "width_70px contract_info_bg", 	$sPmscLeaveDate, 						true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscLeaveTime[". $aStatementsEntry['ID'] ."]",		"text", "width_40px contract_info_bg",	$sPmscLeaveTime, 						true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscStandByHours[". $aStatementsEntry['ID'] ."]",	"text", "width_50px contract_info_bg", 	$aStatementsEntry['PmscStandByHours'], 	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlMakeInputField("StatePmscOnBoardHours[". $aStatementsEntry['ID'] ."]",	"text", "width_50px contract_info_bg", 	$aStatementsEntry['PmscOnBoardHours'], 	true, "", "", "", 1, "class='ohne_rahmen contract_info_bg'");
						HtmlLeerTd(1, "ohne_rahmen contract_info_bg");
						HtmlTrClose();
					} // foreach
				}

				//printf("Anz Statements=(%d), sMode=(%s), sRoleID=(%s), LockDateSo=(%s), LockDatePmsc=(%s)<br>\n", count($aStatements), $sMode, $sRoleID, $aContractData[$nDefIdx]['StatementsLockDateSo'], $aContractData[$nDefIdx]['StatementsLockDatePmsc']);
				if ($sMode == "edit_concluded")						// Edit Modus
				{
					if ((($sRoleID == CLIENT_BROKER) ||				// oder Broker
						($sRoleID == CLIENT_REEDER)) &&				// oder Reeder
						 $aContractData[$nDefIdx]['StatementsLockDateSo'] == "")	// SO locked
					{
						HtmlTrOpen();								// TR oeffnen
						HtmlMakeInputField("StateLockButton", "button", "button_border", "Statement times completed / Lock", true, "", "", "onclick=\"javascript:LockStatement('". $nMenuID ."', '". $nList ."', '". $sEditNewFields ."');\"", $nStateTabs, "class='ohne_rahmen'");
						HtmlTrClose();								// TR schliessen
					}
					elseif (($sRoleID == CLIENT_PMSC) &&			// PMSC
						 $aContractData[$nDefIdx]['StatementsLockDatePmsc'] == "")	// PMSC locked
					{
						HtmlTrOpen();								// TR oeffnen
						HtmlLeerTd(10, "ohne_rahmen contract_info_bg");	// Leere Tabs
						HtmlMakeInputField("StateLockButton", "button", "button_border", "Statement times completed / Lock", true, "", "", "onclick=\"javascript:LockStatement('". $nMenuID ."', '". $nList ."', '". $sEditNewFields ."');\"", ($nStateTabs - 10), "class='ohne_rahmen'");
						HtmlTrClose();										// TR schliessen
					}
				}

				if ($sRoleID == "")									// MRQ
				{
					HtmlTrOpen();									// TR oeffnen

					if ($aContractData[$nDefIdx]['StatementsLockDateSo'] != "")		// SO locked
						HtmlMakeInputField("UnlockStateLockButton", "button", "button_border", "Unlock", true, "", "", "onclick=\"javascript:UnlockStatement('". $nMenuID ."', '". $nList ."', 'capt');\"", 1, "class='ohne_rahmen'");
					else
						HtmlLeerTd(1, "ohne_rahmen");				// Leere Tabs

					if ($aContractData[$nDefIdx]['StatementsLockDatePmsc'] != "")	// PMSC locked
					{
						HtmlLeerTd(9, "ohne_rahmen");				// Leere Tabs
						HtmlMakeInputField("UnlockStateLockButton", "button", "button_border", "Unlock", true, "", "", "onclick=\"javascript:UnlockStatement('". $nMenuID ."', '". $nList ."', 'pmsc');\"", ($nStateTabs - 10), "class='ohne_rahmen'");
					}

					HtmlTrClose();									// TR schliessen
				}
			}

//		HtmlTrClose();
			echo "</TABLE>\n";
			echo "</TD>\n";
			HtmlTrClose();
			HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);			// Leerzeile
}
		}


//---
//- Textboxen fuer Communication - Ausgabe Notice History
//---
		$sSaveContractText = "";									// Default Text leer
		if ($nList != NEW_VOYAGE)									// Bei neuen gibt es noch kein History
		{
			$aNoticeHistory = GetNoticeHistory($nCDBID, "DESC");	// Notice History Text aus DB lesen

			if ((is_countable($aNoticeHistory) ? count($aNoticeHistory) : 0) > 0)							// Nur wenn History gefunden
			{
				foreach ($aNoticeHistory AS $aNoticeHistorEntry)
				{
					$sSaveContractText .= $aNoticeHistorEntry['NoticeText'];	// Texte zum String verketten
				} // foreach
			}
		}

		//protoc("sSaveContractText", $sSaveContractText);
		HtmlTrOpen();
		HtmlMakeLabel("Remarks History:", "ohne_rahmen norm_text");		// Label Notice History
		echo "<TD class='ohne_rahmen' colspan=". ($nAnzTabs - 1) .">\n";
		echo "<textarea class='background_inactive' name='contract_notice_hist' id='contract_notice_hist' readonly cols='150' rows='4' wrap='soft'>". $sSaveContractText ."</textarea>\n";
		echo "</TD>\n";
		HtmlTrClose();


//---
//- Ausgabe Notice
//---
		HtmlTrOpen();
		if (($sReadOnly == false) ||									// Readonly OFF
			(($sMode == "edit") && ($sRoleID == CLIENT_PMSC)) ||		// oder PMSC
			(($sMode == "edit") && ($nList == CONTRACTED_VOYAGES)) ||	// oder Contracted
			(($sMode == "edit_concluded")))								// oder edit_concluded
			$sNurLesen = "";											// Schreibschutz OFF
		else
			$sNurLesen = "class='background_inactive' readonly";		// Schreibschutz ON

		if (($sMode == "edit") || ($nList == NEW_VOYAGE))
			$sTabindex = $nTabIndex > 0 ? "tabindex='". $nTabIndex ."'" : "";

		if ($nList == NEW_VOYAGE)										// Auto Insert Text Template
			$sContractText = GetTextTemplateText($nReederID);			// Auto Texte einfuegen

		HtmlMakeLabel("Remarks:", "ohne_rahmen norm_text");				// Label Notice History
		HtmlMakeInputField("NoticeChange", "hidden", "", "0");			// Status Merker
		echo "<TD class='ohne_rahmen' colspan=". ($nAnzTabs - 2) ."> <textarea ". $sTabindex++ ." name='contract_notice' id='contract_notice' ". $sNurLesen." cols='150' rows='4' wrap='soft' onChange=\"javascript:ChkLastAction('NoticeChange');\">". $sContractText ."</textarea>\n";

		if (($nList == NEW_VOYAGE) ||
			(($nList == PROPOSED_CONTRACTS) &&
			($sMode == "edit")) &&
			($sRoleID != CLIENT_PMSC))
		{
			HtmlMakeInputField("TextTemplates", "button", "button_border", "View text templates", true, "", "", "onclick=\"javascript:ViewTextTemplates('". $nMenuID ."', '". $nList ."', '". $nReederID ."');\"", 1, "class='ohne_rahmen'");
		}

		echo "</TD>\n";
		HtmlTrClose();

		HtmlSubTableEnd();											// Subtable schliessen
	}
	else															// Contract Cancelation
	{
		ContractCancelation($aContractData, $aPmscPortData, $nMenuID, $nList, $nCDBID, $sCoId);	// Contract Cancel
	}
} // ContractsOut()


//---------------------------------------------------------------------------
//- Name		:	CancelFilter											-
//- Descript	:	HTML Selectionsbox (DropDown) CancelFilter				-
//- Args		:	(int)	 $nList			- Listenart						-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(int) 	 $nCancelFilter	- Filter						-
//- Ret-Values	:	keine (void)											-
//- created		:	22.05.2013 - B. Fischer									-
//- changes		:	 9.07.2013 - B. Fischer									-
//-						- Leere ReederID auf 0 setzen (default)				-
//-					16.06.2014 - B. Fischer									-
//-						- Filter geaendert									-
//---------------------------------------------------------------------------

function CancelFilter($nList, $nMenuID, $nCancelFilter, $nReederID)
{
	$nReederID == "" ? $nReederID = 0 : "";

	if ($nList == DECLINED_CONTRACTS)								// Filter nur in Declined Contracts
	{
		$aFilter = ["declined by Ship Manager", "declined by PMSC", "withdrawn by Ship Manager", "all"];
//		HtmlTrOpen();
		echo "<TD class='norm_text ohne_rahmen' colspan='2'> View:\n";
//		echo "<SELECT name='cf' id='cf' onChange=\"javascript:CancelFilter(this, ". $nMenuID .", ". $nList .", ". $nReederID .");\">\n";
		echo "<SELECT name='cf' id='cf'>\n";
		foreach ($aFilter AS $nKey => $sEntry)
		{
			$nKey == $nCancelFilter ? $sFilter = "selected" : $sFilter = "";
			echo "<OPTION value='". $nKey ."' ". $sFilter ."> ". $sEntry ." </OPTION>\n";
		} // foreach
		echo "</SELECT>";
		echo "</TD>\n";
//		HtmlTrClose();
	}
} // CancelFilter()


//---------------------------------------------------------------------------
//- Name		:	CheckContractData										-
//- Descript	:	Einlesen der Daten aus POST								-
//-						Ueberpruefen der Daten auf Mandatory (Pflichtfeld)	-
//-						Dann uebernehmen der Daten in $aContractData fuer	-
//-						ContractsSave()										-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//-					(array)	 $aContractData	- (Referenz) Contractdaten Array-
//- Ret-Values	:	(array)  $aMsg			- Fehlermessage					-
//- created		:	21.11.2012 - B. Fischer									-
//- change		:	27.12.2012 - B. Fischer									-
//-						- RoleID zugefuegt									-
//-					14.01.2013 - B. Fischer									-
//-						- Atd1 in ActFreeboard geaendert					-
//-						- Atd2 in ActSpeed geaendert						-
//-						- Atd3 in ActInformation geaendert					-
//-						- Atd4 - 8 rausgenommen								-
//-					15.01.2013 - B. Fischer									-
//-						- Boarding/DropOff Date/Time ueberpruefen			-
//-					 1.07.2013 - B. Fischer									-
//-						- Timedifferenz mit Beruecksichtigung auf Zeit-		-
//-							verschiebung pruefen							-
//-					10.07.2013 - B. Fischer									-
//-						- InsertContractLastAction(NoticeChange) eingebunden-
//-					12.07.2013 - B. Fischer									-
//-						- sDate72, sTime72, sDate48, sTime48,				-
//-								sDate24 + sTime24 zugefuegt					-
//-						- InsertContractLastAction(StatementChange) eingeb.	-
//-					15.07.2013 - B. Fischer									-
//-						- InsertContractLastAction(ViaPortApxChange) eingeb.-
//-					24.07.2013 - B. Fischer									-
//-						- InsertContractLastAction(StatementLockSo) +		-
//-							InsertContractLastAction(StatementLockPmsc)		-
//-								zugefuegt									- 
//-					11.10.2013 - B. Fischer									-
//-						- GetGmtTimeDiff() auskommentiert. Zeiten werden	-
//-							nicht mehr berechnet, sondern in GMT erfasst	-
//-					13.11.2013 - B. Fischer									-
//-						- MrqTermsId2 + MrqTermsId3 zugefuegt				-
//-					27.01.2014 - B. Fischer									-
//-						- Natiaonality Captain, Officers, Crew zugefuegt	-
//-						- $sBmp4YesNo zugefuegt								-
//-					17.02.2014 - B. Fischer									-
//-						- PuIClub, PuIFrom, PuIUntil zugefuegt				-
//-					17.03.2014 - B. Fischer									-
//-						- $sFaYesNo zugefuegt								-
//-					31.03.2014 - B. Fischer									-
//-						- Date120 + Time120 + Date96 + Time96 zugefuegt		-
//-					19.08.2014 - B. Fischer									-
//-						- Charterer zugefuegt								-
//-					25.09.2014 - B. Fischer									-
//-						- $OperationsSo + sOperationsPmsc zugefuegt			-
//-					19.12.2014 - B. Fischer									-
//-						- Fehlerhinweis, wenn kein PMSC selektiert			-
//---------------------------------------------------------------------------

function CheckContractData($aPostData, &$aContractData)
{
	//DebugArray($aPostData, "Contracts - CheckContractData: aPostData");
	$aMsg = [];												// Msg leer vorbelegen

	$nContractId										= SecureInput($aPostData['cDbId']);
	$aContractData['RoleID']['Value']					= SecureInput($aPostData['RoleID']);
	$aContractData['RoleID']['Mandatory']				= 0;
	$aContractData['RoleID']['Name']					= "Role ID";

	$aContractData['PortOrigin']['Value']				= SecureInput($aPostData['PortOrigin']);
	$aContractData['PortOrigin']['Mandatory']			= 0;
	$aContractData['PortOrigin']['Name']				= "Port Origin";
	$aContractData['PortDestination']['Value']			= SecureInput($aPostData['PortDestination']);
	$aContractData['PortDestination']['Mandatory']		= 0;
	$aContractData['PortDestination']['Name']			= "Port Destination";
	$aContractData['Charterer']['Value']				= SecureInput($aPostData['Charterer']);
	$aContractData['Charterer']['Mandatory']			= 0;
	$aContractData['Charterer']['Name']					= "Charterer";
	$aContractData['OperationsSo']['Value']				= SecureInput($aPostData['OperationsSo']);
	$aContractData['OperationsSo']['Mandatory']			= 0;
	$aContractData['OperationsSo']['Name']				= "Operations Shipmanager";
	$aContractData['OperationsPmsc']['Value']			= SecureInput($aPostData['OperationsPmsc']);
	$aContractData['OperationsPmsc']['Mandatory']		= 0;
	$aContractData['OperationsPmsc']['Name']			= "Operations PMSC";
	$aContractData['VesselInContract']['Value']			= SecureInput($aPostData['VesselInContract']);
	$aContractData['VesselInContract']['Mandatory']		= 1;
	$aContractData['VesselInContract']['Name']			= "My Ship";
	$aContractData['IMO']['Value']						= SecureInput($aPostData['IMO']);
	$aContractData['IMO']['Mandatory']					= 1;
	$aContractData['IMO']['Name']						= "IMO";
	$aContractData['YearBuild']['Value']				= SecureInput($aPostData['YearBuild']);
	$aContractData['YearBuild']['Mandatory']			= 1;
	$aContractData['YearBuild']['Name']					= "Ship build. Pls create My Ship base data.";
	$aContractData['VesselType']['Value']				= SecureInput($aPostData['VesselType']);
	$aContractData['VesselType']['Mandatory']			= 1;
	$aContractData['VesselType']['Name']				= "Ship Type. Pls create My Ship base data.";
	$aContractData['VesselLength']['Value']				= SecureInput($aPostData['VesselLength']);
	$aContractData['VesselLength']['Mandatory']			= 1;
	$aContractData['VesselLength']['Name']				= "Ship length. Pls create My Ship base data.";
	$aContractData['VesselWidth']['Value']				= SecureInput($aPostData['VesselWidth']);
	$aContractData['VesselWidth']['Mandatory']			= 1;
	$aContractData['VesselWidth']['Name']				= "Ship width. Pls create My Ship base data.";
	$aContractData['PuIClub']['Value']					= SecureInput($aPostData['PuIClub']);
	$aContractData['PuIClub']['Mandatory']				= 0;
	$aContractData['PuIClub']['Name']					= "P&I Club";
	$aContractData['PuIFrom']['Value']					= SecureInput($aPostData['PuIFrom']);
	$aContractData['PuIFrom']['Mandatory']				= 0;
	$aContractData['PuIFrom']['Name']					= "P&I From";
	$aContractData['PuIUntil']['Value']					= SecureInput($aPostData['PuIUntil']);
	$aContractData['PuIUntil']['Mandatory']				= 0;
	$aContractData['PuIUntil']['Name']					= "P&I Until";
	$aContractData['Region']['Value']					= SecureInput($aPostData['Region']);
	$aContractData['Region']['Mandatory']				= 1;
	$aContractData['Region']['Name']					= "Region";
//	$aContractData['MrqTermsId1']['Value']				= SecureInput($aPostData['MrqTermsId1']);
//	$aContractData['MrqTermsId1']['Mandatory']			= 1;
//	$aContractData['MrqTermsId1']['Name']				= "MRQ Terms";
//	$aContractData['MrqTermsId2']['Value']				= SecureInput($aPostData['MrqTermsId2']);
//	$aContractData['MrqTermsId2']['Mandatory']			= 0;
//	$aContractData['MrqTermsId2']['Name']				= "MRQ Terms";
//	$aContractData['MrqTermsId3']['Value']				= SecureInput($aPostData['MrqTermsId3']);
//	$aContractData['MrqTermsId3']['Mandatory']			= 0;
//	$aContractData['MrqTermsId3']['Name']				= "MRQ Terms";
//	$aContractData['OwnerBrokerTermsId']['Value']		= SecureInput($aPostData['OwnerBrokerTermsId']);
//	$aContractData['OwnerBrokerTermsId']['Mandatory']	= 1;
//	$aContractData['OwnerBrokerTermsId']['Name']		= "My Terms";
	$aContractData['ActFreeboard']['Value']				= SecureInput($aPostData['ActFreeboard']);
	$aContractData['ActFreeboard']['Mandatory']			= 1;
	$aContractData['ActFreeboard']['Name']				= "Actual Freeboard";
	$aContractData['ActSpeed']['Value']					= SecureInput($aPostData['ActSpeed']);
	$aContractData['ActSpeed']['Mandatory']				= 1;
	$aContractData['ActSpeed']['Name']					= "Add actual speed";
	$aContractData['NatCaptain']['Value']				= SecureInput($aPostData['NatCaptain']);
	$aContractData['NatCaptain']['Mandatory']			= 0;
	$aContractData['NatCaptain']['Name']				= "Add nationality captain";
	$aContractData['NatOfficers']['Value']				= SecureInput($aPostData['NatOfficers']);
	$aContractData['NatOfficers']['Mandatory']			= 0;
	$aContractData['NatOfficers']['Name']				= "Add nationality officers";
	$aContractData['NatCrew']['Value']					= SecureInput($aPostData['NatCrew']);
	$aContractData['NatCrew']['Mandatory']				= 0;
	$aContractData['NatCrew']['Name']					= "Add nationality crew";
	$aContractData['Bmp4YesNo']['Value']				= SecureInput($aPostData['Bmp4YesNo']);
	$aContractData['Bmp4YesNo']['Mandatory']			= 1;
	$aContractData['Bmp4YesNo']['Name']					= "BMP 4 Yes / No";
	$aContractData['FaYesNo']['Value']					= SecureInput($aPostData['FaYesNo']);
	$aContractData['FaYesNo']['Mandatory']				= 1;
	$aContractData['FaYesNo']['Name']					= "Fire arms Yes / No";
	$aContractData['ActInformation']['Value']			= SecureInput($aPostData['ActInformation']);
	$aContractData['ActInformation']['Mandatory']		= 0;
	$aContractData['ActInformation']['Name']			= "Add Travel Data";

	$aContractData['Date120']['Value']					= SecureInput($aPostData['Date120']);
	$aContractData['Date120']['Mandatory']				= 0;
	$aContractData['Date120']['Name']					= "Approxe Date 120 hours";
	$aContractData['Time120']['Value']					= SecureInput($aPostData['Time120']);
	$aContractData['Time120']['Mandatory']				= 0;
	$aContractData['Time120']['Name']					= "Approxe Time 120 hours";
	$aContractData['Date96']['Value']					= SecureInput($aPostData['Date96']);
	$aContractData['Date96']['Mandatory']				= 0;
	$aContractData['Date96']['Name']					= "Approxe Date 96 hours";
	$aContractData['Time96']['Value']					= SecureInput($aPostData['Time96']);
	$aContractData['Time96']['Mandatory']				= 0;
	$aContractData['Time96']['Name']					= "Approxe Time 96 hours";
	$aContractData['Date72']['Value']					= SecureInput($aPostData['Date72']);
	$aContractData['Date72']['Mandatory']				= 0;
	$aContractData['Date72']['Name']					= "Approxe Date 72 hours";
	$aContractData['Time72']['Value']					= SecureInput($aPostData['Time72']);
	$aContractData['Time72']['Mandatory']				= 0;
	$aContractData['Time72']['Name']					= "Approxe Time 72 hours";
	$aContractData['Date48']['Value']					= SecureInput($aPostData['Date48']);
	$aContractData['Date48']['Mandatory']				= 0;
	$aContractData['Date48']['Name']					= "Approxe Date 48 hours";
	$aContractData['Time48']['Value']					= SecureInput($aPostData['Time48']);
	$aContractData['Time48']['Mandatory']				= 0;
	$aContractData['Time48']['Name']					= "Approxe Time 48 hours";
	$aContractData['Date24']['Value']					= SecureInput($aPostData['Date24']);
	$aContractData['Date24']['Mandatory']				= 0;
	$aContractData['Date24']['Name']					= "Approxe Date 24 hours";
	$aContractData['Time24']['Value']					= SecureInput($aPostData['Time24']);
	$aContractData['Time24']['Mandatory']				= 0;
	$aContractData['Time24']['Name']					= "Approxe Time 24 hours";

//	$aContractData['Atd4']['Value']						= SecureInput($aPostData['Atd4']);
//	$aContractData['Atd4']['Mandatory']					= 0;
//	$aContractData['Atd4']['Name']						= "Add Travel Data";
//	$aContractData['Atd5']['Value']						= SecureInput($aPostData['Atd5']);
//	$aContractData['Atd5']['Mandatory']					= 0;
//	$aContractData['Atd5']['Name']						= "Add Travel Data";
//	$aContractData['Atd6']['Value']						= SecureInput($aPostData['Atd6']);
//	$aContractData['Atd6']['Mandatory']					= 0;
//	$aContractData['Atd6']['Name']						= "Add Travel Data";
//	$aContractData['Atd7']['Value']						= SecureInput($aPostData['Atd7']);
//	$aContractData['Atd7']['Mandatory']					= 0;
//	$aContractData['Atd7']['Name']						= "Add Travel Data";
//	$aContractData['Atd8']['Value']						= SecureInput($aPostData['Atd8']);
//	$aContractData['Atd8']['Mandatory']					= 0;
//	$aContractData['Atd8']['Name']						= "Add Travel Data";
	$aContractData['contract_notice']['Value'] 			= SecureInput($aPostData['contract_notice']);
	$aContractData['contract_notice']['Mandatory'] 		= 0;
	$aContractData['contract_notice']['Name'] 			= "Notice";

	foreach ($aContractData AS $nKey => $aContractEntry)
	{
		//printf("nKey=(%s), aContractEntry=(%s)<br>\n", $nKey, print_r($aContractEntry, true));
		if ((($aContractEntry['Mandatory'] == 1) && ($aContractEntry['Value'] == "")) ||
			 (($nKey == "Region") && ($aContractEntry['Mandatory'] == 1) && ($aContractEntry['Value'] == "0")))
		{
			$aMsg['Err'] = "Missing: ".$aContractEntry['Name'];
			break;
		}
	} // foreach()

	$bFlagstateRegNeeded = FlagStateRegNeeded(SecureInput($aPostData['FlagId']));
	//printf("bFlagstateRegNeeded=(%d)<br>\n", $bFlagstateRegNeeded);

	if ($aPostData['PmscId'] != "")
	{
		foreach ($aPostData['PmscId'] AS $nPdKey => $aPmscEntry)
		{
			$sBoardingEta	= SecureInput($aPostData['BoardingEta'][$nPdKey]);
			$sBoardingTime	= SecureInput($aPostData['BoardingTime'][$nPdKey]);
			$sDropOffEta	= SecureInput($aPostData['DropOffEta'][$nPdKey]);
			$sDropOffTime	= SecureInput($aPostData['DropOffTime'][$nPdKey]);
			$sPmscDbId		= SecureInput($aPostData['PmscDbId'][$nPdKey]);
			$sPmscId		= SecureInput($aPostData['PmscId'][$nPdKey]);

			//protoc("sPmscDbId", $sPmscDbId);
			//protoc("nPdKey", $nPdKey);

			strpos((string) $sBoardingTime, '.') == 2 ? $sBoardingTime[2] = ':' : '';
			strpos((string) $sDropOffTime, '.')  == 2 ? $sDropOffTime[2]  = ':' : '';

			if ($sBoardingEta == "")
			{
				$aMsg['Err'] = "Missing: Boarding ETA";
				break;
			}

			if ($sBoardingTime == "")
			{
				$aMsg['Err'] = "Missing: Boarding Time";
				break;
			}

			if ($sDropOffEta == "")
			{
				$aMsg['Err'] = "Missing: Drop Off ETA";
				break;
			}

			if ($sDropOffTime == "")
			{
				$aMsg['Err'] = "Missing: Drop Off Time";
				break;
			}

			if (IsValidDateTime($sBoardingEta, $sBoardingTime) == false)
			{
				$aMsg['Err'] = "Boarding Date (dd.mm.yyyy) / Time wrong (hh:mm)";
				break;
			}

			if (IsValidDateTime($sDropOffEta, $sDropOffTime) == false)
			{
				$aMsg['Err'] = "Drop Off Date (dd.mm.yyyy) / Time wrong (hh:mm)";
				break;
			}

			$sBoardingDate = str_replace('.', ' ', (string) $sBoardingEta);
			$sDropOffDate  = str_replace('.', ' ', (string) $sDropOffEta);
			$sTestBoarding = explode(' ', $sBoardingDate);
			$sTestDropOff  = explode(' ', $sDropOffDate);
			$BoardingDay    = $sTestBoarding[0];
			$BoardingMonth  = $sTestBoarding[1];
			$BoardingYear   = $sTestBoarding[2];
			$DropoffDay		= $sTestDropOff[0];
			$DropoffMonth	= $sTestDropOff[1];
			$DropoffYear	= $sTestDropOff[2];
			//printf("BoardingDay=(%s), BoardingMonth=(%s), BoardingYear=(%s)<br>\n", $BoardingDay, $BoardingMonth, $BoardingYear);
			//printf("DropoffDay=(%s), DropoffMonth=(%s), DropoffYear=(%s)<br>\n", $DropoffDay, $DropoffMonth, $DropoffYear);

			if ((strlen($BoardingDay) < 2) && ($BoardingDay < 10))
				$BoardingDay = "0".$BoardingDay;

			if ((strlen($DropoffDay) < 2) && ($DropoffDay < 10))
				$DropoffDay = "0".$DropoffDay;

			$sStart = $BoardingYear.$BoardingMonth.$BoardingDay;
			$sEnd = $DropoffYear.$DropoffMonth.$DropoffDay;
			//printf("sStart=(%s), sEnd=(%s)<br>\n", $sStart, $sEnd);

			if ($sEnd < $sStart)
			{
				$aMsg['Err'] = "Drop Off before Boarding!";
				break;
			}


//---
//- Boarding / Dropoff Time pruefen mit Beruecksichtung auf Zeitverschiebung
//---
			// $aGmtTimes = GetGmtTimeDiff($sPmscDbId, $nPdKey);
			//DebugArray($aGmtTimes, "aGmtTimes");
			// $aOnBoardTime = CalculateTimeDiff($sBoardingEta, $sBoardingTime, $sDropOffEta, $sDropOffTime, $aGmtTimes);
			$aOnBoardTime = CalculateTimeDiff($sBoardingEta, $sBoardingTime, $sDropOffEta, $sDropOffTime);
			//DebugArray($aOnBoardTime, "aOnBoardTime");

			if (($aOnBoardTime['Std'] < 0) ||
				($aOnBoardTime['Min'] < 0))
			{
				$aMsg['Err'] = "Note time shift. Going backward in time is not possible!";
				break;
			}
//			elseif ($aOnBoardTime['Std'] < 8)	// && ($aOnBoardTime['Min'] <= 0))
//			{
//				$aMsg['Err'] = "Note time shift. Onboard time less than 8 hours! (". $aOnBoardTime['Std'] .":". $aOnBoardTime['Min'] .")";
//				break;
//			}

			if ($bFlagstateRegNeeded == true)
			{
				$sUntil = "";
				$sSqlFlS = "	SELECT 		DATE_FORMAT(RegUntil, '%Y%m%d') 
								FROM 		FlagStateReg 
								WHERE 		ClientID = ". $sPmscId ." 
								ORDER BY 	RegUntil DESC
								LIMIT		1
							;";
				//ProtocN("Contracts: sSqlFlS", $sSqlFlS, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				$db 	= new db();
				$aDummy	= $db->GetSqlValue($sSqlFlS, $sUntil);
				unset($db);

				//printf("sUntil=(%s), sEnd=(%s)<br>\n", $sUntil, $sEnd);

				if (($sUntil != "") && ($sUntil < $sEnd))
					$aMsg['Warn'] = "Flagstate regulations apply. ". GetCompanyNameById($sPmscId) ." dropoff after flagstate regulation end.<br>\n";

				if ($sUntil == "")
					$aMsg['Warn'] .= "Flagstate regulations apply. ". GetCompanyNameById($sPmscId) ." does not comply!<br>\n";
			}
		} // foreach
	}
	else
		$aMsg['Err'] = "No PMSC selected!";

	if (SecureInput($aPostData['li']) != NEW_VOYAGE)
	{
		SecureInput($aPostData['NoticeChange'] == "1") 			? InsertContractLastAction($nContractId, "Contract Notice Changed") 	 			 : "";
//		SecureInput($aPostData['StatementChange'] == "1") 		? InsertContractLastAction($nContractId, "Contract Statement Changed")	 			 : "";
		SecureInput($aPostData['ViaPortApxChange'] == "1") 		? InsertContractLastAction($nContractId, "Via Port Aprrox. ETA Changed") 			 : "";
	}

	return $aMsg;
} // CheckContractData()


//---------------------------------------------------------------------------
//- Name		:	ConcludeContract										-
//- Descript	:	Contract annehmen										-
//- Args		:	(int)    $nCwdId		- Contract DB ID				-
//-					(string) $sWho			- User							-
//-					(int)	 $nPricingId	- Pricing (Proposal) ID			-
//-					(string) $sCoId			- Contract ID					-
//-					(string) $sRoleID		- Role ID						-
//-					(int)	 $nList			- Listen art					-
//- Ret-Values	:	(string) $sMsg			- Message bei Fehler			-
//- created		:	17.01.2013 - B. Fischer									-
//- change		:	29.04.2013 - B. Fischer									-
//-						- Wenn SO Concluded, werden alle anderen Contracte	-
//-							mit SameContr ID auf withdrawn gesetzt			-
//-							 SetzeContractsMitSameContrIdWithdrawn() eingeb.-
//-					 5.07.2013 - B. Fischer									-
//-						- $sProposalText zugefuegt							-
//-					13.08.2013 - B. Fischer									-
//-						- CopyPricingToInvoiceProvisional() eingebunden		-
//-								Pricing Daten -> Invoice, wenn PMSC + SO	-
//-								concluded haben								-
//-					18.10.2013 - B. Fischer									-
//-						- $sCoId, $sRoleID, $nList  zugefuegt				-
//-						- SendContractInfoMail() bei Prov.Invoice eingebund.-
//-					 9.12.2013 - B. Fischer									-
//-						- InsertContractLastAction beim Erzeugen der 		-
//-							Provisional Invoice 							-
//-					24.06.2014 - B. Fischer									-
//-						- Terms in Pricing aendern Terms im Contract, wenn	-
//-							unterschiedlich.  $sTermsAdd zugefuegt			-
//-					14.10.2014 - B. Fischer									-
//-						- InsertContractNotice() eingebunden				-
//-					20.11.2014 - B. Fischer									-
//-						- ContractInfoMail in SO eingebunden				-
//---------------------------------------------------------------------------

function ConcludeContract($nCwdId, $sWho, $nPricingId, $sCoId, $sRoleID, $nList)
{
	$sNoticeText = null;
 global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$nDefIdx 	= 1;												// Default Index
	$sMsg 	 	= "";												// Messagestring
	$sTermsAdd	= "";
	//protoc("ConcludeContract - sWho", $sWho, DEBUG_LOGFILE);

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");

	if ($sWho == "SO")
	{
		$sStateText		= "ConcludedBySo ";
		$sByText		= "BySo";
		$sProposalText	= ",ConcludeWithPricingID = ".$nPricingId;

		$aPricingTerms  = GetPricingTerms($nPricingId);
		//DebugArray($aPricingTerms, "ConcludeContract - aPricingTerms");

		$aContractTerms = GetUsedContractTerms($nCwdId);
		//DebugArray($aContractTerms, "ConcludeContract - aContractTerms");
		$sMsg = SendContractInfoMail('ContractInfo', $nCwdId, $sCoId, $sRoleID, $nList);

		if (($aPricingTerms[$nDefIdx]['TermsCondition'] != $aContractTerms[$nDefIdx]['UseCondition']) &&	// Terms geaendert?
			($aPricingTerms[$nDefIdx]['TermsChanged'] == "1"))
		{
			$sTermsAdd = "	, UseCondition	= ". $aPricingTerms[$nDefIdx]['TermsCondition'] ."
							, MrqTermsID1	= ". $aPricingTerms[$nDefIdx]['TermsId1'] ."
							, MrqTermsID2	= ". $aPricingTerms[$nDefIdx]['TermsId2'] ."
							, MrqTermsID3	= ". $aPricingTerms[$nDefIdx]['TermsId3'] ."
						";
		}
	}
	elseif ($sWho == "PMSC")
	{
		$sStateText 	= "ConcludedByPmsc ";
		$sByText		= "ByPmsc";
		$sProposalText	= "";

		$nInvoiceId = CopyPricingToInvoiceProvisional($nPricingId);
		//ProtocN("Contracts: nInvoiceId", $nInvoiceId, false, __FUNCTION__, __LINE__, "test.log");

		if ($nInvoiceId == 0)
			$sMsg = "Error create Invoice Preliminary";
		else
		{
			InvoicePrint(true, true, $nInvoiceId, $nCwdId, 0, CLIENT_REEDER);
			$sMsg = SendContractInfoMail('ProvisionalInvoice', $nCwdId, $sCoId, $sRoleID, $nList);
			InsertContractLastAction($nCwdId, "New Preliminary Invoice.");
		}
	}
	else
		return "No User defined by saving conclude state!";

	if ($sMsg == "")
	{

		$sSqlContract = "	UPDATE 	Contracts 
							SET		". $sStateText ."	= CURRENT_TIMESTAMP,
									". $sByText ."		= '". $_SESSION['whoiswho'] ."'
									". $sProposalText ."
									". $sTermsAdd ."
							WHERE	ID = ". $nCwdId ."
						;";

		//ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSqlContract);
			unset($db);

			if ($aDbResult == false)
			{
				ProtocN("Contracts: Problems occurred when saving", $sSqlContract, false, __FUNCTION__, __LINE__, "Err.log");
				$sMsg .= "Contracts: Problems occurred when saving <br>";
			}

			if ($sWho == "SO")										// Wenn Shipowner Contracted
				SetzeContractsMitSameContrIdWithdrawn($nCwdId);		// alle anderen Contracts zurueckziehen
		}
		else
			ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	}

	if ($sMsg == "")
	{
		if ($sWho == "SO")
			$sNoticeText = "Concluded by ". $_SESSION['whoiswho'] .".";
		elseif ($sWho == "PMSC")
			$sNoticeText = "Concluded by ". $_SESSION['whoiswho'] .".";

		InsertContractNotice($nCwdId, $sNoticeText);
	}

	return $sMsg;
} // ConcludeContract()


//---------------------------------------------------------------------------
//- Name		:	ContractCancelation										-
//- Descript	:	Contract Cancelation Ablauf								-
//- Args		:	(array)  $aPmscPortData		- PMSC Daten				-
//-					(array)	 $aContractData		- Contract Daten			-
//- Ret-Values	:	keine (void)											-
//- created		:	29.10.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ContractCancelation($aContractData, $aPmscPortData, $nMenuId, $nList, $nContractRefId, $sCoId)
{
	$sAcceptCostYesNo = null;
 $sAcceptCostYesChecked = null;
 $sAcceptCostNoChecked = null;
 global $nPostCurrency; 

	$nDefIdx				= 1;
	$nAnzTabs				= 10;
	$sCausePmscYesChecked	= "";
	$sCausePmscNoChecked	= "";

	isset($_POST['CausePmscYesNo'])	&& $_POST['CausePmscYesNo'] != "" ? $sCausePmscYesNo	= SecureInput($_POST['CausePmscYesNo'])	: $sCausePmscYesNo = "";

	DebugArray($aContractData, "aContractData");					// Debug Ausgabe

	$aPricingData = GetPricingDetails($aContractData[$nDefIdx]['ID'], $aContractData[$nDefIdx]['ConcludeWithPricingID']);
	DebugArray($aPricingData, "aPricingData");						// Debug Ausgabe

	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "CancelBlock");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");
	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Cancelation", "ohne_rahmen text_titel", "text-align:left;", $nAnzTabs);	// Label Cancelation
	HtmlTrClose();													// TR Schliessen

	$nMobiliSum = $aPricingData[$nDefIdx]['MobiliSum'];				// Mobilisation Kosten
	$nTeamSum 	= $aPricingData[$nDefIdx]['SecTeamSum'];			// Security Team Kosten
	$nGesKosten	= $nMobiliSum + $nTeamSum;							// Gesamt Kosten
	//printf("nMobiliSum=(%s), nTeamSum=(%s), nGesKosten=(%s)<br>\n", $nMobiliSum, $nTeamSum, $nGesKosten);


//---
//- Zeit bis Embarkation ermitteln / anzeigen
//---
	$aCancelTimeDiff = CalculateTimeDiff($aPmscPortData[$nDefIdx]['BoardingEta'], $aPmscPortData[$nDefIdx]['BoardingTime'], date('d.m.Y'), date('H:i'));
	$nStd = abs($aCancelTimeDiff['Std']);							// Stunden
	$nMin = abs($aCancelTimeDiff['Min']);							// Minuten
	//printf("aCancelTimeDiff['Std']=(%s), aCancelTimeDiff['Min']=(%s), nStd=(%s)<br><br>\n", $aCancelTimeDiff['Std'], $aCancelTimeDiff['Min'], $nStd);

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Time until embarkation:", "ohne_rahmen text_norm", "text-align:left;", 2);
	HtmlMakeLabel(sprintf("%02d", $nStd).":".sprintf("%02d", $nMin), "ohne_rahmen text_norm", "text-align:left;", 1);	// Label Cancelation
	HtmlLeerTd(($nAnzTabs - 3), "ohne_rahmen");						// Leere Tabs
	HtmlTrClose();													// TR Schliessen

	$nStd += ($nMin / 60);											// Std + Min addieren
//$nStd = 40;

//---
//- Kosten ermitteln / anzeigen
//---
	HtmlTrOpen();													// TR Oeffnen

	if ($nStd > 72)													// Ohne Kosten, weil > 72 Std
	{
		//protoc("kostenlos weil Std > 72. Std", $nStd);
		HtmlMakeLabel("without cost", "ohne_rahmen text_norm", "text-align:left;", 2);
	}
	elseif (($nStd > 48) && ($nStd <= 72))							// 10%, weil > 48 und <= 72 Std
	{
		//protoc("10% Kosten weil Std < 72 aber > 48. Std", $nStd);
		$nKosten = myNumberFormat(sprintf("%1.2f", ($nGesKosten / 100) * 10), $nPostCurrency);
		HtmlMakeLabel("cancelation cost USD:", "ohne_rahmen text_norm", "text-align:left;", 2);
		HtmlMakeLabel($nKosten, "ohne_rahmen text_norm", "text-align:left;", 1);
	}
	elseif (($nStd > 24) && ($nStd <= 48))							// 30%, weil > 24 und <= 48 Std
	{
		//protoc("30% Kosten weil Std < 72 aber > 48. Std", $nStd);
		$nKosten = myNumberFormat(sprintf("%1.2f", ($nGesKosten / 100) * 30), $nPostCurrency);
		HtmlMakeLabel("cancelation cost USD:", "ohne_rahmen text_norm", "text-align:left;", 2);
		HtmlMakeLabel($nKosten, "ohne_rahmen text_norm", "text-align:left;", 1);
			}
	elseif ($nStd <= 24)											// 50%, weil <= 24 Std
	{
		//protoc("50% Kosten weil Std < 72 aber > 48. Std", $nStd);
		$nKosten = myNumberFormat(sprintf("%1.2f", ($nGesKosten / 100) * 50), $nPostCurrency);
		HtmlMakeLabel("cancelation cost USD:", "ohne_rahmen text_norm", "text-align:left;", 2);
		HtmlMakeLabel($nKosten, "ohne_rahmen text_norm", "text-align:left;", 1);
	}

	HtmlLeerTd(($nAnzTabs - 3), "ohne_rahmen");						// Leere Tabs
	HtmlTrClose();													// TR Schliessen

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 10);					// Leerzeile


//---
//- Abfragen
//---
	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Do you cancel due to delay of more than 24 hour caused by PMSC?", "ohne_rahmen text_norm", "text-align:left;", 3);
	$sCausePmscYesNo == 'Yes'	? $sCausePmscYesChecked = " checked='checked' " : ""; 
	$sCausePmscYesNo == 'No'	? $sCausePmscNoChecked = " checked='checked' "	: "";
	HtmlMakeInputField("CausePmscYesNo", "radio", "ohne_rahmen text_norm", "Yes", false, "", $sCausePmscYesChecked, "onchange=\"javascript:ContractCancelYesNo(this, '". $nMenuId ."', '". $nList ."', '". $sCoId ."');\"", 1, "class='ohne_rahmen text_norm'");
	HtmlMakeInputField("CausePmscYesNo", "radio", "ohne_rahmen text_norm", "No",  false, "", $sCausePmscNoChecked, "onchange=\"javascript:ContractCancelYesNo(this, '". $nMenuId ."', '". $nList ."', '". $sCoId ."');\"", 1, "class='ohne_rahmen text_norm'");
	HtmlLeerTd(($nAnzTabs - 5), "ohne_rahmen");						// Leere Tabs
	HtmlTrClose();													// TR Schliessen

	if ($sCausePmscYesChecked != "")
	{
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Do you accept these cost?", "ohne_rahmen text_norm", "text-align:left;", 3);
	$sAcceptCostYesNo == 'Yes'	? $sAcceptCostYesChecked = " checked='checked' " : ""; 
	$sAcceptCostYesNo == 'No'	? $sAcceptCostNoChecked = " checked='checked' "	: "";
	HtmlMakeInputField("AcceptCostYesNo", "radio", "ohne_rahmen text_norm", "Yes", false, "", $sAcceptCostYesChecked, "onchange=\"javascript:ContractCancelYesNo(this, '". $nMenuId ."', '". $nList ."', '". $sCoId ."');\"", 1, "class='ohne_rahmen text_norm'");
	HtmlMakeInputField("AcceptCostYesNo", "radio", "ohne_rahmen text_norm", "No",  false, "", $sAcceptCostNoChecked, "onchange=\"javascript:ContractCancelYesNo(this, '". $nMenuId ."', '". $nList ."', '". $sCoId ."');\"", 1, "class='ohne_rahmen text_norm'");
	HtmlLeerTd(($nAnzTabs - 5), "ohne_rahmen");						// Leere Tabs
		HtmlTrClose();												// TR Schliessen
	}

	HtmlSubTableEnd();
} // ContractCancelation()


//---------------------------------------------------------------------------
//- Name		:	ContractsSave											-
//- Descript	:	Speichern der erfassten Contract Daten					-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//-					(array)	 $aGetData		- GET Daten						-
//-					(array)	 $aUserData		- UserDaten						-
//- Ret-Values	:	(string) $sMsg			- Fehlermessage					-
//- created		:	30.11.2012 - B. Fischer									-
//- change		:	11.12.2012 - B. Fischer									-
//-						- $sVoyageEnd rausgenommen							-
//-						- $sBoardingEta zugefuegt							-
//-						- $sDropOffEta zugefuegt							-
//-					19.12.2012 - B. Fischer									-
//-						- MrqTermsId1, OwnerBrokerTermsId + PmscTermsId neu	-
//-						- ViaPort Eta + Etd speichern zugefuegt				-
//-						- Additional Travel Data  'Atd1 - 8' zugefuegt		-
//-					20.12.2012 - B. Fischer									-
//-						- Speichern der Dialogtexte eingebunden				-
//-					21.12.2012 - B. Fischer									-
//-						- Einlesen der Daten aus POST erfolgt im 			-
//-							CheckContractData(). Save liest die Daten dann	-
//-							aus $aContractData								-
//-						- $aContractData zugefuegt							-
//-						- CheckContractData() eingebunden					-
//-					27.12.2012 - B. Fischer									-
//-						- $nSCNo		zugefuegt							-
//-						- $aUserData	zugefuegt							-
//-						- GetLfdContractNoByCompanyId()	eingebunden			-
//-						- CreateContractID()			eingebunden			-
//-					14.01.2013 - B. Fischer									-
//-						- Atd1 in ActFreeboard geaendert					-
//-						- Atd2 in ActSpeed geaendert						-
//-						- Atd3 in ActInformation geaendert					-
//-					19.04.2013 - B. Fischer									-
//-						- Speichern der Contract Statements zugefuegt		-
//-					 3.06.2013 - B. Fischer									-
//-						- $sStateCaptStandByHours +$sStatePmscStandByHours	-
//-								zugefuegt									-
//-					 4.06.2013 - B. Fischer									-
//-						- $sStateCaptStandByDate + $sStateCaptStandByTime +	-
//-							 $sStatePmscStandByDate + $sStatePmscStandByTime-
//-								zugefuegt									-
//-						- $sStateCaptHours -> $sStateCaptOnBoardHours  +	-
//-							 $sStatePmscHours -> $sStatePmscOnBoardHours	-
//-								geaendert									-
//-					10.07.2013 - B. Fischer									-
//-						- InsertContractLastAction()	zugefuegt			-
//-					12.07.2013 - B. Fischer									-
//-						- $sDate72, $sTime72, $sDate48, $sTime48,			-
//-								$sDate24 + $sTime24 zugefuegt				-
//-					15.07.2013 - B. Fischer									-
//-						- $sSave24 zugefuegt								-
//-						- $sViaApxEta zugefuegt								-
//-					24.07.2013 - B. Fischer									-
//-						- StatementLockSo + StatementLockPmsc zugefuegt		-
//-					25.07.2013 - B. Fischer									-
//-						- SO + PMSC Standby + Board Zeiten berechnen		-
//-					13.11.2013 - B. Fischer									-
//-						- $sMrqTermsId2 + $sMrqTermsId3 zugefuegt			-
//-					14.11.2013 - B. Fischer									-
//-						- Contract Notice wird in eine eigene DB Table 		-
//-							ContractNotice geschrieben.						-
//-					26.11.2013 - B. Fischer									-
//-						- $sUseCondition zugefuegt. Eigene Terms fuer		-
//-							MRQ, Shipowner, Pmsc							-
//-					27.01.2014 - B. Fischer									-
//-						- Natiaonality Captain, Officers, Crew zugefuegt	-
//-						- $sBmp4YesNo zugefuegt								-
//-					17.02.2014 - B. Fischer									-
//-						- $sPuIClub, $sPuIFrom, $sPuIUntil zugefuegt		-
//-					17.03.2014 - B. Fischer									-
//-						- $sFaYesNo zugefuegt								-
//-					31.03.2014 - B. Fischer									-
//-						- $sDate120, $sTime120, $sDate95, $sTime96,			-
//-								zugefuegt									-
//-					19.08.2014 - B. Fischer									-
//-						- Charterer zugefuegt								-
//-					25.09.2014 - B. Fischer									-
//-						- $OperationsSo + sOperationsPmsc zugefuegt			-
//-					 6.10.2014 - B. Fischer									-
//-						- Contract Boarding Dropoff aendern zugefuegt		-
//---------------------------------------------------------------------------

function ContractsSave($aPostData, $aGetData, $aUserData)
{
	$aMsg = [];
 global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	global $aUseContract;											// Condition Array

	$aContractData	= [];										// Contract Daten array
	$nDeb 			= false;										// Debug
	$nDefIdx		= 1;											// default Index
	$sMsg 			= "";											// Messagestring

	$bUseStatements	= false;										// Statements deaktiviert


	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData);										// Debugausgabe des Arrays
	}

	//DebugArray($aPostData);										// Debugausgabe des Arrays


//---
//- Laufende Nr ermitteln
//---
	$nSCNo = GetLastSCNoFromContracts();							// letzte Same Contract No (SCNo) ermitteln
	$nSCNo++;														// Eine Nr erhoehen

	$nLfdNr = GetLfdContractNoByCompanyId($_SESSION['compid']);		// Lfd Contract No dieses Contracterstellers

	if ($bSqlExecAUS == true)
		printf("nSCNo=(%s), nLfdNr=(%s)<br>\n", $nSCNo, $nLfdNr);


//---
//- Einlesen und ueberpruefen der POST Daten
//---
	$aCheckMsg = CheckContractData($aPostData, $aContractData);
	if ($aCheckMsg['Err'] != "")
	{
		$aMsg['Err'] = $aCheckMsg['Err'];
		return $aMsg;
	}
//	if (($aMsg['Err'] = CheckContractData($aPostData, $aContractData)) != "")

	$sRoleId				= $aContractData['RoleID']['Value'];
	$sPortOrigin			= $aContractData['PortOrigin']['Value'];
//	$sVoyageStart			= sqlPrepareDate($aContratData['VoyageStart']['Value']);
	$sPortDestination		= $aContractData['PortDestination']['Value'];
	$sCharterer				= $aContractData['Charterer']['Value'];
	$sOperationsSo			= MSSqlRealEscapeString($aContractData['OperationsSo']['Value']);
	$sOperationsPmsc		= MSSqlRealEscapeString($aContractData['OperationsPmsc']['Value']);
	//	$sVoyageEnd			= sqlPrepareDate($aContratData['PortDestination']['Value']);
	$sVesselInContract		= $aContractData['VesselInContract']['Value'];
	$sIMO					= $aContractData['IMO']['Value'];
	$sYearBuild				= $aContractData['YearBuild']['Value'];
	$sVesselType			= $aContractData['VesselType']['Value'];
	$sVesselLength			= $aContractData['VesselLength']['Value'];
	$sVesselWidth			= $aContractData['VesselWidth']['Value'];
	$sPuIClub				= $aContractData['PuIClub']['Value'];
	$sPuIFrom				= $aContractData['PuIFrom']['Value'];
	$sPuIUntil				= $aContractData['PuIUntil']['Value'];
	$sRegion				= $aContractData['Region']['Value'];
//	$sMrqTermsId1			= $aContractData['MrqTermsId1']['Value'];
//	$sMrqTermsId2			= $aContractData['MrqTermsId2']['Value'];
//	$sMrqTermsId3			= $aContractData['MrqTermsId3']['Value'];
//	$sOwnerBrokerTermsId	= $aContractData['OwnerBrokerTermsId']['Value'];
	$nActFreeboard			= $aContractData['ActFreeboard']['Value'];
	$sActSpeed				= $aContractData['ActSpeed']['Value'];
	$sNatCaptain			= $aContractData['NatCaptain']['Value'];
	$sNatOfficers			= $aContractData['NatOfficers']['Value'];
	$sNatCrew				= $aContractData['NatCrew']['Value'];
	$sBmp4YesNo				= $aContractData['Bmp4YesNo']['Value'];
	$sFaYesNo				= $aContractData['FaYesNo']['Value'];
	$sActInformation		= $aContractData['ActInformation']['Value'];
	$sDate120				= $aContractData['Date120']['Value'];
	$sTime120				= $aContractData['Time120']['Value'];
	$sDate96				= $aContractData['Date96']['Value'];
	$sTime96				= $aContractData['Time96']['Value'];
	$sDate72				= $aContractData['Date72']['Value'];
	$sTime72				= $aContractData['Time72']['Value'];
	$sDate48				= $aContractData['Date48']['Value'];
	$sTime48				= $aContractData['Time48']['Value'];
	$sDate24				= $aContractData['Date24']['Value'];
	$sTime24				= $aContractData['Time24']['Value'];
//	$sAtd4					= $aContractData['Atd4']['Value'];
//	$sAtd5					= $aContractData['Atd5']['Value'];
//	$sAtd6					= $aContractData['Atd6']['Value'];
//	$sAtd7					= $aContractData['Atd7']['Value'];
//	$sAtd8					= $aContractData['Atd8']['Value'];
	$sNoticeText 			= $aContractData['contract_notice']['Value'];

	$sBmp4YesNo == 'Yes' ? $sBmp4YesNo	= 1 : $sBmp4YesNo	= 0;
	$sFaYesNo 	== 'Yes' ? $sFaYesNo 	= 1 : $sFaYesNo 	= 0;


//---
//- Text (Kommunikation) aufbereiten
//---
if ($bUseStatements == true)
{
	if ((SecureInput($aPostData['StatementChange'] == "1")) &&
	 	(isset($_POST['li']) && $_POST['li'] == CONCLUDED_CONTRACTS))
	 	$sNoticeText.="Statements actual time on board changed";
}
else
{
	$sStatementLockSo = "";
	$sStatementLockPmsc = "";
}

	$sNoticeText = ltrim($sNoticeText);
	$sNoticeText = ConvertStr($sNoticeText);

	if ($sNoticeText != "")											// Wenn neuer Text vorhanden
	{
		$sNoticeText = $sNoticeText . "\n\n";
		$sMe		 = $_SESSION['whoiswho'];
		$sNoticeText = date('d.m.Y H:i:s') . " - ". $sMe .": ".$sNoticeText;
	}


//---
//- Fuer jeden PMSC einen einzelnen Contract
//---
	foreach ($aPostData['PmscId'] AS $nPdKey => $aPmscEntry)
	{
		$nLfdNr++;
		$sContractID = CreateContractID($sIMO, $sRoleId, $aUserData[$nDefIdx]['ClientLfdNr'], $nLfdNr);

		if ($bSqlExecAUS == true)
			printf("sContractID=(%s)<br>\n", $sContractID);


//---
//- Daten aus POST uebernehmen
//---
		$sPmscName		= SecureInput($aPostData['PmscName'][$nPdKey]);
		$sBoardingPoint	= SecureInput($aPostData['BoardingPoint'][$nPdKey]);
		$sBoardingEta	= SecureInput($aPostData['BoardingEta'][$nPdKey]);
		$sBoardingTime	= SecureInput($aPostData['BoardingTime'][$nPdKey]);
		$sDropOffPoint	= SecureInput($aPostData['DropOffPoint'][$nPdKey]);
		$sDropOffEta	= SecureInput($aPostData['DropOffEta'][$nPdKey]);
		$sDropOffTime	= SecureInput($aPostData['DropOffTime'][$nPdKey]);
		$sUseCondition	= SecureInput($aPostData['UseCondition'][$nPdKey]);
		//$sPmscText		= SecureInput($aPostData['PmscText'][$nPdKey]);
		$sPmscId		= SecureInput($aPostData['PmscId'][$nPdKey]);
		$sPmscDbId		= SecureInput($aPostData['PmscDbId'][$nPdKey]);

		//$aTerms = GetTermsByCompanyId($sPmscId);

		strpos((string) $sBoardingTime, '.') == 2 ? $sBoardingTime[2] = ':' : '';
		strpos((string) $sDropOffTime, '.')  == 2 ? $sDropOffTime[2]  = ':' : '';
		strpos((string) $sTime72, '.')  == 2 ? $sTime72[2]  = ':' : '';
		strpos((string) $sTime48, '.')  == 2 ? $sTime48[2]  = ':' : '';
		strpos((string) $sTime24, '.')  == 2 ? $sTime24[2]  = ':' : '';


//---
//- Terms festlegen
//---
		$sMrqTermsId1 = 0;
		$sMrqTermsId2 = 0;
		$sMrqTermsId3 = 0;
		if (SecureInput($aPostData['cDbId']) != "")
			$nContractRefId = SecureInput($aPostData['cDbId']);
		else
			$nContractRefId = 0;

		$nTermCompany = GetTermCompany($aUseContract, $sUseCondition, $aPostData, $nPdKey, $nContractRefId);	// Company Terms ermitteln
		//$aTerms = GetTermsByCompanyId($nTermCompany, 0);			// Terms ermitteln
		//DebugArray($aTerms, "aTerms 1");

		for ($nTermNr = 1; $nTermNr <= 3; $nTermNr++)
		{
			$aTerms = GetTermsByCompanyId($nTermCompany, $nTermNr);	// Terms ermitteln
			//DebugArray($aTerms, "aTerms 2");						// Debug Ausgabe

			if ((is_countable($aTerms) ? count($aTerms) : 0) > 0)									// Button anzeigen, wenn Term vorhanden 
			{
				if ($aTerms[$nDefIdx]['ButtonText'] != "")			// Nur wenn Button Text vorhanden
				{
					//protoc("ButtonText", $aTerms[$nDefIdx]['ButtonText']);
					$sTmpTerm = "sMrqTermsId".$nTermNr;				// Variable erzeugen
					//protoc("sTmpTerm", $sTmpTerm);
					${$sTmpTerm} = $aTerms[$nDefIdx]['ID'];			// Wert in Variable speichern
				}
			}
		} // for
//		protoc("sMrqTermsId1", $sMrqTermsId1);						// Debug Ausgabe
//		protoc("sMrqTermsId2", $sMrqTermsId2);						// Debug Ausgabe
//		protoc("sMrqTermsId3", $sMrqTermsId3);						// Debug Ausgabe


//---
//- Transaction Start
//---
		$sSqlContractStart = "BEGIN DISTRIBUTED TRANSACTION Contract;";

		if ($nDeb == true)
			ProtocN("Contracts: (Begin Transaction) sSqlContractStart", $sSqlContractStart, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSqlContractStart);
			unset($db);

			if ($aDbResult == false)
			{
				ProtocN("Contracts: Problems occurred when Execute", $sSqlContractStart, false, __FUNCTION__, __LINE__, "Err.log");
				$sMsg .= "Contracts: Problems occurred when Execute<br>";
			}
		}


		if (SecureInput($aPostData['cDbId']) != "")					// DB Id vorhanden = Update
		{
//---
//- Datensatz aendern
//---
			(($sDate24 != "") && ($sTime24 != "")) 				? $sSave24 = ", Save24 = CURRENT_TIMESTAMP" : $sSave24 = "";
if ($bUseStatements == true)
{
			SecureInput($aPostData['StatementLockSo'] == "1")	? $sStatementLockSo   = ", StatementsLockDateSo = CURRENT_TIMESTAMP , StatementsLockFromSo = ". $_SESSION['myid'] :  $sStatementLockSo = "";
			SecureInput($aPostData['StatementLockPmsc'] == "1")	? $sStatementLockPmsc = ", StatementsLockDatePmsc = CURRENT_TIMESTAMP , StatementsLockFromPmsc = ". $_SESSION['myid'] :  $sStatementLockPmsc = "";
}

			if ($sMsg == "")										// Wenn kein Fehler vorliegt
			{
				$nCDbId = $aPostData['cDbId'];
				$nContractId = $nCDbId;								// Contract Ref ID merken

				$sSqlContract = "	UPDATE 	Contracts 
									SET		IMO					=	". $sIMO ."
											, VesselName		=	'". $sVesselInContract ."'
											, PortOrigin		=	'". $sPortOrigin ."'
											, PortDestination	=	'". $sPortDestination ."'
											, Charterer			=	'". $sCharterer ."'
											, OperationsSo		=	'". $sOperationsSo ."'
											, OperationsPmsc	=	'". $sOperationsPmsc ."'
											, fk_pmsc			=	". $sPmscId	."
											, ActFreeboard		=	'". $nActFreeboard ."'
											, ActSpeed			=	'". $sActSpeed ."'
											, NatCaptain		=	'". $sNatCaptain ."'
											, NatOfficers		=	'". $sNatOfficers ."'
											, NatCrew			=	'". $sNatCrew ."'
											, Bmp4YesNo			=	". $sBmp4YesNo ."
											, FaYesNo			=	". $sFaYesNo ."
											, ActInformation	=	'". $sActInformation ."'
											, UseCondition		=	". $sUseCondition ."
											, MrqTermsId1		=	". $sMrqTermsId1 ."
											, MrqTermsId2		=	". $sMrqTermsId2 ."
											, MrqTermsId3		=	". $sMrqTermsId3 ."
											, DateTime120	 	=	". sqlPrepareDate($sDate120, $sTime120) ."
											, DateTime96	 	=	". sqlPrepareDate($sDate96, $sTime96) ."
											, DateTime72	 	=	". sqlPrepareDate($sDate72, $sTime72) ."
											, DateTime48	 	=	". sqlPrepareDate($sDate48, $sTime48) ."
											, DateTime24	 	=	". sqlPrepareDate($sDate24, $sTime24) ."
											". $sSave24 ."
											". $sStatementLockSo ."
											". $sStatementLockPmsc ."
											, UserID			=	". $_SESSION['myid'] ."
									WHERE	ID = ". $nCDbId ."
						;";

				if ($nDeb == true)
					ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($bSqlExecAUS == false)
				{
					$db 		= new db();
					$aDbResult	= $db->execute($sSqlContract);
					unset($db);

					if ($aDbResult == false)
					{
						ProtocN("Contracts: Problems occurred when saving", $sSqlContract, false, __FUNCTION__, __LINE__, "Err.log");
						$sMsg .= "Contracts: Problems occurred when saving <br>";
					}
				}
				else
					ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			}


//---
//- Contract Boarding Dropoff aendern
//---
			if ($sMsg == "")										// Wenn kein Fehler vorliegt
			{
				$sSqlBoardingDropOff = "	UPDATE	ContractBoardingDropoff
											SET		DropOffPoint  = '". $sDropOffPoint ."'
											WHERE	ContractRefID = ". $nCDbId ."
					;";

				if ($nDeb == true)
					ProtocN("Contracts: sSqlBoardingDropOff", $sSqlBoardingDropOff, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($bSqlExecAUS == false)
				{
					$db 		= new db();
					$aDbResult	= $db->execute($sSqlBoardingDropOff);
					unset($db);

					if ($aDbResult == false)
					{
						ProtocN("Contracts: Problems occurred when saving", $sSqlBoardingDropOff, false, __FUNCTION__, __LINE__, "Err.log");
						$sMsg .= "Contracts: Problems occurred when saving <br>";
					}
				}
				else
					ProtocN("Contracts: sSqlBoardingDropOff", $sSqlBoardingDropOff, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			}


//---
//- Contract Notice aendern
//---
			if ($sMsg == "")										// Wenn kein Fehler vorliegt
			{
				if ($sNoticeText != "")
				{
					$sSqlNotice = "INSERT INTO ContractNotice
													(
														ContractRefID
														, NoticeDate
														, NoticeUserID
														, NoticeText
													)
												VALUES
													(
														". $nCDbId ."
														, CURRENT_TIMESTAMP
														, ". $_SESSION['myid'] ."
														, '". $sNoticeText ."'
													)
								;";

					if ($nDeb == true)
						ProtocN("Contracts: sSqlNotice", $sSqlNotice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

					if ($bSqlExecAUS == false)
					{
						$db 		= new db();
						$aDbResult	= $db->execute($sSqlNotice);
						unset($db);

						if ($aDbResult == false)
						{
							ProtocN("Contracts: Problems occurred when saving", $sSqlNotice, false, __FUNCTION__, __LINE__, "Err.log");
							$sMsg .= "Contracts: Problems occurred when saving <br>";
						}
					}
					else
						ProtocN("Contracts: sSqlNotice", $sSqlNotice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				}
			}


//---
//- Contract Via Ports aendern
//---
			if ($sMsg == "")										// Wenn kein Fehler vorliegt
			{
				foreach ($aPostData['ViaPort'] AS $nViaKey => $aViaEntry)
				{
					$sViaPort	= SecureInput($aPostData['ViaPort'][$nViaKey]);
					$sViaEta	= sqlPrepareDate(SecureInput($aPostData['ViaPortEta'][$nViaKey]));
					$sViaEtd	= sqlPrepareDate(SecureInput($aPostData['ViaPortEtd'][$nViaKey]));
					//$sViaApxEta	= sqlPrepareDate(SecureInput($aPostData['ViaPortApxEta'][$nViaKey]));
					//printf("nViaKey=(%d), aViaEntry=(%s), Port=(%s)<br>\n", $nViaKey, print_r($aViaEntry, true), $aPostData['ViaPort'][$nViaKey]);

					$sSqlViaPorts = "	UPDATE 	ContractViaPorts
										SET		  Port	 = '". $sViaPort ."'
												, Eta	 = ". $sViaEta ."
												, Etd	 = ". $sViaEtd ."
										WHERE	ContractRefID = ". $nCDbId ."
												AND ViaLfdNr = ". $nViaKey ."
						;";

					if ($nDeb == true)
						ProtocN("Contracts: sSqlViaPorts", $sSqlViaPorts, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

					if ($bSqlExecAUS == false)
					{
						$db 		= new db();
						$aDbResult	= $db->execute($sSqlViaPorts);
						unset($db);

						if ($aDbResult == false)
						{
							ProtocN("Contracts: Problems occurred when saving", $sSqlViaPorts, false, __FUNCTION__, __LINE__, "Err.log");
							$sMsg .= "Contracts: Problems occurred when saving <br>";
						}
					}
					else
						ProtocN("Contracts: sSqlViaPorts", $sSqlViaPorts, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				} // foreach
			}

if ($bUseStatements == true)
{
//---
//- Contract Statements
//---
			$sSqlCheckStatements = "SELECT ID FROM ContractStatements WHERE ContractRefID = ". $nCDbId .";";

			if ($nDeb == true)
				ProtocN("Contracts: sSqlCheckStatements", $sSqlCheckStatements, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

			$db  				= new db();
			$aCheckStatements	= $db->GetDBAssoc($sSqlCheckStatements);
			unset($db);

			if ($sMsg == "")										// Wenn kein Fehler vorliegt
			{
				foreach ($aPostData['StateCaptBoardPort'] AS $nStateKey => $aStateEntry)
				{
					$sStateCaptStandByDate	= SecureInput($aPostData['StateCaptStandByDate'][$nStateKey]);
					$sStateCaptStandByTime	= SecureInput($aPostData['StateCaptStandByTime'][$nStateKey]);
					$sStateCaptBoardPort	= SecureInput($aPostData['StateCaptBoardPort'][$nStateKey]);
					$sStateCaptBoardDate	= SecureInput($aPostData['StateCaptBoardDate'][$nStateKey]);
					$sStateCaptBoardTime	= SecureInput($aPostData['StateCaptBoardTime'][$nStateKey]);
					$sStateCaptLeavePort	= SecureInput($aPostData['StateCaptLeavePort'][$nStateKey]);
					$sStateCaptLeaveDate	= SecureInput($aPostData['StateCaptLeaveDate'][$nStateKey]);
					$sStateCaptLeaveTime	= SecureInput($aPostData['StateCaptLeaveTime'][$nStateKey]);

					if (($sStateCaptStandByDate != "")	&&
						(($sStateCaptStandByTime != "")	&& ($sStateCaptStandByTime != "00:00"))	&&
						($sStateCaptBoardDate != "")	&&
						(($sStateCaptBoardTime != "")	&& ($sStateCaptBoardTime != "00:00")))
					{
						$aCaptStandby = CalculateTimeDiff($sStateCaptStandByDate, $sStateCaptStandByTime, $sStateCaptBoardDate, $sStateCaptBoardTime);
						$sStateCaptStandByHours	= $aCaptStandby['Std'].":".$aCaptStandby['Min'];
					}
					else
						$sStateCaptStandByHours	= "";

					if (($sStateCaptBoardDate != "")	&&
						(($sStateCaptBoardTime != "")	&& ($sStateCaptBoardTime != "00:00")) &&
						($sStateCaptLeaveDate != "")	&&
						(($sStateCaptLeaveTime != "") 	&& ($sStateCaptLeaveTime != "00:00")))
					{
						//printf("sStateCaptBoardDate=(%s), sStateCaptBoardTime=(%s), sStateCaptLeaveDate=(%s), sStateCaptLeaveTime=(%s)<br>\n", $sStateCaptBoardDate, $sStateCaptBoardTime, $sStateCaptLeaveDate, $sStateCaptLeaveTime);
						$aCaptOnBoard = CalculateTimeDiff($sStateCaptBoardDate, $sStateCaptBoardTime, $sStateCaptLeaveDate, $sStateCaptLeaveTime);
						$sStateCaptOnBoardHours	= $aCaptOnBoard['Std'].":".$aCaptOnBoard['Min'];
					}
					else
						$sStateCaptOnBoardHours = "";

//					$sStateCaptStandByHours	= SecureInput($aPostData['StateCaptStandByHours'][$nStateKey]);
//					$sStateCaptOnBoardHours	= SecureInput($aPostData['StateCaptOnBoardHours'][$nStateKey]);

					$sStatePmscStandByDate	= SecureInput($aPostData['StatePmscStandByDate'][$nStateKey]);
					$sStatePmscStandByTime	= SecureInput($aPostData['StatePmscStandByTime'][$nStateKey]);
					$sStatePmscBoardPort	= SecureInput($aPostData['StateCaptBoardPort'][$nStateKey]);
					$sStatePmscBoardDate	= SecureInput($aPostData['StatePmscBoardDate'][$nStateKey]);
					$sStatePmscBoardTime	= SecureInput($aPostData['StatePmscBoardTime'][$nStateKey]);
					$sStatePmscLeavePort	= SecureInput($aPostData['StateCaptLeavePort'][$nStateKey]);
					$sStatePmscLeaveDate	= SecureInput($aPostData['StatePmscLeaveDate'][$nStateKey]);
					$sStatePmscLeaveTime	= SecureInput($aPostData['StatePmscLeaveTime'][$nStateKey]);

					if (($sStatePmscStandByDate != "")	&&
						(($sStatePmscStandByTime != "")	&& ($sStatePmscStandByTime != "00:00"))	&&
						($sStatePmscBoardDate != "")	&&
						(($sStatePmscBoardTime != "")	&& ($sStatePmscBoardTime != "00:00")))
					{
						$aPmscStandby = CalculateTimeDiff($sStatePmscStandByDate, $sStatePmscStandByTime, $sStatePmscBoardDate, $sStatePmscBoardTime);
						$sStatePmscStandByHours	= $aPmscStandby['Std'].":".$aPmscStandby['Min'];
					}
					else
						$sStatePmscStandByHours	= "";

					if (($sStatePmscBoardDate != "")	&&
						(($sStatePmscBoardTime != "")	&& ($sStatePmscBoardTime != "00:00"))	&&
						($sStatePmscLeaveDate != "")	&&
						(($sStatePmscLeaveTime != "")	&& ($sStatePmscLeaveTime != "00:00")))
					{
						$aPmscOnBoard = CalculateTimeDiff($sStatePmscBoardDate, $sStatePmscBoardTime, $sStatePmscLeaveDate, $sStatePmscLeaveTime);
						$sStatePmscOnBoardHours	= $aPmscOnBoard['Std'].":".$aPmscOnBoard['Min'];
					}
					else
						$sStatePmscOnBoardHours = "";

//					$sStatePmscStandByHours	= SecureInput($aPostData['StatePmscStandByHours'][$nStateKey]);
//					$sStatePmscOnBoardHours	= SecureInput($aPostData['StatePmscOnBoardHours'][$nStateKey]);

					if (in_assoc_array($nStateKey, $aCheckStatements, "ID") == true)	// update
					{
//---
//- Contract Statements aendern
//---
						$sSqlStatements = "	UPDATE 	ContractStatements
											SET		CaptStandByDateTime 	= ". sqlPrepareDate($sStateCaptStandByDate, $sStateCaptStandByTime) ."
													, CaptBoardPort	  		= '". $sStateCaptBoardPort ."'
													, CaptBoardDateTime 	= ". sqlPrepareDate($sStateCaptBoardDate, $sStateCaptBoardTime) ."
													, CaptLeavePort	  		= '". $sStateCaptLeavePort ."'
													, CaptLeaveDateTime 	= ". sqlPrepareDate($sStateCaptLeaveDate, $sStateCaptLeaveTime) ."
													, CaptStandByHours  	= '". $sStateCaptStandByHours ."'
													, CaptOnBoardHours		= '". $sStateCaptOnBoardHours ."'
													, PmscStandByDateTime 	= ". sqlPrepareDate($sStatePmscStandByDate, $sStatePmscStandByTime) ."
													, PmscBoardPort	  		= '". $sStatePmscBoardPort ."'
													, PmscBoardDateTime 	= ". sqlPrepareDate($sStatePmscBoardDate, $sStatePmscBoardTime) ."
													, PmscLeavePort	  		= '". $sStatePmscLeavePort ."'
													, PmscLeaveDateTime 	= ". sqlPrepareDate($sStatePmscLeaveDate, $sStatePmscLeaveTime) ."
													, PmscStandByHours  	= '". $sStatePmscStandByHours ."'
													, PmscOnBoardHours		= '". $sStatePmscOnBoardHours ."'
											WHERE	ContractRefID 	  		= ". $nCDbId ."
													AND ID 			  		= ". $nStateKey ."
							;";

						if ($nDeb == true)
							protoc("Contracts  - ContractsSave: UPDATE sSqlStatements", $sSqlStatements, DEBUG_LOGFILE);
					}
					else											// Insert
					{
//---
//- Contract Statements einfuegen
//---
						$sSqlStatements = "	INSERT INTO ContractStatements
														(
															ContractRefID
															, CaptStandByDateTime
															, CaptBoardPort
															, CaptBoardDateTime
															, CaptLeavePort
															, CaptLeaveDateTime
															, CaptStandByHours
															, CaptOnBoardHours
															, PmscStandByDateTime
															, PmscBoardPort
															, PmscBoardDateTime
															, PmscLeavePort
															, PmscLeaveDateTime
															, PmscStandByHours
															, PmscOnBoardHours
														)
													VALUES
														(
															". $nCDbId ."
															, ". sqlPrepareDate($sStateCaptStandByDate, $sStateCaptStandByTime) ."
															, '". $sStateCaptBoardPort ."'
															, ". sqlPrepareDate($sStateCaptBoardDate, $sStateCaptBoardTime) ."
															, '". $sStateCaptLeavePort ."'
															, ". sqlPrepareDate($sStateCaptLeaveDate, $sStateCaptLeaveTime) ."
															, '". $sStateCaptStandByHours ."'
															, '". $sStateCaptOnBoardHours ."'
															, ". sqlPrepareDate($sStatePmscStandByDate, $sStatePmscStandByTime) ."
															, '". $sStatePmscBoardPort ."'
															, ". sqlPrepareDate($sStatePmscBoardDate, $sStatePmscBoardTime) ."
															, '". $sStatePmscLeavePort ."'
															, ". sqlPrepareDate($sStatePmscLeaveDate, $sStatePmscLeaveTime) ."
															, '". $sStatePmscStandByHours ."'
															, '". $sStatePmscOnBoardHours ."'
														)	
							;";

						if ($nDeb == true)
							ProtocN("Contracts: sSqlStatements", $sSqlStatements, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
					}

					if ($bSqlExecAUS == false)
					{
						$db 		= new db();
						$aDbResult	= $db->execute($sSqlStatements);
						unset($db);

						if ($aDbResult == false)
						{
							ProtocN("Contracts: Problems occurred when saving", $sSqlStatements, false, __FUNCTION__, __LINE__, "Err.log");
							$sMsg .= "Contracts: Problems occurred when saving <br>";
						}
					}
					else
						ProtocN("Contracts: sSqlStatements", $sSqlStatements, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				} // foreach
			}
}
		}
		else														// Keine DB ID vorhanden - Insert
		{
//--- 
//- Neuen Contract anlegen
//---
			$sSave24Text				 = "";
			$sSave24Value				 = "";
			$sStatementLockSoText		 = "";
			$sStatementLockSoValue		 = "";
			$sStatementLockFromSoText	 = "";
			$sStatementLockFromSoValue	 = "";
			$sStatementLockPmscText		 = "";
			$sStatementLockPmscValue	 = "";
			$sStatementLockFromPmscText  = "";
			$sStatementLockFromPmscValue = "";

			$sOperationsPmsc = MSSqlRealEscapeString(GetOperationsByClientId($sPmscId));

			if (($sDate24 != "") && ($sTime24 != ""))
			{
				$sSave24Text  = ", Save24 ";
				$sSave24Value = ", CURRENT_TIMESTAMP ";
			}


if ($bUseStatements == true)
{
			if (SecureInput($aPostData['StatementLockSo'] == "1"))
			{
				$sStatementLockSoText		= ", StatementsLockDateSo ";
				$sStatementLockSoValue		= ", CURRENT_TIMESTAMP ";
				$sStatementLockFromSoText	= ", StatementsLockFromSo ";
				$sStatementLockFromSoValue	= ", ".$_SESSION['myid'];
			}

			if (SecureInput($aPostData['StatementLockPmsc'] == "1"))
			{
				$sStatementLockPmscText		 = ", StatementsLockDatePmsc ";
				$sStatementLockPmscValue	 = ", CURRENT_TIMESTAMP ";
				$sStatementLockFromPmscText	 = ", StatementsLockFromPmsc ";
				$sStatementLockFromPmscValue = ", ".$_SESSION['myid'];
			}
}

			if ($sMsg == "")										// Wenn kein Fehler vorliegt
			{
				$sSqlContract = "	INSERT INTO Contracts
											(
												ContractID
												, SCNo
												, IMO
												, VesselName
												, PortOrigin
												, PortDestination
												, Charterer
												, OperationsSo
												, OperationsPmsc
												, RegionID
												, CompanyID
												, fk_pmsc
												, PuIClub
												, PuIFrom
												, PuIUntil
												, ActFreeboard
												, ActSpeed
												, NatCaptain
												, NatOfficers
												, NatCrew
												, Bmp4YesNo
												, FaYesNo
												, ActInformation
												, UseCondition
												, DateTime120
												, DateTime96
												, DateTime72
												, DateTime48
												, DateTime24
												". $sSave24Text ."
												". $sStatementLockSoText ."
												". $sStatementLockFromSoText ."
												". $sStatementLockPmscText ."
												". $sStatementLockFromPmscText ."
												, UserID
												, DateCreate
												, Proposed
												, MrqTermsId1
												, MrqTermsId2
												, MrqTermsId3
											)
										VALUES
											(
												'". $sContractID ."'
												, '". $nSCNo ."'
												, ". $sIMO ."
												, '". $sVesselInContract ."'
												, '". $sPortOrigin ."'
												, '". $sPortDestination ."'
												, '". $sCharterer ."'
												, '". $sOperationsSo ."'
												, '". $sOperationsPmsc ."'
												, ". $sRegion ."
												, ". $_SESSION['compid'] ."
												, ". $sPmscId	."
												, '". $sPuIClub ."'
												, '". $sPuIFrom ."'
												, '". $sPuIUntil ."'
												, '". $nActFreeboard ."'
												, '". $sActSpeed ."'
												, '". $sNatCaptain ."'
												, '". $sNatOfficers ."'
												, '". $sNatCrew ."'
												, ". $sBmp4YesNo ."
												, ". $sFaYesNo ."
												, '". $sActInformation ."'
												, ". $sUseCondition ."
												, ". sqlPrepareDate($sDate120, $sTime120) ."
												, ". sqlPrepareDate($sDate96, $sTime96) ."
												, ". sqlPrepareDate($sDate72, $sTime72) ."
												, ". sqlPrepareDate($sDate48, $sTime48) ."
												, ". sqlPrepareDate($sDate24, $sTime24) ."
												". $sSave24Value ."
												". $sStatementLockSoValue ."
												". $sStatementLockFromSoValue ."
												". $sStatementLockPmscValue ."
												". $sStatementLockFromPmscValue ."
												, ". $_SESSION['myid'] ."
												, CURRENT_TIMESTAMP
												, CURRENT_TIMESTAMP
												, ". $sMrqTermsId1 ."
												, ". $sMrqTermsId2 ."
												, ". $sMrqTermsId3 ."
											)
					;";

				if ($nDeb == true)
					ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($bSqlExecAUS == false)
				{
					$db 			= new db();
					$aDbResult		= $db->execute($sSqlContract);
					$nNewContractID	= $db->insert_id();
					unset($db);

					if ($aDbResult == false)
					{
						ProtocN("Contracts: Problems occurred when saving", $sSqlContract, false, __FUNCTION__, __LINE__, "Err.log");
						$sMsg .= "Contracts: Problems occurred when saving <br>";
					}

					if ($nNewContractID == "")
					{
						ProtocN("Contracts: No Insert Id 'nNewContractID'", $nNewContractID, false, __FUNCTION__, __LINE__, "Err.log");
						$sMsg .= "Contracts: No Insert Id 'nNewContractID'<br>";
					}
					else
						$nContractId = $nNewContractID;
				}
				else
					ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			}


//---
//- Contract Notice anlegen
//---
			if ($sMsg == "")										// Wenn kein Fehler vorliegt
			{
				if ($sNoticeText != "")
				{
					$sSqlNotice = "INSERT INTO ContractNotice
													(
														ContractRefID
														, NoticeDate
														, NoticeUserID
														, NoticeText
													)
												VALUES
													(
														". $nNewContractID ."
														, CURRENT_TIMESTAMP
														, ". $_SESSION['myid'] ."
														, '". $sNoticeText ."'
													)
								;";

					if ($nDeb == true)
						ProtocN("Contracts: sSqlNotice", $sSqlNotice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

					if ($bSqlExecAUS == false)
					{
						$db 		= new db();
						$aDbResult	= $db->execute($sSqlNotice);
						unset($db);

						if ($aDbResult == false)
						{
							ProtocN("Contracts: Problems occurred when saving", $sSqlNotice, false, __FUNCTION__, __LINE__, "Err.log");
							$sMsg .= "Contracts: Problems occurred when saving <br>";
						}
					}
					else
						ProtocN("Contracts: sSqlNotice", $sSqlNotice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				}
			}


//---
//- Contract Boarding Dropoff anlegen
//---
			if ($sMsg == "")										// Wenn kein Fehler vorliegt
			{
				$sSqlBoardingDropOff = "INSERT INTO ContractBoardingDropoff
												(
													ContractRefID
													, PmscName
													, PmscPointsID
													, BoardingPoint
													, BoardingEta
													, DropOffPoint
													, DropOffEta
													, fk_pmsc
													, DropOffPointID
												)
											VALUES
												(
													". $nNewContractID ."
													, '". $sPmscName ."'
													, ". $sPmscDbId ."
													, '". $sBoardingPoint ."'
													, ". sqlPrepareDate($sBoardingEta, $sBoardingTime) ."
													, '". $sDropOffPoint ."'
													, ". sqlPrepareDate($sDropOffEta, $sDropOffTime) ."
													, ". $sPmscId	."
													, ". $nPdKey ."
												)
					;";

				if ($nDeb == true)
					ProtocN("Contracts: sSqlBoardingDropOff", $sSqlBoardingDropOff, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($bSqlExecAUS == false)
				{
					$db 		= new db();
					$aDbResult	= $db->execute($sSqlBoardingDropOff);
					unset($db);

					if ($aDbResult == false)
					{
						ProtocN("Contracts: Problems occurred when saving", $sSqlBoardingDropOff, false, __FUNCTION__, __LINE__, "Err.log");
						$sMsg .= "Contracts: Problems occurred when saving <br>";
					}
				}
				else
					ProtocN("Contracts: sSqlBoardingDropOff", $sSqlBoardingDropOff, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			}


//---
//- Contract Via Ports anlegen
//---
			if ($sMsg == "")										// Wenn kein Fehler vorliegt
			{
				foreach ($aPostData['ViaPort'] AS $nViaKey => $aViaEntry)
				{
					$sViaPort	= SecureInput($aPostData['ViaPort'][$nViaKey]);
					$sViaEta	= sqlPrepareDate(SecureInput($aPostData['ViaPortEta'][$nViaKey]));
					$sViaEtd	= sqlPrepareDate(SecureInput($aPostData['ViaPortEtd'][$nViaKey]));
					//$sViaApxEta	= sqlPrepareDate(SecureInput($aPostData['ViaPortApxEta'][$nViaKey]));

					if ($sViaPort == "")
						continue;
					//printf("nViaKey=(%d), aViaEntry=(%s), Port=(%s)<br>\n", $nViaKey, print_r($aViaEntry, true), $aPostData['ViaPort'][$nViaKey]);

					$sSqlViaPorts = "INSERT INTO ContractViaPorts
													(
														ContractRefID
														, ViaLfdNr
														, Port
														, Eta
														, Etd
													)
												VALUES
													(
														". $nNewContractID ."
														, ". $nViaKey ."
														, '". $sViaPort ."'
														, ". $sViaEta ."
														, ". $sViaEtd ."
													)
						;";

					if ($nDeb == true)
						ProtocN("Contracts: sSqlViaPorts", $sSqlViaPorts, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

					if ($bSqlExecAUS == false)
					{
						$db 		= new db();
						$aDbResult	= $db->execute($sSqlViaPorts);
						unset($db);

						if ($aDbResult == false)
						{
							ProtocN("Contracts: Problems occurred when saving", $sSqlViaPorts, false, __FUNCTION__, __LINE__, "Err.log");
							$sMsg .= "Contracts: Problems occurred when saving <br>";
						}
					}
					else
						ProtocN("Contracts: sSqlViaPorts", $sSqlViaPorts, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				} // foreach
			}

			InsertContractLastAction($nNewContractID, "Create New Contract");
		} // Ende neuen Contract anlegen


//---
//- Transaction Commit
//---
		if ($sMsg == "")											// Wenn kein Fehler vorliegt
		{
			$sSqlContractCommit = "COMMIT TRANSACTION Contracts;";

			if ($nDeb == true)
				ProtocN("Contracts: ContractsSave (Commit Transaction): sSqlContractCommit", $sSqlContractCommit, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

			if ($bSqlExecAUS == false)
			{
				$db 		= new db();
				$aDbResult	= $db->execute($sSqlContractCommit);
				unset($db);

				if ($aDbResult == false)
				{
					ProtocN("Contracts: Problems occurred when Execute", $sSqlContractCommit, false, __FUNCTION__, __LINE__, "Err.log");
					$sMsg .= "Contracts: Problems occurred when Execute<br>";
				}
			}
			else
				ProtocN("Contracts: sSqlContractCommit", $sSqlContractCommit, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		}
	} // foreach

	$aMsg['Err'] = $sMsg;
	$aMsg['CRefId'] = $nContractId;
	$aMsg['Warn'] = $aCheckMsg['Warn'];

	return $aMsg;
} // ContractsSave()


//---------------------------------------------------------------------------
//- Name		: 	CreateContractID										-
//- Descript	:	Erzeugen einer Contract ID								-
//-					Die ID setzt sich zusammen aus:							-
//-						- IMO ShipOwner Jahr Monat LfdNr					-
//- Args		:   (string)  $sIMO			- IMO							-
//-					(string)  $sRoleID		- Role							-
//-					(string)  $sClientLfdNr	- Client Lfd Nr					-
//- Ret-Values	:	(string)  $sContractID	- neue Contract ID				-
//- created		:	27.12.2011 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function CreateContractID($sIMO, $sRoleID, $sClientLfdNr, $nLfdContractNr)
{
	//printf("Contracts - CreateContract ID: sIMO=(%s), sRoleID=(%s), sClientLfdNr=(%s), nLfdContractNr=(%s)<br>\n", $sIMO, $sRoleID, $sClientLfdNr, $nLfdContractNr);
	$sJahr  = date('Y');
	$sMonat = date('m');

	//printf("Contracts - CreateContract ID: sJahr=(%s), sMonat=(%s), sLfdNr=(%s)<br>\n", $sJahr, $sMonat, $sLfdNr);
	$sContractId = $sIMO."/".$sRoleID.$sClientLfdNr."/".$sJahr.$sMonat."/".$nLfdContractNr;
	//printf("Contracts - CreateContract ID: sContractId=(%s)<br>\n", $sContractId);

	return $sContractId;
} // CreateContractID()


//---------------------------------------------------------------------------
//- Name		:	CreateSortOptions										-
//- Descript	:	Array mit Sortieroptionen fuer Assoc Array erzeugen		-
//- Args		:	(string) $sDbOrder		- Sortierfolge					-
//- Ret-Values	:	(array)	 $aSortOptions	- Sortieroptionen				-
//- created		:	25.10.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function CreateSortOptions($sDbOrder)
{
	$aSortOptions = [];
 switch ($sDbOrder)
	{
		case "TimeSheet":
			$aSortOptions[0]['name'] = 'TsDateGmt';					// Sortieren nach
			$aSortOptions[0]['sort'] = "ASC";						// Aufsteigend  
			$aSortOptions[0]['case'] = "TRUE"; 
			$aSortOptions[1]['name'] = 'TsTimeGmt';					// Sortieren nach
			$aSortOptions[1]['sort'] = "ASC";						// Aufsteigend  
			$aSortOptions[1]['case'] = "TRUE"; 
//			$aSortOptions[2]['name'] = 'BlDate_b';					// Sortieren nach
//			$aSortOptions[2]['sort'] = "DESC";						// Absteigend  
//			$aSortOptions[2]['case'] = "FALSE"; 
			break;
	} // switch

	return $aSortOptions;
} // CreateSortOptions()


//---------------------------------------------------------------------------
//- Name		:	DateFilter												-
//- Descript	:	Datumsfilter											-
//- Args		:	(int)    $nList			- Listenart						-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(int)	 $nCancelFilter	- Cancel Filter ID				-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(string) $sDateFrom		- Datum von						-
//-					(string) $sDateTo		- Datum bis						-
//- Ret-Values	:	keine (void)											-
//- created		:	19.06.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function DateFilter($nList, $nMenuID, $nCancelFilter, $nReederID, $sDateFrom, $sDateTo)
{
//---
//- From
//---
	HtmlMakeLabel("from boarding ETA", "ohne_rahmen text_norm", "text-align:right;", 1);
	HtmlMakeInputField("DateFrom", "text", "width_70px", $sDateFrom, false, "", "", "", 1, "class='ohne_rahmen' nowrap",
					"<a href=\"javascript:OpenKalender('DateFrom')\"><img src='images/calendar.png' border='0'></a>");


//---
//- To
//---
	HtmlMakeLabel("to boarding ETA", "ohne_rahmen text_norm", "text-align:right;", 1);
	HtmlMakeInputField("DateTo",   "text", "width_70px", $sDateTo,   false, "", "", "", 1, "class='ohne_rahmen' nowrap",
					"<a href=\"javascript:OpenKalender('DateTo')\"><img src='images/calendar.png' border='0'></a>");

	HtmlMakeInputField("SetFilter", "button", "button_border", "Show", true, "", "", "onclick=\"javascript:ShowFilter('". $nList ."', '". $nMenuID ."');\"", 1, "class='ohne_rahmen'");
} // DateFilter()


//---------------------------------------------------------------------------
//- Name		:	DeclineContract											-
//- Descript	:	Contract ablehnen										-
//- Args		:	(int)    $nCwdId	- Contract DB ID					-
//-					(string) $sWho		- User								-
//- Ret-Values	:	(string) $sMsg		- Message bei Fehler				-
//- created		:	17.01.2013 - B. Fischer									-
//- change		:	16.01.2014 - B. Fischer									-
//-						- Decline by PMSC erzeugt eMail -> MRQ (edit_intern)-
//---------------------------------------------------------------------------

function DeclineContract($nCwdId, $sWho)
{
	$sRoleID = null;
 $nList = null;
 global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$nDeb 		= false;											// Debug
	$sMsg 		= "";												// Messagestring
	$bSendMail	= false;											// Schalter fuer Mail versenden

	if ($sWho == "SO")
	{
		$sStateText = "DeclinedBySo ";
		$sByText	= "BySo";
	}
	elseif ($sWho == "PMSC")
	{
		$sStateText = "DeclinedByPmsc ";
		$sByText	= "ByPmsc";
		$bSendMail	= true;
	}
	else
		return "No User defined by saving decline state!";

	$sSqlContract = "	UPDATE 	Contracts 
						SET		". $sStateText ."	= CURRENT_TIMESTAMP,
								". $sByText ."		= '". $_SESSION['whoiswho'] ."'
						WHERE	ID = ". $nCwdId ."
					;";

	if ($nDeb == true)
		ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSqlContract);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("Contracts: Problems occurred when saving", $sSqlContract, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "Contracts: Problems occurred when saving <br>";
		}
	}
	else
		ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSendMail == true)
		$sMsg = SendContractInfoMail('Declined by PMSC', $nCwdId, $nCwdId, $sRoleID, $nList);

	return $sMsg;
} // DeclineContract()


//---------------------------------------------------------------------------
//- Name		:	GetContractData											-
//- Descript	:	Contract Daten aus DB lesen								-
//- Args		:	(string) $sRoleID		- Role							-
//-					(int)	 $nCompanyID	- Company ID					-
//-					(string) $sCoId			- Contract ID					-
//-					(int)	 $nCBDID		- Aktuelle DB ID				-
//-					(string) $sMode			- Modus							-
//-					(string) $sStep			- Blaetterfunktion				-
//-					(int)	 $nList			- Listenart						-
//- Ret-Values	:	(array)  $aContractData	- Contract Datenarray			-
//- created		:	 4.12.2012 - B. Fischer									-
//- change		:	13.12.2012 - B. Fischer									-
//-						- Zur Sicherheit sWhere String ueberpruefen, falls	-
//-							kein WHERE vorhanden ADD <-> WHERE tauschen		-
//-						- sRoleID zugefuegt (Ident des Users)				-
//-					14.01.2013 - B. Fischer									-
//-						- Atd1 in ActFreeboard geaendert					-
//-						- Atd2 in ActSpeed geaendert						-
//-						- Atd3 in ActInformation geaendert					-
//-						- Atd4 - 8 rausgenommen								-
//-					18.01.2013 - B. Fischer									-
//-						- DB Abfrage erweiterung um Withdrawn, Decline		-
//-							und Concluded									-
//-					 8.05.2013 - B. Fischer									-
//-						- UserName, CompanyName + DateCreate zugefuegt		-
//-					15.07.2013 - B. Fischer									-
//-						- DateTime24Close zugefuegt							-
//-					24.07.2013 - B. Fischer									-
//-						- StatementsLockFromSo, StatementsLockFromPmsc,		- 
//-							StatementsLockDateSo + StatementsLockDatePmsc	-
//-							zugefuegt										-
//-					 4.11.2013 - B. Fischer									-
//-						- WithdrawnTime, ConcludedByPmsc,					-
//-							ConcludedByPmscTime, ConcludedBySo,				-
//-							ConcludedBySoTime, DeclinedByPmsc,				-
//-							DeclinedByPmscTime, DeclinedBySo +				-
//-							DeclinedBySoTime zugefuegt						-
//-					13.11.2013 - B. Fischer									-
//-						- c.MrqTermsID zu c.MrqTermsID1 umbenannt			-
//-						- c.MrqTermsID2 + c.MrqTermsID3 hinzugefuegt		-
//-					14.11.2013 - B. Fischer									-
//-						- c.SaveText (Text History) entfernt				-
//-					26.11.2013 - B. Fischer									-
//-						- c.UseCondition mit aus DB lesen					-
//-					17.03.2014 - B. Fischer									-
//-						- c.FaYesNo mit aus DB lesen						-
//-					31.03.2014 - B. Fischer									-
//-						- c.DateTime96 + c.DateTime120 zugefuegt			-
//-					10.06.2014 - B. Fischer									-
//-						- Charterer zugefuegt								-
//-					25.09.2014 - B. Fischer									-
//-						- OperationsSo + OperationsPmsc zugefuegt			-
//---------------------------------------------------------------------------

function GetContractData($sRoleID, $nCompanyID, $sCoId, $nCDBID, $sMode, $sStep, $nList)
{
	$sAddWhere = null;
 $sAddSelect = null;
 $sOrder = "";

	switch ($sRoleID)
	{
		case CLIENT_PMSC:
			$sWhere = "WHERE fk_pmsc = ". $nCompanyID ." ";
			break;

		case CLIENT_REEDER:
		case \CLIENT_BROKER:
			$sWhere = "WHERE CompanyID = ". $nCompanyID ." ";
			break;

		default:
			$sWhere = "";
			break;
	} // switch

	if ($nList == CONTRACTED_VOYAGES)
	{
		$sAddWhere .= "	AND Proposed IS NOT NULL
						AND Completed IS NULL 
						AND Withdrawn IS NULL
						AND DeclinedBySo IS NULL
						AND DeclinedByPmsc IS NULL
						AND (ConcludedBySo IS NULL OR ConcludedByPmsc IS NULL)
					";
		$sOrder = "ORDER BY c.ID DESC";
	}
	elseif ($nList == CONCLUDED_CONTRACTS)
	{
		$sAddWhere .= "	AND ConcludedBySo IS NOT NULL
						AND ConcludedByPmsc IS NOT NULL
						OR Withdrawn IS NOT NULL
						OR DeclinedBySo IS NOT NULL
						OR DeclinedByPmsc IS NOT NULL
					  ";
		$sOrder = "ORDER BY c.ID DESC";
	}
	elseif ($nList == ACCEPTED_CONTRACTS)
	{
		$sAddWhere .= " AND Accepted IS NOT NULL ";
	}
	elseif ($nList == PROPOSED_CONTRACTS)
		$sAddWhere .= " WHERE Proposed IS NOT NULL AND Accepted IS NULL ";

	if ($sStep == "first")											// Auf den ersten Satz
	{
		$sAddSelect = "LIMIT 1";
		$sOrder = "ORDER BY c.ID ASC";
	}
	elseif ($sStep == "last")										// Auf den letzten Satz
	{
		$sAddSelect = "LIMIT 1";
		$sOrder = "ORDER BY c.ID DESC";
	}
	elseif ($sStep == "previous")									// Einen Satz zurueck
	{
		if ($nCDBID != "")
		{
			$sAddCompany = $nCompanyID > 0 ? "AND CompanyID = ". $nCompanyID ."" : "";
			$sSql = "SELECT ID FROM Contracts WHERE ID < ". $nCDBID ." ". $sAddCompany ." ". $sAddWhere ." ORDER BY ID DESC LIMIT 1;";
			//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			$db = new db();
			$aDummy = $db->execute($sSql);

			$sAddSelect = "LIMIT 1";

			if ($db->num_rows() > 0)								// einen Satz zurueck geht
			{
				//protoc("Previous geht", "");
				$sOrder = "ORDER BY c.ID DESC";
				$sAddWhere .= "AND c.ID < ". $nCDBID ."" ;
			}
			else													// Geht nicht, also auf den ersten
				$sOrder = "ORDER BY c.ID ASC";						//		also auf den ersten

			unset($db);
		}
	}
	elseif ($sStep == "next")										// Einen Satz weiter
	{
		if ($nCDBID != "")
		{
			$sAddCompany = $nCompanyID > 0 ? "AND CompanyID = ". $nCompanyID ."" : "";
			$sSql = "SELECT ID FROM Contracts WHERE ID > ". $nCDBID ." ". $sAddCompany ." ". $sAddWhere ." ORDER BY ID ASC LIMIT 1;";
			//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			$db = new db();
			$aDummy = $db->execute($sSql);

			if ($db->num_rows() > 0)								// Weiter geht
			{
				//protoc("Next geht", "");
				$sOrder = "ORDER BY c.ID ASC";
				$sAddWhere .= "AND c.ID > ". $nCDBID ."";
			}

			unset($db);
		}
	}
	elseif ($sCoId != "")
		$sAddWhere = "AND ContractID = '". $sCoId ."'";


//---
//- Zur Sicherheit WHERE String ueberpruefen
//---
	if (($sWhere == "") && ((substr_compare(ltrim($sAddWhere), 'AND', 0, 3) == 0) || (substr_compare(ltrim($sAddWhere), ' AND', 0, 4) == 0)))
		$sAddWhere = substr_replace($sAddWhere, "WHERE ", 0, 4);	


//---
//- Datensatz -> DB
//--
//	CASE	WHEN DATEDIFF(minute, c.Save24, CURRENT_TIMESTAMP) > 60  umgestellt zu TIMEDIFF (MySql), Wenn Sec dabei rauskommen, umstellen mit TIME_TO_SEC

	$sSql = "	SELECT		c.ID,
							c.ContractID,
							c.IMO,
							c.VesselName,
							c.PortOrigin,
							c.PortDestination,
							c.RegionID,
							c.CompanyID,
							c.Additionals,
							c.ActFreeboard,
							c.ActSpeed,
							c.PuIClub,
							c.NatCaptain,
							c.NatOfficers,
							c.NatCrew,
							c.Bmp4YesNo,
							c.FaYesNo,
							c.ActInformation,
							c.OwnerBrokerTermsID,
							c.UseCondition,
							c.MrqTermsID1,
							c.MrqTermsID2,
							c.MrqTermsID3,
							c.BySo,
							c.ConcludeWithPricingID,
							c.ByPmsc,
							c.Charterer,
							c.OperationsSo,
							c.OperationsPmsc,

							DATE_FORMAT(c.PuIFrom, '%d.%m.%Y')					AS	PuIFrom,
							DATE_FORMAT(c.PuIUntil, '%d.%m.%Y')					AS	PuIUntil,
							DATE_FORMAT(c.VoyageStart, '%d.%m.%Y')				AS	VoyageStart,
							DATE_FORMAT(c.VoyageEnd, '%d.%m.%Y')				AS	VoyageEnd,
							DATE_FORMAT(c.Proposed, '%d.%m.%Y')					AS	Proposed,
							DATE_FORMAT(c.Withdrawn, '%d.%m.%Y')				AS	Withdrawn,
							DATE_FORMAT(c.Withdrawn, '%H:%i:%s')				AS	WithdrawnTime,
							DATE_FORMAT(c.ConcludedByPmsc, '%d.%m.%Y')			AS	ConcludedByPmsc,
							DATE_FORMAT(c.ConcludedByPmsc, '%H:%i:%s')			AS	ConcludedByPmscTime,
							DATE_FORMAT(c.ConcludedBySo, '%d.%m.%Y')			AS	ConcludedBySo,
							DATE_FORMAT(c.ConcludedBySo, '%H:%i:%s')			AS	ConcludedBySoTime,
							DATE_FORMAT(c.DeclinedByPmsc, '%d.%m.%Y')			AS	DeclinedByPmsc,
							DATE_FORMAT(c.DeclinedByPmsc, '%H:%i:%s')			AS	DeclinedByPmscTime,
							DATE_FORMAT(c.DeclinedBySo, '%d.%m.%Y')				AS	DeclinedBySo,
							DATE_FORMAT(c.DeclinedBySo, '%H:%i:%s')				AS	DeclinedBySoTime,
							DATE_FORMAT(c.DateCreate, '%d.%m.%Y')				AS	DateCreate,
							DATE_FORMAT(c.DateTime120, '%d.%m.%Y')				AS	Date120,
							DATE_FORMAT(c.DateTime120, '%H:%i:%s')				AS	Time120,
							DATE_FORMAT(c.DateTime96, '%d.%m.%Y')				AS	Date96,
							DATE_FORMAT(c.DateTime96, '%H:%i:%s')				AS	Time96,
							DATE_FORMAT(c.DateTime72, '%d.%m.%Y')				AS	Date72,
							DATE_FORMAT(c.DateTime72, '%H:%i:%s')				AS	Time72,
							DATE_FORMAT(c.DateTime48, '%d.%m.%Y')				AS	Date48,
							DATE_FORMAT(c.DateTime48, '%H:%i:%s')				AS	Time48,
							DATE_FORMAT(c.DateTime24, '%d.%m.%Y')				AS	Date24,
							DATE_FORMAT(c.DateTime24, '%H:%i:%s')				AS	Time24,

							CASE	WHEN (TIME_TO_SEC(TIMEDIFF(CURRENT_TIMESTAMP, Save24)) / 60) > 60
									THEN 1 
									ELSE 0
									END											AS  DateTime24Close,
							lcl.Name											AS	CompanyName,
							lu.UserName											AS	UserName,
							lu.eMail											AS	UserMail,
							lu.Phone											AS	UserPhone,
							lv.year_of_building									AS	YearOfBuild,
							lv.length											AS	VesselLength,
							lv.width											AS	VesselWidth,
							lv.speed											AS	VesselSpeed,
							lv.fk_flag											AS	VesselFlag,
							lc.flag												AS	Flagge,
							lc.country											AS	FlagCountry,
							lst.ShipType										AS	VesselType,
							la.Name												AS	RegionName
				FROM		Contracts											AS	c
				LEFT JOIN	lov_vessels											AS	lv	ON	lv.IMO			= c.IMO
				LEFT JOIN	lov_ship_types										AS	lst	ON	lst.ID			= lv.fk_type
				LEFT JOIN	lov_areas											AS	la	ON	la.ID			= c.RegionID
				LEFT JOIN	client_vessels										AS	cv	ON	cv.fk_vessel	= lv.ID
				LEFT JOIN	lov_countries										AS	lc	ON	lc.ID			= lv.fk_flag
				LEFT JOIN	lov_clients											AS	lcl	ON	lcl.ID 			= c.CompanyID
				LEFT JOIN	lov_user											AS	lu	ON	lu.User_ID		= c.UserID
				". $sWhere ."
				". $sAddWhere ."
				". $sOrder ."
				". $sAddSelect ."
			;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aContractData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aContractData;
} // GetContractData()


//---------------------------------------------------------------------------
//- Name		:	GetLastSCNoFromContracts								-
//- Descript	:	Auslesen der letzten Same Contract No (SCNo) aus der	-
//-						Contracts (DB)										-
//- Args		:	keine (void)											-
//- Ret-Values	:	(int) $nSCNo	- letzte Same Contract No (SCNo)		-
//- created		:	27.12.2012 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetLastSCNoFromContracts()
{
	$nSCNo = 0;
	$sSql = "SELECT MAX(SCNo) FROM Contracts;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $nSCNo);
	unset($db);

	return $nSCNo;
} // GetLastSCNoFromContracts()


//---------------------------------------------------------------------------
//- Name		:	GetLfdContractNoByCompanyId								-
//- Descript	:	Ermitteln der Lfd Contract No diese Contracterstellers	-
//- Args		:	(int)   $nCompanyId		- Company ID					-
//- Ret-Values	:	(int) 	$nLfdNr			- Laufende Nr					-
//- created		:	27.12.2012 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetLfdContractNoByCompanyId($nCompanyId)
{
	$sContractId = "";
	$sSql = "	SELECT		c.ContractID
				FROM		Contracts AS c 
				WHERE		CompanyID = ". $nCompanyId ."
				ORDER BY	c.ID DESC 
				LIMIT		1
			;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $sContractId);
	unset($db);

	if ($sContractId == "")											// Wenn keine Contract ID vorhanden
		$nLfdNr = 0;												// Lfd Nr = 0
	else
	{
		$aContractId = preg_split('[/]', (string) $sContractId, 4, PREG_SPLIT_NO_EMPTY);
		//DebugArray($aContractId, "Contracts - GetLfdContractNoByCompanyId: aContractId");

		if ((is_countable($aContractId) ? count($aContractId) : 0) < 4)								// Contract ID unvollstaendig
			$nLfdNr = -1;											// Fehler
		else
			$nLfdNr = $aContractId[3];								// Lfd Nr uebernehmen
	}

	return $nLfdNr;													// und zurueckgeben
} // GetLfdContractNoByCompanyId()


//---------------------------------------------------------------------------
//- Name		:	GetListContracts										-
//- Descript	:	Daten fuer Contract Listen aus DB lesen					-
//- Args		:	(int)    $nList				- Listen Typ				-
//-					(string) $sRoleID			- Role ID					-
//-					(int)	 $nCompanyID		- Company ID				-
//-					(int)	 $nReederID			- Reeder ID					-
//-					(int) 	 $nCancelFilter		- Cancel Filter				-
//-					(string) $sDateFrom			- Date From					-
//-					(string) $sDateTo			- Date To					-
//-					(bool)	 $bStart			- Startaufruf				-
//-					(string) $sDbOrder			- Sort Reihenfolge			-
//- Ret-Values	:	(array)  $aListContracts	- Contract Daten			-
//- created		:	10.07.2013 - B. Fischer									-
//- change		:	12.11.2013 - B. Fischer									-
//-						- $nCancelFilter case 5 (Anzeige Declined) zugef.	-
//-					16.01.2014 - B. Fischer									-
//-						- ApproveDeclineByPmsc mit aus DB lesen				-
//-					16.06.2014 - B. Fischer									-
//-						- $nList == CONCLUDED_CONTRACTS zugefuegt			-
//-						- Filter fuer DECLINED_CONTRACTS geaendert			-
//-					19.06.2014 - B. Fischer									-
//-						- Filter $sDateFrom + $sDateTo zugefuegt			-
//-					10.09.2014 - B. Fischer									-
//-						- $sDbOrder zugefuegt								-
//-						- BoardingEtaSort zugefuegt							-
//-						- DropOffEtaSort zugefuegt							-
//-					12.09.2014 - B. Fischer									-
//-						- List Concluded ohne Completed						-
//---------------------------------------------------------------------------

function GetListContracts($nList, $sRoleID, $nCompanyID, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $bStart = false, $sDbOrder = "")
{
	$sWhere = "";

	if (stristr((string) $sDbOrder, "DropOffEta"))
		$sDbOrder = str_replace("DropOffEta", "DropOffEtaSort", (string) $sDbOrder);

	if (stristr((string) $sDbOrder, "BoardingEta"))
		$sDbOrder = str_replace("BoardingEta", "BoardingEtaSort", (string) $sDbOrder);

	if ($bStart == true)											// Beim Startaufruf ohne Company ID
		$nReederID = 0;

	switch ($sRoleID)
	{
		case CLIENT_PMSC:
			$sWhere = "WHERE c.fk_pmsc = ". $nCompanyID ." ";
			if ($nReederID > 0)
				$sWhere .= "AND c.CompanyID = ". $nReederID ." ";
			break;

		case CLIENT_REEDER:
		case CLIENT_BROKER:
			$sWhere = "WHERE c.CompanyID = ". $nCompanyID ." ";
			break;

		default:
			if ($nReederID > 0)
				$sWhere = "WHERE c.CompanyID = ". $nReederID ." ";
			break;
	} // switch

	$sAddWhere = $sWhere;

	if ($nList == CONTRACTED_VOYAGES)								// Contracted / Proposed Contracts
	{
		$sAddWhere .= $sWhere == "" ? " WHERE " : " AND ";
		$sAddWhere .= "	Proposed IS NOT NULL
						AND Completed IS NULL
						AND Withdrawn IS NULL
						AND DeclinedBySo IS NULL
						AND DeclinedByPmsc IS NULL
						AND (ConcludedBySo IS NULL OR ConcludedByPmsc IS NULL)
					  ";
	}
	elseif ($nList == CONCLUDED_CONTRACTS)							// Concluded Contracts
	{
		$sAddWhere .= $sWhere == "" ? " WHERE " : " AND ";
		$sAddWhere .= "	(Withdrawn IS NULL 
						AND DeclinedBySo IS NULL 
						AND DeclinedByPmsc IS NULL 
						AND ConcludedBySo IS NOT NULL 
						AND ConcludedByPmsc IS NOT NULL
						AND Completed IS NULL)
					 ";
	}
	elseif ($nList == DECLINED_CONTRACTS)							// Declined Contracts
	{
		$sAddWhere .= $sWhere == "" ? " WHERE " : " AND ";

		match ($nCancelFilter) {
      "0" => $sAddWhere .= "	(Withdrawn IS NULL 
								AND DeclinedBySo IS NOT NULL)
							  ",
      "1" => $sAddWhere .= "	DeclinedByPmsc IS NOT NULL ",
      "2" => $sAddWhere .= "	(Withdrawn IS NOT NULL) 
							  ",
      "3" => $sAddWhere .= "	(Withdrawn IS NOT NULL
								OR (DeclinedBySo IS NOT NULL OR DeclinedByPmsc IS NOT NULL))
							  ",
      default => $sAddWhere .= "	(Withdrawn IS NULL 
								AND DeclinedBySo IS NULL 
								AND DeclinedByPmsc IS NULL 
								AND ConcludedBySo IS NOT NULL 
								AND ConcludedByPmsc IS NOT NULL)
							 ",
  }; // switch

	}
	elseif ($nList == COMPLETED_CONTRACTS)							// Completed Contracts
	{
		$sAddWhere .= $sWhere == "" ? " WHERE " : " AND ";
		$sAddWhere .= "	Completed IS NOT NULL
					  ";
	}
	else															// default
		$sAddWhere .= "";


	if ($sDateFrom != "")
	{
		$sDateFrom = Date2SearchDate($sDateFrom);
		$sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
		$sAddWhere .= " DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')	>= ". $sDateFrom ."";
	}

	if ($sDateTo != "")
	{
		$sDateTo = Date2SearchDate($sDateTo);
		$sAddWhere .= $sAddWhere == "" ? " WHERE " : " AND ";
		$sAddWhere .= " DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')	<= ". $sDateTo ."";
	}


//---
//- Daten aus DB lesen
//---
	$sSqlContractDaten = "	SELECT		c.ID										AS	ID
										, c.ContractID								AS	ContractID
										, c.CompanyID								AS	CompanyID
										, lc.Name									AS	CompanyName
										, c.VesselName								AS	VesselName
										, lv.IMO									AS	IMO
										, c.fk_pmsc									AS	PmscID
										, lc2.Name									AS	PmscName
										, c.ApproveDeclineByPmsc					AS	ApproveDeclineByPmsc
										, cbd.BoardingPoint							AS	BoardingPoint
										, cbd.DropOffPoint							AS	DropOffPoint
										, DATE_FORMAT(c.Proposed, '%Y%m%d')			AS	Proposed
										, DATE_FORMAT(cbd.BoardingEta, '%d.%m.%Y')	AS	BoardingEta
										, DATE_FORMAT(cbd.DropOffEta, '%d.%m.%Y')	AS	DropOffEta
										, DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')	AS	BoardingEtaSort
										, DATE_FORMAT(cbd.DropOffEta, '%Y%m%d')		AS	DropOffEtaSort

							FROM		Contracts									AS	c
							LEFT JOIN	lov_vessels									AS	lv	ON	lv.IMO		 		= c.IMO
							LEFT JOIN	lov_clients									AS	lc	ON	lc.ID		 		= c.CompanyID
							LEFT JOIN	lov_clients									AS	lc2	ON	lc2.ID		 		= c.fk_pmsc
							LEFT JOIN	ContractBoardingDropoff						AS	cbd	ON	cbd.ContractRefID	= c.ID
							". $sAddWhere ."
							ORDER BY	". $sDbOrder ."
						;";
	//ProtocN("Contracts: sSqlContractDaten", $sSqlContractDaten, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aListContracts	= $db->GetDBAssoc($sSqlContractDaten);
	unset($db);

	return $aListContracts;
} // GetListContracts


//---------------------------------------------------------------------------
//- Name		:	GetNotExpiredAccessByContractId							-
//- Descript	:	Lesen eine nicht abgelaufenen Tmp Access Eintrag aus DB	-
//- Args		:	(string) $sContractId		- Contract ID				-
//- Ret-Values	:	(string) $sExpirationDate	- Expiration Date			-
//- created		:	19.07.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetNotExpiredAccessByContractId($sContractId)
{
	$sExpirationDate = "";
	$sSql = "	SELECT		DATE_FORMAT(ExpirationDate, '%d.%m.%Y')		AS	Expiration 		
				FROM 		ContractShowLogin
				WHERE 		ContractID = '". $sContractId ."' 
							AND DATE_FORMAT(CURRENT_TIMESTAMP, '%Y%m%d') <= DATE_FORMAT(ExpirationDate, '%Y%m%d')
			;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $sExpirationDate);
	unset($db);

	return $sExpirationDate;
} // GetNotExpiredAccessByContractId()


//---------------------------------------------------------------------------
//- Name		:	GetPricingTerms											-
//- Descript	:	Ermitteln der Terms im Pricing Proposal					-
//- Args		:	(int) 	$nPricingId		- Pricing ID					-
//- Ret-Values	:	(array) $aPricingTerms	- Array mit Pricing Daten		-
//- created		:	24.06.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetPricingTerms($nPricingId)
{
	$sSql = "	SELECT		TermsCondition
							, TermsId1
							, TermsId2
							, TermsId3
							, TermsChanged
				FROM		ContractPricing
				WHERE		ID = ". $nPricingId ."
			;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aPricingTerms	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aPricingTerms;
} // GetPricingTerms()


//---------------------------------------------------------------------------
//- Name		:	GetSameContractIDs										-
//- Descript	:	Ermitteln aller zusammenhaengenden Contracts mit der	-
//-						selben SameContract ID								-
//- Args		:	(string) $sCoId			- Contract ID					-
//- Ret-Values	:	(array)  $aSameContr	- Array mit Contract IDs		-
//- created		:	21.10.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetSameContractIDs($sCoId)
{
	$sSql = "	SELECT		ID
				FROM		Contracts
				WHERE		SCNo = (SELECT SCNo FROM Contracts WHERE ID = ". $sCoId .")
			;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aSameContr	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aSameContr;
} // GetSameContractIDs()


//---------------------------------------------------------------------------
//- Name		:	GetStatements											-
//- Descript	:	Auslesen der Statements zu diesem Contract				-
//- Args		:	(int) $nContractRefId	- Contract ID					-
//- Ret-Values	:	(array)  $aStatements	- Statements Datenarray			-
//- created		:	18.04.2013 - B. Fischer									-
//- change		:	 4.06.2013 - B. Fischer									-
//-						- CaptStandByDate + CaptStandByTime zugefuegt		-
//-						- PmscStandByDate + PmscStandByTime zugefuegt		-
//-						- CaptHours -> CaptOnBoardHours geaendert			-
//-						- PmscHours -> PmscOnBoardHours geaendert			-
//---------------------------------------------------------------------------

function GetStatements($nContractRefId)
{
	$sSql = "	SELECT		ID
							, DATE_FORMAT(CaptStandByDateTime, '%d.%m.%Y')	AS	CaptStandByDate
							, DATE_FORMAT(CaptStandByDateTime, '%H:%i:%s')	AS	CaptStandByTime
							, CaptBoardPort
							, DATE_FORMAT(CaptBoardDateTime, '%d.%m.%Y')	AS	CaptBoardDate
							, DATE_FORMAT(CaptBoardDateTime, '%H:%i:%s')	AS	CaptBoardTime
							, CaptLeavePort
							, DATE_FORMAT(CaptLeaveDateTime, '%d.%m.%Y')	AS	CaptLeaveDate
							, DATE_FORMAT(CaptLeaveDateTime, '%H:%i:%s')	AS	CaptLeaveDate
							, CaptStandByHours
							, CaptOnBoardHours
							, DATE_FORMAT(PmscStandByDateTime, '%d.%m.%Y')	AS	PmscStandByDate
							, DATE_FORMAT(PmscStandByDateTime, '%H:%i:%s')	AS	PmscStandByTime
							, PmscBoardPort
							, DATE_FORMAT(PmscBoardDateTime, '%d.%m.%Y')	AS	PmscBoardDate
							, DATE_FORMAT(PmscBoardDateTime, '%H:%i:%s')	AS	PmscBoardTime
							, PmscLeavePort
							, DATE_FORMAT(PmscLeaveDateTime, '%d.%m.%Y')	AS	PmscLeaveDate
							, DATE_FORMAT(PmscLeaveDateTime, '%H:%i:%s')	AS	PmscLeaveTime
							, PmscStandByHours
							, PmscOnBoardHours
				FROM		ContractStatements 
				WHERE		ContractRefID = ". $nContractRefId ."
			;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aStatements	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aStatements;
} // GetStatements()


//---------------------------------------------------------------------------
//- Name		:	GetTermCompany											-
//- Descript	:	Term Company ermitteln									-
//- Args		:	(array)  $aUseContract	- Contract Owner Array			-
//-					(int) 	 $nUseCondition	- Selektierter Owner			-
//-					(array)	 $aPostData		- POST Daten					-
//-					(int)	 $nPdKey		- Index							-
//- Ret-Values	:	(int)	 $nTermCompany	- Term Company					-
//- created		:	26.11.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetTermCompany($aUseContract, $nUseCondition, $aPostData, $nPdKey, $nContractRefId)
{
	$nTermCompany = 0;

	switch ($nUseCondition)
	{
		case "2":													// Ship Owner
			if ($nContractRefId > 0)
			{
				$sSql = "SELECT CompanyID FROM Contracts WHERE ID=". $nContractRefId ."";
				//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
				$db 	= new db();
				$aDummy	= $db->GetSqlValue($sSql, $nTermCompany);
				unset($db);
			}
			else
				$nTermCompany = SecureInput($aPostData['CompanyID']);
			break;

		case "3":													// PMSC
			$nTermCompany = SecureInput($aPostData['PmscId'][$nPdKey]);
			break;

		default:													// MRQ
			$nTermCompany = 0;
			break;
	} // switch

	return $nTermCompany; 
} // GetTermCompany()


//---------------------------------------------------------------------------
//- Name		:	GetTextTemplateText										-
//- Descript	:	Auto Insert Text Templates aus DB lesen					-
//- Args		:	(int) 	 $nReederId		- Reeder ID						-
//- Ret-Values	:	(string) $sText			- Auto Insert Text				-
//- created		:	18.12.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetTextTemplateText($nReederId)
{
	$sText = "";

	$sSql = "	SELECT		TextTemplate
				FROM 		TextTemplates
				WHERE 		ReederID = ". $nReederId ."
							AND Aktiv = 1
							AND AutoNoticebox = 1
				ORDER BY	LfdNr
			;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aText	= $db->GetDBAssoc($sSql);
	unset($db);

	foreach ($aText AS $aTextEntry)
	{
		$sText .= "\n".$aTextEntry['TextTemplate'];
	}

	return $sText;
} // GetTextTemplateText()


//---------------------------------------------------------------------------
//- Name		:	GetUsedContractTerms									-
//- Descript	:	Ermitteln der Terms im Contract							-
//- Args		:	(int) 	$nContractRefId		- Contract Ref ID			-
//- Ret-Values	:	(array) $aContractTerms		- Array mit Contract Daten	-
//- created		:	24.06.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetUsedContractTerms($nContractRefId)
{
	$sSql = "	SELECT		UseCondition
							, MrqTermsID1
							, MrqTermsID2
							, MrqTermsID3
				FROM		Contracts
				WHERE		ID = ". $nContractRefId ."
			;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aContractTerms	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aContractTerms;
} // GetUsedContractTerms()


//---------------------------------------------------------------------------
//- Name		:	GetViaPorts												-
//- Descript	:	Auslesen der Via Ports zu diesem Contract				-
//- Args		:	(int) $nContractRefId	- Contract ID					-
//- Ret-Values	:	(array)  $aViaPorts		- Via Ports Datenarray			-
//- created		:	13.12.2012 - B. Fischer									-
//- change		:	15.07.2013 - B. Fischer									-
//-						- ApxEta  zugefuegt									-
//---------------------------------------------------------------------------

function GetViaPorts($nContractRefId)
{
	$sSql = "	SELECT		  Port
							, DATE_FORMAT(Eta, '%d.%m.%Y')			AS	Eta
							, DATE_FORMAT(Etd, '%d.%m.%Y')			AS	Etd
							, ViaLfdNr
				FROM		ContractViaPorts 
				WHERE		ContractRefID = ". $nContractRefId ."
				ORDER BY	ViaLfdNr
			;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aViaPorts	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aViaPorts;
} // GetViaPorts()


//---------------------------------------------------------------------------
//- Name		:	ListContracts											-
//- Descript	:	Auflisten der Contracts									-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(int)	 $nList			- Listenart						-
//-					(int)	 $nCompanyID	- Company ID 					-
//-					(string) $sRoleID		- Role ID						-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(int)    $nCancelFilter	- Cancelfilter					-
//-					(string) $sDateFrom		- Datum von						-
//-					(string) $sDateTo)		- Datum bis						-
//- Ret-Values	:	keine (void)											-
//- created		:	27.12.2012 - B. Fischer									-
//- change		:	 7.03.2013 - B. Fischer									-
//-						- $nReeder ID zugefuegt								-
//-					29.04.2013 - B. Fischer									-
//-						- case Status -GetContractStatus() eingebunden		-
//-					22.05.2013 - B. Fischer									-
//-						- $nCancelFilter + Filter Dropdown zugefuegt		-
//-					10.07.2013 - B. Fischer									-
//-						- GetListContracts()		eingebunden				-
//-						- Tabellenspalte View zugefuegt.					-
//-						- GetContractLastActionSeenStatus() eingebunden		-
//-					19.07.2013 - B. Fischer									-
//-						- Tabelle um GrantedAccess erweitert				-
//-						- GetNotExpiredAccessByContractId()	eingebunden		-
//-					29.10.2013 - B. Fischer									-
//-						- case "Do" zugefuegt								-
//-					12.11.2013 - B. Fischer									-
//-						- JS:OpenContract() mit CancelFilter				-
//-					15.01.2014 - B. Fischer									-
//-						- Status bei Decline durch PMSC farbl. markiert		-
//-					16.01.2014 - B. Fischer									-
//-						- MRQ / So / Pmsc mit unterschiedlichen Tabellen	-
//-						- case "ApproveDeclineByPmsc" zugefuegt				-
//-					19.06.2014 - B. Fischer									-
//-						- $sDateFrom + $sDateTo zugefuegt					-
//-					10.09.2014 - B. Fischer									-
//-						- OwnHtmlTabHeader() eingebunden					-
//---------------------------------------------------------------------------

function ListContracts($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nList, $nCompanyID, $sRoleID, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $bStart, $sDbOrder)
{
	global $bBetaRelease;
	$nCols = 10;

	//protoc("sRoleID", $sRoleID);

	if ($sRoleID == "")
	{
		$aColumnheader	= ["Contract ID", "Ship Manager / Broker", "Vessel", "IMO", "PMSC", "Boarding Point", "Boarding ETA", "Drop Off Point", "Drop Off ETA", "Status", "approved", "Granted access<br>expiration date", "Last action", ""];
		$aDbFields		= ["ContractID", "CompanyName", "VesselName", "IMO", "PmscName", "BoardingPoint", "BoardingEta", "DropOffPoint", "DropOffEta", "Status", "ApproveDeclineByPmsc", "GrantedAccess", "LastAction", "Do"];
	}
	else
	{
		$aColumnheader	= ["Contract ID", "Ship Manager / Broker", "Vessel", "IMO", "PMSC", "Boarding Point", "Boarding ETA", "Drop Off Point", "Drop Off ETA", "Status", "Granted access<br>expiration date", "Last action", ""];
		$aDbFields		= ["ContractID", "CompanyName", "VesselName", "IMO", "PmscName", "BoardingPoint", "BoardingEta", "DropOffPoint", "DropOffEta", "Status", "GrantedAccess", "LastAction", "Do"];
	}

	$aListContracts = GetListContracts($nList, $sRoleID, $nCompanyID, $nReederID, $nCancelFilter, $sDateFrom, $sDateTo, $bStart, $sDbOrder);
	//DebugArray($aListContracts, "Contracts - aListContract");

	HtmlTrOpen();
	echo "<TD colspan='". $nCols ."'>\n";
	OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 0, "", "", true, false, false, [], 100, $nCols);


//---
//- Daten anzeigen
//---
	if ((is_countable($aListContracts) ? count($aListContracts) : 0) > 0)
	{
		foreach($aListContracts AS $aDbEntry)
		{
			HtmlTrOpen();

			foreach ($aDbFields AS $sFn)
			{
				$nId			= $aDbEntry['ContractID'];			// Contract ID
				$nContrRefId	= $aDbEntry['ID'];					// Contract Ref ID
				$nTotal			= 0;
				$sStyle2		= "";
				$sCssClass		= "norm_text";						// Default Class
				$sStatus 		= GetContractStatus($nContrRefId);	// Contract Status ermitteln

				if ($nZeile % 2 == 0)
					$sStyleFirst = "background-color:Gainsboro;";
				else 
					$sStyleFirst = "background-color: #FFFFFF; ";

				$sFn != "" ? $sText = $aDbEntry[$sFn] : "";

				switch ($sFn)										// Auswerten den Feldnamens
				{
					case "ApproveDeclineByPmsc":
						if ($sStatus == "declined by PMSC")
						{
							if ($sText == 1)
								$sText = "<img src='images/ok.jpg' border=0>";
							else
							{
								$sChk = $sText == 1 ? "checked" : '';
								$sText = "<input type='checkbox' name='". $sFn ."' value='". $nContrRefId ."' ". $sChk ." onclick=\"javascript:SetApproveByPmsc('". $nMenuID ."', '". $nContrRefId ."', '". $nId ."', '". $nList ."', '". $nCancelFilter ."');\">\n";
							}
							$sStyle2 = "text-align:center;";
						}
						else
							$sText = "&nbsp;";
						break;

					case "ContractID":
						$sText = "<input type='button' value='". $nId ."' class='button_small' style='width:150px' onclick=\"javascript:OpenContract('". $nMenuID ."', '". $nId ."', '". $nList ."', '". $nCancelFilter ."', '". $sDbOrder ."');\">\n";
						break;

					case "Do":
						if ($sStatus == "concluded")
						{
if ($bBetaRelease == true)
							$sText = "<input type='button' value='Cancel' class='button_small' style='background-color:#DCDCDC;color:#000000;' onclick=\"javascript:CancelContract('". $nMenuID ."', '". $nContrRefId ."', '". $nId ."', '". $nList ."');\">\n";
						}
						break;

					case "GrantedAccess":
						$sText = GetNotExpiredAccessByContractId($nId);
						break;

					case "LastAction":
						$nAnzUnseen = GetContractLastActionSeenStatus($sRoleID, $nContrRefId);
						$sLastActionButtonColor = $nAnzUnseen > 0 ? "background-color:#FF0000;color:#FFFFFF;" : "background-color:#DCDCDC;color:#000000;";
						$sStyle2 = "text-align:center;";
						$sText = "<input type='button' value='View' class='button_small' style='". $sLastActionButtonColor ."' onclick=\"javascript:OpenContractLastAction('". $nMenuID ."', '". $nContrRefId ."', '". $nList ."', '". $nCancelFilter ."');\">\n";
						break;

					case "Status":
						if ($sStatus == "declined by PMSC")
							$sCssClass = "text_bold_rot";
							//$sStyle2 = "color:#FF00000;";
						$sText = $sStatus;
						break;

					default:										// Alles andere default
						$sStyle2 = "";
						break;
				} // switch

				$sStyle = $sStyleFirst . $sStyle2;
				HtmlMakeLabel($sText, $sCssClass, $sStyle);
			} // foreach

			HtmlTrClose();
			$nZeile++;												// Zeilenzaehler erhoehen
		} // foraech
	}
	HtmlTabHeaderFoot();											// Tabelle schliessen
} // ListContracts()


//---------------------------------------------------------------------------
//- Name		:	LockContract											-
//- Descript	:	Lock der TimeSheet setzen + Rechnung ausloesen 			-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//- Ret-Values	:	(string) $sMsg			- Message						-
//- created		:	25.10.2013 - B. Fischer									-
//- change		:	12.11.2013 - B. Fischer									-
//-						- LastAction Eintrag fuer Erzeugen der Final Inv	-
//-					19.09.2014 - B. Fischer									-
//-						- nDefIdx nach SortAssocArrayByMultipleKeys ist 	-
//-								0 und nicht 1 (Berechnung korrigiert)		-
//-					 5.11.2014 - B. Fischer									-
//-						- Erzeugen der Final Invoice hier herausgenommen	-
//-							Jetzt in FinalInvoiceAdd (aus Timesheet)		-
//-					10.11.2014 - B. Fischer									-
//-						- Lock schreiben in DB in TimeSheet verlegt			-	
//---------------------------------------------------------------------------

function LockContract($aPostData, $nFix = 0)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	global $aTsType;

	$sMsg = "";														// Messagestring

	return $sMsg;
} // LockContract()


//---------------------------------------------------------------------------
//- Name		:	LockFixContract											-
//- Descript	:	Lock des Contracts + Rechnung ausloesen (Kein Timesheet	-
//-						vorhanden, weil Festpreis							-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//- Ret-Values	:	(string) $sMsg			- Message						-
//- created		:	21.01.2014 - B. Fischer									-
//- change		:
//---------------------------------------------------------------------------

function LockFixContract($aPostData)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	global $aTsType;

	//ProtocN("Contracts: LockFixContract", "", false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$nContractRefId = SecureInput($aPostData['cDbId']);
	$sPortOrigin = SecureInput($aPostData['PortOrigin']);
	$sPortDestination = SecureInput($aPostData['PortDestination']);

	$sSql = "INSERT INTO 	ContractTimeSheets
							(
								ContractRefID
								, TsFrom
								, TsTo
								, UserID
								, TsLock
							)
					VALUES
							(
								". $nContractRefId ."
								, '". $sPortOrigin ."'
								, '". $sPortDestination ."'
								, ". $_SESSION['myid'] ."
								, CURRENT_TIMESTAMP
							)
			;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

	}

	$nInvoiceId = CopyInvoiceProvisioalToFinal(SecureInput($aPostData['ConcludeWithPricingId']));

	if ($nInvoiceId == 0)
		$sMsg = "Error create Invoice Final";
	else
	{
		InsertContractLastAction(SecureInput($aPostData['cDbId']), "Final Invoice created");
		InvoicePrint(true, true, $nInvoiceId, $nContractRefId, 1, CLIENT_REEDER);
		$sMsg = SendContractInfoMail('FinalInvoice', $nContractRefId, SecureInput($aPostData['CoId']), SecureInput($aPostData['RoleID']), SecureInput($aPostData['li']));
	}

	return $sMsg;
} // LockFixContract()


//---------------------------------------------------------------------------
//- Name		:	MakeAutoVesselSelect									-
//- Descript	:	Autosuggest-Felder fuer Vessel Names					-
//- Args		:	(int)	 $nKey		- Key								-
//-					(string) $sName		- Feld Name / Id					-
//-					(string) $sValue	- Wert								-
//-					(bool)	 $bReadOnly	- Nur lesen							-
//-					(int)	 $nTabIndex	- Tab Index							-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.12.2012 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MakeAutoVesselSelect($nKey, $sName, $sValue, $bReadOnly = true, $nTabIndex = 0)
{
	$sValueClass = null;
 $sTabindex = null;
 $bReadOnly == true ? $sReadOnly  	= "readonly='readonly'" 	: $sReadOnly = "";
	$bReadOnly == true ? $sValueClass 	.= " background_inactive"  	: "";

	if (($nTabIndex > 0) && ($bReadOnly == false))
		$sTabindex = $nTabIndex > 0 ? "tabindex='". $nTabIndex ."'" : "";

	echo "<TD class='ohne_rahmen'>\n";
	echo "<DIV class='inputdiv'>\n";
//	echo "<input class='". $sValueClass ."' style='width:130px;' ". $sReadOnly ." type='text' id='". $sName ."' name='". $sName ."' value='". $sValue ."' maxlength='7' title='". $sValue ."' ". $sTabindex ." autocomplete='off' onkeyup=\"ajax_showOptions(this, 'VesselInContract', event, 'data', ajax_call_back);\" onchange=\"javascript:ajax_call_back('IMO', this.value);\" >\n";
	echo "<input class='". $sValueClass ."' style='width:130px;' ". $sReadOnly ." type='text' id='". $sName ."' name='". $sName ."' value='". $sValue ."' maxlength='7' title='". $sValue ."' ". $sTabindex ." autocomplete='off' onkeyup=\"ajax_showOptions(this, 'VesselInContract', event, 'data', ajax_call_back);\" >\n";
	echo '</DIV>';
	echo '</TD>';
} // MakeAutoVesselSelect()


//---------------------------------------------------------------------------
//- Name		: 	OwnHtmlBody												-
//- Descript	:	HTML Body erzeugen										-
//-																			-
//-				ACHTUNG. Aufgrund der vielen speziellen Besonderheiten		-
//-							kann nicht auf die LIB Funktion zurueck-		-
//-							gegriffen werden, sondern gibt es hier die 		-
//-							eigene Version									- 
//-																			-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sRoleID		- Client Role					-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//- 				(string) $sTitle		- HTML Seitentitel				-
//-					(bool) 	 $sMode			- Bearbeitungsmodus				-
//-					(int)	 $nList			- Listenart						-
//-					(string) $sCoId			- Contract ID					-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(string) $sHelpFile		- Hilfetext Dateiname			-
//-					(string) $sMsg			- Message (optional)			-
//-     	        (string) $sBodyFunction - Funktion, mit BODY aufgerufen	-
//-					(string) $sBodyJSFileName - Body JS File				-
//-					(bool)	 $bBack			- Back stage					-
//-					(bool)	 $bPricing		- Pricing Button an/aus			-
//- Ret-Values	:	keine (void)											-
//- created		:	30.11.2012 - B. Fischer									-
//- change		:	 6.12.2012 - B. Fischer									-
//-						- Unterschiedliche Buttons je RoleId				-
//-					20.12.2012 - B. Fischer									-
//-						- Cancel Button bei Edit eingebunden				-
//-					27.12.2012 - B. Fischer									-
//-						- $bBack zugefuegt									-
//-					18.01.2013 - B. Fischer									-
//-						- $bPricing zugefuegt (MRQ bekommt Button erst auf	-
//-							der Contract Daten Seite						-
//-					 7.03.2013 - B. Fischer									-
//-						- Button Pricing Details aus Header entfernt		-
//-					 8.03.2013 - B. Fischer									-
//-						- $sBodyJSFileName zugefuegt						-
//-					10.07.2013 - B. Fischer									-
//-						- Save/Send mit JS:ContractSaveSend()				-
//-					18.07.2013 - B. Fischer									-
//-						- $_SESSION['TmpShow']  eingebunden					-
//-					26.07.2013 - B. Fischer									-
//-						- Button Timezones zugefuegt						-
//-					24.09.2013 - B. Fischer									-
//-						- Button MissionFolder zugefuegt					-
//-					 2.10.2013 - B. Fischer									-
//-						- Separate Helpfiles je Role 						-
//-					12.11.2013 - B. Fischer									-
//-						- JS:ProposeContract()	eingebunden					-
//-						- JS:ContractClose() mit CancelFilter				-
//-						- Button Timezones auskommentiert					-
//-					28.01.2014 - B. Fischer									-
//-						- Temp access Button in Gelb wenn Tmp Access vorh.	-
//-					12.03.2014 - B. Fischer									-
//-						- Mission Folder Button in Gruen, wenn MF vorhanden	-
//-					24.03.2014 - B. Fischer									-
//-						- Button Post Reports zugefuegt. Gruen wenn RP vorh.-
//-					25.03.2014 - B. Fischer									-
//-						- GetPersonalContact()  eingebunden					-
//-					11.04.2014 - B. Fischer									-
//-						- Button 'Admin Set Help' eingebunden				-
//-					10.09.2014 - B. Fischer									-
//-						- DbOrder in ConctractClose() eingebunden			-
//-					20.10.2014 - B. Fischer									-
//-						- $bMrqHelp, $bPmscHelp, $bSmHelp zugefuegt			-
//---------------------------------------------------------------------------

function OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sRoleID, $sName, $sTitle, $sMode, $nList, $sCoId, $sOriginalFile, $sHelpFile = "", $sMsg = "", $sBodyFunction = "", $sBodyJSFileName = "", $bBack = true, $bPricing = false, $aTmpArg = [])
{
	global $sBgColor;
	global $bMrqHelp;
	global $bPmscHelp;
	global $bSmHelp;

	//DebugArray($aTmpArg, "aTmpArg");

	if (strlen((string) $sBgColor) < 7)
		$sBgColor = "#FFFFFF";

	if ($sBodyFunction == "")
		echo "	<body style='background-color:". $sBgColor .";'>\n";
	else 
		echo $sBodyFunction;

	if ($sBodyJSFileName != "")
		echo "	<script type=text/javascript src=jscript/". $sBodyJSFileName .".js></script>\n";

	echo "		<form id='data' name='data' method=post action=". $sOriginalFile .">\n";

	echo "<TABLE style='width:100%;border:solid 0px;'>\n";
	HtmlTrOpen();
	echo " <TD class='ohne_rahmen' width='60%' align='left'>\n";


//---
//- Buttons
//---
	if ($_SESSION['TmpShow'] == 1)
		echo "<input type='button' value='Close' id='Close' name='Close' class='button' onclick=\"location.href='logout.php'\">\n";
	else
	{
		if ($aTmpArg['Back2Report'] == 1)
			echo "<input type='button' value='Close' id='Back' name='Close' class='button' onclick=\"javascript:ContractClose('". $nMenuID ."', '". $nList ."', '9');\">\n";
		elseif ($bBack == true)
			echo "<input type='button' value='Back' id='Back' name='Back' class='button' onclick=\"location.href='Menu.php'\">\n";
		else
		{
			if ($aTmpArg['CancelFilter'] == 5)
				echo "<input type='button' value='Close' id='Close' name='Close' class='button' onclick=\"javascript:ContractClose('". $nMenuID ."', '". $nList ."', '". $aTmpArg['CancelFilter'] ."');\">\n";
			else
				echo "<input type='button' value='Close' id='Close' name='Close' class='button' onclick=\"javascript:ContractClose('". $nMenuID ."', '". $nList ."', '', '". $aTmpArg['DbOrder'] ."');\">\n";
		}
	}

	if ($nList != NEW_VOYAGE)
	{
		if (($sRoleID == CLIENT_REEDER) ||							// Ship Manager
			($sRoleID == CLIENT_BROKER) ||							// Broker
			($sRoleID == CLIENT_PMSC))								// PMSC
		{
			if (((($nList == CONTRACTED_VOYAGES) || ($nList == CONCLUDED_CONTRACTS)) && 
				(($sMode != "edit")) && ($sMode != "edit_concluded")) &&
				(($sCoId != "") && ($nList != NEW_VOYAGE)))
			{
				if ($aBerechtigung[$nBerID]['RW'] == 1)
					echo "<input type='button' value='Edit' id='Edit' name='Edit' class='button' onclick=\"EditModus('". $nMenuID ."', '". $nList ."', '". $sCoId ."');\">\n";
			}
			elseif (((($nList == CONTRACTED_VOYAGES) || ($nList == CONCLUDED_CONTRACTS)) && 
					(($sMode == "edit")) || ($sMode == "edit_concluded")) &&
					(($sCoId != "") && ($nList != NEW_VOYAGE)))
			{
				if ($aBerechtigung[$nBerID]['RW'] == 1)
				{
					echo "<input type='button' value='Save / Send'	id='Save' name='Save' class='button' onclick=\"javascript:ContractSaveSend('". $nMenuID ."', '". $nList ."');\">\n";
					echo "<input type='button' value='Cancel'		id='Cancel' name='Cancel' class='button' onclick=\"javascript:CancelEdit(". $nMenuID .");\">\n";
				}
			}
		}
		if ((($nList == CONTRACTED_VOYAGES) || ($nList == CONCLUDED_CONTRACTS)) && 
			(($sMode != "edit") && ($sMode != "edit_concluded")) &&
			($sCoId != ""))
			echo "<input type='button' value='Print' id='Print' name='Print' class='button' onclick=\"PrintContract('". $nMenuID ."', '". $nList ."', '". $sCoId ."', '". $aTmpArg['cDbId'] ."');\">\n";				
	}
	else
	{
		if ($aBerechtigung[$nBerID]['RW'] == 1)
		{
			echo "<input type='button' value='Propose'	class='button' onclick=\"javascript:ProposeContract('". $nMenuID ."', '". $nList ."');\">\n";

			if (($sRoleID == CLIENT_REEDER) ||						// Ship Manager
				($sRoleID == CLIENT_BROKER))						// Broker
			{
				//echo "<input type='button' value='Create Frame Contract' class='button' onclick=\"javascript:OpenFrameContract('". $nMenuID ."', '". $nList ."');\">\n";
			}
		}
	}	

	if ((!isset($_SESSION['TmpShow'])) &&
		($aBerechtigung[$nBerID]['RW'] == 1) &&
		($sCoId != "") &&
		(($sRoleID == CLIENT_REEDER) ||								// Ship Manager
		 ($sRoleID == CLIENT_BROKER)))								// Broker
	{
		if (ExistTempAccess($aTmpArg['cDbId']) > 0)
			$sTmpAccessButtonColor = "background-color:#FFFF00;";
		else
			$sTmpAccessButtonColor = "";

		echo "<input type='button' value='Create temporary access' class='button' style='". $sTmpAccessButtonColor ."' onclick=\"javascript:CreateTmpShowAccess('". $nMenuID ."', '". $sCoId ."', '". $aTmpArg['cDbId'] ."', '". $aTmpArg['CompanyID'] ."');\">\n";
	}


	if ((($nList == CONCLUDED_CONTRACTS) ||
		($nList == COMPLETED_CONTRACTS)) &&
		($sCoId != ""))
	{
		if (ExistMissionFolder($aTmpArg['cDbId']) > 0)
			$sTmpMfButtonColor = "background-color:#00FF00;";
		else
			$sTmpMfButtonColor = "";

		echo "<input type='button' value='Transit Folder' id='BuMissionFolder' name='BuMissionFolder' class='button' style='". $sTmpMfButtonColor ."' onclick=\"javascript:OpenMissionFolder('". $nMenuID ."', '". $aTmpArg['cDbId'] ."', '". $nList ."');\">\n";

		if (ExistPostReports($aTmpArg['cDbId']) > 0)
			$sTmpPrButtonColor = "background-color:#00FF00;";
		else
			$sTmpPrButtonColor = "";

		echo "<input type='button' value='Post Reports' id='BuPostReports' name='BuPostReports' class='button' style='". $sTmpPrButtonColor ."' onclick=\"javascript:OpenPostReports('". $nMenuID ."', '". $aTmpArg['cDbId'] ."', '". $nList ."');\">\n";
//
//		//echo "<input type='button' value='Timezones' id='Timezones' name='Timezones' class='button' onclick=\"javascript:OpenTimezones('". $nMenuID ."');\">\n";
	}


//---
//- Helpfile
//---
	if ($sHelpFile != "")
	{
		$sHelpFileName = match ($sRoleID) {
      CLIENT_REEDER, CLIENT_BROKER => $bSmHelp == true ? "S_".$sHelpFile : "",
      CLIENT_PMSC => $bPmscHelp == true ? "P_".$sHelpFile : "",
      default => $bMrqHelp == true ? "M_".$sHelpFile : "",
  }; // switch

		if ($sHelpFileName != "")
			echo "&nbsp;<input type='button' value='Help' class='menu_help' onclick=\"window.open('help/". $sHelpFileName .".pdf');\">\n";
	}

	if ($sRoleID != CLIENT_MRQ)
	{
		$aPersContact = GetPersonalContact($sRoleID);
		//DebugArray($aPersContact);
		echo "<script type='text/javascript'> var aPersContact = ". json_encode($aPersContact, JSON_THROW_ON_ERROR) ."; </script>";
//		echo "<input type='button' value='Your personal contact' class='button' onclick=\"PersonalContact(aPersContact, '". count($aPersContact) ."');\">\n";
		echo "<input type='button' value='Your personal contact' class='button' onclick=\"PersonalContact(aPersContact, '". (is_countable($aPersContact) ? count($aPersContact) : 0) ."', '". $sName ."', '". $sTitle ."', '". $_SESSION['myid'] ."', '". $_SESSION['whoiswho'] ."', '". $_SERVER['HTTP_HOST'] ."', '". $_SERVER['REQUEST_URI'] ."');\">\n";
	}

	if (($sRoleID == CLIENT_MRQ) &&
		(IsAdmHelpButtonEntitled($_SESSION['UID']) == true))
	{
		echo "<input type='button' value='Admin Set Help' class='button' onclick=\"SetAdmHelp('". $sName ."', '". $nMenuID ."', '". $sOriginalFile ."', '". $sHelpFile ."');\">\n";
	}

	echo "</TD>\n";


//---
//- Blaettern
//---
//	if (($nList != NEW_VOYAGE) && ($nList > 0) && ($bBack == true))
//	{
//		echo "<TD class='ohne_rahmen' width='50%' align='right'>\n";
//		echo "	<INPUT style='font-weight:bold' class='button' type='button' name='first'    value=' |< '	onclick=\"document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&li=". $nList ."&step=first';document.data.submit();\">\n";
//		echo "	<INPUT style='font-weight:bold' class='button' type='button' name='previous' value=' < '	onclick=\"document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&li=". $nList ."&step=previous';document.data.submit();\">\n";
//		echo "	<INPUT style='font-weight:bold' class='button' type='button' name='next'	 value=' > '	onclick=\"document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&li=". $nList ."&step=next';document.data.submit();\">\n";
//		echo "	<INPUT style='font-weight:bold' class='button' type='button' name='last'	 value=' >| '	onclick=\"document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&li=". $nList ."&step=last';document.data.submit();\">\n";
//		echo "</TD>\n";
//	}
//	else
		echo "<TD class='ohne_rahmen' width='40%' align='right'>&nbsp;</TD>\n";

	HtmlTrClose();
	echo "</TABLE>\n";


//---
//- Titel
//---
	echo "<TABLE style='width:100%;border:solid 0px;'>\n";
//	HTMLSpaceline("ohne_rahmen", 1, 0, 5);							// Leerzeile
	HtmlTrOpen();
	echo "		<TD class='ohne_rahmen' height='40' valign='bottom'>\n";
	echo "			<span class='title text_schatten' id='title'>&nbsp;&nbsp;". $sTitle ." </span> <span class='title' id='TitleAdd'> </span>";
//	echo "			<span class='title' id='title'>&nbsp;&nbsp;". $sTitle ." </span>";
	echo "		</TD>\n";
	HtmlTrClose();


//---
//- Message
//---
	if ($sMsg != "")
	{
		HtmlTrOpen();
		echo "		<TD class='ohne_rahmen' height='40' valign='bottom'>\n";
		echo "			<span class='error' id='error'> ". $sMsg ." </span>\n";
		echo "		</TD>\n";
		HtmlTrClose();
	}
	echo "</TABLE>\n";
	echo "<TABLE style='width:100%;border:solid 0px;table-layout:fixed;'>\n";
} // OwnHtmlBody()


//---------------------------------------------------------------------------
//- Name		:	OwnHtmlHeader											-
//-																			-
//-				ACHTUNG. Aufgrund der vielen speziellen Besonderheiten		-
//-							kann nicht auf die LIB Funktion zurueck-		-
//-							gegriffen werden, sondern gibt es hier die 		-
//-							eigene Version									- 
//-																			-
//- Descript	:	HTML Header erzeugen									-
//- Args		:	(string) $sName			- Name der HTML Page/Funktion.. -
//-					(string) $sOriginalFile	- Base Filename					-
//-					(string) $sTitle		- HTML Seitentitel				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(string) $sFunction		- JavaScriptFunktion			-
//-					(string) $sJSFile		- Java Script File				-
//-					(string) $sJSFile2		- Java Script File 2			-
//- Ret-Values	:	keine (void)											-
//- created		:	 9.01.2013 - B. Fischer									-
//- change		:	12.01.2015 - B. Fischer									-
//-						- IE Quirks Mode -> IE8								-
//---------------------------------------------------------------------------

function OwnHtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sFunction = "", $sJSFile = "", $sJSFile2 = "", $sJSFile3 = "")
{
	echo "<!DOCTYPE html PUBLIC '-//W3C//DTD HTML 4.01 Transitional//EN' 'http://www.w3.org/TR/html4/loose.dtd'>";
//	echo "<!DOCTYPE html>\n";
	echo "\n<HTML>\n";
	echo "	<HEAD>\n";
//	echo "	<META http-equiv='X-UA-Compatible' content='IE=EmulateIE7' />\n";
	echo "	<TITLE> ". $sTitle ."</title>\n";
	echo "	<META http-equiv='X-UA-Compatible' content='IE=8' />\n";
	echo "	<META name='author' content='C@mper' />\n";
	echo "	<META name='robots' content='noindex' />\n";
	echo "	<link rel=\"stylesheet\" type=\"text/css\" href=\"css/lus.css\">\n";
	echo "	<META http-equiv=Content-Type content=\"text/html; charset=iso-8859-1\">\n";

	echo "	<script type=text/javascript src=jscript/jstools.js></script>\n";
	echo "	<script type=text/javascript src=jscript/ajax.js></script>\n";

	if ($sJSFile != "")
		echo "	<script type=text/javascript src=jscript/". $sJSFile .".js></script>\n";

	if ($sJSFile2 != "")
		echo "	<script type=text/javascript src=jscript/". $sJSFile2 .".js></script>\n";

	if ($sJSFile3 != "")
		echo "	<script type=text/javascript src=jscript/". $sJSFile3 .".js></script>\n";

	echo "	<script type=text/javascript>\n";
	echo "	<!--\n";
	echo "	


			". $sFunction ."


		";

	echo "	-->\n";
	echo "	</script>\n";
	if (defined('AUTOSUGGEST') && AUTOSUGGEST) 
	{
		echo "<style type='text/css'> @IMPORT 'autosuggest/autosuggest.css';</style>\n";
		echo "<script type='text/javascript' src='autosuggest/ajax-dynamic-list.js'></script>\n";
	}
	// XBT - Cross-Browser Tooltip
	if (defined('XBTOOLTIP') && XBTOOLTIP) 
	{
		echo "<script type='text/javascript' src='jscript/xbtooltip.js'></script>\n";
	}
	echo "	</HEAD>\n";
} // OwnHtmlHeader()


//---------------------------------------------------------------------------
//- Name		:	OwnHtmlTabHeader										-
//-																			-
//-				ACHTUNG. Aufgrund der vielen speziellen Besonderheiten		-
//-							kann nicht auf die LIB Funktion zurueck-		-
//-							gegriffen werden, sondern gibt es hier die 		-
//-							eigene Version									- 
//-																			-
//- Descript	:	Tabellen Header fuer HTML Page erzeugen					-
//-						bzw. Spaltenueberschriften erzeugen.				-
//- Args		:	(string) $sName			- Name der HTML Page/Funktion...-
//- 				(array)  $aColumnheader	- Spaltenueberschriften			-
//-					(array)  $aDbFields		- Datenbank Felder				-
//-					(int)	 $nFilter 		- Filter						-
//-					(string) $sWrap			- Wrappen der Ueberschriftsspalt-
//-					(int)	 $nAnzLeer 		- Anzahl Leerfelder am Ende		-
//-					(string) $sShow			- Feld anzeigen					-
//-					(string) $sAddStr		- String wird angefuegt			-
//-					(bool)	 $bSort			- true Sortierung  zulassen		-
//-					(bool)	 $bReadOnly		- Nur Anzeige					-
//-					(bool)	 $bExport		- Export Version				-
//-					(array)	 $aColumsize	- Spaltenbreite					-
//-					(int)	 $nTableWidth	- Tabellenbreite				-
//-					(int)	 $nColspan		- Tab Spalten					-
//- Ret-Values	:	keine (void)											-
//- created		:	10.09.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, $nFilter = 0, $sWrap = "nowrap", $nAnzLeer = 0, $sShow = "", $sAddStr = "", $bSort = false, $bReadOnly = false, $bExport = false, $aColumsize = [], $nTableWidth = 100, $nColspan = 1)
{
	$bExport == true ? $nBorder = 1  : $nBorder = 0;
	$bExport == true ? $nAnzLeer = 0 : "";

	echo "	<TR><TD class='ohne_rahmen' colspan='". $nColspan ."'>\n";

	$sTableWidthAdd = "";
	$sTableWidthAdd = $nTableWidth > 0 ? " width:". $nTableWidth ."%;" : ""; 
	echo "<TABLE class='table' style='margin-top:10px; border:solid 1px;". $sTableWidthAdd ."'>\n";
	echo "	<thead ><TR>\n";


//---
//- Tabellenspalten (Ueberschriften) ausgeben
//---
	foreach ($aColumnheader AS $nKey => $sHeader) 
	{
		$aDbFields[$nKey] != "" ? $sFn = $aDbFields[$nKey] : "";

		!empty($aColumsize) ? $sWidth = "width:".$aColumsize[$nKey].";" : $sWidth = "";
		echo "	<th class='tabheader' style='". $sWidth ." vertical-align:top;' ". $sWrap .">". $sHeader ."";

 		if ($bSort == true)
		{
			switch ($aDbFields[$nKey])								// DB Feld auswerten
			{
				case "Do":											// Spalte ohne Sort
				case "GrantedAccess":								// Spalte ohne Sort
				case "LastAction":									// Spalte ohne Sort
				case "Status":										// Spalte ohne Sort
					break;

				default:											// Sort Buttons anzeigen
					echo "<span style='white-space:pre;'>";
					echo "&nbsp;&nbsp;<a href='javascript:funOrderTab(\"". $sFn ."\",\"". $nFilter ."\",\"". $sShow ."\",\"". $sAddStr ."\")'><img src='images/pfeil_oben_b.gif' border=0></a>".
						 "&nbsp;<a href='javascript:funOrderTab(\"". $sFn ."%20DESC\",\"". $nFilter ."\",\"". $sShow ."\",\"". $sAddStr ."\")'><img src='images/pfeil_unten_b.gif' border=0></a>";
					echo "</span>";
					break;
			} // switch
		}
		echo "</TH>\n";
 	} // foreach

 	if ($nAnzLeer > 0)												// Anzahl Leerfelder fuellen
		echo "	<th class='tabheader' colspan=". $nAnzLeer ." style='width:1%' style='vertical-align: top;'>&nbsp;</th>\n";

	echo "	</TR></thead>\n";
} // OwnHtmlTabHeader()


//---------------------------------------------------------------------------
//- Name		:	ReopenWithdrawnContract									-
//- Descript	:	Wieder Oeffen eines zurueckgezogenen Contracts			-
//- Args		:	(int)    $nReOpenId	- Contract DB ID					-
//-					(string) $sMode		- Modus								-
//- Ret-Values	:	(string) $sMsg		- Message bei Fehler				-
//- created		:	17.01.2013 - B. Fischer									-
//- change		:	16.07.2013 - B. Fischer									-
//-						- Last Action Message fuer Reopen eingebunden		-
//-					21.10.2013 - B. Fischer									-
//-						- Bei reopen Concluded Contracts, alle beteiligten	-
//-							Contracte wieder freigeben (auch withdrawn)		-
//---------------------------------------------------------------------------

function ReopenContract($nReOpenId, $sMode)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$nDeb 			= false;										// Debug
	$sMsg 			= "";											// Messagestring
	$sStateText1 	= "";
	$sStateText2 	= "";
	$sStateText2 	= "";
	$sByText1 	 	= "";
	$sByText2 	 	= "";
	$sProposalText	= "";

	$aSameContr = GetSameContractIDs($nReOpenId);	
	//protoc("aSameContr", print_r($aSameContr, true), DEBUG_LOGFILE);

	switch ($sMode)
	{
		case "rewdr":												// Reopen Withdrawn
			$sStateText1 	= "Withdrawn = NULL";
			$sByText1	 	= ", BySo = NULL ";
			break;

		case "redec":												// Reopen Declined
			$sStateText1 	= "DeclinedBySo = NULL";
			$sByText1	 	= ", BySo = NULL";
			$sStateText2 	= ", DeclinedByPmsc = NULL";
			$sByText2	 	= ", ByPmsc = NULL";
			break;

		case "recon":												// Reopen Concluded
			$sStateText1 	= "ConcludedBySo = NULL";
			$sByText1	 	= ", BySo = NULL";
			$sStateText2 	= ", ConcludedByPmsc = NULL";
			$sByText2	 	= ", ByPmsc = NULL";
			$sStateText3 	= ", Withdrawn = NULL";
			$sProposalText	= ", ConcludeWithPricingID = NULL";
			break;
	} // switch

	foreach ($aSameContr AS $aSameContrEntry)
	{
		$sSqlContract = "	UPDATE 	Contracts 
							SET		". $sStateText1 ."
									". $sByText1 ."
									". $sStateText2 ."
									". $sByText2 ."
									". $sStateText3 ."
									". $sProposalText ."
							WHERE	ID = ". $aSameContrEntry['ID'] ."
						;";

		if ($nDeb == true)
			ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSqlContract);
			unset($db);

			if ($aDbResult == false)
			{
				ProtocN("Contracts: Problems occurred when saving", $sSqlContract, false, __FUNCTION__, __LINE__, "Err.log");
				$sMsg .= "Contracts: Problems occurred when saving <br>";
			}
		}
		else
			ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($sMsg == "")
			SecureInput($_POST['ReOpenChange'] == "1")	? InsertContractLastAction($aSameContrEntry['ID'], "Contract ReOpen")	 : "";
	} // foreach

	return $sMsg;
} // ReopenContract()


//---------------------------------------------------------------------------
//- Name		:	SelectReeder											-
//- Descript	:	HTML Selectionsbox (DropDown) Reeder					-
//-						Es werden nur Reeder ausgewaehlt, die in den 		-
//-						Contracten enthalten sind							-
//- Args		:	(int) 	$nMenuID		- Menue ID						-
//-					(int) 	$nReederID		- Reeder ID						-
//-					(int)	$nList			- Listenart						-
//-					(string) $sOriginalFile	- Dieser Filename hier			-
//- Ret-Values	:	keine (void)											-
//- created		:	 7.03.2013 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SelectReeder($nMenuID, $nReederID, $nList, $nCancelFilter)
{
	$sSql	= 	"	SELECT		DISTINCT
								c.CompanyID			AS	ID,
								lc.Name				AS	ShipManagerName
					FROM		Contracts			AS	c
					LEFT JOIN	lov_clients			AS	lc	ON	lc.ID = c.CompanyID
					WHERE		lc.deleted IS NULL
								AND lc.activated IS NOT NULL
								AND lc.role = '" . CLIENT_REEDER . "' 
				;";	
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aReeder	= $db->GetDBAssoc($sSql);
	unset($db);

	echo "<TD class='norm_text ohne_rahmen' colspan='3'> Select ship manager:\n";
//	echo "<SELECT class='width_250px' name='reeder' id='reeder' onchange=\"SelReeder(this, '". $nMenuID ."', '". $nList ."', '". $nCancelFilter ."');\">\n";
	echo "<SELECT class='width_250px' name='reeder' id='reeder' >\n";
	echo "<OPTION value='0'>all</OPTION>\n";

	foreach ($aReeder AS $aReederEntry)
	{
		$sSelected = $nReederID == $aReederEntry['ID'] ? " selected" : "";
		echo "<OPTION value='". $aReederEntry['ID'] ."' ". $sSelected ."> ". htmlentities((string) $aReederEntry['ShipManagerName']) ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
	echo "</TD>\n";
} // SelectReeder()


//---------------------------------------------------------------------------
//- Name		:	SelectRegion											-
//- Descript	:	Selectionsbox fuer Region								-
//- Args		:	(int)  $nMenuId		- Menu ID							-
//-					(int)  $nRegionId	- Region ID							-
//-					(int)  $nTabIndex	- Tab Index							-
//- Ret-Values	:	keine (void)											-
//- created		:	10.12.2012 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SelectRegion($nMenuId, $nRegionId, $nTabIndex = 0)
{
	$sTabindex = null;
 $sSelect = "";

	$sSql = "SELECT ID, Name FROM lov_areas WHERE deleted IS NULL ORDER BY sort, name;";
	//ProtocN("Conracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aRegions	= $db->GetDBAssoc($sSql);
	unset($db);

	if ($nTabIndex > 0)
		$sTabindex = $nTabIndex > 0 ? "tabindex='". $nTabIndex ."'" : "";

	echo "<TD colspan='2' class='ohne_rahmen width_200px'>\n";
	echo "<SELECT name='Region' id='Region' ". $sTabindex ." onchange=\"javascript:ShowPmsc('". $nMenuId ."', this.options[this.selectedIndex].value); return true;\">\n";
	echo "<OPTION value=0> </OPTION>\n";

	foreach ($aRegions AS $nRegionKey => $aRegionValue)
	{
		$aRegionValue['ID'] == $nRegionId ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aRegionValue['ID'] ."' ". $sSelect ."> ". $aRegionValue['Name'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "</TD>\n";
} // SelectRegion()


//---------------------------------------------------------------------------
//- Name		:	SelectUseCondition										-
//- Descript	:	Use Condition selektieren (dropdown)					-
//- Args		:	(array)  $aUseContract	- Contract Owner Array			-
//-					(int) 	 $nCondition	- Selektierter Owner			-
//-					(int)	 $nMyId			- Index							-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(int)	 $nPmscId		- PMSC ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	26.11.2013 - B. Fischer									-
//- change		:	27.11.2013 - B. Fischer									-
//-						- $nReederID + nPmscId zugefuegt					-
//-						- GetTermsByCompanyId() eingebunden					-
//-						- Array entsprechend vorhandenen Terms erzeugen		-
//---------------------------------------------------------------------------

function SelectUseCondition($aUseContract, $nCondition, $nMyId, $nReederID, $nPmscId)
{
//printf("nCondition=(%s), nMyId=(%s), nReederID=(%s), nPmscId=(%s)<br>\n", $nCondition, $nMyId, $nReederID, $nPmscId);
//DebugArray($aUseContract, "aUseContract");

	$aTermsSo   = GetTermsByCompanyId($nReederID, 0);				// SO Terms aus DB lesen
	//DebugArray($aTermsSo, "aTermsSo");							// Debug Anzeige
	$aTermsPmsc = GetTermsByCompanyId($nPmscId, 0);					// PMSC Terms aus DB lesen
	//DebugArray($aTermsPmsc, "aTermsPmsc");						// Debug Anzeige
	$aTermMrq	= GetTermsByCompanyId(0, 0);						// MRQ Terms aus DB lesen
	//DebugArray($aTermMrq, "aTermMrq");							// Debug Anzeige

//	if ((count($aTermsSo) > 0) &&									// SO Terms vorhanden
//		(count($aTermsPmsc) > 0))									// UND PMSC Terms vorhanden
//	{
//		$aUseContr = $aUseContract;									// Array komplett uebernehem
//	}
//	elseif ((count($aTermsSo) > 0) &&								// SO Terms vorhanden
//			(count($aTermsPmsc) == 0))								// ABER keine PMSC Terms vorhanden
//	{
//		$aUseContr = array('', 'MRQ', 'Ship Manager', 'X');
//	}
//	elseif ((count($aTermsSo) == 0) &&								// Keine SO Terms vorhanden
//			(count($aTermsPmsc) > 0))								// ABER PMSC Terms vorhanden
//	{
//		$aUseContr = array('', 'MRQ', 'X', 'PMSC');
//	}
//	else															// MRQ Terms sind immer vorhanden 
//		$aUseContr = array('', 'MRQ', 'X', 'X');

// Alle Terms
	if (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&									// SO Terms vorhanden
		((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&									// UND PMSC Terms vorhanden
		((is_countable($aTermMrq) ? count($aTermMrq) : 0) > 0))										// UND MRQ Terms vorhanden
	{
		$aUseContr = $aUseContract;									// Array komplett uebernehem
	}
	elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&								// SO Terms vorhanden
			((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) == 0) &&							// ABER keine PMSC Terms vorhanden
			((is_countable($aTermMrq) ? count($aTermMrq) : 0) == 0))								// UND keine MRQ Terms vorhanden				
	{
		$aUseContr = ['', 'X', 'Ship Manager', 'X'];			// Nur SO Terms
	}
	elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) == 0) &&								// Keine SO Terms vorhanden
			((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&								// ABER PMSC Terms vorhanden
			((is_countable($aTermMrq) ? count($aTermMrq) : 0) == 0))								// UND keine MRQ Terms vorhanden
	{
		$aUseContr = ['', 'X', 'X', 'PMSC'];					// Nur PMSC Terms
	}
	elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) == 0) &&								// Keine SO Terms vorhanden
			((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) == 0) &&							// UND keine PMSC Terms vorhanden
			((is_countable($aTermMrq) ? count($aTermMrq) : 0) > 0))									// ABER MRQ Terms vorhanden
	{
		$aUseContr = ['', 'MRQ', 'X', 'X'];					// Nur MRQ Terms
	}
	elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&								// SO Terms vorhanden
			((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&								// UND PMSC Terms vorhanden
			((is_countable($aTermMrq) ? count($aTermMrq) : 0) == 0))								// ABER keine MRQ Terms vorhanden
	{
		$aUseContr = ['', 'X', 'Ship Manager', 'PMSC'];		// Nur SO + PMSC Terms
	}
	elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&								// SO Terms vorhanden
			((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) == 0) &&							// ABER keine PMSC Terms vorhanden
			((is_countable($aTermMrq) ? count($aTermMrq) : 0) > 0))									// ABER MRQ Terms vorhanden
	{
		$aUseContr = ['', 'MRQ', 'Ship Manager', 'X'];			// Nur SO + MRQ Terms 
	}
	elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) == 0) &&								// Keine SO Terms vorhanden
			((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&								// ABER kPMSC Terms vorhanden
			((is_countable($aTermMrq) ? count($aTermMrq) : 0) > 0))									// UND MRQ Terms vorhanden
	{
		$aUseContr = ['', 'MRQ', 'X', 'PMSC'];					// Nur PMSC + MRQ Terms
	}

	echo "<TD class='ohne_rahmen contract_info_bg'>\n";
	echo "<SELECT name='UseCondition[". $nMyId ."]' id='UseCondition[". $nMyId ."]'>\n";

	foreach ($aUseContr AS $nContrKey => $aUseContrEntry)
	{
		if (($nContrKey == 0) || ($aUseContrEntry == 'X'))			// Erstes + leeres Element uebergehen
			continue;

		$nContrKey == $nCondition ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $nContrKey ."' ". $sSelect ."> ". $aUseContrEntry ." </OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "</TD>\n";
} // SelectUseCondition()


//---------------------------------------------------------------------------
//- Name		:	SetApprovedDeclinedByPmsc								-
//- Descript	:	ApproveDeclineByPmsc Schalter in DB setzen				-
//- Args		:	(int)    $nContractRefId	- 	Contract Ref ID			-
//- Ret-Values	:	keine (void)											-
//- created		:	16.01.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SetApprovedDeclinedByPmsc($nContractRefId)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern

	//ProtocN("Contracts: nApproveDeclineByPmsc", $nApproveDeclineByPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$sSql = "	UPDATE	Contracts 
				SET		ApproveDeclineByPmsc = 1
				WHERE	ID = ". $nContractRefId ." 
			;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);
	}
} // SetApprovedDeclinedByPmsc()


//---------------------------------------------------------------------------
//- Name		:	SetzeContractsMitSameContrIdWithdrawn					-
//- Descript	:	Contracte mit Same Contract ID zurueckziehen			-
//- Args		:	(int)    $nCwdId	- Contract DB ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	29.04.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SetzeContractsMitSameContrIdWithdrawn($nCwdId)
{
	$aSameContr = GetSameContractIDs($nCwdId);	
	//DebugArray($aSameContr, "aSameContr"); 								// Debug Ausgabe

	foreach ($aSameContr AS $aSameContrEntry)
	{
		if ($aSameContrEntry['ID'] != $nCwdId)
		{
			WithdrawnContract($aSameContrEntry['ID'], "");
			InsertContractLastAction($aSameContrEntry['ID'], "Contract Withdrawn");
		}
	} // foreach
} // SetzeContractsMitSameContrIdWithdrawn()


//---------------------------------------------------------------------------
//- Name		:	UnLockStatement											-
//- Descript	:	Lock Entries in Contract wieder loeschen				-
//- Args		:	(int)	 $nContractId	- Contract ID					-
//- Ret-Values	:	(string) $sMsg			- Fehlermeldung					-
//- created		:	 7.08.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function UnLockStatement($nContractId, $sWhich = "", $bInfo = false)
{
	$sMsg = null;
 global $bSqlExecAUS;											// Globaler Schalter fuer Speichern

	switch ($sWhich)
	{
		case "pmsc":
			$sSet = "	SET	StatementsLockDatePmsc = NULL, 
							StatementsLockFromPmsc = NULL
					";
			if ($bInfo == true)
				InsertContractLastAction($nContractId, "Contract Statements PMSC unlocked by MRQ");
			break;

		case "capt":
			$sSet = "	SET	StatementsLockDateSo = NULL, 
							StatementsLockFromSo = NULL
					";
			if ($bInfo == true)
				InsertContractLastAction($nContractId, "Contract Statements Ship Owner unlocked by MRQ");
			break;

		default:
			$sSet = "	SET	StatementsLockDateSo = NULL, 
							StatementsLockFromSo = NULL,
							StatementsLockDatePmsc = NULL, 
							StatementsLockFromPmsc = NULL
					";
			break;
	} // switch

	$sSql = "	UPDATE	Contracts 
				". $sSet ."
				WHERE	ID = ". $nContractId ." 
			;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("Contracts: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "Contracts - UnLockStatement: Problems occurred when saving <br>";
		}
	}
	else
		ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // UnLockStatement()


//---------------------------------------------------------------------------
//- Name		:	WithdrawnContract										-
//- Descript	:	Contract zurueckziehen									-
//- Args		:	(int)    $nCwdId	- Contract DB ID					-
//-					(string) $sWho		- User								-
//- Ret-Values	:	(string) $sMsg		- Message bei Fehler				-
//- created		:	27.12.2012 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function WithdrawnContract($nCwdId, $sWho)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$nDeb = false;													// Debug
	$sMsg = "";														// Messagestring

	$sSqlContract = "	UPDATE 	Contracts 
						SET		Withdrawn	= CURRENT_TIMESTAMP,
								BySo		= '". $_SESSION['whoiswho'] ."'
						WHERE	ID = ". $nCwdId ."
					;";

	if ($nDeb == true)
		ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSqlContract);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("Contracts: Problems occurred when saving", $sSqlContract, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "Contracts: Problems occurred when saving <br>";
		}
	}
	else
		ProtocN("Contracts: sSqlContract", $sSqlContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


	return $sMsg;
} // WithdrawnContract()



?>