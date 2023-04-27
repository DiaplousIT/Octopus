<?php

//---------------------------------------------------------------------------
//- Name	:	PuIDetails.php												-
//- Descript:	P&I Club Details anzeigen/bearbeiten						-
//- created	:	13.02.2014 - B. Fischer										-
//- change	:	20.02.2014 - B. Fischer										-
//-					- PuIDetailsOut()					geaendert			-
//-					- CheckMandatoryFields()			geaendert			-
//-				 3.03.2014 - B. Fischer										-
//-					- PuIFrom + PuIUntil in Tabelle 	zugefuegt			-
//-					- PuIDetailsOut()					geaendert			-
//-					- GetPuIData()						geaendert			-
//-					- SavePuIDetails()					geaendert			-
//-				13.03.2014 - B. Fischer										-
//-					- SavePuIDetails()					geaendert			-
//-					- $nBack2Report fuer Ruecksprung zu StatusReport eingeb.-
//-				16.10.2014 - B. Fischer										-
//-					- SavePuIDetails()					geaendert			-
//-																			-
//- 			 9.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				 8.09.2015 - B. Fischer										-
//-					- SavePuIDetails()					geaendert			-
//-					- PuI Until aus Tabelle rausgenommen					-
//---------------------------------------------------------------------------

define('AUTOSUGGEST', true); 										// Autosuggest einbinden
define('XBTOOLTIP', true); 											// XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
PuIDetailsOut();
CheckMandatoryFields();
GetPuIData();
SavePuIDetails();
*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$nUID				= $_SESSION['UID'];								// User ID
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "PuIDetails";									// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "PuIDetails";									// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sStep 				= $_GET['step'];								// Blaetterfunktion
$nDsnr				= $_GET['key'];									// Datensatznummer
$sTitle				= "P&I Details";								// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index
$aColumnheader		= ["Name", "Town", "Zip Code", "Street", "Country", "Contact Person", "Phone", "eMail", "from", "activated", "Approved", "Approved by", "Uploaded File"];
$aDbFields			= ["PuIName", "PuITown", "PuIPostcode", "PuIStreet", "PuICountry", "PuIContact", "PuITel", "PuIeMail", "PuIFrom", "PuIActiv", "Approved", "ApprovedBy", "Uploads"];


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
	$nReederID = $aUserData[$nDefIdx]['fk_company'];

clearstatcache();													// Cache loeschen


//---
//- HTML Ueberparameter auswerten
//---


//---
//- Mode Auswerten
//---
isset($_GET["u"]) 		&& $_GET["u"] 		!= '' ? $nReederID		= $_GET["u"] 	: "";
isset($_GET['CRep'])	&& $_GET['CRep'] 	!= "" ? $nBack2Report	= $_GET['CRep']	: $nBack2Report = "0";

$aTmpArg['Back2Report'] = $nBack2Report;

$sMode == "edit" ? 	$bReadOnly = false : $bReadOnly = true;			// Edit Modus ? 

if ($sMode == "save")
{
	$aMsg = SavePuIDetails($_POST, $nDsnr, $aDbFields, $aColumnheader, $sRoleID);
	$aMsg['TxT'] != "" ? $sMsg  = $aMsg['TxT']	: "";
	$aMsg['TxT'] != "" ? $sMode = "edit" 		: "";
	$aMsg['ID']  != "" ? $nDsnr = $aMsg['ID']	: "";
}


//---
//- JavaScript
//---
$sJs =  "

			function funPuIDetails(mode)
			{
				switch (mode) 
				{
					case 'cancel':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&u=". $nReederID ."&key=". $nDsnr ."&CRep=". $nBack2Report ."';
						document.data.submit();
						break;

					case 'close':
						window.close();

						var form = window.opener.document.data;
						form.action='PuIClub.php?B=". $nMenuID ."&u=". $nReederID ."';	// Refresh Opener
						form.submit();
						break;

					case 'edit':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&u=". $nReederID ."&key=". $nDsnr ."&CRep=". $nBack2Report ."&mode=edit';
						document.data.submit();
						break;

					case 'new':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&u=". $nReederID ."&key=0&mode=edit';
						document.data.submit();
						break;

					case 'Report':
						window.close();
						break;

					case 'save':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&u=". $nReederID ."&key=". $nDsnr ."&CRep=". $nBack2Report ."&mode=save';
						document.data.submit();
						break;

					case 'upload':
						return window.open('SimpleUpload.php?B=". $nMenuID ."&lst=". $sOriginalFile ."&filekat=PuI&key=". $nDsnr ."&client=". $nReederID ."', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=300');
						break;
				} // switch

				if (mode == 'close') 
				{
					window.close();
				}
			} // funPuIDetails()


			function OpenWindowShowFile(nMenuId, sPath, sFile, bPic, nClientd)
			{
				//alert('OpenWindowShowFile: nMenuId=('+nMenuId+'), sPath=('+sPath+'), sFile=('+sFile+'), bPic=('+bPic+')');

				if (bPic == true)
				{
					var width	= 500;
					var height	= 350;
		 			var left	= (screen.width  - width) / 2;
					var top		= (screen.height - height) / 2;

					window.open('ShowPic.php?B='+nMenuId+'&t=PuI&fn='+sFile+'&c='+nClientd+'', 'ShowPic', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no,dependent=no,');
				}
				else
				{
					sOpenFile = sPath+sFile;
					//alert('Upload_File: sOpenFile=('+sOpenFile+')');
					window.open(sOpenFile, 'Name');
				}
			} // OpenWindowShowfile()

		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nDsnr, "", "", "", "", 100, $aTmpArg);
PuIDetailsOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sRoleID, $sOriginalFile, $aColumnheader, $aDbFields, $bReadOnly, $nDsnr, $sMsg, $nReederID, $_POST);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		:	PuIDetailsOut											-
//- Descript	:	Tabelle mit Inputfelder fuer PuI Details Erfassung		-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sRoleID		- Role ID						-
//-					(string) $sOriginalFile	- dieser Filename hier			-
//-					(array)	 $aColumnheader	- Tabellen Header				-
//-					(array)  $aDbFields		- Tabellen Felder				-
//-					(bool)	 $bReadOnly		- ReadOnly						-
//-					(int)	 $nDsnr			- Datensatznr					-
//-					(string) $sMsg			- Fehlertext					-
//-					(int)	 $nReederId		- Reeder ID						-
//-					(array)	 aPostData		- POST Daten					-
//- Ret-Values	:	keine (void)											-
//- created		:	13.02.2014 - B. Fischer									-
//- change		:	20.02.2014 - B. Fischer									-
//-						- Approved + ApprovedBy zugefuegt					-
//-					 3.03.2014 - B. Fischer									-
//-						- PuIFrom + PuIUntil zugefuegt						-
//---------------------------------------------------------------------------

function PuIDetailsOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sRoleID, $sOriginalFile, $aColumnheader, $aDbFields, $bReadOnly, $nDsnr, $sMsg, $nReederID, $aPostData)
{
	$aDbData = [];
    $nId = null;
    $aDbEntry = [];
    $nMaxCol 		= 5;											// Tabellen Spalten
	$nLabelColumn	= 2;											// Label Spalten
	$nTabIndex  	= 0;											// Tab Index	
	$nZeile 		= 0;											// Zeilen
	$nDefIdx		= 1;											// Default Index
	$sPath = "uploads/PuI/". $nReederID ."/";

	HtmlSubTableStart($nMaxCol, "table_ohneRahmen width_100pr");	// Neue Tabelle
	HtmlEmptyTabColums($nMaxCol, "table_ohneRahmen");

	if ($sMsg != "")												// Aus Save mit Fehler
	{
		foreach ($aDbFields AS $aDbFieldEntry)
		{
			$aDbData[$nDefIdx][$aDbFieldEntry] = SecureInput($aPostData[$aDbFieldEntry]);
		} // foreach

		$bReadOnly = false;
	}
	else
	{
		if ($nDsnr > 0)												// Bestehenden Datensatz aendern
		{
			$aDbData = GetPuIData($nDsnr);							// P&I Daten aus DB holen
		}
		else														// leere Felder bei Neuanlage
		{
			for ($i = 0; $i < (is_countable($aDbFields) ? count($aDbFields) : 0); $i++)
				$aDbData[$nDefIdx][] = "";		// $aDbData[$nDefIdx] = array('', '', '', '', '', '', '', '', '');
		}
	}

	foreach($aDbData as $nDbKey => $aDbEntry)
	{
		foreach ($aDbFields as $nKey => $sFn)
		{
			$nId		= $aDbEntry['ID'];							// PuI ID
			$sText		= "";										// Ausgabetext
			$sStyle2 	= "";										// Style
			$sInputAdd	= "";										// checked loschen
			$sJs		= "";
			$bDontShow	= false;
			$nTabs		= $nMaxCol - $nLabelColumn;
			$sType		= "text";
			$sChk		= "";
			$sText 		= $aDbEntry[$sFn];		
			$nShowArt 	= $bReadOnly ? 0 : 1;
			$bMandatory = true;										// alles Pflichtfelder ausser Company Logo + activated

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "PuIName":
					$bMandatory = true;

				case "PuITown":
				case "PuIStreet":
					$sInputAdd = "size='90' maxlength='80'";
					break;

				case "PuIPostcode": 								// wird zusammen mit 'Town' gesetzt
					continue 2;
					break;

				case "PuIContact":
					$bMandatory = false;
					$sInputAdd = "size='90' maxlength='80'";
					break;

				case "PuIeMail":
					$bMandatory = false;
					break;

				case "PuIActiv":
					$bMandatory = false;
					break;

				case "PuIFrom":
				case "PuIUntil":
					$bMandatory = true;
					$sInputAdd = "size='10' maxlength='10'";
					$sJs = "onchange=\"javascript:CheckDatum(this.value, this, 0);\"";
					break;

				case "Approved":
					$sRoleID != "" ? $nShowArt = 0 : "";
					$bMandatory = false;
					break;

				case "ApprovedBy":
					$bMandatory = false;
					break;
					break;

				case "Uploads":
					$bMandatory = false;
					$nShowArt = 0;
					break;

				default:
					$sInputAdd = "size='40' maxlength='40'";
					break;
			} // switch

			if ($bDontShow)
			{ 
				if ($bBoldText == true)
				{
					HtmlTrOpen();									// TR oeffnen
					HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);	// Leerzeile ausgeben (Abstand)
					HtmlMakeLabel($sText, "ohne_rahmen text_bold", "", $nMaxCol);
					HtmlTrClose();									// TR schliessen
				}
				else
					HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);	// Leerzeile ausgeben (Abstand)
			}
			else 
			{
				HtmlTrOpen();										// TR oeffnen
				HtmlMakeLabel($aColumnheader[$nKey].":", "ohne_rahmen text_norm", "", $nLabelColumn, $bMandatory);
				switch ($sFn) 
				{
					case "PuIActiv":								// Activ als Checkbox anzeigen
						echo "<TD class='td_ohneRahmen text_norm' align='left' colspan='". $nTabs ."'>\n";

						if ($nShowArt == 0)							// nur Anzeige
						{
							$sImg = ($sText == "") ? 'nok.jpg' : 'ok.jpg';
							echo "<img src='images/". $sImg ."' border='0'>\n";
						} 
						else 
						{
							$sChk = $sText == "" ? "" : " checked";

							if ($sChk == "" && $nDsnr == 0)							// Bei Neuanlage sofort frei
								$sChk = " checked";

							echo "<INPUT type='checkbox' name='". $sFn ."' id='". $sFn ."' value='". $sText ."' ". $sChk .">\n";
						}
						echo "</TD>\n";
						break;

					case "PuITown": 								// 2 felder zip code + town
						echo "<TD colspan='". $nTabs ."' class='td_ohneRahmen'>\n";
						$bReadOnly ? $sReadOnly  	= "readonly='readonly'" 	: $sReadOnly = "";
						$bReadOnly ? $sValueClass 	.= " background_inactive"  	: "";

						$sInputAdd = "size='10' maxlength='10'";
						$sInputAdd .= " tabindex='". ++$nTabIndex ."'";
						$sFName = "PuIPostcode";
						$sValue = $aDbEntry[$sFName];
						echo "	<INPUT ". $sReadOnly ." ". $sInputAdd ." class='". $sValueClass ."' style='text-align:left;' name='". $sFName ."' id='". $sFName ."' title='". $sValue ."' type='". $sType ."' value='". $sValue ."'>\n";

						$sInputAdd = "size='76' maxlength='76'";	// Town
						$sInputAdd .= " tabindex='". ++$nTabIndex ."'";
						echo "	<INPUT ". $sReadOnly ." ". $sInputAdd ." class='". $sValueClass ."' style='text-align:left;' name='". $sFn ."' id='". $sFn ."' title='". $sText ."' type='". $sType ."' value=\"". $sText ."\" ". $sJs .">\n";
						echo "</TD>\n";
						break;

					case "Approved":								// Approved als Checkbox anzeigen
						echo "<TD class='td_ohneRahmen text_norm' align='left' colspan='". $nTabs ."'>\n";

						if ($nShowArt == 0)							// nur Anzeige
						{
							$sImg = ($sText == "") ? 'nok.jpg' : 'ok.jpg';
							echo "<img src='images/". $sImg ."' border='0'>\n";
						} 
						else 
						{
							$sChk = $sText == "" ? "" : " checked";

							if ($sChk == "" && $nDsnr == 0 && $position == "admin")	// Admin gibt bei der Neuanlage sofort frei - oder nicht
								$sChk = " checked";

							echo "<INPUT type='checkbox' name='". $sFn ."' id='". $sFn ."' value='". $sText ."' ". $sChk .">\n";
						}
						echo "</TD>\n";
						break;

					case "ApprovedBy": 								// 2 felder Approved By + Approved At
						echo "<TD colspan='". $nTabs ."' class='td_ohneRahmen'>\n";
						echo "". $aDbEntry['UserName'] . " - ". $aDbEntry['ApprovedAt'] ."\n";
						echo "</TD>\n";
						break;

					case "Uploads": 								// Uploaded File
						HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $aDbEntry['PuIFileName'], 15, 15, $nReederID), "width_40px ohne_rahmen text_norm", "text-align:left;", $nTabs);
						break;

					default:
						HtmlMakeInputField($sFn, $sType, "", $sText, $nShowArt == 0, "text-align:left;", "tabindex='". ++$nTabIndex ."'".$sInputAdd, $sJs, $nTabs, 'class=td_ohneRahmen');
						break;
				} // switch $sfN
				HtmlTrClose();										// TR Schliessen
			}
		} // foreach

		$sText = "";

		if ($sText != "") 
		{
			HtmlTrOpen();											// TR oeffnen
			HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);		// Leerzeile ausgeben (Abstand)
			echo "<TD class='td_ohneRahmen text_norm' align=left colspan='". $nMaxCol ."'>". $sText ."</TD>\n";
			HtmlTrClose();											// TR Schliessen
		}
	} // foreach

	HtmlMakeInputField("ID", "hidden", "", $nId, true, "", "", "", 1);
	HtmlMakeInputField("ClientID", "hidden", "", $nReederID, true, "", "", "", 1);
	if (($sRoleID == CLIENT_REEDER) && ($aDbEntry['Approved'] == 1))
		HtmlMakeInputField("Approved", "hidden", "", $aDbEntry['Approved'], true, "", "", "", 1);
	HtmlSubTableEnd();												// Tabelle beenden
} // PuIDetailsOut()


//---------------------------------------------------------------------------
//- Name		:	CheckMandatoryFields									-
//- Descript	:	Pflichtfelder pruefen									-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//-					(array)	 $aDbFields		- Datenbankfelder				-
//-					(array)	 $aColumnheader	- Tabellenfelder				-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	14.02.2014 - B. Fischer									-
//- change		:	20.02.2014 - B. Fischer									-
//-						- Approved + ApprovedBy zugefuegt					-
//---------------------------------------------------------------------------

function CheckMandatoryFields($aPostData, $aDbFields, $aColumnheader)
{
	$sMsg 	= "";													// Fehlertextfeld
	$bFirst = true;													// Erster Fehler

	foreach ($aDbFields AS $nKey => $aDbFieldEntry)
	{
		if (($aDbFieldEntry == "PuIContact") ||						// Contact Person kein Pflichtfeld
			($aDbFieldEntry == "PuIeMail") ||						// eMail kein Pflichtfeld
			($aDbFieldEntry == "PuIActiv") ||						// Activ kein Pflichtfeld
			($aDbFieldEntry == "Approved") ||						// Approved kein Pflichtfeld
			($aDbFieldEntry == "ApprovedBy") ||						// ApprovedBy kein Pflichtfeld
			($aDbFieldEntry == "Uploads"))							// Uploads kein Pflichtfeld
			continue;												// naechster Satz

		if (SecureInput($aPostData[$aDbFieldEntry]) == "")			// Pflichtfeld gefuellt ?
		{
			if ($bFirst == true)									// erster Fehler true
			{	
				$sMsg = "missing: ";								// Missing voranstellen
				$bFirst = false;									// erster Fehler false setzen
			}

			$sMsg .= $aColumnheader[$nKey].", ";					// Fehlertext erzeugen
		}
	} // foreach
	$sMsg = substr_replace($sMsg, "", -2);							// letztes Komma entfernen 

	return $sMsg;													// zurueck mit Fehlertext
} // CheckMandatoryFields()


//---------------------------------------------------------------------------
//- Name		:	GetPuIData												-
//- Descript	:	PuI Daten aus DB lesen									-
//- Args		:	(int)	$nDsnr		- Datensatznr						-
//- Ret-Values	:	(array) $aPuIData	- PuI Daten aus DB					-
//- created		:	13.02.2014 - B. Fischer									-
//- change		:	 3.03.2014 - B. Fischer									-
//-						- PuIFrom + PuIUntil zugefuegt						-
//---------------------------------------------------------------------------

function GetPuIData($nDsnr)
{
	global $bSqlExecAUS;

	$sSql	= "	SELECT		p.*
							, lu.UserName							AS	UserName
							, DATE_FORMAT(p.ApprovedAt, '%d.%m.%Y')	AS	ApprovedAt
							, DATE_FORMAT(p.PuIFrom, '%d.%m.%Y')	AS	PuIFrom
							, DATE_FORMAT(p.PuIUntil, '%d.%m.%Y')	AS	PuIUntil

				FROM		PuI										AS	p
				LEFT JOIN	lov_user								AS	lu	ON	lu.User_ID	=	p.ApprovedBy 
				WHERE		ID = ". $nDsnr ."
				ORDER BY	p.PuIName
			;";
	//ProtocN("PuIDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aPuIData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aPuIData; 
} // GetPuIData()


//---------------------------------------------------------------------------
//- Name		:	SavePuIDetails											-
//- Descript	:	PuI Daten in DB speichern								-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//-					(int)	 $nDsnr			- Datensatz Nr					-
//-					(array)	 $aDbFields		- DB Felder						-
//-					(array)	 $aColumnheader	- Tabellenfelder				-
//-					(string) $sRoleID		- Role ID						-
//- Ret-Values	:	(array)  $aMsg			- Fehlertext / ID (bei Insert)	-
//- created		:	14.02.2014 - B. Fischer									-
//- change		:	20.02.2014 - B. Fischer									-
//-						- Approved, ApprovedBy + ApprovedAt zugefuegt		-
//-					 3.03.2014 - B. Fischer									-
//-						- PuIFrom + PuIUntil zugefuegt						-
//-					13.03.2014 - B. Fischer									-
//-						- sRoleID zugefuegt									-
//-						- Nur MRQ darf approval setzen						-
//-						- Jede Aenderung des Reeders am Datensatz loescht	-
//-								approval									-
//-					16.10.2014 - B. Fischer									-
//-						- MSSqlRealEscapeString() eingebunden				-
//-					 8.09.2015 - B. Fischer									-
//-						- PuI immer Approved + Aktiv (Mantis: 0000225)		-
//---------------------------------------------------------------------------

function SavePuIDetails($aPostData, $nDsnr, $aDbFields, $aColumnheader, $sRoleID)
{
	global $bSqlExecAUS;
	$aMsg 	 = [];
	$sSetAdd = "";

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData);										// Debugausgabe des Arrays
	}

	$aMsg['TxT'] = CheckMandatoryFields($aPostData, $aDbFields, $aColumnheader);

	if ($aMsg['TxT'] == "")
	{
		$sClientID		= SecureInput($aPostData['ClientID']);
		$sPuIName		= MSSqlRealEscapeString(SecureInput($aPostData['PuIName']));
		$sPuIPostcode	= SecureInput($aPostData['PuIPostcode']);
		$sPuITown 		= MSSqlRealEscapeString(SecureInput($aPostData['PuITown']));
		$sPuIStreet		= MSSqlRealEscapeString(SecureInput($aPostData['PuIStreet']));
		$sPuICountry	= MSSqlRealEscapeString(SecureInput($aPostData['PuICountry']));
		$sPuIContact	= MSSqlRealEscapeString(SecureInput($aPostData['PuIContact']));
		$sPuITel		= SecureInput($aPostData['PuITel']);
		$sPuIeMail		= SecureInput($aPostData['PuIeMail']);
		$sID			= SecureInput($aPostData['ID']);
		$sPuIFrom		= sqlPrepareDate(SecureInput($aPostData['PuIFrom']));
		$sPuIUntil		= sqlPrepareDate(SecureInput($aPostData['PuIUntil']));

		isset($aPostData['PuIActiv']) ? $sPuIActiv = 1 : $sPuIActiv = 0;

		$sApproved	= 1;
		$sSetAdd 	= "	, ApprovedBy	= ". $_SESSION['UID'] ."
						, ApprovedAt	= CURRENT_TIMESTAMP
					  ";

		$nDsnr > 0 ? $bInsert = false : $bInsert = true;

		if ($bInsert == false)										// Update
		{
			$sSql = "	UPDATE 	PuI  
						SET 	PuIName			= '". $sPuIName ."'      
								, PuIStreet		= '". $sPuIStreet ."'  
								, PuIPostcode	= '". $sPuIPostcode ."'
								, PuITown		= '". $sPuITown ."'    
								, PuICountry	= '". $sPuICountry ."' 
								, PuIContact	= '". $sPuIContact ."' 
								, PuIeMail		= '". $sPuIeMail ."'   
								, PuITel		= '". $sPuITel ."'
								, PuIFrom		= ". $sPuIFrom ."
								, PuIUntil		= ". $sPuIUntil ."
								, PuIActiv		= '". $sPuIActiv ."'
								, Approved		= '". $sApproved ."'
								". $sSetAdd ."  
						WHERE 	ID = ". $nDsnr ."
					;";
		}
		else														// Insert
		{
			$sSql = "	INSERT INTO PuI
									(	
										ClientID
										, PuIName 
										, PuIStreet
										, PuIPostcode
										, PuITown
										, PuICountry
										, PuIContact
										, PuIeMail
										, PuITel
										, PuIFrom
										, PuIUntil
										, PuIActiv
									) 
								VALUES	
									(	
										". $sClientID ."
										, '". $sPuIName ."'
										, '". $sPuIStreet ."' 
										, '". $sPuIPostcode ."'
										, '". $sPuITown ."'
										, '". $sPuICountry ."'
										, '". $sPuIContact ."'
										, '". $sPuIeMail ."'
										, '". $sPuITel ."'
										, ". $sPuIFrom ."
										, ". $sPuIUntil ."
										, '". $sPuIActiv ."'
									)
					;";
		}
		//ProtocN("PuIDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);

			if ($aDbResult == false)
			{
				ProtocN("PuIDetails: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
				$aMsg['TxT'] = "PuIDetails: SavePuIDetails - Problems occurred when saving <br>";
			}
			else
			{
				if ($bInsert == true)
					$aMsg['ID'] = $db->insert_id();
			}

			unset($db);
		}
		else
			ProtocN("PuIDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	}

	return $aMsg;
} // SavePuIDetails()


?>