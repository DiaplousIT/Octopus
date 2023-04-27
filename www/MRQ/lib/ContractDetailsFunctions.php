<?php

//---------------------------------------------------------------------------
//- Name    :   ContractDetailsFunctions.php                                -
//- Descript:   Contract Details Funktionen                                 -
//- created :   24.04.2013 - B. Fischer                                     -
//- change  :    8.05.2013 - B. Fischer                                     -
//-                 - CreateContractDetailsPdf()            geaendert       -
//-             16.05.2013 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              zugefuegt       -
//-                 - ZeichneBlock()                        zugefuegt       -
//-                 - ZeichneCheckBox()                     zugefuegt       -
//-             17.07.2013 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-                 - GetMyPricingData()                    zugefuegt       -
//-                 - CreateContractPricingPdf()            zugefuegt       -
//-             14.03.2014 - B. Fischer                                     -
//-                 - zeigePdf()                            geaendert       -
//-             17.03.2014 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-                 - GetContractData()                     geaendert       -
//-             31.03.2014 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             21.08.2014 - B. Fischer                                     -
//-                 - CreateContractPricingPdf()            geaendert       -
//-             17.09.2014 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             20.11.2014 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             21.11.2014 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             24.11.2014 - B. Fischer                                     -
//-                 - GetContractViaPorts() -> LIB verschoben               -
//-                                                                         -
//-              7.01.2015 - B. Fischer                                     -
//-                 - Umstellung auf MySql                                  -
//-                                                                         -
//-             12.11.2015 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-                 - GetContractData()                     geaendert       -
//-             20.11.2015 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-              8.12.2015 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-              9.12.2015 - B. Fischer                                     -
//-                 - GetContractData()                     geaendert       -
//-                 - CreateContractPrintPdf()              geaendert       -
//-              1.06.2016 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             21.09.2016 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             15.11.2016 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             21.04.2017 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-              8.05.2017 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             19.05.2017 - B. Fischer                                     -
//-                 - GetContractData()                     geaendert       -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             23.05.2017 - B. Fischer                                     -
//-                 - GetContractData()                     geaendert       -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             20.09.2017 - B. Fischer                                     -
//-                 - CreateContractPricingPdf()            geaendert       -
//-             24.11.2017 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             20.04.2018 - B. Fischer                                     -
//-                 - GetContractData()                     geaendert       -
//-              3.05.2018 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-              7.05.2018 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             18.05.2018 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             19.06.2018 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-              9.07.2018 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             20.03.2019 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//-              1.07.2019 - B. Fischer                                     -
//-                 - CreateContractPricingPdf()            geaendert       -
//-                 - CreateContractDetailsPdf()            geaendert       -
//-                 - CreateContractPrintPdf()              geaendert       -
//-             15.02.2021 - B. Fischer                                     -
//-                 - CreateContractPrintPdf()              geaendert       -
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
CreateContractDetailsPdf();
CreateContractPricingPdf();
CreateContractPrintPdf();
GetContractData();
GetContractDetails();
GetContractStatements();
GetMyContractTerms();
GetMyPricingData();
zeigePdf();
*/

require_once ('lib/PdfFunctions.php');                              // Klasse PDF fuer Invoice Details


//---------------------------------------------------------------------------
//- Name        :   CreateContractDetailsPdf                                -
//- Descript    :   PDF mit Contract Details erzeugen                       -
//- Args        :   (zeiger) $pdf           - Zeiger auf PDF                -
//-                 (int)    $nCoId         - Contract DB ID                -
//-                 (int)    $nAddInfoChk   - Kennz. fuer Add Infos         -
//-                 (int)    $nViaPortsChk  - Kennz. fuer Via Ports         -
//-                 (int)    $nStatementChk - Kennz. fuer Statements        -
//-                 (int)    $nTermsChk     - Kennz. fuer Terms             -
//-                 (string) $sComment      - Comment Text                  -
//-                 (int)    $nNotice       - Kennz. fuer Notice History    -
//- Ret-Values  :   keine (void)                                            -
//- created     :   25.04.2013 - B. Fischer                                 -
//- change      :    8.05.2013 - B. Fischer                                 -
//-                     - Statement Label geaendert (Captain Statement)     -
//-                 15.11.2013 - B. Fischer                                 -
//-                     - $nNotice zugefuegt mit Druckroutine               -
//-                 14.03.2014 - B. Fischer                                 -
//-                     - ZeichneLinie() zugefuegt                          -
//-                  1.07.2019 - B. Fischer                                 -
//-                     - Embarkation/Disembarkation in Entry/Exit umbenannt-
//---------------------------------------------------------------------------

function CreateContractDetailsPdf($pdf, $nCoId, $nAddInfoChk, $nViaPortsChk, $nStatementChk, $nTermsChk, $sComment, $nNotice = 0)
{
    $aContractViaPorts = null;
    $aContractStatements = null;
    $aContractTerms = null;
    $aNoticeHistory = null;
    $nDefIdx            =  1;                                       // Default Index
    $nZeile             =  5;                                       // Zeilenhoehe
    $nZeilenPos         =  5 * $nZeile;                             // Zeilenposition
    $nDefLSpPos         = 20;                                       // Default Spaltenposition Rand Links
    $nDefRSpPos         = 170;                                      // Default Spaltenposition Rand Rechts
    $nTextNormSize      = 10;                                       // Normale Schriftgroesse
    $nTextLabelSize     = 12;                                       // Label Schriftgroesse
    $sSchriftart        = "Arial";                                  // Schriftart

    $pdf->SetAutoPageBreak(true, 20);                               // Page Break setzen
    $pdf->AddPage();                                                // Blank Page erzeugen


//---
//- Contract Daten aus DB holen
//---
    $aContractDetails = GetContractDetails($nCoId);                 // Contract Daten aus DB lesen

    if ($nViaPortsChk == 1)                                         // Via Ports angefordert?
    {
        $aContractViaPorts = GetContractViaPorts($nCoId);           // Via Ports aus DB lesen
    }

    if ($nStatementChk == 1)                                        // Statements angefordert ?
    {
        $aContractStatements = GetContractStatements($nCoId);       // Contract Statements aus DB lesen
    }

    if ($nTermsChk == 1)                                            // Terms angefordert ?
    {
        $aContractTerms = GetMyContractTerms($nCoId);               // Contract Terms aus DB lesen
    }

    if ($nNotice == 1)                                              // Notice History angefordert
    {
        $aNoticeHistory = GetNoticeHistory($nCoId, "ASC");          // Notice History Text aus DB lesen
    }


//---
//- Vertragskopf anzeigen
//---
    $nDatenPos = 35;                                                // Pos der Daten

    $pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Contract");
    $nZeilenPos += $nZeile * 2;

    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "ID:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nDatenPos, $nZeilenPos, $aContractDetails[$nDefIdx]['ContractID']);
    $nZeilenPos += $nZeile;

    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Ship:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nDatenPos, $nZeilenPos, $aContractDetails[$nDefIdx]['VesselName']);
    $nZeilenPos += $nZeile;

    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "IMO:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nDatenPos, $nZeilenPos, $aContractDetails[$nDefIdx]['IMO']);


//---
//- Additional Informations
//---
    if ($nAddInfoChk == 1)                                          // Additional Infos gefordert?
    {
        $nDatenPos = 55;                                            // Pos der Daten
        $nZeilenPos += $nZeile * 3;

        $pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
        WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Additional Informations");
        $nZeilenPos += $nZeile * 2;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Other information:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nDatenPos, $nZeilenPos, $aContractDetails[$nDefIdx]['AddInfos']);
        $nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Speed:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nDatenPos, $nZeilenPos, $aContractDetails[$nDefIdx]['AddSpeed']);
        $nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Freeboard:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nDatenPos, $nZeilenPos, $aContractDetails[$nDefIdx]['AddFreeboard']);
    }


//---
//- Boarding Region
//---
    $nDatenPos  = 55;                                               // Pos der Daten
    $nPosTab1   = 90;                                               // Tab 1 Position
    $nPosTab2   = 103;                                              // Tab 2 Position
    $nPosTab3   = 130;                                              // Tab 3 Position
    $nPosTab4   = 155;                                              // Tab 4 Position

    $nZeilenPos += $nZeile * 3;

    $pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Boarding regions");
    $nZeilenPos += $nZeile * 2;

    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "PMSC:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nDatenPos, $nZeilenPos, $aContractDetails[$nDefIdx]['PmscName']);
    $nZeilenPos += $nZeile;

    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Entry Point:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nDatenPos, $nZeilenPos, $aContractDetails[$nDefIdx]['BoardingPoint']);
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nPosTab1, $nZeilenPos, "ETA:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nPosTab2, $nZeilenPos, $aContractDetails[$nDefIdx]['BoardingEta']);
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nPosTab3, $nZeilenPos, "Time (local):");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nPosTab4, $nZeilenPos, $aContractDetails[$nDefIdx]['BoardingEtaTime']);
    $nZeilenPos += $nZeile;

    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Exit Point:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nDatenPos, $nZeilenPos, $aContractDetails[$nDefIdx]['DropOffPoint']);
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nPosTab1, $nZeilenPos, "ETA:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nPosTab2, $nZeilenPos, $aContractDetails[$nDefIdx]['DropOffEta']);
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nPosTab3, $nZeilenPos, "Time (local):");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nPosTab4, $nZeilenPos, $aContractDetails[$nDefIdx]['DropOffEtaTime']);

    $nZeilenPos += $nZeile;
    ZeichneLinie($pdf, $nDefLSpPos, $nZeilenPos, 0.4);


//---
//- Via Ports
//---
    if ($nViaPortsChk == 1)                                         // Via Ports gefordert?
    {
        $nDatenPos  = 35;                                           // Pos der Daten
        $nPosTab1   = 90;                                           // Tab 1 Position
        $nPosTab2   = 103;                                          // Tab 2 Position
        $nPosTab3   = 130;                                          // Tab 3 Position
        $nPosTab4   = 145;                                          // Tab 4 Position

        if ((is_countable($aContractViaPorts) ? count($aContractViaPorts) : 0) > 0)                          // Viaports vorhanden?
        {
            $nZeilenPos += $nZeile * 3;
            $pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
            WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Via Ports");
            $nZeilenPos += $nZeile;

            foreach ($aContractViaPorts AS $aViaEntry)              // Alle Via Ports ausgeben
            {
                $nZeilenPos += $nZeile;
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Port:");
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nDatenPos, $nZeilenPos, $aViaEntry['Port']);
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nPosTab1, $nZeilenPos, "ETA:");
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nPosTab2, $nZeilenPos, $aViaEntry['ViaEta']);
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nPosTab3, $nZeilenPos, "ETD:");
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nPosTab4, $nZeilenPos, $aViaEntry['ViaEtd']);
            } // foreach
        }
    }


//---
//- Statements
//---
    if ($nStatementChk == 1)                                        // Statements gefordert?
    {
        $nDatenPos  = 55;                                           // Pos der Daten
        $nPosTab1   = 76;                                           // Tab 1 Position
        $nPosTab2   = 105;                                          // Tab 2 Position
        $nPosTab3   = 140;                                          // Tab 3 Position
        $nPosTab4   = 161;                                          // Tab 4 Position

        if ((is_countable($aContractStatements) ? count($aContractStatements) : 0) > 0)                        // Contract Statements vorhanden ?
        {
            $nZeilenPos += $nZeile * 3;
            $pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
            WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Captain Statements");
            $nZeilenPos += $nZeile * 2;

            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Captain Boarding");
            WritePdf($pdf, $nPosTab2, $nZeilenPos, "Captain Leaving");
            $nZeilenPos += $nZeile;

            WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Port:");
            WritePdf($pdf, $nDatenPos, $nZeilenPos, "Date:");
            WritePdf($pdf, $nPosTab1, $nZeilenPos, "Time:");
            WritePdf($pdf, $nPosTab2, $nZeilenPos, "Port:");
            WritePdf($pdf, $nPosTab3, $nZeilenPos, "Date:");
            WritePdf($pdf, $nPosTab4, $nZeilenPos, "Time:");

            foreach ($aContractStatements AS $aStateEntry)              // Contract Statements ausgeben
            {
                $nZeilenPos += $nZeile;
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nDefLSpPos, $nZeilenPos, $aStateEntry['CaptBoardPort']);
                WritePdf($pdf, $nDatenPos, $nZeilenPos, $aStateEntry['CaptBoardDate']);
                WritePdf($pdf, $nPosTab1, $nZeilenPos, $aStateEntry['CaptBoardTime']);
                WritePdf($pdf, $nPosTab2, $nZeilenPos, $aStateEntry['CaptLeavePort']);
                WritePdf($pdf, $nPosTab3, $nZeilenPos, $aStateEntry['CaptLeaveDate']);
                WritePdf($pdf, $nPosTab4, $nZeilenPos, $aStateEntry['CaptLeaveTime']);
            } // foreach
        }
    }


//---
//- Terms
//---
    if ($nTermsChk == 1)                                            // Terms gefordert?
    {
        $nDatenPos  = 55;                                           // Pos der Daten
        $nPosTab1   = 76;                                           // Tab 1 Position
        $nPosTab2   = 105;                                          // Tab 2 Position
        $nPosTab3   = 140;                                          // Tab 3 Position
        $nPosTab4   = 161;                                          // Tab 4 Position

        if ((is_countable($aContractTerms) ? count($aContractTerms) : 0) > 0)                             // Contract Terms vorhanden ?
        {
            $nZeilenPos += $nZeile * 3;

            $pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
            WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Specific contract modifications");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);

            foreach ($aContractTerms AS $aTermEntry)                // Contract Terms ausgeben
            {
                $nZeilenPos += $nZeile;
                $sText = DeleteHtmlBR($aTermEntry['ContractTermsText']);
                $pdf->SetXY($nDefLSpPos, $nZeilenPos);
                $pdf->MultiCell(0, $nZeile, $sText, 0, 'L', 0);
                $nZeilenPos = $pdf->GetY();
                $nZeilenPos -= $nZeile;
            } // foreach
        }
        else
        {
            $nZeilenPos += $nZeile * 3;
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "No contract modifications discussed / agreed.");
        }
    }


//---
//- Kommentar
//---
    if ($sComment != "")
    {
        $nZeilenPos += $nZeile * 3;
        $pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
        WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Comment");
        $nZeilenPos += $nZeile;
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        $pdf->SetXY($nDefLSpPos, $nZeilenPos);
        $pdf->MultiCell(0, $nZeile, $sComment, 0, 'L', 0);
        $nZeilenPos = $pdf->GetY();
    }


//---
//- Notice History
//---
    if ($nNotice == 1)
    {
        if ((is_countable($aNoticeHistory) ? count($aNoticeHistory) : 0) > 0)                             // Notice History vorhanden ?
        {
            $nZeilenPos += $nZeile * 3;

            $pdf->SetFont($sSchriftart, 'B', $nTextLabelSize);
            WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Notice History");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);

            foreach ($aNoticeHistory AS $aNoticeHistoryEntry)       // Notice History ausgeben
            {
                $nZeilenPos += $nZeile;
                $sText = DeleteHtmlBR($aNoticeHistoryEntry['NoticeText']);
                $pdf->SetXY($nDefLSpPos, $nZeilenPos);
                $pdf->MultiCell(0, $nZeile, $sText, 0, 'L', 0);
                $nZeilenPos = $pdf->GetY();
                $nZeilenPos -= $nZeile;
            } // foreach
        }
    }
} // CreateContractDetailsPdf()


//---------------------------------------------------------------------------
//- Name        :   CreateContractPricingPdf                                -
//- Descript    :   Contract Pricing als PDF erzeugen                       -
//- Args        :   (zeiger) $pdf               - Zeiger auf PDF            -
//-                 (array)  $aContractDetails  - Contract Daten            -
//-                 (array)  $aPricingData      - Pricing Daten             -
//-                 (int)    $nZeile            - Zeilenhoehe               -
//-                 (string) $sSchriftart       - Schriftart                -
//-                 (int)    $nTextNormSize     - Schriftgroesse            -
//-                 (int)    $nDefLSpPos        - Defauls Spaltenpos Links  -
//- Ret-Values  :   keine (void)                                            -
//- created     :   17.07.2013 - B. Fischer                                 -
//- change      :   21.08.2014 - B. Fischer                                 -
//-                     - Anpassung an neues Proposal                       -
//-                 20.09.2017 - B. Fischer                                 -
//-                     - Teamkosten Layout an Proposal angepasst           -
//-                  1.07.2019 - B. Fischer                                 -
//-                     - Embarkation/Disembarkation in Entry/Exit umbenannt-
//---------------------------------------------------------------------------

function CreateContractPricingPdf($pdf, $aContractDetails, $aPricingData, $nZeile, $sSchriftart, $nTextNormSize, $nDefLSpPos)
{
    global $nPostCurrency;                                          // Nachkommastellen

    $nDefIdx            =  1;                                       // Default Index
    $bFix               = false;                                    // Flag fuer Festpreis
    $nSpalte1           = $nDefLSpPos + 39;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 90;                         // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 122;                        // Pos Spalte 3

    $pdf->setProgName('CreateContractPricingPdf');                  // Prog.Name fuer Header / Footer setzen

    $pdf->SetAutoPageBreak(true, 20);                               // Page Break setzen
    $pdf->AddPage();                                                // Neue Seite
    $nZeilenPos = 30;                                               // Y Pos

    $pdf->SetFont($sSchriftart, 'B', ($nTextNormSize + 2));
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Contract Pricing Details");
    $nZeilenPos += $nZeile * 2;


//---
//- Pricing Header
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Contract: ");
    WritePdf($pdf, $nSpalte1,   $nZeilenPos, $aContractDetails[$nDefIdx]['ContractID']);
    WritePdf($pdf, $nSpalte2,   $nZeilenPos, "Ship: ");
    WritePdf($pdf, $nSpalte3,   $nZeilenPos, $aContractDetails[$nDefIdx]['VesselName']);
    $nZeilenPos += $nZeile;

    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Entry Point: ");
    WritePdf($pdf, $nSpalte1,   $nZeilenPos, $aContractDetails[$nDefIdx]['BoardingPoint']);
    WritePdf($pdf, $nSpalte2,   $nZeilenPos, "Exit: ");
    WritePdf($pdf, $nSpalte3,   $nZeilenPos, $aContractDetails[$nDefIdx]['DropOffPoint']);
    $nZeilenPos += $nZeile * 2;


//---
//- Notice
//---
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Notice: ");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $pdf->SetXY($nSpalte1, $nZeilenPos - 3);
    $pdf->MultiCell(0, $nZeile, $aPricingData[$nDefIdx]['Remarks'], 0, 'L', 0);
//  $nZeilenPos = $pdf->GetY() + ($nZeile * 2);
    $nZeilenPos = $pdf->GetY() + $nZeile;


//---
//- Headline
//---
    $nSpalte1           = $nDefLSpPos + 32;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 118;                        // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 153;                        // Pos Spalte 3
    $nSumSpalte1        =  84;
    $nSumSpalte2        =  97;

    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Summary of costs");
    WritePdf($pdf, $nSpalte3,   $nZeilenPos, "  Total USD");
    $nZeilenPos += $nZeile; // * 2;


    if ($aPricingData[$nDefIdx]['FixCost'] > 0)                     // Festkosten
    {
        $bFix = true;
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos,  $nZeilenPos, "Lump sum Agreement for up to  ". $aPricingData[$nDefIdx]['SecTeamPriceUp2Days'] ."  days");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['FixCost'], $nPostCurrency, ',', '.'), "R");
        $nZeilenPos += $nZeile * 2;
    }


//---
//- Security Team
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Any additional day:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);

    WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Team per day");
    WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
    WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['SecTeamMembersUsd24'], $nPostCurrency, ',', '.'), "R");
    $nZeilenPos += $nZeile;

    WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Stand by rate per day");
    WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
    WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['SecTeamStandByMemberUsd24'], $nPostCurrency, ',', '.'), "R");
    $nZeilenPos += $nZeile;

    WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Total");
    WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nSumSpalte2, $nZeilenPos, number_format($aPricingData[$nDefIdx]['SecTeamSum'], $nPostCurrency, ',', '.'), "R");

    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $nZeilenPos += $nZeile * 2;


//---
//- Mobilisation
//---
    if ($bFix == false)
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Entry:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        if ($aPricingData[$nDefIdx]['MobiliTravel'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Travel to airport");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['MobiliTravel'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['MobiliFlight'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Flight charges");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['MobiliFlight'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['MobiliHotel'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Hotel charges");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['MobiliHotel'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['MobiliVisa'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Visa charges");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['MobiliVisa'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['MobiliFees'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Fees Authorities");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['MobiliFees'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['MobiliAgency'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Agency fees");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['MobiliAgency'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['MobiliTransport'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Transport from port to on board");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['MobiliTransport'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['MobiliCustoms'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Customs dues");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['MobiliCustoms'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['MobiliOther'])
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Other cost");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['MobiliOther'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $nZeilenPos, number_format($aPricingData[$nDefIdx]['MobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $nZeilenPos += $nZeile * 2;
    }

//---
//- Demobilisation
//---
    if ($bFix == false)
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Exit:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        if ($aPricingData[$nDefIdx]['DemobiliTravel'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Travel to airport");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['DemobiliTravel'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['DemobiliFlight'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Flight charges");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['DemobiliFlight'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['DemobiliHotel'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Hotel charges");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['DemobiliHotel'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['DemobiliVisa'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Visa charges");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['DemobiliVisa'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['DemobiliFees'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Fees Authorities");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['DemobiliFees'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['DemobiliAgency'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Agency fees");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['DemobiliAgency'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['DemobiliTransport'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Transport at the port to on board");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['DemobiliTransport'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['DemobiliCustoms'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Customs dues");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['DemobiliCustoms'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        if ($aPricingData[$nDefIdx]['DemobiliOther'] > 0)
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Other cost");
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx]['DemobiliOther'], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }

        WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $nZeilenPos, number_format($aPricingData[$nDefIdx]['DemobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $nZeilenPos += $nZeile * 2;
    }


//---
//- Other cost
//---
    if ($bFix == false)
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        for ($i = 1; $i <= 6; $i++)
        {
            $sTextFeld  = "Other".$i."Text";
            $sValueFeld = "Other".$i;

            if (($aPricingData[$nDefIdx][$sTextFeld] != "") &&
                ($aPricingData[$nDefIdx][$sValueFeld] != ""))
            {
                WritePdf($pdf, $nSpalte1,    $nZeilenPos, $aPricingData[$nDefIdx][$sTextFeld]);
                WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx][$sValueFeld], $nPostCurrency, ',', '.'), "R");
                $nZeilenPos += $nZeile;
            }
        } // for

        WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Total");
        WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $nZeilenPos, number_format($aPricingData[$nDefIdx]['OtherSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $nZeilenPos += $nZeile * 2;
    }


//---
//- Time Related Other cost
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Time related");
    $nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "other cost:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);

    for ($i = 1; $i <= 6; $i++)
    {
        $sTextFeld  = "TrOther".$i."Text";
        $sValueFeld = "TrOther".$i;

        if (($aPricingData[$nDefIdx][$sTextFeld] != "") &&
            ($aPricingData[$nDefIdx][$sValueFeld] != ""))
        {
            WritePdf($pdf, $nSpalte1,    $nZeilenPos, $aPricingData[$nDefIdx][$sTextFeld]);
            WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $nZeilenPos, number_format($aPricingData[$nDefIdx][$sValueFeld], $nPostCurrency, ',', '.'), "R");
            $nZeilenPos += $nZeile;
        }
    } // for

    WritePdf($pdf, $nSpalte1,    $nZeilenPos, "Total");
    WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nSumSpalte2, $nZeilenPos, number_format($aPricingData[$nDefIdx]['TrOtherSum'], $nPostCurrency, ',', '.'), "R");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $nZeilenPos += $nZeile * 2;


//---
//- Final alteration
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Final alteration");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nSpalte1,    $nZeilenPos, $aPricingData[$nDefIdx]['FinalAddText1']);
    WritePdf($pdf, $nSpalte2,    $nZeilenPos, "USD");
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nSumSpalte2, $nZeilenPos, number_format($aPricingData[$nDefIdx]['FinalAddSum1'], $nPostCurrency, ',', '.'), "R");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $nZeilenPos += $nZeile * 2;


//---
//- Tax
//---
    $sTaxExemption = trim($aPricingData[$nDefIdx]['TaxExemption']);

    if ($sTaxExemption != "")
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Tax exemption:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1, $nZeilenPos, $sTaxExemption);
        $nZeilenPos += $nZeile;
    }
    else
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Tax:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $nZeilenPos, $aPricingData[$nDefIdx]['TaxDutyText']);
        WritePdf($pdf, $nSpalte2,    $nZeilenPos, $aPricingData[$nDefIdx]['TaxDutyPercent']." %");
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $nZeilenPos, number_format($aPricingData[$nDefIdx]['TaxDutySum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $nZeilenPos += $nZeile;
    }


//---
//- Grand Total
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Grand Total:");
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nSumSpalte2, $nZeilenPos, number_format($aPricingData[$nDefIdx]['GrandTotal'], $nPostCurrency, ',', '.'), "R");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $nZeilenPos += $nZeile * 2;


//---
//- Pricing Footer
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Comment:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);

    WritePdf($pdf, $nSpalte1,    $nZeilenPos, "The above is NO PRELIMINARY INVOICE.");
    $nZeilenPos += $nZeile;

    WritePdf($pdf, $nSpalte1,    $nZeilenPos, "The above proposal does not bind the PMSC until finally confirmed from either side.");
    $nZeilenPos += $nZeile;
} // CreateContractPricingPdf()


//---------------------------------------------------------------------------
//- Name        :   CreateContractPrintPdf                                  -
//- Descript    :   Contract als PDF erzeugen                               -
//- Args        :   (zeiger) $pdf           - Zeiger auf PDF                -
//-                 (int)    $nCoId         - Contract ID                   -
//-                 (int)    $nCDbId        - Contract DB ID                -
//- Ret-Values  :   keine (void)                                            -
//- created     :   16.07.2013 - B. Fischer                                 -
//- change      :   17.07.2013 - B. Fischer                                 -
//-                     - Ausgabe des Wasserzeichens 'draft' zugefuegt,     -
//-                         wenn Contract nicht komplett concluded          -
//-                     - Specific Terms werden im Anschluss an den Contract-
//-                         mit ausgegeben.                                 -
//-                 17.03.2014 - B. Fischer                                 -
//-                     - Block 7. With Firearms ankreuzen mit Daten aus DB -
//-                     - Block Praeamble zugefuegt                         -
//-                 31.03.2014 - B. Fischer                                 -
//-                     - Abschlussclausel auf neues Blatt                  -
//-                     - setProgName() eingebunden                         -
//-                     - setContractId() eingebunden                       -
//-                 17.09.2014 - B. Fischer                                 -
//-                     - SoOperations (Block 20) +                         -
//-                         PmscOperations (Block 21) eingebunden           -
//-                 20.11.2014 - B. Fischer                                 -
//-                     - Ship Adresse als Rechnungsempfaenger, wenn        -
//-                         vorhanden in Box 3                              -
//-                 21.11.2014 - B. Fischer                                 -
//-                     - Schriftart von 12 -> 10 Pixel geaendert           -
//-                     - MakeMaxStringLen() eingebunden                    -
//-                 24.03.2015 - B. Fischer                                 -
//-                     - Box 15 Textaenderung                              -
//-                 12.11.2015 - B. Fischer                                 -
//-                     - Block 20 + 21 geaendert (Komplette Adresse +      -
//-                         Ansprechpartner/Tel.                            -
//-                     - Block 3 Charterer wenn vorhanden, sonst Shipowner -
//-                     - Phone + Email in Box 20 + 21 zugefuegt            -
//-                     - Box 3 nur Charterer oder Stammdaten, nicht mehr   -
//-                         Rechnungsempfaenger (Aend. v. 20.11.14 retour)  -
//-                 20.11.2015 - B. Fischer                                 -
//-                     - Box 20 + 21 eMail in einzelne Zeile aufgeteilt    -
//-                  8.12.2015 - B. Fischer                                 -
//-                     - Ausgabe der Praeamble in MultiCell geaendert      -
//-                     - Signature Text geaendert                          -
//-                  9.12.2015 - B. Fischer                                 -
//-                     - Box 20 Operations wird mit Userdaten gefüllt      -
//-                  1.06.2016 - B. Fischer                                 -
//-                     - Bugfix Charterer Country wurde nicht angezeigt    -
//-                 21.09.2016 - B. Fischer                                 -
//-                     - GetGuardconSpecialData() Box 3,4, 20 eingebunden  -
//-                 15.11.2016 - B. Fischer                                 -
//-                     - GetGuardconSpecialData() Box 10 zugefuegt         -
//-                 21.04.2017 - B. Fischer                                 -
//-                     - GetGuradconSpecialData() Box 5 zugefuegt          -
//-                  8.05.2017 - B. Fischer                                 -
//-                     - GetGuradconSpecialData() Box 8 + 9 zugefuegt      -
//-                 17.05.2017 - B. Fischer                                 -
//-                     - Box 3 GuardName, GuardStreet, GuardZip, GuardTown -
//-                          GuardCountry zugefuegt                         -
//-                 23.05.2017 - B. Fischer                                 -
//-                     - Box 3 ShipGuardCo zugefuegt                       -
//-                 24.11.2017 - B. Fischer                                 -
//-                     - Box 3 Daten alternativ aus ContractAltGuardconB3  -
//-                  3.05.2018 - B. Fischer                                 -
//-                     - GetGuardconAdrBox20() eingebunden (Box 20)        -
//-                  7.05.2018 - B. Fischer                                 -
//-                     - Daten aus GetChartererById() zur wenn vorhanden   -
//-                     - Daten aus GetGuardconAdrBox20() zur wenn vorhanden-
//-                 18.05.2018 - B. Fischer                                 -
//-                     - $sPraeamble geaendert                             -
//-                 19.06.2018 - B. Fischer                                 -
//-                     - Block 15 - Name of Recipient + Address geaendert  -
//-                     - Block 20 - Name mit Zeilenumbruch                 -
//-                  9.07.2018 - B. Fischer                                 -
//-                     - Zeilenumbruch bei Box3NameLine1 + ChartererName2  -
//-                 20.03.2019 - B. Fischer                                 -
//-                     - SplitEmailAdress() eingebunden                    -
//-                  1.07.2019 - B. Fischer                                 -
//-                     - Embarkation/Disembarkation in Entry/Exit umbenannt-
//-                 15.02.2021 - B. Fischer                                 -
//-                     - Block 10 Anzeige Degree mit utf8_decode()         -
//---------------------------------------------------------------------------

function CreateContractPrintPdf($pdf, $sCoId, $nCDbId)
{
    $aPmscAdress = [];
    $nDefIdx            =  1;                                       // Default Index
    $nZeile             =  5;                                       // Zeilenhoehe
    $nZeilenPos         =  5 * $nZeile;                             // Zeilenposition
    $nDefLSpPos         = 20;                                       // Default Spaltenposition Rand Links
    $nDefRSpPos         = 170;                                      // Default Spaltenposition Rand Rechts
    $nBlockLinks        = 21;                                       // StartPos Linker Block
    $nZeileBL           = 10;                                       // Zeilenpos Block Links
    $nBlockRechts       = 105;                                      // StartPos Rechter Block
    $nZeileBR           = 10;                                       // Zeilenpos Block Rechts
    $nBlockLStartX      = 20;
    $nBlockRStartX      = 104;
    $nBlockREndX        = 190;
    $nTextNormSize      = 10;                                       // Normale Schriftgroesse 10
    $nTextLabelSize     = 10;                                       // Label Schriftgroesse
    $sSchriftart        = "Times";                                  // Schriftart Arial


//---
//- Contract Daten aus DB holen
//---
    $aContractDetails = GetContractData($nCDbId);                   // Contract Daten aus DB lesen
    $aGuardconSpecialData = GetGuardconSpecialData($nCDbId);        // Guardcon Special aus DB lesen
    $nCtrStatWithdrawn      = ($aContractDetails[$nDefIdx]['Withdrawn'] != "")          ? true  : false;
    $nCtrStatDeclineBySo    = ($aContractDetails[$nDefIdx]['DeclinedBySo'] != "")       ? true  : false;
    $nCtrStatDeclideByPmsc  = ($aContractDetails[$nDefIdx]['DeclinedByPmsc'] != "")     ? true  : false;
    $nCtrStatConcludeByPmsc = ($aContractDetails[$nDefIdx]['ConcludedByPmsc'] != "")    ? true  : false;
    $nCtrStatConcludeBySo   = ($aContractDetails[$nDefIdx]['ConcludedBySo'] != "")      ? true  : false;

    $pdf->setProgName('CreateContractPrintPdf');                    // Prog.Name fuer Header / Footer setzen
    $pdf->setContractId("PART 1. ".$aContractDetails[$nDefIdx]['ContractID']);  // Contract ID merken


//---
//- Wasserzeichen - Draft, wenn nicht komplett concluded
//---
    if (($nCtrStatConcludeByPmsc == false) || ($nCtrStatConcludeBySo == false))
        $pdf->setWithWatermark(1);


    $pdf->SetAutoPageBreak(true, 20);                               // Page Break setzen
    $pdf->AddPage();                                                // Blank Page erzeugen


//---
//- Vertragskopf anzeigen
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, 0, $nZeilenPos, "SINGLE TRANSIT CONTRACT", "C");
    $nZeilenPos += $nZeile;
    WritePdf($pdf, 0, $nZeilenPos, "ON THE BASIS OF GUARDCON 2012", "C");
    $nZeilenPos += $nZeile;
    WritePdf($pdf, 0, $nZeilenPos, "- Contract for the employment of security guards on vessels -", "C");
    $nZeilenPos += $nZeile * 2;


//---
//- Contract Bloecke / Daten anzeigen
//---
    $nZeileBL = $nZeilenPos;
    $nZeileBR = $nZeilenPos;
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);


//---
//- Block 1
//---
    $nBlockLStartY = $nZeileBL - 3;

    WritePdf($pdf, $nBlockLinks, $nZeileBL, "1. Place and date of Contract:");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "Bremen, ".$aContractDetails[$nDefIdx]['ConcludedByPmsc']);
    $nZeileBL += $nZeile;


//---
//- Block 2
//---
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "2. Date of commencement of Contract");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "(Cl. 2 and 30): ". $aContractDetails[$nDefIdx]['ConcludedByPmsc']);
    $nZeileBR += $nZeile;


    $nBlockEndY = ZeichneBlock($pdf, $nBlockLStartX, $nBlockLStartY, $nBlockRStartX, $nBlockREndX, $nZeileBL, $nZeileBR, $nZeile, true);
    $nZeileBL = $nZeileBR = $nBlockEndY;


//---
//- Block 3
//---
//  1. Daten aus Admin Tool
//  2. Daten aus ContractAltGuardconB3 (im Contract)
//  3. Daten aus ShipManager -> Ships (Guardcon Adress)
//  4. Daten aus Charterer (Contract) --- wird nicht mehr benoetigt
//  5. Keine Daten, dann ShipManager Stammdaten nehmen

    WritePdf($pdf, $nBlockLinks, $nZeileBL, "3. Owners (Cl. 1 and 14):");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "(i) Name: ");
    $nZeileBL += $nZeile;

    $aCharterer = GetChartererById($aContractDetails[$nDefIdx]['ChartererID'], $aContractDetails[$nDefIdx]['GuardconBox3Typ'], $aContractDetails[$nDefIdx]['GuardconBox3ID']);  // Charter Adresse ermitteln


//---
//- 1 - Daten aus Admin Tool
//---
    if (((is_countable($aGuardconSpecialData) ? count($aGuardconSpecialData) : 0) > 0) &&
        (($aGuardconSpecialData[$nDefIdx]['Box3NameLine1']   != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box3NameLine2']   != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box3OfficeLine1'] != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box3OfficeLine2'] != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box3OfficeLine3'] != "")))
    {
        $aShipGuardName = MakeMaxStringLen(mb_convert_encoding($aGuardconSpecialData[$nDefIdx]['Box3NameLine1'], 'ISO-8859-1'), 50, " ", true, true);

        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aShipGuardName[0]);
        $nZeileBL += $nZeile;

        if (trim($aShipGuardName[1]) != "")
        {
            WritePdf($pdf, $nBlockLinks, $nZeileBL, $aShipGuardName[1]);
            $nZeileBL += $nZeile;
        }

        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aGuardconSpecialData[$nDefIdx]['Box3NameLine2']);
        $nZeileBL += $nZeile;
        WritePdf($pdf, $nBlockLinks, $nZeileBL, "(ii) Place of registered office: ");
        $nZeileBL += $nZeile;
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aGuardconSpecialData[$nDefIdx]['Box3OfficeLine1']);
        $nZeileBL += $nZeile;
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aGuardconSpecialData[$nDefIdx]['Box3OfficeLine2']);
        $nZeileBL += $nZeile;
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aGuardconSpecialData[$nDefIdx]['Box3OfficeLine3']);
        $nZeileBL += $nZeile;
    }
    else
    {
//---
//- 2 - Daten aus ContractAltGuardconB3
//---
        if (($aContractDetails[$nDefIdx]['GuardconBox3Typ'] == 2) &&
            (((is_countable($aCharterer) ? count($aCharterer) : 0) > 0) &&
            (($aCharterer[$nDefIdx]['ChartererName']   != "") ||
            ($aCharterer[$nDefIdx]['ChartererName2']   != "") ||
            ($aCharterer[$nDefIdx]['Town']   != "") ||
            ($aCharterer[$nDefIdx]['ZipCode'] != "") ||
            ($aCharterer[$nDefIdx]['Street'] != "") ||
            ($aCharterer[$nDefIdx]['Box3OfficeLine3'] != ""))))
        {
            $aShipGuardName = MakeMaxStringLen(mb_convert_encoding($aCharterer[$nDefIdx]['ChartererName'], 'ISO-8859-1'), 50, " ", true, true);

            WritePdf($pdf, $nBlockLinks, $nZeileBL, $aShipGuardName[0]);
            $nZeileBL += $nZeile;

            if (trim($aShipGuardName[1]) != "")
            {
                WritePdf($pdf, $nBlockLinks, $nZeileBL, $aShipGuardName[1]);
                $nZeileBL += $nZeile;
            }

            $aShipGuardName2    = MakeMaxStringLen(mb_convert_encoding($aCharterer[$nDefIdx]['ChartererName2'], 'ISO-8859-1'), 50, " ", true, true);

            WritePdf($pdf, $nBlockLinks, $nZeileBL, $aShipGuardName2[0]);
            $nZeileBL += $nZeile;

            if (trim($aShipGuardName2[1]) != "")
            {
                WritePdf($pdf, $nBlockLinks, $nZeileBL, $aShipGuardName2[1]);
                $nZeileBL += $nZeile;
            }

            WritePdf($pdf, $nBlockLinks, $nZeileBL, "(ii) Place of registered office: ");
            $nZeileBL += $nZeile;
            WritePdf($pdf, $nBlockLinks, $nZeileBL, $aCharterer[$nDefIdx]['Street']);
            $nZeileBL += $nZeile;
            WritePdf($pdf, $nBlockLinks, $nZeileBL, $aCharterer[$nDefIdx]['ZipCode']." ".$aCharterer[$nDefIdx]['Town']);
            $nZeileBL += $nZeile;
            WritePdf($pdf, $nBlockLinks, $nZeileBL, $aCharterer[$nDefIdx]['Country']);
            $nZeileBL += $nZeile;
        }
//---
//- 3 - Daten aus ShipManager -> Ships
//---
        elseif (($aContractDetails[$nDefIdx]['ShipGuardName']       != "") ||
                ($aContractDetails[$nDefIdx]['ShipGuardCo']         != "") ||
                ($aContractDetails[$nDefIdx]['ShipGuardStreet']     != "") ||
                ($aContractDetails[$nDefIdx]['ShipGuardZip']        != "") ||
                ($aContractDetails[$nDefIdx]['ShipGuardTown']       != "") ||
                ($aContractDetails[$nDefIdx]['ShipGuardCountry']    != ""))
        {
            $aShipGuardName = MakeMaxStringLen(mb_convert_encoding($aContractDetails[$nDefIdx]['ShipGuardName'], 'ISO-8859-1'), 50, " ", true, true);
            $aShipGuardCo   = MakeMaxStringLen(mb_convert_encoding($aContractDetails[$nDefIdx]['ShipGuardCo'], 'ISO-8859-1'), 50, " ", true, true);

            WritePdf($pdf, $nBlockLinks, $nZeileBL, $aShipGuardName[0]);
            $nZeileBL += $nZeile;

            if (trim($aShipGuardName[1]) != "")
            {
                WritePdf($pdf, $nBlockLinks, $nZeileBL, $aShipGuardName[1]);
                $nZeileBL += $nZeile;
            }

            WritePdf($pdf, $nBlockLinks, $nZeileBL, $aShipGuardCo[0]);
            $nZeileBL += $nZeile;

            if (trim($aShipGuardCo[1]) != "")
            {
                WritePdf($pdf, $nBlockLinks, $nZeileBL, $aShipGuardCo[1]);
                $nZeileBL += $nZeile;
            }

            WritePdf($pdf, $nBlockLinks, $nZeileBL, "(ii) Place of registered office: ");
            $nZeileBL += $nZeile;
            WritePdf($pdf, $nBlockLinks, $nZeileBL, $aContractDetails[$nDefIdx]['ShipGuardZip']." ".$aContractDetails[$nDefIdx]['ShipGuardTown']);
            $nZeileBL += $nZeile;
            WritePdf($pdf, $nBlockLinks, $nZeileBL, $aContractDetails[$nDefIdx]['ShipGuardStreet']);
            $nZeileBL += $nZeile;
            WritePdf($pdf, $nBlockLinks, $nZeileBL, $aContractDetails[$nDefIdx]['ShipGuardCountry']);
            $nZeileBL += $nZeile;
        }
        else
        {
//---
//- 4 - Daten aus Charterer (Contract) --- wird nicht mehr benoetigt
//---
            if (($aContractDetails[$nDefIdx]['ChartererID'] != 0) &&            // Charterer Anschrift anzeigen
                ((is_countable($aCharterer) ? count($aCharterer) : 0) > 0))                                       // wenn Charterer Daten vorhanden
            {
                WritePdf($pdf, $nBlockLinks, $nZeileBL, $aCharterer[$nDefIdx]['ChartererName']);
                $nZeileBL += $nZeile;

                $sAdress =  $aCharterer[$nDefIdx]['ZipCode']." ".$aCharterer[$nDefIdx]['Town'].", ".$aCharterer[$nDefIdx]['Street'];
                $aAdress  = MakeMaxStringLen($sAdress, 50, " ", true, true);

                WritePdf($pdf, $nBlockLinks, $nZeileBL, "(ii) Place of registered office: ");
                $nZeileBL += $nZeile;
                WritePdf($pdf, $nBlockLinks, $nZeileBL, $aAdress[0]);
                $nZeileBL += $nZeile;

                if (trim($aAdress[1]) != "")
                {
                    WritePdf($pdf, $nBlockLinks, $nZeileBL, $aAdress[1]);
                    $nZeileBL += $nZeile;
                }

                WritePdf($pdf, $nBlockLinks, $nZeileBL, $aCharterer[$nDefIdx]['Country']);
            }
            else                                                        // Ship Owner Anschrift anzeigen
            {
//---
//- 5 - Keine Daten, dann ShipManager Stammdaten nehmen
//---
                $sCompanyName   = $aContractDetails[$nDefIdx]['SoName'];
                $sCompanyCOName = "";
                $sZipCode       = $aContractDetails[$nDefIdx]['SoZip'];
                $sTown          = $aContractDetails[$nDefIdx]['SoTown'];
                $sStreet        = $aContractDetails[$nDefIdx]['SoStreet']." ".$aContractDetails[$nDefIdx]['SoHouseNo'];
                $sCountry       = $aContractDetails[$nDefIdx]['SoCountry'];
                $aCompanyName   = MakeMaxStringLen($sCompanyName, 50, " ", true, true);
                $aCompanyCOName = MakeMaxStringLen($sCompanyCOName, 50, " ", true, true);

                WritePdf($pdf, $nBlockLinks, $nZeileBL, $aCompanyName[0]);
                $nZeileBL += $nZeile;

                if (trim($aCompanyName[1]) != "")
                {
                    WritePdf($pdf, $nBlockLinks, $nZeileBL, $aCompanyName[1]);
                    $nZeileBL += $nZeile;
                }

                WritePdf($pdf, $nBlockLinks, $nZeileBL, $aCompanyCOName[0]);
                $nZeileBL += $nZeile;

                if (trim($aCompanyCOName[1]) != "")
                {
                    WritePdf($pdf, $nBlockLinks, $nZeileBL, $aCompanyCOName[1]);
                    $nZeileBL += $nZeile;
                }

                $sAdress =  $sZipCode." ".$sTown.", ".$sStreet;
                $aAdress  = MakeMaxStringLen($sAdress, 50, " ", true, true);

                WritePdf($pdf, $nBlockLinks, $nZeileBL, "(ii) Place of registered office: ");
                $nZeileBL += $nZeile;
                WritePdf($pdf, $nBlockLinks, $nZeileBL, $aAdress[0]);
                $nZeileBL += $nZeile;

                if (trim($aAdress[1]) != "")
                {
                    WritePdf($pdf, $nBlockLinks, $nZeileBL, $aAdress[1]);
                    $nZeileBL += $nZeile;
                }

                WritePdf($pdf, $nBlockLinks, $nZeileBL, $sCountry);
            }
        }
    }
    $nZeileBL += $nZeile;


//---
//- Block 4
//---
    $aPmscName   = MakeMaxStringLen($aContractDetails[$nDefIdx]['PmscName'], 50, " ", true, true);

    WritePdf($pdf, $nBlockRechts, $nZeileBR, "4. Contractors (Cl. 1)");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "(i) Name: ");
    $nZeileBR += $nZeile;

    if (((is_countable($aGuardconSpecialData) ? count($aGuardconSpecialData) : 0) > 0) &&
        (($aGuardconSpecialData[$nDefIdx]['Box4NameLine1']   != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box4NameLine2']   != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box4OfficeLine1'] != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box4OfficeLine2'] != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box4OfficeLine3'] != "")))
    {
        WritePdf($pdf, $nBlockRechts, $nZeileBR, $aGuardconSpecialData[$nDefIdx]['Box4NameLine1']);
        $nZeileBR += $nZeile;
        WritePdf($pdf, $nBlockRechts, $nZeileBR, $aGuardconSpecialData[$nDefIdx]['Box4NameLine2']);
        $nZeileBR += $nZeile;
        WritePdf($pdf, $nBlockRechts, $nZeileBR, "(ii) Place of registered office:");
        $nZeileBR += $nZeile;
        WritePdf($pdf, $nBlockRechts, $nZeileBR, $aGuardconSpecialData[$nDefIdx]['Box4OfficeLine1']);
        $nZeileBR += $nZeile;
        WritePdf($pdf, $nBlockRechts, $nZeileBR, $aGuardconSpecialData[$nDefIdx]['Box4OfficeLine2']);
        $nZeileBR += $nZeile;
        WritePdf($pdf, $nBlockRechts, $nZeileBR, $aGuardconSpecialData[$nDefIdx]['Box4OfficeLine3']);
        $nZeileBR += $nZeile;
    }
    else
    {
        WritePdf($pdf, $nBlockRechts, $nZeileBR, $aPmscName[0]);
        $nZeileBR += $nZeile;

        if (trim($aPmscName[1]) != "")
        {
            WritePdf($pdf, $nBlockRechts, $nZeileBR, $aPmscName[1]);
            $nZeileBR += $nZeile;
        }
        else
            $nZeileBR += $nZeile;

        WritePdf($pdf, $nBlockRechts, $nZeileBR, "(ii) Place of registered office:");
        $nZeileBR += $nZeile;

        $sPmscAdress = $aContractDetails[$nDefIdx]['PmscTown'].", ".$aContractDetails[$nDefIdx]['PmscZip'].", ".$aContractDetails[$nDefIdx]['PmscStreet']." ".$aContractDetails[$nDefIdx]['PmscHouseNo'];
        $aPmscAdress  = MakeMaxStringLen($sPmscAdress, 50, " ", true, true);

        WritePdf($pdf, $nBlockRechts, $nZeileBR, $aPmscAdress[0]);
        $nZeileBR += $nZeile;

        if (trim($aPmscAdress[1]) != "")
        {
            WritePdf($pdf, $nBlockRechts, $nZeileBR, $aPmscAdress[1]);
            $nZeileBR += $nZeile;
        }

        WritePdf($pdf, $nBlockRechts, $nZeileBR, $aContractDetails[$nDefIdx]['PmscCountry']);
        $nZeileBR += $nZeile;
    }

    $nBlockEndY = ZeichneBlock($pdf, $nBlockLStartX, $nBlockLStartY, $nBlockRStartX, $nBlockREndX, $nZeileBL, $nZeileBR, $nZeile, false);
    $nZeileBL = $nZeileBR = $nBlockEndY;


//---
//- Block 5
//---
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "5. Vessel (name and details) (or as per");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "Instruction Notice) (Cl. 1)");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "(i) Name: ".$aContractDetails[$nDefIdx]['VesselName']);
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "(ii) IMO Number: ".$aContractDetails[$nDefIdx]['IMO']);
    $nZeileBL += $nZeile;

    if (((is_countable($aGuardconSpecialData) ? count($aGuardconSpecialData) : 0) > 0) &&
        ($aGuardconSpecialData[$nDefIdx]['Box5BIClub'] != ""))
        WritePdf($pdf, $nBlockLinks, $nZeileBL, "(iii) P&I Club:".$aGuardconSpecialData[$nDefIdx]['Box5BIClub']);
    else
        WritePdf($pdf, $nBlockLinks, $nZeileBL, "(iii) P&I Club:".$aContractDetails[$nDefIdx]['PuIClub']);
    $nZeileBL += $nZeile;


//---
//- Block 6
//---
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "6. Single Transit");
    $nZeileBR += $nZeile;


    $nBlockEndY = ZeichneBlock($pdf, $nBlockLStartX, $nBlockLStartY, $nBlockRStartX, $nBlockREndX, $nZeileBL, $nZeileBR, $nZeile, false);
    $nZeileBL = $nZeileBR = $nBlockEndY;


//---
//- Block 7
//---
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "7. Security Service (Cl. 1 and 3)");
    $nZeileBL += $nZeile;
    $aContractDetails[$nDefIdx]['FaYesNo'] == 1 ? $bWithFireArmsYes = true  : $bWithFireArmsYes = false;
    $aContractDetails[$nDefIdx]['FaYesNo'] == 1 ? $bWithFireArmsNo  = false : $bWithFireArmsNo  = true;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "Firearms (tick one option only): Yes".ZeichneCheckBox($pdf, $nBlockLinks + 55, $nZeileBL, $bWithFireArmsYes));
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks + 47, $nZeileBL, "No ".ZeichneCheckBox($pdf, $nBlockLinks + 55, $nZeileBL, $bWithFireArmsNo));
    $nZeileBL += $nZeile;


//---
//- Block 8
//---
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "8. Geographical scope of operation (Cl. 4):");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "FROM Boarding point TO Leaving point");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "VIA transit ports if any");
    $nZeileBR += $nZeile;
    if ((is_countable($aGuardconSpecialData) ? count($aGuardconSpecialData) : 0) > 0)
    {
        if ($aGuardconSpecialData[$nDefIdx]['Box8ViaPort1'] != "")
        {
            WritePdf($pdf, $nBlockRechts, $nZeileBR, mb_convert_encoding($aGuardconSpecialData[$nDefIdx]['Box8ViaPort1'], 'ISO-8859-1'));
            $nZeileBR += $nZeile;
        }

        if ($aGuardconSpecialData[$nDefIdx]['Box8ViaPort2'] != "")
        {
            WritePdf($pdf, $nBlockRechts, $nZeileBR, mb_convert_encoding($aGuardconSpecialData[$nDefIdx]['Box8ViaPort2'], 'ISO-8859-1'));
            $nZeileBR += $nZeile;
        }

        if ($aGuardconSpecialData[$nDefIdx]['Box8ViaPort3'] != "")
        {
            WritePdf($pdf, $nBlockRechts, $nZeileBR, mb_convert_encoding($aGuardconSpecialData[$nDefIdx]['Box8ViaPort3'], 'ISO-8859-1'));
            $nZeileBR += $nZeile;
        }
    }


    $nBlockEndY = ZeichneBlock($pdf, $nBlockLStartX, $nBlockLStartY, $nBlockRStartX, $nBlockREndX, $nZeileBL, $nZeileBR, $nZeile, false);
    $nZeileBL = $nZeileBR = $nBlockEndY;


//---
//- Block 9
//---
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "9. Time and date of entry");
    $nZeileBL += $nZeile;

    if (((is_countable($aGuardconSpecialData) ? count($aGuardconSpecialData) : 0) > 0) &&
        ($aGuardconSpecialData[$nDefIdx]['Box9EmbDate'] != ""))     // $aGuardconSpecialData[$nDefIdx]['EmbDate']
        WritePdf($pdf, $nBlockLinks, $nZeileBL, "(Cl. 1 and 3): ".$aGuardconSpecialData[$nDefIdx]['EmbDate']." - ".$aGuardconSpecialData[$nDefIdx]['EmbTime']);
    else
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "(Cl. 1 and 3): ".$aContractDetails[$nDefIdx]['BoardingEta']." - ".$aContractDetails[$nDefIdx]['BoardingEtaTime']);
    $nZeileBL += $nZeile;


//---
//- Block 10
//---
    if (((is_countable($aGuardconSpecialData) ? count($aGuardconSpecialData) : 0) > 0) &&
        (($aGuardconSpecialData[$nDefIdx]['Box10Emb1']   != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box10Disemb1']   != "")))
    {
        WritePdf($pdf, $nBlockRechts, $nZeileBR, "10. Place of entry/exit");
        $nZeileBR += $nZeile;
        WritePdf($pdf, $nBlockRechts, $nZeileBR, "(Cl. 1 and 3):");
        $nZeileBR += $nZeile;
        WritePdf($pdf, $nBlockRechts, $nZeileBR, "".mb_convert_encoding($aGuardconSpecialData[$nDefIdx]['Box10Emb1'], 'ISO-8859-1')." / ");
        $nZeileBR += $nZeile;
        WritePdf($pdf, $nBlockRechts, $nZeileBR, "".mb_convert_encoding($aGuardconSpecialData[$nDefIdx]['Box10Disemb1'], 'ISO-8859-1'));
        $nZeileBR += $nZeile;
    }
    else
    {
        WritePdf($pdf, $nBlockRechts, $nZeileBR, "10. Place of entry/exit");
        $nZeileBR += $nZeile;
        WritePdf($pdf, $nBlockRechts, $nZeileBR, "(Cl. 1 and 3): ".mb_convert_encoding($aContractDetails[$nDefIdx]['BoardingPoint'], 'ISO-8859-1')." / ".mb_convert_encoding($aContractDetails[$nDefIdx]['DropOffPoint'], 'ISO-8859-1'));
        $nZeileBR += $nZeile;
    }

    $nBlockEndY = ZeichneBlock($pdf, $nBlockLStartX, $nBlockLStartY, $nBlockRStartX, $nBlockREndX, $nZeileBL, $nZeileBR, $nZeile, false);
    $nZeileBL = $nZeileBR = $nBlockEndY;


//---
//- Block 11
//---
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "11. Contractors' Permits (listing of national");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "operating and trade control licenses) (Cl. 10):");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "See attachment");
    $nZeileBL += $nZeile;


//---
//- Block 12
//---
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "12. Contractors' insurance policy limits (Cl. 12");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "and 15):");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "as per Guardcon or better.");
    $nZeileBR += $nZeile;

    $nBlockEndY = ZeichneBlock($pdf, $nBlockLStartX, $nBlockLStartY, $nBlockRStartX, $nBlockREndX, $nZeileBL, $nZeileBR, $nZeile, false);
    $nZeileBL = $nZeileBR = $nBlockEndY;


//---
//- Block 13
//---
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "13. Daily Rate/Lump Sum (Cl. 13 and 18)");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "see agreed pricing details");
    $nZeileBL += $nZeile;


//---
//- Block 14
//---
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "14. Mobilisation Fee (Cl. 1 and 13)");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "see agreed pricing details");
    $nZeileBR += $nZeile;


    $nBlockEndY = ZeichneBlock($pdf, $nBlockLStartX, $nBlockLStartY, $nBlockRStartX, $nBlockREndX, $nZeileBL, $nZeileBR, $nZeile, false);
    $nZeileBL = $nZeileBR = $nBlockEndY;


//---
//- Block 15
//---
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "15. MRQ trust account details (Cl.13):");
    $nZeileBL += $nZeile;
    $sRecipient = "Name of Recipient: MRQ Octopus UG";
    $aRecipient  = MakeMaxStringLen($sRecipient, 50, " ", true, true);
    WritePdf($pdf, $nBlockLinks, $nZeileBL, mb_convert_encoding($aRecipient[0], 'ISO-8859-1'));
    $nZeileBL += $nZeile;

    if (trim($aRecipient[1]) != "")
    {
        WritePdf($pdf, $nBlockLinks, $nZeileBL, mb_convert_encoding($aRecipient[1], 'ISO-8859-1'));
        $nZeileBL += $nZeile;
    }

    WritePdf($pdf, $nBlockLinks, $nZeileBL, "Address: Marcusallee 16, 28359 Bremen, Germany ");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "Bank: ".$aContractDetails[$nDefIdx]['MrqBankname']);
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "Bank Account: ".$aContractDetails[$nDefIdx]['MrqAccount']);
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "SWIFT: ".$aContractDetails[$nDefIdx]['MrqBankcode']);
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "IBAN: ".$aContractDetails[$nDefIdx]['MrqIban']);
    $nZeileBL += $nZeile;


//---
//- Block 16 + 17
//---
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "16. Standby Rate (Cl. 13):");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "see agreed pricing details");
    $nZeileBR += $nZeile;
    $pdf->SetLineWidth(0.2);
    $pdf->Line($nBlockRStartX, $nZeileBR, $nBlockREndX, $nZeileBR);
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "17. Cancellation Rates (Cl. 19):");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "as per Guardcon clause 19");
    $nZeileBR += $nZeile;

    $nBlockEndY = ZeichneBlock($pdf, $nBlockLStartX, $nBlockLStartY, $nBlockRStartX, $nBlockREndX, $nZeileBL, $nZeileBR, $nZeile, false);
    $nZeileBL = $nZeileBR = $nBlockEndY;


//---
//- Block 18
//---
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "18. Additional clauses, if any, covering special");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "provisions: see specific agreements");
    $nZeileBL += $nZeile;


//---
//- Block 19
//---
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "19. Dispute Resolution:");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "Guardcon clause 24a, English Law,");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "Arbitration 1996");
    $nZeileBR += $nZeile;


    $nBlockEndY = ZeichneBlock($pdf, $nBlockLStartX, $nBlockLStartY, $nBlockRStartX, $nBlockREndX, $nZeileBL, $nZeileBR, $nZeile, false);
    $nZeileBL = $nZeileBR = $nBlockEndY;


//---
//- Seitenwechsel
//---
    $pdf->AddPage();                                                // Blank Page erzeugen
    $nZeilenPos = 30;                                               // Y Pos
    $nZeileBL = $nZeilenPos;
    $nZeileBR = $nZeilenPos;
    $nBlockLStartY = $nZeileBL - 3;


//---
//- Block 20
//---
    $aBox20Details  = GetGuardconAdrBox20($aContractDetails[$nDefIdx]['GuardconBox3Typ'], $aContractDetails[$nDefIdx]['GuardconBox3ID']);   // Communication Details Adresse ermitteln
    $sCompanyName   = $aContractDetails[$nDefIdx]['SoName'];
    $sZipCode       = $aContractDetails[$nDefIdx]['SoZip'];
    $sTown          = $aContractDetails[$nDefIdx]['SoTown'];
    $sStreet        = $aContractDetails[$nDefIdx]['SoStreet']." ".$aContractDetails[$nDefIdx]['SoHouseNo'];
    $sOperations    = $aContractDetails[$nDefIdx]['OperationsSo'];
    $sCountry       = $aContractDetails[$nDefIdx]['SoCountry'];

    if ($aContractDetails[$nDefIdx]['OperationsSoId'] != "")        // Operations So ID vorhanden?
    {
        $aUserDetails   = GetUserDetailsByUserId($aContractDetails[$nDefIdx]['OperationsSoId']);    // User Daten aus DB lesen
        $sPhone         = $aUserDetails[$nDefIdx]['Phone'];
        $sEmail         = $aUserDetails[$nDefIdx]['eMail'];
    }
    else
    {
        $sPhone         = $aContractDetails[$nDefIdx]['SoTelNr'];
        $sEmail         = $aContractDetails[$nDefIdx]['SoEmail'];
    }

    $aEmail = preg_split('/[\;]+/', (string) $sEmail, -1, PREG_SPLIT_DELIM_CAPTURE); // eMail Adressen zerlegen

    $aCompanyName    = MakeMaxStringLen($sCompanyName, 50, " ", true, true);
    $sAdress =  $sZipCode." ".$sTown.", ".$sStreet;
    $aAdress  = MakeMaxStringLen($sAdress, 50, " ", true, true);

    WritePdf($pdf, $nBlockLinks, $nZeileBL, "20. Communication (state full style contact");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "details for communicating with the Owners)");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "(Cl. 26:)");
    $nZeileBL += $nZeile;


//---
//- Daten aus Admin Tool
//---
    if (((is_countable($aGuardconSpecialData) ? count($aGuardconSpecialData) : 0) > 0) &&
        (($aGuardconSpecialData[$nDefIdx]['Box20Line1'] != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box20Line2'] != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box20Line3'] != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box20Line4'] != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box20Line5'] != "") ||
         ($aGuardconSpecialData[$nDefIdx]['Box20Line6'] != "")))
    {
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aGuardconSpecialData[$nDefIdx]['Box20Line1']);
        $nZeileBL += $nZeile;
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aGuardconSpecialData[$nDefIdx]['Box20Line2']);
        $nZeileBL += $nZeile;
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aGuardconSpecialData[$nDefIdx]['Box20Line3']);
        $nZeileBL += $nZeile;

        $aBox20Line4 = SplitEmailAdress($aGuardconSpecialData[$nDefIdx]['Box20Line4']); // Email String aufstueckeln

        if ((is_countable($aBox20Line4) ? count($aBox20Line4) : 0) > 0)                                // eMail Adressarray vorhanden ?
        {
            foreach ($aBox20Line4 AS $aBox20Line4Entry)             // Adress Array durchlaufen
            {
                if (trim($aBox20Line4Entry) != "")                  // Nicht leehr
                {
                    WritePdf($pdf, $nBlockLinks, $nZeileBL, "Email: ".$aBox20Line4Entry);   // drucken
                    $nZeileBL += $nZeile;                                                   // Zeilenzaehler erhoehen
                }
            } // foreach
        }

        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aGuardconSpecialData[$nDefIdx]['Box20Line5']);
        $nZeileBL += $nZeile;
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aGuardconSpecialData[$nDefIdx]['Box20Line6']);
        $nZeileBL += $nZeile;
    }
    elseif (($aContractDetails[$nDefIdx]['GuardconBox3Typ'] == 2) &&
        (((is_countable($aBox20Details) ? count($aBox20Details) : 0) > 0) &&
        (($aBox20Details[$nDefIdx]['Box20Name']   != "") ||
        ($aBox20Details[$nDefIdx]['Box20Co']   != "") ||
        ($aBox20Details[$nDefIdx]['Box20Email'] != "") ||
        ($aBox20Details[$nDefIdx]['Box20Tel'] != "") ||
        ($aBox20Details[$nDefIdx]['Box20Street'] != "") ||
        ($aBox20Details[$nDefIdx]['Box20ZipCode'] != "") ||
        ($aBox20Details[$nDefIdx]['Box20Town'] != "") ||
        ($aBox20Details[$nDefIdx]['Box20Country'] != ""))))
    {
//---
//- Daten aus Contract Alt Guardcon B3
//---
        $aBox20Name  = MakeMaxStringLen($aBox20Details[$nDefIdx]['Box20Name'], 50, " ", true, true);
        WritePdf($pdf, $nBlockLinks, $nZeileBL, mb_convert_encoding($aBox20Name[0], 'ISO-8859-1'));
        $nZeileBL += $nZeile;

        if (trim($aBox20Name[1]) != "")
        {
            WritePdf($pdf, $nBlockLinks, $nZeileBL, mb_convert_encoding($aBox20Name[1], 'ISO-8859-1'));
            $nZeileBL += $nZeile;
        }

        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aBox20Details[$nDefIdx]['Box20Co']);
        $nZeileBL += $nZeile;
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aBox20Details[$nDefIdx]['Box20Email']);
        $nZeileBL += $nZeile;
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aBox20Details[$nDefIdx]['Box20Tel']);
        $nZeileBL += $nZeile;
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aBox20Details[$nDefIdx]['Box20Street']);
        $nZeileBL += $nZeile;
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aBox20Details[$nDefIdx]['Box20ZipCode']." ".$aBox20Details[$nDefIdx]['Box20Town']);
        $nZeileBL += $nZeile;
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aBox20Details[$nDefIdx]['Box20Country']);
        $nZeileBL += $nZeile;
    }
    else
    {
//---
// Daten aus Contract
//---
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aCompanyName[0]);
        $nZeileBL += $nZeile;

        if (trim($aCompanyName[1]) != "")
        {
            WritePdf($pdf, $nBlockLinks, $nZeileBL, $aCompanyName[1]);
            $nZeileBL += $nZeile;
        }

        WritePdf($pdf, $nBlockLinks, $nZeileBL, $sOperations);
        $nZeileBL += $nZeile;
        WritePdf($pdf, $nBlockLinks, $nZeileBL, "Phone: ".$sPhone);
        $nZeileBL += $nZeile;

        foreach ($aEmail AS $sEmailEntry)
        {
            WritePdf($pdf, $nBlockLinks, $nZeileBL, "Email: ".$sEmailEntry);
            $nZeileBL += $nZeile;
        }

        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aAdress[0]);
        $nZeileBL += $nZeile;

        if (trim($aAdress[1]) != "")
        {
            WritePdf($pdf, $nBlockLinks, $nZeileBL, $aAdress[1]);
            $nZeileBL += $nZeile;
        }

        WritePdf($pdf, $nBlockLinks, $nZeileBL, $sCountry);
        $nZeileBL += $nZeile;
    }


//---
//- Block 21
//---
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "21. Communication (state full style contact");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "details for communicating with the Contractors)");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "Cl. 6 and 26):");
    $nZeileBR += $nZeile;

    WritePdf($pdf, $nBlockRechts, $nZeileBR, $aPmscName[0]);
    $nZeileBL += $nZeile;
    if (trim($aPmscName[1]) != "")
    {
        WritePdf($pdf, $nBlockLinks, $nZeileBL, $aPmscName[1]);
        $nZeileBL += $nZeile;
    }
    else
        $nZeileBR += $nZeile;

    WritePdf($pdf, $nBlockRechts, $nZeileBR, $aContractDetails[$nDefIdx]['PmscOperations']);
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "Phone: ".$aContractDetails[$nDefIdx]['PmscTelNr']);
    $nZeileBR += $nZeile;

    $aPmscEmail = preg_split('/[\;]+/', (string) $aContractDetails[$nDefIdx]['PmscEmail'], -1, PREG_SPLIT_DELIM_CAPTURE); // eMail Adressen zerlegen

    foreach ($aPmscEmail AS $sPmscEmailEntry)
    {
        WritePdf($pdf, $nBlockRechts, $nZeileBR, "Email: ".$sPmscEmailEntry);
        $nZeileBR += $nZeile;
    }

    WritePdf($pdf, $nBlockRechts, $nZeileBR, $aPmscAdress[0]);
    $nZeileBR += $nZeile;
    if (trim($aPmscAdress[1]) != "")
    {
        WritePdf($pdf, $nBlockRechts, $nZeileBR, $aPmscAdress[1]);
        $nZeileBR += $nZeile;
    }

    WritePdf($pdf, $nBlockRechts, $nZeileBR, $aContractDetails[$nDefIdx]['PmscCountry']);
    $nZeileBR += $nZeile;

    $nBlockEndY = ZeichneBlock($pdf, $nBlockLStartX, $nBlockLStartY, $nBlockRStartX, $nBlockREndX, $nZeileBL, $nZeileBR, $nZeile, true);
    $nZeileBL = $nZeileBR = ($nBlockEndY + 8);


//---
//- Abschlussclausel
//---
    $sClauselText = 'It is mutually agreed between the party stated in Box 3 and the party stated in Box 4 that this
                        Contract consisting of PART 1 and any additional clauses, if agreed and stated in Box 18, and
                        PART 2 as well as Annexes "A" (Security Equipment), "B" (Rules for the Use of Force), "C"
                        (Instruction Notice), "D" (Individual Waiver), "E" (Schedule of Chages) and "F" (Standard
                        Operating Procedures) attached hereto, shall be performed subject to the conditions contained
                        herein. In the event of a conflict of conditions, the provisions of PART 1 and Annexes "A",
                        "B", "C", "D", "E" and "F" shall prevail over those of PART 2 to the extend of such conflict
                        but no further.
                    ';
    $pdf->SetXY($nDefLSpPos, $nZeileBL);
    $pdf->MultiCell(0, $nZeile, $sClauselText, 0, 'L', 0);
    $nZeileBL = $nZeileBR = ($pdf->GetY() + ($nZeile * 2));
    $nBlockLStartY = $nZeileBL - 3;


//---
//- Unterschriften
//---
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "Signature(s) (Owners) or \"for and on behalf of Owners");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "as Managers only\":");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "");
    $nZeileBL += $nZeile;
    WritePdf($pdf, $nBlockLinks, $nZeileBL, "");
    $nZeileBL += $nZeile;

    WritePdf($pdf, $nBlockRechts, $nZeileBR, "Signature(s) (Contractors):");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "");
    $nZeileBR += $nZeile;
    WritePdf($pdf, $nBlockRechts, $nZeileBR, "");
    $nZeileBR += $nZeile;


    $nBlockEndY = ZeichneBlock($pdf, $nBlockLStartX, $nBlockLStartY, $nBlockRStartX, $nBlockREndX, $nZeileBL, $nZeileBR, $nZeile, true);
    $nZeileBL = $nZeileBR = $nBlockEndY;


//---
//- Praeambel
//---
    $sPraeamble = "This contract has been agreed by the parties stated above on 14.05.2018 and has been concluded on the \"Octopus Platform\" provided by MRQ.
It is binding on both parties without individual signature due to agreements between MRQ and the
Shipmanager and the PMSC.";

    $pdf->SetXY($nDefLSpPos, $nZeileBL);
    $pdf->MultiCell(0, $nZeile, $sPraeamble, 0, 'L', 0);
    $nZeileBL = $nZeileBR = ($pdf->GetY() + ($nZeile * 2));


//---
//- Specific Terms
//---
    $aContractTerms = GetMyContractTerms($nCDbId);                  // Contract Terms aus DB lesen
    if (((is_countable($aContractTerms) ? count($aContractTerms) : 0) > 0) &&                             // Contract Terms vorhanden ?
        ($nCtrStatWithdrawn == ""))                                 // Nicht Withdrawn
    {
        $pdf->AddPage();                                            // Neue Seite
        $nZeilenPos = 30;                                           // Y Pos

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $nZeilenPos, "Specific contract modifications");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        foreach ($aContractTerms AS $aTermEntry)                    // Contract Terms ausgeben
        {
            $nZeilenPos += $nZeile;
            $sText = DeleteHtmlBR($aTermEntry['ContractTermsText']);
            $pdf->SetXY($nDefLSpPos, $nZeilenPos);
            $pdf->MultiCell(0, $nZeile, $sText, 0, 'L', 0);
            $nZeilenPos = $pdf->GetY();
            $nZeilenPos -= $nZeile;
        } // foreach
    }


//---
//- Pricing Details
//---
    if (($nCtrStatConcludeByPmsc == true) &&
        ($nCtrStatConcludeBySo == true) &&
        ($aContractDetails[$nDefIdx]['PricingID'] != ""))
    {
        $aPricingData = GetMyPricingData($nCDbId, $aContractDetails[$nDefIdx]['PricingID']);
        if ((is_countable($aPricingData) ? count($aPricingData) : 0) > 0)                               // Pricing Daten vorhanden ?
            CreateContractPricingPdf($pdf, $aContractDetails, $aPricingData, $nZeile, $sSchriftart, $nTextNormSize, $nDefLSpPos);
    }
} // CreateContractPrintPdf()


//---------------------------------------------------------------------------
//- Name        :   GetContractData                                         -
//- Descript    :   Alle Contractdetails eines Contracts aus DB lesen       -
//- Args        :   (int)    $nCoId     - Contract DB ID                    -
//- Ret-Values  :   (array)  $aDbData       - Datenbank Array               -
//- created     :   23.04.2013 - B. Fischer                                 -
//- change      :   16.07.2013 - B. Fischer                                 -
//-                     - Um So + Pmsc Daten erweitert fuer                 -
//-                             CreateContractPrintPdf                      -
//-                 17.03.2014 - B. Fischer                                 -
//-                     - FaYesNo zugefuegt                                 -
//-                 12.11.2015 - B. Fischer                                 -
//-                     - Charterer + ChartererID zugefuegt                 -
//-                  9.12.2015 - B. Fischer                                 -
//-                     - OperationsSoID zugefuegt                          -
//-                 19.05.2017 - B. Fischer                                 -
//-                     - cv.GuardName, cv.GuardStreet, cv.GuardZip,        -
//-                         cv.GuardTown + cv.GuardCountry zugefuegt        -
//-                 20.04.2018 - B. Fischer                                 -
//-                     - LEFT JOIN client_vessels mit Company ID           -
//---------------------------------------------------------------------------

function GetContractData($nCoId)
{
    $sSql = "   SELECT      c.ID                                            AS ID
                            , c.ContractID                                  AS ContractID
                            , c.CompanyID                                   AS CompanyID
                            , c.VesselName                                  AS VesselName
                            , lv.IMO                                        AS IMO
                            , lv.ID                                         AS  VesselID
                            , c.ActInformation                              AS AddInfos
                            , c.ActSpeed                                    AS AddSpeed
                            , c.ActFreeboard                                AS AddFreeboard
                            , c.ConcludeWithPricingID                       AS PricingID
                            , c.FaYesNo                                     AS FaYesNo
                            , c.OperationsSo                                AS OperationsSo
                            , c.OperationsSoID                              AS OperationsSoId
                            , c.OperationsPmsc                              AS OperationsPmsc
                            , c.Charterer                                   AS ChartererName
                            , c.ChartererID                                 AS ChartererID
                            , c.GuardconBox3ID                              AS GuardconBox3ID
                            , c.GuardconBox3Typ                             AS GuardconBox3Typ
                            , lc.Name                                       AS SoName
                            , lc.Town                                       AS SoTown
                            , lc.ZipCode                                    AS SoZip
                            , lc.Street                                     AS SoStreet
                            , lc.HouseNo                                    AS SoHouseNo
                            , lc.Operations                                 AS SoOperations
                            , lc.TelNr                                      AS SoTelNr
                            , lc.Email                                      AS SoEmail
                            , lc.Country                                    AS SoCountry
                            , c.fk_pmsc                                     AS PmscID
                            , c.PuIClub                                     AS PuIClub

                            , lc.MrqBankname                                AS  MrqBankname
                            , lc.MrqBankaddress                             AS  MrqBankaddress
                            , lc.MrqAccount                                 AS  MrqAccount
                            , lc.MrqBankcode                                AS  MrqBankcode
                            , lc.MrqSWIFT                                   AS  MrqSwift
                            , lc.MrqIBAN                                    AS  MrqIban

                            , lc2.Name                                      AS PmscName
                            , lc2.Town                                      AS PmscTown
                            , lc2.ZipCode                                   AS PmscZip
                            , lc2.Street                                    AS PmscStreet
                            , lc2.HouseNo                                   AS PmscHouseNo
                            , lc2.Operations                                AS PmscOperations
                            , lc2.TelNr                                     AS PmscTelNr
                            , lc2.Email                                     AS PmscEmail
                            , lc2.Country                                   AS PmscCountry
                            , lc2.BankName                                  AS PmscBankName
                            , lc2.BankAddress                               AS PmscBankAddress
                            , lc2.Account                                   AS PmscBankAccount
                            , lc2.Bankcode                                  AS PmscBankCode
                            , lc2.SWIFT                                     AS PmscSwift
                            , lc2.IBAN                                      AS PmscIban

                            , cv.ID                                         AS  MyVesselID
                            , cv.Company                                    AS  ShipCompany
                            , cv.CompanyCO                                  AS  ShipCompanyCO
                            , cv.ZipCode                                    AS  ShipZipCode
                            , cv.Town                                       AS  ShipTown
                            , cv.Street                                     AS  ShipStreet
                            , cv.Bankname                                   AS  ShipBankname
                            , cv.Bankaddress                                AS  ShipBankaddress
                            , cv.Account                                    AS  ShipAccount
                            , cv.Bankcode                                   AS  ShipBankcode
                            , cv.SWIFT                                      AS  ShipSwift
                            , cv.IBAN                                       AS  ShipIban

                            , cv.GuardName                                  AS  ShipGuardName
                            , cv.GuardCo                                    AS  ShipGuardCo
                            , cv.GuardStreet                                AS  ShipGuardStreet
                            , cv.GuardZip                                   AS  ShipGuardZip
                            , cv.GuardTown                                  AS  ShipGuardTown
                            , cv.GuardCountry                               AS  ShipGuardCountry

                            , cbd.BoardingPoint                             AS  BoardingPoint
                            , cbd.DropOffPoint                              AS  DropOffPoint

                            , DATE_FORMAT(c.Withdrawn, '%d.%m.%Y')          AS  Withdrawn
                            , DATE_FORMAT(c.DeclinedByPmsc, '%d.%m.%Y')     AS  DeclinedByPmsc
                            , DATE_FORMAT(c.DeclinedBySo, '%d.%m.%Y')       AS  DeclinedBySo
                            , DATE_FORMAT(c.ConcludedBySo, '%d.%m.%Y')      AS  ConcludedBySo
                            , DATE_FORMAT(c.ConcludedByPmsc, '%d.%m.%Y')    AS  ConcludedByPmsc
                            , DATE_FORMAT(cbd.BoardingEta, '%d.%m.%Y')      AS  BoardingEta
                            , DATE_FORMAT(cbd.BoardingEta, '%H:%i:%s')      AS  BoardingEtaTime
                            , DATE_FORMAT(cbd.DropOffEta, '%d.%m.%Y')       AS  DropOffEta
                            , DATE_FORMAT(cbd.DropOffEta, '%H:%i:%s')       AS  DropOffEtaTime

                FROM        Contracts                                       AS  c
                LEFT JOIN   lov_vessels                                     AS  lv  ON  lv.IMO = c.IMO
                LEFT JOIN   lov_clients                                     AS  lc  ON  lc.ID = c.CompanyID
                LEFT JOIN   lov_clients                                     AS  lc2 ON  lc2.ID = c.fk_pmsc
                LEFT JOIN   client_vessels                                  AS  cv  ON  cv.fk_vessel = lv.ID AND cv.fk_client = c.CompanyID
                LEFT JOIN   ContractBoardingDropoff                         AS  cbd ON  cbd.ContractRefID = c.ID
                WHERE       c.ID = '". $nCoId ."'
                ORDER BY    c.ID DESC
            ;";
    $db         = new db();
    $aDbData    = $db->GetDBAssoc($sSql);
    unset($db);

    return $aDbData;
} // GetContractData()


//---------------------------------------------------------------------------
//- Name        :   GetContractDetails                                      -
//- Descript    :   Alle Contractdetails eines Contracts aus DB lesen       -
//- Args        :   (int)    $nCoId     - Contract DB ID                    -
//- Ret-Values  :   (array)  $aDbData       - Datenbank Array               -
//- created     :   23.04.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetContractDetails($nCoId)
{
    $sSql = "   SELECT      c.ID                                            AS  ID
                            , c.ContractID                                  AS  ContractID
                            , c.CompanyID                                   AS  CompanyID
                            , c.VesselName                                  AS  VesselName
                            , lv.IMO                                        AS  IMO
                            , c.ActInformation                              AS  AddInfos
                            , c.ActSpeed                                    AS  AddSpeed
                            , c.ActFreeboard                                AS  AddFreeboard
                            , c.fk_pmsc                                     AS  PmscID
                            , c.AmendedGuardcon                             AS  AmendedGuardcon
                            , c.AmendedRuf                                  AS  AmendedRuf
                            , c.AmendedSop                                  AS  AmendedSop
                            , c.AmendedAny                                  AS  AmendedAny
                            , lc2.Name                                      AS  PmscName
                            , cbd.BoardingPoint                             AS  BoardingPoint
                            , cbd.DropOffPoint                              AS  DropOffPoint

                            , DATE_FORMAT(cbd.BoardingEta, '%d.%m.%Y')      AS  BoardingEta
                            , DATE_FORMAT(cbd.BoardingEta, '%H:%i:%s')      AS  BoardingEtaTime
                            , DATE_FORMAT(cbd.DropOffEta, '%d.%m.%Y')       AS  DropOffEta
                            , DATE_FORMAT(cbd.DropOffEta, '%H:%i:%s')       AS  DropOffEtaTime

                FROM        Contracts                                       AS  c
                LEFT JOIN   lov_vessels                                     AS  lv  ON  lv.IMO = c.IMO
                LEFT JOIN   lov_clients                                     AS  lc  ON  lc.ID = c.CompanyID
                LEFT JOIN   lov_clients                                     AS  lc2 ON  lc2.ID = c.fk_pmsc
                LEFT JOIN   ContractBoardingDropoff                         AS  cbd ON  cbd.ContractRefID = c.ID
                WHERE       c.ID = '". $nCoId ."'
                ORDER BY    c.ID DESC
            ;";
    $db         = new db();
    $aDbData    = $db->GetDBAssoc($sSql);
    unset($db);

    return $aDbData;
} // GetContractDetails()


//---------------------------------------------------------------------------
//- Name        :   GetContractStatements                                   -
//- Descript    :   Alle Contract Statements eines Contractes aus DB lesen  -
//- Args        :   (int)    $nCoId                 - Contract DB ID        -
//- Ret-Values  :   (array)  $aContractStatements   - Datenbank Array       -
//- created     :   23.04.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetContractStatements($nCoId)
{
    $sSql = "   SELECT      *
                            , DATE_FORMAT(CaptBoardDateTime, '%d.%m.%Y')    AS  CaptBoardDate
                            , DATE_FORMAT(CaptBoardDateTime, '%H:%i:%s')    AS  CaptBoardTime
                            , DATE_FORMAT(CaptLeaveDateTime, '%d.%m.%Y')    AS  CaptLeaveDate
                            , DATE_FORMAT(CaptLeaveDateTime, '%H:%i:%s')    AS  CaptLeaveTime
                            , DATE_FORMAT(PmscBoardDateTime, '%d.%m.%Y')    AS  PmscBoardDate
                            , DATE_FORMAT(PmscBoardDateTime, '%H:%i:%s')    AS  PmscBoardTime
                            , DATE_FORMAT(PmscLeaveDateTime, '%d.%m.%Y')    AS  PmscLeaveDate
                            , DATE_FORMAT(PmscLeaveDateTime, '%H:%i:%s')    AS  PmscLeaveTime

                FROM        ContractStatements
                WHERE       ContractRefId = '". $nCoId ."'
            ;";
    $db                     = new db();
    $aContractStatements    = $db->GetDBAssoc($sSql);
    unset($db);

    return $aContractStatements;
} // GetContractStatements()


//---------------------------------------------------------------------------
//- Name        :   GetMyContractTerms                                      -
//- Descript    :   Alle Contract Terms eines Contractes aus DB lesen       -
//- Args        :   (int)    $nCoId                 - Contract DB ID        -
//- Ret-Values  :   (array)  $aContractTerms        - Datenbank Array       -
//- created     :   23.04.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetMyContractTerms($nCoId)
{
    $sSql = "   SELECT      *
                FROM        ContractTerms
                WHERE       ContractRefId = '". $nCoId ."'
                            AND ((SoBr_Proposed IS NOT NULL AND Pmsc_Accepted IS NOT NULL)
                                OR  (Pmsc_Proposed IS NOT NULL AND SoBr_Accepted IS NOT NULL))
            ;";
    $db             = new db();
    $aContractTerms = $db->GetDBAssoc($sSql);
    unset($db);

    return $aContractTerms;
} // GetMyContractTerms()


//---------------------------------------------------------------------------
//- Name        :   GetMyPricingData                                        -
//- Descript    :   Alle Pricing Daten eines Contractes aus DB lesen        -
//- Args        :   (int)    $nCoId                 - Contract DB ID        -
//-                 (int)    $nPricingId            - Pricing ID            -
//- Ret-Values  :   (array)  $aPricingData          - Datenbank Array       -
//- created     :   17.07.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetMyPricingData($nCoId, $nPricingId)
{
    $sSql = "   SELECT      *
                FROM        ContractPricing
                WHERE       ContractRefId = '". $nCoId ."'
                            AND ID = ". $nPricingId ."
            ;";
    $db             = new db();
    $aPricingData   = $db->GetDBAssoc($sSql);
    unset($db);

    return $aPricingData;
} // GetMyPricingData()


//---------------------------------------------------------------------------
//- Name        :   zeigePdf                                                -
//- Descript    :   Zeigt die PDF Datei im Acrobat Reader auf dem Bild-     -
//-                 schirm an und kann die PDF Datei ebenfalls auf der      -
//-                 Festplatte speichern.                                   -
//- Args        :   (zeiger) $pdf       - Zeiger auf PDF Object             -
//-                 (int)    $nSaveId   - ZertifikatsID                     -
//- Ret-Values  :   keine (void)                                            -
//- created     :   ? - ?                                                   -
//- change      :   21.06.2010 - B. Fischer                                 -
//-                     - Speichern des PDF in Datei zugefuegt              -
//-                 14.03.2014 - B. Fischer                                 -
//-                     - $bSaveFlag zugefuegt                              -
//---------------------------------------------------------------------------

function zeigePdf($pdf, $sMailEmpfaenger = "", $nCoId = 0, $sFileName = "", $bSaveFlag = false)
{
    $sSaveFileName = null;
    if ($sMailEmpfaenger != "")                                     // Wenn Mailempfaenger dann als Mail
    {
        ProtocN("ContractDetailsFunctions: sMailEmpfaenger", $sMailEmpfaenger, false, __FUNCTION__, __LINE__, "test.log");
        $sPath = "Documents/ContractDetails/";                      // PDF Pfad
        $sFileName = GetUniqueFile($sPath, "CDM.PDF");              // Eindeutigen PDF Filenamen erzeugen
        $sFile = substr((string) $sFileName, (strrpos((string) $sFileName, '/') + 1));
        $pdf->Output($sFileName, 'F');                              // PDF speichern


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
                protoc("ContractDetailsFunctions - ErrInfo=Time Out erreicht", "", "Err.log");
                exit;
            }
            usleep(100);                                            //100 Mikrosekunden warten
        } // while


//---
//- PDF File als Anhang mit Mail versenden
//---
        $sMailText = "Please do NOT respond to this message. Thank you.\n\n";
        $sMailText .= "Please see the Attached File!";
        $aAddArgs = [];                                        // Argumentenarray anlegen
        $aAddArgs['Path']       = $sPath;                           // Pfad -> array
        $aAddArgs['FileName']   = $sFile;                           // Invoice -> array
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
    elseif ($bSaveFlag == true)
    {
        $sSaveFileName = $sFileName;
        $pdf->Output($sFileName, 'F');                                  // File speichern
    }
    else                                                            // PDF Datei anzeigen - Preview
    {
        header("Content-Transfer-Encoding", "binary");
        header("Content-Type: application/pdf");
        header("Pragma: public");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");

        $pdf->Output($sFileName, 'I');
    }

    return $sSaveFileName;                                          // Filenamen zurueck
} // zeigePdf()



?>
