<?php

//---------------------------------------------------------------------------
//- Name	:	Reports.php													-
//- Descript:	Report Daemon		 										-
//-																			-
//-	Info	:	Aufruf mit 	php Reports.php -tg 10 -Visa -OneFile			-
//-				= Report 10 Tage in Vorraus ohne Pruefung von Visa + Ausgabe-
//-					in eine Datei											-
//-																			-
//- created	:	 9.10.2015 - B. Fischer										-
//- change	:	 4.11.2015 - B. Fischer										-
//-					- $aPar['Old']	zugefuegt								-
//-					- ShowHelp()							geaendert		-
//-					- CheckExpirationDate()					geaendert		-
//-				26.04.2017 - B. Fischer										-
//-					- AnalyzeResult()						geaendert		-
//-					- $aPar['SetExpired'] zugefuegt							-
//-					- ShowHelp()							geaendert		-
//-					- CheckExpirationDate()					geaendert		-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ReportsOut();
AnalyzeResult();
CheckExpirationDate();
GetMyPmsc();
GetMyPcaspStammdaten();
GetMyPcaspSmb();
GetMyPcaspVaccination();
GetMyPcaspVisa();
RemoveBlank();
ShowHelp();
*/

define("CONSOLANWENDUNG",  "1");
define("EXPIRED",			1);
define("NOT_EXPIRED",		0);

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen
require_once ('lib/ReportPdfFunctions.php');						// Lib Funktionen fuer Invoice
require_once ('lib/fpdf/fpdf.php');									// Lib FPDF
require_once ('lib/fpdi/fpdi.php');									// Lib PPDI
require_once ('lib/cl_PrintDivPdf.php');							// Klasse PDF fuer Details
require_once ('lib/email.php');										// Lib Funktionen

//---
//- Variablen belegen
//--
error_reporting(0);

$sVersion	= "V. 1.0-1";											// Versionsnummer
$bLocal 	= false;												// localer Modus
$bDebug 	= false;												// Debug Modus
$nDebLevel	= 0;													// Debug Level

$aPar		= [];												// Parameter Array
$aPar['WithoutNegativ']	= false;									// Negative PCASP rausfiltern
$aPar['CheckDays']		= 0;										// Check mit Tagen in Zukunft
$aPar['Smb'] 			= true;										// Check mit Seamans Book
$aPar['Vaccination']	= true;										// Check mit Vaccination
$aPar['Visa']			= true;										// Check mit Visa
$aPar['FlagstateReq']	= true;										// Check mit Flagstate Requirements
$aPar['OneFile']		= false;									// Report in eine Datei je PMSC
$aPar['Mail']			= false;									// Mail Versandt der Report Dateien
$aPar['Old']			= false;									// Valid ab heute
$aPar['SetExpired']		= false;									// Set Expired in DB


//---
//- Aufrufargumente auswerten
//---
if (defined('CONSOLANWENDUNG'))
{
	foreach ($argv AS $nKey => $arg) 
	{
		if (strtolower($arg) == '-d')								// Debugmodus gewuenscht
		{
			$nDebLevel	= is_numeric($argv[$nKey + 1]) ? $argv[$nKey + 1] : 0;	// Debuglevel uebernehmen
			$bDebug 	= is_numeric($argv[$nKey + 1]) ? true : false;			// Debugmodus aktivieren
		}


		if (strtolower($arg) == '-n')								// Negative ausblenden
		{
			$aPar['WithoutNegativ']	= true;							// Flag setzen
		}

		if (strtolower($arg) == '-tg')								// Auswertungstage gewuenscht
		{
			$aPar['CheckDays']	= is_numeric($argv[$nKey + 1]) ? $argv[$nKey + 1] : 0;	// Tage uebernehmen
		}

		if (strtolower($arg) == '-se')								// Set Expired in DB
		{
			$aPar['SetExpired']	= true;								// Set automaticaly Expired ON
		}

		if (strtolower($arg) == '-old')								// Auch alte Eintraege (normal = ab heute)
		{
			$aPar['Old'] = true;									// Flag setzen
		}

		if (strtolower($arg) == '-onefile')							// Report in eine Datei
		{
			$aPar['OneFile'] = true;								// Alle Daten in eine Datei
		}

		if (strtolower($arg) == '-mail')							// Mail Versand der Report Dateien
		{
			$aPar['Mail'] = true;									// Mail Versand aktivieren
		}

		if (strtolower($arg) == '-smb')								// Seamansbook
		{
			$aPar['Smb'] = false;									// Seamansbook von Pruefung auschliessen
		}

		if (strtolower($arg) == '-visa')							// Visa
		{
			$aPar['Visa'] = false;									// Visa von Pruefung auschliessen
		}

		if (strtolower($arg) == '-vaccination')						// Vaccination
		{
			$aPar['Vaccination'] = false;							// Vaccination von Pruefung auschliessen
		}

		if (strtolower($arg) == '-flagstatereq')					// FlagstateReq
		{
			$aPar['FlagstateReq'] = false;							// FlagstateReq von Pruefung auschliessen
		}

		if (strtolower($arg) == '-help')							// Hilfe angefordert 
		{
			ShowHelp($sVersion);									// Hilfe mit Version anzeigen
			exit();
		}
	} // foreach
}


ReportsOut($aPar);




//---
//- Funktionen --------------------------------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		:	ReportsOut												-
//- Descript	:	Ermitteln der Daten und Auswerten fuer Report			-
//- Args		:	(array)	$aPar			- Parameter Array (Filter)		-
//- Ret-Values	:	keine (void)											-
//- created		:	 9.10.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ReportsOut($aPar)
{
	$aPcaspSmb = null;
    $aPcaspVaccination = null;
    $aPcaspVisa = null;
    $aFlagReq = null;
    global $bDebug;
	global $nDebLevel;

	$aPmsc = GetMyPmsc();
	$bDebug == true && $nDebLevel > 7 ? DebugArray($aPmsc, "Reports - ". __FUNCTION__ ." - ". __LINE__ ." - aPmsc", "test.log") : "";	// Debuginfo

	$aPcaspStammdaten = GetMyPcaspStammdaten($aPar['WithoutNegativ']);
	$bDebug == true && $nDebLevel > 7 ? DebugArray($aPcaspStammdaten, "Reports - ". __FUNCTION__ ." - ". __LINE__ ." - aPcaspStammdaten", "test.log") : "";	// Debuginfo

	if ($aPar['Smb'] == true)											// Check mit Seamansbook
	{
		$aPcaspSmb = GetMyPcaspSmb();
		$bDebug == true && $nDebLevel > 7 ? DebugArray($aPcaspSmb, "Reports - ". __FUNCTION__ ." - ". __LINE__ ." - aPcaspSmb", "test.log") : "";	// Debuginfo
	}

	if ($aPar['Vaccination'] == true)									// Check mit Vaccination
	{
		$aPcaspVaccination = GetMyPcaspVaccination();
		$bDebug == true && $nDebLevel > 7 ? DebugArray($aPcaspVaccination, "Reports - ". __FUNCTION__ ." - ". __LINE__ ." -aPcaspVaccination", "test.log") : "";	// Debuginfo
	}

	if ($aPar['Visa'] == true)											// Check mit Visa
	{
		$aPcaspVisa = GetMyPcaspVisa();
		$bDebug == true && $nDebLevel > 7 ? DebugArray($aPcaspVisa, "Reports - ". __FUNCTION__ ." - ". __LINE__ ." -aPcaspVisa", "test.log") : "";	// Debuginfo
	}

	if ($aPar['FlagstateReq'] == true)									// Check mit Flagstate Requirements
	{
		$aFlagReq = GetFlagstateReq();
		$bDebug == true && $nDebLevel > 7 ? DebugArray($aFlagReq, "Reports - ". __FUNCTION__ ." - ". __LINE__ ." - aFlagReq", "test.log") : "";	// Debuginfo
	}

	CheckExpirationDate($aPar, $aPmsc, $aPcaspStammdaten, $aPcaspSmb, $aPcaspVaccination, $aPcaspVisa, $aFlagReq);
} // ReportsOut()


//---------------------------------------------------------------------------
//- Name		:	AnalyzeResult											-
//- Descript	:	Auswerten / Erstellen der PDF							-
//- Args		:	(array)	$aPar			- Parameter						-
//-					(array)	$aCheckArray	- Ergebnisdaten					-
//- Ret-Values	:	keine (void)											-
//- created		:	 9.10.2015 - B. Fischer									-
//- change		:	29.10.2015 - B. Fischer									-
//-						- SendEmailAlert() eingebunden						-
//-					26.04.2017 - B. Fischer									-
//-						- $aPar mit an PrintReport() uebergeben				-
//---------------------------------------------------------------------------

function AnalyzeResult($aPar, $aCheckArray)
{
	$bTest 						= false;							// Testmodus
	$aAddArgs					= [];							// Argumentenarray anlegen
	$aAddArgs['Attachment']		= [];							// Attachment Array in Argumentenarray anlegen

	$sDefaultFileName	= '.pdf';									// PDF Extension
	$sPath 				= "Documents/Reports";						// Pfad
	$nPmscIdMerker = 0;

	if ($aPar['OneFile'] == true)										// Report in eine Datei schreiben
	{
		$sDefaultFileName	= "REPORT_".date('Ymd')."_Completely".$sDefaultFileName;		// Default Filenamen anlegen
		$sFilename			= GetRandFilename($sDefaultFileName);		// Filenamen erzeugen
		$sDestFile			= $sPath.'/'.$sFilename;					// Zielverzeichnis
		//ProtocN("Reports: sDestFile", $sDestFile, false, __FUNCTION__, __LINE__, "test.log");

		if ($bTest == true)
			t($aCheckArray);
		else
		{
			$pdf  = new PDF();											// Neues PDF Object
			PrintReport($pdf, $aCheckArray, $aPar, 0);					// PDF erzeugen
			$pdf->Output($sDestFile, "F");								// PDF File speichern
			$aAddArgs['Attachment'][] = $sDestFile;						// File -> Array
		}
	}
	else																// Fuer jeden PMSC eine Datei 
	{
		foreach ($aCheckArray AS $nCheckKey => $aCheckArrayEntry)
		{
			if (($nPmscIdMerker == 0) ||								// Erster Satz
				($nPmscIdMerker != $aCheckArrayEntry['PmscID']))		// Neue Pmsc ID
			{
				$nPmscIdMerker = $aCheckArrayEntry['PmscID'];			// Pmsc ID merken

				$sPmscName = RemoveBlank(RemoveSingleQuotation($aCheckArrayEntry['PmscName']));

				$sReportFileName	= "REPORT_".date('Ymd')."_".$sPmscName.$sDefaultFileName;		// Default Filenamen anlegen
				$sFilename			= GetRandFilename($sReportFileName);	// Filenamen erzeugen
				$sDestFile			= $sPath.'/'.$sFilename;				// Zielverzeichnis

				//ProtocN("Reports: sDestFile", $sDestFile, false, __FUNCTION__, __LINE__, "test.log");

				$pdf  = new PDF();											// Neues PDF Object
				if (PrintReport($pdf, $aCheckArray, $aPar, $nPmscIdMerker) == 1)	// PDF erzeugen
				{
					$pdf->Output($sDestFile, "F");							// PDF File speichern
					$aAddArgs['Attachment'][] = $sDestFile;					// File -> Array
				}
			}
		}
	}

	sleep(8); 															// 8 Sek. warten

	if ($aPar['Mail'] == true)											// Mail Versand der Report Files ?
	{
		SendEmailAlert(14, 0, "", "", __FUNCTION__, __LINE__, $aAddArgs); // 14 = Report 
	}
} // AnalyzeResult()


//---------------------------------------------------------------------------
//- Name		:	CheckExpirationDate										-
//- Descript	:	Auswerten der Daten und auf Ablauf pruefen				-
//- Args		:	(array)	 $aPar				- Parameter Array (Filter)	-
//-					(array)	 $aPmsc				- Array PMSC				-
//-					(array)	 $aPcaspStammdaten	- Array PCASP Stammdaten	-
//-					(array)	 $aPcaspSmb			- Array Seemansbookdaten	-
//-					(array)	 $aPcaspVaccination	- Array Vaccination Daten	-
//-					(array)	 $aPcaspVisa		- Array Visa Daten			-
//-					(array)	 $aFlagReq			- Array Flag Request Daten	-
//- Ret-Values	:	keine (void)											-
//- created		:	 9.10.2015 - B. Fischer									-
//- change		:	 4.11.2015 - B. Fischer									-
//-						- $nToday zugefuegt									-
//-						- $aPar['Old'] eingebunden							-
//-					26.04.2017 - B. Fischer									-
//-						- Military Discharge papers - ausfiltern/nicht pruefen-
//---------------------------------------------------------------------------

function CheckExpirationDate($aPar, $aPmsc, $aPcaspStammdaten, $aPcaspSmb, $aPcaspVaccination, $aPcaspVisa, $aFlagReq)
{
	global $bDebug;
	global $nDebLevel;
	$nDefIdx	 = 1;												// Default Index
	$nCheckDate	 = date('Ymd', mktime(0, 0, 0, date("m"), (date("d") + $aPar['CheckDays']), date("Y")));
	$nToday		 = $aPar['Old'] == false ? date('Ymd') : "20000101";	// heute setzen
	$aCheckArray = [];											// Ergebnis Array

	foreach ($aPmsc AS $nPmscKey => $aPmscEntry)
	{
		foreach ($aPcaspStammdaten AS $nPcaspStammdatenKey => $aPcaspStammdatenEntry)
		{
//---
//- Stammdaten auswerten
//---
			if ($aPmscEntry['PmscID'] == $aPcaspStammdatenEntry['PmscID'])
			{
				$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['PmscID'] 		= $aPmscEntry['PmscID'];
				$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['PmscName']		= $aPmscEntry['Name'];
				$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['PcaspID'] 		= $aPcaspStammdatenEntry['PcaspID'];
				$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['FamilyName'] 	= $aPcaspStammdatenEntry['FamilyName'];
				$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['GivenNames'] 	= $aPcaspStammdatenEntry['GivenNames'];
				$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Status'] 		= $aPcaspStammdatenEntry['Status'];
				$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Fail'] = 0;

				if (($nCheckDate >= $aPcaspStammdatenEntry['PassValidUntil']) &&
					($aPcaspStammdatenEntry['PassValidUntil'] != "") &&
					($aPcaspStammdatenEntry['PassValidUntil'] >= $nToday))
				{
					$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['PassValidUntil'] = EXPIRED;
					$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['PassNr'] = $aPcaspStammdatenEntry['PassportNumber'];
					$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['PassValidDate'] = $aPcaspStammdatenEntry['PassValidDate'];
					$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Fail'] = 1;
				}
				else
					$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['PassValidUntil'] = NOT_EXPIRED;

				if (($nCheckDate >= $aPcaspStammdatenEntry['PassValidUntil2']) &&
					($aPcaspStammdatenEntry['PassValidUntil2'] != "") &&
					($aPcaspStammdatenEntry['PassValidUntil2'] >= $nToday))
				{
					if ($aPcaspStammdatenEntry['PassportNumber2'] != "")
					{
						$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['PassValidUntil2'] = EXPIRED;
						$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['PassNr2'] = $aPcaspStammdatenEntry['PassportNumber2'];
						$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['PassValidDate2'] = $aPcaspStammdatenEntry['PassValidDate2'];
						$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Fail'] = 1;
					}
					else
						$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['PassValidUntil2'] = NOT_EXPIRED;
				}
				else
					$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['PassValidUntil2'] = NOT_EXPIRED;


//---
//- Seamans -Book / -Card auswerten
//---
				if ($aPar['Smb'] == true)							// Check mit Seamans Book
				{
					if ((is_countable($aPcaspSmb) ? count($aPcaspSmb) : 0) > 0)
					{
						$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['SmbUntil'] = NOT_EXPIRED;
						$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['SmCardUntil'] = NOT_EXPIRED;

						foreach ($aPcaspSmb AS $nPcaspSmbKey => $aPcaspSmbEntry)
						{
							if (($aPmscEntry['PmscID'] == $aPcaspSmbEntry['PmscID']) &&
								($aPcaspStammdatenEntry['PcaspID'] == $aPcaspSmbEntry['PcaspID']) &&
								($aPcaspSmbEntry['SmbApproved'] == 1))
							{
								if (($nCheckDate >= $aPcaspSmbEntry['SmbUntil']) &&
									($aPcaspSmbEntry['SmbUntil'] != "") &&
									($aPcaspSmbEntry['SmbUntil'] >= $nToday))
								{
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['SmbUntil'] = EXPIRED;
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['SmbDate'] = $aPcaspSmbEntry['SmbDate'];
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['SmbName'] = $aPcaspSmbEntry['Smb'];
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Fail'] = 1;
								}
								else
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['SmbUntil'] = NOT_EXPIRED;
							}

							if (($aPmscEntry['PmscID'] == $aPcaspSmbEntry['PmscID']) &&
								($aPcaspStammdatenEntry['PcaspID'] == $aPcaspSmbEntry['PcaspID']) &&
								($aPcaspSmbEntry['SmCardApproved'] == 1))
							{
								if (($nCheckDate >= $aPcaspSmbEntry['SmCardUntil']) &&
									($aPcaspSmbEntry['SmCardUntil'] != "") &&
									($aPcaspSmbEntry['SmCardUntil'] >= $nToday))
								{
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['SmCardUntil'] = EXPIRED;
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['SmCardDate'] = $aPcaspSmbEntry['SmCardDate'];
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['SmCardName'] = $aPcaspSmbEntry['SmCard'];
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Fail'] = 1;
								}
								else
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['SmCardUntil'] = NOT_EXPIRED;
							}
						} // foreach PcaspSmb
					}
				}

				$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Vaccination'] = 0;
				$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Visa'] = 0;
				$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qualification'] = 0;


//---
//- Qualifications auswerten - International
//---
				if ($aPar['FlagstateReq'] == true)					// Check mit Flagstate Requirements
				{
					$aDefQualiDetails = GetPcaspFlagQualification($aPmscEntry['PmscID'], $aPcaspStammdatenEntry['PcaspID'], 1, 0);

					if ((is_countable($aDefQualiDetails) ? count($aDefQualiDetails) : 0) > 0)
					{
						foreach ($aDefQualiDetails AS $nDefQualiDetailsKey => $aDefQualiDetailsEntry)
						{
							if ($aDefQualiDetailsEntry['QualiBezeichnung'] == 'Military Discharge papers')
								continue;

							if (($aPmscEntry['PmscID'] == $aDefQualiDetailsEntry['QualiPmscID']) &&
								($aPcaspStammdatenEntry['PcaspID'] == $aDefQualiDetailsEntry['QualiPcaspID']) &&
								($aDefQualiDetailsEntry['QualiApproved'] == 1))
							{
								if (($nCheckDate >= $aDefQualiDetailsEntry['QualificationUntil']) &&
									($aDefQualiDetailsEntry['QualificationUntil'] != "") &&
									($aDefQualiDetailsEntry['QualificationUntil'] >= $nToday))
								{
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Fail'] = 1;
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qualification'] = 1;

									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiUntil'] = EXPIRED;
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiTyp'] = $aDefQualiDetailsEntry['TypBezeichnung'];
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiBezeichnung'] = $aDefQualiDetailsEntry['QualiBezeichnung'];
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiDate'] = $aDefQualiDetailsEntry['Until'];
								}
								else
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiUntil'] = NOT_EXPIRED;
							}
						} // foreach
					}


//---
//- Qualifications auswerten - Eigene Quali
//---
					$aDefQualiDetails = GetPcaspQualificationDetails($aPcaspStammdatenEntry['PcaspID'], 0);

					if ((is_countable($aDefQualiDetails) ? count($aDefQualiDetails) : 0) > 0)
					{
						foreach ($aDefQualiDetails AS $nDefQualiDetailsKey => $aDefQualiDetailsEntry)
						{
							if (($aPmscEntry['PmscID'] == $aDefQualiDetailsEntry['PmscID']) &&
								($aPcaspStammdatenEntry['PcaspID'] == $aDefQualiDetailsEntry['PcaspID']) &&
								($aDefQualiDetailsEntry['QualiApproved'] == 1))
							{
								if (($nCheckDate >= $aDefQualiDetailsEntry['QualificationUntil']) &&
									($aDefQualiDetailsEntry['QualificationUntil'] != "") &&
									($aDefQualiDetailsEntry['QualificationUntil'] >= $nToday))
								{
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Fail'] = 1;
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qualification'] = 1;

									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiUntil'] = EXPIRED;
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiTyp'] = "International Qualifications";
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiBezeichnung'] = $aDefQualiDetailsEntry['Qualification'];
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiDate'] = $aDefQualiDetailsEntry['QualiUntil'];

								}
								else
									$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiUntil'] = NOT_EXPIRED;
							}
						} // foreach
					}


//---
//- Qualifications auswerten - Flag State Req
//---
					foreach ($aFlagReq AS $nFlagRegKey => $aFlagReqEntry)
					{
						$aDefQualiDetails = GetPcaspFlagQualification($aPmscEntry['PmscID'], $aPcaspStammdatenEntry['PcaspID'], $aFlagReqEntry['ID']);

						if ((is_countable($aDefQualiDetails) ? count($aDefQualiDetails) : 0) > 0)
						{
							foreach ($aDefQualiDetails AS $nDefQualiDetailsKey => $aDefQualiDetailsEntry)
							{
								if (($aPmscEntry['PmscID'] == $aDefQualiDetailsEntry['QualiPmscID']) &&
									($aPcaspStammdatenEntry['PcaspID'] == $aDefQualiDetailsEntry['QualiPcaspID']) &&
									($aDefQualiDetailsEntry['QualiApproved'] == 1))
								{
									if (($nCheckDate >= $aDefQualiDetailsEntry['QualificationUntil']) &&
										($aDefQualiDetailsEntry['QualificationUntil'] != "") &&
										($aDefQualiDetailsEntry['QualificationUntil'] >= $nToday))
									{
										$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Fail'] = 1;
										$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qualification'] = 1;

										$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiUntil'] = EXPIRED;
										$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiTyp'] = $aDefQualiDetailsEntry['TypBezeichnung'];
										$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiBezeichnung'] = $aDefQualiDetailsEntry['QualiBezeichnung'];
										$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiDate'] = $aDefQualiDetailsEntry['Until'];
									}
									else
										$aCheckArray[$aPcaspStammdatenEntry['PcaspID']]['Qua'][$aDefQualiDetailsEntry['ID']]['QualiUntil'] = NOT_EXPIRED;
								}
							} // foreach
						}
					} // foreach
				}
			}
		} // foreach PcaspStammdaten
	} // foreach Pmsc


//---
//- Vaccination auswerten
//---
	if ($aPar['Vaccination'] == true)								// Check mit Vaccination
	{
		if ((is_countable($aPcaspVaccination) ? count($aPcaspVaccination) : 0) > 0)
		{
			foreach ($aPcaspVaccination AS $nPcaspVaccinationKey => $aPcaspVaccinationEntry)
			{
				if (($nCheckDate >= $aPcaspVaccinationEntry['VacUntil']) &&
					($aPcaspVaccinationEntry['VacUntil'] != "") &&
					($aPcaspVaccinationEntry['VacUntil'] >= $nToday))
				{
					$aCheckArray[$aPcaspVaccinationEntry['PcaspID']]['Vac'][$aPcaspVaccinationEntry['ID']]['VacUntil'] = EXPIRED;
					$aCheckArray[$aPcaspVaccinationEntry['PcaspID']]['Vac'][$aPcaspVaccinationEntry['ID']]['VacBezeichnung'] = $aPcaspVaccinationEntry['Vaccination'];
					$aCheckArray[$aPcaspVaccinationEntry['PcaspID']]['Vac'][$aPcaspVaccinationEntry['ID']]['VacDate'] = $aPcaspVaccinationEntry['VacDate'];
					$aCheckArray[$aPcaspVaccinationEntry['PcaspID']]['Fail'] = 1;
					$aCheckArray[$aPcaspVaccinationEntry['PcaspID']]['Vaccination'] = 1;
				}
				else
					$aCheckArray[$aPcaspVaccinationEntry['PcaspID']]['Vac'][$aPcaspVaccinationEntry['ID']]['VacUntil'] = NOT_EXPIRED;
			} // foreach PcaspVaccination
		}
	}


//---
//- Visa auswerten
//---
	if ($aPar['Visa'] == true)										// Check mit Visa
	{
		if ((is_countable($aPcaspVisa) ? count($aPcaspVisa) : 0) > 0)
		{
			foreach ($aPcaspVisa AS $nPcaspVisaKey => $aPcaspVisaEntry)
			{
				if (($nCheckDate >= $aPcaspVisaEntry['VisaUntil']) &&
					($aPcaspVisaEntry['VisaUntil'] != "") &&
					($aPcaspVisaEntry['VisaUntil'] >= $nToday))
				{
					$aCheckArray[$aPcaspVisaEntry['PcaspID']]['Vis'][$aPcaspVisaEntry['ID']]['VisaUntil'] = EXPIRED;
					$aCheckArray[$aPcaspVisaEntry['PcaspID']]['Vis'][$aPcaspVisaEntry['ID']]['VisaBezeichnung'] = $aPcaspVisaEntry['Visa'];
					$aCheckArray[$aPcaspVisaEntry['PcaspID']]['Vis'][$aPcaspVisaEntry['ID']]['VisaDate'] = $aPcaspVisaEntry['VisaDate'];
					$aCheckArray[$aPcaspVisaEntry['PcaspID']]['Fail'] = 1;
					$aCheckArray[$aPcaspVisaEntry['PcaspID']]['Visa'] = 1;
				}
				else
					$aCheckArray[$aPcaspVisaEntry['PcaspID']]['Vis'][$aPcaspVisaEntry['ID']]['VisaUntil'] = NOT_EXPIRED;
			} // foreach PcaspVaccination
		}
	}


	AnalyzeResult($aPar, $aCheckArray);
} // CheckExpirationDate()


//---------------------------------------------------------------------------
//- Name		:	GetMyPmsc												-
//- Descript	:	Auslesen der PMSC aus der DB							-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array) $aDbData		- Array mit PMSC				-
//- created		:	 9.10.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetMyPmsc()
{
	global $bDebug;
	global $nDebLevel;

	$sSql = "	SELECT 	ID			AS	PmscID
						, Name
				FROM 	lov_clients 
				WHERE 	role = 'C'
						AND deleted IS NULL
						AND activated IS NOT NULL
			;";
	$bDebug == true && $nDebLevel > 8 ? ProtocN("Reports: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log") : "";	// Debug Info
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData;
} // GetMyPmsc


//---------------------------------------------------------------------------
//- Name		:	GetMyPcaspStammdaten									-
//- Descript	:	Auslesen der PCASP Stammdaten aus der DB				-
//- Args		:	(int)  $nFilter			- Filter						-
//- Ret-Values	:	(array) $aDbData		- Array mit Pcasp Stammdaten	-
//- created		:	 9.10.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetMyPcaspStammdaten($nFilter)
{
	global $bDebug;
	global $nDebLevel;

	$sAddWhere = ($nFilter == true) ? " AND Status != 3" : "";

	$sSql = "	SELECT 	*
						, ID											AS	PcaspID
						, DATE_FORMAT(PassValidUntil, '%Y%m%d')			AS	PassValidUntil
						, DATE_FORMAT(PassValidUntil, '%d.%m.%Y')		AS	PassValidDate
						, DATE_FORMAT(PassValidUntil2, '%Y%m%d')		AS	PassValidUntil2
						, DATE_FORMAT(PassValidUntil2, '%d.%m.%Y')		AS	PassValidDate2
						, DATE_FORMAT(YellowFeaverUntil, '%Y%m%d')		AS	YellowFeaverUntil
						, DATE_FORMAT(YellowFeaverUntil, '%d.%m.%Y')	AS	YellowFeaverDate
						, DATE_FORMAT(CholeraUntil, '%Y%m%d')			AS	CholeraUntil
						, DATE_FORMAT(CholeraUntil, '%d.%m.%Y')			AS	CholeraDate
				FROM 	PcaspStammdaten
				WHERE	PcaspAktiv = 1
						". $sAddWhere ."
			;";
	$bDebug == true && $nDebLevel > 8 ? ProtocN("Reports: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log") : "";	// Debug Info
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData;
} // GetMyPcaspStammdaten()


//---------------------------------------------------------------------------
//- Name		:	GetMyPcaspSmb											-
//- Descript	:	Auslesen der Seemansbook Daten aus DB					-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array) $aDbData		- Array mit Seemansbookdaten	-
//- created		:	 9.10.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetMyPcaspSmb()
{
	global $bDebug;
	global $nDebLevel;

	$sSql = "	SELECT 		p.*
							, DATE_FORMAT(SmbUntil, '%Y%m%d')		AS	SmbUntil
							, DATE_FORMAT(SmbUntil, '%d.%m.%Y')		AS	SmbDate
							, DATE_FORMAT(SmCardUntil, '%Y%m%d')	AS	SmCardUntil
							, DATE_FORMAT(SmCardUntil, '%d.%m.%Y')	AS	SmCardDate
				FROM 		PcaspSmb								AS	p
				LEFT JOIN 	PcaspStammdaten							AS	ps	ON	ps.ID = p.PcaspID
				WHERE		(p.SmCardActive = 1	OR p.SmbActive = 1)
							AND ps.PcaspAktiv = 1
			;";
	$bDebug == true && $nDebLevel > 8 ? ProtocN("Reports: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log") : "";	// Debug Info
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData;
} // GetMyPcaspSmb()


//---------------------------------------------------------------------------
//- Name		:	GetMyPcaspVaccination									-
//- Descript	:	Auslesen der Vaccination Daten aus DB					-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array) $aDbData		- Array mit Vaccinationdaten	-
//- created		:	 9.10.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetMyPcaspVaccination()
{
	global $bDebug;
	global $nDebLevel;

	$sSql = "	SELECT 		*
							, DATE_FORMAT(VacUntil, '%Y%m%d')	AS	VacUntil
							, DATE_FORMAT(VacUntil, '%d.%m.%Y')	AS	VacDate
				FROM 		PcaspVaccination					AS	pv
				LEFT JOIN	lov_clients							AS 	lc	ON	lc.ID = pv.PmscID
				LEFT JOIN 	PcaspStammdaten						AS	ps	ON	ps.ID = pv.PcaspID
				WHERE		active = 1
							AND VacApproved = 1
							AND lc.activated IS NOT NULL
							AND ps.PcaspAktiv = 1
			;";
	$bDebug == true && $nDebLevel > 8 ? ProtocN("Reports: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log") : "";	// Debug Info
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData;
} // GetMyPcaspVaccination()


//---------------------------------------------------------------------------
//- Name		:	GetMyPcaspVisa											-
//- Descript	:	Auslesen der Visa Daten aus DB							-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array) $aDbData		- Array mit Visadaten			-
//- created		:	 9.10.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetMyPcaspVisa()
{
	global $bDebug;
	global $nDebLevel;

	$sSql = "	SELECT 		*
							, DATE_FORMAT(VisaUntil, '%Y%m%d')		AS	VisaUntil
							, DATE_FORMAT(VisaUntil, '%d.%m.%Y')	AS	VisaDate
				FROM 		PcaspVisa								AS	pv
				LEFT JOIN	lov_clients								AS 	lc	ON	lc.ID = pv.PmscID
				LEFT JOIN 	PcaspStammdaten							AS	ps	ON	ps.ID = pv.PcaspID
				WHERE		active = 1
							AND VisaApproved = 1
							AND lc.activated IS NOT NULL
							AND ps.PcaspAktiv = 1
			;";
	$bDebug == true && $nDebLevel > 8 ? ProtocN("Reports: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log") : "";	// Debug Info
	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData;
} // GetMyPcaspVisa()


//---------------------------------------------------------------------------
//- Name		: 	RemoveBlank												-
//- Descript	:	Loeschen von Blanks										-
//-																			-
//- Args		:	(string) $sVar			- String 						-
//- Ret-Values	:	(string) $sVar			- Maskierter String				-
//- created		:	29.10.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function RemoveBlank($sVar)
{
	return str_replace(" ", "", (string) $sVar);
} // RemoveBlank()


//---------------------------------------------------------------------------
//- Name		:	ShowHelp												-
//- Descript	:	help Ausgabe auf der Console							-
//- Args		:	(string) $sVersion	- Programm Version					-
//- Ret-Values	:	keine (void)											-
//- created		:	 9.10.2015 - B. Fischer									-
//-	change		:	 4.11.2015 - B. Fischer									-
//-						- Schalter  Old  zugefuegt							-
//-					26.04.2017 - B. Fischer									-
//-						- Schalter se zugefuegt								-
//---------------------------------------------------------------------------

function ShowHelp($sVersion)
{
	printf("\nUsage: Reports [options]\n");
	printf("\n");
	printf("  -d <n>  	\t\t Debug Mode n=level 1 to 9\n");				// Debug Level
	printf("  -n      	\t\t Without negativ PCASP\n");					// Negative rausfiltern
	printf("  -tg <n> 	\t\t Days in advance n=days (default 0 = today)\n");	// Tage in Zukunft pruefen
	printf("  -se 	 	\t\t Set Expired\n");							// Eintrag in DB auf Expired setzen
	printf("  -Old		\t\t incl. Old Valid Entries (defaut = Entries from today)\n");		// Alte Valid Eintraege pruefen
	printf("  -OneFile	\t\t Report in One File (default = separated Files each PMSC)\n");	// Report pro PMSC in eine Datei	
	printf("  -mail		\t\t Mail delivery of report files\n");			// Mail Versand der Report Dateien	
	printf("  -FlagstateReq \t\t Without Visa Check\n");				// Check ohne Flagstate Requirements
	printf("  -smb    	\t\t Without Seamansbook Check\n");				// Check ohne Seamansbook
	printf("  -Vaccination  \t\t Without Visa Check\n");				// Check ohne Vaccination
	printf("  -Visa   	\t\t Without Visa Check\n");					// Check ohne Visa

	printf("  -help		\t\t This help\n");
	printf("\n");
	printf("Copyright 2015 L&S. %s\n\n", $sVersion);
} // ShowHelp()


function t($aCheckArray)
{
	foreach ($aCheckArray AS $nKey => $aCheckArrayEntry)
	{
		if ($aCheckArrayEntry['Vaccination'] == 1)
		{ 
			if ((is_countable($aCheckArrayEntry['Vac']) ? count($aCheckArrayEntry['Vac']) : 0) > 0)
			{
				DebugArray($aCheckArrayEntry['Vac'], "Reports - ". __FUNCTION__ ." - ". __LINE__ ." - aCheckArrayEntry['Vac']", DEBUG_LOGFILE);
			}
		}
	}
} // t()


?>