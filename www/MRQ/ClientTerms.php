<?php

//---------------------------------------------------------------------------
//- Name	: 	ClientTerms.php												-
//- Descript:	Aufbau der HTML Page fuer Client Terms						-
//- created	:	 6.12.2012 - A. Bruckardt									-
//- change	:	12.12.2012 - B. Fischer										-
//-					- path in SQL Abfrage zugefuegt							-
//-				17.12.2012 - B. Fischer										-
//-					- Lfdnr aus Tabelle entfernt.							-
//-					- Filename aus Tab entfernt.							-
//-					- Comments -> Contents und an Pos von Filename gesetzt	-
//-				13.11.2013 - B. Fischer										-
//-					- SOURCE BEAUTIFY										-
//-					- Spalte "ContractButtonID" + "ButtonText" zugefuegt	-
//-					- SelectContractButton()			zugefuegt			-
//-					- DisplayRows()						geaendert			-
//-					- SaveMe()							geaendert			-
//-				28.04.2014 - B. Fischer										-
//-					- $nBack2Report eingebunden	(Back to Report)			-
//-				27.08.2014 - B. Fischer										-
//-					- SaveMe()							geaendert			-
//-																			-
//- 			 7.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				16.03.2015 - B. Fischer										-
//-					-  MRQ darf PMSC Term hochladen / bearbeiten			-
//-				21.08.2015 - B. Fischer										-
//-					- Spalte Active in Tabelle zugefuegt					-
//-					- DisplayRows()						geaendert			-
//-					- SaveMe()							geaendert			-
//-				27.06.2019 - B. Fischer										-
//-					- SelectContractButton()			geaendert			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
DisplayRows();
DisplayClient();
ReadClient();
SaveMe();
SelectContractButton();
*/


require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');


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
$sTitle			= "Client Terms";									// Formulartitel - wird unten geaendert
$sName			= "ClientTerms";									// Name HTML Funktion
$sJSFileName	= "ClientTerms";									// JavaScript File
$sHelpFile		= "ClientTerms";									// Hilfedatei
$sTable			= "client_terms";									// DB Tabellenname
$sLogTable		= "ClientTerms";									// Logfile Tabelle
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMsg			= "";												// Fehlertext
$nFilter		= 0;												// Filterwert
$sMode 			= $_GET['mode'];									// Modus uebernehmen
$sListe			= $_GET['lst'];										// zugehoeriges Listenformular von dem der Aufruf stammt
$nDsnr			= $_GET['key'];										// Client ID
$aTmpArg 		= [];


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");

$aUserData = GetUserDetailsByUserId($nUID);							// ein Client darf hier nur seine eigenen Daten sehen
//DebugArray($aUserData);

if (isset($aUserData[1]['fk_company']) && $aUserData[1]['fk_company'] != '') 
{
	$nClientID = $aUserData[1]['fk_company'];
//	$sRoleID = $aUserData[1]['role'];
	$sRoleID	= $_SESSION['Role'];								// Role ID merken
}
else
	$nClientID = 0;


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['client'])	&& $_GET['client'] 	!= "" 	? $nClientID	= $_GET['client']	: "";
isset($_GET['r'])		&& $_GET['r'] 		!= "" 	? $sRoleID		= $_GET['r']		: $sRoleID = "";
isset($_GET['CRep'])	&& $_GET['CRep'] 	!= "" 	? $nBack2Report	= $_GET['CRep']		: $nBack2Report = "0";

$aTmpArg['Back2Report'] = $nBack2Report;

if ($sRoleID == '' && isset($_POST['role']))						// gemerkte Role wieder verwenden
	$sRoleID = SecureInput($_POST['role']);

if (!isset($_GET['m']) && isset($_POST['menu']))					// gemerkte Menuekennung wieder verwenden
	$_GET['m'] = SecureInput($_POST['menu']);


switch ($sRoleID)													// Titel anpassen an die Role
{
	case CLIENT_REEDER:
		$sTitle	= "Ship Manager Terms";
		break;

	case CLIENT_BROKER:
		$sTitle	= "Broker Terms";
		break;

	case CLIENT_PMSC:
		$sTitle	= "PMSC Terms";
		break;

	case '':
		$sTitle	= "MRQ Terms";
		break;
} // switch RoleID



if ($sRoleID != '') 
{
	$aColumnheader	= ["Contents", "Button ID", "Button text", "uploaded", "by", "Valid from", "approved", "at", "by", "active<br>from", "Active"];
	$aDbFields		= ["comment", "ContractButtonID", "ButtonText", "uploaded", "uploader", "datefrom", "approved", "approvedAt", "approver", "ActiveFrom", "Active"];
} 
else 
{
	$aColumnheader	= ["Contents", "Button ID", "Button text", "uploaded", "by", "Valid from", "approved", "at", "by", "active<br>from", "Active"];
	$aDbFields		= ["comment", "ContractButtonID", "ButtonText", "uploaded", "uploader", "datefrom", "approved", "approvedAt", "approver", "ActiveFrom", "Active"];
}


//---
//- Mode Auswerten
//---
$sMode == "edit" ? 	$bReadOnly = false : $bReadOnly = true;			// Edit Modus ? 
$sBodyFunction = '';

if ($sMode == "save")												// Save Modus? 
{
	$nDsnr = SaveMe($_POST, $nDsnr, $nUID, $sLogTable);				// Aenderungen speichern
	// Hierdurch wird die aufrufende Liste aktualisiert und zeigt Aenderungen sofort an 
	//$sBodyFunction = "<BODY style='background-color:". $sBgColor .";' onload=\"RefreshOpener();\">";
}

if ($sMode == 'edit') 
	$bReadOnly = false;
else
	$nDsnr = 0;


//---
//- JavaScript
//---
$sJs =  "	

			var popup = null;

			function RefreshOpener()								// aufrufende Liste aktualisieren!
			{
				var form = window.opener.document.cc;
				form.action='".$sListe."?B=". $nMenuID ."&key=".$nClientID."';
				form.submit();
				// Achtung - eine evtl Sortierung wird nicht beibehalten, falls keine Vorkehrungen dafuer getroffen sind!
			} // RefreshOpener


			function SubmitClientTerms(mode) 
			{
				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&m=".$_GET['m']."&lst=".$sListe."&r=".$sRoleID."&key=".$nClientID."&mode='+mode;
				document.data.submit();
			} // SubmitBoarding


			function funUnloadMe() 
			{
				document.data.action='Menu.php';
				document.data.submit();
			} // funUnload_e()


			function funClientTerms(mode)
			{
				switch (mode) 
				{
					case 'back':
					case 'close':
						//	RefreshOpener() 						// das wird bereits beim Speichern gemacht

						if (popup && !popup.closed)					// 	wenn das Uploadfenster noch geoeffnet ist, dann wird es nun geschlossen 
							popup.close();

						if (mode == 'close') 
						{
							window.close();
							break;
						}

						funUnloadMe(); 								// zurueck ins Menue
						break;

					case 'cancel':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&m=".$_GET['m']."&lst=".$sListe."&r=".$sRoleID."&client=".$nClientID."';
						document.data.submit();
						break;

					case 'new':
						popup = funOpenUpload($nMenuID, 'TERMS', $nClientID, '$sOriginalFile');
						break;
				} // switch
			} // funClientTerms()


			function perform(mode, key)	
			{
				switch (mode) 
				{
					case 'save':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&CRep=". $nBack2Report ."&m=".$_GET['m']."&lst=".$sListe."&r=".$sRoleID."&client=".$nClientID."&key='+key+'&mode=save';
						document.data.submit();
						break;

					case 'edit':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&CRep=". $nBack2Report ."&m=".$_GET['m']."&lst=".$sListe."&r=".$sRoleID."&client=".$nClientID."&key='+key+'&mode=edit';
						document.data.submit();
						break;
				} // switch
			} // funClientTerms()

	";


//---
//- HTML Start Bereich erzeugen
//---
// ProtocN("ClientTerms: sRoleID", $sRoleID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("ClientTerms: bSelectReeder", $bSelectReeder, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("ClientTerms: nClientID", $nClientID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
$aTmpArg['NewTerm'] = true;
$bSelectReeder = false;
$bSelectPmsc = false;

if ($_SESSION['Role'] == "")										// MRQ
{
	if (($sRoleID == CLIENT_REEDER) || ($sRoleID == CLIENT_BROKER))
	{
		$bSelectReeder = true;
		$aTmpArg['NewTerm'] = false;
	}
	elseif ($sRoleID == CLIENT_PMSC)
	{
		$bSelectPmsc = true;
		$aTmpArg['NewTerm'] = $nClientID > 0 ? true : false;		// MRQ darf PMSC Term hochladen / bearbeiten
	}
}

HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);		// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, $sBodyFunction, $nClientID, $_GET['m'], '', '', $sJSFileName, 0, $aTmpArg);	// HTML Body aufbauen (lib)

if ($_SESSION['Role'] == "")										// MRQ
{
	if ($bSelectReeder == true)
		SelectReeder($nMenuID, $nClientID, $sRoleID, $sOriginalFile, $sActive);
	elseif ($bSelectPmsc == true)
		SelectPmsc($nMenuID, $nClientID, $sRoleID, $sOriginalFile, $sActive);
}

//printf("nClientID=(%s), sRoleID=(%s), SessionRole=(%s)<br>\n", $nClientID, $sRoleID, $_SESSION['Role']);
if ((($nClientID != "0") && ($sRoleID != "")) ||
	(($nClientID == "0") && ($sRoleID == "") && ($_SESSION['Role'] == "")))
{
	DisplayClient($nClientID);
	HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, '', 2);


//---
//- DB Daten bereitstellen
//---
	$sSql = "	SELECT		ct.ID
							, ct.LfdNr
							, ct.filename
							, ct.path
							, DATE_FORMAT(ct.uploaded, '%d.%m.%Y')		AS	uploaded
							, DATE_FORMAT(ct.validfrom, '%d.%m.%Y')		AS	datefrom
							, ct.approved								AS	approved
							, DATE_FORMAT(ct.approved, '%d.%m.%Y')		AS	approvedAt
							, DATE_FORMAT(ct.ActiveFrom, '%d.%m.%Y')	AS	ActiveFrom
							, ct.comment								AS	comment
							, ct.ContractButtonID						AS	ContractButtonID
							, ct.ButtonText								AS	ButtonText
							, ct.Active									AS	Active
							, lc.name									AS	client
							, luup.UserName								AS	uploader
							, luapp.UserName							AS	approver 
				FROM		client_terms								AS	ct
				LEFT JOIN	lov_clients									AS	lc		ON lc.ID = ct.fk_client 
				LEFT JOIN	lov_user									AS	luup	ON luup.User_ID = ct.uploadedBy 
				LEFT JOIN	lov_user									AS	luapp	ON luapp.User_ID = ct.approvedBy 
				WHERE		fk_client = ". $nClientID ." 
							AND category = ". FILEKAT_TERMS ."
			";

	if ($nDsnr > 0) 
		$sSql .= " AND ct.ID= ". $nDsnr ."";

	$sSql .= " ORDER BY ActiveFrom DESC, datefrom DESC, ct.LfdNr DESC;";			
	//ProtocN("ClientTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);


//---
//- Eigener Daten-/Tabellenbereich
//---
	DisplayRows($aBerechtigung, $nBerID, $sMode, $nClientID, $aDbData, $aDbFields, $aColumnheader, $nDsnr, $bReadOnly, $sOriginalFile);


//---
//- HTML End Bereich erzeugen
//---
	HtmlTabHeaderFoot($sName);
}

HtmlMakeInputField("role", "hidden", "", $sRoleID, true);			// Role ID merken
HtmlMakeInputField("menu", "hidden", "", $_GET['m'], true);			// Menuekennung merken
HtmlMakeInputField("ClientId", "hidden", "", $nClientID, true);		// Client ID merken

HtmlBodyFoot($sName);												// Body Ende
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//--- 

//---------------------------------------------------------------------------
//- Name		:	DisplayRows												-
//- Descript	:	Tabelle mit Inputfelder fuer Programm Konfiguration		-
//-					HTML Dialog	erzeugen									-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(string) $sMode			- Modus (z.B. Edit)				-
//-					(int)    $nClientID			- Datensatznummer			-
//-					(bool)   $bReadOnly		- Nur Lesemodus (schreibgesch.) -
//-					(string) $sOriginalFile	- dieser Filename hier			-
//- Ret-Values	:	keine (void)											-
//- created		:	22.06.2010 - B. Fischer									-
//- change		:	13.11.2013 - B. Fischer									-
//-						- Verarbeitung von ContractButtonID + ButtonText	-
//-							eingebunden										-
//-						- SelectContractButton() eingebunden				-
//-					21.08.2015 - B. Fischer									-
//-						- case "Active" zugefuegt							-
//---------------------------------------------------------------------------

function DisplayRows($aBerechtigung, $nBerID, $sMode, $nClientID, $aDbData, $aDbFields, $aColumnheader, $nDsnr, $bReadOnly, $sOriginalFile)
{
	global $position;
	$nMaxCol 		= 5;
	$nLabelColumn	= 2;
	$nTabIndex  	= 0;	
	$nZeile 		= 0;

	$bApprove = (strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "ADMIN");

	if ((is_countable($aDbData) ? count($aDbData) : 0) > 0)
	{
		foreach($aDbData as $nDbKey => $aDbEntry)
		{
			echo "	<TR>\n";
			$nId = $aDbEntry['ID'];									// Bnr ID

			foreach ($aDbFields as $nKey => $sFn)
			{
				$sType 		= "text";								// default Textfeld
				$sText		= "";									// Ausgabetext
				$sStyle2 	= "";									// Style
				$sOption 	= "";									// Option
				$sChk		= '';
				$nShowArt	= 0;									// 0 = Anzeige, 1 = Inputfield
				$bDropdown	= false;

				if ($nZeile % 2 == 0)
					$sStyleFirst = "'";
				else 
					$sStyleFirst = "'background-color:Gainsboro;";

				$sText = $aDbEntry[$sFn];		

				switch ($sFn)										// Auswerten den Feldnamens
				{
					case "Active":
						$sStyle2 	= "width:30px;";
						$nShowArt = $bReadOnly ? 0 : 1;
						break;

					case "approved":
						$sStyle2 	= "width:30px;";
						$nShowArt = $bReadOnly ? 0 : 1;
						break;

					case "ButtonText":
						$nShowArt = $bReadOnly ? 0 : 1;
						break;

					case "ContractButtonID":
						$nShowArt = $bReadOnly ? 0 : 1;
						$bDropdown = true;
						$sStyle2 	= "text-align:center;";
						break;

					case "comment":
						$nShowArt = $bReadOnly ? 0 : 1;
						$sStyle2 	= "width:300px;white-space:nowrap;";
						break;

					case "datefrom":
						$sStyle2 	= "width:80px;";
						$nShowArt = $bReadOnly ? 0 : 1;
						if ($nShowArt > 0)							// valid from soll nicht geaendert werden duerfen, wenn es bereits active ist 
						{
							if ($aDbEntry['ActiveFrom'] != '')
								$nShowArt = 0;
						}
						break;

					case "LfdNr":
						$sStyle2 	= "width:30px;";
						break;

					case "Name":
						$sText		= htmlentities((string) $sText);
						$sStyle2 	= "width:300px;";
						break;

					case "uploaded":
						$sStyle2 	= "width:80px;";
						break;

					default:
						break;
				} // switch

				$sStyle = "style=". $sStyleFirst . $sStyle2 ."'";

				if ($nShowArt == 0 || $nDsnr != $nId) 
				{
					switch ($sFn) 
					{
						case "Active":
							if (($sText == '') || ($sText == 0)) 
								echo "<TD ". $sStyle ." align=center><img src=\"images/nok.jpg\" border=0></TD>\n";
							else
								echo "<TD ". $sStyle ." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";
							break;

						case "approved":
							if ($sText == '') 
								echo "<TD ". $sStyle ." align=center><img src=\"images/nok.jpg\" border=0></TD>\n";
							else
								echo "<TD ". $sStyle ." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";
							break;

						default:
							echo "<TD ". $sStyle .">". $sText ."</TD>\n";
							break;
					} // switch $sFn
				} 
				else 												// Edit Zeile
				{
					switch ($sFn) 
					{
						case "Active":								// Active setzen
							if ((strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "ADMIN") ||
								(strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "EDIT_INTERN"))
							{
								$sChkAktiv = (($sText == '') || ($sText == 0))  ? "" : "checked";
								echo "<td style=". $sStyle ." align=center><input type='checkbox' style=". $sStyle ." name='Active' value='". $nId ."' $sChkAktiv></td>\n";
							}
							else
							{
								//ProtocN("ClientTerms 2: sText", $sText, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
								if (($sText == '') || ($sText == 0)) 
									echo "<TD ". $sStyle ." align=center><img src=\"images/nok.jpg\" border=0></TD>\n";
								else
								{
									echo "<TD ". $sStyle ." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";
									HtmlMakeInputField("Active", "hidden", "", $nId, true);		// Aktiv Kennz. merken
								}
							}
							break;

						case "approved":							// Approved setzen
							if ((strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "ADMIN") ||
								(strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "EDIT_INTERN"))
							{
								$sChk = $sText != '' ?  "checked" : "";
								echo "<td style=". $sStyle ." align=center><input type='checkbox' style=". $sStyle ." name='approved' value='". $nId ."' $sChk></td>\n";
							}
							else
							{
								if ($sText == '') 
									echo "<TD ". $sStyle ." align=center><img src=\"images/nok.jpg\" border=0></TD>\n";
								else
									echo "<TD ". $sStyle ." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";
							}
							break;

						case "ContractButtonID":					// Button ID
							if ($bDropdown == true)
								SelectContractButton($sText);		// Button selektieren
							break;

						default:
							echo "<TD><input type=text ". $sStyle ." name='". $sFn ."' value='". $sText ."' ". $sOption ."></TD>\n";
							break;
					} // switch $sFn
				}
			} // foreach

			$sStyle = "style=". $sStyleFirst . "'";

			if ($bReadOnly == true) 
			{
				if ($aBerechtigung[$nBerID]['RW'] == 1)
				{
					echo "<TD class='width_10px' $sStyle>\n";
					echo "<input class='button_border' $sStyle type='button' value='edit' name='edit' onclick=\"javascript:perform('edit','". $nId ."');\">\n";
					echo "</TD>\n";
					echo "<TD class='width_10px' $sStyle>\n";
					echo "<input class='button_border' $sStyle type='button' value='show' name='show' onclick=\"javascript:OpenWindowShowFile('$aDbEntry[path]','$aDbEntry[filename]');\">\n";
					echo "</TD>\n";
				} 
				else 
				{
					echo "<TD class='width_10px' $sStyle colspan='2'>&nbsp;</TD>\n";
				}
			} 
			else 
			{
				if ($nDsnr == $nId)	
				{
					echo "<TD class='width_10px' $sStyle>\n";
					echo "<input class='button_border' $sStyle type='button' value='save' name='save' onclick=\"javascript:perform('save','". $nId ."');\">\n";
					echo "</TD>\n";
					echo "<TD class='width_10px' $sStyle>\n";
					echo "<input class='button_border' $sStyle type='button' value='cancel' name='cancel' onclick=\"javascript:funClientTerms('cancel');\">\n";
					echo "</TD>\n";
				} 
				else 
				{
					echo "<TD class='width_10px' $sStyle colspan='2'>&nbsp;</TD>\n";
				}
			}

			$nZeile++;
		} // foreach
	}
} // DisplayRows()


//---------------------------------------------------------------------------
//- Name		:	DisplayClient											-
//- Descript	:	Client Name anzeigen									-
//- Args		:	(int)	 $nClientID		- Datensatznummer				-
//- Ret-Values	:	keine (void)											-
//- created		:	? - A. Bruckardt										-
//- changes		:															-
//---------------------------------------------------------------------------

function DisplayClient($nClientID)
{
	$sText = '';
	if ($nClientID == 0) 
		$sText = 'MRQ';
	else
		$sText = ReadClient($nClientID);

	echo "<TR><TD class='text_bold ohne_rahmen'>&nbsp;&nbsp;&nbsp;Company:\n";
	echo htmlentities((string) $sText);
	echo "</TD></TR>\n";
} // DisplayClient()


//---------------------------------------------------------------------------
//- Name		:	ReadClient												-
//- Descript	:	Client Namen aus DB lesen								-
//- Args		:	(int)	 $nClientID		- Datensatznummer				-
//- Ret-Values	:	(string) $aData Name	- Client Namen					-
//- created		:	? - A. Bruckardt										-
//- changes		:															-
//---------------------------------------------------------------------------

function ReadClient($nClientID)
{
	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		ID = ". $nClientID ."
				;";	
	//ProtocN("ClientTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aData	= $db->GetDBAssoc($sSql);
	unset($db);

	//DebugArray($aData, "ClientTerms - ReadClient - aData);		// DEBUG Ausgabe

	return $aData[1]['Name'];
} // ReadPMSC()


//---------------------------------------------------------------------------
//- Name		:	SaveMe													-
//- Descript	:	Im HTML Formular erfasste Daten in DB Speichern			-
//- Args		:	(array)	 $aPostData		- Daten aus Formular (POST)		-
//-					(int)	 $nClientID		- Datensatznummer				-
//-					(int)	 $nUID			- User ID						-
//-					(string) $sLogTable		- fuer Stammdatenprotokoll		-
//- Ret-Values	:	(bool) true = ok, false = Datenbankfehler				-
//- created		:	 6.04.2011 - B. Fischer									-
//- changes		:	13.11.2013 - B. Fischer									-
//-						- $sButtonId + $sButtonText zugefuegt				-
//-					27.08.2014 - B. Fischer									-
//-						- Button ID eines alten Eintrags loeschen, wenn 	-
//-							ein neuer Eintrag mit gleicher Button ID 		-
//-							aktiviert wird									-
//-					21.08.2015 - B. Fischer									-
//-						- $nActive zugefuegt								-
//---------------------------------------------------------------------------

function SaveMe($aPostData, $nDsnr, $nUID, $sLogTable)
{
	$sSql = null;
 global $bSqlExecAUS;

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData);										// Debugausgabe des Arrays
	}

	$sValidFrom  = isset($aPostData['datefrom']) ? sqlPrepareDate(SecureInput($aPostData['datefrom']), "0:0:1") : 'NULL';
	$sComment	 = SecureInput($aPostData['comment']);
	$sButtonId	 = SecureInput($aPostData['ContractButtonId']);
	$sButtonText = SecureInput($aPostData['ButtonText']);
	$nClientId	 = SecureInput($aPostData['ClientId']);

	isset($aPostData['Active']) && $aPostData['Active']	!= "0"	? $nAktive = 1 : $nAktive = 0;
	$nAktive == 0 ? $sButtonId = 0 : "";

	//ProtocN("ClientTerms: nAktive", $nAktive, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($nDsnr > 0)													// hier gibt es nur Updates 
	{
		$nCheckID = "";
		$sSqlCheck = "	SELECT	ID
						FROM	client_terms
						WHERE	fk_client = ". $nClientId ."
								AND ContractButtonID = ". $sButtonId ."
					;";
		//ProtocN("ClientTerms: sSqlCheck", $sSqlCheck, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		$db 	= new db();
		$aDummy	= $db->GetSqlValue($sSqlCheck, $nCheckID);
		unset($db);
		//ProtocN("ClientTerms: nCheckID", $nCheckID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		//ProtocN("ClientTerms: nDsnr", $nDsnr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if (($nCheckID != "") &&
			($nCheckID != $nDsnr) &&								// Wenn bereits ein Term mit dieser Button ID
			(isset($aPostData['approved']) && $aPostData['approved'] == $nDsnr))
		{
			$sSqlDel = "UPDATE client_terms
						SET ContractButtonID	= NULL
						WHERE ID = ". $nCheckID ."
					;";

			if ($bSqlExecAUS == false)
			{
				$db 		= new db();
				$aDbResult	= $db->execute($sSqlDel);
				unset($db);

				if ($aDbResult == false)							// Alte Button ID loeschen
				{
					ProtocN("ClientTerms: Problems occurred when saving", $sSqlDel, false, __FUNCTION__, __LINE__, "Err.log");
					return 0;
				}
			}
			else
				ProtocN("ClientTerms: sSqlDel", $sSqlDel, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		}

		$sSetAdd = $sValidFrom != '' ? ", validfrom	= ". $sValidFrom ."" : "";

		$sSql = "UPDATE client_terms
					SET comment		= 		'". $sComment ."'
						, ContractButtonID	= ". $sButtonId ."
						, ButtonText		= '". $sButtonText ."'
						, Active			= ". $nAktive ."
						". $sSetAdd ."
					WHERE ID = ". $nDsnr ."
		;";
	}
	//ProtocN("ClientTerms: UPDATE - ValidFrom - sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("ClientTerms: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			return 0;
		}
	}
	else
		ProtocN("ClientTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if (isset($aPostData['approved']))								// ActiveFrom soll entweder validfrom oder das aktuelle Datum annehmen, je nachdem was groesser (spaeter) ist 
	{
		$sSql = "	UPDATE 	client_terms 
					SET 	approved 			= CURRENT_TIMESTAMP
							, approvedBy 		= ". $nUID ."
							, Active			= ". $nAktive ."
							, ActiveFrom 		= 	CASE 	WHEN 	CURRENT_TIMESTAMP > validfrom 
															THEN 	CURRENT_TIMESTAMP 
															ELSE 	validfrom 
															END
					WHERE 	approved IS NULL 
							AND ID = ". $nDsnr ."
				;";
	} 
	else 
	{
		$sSql = "	UPDATE 	client_terms 
					SET 	approved 			= NULL
						/*	, ContractButtonID	= NULL */
							, approvedBy		= NULL
							, ActiveFrom		= NULL
							, Active			= ". $nAktive ."
					WHERE 	approved IS NOT NULL 
							AND ID = ". $nDsnr ."
				;";
	}
	//ProtocN("ClientTerms: UPDATE - approved - sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("ClientTerms: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			return 0;
		}
	}
	else
		ProtocN("ClientTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $nDsnr;
} // SaveMe()


//---------------------------------------------------------------------------
//- Name		:	SelectContractButton									-
//- Descript	:	Selectieren des Contract Term Buttons					-
//- Args		:	(int)	 $nButtonId		- Button ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	13.11.2013 - B. Fischer									-
//- changes		:	27.06.2019 - B. Fischer									-
//-						- Auswahl "Indian Ocean" zugefuegt					-
//---------------------------------------------------------------------------

function SelectContractButton($nButtonId)
{
	$aContractButtons = ["Button 1", "Button 2", "Button 3", "Westafrica"];

	echo "<TD class='norm_text ohne_rahmen'>\n";
	echo "<SELECT name='ContractButtonId' id='ContractButtonId'>\n";

	foreach ($aContractButtons AS $nButtonKey => $aContractButtonsEntry)
	{
		$sSelected = ($nButtonId - 1) == $nButtonKey ? " selected" : "";
		echo "<OPTION value='". ($nButtonKey + 1) ."' ". $sSelected ."> ". $aContractButtonsEntry ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "</TD>\n";
} // SelectContractButton()


//---------------------------------------------------------------------------
//- Name		:	SelectPMSC												-
//- Descript	:	HTML Selectionsbox (DropDown) PMSC						-
//- Args		:	(int) 	 $nMenuID		- Menue ID						-
//-					(int) 	 $nPmscID		- PMSC ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.09.2013 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SelectPMSC($nMenuID, $nClientID, $sRoleID, $sOriginalFile, $sActive)
{
	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		role = '" . CLIENT_PMSC . "'
								AND deleted IS NULL
								AND activated IS NOT NULL 
					ORDER BY	Name
				;";	
	//ProtocN("ClientTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aPmsc	= $db->GetDBAssoc($sSql);
	unset($db);
	//DebugArray($aPmsc, "ClientTerms - SelectPMSC - aPmsc");		// Debug Ausgabe

	HtmlTrOpen();
	echo "<TD class='norm_text ohne_rahmen'> Select PMSC:\n";
	echo "<SELECT class='width_180px' name='Pmsc' id='Pmsc' onChange=\"self.location='". $sOriginalFile ."?B=". $nMenuID ."&amp;r=". $sRoleID ."&amp;client=' + this.options[this.selectedIndex].value; return true;\">\n";

	echo "<OPTION value=''>&nbsp;</OPTION>\n";

	foreach ($aPmsc AS $aPmscEntry)
	{
		$nClientID == $aPmscEntry['ID'] ? $sSelect = " selected" : $sSelect = "";
		echo "<OPTION value='". $aPmscEntry['ID'] ."' ". $sSelect .">". $aPmscEntry['Name'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "</TD>\n";
	HtmlTrClose();
} // SelectPMSC()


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

function SelectReeder($nMenuID, $nReederID, $sRoleID, $sOriginalFile, $sActive)
{
	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)

	$sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		deleted IS NULL 
								AND activated IS NOT NULL 
								AND role = '" . CLIENT_REEDER . "' 
					ORDER BY	Name
				;";	
	//ProtocN("ClientTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aDatas	= $db->GetDBAssoc($sSql);
	unset($db);
	//DebugArray($aDatas, "ClientTerms - SelectReeder: aDatas"); 	// Debug Ausgabe

	HtmlTrOpen();
	echo "<TD class='norm_text ohne_rahmen'> Select ship manager:\n";
	echo "<SELECT class='width_180px' name='reeder' id='reeder' onChange=\"self.location='". $sOriginalFile ."?B=". $nMenuID ."&amp;r=". $sRoleID ."&amp;client=' + this.options[this.selectedIndex].value; return true;\">\n";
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
		{
			$sSelect = "";
		}
		echo "<OPTION value='". $aData['ID'] ."' ". $sSelect ."> ". htmlentities((string) $aData['Name']) ."</OPTION>\n";
	} // foreach
	echo "</select>\n";

	echo "</TD>\n";
	HtmlTrClose();
} // SelectReeder()


?>