<?php

//---------------------------------------------------------------------------
//- Name	:	ContractGuardconB3.php										-
//- Descript:	Contract Alternative Guardcon Contact (Box 3) erfassen		-
//- created	:	23.11.2017 - B. Fischer										-
//- change	:	27.11.2017 - B. Fischer										-
//-					- ContractGuardconB3Save()				geaendert		-
//-				26.04.2018 - B. Fischer										-
//-					- $nContrRefId + $nDirekt zugefuegt						-
//-					- ContractGuardconB3Out()				geaendert		-
//-					- ContractGuardconB3Save()				geaendert		-
//-				 3.05.2018 - B. Fischer										-
//-					- ContractGuardconB3Out()				geaendert		-
//-					- ContractGuardconB3Save()				geaendert		-
//-				 7.05.2018 - B. Fischer										-
//-					- ContractGuardconB3Save()				geaendert		-
//-				19.06.2018 - B. Fischer										-
//-					- ContractGuardconB3Out()				geaendert		-
//-				 9.07.2018 - B. Fischer										-
//-					- ContractGuardconB3Save()				geaendert		-
//-					- ContractGuardconB3Out()				geaendert		-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ContractGuardconB3Out();
ContractGuardconB3Save();
*/


require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');									// Lib Funktionen
require_once('lib/email.php');										// Lib Funktionen

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)
$bEmailAUS 	 = false;												// email versand(Global)


// ShowGET();
// ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "ContractGuardconB3";							// Name HTML Funktion
$sJSFileName		= "Contracts";									// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "ContractGuardconB3";							// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nId				= $_GET['key'];									// Datensatznummer
$sTitle				= "Contract Guardcon Box 3";					// Fenstertitel
$nDefIdx			= 1;											// Default Index
$nPmscId			= 0;											// Default Pmsc Id
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$sChMode			= "";
$aTmpArg 			= [];										// Body Args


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

if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '')
	$nPmscId = $aUserData[$nDefIdx]['fk_company'];


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['u']) 		&& $_GET['u']		!= "" ? $nReederId		= $_GET['u'] 		: $nReederId	= 0;
isset($_GET['d']) 		&& $_GET['d']		!= "" ? $nDirekt		= $_GET['d'] 		: $nDirekt		= 0;
isset($_GET['c']) 		&& $_GET['c']		!= "" ? $nContrRefId	= $_GET['c'] 		: $nContrRefId	= 0;

isset($_POST['d']) 		&& $_POST['d']		!= "" ? $nDirekt		= $_POST['d'] 		: "";

$aTmpArg['ReederId'] = $nReederId;
$aTmpArg['Save']	 = 0;
$aTmpArg['Direkt']	 = $nDirekt;

$sTitle .= $nDirekt == 1 ? " + Box 20" : "";						// Titel erweitern

switch ($sMode)														// Modus auswerten
{
	case "Save":													// Speichern
		$aMsg = ContractGuardconB3Save($nReederId, $sRoleID, $_POST);	// Daten speichern
		$sMsg = $aMsg['Err'];										// Fehlertext uebernehmen
		$nId  = $aMsg['ID'];										// Insert ID uebernehmen
		//ProtocN("ContractGuardconB3: nId", $nId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		if ($aMsg['Err'] == "")
			$sMsg = "Guardcon Address saved.";
		$aTmpArg['Save'] = 1;
		break;
} // switch



//---
//- JavaScript
//---
$sJs =  "";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nId, "", "", "", $sBodyJSFileName, 95, $aTmpArg, 4);


ContractGuardconB3Out($aBerechtigung, $nBerID, $nMenuID, $sName, $nReederId, $sMode, $nId, $nDirekt, $nContrRefId, $_POST);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	ContractGuardconB3Out									-
//- Descript	:	Guardcon Box 3 Daten fuer Contract erfassen				-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Appl Name					-
//-					(int)	 $nReederId			- Reeder ID					-
//-					(string) $sMode				- Modus						-
//-					(int)	 $nID				- Datensatz ID				-
//-					(int)	 $nDirekt			- Direktaufruf				-
//-					(int)	 $nContrRefId		- Contract Ref Id			-
//-					(array)	 $aPostData			- POST Daten				-
//- Ret-Values	:	keine (void)											-
//- created		:	23.11.2017 - B. Fischer									-
//- change		:	26.04.2018 - B. Fischer									-
//-						- $nDirekt, $nContrRefId zugefuegt					-
//-					 3.05.2018 - B. Fischer									-
//-						- Box 20 eingebunden								-
//-					19.06.2018 - B. Fischer									-
//-						- Laenge Name Box 3 + 20 auf 85 Stellen erhoeht		-
//-					 9.07.2018 - B. Fischer									-
//-						- B3NameL1a zugefuegt								-
//---------------------------------------------------------------------------

function ContractGuardconB3Out($aBerechtigung, $nBerID, $nMenuID, $sName, $nReederId, $sMode, $nId, $nDirekt, $nContrRefId, $aPostData)
{
	$nReederID = null;
 $bReadOnly = null;
 $nDefIdx = 1;													// Default Index
	//ProtocN("ContractGuardconB3: nId", $nId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if (($nId > 0) && ($sMode != "Save"))
	{
		$nTyp = 2;
		$aBox3Data = GetGuardconAdrBox3($nReederID, $nTyp, 1, $nId);
		//DebugArray($aBox3Data, "ContractGuardconB3 - ". __FUNCTION__ ." - ". __LINE__ ." - aBox3Data", DEBUG_LOGFILE);	// Debugausgabe des Arrays
		$sBox3NameLine1 	= $aBox3Data[$nDefIdx]['Box3NameLine1'];
		$sBox3NameLine1a 	= $aBox3Data[$nDefIdx]['Box3NameLine1a'];
		$sBox3NameLine2 	= $aBox3Data[$nDefIdx]['Box3NameLine2'];
		$sBox3OfficeLine1 	= $aBox3Data[$nDefIdx]['Box3OfficeLine1'];
		$sBox3OfficeLine2 	= $aBox3Data[$nDefIdx]['Box3OfficeLine2'];
		$sBox3OfficeLine3 	= $aBox3Data[$nDefIdx]['Box3OfficeLine3'];

		$sBox20NameLine1 	= $aBox3Data[$nDefIdx]['Box20NameLine1'];
		$sBox20NameLine2 	= $aBox3Data[$nDefIdx]['Box20NameLine2'];
		$sBox20OfficeLine1 	= $aBox3Data[$nDefIdx]['Box20OfficeLine1'];
		$sBox20OfficeLine2 	= $aBox3Data[$nDefIdx]['Box20OfficeLine2'];
		$sBox20OfficeLine3 	= $aBox3Data[$nDefIdx]['Box20OfficeLine3'];
		$sBox20OfficeLine4 	= $aBox3Data[$nDefIdx]['Box20OfficeLine4'];
		$sBox20OfficeLine5 	= $aBox3Data[$nDefIdx]['Box20OfficeLine5'];
		$sBox20OfficeLine6 	= $aBox3Data[$nDefIdx]['Box20OfficeLine6'];
	}
	else
	{
		//DebugArray($aPostData, "ContractGuardconB3 - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
		$sBox3NameLine1 	= SecureInput($aPostData['B3NameL1']);
		$sBox3NameLine1a 	= SecureInput($aPostData['B3NameL1a']);
		$sBox3NameLine2 	= SecureInput($aPostData['B3NameL2']);
		$sBox3OfficeLine1 	= SecureInput($aPostData['B3OfficeL1']);
		$sBox3OfficeLine2 	= SecureInput($aPostData['B3OfficeL2']);
		$sBox3OfficeLine3 	= SecureInput($aPostData['B3OfficeL3']);

		$sBox20NameLine1 	= SecureInput($aPostData['B20NameL1']);
		$sBox20NameLine2 	= SecureInput($aPostData['B20NameL2']);
		$sBox20OfficeLine1 	= SecureInput($aPostData['B20OfficeL1']);
		$sBox20OfficeLine2 	= SecureInput($aPostData['B20OfficeL2']);
		$sBox20OfficeLine3 	= SecureInput($aPostData['B20OfficeL3']);
		$sBox20OfficeLine4 	= SecureInput($aPostData['B20OfficeL4']);
		$sBox20OfficeLine5 	= SecureInput($aPostData['B20OfficeL5']);
		$sBox20OfficeLine6 	= SecureInput($aPostData['B20OfficeL6']);
	}

	HTMLSpaceline("ohne_rahmen", 4, 1, 5);							// Leerzeile ausgeben (Abstand)
	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Box 3 - Line 1 (Name):", "or text_norm", "", 2);	// Label
	HtmlMakeInputField("B3NameL1", "text", "text_norm", $sBox3NameLine1, $bReadOnly, "", "size=42 maxlength=85", "", 2, "class='or text_table_header'");
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Box 3 - Line 2 (c/o):", "or text_norm", "", 2);	// Label
	HtmlMakeInputField("B3NameL1a", "text", "text_norm", $sBox3NameLine1a, $bReadOnly, "", "size=42 maxlength=85", "", 2, "class='or text_table_header'");
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Box 3 - Line 3 (Street):", "or text_norm", "", 2);// Label
	HtmlMakeInputField("B3OfficeL2", "text", "text_norm", $sBox3OfficeLine2, $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Box 3 - Line 4 (Zip):", "or text_norm", "", 2);	// Label
	HtmlMakeInputField("B3OfficeL1", "text", "text_norm", $sBox3OfficeLine1, $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Box 3 - Line 5 (Town):", "or text_norm", "", 2);	// Label
	HtmlMakeInputField("B3NameL2", "text", "text_norm", $sBox3NameLine2, $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Box 3 - Line 6 (Country):", "or text_norm", "", 2);// Label
	HtmlMakeInputField("B3OfficeL3", "text", "text_norm", $sBox3OfficeLine3, $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
	HtmlTrClose();													// TR schliessen

	if ($nDirekt == 1)
	{
		HTMLSpaceline("ohne_rahmen", 4, 1, 20);							// Leerzeile ausgeben (Abstand)
		HtmlTrOpen();													// TR Oeffnen
		HtmlMakeLabel("Box 20 - Line 1 (Name):", "or text_norm", "", 2);	// Label
		HtmlMakeInputField("B20NameL1", "text", "text_norm", $sBox20NameLine1, $bReadOnly, "", "size=42 maxlength=85", "", 2, "class='or text_table_header'");
		HtmlTrClose();													// TR schliessen

		HtmlTrOpen();													// TR Oeffnen
		HtmlMakeLabel("Box 20 - Line 2 (c/o):", "or text_norm", "", 2);	// Label
		HtmlMakeInputField("B20NameL2", "text", "text_norm", $sBox20NameLine2, $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
		HtmlTrClose();													// TR schliessen

		HtmlTrOpen();													// TR Oeffnen
		HtmlMakeLabel("Box 20 - Line 3 (Email):", "or text_norm", "", 2);// Label
		HtmlMakeInputField("B20OfficeL1", "text", "text_norm", $sBox20OfficeLine1, $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
		HtmlTrClose();													// TR schliessen

		HtmlTrOpen();													// TR Oeffnen
		HtmlMakeLabel("Box 20 - Line 4 (Tel):", "or text_norm", "", 2);// Label
		HtmlMakeInputField("B20OfficeL2", "text", "text_norm", $sBox20OfficeLine2, $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
		HtmlTrClose();													// TR schliessen

		HtmlTrOpen();													// TR Oeffnen
		HtmlMakeLabel("Box 20 - Line 5 (Street):", "or text_norm", "", 2);	// Label
		HtmlMakeInputField("B20OfficeL3", "text", "text_norm", $sBox20OfficeLine3, $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
		HtmlTrClose();													// TR schliessen

		HtmlTrOpen();													// TR Oeffnen
		HtmlMakeLabel("Box 20 - Line 6 (Zip):", "or text_norm", "", 2);	// Label
		HtmlMakeInputField("B20OfficeL4", "text", "text_norm", $sBox20OfficeLine4, $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
		HtmlTrClose();													// TR schliessen

		HtmlTrOpen();													// TR Oeffnen
		HtmlMakeLabel("Box 20 - Line 6 (Town):", "or text_norm", "", 2);// Label
		HtmlMakeInputField("B20OfficeL5", "text", "text_norm", $sBox20OfficeLine5, $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
		HtmlTrClose();													// TR schliessen

		HtmlTrOpen();													// TR Oeffnen
		HtmlMakeLabel("Box 20 - Line 7 (Country):", "or text_norm", "", 2);// Label
		HtmlMakeInputField("B20OfficeL6", "text", "text_norm", $sBox20OfficeLine6, $bReadOnly, "", "size=42 maxlength=45", "", 2, "class='or text_table_header'");
		HtmlTrClose();													// TR schliessen
	}

	HtmlMakeInputField("NewID", "hidden", "", $nId);				// Box 3 ID
	HtmlMakeInputField("d", "hidden", "", $nDirekt);				// Direkt aus Body des Contracts
	HtmlMakeInputField("c", "hidden", "", $nContrRefId);			// Contract Ref ID
} // ContractGuardconB3Out()


//---------------------------------------------------------------------------
//- Name		:	ContractGuardconB3Save									-
//- Descript	:	Speichern der Guardcon Box 3 Daten in die DB			-
//- Args		:	(int)	 $nReederID		- Reeder ID						-
//-					(array)	 $aPostData		- POST Daten					-
//- Ret-Values	:	(array)	 $aMsg			- Fehler Array					-
//- created		:	23.11.2017 - B. Fischer									-
//- change		:	27.11.2017 - B. Fischer									-
//-						- Update zugefuegt									-
//-					26.04.2018 - B. Fischer									-
//-						- Bei Direktaufruf auch Contract aendern			-
//-					 3.05.2018 - B. Fischer									-
//-						- Speichern Box 20 eingebunden						-
//-						- InsertContractNotice() eingebunden				-
//-					 7.05.2018 - B. Fischer									-
//-						- Separater Hinweis fuer Aenderung Box 3 / Box 20	-
//-						- SendEmailAlert() eingebunden						-
//-					 9.07.2018 - B. Fischer									-
//-						- Box3NameLine1a zugefuegt							-
//---------------------------------------------------------------------------

function ContractGuardconB3Save($nReederId, $sRoleID, $aPostData)
{
	$sNoticeText = null;
 global $bSqlExecAUS;
	global $bEmailAUS;												// Globaler Schalter fuer eMail versand
	$aMsg = [];												// Leeres Array
	$bBox3Changed  = false;											// Box 3 geaendert  - AUS
	$bBox20Changed = false;											// Box 20 geaendert - AUS

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
		DebugArray($aPostData, "ContractGuardconB3 - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

	$sBox3NameLine1 	= MSSqlRealEscapeString(SecureInput($aPostData['B3NameL1']));
	$sBox3NameLine1a 	= MSSqlRealEscapeString(SecureInput($aPostData['B3NameL1a']));
	$sBox3NameLine2 	= MSSqlRealEscapeString(SecureInput($aPostData['B3NameL2']));
	$sBox3OfficeLine1 	= MSSqlRealEscapeString(SecureInput($aPostData['B3OfficeL1']));
	$sBox3OfficeLine2 	= MSSqlRealEscapeString(SecureInput($aPostData['B3OfficeL2']));
	$sBox3OfficeLine3 	= MSSqlRealEscapeString(SecureInput($aPostData['B3OfficeL3']));

	$sBox20NameLine1 	= MSSqlRealEscapeString(SecureInput($aPostData['B20NameL1']));
	$sBox20NameLine2 	= MSSqlRealEscapeString(SecureInput($aPostData['B20NameL2']));
	$sBox20OfficeLine1 	= MSSqlRealEscapeString(SecureInput($aPostData['B20OfficeL1']));
	$sBox20OfficeLine2 	= MSSqlRealEscapeString(SecureInput($aPostData['B20OfficeL2']));
	$sBox20OfficeLine3 	= MSSqlRealEscapeString(SecureInput($aPostData['B20OfficeL3']));
	$sBox20OfficeLine4 	= MSSqlRealEscapeString(SecureInput($aPostData['B20OfficeL4']));
	$sBox20OfficeLine5 	= MSSqlRealEscapeString(SecureInput($aPostData['B20OfficeL5']));
	$sBox20OfficeLine6 	= MSSqlRealEscapeString(SecureInput($aPostData['B20OfficeL6']));

	if (($sBox3NameLine1 != "") ||
		($sBox3NameLine2 != "") ||
		($sBox3OfficeLine1 != "") ||
		($sBox3OfficeLine2 != "") ||
		($sBox3OfficeLine3 != ""))
		$bBox3Changed = true;

	if (($sBox20NameLine1 != "") ||
		($sBox20NameLine2 != "") ||
		($sBox20OfficeLine1 != "") ||
		($sBox20OfficeLine2 != "") ||
		($sBox20OfficeLine3 != "") ||
		($sBox20OfficeLine4 != "") ||
		($sBox20OfficeLine5 != "") ||
		($sBox20OfficeLine6 != ""))
		$bBox20Changed = true;

	if (SecureInput($aPostData['NewID']) > 0)
	{
		$sSql = 	"	UPDATE 	ContractAltGuardconB3
						SET		Box3NameLine1		=	'". $sBox3NameLine1 ."'
								, Box3NameLine1a	=	'". $sBox3NameLine1a ."'
								, Box3NameLine2		=	'". $sBox3NameLine2 ."'
								, Box3OfficeLine1	=	'". $sBox3OfficeLine1 ."'
								, Box3OfficeLine2	=	'". $sBox3OfficeLine2 ."'
								, Box3OfficeLine3	=	'". $sBox3OfficeLine3 ."'

								, Box20NameLine1	=	'". $sBox20NameLine1 ."'
								, Box20NameLine2	=	'". $sBox20NameLine2 ."'
								, Box20OfficeLine1	=	'". $sBox20OfficeLine1 ."'
								, Box20OfficeLine2	=	'". $sBox20OfficeLine2 ."'
								, Box20OfficeLine3	=	'". $sBox20OfficeLine3 ."'
								, Box20OfficeLine4	=	'". $sBox20OfficeLine4 ."'
								, Box20OfficeLine5	=	'". $sBox20OfficeLine5 ."'
								, Box20OfficeLine6	=	'". $sBox20OfficeLine6 ."'

						WHERE	ID = ". SecureInput($aPostData['NewID']) ."
					;";
	}
	else 
	{
		$sSql = 	"	INSERT INTO ContractAltGuardconB3
										(
											Box3NameLine1
											, Box3NameLine1a
											, Box3NameLine2
											, Box3OfficeLine1
											, Box3OfficeLine2
											, Box3OfficeLine3

											, Box20NameLine1
											, Box20NameLine2
											, Box20OfficeLine1
											, Box20OfficeLine2
											, Box20OfficeLine3
											, Box20OfficeLine4
											, Box20OfficeLine5
											, Box20OfficeLine6
										)
									VALUES
										(
											'". $sBox3NameLine1 ."'
											, '". $sBox3NameLine1a ."'
											, '". $sBox3NameLine2 ."'
											, '". $sBox3OfficeLine1 ."'
											, '". $sBox3OfficeLine2 ."'
											, '". $sBox3OfficeLine3 ."'

											, '". $sBox20NameLine1 ."'
											, '". $sBox20NameLine2 ."'
											, '". $sBox20OfficeLine1 ."'
											, '". $sBox20OfficeLine2 ."'
											, '". $sBox20OfficeLine3 ."'
											, '". $sBox20OfficeLine4 ."'
											, '". $sBox20OfficeLine5 ."'
											, '". $sBox20OfficeLine6 ."'
										)
						;";
	}

	if ($bSqlExecAUS == false) 										// Speichern aktiviert ?
	{
		if ($sSql != "")
		{
			$db 		= new db();									// Neues DB Object
			$aDbResult	= $db->execute($sSql);						// Query

			if (SecureInput($aPostData['NewID']) > 0)
				$aMsg['ID'] = SecureInput($aPostData['NewID']);
			else
				$aMsg['ID']	= $db->insert_id();							// Neue ID speichern
			unset($db);												// DB Object zerstoeren

			if ($aDbResult == false)								// Query fehler
			{
				ProtocN("ContractGuardconB3: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
				$sMsg = "ContractGuardconB3: Problems occurred when saving<br>";
			}
		}
	}
	else
	{
		ProtocN("ContractGuardconB3: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$aMsg['ID']	=  '49'; //'555123';
	}


//---
//- Contract aendern
//---
	if ((SecureInput($aPostData['d']) == 1) &&						// Box 3 Direkt aufgerufen
		(SecureInput($aPostData['c']) > 0))							//  aus bestehenden Contract
	{
		$sSqlContr = 	"	UPDATE 	Contracts
							SET		GuardconBox3ID		=	". $aMsg['ID'] ."
									, GuardconBox3Typ	=	2
							WHERE	ID = ". SecureInput($aPostData['c']) ."
						;";

		if ($bSqlExecAUS == false) 										// Speichern aktiviert ?
		{
			$db 		= new db();										// Neues DB Object
			$aDbResult	= $db->execute($sSqlContr);						// Query
			unset($db);												// DB Object zerstoeren

			if ($aDbResult == false)								// Query fehler
			{
				ProtocN("ContractGuardconB3: Problems occurred when saving", $sSqlContr, false, __FUNCTION__, __LINE__, "Err.log");
				$sMsg = "ContractGuardconB3: Problems occurred when saving<br>";
			}
			else 
			{
				if ($bBox3Changed == true && $bBox20Changed == true)
					$sNoticeText = "Guardcon: Box 3 + Box 20 has been changed";
				elseif ($bBox3Changed == true)
					$sNoticeText = "Guardcon: Box 3 has been changed";
				elseif ($bBox20Changed == true)
					$sNoticeText = "Guardcon: Box 20 has been changed";
				InsertContractNotice(SecureInput($aPostData['c']), $sNoticeText);

				if ($bEmailAUS == false)									// eMail aktiviert
				{
					$aAddArgs = [];									// Argumentenarray anlegen
					$aAddArgs['Text']	= $sNoticeText;						// Remark Text
					SendEmailAlert(16, SecureInput($aPostData['c']), "", $sRoleID, __FUNCTION__, __LINE__, $aAddArgs); 	// eMail Alert
				}
			}
		}
		else
			ProtocN("ContractGuardconB3: sSqlContr", $sSqlContr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	}

	return $aMsg;	
} // ContractGuardconB3Save()

?>