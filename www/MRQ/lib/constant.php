<?php

//---------------------------------------------------------------------------
//- Name	: 	constant.php												-
//- Descript:	Konstanten und Variablen, die fuer das gesammte Programm	-
//-				benoetigt werden. (Global)									-
//-				Ebenso die Datenbankverbindungsfunktion + SessionCheck		-
//-				da dieses File in jedes php File eingebunden wird			-
//-																			-
//- Notes	:	Dieses File enthaelt u.a. auch die Versionsnummer			-
//-				Eine Aenderung der Versionsnummer wird hier in der change	-
//-				History nicht als Aenderung dieser Datei vermerkt.			-
//-																			-
//- created	:	31.10.2012 - B. Fischer										-
//- change	:	22.05.2013 - B. Fischer										-
//-					- global $bActivateTestEmail + $sTestEmailAddress neu	-
//-				 8.07.2013 - B. Fischer										-
//-					- Contract Typen aus Contract hierher verschoben		-
//-				16.07.2013 - B. Fischer										-
//-					- global $bSendMail neu zugefuegt						-
//-				18.07.2013 - B. Fischer										-
//-					- CheckTmpSession()		eingebunden						-
//-				22.07.2013 - B. Fischer										-
//-					- define MY_URL zugefuegt								-
//-				 7.08.2013 - B. Fischer										-
//-					- global $sPrgLabel, $sMailIntern1, $sMailIntern2 + 	-
//-						$sMailAdmin neu zugefuegt							-
//-				14.08.2013 - B. Fischer										-
//-					- UMSTELLUNG VON base.php -> constant.php (diese File)	-
//-				15.08.2013 - B. Fischer										-
//-					- global $nMaxDiffMin zugefuegt							-
//-				25.10.2013 - B. Fischer										-
//-					- $nMaxDiffMin auskommentiert							-
//-				25.11.2013 - B. Fischer										-
//-					- globales Array $aUseContract zugefuegt				-
//-				31.03.2014 - B. Fischer										-
//-					- Define WITHDRAWN_CONTRACTS + DECLINED_CONTRACTS zugef.-
//-				20.10.2014 - B. Fischer										-
//-					- $bMrqHelp, $bPmscHelp, $bSmHelp zugefuegt				-
//-				13.11.2014 - B. Fischer										-
//-					- $nStatusReportRefresh zugefuegt						-
//-				20.11.2014 - B. Fischer										-
//-					- $sMailOperations zugefuegt							-
//-																			-
//-				15.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				 9.02.2015 - B. Fischer										-
//-					- TMP_CONTRACTS zugefuegt								-
//-				18.02.2015 - B. Fischer										-
//-					- BgColor2 zugefuegt									-
//-				23.02.2015 - B. Fischer										-
//-					- $sMainMenuButtonBg, $sMainMenuButtonFont +			-
//-							$sMainMenuButtonFontWeight zugefuegt			-
//-				10.08.2015 - B. Fischer										-
//-					- $sMailBookkeeping zugefuegt							-
//-				23.11.2017 - B. Fischer										-
//-					- $aAltGuardconBox3 zugefuegt							-
//-				27.06.2019 - B. Fischer										-
//-					- define WESTAFRICA + INDIANOCEAN zugefuegt				-
//-				11.11.2019 - B. Fischer										-
//-					- $sMailPcaspCheck zugefuegt							-
//---------------------------------------------------------------------------

// error_reporting(E_ALL ^ E_NOTICE ^ E_DEPRECATED);
// ini_set('display_errors', 1);

require_once ('lib/cl_db_mysqli.php');
require_once ('lib/cl_dbi.php');
require_once ('tools.php');


//---
//- Version
//---
define('VERSION', 		 '2.9-33');
 

//---
//- Konstanten
//---
define('SALTPW',		 12014);
define('UNDERCONSTRUCT', 	' under construction');
define('DEBUG_LOGFILE',  	'');				// test.log  LOGFILENAME EINTRAGEN, WENN BENOETIGT .. LEER DEAKTIVIERT LOGFILE

if  (file_exists("mrq_live.par"))
	define('MY_URL',		 'https://octopus.mrquality.de/MRQ/login.php');
elseif  (file_exists("mrq_demo.par"))
	define('MY_URL',		 'https://octopus.mrquality.de/MRQ_Demo/login.php');
elseif  (file_exists("mrq_play.par"))
	define('MY_URL',		 'https://octopus.mrquality.de/MRQ_Play/login.php');
elseif  (file_exists("lx_live.par"))
	define('MY_URL',		 'http://10.1.0.50/MRQ/login.php');
elseif  (file_exists("lx_demo.par"))
	define('MY_URL',		 'http://10.1.0.50/MRQ_Demo/login.php');
elseif  (file_exists("lx_play.par"))
	define('MY_URL',		 'http://10.1.0.50/MRQ_Play/login.php');
elseif  (file_exists("lx_test.par"))
	define('MY_URL',		 'https://10.0.0.124/MRQ/login.php');
elseif  (file_exists("mrq_local.par"))
	define('MY_URL',		 'localhost/MRQ/login.php');
else
	define('MY_URL',		 'https://82.198.218.204/MRQ/login.php');


//---
//- Client roles
//---
define('CLIENT_MRQ',		'');									// MRQ
define('CLIENT_REEDER', 	'A');									// ship manager
define('CLIENT_BROKER', 	'B');									// Makler
define('CLIENT_PMSC', 		'C');									// PMSC
define('CLIENT_LOGISTIC', 	'D');									// Logistik


//---
//- Contract Typen
//---
define('NEW_VOYAGE', 			  1);
define('VIEW_NEW_VOYAGE',		  2);	// unbenutzt
define('CONTRACTED_VOYAGES',	  3);
define('CONCLUDED_CONTRACTS',	  4);
define('PROPOSED_CONTRACTS',	  3);
define('ACCEPTED_CONTRACTS',	  6);
define('COMPLETED_CONTRACTS',	  7);
define('WITHDRAWN_CONTRACTS',	  8);
define('DECLINED_CONTRACTS',	  9);
define('TMP_CONTRACTS',			 10);
define('WITHOUT_PMSC_CONTRACTS', 11);


//---
//- Div
//---
define('MENU_SPALTEN',	4);
define('FILEKAT_TERMS',	1);											// Kennziffer Filekategorie Terms
define('APL_DEBUG', false);
define('WESTAFRICA',	1);											// Region West Afrika
define('INDIANOCEAN', 	2);											// Region Indian Ocean


$database	= "";
$connection = "";
$nDb2 = "";
$sDbConnection2 = "";


//---
//- Programm Konfiguration einlesen und Globale Variablen setzen
//---
$aConf = GetConfig();
$nStatusReportRefresh		=	$aConf['StatusReportRefresh'];		// 30;
$nPostCurrency				=	$aConf['PostCommaCurrency'];		// 2; 
$nPostQuantity				= 	$aConf['PostCommaQuantity'];		// 3;
$nReminderDays				= 	$aConf['ReminderDays'];				// 15;
$sBgColor					=	$aConf['BgColor'];					// Programm Hintergrundfarbe
$sBgColor2					=	$aConf['BgColor2'];					// Programm Hintergrundfarbe Verlauf nach
$sPrgHeadline				=	$aConf['ProgramHeadline'];			// Programm Ueberschrift
$sHeadlineColor				=	$aConf['HeadlineColor'];			// Programm Ueberschrift Farbe
$sMainMenuButtonBg			=	$aConf['MainMenuButtonBg'];			// Main Menu Button BG Color
$sMainMenuButtonFont		=	$aConf['MainMenuButtonFont'];		// Main Menu Button Schriftart
$sMainMenuButtonFontWeight	=	$aConf['MainMenuButtonFontWeight']; // Main Menu Button Font Weight
$bSendMail					= 	$aConf['SendMail'];					// Mail versand aktivieren
$bActivateTestEmail			= 	$aConf['ActivateTestEmail'];		// Test Email Adresse aktivieren
$sPrgLabel					= 	$aConf['PrgLabel'];					// Programm Label
$sMailIntern1				= 	$aConf['MailIntern1'];				// Mail Intern 1
$sMailIntern2				= 	$aConf['MailIntern2'];				// Mail Intern 2
$sMailOperations			= 	$aConf['MailOperations'];			// Mail Operations
$sMailBookkeeping			=	$aConf['MailBookkeeping'];			// Mail Buchhaltung
$sMailAdmin					= 	$aConf['MailAdmin'];				// Mail Admin
$sMailPcaspCheck			=	$aConf['MailPcaspCheck'];			// Mail PCASP Check
$sTestEmailAddress			= 	$aConf['TestEmailAddress'];			// Test Email Adresse
$bTestLabel					= 	$aConf['TestLabel'];				// Test Label aktivieren
$bBetaRelease				= 	$aConf['BetaRelease'];				// BetaRelease aktivieren
$bMrqHelp 					= 	$aConf['Mrq_Help_Button'];			// MRQ Help Button anzeigen
$bPmscHelp					= 	$aConf['Pmsc_Help_Button'];			// PMSC Help Button anzeigen
$bSmHelp  					= 	$aConf['Sm_Help_Button'];			// SM Help Button anzeigen
$bXMasVersion				= 	$aConf['XMasVersion'];				// XMasVersion anzeigen
$bWerbung					=  	$aConf['Advertising'];				// Werbung anzeigen
$bLayoutTest				=  	$aConf['LayoutTest'];				// Layouttest


//---
//- TimeSheet Types
//---
$aTsType 	  = ['', 'No charge', 'Stand by', 'On board'];
$aUseContract = ['', 'MRQ', 'Ship Manager', 'PMSC'];


//---
// Charterer / Box 3 Alt. Guardcon
//---
$aAltGuardconBox3 = ['Charterer' => 0, 'client_vessels' => 1, 'Box3' => 2];


//---
//-	Kategorien Array  (Nicht in DB, weil unterschiedliche Behandlung der ID/Kategorien benoetigt werden)
//---
define('HTML_TXT_NEWS',		1);										// News
define('HTML_TXT_XYZ',		2);										// unbenutzt
define('HTML_TXT_FRIENDS',	3);										// unbenutzt

$aHtmlKategorien	= [];
$aHtmlKategorien[HTML_TXT_NEWS]['ID'] = 1;
$aHtmlKategorien[HTML_TXT_NEWS]['Kategorie'] = 'News';
$aHtmlKategorien[HTML_TXT_NEWS]['Aktiv'] = '1';


if (!defined('CONSOLANWENDUNG'))
{
	if (isset($_SESSION['TmpShow']) && $_SESSION['TmpShow'] == 1)
		$position = CheckTmpSession();

	$position = CheckSession();
}



?>