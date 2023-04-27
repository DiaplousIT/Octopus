<?php

//---------------------------------------------------------------------------
//- Name	:	UserMsg.php													-
//- Descript:	Erfassen von User Nachrichten								-
//- created	:	16.11.2011 - B. Fischer										-
//- change	:	15.12.2011 - B. Fischer										-
//-					- UserMsgOut()					geaendert				-
//-																			-
//-				14.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
UserMsgOut();
UserMsgSave();
*/


require_once('lib/constant.php'); 									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');									// Locale Lib Funktion
require_once('lib/cl_createPW.php');


//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "UserMsg";										// Name HTML Funktion
$sHelpFile		= "";												// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET['mode'];									// Modus uebernehmen
$sKey			= $_GET['key'];										// Datensatznummer
$sLogTable		= "User Message";									// Logfile Tabelle
$sTitle			= "User Message";									// Fenstertitel
$aDbFields 		= ["MsgID", "Message", "ErfasstTag", "GelesenTag", "Status"];
$aColumnheader	= ["Message ID", "Message", "Erfasst am", "Gelesen am", "Status"];
$sMsg			= "";												// Feld fuer Messages
$sDbOrder		= "";												// DB Order (Sort)
$nFilter		= 0;												// Filterwert


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['u'])  		&& $_GET['u']  		!= ""  ? $nUserID  = $_GET['u']					: $nUserID = 0;			// User ID aus GET
isset($_POST['u']) 		&& $_POST['u'] 		!= ""  ? $nUserID  = SecureInput($_POST['u'])	: "";					// 		oder POST speichern
isset($_GET['m'])  		&& $_GET['m']  		!= ""  ? $nUserID  = $_GET['m']					: "";					// User ID aus GET
isset($_GET['orderby']) && $_GET['orderby'] != ""  ? $sDbOrder = $_GET['orderby']			: $sDbOrder = "MsgID DESC";

$sMode == "edit" ? 	$bEditMode = true : $bEditMode = false;			// Edit Modus ? 

if ($sMode == "save")
{																	// Save Modus
	if ($aBerechtigung[$nBerID]['RW'] == 1)							// Berechtigung noch vorhanden ?
	{
		$nInsId = 0;
		$sMsg = UserMsgSave($_POST, $sKey, $nUserID, $sLogTable);	// Aenderungen speichern
	}
}


//---
//- JavaScript
//---
$sJs =  "

			function new_save_doit(mode, key, menu, uid)
			{
				if (mode == 'delete') 
				{
					if (!confirm('You really want to delete this?') == true)
						return;
				}

				if (mode == 'cancel')
				{
					var s = 'Cancelling means the data you have entered since the last saving will be lost!\\n ' +
					        'Do you really want to cancel?';
					if (confirm(s) == false)
					return;
				}

				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&key='+key+'&m='+menu+'&u='+uid;
				document.data.submit();
			} // new_save_doit()

		";


//---
//- Daten aus DB lesen
//---
$sSql = "	SELECT 		*
						, DATE_FORMAT(ErfasstAm, '%d.%m.%Y')	AS	ErfasstTag
						, DATE_FORMAT(ErfasstAm, '%H:%i:%s')	AS	ErfasstStd
						, DATE_FORMAT(GelesenAm, '%d.%m.%Y')	AS	GelesenTag
						, DATE_FORMAT(GelesenAm, '%H:%i:%s')	AS	GelesenStd
			FROM 		UserMsg									AS	u
			WHERE		UserID = ". $nUserID ."
			ORDER BY 	". $sDbOrder .";
		";
//ProtocN("UserMsg: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
$db  		= new db();
$aDbData	= $db->GetDBAssoc($sSql);
unset($db);


//---
//- HTML Header Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);		// HTML Header erzeugen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nUserID);	// HTML Body mit Buttons erzeugen (lib)
HtmlTabHeader($sName, $aColumnheader, $aDbFields, "", $nFilter, 4);	// Tabelle mit Ueberschrift erzeugen (lib)

if ($sMode == "insert")												// Neuen Satz einfuegen
{
	HtmlMakeLabel("New Message:");									// Label anzeigen
	HtmlMakeInputField("Message", "text", "width_450px", "", false, "", "", "", 1);
	HtmlMakeInputField("m", "hidden", "", $_GET['m'], true);		// Back SlKey merken
}


//---
//- Menu Eigener Daten-/Tabellenbereich 
//---
UserMsgOut($aDbData, $aDbFields, $aBerechtigung, $nBerID, $nMenuID, $sKey, $bEditMode, $sOriginalFile, $nUserID);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlTabHeaderFoot();												// HTML TabHeader Ende (lib)
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	UserMsgOut												-
//- Descript	:	Tabelle mit Benutzernachrichten anzeigen				-
//- Args		:	(array)  $aDbData		- Datenbank Daten				-
//-					(array)  $aDbFields		- Datenbank Feld-/Tabnamen		-
//-					(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(int)    $nDsnr			- Datensatznummer				-
//-					(bool)   $bEditMode		- Editiertmodus					-
//-					(string) $sOriginalFile	- dieser Filename hier			-
//-					(int)	 $nUserID		- User ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	10.10.2011 - B. Fischer									-
//- change		:	15.12.2011 - B. Fischer									-
//-						- Where zugefuegt									-
//---------------------------------------------------------------------------

function UserMsgOut($aDbData, $aDbFields, $aBerechtigung, $nBerID, $nMenuID, $nDsnr, $bEditMode, $sOriginalFile, $nUserID)
{
	$nZeile = 0;
	$nSeite = 0;

	foreach($aDbData as $nDbKey => $aDbEntry)
	{
		echo "	<tr>\n";

		foreach ($aDbFields as $nKey => $sFn)
		{
			$nId				= $aDbEntry['MsgID'];				// DB ID
			$sType 				= "text";							// default Textfeld
			$sText				= "";								// Ausgabetext
			$sStyle2 			= "";								// Style
			$sOption 			= "";								// Option
			$bCheckBox			= false;							// Checkbox Status
			$bNoEdit			= true;								// Nicht editieren

			if ($nZeile % 2 == 0)
				$sStyleFirst = "'";
			else 
				$sStyleFirst = "'background-color:Gainsboro;";

			$sText = $aDbEntry[$sFn];		

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "ErfasstTag":
					$sText = $sText ." ". $aDbEntry['ErfasstStd'];
					break;

				case "GelesenTag":
					$sText = $sText ." ". $aDbEntry['GelesenStd'];
					break;

				case "Status":
					$bCheckBox = true;
					$bNoEdit = false;
					$sText == 1 ? $sChk = "checked" : $sChk = "";
					$sStyle2 	= "text-align:center;padding-right:5pt";
					break;

				case "Message":
					$bNoEdit = false;
					break;

				default:
					$sStyle2 	= "white-space:nowrap;";
					break;
			} // switch

			$sStyle = "style=". $sStyleFirst . $sStyle2 ."'";

			if ($bEditMode == false)
			{
				if ($bCheckBox == true)
					$sText == "1" ? $sText = "<img src='images/checkbox_checked.jpg' border=0>" : $sText = "<img src='images/checkbox_unchecked.jpg' border=0>";

				echo "<td class='norm_text plus24px' ". $sStyle .">". $sText ."</td>\n";
			}
			else
			{
				if (($nDsnr == $nId) && ($bNoEdit == false))
				{
					if ($bCheckBox == true)
						echo "<td style=". $sStyle ." align=center><input type='checkbox' style=". $sStyle ." name='Status' value='". $nId ."' $sChk></td>\n";
					else
						HtmlMakeInputField($sFn, "text", "width_450px", $sText, false, "", "", "", 1);
				}
				else
				{
					if ($bCheckBox == true)
						$sText == "1" ? $sText = "<img src='images/checkbox_checked.jpg' border=0>" : $sText = "<img src='images/checkbox_unchecked.jpg' border=0>";

					echo "<td ". $sStyle .">". $sText ."</td>\n";
				}
			}
		} // foreach

		if ($bEditMode == false)
		{
			if ($aBerechtigung[$nBerID]['RW'] == 1)
				echo "<td colspan=1 ". $sStyle ."><a href='". $sOriginalFile ."?B=". $nMenuID ."&mode=edit&key=". $nId ."&u=". $nUserID ."&m=". $nUserID ."'>edit</a></td>\n";
		}
		else
		{
			if ($nDsnr == $nId)
			{
				echo "<td ". $sStyle ."><a href='javascript:new_save_doit(\"save\",\"". $nId ."\",\"". $nUserID ."\");'>save</a></td>\n";
				echo "<td ". $sStyle ."><a href='". $sOriginalFile ."?B=". $nMenuID ."&mode=cancel&u=". $nUserID ."&m=". $_GET['m'] ."'>cancel</a></td>\n";
			}
			else
				echo "<td colspan=2 ". $sStyle ."> &nbsp; </td>\n";
		}	
		echo "	</tr>\n";
		$nZeile++;
	} // foreach
} // UserMsgOut()


//---------------------------------------------------------------------------
//- Name		:	UserMsgSave												-
//- Descript	:	Im HTML Formular erfasste Daten in DB Speichern			-
//- Args		:	(array)	 $aPostData		- Daten aus Formular (POST)		-
//-					(int)	 $nDsnr			- Datensatznummer				-
//-					(int)	 $nUsrId		- User ID						-
//-					(string) $sLogTable		- fuer Stammdatenprotokoll		-
//- Ret-Values	:	keine (void)											-
//- created		:	10.10.2011 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function UserMsgSave($aPostData, $nDsnr, $nUsrId, $sLogTable)
{
	$sMessage	= SecureInput($aPostData['Message']);

	isset($_POST['Status']) && $_POST['Status'] != "" ? $nStatus = 1 : $nStatus = 0;

	if (is_int($nDsnr) > 0)
	{
		$sUid = $_GET['m'];
		$sSql = "	UPDATE 	UserMsg 
					SET 	Message		= '". $sMessage ."',
							Status 		= ". $nStatus .", 
							ErfasstAm 	= CURRENT_TIMESTAMP 
					WHERE 	MsgID 		= ". $nDsnr ."
				;";
		//ProtocN("UserMsg: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);
		$nLogMsgId = $nDsnr;
	}
	else
	{
		$sUid	= stripslashes($aPostData['m']);

		$sSql = "	INSERT INTO	UserMsg 
								(	
									UserID
									, Message
									, Status
									, ErfasstAm
								)
						VALUES	(	
									$sUid
									, '". $sMessage ."'
									, '1'
									, CURRENT_TIMESTAMP
								)
				;";
		//ProtocN("UserMsg: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		$nLogMsgId	= $db->insert_id();
		unset($db);
	}
	WriteStProt("UserMsg: ID ". $nLogMsgId ." fuer User ". GetUserLoginNameById($sUid) ." Erfasst am ". date('d.m.Y - H:i'));
} // UserMsgSave()


?>