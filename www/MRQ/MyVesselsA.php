<?php

//---------------------------------------------------------------------------
//- Name	: 	MyVesselsA.php												-
//- Descript:	Aufbau der HTML Page client vessels Erfassung fuer Reeder	-
//- created	:	 6.04.2011 - B. Fischer										-
//- change	:	28.02.2013 - B. Fischer										-
//-					- SaveMe()					geaendert					-
//-					- DisplayFields()			geaendert					-
//-				 6.03.2013 - B. Fischer										-
//-					- ShowFlag()				geaendert					-
//-					- DisplayRows()				geaendert					-
//-				29.04.2013 - B. Fischer										-
//-					- SaveMe()					geaendert					-
//-					- DisplayFields()			geaendert					-
//-				 1.07.2013 - B. Fischer										-
//-					- SatPhone in Tabelle zugefuegt							-
//-					- DisplayFields()			geaendert					-
//-					- SaveMe()					geaendert					-
//-				24.09.2013 - B. Fischer										-
//-					- Broker aus Tabelle entfernt							-
//-				 2.10.2013 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				11.12.2013 - B. Fischer										-
//-					- SOURCE BEAUTIFY										-
//-				17.02.2014 - B. Fischer										-
//-					- PuIName, PuIFrom, PuIUntil in Tabelle eingefuegt		-
//-					- SelectPuI()				zugefuegt					-
//-					- DisplayFields()			geaendert					-
//-					- SaveMe()					geaendert					-
//-				18.02.2014 - B. Fischer										-
//-					- DisplayFields()			geaendert					-
//-				20.02.2014 - B. Fischer										-
//-					- SelectPuI()				geaendert					-
//-					- DisplayFields()			geaendert					-
//-				 3.03.2014 - B. Fischer										-
//-					- GetPuIData()				zugefuegt					-
//-				 5.03.2014 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				25.03.2014 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				11.04.2014 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				29.04.2014 - B. Fischer										-
//-					- SaveMe()					geaendert					-
//-					- JS:CheckData() geaendert. Speek kann mit Punkt oder 	-
//-						Komma erfasst werden. Eingabe entsprechend umsetzen	-
//-					- SelectPuI()				geaendert					-
//-				25.07.2014 - B. Fischer										-
//-					- Active/Non active Filter bei edit + insert entfernt	-
//-				 6.10.2014 - B. Fischer										-
//-					- SaveMe()					geaendert					-
//-					- DisplayFields()			geaendert					-
//-				20.10.2014 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				13.11.2014 - B. Fischer										-
//-					- DisplayFields()			geaendert					-
//-					- SaveMe()					geaendert					-
//-				24.11.2014 - B. Fischer										-
//-					- DisplayFields()			geaendert					-
//-																			-
//- 			 9.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				 6.08.2015 - B. Fischer										-
//-					- SaveMe()					geaendert					-
//-					- DisplayFields()			geaendert					-
//-				 8.09.2015 - B. Fischer										-
//-					- DisplayFields()			geaendert					-
//-				 8.12.2015 - B. Fischer										-
//-					- DisplayFields()			geaendert					-
//-				19.05.2017 - B. Fischer										-
//-					- DisplayFields()			geaendert					-
//-					- SaveMe()					geaendert					-
//-				23.05.2017 - B. Fischer										-
//-					- DisplayFields()			geaendert					-
//-					- SaveMe()					geaendert					-
//-				12.07.2017 - B. Fischer										-
//-					- SelectAccess4()						zugefuegt		-
//-					- DisplayFields()						geaendert		-
//-					- SaveMe()								geaendert		-
//-				 2.05.2019 - B. Fischer										-
//-					- DisplayFields()						geaendert		-
//-					- SaveMe()								geaendert		-
//---------------------------------------------------------------------------

define('AUTOSUGGEST', true); 										// Autosuggest einbinden
define('XBTOOLTIP', true); 											// XBT - Cross-Browser Tooltip aktivieren

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
DisplayFields();
DisplayRows();
SaveMe();
DeleteMe();
UnDeleteMe();
OwnHtmlBody();
SelectReeder();
ReadReeder();
MakeIMOSelect();
MakeVesselSelect();
SelectAccess4();
SelectBroker();
SelectPuI();
OwnHtmlTabHeaderFoot();
SelectType();
SelectFlag();
ShowFlag();
OwnFilter();
GetPuIData();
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
$sName			= "clientvessels";									// Name HTML Funktion
$sHelpFile		= "clientvessels";									// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET['mode'];									// Modus uebernehmen
$nDsnr			= $_GET['key'];										// Datensatznummer
$sLogTable		= "client_vessels";									// Logfile Tabelle
$sJSFileName	= "MyVesselsA";										// JavaScript File
$sTitle			= "My Ships";										// Tabellentitel
$aColumnheader	= ["Ship", "IMO", "Flag", "Type", "Building Year", "Length [m]", "Breadth [m]", "Speed [kn]", "eMail Ship", "Sat Phone Ship", "P&I Club", "P&I from", "active"];
$aDbFields		= ["name", "IMO", "flag", "type", "year_of_building", "length", "width", "speed", "eMail", "SatPhone", "PuIName", "PuIFrom", "deleted"];
$aMandatory		= ["name", "IMO", "fk_flag", "fk_type", "year_of_building", "length", "width", "speed", "", "", "", "", ""];  // Pflichtfelder (alle)
$sDbOrder		= "ORDER BY ";
$bReadOnly		= true;												// Default nur Tabelle anzeigen
$nSeite			= 0;												// Seitenzahl
$nMaxRows 		= 20;												// Max Anzahl Zeile pro Seite
$nAnzahl		= 0;												// Anzahl Datensaetze aus DB
$nReceiveID		= 0;
$nReederID		= isset($_GET["u"]) && $_GET["u"] != '' ? $_GET["u"] : 0;
$sBodyFunction	= "";
$aUserData		= GetUserDetailsByUserId($nUID);
$bReederFix		= false;											// Reeder ist hier fest vorgegeben true/false
$nVesselID		= isset($_POST['fk_vessel']) && $_POST['fk_vessel'] != '' ? SecureInput($_POST['fk_vessel']) : 0;


if (isset($aUserData[1]['role']) && $aUserData[1]['role'] != CLIENT_REEDER)	// nur MRQ und Reeder duerfen hier rein
	die("Not authorized to use!!");

$sRoleID	= $_SESSION['Role'];									// Role ID merken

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
isset($_GET['orderby']) && $_GET['orderby'] != "" ? $sDbOrder .= $sOrder 			: $sDbOrder = "ORDER BY lv.name";
isset($_GET['a']) 		&& $_GET['a'] 		!= "" ? $sActive 	= $_GET['a'] 		: $sActive 	= "active";
isset($_GET['i']) 		&& $_GET['i'] 		!= "" ? $sPuIID 	= $_GET['i'] 		: $sPuIID 	= "0";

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

switch ($sMode) 
{
	case 'edit':
	case 'insert':
		$bReadOnly = false;											// Felder freigeben
		break;

	case 'saveall':
	case 'save':
		$nReceiveID = SaveMe($_POST, $nReederID, $nDsnr, $nReederID, $sLogTable, $sMode);	// �nderungen speichern
		$nDsnr = 0;
		break;

	case 'deactivate':
		$sMsg = DeleteMe($nDsnr, $nUID);
		$nDsnr = 0;
		break;

	case 'activate':
		$sMsg = UnDeleteMe($nDsnr);
		$nDsnr = 0;
		break;

	case 'cancel':
		$nDsnr = 0;
		break;
} // switch


//---
//- JavaScript
//---
$sJs =  "

			var popup = null;

			function SubmitMyVessels(mode, key) 
			{
				if (popup && !popup.closed) 
				{
					popup.close();
				}
				document.cc.action='". $sOriginalFile ."?B=". $nMenuID ."&u=".$nReederID."&Seite=$nSeite&m=". $_GET['m'] ."&a=$sActive&key='+key+'&mode='+mode;
				document.cc.submit();
			} // SubmitMe


			function perform(mode, key)
			{
				switch (mode) 
				{
					case 'deactivate':
						if (!confirm('Do you really want to deactivate this ship?') == true)
							return;
						break;

					case 'vessels':
						popup = funOpenVessels($nMenuID, $nReederID, '$sOriginalFile');
						return;

					case 'save':
						if (!CheckMandatories('".json_encode($aMandatory)."')) 
							return false;

						if (!CheckData(".Date('Y').")) 
							return false;

						break;

					case 'unlock':
						return UnlockAll('".json_encode($aMandatory)."');

					case 'filter':
						document.cc.action='". $sOriginalFile ."?B=". $nMenuID ."&u=".$nReederID."&Seite=$nSeite&m=". $_GET['m'] ."&a='+key;
						document.cc.submit();
						break;
				}

				return PerformMyVessels(mode, key, $nReederID);
			} // perform()


			function funOrderTab(s_spalte, sFilter, menu)
		 	{
		 		document.cc.action='". $sOriginalFile ."?B=". $nMenuID ."&u=".$nReederID."&a=$sActive&mode=order&orderby='+s_spalte+'&filter='+sFilter+'&m='+menu+'';
		 		document.cc.submit();
		 	}  // funOrderTab()


		 	function ValueChanged(sFn) 
		 	{
				//alert(sFn + ' changed');
				switch (sFn) 
				{
					case 'IMO':
						return IMOChanged(sFn, '".json_encode($aMandatory)."');

					case 'name':
						return NameChanged(sFn, '".json_encode($aMandatory)."');

				} // switch sFn

				if (!CheckData(".Date('Y').", sFn)) 
					return false;

				return true;
			} // ValueChanged


			function FilterMe(obj) 
			{
				var idx=obj.selectedIndex;
				var selected=obj.options[idx].value;
				var o = document.getElementById('reading');
				if (o) 
					o.innerHTML = 'reading data ...';

				self.location='". $sOriginalFile ."?B=". $nMenuID ."&u=". $nReederID ."&m=". $_GET['m']."&a=' + selected; 
			} // FilterMe

		";


//---
//- DB Vars
//---
if ($sMode == "insert")												// Neuen Satz einfuegen
{
	$nDsnr = 0;
	$aDbData[1] = ['']; 										// alle Felder leer
	$nAnzahl = 0;
} 
else 
{
	$sSql	= " 	SELECT 		cv.* 
								, lv.IMO								AS	IMO
								, lv.name
								, lv.year_of_building
								, lv.length								AS	length
								, lv.width								AS	width
								, lv.speed								AS	speed
								, lv.fk_flag
								, lv.fk_type
								, lv.eMail
								, lv.SatPhone
								, lst.ShipType							AS	type
								, lco.country
								, lco.flag
								, lc.Name								AS	broker 
								, p.PuIName								AS	PuIName
								, DATE_FORMAT(p.PuIFrom, '%d.%m.%Y')	AS	PuIFrom
								, DATE_FORMAT(p.PuIUntil, '%d.%m.%Y')	AS	PuIUntil

					FROM		client_vessels							AS	cv
					LEFT JOIN	lov_vessels								AS	lv	ON	lv.ID	= cv.fk_vessel 
					LEFT JOIN	lov_clients								AS	lc	ON	lc.ID	= cv.fk_broker 
					LEFT JOIN	lov_ship_types							AS	lst	ON	lst.ID	= lv.fk_type 
					LEFT JOIN	lov_countries							AS	lco	ON	lco.ID	= lv.fk_flag 
					LEFT JOIN	PuI										AS	p	ON	p.ID	= cv.PuIID
					WHERE 		fk_client = ". $nReederID ." 
				";

	if ($nDsnr > 0)													// edit mode
		$sSql .= "AND cv.ID=$nDsnr ";
	else 
	{
		switch ($sActive) 
		{
			case 'active':
				$sSql .= "AND cv.deleted IS NULL ";
				break;

			case 'non active':
				$sSql .= "AND cv.deleted IS NOT NULL ";
				break;

			case 'all':
				break;	
		} // switch $sActive
	}

	$sSql .= $sDbOrder;

	//ProtocN("MyVesselsA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);
	$nAnzahl 	= sizeof($aDbData);
}

if ($bReederFix || $sMode == "insert" || $sMode == "edit")	
	$sTitle = "Ships managed by " . htmlentities((string) ReadReeder($nReederID));


//---
//- HTML Start Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);	// HTML Header aufbauen (lib)
OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, $nDsnr, $_GET['m'], $nReceiveID, $nReederID, $sBodyFunction);	// HTML Body mit Buttons erzeugen (lib)

if ($nReederID == 0 || $nReederID == '') 
{
	SelectReeder($nMenuID, $nReederID, $sOriginalFile, $sActive);
} 
else 
{
	if ($bReederFix)
	{
		if (($sMode != "edit") &&
			($sMode != "insert"))
		{
			echo "<TD class='ohne_rahmen norm_text'>\n";
			OwnFilter($sActive, $sOriginalFile, $nMenuID);
			echo "</TD>\n";
		}
	} 
	elseif ($sMode == "insert" || $sMode == "edit")	
	{
		//DisplayReeder($nReederID);
	} 
	else 
		SelectReeder($nMenuID, $nReederID, $sOriginalFile, $sActive);
}

if ($sMode == 'insert' || $sMode == 'edit') 
	DisplayFields($aBerechtigung, $nBerID, $nMenuID, $sMode, $sRoleID, $nDsnr, $aDbData, $aDbFields, $aColumnheader, $bReadOnly, $sOriginalFile, $bReederFix, $bEditAll, $nReederID, $sActive, $sPuIID);
else 
{
	if ($nReederID == 0 || $nReederID == '') 
	{
		echo "<tr><td>\n";
		HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "", 2, "", "", false, $bReadOnly);
	} 
	else 
	{
		echo "<tr><td class='ohne_rahmen'>\n";
		HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "", 2, "", "", false, $bReadOnly);
		DisplayRows($aBerechtigung, $nBerID, $nMenuID, $aDbData, $aDbFields, $aColumnheader, $sMode, $bReadOnly, $nReederID, $nDsnr, $position, $nSeite, $nAnzahl, $nMaxRows, $nReceiveID);
	}
}


//---
//- HTML End Bereich erzeugen
//---
OwnHtmlTabHeaderFoot($sMode, $nSeite, $nReceiveID);
HtmlBodyFoot($sName);												// Body Ende
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	DisplayFields											-
//- Descript	:	Tabelle mit Inputfelder fuer Programm Konfiguration		-
//-					HTML Dialog	erzeugen									-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menu ID						- 
//-					(string) $sMode			- Modus (z.B. Edit)				-
//-					(string) $sRoleID		- Role ID						-
//-					(int)    $nDsnr			- Datensatznummer				-
//-					(array)	 $aDbData		- Detail Daten aus DB			-
//-					(array)	 $aDbFields		- Tab Felder					-
//-					(array)	 $aColumnheader	- Tab Ueberschriften			-
//-					(bool)   $bReadOnly		- Nur Lesemodus (schreibgesch.) -
//-					(string) $sOriginalFile	- dieser Filename hier			-
//-					(bool)	 $bReederFix	- 								-
//-					(bool)	 $bEditAll		- Alle Felder editieren			-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(string) $sActive		- Aktiv Flag					-
//- Ret-Values	:	keine (void)											-
//- created		:	22.06.2010 - B. Fischer									-
//- change		:	28.02.2013 - B. Fischer									-
//-						- Speed mit Nachkommastelle und MyNumberFormat		-
//-					29.04.2013 - B. Fischer									-
//-						- eMail zugefuegt									-
//-					 1.07.2013 - B. Fischer									-
//-						- SatPhone zugefuegt								-
//-						- JS:CheckData() in length, width + speed eingebund.-
//-					17.02.2014 - B. Fischer									-
//-						- PuIName, PuIFrom, PuIUntil zugefuegt				-
//-					18.02.2014 - B. Fischer									-
//-						- MRQ darf PUI Daten aendern						-
//-					20.02.2014 - B. Fischer									-
//-						- $nReederID zugefuegt								-
//-					 6.10.2014 - B. Fischer									-
//-						- Company, ZipCode, Town, Street, Bankname, 		-
//-							Bankaddress, Account, Bankcode, SWIFT + IBAN	-
//-									zugefuegt								-
//-						- $aColumnheaderAdd + $aDbFieldsAdd zugefuegt		-
//-					13.11.2014 - B. Fischer									-
//-						- c/o in Tabelle zugefuegt							-
//-					24.11.2014 - B. Fischer									-
//-						- MRQ darf Invoice to + Bankfelder editieren		-
//-					 6.08.2015 - B. Fischer									-
//-						- VatId zugefuegt									-
//-					 8.09.2015 - B. Fischer									-
//-						- PuI Until rausgenommen (Mantis: 0000225)			-
//-					 8.12.2015 - B. Fischer									-
//-						- eMail, SatPhone, name + Flag darf nun von jedem 	-
//-							geaendert werden.								-
//-					19.05.2017 - B. Fischer									-
//-						- "GuardconAddress", "GuardName", "GuardStreet",	-
//-							"GuardZip", "GuardTown" + "GuardCountry" zugef.	- 
//-					23.05.2017 - B. Fischer									-
//-						- GuardCo zugefuegt									-
//-					12.07.2017 - B. Fischer									-
//-						- Access4 eingebunden (Nur fuer MRQ)				-
//-					 2.05.2019 - B. Fischer									-
//-						- eMailAlertCopy eingebunden (MRQ + SO)				-
//---------------------------------------------------------------------------

function DisplayFields($aBerechtigung, $nBerID, $nMenuID, $sMode, $sRoleID, $nDsnr, $aDbData, $aDbFields, $aColumnheader, $bReadOnly, $sOriginalFile, $bReederFix, $bEditAll, $nReederID, $sActive, $sPuIID)
{
	$nMaxCol 		= 5;
	$nLabelColumn	= 1;
	$nTabIndex  	= 0;	
	$nZeile 		= 0;

	$aColumnheaderAdd = ["Access for", "eMail alert copy to", "Guardcon Address", "Name", "c/o", "Street", "Zip code", "Town", "Country", "Invoice", "Company", "c/o", "Post Code", "Town", "Street", "VAT ID", "Bank", "Bankname", "Bankaddress", "Account", "Bankcode", "SWIFT", "IBAN"];
	$aDbFieldsAdd 	  = ["Access4", "eMailAlertCopy", "GuardconAddress", "GuardName", "GuardCo", "GuardStreet", "GuardZip", "GuardTown", "GuardCountry", "Invoice", "Company", "CompanyCO", "ZipCode", "Town", "Street", "VatId", "Bank", "Bankname", "Bankaddress", "Account", "Bankcode", "SWIFT", "IBAN"];

	foreach ($aColumnheaderAdd AS $aColumnheaderAddEntry)
		$aColumnheader[] = $aColumnheaderAddEntry;

	foreach ($aDbFieldsAdd AS $aDbFieldsAddEntry)
		$aDbFields[] = $aDbFieldsAddEntry;

	echo "<TABLE class='ohne_rahmen' width='45%'>\n";

	HtmlSubTableStart($nMaxCol, "table_ohneRahmen");				// Neue Tabelle
	HtmlEmptyTabColums($nMaxCol, "table_ohneRahmen");

	if ($sPuIID > 0)
	{
		$aPuIData = GetPuIData($sPuIID);
	}

	foreach($aDbData as $nDbKey => $aDbEntry)						// das duerfte normalerweise nur einer sein
	{
		$bBaseDataLock = $aDbEntry['fk_vessel'] > 0;

		foreach ($aDbFields as $nKey => $sFn)
		{
			$sText		= "";										// Ausgabetext
			$sLabel		= "";
			$sStyle 	= "";										// Style
			$sInputAdd	= "";										// checked loschen
			$sJs		= "";
			$bDontView  = false;
			$bDontShow	= false;
			$nTabs		= $nMaxCol - $nLabelColumn;					// Anzahl Tabs (Columns)
			$sType		= "text";
			$sText 		= $aDbEntry[$sFn];		
			$nShowArt 	= $bReadOnly ? 0 : 1;
			$bMandatory = true; 									// alles Pflichtfelder
			$sOption	= '';

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "Access4":
					$sStyle 	= "width:250px;white-space:nowrap;";
					$bDontShow	= $sRoleID != CLIENT_MRQ ? true : false;
					$nShowArt	= $sRoleID == CLIENT_MRQ ? 1 : $nShowArt;
					$bMandatory = false;
					break;

				case "ID":
					$sStyle 	= "width:30px;";
					$nShowArt	= 0;
					break;

				case "IMO":
					$sStyle 	= "style='width:56px;'";
					$sOption 	= " maxlength='7' onchange=\"return ValueChanged('$sFn');\"";
					if ($sMode != 'insert')
						$nShowArt = $bReederFix ? 0 : $nShowArt; 	// Nur MRQ darf aendern
					break;

				case "name":
					$sStyle 	= "style='width:300px;white-space:nowrap;'";
					$sOption 	= " onchange=\"return ValueChanged('$sFn');\"";
					break;

				case "year_of_building":
					$sStyle 	= "width:36px;";
					$sOption 	= " maxlength='4'";
					$nShowArt = $bBaseDataLock ? 0 : $nShowArt;
					break;

				case "length":
					$sStyle 	= "width:30px;text-align:right;";
					$sOption 	= " maxlength='4' onchange=\"return CheckData('". date('Y') ."' ,'". $sFn ."', true);\"";
					$nShowArt = $bBaseDataLock ? 0 : $nShowArt;
					break;

				case "width":
					$sStyle 	= "width:30px;text-align:right;";
					$sOption 	= " maxlength='4' onchange=\"return CheckData('". date('Y') ."' ,'". $sFn ."', true);\"";
					$nShowArt = $bBaseDataLock ? 0 : $nShowArt;
					break;

				case "speed":
					$sText = MyNumberFormat($sText, 1);
					$sStyle 	= "width:30px;text-align:right;";
					$sOption 	= " maxlength='4' onchange=\"return CheckData('". date('Y') ."' ,'". $sFn ."', true);\"";
					$nShowArt = $bBaseDataLock ? 0 : $nShowArt;
					break;

				case "flag":
				case "fk_flag":
					$sStyle 	= "valign='top'";
					break;

				case "type":
				case "fk_type":
					$nShowArt = $bBaseDataLock ? 0 : $nShowArt;
					break;

				case "broker":
					$bMandatory = false;
					break;

				case "eMail":
					$bMandatory = false;
					$sStyle 	= "width:250px;white-space:nowrap;";
					break;

				case "eMailAlertCopy":
					$sStyle 	= "width:450px;white-space:nowrap;";
					$nShowArt	= ($sRoleID == CLIENT_REEDER || $sRoleID == CLIENT_MRQ) ? 1 : $nShowArt;
					$bMandatory = false;
					break;

				case "SatPhone":
					$bMandatory = false;
					$sStyle 	= "white-space:nowrap;";
					break;

				case "PuIName":
					$bMandatory = false;
					break;

				case "PuIFrom":
				case "PuIUntil":
					$bMandatory = false;
					continue 2;
					break;

				case "deleted":
					$bDontView = true;
					break;

				case "Invoice":
					$bDontShow = true;
					$sLabel = "Invoice to";
					break;

				case "Bank":
					$bDontShow = true;
					break;

				case "Company":
				case "CompanyCO":
				case "Town":
				case "Street":
				case "VatId":
					$sStyle 	= "width:250px;white-space:nowrap;";
					$nShowArt = ($sRoleID == CLIENT_REEDER || $sRoleID == CLIENT_MRQ) ? 1 : $nShowArt;
					$bMandatory = false;
					break;

				case "Bankname":
				case "Bankaddress":
					$sOption	= "size='90' maxlength='80'";
					$nShowArt = ($sRoleID == CLIENT_REEDER || $sRoleID == CLIENT_MRQ) ? 1 : $nShowArt;
					$bMandatory = false;
					break;

				case "ZipCode":
					$nShowArt = ($sRoleID == CLIENT_REEDER || $sRoleID == CLIENT_MRQ) ? 1 : $nShowArt;
					$bMandatory = false;
					break;

				case "Account":
					$sOption 	= "size='40' maxlength='40' onchange=\"javascript:MyVesselsA_isNumber(this);\"";
					$nShowArt = ($sRoleID == CLIENT_REEDER || $sRoleID == CLIENT_MRQ) ? 1 : $nShowArt;
					$bMandatory = false;
					break;

				case "Bankcode":
				case "SWIFT":
				case "IBAN":
					$sOption = "size='40' maxlength='40'";
					$nShowArt = ($sRoleID == CLIENT_REEDER || $sRoleID == CLIENT_MRQ) ? 1 : $nShowArt;
					$bMandatory = false;
					break;

				case "GuardconAddress":
					$bDontShow = true;
					$sLabel = "Guardcon Address";
					break;

				case "GuardName":
				case "GuardCo":
				case "GuardStreet":
				case "GuardTown":
				case "GuardCountry":
					$sStyle 	= "width:250px;white-space:nowrap;";
					$nShowArt = ($sRoleID == CLIENT_REEDER || $sRoleID == CLIENT_MRQ) ? 1 : $nShowArt;
					$bMandatory = false;
					break;

				case "GuardZip":
					$nShowArt = ($sRoleID == CLIENT_REEDER || $sRoleID == CLIENT_MRQ) ? 1 : $nShowArt;
					$bMandatory = false;
					break;

				default:
					$sStyle 	= "width:120px;white-space:nowrap;";
					break;
			} // switch

			if ($bEditAll && !$bReadOnly) 
				$nShowArt = 1;

			if ($bDontView == false)
			{
				if ($bDontShow)
				{
					HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);	// Leerzeile ausgeben (Abstand)

					if ($sLabel != "")
						HtmlMakeLabel($sLabel, 'ohne_rahmen text_bold', 'vertical-align:top;white-space:nowrap;', $nLabelColumn);
				} 
				else 
				{
					echo "	<TR>\n";
					HtmlMakeLabel($aColumnheader[$nKey].":", 'ohne_rahmen text_norm', 'vertical-align:top;white-space:nowrap;', $nLabelColumn, $bMandatory);

					switch ($sFn) 
					{
						case "Access4":
							SelectAccess4($aDbEntry['Access4CompanyID'], $nReederID, $sStyle, "tabindex='". ++$nTabIndex ."'", $nMaxCol - $nLabelColumn, $nShowArt == 0);
							break;

						case "IMO":
							$sOption .= " tabindex='". ++$nTabIndex ."'";
							MakeIMOSelect($aDbEntry['fk_vessel'], $sFn, $sStyle, $sMode, $nMaxCol - $nLabelColumn, $sOption, $nShowArt == 0);
							break;

						case "name":
							$sOption .= " tabindex='". ++$nTabIndex ."'";
							MakeVesselSelect($aDbEntry['fk_vessel'], $sFn, $sStyle, $sMode, $nMaxCol - $nLabelColumn, $sOption, $nShowArt == 0);
							break;

						case "type":
							SelectType($aDbEntry['fk_type'], $sStyle, "tabindex='". ++$nTabIndex ."'", $nMaxCol - $nLabelColumn, $nShowArt == 0);
							break;

						case "flag":
							$sFlag = SelectFlag($aDbEntry['fk_flag'], "valign='top'", "tabindex='". ++$nTabIndex ."'", $nMaxCol - $nLabelColumn, 'medium', $nShowArt == 0);
							break;

						case "broker":
							SelectBroker($aDbEntry['fk_client'], $aDbEntry['fk_broker'], "tabindex='". ++$nTabIndex ."'", $nMaxCol - $nLabelColumn);
							break;

						case "PuIName":
							$bReadOnly = true;
							$bReadOnly ? $sReadOnly  	= "readonly='readonly'" 	: $sReadOnly = "";
							$bReadOnly ? $sValueClass 	.= " background_inactive"  	: "";
							$sPuIID == 0 ? $sPID = $aDbEntry['PuIID'] : $sPID = $aPuIData[1]['ID'];
							SelectPuI($nMenuID, $sPID, $nMaxCol - $nLabelColumn, $sInputAdd, $nReederID, $sActive, $nDsnr, $sOriginalFile);	// Reeder darf aendern

							echo "<TD colspan='2' class='td_ohneRahmen'>\n";
							$sFName = "PuIFrom";
							$sPuIID > 0 ? $sValue = $aPuIData[1]['PIFrom'] : $sValue = $aDbEntry[$sFName];
							$sInputAdd = "size='10' maxlength='10'";
							$sInputAdd .= " tabindex='". ++$nTabIndex ."'";
							echo " From: <INPUT ". $sReadOnly ." ". $sInputAdd ." class='". $sValueClass ."' style='text-align:left;' name='". $sFName ."' id='". $sFName ."' title='". $sValue ."' type='". $sType ."' value='". $sValue ."'>\n";

							echo "</TD>\n";
							break;

						default:
							HtmlMakeInputField($sFn, $sType, "", htmlentities($sText, ENT_SUBSTITUTE), $nShowArt == 0, $sStyle, "tabindex='". ++$nTabIndex ."'".$sOption, $sJs, $nTabs, 'class=td_ohneRahmen');
							break;
					} // switch $sfN

					echo "	</TR>\n";

					if ($sFn == "flag")								// Flagge in einer eigenen Zeile anzeigen 
					{
						echo "	<TR>\n";
						HtmlMakeLabel('', 'ohne_rahmen text_norm', '', $nLabelColumn, false);
						ShowFlag($sFlag, $sStyle, $nMaxCol - $nLabelColumn, 'small');						
						echo "	</TR>\n";
					} // switch $sfN
				}
			}
		} // foreach
	} // foreach

	HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);				// Leerzeile ausgeben (Abstand)
	HtmlSubTableEnd();												// Tabelle beenden
	echo "</TABLE>\n";
} // DisplayFields()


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
//- created		:	 6.04.2011 - A.Bruckardt								-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//-					 6.03.2013 - B. Fischer									-
//-						- Flag Vergr.effekt (onmouseover) deaktiviert		-
//---------------------------------------------------------------------------

function DisplayRows($aBerechtigung, $nBerID, $nMenuID, $aOrigDbData, $aDbFields, $aColumnheader, $sMode, $bReadOnly, $nReederID, $nDsnr, $sPosition, $nSeite, $nAnzahl, $nMaxRows, $nReceiveID)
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
			$nShowArt	= $bReadOnly ? 0 : 1;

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

				case "IMO":
					$sStyle2 	= "width:60px;";
					break;

				case "vessel":
				case "name":
					$sStyle2 	= "width:200px;";
					break;

				case "type":
					$nShowArt	= 0;
					break;

				case "baujahr":
				case "length":
				case "width":
				case "speed":
					$sStyle2 	= "width:40px;text-align:right;";
					$nShowArt	= 0;
					break;

				case "deleted":
					$sStyle2 	= "width:20px;text-align:center;";
					$nShowArt	= 0;
					break;

				case "flag":
					$sStyle2 	= "text-align:left;white-space:nowrap;";
					$nShowArt	= 0;
					break;

				case "freeboard":
				case "gauge":
				case "maxspeed":
					$sOption 	= "maxlength='3'"; 
					$sStyle2 	= "width:40px;text-align:right;";
					break;

				case "GRT":
					$sStyle2 	= "text-align:right;";
					$sOption 	= "maxlength='6'";
					break;

				default:
					$sStyle2 	= "width:80px;white-space:nowrap;";
					break;
			} // switch

			$sStyle = "style=". $sStyleFirst . $sStyle2 ."'";

			if (($nShowArt != 0) && 
				($nDsnr == $nId))
			{
				switch ($sFn) 
				{
					case "IMO":
						MakeIMOSelect($aDbEntry['fk_vessel'], $sFn, $sStyle, $sMode, 4, '');
						break;

					case "vessel":
					case "name":
						MakeVesselSelect($aDbEntry['fk_vessel'], $sFn, $sStyle, $sMode, 4, '');
						break;

					case "broker":
						SelectBroker($aDbEntry['fk_client'], $aDbEntry['fk_broker'], '', 4);
						break;

					case "deleted":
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
					case "flag":
						$sId = $nDsnr == $nId ? $sFn . '_ro' : $sFn . $nId;
						if ($sText != '') 
						{
							echo "<TD $sStyle>";
							$sImg = "<img src=\"images/flags/medium/".$sText."\" title=\"".$sText."\" alt=\"".$sText."\" border=0>";
							$sImg = htmlentities($sImg, ENT_QUOTES);
							$sOnMouseOver = "";
							$sText = htmlentities((string) $sText, ENT_QUOTES);
							$sTitle = htmlentities((string) $aDbEntry['country'], ENT_QUOTES);
							echo "<img src=\"images/flags/tiny/".$sText."\" id='$sId' title=\"".$sTitle."\" alt=\"".$sTitle."\" $sOnMouseOver border=0>";
							$sText = $aDbEntry['country'];
							$sFn = 'country';
							$sId = $nDsnr == $nId ? $sFn . '_ro' : $sFn . $nId;
							echo "&nbsp;<span id='$sId'>", htmlentities((string) $sText, ENT_QUOTES), '</span>';
							echo "</TD>\n";
						} 
						else 
						{
							echo "<TD $sStyle>";
							echo "<img id='$sId' src=\"images/spacer.gif\" title=\"".$sTitle."\" alt=\"".$sTitle."\" border=0>";
							$sFn = 'country';
							$sId = $nDsnr == $nId ? $sFn . '_ro' : $sFn . $nId;
							echo "&nbsp;<span id='$sId'>&nbsp;</span>";
							echo "</TD>\n";
						}
						break;

					case "deleted":
						$sText = ($sText == '') ? "<img src='images/ok.jpg' border=0>" : "<img src='images/nok.jpg' border=0>";
						echo "<td $sStyle>$sText</td>\n";
						break;						

					default:
						if ($nDsnr == $nId)
							echo "<TD id='".$sFn."_ro' ". $sStyle .">". $sText ."</TD>\n";
						else
							echo "<TD ". $sStyle .">". $sText ."</TD>\n";
						break;
				} // switch $sFn
			}
		} // foreach

		$sStyle = "style=". $sStyleFirst . "'";
		if ($bReadOnly == true)
		{
			if ($aBerechtigung[$nBerID]['RW'] == 1 && $nDsnr == 0)
			{
				if ($aDbEntry['deleted'] == '') 
				{
					echo "<TD class='width_button_bordero' $sStyle>\n";
					echo "<input class='button_border' $sStyle type='button' value='edit' name='edit' onclick=\"javascript:perform('edit','". $nId ."');\">\n";
					echo "</TD>\n";
					echo "<TD class='width_button_bordero' $sStyle>\n";
					echo "<input class='button_border' $sStyle type='button' value='deactivate' name='deactivate' onclick=\"javascript:perform('deactivate','". $nId ."');\">\n";
					echo "</TD>\n";
				} 
				else 
				{
					echo "<TD class='width_button_bordero' $sStyle>\n";
					echo '&nbsp;';	
					echo "</TD>\n";
					echo "<TD class='width_button_bordero' $sStyle>\n";
					echo "<input class='button_border' $sStyle type='button' value='activate' name='activate' onclick=\"javascript:perform('activate','". $nId ."');\">\n";
					echo "</TD>\n";
				}
			} 
			else 													// dies passiert hier nicht mehr
			{
				echo "<TD ". $sStyle ." colspan='2'>&nbsp;</TD>\n";
				echo "<TD $sStyle>&nbsp;</TD>\n";
			}
		}
		else
		{
			if ($nDsnr == $nId) 									// das passiert hier nicht mehr!
			{
				echo "<TD class='width_button_bordero' $sStyle>\n";
				echo "<input class='button_border' $sStyle type='button' value='save' name='save' onclick=\"javascript:perform('save','". $nId ."');\">\n";
				echo "</TD>\n";
				echo "<TD class='width_button_bordero' $sStyle>\n";
				echo "<input class='button_border' $sStyle type='button' value='cancel' name='cancel' onclick=\"javascript:perform('cancel','". $nId ."');\">\n";
				echo "</TD>\n";
			} 
			else 
				echo "<TD ". $sStyle ." colspan='2'>&nbsp;</TD>\n";
		}	
		echo "	</TR>\n";
		$nZeile++;
	} // foreach
} // DisplayRows()


//---------------------------------------------------------------------------
//- Name		:	SaveMe													-
//- Descript	:	Im HTML Formular erfasste Daten in DB Speichern			-
//- Args		:	(array)	 $aPostData		- Daten aus Formular (POST)		-
//-					(int)	 $nDsnr			- Datensatznummer				-
//-					(int) 	 $nClientID		- Client ID						-
//-					(string) $sLogTable		- fuer Stammdatenprotokoll		-
//-					(string) $sMode			- Modus							-
//- Ret-Values	:	(bool) true = ok, false = Datenbankfehler				-
//- created		:	 6.04.2011 - B. Fischer									-
//- changes		:	28.02.2013 - B. Fischer									-
//-						- SecureInput vor sqlPrepare bei Speed				-
//-					29.04.2013 - B. Fischer									-
//-						- eMail zugefuegt									-
//-					 1.07.2013 - B. Fischer									-
//-						- SatPhone zugefuegt								-
//-					17.02.2014 - B. Fischer									-
//-						- PuIID, PuIFrom, PuIUntil eingebunden				-
//-					29.04.2014 - B. Fischer									-
//-						- Speed kann mit Punkt oder Komma erfasst werden.	-
//-							Eingabe pruefen und entsprechend umsetzen		-
//-					 6.10.2014 - B. Fischer									-
//-						- $sCompany, $sZipCode, $sTown, $sStreet, 			-
//-							$sBankname, $sBankaddress, $sAccount,			-
//-							$sBankcode, $sSWIFT + $sIBAN in client_vessel	-
//-							zugefuegt										-
//-					13.11.2014 - B. Fischer									-
//-						- CompanyCO zugefuegt								-
//-					 6.08.2015 - B. Fischer									-
//-						- MSSqlRealEscapeString() eingebunden				-
//-						- VatId zugefuegt									-
//-					19.05.2017 - B. Fischer									-
//-						- GuardName, GuardStreet, GuardZip, GuardTown +		-
//-							GuardCountry  zugefuegt							-
//-					23.05.2017 - B. Fischer									-
//-						- GuardCo zugefuegt									-
//-					12.07.2017 - B. Fischer									-
//-						- $nAccess4 zugefuegt								-
//-					 2.05.2019 - B. Fischer									-
//-						- Speichern von eMailAlertCopy zugefuegt			-
//---------------------------------------------------------------------------

function SaveMe($aPostData, $nReederID, $nDsnr, $nClientID, $sLogTable, $sMode)
{
	$nId = null;
    global $bSqlExecAUS;

	if ($bSqlExecAUS) 
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData);										// Debugausgabe des Arrays
	}


	$nVesselID		= sqlPrepareNumber(SecureInput($aPostData['fk_vessel'])); 	// benoetigen wird das ueberhaupt noch??
	$nIMO			= sqlPrepareNumber(SecureInput($aPostData['IMO']));			// dies hier ist entscheidend
	$sName			= SecureInput($aPostData['name']);
	$sName			= strtoupper($sName);
	$nYear			= sqlPrepareNumber(SecureInput($aPostData['year_of_building']));
	$nLength		= sqlPrepareNumber(SecureInput($aPostData['length']));
	$nWidth			= sqlPrepareNumber(SecureInput($aPostData['width']));

	$nSpeedPos = stripos((string) $aPostData['speed'], ',');					// Speed mit Komma oder Punkt erfasst?
	if ($nSpeedPos === false)
	{
		$nSpeed	= SecureInput($aPostData['speed']);					// Mit Punkt erfasst, einfach uebernehmen
	}
	else
	{
		$nSpeed	= sqlPrepareNumber(SecureInput($aPostData['speed']));	// Mit Komma erfasst, umsetzen fuer SQL
	}

	// wenn diese Felder disabled sind, dann muessen bei einem Update die Werte unveraendert bleiben (durch Selbstzuweisung)
	$nFlag			= isset($aPostData['fk_flag']) ? sqlPrepareNumber(SecureInput($aPostData['fk_flag'])) : 'fk_flag';
	$nType			= isset($aPostData['fk_type']) ? sqlPrepareNumber(SecureInput($aPostData['fk_type'])) : 'fk_type';
	$sEMail			= SecureInput($aPostData['eMail']); 
	$sSatPhone		= SecureInput($aPostData['SatPhone']);
	$sPuIId			= SecureInput($aPostData['PuI']);
	$sVesselTable	= 'lov_vessels';
	$sSql 			= "SELECT * FROM ". $sVesselTable ." WHERE IMO = ". $nIMO .";";	// wurden die Stammdaten des Schiffs geaendert?
	//ProtocN("MyVesselA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aOldVesselData	= $db->GetDBAssoc($sSql);
	unset($db);


//---
//- Vessel Base Data
//---
	if (is_array($aOldVesselData) && count($aOldVesselData) > 0)	// evtl. UPDATE vessel's base data
	{
		$nVesselID	= $aOldVesselData[1]['ID'];
		$bChanged 	= false;

		$aNewVesselData = [];									// fuer den Vergleich bauen wir einen Array auf
		$aNewVesselData['name'] 			= $sName;
		$aNewVesselData['year_of_Building'] = $nYear;
		$aNewVesselData['fk_type'] 			= $nType;
		$aNewVesselData['length'] 			= $nLength;
		$aNewVesselData['width'] 			= $nWidth;
		$aNewVesselData['speed'] 			= $nSpeed;
		$aNewVesselData['fk_flag'] 			= $nFlag;
		$aNewVesselData['eMail'] 			= $sEMail;
		$aNewVesselData['SatPhone'] 		= $sSatPhone;

		foreach ($aNewVesselData AS $sKey => $sValue)				// diese Werte vergleichen
		{
			if ($sKey != $sValue) 									// evtl fk_flag & fk_type
			{
			    if ($aOldVesselData[1][$sKey] != $sValue)
				{
					$bChanged = true;
					break;	
				}
			}
		} // foreach

		if ($bChanged) 
		{
			$sSql = "UPDATE 	". $sVesselTable ."  
						SET	 	name 				= '". $sName ."',
							 	year_of_Building 	= ". $nYear .",
							 	fk_type 			= ". $nType .",
							 	length 				= ". $nLength .",
							 	width 				= ". $nWidth .",
							 	speed 				= ". $nSpeed .",
							 	fk_flag 			= ". $nFlag .",
							 	eMail				= '". $sEMail ."',
							 	SatPhone			= '". $sSatPhone ."'
						WHERE 	IMO 				= ". $nIMO .";
			";
			//ProtocN("MyVesselA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

			if ($bSqlExecAUS == false)
			{
				$db 		= new db();
				$aDbResult	= $db->execute($sSql);
				unset($db);
				
				if ($aDbResult == false)
					return 0;

				WriteStProt("Table: Ships Base Data - IMO $nIMO changed");
			}
			else
				ProtocN("MyVesselA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		}
	}
	else															// INSERT vessel's base data 
	{
		$sSql = "INSERT INTO ". $sVesselTable ." 
							(	IMO,
								Name,
								year_of_Building,
								fk_type,
								length,
								width,
								speed,
								fk_flag,
								eMail,
								SatPhone,
								fk_creator
							) 
					VALUES 	(	
								". $nIMO .",
								'". $sName ."',
								". $nYear .",
								". $nType .",
								". $nLength .",
								". $nWidth .",
								". $nSpeed .",
								". $nFlag .",
								'". $sEMail ."',
								'". $sSatPhone ."',
								". $nClientID ."
							);";

		//ProtocN("MyVesselA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false) 
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			$nVesselID	= $db->insert_id();
			unset($db);

			if ($aDbResult == false)
				return 0;

			WriteStProt("Table: Ships Base Data - IMO $nIMO created");
		}
		else
			ProtocN("MyVesselA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	} // INSERT vessel's base data


//---
//- Client Vessel Data
//---
	$nBroker			= sqlPrepareNumber(SecureInput($aPostData['fk_broker']));
	$sCompany			= MSSqlRealEscapeString(SecureInput($aPostData['Company']));
	$sCompanyCO			= MSSqlRealEscapeString(SecureInput($aPostData['CompanyCO']));
	$sZipCode 			= SecureInput($aPostData['ZipCode']);
	$sTown				= SecureInput($aPostData['Town']);
	$sStreet			= SecureInput($aPostData['Street']);
	$sVatId				= SecureInput($aPostData['VatId']);
	$sBankname			= SecureInput($aPostData['Bankname']);
	$sBankaddress		= SecureInput($aPostData['Bankaddress']);
	$sAccount			= sqlPrepareNumber(SecureInput($aPostData['Account']));
	$sBankcode			= SecureInput($aPostData['Bankcode']);
	$sSWIFT				= SecureInput($aPostData['SWIFT']);
	$sIBAN				= SecureInput($aPostData['IBAN']);
	$sGuardName			= MSSqlRealEscapeString(SecureInput($aPostData['GuardName']));
	$sGuardCo			= SecureInput($aPostData['GuardCo']);
	$sGuardStreet		= SecureInput($aPostData['GuardStreet']);
	$sGuardZip			= SecureInput($aPostData['GuardZip']);
	$sGuardTown			= SecureInput($aPostData['GuardTown']);
	$sGuardCountry		= SecureInput($aPostData['GuardCountry']);
	$nAccess4			= SecureInput($aPostData['Access4']);
	$sEmailAlertCopy 	= SecureInput($aPostData['eMailAlertCopy']);

	$nAccess4 == "" || $nAccess4 == 0 ?$nAccess4 = 'null' : '';

	if ($nDsnr <= 0)
	{
		$sSql = "INSERT INTO client_vessels
									(	
										fk_client
										, fk_vessel
										, fk_broker
										, PuIID
										, GuardName
										, GuardCo
										, GuardStreet
										, GuardZip
										, GuardTown
										, GuardCountry
										, Company
										, CompanyCO
										, ZipCode 
										, Town
										, Street
										, VatId
										, Bankname
										, Bankaddress
										, Account
										, Bankcode
										, SWIFT
										, IBAN
										, Access4CompanyID
										, eMailAlertCopy
									) 
						VALUES 		(	
										". $nReederID ." 
										, ". $nVesselID ."
										, ". $nBroker ."
										, ". $sPuIId ."
										, '". $sGuardName ."'
										, '". $sGuardCo ."'
										, '". $sGuardStreet ."'
										, '". $sGuardZip ."'
										, '". $sGuardTown ."'
										, '". $sGuardCountry ."'
										, '". $sCompany ."'
										, '". $sCompanyCO ."'
										, '". $sZipCode  ."'
										, '". $sTown ."'
										, '". $sStreet ."'
										, '". $sVatId ."'
										, '". $sBankname ."'
										, '". $sBankaddress ."'
										, '". $sAccount ."'
										, '". $sBankcode ."'
										, '". $sSWIFT ."'
										, '". $sIBAN ."'
										, ". $nAccess4 ."
										, '". $sEmailAlertCopy ."'
									)
				;";
		//ProtocN("MyVesselA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			$nId		= $db->insert_id();
			unset($db);

			if ($aDbResult == false)
				return 0;

			WriteStProt("Table: ". $sLogTable ." ". $nId ." created");
		}
		else
			ProtocN("MyVesselA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		return $nId;
	}

	$sSql = "UPDATE 	client_vessels  
				SET 	fk_vessel 			= ". $nVesselID ."
						, fk_broker			= ". $nBroker ."
						, PuIID				= ". $sPuIId ."
						, GuardName			= '". $sGuardName ."'
						, GuardCo			= '". $sGuardCo ."'
						, GuardStreet		= '". $sGuardStreet ."'
						, GuardZip			= '". $sGuardZip ."'
						, GuardTown			= '". $sGuardTown ."'
						, GuardCountry		= '". $sGuardCountry ."'
						, Company			= '". $sCompany ."'
						, CompanyCO			= '". $sCompanyCO ."'
						, ZipCode			= '". $sZipCode  ."'
						, Town				= '". $sTown ."'
						, Street			= '". $sStreet ."'
						, VatId				= '". $sVatId ."'
						, Bankname			= '". $sBankname ."'
						, Bankaddress		= '". $sBankaddress ."'
						, Account			= '". $sAccount ."'
						, Bankcode			= '". $sBankcode ."'
						, SWIFT				= '". $sSWIFT ."'
						, IBAN				= '". $sIBAN ."'
						, Access4CompanyID	= ". $nAccess4 ."
						, eMailAlertCopy	= '". $sEmailAlertCopy ."'
				WHERE 	ID = ". $nDsnr .";";
	//ProtocN("MyVesselA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
			return 0;

		WriteStProt("Table: ". $sLogTable ." ". $nDsnr ." changed");
	}
	else
		ProtocN("MyVesselA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return 0;
} // SaveMe()


//---------------------------------------------------------------------------
//	- Name		:	DeleteMe												-	
//- Descript	:	client vessel als geloescht kennzeichnen (deaktivieren)	-
//- Args		:	(int)	 $nDsnr		- Datensatznummer					-
//- 			:	(int)	 $nUID		- User ID							-
//- Ret-Values	:	(string) $sRetValue	- Fehlertext oder leer wenn ok		-
//- created		:	  6.04.2011 - B. Fischer								-
//- changes		:															-
//---------------------------------------------------------------------------

function DeleteMe($nDsnr, $nUID)
{
	global $bSqlExecAUS;
	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");

	$sRetValue = "";
	$sSql = "UPDATE client_vessels SET deleted = CURRENT_TIMESTAMP, deletedBy = ".$nUID." WHERE ID = ". $nDsnr .";";
	//ProtocN("MyVesselsA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);
	}

	return $sRetValue;
} // DeleteMe()


//---------------------------------------------------------------------------
//	- Name		:	UnDeleteMe												-	
//- Descript	:	Loeschkennzeichnen entfernen	(aktivieren)			-
//- Args		:	(int)	 $nDsnr		- Datensatznummer					-
//- Ret-Values	:	(string) $sRetValue	- Fehlertext oder leer wenn ok		-
//- created		:	17.01.2013 - A.Bruckardt								-
//- changes		:															-
//---------------------------------------------------------------------------

function UnDeleteMe($nDsnr)
{
	global $bSqlExecAUS;
	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");

	$sRetValue = "";
	$sSql 		= "UPDATE client_vessels SET deleted = NULL, deletedBy = NULL WHERE ID = ". $nDsnr .";";
	//ProtocN("MyVesselsA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);
	}

	return $sRetValue;
} // UnDeleteMe()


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
//-					(int)	 $nReederID		- Reeder ID						-
//-					(string) $sBodyFunction - Body Funktion					-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.04.2011 - B. Fischer									-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//-					 2.10.2013 - B. Fischer									-
//-						- Separate Helpfiles je Role 						-
//-					 5.03.2014 - B. Fischer									-
//-						- Button 'Ships Base Data' + 'Edit all fields'		-
//-								ausgeblendet								-
//-					25.03.2014 - B. Fischer									-
//-						- GetPersonalContact()  eingebunden					-
//-					11.04.2014 - B. Fischer									-
//-						- Button 'Admin Set Help' eingebunden				-
//-					20.10.2014 - B. Fischer									-
//-						- $bMrqHelp, $bPmscHelp, $bSmHelp zugefuegt			-
//---------------------------------------------------------------------------

function OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile = "", $sMsg = "", $sWert = "", $sMenu = "", $nReceiveID, $nReederID, $sBodyFunction = "")
{
	//echo "	<body>\n";
	global $sBgColor;
	global $sBgColor2;
	global $position;
	global $bMrqHelp;
	global $bPmscHelp;
	global $bSmHelp;
	$nDefIdx = 1;
	$sRoleID = $_SESSION['Role'];									// Role ID merken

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
	echo "<table class='ohne_rahmen'>\n";

	echo "	<TR>\n";
	echo "		<TD class=ohne_rahmen>&nbsp;\n";

	if ($sMode != "edit" && $sMode != "insert") 
	{
		echo "			<input type='button' value='Back' class='button'  onclick=\"return funUnload_Me();\">\n";
	} 
	else 
	{
		echo "<input class='button' type=button value=Cancel onclick='return perform(\"cancel\", $sWert);'>\n";
		echo "<input class='button' type=button value=Save   onclick='return perform(\"save\", $sWert);'>\n";

		if ($sMode == 'insert')
			echo "<input class='button' type=button value='Clear all' onclick='return perform(\"insert\", $sWert);'>\n";
	}

	if ($nReederID > 0 && $aBerechtigung[$nBerID]['RW'] == 1) 
	{
		if ($sMode != "edit" && $sMode != "insert") 
		{
			echo "			<input type='button' value='Add new ship' class='button' onclick=\"javascript:perform('insert', 'wonder');\">\n";
		}
	}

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
	echo "		<TD class=ohne_rahmen height=40 valign=bottom>\n";
	echo "			<span class='title text_schatten' id='title'>&nbsp;&nbsp;". $sTitle ."</span>\n";
	echo "		</TD>\n";
	echo "	</TR>\n";
	echo "	<TR>\n";

	if ($sMsg != "")
	{
		echo "		<TD class=ohne_rahmen height=40px valign=bottom>\n";
		echo "			<span class=error id=error> ". $sMsg ." </span>\n";
		echo "		</TD>\n";
	}
	echo "	</TR>\n";
} // OwnHtmlBody()


//---------------------------------------------------------------------------
//- Name		:	SelectReeder											-
//- Descript	:	HTML Selectionsbox (DropDown) Reeder					-
//- Args		:	(int) 	 $nMenuID		- Menue ID						-
//-					(int) 	 $nReederID		- Reeder ID						-
//-					(string) $sOriginalFile	- Dieser Filename hier			-
//-					(string) $sActive		- Aktiv Kennzeichen				-
//- Ret-Values	:	keine (void)											-
//- created		:	15.01.2013 - A.Bruckardt								-
//- changes		:															-
//---------------------------------------------------------------------------

function SelectReeder($nMenuID, $nReederID, $sOriginalFile, $sActive)
{
	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)

	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		deleted IS NULL 
								AND activated IS NOT NULL 
								AND role = '" . CLIENT_REEDER . "' 
					ORDER BY	Name
				;";	
	//ProtocN("MyVesselsA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aDatas	= $db->GetDBAssoc($sSql);
	unset($db);
	//DebugArray($aDatas, "MyVesselsA - SelectReeder - aDatas");	// Debug Ausgabe

	echo "<TR><TD class='norm_text ohne_rahmen'> Select ship manager:\n";
	echo "<SELECT class='width_180px' name='reeder' id='reeder' onChange=\"self.location='". $sOriginalFile ."?B=". $nMenuID ."&amp;u=' + this.options[this.selectedIndex].value; return true;\">\n";
	echo "<OPTION value=''>&nbsp;</OPTION>\n";
	$bSelected = false;

	foreach ($aDatas AS $aData)
	{
		if ($nReederID == $aData['ID']) 
		{
			$sSelect = " selected";
			$bSelected = true;
		} 
		else 
			$sSelect = "";

		echo "<OPTION value='". $aData['ID'] ."' ". $sSelect ."> ". htmlentities((string) $aData['Name']) ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";

	if ($bSelected)
		OwnFilter($sActive, $sOriginalFile, $nMenuID);

	echo "</TD>\n";
	echo "</TR>\n";
} // SelectReeder()


//---------------------------------------------------------------------------
//- Name		:	ReadReeder												-
//- Descript	:	Reeder aus DB lesen										-
//-	Args		:	(int)	 $nReederID		- Reeder ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	15.01.2013 - A.Bruckardt								-
///- change		:															-
//---------------------------------------------------------------------------

function ReadReeder($nReederID)
{
	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		role = '" . CLIENT_REEDER . "' 
					AND 		ID = ". $nReederID ."
				;";	
	//ProtocN("MyVesselsA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aData[1]['Name'];
} // ReadReeder()


//---------------------------------------------------------------------------
//- Name		:	MakeIMOSelect											-
//- Descript	:	Autosuggest-Felder fuer IMO numbers						-
//-	Args		:	(int)	 $nKey			- Key (ID)						-
//-					(string) $sName			- Vessel Name					-
//-					(string) $sStyle		- Style							-
//-					(string) $sMode			- Modus							-
//-					(int)	 $nCol			- Columns						-
//-					(string) $sInputAdd		- Additional Input Info			-
//-					(bool)	 $bReadOnly		- Readonly						-
//- Ret-Values	:	keine (void)											-
//- created		:	15.01.2013 - A.Bruckardt								-
///- change		:															-
//---------------------------------------------------------------------------

function MakeIMOSelect($nKey, $sName, $sStyle, $sMode, $nCol, $sInputAdd = '', $bReadOnly = false)
{
	$aDatas = [];
    if ($sMode != "insert")
	{
		$sSql	= 	"	SELECT		*
						FROM		lov_vessels
						WHERE		ID = ". $nKey ."
					;";	
		//ProtocN("MyVesselsA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db  	= new db();
		$aDatas	= $db->GetDBAssoc($sSql);
		unset($db);
		//DebugArray($aDatas, "MyVesselsA - MakeIMOSelect - aDatas");	// Debug Ausgabe
	}

	$sValue = $aDatas[1]['IMO'] ?? '';
	echo "<TD colspan='". $nCol ."' class='td_ohneRahmen'>\n";
	echo "<div class='inputdiv'>\n";

	$sReadOnly = $bReadOnly ? "readonly='readonly'" : '';
	$sClass = $bReadOnly ? "class='background_inactive'" : '';

	printf("<input $sStyle $sClass $sReadOnly type='text' %s id='%s' name='%s' value='%s' maxlength='7' title='%s' autocomplete='off' onkeyup=\"ajax_showOptions(this,'%s',event, 'cc', ajax_call_back)\">\n",
		$sInputAdd, $sName, $sName, $sValue, $sValue, 'IMO');

	echo "<input type='hidden' id='fk_vessel' name='fk_vessel' value='". $nKey ."'>\n";		// Vessel ID
	echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
	echo '</div>';
	echo '</TD>';
} // MakeIMOSelect()


//---------------------------------------------------------------------------
//- Name		:	MakeVesselSelect										-
//- Descript	:	Autosuggest-Felder fuer Vessel Names					-
//-	Args		:	(int)	 $nKey			- Key (ID)						-
//-					(string) $sName			- Vessel Name					-
//-					(string) $sStyle		- Style							-
//-					(string) $sMode			- Modus							-
//-					(int)	 $nCol			- Columns						-
//-					(string) $sInputAdd		- Additional Input Info			-
//-					(bool)	 $bReadOnly		- Readonly						-
//- Ret-Values	:	keine (void)											-
//- created		:	15.01.2013 - A.Bruckardt								-
///- change		:															-
//---------------------------------------------------------------------------

function MakeVesselSelect($nKey, $sName, $sStyle, $sMode, $nCol, $sInputAdd = '', $bReadOnly = false)
{
	$aDatas = [];
    if ($sMode != "insert")
	{
		$sSql	= 	"	SELECT		lv.*
						FROM		lov_vessels		AS	lv
						WHERE		ID = ". $nKey ."
					;";	
		//ProtocN("MyVesselsA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db  	= new db();
		$aDatas	= $db->GetDBAssoc($sSql);
		unset($db);
		//DebugArray($aDatas, "MyVesselsA - MakeVesselSelect - aDatas");	// Debug Ausgabe
	}

	$sValue = $aDatas[1]['name'] ?? '';

	echo "<TD colspan='". $nCol ."' class='td_ohneRahmen' style='white-space:nowrap;'>\n";
	echo "<div class='inputdiv'>\n";

	$sReadOnly = $bReadOnly ? "readonly='readonly'" : '';
	$sClass = $bReadOnly ? "class='background_inactive'" : '';

	printf("<input $sStyle $sClass $sReadOnly type='text' %s id='%s' name='%s' value='%s' title='%s' autocomplete='off' onkeyup=\"ajax_showOptions(this,'%s',event, 'cc', ajax_call_back)\">\n",
		$sInputAdd, $sName, $sName, $sValue, $sValue, 'vessel');

	echo '</div>';
	echo '</TD>';
} // MakeVesselSelect()


//---------------------------------------------------------------------------
//- Name		:	SelectAccess4											-
//- Descript	:	HTML Selectionsbox (DropDown) Reeder Access				-
//- Args		:	(int) 	 $nAccessId		- Access ID						-
//-					(string) $sStyle		- Style							-
//-					(string) $sInputAdd		- Additional Input info			-
//-					(int)	 $nCol			- Columns						-
//-					(bool)	 $bReadOnly 	- Readonly						-
//- Ret-Values	:	keine (void)											-
//- created		:	12.07.2017 - A.Bruckardt								-
//- changes		:															-
//---------------------------------------------------------------------------

function SelectAccess4($nAccessId, $nReederID, $sStyle, $sInputAdd, $nCol, $bReadOnly = false)
{
	$sClass = null;
    $sSql	= 	"	SELECT		ID
								, Name
					FROM		lov_clients
					WHERE		deleted IS NULL
								AND activated IS NOT NULL
								AND role = '" . CLIENT_REEDER . "'
					ORDER BY	Name
				;";
	//ProtocN("MyVesselsA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	 = new db();
	$aAccess = $db->GetDBAssoc($sSql);
	unset($db);
	//DebugArray($aAccess, "MyVesselsA - ". __FUNCTION__ ." - ". __LINE__ ." - aAccess", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	echo "<TD colspan='". $nCol ."' class='td_ohneRahmen' style='white-space:nowrap;'>\n";
	echo "<SELECT class='width_250px ". $sClass ."' name='Access4' id='Access4'>\n";

	echo "<OPTION value=0>&nbsp;</OPTION>\n";						// Erstes Feld leer

	foreach ($aAccess AS $nKey => $aAccessEntry)
	{
		if ($nReederID == $aAccessEntry['ID'])						// Eigene ID
			continue;												//	uebergehen

		$nAccessId == $aAccessEntry['ID'] ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aAccessEntry['ID'] ."' ". $sSelect ."> ". $aAccessEntry['Name'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "</TD>\n";
} // SelectAccess4()


//---------------------------------------------------------------------------
//- Name		:	SelectBroker											-
//- Descript	:	Ausgabe der Selection (Dropdown) fuer Makler			-
//- Args		:	(int)	 $nOwnerID		- Client ID	Ship Manager		-
//- 				(int)	 $nBrokerID		- Client ID	Broker				-
//-					(string) $sInputAdd		- zB tabindex					-
//-					(int)	 $nCol			- Columns						-
//- Ret-Values	:	keine (void)											-
//- created		:	15.01.2013 - A.Bruckardt								-
//- change		:															-
//---------------------------------------------------------------------------

function SelectBroker($nOwnerID, $nBrokerID, $sInputAdd, $nCol)
{
	$sSql	= 	"	SELECT		lov_clients.ID
								, lov_clients.Name
					FROM		client_clients
					LEFT JOIN 	lov_clients
								ON lov_clients.ID = client_clients.fk_client
					WHERE		client_clients.fk_owner = ". $nOwnerID ."
								AND client_clients.deleted IS NULL
					ORDER BY	lov_clients.Name
				;";	
	//ProtocN("MyVesselsA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aBrokers	= $db->GetDBAssoc($sSql);
	unset($db);

	echo "<TD colspan='". $nCol ."' class='td_ohneRahmen' style='white-space:nowrap;'>\n";
	echo "<SELECT class='width_180px' name='fk_broker' id='fk_broker' $sInputAdd>\n";
	echo "<OPTION value=0>&nbsp;</OPTION>\n";						// Erstes Feld leer 

	foreach ($aBrokers AS $nKey => $aBroker)
	{
		$nBrokerID == $aBroker['ID'] ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aBroker['ID'] ."' ". $sSelect ."> ". $aBroker['Name'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";

//	// Verzweigung in die Master Data
//	// Auf Wunsch von Herrn Diegner entfernt
//	echo "<input class='button_border' type='button' value='new' name='vessels' onclick=\"javascript:perform('shiptypes','". $nId ."');\">\n";
	echo "</TD>\n";
} // SelectBroker()


//---------------------------------------------------------------------------
//- Name		:	SelectPuI												-
//- Descript	:	P&I Club auswaehlen										-
//- Args		:	(int)	 $nMenuID		- Menu ID						-
//-					(int)	 $nPuIID		- P&I ID						-
//-					(int)	 $nCol			- Columns						-
//-					(string) $InputAdd		- Add Input Info				-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(string) $sActive		- Aktiv Flag					-
//-					(int)	 $nDsnr			- Datensatz Nr					-
//-					(string) $sOriginalFile - Dieser Filename				-
//- Ret-Values	:	keine (void)											-
//- created		:	17.02.2014 - B. Fischer									-
//- change		:	20.02.2014 - B. Fischer									-
//-						- $nReederID zugefuegt. Reeder darf nur seine sehen	-
//-							und auch nur, wenn Approved						-
//-					29.04.2014 - B. Fischer									-
//-						- Kein Autosubmit mehr bei Selektion des PuI		-
//---------------------------------------------------------------------------

function SelectPuI($nMenuID, $nPuIId, $nCol, $sInputAdd, $nReederID, $sActive, $nDsnr, $sOriginalFile)
{
	$nCol = 2;
	$sSql	= 	"	SELECT		p.ID
								, p.PuIName
					FROM		PuI				AS	p
					WHERE		p.PuIActiv = 1
								AND p.Approved = 1
								AND ClientID = ". $nReederID ."
					ORDER BY	p.PuIName
				;";
	//ProtocN("MyVesselA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);	
	$db   = new db();
	$aPuI = $db->GetDBAssoc($sSql);
	unset($db);

	echo "<TD colspan='". $nCol ."' class='td_ohneRahmen' style='white-space:nowrap;'>\n";
	echo "<SELECT class='width_180px' name='PuI' id='PuI' ". $sInputAdd .">\n";
	echo "<OPTION value=0>&nbsp;</OPTION>\n";						// Erstes Feld leer 

	foreach ($aPuI AS $nKey => $aPuIEntry)
	{
		$nPuIId == $aPuIEntry['ID'] ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aPuIEntry['ID'] ."' ". $sSelect ."> ". $aPuIEntry['PuIName'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "</TD>\n";
} // SelectPuI()


//---------------------------------------------------------------------------
//- Name		:	OwnHtmlTabHeaderFoot									-
//- Descript	:	HTML Tab Header Ende									-
//- Args		:	(string) $sMode			- Modus							-
//-					(int)	 $nSeite		- Seiten Nr						-
//-					(int)	 $nReceiveID	- Receive ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	 1.07.2009 - B. Fischer									-
//- change		:															-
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
//- Name		:	SelectType												-
//- Descript	:	HTML Selectionsbox (DropDown) ship type					-
//- Args		:	(int)	 $nType			- Type ID						-
//-					(string) $sStyle		- Style							-
//-					(string) $sInputAdd		- Additional Input info			-
//-					(int)	 $nCol			- Columns						-
//-					(bool)	 $bReadOnly 	- Readonly						-
//- Ret-Values	:	keine (void)											-
//- created		:	 A.Bruckardt											-
//- changes		:	 														-
//---------------------------------------------------------------------------

function SelectType($nType, $sStyle, $sInputAdd, $nCol, $bReadOnly = false)
{
	if (false) 											// TODO  --- WAS IST DAS DENN ? :-(P
	{
		$sSql	= 	"	SELECT		*
						FROM		lov_ship_types
						WHERE		ID = ". $nType ."
					;";
	} 
	else 
	{
		$sSql	= 	"	SELECT		*
						FROM		lov_ship_types
						WHERE		deleted IS NULL
						ORDER BY	ShipType
					;";
	}	
	//ProtocN("MyVesselsA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aTypes	= $db->GetDBAssoc($sSql);
	unset($db);

	$sClass = $bReadOnly ? 'background_inactive' : '';
	$sDisabled = $bReadOnly ? 'disabled' : '';

	echo "<TD colspan='". $nCol ."' class='td_ohneRahmen' style='white-space:nowrap;'>\n";

	$sValue = '';
	reset($aTypes);

	foreach ($aTypes AS $nKey => $aType) 
	{
		if ($nType == $aType['ID']) 
		{
			$sValue = htmlentities((string) $aType['ShipType']);
			break;			
		}
	} // foreach

	$sInputType = $bReadOnly ? 'text' : 'hidden'; // Anzeige wenn readonly
	echo "<INPUT id='fk_type_ro' readonly='readonly' class='background_inactive' type='". $sInputType ."' value='". $sValue ."'>";

	$sStyle2 = $bReadOnly ? 'style=visibility:hidden;' : ''; // keine Anzeige wenn readonly
	echo "<SELECT class='width_180px ". $sClass ."' ". $sDisabled ." ". $sStyle2 ." name='fk_type' id='fk_type' title='' ". $sInputAdd ." onChange=\"CheckType(this.options[this.selectedIndex].value)\">\n";

	if (!$bReadOnly)
		echo "			<OPTION value=0>&nbsp;</OPTION>\n";		// Erstes Feld leer

	reset($aTypes);

	foreach ($aTypes AS $nKey => $aType)
	{
		$nType == $aType['ID'] ? $sSelect = " selected" : $sSelect = "";
		echo "			<OPTION value='". $aType['ID'] ."' ". $sSelect ." title='". $aType['ShipType'] ."'> ". $aType['ShipType'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
//	// Verzweigung in die Master Data
//	// Auf Wunsch von Herrn Diegner entfernt
//	echo "<input class='button_border' type='button' value='new' name='vessels' onclick=\"javascript:perform('shiptypes','". $nId ."');\">\n";
	echo "</TD>\n";
} // SelectType()


//---------------------------------------------------------------------------
//- Name		:	SelectFlag												-
//- Descript	:	HTML Selectionsbox (DropDown) flag (country)			-
//- Args		:	(int)	 $nCountry		- Country ID					-
//-					(string) $sStyle		- Style							-
//-					(string) $sInputAdd		- Additional Input 				-
//-					(int)	 $nCol			- Columns						-
//-					(string) $sFlagSize 	- Flaggen groesse				-
//-					(bool)	 $bReadOnly		- Readonly 						-
//- Ret-Values	:	(string) $sFlag			- Flagge						-
//- created		:	07.01.2013	- A.Bruckardt								-
//- changes		:	 														-
//---------------------------------------------------------------------------

function SelectFlag($nCountry, $sStyle, $sInputAdd, $nCol, $sFlagSize = 'small', $bReadOnly = false)
{
	if (false)  												// TODO  --- WAS IST DAS DENN ? :-(P
	{
		$sSql	= 	"	SELECT		*
						FROM		lov_countries
						WHERE		ID = ". $nCountry ."
					;";
	} 
	else 
	{
		$sSql	= 	"	SELECT		*
						FROM		lov_countries
						WHERE		active = 1
						ORDER BY	country
					;";
	}	
	//ProtocN("MyVesselsA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aCountries	= $db->GetDBAssoc($sSql);
	unset($db);

	$sDisabled = $bReadOnly ? 'disabled' : '';
	$sClass = $bReadOnly ? 'background_inactive' : '';

	echo "<TD colspan='". $nCol ."' class='td_ohneRahmen' $sStyle>\n";
	$sValue = '';
	reset($aCountries);

	foreach ($aCountries AS $nKey => $aCountry)	
	{
		if ($nCountry == $aCountry['ID']) {
			$sValue = htmlentities((string) $aCountry['country']);
			break;
		}
	} // foreach

	$sInputType = $bReadOnly ? 'text' : 'hidden'; 					// Anzeige wenn readonly
	echo "<INPUT id='fk_flag_ro' readonly='readonly' class='background_inactive' type='". $sInputType ."' value='". $sValue ."'>";
	$sStyle2 = $bReadOnly ? 'style=visibility:hidden;' : ''; // keine Anzeige wenn readonly
	echo "<SELECT ". $sDisabled ." ". $sStyle2 ." class='width_180px ". $sClass ."' name='fk_flag' id='fk_flag' ". $sInputAdd ." onChange=\"CheckFlag(this.options[this.selectedIndex].value, 'flag', 'small')\">\n";

	if (!$bReadOnly)
		echo "<OPTION value=0>&nbsp;</OPTION>\n";					// Erstes Feld leer
	$sFlag = '';
	reset($aCountries);

	foreach ($aCountries AS $nKey => $aCountry)
	{
		$sSelect = "";
		if ($nCountry == $aCountry['ID']) 
		{
			$sSelect = ' selected';
			$sFlag = $aCountry['flag'];
		}
		echo "<OPTION value='". $aCountry['ID'] ."' ". $sSelect ."> ". $aCountry['country'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "</TD>\n";
	return $sFlag;
} // SelectFlag()


//---------------------------------------------------------------------------
//- Name		:	ShowFlag												-
//- Descript	:	Anzeigen der Flagge										-
//- Args		:	(string) $sFlag		- Flagge (Filename)					-
//-					(string) $sStyle	- Style								-
//-					(string) $sFlagSize	- Flaggengroesse					-
//- Ret-Values	:	keine (void)											-
//- created		:	07.01.2013	- A.Bruckardt								-
//- changes		:	 6.03.2013 - B. Fischer									-
//-						- Vergroesserungseffekt (onmouseover) deaktiviert	-
//---------------------------------------------------------------------------

function ShowFlag($sFlag, $sStyle, $nCol, $sFlagSize = 'small')
{
	echo "<TD colspan='". $nCol ."' class='td_ohneRahmen' $sStyle>\n";

	if ($sFlag == "") 
	{
		echo "<img id='flag' src=\"images/spacer.gif\" title='' alt='' border=0></TD>\n";
	} 
	else 															// Tooltipp bauen
	{
		$sImg = "<img src=\"images/flags/medium/". $sFlag ."\" title=\"". $sFlag ."\" alt=\"". $sFlag ."\" border=0>";
		$sImg = htmlentities($sImg, ENT_QUOTES);
		$sOnMouseOver = "";
		echo "<img id='flag' src=\"images/flags/". $sFlagSize ."/". $sFlag ."\" title=\"". $sFlag ."\" alt=\"". $sFlag ."\" ". $sOnMouseOver ." border=0></TD>\n";
	}

	echo "</TD>\n";
} // ShowFlag()


//---------------------------------------------------------------------------
//- Name		:	OwnFilter												-
//- Descript	:	Filter (dropdown) fuer selektion der User Anzeige 		-
//- Args		:	(string) $sActiv		- Aktiv Kennzeichen				-
//-					(string) $sOriginalFile	- Dieser php Filename			-
//-					(int)	 $sMenuID		- Menu ID (Berechtigung)		-
//- Ret-Values	:	keine (void)											-
//- created		:	24.04.2012 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function OwnFilter($sActiv, $sOriginalFile, $nMenuID)
{
	$aActiv = ["active", "non active", "all"];
	echo "&nbsp;&nbsp;View: <SELECT name='active' id='active' onChange=\"javascript:FilterMe(this);\">\n";

	foreach ($aActiv AS $nKey => $sEntry)
	{
		$sEntry == $sActiv ? $sFilter = "selected" : $sFilter = "";
		echo "<OPTION value='". $sEntry ."' ". $sFilter ."> ". $sEntry ." </OPTION>\n";
	} // foreach

	echo "</SELECT>";
} // OwnFilter()


//---------------------------------------------------------------------------
//- Name		:	GetPuIData												-
//- Descript	:	P&I Daten aus DB lesen							 		-
//- Args		:	(int) $sPuIID		- P&I ID							-
//- Ret-Values	:	(array)	$aPuIData	- array mit P&I Daten aus DB		-
//- created		:	 3.03.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function GetPuIData($sPuIID)
{
	$sSql = "	SELECT	p.*
						, DATE_FORMAT(p.PuIFrom, '%d.%m.%Y')	AS	PIFrom
						, DATE_FORMAT(p.PuIUntil, '%d.%m.%Y')	AS	PIUntil

				FROM	PuI AS p
				WHERE	p.ID = ". $sPuIID ."
			;";
	//ProtocN("MyVesselsA: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aPuIData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aPuIData; 
} // GetPuIData()


?>