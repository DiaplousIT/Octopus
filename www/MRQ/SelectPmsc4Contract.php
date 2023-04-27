<?php

//---------------------------------------------------------------------------
//- Name	:	SelectPmsc4Contract.php										-
//- Descript:	Popup Fenster fuer die Selektion eines PMSC					-
//- created	:	 4.12.2012 - B. Fischer										-
//- change	:	10.12.2012 - B. Fischer										-
//-					- cel.style.border='0px solid' zugefuegt				-
//-				11.12.2012 - B. Fischer										-
//-					- SelectedPmsc() TdBoardingEta + DropOffEta zugefuegt	-
//-				16.01.2013 - B. Fischer										-
//-					- SelectPmsc4ContractOut()		geaendert				-
//-					- Tabellenspalten umbenannt und verschoben				-
//-				25.11.2013 - B. Fischer										-
//-					- SelectPmsc4ContractOut()		geaendert				-
//-				27.11.2013 - B. Fischer										-
//-					- SelectPmsc4ContractOut()		geaendert				-
//-				16.12.2013 - B. Fischer										-
//-					- $nFlagId	zugefuegt									-
//-					- SelectPmsc4ContractOut()		geaendert				-
//-					- FlagStateRegNeeded()			zugefuegt				-
//-					- Anzeige / Hinweis im Titel, wenn Flagstate Reg needed	-
//-					- GetPmscIdWithFlagstateReg()	zugefuegt				-
//-					- FlagStateRegNeeded()	nach LIB verschoben				-
//-					- Additional costs + Minimum Teamsize aus Tab.entfernt	-
//-				 5.03.2014 - B. Fischer										-
//-					- SelectPmsc4ContractOut()		geaendert				-
//-				26.03.2014 - B. Fischer										-
//-					- GetPmscDaten()				geaendert				-
//-				11.04.2014 - B. Fischer										-
//-					- SelectPmsc4ContractOut()		geaendert				-
//-				 2.06.2014 - B. Fischer										-
//-					- SelectPmsc4ContractOut()		geaendert				-
//-				16.06.2014 - B. Fischer										-
//-					- GetPmscDaten()				geaendert				-
//-				10.09.2014 - B. Fischer										-
//-					- Ready to operate aus Tabelle entfernt					-
//-					- Erst Auswahl eines PMSC dann Liste darstellen			-
//-					- GetPmsc()						zugefuegt				-
//-					- SelectMyPmsc()				zugefuegt				-
//-					- GetPmscDaten()				geaendert				-
//-					- SelectPmsc4ContractOut()		geaendert				-
//-				18.09.2014 - B. Fischer										-
//-					- SelectPmsc4ContractOut()		geaendert				-
//-				14.10.2014 - B. Fischer										-
//-					- SetViewBoxStatus()			zugefuegt				-
//-					- SelectMyPmsc()				geaendert (Neu)			-
//-					- $nBoxStatus	zugefuegt								-
//-					- SelectPmsc4ContractOut() wird jetzt aus SelectMyPmsc()-
//-						aufgerufen. Ausgabe der PMSC erst unter die			-
//-						Klappboxen.											-
//-					- PmscHasFlagStateReg()			zugefuegt				-
//-				16.10.2014 - B. Fischer										-
//-					- SelectMyPmsc()				geaendert				-
//-																			-
//-				14.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
SelectPmsc4ContractOut();
GetPmsc();
GetPmscDaten();
GetPmscIdWithFlagstateReg();
PmscHasFlagStateReg();
SelectMyPmsc();
SetViewBoxStatus();
*/


require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$nRegion			= $_GET['key'];									// Region
$sName				= "ContractPmsc";								// Name HTML Funktion
$sJSFileName		= "SelectPmsc4Contract";						// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sTitle				= "PMSC";										// Tabellentitel
$sHelpFile			= "ContractPmsc";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$nDefIdx			= 1;											// Default Index
$nFlagId			= 0;

$aColumnheader	= ["Select", "PMSC", "Boarding Point", "Flagstate approval until", "Drop off Point", "Audited Transits offered"];
$aDbFields		= ["SelectPmsc", "PMSC", "port", "RegUntil", "dropoff", "AuditedTransits"];


//---
//- Userdaten festhalten
//---
$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);				// Userdaten in Array ablegen
$sRoleID	= $_SESSION['Role'];									// Role ID merken
if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '')
	$nReederID = $aUserData[$nDefIdx]['fk_company'];


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['f']) 		&& $_GET['f'] 		!= ""	? $nFlagId			= $_GET['f']		: $nFlagId 	= 0;
isset($_GET['orderby'])	&& $_GET['orderby'] != ""	? $sOrderBy			= $_GET['orderby']	: $sOrderBy = "PMSC";
isset($_GET['p'])		&& $_GET['p'] 		!= ""	? $nPmscId			= $_GET['p']		: $nPmscId 	= 0;
isset($_GET['vb'])		&& $_GET['vb'] 		!= "" 	? $nBoxStatus		= $_GET['vb']		: $nBoxStatus = 0;

$bFlagstateRegNeeded = FlagStateRegNeeded($nFlagId);


//---
//- JavaScript
//---
$sJs =  "";


//---
//- HTML Start Bereich erzeugen
//---
SetViewBoxStatus($nPmscId, $nBoxStatus, $nRegion, $nReederID);
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName, "PMSC_points");	// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "",	"", "", "", $sBodyJSFileName, 90);
$bFlagstateRegNeeded == 1 ? print("<TR><TD class='ohne_rahmen text_titel_rot_bold'>Flagstate regulations apply. Red marked PMSC do not comply.</TD></TR>\n") : "";


//---
//- Eigener Daten-/Tabellenbereich
//---
SelectMyPmsc($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $aDbFields, $nRegion, $nFlagId, $nReederID, $nPmscId, $aUseContract, $bFlagstateRegNeeded, $sOrderBy);



//---
//- HTML End Bereich erzeugen
//---
//HtmlTabHeaderFoot();
HtmlBodyFoot($sName);												// Body Ende
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	SelectPmsc4ContractOut									-
//- Descript	:	Ausgabe der PMSC Tabelle fuer Uebernahme in Contract	-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string	 $sName			- Prog.-Name					-
//-					(array)	 $sOriginalFile	- Dieses php file				-
//-					(array)  $aDbFields		- Datenbank Feldnamen (tab.namen)-
//-					(int)	 $nFlagId		- Flag State ID					-
//-					(int)	 $nRegion		- Region						-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(int)	 $nPmscId		- PMSC ID						-
//-					(array)	 $aUseContract	- Use Contract Array			-
//-					(int)	 $bFlagstateRegNeeded	- Flagstate Reg benoet.	-
//- Ret-Values	:	keine (void)											-
//- created		:	 5.12.2012 - B. Fischer									-
//- change		:	16.01.2013 - B. Fischer									-
//-						- Remark Button mit anzeigen						-
//-					25.11.2013 - B. Fischer									-
//-						- Parameter $aUseContract zugefuegt					-
//-					27.11.2013 - B. Fischer									-
//-						- Je nachdem, ob Terms fuer SO, PMSC zur Verfuegung	-
//-							stehen, werden das Contract Array aufgebaut		-
//-					16.12.2013 - B. Fischer									-
//-						- $nFlagId zugefuegt								-
//-						- $bFlagstateRegNeeded zugefuegt					-
//-						- GetPmscIdWithFlagstateReg() eingebunden			-
//-					 5.03.2014 - B. Fischer									-
//-						- Wenn Flagstate (rot) dann RegUntil ausblenden		-
//-					11.04.2014 - B. Fischer									-
//-						- Wenn keine Flagstate gesetzt sind, Spalte			-
//-							"Flagstate approval until" leer lassen			-
//-					 2.06.2014 - B. Fischer									-
//-						- Dropoff ID statt Boarding IDbei Remarkt uebergeben-
//-					10.09.2014 - B. Fischer									-
//-						- $nPmscId zugefuegt								-
//-					18.09.2014 - B. Fischer									-
//-						- MRQ Terms nur wenn welche vorhanden sind			-
//---------------------------------------------------------------------------

function SelectPmsc4ContractOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $aDbFields, $nRegion, $nFlagId, $nReederID, $nPmscId, $aUseContract, $bFlagstateRegNeeded, $sOrderBy)
{
	$nGroup		= 0;
	$aTermsSo	= [];											// leeres Array anlegen
	$aTermMrq	= [];											// leeres Array anlegen

	$aTermsSo   = GetTermsByCompanyId($nReederID, 0);				// SO Terms aus DB lesen
	$aTermMrq   = GetTermsByCompanyId(0, 0);						// MRQ Terms aus DB lesen
	echo "<script type='text/javascript'> var aUseContract = ". json_encode($aUseContract, JSON_THROW_ON_ERROR) ."; </script>";
	$aDbData = GetPmscDaten($nRegion, $nReederID, $nPmscId, $sOrderBy);		// PMSC Daten aus DB lesen

	if ($bFlagstateRegNeeded == true)
	{
		$aPmscWithFlagstate = GetPmscIdWithFlagstateReg($nFlagId);
	}

	foreach($aDbData AS $aDbEntry)									// Alle PMSC Daten auswerten
	{
		$bGroupHead = false;										// Group Head aus
		$aTermsPmsc = [];										// leeres Array anlegen

		HtmlTrOpen();												// TR Oeffnen

		if ($aDbEntry['ID'] != $nBoardingID) 
		{
			$nBoardingID = $aDbEntry['ID'];							// Boarding ID speichern
			$nGroup++;												// Group erhoehen
			$bGroupHead = true; 									// nur der erste Eintrag eines Boarding Points soll angezeigt werden
		}

		$aTermsPmsc = GetTermsByCompanyId($aDbEntry['fk_pmsc'], 0);	// PMSC Terms aus DB lesen

		foreach ($aDbFields AS $sFn)								// Alle Felder auswerten
		{
			$nId			= $aDbEntry['ID'];						// Cert ID
			$bCheckBox		= false;								// Checkbox true = Checkbox anzeigen 
			$bTextRed		= false;								// Textfarbe rot
			$sJS			= "";									// JavaScript String
			$sStyle2		= "";

			if ($nGroup % 2 == 0)
				$sStyleFirst = "background-color:Gainsboro;";
			else 
				$sStyleFirst = "background-color: #FFFFFF; ";

			$sFn != "" ? $sText = $aDbEntry[$sFn] : "";

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "AuditedTransits":
					if ($sText == '1')
						$sText = "<img src='images/ok.jpg' border=0>";
					else
						$sText = "<img src='images/nok.jpg' border=0>";

					$sStyle2 = "text-align:center;";
					break;

				case "AuditRate":
				case "MinTeamSize":
					$sStyle2 = "text-align:right;";
					break;

				case "cost":
				case "dropoff":
				case "port":
					$sStyle2 = "white-space:nowrap;";
					break;

				case "PMSC":
					$sStyle2 = "white-space:nowrap;";

					if ($bFlagstateRegNeeded == true)										// Flagstate benoetigt
						if (in_array($aDbEntry['fk_pmsc'], $aPmscWithFlagstate) == false)	// PMSC hat Flagstate
							$bTextRed = true;

					break;

				case "ready":
					if ($sText == '1')
						$sText = "<img src='images/GruenerPunkt16.png' border=0>";
					else
						$sText = "<img src='images/RoterPunkt16.png' border=0>";

					$sStyle2 = "text-align:center;";
					break;

				case "RegUntil":
					if ($bFlagstateRegNeeded == true)										// Flagstate benoetigt
					{
						if (in_array($aDbEntry['fk_pmsc'], $aPmscWithFlagstate) == false)	// PMSC hat Flagstate
							$sText = "";
					}
					else
						$sText = "";

					$sStyle2 = "text-align:center;";
					break;

				case "SelectPmsc":
					$nPmscHasFlagReg = PmscHasFlagStateReg($aDbEntry['fk_pmsc'], $nFlagId);
					$bCheckBox = true;

// Alle Terms vorhanden
					if (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&					// SO Terms vorhanden
						((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&					// UND PMSC Terms vorhanden
						((is_countable($aTermMrq) ? count($aTermMrq) : 0) > 0))						// UND MRQ Terms vorhanden
					{
						$aUseContr1 = $aUseContract;				// Array komplett uebernehmen
						echo "<script type='text/javascript'> var aUseContr1 = ". json_encode($aUseContr1, JSON_THROW_ON_ERROR) ."; </script>";
						$sJS = " onclick=\"SelectedPmsc(this, aUseContr1, '". $bFlagstateRegNeeded ."', '". $aDbEntry['RegUntil'] ."', '". $nPmscHasFlagReg ."');\"";
					}
// Nur SO Terms vorhanden
					elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&				// SO Terms vorhanden
							((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) == 0) &&			// ABER keine PMSC Terms vorhanden
							((is_countable($aTermMrq) ? count($aTermMrq) : 0) == 0))				// UND keine MRQ Terms vorhanden				
					{
						$aUseContr2 = ['', 'X', 'Ship Manager', 'X'];
						echo "<script type='text/javascript'> var aUseContr2 = ". json_encode($aUseContr2) ."; </script>";
						$sJS = " onclick=\"SelectedPmsc(this, aUseContr2, '". $bFlagstateRegNeeded ."', '". $aDbEntry['RegUntil'] ."', '". $nPmscHasFlagReg ."');\"";
					}
// Nur PMSC Terms vorhanden
					elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) == 0) &&				// Keine SO Terms vorhanden
							((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&				// ABER PMSC Terms vorhanden
							((is_countable($aTermMrq) ? count($aTermMrq) : 0) == 0))				// UND keine MRQ Terms vorhanden
					{
						$aUseContr3 = ['', 'X', 'X', 'PMSC'];
						echo "<script type='text/javascript'> var aUseContr3 = ". json_encode($aUseContr3) ."; </script>";
						$sJS = " onclick=\"SelectedPmsc(this, aUseContr3, '". $bFlagstateRegNeeded ."', '". $aDbEntry['RegUntil'] ."', '". $nPmscHasFlagReg ."');\"";
					}
// Nur MRQ Terms vorhanden
					elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) == 0) &&				// Keine SO Terms vorhanden
							((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) == 0) &&			// UND keine PMSC Terms vorhanden
							((is_countable($aTermMrq) ? count($aTermMrq) : 0) > 0))					// ABER MRQ Terms vorhanden
					{
						$aUseContr4 = ['', 'MRQ', 'X', 'X'];
						echo "<script type='text/javascript'> var aUseContr4 = ". json_encode($aUseContr4) ."; </script>";
						$sJS = " onclick=\"SelectedPmsc(this, aUseContr4, '". $bFlagstateRegNeeded ."', '". $aDbEntry['RegUntil'] ."', '". $nPmscHasFlagReg ."');\"";
					}
// Nur SO + PMSC Terms vorhanden
					elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&				// SO Terms vorhanden
							((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&				// UND PMSC Terms vorhanden
							((is_countable($aTermMrq) ? count($aTermMrq) : 0) == 0))				// ABER keine MRQ Terms vorhanden
					{
						$aUseContr5 = ['', 'X', 'Ship Manager', 'PMSC'];
						echo "<script type='text/javascript'> var aUseContr5 = ". json_encode($aUseContr5) ."; </script>";
						$sJS = " onclick=\"SelectedPmsc(this, aUseContr5, '". $bFlagstateRegNeeded ."', '". $aDbEntry['RegUntil'] ."', '". $nPmscHasFlagReg ."');\"";
					}
// Nur SO + MRQ Terms vorhanden
					elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) > 0) &&				// SO Terms vorhanden
							((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) == 0) &&			// ABER keine PMSC Terms vorhanden
							((is_countable($aTermMrq) ? count($aTermMrq) : 0) > 0))					// ABER MRQ Terms vorhanden
					{
						$aUseContr6 = ['', 'MRQ', 'Ship Manager', 'X'];
						echo "<script type='text/javascript'> var aUseContr6 = ". json_encode($aUseContr6) ."; </script>";
						$sJS = " onclick=\"SelectedPmsc(this, aUseContr6, '". $bFlagstateRegNeeded ."', '". $aDbEntry['RegUntil'] ."', '". $nPmscHasFlagReg ."');\"";
					}
// Nur PMSC + MRQ Terms vorhanden
					elseif (((is_countable($aTermsSo) ? count($aTermsSo) : 0) == 0) &&				// Keine SO Terms vorhanden
							((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) > 0) &&				// ABER kPMSC Terms vorhanden
							((is_countable($aTermMrq) ? count($aTermMrq) : 0) > 0))					// UND MRQ Terms vorhanden
					{
						$aUseContr7 = ['', 'MRQ', 'X', 'PMSC'];
						echo "<script type='text/javascript'> var aUseContr7 = ". json_encode($aUseContr7) ."; </script>";
						$sJS = " onclick=\"SelectedPmsc(this, aUseContr7, '". $bFlagstateRegNeeded ."', '". $aDbEntry['RegUntil'] ."', '". $nPmscHasFlagReg ."');\"";
					}

					$sStyle2 = "text-align:center;";
					break;

				default:
					$sStyle2 = "";
					break;
			} // switch

			$sStyle = $sStyleFirst . $sStyle2;

			if ($bCheckBox == true)
			{
				echo "<TD style=". $sStyle ." align=center><input type='checkbox' style=". $sStyle ." name='". $aDbEntry['port'] ."' id='". $nId .":". $aDbEntry['fk_pmsc'] .":". $aDbEntry['dropoff_ID'] .":". $aDbEntry['dropoff'] .":". $aDbEntry['PMSC'] ."' value='". $nId ."' ". $sJS ." ></TD>\n";
			}
			else
			{
				$sClass = $bTextRed == true ? "text_norm_rot" : "text_norm"; 
				HtmlMakeLabel($sText, $sClass, $sStyle);
			}
		} // foreach

		$sRemarkText = ltrim($aDbEntry['Remark']);
		$sRemarkText != "" ? $sRemarkStyle = "background-color:#00FF00;" : $sRemarkStyle = "";
		HtmlMakeInputField("Remark", "button", "button_border", "Remark", false, $sRemarkStyle, "", "onmouseover=\"Tip('". ConvertCR2JsCR(ConvertCR2HtmlCR($sRemarkText)) ."');\" onmouseout='UnTip();' onclick=\"javascript:Go2MyRemark('". $nMenuID ."', '". $aDbEntry['dropoff_ID'] ."');\"", 1, "style=". $sStyle ."");
		HtmlTrClose();												// TR Schliessen

		$nZeile++;													// Zeilenzaehler erhoehen
	} // foreach
} // SelectPmsc4ContractOut()


//---------------------------------------------------------------------------
//- Name		:	GetPmsc													-
//- Descript	:	PMSC aus der Region aus DB lesen						-
//- Args		:	(int)	 $nRegion	- Region Id							-
//-					(int)	 $nReederID	- Reeder ID							-
//- Ret-Values	:	(array)  $aPmsc		- Datenarray aus DB					-
//- created		:	10.09.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetPmsc($nRegion, $nReederID)
{
	$sSqlPmsc = "	SELECT		DISTINCT 
								p.fk_pmsc				AS	PmscID
								, lc.Name				AS	PmscName
					FROM		PMSC_points				AS	p 
					LEFT JOIN	lov_clients				AS	lc	ON lc.ID = p.fk_pmsc 
					LEFT JOIN	dropoffs				AS	do	ON do.fk_boarding = p.ID 
					LEFT JOIN	ReederPmsc				AS	rp	ON rp.PmscID = p.fk_pmsc
					WHERE		p.deleted IS NULL 
								AND do.deleted IS NULL 
								AND p.fk_region = ". $nRegion ."
								AND p.ready = 1
								AND rp.Aktiv = 1 
								AND rp.ReederID = ". $nReederID ."
								AND lc.activated IS NOT NULL
					ORDER BY	PmscName
				;";
	//ProtocN("SelectPmsc4Contract: sSqlPmsc", $sSqlPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aPmsc	= $db->GetDBAssoc($sSqlPmsc);
	unset($db);

	return $aPmsc;
} // GetPmsc()


//---------------------------------------------------------------------------
//- Name		:	GetPmscDaten											-
//- Descript	:	PMSC aus der Region aus DB lesen						-
//- Args		:	(int)	 $nRegion	- Region Id							-
//-					(int)	 $nReederID	- Reeder ID							-
//-					(int)	 $nPmscId	- PMSC ID							-
//-					(string) $sOrderBy	- Sort Reihenfolge					-
//- Ret-Values	:	(array)  $aDbData	- Datenarray aus DB					-
//- created		:	 5.12.2012 - B. Fischer									-
//- change		:	26.03.2014 - B. Fischer									-
//-						- Nur aktive/selektierte PMSC in der Tabelle		-
//-							ReederPmsc heranziehen							-
//-					16.06.2014 - B. Fischer									-
//-						- Nur aktivierte PMSC auswaehlen					-
//-					10.09.2014 - B. Fischer									-
//-						- $nPmscId zugefuegt								-
//---------------------------------------------------------------------------

function GetPmscDaten($nRegion, $nReederID, $nPmscId, $sOrderBy)
{
	$sOrder = null;
 switch ($sOrderBy)
	{
		case "PMSC":
			$sOrder = "PMSC, port, dropoff";
			break;
	} // switch

	$sSql = "	SELECT		p.* 
							, lc.Name				AS	PMSC 
							, do.ID					AS	dropoff_ID 
							, do.Name				AS	dropoff
							, do.AuditRate
							, do.AuditedTransits 
							, do.cost				AS	cost
							, do.MinTeamSize
							, do.Remarks 			AS	Remark
							, (SELECT DATE_FORMAT(RegUntil, '%d.%m.%Y') FROM FlagStateReg WHERE ClientID = p.fk_pmsc ORDER BY RegUntil DESC LIMIT 1) AS	RegUntil 

				FROM		PMSC_points				AS	p 
				LEFT JOIN	lov_clients				AS	lc	ON lc.ID = p.fk_pmsc 
				LEFT JOIN	dropoffs				AS	do	ON do.fk_boarding = p.ID 
				LEFT JOIN	ReederPmsc				AS	rp	ON rp.PmscID = p.fk_pmsc
				WHERE		p.deleted IS NULL 
							AND do.deleted IS NULL 
							AND p.fk_region = ". $nRegion ."
							AND p.ready = 1
							AND rp.Aktiv = 1 
							AND rp.ReederID = ". $nReederID ."
							AND lc.activated IS NOT NULL
							AND	p.fk_pmsc = ". $nPmscId ."
				ORDER BY	". $sOrder ."
			;";

	//ProtocN("SelectPmsc4Contract: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData;
} // GetPmscDaten()


//---------------------------------------------------------------------------
//- Name		:	GetPmscIdWithFlagstateReg								-
//- Descript	:	Ermitteln aller ID der PMSC mit Flagstate Regulations	-
//-						fuer eine Flag ID									-
//- Args		:	(int)	 $nFlagId				- Flag Id				-
//- Ret-Values	:	(array)  $aPmscWithFlagstate	- PMSC mit Flagstate Reg-
//- created		:	16.12.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetPmscIdWithFlagstateReg($nFlagId)
{
	$sAktDate  = date('Ymd');										// Aktuelles Datum
	$aPmscWithFlagstate = [];

	$sSql = "	SELECT		DISTINCT 
							fsr.ClientID 
				FROM		FlagStateReg		AS	fsr 
				WHERE		FlagStateID = ". $nFlagId ."
							AND DATE_FORMAT(fsr.RegUntil, '%Y%m%d') > ". $sAktDate ." 
				ORDER BY	fsr.ClientID
			;";
	//ProtocN("SelectPmsc4Contract: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	foreach ($aDbData AS $nKey => $aDbEntry)						// Assoziatives Array in einfaches Array
		$aPmscWithFlagstate[] = $aDbEntry['ClientID'];				// umwandeln

	return $aPmscWithFlagstate; 
} // GetPmscIdWithFlagstateReg()


//---------------------------------------------------------------------------
//- Name		:	PmscHasFlagStateReg										-
//- Descript	:	Pruefen, ob PMSC Flagstate Req erfuellt					-
//- Args		:	(int)	 $nPmscId	- PMSC ID							-
//-					(int)	 $nFlagId	- Flag Id							-
//- Ret-Values	:	(int)    $nRet		- 1 = Erfuellt / 0 = Erfuellt nicht	-
//- created		:	14.10.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function PmscHasFlagStateReg($nPmscId, $nFlagId)
{
	$sAktDate  = date('Ymd');										// Aktuelles Datum
	$sId = "";

	$sSql = "	SELECT		fsr.ID
				FROM		FlagStateReg AS fsr 
				LEFT JOIN	lov_countries AS lc ON lc.ID = fsr.FlagStateID 
				WHERE		ClientID = ". $nPmscId ." 
							AND fsr.FlagStateID = ". $nFlagId ."
							AND lc.active = 1 
							AND lc.OwnFlagstateRegulations = 1 
							AND DATE_FORMAT(fsr.RegUntil, '%Y%m%d') > ". $sAktDate ."  
			;";
	//ProtocN("SelectPmsc4Contract: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $sId);
	unset($db);

	$nRet = $sId == "" ? 0 : 1;
	return $nRet;
} // PmscHasFlagStateReg()


//---------------------------------------------------------------------------
//- Name		:	SelectMyPmsc											-
//- Descript	:	PMSC auswaehlen											-
//-																			-
//- Hinweis		:	SelectPmsc4ContractOut() wird jetzt von hier aufgerufen	-
//-																			-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuId		- Menue ID						-
//-					(string	 $sName			- Prog.-Name					-
//-					(array)	 $sOriginalFile	- Dieses php file				-
//-					(array)  $aDbFields		- Datenbank Feldnamen (tab.namen)-
//-					(int)	 $nRegion		- Region						-
//-					(int)	 $nFlagId		- Flag State ID					-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(int)	 $nPmscId		- PMSC ID						-
//-					(array)	 $aUseContract	- Use Contract Array			-
//-					(int)	 $bFlagstateRegNeeded	- Flagstate Reg benoet.	-
//-					(string) $sOrderBy		- Sortierreihenfolge			-
//- Ret-Values	:	keine (void)											-
//- created		:	14.10.2014 - B. Fischer									-
//- change		:	16.10.2014 - B. Fischer									-
//-						- Wenn keine Terms vorhanden, PMSC nicht anzeigen	-
//---------------------------------------------------------------------------

function SelectMyPmsc($aBerechtigung, $nBerID, $nMenuId, $sName, $sOriginalFile, $aDbFields, $nRegion, $nFlagId, $nReederID, $nPmscId, $aUseContract, $bFlagstateRegNeeded, $sOrderBy)
{
	$aColumnheader	= ["Select", "PMSC", "Boarding Point", "Flagstate approval until", "Drop off Point", "Audited Transits offered"];
	$aDbFields		= ["SelectPmsc", "PMSC", "port", "RegUntil", "dropoff", "AuditedTransits"];
	$nCols = count($aDbFields);

	$aTermsSo   = GetTermsByCompanyId($nReederID, 0);				// SO Terms aus DB lesen
	$aTermMrq   = GetTermsByCompanyId(0, 0);						// MRQ Terms aus DB lesen
	$aPmsc = GetPmsc($nRegion, $nReederID);

	if ($bFlagstateRegNeeded == true)
	{
		$aPmscWithFlagstate = GetPmscIdWithFlagstateReg($nFlagId);
	}

	HtmlSubTableStart($nCols, "width_100pr ohne_rahmen");			// Subtable start
	HtmlTrOpen();													// TR oeffnen

	if ((is_countable($aPmsc) ? count($aPmsc) : 0) > 0)											// PMSC vorhanden ?
	{
		foreach ($aPmsc AS $nPmscKey => $aPmscValue)
		{
			$aTermsPmsc = GetTermsByCompanyId($aPmscValue['PmscID'], 0);	// PMSC Terms aus DB lesen

			if (((is_countable($aTermsSo) ? count($aTermsSo) : 0) == 0) &&
				((is_countable($aTermMrq) ? count($aTermMrq) : 0) == 0) &&
				((is_countable($aTermsPmsc) ? count($aTermsPmsc) : 0) == 0))
				continue;

			HtmlTrOpen();											// TR oeffnen
			$bTextRed		= false;								// Textfarbe rot

			if (in_array($aPmscValue['PmscID'], $aPmscWithFlagstate) == false)	// PMSC hat Flagstate
				$bTextRed = true;
			$sClass = $bTextRed == true ? "ohne_rahmen text_bold_rot" : "ohne_rahmen text_bold"; 

			if ($_SESSION['SelectPmsc4Contract'][$aPmscValue['PmscID']]['OnOff'] == 1)
			{
				$nViewBox = 0;
				$sJs = "onclick=\"javascript:SelView('". $nMenuId ."', '". $sOriginalFile ."', '". $nRegion ."', '". $nReederID ."', '". $nFlagId ."', '". $aPmscValue['PmscID'] ."', '". $nViewBox ."');\"";
				$sButtonText = "<img src='images/MinusButton.png' height='30px' border='0' ". $sJs .">";

				HtmlMakeLabel($sButtonText, "ohne_rahmen width_10px", "", 1);
				HtmlMakeLabel($aPmscValue['PmscName'], $sClass, "", $nCols);
				HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "wrap", 1, "", "", false, false, false);
				SelectPmsc4ContractOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $aDbFields, $nRegion, $nFlagId, $nReederID, $nPmscId, $aUseContract, $bFlagstateRegNeeded, $sOrderBy);
				HtmlTabHeaderFoot();								// Tabellenheader Ende
				HTMLSpaceline("ohne_rahmen", 10, 1, 10);			// Leerzeile ausgeben (Abstand)
			}
			else
			{
				$nViewBox = 1;
				$sJs = "onclick=\"javascript:SelView('". $nMenuId ."', '". $sOriginalFile ."', '". $nRegion ."', '". $nReederID ."', '". $nFlagId ."', '". $aPmscValue['PmscID'] ."', '". $nViewBox ."');\"";
				$sButtonText = "<img src='images/PlusButton.png' height='30px' border='0' ". $sJs .">";
				HtmlMakeLabel($sButtonText, "ohne_rahmen width_10px", "", 1);
				HtmlMakeLabel($aPmscValue['PmscName'], $sClass, "", $nCols);
			}

			HtmlTrClose();											// TR oeffnen
		} // foreach
	}
	else															// Kein PMSC vorhanden
	{
		HtmlTrOpen();												// TR oeffnen
		echo "<TD colspan='4' class='ohne_rahmen text_norm'>No PMSC available</TD>\n";	
		HtmlTrClose();												// TR oeffnen
	}

	HtmlSubTableEnd();												// Subtable Ende
} // SelectMyPmsc()


//---------------------------------------------------------------------------
//- Name		:	SetViewBoxStatus										-
//- Descript	:	Speichern des Status der PMSC Boxen						-
//- Args		:	(int)	 $nPmscId		- PMSC ID						-
//-					(int)	 $nBoxStatus	- Box Status					-
//-					(int)	 $nRegion		- Region ID						-
//-					(int)	 $nReederID		- Reeder ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	14.10.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SetViewBoxStatus($nPmscId, $nBoxStatus, $nRegion, $nReederID)
{
	$aPmsc = GetPmsc($nRegion, $nReederID);

	foreach ($aPmsc AS $aPmscEntry)
	{
		if ($nPmscId == $aPmscEntry['PmscID'])
			$_SESSION['SelectPmsc4Contract'][$aPmscEntry['PmscID']]['OnOff'] = $nBoxStatus;
		else
			$_SESSION['SelectPmsc4Contract'][$aPmscEntry['PmscID']]['OnOff'] = 0;
	} // foreach
} // SetViewBoxStatus()


//---------------------------------------------------------------------------
//- Name		:	xSelectMyPmsc											-
//- Descript	:	PMSC auswaehlen											-
//- Args		:	(int)	 $nMenuId		- Menu ID						-
//-					(int)	 $nPmscId		- PMSC ID						-
//-					(int)	 $nRegion		- Region ID						-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(int)	 $nFlagId		- Flag Id						-
//- Ret-Values	:	keine (void)											-
//- created		:	10.09.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function xSelectMyPmsc($nMenuId, $nPmscId, $nRegion, $nReederID, $nFlagId)
{
	$aPmsc = GetPmsc($nRegion, $nReederID);
	DebugArray($aPmsc, "SelectPmsc4Contract - SelectPmsc - aPmsc");

	HtmlTrOpen();													// TR oeffnen

	if ((is_countable($aPmsc) ? count($aPmsc) : 0) > 0)
	{
		echo "<TD colspan='4' class='ohne_rahmen text_norm'>Select PMSC: \n";
		echo "<SELECT name='Pmsc' id='Pmsc' onchange=\"javascript:SelPmsc(this, '". $nMenuId ."', '". $nRegion ."', '". $nFlagId ."'); return true;\">\n";
		echo "<OPTION value=0> </OPTION>\n";

		foreach ($aPmsc AS $nPmscKey => $aPmscValue)
		{
			$aPmscValue['PmscID'] == $nPmscId ? $sSelect = " selected" : $sSelect = "";
			echo "<OPTION value='". $aPmscValue['PmscID'] ."' ". $sSelect ."> ". $aPmscValue['PmscName'] ."</OPTION>\n";
		} // foreach

		echo "</SELECT>\n";
		echo "</TD>\n";
	}
	else
		echo "<TD colspan='4' class='ohne_rahmen text_norm'>No PMSC available</TD>\n";	

	HtmlTrClose();													// TR oeffnen
} // xSelectMyPmsc()


?>