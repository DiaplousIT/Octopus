<?php

//---------------------------------------------------------------------------
//- Name	: 	userprot.php												-
//- Descript:	Aufbau der HTML Page Benutzerdatenprotokoll					-
//- created	:	17.07.2009 - B. Fischer										-
//- change	:	22.11.2011 - B. Fischer										-
//-					- UserProtOut()			geaendert						-
//-					- SelectUser()			zugefuegt						-
//-					- $sUid	zugefuegt fuer User Selektion					-
//-				 4.11.2011 - B. Fischer										-
//-					- Berechtigungsverwaltung eingebunden, hierfuer			-
//-						$aBerechtigung, $nMenuID, $nBerID  zugefuegt		-
//-				 6.01.2012 - B. Fischer										-
//-					- SelectUser()		geaendert							-
//-				28.05.2014 - B. Fischer										-
//-					- RemoteIP + RemotePort in die Tabelle zugefuegt		-
//-					- UserProtOut()						geaendert			-
//-				 2.06.2014 - B. Fischer										-
//-					- SelectUser()						geaendert			-
//-					- ReadUserProt()					geaendert			-
//-				 9.09.2014 - B. Fischer										-
//-					- SelectUser()						geaendert			-
//-					- JS:SelUser()						zugefuegt			-
//-																			-
//-				 5.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				14.01.2016 - B. Fischer										-
//-					- $bExport + $bViewStatistic zugefuegt					-
//-					- UserProtStatOut()					zugefuegt			-
//-					- GetAnzUserLogins()				zugefuegt			-
//-					- GetLoginCompanies()				zugefuegt			-
//-					- GetUserLoginsByCompany()			zugefuegt			-
//-					- StatistikFilter()					zugefuegt			-
//-				 5.10.2017 - B. Fischer										-
//-					- UserProtOut()						geaendert			-
//-					- Company in Tabelle eingebunden						-
//-				 5.03.2019 - B. Fischer										-
//-					- ReadUserProt()					geaendert			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
UserProtOut();
UserProtStatOut();
GetAnzUserLogins();
GetLoginCompanies();
GetUserLoginsByCompany();
ReadUserProt();
SelectUser();
StatistikFilter();
*/

require_once('lib/constant.php');
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');


// ShowGET();
// ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "Benutzerdaten Protokoll";						// Name HTML Funktion
$sHelpFile		= "userprot";										// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET['mode'];									// Modus uebernehmen
$nDsnr			= $_GET['key'];										// Datensatznummer
$sTitle			= "Benutzerdaten Protokoll";						// Tabellentitel
$aColumnheader	= ["Name", "Password", "Company", "Logindatum", "Remote IP", "Remote Port", "Status"];	 	
$aDbFields		= ["name", "password", "Company", "datetime", "RemoteIP", "RemotePort", "status"];
$sMsg			= "";												// Feld fuer Messages
$bViewPw 		= false;											// View Passwords 
$sStartDate			= date('d.m.Y', mktime(0, 0, 0, 1, 1, date("Y")));	// 1. Januar des akt. Jahres


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");

isset($_GET['p'])			&& $_GET['p']  != '1'		? $bViewPw 			= true				: $bViewPw			= false; 
isset($_GET['ex'])			&& $_GET['ex'] == '1'		? $bExport			= true 				: $bExport			= false; 
isset($_GET['st'])			&& $_GET['st'] == '1'		? $bViewStatistic	= true 				: $bViewStatistic	= false; 
isset($_GET['u'])			&& $_GET['u'] != ''			? $sUid				= $_GET['u']		: $sUid 			= '30days'; 
isset($_GET['c']) 			&& $_GET['c'] != ''			? $nCompanyId		= $_GET['c']		: $nCompanyId = -1;

isset($_POST['Company'])	&& $_POST['Company'] != ''	? $nCompanyId		= $_POST['Company']					: "";
isset($_POST['DateFrom'])	&& $_POST['DateFrom'] != "" ? $sDateFrom		= SecureInput($_POST['DateFrom'])	: $sDateFrom 	= $sStartDate;


if (isset($_GET['s']))												// Wurde Schalter uebergeben? 
{
	if ($_GET['s'] == "cl")											// Schliessen gefordert
	{
		SystemSperren();											// System schliessen
		$bSystemAktiv = false;										// Status merken
	}
	elseif ($_GET['s'] == "op")										// Oeffnen gefordert
	{
		SystemOeffnen();											// System freigeben
		$bSystemAktiv = true;										// Status merken
	}
}

$nTabBreite = $bViewPw == 1 ? 80 : 60;
$aTmpArg['ViewPw'] = $bViewPw;
$aTmpArg['$bViewStatistic'] = $bViewStatistic;
$aTmpArg['CompanyId'] = $nCompanyId;


//---
//- JavaScript
//---
$sJs =  "

			function SelUser(Dieses)
			{
				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&u='+Dieses.value+'';
				document.data.submit();
			} // SetValidfilter()

			function MySelectCompany(nMenuId)
			{
				//alert('mySelectCompany - nMenuId=('+nMenuId+')');
				document.data.action='". $sOriginalFile ."?B='+nMenuId+'&st=1';
				document.data.submit();
			} // MySelectCompany()

		";


//---
//- HTML Header Bereich erzeugen
//---
if ($bExport == false)
{
	HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);	// HTML Header aufbauen (lib)
	HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $bViewPw, "", "", "", "", $nTabBreite, $aTmpArg);
}
else
	SetExportHeader($sTitle, 3);									// Export File Header aufbauen

if ($bViewStatistic == false)
{
	SelectUser($sOriginalFile, $sUid, $nMenuID);
	HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "", 0, "", "", false, $bViewPw);	// Tabelle mit Ueberschrift erzeugen (lib)
}


//---
//- Userprotokoll Eigener Daten-/Tabellenbereich 
//---
if ($bViewStatistic == true)										// Statistik anzeigen
{
	if ($bExport == false)											// Web Modus
	{
		HtmlSubTableStart(6, "ohne_rahmen", "border:0;");			// Subtable oeffen
		HtmlEmptyTabColums(6, "ohne_rahmen");						// Subtablespalten formatieren
		StatistikFilter($sOriginalFile, $nMenuID, $nCompanyId, $sDateFrom);		// Statistik Filter anzeigen
		HtmlSubTableEnd();											// Subtable schliessen
	}

	UserProtStatOut($nCompanyId, $sDateFrom, $bExport);				// Statistik
}
else
	UserProtOut($aDbFields, $bViewPw, $sUid);						// UserProtokoll Tabelle ausgeben


//---
//- HTML Foot Bereich erzeugen
//---
if ($bViewStatistic == false)
	HtmlTabHeaderFoot();											// Tabelheader ende

if ($bExport == false)
{
	HtmlBodyFoot($sName);											// HTML Bodyende (lib)
	HtmlFoot($sName);												// HTML Seitenende (lib)
}



//---
//- Funktionen --------------------------------------------------------------
//--- 

//---------------------------------------------------------------------------
//- Name		:	UserProtOut												-
//- Descript	:	Tabelle User Protokoll erzeugen							-
//- Args		:	(array)  $aDbFields		- Datenbank Feldnamen (tab.namen-
//-					(bool)	 $bViewPw		- PW Anzeige					-
//-					(string) $sUid			- Anzeige Filter				-
//- Ret-Values	:	keine (void)											-
//- created		:	17.07.2009 - B. Fischer									-
//- change		:	22.11.2010 - B. Fischer									-
//-						- Passwordanzeigen (spalte) Ein-/Ausschaltbar		-
//-					22.09.2011 - B. Fischer									-
//-						- $sUid zugefuegt (Filtern nach Benutzer)			-
//-					28.05.2014 - B. Fischer									-
//-						- RemoteIP + RemotePort in die Ausgabe eingebunden	-
//-					 5.10.2017 - B. Fischer									-
//-						- Company zugefuegt									-
//---------------------------------------------------------------------------

function UserProtOut($aDbFields, $bViewPw, $sUid)
{
	$sOriginalFile = basename(__FILE__);
	$aUserLog = ReadUserProt($sUid);

	foreach($aUserLog as $nUserKey => $aUserEntry)
	{
		$nDontEdit = 0;

		HtmlTrOpen();													// TR Oeffnen

		foreach ($aDbFields as $nDbKey => $sFn)
		{
			$sText	= $aUserEntry[$sFn];
			$nId	= $aUserEntry['id'];			// Userprotokoll ID
			$sColor = "style='color:#000000;'"; 

			if ($sFn == "password")
				if ($bViewPw == false)
					$sText = "";

			if ($sFn == "status")
			{
				if (($aUserEntry[$sFn] == "0") || ($aUserEntry[$sFn] == "1"))
				{
					$aUserEntry[$sFn] == "0" ? $sText = "Fehler" : $sText = "OK";
					$aUserEntry[$sFn] == "0" ? $sColor = "style='color:#FF0000;'" : $sColor = "style='color:#000000;'";
				}
				else
				{
					$aUserEntry[$sFn] == false ? $sText = "Fehler" : $sText = "OK";
					$aUserEntry[$sFn] == false ? $sColor = "style='color:#FF0000;'" : $sColor = "style='color:#000000;'";  
				}
			}

			if ((($sFn == "RemoteIP") ||
				($sFn == "RemotePort")) &&
				($sText == ""))
					$sText = "&nbsp;";


			if (($sFn == "Company") && 
				($sText == ""))
					$sText = "&nbsp;";

			if ($sText != "")
				echo "<TD ". $sColor .">". $sText ."</TD>\n";
		} // foreach
		HtmlTrClose();													// TR schliessen

	} // foreach
} // UserProtOut()


//---------------------------------------------------------------------------
//- Name		:	UserProtStatOut											-
//- Descript	:	Tabelle mit Anzahl Logins der User pro Company			-
//- Args		:	(int)	 $nCompanyId	- Company ID					-
//-					(string) $sDateFrom		- From Date						-
//-					(bool)	 $bExport		- Export Funktion				-
//- Ret-Values	:	keine (void)											-
//- created		:	14.01.2016 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function UserProtStatOut($nCompanyId, $sDateFrom, $bExport = false)
{
	$sName = null;
 $bViewPw = null;
 $aCompanies = GetLoginCompanies($nCompanyId);					// Companies aus DB lesen

	if ($nCompanyId <= 0)											// All ? dann MRQ zufuegen
	{
	 	$nAnzCompanies = is_countable($aCompanies) ? count($aCompanies) : 0;						// Anzahl feststellen
	 	$aCompanies[++$nAnzCompanies]['ID'] = 0;					// MRQ ID zufuegen
	 	$aCompanies[$nAnzCompanies]['Name'] = 'MRQ';				// MRQ Name zufuegen
	}

	if ($bExport == true)											// Export Ausgabe
	{
 		HTMLSpaceline("", 1, 1, 15);								// Abstandszeile
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Logins since: ". $sDateFrom ."", "text_norm", "", 1);	// Tab Headline
 		HtmlTrClose();												// TR schliessen
 		HTMLSpaceline("", 1, 1, 15);								// Abstandszeile
	}

	$aColumnheader	= ["Company", "User Name", "Login", "Number of logins"];
	$aDbFields		= ["Company", "UserName", "LoginName", "AnzLogins"];
	HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "", 0, "", "", false, $bViewPw);	// Tabelle mit Ueberschrift erzeugen (lib)

	foreach ($aCompanies AS $aCompanyEntry)
	{
		$aUserLogins = GetUserLoginsByCompany($aCompanyEntry['ID']);

		foreach ($aUserLogins AS $aUserLoginsEntry)
		{
			HtmlTrOpen();											// TR Oeffnen

 			$nAnzLogins = GetAnzUserLogins($aUserLoginsEntry['LoginName'], $sDateFrom);
 			HtmlMakeLabel($aCompanyEntry['Name'], 			"text_norm", "", 1);	// Tab Headline
 			HtmlMakeLabel($aUserLoginsEntry['UserName'],	"text_norm", "", 1);	// Tab Headline
 			HtmlMakeLabel($aUserLoginsEntry['LoginName'],	"text_norm", "", 1);	// Tab Headline
 			HtmlMakeLabel($nAnzLogins,						"text_norm", "text-align:right;", 1);	// Tab Headline

 			HtmlTrClose();											// TR schliessen
		} // foreach
	} // foreach

	HtmlTabHeaderFoot();											// Tabelheader ende
} // UserProtStatOut()


//---------------------------------------------------------------------------
//- Name		:	GetAnzUserLogins										-
//- Descript	:	Anzahl User Logins aus Protokoll lesen					-
//- Args		:	(string) $sLoginName	- Login Name					-
//-					(string) $sDateFrom		- From Date						-
//- Ret-Values	:	(int)	 $nAnzLogins	- Anzahl						-
//- created		:	14.01.2016 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetAnzUserLogins($sLoginName, $sDateFrom = "")
{
	$sAddWhere = "";
	$nAnzLogins = "0";

	if ($sDateFrom != "")
	{
		$sDateFrom = Date2SearchDate($sDateFrom);
		$sAddWhere .= " AND DATE_FORMAT(ul.logindatetime, '%Y%m%d')	>= ". $sDateFrom ."";
	}

	$sSql = "	SELECT		count(ul.ID)
				FROM		user_logins			AS	ul
				WHERE		ul.name = '". $sLoginName ."'
							". $sAddWhere ."
			;";
	//ProtocN("userprot: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $nAnzLogins);
	unset($db);

	return $nAnzLogins;
} // GetAnzUserLogins()


//---------------------------------------------------------------------------
//- Name		:	GetLoginCompanies										-
//- Descript	:	Company Daten aus DB lesen								-
//- Args		:	(int)	 $nCompanyId	- Company ID					-
//- Ret-Values	:	(array)	 $aCompanies	- Company Daten array			-
//- created		:	14.01.2016 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetLoginCompanies($nCompanyId = -1)
{
	$sWhere = $nCompanyId == -1 ? "" : " WHERE ID = ". $nCompanyId ." ";

	$sSql = "	SELECT		ID
							, Name
				FROM		lov_clients
				". $sWhere ."
				ORDER BY	Name
			;";
	//ProtocN("userprot: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db			= new db();
	$aCompanies	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aCompanies;	
} // GetLoginCompanies()


//---------------------------------------------------------------------------
//- Name		:	GetUserLoginsByCompany									-
//- Descript	:	User einer Company aus User DB lesen					-
//- Args		:	(string) $nCompanyId	- Company ID					-
//- Ret-Values	:	(array)	 $aUserLogins	- User Daten					-
//- created		:	14.01.2016 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetUserLoginsByCompany($nCompanyId)
{
	if ($nCompanyId == 0)
		$sWhere = " lu.fk_company IS NULL ";
	else 
		$sWhere = " lu.fk_company = ". $nCompanyId ." ";

	$sSql = "	SELECT		lu.User_ID
							, lu.LoginName
							, lu.UserName
				FROM		lov_user			AS	lu
				WHERE		". $sWhere ."
				ORDER BY	lu.LoginName
			;";
	//ProtocN("userprot: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db				= new db();
	$aUserLogins	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aUserLogins;
} // GetUserLoginsByCompany()


//---------------------------------------------------------------------------
//  Funktion/Name   :   ReadUserProt										-
//  Description     :   Userprotokolleintraege lesen						-
//  Values          :   (string) $sUid		- User Id fuer Benutzerfilter	-
//  Returnvalue     :   (array) $aDbData - Eintraege aus DB					-
//  Author          :   Bernd Fischer                                       -
//  Date-Written    :   17.07.2009											-
//  Changes         :	22.09.2011 - B. Fischer								-
//-							- Benutzerfilter $sUid zugefuegt				-
//-						 2.06.2014 - B. Fischer								-
//-							- Auswertung mit Filter true + false zugefuegt	-
//- 					 5.03.2019 - B. Fischer								-
//-							- auf Max 2000 Datensaetze beschraenkt			-
//---------------------------------------------------------------------------

function ReadUserProt($sUid)
{
	$sDbRules	= ", DATE_FORMAT(logindatetime, '%d.%m.%Y %H:%i:%s')	AS datetime ";
	$sUid == '30days'	? $sWhere = "WHERE logindatetime > DATE_ADD(CURRENT_TIMESTAMP, INTERVAL -1 MONTH)" : $sWhere = '';
	$sUid == 'true'		? $sWhere = "WHERE status = 1" : '';
	$sUid == 'false'	? $sWhere = "WHERE status = 0" : '';
	//ProtocN("userprot: sWhere", $sWhere, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if (($sUid != 'all') && 
		($sUid != '30days') &&
		($sUid != 'true') &&
		($sUid != 'false')) 
		$sAddWhere = "name = '". $sUid ."'";
	else
		$sAddWhere = ''; 				//$sAddWhere = "name = '". GetUserLoginNameById($sUid) ."'" : $sAddWhere = '';

	if ($sWhere == "")
		if ($sAddWhere == "")
			$sWhere = "";
		else
			$sWhere = "WHERE ";

	$sSql = "	SELECT 		* 
							". $sDbRules ." 
				FROM 		user_logins
				". $sWhere ."
				". $sAddWhere ."
				ORDER BY 	logindatetime DESC
				LIMIT 2000
			;";
	//ProtocN("userprot: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData;
} // ReadUserProt()


//---------------------------------------------------------------------------
//- Name		:	SelectUser												-
//- Descript	:	Html Dropdownbox fuer Benutzer							-
//- Args		:	(string) $sUser		- 	Benutzername					-
//-					(int)    $nUserId	- 	BenutzerId						-
//-					(int)	 $nMenuID	- 	Menu ID							-
//- Ret-Values	:	keine (void)											-
//- created		:	22.09.2011 - B. Fischer									-
//- change		:	 6.01.2012 - B. Fischer									-
//-						- $nMenuID zugefuegt								-
//-					 2.06.2014 - B. Fischer									-
//-						- Filter true + false login zugefuegt				-
//-					 9.09.2014 - B. Fischer									-
//-						- Select Index in Javascript ausgelagert			-
//---------------------------------------------------------------------------

function SelectUser($sOriginalFile, $sUserName, $nMenuID)
{
	$sSelect = "";

	$sSql = "SELECT	DISTINCT name FROM user_logins GROUP BY name ORDER BY name;";
	$db  		= new db();
	$aDbUser	= $db->GetDBAssoc($sSql);
	unset($db);

	if (sizeof($aDbUser) > 1)
	{
		switch ($sUserName)
		{
			case "all":
			case "true":
			case "false":
			case "30days":
				//$sSelect = "selected";
				$bSelect = true;
				break;
			default:
				//$sSelect = "";
				$bSelect = false;
				break;
		} // switch
		
		echo "<TD align=right>\n";
		echo "<SELECT name='UserName' id='UserName' onChange=\"javascript:SelUser(this); return true;\">\n";
		$sUserName == 'all' ? $sSelect = "selected" : $sSelect = "";
		echo "<OPTION value='all' ". $sSelect ."  > 	all			 </OPTION>\n";
		$sSelect = "";
		$sUserName == '30days' ? $sSelect = "selected" : "";
		echo "<OPTION value='30days' ". $sSelect .">   last 30 days	</OPTION>\n";
		$sSelect = "";
		$sUserName == 'true' ? $sSelect = "selected" : "";
		echo "<OPTION value='true' ". $sSelect ." > 	true logins  </OPTION>\n";
		$sSelect = "";
		$sUserName == 'false' ? $sSelect = "selected" : "";
		echo "<OPTION value='false' ". $sSelect ."> 	false logins </OPTION>\n";
		$sSelect = "";

		foreach ($aDbUser AS $nUserKey => $sUserEntry)
		{
			if ($bSelect == false)
				$sUserName == $sUserEntry['name'] ? $sSelect = "selected" : $sSelect = "";

			echo "<OPTION value='". $sUserEntry['name'] ."' ". $sSelect .">". $sUserEntry['name'] ."</OPTION>\n";
		} // foreach

		echo "</SELECT></TD>\n";
	}
} // SelectUser()


//---------------------------------------------------------------------------
//- Name		:	StatistikFilter											-
//- Descript	:	Statistik Filter anzeigen								-
//- Args		:	(string) $sOriginalFile	- Original Filename (dieser)	-
//-					(int)    $nMenuId		- Menue ID						-
//-					(int)	 $nCompanyId	- Company ID					-
//-					(string) $sDateFrom		- From Date						-
//- Ret-Values	:	keine (void)											-
//- created		:	16.01.2016 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function StatistikFilter($sOriginalFile, $nMenuId, $nCompanyId, $sDateFrom)
{
//---
//- Company _Filter
//---
	$aCompanies = GetLoginCompanies();								// Companies aus DB lesen
	$nAnzCompanies = is_countable($aCompanies) ? count($aCompanies) : 0;							// Anzahl feststellen
	$aCompanies[++$nAnzCompanies]['ID'] = 0;						// MRQ ID zufuegen
	$aCompanies[$nAnzCompanies]['Name'] = 'MRQ';					// MRQ Name zufuegen

	echo "<TD colspan='3' class='ohne_rahmen'>\n";
	echo "<SELECT name='Company' id='Company'>\n";
	echo "<OPTION value='-1'> all </OPTION>\n";
	foreach ($aCompanies AS $nCountryKey => $aCompaniesEntry)
	{
		$nCompanyId == $aCompaniesEntry['ID'] ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aCompaniesEntry['ID'] ."' ". $sSelect ."> ". $aCompaniesEntry['Name'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "</TD>\n";


//---
//- Date from filter
//---
	HtmlMakeLabel("DateFrom: ", "ohne_rahmen text_norm", "text-align:right;", 1);
	HtmlMakeInputField("DateFrom", "text", "width_70px", $sDateFrom, false, "", "", "", 1, "class='ohne_rahmen' nowrap",
			"<a href=\"javascript:OpenKalender('DateFrom')\"><img src='images/calendar.png' border='0'></a>");


//---
//- Select Button
//---
	HtmlMakeInputField("SetFilter", "button", "button_border", "Select", true, "", "", "onclick=\"javascript:MySelectCompany('". $nMenuId ."');\"", 1, "class='ohne_rahmen width_60px'");
} // StatistikFilter()


?>