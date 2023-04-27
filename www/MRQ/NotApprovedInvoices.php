<?php

//---------------------------------------------------------------------------
//- Name	:	NotApprovedInvoices.php										-
//- Descript:	Noch nicht ausgestellte Invoices anzeigen					-
//- created	:	 3.08.2015 - B. Fischer										-
//- change	:	30.11.2015 - B. Fischer										-
//-					- UnlockInvoice()						zugefuegt		-
//-					- GetInvoiceFilename()					zugefuegt		-
//-					- SendInvoice()							zugefuegt		-
//-					- UnApproveInvoice()					zugefuegt		-
//-					- JS:PerformInvoice()					zugefuegt		-
//-					- JS:OpenWindowShowInvoiceOnly()		zugefuegt		-
//-					- NotApprovedInvoicesOut()				geaendert		-
//-				16.05.2019 - B. Fischer										-
//-					- JS:OpenProposal()						zugefuegt		-
//-					- NotApprovedInvoicesOut()				geaendert		-
//-				10.02.2020 - B. Fischer										-
//-					- GetInvoicesData()						geaendert		-
//-					- NotApprovedInvoicesOut()				geaendert		-
//-					- HideApproveInvoice()					zugefuegt		-
//---------------------------------------------------------------------------

//define('AUTOSUGGEST', true); 										// Autosuggest einbinden
//define('XBTOOLTIP', true); 										// XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
NotApprovedInvoicesOut();
ApproveInvoice();
GetInvoicesData();
GetInvoiceFilename();
HideApproveInvoice();
SendInvoice();
UnApproveInvoice();
UnlockInvoice();
*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen
require_once ('lib/email.php');										// Lib Funktionen

require_once ('lib/InvoiceFunctions.php');							// Lib Funktionen fuer Invoice
require_once ('lib/fpdf/fpdf.php');
require_once ('lib/fpdi/fpdi.php');
require_once ('lib/cl_InvoiceDetailsPdf.php');						// Klasse PDF fuer Invoice Details

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

// ShowGET();
// ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "NotApprovedInvoices";						// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "NotApprovedInvoices";						// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sStep 				= $_GET['step'];								// Blaetterfunktion
$sDsId				= $_GET['key'];									// Datensatznummer
$sTitle				= "Not Approved Invoices";						// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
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

if ($sRoleID != CLIENT_MRQ)											// Nur MRQ darf hier rein
	header("Location:menu.php");									// Alle anderen zurueck zum Menue


clearstatcache();													// Cache loeschen


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['cid'])	&& $_GET['cid'] 	!= ""	? $nContractRefId	= SecureInput($_GET['cid'])	: $nContractRefId 	= 0;

switch ($sMode)
{
	case "Appr":
		$sMsg = ApproveInvoice($nContractRefId, $sDsId);			// Invoice Approven
		break;

	case "Hide":
		$sMsg = HideApproveInvoice($nContractRefId, $sDsId);		// Invoice Ausblenden
		break;

	case "Snd":
		$sMsg = SendInvoice($nContractRefId, $sDsId);				// Send Invoice
		break;

	case "UnAppr":
		$sMsg = UnApproveInvoice($nContractRefId, $sDsId);			// Unapprove Invoice
		break;

	case "Unlock":
		$sMsg = UnlockInvoice($nContractRefId, $sDsId);				// Invoice Unlock
		break;
}

clearstatcache();													// Cache loeschen


//---
//- JavaScript
//---
$sJs =  "

			function OpenInvoice(nMenuId, nContractRefId, nList, sBack)
			{
				sBack == '' ? sBack = 0 : '';
			 	var width	= 1350;
				var height	= 890;
			 	var left	= (screen.width  - width) / 2;
				var top		= (screen.height - height) / 2;

				window.open('FinalInvoiceAdd.php?B='+nMenuId+'&key='+nContractRefId+'&li='+nList+'&nai='+nMenuId+'', 'FinalInvoiceAdd', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
			} // OpenTimeSheet()


			function OpenProposal(nMenuId, nContractRefId, nPricingId, sBack)
			{
				sBack == '' ? sBack = 0 : '';
			 	var width	= 1350;
				var height	= 890;
			 	var left	= (screen.width  - width) / 2;
				var top		= (screen.height - height) / 2;

				window.open('ContractPricing.php?B='+nMenuId+'&key='+nContractRefId+'&pi='+nPricingId+'', 'Proposal', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
			} // OpenTimeSheet()


			function PerformInvoice(nMenuId, nContractRefId, nId, sType)
			{
				//alert('NotApprovedInvoices: nMenuId=('+nMenuId+'), nContractRefId=('+nContractRefId+'), nId=('+nId+'), sType=('+sType+')');
				document.data.action='NotApprovedInvoices.php?B='+nMenuId+'&mode='+sType+'&key='+nId+'&cid='+nContractRefId+''; 
				document.data.submit();
			} // ApproveInvoice()


			function OpenWindowShowInvoiceOnly(nMenuId, nContractRefId, sFile)
			{
				//alert('nFix=('+nFix+')');
				window.open('ShowPdfFile.php?B='+nMenuId+'&f='+sFile+'&key='+nContractRefId+'&Fix=1', 'ShowFile','left=80,width=1240,height=890,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
			} // OpenWindowShowInvoiceOnly()

		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "", "", "", "", "", 90);

NotApprovedInvoicesOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sMode, $sOriginalFile, $sRoleID, $sDsId);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	UnpaidInvoicesOut										-
//- Descript	:	Auflisten der unbezahlten Invoices						-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sMode			- Modus							-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(string) $sRoleID		- Role ID						-
//-					(string) $sDsId			- Datensatz ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	 3.08.2015 - B. Fischer									-
//- change		:	30.11.2015 - B. Fischer									-
//-						- Neue Buttons unter View fuer Unlock/Send etc.		-
//-					16.05.2019 - B. Fischer									-
//-						- JS:OpenProposal() eingebunden						-
//-					10.02.2020 - B. Fischer									-
//-						- Button 'Hide' zugefuegt							-
//---------------------------------------------------------------------------

function NotApprovedInvoicesOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sMode, $sOriginalFile, $sRoleID, $sDsId)
{
	$sRoleId = null;
	global $nPostCurrency;											// Nachkommastellen
	$nDefIdx = 0;													// Default Index
    $nZeile = 0;

	$aColumnheader	= ["Contract ID", "Vessel", "IMO", "Ship Manager", "PMSC", "Inv. Amount", "Lock Date", ""];
	$aDbFields		= ["ContractRefID", "VesselName", "IMO", "SoName", "PmscName", "GrandTotal", "IssueDate", "View"];

	$aInvoices = GetInvoicesData($sRoleId);							// Contracte mit Invoices aus DB holen
	//DebugArray($aInvoices, "NotApprovedInvoices - ". __FUNCTION__ ." - ". __LINE__ ." - aInvoices", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	HtmlTabHeader($sName, $aColumnheader, $aDbFields);				// Tabelle mit Ueberschrift erzeugen (lib)

	foreach($aInvoices AS $nInvoiceKey => $aDbEntry)
	{
		HtmlTrOpen();												// TR Oeffnen

		foreach ($aDbFields AS $sFn)
		{
			$nId			= $aDbEntry['ID'];						// Invoice DB ID
			$nContractRefId	= $aDbEntry['ContractRefID'];			// Contract Ref ID
			$sStyle2		= "";									// Style

			if ($nZeile % 2 == 0)
				$sStyleFirst = "background-color:Gainsboro;";
			else
				$sStyleFirst = "background-color: #FFFFFF; ";

			$sFn != "" ? $sText = $aDbEntry[$sFn] : "";

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "ContractRefID":								// Contract ID
					$sText = GetContractIdByContractDbId($nContractRefId);
					break;

				case "GrandTotal":									// Summe
					$sText = myNumberFormat($sText, $nPostCurrency);
					$sStyle2 = "text-align:right;";
					break;

				case "View":										// Buttons
					if ($aDbEntry['Approved'] == 0)
					{
						$sText .= "<input type='button' value='View Proposal' 	class='button_small' onclick=\"javascript:OpenProposal('". $nMenuID ."', '". $nContractRefId ."', '". $aDbEntry['PricingID'] ."', '');\">\n";

						if ($aBerechtigung[$nBerID]['RW'] == 1)		// Berechtigt
						{
							if ($aDbEntry['Locked'] == 1)			// Wenn gesperrt
							{
								$sText .= "<input type='button' value='Approve' class='button_small' onclick=\"javascript:PerformInvoice('". $nMenuID ."', '". $nContractRefId ."', '". $nId ."', 'Appr');\">\n";
								$sText .= "<input type='button' value='Unlock'  class='button_small' onclick=\"javascript:PerformInvoice('". $nMenuID ."', '". $nContractRefId ."', '". $nId ."', 'Unlock');\">\n";
							}
							else									// Noch nicht gesperrt 
							{
								$sText .= "<input type='button' value='Hide'	 	 class='button_small' onclick=\"javascript:PerformInvoice('". $nMenuID ."', '". $nContractRefId ."', '". $nId ."', 'Hide');\">\n";
							}
						}
					}
					else
					{
						$sText .= "<input type='button' value='View Invoice' class='button_small' onclick=\"javascript:OpenWindowShowInvoiceOnly('". $nMenuID ."', '". $nContractRefId ."', '". GetInvoiceFilename($nContractRefId, $nId) ."');\">\n";
						$sText .= "<input type='button' value='Send' 		 class='button_small' onclick=\"javascript:PerformInvoice('". $nMenuID ."', '". $nContractRefId ."', '". $nId ."', 'Snd');\">\n";
						$sText .= "<input type='button' value='Unapprove'	 class='button_small' onclick=\"javascript:PerformInvoice('". $nMenuID ."', '". $nContractRefId ."', '". $nId ."', 'UnAppr');\">\n";
					}
					break;

				default:											// Alles andere default
					$sStyle2 = "";
					break;
			} // switch

			$sStyle = $sStyleFirst . $sStyle2;						// Style
			HtmlMakeLabel($sText, "norm_text", $sStyle);			// Anzeigen
		} // foreach

		$nZeile++;													// Zeilenzaehler erhoehen
		HtmlTrClose();												// TR schliessen
	} // foreach

	HtmlTabHeaderFoot();											// Tabelle schliessen
} // UnpaidInvoicesOut()


//---------------------------------------------------------------------------
//- Name		:	ApproveInvoice											-
//- Descript	:	Invoice approven, PDF erzeugen + versenden				-
//- Args		:	(int)	$nContractRefId		- Contract Ref ID			-
//-					(int)	$nDsId				- Datensatz ID				-
//- Ret-Values	:	(string) $sMsg				- Fehlertext				-
//- created		:	 3.08.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ApproveInvoice($nContractRefId, $sDsId)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg 				= "";										// Fehlerstring
	$sDefaultFileName	= '.pdf';									// PDF Extension

	if (($sDsId == 0) ||											// Wenn keine ID
		($nContractRefId == 0))										// keine Contract ID
		return "Error - No ID";										// sofort zurueck

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
	}


//---
//- Invoice erzeugen (PDF)
//---
	$pdf = new PDF();
	$aInvoiceAmount = CreatePdfInvoiceSoFinal($pdf, $sDsId, $nContractRefId, true, false, true);
	//DebugArray($aInvoiceAmount,	"NotApprovedInvoices - ". __FUNCTION__ ." - ". __LINE__ ." - aInvoiceAmount", DEBUG_LOGFILE);	// Debugausgabe des Arrays

 	$sDefaultFileName = "INV_".$nContractRefId.$sDefaultFileName;	// Default Filenamen anlegen
	$sFilename		  = GetRandFilename($sDefaultFileName);			// Filenamen erzeugen
 	$sPath			  = "Documents/Contracts/".$nContractRefId;		// Pfad erzeugen
 	$sDestFile		  = $sPath.'/'.$sFilename;						// Zielverzeichnis

 	if (!is_dir($sPath))											// Wenn Verzeichnis noch noch nicht vorhanden
 		@mkdir($sPath, 0777);										// Anlegen

 	$pdf->Output($sDestFile, "F");									// PDF File speichern


//---
//- Approve Kennzeichen -> DB
//---
	$sSql = "	UPDATE 	InvoiceFinal
				SET		Approved = 1
						, InvoiceAmountSo	= ". $aInvoiceAmount['InvoiceAmountSo'] ."
						, InvoiceAmountPmsc	= ". $aInvoiceAmount['InvoiceAmountPmsc'] ."
						, InvoiceAmountMrq	= ". $aInvoiceAmount['InvoiceAmountMrq'] ."
						, FilenameSo 		= '". $sFilename ."'
						, InvoiceDateSo		= CURRENT_TIMESTAMP
				WHERE	ID	= ". $sDsId ."
						AND ContractRefId = ". $nContractRefId ."
			;";
	//ProtocN("NotApprovedInvocies: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();										// Neues DB Objekt
		$aDbResult	= $db->execute($sSql);							// DB Query
		unset($db);													// DB Objekt zerstoeren

		if ($aDbResult == false)									// Fehler beim Speichern
		{
			ProtocN("NotApprovedInvoices: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "NotApprovedInvoices: Problems occurred when saving complete<br>";
		}
	}
	else
		ProtocN("NotApprovedInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // ApproveInvoice()


//---------------------------------------------------------------------------
//- Name		:	GetInvoicesData											-
//- Descript	:	Invoices aus DB lesen (Provisional + Final)				-
//- Args		:	(string) $sRoleID		- Role ID						-
//- Ret-Values	:	(array)  $aInvoices		- Array mit Invoices			-
//- created		:	 3.08.2015 - B. Fischer									-
//- change		:	10.02.2020 - B. Fischer									-
//-						- AND HideInvoice = 0 zugefuegt						-
//---------------------------------------------------------------------------

function GetInvoicesData($sRoleId)
{
	$sAddWhere 		= "";
	$aOpenInvoices	= [];

	$sSql = "	SELECT 		fi.*
							, c.VesselName
							, c.IMO
							, lc.Name							AS	SoName 
							, lc2.Name							AS	PmscName
							, DATE_FORMAT(Issued, '%d.%m.%Y')	AS	IssueDate

				FROM 		InvoiceFinal						AS	fi
				LEFT JOIN	Contracts							AS 	c	ON	c.ID 	= fi.ContractRefID
				LEFT JOIN	lov_clients							AS	lc	ON	lc.ID	= c.CompanyID 
				LEFT JOIN	lov_clients							AS	lc2	ON	lc2.ID	= c.fk_pmsc 
				WHERE 	/*	FilenameSo IS NULL
							AND InvoiceDateSo IS NULL
							AND FilenamePmsc IS NULL
							AND InvoiceDatePmsc IS NULL
							AND FilenameMrq IS NULL
							AND InvoiceDateMrq IS NULL
							AND Approved = 0
							AND */ Send = 0
							AND HideInvoice = 0
			;";
	//ProtocN("NotApprovedInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aInvoices	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aInvoices;
} // GetInvoicesData()


//---------------------------------------------------------------------------
//- Name		:	GetInvoiceFilename										-
//- Descript	:	PDF Filename der Invoice aus DB lesen					-
//- Args		:	(int)	 $nContractRefId	- Contract Ref ID			-
//-					(int)	 $nDsId				- Datensatz ID				-
//- Ret-Values	:	(string) $sFilename			- Filename der PDF Datei	-
//- created		:	30.11.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetInvoiceFilename($nContractRefId, $nDsId)
{
	$sFilename = "";

	$sSql = "	SELECT 		FilenameSo
				FROM		InvoiceFinal
				WHERE		ID = ". $nDsId ."
				AND ContractRefID = ". $nContractRefId ."
			;";

	//ProtocN("NotApprovedInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $sFilename);
	unset($db);

	return $sFilename;
} // GetInvoiceFilename()


//---------------------------------------------------------------------------
//- Name		:	HideApproveInvoice										-
//- Descript	:	Hide Status der Invoices setzen							-
//- Args		:	(int)	 $nContractRefId	- Contract Ref ID			-
//-					(string) $sDsId				- Datensatz ID				-
//- Ret-Values	:	(string) $sMsg				- Fehlertext				-
//- created		:	10.02.2020 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function HideApproveInvoice($nContractRefId, $sDsId)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg 				= "";										// Fehlerstring

	if (($sDsId == 0) ||											// Wenn keine ID
			($nContractRefId == 0))										// keine Contract ID
		return "Error - No ID";										// sofort zurueck

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
	}

	$sSql = "	UPDATE 	InvoiceFinal
				SET		HideInvoice = 1
				WHERE	ID	= ". $sDsId ."
						AND ContractRefId = ". $nContractRefId ."
			;";
	//ProtocN("NotApprovedInvocies: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();										// Neues DB Objekt
		$aDbResult	= $db->execute($sSql);							// DB Query
		unset($db);													// DB Objekt zerstoeren

		if ($aDbResult == false)									// Fehler beim Speichern
		{
			ProtocN("NotApprovedInvoices: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "NotApprovedInvoices: Problems occurred when saving complete<br>";
		}
	}
	else
		ProtocN("NotApprovedInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // HideApproveInvoice()


//---------------------------------------------------------------------------
//- Name		:	SendInvoice												-
//- Descript	:	Invoice per eMail versenden und Merker in DB setzen		-
//- Args		:	(int)	 $nContractRefId	- Contract Ref ID			-
//-					(int)	 $nDsId				- Datensatz ID				-
//- Ret-Values	:	(string) $sMsg				- Fehlertext				-
//- created		:	30.11.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SendInvoice($nContractRefId, $sDsId)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
 	$sPath			= "Documents/Contracts/".$nContractRefId;		// Pfad erzeugen
 	$sFilename		= GetInvoiceFilename($nContractRefId, $sDsId);	// Dateiname aus DB lesen
 	$sMsg			= "";											// Fehlerstring

	if (($sDsId == 0) ||											// Wenn keine ID
		($nContractRefId == 0))										// keine Contract ID
		return "Error - No ID";										// sofort zurueck

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
	}

	$sSql = "	UPDATE 	InvoiceFinal
				SET		Send = 1
				WHERE	ID	= ". $sDsId ."
						AND ContractRefId = ". $nContractRefId ."
			;";
	//ProtocN("NotApprovedInvocies: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();										// Neues DB Objekt
		$aDbResult	= $db->execute($sSql);							// DB Query
		unset($db);													// DB Objekt zerstoeren

		if ($aDbResult == false)									// Fehler beim Speichern
		{
			ProtocN("NotApprovedInvoices: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "NotApprovedInvoices: Problems occurred when saving complete<br>";
		}
		else 														// Datensatz geschrieben
		{
			$aAddArgs 					= [];					// Argumentenarray anlegen
			$aAddArgs['Attachment']		= [];					// Attachment Array in Argumentenarray anlegen
			$aAddArgs['InvoiceId']		= $sDsId;					// Invoice Id -> array
			$aAddArgs['Attachment'][]	= $sPath.'/'.$sFilename;	// Reminder -> Attachment
			$sMsg = SendEmailAlert(9, $nContractRefId, "", CLIENT_PMSC, __FUNCTION__, __LINE__, $aAddArgs); // 9 = NewFinalInvoice Alert
		}
	}
	else
		ProtocN("NotApprovedInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // SendInvoice()


//---------------------------------------------------------------------------
//- Name		:	UnApproveInvoice										-
//- Descript	:	Approve Kennzeichen aus Invoice entfernen				-
//- Args		:	(int)	 $nContractRefId	- Contract Ref ID			-
//-					(int)	 $nDsId				- Datensatz ID				-
//- Ret-Values	:	(string) $sMsg				- Fehlertext				-
//- created		:	30.11.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function UnApproveInvoice($nContractRefId, $sDsId)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg 				= "";										// Fehlerstring

	if (($sDsId == 0) ||											// Wenn keine ID
		($nContractRefId == 0))										// keine Contract ID
		return "Error - No ID";										// sofort zurueck

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
	}

	$sSql = "	UPDATE 	InvoiceFinal
				SET		Approved = 0
						, FilenameSo = null
						, InvoiceDateSo = null
				WHERE	ID	= ". $sDsId ."
						AND ContractRefId = ". $nContractRefId ."
			;";
	//ProtocN("NotApprovedInvocies: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();										// Neues DB Objekt
		$aDbResult	= $db->execute($sSql);							// DB Query
		unset($db);													// DB Objekt zerstoeren

		if ($aDbResult == false)									// Fehler beim Speichern
		{
			ProtocN("NotApprovedInvoices: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "NotApprovedInvoices: Problems occurred when saving complete<br>";
		}
	}
	else
		ProtocN("NotApprovedInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // UnApproveInvoice()


//---------------------------------------------------------------------------
//- Name		:	UnlockInvoice											-
//- Descript	:	Lock Status der Invoices aufheben						-
//- Args		:	(int)	 $nContractRefId	- Contract Ref ID			-
//-					(string) $sDsId				- Datensatz ID				-
//- Ret-Values	:	(string) $sMsg				- Fehlertext				-
//- created		:	30.11.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function UnlockInvoice($nContractRefId, $sDsId)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg 				= "";										// Fehlerstring

	if (($sDsId == 0) ||											// Wenn keine ID
		($nContractRefId == 0))										// keine Contract ID
		return "Error - No ID";										// sofort zurueck

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
	}

	$sSql = "	UPDATE 	InvoiceFinal
				SET		Locked = 0
						, Issued = null
				WHERE	ID	= ". $sDsId ."
						AND ContractRefId = ". $nContractRefId ."
			;";
	//ProtocN("NotApprovedInvocies: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();										// Neues DB Objekt
		$aDbResult	= $db->execute($sSql);							// DB Query
		unset($db);													// DB Objekt zerstoeren

		if ($aDbResult == false)									// Fehler beim Speichern
		{
			ProtocN("NotApprovedInvoices: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "NotApprovedInvoices: Problems occurred when saving complete<br>";
		}
	}
	else
		ProtocN("NotApprovedInvoices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // UnlockInvoice()


?>