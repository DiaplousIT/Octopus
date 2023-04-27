<?php

//---------------------------------------------------------------------------
//- Name	:	PersContactReqInfo.php										-
//- Descript:	Personal Contact Request Informationen anzeigen				-
//- created	:	19.05.2014 - B. Fischer										-
//- change	:	13.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

define('AUTOSUGGEST', true); 										// Autosuggest einbinden
define('XBTOOLTIP', true); 											// XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
PersContactReqInfoOut();
ClearPersContactReqInfo();
GetPersContactInfo();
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
$sName				= "PersContactReqInfo";							// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "PersContactReqInfo";							// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nDsnr				= $_GET['key'];									// Datensatznummer
$sTitle				= "Personal Contact Request Info";				// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index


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

if ($sRoleID != CLIENT_MRQ)
	die("Not authorized to use!!");


//---
//- HTML Ueberparameter auswerten
//---
if ($sMode == "cleared")
{
	$sMsg = ClearPersContactReqInfo($_POST, $nDsnr);
}


//---
//- JavaScript
//---
$sJs =  "

			function OpenPcriPage(sUrl)
			{
				//alert('OpenPcriPage - sUrl=('+sUrl+')');

				var width	= 1600;
				var height	= 850;
			 	var left	= (screen.width  - width) / 2;
				var top		= (screen.height - height) / 2;

				window.open(sUrl, 'OpenPcriPage', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
			} // OpenPcriPage()


			function perform(mode, key)
			{
				switch (mode) 
				{
					case 'cancel':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."';
						document.data.submit();
						break;

					case 'close':
						window.close();
						break;

					case 'cleared':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&key='+key+'';
						document.data.submit();
						break;
				} // switch
			} // perform()


		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "", "", "", "", "", 90, $aTmpArg);

PersContactReqInfoOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nDsnr);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		: 	PersContactReqInfoOut									-
//- Descript	:	Personal Contact Request Info deaktivieren				-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Prog Name					-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(string) $sMode				- Modus						-
//-					(int) 	 $nDsnr				- Datensatz ID				-
//- Ret-Values	:	keine (void)											-
//- created		:	19.05.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function PersContactReqInfoOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nDsnr)
{
	$nDefIdx  = 1;													// Default Index
	$nAnzTabs = 3;
	$aPersContactInfo = GetPersContactInfo($nDsnr);

	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "PersContact");

	HtmlTrOpen();																				// TR Oeffnen
	HtmlMakeLabel("Page:", "ohne_rahmen text_titel");											// Titel
	HtmlMakeLabel($aPersContactInfo[$nDefIdx]['Page'], "ohne_rahmen text_titel", "", 2);		// Value
	HtmlTrClose();																				// TR Schliessen

	HtmlTrOpen();																				// TR Oeffnen
	HtmlMakeLabel("Page Title:", "ohne_rahmen text_titel");										// Titel
	HtmlMakeLabel($aPersContactInfo[$nDefIdx]['Titel'], "ohne_rahmen text_titel", "", 2);				// Value
	HtmlTrClose();																				// TR Schliessen

	HtmlTrOpen();																				// TR Oeffnen
	HtmlMakeLabel("URL:", "ohne_rahmen text_titel");											// Titel
	HtmlMakeLabel($aPersContactInfo[$nDefIdx]['Uri'], "ohne_rahmen text_titel", "", 1);				// Value
	HtmlTrClose();																				// TR Schliessen

	HtmlTrOpen();																				// TR Oeffnen
	HtmlMakeLabel("User name:", "ohne_rahmen text_titel");										// Titel
	HtmlMakeLabel($aPersContactInfo[$nDefIdx]['UserName'], "ohne_rahmen text_titel", "", 2);			// Value
	HtmlTrClose();																				// TR Schliessen

	HtmlTrOpen();																				// TR Oeffnen
	HtmlMakeLabel("Date:", "ohne_rahmen text_titel");											// Titel
	HtmlMakeLabel($aPersContactInfo[$nDefIdx]['PersContactDate']." / ". $aPersContactInfo[$nDefIdx]['PersContactTime'], "ohne_rahmen text_titel", "", 2);
	HtmlTrClose();																				// TR Schliessen

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 10);												// Leerzeile

	HtmlTrOpen();																				// TR Oeffnen
	if ($aPersContactInfo[$nDefIdx]['Aktiv'] == 1)
		HtmlMakeInputField("cleared", "button", "button_border", "cleared", true, "", "", "onclick=\"javascript:perform('cleared', '". $nDsnr ."');\"", $nAnzTabs, "class='ohne_rahmen'");
	else
		HtmlLeerTd(1, "ohne_rahmen");															// Leeres Feld anzeigen
	HtmlTrClose();																				// TR Schliessen

	HtmlSubTableEnd();
} // PersContactReqInfoOut()


//---------------------------------------------------------------------------
//- Name		: 	ClearPersContactReqInfo									-
//- Descript	:	Personal Contact Request Info deaktivieren				-
//- Args		:	(array)	 $aPostData			- POST Daten				-
//-					(int)	 $nDsnr				- Datensatz ID				-
//- Ret-Values	:	(string) $sMsg				- Fehlertext				-
//- created		:	19.05.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ClearPersContactReqInfo($aPostData, $nDsnr)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";														// Fehler Message

	if ($bSqlExecAUS == true)										// Speichern aktiviert ?
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData);										// Debugausgabe des Arrays
		ProtocN("PersContactReqInfo: nDsnr", $nDsnr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	}

	$sSql = "	UPDATE 	PersContactInfo  
				SET 	Aktiv	= 0
				WHERE 	ID	 = ". $nDsnr ."
			;";
	//ProtocN("PersContactReqInfo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)										// Speichern aktiviert ?
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("PersContactReqInfo: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "PersContactReqInfo: Problems occurred when set to clear.<br>";
		}
	}
	else
		ProtocN("PersContactReqInfo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // ClearPersContactReqInfo()


//---------------------------------------------------------------------------
//- Name		: 	GetPersContactInfo										-
//- Descript	:	Personal Contact Request Info aus DB holen				-
//- Args		:	(int)	$nDsnr				- Datensatz ID				-
//- Ret-Values	:	(array) $aPersContactData	- Array Info Daten			-
//- created		:	19.05.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetPersContactInfo($nDsnr)
{
	$sSql = "	SELECT		pci.*
							, DATE_FORMAT(pci.Datum, '%d.%m.%Y')	AS	PersContactDate
							, DATE_FORMAT(pci.Datum, '%H:%i:%s')	AS	PersContactTime

				FROM		PersContactInfo							AS	pci	
				LEFT JOIN	lov_user								AS	lu	ON	lu.User_ID = pci.UserID
				LEFT JOIN	lov_clients								AS	lc	ON	lc.ID = lu.fk_company
				WHERE		pci.ID = ". $nDsnr ."
			;";
	//ProtocN("PersContactReqInfo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  				= new db();
	$aPersContactData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aPersContactData;
} // GetPersContactInfo()


?>