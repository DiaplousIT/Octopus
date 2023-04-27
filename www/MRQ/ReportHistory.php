<?php

//---------------------------------------------------------------------------
//- Name	: 	ReportHistory.php											-
//- Descript:	Aufbau der HTML Page Report History							-
//- created	:	 2.11.2015 - B.Fischer										-
//- change	:																-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---

/*
ReportHistoryOut();
CreateSortOptions();
DeleteReport();
MyGetFilesFromDir();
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
$sName			= "ReportHistory";									// Name HTML Funktion
$sHelpFile		= "ReportHistory";									// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET["mode"];									// Modus uebernehmen
$nDsnr			= $_GET["key"];										// Datensatznummer
$sTitle			= "Report History";									// Tabellentitel
$bReadOnly		= true;												// Default nur Tabelle anzeigen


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
isset($_GET['fn']) 		&& $_GET['fn']		!= ""  ? $sRemoveFileName		= $_GET['fn'] 		: $sRemoveFileName	= "";

switch ($sMode)
{
	case "remove":
		$sMsg = DeleteReport($sRemoveFileName);
		$nDsnr = 0;
		break;

} // switch


//---
//- JavaScript
//---
$sJs =  "

			function OpenWindowShowFile(sPath, sFile)
			{
				//alert('sPath=('+sPath+'), sFile=('+sFile+')');

				if (sPath.lastIndexOf('/') == sPath.length - 1)
					sOpenFile = sPath+sFile;
				else
					sOpenFile = sPath+'/'+sFile;

				window.open(sOpenFile, 'Name');
			} // OpenWindowShowFile()


			function ReportDelete(nMenuId, sFileName, sOriginalFile, sMode)
			{
				//alert('ReportHistory - ReportDelete - nMenuId=('+nMenuId+'), sFileName=('+sFileName+'), sMode=('+sMode+')');
				document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'&fn='+sFileName+'';
				document.data.submit();
			} // ReportDelete()

		";


//---
//- HTML Start Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);	// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nDsnr, "", "", "", "", 60, $aTmpArg);

ReportHistoryOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sRoleID, $sMode);


//---
//- HTML End Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	ReportHistoryOut										-
//- Descript	:	Array mit Sortieroptionen fuer Assoc Array erzeugen		-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Programmname				-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(string) $sRoleID			- Role						-
//-					(array)	 $sMode				- Modus						-
//- Ret-Values	:	(array)	 $aSortOptions	- Sortieroptionen				-
//- created		:	 7.10.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ReportHistoryOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sRoleID, $sMode)
{
	$nAnzTabs	= 7;												// Anz Tab Spalten
	$sPath 		= "Documents/Reports";								// Verzeichnisname
	$aFileList	= MyGetFilesFromDir($sPath);						// Files aus Dir lesen

	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:0");					// Sub Table oeffnen

	if ((is_countable($aFileList) ? count($aFileList) : 0) > 0)										// Files vorhanden
	{
		HTMLSpaceline("ohne_rahmen", 2, 0, 10);						// Leerzeile
		HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");				// Spalten formatieren
		SortAssocArrayByMultipleKeys($aFileList, CreateSortOptions("CreateDate"));	// Array Sortieren
		//DebugArray($aFileList, "ReportHistoryOut - ". __FUNCTION__ ." - ". __LINE__ ." - aFileList", DEBUG_LOGFILE);	// Debugausgabe des Arrays

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Reportfile", "text_table_header", "", 4);	// Headline Filename Spalte
		HtmlMakeLabel("Date createad", "text_table_header", "", 1);	// Headline Filedate Spalte
		HtmlLeerTd(2, "text_table_header");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		foreach ($aFileList AS $aFileListEntry)						// Alle Files durchlaufen
		{
			HtmlTrOpen();											// TR Oeffnen
			HtmlMakeLabel($aFileListEntry['FileName'], "text_norm ohne_rahmen", "", 4);		// Filenamen anzeigen
			HtmlMakeLabel($aFileListEntry['FileDate'], "text_norm ohne_rahmen", "", 1);		// Filedatum anzeigen
			HtmlMakeInputField("View_Report", "button", "button_small", "View", 	true, "", "", "onclick=\"javascript:OpenWindowShowFile('". $sPath ."', '". $aFileListEntry['FileName'] ."');\"", 1, "class='ohne_rahmen'");
			HtmlMakeInputField("Del_Report",  "button", "button_small", "Delete", 	true, "", "", "onclick=\"javascript:ReportDelete('". $nMenuID ."', '". $aFileListEntry['FileName'] ."', '". $sOriginalFile ."', 'remove');\"", 1, "class='ohne_rahmen'");
			HtmlTrClose();											// TR schliessen
		} // foreach
	}

	HtmlSubTableEnd();												// Sub Table Ende
} // ReportHistoryOut()


//---------------------------------------------------------------------------
//- Name		:	CreateSortOptions										-
//- Descript	:	Array mit Sortieroptionen fuer Assoc Array erzeugen		-
//- Args		:	(string) $sDbOrder		- Sortierfolge					-
//- Ret-Values	:	(array)	 $aSortOptions	- Sortieroptionen				-
//- created		:	 7.10.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function CreateSortOptions($sSortOrder)
{
	$aSortOptions = [];
 switch ($sSortOrder)
	{
		case "CreateDate":
			$aSortOptions[0]['name'] = "SortDate";
			$aSortOptions[0]['sort'] = "DESC";
			break;
	} // switch

	$aSortOptions[0]['case'] = TRUE;

	return $aSortOptions;
} // CreateSortOptions()


//---------------------------------------------------------------------------
//- Name		:	DeleteReport											-
//- Descript	:	Report Datei von der Festplatte loeschen				-
//- Args		:	(string) $sRemoveFileName	- Filename					-
//- Ret-Values	:	keine (void)											-
//- created		:	 3.11.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function DeleteReport($sRemoveFileName)
{
	$sPath 		= "Documents/Reports/";								// Verzeichnisname

	if ($sRemoveFileName != "")
	{
		$sRemoveFile = $sPath.$sRemoveFileName;

		if (is_file($sRemoveFile) == true)
			unlink($sRemoveFile);
	}
} // DeleteReport()


//---------------------------------------------------------------------------
//- Name		:	MyGetFilesFromDir											-
//- Descript	:	Dateien aus einem Direktory einlesen.					-
//- Args		:	(string) $sPath			- Verzeichnis Name				-
//- Ret-Values	:	(array)  $aFileList		- Array mit Dateien				-
//- created		:	 2.11.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function MyGetFilesFromDir($sPath)
{
	$aFilePart 	= [];
	$aFileList	= [];
	$dir 		= new DirectoryIterator($sPath);
	$i 			= 0;

	foreach ($dir AS $fileinfo)
	{
		$aFilePart = preg_split('/[\_]+/', $fileinfo->getFilename(), -1, PREG_SPLIT_DELIM_CAPTURE);

		if ($aFilePart[0][0] != ".")				// .Dir uebergehen
		{
			$aFileList[$i]['FileName']	 = $fileinfo->getFilename();
			$aFileList[$i]['CreateDate'] = $aFilePart[1];
			$aFileList[$i]['FileDate']	 = date('d.m.Y H:i', $fileinfo->getMTime());
			$aFileList[$i]['SortDate']	 = date('YmdHi', $fileinfo->getMTime());
			$i++;
		}
	} // foreach

	return $aFileList;
} // MyGetFilesFromDir()



?>