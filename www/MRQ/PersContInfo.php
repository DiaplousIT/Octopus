<?php
//---------------------------------------------------------------------------
//- Name	:	PersContInfo.php											-
//- Descript:	Personal Contact Info										-
//- created	:	16.11.2017 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
PersContInfoOut();
ShowPersContPics();
ShowPersContDetails();
*/


require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');									// Lib Funktionen

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)


// ShowGET();
// ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$sName				= "PersContInfo";								// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "PersContInfo";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$sDsId				= $_GET['key'];									// Datensatznummer
$sTitle				= "OCTOPUS Help Desk";							// Fenstertitel
$nDefIdx			= 1;											// Default Index
$nPmscId			= 0;											// Default Pmsc Id
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$sChMode			= "";
$aTmpArg 			= [];										// Body Args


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
	$nPmscId = $aUserData[$nDefIdx]['fk_company'];


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['r']) 		&& $_GET['r']		!= "" ? $sRoleID		= $_GET['r'] 		: "";


//---
//- JavaScript
//---
$sJs =  "

		function perform(mode, key)
			{
				switch (mode) 
				{
					case 'close':
						window.close();
						break;
				} // switch
			} // perform()

		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $sDsId, "", "", "", $sBodyJSFileName, 95, $aTmpArg, 3);


PersContInfoOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sRoleID, $sMode, $aTmpArg);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	PersContInfoOut											-
//- Descript	:	Auflisten der Weapons									-
//- Args		:	(array)	 $aBerechtigung			- Berechtigungsarray	-
//-					(int)	 $nBerID				- Berechtigungs ID		-
//-					(int) 	 $nMenuID				- Menue ID				-
//-					(string) $sName					- Name dieses Progs.	-
//-					(string) $sOriginalFile			- Dieses php file		-
//-					(string) $sRoleID				- Role ID				-
//-					(string) $sMode					- Modus					-
//-					(array)	 $aTmpArg				- Temp Arguments		-
//- Ret-Values	:	keine (void)											-
//- created		:	16.11.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function PersContInfoOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sRoleID, $sMode, $aTmpArg)
{
	$aPersContact	= [];										// Leeres Array


//---
//- Contact Daten Array
//---
	$aPersContact[0]['Pic'] 	= "tsetsos.jpg";
	$aPersContact[0]['Name']	= "Konstantinos Tsetsos";
	$aPersContact[0]['Titel']	= "General Enquiries + Vetting";
	$aPersContact[0]['Phone']	= "Phone: +49 (0) 151 113 484 77";
	$aPersContact[0]['eMail']	= "E-mail: <a class='footermaillink' href='mailto:support@mrquality.de'> support@mrquality.de </a>";
	$aPersContact[0]['Info1']	= "";	//(answer within 24 h)";
	$aPersContact[0]['Info2']	= "";

	$aPersContact[1]['Pic'] 	= "fakie.jpg";
	$aPersContact[1]['Name']	= "Youssef Fakie";
	$aPersContact[1]['Titel']	= "General Enquiries + Bookkeeping";
	$aPersContact[1]['Phone']	= "Phone: +49 (0) 151 571 674 51";
	$aPersContact[1]['eMail']	= "E-mail: <a class='footermaillink' href='mailto:support@mrquality.de'> support@mrquality.de </a>";
	$aPersContact[1]['Info1']	= "";	//(answer within 24 h)";
	$aPersContact[1]['Info2']	= "";


//---
//- Bilder + Info anzeigen
//---
	ShowPersContPics($aPersContact);								// Contact Bilder anzeigen
} // PersContInfoOut()


//---------------------------------------------------------------------------
//- Name		:	ShowPersContPics										-
//- Descript	:	Bilder anzeigen											-
//- Args		:	(array)	 $aPersContact			- Pers Contact Daten	-
//- Ret-Values	:	keine (void)											-
//- created		:	16.11.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ShowPersContPics($aPersContact)
{
	$aPersDetails	= [];										// Leeres Array
	$nDefIdx		= 1;											// Default Index
	$sPath			= "images/";									// Pfad mit Bildern
	$nWidth  		= 200;											// Bild Breite
	$nHeight		= 200;											// Bild Hoehe

	HtmlTrOpen();													// TR oeffnen
	foreach ($aPersContact AS $nPicKey => $aPersContactEntryPic)	// Ueber alle Bilder
	{
		if ($nPicKey % 3 == 0)										// jede 3te Zeile - Zeilenvorschub
		{
			HtmlTrClose();											// TR schliessen
			ShowPersContDetails($aPersDetails);						// Details anzeigen
			HtmlTrOpen();											// TR oeffnen
			HTMLSpaceline("or", 3, 0, 10);							// Abstand
		}

		$aPersDetails[$nPicKey] = $aPersContact[$nPicKey];			// Array Daten uebernehmen
		$sPicFile = ($aPersContactEntryPic['Pic'] != "") ? $sPath.$aPersContactEntryPic['Pic'] : "images/spacer.gif";
		$sPic = "<img alt='' src='". $sPicFile ."' width='". $nWidth ."' height='". $nHeight ."' border='1'>";
		HtmlMakeLabel($sPic, "ohne_rahmen text_bold", "width='80%';", 1, false);
	} // foreach
	HtmlTrClose();													// TR schliessen

	if ((is_countable($aPersDetails) ? count($aPersDetails) : 0) > 0)									// Noch Details anzuzeigen ?
		ShowPersContDetails($aPersDetails);							// Details anzeigen
} // ShowPersContPics()


//---------------------------------------------------------------------------
//- Name		:	ShowPersContDetails										-
//- Descript	:	Info Details anzeigen									-
//- Args		:	(array)	 $aPersDetails	- Pers Contact Details (Adr)	-
//- Ret-Values	:	keine (void)											-
//- created		:	16.11.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ShowPersContDetails(&$aPersDetails)
{
//---
//-	Name
//---
	foreach ($aPersDetails AS $nDetailsKey => $aPersDetailsEntry)
	{
		HtmlMakeLabel($aPersDetailsEntry['Name'], "ohne_rahmen text_bold", "width='80%';", 1, false, "align='center';");
	} // foreach


//---
//-	Titel
//---
	HtmlTrClose();													// TR schliessen
	HtmlTrOpen();													// TR oeffnen
	foreach ($aPersDetails AS $nDetailsKey => $aPersDetailsEntry)
	{
		HtmlMakeLabel($aPersDetailsEntry['Titel'], "ohne_rahmen text_bold", "width='80%';", 1, false, "align='center';");
	} // foreach


//---
//-	Telefonnummer
//---
	HtmlTrClose();													// TR schliessen
	HtmlTrOpen();													// TR oeffnen
	foreach ($aPersDetails AS $nDetailsKey => $aPersDetailsEntry)
	{
		HtmlMakeLabel($aPersDetailsEntry['Phone'], "ohne_rahmen text_bold", "width='80%';", 1, false, "align='center';");
	} // foreach


//---
//-	eMail
//---
	HtmlTrClose();													// TR schliessen
	HtmlTrOpen();													// TR oeffnen
	foreach ($aPersDetails AS $nDetailsKey => $aPersDetailsEntry)
	{
		HtmlMakeLabel($aPersDetailsEntry['eMail'], "ohne_rahmen text_bold", "width='80%';", 1, false, "align='center';");
	} // foreach


//---
//-	Info1
//---
	HtmlTrClose();													// TR schliessen
	HtmlTrOpen();													// TR oeffnen
	foreach ($aPersDetails AS $nDetailsKey => $aPersDetailsEntry)
	{
		HtmlMakeLabel($aPersDetailsEntry['Info1'], "ohne_rahmen text_bold", "width='80%';", 1, false, "align='center';");
	} // foreach


//---
//-	Info2
//---
	HtmlTrClose();													// TR schliessen
	HtmlTrOpen();													// TR oeffnen
	foreach ($aPersDetails AS $nDetailsKey => $aPersDetailsEntry)
	{
		HtmlMakeLabel($aPersDetailsEntry['Info2'], "ohne_rahmen text_bold", "width='80%';", 1, false, "align='center';");
	} // foreach

	$aPersDetails	= [];										// Array loeschen
} // ShowPersContDetails()

?>
