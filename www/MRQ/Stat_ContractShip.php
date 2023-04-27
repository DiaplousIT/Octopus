<?php
//---------------------------------------------------------------------------
//- Name	:	Stat_ContractShip.php										-
//- Descript:	Statistik Contracte per Schiff								-
//- created	:	10.04.2013 - B. Fischer										-
//- change	:	15.08.2013 - B. Fischer										-
//-					- GetContractVessels()				zugefuegt			-
//-					- Filter aktiviert										-
//-				31.03.2014 - B. Fischer										-
//-					- ShowFilter()						geaendert			-
//-																			-
//-				12.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

define('AUTOSUGGEST', true); 										// Autosuggest einbinden
define('XBTOOLTIP', true); 											// XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ListContracts();
GetContractData();
GetContractVessels();
SetDbSWhere();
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
$sName				= "ContractShip";								// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "ContractShip";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sStep 				= $_GET['step'];								// Blaetterfunktion
$sCoId				= $_GET['key'];									// Datensatznummer
$sTitle				= "Contracts by Ship";							// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index
$nReOpenId			= 0;											// Contract ID Reopen
$nCwdId				= 0;											// Contract Withdrawn ID
$nDecId				= 0;											// Contract Decline ID
$nConId				= 0;											// Contract Conclude ID


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- Userdaten festhalten
//---
$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);				// Userdaten in Array ablegen
$sRoleID	= $aUserData[$nDefIdx]['role'];							// Role ID merken

if ($sRoleID != CLIENT_REEDER)
	die("Not authorized to use!!");

if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '')
	$nReederID = $aUserData[$nDefIdx]['fk_company'];


//---
//- HTML Ueberparameter auswerten
//---
isset($_POST['li']) 		&& $_POST['li'] 		!= ""  && $nList == 0	? $nList		= SecureInput($_POST['li'])			: "";
isset($_POST['CompanyID'])	&& $_POST['CompanyID'] 	!= "" 					? $nCompanyID	= SecureInput($_POST['CompanyID'])	: $nCompanyID = GetCompanyIdByUserId($_SESSION['UID']);
isset($_POST['v']) 			&& $_POST['v'] 			!= "" 					? $nIMO			= SecureInput($_POST['v'])			: $nIMO 		= 0;
isset($_POST['cs']) 		&& $_POST['cs'] 		!= "" 					? $nContrStatus	= SecureInput($_POST['cs'])			: $nContrStatus = 0;


//---
//- JavaScript
//---
$sJs =  "
			function SetListFilter()
			{
				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."';
				document.data.submit();
			} // SetListFilter()

		";


$aWhere = SetDbSWhere($sRoleID, $nCompanyID, $nList, $nIMO);		// DB Where fuer SQL Query erstellen


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile);
ShowFilter($aWhere);
ListContracts($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nList, $nCompanyID, $sRoleID, $nReederID, $aWhere);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 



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
//-					(array)	 $aWhere		- SQL Query WHERE				-
//- Ret-Values	:	keine (void)											-
//- created		:	10.04.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ListContracts($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nList, $nCompanyID, $sRoleID, $nReederID, $aWhere)
{
    $nZeile = 0;
	$aColumnheader	= ["Contract ID", "Ship Manager / Broker", "Vessel", "IMO", "PMSC", "Embarkation Point", "Embarkation ETA", "Disembarkation Point", "Disembarkation ETA", "Status"];
	$aDbFields		= ["ContractID", "CompanyName", "VesselName", "IMO", "PmscName", "BoardingPoint", "BoardingEta", "DropOffPoint", "DropOffEta", "Status"];

	$aListContract = GetContractData($aWhere);

	HtmlTabHeader($sName, $aColumnheader, $aDbFields);				// Tabelle mit Ueberschrift erzeugen (lib)

	foreach($aListContract AS $aDbEntry)
	{
		echo "	<TR>\n";

		foreach ($aDbFields AS $sFn)
		{
			$nId			= $aDbEntry['ID'];						// Contract DB ID
			$nTotal			= 0;
			$sStyle2		= "";

			if ($nZeile % 2 == 0)
				$sStyleFirst = "background-color:Gainsboro;";
			else 
				$sStyleFirst = "background-color: #FFFFFF; ";

			$sFn != "" ? $sText = $aDbEntry[$sFn] : "";

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "Status":
					$sText = GetContractStatus($nId);
					break;

				default:											// Alles andere default
					$sStyle2 = "";
					break;
			} // switch

			$sStyle = $sStyleFirst . $sStyle2;
			HtmlMakeLabel($sText, "norm_text", $sStyle);
		} // foreach

		echo "	</TR>\n";
		$nZeile++;													// Zeilenzaehler erhoehen

	} // foraech
} // ListContracts()


//---------------------------------------------------------------------------
//- Name		:	GetContractData											-
//- Descript	:	Contract Daten aus DB lesen								-
//- Args		:	(array)	 $aWhere		- SQL Query WHERE				-
//- Ret-Values	:	(array)	 $aListContract	- Contract Daten aus DB			-
//- created		:	10.04.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetContractData($aWhere)		//$sRoleID, $nCompanyID, $nList)
{
	$sSqlContractDaten = "	SELECT		c.ID										AS	ID
										, c.ContractID								AS	ContractID
										, c.CompanyID								AS	CompanyID
										, lc.Name									AS	CompanyName
										, c.VesselName								AS	VesselName
										, lv.IMO									AS	IMO
										, c.fk_pmsc									AS	PmscID
										, lc2.Name									AS	PmscName
										, cbd.BoardingPoint							AS	BoardingPoint
										, cbd.DropOffPoint							AS	DropOffPoint

										, DATE_FORMAT(c.Proposed, '%Y%m%d')			AS	Proposed
										, DATE_FORMAT(cbd.BoardingEta, '%d.%m.%Y')	AS	BoardingEta
										, DATE_FORMAT(cbd.DropOffEta, '%d.%m.%Y')	AS	DropOffEta

							FROM		Contracts									AS	c
							LEFT JOIN	lov_vessels									AS	lv	ON	lv.IMO		 		= c.IMO
							LEFT JOIN	lov_clients									AS	lc	ON	lc.ID		 		= c.CompanyID
							LEFT JOIN	lov_clients									AS	lc2	ON	lc2.ID		 		= c.fk_pmsc
							LEFT JOIN	ContractBoardingDropoff						AS	cbd	ON	cbd.ContractRefID	= c.ID
							". $aWhere['sWhere'] ."
							". $aWhere['sWhereAdd'] ."
							ORDER BY	c.ID DESC
						;";
	//ProtocN("Stat_ContractShip: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aListContract	= $db->GetDBAssoc($sSqlContractDaten);
	unset($db);

	return $aListContract;
} // GetContractData()


//---------------------------------------------------------------------------
//- Name		:	GetContractVessels										-
//- Descript	:	Alle Vessel aus Contracte aus DB lesen					-
//- Args		:	(array)	 $aWhere		- SQL Query WHERE				-
//- Ret-Values	:	keine (void)											-
//- created		:	15.08.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetContractVessels($aWhere)
{
	$sSql = "	SELECT		lv.name					AS	VesselName
							,lv.IMO					AS	IMO

				FROM		Contracts				AS	c
				LEFT JOIN	lov_vessels				AS	lv	ON	lv.IMO		 		= c.IMO
				". $aWhere['sWhere'] ."
				GROUP BY	lv.name, lv.IMO
			;";
	//ProtocN("Stat_ContractShip: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aVessels	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aVessels;
} // GetContractVessels()


//---------------------------------------------------------------------------
//- Name		:	SetDbSWhere												-
//- Descript	:	WHERE fuer SQL Query erzeugen							-
//- Args		:	(int)	 $nReederID		- Reeder ID						-
//-					(int)	 $nCompanyID	- Company ID 					-
//-					(int)	 $nList			- Listenart						-
//- Ret-Values	:	(array)	 $aWhere		- SQL Query WHERE				-
//- created		:	10.04.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SetDbSWhere($sRoleID, $nCompanyID, $nList, $nIMO)
{
	$nReederID = null;
 $sWhere = null;
 $sWhereAdd = null;
 $aWhere = [];
 switch ($sRoleID)
	{
		case CLIENT_PMSC:
			$sWhere = "WHERE c.fk_pmsc = ". $nCompanyID ." ";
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

	$sWhere2 = $sWhere;

	if ($nList == PROPOSED_CONTRACTS)
	{
		$sWhere2 .= $sWhere == "" ? " WHERE " : " AND ";
		$sWhere2 .= "	Proposed IS NOT NULL
						AND Completed IS NULL
						AND Withdrawn IS NULL
						AND DeclinedBySo IS NULL
						AND DeclinedByPmsc IS NULL
						AND (ConcludedBySo IS NULL OR ConcludedByPmsc IS NULL)
					  ";
	}
	elseif ($nList == CONCLUDED_CONTRACTS)
	{
		$sWhere2 .= $sWhere == "" ? " WHERE " : " AND ";
		$sWhere2 .=	"	(ConcludedBySo IS NOT NULL OR ConcludedByPmsc IS NOT NULL)
						AND Withdrawn IS NULL 
						AND (DeclinedBySo IS NULL OR DeclinedByPmsc IS NULL)
					";
	}
	elseif ($nList == WITHDRAWN_CONTRACTS)
	{
		$sWhere2 .= $sWhere == "" ? " WHERE " : " AND ";
		$sWhere2 .=	"	Withdrawn IS NOT NULL
					";
	}
	elseif ($nList == DECLINED_CONTRACTS)
	{
		$sWhere2 .= $sWhere == "" ? " WHERE " : " AND ";
		$sWhere2 .=	"	(DeclinedBySo IS NOT NULL OR DeclinedByPmsc IS NOT NULL)
					";
	}
	elseif ($nList == COMPLETED_CONTRACTS)
	{
		$sWhere2 .= $sWhere == "" ? " WHERE " : " AND ";
		$sWhere2 .= "	Completed IS NOT NULL
					  ";
	}
	else
		$sWhere2 .= "";

	if ($nIMO != "0")
		$sWhereAdd .= " AND c.IMO = '". $nIMO ."'";

	$aWhere['sWhere'] = $sWhere2;
	$aWhere['sWhereAdd'] = $sWhereAdd;

	return $aWhere;
} // SetDbSWhere()


//---------------------------------------------------------------------------
//- Name		:	ShowFilter												-
//- Descript	:	Anzeigen der Dropdown / Select Filter					-
//- Args		:	(array)	 $aWhere		- SQL Query WHERE				-
//- Ret-Values	:	keine (void)											-
//- created		:	10.04.2013 - B. Fischer									-
//- change		:	31.03.2014 - B. Fischer									-
//-						- Filter erweitert.  WITHDRAWN_CONTRACTS + 			-
//-							DECLINED_CONTRACTS zugefuegt					-
//-						- CONCLUDED_CONTRACTS zeigt keine withdrawn + 		-
//-							declined mehr an								-
//---------------------------------------------------------------------------

function ShowFilter($aWhere)
{
	$nCols = 4;

	HtmlSubTableStart($nCols, "width_100pr");
	HtmlEmptyTabColums($nCols, "ohne_rahmen");
	HtmlTrOpen();


//---
//- Vessel Filter
//---
	$aVessels = GetContractVessels($aWhere);

	echo "<TD class='norm_text ohne_rahmen'> Ship:\n";
	echo "<SELECT name='v' id='v'>\n";
	echo "<OPTION value=0> all </OPTION>\n";

	foreach ($aVessels AS $nKey => $aVesselEntry)
	{
		$aVesselEntry['IMO'] == $_POST['v'] ? $sFilter = "selected" : $sFilter = "";
		echo "<OPTION value='". $aVesselEntry['IMO'] ."' ". $sFilter ."> ". $aVesselEntry['VesselName'] ." </OPTION>\n";
	} // foreach

	echo "</SELECT>";
	echo "</TD>\n";


//---
//- Contract Filter
//---
	$aCS = [0 => "all", PROPOSED_CONTRACTS => "Proposed", CONCLUDED_CONTRACTS => "Concluded", WITHDRAWN_CONTRACTS => "Withdrawn", DECLINED_CONTRACTS => "Declined", COMPLETED_CONTRACTS => "Completed"];

	echo "<TD class='norm_text ohne_rahmen'> Contract Status:\n";
	echo "<SELECT name='li' id='li'>\n";

	foreach ($aCS AS $nKey => $aCSEntry)
	{
		$nKey == $_POST['li'] ? $sFilter = "selected" : $sFilter = "";
		echo "<OPTION value='". $nKey ."' ". $sFilter ."> ". $aCSEntry ." </OPTION>\n";
	} // foreach
	echo "</SELECT>";
	echo "</TD>\n";


//---
//- View Button
//---
	HtmlLeerTd(1, "ohne_rahmen");
	HtmlMakeInputField("SetFilter", "button", "button_small", "View", false, "", "", "onclick=\"javascript:SetListFilter();\"", 1, "class='ohne_rahmen' style='text-align:right;'");

	HtmlTrClose();
	HtmlSubTableEnd();
} // ShowFilter()


?>