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
 $getY = $pdf->GetY();
	WritePdf($pdf, $nDefLSpPos,		$getY, "Time sheet of the security team of ". $nPersAnz ." persons");
 $getY2 = $pdf->GetY();
	WritePdf($pdf, $nPosTimeGmt,	$getY2, "Contract: ". GetContractIdByContractDbId($nContractRefId));
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));
 $getY3 = $pdf->GetY();

	WritePdf($pdf, $nDefLSpPos,		$getY3, "MV: ".GetShipnameByContractId($nContractRefId));
 $getY4 = $pdf->GetY();
	WritePdf($pdf, $nPosDateLocal,	$getY4, "From: ".$aBoardingData[$nDefIdx]['BoardingPoint']);
 $getY5 = $pdf->GetY();
	WritePdf($pdf, $nPosTimeGmt,	$getY5, "To: ".$aBoardingData[$nDefIdx]['DropOffPoint']);
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 3));


//---
//- Tabellenueberschrift
//---
	$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
	$pdf->SetFillColor(220, 220, 220);								// Header farbig unterlegen
	$nSpaltenMerker = $pdf->GetY() - 4;
	$pdf->Rect($nDefLSpPos, $nSpaltenMerker, 250, ($nZeile + 2), 'F');
 $getY6 = $pdf->GetY();	// Header Box fuer BG Farbe
	WritePdf($pdf, $nPosPlace,		$getY6, "Place");
 $getY7 = $pdf->GetY();
	WritePdf($pdf, $nPosDateLocal,	$getY7, "Date local");
 $getY8 = $pdf->GetY();
	WritePdf($pdf, $nPosTimeLocal,	$getY8, "Time local");
 $getY9 = $pdf->GetY();
	WritePdf($pdf, $nPosDateGmt,	$getY9, "Date GMT");
 $getY10 = $pdf->GetY();
	WritePdf($pdf, $nPosTimeGmt,	$getY10, "Time GMT");
 $getY11 = $pdf->GetY();
	WritePdf($pdf, $nPosHours,		$getY11, "Hours");
 $getY12 = $pdf->GetY();
	WritePdf($pdf, $nPosTsType,		$getY12, "Type");
 $getY13 = $pdf->GetY();
	WritePdf($pdf, $nPosComment,	$getY13, "Comment");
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
$getY14 = $pdf->GetY();
  //---
//- From Zeile
//---
		WritePdf($pdf, $nDefLSpPos,	$getY14, "From");										// From Zeile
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
  $getY15 = $pdf->GetY();


//---
//- Until / to Zeile
//---
		WritePdf($pdf, $nDefLSpPos,	$getY15, "Until / to");								// Until / to Zeile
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
  $getY = $pdf->GetY();
		WritePdf($pdf, $nDefLSpPos,		$getY, "Time sheet of the security team of ". $aTsData[1]['PersonenAnzahl'] ." persons");
  $getY2 = $pdf->GetY();
		WritePdf($pdf, $nPosTimeGmt,	$getY2, "Contract: ". GetContractIdByContractDbId($nContractRefId));
		$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));
  $getY3 = $pdf->GetY();

		WritePdf($pdf, $nDefLSpPos,		$getY3, "MV: ".GetShipnameByContractId($nContractRefId));
  $getY4 = $pdf->GetY();
		WritePdf($pdf, $nPosDateLocal,	$getY4, "From: ".$aTsData[1]['TsFrom']);
  $getY5 = $pdf->GetY();
		WritePdf($pdf, $nPosTimeGmt,	$getY5, "To: ".$aTsData[1]['TsTo']);
		$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 3));


//---
//- Tabellenueberschrift
//---
		$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
		$pdf->SetFillColor(220, 220, 220);
		$nSpaltenMerker = $pdf->GetY() - 4;
		$pdf->Rect($nDefLSpPos, $nSpaltenMerker, 250, ($nZeile + 2), 'F');
  $getY6 = $pdf->GetY();
		WritePdf($pdf, $nPosPlace,		$getY6, "Place");
  $getY7 = $pdf->GetY();
		WritePdf($pdf, $nPosDateLocal,	$getY7, "Date local");
  $getY8 = $pdf->GetY();
		WritePdf($pdf, $nPosTimeLocal,	$getY8, "Time local");
  $getY9 = $pdf->GetY();
		WritePdf($pdf, $nPosDateGmt,	$getY9, "Date GMT");
  $getY10 = $pdf->GetY();
		WritePdf($pdf, $nPosTimeGmt,	$getY10, "Time GMT");
  $getY11 = $pdf->GetY();
		WritePdf($pdf, $nPosHours,		$getY11, "Hours");
  $getY12 = $pdf->GetY();
		WritePdf($pdf, $nPosTsType,		$getY12, "Type");
  $getY13 = $pdf->GetY();
		WritePdf($pdf, $nPosComment,	$getY13, "Comment");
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
    $getY14 = $pdf->GetY();
				WritePdf($pdf, $nDefLSpPos,		$getY14, "From");
    $getY15 = $pdf->GetY();
				WritePdf($pdf, $nPosPlace,		$getY15, $aTsEntry['TsPlace']);
    $getY16 = $pdf->GetY();
				WritePdf($pdf, $nPosDateLocal,	$getY16, $TsDateLocal);
    $getY17 = $pdf->GetY();
				WritePdf($pdf, $nPosTimeLocal,	$getY17, $TsTimeLocal);
    $getY18 = $pdf->GetY();
				WritePdf($pdf, $nPosDateGmt,	$getY18, $sTsDateGmt);
    $getY19 = $pdf->GetY();
				WritePdf($pdf, $nPosTimeGmt,	$getY19, $sTsTimeGmt);
				$pdf->SetY($pdf->GetY() + $pdf->nZeile);
			}
			else 
			{
				if ($bFirst == false)
				{				
					$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
     $getY20 = $pdf->GetY();
					WritePdf($pdf, $nDefLSpPos,		$getY20, "From");
     $getY21 = $pdf->GetY();
					WritePdf($pdf, $nPosPlace,		$getY21, $sFromPlace);
     $getY22 = $pdf->GetY();
					WritePdf($pdf, $nPosDateLocal,	$getY22, $sFromDateLocal);
     $getY23 = $pdf->GetY();
					WritePdf($pdf, $nPosTimeLocal,	$getY23, $sFromTimeLocal);
     $getY24 = $pdf->GetY();
					WritePdf($pdf, $nPosDateGmt,	$getY24, $sFromDateGmt);
     $getY25 = $pdf->GetY();
					WritePdf($pdf, $nPosTimeGmt,	$getY25, $sFromTimeGmt);
					$pdf->SetY($pdf->GetY() + $pdf->nZeile);
				}
			}


//---
//- Until / to anzeigen
//---
			if ($nTsKey > 1)										// Erste Zeile Home anzeigen
			{			
				$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
    $getY26 = $pdf->GetY();
				WritePdf($pdf, $nDefLSpPos,		$getY26, "Until / to");
    $getY27 = $pdf->GetY();
				WritePdf($pdf, $nPosPlace,		$getY27, $aTsEntry['TsPlace']);
    $getY28 = $pdf->GetY();
				WritePdf($pdf, $nPosDateLocal,	$getY28, $TsDateLocal);
    $getY29 = $pdf->GetY();
				WritePdf($pdf, $nPosTimeLocal,	$getY29, $TsTimeLocal);
    $getY30 = $pdf->GetY();
				WritePdf($pdf, $nPosDateGmt,	$getY30, $sTsDateGmt);
    $getY31 = $pdf->GetY();
				WritePdf($pdf, $nPosTimeGmt,	$getY31, $sTsTimeGmt);
    $getY32 = $pdf->GetY();
				WritePdf($pdf, $nPosHours,		$getY32, $aTsEntry['TsHours']);
    $getY33 = $pdf->GetY();
				WritePdf($pdf, $nPosTsType,		$getY33, $aTsType[$aTsEntry['TsType']]);
    $getY34 = $pdf->GetY();
				WritePdf($pdf, $nPosComment,	$getY34, $aTsEntry['TsComment']);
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
