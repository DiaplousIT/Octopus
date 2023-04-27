<?php

//---------------------------------------------------------------------------
//- Name	: 	PMSC_points.php												-
//- Descript:	Aufbau der HTML Page PMSC point Erfassung					-
//- created	:	?? - B. Fischer												-
//- change	:	17.12.2011 - B. Fischer										-
//-					- Costs in Tabelle in Additional Costs umbenannt		-
//-					- DisplayRows()		geaendert							-
//-				 2.10.2013 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				 8.10.2013 - B. Fischer										-
//-					- SOURCE BEAUTIFY										-
//-					- Remarks aus dropoffs und nicht mehr aus 				-
//-							PMSC_Points lesen								-
//-					- DisplayRows()				geaendert					-
//-				12.11.2013 - B. Fischer										-
//-					- GMT wird nicht mehr benoetigt. Auskommentiert			-
//-					- DisplayRows()				geaendert					-
//-					- SaveMe()					geaendert					-
//-				17.12.2013 - B. Fischer										-
//-					- cost aus Tabelle entfernt								-
//-				25.03.2014 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				11.04.2014 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				 6.06.2014 - B. Fischer										-
//-					- Titel geaendert										-
//-				28.07.2014 - B. Fischer										-
//-					- activ in die Tabelle eingebunden						-
//-					- $nDelete zugefuegt									-
//-					- SaveMe()					geaendert					-
//-					- DeleteMe()				geaendert					-
//-					- JS:perform() geaendert - nDelete zugefuegt			-
//-					- JS:SubmitBoarding() geaendert - nDelete zugefuegt		-
//-				 3.09.2014 - B. Fischer										-
//-					- DisplayRows()				geaendert					-
//-				10.09.2014 - B. Fischer										-
//-					- Ready to operate aus Tabelle entfernt					-
//-					- DisplayRows()				geaendert					-
//-				20.10.2014 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-																			-
//- 			12.01.2015 - B. Fischer										-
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

// ShowGET();
// ShowPOST();

$bSqlExecAUS = false;												// speichern der Datensaetze


//---
//- Vars belegen
//---
$nUID				= $_SESSION['UID'];								// User ID
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "points";										// Name HTML Funktion
$sHelpFile			= "points";										// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sMode 				= $_GET["mode"];								// Modus uebernehmen
$nId1				= $_GET["k1"];									// Datensatznummer
$nId2				= $_GET["k2"];									// Datensatznummer
$sTable				= "PMSC_points";								// DB Tabellenname
$sLogTable			= "PMSC_points";								// Logfile Tabelle
$sTitle				= "Boarding Points";							// Tabellentitel
$aColumnheader		= ["Region", "PMSC", "Boarding Point", "Drop off Point", "Audited Transits", "Audited Transits offered", "active"];
$aDbFields			= ["region", "PMSC", "port", "dropoff", "AuditRate", "AuditedTransits", "activ"];
$aMandatory			= ["region", "PMSC", "port", 'dropoff'];

$sDbOrder			= "ORDER BY ";
$bReadOnly			= true;											// Default nur Tabelle anzeigen
$nSeite				= 0;											// Seitenzahl
$nMaxRows 			= 20;											// Max Anzahl Zeile pro Seite
$nAnzahl			= 0;											// Anzahl Datensaetze aus DB
$nReceiveID			= 0;
$nPmscID			= isset($_GET["u"]) && $_GET["u"] != '' ? $_GET["u"] : 0;
$nRegionID			= isset($_GET["r"]) && $_GET["r"] != '' ? $_GET["r"] : 0;

$aUserData		= GetUserDetailsByUserId($nUID);
$bPmscFix		= false;											// PMSC ist hier fest vorgegeben true/false
$bGruppieren	= true;


if (isset($aUserData[1]['role']) && $aUserData[1]['role'] != CLIENT_PMSC)	// nur MRQ und PMSC duerfen hier rein
	die("Not authorized to use!!");


if (isset($aUserData[1]['fk_company']) && $aUserData[1]['fk_company'] != '') 	// ein PMSC darf hier nur seine eigenen Daten sehen
{
	$nPmscID = $aUserData[1]['fk_company'];
	$bPmscFix = true;
} 


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['nDelete']) && $_GET['nDelete'] != "" ? $nDelete = SecureInput($_GET['nDelete'])	: $nDelete = 0;

$sOrder = isset($_GET['orderby']) && $_GET['orderby'] != "" ? $_GET['orderby'] : 'Region, PMSC, Port, Dropoff';
$sOrder != "" ? $sDbOrder .= $sOrder : $sDbOrder = "";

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
 	$nReceiveID = SaveMe($_POST, $nRegionID, $nPmscID, $nId1, $aDbFields, $sLogTable, $sMsg);	// Aenderungen speichern
	$nId1 = $nId2 = 0;
}

if ($sMode == "delete") 
{
	$sMsg = DeleteMe($nId1);
	$nId1 = $nId2 = 0;
}

if ($sMode == "plus") 
{
	$nId2 = CopyMe($nId1);
//	$nId1 = $nId2 = 0;
	$sMode = 'edit';
	$bReadOnly = false;												// Felder freigeben
}

if ($sMode == "cancel") 
{
	ClearDropoffs($nId1, $nId2);
	$nId1 = $nId2 = 0;
}


//---
//- JavaScript
//---
$sJs =  "

			function SubmitBoarding(mode, k1, k2, menu, nDelete) 
			{
				document.cc.action='". $sOriginalFile ."?B=". $nMenuID ."&u=". $nPmscID ."&r=". $nRegionID ."&mode='+mode+'&k1='+k1+'&k2='+k2+'&menu='+menu+'&nDelete='+nDelete+'';
				document.cc.submit();
			} // SubmitBoarding


			function funUnload_Me(wert, pname) 
			{
				document.cc.action='Menu.php';
				document.cc.submit();
			} // funUnload_Me()


			function GetDefaultRegionId() 
			{
				return ". $nRegionID .";
			} // GetDefaultRegionId()


			function GetDefaultPmscId() 
			{
				return ". $nPmscID .";
			} // GetDefaultPmscId()


			function funOrder_Points(s_spalte, sFilter, menu)
		 	{
		 		document.cc.action='". $sOriginalFile ."?B=". $nMenuID ."&u=". $nPmscID ."&r=". $nRegionID ."&mode=order&orderby='+s_spalte+'&filter='+sFilter+'&m='+menu+'';
		 		document.cc.submit();
		 	}  // funOrder_Points()


		 	function doSelectPMS(obj) 
		 	{
				 var idx=obj.selectedIndex;
				 var selected=obj.options[idx].value;
				 var o = document.getElementById('reading');

				 if (o) 
				 {
				 	o.innerHTML = 'reading data ...';
				 }
				 self.location='". $sOriginalFile ."?B=". $nMenuID ."&r=". $nRegionID ."&u=' + selected; 
		  	} // doSelectPMS()


		 	function doSelectRegion(obj) 
		 	{
				var idx=obj.selectedIndex;
				var selected=obj.options[idx].value;
				var o = document.getElementById('reading');

				if (o) 
				{
				 	o.innerHTML = 'reading data ...';
				 }
				 self.location='". $sOriginalFile ."?B=". $nMenuID ."&u=". $nPmscID ."&r=' + selected; 
		  	} // doSelectRegion()

		";


//---
//- DB Vars
//---
$sDbFilter		= '';

if ($sMode == 'edit' && $nId1 > 0) 
{
	$sDbFilter	.= " pp.ID = ". $nId1;
	$bGruppieren = false;
} 
else 
{
	if ($nPmscID > 0) 
	{
		$sDbFilter	.= " fk_pmsc = ". $nPmscID;
	}

	if ($nRegionID > 0) 
	{
		if ($sDbFilter != '') 
		{
			$sDbFilter .= ' AND';
		}

		$sDbFilter	.= " fk_region = ". $nRegionID;
	}
}


// die 'geloeschten' Daten sind per DATETIME nur als geloescht markiert, daher ...
if ($sDbFilter != '') 
{
	$sDbFilter .= ' AND';
}

$sDbFilter	.=	" 	pp.deleted IS NULL 
					AND lc.deleted IS NULL 
				 	AND lc.activated IS NOT NULL 
				";

$sSql	= " 	SELECT		pp.ID
							, pp.fk_pmsc
							, pp.fk_region
							, pp.port
							, pp.GMT_Offset				AS	GMT1
							, lc.Name					AS	PMSC
							, la.Name					AS	region
							, do.ID						AS	dropoff_ID
							, do.Name					AS	dropoff
							, do.GMT_Offset				AS	GMT2
							, do.AuditRate
							, do.AuditedTransits		AS	AuditedTransits
							, do.cost					AS	cost
							, do.ready
							, do.MinTeamSize 
							, do.Remarks				AS	Remarks
							, do.deleted				AS	activ

				FROM		PMSC_points					AS	pp
				LEFT JOIN	lov_clients					AS	lc	ON lc.role			= 'C' AND lc.ID = pp.fk_pmsc 
				LEFT JOIN	lov_areas					AS	la	ON la.ID			= pp.fk_region 
				LEFT JOIN	dropoffs					AS	do	ON do.fk_boarding	= pp.ID 
			";

if ($sDbFilter != '') 
{
	$sSql .= ' WHERE ' . $sDbFilter;
}
$sSql .= ' ' . $sDbOrder;
$sSql .= ';';
$db  	 = new db();
$aDbData = $db->GetDBAssoc($sSql);
unset($db);
$nAnzahl = sizeof($aDbData);


//---
//- HTML Start Bereich erzeugen
//---
$sTitle .= ": ".ReadPMSC($nPmscID);
HtmlHeader($sName, $sOriginalFile, $sTitle);	// HTML Header aufbauen (lib)
OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, $nId1, $_GET['m'] ?? '0', $sBodyJSFileName, $nReceiveID, $nPmscID);	// HTML Body mit Buttons erzeugen (lib)

// Filter
echo "<TR><TD class='ohne_rahmen'><TABLE class='filter'><TR>\n";

if ($sMode == "insert" || $sMode == "edit")	
{
	DisplayRegion($nRegionID);
	DisplayPMSC($nPmscID);
} 
else 
{
	SelectRegion($nMenuID, $nRegionID, $nPmscID);
	if ($bPmscFix) 
		DisplayPMSC($nPmscID);
	else 
		SelectPMSC($nMenuID, $nPmscID, $nRegionID);
	echo "<TD id='reading' class='ohne_rahmen info'>&nbsp;</TD>\n";
}

echo "</TABLE></TD></TR></TABLE>\n";

OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, $aMandatory, $sMode, $bReadOnly);

if ($sMode == "insert")												// Neuen Satz einfuegen
{
	if ($nRegionID > 0) 
		echo "<TD>" . ReadRegion($nRegionID) .  "</TD>\n";
	else 
		RegionSelection($nRegionID, '', 'fk_region');

	if ($nPmscID > 0) 
		echo "<TD>" . ReadPMSC($nPmscID) .  "</TD>\n";
	else 
		PmscSelection($nPmscID, '', 'fk_pmsc');

	echo "<TD> <input style='width:180px;' type='text' name='port'				id='port'  			value=''>				 </TD>\n";
	echo "<TD> <input style='width:180px;' type='text' name='dropoff'			id='dropoff'  			value=''>				 </TD>\n";
	$sChk = ' checked';
	echo "<TD> <input style='width:30px;text-align:right;'  type='text' name='AuditRate' 	 id='AuditRate' 		value='' maxlength='3'> </TD>\n";
	echo "<TD align=center> <INPUT type=checkbox 	name='AuditedTransits' id='AuditedTransits' value=''></TD>\n";
	echo "<TD align=center> <INPUT type=checkbox 	name='activ' id='activ' value=''></TD>\n";
	// Buttons
	$sStyle = '';
	$sM = isset($_GET['m']) && $_GET['m'] != '' ? $_GET['m'] : '0';
	// save
	echo "<TD class='width_button_bordero' ". $sStyle .">\n";
	echo "<input class='button_border' ". $sStyle ." type='button' value='save' name='save' onclick=\"javascript:perform('save', $nId1, $nId2, '$sM');\">\n";
	echo "</TD>\n";
	// cancel
	echo "<TD class='width_button_bordero' ". $sStyle .">\n";
	echo "<input class='button_border' ". $sStyle ." type='button' value='cancel' name='cancel' onclick=\"javascript:perform('cancel', $nId1, $nId2,'$sM');\">\n";
	echo "</TD>\n";
	// checking data
	echo "<TD class='info' id='checking'>&nbsp;</TD>\n";
	$nId2 = -1;
}

//---
//- Transits Eigener Daten-/Tabellenbereich
//---
DisplayRows($aBerechtigung, $nBerID, $nMenuID, $aDbData, $aDbFields, $aColumnheader, $bReadOnly, $nPmscID, $nRegionID, $nId1, $nId2, $position, $nSeite, $nAnzahl);


//---
//- HTML End Bereich erzeugen
//---
OwnHtmlTabHeaderFoot($sMode, $nSeite, $nReceiveID);
OwnHtmlBodyFoot($sName);											// Body Ende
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
//- created		:	 ?? - A. Bruckardt										-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//-					17.12.2012 - B. Fischer									-
//-						- Button Remarks zugefuegt							-
//-					 8.10.2013 - B. Fischer									-
//-						- Remarks werden nun in dropoffs und nicht mehr 	-
//-								in PMSC_Points verwaltet					-
//-					12.11.2013 - B. Fischer									-
//-						- GMT wird nicht mehr benoetigt. Auskommentiert		-
//-					 3.09.2014 - B. Fischer									-
//-						- Deaktivierter Eintrag setzt auch Ready to Operate	-
//-							auf Rot											-
//-					10.09.2014 - B. Fischer									-
//-						- Aktiv / Deaktiv Anzeige mit gruenen + roten		-
//-							Grafikpunkten statt Checkbox					- 
//---------------------------------------------------------------------------

function DisplayRows($aBerechtigung, $nBerID, $nMenuID, $aOrigDbData, $aDbFields, $aColumnheader, $bReadOnly, $nPmscID, $nRegionId, $nDsnr1, $nDsnr2, $sPosition, $nSeite, $nAnzahl, $nMaxRows, $nReceiveID, $bGruppieren)
{
	$sOriginalFile  = basename(__FILE__);
	$nZeile 		= 0;
	$nGroup			= 0; 											// die Zeilen werden gruppenweise angeordnet und markiert
	$nOffset 		= 0;
	$nBoardingID	= 0;

	$bDropoffOnly = $_GET['mode'] == 'plus';	
	$aDbData = $aOrigDbData;

	foreach($aDbData as $nDbKey => $aDbEntry)
	{
		echo "	<TR>\n";
		$nId1		= $aDbEntry['ID'];								// Bnr ID
		$nId2 		= isset($aDbEntry['dropoff_ID']) && is_numeric($aDbEntry['dropoff_ID']) ? $aDbEntry['dropoff_ID'] : 0;
		$bGroupHead = false;

		if ($bGruppieren)											// Gruppen zaehlen 
		{
			if ($aDbEntry['ID'] != $nBoardingID) 
			{
				$nBoardingID = $aDbEntry['ID'];
				$nGroup++;
				$bGroupHead = true; 								// nur der erste Eintrag eines Boarding Points soll angezeigt werden
			}
		} 
		else 														// wenn nicht gruppiert werden soll, dann wird jede Zeile komplett ausgef�llt
		{ 
			$bGroupHead = true; 									// nur der erste Eintrag eines Boarding Points soll angezeigt werden
		}

		foreach ($aDbFields as $nKey => $sFn)
		{
			$sType 		= "text";									// default Textfeld
			$sText		= "";										// Ausgabetext
			$sStyle2 	= "";										// Style
			$sOption 	= "";										// Option
			$nShowArt	= 0;										// 0 = Anzeige, 1 = Inputfield
			$sJS		= "";

			if ($nGroup % 2 == 0)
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

				case "PMSC":
					$sStyle2 	= "width:130px;";

					if ($nPmscID > 0) 
						$nShowArt = 0;

					break;

				case "region":
					$sStyle2 	= "width:200px;";

					if ($nRegionId > 0)
						$nShowArt = 0;

					break;

				case "port":
				case "dropoff":
				case "cost":
					$sStyle2 	= "width:180px;white-space:nowrap;";
					break;

				case 'MinTeamSize':
					$sStyle2 	= "width:30px;text-align:right;";
					$sOption 	= " maxlength='3'";
					break;

				case 'ready':
					$sStyle2 	= "width:40px;white-space:nowrap;";
					break;

				case "AuditRate":
					$sStyle2 	= "width:30px;text-align:right;";
					$sOption 	= " maxlength='3'";
					break;

				case "AuditedTransits":
					$sStyle2 	= "width:40px;white-space:nowrap;";
					break;

				case "activ":
					break;

				default:
					$sStyle2 	= "width:80px;white-space:nowrap;";
					break;
			} // switch

			$sStyle = "style=". $sStyleFirst . $sStyle2 ."'";

			switch ($sFn) 
			{
				case 'region':
				case 'PMSC':
				case 'port':
					if ($bDropoffOnly)
						$nShowArt = 0;

					break;
			} // switch $sFn

			if ($nShowArt != 0 && $nDsnr1 == $nId1 && $nDsnr2 == $nId2)	
			{
				switch ($sFn) 
				{
					case "region":
						RegionSelection($aDbEntry['fk_region'], $sStyle, "fk_region");
						break;

					case "PMSC":
						PMSCSelection($aDbEntry['fk_pmsc'], $sStyle, "fk_pmsc");
						break;

					case "ready":
						$sChk = $sText == "1" ? ' checked' : '';
						echo "<TD align=center> <INPUT type=checkbox name='". $sFn ."' id='". $sFn ."' value='". $sText ."' ". $sChk ."> </TD>\n";
						break;

					case "AuditedTransits":
						$sChk = $sText == "1" ? ' checked' : '';
						echo "<TD align=center> <INPUT type=checkbox name='". $sFn ."' id='". $sFn ."' value='". $sText ."' ". $sChk ."> </TD>\n";
						break;

					case "activ":
						$sChk = $sText == "" ? ' checked' : '';
						echo "<TD align=center> <INPUT type=checkbox name='". $sFn ."' id='". $sFn ."' value='". $sText ."' ". $sChk ."> </TD>\n";
						break;

					case "dropoff":						
						echo "<TD><input type=text ". $sStyle ." id='". $sFn ."' name='". $sFn ."' value='". $sText ."' ". $sOption ." ".$sJS.">";
						echo "<input type='hidden' name='dropoff_ID' id='dropoff_ID' value=". $nId2 .">";
						echo "</TD>\n";
						break;

					default:						
						echo "<TD><input type=text ". $sStyle ." id='". $sFn ."' name='". $sFn ."' value='". $sText ."' ". $sOption ." ".$sJS."></TD>\n";
						break;
				} // switch $sFn
			} 
			else 
			{
				switch ($sFn) 
				{
					case 'region':
					case 'PMSC':
					case 'port':
						if (!$bGroupHead) 
						{
							$sFn = 'blind';
							$sText = '';
						}
						break;
				} // switch $sFn

				switch ($sFn) 
				{
					case "ready":
						if (($sText == '1') &&						// Ready to operate
							($aDbEntry['activ'] == ""))				// UND Aktiv
							echo "<TD ". $sStyle ." align=center><img src=\"images/GruenerPunkt16.png\" border=0></TD>\n";
						else										// Not ready oder inaktiv
							echo "<TD ". $sStyle ." align=center><img src=\"images/RoterPunkt16.png\" border=0></TD>\n";

						break;

					case "AuditedTransits":
						if ($sText == '1') 
							echo "<TD ". $sStyle ." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";
						else
							echo "<TD ". $sStyle ." align=center><img src=\"images/nok.jpg\" border=0></TD>\n";
						break;

					case "activ":
						if ($sText == '')
							echo "<TD ". $sStyle ." align=center><img src=\"images/GruenerPunkt16.png\" border=0></TD>\n";
						else										// Not ready oder inaktiv
							echo "<TD ". $sStyle ." align=center><img src=\"images/RoterPunkt16.png\" border=0></TD>\n";
						break;

					default:						
						echo "<TD ". $sStyle .">". $sText ."</TD>\n";
						break;
				} // switch $sFn
			}
		} // foreach

		$sStyle = "style=". $sStyleFirst . "'";
		$sM = isset($_GET['m']) && $_GET['m'] != '' ? $_GET['m'] : '0';

		if ($bReadOnly == true)
		{
			if ($aBerechtigung[$nBerID]['RW'] == 1 && ($nDsnr1 + $nDsnr2) == 0)
			{
				// edit
				echo "<TD class='width_button_bordero' ". $sStyle .">\n";
				echo "<input class='button_border' ". $sStyle ." type='button' value='edit' name='edit' onclick=\"javascript:perform('edit', $nId1, $nId2, '$sM');\">\n";
				echo "</TD>\n";

				// + drop off
				echo "<TD class='width_button_bordero' ". $sStyle .">\n";
				echo "<input class='button_border' ". $sStyle ." type='button' value='+drop off' name='plus' onclick=\"javascript:perform('plus', $nId1, $nId2, '$sM');\">\n";
				echo "</TD>\n";

				// delete
				$sButtonText = $aDbEntry['activ'] == "" ? "deactivate" : "activate"; 
				$nDelete 	 = $aDbEntry['activ'] == "" ? 1 : 0; 
				echo "<TD class='width_button_bordero' ". $sStyle .">\n";
				echo "<input class='button_border' ". $sStyle ." type='button' value='". $sButtonText ."' name='delete' onclick=\"javascript:perform('delete', $nId1, $nId2, '$sM', $nDelete);\">\n";
				echo "</TD>\n";

				echo "<TD class='width_button_bordero' ". $sStyle .">\n";
				$sRemarkText = ltrim($aDbEntry['Remarks']);
				$sRemarkText != "" ? $sRemarkStyle = "style=background-color:#00FF00;" : $sRemarkStyle = "";
				echo "<input class='button_border' ". $sRemarkStyle ."  type='button' value='remark' name='remark' onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sRemarkText)) ."');\" onmouseout='UnTip();' onclick=\"javascript:Go2Remark('". $nMenuID ."', '". $nId2 ."');\">\n";
				echo "</TD>\n";
			} 
			else 
			{
				echo "<TD ". $sStyle ." colspan='3'>&nbsp;</TD>\n";
			}
		}
		else
		{
			if ($nDsnr1 == $nId1 && $nDsnr2 == $nId2)
			{
				// save
				echo "<TD class='width_button_bordero' ". $sStyle .">\n";
				echo "<input class='button_border' ". $sStyle ." type='button' value='save' name='save' onclick=\"javascript:perform('save', $nId1, $nId2, '$sM');\">\n";
				echo "</TD>\n";
				// cancel
				echo "<TD class='width_button_bordero' ". $sStyle .">\n";
				echo "<input class='button_border' ". $sStyle ." type='button' value='cancel' name='cancel' onclick=\"javascript:perform('cancel', $nId1, $nId2, '$sM');\">\n";
				echo "</TD>\n";
				// checking data
				echo "<TD ". $sStyle ." class='info' id='checking'>&nbsp;</TD>\n";
			} 
			else 
			{
				echo "<TD ". $sStyle ." colspan='3'>&nbsp;</TD>\n";
			}
		}	
		echo "	</TR>\n";
		$nZeile++;
	} // foreach
} // DisplayRows()


//---------------------------------------------------------------------------
//- Name		:	RegionSelection											-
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
	//ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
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
//- Name		:	PMSCSelection											-
//- Descript	:	Ausgabe der Selection (Dropdown) fuer PMSC				-
//- Args		:	(int)	  $nPmscID		- PMSC ID						-
//-					(string)  $sStyle		- Layout css format				-
//-					(string)  $sName		- Feldname						-
//- Ret-Values	:	keine (void)											-
//- created		:	15.03.2011 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function PMSCSelection($nPmscID, $sStyle, $sName)
{
	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		role = '" . CLIENT_PMSC . "'
								AND deleted IS NULL
								AND activated IS NOT NULL
					ORDER BY	Name
				;";	
	//ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aPMSCs	= $db->GetDBAssoc($sSql);
	unset($db);

	echo "<TD class='width_180px'>\n";
	echo "<SELECT class='width_180px' name='". $sName ."' id='". $sName ."'>\n";
	echo "<OPTION value=0>&nbsp;</OPTION>\n";						// Erstes Feld leer 

	foreach ($aPMSCs AS $nKey => $aPMSC)
	{
		$nPmscID == $aPMSC['ID'] ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aPMSC['ID'] ."' ". $sSelect ."> ". $aPMSC['Name'] ."</OPTION>\n";
	} // foreach

	echo "</select>\n";
	echo "</TD>\n";
} // PMSCSelection()


//---------------------------------------------------------------------------
//- Name		:	SaveMe													-
//- Descript	:	Im HTML Formular erfasste Daten in DB Speichern			-
//- Args		:	(array)	 $aPostData		- Daten aus Formular (POST)		-
//-					(int)	 $nDsnr			- Datensatznummer				-
//-					(array)  $aDbFields		- DB Feldnamen (tab.namen)		-
//-					(string) $sLogTable		- fuer Stammdatenprotokoll		-
//-					(string) $sMsg			- Fehlertext					-
//- Ret-Values	:	(bool) true = ok, false = Datenbankfehler				-
//- created		:	 6.04.2011 - B. Fischer									-
//- changes		:	12.11.2013 - B. Fischer									-
//-						- GMT wird nicht mehr benoetigt. Auskommentiert		-
//-					28.07.2014 - B. Fischer									-
//-						- $aPostData['activ'] auswerten						-
//---------------------------------------------------------------------------

function SaveMe($aPostData, $nRegionID, $nPmscID, $nDsnr, $aDbFields, $sLogTable, &$sMsg)
{
	global $bSqlExecAUS;
	$sMsg = '';

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData, "aPostData");
	}


//---
//- die Region ist durch den Filter evtl. bereits unveraenderlich vorgegeben
//---
	if (isset($aPostData['fk_region']) && $aPostData['fk_region'] != '')	// hier aber nicht
		$nRegionID = sqlPrepareNumber(SecureInput($aPostData['fk_region']));


//---
//- die PMSC ist durch den Filter evtl. bereits unveraenderlich vorgegeben
//---
	if (isset($aPostData['fk_pmsc']) && $aPostData['fk_pmsc'] != '')		// hier aber nicht
		$nPmscID = sqlPrepareNumber(SecureInput($aPostData['fk_pmsc']));

	$sPort = SecureInput($aPostData['port']);
	$sPort = trim($sPort);
	$nId = 0;
	$db  = new db();

	if ($nPmscID > 0 && $nRegionID > 0) 
	{
		if ($nDsnr <= 0) 
		{
			$sSql = "	INSERT INTO PMSC_points 
										(	
											fk_pmsc
											, fk_region
											, port
										) 
							VALUES 		(	
											". $nPmscID ."
											, ". $nRegionID ."
											, '". $sPort ."'
								)
					;";

			//ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

			if ($bSqlExecAUS == false)
			{
				$aDbResult	= $db->execute($sSql);

				if ($aDbResult == false)
				{
					unset($db);
					ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
					return 0;
				}
			}
			else
				ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

			$nId = $db->insert_id();
			$nDsnr = $nId;
		}
		else
		{
			$sSql = "	UPDATE 	PMSC_points  
						SET 	fk_region 	= ". $nRegionID ."
								, fk_pmsc 	= ". $nPmscID ."
								, port 		= '". $sPort ."'
						WHERE 	ID = ". $nDsnr ."
					;";
			//ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

			if ($bSqlExecAUS == false)
			{
				$aDbResult	= $db->execute($sSql);

				if ($aDbResult == false)
				{
					unset($db);
					ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
					return 0;
				}
			}
			else
				ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		}
	}
	unset($db);


//---
//- jetzt den Dropoff-Point
//---
	$sLogTable = 'dropoffs';

	$nDropoffId				= isset($aPostData['dropoff_ID']) && is_numeric($aPostData['dropoff_ID']) ? SecureInput($aPostData['dropoff_ID']) : 0;
	$sDropoff				= SecureInput($aPostData['dropoff']);
	$sDropoff				= trim($sDropoff);
	$nAuditRate 			= sqlPrepareNumber(SecureInput($aPostData['AuditRate']));
	$nAuditedTransits		= isset($aPostData['AuditedTransits']) ? 1 : 0;
	$sCost					= SecureInput($aPostData['cost']);
	$sCost					= trim($sCost);
	isset($aPostData['activ']) ? $sDeleted   = "NULL" : $sDeleted   = "CURRENT_TIMESTAMP";
	isset($aPostData['activ']) ? $sDeletedBy = "NULL" : $sDeletedBy = $_SESSION['UID'];

	$nReady			= isset($aPostData['ready']) ? 1 : 0;
	$nMinTeamSize	= sqlPrepareNumber(SecureInput($aPostData['MinTeamSize']));	
	$db 			= new db();

	if ($nDropoffId <= 0) 
	{
		$sSql = "	INSERT INTO dropoffs 
									(	
										fk_boarding
										, Name
										, ready
										, MinTeamSize
										, AuditRate
										, AuditedTransits
										, cost
										, deleted
										, deletedBy
									) 
						VALUES 		(	
										$nDsnr
										, '". $sDropoff ."'
										, ". $nReady ."
										, ". $nMinTeamSize ."
										, ". $nAuditRate ."
										, ". $nAuditedTransits ."
										, '". $sCost ."'
										, ". $sDeleted ."
										, ". $sDeletedBy ."
							)
				;";
		//ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$aDbResult	= $db->execute($sSql);

			if ($aDbResult == false)
			{
				unset($db);
				ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
				return 0;
			}
		}
		else
			ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		$nId = $db->insert_id();
		$nDsnr = $nId;
	} 
	else 
	{
		if ($sDropoff != '') 
		{
			$sSql = "	UPDATE 	dropoffs  
						SET 	fk_boarding 		= ". $nDsnr ."
								, Name 				= '". $sDropoff ."'
								, ready				= ". $nReady ."
								, MinTeamSize		= ". $nMinTeamSize ."
								, AuditRate			= ". $nAuditRate ."
								, AuditedTransits	= ". $nAuditedTransits ."
								, cost 				= '". $sCost ."'
								, deleted			= ". $sDeleted ."
								, deletedBy			= ". $sDeletedBy ."
						WHERE 	ID = ". $nDropoffId ."
					;";
		} 
		else 
		{
			$sSql = "DELETE FROM dropoffs WHERE ID = ". $nDropoffId .";";	
		}
		//ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$aDbResult	= $db->execute($sSql);

			if ($aDbResult == false)
			{
				unset($db);
				ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
				return 0;
			}
		}
		else
			ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	}

	unset($db);

	return $nId;
} // SaveMe()


//---------------------------------------------------------------------------
//- Name		:	CopyMe													-
//- Descript	:	PMSC Boarding point kopieren							-
//- Args		:	(int)	 $nDsnr		- Datensatznummer					-
//- Ret-Values	:	(string) $sRetValue	- Fehlertext oder leer wenn ok		-
//- created		:	  6.04.2011 - B. Fischer								-
//- changes		:															-
//---------------------------------------------------------------------------

function CopyMe($nId1)
{
	$nId = null;
 global $bSqlExecAUS;

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");

	$sSql = "	INSERT INTO dropoffs 
						(	fk_boarding
						) 
				VALUES 	(	". $nId1 ." 
						)
			;";
	//ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		$nId = $db->insert_id();
		unset($db);


		if ($aDbResult == false)
			return 0;

		WriteStProt("Table: dropoffs ". $nId ." created");
	}

	return $nId;
} // CopyMe()


//---------------------------------------------------------------------------
//- Name		:	DeleteMe												-
//- Descript	:	PMSC Points als geloescht kennzeichnen					-
//- Args		:	(int)	 $nId1		- Datensatznummer boarding point	-
//- 			:	(int)	 $nId2		- Datensatznummer drop off point	-
//- 			:	(int)	 $nUID		- User ID							-
//-					(int)	 $nDelete	- Delete Flag						-
//- Ret-Values	:	(string) $sRetValue	- Fehlertext oder leer wenn ok		-
//- created		:															-
//- changes		:	28.07.2014 - B. Fischer									-
//-						- nDelete zugefuegt									-
//---------------------------------------------------------------------------

function DeleteMe($nId1, $nId2, $nUID, $nDelete)
{
	global $bSqlExecAUS;

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");

	$sRetValue = "";

	if ($nId2 > 0) 
	{
		if ($nDelete == 1)
			$sSql 		= "UPDATE dropoffs SET deleted = CURRENT_TIMESTAMP, deletedBy = ". $nUID ." WHERE ID = ". $nId2 .";";
		else
			$sSql 		= "UPDATE dropoffs SET deleted = NULL, deletedBy = NULL WHERE ID = ". $nId2 .";";
		//ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if (!$bSqlExecAUS)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			unset($db);
		}
		else
			ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- pruefen ob es noch dropoffs zum boarding gibt
//---
		$sSql 		= "SELECT count(*) AS anzahl FROM dropoffs WHERE deleted IS NULL AND fk_boarding = ". $nId1 .";";
		//ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db  		= new db();
		$aDbData	= $db->GetDBAssoc($sSql);
		unset($db);

		//DebugArray($aDbData, "PMSC_points - DeleteMe - aDbData");	// Debug Ausgabe

		if (isset($aDbData['anzahl']) && $aDbData['anzahl'] == 0)	// nein gibt es nicht
			$nId2 = 0; // also boarding point ebenfalls loeschen
	}

	return $sRetValue;
} // DeleteMe()


//---------------------------------------------------------------------------
//- Name		:	ClearDropoffs											-
//- Descript	:	PMSC Drop off loeschen falls name leer					-
//- Args		:	(int)	 $nDsnr		- Datensatznummer					-
//- Ret-Values	:	(string) $sRetValue	- Fehlertext oder leer wenn ok		-
//- created		:	  6.04.2011 - B. Fischer								-
//- changes		:															-
//---------------------------------------------------------------------------

function ClearDropoffs($nId1, $nId2)
{
	global $bSqlExecAUS;

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");

	$sRetValue = "";

	if ($nId2 > 0) 
	{
		$sSql = "DELETE FROM dropoffs WHERE ID = ". $nId2 ." AND (Name IS NULL OR Name = '');";
		//ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if (!$bSqlExecAUS)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			unset($db);
		}
	}

	return $sRetValue;
} // ClearDropoffs()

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
//-					25.03.2014 - B. Fischer									-
//-						- GetPersonalContact()  eingebunden					-
//-					11.04.2014 - B. Fischer									-
//-						- Button 'Admin Set Help' eingebunden				-
//-					20.10.2014 - B. Fischer									-
//-						- $bMrqHelp, $bPmscHelp, $bSmHelp zugefuegt			-
//---------------------------------------------------------------------------

function OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile = "", $sMsg = "", $sWert = "", $sMenu = "", $sBodyJSFileName = "", $nReceiveID, $nPmscID)
{
	$nPMSCID = null;
 //echo "	<body>\n";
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

	if ($sBodyJSFileName != "")
		echo "	<script type=text/javascript src=jscript/". $sBodyJSFileName .".js></script>\n";

	echo "		<form name='cc' method=post action=". $sOriginalFile .">\n";

	echo "<TABLE class=ohne_rahmen>\n";
	echo "	<TR>\n";
	echo "		<TD class=ohne_rahmen>\n";

	if ($sMode != "edit" && $sMode != "insert")
		echo "			<input type='button' value='Back' class='button'  onclick=\"return funUnload_Me('". $sMenu ."', '". $nPMSCID ."');\">\n";

	if ($aBerechtigung[$nBerID]['RW'] == 1)
		if ($sMode != "edit" && $sMode != "insert")
			echo "			<input type='button' value='New Boarding Point' class='button' onclick=\"javascript:perform('insert', '0', '0', '". $sMenu ."');\">\n";

	if ($sHelpFile != "")
	{
		$sHelpFileName = match ($sRoleID) {
      CLIENT_REEDER, CLIENT_BROKER => $bSmHelp == true ? "S_".$sHelpFile : "",
      CLIENT_PMSC => $bPmscHelp == true ? "P_".$sHelpFile : "",
      default => $bMrqHelp == true ? "M_".$sHelpFile : "",
  }; // switch

		//ProtocN("PMSC_points: sHelpFileName", $sHelpFileName, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($sHelpFileName != "")
			echo "<input type='button' value='Help' class='menu_help' onclick=\"window.open('help/". $sHelpFileName .".pdf');\">\n";
	}

	if ($sRoleID != CLIENT_MRQ)
	{
		$aPersContact = GetPersonalContact($sRoleID);

		echo "<script type='text/javascript'> var aPersContact = ". json_encode($aPersContact, JSON_THROW_ON_ERROR) ."; </script>";
		echo "<input type='button' value='Your personal contact' class='button' onclick=\"PersonalContact(aPersContact, '". (is_countable($aPersContact) ? count($aPersContact) : 0) ."', '". $sName ."', '". $sTitle ."', '". $_SESSION['myid'] ."', '". $_SESSION['whoiswho'] ."', '". $_SERVER['HTTP_HOST'] ."', '". $_SERVER['REQUEST_URI'] ."', '". $nMenuID ."', '". $sRoleID ."');\">\n";
	}

	if (($sRoleID == CLIENT_MRQ) &&
		(IsAdmHelpButtonEntitled($_SESSION['UID']) == true))
	{
		echo "<input type='button' value='Admin Set Help' class='button' onclick=\"SetAdmHelp('". $sName ."', '". $nMenuID ."', '". $sOriginalFile ."', '". $sHelpFile ."');\">\n";
	}

	echo "		</TD>\n";
	echo "	</TR>\n";

	echo "	<TR>\n";
	echo "		<TD class='ohne_rahmen' height='40' valign='bottom'>\n";
	echo "			<span class='title text_schatten' id='title'>". $sTitle ."</span>\n";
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
//- Name:	 	OwnHtmlBodyFoot												-
//- Descript:	HTML Tab Header Ende										-
//- Args:		(string) $sName		- Name der HTML Page/Funktion...		-
//- Ret-Values:	keine (void)												-
//- created:	 1.07.2009 - B. Fischer										-
//- change:																	-
//---------------------------------------------------------------------------

function OwnHtmlBodyFoot($sName)
{
	switch ($sName)
	{
		default:
			echo "		</form>\n";
			echo "	</body>\n";
			break;
	} // switch
} // OwnHtmlBodyFoot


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

function OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, $aMandatory, $sMode, $bReadOnly = false, $sFilter = "", $bExport = false)
{
	$bExport == true ? $nBorder = 1 : $nBorder = 0;
	$sMode == "insert" ? $bReadOnly = false : '';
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

		if ($sMode == 'edit' || $sMode == 'insert') 
		{
			if (in_array($sFn, $aMandatory)) 
				echo "<span class='MandantoryField'>&nbsp;*</span>";	// mark mandatory columns
		}

 		echo "</TH>\n";
 	} // foreach


//---
//- Tabellenverlaengerung fuer z.B. Buttons 
//---
	echo "	<TH class='tabheader' colspan='4' style='vertical-align: top;'>&nbsp;</TH>\n";	
	echo "	</TR></thead>\n";
} // OwnHtmlTabHeader()


//---------------------------------------------------------------------------
//- Name:	 	OwnHtmlTabHeaderFoot											-
//- Descript:	HTML Tab Header Ende										-
//- Args:		keine (void) 												-
//- Ret-Values:	keine (void)												-
//- created:	 1.07.2009 - B. Fischer										-
//- change:																	-
//---------------------------------------------------------------------------

function OwnHtmlTabHeaderFoot($sMode, $nSeite, $nReceiveID)
{
	echo "	</TABLE>\n";
	echo "<input type='hidden' name='Seite' id='Seite' value=". $nSeite .">";
	echo "<input type='hidden' name='receiveid' id='receiveid' value=". $nReceiveID .">";

	if ($sMode == 'insert' || $sMode == 'edit')						// Hinweis auf mandatory fields
		echo "<span class='MandantoryField'>* = Mandatory fields</span>";

} // OwnHtmlTabHeaderFoot


//---------------------------------------------------------------------------
//- Name		:	SelectPMSC												-
//- Descript	:	HTML Selectionsbox (DropDown) PMSC						-
//- Args		:	(int) 	 $nMenuID		- Menue ID						-
//-					(int) 	 $nUserID		- User ID						-
//-					(string) $sOriginalFile	- Dieser Filename hier			-
//- Ret-Values	:	keine (void)											-
//- created		:	31.08.2010 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SelectPMSC($nMenuID, $nPmscID, $nRegionID, $sOriginalFile)
{
	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		role = '" . CLIENT_PMSC . "'
								AND deleted IS NULL
								AND activated IS NOT NULL 
					ORDER BY	Name
				;";	
	//ProtocN("PMSC_Points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aDatas	= $db->GetDBAssoc($sSql);
	unset($db);
	//DebugArray($aDatas, "PMSC_Points - SelectPMSC - aDatas");		// Debug Ausgabe

	echo "<TD class='norm_text ohne_rahmen'>PMSC:\n";
	echo "<SELECT class='width_180px' name='pmsc' id='pmsc' onchange=\"doSelectPMS(this);\">\n";
	echo "<OPTION value='0'>(all)</OPTION>\n";

	foreach ($aDatas AS $aData)
	{
		if ($nPmscID == $aData['ID'])
			$sSelect = " selected";
		else
			$sSelect = "";

		echo "<OPTION value='". $aData['ID'] ."' ". $sSelect .">". $aData['Name'] ."</OPTION>\n";
	} // foreach

	echo "</select>\n";
	echo "</TD>\n";
} // SelectPMSC()



function ReadPMSC($nPmscID)
{
	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		ID = ". $nPmscID ."
				;";	
	//ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aData	= $db->GetDBAssoc($sSql);
	unset($db);

	//DebugArray($aData, "PMSC_points - ReadPMSC - aData");			// Debug Ausgabe

	return $aData[1]['Name'];
} // ReadPMSC()



function DisplayPMSC($nPmscID)
{
	$sText = '';

	if ($nPmscID == 0)
		$sText = '(all)';
	else
		$sText = ReadPMSC($nPmscID);

	echo "</TD>\n";
} // DisplayPMSC()


//---------------------------------------------------------------------------
//- Name		:	SelectRegion												-
//- Descript	:	HTML Selectionsbox (DropDown) Region						-
//- Args		:	(int) 	 $nMenuID		- Menue ID						-
//-					(int) 	 $nUserID		- User ID						-
//-					(string) $sOriginalFile	- Dieser Filename hier			-
//- Ret-Values	:	keine (void)											-
//- created		:	31.08.2010 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SelectRegion($nMenuID, $nRegionID, $nPmscID, $sOriginalFile)
{
	$sSql	= 	"	SELECT		*
					FROM		lov_areas
					WHERE		deleted IS NULL
					ORDER BY	sort, name
				;";	
	//ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aRegions	= $db->GetDBAssoc($sSql);
	unset($db);
	//DebugArray($aRegions, "PMSC_points - SelectRegion - aRegions");	// Debug Ausgabe

	echo "<TD class='norm_text ohne_rahmen'>Region:\n";
	echo "<SELECT class='width_180px' name='region' id='region' onchange=\"doSelectRegion(this);\">\n";
	echo "<OPTION value='0'>(all)</OPTION>\n";

	foreach ($aRegions AS $aRegion)
	{
		if ($nRegionID == $aRegion['ID'])
			$sSelect = " selected";
		else
			$sSelect = "";

		echo "<OPTION value='". $aRegion['ID'] ."' ". $sSelect .">". $aRegion['Name'] ."</OPTION>\n";
	} // foreach

	echo "</select>\n";
	echo "</TD>\n";
} // SelectRegion()



function ReadRegion($nRegionID)
{
	$sSql	= 	"	SELECT		*
					FROM		lov_areas
					WHERE		ID = ". $nRegionID ."
				;";	
	//ProtocN("PMSC_points: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aRegion	= $db->GetDBAssoc($sSql);
	unset($db);

	//DebugArray($aRegion "PMSC_points - SelectRegion - aRegion");	// Debug Ausgabe

	return $aRegion[1]['Name'];
} // ReadRegion()



function DisplayRegion($nRegionID)
{
	$sText = '(all)';

	if ($nRegionID > 0)
		$sText = ReadRegion($nRegionID);

	echo "<TD class='text_bold ohne_rahmen'>Region:\n";
	echo $sText;
	echo "</TD>\n";
} // DisplayRegion()



?>