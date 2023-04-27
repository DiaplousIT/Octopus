<?php

//---------------------------------------------------------------------------
//- Name	:	Reminder.php												-
//- Descript:	Reminder auflisten / erzeugen								-
//- created	:	18.08.2015 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------

//define('AUTOSUGGEST', true); 										// Autosuggest einbinden
//define('XBTOOLTIP', true); 										// XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ReminderOut();
CreateReminder();
GetInvoiceFilename();
GetReminder();
GetReminderFilename();
RemoveReminder();
SendReminder();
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
$sName				= "Reminder";									// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "Reminder";									// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nContractRefId 	= $_GET['cid'];									// Contract DB ID
$nInvoiceId			= $_GET['key'];									// Invoice ID
$sTitle				= "Reminder";									// Fenstertitel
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

if ($sRoleID != CLIENT_MRQ)											// Nur MRQ darf hier rein
	header("Location:menu.php");									// Alle anderen zurueck zum Menue


//---
//- HTML Ueberparameter auswerten
//---
 isset($_GET['rid'])	&& $_GET['rid'] 	!= ""	? $sReminderId		= $_GET['rid']		: $sReminderId = 0;


switch ($sMode)
{
	case "create":
		CreateReminder($nInvoiceId, $nContractRefId);
		break;

	case "rem":
		RemoveReminder($sReminderId, $nInvoiceId, $nContractRefId);
		break;

	case "send":
		SendReminder($sReminderId, $nInvoiceId, $nContractRefId, $sRoleID);
		break;

	case "view":
		ViewReminder($sReminderId, $nInvoiceId, $nContractRefId);
		break;
} // switch


//---
//- JavaScript
//---
$sJs =  "

			function Perform(mode, nId)	
			{
				switch (mode) 
				{
					case 'close':
						window.close();
						break;

 					case 'create':
 						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode=create&key=". $nInvoiceId ."&cid=". $nContractRefId ."';
 						document.data.submit();
 						break;

 					case 'rem':
 						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode=rem&key=". $nInvoiceId ."&cid=". $nContractRefId ."&rid='+nId+'';
 						document.data.submit();
 						break;

 					case 'send':
 						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode=send&key=". $nInvoiceId ."&cid=". $nContractRefId ."&rid='+nId+'';
 						document.data.submit();
 						break;

 					default:
 						break;
				} // switch
			} // Perform()


			function OpenWindowShowFile(sReminderFile, nContractRefId, nKey)
			{
				var nFix = (nFix == null) ? 0 : nFix;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben

				//alert('OpenWindowShowFile - sInvoiceFileName=('+sInvoiceFileName+'), nContractRefId=('+nContractRefId+'), nKey=('+nKey+'), nFix=('+nFix+')');
				window.open('ShowPdfFile.php?B=". $nMenuID ."&f='+sReminderFile+'&key='+nContractRefId+'&i='+nKey+'&Fix=1', 'ShowFile','left=80,width=1240,height=890,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
			} // OpenWindowShowFile()

		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "", "", "", "", "", 98);
ReminderOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sMode, $sOriginalFile, $sRoleID, $nContractRefId, $nInvoiceId);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	ReminderOut												-
//- Descript	:	Auflisten der Reminder									-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sMode			- Modus							-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(int)	 $nCompanyID	- Company ID 					-
//-					(string) $sRoleID		- Role ID						-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(string) $sDateFrom		- Liste ab Datum				-
//-					(string) $sDateTo		- Liste bis Datum				-
//-					(string) $sDsId			- Datensatz ID					-
//-					(string) $sRoleTyp		- Role Typ						-
//-					(string) $sInvTyp		- Invoice Typ					-
//-					(int)	 $nInvStatus	- Invoice Status				-
//-					(string) $sSearchFor	- Suchstring					-
//-					(int)	 $nSo			- ShipOwner (ID)				-
//- Ret-Values	:	keine (void)											-
//- created		:	18.08.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ReminderOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sMode, $sOriginalFile, $sRoleID, $nContractRefId, $nInvoiceId)
{
	global $nPostCurrency;

	$aColumnheader	= ["Reminder Date", "Send Date", ""];
	$aDbFields		= ["ReminderDate", "SendDate", "View"];

	$aReminders = GetReminder($nContractRefId, $nInvoiceId);
	//DebugArray($aReminders, "Reminder - ". __FUNCTION__ ." - ". __LINE__ ." - aReminders", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	if ((is_countable($aReminders) ? count($aReminders) : 0) > 0)										// Reminder vorhanden?
	{
		HtmlTabHeader($sName, $aColumnheader, $aDbFields);			// Tabelle mit Ueberschrift erzeugen (lib)

		foreach($aReminders AS $nReminderKey => $aDbEntry)			// Jeden Eintrag durchlaufen
		{
			HtmlTrOpen();											// TR Oeffnen

			foreach ($aDbFields AS $sFn)							// DB Felder durchlaufen
			{
				$nId			= $aDbEntry['ID'];					// Invoice DB ID
				$nContractRefId	= $aDbEntry['ContractRefID'];		// Contract Ref ID
				$sStyle2		= "";								// Style

				if ($nZeile % 2 == 0)
					$sStyleFirst = "background-color:Gainsboro;";
				else
					$sStyleFirst = "background-color: #FFFFFF; ";

				$sFn != "" ? $sText = $aDbEntry[$sFn] : "";			// Inhalt als DB uebernehmen

				switch ($sFn)										// Auswerten den Feldnamens
				{
 					case "View":									// Buttons
 						$sText .= "<input type='button' value='View' class='button_small' onclick=\"javascript:OpenWindowShowFile('". $aDbEntry['ReminderFile'] ."', '". $nContractRefId ."', '". $nId ."');\">\n";

 						if ($aDbEntry['SendDate'] == "")			// Reminder noch nicht gesendet
 						{
 							$sText .= "<input type='button' value='Delete'	class='button_small' onclick=\"javascript:Perform('rem', '". $nId ."');\">\n";
 							$sText .= "<input type='button' value='Send' 	class='button_small' onclick=\"javascript:Perform('send', '". $nId ."');\">\n";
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
	}
	else
	{
		HTMLSpaceline("ohne_rahmen", 1, 0, 10);							// Abstand
		HtmlMakeLabel("no reminders found", "text_bold_rot ohne_rahmen");	// Hinweis ausgeben
	}
} // ReminderOut()


//---------------------------------------------------------------------------
//- Name		:	CreateReminder											-
//- Descript	:	Reminder erzeugen										-
//- Args		:	(int)	 $nInvoiceId		- Invoice ID				-
//-					(int)	 $nContractRefId	- Contract ID				-
//- Ret-Values	:	(string) $sMsg				- Fehlernachricht			-
//- created		:	18.08.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function CreateReminder($nInvoiceId, $nContractRefId)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern

	$sDefaultFileName	= '.pdf';									// PDF Extension
	$sPath 				= "Documents/Contracts/".$nContractRefId;	// Pfad
	$sMsg				= "";										// Fehlernachricht

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		ProtocN("Reminder: nInvoiceId",	 $nInvoiceId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		ProtocN("Reminder: nContractRefId", $nContractRefId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	}

	$pdf = new PDF();												// neues PDF Object
	CreatePdfReminderSo($pdf, $nInvoiceId, $nContractRefId);		// Reminder erstellen

	$sDefaultFileName = "REM_".$nInvoiceId.$sDefaultFileName;		// Default Filenamen anlegen
	$sFilename		  = GetRandFilename($sDefaultFileName);			// Filenamen erzeugen
	$sDestFile		  = $sPath.'/'.$sFilename;						// Zielverzeichnis

	$pdf->Output($sDestFile, "F");									// PDF File speichern
	chmod($sDestFile, 0777);  										// octal; correct value of mode

	$sSql = "	INSERT INTO	Reminder
								(
									ContractRefID
									, InvoiceID
									, ReminderFile
									, ReminderDate
								)
							VALUES
								(
									". $nContractRefId ."
									, ". $nInvoiceId ."
									, '". $sFilename ."'
									, CURRENT_TIMESTAMP
								)
			;";
	//ProtocN("Reminder: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("Reminder: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "Reminder: Problems occurred when saving <br>";
		}
	}
	else
		ProtocN("Reminder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // CreateReminder()


//---------------------------------------------------------------------------
//- Name		:	GetInvoiceFilename										-
//- Descript	:	Invoicefilename aus DB auslesen							-
//- Args		:	(int)	 $nInvoiceId		- Invoice ID				-
//-					(int)	 $nContractRefId	- Contract ID				-
//- Ret-Values	:	(string) $sInvoiceFilename	- Invice Filename			-
//- created		:	19.08.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetInvoiceFilename($nInvoiceId, $nContractRefId)
{
	$sInvoiceFilename = "";

	$sSql = "	SELECT	i.FilenameSo
				FROM	InvoiceFinal	AS i
				WHERE	i.ID = ". $nInvoiceId ."
						AND i.ContractRefId = ". $nContractRefId ."
			;";
	//ProtocN("Reminder: sSql",  $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	 = new db();
	$aDbData = $db->GetSqlValue($sSql, $sInvoiceFilename);
	unset($db);

	return $sInvoiceFilename;
} // GetInvoiceFilename


//---------------------------------------------------------------------------
//- Name		:	GetReminder												-
//- Descript	:	Reminder aus DB auslesen								-
//- Args		:	(int)	 $nInvoiceId		- Invoice ID				-
//-					(int)	 $nContractRefId	- Contract ID				-
//- Ret-Values	:	(array)	 $aReminders		- Array mit Reminderdaten	-
//- created		:	18.08.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetReminder($nContractRefId, $nInvoiceId)
{
	$sSql = "	SELECT 		r.*
							, DATE_FORMAT(r.ReminderDate, '%d.%m.%Y')	AS	ReminderDate
							, DATE_FORMAT(r.SendDate, 	'%d.%m.%Y')		AS	SendDate

				FROM 		Reminder									AS	r
				WHERE 		r.InvoiceID = ". $nInvoiceId ."
							AND r.ContractRefId = ". $nContractRefId ."
							AND r.Aktiv = 1
				ORDER BY	r.ReminderDate
			;";
	//ProtocN("Reminder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aReminders	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aReminders;
} // GetReminder()


//---------------------------------------------------------------------------
//- Name		:	GetReminderFilename										-
//- Descript	:	Reminder Filename aus DB auslesen						-
//- Args		:	(int)	 $nReminderId		- Reminder ID				-
//-					(int)	 $nInvoiceId		- Invoice ID				-
//-					(int)	 $nContractRefId	- Contract ID				-
//- Ret-Values	:	(string) $sReminderFilename	- Reminder Filename			-
//- created		:	19.08.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetReminderFilename($nReminderId, $nInvoiceId, $nContractRefId)
{
	$sReminderFilename = "";

	$sSql = "	SELECT	r.ReminderFile
				FROM	Reminder	AS r
				WHERE	r.ID = ". $nReminderId ."
						AND r.ContractRefId = ". $nContractRefId ."
						AND r.InvoiceID = ". $nInvoiceId ."
			;";
	//ProtocN("Reminder: sSql",  $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	 = new db();
	$aDbData = $db->GetSqlValue($sSql, $sReminderFilename);
	unset($db);

	return $sReminderFilename;
} // GetReminderFilename()


//---------------------------------------------------------------------------
//- Name		:	RemoveReminder											-
//- Descript	:	Reminder loeschen (Nur wenn noch nicht gesendet)		-
//- Args		:	(int)	 $nReminderId		- Reminder ID				-
//-					(int)	 $nInvoiceId		- Invoice ID				-
//-					(int)	 $nContractRefId	- Contract ID				-
//- Ret-Values	:	(string) $sMsg				- Fehlernachricht			-
//- created		:	19.08.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function RemoveReminder($nReminderId, $nInvoiceId, $nContractRefId)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";														// Fehlerstring

	if ($nReminderId == 0)											// Keine Reminder ID
		return $sMsg;												// sofort zurueck

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");

	$sSqlRem = "	UPDATE 	Reminder
					SET		Aktiv = 0
					WHERE	ID	= ". $nReminderId ."
							AND ContractRefID = ". $nContractRefId ."
							AND InvoiceID = ". $nInvoiceId ."
				;";
	//ProtocN("Reminder: sSqlRem", $sSqlRem, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();										// Neues DB Objekt
		$aDbResult	= $db->execute($sSqlRem);						// DB Query
		unset($db);													// DB Objekt zerstoeren

		if ($aDbResult == false)									// Fehler beim Speichern
		{
			ProtocN("Reminder: Problems occurred when removing reminder", $sSqlRem, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "Reminder: Problems occurred when removing reminder<br>";
		}
	}
	else
		ProtocN("Reminder: sSqlRem", $sSqlRem, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;													// Zurueck mit Fehlertext
} // RemoveReminder()


//---------------------------------------------------------------------------
//- Name		:	SendReminder											-
//- Descript	:	Reminder senden											-
//- Args		:	(int)	 $sReminderId		- Reminder ID				-
//-					(int)	 $nInvoiceId		- Invoice ID				-
//-					(int)	 $nContractRefId	- Contract ID				-
//- Ret-Values	:	(string) $sMsg				- Fehlernachricht			-
//- created		:	19.08.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SendReminder($nReminderId, $nInvoiceId, $nContractRefId, $sRoleID)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sPath 	= "Documents/Contracts/".$nContractRefId;				// Pfad
	$sMsg	= "";													// Fehlerstring

	if ($nReminderId == 0)											// Keine Reminder ID
		return $sMsg;												// sofort zurueck

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");

	$sReminderFilename = GetReminderFilename($nReminderId, $nInvoiceId, $nContractRefId);
	$sInvoiceFilename  = GetInvoiceFilename($nInvoiceId, $nContractRefId);

	$aAddArgs					= [];							// Argumentenarray anlegen
	$aAddArgs['Attachment']		= [];							// Attachment Array in Argumentenarray anlegen
	$aAddArgs['Attachment'][]	= $sPath.'/'.$sReminderFilename;	// Reminder -> Attachment
	$aAddArgs['Attachment'][]	= $sPath.'/'.$sInvoiceFilename;		// Invoice -> Attachment
	$aAddArgs['InvoiceId']		= $nInvoiceId;						// Invoice Id -> array
	//DebugArray($aAddArgs, "Reminder - ". __FUNCTION__ ." - ". __LINE__ ." - aAddArgs", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	SendEmailAlert(12, $nContractRefId, "", CLIENT_PMSC, __FUNCTION__, __LINE__, $aAddArgs); // 12 = Reminder Alert

	$sSqlSnd = "	UPDATE 	Reminder
					SET		SendDate = CURRENT_TIMESTAMP
					WHERE	ID	= ". $nReminderId ."
							AND ContractRefID = ". $nContractRefId ."
							AND InvoiceID = ". $nInvoiceId ."
				;";
	//ProtocN("Reminder: sSqlSnd", $sSqlSnd, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();										// Neues DB Objekt
		$aDbResult	= $db->execute($sSqlSnd);						// DB Query
		unset($db);													// DB Objekt zerstoeren

		if ($aDbResult == false)									// Fehler beim Speichern
		{
			ProtocN("Reminder: Problems occurred when sending reminder", $sSqlSnd, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "Reminder: Problems occurred when sending reminder<br>";
		}
	}
	else
		ProtocN("Reminder: sSqlRem", $sSqlSnd, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;													// Zurueck mit Fehlertext
} // SendReminder()


?>