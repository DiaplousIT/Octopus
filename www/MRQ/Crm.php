<?php
//---------------------------------------------------------------------------
//- Name	:	Crm.php														-
//- Descript:	CRM															-
//- created	:	13.11.2017 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
CrmOut();
CrmSave();
GetCrmData();
MyGetClient();
MySelectClient();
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
$sName				= "CRM";										// Name HTML Funktion
$sJSFileName		= "Crm";										// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "CRM";										// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sDsId				= $_GET['key'];									// Datensatznummer
$sTitle				= "CRM";										// Fenstertitel
$nDefIdx			= 1;											// Default Index
$nPmscId			= 0;											// Default Pmsc Id
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$sChMode			= "";
$nAnzTabs			= 10;											// Anzahl Tabs
$aTmpArg 			= [];										// Body Args
$sStartDate			= date('d.m.Y', mktime(0, 0, 0, (date("m") - 6), date("d"), date("Y")));	// Heute - 6 Monat als Timestamp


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
isset($_GET['C']) 		&& $_GET['C']		!= "" ? $nClientId		= $_GET['C'] 		: $nClientId = 0;
isset($_GET['df'])		&& $_GET['df'] 		!= "" ? $sFromDate		= $_GET['df']		: $sFromDate = $sStartDate;

isset($_POST['FromDate'])	&& $_POST['FromDate']	!= "" ? $sFromDate	= SecureInput($_POST['FromDate']) 		: "";
isset($_POST['SearchFor'])	&& $_POST['SearchFor']	!= "" ? $sSearch4	= SecureInput($_POST['SearchFor']) 		: $sSearch4 = "";


//---
//- Mode auswerten
//---
switch ($sMode)														// Modus auswerten
{
	case "save":													// Speichern
		$sMsg = CrmSave($nClientId, $_POST);	// Daten speichern
		//ProtocN("Weapons: sDsId", $sDsId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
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
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $sDsId, "", "", "", $sBodyJSFileName, 90, $aTmpArg, $nAnzTabs);

CrmOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sRoleID, $sFromDate, $nClientId, $sMode, $sSearchString, $sDbOrder, $aTmpArg, $nAnzTabs, $sSearch4);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	CrmOut													-
//- Descript	:	CRM Ausgabe												-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerId			- Berechtigunsindex			-
//-					(int)	 $nMenuId			- Menu ID					-
//-					(string) $sName				- Appl Name					-
//-					(string) $sOriginalFile		- Dieses File hier			-
//-					(string) $sRoleId			- Role ID					-
//-					(string) $sFromDate			- Datum von					-
//-					(int)	 $nClientId			- Client ID					-
//-					(string) $sMode				- Modus						-
//-					(string) $sSearchString		- Suchstring				-
//-					(string) $sDbOrder			- Sortierreihenfolge		-
//-					(array)	 $aTmpArg			- Tmp Array					-
//-					(int)	 $nAnzTabs			- Anz. Tabs					-
//-					(string9 $sSearch4			- Suchstring				-
//- Ret-Values	:	keine (void)											-
//- created		:	13.11.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function CrmOut($aBerechtigung, $nBerId, $nMenuId, $sName, $sOriginalFile, $sRoleId, $sFromDate, $nClientId, $sMode, $sSearchString, $sDbOrder, $aTmpArg, $nAnzTabs, $sSearch4)
{
$sCrmText = null;
 //---
//- Filter anzeigen
//---
	HtmlTrOpen();													// TR oeffnen
	HtmlMakeInputField("FromDate", "text", "width_80px", $sFromDate, false, "", "", "onchange=\"javascript:CrmCheckDatum(this.value, this, 1, 0);\"", 1, "class='or text_norm'", "", false, 0, false, false, "From: ");
	HtmlLeerTd(2, "ohne_rahmen");									// Leere Tab Spalte
	MySelectClient($sOriginalFile, $nMenuId, $nClientId, "Ship Manager", CLIENT_REEDER);
	MySelectClient($sOriginalFile, $nMenuId, $nClientId, "PMSC", CLIENT_PMSC);
	HtmlLeerTd(1, "ohne_rahmen");									// Leere Tab Spalte
	HtmlTrClose();													// TR schliessen


//---
//- History Box
//---
	$aCrm = $nClientId > 0 ? GetCrmData($nClientId, $sFromDate, $sSearch4) : [];
	//DebugArray($aCrm, "Crm - ". __FUNCTION__ ." - ". __LINE__ ." - aCrm", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	if ((is_countable($aCrm) ? count($aCrm) : 0) > 0)											// Nur wenn History gefunden
	{
		foreach ($aCrm AS $aCrmEntry)								// CRM durchlaufen
		{
			$sCrmText .= $aCrmEntry['NoticeText'];					// Texte zum String verketten
		} // foreach$aCrmEntry
	}

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("History:", "ohne_rahmen norm_text", "", 1);		// Label Notice History
	echo "<TD class='ohne_rahmen' colspan='". ($nAnzTabs - 1) ."'>\n";
	echo "<textarea class='background_inactive' name='crm_notice_hist' id='crm_notice_hist' readonly cols='180' rows='25' wrap='soft'>". $sCrmText ."</textarea>\n";
	echo "</TD>\n";
	HtmlTrClose();													// TR schliessen


//---
//- New Text Box
//---
	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("Notice:", "ohne_rahmen norm_text", "", 1);		// Label Notice History
	HtmlMakeInputField("NoticeChange", "hidden", "", "0");			// Status Merker
	echo "<TD class='ohne_rahmen' colspan='". ($nAnzTabs - 2) ."'> <textarea name='crm_notice' id='crm_notice' cols='180' rows='5' wrap='soft'> </textarea>\n";
	HtmlMakeInputField("Save", "button", "button_border width_60px", "Save", true, "", "", "onclick=\"javascript:SaveCrm('". $nMenuId ."','". $nClientId ."');\"", 1, "class='or width_60px'");
	HtmlTrClose();													// TR schliessen
} // CrmOut()


//---------------------------------------------------------------------------
//- Name		:	CrmSave													-
//- Descript	:	CRM Daten in DB speichern								-
//- Args		:	(int)	 $nClientId		- Client ID						-
//-					(array)  $aPostData		- Post Daten					-
//- Ret-Values	:	(array)	 $aCrm			- Array mit CRM Daten			-
//- created		:	13.11.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function CrmSave($nClientId, $aPostData)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";
	$nDefIdx	 = 1;												// Default Index

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData, "Crm - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
		ProtocN("Crm: nClientId", $nClientId, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	}

	$sNoticeText = SecureInput($aPostData['crm_notice']);
	$sNoticeText = ltrim($sNoticeText);
	$sNoticeText = MSSqlRealEscapeString($sNoticeText);

	if ($sNoticeText != "")											// Wenn neuer Text vorhanden
	{
		$sNoticeText = $sNoticeText . "\n\n";
		$sMe		 = $_SESSION['whoiswho'];
		$sNoticeText = date('d.m.Y  H:i:s') . " - ". $sMe .": ".$sNoticeText;

		$sSqlCrm = 	"	INSERT INTO CrmNotice
										(
											ClientID
											, NoticeDate
											, NoticeUserID
											, NoticeText
										)
									VALUES
										(
											". $nClientId ."
											, CURRENT_TIMESTAMP
											, ". $_SESSION['myid'] ."
											, '". $sNoticeText ."'
										)
					;";

		if ($bSqlExecAUS == false)										// Speichern aktiviert ?
		{
			$db 		= new db();										// Neues DB Object
			$aDbResult	= $db->execute($sSqlCrm);						// Query ausfuehren
			unset($db);													// DB Object zerstoeren

			if ($aDbResult == false)									// Query fehler
			{
				ProtocN("Crm: Problems occurred when saving ", $sSqlCrm, false, __FUNCTION__, __LINE__, "Err.log");
				$sMsg = "Crm: Problems occurred when saving<br>";
			}
		}
		else
			ProtocN("Crm: sSqlCrm", $sSqlCrm, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	}

	return $sMsg;
} // CrmSave()


//---------------------------------------------------------------------------
//- Name		:	GetCrmData												-
//- Descript	:	CRM Daten aus DB lesen									-
//- Args		:	(int)	 $nClientId		- Client ID						-
//-					(string) $sFromDate		- Datum von						-
//-					(string) $sSearch4		- Suchstring					-
//- Ret-Values	:	(array)	 $aCrm			- Array mit CRM Daten			-
//- created		:	13.11.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetCrmData($nClientId, $sFromDate, $sSearch4 = "")
{
	$sDateFrom = Date2SearchDate($sFromDate);						// Datum nach Suchdatum umwandeln
	$sWhereSearch = $sSearch4 != "" ? " AND NoticeText LIKE '%". $sSearch4 ."%' " : ""; 

	$sSql	= 	"	SELECT		*
								, DATE_FORMAT(NoticeDate, '%d.%m.%Y')				AS	DateNotice
								, DATE_FORMAT(NoticeDate, '%H:%i:%s')				AS	TimeNotice

					FROM		CrmNotice
					WHERE		ClientID = ". $nClientId ."
								AND DATE_FORMAT(NoticeDate, '%Y%m%d')	>= '". $sDateFrom ."'
								". $sWhereSearch ."
					ORDER BY	ID DESC
				;";
	//ProtocN("Crm: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db		= new db();												// Neues Object
	$aCrm	= $db->GetDBAssoc($sSql);								// Query
	unset($db);														// Object zerstoeren

	return $aCrm;													// Zuruech mit CRM Daten
} // GetCrmData()


//---------------------------------------------------------------------------
//- Name		:	MyGetClient												-
//- Descript	:	Client aus DB lesen										-
//- Args		:	(int)	 $nRole			- Role							-
//- Ret-Values	:	(array)	 $aClient		- Array mit Client Daten		-
//- created		:	13.11.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MyGetClient($nRole)
{
	$sSql	= 	"	SELECT		ID
								, Name
					FROM		lov_clients
					WHERE		deleted IS NULL
								AND activated IS NOT NULL
								AND role = '". $nRole ."'
					ORDER BY	Name
				;";
	//ProtocN("Crm: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db		 = new db();											// Neues Object
	$aClient = $db->GetDBAssoc($sSql);								// Query
	unset($db);														// Object zerstoeren

	return $aClient;												// Zurueck mit Client Daten
} // MyGetClient()


//---------------------------------------------------------------------------
//- Name		:	MySelectClient											-
//- Descript	:	Dropdown Box mit Shipowner Selektion					-
//- Args		:	(string) $sOriginalFile	- Dieses File hier				-
//-					(int)	 $nMenuId		- Menu ID						-
//-					(int)	 $nClientId		- Client ID						-
//-					(string) $sBezeichnung	- Bezeichnung (Feld)			-
//-					(int)	 $nRole			- Role							-
//- Ret-Values	:	(array)  $aClient		- Array mit Clients				-
//- created		:	13.11.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MySelectClient($sOriginalFile, $nMenuId, $nClientId, $sBezeichnung, $nRole)
{
	$aClient = MyGetClient($nRole);
	//DebugArray($aClient, "Crm - ". __FUNCTION__ ." - ". __LINE__ ." - aClient", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	//ProtocN("Crm: nClientId", $nClientId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	echo "<TD colspan='3' class='ohne_rahmen text_norm'> Select ". $sBezeichnung .": \n";
	echo "<SELECT name='C' id='C' onchange=\"SelClient(this, ". $nMenuId .");\">\n";
	echo "<OPTION value=''> </OPTION>\n";

	foreach ($aClient AS $nKey => $aClientEntry)
	{
		$aClientEntry['ID'] == $nClientId ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aClientEntry['ID'] ."' ". $sSelect ."> ". $aClientEntry['Name'] ." </OPTION>\n";
	} // foreach

	echo "</SELECT>";
	echo "</TD>\n";
} // MySelectClient()


?>