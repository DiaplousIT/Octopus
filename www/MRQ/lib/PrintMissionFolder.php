<?php
//---------------------------------------------------------------------------
//- Name	:	PrintMissionFolder.php										-
//- Descript:	Druckroutinen fuer Mission Folder PDF 						-
//- created	:	25.02.2014 - B. Fischer										-
//- change	:	 7.03.2014 - B. Fischer										-
//-					- PrintPcaspMissionFolder()				geaendert		-
//-				17.03.2014 - B. Fischer										-
//-					- PrintPcaspIndividualWaiver()			zugefuegt		-
//-				18.03.2014 - B. Fischer										-
//-					- PrintPcaspIndividualWaiver()			geaendert		-
//-				19.03.2014 - B. Fischer										-
//-					- GetPcaspMissionFolderDaten()			zugefuegt		-
//-					- PrintPcaspMissionFolder()				geaendert		-
//-				 6.08.2014 - B. Fischer										-
//-					- PrintPcaspIndividualWaiver()			geaendert		-
//-				21.08.2014 - B. Fischer										-
//-					- GetPcaspPassportDaten()				zugefuegt		-
//-					- PrintPcaspMissionFolder()				geaendert		-
//-				22.08.2014 - B. Fischer										-
//-					- PrintPcaspMissionFolder()				geaendert		-
//-				10.01.2014 - B. Fischer										-
//-					- PrintPcaspMissionFolder()				geaendert		-
//-					- MyGetFlagstateReq()					zugefuegt		-
//-				 7.10.2014 - B. Fischer										-
//-					- PrintPcaspMissionFolder()				geaendert		-
//-				 9.10.2014 - B. Fischer										-
//-					- PrintPcaspMissionFolder()				geaendert		-
//-				 7.11.2014 - B. Fischer										-
//-					- PrintPcaspMissionFolder()				geaendert		-
//-				20.11.2014 - B. Fischer										-
//-					- PrintPcaspIndividualWaiver()			geaendert		-
//-				24.11.2014 - B. Fischer										-
//-					- PrintPcaspIndividualWaiver()			geaendert		-
//-																			-
//- 			 7.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				18.11.2015 - B. Fischer										-
//-					- zeigePdf()							geaendert		-
//-				 2.05.2016 - B. Fischer										-
//-					- PrintPcaspIndividualWaiver()			geaendert		-
//-				 8.04.2019 - B. Fischer										-
//-					- PrintPcaspMissionFolder()				geaendert		-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
PrintPcaspIndividualWaiver();
PrintPcaspMissionFolder();
MyGetFlagstateReq();
GetPcaspMissionFolderDaten();
GetPcaspPassportDaten();
zeigePdf();
*/

require_once ('lib/PdfFunctions.php');								// Klasse PDF fuer Invoice Details



//---------------------------------------------------------------------------
//- Name		:	PrintPcaspIndividualWaiver								-
//- Descript	:	PDF mit Pcasp Individual Waiver erzeugen				-
//- Args		:	(zeiger) $pdf				- Zeiger auf PDF			-
//-					(int)	 $nMfDsnr			- Mission Folder Datensatz	-
//-					(int)	 $nPcaspId			- PCASP ID					-
//-					(int)	 $nContractRefId	- Contract Ref ID			-
//- Ret-Values	:	(array)	 $aAddPdf			- Array mit Filename, die	-
//-													mit diesem PDF verkettet-
//-													werden muessen			-
//- created		:	17.03.2014 - B. Fischer									-
//- change		:	18.03.2014 - B. Fischer									-
//-						- setContractId() eingebunden						-
//-					 6.08.2014 - B. Fischer									-
//-						- eMail + MobilePhone zugefuegt						-
//-						- Mission im Header gegen Transit ausgetauscht		-
//-					20.11.2014 - B. Fischer									-
//-						- Fehlende Daten im $sTextHeader zugefuegt aus DB	-
//-					24.11.2014 - B. Fischer									-
//-						- via Ports in Text eintragen						-
//-					 2.05.2016 - B. Fischer									-
//-						- $sPmscName zugefuegt (Pmsc gegen So im Text getauscht-
//---------------------------------------------------------------------------

function PrintPcaspIndividualWaiver($pdf, $nMfDsnr, $nPcaspId, $nContractRefId)
{
	$nDefIdx			=  1;										// Default Index
	$nZeile 			=  5;										// Zeilenhoehe
	$nDefLSpPos			= 20;										// Default Spaltenposition Rand Links
	$nTab1				= 30;										// Tab 1 Pos
	$nTab2				= 40;										// Tab 2 Pos
	$nTab3				= 50;										// Tab 3 Pos
	$nDefRSpPos			= 170;										// Default Spaltenposition Rand Rechts
	$nTextNormSize		= 10;										// Normale Schriftgroesse
	$nTextLabelSize		= 12;										// Label Schriftgroesse
	$sSchriftart		= "Times";									// Schriftart
	$aAddPdf			= [];									// Additional PDF Files
	$sTextViaPorts		= "";										// Via Ports Text String

	$pdf->setProgName('PcaspIndividualWaiver');						// Prog.Name fuer Header / Footer setzen
	$pdf->SetTitle('PCASP Individual Waiver');						// PDF Titel
	$pdf->SetSubject('PCASP Individual Waiver');					// PDF Subject

	$aContractDetails = GetContractDataById($nContractRefId);		// Contract Daten aus DB lesen
	$pdf->setContractId($aContractDetails[$nDefIdx]['ContractID']);	// Contract ID merken
	$aContractViaPorts = GetContractViaPorts($nContractRefId);		// Via Ports aus DB lesen
	$aPcaspData = GetPcaspStammdaten(0, $nPcaspId);					// Pcasp Stammdaten aus DB lesen
	$pdf->SetAutoPageBreak(true, 20);								// Page Break setzen
	$pdf->AddPage('P');												// Blank Page erzeugen


//---
//- Variablen fuer Textbloecke zusammenstellen
//---
	$sSmName 	= (trim($aContractDetails[$nDefIdx]['ShipCompany']) != "") ?  $aContractDetails[$nDefIdx]['ShipCompany'] : $aContractDetails[$nDefIdx]['SoName'];
	$sPmscName	= trim($aContractDetails[$nDefIdx]['PmscName']);

	foreach ($aContractViaPorts AS $nContractViaPortsKey => $aContractViaPortsEntry)
	{
		if (($aContractViaPortsEntry['Port'] != "") &&				// Via Port nicht leer
			($aContractViaPortsEntry['Port'] != "none"))			// 		und nicht none
		{
			$nContractViaPortsKey == 1 ? $sTextViaPorts = "via" : "";	// Text eintragen
			$sTextViaPorts .= " ".$aContractViaPortsEntry['Port'].",";	// Port eintragen
		}
	} // foreach

	if ($sTextViaPorts != "")														// Wenn Viaports vorhanden
		$sTextViaPorts = substr($sTextViaPorts, 0, strlen($sTextViaPorts) - 1);		// Letztes Komma wieder entfernen


//---
//- Textbloecke
//---
	$sTextHeader = "In consideration of (i) the sum of USD 10 (the receipt and adequacy of which I hereby acknowledge) and (ii) your allowing me to form part of the Security Personnel on board the M.V. ". $aContractDetails[$nDefIdx]['VesselName'] ." flying the flag of ". $aContractDetails[$nDefIdx]['FlagCountry'] ." (the 'VESSEL') and to make the Transit from ". $aContractDetails[$nDefIdx]['BoardingPoint'] ." to ". $aContractDetails[$nDefIdx]['DropOffPoint'] ." ". $sTextViaPorts ." pursuant to the contract for the provision of security services using designated security equipment (the 'Security Services') made on the 'GUARDCON' or amended form dated ". $aContractDetails[$nDefIdx]['ConcludedByPmsc'] ." between the owners and/ or operators and/or managers of the Vessel as Owners and my employers ". $sPmscName ." as Contractors, I undertake to the Owners as follows:";
	$sTextBlock1 = "This undertaking, and any non- contractual obligation arising out of this undertaking (including , without limitation, questions of the Owner's liability), is governed by the English law. Any dispute arising out of this undertaking is to be decided by the English High Court to the exclusion of the courts or tribunals of any other jurisdiction.";
	$sTextBlock2 = "I acknowledge and agree that, at all times throughout the duration of the voyage       performance of the security services, the Master shall have and retain ultimate responsibility for the safe navigation and overall command of the vessel and that any decisions made by the Master shall be binding on me. I undertake to act upon the instructions of the Master at all times during the Transit. For the avoidance of doubt, nothing in this Clause shall compromise my right of self- defence in accordance with applicable national law.";
	$sTextBlock3 = "I confirm that I have read and understood the Rules for the Use of Force which have been agreed between the Owners and the Contractors to apply during the Transit. I undertake to perform the Security Services always in accordance with such Rules for the Use of Force and all relevant national laws.";
	$sTextBlock4 = "I expressly undertake and agree on behalf of myself, my heirs, executors and assignees forever that the Vessel, its Master, officers and crew, its insures, the Owners and their subsidiaries and/or affiliate companies, the registered owner of the vessel (if not the Owners), and each of their respective directors, employees and agents and any persons permitted by the Master to travel on board the Vessel other than myself and my team (together, the 'Owners Group' shall be under no liability whatsoever to me (or to my heirs, executors and assignees) in respect of loss of life, illness, injury or loss of or damage to personal effects, luggage or other property is caused by the by the negligence of the Owners Group. Accordingly, I expressly agree to assume any and all risks concerning my loss of life, illness, injury and loss of or damage to my personal effects or luggage or other property whilst on board the Vessel and during embarkation and disembarkation.";
	$sTextBlock5 = "The Contractors have insured against the risks, losses and liabilities dealt with in this letter and that to the extent that I or my heirs, executors and assignees may-have a claim arising from my deployment, that claim will be notified and made to the Contractors and not to you or any other member of the Owners Group. I or my heirs, executors and assignees undertake to pay any and all expenses for medical treatment. Maintenance, transportation, repatriation, burial and/or other expenses incurred by reason by my loss of life, illness or injury, whether or not caused by negligence of the Owners Group. To the extent that any of Owners Group are nevertheless held liable by an third party to pay any or all such expenses, I or my heirs, executors and assignees expressly undertake to hold harmless, defend, indemnify and waive all rights of recourse against the Owners` Group for all such expenses.";
	$sTextBlock6 = "I confirm that I and/or the Contractors have arranged appropriate insurance to cover my own personal injury or death compensation and associated medical costs, transportation, repatriation, burial and/or other costs and expenses incurred by reason of my loss of life, illness or injury.";
	$sTextBlock7 = "I warrant my compliance with all quarantine, passport, weapons licensing and other regulations for all ports of call during the Transit and I undertake to hold harmless, defend, indemnify and waive all rights of recourse against the Owners for all additional expenses which they may incur by reason of my non-compliance with this Clause 7, whether negligent or not, including but not limited to additional harbour, tonnage and light dues, fines and expenses arising out of delay or detention of the Vessel.";
	$sTextBlock8 = "If any provision of this undertaking relating to claims for death or personal injury is found to be void or unenforceable, it is my intention and agreement that all other provisions of this undertaking shall remain in full force and effect unless the provisions which are invalid or unenforceable shall substantially affect the rights or obligations granted to, or undertaken by me or any member of the Owners Group relating to my death or personal injury. In such case I confirm my instruction and agreement to replace the invalid or unenforceable term with the following term:";
	$sTextBlock9 = "'The provisions of the Athens Convention relating to the carriage of Passengers and their Luggage by Sea done in Athens on 13 December 1974 (the 'Athens Convention') excluding any Protocols thereto are hereby incorporated to the terms and conditions of this Waiver (but not any Protocols thereto) as if this Waiver were a Contract of Carriage to which the Athens Convention were applicable. For this purpose the person signing hereunder shall be deemed to be a 'passenger' and the contemplated voyage and/or visit shall be deemed to be 'international carriage' as defined in the Athens Convention. In the event of any inconsistency between the terms and conditions of this Waiver and the terms of the Athens Convention, the terms of the Athens Convention shall prevail but without prejudice to the terms and conditions of this Waiver to the extent that they are not so inconsistent.'";
	$sTextBlock10 = "The undersigned further represents and warrants to have read and understood in full the above and has willingly and under no duress agreed to its terms.";


//---
//- Header ausgeben
//---
	$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "INDIVIDUAL WAIVER TO BE SIGNED BY SECURITY PERSONNEL PRIOR TO");
	$pdf->SetY($pdf->GetY() + $pdf->nZeile);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "BOARDING THE VESSEL:");
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));
	$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "To: the Master of M.V. ".$aContractDetails[$nDefIdx]['VesselName']);
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));

	$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
	$pdf->SetXY($nDefLSpPos, $pdf->GetY());
	$pdf->MultiCell(0, $pdf->nZeile, $sTextHeader, 0, 'L', 0);
	$pdf->SetY($pdf->GetY() + $pdf->nZeile);


//---
//- Textbloecke 1 - 8 ausgeben
//---
	for ($i = 1; $i <= 8; $i++)
	{
		$nLine = $pdf->GetY();
		$pdf->SetXY($nTab1, $nLine);
		$pdf->MultiCell(10, $pdf->nZeile, $i.".", 0, 'L', 0);
		$sTmpTxt = "sTextBlock".$i;				// Variable erzeugen
		$pdf->SetXY($nTab2, $nLine);
		$pdf->MultiCell(0, $pdf->nZeile, ${$sTmpTxt}, 0, 'L', 0);
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
	} // for

	$pdf->SetX($nDefLSpPos);
	$pdf->MultiCell(0, $pdf->nZeile, $sTextBlock9, 0, 'L', 0);
	$pdf->SetY($pdf->GetY() + $pdf->nZeile);
	$pdf->SetX($nDefLSpPos);
	$pdf->MultiCell(0, $pdf->nZeile, $sTextBlock10, 0, 'L', 0);
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));


//---
//- PCASP Daten
//---
	$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Family Name:");
	WritePdf($pdf, $nTab3,		$pdf->GetY(), $aPcaspData[$nDefIdx]['FamilyName']);
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));

	$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Given Name:");
	WritePdf($pdf, $nTab3,		$pdf->GetY(), $aPcaspData[$nDefIdx]['GivenNames']);
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));

	$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Phone:");
	WritePdf($pdf, $nTab3,		$pdf->GetY(), $aPcaspData[$nDefIdx]['MobilePhone']);
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));

	$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "eMail:");
	WritePdf($pdf, $nTab3,		$pdf->GetY(), $aPcaspData[$nDefIdx]['EmailAdr']);
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));

	$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Passport No:");
	WritePdf($pdf, $nTab3,		$pdf->GetY(), $aPcaspData[$nDefIdx]['PassportNumber']);
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));

	$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Signature:");
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));
} // PrintPcaspIndividualWaiver()


//---------------------------------------------------------------------------
//- Name		:	PrintPcaspMissionFolder									-
//- Descript	:	PDF mit Pcasp Mission Folder erzeugen					-
//- Args		:	(zeiger) $pdf				- Zeiger auf PDF			-
//-					(int)	 $nMfDsnr			- Mission Folder Datensatz	-
//-					(int)	 $nPcaspId			- PCASP ID					-
//-					(int)	 $nContractRefId	- Contract Ref ID			-
//- Ret-Values	:	(array)	 $aAddPdf			- Array mit Filename, die	-
//-													mit diesem PDF verkettet-
//-													werden muessen			-
//- created		:	25.02.2014 - B. Fischer									-
//- change		:	 7.03.2014 - B. Fischer									-
//-						- $aDefQualiDetails + $aDefSec10 zugefuegt			-
//-					19.03.2014 - B. Fischer									-
//-						- GetPcaspMissionFolderDaten()	eingebunden			-
//-						- Pcasp Rank zugefuegt								-
//-					21.08.2014 - B. Fischer									-
//-						- GetPcaspPassportDaten()	eingebunden				-
//-						- Visa Details gemaess Passport Daten anzeigen		-
//-					22.08.2014 - B. Fischer									-
//-						- Seamansbook + Seamanscard eingebunden				-
//-					10.01.2014 - B. Fischer									-
//-						- PCASP Flagstate requirements eingebunden			-
//-					 7.10.2014 - B. Fischer									-
//-						- Passport (PDF / JPEG) als Add File				-
//-					 9.10.2014 - B. Fischer									-
//-						- Block Signed Waiver zugefuegt						- 
//-					 7.11.2014 - B. Fischer									-
//-						- CV (Lebenslauf) eingebunden						-
//-					 8.04.2019 - B. Fischer									-
//-						- GetMfPcaspDokuData() eingebunden (Auswahl Doku.)	-
//---------------------------------------------------------------------------

function PrintPcaspMissionFolder($pdf, $nMfDsnr, $nPcaspId, $nContractRefId)
{
	$nDefIdx			=  1;										// Default Index
	$nZeile 			=  5;										// Zeilenhoehe
	$nDefLSpPos			= 20;										// Default Spaltenposition Rand Links
	$nDefRSpPos			= 170;										// Default Spaltenposition Rand Rechts
	$nTextNormSize		= 10;										// Normale Schriftgroesse
	$nTextLabelSize		= 12;										// Label Schriftgroesse
	$sSchriftart		= "Arial";									// Schriftart
	$aAddPdf			= [];									// Additional PDF Files

	$nTab2				=  80;
	$nTab3				= 130;
	$nTab4				= 170;


	$pdf->setProgName('PcaspMissionFolder');						// Prog.Name fuer Header / Footer setzen
	$pdf->SetTitle('PCASP Transit Folder');							// PDF Titel
	$pdf->SetSubject('PCASP Transit Folder');						// PDF Subject

	$pdf->SetAutoPageBreak(true, 20);								// Page Break setzen
	$pdf->AddPage('P');												// Blank Page erzeugen


//---
//- PCASP Daten aus DB holen
//---
	$aMissionDoku = GetMfPcaspDokuData($nContractRefId);			// Mission/PCASP Daten aus DB lesen
	$aPcaspData = GetPcaspStammdaten(0, $nPcaspId);					// Immer Pcasp Stammdaten aus DB lesen
	$nPmscId = $aPcaspData[$nDefIdx]['PmscID'];
	$aMfData = GetPcaspMissionFolderDaten($nPcaspId, $nContractRefId);	// Immer Pcasp Mission Folder Daten aus DB lesen
	$aPcaspPass = $aMissionDoku[$nDefIdx]['PassData'] == 1 ? GetPcaspPassportDaten($nPcaspId, $aMfData[$nDefIdx]['PcaspPass']) : [];	// Passdaten aus DB lesen
	$sUploadPath    = "uploads/Client/". $nPmscId ."/PCASP/";		// Upload Path
	$sDocumentPath  = "Documents/Contracts/".$nContractRefId."/";	// Document Path
	$aSmbDetails = $aMissionDoku[$nDefIdx]['SeamansBook'] == 1 ? GetPcaspSmbDetails($nPcaspId, 0) : [];		// SMD Daten aus DB lesen
	$aSmCardDetails = $aMissionDoku[$nDefIdx]['SeamansCard'] == 1 ? GetPcaspSmCardDetails($nPcaspId, 0) : [];		// Seamans Card Daten aus DB lesen
	$aPcaspVisaData = $aMissionDoku[$nDefIdx]['Visa'] == 1 ? GetPcaspVisaDetails($nPcaspId, 0, $aMfData[$nDefIdx]['PcaspPass']) : [];	// Pcasp Visa Daten aus DB lesen
	$aPcaspVacData	= $aMissionDoku[$nDefIdx]['Vaccination'] == 1 ? GetPcaspVaccinationDetails($nPcaspId) : [];	// Pcasp Vaccination Daten aus DB lesen
	$aDefQualiDetails = $aMissionDoku[$nDefIdx]['IntQuali'] == 1 ? GetPcaspFlagQualification($nPmscId, $nPcaspId, 1, 0) : [];	// international Quali
	$aPcaspQualiData = $aMissionDoku[$nDefIdx]['Quali'] == 1 ? GetPcaspQualificationDetails($nPcaspId) : [];			// Pcasp Eigene Qualification Daten aus DB lesen
	$aFlagReq = $aMissionDoku[$nDefIdx]['FlagRequest'] == 1 ? MyGetFlagstateReq() : [];						// Flag requests aus DB lesen


//---
//- Header
//---
	$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "PCASP Information");
	WritePdf($pdf, $nTab3,		$pdf->GetY(), "Contract: ". GetContractIdByContractDbId($nContractRefId));
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));


//---
//- Passport Details
//---
	$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Rank:");
	$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
	WritePdf($pdf, $nTab2,		$pdf->GetY(), $aMfData[$nDefIdx]['PcaspRank']);
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));

	$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Person");
	$pdf->SetY($pdf->GetY() + $pdf->nZeile);
	$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Family Name:");
	$sPicLine = ($pdf->GetY() - $pdf->nZeile);
	WritePdf($pdf, $nTab2,		$pdf->GetY(), $aPcaspData[$nDefIdx]['FamilyName']);
	$pdf->SetY($pdf->GetY() + $pdf->nZeile);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Given Name:");
	$sPicLine = ($pdf->GetY() - $pdf->nZeile);
	WritePdf($pdf, $nTab2,		$pdf->GetY(), $aPcaspData[$nDefIdx]['GivenNames']);
	$pdf->SetY($pdf->GetY() + $pdf->nZeile);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Date of Birth:");
	WritePdf($pdf, $nTab2,		$pdf->GetY(), $aPcaspData[$nDefIdx]['Birthday']);
	$pdf->SetY($pdf->GetY() + $pdf->nZeile);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Place of Birth:");
	WritePdf($pdf, $nTab2,		$pdf->GetY(), $aPcaspData[$nDefIdx]['Birthplace']);
	$pdf->SetY($pdf->GetY() + $pdf->nZeile);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Nationality at Birth:");
	WritePdf($pdf, $nTab2,		$pdf->GetY(), $aPcaspData[$nDefIdx]['BirthNationality']);
	$pdf->SetY($pdf->GetY() + $pdf->nZeile);
	WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Nationality Now:");
	WritePdf($pdf, $nTab2,		$pdf->GetY(), $aPcaspData[$nDefIdx]['NowNationality']);
	$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 2));

	if ($aPcaspData[$nDefIdx]['PicFileName'] != "")												// Wenn Pic vorhanden
		$pdf->Image($sUploadPath.$aPcaspData[$nDefIdx]['PicFileName'], $nTab3, $sPicLine, 0, 30);	// Pic Anzeigen


	if ((is_countable($aPcaspPass) ? count($aPcaspPass) : 0) > 0)
	{
	 	$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
		WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Passport");
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
		$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
		WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Passport number:");
		WritePdf($pdf, $nTab2,		$pdf->GetY(), $aPcaspPass[$nDefIdx]['PassportNumber']);
		$sPassLine = ($pdf->GetY() - $pdf->nZeile);
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
		WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Place Issued:");
		WritePdf($pdf, $nTab2,		$pdf->GetY(), $aPcaspPass[$nDefIdx]['PlaceIssued']);
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
		WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Date Issued:");
		WritePdf($pdf, $nTab2,		$pdf->GetY(), $aPcaspPass[$nDefIdx]['PassDateIssued']);
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
		WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Valid until:");
		WritePdf($pdf, $nTab2,		$pdf->GetY(), $aPcaspPass[$nDefIdx]['PassValidUntil']);
		$pdf->SetY($pdf->GetY() + ($pdf->nZeile * 3));

		$aAddPdf[] = $aPcaspPass[$nDefIdx]['PassFileName'];				// Add PDF merken
	}


//---
//- Signed Waiver
//---
	if ($aMfData[$nDefIdx]['SignedWaiver'] != "")					// Signed Waiver vorhanden ?
		$aAddPdf[] = $aMfData[$nDefIdx]['SignedWaiver'];			// Add PDF merken


//---
//- CV (Lebenslauf)
//---
	if ($aMissionDoku[$nDefIdx]['Curriculum'] == 1)					// Lebenslauf drucken ?
	{
		if ($aPcaspData[$nDefIdx]['CvFileName'] != "")				// CV - Lebenslauf vorhanden ?
			$aAddPdf[] = $aPcaspData[$nDefIdx]['CvFileName'];		// Add PDF merken
	}


//---
//- Pcasp Seamans Book & Card
//---
	if ((is_countable($aSmbDetails) ? count($aSmbDetails) : 0) > 0)									// Nur wenn Daten vorhanden
	{
		$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
		WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Seaman's Discharge Book");
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
		$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
		WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), $aSmbDetails[$nDefIdx]['Smb']);
		WritePdf($pdf, $nTab2,		$pdf->GetY(), "valid from: ".$aSmbDetails[$nDefIdx]['SmbValidFrom']);
		WritePdf($pdf, $nTab3,		$pdf->GetY(), "until: ".$aSmbDetails[$nDefIdx]['SmbUntil']);
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
	}

	if ((is_countable($aSmCardDetails) ? count($aSmCardDetails) : 0) > 0)									// Nur wenn Daten vorhanden
	{
		$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
		WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Seaman's Card");
		$pdf->SetFont($sSchriftart, '', $nTextLabelSize);
		WritePdf($pdf, $nTab2,	$pdf->GetY(), $aSmCardDetails[$nDefIdx]['SmCard']);
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
	}


//---
//- Pcasp Visa Details
//---
	if ((is_countable($aPcaspVisaData) ? count($aPcaspVisaData) : 0) > 0)									// Nur wenn Daten vorhanden
	{
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
		$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
		WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Visa");
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
		$pdf->SetFont($sSchriftart, '', $nTextLabelSize);

		foreach ($aPcaspVisaData AS $aVisaEntry)
		{
			WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), $aVisaEntry['Visa']);
			WritePdf($pdf, $nTab2,		$pdf->GetY(), "valid from: ".$aVisaEntry['VisaValidFrom']);
			WritePdf($pdf, $nTab3,		$pdf->GetY(), "until: ".$aVisaEntry['VisaUntil']);
			$pdf->SetY($pdf->GetY() + $pdf->nZeile);
			$aAddPdf[] = $aVisaEntry['VisaFileName'];				// Add PDF merken
		} // foreach
	}


//---
//- Pcasp Vaccination Details
//---
	if ((is_countable($aPcaspVacData) ? count($aPcaspVacData) : 0) > 0)									// Nur wenn Daten vorhanden
	{
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
		$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
		WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), "Vaccination");
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
		$pdf->SetFont($sSchriftart, '', $nTextLabelSize);

		foreach ($aPcaspVacData AS $aVacEntry)
		{
			WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), $aVacEntry['Vaccination']);
			WritePdf($pdf, $nTab2,		$pdf->GetY(), "valid from: ".$aVacEntry['VacValidFrom']);
			WritePdf($pdf, $nTab3,		$pdf->GetY(), "until: ".$aVacEntry['VacUntil']);
			$pdf->SetY($pdf->GetY() + $pdf->nZeile);
			$aAddPdf[] = $aVacEntry['VacFileName'];					// Add PDF merken
		} // foreach
	}


//---
//- Pcasp Default Qualification Details
//---
	if ((is_countable($aDefQualiDetails) ? count($aDefQualiDetails) : 0) > 0)								// Nur wenn Daten vorhanden
	{
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
		$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
		WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), $aDefQualiDetails[$nDefIdx]['TypBezeichnung']);
		$pdf->SetY($pdf->GetY() + $pdf->nZeile);
		$pdf->SetFont($sSchriftart, '', $nTextLabelSize);

		foreach ($aDefQualiDetails AS $aDefQualiEntry)
		{
			WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), MakeMaxStringLen($aDefQualiEntry['QualiBezeichnung'], 30, " ", true));
			WritePdf($pdf, $nTab2,		$pdf->GetY(), "valid from: ".$aDefQualiEntry['ValidFrom']);
			WritePdf($pdf, $nTab3,		$pdf->GetY(), "until: ".$aDefQualiEntry['Until']);
			$pdf->SetY($pdf->GetY() + $pdf->nZeile);
			$aAddPdf[] = $aDefQualiEntry['QualiFileName'];		// Add PDF merken
		} // foreach
	}


//---
//- Pcasp Eigene Qualification Details
//---
	if ((is_countable($aPcaspQualiData) ? count($aPcaspQualiData) : 0) > 0)								// Nur wenn Daten vorhanden
	{
		$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
		$pdf->SetFont($sSchriftart, '', $nTextLabelSize);

		foreach ($aPcaspQualiData AS $aQualiEntry)
		{
			WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), MakeMaxStringLen($aQualiEntry['Qualification'], 30, " ", true));
			WritePdf($pdf, $nTab2,		$pdf->GetY(), "valid from: ".$aQualiEntry['QualiValidFrom']);
			WritePdf($pdf, $nTab3,		$pdf->GetY(), "until: ".$aQualiEntry['QualiUntil']);
			$pdf->SetY($pdf->GetY() + $pdf->nZeile);
			$aAddPdf[] = $aQualiEntry['QualiFileName'];				// Add PDF merken
		} // foreach
	}


//---
//- Pcasp Flag requirements (Qualifications)
//---
	if ((is_countable($aFlagReq) ? count($aFlagReq) : 0) > 0)										// Flagstate Typen vorhanden
	{
		foreach ($aFlagReq AS $aFlagReqEntry)						// Jeden auswerten
		{
			$aQualiTypStamm = GetQualiTypStamm($nPcaspId, $aFlagReqEntry['ID']);	// Typ Daten einlesen

			if ($aQualiTypStamm[$nDefIdx]['Aktiv'] == 1)			// Typ Aktiv ?
			{
				$aFlagQuali = GetPcaspFlagQualification($nPmscId, $nPcaspId, $aFlagReqEntry['ID']);

				if ((is_countable($aFlagQuali) ? count($aFlagQuali) : 0) > 0)							// Nur wenn Daten vorhanden
				{
					$pdf->SetY($pdf->GetY() + $pdf->nZeile);
					$pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
					WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), $aFlagQuali[$nDefIdx]['TypBezeichnung']);
					$pdf->SetY($pdf->GetY() + $pdf->nZeile);
					$pdf->SetFont($sSchriftart, '', $nTextLabelSize);

					foreach ($aFlagQuali AS $aFlagQualiEntry)		// Alle Flag Typen anzeigen
					{
						WritePdf($pdf, $nDefLSpPos,	$pdf->GetY(), MakeMaxStringLen($aFlagQualiEntry['QualiBezeichnung'], 30, " ", true));
						WritePdf($pdf, $nTab2,		$pdf->GetY(), "valid from: ".$aFlagQualiEntry['ValidFrom']);
						WritePdf($pdf, $nTab3,		$pdf->GetY(), "until: ".$aFlagQualiEntry['Until']);
						$pdf->SetY($pdf->GetY() + $pdf->nZeile);
						$aAddPdf[] = $aFlagQualiEntry['QualiFileName'];			// Add PDF merken
					} // foreach
				}
			}
		} // foreach
	}

	return $aAddPdf;
} // PrintPcaspMissionFolder()


//---------------------------------------------------------------------------
//- Name		:	MyGetFlagstateReq										-
//- Descript	:	Flagstate requirements aus DB lesen						-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array) $aFlagReq		- array mit Flag req			-
//- created		:	29.09.2014 - B. Fischer									-
//- change		:	 1.10.2014 - B. Fischer									-
//-						- Parameter Country ID zugefuegt					-
//---------------------------------------------------------------------------

function MyGetFlagstateReq()
{
	$sSql = "	SELECT		pmt.*
							, lc.flag
				FROM		PcaspMdTypen		AS	pmt
				LEFT JOIN	lov_countries		AS	lc	ON	lc.ID = pmt.CountryID
				WHERE		CountryID > 0
							AND pmt.Aktiv = 1
				ORDER BY	TypBezeichnung
			;";
	//ProtocN("PrintMissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
	$db  		= new db();
	$aFlagReq	= $db->GetDBAssoc($sSql);
	unset($db);

	return 	$aFlagReq;
} // MyGetFlagstateReq()


//---------------------------------------------------------------------------
//- Name		:	GetPcaspMissionFolderDaten								-
//- Descript	:	Mission Folder Daten fuer Pcasp aus DB lesen			-
//- Args		:	(int)	$nContractRefId		- Contract Ref ID			-
//- 				(int)	$nPcaspId			- Pcasp ID					-
//- Ret-Values	:	(array) $aMfData			- array mit Mission F. Daten-
//- created		:	19.03.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetPcaspMissionFolderDaten($nPcaspId, $nContractRefId)
{
	$sSql = "	SELECT		cmf.*
							, pr.PcaspRank			AS	PcaspRank
				FROM		ContractMissionFolder	AS	cmf
				LEFT JOIN	PcaspRank				AS	pr	ON	pr.ID = cmf.PcaspRankID
				WHERE		cmf.ContractRefID = ". $nContractRefId ."
							AND PcaspID = ". $nPcaspId ."
							AND cmf.MfActive = 1
			;";
	//ProtocN("PrintMissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
	$db  		= new db();
	$aMfData	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aMfData;	
} // GetPcaspMissionFolderDaten()


//---------------------------------------------------------------------------
//- Name		:	GetPcaspPassportDaten									-
//- Descript	:	Passdaten des PCASP aus DB lesen						-
//- Args		:	(int)	$nPcaspId			- Pcasp ID					-
//-					(int)	$nPassId			- Pass ID					-
//- Ret-Values	:	(array) $aPcaspPass			- array mit Pass Daten		-
//- created		:	21.08.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetPcaspPassportDaten($nPcaspId, $nPassId)
{
	$sSelPassNr 	= $nPassId == 1 ? "PassportNumber"	: "PassportNumber2";
	$sSelPassFile	= $nPassId == 1 ? "PassFileName"	: "Pass2FileName";
	$sSelPassPlace	= $nPassId == 1 ? "PlaceIssued"		: "PlaceIssued2";
	$sSelPassIssued	= $nPassId == 1 ? "DATE_FORMAT(PassDateIssued, '%d.%m.%Y')"	: "DATE_FORMAT(PassDateIssued2, '%d.%m.%Y')"; 
	$sSelPassValid	= $nPassId == 1 ? "DATE_FORMAT(PassValidUntil, '%d.%m.%Y')"	: "DATE_FORMAT(PassValidUntil2, '%d.%m.%Y')";

	$sSql	= 	"	SELECT		". $sSelPassNr ."		AS PassportNumber
								, ". $sSelPassIssued ." AS PassDateIssued
								, ". $sSelPassValid ."	AS PassValidUntil
								, ". $sSelPassFile ."	AS PassFileName
								, ". $sSelPassPlace ."	AS PlaceIssued

					FROM		PcaspStammdaten
					WHERE		ID = ". $nPcaspId ."
				;";	
	//ProtocN("PrintMissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
	$db  		= new db();
	$aPcaspPass	= $db->GetDBAssoc($sSql);
	unset($db);

	return $aPcaspPass;
} // GetPcaspPassportDaten()


//---------------------------------------------------------------------------
//- Name		:	zeigePdf												-
//- Descript	:	Zeigt die PDF Datei im Acrobat Reader auf dem Bild-		-
//-					schirm an und kann die PDF Datei ebenfalls auf der 		-
//-					Festplatte speichern.									-
//- Args		:	(zeiger) $pdf				- Zeiger auf PDF Object		-
//-					(string) $sMailEmpfaenger	- Mail Empfaenger			-
//-					(int)	 $nContractRefId	- Contract Ref ID			-
//-					(string) $sFileName			- Filename					-
//-					(bool)	 $bSaveFlag			- speichern					-
//- Ret-Values	:	keine (void)											-
//- created		:	26.02.2014 - B. Fischer									-
//-	change		: 	18.11.2015 - B. Fischer									-
//-						- Verzeichnis anlegen, wenn noch nicht vorhanden	-
//---------------------------------------------------------------------------

function zeigePdf($pdf, $sMailEmpfaenger = "", $nContractRefId = 0, $sMfPcaspId = 0, $sMfWeaponId = 0, $sFileName = "", $bSaveFlag = false) 
{
	$sSaveFileName = "";

	if ($bSaveFlag == true)
	{
		$sSavePathName = "Documents/Contracts/".$nContractRefId."/";	// Pfad erzeugen

		if (!is_dir($sSavePathName))									// Wenn Verzeichnis noch nicht vorhanden ...
		{
			if (!mkdir($sSavePathName, 0777, true))						// ... anlegen, rekursiv
				ProtocN("PrintMissionFolder: mkdir Err. SavePathName", $sSavePathName, false, __FUNCTION__, __LINE__, "Err.log");
		}


		if ($sMfPcaspId > 0)											// Pcasp File ?
			$sSaveFileName = "MF_". $sMfPcaspId .".pdf";				// Filename erzeugen
		elseif ($sMfWeaponId > 0)										// Weapon File ?
			$sSaveFileName = "MF_W_". $sMfWeaponId .".pdf";				// Filename erzeugen

		$sFileName = $sSavePathName.$sSaveFileName;						// Pfad + Filename 
		$pdf->Output($sFileName, 'F');									// File speichern
	}
	else
	{
		header("Content-Transfer-Encoding", "binary");
		header("Content-Type: application/pdf");
		header("Pragma: public");
		header("Cache-Control: must-revalidate, post-check=0, pre-check=0");

		$pdf->Output($sFileName, 'I');								// File anzeigen
	}

	return $sSaveFileName;											// Filenamen zurueck
} // zeigePdf()


?>