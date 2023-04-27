<?php

//---------------------------------------------------------------------------
//- Name	:	GenRemark2Contract.php										-
//- Descript:	Remark an alle Contracts mit gleicher SCNo anhaengen		-
//- created	:	 6.11.2015 - B. Fischer										-
//- change	:	28.11.2017 - B. Fischer										-
//-					- SaveRemark2Contracts()					geaendert	-
//-				17.04.2019 - B. Fischer										-
//-					- SaveRemark2Contracts()					geaendert	-
//---------------------------------------------------------------------------

//define('AUTOSUGGEST', true); 										// Autosuggest einbinden
//define('XBTOOLTIP', true); 										// XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
GenRemark2ContractOut();
SaveRemark2Contracts();
*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen
require_once ('lib/email.php');										// Lib Funktionen


$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

// ShowGET();														// Debug GET 
// ShowPOST();														// Debug POST


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "GenRemark2Contract";							// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "GenRemark2Contract";							// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sStep 				= $_GET['step'];								// Blaetterfunktion
$sDsId				= $_GET['key'];									// Datensatznummer
$sTitle				= "Send general remark";						// Fenstertitel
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


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['scn'])	&& $_GET['scn'] 	!= ""	? $nSameContractNo	= SecureInput($_GET['scn'])	: $nSameContractNo 	= 0;
isset($_GET['li']) 	&& $_GET['li'] 		!= ""	? $nList			= SecureInput($_GET['li'])	: $nList = 0;

isset($_POST['contract_notice'])		&& $_POST['contract_notice'] 	!= "" ? $sRemarkText	= SecureInput($_POST['contract_notice'])		: "";


$aTmpArg['SCNo'] = $nSameContractNo;								// Same Contract No merken


if ($sMode == "save")
{
	$sMsg = SaveRemark2Contracts($_POST, $nSameContractNo, $sRoleID);	// Remarks speichern

	if (($bSqlExecAUS == false) &&										// Speichern aktiviert
		($sMsg == ""))													// Kein Fehler
		echo "<script type='text/javascript'> alert('remark has been saved'); </script>";
}


//---
//- JavaScript
//---
$sJs =  "

			function GenRemarkClose()								// Fenster schliessen
			{
				window.close();										// Close Window
			} // GenRemarkClose()


			function GenRemarkSave(nMenuId, nSCNo)					// Speichern
			{
				//alert('GenRemark2Contract - GenRemarkSave: nMenuId=('+nMenuId+'), nSCNo=('+nSCNo+')');
				document.data.action='GenRemark2Contract.php?B='+nMenuId+'&mode=save&scn='+nSCNo+'';
				document.data.submit();
			} // GenRemarkSave()

		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "", "", "", "", "", 70, $aTmpArg);

GenRemark2ContractOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sMode, $sOriginalFile, $sRoleID, $nList, $nSameContractNo, $sRemarkText);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	GenRemark2ContractOut									-
//- Descript	:	Remark editieren										-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int)	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Programm Name				-
//-					(string) $sMode				- Modus						-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(string) $sRoleID			- Role						-
//-					(int)	 $nList				- Listen Modus				-
//-					(int)	 $nSameContractNo	- Same Contract ID			-
//-					(string) $sRemarkText		- Text						-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.11.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GenRemark2ContractOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sMode, $sOriginalFile, $sRoleID, $nList, $nSameContractNo, $sRemarkText)
{
	//ProtocN("GenRemark2Contract: nSameContractNo", $nSameContractNo, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ((is_countable(GetContractIdsBySCNo($nSameContractNo)) ? count(GetContractIdsBySCNo($nSameContractNo)) : 0) > 0)					// Contracts vorhanden
	{
		HtmlSubTableStart(1, "width_100pr", "border:dotted black 1px;");	// Sub Table oeffen
		HtmlEmptyTabColums(1, "ohne_rahmen");								// Anz Tab formatieren
		HtmlTrOpen();														// TR Oeffnen
		echo "<TD class='ohne_rahmen' > <textarea name='contract_notice' id='contract_notice' cols='120' rows='10' wrap='soft'>". $sRemarkText ."</textarea>\n";
		HtmlMakeInputField("SCNo",	"hidden",	"text_bold", $nSameContractNo, true, "", "", "", 1);
		HtmlTrClose();														// TR Schliessen
		HtmlSubTableEnd();													// Sub Table schliessen
	}
	else																	// Keine Contracts mit der SCNo
		echo "<script type='text/javascript'> GenRemarkClose(); </script>";	// Fenster sofort schliessen
} // GenRemark2ContractOut()


//---------------------------------------------------------------------------
//- Name		:	SaveRemark2Contracts									-
//- Descript	:	Remarks speichern										-
//- Args		:	(array)	 $aPostData			- POST Daten				-
//-					(int)	 $nSameContractNo	- Same Contract No			-
//-					(string) $sRoleId			- $sRoleID					-
//- Ret-Values	:	(string) $sMsg				- Fehlertext				-
//- created		:	 6.11.2015 - B. Fischer									-
//- change		:	28.11.2017 - B. Fischer									-
//-						- $aAddArgs zugefuegt (Text in eMail einbinden)		-
//-					17.04.2019 - B. Fischer									-
//-						- $sRemarkText Erweitert mit Company Name			-
//---------------------------------------------------------------------------

function SaveRemark2Contracts($aPostData, $nSameContractNo, $sRoleId)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$nDefIdx = 1;													// Default Index
	$sMsg = "";														// Fehler Text

	$sRemarkText 		= SecureInput($aPostData['contract_notice']);	// Remark Text
	$nSCNo				= SecureInput($aPostData['SCNo']);				// Same Contract No
	//ProtocN("GenRemark2Contract: sRoleId", $sRoleId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == true)										// Debug Mode aktiv
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData,	"GenRemark2Contract - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

	if (($nSameContractNo == 0) ||									// Wenn keine SCNo
		($nSCNo != $nSameContractNo))								// SCNo manipuliert
		return "invalid contract reference";						// sofort zurueck

	$aContractIds = GetContractIdsBySCNo($nSameContractNo);			// Contract IDs der SCNo
	//DebugArray($aContractIds,	"GenRemark2Contract - ". __FUNCTION__ ." - ". __LINE__ ." - aContractIds", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	if ((is_countable($aContractIds) ? count($aContractIds) : 0) == 0)	 								// Contracts vorhanden ?
		$sMsg = "no contracts";										// Fehlertext setzen

	if ($sRemarkText == "")											// Text vorhanden ?
		$sMsg = "no text";											// Fehlertext setzen

	if ($sMsg == "")												// Kein Fehlertext vorhanden
	{
//---
//- Text (Kommunikation) aufbereiten
//---
		$sRemarkText = ltrim($sRemarkText);							// Blanks entfernen
		$sRemarkText = MSSqlRealEscapeString($sRemarkText);			// Sonderzeichen entfernen
		$sNoticeCompanyName = GetCompanyNameById(GetCompanyIdByUserId($_SESSION['myid']));
		$sNoticeCompanyName = $sNoticeCompanyName == "" ? "MRQ" : $sNoticeCompanyName;	//	oder MRQ wenn keine Company

		if ($sRemarkText != "")										// Wenn neuer Text vorhanden
		{
			$sRemarkText = $sRemarkText . "\n\n";
			$sMe		 = $_SESSION['whoiswho'];
			$sRemarkText = date('d.m.Y H:i:s') . " - ". $sNoticeCompanyName ." - ". $sMe .": ".$sRemarkText;
		}

		$sRemarkText = MSSqlRealEscapeString($sRemarkText);			// Sonderzeichen entfernen

		foreach ($aContractIds AS $aContractEntry)					// Alle Contracts durchlaufen
		{
			//ProtocN("GenRemark2Contract: nContractRefId", $aContractEntry['ID'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

			$sSqlNotice = "INSERT INTO ContractNotice
													(
														ContractRefID
														, NoticeDate
														, NoticeUserID
														, NoticeText
													)
												VALUES
													(
														". $aContractEntry['ID'] ."
														, CURRENT_TIMESTAMP
														, ". $_SESSION['myid'] ."
														, '". $sRemarkText ."'
													)
								;";

			//ProtocN("GenRemark2Contract: sSqlNotice", $sSqlNotice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

			if ($bSqlExecAUS == false)
			{
				$db 		= new db();
				$aDbResult	= $db->execute($sSqlNotice);
				unset($db);

				if ($aDbResult == false)
				{
					ProtocN("GenRemark2Contract: Problems occurred when saving", $sSqlNotice, false, __FUNCTION__, __LINE__, "Err.log");
					$sMsg .= "GenRemark2Contract: Problems occurred when saving <br>";
				}
 				else
 				{
 					$aAddArgs = [];							// Argumentenarray anlegen
 					$aAddArgs['RemText'] = $sRemarkText;			// Remark Text
 					SendEmailAlert(4, $aContractEntry['ID'], "", CLIENT_REEDER, __FUNCTION__, __LINE__, $aAddArgs); 	// New Remark
 				}
			}
			else
				ProtocN("GenRemark2Contract: sSqlNotice", $sSqlNotice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		} // foreach
	}

	return $sMsg;
} // SaveRemark2Contracts()


?>