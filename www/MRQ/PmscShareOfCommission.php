<?php

//---------------------------------------------------------------------------
//- Name	: 	PmscShareOfCommission.php									-
//- Descript:	Aufbau der HTML Page fuer Erfassung Share of Commission		-
//- created	:	27.05.2014 - B. Fischer										-
//- change	:	 1.07.2014 - B. Fischer										-
//-					- PmscShareOfCommissionOut()			geaendert		-
//-				14.08.2014 - B. Fischer										-
//-					- PmscShareOfCommissionOut()			geaendert		-
//-																			-
//-				13.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				16.06.2016 - B. Fischer										-
//-					- PmscShareOfCommissionOut()			geaendert		-
//-					- SavePmscShareOfCommissions()			geaendert		-
//-				 9.09.2019 - B. Fischer										-
//-					- $nWaIoRegion zugefuegt								-
//-					- PmscShareOfCommissionOut()			geaendert		-
//-					- GetShareOfCommissions()				geaendert		-
//-					- SavePmscShareOfCommissions()			geaendert		-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
PmscShareOfCommissionOut();
GetShareOfCommissions();
GetShipOwner();
SavePmscShareOfCommissions();
SelectShipOwner();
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
$nUID			= $_SESSION['UID'];									// User ID
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sTitle			= "Commission";										// Formulartitel - wird unten geaendert
$sName			= "PmscShareOfCommission";							// Name HTML Funktion
$sHelpFile		= "PmscShareOfCommission";							// Hilfedatei
$sLogTable		= "PmscShareOfCommission";							// Logfile Tabelle
$sJSFileName	= "";												// JavaScript File
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET["mode"];									// Modus uebernehmen
$nDsnr			= $_GET['key'];										// Client ID
$sListe			= $_GET['lst'];										// zugehoeriges Listenformular von dem der Aufruf stammt
$sMsg			= "";												// Fehlertext
$nFilter		= 0;												// Filterwert
$nDefIdx		= 1;												// Default Index
$aTmpArg		= [];											// Temp Args


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['p'])	&& $_GET['p'] 	!= "" ? $nPmscId		= SecureInput($_GET['p'])	: "";
isset($_GET['r'])	&& $_GET['r'] 	!= "" ? $sRoleID		= SecureInput($_GET['r'])	: "";
isset($_GET['rg'])	&& $_GET['rg'] 	!= "" ? $nWaIoRegion	= SecureInput($_GET['rg'])	: "";

$aTmpArg['WaIoRegion'] = $nWaIoRegion;


switch ($nWaIoRegion)												// Region auswerten
{
	case WESTAFRICA:												// West Africa
		$sTitle .= " Westafrica";									// Titel erweitern
		break;

	case INDIANOCEAN:												// Indian Ocean
		$sTitle .= " Indian Ocean";									// Titel erweitern
		break;
} // switch


//---
//- Mode Auswerten
//---
if ($sMode == "save")
	$sMsg = SavePmscShareOfCommissions($_POST);


//---
//- JavaScript
//---
$sJs =  "	

			function perform(mode, nReg)	
			{
				switch (mode) 
				{
					case 'close':
						window.close();
						break;

					case 'cancel':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&r=". $sRoleID ."&p=". $nPmscId ."&rg='+nReg+'';
						document.data.submit();
						break;

					case 'save':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&r=". $sRoleID ."&p=". $nPmscId ."&mode=save&rg='+nReg+'';
						document.data.submit();
						break;

					case 'edit':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&r=". $sRoleID ."&p=". $nPmscId ."&mode=edit&rg='+nReg+'';
						document.data.submit();
						break;

					case 'new':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&r=". $sRoleID ."&p=". $nPmscId ."&mode=new&rg='+nReg+'';
						document.data.submit();
						break;
				} // switch
			} // perform()
		";


//---
//- HTML Start Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);	// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, $sBodyFunction, $nDsnr, '', '', '', $sJSFileName, 95, $aTmpArg);	// HTML Body aufbauen (lib)

PmscShareOfCommissionOut($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile, $sMode, $nPmscId, $sRoleID, $nWaIoRegion);


//---
//- HTML End Bereich erzeugen
//---
HtmlBodyFoot($sName);												// Body Ende
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	PmscShareOfCommissionOut								-
//- Descript	:	Tabelle mit Inputfelder fuer Erfassung der Kommissions-	-
//-					werte													-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menu ID						-
//-					(string) $sOriginalFile	- dieser Filename hier			-
//-					(string) $sMode			- Modus (z.B. Edit)				-
//-					(int)	 $nPmscId		- Pmsc ID						-
//-					(string) $sRoleID		- Role ID						-
//-					(int)	 $nWaIoRegion	- Region Westafrica / IndianOcean-
//- Ret-Values	:	keine (void)											-
//- created		:	27.05.2014 - B. Fischer									-
//- change		:	 2.07.2014 - B. Fischer									-
//-						- Tabellenueberschrift geaendert					-
//-					14.08.2014 - B. Fischer									-
//-						- PmscId bei new als hidden Field zugefuegt			-
//-					16.06.2016 - B. Fischer									-
//-						- Minimum Commission eingebunden					-
//-						- MinimumIsFixed eingebunden						-
//-					 9.09.2019 - B. Fischer									-
//-						- $nWaIoRegion zugefuegt							-
//---------------------------------------------------------------------------

function PmscShareOfCommissionOut($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile, $sMode, $nPmscId, $sRoleID, $nWaIoRegion)
{
	$nSoID = null;
    $aShCommEntry = [];
    global $nPostCurrency;											// Global Nachkommastellen
	$nDefIdx		= 1;											// Default Index 
	$nMaxCol 		= 8;											// Max Tab Spalten
	$aUseShCommIds	= [];										// Array

	$sMode == "edit" ? 	$bReadOnly = false : $bReadOnly = true;		// Edit Modus ? 

	$aShComm = GetShareOfCommissions($nPmscId, $nWaIoRegion);		// Commissionsdaten aus DB lesen
	$aSo = GetShipOwner($nSoID);									// Ship Manager aus DB

	HtmlSubTableStart($nMaxCol, "table_ohneRahmen", "border:dotted black 1px;", "", "CommissionTab");
	HtmlEmptyTabColums($nMaxCol, "table_ohneRahmen");				// Spalten formatieren

	HtmlTrOpen();													// TR oeffnen
	echo "<TH class='tabmultiheader' style='vertical-align:middle;' colspan='2' rowspan='2'> 		Ship Manager			</TH>\n";
	echo "<TH class='tabmultiheader' style='text-align:center; vertical-align:middle;' colspan='5'> Commission in % 		</TH>\n";
	echo "<TH class='tabmultiheader' style='vertical-align:middle;' colspan='1' rowspan='2'> 		Minimum commission in $	</TH>\n";
	echo "<TH class='tabmultiheader' style='vertical-align:middle;' colspan='1' rowspan='2'> 		Minimum is fixed		</TH>\n";
	echo "<TH class='tabmultiheader' style='vertical-align:middle;' colspan='1' rowspan='2'> 		Aktiv					</TH>\n";
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR oeffnen
	echo "<TH class='tabmultiheader' style='vertical-align:middle;' colspan='1'> Team					</TH>\n";
	echo "<TH class='tabmultiheader' style='vertical-align:middle;' colspan='1'> Mobilisation			</TH>\n";
	echo "<TH class='tabmultiheader' style='vertical-align:middle;' colspan='1'> Demobilisation			</TH>\n";
	echo "<TH class='tabmultiheader' style='vertical-align:middle;' colspan='1'> Fixed other cost		</TH>\n";
	echo "<TH class='tabmultiheader' style='vertical-align:middle;' colspan='1'> Final alteration		</TH>\n";
	HtmlTrClose();													// TR schliessen

	HTMLSpaceline("ohne_rahmen", $nMaxCol, 0, 10);					// Leerzeile


//---
//- ShipOwner Commissions
//---
	if ((is_countable($aShComm) ? count($aShComm) : 0) == 0)										// Nur Defaul anzeigen
	{
		HtmlTrOpen();												// TR oeffnen
		HtmlMakeLabel("Default", "ohne_rahmen text_bold", "", 2);	// Label - Name
		HtmlMakeInputField("NewSo", "hidden", "",  "0", true);
		HtmlMakeInputField("NewShCommTeam", 	"text", "width_40px", "0",	$bReadOnly, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
		HtmlMakeInputField("NewShCommMobili",	"text", "width_40px", "0",	$bReadOnly, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
		HtmlMakeInputField("NewShCommDemobili", "text", "width_40px", "0",	$bReadOnly, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
		HtmlMakeInputField("NewShCommOther",	"text",	"width_40px", "0",	$bReadOnly, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
		HtmlMakeInputField("NewShCommFinal",	"text",	"width_40px", "0",	$bReadOnly, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
		HtmlMakeInputField("NewShCommMinimum",	"text",	"width_60px", "0",	$bReadOnly, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");

		if ($bReadOnly == true)
		{
			$sChk = "";
			$sText = "<img src=\"images/nok.jpg\" border=0>";
			HtmlMakeLabel($sText, "ohne_rahmen", "text-align:center;", 1);	// Label - Name
			HtmlMakeInputField("NewShMinIsFix", "hidden", "", "0", $bReadOnly, "text-align:right;",  $sChk, 	"", 1, "style='text-align:center;' class='ohne_rahmen'");

			$sText = "<img src=\"images/ok.jpg\" border=0>";
			HtmlMakeLabel($sText, "ohne_rahmen", "text-align:center;", 1);	// Label - Name
			HtmlMakeInputField("NewShCommAktiv", "hidden", "", "1", $bReadOnly, "text-align:right;",  $sChk, 	"", 1, "style='text-align:center;' class='ohne_rahmen'");
		}
		else
		{
			$sChk = "";
			HtmlMakeInputField("NewShMinIsFix", "checkbox", "", "0", $bReadOnly, "text-align:right;",  $sChk, 	"", 1, "style='text-align:center;' class='ohne_rahmen'");

			$sChk = "checked";
			HtmlMakeInputField("NewShCommAktiv", "checkbox", "", "1", $bReadOnly, "text-align:right;",  $sChk, 	"", 1, "style='text-align:center;' class='ohne_rahmen'");
		}

		HtmlMakeInputField("PmscId", "hidden", "", $nPmscId, true);
		HtmlTrClose();												// TR schliessen
	}
	else															// Alle anzeigen
	{
		foreach ($aShComm AS $aShCommEntry)
		{
			HtmlTrOpen();											// TR oeffnen
			if ($aShCommEntry['SoID'] == 0)
			{
				HtmlMakeLabel("Default", "ohne_rahmen text_bold", "", 2);	// Label - Name
				HtmlMakeInputField("So[". $aShCommEntry['ID'] ."]", "hidden", "",  $aShCommEntry['SoID'], true);
			}
			else
			{
				if ($bReadOnly == true)
					HtmlMakeLabel($aShCommEntry['ShipOwnerName'], "ohne_rahmen text_bold", "", 2);	// Label - Name
				else
					SelectShipOwner($aSo, $aShCommEntry['ID'], $aShCommEntry['SoID']);
			}

			HtmlMakeInputField("ShCommTeam[". $aShCommEntry['ID'] ."]", 	"text", "width_40px", myNumberFormat($aShCommEntry['CommissionTeam'], $nPostCurrency),			$bReadOnly, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
			HtmlMakeInputField("ShCommMobili[". $aShCommEntry['ID'] ."]",	"text", "width_40px", myNumberFormat($aShCommEntry['CommissionMobili'], $nPostCurrency),		$bReadOnly, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
			HtmlMakeInputField("ShCommDemobili[". $aShCommEntry['ID'] ."]", "text", "width_40px", myNumberFormat($aShCommEntry['CommissionDemobili'], $nPostCurrency),		$bReadOnly, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
			HtmlMakeInputField("ShCommOther[". $aShCommEntry['ID'] ."]",	"text",	"width_40px", myNumberFormat($aShCommEntry['CommissionOther'], $nPostCurrency),			$bReadOnly, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
			HtmlMakeInputField("ShCommFinal[". $aShCommEntry['ID'] ."]",	"text",	"width_40px", myNumberFormat($aShCommEntry['CommissionFinalAlter'], $nPostCurrency),	$bReadOnly, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
			HtmlMakeInputField("ShCommMinimum[". $aShCommEntry['ID'] ."]",	"text",	"width_60px", myNumberFormat($aShCommEntry['CommissionMinimum'], $nPostCurrency),		$bReadOnly, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");

			if (($bReadOnly == true) ||
				($aShCommEntry['SoID'] == 0))
			{
				if ($bReadOnly == true)
				{
					$sText = $aShCommEntry['MinimumIsFixed'] == 1 ?  "<img src=\"images/ok.jpg\" border=0>" : "<img src=\"images/nok.jpg\" border=0>";
	 				HtmlMakeLabel($sText, "ohne_rahmen", "text-align:center;", 1);	// Label - Name
				}
				else
				{
					$sChk = $aShCommEntry['MinimumIsFixed'] == 1 ? "checked" : "";
					HtmlMakeInputField("ShMinIsFix[". $aShCommEntry['ID'] ."]", "checkbox", "", $aShCommEntry['MinimumIsFixed'], $bReadOnly, "text-align:right;",  $sChk, 	"", 1, "style='text-align:center;' class='ohne_rahmen'");
				}

				$sText = $aShCommEntry['Aktiv'] == 1 ?  "<img src=\"images/ok.jpg\" border=0>" : "<img src=\"images/nok.jpg\" border=0>";
				$sChk = $aShCommEntry['Aktiv'] == 1 ? "checked" : "";
				HtmlMakeLabel($sText, "ohne_rahmen", "text-align:center;", 1);	// Label - Name
				HtmlMakeInputField("ShCommAktiv[". $aShCommEntry['ID'] ."]", "hidden", "", $aShCommEntry['Aktiv'], $bReadOnly, "text-align:right;",  $sChk, 	"", 1, "style='text-align:center;' class='ohne_rahmen'");
			}
			else
			{
				$sChk = $aShCommEntry['MinimumIsFixed'] == 1 ? "checked" : '';
				HtmlMakeInputField("ShMinIsFix[". $aShCommEntry['ID'] ."]", "checkbox", "", $aShCommEntry['MinimumIsFixed'], $bReadOnly, "text-align:right;",  $sChk, 	"", 1, "style='text-align:center;' class='ohne_rahmen'");

				$sChk = $aShCommEntry['Aktiv'] == 1 ? "checked" : '';
				HtmlMakeInputField("ShCommAktiv[". $aShCommEntry['ID'] ."]", "checkbox", "", $aShCommEntry['Aktiv'], $bReadOnly, "text-align:right;",  $sChk, 	"", 1, "style='text-align:center;' class='ohne_rahmen'");
			}

			HtmlMakeInputField("Id[". $aShCommEntry['ID'] ."]", "hidden", "",  $aShCommEntry['ID'], true);
			HtmlMakeInputField("PmscId", "hidden", "", $nPmscId, true);
			HtmlTrClose();											// TR schliessen
		} // foreach
	}

	if ($sMode == 'new')
	{
		SelectShipOwner($aSo, 0, 0, $aShComm);
		HtmlMakeInputField("NewShCommTeam", 	"text", "width_40px", "0,0", false, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
		HtmlMakeInputField("NewShCommMobili",	"text", "width_40px", "0,0", false, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
		HtmlMakeInputField("NewShCommDemobili", "text", "width_40px", "0,0", false, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
		HtmlMakeInputField("NewShCommOther",	"text",	"width_40px", "0,0", false, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
		HtmlMakeInputField("NewShCommFinal",	"text",	"width_40px", "0,0", false, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
		HtmlMakeInputField("NewShCommMinimum",	"text",	"width_60px", "0,0", false, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
		HtmlMakeInputField("NewShMinIsFix", 	"checkbox", "", $aShCommEntry['MinimumIsFixed'], false, "text-align:right;",  "", "", 1, "style='text-align:center;' class='ohne_rahmen'");
		HtmlMakeInputField("NewShCommAktiv", 	"checkbox", "", $aShCommEntry['Aktiv'], false, "text-align:right;",  "checked", "", 1, "style='text-align:center;' class='ohne_rahmen'");
		HtmlMakeInputField("PmscId", "hidden", "", $nPmscId, true);
	}

	HtmlMakeInputField("WaIoRegion", "hidden", "",  $nWaIoRegion, true);

	HtmlSubTableEnd();												// Tabelle beenden
} // PmscShareOfCommissionOut()


//---------------------------------------------------------------------------
//- Name		:	GetShareOfCommissions									-
//- Descript	:	Share Of Commissions aus DB lesen						-
//- Args		:	(int)  	 $nPmscId			- PMSC ID					-
//-					(int)	 $nWaIoRegion		- Region					-
//- Ret-Values	:	(array)  $aShComm			- Array mit Share Of Comm.	-
//- created		:	27.05.2014 - B. Fischer									-
//- change		:	 9.09.2019 - B. Fischer									-
//-						- $nWaIoRegion zugefuegt							-
//---------------------------------------------------------------------------

function GetShareOfCommissions($nPmscId, $nWaIoRegion)
{
	$sAddWhere = $nWaIoRegion == WESTAFRICA ? " AND psoc.Westafrica = 1 " : ($nWaIoRegion == INDIANOCEAN ? " AND psoc.IndianOcean = 1 " : "");

	$sSql 		= "	SELECT 		psoc.*
								, Name					AS	ShipOwnerName 
					FROM 		PmscShareOfCommission	AS	psoc
					LEFT JOIN	lov_clients				AS	lc		ON lc.ID = psoc.SoID
					WHERE 		PmscID = ". $nPmscId ."
								". $sAddWhere ."
					ORDER BY	psoc.SoID
				;";
	//ProtocN("PmscShareOfCommission: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aShComm	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aShComm;
} // GetShareOfCommissions()


//---------------------------------------------------------------------------
//- Name		:	GetShipOwner											-
//- Descript	:	Shipowner aus DB lesen									-
//- Args		:	(int)  	 $nSoID			- ShipOwner ID					-
//- Ret-Values	:	(array)	 $aSo			- Array mit Shipowner			-
//- created		:	27.05.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetShipOwner($nSoID)
{
	$sSql	= 	"	SELECT		ID
								, Name
					FROM		lov_clients
					WHERE		deleted IS NULL 
								AND activated IS NOT NULL 
								AND role = '" . CLIENT_REEDER . "' 
					ORDER BY	Name
				;";	
	//ProtocN("PmscShareOfCommission: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  = new db();
	$aSo = $db->GetDBAssoc($sSql);
	unset($db);

	return $aSo;
} // GetShipOwner()


//---------------------------------------------------------------------------
//- Name		:	SavePmscShareOfCommissions								-
//- Descript	:	Speichern der erfassten Kommissionswerte				-
//- Args		:	(array)  $aPostData		- POST Daten					-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	27.05.2014 - B. Fischer									-
//- change		:	16.06.2016 - B. Fischer									-
//-						- CommissionMinimum eingebunden						-
//-						- MinimumIsFixed eingebunden						-
//-					 9.09.2019 - B. Fischer									-
//-						- $nWaIoRegion eingebunden							-
//---------------------------------------------------------------------------

function SavePmscShareOfCommissions($aPostData)
{
	$sKey = null;
 $sVal = null;
 global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";														// Fehler Message

	if ($bSqlExecAUS == true)										// Speichern aktiviert ?
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData, "PmscShareOfCommission - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

	$nPmscId	 = SecureInput($aPostData['PmscId']);
	$nWaIoRegion = SecureInput($aPostData['WaIoRegion']);

	if (isset($aPostData['So']))
	{
		foreach ($aPostData['So'] AS $nSoKey => $aSoEntry)
		{
			//printf("nSoKey=(%s), aSoEntry=(%s)<br>\n", $nSoKey, $aSoEntry);
			$nDsnr = $nSoKey;
			$nSoId = $aSoEntry;
			//printf("nDsnr=(%s), nSoId=(%s)<br>\n", $nDsnr, $nSoId);

			$sCommissionTeam 	 = SecureInput(sqlPrepareNumber($aPostData['ShCommTeam'][$nSoKey]));
			$sCommissionMobili 	 = SecureInput(sqlPrepareNumber($aPostData['ShCommMobili'][$nSoKey]));
			$sCommissionDemobili = SecureInput(sqlPrepareNumber($aPostData['ShCommDemobili'][$nSoKey]));
			$sCommissionOther 	 = SecureInput(sqlPrepareNumber($aPostData['ShCommOther'][$nSoKey]));
			$sCommissionFinal 	 = SecureInput(sqlPrepareNumber($aPostData['ShCommFinal'][$nSoKey]));
			$sCommissionMinimum	 = SecureInput(sqlPrepareNumber($aPostData['ShCommMinimum'][$nSoKey]));
			isset($aPostData['ShMinIsFix'][$nSoKey])  && $aPostData['ShMinIsFix'][$nSoKey]  != "" ? $nMinIsFix = 1 : $nMinIsFix = 0;
			isset($aPostData['ShCommAktiv'][$nSoKey]) && $aPostData['ShCommAktiv'][$nSoKey] != "" ? $nAktiv = 1    : $nAktiv = 0;
			$sAddSet = $nWaIoRegion == WESTAFRICA ? " , Westafrica = 1 " : ($nWaIoRegion == INDIANOCEAN ? " ,IndianOcean = 1 " : "");

			$sSql = "	UPDATE PmscShareOfCommission 
						SET 		SoId				 	= ". $nSoId ."
									, CommissionTeam 	 	= ". $sCommissionTeam ."
									, CommissionMobili 	 	= ". $sCommissionMobili ."
									, CommissionDemobili 	= ". $sCommissionDemobili ."
									, CommissionOther 	 	= ". $sCommissionOther ."
									, CommissionFinalAlter 	= ". $sCommissionFinal ."
									, CommissionMinimum 	= ". $sCommissionMinimum ."
									, MinimumIsFixed		= ". $nMinIsFix ."
									, Aktiv 			 	= ". $nAktiv ."
									". $sAddSet ."
						WHERE		ID = ". $nDsnr ."

					;";
			//ProtocN("PmscShareOfCommission: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

			if ($bSqlExecAUS == false)								// Speichern aktiviert ?
			{
				$db 		= new db();
				$aDbResult	= $db->execute($sSql);
				unset($db);

				if ($aDbResult == false)
				{
					ProtocN("PmscShareOfCommission: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
					$sMsg .= "PmscShareOfCommission: Problems occurred when saving <br>";
				}
			}
			else
				ProtocN("PmscShareOfCommission: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		} // foreach

	}

	if ($sMsg == "")												// Nur wenn kein Fehler aufgetreten
	{
		$sSoId					= SecureInput($aPostData['NewSo']);
		$sNewCommissionTeam 	= SecureInput(sqlPrepareNumber($aPostData['NewShCommTeam']));
		$sNewCommissionMobili 	= SecureInput(sqlPrepareNumber($aPostData['NewShCommMobili']));
		$sNewCommissionDemobili = SecureInput(sqlPrepareNumber($aPostData['NewShCommDemobili']));
		$sNewCommissionOther 	= SecureInput(sqlPrepareNumber($aPostData['NewShCommOther']));
		$sNewCommissionFinal 	= SecureInput(sqlPrepareNumber($aPostData['NewShCommFinal']));
		$sNewCommissionMinimum 	= SecureInput(sqlPrepareNumber($aPostData['NewShCommMinimum']));

		isset($aPostData['NewShMinIsFix'])  && $aPostData['NewShMinIsFix']  != "" ? $nMinIsFix = 1 : $nMinIsFix = 0;
		isset($aPostData['NewShCommAktiv']) && $aPostData['NewShCommAktiv'] != "" ? $nNewAktiv = 1 : $nNewAktiv = 0;

		$sNewCommissionTeam == 'NULL' 		? $sNewCommissionTeam = 0 		: "";
		$sNewCommissionMobili == 'NULL' 	? $sNewCommissionMobili = 0 	: "";
		$sNewCommissionDemobili == 'NULL' 	? $sNewCommissionDemobili = 0 	: "";
		$sNewCommissionOther == 'NULL' 		? $sNewCommissionOther = 0 		: "";
		$sNewCommissionFinal == 'NULL' 		? $sNewCommissionFinal = 0 		: "";
		$sNewCommissionMinimum == 'NULL'	? $sNewCommissionMinimum = 0.00 : "";

		if (($sSoId != "") &&
			($sNewCommissionTeam != 0) ||
			($sNewCommissionMobili != 0) ||
			($sNewCommissionDemobili != 0) ||
			($sNewCommissionOther != 0) ||
			($sNewCommissionFinal != 0) ||
			($sNewCommissionMinimum != 0))
		{

			$aAnzTest = GetShareOfCommissions($nPmscId, $nWaIoRegion);
			if ($nWaIoRegion == WESTAFRICA)
			{
				$sKey = " , Westafrica";
				$sVal = " , 1";
			}

			if ($nWaIoRegion == INDIANOCEAN)
			{
				$sKey = " , IndianOcean";
				$sVal = " , 1";
			}

			if (((is_countable($aAnzTest) ? count($aAnzTest) : 0) == 0) &&
				($sSoId != 0))
			{
				$sSqlDefault = "INSERT INTO PmscShareOfCommission 
												( 
													PmscID 
													, SoID 
													, CommissionTeam 
													, CommissionMobili 
													, CommissionDemobili 
													, CommissionOther 
													, CommissionFinalAlter
													, CommissionMinimum
													, MinimumIsFixed
													, Aktiv 
													". $sKey ."
												) 
										VALUES 	( 
													". $nPmscId ." 
													, 0 
													, 0 
													, 0 
													, 0 
													, 0
													, 0 
													, '0.00' 
													, 0
													, 1 
													". $sVal ."
												)
								;";
				//ProtocN("PmscShareOfCommission: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

				if ($bSqlExecAUS == false)
				{
					$db 		= new db();
					$aDbResult	= $db->execute($sSqlDefault);
					unset($db);
				}
				else
					ProtocN("PmscShareOfCommission: sSqlDefault", $sSqlDefault, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			}


			$sSql	= "	INSERT INTO PmscShareOfCommission 
										(
											PmscID
											, SoID
											, CommissionTeam
											, CommissionMobili
											, CommissionDemobili
											, CommissionOther
											, CommissionFinalAlter
											, CommissionMinimum
											, MinimumIsFixed
											, Aktiv
											". $sKey ."
										)
								VALUES
										(
											". $nPmscId ."
											, ". $sSoId ."
											, ". $sNewCommissionTeam ."
											, ". $sNewCommissionMobili ."
											, ". $sNewCommissionDemobili ."
											, ". $sNewCommissionOther ."
											, ". $sNewCommissionFinal ."
											, ". $sNewCommissionMinimum ."
											, ". $nMinIsFix ."
											, ". $nNewAktiv ."
											". $sVal ."
										)
					;";
			//ProtocN("PmscShareOfCommission: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


			if ($bSqlExecAUS == false)
			{
				$db 		= new db();
				$aDbResult	= $db->execute($sSql);
				unset($db);

				if ($aDbResult == false)
					protoc("PmscShareOfCommission: Problems occurred when Execute", $sSql, "Err.log");
			}
			else
				ProtocN("PmscShareOfCommission: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		}
	}

	return $sMsg;													// zurueck mit Fehlerhinweis
} // SavePmscShareOfCommissions()


//---------------------------------------------------------------------------
//- Name		:	SelectShipOwner											-
//- Descript	:	Dropdown Box mit Shipowner Selektion					-
//- Args		:	(array)  $aSo			- Array mit Ship Owner			-
//-					(int)	 $nShCommId		- Share of Comm. ID				-
//-					(int)	 $nSoId			- Ship Owner ID					-
//-					(array)	 $aUseShCommIds	- Benutzte Share Of Comm. IDs	-
//- Ret-Values	:	keine (void)											-
//- created		:	27.05.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SelectShipOwner($aSo, $nShCommId, $nSoId, $aUseShCommIds = [])
{
	echo "<TD colspan='2' class='ohne_rahmen'>\n";

	if ($nShCommId > 0)
		echo "<SELECT name='So[". $nShCommId ."]' id='So[". $nShCommId ."]' style='width:100%;'>\n";
	else
		echo "<SELECT name='NewSo' id='NewSo' style='width:100%;'>\n";

	echo "<OPTION value=''> </OPTION>\n";

	foreach ($aSo AS $nKey => $aSoEntry)
	{
		if (in_assoc_array($aSoEntry['ID'], $aUseShCommIds, "SoID") ==  true)
			continue;

		$aSoEntry['ID'] == $nSoId ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aSoEntry['ID'] ."' ". $sSelect ."> ". $aSoEntry['Name'] ." </OPTION>\n";
	} // foreach

	echo "</SELECT>";
	echo "</TD>\n";
} // SelectShipOwner()

?>