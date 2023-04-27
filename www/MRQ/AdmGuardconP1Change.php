<?php


//---------------------------------------------------------------------------
//- Name	: 	AdmGuardconP1Change.php										-
//- Descript:	Aendern der Guardcon Box Daten								-
//- created	:	20.09.2016 - B. Fischer										-
//- change	:	15.11.2016 - B. Fischer										-
//-					- AdmGuardconP1ChangeOut()				geaendert		-
//-					- SaveAdmGuardconP1Change()				geaendert		-
//-				21.04.2017 - B. Fischer										-
//-					- AdmGuardconP1ChangeOut()				geaendert		-
//-					- SaveAdmGuardconP1Change()				geaendert		-
//-				 9.05.2017 - B. Fischer										-
//-					- AdmGuardconP1ChangeOut()				geaendert		-
//-					- SaveAdmGuardconP1Change()				geaendert		-
//-				20.03.2019 - B. Fischer										-
//-					- AdmGuardconP1ChangeOut()				geaendert		-	
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---

/*
AdmGuardconP1ChangeOut();
SaveAdmGuardconP1Change();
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
$sName			= "AdmGuardconP1Change";							// Name HTML Funktion
$sHelpFile		= "AdmGuardconP1Change";							// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET["mode"];									// Modus uebernehmen
$nDsnr			= $_GET["key"];										// Datensatznummer
$sTitle			= "Guardcon Page 1 Change";							// Tabellentitel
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
//isset($_GET['fn']) 		&& $_GET['fn']		!= ""  ? $sRemoveFileName		= $_GET['fn'] 		: $sRemoveFileName	= "";

isset($_POST['ContractId'])	&& $_POST['ContractId'] 	!= "" ? $sContractId	= SecureInput($_POST['ContractId'])	: $sContractId = "";
$nContractRefId = $sContractId != "" ? GetContractRefIdByContractId($sContractId) : 0;
//ProtocN("AdmGuardconP1Change: nContractRefId", $nContractRefId, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

switch ($sMode)
{
	case "Save":
		$sMsg = SaveAdmGuardconP1Change($_POST);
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


			function Perform(sOriginalFile, nMenuId, sMode, nKey)
			{
				//alert('sOriginalFile=('+sOriginalFile+'), nMenuId=('+nMenuId+'), sMode=('+sMode+'), nKey=('+nKey+')');

				switch (sMode) 
				{
					case 'Back':
					case 'Cancel':
						document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'&key='+nKey+'';
						document.data.submit();
						break;

					case 'Edit':
					case 'Save':
					case 'SEL':
						document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'&key='+nKey+'';
						document.data.submit();
						break;
				} // switch
			} // Perform()


		";


//---
//- HTML Start Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);	// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nDsnr, "", "", "", "", 60, $aTmpArg, 6);

AdmGuardconP1ChangeOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sRoleID, $sMode, $nContractRefId, $sContractId);


//---
//- HTML End Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	AdmGuardconP1ChangeOut									-
//- Descript	:	Ausgabe der Guradcon Boxwahl und Dialogfelder			-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Appl Name					-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(string) $sRoleID			- Role ID					-
//-					(string) $sMode				- Modus						-
//-					(int)	 $nContractRefID	- Contract Ref ID			-
//-					(string) $sContractId		- Contract ID				-
//- Ret-Values	:	keine (void)											-
//- created		:	20.09.2016 - B. Fischer									-
//- change		:	15.11.2016 - B. Fischer									-
//-						- Box 10 zugefuegt									-
//-					21.04.2017 - B. Fischer									-
//-						- Box 5 P&I Club zugefuegt							-
//-					 9.05.2017 - B. Fischer									-
//-						- Box 8 Via Ports + Box 9 Emb Date zugefuegt		-
//-					20.03.2019 - B. Fischer									-
//-						- B20AdrL4 vergroessert (eMail)						-
//---------------------------------------------------------------------------

function AdmGuardconP1ChangeOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sRoleID, $sMode, $nContractRefId, $sContractId)
{
	$sReadOnly = null;
    $nAnzTabs = 6;
	$nDefIdx  = 1;
	$aGuardconData = [];

	$bReadOnly = ($sMode == "Edit") ? false : true;					// Schreibmodus festlegen

	HtmlEmptyTabColums($nAnzTabs, "or");							// Spalten formatieren
	HtmlTrOpen();													// TR Oeffnen

	HtmlMakeLabel("Contract ID:", "text_table_header", "", 1);		// Headline Filename Spalte
	HtmlMakeInputField("ContractId", "text", "", $sContractId, $sReadOnly, "", "", "onchange=\"javascript:Perform('". $sOriginalFile ."', '". $nMenuID ."', 'SEL', 0);\"", 2, "class='or text_table_header'");

	if ($nContractRefId > 0)
	{
		$aGuardconData = GetGuardconSpecialData($nContractRefId);	// Guardcon Special Daten aus DB holen
		//DebugArray($aGuardconData, "AdmGuardconP1Change - ". __FUNCTION__ ." - ". __LINE__ ." - aGuardconData");	// Debugausgabe des Arrays

		if ($sMode == "Edit")
			HtmlMakeInputField("Save",  "button", "button_small", "Save", true, "", "", "onclick=\"javascript:Perform('". $sOriginalFile ."', '". $nMenuID ."', 'Save', 0);\"", 1, "class='or text_table_header'");
		else
			HtmlMakeInputField("Edit",  "button", "button_small", "Edit", true, "", "", "onclick=\"javascript:Perform('". $sOriginalFile ."', '". $nMenuID ."', 'Edit', 0);\"", 1, "class='or text_table_header'");
	}

	HtmlLeerTd(($nAnzTabs - 4), "or");								// Headline Button Spalte
	HtmlTrClose();													// TR schliessen


//---
//- Contract gefunden - Boxen anzeigen
//---
	//ProtocN("AdmGuardconP1Change: nContractRefId", $nContractRefId, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($nContractRefId > 0)
	{
//---
//- Box 3  - Owners
//---
		HtmlMakeInputField("ContractRefId", "hidden", "", $nContractRefId, true, "", "", "", 1);

		HTMLSpaceline("ohne_rahmen", $nAnzTabs, 1, 5);				// Leerzeile ausgeben (Abstand)
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 3 - Name Line 1:", "text_norm", "", 2);	// Label
		HtmlMakeInputField("B3NameL1", "text", "text_norm", $aGuardconData[$nDefIdx]['Box3NameLine1'], $bReadOnly, "", "size=42 maxlength=90", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 3 - Name Line 2:", "text_norm", "", 2);	// Label
		HtmlMakeInputField("B3NameL2", "text", "text_norm", $aGuardconData[$nDefIdx]['Box3NameLine2'], $bReadOnly, "", "size=42 maxlength=90", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 3 - Office Line 1:", "text_norm", "", 2);// Label
		HtmlMakeInputField("B3OfficeL1", "text", "text_norm", $aGuardconData[$nDefIdx]['Box3OfficeLine1'], $bReadOnly, "", "size=42 maxlength=90", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 3 - Office Line 2:", "text_norm", "", 2);// Label
		HtmlMakeInputField("B3OfficeL2", "text", "text_norm", $aGuardconData[$nDefIdx]['Box3OfficeLine2'], $bReadOnly, "", "size=42 maxlength=90", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 3 - Office Line 3:", "text_norm", "", 2);// Label
		HtmlMakeInputField("B3OfficeL3", "text", "text_norm", $aGuardconData[$nDefIdx]['Box3OfficeLine3'], $bReadOnly, "", "size=42 maxlength=90", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen


//---
//- Box 4  - Contractors
//---
		HTMLSpaceline("ohne_rahmen", $nAnzTabs, 1, 5);				// Leerzeile ausgeben (Abstand)
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 4 - Name Line 1:", "text_norm", "", 2);	// Label
		HtmlMakeInputField("B4NameL1", "text", "text_norm", $aGuardconData[$nDefIdx]['Box4NameLine1'], $bReadOnly, "", "size=42 maxlength=90", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 4 - Name Line 2:", "text_norm", "", 2);	// Label
		HtmlMakeInputField("B4NameL2", "text", "text_norm", $aGuardconData[$nDefIdx]['Box4NameLine2'], $bReadOnly, "", "size=42 maxlength=90", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 4 - Office Line 1:", "text_norm", "", 2);// Label
		HtmlMakeInputField("B4OfficeL1", "text", "text_norm", $aGuardconData[$nDefIdx]['Box4OfficeLine1'], $bReadOnly, "", "size=42 maxlength=90", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 4 - Office Line 2:", "text_norm", "", 2);// Label
		HtmlMakeInputField("B4OfficeL2", "text", "text_norm", $aGuardconData[$nDefIdx]['Box4OfficeLine2'], $bReadOnly, "", "size=42 maxlength=90", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 4 - Office Line 3:", "text_norm", "", 2);// Label
		HtmlMakeInputField("B4OfficeL3", "text", "text_norm", $aGuardconData[$nDefIdx]['Box4OfficeLine3'], $bReadOnly, "", "size=42 maxlength=90", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen


//---
//- Box 5  - P&I Club
//---
		HTMLSpaceline("ohne_rahmen", $nAnzTabs, 1, 5);				// Leerzeile ausgeben (Abstand)
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 5 - P&I Club:", "text_norm", "", 2);		// Label
		HtmlMakeInputField("B5BIClub", "text", "text_norm", $aGuardconData[$nDefIdx]['Box5BIClub'], $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen


//---
//- Box 8 - Via Transit Ports
//---
		HTMLSpaceline("ohne_rahmen", $nAnzTabs, 1, 5);				// Leerzeile ausgeben (Abstand)
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 8 - Via Port 1:", "text_norm", "", 2);	// Label
		HtmlMakeInputField("B8ViaPort1", "text", "text_norm", $aGuardconData[$nDefIdx]['Box8ViaPort1'], $bReadOnly, "", "size=42 maxlength=50", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 8 - Via Port 2:", "text_norm", "", 2);	// Label
		HtmlMakeInputField("B8ViaPort2", "text", "text_norm", $aGuardconData[$nDefIdx]['Box8ViaPort2'], $bReadOnly, "", "size=42 maxlength=50", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 8 - Via Port 3:", "text_norm", "", 2);	// Label
		HtmlMakeInputField("B8ViaPort3", "text", "text_norm", $aGuardconData[$nDefIdx]['Box8ViaPort3'], $bReadOnly, "", "size=42 maxlength=50", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

//---
//- Box 9 - Time & Date of embarkation
//---
		HTMLSpaceline("ohne_rahmen", $nAnzTabs, 1, 5);				// Leerzeile ausgeben (Abstand)
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 9 - Time & Date of Emparkation:", "text_norm", "", 2);		// Label
		HtmlMakeInputField("B9EmbDate", "text", "text_norm", $aGuardconData[$nDefIdx]['EmbDate'], $bReadOnly, "", "size=8 maxlength=10", "", 1, "class='or text_table_header'");
		HtmlMakeLabel("- 12:00", "text_norm or", "", 1);			// Label
		HtmlMakeLabel("be careful when changing the date", "text_bold_rot or", "", 4);		// Label
		HtmlTrClose();												// TR schliessen


//---
//- Box 10  - Place of embarkation / disambarkation
//---
		HTMLSpaceline("ohne_rahmen", $nAnzTabs, 1, 5);				// Leerzeile ausgeben (Abstand)
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 10 - Embarkation:", "text_norm", "", 2);	// Label
		HtmlMakeInputField("B10EmbL1", "text", "text_norm", $aGuardconData[$nDefIdx]['Box10Emb1'], $bReadOnly, "", "size=42 maxlength=50", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 10 - Disembarkation:", "text_norm", "", 2);	// Label
		HtmlMakeInputField("B10DisembL1", "text", "text_norm", $aGuardconData[$nDefIdx]['Box10Disemb1'], $bReadOnly, "", "size=42 maxlength=50", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen


//---
//- Box 20  - Communication Details
//---
		HTMLSpaceline("ohne_rahmen", $nAnzTabs, 1, 5);				// Leerzeile ausgeben (Abstand)
		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 20 - Address Line 1 (Name):", "text_norm", "", 2);			// Label
		HtmlMakeInputField("B20AdrL1", "text", "text_norm", $aGuardconData[$nDefIdx]['Box20Line1'], $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 20 - Address Line 2 (Name):", "text_norm", "", 2);			// Label
		HtmlMakeInputField("B20AdrL2", "text", "text_norm", $aGuardconData[$nDefIdx]['Box20Line2'], $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 20 - Address Line 3 (Phone):", "text_norm", "", 2);			// Label
		HtmlMakeInputField("B20AdrL3", "text", "text_norm", $aGuardconData[$nDefIdx]['Box20Line3'], $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 20 - Address Line 4 (eMail):", "text_norm", "", 2);			// Label
		HtmlMakeInputField("B20AdrL4", "text", "text_norm", $aGuardconData[$nDefIdx]['Box20Line4'], $bReadOnly, "", "size=42 maxlength=134", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 20 - Address Line 5 (Town/Street):", "text_norm", "", 2);	// Label
		HtmlMakeInputField("B20AdrL5", "text", "text_norm", $aGuardconData[$nDefIdx]['Box20Line5'], $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen

		HtmlTrOpen();												// TR Oeffnen
		HtmlMakeLabel("Box 20 - Address Line 6 (Country):", "text_norm", "", 2);		// Label
		HtmlMakeInputField("B20AdrL6", "text", "text_norm", $aGuardconData[$nDefIdx]['Box20Line6'], $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
		HtmlLeerTd(($nAnzTabs - 4), "or");							// Headline Button Spalte
		HtmlTrClose();												// TR schliessen
	}
} // AdmGuardconP1ChangeOut()


//---------------------------------------------------------------------------
//- Name		:	SaveAdmGuardconP1Change									-
//- Descript	:	Guardcon Daten in DB speichern							-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	20.09.2016 - B. Fischer									-
//- change		:	15.11.2016 - B. Fischer									-
//-						- $sBox10EmbLine1 + $sBox10DisembLine1 zugefuegt	-
//-					21.04.2017 - B. Fischer									-
//-						- $sBox5BIClub zugefuegt							-
//-					 9.05.2017 - B. Fischer									-
//-						- $sBox8ViaPort1, $sBox8ViaPort2, $sBox8ViaPort3	-
//-							$sBox9EmbDate zugefuegt							-
//---------------------------------------------------------------------------

function SaveAdmGuardconP1Change($aPostData)
{
	global $bSqlExecAUS;
	$sMsg = "";														// Messagestring
	$sSql = "";
	$aGuardconData = [];

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
		DebugArray($aPostData, "AdmGuardconP1Change - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

	$nContractRefId 	= SecureInput($aPostData['ContractRefId']);
	$sBox3NameLine1 	= MSSqlRealEscapeString(SecureInput($aPostData['B3NameL1']));
	$sBox3NameLine2 	= MSSqlRealEscapeString(SecureInput($aPostData['B3NameL2']));
	$sBox3OfficeLine1 	= MSSqlRealEscapeString(SecureInput($aPostData['B3OfficeL1']));
	$sBox3OfficeLine2 	= MSSqlRealEscapeString(SecureInput($aPostData['B3OfficeL2']));
	$sBox3OfficeLine3 	= MSSqlRealEscapeString(SecureInput($aPostData['B3OfficeL3']));
	$sBox4NameLine1 	= MSSqlRealEscapeString(SecureInput($aPostData['B4NameL1']));
	$sBox4NameLine2 	= MSSqlRealEscapeString(SecureInput($aPostData['B4NameL2']));
	$sBox4OfficeLine1 	= MSSqlRealEscapeString(SecureInput($aPostData['B4OfficeL1']));
	$sBox4OfficeLine2 	= MSSqlRealEscapeString(SecureInput($aPostData['B4OfficeL2']));
	$sBox4OfficeLine3 	= MSSqlRealEscapeString(SecureInput($aPostData['B4OfficeL3']));
	$sBox5BIClub		= MSSqlRealEscapeString(SecureInput($aPostData['B5BIClub']));
	$sBox8ViaPort1		= MSSqlRealEscapeString(SecureInput($aPostData['B8ViaPort1']));	
	$sBox8ViaPort2		= MSSqlRealEscapeString(SecureInput($aPostData['B8ViaPort2']));	
	$sBox8ViaPort3		= MSSqlRealEscapeString(SecureInput($aPostData['B8ViaPort3']));	
	$sBox9EmbDate		= sqlPrepareDate(SecureInput($aPostData['B9EmbDate']), "12:00:00");			
	$sBox10EmbLine1	 	= MSSqlRealEscapeString(SecureInput($aPostData['B10EmbL1']));
	$sBox10DisembLine1	= MSSqlRealEscapeString(SecureInput($aPostData['B10DisembL1']));
	$sBox20Line1	 	= MSSqlRealEscapeString(SecureInput($aPostData['B20AdrL1']));
	$sBox20Line2	 	= MSSqlRealEscapeString(SecureInput($aPostData['B20AdrL2']));
	$sBox20Line3 	 	= MSSqlRealEscapeString(SecureInput($aPostData['B20AdrL3']));
	$sBox20Line4 	 	= MSSqlRealEscapeString(SecureInput($aPostData['B20AdrL4']));
	$sBox20Line5 	 	= MSSqlRealEscapeString(SecureInput($aPostData['B20AdrL5']));
	$sBox20Line6 	 	= MSSqlRealEscapeString(SecureInput($aPostData['B20AdrL6']));

	$aGuardconData 		= GetGuardconSpecialData($nContractRefId);	// DB Datensatz vorhanden
	//DebugArray($aGuardconData, "AdmGuardconP1Change - ". __FUNCTION__ ." - ". __LINE__ ." - aGuardconData", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	if ((is_countable($aGuardconData) ? count($aGuardconData) : 0) > 0)									// Update
	{
		$sSql = 	"	UPDATE 	GuardconSpecial
						SET		Box3NameLine1 	 	= '". $sBox3NameLine1 ."'
								, Box3NameLine2 	= '". $sBox3NameLine2 ."'
								, Box3OfficeLine1	= '". $sBox3OfficeLine1 ."'
								, Box3OfficeLine2	= '". $sBox3OfficeLine2 ."'
								, Box3OfficeLine3	= '". $sBox3OfficeLine3 ."'
								, Box4NameLine1		= '". $sBox4NameLine1 ."'
								, Box4NameLine2		= '". $sBox4NameLine2 ."'
								, Box4OfficeLine1	= '". $sBox4OfficeLine1 ."'
								, Box4OfficeLine2	= '". $sBox4OfficeLine2 ."'
								, Box4OfficeLine3	= '". $sBox4OfficeLine3 ."'
								, Box5BIClub		= '". $sBox5BIClub ."'
								, Box8ViaPort1		= '". $sBox8ViaPort1 ."'
								, Box8ViaPort2		= '". $sBox8ViaPort2 ."'
								, Box8ViaPort3		= '". $sBox8ViaPort3 ."'
								, Box9EmbDate		= ". $sBox9EmbDate ."
								, Box10Emb1			= '". $sBox10EmbLine1 ."'
								, Box10Disemb1		= '". $sBox10DisembLine1 ."'
								, Box20Line1		= '". $sBox20Line1 ."'
								, Box20Line2		= '". $sBox20Line2 ."'
								, Box20Line3		= '". $sBox20Line3 ."'
								, Box20Line4		= '". $sBox20Line4 ."'
								, Box20Line5		= '". $sBox20Line5 ."'
								, Box20Line6		= '". $sBox20Line6 ."'
						WHERE	ContractRefID = ". $nContractRefId ."
					;";
	}
	else 															// Insert
	{
		$sSql = 	"	INSERT INTO GuardconSpecial
									(
										ContractRefID
										, Box3NameLine1
										, Box3NameLine2
										, Box3OfficeLine1
										, Box3OfficeLine2
										, Box3OfficeLine3
										, Box4NameLine1
										, Box4NameLine2
										, Box4OfficeLine1
										, Box4OfficeLine2
										, Box4OfficeLine3
										, Box5BIClub
										, Box8ViaPort1
										, Box8ViaPort2
										, Box8ViaPort3
										, Box9EmbDate
										, Box10Emb1
										, Box10Disemb1
										, Box20Line1
										, Box20Line2
										, Box20Line3
										, Box20Line4
										, Box20Line5
										, Box20Line6
									)
								VALUES
									(
										". $nContractRefId ."
										, '". $sBox3NameLine1 ."'
										, '". $sBox3NameLine2 ."'
										, '". $sBox3OfficeLine1 ."'
										, '". $sBox3OfficeLine2 ."'
										, '". $sBox3OfficeLine3 ."'
										, '". $sBox4NameLine1 ."'
										, '". $sBox4NameLine2 ."'
										, '". $sBox4OfficeLine1 ."'
										, '". $sBox4OfficeLine2 ."'
										, '". $sBox4OfficeLine3 ."'
										, '". $sBox5BIClub ."'
										, '". $sBox8ViaPort1 ."'
										, '". $sBox8ViaPort2 ."'
										, '". $sBox8ViaPort3 ."'
										, ". $sBox9EmbDate ."
										, '". $sBox10EmbLine1 ."'
										, '". $sBox10DisembLine1 ."'
										, '". $sBox20Line1 ."'
										, '". $sBox20Line2 ."'
										, '". $sBox20Line3 ."'
										, '". $sBox20Line4 ."'
										, '". $sBox20Line5 ."'
										, '". $sBox20Line6 ."'
									)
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
				ProtocN("AdmGuardconP1Change: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
				$sMsg = "AdmGuardconP1Change: Problems occurred when saving<br>";
			}
		}
	}
	else
		ProtocN("AdmGuardconP1Change: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return 	$sMsg;
} // SaveAdmGuardconP1Change()


?>