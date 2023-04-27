<?php
//---------------------------------------------------------------------------
//- Name	:	ContractDetailsMailHistory.php								-
//- Descript:	Versendete Contract Details Mails anzeigen					-
//- created	:	26.04.2013 - B. Fischer										-
//- change	:	 5.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ContractDetailsMailHistoryOut();
GetSentMails();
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
$sName				= "ContractDetailsMailHistory";					// Name HTML Funktion
$sJSFileName		= "ContractDetails";							// JavaScript File
$sBodyJSFileName	= "";											// JavaScript File
$sHelpFile			= "ContractDetailsMailHistory";					// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nCoId				= $_GET['key'];									// Datensatznummer
$sTitle				= "Sent Contract Details Mails";				// Fenstertitel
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
isset($_GET['MailHistory']) && $_GET['MailHistory'] == "1"	? $bShowHistory	 = true	: $bShowHistory  = false;


//---
//- JavaScript
//---
$sJs =  "";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, "", $sOriginalFile, $sHelpFile, $sMsg, $sBodyFunction, $nCoId, "", "", "", "", 100);

ContractDetailsMailHistoryOut($aBerechtigung, $nBerID, $nMenuID, $sName, $nCoId);

HtmlBodyFoot($sName);												// Body Ende
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	ContractDetailsMailHistoryOut							-
//- Descript	:	Auflistung der Contracts								-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(int)	 $sName			- Programm Name					-
//-					(int)	 $nCoId			- Contract Id					-
//- Ret-Values	:	keine (void)											-
//- created		:	26.04.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ContractDetailsMailHistoryOut($aBerechtigung, $nBerID, $nMenuID, $sName, $nCoId)
{
	$aColumnheader	= ["Date/Time", "Receiver", "From", "Attachment"];
	$aDbFields		= ["SendDate", "Receiver", "UserName", "File"];
	HtmlTabHeader($sName, $aColumnheader, $aDbFields);				// Tabelle mit Ueberschrift erzeugen (lib)

	$aSentMails = GetSentMails($nCoId);
	//DebugArray($aSentMails, "aSentMails");

	foreach($aSentMails AS $aDbEntry)								// Versendete Files auflisten
	{
		HtmlTrOpen();

		foreach ($aDbFields AS $sFn)
		{
			$nId			= $aDbEntry['ID'];						// Contract ID
			$nTotal			= 0;
			$sStyle2		= "";

			if ($nZeile % 2 == 0)
				$sStyleFirst = "background-color:Gainsboro;";
			else 
				$sStyleFirst = "background-color: #FFFFFF; ";

			$sFn != "" ? $sText = $aDbEntry[$sFn] : "";

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "SendDate":
					$sText = $aDbEntry['SendDate']." / ".$aDbEntry['SendTime'];
					break;

				case "File":
					$sFilename = $aDbEntry['FileName'];
					$sText = "<input type='button' value='". $sFilename ."' class='button_small' style='width:100px' onclick=\"javascript:OpenWindowShowFile('". $aDbEntry['Path'] ."', '". $aDbEntry['FileName'] ."');\">\n";
					break;

				default:											// Alles andere default
					$sStyle2 = "";
					break;
			} // switch

			$sStyle = $sStyleFirst . $sStyle2;
			HtmlMakeLabel($sText, "norm_text", $sStyle);
		} // foreach

		HtmlTrClose();
		$nZeile++;													// Zeilenzaehler erhoehen
	} // foraech
} // ContractDetailsMailHistoryOut()


//---------------------------------------------------------------------------
//- Name		:	GetSentMails											-
//- Descript	:	Versendete eMails aus DB lesen							-
//- Args		:	(int)	 $nCoId			- Contract Id					-
//- Ret-Values	:	(array)	 $aSentMails	- Array mit versandten eMails-
//- created		:	26.04.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetSentMails($nCoId)
{
	$sSql = "	SELECT 		p.*
							, lu.UserName							AS	UserName
							, DATE_FORMAT(dispatched, '%d.%m.%Y')	AS	SendDate
							, DATE_FORMAT(dispatched, '%H:%i:%s')	AS	SendTime

				FROM		postlog									AS	p
				LEFT JOIN	lov_user								AS	lu	ON lu.User_ID = p.fk_user
				WHERE		p.Typ = 'CDM'
							AND p.fk_contract = '". $nCoId ."'
			;";
	//ProtocN("ContractDetailsMailHistory: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aSentMails	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aSentMails;	
} // GetSentMails()


?>