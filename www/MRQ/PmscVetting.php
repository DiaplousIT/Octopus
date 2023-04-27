<?php

//---------------------------------------------------------------------------
//- Name	:	PmscVetting.php												-
//- Descript:	Aufbau der HTML Page fuer PMSC Vetting						-
//- created	:	 8.05.2018 - B. Fischer										-
//- change	:	17.05.2018 - B. Fischer										-
//-					- PmscVettingOut()						geaendert		-
//-					- GetPmscVettings()						geaendert		-
//-					- PmscVettingSave()						geaendert		-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
PmscVettingOut();
GetPmscVettings();
PmscVettingSave();
*/


require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');


// ShowGET();
// ShowPOST();


$bSqlExecAUS = false;												// speichern der Datensaetze (Global)


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "PmscVetting";								// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "PmscVetting";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nDsnr				= $_GET['key'];									// Client ID
$sTitle				= "Vetted PMSC";								// Fenstertitel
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


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['cl'])		&& $_GET['cl'] 		!= "" 	? $nClientId	= $_GET['cl']		: $nClientId = 0;


if ($sMode == "save")
	$sMsg = PmscVettingSave($_POST, $nDsnr, $nClientId);

$aTmpArg['RoleId']	= $_SESSION['Role'];;


//---
//- JavaScript
//---
$sJs =  "

			function funPmscVetting(mode, nPmscId, nDsnr, sFiletyp)
			{
				var sFiletyp = (sFiletyp == null) ? '' : sFiletyp;	// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben

				//alert('PmscVetting - mode=('+mode+'), nPmscId=('+nPmscId+'), nDsnr=('+nDsnr+'), sFiletyp=('+sFiletyp+')');

				switch (mode)
				{
					case 'cancel':									// Cancel Edits
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&cl='+nPmscId+'';
						document.data.submit();
						break;

					case 'close':									// Close Window
						window.close();
						break;

					case 'edit':									// Edit Regulation
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&cl='+nPmscId+'&key='+nPmscId+'';
						document.data.submit();
						break;

					case 'new':										// New Regulation
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&cl='+nPmscId+'&key=0';
						document.data.submit();
						break;

					case 'save':									// Save Data
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&cl='+nPmscId+'&key='+nDsnr+'';
						document.data.submit();
						break;

					case 'upload':									// Do Upload
						return window.open('SimpleUpload.php?B=". $nMenuID ."&lst=". $sOriginalFile ."&filekat=Vetting'+sFiletyp+'&p='+nPmscId+'&key='+nDsnr+'', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=300');
						break;
				} // switch
			} // funPmscVetting()


			function OpenWindowShowFile(nMenuId, sPath, sFile, nFileTyp, nClientId)
			{
				sOpenFile = sPath+sFile;
				window.open(sOpenFile, 'Name');
			} // OpenWindowShowfile()

		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nDsnr, "", "", "", "", 100, $aTmpArg);
PmscVettingOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nClientId, $nDsnr);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	PmscVettingOut											-
//- Descript	:	PMSC Vettings anzeigen									-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Prog Name					-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(string) $sMode				- Modus						-
//-					(int) 	 $nClientId			- Client ID					-
//-					(int) 	 $nDsnr				- Datensatznr				-
//- Ret-Values	:	keine (void)											-
//- created		:	12.12.2013 - B. Fischer									-
//- change		:	29.07.2014 - B. Fischer									-
//-						- Textaenderung regulation -> certificate			-
//-					17.05.2018 - B. Fischer									-
//-						- Deposit PMSC nicht anzeigen						-
//-						- LastIsoAudit eingebunden							-
//---------------------------------------------------------------------------

function PmscVettingOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nClientId, $nDsnr)
{
	$sTabHeaderSortAdd = null;
    $aColumnSort = null;
    $nZeile = 0;
    $bReadOnly			= $sMode == "edit" ? false : true;
	$aColumnheader		= ["PMSC", "Vetting Report", "Vetting Certificate", "Last Vetting", "Next Vetting", "ISO 28007", "Last ISO Audit"];
	$aDbFields			= ["PmscName", "ReportFile", "CertificateFile", "LastVettingDate", "NextVettingDate", "IsoFile", "LastIsoAudit"];
	$aVettings	 		= GetPmscVettings($nClientId);				// Pmsc Vetting Daten aus DB lesen

	HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 2, "", $sTabHeaderSortAdd, false, false, false, array(), 100, 1, $aColumnSort);

	if ((is_countable($aVettings) ? count($aVettings) : 0) > 0)										// Vetting Daten vorhanden ?
	{
		foreach($aVettings  AS $aDbEntry)							// Daten durchlaufen
		{
			if ($aDbEntry['Deposit'] == 1)							// Deposit PMSC
				continue;											//	uebergehen

			HtmlTrOpen();											// TR Open

			foreach ($aDbFields AS $sFn)							// Ueber alle DB Felder
			{
				$nId			= $aDbEntry['VettingID'] > 0 ? $aDbEntry['VettingID'] : 0;			// Datensatz ID
				$sStyle2		= "";								// Style Buffer
				$nPmscId		= $aDbEntry['PmscID'];				// Pmsc ID
				$bNoEdit 		= true;								// Nicht editierbar
				$sMyClass		= "";

				if ($nZeile % 2 == 0)								// jede 2te Zeile
					$sStyleFirst = "background-color:Gainsboro;";	// Background wechsel
				else
					$sStyleFirst = "background-color: #FFFFFF; ";	// Background wechsel

				$sFn != "" ? $sText = $aDbEntry[$sFn] : "";			// Inhalt aus DB uebernehmen

				switch ($sFn)										// Auswerten den Feldnamens
				{
					case "ReportFile":
					case "CertificateFile":
					case "IsoFile":
						$bNoEdit = true;							// Nicht editierbar
						$sSymbol = "";
						$sUploadButton = "";

						if (($nDsnr == $nPmscId) &&					// Datensatznr == Pmsc ID
							($bReadOnly == false))					// Schreibmodus
						{
							if ($aBerechtigung[$nBerID]['RW'] == 1)	// Berechtigt ?
								$sUploadButton = $aBerechtigung[$nBerID]['RW'] == 1 ? "&nbsp;&nbsp;<input class='button_border' type='button' value='Upload'  onclick=\"return funPmscVetting('upload', '". $nPmscId ."', '". $nId ."', '". $sFn ."');\">" : "";
						}

						if ($sText != "")
						{
							$sPath	 = "uploads/Client/". $nPmscId ."/Vetting/";
							$sSymbol = GetExtensionSymbol($nMenuID, $sPath, $sText, 20, 17);
						}

						$sText = $sSymbol . $sUploadButton;
						break;

					case "LastVettingDate":
					case "NextVettingDate":
					case "LastIsoAudit":
						$sMyClass = "width_70px";
						$bNoEdit = false;							// editierbar
						break;

					default:										// Alles andere default
						$bNoEdit = true;							// editierbar
						$sStyle2 = "";								// Style zuruecksetzen
						break;
				} // switch

				$sStyle = $sStyleFirst . $sStyle2;					// Style festlegen

				if (($nDsnr == $nPmscId) &&							// Datensatznr == Pmsc ID
					($bReadOnly == false) &&						// Schreibmodus
					$bNoEdit == false)								// zum schreiben erlaubt
					echo "<TD><input type='text' class='". $sMyClass ."' style='". $sStyle ."' name='". $sFn ."' value='". $sText ."'></TD>\n";
				else
					HtmlMakeLabel($sText, "norm_text", $sStyle);	// Daten anzeigen
			} // foreach

			if ($bReadOnly == true)
			{
				if ($aBerechtigung[$nBerID]['RW'] == 1)
				{
					echo "<TD class='width_button_bordero' style='". $sStyle ."'>\n";
					echo "<input class='button_border' ". $sStyle ." type='button' value='edit' name='edit' onclick=\"javascript:funPmscVetting('edit', '". $nPmscId ."', '". $nId ."', '". $sFn ."');\">\n";
					echo "</TD>\n";
				}
				else
					HtmlLeerTd(3, "", $sStyleFirst);				// leere Tabs
			}
			else
			{
				if ($nDsnr == $nPmscId)
				{
					echo "<TD class='width_button_bordero' style='". $sStyle ."'>\n";
					echo "<input class='button_border' ". $sStyle ." type='button' value='save' name='save' onclick=\"javascript:funPmscVetting('save', '". $nPmscId ."', '". $nId ."');\">\n";
					echo "</TD>\n";
					echo "<TD class='width_button_bordero' style='". $sStyle ."'>\n";
					echo "<input class='button_border' ". $sStyle ." type='button' value='cancel' name='cancel' onclick=\"javascript:funPmscVetting('cancel','". $nPmscId ."', '". $nId ."');\">\n";
					echo "</TD>\n";
				}
				else
					HtmlLeerTd(3, "", $sStyleFirst);				// leere Tabs
			}

			HtmlTrClose();
			$nZeile++;												// Zeilenzaehler erhoehen
		} // foreach
	}
	HtmlTabHeaderFoot();
} // PmscVettingOut()


//---------------------------------------------------------------------------
//- Name		:	GetPmscVettings											-
//- Descript	:	Vettings aus DB lesen									-
//- Args		:	(int) 	 $nClientId		- Client ID						-
//- Ret-Values	:	(array)  $aVettings		- Array mit Vetting Daten		-
//- created		:	 8.05.2018 - B. Fischer									-
//- change		:	17.05.2018 - B. Fischer									-
//-						- Deposit PMSC kennzeichen und nur aktive auslesen	-
//---------------------------------------------------------------------------

function GetPmscVettings($nClientId)
{
	$sSql = "	SELECT 		DISTINCT
							lc.ID											AS	PmscID
							, lc.Name										AS	PmscName
							, pv.ID											AS	VettingID
							, DATE_FORMAT(pv.LastVetting,  '%d.%m.%Y')		AS	LastVettingDate
							, DATE_FORMAT(pv.NextVetting,  '%d.%m.%Y')		AS	NextVettingDate
							, DATE_FORMAT(pv.LastIsoAudit, '%d.%m.%Y')		AS	LastIsoAudit
							, pv.VettingReportFile							AS	ReportFile
							, pv.VettingCertificateFile						AS	CertificateFile
							, pv.VettingIsoFile								AS	IsoFile
							, CASE	WHEN	pd.StammPmscID IS NOT NULL
									THEN	1
									ELSE	0
									END										AS	Deposit

				FROM 		lov_clients										AS	lc
				LEFT JOIN	PmscVetting										AS	pv	ON	pv.PmscID = lc.ID
				LEFT JOIN	PmscDeposit										AS	pd	ON	pd.StammPmscID = lc.ID
				WHERE 		lc.deleted IS NULL
							AND lc.activated IS NOT NULL
							AND lc.role = '". CLIENT_PMSC ."'
			;";
	//ProtocN("PmscVetting: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();											// Neues DB Object
	$aVettings	= $db->GetDBAssoc($sSql);							// Query
	unset($db);														// Object zerstoeren

	return $aVettings;
} // GetPmscVettings()


//---------------------------------------------------------------------------
//- Name		:	PmscVettingSave											-
//- Descript	:	Speichern der PMSC Vetting Daten						-
//- Args		:	(array) $aPostData		- POST Daten					-
//-					(int)	$nDsnr			- Datensatz Nr					-
//-					(int)	$nClientId		- Cliend ID						-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	 8.05.2018 - B. Fischer									-
//- change		:	17.05.2018 - B. Fischer									-
//-						- $sLastIsoAudit zugefuegt							-
//---------------------------------------------------------------------------

function PmscVettingSave($aPostData, $nDsnr, $nClientId)
{
	global $bSqlExecAUS;
	$sMsg = "";

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData, "PmscVetting - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

	//ProtocN("PmscVetting: nDsnr", $nDsnr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$sLastVetting	= sqlPrepareDate(SecureInput($aPostData['LastVettingDate']));
	$sNextVetting	= sqlPrepareDate(SecureInput($aPostData['NextVettingDate']));
	$sLastIsoAudit	= sqlPrepareDate(SecureInput($aPostData['LastIsoAudit']));

	if ($nDsnr > 0)													// Update
	{
		$sSql = "	UPDATE 	PmscVetting
					SET		LastVetting 	= ". $sLastVetting ."
							, NextVetting	= ". $sNextVetting ."
							, LastIsoAudit	= ". $sLastIsoAudit ."
					WHERE	ID = ". $nDsnr ."
				;";
	}
	else															// Insert
	{
		$sFlagstate = SecureInput($aPostData['SelFlagstate']);

		$sSql = "	INSERT INTO PmscVetting
								(
									PmscID
									, LastVetting
									, NextVetting
									, LastIsoAudit
								)
							VALUES
								(
									". $nClientId ."
									, ". $sLastVetting ."
									, ". $sNextVetting ."
									, ". $sLastIsoAudit ."
								)
					;";
	}
	//ProtocN("PmscVetting: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("PmscVetting: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "PmscVetting: Problems occurred when saving <br>";
		}
	}
	else 
		ProtocN("PmscVetting: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // PmscVettingSave()


?>