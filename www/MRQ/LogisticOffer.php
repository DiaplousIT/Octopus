<?php

//---------------------------------------------------------------------------
//- Name	:	LogisticOffer.php											-
//- Descript:	Logistic Angebots verwalten									-
//- created	:	 8.05.2014 - B. Fischer										-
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
LogisticOfferOut();
FilterOut();
GetLogisticOffer();
SaveLogisticOffer();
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
$sName				= "LogisticOffer";								// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "LogisticOffer";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nDsnr				= $_GET['key'];									// Datensatznummer
$sTitle				= "Logistic offer management";					// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index
$nClientId			= 0;											// Client ID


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
	$nClientId = $aUserData[$nDefIdx]['fk_company'];
//ProtocN("LogisticOffer: nClientID", $nClientId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['a']) && $_GET['a'] != "" ? $sActive 		= $_GET['a'] : $sActive 	= "active";
isset($_POST['ClientID'])	&& $_POST['ClientID'] 	!= "" ? $nClientId		= SecureInput($_POST['ClientID'])	: "";
isset($_POST['PortID'])		&& $_POST['PortID'] 	!= "" ? $nPortId		= SecureInput($_POST['PortID'])		: $nPortId = 0;
isset($_POST['active'])		&& $_POST['active'] 	!= "" ? $sActive		= SecureInput($_POST['active'])		: "";

$sDsnr == "" ? $sDsnr = 0 : "";

if ($sMode == "save")
{
	$sMsg = SaveLogisticOffer($_POST, $nDsnr);
	$nDsnr = 0;	
}


//---
//- JavaScript
//---
$sJs =  "


			function ActFilter(obj) 
			{
				var idx=obj.selectedIndex;
				var selected=obj.options[idx].value;
				var o = document.getElementById('reading');
				if (o) 
					o.innerHTML = 'reading data ...';

				self.location='". $sOriginalFile ."?B=". $nMenuID ."&m=". $_GET['m']."&a=' + selected; 
			} // ActFilter()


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


			function ShowOffer()
			{
				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."';
				document.data.submit();
			} // ShowOffer()

		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "", "", "", "", "", 0, $aTmpArg);

FilterOut($sRoleID, $nClientId, $nPortId, $sActive);
LogisticOfferOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nDsnr, $sRoleID, $nClientId, $nPortId, $sActive);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);			                                            // HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		:	LogisticOfferOut										-
//- Descript	:	Anzeigen Logistic Ports									-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Programm Name					-
//-					(array)	 $sOriginalFile	- Dieses php file				-
//-					(string) $sMode			- Modus							-
//-					(int)	 $nDsnr			- Datensatz Nr					-
//-					(string) $sRoleID		- Role ID						-
//-					(int)	 $nClientId		- Client ID						-
//-					(int)	 $nPortId		- Port ID						-
//-					(string) $sActive		- Aktiv Kennzeichen				-
//- Ret-Values	:	keine (void)											-
//- created		:	 8.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function LogisticOfferOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nDsnr, $sRoleID, $nClientId, $nPortId, $sActive)
{
	global $nPostCurrency; 
	$nZeile	= 0;

	$sMode == "edit" ? $bReadOnly = false : $bReadOnly = true;		// Felder freigeben

	$aColumnheader	= ["Offer / Service", "$ price per unit", "activ"];
	$aDbFields		= ["Artikel", "Einzelpreis", "Aktiv"];
	HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 2);

	if ($sMode == "new")											// Neuen Satz einfuegen
	{
		HtmlMakeInputField("Artikel", "text", "", "", false, "width:400px");
		HtmlMakeInputField("Einzelpreis", "text", "", "", false);
		HtmlMakeInputField("Aktiv", "checkbox", "", "", false, "", "", "", 1, "style='text-align:center;'");
		HtmlMakeInputField("ClientID", "hidden", "", $nClientId, true);		// ClientID merken (???)
		HtmlLeerTd(1, "ohne_rahmen");
	}

	$aDbData = GetLogisticOffer($nClientId, $nPortId, $sActive);	// Logistic Ports aus DB holen	
	//DebugArray($aDbData, "$aDbData");

	foreach($aDbData as $nDbKey => $aDbEntry)
	{
		HtmlTrOpen();												// TR Oeffnen
		$nId = $aDbEntry['ID'];										// Datensatz ID

		foreach ($aDbFields as $nKey => $sFn)
		{
			$sText		= "";										// Ausgabetext
			$sStyle2 	= "";										// Style
			$sOption 	= "";										// Option
			$nShowArt	= 0;										// 0 = Anzeige, 1 = Inputfield
			$sType		= "text";									// Input Type

			if ($nZeile % 2 == 0)
				$sStyleFirst = "";
			else 
				$sStyleFirst = "background-color:Gainsboro;";

			$sText 		= $aDbEntry[$sFn];		
			$sStyle2 	= "";

			switch ($sFn)											// Tabellenfelder auswerten
			{
				case "Aktiv":										// Aktivkennzeichen
					$sStyle2 = "text-align:center;";

					if (($nDsnr == $nId) &&
						($bReadOnly == false))
					{
						$sType = "checkbox";
						$sChk = $sText == 1 ? "checked" : '';
					}
					else
					{
						if ($sText == '') 
							$sText = "<img src=\"images/nok.jpg\" border=0>";
						else
							$sText = "<img src=\"images/ok.jpg\" border=0>";
					}
					break;

				case "Artikel":
					$sStyle2 = "width:400px;";
					break;

				case "Einzelpreis":
					$sText = myNumberFormat($sText, $nPostCurrency);
					$sStyle2 = "text-align:right;width:80px;";
					break;

				default:
					break;
			} // switch $sFn

			$sStyle = $sStyleFirst . $sStyle2;
			//protoc("sText", $sText);

			if (($nDsnr == $nId) &&
				($bReadOnly == false))
				HtmlMakeInputField($sFn, $sType, "", $sText, $bReadOnly, $sStyle, $sChk, "", 1);
			else
				HtmlMakeLabel($sText, "norm_text", $sStyle);

		} // foreach


//---
//-	Buttons
//---
		if (($bReadOnly == true) &&
			($aBerechtigung[$nBerID]['RW'] == 1) && 
			($nDsnr == 0) &&
			($sMode != "new"))
		{
			HtmlMakeInputField("Edit", "button", "button_border", "Edit", true, "", "", "onclick=\"javascript:perform('edit', '". $nId ."');\"", 1, "style='". $sStyle ."'");
		}
		else
		{
			if ($nDsnr == $nId) 
			{
				HtmlMakeInputField("Cancel", "button", "button_border", "Cancel", true, "", "", "onclick=\"javascript:perform('cancel', '". $nId ."');\"", 1, "style='". $sStyle ."'");
				HtmlMakeInputField("Save",   "button", "button_border", "Save",   true, "", "", "onclick=\"javascript:perform('save', '". $nId ."');\"",   1, "style='". $sStyle ."'");
			}
			else
				HtmlMakeLabel("&nbsp;", "width_button_bordero", $sStyle, 2);
		} 

		HtmlTrClose();												// TR Schliessen
		$nZeile++;
	} // foreach
	HtmlTabHeaderFoot();
} // LogisticOfferOut()


//---------------------------------------------------------------------------
//- Name		:	FilterOut												-
//- Descript	:	Filter (dropdown) fuer Selektion 						-
//-						Client, Port + Aktiv/Non Aktiv						-
//- Args		:	(string) $sRoleID		- Role ID						-
//-					(int) 	 $nClientId		- Client ID						-
//-					(int)	 $nPortId		- Port ID 						-
//-					(string) $sActive		- Aktiv Kennzeichen				-
//- Ret-Values	:	keine (void)											-
//- created		:	 8.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function FilterOut($sRoleID, $nClientId, $nPortId, $sActive)
{
	HTMLSpaceline("ohne_rahmen", 0, 0, 10);							// Leerzeile
	HtmlTrOpen();													// TR oeffnen
	echo "<TD class='norm_text ohne_rahmen'>\n";

//---
//- Wenn MRQ, erst Client selektieren
//---
	if (($sRoleID == CLIENT_MRQ) ||									// MRQ
		($nClientId == 0))											// Client nicht gesetzt
	{
		$sSqlClient	= 	"	SELECT * FROM lov_clients WHERE role = '". CLIENT_LOGISTIC ."';";
		//ProtocN("LogisticOffer: sSqlClient", $sSqlClient, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		$db  				= new db();
		$aLogisticClients	= $db->GetDBAssoc($sSqlClient);
		unset($db);

		//DebugArray($aLogisticClients); 							// DEBUG

		echo "Provider: <SELECT name='ClientID' id='ClientID'>\n";
		foreach ($aLogisticClients AS $aLogisticClientsEntry)
		{
			if ($nClientId == $aLogisticClientsEntry['ID']) 
				$sSelect = " selected";
			else 
				$sSelect = "";

			echo "<OPTION value='". $aLogisticClientsEntry['ID'] ."' ". $sSelect ."> ". $aLogisticClientsEntry['Name'] ."</OPTION>\n";
		} // foreach

		echo "</SELECT>&nbsp;&nbsp;\n";
	}


//---
//- Port Selektieren
//---
	$sSql	= 	"	SELECT		PortName
								, PortID
					FROM		LogisticPorts
					WHERE		Aktiv = 1 
					ORDER BY	PortName
				;";	
	//ProtocN("LogisticOffer: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$db  			= new db();
	$aLogisticPorts	= $db->GetDBAssoc($sSql);
	unset($db);

	//DebugArray($aLogisticPorts); 									// DEBUG

	echo "Port: <SELECT name='PortID' id='PortID'>\n";
	foreach ($aLogisticPorts AS $aLogisticPortsEntry)
	{
		if ($nPortId == $aLogisticPortsEntry['PortID']) 
			$sSelect = " selected";
		else 
			$sSelect = "";

		echo "<OPTION value='". $aLogisticPortsEntry['PortID'] ."' ". $sSelect ."> ". $aLogisticPortsEntry['PortName'] ."</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";


//---
//- Aktiv Filter
//---
	$aActiv = ["active", "non active", "all"];

	echo "&nbsp;&nbsp;view: <SELECT name='active' id='active'>\n";

	foreach ($aActiv AS $nKey => $sEntry)
	{
		$sEntry == $sActive ? $sFilter = "selected" : $sFilter = "";
		echo "<OPTION value='". $sEntry ."' ". $sFilter ."> ". $sEntry ." </OPTION>\n";
	} // foreach

	echo "</SELECT>";


//---
//- View Button
//---
	HtmlMakeInputField("SetFilter", "button", "button_border", "Show", true, "", "", "onclick=\"javascript:ShowOffer();\"", 1, "NoTD");

	echo "</TD>\n";
	HtmlTrClose();													// TR schliessen
} // FilterOut()


//---------------------------------------------------------------------------
//- Name		:	GetLogisticOffer										-
//- Descript	:	Lesen der Logistic Offer aus der DB						-
//- Args		:	(int)	  $nClientId		- Client ID					-
//-					(int)	  $nPortId			- Port ID					-
//-					(string)  $sActive			- Aktivfilter				-
//- Ret-Values	:	(array)	  $aLogisticOffer	- Array mit Offer Daten		-
//- created		:	 8.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function GetLogisticOffer($nClientId, $nPortId, $sActive)
{
	$sWhereAdd = null;
 switch ($sActive) 
	{
		case 'active':
			$sWhereAdd .= "AND Aktiv = 1 ";
			break;

		case 'non active':
			$sWhereAdd .= "AND Aktiv = 0 ";
			break;

		case 'all':
			break;	
	} // switch $sActive

	$sSql	=	"	SELECT		* 
					FROM		LogisticOffer 
					WHERE		ClientID = ". $nClientId ."
								AND PortID = ". $nPortId ."
								". $sWhereAdd ."
					ORDER BY	Artikel
				;"; 	
	//ProtocN("LogisticPorts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$db  			= new db();
	$aLogisticOffer	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aLogisticOffer;
} //GetLogisticOffer()


//---------------------------------------------------------------------------
//- Name		:	SaveLogisticOffer										-
//- Descript	:	Speichern der Logistic Ports							-
//- Args		:	(array)  $aPostData		- POST Daten					-
//-					(int) 	 $nDsnr			- Datensatz ID					-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	 7.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SaveLogisticOffer($aPostData, $nDsnr)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg = "";														// Fehler Message

	if ($bSqlExecAUS == true)										// Speichern aktiviert ?
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData);										// Debugausgabe des Arrays
		ProtocN("LogisticOffer: nDsnr", $nDsnr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	}

	$nDsnr > 0 ? $bUpdate = true : $bUpdate = false;				// Keine Datensatznr = Insert

	$sArtikel 		= SecureInput($aPostData['Artikel']);						// Bezeichnung einlesen
	$sClientId		= SecureInput($aPostData['ClientID']);						// Client ID einlesen
	$sPortId		= SecureInput($aPostData['PortID']);						// Port ID einlesen
	$sEinzelpreis	= SecureInput(sqlPrepareNumber($aPostData['Einzelpreis']));	// Einzelpreis ID einlesen

	if ($bUpdate == false)
		isset($aPostData['Aktiv']) ? $nAktiv = 1 : $nAktiv = 0;	// Aktiv ?
	else
		isset($aPostData['Aktiv']) && $aPostData['Aktiv'] != "" ? $nAktiv = 1 : $nAktiv = 0;	// Aktiv ?

	if ($bUpdate == true)											// Update
	{
		$sSql = "	UPDATE 	LogisticOffer  
						SET 	  Artikel 		= '". $sArtikel ."'
								, Einzelpreis	= ". $sEinzelpreis ."
								, Aktiv			= ". $nAktiv ."
						WHERE 	ID	= ". $nDsnr ."
				;";
	}
	else															// Insert
	{
		$sSql = "	INSERT INTO LogisticOffer
									(	
										ClientID
										, PortID
										, Artikel
										, Einzelpreis
										, Aktiv
									) 
								VALUES	
									(	
										'". $sClientId ."'
										, '". $sPortId ."' 
										, '". $sArtikel ."' 
										, ". $sEinzelpreis ." 
										, ". $nAktiv ."
									)
					;";
	}
	//ProtocN("LogisticOffer: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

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
} // SaveLogisticOffer()


?>