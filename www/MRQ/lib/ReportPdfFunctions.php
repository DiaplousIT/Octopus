<?php

//---------------------------------------------------------------------------
//- Name	:	ReportPdfFunctions.php										-
//- Descript:	PDF Funktionen fuer Reports									-
//- created	:	 9.10.2015 - B. Fischer										-
//- change	:	29.10.2015 - B. Fischer										-
//-					- PrintReport()							geaendert		-
//-				 5.11.2015 - B. Fischer										-
//-					- PrintReport()							geaendert		-
//-				26.04.2017 - B. Fischer										-
//-					- SetExpired2Db()						zugefuegt		-
//-					- PrintReport()							geaendert		-
//-				 7.02.2018 - B. Fischer										-
//-					- SetExpired2Db()						geaendert		-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
PrintReport();
SetExpired2Db();
*/

require_once ('lib/PdfFunctions.php');								// Klasse PDF fuer Invoice Details


//---------------------------------------------------------------------------
//- Name		:	PrintReport												-
//- Descript	:	Erzeugen des Report PDF Dokuments						-
//- Args		:	(zeiger) $pdf			- Zeiger auf PDF				-
//-					(array)	 $aCheckArray	- Report Daten					-
//-					(array)	 $aPar			- Parameter Array				-
//-					(int)	 $nPmscId		- PMSC ID (bei Ausgabe in sep Files)-
//- Ret-Values	:	(int)	 $nRetWert		- 1 Wenn PDF gefuellt, sonst 0	-
//- created		:	 9.10.2015 - B. Fischer									-
//- change		:	29.10.2015 - B. Fischer									-
//-						- Return Wert eingebunden							-
//-				 	 5.11.2015 - B. Fischer									-
//-						- $aStatusOption  Expired zugefuegt					-
//-					26.04.2017 - B. Fischer									-
//-						- $aPar zugefuegt									-
//-						- SetExpired2Db() eingebunden						-
//---------------------------------------------------------------------------

function PrintReport($pdf, $aCheckArray, $aPar, $nPmscId)
{
	$nDefIdx			=   1;										// Default Index
	$nZeile 			=   4;										// Zeilenhoehe
	$nDefLSpPos			=  10;										// Default Spaltenposition Rand Links
	$nDefRSpPos			= 170;										// Default Spaltenposition Rand Rechts
	$nAdrRSpPos			= 135;										// Adressfeld Rechts Position	156
	$nTextNormPlus		=  10;										// Normale Schriftgroesse +2
	$nMaxRPos			= 197;										// Rechter Anschlag (letzte Pos)
	$nTextNormSize		=  	8;										// Normale Schriftgroesse
	$nTextSmall			=   6;										// Small Schriftgroesse
	$nTextFooter		=   7;										// Footer Schriftgroesse
	$nLineFooter		= 271;										// Footer Startzeile
	$nTextLabelSize		=  12;										// Label Schriftgroesse
	$sSchriftart		= "Arial";									// Schriftart

	$aPcaspStatusOption	= ["pending", "positive", "concerns", "negative", "expired"];

	$nPmscIdMerker		= 0;										// PMSC ID Merker
	$nRetWert			= 0;										// Return Wert
	$nSpalte1			= $nDefLSpPos + 20;							// Pos Spalte 1
	$nSpalte2			= $nDefLSpPos + 60;							// Pos Spalte 2
	$nSpalte3			= $nDefLSpPos + 150;						// Pos Spalte 3
	$nSpalte4			= $nDefLSpPos + 87;							// Pos Spalte 4
	$nSpalte5			= $nDefLSpPos + 110;						// Pos Spalte 5
	$nSpalte6			= $nDefLSpPos + 130;						// Pos Spalte 6
	$nSpalte7			= $nDefLSpPos + 145;						// Pos Spalte 7
	$nSpalte8			= $nDefLSpPos + 168;						// Pos Spalte 8


//---
//- Logo setzen
//---
// 	$aLogo = GetLogoFilename(SecureInput($aPostData['Company']));	// Logo ermitteln
// 	$pdf->setLogoImage($aLogo['LogoFilename'], $aLogo['LogoSize']);	// Logo -> PDF


//---
//- PDF Seitenanfang
//---
	$pdf->setProgName('MrqReport');									// Prog.Name fuer Header / Footer setzen
	$pdf->nZeilenPos = 10;											// Y Pos
	$pdf->nDefLSpPos = $nDefLSpPos;									// Linke Def Pos merken
	$pdf->nLineFooter = $nLineFooter;								//
	$pdf->nFontSizeFooter = $nTextFooter;							// Footer Fond Size merken
	$pdf->sSchriftart = $sSchriftart;								// Schriftart merken
	$pdf->SetAutoPageBreak(true, 20);								// Page Break setzen

	if ($nPmscId > 0)
		$pdf->AddPage();											// Neue Seite


//---
//- Report erzeugen
//---
	$pdf->Header();


//---
//- Seitenkopf
//---
	foreach ($aCheckArray AS $nCheckKey => $aCheckArrayEntry)
	{
		if ((is_countable($aCheckArrayEntry) ? count($aCheckArrayEntry) : 0) == 0)							// Leere Eintraege
			continue;												//	uebergehen

		if (($nPmscId > 0) &&										// Pmsc ID vorgegeben ?
			($nPmscId != $aCheckArrayEntry['PmscID']))				// Nur vorgegebene Pmsc ID drucken
			continue;												//	ansonsten, naechster Satz

 		if ($aCheckArrayEntry['Fail'] == 1)
		{
			$nRetWert = 1;

			if ($nPmscId == 0)											// Report in eine Datei
			{
				if (($nPmscIdMerker == 0) ||							// Merker gefuellt ?
						($nPmscIdMerker != $aCheckArrayEntry['PmscID']))	// PmscID unterschiedlich
				{
					$nPmscIdMerker = $aCheckArrayEntry['PmscID'];		// PmscID merken
					$pdf->AddPage();									// Neue Seite
				}
			}


//---
//- PMSC / PCASP
//---
			$pdf->SetFont($sSchriftart, 'B', $nTextNormSize);											// Normalschrift
			WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "PMSC: ".$aCheckArrayEntry['PmscName']);		// Label
			WritePdf($pdf, $nSpalte2 + 20, $pdf->nZeilenPos, "PCASP: ".$aCheckArrayEntry['FamilyName']." ".$aCheckArrayEntry['GivenNames']);	// Label
			WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos, "Status: ".$aPcaspStatusOption[$aCheckArrayEntry['Status']]);	// Label
			$pdf->SetFont($sSchriftart, '', $nTextNormSize);											// Normalschrift
			$pdf->nZeilenPos += ($nZeile * 2);															// Zeilenvorschub


//---
//- Headline
//---
			WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Sector");						// Label
			WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Description");					// Daten
			WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, "Valid");							// Daten
			$pdf->nZeilenPos += ($nZeile * 0.5);											// Zeilenvorschub
			ZeichneLinieHorizontal($pdf, $nDefLSpPos, $pdf->nZeilenPos, 0, $nMaxRPos, 0.1);	// Horizontale Line einzeichnen
			$pdf->nZeilenPos += $nZeile;													// Zeilenvorschub


//---
//- Pass1
//---
			if ($aCheckArrayEntry['PassValidUntil'] == 1)					// Pass abgelaufen
			{
				WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Pass");								// Label
				WritePdf($pdf, $nSpalte2, $pdf->nZeilenPos,  $aCheckArrayEntry['PassNr']);			// Daten
				WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos,  $aCheckArrayEntry['PassValidDate']);	// Daten
				$pdf->nZeilenPos += $nZeile;														// Zeilenvorschub
			}


//---
//- Pass2
//---
			if ($aCheckArrayEntry['PassValidUntil2'] == 1)				// Pass abgelaufen
			{
				if (isset($aCheckArrayEntry['PassNr2']) && ($aCheckArrayEntry['PassNr2'] != ""))
				{
					WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Pass2");								// Label
					WritePdf($pdf, $nSpalte2, $pdf->nZeilenPos,  $aCheckArrayEntry['PassNr2']);			// Daten
					WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos,  $aCheckArrayEntry['PassValidDate2']);	// Daten
					$pdf->nZeilenPos += $nZeile;														// Zeilenvorschub
				}
			}


//---
//- Seamansbook
//---
			if ($aCheckArrayEntry['SmbUntil'] == 1)						// Seemansbook abgelaufen
			{
				WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Seamansbook");					// Label
				WritePdf($pdf, $nSpalte2, $pdf->nZeilenPos,  $aCheckArrayEntry['SmbName']);		// Daten
				WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos,  $aCheckArrayEntry['SmbDate']);		// Daten
				$pdf->nZeilenPos += $nZeile;													// Zeilenvorschub
 			}


//---
//- Seamanscard
//---
			if ($aCheckArrayEntry['SmCardUntil'] == 1)					// Smb Card abgelaufen
			{
				WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Seamanscard");					// Label
				WritePdf($pdf, $nSpalte2, $pdf->nZeilenPos,  $aCheckArrayEntry['SmCardName']);	// Daten
				WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos,  $aCheckArrayEntry['SmCardDate']);	// Daten
				$pdf->nZeilenPos += $nZeile;													// Zeilenvorschub
			}


//---
//- Visa
//---
			if ($aCheckArrayEntry['Visa'] == 1)							// Visa abgelaufen?
			{
				if ((is_countable($aCheckArrayEntry['Vis']) ? count($aCheckArrayEntry['Vis']) : 0) > 0)				// Vis Eintraege vorhanden
				{
					foreach ($aCheckArrayEntry['Vis'] AS $aVisEntry)	// Vis Array durchlaufen
					{
						if ($aVisEntry['VisaUntil'] == 1)				// Visa abgelaufen
						{
							WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Visa");							// Label
							WritePdf($pdf, $nSpalte2, $pdf->nZeilenPos, $aVisEntry['VisaBezeichnung']);		// Label
							WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos,  $aVisEntry['VisaDate']);			// Daten
							$pdf->nZeilenPos += $nZeile;													// Zeilenvorschub
						}
					} // foreach
				}
			}


//---
//- Vaccination
//---
			if ($aCheckArrayEntry['Vaccination'] == 1)					// Vaccination abgelaufen?			
			{
				if ((is_countable($aCheckArrayEntry['Vac']) ? count($aCheckArrayEntry['Vac']) : 0) > 0)				// Vaccination Eintraege vorhanden
				{
					foreach ($aCheckArrayEntry['Vac'] AS $aVacEntry)	// Vac Array durchlaufen
					{
						if ($aVacEntry['VacUntil'] == 1)				// Vaccination abgelaufen
						{
							WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Vaccination");				// Label
							WritePdf($pdf, $nSpalte2, $pdf->nZeilenPos, $aVacEntry['VacBezeichnung']);	// Label
							WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos,  $aVacEntry['VacDate']);		// Daten
							$pdf->nZeilenPos += $nZeile;												// Zeilenvorschub
						}
					} // foreach
				}
			}


//---
//- Qualification
//---
			if ($aCheckArrayEntry['Qualification'] == 1)				// Qualification abgelaufen?
			{
				if ((is_countable($aCheckArrayEntry['Qua']) ? count($aCheckArrayEntry['Qua']) : 0) > 0)				// Qua Eintraege vorhanden
				{
					foreach ($aCheckArrayEntry['Qua'] AS $aQuaEntry)	// Qua Array durchlaufen
					{
						if ($aQuaEntry['QualiUntil'] == 1)				// Qualification abgelaufen
						{
							WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aQuaEntry['QualiTyp']);				// Label
							WritePdf($pdf, $nSpalte2, $pdf->nZeilenPos,  MakeMaxStringLen($aQuaEntry['QualiBezeichnung'], 50, " ", true));
							WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos,  $aQuaEntry['QualiDate']);				// Daten
							$pdf->nZeilenPos += $nZeile;														// Zeilenvorschub
						}
					} // foreach
				}
			}


//---
//- Automatisch auf Expired setzen
//---
			if (($aPar['CheckDays'] == 0) &&
				($aPar['SetExpired'] == true))
			{
				SetExpired2Db($aCheckArrayEntry['PmscID'], $aCheckArrayEntry['PcaspID'], 4);	// Expired setzen
				$pdf->SetFont($sSchriftart, 'B', $nTextNormSize);							// Normalschrift
				WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Status set to: ".$aPcaspStatusOption[4]);	// Label
				$pdf->SetFont($sSchriftart, 'B', $nTextNormSize);							// Normalschrift
				$pdf->nZeilenPos += $nZeile;												// Zeilenvorschub
			}


//---
//- Absatz / Linie
//---
			ZeichneLinieHorizontal($pdf, $nDefLSpPos, $pdf->nZeilenPos, 0, $nMaxRPos, 0.4);	// Horizontale Line einzeichnen
			$pdf->nZeilenPos += ($nZeile * 2);												// Zeilenvorschub
		}
	} // foreach

	return $nRetWert;
} // PrintReport()


//---------------------------------------------------------------------------
//- Name		:	SetExpired2Db											-
//- Descript	:	Expired Status fuer Pcasp in DB setzen					-
//- Args		:	(int)	 $nPmscId		- Pmsc ID						-
//-					(int)	 $nPcaspId		- Pcasp ID						-
//-					(int)	 $nStatus		- Status						-
//- Ret-Values	:	keine (void)											-
//- created		:	26.04.2017 - B. Fischer									-
//- change		:	 7.02.2018 - B. Fischer									-
//-						- StatusChanged + StatusChangedBy eingebunden		-
//---------------------------------------------------------------------------

function SetExpired2Db($nPmscId, $nPcaspId, $nStatus)
{
	$sSqlPcasp = "	UPDATE		PcaspStammdaten
					SET			Status = ". $nStatus ."
								, StatusChanged = null
								, StatusChangedBy = null
					WHERE		ID = ". $nPcaspId ."
								AND PmscID = ". $nPmscId ."
						;";
	$db 		= new db();
	$aDbResult	= $db->execute($sSqlPcasp);
	unset($db);

	if ($aDbResult == false)									// Query fehler
		ProtocN("ReportPdfFunctions - PcaspStammSave: Problems occurred when saving", $sSqlPcasp, false, __FUNCTION__, __LINE__, "Err.log");
} // SetExpired2Db()



?>