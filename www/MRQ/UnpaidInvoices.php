<?php

//---------------------------------------------------------------------------
//- Name	:	UnpaidInvoices.php											-
//- Descript:	Unpaid Invoices anzeigen	(Offene Posten Liste)			-
//- created	:	27.08.2013 - B. Fischer										-
//- change	:	29.10.2013 - B. Fischer										-
//-					- GetInvoicesData()					geaendert			-
//-					- UnpaidInvoicesOut()				geaendert			-
//-				 6.12.2013 - B. Fischer										-
//-					- InvoiceSave()						geaendert			-
//-				 9.12.2013 - B. Fischer										-
//-					- InvoiceSave()						geaendert			-
//-				11.12.2013 - B. Fischer										-
//-					- InvoiceSave()						geaendert			-
//-				13.01.2014 - B. Fischer										-
//-					- JS:CheckPaid() zugefuegt								-
//-					- UnpaidInvoicesOut()				geaendert			-
//-					- InvoiceSave()						geaendert			-
//-				15.01.2014 - B. Fischer										-
//-					- UnpaidInvoicesOut()				geaendert			-
//-				21.01.2014 - B. Fischer										-
//-					- InvoiceSave()						geaendert			-
//-				29.01.2014 - B. Fischer										-
//-					- JS:OpenWindowShowFile()			geaendert			-
//-						ShowPdfFile.php statt window.open() wegen gesperrtem-
//-							Dokumentverzeichniss							-
//-				 3.02.2014 - B. Fischer										-
//-					- Titel geaendert (Text)								-
//-					- UnpaidInvoicesOut()				geaendert			-
//-				12.02.2014 - B. Fischer										-
//-					- UnpaidInvoicesOut()				geaendert			-
//-					- GetInvoicesData()					geaendert			-
//-					- InvoiceSave()						geaendert			-
//-				13.02.2014 - B. Fischer										-
//-					- Save ruft BorderoSo auf und belegt dort Felder vor	-
//-					- JS:CheckIsNumber()				zugefuegt			-
//-				 1.04.2014 - B. Fischer										-
//-					- $sSearchFor  zugefuegt								-
//-					- UnpaidInvoicesOut()				geaendert			-
//-					- GetInvoicesData()					geaendert			-
//-					- ShowFilter()						geaendert			-
//-				24.04.2014 - B. Fischer										-
//-					- UnpaidInvoicesOut()				geaendert			-
//-				30.04.2014 - B. Fischer										-
//-					- ShowFilter()						geaendert			-
//-					- GetInvoicesData()					geaendert			-
//-					- UnpaidInvoicesOut()				geaendert			-
//-				 4.06.2014 - B. Fischer										-
//-					- $sStartDate default leer								-
//-				 7.06.2014 - B. Fischer										-
//-					- UnpaidInvoicesOut()				geaendert			-
//-				16.09.2014 - B. Fischer										-
//-					- CreateSortOptions()				zugefuegt			-
//-				22.10.2014 - B. Fischer										-
//-					- UnpaidInvoicesOut()				geaendert			-
//-					- GetInvoicesData()					geaendert			-
//-																			-
//-				13.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				29.01.2015 - B. Fischer										-
//-					- UnpaidInvoicesOut()				geaendert			-
//-				 1.04.2015 - B. Fischer										-
//-					- JS:SetComplete()	zugefuegt							-
//-					- Startdate bei Filter "all" + "paid" aktiviert			-
//-					- UnpaidInvoicesOut()				geaendert			-
//-				27.04.2015 - B. Fischer										-
//-					- UnpaidInvoicesOut()				geaendert			-
//-				 5.08.2015 - B. Fischer										-
//-					- UnpaidInvoicesOut()				geaendert			-
//-					- JS:OpenContract()					zugefuegt			-
//-					- JS:OpenPricing()					zugefuegt			-
//-				11.08.2015 - B. Fischer										-
//-					- InvoiceResend()					geaendert			-
//-					- UnpaidInvoicesOut()				geaendert			-
//-				12.08.2015 - B. Fischer										-
//-					- JS:ReminderList()					zugefuegt			-
//-				20.08.2015 - B. Fischer										-
//-					- GetReminderDues()					zugefuegt			-
//-					- UnpaidInvoicesOut()				geaendert			-
//-				30.09.2015 - B. Fischer										-
//-					- UnpaidInvoicesOut()				geaendert			-
//-				 4.01.2016 - B. Fischer										-
//-					- GetReminderDues()					geaendert			-
//-				10.11.2017 - B. Fischer										-
//-					- ShowFilter()						geaendert			-
//-				19.06.2018 - B. Fischer										-
//-					- UnpaidInvoicesOut()				geaendert			-
//-				18.07.2018 - B. Fischer										-
//-					- UnpaidInvoicesOut()				geaendert			-
//-					- JS:StornoInvoice() zugefuegt							-
//-					- InvoiceStorno()					zugefuegt			-
//-					- CheckBills()						zugefuegt			-
//-					- CopyStornoEntry()					zugefuegt			-
//-					- InvoiceStorno()					zugefuegt			-
//-				20.07.2018 - B. Fischer										-
//-					- CreateStorno()					zugefuegt			-
//-				28.08.2018 - B. Fischer										-
//-					- ShowFilter()						geaendert			-
//-					- UnpaidInvoicesOut()				geaendert			-
//-					- GetInvoicesData()					geaendert			-
//-				17.09.2018 - B. Fischer										-
//-					- ShowFilter()						geaendert			-
//-					- GetInvoicesData()					geaendert			-
//-					- GetSoInvData()					zugefuegt			-
//-					- CopyStornoEntry()					geaendert			-
//-				27.09.2018 - B. Fischer										-
//-					- CreateStorno()					geaendert			-
//-				15.11.2018 - B. Fischer										-
//-					- CreateStorno()					geaendert			-
//-				20.05.2019 - B. Fischer										-
//-					- GetInvoicesData()					geaendert			-
//-					- UnpaidInvoicesOut()				geaendert			-
//-					- CopyStornoEntry()					geaendert			-
//-				10.02.2020 - B. Fischer										-
//-					- UnpaidInvoicesOut()				geaendert			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
UnpaidInvoicesOut();
CheckBills();
CompleteContract();
CopyStornoEntry();
CreateSortOptions();
CreateStorno();
GetInvoicesData();
GetReminderDues();
GetSoInvData();
InvoiceResend();
InvoiceSave();
InvoiceStorno();
ShowFilter();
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
$sName				= "UnpaidInvoices";								// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "UnpaidInvoices";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sStep 				= $_GET['step'];								// Blaetterfunktion
$sDsId				= $_GET['key'];									// Datensatznummer
$sTitle				= "Paid + Unpaid Invoices";						// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index
$nSetComplId 		= 0;											// Complete ID loeschen
$sStartDate			= date('d.m.Y', mktime(0, 0, 0, (date("m") - 1), date("d"), date("Y")));	// Heute - 1 Monat als Timestamp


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
	$nReederID = $aUserData[$nDefIdx]['fk_company'];

clearstatcache();													// Cache loeschen


//---
//- HTML Ueberparameter auswerten
//---
isset($_POST['CompanyID'])	&& $_POST['CompanyID'] 	!= ""	? $nCompanyID	= SecureInput($_POST['CompanyID'])	: $nCompanyID 	= GetCompanyIdByUserId($_SESSION['UID']);
isset($_POST['DateFrom'])	&& $_POST['DateFrom'] 	!= ""	? $sDateFrom	= SecureInput($_POST['DateFrom'])	: $sDateFrom 	= ""; //$sStartDate;
isset($_POST['DateTo'])		&& $_POST['DateTo'] 	!= ""	? $sDateTo		= SecureInput($_POST['DateTo'])		: $sDateTo 		= "";
isset($_POST['InvStatus'])	&& $_POST['InvStatus'] 	!= ""	? $nInvStatus	= SecureInput($_POST['InvStatus'])	: $nInvStatus 	= 1;
isset($_POST['SearchFor'])	&& $_POST['SearchFor'] 	!= ""	? $sSearchFor	= SecureInput($_POST['SearchFor'])	: $sSearchFor	= "";
isset($_POST['SelSo'])		&& $_POST['SelSo'] 		!= ""	? $nSo			= SecureInput($_POST['SelSo'])		: $nSo			= 0;
isset($_POST['SelPmsc'])	&& $_POST['SelPmsc'] 	!= ""	? $nPmsc		= SecureInput($_POST['SelPmsc'])	: $nPmsc		= 0;


isset($_GET['DateFrom'])	&& $_GET['DateFrom'] 	!= ""	? $sDateFrom		= $_GET['DateFrom']		: "";
isset($_GET['DateTo'])		&& $_GET['DateTo'] 		!= ""	? $sDateTo			= $_GET['DateTo']		: "";
isset($_GET['r'])			&& $_GET['r'] 			!= ""	? $sRoleTyp			= $_GET['r']			: $sRoleTyp 		= "";
isset($_GET['i'])			&& $_GET['i'] 			!= ""	? $sInvTyp			= $_GET['i']			: $sInvTyp 			= "";
isset($_GET['c'])			&& $_GET['c'] 			!= ""	? $nContractRefId	= $_GET['c']			: $nContractRefId 	= "";

if ($sDsId == "")
{
	$_SESSION[$sName] = "B=". $nMenuID;
	$sDateFrom 	!= "" ? $_SESSION[$sName] .= "&DateFrom=".$sDateFrom : "";
	$sDateTo 	!= "" ? $_SESSION[$sName] .= "&DateTo=". $sDateTo 	 : "";
}

if ((($nInvStatus == 0) || ($nInvStatus == 2)) &&
	($sDateFrom == "")) 
	$sDateFrom = $sStartDate;

switch ($sMode)
{
	case "resend":
		$sMsg = InvoiceResend($_POST, $sRoleTyp, $sInvTyp, $sDsId);
		$sMode = "";
		break;

	case "save":
		$sMsg = InvoiceSave($_POST, $sRoleTyp, $sInvTyp, $sDsId);
		$sMode = "";
		break;

	case "sc":
		$nSetComplId = $sDsId;
		$sMsg = CompleteContract($nSetComplId);
		$sMode = "";
		break;

	case "storno":
		$sMsg = InvoiceStorno($_POST, $sRoleTyp, $sDsId, $nContractRefId);
		$sMode = "";
		break;
} // switch


clearstatcache();													// Cache loeschen


//---
//- JavaScript
//---
$sJs =  "

			function CancelInvoice()
			{
				document.data.action='UnpaidInvoices.php?". $_SESSION['UnpaidInvoices'] ."';
				document.data.submit();
			} // CancelInvoice()


			function CheckIsNumber(Dieses)
			{
				if (Dieses.value.match('^([-]?[0-9.]{1,}[,.]?[0-9]{0,2})$'))
				{
					document.getElementById(Dieses.id).value = Dieses.value;
				}
				else
				{
					alert('please use numeric character!');
					document.getElementById(Dieses.id).value = '';
				}
			} // CheckNumeric()


			function CheckPaid(Dieses, nInvoiceAmount)
			{
				CheckIsNumber(Dieses);
				nPaidValue = Math.abs(InZahl(Dieses.value));
				nSum = Math.abs(nInvoiceAmount - nPaidValue);

				//alert('value=('+Dieses.value+'), nPaidValue=('+nPaidValue+'), nInvoiceAmount=('+nInvoiceAmount+'), nSum=('+nSum+')');
			} // CheckPaid()


			function EditInvoice(nId, sRole, nInvoiceTyp)
			{
				//alert('Edit ID=('+nId+'), sRole=('+sRole+'), nInvoiceTyp=('+nInvoiceTyp+')');
				document.data.action='UnpaidInvoices.php?". $_SESSION['UnpaidInvoices'] ."&mode=edit&key='+nId+'&r='+sRole+'&i='+nInvoiceTyp+''; 
				document.data.submit();
			} // EditInvoice()


			function OpenContract(nMenuID, nContractId, nList)
			{
			 	var width	= 1535;
				var height	= 950;
			 	var left	= (screen.width  - width) / 2;
				var top		= (screen.height - height) / 2;

				window.open('Contracts.php?B='+nMenuID+'&li='+nList+'&p=1&cl=0&CRep=1&CoId='+nContractId+'&SCNo=0', 'Contract', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
			} // OpenContract()


			function OpenPricing(nMenuID, nContractRefId, nPricingId, nList)
			{
			 	var width	= 1340;
				var height	= 890;
			 	var left	= (screen.width  - width) / 2;
				var top		= (screen.height - height) / 2;

				window.open('ContractPricing.php?B='+nMenuID+'&key='+nContractRefId+'&pi='+nPricingId+'&li='+nList+'', 'ContractPricing', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
			} // OpenPricing()


			function OpenWindowShowFile(sInvoiceFileName, nContractRefId, nKey, nFix)
			{
				var nFix = (nFix == null) ? 0 : nFix;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben

				//alert('OpenWindowShowFile - sInvoiceFileName=('+sInvoiceFileName+'), nContractRefId=('+nContractRefId+'), nKey=('+nKey+'), nFix=('+nFix+')');
				window.open('ShowPdfFile.php?B=". $nMenuID ."&f='+sInvoiceFileName+'&key='+nContractRefId+'&i='+nKey+'&Fix='+nFix+'', 'ShowFile','left=80,width=1240,height=890,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
			} // OpenWindowShowFile()


			function OpenWindowShowInvoiceOnly(nContractRefId, sFile, nKey, nFix)
			{
				//alert('nFix=('+nFix+')');
				window.open('ShowPdfFile.php?B=". $nMenuID ."&f='+sFile+'&key='+nContractRefId+'&i='+nKey+'&Fix=1', 'ShowFile','left=80,width=1240,height=890,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
			} // OpenWindowShowInvoiceOnly()


			function ReminderList(nId, nContractRefId, nRoleId)
			{
				//alert('ReminderList: nId=('+nId+'), nContractRefId=('+nContractRefId+'), nRoleId=('+nRoleId+')');

				var width	= 600;
				var height	= 440;
			 	var left	= (screen.width  - width) / 2;
				var top		= (screen.height - height) / 2;

				window.open('Reminder.php?B=". $nMenuID ."&key='+nId+'&cid='+nContractRefId+'&r='+nRoleId+'', 'Reminder', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
			} // ReminderList()


			function ResendInvoice(nId, sRole, nInvoiceTyp)
			{
				//alert('Resend ID=('+nId+'), sRole=('+sRole+'), nInvoiceTyp=('+nInvoiceTyp+')');
				document.data.action='UnpaidInvoices.php?". $_SESSION['UnpaidInvoices'] ."&mode=resend&key='+nId+'&r='+sRole+'&i='+nInvoiceTyp+''; 
				document.data.submit();
			} // ResendInvoice()


			function SetComplete(nContractRefId)
			{
				//alert('SetComplete nContractRefId=('+nContractRefId+')');
				document.data.action='UnpaidInvoices.php?". $_SESSION['UnpaidInvoices'] ."&mode=sc&key='+nContractRefId+''; 
				document.data.submit();
			} // SetComplete()


			function SaveInvoice(nId, sRole, nCompanyId, nInvoiceTyp, nContractRefId)
			{
				//alert('Save ID=('+nId+'), nCompanyId=('+nCompanyId+'), sRole=('+sRole+'), nInvoiceTyp=('+nInvoiceTyp+')');
				var nPaid = GetDocumentValueById('Paid', 1);
				//alert('nPaid=('+nPaid+')');
				window.open('BorderoSo.php?B=". $nMenuID ."&c='+nCompanyId+'&bk=0&id='+nContractRefId+'&am='+nPaid+'&ro='+sRole+'', 'Bordero','left=80,width=1580,height=890,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');

				document.data.action='UnpaidInvoices.php?". $_SESSION['UnpaidInvoices'] ."&mode=save&key='+nId+'&r='+sRole+'&i='+nInvoiceTyp+''; 
				document.data.submit();
			} // SaveInvoice()


			function ShowFromTo(nMenuID)
			{
				document.data.action='UnpaidInvoices.php?B='+nMenuID+'';
				document.data.submit();
			} // ShowFromTo()


			function StornoInvoice(nId, sRole, nCompanyId, nInvoiceTyp, nContractRefId)
			{
				//alert('Storno ID=('+nId+'), sRole=('+sRole+'), nCompanyId=('+nCompanyId+'), nInvoiceTyp=('+nInvoiceTyp+'), nContractRefId=('+nContractRefId+')');

				document.data.action='UnpaidInvoices.php?". $_SESSION['UnpaidInvoices'] ."&mode=storno&key='+nId+'&r='+sRole+'&i='+nInvoiceTyp+'&c='+nContractRefId+''; 
				document.data.submit();
			} // StornoInvoice()

		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "", "", "", "", "", 98);
ShowFilter($nMenuID, $sRoleID, $sDateFrom, $sDateTo, $nInvStatus, $sSearchFor, $nSo, $nPmsc);

HtmlSubTableStart(8);
echo "<TR><TD colspan='8' class='text_bold ohne_rahmen'>&nbsp;\n";
echo "<B>Amount in <span class='text_bold_rot'> red </span> means difference between Invoice and Paid amount!</B>\n";
echo "</TD></TR>\n";
HtmlSubTableEnd();

UnpaidInvoicesOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sMode, $sOriginalFile, $nCompanyID, $sRoleID, $nReederID, $sDateFrom, $sDateTo, $sDsId, $sRoleTyp, $sInvTyp, $nInvStatus, $sSearchFor, $nSo, $nPmsc);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		:	UnpaidInvoicesOut										-
//- Descript	:	Auflisten der unbezahlten Invoices						-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sMode			- Modus							-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(int)	 $nCompanyID	- Company ID 					-
//-					(string) $sRoleID		- Role ID						-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(string) $sDateFrom		- Liste ab Datum				-
//-					(string) $sDateTo		- Liste bis Datum				-
//-					(string) $sDsId			- Datensatz ID					-
//-					(string) $sRoleTyp		- Role Typ						-
//-					(string) $sInvTyp		- Invoice Typ					-
//-					(int)	 $nInvStatus	- Invoice Status				-
//-					(string) $sSearchFor	- Suchstring					-
//-					(int)	 $nSo			- ShipOwner (ID)				-
//-					(int)	 $nPmsc			- PMSC (ID)						-
//- Ret-Values	:	keine (void)											-
//- created		:	27.08.2013 - B. Fischer									-
//- change		:	29.10.2013 - B. Fischer									-
//-						- View geaendert. Erst Edit, dann View Button		-
//-							+ nur anzeigen, wenn File vorhanden				-
//-					13.01.2014 - B. Fischer									-
//-						- JS:CheckPaid() eingebunden						-
//-					15.01.2014 - B. Fischer									-
//-						- Im Edit Mode wird das Feld Paid mit der Summe		-
//-							vorbelegt, sofern dieses leer ist				-
//-						- Edit Button aus bezahlten Eintraegen entfernt		-
//-					 3.02.2014 - B. Fischer									-
//-						- Broker aus Tab Spalte entfernt					-
//-					12.02.2014 - B. Fischer									-
//-						- Ansicht fuer alle geoeffnet.						-
//-							Nur MRQ darf editieren							-
//-							SO bekommt keine PMSC Invoices zu sehen			-
//-						- Dritte Zeile MRQ zugefuegt 						-
//-							(MRQ Provisionsabrechnungen auflisten)			-
//-							Anzeige ist nur fuer MRQ						-
//-				 	 1.04.2014 - B. Fischer									-
//-						- $sSearchFor  zugefuegt							-
//-					24.04.2014 - B. Fischer									-
//-						- Contract ID farbig								-
//-							I = Gruen, C = Orange, M = Blau					-
//-					30.04.2014 - B. Fischer									-
//-						- $nSo zugefuegt									-
//-					 7.08.2014 - B. Fischer									-
//-						- TimeSheet bei Final immer mit drucken				-
//-					16.09.2014 - B. Fischer									-
//-						- SortAssocArrayByMultipleKeys() eingebunden		-
//-								(zur Zeit deaktiviert)						-
//-					22.10.2014 - B. Fischer									-
//-						- Nicht gelockte Final Invoice ubergehen			-
//-					29.01.2015 - B. Fischer									-
//-						- Resend Button eingebunden							-
//-					 1.04.2015 - B. Fischer									-
//-						- JS:SetComplete() eingebunden						-
//-					27.04.2015 - B. Fischer									-
//-						- Prov Invoice mit Betrag 0 werden nur für MRQ		-
//-							angezeigt.										-
//-					 5.08.2015 - B. Fischer									-
//-						- IntRefNo in Tabelle eingebunden					-
//-						- JS:OpenContract() eingebunden						-
//-						- JS:OpenPricing() eingebunden						-
//-					11.08.2015 - B. Fischer									-
//-						- Buttonbezeichnung geaendert						-
//-							INT_ = SO Invoice, PA_ = PMSC Invoise, 			-
//-							MRQ_ = MRQ Invoice								-
//-					20.08.2015 - B. Fischer									-
//-						- GetReminderDues() eingebunden						-
//-					30.09.2015 - B. Fischer									-
//-						- Farben ID Buttons geaendert. INV Gruen, PA Orange	-
//-								MRQ Blau									-
//-					19.06.2018 - B. Fischer									-
//-						- PMSC darf MRQ Invoice sehen						-
//-					18.07.2018 - B. Fischer									-
//-						- Storno eingebunden								-
//-					28.08.2018 - B. Fischer									-
//-						- $nPmsc zugefuegt									-
//-					20.05.2019 - B. Fischer									-
//-						- PartialBillNr in Button Bezeichnung eingebunden	-
//-					10.02.2020 - B. Fischer									-
//-						- Feld ContractID von 200 -> 220 px verlaengert		-
//---------------------------------------------------------------------------

function UnpaidInvoicesOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sMode, $sOriginalFile, $nCompanyId, $sRoleId, $nReederId, $sDateFrom, $sDateTo, $sDsId, $sRoleTyp, $sInvTyp, $nInvStatus, $sSearchFor, $nSo, $nPmsc)
{
	global $nPostCurrency; 
	$nFix 	 = 0;													// TimeSheet bei Final immer mit drucken
	$nDefIdx = 1;													// Default Index

	$sJsCancel 		= "onclick=\"javascript:CancelInvoice();\"";
	$aColumnheader	= ["Invoice No", "Ship Manager", "Vessel", "IMO", "PMSC", "Issue Date", "Int. Reference No", "Inv. Amount", "Paid", "Date Paid", ""];
	$aDbFields		= ["ContractID", "CompanyName", "VesselName", "IMO", "PmscName", "IssueDate", "IntRefNo", "Amount", "Paid", "DatePaid", "View"];
	$aOpenInvoices = GetInvoicesData($sRoleId, $nCompanyId, $sDateFrom, $sDateTo, $sSearchFor, $nSo, $nPmsc, $nInvStatus);	// Contracte mit Invoices aus DB holen

	HtmlTabHeader($sName, $aColumnheader, $aDbFields);				// Tabelle mit Ueberschrift erzeugen (lib)

	foreach($aOpenInvoices AS $nInvoiceKey => $aInvoices)
	{
		if ((is_countable($aInvoices) ? count($aInvoices) : 0) == 0)
			continue;

		foreach($aInvoices AS $aDbEntry)
		{
			$nFix = IsFinalInvoiceApproved($aDbEntry['InvoiceID']) == true ? 1 : 0;	// Neues Invoice Verfahren ohne TS
			$bStorno = $aDbEntry['Storno'] == 0 ? false : true;		// Storno Inv ?

			if (($aDbEntry['InvTyp'] == "F") &&						// Final Invoice
				($aDbEntry['FinalLocked'] == 0))					// 	noch nicht gelockt
				continue;											// uebergehen

			$bDontShowSo   = false;
			$bDontShowPmsc = false;
			$bDontShowMrq  = false;

			if ($bStorno == false)									// Kein Storno
			{
				if ($aDbEntry['InvoiceDateSo'] == "")				// Kein Invoice Date
					$bDontShowSo = true;							// Anzeige unterdruecken

				if (($nInvStatus == 1) &&							// Filter Unpaid
					($aDbEntry['PaidSo'] != ""))					// Betrag enthalten
					$bDontShowSo = true;							// Anzeige unterdruecken

				if (($nInvStatus == 2) &&							// Filter Paid
					($aDbEntry['PaidSo'] == ""))					// Kein Betrag enthalten
					$bDontShowSo = true;							// Anzeige unterdruecken

	 			if (($bDontShowSo == false) &&						// Prov Invoice
					($aDbEntry['InvTyp'] == "P") &&					//	mit Betrag 0
	 				($sRoleId != CLIENT_MRQ) &&						//	werden nur für
	 				($aDbEntry['InvoiceAmountSo'] == 0))			//	MRQ angezeigt
	 				$bDontShowSo = true;
			}


//---
//- Erste Zeile SO
//---
			if ($bDontShowSo == false)
			{
 				HtmlTrOpen();										// TR Oeffnen

				foreach ($aDbFields AS $sFn)
				{
					$nId			= $aDbEntry['InvoiceID'];				// Invoice ID
					$nContractRefId	= $aDbEntry['ID'];						// Contract Ref ID
					$nPricingId		= $aDbEntry['ConcludeWithPricingID'];	// Pricing ID
					$sStyle2		= "";									// Style
					$bEditField 	= false;								// Feld editierbar

					if ($nZeile % 2 == 0)
						$sStyleFirst = "background-color:Gainsboro;";
					else 
						$sStyleFirst = "background-color: #FFFFFF; ";

					if ($bStorno == true)							// Storno
						$sStyleFirst = "background-color:#FFFF00;";	// Zeile in Gelb

					$sFn != "" ? $sText = $aDbEntry[$sFn] : "";

					switch ($sFn)									// Auswerten den Feldnamens
					{
						case "Amount":
							$sText = $aDbEntry['InvoiceAmountSo'];
							$sText = myNumberFormat($sText, $nPostCurrency);
							$sStyle2 = "text-align:right;";
							break;

						case "ContractID":
							$sPartialBillInfo =  $aDbEntry['PartialBillNr'] > 0 ? ".".$aDbEntry['PartialBillNr'] : "";
							$sFileIntro = GetFileNameIntro($aDbEntry['InvoiceFileNameSo']);
							$sButtonText = $sFileIntro."_".$sText.$sPartialBillInfo;

 							if ($aDbEntry['PaidSo'] == "")
								$sStyle2 .= "color:#008000;font-weight:bold;";	// Gruen
 							else
 								$sStyle2 .= "color:#000000;font-weight:bold;";	// Schwarz

							$sText = "<input type='button' value='". $sButtonText ."' class='button_small' style='". $sStyle2 ."width:220px' onclick=\"javascript:OpenContract('". $nMenuID ."', '". $aDbEntry['ContractID'] ."', '". CONCLUDED_CONTRACTS ."');\">\n";
							break;

						case "IssueDate":
							$sText = $aDbEntry['InvoiceDateSo'];
							break;

						case "DatePaid":
							$sText = $aDbEntry['DatePaidSo'];

							if ($sRoleId == "")						// Nur MRQ darf editieren
								$bEditField = $sMode == "edit" ? true : false;
							break;

						case "Paid":
							$sStyle2 = "text-align:right;";

							if (($aDbEntry['PaidSo'] != "") && ($aDbEntry['PaidSo'] != $aDbEntry['InvoiceAmountSo']))
								$sStyle2 .= "color:#FF0000;font-weight:bold;";		// Rot

							$sText = $aDbEntry['PaidSo'];
							$sText = myNumberFormat($sText, $nPostCurrency);

							if ($sRoleId == "")						// Nur MRQ darf editieren
								$bEditField = $sMode == "edit" ? true : false;
							break;

						case "View":
							$sText = "";
							$sViewButtonText = "View";
							$sFileNameSo = $nContractRefId."/".$aDbEntry['InvoiceFileNameSo'];

							if ($aDbEntry['InvoiceFileNameSo'] != "")
							{
								if ($aDbEntry['InvTyp'] == 'P')
									$sJsView = "onclick=\"javascript:OpenWindowShowInvoiceOnly('". $nContractRefId ."', '". $aDbEntry['InvoiceFileNameSo'] ."', '". $nId ."', '". $nFix ."');\"";
								else
									$sJsView = "onclick=\"javascript:OpenWindowShowFile('". $aDbEntry['InvoiceFileNameSo'] ."', '". $nContractRefId ."', '". $nId ."', '". $aDbEntry['InvApproved'] ."');\"";

								$sText .= "<input type='button' value='". $sViewButtonText ."' class='button_small' ". $sJsView .">\n";
								$sText .= "<input type='button' value='Proposal' class='button_small' onclick=\"javascript:OpenPricing('". $nMenuID ."', '". $nContractRefId ."', '". $nPricingId ."', '". CONCLUDED_CONTRACTS ."');\">\n";

								if ($bStorno == true)				// Storno ?
								{
									if ($aDbEntry['StornoFilenameSo'] != "")
									{
										$sJsStornoView = "onclick=\"javascript:OpenWindowShowInvoiceOnly('". $nContractRefId ."', '". $aDbEntry['StornoFilenameSo'] ."', '". $nId ."', '". $nFix ."');\"";
										$sText .= "<input type='button' value='Cancellation View' class='button_small' ". $sJsStornoView .">\n";
									}
									HtmlMakeInputField("ContractID", 	"hidden", "", $aDbEntry['ContractID'], true, "", "", "", 1);
									HtmlMakeInputField("ContractRefId", "hidden", "", $nContractRefId, true, "", "", "", 1);
									break;							// case verlassen
								}

								if ($sRoleId == CLIENT_MRQ)			// Nur MRQ darf editieren
								{
									if (($sMode == "edit") &&
										($sRoleTyp == "S") && 
										($sInvTyp == $aDbEntry['InvTyp'])  && 
										($nId == $sDsId))
									{
										$sJsEdit	= "onclick=\"javascript:SaveInvoice('". $nId ."', 'S', '". $aDbEntry['CompanyID'] ."', '". $aDbEntry['InvTyp'] ."', '". $nContractRefId ."');\"";
										$sText .= "<input type='button' value='Save' class='button_small' ". $sJsEdit .">\n";
										$sText .= "<input type='button' value='Cancel' class='button_small' ". $sJsCancel .">\n";
									}
									elseif (($sMode == "") &&
											($aDbEntry['PaidSo'] == "") &&
											($aBerechtigung[$nBerID]['RW'] == 1))
									{
										$sJsStorno	= "onclick=\"javascript:StornoInvoice('". $nId ."', 'S', '". $aDbEntry['CompanyID'] ."', '". $aDbEntry['InvTyp'] ."', '". $nContractRefId ."');\"";
										$sJsEdit	= "onclick=\"javascript:EditInvoice('". $nId ."', 'S', '". $aDbEntry['InvTyp'] ."');\"";
										$sText .= "<input type='button' value='Edit' class='button_small' style='width:50px' ". $sJsEdit .">\n";
										$sText .= "<input type='button' value='Cancellation' class='button_small' ". $sJsStorno .">\n";

										$sJsResend = "onclick=\"javascript:ResendInvoice('". $nId ."', 'S', '". $aDbEntry['InvTyp'] ."');\"";
										$sText .= "<input type='button' value='Resend' class='button_small' style='width:60px' ". $sJsResend .">\n";

										if ($aDbEntry['InvDue'] == 1)										// Mahnung fällig
										{
											$sRemButtonColor = "style='background-color:#FA463C;'";			// Button = rot
											$aReminder = GetReminderDues($nContractRefId, $nId);			// Reminder Daten einlesen

											if ((is_countable($aReminder) ? count($aReminder) : 0) > 0)										// Reminder vorhanden
											{
												$sRemButtonColor = "style='background-color:#00FF00;'";		// Button = gruen

												if ($aReminder[$nDefIdx]['InvDue'] == 1)					// Reminder abgelaufen
													$sRemButtonColor = "style='background-color:#FA463C;'";	// Button = rot
											}
										}
										else
											$sRemButtonColor = "";							// Button = grau

										$sJsReminderList = "onclick=\"javascript:ReminderList('". $nId ."', '". $nContractRefId ."', '". $sRoleId ."');\"";
										$sText .= "<input type='button' value='Reminder' class='button_small' ". $sRemButtonColor ." ". $sJsReminderList .">\n";
									}
									elseif (($sMode == "") &&								// Kein Modus gesetzt
											($aDbEntry['InvTyp'] == "F") &&					// Nur bei Final
											($aDbEntry['PaidSo'] != "") &&					// Nur wenn bezahlt
											($aDbEntry['Completed'] == "") &&				// Noch nicht completed
											($aBerechtigung[$nBerID]['RW'] == 1))			// Schreibrecht gesetzt
									{
										$sJsSetComplete = "onclick=\"javascript:SetComplete('". $nContractRefId ."');\"";
										$sJsStorno		= "onclick=\"javascript:StornoInvoice('". $nId ."', 'S', '". $aDbEntry['CompanyID'] ."', '". $aDbEntry['InvTyp'] ."', '". $nContractRefId ."');\"";
										$sText .= "<input type='button' value='Set Complete' class='button_small' style='width:104px' ". $sJsSetComplete .">\n";
										$sText .= "<input type='button' value='Cancellation' class='button_small' ". $sJsStorno .">\n";
									}
								}
							}
							break;

						default:									// Alles andere default
							$sStyle2 = "";
							break;
					} // switch

					$sStyle = $sStyleFirst . $sStyle2;

					if (($sRoleTyp == "S") && 
						($sInvTyp == $aDbEntry['InvTyp'])  && 
						($nId == $sDsId)  &&
						($bEditField == true))
					{
						(($sFn == "DatePaid") && ($sText == "")) ? $sText = date('d.m.Y') : "";
						$sFn == "Paid" ? $sJS = "onchange=\"javascript:CheckPaid(this, '". $aDbEntry['InvoiceAmountSo'] ."');\"" : $sJS = "";
						(($sFn == "Paid") && ($sText == "")) ? $sText = myNumberFormat($aDbEntry['InvoiceAmountSo'], $nPostCurrency) : "";

						HtmlMakeInputField($sFn, "text", "", $sText, false, "", "", $sJS, 1);
						HtmlMakeInputField("InvAmount",		"hidden", "", $aDbEntry['InvoiceAmountSo'], true, "", "", "", 1);
						HtmlMakeInputField("ContractID", 	"hidden", "", $aDbEntry['ContractID'], true, "", "", "", 1);
						HtmlMakeInputField("ContractRefId", "hidden", "", $nContractRefId, true, "", "", "", 1);
						HtmlMakeInputField("InvoiceId", 	"hidden", "", $nId, true, "", "", "", 1);
					}
					else
						HtmlMakeLabel($sText, "norm_text", $sStyle);

				} // foreach

				$nZeile++;											// Zeilenzaehler erhoehen
				HtmlTrClose();										// TR schliessen
			}


//---
//- Zweite Zeile PMSC
//---
			if ($bStorno == false)									// Kein Storno
			{
				if ($aDbEntry['InvoiceDatePmsc'] == "")				// Kein Invoice Date
					$bDontShowPmsc = true;							// Anzeige unterdruecken

				if (($nInvStatus == 1) &&							// Filter unpaid
					($aDbEntry['PaidPmsc'] != ""))					// Betrag enthalten
					$bDontShowPmsc = true;							// Anzeige unterdruecken

				if (($nInvStatus == 2) &&							// Filter paid
					($aDbEntry['PaidPmsc'] == ""))					// Kein Betrag enthalten
					$bDontShowPmsc = true;							// Anzeige unterdruecken

				if (($bDontShowPmsc == false) &&					// Prov. Invoice
					($aDbEntry['InvTyp'] == "P") &&					//	mit Betrag 0
					($sRoleId != CLIENT_MRQ) &&						//	werden nur
					($aDbEntry['InvoiceAmountPmsc'] == 0))			//	fuer MRQ angezeigt
					$bDontShowPmsc = true;							// Anzeige unterdruecken
			}
			else
			{
				if (($bStorno == true) &&							// Storno
					($aDbEntry['InvoiceFileNamePmsc'] == ""))			// Kein PMSC File vorhanden
					$bDontShowPmsc = true;							//  Anzeige unterdruecken
			}

			if (($sRoleId != CLIENT_REEDER) &&						// Shipowner
				($sRoleId != CLIENT_BROKER))						// Broker bekommen diesen Teil nicht zu sehen
			{
				if ($bDontShowPmsc == false)
				{
					HtmlTrOpen();									// TR Oeffnen

					foreach ($aDbFields AS $sFn)
					{
						$nId			= $aDbEntry['InvoiceID'];	// Invoice ID
						$nContractRefId	= $aDbEntry['ID'];			// Contract Ref ID
						$sStyle2		= "";						// Style
						$nPricingId		= $aDbEntry['ConcludeWithPricingID'];	// Pricing ID
						$bEditField 	= false;					// Feld editierbar

						if ($nZeile % 2 == 0)
							$sStyleFirst = "background-color:Gainsboro;";
						else 
							$sStyleFirst = "background-color: #FFFFFF; ";

						if ($bStorno == true)							// Storno
							$sStyleFirst = "background-color:#FFFF00;";	// Zeile in Gelb

						$sFn != "" ? $sText = $aDbEntry[$sFn] : "";

						switch ($sFn)								// Auswerten den Feldnamens
						{
							case "Amount":
								$sText = $aDbEntry['InvoiceAmountPmsc'];
								$sText = myNumberFormat($sText, $nPostCurrency);
								$sStyle2 = "text-align:right;";
								break;

							case "ContractID":
								$sPartialBillInfo =  $aDbEntry['PartialBillNr'] > 0 ? ".".$aDbEntry['PartialBillNr'] : "";
								$sFileIntro = GetFileNameIntro($aDbEntry['InvoiceFileNamePmsc']);
								$sButtonText = $sFileIntro."_".$sText.$sPartialBillInfo;

								if ($aDbEntry['PaidPmsc'] == "")
									$sStyle2 .= "color:#FF7000;font-weight:bold;";	// Orange Gruen 008000
								else
									$sStyle2 .= "color:#000000;font-weight:bold;";	// Schwarz

								$sText = "<input type='button' value='". $sButtonText ."' class='button_small' style='". $sStyle2 ."width:220px' onclick=\"javascript:OpenContract('". $nMenuID ."', '". $aDbEntry['ContractID'] ."', '". CONCLUDED_CONTRACTS ."');\">\n";
								break;

							case "DatePaid":
								$sText = $aDbEntry['DatePaidPmsc'];

								if ($sRoleId == "")					// Nur MRQ darf editieren
									$bEditField = $sMode == "edit" ? true : false;
								break;

							case "IssueDate":
								$sText = $aDbEntry['InvoiceDatePmsc'];
								break;

							case "Paid":
								$sStyle2 = "text-align:right;";

								if (($aDbEntry['PaidPmsc'] != "") && ($aDbEntry['PaidPmsc'] != $aDbEntry['InvoiceAmountPmsc']))
									$sStyle2 .= "color:#FF0000;font-weight:bold;";	// rot

								$sText = $aDbEntry['PaidPmsc'];
								$sText = myNumberFormat($sText, $nPostCurrency);

								if ($sRoleId == "")					// Nur MRQ darf editieren
									$bEditField = $sMode == "edit" ? true : false;

								break;

							case "View":
								$sText = "";
								$sViewButtonText = "View";
								$sFileNamePmsc = $nContractRefId."/".$aDbEntry['InvoiceFileNamePmsc'];

								if ($aDbEntry['InvoiceFileNamePmsc'] != "")
								{
									if ($aDbEntry['InvTyp'] == 'P')
										$sJsView = "onclick=\"javascript:OpenWindowShowInvoiceOnly('". $nContractRefId ."', '". $aDbEntry['InvoiceFileNamePmsc'] ."', '". $nId ."', '". $nFix ."');\"";
									else
										$sJsView = "onclick=\"javascript:OpenWindowShowFile('". $aDbEntry['InvoiceFileNamePmsc'] ."', '". $nContractRefId ."', '". $nId ."', '". $nFix ."');\"";

									$sText .=  "<input type='button' value='". $sViewButtonText ."' class='button_small' ". $sJsView .">\n";
									$sText .= "<input type='button' value='Proposal' class='button_small' onclick=\"javascript:OpenPricing('". $nMenuID ."', '". $nContractRefId ."', '". $nPricingId ."', '". CONCLUDED_CONTRACTS ."');\">\n";

									if ($bStorno == true)			// Storno ?
									{
										if ($aDbEntry['StornoFilenamePmsc'] != "")
										{
											$sJsStornoView = "onclick=\"javascript:OpenWindowShowInvoiceOnly('". $nContractRefId ."', '". $aDbEntry['StornoFilenamePmsc'] ."', '". $nId ."', '". $nFix ."');\"";
											$sText .= "<input type='button' value='Cancellation View' class='button_small' ". $sJsStornoView .">\n";
										}
										HtmlMakeInputField("ContractID", 	"hidden", "", $aDbEntry['ContractID'], true, "", "", "", 1);
										HtmlMakeInputField("ContractRefId", "hidden", "", $nContractRefId, true, "", "", "", 1);
										break;						// case verlassen
									}

									if ($sRoleId == CLIENT_MRQ)		// Nur MRQ darf editieren
									{
										if (($sMode == "edit") &&
											($sRoleTyp == "P") && 
											($sInvTyp == $aDbEntry['InvTyp'])  && 
											($nId == $sDsId))
										{
											$sJsEdit = "onclick=\"javascript:SaveInvoice('". $nId ."', 'P', '0', '". $aDbEntry['InvTyp'] ."', '". $nContractRefId ."');\"";
											$sText .= "<input type='button' value='Save' class='button_small' ". $sJsEdit .">\n";
											$sText .= "<input type='button' value='Cancel' class='button_small' ". $sJsCancel .">\n";
										}
										elseif (($sMode == "") &&
												($aDbEntry['PaidPmsc'] == "") &&
												($aBerechtigung[$nBerID]['RW'] == 1))
										{
											$sJsEdit	= "onclick=\"javascript:EditInvoice('". $nId ."', 'P', '". $aDbEntry['InvTyp'] ."');\"";
											$sText .= "<input type='button' value='Edit' class='button_small' ". $sJsEdit .">\n";

											$sJsStorno	= "onclick=\"javascript:StornoInvoice('". $nId ."', 'P', '". $aDbEntry['CompanyID'] ."', '". $aDbEntry['InvTyp'] ."', '". $nContractRefId ."');\"";
											$sText .= "<input type='button' value='Cancellation' class='button_small' ". $sJsStorno .">\n";

											$sJsResend = "onclick=\"javascript:ResendInvoice('". $nId ."', 'P', '". $aDbEntry['InvTyp'] ."');\"";
											$sText .= "<input type='button' value='Resend' class='button_small' style='width:60px' ". $sJsResend .">\n";
										}
									}
								}
								break;

							default:								// Alles andere default
								$sStyle2 = "";
								break;
						} // switch

						$sStyle = $sStyleFirst . $sStyle2;

						if (($sRoleTyp == "P") && 
							($sInvTyp == $aDbEntry['InvTyp'])  && 
							($nId == $sDsId)  &&
							($bEditField == true))
						{
							(($sFn == "DatePaid") && ($sText == "")) ? $sText = date('d.m.Y') : "";
							$sFn == 'Paid' ? $sJS = "onchange=\"javascript:CheckPaid(this, '". $aDbEntry['InvoiceAmountPmsc'] ."');\"" : $sJS = "";
							(($sFn == 'Paid') && ($sText == "")) ? $sText = myNumberFormat($aDbEntry['InvoiceAmountPmsc'], $nPostCurrency) : "";

							HtmlMakeInputField($sFn, "text", "", $sText, false, "", "", $sJS, 1);
							HtmlMakeInputField("InvAmount",		"hidden", "", $aDbEntry['InvoiceAmountPmsc'], true, "", "", "", 1);
							HtmlMakeInputField("ContractID", 	"hidden", "", $aDbEntry['ContractID'], true, "", "", "", 1);
							HtmlMakeInputField("ContractRefId", "hidden", "", $nContractRefId, true, "", "", "", 1);
							HtmlMakeInputField("InvoiceId", 	"hidden", "", $nId, true, "", "", "", 1);
						}
						else
							HtmlMakeLabel($sText, "norm_text", $sStyle);

					} // foreach

					$nZeile++;										// Zeilenzaehler erhoehen
					HtmlTrClose();									// TR schliessen
				}
			}

//---
//- Dritte Zeile MRQ
//---
			if ($bStorno == false)									// Kein Storno
			{
				if ($aDbEntry['InvoiceDateMrq'] == "")				// Kein Invoice Date
					$bDontShowMrq = true;							// Anzeige unterdruecken

				if (($nInvStatus == 1) &&							// Filter unpaid
					($aDbEntry['PaidMrq'] != ""))					// Betrag enthalten
					$bDontShowMrq = true;							// Anzeige unterdruecken

				if (($nInvStatus == 2) &&							// Filter paid
					($aDbEntry['PaidMrq'] == ""))					// Kein Betrag enthalten
					$bDontShowMrq = true;							// Anzeige unterdruecken

				if (($bDontShowMrq == false) &&						// Prov Invoice
					($aDbEntry['InvTyp'] == "P") &&					// 	mit Betrag 0
					($sRoleId != CLIENT_MRQ) &&						//	werden nur für MRQ
					($aDbEntry['InvoiceAmountMrq'] == 0))			//	angezeigt
					$bDontShowMrq = true;							// Anzeige unterdruecken
			}
			else
			{
				if (($bStorno == true) &&							// Storno
					($aDbEntry['InvoiceFileNameMrq'] == ""))		// Kein MRQ File vorhanden
					$bDontShowMrq = true;							// Anzeige unterdruecken
			}

			if (($sRoleId == CLIENT_MRQ) ||							// MRQ
				($sRoleId == CLIENT_PMSC))							// + PMSC darf diese sehen
			{
				if ($bDontShowMrq == false)
				{
					HtmlTrOpen();									// TR Oeffnen

					foreach ($aDbFields AS $sFn)
					{
						$nId			= $aDbEntry['InvoiceID'];	// Invoice ID
						$nContractRefId	= $aDbEntry['ID'];			// Contract Ref ID
						$nPricingId		= $aDbEntry['ConcludeWithPricingID'];	// Pricing ID
						$sStyle2		= "";						// Style
						$bEditField 	= false;					// Feld editierbar

						if ($nZeile % 2 == 0)
							$sStyleFirst = "background-color:Gainsboro;";
						else 
							$sStyleFirst = "background-color: #FFFFFF; ";

						if ($bStorno == true)							// Storno
							$sStyleFirst = "background-color:#FFFF00;";	// Zeile in Gelb

						$sFn != "" ? $sText = $aDbEntry[$sFn] : "";

						switch ($sFn)								// Auswerten den Feldnamens
						{
							case "Amount":
								$sText = $aDbEntry['InvoiceAmountMrq'];
								$sText = myNumberFormat($sText, $nPostCurrency);
								$sStyle2 = "text-align:right;";
								break;

							case "ContractID":
								$sPartialBillInfo =  $aDbEntry['PartialBillNr'] > 0 ? ".".$aDbEntry['PartialBillNr'] : "";
								$sFileIntro = GetFileNameIntro($aDbEntry['InvoiceFileNameMrq']);
								$sButtonText = $sFileIntro."_".$sText.$sPartialBillInfo;

								if ($aDbEntry['PaidMrq'] == "")
									$sStyle2 .= "color:#0000FF;font-weight:bold;";	// Blau Gruen 008000
								else
									$sStyle2 .= "color:#000000;font-weight:bold;";	// Schwarz

								$sText = "<input type='button' value='". $sButtonText ."' class='button_small' style='". $sStyle2 ."width:220px' onclick=\"javascript:OpenContract('". $nMenuID ."', '". $aDbEntry['ContractID'] ."', '". CONCLUDED_CONTRACTS ."');\">\n";
								break;

							case "DatePaid":
								$sText = $aDbEntry['DatePaidMrq'];

								if ($sRoleId == "")					// Nur MRQ darf editieren
									$bEditField = $sMode == "edit" ? true : false;
								break;

							case "IssueDate":
								$sText = $aDbEntry['InvoiceDateMrq'];
								break;

							case "Paid":
								$sStyle2 = "text-align:right;";

								if (($aDbEntry['PaidMrq'] != "") && ($aDbEntry['PaidMrq'] != $aDbEntry['InvoiceAmountMrq']))
									$sStyle2 .= "color:#FF0000;font-weight:bold;";

								$sText = $aDbEntry['PaidMrq'];
								$sText = myNumberFormat($sText, $nPostCurrency);

								if ($sRoleId == "")					// Nur MRQ darf editieren
									$bEditField = $sMode == "edit" ? true : false;

								break;

							case "View":
								$sText = "";
								$sViewButtonText = "View";
								$sFileNamePmsc = $nContractRefId."/".$aDbEntry['InvoiceFileNameMrq'];

								if ($aDbEntry['InvoiceFileNameMrq'] != "")
								{
									$sJsView = "onclick=\"javascript:OpenWindowShowInvoiceOnly('". $nContractRefId ."', '". $aDbEntry['InvoiceFileNameMrq'] ."', '". $nId ."', '". $nFix ."');\"";
									$sText .= "<input type='button' value='". $sViewButtonText ."' class='button_small' ". $sJsView .">\n";
									$sText .= "<input type='button' value='Proposal' class='button_small' onclick=\"javascript:OpenPricing('". $nMenuID ."', '". $nContractRefId ."', '". $nPricingId ."', '". CONCLUDED_CONTRACTS ."');\">\n";

									if ($bStorno == true)			// Storno ?
									{
										if ($aDbEntry['StornoFilenameMrq'] != "")
										{
											$sJsStornoView = "onclick=\"javascript:OpenWindowShowInvoiceOnly('". $nContractRefId ."', '". $aDbEntry['StornoFilenameMrq'] ."', '". $nId ."', '". $nFix ."');\"";
											$sText .= "<input type='button' value='Cancellation View' class='button_small' ". $sJsStornoView .">\n";
										}
										HtmlMakeInputField("ContractID", 	"hidden", "", $aDbEntry['ContractID'], true, "", "", "", 1);
										HtmlMakeInputField("ContractRefId", "hidden", "", $nContractRefId, true, "", "", "", 1);
										break;						// case verlassen
									}

									if ($sRoleId == CLIENT_MRQ)		// Nur MRQ darf editieren
									{
										if (($sMode == "edit") &&
											($sRoleTyp == "M") && 
											($sInvTyp == $aDbEntry['InvTyp'])  && 
											($nId == $sDsId))
										{
											$sJsEdit = "onclick=\"javascript:SaveInvoice('". $nId ."', 'M', '0', '". $aDbEntry['InvTyp'] ."', '". $nContractRefId ."');\"";
											$sText .= "<input type='button' value='Save' class='button_small' ". $sJsEdit .">\n";
											$sText .= "<input type='button' value='Cancel' class='button_small' ". $sJsCancel .">\n";
										}
										elseif (($sMode == "") &&
												($aDbEntry['PaidMrq'] == "") &&
												($aBerechtigung[$nBerID]['RW'] == 1))
										{
											$sJsEdit = "onclick=\"javascript:EditInvoice('". $nId ."', 'M', '". $aDbEntry['InvTyp'] ."');\"";
											$sText .= "<input type='button' value='Edit' class='button_small' ". $sJsEdit .">\n";

											$sJsStorno	= "onclick=\"javascript:StornoInvoice('". $nId ."', 'M', '". $aDbEntry['CompanyID'] ."', '". $aDbEntry['InvTyp'] ."', '". $nContractRefId ."');\"";
											$sText .= "<input type='button' value='Cancellation' class='button_small' ". $sJsStorno .">\n";

											$sJsResend = "onclick=\"javascript:ResendInvoice('". $nId ."', 'M', '". $aDbEntry['InvTyp'] ."');\"";
											$sText .= "<input type='button' value='Resend' class='button_small' style='width:60px' ". $sJsResend .">\n";
										}
									}
								}
								break;

							default:								// Alles andere default
								$sStyle2 = "";
								break;
						} // switch

						$sStyle = $sStyleFirst . $sStyle2;

						if (($sRoleTyp == "M") && 
							($sInvTyp == $aDbEntry['InvTyp'])  && 
							($nId == $sDsId)  &&
							($bEditField == true))
						{
							(($sFn == "DatePaid") && ($sText == "")) ? $sText = date('d.m.Y') : "";
							$sFn == 'Paid' ? $sJS = "onchange=\"javascript:CheckPaid(this, '". $aDbEntry['InvoiceAmountMrq'] ."');\"" : $sJS = "";
							(($sFn == 'Paid') && ($sText == "")) ? $sText = myNumberFormat($aDbEntry['InvoiceAmountMrq'], $nPostCurrency) : "";

							HtmlMakeInputField($sFn, "text", "", $sText, false, "", "", $sJS, 1);
							HtmlMakeInputField("InvAmount",		"hidden", "", $aDbEntry['InvoiceAmountMrq'], true, "", "", "", 1);
							HtmlMakeInputField("ContractID", 	"hidden", "", $aDbEntry['ContractID'], true, "", "", "", 1);
							HtmlMakeInputField("ContractRefId", "hidden", "", $nContractRefId, true, "", "", "", 1);
							HtmlMakeInputField("InvoiceId", 	"hidden", "", $nId, true, "", "", "", 1);
						}
						else
							HtmlMakeLabel($sText, "norm_text", $sStyle);

					} // foreach

					$nZeile++;										// Zeilenzaehler erhoehen
					HtmlTrClose();									// TR schliessen
				}
			}

		} // foraech
	} // foreach
	HtmlTabHeaderFoot();											// Tabelle schliessen
} // UnpaidInvoicesOut()


//---------------------------------------------------------------------------
//- Name		:	CheckBills												-
//- Descript	:	Invoice Daten fuer Storno aus DB lesen					-
//- Args		:	(string) $sDsId			- Datensatz ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	18.07.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function CheckBills($sDsId)
{
	$sSql = "	SELECT 		FilenameSo
							, InvoiceDateSo
							, FilenamePmsc
							, InvoiceDatePmsc
							, FilenameMrq
							, InvoiceDateMrq
							, StornoKz
				FROM 		InvoiceFinal
				WHERE		ID = ". $sDsId ."
		;";
	//ProtocN("UnpaidInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();												// Neues DB Object
	$aBills = $db->GetDBAssoc($sSql);								// Query
	unset($db);														// DB Object zerstoeren
	return $aBills;													// Array zurueck geben
} // CheckBills()


//---------------------------------------------------------------------------
//- Name		:	CompleteContract										-
//- Descript	:	Contract auf Complete setzen							-
//- Args		:	(int)	 $nSetComplId		- Contract Ref ID			-
//- Ret-Values	:	(string) $sMsg				- Fehlertext				-
//- created		:	 1.04.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function CompleteContract($nSetComplId)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";														// Fehlerstring

	if ($nSetComplId == 0)											// Wenn keine ID
		return $sMsg;												// sorort zurueck

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
	}

	$sSqlCompl = "	UPDATE 	Contracts
					SET		Completed = CURRENT_TIMESTAMP
					WHERE	ID	= ". $nSetComplId ."
				;";
	//ProtocN("UnpaidInvoices: sSqlCompl", $sSqlCompl, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
 		$db 		= new db();										// Neues DB Objekt
 		$aDbResult	= $db->execute($sSqlCompl);						// DB Query
 		unset($db);													// DB Objekt zerstoeren

		if ($aDbResult == false)									// Fehler beim Speichern
		{
			ProtocN("UnpaidInvoices: Problems occurred when saving", $sSqlCompl, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "UnpaidInvoices: Problems occurred when saving complete<br>";
		}
	}
	else
		ProtocN("UnpaidInvoices: sSqlCompl", $sSqlCompl, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;													// Zurueck mit Fehlertext
} // CompleteContract()


//---------------------------------------------------------------------------
//- Name		:	CopyStornoEntry											-
//- Descript	:	Storno Datensatz kopieren und markieren					-
//- Args		:	(string) $sDsId			- Datensatz ID					-
//-					(string) $sRoleTyp		- Role Typ						-
//-					(string) $sStornoKz		- Storno Kennzeichen			-
//- Ret-Values	:	keine (void)											-
//- created		:	18.07.2018 - B. Fischer									-
//- change		:	17.09.2018 - B. Fischer									-
//-						- $nApproved eingebunden							-
//-						- $nSend eingebunden								-
//-						- GetSoInvData() eingebunden						-
//-						- Bei PA oder MRQ Storno - So Daten uebernehmen		-
//-					21.05.2019 - B. Fischer									-
//-						- PartialBillNr zugefuegt							-
//---------------------------------------------------------------------------

function CopyStornoEntry($sDsId, $sRoleTyp, $sStornoKz)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$aMsg 		= [];											// Message Array
	$nLocked	= 0;												// Locked
	$nDefIdx	= 1;												// Default Index

	$nLocked	= $sRoleTyp == 'S' ? 0 : 1;							// Nur bei SO loeschen, sonst setzen
	$nApproved	= $sRoleTyp == 'S' ? 0 : 1;							// Nur bei SO loeschen, sonst setzen
	$nSend		= $sRoleTyp == 'S' ? 0 : 1;							// Nur bei SO loeschen, sonst setzen

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");

	$db 		= new db();											// Neues DB Object


//---
//- DB Eintrag -> InvoiceFinal kopieren
//---
	$sStornoKz  = $sStornoKz == "" ? 'A' : chr(ord($sStornoKz) + 1);	// A oder naechsten Buchstaben erzeugen
	$sSqlCopy	= " INSERT INTO InvoiceFinal
					SELECT 		ID = null
								, PricingID
								, ContractRefID
								, FilenameSo = null
								, InvoiceDateSo = null
								, SeenSo = null
								, FilenamePmsc = null
								, InvoiceDatePmsc = null
								, SeenPmsc = null
								, FilenameMrq = null
								, InvoiceDateMrq = null
								, SeenMrq = null
								, Issued
								, InvoiceAmountSo
								, InvoiceAmountPmsc
								, InvoiceAmountMrq
								, PaidSo = null
								, DatePaidSo = null
								, PaidPmsc = null
								, DatePaidPmsc = null
								, PaidMrq = null
								, DatePaidMrq = null
								, FixCost
								, SecTeamLeaderUsd24Anz
								, SecTeamLeaderUsd24
								, SecTeamMembersUsd24Anz
								, SecTeamMembersUsd24
								, SecTeamTimeDez
								, SecTeamTime
								, SecTeamDays
								, SecTeamSum
								, SecTeamStandByLeaderUsd24
								, SecTeamStandByMemberUsd24
								, SecTeamStandByTimeDez
								, SecTeamStandByTime
								, SecTeamStandbyDays
								, SecTeamStandBySum
								, LockStandbyTimeDez
								, LockStandbyTime
								, LockStandbyTimeSum
								, SecTeamPriceUp2Days
								, SecTeamLumpSum
								, MobiliTravel
								, MobiliFlight
								, MobiliHotel
								, MobiliVisa
								, MobiliFees
								, MobiliAgency
								, MobiliTransport
								, MobiliCustoms
								, MobiliOther
								, MobiliSum
								, MobiliLumpsum
								, DemobiliTravel
								, DemobiliFlight
								, DemobiliHotel
								, DemobiliVisa
								, DemobiliFees
								, DemobiliAgency
								, DemobiliTransport
								, DemobiliCustoms
								, DemobiliOther
								, DemobiliSum
								, DemobiliLumpsum
								, Other1Text
								, Other1
								, Other2Text
								, Other2
								, Other3Text
								, Other3
								, Other4Text
								, Other4
								, Other5Text
								, Other5
								, Other6Text
								, Other6
								, OtherSum
								, OtherLumpsum
								, TrOther1Text
								, TrOtherAnz1
								, TrOtherEach1
								, TrOther1
								, TrOther2Text
								, TrOtherAnz2
								, TrOtherEach2
								, TrOther2
								, TrOther3Text
								, TrOtherAnz3
								, TrOtherEach3
								, TrOther3
								, TrOther4Text
								, TrOtherAnz4
								, TrOtherEach4
								, TrOther4
								, TrOther5Text
								, TrOtherAnz5
								, TrOtherEach5
								, TrOther5
								, TrOther6Text
								, TrOtherAnz6
								, TrOtherEach6
								, TrOther6
								, TrOtherSum
								, TrOtherLumpsum
								, FinalAddText1
								, FinalAddSum1
								, TaxExemption
								, TaxDutyText
								, TaxDutyPercent
								, TaxDutySum
								, GrandTotal
								, GrandTotalExpected
								, DiffProz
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
								, TermsChanged
								, EmbarkationPoint
								, DisembarkationPoint
								, BoardingDateTime
								, DropOffDateTime
								, Canceled
								, ". $nLocked ."
								, ". $nApproved ."
								, ". $nSend ."
								, 0
								, '". $sStornoKz ."'
								, StornoFilenameSo
								, StornoDateSo
								, StornoFilenamePmsc
								, StornoDatePmsc
								, StornoFilenameMrq
								, StornoDateMrq
								, PartialBillNr

					FROM	InvoiceFinal
					WHERE	ID = ". $sDsId ."
			;";
	//ProtocN("UnpaidInvoices: sSqlCopy", $sSqlCopy, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)										// Debug deaktiviert
	{
		$aDbResult	= $db->execute($sSqlCopy);						// Query
		$aMsg['NewId'] = $db->insert_id();							// Neue Invoice ID merken

		if ($aDbResult == false)									// Fehler
		{
			ProtocN("UnpaidInvoices: Problems occurred when saving", $sSqlCopy, false, __FUNCTION__, __LINE__, "Err.log");
			$aMsg['Err'] .= "UnpaidInvoices: Problems occurred when saving <br>";
		}
	}
	else															// Debug Aktiv
		ProtocN("UnpaidInvoices: sSqlCopy", $sSqlCopy, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	unset($db);														// DB Object zerstoeren


//---
//- Alten Eintrag aendern
//---
	$sSql = "	UPDATE	InvoiceFinal
				SET		Storno = 1
				WHERE	ID = ". $sDsId ."
			;";
	//ProtocN("UnpaidInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("UnpaidInvoices: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$aMsg['Err'] .= "UnpaidInvoices: Problems occurred when saving <br>";
		}
	}
	else
		ProtocN("UnpaidInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- Bei PA oder MRQ - So Daten uebernehmen
//---
	if ($sRoleTyp != 'S')
	{
		$aSoInvData = GetSoInvData($sDsId);
		$sSql = "	UPDATE	InvoiceFinal
					SET		FileNameSo 		= '". $aSoInvData[$nDefIdx]['FileNameSo'] ."'
							, InvoiceDateSo = '". $aSoInvData[$nDefIdx]['InvoiceDateSo'] ."'
					WHERE	ID = ". $aMsg['NewId'] ."
			;";
		//ProtocN("UnpaidInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			unset($db);

			if ($aDbResult == false)
			{
				ProtocN("UnpaidInvoices: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
				$aMsg['Err'] .= "UnpaidInvoices: Problems occurred when saving <br>";
			}
		}
		else
			ProtocN("UnpaidInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	}
	return $aMsg;
} // CopyStornoEntry()



//---------------------------------------------------------------------------
//- Name		:	CreateSortOptions										-
//- Descript	:	Array mit Sortieroptionen fuer Assoc Array erzeugen		-
//- Args		:	(string) $sDbOrder		- Sortierfolge					-
//- Ret-Values	:	(array)	 $aSortOptions	- Sortieroptionen				-
//- created		:	16.09.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function CreateSortOptions($sDbOrder)
{
	$aSortOptions = [];
 switch ($sDbOrder)
	{
		case "UnpaidInvoices":
			$aSortOptions[0]['name'] = 'IssuedSearch';							// Sortieren nach
			$aSortOptions[0]['sort'] = "ASC";									// Aufsteigend  
			$aSortOptions[0]['case'] = "TRUE"; 
			break;
	} // switch

	return $aSortOptions;
} // CreateSortOptions()


//---------------------------------------------------------------------------
//- Name		:	CreateStorno											-
//- Descript	:	Storno File erzeugen									-
//- Args		:	(int)	 $nInvoiceId		- Invoice ID				-
//-					(int)	 $nContractRefId	- Contract Ref ID			-
//-					(string) $sType				- Storno Typ				-
//-					(array)	 $aPostData			- Post Daten Array			-
//- Ret-Values	:	keine (void)											-
//- created		:	19.07.2018 - B. Fischer									-
//- change		:	27.09.2018 - B. Fischer									-
//-						- SendEmailAlert(17) eingebunden					-
//-					15.11.2018 - B. Fischer									-
//-						- $sRole getauscht (PMSC=mail an -> Reeder)			-
//---------------------------------------------------------------------------

function CreateStorno($nInvoiceId, $nContractRefId, $sType, $aPostData)
{
	$sFileDbKey = null;
 $sDateDbKey = null;
 $sRole = null;
 global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sDefaultFileName	= '.pdf';									// PDF Extension

	$sPath				= "Documents/Contracts/".$nContractRefId;	// Path
	$pdf  				= new PDF();								// Neues PDF Object

	switch ($sType)
	{
		case 'So':
			$sDefaultFileName = "CE_INV_".$nInvoiceId.$sDefaultFileName;	// Default Filenamen anlegen
			$sFileDbKey = "StornoFilenameSo";								// Storno File
			$sDateDbKey = "StornoDateSo";									// Storno Date
			$sRole = CLIENT_PMSC;											// Role zuweisen
			break;
		case 'Pmsc':
			$sDefaultFileName = "CE_PA_".$nInvoiceId.$sDefaultFileName;		// Default Filenamen anlegen
			$sFileDbKey = "StornoFilenamePmsc";								// Storno File
			$sDateDbKey = "StornoDatePmsc";									// Storno Date
			$sRole = CLIENT_REEDER;											// Role zuweisen
			break;
		case 'Mrq':
			$sDefaultFileName = "CE_MRQ_".$nInvoiceId.$sDefaultFileName;	// Default Filenamen anlegen
			$sFileDbKey = "StornoFilenameMrq";								// Storno File
			$sDateDbKey = "StornoDateMrq";									// Storno Date
			$sRole = CLIENT_MRQ;											// Role zuweisen
			break;
	} // switch

	$sFilename	= GetRandFilename($sDefaultFileName);				// Filenamen erzeugen
	$sDestFile	= $sPath.'/'.$sFilename;							// Zielverzeichnis
	CreatePdfStorno($pdf, $nInvoiceId, $nContractRefId, $sType);	// PDF erzeugen
	$pdf->Output($sDestFile, "F");									// PDF File speichern

	$sSqlStorno = "	UPDATE 	InvoiceFinal
					SET		". $sFileDbKey ."	= '". $sFilename ."'
							, ". $sDateDbKey ."	= CURRENT_TIMESTAMP

					WHERE	ID	= ". $nInvoiceId ."
							AND ContractRefID = ". $nContractRefId ."
				;";
	//ProtocN("UnpaidInvoices: sSqlStorno", $sSqlStorno, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSqlStorno);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("UnpaidInvoices: sSqlStorno", $sSqlStorno, false, __FUNCTION__, __LINE__, "Err.log");
		}
		else
		{
			$aAddArgs = [];									// Argumentenarray anlegen
			$aAddArgs['Path'] 		= $sPath;						// Pfad -> array
			$aAddArgs['FileName']	= $sFilename;					// Invoice -> array
			$aAddArgs['InvoiceId']	= $nInvoiceId;					// Invoice Id -> array
			SendEmailAlert(17, $nContractRefId, "", $sRole, __FUNCTION__, __LINE__, $aAddArgs); // 17 = Storno Alert
		}
	}
	else
		ProtocN("UnpaidInvoices: sSqlStorno", $sSqlStorno, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

} // CreateStornoPdf()


//---------------------------------------------------------------------------
//- Name		:	GetInvoicesData											-
//- Descript	:	Invoices aus DB lesen (Provisional + Final)				-
//- Args		:	(string) $sRoleID		- Role ID						-
//-					(int)	 $nCompanyID	- Company ID 					-
//-					(string) $sDateFrom		- Liste ab Datum				-
//-					(string) $sDateTo		- Liste bis Datum				-
//-					(string) $sSearchFor	- Suchstring					-
//-					(int)	 $nSo			- ShipOwner (ID)				-
//-					(int)	 $nPmsc			- PMSC (ID)						-
//- Ret-Values	:	(array)  $aInvoices		- Array mit Invoices			-
//- created		:	27.08.2013 - B. Fischer									-
//- change		:	29.10.2013 - B. Fischer									-
//-						- Getrennte Filename bei So + Pmsc auslesen			-
//-					12.02.2014 - B. Fischer									-
//-						- ORDER auf IssuedSearch geaendert					-
//-						- InvoiceAmountMrq, DatePaidMrq, InvoiceDateMrq +	-
//-							FixCost zugefuegt								-
//-				 	 1.04.2014 - B. Fischer									-
//-						- $sSearchFor  zugefuegt							-
//-					30.04.2014 - B. Fischer									-
//-						- $nSo zugefuegt									-
//-						- case CLIENT_MRQ zugefuegt							-
//-					22.10.2014 - B. Fischer									-
//-						- $sAddFinalLocked zugefuegt						-
//-					28.08.2018 - B. Fischer									-
//-						- $nPmsc zugefuegt									-
//-					17.09.2018 - B. Fischer									-
//-						- $nInvStatus zugefuegt	 (Storno filtern)			-
//-					20.09.2019 - B. Fischer									-
//-						- PartialBillNr eingebunden							-
//---------------------------------------------------------------------------

function GetInvoicesData($sRoleId, $nCompanyID, $sDateFrom, $sDateTo, $sSearchFor, $nSo, $nPmsc, $nInvStatus, $sInvArt = '')
{
	global $nReminderDays;

	$sAddWhere 		= "";
	$aOpenInvoices	= [];

	switch ($sRoleId)
	{
		case CLIENT_MRQ:
			if ($nSo > 0)
				$sAddWhere = " AND c.CompanyID = ". $nSo ." ";
			elseif ($nPmsc > 0)
				$sAddWhere = " AND c.fk_pmsc = ". $nPmsc ." ";
			break;

		case CLIENT_PMSC:
			$sAddWhere = " AND c.fk_pmsc = ". $nCompanyID ." ";
			break;

		case CLIENT_REEDER:
		case \CLIENT_BROKER:
			$sAddWhere = " AND c.CompanyID = ". $nCompanyID ." ";
			break;
	} // switch

	if ($sDateFrom != "")
	{
		$sDateFrom = Date2SearchDate($sDateFrom);
		$sAddWhere .= " AND DATE_FORMAT(i.Issued, '%Y%m%d')	>= ". $sDateFrom ."";

	}

	if ($sDateTo != "")
	{
		$sDateTo = Date2SearchDate($sDateTo);
		$sAddWhere .= " AND DATE_FORMAT(i.Issued, '%Y%m%d')	<= ". $sDateTo ."";
	}

	if ($sSearchFor != "")
	{
		$sAddWhere .= "	AND (c.ContractID like '%". $sSearchFor ."%'
							OR c.VesselName like '%". $sSearchFor ."%'
							OR c.IMO like '%". $sSearchFor ."%'
							OR lc.Name like '%". $sSearchFor ."%')
					  ";
	}

	if ($nInvStatus == 3)											// Storno
		$sAddWhere .= " AND Storno = 1";
	elseif ($nInvStatus != 0)										// Paid / Unpaid ohne Storno
		$sAddWhere .= " AND Storno = 0";


	$aTables = ['InvoiceProvisional', 'InvoiceFinal'];

	foreach ($aTables AS $sTable)
	{
		$sInvoiceTyp = $sTable == "InvoiceProvisional" ? "P" : "F";

		if ($sInvoiceTyp == "F")
		{
			$sAddFinalLocked = ", Locked 		AS FinalLocked
								, i.Approved	AS	InvApproved";
		}
		else
		{
			$sAddFinalLocked = ", 0 AS FinalLocked";
		}

		$sSql	= "	SELECT		c.* 
								, lv.IMO										AS	IMO 
								, lc.Name										AS	CompanyName 
								, lc2.Name										AS	PmscName 

								, i.ID											AS	InvoiceID
								, i.FixCost										AS	FixCost
								, '". $sInvoiceTyp ."' 							AS 	InvTyp
								, i.ContractRefID								AS	ContractRefID 
								, i.InvoiceAmountSo								AS	InvoiceAmountSo
								, i.InvoiceAmountPmsc							AS	InvoiceAmountPmsc
								, i.InvoiceAmountMrq							AS	InvoiceAmountMrq
								, i.PaidSo										AS	PaidSo
								, i.PaidPmsc									AS	PaidPmsc
								, i.PaidMrq										AS	PaidMrq
								, i.FilenameSo									AS	InvoiceFileNameSo
								, i.FilenamePmsc								AS	InvoiceFileNamePmsc
								, i.FilenameMrq									AS	InvoiceFileNameMrq
								, i.Storno										AS	Storno
								, i.StornoKz									AS	StornoKz
								, i.StornoFilenameSo							AS	StornoFilenameSo
								, i.StornoDateSo								AS	StornoDateSo
								, i.StornoFilenamePmsc							AS	StornoFilenamePmsc
								, i.StornoDatePmsc								AS	StornoDatePmsc
								, i.StornoFilenameMrq							AS	StornoFilenameMrq
								, i.StornoDateMrq								AS	StornoDateMrq
								, i.PartialBillNr								AS	PartialBillNr

								". $sAddFinalLocked ."

								, DATE_FORMAT(i.InvoiceDateSo, '%d.%m.%Y')		AS	InvoiceDateSo
								, DATE_FORMAT(i.InvoiceDatePmsc, '%d.%m.%Y')	AS	InvoiceDatePmsc
								, DATE_FORMAT(i.InvoiceDateMrq, '%d.%m.%Y')		AS	InvoiceDateMrq
								, DATE_FORMAT(i.StornoDateSo, '%d.%m.%Y')		AS	StornoDateSo
								, DATE_FORMAT(i.StornoDatePmsc, '%d.%m.%Y')		AS	StornoDatePmsc
								, DATE_FORMAT(i.StornoDateMrq, '%d.%m.%Y')		AS	StornoDateMrq
								, DATE_FORMAT(Issued, '%d.%m.%Y')				AS	IssueDate
								, DATE_FORMAT(Issued, '%Y%m%d')					AS	IssuedSearch
								, DATE_FORMAT(DatePaidSo, '%d.%m.%Y')			AS	DatePaidSo
								, DATE_FORMAT(DatePaidPmsc, '%d.%m.%Y')			AS	DatePaidPmsc
								, DATE_FORMAT(DatePaidMrq, '%d.%m.%Y')			AS	DatePaidMrq

								, DATE_FORMAT(DATE_ADD(InvoiceDateSo, INTERVAL ". $nReminderDays ." DAY), '%d.%m.%Y')	AS	DueDate
								, CASE	WHEN	(DATEDIFF(CURRENT_TIMESTAMP, DATE_ADD(InvoiceDateSo, INTERVAL ". $nReminderDays ." DAY)) > 0)
									THEN	1
									ELSE	0
									END																					AS	InvDue 

					FROM		". $sTable ."									AS	i
					LEFT JOIN	Contracts										AS	c	ON	c.ID	= i.ContractRefID 
					LEFT JOIN	lov_vessels										AS	lv	ON	lv.IMO	= c.IMO 
					LEFT JOIN	lov_clients										AS	lc	ON	lc.ID	= c.CompanyID 
					LEFT JOIN	lov_clients										AS	lc2	ON	lc2.ID	= c.fk_pmsc 
					WHERE		i.Canceled IS NULL
								AND i.Send = 1
							". $sAddWhere ."
					ORDER BY	IssuedSearch  
				;";
		//ProtocN("UnpaidInvoices: GetInvoicesData (". $sTable ."): sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db  		= new db();
		$aInvoices	= $db->GetDBAssoc($sSql);
		unset($db);

 		if ((is_countable($aInvoices) ? count($aInvoices) : 0) > 0)
 		{
			$aOpenInvoices[] = $aInvoices;
 		}
	} // foreach

	return $aOpenInvoices;
} // GetInvoicesData()


//---------------------------------------------------------------------------
//- Name		:	GetReminderDues											-
//- Descript	:	Reminder Due pruefen									-
//- Args		:	(int) 	$nContractRefId		- Client ID					-
//-					(int)	$nInvoiceId			- Invoice ID				-
//- Ret-Values	:	(array)	$aReminder			- Reminder Daten			-
//- created		:	20.08.2015 - B. Fischer									-
//- change		:	 4.01.2016 - B. Fischer									-
//-						- SortDate eingebunden								-
//---------------------------------------------------------------------------

function GetReminderDues($nContractRefId, $nInvoiceId)
{
	global $nReminderDays;
	$nDefIdx	= 1;
	$bRetValue	= false;

	$sSql = "	SELECT		ID
							, DATE_FORMAT(SendDate, '%d.%m.%Y')		AS	SendDate
							, DATE_FORMAT(SendDate, '%Y%m%d') 		AS SortDate
							, CASE	WHEN	(DATEDIFF(CURRENT_TIMESTAMP, DATE_ADD(SendDate, INTERVAL ". $nReminderDays ." DAY)) > 0)
							THEN	1
							ELSE	0
							END										AS	InvDue
				FROM		Reminder
				WHERE 		ContractRefID = ". $nContractRefId ."
							AND InvoiceID = ". $nInvoiceId ."
							AND SendDate IS NOT NULL
				ORDER BY	SortDate DESC
				LIMIT 		1
			;";
	//ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 		= new db();
	$aReminder	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aReminder;
} // GetReminderDues()


//---------------------------------------------------------------------------
//- Name		:	GetSoInvData											-
//- Descript	:	So Invoice Daten aus DB lesen							-
//- Args		:	(int) 	$nDsId			- Invoice ID					-
//- Ret-Values	:	(array)	$aSoInvData		- Array mit Invoice Daten von So-
//- created		:	17.09.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetSoInvData($nDsId)
{
	$aSoInvData = [];

	$sSql 		= "	SELECT	FileNameSo
							, InvoiceDateSo
							, PaidSo
							, DatePaidSo
					FROM 	InvoiceFinal
					WHERE 	ID = '". $nDsId ."'
				;";
	//ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aSoInvData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aSoInvData;
} // GetSoInvData()


//---------------------------------------------------------------------------
//- Name		:	InvoiceResend											-
//- Descript	:	Invoices Resend erzeugt die Rechnung mit aktuellen		-
//-						Stammdaten aus DB neu und traegt das neue PDF		-
//-						File in die DB ein									-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//-					(string) $sRoleTyp		- Role Typ						-
//-					(string) $sInvTyp		- Invoice Typ					-
//-					(string) $sDsId			- Datensatz ID					-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	29.01.2015 - B. Fischer									-
//- change		:	11.08.2015 - B. Fischer									-
//-						- Neues Invoice Verfahren eingebunden				-
//-						- SendEmailAlert() eingebunden						-
//---------------------------------------------------------------------------

function InvoiceResend($aPostData, $sRoleTyp, $sInvTyp, $sDsId)
{
	$aInvoiceAmount = [];
 $sMsg = null;
 $sRole = null;
 global $bSqlExecAUS;											// Globaler Schalter fuer Speichern

	$aInvoice = [];
	$nDefIdx = 1;													// Default Index
	$sDefaultFileName	= '.pdf';									// PDF Extension

	$sTable = $sInvTyp == "P" ? "InvoiceProvisional" : "InvoiceFinal";

	$sSql	= "	SELECT		*
				FROM		". $sTable ."
				WHERE		ID = ". $sDsId ."
			 ;";
	//ProtocN("UnpaidInvoices: InvoiceResend (". $sTable ."): sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aInvoice	= $db->GetDBAssoc($sSql);
	unset($db);

	//DebugArray($aInvoice, "UnpaidInvoices - ". __FUNCTION__ ." - ". __LINE__ ." - aInvoice", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	$bFinal = $sInvTyp == "P" ? 0 : 1;
	$bNewInvoice = $bFinal == 1 ? IsFinalInvoiceApproved($sDsId) : false;	// Neues / altes Invoice Verfahren (Neue werden approved) ?
 	$pdf = new PDF();

 	if ($sRoleTyp == "M")											// MRQ Invoice
 	{
 		$aInvoiceAmount = [];
 		$aInvoiceAmount['InvoiceReceived']	= $aInvoice[$nDefIdx]['PaidSo'];
 		$aInvoiceAmount['DiffProz']			= $aInvoice[$nDefIdx]['DiffProz'];
 		$aInvoiceAmount['InvoiceAmountMrq']	= $aInvoice[$nDefIdx]['InvoiceAmountMrq'];
 		$aInvoiceAmount['InvoiceAmountSo']	= $aInvoice[$nDefIdx]['InvoiceAmountSo'];
 		$aInvoiceAmount['InvoiceAmountPmsc']= $aInvoice[$nDefIdx]['InvoiceAmountPmsc'];

 		if ($bNewInvoice == true)									// Neues Invoice Verfahren
 		{
 			CreatePdfInvoiceMrqFinal($pdf, $aInvoice[$nDefIdx]['ID'], $aInvoice[$nDefIdx]['ContractRefID'], true, false, true);	// Invoicd -> MRQ PMSC
	 		$sDefaultFileName = "MRQ_".$aInvoice[$nDefIdx]['ID'].$sDefaultFileName;	// Default Filenamen anlegen
 		}
 		else														// Altes Invoice Verfahren
 		{
	 		CreateInvoiceMrq2PmscPdf($pdf, $aInvoiceAmount, $aInvoice[$nDefIdx]['ID'], $aInvoice[$nDefIdx]['ContractRefID'], $bFinal, false, true);

	 		if ($bFinal == 0)											// Preliminary Invoice
	 			$sDefaultFileName = "MPInv_".$aInvoice[$nDefIdx]['ID'].$sDefaultFileName;	// Default Filenamen anlegen
	 		else														// Final Invoice
	 			$sDefaultFileName = "MFInv_".$aInvoice[$nDefIdx]['ID'].$sDefaultFileName;	// Default Filenamen anlegen
 		}

		$sInvoiceDateDbField = "InvoiceDateMrq";
		$sFileNameDbField = "FilenameMrq";
 	}
 	elseif ($sRoleTyp == "S")										// SO Invoice 
 	{
 		if ($bNewInvoice == true)									// Neues Invoice Verfahren
 		{
 			$aInvoiceAmount = CreatePdfInvoiceSoFinal($pdf, $aInvoice[$nDefIdx]['ID'], $aInvoice[$nDefIdx]['ContractRefID'], true, false);	// Invoice -> SM
	 		$sDefaultFileName = "INV_".$aInvoice[$nDefIdx]['ID'].$sDefaultFileName;	// Default Filenamen anlegen
 		}
 		else														// Altes Invoice Verfahren
 		{
		 	if ($bFinal == 0)										// Preliminary Invoice
		 	{
				$aInvoiceAmount = CreateInvoiceSoPdf($pdf, $aInvoice[$nDefIdx]['ID'], $aInvoice[$nDefIdx]['ContractRefID'], $bFinal, false, true);
	 			$sDefaultFileName = "PInv_".$aInvoice[$nDefIdx]['ID'].$sDefaultFileName;	// Default Filenamen anlegen
		 	}
		 	else													// Final Invoice
		 	{
				$aInvoiceAmount = CreateInvoiceSoFinalPdf($pdf, $aInvoice[$nDefIdx]['ID'], $aInvoice[$nDefIdx]['ContractRefID'], $bFinal, false, true);
	 			$sDefaultFileName = "FInv_".$aInvoice[$nDefIdx]['ID'].$sDefaultFileName;	// Default Filenamen anlegen
		 	}
 		}

		$sInvoiceDateDbField = "InvoiceDateSo";
		$sFileNameDbField = "FilenameSo";
 	}
 	else 															// PMSC Invoice
 	{
 		if ($bNewInvoice == true)									// Neues Invoice Verfahren
 		{
 			$aInvoiceAmount = CreatePdfInvoicePmscFinal($pdf, $aInvoice[$nDefIdx]['ID'], $aInvoice[$nDefIdx]['ContractRefID'], true, false, true);	// Invoice -> PMSC
			$sDefaultFileName = "PA_".$aInvoice[$nDefIdx]['ID'].$sDefaultFileName;	// Default Filenamen anlegen
 		}
 		else														// Altes Invoice Verfahren
 		{
			$aInvoiceAmount = CreateInvoicePmscPdf($pdf, $aInvoice[$nDefIdx]['ID'], $aInvoice[$nDefIdx]['ContractRefID'], $bFinal, false, true);

			if ($bFinal == 0)											// Preliminary Invoice
				$sDefaultFileName = "PInv_".$aInvoice[$nDefIdx]['ID'].$sDefaultFileName;	// Default Filenamen anlegen
			else
				$sDefaultFileName = "FInv_".$aInvoice[$nDefIdx]['ID'].$sDefaultFileName;	// Default Filenamen anlegen
 		}

	 	$sInvoiceDateDbField = "InvoiceDatePmsc";
	 	$sFileNameDbField = "FilenamePmsc";
 	}

	$sFilename		  = GetRandFilename($sDefaultFileName);			// Filenamen erzeugen
 	$sPath			  = "Documents/Contracts/".$aInvoice[$nDefIdx]['ContractRefID'];
 	$sDestFile		  = $sPath.'/'.$sFilename;						// Zielverzeichnis

 	if (!is_dir($sPath))											// Wenn Verzeichnis noch noch nicht vorhanden
 		@mkdir($sPath, 0777);										// Anlegen

 	$pdf->Output($sDestFile, "F");									// PDF File speichern

 	$sSqlInvoice = "	UPDATE 		". $sTable ."
							SET		". $sFileNameDbField ."	 	 = '". $sFilename ."'
									, ". $sInvoiceDateDbField ." = CURRENT_TIMESTAMP
									, InvoiceAmountPmsc			 = ". $aInvoiceAmount['InvoiceAmountPmsc'] ."
									, InvoiceAmountMrq			 = ". $aInvoiceAmount['InvoiceAmountMrq'] ."

							WHERE	ID	= ". $aInvoice[$nDefIdx]['ID'] ."
									AND ContractRefID = ". $aInvoice[$nDefIdx]['ContractRefID'] ."
					;";
 	//ProtocN("UnpaidInvoices: sSqlInvoice", $sSqlInvoice, false, __FUNCTION__, __LINE__, "test.log");

 	if ($bSqlExecAUS == false)
 	{
 		$db 		= new db();
 		$aDbResult	= $db->execute($sSqlInvoice);
 		unset($db);

 		if ($aDbResult == false)
 		{
 			ProtocN("UnpaidInvoices: Problems occurred when saving", $sSqlInvoice, false, __FUNCTION__, __LINE__, "Err.log");
 			$sMsg .= "UnpaidInvoices: Problems occurred when saving <br>";
 		}
 		else
 		{
 			switch ($sRoleTyp)
 			{
 				case "M":											// MRQ
 					$sRole = CLIENT_MRQ;
 					break;

 				case "P":											// PMSC
 					$sRole = CLIENT_REEDER; //CLIENT_PMSC;
 					break;

 				case "S":											// SO
 					$sRole = CLIENT_PMSC; //CLIENT_REEDER;
 					break;
 			} // switch

			$aAddArgs = [];									// Argumentenarray anlegen
			$aAddArgs['Path'] 		= $sPath;						// Pfad -> array
			$aAddArgs['FileName']	= $sFilename;					// Invoice -> array
			$aAddArgs['InvoiceId']	= $aInvoice[$nDefIdx]['ID'];	// Invoice Id -> array
 			SendEmailAlert(9, $aInvoice[$nDefIdx]['ContractRefID'], "", $sRole, __FUNCTION__, __LINE__, $aAddArgs); // 9 = NewFinalInvoice Alert
 		}
 	}
 	else
 		ProtocN("UnpaidInvoices: sSqlInvoice", $sSqlInvoice, false, __FUNCTION__, __LINE__, "test.log");

 	return $sMsg;
} // InvoiceResend()


//---------------------------------------------------------------------------
//- Name		:	InvoiceSave												-
//- Descript	:	Speichern der geaenderten Invoice Daten					-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//-					(string) $sRoleTyp		- Roletyp (SO / PMSC / MRQ)		-
//-					(string) $sInvoiceTyp	- Invoicetyp (Final/Provisional	-
//-					(string) $sDsId			- Datensatz ID					-
//-					(string) $sRoleID		- Role ID						-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	27.08.2013 - B. Fischer									-
//- change		:	 6.12.2013 - B. Fischer									-
//-						- Credit Note fuer PMSC erzeugen, wenn SO Invoice	-
//-							auf Paid gesetzt wird. Mit Mail Hinweis			-
//-					 9.12.2013 - B. Fischer									-
//-						- InsertContractLastAction beim Erzeugen der 		-
//-							Provisional Invoice 							-
//-					11.12.2013 - B. Fischer									-
//-						- Credit Note fuer PMSC Unterscheidung Final / Prov.-
//-					13.01.2014 - B. Fischer									-
//-						- Differenz Paid / InvoiceAmount pruefen			-
//-					21.01.2014 - B. Fischer									-
//-						- Es koennen auch Betraege (Paid) mit 0 gespeichert	-
//-							werden.											-
//-					12.02.2014 - B. Fischer									-
//-						- $sRoleTyp 'M' zugefuegt							-
//---------------------------------------------------------------------------

function InvoiceSave($aPostData, $sRoleTyp, $sInvoiceTyp, $sDsId)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";														// Fehlertext

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData, "UnpaidInvoices - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

	$sTable = $sInvoiceTyp == "P" ? "InvoiceProvisional" : "InvoiceFinal";

	$sContractId 	= SecureInput($aPostData['ContractId']);
	$nContractRefId = SecureInput($aPostData['ContractRefId']);
	$nInvoiceId 	= SecureInput($aPostData['InvoiceId']);

	$sPaidDatum = SecureInput($aPostData['DatePaid']);
	$sDatePaid	= sqlPrepareDate($sPaidDatum);
	$sPaid		= SecureInput(sqlPrepareNumber($aPostData['Paid']));
	$sInvAmount	= SecureInput($aPostData['InvAmount']);

	$nSum = abs($sInvAmount) - abs($sPaid);

	if ($sRoleTyp == "S")											// Ship Owner
	{
		$sDbPaid = "PaidSo";
		$sDbDate = "DatePaidSo";
	}
	elseif ($sRoleTyp == "P")										// PMSC
	{
		$sDbPaid = "PaidPmsc";
		$sDbDate = "DatePaidPmsc";
	}
	elseif ($sRoleTyp == "M")										// MRQ
	{
		$sDbPaid = "PaidMrq";
		$sDbDate = "DatePaidMrq";
	}
	else
		return "Unknow DB Structure in Unpaid Invoices. Roletype=(". $sRoleTyp .")";

	if 	($sPaidDatum != "")											// und Datum vorhanden
	{	
		$sSqlInvoice = "	UPDATE 	". $sTable ."
							SET		". $sDbPaid	."		= ". $sPaid ."
									, ". $sDbDate ."	= ". $sDatePaid ."

							WHERE	ID	= ". $sDsId ."
						;";
		//ProtocN("UnpaidInvoices: sSqlInvoice", $sSqlInvoice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSqlInvoice);
			unset($db);

			if ($aDbResult == false)
			{
				ProtocN("UnpaidInvoices: Problems occurred when saving", $sSqlInvoice, false, __FUNCTION__, __LINE__, "Err.log");
				$sMsg .= "UnpaidInvoices: Problems occurred when saving <br>";
			}
		}
		else
			ProtocN("UnpaidInvoices: sSqlInvoice", $sSqlInvoice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//-	Credit Note fuer PMSC erzeugen + Hinweis Mail versenden
//---
		if ((($sInvoiceTyp == "P") || ($sInvoiceTyp == "F")) &&
			($sRoleTyp == "S") &&
			($sPaidDatum != ""))
		{
			$bTyp 	  = $sInvoiceTyp == "P" ? false : true;
			$sInvText = $sInvoiceTyp == "P" ? "Preliminary" : "Final";
			$sMailTyp = $sInvoiceTyp == "P" ? "ProvisionalInvoice" : "FinalInvoice";
			//protoc("jetzt Pmsc Creditnote erzeugen", "");

			if ($bSqlExecAUS == false)
			{
				InvoicePrint(true, true, $nInvoiceId, $nContractRefId, $bTyp, CLIENT_PMSC);
				InsertContractLastAction($nContractRefId, "New ". $sInvText ." Invoice.");
			}
		}
	}

	return $sMsg;
} // InvoiceSave()


//---------------------------------------------------------------------------
//- Name		:	InvoiceStorno											-
//- Descript	:	Invoice Stornieren										-
//- Args		:	(array)	 $aPostData		- Post Daten					-
//-					(string) $sRoleTyp		- Role Typ						-
//-					(int) 	 $nInvoiceId	- Invoice/Datensatz ID			-
//- Ret-Values	:	keine (void)											-
//- created		:	18.07.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function InvoiceStorno($aPostData, $sRoleTyp, $nInvoiceId, $nContractRefId)
{
	$nDefIdx	= 1;												// Default Index
	$bStSoInv	= false;											// Merker ShipOwner Invoice Storno
	$bStPmscInv = false;											// Merker PMSC Invoice Storno
	$bStMrqInv	= false;											// Merker MRQ Invoice Storno

	$aBills = CheckBills($nInvoiceId);

	if (($aBills[$nDefIdx]['FilenameSo'] != "") &&					// ShipOwner
		($aBills[$nDefIdx]['InvoiceDateSo'] != ""))					//	Invoice vorhanden
		$bStSoInv = true;											// Merker setzen

	if (($aBills[$nDefIdx]['FilenamePmsc'] != "") &&				// PmSC
		($aBills[$nDefIdx]['InvoiceDatePmsc'] != ""))				//	Invoice vorhanden
		$bStPmscInv = true;											// Merker setzen

	if (($aBills[$nDefIdx]['FilenameMrq'] != "") &&					// MRQ
		($aBills[$nDefIdx]['InvoiceDateMrq'] != ""))				//	Invoice vorhanden
		$bStMrqInv = true;											// Merker setzen

	$sMsg = CopyStornoEntry($nInvoiceId, $sRoleTyp, $aBills[$nDefIdx]['StornoKz']);

 	switch ($sRoleTyp)
 	{
 		case 'S':													// Inv. an SO wurde storniert (Status: Unlock)
			CreateStorno($nInvoiceId, $nContractRefId, 'So', $aPostData);	// Storno PDF ShipManager erzeugen

 			if (($bStPmscInv == true) ||							// PMSC Invoice vorhanden?
 				($bStMrqInv == true))								//	oder MRQ Invoice vorhanden?
 			{
				CreateStorno($nInvoiceId, $nContractRefId, 'Pmsc', $aPostData);	// Storno PDF PMSC erzeugen
				CreateStorno($nInvoiceId, $nContractRefId, 'Mrq', $aPostData);	// Storno PDF MRQ erzeugen
 			}

			break;

		case 'P':													// Inv. an PMSC wurde storniert (Status: NotApproved / Unpaid)
		case 'M':													// Inv. an MRQ wurde storniert (Status: NotApproved / Unpaid)
			CreateStorno($nInvoiceId, $nContractRefId, 'Pmsc', $aPostData);	// Storno PDF PMSC erzeugen
			CreateStorno($nInvoiceId, $nContractRefId, 'Mrq', $aPostData);	// Storno PDF MRQ erzeugen
			break;
	} // switch
} // InvoiceStorno()


//---------------------------------------------------------------------------
//- Name		:	ShowFilter												-
//- Descript	:	Anzeigen der Dropdown / Select Filter					-
//- Args		:	(int)	 $nMenuID		- Menu ID						-
//-					(string) $sRoleID		- Role ID						-
//-					(string) $sDateFrom		- Liste ab Datum				-
//-					(string) $sDateTo		- Liste bis Datum				-
//-					(int)	 $nInvStatus	- Invoice Status				-
//-					(string) $sSearchFor	- Suchstring					-
//-					(int)	 $nSo			- Ship Owner (ID)				-
//-					(int)	 $nPmsc			- PMSC ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	27.08.2013 - B. Fischer									-
//- change		:	 1.04.2014 - B. Fischer									-
//-						- $sSearchFor  zugefuegt							-
//-					30.04.2014 - B. Fischer									-
//-						- Filter (Dropdown) fuer ShipManager zugefuegt		-
//-							(nur fuer MRQ)									-
//-					10.11.2017 -B. Fischer									-
//-						- DB Select Abfrage fuer Shipmanger geaendert		-
//-					28.08.2018 - B. Fischer									-
//-						- nPmsc zugefuegt. Filter nach PMSC					-
//-					17.09.2018 - B. Fischer									-
//-						- Status Filter um 'Correction entry' erweitert		-
//---------------------------------------------------------------------------

function ShowFilter($nMenuID, $sRoleID, $sDateFrom, $sDateTo, $nInvStatus, $sSearchFor, $nSo, $nPmsc)
{
	$nAnzTabs = 13;

	HtmlSubTableStart($nAnzTabs, "width_100pr");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");

	HtmlTrOpen();


//---
//- Date From
//---
	HtmlMakeLabel("Show from", "ohne_rahmen text_norm", "", 1);
	HtmlMakeInputField("DateFrom", "text", "width_70px", $sDateFrom, false, "", "", "", 1, "class='ohne_rahmen'",
					"<a href=\"javascript:OpenKalender('DateFrom')\"><img src='images/calendar.png' border='0'></a>");


//---
//- Date To
//---
	HtmlMakeLabel("to", "ohne_rahmen text_norm", "text-align:right;", 1);
	HtmlMakeInputField("DateTo",   "text", "width_70px", $sDateTo,   false, "", "", "", 1, "class='ohne_rahmen'",
					"<a href=\"javascript:OpenKalender('DateTo')\"><img src='images/calendar.png' border='0'></a>");


//---
//- Search for
//---
	HtmlMakeLabel("Search for", "ohne_rahmen text_norm", "text-align:right;", 1);
	HtmlMakeInputField("SearchFor",   "text", "width_200px", $sSearchFor,   false, "", "", "", 2, "class='ohne_rahmen'");


//---
//- Status (Select)
//---
	$aInvStatus = ["all", "unpaid", "paid", "Correction entry"];
	HtmlMakeLabel("Status", "ohne_rahmen text_norm", "text-align:right;", 1);
	echo "<TD class='ohne_rahmen text_norm'><SELECT name='InvStatus' id='InvStatus'>\n"; // onchange=\"SelReeder(this, '". $nMenuID ."', '". $nList ."', '". $sCancelFilter ."');\">\n";

	foreach ($aInvStatus AS $nInvStatusKey => $aInvStatusEntry)
	{
		$sSelected = $nInvStatus == $nInvStatusKey ? " selected" : "";
		echo "<OPTION value='". $nInvStatusKey ."' ". $sSelected ."> ". $aInvStatusEntry ."</OPTION>\n";
	} // foreach

	echo "</SELECT></TD>\n";

	HtmlLeerTd(4, "ohne_rahmen");
	HtmlTrClose();
	HtmlTrOpen();


//---
//- Select ShipManager
//---
	if ($sRoleID == CLIENT_MRQ)
	{
		$sSql =	"	SELECT		DISTINCT
								lc.Name							AS	SoName
								, lc.ID 						AS	SoId
					FROM		InvoiceFinal					AS	inp
					LEFT JOIN	Contracts						AS	c	ON	c.ID = inp.ContractRefID
					LEFT JOIN	lov_clients						AS	lc	ON	lc.ID = c.CompanyID
					ORDER BY	lc.Name
				;";

		//ProtocN("UnpaidInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db  = new db();
		$aSo = $db->GetDBAssoc($sSql);
		unset($db);
		//DebugArray($aSo, "UnpaidInvoices - ShowFilter - aSo");

		HtmlMakeLabel("Ship Manager", "ohne_rahmen text_norm", "text-align:right;", 1);
		echo "<TD colspan='2' class='ohne_rahmen text_norm'><SELECT name='SelSo' id='SelSo'>\n";
		echo "<OPTION value=''> </OPTION>\n";

		foreach ($aSo AS $nSoKey => $aSoEntry)
		{
			$sSelected = $nSo == $aSoEntry['SoId'] ? " selected" : "";
			echo "<OPTION value='". $aSoEntry['SoId'] ."' ". $sSelected ."> ". $aSoEntry['SoName'] ."</OPTION>\n";
		} // foreach

		echo "</SELECT></TD>\n";
	}
	else
		HtmlLeerTd(3, "ohne_rahmen");


//---
//- Select PMSC
//---
	HtmlLeerTd(1, "ohne_rahmen");

	if ($sRoleID == CLIENT_MRQ)
	{
		$sSql =	"	SELECT		DISTINCT
								lc.Name							AS	PmscName
								, lc.ID 						AS	PmscId
					FROM		InvoiceFinal					AS	inp
					LEFT JOIN	Contracts						AS	c	ON	c.ID = inp.ContractRefID
					LEFT JOIN	lov_clients						AS	lc	ON	lc.ID = c.fk_pmsc
					ORDER BY	lc.Name
				;";
		//ProtocN("UnpaidInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		$db  = new db();
		$aPmsc = $db->GetDBAssoc($sSql);
		unset($db);
		//DebugArray($aPmsc, "UnpaidInvoices - ". __FUNCTION__ ." - ". __LINE__ ." - aPmsc", DEBUG_LOGFILE);	// Debugausgabe des Arrays

		HtmlMakeLabel("PMSC", "ohne_rahmen text_norm", "text-align:right;", 1);
		echo "<TD colspan='2' class='ohne_rahmen text_norm'><SELECT name='SelPmsc' id='SelPmsc'>\n";
		echo "<OPTION value=''> </OPTION>\n";

		foreach ($aPmsc AS $nPmscKey => $aPmscEntry)
		{
			$sSelected = $nPmsc == $aPmscEntry['PmscId'] ? " selected" : "";
			echo "<OPTION value='". $aPmscEntry['PmscId'] ."' ". $sSelected ."> ". $aPmscEntry['PmscName'] ."</OPTION>\n";
		} // foreach

		echo "</SELECT></TD>\n";
	}
	else
		HtmlLeerTd(3, "ohne_rahmen");

	HtmlLeerTd(5, "ohne_rahmen");


//---
//- View Button
//---
	HtmlMakeInputField("SetFilter", "button", "button_border", "Show", true, "", "", "onclick=\"javascript:ShowFromTo('". $nMenuID ."');\"", 1, "class='ohne_rahmen'");

	HtmlTrClose();
	HtmlSubTableEnd();
} // ShowFilter()


?>