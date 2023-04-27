<?php

//---------------------------------------------------------------------------
//- Name	:	LogisticPorts.php											-
//- Descript:	Logistic Ports verwalten									-
//- created	:	 7.05.2014 - B. Fischer										-
//- change	:	 5.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

define('AUTOSUGGEST', true); 										// Autosuggest einbinden
define('XBTOOLTIP', true); 											// XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
LogisticPortsOut();
GetLogisticPorts();
SaveLogisticPort();
SelectActiv();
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
$sName				= "LogisticPorts";								// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "LogisticPorts";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nDsnr				= $_GET['key'];									// Datensatznummer
$sTitle				= "Logistic Port Manager";						// Fenstertitel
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

if ($sRoleID != CLIENT_MRQ)
	die("Not authorized to use!!");


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['a']) && $_GET['a'] != "" ? $sActive 		= $_GET['a'] : $sActive 	= "active";
$sDsnr == "" ? $sDsnr = 0 : "";

if ($sMode == "save")
{
	$sMsg = SaveLogisticPort($_POST, $nDsnr);
	$nDsnr = 0;	
}


//---
//- JavaScript
//---
$sJs =  "

			function perform(mode, key)
			{
				switch (mode) 
				{
					case 'cancel':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&a=". $sActive ."';
						document.data.submit();
						break;

					case 'new':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&key='+key+'&a=". $sActive ."';
						document.data.submit();
						break;

					case 'edit':
					case 'save':
						document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&key='+key+'&a=". $sActive ."';
						document.data.submit();
						break;
				} // switch
			} // perform()


			function ActFilter(obj) 
			{
				var idx=obj.selectedIndex;
				var selected=obj.options[idx].value;
				var o = document.getElementById('reading');
				if (o) 
					o.innerHTML = 'reading data ...';

				self.location='". $sOriginalFile ."?B=". $nMenuID ."&m=". $_GET['m']."&a=' + selected; 
			} // ActFilter()

		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "", "", "", "", "", 0, $aTmpArg);

SelectActiv($sActive);
LogisticPortsOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $sActive, $nDsnr);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		:	LogisticPortsOut										-
//- Descript	:	Anzeigen Logistic Ports									-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Programm Name					-
//-					(array)	 $sOriginalFile	- Dieses php file				-
//-					(string) $sMode			- Modus							-
//-					(string) $sActive		- Aktiv Kennzeichen				-
//-					(int)	 $nDsnr			- Datensatz Nr					-
//- Ret-Values	:	keine (void)											-
//- created		:	 7.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function LogisticPortsOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $sActive, $nDsnr)
{
	$nZeile	= 0;

	$sMode == "edit" ? $bReadOnly = false : $bReadOnly = true;		// Felder freigeben

	$aColumnheader	= ["Port name", "activ"];
	$aDbFields		= ["PortName", "Aktiv"];
	HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 2);

	if ($sMode == "new")											// Neuen Satz einfuegen
	{
		HtmlMakeInputField("PortName", "text", "width_350px", "", false);
		HtmlMakeInputField("Aktiv", "checkbox", "ohne_rahmen", "", false, "", "", "", 1, "style='text-align:center;'");
		HtmlLeerTd(1, "ohne_rahmen");
	}

	$aDbData = GetLogisticPorts($sActive);							// Logistic Ports aus DB holen	
	//DebugArray($aDbData, "$aDbData");

	foreach($aDbData as $nDbKey => $aDbEntry)
	{
		HtmlTrOpen();												// TR Oeffnen
		$nId = $aDbEntry['PortID'];									// Bnr ID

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

			$sText 		= $aDbEntry[$sFn];		
			$sStyle2 	= "white-space:nowrap;";
			$sStyle 	= "style=". $sStyleFirst . $sStyle2 ."'";

			switch ($sFn) 
			{
				case "Aktiv":
					if (($nDsnr == $nId) &&
						($bReadOnly == false))
					{
						$sChk = $sText == 1 ? "checked" : '';
						echo "<TD ". $sStyle ." align='center'><input type='checkbox' ". $sStyle ." name='". $sFn ."' value='". $nId ."' ". $sChk ."></TD>\n";
					}
					else
					{
						if ($sText == '') 
							echo "<TD ". $sStyle ." align=center><img src=\"images/nok.jpg\" border=0></TD>\n";
						else
							echo "<TD ". $sStyle ." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";
					}
					break;

				default:
					if (($nDsnr == $nId) &&
						($bReadOnly == false))
					{
						echo "<TD><input class='width_350px' type='text' ". $sStyle ." name='". $sFn ."' value='". $sText ."'></TD>\n";
					}
					else
						echo "<TD class='width_350px' ". $sStyle .">". $sText ."</TD>\n";
					break;
			} // switch $sFn
		} // foreach

		$sStyle = "style=". $sStyleFirst . "'";


//---
//-	Buttons
//---
		if (($bReadOnly == true) &&
			($aBerechtigung[$nBerID]['RW'] == 1) && 
			($nDsnr == 0) &&
			($sMode != "new"))
		{
			echo "<TD class='width_button_bordero' ". $sStyle .">\n";
			echo "<input class='button_border' ". $sStyle ." type='button' value='Edit' name='Edit' onclick=\"javascript:perform('edit', '". $nId ."');\">\n";
			echo "</TD>\n";
		}
		else
		{
			if ($nDsnr == $nId) 
			{
				echo "<TD class='width_button_bordero' ". $sStyle .">\n";
				echo "<input class='button_border' ". $sStyle ." type='button' value='Cancel' onclick=\"javascript:perform('cancel', '". $nId ."');\">\n";
				echo "</TD>\n";
				echo "<TD class='width_button_bordero' ". $sStyle .">\n";
				echo "<input class='button_border' ". $sStyle ." type='button' value='Save'   onclick=\"javascript:perform('save',   '". $nId ."');\">\n";
				echo "</TD>\n";
			}
			else
				echo "<TD class='width_button_bordero' colspan='2' ". $sStyle .">&nbsp;</TD>\n";
		} 

		HtmlTrClose();												// TR Schliessen
		$nZeile++;
	} // foreach
	HtmlTabHeaderFoot();
} // LogisticPortsOut()


//---------------------------------------------------------------------------
//- Name		:	GetLogisticPorts										-
//- Descript	:	Lesen der Logistic Ports aus der DB						-
//- Args		:	(string)  $sActive			- Aktivfilter				-
//- Ret-Values	:	(array)	  $aLogisticPorts	- Array mit Port Daten		-
//- created		:	 7.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function GetLogisticPorts($sActive)
{
	$sWhereAdd = null;
 switch ($sActive) 
	{
		case 'active':
			$sWhereAdd .= "WHERE Aktiv = 1 ";
			break;

		case 'non active':
			$sWhereAdd .= "WHERE Aktiv = 0 ";
			break;

		case 'all':
			break;	
	} // switch $sActive

	$sSql	= 	"	SELECT		*
					FROM		LogisticPorts
								". $sWhereAdd ." 
					ORDER BY	PortName
				;";	
	//ProtocN("LogisticPorts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  			= new db();
	$aLogisticPorts	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aLogisticPorts;
} //GetLogisticPorts()


//---------------------------------------------------------------------------
//- Name		:	SaveLogisticPort										-
//- Descript	:	Speichern der Logistic Ports							-
//- Args		:	(array)  $aPostData		- POST Daten					-
//-					(int) 	 $nDsnr			- Datensatz ID					-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	 7.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SaveLogisticPort($aPostData, $nDsnr)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";														// Fehler Message

	if ($bSqlExecAUS == true)										// Speichern aktiviert ?
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData);										// Debugausgabe des Arrays
	}

	$nDsnr > 0 ? $bUpdate = true : $bUpdate = false;

	$sPortName = SecureInput($aPostData['PortName']);			// Bezeichnung einlesen

	if ($bUpdate == false)
		isset($aPostData['Aktiv']) ? $nAktiv = 1 : $nAktiv = 0;		// Aktiv ?
	else
		isset($aPostData['Aktiv']) && $aPostData['Aktiv'] != "" ? $nAktiv = 1 : $nAktiv = 0;	// Aktiv ?


	if ($bUpdate == true)											// Update
	{
		$sSql = "	UPDATE 	LogisticPorts  
						SET 	  PortName 	= '". $sPortName ."'
								, Aktiv			= ". $nAktiv ."
						WHERE 	PortID	= ". $nDsnr ."
				;";
	}
	else															// Insert
	{
		$sSql = "	INSERT INTO LogisticPorts
									(	
										PortName
										, Aktiv
									) 
								VALUES	
									(	
										'". $sPortName ."' 
										, ". $nAktiv ."
									)
					;";
	}
	//ProtocN("LogisticPorts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)										// Speichern aktiviert ?
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("LogisticPorts: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "LogisticPorts: Problems occurred when saving <br>";
		}
	}
	else
		ProtocN("LogisticPorts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;													// zurueck mit Fehlerhinweis
} // SaveLogisticPort()


//---------------------------------------------------------------------------
//- Name		:	SelectActiv												-
//- Descript	:	Filter (dropdown) fuer Selektion Aktiv/Non Aktiv		-
//- Args		:	(string) $sActiv		- Aktiv Kennzeichen				-
//-					(string) $sOriginalFile	- Dieser php Filename			-
//-					(int)	 $sMenuID		- Menu ID (Berechtigung)		-
//- Ret-Values	:	keine (void)											-
//- created		:	 4.03.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SelectActiv($sActiv)
{
	$aActiv = ["active", "non active", "all"];

	HtmlTrOpen();													// TR oeffnen
	echo "<TD class='norm_text ohne_rahmen'> View:\n";
	echo "<SELECT name='active' id='active' onChange=\"javascript:ActFilter(this);\">\n";

	foreach ($aActiv AS $nKey => $sEntry)
	{
		$sEntry == $sActiv ? $sFilter = "selected" : $sFilter = "";
		echo "<OPTION value='". $sEntry ."' ". $sFilter ."> ". $sEntry ." </OPTION>\n";
	} // foreach

	echo "</SELECT>";
	echo "</TD>\n";
	HtmlTrClose();													// TR schliessen
} // SelectActiv()


?>