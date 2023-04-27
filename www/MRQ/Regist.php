<?php

//---------------------------------------------------------------------------
//- Name	: 	Regist.php													-
//- Descript:	Registrierungsdaten erfassen und speichern					-
//- created	:	30.01.2015 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
RegistOut();
OwnHtmlBody();
OwnHtmlHeader();
SaveRegistration();
*/

require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/cl_db_mysqli.php');
require_once ('lib/cl_dbi.php');
require_once ('lib/functions.php');


// ShowGET();
// ShowPOST();


$bSqlExecAUS = false;												// speichern der Datensaetze (Global)


//---
//- Vars belegen
//---
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "Registrations";									// Name HTML Funktion
$sHelpFile		= "Registrations";									// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET['mode'];									// Modus uebernehmen
$nDsnr			= $_GET['key'];										// Datensatznummer
$sTitle			= "";												// Fenstertitel
$sMsg			= "";												// Feld fuer Messages
$sSeitenbreite	= 70;


//---
//- JavaScript
//---
$sJs =  "
			function RegSend()
			{
				document.reg.action='". $sOriginalFile ."?mode=save';
				document.reg.submit();
			} // RegSend()

		";


//---
//- HTML Ueberparameter auswerten
//---
switch ($sMode)														// Modus auswerten
{
	case "save":													// Modus save
		$sMsg = SaveRegistration($_POST);							// Daten speichern
		break;
} // switch


//---
//- HTML Header Bereich erzeugen
//---
OwnHtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);		// HTML Header aufbauen (lib)
OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "", "", "", "", "", $sSeitenbreite);	// HTML Body mit Buttons erzeugen (lib)


//---
//- Userprotokoll Eigener Daten-/Tabellenbereich
//---

RegistOut($sSeitenbreite, $sMsg, $_POST);							// UserProtokoll Tabelle ausgeben


//---
//- HTML Foot Bereich erzeugen
//---

HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen --------------------------------------------------------------
//---

function RegistOut($sSeitenbreite, $sMsg, $aPostData)
{
	$sCompanyName	= $sMsg != "" && $aPostData['CompanyName'] != ""	?	SecureInput($aPostData['CompanyName'])		: "";
	$sZipCode		= $sMsg != "" && $aPostData['ZipCode'] != ""		?	SecureInput($aPostData['ZipCode'])			: "";
	$sTown			= $sMsg != "" && $aPostData['Town'] != ""			?	SecureInput($aPostData['Town'])				: "";
	$sStreet		= $sMsg != "" && $aPostData['Street'] != ""			?	SecureInput($aPostData['Street'])			: "";
	$sNumber		= $sMsg != "" && $aPostData['Number'] != ""			?	SecureInput($aPostData['Number'])			: "";
	$sCountry		= $sMsg != "" && $aPostData['Country'] != ""		?	SecureInput($aPostData['Country'])			: "";
	$sContactPerson	= $sMsg != "" && $aPostData['ContactPerson'] != ""	?	SecureInput($aPostData['ContactPerson'])	: "";
	$sPhone			= $sMsg != "" && $aPostData['Phone'] != ""			?	SecureInput($aPostData['Phone'])			: "";
	$sMobile		= $sMsg != "" && $aPostData['Mobile'] != ""			?	SecureInput($aPostData['Mobile'])			: "";
	$seMail			= $sMsg != "" && $aPostData['eMail'] != ""			?	SecureInput($aPostData['eMail'])			: "";
	$sOperations	= $sMsg != "" && $aPostData['Operations'] != ""		?	SecureInput($aPostData['Operations'])		: "";


//---
//- Logo
//---
	HtmlTrOpen();													// TR Oeffnen
	echo "<TD class='ohne_rahmen'><TABLE width='98%' border='0' style='border-spacing:0pt;'>\n";
	HtmlTrOpen();													// TR Oeffnen
	echo "<TD class='ohne_rahmen' width='70%'><img src='images/OctopusVerlauf.png' width='100%' height='40px' border='0'></TD>\n";
	echo "<TD class='ohne_rahmen mrqbg4' width='29%'>OCTOPUS</TD>\n";
	echo "<TD class='ohne_rahmen mrqbg5'><img src='images/Mrq_Rot.png' width='70px' border='0'></TD>\n";
	HtmlTrClose();													// TR Schliessen
	echo "</TABLE></TD>\n";
	HtmlTrClose();													// TR Schliessen


//---
//- Hauptrahmen oeffnen
//---
	HtmlTrOpen();													// TR Oeffnen
	echo "<TD class='ohne_rahmen'><TABLE width='98%' style='border-spacing:0pt;border: 2px solid #B0C4DE'>\n";


//---
//- Erfassungsfelder
//---
	$sRegistHeader = "Personal Information:";

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel($sRegistHeader, "ohne_rahmen text_titel", "text-decoration:underline;", 2);	// Label anzeigen
	HtmlTrClose();													// TR Schliessen

	HTMLSpaceline("ohne_rahmen", 2, 1, 10);							// Leerzeile ausgeben (Abstand)

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Company Name:", "ohne_rahmen text_norm" , "width:15%", 1);	// Label anzeigen
	HtmlMakeInputField("CompanyName", "text", "text_norm width_400px", $sCompanyName, false, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Zip Code / Town:", "ohne_rahmen text_norm", "", 1);	// Label anzeigen
	echo "<TD class='ohne_rahmen text_norm'>\n";
	echo "<INPUT class='text_norm width_60px' style='' name='ZipCode' id='ZipCode' title='ZipCode' type='text' value='". $sZipCode ."'>\n";
	echo "<INPUT class='text_norm width_370px' style='' name='Town' id='Town' title='Town' type='text' value='". $sTown ."'>\n";
	echo "</TD>\n";
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Street / Number:", "ohne_rahmen text_norm", "", 1);	// Label anzeigen
	echo "<TD class='ohne_rahmen text_norm'>\n";
	echo "<INPUT class='text_norm width_400px' style='' name='Street' id='Street' title='Street' type='text' value='". $sStreet ."'>\n";
	echo "<INPUT class='text_norm width_30px' style='' name='Number' id='Number' title='Number' type='text' value='". $sNumber ."'>\n";
	echo "</TD>\n";
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Country:", "ohne_rahmen text_norm", "", 1);		// Label anzeigen
	HtmlMakeInputField("Country", "text", "text_norm width_150px", $sCountry, false, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Contact Person:", "ohne_rahmen text_norm", "", 1);	// Label anzeigen
	HtmlMakeInputField("ContactPerson", "text", "text_norm width_300px", $sContactPerson, false, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Phone:", "ohne_rahmen text_norm", "", 1);		// Label anzeigen
	HtmlMakeInputField("Phone", "text", "text_norm width_150px", $sPhone, false, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Mobile:", "ohne_rahmen text_norm", "", 1);		// Label anzeigen
	HtmlMakeInputField("Mobile", "text", "text_norm width_150px", $sMobile, false, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("eMail:", "ohne_rahmen text_norm", "", 1);		// Label anzeigen
	HtmlMakeInputField("eMail", "text", "text_norm width_200px", $seMail, false, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Operations:", "ohne_rahmen text_norm", "", 1);	// Label anzeigen
	HtmlMakeInputField("Operations", "text", "text_norm width_300px", $sOperations, false, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HTMLSpaceline("ohne_rahmen", 2, 1, 15);							// Leerzeile ausgeben (Abstand)


//---
//- Terms
//---
	$sTermHeader = "Terms and Conditions:";
	$sText1 = "Software Licence Agreement for MRQ Octopus UG (MRQ) Web based Programs";
	$sText2 = "By using the login and using this software you shall be deemed to have accepted the terms and conditions set out below:";
	$sText3 = "<UL><LI>MRQ is making this software available to you free of any cost or charges on the basis 'as-is', without any express or implied warranties whatsoever.</LI>";
	$sText4 = "<LI>MRQ shall use best reasonable efforts to ensure data safety and availability of the system at all times.	Necessary service times will be kept at a reasonable minimum.</LI>";
	$sText5 = "<LI>You must not alter the software, user licence or installer in any way.</LI>";
	$sText6 = "<LI>You acknowledge that MRQ Octopus UG owns all associated intellectual property rights relating to the software.</LI>";
	$sText7 = "<LI>In no event will the authors, partners or contributors be held liable for any damages, claims or other liabilities direct or indirect, arising from the use of this software.</LI></UL>";
	$sText8 = "This software licence is governed by and construed in accordance with the laws of Germany and you agree to submit to the exclusive jurisdiction of the courts in Bremen, Germany.";

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel($sTermHeader, "ohne_rahmen text_titel", "text-decoration:underline;", 2);	// Label anzeigen
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel($sText1, "ohne_rahmen text_bold_rot", "", 2);		// Label anzeigen
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel($sText2, "ohne_rahmen text_norm_rot", "", 2);		// Label anzeigen
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel($sText3.$sText4.$sText5.$sText6.$sText7, "ohne_rahmen text_norm_rot", "", 2);		// Label anzeigen
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel($sText8, "ohne_rahmen text_bold_rot", "", 2);		// Label anzeigen
	HtmlTrClose();													// TR Schliessen


//---
//- Terms Agreement
//---
	HTMLSpaceline("ohne_rahmen", 2, 1, 15);							// Leerzeile ausgeben (Abstand)

	HtmlTrOpen();													// TR Oeffnen
	echo "<TD class='ohne_rahmen text_norm' colspan='2'><TABLE border='0' style='border-spacing:0pt;'>\n";

	HtmlTrOpen();													// TR Oeffnen
	echo "<TD class='ohne_rahmen text_norm width_10px' colspan='1'>\n";
	echo "<INPUT class='text_norm' style='' name='Acc' id='Acc' title='Acc' type='checkbox' value=''>\n";
	echo "</TD>\n";

	echo "<TD class='ohne_rahmen text_norm' colspan='1'>\n";
	echo "I know and accept the Terms and Conditions of MRQ and I agree in MRQ collecting my personal Data in order to generate on OCTOPUS login for my company\n";
	echo "</TD>\n";
	HtmlTrClose();													// TR Schliessen

	echo "</TABLE></TD>\n";											// Table schliessen
	HtmlTrClose();													// TR Schliessen


//---
//- Send Button
//---
	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeInputField("Registration", "button", "button_border", "Send registration", true, "", "", "onclick=\"javascript:RegSend();\"", 1, "class=ohne_rahmen");

	if ($sMsg != "")
		HtmlMakeLabel("Agreement missing", "ohne_rahmen error", "", 1);		// Label anzeigen
	else
		HtmlLeerTd(1, "ohne_rahmen");								// Leeres Feld anzeigen
	HtmlTrClose();													// TR Schliessen


//---
//- Hauptrahmen schliessen
//---
	echo "</TABLE></TD>\n";											// Table schliessen
	HtmlTrClose();													// TR Schliessen

} // RegistOut()


//---------------------------------------------------------------------------
//- Name		: 	OwnHtmlBody												-
//- Descript	:	HTML Body erzeugen										-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//- 				(string) $sTitle		- HTML Seitentitel				-
//-					(bool) 	 $sMode			- Bearbeitungsmodus				-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(string) $sHelpFile		- Hilfetext Dateiname			-
//-					(string) $sMsg			- Message (optional)			-
//-     	        (string) $sBodyFunction - Funktion, mit BODY aufgerufen	-
//-					(string) $nWert			- Wert fuer JS Funktion			-
//- Ret-Values	:	keine (void)											-
//- created		:	30.01.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile = "", $sMsg = "", $sBodyFunction = "", $sWert = "", $sMenu = "", $sPosition = "", $sAddWert = "", $sBodyJSFileName = "", $nTableWidth = 0, $aTmpArg = [])
{
	global $bMrqHelp;
	global $bPmscHelp;
	global $bSmHelp;
	$nDefIdx = 1;

	$aConf = GetConfig();
	$sBgColor  = $aConf['BgColor'];
	$sBgColor2 = $aConf['BgColor2'];

	if (strlen((string) $sBgColor) < 7)
		$sBgColor = "#FFFFFF";

	if ($sBgColor2 != "")
		echo "<body style='background:linear-gradient(". $sBgColor .", ". $sBgColor2 .") no-repeat; background-size: 100% auto; min-height: 100%;'>\n";
	else
		echo "<body style='background-color:". $sBgColor .";'>\n";

	echo "<form id='reg' name='reg' method='post' action='". $sOriginalFile ."'>\n";

	$sTableWidth = $nTableWidth > 0 ? "style='width:". $nTableWidth ."%'" : $sTableWidth = "";
	echo "<TABLE class='ohne_rahmen' align='center' ". $sTableWidth .">\n";
} // OwnHtmlBody()


//---------------------------------------------------------------------------
//- Name		:	OwnHtmlHeader												-
//- Descript	:	HTML Header erzeugen									-
//- Args		:	(string) $sName			- Name der HTML Page/Funktion.. -
//-					(string) $sOriginalFile	- Base Filename					-
//-					(string) $sTitle		- HTML Seitentitel				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(string) $sFunction		- JavaScriptFunktion			-
//-					(string) $sJSFile		- Java Script File				-
//-					(string) $sJSFile2		- Java Script File 2			-
//- Ret-Values	:	keine (void)											-
//- created		:	30.01.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function OwnHtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sFunction = "", $sJSFile = "", $sJSFile2 = "", $sJSFile3 = "", $bMo = false)
{
	echo "<!DOCTYPE html PUBLIC '-//W3C//DTD HTML 4.01 Transitional//EN' 'http://www.w3.org/TR/html4/loose.dtd'>";
	echo "\n<HTML>\n";
	echo "<HEAD>\n";

	echo "<TITLE> ". $sTitle ."</title>\n";
	echo "<META http-equiv='X-UA-Compatible' content='IE=8' />\n";
	echo "<META http-equiv=Content-Type content=\"text/html; charset=iso-8859-1\">\n";
	echo "<META name='author' content='C@mper' />\n";
	echo "<META name='robots' content='noindex' />\n";
	echo "<link rel=\"stylesheet\" type=\"text/css\" href=\"css/lus.css\">\n";
	echo "<link rel=\"SHORTCUT ICON\" href=\"images/MRQ.ico\">\n";

	echo "<script type=text/javascript>\n";
	echo "<!--\n";
	echo "
			". $sFunction ."
		 ";
	echo "-->\n";
	echo "</script>\n";

	echo "	</HEAD>\n";
} // OwnHtmlHeader()


//---------------------------------------------------------------------------
//- Name		:	SaveRegistration										-
//- Descript	:	Speichern von Registrierungsdaten						-
//- Args		:	(array)  $aPostData		- Post Daten					-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	30.01.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SaveRegistration($aPostData)
{
	global $bSqlExecAUS;
	$sMsg	= "";

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
		DebugArray($aPostData, "PostData");
	}

	isset($aPostData['Acc']) ? $nAccept = 1 : $nAccept = 0;
	if ($nAccept == 0)
	{
		$sMsg = "Agreement missing";
		return $sMsg;
	}

	$sCompanyName	= SecureInput($aPostData['CompanyName']);
	$sZipCode		= SecureInput($aPostData['ZipCode']);
	$sTown			= SecureInput($aPostData['Town']);
	$sStreet		= SecureInput($aPostData['Street']);
	$sNumber		= SecureInput($aPostData['Number']);
	$sCountry		= SecureInput($aPostData['Country']);
	$sContactPerson	= SecureInput($aPostData['ContactPerson']);
	$sPhone			= SecureInput($aPostData['Phone']);
	$sMobile		= SecureInput($aPostData['Mobile']);
	$seMail			= SecureInput($aPostData['eMail']);
	$sOperations	= SecureInput($aPostData['Operations']);

	$sSql = "	INSERT INTO Regist
						(
							CompanyName
							, ZipCode
							, Town
							, Street
							, Number
							, Country
							, ContactPerson
							, Phone
							, Mobile
							, eMail
							, Operations
							, Datum
						)
						VALUES
						(
							'". $sCompanyName ."'
							, '". $sZipCode ."'
							, '". $sTown ."'
							, '". $sStreet ."'
							, '". $sNumber ."'
							, '". $sCountry ."'
							, '". $sContactPerson ."'
							, '". $sPhone ."'
							, '". $sMobile ."'
							, '". $seMail ."'
							, '". $sOperations ."'
							, CURRENT_TIMESTAMP
						)
			;";

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("Regist: sSql", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg .= "Regist: Problems occurred when saving<br>";
		}
	}
	else
		ProtocN("Regist: sSql", $sSql, false, __FUNCTION__, __LINE__, "");

	return $sMsg;
} // SaveRegistration()


?>
