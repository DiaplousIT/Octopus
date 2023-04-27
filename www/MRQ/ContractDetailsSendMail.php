<?php

//---------------------------------------------------------------------------
//- Name	:	ContractDetailsSendMail.php									-
//- Descript:	Mailadresse Erfassung fuer ContractDetails					-
//- created	:	25.04.2013 - B. Fischer										-
//- change	:	29.04.2013 - B. Fischer										-
//-					- GetShipEmailAdr()				zugefuegt				-
//-					- ContractDetailsSendMailOut()	geaendert				-
//-				 8.05.2013 - B. Fischer										-
//-					- ContractDetailsSendMailOut()	geaendert				-
//-																			-
//-				14.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ContractDetailsSendMailOut();
GetShipEmailAdr();
*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen
require_once ('lib/ContractDetailsFunctions.php');					// Lib Funktionen fuer Contract Details


//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sRoleID			= GetUserRoleByUserId($_SESSION['UID']);		// Client Role
$sName				= "ContractDetailsSendMail";					// Name HTML Funktion
$sJSFileName		= "ContractDetails";							// JavaScript File
$sBodyJSFileName	= "";											// JavaScript File
$sHelpFile			= "ContractDetailsSendMail";					// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nCoId				= $_GET['key'];									// Datensatznummer
$sTitle				= "Contract Details Send Mail";					// Fenstertitel
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sBodyFunction		= "";											// Body Funktion
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");

if ($sRoleID != CLIENT_REEDER)										// Nur fuer Reeder zugelassen
	die("Not authorized to use!!");

$nCompanyId = GetCompanyIdByUserId($_SESSION['UID']);


//---
//- HTML Ueberparameter auswerten
//---


//---
//- JavaScript
//---
$sJs =  "";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, "", $sOriginalFile, $sHelpFile, $sMsg, $sBodyFunction, $nCoId, "", "", "", "", 100);

ContractDetailsSendMailOut($nCoId);

HtmlBodyFoot($sName);											// Body Ende
HtmlFoot($sName);												// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 

//---------------------------------------------------------------------------
//- Name		:	ContractDetailsSendMailOut								-
//- Descript	:	Fenster fuer eMail Adresserfassung						-
//- Args		:	(int)	 $nCoId		- Contract DB ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	25.04.2013 - B. Fischer									-
//- change		:	29.04.2013 - B. Fischer									-
//-						- GetShipEmailAdr() eingebunden						-
//-					 8.05.2013 - B. Fischer									-
//-						- Separate Add Adress Info anzeigen					-
//---------------------------------------------------------------------------

function ContractDetailsSendMailOut($nCoId)
{
	$sShipEmailAdr = GetShipEmailAdr($nCoId);

	HtmlSubTableStart(2, "width_100pr", "border:dotted black 0px;", "", "ContractDetailsSendMail");

	HtmlTrOpen();
	HtmlMakeLabel("Ship eMail Address:", "ohne_rahmen text_norm");	// Label eMail Adresse
	HtmlMakeInputField("MailAddress", "text", "width_250px", $sShipEmailAdr, false, "", "", "", 1, "class='ohne_rahmen'");
	HtmlTrClose();

	HtmlTrOpen();
	HTMLSpaceline("ohne_rahmen", 2, 1, 10);							// Leerzeile ausgeben (Abstand)
	HtmlMakeLabel("separate additional address with ';'", "ohne_rahmen text_small", "", 2);	// Infotext
	HtmlTrClose();

	HtmlSubTableEnd();
} // ContractDetailsSendMailOut()


//---------------------------------------------------------------------------
//- Name		:	GetShipEmailAdr											-
//- Descript	:	Default Ship eMail Adr aus DB Stammdaten lesen			-
//- Args		:	(int)	 $nCoId			- Contract DB ID				-
//- Ret-Values	:	(string) $sShipEmailAdr	- Default Ship eMail Adr.		-
//- created		:	29.04.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetShipEmailAdr($nCoId)
{
	$sShipEmailAdr = "";

	$sSql =	"	SELECT		lv.eMail				AS eMail
				FROM		Contracts				AS c 
				LEFT JOIN	lov_vessels				AS lv	ON	lv.IMO = c.IMO 
				WHERE		c.ID = '". $nCoId ."'
			;"; 
	//ProtocN("ContractDetailsSendMail: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $sShipEmailAdr);
	unset($db);

	return $sShipEmailAdr;
} // GetShipEmailAdr()


?>