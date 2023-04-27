<?php

//---------------------------------------------------------------------------
//- Name	: 	BiannualReports.php											-
//- Descript:	Aufbau der HTML Page Biannual Reports						-
//- created	:	10.06.2015 - B. Fischer										-
//- change	:	11.06.2015 - B. Fischer										-
//-					- DeleteBiannualReport()				zugefuegt		-
//-				17.04.2019 - B. Fischer										-
//-					- sStartDate geaendert (1.1 vor 2 Jahren)				-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---

/*
BiannualReportsOut();
DeleteBiannualReport();
GetBiannualReportData();
SaveBiannualReport();
SearchForExist();
ShowFilter();
*/


require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen


// ShowGET();
// ShowPOST();


$bSqlExecAUS = false;												// speichern der Datensaetze


//---
//- Vars belegen
//---
$nUID			= $_SESSION['UID'];									// User ID
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "BiannualReports";								// Name HTML Funktion
$sHelpFile		= "BiannualReports";								// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET["mode"];									// Modus uebernehmen
$nDsnr			= $_GET["key"];										// Datensatznummer
$sTitle			= "Biannual Reports";								// Tabellentitel
$bReadOnly		= true;												// Default nur Tabelle anzeigen
//$sStartDate		= date('d.m.Y', mktime(0, 0, 0, (date("m") - 3), 1, date("Y")));	// 1 des Monats - 3 Monat als Timestamp
$sStartDate		= date('d.m.Y', mktime(0, 0, 0, 1, 1, (date("Y") - 2)));	// 1 des Monats - 3 Monat als Timestamp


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
isset($_POST['RepDateFrom'])	&& $_POST['RepDateFrom'] 	!= ""	? $sDateFrom	= SecureInput($_POST['RepDateFrom'])	: $sDateFrom 	= "";
isset($_POST['SearchFor'])		&& $_POST['SearchFor'] 		!= ""	? $sSearchFor	= SecureInput($_POST['SearchFor'])		: $sSearchFor 	= "";

isset($_GET['RepDateFrom'])		&& $_GET['RepDateFrom'] 	!= ""	? $sDateFrom	= $_GET['RepDateFrom']		: "";

$sDateFrom = $sDateFrom == "" ? $sStartDate : $sDateFrom;

switch ($sMode)
{
	case "delete":
		$sMsg = DeleteBiannualReport($_POST, $nDsnr);
		$nDsnr = 0;
		break;

	case "save":
		$sMsg = SaveBiannualReport($_POST, $nDsnr);
		$nDsnr = 0;
		break;
} // switch


//---
//- JavaScript
//---
$sJs =  "

			function funOpenUpload(nMenuId, sFileKat, nClientId, sOriginalfile) 
			{
				//alert('funOpenUpload - nMenuId=('+nMenuId+'), sFileKat=('+sFileKat+'), nClientId=('+nClientId+'), sOriginalfile=('+sOriginalfile+')');

				return window.open('SimpleUpload.php?B='+nMenuId+'&lst='+sOriginalfile+'&filekat='+sFileKat+'&client='+nClientId+'', '_blank', 'dependent=no, resizable=no, left=80, width=660, height=300');
			} // funOpenUpload()


			function OpenWindowShowFile(sPath, sFile) 
			{
				//alert('sPath=('+sPath+'), sFile=('+sFile+')');
			
				if (sPath.lastIndexOf('/') == sPath.length - 1)
					sOpenFile = sPath+sFile;
				else
					sOpenFile = sPath+'/'+sFile;

				window.open(sOpenFile, 'Name');
			} // OpenWindowShowFile()


			function Perform(nMenuId, sMode, nId)
			{
				//alert('Perform - nMenuId=('+nMenuId+'), sMode=('+sMode+'), nId=('+nId+')');

				switch (sMode)
				{
					case 'cancel':
					case 'delete':
					case 'edit':
					case 'save':
						document.data.action='". $sOriginalFile ."?B='+nMenuId+'&mode='+sMode+'&key='+nId+'';
						break;
				} // switch

				document.data.submit();
			} // Perform()


			function ShowFromTo(nMenuId)
			{
				document.data.action='". $sOriginalFile ."?B='+nMenuId+'';
				document.data.submit();
			} // ShowFromTo()


			function ShowSearchInfo(nFlag)
			{
				//alert('nFlag=('+nFlag+')');

				if (parseInt(nFlag, 10) == 0)
				{
					var o = document.getElementById('searchinfo');

					if (o)
						o.innerHTML = 'Keyword not found ...';
				}
			} // ShowSearchInfo()

		";


//---
//- HTML Start Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);	// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nDsnr, "", "", "", "", 70, $aTmpArg);

ShowFilter($nMenuID, $sRoleID, $sDateFrom, $sSearchFor);
BiannualReportsOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sRoleID, $sMode, $nDsnr,$sDateFrom, $sSearchFor);


//---
//- HTML End Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	BiannualReportsOut										-
//- Descript	:	Ausgabe der Biannual Reports							-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(string) $sRoleID		- Role ID						-
//-					(string) $sMode			- Modus							-
//-					(string) $sDateFrom		- Liste ab Datum				-
//-					(string) $sSearchFor	- Suchstring					-
//- Ret-Values	:	keine (void)											-
//- created		:	10.06.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function BiannualReportsOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sRoleID, $sMode, $nDsnr, $sDateFrom, $sSearchFor)
{
	$bSearchExist = true;
    $nZeile = 0;

	if ($sRoleID == CLIENT_MRQ)										// MRQ Header
	{
		$aColumnheader	= ["Contents", "Date", "uploaded", "by", "Keywords"];
		$aDbFields		= ["Contents", "ReportDate", "UploadedDate", "UploadedBy", "Keywords"];
	}
	else															// SO + PMSC Header 
	{
		$aColumnheader	= ["Contents", "Date"];
		$aDbFields		= ["Contents", "ReportDate"];
	}

	HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 3);	// Tab Header erzeugen

	$bSearchExist = SearchForExist($sSearchFor);						// Pruefen, ob Keyword existiert
	//ProtocN("BiannualReports: bSearchExist", $bSearchExist, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
 	if ($bSearchExist == false)
 		echo "<script type='text/javascript'> ShowSearchInfo('". $bSearchExist ."'); </script>";

	$aReports = GetBiannualReportData($sDateFrom, $sSearchFor);		// Daten aus DB holen
	//DebugArray($aReports, "BiannualReports - ". __FUNCTION__ ." - ". __LINE__ ." - aReports", DEBUG_LOGFILE);	// Debugausgabe des Arrays


	foreach ($aReports AS $aReportEntry)
	{
		HtmlTrOpen();												// TR Oeffnen
		$nId = $aReportEntry['ID'];									// Datensatz ID

		foreach ($aDbFields as $nKey => $sFn)
		{
			$sText		= "";										// Ausgabetext
			$sStyle2 	= "";										// Style
			$sOption 	= "";										// Option
			$nShowArt	= 1;										// 0 = Anzeige, 1 = Inputfield

			if ($nZeile % 2 == 0)
				$sStyleFirst = "";									// Leerer Hintergrund
			else
				$sStyleFirst = "background-color:Gainsboro;";		// Farbiger Hintergrund

			$sText 		= $aReportEntry[$sFn];						// Tabellentext uebernehmen

			switch ($sFn)
			{
				case "Keywords":
					$sStyle2 = "width:300px;";
					break;

				case "UploadedBy":
					$sText = GetUserNameById($aReportEntry['UploadedBy']);	// Namen aus ID erzeugen
					$nShowArt = 0;											// Nicht editierbar
					break;

				case "UploadedDate":
					$nShowArt = 0;											// Nicht editierbar
					break;
				default:
					break;
			} // switch $sFn

			$sStyle 	= $sStyleFirst . "white-space:nowrap;" . $sStyle2;

			if (($nDsnr == $nId) &&									// ID identisch
				($sMode == "edit") &&								// Schreibmodus
				($nShowArt == 1))									// Editfeld ?
				HtmlMakeInputField($sFn, "text", "", $sText, false, $sStyle, "", $sJS, 1, "style='". $sStyle ."'");	// Editieren
			else
				HtmlMakeLabel($sText, "norm_text", $sStyle);		// Anzeigen
		} // foreach


//---
//-	Buttons
//---
		if ($sMode == "edit")
		{
			if ($aBerechtigung[$nBerID]['RW'] == 1) 				// Berechtigungung
			{
				if ($nDsnr == $nId)									// Identische ID
				{
					HtmlMakeInputField("Cancel", "button", "button_border", "Cancel", false, "", "", "onclick=\"javascript:Perform('". $nMenuID ."', 'cancel', '0');\"", 1, "style='". $sStyle ."'");
					HtmlMakeInputField("Save",   "button", "button_border", "Save",   false, "", "", "onclick=\"javascript:Perform('". $nMenuID ."', 'save',   '". $nId ."');\"", 1, "style='". $sStyle ."'");
				}
				else
				{
					HtmlLeerTd(2, "ohne_rahmen", $sStyle);			// Leere Tab Spalten
				}
			}
		}
		else
		{
			if ($aBerechtigung[$nBerID]['RW'] == 1) 				// Berechtigungung
			{
				if ($nDsnr != $nId)									// ID nicht identisch
				{
					HtmlMakeInputField("Edit", 	 "button", "button_border", "Edit",   false, "", "", "onclick=\"javascript:Perform('". $nMenuID ."', 'edit',   '". $nId ."');\"", 1, "style='". $sStyle ."'");
					HtmlMakeInputField("Delete", "button", "button_border", "Delete", false, "", "", "onclick=\"javascript:Perform('". $nMenuID ."', 'delete', '". $nId ."');\"", 1, "style='". $sStyle ."'");
				}
			}

			HtmlMakeInputField("Show", "button", "button_border", "Show", false, "", "", "onclick=\"javascript:OpenWindowShowFile('". $aReportEntry['Path'] ."', '". $aReportEntry['Filename']." ');\"", 1, "style='". $sStyle ."'");
		}

		HtmlTrClose();												// TR Schliessen
		$nZeile++;													// Zeilenzaehler erhoehen
	} // foreach

	HtmlTabHeaderFoot();											// Tabelle schliessen
} // BiannualReportsOut()


//---------------------------------------------------------------------------
//- Name		:	DeleteBiannualReport									-
//- Descript	:	Biannual Report loeschen (deaktivieren)					-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//-					(int)	 $nDsnr			- Datensatz ID 					-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	11.06.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function DeleteBiannualReport($aPostData, $nDsnr)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";														// Fehler Message

	if ($bSqlExecAUS == true)										// Speichern aktiviert ?
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData, "BiannualReports - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

	$sSql = "	UPDATE 	BiannualReports
 				SET 	Aktiv	= 0
 				WHERE 	ID		= ". $nDsnr ."
 			;";

	if ($bSqlExecAUS == false)										// Speichern aktiviert ?
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("BiannualReports: Problems occurred when deleting", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "BiannualReports: Problems occurred when deleting <br>";
		}
	}
	else
		ProtocN("BiannualReports: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // DeleteBiannualReport()


//---------------------------------------------------------------------------
//- Name		:	GetBiannualReportData									-
//- Descript	:	Biannual Daten aus DB lesen								-
//- Args		:	(string) $sDateFrom		- Liste ab Datum				-
//-					(string) $sSearchFor	- Suchstring					-
//- Ret-Values	:	(array)	 $aReports		- Array mit Report Daten		-
//- created		:	10.06.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetBiannualReportData($sDateFrom, $sSearchFor)
{
	$aReports  = [];
	$sAddWhere = "";

	$sSearchFor != "" ? $sAddWhere = " AND r.Keywords like '%". strtoupper($sSearchFor) ."%' " : "";

	$sSql = "	SELECT 		r.*
							, DATE_FORMAT(r.ReportDate, '%d.%m.%Y')		AS	ReportDate
							, DATE_FORMAT(r.UploadedDate, '%d.%m.%Y')	AS	UploadedDate
				FROM 		BiannualReports								AS	r
				WHERE 		DATE_FORMAT(r.ReportDate, '%Y%m%d')	>= ". Date2SearchDate($sDateFrom) ."
							". $sAddWhere ."
							AND r.Aktiv = 1
				ORDER BY	r.ReportDate
			;";
	//ProtocN("BiannualReports: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();											// Neues DB Object
	$aReports	= $db->GetDBAssoc($sSql);							// Query
	unset($db);														// Object zerstoeren

	return $aReports;
} // GetBiannualReportData()


//---------------------------------------------------------------------------
//- Name		:	SaveBiannualReport										-
//- Descript	:	Speichern der Biannual Reports							-
//- Args		:	(array)  $aPostData		- POST Daten					-
//-					(int) 	 $nDsnr			- Datensatz ID					-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	10.06.2015 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SaveBiannualReport($aPostData, $nDsnr)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";														// Fehler Message

	if ($bSqlExecAUS == true)										// Speichern aktiviert ?
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData, "BiannualReports - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

	$sContents	 = $aPostData['Contents'];						// Content Text uebernehmen
	$sKeywords 	 = strtoupper($aPostData['Keywords']);			// Keywords uebernehmen
	$sReportDate = sqlPrepareDate($aPostData['ReportDate']);	// Report Date uebernehmen

 	$sSql = "	UPDATE 	BiannualReports
 				SET 	  Contents 	 = '". $sContents ."'
 						, ReportDate = ". $sReportDate ."
 						, Keywords	 = '". $sKeywords ."'
 				WHERE 	ID	= ". $nDsnr ."
 			;";

	if ($bSqlExecAUS == false)										// Speichern aktiviert ?
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("BiannualReports: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "BiannualReports: Problems occurred when saving <br>";
		}
	}
	else
		ProtocN("BiannualReports: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // SaveBiannualReport()


//---------------------------------------------------------------------------
//- Name		:	SearchForExist											-
//- Descript	:	Pruefen, ob Eintrag ueber Keyword gefunden werden kann	-
//- Args		:	(string) $sSearchFor	- Suchstring					-
//- Ret-Values	:	(bool)	 $nGefunden		- True gefunden sonst false		-
//- created		:	10.06.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SearchForExist($sSearchFor)
{
	$nGefunden = 0;													// Flag vorbelegen

	if ($sSearchFor == "")
		return 1;

	$sSql = "	SELECT 		r.Keywords
				FROM 		BiannualReports		AS	r
				WHERE 		r.Keywords like '%". strtoupper($sSearchFor) ."%'
							AND r.Aktiv = 1
			;";
	//ProtocN("BiannualReports: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();												// Neues Datenbankobjekt
	$aDummy = $db->execute($sSql);									// Query

	if ($db->num_rows() > 0)										// Passenden Datenbankeintrag gefunden
		$nGefunden = 1;												// Keyword gefunden

	unset($db);														// Object zerstoeren

	return $nGefunden;												// Keyword existiert nicht
} // SearchForExist()


//---------------------------------------------------------------------------
//- Name		:	ShowFilter												-
//- Descript	:	Anzeigen der Dropdown / Select Filter					-
//- Args		:	(int)	 $nMenuID		- Menu ID						-
//-					(string) $sRoleID		- Role ID						-
//-					(string) $sDateFrom		- Liste ab Datum				-
//-					(string) $sDateTo		- Liste bis Datum				-
//-					(string) $sSearchFor	- Suchstring					-
//- Ret-Values	:	keine (void)											-
//- created		:	10.06.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ShowFilter($nMenuID, $sRoleID, $sDateFrom, $sSearchFor)
{
	$nAnzTabs = 7;													// Spalten Anzahl

	HtmlSubTableStart($nAnzTabs, "width_100pr");					// Sub Table oeffnen
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");					// Spalten formatieren

	HtmlTrOpen();													// TR oeffnen


//---
//- Date From
//---
	HtmlMakeLabel("Show from", "ohne_rahmen text_norm", "", 1);
	HtmlMakeInputField("RepDateFrom", "text", "width_70px", $sDateFrom, false, "", "", "onchange=\"javascript:ShowFromTo('". $nMenuID ."');\"", 1, "class='ohne_rahmen'",
								"<a href=\"javascript:OpenKalender('RepDateFrom')\"><img src='images/calendar.png' border='0'></a>");


//---
//- Search for
//---
	HtmlMakeLabel("Search for", "ohne_rahmen text_norm", "text-align:right;", 1);
	HtmlMakeInputField("SearchFor",   "text", "width_200px", $sSearchFor,   false, "", "", "onchange=\"javascript:ShowFromTo('". $nMenuID ."');\"", 2, "class='ohne_rahmen'");

	echo "<TD class='ohne_rahmen info' colspan='2'><SPAN id='searchinfo'>&nbsp;</SPAN></TD>\n";
	echo "</SELECT></TD>\n";

	HtmlTrClose();													// TR schliessen
	HtmlSubTableEnd();												// Sub Table Ende
} // ShowFilter()

?>