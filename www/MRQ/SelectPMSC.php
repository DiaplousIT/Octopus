<?php

//---------------------------------------------------------------------------
//- Name	: 	SelectPMSC.php												-
//- Descript:																-
//- created	:	 6.04.2011 - A. Bruckardt									-
//- change	:	 2.10.2013 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				20.10.2014 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-																			-
//-				13.01.2015 - B. Fischer										-
//-					- SOURCE BEAUTIFY										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
DisplayRows();
RegionSelection();
OwnHtmlBody();
OwnHtmlTabHeader();
DisplayRegion()
*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen

//ShowGET();
//ShowPOST();

$bSqlExecAUS = false;												// speichern der Datensaetze

//---
//- Vars belegen
//---
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "points";											// Name HTML Funktion
$sHelpFile		= "points";											// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET["mode"];									// Modus uebernehmen
$nTransitID		= $_GET["key"];										// Datensatznummer
$sTable			= "PMSC_points";									// DB Tabellenname
$sTitle			= "Select PMSC";									// Tabellentitel
$aColumnheader	= ["Region", "Port/Point", "PMSC", "Minimum Teamsize on hand", "ready to operate"];
$aDbFields		= ["region", "port", "PMSC", "MinTeamSize", "ready"];
$sDbOrder		= "ORDER BY ";
$bReadOnly		= true;												// Default nur Tabelle anzeigen
$nSeite			= 0;												// Seitenzahl
$nMaxRows 		= 20;												// Max Anzahl Zeile pro Seite
$nAnzahl		= 0;												// Anzahl Datensaetze aus DB
$nReceiveID		= 0;
$bGast 			= false;
$nReederID		= isset($_GET["u"]) && $_GET["u"] != '' ? $_GET["u"] : 0;

//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");

strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "GUEST" ? $gast = true: $gast = false;


//---
//- HTML Ueberparameter auswerten
//---
$sOrder = isset($_GET['orderby']) && $_GET['orderby'] != "" ? $_GET['orderby'] : '';
$sOrder = str_replace('ddate', 'date', (string) $sOrder); // Datum richtig sortieren!
isset($_GET['orderby']) && $_GET['orderby'] != "" ? $sDbOrder .= $sOrder : $sDbOrder .= "port";

if (isset($_GET['Seite']) && $_GET['Seite'] != "")
	$nSeite = $_GET['Seite'];
else
{
	isset($_POST['Seite']) && $_POST['Seite'] != "" ? $nSeite = SecureInput($_POST['Seite']) : $nSeite = 0;

	if ($sMode == "next")
		$nSeite++;

	if ($sMode == "previous")
		$nSeite--;
}

//---
//- JavaScript
//---
$sJs =  "


			function funUnload_Me(wert, pname) 
			{
				window.close();
			} // funUnload_Me()


			function points_doit(mode, key, menu)
			{
				if (mode == 'select') 
				{
					alert('Sorry, this function ist not yet implemented.');
					return;
				}

				if (mode == 'delete') 
				{
					if (!confirm('You really want to delete this?') == true)
						return;
				}

				document.cc.action=\"". $sOriginalFile ."?B=". $nMenuID ."&u=". $nReederID ."&key=". $nTransitID ."&mode=\"+mode+\"&key=\"+key+\"&m=\"+menu;
				document.cc.submit();
			} // points_doit()


			function funOrder_Points(s_spalte, sFilter, menu)
	 		{
	 			document.cc.action='". $sOriginalFile ."?B=". $nMenuID ."&u=". $nReederID ."&key=". $nTransitID ."&mode=order&orderby='+s_spalte+'&filter='+sFilter+'&m='+menu+'';
	 			document.cc.submit();
	 		}  // funOrder_Points()

		";


//---
//- DB Vars
//---
$sSql			= "SELECT * FROM transits WHERE ID = ". $nTransitID .";";
$db  		= new db();
$aTransit	= $db->GetDBAssoc($sSql);
unset($db);

$nRegionID	= $aTransit[1]['fk_region'];

if (!is_numeric($nRegionID)) 
	$nRegionID = 0;

$sSql			= " SELECT 		PMSC_points.*, 
								la.Name 			AS region, 
								ls.Name 			AS PMSC 
					FROM 		". $sTable ."
					LEFT JOIN 	lov_areas 			AS	la	ON la.ID = PMSC_points.fk_region 
					LEFT JOIN 	lov_clients 		AS	lc	ON lc.role = '".CLIENT_PMSC."' AND lc.ID = PMSC_points.fk_pmsc 
					WHERE 		fk_region = ". $nRegionID . " 
								AND lc.deleted IS NULL
								AND lc.activated IS NOT NULL
							" .$sDbOrder . "
				;";
//ProtocN("SelectPMSC: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
$db  		= new db();
$aDbData	= $db->GetDBAssoc($sSql);
unset($db);
$nAnzahl 	= sizeof($aDbData);


//---
//- HTML Start Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);		// HTML Header aufbauen (lib)
OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $bGast, $sMode, $sOriginalFile, $sHelpFile, $sMsg, $nDsnr, $_GET['m'], $nReceiveID, $nReederID);	// HTML Body mit Buttons erzeugen (lib)

echo "<tr><td>\n";
OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, $sMode, $bReadOnly);


//---
//- Eigener Daten-/Tabellenbereich
//---
DisplayRows($aBerechtigung, $nBerID, $nMenuID, $aDbData, $aDbFields, $aColumnheader, $bReadOnly, $nReederID, $nDsnr, $position, $nSeite, $nAnzahl, $nMaxRows, $nReceiveID);


//---
//- HTML End Bereich erzeugen
//---
HtmlTabHeaderFoot();
HtmlBodyFoot($sName);												// Body Ende
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	DisplayRows												-
//- Descript	:	HTML Tabelle fuer PMSC Verwaltung erzeugen				-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(array)	 $aOrigDbData	- Assoziat. Array aus DB Daten	-
//-					(array)  $aDbFields		- DB Feldnamen (tab.namen)		-
//-					(array)  $aColumnheader - Tabellenbezeichnungen			-
//-					(bool)	 $bReadOnly		- Datenfelder nur lesen / edit	-
//-					(int)	 $nDsnr			- Datensatznummer fuer Edit		-
//-					(string) $sPosition		- Position fuer Rechte			-
//-					(int)	 $nSeite		- Seitenzahl (blaettern)		-
//-					(int)	 $nAnzahl		- Ges Anzahl Datensaetze		-
//-					(int)	 $nMaxRows		- Max Anzahl Zeilen anzeigen	-
//-					(int)	 $nReceiveID	- PMSC ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.4.2011 - B. Fischer									-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//---------------------------------------------------------------------------

function DisplayRows($aBerechtigung, $nBerID, $nMenuID, $aOrigDbData, $aDbFields, $aColumnheader, $bReadOnly, $nReederID, $nDsnr, $sPosition, $nSeite, $nAnzahl, $nMaxRows, $nReceiveID)
{
	$sOriginalFile  = basename(__FILE__);
	$nZeile 		= 0;
	$nOffset 		= 0;

	strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "GUEST" ? $bGast = true: $bGast = false;

	$aDbData = $aOrigDbData;	
	foreach($aDbData as $nDbKey => $aDbEntry)
	{
		echo "	<TR>\n";

		foreach ($aDbFields as $nKey => $sFn)
		{
			$nId		= $aDbEntry['ID'];							// Bnr ID
			$sType 		= "text";									// default Textfeld
			$sText		= "";										// Ausgabetext
			$sStyle2 	= "";										// Style
			$sOption 	= "";										// Option
			$nShowArt	= 0;										// 0 = Anzeige, 1 = Inputfield
			$sJS		= "";
			$bDropdown	= false;

			if ($nZeile % 2 == 0)
				$sStyleFirst = "'";
			else 
				$sStyleFirst = "'background-color:Gainsboro;";

			$sText = $aDbEntry[$sFn];		
			$nShowArt = $bReadOnly ? 0 : 1;

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "ID":
					$sStyle2 	= "width:30px;";
					$nShowArt	= 0;
					break;

				case "fk_pmsc":
					$sStyle2 	= "width:30px;";
					break;

				case "PMSC":
				case "region":
					$sStyle2 	= "width:200px;";
					$bDropdown = $bReadOnly ? false : true;
					break;

				case "AuditRate":
					$sStyle2 	= "width:30px;text-align:right;";
					$sOption 	= " maxlength='3'";
					break;

				case "AuditedTransits":
					$sStyle2 	= "width:40px;white-space:nowrap;";
					break;

				case "port":
					$sStyle2 	= "width:200px;white-space:nowrap;";
					break;

				case 'MinTeamSize':
					$sStyle2 	= "width:30px;text-align:right;";
					$sOption 	= " maxlength='3'";
					break;

				case 'ready':
				case 'boarding':
				case 'dropoff':
					$sStyle2 	= "width:40px;white-space:nowrap;";
					break;

				default:
					$sStyle2 	= "width:80px;white-space:nowrap;";
					break;
			} // switch

			$sStyle = "style=". $sStyleFirst . $sStyle2 ."'";

			if ($nShowArt != 0 && $nDsnr == $nId)	
			{
				switch ($sFn)
				{
					case 'region':
						RegionSelection($aDbEntry['fk_region'], $sStyle, "fk_region");
						break;

					case 'ready':
					case 'boarding':
					case 'dropoff':
					case 'AuditedTransits':
						$sChk = $sText == "1" ? ' checked' : '';
						echo "<TD align=center> <INPUT type=checkbox name='". $sFn ."' id='". $sFn ."' value='". $sText ."' ". $sChk ."> </TD>\n";
						break;

					default:						
						echo "<TD><input type=text ". $sStyle ." name='". $sFn ."' value='". $sText ."' ". $sOption ." ".$sJS."></TD>\n";
						break;
				} // switch $sFn
			} 
			else 
			{
				switch ($sFn) 
				{
					case 'ready':
						if ($sText == '1') 
							echo "<TD ". $sStyle ." align=center><img src=\"images/GruenerPunkt16.png\" border=0></TD>\n";
						else 
							echo "<TD ". $sStyle ." align=center><img src=\"images/RoterPunkt16.png\" border=0></TD>\n";
						break;

					case 'boarding':
					case 'dropoff':
					case 'AuditedTransits':
						if ($sText == '1') 
							echo "<TD ". $sStyle ." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";
						else 
							echo "<TD ". $sStyle ." align=center><img src=\"images/nok.jpg\" border=0></TD>\n";
						break;

					default:						
						echo "<TD ". $sStyle .">". $sText ."</TD>\n";
						break;
				} // switch $sFn
			}
		} // foreach

		if ($bReadOnly == true)
		{
			if ($aBerechtigung[$nBerID]['RW'] == 1 && $nDsnr == 0)
				echo "<TD class='width_button_bordero'><a href='javascript:points_doit(\"select\",\"". $nId ."\",\"". $_GET['m'] ."\");'>select</a></TD>\n";
			else 
				echo "<TD ". $sStyle .">&nbsp;</TD>\n";
		}
		else
		{
			if ($nDsnr == $nId)
			{
				echo "<TD class='width_button_bordero'><a href='javascript:points_doit(\"save\",\"". $nId ."\",\"". $_GET['m'] ."\");'>save</a></TD>\n";
				echo "<TD class='width_button_bordero'><a href='". $sOriginalFile ."?B=". $nMenuID ."&mode=cancel&u=".$nReederID."&m=". $_GET['m'] ."'>cancel</a></TD>\n";
			}
		}	

		echo "	</TR>\n";
		$nZeile++;
	} // foreach

	echo "<input type='hidden' name='Seite' id='Seite' value=". $nSeite .">";
	echo "<input type='hidden' name='receiveid' id='receiveid' value=". $nReceiveID .">";
} // DisplayRows()


//---------------------------------------------------------------------------
//- Name		:	RegionSelection										-
//- Descript	:	Ausgabe der Selection (Dropdown) fuer Surveyors			-
//- Args		:	(int)	  $nRegionID	- Company ID					-
//-					(string)  $sStyle		- Layout css format				-
//-					(string)  $sName		- Feldname						-
//- Ret-Values	:	keine (void)											-
//- created		:	15.03.2011 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function RegionSelection($nRegionID, $sStyle, $sName)
{
	$sSql	= 	"	SELECT		*
					FROM		lov_areas
					WHERE		deleted IS NULL
					ORDER BY	sort, Name
				;";	
	//ProtocN("SelectPMSC: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aRegions	= $db->GetDBAssoc($sSql);
	unset($db);

	echo "<TD class='width_180px'>\n";
	echo "<SELECT class='width_180px' name='". $sName ."' id='". $sName ."'>\n";
	echo "<OPTION value=0> </OPTION>\n";							// Erstes Feld leer 

	foreach ($aRegions AS $nRegionKey => $aRegion)
	{
		$nRegionID == $aRegion['ID'] ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aRegion['ID'] ."' ". $sSelect ."> ". $aRegion['Name'] ."</OPTION>\n";
	}

	echo "</select>\n";
	echo "</TD>\n";
} // RegionSelection()



//---------------------------------------------------------------------------
//- Name		: 	OwnHtmlBody												-
//- Descript	:	HTML Body erzeugen										-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion.. -
//- 				(string) $sTitle		- HTML Seitentitel				-
//-					(bool) 	 $bGast			- Als Gast eingeloggt?			-
//-					(bool) 	 $sMode			- Bearbeitungsmodus				-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(string) $sHelpFile		- Hilfetext Dateiname			-
//-					(string) $sMsg			- Message (optional)			-
//-         	    (string) $sBodyFunction - Funktion, wird mit BODY aufger-
//-					(string) $nWert			- Wert fuer JS Funktion			-
//-					(int)	 $nReceiveID	- Neue ID aus Insert in DB		-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.04.2011 - B. Fischer									-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//-					 2.10.2013 - B. Fischer									-
//-						- Separate Helpfiles je Role 						-
//-					20.10.2014 - B. Fischer									-
//-						- $bMrqHelp, $bPmscHelp, $bSmHelp zugefuegt			-
//---------------------------------------------------------------------------

function OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $bGast, $sMode, $sOriginalFile, $sHelpFile = "", $sMsg = "", $sWert = "", $sMenu = "", $nReceiveID, $nReederID)
{
	global $sBgColor;
	global $sBgColor2;
	global $bMrqHelp;
	global $bPmscHelp;
	global $bSmHelp;
	$nDefIdx = 1;

	$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);			// Userdaten in Array ablegen
	$sRoleID	= $aUserData[$nDefIdx]['role'];						// Role ID merken

	if ($sBgColor2 != "")
		echo "<body style='background:linear-gradient(". $sBgColor .", ". $sBgColor2 .") no-repeat; background-size: 100% auto; min-height: 100%;'>\n";
	else 
		echo "<body style='background-color:". $sBgColor .";'>\n";

	echo "<form name='cc' method=post action=". $sOriginalFile .">\n";

	echo "<TABLE class=ohne_rahmen>\n";

	echo "<TR>\n";
	echo "<TD class=ohne_rahmen>&nbsp;\n";
	echo "<input type='button' value='Close' class='button'  onclick=\"return funUnload_Me('". $sMenu ."', '". $nReederID ."');\">\n";

	if ($sHelpFile != "")
	{
		$sHelpFileName = match ($sRoleID) {
      CLIENT_REEDER, CLIENT_BROKER => $bSmHelp == true ? "S_".$sHelpFile : "",
      CLIENT_PMSC => $bPmscHelp == true ? "P_".$sHelpFile : "",
      default => $bMrqHelp == true ? "M_".$sHelpFile : "",
  }; // switch

		if ($sHelpFileName != "")
			echo "<input type='button' value='Help' class='menu_help' onclick=\"window.open('help/". $sHelpFileName .".pdf');\">\n";
	}

	echo "</TD>\n";
	echo "</TR>\n";

	echo "<TR>\n";
	echo "<TD class='ohne_rahmen' height='40' valign='bottom'>\n";
	echo "<span class='title text_schatten' id='title'>&nbsp;&nbsp;". $sTitle ."</span>\n";
	echo "</TD>\n";
	echo "</TR>\n";
	echo "<TR>\n";

	if ($sMsg != "")
	{
		echo "<TD class='ohne_rahmen' height='40px' valign='bottom'>\n";
		echo "<span class='error' id='error'> ". $sMsg ." </span>\n";
		echo "</TD>\n";
	}

	echo "</TR>\n";
} // OwnHtmlBody()


//---------------------------------------------------------------------------
//- Name		:	OwnHtmlTabHeader										-
//- Descript	:	Tabellen Header fuer HTML Page erzeugen					-
//-					bzw. Spaltenueberschriften erzeugen.					-
//-																			-
//-				ACHTUNG. Aufgrund der vielen speziellen Besonderheiten		-
//-							kann nicht auf die LIB Funktion zurueck-		-
//-							gegriffen werden, sondern gibt es hier die 		-
//-							eigene Version									-
//-																			- 
//- Args		:	(string) $sName			- Name der HTML Page/Funktion...-
//- 				(array)  $aColumnheader	- Spaltenueberschriften			-
//-					(array)	 $aDbFields		- Datenbankfelder				-
//-					(bool)	 $bRealOnly		- Nur Anzeige					-
//-					(string) $sFilter		- Filterwert fuer evtl. sort	-
//-					(bool)	 $bExport		- File Format					-
//- Ret-Values	:	keine (void)											-
//- created		:	  6.04.2011 - B. Fischer									-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//---------------------------------------------------------------------------

function OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, $sFilter = "", $bExport = false)
{
	$bExport == true ? $nBorder = 1 : $nBorder = 0;
	echo "<TABLE class='table' style='margin-top:10px' border=". $nBorder .">\n";
 	echo "	<thead ><TR>\n";


//---
//- Tabellenspalten (Ueberschriften) ausgeben
//---
 	foreach ($aColumnheader as $nKey => $sHeader) 
 	{
 		switch ($aDbFields[$nKey])
 		{
 			default:
 				$sFn = $aDbFields[$nKey];
 				break;
 		} // switch

		echo "<TH class='tabheader' style='vertical-align:top;text-align:left;'>". $sHeader ."";
 		echo "<div  align='right' style='border-top-style:solid;border-top-width:1px;border-top-color:Gainsboro;'>".
				 "<a href='javascript:funOrder_Points(\"". $sFn ."\", \"". $sFilter ."\", \"". $_GET['m'] ."\")'><img src='images/pfeil_oben.gif' border=0></a>".
				 "&nbsp;<a href='javascript:funOrder_Points(\"". $sFn ." DESC\", \"". $sFilter ."\", \"". $_GET['m'] ."\")'><img src='images/pfeil_unten.gif' border=0></a>".
				 "</div>";
 		echo "</TH>\n";
 	} // foreach


//---
//- Tabellenverlaengerung fuer z.B. Buttons 
//---
	echo "	<TH class='tabheader' style='vertical-align: top;'>&nbsp;</TH>\n";
	echo "	</TR></thead>\n";
} // OwnHtmlTabHeader()


//---------------------------------------------------------------------------
//- Name		:	DisplayRegion											-
//- Descript	:	Ausgabe der Region 										-
//- Args		:	(int)	  $nRegionID	- Company ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	15.03.2011 - 											-
//- change		:															-
//---------------------------------------------------------------------------

function DisplayRegion($nRegionID)
{
	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)

	$sSql	= 	"	SELECT		*
					FROM		lov_Regions
					WHERE		ID = ". $nRegionID ."
				;";	
	//ProtocN("SelectPMSC: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aRegion	= $db->GetDBAssoc($sSql);
	unset($db);

	echo "<TD class='text_bold ohne_rahmen'> Current Region:\n";
	echo $aRegion[1]['Name'];
	echo "<input type='hidden' id='RegionLat' value='". $aRegion[1]['Lat'] ."'>";
	echo "<input type='hidden' id='RegionLng' value='". $aRegion[1]['Lng'] ."'>";
	echo "<input type='hidden' id='RegionZoom' value='". $aRegion[1]['Zoom'] ."'>";
	echo "</TD>\n";

	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)
} // DisplayRegion()

?>