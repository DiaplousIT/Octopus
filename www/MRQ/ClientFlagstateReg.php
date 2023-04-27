<?php

//---------------------------------------------------------------------------
//- Name	:	ClientFlagstateReg.php										-
//- Descript:	Aufbau der HTML Page fuer Own Flagstate Regulations			-
//- created	:	12.12.2013 - B. Fischer										-
//- change	:	28.07.2014 - B. Fischer										-
//-					- ClientFlagstateRegOut()				geaendert		-
//-					- Titel geaendert										-
//-																			-
//- 			 7.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
GetMyFlagstateRegulations();
SaveFlagstateRegulations();
SelectCountry();
ShowValidFilter();
*/


require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');


//ShowGET();
//ShowPOST();


$bSqlExecAUS = false;												// speichern der Datensaetze (Global)


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "ClientFlagstateReg";							// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "ClientFlagstateReg";							// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nDsnr				= $_GET['key'];									// Client ID
$sListe				= $_GET['lst'];									// zugehoeriges Listenformular von dem der Aufruf stammt
$sTitle				= "Own flagstate certificates";					// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index
$sRoleID			= $_SESSION['Role'];							// Role ID 
$aValidFilter 		= ['all', 'valid', 'elapsed'];				// Valid Filter Array


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- HTML Ueberparameter auswerten
//---
isset($_POST['Validfilter'])	&& $_POST['Validfilter'] 	!= "" 	? $nValidfilter	= SecureInput($_POST['Validfilter'])	: $nValidfilter = 1;

isset($_GET['cl'])		&& $_GET['cl'] 		!= "" 	? $nClientId	= $_GET['cl']		: $nClientId = 0;
isset($_GET['r'])		&& $_GET['r'] 		!= "" 	? $sRoleID		= $_GET['r']		: "";


$aTmpArg['nValidfilter'] = $nValidfilter;


if ($sMode == "save")
	$sMsg = SaveFlagstateRegulations($_POST, $nDsnr, $nClientId);


//---
//- JavaScript
//---
$sJs =  "

			function funClientFlagstateDetails(mode, nKey)	
			{
				switch (mode) 
				{
					case 'cancel':									// Cancel Edits
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&lst=". $sListe ."&r=". $sRoleID ."&cl=". $nClientId ."';
						document.data.submit();
						break;

					case 'close':									// Close Window
						window.close();
						break;

					case 'edit':									// Edit Regulation
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&lst=". $sListe ."&r=". $sRoleID ."&cl=". $nClientId ."&key='+nKey+'';
						document.data.submit();
						break;

					case 'new':										// New Regulation
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&lst=". $sListe ."&r=". $sRoleID ."&cl=". $nClientId ."&key=0';
						document.data.submit();
						break;

					case 'save':									// Save Data
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&lst=". $sListe ."&r=". $sRoleID ."&cl=". $nClientId ."&key=". $nDsnr ."';
						document.data.submit();
						break;

					case 'upload':									// Do Upload
						return window.open('SimpleUpload.php?B=". $nMenuID ."&lst=". $sOriginalFile ."&filekat=FSR&client=". $nClientId ."&ro=". $sRoleID ."&key='+nKey+'&t=Flagstate', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=300');
						break;
				} // switch
			} // funClientFlagstateDetails()


			function OpenWindowShowFile(nMenuId, sPath, sFile, nFileTyp, nClientId)
			{
				sOpenFile = sPath+sFile;
				window.open(sOpenFile, 'Name');
			} // OpenWindowShowfile()


			function SetValidfilter()
			{
				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&lst=". $sListe ."&r=". $sRoleID ."&cl=". $nClientId ."';
				document.data.submit();
			} // SetValidfilter()


		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nDsnr, "", "", "", "", 100, $aTmpArg);
ShowValidFilter($aValidFilter, $nValidfilter);
ClientFlagstateRegOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $sRoleID, $nClientId, $nValidfilter, $nDsnr);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	ClientFlagstateRegOut									-
//- Descript	:	Flagstate Regulations anzeigen							-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Prog Name					-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(string) $sMode				- Modus						-
//-					(string) $sRoleID			- Role ID					-
//-					(int) 	 $nClientId			- Client ID					-
//-					(int)	 $nValidfilter		- Validfiler index			-
//-					(int) 	 $nDsnr				- Datensatznr				-
//- Ret-Values	:	keine (void)											-
//- created		:	12.12.2013 - B. Fischer									-
//- change		:	29.07.2014 - B. Fischer									-
//-						- Textaenderung regulation -> certificate			-
//---------------------------------------------------------------------------

function ClientFlagstateRegOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $sRoleID, $nClientId, $nValidfilter, $nDsnr)
{
	$nAnzTabs			= 4;
	$aUsedFlagstateIds	= [];
	$sAktDate  			= date('Ymd');
	$aFlagstateReg 		= GetMyFlagstateRegulations($nClientId, $nValidfilter);
	//DebugArray($aFlagstateReg, "aFlagstateReg");

	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "Flagstate");

	foreach($aFlagstateReg as $nFlagstateRegKey => $aFlagstateRegEntry)
	{
		if (in_array($aFlagstateRegEntry['FlagStateID'], $aUsedFlagstateIds) == false)	// ID noch nicht im Array
			$aUsedFlagstateIds[] = $aFlagstateRegEntry['FlagStateID'];

		$sCountry 	 = htmlentities((string) $aFlagstateRegEntry['Country'], ENT_QUOTES);
		$sFlag	  	 = "<img src='images/flags/tiny/". $aFlagstateRegEntry['Flag'] ."' title='". $aFlagstateRegEntry['Country'] ."' alt='". $aFlagstateRegEntry['Country'] ."' border='0'>";

		if ($aFlagstateRegEntry['RegUntilSort'] < $sAktDate)		// Veraltete Regulation
		{
			$sUntilColor = "color:#FF0000;";						// Farbe ROT
			$bNoButtons = true;										// Buttons Deaktivieren
		}
		else														// Aktuelle Regulation
		{
			$sUntilColor = "color:#000000;";						// Farbe Schwarz
			$bNoButtons = false;									// Buttons aktivieren
		}


//---
//- Neue Tabelle
//---
		HtmlTrOpen();																			// TR Oeffnen
		HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "State");	// Subtable oeffnen
		HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");											// Tab Spalten festlegen


//---
//- Flagstate
//---
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel($sCountry, "ohne_rahmen text_bold", "", 2);	// Country anzeigen
		HtmlMakeLabel($sFlag, "ohne_rahmen text_norm", "", 1);		// Flagge anzeigen

		if (($sMode != "edit") && 
			($sMode != "new") &&
			($nValidfilter != "2") &&
			($bNoButtons == false))
			HtmlMakeInputField("edit", "button", "button_border", "edit", true, "", "", "onclick=\"javascript:funClientFlagstateDetails('edit', '". $aFlagstateRegEntry['ID'] ."');\"", 1, "class='ohne_rahmen'");
		else
			HtmlLeerTd(1, "ohne_rahmen");							// Leeres Feld anzeigen

		HtmlTrClose();												// TR Schliessen


//---
//- From / Until
//---
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("From:", "ohne_rahmen text_norm");			// From Text anzeigen

		if (($sMode == "edit") && ($nDsnr == $aFlagstateRegEntry['ID']))
			HtmlMakeInputField("From", "text", "width_70px", $aFlagstateRegEntry['RegFrom'], false, "", "", "onchange=\"javascript:CheckDatum(this.value, this);\"", 1, "class='ohne_rahmen'");
		else
			HtmlMakeLabel($aFlagstateRegEntry['RegFrom'], "ohne_rahmen text_norm");				// From Datum anzeigen

		HtmlMakeLabel("Until:", "ohne_rahmen text_norm");			// Until Text anzeigen

		if (($sMode == "edit") && ($nDsnr == $aFlagstateRegEntry['ID']))
			HtmlMakeInputField("Until", "text", "width_70px", $aFlagstateRegEntry['RegUntil'], false, "", "", "onchange=\"javascript:CheckDatum(this.value, this);\"", 1, "class='ohne_rahmen'");
		else
			HtmlMakeLabel($aFlagstateRegEntry['RegUntil'], "ohne_rahmen text_norm", $sUntilColor);	// Until Datum anzeigen

		HtmlTrClose();												// TR Schliessen


//---
//- Uploaded Files
//---
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Flagstate certifcate:", "ohne_rahmen text_norm");
		$sPath = "uploads/FSR/". $nClientId ."/";
		$sSymbol = "";

		if ($aFlagstateRegEntry['RegFilename'] != "")
		{
			$sSymbol = GetExtensionSymbol($nMenuID, $sPath, $aFlagstateRegEntry['RegFilename']);
		}

		HtmlMakeLabel($sSymbol, "ohne_rahmen text_norm", "", 3);
		HtmlTrClose();												// TR Schliessen


//---
//- Upload
//---
		HtmlTrOpen();												// TR Oeffnen

		if (($sMode != "edit") && 
			($sMode != "new") &&
			($nValidfilter != "2") &&
			($bNoButtons == false))
			HtmlMakeInputField("UploadRegulation", "button", "button_border", "Upload certicate", true, "", "", "onclick=\"javascript:funClientFlagstateDetails('upload', '". $aFlagstateRegEntry['ID'] ."');\"", $nAnzTabs, "class='ohne_rahmen'");
		else
			HtmlLeerTd($nAnzTabs, "ohne_rahmen");					// Leeres Feld anzeigen

		HtmlTrClose();												// TR Schliessen


//---
//- Stat Tabelle ende
//---
		HtmlSubTableEnd();											// Subtable schliessen
		HtmlTrClose();												// TR Schliessen
	} // foreach

	if ($sMode == "new")
	{
		HtmlTrOpen();																			// TR Oeffnen
		HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "State");	// Subtable oeffnen
		HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");											// Tab Spalten festlegen

		HtmlTrOpen();												// TR Oeffnen
		SelectCountry($aUsedFlagstateIds);							// Flagstate auswaehlen
		HtmlTrClose();												// TR Schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("From:", "ohne_rahmen text_norm");			// From Text anzeigen
		HtmlMakeInputField("From", "text", "width_70px", "", false, "", "", "onchange=\"javascript:CheckDatum(this.value, this);\"", 1, "class='ohne_rahmen'");
		HtmlMakeLabel("Until:", "ohne_rahmen text_norm");			// Until Text anzeigen
		HtmlMakeInputField("Until", "text", "width_70px", "", false, "", "", "onchange=\"javascript:CheckDatum(this.value, this);\"", 1, "class='ohne_rahmen'");
		HtmlTrClose();												// TR Schliessen

		HtmlSubTableEnd();											// Subtable schliessen
		HtmlTrClose();												// TR Schliessen
	}
	HtmlSubTableEnd();
} // ClientFlagstateRegOut()


//---------------------------------------------------------------------------
//- Name		:	GetMyFlagstateRegulations								-
//- Descript	:	Flagstate Regulations aus DB lesen						-
//- Args		:	(int) 	 $nClientId		- Client ID						-
//-					(int)	 $nValidfilter	- Validfilter index				-
//- Ret-Values	:	(array)  $aFlagstateReg	- Array mit Flagstate Regulation-
//- created		:	12.12.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetMyFlagstateRegulations($nClientId, $nValidfilter)
{
	$sWhereAdd = "";
	$sAktDate  = date('Ymd');										// Aktuelles Datum

	switch ($nValidfilter)											// Validfilter auswerten
	{
		case 1:														// valid
			$sWhereAdd = " AND DATE_FORMAT(fsr.RegUntil, '%Y%m%d') > ". $sAktDate ." ";
			break;

		case 2:														// elapsed
			$sWhereAdd = " AND DATE_FORMAT(fsr.RegUntil, '%Y%m%d') < ". $sAktDate ." ";
			break;

		default:													// all
			break;
	} // switch

	$sSql = "	SELECT		fsr.ID
							, fsr.ClientID 
							, fsr.FlagStateID 
							, DATE_FORMAT(fsr.RegFrom, '%d.%m.%Y')		AS	RegFrom
							, DATE_FORMAT(fsr.RegUntil, '%d.%m.%Y')		AS	RegUntil
							, DATE_FORMAT(fsr.RegUntil, '%Y%m%d')		AS	RegUntilSort 
							, fsr.RegFilename							AS	RegFilename 
							, lc.country								AS	Country
							, lc.flag									AS	Flag
				FROM		FlagStateReg								AS	fsr 
				LEFT JOIN	lov_countries								AS	lc	ON	lc.ID = fsr.FlagStateID
				WHERE		ClientID = ". $nClientId ." 
							AND lc.active = 1
							AND lc.OwnFlagstateRegulations = 1
							". $sWhereAdd ."
				ORDER BY	fsr.FlagStateID, RegUntilSort
			;";
	//ProtocN("ClientFlagstateReg: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aFlagstateReg	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aFlagstateReg;
} // GetMyFlagstateRegulations()


//---------------------------------------------------------------------------
//- Name		:	SaveFlagstateRegulations								-
//- Descript	:	Speichern der Own Flagstate Regulation Daten			-
//- Args		:	(array) $aPostData		- POST Daten					-
//-					(int)	$nDsnr			- Datensatz Nr					-
//-					(int)	$nClientId		- Cliend ID						-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	13.12.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SaveFlagstateRegulations($aPostData, $nDsnr, $nClientId)
{
	global $bSqlExecAUS;
	$sMsg = "";

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData);										// Debugausgabe des Arrays
	}
	//protoc("nDsnr", $nDsnr);

	$sFrom	= sqlPrepareDate(SecureInput($aPostData['From']));
	$sUntil	= sqlPrepareDate(SecureInput($aPostData['Until']));

	if ($nDsnr > 0)													// Update
	{
		$sSql = "	UPDATE 	FlagStateReg
					SET		RegFrom 	= ". $sFrom ."
							, RegUntil	= ". $sUntil ."
					WHERE	ID = ". $nDsnr ."
				;";

	}
	else															// Insert
	{
		$sFlagstate = SecureInput($aPostData['SelFlagstate']);

		$sSql = "	INSERT INTO FlagStateReg
								(
									ClientID
									, FlagStateID
									, RegFrom
									, RegUntil
								)
							VALUES
								(
									". $nClientId ."
									, $sFlagstate
									, ". $sFrom ."
									, ". $sUntil ."
								)
					;";

	}
	//ProtocN("ClientFlagstateReg: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("ClientFlagstateReg: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "ClientFlagstateReg: Problems occurred when saving <br>";
		}
	}

	return $sMsg;
} // SaveFlagstateRegulations()


//---------------------------------------------------------------------------
//- Name		:	SelectCountry											-
//- Descript	:	Selektieren des Countries fuer Own Flagstate Regulation	-
//- Args		:	(array)	$aUsedFlagstateIds	- array mit Benutzten IDs	-
//- Ret-Values	:	keine (void)											-
//- created		:	13.12.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SelectCountry($aUsedFlagstateIds)
{
	$sWhereADd = null;
 //DebugArray($aUsedFlagstateIds, "aUsedFlagstateIds");
	$sIdListe = "";

	foreach ($aUsedFlagstateIds AS $aUsedFlagstateEntry)			// Alle benutzten Flagstate IDs
	{
		//protoc("aUsedFlagstateEntry", $aUsedFlagstateEntry);
		$sIdListe.= $aUsedFlagstateEntry.",";						// In String verpacken
	}

	$sIdListe = substr($sIdListe, 0, strlen($sIdListe) - 1);		// Letztes Komma wieder entfernen
	//protoc("sIdListe", $sIdListe);

	if ($sIdListe != "")
		$sWhereADd = " AND lc.ID NOT IN (". $sIdListe .") ";

	$sSql = "	SELECT		lc.ID
							, lc.country
				FROM		lov_countries		AS	lc	
				WHERE		lc.active = 1
							AND lc.OwnFlagstateRegulations = 1
							". $sWhereADd ."
				ORDER BY	lc.ID
			;";
	//ProtocN("ClientFlagstateReg: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aFlagstates	= $db->GetDBAssoc($sSql);
	unset($db);

	echo "<TD class='ohne_rahmen text_norm' colspan='4'> Validfilter: \n";

	if ((is_countable($aFlagstates) ? count($aFlagstates) : 0) > 0)									// Wenn Flagstates vorhanden
	{
		echo "<SELECT name='SelFlagstate' id='SelFlagstate'>\n";

		foreach ($aFlagstates AS $nKey => $aFlagstateEntry)			// Anzeigen
		{
			if (in_array($aFlagstateEntry['ID'], $aUsedFlagstateIds) == false)	// ID nicht im Array
				echo "<OPTION value='". $aFlagstateEntry['ID'] ."' ". $sSelect ."> ". $aFlagstateEntry['country'] ." </OPTION>\n";
		} // foreach

		echo "</SELECT>";
	}
	else															// Kein Flagstate, Hinweis ausgeben
		echo "<span style='color:#FF0000;'>There are no more Countries with own regulations left.</span>";

	echo "</TD>\n";
} // SelectCountry()


//---------------------------------------------------------------------------
//- Name		:	ShowValidFilter											-
//- Descript	:	Valid Filter Selektion (dropdown) anzeigen				-
//- Args		:	(array) $aValidFilter		- Filter Array				-
//-					(int)	$nValidfilter		- Selektierter Filter		-
//- Ret-Values	:	keine (void)											-
//- created		:	12.12.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ShowValidFilter($aValidFilter, $nValidfilter)
{

	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)
	echo "<TD class='ohne_rahmen text_norm'> Validfilter: \n";
	echo "<SELECT name='Validfilter' id='Validfilter' onChange=\"javascript:SetValidfilter(this.options[this.selectedIndex].value); return true;\">\n";

	foreach ($aValidFilter AS $nKey => $aFilterEntry)
	{
		$nKey == $nValidfilter ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $nKey ."' ". $sSelect ."> ". $aFilterEntry ." </OPTION>\n";
	} // foreach

	echo "</SELECT>";
	echo "</TD>\n";
} // ShowValidFilter()



?>