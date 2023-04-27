<?php

//---------------------------------------------------------------------------
//- Name	:	BorderoSo.php												-
//- Descript:	Bordero Shipmanager Liste anzeigen							-
//- created	:	 3.09.2013 - B. Fischer										-
//- change	:	11.09.2013 - B. Fischer										-
//-					- $nContractSel zugefuegt								-
//-					- SelectContract()				geaendert				-
//-					- ShowFilter()					geaendert				-
//-					- BorderoOut()					geaendert				-
//-					- GetBorderoData()				geaendert				-
//-					- GetAktAmount()				geaendert				-
//-				 4.10.2013 - B. Fischer										-
//-					- ShowFilter()					geaendert				-
//-				 5.11.2013 - B. Fischer										-
//-					- BorderoOut()					geaendert				-
//-					- SaveBorderoSo()				geaendert				-
//-					- StornoEintrag()				geaendert				-
//-					- GetBorderoData()				geaendert				-
//-				 3.02.2014 - B. Fischer										-
//-					- GetBorderoData()				geaendert				-
//-				13.02.2014 - B. Fischer										-
//-					- Bei Aufruf des Bordero aus Unpaid Invoices werden		-
//-						Edit Felder vorbelegt								-
//-					- $nBack, $nAmount + $nContractRefId zugefuegt			-
//-					- Bei Aufruf aus Unpaid Invoices wird Back -> Close		-
//-					- BorderoOut()					geaendert				-
//-				13.06.2014 - B. Fischer										-
//-					- Ballance Button bei Aufruf aus Paid + Unpaid 			-
//-						deaktiviert. $aTmpArg['NoBalance']					-
//-					- $sRoleTyp zugefuegt zur Vorzeichenbestimmung			-
//-					- BorderoOut()					geaendert				-
//-				14.08.2014 - B. Fischer										-
//-					- ShowFilter()					geaendert				-
//-					- StornoEintrag()				geaendert				-
//-					- JS:SetAmountNow() parseInt gegen parseFloat getauscht	-
//-					- SaveBorderoSo()				geaendert				-
//-				 7.10.2014 - B. Fischer										-
//-					- CheckAccountData()			geaendert				-
//-					- BorderoOut()					geaendert				-
//-																			-
//-				13.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				19.09.2016 - B. Fischer										-
//-					- SaveBorderoSo()				geaendert				-
//-				21.11.2017 - B. Fischer										-
//-					- SaveBorderoSo()				geaendert				-
//-				19.09.2018 - B. Fischer										-
//-					- StornoEintrag()				geaendert				-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
BorderoOut();
CheckAccountData();
GetAktAmount();
GetBorderoData();
GetClientAccountData();
GetStornoAmount();
GetStornoData();
GetVessDataByContractId();
SaveBorderoSo();
SelectContract();
SelectTypeChange();
ShowFilter();
StornoEintrag();
*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

// ShowGET();
// ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "BorderoSo";									// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "BorderoSo";									// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nContractId		= $_GET['key'];									// Contract ID
$sTitle				= "Bordero";									// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nClientId			= -1;											// Client ID
$nDefIdx			= 1;											// Default Index
$nReederID			= 0;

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

$nReederID > 0 ? $nClientId = $nReederID : "";
//protoc("nReederID", $nReederID);
//protoc("nClientId", $nClientId);


//---
//- HTML Ueberparameter auswerten
//---
isset($_POST['ClientId'])		&& $_POST['ClientId'] 		!= ""	? $nClientId		= SecureInput($_POST['ClientId'])		: "";
isset($_POST['DateFrom'])		&& $_POST['DateFrom'] 		!= ""	? $sDateFrom		= SecureInput($_POST['DateFrom'])		: $sDateFrom 	= "";
isset($_POST['DateTo'])			&& $_POST['DateTo'] 		!= ""	? $sDateTo			= SecureInput($_POST['DateTo'])			: $sDateTo 		= "";
isset($_POST['ContractSel'])	&& $_POST['ContractSel'] 	!= ""	? $nContractSel		= SecureInput($_POST['ContractSel'])	: $nContractSel = 0;

isset($_GET['DateFrom'])	&& $_GET['DateFrom'] 	!= ""	? $sDateFrom		= $_GET['DateFrom']	: "";
isset($_GET['DateFrom'])	&& $_GET['DateFrom'] 	!= ""	? $sDateFrom		= $_GET['DateFrom']	: "";
isset($_GET['bk'])			&& $_GET['bk'] 			!= ""	? $nBack			= $_GET['bk']		: $nBack = 1;
isset($_GET['am'])			&& $_GET['am'] 			!= ""	? $nAmount			= $_GET['am']		: $nAmount = 0;
isset($_GET['id'])			&& $_GET['id'] 			!= ""	? $nContractRefId	= $_GET['id']		: $nContractRefId = 0;
isset($_GET['ro'])			&& $_GET['ro'] 			!= ""	? $sRoleTyp			= $_GET['ro']		: $sRoleTyp = "";

isset($_GET['c'])			&& $_GET['c'] != "" && $nReederID == 0	? $nClientId	= $_GET['c']	: "";
//protoc("nClientId", $nClientId);

//printf("nContractSel=(%d), nClientId=(%d)<br>\n", $nContractSel, $nClientId);

$_SESSION[$sName] = "B=". $nMenuID;
$sDateFrom 	!= "" ? $_SESSION[$sName] .= "&DateFrom=".$sDateFrom : "";
$sDateTo 	!= "" ? $_SESSION[$sName] .= "&DateTo=". $sDateTo 	 : "";
$aTmpArg['ContractSel'] = $nContractSel;
$aTmpArg['ClientId'] 	= $nClientId;
$aTmpArg['bk'] 			= $nBack;
$aTmpArg['NoBalance']	= 0;
$nAmount > 0 ? $aTmpArg['NoBalance'] = 1 : "";						// Wenn Aufruf aus Paid Unpaid, kein Balance Button 

if ($sMode == "save")
{
	$sMsg = SaveBorderoSo($_POST);
	$sMsg != "" ? $sMode = "rb" : "";
}


//---
//- JavaScript
//---
$sJs =  "

			function LastActionClose()
			{
				var form = window.opener.document.data;
				form.action='Contracts.php?B=". $nMenuID ."&li=". $nList ."&cf=". $nCancelFilter ."';
				form.submit();

				window.close();
			} // LastActionClose()


			function CheckPm(Dieses)
			{
				if ((Dieses.value != '+') && (Dieses.value != '-'))
				{
					alert('Only + or - possible');
					document.data.elements[Dieses.id].value = '';
				} 
			} // CheckPm()


			function funBorderoSo(sMode, sArg)
			{
				switch (sMode) 
				{
					case 'close':
						window.close();
						break;

					case 'save':
						document.data.action='BorderoSo.php?B=". $nMenuID ."&mode='+sMode+''+sArg+'';
						document.data.submit();
						break;
				}
			} // funBorderoSo()


			function SelContract(Dieses)
			{
				//alert('Value=('+Dieses.value+')');
				document.data.action='BorderoSo.php?B=". $nMenuID ."&key='+Dieses.value+'&mode=rb';
				document.data.submit();
			} // SelContract()


			function SetAmountNow(id, nAktAccount)
			{
				//alert('nAktAccount=('+nAktAccount+')');
				nAccountAkt = nAktAccount != '' ? parseFloat(nAktAccount, 10) : parseFloat(0, 10);
				nChange		= GetDocumentValueById(id, 1);
				sOperator	= GetDocumentValueById('PM', 0);

				//alert('nChange=('+nChange+'), sOperator=('+sOperator+'), nAccountAkt=('+nAccountAkt+')');
				nNowOnAccount = sOperator == '-' ? nAccountAkt - nChange : nAccountAkt + nChange;
				sColor = nNowOnAccount < 0 ? '#FF0000' : '#000000';

				nNowOnAccount = nNowOnAccount.toFixed(2);
				nNowOnAccount = number_format(nNowOnAccount, 2, ',', '');
				document.getElementById('AmountNow').style.textAlign = 'right';
				document.getElementById('AmountNow').style.color = sColor;
				document.getElementById('AmountNow').value = nNowOnAccount;
			} // SetAmountNow()


			function SetStorno(Dieses)
			{
				if (document.data.elements[Dieses.id].checked == true)
				{
					var messagebox = 'You really sure to storno this entry now ?';
					if (confirm(messagebox) == false)
					{
						document.data.elements[Dieses.id].checked = false;
						return;
					}
				}
			} // SetStorno()


			function ShowFromTo(nMenuID)
			{
				document.data.action='BorderoSo.php?B='+nMenuID+'';
				document.data.submit();
			} // ShowFromTo()

		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "", "", "", "", $sBodyJSFileName, 70, $aTmpArg);
ShowFilter($nMenuID, $sDateFrom, $sDateTo, $sRoleID, $nReederID, $nClientId, $nContractSel);

if ($nClientId >= 0)
	BorderoOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $_POST, $nContractId, $sRoleID, $nClientId, $sDateFrom, $sDateTo, $nContractSel, $nAmount, $nContractRefId, $nBack, $sRoleTyp);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		:	BorderoOut												-
//- Descript	:	Auflisten Bordero										-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(string) $sMode			- Modus							-
//-					(array)	 $aPostData		- POST Daten					-
//-					(int)	 $nContractId	- Contract ID					- 
//-					(string) $sRoleID		- Role ID						-
//-					(int)	 $nClientId		- Client ID						-
//-					(string) $sDateFrom		- Liste ab Datum				-
//-					(string) $sDateTo		- Liste bis Datum				-
//-					(int)	 $nContractSel	- Contract Selektion			-
//-					(int)	 $nAmount		- Betrag						-
//-					(int)	 $nContractRefId - Contract Ref ID				-
//-					(int)	 $nBack			- Back 							-
//-					(string) $sRoleTyp		- Role Typ aus Paid/Unpaid		-
//- Ret-Values	:	keine (void)											-
//- created		:	 3.09.2013 - B. Fischer									-
//- change		:	11.09.2013 - B. Fischer									-
//-						- $nContractSel zugefuegt							-
//-					 5.11.2013 - B. Fischer									-
//-						- Storno nur fuer MRQ mit Berechtigung				-
//-						- FormatCurrency() eingebunden						-
//-						- SetBy + SetAt zugefuegt							-
//-					13.01.2014 - B. Fischer									-
//-						- Argumente $nAmount + $nContractRefId zugefuegt	-
//-					13.06.2014 - B. Fischer									-
//-						- $sRoleTyp zugefuegt								-
//-					 7.10.2014 - B. Fischer									-
//-						- $nStornoAmount nicht vom $nAktAmount abziehen		-
//---------------------------------------------------------------------------

function BorderoOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $aPostData, $nContractId, $sRoleId, $nClientId, $sDateFrom, $sDateTo, $nContractSel, $nAmount, $nContractRefId, $nBack, $sRoleTyp)
{
	global $nPostCurrency; 
	$nAmountNow	= 0;
	$nDefIdx	= 1;												// Default Index
	$nZeile		= 0;

	if ($nContractSel == 0)
	{
		$aColumnheader	= ["Date (valuta)", "Bank Advice Nr", "+/-", "Type Change", "Amount Change", "Now on Account", "Vessel", "Contract Nr", "Text", "set by", "at"];
		$aDbFields		= ["BuchungsDatum", "BuchungsNummer", "PM", "TypeChange", "AmountChange", "AmountNow", "VesselName", "ContractID", "RemarkText", "SetBy", "SetAt"];
	}
	else
	{
		$aColumnheader	= ["Date (valuta)", "Bank Advice Nr", "+/-", "Type Change", "Amount Change", "Vessel", "Contract Nr", "Text", "set by", "at"];
		$aDbFields		= ["BuchungsDatum", "BuchungsNummer", "PM", "TypeChange", "AmountChange", "VesselName", "ContractID", "RemarkText", "SetBy", "SetAt"];
	}

	if (($sRoleId == "") && ($aBerechtigung[$nBerID]['RW'] == 1))	// MRQ mit Berechtigung ?
	{
		$aColumnheader[] = "Storno";								// Storno anhaengen
		$aDbFields[] 	 = "Storno";								// Storno anhaengen
	}

	if ($nClientId == 0)
	{
		$aAccountData = [];
		$aAccountData[$nDefIdx]['AccountNo'] = 0;
		$aAccountData[$nDefIdx]['ClientName'] = "MRQ";
	}
	else
		$aAccountData	= GetClientAccountData($nClientId);			// Client Account Daten aus DB lesen
	//DebugArray($aAccountData, "BorderoSo - ". __FUNCTION__ ." - ". __LINE__ ." - aAccountData", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	$aBordero 		= GetBorderoData($sRoleId, $nClientId, $sDateFrom, $sDateTo, $nContractSel);	// Contracte mit Invoices aus DB holen
	//DebugArray($aBordero, "BorderoSo - ". __FUNCTION__ ." - ". __LINE__ ." - aBordero", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	$nAktAmount 	= GetAktAmount($aBordero[$nDefIdx]['AccountNo'], $nClientId, $nContractSel);	// Akt. Kontostand aus DB lesen
	//ProtocN("BorderoSo: nAktAmount", $nAktAmount, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$nStornoAmount	= GetStornoAmount($aBordero[$nDefIdx]['AccountNo']);	// Storno Summe aus DB lesen
	//ProtocN("BorderoSo: nStornoAmount", $nStornoAmount, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//	$nAktAmount = $nAktAmount - $nStornoAmount;

	if ($nAmount != "")												// Aufruf aus UnpaidInvoices
	{
		$sRoleTyp == "P" ? $nAmount = -$nAmount : "";
		$sAmountChange	= $nAmount;									// Betrag vorbelegen
		$sAmountNow		= $nAktAmount + $sAmountChange;				// Amount Now vorbelegen
		$nContractId	= $nContractRefId;							// Contract ID vorbelegen
		$aVessel		= GetVesselDataByContractId($nContractId);	// Vessel Daten aus DB holen
		$sVesselName	= $aVessel[$nDefIdx]['name'];				// Vessel Name vorbelegen
		$nVesselId		= $aVessel[$nDefIdx]['ID'];					// Vessel ID vorbelegen
	}

//ProtocN("BorderoSo: sRoleTyp", $sRoleTyp, false, __FUNCTION__, __LINE__, "test.log");
//ProtocN("BorderoSo: nAktAmount", $nAktAmount, false, __FUNCTION__, __LINE__, "test.log");
//ProtocN("BorderoSo: sAmountChange", $sAmountChange, false, __FUNCTION__, __LINE__, "test.log");
//ProtocN("BorderoSo: sAmountNow", $sAmountNow, false, __FUNCTION__, __LINE__, "test.log");

	if ($sMode == "rb")												// Rollback 
	{
		$nContractId		= SecureInput($aPostData['ContractID']);
		$sBuchungsDatum		= SecureInput($aPostData['BuchungsDatum']);
		$sBuchungsNummer	= SecureInput($aPostData['BuchungsNummer']);
		$sPM				= SecureInput($aPostData['PM']);
		$sAmountChange		= SecureInput($aPostData['AmountChange']);
		$sAmountChange 		= FormatCurrency($sAmountChange, 0);
		$sAmountNow			= SecureInput($aPostData['AmountNow']);
		$aVessel			= GetVesselDataByContractId($nContractId);
		//DebugArray($aVessel, "aVessel");
		$sVesselName		= $aVessel[$nDefIdx]['name'];
		$nVesselId			= $aVessel[$nDefIdx]['ID'];
		$sRemarkText		= SecureInput($aPostData['RemarkText']);
		$nTypeChange		= SecureInput($aPostData['TypeChange']);
	}


	//ProtocN("BorderoSo: sAmountNow", $sAmountNow, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- Konto Info Header
//---
	$nAnzTabs = $nContractSel == 0 ? 10 : 13;

	HtmlSubTableStart($nAnzTabs, "width_100pr");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");
	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("Account Number:", "ohne_rahmen text_bold", "", 2);
	HtmlMakeLabel($aAccountData[$nDefIdx]['AccountNo'], "ohne_rahmen text_norm", "", 1);
	HtmlMakeInputField("AccountNo", "hidden", "", $aAccountData[$nDefIdx]['AccountNo'], true);
	HtmlMakeLabel("for:", "ohne_rahmen text_bold", "text-align:right;", 1);
	HtmlMakeLabel($aAccountData[$nDefIdx]['ClientName'], "ohne_rahmen text_norm", "", 2);
	HtmlMakeLabel("Currency:", "ohne_rahmen text_bold", "text-align:right;", 1);
	HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 1);

	if ($nContractSel > 0)
	{
		HtmlMakeLabel("Balance this Contract:", "ohne_rahmen text_bold", "text-align:right;", 2);
		$sColorClass = $nAktAmount < 0 ? "text_bold_rot" : "text_bold";
		HtmlMakeLabel(myNumberFormat($nAktAmount, $nPostCurrency, "0"), "ohne_rahmen ". $sColorClass ."", "", 1);
	}

	HtmlMakeLabel("Date:", "ohne_rahmen text_bold", "text-align:right;", 1);
	HtmlMakeLabel(date('d.m.Y'), "ohne_rahmen text_norm", "", 1);
	HtmlTrClose();													// TR schliessen
	HtmlSubTableEnd();


//---
//- Tabelle anzeigen
//---
	HtmlTabHeader($sName, $aColumnheader, $aDbFields);				// Tabelle mit Ueberschrift erzeugen (lib)

	HtmlTrOpen();													// TR oeffnen


//---
//- Erfassungszeile
//---
	if (($sRoleId == "") &&
		($nContractSel == 0))
	{
		foreach ($aDbFields AS $sFn)								// Db Felder durchlaufen
		{
			$nId			= $aDbEntry['InvoiceID'];				// Invoice ID
			$nContractRefId	= $aDbEntry['ID'];						// Contract Ref ID
			$nTotal			= 0;									// Gesamt Betrag
			$sStyle2		= "";									// Style 2 String
			$sMyStyle		= "";
			$bNoInput		= false;								// Kein Eingabefeld
			$bShow			= true;									// Anzeigen
			$bHidden		= false;								// Verdecktes Inputfeld

			if ($nZeile % 2 == 0)
				$sStyleFirst = "background-color:Gainsboro;";
			else 
				$sStyleFirst = "background-color: #FFFFFF; ";

			$sFn != "" ? $sText = $aDbEntry[$sFn] : "";

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "BuchungsDatum":
					$sFieldname  = "BuchungsDatum";
					$sValueClass = "width_70px";
					$sValue 	 = $sBuchungsDatum;
					$sReadOnly	 = false;
					$sInputAdd	 = "";
					$sJs		 = "onchange=\"javascript:CheckDatum(this.value, this, 0);\"";
					$sTdAdd		 = "nowrap class='ohne_rahmen width_130px' style='". $sStyleFirst ."' nowrap";
					$sTdText	 = "<a href=\"javascript:OpenKalender('BuchungsDatum')\"><img src='images/calendar.png' border='0'></a>"; 
					break;

				case "BuchungsNummer":
					$sFieldname  = "BuchungsNummer";
					$sValueClass = "";
					$sValue 	 = $sBuchungsNummer;
					$sReadOnly	 = false;
					$sInputAdd	 = "";
					$sJs		 = "";
					$sTdAdd		 = "class='ohne_rahmen' style='". $sStyleFirst ."'";
					$sTdText	 = ""; 
					break;

				case "PM":
					$sFieldname  = "PM";
					$sValueClass = "width_20px";

					if (($nBack == 0) && ($nAmount != ""))
						$nAmount < 0 || $sRoleTyp == "P" ? $sPM = "-" : $sPM = "+";

					$sValue 	 = $sPM;
					(($nBack == 0) && ($nAmount != "")) ? $sReadOnly = true : $sReadOnly = false;
					$sInputAdd	 = "maxlength=1";
					$sJs		 = "onchange=\"javascript:CheckPm(this);SetAmountNow('AmountChange', '". $nAktAmount ."');\"";
					$sTdAdd		 = "class='ohne_rahmen' style='". $sStyleFirst ."text-align:center;'";
					$sTdText	 = ""; 
					$sStyle2	 = "";
					break;

				case "AmountChange":
					$sFieldname  = "AmountChange";
					$sValueClass = "";
					$sValue 	 = myNumberFormat(abs($sAmountChange), $nPostCurrency);
					(($nBack == 0) && ($nAmount != "")) ? $sReadOnly = true : $sReadOnly = false;
					$sInputAdd	 = "";
					$sJs		 = "onchange=\"javascript:SetAmountNow(this.id, '". $nAktAmount ."');\"";
					$sTdAdd		 = "class='ohne_rahmen' style='". $sStyleFirst ."'";
					$sTdText	 = ""; 
					$sMyStyle	 = "text-align:right;";
					break;

				case "AmountNow":
					$sFieldname  = "AmountNow";
					$sValueClass = "";

					if ($sMode == "rb")
						$sValue = $sAmountNow;
					else
						$sValue 	 = myNumberFormat($sAmountNow, $nPostCurrency); //$sAmountNow;

					$sReadOnly	 = true;
					$sInputAdd	 = "";
					$sJs		 = "";
					$sTdAdd		 = "class='ohne_rahmen' style='". $sStyleFirst ."text-align:right;'";
					$sTdText	 = ""; 
					$sMyStyle	 = "text-align:right;";
					break;

				case "TypeChange":
					$bNoInput	= true;
					$bShow		= false;
					$sText		= "";
					$sTdAdd		= "class='ohne_rahmen' style='". $sStyleFirst ."'";
					SelectTypeChange($nTypeChange, $sTdAdd);
					break;

				case "VesselName":
					$bNoInput	 = true;
					$bHidden	 = true;
					$sFieldname  = "VesselName";
					$sValue		 = $sText 	 = $sVesselName;
					$sTdAdd		 = "nowrap class='ohne_rahmen' style='". $sStyleFirst ."'";
					HtmlMakeInputField("VesselId", "hidden", "", $nVesselId, true, "", "", "", 1);
					break;

				case "ContractID":
					$bNoInput	= true;
					$bShow		= false;
					$sText		= "";
					$sTdAdd		= "class='ohne_rahmen' style='". $sStyleFirst ."'";
					SelectContract($nClientId, $nContractId, $sTdAdd);	// Contract Selektieren
					break;

				case "RemarkText":
					$sFieldname  = "RemarkText";
					$sValueClass = "";
					$sValue 	 = $sRemarkText;
					$sReadOnly	 = false;
					$sInputAdd	 = "";
					$sJs		 = "";
					$sTdAdd		 = "class='ohne_rahmen' style='". $sStyleFirst ."'";
					$sTdText	 = ""; 
					break;

				case "SetBy":
					$sFieldname  = "SetBy";
					$sValue 	 = "";
					$sReadOnly	 = true;
					break;

				case "SetAt":
					$sFieldname  = "SetAt";
					$sValue 	 = "";
					$sReadOnly	 = true;
					break;

				case "Storno":
					$bNoInput = true;
					$bShow	  = true;
					$sText 	  = "";
					break;

				default:											// Alles andere default
					$sStyle2 = "";
					break;
			} // switch

			$sStyle = $sStyleFirst . $sStyle2;
			$sText = $sText == "" ? "&nbsp;" : $sText;

			if ($bShow == true)
			{
				if ($bNoInput == true)
					HtmlMakeLabel($sText, "ohne_rahmen text_norm", $sStyle, 1, false);
				else
					HtmlMakeInputField($sFieldname, "text", $sValueClass, $sValue, $sReadOnly, $sMyStyle, $sInputAdd, $sJs, 1, $sTdAdd, $sTdText);
			}

			if ($bHidden)
				HtmlMakeInputField($sFieldname, "hidden", "", $sValue, true, "", "", "", 1);
		} // foreach
		$nZeile++;
		HtmlTrClose();												// TR schliessen
	}	


//---
//- Kontodaten anzeigen
//---
	$nAmountNow = 0;

	foreach($aBordero AS $aDbEntry)									// Bordero Array durchlaufen
	{
		HtmlTrOpen();												// TR oeffnen

		foreach ($aDbFields AS $sFn)								// Db Felder durchlaufen
		{
			$nId			= $aDbEntry['ID'];						// ID
			$bCheckBox		= false;								// Checkbox ?
			$nTotal			= 0;									// Gesamt Betrag
			$sStyle2		= "";									// Style 2 String
			$sClass			= "ohne_rahmen text_norm";				// CSS

			if ($nZeile % 2 == 0)									// Wechselnder Hintergrund
				$sStyleFirst = "background-color:Gainsboro;";		// Dunkler Balken
			else 
				$sStyleFirst = "background-color:#FFFFFF;";			// Weisser Balken

			if ($aDbEntry['Storno'] != "")							// Storno
				$sStyleFirst = "background-color:#FFFF00;";			// Zeile in Gelb 

			$sFn != "" ? $sText = $aDbEntry[$sFn] : "";				// Feldnamen uebernehmen

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "AmountChange":
					$sText = myNumberFormat(abs($aDbEntry['AmountChange']), $nPostCurrency);
					$sStyle2 = "text-align:right;";
					$sStyle2 .= $aDbEntry['PM'] == '-' ? "color:#FF0000;" : "";
					break;

				case "AmountNow":
					$sText = myNumberFormat(abs($aDbEntry['AmountNow']), $nPostCurrency, 0);
					$sStyle2 = "text-align:right;";
					$sStyle2 .= $aDbEntry['AmountNow'] < 0 ? "color:#FF0000;" : "";
					break;

				case "PM":
					$sClass	 = "ohne_rahmen text_bold";
					$sStyle2 = "text-align:center;";
					$sStyle2 .= $sText == '-' ? "color:#FF0000;" : "";
					break;

				case "Storno":
					if ($sText != "")
					{
						$sText  = "<img src='images/checkbox_checked.jpg' border=0>";
						$sJs	= "onmouseover=\"Tip('Storno at ". $aDbEntry['Storno'] ." - ". $aDbEntry['StornoTime'] ." by ". $aDbEntry['StornoUserName'] ."');\" onmouseout='UnTip();'";
					}
					else
					{
						$nContractSel == 0 ? $bCheckBox  = true : "";
						$sJs		= "onchange=\"javascript:SetStorno(this);\"";
						$sFieldName = $sFn.":".$nId;
					}
					$sStyle2 = "text-align:center;";
					break;

				case "TypeChange":
					$sText = $aDbEntry['TypeChangeText'];
					break;

				case "SetAt":
					$sText 	 = $aDbEntry['SetAtDate']." - ".$aDbEntry['SetAtTime'];
					break;

				default:											// Alles andere default
					$sStyle2 = "";
					break;
			} // switch

			$sStyle = $sStyleFirst . $sStyle2;
			if ($bCheckBox == true)
				HtmlMakeInputField($sFieldName, "checkbox", "", $sText, $bReadOnly, $sStyle, "", $sJs, 1, "class='ohne_rahmen'"." style='". $sStyle ."'");
			else
				HtmlMakeLabel($sText, $sClass, $sStyle, 1, false);
		} // foreach

		HtmlTrClose();												// TR Schliessen
		$nZeile++;													// Zeilenzaehler erhoehen
	} // foraech
	HtmlTabHeaderFoot();											// Tabelle schliessen


////---
////- Balance
////---
//	HtmlSubTableStart(10, "width_100pr", "border:0;", "Balance on Account results from:", "", "title ohne_rahmen", 10);
//	HtmlEmptyTabColums(10, "ohne_rahmen");
//	HtmlTrOpen();													// TR oeffnen
//
//	$aColumnheader	= array("Vessel",		"Contract Nr",	"Received",	"Date", 		"Paid",	"Date",		"To", 		"Balance on Account");
//	$aDbFields		= array("VesselName",	"ContractID",	"Received",	"ReceiveDate",	"Paid",	"PaidDate",	"Receiver",	"");
//
//	HtmlTabHeader($sName, $aColumnheader, $aDbFields);				// Tabelle mit Ueberschrift erzeugen (lib)
//	HtmlTabHeaderFoot();											// Tabelle schliessen
//
//	HtmlTrClose();													// TR schliessen
//	HtmlSubTableEnd(10, "width_100pr");
} // BorderoOut()


//---------------------------------------------------------------------------
//- Name		:	CheckAccountData										-
//- Descript	:	Account Daten aus POST ueberpruefen						-
//- Args		:	(array)  $aPostData		- POST Daten					-
//-					(array)	 $aNewData		- (Adresse) Neues Datenarray	-
//- Ret-Values	:	(array)  $aMsg			- Array mit Fehlertexten		-
//- created		:	10.09.2013 - B. Fischer									-
//- change		:	 7.10.2014 - B. Fischer									-
//-						- AmountNow darf 0 sein, wenn AmountChange vorhand.	-
//---------------------------------------------------------------------------

function CheckAccountData($aPostData, &$aNewData)
{
	$aMsg = [];
	$bAlleLeer = true;

	$aNewData['AccountNo']['Value'] 		= SecureInput($aPostData['AccountNo']);
	$aNewData['AccountNo']['Name']  		= 'AccountNo';
	$aNewData['BuchungsNummer']['Value'] 	= SecureInput($aPostData['BuchungsNummer']);
	$aNewData['BuchungsNummer']['Name']  	= 'Bank Advice Nr';
	$aNewData['BuchungsDatum']['Value'] 	= sqlPrepareDate(SecureInput($aPostData['BuchungsDatum']));
	$aNewData['BuchungsDatum']['Name']  	= 'Date';
	$aNewData['PM']['Value'] 				= SecureInput($aPostData['PM']);
	$aNewData['PM']['Name']  				= '+/-';
	$aNewData['AmountChange']['Value'] 		= SecureInput(sqlPrepareNumber($aPostData['AmountChange'], "0"));
	$aNewData['AmountChange']['Name']  		= 'Amount Change';
	$aNewData['AmountNow']['Value'] 		= SecureInput(sqlPrepareNumber($aPostData['AmountNow'], "0"));
	$aNewData['AmountNow']['Name']  		= 'Amount Now';
	$aNewData['VesselId']['Value'] 			= SecureInput($aPostData['VesselId']);
	$aNewData['VesselId']['Name']  			= 'Vessel';
	$aNewData['TypeChange']['Value'] 		= SecureInput($aPostData['TypeChange']);
	$aNewData['TypeChange']['Name']  		= 'Type Change';

	foreach ($aNewData AS $nKey => $aNewDataEntry)
	{
		//printf("nKey=(%s), aNewDataEntry['Value']=(%s)<br>\n", $nKey, $aNewDataEntry['Value']);

		if ((($nKey == "BuchungsDatum")	 && ($aNewDataEntry['Value'] != "NULL")) ||
			(($nKey == "AmountChange")	 && ($aNewDataEntry['Value'] != "0")) ||
			(($nKey == "TypeChange")	 && ($aNewDataEntry['Value'] != "0")) ||
			(($nKey == "AmountNow")		 && ($aNewDataEntry['Value'] != "0")) ||
			(($nKey == "BuchungsNummer") && ($aNewDataEntry['Value'] != ""))  ||
			(($nKey == "PM") 			 && ($aNewDataEntry['Value'] != ""))  ||
			(($nKey == "VesselId") 		 && ($aNewDataEntry['Value'] != "")))
		$bAlleLeer = false;
	}
	//printf("bAlleLeer=(%d)<br>\n", $bAlleLeer);

	if ($bAlleLeer == true)
	{
		$aMsg['Leer'] = 1;
		return $aMsg;
	}

	foreach ($aNewData AS $nKey => $aNewDataEntry)
	{
		//printf("nKey=(%s), aNewDataEntry=(%s)<br>\n", $nKey, print_r($aNewDataEntry, true));

		if ((($nKey == "BuchungsDatum")	 && ($aNewDataEntry['Value'] == "NULL")) ||
			(($nKey == "AmountChange")	 && ($aNewDataEntry['Value'] == "0")) ||
			(($nKey == "TypeChange")	 && ($aNewDataEntry['Value'] == "0")) ||
			(($nKey == "BuchungsNummer") && ($aNewDataEntry['Value'] == ""))  ||
			(($nKey == "PM") 			 && ($aNewDataEntry['Value'] == ""))  ||
			(($nKey == "AccountNo")	 	 && ($aNewDataEntry['Value'] == ""))  ||
			(($nKey == "VesselId") 		 && ($aNewDataEntry['Value'] == ""))  ||
			((($nKey == "AmountNow")	 && ($aNewDataEntry['Value'] == "0")) &&
			(($aNewData[$nKey]['AmountChange'] > 0))))
		{
			$aMsg['Text'] = "Missing: ".$aNewDataEntry['Name'];
			break;
		}
	} // foreach()

	return $aMsg;
} // CheckAccountData()


//---------------------------------------------------------------------------
//- Name		:	GetAktAmount											-
//- Descript	:	Aktuellen Kontostand aus DB ermitteln					-
//- Args		:	(string) $sAccountNo	- Kontonummer					-
//- Ret-Values	:	(int)  	 $nAktAmount	- Aktueller Kontostand			-
//- created		:	10.09.2013 - B. Fischer									-
//- change		:	11.09.2013 - B. Fischer									-
//-						- $nContractSel zugefuegt							-
//---------------------------------------------------------------------------

function GetAktAmount($sAccountNo, $nClientId, $nContractSel = 0)
{
	$nAktAmount = "";
	$sWhereAdd  = "";

	if ($nContractSel > 0)
		$sWhereAdd .= " AND ContractRefId = ". $nContractSel ." ";

	$sSql = "	SELECT	SUM(AmountChange)
				FROM	BorderoSo 
				WHERE	AccountNo = '". $sAccountNo ."'
						AND ClientID = ". $nClientId ."
						". $sWhereAdd ."
			;";
	//ProtocN("BorderoSo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $nAktAmount);
	unset($db);

	return $nAktAmount;
} // GetAktAmount()


//---------------------------------------------------------------------------
//- Name		:	GetBorderoData											-
//- Descript	:	Bordero Daten aus DB lesen								-
//- Args		:	(string) $sRoleID		- Role ID						-
//-					(int)	 $nCompanyID	- Company ID 					-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(string) $sDateFrom		- Liste ab Datum				-
//-					(string) $sDateTo		- Liste bis Datum				-
//-					(int)	 $nContractSel	- Contract Selektion			-
//- Ret-Values	:	(array)  $aInvoices		- Array mit Invoices			-
//- created		:	 3.09.2013 - B. Fischer									-
//- change		:	11.09.2013 - B. Fischer									-
//-						- $nContractSel zugefuegt							-
//-					 5.11.2013 - B. Fischer									-
//-						- SetBy, StornoTime, SetAtDate + SetAtTime zugef.	-
//-					 3.02.2014 - B. Fischer									-
//-						- $sWhere + AccountNo != 0 zugefuegt				-
//---------------------------------------------------------------------------

function GetBorderoData($sRoleId, $nClientId, $sDateFrom, $sDateTo, $nContractSel)
{
	$sWhere		= "";
	$sWhereAdd  = "";

	$sWhere = $nClientId == 0 ? " bs.ClientID = ". $nClientId ." AND bs.AccountNo = 0 " : "bs.ClientID = ". $nClientId ." AND lc.ID = ". $nClientId ." AND AccountNo != 0";

	if ($nContractSel > 0)
		$sWhereAdd .= " AND ContractRefId = ". $nContractSel ." ";

	if ($sDateFrom != "")
	{
		$sDateFrom = Date2SearchDate($sDateFrom);
		$sWhereAdd .= " AND DATE_FORMAT(bs.BuchungsDatum, '%Y%m%d')	>= ". $sDateFrom ."";
	}

	if ($sDateTo != "")
	{
		$sDateTo = Date2SearchDate($sDateTo);
		$sWhereAdd .= " AND DATE_FORMAT(bs.BuchungsDatum, '%Y%m%d')	<= ". $sDateTo ."";
	}

	$sSql	= "	SELECT		bs.*
							, lv.name 											AS	VesselName
							, lc.Name 											AS	ClientName
							, lc.ID 											AS	ClientID
							, lu.UserName										AS	StornoUserName
							, lu2.UserName										AS	SetBy
							, c.ContractID										AS	ContractID
							, bct.Type											AS	TypeChangeText
							, DATE_FORMAT(bs.Storno, '%d.%m.%Y')				AS	Storno
							, DATE_FORMAT(bs.Storno, '%H:%i:%s')				AS	StornoTime
							, DATE_FORMAT(bs.BuchungsDatum, '%d.%m.%Y')			AS	BuchungsDatum
							, DATE_FORMAT(bs.BuchungsDatum, '%Y%m%d')			AS	BuchungsDatumSort
							, DATE_FORMAT(bs.Datum, '%d.%m.%Y')					AS	SetAtDate
							, DATE_FORMAT(bs.Datum, '%H:%i:%s')					AS	SetAtTime

				FROM		BorderoSo											AS	bs
				LEFT JOIN	Contracts											AS	c	ON	c.ID		= bs.ContractRefID
				LEFT JOIN	lov_vessels											AS	lv	ON	lv.ID		= bs.VesselID
				LEFT JOIN	lov_clients											AS	lc	ON	lc.ID		= c.CompanyID 
				LEFT JOIN	lov_user											AS	lu	ON	lu.User_ID	= bs.StornoUserID
				LEFT JOIN	lov_user											AS	lu2	ON	lu2.User_ID	= bs.UserID
				LEFT JOIN	BorderoChangeTypes									AS	bct	ON	bct.ID		= bs.TypeChange

				WHERE		". $sWhere ."
							". $sWhereAdd ."

				ORDER BY	ID DESC
			;";
	//ProtocN("BorderoSo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aBordero	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aBordero;
} // GetBorderoData()


//---------------------------------------------------------------------------
//- Name		:	GetClientAccountData									-
//- Descript	:	Client Kontodaten aus DB lesen							-
//- Args		:	(int) 	$nClientId		- Client ID						-
//- Ret-Values	:	(array) $aAccountData	- Array mit Client Kontodaten	-
//- created		:	10.09.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetClientAccountData($nClientId)
{
	$sSql = "	SELECT		MrqAccount		AS	AccountNo
							, Name			AS	ClientName
				FROM		lov_clients		AS lc
				WHERE		lc.ID = ". $nClientId ."
			;";
	//ProtocN("BorderoSo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aAccountData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aAccountData;
} // GetClientAccountData()


//---------------------------------------------------------------------------
//- Name		:	GetStornoAmount											-
//- Descript	:	Summe der Stornos aus DB ermitteln						-
//- Args		:	(string) $sAccountNo	- Kontonummer					-
//- Ret-Values	:	(int)  	 $nStornoAmount	- Aktuelle Stornosumme			-
//- created		:	10.09.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetStornoAmount($sAccountNo)
{
	$nStornoAmount = "";

	$sSql = "	SELECT	SUM(AmountChange)
				FROM	BorderoSo 
				WHERE	AccountNo = '". $sAccountNo ."'
						AND Storno IS NOT NULL
			;";
	//ProtocN("BorderoSo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $nStornoAmount);
	unset($db);

	return $nStornoAmount;
} // GetStornoAmount()


//---------------------------------------------------------------------------
//- Name		:	GetStornoData											-
//- Descript	:	zu stornierenden Datensatz aus DB lesen					-
//- Args		:	(int) 	$nDsnr			- Datensatz Nummer				-
//- Ret-Values	:	(array) $aStornoData	- Array mit Stornodaten			-
//- created		:	10.09.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetStornoData($nDsnr)
{
	$sSql = " SELECT * FROM	BorderoSo WHERE	ID = ". $nDsnr .";";
	//ProtocN("BorderoSo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aStornoData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aStornoData[1];
} // GetStornoData()


//---------------------------------------------------------------------------
//- Name		:	GetVesselDataByContractId								-
//- Descript	:	Vesseldaten Anhand der Contract ID aus DB ermitteln		-
//- Args		:	(int) 	$nContractId	- Contract ID					-
//- Ret-Values	:	(array) $aVessel		- Array mit Vessel Daten		-
//- created		:	10.09.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetVesselDataByContractId($nContractId)
{
	$sSql	= " SELECT		  lv.ID
							, lv.name
				FROM		Contracts		AS	c
				LEFT JOIN	lov_vessels		AS	lv	ON	c.IMO	= lv.IMO
				WHERE		c.ID	= ". $nContractId ."
			;";
	//ProtocN("BorderoSo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aVessel	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aVessel;
} // GetVesselDataByContractId()


//---------------------------------------------------------------------------
//- Name		:	SaveBorderoSo											-
//- Descript	:	Bordero Ship Mananger Daten speichern					-
//- Args		:	(array)  $aPostData		- POST Daten					-
//- Ret-Values	:	(string) $sMsg			- Fehlernachricht				-
//- created		:	10.09.2013 - B. Fischer									-
//- change		:	 5.11.2013 - B. Fischer									-
//-						- Datum zugefuegt									-
//-					12.09.2014 - B. Fischer									-
//-						- Bei Save mit gleichzeitigem Storno, den akt.		-
//-							Kontostand aus DB ermitteln						-
//-					19.09.2016 - B. Fischer									-
//-						- split() gegen preg_split() geaendert				-
//-					21.11.2017 - B. Fischer									-
//-						- Bugfix: $nDsnr gegen aTmp[1] ausgetauscht			-
//---------------------------------------------------------------------------

function SaveBorderoSo($aPostData)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$aStorno	= [];											// Storno Array
	$aNewData 	= [];											// Leeres Array anlegen
	$sMsg 		= "";												// Messagestring

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData, "BorderoSo - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

	//DebugArray($aPostData);										// Debugausgabe des Arrays


//---
//- Storno bearbeiten
//--
	foreach ($aPostData AS $nPostKey => $sPostVar)					// Variablen aus POST herausziehen
	{
		//printf("nPostKey=(%s), sPostVar=(%s)<br>\n", $nPostKey, $sPostVar);
		if (strlen((string) $nPostKey) >= 7)
		{
			if (substr_compare($nPostKey, "Storno:", 0, 7) == 0)	// Kennzeichen im POST Var enthalten ?
			{
				$aTmp = preg_split('/[\:]+/', (string) $nPostKey, -1, PREG_SPLIT_DELIM_CAPTURE);
				//DebugArray($aTmp, "BorderoSo - ". __FUNCTION__ ." - ". __LINE__ ." - aTmp", DEBUG_LOGFILE);	// Debugausgabe des Arrays
				//ProtocN("BorderoSo: aTmp[1]", $aTmp[1], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($aTmp[1] != "")
					$aStorno[$aTmp[0]] = $aTmp[1];					// Schluesselwort + Wert ins Array schreiben 
			}
		}
	} // foreach
	//DebugArray($aStorno, "BorderoSo - ". __FUNCTION__ ." - ". __LINE__ ." - aStorno", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	$sClientId			= SecureInput($aPostData['ClientId']);

	if (count($aStorno) > 0)										// Storno Datensatz vorhanden
	{
		$sMsg = StornoEintrag($aStorno, $sClientId);				// Storno durchfuehren
		$nDbAktAmout = GetAktAmount(SecureInput($aPostData['AccountNo']), $sClientId);		// Akt. Kontostand aus DB lesen
		//ProtocN("BorderoSo: nDbAktAmount", $nDbAktAmount, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	}

	if ($sMsg != "")												// Fehlertext ?
		return $sMsg;												// Zurueck mit Fehlertext


//---
//- Neuen Satz speichern
//---
	$aMsg = CheckAccountData($aPostData, $aNewData);
	if ($aMsg['Leer'] == 1)											// Keine Daten erhalten
		return "";													// Leeren Satz nicht speichern

	if ($aMsg['Text'] != "")										// Fehlertext vorhanden
		return $aMsg['Text'];										// Zurueck mit Nachricht

	$sAccountNo			= $aNewData['AccountNo']['Value'];
	$sBuchungsNummer	= $aNewData['BuchungsNummer']['Value'];
	$sBuchungsDatum		= $aNewData['BuchungsDatum']['Value'];
	$sPM				= $aNewData['PM']['Value'];
	$sAmountChange		= $aNewData['AmountChange']['Value'];
	$sAmountNow			= $aNewData['AmountNow']['Value'];
	$nVesselId			= $aNewData['VesselId']['Value'];
	$nTypeChange		= $aNewData['TypeChange']['Value'];
	$sRemarkText		= SecureInput($aPostData['RemarkText']);
	$nContractRefId		= SecureInput($aPostData['ContractID']);

	if ($sPM == '-')												// Wenn Summe gleich -
	{
		$sAmountChange = -$sAmountChange;							// Minus vor Summe setzen
		//protoc("sAmountChange", $sAmountChange);
	}

	if (count($aStorno) > 0)										// Storno Datensatz vorhanden
	{
		$sAmountNow = $nDbAktAmout + $sAmountChange;				// Kontostand mit Stand aus DB errechnen  
		//printf("nDbAktAmout=(%s), sAmountChange=(%s), sAmountNow=(%s)<br>\n", $nDbAktAmout, $sAmountChange, $sAmountNow);
	}

	$sSqlBorderoSo	= 	"	INSERT INTO BorderoSo
										(
											  AccountNo
											, ClientID
											, BuchungsNummer
											, PM
											, AmountChange
											, AmountNow
											, TypeChange
											, VesselID
											, ContractRefID
											, RemarkText
											, BuchungsDatum
											, UserID
											, Datum
										)
									VALUES
										(
											  '". $sAccountNo ."'
											, ". $sClientId ."
											, '". $sBuchungsNummer ."'
											, '". $sPM ."'
											, '". $sAmountChange ."'
											, '". $sAmountNow ."'
											, ". $nTypeChange ."
											, ". $nVesselId ."
											, ". $nContractRefId ."
											, '". $sRemarkText ."'
											, ". $sBuchungsDatum ."
											, ". $_SESSION['myid'] ."
											, CURRENT_TIMESTAMP
										)
						;";
	//ProtocN("BorderoSo: sSqlBorderoSo", $sSqlBorderoSo, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSqlBorderoSo);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("BorderoSo: Problems occurred when saving", $sSqlBorderoSo, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "BorderoSo: Problems occurred when saving <br>";
		}
	}
	else
		ProtocN("BorderoSo: sSqlBorderoSo", $sSqlBorderoSo, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;													// Zurueck mit Fehlertext
}// SaveBorderoSo()


//---------------------------------------------------------------------------
//- Name		:	SelectContract											-
//- Descript	:	Contract selektieren									-
//- Args		:	(int)	 $nClientId		- Client ID						-
//-					(int)	 $nContractId	- Contract ID					-
//-					(string) $sTdAdd		- TD Erweiterung				-
//-					(bool)	 $bAutoEnter	- Automatisches Enter = true	-
//- Ret-Values	:	keine (void)											-
//- created		:	10.09.2013 - B. Fischer									-
//- change		:	11.09.2013 - B. Fischer									-
//-						- $bAutoEnter zugefuegt								-
//---------------------------------------------------------------------------

function SelectContract($nClientId, $nContractId, $sTdAdd, $bAutoEnter = true)
{
	//protoc("SelectContract: nClientId", $nClientId);
	//protoc("SelectContract: nContractId", $nContractId);

	$nClientId > 0 ? $sWhere = "WHERE CompanyID	= ". $nClientId ." AND " : $sWhere = "WHERE ";

	$sSql = "	SELECT		*
				FROM		Contracts
				". $sWhere ."
							(ConcludedByPmsc IS NOT NULL
								AND ConcludedBySo IS NOT NULL
								AND Withdrawn IS NULL
								AND Completed IS NULL)
			;";

	//ProtocN("BorderoSo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aContract	= $db->GetDBAssoc($sSql);
	unset($db);

	if ($bAutoEnter == true)
		echo "<TD ". $sTdAdd ."><SELECT name='ContractID' id='ContractID' onchange=\"SelContract(this);\">\n";
	else
		echo "<TD ". $sTdAdd ."><SELECT name='ContractSel' id='ContractSel'>\n";

	echo "<OPTION value='0'>&nbsp;</OPTION>\n";

	foreach ($aContract AS $nContractKey => $aContractEntry)
	{
		$sSelected = $nContractId == $aContractEntry['ID'] ? "selected" : "";
		echo "<OPTION value='". $aContractEntry['ID'] ."' ". $sSelected ."> ". $aContractEntry['ContractID'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT></TD>\n";
} // SelectContract()


//---------------------------------------------------------------------------
//- Name		:	SelectTypeChange										-
//- Descript	:	Type Change selektieren									-
//- Args		:	(int)	 $nTypeChange	- Type Change Index				-
//-					(string) $sTdAdd		- TD Erweiterung				-
//- Ret-Values	:	keine (void)											-
//- created		:	10.09.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SelectTypeChange($nTypeChange, $sTdAdd)
{
	$sSql = "	SELECT		ID
							, Type 
				FROM		BorderoChangeTypes
			;";
	//ProtocN("BorderoSo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aTypeChange	= $db->GetDBAssoc($sSql);
	unset($db);

	echo "<TD ". $sTdAdd ."><SELECT name='TypeChange' id='TypeChange'>\n";
	echo "<OPTION value='0'>&nbsp;</OPTION>\n";

	foreach ($aTypeChange AS $nTypeChangeKey => $aTypeChangeEntry)
	{
		$sSelected = $nTypeChange == $aTypeChangeEntry['ID'] ? "selected" : "";
		echo "<OPTION value='". $aTypeChangeEntry['ID'] ."' ". $sSelected ."> ". $aTypeChangeEntry['Type'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT></TD>\n";
} // SelectTypeChange()


//---------------------------------------------------------------------------
//- Name		:	ShowFilter												-
//- Descript	:	Anzeigen der Dropdown / Select Filter					-
//- Args		:	(int)	 $nMenuID		- Menu ID						-
//-					(string) $sDateFrom		- Liste ab Datum				-
//-					(string) $sDateTo		- Liste bis Datum				-
//-					(string) $sRoleId		- Role ID						-
//-					(int)	 $nReederId		- Reeder ID						-
//-					(int)	 $nClientId		- Client ID						-
//-					(int)	 $nContractSel	- Contract Selektion			-
//- Ret-Values	:	keine (void)											-
//- created		:	 3.09.2013 - B. Fischer									-
//- change		:	11.09.2013 - B. Fischer									-
//-						- $nContractSel	zugefuegt							-
//-					 4.10.2013 - B. Fischer									-
//-						- SelectContract nur, wenn Client ID vorhanden		-
//-					14.08.2014 - B. Fischer									-
//-						- Accountliste wird alphabetisch sortiert			-
//---------------------------------------------------------------------------

function ShowFilter($nMenuID, $sDateFrom, $sDateTo, $sRoleId, $nReederID, $nClientId, $nContractSel)
{
	$nAnzTabs = 10;

	$aMrqAccounts = [];
	$aMrqAccounts[0]['ID'] = 0;
	$aMrqAccounts[0]['Name'] = "MRQ Zwischenkonto";

	HtmlSubTableStart($nAnzTabs, "width_100pr");					// Subtable Anfang
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");					// Tab Spalten formatieren

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("Show", "ohne_rahmen text_norm", "", 1);


//---
//- Status (Select)
//---
	if ($sRoleId == "")
	{
		$sSql = "	SELECT		DISTINCT 
								* 
					FROM		lov_clients				AS	lc
					WHERE		lc.deleted IS NULL 
								AND lc.role IN ('A', 'B')
								AND lc.MrqAccount IS NOT NULL
					ORDER BY	lc.Name
				;";
		//ProtocN("BorderoSo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db  			= new db();
		$aDbAccounts	= $db->GetDBAssoc($sSql);
		unset($db);
		//DebugArray($aDbAccounts, "BorderoSo - ShowFilter - aDbAccounts");

		$aDbAccounts = array_merge($aMrqAccounts, $aDbAccounts);
		//DebugArray($aDbAccounts, "BorderoSo - ShowFilter - nach Merge aDbAccounts");

		HtmlMakeLabel("Account", "ohne_rahmen text_norm", "text-align:right;", 1);
		echo "<TD class='ohne_rahmen text_norm' nowrap><SELECT name='ClientId' id='ClientId'>\n";
		echo "<OPTION value='0'>&nbsp;</OPTION>\n";

		foreach ($aDbAccounts AS $nAccountsKey => $aAccountsEntry)
		{
			$sSelected = $nClientId == $aAccountsEntry['ID'] ? " selected" : "";
			echo "<OPTION value='". $aAccountsEntry['ID'] ."' ". $sSelected ."> ". $aAccountsEntry['Name'] ."</OPTION>\n";
		} // foreach

		echo "</SELECT></TD>\n";
	}


//---
//- Contract (Select)
//---
	if ($nClientId != "")
	{
		HtmlMakeLabel("Contract", "ohne_rahmen text_norm", "text-align:right;", 1);
		SelectContract($nClientId, $nContractSel, "class='ohne_rahmen'", false);	// Contract Selektieren
	}
	else
		HtmlLeerTd(2, "ohne_rahmen");


//---
//- From
//---
	HtmlMakeLabel("from", "ohne_rahmen text_norm", "text-align:right;", 1);
	HtmlMakeInputField("DateFrom", "text", "width_70px", $sDateFrom, false, "", "", "", 1, "class='ohne_rahmen' nowrap",
					"<a href=\"javascript:OpenKalender('DateFrom')\"><img src='images/calendar.png' border='0'></a>");


//---
//- To
//---
	HtmlMakeLabel("to", "ohne_rahmen text_norm", "text-align:right;", 1);
	HtmlMakeInputField("DateTo",   "text", "width_70px", $sDateTo,   false, "", "", "", 1, "class='ohne_rahmen' nowrap",
					"<a href=\"javascript:OpenKalender('DateTo')\"><img src='images/calendar.png' border='0'></a>");


//---
// View Button
//---
	HtmlMakeInputField("SetFilter", "button", "button_border", "Show", true, "", "", "onclick=\"javascript:ShowFromTo('". $nMenuID ."');\"", 1, "class='ohne_rahmen'");

	if ($sRoleId != "")
		HtmlLeerTd(2, "ohne_rahmen");

	HtmlTrClose();													// TR schliessen
	HtmlSubTableEnd();												// Subtable Ende
} // ShowFilter()


//---------------------------------------------------------------------------
//- Name		:	StornoEintrag											-
//- Descript	:	Storno Eintrag erzeugen und in DB speichern				-
//- Args		:	(array)	 $aStorno		- Storno Datensatz				-
//-					(int)	 $sClientId		- Client ID						-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	10.09.2013 - B. Fischer									-
//- change		:	 5.11.2013 - B. Fischer									-
//-						- Datum zugefuegt									-
//-					12.09.2014 - B. Fischer									-
//-						- $sClientId zugefuegt								-
//-					19.09.2018 - B. Fischer									-
//-						- StornoBuchungZuID in Query eingebunden			-
//---------------------------------------------------------------------------

function StornoEintrag($aStorno, $sClientId)
{
	$aPostData = null;
    global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData);										// Debugausgabe des Arrays
	}

	foreach ($aStorno AS $aStornoEntry)
	{
		//protoc("Stornieren Datensatz", $aStornoEntry);

		$aStornoData = GetStornoData($aStornoEntry);				// Storno Datensatz aus DB lesen
		//DebugArray($aStornoData, "aStornoData");

//---
//- Neuen Storno Satz schreiben
//---
		$nAktAmount = GetAktAmount($aStornoData['AccountNo'], $sClientId);		// Akt. Kontostand aus DB lesen
		//protoc("nAktAmount", $nAktAmount);

		if ($aStornoData['PM'] == '+')
		{
			$sPm 			= '-';
			$nAmountChange	= "-".abs($aStornoData['AmountChange']);
			$sAmountNow		= $nAktAmount - abs($aStornoData['AmountChange']);
		}
		else
		{
			$sPm 			= '+';
			$nAmountChange	= abs($aStornoData['AmountChange']);
			$sAmountNow		= $nAktAmount + abs($aStornoData['AmountChange']);
		}

		$sBuchungstext = "Advice ". $aStornoData['BuchungsNummer'] ." cancelled";

		$sSqlIn	= 	"	INSERT INTO BorderoSo
									(
										  AccountNo
										, ClientID
										, BuchungsNummer
										, PM
										, AmountChange
										, AmountNow
										, TypeChange
										, VesselID
										, ContractRefID
										, RemarkText
										, BuchungsDatum
										, UserID
										, Datum
										, StornoBuchungZuID
									)
								VALUES
									(
										  '". $aStornoData['AccountNo'] ."'
										, ". $sClientId ."
										, '". $aStornoData['BuchungsNummer'] ."'
										, '". $sPm ."'
										, '". $nAmountChange ."'
										, '". $sAmountNow ."'
										, ". $aStornoData['TypeChange'] ."
										, ". $aStornoData['VesselID'] ."
										, ". $aStornoData['ContractRefID'] ."
										, '". $sBuchungstext ."'
										, CURRENT_TIMESTAMP
										, ". $_SESSION['myid'] ."
										, CURRENT_TIMESTAMP
										, ". $aStornoEntry ."
									)
							;";
		//ProtocN("BorderoSo - Storno: sSqlIn", $sSqlIn, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSqlIn);
			unset($db);

			if ($aDbResult == false)
			{
				ProtocN("BorderoSo - Problems occurred when saving sSqlIn", $sSqlIn, false, __FUNCTION__, __LINE__, "Err.log");
				$sMsg .= "BorderoSo - Storno: Problems occurred when saving sSqlIn<br>";
			}
		}
		else
			ProtocN("BorderoSo - Storno: sSqlIn", $sSqlIn, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- Alten Datensatz Storno Kennzeichen setzen
//---
		$sSqlUp = 	"	UPDATE		BorderoSo
						SET			Storno			= CURRENT_TIMESTAMP
									, StornoUserID	= ". $_SESSION['myid'] ."
						WHERE		ID = '". $aStornoEntry ."'
					;";
		//ProtocN("BorderoSo - Storno: sSqlUp", $sSqlUp, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSqlUp);
			unset($db);

			if ($aDbResult == false)
			{
				ProtocN("BorderoSo - Problems occurred when saving sSqlUp", $sSqlUp, false, __FUNCTION__, __LINE__, "Err.log");
				$sMsg .= "BorderoSo - Storno: Problems occurred when saving sSqlUp<br>";
			}
		}
		else
			ProtocN("BorderoSo - Storno: sSqlUp", $sSqlUp, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	} // foreach()

	return $sMsg;
} // StornoEintrag()


?>