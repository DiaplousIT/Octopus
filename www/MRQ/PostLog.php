<?php

//---------------------------------------------------------------------------
//- Name	: 	PostLog.php													-
//- Descript:	Aufbau der HTML Page Mailausgangs-Protokoll					-
//- created	:	10.01.2013 - B. Fischer										-
//- change	:	 2.07.2013 - B. Fischer										-
//-					- RoleID zugefuegt, um das Logbuch auf fuer PMSC + SO	-
//-						zugaengig zu machen. Aber eingeschraenkt auf eigene	-
//-						Eintraege											-
//-					- ReadPostLog()					geaendert				-
//-					- SelectUser()					geaendert				-
//-				22.07.2013 - B. Fischer										-
//-					- DisplayRows()					geaendert				-
//-				10.06.2014 - B. Fischer										-
//-					- SelectUser()					geaendert				-
//-																			-
//-				 5.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				 3.03.2015 - B. Fischer										-
//-					- DisplayRows()					geaendert				-
//-				14.09.2015 - B. Fischer										-
//-					- DisplayRows()					geaendert				-
//-				 5.03.2019 - B. Fischer										-
//-					- ReadPostLog()					geaendert				-
//---------------------------------------------------------------------------

define('XBTOOLTIP', true); 											// XBT - Cross-Browser Tooltip aktivieren

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
DisplayRows();
ReadPostLog();
SelectUser();
*/

require_once('lib/constant.php');
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');


//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "PostLog";									// Name HTML Funktion
$sHelpFile			= "PostLog";									// Hilfedatei
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nDsnr				= $_GET['key'];									// Datensatznummer
$sTitle				= "E-Mail Dispatch Log";						// Tabellentitel
$sMsg				= "";											// Feld fuer Messages
$nDefIdx			= 1;											// Default Index
$sDbOrder			= 'ORDER BY ' . ($_GET['orderby'] ?? 'dispatched DESC');
$aColumnheader		= ['Date', 'User', 'Recipient', 'Subject', 'Text'];	 	
$aDbFields			= ['datetime', 'usrname', 'Receiver', 'Subject', 'Text'];


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- Userdaten festhalten
//---
$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);				// Userdaten in Array ablegen
$sRoleID	= $aUserData[$nDefIdx]['role'];							// Role ID merken


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['u']) && $_GET['u'] != '' 	 ? $sUid = $_GET['u'] : $sUid = 'last month'; 


//---
//- JavaScript
//---
$sJs =  "

		function UserChanged(obj) 
		{
			var idx=obj.selectedIndex;
			var selected=obj.options[idx].value;
			self.location='". $sOriginalFile ."?B=". $nMenuID ."&u=' + selected;	
		} // UserChanged()

	";


//---
//- HTML Header Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);				// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $bViewPw, "", "", $sArt, $sBodyJSFileName);	// HTML Body mit Buttons erzeugen (lib)
SelectUser($sOriginalFile, $sUid, $nMenuID, $sRoleID);
/*
 * 	ACHTUNG : keine Sortierung da die Text-Column nicht sortiert werden kann:
 * 	SQL-Server: "Die Datentypen 'text', 'ntext' und 'image' koennen nur mithilfe des Operators IS NULL oder LIKE verglichen oder sortiert werden."
 */
HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, '', 0, '', '', false);	// Tabelle mit Ueberschrift erzeugen (lib)


//---
//- Userprotokoll Eigener Daten-/Tabellenbereich 
//---
DisplayRows($aDbFields, $bViewPw, $sUid, $sRoleID, $sDbOrder);		// UserProtokoll Tabelle ausgeben


//---
//- HTML Foot Bereich erzeugen
//---
HtmlTabHeaderFoot();												// Tabelheader ende
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen --------------------------------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		:	DisplayRows												-
//- Descript	:	Tabelle User Protokoll erzeugen							-
//- Args		:	(array)  $aDbFields		- Datenbank Feldnamen (tab.namen-
//-					(bool)	 $bViewPw		- PW Anzeige					-
//-					(string) $sUid			- Anzeige Filter				-
//- Ret-Values	:	keine (void)											-
//- created		:	10.01.2013 - A. Bruckardt								-
//- change		:	22.07.2013 - B. Fischer									-
//-						- Tooltip umgestellt								-
//-					 3.03.2015 - B. Fischer									-
//-						- Textkonvertierung auf Linux umgestellt			-
//-					14.09.2015 - B. Fischer									-
//-						- BCC Empfaenger an onmouse Tip() angehaengt		-
//---------------------------------------------------------------------------

function DisplayRows($aDbFields, $bViewPw, $sUid, $sRoleID, $sDbOrder)
{
	$sOriginalFile 	= basename(__FILE__);
	$aUserLog 		= ReadPostLog($sUid, $sRoleID, $sDbOrder);
	//DebugArray($aUserLog, "Postlog - ". __FUNCTION__ ." - ". __LINE__ ." - aUserLog", DEBUG_LOGFILE);

	$nZeile 		= 0;

	foreach($aUserLog as $nUserKey => $aUserEntry)
	{
		$nId	= $aUserEntry['id'];								// Postlog ID
		$nDontEdit = 0;

		HtmlTrOpen();												// TR oeffnen

		foreach ($aDbFields as $nDbKey => $sFn)
		{
			$sText			= $aUserEntry[$sFn];
			$sStyle2 		= "";									// Style
			$sOnMouseOver 	= "";

			switch ($sFn) 
			{
				case 'Receiver':
				case 'Subject':
				case 'Text':
					$nMaxLen = 30;
					$sStyle2 = "width:130px;white-space:nowrap;";

					if (strlen((string) $sText) > $nMaxLen) 
					{
						if ($sFn == 'Receiver')						// show 1 email address per line 
						{
							$sBcc = $aUserEntry['Bcc'];				// BCC aus DB uebernehmen

							if ($sBcc != "")						// BCC vorhanden ?
								$sText .= "BCC:;".$sBcc;			// BCC anhaengen.

							$sText = str_replace(';', '<br>', (string) $sText);
							$sText = str_replace(',', '<br>', $sText);
						}

						$sText = ConvertStr2JsStr($sText);
						$sOnMouseOver = "onmouseover=\"Tip(' ". $sText ." ');\" onmouseout='UnTip();'";
						$sText = substr(str_replace('<br>', ' ', (string) $sText), 0, $nMaxLen) . '...';
					}

					break;
			} // switch 

			$sStyle = "style='". $sStyleFirst . $sStyle2 ."'";
			echo "<TD ". $sStyle ." ". $sOnMouseOver."> $sText </TD>\n";

		} // foreach

		HtmlTrClose();												// TR schliessen
		$nZeile++;
	} // foreach
} // DisplayRows()


//---------------------------------------------------------------------------
//- Name		:	ReadPostLog												-
//- Descript	:	Mail Protokolleintraege aus DB lesen					-
//- Args		:	(string) $sUid		- 	User Id fuer Benutzerfilter		-
//-					(string) $sRoleID	- 	Role ID							-
//-					(string) $sDbOrder	- 	Sortierung						-
//- Ret-Values	:	(array)  $aDbData	- Daten aus DB						-
//- created		:	22.09.2011 - B. Fischer									-
//- change		:	 2.07.2012 - B. Fischer									-
//-						- RoleID zugefuegt									-
//- 				 5.03.2019 - B. Fischer									-
//-						- auf Max 2000 Datensaetze beschraenkt				-
//---------------------------------------------------------------------------

function ReadPostLog($sUid, $sRoleID, $sDbOrder)
{
	$sAddWhereUser = null;
     $sDbRules	= ", DATE_FORMAT(pl.dispatched, '%d.%m.%Y %H:%i:%s') AS datetime, lu.LoginName AS usrname ";
	$sWhere 	= $sUid == 'last month' ? "WHERE pl.dispatched > DATE_ADD(CURRENT_TIMESTAMP, INTERVAL -1 MONTH)" : '';
	$sAddWhere 	= (($sUid != 'all') && ($sUid != 'last month')) ? "fk_user = '". $sUid ."'" : '';

	if ($sWhere == "")
	{
		if ($sAddWhere == "")
			$sWhere = "";
		else
			$sWhere = "WHERE ";
	}

	if (($sRoleID == CLIENT_BROKER) ||								// Broker
	 	($sRoleID == CLIENT_REEDER) ||								// oder Reeder
		($sRoleID == CLIENT_PMSC))
	{
		$sAddWhereUser = ($sUid == 'all') ? " WHERE lu.User_ID = ". $_SESSION['UID'] ."" : " AND lu.User_ID = ". $_SESSION['UID'] ."";
	}

	$sSql = "	SELECT 		pl.* 
							". $sDbRules ." 
				FROM 		postlog					AS	pl
				LEFT JOIN	lov_user 				AS	lu	ON lu.User_ID = pl.fk_user
				". $sWhere ."
				". $sAddWhere ."
				". $sAddWhereUser ."
				". $sDbOrder ."
				LIMIT 2000
			;";
	//ProtocN("PostLog: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData;
} // ReadPostLog()


//---------------------------------------------------------------------------
//- Name		:	SelectUser												-
//- Descript	:	Html Dropdownbox fuer Benutzer							-
//- Args		:	(string) $sOriginalFile	- 	dieses file					-
//-					(string) $sUser			- 	BenutzerId					-
//-												oder 'all', 'last month		-
//-					(int)	 $nMenuID		- 	Menu ID						-
//-					(string) $sRoleID		- 	Role ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	22.09.2011 - B. Fischer									-
//- change		:	 6.01.2012 - B. Fischer									-
//-						- $nMenuID zugefuegt								-
//-					 2.07.2013 - B. Fischer									-
//-						- $sRoleID  zugefuegt								-
//-					10.06.2014 - B. Fischer									-
//-						- Ausser bei MRQ werden die eigenen Namen aus der	-
//-							Filterliste herausgenommen						-
//---------------------------------------------------------------------------

function SelectUser($sOriginalFile, $sUser, $nMenuID, $sRoleID)
{
	$sAddWhere = "";

	if (($sRoleID == CLIENT_BROKER) ||								// Broker
	 	($sRoleID == CLIENT_REEDER) ||								// oder Reeder
		($sRoleID == CLIENT_PMSC))									// oder PMSC
		$sAddWhere = " WHERE lu.User_ID = ". $_SESSION['UID'] ."";

	$sSql = "	SELECT	DISTINCT 	pl.fk_user, 
									lu.LoginName 
				FROM 				postlog					AS	pl 
				LEFT JOIN 			lov_user				AS	lu	ON	lu.User_ID = pl.fk_user 
				". $sAddWhere ."
				ORDER BY 			lu.LoginName
			;";
	//ProtocN("PostLog: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$db  		= new db();
	$aDbUser	= $db->GetDBAssoc($sSql);
	unset($db);

	if (sizeof($aDbUser) > 0)										// Userdatensatz vorhanden?
	{
		HtmlTrOpen();
		echo "<TD align=right>\n";
		echo "<SELECT name='UserName' id='UserName' onchange='UserChanged(this);'>\n";	
		$sUser == 'all' ? $sSelect = "selected" : $sSelect = "";
		echo "<OPTION value='all' ". $sSelect ."> 	all			</OPTION>\n";
		$sUser == 'last month' ? $sSelect = "selected" : $sSelect = "";
		echo "<OPTION value='last month' 	". $sSelect .">   last month	</OPTION>\n";

		foreach ($aDbUser AS $nUserKey => $sUserEntry)
		{
			if (($sRoleID != CLIENT_MRQ) &&
				($sUserEntry['fk_user'] == $_SESSION['UID']))
				continue;

			$sUser == $sUserEntry['fk_user'] ? $sSelect = "selected" : $sSelect = "";
			echo "<OPTION value=". $sUserEntry['fk_user'] ." ". $sSelect ."> ". $sUserEntry['LoginName'] ." </OPTION>\n";
		} // foreach

		echo "</SELECT></TD>\n";
		HtmlTrClose();
	}
} // SelectUser()


?>