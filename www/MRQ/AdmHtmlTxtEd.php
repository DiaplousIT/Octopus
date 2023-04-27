<?php

//---------------------------------------------------------------------------
//- Name	:	AdmHtmlTxtEd.php											-
//- Descript:	Admin HTML Text Editor										-
//- created	:	 4.01.2018 - B. Fischer										-
//- change	:	10.01.2018 - B. Fischer										-
//-					- SaveAdmHtmlText()						geaendert		-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
AdmHtmlTextOut();
GetHtmlKategorien();
GetHtmlTextData();
ListAdmHtmlText();
MyGetAdmHtmlTexte();
OwnHtmlHeader();
SaveAdmHtmlText();
SelectHtmlKategorie();
StartEditor();
*/


require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/cl_db_mysqli.php');								// Class MySql Methoden
require_once('lib/cl_dbi.php');										// Class MySql Access
require_once('lib/functions.php');									// Funktionslib

// ShowGET();
// ShowPOST();


$bSqlExecAUS = false;												// speichern der Datensaetze (Global)


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sRoleID			= $_SESSION['Role'];							// Role ID
$sName				= "AdmHtmlTxtEd";								// Name HTML Funktion
$sJSFileName		= "AdminTools";									// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "";											// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nDsnr				= $_GET['key'];									// Client ID
$sListe				= $_GET['lst'];									// zugehoeriges Listenformular von dem der Aufruf stammt
$sTitle				= "HTML Text Edit";								// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index

global $aHtmlKategorien;											// Html Kategorien


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");

if ($sRoleID != CLIENT_MRQ)											// Nur MRQ
	die("Not authorized to use!!");

strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) != "ADMIN" ? header("Location:menu.php") : "";


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['k']) 		&& $_GET['k']		!= "" ? $nKatId		= $_GET['k'] 		: $nKatId = 0;

$aTmpArg['HtmlKat']	= $nKatId;										// Kategorie ID
$aTmpArg['Dsnr']	= $nDsnr;										// Datensatz ID


switch ($sMode)														// Mode auswerten
{
	case 'Save':													// Mode Save
		SaveAdmHtmlText($nKatId, $nDsnr, $_POST);					// Erfassten Text speichern
		$nDsnr = 0;													// ID zuruecksetzen
		break;	
} // switch


//---
//- JavaScript
//---
$sJs =  "

			function AddEditor()
			{
				//alert('Editor starten');
				//makeWhizzyWig('HtmlTxt', 'all');
				makeWhizzyWig('HtmlTxt', 'fontname fontsize bold italic  |  color hilite  |  left center right justify  |  indent outdent  |  undo redo  |  html');

				//buttonPath='textbuttons';							// Textbuttons
	 			//whizzywig('bold italic color undo redo html');
			}

		";


//---
//- HTML Ausgabe
//---
OwnHtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nDsnr, "", "", "", "", 60, $aTmpArg);

SelectHtmlKategorie($nMenuID, $sOriginalFile, $nKatId, $aHtmlKategorien);	// Kategorie auswaehlen
//ProtocN("AdmHtmlTxtEd: nDsnr", $nDsnr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

if ($nKatId > 0)													// Kategorie vorhanden ?
{
	if (($nDsnr > 0) ||												// Datensatz ID vorhanden ?
		($sMode == "New"))											//  oder neuer Eintrag
		AdmHtmlTextOut($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile, $sMode, $nKatId, $aHtmlKategorien, $nDsnr);	// Edit
	else 
		ListAdmHtmlText($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile, $sMode, $nKatId, $aHtmlKategorien);		// Liste zur Auwahl
}


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	AdmHtmlTextOut											-
//- Descript	:	HTML Text im Editor anzeigen							-
//- Args		:	(array)  $sBerechtigung		- Berechtigungen			-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int)	 $nMenuID			- Menue ID					-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(string) $sMode				- Modus						-
//-					(int)	 $nKatId			- Kategorie ID				-
//-					(array)	 $aHtmlKategorien	- Kategorien				-
//-					(int)	 $nDsnr				- Datensatz ID				-
//- Ret-Values	:	keine (void)											-
//- created		:	 8.01.2018 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

function AdmHtmlTextOut($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile, $sMode, $nKatId, $aHtmlKategorien, $nDsnr)
{
	$nTabIndex = null;
    $nDefIdx 	 = 1;												// Defaultindex
	$nMaxColspan = 8;												// Max Tabellenspalten

	$bReadOnly = (($sMode == "Edit") || ($sMode == "New")) ? false : true;			// Read Only Modus setzen
	$sReadOnly = $bReadOnly == true ? "class='background_inactive' readonly" : "";	// Schreibschutz ON

	HTMLSpaceline("or", $nMaxColspan, 1, 30);						// Abstandshalter
	HtmlSubTableStart($nMaxColspan);								// Neue Tabelle
	HtmlEmptyTabColums($nMaxColspan);								// Tabel formatieren
	HtmlTrOpen();													// TR Open

	$aHtmlTextData = GetHtmlTextData($nKatId, $nDsnr);				// Daten aus DB lesen
	//DebugArray($aHtmlTextData, "AdmHtmlTxtEd - ". __FUNCTION__ ." - ". __LINE__ ." - aHtmlTextData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	//ProtocN("AdmHtmlTxtEd: nKatId", $nKatId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($nKatId == HTML_TXT_NEWS)									// Kategorie News
	{
		$aHtmlTextData[$nDefIdx]['ShowSm']   == 1	? $sSmChk	= " checked " : $sSmChk = "";		// ShipManager Check
		$aHtmlTextData[$nDefIdx]['ShowPmsc'] == 1	? $sPmChk	= " checked " : $sPmChk = "";		// PMSC Check

		HtmlMakeLabel("Ship Manager:", "text_norm", "", 1);			// Feld Label		
		HtmlMakeInputField("SM", "checkbox", "or", $aHtmlTextData[$nDefIdx]['ShowSm'], $bReadOnly, "text-align:left;", $sSmChk." tabindex='". ++$nTabIndex ."'", "", 1, "style='text-align:left;'");

		HtmlMakeLabel("PMSC:", "text_norm", "", 1);					// Feld Label		
		HtmlMakeInputField("PMSC", "checkbox", "or", $aHtmlTextData[$nDefIdx]['ShowPmsc'], $bReadOnly, "text-align:left;", $sPmChk." tabindex='". ++$nTabIndex ."'", "", 1, "style='text-align:left;'");

		HtmlMakeLabel("Valid from:", "text_norm", "", 1);			// Feld Label
		HtmlMakeInputField("ValidFrom", "text", "mr width_70px", $aHtmlTextData[$nDefIdx]['ValidFrom'], $bReadOnly, "", "tabindex='". ++$nTabIndex ."'", "onchange=\"javascript:CheckNewsValidDate(this);\"", 1);

		HtmlMakeLabel("Valid to:", "text_norm", "", 1);				// Feld Label
		HtmlMakeInputField("ValidTo", "text", "mr width_70px", $aHtmlTextData[$nDefIdx]['ValidTo'], $bReadOnly, "", "tabindex='". ++$nTabIndex ."'", "onchange=\"javascript:CheckNewsValidDate(this);\"", 1);

		HtmlTrClose();												// TR Schliessen
		HtmlTrOpen();												// TR Open
	}

	echo "<td colspan='". $nMaxColspan ."' class='or norm_text'> <textarea id='HtmlTxt' name='HtmlTxt' ". $sReadOnly." cols='180' rows='15' wrap='soft'>".$aHtmlTextData[$nDefIdx]['HtmlText']."</textarea> </td>\n";

	if ($bReadOnly == false)										// Edit Modus?
		StartEditor();												//  Editor aktivieren

	HtmlTrClose();													// TR Schliessen
	HtmlSubTableEnd();												// Neue Tabelle Ende
	HTMLSpaceline("or", $nMaxColspan, 1, 30);						// Abstandshalter
} // AdmHtmlTextOut()


//---------------------------------------------------------------------------
//- Name		:	GetHtmlKategorien										-
//- Descript	:	HTML Kategorien aus Datenbank lesen						-
//- Args		:	(int)	$nKatId				- Projekt ID				-
//- Ret-Values	:	(array) $aHtmlKategorien	- Kategorien Array			-
//- created		:	 4.01.2018 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

function GetHtmlKategorien($nKatId = 0)
{
	$sWhereAdd = $nKatId > 0 ? " AND ID = ". $nKatId ." " : "";		// WHERE Add String

	$sSql = "	SELECT		*
				FROM		HtmlTxtKat		AS h
				WHERE		Aktiv = 1
							". $sWhereAdd ."
				ORDER BY	Kategorie
			;";
	//ProtocN("AdmHtmlTxtEd: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			 = new db();									// Neues DB Object
	$aHtmlKategorien = $db->GetDBAssoc($sSql);						// Query
	unset($db);														// DB Object zerstoeren

	return $aHtmlKategorien;										// Daten array zurueck
} // GetHtmlKategorien()


//---------------------------------------------------------------------------
//- Name		:	GetHtmlTextData											-
//- Descript	:	HTML Text Daten aus DB lesen							-
//- Args		:	(int)	 $nKatId			- Kategorie ID				-
//-					(int)	 $nDsnr				- Datensatz ID				-
//- Ret-Values	:	(array)  $aHtmlTextData		- Text Daten array			-
//- created		:	 8.01.2018 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

function GetHtmlTextData($nKatId, $nDsnr)
{
	if ($nKatId == null || $nDsnr == null)
	{
		return null;
	}
	$sSql = "	SELECT 		ht.*
							, DATE_FORMAT(ht.ValidFrom,	'%d.%m.%Y')		AS	ValidFrom
							, DATE_FORMAT(ht.ValidTo,	'%d.%m.%Y')		AS	ValidTo
				FROM 		HtmlTxt			AS	ht
				WHERE		Aktiv = 1
							AND Kategorie = ". $nKatId ."
							AND ID = ". $nDsnr ."
			;";
	//ProtocN("AdmHtmlTxtEd: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 			= new db();										// Neues DB Object
	$aHtmlTextData	= $db->GetDBAssoc($sSql);						// Query
	unset($db);														// DB Object zerstoeren

	return $aHtmlTextData;											// Daten array zurueck
} // GetHtmlTextData()


//---------------------------------------------------------------------------
//- Name		:	ListAdmHtmlText											-
//- Descript	:	Erfasste HTML Texte auflisten							-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungen			-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int)	 $nMenuID			- Menu ID					-
//-					(string) $sOriginalFile		- Dieses File hier			-
//-					(string) $sMode				- Modus						-
//-					(int)	 $nKatId			- Kategorie ID				-
//-					(array)	 $aHtmlKategorien	- Kategorien				-
//- Ret-Values	:	keine (void)											-
//- created		:	 8.01.2018 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

function ListAdmHtmlText($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile, $sMode, $nKatId, $aHtmlKategorien)
{
    $nZeile = 0;
	$sName = null;
    $aColumnSort = null;
    $sMode == "Edit" ? $bReadOnly = false : $bReadOnly = true;		// Felder freigeben

	$aTexte	= MyGetAdmHtmlTexte($nKatId);							// Texte einlesen
	//DebugArray($aTexte, "AdmHtmlTxtEd - ". __FUNCTION__ ." - ". __LINE__ ." - aTexte", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	if ($nKatId == HTML_TXT_NEWS)									// News auflisten
	{
		$aColumnheader	= ["Text", "Ship Manager", "PMSC", "Valid from", "Valid to", "Date Captured", "Captured by"];	// Tabellen Ueberschrift
		$aDbFields		= ["HtmlText", "ShowSm", "ShowPmsc", "ValidFrom", "ValidTo", "DateCaptured", "CapturedBy"];		// Tabellen DB Felder
		$aColumsize		= ["60%", "2%", "2%", "8%", "8%", "10%", "10%"];			// Tabellen Spaltenbreite
		//$aColumnSort	= array(true,		false,			false,		true,			true,		true,			 true);				// Tabellen Sort
	}
	else 
	{
		$aColumnheader	= ["Text", "Date Captured", "Captured by"];	// Tabellen Ueberschrift
		$aDbFields		= ["HtmlText", "DateCaptured", "CapturedBy"];		// Tabellen DB Felder
		$aColumsize		= ["80%", "10%", "10%"];			// Tabellen Spaltenbreite
		//$aColumnSort	= array(false,		false,			 false);			// Tabellen Sort
	}

	HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 2, "", "", false, false, false, $aColumsize, 100, 1, $aColumnSort);

	if ((is_countable($aTexte) ? count($aTexte) : 0) > 0)											// Text vorhanden ?
	{
		foreach($aTexte AS $aDbEntry)								// Ueber alle Texte
		{
			HtmlTrOpen();											// TR Open

			foreach ($aDbFields AS $sFn)							// Ueber alle DB Felder
			{
				$nId			= $aDbEntry['ID'];					// Datensatz ID
				$sStyle2		= "";								// Style Buffer
				$bShow			= true;								// Daten anzeige
				$nShowPmscId	= $nPmscId == 0 ? $aDbEntry['PmscID'] : $nPmscId;

				if ($nZeile % 2 == 0)								// jede 2te Zeile
					$sStyleFirst = "background-color:Gainsboro;";	// Background wechsel
				else
					$sStyleFirst = "background-color: #FFFFFF; ";	// Background wechsel

				$sFn != "" ? $sText = $aDbEntry[$sFn] : "";			// Inhalt aus DB uebernehmen

				switch ($sFn)										// Auswerten den Feldnamens
				{
					case "HtmlText":								// Html Text
						$sText = html_entity_decode((string) $sText, ENT_NOQUOTES);	// Text umwandeln
						break;

					case "ShowSm":									// Checkbox Show SM
					case "ShowPmsc":								// Checkbox Show PMSC
						$sText	= $sText == 1 ? "<img src='images/ok.jpg' width='12px' border=0>" : "<img src='images/fehler.jpg' border=0>";
						$sStyle2 = "text-align:center;";			// Style setzen
						break;

					default:										// Alles andere default
						$sStyle2 = "";								// Style zuruecksetzen
						break;
				} // switch

				$sStyle = $sStyleFirst . $sStyle2;					// Style festlegen

				if ($bShow == true)									// Show Mode
					HtmlMakeLabel($sText, "norm_text", $sStyle);	// Daten anzeigen
			} // foreach


//---
//-	Buttons
//---
			if (($bReadOnly == true) &&								// Lesemodus
				($aBerechtigung[$nBerID]['RW'] == 1) &&				// Berechtigt ?
				($nDsnr == 0) &&									// Datensatz 0
				($sMode != "New"))									// Nicht new
			{
				HtmlMakeInputField("Edit", "button", "button_small",  "Edit", false, $sStyle, "", "onclick=\"javascript:Hte_Perform('". $sOriginalFile ."', '". $nMenuID ."', 'Edit', '". $nKatId ."', '". $nId ."');\"", 1, "style='".$sStyle."'");
			}

			HtmlTrClose();											// TR Schliessen
			$nZeile++;												// Zeilenzaehler
		} // foraech
	}

	HtmlTabHeaderFoot();										// Tabellen Ende
} // ListAdmHtmlText()


//---------------------------------------------------------------------------
//- Name		:	MyGetAdmHtmlTexte										-
//- Descript	:	HTML Texte aus DB lesen									-
//- Args		:	(int)	 $nKatId			- Kategorie ID				-
//- Ret-Values	:	(array)	 $aTexte			- Texte Array				-
//- created		:	 8.01.2018 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

function MyGetAdmHtmlTexte($nKatId)
{
	$sSql = "	SELECT		ht.*
							, DATE_FORMAT(ht.DatumErfasst,	'%d.%m.%Y')		AS	DateCaptured
							, DATE_FORMAT(ht.ValidFrom,	'%d.%m.%Y')			AS	ValidFrom
							, DATE_FORMAT(ht.ValidTo,	'%d.%m.%Y')			AS	ValidTo
							, u.UserName									AS	CapturedBy
				FROM		HtmlTxt											AS	ht
				LEFT JOIN	lov_user										AS	u	ON	u.User_ID = ht.UserIDErfasst
				WHERE		ht.Aktiv = 1
							AND ht.Kategorie = ". $nKatId ."
				ORDER BY	DateCaptured
			;";
	//ProtocN("AdmHtmlTxtEd: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();												// Neues DB Object
	$aTexte = $db->GetDBAssoc($sSql);								// Query
	unset($db);														// DB Object zerstoeren

	return $aTexte;
} // MyGetAdmHtmlTexte()


//---------------------------------------------------------------------------
//- Name		:	OwnHtmlHeader											-
//- Descript	:	HTML Header erzeugen									-
//-						Aus LIB HtmlHeader aber abgewandelt mit speziellen,	-
//-						nur hier gebr�uchlichen Eintraegen.					-
//-						z.B. JS Editor										-
//- Args		:	(string) $sName			- Name der HTML Page/Funktion.. -
//-					(string) $sOriginalFile	- Base Filename					-
//-					(string) $sTitle		- HTML Seitentitel				-
//-					(int)	 $nMenuID		- Menu ID						-
//-					(string) $sFunction		- JavaScriptFunktion			-
//-					(string) $sJSFile		- JavaScript File 				-
//-					(string) $sJSFile2		- JavaScript File 2				-
//-					(string) $sJSFile3		- JavaScript File 3				-
//-					(bool)	 $bMo			- Base Target					-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.01.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function OwnHtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sFunction = "", $sJSFile = "", $sJSFile2 = "", $sJSFile3 = "", $bMo = false)
{
	echo "<!DOCTYPE html PUBLIC '-//W3C//DTD HTML 4.01 Transitional//EN' 'http://www.w3.org/TR/html4/loose.dtd'>";
	echo "\n<HTML>\n";
	echo "<HEAD>\n";
	echo "<META http-equiv='X-UA-Compatible' content='IE=8' />\n";
	echo "<META name='author' content='C@mper' />\n";
	echo "<META name='robots' content='noindex' />\n";
	echo "<TITLE> ". $sTitle ."</title>\n";
	echo "<link rel=\"stylesheet\" type=\"text/css\" href=\"css/lus.css\">\n";
	echo "<link rel=\"SHORTCUT ICON\" href=\"images/MRQ.ico\">\n";
	echo "<META http-equiv=Content-Type content=\"text/html; charset=iso-8859-1\">\n";

	if ($bMo == true)
		echo "	<base target='_self'>\n";

	echo "<script type='text/javascript' src='jscript/jstools.js'></script>\n";
	echo "<script type='text/javascript' src='jscript/whizzywig63.js'></script>\n";
//	echo "<script type='text/javascript' src='jscript/deutsch.js'></script>\n";
	echo "<script type='text/javascript' src='jscript/ajax.js'></script>\n";

	if ($sJSFile != "")
		echo "	<script type=text/javascript src=jscript/". $sJSFile .".js></script>\n";

	if ($sJSFile2 != "")
		echo "	<script type=text/javascript src=jscript/". $sJSFile2 .".js></script>\n";

	if ($sJSFile3 != "")
		echo "	<script type=text/javascript src=jscript/". $sJSFile3 .".js></script>\n";

	echo "	<script type=text/javascript>\n";
	echo "	<!--\n";
	echo "

			function funOrder(s_spalte, sFilter, sShow, sAddStr)
			{
				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode=order&orderby='+s_spalte+'&filter='+sFilter+'&a='+sShow+sAddStr+'';
				document.data.submit();
			}  // funOrder()


			function new_save_doit(mode, key, menu)
			{
				if (mode == 'delete')
				{
					if (!confirm('You really want to delete this?') == true)
						return;
				}

				if (mode == 'cancel')
				{
					var s = 'Cancelling means that all data since the last saving will be lost!\\n ' +
					        'You really want to cancel editing now ?';
					if (confirm(s) == false)
					return;
				}

				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&key='+key+'&m='+menu;
				document.data.submit();
			} // new_save_doit()

			". $sFunction ."

		";

	echo "	-->\n";
	echo "	</script>\n";

	if (defined('AUTOSUGGEST') && AUTOSUGGEST)
	{
		echo "<style type='text/css'> @IMPORT 'autosuggest/autosuggest.css';</style>\n";
		echo "<script type='text/javascript' src='autosuggest/ajax-dynamic-list.js'></script>\n";
	}

	if (defined('XBTOOLTIP') && XBTOOLTIP) 							// XBT - Cross-Browser Tooltip
		echo "<script type='text/javascript' src='jscript/xbtooltip.js'></script>\n";

	echo "	</head>\n";
} // OwnHtmlHeader()


//---------------------------------------------------------------------------
//- Name		:	SelectHtmlKategorie										-
//- Descript	:	HTML Kategorien auswaehlen								-
//- Args		:	(int)	 $nKatId			- Kategorie ID				-
//-					(int)	 $nDsnr				- Datensatz ID				-
//-					(array)	 $aPostData			- POST Daten array			-
//- Ret-Values	:	(string) $sMsg				- Fehlertext				-
//- created		:	 8.01.2018 - B. Fischer									-
//- change		:	10.01.2018 - B. Fischer									-
//-						- Tabelle NewsSeen updaten							-
//---------------------------------------------------------------------------

function SaveAdmHtmlText($nKatId, $nDsnr, $aPostData)
{
	$bUpdate = null;
 $nNewID = null;
 global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";														// Fehler Message

	if ($bSqlExecAUS == true)										// Speichern aktiviert ?
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData, "AdmHtmlTxtEd - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

	$nKatId		= SecureInput(sqlPrepareNumber($aPostData['HtmlKat']));	// Kategorie ID einlesen
	$sHtmlTxt	= htmlentities(stripslashes(MSSqlRealEscapeString($aPostData['HtmlTxt'])), ENT_NOQUOTES);	// strip_tags(stripslashes($sPostVar))
	$sValidFrom	= sqlPrepareDate(SecureInput($aPostData['ValidFrom']));	// Valid From einlesen
	$sValidTo	= sqlPrepareDate(SecureInput($aPostData['ValidTo']));	// Valid To einlesen

	isset($aPostData['SM'])		 ? $nSm		 = 1 : $nSm		 = 0;		// Checkbox SM
	isset($aPostData['PMSC'])	 ? $nPmsc	 = 1 : $nPmsc	 = 0;		// Checkbox PMSC

//	isset($aPostData['Aktiv']) && $aPostData['Aktiv'] != "" ? $nAktiv = 1 : $nAktiv = 0;	// Aktiv ?
	$nAktiv = 1;

	if ($nKatId > 0 && $nDsnr > 0)									// Update
		$bUpdate = true;											//	merken

	if ($bUpdate == true)											// Update
	{
		$sSql = "	UPDATE 	HtmlTxt
					SET 	  Kategorie		= ". $nKatId ."
							, HtmlText		= '". $sHtmlTxt ."'
							, ShowSm		= ". $nSm ."
							, ShowPmsc		= ". $nPmsc ."
							, ValidFrom 	= ". $sValidFrom ."
							, ValidTo		= ". $sValidTo ."
							, DatumErfasst	= CURRENT_TIMESTAMP
							, UserIDErfasst = '". $_SESSION['myid'] ."'
							, Aktiv			= ". $nAktiv ."
					WHERE 	ID				= ". $nDsnr ."
				;";
	}
	else															// Insert
	{
		$sSql = "	INSERT INTO HtmlTxt
								(
									Kategorie
									, HtmlText
									, ShowSm
									, ShowPmsc
									, ValidFrom
									, ValidTo
									, DatumErfasst
									, UserIDErfasst
									, Aktiv
								)
							VALUES
								(
									". $nKatId ."
									, '". $sHtmlTxt ."'
									, ". $nSm ."
									, ". $nPmsc ."
									, ". $sValidFrom ."
									, ". $sValidTo ."
									, CURRENT_TIMESTAMP
									, '". $_SESSION['myid'] ."'
									, ". $nAktiv ."
								)
				;";
	}
	//ProtocN("AdmHtmlTxtEd: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)										// Speichern aktiviert ?
	{
		$db 		= new db();										// Neues DB Object
		$aDbResult	= $db->execute($sSql);							// Query
		$nNewID		= $bUpdate == true ? $nDsnr : $db->insert_id();	// Neue ID merken
		unset($db);													// DB Object zerstoeren

		if ($aDbResult == false)
		{
			ProtocN("AdmHtmlTxtEd: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "AdmHtmlTxtEd: Problems occurred when saving <br>";
		}
	}
	else
		ProtocN("AdmHtmlTxtEd: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- News Seen updaten
//---
	if ($nKatId == HTML_TXT_NEWS)									// News
	{
		$sSqlSeen = "	UPDATE 	NewsSeen
						SET 	SeenDate = null
						WHERE	NewsID = ". $nNewID ."
					;";
		//ProtocN("AdmHtmlTxtEd: sSqlSeen", $sSqlSeen, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db 		= new db();										// Neues DB Object
		$aDbResult	= $db->execute($sSqlSeen);						// Query
		unset($db);													// DB Object zerstoeren
	}

	return $sMsg;													// zurueck mit Fehlerhinweis
} // SaveAdmHtmlText()


//---------------------------------------------------------------------------
//- Name		:	SelectHtmlKategorie										-
//- Descript	:	HTML Kategorien auswaehlen								-
//- Args		:	(int)	 $nMenuID			- Menu ID					-
//-					(int)	 $nKatId			- Kategorie ID				-
//-					(string) $sOriginalFile		- Dieser File Name			-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.01.2018 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

function SelectHtmlKategorie($nMenuID, $sOriginalFile, $nKatId, $aHtmlKategorien)
{
//	$aHtmlKategorien = GetHtmlKategorien();							// Kategorien aus DB holen
	//DebugArray($aHtmlKategorien, "AdmHtmlTxtEd - ". __FUNCTION__ ." - ". __LINE__ ." - aHtmlKategorien");	// Debugausgabe des Arrays

	HTMLSpaceline("or", 1, 1, 15);									// Abstandshalter
	HtmlTrOpen();													// TR Oeffnen
	echo "<TD colspan='1' class='norm_text or width_240px'> HTML Text Category:\n";
	echo "<SELECT name='HtmlKat' id='HtmlKat' onChange=\"self.location='". $sOriginalFile ."?B=". $nMenuID ."&amp;k=' + this.options[this.selectedIndex].value; return true;\">\n";
	echo "<OPTION value='0'> </OPTION>\n";							// leere Option

	foreach ($aHtmlKategorien AS $nKey => $aHtmlKategorienEntry)	// Dropdown ueber array
	{
		if ($aHtmlKategorienEntry['Aktiv'] == 0)
			continue;

		$nKatId == $aHtmlKategorienEntry['ID'] ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aHtmlKategorienEntry['ID'] ."' ". $sSelect .">". $aHtmlKategorienEntry['Kategorie'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";												// Select ende
	echo "</TD>\n";													// TD ende
	HtmlTrClose();													// TR Schliessen
} // SelectHtmlKategorie()


//---------------------------------------------------------------------------
//- Name		:	StartEditor												-
//- Descript	:	Startet per JS den whizzywig Editor						-
//- Args		:	keine (void)											-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.01.2018 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

function StartEditor()
{
	echo "<script language='JavaScript'> AddEditor(); </script>\n";
} // StartEditor()


?>