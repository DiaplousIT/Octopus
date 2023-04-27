<?php
//---------------------------------------------------------------------------
//- Name	:	ChPw.php													-
//- Descript:	Change User Password 										-
//- created	:	24.02.2014 - B. Fischer										-
//- change	:	12.03.2014 - B. Fischer										-
//-					- ChangePassword()						geaendert		-
//-				 2.06.2014 - B. Fischer										-
//-					- ChPwOut()								geaendert		-
//-																			-
//-				12.12.2014 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ChPwOut();
ChangePassword();
CheckPWD();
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
$sName				= "ChPw";										// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "ChPw";										// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'] ?? "";	// Modus uebernehmen
$nContractId		= $_GET['key'];									// Contract ID
$sTitle				= "Change Password";							// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nClientId			= -1;											// Client ID
$nDefIdx			= 1;											// Default Index
$nReederID			= 0;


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



//---
//- JavaScript
//---
$sJs =  " 

			function ChangePw()
			{
				document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode=save';
				document.data.submit();
			} // ChangePw()


			function checkKey1(evt) 
			{
				if (!evt) 
					evt = window.event;

				var nKeycode = evt.keyCode; 						// nur IE !
			    //alert(nKeycode);

			    if (nKeycode == 13) 
			    	document.getElementById('newpassword').focus();	    
			} // checkKey1()


			function checkKey2(evt) 
			{
				if (!evt) 
					evt = window.event;

				var nKeycode = evt.keyCode; 						// nur IE !
			    //alert(nKeycode);

			    if (nKeycode == 13) 
			    	document.getElementById('newpassword2').focus();	    
			} // checkKey2()


			function checkKey3(evt) 
			{
				if (!evt) 
					evt = window.event;

				var nKeycode = evt.keyCode; 						// nur IE !
			    //alert(nKeycode);

			    if (nKeycode == 13) 
			    	ChangePw();	    
			} // checkKey3()


			function LinkTo(sUrl)
			{
				switch (sUrl)
				{
					case 'logout':
						document.data.action='logout.php'
						document.data.submit();
						break;

				} // switch
			} // LinkTo()

		";


//---
//- HTML Ueberparameter auswerten
//---
switch ($sMode) 
{
	case "save":
		$sMsg = ChangePassword($_POST, $nUID);
		if ($sMsg == "")											// Wenn Fehlerfrei, dann Fenster schliessen
			header("Location:Menu.php");
		break;

	case "new":
		$sMsg = "please redefine your password";
		break;
} // switch 


//---
//- HTML Header Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);		// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg); //, "", "", "", "", "", $sBodyJSFileName, 70, $aTmpArg);


//---
//- Eigener Daten-/Tabellenbereich 
//---
ChPwOut($nUId);														// Fenster zum Aendern des Passwortes darstellen


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);
HtmlFoot($sName);



//---
//- Funktionen --------------------------------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		: 	DisplayMe												-
//- Descript	:	Ausgabe der HTML Aenderungsfelder zum Aendern des PW	-
//- Args		:	(int)	$nUId			- User ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	24.02.2014 - B. Fischer									-
//- change		:	 2.06.2014 - B. Fischer									-
//-						- Button Exit (logout) deaktiviert					-
//---------------------------------------------------------------------------

function ChPwOut($nUId)
{
	HtmlSubTableStart(2, "width_100pr");							// Subtable Anfang

	$sMsg = "Please redefine your password.<br><br>
			 (Password must contain at least one capital letter, <br>
			 one small letter, one digit and one punctuation mark.<br>
			 Password length must be not less than 8 characters.)";

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("&nbsp;", "ohne_rahmen text_norm");
	HtmlMakeLabel($sMsg, "info");
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("Old password", "ohne_rahmen text_norm");
	HtmlMakeInputField("oldpassword", "password", "text_norm",   "", false, "", "", "onkeydown='checkKey1(event);'", 1, "class='ohne_rahmen'");
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("New password", "ohne_rahmen text_norm");
	HtmlMakeInputField("newpassword", "password", "text_norm",   "", false, "", "", "onkeydown='checkKey2(event);'", 1, "class='ohne_rahmen'");
	HtmlTrClose();													// TR schliessen

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeLabel("New password again", "ohne_rahmen text_norm");
	HtmlMakeInputField("newpassword2", "password", "text_norm",  "", false, "", "", "onkeydown='checkKey3(event);'", 1, "class='ohne_rahmen'");
	HtmlTrClose();													// TR schliessen

	HTMLSpaceline(0, 20);

	HtmlTrOpen();													// TR oeffnen
	HtmlMakeInputField("button", "button", "button_border", "Change password",	false, "", "", "onclick='javascript:ChangePw();'", 2); //, "align='center'");
	//HtmlMakeInputField("Logout", "button", "button_border", "Exit (logout)",   	false, "", "", "onclick=\"javascript:LinkTo('logout');\"");
	HtmlTrClose();													// TR schliessen

	HtmlSubTableEnd();
} // ChPwOut()


//---------------------------------------------------------------------------
//- Name		: 	ChangePassword											-
//- Descript	:	Erfasste Passworte pruefen und wenn korrekt in DB		-
//-						speichern. 											-
//- Args		:	(array) $aPostData	- POST Array						-
//-					(int)	$nUId		- User ID							-
//- Ret-Values	:	keine (void)											-
//- created		:	24.02.2014 - B. Fischer									-
//- change		:	12.03.2014 - B. Fischer									-
//-						- Zeitstempel Passwort Aenderung eingebunden		-
//---------------------------------------------------------------------------

function ChangePassword($aPostData, $nUId)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
	$sMsg  = "";
	$sTest = "";

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData);										// Debugausgabe des Arrays
	}

	if ((empty($aPostData['oldpassword'])) ||
		(empty($aPostData['newpassword'])) ||
		(empty($aPostData['newpassword2'])))
		return "please fill all fields";

	$sOldPw  = SecureInput($aPostData['oldpassword']);
	$sNewPw  = SecureInput($aPostData['newpassword']);
	$sNewPw2 = SecureInput($aPostData['newpassword2']);

	if ($sNewPw == $sOldPw) 
		return "Your new password must be different from the old one.";

	if ($sNewPw != $sNewPw2)
		return "Passwords do not match";

	$sMsg = CheckPWD($sNewPw);
	if ($sMsg != "")
		return $sMsg;

	$nSalt = SALTPW;
	$sSaltNewPW = SaltPassword($sNewPw, $nSalt);
	$sSaltOldPW = SaltPassword($sOldPw, $nSalt);

	$sSql = "SELECT User_ID FROM lov_user WHERE User_ID=". $nUId ." AND password = '". $sSaltOldPW ."';";
	//ProtocN("ChPw: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db = new db();
	$aDbData = $db->GetSqlValue($sSql, $sTest);
	unset($db);

	if ($sTest == "") 
		return "Wrong password";

	$sNewSql = "UPDATE 	lov_user 
				SET 	password = '". $sSaltNewPW ."'
						, PwChange = CURRENT_TIMESTAMP 
				WHERE 	User_ID = ". $nUId ."
			;";
	//ProtocN("ChPw: sNewSql", $sNewSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db = new db();
		$aDbResult	= $db->execute($sNewSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("ChPw: Problems occurred when saving", $sNewSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "ChPw - ChangePassword: Problems occurred when saving.<br>";
		}
	}

	return $sMsg;
} // ChangePassword()


//---------------------------------------------------------------------------
//- Name		:	CheckPWD												-
//- Descript	:	Prueft ob das Passwort bestimmten Anforderungen genuegt	-
//- Args		:	(string) $sPasswd		- Password						-
//- Ret-Values	:	(string) Fehlertext										-
//- created		:	24.02.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function CheckPWD($sPasswd) 
{
	$sMsg = "";

	if ($sPasswd == '') 
	{
		$sMsg = "passwort must not be empty!";
		return $sMsg;
	}

	$nLen = strlen((string) $sPasswd);
	if ($nLen < 8) 
	{
		$sMsg = 'Password length must be not less than 8 characters.';
		return $sMsg;
	}

	$bUpper = false;												// GROSSbuchstabe vorhanden?
	$bLower = false;												// Kleinbuchstabe vorhanden?
	$bDigit = false;												// Ziffer vorhanden?
	$bPunct = false;												// Sonderzeichen vorhanden?

	for ($i = 0; $i < $nLen; $i++) 
	{
		$c = $sPasswd[$i];

		if (!$bUpper && ctype_upper($c)) 
		{
			$bUpper = true;
		} 
		else if (!$bLower && ctype_lower($c)) 
		{
			$bLower = true;
		} 
		else if (!$bDigit && ctype_digit($c)) 
		{
			$bDigit = true;
		} 
		else if (!$bPunct && ctype_punct($c)) 
		{
			$bPunct = true;
		}
	} // for

	if (!$bUpper || !$bLower || !$bDigit || !$bPunct) 
		$sMsg = "Password must contain at least one capital letter, one small letter, one digit and one punctuation mark.";

	return $sMsg;
} // CheckPWD

?>