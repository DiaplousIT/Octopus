<?php

//---------------------------------------------------------------------------
//- Name	:	PuIClub.php													-
//- Descript:	P&I Club Stammdaten anzeigen								-
//- created	:	13.02.2014 - B. Fischer										-
//- change	:	20.02.2014 - B. Fischer										-
//-					- PuIClubOut()						geaendert			-
//-					- SelectReeder()					zugefuegt			-
//-					- OwnFilter()						zugefuegt			-
//-					- GetPuIData()						geaendert			-
//-				 3.03.2014 - B. Fischer										-
//-					- PuIClubOut()						geaendert			-
//-					- GetPuIData()						geaendert			-
//-																			-
//- 			 9.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				 8.09.2015 - B. Fischer										-
//-					- PuIClubOut()						geaendert			-
//---------------------------------------------------------------------------

define('AUTOSUGGEST', true); 										// Autosuggest einbinden
define('XBTOOLTIP', true); 											// XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
PuIClubOut();
DeletePuI();
GetPuIData();
OwnFilter();
SelectReeder();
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
$sName				= "PuIClub";									// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "PuIClub";									// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sStep 				= $_GET['step'];								// Blaetterfunktion
$nDsnr				= $_GET['key'];									// Datensatznummer
$sTitle				= "P&I Club";									// Fenstertitel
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
isset($_GET["u"]) && $_GET["u"] != '' ? $nReederID	= $_GET["u"] : "";
isset($_GET['a']) && $_GET['a'] != "" ? $sActive 	= $_GET['a'] : $sActive = "active";
$aTmpArg['nReederId'] = $nReederID;

clearstatcache();													// Cache loeschen


//---
//- JavaScript
//---
$sJs =  "

			function perform(mode, key, menu, nClientId)
			{
				if (mode == 'delete') 
				{
					if (!confirm('Do you really want to delete this P&I?') == true)
						return;
				}

				if (mode == 'details') 
				{
					var width	= 800;
					var height	= 540;
 					var left	= (screen.width  - width) / 2;
					var top		= (screen.height - height) / 2;

					popup = window.open('PuIDetails.php?B=". $nMenuID ."&key='+key+'&u='+nClientId+'', 'PuIDetails', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
					return;
				}

				if (mode == 'new') 
				{
					var width	= 800;
					var height	= 540;
 					var left	= (screen.width  - width) / 2;
					var top		= (screen.height - height) / 2;

					popup = window.open('PuIDetails.php?B=". $nMenuID ."&u='+nClientId+'&key=0&mode=edit', 'PuIDetails', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
					return;
				}

				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&key='+key+'&m='+menu+'';
				document.data.submit();
			} // perform()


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
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, "", "", "", "", "", "", "", 0, $aTmpArg);

if ($sRoleID == "") 
	SelectReeder($nMenuID, $nReederID, $sOriginalFile, $sActive);
else
	$sActive = "all";

if ($nReederID != "") 
	PuIClubOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nReederID, $sActive);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	PuIClubOut												-
//- Descript	:	Tabelle zur Anzeige der PuI Stammdaten					-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sOriginalFile	- dieser Filename hier			-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(string) $sActive		- Anzeige Aktiv/Nicht Aktiv		-
//- Ret-Values	:	keine (void)											-
//- created		:	13.02.2014 - B. Fischer									-
//- change		:	20.02.2014 - B. Fischer									-
//-						- $nReederID zugefuegt								-
//-						- $sActive zugefuegt								-
//-					 3.03.2014 - B. Fischer									-
//-						- PuIFrom + PuIUntil in Tabelle zugefuegt			-
//-					 8.09.2015 - B. Fischer									-
//-						- PuI Until aus Tabelle rausgenommen				-
//---------------------------------------------------------------------------

function PuIClubOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nReederID, $sActive)
{
	$nZeile 		= 0;
	$aColumnheader	= ["Name", "Town", "Zip Code", "Street", "Country", "Contact Person", "Phone", "eMail", "from", "activated", "approved"];
	$aDbFields		= ["PuIName", "PuITown", "PuIPostcode", "PuIStreet", "PuICountry", "PuIContact", "PuITel", "PuIeMail", "PuIFrom", "PuIActiv", "Approved"];
	HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 1);

	$aDbData = GetPuIData($nReederID, $sActive);					// P&I Daten aus DB holen

	foreach($aDbData as $nDbKey => $aDbEntry)
	{
		HtmlTrOpen();												// TR Oeffnen
		$nId = $aDbEntry['ID'];										// Bnr ID

		foreach ($aDbFields as $nKey => $sFn)
		{
			$sText		= "";										// Ausgabetext
			$sStyle2 	= "";										// Style
			$sOption 	= "";										// Option
			$nShowArt	= 0;										// 0 = Anzeige, 1 = Inputfield

			if ($nZeile % 2 == 0)
				$sStyleFirst = "'";
			else 
				$sStyleFirst = "'background-color:Gainsboro;";

			$sText = $aDbEntry[$sFn];		

			switch ($sFn)											// Auswerten den Feldnamens
			{
				default:
					$sStyle2 	= "width:100px;white-space:nowrap;";
					break;
			} // switch

			$sStyle = "style=". $sStyleFirst . $sStyle2 ."'";

			switch ($sFn) 
			{
				case "PuIActiv":
				case "Approved":
					if ($sText == '') 
						echo "<TD ". $sStyle ." align=center><img src=\"images/nok.jpg\" border=0></TD>\n";
					else
						echo "<TD ". $sStyle ." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";

					break;

				default:
					echo "<TD ". $sStyle .">". $sText ."</TD>\n";
					break;
			} // switch $sFn
		} // foreach

		$sStyle = "style=". $sStyleFirst . "'";


//---
//-	Buttons
//---
		echo "<TD class='width_button_bordero' ". $sStyle .">\n";
		echo "<input class='button_border' ". $sStyle ." type='button' value='Details' name='Details' onclick=\"javascript:perform('details', '". $nId ."', '', '". $nReederID ."');\">\n";
		echo "</TD>\n";
		HtmlTrClose();												// TR Schliessen
		$nZeile++;
	} // foreach
} // PuIClubOut()


//---------------------------------------------------------------------------
//- Name		:	DeletePuI												-
//- Descript	:	PuI Datensatz deaktivieren								-
//- Args		:	(int)	 $nDsnr			- Datensatz Nr					-
//-					(int)	 $nUID			- User ID						-
//- Ret-Values	:	(string) $sMsg			- Fehlernachricht				-
//- created		:	13.02.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function DeletePuI($nDsnr, $nUID)
{
	global $bSqlExecAUS;
	$sMsg = "";

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");

	$sSql = "UPDATE PuI SET PuIActiv = 0, deletedBy = ". $nUID ." WHERE ID = ". $nDsnr .";";
	//ProtocN("PuIClub: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("PuIClub: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "PuIClub: Problems occurred when saving<br>";
		}
	}
	return $sMsg;
} // DeletePuI()


//---------------------------------------------------------------------------
//- Name		:	GetPuIData												-
//- Descript	:	PuI Daten aus DB lesen									-
//- Args		:	(int)	 $nReederId		- Reeder ID						-
//-					(string) $sActive		- Aktive/Deaktivierte			-
//- Ret-Values	:	(array) $aPuIData	- PuI Daten aus DB					-
//- created		:	13.02.2014 - B. Fischer									-
//- change		:	20.02.2014 - B. Fischer									-
//-						- $nReederID + $sActive zugefuegt					-
//-					 3.03.2014 - B. Fischer									-
//-						- PuIFrom + PuIUntil zugefuegt						-
//---------------------------------------------------------------------------

function GetPuIData($nReederID, $sActive)
{
	$sWhereAdd = null;
    switch ($sActive) {
		case 'active':
			$sWhereAdd .= "AND p.PuIActiv = 1 ";
			break;

		case 'non active':
			$sWhereAdd .= "AND p.PuIActiv = 0 ";
			break;

		case 'all':
			break;	
	} // switch $sActive

	$sSql	= "	SELECT		p.*
							, DATE_FORMAT(p.PuIFrom, '%d.%m.%Y')	AS	PuIFrom
							, DATE_FORMAT(p.PuIUntil, '%d.%m.%Y')	AS	PuIUntil

				FROM		PuI							AS	p
				WHERE		p.ClientID = ". $nReederID ."
							". $sWhereAdd ."
				ORDER BY	p.PuIName
			;";
	//ProtocN("PuIClub: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aPuIData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aPuIData; 
} // GetPuIData()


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
//- Name		:	SelectReeder											-
//- Descript	:	HTML Selectionsbox (DropDown) Reeder					-
//- Args		:	(int) 	 $nMenuID		- Menue ID						-
//-					(int) 	 $nReederID		- Reeder ID						-
//-					(string) $sOriginalFile	- Dieser Filename hier			-
//-					(string) $sActive		- Aktiv Kennzeichen				-
//- Ret-Values	:	keine (void)											-
//- created		:	20.02.2014 - B. Fischer									-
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
	//ProtocN("PuIClub: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aDatas	= $db->GetDBAssoc($sSql);
	unset($db);
	//DebugArray($aDatas, "PuIClub - SelectReeder - aDatas);		// Debug Ausgabe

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

	if ($bSelected == true)
		OwnFilter($sActive, $sOriginalFile, $nMenuID);

	echo "</TD>\n";
	echo "</TR>\n";
} // SelectReeder()


?>