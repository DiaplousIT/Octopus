<?php

//---------------------------------------------------------------------------
//- Name	: 	transist.php												-
//- Descript:	Aufbau der HTML Page Transits Erfassung						-
//- created	:	 6.04.2011 - B. Fischer										-
//- change	:	23.11.2011 - B. Fischer										-
//-					- Berechtigungsverwaltung eingebunden, hierfuer			-
//-						$aBerechtigung, $nMenuID, $nBerID  zugefuegt		-
//-					- DisplayRows()				geaendert					-
//-					- OwnHtmlBody()				geaendert					-
//-					- OwnHtmlTabHeader()		geaendert					-
//-				 2.10.2013 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				20.10.2014 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-																			-
//-				14.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
DisplayRows();
SaveMe();
DeleteMe();
OwnHtmlBody();
OwnHtmlTabHeader();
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
$nUID			= $_SESSION['UID'];									// User ID
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "transits";										// Name HTML Funktion
$sHelpFile		= "transits";										// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET["mode"];									// Modus uebernehmen
$nDsnr			= $_GET["key"];										// Datensatznummer
$sLogTable		= "Transits";										// Logfile Tabelle
$sTitle			= "Transits";										// Tabellentitel
$aColumnheader	= ["Region", "Vessel", "Date", "Start", "Destination", "Days", "Distance", "Avg. Speed", "finished"];
$aDbFields		= ["region", "vessel", "ddate", "start", "destination", "days", "distance", "speed", "finished"];
$sDbOrder		= "ORDER BY ";										// DB Sortierfolge
$bReadOnly		= true;												// Default nur Tabelle anzeigen
$nSeite			= 0;												// Seitenzahl
$nMaxRows 		= 20;												// Max Anzahl Zeile pro Seite
$nAnzahl		= 0;												// Anzahl Datensaetze aus DB
$nReceiveID		= 0;
$nReederID		= isset($_GET["u"]) && $_GET["u"] != '' ? $_GET["u"] : 0;
$sBodyFunction	= "";
$aUserData		= GetUserDetailsByUserId($nUID);
$bReederFix		= false;											// Reeder ist hier fest vorgegeben true/false

//DebugArray($aUserData);


if (isset($aUserData[1]['role']) && $aUserData[1]['role'] != CLIENT_REEDER)		// nur MRQ und Reeder duerfen hier rein
	die("Not authorized to use!!");


if (isset($aUserData[1]['fk_company']) && $aUserData[1]['fk_company'] != '')	// ein Reeder darf hier nur seine eigenen Daten sehen 
{
	$nReederID = $aUserData[1]['fk_company'];
	$bReederFix = true;
} 

global $sBgColor;

//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- HTML Ueberparameter auswerten
//---
$sOrder = isset($_GET['orderby']) && $_GET['orderby'] != "" ? $_GET['orderby'] : '';
$sOrder = str_replace('ddate', 'date', (string) $sOrder); // Datum richtig sortieren!
isset($_GET['orderby']) && $_GET['orderby'] != "" ? $sDbOrder .= $sOrder : $sDbOrder = "";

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

if ($sMode == "edit")												// Edit aktiviert?
	$bReadOnly = false;												// Felder freigeben

if ($sMode == "save")												// Save Modus?
{
	$nReceiveID = SaveMe($_POST, $nReederID, $nDsnr, $aDbFields, $sLogTable);	// Aenderungen speichern
	$nDsnr = 0;
}

if ($sMode == "PMSC")												// Rechungsprotokoll-Details anzeigen
{
	if ($sBgColor2 != "")
		$sBodyFunction =  "<BODY style='background:linear-gradient(". $sBgColor .", ". $sBgColor2 .") no-repeat; background-size: 100% auto; min-height: 100%;' onload=\"window.open('SelectPMSC.php?B=". $nMenuID ."&amp;u=".$nReederID."&key=".$nDsnr."')\">\n";
	else
		$sBodyFunction =  "<BODY style='background-color:". $sBgColor .";' onload=\"window.open('SelectPMSC.php?B=". $nMenuID ."&amp;u=".$nReederID."&key=".$nDsnr."')\">\n";
	$nDsnr = 0;
}

if ($sMode == "delete") 
{
	$sMsg = DeleteMe($nDsnr);
	$nDsnr = 0;
}


//---
//- JavaScript
//---
$sJs =  "


			function funUnload_Me(wert, pname) 
			{
				document.cc.action='Menu.php';
				document.cc.submit();
			} // funUnload_Me()


			function transits_doit(mode, key, menu)
			{
				if (mode == 'delete') 
				{
					if (!confirm('You really want to delete this?') == true)
						return;
				}

				document.cc.action=\"". $sOriginalFile ."?B=". $nMenuID ."&u=".$nReederID."&mode=\"+mode+\"&key=\"+key+\"&m=\"+menu;
				document.cc.submit();
			} // transits_doit()


			function funOrder_Transits(s_spalte, sFilter, menu)
	 		{
	 			document.cc.action='". $sOriginalFile ."?B=". $nMenuID ."&u=".$nReederID."&mo&amp;e=order&orderby='+s_spalte+'&filter='+sFilter+'&m='+menu+'';
	 			document.cc.submit();
	 		} // funOrder_Transits()

		";


//---
//- DB Vars
//---
$sSql = "	SELECT		t.*
						, DATE_FORMAT(date, '%d.%m.%Y')	AS ddate 
						la.Name 						AS region, 
						lvn.name 						AS vessel
			FROM 		transits						AS t
			LEFT JOIN 	lov_areas 						AS la	ON la.ID = t.fk_region 
			LEFT JOIN 	lov_vessel_name 				AS lvn	ON lvn.VesselID = t.fk_vessel 
			WHERE fk_reeder = ". $nReederID ." 
			" .$sDbOrder . "
		;";
//ProtocN("transits: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
$db  		= new db();
$aDbData	= $db->GetDBAssoc($sSql);
unset($db);
$nAnzahl 	= sizeof($aDbData);


//---
//- HTML Start Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle);	// HTML Header aufbauen (lib)
OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, $nDsnr, $_GET['m'], $nReceiveID, $nReederID, $sBodyFunction);	// HTML Body mit Buttons erzeugen (lib)

if ($nReederID == 0 || $nReederID == '') 
{
	SelectReeder($nMenuID, $nReederID, $sOriginalFile);
	echo "<tr><td>\n";
	OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, $sMode, $bReadOnly); // nur zur Zierde auch den Tabellenkopf anzeigen
} 
else 
{

	if ($bReederFix || $sMode == "insert" || $sMode == "edit")	
		DisplayReeder($nReederID);
	else
		SelectReeder($nMenuID, $nReederID, $sOriginalFile);

	echo "<tr><td>\n";
	OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, $sMode, $bReadOnly);

	if ($sMode == "insert")											// Neuen Satz einfuegen
	{
		RegionSelection(0, '', 'fk_region');
		VesselSelection(0, '', 'fk_vessel');
		$sJS= " onchange=\"return funCheckDate(this, 'Date');\" ";
		echo "<TD> <input style='width:80px;' type='text' name='dateNew'			id='dateNew'  			value=''	".$sJS.">				 </TD>\n";
		echo "<TD> <input style='width:200px;' type='text' name='startNew'			id='startNew'  			value=''>				 </TD>\n";
		echo "<TD> <input style='width:200px;' type='text' name='destinationNew'	id='destinationNew'   	value=''>				 </TD>\n";
		echo "<TD> <input style='width:80px;' type='text' name='daysNew'			id='daysNew'  			value=''>				 </TD>\n";
		echo "<TD> <input style='width:80px;' type='text' name='distanceNew'		id='distanceNew'  		value=''>				 </TD>\n";
		echo "<TD> <input style='width:80px;' type='text' name='speedNew'		 	id='speedNew'  			value=''>				 </TD>\n";
		echo "<TD> &nbsp; </TD>\n"; // finished nie bei NEW
		echo "<TD> <a href='javascript:transits_doit(\"save\",\"". $nId ."\",\"". $_GET['m'] ."\");'>save</a></TD>\n";
		echo "<TD> <a href='". $sOriginalFile ."?B=". $nMenuID ."&amp;mode=cancel&amp;u=".$nReederID."&amp;m=". $_GET['m'] ."'>cancel</a></TD>\n";
		$nDsnr = -1; 												// Kennzeichen fuer DisplayRows dass es sich um ein INSERT handelt
	}


//---
//- Transits Eigener Daten-/Tabellenbereich
//---
	DisplayRows($aBerechtigung, $nBerID, $nMenuID, $aDbData, $aDbFields, $aColumnheader, $bReadOnly, $nReederID, $nDsnr, $position, $nSeite, $nAnzahl, $nMaxRows, $nReceiveID);
}


//---
//- HTML End Bereich erzeugen
//---
HtmlTabHeaderFoot();
HtmlBodyFoot();												// Body Ende
HtmlFoot();													// HTML Seitenende (lib)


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

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "ID":
					$sStyle2 	= "width:30px;";
					$nShowArt	= 0;
					break;

				case "fk_reeder":
					$sStyle2 	= "width:30px;";
					$bReadOnly == true ? $nShowArt = 0 : $nShowArt = 1;
					break;

				case "region":
					$sStyle2 	= "width:200px;";
					$bReadOnly == true ? $bDropdown = false : $bDropdown = true;
					$bReadOnly == true ? $nShowArt = 0 : $nShowArt = 1;
					break;

				case "vessel":
					$sStyle2 	= "width:200px;";
					$bReadOnly == true ? $bDropdown = false : $bDropdown = true;
					$bReadOnly == true ? $nShowArt = 0 : $nShowArt = 1;
					break;

				case "ddate":
					$sStyle2 = "text-align:right;";
					$sJS= " onchange=\"return funCheckDate(this, '". $aColumnheader[$nKey] ."');\" ";

					if ($sPosition != "guest")
						$bReadOnly == true ? $nShowArt = 0 : $nShowArt = 1;

					break;

				case "start":
				case "destination":
					$sStyle2 	= "width:200px;white-space:nowrap;";
					$bReadOnly == true ? $nShowArt = 0 : $nShowArt = 1;
					break;

				case 'finished':
					$sStyle2 	= "width:40px;white-space:nowrap;";
					$bReadOnly == true ? $nShowArt = 0 : $nShowArt = 1;
					break;

				default:
					$sStyle2 	= "width:80px;white-space:nowrap;";
					$bReadOnly == true ? $nShowArt = 0 : $nShowArt = 1;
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

					case 'vessel':
						VesselSelection($aDbEntry['fk_vessel'], $sStyle, "fk_vessel");
						break;

					case 'finished':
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
					case 'finished':
						if ($sText == '1') 
							echo "<TD ". $sStyle ." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";
						else
							echo "<TD ". $sStyle .">&nbsp;</TD>";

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
			{
				echo "<TD class='width_button_bordero'><a href='". $sOriginalFile ."?B=". $nMenuID ."&amp;mode=edit&amp;u=".$nReederID."&amp;key=". $nId ."&amp;Seite=". $nSeite ."&amp;m=". $_GET['m'] ."'>edit</a></TD>\n";
				echo "<TD class='width_80px'><a href='". $sOriginalFile ."?B=". $nMenuID ."&amp;mode=PMSC&amp;u=".$nReederID."&amp;key=". $nId ."&amp;Seite=". $nSeite ."&amp;m=". $_GET['m'] ."'>Select PMSC</a></TD>\n";
				echo "<TD class='width_button_bordero'><a href='". $sOriginalFile ."?B=". $nMenuID ."&amp;mode=delete&amp;u=".$nReederID."&amp;key=". $nId ."&amp;Seite=". $nSeite ."&amp;m=". $_GET['m'] ."'>delete</a></TD>\n";
			} 
			else 
				echo "<TD ". $sStyle ." colspan='3'>&nbsp;</TD>\n";
		}
		else
		{
			if ($nDsnr == $nId)
			{
				echo "<TD class='width_button_bordero'><a href='javascript:transits_doit(\"save\",\"". $nId ."\",\"". $_GET['m'] ."\");'>save</a></TD>\n";
				echo "<TD class='width_button_bordero'><a href='". $sOriginalFile ."?B=". $nMenuID ."&amp;mode=cancel&amp;u=".$nReederID."&amp;m=". $_GET['m'] ."'>cancel</a></TD>\n";
				echo "<TD class='width_button_bordero'>&nbsp;</TD>\n";
			} 
			else
				echo "<TD ". $sStyle ." colspan='3'>&nbsp;</TD>\n";
		}	

		echo "	</TR>\n";
		$nZeile++;
	} // foreach

	echo "<input type='hidden' name='Seite' id='Seite' value=". $nSeite .">";
	echo "<input type='hidden' name='receiveid' id='receiveid' value=". $nReceiveID .">";
} // DisplayRows()


//---------------------------------------------------------------------------
//- Name		:	RegionSelection											-
//- Descript	:	Ausgabe der Selection (Dropdown) fuer Regions			-
//- Args		:	(int)	  $nRegionID	- Region ID						-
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
	//ProtocN("transits: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aRegions	= $db->GetDBAssoc($sSql);
	unset($db);

	echo "<TD class='width_180px'>\n";
	echo "<SELECT class='width_180px' name='". $sName ."' id='". $sName ."'>\n";
	echo "<OPTION value=0>&nbsp;</OPTION>\n";						// Erstes Feld leer 

	foreach ($aRegions AS $nRegionKey => $aRegion)
	{
		$nRegionID == $aRegion['ID'] ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aRegion['ID'] ."' ". $sSelect ."> ". $aRegion['Name'] ."</OPTION>\n";
	} // foreach

	echo "</select>\n";
	echo "</TD>\n";
} // RegionSelection()


//---------------------------------------------------------------------------
//- Name		:	VesselSelection											-
//- Descript	:	Ausgabe der Selection (Dropdown) fuer Vessels			-
//- Args		:	(int)	  $nVesselID	- Vessel ID						-
//-					(string)  $sStyle		- Layout css format				-
//-					(string)  $sName		- Feldname						-
//- Ret-Values	:	keine (void)											-
//- created		:	15.03.2011 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function VesselSelection($nVesselID, $sStyle, $sName)
{
	$sSql	= 	"	SELECT		*
					FROM		lov_vessel_name
					WHERE		activ = 1
					ORDER BY	Name
				;";	
	//ProtocN("transits: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aVessels	= $db->GetDBAssoc($sSql);
	unset($db);

	echo "<TD class='width_180px'>\n";
	echo "<SELECT class='width_180px' name='". $sName ."' id='". $sName ."'>\n";
	echo "<OPTION value=0>&nbsp;</OPTION>\n";						// Erstes Feld leer 

	foreach ($aVessels AS $nVesselKey => $aVessel)
	{
		$nRegionID == $aVessel['VesselID'] ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aVessel['VesselID'] ."' ". $sSelect ."> ". $aVessel['name'] ."</OPTION>\n";
	} // foreach

	echo "</select>\n";
	echo "</TD>\n";
} // VesselSelection()


//---------------------------------------------------------------------------
//- Name		:	SaveMe													-
//- Descript	:	Im HTML Formular erfasste Daten in DB Speichern			-
//- Args		:	(array)	 $aPostData		- Daten aus Formular (POST)		-
//-					(int)	 $nDsnr			- Datensatznummer				-
//-					(array)  $aDbFields		- DB Feldnamen (tab.namen)		-
//-					(string) $sLogTable		- fuer Stammdatenprotokoll		-
//- Ret-Values	:	(bool) true = ok, false = Datenbankfehler				-
//- created		:	 6.04.2011 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SaveMe($aPostData, $nReederID, $nDsnr, $aDbFields, $sLogTable)
{
	$nId = null;
 global $bSqlExecAUS;
	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");

	$nRegion			= sqlPrepareNumber(SecureInput($aPostData['fk_region']));
	$nVessel			= sqlPrepareNumber(SecureInput($aPostData['fk_vessel']));
	$nFinished			= isset($aPostData['finished']) ? 1 : 0;

	if ($nDsnr <= 0)
	{
		$sDatum 			= sqlPrepareDate(SecureInput($aPostData['dateNew']));
		$sStart				= SecureInput($aPostData['startNew']);
		$sDestination		= SecureInput($aPostData['destinationNew']);
		$sDays 				= sqlPrepareNumber(SecureInput($aPostData['daysNew']));
		$sDistance 			= sqlPrepareNumber(SecureInput($aPostData['distanceNew']));
		$sSpeed 			= sqlPrepareNumber(SecureInput($aPostData['speedNew']));

		$sSql = "INSERT INTO transits 
							(	
								fk_reeder
								, fk_region
								, fk_vessel
								, date
								, start
								, destination
								, days
								, distance
								, speed
								, finished
							) 
					VALUES 	(	
								". $nReederID ." 
								, ". $nRegion ."
								, ". $nVessel ."
								, ". $sDatum ."
								, '". $sStart ."'
								, '". $sDestination ."'
								, ". $sDays ."
								, ". $sDistance ."
								, ". $sSpeed ."
								, ". $nFinished ."
							)
				;";
		//ProtocN("transits: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			$nId		= $db->insert_id();
			unset($db);

			if ($aDbResult == false)
				return 0;
		}

		WriteStProt("Table: ". $sLogTable ." ". $nId ." created");
		return $nId;
	}
	else
	{
		$sDatum 			= sqlPrepareDate(SecureInput($aPostData['ddate']));
		$sStart				= SecureInput($aPostData['start']);
		$sDestination		= SecureInput($aPostData['destination']);
		$sDays 				= sqlPrepareNumber(SecureInput($aPostData['days']));
		$sDistance 			= sqlPrepareNumber(SecureInput($aPostData['distance']));
		$sSpeed 			= sqlPrepareNumber(SecureInput($aPostData['speed']));

		$sSql = "UPDATE 	transits  
					SET 	date 			= ". $sDatum ."
							, fk_region 	= ". $nRegion ."
							, fk_vessel 	= ". $nVessel ."
							, start 		= '". $sStart ."'
							, destination	= '". $sDestination ."'
							, days			= ". $sDays ."
							, distance		= ". $sDistance ."
							, speed			= ". $sSpeed ."
							, finished		= ". $nFinished ."
					WHERE 	ID = ". $nDsnr ."
				;";
		//ProtocN("transits: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			unset($db);

			if ($aDbResult == false)
				return 0;
		}

		WriteStProt("Table: ". $sLogTable ." ". $nDsnr ." changed");
		return 0;
	}
} // SaveMe()


//---------------------------------------------------------------------------
//- Name		:	DeleteMe												-
//- Descript	:	PMSC Eintrag loeschen									-
//- Args		:	(int)	 $nDsnr		- Datensatznummer					-
//- Ret-Values	:	(string) $sRetValue	- Fehlertext oder leer wenn ok		-
//- created		:	  6.04.2011 - B. Fischer								-
//- changes		:															-
//---------------------------------------------------------------------------

function DeleteMe($nDsnr)
{
	global $bSqlExecAUS;
	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");

	$sRetValue = "";
	$aSum = []; 

	if (empty($aSum))
	{
		$sSql = "DELETE FROM transits WHERE ID = ". $nDsnr .";";
		//ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			unset($db);
		}
	}
	else
		$sRetValue = "Transit is in use! Not possible to delete!";

	return $sRetValue;
} // DeleteMe()


//---------------------------------------------------------------------------
//- Name		: 	OwnHtmlBody												-
//- Descript	:	HTML Body erzeugen										-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion.. -
//- 				(string) $sTitle		- HTML Seitentitel				-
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

function OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile = "", $sMsg = "", $sWert = "", $sMenu = "", $nReceiveID, $nReederID, $sBodyFunction = "")
{
	$sBgColor2 = null;
 $nPMSCID = null;
 global $sBgColor;
	global $bMrqHelp;
	global $bPmscHelp;
	global $bSmHelp;
	$nDefIdx = 1;

	$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);			// Userdaten in Array ablegen
	$sRoleID	= $aUserData[$nDefIdx]['role'];						// Role ID merken

	if ($sBodyFunction == "")
	{
		if ($sBgColor2 != "")
			echo "<body style='background:linear-gradient(". $sBgColor .", ". $sBgColor2 .") no-repeat; background-size: 100% auto; min-height: 100%;'>\n";
		else
			echo "<body style='background-color:". $sBgColor .";'>\n";
	}
	else 
		echo $sBodyFunction;

	echo "		<form name='cc' method=post action=". $sOriginalFile .">\n";

	echo "<table class=ohne_rahmen>\n";

	echo "	<TR>\n";
	echo "		<TD class=ohne_rahmen>&nbsp;\n";
	echo "			<input type='button' value='Back' class='button'  onclick=\"return funUnload_Me('". $sMenu ."', '". $nPMSCID ."');\">\n";


	if ($nReederID > 0 && $aBerechtigung[$nBerID]['RW'] == 1)
		if ($sMode != "edit" && $sMode != "insert")
			echo "			<input type='button' value='New' class='button' onclick=\"javascript:transits_doit('insert', 'wonder', '". $sMenu ."');\">\n";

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

	echo "		</TD>\n";
	echo "	</TR>\n";

	echo "	<TR>\n";
	echo "		<TD class='ohne_rahmen' height='40' valign='bottom'>\n";
	echo "			<span class='title text_schatten' id='title'>&nbsp;&nbsp;". $sTitle ."</span>\n";
	echo "		</TD>\n";
	echo "	</TR>\n";
	echo "	<TR>\n";
	if ($sMsg != "")
	{
		echo "		<TD class='ohne_rahmen' height='40px' valign='bottom'>\n";
		echo "			<span class='error' id='error'> ". $sMsg ." </span>\n";
		echo "		</TD>\n";
	}
	echo "	</TR>\n";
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
//- created		:	  6.04.2011 - B. Fischer								-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//---------------------------------------------------------------------------

function OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, $sMode, $bReadOnly = false, $sFilter = "", $bExport = false)
{
	$bExport == true ? $nBorder = 1 : $nBorder = 0;
	$sMode == "insert" ? $bReadOnly = false : '';
	echo "<table class='table' style='margin-top:10px' border=". $nBorder .">\n";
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
		if ($sMode != 'insert' && $sMode != 'edit') 
		{
	 		echo "<div  align='right' style='border-top-style:solid;border-top-width:1px;border-top-color:Gainsboro;'>".
				 "<a href='javascript:funOrder_Transits(\"". $sFn ."\", \"". $sFilter ."\", \"". $_GET['m'] ."\")'><img src='images/pfeil_oben.gif' border=0></a>".
				 "&nbsp;<a href='javascript:funOrder_Transits(\"". $sFn ." DESC\", \"". $sFilter ."\", \"". $_GET['m'] ."\")'><img src='images/pfeil_unten.gif' border=0></a>".
				 "</div>";
		}
 		echo "</TH>\n";
 	} // foreach


//---
//- Tabellenverlaengerung fuer z.B. Buttons 
//---
	echo "	<TH class='tabheader' style='vertical-align: top;'>&nbsp;</TH>\n";
	echo "	<TH class='tabheader' style='vertical-align: top;'>&nbsp;</TH>\n";
	echo "	<TH class='tabheader' style='vertical-align: top;'>&nbsp;</TH>\n";

	echo "	</TR></thead>\n";
} // OwnHtmlTabHeader()


//---------------------------------------------------------------------------
//- Name		:	SelectReeder											-
//- Descript	:	HTML Selectionsbox (DropDown) Reeder					-
//- Args		:	(int) 	 $nMenuID		- Menue ID						-
//-					(int) 	 $nUserID		- User ID						-
//-					(string) $sOriginalFile	- Dieser Filename hier			-
//- Ret-Values	:	keine (void)											-
//- created		:	31.08.2010 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SelectReeder($nMenuID, $nReederID, $sOriginalFile)
{
	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)

	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		role = '" . CLIENT_REEDER . "'
								AND deleted IS NULL
								AND activated IS NOT NULL
					ORDER BY	Name
				;";	
	//ProtocN("transits: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aDatas	= $db->GetDBAssoc($sSql);
	unset($db);

	echo "<TR><TD class='norm_text ohne_rahmen'> Select ship manager:\n";
	echo "<SELECT class='width_180px' name='reeder' id='reeder' onChange=\"self.location='". $sOriginalFile ."?B=". $nMenuID ."&amp;u=' + this.options[this.selectedIndex].value; return true;\">\n";
	echo "<OPTION value=''>&nbsp;</OPTION>\n";
	foreach ($aDatas AS $aData)
	{
		if ($nReederID == $aData['ID'])
			$sSelect = " selected";
		else
			$sSelect = "";

		echo "<OPTION value='". $aData['ID'] ."' ". $sSelect ."> ". $aData['Name'] ."</OPTION>\n";
	} // foreach
	echo "</select>\n";
	echo "</TD></TR>\n";

	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)
} // SelectReeder()


function DisplayReeder($nReederID)
{
	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)

	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		role = '" . CLIENT_REEDER . "' 
					AND 		ID = ". $nReederID ."
				;";	
	//ProtocN("transits: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aData	= $db->GetDBAssoc($sSql);
	unset($db);

	echo "<tr>";
	echo "<TD class='text_bold ohne_rahmen'> Current ship manager:\n";
	echo $aData[1]['Name'];
	echo "</TD>";
	echo "</tr>\n";

	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)
} // DisplayReeder()


?>