<?php
//---------------------------------------------------------------------------
//- Name	:	LoadHelpFile.php											-
//- Descript:	Helpfile (PDF) laden										-
//- created	:	13.12.2012 - B. Fischer										-
//- change	:	 2.10.2013 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				20.10.2014 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-																			-
//-				 5.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//define("DEBUG_AUTHORISIERUNG" , 1);								// Auth Debug 

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');										// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
global $sBgColor;
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$sRoleID		= GetUserRoleByUserId($_SESSION['UID']);			// Client Role
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "LoadHelpFile";									// Name HTML Funktion
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET['mode'];									// Modus uebernehmen
$nDsnr			= $_GET['key'];										// Datensatznummer
$sTitle			= "LoadHelpFile";									// Fenstertitel
$sMsg			= "";												// Fehlernachrichten


//---
//- BerechtigungsID ermitteln
//---


//---
//- HTML Ueberparameter auswerten
//---
switch ($sRoleID)
{
	case CLIENT_REEDER:
	case CLIENT_BROKER:
		$sHelpFile = "S_SoBrHelp";									// Hilfedatei SHIP_OWNER / BROKER
		break;

	case CLIENT_PMSC:
		$sHelpFile = "P_PmscHelp";									// Hilfedatei PMSC
		break;

	default:
		$sHelpFile = "M_MrqHelp";									// Hilfedatei MRQ
		break;
} // switch

//ProtocN("LoadHelpFile: sHelpFile", $sHelpFile, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- JavaScript
//---
$sJs =  "

			function LoadPdfHelpFile()
			{
				window.open('help/". $sHelpFile .".pdf');
 				document.data.action='Menu.php';
 				document.data.submit();
			} // LoadPdfHelpFile()

		";


//---
//- HTML Header Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);								// HTML Header aufbauen (lib)
OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sOriginalFile, $sMode, $sHelpFile, $sMsg, "<body onLoad='LoadPdfHelpFile()'>\n");


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);							// HTML Bodyende (lib)
HtmlFoot($sName);								// HTML Seitenende (lib)



//---
//- Funktionen --------------------------------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	OwnHtmlBody												-
//- Descript	:	HTML Body erzeugen										-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- BerechtigungsID				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//- 				(string) $sTitle		- HTML Seitentitel				-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(string) $sHelpFile		- Hilfetext Dateiname			-
//-					(string) $sMsg			- Message (optional)			-
//-             	(string) $sBodyFunction - Funktion, mit BODY aufgerufen	-
//-					(string) $nWert			- Wert fuer JS Funktion			-
//- Ret-Values	:	keine (void)											-
//- created		:	13.12.2012 - B. Fischer									-
//- change		:	 2.10.2013 - B. Fischer									-
//-						- Separate Helpfiles je Role 						-
//-					20.10.2014 - B. Fischer									-
//-						- $bMrqHelp, $bPmscHelp, $bSmHelp zugefuegt			-
//---------------------------------------------------------------------------

function OwnHtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sOriginalFile, $sMode, $sHelpFile = "", $sMsg = "", $sBodyFunction = "", $sWert = "", $sMenu = "")
{
	global $sBgColor;
	global $sBgColor2;
	global $bMrqHelp;
	global $bPmscHelp;
	global $bSmHelp;
	$nDefIdx = 1;

	$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);			// Userdaten in Array ablegen
	//DebugArray($aUserData, "aUserData");							// Debug Ausgabe
	$sRoleID	= $aUserData[$nDefIdx]['role'];						// Role ID merken

	if ($sBodyFunction == "")
	{
		if ($sBgColor2 != "")
			echo "<body style='background:linear-gradient(". $sBgColor .", ". $sBgColor2 .") no-repeat; background-size: 100% auto; min-height: 100%;'>\n";
		else
			echo "<body style='background-color:". $sBgColor .";'>\n";
	} 
	else 
	{
		if ($sBgColor2 != "")
			$sTempFunction = "<body style='background:linear-gradient(". $sBgColor .", ". $sBgColor2 .") no-repeat; background-size: 100% auto; min-height: 100%;'  ". $sBodyFunction .">\n";
		else
			$sTempFunction = "<body style='background-color:". $sBgColor .";' ". $sBodyFunction .">\n";
		
		echo $sTempFunction;
	}
	
	echo "		<form id='data' name='data' method=post action=". $sOriginalFile .">\n";

	switch ($sName)
	{
		default:
			echo "<table class=ohne_rahmen>\n";
			break;
	} // switch

	echo "	<tr>\n";
	echo "		<td class=ohne_rahmen>&nbsp;\n";
	
	switch ($sName)
	{
		default:
			echo "			<input class='mainbutton_text' type=button value=Back onclick=\"location.href='Menu.php'\">\n";
			break;
	} // switch

	if ($sHelpFile != "")
	{
		switch ($sRoleID)											// Role ID auswerten
		{
			case CLIENT_REEDER:										// Reeder
			case CLIENT_BROKER:										// Broker
				$sHelpFileName = $bSmHelp == true ? "S_".$sHelpFile : "";
				break;

			case CLIENT_PMSC:										// PMSC
				$sHelpFileName = $bPmscHelp == true ? "P_".$sHelpFile : "";
				break;

			default:												// MRQ
				$sHelpFileName = $bMrqHelp == true ? "M_".$sHelpFile : "";
				break;
		} // switch

		if ($sHelpFileName != "")
			echo "&nbsp;<input type='button' value='Help' class='menu_help' onclick=\"window.open('help/". $sHelpFileName .".pdf');\">\n";
	}

	echo "		</td>\n";
	echo "	</tr>\n";

	if (!empty($sTitle) && $sTitle != "Menu")
	{
		echo "	<tr>\n";
		echo "		<td class=ohne_rahmen height=40 valign=bottom>\n";
		echo "			<span class='title text_schatten' id=title>&nbsp;&nbsp;". $sTitle ."</span>\n";
		echo "		</td>\n";
		echo "	</tr>\n";
	}

	if ($sMsg != "")
	{
		echo "	<tr>\n";
		echo "		<td class=ohne_rahmen height=40px valign=bottom>\n";
		echo "			<span class=error id=error> ". $sMsg ." </span>\n";
		echo "		</td>\n";
		echo "	</tr>\n";
	}
	
	echo "	<TR>\n";
	echo "		<TD>\n";
} // OwnHtmlBody()


?>