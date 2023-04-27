<?php

//---------------------------------------------------------------------------
//- Name	:	BalanceOnAcount.php											-
//- Descript:	Account Balance anzeigen									-
//- created	:	20.06.2014 - B. Fischer										-
//- change	:	16.09.2014 - B. Fischer										-
//-					- GetAktAmount()					geaendert			-
//-					- GetBorderoData()					geaendert			-
//-																			-
//-				13.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				26.02.2018 - B. Fischer										-
//-					- GetAktAmount()					geaendert			-
//-				19.09.2018 - B. Fischer										-
//-					- GetStornoAmount()					geaendert			-
//-					- GetAktAmount()					geaendert			-
//-					- BalanceOnAcountOut()				geaendert			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
BalanceOnAcountOut();
GetAktAmount();
GetBorderoData();
GetStornoAmount();
ShowFilter();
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
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "BalanceOnAcount";							// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "BalanceOnAcount";							// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nContractId		= $_GET['key'];									// Contract ID
$sTitle				= "Balance On Acount";							// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nClientId			= 0;											// Client ID
$nDefIdx			= 1;											// Default Index


//$sTitle .= "<span class='text_bold_rot title'> ". UNDERCONSTRUCT ." </span> <img src='images/bs.jpeg' border='0'>";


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
$sRoleID	= $aUserData[$nDefIdx]['role'];							// Role ID merken
if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '')
	$nReederID = $aUserData[$nDefIdx]['fk_company'];
$nClientId = $nReederID;


//---
//- HTML Ueberparameter auswerten
//---
isset($_POST['ClientId'])		&& $_POST['ClientId'] 		!= ""	? $nClientId		= SecureInput($_POST['ClientId'])	: "";


//---
//- JavaScript
//---
$sJs =  "

			function ShowFromTo(nMenuID)
			{
				document.data.action='BalanceOnAccount.php?B='+nMenuID+'';
				document.data.submit();
			} // ShowFromTo()

		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "", "", "", "", $sBodyJSFileName, 70, $aTmpArg);

if ($sRoleID == CLIENT_MRQ)
	ShowFilter($nMenuID, $sDateFrom, $sDateTo, $sRoleID, $nReederID, $nClientId, $nContractSel);

if ($nClientId >= 0)
	BalanceOnAcountOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $_POST, $nContractId, $sRoleID, $nClientId, $sDateFrom, $sDateTo, $nContractSel);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		:	BalanceOnAcountOut();												-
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
//- Ret-Values	:	keine (void)											-
//- created		:	20.06.2014 - B. Fischer									-
//- change		:	19.09.2018 - B. Fischer									-
//-						- Layout Korrektur (Background bei Storno)			-
//---------------------------------------------------------------------------

function BalanceOnAcountOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $aPostData, $nContractId, $sRoleId, $nClientId, $sDateFrom, $sDateTo, $nContractSel)
{
	$sStyle = null;
 $nSaveAktAmount = null;
 global $nPostCurrency;
	$nAmountNow		 = 0;
	$nDefIdx		 = 1;											// Default Index
	$nZeile			 = 0;
	$nSaveContrRefId = "";
	$bFirst			 = true;

	HtmlTrOpen();													// TR oeffnen

	$aColumnheader	= ["Vessel", "Contract Nr", "Account No.", "PM", "Amount Change US$", "Date"];
	$aDbFields		= ["VesselName", "ContractID", "AccountNo", "PM", "AmountChange", "BuchungsDatum"];

	HtmlTabHeader($sName, $aColumnheader, $aDbFields);				// Tabelle mit Ueberschrift erzeugen (lib)

	$aBordero = GetBorderoData($sRoleId, $nClientId, $sDateFrom, $sDateTo, $nContractSel);	// Contracte mit Invoices aus DB holen
	//DebugArray($aBordero, "BalanceOnAccount - BalanceOnAcountOut - aBordero");

	if ((is_countable($aBordero) ? count($aBordero) : 0) > 0)										// Daten vorhanden ?
	{
		foreach($aBordero AS $aDbEntry)								// Bordero Array durchlaufen
		{
			$nAktAmount 	= GetAktAmount($aDbEntry['AccountNo'], $nClientId, $aDbEntry['ContractRefID']);		// Akt. Kontostand aus DB lesen

			if ($nAktAmount == 0)									// Konto ausgeglichen
				continue;											// naechsten Satz

			if ($bFirst == true)
			{
				$nSaveContrRefId = $aDbEntry['ContractRefID'];
				$nSaveAktAmount = $nAktAmount;
				$bFirst = false;
			}

			if ($aDbEntry['ContractRefID'] != $nSaveContrRefId)
			{
				$nSaveContrRefId = $aDbEntry['ContractRefID'];
				HtmlTrClose();										// TR Schliessen
				HtmlMakeLabel("Balance", "text_bold ohne_rahmen", $sStyleFirst, 1, false, "nowrap ");
				HtmlLeerTd(3, "ohne_rahmen", $sStyleFirst);
				$sStyle2 = "text-align:right;";
				$sStyle2 .= $nSaveAktAmount < 0 ? "color:#FF0000;" : "";
				$sStyle = $sStyleFirst . $sStyle2;
				HtmlMakeLabel(myNumberFormat(abs($nSaveAktAmount), $nPostCurrency), "text_bold ohne_rahmen", $sStyle, 1);
				HtmlLeerTd(1, "ohne_rahmen", $sStyle);
				HtmlTrClose();										// TR Schliessen
				HtmlTrOpen();										// TR Oeffnen
				HtmlLeerTd(count($aColumnheader), "ohne_rahmen", $sStyle);
				HtmlTrClose();										// TR Schliessen
				$nSaveAktAmount = $nAktAmount;
				$nZeile++;											// Zeilenzaehler erhoehen
			}

			HtmlTrOpen();											// TR oeffnen

			foreach ($aDbFields AS $sFn)							// Db Felder durchlaufen
			{
				$nId			= $aDbEntry['ID'];					// ID
				$bCheckBox		= false;							// Checkbox ?
				$nTotal			= 0;								// Gesamt Betrag
				$sStyle2		= "";								// Style 2 String
				$sStyleSt		= "";								// Style Storno
				$sClass			= "text_norm";						// CSS

				if ($nZeile % 2 == 0)								// Wechselnder Hintergrund
					$sStyleFirst = "background-color:Gainsboro;";	// Dunkler Balken
				else
					$sStyleFirst = "background-color:#FFFFFF;";		// Weisser Balken

				if ($aDbEntry['Storno'] != "")						// Storno
					$sStyleSt = "background-color:#FFFF00;";		// Zeile in Gelb

				$sFn != "" ? $sText = $aDbEntry[$sFn] : "";			// Feldnamen uebernehmen

				switch ($sFn)										// Auswerten den Feldnamens
				{
					case "AmountChange":
						$sText = myNumberFormat(abs($aDbEntry['AmountChange']), $nPostCurrency);
						$sStyle2 = "text-align:right;";
						$sStyle2 .= $aDbEntry['PM'] == '-' ? "color:#FF0000;" : "";
						break;

					case "PM":
						$sClass	 = "text_bold";
						$sStyle2 = "text-align:center;";
						$sStyle2 .= $sText == '-' ? "color:#FF0000;" : "";
						break;

					case "TypeChange":
						$sText = $aDbEntry['TypeChangeText'];
						break;

					default:										// Alles andere default
						$sStyle2 = "";
						break;
				} // switch

				$sStyle = $sStyleSt != "" ? $sStyleSt : $sStyleFirst;
				$sStyle .= $sStyle2;								// Style
				HtmlMakeLabel($sText, $sClass, $sStyle, 1, false);
			} // foreach

			HtmlTrClose();											// TR Schliessen
		} // foraech
	}

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Balance", "text_bold ohne_rahmen", $sStyle, 1, false, "nowrap ");
	HtmlLeerTd(3, "ohne_rahmen", $sStyle);
	$sStyle2 = "text-align:right;";
	$sStyle2 .= $nSaveAktAmount < 0 ? "color:#FF0000;" : "";
	$sStyle = $sStyle . $sStyle2;
	HtmlMakeLabel(myNumberFormat(abs($nSaveAktAmount), $nPostCurrency), "text_bold ohne_rahmen", $sStyle, 1);
	HtmlLeerTd(1, "ohne_rahmen", $sStyle);
	HtmlTrClose();													// TR Schliessen
	HtmlTrOpen();													// TR Oeffnen
	HtmlLeerTd(count($aColumnheader), "ohne_rahmen", $sStyle);
	HtmlTrClose();													// TR Schliessen

	HtmlTabHeaderFoot();											// Tabelle schliessen
	HtmlTrClose();													// TR schliessen
} // BalanceOnAcountOut();()


//---------------------------------------------------------------------------
//- Name		:	GetAktAmount											-
//- Descript	:	Aktuellen Kontostand aus DB ermitteln					-
//- Args		:	(string) $sAccountNo	- Kontonummer					-
//-					(int)	 $nClientId		- Client ID						-
//-					(int)	 $nContractSel	- Selektierte Contract ID		-
//- Ret-Values	:	(int)  	 $nAktAmount	- Aktueller Kontostand			-
//- created		:	20.06.2014 - B. Fischer									-
//- change		:	16.09.2014 - B. Fischer									-
//-						- ClientId zugefuegt								-
//-					26.02.2018 - B. Fischer									-
//-						- Stornierte ausschliessen							-
//-					19.09.2018 - B. Fischer									-
//-						- StornoBuchungZuID in Abfrage eingebunden			-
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
						AND Storno IS NULL
						AND StornoBuchungZuID IS NULL 
						". $sWhereAdd ."
			;";
	//ProtocN("BalanceOnAccount: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $nAktAmount);
	unset($db);

	return $nAktAmount;
} // GetAktAmount()


//---------------------------------------------------------------------------
//- Name		:	GetBorderoData											-
//- Descript	:	Bordero Daten aus DB lesen								-
//- Args		:	(string) $sRoleID		- Role ID						-
//-					(int)	 $nClientId		- Client ID 					-
//-					(string) $sDateFrom		- Liste ab Datum				-
//-					(string) $sDateTo		- Liste bis Datum				-
//-					(int)	 $nContractSel	- Contract Selektion			-
//- Ret-Values	:	(array)  $aInvoices		- Array mit Invoices			-
//- created		:	20.06.2014 - B. Fischer									-
//- change		:	16.09.2014 - B. Fischer									-
//-						- Order By geaendert								-
//---------------------------------------------------------------------------

function GetBorderoData($sRoleId, $nClientId, $sDateFrom, $sDateTo, $nContractSel)
{
	$sWhere		= "";
	$sWhereAdd  = "";

	$sWhere = $nClientId == 0 ? " bs.AccountNo = 0 " : "lc.ID = ". $nClientId ." AND AccountNo != 0";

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

				ORDER BY	bs.ContractRefID, BuchungsDatumSort DESC
			;";
	//ProtocN("BalanceOnAccount: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aBordero	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aBordero;
} // GetBorderoData()


//---------------------------------------------------------------------------
//- Name		:	GetStornoAmount											-
//- Descript	:	Summe der Stornos aus DB ermitteln						-
//- Args		:	(string) $sAccountNo	- Kontonummer					-
//-					(int)	 $nContractSel	- Selektierte Contract ID		-
//- Ret-Values	:	(int)  	 $nStornoAmount	- Aktuelle Stornosumme			-
//- created		:	20.06.2014 - B. Fischer									-
//- change		:	19.09.2018 - B. Fischer									-
//-						- StornoBuchungZuID in Abfrage eingebunden			-
//---------------------------------------------------------------------------

function GetStornoAmount($sAccountNo, $nContractSel = 0)
{
	$nStornoAmount = "";
	$sWhereAdd  = "";

	if ($nContractSel > 0)
	$sWhereAdd .= " AND ContractRefId = ". $nContractSel ." ";

	$sSql = "	SELECT	SUM(AmountChange)
				FROM	BorderoSo 
				WHERE	AccountNo = '". $sAccountNo ."'
						AND Storno IS NOT NULL
						AND StornoBuchungZuID IS NOT NULL
						". $sWhereAdd ."
			;";
	//ProtocN("BalanceOnAccount: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $nStornoAmount);
	unset($db);

	return $nStornoAmount;
} // GetStornoAmount()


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
//- created		:	20.06.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ShowFilter($nMenuID, $sDateFrom, $sDateTo, $sRoleId, $nReederID, $nClientId, $nContractSel)
{
	$nAnzTabs = 8;

	$aMrqAccounts = [];
	$aMrqAccounts[0]['ID'] = 0;
	$aMrqAccounts[0]['Name'] = "MRQ Zwischenkonto";

	HtmlSubTableStart($nAnzTabs, "width_100pr");					// Subtable Anfang
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");					// Tab Spalten formatieren

	HtmlTrOpen();													// TR oeffnen


//---
//- Status (Select)
//---
	$sSql = "	SELECT		DISTINCT 
							* 
				FROM		lov_clients				AS	lc
				WHERE		lc.deleted IS NULL 
							AND lc.role IN ('A', 'B')
							AND lc.MrqAccount IS NOT NULL
				ORDER BY	lc.Name
			;";
	//ProtocN("BalanceOnAccount: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aDbAccounts	= $db->GetDBAssoc($sSql);
	unset($db);

	$aDbAccounts = array_merge($aMrqAccounts, $aDbAccounts);
	//DebugArray($aDbAccounts, "BalanceOnAccount - ShowFilter - aDbAccounts");

	HtmlMakeLabel("Account", "ohne_rahmen text_norm", "", 1);
	echo "<TD class='ohne_rahmen text_norm' colspan='2' nowrap><SELECT name='ClientId' id='ClientId'>\n";
	echo "<OPTION value='0'>&nbsp;</OPTION>\n";

	foreach ($aDbAccounts AS $nAccountsKey => $aAccountsEntry)
	{
		$sSelected = $nClientId == $aAccountsEntry['ID'] ? " selected" : "";
		echo "<OPTION value='". $aAccountsEntry['ID'] ."' ". $sSelected ."> ". $aAccountsEntry['Name'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT></TD>\n";


//---
//- From
//---
	HtmlLeerTd(2, "ohne_rahmen");


//---
//- To
//---
	HtmlLeerTd(2, "ohne_rahmen");


//---
// View Button
//---
	HtmlMakeInputField("SetFilter", "button", "button_border", "Show", true, "", "", "onclick=\"javascript:ShowFromTo('". $nMenuID ."');\"", 1, "class='ohne_rahmen'");

	HtmlTrClose();													// TR schliessen
	HtmlSubTableEnd();												// Subtable Ende
} // ShowFilter()


?>