<?php

//---------------------------------------------------------------------------
//- Name	:	PrintDivFunctions.php										-
//- Descript:	Diverse Druckroutinen fuer PDF 								-
//- created	:	29.10.2013 - B. Fischer										-
//- change	:	 7.11.2013 - B. Fischer										-
//-					- PrintTimeSheet() 					geaendert			-
//-				 8.11.2013 - B. Fischer										-
//-					- PrintTimeSheet()					geaendert			-
//-					- PrintEmptyTimeSheet()				zugefuegt			-
//-				12.11.2013 - B. Fischer										-
//-					- zeigePdf()						geaendert			-
//-				18.06.2014 - B. Fischer										-
//-					- PrintTimeSheet()					geaendert			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
PrintEmptyTimeSheet();
PrintTimeSheet();
zeigePdf();
*/

require_once ('lib/PdfFunctions.php');								// Klasse PDF fuer Invoice Details

//---------------------------------------------------------------------------
//- Name		:	PrintEmptyTimeSheet										-
//- Descript	:	PDF mit Contract Details erzeugen						-
//- Args		:	(zeiger) $pdf			- Zeiger auf PDF				-
//-					(array)	 $aArg			- Array mit Funktionsparameter	-
//- Ret-Values	:	keine (void)											-
//- created		:	 8.11.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function PrintEmptyTimeSheet($pdf, $aArg)
{
	global $aTsType;

	$nDefIdx			=  1;										// Default Index
	$nZeile 			=  5;										// Zeilenhoehe
	$nDefLSpPos			= 20;										// Default Spaltenposition Rand Links
	$nDefRSpPos			= 170;										// Default Spaltenposition Rand Rechts
	$nTextNormSize		= 10;										// Normale Schriftgroesse
	$nTextLabelSize		= 12;										// Label Schriftgroesse
	$sSchriftart		= "Arial";									// Schriftart

	$nPosFrTo			= 20;
	$nPosPlace			= 40;
	$nPosDateLocal		= 80;
	$nPosTimeLocal		= 107;
	$nPosDateGmt		= 134;
	$nPosTimeGmt		= 161;
	$nPosHours			= 187;
	$nPosTsType			= 204;
	$nPosComment		= 229;


	$nContractRefId		= $aArg['nContractRefId'];					// Contract Ref ID aus Uebergabe Array
	$pdf->setProgName('EmptyTimeSheet');							// Prog.Name fuer Header / Footer setzen
	$pdf->SetTitle('Blank time sheet');								// PDF Titel
	$pdf->SetSubject('Blank time sheet');							// PDF Subject

	$pdf->SetAutoPageBreak(true, 20);								// Page Break setzen
	$pdf->AddPage('L');												// Blank Page erzeugen


//---
//- Timesheet Daten aus DB holen
//---
	$aBoardingData = GetPmscPortDataByContractId($nContractRefId);	// Boarding Data aus DB holen
	$aPricingData  = GetPricingDetails($nContractRefId, GetPricingIdByContractId($nContractRefId));	 // Pricing Data aus DB holen
	$nPersAnz = $aPricingData[$nDefIdx]['SecTeamLeaderUsd24Anz'] + $aPricingData[$nDefIdx]['SecTeamMembersUsd24Anz']; 


//---
//- Header
//---
	$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
	WritePdf($pdf, $nDefLSpPos,		$pdf->GetY(), "Time sheet of the security team of ". $nPersAnz ." persons");
	WritePdf($pdf, $nPosTimeGmt,	$pdf->GetY(), "Contract: ". GetContractIdByContractDbId($nContractRefId));
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));

	WritePdf($pdf, $nDefLSpPos,		$pdf->GetY(), "MV: ".GetShipnameByContractId($nContractRefId));
	WritePdf($pdf, $nPosDateLocal,	$pdf->GetY(), "From: ".$aBoardingData[$nDefIdx]['BoardingPoint']);
	WritePdf($pdf, $nPosTimeGmt,	$pdf->GetY(), "To: ".$aBoardingData[$nDefIdx]['DropOffPoint']);
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 3));


//---
//- Tabellenueberschrift
//---
	$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
	$pdf->SetFillColor(220, 220, 220);								// Header farbig unterlegen
	$nSpaltenMerker = $pdf->GetY() - 4;
	$pdf->Rect($nDefLSpPos, $nSpaltenMerker, 250, ($nZeile + 2), 'F');	// Header Box fuer BG Farbe
	WritePdf($pdf, $nPosPlace,		$pdf->GetY(), "Place");
	WritePdf($pdf, $nPosDateLocal,	$pdf->GetY(), "Date local");
	WritePdf($pdf, $nPosTimeLocal,	$pdf->GetY(), "Time local");
	WritePdf($pdf, $nPosDateGmt,	$pdf->GetY(), "Date GMT");
	WritePdf($pdf, $nPosTimeGmt,	$pdf->GetY(), "Time GMT");
	WritePdf($pdf, $nPosHours,		$pdf->GetY(), "Hours");
	WritePdf($pdf, $nPosTsType,		$pdf->GetY(), "Type");
	WritePdf($pdf, $nPosComment,	$pdf->GetY(), "Comment");
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));


	$pdf->SetLineWidth(0.2);

	$nLine 			= ($pdf->GetY() - 4);
	$nZeile			= 6;
	$nBoxHeight		= $nZeile;
	$nBoxStart		= 40;
	$nBlockREndX	= 270;
	$nBoxBreak1		= $nPosDateLocal;
	$nBoxBreak2		= $nPosTimeLocal;
	$nBoxBreak3		= $nPosDateGmt;
	$nBoxBreak4		= $nPosTimeGmt;
	$nBoxBreak5		= $nPosHours;
	$nBoxBreak6		= $nPosTsType;
	$nBoxBreak7		= $nPosComment;
	$pdf->SetFont($sSchriftart, '', $nTextLabelSize);


	for ($i = 0; $i < 8; $i++)
	{
//---
//- From Zeile
//---
		WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "From");										// From Zeile
		$nLine = ($pdf->GetY() - 4);
		$pdf->Line($nBoxStart,	 $nLine, $nBlockREndX,	 $nLine);								// Linie Oben
		$pdf->Line($nBoxStart,   $nLine, $nBoxStart,	 ($nLine + $nBoxHeight));				// Linie Links von oben nach unten
		$pdf->Line($nBlockREndX, $nLine, $nBlockREndX,	 ($nLine + $nBoxHeight));				// Linie Rechts von oben nach unten
		$pdf->Line($nBoxBreak1,  $nLine, $nBoxBreak1,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxBreak2,  $nLine, $nBoxBreak2,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxBreak3,  $nLine, $nBoxBreak3,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxBreak4,  $nLine, $nBoxBreak4,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxBreak5,  $nLine, $nBoxBreak5,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxBreak6,  $nLine, $nBoxBreak6,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxBreak7,  $nLine, $nBoxBreak7,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxStart,   ($nLine + $nBoxHeight), $nBlockREndX, ($nLine + $nBoxHeight));	// Linie Unten
		$pdf->SetY($pdf->GetY() + $nZeile);


//---
//- Until / to Zeile
//---
		WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Until / to");								// Until / to Zeile
		$nLine = ($pdf->GetY() - 4);
		$pdf->Line($nBoxStart,	 $nLine, $nBoxStart,	 ($nLine + $nBoxHeight));				// Linie Links von oben nach unten
		$pdf->Line($nBlockREndX, $nLine, $nBlockREndX,	 ($nLine + $nBoxHeight));				// Linie Rechts von oben nach unten
		$pdf->Line($nBoxBreak1,  $nLine, $nBoxBreak1,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxBreak2,  $nLine, $nBoxBreak2,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxBreak3,  $nLine, $nBoxBreak3,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxBreak4,  $nLine, $nBoxBreak4,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxBreak5,  $nLine, $nBoxBreak5,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxBreak6,  $nLine, $nBoxBreak6,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxBreak7,  $nLine, $nBoxBreak7,	 ($nLine + $nBoxHeight));				// Linie Mitte von oben nach unten
		$pdf->Line($nBoxStart,   ($nLine + $nBoxHeight), $nBlockREndX, ($nLine + $nBoxHeight));	// Linie Unten
		$pdf->SetY($pdf->GetY() + ($nZeile * 2));
	} // for
} // PrintEmptyTimeSheet()


//---------------------------------------------------------------------------
//- Name		:	PrintTimeSheet											-
//- Descript	:	PDF mit Contract Details erzeugen						-
//- Args		:	(zeiger) $pdf			- Zeiger auf PDF				-
//-					(array)	 $aArg			- Array mit Funktionsparameter	-
//- Ret-Values	:	keine (void)											-
//- created		:	29.10.2013 - B. Fischer									-
//- change		:	 7.11.2013 - B. Fischer									-
//-						- From Zeile zugefuegt								-
//-						- Tab Ueberschrift farbig unterlegt					-
//-					 8.11.2013 - B. Fischer									-
//-						- Leere Datum/Zeitfelder nicht anzeigen				-
//-						- ZeilenPos gegen GetY() ausgetauscht				-
//-						- setProgName() eingebunden							-
//-					18.06.2014 - B. Fischer									-
//-						- individuellen Start Point ausgeben				-
//---------------------------------------------------------------------------

function PrintTimeSheet($pdf, $aArg)
{
	global $aTsType;

	$nDefIdx			=  1;										// Default Index
	$nZeile 			=  5;										// Zeilenhoehe
	$nDefLSpPos			= 20;										// Default Spaltenposition Rand Links
	$nDefRSpPos			= 170;										// Default Spaltenposition Rand Rechts
	$nTextNormSize		= 10;										// Normale Schriftgroesse
	$nTextLabelSize		= 12;										// Label Schriftgroesse
	$sSchriftart		= "Arial";									// Schriftart

	$nPosFrTo			= 20;
	$nPosPlace			= 40;
	$nPosDateLocal		= 80;
	$nPosTimeLocal		= 107;
	$nPosDateGmt		= 134;
	$nPosTimeGmt		= 161;
	$nPosHours			= 187;
	$nPosTsType			= 204;
	$nPosComment		= 229;

	$nContractRefId		= $aArg['nContractRefId'];					// Contract Ref ID aus Uebergabe Array
	$pdf->setProgName('TimeSheet');									// Prog.Name fuer Header / Footer setzen
	$pdf->SetTitle('Time sheet');									// PDF Titel
	$pdf->SetSubject('Time sheet');									// PDF Subject

	$pdf->SetAutoPageBreak(true, 25);								// Page Break setzen
	$pdf->AddPage('L');												// Blank Page erzeugen


//---
//- Timesheet Daten aus DB holen
//---
	$aTsData = GetTimeSheetData($nContractRefId);					// Time Sheet Daten aus DB holen


	if ((is_countable($aTsData) ? count($aTsData) : 0) > 0)
	{
		$bFirst = true;
//---
//- Header
//---
		$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
		WritePdf($pdf, $nDefLSpPos,		$pdf->GetY(), "Time sheet of the security team of ". $aTsData[1]['PersonenAnzahl'] ." persons");
		WritePdf($pdf, $nPosTimeGmt,	$pdf->GetY(), "Contract: ". GetContractIdByContractDbId($nContractRefId));
		$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));

		WritePdf($pdf, $nDefLSpPos,		$pdf->GetY(), "MV: ".GetShipnameByContractId($nContractRefId));
		WritePdf($pdf, $nPosDateLocal,	$pdf->GetY(), "From: ".$aTsData[1]['TsFrom']);
		WritePdf($pdf, $nPosTimeGmt,	$pdf->GetY(), "To: ".$aTsData[1]['TsTo']);
		$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 3));


//---
//- Tabellenueberschrift
//---
		$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
		$pdf->SetFillColor(220, 220, 220);
		$nSpaltenMerker = $pdf->GetY() - 4;
		$pdf->Rect($nDefLSpPos, $nSpaltenMerker, 250, ($nZeile + 2), 'F');
		WritePdf($pdf, $nPosPlace,		$pdf->GetY(), "Place");
		WritePdf($pdf, $nPosDateLocal,	$pdf->GetY(), "Date local");
		WritePdf($pdf, $nPosTimeLocal,	$pdf->GetY(), "Time local");
		WritePdf($pdf, $nPosDateGmt,	$pdf->GetY(), "Date GMT");
		WritePdf($pdf, $nPosTimeGmt,	$pdf->GetY(), "Time GMT");
		WritePdf($pdf, $nPosHours,		$pdf->GetY(), "Hours");
		WritePdf($pdf, $nPosTsType,		$pdf->GetY(), "Type");
		WritePdf($pdf, $nPosComment,	$pdf->GetY(), "Comment");
		$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));


//---
//- Timesheet Daten
//---
		foreach ($aTsData AS $nTsKey => $aTsEntry)
		{
			$sTsDateGmt =  $aTsEntry['TsDateGmt'] == "01.01.1900" 	? "" : $aTsEntry['TsDateGmt'];
			$TsDateLocal = $aTsEntry['TsDateLocal']	== "01.01.1900" ? "" : $aTsEntry['TsDateLocal'];
			$sTsTimeGmt =  $aTsEntry['TsTimeGmt'] == "00:00" 		? "" : $aTsEntry['TsTimeGmt'];
			$TsTimeLocal = $aTsEntry['TsTimeLocal']	== "00:00" 		? "" : $aTsEntry['TsTimeLocal'];


//---
//- From anzeigen
//---
			if ($nTsKey == 1)										// Erste Zeile Home anzeigen
			{
				$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
				WritePdf($pdf, $nDefLSpPos,		$pdf->GetY(), "From");
				WritePdf($pdf, $nPosPlace,		$pdf->GetY(), $aTsEntry['TsPlace']);
				WritePdf($pdf, $nPosDateLocal,	$pdf->GetY(), $TsDateLocal);
				WritePdf($pdf, $nPosTimeLocal,	$pdf->GetY(), $TsTimeLocal);
				WritePdf($pdf, $nPosDateGmt,	$pdf->GetY(), $sTsDateGmt);
				WritePdf($pdf, $nPosTimeGmt,	$pdf->GetY(), $sTsTimeGmt);
				$pdf->SetY($pdf->GetY() + $pdf->nZeile);
			}
			else 
			{
				if ($bFirst == false)
				{				
					$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
					WritePdf($pdf, $nDefLSpPos,		$pdf->GetY(), "From");
					WritePdf($pdf, $nPosPlace,		$pdf->GetY(), $sFromPlace);
					WritePdf($pdf, $nPosDateLocal,	$pdf->GetY(), $sFromDateLocal);
					WritePdf($pdf, $nPosTimeLocal,	$pdf->GetY(), $sFromTimeLocal);
					WritePdf($pdf, $nPosDateGmt,	$pdf->GetY(), $sFromDateGmt);
					WritePdf($pdf, $nPosTimeGmt,	$pdf->GetY(), $sFromTimeGmt);
					$pdf->SetY($pdf->GetY() + $pdf->nZeile);
				}
			}


//---
//- Until / to anzeigen
//---
			if ($nTsKey > 1)										// Erste Zeile Home anzeigen
			{			
				$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
				WritePdf($pdf, $nDefLSpPos,		$pdf->GetY(), "Until / to");
				WritePdf($pdf, $nPosPlace,		$pdf->GetY(), $aTsEntry['TsPlace']);
				WritePdf($pdf, $nPosDateLocal,	$pdf->GetY(), $TsDateLocal);
				WritePdf($pdf, $nPosTimeLocal,	$pdf->GetY(), $TsTimeLocal);
				WritePdf($pdf, $nPosDateGmt,	$pdf->GetY(), $sTsDateGmt);
				WritePdf($pdf, $nPosTimeGmt,	$pdf->GetY(), $sTsTimeGmt);
				WritePdf($pdf, $nPosHours,		$pdf->GetY(), $aTsEntry['TsHours']);
				WritePdf($pdf, $nPosTsType,		$pdf->GetY(), $aTsType[$aTsEntry['TsType']]);
				WritePdf($pdf, $nPosComment,	$pdf->GetY(), $aTsEntry['TsComment']);
				$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));
				$bFirst = false;
			}

//---
//- From merken
//---
			$sFromPlace		= $aTsEntry['TsPlace'];
			$sFromDateLocal	= $TsDateLocal;
			$sFromTimeLocal	= $aTsEntry['TsTimeLocal'];
			$sFromDateGmt	= $sTsDateGmt;
			$sFromTimeGmt	= $aTsEntry['TsTimeGmt'];
		} // foreach
	}
} // PrintTimeSheet()


//---------------------------------------------------------------------------
//- Name		:	zeigeDBPdf												-
//- Descript	:	Zeigt die PDF Datei im Acrobat Reader auf dem Bild-		-
//-					schirm an und kann die PDF Datei ebenfalls auf der 		-
//-					Festplatte speichern.									-
//- Args		:	(zeiger) $pdf				- Zeiger auf PDF Object		-
//-					(string) $sMailEmpfaenger	- Mail Empfaenger			-
//-					(int)	 $nCoId				- Contract ID				-
//-					(string) $sFileName			- Filename					-
//-					(bool)	 $sTmpFlag			- Tmp speichern				-
//- Ret-Values	:	keine (void)											-
//- created		:	? - ?													-
//-	change		: 	21.06.2010 - B. Fischer									-
//-						- Speichern des PDF in Datei zugefuegt				-
//-					12.11.2013 - B. Fischer									-
//-						- $bTmpFlag fuer Tmp Speichern zugefuegt			-
//---------------------------------------------------------------------------

function zeigeDBPdf($pdf, $sMailEmpfaenger = "", $nCoId = 0, $sFileName = "", $bTmpFlag = false) 
{
	if ($sMailEmpfaenger != "")										// Wenn Mailempfaenger dann als Mail
	{
		$sPath = "Documents/ContractDetails/";						// PDF Pfad
		$sFileName = GetUniqueFile($sPath, "CDM.PDF");				// Eindeutigen PDF Filenamen erzeugen
		$sFile = substr((string) $sFileName, (strrpos((string) $sFileName, '/') + 1));
		$pdf->Output($sFileName, 'F');								// PDF speichern


//---
//- Warten bis das PDF Dokument komplett erstellt ist
//---
		$nTimeout = 8;
    	$nStart = date('s'); 
    	$nEnde = $nStart + $nTimeout;
    	while (! file_exists($sFileName)) 
		{
    		if (date('s') >= $nEnde) 
    		{
        		protoc("PrintDivFunctions - ErrInfo=Time Out erreicht", "", "Err.log");    
        		exit;
	    	}
	    	usleep(100); 											//100 Mikrosekunden warten
		} // while


//---
//- PDF File als Anhang mit Mail versenden
//---
		ProtocN("PrintDivFunctions - CDM: sMailEmpfaenger", $sMailEmpfaenger, false, __FUNCTION__, __LINE__, "test.log");
		$sMailText = "Please do NOT respond to this message. Thank you.\n\n";
		$sMailText .= "Please see the Attached File!";
		$aAddArgs = [];										// Argumentenarray anlegen
		$aAddArgs['Path'] 		= $sPath;							// Pfad -> array
		$aAddArgs['FileName']	= $sFile;							// Invoice -> array
		$sMsg = PostMail($sMailEmpfaenger, "", "", "Contract Details Information", $sMailText, $nCoId, "CDM", $aAddArgs);

		if ($sMsg != '') 
		{
			protoc("Mailer Error", $sMsg, "Err.log");
			protoc("nCoId", $nCoId, "Err.log");
			protoc("sMailEmpfaenger", $sMailEmpfaenger, "Err.log");
			protoc("sFileName", $sFileName, "Err.log");
			protoc("-----", "", "Err.log");
		} 
	}
	else															// PDF Datei anzeigen - Preview
	{
		header("Content-Transfer-Encoding", "binary");
		header("Content-Type: application/pdf");
		header("Pragma: public");
		header("Cache-Control: must-revalidate, post-check=0, pre-check=0");

		if ($bTmpFlag == true)
		{
			$sFileName = "Documents/Contracts/".$nCoId."/ts".$nCoId.".pdf";
			$pdf->Output($sFileName, 'F');
		}
		else
			$pdf->Output($sFileName, 'I');
	}
} // zeigeDBPdf()


?>