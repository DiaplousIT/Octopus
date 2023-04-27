<?php
//---------------------------------------------------------------------------
//- Name	:	ReederMyPmsc.php											-
//- Descript:	Reeder Selektierte PMSC										-
//- created	:	25.03.2014 - B. Fischer										-
//- change	:	 9.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				 5.02.2015 - B. Fischer										-
//-					- GetMyPmsc()							geaendert		-
//-				17.02.2015 - B. Fischer										-
//-					- ReederMyPmscOut()						geaendert		-
//-					- JS:OpenWindowShowFile()  zugefuegt					-
//-				26.03.2015 - B. Fischer										-
//-					- GetMyPmsc()							geaendert		-
//-				19.09.2016 - B. Fischer										-
//-					- SaveReederMyPmsc()					geaendert		-
//-				 3.07.2019 - B. Fischer										-
//-					- ReederMyPmscOut()						geaendert		-
//---------------------------------------------------------------------------

define('AUTOSUGGEST', true); 										// Autosuggest einbinden
define('XBTOOLTIP', true); 											// XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ReederMyPmscOut();
GetMyPmsc();
OwnFilter();
SaveReederMyPmsc();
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
$sName				= "ReederPmsc";									// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "ReederPmsc";									// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sStep 				= $_GET['step'];								// Blaetterfunktion
$nDsnr				= $_GET['key'];									// Datensatznummer
$sTitle				= "My selected PMSC";							// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index
$nReederID			= 0;
$nPmscID			= 0;
$sActive 			= "all";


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


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET["u"]) && $_GET["u"] != '' ? $nReederID	= $_GET["u"] : "";
isset($_GET["c"]) && $_GET["c"] != '' ? $nPmscID	= $_GET["c"] : "";
isset($_GET["r"]) && $_GET["r"] != '' ? $nDatensatz	= $_GET["r"] : "";
isset($_GET['a']) && $_GET['a'] != "" ? $sActive 	= $_GET['a'] : $sActive = "active";
$aTmpArg['nReederId'] = $nReederID;


if ($sMode == "save")
	$sMsg = SaveReederMyPmsc($_POST, $nDatensatz, $nReederID, $nPmscID);


//---
//- JavaScript
//---
$sJs =  "

			function perform(mode, key, RpId, PmscId)
			{
				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&key='+key+'&r='+RpId+'&u=". $nReederID ."&c='+PmscId+'&a=". $sActive ."';
				document.data.submit();
			} // perform()


			function FilterMe(obj) 
			{
				var idx=obj.selectedIndex;
				var selected=obj.options[idx].value;
				var o = document.getElementById('reading');
				if (o) 
					o.innerHTML = 'reading data ...';

				self.location='". $sOriginalFile ."?B=". $nMenuID ."&u=". $nReederID ."&a=' + selected; 
			} // FilterMe


			function OpenWindowShowFile(nMenuId, sPath, sFile, bPic, nPmscId)
			{
				//alert('OpenWindowShowFile: nMenuId=('+nMenuId+'), sPath=('+sPath+'), sFile=('+sFile+'), bPic=('+bPic+'), nPmscId=('+nPmscId+')');

				if (bPic == true)
				{
					var width	= 500;
					var height	= 350;
			 		var left	= (screen.width  - width) / 2;
					var top		= (screen.height - height) / 2;

					window.open('ShowPic.php?B='+nMenuId+'&t=PCASP&fn='+sFile+'&c='+nPmscId+'', 'ShowPic', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no,dependent=no,');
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
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, "", "", "", "", "", "", "", 70, $aTmpArg);

if ($sRoleID == "") 
	SelectReeder($nMenuID, $nReederID, $sOriginalFile, $sActive);
else
{
	echo "<TR><TD class='norm_text ohne_rahmen'>\n";
	OwnFilter($sActive, $sOriginalFile, $nMenuID);
	echo "</TD></TR>\n";
}


if ($nReederID != 0) 
	ReederMyPmscOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sMode, $sOriginalFile, $nDsnr, $nReederID, $sActive);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	ReederMyPmscOut											-
//- Descript	:	Tabelle zur Anzeige der PMSC eines Reeders				-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sMode			- Modus							-
//-					(int)	 $nDsnr			- Datensatz Nr					-
//-					(string) $sOriginalFile	- dieser Filename hier			-
//-					(int)	 $nReederId		- Reeder ID						-
//-					(string) $sActive		- Anzeige Aktiv/Nicht Aktiv		-
//- Ret-Values	:	keine (void)											-
//- created		:	25.03.2014 - B. Fischer									-
//- change		:	17.02.2015 - B. Fischer									-
//-						- case Term1 - 3 (Anzeige der PMSC Terms) zugefuegt	-
//-					 3.07.2019 - B. Fischer									-
//-						- case TermWestafrica zugefuegt						-
//---------------------------------------------------------------------------

function ReederMyPmscOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sMode, $sOriginalFile, $nDsnr, $nReederId, $sActive)
{
	$nZeile 		= 0;
	$nDefIdx		= 1;
	$aColumnheader	= ["PMSC", "activated", "Term 1", "Term 2", "Term 3", "Term Westafrica"];		// DB Headline
	$aDbFields		= ["PmscName", "PmscAktiv", "Term1", "Term2", "Term3", "TermWestafrica"];		// DB Felder
	$aColumsize		= ["27%", "5%", "17%", "17%", "17%", "17%"];					// Spaltenbreite

	$bReadOnly = $sMode == "edit" ? false : true;

	HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 2, '', '', false, false, false, $aColumsize);

	$aSelPmsc = GetMyPmsc($nReederId, $sActive);					// PMSC aus DB lesen

	foreach($aSelPmsc as $nDbKey => $aSelPmscEntry)
	{
		if (($sActive == "active") && ($aSelPmscEntry['PmscAktiv'] == 0))
			continue;

		if (($sActive == "non active") && ($aSelPmscEntry['PmscAktiv'] == 1))
			continue;

		HtmlTrOpen();												// TR Oeffnen

		$nId   = $nDbKey;											// Index ID
		$nRpId = $aSelPmscEntry['ID'];								// ReederPmsc ID

		foreach ($aDbFields as $nKey => $sFn)
		{
			$sText		= "";										// Ausgabetext
			$sStyle2 	= "";										// Style
			$sOption 	= "";										// Option
			$nShowArt	= 0;										// 0 = Anzeige, 1 = Inputfield
			$bCheckBox	= false;

			if ($nZeile % 2 == 0)
				$sStyleFirst = "background-color:Gainsboro;";
			else 
				$sStyleFirst = "background-color: #FFFFFF; ";

			$sText = $aSelPmscEntry[$sFn];		

			switch ($sFn) 
			{
				case "PmscAktiv":
					if ($sText == "0")
					{ 
						$sChk = "";
						$sText = "<img src=\"images/nok.jpg\" border=0>\n";
					}
					else
					{
						$sChk = "checked";
						$sText = "<img src=\"images/ok.jpg\" border=0>\n";
					}

					$sStyle2 = "text-align:center;";
					$sFieldName = $sFn.":".$nRpId;
					$bCheckBox = true;
					break;

				case "Term1":
					$aTerms1 = GetTermsByCompanyId($aSelPmscEntry['PmscID'], 1);

					if ($aTerms1[$nDefIdx]['filename'] != "")
						$sText = GetExtensionSymbol($nMenuID, $aTerms1[$nDefIdx]['path'], $aTerms1[$nDefIdx]['filename'], 15, 15, 0) ."&nbsp;&nbsp;". $aTerms1[$nDefIdx]['ButtonText'];

					break;

				case "Term2":
					$aTerms2 = GetTermsByCompanyId($aSelPmscEntry['PmscID'], 2);

					if ($aTerms2[$nDefIdx]['filename'] != "")
						$sText = GetExtensionSymbol($nMenuID, $aTerms2[$nDefIdx]['path'], $aTerms2[$nDefIdx]['filename'], 15, 15, 0) ."&nbsp;&nbsp;". $aTerms2[$nDefIdx]['ButtonText'];

					break;

				case "Term3":
					$aTerms3 = GetTermsByCompanyId($aSelPmscEntry['PmscID'], 3);

					if ($aTerms3[$nDefIdx]['filename'] != "")
						$sText = GetExtensionSymbol($nMenuID, $aTerms3[$nDefIdx]['path'], $aTerms3[$nDefIdx]['filename'], 15, 15, 0) ."&nbsp;&nbsp;". $aTerms3[$nDefIdx]['ButtonText'];

					break;

				case "TermWestafrica":
					$aTerms3 = GetTermsByCompanyId($aSelPmscEntry['PmscID'], 4);

					if ($aTerms3[$nDefIdx]['filename'] != "")
						$sText = GetExtensionSymbol($nMenuID, $aTerms3[$nDefIdx]['path'], $aTerms3[$nDefIdx]['filename'], 15, 15, 0) ."&nbsp;&nbsp;". $aTerms3[$nDefIdx]['ButtonText'];

					break;

				default:
					$sStyle2 = "";
					break;
			} // switch $sFn

			$sStyle = $sStyleFirst . $sStyle2;

			if (($bCheckBox == true) &&
				($bReadOnly == false) &&
				($nDsnr == $nId))
				HtmlMakeInputField($sFieldName, "checkbox", "", 1, $bReadOnly, $sStyle, $sChk, "", 1, "class='ohne_rahmen' style='". $sStyle ."'");
			else
				HtmlMakeLabel($sText, "ohne_rahmen norm_text", $sStyle);
		} // foreach

		if ($bReadOnly == true) 
		{
			if ($aBerechtigung[$nBerID]['RW'] == 1)
			{
				echo "<TD class='ohne_rahmen width_10px' style='". $sStyle ."'>\n";
				echo "<input class='button_border' type='button' value='edit' name='edit' onclick=\"javascript:perform('edit', '". $nId ."', '". $nRpId ."', '". $aSelPmscEntry['PmscID'] ."');\">\n";
				echo "</TD>\n";
			} 
			else 
			{
				HtmlLeerTd(1, "ohne_rahmen", $sStyle);				// Leere Tab Felder
			}
		} 
		else 
		{
			if ($nDsnr == $nId)	
			{
				echo "<TD class='ohne_rahmen width_10px' style='". $sStyle ."'>\n";
				echo "<input class='button_border' type='button' value='save' name='save' onclick=\"javascript:perform('save', '". $nId ."', '". $nRpId ."', '". $aSelPmscEntry['PmscID'] ."');\">\n";
				echo "</TD>\n";
				echo "<TD class='ohne_rahmen width_10px' style='". $sStyle ."'>\n";
				echo "<input class='button_border' type='button' value='cancel' name='cancel' onclick=\"javascript:perform('cancel', '0', '0', '0');\">\n";
				echo "</TD>\n";
			} 
			else 
			{
				HtmlLeerTd(2, "ohne_rahmen", $sStyle);				// Leere Tab Felder
			}
		}

		HtmlTrClose();												// TR Schliessen
		$nZeile++;
	} // foreach
} // ReederMyPmscOut()


//---------------------------------------------------------------------------
//- Name		:	GetMyPmsc												-
//- Descript	:	Pmsc eines Reeders										-
//- Args		:	(int)	 $nReederID		- Reeder ID						-
//-					(string) $sActive		- Aktiv Kennzeichen				-
//- Ret-Values	:	(array)	 $aNewPmsc		- PMSC Daten Array				-
//- created		:	25.03.2014 - B. Fischer									-
//- changes		:	 5.02.2015 - B. Fischer									-
//-						- Fehlende PMSC werden an die Liste autom. angef.	-
//-					26.03.2015 - B. Fischer									-
//-						- Deaktivierte PMSC nicht aus DB lesen				-
//---------------------------------------------------------------------------

function GetMyPmsc($nReederId, $sActive)
{
	$aNewPmsc = [];
 $sSqlRp	= "	SELECT		rp.*
				FROM		ReederPmsc				AS	rp
				WHERE		ReederID = ". $nReederId ."
			;";
	//ProtocN("ReederMyPmsc: sSqlRp", $sSqlRp, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  		= new db();
	$aSelPmsc	= $db->GetDBAssoc($sSqlRp);

	$sSqlCl	= "	SELECT		lc.ID					AS	ClientID
							, lc.Name 				AS	PmscName
				FROM		lov_clients				AS	lc
				WHERE		lc.Role = '". CLIENT_PMSC ."'
							AND (deleted IS NULL AND activated IS NOT NULL)
				ORDER BY	lc.Name 
			;";
	//ProtocN("ReederMyPmsc: sSqlCl", $sSqlCl, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$aClient	= $db->GetDBAssoc($sSqlCl);
	unset($db);


//---
//- DB Arrays zu einem neuen Array zusammenfuegen
//---
	foreach ($aClient AS $nKey => $aClientEntry)
	{
		$aNewPmsc[$nKey]['PmscName']  = $aClientEntry['PmscName'];	// Name uebernehmen
		$aNewPmsc[$nKey]['ID']		  = 0;							// ID vorbelegen
		$aNewPmsc[$nKey]['PmscAktiv'] = 1;							// Aktiv Kennz. vorbelegen
		$aNewPmsc[$nKey]['PmscID']	  = $aClientEntry['ClientID'];	// Pmsc ID uebernehmen

		foreach ($aSelPmsc AS $aSelPmscEntry)
		{
			if ($aClientEntry['ClientID'] == $aSelPmscEntry['PmscID'])		// ID Identisch
			{
				$aNewPmsc[$nKey]['ID'] 			= $aSelPmscEntry['ID'];		// ID uebernehmen
				$aNewPmsc[$nKey]['PmscAktiv']	= $aSelPmscEntry['Aktiv'];	// Aktiv Kennz. uebernehmen
			}
		} // foreach
	} // foreach


//---
//- Fehlende PMSC werden automatisch in die DB + Liste zugefuegt
//---
	foreach ($aNewPmsc AS $nKey => $aNewPmscEntry)
	{
		if ($aNewPmscEntry['ID'] == 0)
		{
			//protoc("es fehlt aClient[$nKey]['ClientID']", $aClient[$nKey]['ClientID']);
			$sSql	= 	"	INSERT INTO ReederPmsc
									(
										  ReederID
										, PmscID
										, Aktiv
									)
								VALUES
									(
										  ". $nReederId ."
										, ". $aClient[$nKey]['ClientID'] ."
										, 1
									)
					;";
			//ProtocN("ReederMyPmsc: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			$nNewID		= $db->insert_id();
			$aNewPmsc[$nKey]['ID'] =  $nNewID;
			unset($db);
		}
	} // foreach

	return $aNewPmsc;
} // GetMyPmsc() 


//---------------------------------------------------------------------------
//- Name		:	OwnFilter												-
//- Descript	:	Filter (dropdown) fuer selektion der User Anzeige 		-
//- Args		:	(string) $sActiv		- Aktiv Kennzeichen				-
//-					(string) $sOriginalFile	- Dieser php Filename			-
//-					(int)	 $sMenuID		- Menu ID (Berechtigung)		-
//- Ret-Values	:	keine (void)											-
//- created		:	25.03.2014 - B. Fischer									-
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
//- Name		:	SaveReederMyPmsc										-
//- Descript	:	Speichern der Selektieren PMSC eines Reeders			-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//-					(int)	 $nDatensatz	- Datensatz ID					-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(int)	 $nPmscID		- PMSC ID						-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	26.03.2014 - B. Fischer									-
//- changes		:	19.09.2016 - B. Fischer									-
//-						- split() gegen preg_split() ausgetauscht			-
//---------------------------------------------------------------------------

function SaveReederMyPmsc($aPostData, $nDatensatz, $nReederID, $nPmscID)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern

	$sDSatz = "-1";
	$sMsg	= "";
	$sAktiv = 0;

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData);										// Debugausgabe des Arrays
	}

	foreach ($aPostData AS $nPostKey => $sPostVar)					// Variablen aus POST herausziehen
	{
		if (strlen((string) $nPostKey) >= 10)
		{
			if (substr_compare($nPostKey, "PmscAktiv:", 0, 10) == 0)	// Kennzeichen im POST Var enthalten ?
			{
				$aTmp = preg_split('/[\:]+/', (string) $nPostKey, -1, PREG_SPLIT_DELIM_CAPTURE);
				$sIdentifier = $aTmp[0];
				$sDSatz		 = $aTmp[1];
			}
		}
	} // foreach

	if (($nDatensatz > 0) &&										// Existierenden Satz
		($sDSatz > 0))
	{
		$bUpdate = true;											// aendern
		$sAktiv = 1;												// aktivieren
	}
	elseif (($nDatensatz > 0) &&									// Existierenden Satz
		($sDSatz == "-1"))
	{
		$bUpdate = true;											// Aendern
		$sAktiv = 0;												// deaktivieren
	}
	else															// Nicht existierenden Satz
	{
		$bUpdate = false;											// Anlegen 
		$sAktiv = 1;												// + aktivieren
	}

	if ($bUpdate == false)											// Einfuegen neuen Satz
	{
		$sSql	= 	"	INSERT INTO ReederPmsc
									(
										  ReederID
										, PmscID
										, Aktiv
									)
								VALUES
									(
										  ". $nReederID ."
										, ". $nPmscID ."
										, 1
									)
					;";
	}
	else															// Update
	{
		$sSql = "	UPDATE 	ReederPmsc
							SET		Aktiv = ". $sAktiv ."
							WHERE	ID 	  = ". $nDatensatz ."
				;";
	}

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("ReederMyPmsc: Problems occurred when saving My Pmsc", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "ReederMyPmsc: Problems occurred when saving My Pmsc<br>";
		}
	}
	else
		//ProtocN("ReederMyPmsc: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // SaveReederMyPmsc()


//---------------------------------------------------------------------------
//- Name		:	SelectReeder											-
//- Descript	:	Selektieren eines Reeders								-
//- Args		:	(int) 	 $nMenuID		- Menu ID						-
//-					(int)	 $nReederID		- Reeder ID						-
//-					(string) $sOriginalFile	- Dieser php Filename			-
//-					(string) $sActive		- Aktiv Kennzeichen				-
//- Ret-Values	:	keine (void)											-
//- created		:	25.03.2014 - B. Fischer									-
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
	//ProtocN("ReederMyPmsc: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	= new db();
	$aDatas	= $db->GetDBAssoc($sSql);
	unset($db);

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