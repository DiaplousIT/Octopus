<?php

//---------------------------------------------------------------------------
//- Name	:	ContractsWP.php												-
//- Descript:	Contracts without PMSC										-
//- created	:	29.01.2018 - B. Fischer										-
//- change	:	 6.02.2018 - B. Fischer										-
//-					- ContractsWPListenOut()					geaendert	-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ContractsWPListenOut();
MyCancelContract();
MyGetListContracts();
MyGetNotExpiredAccessByContractId();
MyOwnHtmlTabHeader();
MySelectReeder();
*/


require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');									// Lib Funktionen

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)


// ShowGET();
// ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "ContractsWP";								// Name HTML Funktion
$sJSFileName		= "ContractsWP";								// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "ContractsWP";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sDsId				= $_GET['key'];									// Datensatznummer
$sTitle				= "Transits";									// Fenstertitel
$nDefIdx			= 1;											// Default Index
$nReederId			= 0;											// Default Reeder Id
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$sChMode			= "";
$aTmpArg 			= [];										// Body Args
$nAktivFilter		= 1;
$nList				= WITHOUT_PMSC_CONTRACTS;						// Listen Art (default)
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
$sRoleId	= $_SESSION['Role'];									// Role ID merken

if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '')
	$nReederId = $aUserData[$nDefIdx]['fk_company'];


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['cl'])		&& $_GET['cl'] 		!= "" 	? $nBack			= SecureInput($_GET['cl'])		: $nBack 			= "0";
isset($_GET['orderby']) && $_GET['orderby'] != "" 	? $sDbOrder 		= SecureInput($_GET['orderby'])	: $sDbOrder 		= "c.ID DESC";
isset($_GET['s'])		&& $_GET['s'] 		!= "" 	? $nReederId		= SecureInput($_GET['s'])		: "";
isset($_GET['st'])		&& $_GET['st'] 		!= "" 	? $nStatusFilter	= SecureInput($_GET['st'])		: $nStatusFilter	= 0;
isset($_GET['df']) 		&& $_GET['df'] 		!= ""	? $sDateFrom	 	= SecureInput($_GET['df'])		: $sDateFrom 		= $sStartDate;	// Start Date
isset($_GET['dt']) 		&& $_GET['dt'] 		!= ""	? $sDateTo	 		= SecureInput($_GET['dt'])		: $sDateTo 			= "";			// Bis Date

isset($_POST['DateFrom'])	&& $_POST['DateFrom'] 	!= ""	? $sDateFrom		= SecureInput($_POST['DateFrom'])	: "";
isset($_POST['DateTo'])		&& $_POST['DateTo'] 	!= ""	? $sDateTo			= SecureInput($_POST['DateTo'])		: "";
isset($_POST['st'])			&& $_POST['st'] 		!= ""	? $nStatusFilter	= SecureInput($_POST['st'])			: "";
isset($_POST['s'])			&& $_POST['s'] 			!= "" 	? $nReederId		= SecureInput($_POST['s'])			: "";


switch ($sMode)														// Modus auswerten
{
	case "rem":														// Waffe deaktivieren
 		$sMsg = MyCancelContract($sDsId, $nReederId);				// Contract canceln
		break;
} // switch



//---
//- JavaScript
//---
$sJs =  "";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $sDsId, "", "", "", $sBodyJSFileName, 80, $aTmpArg);

MySelectFilter($nMenuID, $sRoleId, $nReederId, $sOriginalFile, $nStatusFilter, $sDateFrom, $sDateTo);
ContractsWPListenOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nReederId, $sRoleId, $sMode, $nStatusFilter, $sDateFrom, $sDateTo, $sDbOrder, $aTmpArg);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	ContractsWPOut											-
//- Descript	:	Auflisten der Weapons									-
//- Args		:	(array)	 $aBerechtigung			- Berechtigungsarray	-
//-					(int)	 $nBerID				- Berechtigungs ID		-
//-					(int) 	 $nMenuId				- Menue ID				-
//-					(string) $sName					- Name dieses Progs.	-
//-					(string) $sOriginalFile			- Dieses php file		-
//-					(int)	 $nReederID				- ShipManager ID		-
//-					(string) $sRoleID				- Role ID				-
//-					(string) $sMode					- Modus					-
//-					(int)	 $nStatusFilter			- Status Filter			-
//-					(string) $sDateFrom				- Datum von				-
//-					(string) $sDateTo				- Datum bis				-
//-					(string) $sDbOrder				- Sortierreihenfolge	- 
//-					(array)	 $aTmpArg				- Temp Arguments		-
//- Ret-Values	:	keine (void)											-
//- created		:	29.01.2018 - B. Fischer									-
//- change		:	 6.02.2018 - B. Fischer									-
//-						- Tabellenueberschrift geaendert					-
//---------------------------------------------------------------------------

function ContractsWPListenOut($aBerechtigung, $nBerID, $nMenuId, $sName, $sOriginalFile, $nReederId, $sRoleId, $sMode, $nStatusFilter, $sDateFrom, $sDateTo, $sDbOrder, $aTmpArg)
{
	$nList = null;
    $nCompanyID = null;
    $aAccess4 = null;
    $nCols = 10;
    $nZeile = 0;

	$aListContracts = MyGetListContracts($nList, $sRoleId, $nCompanyID, $aAccess4, $nReederId, $nStatusFilter, $sDateFrom, $sDateTo, 1, $sDbOrder);
	//DebugArray($aListContracts, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aListContract", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	$aColumnheader	= ["Contract ID", "Ship Manager / Broker", "Vessel", "IMO", "Entry Point", "Entry Date", "Exit Point", "Exit Date", "Granted access<br>expiration date", "Last action", ""];
	$aDbFields		= ["ContractID", "CompanyName", "VesselName", "IMO", "BoardingPoint", "BoardingEta", "DropOffPoint", "DropOffEta", "GrantedAccess", "LastAction", "Do"];

	MyOwnHtmlTabHeader($sName, $sOriginalFile, $nMenuId, $nReederId, $aColumnheader, $aDbFields, 0, "nowrap", 0, "", "", true, false, false, [], 100, $nCols);

	if ((is_countable($aListContracts) ? count($aListContracts) : 0) > 0)									// Daten gefunden
	{
		foreach($aListContracts AS $aDbEntry)						// Daten anzeigen
		{
			HtmlTrOpen();											// TR oeffnen

			foreach ($aDbFields AS $sFn)							// DB Fields durchlaufen
			{
				if ($aDbEntry['CtrWithoutPmsc'] == 0)				// Es werden hier keine Contracte ohne PMSC angezeigt
					continue;										//	also... uebergehen

				$nId			= $aDbEntry['ContractID'];			// Contract ID
				$nContrRefId	= $aDbEntry['ID'];					// Contract Ref ID
				$sStyle2		= "";								// Style Add
				$sCssClass		= "norm_text";						// Default Class
				$sStatus 		= GetContractStatus($nContrRefId);	// Contract Status ermitteln

				if ($nZeile % 2 == 0)								// Jede 2te Zeile wechsel der
					$sStyleFirst = "background-color:Gainsboro;";	// Hintergrundfarbe
				else
					$sStyleFirst = "background-color: #FFFFFF; ";	// Hintergrundfarbe

				$sFn != "" ? $sText = $aDbEntry[$sFn] : "";			// Tab Name uebernehmen

				switch ($sFn)										// Auswerten den Feldnamens
				{
					case "ContractID":								// Contract ID
						if ($_SESSION['TmpShow'] == 0)
							$sText = "<input type='button' value='". $nId ."' class='button_small' style='width:150px' onclick=\"javascript:MyOpenContract('". $nMenuId ."', '". $nId ."', '". WITHOUT_PMSC_CONTRACTS ."', '". $nCancelFilter ."', '". $sDbOrder ."', '". $nSCNo ."', '". $sDateFrom ."', '". $sDateTo ."', '". $nBack2Report ."');\">\n";
						else
							$sText = $nId;							// ID anzeigen
						break;

					case "Do":										// Buttons
						if ($sStatus == "concluded")
						{
							$sText = "<input type='button' value='Cancel' class='button_small' style='background-color:#DCDCDC;color:#000000;' onclick=\"javascript:MyCancelContract('". $sOriginalFile ."', '". $nMenuId ."', '". $nContrRefId ."', '". $nId ."', '". $nReederId ."', '". WITHOUT_PMSC_CONTRACTS ."');\">\n";
						}
						break;

					case "GrantedAccess":							// Tmp Access
						$sText = MyGetNotExpiredAccessByContractId($nId);
						break;

					case "LastAction":								// Last Action
						$nAnzUnseen = GetContractLastActionSeenStatus($sRoleId, $nContrRefId);
						$sLastActionButtonColor = $nAnzUnseen > 0 ? "background-color:#FF0000;color:#FFFFFF;" : "background-color:#DCDCDC;color:#000000;";
						$sStyle2 = "text-align:center;";
						if ($_SESSION['TmpShow'] == 0)
							$sText = "<input type='button' value='View' class='button_small' style='". $sLastActionButtonColor ."' onclick=\"javascript:MyOpenContractLastAction('". $nMenuId ."', '". $nContrRefId ."', '". WITHOUT_PMSC_CONTRACTS ."', '". $nCancelFilter ."', '". $nBack2Report ."');\">\n";
						break;

					default:										// Alles andere default
						$sStyle2 = "";
						break;
				} // switch

				$sStyle = $sStyleFirst . $sStyle2;					// Style zusammensetzen
				HtmlMakeLabel($sText, $sCssClass, $sStyle);			// Anzeigen
			} // foreach

			HtmlTrClose();											// TR schliessen
			$nZeile++;												// Zeilenzaehler erhoehen
		} // foraech

		HtmlTabHeaderFoot();										// Tabelle schliessen
	}
} // ContractsWPOut()


//---------------------------------------------------------------------------
//- Name		:	MyCancelContract										-
//- Descript	:	Contract Canceln										-
//- Args		:	(int)    $sDsId				- Listen Typ				-
//-					(int)	 $nReederId			- Company ID				-
//- Ret-Values	:	(string) $sMsg				- Fehler Hinweis			-
//- created		:	29.01.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MyCancelContract($sDsId, $nReederId)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";														// Fehlertext

	$sSqlRemContract = "	UPDATE 	Contracts
							SET		DeclinedBySo = CURRENT_TIMESTAMP
									, BySo		 = '". $_SESSION['whoiswho'] ."'
							WHERE	ID = ". $sDsId ."
									AND CompanyID = ". $nReederId ."
						;";

	//ProtocN("ConractsWP: sSqlRemContract", $sSqlRemContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();										// Neues DB Object
		$aDbResult	= $db->execute($sSqlRemContract);				// Query
		unset($db);													// DB Object zerstoeren

		if ($aDbResult == false)									// Fehler aufgetreten ?
		{
			ProtocN("ConractsWP: Problems occurred when saving", $sSqlRemContract, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "ConractsWP: Problems occurred when saving <br>";
		}
		else														// Kein Fehler, Last Action speichern
			InsertContractLastAction($sDsId, "Contract Declined by Ship Manager");
	}
	else
		ProtocN("Contracts: sSqlRemContract", $sSqlRemContract, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;													// Zurueck mit Fehlertext
} // MyCancelContract()


//---------------------------------------------------------------------------
//- Name		:	MyGetListContracts										-
//- Descript	:	Daten fuer Contract Listen aus DB lesen					-
//- Args		:	(int)    $nList				- Listen Typ				-
//-					(string) $sRoleID			- Role ID					-
//-					(int)	 $nCompanyID		- Company ID				-
//-					(array)	 $aAccess4			- Access for				-
//-					(int)	 $nReederID			- Reeder ID					-
//-					(int) 	 $nCancelFilter		- Cancel Filter				-
//-					(string) $sDateFrom			- Date From					-
//-					(string) $sDateTo			- Date To					-
//-					(bool)	 $bStart			- Startaufruf				-
//-					(int)	 $nCtrWithoutPmsc	- Contr ohne PMSC			-
//-					(string) $sDbOrder			- Sort Reihenfolge			-
//- Ret-Values	:	(array)  $aListContracts	- Contract Daten			-
//- created		:	29.01.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MyGetListContracts($nList, $sRoleId, $nCompanyId, $aAccess4, $nReederId, $nStatusFilter, $sDateFrom, $sDateTo, $nCtrWithoutPmsc = 0, $sDbOrder = "")
{
	$sWhere = "";

	//ProtocN("ContractsWP: nStatusFilter", $nStatusFilter, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	//ProtocN("ContractsWP: sDateFrom", $sDateFrom, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	//ProtocN("ContractsWP: sDateTo", $sDateTo, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	//ProtocN("ContractsWP: sDbOrder", $sDbOrder, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if (stristr((string) $sDbOrder, "DropOffEta"))										// DropOffEta erkannt
		$sDbOrder = str_replace("DropOffEta", "DropOffEtaSort", (string) $sDbOrder);		//	in Sort Datum umsetzen

	if (stristr((string) $sDbOrder, "BoardingEta"))										// Boarding Eta erkannt
		$sDbOrder = str_replace("BoardingEta", "BoardingEtaSort", (string) $sDbOrder);	//	in Sort Datum umsetzen

	$sWhere = "WHERE c.CompanyID = ". $nReederId ." ";				// Where mit Reeder vorbelegen

	switch ($nStatusFilter)											// Status Filter auswerten
	{
		case 1:														// Declined
			$sWhere .= " AND DeclinedBySo IS NOT NULL ";			// Declined in DB gesetzt
			break;

		case 2:														// all
			break;

		default:													// 0 = Transits
			$sWhere .= " AND DeclinedBySo IS NULL 
						 AND ConcludedBySo IS NOT NULL ";			// Declined nicht gesetzt, Concluded gesetzt in DB
			break;
	} // switch

	if ($sDateFrom != "")											// Datum von
	{
		$sDateFrom = Date2SearchDate($sDateFrom);					// In Suchdatum umwandeln
		$sWhere .= " AND DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')	>= ". $sDateFrom ."";
	}

	if ($sDateTo != "")												// Datum bis
	{
		$sDateTo = Date2SearchDate($sDateTo);						// In Suchdatum umwandeln
		$sWhere .= " AND DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')	<= ". $sDateTo ."";
	}

	$sWhere .= $nCtrWithoutPmsc == 0 ? " AND CtrWithoutPmsc = 0 " : " AND CtrWithoutPmsc = 1 ";


//---
//- Daten aus DB lesen
//---
	$sSqlContractDaten = "	SELECT		/*DISTINCT*/
										c.ID										AS	ID
										, c.ContractID								AS	ContractID
										, c.CompanyID								AS	CompanyID
										, lc.Name									AS	CompanyName
										, c.VesselName								AS	VesselName
										, lv.IMO									AS	IMO
										, c.fk_pmsc									AS	PmscID
										, lc2.Name									AS	PmscName
										, c.ApproveDeclineByPmsc					AS	ApproveDeclineByPmsc
										, c.CtrWithoutPmsc							AS	CtrWithoutPmsc
										, cbd.BoardingPoint							AS	BoardingPoint
										, cbd.DropOffPoint							AS	DropOffPoint
										, DATE_FORMAT(c.Proposed, '%Y%m%d')			AS	Proposed
										, DATE_FORMAT(c.ConcludedBySo, '%d.%m.%Y')	AS	ConcludeDate
										, DATE_FORMAT(c.ConcludedBySo, '%Y%m%d')	AS	ConcludeDateSort
										, DATE_FORMAT(cbd.BoardingEta, '%d.%m.%Y')	AS	BoardingEta
										, DATE_FORMAT(cbd.DropOffEta, '%d.%m.%Y')	AS	DropOffEta
										, DATE_FORMAT(cbd.BoardingEta, '%Y%m%d')	AS	BoardingEtaSort
										, DATE_FORMAT(cbd.DropOffEta, '%Y%m%d')		AS	DropOffEtaSort

							FROM		Contracts									AS	c
							LEFT JOIN	lov_vessels									AS	lv	ON	lv.IMO		 		= c.IMO
							LEFT JOIN	lov_clients									AS	lc	ON	lc.ID		 		= c.CompanyID
							LEFT JOIN	lov_clients									AS	lc2	ON	lc2.ID		 		= c.fk_pmsc
							LEFT JOIN 	client_vessels								AS	cv	ON	cv.fk_vessel 		= lv.ID
							LEFT JOIN	ContractBoardingDropoff						AS	cbd	ON	cbd.ContractRefID	= c.ID
							". $sWhere ."
							ORDER BY	". $sDbOrder ."
						;";

	//ProtocN("ContractsWP: sSqlContractDaten", $sSqlContractDaten, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();										// Neues DB Object
	$aListContracts	= $db->GetDBAssoc($sSqlContractDaten);			// Query
	unset($db);														// DB Object zerstoeren

	return $aListContracts;											// DB Liste zurueck
} // MyGetListContracts


//---------------------------------------------------------------------------
//- Name		:	MyGetNotExpiredAccessByContractId						-
//- Descript	:	Lesen eines nicht abgelaufenen Tmp Access Eintrag aus DB-
//- Args		:	(string) $sContractId		- Contract ID				-
//- Ret-Values	:	(string) $sExpirationDate	- Expiration Date			-
//- created		:	29.01.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MyGetNotExpiredAccessByContractId($sContractId)
{
	$sExpirationDate = "";
	$sSql = "	SELECT		DATE_FORMAT(ExpirationDate, '%d.%m.%Y')		AS	Expiration
				FROM 		ContractShowLogin
				WHERE 		ContractID = '". $sContractId ."'
							AND DATE_FORMAT(CURRENT_TIMESTAMP, '%Y%m%d') <= DATE_FORMAT(ExpirationDate, '%Y%m%d')
			;";
	//ProtocN("Contracts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();												// neues DB Object
	$aDummy	= $db->GetSqlValue($sSql, $sExpirationDate);			// Query
	unset($db);														// DB Object zerstoeren

	return $sExpirationDate;										// Zurueck mit Datum
} // MyGetNotExpiredAccessByContractId()


//---------------------------------------------------------------------------
//- Name		:	MyOwnHtmlTabHeader										-
//-																			-
//-				ACHTUNG. Aufgrund der vielen speziellen Besonderheiten		-
//-							kann nicht auf die LIB Funktion zurueck-		-
//-							gegriffen werden, sondern gibt es hier die 		-
//-							eigene Version									-
//-																			-
//- Descript	:	Tabellen Header fuer HTML Page erzeugen					-
//-						bzw. Spaltenueberschriften erzeugen.				-
//- Args		:	(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sOriginalFile	- Dieser Filename				-
//-					(int)	 $nMenuId		- Menu ID						-
//-					(int)	 $nClientId		- Client ID						-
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
//- created		:	29.01.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MyOwnHtmlTabHeader($sName, $sOriginalFile, $nMenuId, $nClientId, $aColumnheader, $aDbFields, $nFilter = 0, $sWrap = "nowrap", $nAnzLeer = 0, $sShow = "", $sAddStr = "", $bSort = false, $bReadOnly = false, $bExport = false, $aColumsize = [], $nTableWidth = 100, $nColspan = 1)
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
				case "Price":
				case "Proposals":
					break;

				default:											// Sort Buttons anzeigen
					echo "<span style='white-space:pre;'>";
					echo "&nbsp;&nbsp;<a href='javascript:MyFunOrderTab(\"". $sOriginalFile ."\", \"". $nMenuId ."\", \"". $nClientId ."\", \"". $sFn ."\",\"". $nFilter ."\",\"". $sShow ."\",\"". $sAddStr ."\")'><img src='images/pfeil_oben_b.gif' border=0></a>".
						 "&nbsp;<a href='javascript:MyFunOrderTab(\"". $sOriginalFile ."\", \"". $nMenuId ."\", \"". $nClientId ."\", \"". $sFn ."%20DESC\",\"". $nFilter ."\",\"". $sShow ."\",\"". $sAddStr ."\")'><img src='images/pfeil_unten_b.gif' border=0></a>";
					echo "</span>";
					break;
			} // switch
		}
		echo "</TH>\n";
	} // foreach

	if ($nAnzLeer > 0)												// Anzahl Leerfelder fuellen
		echo "	<th class='tabheader' colspan=". $nAnzLeer ." style='width:1%' style='vertical-align: top;'>&nbsp;</th>\n";

	echo "	</TR></thead>\n";
} // MyOwnHtmlTabHeader()


//---------------------------------------------------------------------------
//- Name		: 	MySelectFilter											-
//- Descript	:	Filter Auswahl											-
//- Args		:	(int) 	 $nMenuId			- Menu ID					-
//-					(int)	 $sRoleId			- Role ID					-
//-					(int)	 $nCompanyId		- Company ID				-
//-					(string) $sOriginalFile		- Dieses File hier			-
//-					(int)	 $sFilterClient		- Filter Client				-
//-					(int)	 $sFilterVessel		- Filter Vessel				-
//- Ret-Values	:	keine (void)											-
//- created		:	30.01.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MySelectFilter($nMenuID, $sRoleId, $nReederId, $sOriginalFile, $nStatusFilter, $sDateFrom, $sDateTo)
{
	$nAnzTabs  = 8;
	$nTmpTabs  = 0;
	$sAddWhere = "";

	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "SelectFilter");	// Sub Table starten
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");					// Tabs formatieren
	HtmlTrOpen();													// TR oeffnen

 	if ($_SESSION['Role'] == CLIENT_MRQ) 							// Nur MRQ bekommt diese Auswahl
 	{
		MySelectReeder($nMenuID, $nReederId, $sOriginalFile);		// ShipManager auswaehlen
		$nTmpTabs = 2;												// Tabzaehler erhoehen
	}


//---
//- Filter: Transit / Decline / all
//---
	$aStatus = ['Transit', 'Declined', 'all'];
	echo "<TD class='norm_text ohne_rahmen' colspan='1'> Status:\n";
	echo "<SELECT name='st' id='st'>\n";

	foreach ($aStatus AS $nKey => $aStatusEntry)
	{
		$sSelect = $nStatusFilter == $nKey ? 'selected' : '';
		echo "<OPTION value='". $nKey ."' ". $sSelect ."> ". $aStatusEntry ." </OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "</TD>\n";

	$nTmpTabs++;													// Tabzaehler erhoehen


//---
//- From
//---
	HtmlMakeLabel("from Entry Point", "ohne_rahmen text_norm", "text-align:right;", 1);
	HtmlMakeInputField("DateFrom", "text", "width_80px", $sDateFrom, false, "", "", "", 1, "class='ohne_rahmen' nowrap",
											"<a href=\"javascript:OpenKalender('DateFrom')\"><img src='images/calendar.png' border='0'></a>");
	$nTmpTabs++;													// Tabzaehler erhoehen


//---
//- To
//---
	HtmlMakeLabel("to Entry Point", "ohne_rahmen text_norm", "text-align:right;", 1);
	HtmlMakeInputField("DateTo",   "text", "width_80px", $sDateTo,   false, "", "", "", 1, "class='ohne_rahmen' nowrap",
											"<a href=\"javascript:OpenKalender('DateTo')\"><img src='images/calendar.png' border='0'></a>");
	$nTmpTabs++;													// Tabzaehler erhoehen


//---
//- Filter: Button
//---
	HtmlMakeInputField("SetFilter", "button", "button_border", "Show", true, "", "", "onclick=\"javascript:MyShowFilter(this, '". $sOriginalFile ."', '". $nMenuID ."');\"", ($nAnzTabs - $nTmpTabs), "class='ohne_rahmen'", "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>");

	HtmlTrClose();													// TR schliessen
	HtmlSubTableEnd();												// Sub Table schliessen
} // MySelectFilter()


//---------------------------------------------------------------------------
//- Name		:	MySelectReeder											-
//- Descript	:	HTML Selectionsbox (DropDown) Reeder					-
//- Args		:	(int) 	 $nMenuID		- Menue ID						-
//-					(int) 	 $nReederId		- Reeder ID						-
//-					(string) $sOriginalFile	- Dieser Filename hier			-
//- Ret-Values	:	keine (void)											-
//- created		:	29.01.2018 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function MySelectReeder($nMenuID, $nReederId, $sOriginalFile)
{
	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		deleted IS NULL
								AND activated IS NOT NULL
								AND role = '" . CLIENT_REEDER . "'
					ORDER BY	Name
				;";
	//ProtocN("ContractsWP: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	 = new db();											// Neues DB Object
	$aReeder = $db->GetDBAssoc($sSql);								// Query
	unset($db);														// DB Object zerstoeren

	//DebugArray($aReeder, "ContractsWP - ". __FUNCTION__ ." - ". __LINE__ ." - aReeder", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	echo "<TD colspan='2' class='norm_text ohne_rahmen'> Select ship manager:\n";
	echo "<SELECT class='width_180px' name='s' id='s'>\n";
	echo "<OPTION value=''>&nbsp;</OPTION>\n";

	foreach ($aReeder AS $aReederEntry)
	{
		$nReederId == $aReederEntry['ID'] ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aReederEntry['ID'] ."' ". $sSelect ."> ". htmlentities((string) $aReederEntry['Name']) ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "</TD>\n";
} // MySelectReeder()


?>