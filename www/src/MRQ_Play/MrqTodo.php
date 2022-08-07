<?php

//---------------------------------------------------------------------------
//- Name	:	MrqTodo.php													-
//- Descript:	ToDo Liste fuer L & S Projekte								-
//- created	:	 3.01.2018 - B. Fischer										-
//- change	:																-
//-					- KonvertText()					geaendert				-
//-					- SaveToDoEntry()				geaendert				-
//-					- EditToDoEntry()				geaendert				-
//-					- GetOldToDoText()				zugefuegt				-
//-				10.02.2011 - B. Fischer										-
//-					- whizzywig Editor eingebunden							-
//-				15.02.2011 - B. Fischer										-
//-					- OwnHtmlBody()					zugefuegt				-
//-					- GetToDoHistory()				zugefuegt				-
//-					- ShowHistory()					zugefuegt				-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ToDoOut();
ShowHistory();
OwnHtmlHeader();
OwnHtmlBody();
InsertNewToDoEntry();
EditToDoEntry();
GetToDoData();
GetOldToDoText();
GetToDoKategorien();
GetToDoProjekte();
GetToDoHistory();
DeleteToDoEntry();
SaveToDoEntry();
KonvertText();
*/

require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/cl_db_mysqli.php');								// Class MySql Methoden
require_once('lib/cl_dbi.php');										// Class MySql Access
require_once('lib/functions.php');									// Funktionslib

// ShowGET();
// ShowPOST();


$bSqlExecAUS = true;												// speichern der Datensaetze (Global)


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sRoleID			= $_SESSION['Role'];							// Role ID
$sName				= "MrqTodo";									// Name HTML Funktion
$sJSFileName		= "AdminTools";									// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "";											// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nDsnr				= $_GET['key'];									// Client ID
$sListe				= $_GET['lst'];									// zugehoeriges Listenformular von dem der Aufruf stammt
$sTitle				= "MrqTodo";									// Fenstertitel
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

if ($sRoleID != CLIENT_MRQ)											// Nur MRQ
	die("Not authorized to use!!");

strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) != "ADMIN" ? header("Location:menu.php") : "";


//---
//- HTML Ueberparameter auswerten
//---
isset($_POST['p'])   && $_POST['p']   != "" ? $nProjektId = $_POST['p']	: $nProjektId = "1";
isset($_GET['p'])    && $_GET['p']    != "" ? $nProjektId = $_GET['p']	: "";
isset($_GET['hist']) && $_GET['hist'] != "" ? $bHistory   = true		: $bHistory = false;


//---
//- JavaScript
//---
$sJs =  "

			function EditTodo(nDsNr)
			{
				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode=e&key='+nDsNr;
				document.data.submit();
			} // EditTodo()


			function DeleteTodo(nDsNr)
			{
				var s = 'You\'re sure to delete this entry?';

		    	if (confirm(s) == true)
 				{
					document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode=d&key='+nDsNr;
					document.data.submit();
				}
			} // DeleteTodo()


			function SaveTodo(nId)
			{
				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode=s&key='+nId;
				document.data.submit();
			} // SaveTodo()


			function CancelTodo()
			{
				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."';
				document.data.submit();
			} // CancelTodo()


			function AddEditor()
			{
				makeWhizzyWig('todotext', 'bold italic color undo redo html');
	 			//buttonPath='textbuttons';							// Textbuttons
	 			//whizzywig('bold italic color undo redo html');
			}


			function Perform(sOriginalFile, nMenuId, sMode, nProjectId)
			{
				alert('sOriginalFile=('+sOriginalFile+'), nMenuId=('+nMenuId+'), sMode=('+sMode+'), nProjectId=('+nProjectId+')');

				switch (sMode) 
				{
					case 'Back':
						document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'&p='+nProjectId+'';
						document.data.submit();
						break;

					case 'Cancel':
						document.data.action=sOriginalFile+'?B='+nMenuId+'';
						document.data.submit();
						break;

					case 'Edit':
					case 'Save':
					case 'SEL':
						document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'&key='+nKey+'';
						document.data.submit();
						break;

					case 'History':
						document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'&p='+nProjectId+'&hist=1';
						document.data.submit();
						break;

					case 'New':
						document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'&p='+nProjectId+'';
						document.data.submit();
						break;

					case 'ToDo':
						document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'&p='+nProjectId+'';
						document.data.submit();
						break;

					case 'Help':
						break;
				} // switch
			} // Perform()

		
		";


//---
//- HTML Bereich erzeugen
//---
OwnHtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);	// HTML Header aufbauen (lib)
OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sOriginalFile, $sMode, $sHelpFile, $sMsg, $nProjektId, $bHistory);

HTMLSpaceline("", 1, 1, 30);						// Abstandshalter
$aProjekte = GetToDoProjekte();						// Projekte aus DB holen

MakeDropdownBox("ToDoKat", $aProjekte, "ID", "Projekte", $nProjektId, true, "Projekt:", "text_norm", 1, true, "MrqTodo.php", $nMenuID);
HTMLSpaceline("", 1, 1, 15);						// Abstandshalter


switch ($sMode)
{
	case 'New':
		InsertNewToDoEntry($sOriginalFile, $nMenuID, $nProjektId);
		break;

	case 'e':
		EditToDoEntry($nProjektId, $nDsnr);
		break;

	case 'd':
		DeleteToDoEntry($nDsnr, $sTable);
		break;

	case 's':
		SaveToDoEntry($nDsnr, $_POST, $sTable);
		break;

}

if ($bHistory == true)
	ShowHistory($sName, $nProjektId);
else
	ToDoOut($aBerechtigung, $nBerID, $nMenuID, $nProjektId);


//---
//- HTML End Bereich erzeugen
//---
HtmlBodyFoot($sName);								// Body Ende
HtmlFoot($sName);									// HTML Seitenende (lib)




//---
//- Funktionen --------------------------------------------------------------
//--- 




//---------------------------------------------------------------------------
//- Name		:	ToDoOut													-
//- Descript	:	Ausgabe der ToDo Liste									-
//- Args		:	(array)  $sBerechtigung		- Berechtigungen			-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int)	 $nMenuID			- Menue ID					-
//-					(int)	 $nProjektId		- Projekt ID				-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.01.2018 - B. Fischer									-
//- change		:															-
//-						- Textarea auf whizzywig Editor umgestellt			-
//-							hierfuer html_entity_decode() statt				-
//-							KonvertText() benutzen							- 
//---------------------------------------------------------------------------

function ToDoOut($aBerechtigung, $nBerID, $nMenuID, $nProjektId)
{
	$aToDoData = GetToDoData($nProjektId);							// ToDo Daten aus DB lesen

	$nKat 		 = 0;												// Merker fuer Kategorie
	$nZeile 	 = 0;												// BG Zeilenzaehler
	$nMaxColspan = 4;												// Max. Tabellenspalten

	HtmlSubTableStart();											// Neue Tabelle

	if (count($aToDoData) > 0)										// Daten vorhanden
	{
		foreach($aToDoData AS $nKey => $sVar)
		{
			$sStyleFirst = "";

			if ($nKat != $sVar['KatId'])							// Andere Kategorie
			{
				$nKat = $sVar['KatId'];								// Kategorie merken
				HTMLSpaceline("", $nMaxColspan, 1, 20);				// Abstandshalter
				echo "<tr><td colspan=". $nMaxColspan ." class='todoHead' style='". $sStyleFirst ."'><li><b>". $sVar['Kategorie'] ."</b></li></td></tr>\n";
			}

			HtmlTrOpen();											// TR Oeffnen
			echo "<td style='". $sStyleFirst ." width:60px'> &nbsp; </td>\n";
			$sText = html_entity_decode($sVar['ToDo'], ENT_NOQUOTES);
			echo "<td class='todo width_70pr'>". $sText ."</td>\n";

			if ($aBerechtigung[$nBerID]['RW'] == 1)
			{
				HtmlMakeInputField("edit",   "button", "button", "Edit",	 false, $sStyleFirst."width:40px;", "", "onclick=\"EditTodo('". $sVar['ID'] ."');\"");
				HtmlMakeInputField("delete", "button", "button", "Erledigt", false, $sStyleFirst."width:55px;", "", "onclick=\"DeleteTodo('". $sVar['ID'] ."');\"");
			}
			else
				HtmlLeerTd(2, "", $sStyleFirst);

			HtmlTrClose();											// TR Schliessen
		} // foreach
	}

	HtmlMakeInputField("p", "hidden", "", $nProjektId, true);		// Projekt ID merken
	HtmlSubTableEnd();												// Neue Tabelle Ende
} // ToDoOut()


//---------------------------------------------------------------------------
//- Name		:	ShowHistory												-
//- Descript	:	ToDo History Tabelle anzeigen							-
//- Args		:	(int)   $nProjektId	- Projekt Id						-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.01.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ShowHistory($sName, $nProjektId)
{
	$aColumnheader	= array("Kategorie", "Text", 	 "Erfasst am", "Erfasst von", "Erledigt am", "Erledigt von");	 	
	$aDbFields		= array("Kategorie", "ToDoText", "Erfasst",    "UserName",	  "Erledigt",	 "ErledigtVon");
	HtmlTabHeader($sName, $aColumnheader, $aDbFields, $nFilter, 0, "", "", false);

	$aHistory = GetToDoHistory($nProjektId);
	//DebugArray($aHistory, "Todo - ". __FUNCTION__ ." - ". __LINE__ ." - aHistory", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	foreach($aHistory AS $nHistKey => $aHistVar)
	{
		HtmlTrOpen("class='tr'");									// TR Oeffnen

		foreach ($aDbFields as $nFieldKey => $sFn)
		{
			$nId = $aHistVar['ID'];									// DB ID
			$bShowTextBox = false;

			if ($nZeile % 2 == 0)
				$sStyleFirst = "'";
			else 
				$sStyleFirst = "'background-color:Gainsboro;";

			$sFn != "" ? $sText = $aHistVar[$sFn] : "";		
			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "ToDoText":
					$sText = html_entity_decode($sText, ENT_NOQUOTES);
					break;

				default:
					break;
			} // switch

			if ($bShowTextBox == false)
			{
				$sStyle = "style=". $sStyleFirst . $sStyle2 ."'";
				echo "<td class='norm_text plus24px' ". $sStyle .">". $sText ."</td>\n";
			}
			else
			{
				echo "<td> huhu </td>\n";
			}
		}
		HtmlTrClose();												// TR Schliessen
		$nZeile++;
	} // foreach
} // ShowHistory()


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
	echo "<script type='text/javascript' src='jscript/whizzywig.js'></script>\n";
	echo "<script type='text/javascript' src='jscript/deutsch.js'></script>\n";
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
//- Name		:	OwnHtmlBody												-
//- Descript	:	HTML Body erzeugen										-
//-						Aus LIB HtmlBody aber abgewandelt mit speziellen,	-
//-						nur hier gebr�uchlichen Eintraegen.					-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- BerechtigungsID				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//- 				(string) $sTitle		- HTML Seitentitel				-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(string) $sMode			- Modus							-
//-					(string) $sHelpFile		- Hilfetext Dateiname			-
//-					(string) $sMsg			- Message (optional)			-
//-             	(string) $nProjektId 	- Projekt Id					-
//-					(bool) 	 $bHistory		- History Flag					-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.01.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sOriginalFile, $sMode, $sHelpFile = "", $sMsg = "", $nProjektId = "", $bHistory = false)
{
	global $bMrqHelp;
	global $bPmscHelp;
	global $bSmHelp;

	echo "<body>\n";
	$sName == "ChPw" ? $sFormAdd = "autocomplete='off'" : $sFormAdd = "";
	echo "<form id='data' name='data' method='post' action='". $sOriginalFile ."' ". $sFormAdd .">\n";

	echo "<table class=ohne_rahmen>\n";
	HtmlTrOpen();													// TR Oeffnen
	echo "<td class=ohne_rahmen>&nbsp;\n";
	echo "<input type='button' value='Back' class='button' onclick=\"return Perform('AdmTools.php', '". $nMenuID ."', 'Back');\">\n";

	if ($aBerechtigung[$nBerID]['RW'] == 1)
		echo "<input type='button' value='New' class='button' onclick=\"return Perform('". $sOriginalFile ."', '". $nMenuID ."', 'New', 0);\">\n";

	if ($bHistory == true)
		echo "<input type='button' value='ToDo' class='button' onclick=\"return Perform('". $sOriginalFile ."', '". $nMenuID ."', 'ToDo', '". $nProjektId ."');\">\n";
	else
		echo "<input type='button' value='History' class='button' onclick=\"return Perform('". $sOriginalFile ."', '". $nMenuID ."', 'History', '". $nProjektId ."');\">\n";


	if ($sHelpFile != "")											// Helpfilename vorhanden?
	{
		switch ($sRoleID)											// Role ID auswerten
		{
			case CLIENT_REEDER:										// Reeder
			case CLIENT_BROKER:										// Broker
				$sHelpFileName = $bSmHelp == true ? "S_".$sHelpFile : "";
				break;
	
			case CLIENT_PMSC:										// PMSC
				$sHelpFileName = $bPmscHelp == true ? "P_".$sHelpFile : "";
				break;
	
			default:												// MRQ
				$sHelpFileName = $bMrqHelp == true ? "M_".$sHelpFile : "";
				break;
		} // switch

		echo "<input type='button' value='Help' class='menu_help' onclick=\"window.open('help/". $sHelpFileName .".pdf');\">\n";
	}

	echo "</td>\n";
	HtmlTrClose();													// TR Schliessen

	if (!empty($sTitle) && $sTitle != "Menue")
	{
		HtmlTrOpen();												// TR Oeffnen
		echo "<td class=ohne_rahmen height=40 valign=bottom>\n";
		echo "<span class='title' id=title>&nbsp;&nbsp;". $sTitle ."</span>\n";
		echo "</td>\n";
		HtmlTrClose();												// TR Schliessen
	}

	if ($sMsg != "")
	{
		HtmlTrOpen();												// TR Oeffnen
		echo "<td class=ohne_rahmen height=40px valign=bottom>\n";
		echo "<span class=error id=error> ". $sMsg ." </span>\n";
		echo "</td>\n";
		HtmlTrClose();												// TR Schliessen
	}
} // OwnHtmlBody()


//---------------------------------------------------------------------------
//- Name		:	InsertNewToDoEntry										-
//- Descript	:	HTML Maske + Felder zu einfuegen eines neuen ToDo		-
//-						Eintrags aufbauen									-
//- Args		:	(int) $nProjektId	- Projekt ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.01.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function InsertNewToDoEntry($sOriginalFile, $nMenuID, $nProjektId)
{
	$nMaxColspan = 4;												// Max Tabellenspalten

	HTMLSpaceline("", $nMaxColspan, 1, 30);							// Abstandshalter
	HtmlSubTableStart($nMaxColspan);								// Neue Tabelle
	$aToDoKategorien = GetToDoKategorien($nProjektId);				// Kategorien aus DB holen
	DebugArray($aToDoKategorien, "Todo - ". __FUNCTION__ ." - ". __LINE__ ." - aToDoKategorien", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	MakeDropdownBox("ToDoKat", $aToDoKategorien, "ID", "Kategorie", 1, false, "", "");
	echo "	<td style='width:75%'> <textarea name='todotext' id='todotext' cols='100' rows='5' wrap='soft'></textarea> </td>\n";
	HtmlMakeInputField("save",   "button", "button_small", "Save",   false, "width:45px;", "", "onclick=\"showHTML(); showDesign(); SaveTodo('0');\"");
	HtmlMakeInputField("Cancel", "button", "button", "Cancel", false, "width:55px;", "", "onclick=\"return Perform('". $sOriginalFile ."', '". $nMenuID ."', 'Cancel', '". $nProjektId ."');\"");
	StartEditor();
	HtmlSubTableEnd();												// Neue Tabelle Ende
	HTMLSpaceline("", $nMaxColspan, 1, 30);							// Abstandshalter
} // InsertNewTodoEntry()


//---------------------------------------------------------------------------
//- Name		:	EditToDoEntry											-
//- Descript	:	HTML Maske + Felder zu einfuegen eines neuen ToDo		-
//-						Eintrags aufbauen									-
//- Args		:	(int)	$nProjektId		- Projekt ID					-
//-					(int)	$nDsnr			- Datensatznummer				-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.01.2018 - B. Fischer									-
//- change		:															-
//-						- Der alte Text wird in einer schreibgeschuetzten	-
//-							box ueber den neuen Text angezeigt.				-
//-							Somit historie von neuen Text getrennt			-
//---------------------------------------------------------------------------

function EditToDoEntry($nProjektId, $nDsnr)
{
	$nDefIdx 	 = 1;												// Defaultindex
	$nMaxColspan = 4;												// Max Tabellenspalten

	HTMLSpaceline("", $nMaxColspan, 1, 30);							// Abstandshalter
	HtmlSubTableStart($nMaxColspan);								// Neue Tabelle
	$aToDoKategorien = GetToDoKategorien($nProjektId);				// Kategorien aus DB holen
	DebugArray($aToDoKategorien, "Todo - ". __FUNCTION__ ." - ". __LINE__ ." - aToDoKategorien", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	$aToDoData = GetToDoData($nProjektId, $nDsnr);					// ToDo Daten aus DB lesen
	DebugArray($aToDoData, "Todo - ". __FUNCTION__ ." - ". __LINE__ ." - aToDoData", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	echo "<tr>\n";
	MakeDropdownBox("ToDoKat", $aToDoKategorien, "ID", "Kategorie", $aToDoData[$nDefIdx]['KatId'], false, "", "");
	echo "	<td style='width:75%'> <textarea id='todotext' name='todotext' cols='100' rows='5' wrap='soft'>".$aToDoData[$nDefIdx]['ToDo']."</textarea> </td>\n";
	
	HtmlMakeInputField("save",   "button", "button_small", "Save",   false, "width:45px;", "", "onclick=\"showHTML(); showDesign(); SaveTodo('". $nDsnr ."');\"");
	HtmlMakeInputField("cancel", "button", "button_small", "Cancel", false, "width:55px;", "", "onclick=\"CancelTodo();\"");
	StartEditor();
	HtmlSubTableEnd();												// Neue Tabelle Ende
	HTMLSpaceline("", $nMaxColspan, 1, 30);							// Abstandshalter
} // EditToDoEntry()


//---------------------------------------------------------------------------
//- Name		:	StartEditor												-
//- Descript	:	Startet per JS den whizzywig Editor						-
//- Args		:	keine (void)											-
//- Ret-Values	:	keine (void)											-
//- created		:	10.02.2011 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

function StartEditor()
{
	echo "<script language='JavaScript'> AddEditor(); </script>\n";	
} // StartEditor()


//---------------------------------------------------------------------------
//- Name		:	GetToDoData												-
//- Descript	:	ToDo Daten aus Datenbank lesen							-
//- Args		:	(int)	$nProjektId		- ProjektId						-
//-					(int)	$nDsnr			- Datensatz Nr					-
//- Ret-Values	:	(array) $aToDoData		- ToDo Datenarray				-
//- created		:	 4.01.2018 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

function GetToDoData($nProjektId, $nDsnr = "")
{
//	ProtocN("Todo: nProjektId", $nProjektId, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$nDsnr == "" ? $sWhere = "ErledigtAm IS NULL" : $sWhere = "td.ID = ". $nDsnr ."";

	$sSql = "	SELECT		td.ID 
							, td.Kategorie										AS	KatId
							, tdk.Kategorie										AS	Kategorie
							, td.ToDoText										AS	ToDo
							, DATE_FORMAT(td.DatumErfasst, '%d.%m.%Y')			AS	ErfasstAm
							, td.UserIDErfasst									AS	ErfasstVon
							, DATE_FORMAT(td.DatumLetzteAenderung, '%d.%m.%Y')	AS	LetzteAenderung
							, DATE_FORMAT(DatumErfasst, '%Y%m%d')				AS	ErfasstSortable
							, td.UserIDLetzteAenderung							AS	GeaendertVon

				FROM		ToDo												AS	td 
				LEFT JOIN	ToDoKat												AS	tdk		ON tdk.ID = td.Kategorie 
				WHERE		". $sWhere ." 
							AND td.ProjektID = ". $nProjektId ."
				ORDER BY	tdk.Kategorie, ErfasstSortable DESC
			;";
	//ProtocN("Todo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aToDoData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aToDoData;
} // GetToDoData()


		//---------------------------------------------------------------------------
		//- Name		:	GetOldToDoText											-
		//- Descript	:	Alten ToDo Text aus Datenbank lesen						-
		//- Args		:	(int)    $nDsnr		- Datensatznummer					-
		//- Ret-Values	:	(string) $sOldText	- Alten ToDo Text					-
		//- created		:	 7.02.2011 - B. Fischer									-
		//- change		:	 														-
		//---------------------------------------------------------------------------
		
		function GetOldToDoText($nDsnr)
		{
			$sOldText = "";
			$sSql = "SELECT ToDoText FROM ToDo WHERE ID=". $nDsnr .";";
			$db = new db();
			$dummy = $db->GetSqlValue($sSql, $sOldText);
			unset($db);
		
			return $sOldText;
		} // GetOldToDoText()


//---------------------------------------------------------------------------
//- Name		:	GetToDoKategorien										-
//- Descript	:	ToDo Kategorien aus Datenbank lesen						-
//- Args		:	(int)	$nProjektId			- Projekt ID				-
//- Ret-Values	:	(array) $aToDoKategorien	- Kategorien Array			-
//- created		:	 4.01.2018 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

function GetToDoKategorien($nProjektId)
{
	$sSql = "	SELECT		* 
				FROM		ToDoKat		AS tdk 
				WHERE		ProjektID = ". $nProjektId ."
							AND Aktiv = 1
				ORDER BY	Kategorie
				;";
	ProtocN("Todo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			 = new db();
	$aToDoKategorien = $db->GetDBAssoc($sSql);
	unset($db);
	
	return $aToDoKategorien; 
} // GetToDoKategorien()


//---------------------------------------------------------------------------
//- Name		:	GetToDoProjekte											-
//- Descript	:	ToDo Projekte aus Datenbank lesen						-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array)	$aProjekte		- Projekte Array				-
//- created		:	 4.01.2018 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

function GetToDoProjekte()
{
	$sSql = "	SELECT		* 
				FROM		ToDoProjekte	AS tdp 
				ORDER BY	Projekte
				;";
	//ProtocN("Todo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aProjekte	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aProjekte;
} // GetToDoProjekte()


//---------------------------------------------------------------------------
//- Name		:	GetToDoHistory											-
//- Descript	:	History ToDo Daten aus DB lesen							-
//- Args		:	(int)	$nProjektId		- Projekt ID					-
//- Ret-Values	:	(array) $aHistory		- History Daten					-
//- created		:	 4.01.2018 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

function GetToDoHistory($nProjektId)
{
	$sSql = "	SELECT 		t.ID
							, tdk.Kategorie
							, ToDoText
							, u.UserName
							, DATE_FORMAT(DatumErfasst, '%d.%m.%Y') 				AS	Erfasst
							, DATE_FORMAT(DatumErfasst, '%Y%m%d') 					AS	ErfasstSortable
							, DATE_FORMAT(ErledigtAm, '%d.%m.%Y') 					AS	Erledigt
							, u2.UserName 											AS	ErledigtVon
				FROM 		ToDo 													AS	t
				LEFT JOIN 	lov_user 												AS	u	ON u.User_ID 	= t.UserIDErfasst
				LEFT JOIN 	lov_user 												AS	u2	ON u2.User_ID 	= t.ErledigtVon
				LEFT JOIN 	ToDoKat 												AS	tdk	ON tdk.ID 		= t.Kategorie
				WHERE 		t.ProjektID = ". $nProjektId ."
							AND ErledigtAm IS NOT NULL
				ORDER BY 	t.Kategorie, ErfasstSortable DESC
		;";
	//ProtocN("Todo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aHistory	= $db->GetDBAssoc($sSql);
	unset($db);
	return $aHistory;
} // GetToDoHistory()


		//---------------------------------------------------------------------------
		//- Name		:	DeleteToDoEntry											-
		//- Descript	:	ToDo Eintrag in der DB deaktivieren 					-
		//- Args		:	(int) 	 $nDsnr		- Datensatznummer					-
		//-					(string) $sTable	- Tabellenname						-
		//- Ret-Values	:	keine (void)											-
		//- created		:	31.01.2011 - B. Fischer									-
		//- change		:	 														-
		//---------------------------------------------------------------------------
		
		function DeleteToDoEntry($nDsnr, $sTable)
		{
			$sSql = "	UPDATE 	". $sTable ." 
						SET 	ErledigtAm = CURRENT_TIMESTAMP,
								ErledigtVon = '". $_SESSION['UID'] ."'
						WHERE 	ID=". $nDsnr ."
					;";
			ProtocN("Todo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		//	$aDbResult 	= MSSqlExecute($sSql);
		} // DeleteToDoEntry()


//---------------------------------------------------------------------------
//- Name		:	SaveToDoEntry											-
//- Descript	:	ToDo Eintrag in der DB speichern	 					-
//- Args		:	(int) 	 $nDsnr			- Datensatznummer				-
//-					(array)  $aPostData		- POST Daten					-
//-					(string) $sTable		- Tabellenname					-
//- Ret-Values	:	keine (void)											-
//- created		:	 1.02.2011 - B. Fischer									-
//- change		:	 7.02.2011 - B. Fischer									-
//-						- Datum / Uhrzeit vor neuen Text schreiben			-
//-						- Alten Text unveraendert vor den neuen copieren	-
//-					10.02.2011 - B. Fischer									-
//-						- Durch Umstellung auf den whizzywig Editor 		-
//-							kann 'todotext' nicht mehr mit SecureInput()	-
//-							sondern muss mit htmlentities() bearbeitet werden-
//---------------------------------------------------------------------------

function SaveToDoEntry($nDsnr, $aPostData, $sTable)
{
	global $bSqlExecAUS;
	$sMsg = "";														// Messagestring
	$sSql = "";

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
		DebugArray($aPostData, "Todo - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

//---
//- Postdaten gesichert aus HTML uebernehmen
//---
	$sOldToDoText = "";
	$nKategorie		= SecureInput($aPostData['ToDoKat']);
	$nProjekt		= SecureInput($aPostData['p']);
	$sToDoText		= htmlentities(stripslashes($aPostData['todotext']), ENT_NOQUOTES);	// strip_tags(stripslashes($sPostVar))
	$sSaveText		= "";

	if ($sToDoText == "")
		return;

	$sSaveText   = $sToDoText;

	if ($nDsnr == 0)
	{
		$sSql = "	INSERT INTO ". $sTable ." 
							(	
								ProjektID,
								Kategorie,
								ToDoText,
								DatumErfasst,
								UserIDErfasst
							) 
					VALUES 	(	
								'". $nProjekt ."',
								'". $nKategorie ."',
								'". $sSaveText ."', 
								CURRENT_TIMESTAMP,
								'". $_SESSION['UID'] ."'
							);
				";
	}
	else
	{
		$sSql = "	UPDATE 	". $sTable ." 
					SET		ProjektID				= '". $nProjekt ."',
							Kategorie				= '". $nKategorie ."',
							ToDoText				= '". $sSaveText ."',
							DatumLetzteAenderung	= CURRENT_TIMESTAMP,
							UserIDLetzteAenderung	= '". $_SESSION['UID'] ."'
					WHERE 	ID=". $nDsnr ."
				;";
	}

	if ($bSqlExecAUS == false) 										// Speichern aktiviert ?
	{
		if ($sSql != "")
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			unset($db);

			if ($aDbResult == false)						// Query fehler
			{
				ProtocN("Todo: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
				$sMsg = "Todo: Problems occurred when saving<br>";
			}
		}
	}
	else
		ProtocN("Todo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // SaveToDoEntry()


//---------------------------------------------------------------------------
//- Name		:	KonvertText												-
//- Descript	:	Konvertieren des ToDo Textes 							-
//-						- Zeilenumbrueche ausfuehren						-
//-						- Bemerkungstext andersfarbig.						-
//- Args		:	(string) $sText		- zu konvertierender Text			-
//-					(bool)	 $bFlag		- Konvertierungsrichtung			-
//- Ret-Values	:	(string) $sText		- konvertierter Text				-
//- created		:	 1.02.2011 - B. Fischer									-
//- change		:	 7.02.2011 - B. Fischer									-
//-						- bFlag zugefuegt									-
//---------------------------------------------------------------------------

function KonvertText($sText, $bFlag = false)
{
//	$sText = nl2br($sText);

	if ($bFlag == false)
	{
		$sText = str_replace("\n", "<br>", $sText);
		$sText = str_replace('#ANMKA#', '<span class="todoHinweis">-', $sText);
		$sText = str_replace('#ANMKE#', '</span>', $sText);
		$sText = str_replace('#ANMERL#', '<span class="todoErledigt">-ERLEDIGT</span>', $sText);
	}
	else
	{
		$sText = str_replace("<br>", "\n", $sText);
		$sText = str_replace('#ANMKA#', '-', $sText);
		$sText = str_replace('#ANMKE#', '', $sText);
		$sText = str_replace('#ANMERL#', '-ERLEDIGT', $sText);
	}

	return $sText; 
} // KonvertText()



?>