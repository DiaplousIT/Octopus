<?php

//---------------------------------------------------------------------------
//- Name	:	TextTemplates.php											-
//- Descript:	Test Vorlagen Verwalten										-
//- created	:	17.12.2014 - B. Fischer										-
//- change	:	 5.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				20.11.2019 - B. Fischer										-
//-					- TextTemplatesOut()						geaendert	-
//-					- SaveTextTemplate()						geaendert	-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
TextTemplatesOut();
GetTTNextLfdNr();
GetTextTemplates();
SaveTextTemplate();
SelDbIdText();
SelectReeder();
ShowLineAnz();
*/


require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');									// Lib Funktionen


// ShowGET();
// ShowPOST();


$bSqlExecAUS = false;												// speichern der Datensaetze (Global)


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$nUID				= $_SESSION['UID'];								// User ID
$sRoleID			= $_SESSION['Role'];							// Role ID
$sName				= "TextTemplates";								// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "TextTemplates";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nDsnr				= $_GET['key'];									// Client ID
$sTitle				= "Text Templates";								// Fenstertitel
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
$aUserData	= GetUserDetailsByUserId($nUID);						// Userdaten in Array ablegen
$sRoleID	= $_SESSION['Role'];									// Role ID merken

if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '')
	$nReederId = $aUserData[$nDefIdx]['fk_company'];				// Reeder ID


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['bk'])		&& $_GET['bk']		!= ""	? $nBack		 = $_GET['bk']		: $nBack	= 0;
isset($_GET['u'])		&& $_GET['u']		!= ""	? $nReederId	 = $_GET['u']		: "";
isset($_GET['la'])		&& $_GET['la']		!= ""	? $nTextFieldCol = $_GET['la']		: $nTextFieldCol = 3;
isset($_GET['skey'])	&& $_GET['skey']	!= ""	? $nSelDbId 	 = $_GET['skey']	: $nSelDbId = 0;
isset($_GET['wa'])		&& $_GET['wa']		!= ""	? $nWestafrica	 = $_GET['wa']		: $nWestafrica = 0;
isset($_GET['io'])		&& $_GET['io']		!= ""	? $nIndianOcean	 = $_GET['io']		: $nIndianOcean = 0;
isset($_GET['d'])		&& $_GET['d']		!= ""	? $sDest	 	 = $_GET['d']		: $sDest = "";

$aTmpArg['Back'] 	= $nBack;
$aTmpArg['Reeder']	= $nReederId;
$nTextFieldCol <= 0 ? $nTextFieldCol = 3  : "";
$nTextFieldCol > 30 ? $nTextFieldCol = 30 : "";


//---
//- JavaScript
//---
$sJs =  "


			function SendTextToParentWindow(sText, sDest)
			{
				//alert('sText=('+sText+'), sDest=('+sDest+')');

				if (sDest == 'Noti')
				{
					OldText = window.opener.document.data.contract_notice.value;
					NewText = OldText+'\\n'+sText;
					//alert('Noti NewText=('+NewText+')');
					window.opener.document.data.contract_notice.value = NewText;
				}
				else if (sDest == 'Spec')
				{
					OldText = window.opener.document.data.newterm.value;
					NewText = OldText+'\\n'+sText;
					//alert('Spec NewText=('+NewText+')');
					window.opener.document.data.newterm.value = NewText;
				}

//				window.close();
			} // SendTextToParentWindow()


			function TTClose()
			{
				window.close();
			} // TTClose()


			function TTPerform(nMenuId, sOriginalFile, nReederId, sMode)
			{
				//alert('TTPerform - nMenuId=('+nMenuId+'), sOriginalFile=('+sOriginalFile+'), sMode=('+sMode+')');

				switch (sMode)
				{
					case 'cancel':
						document.data.action=sOriginalFile+'?B='+nMenuId+'&u='+nReederId+'';
						document.data.submit();
						break;

					case 'close':
						window.close();
						break;

					case 'new':
						document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'&u='+nReederId+'&key=0';
						document.data.submit();
						break;

					case 'edit':
					case 'save':
						document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'&u='+nReederId+'';
						document.data.submit();
						break;

				} // switch
			} // TTPerform()


			function TextTemplateSelect(nMenuId, nReederId, nTextFileCol, Dieses, nDbId, sOriginalFile, sDest, nWestafrica, nIndianOcean)
			{
				//alert('TextTemplateSelect - nDbId=('+nDbId+')');
				document.data.action=sOriginalFile+'?B='+nMenuId+'&u='+nReederId+'&la='+nTextFileCol+'&mode=sel&bk=1&skey='+nDbId+'&wa='+nWestafrica+'&io='+nIndianOcean+'&d='+sDest+'';
				document.data.submit();
			} // TextTemplateSelect()


			function TextColChange(nMenuId, sOriginalFile, nReederId, nBack, nTextFileCol)
			{
				//alert('TextColChange - nMenuId=('+nMenuId+'), nReederId=('+nReederId+'), nTextFileCol=('+nTextFileCol+')');
				document.data.action=sOriginalFile+'?B='+nMenuId+'&u='+nReederId+'&la='+nTextFileCol+'&bk='+nBack+'';
				document.data.submit();
			}


		";


switch ($sMode)														// Modus auswerten
{
	case "save":													// Modus save
		$sMsg = SaveTextTemplate($_POST);							// Daten speichern
		break;
} // switch


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nDsnr, "", "", "", "", 96, $aTmpArg);

if ($sMode == "sel")												// Mode Text Selektion
	SelDbIdText($nSelDbId, $sDest);									// Text aus DB lesen

if ($nBack == 0)
	SelectReeder($nMenuID, $sRoleID, $nReederId, $sOriginalFile, $nBack, $nTextFieldCol);	// Reeder auswaehlen

if ($nReederId > 0)													// Nur wenn Reeder ID vorhanden
	TextTemplatesOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nDsnr, $sRoleID, $nReederId, $nBack, $nTextFieldCol, $sDest, $nWestafrica, $nIndianOcean);	// Page ausgeben


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	TextTemplatesOut										-
//- Descript	:	Anzeige von Text Templates								-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sOriginalFile	- dieser Filename hier			-
//-					(string) $sMode			- Modus							-
//-					(int)	 $nDsnr			- Datensatz Nr					-
//-					(string) $sRoleId		- Role ID						-
//-					(int)	 $nReederId		- Reeder ID						-
//-					(int)	 $nBack			- Ruecksprung					-
//-					(int)	 $nTextFieldCol - Anz Textfield Zeilen			-
//-					(string) $sDest			- Destination (Auto Ausgabe)	-
//- Ret-Values	:	keine (void)											-
//- created		:	17.12.2014 - B. Fischer									-
//- change		:	20.11.2019 - B. Fischer									-
//-						- Checkbox Westafrica + IndianOcean zugefuegt		-
//---------------------------------------------------------------------------

function TextTemplatesOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nDsnr, $sRoleId, $nReederId, $nBack, $nTextFieldCol, $sDest, $nWestafrica, $nIndianOcean)
{
	$nDefIdx = 1;
	$nTextFieldLen = 110;

	$nReadOnly = ($sMode == "edit") ? false : true;

	if ($nBack == 0)
	{
		$aColumnheader	= ["Sort No", "Text Template", "Active", "Westafrica", "Indian Ocean", "No auto insert", "Auto insert notice box", "Auto insert Specific Notification"];	// Tabellen Ueberschrift
		$aDbFields		= ["SortNo", "TextTemplate", "Activ", "Westafrica", "IndianOcean", "NoAutoInsert", "AutoInsertNoticeBox", "AutoSpecNotification"];				// Datenbank Feldnamen
		$aColumsize		= ["4%", "36%", "8", "10", "10", "10", "10", "10"];																						// Spaltenbreite
	}
	else
	{
		$aColumnheader	= ["Select", "Sort No", "Text Template", "Active", "Westafrica", "Indian Ocean", "No auto insert", "Auto insert notice box", "Auto insert Specific Notification"];	// Tabellen Ueberschrift
		$aDbFields		= ["Select", "SortNo", "TextTemplate", "Activ", "Westafrica", "IndianOcean", "NoAutoInsert", "AutoInsertNoticeBox", "AutoSpecNotification"];				// Datenbank Feldnamen
		$aColumsize		= ["2%", "4%", "34%", "8", "10", "10", "10", "10", "10"];																						// Spaltenbreite
	}

	HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "", 0, "", "", false, false, false, $aColumsize);	// Tabelle mit Ueberschrift erzeugen (lib)

	if ($sMode == "new")											// neuen Text einfuegen
	{
		$nNextLfdNr = GetTTNextLfdNr($nReederId);					// Naechste Lfd Nr
		HtmlMakeInputField("LfdNr[0]", "text", "", $nNextLfdNr, false, "width:30px;text-align:right;");
		echo "<TD> <textarea  name='TextTemplate[0]' id='TextTemplate[0]' cols='". $nTextFieldLen ."' rows='". $nTextFieldCol ."' wrap='soft'></textarea> </TD>\n";
		HtmlMakeInputField("Aktiv[0]", 	 	 "checkbox", "ohne_rahmen text_norm", "", 					false, "", "", 					"", 1, "style='text-align:center;'");
		HtmlMakeInputField("Westafrica[0]",  "checkbox", "ohne_rahmen text_norm", "", 					false, "", "", 					"", 1, "style='text-align:center;'");
		HtmlMakeInputField("IndianOcean[0]", "checkbox", "ohne_rahmen text_norm", "", 					false, "", "", 					"", 1, "style='text-align:center;'");
		HtmlMakeInputField("AutoInsert[0]",  "radio", 	 "ohne_rahmen text_norm", "NoAutoInsert",		false, "", "checked='checked'", "", 1, "class='ohne_rahmen text_norm' style='text-align:center;'", "", false, 0, true, false);
		HtmlMakeInputField("AutoInsert[0]",  "radio", 	 "ohne_rahmen text_norm", "Noticebox", 			false, "", "", 					"", 1, "class='ohne_rahmen text_norm' style='text-align:center;'", "", false, 0, true, false);
		HtmlMakeInputField("AutoInsert[0]",  "radio",	 "ohne_rahmen text_norm", "SpecNotification",	false, "", "",  				"", 1, "class='ohne_rahmen text_norm' style='text-align:center;'", "", false, 0, true, false);
		HtmlMakeInputField("Dsnr[0]", "hidden", "", "0", true, "", "", "", 1);
		HtmlMakeInputField("ReederId[0]", "hidden", "", $nReederId, true, "", "", "", 1);
	}
	else															// bestehenden Text anzeigen / aendern
	{
		$aTextTemplates = GetTextTemplates($sRoleId, $nReederId, $nWestafrica, $nIndianOcean);	// Templates aus DB lesen

		if ((is_countable($aTextTemplates) ? count($aTextTemplates) : 0) > 0)
		{
			foreach ($aTextTemplates AS $nKey => $aTextTemplatesEntry)
			{
				$bChkAktiv 			= $aTextTemplatesEntry['Aktiv'] == 1 					? " checked " : "";
				$bChkWestafrica		= $aTextTemplatesEntry['Westafrica'] == 1 				? " checked " : "";
				$bChkIndianOcean	= $aTextTemplatesEntry['IndianOcean'] == 1	 			? " checked " : "";
				$sNoAutoInsert		= $aTextTemplatesEntry['NoAutoInsert']	== 1			? " checked='checked' " : "";
				$sNoticebox			= $aTextTemplatesEntry['AutoNoticebox']	== 1			? " checked='checked' " : "";
				$sSpecNotification	= $aTextTemplatesEntry['AutoSpecNotification']	== 1 	? " checked='checked' " : "";
				HtmlTrOpen();										// TR Oeffnen

				if ($nBack == 1)
				{
					if ($aTextTemplatesEntry['Aktiv'] == "1")
						HtmlMakeInputField("Select[". $nKey ."]", "checkbox", "text_norm", "", false, "", "", "onclick=\"javascript:TextTemplateSelect('". $nMenuID ."', '". $nReederId ."', '". $nTextFileCol ."', this, '". $aTextTemplatesEntry['ID'] ."', '". $sOriginalFile ."', '". $sDest ."', '". $nWestafrica ."', '". $nIndianOcean. "');\"", 1, "class='ohne_rahmen width_90px'");
					else
						HtmlLeerTd(1, "");							// Leeres Feld anzeigen
				}

				HtmlMakeInputField("LfdNr[". $nKey ."]", "text", "", $aTextTemplatesEntry['LfdNr'], $nReadOnly, "width:30px;text-align:right;");

				if ($nReadOnly == true)								// Nur Anzeige
				{
					$sChkAktiv 			= $aTextTemplatesEntry['Aktiv'] == 1				? "<img src='images/ok.jpg' border='0'>" : "<img src='images/nok.jpg' border='0'>";
					$bChkWestafrica 	= $aTextTemplatesEntry['Westafrica'] == 1			? "<img src='images/ok.jpg' border='0'>" : "<img src='images/nok.jpg' border='0'>";
					$bChkIndianOcean	= $aTextTemplatesEntry['IndianOcean'] == 1			? "<img src='images/ok.jpg' border='0'>" : "<img src='images/nok.jpg' border='0'>";
					$sNoAutoInsert 		= $aTextTemplatesEntry['NoAutoInsert'] == 1 		? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
					$sNoticebox 		= $aTextTemplatesEntry['AutoNoticebox'] == 1 		? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
					$sSpecNotification	= $aTextTemplatesEntry['AutoSpecNotification'] == 1 ? "<img src='images/radio_on.png' border=0>" : "<img src='images/radio_off.png' border=0>";
					echo "<TD> <textarea  class='background_inactive' name='TextTemplate[". $nKey ."]' id='TextTemplate[". $nKey ."]' readonly cols='". $nTextFieldLen ."' rows='". $nTextFieldCol ."' wrap='soft'>". $aTextTemplatesEntry['TextTemplate'] ."</textarea> </TD>\n";
					HtmlMakeLabel($sChkAktiv,			"text_norm", "text-align:center;", 1);
					HtmlMakeLabel($bChkWestafrica,		"text_norm", "text-align:center;", 1);
					HtmlMakeLabel($bChkIndianOcean,		"text_norm", "text-align:center;", 1);
					HtmlMakeLabel($sNoAutoInsert,		"text_norm", "text-align:center;", 1);
					HtmlMakeLabel($sNoticebox,			"text_norm", "text-align:center;", 1);
					HtmlMakeLabel($sSpecNotification,	"text_norm", "text-align:center;", 1);
				}
				else
				{
					echo "<TD> <textarea  name='TextTemplate[". $nKey ."]' id='TextTemplate[". $nKey ."]' cols='". $nTextFieldLen ."' rows='". $nTextFieldCol ."' wrap='soft'>". $aTextTemplatesEntry['TextTemplate'] ."</textarea> </TD>\n";
					HtmlMakeInputField("Aktiv[". $nKey ."]", 	   "checkbox",	"text_norm", $aTextTemplatesEntry['Aktiv'],			false, "", $bChkAktiv,			"", 1, "style='text-align:center;'");
					HtmlMakeInputField("Westafrica[". $nKey ."]",  "checkbox",	"text_norm", $aTextTemplatesEntry['Westafrica'],	false, "", $bChkWestafrica,		"", 1, "style='text-align:center;'");
					HtmlMakeInputField("IndianOcean[". $nKey ."]", "checkbox",	"text_norm", $aTextTemplatesEntry['IndianOcean'],	false, "", $bChkIndianOcean,	"", 1, "style='text-align:center;'");
					HtmlMakeInputField("AutoInsert[". $nKey ."]",  "radio",		"text_norm", "NoAutoInsert", 						false, "", $sNoAutoInsert,		"", 1, "class='text_norm' style='text-align:center;'", "", false, 0, true, false);
					HtmlMakeInputField("AutoInsert[". $nKey ."]",  "radio", 	"text_norm", "Noticebox", 							false, "", $sNoticebox, 		"", 1, "class='text_norm' style='text-align:center;'", "", false, 0, true, false);
					HtmlMakeInputField("AutoInsert[". $nKey ."]",  "radio",		"text_norm", "SpecNotification",					false, "", $sSpecNotification,	"", 1, "class='text_norm' style='text-align:center;'", "", false, 0, true, false);
				}

				HtmlMakeInputField("Dsnr[". $nKey ."]", "hidden", "", $aTextTemplatesEntry['ID'], true, "", "", "", 1);
				HtmlMakeInputField("ReederId[". $nKey ."]", "hidden", "", $nReederId, true, "", "", "", 1);
				HtmlTrClose();											// TR Schliessen
			} // foreach
		}
	}
} // TextTemplatesOut()


//---------------------------------------------------------------------------
//- Name		:	GetTTNextLfdNr											-
//- Descript	:	Naechste LfdNr fuer neuen Eintrag erzeugen				-
//- Args		:	(int)	 $nReederId			- Reeder ID					-
//- Ret-Values	:	(int)  	 $nNextLfdNr		- Naechste Lfd Nr			-
//- created		:	17.12.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetTTNextLfdNr($nReederId)
{
	$nNextLfdNr = "";

	$sSql = "	SELECT	MAX(LfdNr)
				FROM 	TextTemplates
				WHERE ReederID = ". $nReederId ."
			;";														// Query String
	$db 	 = new db();											// Neues DB Object
	$aDbData = $db->GetSqlValue($sSql, $nNextLfdNr);				// Query
	unset($db);														// DB Object zerstoeren

	$nNextLfdNr++;													// Laufende Nr erhoehen

	return $nNextLfdNr;												// Zurueck mit lfd Nummer
} // GetTTNextLfdNr()


//---------------------------------------------------------------------------
//- Name		:	GetTextTemplates										-
//- Descript	:	Auslesen der Text Templates aus der DB					-
//- Args		:	(string) $sRoleId			- Role ID					-
//-					(int)	 $nReederId			- Reeder ID					-
//-					(int)	 $nWestafrica		- Westafrica				-
//-					(int)	 $nIndianOcean		- Indian Ocean				-
//- Ret-Values	:	(array)  $aTextTemplates	- Array mit DB Daten		-
//- created		:	17.12.2014 - B. Fischer									-
//- change		:	20.11.2019 - B. Fischer									-
//-						- $nWestafrica + $nIndianOcean zugefuegt			-
//---------------------------------------------------------------------------

function GetTextTemplates($sRoleId, $nReederId, $nWestafrica, $nIndianOcean)
{
	$aTextTemplates = [];										// neues Array anlegen

	$sWhereAdd = $nWestafrica == 1 ? " AND Westafrica = 1 " : "";
	$sWhereAdd .= $nIndianOcean == 1 ? " AND IndianOcean = 1 " : "";

 	$sSql = "	SELECT		tt.*
 				FROM		TextTemplates						AS tt
 				WHERE		tt.ReederID	= ". $nReederId ."
 							". $sWhereAdd ."
 				ORDER BY	tt.LfdNr
 			;";														// Query String
	//ProtocN("TextTemplates: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

 	$db  			= new db();										// Neues DB Object
 	$aTextTemplates	= $db->GetDBAssoc($sSql);						// Query
 	unset($db);														// DB Object zerstoeren

	return $aTextTemplates;											// Array zurueck
} // GetTextTemplates()


//---------------------------------------------------------------------------
//- Name		:	SaveTextTemplate										-
//- Descript	:	Speichern von Text Templates							-
//- Args		:	(array)  $aPostData		- Post Daten					-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	17.12.2014 - B. Fischer									-
//- change		:	20.11.2019 - B. Fischer									-
//-						- Westafrica + Indian Ocean zugefuegt.				-
//---------------------------------------------------------------------------

function SaveTextTemplate($aPostData)
{
	global $bSqlExecAUS;											// Global Schalter Speichern aus (Deb)
	$sMsg	= "";

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
		DebugArray($aPostData, "TextTemplates - ". __FUNCTION__ ." - ". __LINE__ ." - PostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	}

	foreach ($aPostData['ReederId'] AS $nKey => $aEntry)			// Alle Postdaten auswerten
	{
		$nDsnr			= SecureInput($aPostData['Dsnr'][$nKey]);
		$nReederId		= SecureInput($aPostData['ReederId'][$nKey]);
		$nLfdNr	 		= SecureInput($aPostData['LfdNr'][$nKey]);
		$sTextTemplate	= SecureInput($aPostData['TextTemplate'][$nKey]);
		$sAutoInsert 	= SecureInput($aPostData['AutoInsert'][$nKey]);

		isset($aPostData['Aktiv'][$nKey])		? $nAktiv = 1		: $nAktiv = 0;
		isset($aPostData['Westafrica'][$nKey])	? $nWestafrica = 1	: $nWestafrica = 0;
		isset($aPostData['IndianOcean'][$nKey])	? $nIndianOcean = 1	: $nIndianOcean = 0;

		switch ($sAutoInsert)										// Autoinsert setzen
		{
			case "NoAutoInsert":
				$nNoAutoInsert			= 1;
				$nAutoNoticebox			= 0;
				$nAutoSpecNotification	= 0;
				break;

			case "Noticebox":
				$nNoAutoInsert			= 0;
				$nAutoNoticebox			= 1;
				$nAutoSpecNotification	= 0;
				break;

			case "SpecNotification":
				$nNoAutoInsert			= 0;
				$nAutoNoticebox			= 0;
				$nAutoSpecNotification	= 1;
				break;
		} // switch

		//ProtocN("TextTemplates: nDsnr", $nDsnr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if ($nDsnr == 0)												// neuen Satz einfuegen
		{
			$sSql = "	INSERT INTO TextTemplates							
								(
									ReederId
									, LfdNr
									, TextTemplate
									, Aktiv
									, NoAutoInsert
									, AutoNoticebox
									, AutoSpecNotification
									, Datum
									, UserId
									, Westafrica
									, IndianOcean
								)
								VALUES
									(
										". $nReederId ."
										, ". $nLfdNr ."
										, '". $sTextTemplate ."'
										, ". $nAktiv ."
										, ". $nNoAutoInsert ."
										, ". $nAutoNoticebox ."
										, ". $nAutoSpecNotification ."
										, CURRENT_TIMESTAMP
										, ". $_SESSION['myid'] ."
										, ". $nWestafrica ."
										, ". $nIndianOcean ."
									)
					;";
		}
		else															// bestehenden Satz aendern
		{
			$sSql = "	UPDATE 	TextTemplates
						SET		Lfdnr 					= ". $nLfdNr ."
								, TextTemplate			= '". $sTextTemplate ."'
								, Aktiv 				= ". $nAktiv ."
								, NoAutoInsert			= ". $nNoAutoInsert ."
								, AutoNoticebox			= ". $nAutoNoticebox ."
								, AutoSpecNotification	= ". $nAutoSpecNotification ."
								, Datum					= CURRENT_TIMESTAMP
								, UserId				= ". $_SESSION['myid'] ."
								, Westafrica			= ". $nWestafrica ."
								, IndianOcean			= ". $nIndianOcean ."
						WHERE	ID = ". $nDsnr ."
								AND ReederId = ". $nReederId ."
					;";
		}

		if ($bSqlExecAUS == false)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			unset($db);

			if ($aDbResult == false)
			{
				ProtocN("TextTemplates: sSql", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
				$sMsg .= "TextTemplates: Problems occurred when saving<br>";
			}
		}
		else
			ProtocN("TextTemplates: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	} // foreach

	return $sMsg;
} // SaveTextTemplate()


//---------------------------------------------------------------------------
//- Name		:	SelDbIdText												-
//- Descript	:	Text anhand der DB ID aus DB lesen 						-
//- Args		:	(int) 	 $nSelDbId		- Selektierte DB ID				-
//- Ret-Values	:	keine (void)											-
//- created		:	17.12.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SelDbIdText($nSelDbId, $sDest)
{
	$sText = "";

	$sSql = "	SELECT	TextTemplate
				FROM 	TextTemplates
				WHERE 	ID = ". $nSelDbId ."
			;";
	//ProtocN("TextTemplates: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$db 	 = new db();
	$aDbData = $db->GetSqlValue($sSql, $sText);
	unset($db);

	if ($sText != "")
	{
		$sText = ConvertCR2JsCR($sText);
		echo "<script type='text/javascript'> SendTextToParentWindow('". $sText ."', '". $sDest ."'); </script>";
	}
} // SelDbIdText()


//---------------------------------------------------------------------------
//- Name		:	SelectReeder											-
//- Descript	:	HTML Selectionsbox (DropDown) Reeder					-
//- Args		:	(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sRoleId		- Role ID						-
//-					(int) 	 $nReederID		- Reeder ID						-
//-					(string) $sOriginalFile	- Dieser Filename hier			-
//-					(int)	 $nBack			- Ruecksprung					-
//-					(int)	 $nTextFieldCol	- Anz Textfeldzeilen			-
//- Ret-Values	:	keine (void)											-
//- created		:	17.12.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SelectReeder($nMenuID, $sRoleId, $nReederID, $sOriginalFile, $nBack, $nTextFieldCol)
{
	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)
	HtmlTrOpen();													// TR Oeffnen
	echo "<TD class='norm_text ohne_rahmen'>\n";

	if ($sRoleId == CLIENT_MRQ)										// Nur MRQ muss Reeder selektieren
	{
		$sSql	= 	"	SELECT		*
						FROM		lov_clients
						WHERE		deleted IS NULL
									AND activated IS NOT NULL
									AND role = '" . CLIENT_REEDER . "'
						ORDER BY	Name
					;";
		//ProtocN("TextTemplates: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		$db  	= new db();
		$aDatas	= $db->GetDBAssoc($sSql);
		unset($db);

		//DebugArray($aDatas, "TextTemplates - ". __FUNCTION__ ." - ". __LINE__ ." - aDatas", DEBUG_LOGFILE);	// Debugausgabe des Arrays

		echo "Select ship manager:\n";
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
	}

	ShowLineAnz($nMenuID, $sOriginalFile, $nReederID, $nTextFieldCol, $nBack);

	echo "</TD>\n";
	HtmlTrClose();													// TR Schliessen
} // SelectReeder()


//---------------------------------------------------------------------------
//- Name		:	ShowLineAnz												-
//- Descript	:	Erfassung der Textfeldzeilen Anzahl						-
//- Args		:	(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sOriginalFile	- Dieser Filename hier			-
//-					(int) 	 $nReederID		- Reeder ID						-
//-					(int)	 $nTextFieldCol	- Anz Textfeldzeilen			-
//-					(int)	 $nBack			- Ruecksprung					-
//- Ret-Values	:	keine (void)											-
//- created		:	17.12.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function ShowLineAnz($nMenuID, $sOriginalFile, $nReederID, $nTextFieldCol, $nBack)
{
	echo "&nbsp;&nbsp;&nbsp;Number of text box rows: ";
	echo "<input type='text' name='ShowLineAnz' id='ShowLineAnz' value='". $nTextFieldCol ."' style='width:20px;text-align:right;' maxlength='2' onchange=\"TextColChange('". $nMenuID ."', '". $sOriginalFile ."', '". $nReederID ."', '". $nBack ."', this.value);\">\n";
} // ShowLineAnz()


?>