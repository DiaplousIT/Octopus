<?php

//---------------------------------------------------------------------------
//- Name    :   InvoiceFunctions.php                                        -
//- Descript:   Invoice Funktionen                                          -
//- created :   14.08.2013 - B. Fischer                                     -
//- change  :   20.08.2013 - B. Fischer                                     -
//-                 - CreateInvoicePdf()        geaendert                   -
//-              3.09.2013 - B. Fischer                                     -
//-                 - GetContractPdfData()      geaendert                   -
//-             10.10.2013 - B. Fischer                                     -
//-                 - CreateInvoicePdf()        geaendert                   -
//-             17.10.2013 - B. Fischer                                     -
//-                 - CreateInvoiceSoPdf()          zugefuegt               -
//-                 - CreateInvoicePmscPdf()        zugefuegt               -
//-                     CreateInvoicePdf() aufgeteilt in                    -
//-                         CreateInvoiceSoPdf() + CreateInvoicePmscPdf()   -
//-             28.10.2013 - B. Fischer                                     -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-                 - GetProvisionalInvoiceId()     zugefuegt               -
//-              8.11.2013 - B. Fischer                                     -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-                 - GetContractPdfData()          geaendert               -
//-             10.12.2013 - B. Fischer                                     -
//-                 - GetShareOfCommissions()       zugefuegt               -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-                 - CreateInvoicePmscPdf()        geaendert               -
//-             14.01.2014 - B. Fischer                                     -
//-                 - CreateInvoicePmscPdf()        geaendert               -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-             21.01.2014 - B. Fischer                                     -
//-                 - CreateInvoicePmscPdf()        geaendert               -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-             23.01.2014 - B. Fischer                                     -
//-                 - CreateInvoicePmscPdf()        geaendert               -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-                 - MrqFooter()                   zugefuegt               -
//-             12.02.2014 - B. Fischer                                     -
//-                 - CreateInvoiceMrq2PmscPdf()    zugefuegt               -
//-             27.03.2014 - B. Fischer                                     -
//-                 - GetImageFile()                zugefuegt               -
//-                 - PmscFooter()                  zugefuegt               -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-                 - CreateInvoicePmscPdf()        geaendert               -
//-                 - CreateInvoiceMrq2PmscPdf()    geaendert               -
//-                 - GetContractPdfData()          geaendert               -
//-             31.03.2014 - B. Fischer                                     -
//-                 - MrqFooter()                   geaendert               -
//-             22.04.2014 - B. Fischer                                     -
//-                 - CreateInvoiceMrq2PmscPdf()    geaendert               -
//-             28.04.2014 - B. Fischer                                     -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-             28.05.2014 - B. Fischer                                     -
//-                 - GetShareOfCommissions()       geaendert               -
//-              3.06.2014 - B. Fischer                                     -
//-                 - CreateInvoiceAttachment()     zugefuegt               -
//-             12.06.2014 - B. Fischer                                     -
//-                 - MrqFooter() + PmscFooter() -> pdf Footer Methode      -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-                 - CreateInvoicePmscPdf()        geaendert               -
//-                 - CreateInvoiceMrq2PmscPdf()    geaendert               -
//-             30.07.2014 - B. Fischer                                     -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-                 - GetContractPdfData()          geaendert               -
//-             14.08.2014 - B. Fischer                                     -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-                 - CreateInvoicePmscPdf()        geaendert               -
//-             16.09.2014 - B. Fischer                                     -
//-                 - CreateInvoiceMrq2PmscPdf()    geaendert               -
//-                 - CreateInvoicePmscPdf()        geaendert               -
//-              5.11.2014 - B. Fischer                                     -
//-                 - CreateInvoiceSoFinalPdf()     zugefuegt               -
//-             10.11.2014 - B. Fischer                                     -
//-                 - CreateInvoiceSoFinalPdf()     geaendert               -
//-             13.11.2014 - B. Fischer                                     -
//-                 - CreateInvoiceSoFinalPdf()     geaendert               -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-                 - GetContractPdfData()          geaendert               -
//-              2.12.2014 - B. Fischer                                     -
//-                 - GetContractPdfData()          geaendert               -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-                 - CreateInvoicePmscPdf()        geaendert               -
//-                 - CreateInvoiceMrq2PmscPdf()    geaendert               -
//-                                                                         -
//-              7.01.2015 - B. Fischer                                     -
//-                 - Umstellung auf MySql                                  -
//-                                                                         -
//-             29.01.2015 - B. Fischer                                     -
//-                 - CreateInvoiceSoPdf()          geaendert               -
//-                 - CreateInvoiceSoFinalPdf()     geaendert               -
//-             21.05.2015 - B. Fischer                                     -
//-                 - CreateInvoicePmscPdf()        geaendert               -
//-                 - CreateInvoiceAttachment()     geaendert               -
//-                 - CreateInvoiceMrq2PmscPdf()    geaendert               -
//               4.08.2015 - B. Fischer                                     -
//-                 - CreatePdfInvoiceSoFinal()             zugefuegt       -
//-                 - CreatePdfInvoicePmscFinal()           zugefuegt       -
//-                 - CreatePdfInvoiceFinalAttachment()     zugefuegt       -
//-                 - CreatePdfInvoiceMrqFinal()            zugefuegt       -
//-             12.08.2015 - B. Fischer                                     -
//-                 - CreatePdfReminderSo()                 zugefuegt       -
//-             17.08.2015 - B. Fischer                                     -
//-                 - GetMyPricingData()                    zugefuegt       -
//-              7.09.2015 - B. Fischer                                     -
//-                 - CreatePdfInvoicePmscFinal()           geaendert       -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-             15.09.2015 - B. Fischer                                     -
//-                 - CreatePdfInvoiceSoFinal()             zugefuegt       -
//-                 - CreatePdfInvoicePmscFinal()           zugefuegt       -
//-             23.09.2015 - B. Fischer                                     -
//-                 - CreatePdfInvoicePmscFinal()           geaendert       -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-              2.11.2015 - B. Fischer                                     -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-                 - CreatePdfInvoicePmscFinal()           geaendert       -
//-                 - CreatePdfInvoiceMrqFinal()            geaendert       -
//-              8.12.2015 - B. Fischer                                     -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-             14.03.2015 - B. Fischer                                     -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-             16.06.2016 - B. Fischer                                     -
//-                 - CreatePdfInvoiceFinalAttachment()     geaendert       -
//-                 - CreatePdfInvoiceMrqFinal()            geaendert       -
//-                 - CreatePdfInvoicePmscFinal()           geaendert       -
//-             27.06.2016 - B. Fischer                                     -
//-                 - CreatePdfInvoiceFinalAttachment()     geaendert       -
//                  - CreatePdfInvoiceMrqFinal()            geaendert       -
//-             16.12.2016 - B. Fischer                                     -
//-                 - GetContractPdfData()                  geaendert       -
//-                 - CreatePdfInvoicePmscFinal()           geaendert       -
//-             19.05.2017 - B. Fischer                                     -
//-                 - GetLfdContrNr()                       zugefuegt       -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-             27.02.2018 - B. Fischer                                     -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-                 - GetMyInvoiceData()                    geaendert       -
//-             28.02.2018 - B. Fischer                                     -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-                 - GetContractPdfData()                  geaendert       -
//-             15.05.2018 - B. Fischer                                     -
//-                 - PrintPriceListe()                     zugefuegt       -
//-                 - GetPriceListDetails()                 zugefuegt       -
//-             17.07.2018 - B. Fischer                                     -
//-                 - GetMyInvoiceData()                    geaendert       -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-             19.07.2018 - B. Fischer                                     -
//-                 - CreatePdfStorno()                     zugefuegt       -
//-             17.09.2018 - B. Fischer                                     -
//-                 - CreatePdfStorno()                     geaendert       -
//-             19.09.2018 - B. Fischer                                     -
//-                 - CreatePdfReminderSo()                 geaendert       -
//-             24.09.2018 - B. Fischer                                     -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-             17.05.2019 - B. Fischer                                     -
//-                 - CreatePdfInvoiceMrqFinal()            geaendert       -
//-                 - CreatePdfInvoicePmscFinal()           geaendert       -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-                 - CreatePdfStorno()                     geaendert       -
//-             21.05.2019 - B. Fischer                                     -
//-                 - CreatePdfReminderSo()                 geaendert       -
//-             27.05.2019 - B. Fischer                                     -
//-                 - CreatePdfInvoiceMrqFinal()            geaendert       -
//-                 - CreatePdfInvoicePmscFinal()           geaendert       -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-              3.07.2019 - B. Fischer                                     -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-                 - CreatePdfInvoicePmscFinal()           geaendert       -
//-                 - CreatePdfInvoiceMrqFinal()            geaendert       -
//-             12.08.2019 - B. Fischer                                     -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-             10.09.2019 - B. Fischer                                     -
//-                 - GetShareOfCommissions()               geaendert       -
//-             22.10.2019 - B. Fischer                                     -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//-                 - CreatePdfInvoicePmscFinal()           geaendert       -
//-                 - CreatePdfInvoiceMrqFinal()            geaendert       -
//-             11.05.2021 - B. Fischer                                     -
//-                 - CreatePdfInvoiceSoFinal()             geaendert       -
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
CreatePdfInvoiceFinalAttachment();
CreatePdfInvoiceMrqFinal();
CreatePdfInvoicePmscFinal();
CreatePdfInvoiceSoFinal();
CreatePdfReminderSo();
CreatePdfStorno();

    CreateInvoiceSoPdf();
    CreateInvoicePmscPdf();
    CreateInvoiceAttachment();
    CreateInvoiceMrq2PmscPdf();
xCreateInvoicePdf();
GetContractPdfData();
GetImageFile();
GetLfdContrNr();
GetMyInvoiceData();
GetMyPricingData();
GetProvisionalInvoiceId();
GetShareOfCommissions();
GetPriceListDetails();
PrintPriceListe();
zeigePdf();
*/

require_once ('lib/PdfFunctions.php');                              // Klasse PDF fuer Invoice Details



//---------------------------------------------------------------------------
//- Name        :   CreatePdfInvoiceFinalAttachment                         -
//- Descript    :   Invoice Attachment mit Commissionsabrechnung erzeugen   -
//- Info        :   Neue Invoice Attachment Version zum Erzeugen der Final  -
//-                     Commissionsabrechnung.                              -
//-                     Die alte Version CreateInvoiceAttachment() bleibt   -
//-                     aus Kompatibilitaetsgruenden erhalten               -
//- Args        :   (zeiger) $pdf               - Zeiger auf PDF            -
//-                 (array)  $aContractDetails  - Array Rg. Daten           -
//-                 (array)  $aInvoiceData      - Array Invoice Daten       -
//-                 (array)  $aInvoiceAmount    - Array Invoice Summen      -
//-                 (array)  $aSumCommission    - Array Commission Summen   -
//-                 (string) $sSchriftart       - Schriftart                -
//-                 (int)    $nTextNormSize     - Norm Text Groesse         -
//-                 (int)    $nDefLSpPos        - Linke Default Spalte      -
//-                 (int)    $nSpalte1          - Spalte 1 Pos              -
//-                 (int)    $nSpalte2          - Spalte 2 Pos              -
//-                 (int)    $nSumSpalte2       - Pos der Summenspalte      -
//-                 (int)    $nZeile            - Zeilenpos                 -
//-                 (string) $sId               - Invoice ID                -
//-                 (bool)   $bFinal            - Final Kennzeichen         -
//-                 (bool)   $bComMin           - Minimum Commission        -
//-                 (int)    $nCommissionMinFix - Fest Commission           -
//- Ret-Values  :   keine (void)                                            -
//- created     :    3.06.2014 - B. Fischer                                 -
//- change      :   21.05.2015 - B. Fischer                                 -
//-                     - Berechnung Commission FinalAdd zugefuegt          -
//-                 16.06.2016 - B. Fischer                                 -
//-                     - $bComMin zugefuegt                                -
//-                     - $nCommissionMinFix zugefuegt                      -
//-                 27.06.2016 - B. Fischer                                 -
//-                     - Wenn Min Commission % Anteile nicht anzeigen      -
//---------------------------------------------------------------------------

function CreatePdfInvoiceFinalAttachment($pdf, $aContractDetails, $aInvoiceData, $aInvoiceAmount, $aSumCommission, $sSchriftart, $nTextNormSize, $nDefLSpPos, $nSpalte1, $nSpalte2, $nSumSpalte2, $nZeile, $sId, $bFinal, $bComMin, $nCommissionMinFix)
{
    global $nPostCurrency;                                          // Nachkommastellen

    $nDefIdx        = 1;                                            // Default Index
    $nPostDiffProz  = 2;                                            // Nachkommastellen Diff Prozent
    $pdf->AddPage();                                                // Neue Seite
    $pdf->nZeilenPos = 40;                                          // Y Pos


//---
//- Summen erzeugen
//---
    $nAnteilTeam     = ($aInvoiceData[$nDefIdx]['SecTeamSum']   / 100) * $aInvoiceAmount['DiffProz'];
    $nAnteilMobili   = ($aInvoiceData[$nDefIdx]['MobiliSum']    / 100) * $aInvoiceAmount['DiffProz'];
    $nAnteilDemobili = ($aInvoiceData[$nDefIdx]['DemobiliSum']  / 100) * $aInvoiceAmount['DiffProz'];
    $nAnteilOther    = ($aInvoiceData[$nDefIdx]['OtherSum']     / 100) * $aInvoiceAmount['DiffProz'];
    $nAnteilFinalAdd = ($aInvoiceData[$nDefIdx]['FinalAddSum1'] / 100) * $aInvoiceAmount['DiffProz'];


//---
//- MRQ Kommission
//---
    if ($aInvoiceAmount['InvoiceAmountMrq'] > 0)                    // Headline nur wenn Commission vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Attachment itemized statement of Commission - ". $sId .":");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Diff Invoice/Receive als % anzeigen
//---
    if (($aInvoiceAmount['DiffProz'] > 0) &&
        ($bComMin == false))                                        // keine Min Commission
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "share of receive:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], $nPostDiffProz, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Team
//---
    if (($aSumCommission['SecTeam'] > 0) &&                         // Commission Team vorhanden
        ($bComMin == false))                                        // keine Min Commission
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Team:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], $nPostDiffProz, ',', '.') ."% of USD ".number_format($aInvoiceData[$nDefIdx]['SecTeamSum'], $nPostCurrency, ',', '.'));
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nAnteilTeam, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aSumCommission['SecTeam'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['SecTeamSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Mobilisation
//---
    if (($aSumCommission['Mobili'] > 0) &&                          // Commission Mobili vorhanden
        ($bComMin == false))                                        // keine Min Commission
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Mobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], $nPostDiffProz, ',', '.') ."% of USD ".number_format($aInvoiceData[$nDefIdx]['MobiliSum'], $nPostCurrency, ',', '.'));
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "  ".number_format($nAnteilMobili, $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aSumCommission['Mobili'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['MobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Demobilisation
//---
    if (($aSumCommission['Demobili'] > 0) &&                        // Commission Mobili vorhanden
        ($bComMin == false))                                        // keine Min Commission
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Demobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], $nPostDiffProz, ',', '.') ."% of USD ".number_format($aInvoiceData[$nDefIdx]['DemobiliSum'], $nPostCurrency, ',', '.'));
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nAnteilDemobili, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aSumCommission['Demobili'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['DemobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Other
//---
    if (($aSumCommission['Other'] > 0) &&                           // Commission Other vorhanden
        ($bComMin == false))                                        // keine Min Commission
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], $nPostDiffProz, ',', '.') ."% of USD ".number_format($aInvoiceData[$nDefIdx]['OtherSum'], $nPostCurrency, ',', '.'));
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nAnteilOther, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aSumCommission['Other'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['OtherSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Final Additional
//---
    if (($aSumCommission['FinalAdd'] > 0) &&                        // Commission Final Add vorhanden
        ($bComMin == false))                                        // keine Min Commission
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final alteration:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], $nPostDiffProz, ',', '.') ."% of USD ".number_format($aInvoiceData[$nDefIdx]['FinalAddSum1'], $nPostCurrency, ',', '.'));
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nAnteilFinalAdd, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aSumCommission['FinalAdd'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['FinalAddSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Fest / Min Commission
//---
    if ($bComMin == true)
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        $sText = $nCommissionMinFix == 1 ? "Fixed Commission" : "Minimum Commission";
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sText);
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountMrq'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Commission Total
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "MRQ Commission:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($aInvoiceAmount['InvoiceAmountMrq'], $nPostCurrency, ',', '.'), "R");
    $pdf->nZeilenPos += $nZeile * 2;
} // CreatePdfInvoiceFinalAttachment()


//---------------------------------------------------------------------------
//- Name        :   CreatePdfInvoiceMrqFinal                                -
//- Descript    :   Invoice (Provisionsrechnung) fuer MRQ als PDF erzeugen  -
//- Info        :   Neue Invoice Version zum Erzeugen der MRQ Final         -
//-                     Invoice. Die alte Version CreateInvoiceMrq2PmscPdf()-
//-                     bleibt aus Kompatibilitaetsgruenden erhalten        -
//- Args        :   (zeiger) $pdf               - Zeiger auf PDF            -
//-                 (int)    $nInvoiceId        - Invoice ID                -
//-                 (int)    $nContractRefId    - Contract Referenz ID      -
//-                 (bool)   $bFinal            - true = Final / false Prov.-
//-                 (bool)   $bDraft            - true = Muster / false Orig-
//-                 (bool)   $bIssue            - Issued                    -
//- Ret-Values  :   (array)  $aInvoiceAmount    - Rechnungsbetraege         -
//- created     :    4.08.2015 - B. Fischer                                 -
//- change      :    2.11.2015 - B. Fischer                                 -
//-                     - IMO in PricingHeader eingebunden                  -
//-                 16.06.2016 - B. Fischer                                 -
//-                     - Minimum / Fest Commission eingebunden             -
//-                 27.06.2016 - B. Fischer                                 -
//-                     - Wenn Min Commission % Anteile nicht anzeigen      -
//-                 17.05.2019 - B. Fischer                                 -
//-                     - $sPartialBillNr eingebunden                       -
//-                 27.05.2019 - B. Fischer                                 -
//-                     - Vesselname bei Ueberlaenge zweizeilig             -
//-                  3.07.2019 - B. Fischer                                 -
//-                     - Embarkation/Disembarkation -> Entry/Exit umbenannt-
//-                 22.10.2019 - B. Fischer                                 -
//-                     - Entry Point + Exit Poit jeweils eine Zeile        -
//---------------------------------------------------------------------------

function CreatePdfInvoiceMrqFinal($pdf, $nInvoiceId, $nContractRefId, $bFinal, $bDraft, $bIssue)
{
    $aInvoiceAmount = [];
    global $nPostCurrency;                                          // Nachkommastellen

    $nDefIdx            =   1;                                      // Default Index
    $nZeile             =   5;                                      // Zeilenhoehe
    $nDefLSpPos         =  20;                                      // Default Spaltenposition Rand Links
    $nDefRSpPos         = 170;                                      // Default Spaltenposition Rand Rechts
    $nAdrRSpPos         = 135;                                      // Adressfeld Rechts Position   156
    $nTextNormSize      =  10;                                      // Normale Schriftgroesse
    $nTextSmall         =   6;                                      // Small Schriftgroesse
    $nTextFooter        =   7;                                      // Footer Schriftgroesse
    $nLineFooter        = 271;                                      // Footer Startzeile
    $nTextLabelSize     =  12;                                      // Label Schriftgroesse
    $nPostDiffProz      =   2;                                      // Nachkommastellen Diff Prozent
    $sSchriftart        = "Arial";                                  // Schriftart
    $aSumCommission     = [];                                  // Commissionbetraege
    $bFix               = false;                                    // Fix Cost
    $bComMin            = false;                                    // Minimum Commission

    $nSumCommissionSecTeam  = 0;                                    // MRQ Commission fuer Team
    $nSumCommissionMobili   = 0;                                    // MRQ Commission fuer Mobili
    $nSumCommissionDemobili = 0;                                    // MRQ Commission fuer Demobili
    $nSumCommissionOther    = 0;                                    // MRQ Commission fuer Other
    $nSumCommissionFinalAdd = 0;                                    // MRQ Commission fuer Final Add

    $aContractDetails        = GetContractPdfData($nContractRefId);                     // Contract Daten aus DB lesen
    $aInvoiceData            = GetMyInvoiceData($nInvoiceId, $nContractRefId, $bFinal); // Invoice Daten aus DB lesen
    $aShareOfCommission      = GetShareOfCommissions($aContractDetails[$nDefIdx]['PmscID'], $aContractDetails[$nDefIdx]['CompanyID'], $nContractRefId, __LINE__);   // Commission aus DB lesen
    $nProvInvoiceId          = GetProvisionalInvoiceId($nContractRefId);                // Prov Inv ID ermitteln
    $aProvisionalInvoiceData = GetMyInvoiceData($nProvInvoiceId, $nContractRefId, 0);   // Invoice Daten aus DB lesen


//---
//- Logo setzen
//---
    $sImageFile = "images/companies/mrq.jpg";
    $pdf->setLogoImage($sImageFile);


//---
//- Wasserzeichen - Draft, wenn nicht Original Druck
//---
    if ($bDraft == true)
        $pdf->setWithWatermark(1);


//---
//- PDF Seitenanfang
//---
    $pdf->SetAutoPageBreak(true, 20);                               // Page Break setzen


//---
//- Invoice erzeugen
//---
    $nSpalte1 = $nDefLSpPos + 37;                                   // Pos Spalte 1
    $nSpalte2 = $nDefLSpPos + 90;                                   // Pos Spalte 2
    $nSpalte3 = $nDefLSpPos + 122;                                  // Pos Spalte 3

    $pdf->AddPage();                                                // Neue Seite
    $pdf->nZeilenPos = 40;                                          // Y Pos
    $pdf->sType = "MRQ";                                            // Type merken
    $pdf->nWithBankData = 1;                                        // Bankdaten im Footer anzeigen
    $pdf->nDefLSpPos = $nDefLSpPos;                                 // Linke Def Pos merken
    $pdf->nLineFooter = $nLineFooter;                               //
    $pdf->nFontSizeFooter = $nTextFooter;                           // Footer Fond Size merken
    $pdf->sSchriftart = $sSchriftart;                               // Schriftart merken


//---
//- Summen aus DB
//---
    $bTaxExemption  = ($aInvoiceData[$nDefIdx]['TaxExemption'] != "")   ? true : false;     // Tax Exemption
    $bFix           = ($aInvoiceData[$nDefIdx]['FixCost'] > 0)          ? true : false;     // Flag Festpreis

    $nSectTeamDays          = $aInvoiceData[$nDefIdx]['SecTeamDays'];               // Team Days
    $nSecTeamRate           = $aInvoiceData[$nDefIdx]['SecTeamMembersUsd24'];       // Team Rate
    $nSecTeamStandbyDays    = $aInvoiceData[$nDefIdx]['SecTeamStandbyDays'];        // Team Standby Days
    $nSecTeamStandbyRate    = $aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24']; // Team Standby Rate
    $nDays                  = $aInvoiceData[$nDefIdx]['SecTeamPriceUp2Days'];       // Tage

    $nLumpSum       = $aInvoiceData[$nDefIdx]['FixCost'];           // Lump Sum
    $nSecTeamSumBak = $aInvoiceData[$nDefIdx]['SecTeamSum'];        // Team Sum Save
    $nMobiliSum     = $aInvoiceData[$nDefIdx]['MobiliSum'];         // Mobili Sum
    $nDemobiliSum   = $aInvoiceData[$nDefIdx]['DemobiliSum'];       // Demobili Sum
    $nOtherSum      = $aInvoiceData[$nDefIdx]['OtherSum'];          // Other Sum
    $nFinalAddSum   = $aInvoiceData[$nDefIdx]['FinalAddSum1'];      // Final Alteration Sum
    $nTaxDutyProz   = $aInvoiceData[$nDefIdx]['TaxDutyPercent'];    // Tax Duty Prozent
    $nTaxDutySum    = $aInvoiceData[$nDefIdx]['TaxDutySum'];        // Tax Duty Sum
    $nGrandTotal    = $aInvoiceData[$nDefIdx]['GrandTotal'];        // Grand Total
    $nAmountSo      = $aInvoiceData[$nDefIdx]['InvoiceAmountSo'];   // Rechnungssummer So
    $nProvReceived  = $aProvisionalInvoiceData[$nDefIdx]['PaidSo'] == "" ? 0 : $aProvisionalInvoiceData[$nDefIdx]['PaidSo'];
    $nReceived      = $nProvReceived != 0 ? $aInvoiceData[$nDefIdx]['PaidSo'] + $nProvReceived : $aInvoiceData[$nDefIdx]['PaidSo'];         // Erhaltener Betrag

    $sFinalAddText  = $aInvoiceData[$nDefIdx]['FinalAddText1'];     // Final Alteration Text
    $sTaxExemption  = trim($aInvoiceData[$nDefIdx]['TaxExemption']); // Tax Exemption
    $sTaxDutyText   = $aInvoiceData[$nDefIdx]['TaxDutyText'];       // Tax Duty Text
    $sStornoKz      = $aInvoiceData[$nDefIdx]['StornoKz'];          // Storno Kennzeichen
    $sPartialBillNr = $aInvoiceData[$nDefIdx]['PartialBillNr'];     // Teil Rechnung Lfd. Nr

    $sDayText               = (abs($nDays) > 1)                 ? "days" : "day";   // Day Text
    $sTeamDaysText          = (abs($nSectTeamDays) > 1)         ? "days" : "day";   // Day Text
    $sTeamStandbyDaysText   = (abs($nSecTeamStandbyDays) > 1)   ? "days" : "day";   // Day Text
    $nTotalNetto            = $bTaxExemption == false           ? $nGrandTotal - $nTaxDutySum : $nGrandTotal;

    if ((is_countable($aShareOfCommission) ? count($aShareOfCommission) : 0) > 0)                             // Kommissionen vorhanden
    {
        $nCommissionSecTeam  = $aShareOfCommission[$nDefIdx]['CommissionTeam'];         // Komm. Sec Team
        $nCommissionMobili   = $aShareOfCommission[$nDefIdx]['CommissionMobili'];       // Komm. Mobili
        $nCommissionDemobili = $aShareOfCommission[$nDefIdx]['CommissionDemobili'];     // Komm. Demobili
        $nCommissionOther    = $aShareOfCommission[$nDefIdx]['CommissionOther'];        // Komm. Other
        $nCommissionFinalAdd = $aShareOfCommission[$nDefIdx]['CommissionFinalAlter'];   // Komm. Final Add.
        $nCommissionMinimum  = $aShareOfCommission[$nDefIdx]['CommissionMinimum'];      // Komm. Minimum
        $nCommissionMinFix   = $aShareOfCommission[$nDefIdx]['MinimumIsFixed'];         // Festbetrag Kommission
    }
    else
    {
        $nCommissionSecTeam  = 0;                                   // Kommission Team
        $nCommissionMobili   = 0;                                   // Kommission Mobili
        $nCommissionDemobili = 0;                                   // Kommission Demobili
        $nCommissionOther    = 0;                                   // Kommission Other
        $nCommissionFinalAdd = 0;                                   // Kommission Final Add
        $nCommissionMinimum  = 0;                                   // Komm. Minimum
        $nCommissionMinFix   = 0;                                   // Festbetrag Kommission
    }

    $aSumCommission['SecTeam']  = sprintf("%1.2f", $nCommissionSecTeam);    // Im Array speichern
    $aSumCommission['Mobili']   = sprintf("%1.2f", $nCommissionMobili);     // Im Array speichern
    $aSumCommission['Demobili'] = sprintf("%1.2f", $nCommissionDemobili);   // Im Array speichern
    $aSumCommission['Other']    = sprintf("%1.2f", $nCommissionOther);      // Im Array speichern
    $aSumCommission['FinalAdd'] = sprintf("%1.2f", $nCommissionFinalAdd);   // Im Array speichern
    $aSumCommission['Minimum']  = sprintf("%1.2f", $nCommissionMinimum);    // Im Array speichern


//---
//- Invoice Summen bilden
//---
    if ($bFix == true)                                              // Festpreis ?
        $nSecTeamSum    = ($nSectTeamDays * $nSecTeamRate) + ($nSecTeamStandbyDays * $nSecTeamStandbyRate); // Team Sum berechnen
    else
        $nSecTeamSum    = $aInvoiceData[$nDefIdx]['SecTeamSum'];    // Team Sum direkt aus DB

    $nDiffProz          = ($nReceived * 100) / $nGrandTotal;                                    // Diff Invoice / bezahlt berechnen
    $nSumCommSecTeam    = ((($nSecTeamSumBak / 100) * $nCommissionSecTeam) / 100) * $nDiffProz; // Team Kommision berechnen
    $nSumCommMobili     = ((($nMobiliSum / 100) * $nCommissionMobili) / 100) * $nDiffProz;      // Mobili Kommission berechnen
    $nSumCommDemobili   = ((($nDemobiliSum / 100) * $nCommissionDemobili) / 100) * $nDiffProz;  // Demobili Kommission berechnen
    $nSumCommOther      = ((($nOtherSum / 100)  * $nCommissionOther) / 100) * $nDiffProz;       // Other Kommission berechnen
    $nSumCommiFinalAdd  = ((($nFinalAddSum / 100) * $nCommissionFinalAdd) / 100) * $nDiffProz;  // Final Add Kommission berechnen

    $aSumCommission['SecTeamSum']   = sprintf("%1.2f", $nSumCommSecTeam);   // Im Array speichern
    $aSumCommission['MobiliSum']    = sprintf("%1.2f", $nSumCommMobili);    // Im Array speichern
    $aSumCommission['DemobiliSum']  = sprintf("%1.2f", $nSumCommDemobili);  // Im Array speichern
    $aSumCommission['OtherSum']     = sprintf("%1.2f", $nSumCommOther);     // Im Array speichern
    $aSumCommission['FinalAddSum']  = sprintf("%1.2f", $nSumCommiFinalAdd); // Im Array speichern

    $nTotalCommision = $nSumCommSecTeam + $nSumCommMobili + $nSumCommDemobili + $nSumCommOther + $nSumCommiFinalAdd;

    if ($nCommissionMinimum > 0)
    {
        if (($nCommissionMinFix == 1) ||
                ($nCommissionMinimum > $nTotalCommision))
        {
            $nTotalCommision = $nCommissionMinimum;
            $bComMin = true;
        }
    }

    $nInvoiceAmountMrq  = $nTotalCommision;;
    $nInvoiceAmountPmsc = $nGrandTotal - $nTotalCommision;                  // Betrag PMSC
    $nInvoiceAmountSo   = $nGrandTotal;                                     // Betrag SM

    $aInvoiceAmount['InvoiceAmountMrq']  = $aInvoiceData[$nDefIdx]['InvoiceAmountMrq'];     // Im Array speichern
    $aInvoiceAmount['InvoiceAmountPmsc'] = $aInvoiceData[$nDefIdx]['InvoiceAmountPmsc'];    // Im Array speichern
    $aInvoiceAmount['InvoiceAmountSo']   = $aInvoiceData[$nDefIdx]['InvoiceAmountSo'];      // Im Array speichern

    $aInvoiceAmount['DiffProz']          = sprintf("%1.4f", $nDiffProz);    // Im Array speichern
    $aInvoiceAmount['InvoiceReceived']   = $nReceived;                      // Im Array speichern

    $nAnteilTeam     = ($aInvoiceData[$nDefIdx]['SecTeamSum']   / 100) * $aInvoiceAmount['DiffProz'];
    $nAnteilMobili   = ($aInvoiceData[$nDefIdx]['MobiliSum']    / 100) * $aInvoiceAmount['DiffProz'];
    $nAnteilDemobili = ($aInvoiceData[$nDefIdx]['DemobiliSum']  / 100) * $aInvoiceAmount['DiffProz'];
    $nAnteilOther    = ($aInvoiceData[$nDefIdx]['OtherSum']     / 100) * $aInvoiceAmount['DiffProz'];
    $nAnteilFinalAdd = ($aInvoiceData[$nDefIdx]['FinalAddSum1'] / 100) * $aInvoiceAmount['DiffProz'];


//---
//- Anschrift Links
//---
    $nAdrZeilenPos = $pdf->nZeilenPos;
    $pdf->SetFont($sSchriftart, '', $nTextSmall);                   // Normalschrift
    $sTxt = "MRQ Octopus UG";
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding($sTxt, 'ISO-8859-1'));
    $pdf->nZeilenPos += 3;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Marcusallee 16 - 28359 Bremen");
    $pdf->nZeilenPos += $nZeile;
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscName']);
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscStreet']." ".$aContractDetails[$nDefIdx]['PmscHouseNo']);
    $pdf->nZeilenPos += $nZeile * 2;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscZip']." ".$aContractDetails[$nDefIdx]['PmscTown']);
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscCountry']);
    $pdf->nZeilenPos += $nZeile * 3;


//---
//- Anschrift Rechts
//---
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    $nAdrZeilenPos += 18;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Invoice recipient VAT: ".$aContractDetails[$nDefIdx]['PmscVat']);
    $nAdrZeilenPos += 5;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Bremen, ".date('d.m.Y'));


//---
//- Titel
//---
    $pdf->SetFont($sSchriftart, 'B', ($nTextNormSize + 2));         // Bold
    $sPartialBillNrAdd  = $sPartialBillNr   > 0     ? ".".$sPartialBillNr   : "";   // Partial Bill Nr Erweiterung
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Invoice  - MRQ_". $aContractDetails[$nDefIdx]['ContractID'].$sPartialBillNrAdd ." - ". $sStornoKz ."");
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Pricing Header
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Contract: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ContractID']);
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Ship: ");

    $aVesselName = MakeMaxStringLen($aContractDetails[$nDefIdx]['VesselName'], 24, " ", true, true);        // Lange Zeile auftrennen
    WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos, mb_convert_encoding($aVesselName[0], 'ISO-8859-1'));                              // Gekuerzte Zeile ausgeben
    $pdf->nZeilenPos += $nZeile;                                                                            // Zeilenvorschub

    if (trim($aVesselName[1]) != "")                                                                        // Rest der Zeile vorhanden?
    {
        WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos, mb_convert_encoding(trim($aVesselName[1]), 'ISO-8859-1'));                    // Rest der Zeile ausgeben
        $pdf->nZeilenPos += $nZeile;                                                                        // Zeilenvorschub
    }

    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "IMO: ");
    WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['IMO']);
    $pdf->nZeilenPos += $nZeile;

    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Entry Point: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, mb_convert_encoding($aContractDetails[$nDefIdx]['BoardingPoint'], 'ISO-8859-1'));
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Exit Point: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, mb_convert_encoding($aContractDetails[$nDefIdx]['DropOffPoint'], 'ISO-8859-1'));
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Notice
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Notice: ");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    $pdf->SetXY($nSpalte1, $pdf->nZeilenPos - 3);
    $pdf->MultiCell(0, $nZeile, $aInvoiceData[$nDefIdx]['Remarks'], 0, 'L', 0);
    $pdf->nZeilenPos = $pdf->GetY() + ($nZeile * 2);


//---
//- Headline
//---
    $nSpalte1       = $nDefLSpPos + 37;                             // Pos Spalte 1
    $nSpalte2       = $nDefLSpPos + 118;                            // Pos Spalte 2
    $nSpalte3       = $nDefLSpPos + 153;                            // Pos Spalte 3
    $nSumSpalte1    =  84;                                          // Pos Summenspalte 1
    $nSumSpalte2    =  97;                                          // Pos Summenspalte 2


//---
//- Total Invoiced
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Total invoiced:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nInvoiceAmountSo, $nPostCurrency, ',', '.'), "R");
    $pdf->nZeilenPos += $nZeile;


//---
//- Total Received
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Total received:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nReceived, $nPostCurrency, ',', '.'), "R");
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Nur Teilbetrag erhalten
//---
    if (($aInvoiceAmount['DiffProz'] > 0) &&
        ($bComMin == false))                                        // Kein Min Commission
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "share of receive:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], $nPostDiffProz, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Team
//---
    if (($aSumCommission['SecTeam'] > 0) &&                         // Commission Team vorhanden
        ($bComMin == false))                                        // Kein Min Commission
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Team:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], $nPostDiffProz, ',', '.') ."% of USD ".number_format($aInvoiceData[$nDefIdx]['SecTeamSum'], $nPostCurrency, ',', '.'));
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nAnteilTeam, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aSumCommission['SecTeam'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['SecTeamSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Mobilisation
//---
    if (($aSumCommission['Mobili'] > 0) &&                          // Commission Mobili vorhanden
        ($bComMin == false))                                        // Kein Min Commission
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Mobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], $nPostDiffProz, ',', '.') ."% of USD ".number_format($aInvoiceData[$nDefIdx]['MobiliSum'], $nPostCurrency, ',', '.'));
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "  ".number_format($nAnteilMobili, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aSumCommission['Mobili'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['MobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Demobilisation
//---
    if (($aSumCommission['Demobili'] > 0) &&                        // Commission Demobili vorhanden
        ($bComMin == false))                                        // Kein Min Commission
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Demobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], $nPostDiffProz, ',', '.') ."% of USD ".number_format($aInvoiceData[$nDefIdx]['DemobiliSum'], $nPostCurrency, ',', '.'));
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nAnteilDemobili, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aSumCommission['Demobili'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['DemobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Other
//---
    if (($aSumCommission['Other'] > 0) &&                           // Commission Other vorhanden
        ($bComMin == false))                                        // Kein Min Commission
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], $nPostDiffProz, ',', '.') ."% of USD ".number_format($aInvoiceData[$nDefIdx]['OtherSum'], $nPostCurrency, ',', '.'));
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nAnteilOther, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aSumCommission['Other'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['OtherSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Final Additional
//---
    if (($aSumCommission['FinalAdd'] > 0) &&                        // Commission Final Add vorhanden
        ($bComMin == false))                                        // Kein Min Commission
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final alteration:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], $nPostDiffProz, ',', '.') ."% of USD ".number_format($aInvoiceData[$nDefIdx]['FinalAddSum1'], $nPostCurrency, ',', '.'));
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nAnteilFinalAdd, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aSumCommission['FinalAdd'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['FinalAddSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Fest / Min Commission
//---
    if ($bComMin == true)
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        $sText = $nCommissionMinFix == 1 ? "Fixed Commission" : "Minimum Commission";
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sText);
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nInvoiceAmountMrq, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Invoice Amount
//---
    $pdf->nZeilenPos += $nZeile;
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Invoice Amount:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nInvoiceAmountMrq, $nPostCurrency, ',', '.'), "R");
    $pdf->nZeilenPos += ($nZeile * 4);


//---
//- Invoice Footer
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Comment:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "All monetary amounts mentioned are in USD.");
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Bankdaten
//---
    //  $sTxt = "Ges. für maritime Risikobewertung und Qualitätsbemessung mbH";
    //  $sBankdetails0 =  utf8_decode($sTxt);
    //  $sBankdetails1 =  $aContractDetails[$nDefIdx]['MrqBankname']." ". chr(149) ." ";
    //  $sBankdetails1 .= "No: ".$aContractDetails[$nDefIdx]['MrqAccount']." ". chr(149) ." ";
    //  $sBankdetails1 .= "Code: ".$aContractDetails[$nDefIdx]['MrqBankcode'];
    //  $sBankdetails2 = "SWIFT: ".$aContractDetails[$nDefIdx]['MrqSwift']." ". chr(149) ." ";
    //  $sBankdetails2 .= "IBAN: ".$aContractDetails[$nDefIdx]['MrqIban'];

    //  WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "We remit the last mentioned amount to following account:");
    //  $pdf->nZeilenPos += $nZeile;
    //  $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    //  WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails1);
    //  $pdf->nZeilenPos += $nZeile;
    //  WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails2);

    return $aInvoiceAmount;                                         // zurueck Invoice Array
} // CreatePdfInvoiceMrqFinal()


//---------------------------------------------------------------------------
//- Name        :   CreatePdfInvoicePmscFinal                               -
//- Descript    :   Invoice fuer PMSC als PDF erzeugen                      -
//- Info        :   Neue Invoice Version zum Erzeugen der PMSC Final        -
//-                     Invoice. Die alte Version CreateInvoicePmscPdf()    -
//-                     bleibt aus Kompatibilitaetsgruenden erhalten        -
//- Args        :   (zeiger) $pdf               - Zeiger auf PDF            -
//-                 (int)    $nInvoiceId        - Invoice ID                -
//-                 (int)    $nContractRefId    - Contract Referenz ID      -
//-                 (bool)   $bFinal            - true = Final / false Prov.-
//-                 (bool)   $bDraft            - true = Muster / false Orig-
//-                 (bool)   $bIssue            - Issued                    -
//- Ret-Values  :   (array)  $aInvoiceAmount    - Rechnungsbetraege         -
//- created     :    4.08.2015 - B. Fischer                                 -
//- change      :    7.09.2015 - B. Fischer                                 -
//-                     - Layout Bankdetails Ausgabe geaendert              -
//-                 15.09.2015 - B. Fischer                                 -
//-                     - FinalAlteration Text aus Multi Cell ausgeben      -
//-                 24.09.2015 - B. Fischer                                 -
//-                     - Bankdetails Schriftgroesse 10 statt 8             -
//-                     - Bankdetails Reference zugefuegt                   -
//-                  2.11.2015 - B. Fischer                                 -
//-                     - IMO in PricingHeader eingebunden                  -
//-                 16.06.2016 - B. Fischer                                 -
//-                     - Minimum / Fest Commission eingebunden             -
//-                 16.12.2016 - B. Fischer                                 -
//-                     - Recipient kann geaendert werden                   -
//-                 17.05.2019 - B. Fischer                                 -
//-                     - $sPartialBillNr eingebunden                       -
//-                 27.05.2019 - B. Fischer                                 -
//-                     - Vesselname bei Ueberlaenge zweizeilig             -
//-                  3.07.2019 - B. Fischer                                 -
//-                     - Embarkation/Disembarkation -> Entry/Exit umbenannt-
//-                 22.10.2019 - B. Fischer                                 -
//-                     - Entry Point + Exit Poit jeweils eine Zeile        -
//---------------------------------------------------------------------------

function CreatePdfInvoicePmscFinal($pdf, $nInvoiceId, $nContractRefId, $bFinal, $bDraft, $bIssue)
{
    $nReceivedTax = null;
    global $nPostCurrency;                                          // Nachkommastellen

    $nDefIdx            =   1;                                      // Default Index
    $nZeile             =   5;                                      // Zeilenhoehe
    $nDefLSpPos         =  20;                                      // Default Spaltenposition Rand Links
    $nDefRSpPos         = 170;                                      // Default Spaltenposition Rand Rechts
    $nAdrRSpPos         = 135;                                      // Adressfeld Rechts Position   156
    $nTextNormSize      =  10;                                      // Normale Schriftgroesse
    $nBankdetailSize    =  10;                                      // Schriftgroesse Bankdetails
    $nTextSmall         =   6;                                      // Small Schriftgroesse
    $nTextFooter        =   7;                                      // Footer Schriftgroesse
    $nLineFooter        = 271;                                      // Footer Startzeile
    $nTextLabelSize     =  12;                                      // Label Schriftgroesse
    $sSchriftart        = "Arial";                                  // Schriftart

    $aInvoiceAmount     = [];                                  // Rechnungsbetraege
    $aSumCommission     = [];                                  // Commissionbetraege
    $bFix               = false;                                    // Festkosten berechnen default aus
    $bComMin            = false;                                    // Schalter fuer Minimum Commission
    $nDefIdx            = 1;                                        // Default Index
    $nAnzOtherLines     = 6;                                        // Other + TrOther Zeilen

    $nSumCommissionSecTeam  = 0;                                    // MRQ Commission fuer Team
    $nSumCommissionMobili   = 0;                                    // MRQ Commission fuer Mobili
    $nSumCommissionDemobili = 0;                                    // MRQ Commission fuer Demobili
    $nSumCommissionOther    = 0;                                    // MRQ Commission fuer Other
    $nSumCommissionFinalAdd = 0;                                    // MRQ Commission fuer Final Add
    $nDiffProz              = 0;                                    // Proz Anteil bezahlt

    $aContractDetails        = GetContractPdfData($nContractRefId);                     // Contract Daten aus DB lesen
    $aInvoiceData            = GetMyInvoiceData($nInvoiceId, $nContractRefId, $bFinal); // Invoice Daten aus DB lesen
    $aShareOfCommission      = GetShareOfCommissions($aContractDetails[$nDefIdx]['PmscID'], $aContractDetails[$nDefIdx]['CompanyID'], $nContractRefId, __LINE__);   // Commission aus DB lesen
    $nProvInvoiceId          = GetProvisionalInvoiceId($nContractRefId);                // Prov Inv ID ermitteln
    $aProvisionalInvoiceData = GetMyInvoiceData($nProvInvoiceId, $nContractRefId, 0);   // Invoice Daten aus DB lesen
    $nPricingId              = GetContractedPricingIdByContractDbId($nContractRefId);   // Pricing ID ermitteln
    $aPricingData            = GetMyPricingData($nPricingId, $nContractRefId);          // Invoice Daten aus DB lesen


//---
//- Logo setzen
//---
    $sImageFile = "images/companies/mrq.jpg";
    $pdf->setLogoImage($sImageFile);


//---
//- Wasserzeichen - Draft, wenn nicht Original Druck
//---
    if ($bDraft == true)
        $pdf->setWithWatermark(1);


//---
//- PDF Seitenanfang
//---
    $pdf->SetAutoPageBreak(true, 20);                               // Page Break setzen


//---
//- Invoice erzeugen
//---
    $nSpalte1   = $nDefLSpPos + 39;                                 // Pos Spalte 1
    $nSpalte2   = $nDefLSpPos + 90;                                 // Pos Spalte 2
    $nSpalte3   = $nDefLSpPos + 122;                                // Pos Spalte 3

    $pdf->AddPage();                                                // Neue Seite
    $pdf->nZeilenPos = 40;                                          // Y Pos
    $pdf->sType = "MRQ";                                            // Type merken
    $pdf->nWithBankData = 0;                                        // Bankdaten im Footer anzeigen
    $pdf->nDefLSpPos = $nDefLSpPos;                                 // Linke Def Pos merken
    $pdf->nLineFooter = $nLineFooter;                               //
    $pdf->nFontSizeFooter = $nTextFooter;                           // Footer Fond Size merken
    $pdf->sSchriftart = $sSchriftart;                               // Schriftart merken


//---
//- Summen aus DB
//---
    $bTaxExemption  = ($aInvoiceData[$nDefIdx]['TaxExemption'] != "")   ? true : false;     // Tax Exemption
    $bFix           = ($aInvoiceData[$nDefIdx]['FixCost'] > 0)          ? true : false;     // Flag Festpreis

    $nSectTeamDays          = $aInvoiceData[$nDefIdx]['SecTeamDays'];               // Team Days
    $nSecTeamRate           = $aInvoiceData[$nDefIdx]['SecTeamMembersUsd24'];       // Team Rate
    $nSecTeamStandbyDays    = $aInvoiceData[$nDefIdx]['SecTeamStandbyDays'];        // Team Standby Days
    $nSecTeamStandbyRate    = $aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24']; // Team Standby Rate
    $nDays                  = $aInvoiceData[$nDefIdx]['SecTeamPriceUp2Days'];       // Tage

    $nLumpSum       = $aInvoiceData[$nDefIdx]['FixCost'];           // Lump Sum
    $nSecTeamSumBak = $aInvoiceData[$nDefIdx]['SecTeamSum'];        // Team Sum Save
    $nMobiliSum     = $aInvoiceData[$nDefIdx]['MobiliSum'];         // Mobili Sum
    $nDemobiliSum   = $aInvoiceData[$nDefIdx]['DemobiliSum'];       // Demobili Sum
    $nOtherSum      = $aInvoiceData[$nDefIdx]['OtherSum'];          // Other Sum
    $nFinalAddSum   = $aInvoiceData[$nDefIdx]['FinalAddSum1'];      // Final Alteration Sum
    $nTaxDutyProz   = $aInvoiceData[$nDefIdx]['TaxDutyPercent'];    // Tax Duty Prozent
    $nTaxDutySum    = $aInvoiceData[$nDefIdx]['TaxDutySum'];        // Tax Duty Sum
    $nGrandTotal    = $aInvoiceData[$nDefIdx]['GrandTotal'];        // Grand Total
    $nAmountSo      = $aInvoiceData[$nDefIdx]['InvoiceAmountSo'];   // Rechnungssumme So
    $nProvReceived  = $aProvisionalInvoiceData[$nDefIdx]['PaidSo'] == "" ? 0 : $aProvisionalInvoiceData[$nDefIdx]['PaidSo'];
    $nReceived      = $nProvReceived != 0 ? $aInvoiceData[$nDefIdx]['PaidSo'] + $nProvReceived : $aInvoiceData[$nDefIdx]['PaidSo'];         // Erhaltener Betrag
    $nPaid2Pmsc     = $aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountPmsc'];
    $sFinalAddText  = $aInvoiceData[$nDefIdx]['FinalAddText1'];     // Final Alteration Text
    $sTaxExemption  = trim($aInvoiceData[$nDefIdx]['TaxExemption']); // Tax Exemption
    $sTaxDutyText   = $aInvoiceData[$nDefIdx]['TaxDutyText'];       // Tax Duty Text
    $sStornoKz      = $aInvoiceData[$nDefIdx]['StornoKz'];          // Storno Kennzeichen
    $sPartialBillNr = $aInvoiceData[$nDefIdx]['PartialBillNr'];     // Teil Rechnung Lfd. Nr

    $sDayText               = (abs($nDays) > 1)                 ? "days" : "day";   // Day Text
    $sTeamDaysText          = (abs($nSectTeamDays) > 1)         ? "days" : "day";   // Day Text
    $sTeamStandbyDaysText   = (abs($nSecTeamStandbyDays) > 1)   ? "days" : "day";   // Day Text
    $nTotalNetto            = $bTaxExemption == false           ? $nGrandTotal - $nTaxDutySum : $nGrandTotal;

    if ((is_countable($aShareOfCommission) ? count($aShareOfCommission) : 0) > 0)                             // Kommissionen vorhanden
    {
        $nCommissionSecTeam  = $aShareOfCommission[$nDefIdx]['CommissionTeam'];         // Komm. Sec Team
        $nCommissionMobili   = $aShareOfCommission[$nDefIdx]['CommissionMobili'];       // Komm. Mobili
        $nCommissionDemobili = $aShareOfCommission[$nDefIdx]['CommissionDemobili'];     // Komm. Demobili
        $nCommissionOther    = $aShareOfCommission[$nDefIdx]['CommissionOther'];        // Komm. Other
        $nCommissionFinalAdd = $aShareOfCommission[$nDefIdx]['CommissionFinalAlter'];   // Komm. Final Add.
        $nCommissionMinimum  = $aShareOfCommission[$nDefIdx]['CommissionMinimum'];      // Komm. Minimum
        $nCommissionMinFix   = $aShareOfCommission[$nDefIdx]['MinimumIsFixed'];         // Festbetrag Kommission
    }
    else
    {
        $nCommissionSecTeam  = 0;                                   // Kommission Team
        $nCommissionMobili   = 0;                                   // Kommission Mobili
        $nCommissionDemobili = 0;                                   // Kommission Demobili
        $nCommissionOther    = 0;                                   // Kommission Other
        $nCommissionFinalAdd = 0;                                   // Kommission Final Add
        $nCommissionMinimum  = 0;                                   // Kommission Minimum
        $nCommissionMinFix   = 0;                                   // Minimum ist Festbetrag
    }

    $aSumCommission['SecTeam']  = sprintf("%1.2f", $nCommissionSecTeam);    // Im Array speichern
    $aSumCommission['Mobili']   = sprintf("%1.2f", $nCommissionMobili);     // Im Array speichern
    $aSumCommission['Demobili'] = sprintf("%1.2f", $nCommissionDemobili);   // Im Array speichern
    $aSumCommission['Other']    = sprintf("%1.2f", $nCommissionOther);      // Im Array speichern
    $aSumCommission['FinalAdd'] = sprintf("%1.2f", $nCommissionFinalAdd);   // Im Array speichern
    $aSumCommission['Minimum']  = sprintf("%1.2f", $nCommissionMinimum);    // Im Array speichern


//---
//- Invoice Summen bilden
//---
    if ($bFix == true)                                              // Festpreis ?
        $nSecTeamSum    = ($nSectTeamDays * $nSecTeamRate) + ($nSecTeamStandbyDays * $nSecTeamStandbyRate); // Team Sum berechnen
    else
        $nSecTeamSum    = $aPricingData[$nDefIdx]['SecTeamSum'];    // Team Sum direkt aus Pricing DB

    $nDiffProz          = ($nReceived * 100) / $nGrandTotal;                                    // Diff Invoice / bezahlt berechnen

    $nSumCommSecTeam    = ((($nSecTeamSumBak / 100) * $nCommissionSecTeam) / 100) * $nDiffProz; // Team Kommision berechnen
    $nSumCommMobili     = ((($nMobiliSum / 100) * $nCommissionMobili) / 100) * $nDiffProz;      // Mobili Kommission berechnen
    $nSumCommDemobili   = ((($nDemobiliSum / 100) * $nCommissionDemobili) / 100) * $nDiffProz;  // Demobili Kommission berechnen
    $nSumCommOther      = ((($nOtherSum / 100)  * $nCommissionOther) / 100) * $nDiffProz;       // Other Kommission berechnen
    $nSumCommiFinalAdd  = ((($nFinalAddSum / 100) * $nCommissionFinalAdd) / 100) * $nDiffProz;  // Final Add Kommission berechnen

    $nTotalCommision = $nSumCommSecTeam + $nSumCommMobili + $nSumCommDemobili + $nSumCommOther + $nSumCommiFinalAdd;

    if ($nCommissionMinimum > 0)
    {
        if (($nCommissionMinFix == 1) ||
            ($nCommissionMinimum > $nTotalCommision))
        {
            $nTotalCommision = $nCommissionMinimum;
            $bComMin = true;
        }
    }

    $aSumCommission['SecTeamSum']   = sprintf("%1.2f", $nSumCommSecTeam);   // Im Array speichern
    $aSumCommission['MobiliSum']    = sprintf("%1.2f", $nSumCommMobili);    // Im Array speichern
    $aSumCommission['DemobiliSum']  = sprintf("%1.2f", $nSumCommDemobili);  // Im Array speichern
    $aSumCommission['OtherSum']     = sprintf("%1.2f", $nSumCommOther);     // Im Array speichern
    $aSumCommission['FinalAddSum']  = sprintf("%1.2f", $nSumCommiFinalAdd); // Im Array speichern

    $nInvoiceAmountMrq  = $nTotalCommision;
    $nInvoiceAmountPmsc = $nGrandTotal - $nTotalCommision - $nPaid2Pmsc;    // Betrag PMSC
    $nInvoiceAmountSo   = $nGrandTotal;                                     // Betrag SM

    $aInvoiceAmount['InvoiceAmountMrq']  = $nInvoiceAmountMrq;              // Im Array speichern
    $aInvoiceAmount['InvoiceAmountPmsc'] = $nInvoiceAmountPmsc;             // Im Array speichern
    $aInvoiceAmount['InvoiceAmountSo']   = $aInvoiceData[$nDefIdx]['InvoiceAmountSo'];      // Im Array speichern

    $aInvoiceAmount['DiffProz']          = sprintf("%1.4f", $nDiffProz);    // Im Array speichern
    $aInvoiceAmount['InvoiceReceived']   = $nReceived;                      // Im Array speichern


//---
//- Anschrift Links
//---
    $nAdrZeilenPos = $pdf->nZeilenPos;
    $pdf->SetFont($sSchriftart, '', $nTextSmall);                   // Normalschrift
    $sTxt = "MRQ Octopus UG";
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding($sTxt, 'ISO-8859-1'));
    $pdf->nZeilenPos += 3;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Marcusallee 16 - 28359 Bremen");
    $pdf->nZeilenPos += $nZeile;
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscName']);
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscStreet']." ".$aContractDetails[$nDefIdx]['PmscHouseNo']);
    $pdf->nZeilenPos += $nZeile * 2;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscZip']." ".$aContractDetails[$nDefIdx]['PmscTown']);
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscCountry']);
    $pdf->nZeilenPos += $nZeile * 3;


//---
//- Anschrift Rechts
//---
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    $nAdrZeilenPos += 18;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Invoice recipient VAT: ".$aContractDetails[$nDefIdx]['PmscVat']);
    $nAdrZeilenPos += 5;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Bremen, ".date('d.m.Y'));


//---
//- Titel
//---
    $pdf->SetFont($sSchriftart, 'B', ($nTextNormSize + 2));         // Bold
    $sPartialBillNrAdd  = $sPartialBillNr   > 0     ? ".".$sPartialBillNr   : "";   // Partial Bill Nr Erweiterung
    $sId = "PA_". $aContractDetails[$nDefIdx]['ContractID'].$sPartialBillNrAdd ." - ". $sStornoKz ."";
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Payment Advice  - ".$sId);
    $pdf->sInvoiceId = $sId;
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Invoice Header
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Contract: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ContractID']);
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Ship: ");

    $aVesselName = MakeMaxStringLen($aContractDetails[$nDefIdx]['VesselName'], 24, " ", true, true);        // Lange Zeile auftrennen
    WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos, mb_convert_encoding($aVesselName[0], 'ISO-8859-1'));                              // Gekuerzte Zeile ausgeben
    $pdf->nZeilenPos += $nZeile;                                                                            // Zeilenvorschub

    if (trim($aVesselName[1]) != "")                                                                        // Rest der Zeile vorhanden?
    {
        WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos, mb_convert_encoding(trim($aVesselName[1]), 'ISO-8859-1'));                    // Rest der Zeile ausgeben
        $pdf->nZeilenPos += $nZeile;                                                                        // Zeilenvorschub
    }

    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "IMO: ");
    WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['IMO']);
    $pdf->nZeilenPos += $nZeile;

    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Entry Point: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, mb_convert_encoding($aContractDetails[$nDefIdx]['BoardingPoint'], 'ISO-8859-1'));
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Exit Point: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, mb_convert_encoding($aContractDetails[$nDefIdx]['DropOffPoint'], 'ISO-8859-1'));
    $pdf->nZeilenPos += $nZeile * 3;


//---
//- Notice
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Notice: ");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    $pdf->SetXY($nSpalte1, $pdf->nZeilenPos - 3);
    $pdf->MultiCell(0, $nZeile, $aInvoiceData[$nDefIdx]['Remarks'], 0, 'L', 0);
    $pdf->nZeilenPos = $pdf->GetY() + ($nZeile * 2);


//---
//- Headline
//---
    $nSpalte1           = $nDefLSpPos + 32;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 118;                        // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 153;                        // Pos Spalte 3
    $nSumSpalte1        =  84;
    $nSumSpalte2        =  97;


//---
//- Festpreis
//---
    if ($bFix == true)                                              // Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, "Lump sum:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Agreement for up to  ". $nDays ."  ". $sDayText ."");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nLumpSum, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }
    else                                                            // Kein Festpreis sondern Einzelabrechnung
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, "Team:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Rate per day  USD ". number_format($nSecTeamRate, $nPostCurrency, ',', '.') ."  / ". $nDays ."  ". $sTeamDaysText ."");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nSecTeamSum, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Standby Rate per day  USD ". number_format($nSecTeamStandbyRate, $nPostCurrency, ',', '.') ."  / ". $nDays ."  ". $sTeamStandbyDaysText ."");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Additional Days
//---
    $nAddSecTeamSum = 0;

    if (($nSectTeamDays != 0) ||                                    // Add. Teamdays vorhanden?
        ($nSecTeamStandbyDays != 0))                                // oder Add. Standby Days vorhanden?
    {
        $nAddSecTeamSum = ($nSectTeamDays * $nSecTeamRate) + ($nSecTeamStandbyDays * $nSecTeamStandbyRate);

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, "Additional days:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
    }

    if ($nSectTeamDays != 0)                                        // Add. Teamdays vorhanden?
    {
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Rate per day  USD ". number_format($nSecTeamRate, $nPostCurrency, ',', '.') ."  / ". $nSectTeamDays ."  ". $sTeamDaysText ."");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nAddSecTeamSum, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }

    if ($nSecTeamStandbyDays != 0)                                  // Add. Standby Days vorhanden?
    {
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "StandbyRate per day  USD ". number_format($nSecTeamStandbyRate, $nPostCurrency, ',', '.') ."  / ". $nSecTeamStandbyDays ."  ". $sTeamStandbyDaysText ."");

        if ($nSectTeamDays == 0)                                    // Add. Teamdays vorhanden?
        {
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nAddSecTeamSum, $nPostCurrency, ',', '.'), "R");
        }

        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Mobilisation
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Mobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nMobiliSum, $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Demobilisation
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Demobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nDemobiliSum, $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Other cost
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift

        for ($i = 1; $i <= $nAnzOtherLines; $i++)
        {
            $sTextFeld  = "Other".$i."Text";
            $sValueFeld = "Other".$i;

            if (($aInvoiceData[$nDefIdx][$sTextFeld] != "") &&
                ($aInvoiceData[$nDefIdx][$sValueFeld] != ""))
            {
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $aInvoiceData[$nDefIdx][$sTextFeld]);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx][$sValueFeld], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;
            }
        } // for

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nOtherSum, $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Final Additional
//---
    if (($nFinalAddSum != 0) &&                                     // Final Additional vorhanden ?
        ($sFinalAddText != ""))                                     // Final Additional vorhanden ?
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final alteration:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        $pdf->SetXY($nSpalte1, $pdf->nZeilenPos - 2.5);
        $pdf->MultiCell(90, $nZeile, $sFinalAddText, 0, 'L', 0);
        $pdf->nZeilenPos = ($pdf->GetY() - 2);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nFinalAddSum, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Total Invoiced
//---
    $pdf->nZeilenPos += $nZeile;
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Invoiced charges:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nTotalNetto, $nPostCurrency, ',', '.'), "R");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $pdf->nZeilenPos += $nZeile;


//---
//-  Received Tax
//---
    if ($bTaxExemption == false)                                    // Nur wenn Tax vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Invoiced Tax:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $sTaxDutyText);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $nTaxDutyProz, "R");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nTaxDutySum, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Total Received
//---
    if ($nTaxDutyProz > 0)
    {
        $nReceivedCharges   = ($nReceived * 100) / (100 + $nTaxDutyProz);
        $nReceivedTax       = $nReceived - $nReceivedCharges;
    }
    else
        $nReceivedCharges = $nReceived;

    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Received charges:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nReceivedCharges, $nPostCurrency, ',', '.'), "R");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $pdf->nZeilenPos += $nZeile;

    if ($bTaxExemption == false)                                    // Nur wenn Tax vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Received tax:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $nTaxDutyProz, "R");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nReceivedTax, $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Commission
//---
    if ($nTotalCommision > 0)                                       // MRQ Commission vorhanden ?
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  Total (see attachment)");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($nInvoiceAmountMrq, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Preliminary Credit Note
//---
    if ($nPaid2Pmsc != 0)
    {
        $pdf->nZeilenPos += $nZeile;
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
        WritePdf($pdf, $nSpalte1, $pdf->nZeilenPos, "Preliminary Credit Note");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, " -".number_format($nPaid2Pmsc, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Invoice Betrag
//---
    $pdf->nZeilenPos += $nZeile;
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Credit Amount:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nInvoiceAmountPmsc, $nPostCurrency, ',', '.'), "R");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Pricing Footer
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Comment:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "All monetary amounts mentioned are in USD.");
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Bankdaten
//---
    $sRecipient = $aContractDetails[$nDefIdx]['PmscRecipient'] == "" ? $aContractDetails[$nDefIdx]['PmscName'] : $aContractDetails[$nDefIdx]['PmscRecipient'];
    $sBankdetails0 = "Name of Recipient: ".$sRecipient;
    $sBankdetails1 = "Bank: ".$aContractDetails[$nDefIdx]['PmscBankName'];
    $sBankdetails2 = "Bank Account: ".$aContractDetails[$nDefIdx]['PmscBankAccount'];
    $sBankdetails3 = "SWIFT: ".$aContractDetails[$nDefIdx]['PmscSwift'];
    $sBankdetails4 = "IBAN: ".$aContractDetails[$nDefIdx]['PmscIban'];
    $sBankdetails5 = "Reference: ".$sId;

    $pdf->SetFont($sSchriftart, 'B', $nBankdetailSize);             // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "We remit the last mentioned amount on behalf of:");
    $pdf->nZeilenPos += $nZeile;
    $pdf->SetFont($sSchriftart, '', $nBankdetailSize);              // Normalschrift
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoName'].", ".$aContractDetails[$nDefIdx]['SoTown']);
    $pdf->nZeilenPos += $nZeile;
    $pdf->SetFont($sSchriftart, 'B', $nBankdetailSize);             // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "to the following bank account: ");
    $pdf->nZeilenPos += ($nZeile * 2);

    $pdf->SetFont($sSchriftart, '', $nBankdetailSize);              // Normalschrift
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails0);
    $pdf->nZeilenPos += 4;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails1);
    $pdf->nZeilenPos += 4;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails2);
    $pdf->nZeilenPos += 4;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails3);
    $pdf->nZeilenPos += 4;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails4);
    $pdf->nZeilenPos += 4;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails5);

    if ($nInvoiceAmountMrq > 0)                                     // MRQ Betrag vorhanden
        CreatePdfInvoiceFinalAttachment($pdf, $aContractDetails, $aInvoiceData, $aInvoiceAmount, $aSumCommission, $sSchriftart, $nTextNormSize, $nDefLSpPos, $nSpalte1, $nSpalte2, $nSumSpalte2, $nZeile, $sId, $bFinal, $bComMin, $nCommissionMinFix);

    return $aInvoiceAmount;                                         // zurueck Invoice Array
} // CreatePdfInvoicePmscFinal()


//---------------------------------------------------------------------------
//- Name        :   CreatePdfInvoiceSoFinal                                 -
//- Descript    :   Invoice fuer Ship Owner als PDF erzeugen                -
//- Info        :   Neue Invoice Version zum Erzeugen der ShipManager Final -
//-                     Invoice. Die alte Version CreateInvoiceSoFinalPdf() -
//-                     bleibt aus Kompatibilitaetsgruenden erhalten        -
//- Args        :   (zeiger) $pdf               - Zeiger auf PDF            -
//-                 (int)    $nInvoiceId        - Invoice ID                -
//-                 (int)    $nContractRefId    - Contract Referenz ID      -
//-                 (bool)   $bFinal            - true = Final / false Prov.-
//-                 (bool)   $bDraft            - true = Muster / false Orig-
//- Ret-Values  :   (array)  $aInvoiceAmount    - Rechnungsbetraege         -
//- created     :    3.08.2015 - B. Fischer                                 -
//- change      :    7.09.2015 - B. Fischer                                 -
//-                     - Layout Bankdetails Ausgabe geaendert              -
//-                 15.09.2015 - B. Fischer                                 -
//-                     - FinalAlteration Text aus Multi Cell ausgeben      -
//-                 24.09.2015 - B. Fischer                                 -
//-                     - Bankdetails Schriftgroesse 10 statt 8             -
//-                     - Bankdetails Reference zugefuegt                   -
//-                  2.11.2015 - B. Fischer                                 -
//-                     - IMO in PricingHeader eingebunden                  -
//-                  8.12.2015 - B. Fischer                                 -
//-                     - c/o nur ausgeben, wenn gefuellt                   -
//-                 14.03.2015 - B. Fischer                                 -
//-                     - Zu langen Company Name kuerzen und 2zeilig ausgeb.-
//-                 19.05.2017 - B. Fischer                                 -
//-                     - GetLfdContrNr() eingebunden                       -
//-                 27.02.2018 - B. Fischer                                 -
//-                     - Emb-/Disembarkation + Date/Time koennen nun auch  -
//-                         aus Final Invoice Daten kommen                  -
//-                 28.02.2018 - B. Fischer                                 -
//-                     - IntRefNo eingebunden                              -
//-                 19.06.2018 - B. Fischer                                 -
//-                     - Name of Recipient + Address geaendert             -
//-                 17.07.2018 - B. Fischer                                 -
//-                     - $sStornoKz eingebunden                            -
//-                 24.09.2018 - B. Fischer                                 -
//-                     - Recipient Text geaendert                          -
//-                 17.05.2019 - B. Fischer                                 -
//-                     - $sPartialBillNr eingebunden                       -
//-                 27.05.2019 - B. Fischer                                 -
//-                     - Vesselname bei Ueberlaenge zweizeilig             -
//-                  3.07.2019 - B. Fischer                                 -
//-                     - Embarkation/Disembarkation -> Entry/Exit umbenannt-
//-                 12.08.2019 - B. Fischer                                 -
//-                     - $aIntRefNo zugefuegt (2-zeilige Ausgabe)          -
//-                 22.10.2019 - B. Fischer                                 -
//-                     - Entry Point + Exit Poit jeweils eine Zeile        -
//-                     - PaymentDue eingebunden                            -
//-                 11.05.2021 - B. Fischer                                 -
//-                     - Zu langen c/o kuerzen und 2zeilig ausgeben        -
//---------------------------------------------------------------------------

function CreatePdfInvoiceSoFinal($pdf, $nInvoiceId, $nContractRefId, $bFinal, $bDraft)
{
    global $nPostCurrency;                                          // Nachkommastellen

    $nDefIdx            =   1;                                      // Default Index
    $nZeile             =   5;                                      // Zeilenhoehe
    $nDefLSpPos         =  20;                                      // Default Spaltenposition Rand Links
    $nDefRSpPos         = 170;                                      // Default Spaltenposition Rand Rechts
    $nAdrRSpPos         = 135;                                      // Adressfeld Rechts Position   156
    $nTextNormSize      =  10;                                      // Normale Schriftgroesse
    $nBankdetailSize    =  10;                                      // Schriftgroesse Bankdetails
    $nTextSmall         =   6;                                      // Small Schriftgroesse
    $nTextFooter        =   7;                                      // Footer Schriftgroesse
    $nLineFooter        = 271;                                      // Footer Startzeile
    $nTextLabelSize     =  12;                                      // Label Schriftgroesse
    $sSchriftart        = "Arial";                                  // Schriftart

    $aInvoiceAmount     = [];                                  // Rechnungsbetraege
    $bFix               = false;                                    // Festkosten default nein
    $nDefIdx            = 1;                                        // Default Index
    $nAnzOtherLines     = 4;                                        // Other + TrOther Zeilen

    $aContractDetails        = GetContractPdfData($nContractRefId); // Contract Daten aus DB lesen
    $aInvoiceData            = GetMyInvoiceData($nInvoiceId, $nContractRefId, $bFinal); // Invoice Daten aus DB lesen
    $aShareOfCommission      = GetShareOfCommissions($aContractDetails[$nDefIdx]['PmscID'], $aContractDetails[$nDefIdx]['CompanyID'], $nContractRefId, __LINE__);   // Commission aus DB lesen
    $nProvInvoiceId          = GetProvisionalInvoiceId($nContractRefId);
    $aProvisionalInvoiceData = GetMyInvoiceData($nProvInvoiceId, $nContractRefId, 0);   // Invoice Daten aus DB lesen
    $nPricingId              = GetContractedPricingIdByContractDbId($nContractRefId);
    $aPricingData            = GetMyPricingData($nPricingId, $nContractRefId);          // Invoice Daten aus DB lesen


//---
//- Logo setzen
//---
    $sLogo = GetImageFile($aContractDetails[$nDefIdx]['PmscID']);
    $sLogo == "" ? $sImageFile = "images/companies/spacer.jpg" : $sImageFile = "images/companies/".$sLogo;
    $pdf->setLogoImage($sImageFile);


//---
//- Wasserzeichen - Draft, wenn nicht Original Druck
//---
    if ($bDraft == true)
        $pdf->setWithWatermark(1);


//---
//- PDF Seitenanfang
//---
    $pdf->SetAutoPageBreak(true, 20);                               // Page Break setzen


//---
//- Invoice erzeugen
//---
    $nSpalte1           = $nDefLSpPos + 39;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 90;                         // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 122;                        // Pos Spalte 3

    $pdf->AddPage();                                                // Neue Seite
    $pdf->nZeilenPos = 40;                                          // Y Pos
    $pdf->sType = "PMSC";                                           // Type merken
    $pdf->nDefLSpPos = $nDefLSpPos;                                 // Linke Def Pos merken
    $pdf->nLineFooter = $nLineFooter;                               //
    $pdf->nFontSizeFooter = $nTextFooter;                           // Footer Fond Size merken
    $pdf->sSchriftart = $sSchriftart;                               // Schriftart merken
    $pdf->aContractDetails = $aContractDetails;


//---
//- Summen aus DB
//---
    $bTaxExemption  = ($aInvoiceData[$nDefIdx]['TaxExemption'] != "")   ? true : false;     // Tax Exemption
    $bFix           = ($aInvoiceData[$nDefIdx]['FixCost'] > 0)          ? true : false;     // Flag Festpreis

    $nReceived              = $aProvisionalInvoiceData[$nDefIdx]['PaidSo'] == "" ? 0 : $aProvisionalInvoiceData[$nDefIdx]['PaidSo'];
    $nSectTeamDays          = $aInvoiceData[$nDefIdx]['SecTeamDays'];               // Team Days
    $nSecTeamRate           = $aInvoiceData[$nDefIdx]['SecTeamMembersUsd24'];       // Team Rate
    $nSecTeamStandbyDays    = $aInvoiceData[$nDefIdx]['SecTeamStandbyDays'];        // Team Standby Days
    $nSecTeamStandbyRate    = $aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24']; // Team Standby Rate
    $nDays                  = $aInvoiceData[$nDefIdx]['SecTeamPriceUp2Days'];       // Tage

    $nLumpSum       = $aInvoiceData[$nDefIdx]['FixCost'];           // Lump Sum
    $nSecTeamSumBak = $aInvoiceData[$nDefIdx]['SecTeamSum'];        // Team Sum Save
    $nMobiliSum     = $aInvoiceData[$nDefIdx]['MobiliSum'];         // Mobili Sum
    $nDemobiliSum   = $aInvoiceData[$nDefIdx]['DemobiliSum'];       // Demobili Sum
    $nOtherSum      = $aInvoiceData[$nDefIdx]['OtherSum'];          // Other Sum
    $nFinalAddSum   = $aInvoiceData[$nDefIdx]['FinalAddSum1'];      // Final Alteration Sum
    $nTaxDutyProz   = $aInvoiceData[$nDefIdx]['TaxDutyPercent'];    // Tax Duty Prozent
    $nTaxDutySum    = $aInvoiceData[$nDefIdx]['TaxDutySum'];        // Tax Duty Sum
    $nGrandTotal    = $nReceived != 0 ? $aInvoiceData[$nDefIdx]['GrandTotal'] - $nReceived : $aInvoiceData[$nDefIdx]['GrandTotal']; // Grand Total

    $sFinalAddText  = $aInvoiceData[$nDefIdx]['FinalAddText1'];     // Final Alteration Text
    $sTaxExemption  = trim($aInvoiceData[$nDefIdx]['TaxExemption']); // Tax Exemption
    $sTaxDutyText   = $aInvoiceData[$nDefIdx]['TaxDutyText'];       // Tax Duty Text
    $sStornoKz      = $aInvoiceData[$nDefIdx]['StornoKz'];          // Storno Kennzeichen
    $sPartialBillNr = $aInvoiceData[$nDefIdx]['PartialBillNr'];     // Teil Rechnung Lfd. Nr

    $sDayText               = (abs($nDays) > 1)                 ? "days" : "day";   // Day Text
    $sTeamDaysText          = (abs($nSectTeamDays) > 1)         ? "days" : "day";   // Day Text
    $sTeamStandbyDaysText   = (abs($nSecTeamStandbyDays) > 1)   ? "days" : "day";   // Day Text

    if ((is_countable($aShareOfCommission) ? count($aShareOfCommission) : 0) > 0)                             // Kommissionen vorhanden
    {
        $nCommissionSecTeam  = $aShareOfCommission[$nDefIdx]['CommissionTeam'];         // Komm. Sec Team
        $nCommissionMobili   = $aShareOfCommission[$nDefIdx]['CommissionMobili'];       // Komm. Mobili
        $nCommissionDemobili = $aShareOfCommission[$nDefIdx]['CommissionDemobili'];     // Komm. Demobili
        $nCommissionOther    = $aShareOfCommission[$nDefIdx]['CommissionOther'];        // Komm. Other
        $nCommissionFinalAdd = $aShareOfCommission[$nDefIdx]['CommissionFinalAlter'];   // Komm. Final Add.
    }
    else
    {
        $nCommissionSecTeam  = 0;                                   // Kommission Team
        $nCommissionMobili   = 0;                                   // Kommission Mobili
        $nCommissionDemobili = 0;                                   // Kommission Demobili
        $nCommissionOther    = 0;                                   // Kommission Other
        $nCommissionFinalAdd = 0;                                   // Kommission Final Add
    }

    $sEmbarkation    = $aInvoiceData[$nDefIdx]['EmbarkationPoint']      != "" ? $aInvoiceData[$nDefIdx]['EmbarkationPoint']     : $aContractDetails[$nDefIdx]['BoardingPoint'];
    $sDisembarkation = $aInvoiceData[$nDefIdx]['DisembarkationPoint']   != "" ? $aInvoiceData[$nDefIdx]['DisembarkationPoint']  : $aContractDetails[$nDefIdx]['DropOffPoint'];
    $sBoardingDate   = $aInvoiceData[$nDefIdx]['BoardingDate']          != "" ? $aInvoiceData[$nDefIdx]['BoardingDate']         : $aContractDetails[$nDefIdx]['BoardingEta'];
    $sBoardingTime   = $aInvoiceData[$nDefIdx]['BoardingTime']          != "" ? $aInvoiceData[$nDefIdx]['BoardingTime']         : $aContractDetails[$nDefIdx]['BoardingEtaTime'];
    $sDropOffDate    = $aInvoiceData[$nDefIdx]['DropOffDate']           != "" ? $aInvoiceData[$nDefIdx]['DropOffDate']          : $aContractDetails[$nDefIdx]['DropOffEta'];
    $sDropOffTime    = $aInvoiceData[$nDefIdx]['DropOffTime']           != "" ? $aInvoiceData[$nDefIdx]['DropOffTime']          : $aContractDetails[$nDefIdx]['DropOffEtaTime'];


//---
//- Invoice Summen bilden
//---
    if ($bFix == true)                                              // Festpreis ?
        $nSecTeamSum    = ($nSectTeamDays * $nSecTeamRate) + ($nSecTeamStandbyDays * $nSecTeamStandbyRate); // Team Sum berechnen
    else
        $nSecTeamSum    = $aPricingData[$nDefIdx]['SecTeamSum'];            // Team Sum direkt aus Pricing DB

    $nSumCommSecTeam    = ($nSecTeamSumBak / 100)   * $nCommissionSecTeam;  // Team Kommision berechnen
    $nSumCommMobili     = ($nMobiliSum / 100)   * $nCommissionMobili;       // Mobili Kommission berechnen
    $nSumCommDemobili   = ($nDemobiliSum / 100) * $nCommissionDemobili;     // Demobili Kommission berechnen
    $nSumCommOther      = ($nOtherSum / 100)    * $nCommissionOther;        // Other Kommission berechnen
    $nSumCommiFinalAdd  = ($nFinalAddSum / 100) * $nCommissionFinalAdd;     // Final Add Kommission berechnen

    $aInvoiceAmount['InvoiceAmountSo']   = $nGrandTotal;
    $aInvoiceAmount['InvoiceAmountMrq']  = $nTotalCommision = $nSumCommSecTeam + $nSumCommMobili + $nSumCommDemobili + $nSumCommOther + $nSumCommiFinalAdd;
    $aInvoiceAmount['InvoiceAmountPmsc'] = $nGrandTotal - $nTotalCommision;


//---
//- Anschrift Links
//---
    $nAdrZeilenPos = $pdf->nZeilenPos;
    $pdf->SetFont($sSchriftart, '', $nTextSmall);
    $sAddrZeile = $aContractDetails[$nDefIdx]['PmscName']." ".chr(149)." ".$aContractDetails[$nDefIdx]['PmscStreet']." ".$aContractDetails[$nDefIdx]['PmscHouseNo']." ".chr(149)." ".$aContractDetails[$nDefIdx]['PmscZip']." ".$aContractDetails[$nDefIdx]['PmscTown'];
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sAddrZeile);
    $pdf->nZeilenPos += $nZeile;

    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift

    if (($aContractDetails[$nDefIdx]['ShipCompany'] != "") &&
        ($aContractDetails[$nDefIdx]['ShipZipCode'] != "") &&
        ($aContractDetails[$nDefIdx]['ShipTown'] != "") &&
        ($aContractDetails[$nDefIdx]['ShipStreet'] != ""))
    {
        $aCompanyName    = MakeMaxStringLen($aContractDetails[$nDefIdx]['ShipCompany'], 55, " ", true, true);   // Lange Zeile auftrennen
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding($aCompanyName[0], 'ISO-8859-1'));                           // Gekuerzte Zeile ausgeben
        $pdf->nZeilenPos += $nZeile;                                                                            // Zeilenvorschub

        if (trim($aCompanyName[1]) != "")                                                                       // Rest der Zeile vorhanden?
        {
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding(trim($aCompanyName[1]), 'ISO-8859-1'));                 // Rest der Zeile ausgeben
            $pdf->nZeilenPos += $nZeile;                                                                        // Zeilenvorschub
        }

        if ($aContractDetails[$nDefIdx]['ShipCompanyCO'] != "")
        {
//          WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "c/o ".utf8_decode($aContractDetails[$nDefIdx]['ShipCompanyCO']));
            $aCO = MakeMaxStringLen($aContractDetails[$nDefIdx]['ShipCompanyCO'], 55, " ", true, true);         // Lange Zeile auftrennen
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "c/o ".mb_convert_encoding($aCO[0], 'ISO-8859-1'));
            $pdf->nZeilenPos += $nZeile;

            if (trim($aCO[1]) != "")                                                                            // Rest der Zeile vorhanden?
            {
                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding(trim($aCO[1]), 'ISO-8859-1'));                      // Rest der Zeile ausgeben
                $pdf->nZeilenPos += $nZeile;                                                                    // Zeilenvorschub
            }
        }

        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding($aContractDetails[$nDefIdx]['ShipStreet'], 'ISO-8859-1'));
        $pdf->nZeilenPos += $nZeile * 2;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ShipZipCode']."  ".mb_convert_encoding($aContractDetails[$nDefIdx]['ShipTown'], 'ISO-8859-1'));
        $pdf->nZeilenPos += $nZeile * 3;
    }
    else
    {
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoName']);
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoStreet']." ".$aContractDetails[$nDefIdx]['SoHouseNo']);
        $pdf->nZeilenPos += $nZeile * 2;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoZip']." ".$aContractDetails[$nDefIdx]['SoTown']);
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoCountry']);
        $pdf->nZeilenPos += $nZeile * 3;
    }


//---
//- Anschrift Rechts
//---
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    $sVat = (ltrim($aContractDetails[$nDefIdx]['VesselVatId']) != "") ? ltrim($aContractDetails[$nDefIdx]['VesselVatId']) : ltrim($aContractDetails[$nDefIdx]['SoVat']);
    $nAdrZeilenPos += 18;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Invoice recipient VAT: ".$sVat);
    $nAdrZeilenPos += 7;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Bremen, ".date('d.m.Y'));


//---
//- Titel       $sPartialBillNr
//---
    $pdf->SetFont($sSchriftart, 'B', ($nTextNormSize + 2));         // Bold
    $sStornoAdd         = $sStornoKz        != ""   ? " - ".$sStornoKz      : "";           // Storno Kennzeichen Erweiterung
    $sPartialBillNrAdd  = $sPartialBillNr   > 0     ? ".".$sPartialBillNr   : "";           // Partial Bill Nr Erweiterung
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Invoice  - INV_". $aContractDetails[$nDefIdx]['ContractID'].$sPartialBillNrAdd.$sStornoAdd ."");
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Pricing Header
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Contract: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ContractID']);
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Ship: ");

    $aVesselName = MakeMaxStringLen($aContractDetails[$nDefIdx]['VesselName'], 24, " ", true, true);        // Lange Zeile auftrennen
    WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos, mb_convert_encoding($aVesselName[0], 'ISO-8859-1'));                              // Gekuerzte Zeile ausgeben
    $pdf->nZeilenPos += $nZeile;                                                                            // Zeilenvorschub

    if (trim($aVesselName[1]) != "")                                                                        // Rest der Zeile vorhanden?
    {
        WritePdf($pdf, $nSpalte3, $pdf->nZeilenPos, mb_convert_encoding(trim($aVesselName[1]), 'ISO-8859-1'));                    // Rest der Zeile ausgeben
        $pdf->nZeilenPos += $nZeile;                                                                        // Zeilenvorschub
    }

    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Int.Reference No.: ");
    $aIntRefNo = MakeMaxStringLen($aContractDetails[$nDefIdx]['IntRefNo'], 24, " ", true, true);            // Lange Zeile auftrennen
    WritePdf($pdf, $nSpalte1, $pdf->nZeilenPos, mb_convert_encoding($aIntRefNo[0], 'ISO-8859-1'));                                // Gekuerzte Zeile ausgeben
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "IMO: ");
    WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['IMO']);
    $pdf->nZeilenPos += $nZeile;                                                                            // Zeilenvorschub

    if (trim($aIntRefNo[1]) != "")                                                                          // Rest der Zeile vorhanden?
    {
        WritePdf($pdf, $nSpalte1, $pdf->nZeilenPos, mb_convert_encoding(trim($aIntRefNo[1]), 'ISO-8859-1'));                      // Rest der Zeile ausgeben
        $pdf->nZeilenPos += $nZeile;                                                                        // Zeilenvorschub
    }

    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Entry Point: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, mb_convert_encoding($sEmbarkation, 'ISO-8859-1'));
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Exit Point: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, mb_convert_encoding($sDisembarkation, 'ISO-8859-1'));

    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Date/Time (GMT): ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $sBoardingDate." / ". $sBoardingTime);
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Date/Time (GMT): ");
    WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $sDropOffDate." / ". $sDropOffTime);


//---
//- Headline
//---
    $nSpalte1           = $nDefLSpPos + 33;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 118;                        // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 153;                        // Pos Spalte 3
    $nSumSpalte1        =  84;
    $nSumSpalte2        =  97;


//---
//- Notice
//---
    $pdf->nZeilenPos += $nZeile * 2;
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Notice: ");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    $pdf->SetXY($nSpalte1, $pdf->nZeilenPos - 3);
    $pdf->MultiCell(0, $nZeile, $aInvoiceData[$nDefIdx]['Remarks'], 0, 'L', 0);
    $pdf->nZeilenPos = $pdf->GetY() + ($nZeile * 2);


//---
//- Festpreis
//---
    if ($bFix == true)                                              // Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, "Lump sum:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Agreement for up to  ". $nDays ."  ". $sDayText ."");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nLumpSum, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }
    else                                                            // Kein Festpreis sondern Einzelabrechnung
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, "Team:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Rate per day  USD ". number_format($nSecTeamRate, $nPostCurrency, ',', '.') ."  / ". $nDays ."  ". $sTeamDaysText ."");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nSecTeamSum, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Standby Rate per day  USD ". number_format($nSecTeamStandbyRate, $nPostCurrency, ',', '.') ."  / ". $nDays ."  ". $sTeamStandbyDaysText ."");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Additional Days
//---
    $nAddSecTeamSum = 0;

    if (($nSectTeamDays != 0) ||                                    // Add. Teamdays vorhanden?
        ($nSecTeamStandbyDays != 0))                                // oder Add. Standby Days vorhanden?
    {
        $nAddSecTeamSum = ($nSectTeamDays * $nSecTeamRate) + ($nSecTeamStandbyDays * $nSecTeamStandbyRate);

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, "Additional days:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
    }

    if ($nSectTeamDays != 0)                                        // Add. Teamdays vorhanden?
    {
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Rate per day  USD ". number_format($nSecTeamRate, $nPostCurrency, ',', '.') ."  / ". $nSectTeamDays ."  ". $sTeamDaysText ."");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nAddSecTeamSum, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }

    if ($nSecTeamStandbyDays != 0)                                  // Add. Standby Days vorhanden?
    {
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "StandbyRate per day  USD ". number_format($nSecTeamStandbyRate, $nPostCurrency, ',', '.') ."  / ". $nSecTeamStandbyDays ."  ". $sTeamStandbyDaysText ."");

        if ($nSectTeamDays == 0)                                    // Add. Teamdays vorhanden?
        {
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nAddSecTeamSum, $nPostCurrency, ',', '.'), "R");
        }

        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Mobilisation
//---
    if (($bFix == false) &&                                         // Keine Festkosten
        ($nMobiliSum != 0))                                         // Summe != 0
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Mobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nMobiliSum, $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Demobilisation
//---
    if (($bFix == false) &&                                         // Keine Festkosten
        ($nDemobiliSum != 0))                                       // Sumen != 0
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Demobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nDemobiliSum, $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Other cost
//---
    if (($bFix == false) &&                                         // Keine Festkosten
        ($nOtherSum != 0))                                          // Summe != 0
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift

        for ($i = 1; $i <= $nAnzOtherLines; $i++)
        {
            $sTextFeld  = "Other".$i."Text";
            $sValueFeld = "Other".$i;

            if (($aInvoiceData[$nDefIdx][$sTextFeld] != "") &&
                ($aInvoiceData[$nDefIdx][$sValueFeld] != ""))
            {
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $aInvoiceData[$nDefIdx][$sTextFeld]);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx][$sValueFeld], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;
            }
        } // for

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nOtherSum, $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Final Additional
//---
    if (($nFinalAddSum != 0) &&                                     // Final Additional vorhanden ?
        ($sFinalAddText != ""))                                     // Final Additional vorhanden ?
    {
        $pdf->nZeilenPos += $nZeile;
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final alteration:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        $pdf->SetXY($nSpalte1, $pdf->nZeilenPos - 2.5);
        $pdf->MultiCell(90, $nZeile, $sFinalAddText, 0, 'L', 0);
        $pdf->nZeilenPos = ($pdf->GetY() - 2);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nFinalAddSum, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Tax
//---
    if ($bTaxExemption == true)                                     // Tax Exemption vorhanden
    {
        $pdf->nZeilenPos += $nZeile;
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Tax Exemption:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $sTaxExemption);
    }
    else
    {
        $pdf->nZeilenPos += $nZeile;
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);           // Bold
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Tax:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);            // Normalschrift
        WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $sTaxDutyText);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $nTaxDutyProz, "R");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nTaxDutySum, $nPostCurrency, ',', '.'), "R");
    }


//---
//- Preliminary Invoice received
//---
    if ($nReceived != 0)
    {
        $pdf->nZeilenPos += $nZeile;
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
        WritePdf($pdf, $nSpalte1, $pdf->nZeilenPos, "- Preliminary Invoice received");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, " -".number_format($nReceived, $nPostCurrency, ',', '.'), "R");
    }


//---
//- Invoice Amount
//---
    $pdf->nZeilenPos += $nZeile * 2;
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Unpaid balance / Invoice Amount:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nGrandTotal, $nPostCurrency, ',', '.'), "R");
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Payment due
//---
    if ($aInvoiceData[$nDefIdx]['PaymentDue'] == "21 days")
    {
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Payment within 21 days from date of invoice.");
        $pdf->nZeilenPos += $nZeile * 2;
    }
    elseif ($aInvoiceData[$nDefIdx]['PaymentDue'] == "at once")
    {
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Payment due from date of invoice.");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Bankdaten
//---
    if ($aInvoiceAmount['InvoiceAmountSo'] >= 0)                    // Rechnungsbetrag > 0
    {
        $sBankdetails0  = "Please remit the last mentioned amount to the following bank account:";
        $sBankdetails1  = "MRQ Octopus UG";
        $sBankdetails1a = "Marcusallee 16, 28359 Bremen, Germany";
        $sBankdetails2  = $aContractDetails[$nDefIdx]['MrqBankname'];
        $sBankdetails3  = $aContractDetails[$nDefIdx]['MrqAccount'];
        $sBankdetails4  = $aContractDetails[$nDefIdx]['MrqSwift'];
        $sBankdetails5  = $aContractDetails[$nDefIdx]['MrqIban'];

        $sReference = $aContractDetails[$nDefIdx]['IMO'].GetLfdContrNr($aContractDetails[$nDefIdx]['ContractID']);
        $sBankdetails6 = $sReference.$sStornoAdd;
    }
    else                                                            // Gutschrift
    {
        $sBankdetails0  = "We remit the last mentioned amount to the following bank account:";
        $sBankdetails1  = $aContractDetails[$nDefIdx]['SoName'];
        $sBankdetails1a = "";
        $sBankdetails2  = $aContractDetails[$nDefIdx]['SoBankname'];
        $sBankdetails3  = $aContractDetails[$nDefIdx]['SoAccount'];
        $sBankdetails4  = $aContractDetails[$nDefIdx]['SoSwift'];
        $sBankdetails5  = $aContractDetails[$nDefIdx]['SoIban'];
//      $sBankdetails6  = "Reference: INV_".$aContractDetails[$nDefIdx]['ContractID'];

        $sReference = $aContractDetails[$nDefIdx]['IMO'].GetLfdContrNr($aContractDetails[$nDefIdx]['ContractID']);
        $sBankdetails6 = $sReference.$sStornoAdd;
    }

    $nNewColor = 255;                                                 // Schwarz | 255 = rot;

    $pdf->SetFont($sSchriftart, '', $nBankdetailSize);              // Normalschrift
    $pdf->SetTextColor(0, 0, 0);                                    // Textfarbe einstellen
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails0);

    if ($nNewColor > 0)
    {
        $pdf->nZeilenPos += $nZeile * 1.5;
        $pdf->SetTextColor($nNewColor, 0, 0);                       // Textfarbe einstellen
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Important notice: Please note our new banking details!");

    }

    $pdf->nZeilenPos += $nZeile * 2;
    $pdf->SetTextColor(0, 0, 0);                                    // Textfarbe einstellen
    WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, mb_convert_encoding("Name of Recipient: ", 'ISO-8859-1'));
    $pdf->SetTextColor($nNewColor, 0, 0);                       // Textfarbe einstellen
    WritePdf($pdf, $pdf->GetX(), $pdf->nZeilenPos, mb_convert_encoding($sBankdetails1, 'ISO-8859-1'));
    $pdf->nZeilenPos += 4;

    if ($sBankdetails1a != "")
    {
        $pdf->SetTextColor(0, 0, 0);                                // Textfarbe einstellen
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Address: ");
        $pdf->SetTextColor($nNewColor, 0, 0);                       // Textfarbe einstellen
        WritePdf($pdf, $pdf->GetX(), $pdf->nZeilenPos, $sBankdetails1a);
        $pdf->nZeilenPos += 4;
    }

    $pdf->SetTextColor(0, 0, 0);                                    // Textfarbe einstellen
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Bank: ");
    $pdf->SetTextColor($nNewColor, 0, 0);                           // Textfarbe einstellen
    WritePdf($pdf, $pdf->GetX(), $pdf->nZeilenPos, $sBankdetails2);
    $pdf->nZeilenPos += 4;
    $pdf->SetTextColor(0, 0, 0);                                    // Textfarbe einstellen
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Bank Account: ");
    $pdf->SetTextColor($nNewColor, 0, 0);                           // Textfarbe einstellen
    WritePdf($pdf, $pdf->GetX(), $pdf->nZeilenPos, $sBankdetails3);
    $pdf->nZeilenPos += 4;
    $pdf->SetTextColor(0, 0, 0);                                    // Textfarbe einstellen
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "SWIFT: ");
    $pdf->SetTextColor($nNewColor, 0, 0);                           // Textfarbe einstellen
    WritePdf($pdf, $pdf->GetX(), $pdf->nZeilenPos, $sBankdetails4);
    $pdf->nZeilenPos += 4;
    $pdf->SetTextColor(0, 0, 0);                                    // Textfarbe einstellen
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "IBAN: ");
    $pdf->SetTextColor($nNewColor, 0, 0);                           // Textfarbe einstellen
    WritePdf($pdf, $pdf->GetX(), $pdf->nZeilenPos, $sBankdetails5);
    $pdf->nZeilenPos += 4;
    $pdf->SetTextColor(0, 0, 0);                                    // Textfarbe einstellen
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Reference: ");
    $pdf->SetTextColor($nNewColor, 0, 0);                           // Textfarbe einstellen
    WritePdf($pdf, $pdf->GetX(), $pdf->nZeilenPos, $sBankdetails6);
    $pdf->SetTextColor(0, 0, 0);                                    // Textfarbe einstellen

    return $aInvoiceAmount;
} // CreatePdfInvoiceSoFinal()


//---------------------------------------------------------------------------
//- Name        :   CreatePdfReminderSo                                     -
//- Descript    :   Reminder fuer Ship Owner als PDF erzeugen               -
//- Args        :   (zeiger) $pdf               - Zeiger auf PDF            -
//-                 (int)    $nInvoiceId        - Invoice ID                -
//-                 (int)    $nContractRefId    - Contract Referenz ID      -
//- Ret-Values  :   keine (void)                                            -
//- created     :   12.08.2015 - B. Fischer                                 -
//- change      :   20.09.2018 - B. Fischer                                 -
//-                     - MRQ Bankdaten geaendert                           -
//-                 21.05.2019 - B. Fischer                                 -
//-                     - $sPartialBillNr eingebunden                       -
//---------------------------------------------------------------------------

function CreatePdfReminderSo($pdf, $nInvoiceId, $nContractRefId)
{
    global $nPostCurrency;                                          // Nachkommastellen

    $nDefIdx            =   1;                                      // Default Index
    $nZeile             =   5;                                      // Zeilenhoehe
    $nZeileSmall        =   2.5;                                        // Zeilenhoehe Small Schrift
    $nZeileBankDetails  =   4;                                      // Zeilenhoehe Bankdetails Schrift
    $nDefLSpPos         =  20;                                      // Default Spaltenposition Rand Links
    $nDefRSpPos         = 170;                                      // Default Spaltenposition Rand Rechts
    $nAdrRSpPos         = 137;                                      // Adressfeld Rechts Position   156
    $nTextNormSize      =  10;                                      // Normale Schriftgroesse
    $nBankdetailSize    =   8;                                      // Schriftgroesse Bankdetails
    $nTextSmall         =   6;                                      // Small Schriftgroesse
    $nTextFooter        =   7;                                      // Footer Schriftgroesse
    $nLineFooter        = 271;                                      // Footer Startzeile
    $nTextLabelSize     =  12;                                      // Label Schriftgroesse
    $sSchriftart        = "Arial";                                  // Schriftart
    $nDefIdx            = 1;                                        // Default Index

    $aContractDetails   = GetContractPdfData($nContractRefId);                      // Contract Daten aus DB lesen
    $aInvoiceData       = GetMyInvoiceData($nInvoiceId, $nContractRefId, true);     // Invoice Daten aus DB lesen
    $sPartialBillNr = $aInvoiceData[$nDefIdx]['PartialBillNr'];     // Teil Rechnung Lfd. Nr
    $sPartialBillNrAdd  = $sPartialBillNr   > 0     ? ".".$sPartialBillNr   : "";           // Partial Bill Nr Erweiterung


//---
//- Logo setzen
//---
    $pdf->sType = "REMINDER";                                       // Type merken
    $sImageFile = "images/companies/mrq.jpg";                       // Image festlegen
    $pdf->setLogoImage($sImageFile);                                // Image -> PDF Object


//---
//- PDF Seitenanfang
//---
    $pdf->SetAutoPageBreak(true, 10);                               // Page Break setzen


//---
//- Reminder erzeugen
//---
    $nSpalte1           = $nDefLSpPos + 39;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 90;                         // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 122;                        // Pos Spalte 3

    $pdf->AddPage();                                                // Neue Seite
    $pdf->nZeilenPos = 46;                                          // Y Pos
    $pdf->nDefLSpPos = $nDefLSpPos;                                 // Linke Def Pos merken
    $pdf->nLineFooter = $nLineFooter;                               //
    $pdf->nFontSizeFooter = $nTextFooter;                           // Footer Fond Size merken
    $pdf->sSchriftart = $sSchriftart;                               // Schriftart merken
    $pdf->aContractDetails = $aContractDetails;


//---
//- Anschrift Links
//---
    $nAdrZeilenPos = $pdf->nZeilenPos;
    $pdf->SetFont($sSchriftart, '', $nTextSmall);                   // Normalschrift
    $sTxt = "MRQ Octopus UG";
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding($sTxt, 'ISO-8859-1'));
    $pdf->nZeilenPos += 3;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Marcusallee 16 - 28359 Bremen");
    $pdf->nZeilenPos += $nZeile;

    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift

    if (($aContractDetails[$nDefIdx]['ShipCompany'] != "") &&
        ($aContractDetails[$nDefIdx]['ShipZipCode'] != "") &&
        ($aContractDetails[$nDefIdx]['ShipTown'] != "") &&
        ($aContractDetails[$nDefIdx]['ShipStreet'] != ""))
    {
        $aCompanyName    = MakeMaxStringLen($aContractDetails[$nDefIdx]['ShipCompany'], 55, " ", true, true);   // Lange Zeile auftrennen
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding($aCompanyName[0], 'ISO-8859-1'));
        $pdf->nZeilenPos += $nZeile;

        if (trim($aCompanyName[1]) != "")                                                                       // Rest der Zeile vorhanden?
        {
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding(trim($aCompanyName[1]), 'ISO-8859-1'));                 // Rest der Zeile ausgeben
            $pdf->nZeilenPos += $nZeile;                                                                        // Zeilenvorschub
        }

        if ($aContractDetails[$nDefIdx]['ShipCompanyCO'] != "")
        {
//          WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "c/o ".utf8_decode($aContractDetails[$nDefIdx]['ShipCompanyCO']));
            $aCO = MakeMaxStringLen($aContractDetails[$nDefIdx]['ShipCompanyCO'], 55, " ", true, true);         // Lange Zeile auftrennen
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "c/o ".mb_convert_encoding($aCO[0], 'ISO-8859-1'));
            $pdf->nZeilenPos += $nZeile;

            if (trim($aCO[1]) != "")                                                                            // Rest der Zeile vorhanden?
            {
                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding(trim($aCO[1]), 'ISO-8859-1'));                      // Rest der Zeile ausgeben
                $pdf->nZeilenPos += $nZeile;                                                                    // Zeilenvorschub
            }
        }

        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding($aContractDetails[$nDefIdx]['ShipStreet'], 'ISO-8859-1'));
        $pdf->nZeilenPos += $nZeile * 2;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ShipZipCode']." ".$aContractDetails[$nDefIdx]['ShipTown']);
        $pdf->nZeilenPos += $nZeile * 3;
    }
    else
    {
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoName']);
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding($aContractDetails[$nDefIdx]['SoStreet'], 'ISO-8859-1')." ".$aContractDetails[$nDefIdx]['SoHouseNo']);
        $pdf->nZeilenPos += $nZeile * 2;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoZip']." ".$aContractDetails[$nDefIdx]['SoTown']);
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoCountry']);
        $pdf->nZeilenPos += $nZeile * 3;
    }


//---
//- Anschrift Rechts
//---
    $pdf->SetFont($sSchriftart, '', $nBankdetailSize);                  // Normalschrift
    $sVat = (ltrim($aContractDetails[$nDefIdx]['VesselVatId']) != "") ? ltrim($aContractDetails[$nDefIdx]['VesselVatId']) : ltrim($aContractDetails[$nDefIdx]['SoVat']);
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Youssef Fakie");
    $nAdrZeilenPos += ($nZeileBankDetails * 2);
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Tel.: +49 (0)151 571 674 51");
    //~ $nAdrZeilenPos += $nZeileBankDetails;
    //~ WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Fax.: +49 (0)421 5907-4144");
    $nAdrZeilenPos += $nZeileBankDetails;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "billing@mrquality.de");
    $nAdrZeilenPos += $nZeileBankDetails;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "www.mrquality.de");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    $nAdrZeilenPos += ($nZeileBankDetails * 4);
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Bremen, ".date('d.m.Y'));


    $pdf->nZeilenPos = 100;                                         // Y Pos neu definieren


//---
//- Betreff
//---
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Reminder");
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Invoice - ".GetFileNameIntro($aInvoiceData[$nDefIdx]['FilenameSo'])."_".$aContractDetails[$nDefIdx]['ContractID'].$sPartialBillNrAdd);
    $pdf->nZeilenPos += $nZeile * 5;


//---
//- Betreff
//---
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Dear Sir or Madam,");
    $pdf->nZeilenPos += $nZeile * 2;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "According to our records, we have not yet received a remittance for the attached invoice with due date on ");
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['DueDate'].".");
    $pdf->nZeilenPos += $nZeile * 2;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "We would appreciate it if you clear your account whithin the next 7 days.");
    $pdf->nZeilenPos += $nZeile * 2;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "If you have already sent your payment, please disregard this reminder.");
    $pdf->nZeilenPos += $nZeile * 3;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Best Regards,");
    $pdf->nZeilenPos += $nZeile * 2;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Youssef Fakie");
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Footer
//---
    $nSpalte1           = $nDefLSpPos;                              // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 60;                         // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 130;                        // Pos Spalte 3

    $pdf->SetY(-24);
    $nZeile = $nLZeile = $nMZeile = $nRZeile = $pdf->GetY();
    $pdf->SetFont($sSchriftart, '', $nTextSmall);
    $pdf->SetXY($nDefLSpPos, $nZeile);


//---
//- Footer Block links
//---
    WritePdf($pdf, $nSpalte1, $nLZeile, "MRQ Octopus UG");
    $nLZeile += $nZeileSmall;
    WritePdf($pdf, $nSpalte1, $nLZeile, "Marcusallee 16 ".chr(149)." 28359 Bremen");
    $nLZeile += $nZeileSmall;
    WritePdf($pdf, $nSpalte1, $nLZeile, "Tel.: +49 (0)151 571 674 51");
    $nLZeile += $nZeileSmall;
    WritePdf($pdf, $nSpalte1, $nLZeile, "contact@mrquality.de ".chr(149)." www.mrquality.de");
    $nLZeile += $nZeileSmall;


//---
//- Footer Block Mitte
//---
    WritePdf($pdf, $nSpalte2, $nMZeile, "Registry court: Amtsgericht Bremen ".chr(149)." HRB 37073");
    $nMZeile += $nZeileSmall * 2;
    WritePdf($pdf, $nSpalte2, $nMZeile, "VAT-ID: DE348336825");
    $nMZeile += $nZeileSmall * 2;
    WritePdf($pdf, $nSpalte2, $nMZeile, "Managing director:");
    $nMZeile += $nZeileSmall;
    WritePdf($pdf, $nSpalte2, $nMZeile, "Dr. Konstantinos Tsetsos ");
    $nMZeile += $nZeileSmall;


//---
//- Footer Block Mitte
//---
    WritePdf($pdf, $nSpalte3, $nRZeile, "Ostfriesische Volksbank eG, Germany");
    $nRZeile += $nZeileSmall;
    WritePdf($pdf, $nSpalte3, $nRZeile, "Konto-Nr.: 0033496031 ".chr(149)." BLZ 285 900 75");
    $nRZeile += $nZeileSmall;
    WritePdf($pdf, $nSpalte3, $nRZeile, "IBAN: DE31 2859 0075 0033 4960 31");
    $nRZeile += $nZeileSmall;
    WritePdf($pdf, $nSpalte3, $nRZeile, "BIC: GENODEF1LER");
    $nRZeile += $nZeileSmall;
} // CreatePdfReminderSo()


//---------------------------------------------------------------------------
//- Name        :   CreatePdfStorno                                         -
//- Descript    :   Storno PDF Files erzeugen                               -
//- Args        :   (zeiger) $pdf               - Zeiger auf PDF            -
//-                 (int)    $nInvoiceId        - Invoice ID                -
//-                 (int)    $nContractRefId    - Contract Referenz ID      -
//-                 (string) $sType             - Storno Typ                -
//- Ret-Values  :   keine (void)                                            -
//- created     :   19.07.2018 - B. Fischer                                 -
//- change      :   17.09.2018 - B. Fischer                                 -
//-                     - Aufbau StornoKz geaendert                         -
//-                     - Storno So mit PMSC als Absender                   -
//-                 17.05.2019 - B. Fischer                                 -
//-                     - $sPartialBillNr eingebunden                       -
//---------------------------------------------------------------------------

function CreatePdfStorno($pdf, $nInvoiceId, $nContractRefId, $sType)
{
    $bDraft = null;
    $sAdrName2 = null;
    $sAdrCo = null;
    $sTiteltext = null;
    $sOrigInvDate = null;
    $sOrigInvNr = null;
    $sInvoiceSum = null;
    global $nPostCurrency;                                          // Nachkommastellen

    $nDefIdx            =   1;                                      // Default Index
    $nZeile             =   5;                                      // Zeilenhoehe
    $nDefLSpPos         =  20;                                      // Default Spaltenposition Rand Links
    $nDefRSpPos         = 170;                                      // Default Spaltenposition Rand Rechts
    $nAdrRSpPos         = 135;                                      // Adressfeld Rechts Position   156
    $nTextNormSize      =  10;                                      // Normale Schriftgroesse
    $nBankdetailSize    =  10;                                      // Schriftgroesse Bankdetails
    $nTextSmall         =   6;                                      // Small Schriftgroesse
    $nTextFooter        =   7;                                      // Footer Schriftgroesse
    $nTextHeaderRight   =   8;                                      // Header Rechts
    $nLineFooter        = 271;                                      // Footer Startzeile
    $nTextLabelSize     =  12;                                      // Label Schriftgroesse
    $sSchriftart        = "Arial";                                  // Schriftart
    $nBlockLStartX      = 20;
    $nBlockRStartX      = 104;
    $nBlockREndX        = 195;

    $aInvoiceAmount     = [];                                  // Rechnungsbetraege
    $bFix               = false;                                    // Festkosten default nein
    $nDefIdx            = 1;                                        // Default Index
    $nAnzOtherLines     = 4;                                        // Other + TrOther Zeilen

    $aContractDetails        = GetContractPdfData($nContractRefId); // Contract Daten aus DB lesen
    $aInvoiceData            = GetMyInvoiceData($nInvoiceId, $nContractRefId, true);    // Invoice Daten aus DB lesen


//---
//- Logo setzen
//---
    switch ($sType)
    {
        case 'So':
            $sLogo = GetImageFile($aContractDetails[$nDefIdx]['PmscID']);
            $sLogo == "" ? $sImageFile = "images/companies/spacer.jpg" : $sImageFile = "images/companies/".$sLogo;
            break;

        default:
            $sImageFile = "images/companies/mrq.jpg";
            $pdf->setLogoImage($sImageFile);
            break;
    } // switch
    $pdf->setLogoImage($sImageFile);



//---
//- Wasserzeichen - Draft, wenn nicht Original Druck
//---
    if ($bDraft == true)
        $pdf->setWithWatermark(1);


//---
//- PDF Seitenanfang
//---
    $pdf->SetAutoPageBreak(true, 20);                               // Page Break setzen


//---
//- Invoice erzeugen
//---
    $nSpalte1           = $nDefLSpPos + 39;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 90;                         // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 122;                        // Pos Spalte 3

    $pdf->AddPage();                                                // Neue Seite
    $pdf->nZeilenPos = 40;                                          // Y Pos
    $pdf->sType = "STORNO";                                         // Type merken
    $pdf->sAbsType = $sType;                                        // Absender Type merken
    $pdf->nDefLSpPos = $nDefLSpPos;                                 // Linke Def Pos merken
    $pdf->nLineFooter = $nLineFooter;                               //
    $pdf->nFontSizeFooter = $nTextSmall;                            // Footer Fond Size merken
    $pdf->sSchriftart = $sSchriftart;                               // Schriftart merken
    $pdf->aContractDetails = $aContractDetails;


    $sStornoKz       = $aInvoiceData[$nDefIdx]['StornoKz'];         // Storno Kennzeichen
    $sPartialBillNr  = $aInvoiceData[$nDefIdx]['PartialBillNr'];    // Teil Rechnung Lfd. Nr
    $sEmbarkation    = $aInvoiceData[$nDefIdx]['EmbarkationPoint']      != "" ? $aInvoiceData[$nDefIdx]['EmbarkationPoint']     : $aContractDetails[$nDefIdx]['BoardingPoint'];
    $sDisembarkation = $aInvoiceData[$nDefIdx]['DisembarkationPoint']   != "" ? $aInvoiceData[$nDefIdx]['DisembarkationPoint']  : $aContractDetails[$nDefIdx]['DropOffPoint'];
    $sBoardingDate   = $aInvoiceData[$nDefIdx]['BoardingDate']          != "" ? $aInvoiceData[$nDefIdx]['BoardingDate']         : $aContractDetails[$nDefIdx]['BoardingEta'];
    $sBoardingTime   = $aInvoiceData[$nDefIdx]['BoardingTime']          != "" ? $aInvoiceData[$nDefIdx]['BoardingTime']         : $aContractDetails[$nDefIdx]['BoardingEtaTime'];
    $sDropOffDate    = $aInvoiceData[$nDefIdx]['DropOffDate']           != "" ? $aInvoiceData[$nDefIdx]['DropOffDate']          : $aContractDetails[$nDefIdx]['DropOffEta'];
    $sDropOffTime    = $aInvoiceData[$nDefIdx]['DropOffTime']           != "" ? $aInvoiceData[$nDefIdx]['DropOffTime']          : $aContractDetails[$nDefIdx]['DropOffEtaTime'];

    $sPartialBillNrAdd  = $sPartialBillNr   > 0     ? ".".$sPartialBillNr   : "";           // Partial Bill Nr Erweiterung
    $sStornoKz = empty($sStornoKz) ? '' : " - ".chr(ord($sStornoKz));   // Kennzeichen


//---
//- Anschrift Links
//---
    switch ($sType)
    {
        case 'So':
            $nAdrZeilenPos = $pdf->nZeilenPos;
            $pdf->SetFont($sSchriftart, '', $nTextSmall);
            $sAddrZeile = $aContractDetails[$nDefIdx]['PmscName']." ".chr(149)." ".$aContractDetails[$nDefIdx]['PmscStreet']." ".$aContractDetails[$nDefIdx]['PmscHouseNo']." ".chr(149)." ".$aContractDetails[$nDefIdx]['PmscZip']." ".$aContractDetails[$nDefIdx]['PmscTown'];
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sAddrZeile);
            break;

        default:
            $nAdrZeilenPos = $pdf->nZeilenPos;
            $pdf->SetFont($sSchriftart, '', $nTextSmall);                   // Normalschrift
            $sTxt = "MRQ Octopus UG";
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding($sTxt, 'ISO-8859-1'));
            $pdf->nZeilenPos += 3;
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Marcusallee 16 - 28359 Bremen");
            break;
    } // switch
    $pdf->nZeilenPos += $nZeile;

    $sAdrName1   = "";
    $sAdrStreet  = "";
    $sAdrHouseNr = "";
    $sAdrZip     = "";
    $sAdrTown    = "";
    $sAdrCountry = "";

    switch ($sType)
    {
        case 'So':
            if (($aContractDetails[$nDefIdx]['ShipCompany'] != "") &&
                ($aContractDetails[$nDefIdx]['ShipZipCode'] != "") &&
                ($aContractDetails[$nDefIdx]['ShipTown']    != "") &&
                ($aContractDetails[$nDefIdx]['ShipStreet']  != ""))
            {
                $aAdrName   = MakeMaxStringLen($aContractDetails[$nDefIdx]['ShipCompany'], 55, " ", true, true);    // Lange Zeile auftrennen
                $sAdrName1  = mb_convert_encoding($aAdrName[0], 'ISO-8859-1');            // Adressname 1
                $sAdrName2  = (trim($aAdrName[1]) != "") ? mb_convert_encoding(trim($aAdrName[1]), 'ISO-8859-1') : "";
                $sAdrCo     = ($aContractDetails[$nDefIdx]['ShipCompanyCO'] != "") ? mb_convert_encoding($aContractDetails[$nDefIdx]['ShipCompanyCO'], 'ISO-8859-1') : "";
                $sAdrStreet = mb_convert_encoding($aContractDetails[$nDefIdx]['ShipStreet'], 'ISO-8859-1');
                $sAdrZip    = $aContractDetails[$nDefIdx]['ShipZipCode'];
                $sAdrTown   = mb_convert_encoding($aContractDetails[$nDefIdx]['ShipTown'], 'ISO-8859-1');
            }
            else
            {
                $sAdrName1   = $aContractDetails[$nDefIdx]['SoName'];
                $sAdrStreet  = $aContractDetails[$nDefIdx]['SoStreet'];
                $sAdrHouseNr = $aContractDetails[$nDefIdx]['SoHouseNo'];
                $sAdrZip     = $aContractDetails[$nDefIdx]['SoZip'];
                $sAdrTown    = $aContractDetails[$nDefIdx]['SoTown'];
                $sAdrCountry = $aContractDetails[$nDefIdx]['SoCountry'];
            }

            $sTiteltext     = "Correction entry no: - CE_INV_". $aContractDetails[$nDefIdx]['ContractID'].$sPartialBillNrAdd.$sStornoKz ."";
            $sOrigInvDate   = $aInvoiceData[$nDefIdx]['InvoiceDateSo'];
            $sOrigInvNr     = "INV_".$aContractDetails[$nDefIdx]['ContractID'].$sPartialBillNrAdd.$sStornoKz;
            $sInvoiceSum  =  $aInvoiceData[$nDefIdx]['InvoiceAmountSo'];
            break;

        case 'Pmsc':
            $sAdrName1    = $aContractDetails[$nDefIdx]['PmscName'];
            $sAdrStreet   = $aContractDetails[$nDefIdx]['PmscStreet'];
            $sAdrHouseNr  = $aContractDetails[$nDefIdx]['PmscHouseNo'];
            $sAdrZip      = $aContractDetails[$nDefIdx]['PmscZip'];
            $sAdrTown     = $aContractDetails[$nDefIdx]['PmscTown'];
            $sAdrCountry  = $aContractDetails[$nDefIdx]['PmscCountry'];
            $sTiteltext   = "Correction entry no: - CE_PA_". $aContractDetails[$nDefIdx]['ContractID'].$sPartialBillNrAdd.$sStornoKz ."";
            $sOrigInvDate = $aInvoiceData[$nDefIdx]['InvoiceDatePmsc'];
            $sOrigInvNr   = "PA_".$aContractDetails[$nDefIdx]['ContractID'].$sPartialBillNrAdd.$sStornoKz;
            $sInvoiceSum  =  $aInvoiceData[$nDefIdx]['InvoiceAmountPmsc'];
            break;

        case 'Mrq':
            $sAdrName1    = $aContractDetails[$nDefIdx]['PmscName'];
            $sAdrStreet   = $aContractDetails[$nDefIdx]['PmscStreet'];
            $sAdrHouseNr  = $aContractDetails[$nDefIdx]['PmscHouseNo'];
            $sAdrZip      = $aContractDetails[$nDefIdx]['PmscZip'];
            $sAdrTown     = $aContractDetails[$nDefIdx]['PmscTown'];
            $sAdrCountry  = $aContractDetails[$nDefIdx]['PmscCountry'];
            $sTiteltext   = "Correction entry no: - CE_MRQ_". $aContractDetails[$nDefIdx]['ContractID'].$sPartialBillNrAdd.$sStornoKz ."";
            $sOrigInvDate = $aInvoiceData[$nDefIdx]['InvoiceDateMrq'];
            $sOrigInvNr   = "MRQ_".$aContractDetails[$nDefIdx]['ContractID'].$sPartialBillNrAdd.$sStornoKz;
            $sInvoiceSum  =  $aInvoiceData[$nDefIdx]['InvoiceAmountMrq'];
            break;
    } // switch

    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sAdrName1);
    $pdf->nZeilenPos += $nZeile;

    if ($sAdrName2 != "")
    {
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sAdrName2);
        $pdf->nZeilenPos += $nZeile;
    }

    if ($sAdrCo != "")
    {
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sAdrCo);
        $pdf->nZeilenPos += $nZeile;
    }

    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sAdrStreet." ".$sAdrHouseNr);
    $pdf->nZeilenPos += $nZeile * 2;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sAdrZip." ".$sAdrTown);
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sAdrCountry);
    $pdf->nZeilenPos += $nZeile * 3;


//---
//- Anschrift Rechts
//---
    $pdf->SetFont($sSchriftart, '', $nTextFooter);              // Kleinscrift
    $nAdrZeilenPos +=  3;
    WritePdf($pdf, $nAdrRSpPos + 20, $nAdrZeilenPos, "For questions please contact MRQ:");
    $nAdrZeilenPos +=  4;
    WritePdf($pdf, $nAdrRSpPos + 20, $nAdrZeilenPos, "Youssef Fakie");
    $nAdrZeilenPos +=  3;
    WritePdf($pdf, $nAdrRSpPos + 20, $nAdrZeilenPos, "Project Management");
    $nAdrZeilenPos +=  5;
    WritePdf($pdf, $nAdrRSpPos + 20, $nAdrZeilenPos, "Tel. +49 (0)151 571 674 51");
    //~ $nAdrZeilenPos +=  3;
    //~ WritePdf($pdf, $nAdrRSpPos + 20, $nAdrZeilenPos, "Fax +49 (0)421 5907-4144");
    $nAdrZeilenPos +=  3;
    WritePdf($pdf, $nAdrRSpPos + 20, $nAdrZeilenPos, "billing@mrquality.de");
    $nAdrZeilenPos +=  3;
    WritePdf($pdf, $nAdrRSpPos + 20, $nAdrZeilenPos, "www.mrquality.de");
    $nAdrZeilenPos +=  8;
    WritePdf($pdf, $nAdrRSpPos + 20, $nAdrZeilenPos, "Bremen, ".date('d.m.Y'));


//---
//- Titel
//---
    $pdf->SetFont($sSchriftart, 'B', ($nTextNormSize + 2));         // Bold
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sTiteltext);
    $pdf->sInvoiceId = $sId;
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Invoice Info Block
//---
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normal
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Ship: ". $aContractDetails[$nDefIdx]['VesselName']);
    $pdf->nZeilenPos += $nZeile;

    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normal
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Transit: ". mb_convert_encoding($sEmbarkation, 'ISO-8859-1') ." to ". mb_convert_encoding($sDisembarkation, 'ISO-8859-1'));
    $pdf->nZeilenPos += $nZeile;

    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normal
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Date of Transit: ". $sBoardingDate." / ". $sBoardingTime ." - ". $sDropOffDate ." / ". $sDropOffTime);
    $pdf->nZeilenPos += $nZeile;

    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normal
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Date of original Invoice: ". $sOrigInvDate);
    $pdf->nZeilenPos += $nZeile;

    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normal
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Original Invoice No.: ". $sOrigInvNr);
    $pdf->nZeilenPos += $nZeile * 3;


//---
//- Headline
//---
    $nSpalte1           = $nDefLSpPos + 33;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 118;                        // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 153;                        // Pos Spalte 3
    $nSumSpalte1        =  84;
    $nSumSpalte2        =  97;


//---
//- Text
//---
    $sTxtAnrede = "Dear Sir or Madam,";
    $sTxt1      = "We hereby cancel the entry to invoice no. ";
    $nPos1 = $nDefLSpPos + (strlen($sTxt1) + 25);
    $sTxt2      = " and credit the following amount:";
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    $nPos2 = $nDefLSpPos + ((strlen($sTxt1) + strlen($sOrigInvNr)) + 51);

    WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, $sTxtAnrede);
    $pdf->nZeilenPos += $nZeile * 2;
    WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, $sTxt1);
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nPos1,  $pdf->nZeilenPos, $sOrigInvNr);
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nPos2,  $pdf->nZeilenPos, $sTxt2);
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Storno Summe
//---
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, "Invoice Amount");
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($sInvoiceSum, $nPostCurrency, ',', '.'), "R");
    $nBlockEndY = ZeichneBox($pdf, $nBlockLStartX, $pdf->nZeilenPos - 3, $nBlockRStartX, $nBlockREndX, 0, $pdf->nZeilenPos + $nZeile, $nZeile, true, false);
    $pdf->nZeilenPos += $nZeile * 2;

    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);               // Bold
    WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, "Total Invoice Amount");
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($sInvoiceSum, $nPostCurrency, ',', '.'), "R");
    $nBlockEndY = ZeichneBox($pdf, $nBlockLStartX,  $pdf->nZeilenPos - 6, $nBlockRStartX, $nBlockREndX, $nZeile, $pdf->nZeilenPos + $nZeile, $nZeile, false, false);
    $pdf->nZeilenPos += $nZeile * 4;

    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Normalschrift
    WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, "Thank you for your understanding.");
    $pdf->nZeilenPos += $nZeile * 2;
} // CreatePdfStorno()


//---------------------------------------------------------------------------
//- Name        :   CreateInvoiceSoPdf                                      -
//- Descript    :   Invoice fuer Ship Owner als PDF erzeugen                -
//- Args        :   (zeiger) $pdf               - Zeiger auf PDF            -
//-                 (int)    $nInvoiceId        - Invoice ID                -
//-                 (int)    $nContractRefId    - Contract Referenz ID      -
//-                 (bool)   $bFinal            - true = Final / false Prov.-
//-                 (bool)   $bDraft            - true = Muster / false Orig-
//-                 (bool)   $bIssue            - Issued                    -
//- Ret-Values  :   (array)  $aInvoiceAmount    - Rechnungsbetraege         -
//- created     :   17.10.2013 - B. Fischer                                 -
//- change      :   28.10.2013 - B. Fischer                                 -
//-                     - GetProvisionalInvoiceId() eingebunden             -
//-                  8.11.2013 - B. Fischer                                 -
//-                     - Standby Ausgaben unterdruecken wenn keine vorhand.-
//-                     - Bei Gutschrift, Bankdaten von ShipOwner verwenden -
//-                 10.12.2013 - B. Fischer                                 -
//-                     - GetShareOfCommissions() + $nShareOfCommission     -
//-                         eingebunden                                     -
//-                 14.01.2014 - B. Fischer                                 -
//-                     - Berechnung mit den erhaltenen Betraegen durch-    -
//-                         fuehren                                         -
//-                 21.01.2014 - B. Fischer                                 -
//-                     - Festpreis ($bFix) zugefuegt                       -
//-                 23.01.2014 - B. Fischer                                 -
//-                     - Rechnungslayout geaendert                         -
//-                     - MrqFooter()   eingebunden                         -
//-                 27.03.2014 - B. Fischer                                 -
//-                     - GetImageFile()    eingebunden                     -
//-                     - setLogoImage()    eingebunden                     -
//-                     - Anschrift Links - Adresse MRQ gegen PMSC getauscht-
//-                     - MrqFooter() gegen PmscFooter() getauscht          -
//-                     - Tax Ausgabe eingebunden                           -
//-                 28.04.2014 - B. Fischer                                 -
//-                     - Wenn kein Logo vorhanden, Leeres Logo setzen      -
//-                 12.06.2014 - B. Fischer                                 -
//-                     - kompletter Umbau des PDF Layout                   -
//-                 30.07.2014 - B. Fischer                                 -
//-                     - VAT eingebunden                                   -
//-                 14.08.2014 - B. Fischer                                 -
//-                     - Anzahl Tage bei Agreement mit anzeigen            -
//-                 13.11.2014 - B. Fischer                                 -
//-                     - Ship Adresse als Rechnungsempfaenger, wenn        -
//-                         vorhanden                                       -
//-                  2.12.2014 - B. Fischer                                 -
//-                     - SoPartPayment zugefuegt                           -
//-                 29.01.2015 - B. Fischer                                 -
//-                     - utf8_decode vor String gesetzt (Umlautumwandlung) -
//---------------------------------------------------------------------------

function CreateInvoiceSoPdf($pdf, $nInvoiceId, $nContractRefId, $bFinal, $bDraft, $bIssue)
{
    $nShareOfCommission = null;
    $nCommissionSecTeam = null;
    $nCommissionMobili = null;
    $nCommissionDemobili = null;
    $nCommissionOther = null;
    $nSumCommissionSecTeam = null;
    $nSumCommissionMobili = null;
    $nSumCommissionDemobili = null;
    $nSumCommissionOther = null;
    $aProvisionalInvoiceData = [];
    $nTax = null;
    $nReceived = null;
    $sBankdetails0 = null;
    global $nPostCurrency;                                          // Nachkommastellen

    $nDefIdx            =   1;                                      // Default Index
    $nZeile             =   5;                                      // Zeilenhoehe
    $nDefLSpPos         =  20;                                      // Default Spaltenposition Rand Links
    $nDefRSpPos         = 170;                                      // Default Spaltenposition Rand Rechts
    $nAdrRSpPos         = 135;                                      // Adressfeld Rechts Position   156
    $nTextNormSize      =  10;                                      // Normale Schriftgroesse
    $nBankdetailSize    =   8;                                      // Schriftgroesse Bankdetails
    $nTextSmall         =   6;                                      // Small Schriftgroesse
    $nTextFooter        =   7;                                      // Footer Schriftgroesse
    $nLineFooter        = 271;                                      // Footer Startzeile
    $nTextLabelSize     =  12;                                      // Label Schriftgroesse
    $sSchriftart        = "Arial";                                  // Schriftart

    $aInvoiceAmount     = [];                                  // Rechnungsbetraege
    $bFix               = false;                                    // Festkosten default nein
    $bFixPlusTeamKost   = false;                                    // Festpreis + Teamkosten fuer Additional Time
    $nDefIdx            = 1;                                        // Default Index
    $nAnzOtherLines     = 6;                                        // Other + TrOther Zeilen

    $aContractDetails = GetContractPdfData($nContractRefId);                    // Contract Daten aus DB lesen
    $aInvoiceData = GetMyInvoiceData($nInvoiceId, $nContractRefId, $bFinal);    // Invoice Daten aus DB lesen
    $aShareOfCommission = GetShareOfCommissions($aContractDetails[$nDefIdx]['PmscID'], $aContractDetails[$nDefIdx]['CompanyID'], $nContractRefId, __LINE__);    // Commission aus DB lesen

    if ($bFinal == true)
    {
        $nProvInvoiceId = GetProvisionalInvoiceId($nContractRefId);
        $aProvisionalInvoiceData = GetMyInvoiceData($nProvInvoiceId, $nContractRefId, 0);   // Invoice Daten aus DB lesen
    }


//---
//- Logo setzen
//---
    $sLogo = GetImageFile($aContractDetails[$nDefIdx]['PmscID']);
    $sLogo == "" ? $sImageFile = "images/companies/spacer.jpg" : $sImageFile = "images/companies/".$sLogo;
    $pdf->setLogoImage($sImageFile);


//---
//- Wasserzeichen - Draft, wenn nicht Original Druck
//---
    if ($bDraft == true)
        $pdf->setWithWatermark(1);


//---
//- PDF Seitenanfang
//---
    $pdf->SetAutoPageBreak(true, 20);                               // Page Break setzen


//---
//- 2 Durchlaeufe: 1 = Reeder, 2 = Pmsc
//---
    $nSpalte1           = $nDefLSpPos + 39;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 90;                         // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 122;                        // Pos Spalte 3

    $pdf->AddPage();                                                // Neue Seite
    $pdf->nZeilenPos = 40;                                          // Y Pos
    $pdf->sType = "PMSC";                                           // Type merken
    $pdf->nDefLSpPos = $nDefLSpPos;                                 // Linke Def Pos merken
    $pdf->nLineFooter = $nLineFooter;                               //
    $pdf->nFontSizeFooter = $nTextFooter;                           // Footer Fond Size merken
    $pdf->sSchriftart = $sSchriftart;                               // Schriftart merken
    $pdf->aContractDetails = $aContractDetails;


//---
//- Summen addieren
//---
    if ($aInvoiceData[$nDefIdx]['FixCost'] > 0)                     // Festkosten ?
    {
        $nSumme =  $aInvoiceData[$nDefIdx]['FixCost'];              // Festpreis summieren
        $bFix = true;                                               // Festkosten berechnen
    }
    else
    {
        $nSumme =  $aInvoiceData[$nDefIdx]['SecTeamSum'];           // OnBoardzeit summieren
        $nSumme += $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];    // Standbyzeit summieren
        $nSumme += $aInvoiceData[$nDefIdx]['MobiliSum'];            // Mobilisation summieren
        $nSumme += $aInvoiceData[$nDefIdx]['DemobiliSum'];          // Demobilisation summieren
        $nSumme += $aInvoiceData[$nDefIdx]['OtherSum'];             // Other Costs summiern
    }

    if ($bFinal == true)
    {
        $nReceived = $aProvisionalInvoiceData[$nDefIdx]['PaidSo'];
        $aInvoiceAmount['InvoiceReceived'] = $nReceived;
        $nProvisionalAmount = $aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountPmsc'] + $aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountMrq'];
        $nZwischensumme = $nSumme - $nProvisionalAmount;
        $aInvoiceAmount['InvoiceAmountMrq'] = ($nZwischensumme / 100) * $nShareOfCommission;
        $aInvoiceAmount['InvoiceAmountPmsc'] = $nZwischensumme - $aInvoiceAmount['InvoiceAmountMrq'];
        $aInvoiceAmount['InvoiceAmountSo'] = $nSumme;
    }
    else
    {
        $aInvoiceAmount['InvoiceAmountSo'] = $nSumme;                                                                           // Rechnungs-/Gutschriftsbetrag SO
        $aInvoiceAmount['InvoiceAmount50'] = sprintf("%1.2f", (($nSumme * $aContractDetails[$nDefIdx]['PartPayment']) / 100));  // 50 % Summe
        $aInvoiceAmount['InvoiceAmountMrq'] = ($aInvoiceAmount['InvoiceAmount50'] / 100) * $nShareOfCommission;                 // Rechnungs-/Gutschriftsbetrag MRQ
        $aInvoiceAmount['InvoiceAmountPmsc'] = $aInvoiceAmount['InvoiceAmount50'] - $aInvoiceAmount['InvoiceAmountMrq'];        // Rechnungs-/Gutschriftsbetrag PMSC
    }

    $aInvoiceAmount['DiffProz'] = 0;

    if (($aInvoiceData[$nDefIdx]['SecTeamSum'] > 0) ||              // Lumpsum Team vorhanden
        ($aInvoiceData[$nDefIdx]['SecTeamStandBySum']) &&           // Lumpsum Team Standby vorhanden
        ($nCommissionSecTeam > 0))                                  // + Commission auf Team ?
    {
        $nTmpSum = $aInvoiceData[$nDefIdx]['SecTeamSum'] + $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];
        $nSumCommissionSecTeam = ($nTmpSum / 100) * $nCommissionSecTeam;
    }

    if (($aInvoiceData[$nDefIdx]['MobiliSum'] > 0) &&               // Lumpsum Mobili vorhanden
        ($nCommissionMobili > 0))                                   // + Commission auf Mobili ?
    {
        $nSumCommissionMobili = ($aInvoiceData[$nDefIdx]['MobiliSum'] / 100) * $nCommissionMobili;
    }

    if (($aInvoiceData[$nDefIdx]['DemobiliSum'] > 0) &&             // Lumpsum Mobili vorhanden
        ($nCommissionDemobili > 0))                                 // + Commission auf Demobili ?
    {
        $nSumCommissionDemobili = ($aInvoiceData[$nDefIdx]['DemobiliSum'] / 100) * $nCommissionDemobili;
    }

    if (($aInvoiceData[$nDefIdx]['OtherSum'] > 0) &&                // Lumpsum Other vorhanden
        ($nCommissionOther > 0))                                    // + Commission auf Demobili ?
    {
        $nSumCommissionOther = ($aInvoiceData[$nDefIdx]['OtherSum'] / 100) * $nCommissionOther;
    }

    $aInvoiceAmount['InvoiceAmountMrq'] = $nTotalCommision = $nSumCommissionSecTeam + $nSumCommissionMobili + $nSumCommissionDemobili + $nSumCommissionOther;


//---
//- Anschrift Links
//---
    $nAdrZeilenPos = $pdf->nZeilenPos;
    $pdf->SetFont($sSchriftart, '', $nTextSmall);
    $sAddrZeile = $aContractDetails[$nDefIdx]['PmscName']." ".chr(149)." ".$aContractDetails[$nDefIdx]['PmscStreet']." ".$aContractDetails[$nDefIdx]['PmscHouseNo']." ".chr(149)." ".$aContractDetails[$nDefIdx]['PmscZip']." ".$aContractDetails[$nDefIdx]['PmscTown'];
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sAddrZeile);
    $pdf->nZeilenPos += $nZeile;

    $pdf->SetFont($sSchriftart, '', $nTextNormSize);

    if (($aContractDetails[$nDefIdx]['ShipCompany'] != "") &&
        ($aContractDetails[$nDefIdx]['ShipZipCode'] != "") &&
        ($aContractDetails[$nDefIdx]['ShipTown'] != "") &&
        ($aContractDetails[$nDefIdx]['ShipStreet'] != ""))
    {
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding($aContractDetails[$nDefIdx]['ShipCompany'], 'ISO-8859-1'));
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "c/o ".mb_convert_encoding($aContractDetails[$nDefIdx]['ShipCompanyCO'], 'ISO-8859-1'));
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ShipStreet']);
        $pdf->nZeilenPos += $nZeile * 2;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ShipZipCode']." ".$aContractDetails[$nDefIdx]['ShipTown']);
        $pdf->nZeilenPos += $nZeile * 3;
    }
    else
    {
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoName']);
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoStreet']." ".$aContractDetails[$nDefIdx]['SoHouseNo']);
        $pdf->nZeilenPos += $nZeile * 2;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoZip']." ".$aContractDetails[$nDefIdx]['SoTown']);
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoCountry']);
        $pdf->nZeilenPos += $nZeile * 3;
    }


//---
//- Anschrift Rechts
//---
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $nAdrZeilenPos += 18;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Invoice recipient VAT: ".$aContractDetails[$nDefIdx]['SoVat']);
    $nAdrZeilenPos += 7;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Bremen, ".date('d.m.Y'));


//---
//- Titel
//---
    $pdf->SetFont($sSchriftart, 'B', ($nTextNormSize + 2));

    if ($bFinal == true)
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final Invoice  - FI/".$aContractDetails[$nDefIdx]['ContractID']);
    else
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Preliminary Invoice  - PI/".$aContractDetails[$nDefIdx]['ContractID']);

    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Pricing Header
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Contract: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ContractID']);
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Ship: ");
    WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['VesselName']);
    $pdf->nZeilenPos += $nZeile;

    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Point Embarkation: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['BoardingPoint']);
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Disembarkation: ");
    WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['DropOffPoint']);

    if ($bFinal == false)
    {
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Date/Time (GMT): ");
        WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['BoardingEta']." / ". $aContractDetails[$nDefIdx]['BoardingEtaTime']);
        WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Date/Time (GMT): ");
        WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['DropOffEta']." / ". $aContractDetails[$nDefIdx]['DropOffEtaTime']);
    }

    $pdf->nZeilenPos += $nZeile * 4;


//---
//- Headline
//---
    $nSpalte1           = $nDefLSpPos + 32;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 118;                        // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 153;                        // Pos Spalte 3
    $nSumSpalte1        =  84;
    $nSumSpalte2        =  97;


//---
//- Festpreis
//---
    if ($bFix == true)                                              // Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, "Lump sum:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Agreement for up to  ". $aInvoiceData[$nDefIdx]['SecTeamPriceUp2Days'] ."  days");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['FixCost'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        if ($aInvoiceData[$nDefIdx]['SecTeamTimeDez'] != $aProvisionalInvoiceData[$nDefIdx]['SecTeamTimeDez'])
        {
            $aInvoiceAmount['InvoiceAmountSo'] = $nSumme;
            $bFixPlusTeamKost = true;                               // Festpreis + Teamkosten Schalter setzen
        }
    }




//---
//- Security Team On Board (Festpreis + zusaetzliche Zeit)
//---
    if ($bFixPlusTeamKost == true)                                  // Festpreis + Teamkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Security Team:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $nLeaderAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24Anz']);
        $nMemberAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamMembersUsd24Anz']);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nLeaderAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team leader / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nMemberAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team members / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamMembersUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "time on board");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamTime'], "R");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamSum'], $nPostCurrency, ',', '.'), "R");
        $aInvoiceAmount['InvoiceAmountSo'] += $aInvoiceData[$nDefIdx]['SecTeamSum'];
        $nSumme += $aInvoiceData[$nDefIdx]['SecTeamSum'];
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Security Team Stand By (Festpreis + zusaetzliche Zeit)
//---
    if ($bFixPlusTeamKost == true)                                  // Festpreis + Teamkosten
    {
        if (($aInvoiceData[$nDefIdx]['SecTeamStandByLeaderUsd24'] != "") ||
            ($aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24'] != "") ||
            ($aInvoiceData[$nDefIdx]['SecTeamStandBySum'] > 0))     // Nur wenn Stand By vorhanden
        {
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Leader / per 24 hour/person");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile;

            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Member / per 24 hour/person");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24'], $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile;

            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by time");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamStandByTime'], "R");
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandBySum'], $nPostCurrency, ',', '.'), "R");
            $aInvoiceAmount['InvoiceAmountSo'] += $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];
            $nSumme += $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            $pdf->nZeilenPos += $nZeile;
        }

        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Security Team On Board (Kein Festpreis)
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Security Team:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $nLeaderAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24Anz']);
        $nMemberAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamMembersUsd24Anz']);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nLeaderAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team leader / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nMemberAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team members / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamMembersUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "time on board");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamTime'], "R");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Security Team Stand By (Kein Festpreis)
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        if (($aInvoiceData[$nDefIdx]['SecTeamStandByLeaderUsd24'] != "") ||
            ($aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24'] != "") ||
            ($aInvoiceData[$nDefIdx]['SecTeamStandBySum'] > 0))     // Nur wenn Stand By vorhanden
        {
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Leader / per 24 hour/person");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile;

            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Member / per 24 hour/person");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24'], $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile;

            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by time");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamStandByTime'], "R");
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandBySum'], $nPostCurrency, ',', '.'), "R");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            $pdf->nZeilenPos += $nZeile;
        }

        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Mobilisation
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Mobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['MobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Demobilisation
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Demobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['DemobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Other cost
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        for ($i = 1; $i <= $nAnzOtherLines; $i++)
        {
            $sTextFeld  = "Other".$i."Text";
            $sValueFeld = "Other".$i;

            if (($aInvoiceData[$nDefIdx][$sTextFeld] != "") &&
                ($aInvoiceData[$nDefIdx][$sValueFeld] != ""))
            {
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $aInvoiceData[$nDefIdx][$sTextFeld]);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx][$sValueFeld], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;
            }
        } // for

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['OtherSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- TrOther cost (Time related other cost)
//---
    if (($aInvoiceData[$nDefIdx]['TrOtherSum'] > 0) &&              // Tr Other cost vorhanden
        ($bFinal == true))                                          // UND Final
    {
        $nTrOtherSum = $aInvoiceData[$nDefIdx]['TrOtherSum'];

        $pdf->nZeilenPos += $nZeile;
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Time related");
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        for ($i = 1; $i <= $nAnzOtherLines; $i++)
        {
            $sTextFeld  = "TrOther".$i."Text";
            $sValueFeld = "TrOther".$i;

            if (($aInvoiceData[$nDefIdx][$sTextFeld] != "") &&
                ($aInvoiceData[$nDefIdx][$sValueFeld] != ""))
            {
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $aInvoiceData[$nDefIdx][$sTextFeld]);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx][$sValueFeld], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;
            }
        } // for

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['TrOtherSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
        $nSumme += $aInvoiceData[$nDefIdx]['TrOtherSum'];
    }


//---
//- Final Additional
//---
    if ((($aInvoiceData[$nDefIdx]['FinalAddSum1'] != 0) ||          // Final Additional vorhanden ?
        ($aInvoiceData[$nDefIdx]['FinalAddSum1'] != "")) &&         // Final Additional vorhanden ?
        ($bFinal == true))                                          // UND Final
    {
        $pdf->nZeilenPos += $nZeile;
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final alteration:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['FinalAddText1']);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['FinalAddSum1'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
        $nSumme += $aInvoiceData[$nDefIdx]['FinalAddSum1'];
    }


//---
//- Tax
//---
    if (($bFinal == true) &&                                        // Final
        ($bFix == true))                                            // Festpreis
    {
        $sTaxExemption = trim($aInvoiceData[$nDefIdx]['TaxExemption']);

        if ($sTaxExemption != "")
        {
            $pdf->nZeilenPos += $nZeile;
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $sTaxExemption);
            $pdf->nZeilenPos += $nZeile * 2;
        }
        else
        {
            $pdf->nZeilenPos += $nZeile;
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Tax:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyText']);
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyPercent'], "R");

            if ($bFixPlusTeamKost == true)                          // Festpreis + Teamkosten
            {
                $nTax = ($nSumme / 100) * $aInvoiceData[$nDefIdx]['TaxDutyPercent'];
                $nSumme = $nSumme + $nTax;
            }
            else
            {
                $nTax = ($aInvoiceData[$nDefIdx]['FixCost'] / 100) * $aInvoiceData[$nDefIdx]['TaxDutyPercent'];
                $nSumme = $aInvoiceData[$nDefIdx]['FixCost'] + $nTax;
            }

            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nTax, $nPostCurrency, ',', '.'), "R");
            $aInvoiceAmount['InvoiceAmountSo'] += $nTax;
            $aInvoiceAmount['TaxDutySum'] = $nTax;
            $aInvoiceAmount['GrandTotal'] = $nSumme;
            $pdf->nZeilenPos += $nZeile;
        }

        $aInvoiceAmount['GrandTotal'] = $nSumme;
    }


//---
//- Grand Total
//---
    $aInvoiceAmount['GrandTotal'] = $nSumme;
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Grand Total:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nSumme, $nPostCurrency, ',', '.'), "R");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $pdf->nZeilenPos += $nZeile;

    if (($bFinal == true) &&                                        // Final
        ($bFix == false))                                           // Kein Festpreis
    {
        $sTaxExemption = trim($aInvoiceData[$nDefIdx]['TaxExemption']);
        if ($sTaxExemption != "")
        {
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Tax Exemption:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $sTaxExemption);
            $pdf->nZeilenPos += $nZeile * 2;
        }
        else
        {
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Tax:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyText']);
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyPercent'], "R");
            $nTax = ($nSumme / 100) * $aInvoiceData[$nDefIdx]['TaxDutyPercent'];
            $aInvoiceAmount['InvoiceAmountSo'] += $nTax;
            $aInvoiceAmount['TaxDutySum'] = $nTax;
            $aInvoiceAmount['GrandTotal'] = $aInvoiceAmount['InvoiceAmountSo'];
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nTax, $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile;
        }
    }


//---
//- Invoice
//---
    if ($bFinal == false)                                           // Provisional
    {
        $sTaxExemption = trim($aInvoiceData[$nDefIdx]['TaxExemption']);
        if ($sTaxExemption != "")
        {
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Tax Exemption:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $sTaxExemption);
            $pdf->nZeilenPos += $nZeile * 2;
        }
        else
        {
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Tax:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyText']);
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyPercent'], "R");
            $nTax = ($aInvoiceAmount['InvoiceAmountSo'] / 100) * $aInvoiceData[$nDefIdx]['TaxDutyPercent'];
            $aInvoiceAmount['InvoiceAmountSo'] += $nTax;
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nTax, $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile * 2;
        }

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Invoice Amount:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");

        if ($aContractDetails[$nDefIdx]['SoPartPayment'] < 100)
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        else
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);

        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountSo'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        if ($aContractDetails[$nDefIdx]['SoPartPayment'] < 100)
        {
            $aInvoiceAmount['PartInvoiceAmountSo'] = ($aInvoiceAmount['InvoiceAmountSo'] / 100) * $aContractDetails[$nDefIdx]['SoPartPayment'];
            $nInvoiceAmount = $aInvoiceAmount['PartInvoiceAmountSo'];
            $aInvoiceAmount['InvoiceAmountSo'] =  $aInvoiceAmount['PartInvoiceAmountSo'];

            $pdf->nZeilenPos += $nZeile;
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Preliminary:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoPartPayment']." % of Invoice Amount");
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nInvoiceAmount, $nPostCurrency, ',', '.'), "R");
        }

        $pdf->nZeilenPos += $nZeile * 2;
    }
    else                                                            // Final
    {
        if (($bFinal == true) &&                                    // Final
            ($bFix == false))                                       // Kein Festpreis
        {
            $pdf->nZeilenPos += $nZeile;
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final Invoice Amount:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte2, $pdf->nZeilenPos, "USD");
            $aInvoiceAmount['GrandTotal'] = $nSumme + $nTax;
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nSumme + $nTax, $nPostCurrency, ',', '.'), "R");

            $aInvoiceAmount['InvoiceAmountSo'] = $nSumme + $nTax - $nReceived;
            $pdf->nZeilenPos += $nZeile;
        }
        elseif (($bFinal == true) &&
                ($bFix == true))
        {
            if ($bFixPlusTeamKost == true)
                $aInvoiceAmount['InvoiceAmountSo'] = $nSumme - $nReceived;
            else
                $aInvoiceAmount['InvoiceAmountSo'] -= $nReceived;
        }

        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1, $pdf->nZeilenPos, "- Preliminary Invoice received");
        WritePdf($pdf, $nSpalte2, $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($nReceived, $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Unpaid balance / Invoice Amount:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountSo'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Pricing Footer
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Comment:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);

    WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "All monetary amounts mentioned are in USD.");
    $pdf->nZeilenPos += $nZeile;

    if ($bFinal == false)                                           // Provisional Invoice
    {
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "The above is a PRELIMINARY INVOICE.");
        $pdf->nZeilenPos += $nZeile;
    }

    $pdf->nZeilenPos += $nZeile;


//---
//- Bankdaten
//---
    if ($aInvoiceAmount['InvoiceAmountSo'] >= 0)                    // Rechnungsbetrag > 0
    {
        $sBankdetails1 =  "MRQ ". chr(149) ." No: ".$aContractDetails[$nDefIdx]['MrqAccount']." ". chr(149) ." ";
        $sBankdetails1 .= "Bank: ".$aContractDetails[$nDefIdx]['MrqBankname']." ". chr(149) ." ";
        $sBankdetails1 .= "Code: ".$aContractDetails[$nDefIdx]['MrqBankcode'];
        $sBankdetails2 = "SWIFT: ".$aContractDetails[$nDefIdx]['MrqSwift']." ". chr(149) ." ";
        $sBankdetails2 .= "IBAN: ".$aContractDetails[$nDefIdx]['MrqIban'];

        $pdf->SetFont($sSchriftart, '', $nBankdetailSize); //$nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Please remit the last mentioned amount to following account: ");
        $pdf->nZeilenPos += 4;
        $pdf->SetFont($sSchriftart, 'B', $nBankdetailSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails0);
        $pdf->nZeilenPos += 4;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails1);
        $pdf->nZeilenPos += 4;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails2);
        $pdf->nZeilenPos += $nZeile;
    }
    else                                                            // Gutschrift
    {
        $sBankdetails1 =  $aContractDetails[$nDefIdx]['SoName']." ". chr(149) ." ";
        $sBankdetails1 =  "No: ".$aContractDetails[$nDefIdx]['SoAccount']." ". chr(149) ." ";
        $sBankdetails1 .= "Bank: ".$aContractDetails[$nDefIdx]['SoBankname']." ". chr(149) ." ";
        $sBankdetails1 .= "Code: ".$aContractDetails[$nDefIdx]['SoBankcode'];
        $sBankdetails2 = "SWIFT: ".$aContractDetails[$nDefIdx]['SoSwift']." ". chr(149) ." ";
        $sBankdetails2 .= "IBAN: ".$aContractDetails[$nDefIdx]['SoIban'];

        $pdf->SetFont($sSchriftart, '', $nBankdetailSize); //$nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "We remit the last mentioned amount to following account:");
        $pdf->nZeilenPos += 4;
        $pdf->SetFont($sSchriftart, 'B', $nBankdetailSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails1);
        $pdf->nZeilenPos += 4;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails2);
    }

    return $aInvoiceAmount;
} // CreateInvoiceSoPdf()


//---------------------------------------------------------------------------
//- Name        :   CreateInvoiceSoFinalPdf                                 -
//- Descript    :   Invoice fuer Ship Owner als PDF erzeugen                -
//- Args        :   (zeiger) $pdf               - Zeiger auf PDF            -
//-                 (int)    $nInvoiceId        - Invoice ID                -
//-                 (int)    $nContractRefId    - Contract Referenz ID      -
//-                 (bool)   $bFinal            - true = Final / false Prov.-
//-                 (bool)   $bDraft            - true = Muster / false Orig-
//-                 (bool)   $bIssue            - Issued                    -
//- Ret-Values  :   (array)  $aInvoiceAmount    - Rechnungsbetraege         -
//- created     :   17.10.2013 - B. Fischer                                 -
//- change      :   10.11.2014 - B. Fischer                                 -
//-                     - Comment entfernt                                  -
//-                     - Notice wieder eingebunden                         -
//-                     - Hinweis unter Contract Header Daten geschrieben   -
//-                 13.11.2014 - B. Fischer                                 -
//-                     - Ship Adresse als Rechnungsempfaenger, wenn        -
//-                         vorhanden                                       -
//-                 29.01.2015 - B. Fischer                                 -
//-                     - utf8_decode vor String gesetzt (Umlautumwandlung) -
//---------------------------------------------------------------------------

function CreateInvoiceSoFinalPdf($pdf, $nInvoiceId, $nContractRefId, $bFinal, $bDraft, $bIssue)
{
    $nShareOfCommission = null;
    $nCommissionSecTeam = null;
    $nCommissionMobili = null;
    $nCommissionDemobili = null;
    $nCommissionOther = null;
    $nSumCommissionSecTeam = null;
    $nSumCommissionMobili = null;
    $nSumCommissionDemobili = null;
    $nSumCommissionOther = null;
    $nTax = null;
    $sBankdetails0 = null;
    global $nPostCurrency;                                          // Nachkommastellen

    $nDefIdx            =   1;                                      // Default Index
    $nZeile             =   5;                                      // Zeilenhoehe
    $nDefLSpPos         =  20;                                      // Default Spaltenposition Rand Links
    $nDefRSpPos         = 170;                                      // Default Spaltenposition Rand Rechts
    $nAdrRSpPos         = 135;                                      // Adressfeld Rechts Position   156
    $nTextNormSize      =  10;                                      // Normale Schriftgroesse
    $nBankdetailSize    =   8;                                      // Schriftgroesse Bankdetails
    $nTextSmall         =   6;                                      // Small Schriftgroesse
    $nTextFooter        =   7;                                      // Footer Schriftgroesse
    $nLineFooter        = 271;                                      // Footer Startzeile
    $nTextLabelSize     =  12;                                      // Label Schriftgroesse
    $sSchriftart        = "Arial";                                  // Schriftart

    $aInvoiceAmount     = [];                                  // Rechnungsbetraege
    $bFix               = false;                                    // Festkosten default nein
    $bFixPlusTeamKost   = false;                                    // Festpreis + Teamkosten fuer Additional Time
    $nDefIdx            = 1;                                        // Default Index
    $nAnzOtherLines     = 6;                                        // Other + TrOther Zeilen

    $aContractDetails        = GetContractPdfData($nContractRefId); // Contract Daten aus DB lesen
    $aInvoiceData            = GetMyInvoiceData($nInvoiceId, $nContractRefId, $bFinal); // Invoice Daten aus DB lesen
    $aShareOfCommission      = GetShareOfCommissions($aContractDetails[$nDefIdx]['PmscID'], $aContractDetails[$nDefIdx]['CompanyID'], $nContractRefId, __LINE__);   // Commission aus DB lesen
    $nProvInvoiceId          = GetProvisionalInvoiceId($nContractRefId);
    $aProvisionalInvoiceData = GetMyInvoiceData($nProvInvoiceId, $nContractRefId, 0);   // Invoice Daten aus DB lesen


//---
//- Logo setzen
//---
    $sLogo = GetImageFile($aContractDetails[$nDefIdx]['PmscID']);
    $sLogo == "" ? $sImageFile = "images/companies/spacer.jpg" : $sImageFile = "images/companies/".$sLogo;
    $pdf->setLogoImage($sImageFile);


//---
//- Wasserzeichen - Draft, wenn nicht Original Druck
//---
    if ($bDraft == true)
        $pdf->setWithWatermark(1);


//---
//- PDF Seitenanfang
//---
    $pdf->SetAutoPageBreak(true, 20);                               // Page Break setzen


//---
//- 2 Durchlaeufe: 1 = Reeder, 2 = Pmsc
//---
    $nSpalte1           = $nDefLSpPos + 39;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 90;                         // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 122;                        // Pos Spalte 3

    $pdf->AddPage();                                                // Neue Seite
    $pdf->nZeilenPos = 40;                                          // Y Pos
    $pdf->sType = "PMSC";                                           // Type merken
    $pdf->nDefLSpPos = $nDefLSpPos;                                 // Linke Def Pos merken
    $pdf->nLineFooter = $nLineFooter;                               //
    $pdf->nFontSizeFooter = $nTextFooter;                           // Footer Fond Size merken
    $pdf->sSchriftart = $sSchriftart;                               // Schriftart merken
    $pdf->aContractDetails = $aContractDetails;


//---
//- Summen addieren
//---
    if ($aInvoiceData[$nDefIdx]['FixCost'] > 0)                     // Festkosten ?
    {
        $nSumme =  $aInvoiceData[$nDefIdx]['FixCost'];              // Festpreis summieren
        $bFix = true;                                               // Festkosten berechnen
    }
    else
    {
        $nSumme =  $aInvoiceData[$nDefIdx]['SecTeamSum'];           // OnBoardzeit summieren
        $nSumme += $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];    // Standbyzeit summieren
        $nSumme += $aInvoiceData[$nDefIdx]['MobiliSum'];            // Mobilisation summieren
        $nSumme += $aInvoiceData[$nDefIdx]['DemobiliSum'];          // Demobilisation summieren
        $nSumme += $aInvoiceData[$nDefIdx]['OtherSum'];             // Other Costs summiern
    }

    $nReceived = $aProvisionalInvoiceData[$nDefIdx]['PaidSo'];
    $aInvoiceAmount['InvoiceReceived'] = $nReceived;
    $nProvisionalAmount = $aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountPmsc'] + $aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountMrq'];
    $nZwischensumme = $nSumme - $nProvisionalAmount;
    $aInvoiceAmount['InvoiceAmountMrq'] = ($nZwischensumme / 100) * $nShareOfCommission;
    $aInvoiceAmount['InvoiceAmountPmsc'] = $nZwischensumme - $aInvoiceAmount['InvoiceAmountMrq'];
    $aInvoiceAmount['InvoiceAmountSo'] = $nSumme;
    $aInvoiceAmount['DiffProz'] = 0;

    if (($aInvoiceData[$nDefIdx]['SecTeamSum'] > 0) ||              // Lumpsum Team vorhanden
        ($aInvoiceData[$nDefIdx]['SecTeamStandBySum']) &&           // Lumpsum Team Standby vorhanden
        ($nCommissionSecTeam > 0))                                  // + Commission auf Team ?
    {
        $nTmpSum = $aInvoiceData[$nDefIdx]['SecTeamSum'] + $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];
        $nSumCommissionSecTeam = ($nTmpSum / 100) * $nCommissionSecTeam;
    }

    if (($aInvoiceData[$nDefIdx]['MobiliSum'] > 0) &&               // Lumpsum Mobili vorhanden
        ($nCommissionMobili > 0))                                   // + Commission auf Mobili ?
    {
        $nSumCommissionMobili = ($aInvoiceData[$nDefIdx]['MobiliSum'] / 100) * $nCommissionMobili;
    }

    if (($aInvoiceData[$nDefIdx]['DemobiliSum'] > 0) &&             // Lumpsum Mobili vorhanden
        ($nCommissionDemobili > 0))                                 // + Commission auf Demobili ?
    {
        $nSumCommissionDemobili = ($aInvoiceData[$nDefIdx]['DemobiliSum'] / 100) * $nCommissionDemobili;
    }

    if (($aInvoiceData[$nDefIdx]['OtherSum'] > 0) &&                // Lumpsum Other vorhanden
        ($nCommissionOther > 0))                                    // + Commission auf Demobili ?
    {
        $nSumCommissionOther = ($aInvoiceData[$nDefIdx]['OtherSum'] / 100) * $nCommissionOther;
    }

    $aInvoiceAmount['InvoiceAmountMrq'] = $nTotalCommision = $nSumCommissionSecTeam + $nSumCommissionMobili + $nSumCommissionDemobili + $nSumCommissionOther;


//---
//- Anschrift Links
//---
    $nAdrZeilenPos = $pdf->nZeilenPos;
    $pdf->SetFont($sSchriftart, '', $nTextSmall);
    $sAddrZeile = $aContractDetails[$nDefIdx]['PmscName']." ".chr(149)." ".$aContractDetails[$nDefIdx]['PmscStreet']." ".$aContractDetails[$nDefIdx]['PmscHouseNo']." ".chr(149)." ".$aContractDetails[$nDefIdx]['PmscZip']." ".$aContractDetails[$nDefIdx]['PmscTown'];
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sAddrZeile);
    $pdf->nZeilenPos += $nZeile;

    $pdf->SetFont($sSchriftart, '', $nTextNormSize);

    if (($aContractDetails[$nDefIdx]['ShipCompany'] != "") &&
        ($aContractDetails[$nDefIdx]['ShipZipCode'] != "") &&
        ($aContractDetails[$nDefIdx]['ShipTown'] != "") &&
        ($aContractDetails[$nDefIdx]['ShipStreet'] != ""))
    {
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding($aContractDetails[$nDefIdx]['ShipCompany'], 'ISO-8859-1'));
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "c/o ".mb_convert_encoding($aContractDetails[$nDefIdx]['ShipCompanyCO'], 'ISO-8859-1'));
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ShipStreet']);
        $pdf->nZeilenPos += $nZeile * 2;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ShipZipCode']." ".$aContractDetails[$nDefIdx]['ShipTown']);
        $pdf->nZeilenPos += $nZeile * 3;
    }
    else
    {
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoName']);
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoStreet']." ".$aContractDetails[$nDefIdx]['SoHouseNo']);
        $pdf->nZeilenPos += $nZeile * 2;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoZip']." ".$aContractDetails[$nDefIdx]['SoTown']);
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoCountry']);
        $pdf->nZeilenPos += $nZeile * 3;
    }


//---
//- Anschrift Rechts
//---
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $nAdrZeilenPos += 18;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Invoice recipient VAT: ".$aContractDetails[$nDefIdx]['SoVat']);
    $nAdrZeilenPos += 7;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Bremen, ".date('d.m.Y'));


//---
//- Titel
//---
    $pdf->SetFont($sSchriftart, 'B', ($nTextNormSize + 2));

    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final Invoice  - FI/".$aContractDetails[$nDefIdx]['ContractID']);
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Pricing Header
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Contract: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ContractID']);
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Ship: ");
    WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['VesselName']);
    $pdf->nZeilenPos += $nZeile;

    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Point Embarkation: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['BoardingPoint']);
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Disembarkation: ");
    WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['DropOffPoint']);

    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Date/Time (GMT): ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['BoardingEta']." / ". $aContractDetails[$nDefIdx]['BoardingEtaTime']);
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Date/Time (GMT): ");
    WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['DropOffEta']." / ". $aContractDetails[$nDefIdx]['DropOffEtaTime']);

    $pdf->nZeilenPos += $nZeile * 1;
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Above mention date are shown as contracted. Actual times please see attached timesheet.");


//---
//- Headline
//---
    $nSpalte1           = $nDefLSpPos + 32;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 118;                        // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 153;                        // Pos Spalte 3
    $nSumSpalte1        =  84;
    $nSumSpalte2        =  97;


//---
//- Notice
//---
        $pdf->nZeilenPos += $nZeile * 2;
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Notice: ");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->SetXY($nSpalte1, $pdf->nZeilenPos - 3);
        $pdf->MultiCell(0, $nZeile, $aInvoiceData[$nDefIdx]['Remarks'], 0, 'L', 0);
        $pdf->nZeilenPos = $pdf->GetY() + ($nZeile * 2);


//---
//- Festpreis
//---
    if ($bFix == true)                                              // Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, "Lump sum:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Agreement for up to  ". $aInvoiceData[$nDefIdx]['SecTeamPriceUp2Days'] ."  days");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['FixCost'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        if ($aInvoiceData[$nDefIdx]['SecTeamTimeDez'] != $aProvisionalInvoiceData[$nDefIdx]['SecTeamTimeDez'])
        {
            $aInvoiceAmount['InvoiceAmountSo'] = $nSumme;
            $bFixPlusTeamKost = true;                               // Festpreis + Teamkosten Schalter setzen
        }
    }




//---
//- Security Team On Board (Festpreis + zusaetzliche Zeit)
//---
    if ($bFixPlusTeamKost == true)                                  // Festpreis + Teamkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Security Team:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $nLeaderAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24Anz']);
        $nMemberAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamMembersUsd24Anz']);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nLeaderAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team leader / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nMemberAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team members / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamMembersUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "time on board");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamTime'], "R");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamSum'], $nPostCurrency, ',', '.'), "R");
        $aInvoiceAmount['InvoiceAmountSo'] += $aInvoiceData[$nDefIdx]['SecTeamSum'];
        $nSumme += $aInvoiceData[$nDefIdx]['SecTeamSum'];
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Security Team Stand By (Festpreis + zusaetzliche Zeit)
//---
    if ($bFixPlusTeamKost == true)                                  // Festpreis + Teamkosten
    {
        if (($aInvoiceData[$nDefIdx]['SecTeamStandByLeaderUsd24'] != "") ||
            ($aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24'] != "") ||
            ($aInvoiceData[$nDefIdx]['SecTeamStandBySum'] > 0))     // Nur wenn Stand By vorhanden
        {
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Leader / per 24 hour/person");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile;

            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Member / per 24 hour/person");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24'], $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile;

            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by time");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamStandByTime'], "R");
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandBySum'], $nPostCurrency, ',', '.'), "R");
            $aInvoiceAmount['InvoiceAmountSo'] += $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];
            $nSumme += $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            $pdf->nZeilenPos += $nZeile;
        }

        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Security Team On Board (Kein Festpreis)
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Security Team:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $nLeaderAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24Anz']);
        $nMemberAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamMembersUsd24Anz']);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nLeaderAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team leader / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nMemberAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team members / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamMembersUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "time on board");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamTime'], "R");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Security Team Stand By (Kein Festpreis)
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        if (($aInvoiceData[$nDefIdx]['SecTeamStandByLeaderUsd24'] != "") ||
            ($aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24'] != "") ||
            ($aInvoiceData[$nDefIdx]['SecTeamStandBySum'] > 0))     // Nur wenn Stand By vorhanden
        {
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Leader / per 24 hour/person");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile;

            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Member / per 24 hour/person");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24'], $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile;

            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by time");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamStandByTime'], "R");
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandBySum'], $nPostCurrency, ',', '.'), "R");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            $pdf->nZeilenPos += $nZeile;
        }

        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Mobilisation
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Mobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['MobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Demobilisation
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Demobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['DemobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Other cost
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        for ($i = 1; $i <= $nAnzOtherLines; $i++)
        {
            $sTextFeld  = "Other".$i."Text";
            $sValueFeld = "Other".$i;

            if (($aInvoiceData[$nDefIdx][$sTextFeld] != "") &&
                ($aInvoiceData[$nDefIdx][$sValueFeld] != ""))
            {
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $aInvoiceData[$nDefIdx][$sTextFeld]);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx][$sValueFeld], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;
            }
        } // for

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['OtherSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- TrOther cost (Time related other cost)
//---
    if ($aInvoiceData[$nDefIdx]['TrOtherSum'] > 0)                  // Tr Other cost vorhanden
    {
        $nTrOtherSum = $aInvoiceData[$nDefIdx]['TrOtherSum'];
        $pdf->nZeilenPos += $nZeile;
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Time related");
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        for ($i = 1; $i <= $nAnzOtherLines; $i++)
        {
            $sTextFeld  = "TrOther".$i."Text";
            $sValueFeld = "TrOther".$i;

            if (($aInvoiceData[$nDefIdx][$sTextFeld] != "") &&
                ($aInvoiceData[$nDefIdx][$sValueFeld] != ""))
            {
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $aInvoiceData[$nDefIdx][$sTextFeld]);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx][$sValueFeld], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;
            }
        } // for

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['TrOtherSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
        $nSumme += $aInvoiceData[$nDefIdx]['TrOtherSum'];
    }


//---
//- Final Additional
//---
    if (($aInvoiceData[$nDefIdx]['FinalAddSum1'] != 0) ||           // Final Additional vorhanden ?
        ($aInvoiceData[$nDefIdx]['FinalAddSum1'] != ""))            // Final Additional vorhanden ?
    {
        $pdf->nZeilenPos += $nZeile;
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final alteration:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['FinalAddText1']);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['FinalAddSum1'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
        $nSumme += $aInvoiceData[$nDefIdx]['FinalAddSum1'];
    }


//---
//- Tax
//---
    if ($bFix == true)                                              // Festpreis
    {
        $sTaxExemption = trim($aInvoiceData[$nDefIdx]['TaxExemption']);

        if ($sTaxExemption != "")
        {
            $pdf->nZeilenPos += $nZeile;
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Tax Exemption:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $sTaxExemption);
            $pdf->nZeilenPos += $nZeile * 2;
        }
        else
        {
            $pdf->nZeilenPos += $nZeile;
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Tax:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyText']);
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyPercent'], "R");

            $nTax = ($nSumme / 100) * $aInvoiceData[$nDefIdx]['TaxDutyPercent'];
            $nSumme = $nSumme + $nTax;

            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nTax, $nPostCurrency, ',', '.'), "R");
            $aInvoiceAmount['InvoiceAmountSo'] += $nTax;
            $aInvoiceAmount['TaxDutySum'] = $nTax;
            $aInvoiceAmount['GrandTotal'] = $nSumme;
            $pdf->nZeilenPos += $nZeile;
        }

        $aInvoiceAmount['GrandTotal'] = $nSumme;
    }


//---
//- Grand Total
//---
    $aInvoiceAmount['GrandTotal'] = $nSumme;
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Grand Total:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nSumme, $nPostCurrency, ',', '.'), "R");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $pdf->nZeilenPos += $nZeile;

    if ($bFix == false)                                             // Kein Festpreis
    {
        $sTaxExemption = trim($aInvoiceData[$nDefIdx]['TaxExemption']);
        if ($sTaxExemption != "")
        {
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $sTaxExemption);
            $pdf->nZeilenPos += $nZeile * 2;
        }
        else
        {
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Tax:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyText']);
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyPercent'], "R");
            $nTax = ($nSumme / 100) * $aInvoiceData[$nDefIdx]['TaxDutyPercent'];
            $aInvoiceAmount['InvoiceAmountSo'] += $nTax;
            $aInvoiceAmount['TaxDutySum'] = $nTax;
            $aInvoiceAmount['GrandTotal'] = $aInvoiceAmount['InvoiceAmountSo'];
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nTax, $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile;
        }
    }


//---
//- Invoice nur 50 % in Rechnung stellen
//---
    if ($bFix == false)                                             // Kein Festpreis
    {
        $pdf->nZeilenPos += $nZeile;
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final Invoice Amount:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte2, $pdf->nZeilenPos, "USD");
        $aInvoiceAmount['GrandTotal'] = $nSumme + $nTax;
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nSumme + $nTax, $nPostCurrency, ',', '.'), "R");
        $aInvoiceAmount['InvoiceAmountSo'] = $nSumme + $nTax - $nReceived;
        $pdf->nZeilenPos += $nZeile;
    }
    else
    {
        $aInvoiceAmount['InvoiceAmountSo'] = $nSumme - $nReceived;
    }

    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nSpalte1, $pdf->nZeilenPos, "- Preliminary Invoice received");
    WritePdf($pdf, $nSpalte2, $pdf->nZeilenPos, "USD");
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($nReceived, $nPostCurrency, ',', '.'), "R");
    $pdf->nZeilenPos += $nZeile * 2;

    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Unpaid balance / Invoice Amount:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountSo'], $nPostCurrency, ',', '.'), "R");
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Bankdaten
//---
    if ($aInvoiceAmount['InvoiceAmountSo'] >= 0)                    // Rechnungsbetrag > 0
    {
        $sBankdetails1 =  "MRQ ". chr(149) ." No: ".$aContractDetails[$nDefIdx]['MrqAccount']." ". chr(149) ." ";
        $sBankdetails1 .= "Bank: ".$aContractDetails[$nDefIdx]['MrqBankname']." ". chr(149) ." ";
        $sBankdetails1 .= "Code: ".$aContractDetails[$nDefIdx]['MrqBankcode'];
        $sBankdetails2 = "SWIFT: ".$aContractDetails[$nDefIdx]['MrqSwift']." ". chr(149) ." ";
        $sBankdetails2 .= "IBAN: ".$aContractDetails[$nDefIdx]['MrqIban'];

        $pdf->SetFont($sSchriftart, '', $nBankdetailSize); //$nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Please remit the last mentioned amount to following account: ");
        $pdf->nZeilenPos += 4;
        $pdf->SetFont($sSchriftart, 'B', $nBankdetailSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails0);
        $pdf->nZeilenPos += 4;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails1);
        $pdf->nZeilenPos += 4;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails2);
        $pdf->nZeilenPos += $nZeile;
    }
    else                                                            // Gutschrift
    {
        $sBankdetails1 =  $aContractDetails[$nDefIdx]['SoName']." ". chr(149) ." ";
        $sBankdetails1 =  "No: ".$aContractDetails[$nDefIdx]['SoAccount']." ". chr(149) ." ";
        $sBankdetails1 .= "Bank: ".$aContractDetails[$nDefIdx]['SoBankname']." ". chr(149) ." ";
        $sBankdetails1 .= "Code: ".$aContractDetails[$nDefIdx]['SoBankcode'];
        $sBankdetails2 = "SWIFT: ".$aContractDetails[$nDefIdx]['SoSwift']." ". chr(149) ." ";
        $sBankdetails2 .= "IBAN: ".$aContractDetails[$nDefIdx]['SoIban'];

        $pdf->SetFont($sSchriftart, '', $nBankdetailSize); //$nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "We remit the last mentioned amount to following account:");
        $pdf->nZeilenPos += 4;
        $pdf->SetFont($sSchriftart, 'B', $nBankdetailSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails1);
        $pdf->nZeilenPos += 4;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails2);
    }

    return $aInvoiceAmount;
} // CreateInvoiceSoFinalPdf()


//---------------------------------------------------------------------------
//- Name        :   CreateInvoicePmscPdf                                    -
//- Descript    :   Invoice fuer PMSC als PDF erzeugen                      -
//- Args        :   (zeiger) $pdf               - Zeiger auf PDF            -
//-                 (int)    $nInvoiceId        - Invoice ID                -
//-                 (int)    $nContractRefId    - Contract Referenz ID      -
//-                 (bool)   $bFinal            - true = Final / false Prov.-
//-                 (bool)   $bDraft            - true = Muster / false Orig-
//-                 (bool)   $bIssue            - Issued                    -
//- Ret-Values  :   (array)  $aInvoiceAmount    - Rechnungsbetraege         -
//- created     :   17.10.2013 - B. Fischer                                 -
//- change      :   10.12.2013 - B. Fischer                                 -
//-                     - GetShareOfCommissions() + $nShareOfCommission     -
//-                         eingebunden                                     -
//-                 14.01.2014 - B. Fischer                                 -
//-                     - Berechnung mit den erhaltenen Betraegen durch-    -
//-                         fuehren                                         -
//-                 21.01.2014 - B. Fischer                                 -
//-                     - Festpreis ($bFix) zugefuegt                       -
//-                 23.01.2014 - B. Fischer                                 -
//-                     - Rechnungslayout geaendert                         -
//-                     - MrqFooter()   eingebunden                         -
//-                 27.03.2014 - B. Fischer                                 -
//-                     - setLogoImage() eingebunden                        -
//-                     - Tax Ausgabe eingebunden                           -
//-                 12.06.2014 - B. Fischer                                 -
//-                     - kompletter Umbau des PDF Layout                   -
//-                 14.08.2014 - B. Fischer                                 -
//-                     - Anzahl Tage bei Agreement mit anzeigen            -
//-                 16.09.2014 - B. Fischer                                 -
//-                     - Wenn keine Zahlung von SO, keine Commission       -
//-                         berechnen                                       -
//-                  2.12.2014 - B. Fischer                                 -
//-                     - SoPartPayment zugefuegt                           -
//-                 21.05.2015 - B. Fischer                                 -
//-                     - $nSumCommissionFinalAdd zugefuegt                 -
//---------------------------------------------------------------------------

function CreateInvoicePmscPdf($pdf, $nInvoiceId, $nContractRefId, $bFinal, $bDraft, $bIssue)
{
    $bFixPlusTeamKost = null;
    $nProvisionalAmount = null;
    global $nPostCurrency;                                          // Nachkommastellen

    $nDefIdx            =   1;                                      // Default Index
    $nZeile             =   5;                                      // Zeilenhoehe
    $nDefLSpPos         =  20;                                      // Default Spaltenposition Rand Links
    $nDefRSpPos         = 170;                                      // Default Spaltenposition Rand Rechts
    $nAdrRSpPos         = 135;                                      // Adressfeld Rechts Position   156
    $nTextNormSize      =  10;                                      // Normale Schriftgroesse
    $nBankdetailSize    =   8;                                      // Schriftgroesse Bankdetails
    $nTextSmall         =   6;                                      // Small Schriftgroesse
    $nTextFooter        =   7;                                      // Footer Schriftgroesse
    $nLineFooter        = 271;                                      // Footer Startzeile
    $nTextLabelSize     =  12;                                      // Label Schriftgroesse
    $sSchriftart        = "Arial";                                  // Schriftart

    $aInvoiceAmount     = [];                                  // Rechnungsbetraege
    $aSumCommission     = [];                                  // Commissionbetraege
    $aProvisionalInvoiceData = [];                             // Provisional Invoice Data
    $bFix               = false;                                    // Festkosten berechnen default aus
    $nDefIdx            = 1;                                        // Default Index
    $nAnzOtherLines     = 6;                                        // Other + TrOther Zeilen

    $nSumCommissionSecTeam  = 0;                                    // MRQ Commission fuer Team
    $nSumCommissionMobili   = 0;                                    // MRQ Commission fuer Mobili
    $nSumCommissionDemobili = 0;                                    // MRQ Commission fuer Demobili
    $nSumCommissionOther    = 0;                                    // MRQ Commission fuer Other
    $nSumCommissionFinalAdd = 0;                                    // MRQ Commission fuer Final Add
    $nDiffProz              = 0;                                    // Proz Anteil bezahlt

    $aContractDetails   = GetContractPdfData($nContractRefId);                      // Contract Daten aus DB lesen
    $aInvoiceData       = GetMyInvoiceData($nInvoiceId, $nContractRefId, $bFinal);  // Invoice Daten aus DB lesen
    $aShareOfCommission = GetShareOfCommissions($aContractDetails[$nDefIdx]['PmscID'], $aContractDetails[$nDefIdx]['CompanyID'], $nContractRefId, __LINE__);    // Commission aus DB lesen

    if ($bFinal == true)
        $aProvisionalInvoiceData = GetMyInvoiceData($nInvoiceId, $nContractRefId, 0);   // Invoice Daten aus DB lesen


//---
//- Logo setzen
//---
    $sImageFile = "images/companies/mrq.jpg";
    $pdf->setLogoImage($sImageFile);


//---
//- Wasserzeichen - Draft, wenn nicht Original Druck
//---
    if ($bDraft == true)
        $pdf->setWithWatermark(1);


//---
//- PDF Seitenanfang
//---
    $pdf->SetAutoPageBreak(true, 20);                               // Page Break setzen


//---
//- 2 Durchlaeufe: 1 = Reeder, 2 = Pmsc
//---
    $nSpalte1   = $nDefLSpPos + 39;                                 // Pos Spalte 1
    $nSpalte2   = $nDefLSpPos + 90;                                 // Pos Spalte 2
    $nSpalte3   = $nDefLSpPos + 122;                                // Pos Spalte 3

    $pdf->AddPage();                                                // Neue Seite
    $pdf->nZeilenPos = 40;                                          // Y Pos
    $pdf->sType = "MRQ";                                            // Type merken
    $pdf->nWithBankData = 0;                                        // Bankdaten im Footer anzeigen
    $pdf->nDefLSpPos = $nDefLSpPos;                                 // Linke Def Pos merken
    $pdf->nLineFooter = $nLineFooter;                               //
    $pdf->nFontSizeFooter = $nTextFooter;                           // Footer Fond Size merken
    $pdf->sSchriftart = $sSchriftart;                               // Schriftart merken


//---
//- Summen addieren
//---
    if ($aInvoiceData[$nDefIdx]['FixCost'] > 0)                     // Festkosten ?
    {
        $nSumme =  $aInvoiceData[$nDefIdx]['FixCost'];              // Festpreis summieren
        $bFix = true;                                               // Festkosten berechnen

        if ($aInvoiceData[$nDefIdx]['SecTeamTimeDez'] != $aProvisionalInvoiceData[$nDefIdx]['SecTeamTimeDez'])
        {
            $bFixPlusTeamKost = true;                               // Festpreis + Teamkosten Schalter setzen
        }
    }
    else
    {
        $nSumme =  $aInvoiceData[$nDefIdx]['SecTeamSum'];           // OnBoardzeit summieren
        $nSumme += $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];    // Standbyzeit summieren
        $nSumme += $aInvoiceData[$nDefIdx]['MobiliSum'];            // Mobilisation summieren
        $nSumme += $aInvoiceData[$nDefIdx]['DemobiliSum'];          // Demobilisation summieren
        $nSumme += $aInvoiceData[$nDefIdx]['OtherSum'];             // Other Costs summiern
    }

    $nReceived = $aInvoiceData[$nDefIdx]['PaidSo'];                 // Erhaltener Betrag
    $aInvoiceAmount['InvoiceReceived'] = $nReceived;                // Im Array speichern

    if ($nReceived != $aInvoiceData[$nDefIdx]['InvoiceAmountSo'])
    {
        $nDiffProz = ($nReceived * 100) / $aInvoiceData[$nDefIdx]['InvoiceAmountSo'];
    }
    elseif ($aContractDetails[$nDefIdx]['SoPartPayment'] < 100)
    {
        $nDiffProz = 100 - $aContractDetails[$nDefIdx]['SoPartPayment'];
    }

    $aInvoiceAmount['DiffProz'] = sprintf("%1.4f", $nDiffProz);

    $nCommissionSecTeam  = $aShareOfCommission[$nDefIdx]['CommissionTeam'];
    $nCommissionMobili   = $aShareOfCommission[$nDefIdx]['CommissionMobili'];
    $nCommissionDemobili = $aShareOfCommission[$nDefIdx]['CommissionDemobili'];
    $nCommissionOther    = $aShareOfCommission[$nDefIdx]['CommissionOther'];
    $nCommissionFinalAdd = $aShareOfCommission[$nDefIdx]['CommissionFinalAlter'];

    if ($bFinal == true)                                            // Final Invoice
    {
        if ($bFix == true)
        {
            if ($bFixPlusTeamKost == true)                          // Festpreis + Teamkosten
            {
                $nPartPayment = 100;
            }
            else
            {
                if ($aProvisionalInvoiceData[$nDefIdx]['PaidSo'] == 0)
                {
                    $nPartPayment = 100;
                }
                elseif ($aContractDetails[$nDefIdx]['SoPartPayment'] < 100)
                {
                    $nPartPayment = $aContractDetails[$nDefIdx]['PartPayment'];
                }
                else
                {
                    $nPartPayment = 100 - $aContractDetails[$nDefIdx]['PartPayment'];
                }
            }
        }
        else
            $nPartPayment = 100;

        $nReceived = $aInvoiceData[$nDefIdx]['PaidSo'] + $aProvisionalInvoiceData[$nDefIdx]['PaidSo'];  // Erhaltener Betrag
        $aInvoiceAmount['InvoiceReceived'] = $nReceived;            // Im Array speichern
        $nProvisionalAmount = $aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountPmsc'];
        $aInvoiceAmount['ProvisionalAmount'] = $nProvisionalAmount;
        $nZwischensumme = $nReceived - $nProvisionalAmount;
        $aInvoiceAmount['Zwischensumme'] = $nZwischensumme;
        $aInvoiceAmount['Summe'] = $nSumme;
        $aInvoiceAmount['InvoiceAmountPmsc'] = $nZwischensumme - $aInvoiceAmount['InvoiceAmountMrq'];       // 3
        $aInvoiceAmount['InvoiceAmountSo'] = $aInvoiceData[$nDefIdx]['InvoiceAmountSo'];
        $aInvoiceAmount['InvoiceAmount50'] = sprintf("%1.2f", (($nReceived * $nPartPayment) / 100));
    }
    else                                                            // Provisional Invoice
    {
        if ($nReceived == 0)
            $nPartPayment = 0;
        else
            $nPartPayment = $aContractDetails[$nDefIdx]['PartPayment'];

        $aInvoiceAmount['InvoiceAmountSo'] = $aInvoiceData[$nDefIdx]['InvoiceAmountSo'];
        $aInvoiceAmount['InvoiceAmount50'] = sprintf("%1.2f", (($aInvoiceData[$nDefIdx]['PaidSo'] * $nPartPayment) / 100)); // 50 % Summe
        $aInvoiceAmount['InvoiceAmountPmsc'] = $aInvoiceAmount['InvoiceAmount50'] - $aInvoiceAmount['InvoiceAmountMrq'];    // Rechnungs-/Gutschriftsbetrag PMSC
    }


//---
//- Berechnen Kommission
//---
    if ((($aInvoiceData[$nDefIdx]['SecTeamSum'] > 0) ||             // Sum Team vorhanden
        ($aInvoiceData[$nDefIdx]['SecTeamStandBySum'] > 0) &&       // Sum Team Standby vorhanden
        ($nCommissionSecTeam > 0)) ||                               // + Commission auf Team ?
        (($aInvoiceData[$nDefIdx]['SecTeamLumpSum'] > 0) &&         // Lumpsum Team vorhanden
        ($nCommissionSecTeam > 0)))                                 // + Commission auf Team ?
    {
        if ($bFix == true)                                          // Festpreis
        {
            if ($bFixPlusTeamKost == true)                          // Festpreis + Teamkosten
                $nTmpSum = $aInvoiceData[$nDefIdx]['SecTeamLumpSum'] + $aInvoiceData[$nDefIdx]['SecTeamSum'] + $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];    // aus Lumpsum + Teamkost berechnen
            else
                $nTmpSum = $aInvoiceData[$nDefIdx]['SecTeamLumpSum'];   // aus Lumpsum berechnen
        }
        else                                                        // kein Festpreis
            $nTmpSum = $aInvoiceData[$nDefIdx]['SecTeamSum'] + $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];    // aus Team Sum berechnen

        if ($aInvoiceAmount['DiffProz'] > 0)
            $nAnteilSecTeam = ((($nTmpSum /100) * $aInvoiceAmount['DiffProz']) / 100) * $nPartPayment;
        else
            $nAnteilSecTeam = ($nTmpSum / 100) * $nPartPayment;

        $nSumCommissionSecTeam = ($nAnteilSecTeam / 100) * $nCommissionSecTeam;
        $nSumCommissionSecTeam = sprintf("%1.2f", $nSumCommissionSecTeam);
        $aSumCommission['AnteilSecTeam'] = sprintf("%1.2f", $nAnteilSecTeam);
        $aSumCommission['SecTeam'] = sprintf("%1.2f", $nSumCommissionSecTeam);
        $aSumCommission['SecTeamSum'] = sprintf("%1.2f", $nTmpSum);
    }

    if (($aInvoiceData[$nDefIdx]['MobiliSum'] > 0) &&               // Lumpsum Mobili vorhanden
        ($nCommissionMobili > 0))                                   // + Commission auf Mobili ?
    {
        if ($aInvoiceAmount['DiffProz'] > 0)
            $nAnteilMobili = ((($aInvoiceData[$nDefIdx]['MobiliSum'] /100) * $aInvoiceAmount['DiffProz']) / 100) * $nPartPayment;
        else
            $nAnteilMobili = ($aInvoiceData[$nDefIdx]['MobiliSum'] / 100) * $nPartPayment;

        $nSumCommissionMobili = ($nAnteilMobili / 100) * $nCommissionMobili;
        $nSumCommissionMobili = sprintf("%1.2f", $nSumCommissionMobili);
        $aSumCommission['AnteilMobili'] = sprintf("%1.2f", $nAnteilMobili);
        $aSumCommission['Mobili'] = sprintf("%1.2f", $nSumCommissionMobili);
    }

    if (($aInvoiceData[$nDefIdx]['DemobiliSum'] > 0) &&             // Lumpsum Mobili vorhanden
        ($nCommissionDemobili > 0))                                 // + Commission auf Demobili ?
    {
        if ($aInvoiceAmount['DiffProz'] > 0)
            $nAnteilDemobili = ((($aInvoiceData[$nDefIdx]['DemobiliSum'] /100) * $aInvoiceAmount['DiffProz']) / 100) * $nPartPayment;
        else
            $nAnteilDemobili = ($aInvoiceData[$nDefIdx]['DemobiliSum'] / 100) * $nPartPayment;

        $nSumCommissionDemobili = ($nAnteilDemobili / 100) * $nCommissionDemobili;
        $nSumCommissionDemobili = sprintf("%1.2f", $nSumCommissionDemobili);
        $aSumCommission['AnteilDemobili'] = sprintf("%1.2f", $nAnteilDemobili);
        $aSumCommission['Demobili'] = sprintf("%1.2f", $nSumCommissionDemobili);
    }

    if (($aInvoiceData[$nDefIdx]['OtherSum'] > 0) &&                // Lumpsum Other vorhanden
        ($nCommissionOther > 0))                                    // + Commission auf Demobili ?
    {
        if ($aInvoiceAmount['DiffProz'] > 0)
            $nAnteilOther = ((($aInvoiceData[$nDefIdx]['OtherSum'] /100) * $aInvoiceAmount['DiffProz']) / 100) * $nPartPayment;
        else
            $nAnteilOther = ($aInvoiceData[$nDefIdx]['OtherSum'] / 100) * $nPartPayment;

        $nSumCommissionOther = ($nAnteilOther / 100) * $nCommissionOther;
        $nSumCommissionOther = sprintf("%1.2f", $nSumCommissionOther);
        $aSumCommission['AnteilOther'] = sprintf("%1.2f", $nAnteilOther);
        $aSumCommission['Other'] = sprintf("%1.2f", $nSumCommissionOther);
    }

    if ((($aInvoiceData[$nDefIdx]['FinalAddSum1'] != 0) ||          // Final Additional vorhanden ?
        ($aInvoiceData[$nDefIdx]['FinalAddSum1'] != "")) &&         // Final Additional vorhanden ?
        ($bFinal == true))                                          // UND Final
    {
        if ($aInvoiceAmount['DiffProz'] > 0)
            $nAnteilFinalAdd = ((($aInvoiceData[$nDefIdx]['FinalAddSum1'] / 100) * $aInvoiceAmount['DiffProz']) / 100) * $nPartPayment;
        else
            $nAnteilFinalAdd = ($aInvoiceData[$nDefIdx]['FinalAddSum1'] / 100) * $nPartPayment;

        $nSumCommissionFinalAdd = ($nAnteilFinalAdd / 100) * $nCommissionFinalAdd;
        $nSumCommissionFinalAdd = sprintf("%1.2f", $nSumCommissionFinalAdd);
        $aSumCommission['AnteilFinalAdd'] = sprintf("%1.2f", $nAnteilFinalAdd);
        $aSumCommission['FinalAdd'] = sprintf("%1.2f", $nSumCommissionFinalAdd);
    }

    if ($bFix == true)                                              // Festpreis
    {
        if ($bFixPlusTeamKost == true)                              // Festpreis + Teamkosten
        {
            $aInvoiceAmount['InvoiceAmountMrqTotal'] = $nTotalCommision = $nSumCommissionSecTeam + $nSumCommissionMobili + $nSumCommissionDemobili + $nSumCommissionOther + $nSumCommissionFinalAdd;
            $aInvoiceAmount['InvoiceAmountMrq'] = $aInvoiceAmount['InvoiceAmountMrqTotal'] - $aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountMrq'];
            $aInvoiceAmount['InvoiceAmountPmsc'] = $aInvoiceAmount['InvoiceAmount50'] - $aInvoiceAmount['InvoiceAmountMrq'] - $nProvisionalAmount;
        }
        else
        {
            $aInvoiceAmount['InvoiceAmountMrq'] = $nTotalCommision = $nSumCommissionSecTeam + $nSumCommissionMobili + $nSumCommissionDemobili + $nSumCommissionOther + $nSumCommissionFinalAdd;
            $aInvoiceAmount['InvoiceAmountPmsc'] = $aInvoiceAmount['InvoiceAmount50'] - $aInvoiceAmount['InvoiceAmountMrq'];        // Rechnungs-/Gutschriftsbetrag PMSC
        }
    }
    else                                                            // Kein Festpreis
    {
        $aInvoiceAmount['InvoiceAmountMrqTotal'] = $nTotalCommision = $nSumCommissionSecTeam + $nSumCommissionMobili + $nSumCommissionDemobili + $nSumCommissionOther + $nSumCommissionFinalAdd;
        $aInvoiceAmount['InvoiceAmountMrq'] = $aInvoiceAmount['InvoiceAmountMrqTotal'] - $aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountMrq'];
        $aInvoiceAmount['InvoiceAmountPmsc'] = $aInvoiceAmount['InvoiceAmount50'] - $aInvoiceAmount['InvoiceAmountMrq'] - $nProvisionalAmount;
        $aInvoiceAmount['InvoiceAmountPmsc'] = $nSumme;
    }


//---
//- Anschrift Links
//---
    $nAdrZeilenPos = $pdf->nZeilenPos;
    $pdf->SetFont($sSchriftart, '', $nTextSmall);
    $sTxt = "MRQ Octopus UG";
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding($sTxt, 'ISO-8859-1'));
    $pdf->nZeilenPos += 3;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Marcusallee 16 - 28359 Bremen");
    $pdf->nZeilenPos += $nZeile;
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscName']);
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscStreet']." ".$aContractDetails[$nDefIdx]['PmscHouseNo']);
    $pdf->nZeilenPos += $nZeile * 2;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscZip']." ".$aContractDetails[$nDefIdx]['PmscTown']);
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscCountry']);
    $pdf->nZeilenPos += $nZeile * 3;


//---
//- Anschrift Rechts
//---
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $nAdrZeilenPos += 18;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Invoice recipient VAT: ".$aContractDetails[$nDefIdx]['PmscVat']);
    $nAdrZeilenPos += 7;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Bremen, ".date('d.m.Y'));


//---
//- Titel
//---
    $pdf->SetFont($sSchriftart, 'B', ($nTextNormSize + 2));

    if ($bFinal == true)
    {
        $sId = "FC/".$aContractDetails[$nDefIdx]['ContractID'];
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final Credit Note  - ".$sId);
    }
    else
    {
        $sId = "PC/".$aContractDetails[$nDefIdx]['ContractID'];
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Credit Note  - ". $sId ."   relating to Preliminary Invoice");
    }

    $pdf->sInvoiceId = $sId;
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Pricing Header
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Contract: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ContractID']);
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Ship: ");
    WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['VesselName']);
    $pdf->nZeilenPos += $nZeile;

    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Point Embarkation: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['BoardingPoint']);
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Disembarkation: ");
    WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['DropOffPoint']);

    if ($bFinal == false)
    {
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Date/Time (GMT): ");
        WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['BoardingEta']." / ". $aContractDetails[$nDefIdx]['BoardingEtaTime']);
        WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Date/Time (GMT): ");
        WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['DropOffEta']." / ". $aContractDetails[$nDefIdx]['DropOffEtaTime']);
    }

    $pdf->nZeilenPos += $nZeile * 3;


//---
//- Headline
//---
    $nSpalte1           = $nDefLSpPos + 32;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 118;                        // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 153;                        // Pos Spalte 3
    $nSumSpalte1        =  84;
    $nSumSpalte2        =  97;


//---
//- Festpreis
//---
    if ($bFix == true)                                              // Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos,  $pdf->nZeilenPos, "Lump sum:");
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Agreement for up to  ". $aInvoiceData[$nDefIdx]['SecTeamPriceUp2Days'] ."  days");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['FixCost'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        if ($bFixPlusTeamKost == true)                              // Festpreis + Teamkosten
            $aInvoiceAmount['InvoiceAmountPmsc'] = $nSumme;
    }


//---
//- Security Team
//---
    if (($bFix == true) &&                                          // Festpreis
        ($bFixPlusTeamKost == true))                                //  + Teamkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Security Team:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $nLeaderAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24Anz']);
        $nMemberAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamMembersUsd24Anz']);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nLeaderAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team leader / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nMemberAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team members / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamMembersUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "time on board");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamTime'], "R");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Leader / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Member / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by time");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamStandByTime'], "R");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandBySum'], $nPostCurrency, ',', '.'), "R");

        $aInvoiceAmount['InvoiceAmountPmsc'] += $aInvoiceData[$nDefIdx]['SecTeamSum'];
        $aInvoiceAmount['InvoiceAmountPmsc'] += $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];

        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }

    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Security Team:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $nLeaderAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24Anz']);
        $nMemberAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamMembersUsd24Anz']);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nLeaderAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team leader / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nMemberAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team members / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamMembersUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "time on board");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamTime'], "R");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Leader / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Member / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by time");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamStandByTime'], "R");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandBySum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Mobilisation
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Mobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['MobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Demobilisation
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Demobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['DemobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Other cost
//---
    if ($bFix == false)                                             // Keine Festkosten
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        for ($i = 1; $i <= $nAnzOtherLines; $i++)
        {
            $sTextFeld  = "Other".$i."Text";
            $sValueFeld = "Other".$i;

            if (($aInvoiceData[$nDefIdx][$sTextFeld] != "") &&
                ($aInvoiceData[$nDefIdx][$sValueFeld] != ""))
            {
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $aInvoiceData[$nDefIdx][$sTextFeld]);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx][$sValueFeld], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;
            }
        } // for

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['OtherSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- TrOther cost (Time related other cost)
//---
    if (($aInvoiceData[$nDefIdx]['TrOtherSum'] > 0) &&              // Tr Other cost vorhanden
        ($bFinal == true))                                          // UND Final
    {
        $nTrOtherSum = $aInvoiceData[$nDefIdx]['TrOtherSum'];
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Time related");
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        for ($i = 1; $i <= $nAnzOtherLines; $i++)
        {
            $sTextFeld  = "TrOther".$i."Text";
            $sValueFeld = "TrOther".$i;

            if (($aInvoiceData[$nDefIdx][$sTextFeld] != "") &&
                ($aInvoiceData[$nDefIdx][$sValueFeld] != ""))
            {
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $aInvoiceData[$nDefIdx][$sTextFeld]);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx][$sValueFeld], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;
            }
        } // for

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['TrOtherSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
        $aInvoiceAmount['InvoiceAmountPmsc'] += $aInvoiceData[$nDefIdx]['TrOtherSum'];
    }


//---
//- Final Additional
//---
    if ((($aInvoiceData[$nDefIdx]['FinalAddSum1'] != 0) ||          // Final Additional vorhanden ?
        ($aInvoiceData[$nDefIdx]['FinalAddSum1'] != "")) &&         // Final Additional vorhanden ?
        ($bFinal == true))                                          // UND Final
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final alteration:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['FinalAddText1']);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['FinalAddSum1'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Total Invoiced
//---
    if ((($aInvoiceData[$nDefIdx]['TrOtherSum'] > 0) ||
        ($aInvoiceData[$nDefIdx]['FinalAddSum1'] != 0)) &&          // Final Additional vorhanden
        ($bFinal == true))                                          // UND Final
    {
            $nTotalSum = $nSumme + $aInvoiceData[$nDefIdx]['TrOtherSum'] + $aInvoiceData[$nDefIdx]['FinalAddSum1'];
    }
    else
        $nTotalSum = $nSumme;

    $pdf->nZeilenPos += $nZeile;
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Invoiced charges:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nTotalSum, $nPostCurrency, ',', '.'), "R");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $pdf->nZeilenPos += $nZeile;


//---
//-  Received Tax
//---
    if ($aInvoiceData[$nDefIdx]['TaxDutySum'] > 0)                  // Nur wenn vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Invoiced Tax:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyText']);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyPercent'], "R");

        if ($bFinal == false)                                       // Provisional
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['TaxDutySum'], $nPostCurrency, ',', '.'), "R");
        else
        {
            $nTax = ($nTotalSum / 100) * $aInvoiceData[$nDefIdx]['TaxDutyPercent'];
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nTax, $nPostCurrency, ',', '.'), "R");
        }

        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Total Received
//---
    if ($aInvoiceData[$nDefIdx]['TaxDutyPercent'] > 0)
    {
        $nReceivedCharges   = ($nReceived * 100) / (100 + $aInvoiceData[$nDefIdx]['TaxDutyPercent']);
        $nReceivedTax       = $nReceived - $nReceivedCharges;
    }
    else
        $nReceivedCharges = $nReceived;

    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Received charges:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nReceivedCharges, $nPostCurrency, ',', '.'), "R");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $pdf->nZeilenPos += $nZeile;

    if ($aInvoiceData[$nDefIdx]['TaxDutyPercent'] > 0)
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Received tax:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyPercent'], "R");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nReceivedTax, $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }


//---
//- Invoice nur nn % in Rechnung stellen
//---
    if ($bFinal == true)                                            // Final
    {
        if (($bFix == false) || ($bFixPlusTeamKost == true))
        {
            if ($nTotalCommision > 0)                               // MRQ Commission vorhanden ?
            {
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  Total (see attachment)");
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($aInvoiceAmount['InvoiceAmountMrqTotal'], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;
            }

            $pdf->nZeilenPos += $nZeile;
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final Credit Note Amount:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            $nFinalCreditAmount = $nReceived - $aInvoiceAmount['InvoiceAmountMrqTotal'];
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nFinalCreditAmount, $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile;

            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  Preliminary Credit Note");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($nProvisionalAmount, $nPostCurrency, ',', '.'), "R");
            $aInvoiceAmount['InvoiceAmountPmsc'] = $nFinalCreditAmount - $nProvisionalAmount;
            $pdf->nZeilenPos += $nZeile;
        }
        else
        {
            if ($aInvoiceAmount['DiffProz'] > 0)
            {
                $nReceivedKorrektur = ($nReceived / 100) * $nPartPayment;
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($nPartPayment, $nPostCurrency, ',', '.')."% of total received");
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nReceivedKorrektur, $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;

                $nReceivedProvisional = ($aProvisionalInvoiceData[$nDefIdx]['PaidSo'] / 100) * $nPartPayment;
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  remitted Preliminary Credit Note");
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($nReceivedProvisional, $nPostCurrency, ',', '.'), "R");
                $aInvoiceAmount['InvoiceAmountPmsc'] = $nReceived - $nReceivedProvisional - $nTotalCommision;
                $pdf->nZeilenPos += $nZeile * 2;
            }
            if ($nTotalCommision > 0)                                   // MRQ Commission vorhanden ?
            {
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  Total (see attachment)");
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($aInvoiceAmount['InvoiceAmountMrq'], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;
            }
        }
    }
    else
    {
        $pdf->nZeilenPos += $nZeile;
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Credit:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($nPartPayment, $nPostCurrency, ',', '.')."% of Total received");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");

        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmount50'], $nPostCurrency, ',', '.'), "R");
        $aInvoiceAmount['InvoiceAmountPmsc'] = $aInvoiceAmount['InvoiceAmount50'] - $nTotalCommision;
        $pdf->nZeilenPos += $nZeile;

        if ($bFinal == true)
        {
            if ($aInvoiceAmount['DiffProz'] > 0)
            {
                $nReceivedKorrektur = ($nReceived / 100) * $nPartPayment;
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($nPartPayment, $nPostCurrency, ',', '.')."% of total received");
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nReceivedKorrektur, $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;

                $nReceivedProvisional = ($aProvisionalInvoiceData[$nDefIdx]['PaidSo'] / 100) * $nPartPayment;
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  remitted Preliminary Credit Note");
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($nReceivedProvisional, $nPostCurrency, ',', '.'), "R");
                $aInvoiceAmount['InvoiceAmountPmsc'] = $nReceived - $nReceivedProvisional - $nTotalCommision;
                $pdf->nZeilenPos += $nZeile * 2;
            }
            else if ($bFixPlusTeamKost == true)                     // Festpreis + Teamkosten
            {
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  remitted Preliminary Credit Note");
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($nProvisionalAmount, $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;
                $aInvoiceAmount['InvoiceAmountPmsc'] = $nReceived - $nProvisionalAmount - $nTotalCommision;
            }
        }

        if ($nTotalCommision > 0)                                   // MRQ Commission vorhanden ?
        {
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  Total (see attachment)");
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($aInvoiceAmount['InvoiceAmountMrq'], $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile;
        }
    }


    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Credit Amount:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountPmsc'], $nPostCurrency, ',', '.'), "R");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Pricing Footer
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Comment:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);

    WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "All monetary amounts mentioned are in USD.");
    $pdf->nZeilenPos += $nZeile;

    if ($bFinal == false)                                           // Provisional Invoice
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "The above is a PRELIMINARY CREDIT NOTE.");

    $pdf->nZeilenPos += $nZeile; // * 2;


//---
//- Bankdaten
//---
    $sBankdetails1 =  $aContractDetails[$nDefIdx]['PmscBankName']." ". chr(149) ." ";
    $sBankdetails1 .= "No: ".$aContractDetails[$nDefIdx]['PmscBankAccount']." ". chr(149) ." ";
    $sBankdetails1 .= "Code: ".$aContractDetails[$nDefIdx]['PmscBankCode'];
    $sBankdetails2 = "SWIFT: ".$aContractDetails[$nDefIdx]['PmscSwift']." ". chr(149) ." ";
    $sBankdetails2 .= "IBAN: ".$aContractDetails[$nDefIdx]['PmscIban'];

    $pdf->SetFont($sSchriftart, '', $nBankdetailSize); //$nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "We remit the last mentioned amount on behalf of:");
    $pdf->nZeilenPos += 4;
    $pdf->SetFont($sSchriftart, 'B', $nBankdetailSize); //$nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoName'].", ".$aContractDetails[$nDefIdx]['SoTown']);
    $pdf->nZeilenPos += 4;
    $pdf->SetFont($sSchriftart, '', $nBankdetailSize); //$nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "to following account: ");
    $pdf->nZeilenPos += 4;
    $pdf->SetFont($sSchriftart, 'B', $nBankdetailSize); //$nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails1);
    $pdf->nZeilenPos += 4;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails2);
    $pdf->nZeilenPos += $nZeile;

    if ($aInvoiceAmount['InvoiceAmountMrq'] > 0)
        CreateInvoiceAttachment($pdf, $aContractDetails, $aInvoiceData, $aInvoiceAmount, $aShareOfCommission, $aSumCommission, $aProvisionalInvoiceData, $nPartPayment, $sSchriftart, $nTextNormSize, $nDefLSpPos, $nSpalte1, $nSpalte2, $nSumSpalte2, $nZeile, $sId, $bFinal);

    return $aInvoiceAmount;
} // CreateInvoicePmscPdf()


//---------------------------------------------------------------------------
//- Name        :   CreateInvoiceAttachment                                 -
//- Descript    :   Invoice Attachment mit Commissionsabrechnung erzeugen   -
//- Args        :   (zeiger) $pdf               - Zeiger auf PDF            -
//-                 (array)  $aContractDetails  - Array Rg. Daten           -
//-                 (array)  $aInvoiceData      - Array Invoice Daten       -
//-                 (array)  $aInvoiceAmount    - Array Invoice Summen      -
//-                 (array)  $aShareOfCommission- Array Commission Daten    -
//-                 (array)  $aSumCommission    - Array Commission Summen   -
//-                 (int)    $nPartPayment      - Commissionssatz           -
//-                 (string) $sSchriftart       - Schriftart                -
//-                 (int)    $nTextNormSize     - Norm Text Groesse         -
//-                 (int)    $nDefLSpPos        - Linke Default Spalte      -
//-                 (int)    $nSpalte1          - Spalte 1 Pos              -
//-                 (int)    $nSpalte2          - Spalte 2 Pos              -
//-                 (int)    $nSumSpalte2       - Pos der Summenspalte      -
//-                 (int)    $nZeile            - Zeilenpos                 -
//-                 (string) $sId               - Invoice ID                -
//-                 (bool)   $bFinal            - Final Kennzeichen         -
//- Ret-Values  :   keine (void)                                            -
//- created     :    3.06.2014 - B. Fischer                                 -
//- change      :   21.05.2015 - B. Fischer                                 -
//-                     - Berechnung Commission FinalAdd zugefuegt          -
//---------------------------------------------------------------------------

function CreateInvoiceAttachment($pdf, $aContractDetails, $aInvoiceData, $aInvoiceAmount, $aShareOfCommission, $aSumCommission, $aProvisionalInvoiceData, $nPartPayment, $sSchriftart, $nTextNormSize, $nDefLSpPos, $nSpalte1, $nSpalte2, $nSumSpalte2, $nZeile, $sId, $bFinal)
{
    $bFix = null;
    $bFixPlusTeamKost = null;
    global $nPostCurrency;                                          // Nachkommastellen

    $nDefIdx = 1;

    $pdf->AddPage();                                                // Neue Seite
    $pdf->nZeilenPos = 40;                                          // Y Pos

    if ($aInvoiceData[$nDefIdx]['FixCost'] > 0)                     // Festkosten ?
    {
        $nSumme =  $aInvoiceData[$nDefIdx]['FixCost'];              // Festpreis summieren
        $bFix = true;                                               // Festkosten berechnen

        if ($aInvoiceData[$nDefIdx]['SecTeamTimeDez'] != $aProvisionalInvoiceData[$nDefIdx]['SecTeamTimeDez'])
            $bFixPlusTeamKost = true;                               // Festpreis + Teamkosten Schalter setzen
    }


//---
//- MRQ Kommission
//---
    if ($aInvoiceAmount['InvoiceAmountMrq'] > 0)                    // Headline nur wenn Commission vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Attachment itemized statement of Commission - ". $sId .":");
        $pdf->nZeilenPos += $nZeile * 2;
    }

    if ($aInvoiceAmount['DiffProz'] > 0)
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "share of receive:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], 4, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }

    if ($aSumCommission['SecTeam'] > 0)                             // Commission Team vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Team:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        if ($aInvoiceAmount['DiffProz'] > 0)
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of ". $aInvoiceAmount['DiffProz'] ."% of USD ".number_format($aSumCommission['SecTeamSum'], $nPostCurrency, ',', '.'));
        else
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of USD ".number_format($aSumCommission['SecTeamSum'], $nPostCurrency, ',', '.'));

        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['AnteilSecTeam'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aShareOfCommission[$nDefIdx]['CommissionTeam'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['SecTeam'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }

    if ($aSumCommission['Mobili'] > 0)                              // Commission Mobili vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Mobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        if ($aInvoiceAmount['DiffProz'] > 0)
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of ". $aInvoiceAmount['DiffProz'] ."% of USD ".number_format($aInvoiceData[$nDefIdx]['MobiliSum'], $nPostCurrency, ',', '.'));
        else
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of USD ".number_format($aInvoiceData[$nDefIdx]['MobiliSum'], $nPostCurrency, ',', '.'));

        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "  ".number_format($aSumCommission['AnteilMobili'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aShareOfCommission[$nDefIdx]['CommissionMobili'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['Mobili'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }

    if ($aSumCommission['Demobili'] > 0)                            // Commission Mobili vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Demobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        if ($aInvoiceAmount['DiffProz'] > 0)
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of ". $aInvoiceAmount['DiffProz'] ."% of USD ".number_format($aInvoiceData[$nDefIdx]['DemobiliSum'], $nPostCurrency, ',', '.'));
        else
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of USD ".number_format($aInvoiceData[$nDefIdx]['DemobiliSum'], $nPostCurrency, ',', '.'));

        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['AnteilDemobili'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aShareOfCommission[$nDefIdx]['CommissionDemobili'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['Demobili'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }

    if ($aSumCommission['Other'] > 0)                               // Commission Other vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        if ($aInvoiceAmount['DiffProz'] > 0)
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of ". $aInvoiceAmount['DiffProz'] ."% of USD ".number_format($aInvoiceData[$nDefIdx]['OtherSum'], $nPostCurrency, ',', '.'));
        else
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of USD ".number_format($aInvoiceData[$nDefIdx]['OtherSum'], $nPostCurrency, ',', '.'));

        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['AnteilOther'], $nPostCurrency, ',', '.'), "R");

        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;    // * 2;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);

        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aShareOfCommission[$nDefIdx]['CommissionOther'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['Other'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }

    if ($aSumCommission['FinalAdd'] > 0)                            // Commission Final Add vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final alteration:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        if ($aInvoiceAmount['DiffProz'] > 0)
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of ". $aInvoiceAmount['DiffProz'] ."% of USD ".number_format($aInvoiceData[$nDefIdx]['FinalAddSum1'], $nPostCurrency, ',', '.'));
        else
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of USD ".number_format($aInvoiceData[$nDefIdx]['FinalAddSum1'], $nPostCurrency, ',', '.'));

        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['AnteilFinalAdd'], $nPostCurrency, ',', '.'), "R");

        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;    // * 2;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);

        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aShareOfCommission[$nDefIdx]['CommissionFinalAlter'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['FinalAdd'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }

    if ($aInvoiceAmount['InvoiceAmountMrq'] > 0)
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);

        if ($bFix == true)                                          // Nur bei Fix Cost anzeigen
        {
            if ($bFixPlusTeamKost == true)
                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Total Commission MRQ:");
            else
                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Total:");
        }
        else
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Total Commission MRQ:");

        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");

        if ($bFix == true)                                          // Nur bei Fix Cost anzeigen
        {
            if ($bFixPlusTeamKost == true)
            {
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountMrqTotal'], $nPostCurrency, ',', '.'), "R");
            }
            else
            {
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountMrq'], $nPostCurrency, ',', '.'), "R");
            }
        }
        else
        {
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountMrqTotal'], $nPostCurrency, ',', '.'), "R");
        }
        $pdf->nZeilenPos += $nZeile;
    }

    if (($bFinal == true) &&
        (($bFix == false) ||
        ($bFixPlusTeamKost == true)))
    {
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  Received base on Preliminary Invoice");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountMrq'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "MRQ Commission:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($aInvoiceAmount['InvoiceAmountMrq'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }
} // CreateInvoiceAttachment()


//---------------------------------------------------------------------------
//- Name        :   CreateInvoiceMrq2PmscPdf                                -
//- Descript    :   Invoice (Provisionsrechnung) fuer MRQ als PDF erzeugen  -
//- Args        :   (zeiger) $pdf               - Zeiger auf PDF            -
//-                 (array)  $aInvoiceAmount    - Array mit Rg. Betraegen   -
//-                 (int)    $nContractRefId    - Contract Referenz ID      -
//-                 (bool)   $bFinal            - true = Final / false Prov.-
//-                 (bool)   $bDraft            - true = Muster / false Orig-
//-                 (bool)   $bIssue            - Issued                    -
//- Ret-Values  :   keine (void)                                            -
//- created     :   12.02.2014 - B. Fischer                                 -
//- change      :   27.03.2014 - B. Fischer                                 -
//-                     - setLogoImage() eingebunden                        -
//-                 22.04.2014 - B. Fischer                                 -
//-                     - Provisionsabrechnung an PMSC sind Invoice und     -
//-                         nicht Credit note                               -
//-                 12.06.2014 - B. Fischer                                 -
//-                     - kompletter Umbau des PDF Layout                   -
//-                 16.09.2014 - B. Fischer                                 -
//-                     - Wenn keine Zahlung von SO, keine Commission       -
//-                         berechnen                                       -
//-                  2.12.2014 - B. Fischer                                 -
//-                     - SoPartPayment zugefuegt                           -
//-                 21.05.2015 - B. Fischer                                 -
//-                     - Berechnung Commission FinalAdd zugefuegt          -
//---------------------------------------------------------------------------

function CreateInvoiceMrq2PmscPdf($pdf, $aInvoiceAmount, $nInvoiceId, $nContractRefId, $bFinal, $bDraft, $bIssue)
{
    $aProvisionalInvoiceData = [];
    $bFixPlusTeamKost = null;
    $nTmpSum = null;
    global $nPostCurrency;                                          // Nachkommastellen

    $nDefIdx            =   1;                                      // Default Index
    $nZeile             =   5;                                      // Zeilenhoehe
    $nDefLSpPos         =  20;                                      // Default Spaltenposition Rand Links
    $nDefRSpPos         = 170;                                      // Default Spaltenposition Rand Rechts
    $nAdrRSpPos         = 135;                                      // Adressfeld Rechts Position   156
    $nTextNormSize      =  10;                                      // Normale Schriftgroesse
    $nTextSmall         =   6;                                      // Small Schriftgroesse
    $nTextFooter        =   7;                                      // Footer Schriftgroesse
    $nLineFooter        = 271;                                      // Footer Startzeile
    $nTextLabelSize     =  12;                                      // Label Schriftgroesse
    $sSchriftart        = "Arial";                                  // Schriftart
    $aSumCommission     = [];                                  // Commissionbetraege
    $bFix               = false;                                    // Fix Cost

    $nSumCommissionSecTeam  = 0;                                    // MRQ Commission fuer Team
    $nSumCommissionMobili   = 0;                                    // MRQ Commission fuer Mobili
    $nSumCommissionDemobili = 0;                                    // MRQ Commission fuer Demobili
    $nSumCommissionOther    = 0;                                    // MRQ Commission fuer Other
    $nSumCommissionFinalAdd = 0;                                    // MRQ Commission fuer Final Add

    $aContractDetails   = GetContractPdfData($nContractRefId);                      // Contract Daten aus DB lesen
    $aInvoiceData       = GetMyInvoiceData($nInvoiceId, $nContractRefId, $bFinal);  // Invoice Daten aus DB lesen
    $aShareOfCommission = GetShareOfCommissions($aContractDetails[$nDefIdx]['PmscID'], $aContractDetails[$nDefIdx]['CompanyID'], $nContractRefId, __LINE__);    // Commission aus DB lesen

    if ($bFinal == true)
    {
        $aProvisionalInvoiceData = GetMyInvoiceData($nInvoiceId, $nContractRefId, 0);   // Invoice Daten aus DB lesen
    }

    if ($aInvoiceData[$nDefIdx]['FixCost'] > 0)                     // Festkosten ?
    {
        $nSumme =  $aInvoiceData[$nDefIdx]['FixCost'];              // Festpreis summieren
        $bFix = true;                                               // Festkosten berechnen

        if ($aInvoiceData[$nDefIdx]['SecTeamTimeDez'] != $aProvisionalInvoiceData[$nDefIdx]['SecTeamTimeDez'])
            $bFixPlusTeamKost = true;                               // Festpreis + Teamkosten Schalter setzen
    }


//---
//- Logo setzen
//---
    $sImageFile = "images/companies/mrq.jpg";
    $pdf->setLogoImage($sImageFile);


//---
//- Wasserzeichen - Draft, wenn nicht Original Druck
//---
    if ($bDraft == true)
        $pdf->setWithWatermark(1);


//---
//- PDF Seitenanfang
//---
    $pdf->SetAutoPageBreak(true, 20);                               // Page Break setzen


//---
//- 2 Durchlaeufe: 1 = Reeder, 2 = Pmsc
//---
    $nSpalte1           = $nDefLSpPos + 37;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 90;                         // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 122;                        // Pos Spalte 3

    $pdf->AddPage();                                                // Neue Seite
    $pdf->nZeilenPos = 40;                                          // Y Pos
    $pdf->sType = "MRQ";                                            // Type merken
    $pdf->nWithBankData = 1;                                        // Bankdaten im Footer anzeigen
    $pdf->nDefLSpPos = $nDefLSpPos;                                 // Linke Def Pos merken
    $pdf->nLineFooter = $nLineFooter;                               //
    $pdf->nFontSizeFooter = $nTextFooter;                           // Footer Fond Size merken
    $pdf->sSchriftart = $sSchriftart;                               // Schriftart merken


//---
//- Anschrift Links
//---
    $nAdrZeilenPos = $pdf->nZeilenPos;
    $pdf->SetFont($sSchriftart, '', $nTextSmall);
    $sTxt = "MRQ Octopus UG";
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding($sTxt, 'ISO-8859-1'));
    $pdf->nZeilenPos += 3;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Marcusallee 16 - 28359 Bremen");
    $pdf->nZeilenPos += $nZeile;
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscName']);
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscStreet']." ".$aContractDetails[$nDefIdx]['PmscHouseNo']);
    $pdf->nZeilenPos += $nZeile * 2;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscZip']." ".$aContractDetails[$nDefIdx]['PmscTown']);
    $pdf->nZeilenPos += $nZeile;
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscCountry']);
    $pdf->nZeilenPos += $nZeile * 3;


//---
//- Anschrift Rechts
//---
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $nAdrZeilenPos += 18;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Invoice recipient VAT: ".$aContractDetails[$nDefIdx]['PmscVat']);
    $nAdrZeilenPos += 5;
    WritePdf($pdf, $nAdrRSpPos, $nAdrZeilenPos, "Bremen, ".date('d.m.Y'));


//---
//- Titel
//---
    $pdf->SetFont($sSchriftart, 'B', ($nTextNormSize + 2));

    if ($bFinal == true)
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final Invoice  - MFI/".$aContractDetails[$nDefIdx]['ContractID']);
    else
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Invoice  - MPI/". $aContractDetails[$nDefIdx]['ContractID'] ."   relating to Preliminary Invoice");

    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Pricing Header
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Contract: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ContractID']);
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Ship: ");
    WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['VesselName']);
    $pdf->nZeilenPos += $nZeile;

    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Point Embarkation: ");
    WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['BoardingPoint']);
    WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Disembarkation: ");
    WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['DropOffPoint']);

    if ($bFinal == false)
    {
        $pdf->nZeilenPos += $nZeile;
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Date/Time (GMT): ");
        WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['BoardingEta']." / ". $aContractDetails[$nDefIdx]['BoardingEtaTime']);
        WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Date/Time (GMT): ");
        WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['DropOffEta']." / ". $aContractDetails[$nDefIdx]['DropOffEtaTime']);
    }

    $pdf->nZeilenPos += $nZeile * 4;


//---
//- Headline
//---
    $nSpalte1           = $nDefLSpPos + 37;                         // Pos Spalte 1
    $nSpalte2           = $nDefLSpPos + 118;                        // Pos Spalte 2
    $nSpalte3           = $nDefLSpPos + 153;                        // Pos Spalte 3
    $nSumSpalte1        =  84;
    $nSumSpalte2        =  97;

    $nCommissionSecTeam  = $aShareOfCommission[$nDefIdx]['CommissionTeam'];
    $nCommissionMobili   = $aShareOfCommission[$nDefIdx]['CommissionMobili'];
    $nCommissionDemobili = $aShareOfCommission[$nDefIdx]['CommissionDemobili'];
    $nCommissionOther    = $aShareOfCommission[$nDefIdx]['CommissionOther'];
    $nCommissionFinalAdd = $aShareOfCommission[$nDefIdx]['CommissionFinalAlter'];


//---
//- Berechnen Kommission
//---
    if ($bFinal == false)                                           // Provisional
    {
        if ($aInvoiceAmount['InvoiceReceived'] == 0)
            $nPartPayment = 0;
        else
            $nPartPayment = $aContractDetails[$nDefIdx]['PartPayment'];
    }
    else                                                            // Final
    {
        if ($aInvoiceAmount['InvoiceReceived'] == 0)
        {
            $nPartPayment = 0;
        }
        else
        {
            if ($bFix == true)
            {
                if ($bFixPlusTeamKost == true)                      // Festpreis + Teamkosten
                {
                    $nPartPayment = 100;
                }
                else
                {
                    if ($aProvisionalInvoiceData[$nDefIdx]['PaidSo'] == 0)
                    {
                        $nPartPayment = 100;
                    }
                    elseif ($aContractDetails[$nDefIdx]['SoPartPayment'] < 100)
                    {
                        $nPartPayment = $aContractDetails[$nDefIdx]['PartPayment'];
                    }
                    else
                    {
                        $nPartPayment = 100 - $aContractDetails[$nDefIdx]['PartPayment'];
                    }
                }
            }
            else
                $nPartPayment = 100;
        }
    }


    if ((($aInvoiceData[$nDefIdx]['SecTeamSum'] > 0) ||             // Sum Team vorhanden
        ($aInvoiceData[$nDefIdx]['SecTeamStandBySum'] > 0) &&       // Sum Team Standby vorhanden
        ($nCommissionSecTeam > 0)) ||                               // + Commission auf Team ?
        (($aInvoiceData[$nDefIdx]['SecTeamLumpSum'] > 0) &&         // Lumpsum Team vorhanden
        ($nCommissionSecTeam > 0)))                                 // + Commission auf Team ?
    {
        if ($bFix == true)                                          // Festpreis
        {
            if ($bFixPlusTeamKost == true)                          // Festpreis + Teamkosten
                $nTmpSum = $aInvoiceData[$nDefIdx]['SecTeamLumpSum'] + $aInvoiceData[$nDefIdx]['SecTeamSum'] + $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];    // aus Lumpsum + Teamkost berechnen
            else
                $nTmpSum = $aInvoiceData[$nDefIdx]['SecTeamLumpSum'];   // aus Lumpsum berechnen
        }
        else                                                        // kein Festpreis
            $nTmpSum = $aInvoiceData[$nDefIdx]['SecTeamSum'] + $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];    // aus Team Sum berechnen

        if ($aInvoiceAmount['DiffProz'] > 0)
            $nAnteilSecTeam = ((($nTmpSum /100) * $aInvoiceAmount['DiffProz']) / 100) * $nPartPayment;
        else
            $nAnteilSecTeam = ($nTmpSum / 100) * $nPartPayment;

        $nSumCommissionSecTeam = ($nAnteilSecTeam / 100) * $nCommissionSecTeam;
        $nSumCommissionSecTeam = sprintf("%1.2f", $nSumCommissionSecTeam);
        $aSumCommission['AnteilSecTeam'] = sprintf("%1.2f", $nAnteilSecTeam);
        $aSumCommission['SecTeam'] = sprintf("%1.2f", $nSumCommissionSecTeam);
    }

    if (($aInvoiceData[$nDefIdx]['MobiliSum'] > 0) &&               // Lumpsum Mobili vorhanden
        ($nCommissionMobili > 0))                                   // + Commission auf Mobili ?
    {
        if ($aInvoiceAmount['DiffProz'] > 0)
            $nAnteilMobili = ((($aInvoiceData[$nDefIdx]['MobiliSum'] /100) * $aInvoiceAmount['DiffProz']) / 100) * $nPartPayment;
        else
            $nAnteilMobili = ($aInvoiceData[$nDefIdx]['MobiliSum'] / 100) * $nPartPayment;

        $nSumCommissionMobili = ($nAnteilMobili / 100) * $nCommissionMobili;
        $nSumCommissionMobili = sprintf("%1.2f", $nSumCommissionMobili);
        $aSumCommission['AnteilMobili'] = sprintf("%1.2f", $nAnteilMobili);
        $aSumCommission['Mobili'] = sprintf("%1.2f", $nSumCommissionMobili);
    }

    if (($aInvoiceData[$nDefIdx]['DemobiliSum'] > 0) &&             // Lumpsum Mobili vorhanden
        ($nCommissionDemobili > 0))                                 // + Commission auf Demobili ?
    {
        if ($aInvoiceAmount['DiffProz'] > 0)
            $nAnteilDemobili = ((($aInvoiceData[$nDefIdx]['DemobiliSum'] /100) * $aInvoiceAmount['DiffProz']) / 100) * $nPartPayment;
        else
            $nAnteilDemobili = ($aInvoiceData[$nDefIdx]['DemobiliSum'] / 100) * $nPartPayment;

        $nSumCommissionDemobili = ($nAnteilDemobili / 100) * $nCommissionDemobili;
        $nSumCommissionDemobili = sprintf("%1.2f", $nSumCommissionDemobili);
        $aSumCommission['AnteilDemobili'] = sprintf("%1.2f", $nAnteilDemobili);
        $aSumCommission['Demobili'] = sprintf("%1.2f", $nSumCommissionDemobili);
    }

    if (($aInvoiceData[$nDefIdx]['OtherSum'] > 0) &&                // Lumpsum Other vorhanden
        ($nCommissionOther > 0))                                    // + Commission auf Other ?
    {
        if ($aInvoiceAmount['DiffProz'] > 0)
            $nAnteilOther = ((($aInvoiceData[$nDefIdx]['OtherSum'] /100) * $aInvoiceAmount['DiffProz']) / 100) * $nPartPayment;
        else
            $nAnteilOther = ($aInvoiceData[$nDefIdx]['OtherSum'] / 100) * $nPartPayment;

        $nSumCommissionOther = ($nAnteilOther / 100) * $nCommissionOther;
        $nSumCommissionOther = sprintf("%1.2f", $nSumCommissionOther);
        $aSumCommission['AnteilOther'] = sprintf("%1.2f", $nAnteilOther);
        $aSumCommission['Other'] = sprintf("%1.2f", $nSumCommissionOther);
    }

    if (($aInvoiceData[$nDefIdx]['FinalAddSum1'] != 0) &&           // Final Add vorhanden
        ($nCommissionFinalAdd > 0))                                 // + Commission auf Final Add ?
    {
        if ($aInvoiceAmount['DiffProz'] > 0)
            $nAnteilFinalAdd = ((($aInvoiceData[$nDefIdx]['FinalAddSum1'] /100) * $aInvoiceAmount['DiffProz']) / 100) * $nPartPayment;
        else
            $nAnteilFinalAdd = ($aInvoiceData[$nDefIdx]['FinalAddSum1'] / 100) * $nPartPayment;

        $nSumCommissionFinalAdd = ($nAnteilFinalAdd / 100) * $nCommissionFinalAdd;
        $nSumCommissionFinalAdd = sprintf("%1.2f", $nSumCommissionFinalAdd);
        $aSumCommission['AnteilFinalAdd'] = sprintf("%1.2f", $nAnteilFinalAdd);
        $aSumCommission['FinalAdd'] = sprintf("%1.2f", $nSumCommissionFinalAdd);
    }

    $aInvoiceAmount['InvoiceAmountMrq'] = $nTotalCommision = $nSumCommissionSecTeam + $nSumCommissionMobili + $nSumCommissionDemobili + $nSumCommissionOther + $nSumCommissionFinalAdd;


//---
//- Total Invoiced
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Total invoiced:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");

    if ($bFinal == false)                                           // Provisional
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountSo'], $nPostCurrency, ',', '.'), "R");
    else                                                            // Final
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['GrandTotal'], $nPostCurrency, ',', '.'), "R");

    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $pdf->nZeilenPos += $nZeile;


//---
//- Total Received
//---
    if ($bFinal == false)                                           // Provisional
    {
        if ($aInvoiceData[$nDefIdx]['TaxDutyPercent'] > 0)
        {
            $nReceivedCharges   = ($aInvoiceAmount['InvoiceReceived'] * 100) / (100 + $aInvoiceData[$nDefIdx]['TaxDutyPercent']);
            $nReceivedTax       = $aInvoiceAmount['InvoiceReceived'] - $nReceivedCharges;
        }
        else
            $nReceivedCharges = $aInvoiceAmount['InvoiceReceived'];

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Received charges:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nReceivedCharges, $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;

        if ($aInvoiceData[$nDefIdx]['TaxDutyPercent'] > 0)
        {
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Received tax:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
            WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['TaxDutyPercent'], "R");
            WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nReceivedTax, $nPostCurrency, ',', '.'), "R");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            $pdf->nZeilenPos += $nZeile;
        }
    }

    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Total received:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceReceived'], $nPostCurrency, ',', '.'), "R");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Nur Teilbetrag erhalten
//---
    if ($aInvoiceAmount['DiffProz'] > 0)
    {
        $pdf->nZeilenPos += $nZeile * 2;
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "share of receive:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "%");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['DiffProz'], 4, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- MRQ Kommission
//---
    if ($aSumCommission['SecTeam'] > 0)                             // Commission Team vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Team:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        if ($aInvoiceAmount['DiffProz'] > 0)
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of ". $aInvoiceAmount['DiffProz'] ."% of USD ".number_format($nTmpSum, $nPostCurrency, ',', '.'));
        else
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of USD ".number_format($nTmpSum, $nPostCurrency, ',', '.'));

        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['AnteilSecTeam'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aShareOfCommission[$nDefIdx]['CommissionTeam'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['SecTeam'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }

    if ($aSumCommission['Mobili'] > 0)                              // Commission Mobili vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Mobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        if ($aInvoiceAmount['DiffProz'] > 0)
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of ". $aInvoiceAmount['DiffProz'] ."% of USD ".number_format($aInvoiceData[$nDefIdx]['MobiliSum'], $nPostCurrency, ',', '.'));
        else
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of USD ".number_format($aInvoiceData[$nDefIdx]['MobiliSum'], $nPostCurrency, ',', '.'));

        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "  ".number_format($aSumCommission['AnteilMobili'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aShareOfCommission[$nDefIdx]['CommissionMobili'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['Mobili'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }

    if ($aSumCommission['Demobili'] > 0)                            // Commission Demobili vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Demobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        if ($aInvoiceAmount['DiffProz'] > 0)
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of ". $aInvoiceAmount['DiffProz'] ."% of USD ".number_format($aInvoiceData[$nDefIdx]['DemobiliSum'], $nPostCurrency, ',', '.'));
        else
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of USD ".number_format($aInvoiceData[$nDefIdx]['DemobiliSum'], $nPostCurrency, ',', '.'));

        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['AnteilDemobili'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aShareOfCommission[$nDefIdx]['CommissionDemobili'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['Demobili'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;
    }

    if ($aSumCommission['Other'] > 0)                               // Commission Other vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        if ($aInvoiceAmount['DiffProz'] > 0)
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of ". $aInvoiceAmount['DiffProz'] ."% of USD ".number_format($aInvoiceData[$nDefIdx]['OtherSum'], $nPostCurrency, ',', '.'));
        else
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of USD ".number_format($aInvoiceData[$nDefIdx]['OtherSum'], $nPostCurrency, ',', '.'));

        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['AnteilOther'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aShareOfCommission[$nDefIdx]['CommissionOther'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['Other'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }

    if ($aSumCommission['FinalAdd'] > 0)                            // Commission Final Add vorhanden
    {
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final alteration:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        if ($aInvoiceAmount['DiffProz'] > 0)
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of ". $aInvoiceAmount['DiffProz'] ."% of USD ".number_format($aInvoiceData[$nDefIdx]['FinalAddSum1'], $nPostCurrency, ',', '.'));
        else
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nPartPayment, $nPostCurrency, ',', '.')."% of USD ".number_format($aInvoiceData[$nDefIdx]['FinalAddSum1'], $nPostCurrency, ',', '.'));

        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['AnteilFinalAdd'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;

        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  ".number_format($aShareOfCommission[$nDefIdx]['CommissionFinalAlter'], $nPostCurrency, ',', '.')."% ");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aSumCommission['FinalAdd'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile * 2;
    }


//---
//- Invoice nur 50 % in Rechnung stellen
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);

    if ($bFix == true)                                              // Nur bei Fix Cost anzeigen
    {
        if ($bFixPlusTeamKost == true)
        {
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Total Commission MRQ:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        }
        else
        {
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  Total ");
        }
    }
    else
    {
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Total Commission MRQ:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    }

    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountMrq'], $nPostCurrency, ',', '.'), "R");
    $pdf->nZeilenPos += $nZeile;

    if (($bFinal == true) &&                                        // Final
        (($bFix == false) ||
        ($bFixPlusTeamKost == true)))
    {
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "  Received base on Preliminary Invoice");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountMrq'], $nPostCurrency, ',', '.'), "R");
        $aInvoiceAmount['InvoiceAmountMrq'] = sprintf("%1.2f", $aInvoiceAmount['InvoiceAmountMrq'] - $aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountMrq']);
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;
    }

    $pdf->nZeilenPos += $nZeile;
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Invoice Amount:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountMrq'], $nPostCurrency, ',', '.'), "R");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);
    $pdf->nZeilenPos += ($nZeile * 4);


//---
//- Pricing Footer
//---
    $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Comment:");
    $pdf->SetFont($sSchriftart, '', $nTextNormSize);

    WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "All monetary amounts mentioned are in USD.");
    $pdf->nZeilenPos += $nZeile;

    if ($bFinal == false)                                           // Provisional Invoice
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "The above is a PRELIMINARY INVOICE.");

    $pdf->nZeilenPos += $nZeile * 2;


//---
//- Bankdaten
//---
    $sTxt = "MRQ Octopus UG";
    $sBankdetails0 =  mb_convert_encoding($sTxt, 'ISO-8859-1');
    $sBankdetails1 =  $aContractDetails[$nDefIdx]['MrqBankname']." ". chr(149) ." ";
    $sBankdetails1 .= "No: ".$aContractDetails[$nDefIdx]['MrqAccount']." ". chr(149) ." ";
    $sBankdetails1 .= "Code: ".$aContractDetails[$nDefIdx]['MrqBankcode'];
    $sBankdetails2 = "SWIFT: ".$aContractDetails[$nDefIdx]['MrqSwift']." ". chr(149) ." ";
    $sBankdetails2 .= "IBAN: ".$aContractDetails[$nDefIdx]['MrqIban'];
} // CreateInvoiceMrq2PmscPdf()


//---------------------------------------------------------------------------
//- Name        :   CreateInvoicePdf                                        -
//- Descript    :   Invoice als PDF erzeugen                                -
//- Args        :   (zeiger) $pdf               - Zeiger auf PDF            -
//-                 (int)    $nContractRefId    - Contract Referenz ID      -
//-                 (bool)   $bFinal            - true = Final / false Prov.-
//-                 (bool)   $bDraft            - true = Muster / false Orig-
//- Ret-Values  :   (array)  $aInvoiceAmount    - Rechnungsbetraege         -
//- created     :   14.08.2013 - B. Fischer                                 -
//- change      :   20.08.2013 - B. Fischer                                 -
//-                     - for Schleife mit $nDurchlauf eingebunden          -
//-                         Durchlauf 1 = Reeder, Durchlauf 2 = Pmsc        -
//-                 10.10.2013 - B. Fischer                                 -
//-                     - Bei Prov. Invoice Embarkation/Disambarkation      -
//-                         Date/Time anzeigen                              -
//-                     - Bei Final Invoice kein Text auf No Prov Invoice   -
//-                 10.12.2013 - B. Fischer                                 -
//-                     - GetShareOfCommissions() + $nShareOfCommission     -
//-                         eingebunden                                     -
//---------------------------------------------------------------------------

function xCreateInvoicePdf($pdf, $nInvoiceId, $nContractRefId, $bFinal, $bDraft, $bIssue)
{
    $aProvisionalInvoiceData = [];
    $nProvisionalAmount = null;
    $nZwischensumme = null;
    global $nPostCurrency;                                          // Nachkommastellen

    $nDefIdx            =  1;                                       // Default Index
    $nZeile             =  5;                                       // Zeilenhoehe
    $nDefLSpPos         = 20;                                       // Default Spaltenposition Rand Links
    $nDefRSpPos         = 170;                                      // Default Spaltenposition Rand Rechts
    $nTextNormSize      = 10;                                       // Normale Schriftgroesse
    $nTextLabelSize     = 12;                                       // Label Schriftgroesse
    $sSchriftart        = "Arial";                                  // Schriftart
    $aInvoiceAmount     =  [];                                 // Rechnungsbetraege

    $nDefIdx            =  1;                                       // Default Index
    $nAnzOtherLines     = 6;                                        // Other + TrOther Zeilen

    $aContractDetails = GetContractPdfData($nContractRefId);                    // Contract Daten aus DB lesen
    $aInvoiceData = GetMyInvoiceData($nInvoiceId, $nContractRefId, $bFinal);    // Invoice Daten aus DB lesen
    $nShareOfCommission = GetShareOfCommissions($aContractDetails[$nDefIdx]['PmscID'], $aContractDetails[$nDefIdx]['CompanyID'], $nContractRefId, __LINE__);    // Commission aus DB lesen
    $nShareOfCommission == "" ? $nShareOfCommission = $aContractDetails[$nDefIdx]['DefaultCommission'] : "";

    if ($bFinal == true)
        $aProvisionalInvoiceData = GetMyInvoiceData($nInvoiceId, $nContractRefId, 0);   // Invoice Daten aus DB lesen


//---
//- Wasserzeichen - Draft, wenn nicht Original Druck
//---
    if ($bDraft == true)
        $pdf->setWithWatermark(1);


//---
//- PDF Seitenanfang
//---
    $pdf->SetAutoPageBreak(true, 20);                               // Page Break setzen


//---
//- 2 Durchlaeufe: 1 = Reeder, 2 = Pmsc
//---
    for ($nDurchlauf = 1; $nDurchlauf <= 2; $nDurchlauf++)
    {
        $nSpalte1           = $nDefLSpPos + 39;                     // Pos Spalte 1
        $nSpalte2           = $nDefLSpPos + 90;                     // Pos Spalte 2
        $nSpalte3           = $nDefLSpPos + 122;                    // Pos Spalte 3

        $pdf->AddPage();                                            // Neue Seite
        $pdf->nZeilenPos = 40;                                      // Y Pos


//---
//- Summen addieren
//---
        $nSumme =  $aInvoiceData[$nDefIdx]['SecTeamSum'];           // OnBoardzeit summieren
        $nSumme += $aInvoiceData[$nDefIdx]['SecTeamStandBySum'];    // Standbyzeit summieren
        $nSumme += $aInvoiceData[$nDefIdx]['MobiliSum'];            // Mobilisation summieren
        $nSumme += $aInvoiceData[$nDefIdx]['DemobiliSum'];          // Demobilisation summieren
        $nSumme += $aInvoiceData[$nDefIdx]['OtherSum'];             // Other Costs summiern

        if ($bFinal == true)
        {
            $nProvisionalAmount = $aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountSo'] / 2;
            $nZwischensumme = $nSumme - $nProvisionalAmount;
            $aInvoiceAmount['InvoiceAmountMrq'] = ($nZwischensumme / 100) * $nShareOfCommission;
            $aInvoiceAmount['InvoiceAmountPmsc'] = $nZwischensumme - $aInvoiceAmount['InvoiceAmountMrq'];
            $aInvoiceAmount['InvoiceAmountSo'] = $nSumme - $aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountSo'];
        }
        else
        {
            $aInvoiceAmount['InvoiceAmountSo'] = $nSumme;                                                                           // Rechnungs-/Gutschriftsbetrag SO
            $aInvoiceAmount['InvoiceAmount50'] = sprintf("%1.2f", (($nSumme * $aContractDetails[$nDefIdx]['PartPayment']) / 100));  // 50 % Summe
            $aInvoiceAmount['InvoiceAmountMrq'] = ($aInvoiceAmount['InvoiceAmount50'] / 100) * $nShareOfCommission;                 // Rechnungs-/Gutschriftsbetrag MRQ
            $aInvoiceAmount['InvoiceAmountPmsc'] = $aInvoiceAmount['InvoiceAmount50'] - $aInvoiceAmount['InvoiceAmountMrq'];        // Rechnungs-/Gutschriftsbetrag PMSC
        }


//---
//- Anschrift
//---
        if ($nDurchlauf == 1)                                       // Reeder
        {
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoName']);
            $pdf->nZeilenPos += $nZeile;
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoStreet'].$aContractDetails[$nDefIdx]['SoHouseNo']);
            $pdf->nZeilenPos += $nZeile;
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoZip'].$aContractDetails[$nDefIdx]['SoTown']);
            $pdf->nZeilenPos += $nZeile;
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['SoCountry']);
            $pdf->nZeilenPos += $nZeile * 4;
        }
        else                                                        // Pmsc
        {
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscName']);
            $pdf->nZeilenPos += $nZeile;
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscStreet'].$aContractDetails[$nDefIdx]['PmscHouseNo']);
            $pdf->nZeilenPos += $nZeile;
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscZip'].$aContractDetails[$nDefIdx]['PmscTown']);
            $pdf->nZeilenPos += $nZeile;
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscCountry']);
            $pdf->nZeilenPos += $nZeile * 3;
        }


//---
//- Titel
//---
        $pdf->SetFont($sSchriftart, 'B', ($nTextNormSize + 2));
        if ($nDurchlauf == 1)                                       // Reeder
        {
            if ($bFinal == true)
                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final Invoice  - FI/".$aContractDetails[$nDefIdx]['ContractID']);
            else
                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Preliminary Invoice  - PI/".$aContractDetails[$nDefIdx]['ContractID']);
        }
        else                                                        // Pmsc
        {
            if ($bFinal == true)
                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Final Credit Note  - FC/".$aContractDetails[$nDefIdx]['ContractID']);
            else
                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Preliminary Credit Note  - PC/".$aContractDetails[$nDefIdx]['ContractID']);
        }
        $pdf->nZeilenPos += $nZeile * 2;


//---
//- Pricing Header
//---
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Contract: ");
        WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['ContractID']);
        WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Ship: ");
        WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['VesselName']);
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Point Embarkation: ");
        WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['BoardingPoint']);
        WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Disembarkation: ");
        WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['DropOffPoint']);

        if ($bFinal == false)
        {
            $pdf->nZeilenPos += $nZeile;
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Date/Time: ");
            WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['BoardingEta']." / ". $aContractDetails[$nDefIdx]['BoardingEtaTime']);
            WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, "Date/Time: ");
            WritePdf($pdf, $nSpalte3,   $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['DropOffEta']." / ". $aContractDetails[$nDefIdx]['DropOffEtaTime']);
        }

        $pdf->nZeilenPos += $nZeile * 4;


//---
//- Headline
//---
        $nSpalte1           = $nDefLSpPos + 32;                     // Pos Spalte 1
        $nSpalte2           = $nDefLSpPos + 118;                    // Pos Spalte 2
        $nSpalte3           = $nDefLSpPos + 153;                    // Pos Spalte 3
        $nSumSpalte1        =  84;
        $nSumSpalte2        =  97;


//---
//- Security Team
//---
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Security Team:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $nLeaderAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24Anz']);
        $nMemberAnz = sprintf("%2s", $aInvoiceData[$nDefIdx]['SecTeamMembersUsd24Anz']);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nLeaderAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team leader / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $nMemberAnz);
        WritePdf($pdf, $nSpalte1 + 4,    $pdf->nZeilenPos, " Team members / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamMembersUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "time on board");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamTime'], "R");
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Leader / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByLeaderUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by rate Team Member / per 24 hour/person");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandByMemberUsd24'], $nPostCurrency, ',', '.'), "R");
        $pdf->nZeilenPos += $nZeile;

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Stand by time");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "hours");
        WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, $aInvoiceData[$nDefIdx]['SecTeamStandByTime'], "R");
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['SecTeamStandBySum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile * 2;


//---
//- Mobilisation
//---
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Mobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['MobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile * 2;


//---
//- Demobilisation
//---
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Demobilisation:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total or lump sum");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['DemobiliSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile * 2;


//---
//- Other cost
//---
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Other cost:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        for ($i = 1; $i <= $nAnzOtherLines; $i++)
        {
            $sTextFeld  = "Other".$i."Text";
            $sValueFeld = "Other".$i;

            if (($aInvoiceData[$nDefIdx][$sTextFeld] != "") &&
                ($aInvoiceData[$nDefIdx][$sValueFeld] != ""))
            {
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, $aInvoiceData[$nDefIdx][$sTextFeld]);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                WritePdf($pdf, $nSumSpalte1, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx][$sValueFeld], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;
            }
        } // for

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "Total");
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceData[$nDefIdx]['OtherSum'], $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile * 2;


//---
//- Grand Total
//---
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Grand Total:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nSumme, $nPostCurrency, ',', '.'), "R");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);
        $pdf->nZeilenPos += $nZeile;    // * 2;


//---
//- Invoice nur 50 % in Rechnung stellen
//---
        if ($bFinal == false)                                       // Provisional
        {
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            if ($nDurchlauf == 1)                                   // Reeder
            {
                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Invoice Amount:");
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountSo'], $nPostCurrency, ',', '.'), "R");
            }
            else                                                    // Pmsc
            {
                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Credit:");
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($aContractDetails[$nDefIdx]['PartPayment'], $nPostCurrency, ',', '.')."% of Grand Total");
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmount50'], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;

                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, number_format($nShareOfCommission, $nPostCurrency, ',', '.')."% of Credit");
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "-".number_format($aInvoiceAmount['InvoiceAmountMrq'], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;

                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Credit Amount:");
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountPmsc'], $nPostCurrency, ',', '.'), "R");
            }

            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            $pdf->nZeilenPos += $nZeile * 2;
        }
        else                                                        // Final
        {
            if ($nDurchlauf == 1)                                   // Final + Reeder
            {
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte1, $pdf->nZeilenPos, "- Preliminary Invoice");
                WritePdf($pdf, $nSpalte2, $pdf->nZeilenPos, "USD");
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "- ".number_format($aProvisionalInvoiceData[$nDefIdx]['InvoiceAmountSo'], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;
                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Invoice Amount:");
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountSo'], $nPostCurrency, ',', '.'), "R");
            }
            else                                                    // Pmsc
            {
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "- Preliminary Credit Note");
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "-".number_format($nProvisionalAmount, $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;

                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Subtotal:");
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($nZwischensumme, $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;

                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Commission MRQ:");
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "10% of Subtotal");
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, "-".number_format($aInvoiceAmount['InvoiceAmountMrq'], $nPostCurrency, ',', '.'), "R");
                $pdf->nZeilenPos += $nZeile;

                WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Credit Amount:");
                $pdf->SetFont($sSchriftart, '', $nTextNormSize);
                WritePdf($pdf, $nSpalte2,    $pdf->nZeilenPos, "USD");
                $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
                WritePdf($pdf, $nSumSpalte2, $pdf->nZeilenPos, number_format($aInvoiceAmount['InvoiceAmountPmsc'], $nPostCurrency, ',', '.'), "R");
            }

            $pdf->nZeilenPos += $nZeile * 2;
        }


//---
//- Pricing Footer
//---
        $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
        WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Comment:");
        $pdf->SetFont($sSchriftart, '', $nTextNormSize);

        WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "All monetary amounts mentioned are in USD.");
        $pdf->nZeilenPos += $nZeile;

        if ($bFinal == false)                                       // Provisional Invoice
        {
            if ($nDurchlauf == 1)                                   // Reeder
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "The above is a PRELIMINARY INVOICE.");
            else                                                    // Pmsc
                WritePdf($pdf, $nSpalte1,    $pdf->nZeilenPos, "The above is a PRELIMINARY CREDIT NOTE.");
        }

        $pdf->nZeilenPos += $nZeile * 2;


//---
//- Bankdaten
//---
        if ($nDurchlauf == 1)                                       // Reeder
        {
            $sBankdetails1 =  $aContractDetails[$nDefIdx]['MrqBankname']." ". chr(149) ." ";
            $sBankdetails1 .= "No: ".$aContractDetails[$nDefIdx]['MrqAccount']." ". chr(149) ." ";
            $sBankdetails1 .= "Code: ".$aContractDetails[$nDefIdx]['MrqBankcode'];
            $sBankdetails2 = "SWIFT: ".$aContractDetails[$nDefIdx]['MrqSwift']." ". chr(149) ." ";
            $sBankdetails2 .= "IBAN: ".$aContractDetails[$nDefIdx]['MrqIban'];

            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "Please remit the last mentioned amount on behalf of");
            $pdf->nZeilenPos += $nZeile;
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $aContractDetails[$nDefIdx]['PmscName'].", ".$aContractDetails[$nDefIdx]['PmscTown']);
            $pdf->nZeilenPos += $nZeile;
            $pdf->SetFont($sSchriftart, '', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "to following account of MRQ: ");
            $pdf->nZeilenPos += $nZeile;
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails1);
            $pdf->nZeilenPos += $nZeile;
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails2);
        }
        else                                                        // PMSC
        {
            $sBankdetails1 =  $aContractDetails[$nDefIdx]['PmscBankName']." ". chr(149) ." ";
            $sBankdetails1 .= "No: ".$aContractDetails[$nDefIdx]['PmscBankAccount']." ". chr(149) ." ";
            $sBankdetails1 .= "Code: ".$aContractDetails[$nDefIdx]['PmscBankCode'];
            $sBankdetails2 = "SWIFT: ".$aContractDetails[$nDefIdx]['PmscSwift']." ". chr(149) ." ";
            $sBankdetails2 .= "IBAN: ".$aContractDetails[$nDefIdx]['PmscIban'];

            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, "We remit the last mentioned amount to following account:");
            $pdf->nZeilenPos += $nZeile;
            $pdf->SetFont($sSchriftart, 'B', $nTextNormSize);
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails1);
            $pdf->nZeilenPos += $nZeile;
            WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, $sBankdetails2);
        }

        $pdf->nZeilenPos += $nZeile;
    } // for

    return $aInvoiceAmount;
} // xCreateInvoicePdf()


//---------------------------------------------------------------------------
//- Name        :   GetContractPdfData                                      -
//- Descript    :   Alle Contractdetails eines Contracts aus DB lesen       -
//- Args        :   (int)    $nCoId     - Contract DB ID                    -
//- Ret-Values  :   (array)  $aDbData       - Datenbank Array               -
//- created     :   23.04.2013 - B. Fischer                                 -
//- change      :   16.07.2013 - B. Fischer                                 -
//-                  3.09.2013 - B. Fischer                                 -
//-                     - MRQ Bankdaten aus Reeder Details ziehen           -
//-                  8.11.2013 - B. Fischer                                 -
//-                     - ShipOwner Bankdaten mit aus DB lesen              -
//-                 27.03.2014 - B. Fischer                                 -
//-                     - PmscTelNr, PmscEmail + PmscContact zugefuegt      -
//-                 30.07.2014 - B. Fischer                                 -
//-                     - PmscVat eingebunden                               -
//-                 13.11.2014 - B. Fischer                                 -
//-                     - Schiffadressen + Bankdaten mit aus DB lesen       -
//-                  2.12.2014 - B. Fischer                                 -
//-                     - SoPartPayment zugefuegt                           -
//-                 16.12.2016 - B. Fischer                                 -
//-                     - lc2.Recipient zugefuegt                           -
//-                 28.02.2018 - B. Fischer                                 -
//-                     - IntRefNo zugefuegt                                -
//---------------------------------------------------------------------------

function GetContractPdfData($nCoId)
{
    $sSql = "   SELECT      c.ID                                            AS  ID
                            , c.ContractID                                  AS  ContractID
                            , c.CompanyID                                   AS  CompanyID
                            , c.VesselName                                  AS  VesselName
                            , lv.IMO                                        AS  IMO
                            , c.ActInformation                              AS  AddInfos
                            , c.ActSpeed                                    AS  AddSpeed
                            , c.ActFreeboard                                AS  AddFreeboard
                            , c.ConcludeWithPricingID                       AS  PricingID
                            , c.IntRefNo                                    AS  IntRefNo

                            , lc.Name                                       AS  SoName
                            , lc.Town                                       AS  SoTown
                            , lc.ZipCode                                    AS  SoZip
                            , lc.Street                                     AS  SoStreet
                            , lc.HouseNo                                    AS  SoHouseNo
                            , lc.Country                                    AS  SoCountry
                            , c.fk_pmsc                                     AS  PmscID

                            , lc2.Name                                      AS  PmscName
                            , lc2.Town                                      AS  PmscTown
                            , lc2.ZipCode                                   AS  PmscZip
                            , lc2.Street                                    AS  PmscStreet
                            , lc2.HouseNo                                   AS  PmscHouseNo
                            , lc2.Country                                   AS  PmscCountry
                            , lc2.TelNr                                     AS  PmscTelNr
                            , lc2.Email                                     AS  PmscEmail
                            , lc2.Contact                                   AS  PmscContact
                            , lc2.Recipient                                 AS  PmscRecipient
                            , lc2.BankName                                  AS  PmscBankName
                            , lc2.BankAddress                               AS  PmscBankAddress
                            , lc2.Account                                   AS  PmscBankAccount
                            , lc2.Bankcode                                  AS  PmscBankCode
                            , lc2.SWIFT                                     AS  PmscSwift
                            , lc2.IBAN                                      AS  PmscIban
                            , lc2.VAT                                       AS  PmscVat
                            , lc2.ShareOfCommission                         AS  DefaultCommission

                            , lc.Bankname                                   AS  SoBankname
                            , lc.Bankaddress                                AS  SoBankaddress
                            , lc.Account                                    AS  SoAccount
                            , lc.Bankcode                                   AS  SoBankcode
                            , lc.SWIFT                                      AS  SoSwift
                            , lc.IBAN                                       AS  SoIban
                            , lc.VAT                                        AS  SoVat
                            , lc.OfPreInvoice                               AS  SoPartPayment
                            , lc.ShareOfCommission                          AS  PartPayment

                            , lc.MrqBankname                                AS  MrqBankname
                            , lc.MrqBankaddress                             AS  MrqBankaddress
                            , lc.MrqAccount                                 AS  MrqAccount
                            , lc.MrqBankcode                                AS  MrqBankcode
                            , lc.MrqSWIFT                                   AS  MrqSwift
                            , lc.MrqIBAN                                    AS  MrqIban

                            , cv.Company                                    AS  ShipCompany
                            , cv.CompanyCO                                  AS  ShipCompanyCO
                            , cv.ZipCode                                    AS  ShipZipCode
                            , cv.Town                                       AS  ShipTown
                            , cv.Street                                     AS  ShipStreet
                            , cv.VatId                                      AS  VesselVatId
                            , cv.Bankname                                   AS  ShipBankname
                            , cv.Bankaddress                                AS  ShipBankaddress
                            , cv.Account                                    AS  ShipAccount
                            , cv.Bankcode                                   AS  ShipBankcode
                            , cv.SWIFT                                      AS  ShipSwift
                            , cv.IBAN                                       AS  ShipIban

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

                FROM        Contracts                                       AS   c
                LEFT JOIN   lov_vessels                                     AS  lv  ON  lv.IMO = c.IMO
                LEFT JOIN   lov_clients                                     AS  lc  ON  lc.ID = c.CompanyID
                LEFT JOIN   lov_clients                                     AS  lc2 ON  lc2.ID = c.fk_pmsc
                LEFT JOIN   client_vessels                                  AS  cv  ON  cv.fk_vessel = lv.ID  AND cv.fk_client = c.CompanyID
                LEFT JOIN   ContractBoardingDropoff                         AS  cbd ON  cbd.ContractRefID = c.ID
                LEFT JOIN   MrqStammdaten                                   AS  ms  ON  ms.ID = 1

                WHERE       c.ID = '". $nCoId ."'
                ORDER BY    c.ID DESC
            ;";
    //ProtocN("InvoiceFunctions: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
    $db         = new db();
    $aDbData    = $db->GetDBAssoc($sSql);
    unset($db);

    return $aDbData;
} // GetContractPdfData()


//---------------------------------------------------------------------------
//- Name        :   GetImageFile                                            -
//- Descript    :   Ermitteln der Kundengrafik anhand der Client ID         -
//- Args        :   (int)  $nClienId        - Client ID                     -
//- Ret-Values  :   (string) $sImageFile    - Name der Grafik Datei         -
//- created     :   27.03.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetImageFile($nClienId)
{
    $sImageFile = "";

    $sSql = "   SELECT      ImageFile
                FROM        lov_clients AS  lc
                WHERE       ID = ". $nClienId ."
            ;";
    //ProtocN("InvoiceFunctions: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
    $db     = new db();
    $aDummy = $db->GetSqlValue($sSql, $sImageFile);
    unset($db);

    $sImageFile = trim($sImageFile);

    return $sImageFile;
} // GetImageFile()


//---------------------------------------------------------------------------
//- Name        :   GetLfdContrNr                                           -
//- Descript    :   Ermittelt aus der Contract ID die Lfd Nr                -
//- Args        :   (string)     $sRefString        - Contract Nr           -
//- Ret-Values  :   (string)     $sLfdNr            - Lfd Nr                -
//- created     :   19.05.2017 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetLfdContrNr($sRefString)
{
    $sLfdNr = "";

    if (($nPos = strrpos((string) $sRefString, '/', 0)) > 0)
        $sLfdNr = substr((string) $sRefString, $nPos);

    return $sLfdNr;
} // GetLfdContrNr()


//---------------------------------------------------------------------------
//- Name        :   GetMyInvoiceData                                        -
//- Descript    :   Alle Invoice Daten eines Contractes aus DB lesen        -
//- Args        :   (int)    $nInvoiceId            - Invoice ID            -
//-                 (int)    $nCoId                 - Contract DB ID        -
//- Ret-Values  :   (array)  $aInvoiceData          - Datenbank Array       -
//- created     :   14.08.2013 - B. Fischer                                 -
//- change      :   27.02.2018 - B. Fischer                                 -
//-                     - BoardingDateTime + DropOffDateTime eingebunden    -
//-                 17.07.2018 - B. Fischer                                 -
//-                     - Storno in Abfrage eingebunden                     -
//  , DATE_FORMAT(DATE_ADD(InvoiceDateSo, INTERVAL 3 WEEK), '%d.%m.%Y') AS  DueDate
//---------------------------------------------------------------------------

function GetMyInvoiceData($nInvoiceId, $nCoId, $bFinal)
{
    if ($nInvoiceId == null)
    {
        return null;
    }
    global $nReminderDays;
    $sTable = $bFinal == true ? "InvoiceFinal" : "InvoiceProvisional";

    $sSql = "   SELECT      *";

    if ($bFinal == true) {
        $sSql .= "              , DATE_FORMAT(BoardingDateTime, '%d.%m.%Y')                                             AS  BoardingDate
                                , DATE_FORMAT(BoardingDateTime, '%H:%i')                                                AS  BoardingTime
                                , DATE_FORMAT(DropOffDateTime, '%d.%m.%Y')                                              AS  DropOffDate
                                , DATE_FORMAT(DropOffDateTime, '%H:%i')                                                 AS  DropOffTime ";
    }

    $sSql .= "              , DATE_FORMAT(InvoiceDateSo, '%d.%m.%Y')                                                AS  InvoiceDateSo
                            , DATE_FORMAT(InvoiceDatePmsc, '%d.%m.%Y')                                              AS  InvoiceDatePmsc
                            , DATE_FORMAT(InvoiceDateMrq, '%d.%m.%Y')                                               AS  InvoiceDateMrq
                            , DATE_FORMAT(DATE_ADD(InvoiceDateSo, INTERVAL ". $nReminderDays ." DAY), '%d.%m.%Y')   AS  DueDate
                FROM        ". $sTable ."
                WHERE       ContractRefId = '". $nCoId ."'
                            AND ID = ". $nInvoiceId ."
                            AND Canceled IS NULL
                    /*      AND Storno = 0 */
            ;";
    //ProtocN("InvoiceFunctions: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
    $db             = new db();
    $aInvoiceData   = $db->GetDBAssoc($sSql);
    unset($db);

    return $aInvoiceData;
} // GetMyInvoiceData()


//---------------------------------------------------------------------------
//- Name        :   GetMyPricingData                                        -
//- Descript    :   Alle Pricing Daten eines Contractes aus DB lesen        -
//- Args        :   (int)    $nPricingId            - Pricing ID            -
//-                 (int)    $nContractRefId        - Contract DB ID        -
//- Ret-Values  :   (array)  $aInvoiceData          - Datenbank Array       -
//- created     :   17.08.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetMyPricingData($nPricingId, $nContractRefId)
{
    $sSql = "   SELECT      *
                FROM        ContractPricing
                WHERE       ContractRefId = '". $nContractRefId ."'
                            AND ID = ". $nPricingId ."
            ;";
    //ProtocN("InvoiceFunctions: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
    $db             = new db();
    $aPricingData   = $db->GetDBAssoc($sSql);
    unset($db);

    return $aPricingData;
} // GetMyPricingData()


//---------------------------------------------------------------------------
//- Name        :   GetProvisionalInvoiceId                                 -
//- Descript    :   Ermitteln der Provisional Invoice ID                    -
//- Args        :   (int)    $nContractRefId            - Contract Ref ID   -
//- Ret-Values  :   (int)    $sProvisionalInvoiceId     - Invoice ID        -
//- created     :   28.10.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetProvisionalInvoiceId($nContractRefId)
{
    $sProvisionalInvoiceId = "";

    $sSql = "   SELECT      ID
                FROM        InvoiceProvisional
                WHERE       ContractRefId = '". $nContractRefId ."'
                            AND Canceled IS NULL
            ;";
    //ProtocN("InvoiceFunctions: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
    $db      = new db();
    $aDummy = $db->GetSqlValue($sSql, $sProvisionalInvoiceId);
    unset($db);

    return $sProvisionalInvoiceId;
} // GetProvisionalInvoiceId()


//---------------------------------------------------------------------------
//- Name        :   GetShareOfCommissions                                   -
//- Descript    :   Ermitteln der Share of commissions                      -
//- Args        :   (int)    $nPmscId               - PMSC ID               -
//-                 (int)    $nSoId                 - Ship Owner ID         -
//-                 (int)    $nContractRefId        - Contract Ref ID       -
//-                 (int)    $nLine                 - Aufruf aus Line       -
//- Ret-Values  :   (int)    $aShareOfCommission    - array mit commission  -
//- created     :   10.12.2013 - B. Fischer                                 -
//- change      :   28.05.2014 - B. Fischer                                 -
//-                     - Kein Single Wert mehr auslesen, sondern ein array -
//-                         mit mehreren Werten. Wird fuer eine ShipOwner   -
//-                         kein Wert erkannt, wird nach Default gesucht    -
//-                 10.09.2019 - B. Fischer                                 -
//-                     - $nContractRefId zugefuegt                         -
//-                     - $nLine fuer Debug zugefuegt                       -
//---------------------------------------------------------------------------

function GetShareOfCommissions($nPmscId, $nSoId, $nContractRefId, $nLine)
{
    $nReg = GetOceanRegionByContractId($nContractRefId);
    $sWhereAdd = $nReg == WESTAFRICA ? " AND Westafrica = 1 " : ($nReg == INDIANOCEAN ? " AND IndianOcean = 1 " : "");

    $sSql = "   SELECT      ShareOfCommission
                            , CommissionTeam
                            , CommissionMobili
                            , CommissionDemobili
                            , CommissionOther
                            , CommissionFinalAlter
                            , CommissionMinimum
                            , MinimumIsFixed
                FROM        PmscShareOfCommission
                WHERE       PmscID = ". $nPmscId ."
                            AND SoID = ". $nSoId ."
                            AND Aktiv = 1
                            ". $sWhereAdd ."
            ;";
    //ProtocN("InvoiceFunctions -1-: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
    $db                 = new db();
    $aShareOfCommission = $db->GetDBAssoc($sSql);
    unset($db);

    if ((is_countable($aShareOfCommission) ? count($aShareOfCommission) : 0) == 0)
    {
        $sSql = "   SELECT      ShareOfCommission
                                , CommissionTeam
                                , CommissionMobili
                                , CommissionDemobili
                                , CommissionOther
                                , CommissionFinalAlter
                                , CommissionMinimum
                                , MinimumIsFixed
                    FROM        PmscShareOfCommission
                    WHERE       PmscID = ". $nPmscId ."
                                AND SoID = 0
                                AND Aktiv = 1
                                ". $sWhereAdd ."
                ;";
        //ProtocN("InvoiceFunctions -2-: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
        $db                 = new db();
        $aShareOfCommission = $db->GetDBAssoc($sSql);
        unset($db);
    }

    return $aShareOfCommission;
} // GetShareOfCommissions()


//---------------------------------------------------------------------------
//- Name        :   GetPriceListDetails                                     -
//- Descript    :   Proposal Details fuer Priceliste aus DB lesen           -
//- Args        :   (int)    $nContractRefId    - Contract Referenz ID      -
//- Ret-Values  :   (array)  $aPriceListDetails - Pricelist Daten           -
//- created     :   15.05.2018 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetPriceListDetails($nContractRefId)
{
    $sSql = "   SELECT      c.ContractID                    AS  ContrRefId
                            , cp.ID                         AS  PriceID
                            , cp.GrandTotal                 AS  GrandTotal
                            , c.fk_pmsc                     AS  PmscID
                            , lc.Name                       AS  PmscName
                            , cp.SecTeamPriceUp2Days        AS  Days
                            , cp.SecTeamMembersUsd24        AS  AddTeam
                            , cp.SecTeamStandByMemberUsd24  AS  AddStandBy
                FROM        ContractPricing                 AS  cp
                LEFT JOIN   Contracts                       AS  c   ON  c.ID    = cp.ContractRefID
                LEFT JOIN   lov_clients                     AS  lc  ON  lc.ID   = c.fk_pmsc
                WHERE       ContractRefID = ". $nContractRefId ."
                ORDER BY    cp.ID
        ;";
    //ProtocN("InvoiceFunctions: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
    $db                 = new db();                                 // Neues DB Object
    $aPriceListDetails  = $db->GetDBAssoc($sSql);                   // Query
    unset($db);                                                     // DB Object zerstoeren
    return $aPriceListDetails;                                      // Zurueck mit Daten
} // GetPriceListDetails()


//---------------------------------------------------------------------------
//- Name        :   PrintPriceListe                                         -
//- Descript    :   Liste aller Proposals erstellen                         -
//- Args        :   (int)    $nContractRefId    - Contract Referenz ID      -
//-                 (int)    $nSCNo             - Same Contract No          -
//- Ret-Values  :   keine (void)                                            -
//- created     :   15.05.2018 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function PrintPriceListe($nContractRefId, $nSCNo)
{
    global $nPostCurrency;                                          // Nachkommastellen

    $nZeile             =   4;
    $nDefLSpPos         =  20;                                      // Default Spaltenposition Rand Links
    $nDefRSpPos         = 174;                                      // Default Spaltenposition Rand Rechts
    $nLineFooter        = 271;                                      // Footer Startzeile
    $nTextFooter        =   7;                                      // Footer Schriftgroesse
    $nTextLabelSize     =  12;                                      // Label Schriftgroesse
    $nTextNormSize      =  10;                                      // Normale Schriftgroesse
    $nTextSmall         =   6;                                      // Small Schriftgroesse
    $sSchriftart        = "Arial";                                  // Schriftart
    $sDestFile          = "Documents/tmp/ABC.pdf";
    $pdf                = new PDF();                                // neues PDF Object


//---
//- Daten aus DB
//---
    $aContrIds = GetContractIdsBySCNo($nSCNo);                      // Contract IDs aus DB holen


//---
//- PDF Seitenanfang
//---
    $pdf->SetAutoPageBreak(true, 20);                               // Page Break setzen
    $pdf->AddPage();                                                // Neue Seite
    $pdf->nZeilenPos        = 30;                                   // Y Pos
    $pdf->nDefLSpPos        = $nDefLSpPos;                          // Linke Def Pos merken
    $pdf->nLineFooter       = $nLineFooter;                         // Startzeile fuer footer
    $pdf->nFontSizeFooter   = $nTextFooter;                         // Footer Fond Size merken
    $pdf->sSchriftart       = $sSchriftart;                         // Schriftart merken


//---
//- Headline
//---
    $nSpalte1  = $nDefLSpPos;                                       // Pos Spalte 1 - Name
    $nSpalte2  = $nDefLSpPos +  51;                                 // Pos Spalte 2 - Proposal
    $nSpalte3  = $nDefLSpPos +  72;                                 // Pos Spalte 3 - Price
    $nSpalte3r = $nDefLSpPos +  37;                                 // Pos Spalte 3 - Price - rechts
    $nSpalte4  = $nDefLSpPos +  96;                                 // Pos Spalte 4 - Number of Days
    $nSpalte4r = $nDefLSpPos +  47;                                 // Pos Spalte 4 - Number of Days    - rechts
    $nSpalte5  = $nDefLSpPos + 123;                                 // Pos Spalte 5 - Add Day Team
    $nSpalte5r = $nDefLSpPos +  62;                                 // Pos Spalte 5 - Add Day Team - rechts
    $nSpalte6  = $nDefLSpPos + 147;                                 // Pos Spalte 6 - Add Day Team
    $nSpalte6r = $nDefLSpPos +  76;                                 // Pos Spalte 7 - Add Day Team - rechts
    $nDatelinePos = 15;                                             // Datumszeile
    $nHeadlinePos = 30;                                             // Headline


    $pdf->SetFont($sSchriftart, '', $nTextNormSize);                // Schriftart einstellen
    WritePdf($pdf, 160, $nDatelinePos, "Bremen, ".date('d.m.Y'));   // Datum anzeigen
    $pdf->SetFillColor(91, 160, 213);                               // Headline farbig hinterlegen
    $pdf->Rect($nDefLSpPos, 27, $nDefRSpPos, 9, 'F');               // Rechteck ausmalen
    $pdf->SetTextColor(255, 255, 255);                              // Textfarbe einstellen

    WritePdf($pdf, $nSpalte1,           $nHeadlinePos, mb_convert_encoding("PMSC", 'ISO-8859-1'));
    WritePdf($pdf, $nSpalte2,           $nHeadlinePos, mb_convert_encoding("Proposals", 'ISO-8859-1'));
    WritePdf($pdf, $nSpalte3,           $nHeadlinePos, mb_convert_encoding("Price (USD)", 'ISO-8859-1'));
    WritePdf($pdf, $nSpalte4,           $nHeadlinePos, mb_convert_encoding("Number of days", 'ISO-8859-1'));
    WritePdf($pdf, ($nSpalte5 + 15),    $pdf->nZeilenPos, mb_convert_encoding("Additional days", 'ISO-8859-1'));
    $pdf->nZeilenPos += ($nZeile - 1);
    WritePdf($pdf, $nSpalte5,   $pdf->nZeilenPos, mb_convert_encoding("Team (USD)", 'ISO-8859-1'));
    WritePdf($pdf, $nSpalte6,   $pdf->nZeilenPos, mb_convert_encoding("Standby (USD)", 'ISO-8859-1'));
    $pdf->nZeilenPos += 6;

    $pdf->SetTextColor(0, 0, 0);                                    // Textfarbe einstellen


//---
//- Proposal Daten
//---
    foreach ($aContrIds AS $aContrIdsEntry)
    {
        $aPriceListDetails = GetPriceListDetails($aContrIdsEntry['ID']);

        foreach ($aPriceListDetails AS $nPriceListKey => $aPriceListDetailsEntry)
        {
            if ($nPriceListKey == 1)
            {

                $aCompanyName = MakeMaxStringLen($aPriceListDetailsEntry['PmscName'], 26, " ", true, true); // Lange Zeile auftrennen
                WritePdf($pdf, $nSpalte1,   $pdf->nZeilenPos, mb_convert_encoding($aCompanyName[0], 'ISO-8859-1'));

                if (trim($aCompanyName[1]) != "")                                                                       // Rest der Zeile vorhanden?
                {
                    $pdf->nZeilenPos += $nZeile;                                                                            // Zeilenvorschub
                    WritePdf($pdf, $nDefLSpPos, $pdf->nZeilenPos, mb_convert_encoding(trim($aCompanyName[1]), 'ISO-8859-1'));                 // Rest der Zeile ausgeben
                }
            }

            WritePdf($pdf, $nSpalte2,   $pdf->nZeilenPos, mb_convert_encoding("Proposal ", 'ISO-8859-1').$nPriceListKey);
            WritePdf($pdf, $nSpalte3r,  $pdf->nZeilenPos, number_format($aPriceListDetailsEntry['GrandTotal'], $nPostCurrency, ',', '.'), "R");
            WritePdf($pdf, $nSpalte4r,  $pdf->nZeilenPos, number_format($aPriceListDetailsEntry['Days'], $nPostCurrency, ',', '.'), "R");
            WritePdf($pdf, $nSpalte5r,  $pdf->nZeilenPos, number_format($aPriceListDetailsEntry['AddTeam'], $nPostCurrency, ',', '.'), "R");
            WritePdf($pdf, $nSpalte6r,  $pdf->nZeilenPos, number_format($aPriceListDetailsEntry['AddStandBy'], $nPostCurrency, ',', '.'), "R");
            $pdf->nZeilenPos += $nZeile;
        } // foreach

        $pdf->nZeilenPos += 2;
    } // foreach

    $pdf->Output($sDestFile, "I");                                  // PDF File anzeigen
} // PrintPriceListe()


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
//---------------------------------------------------------------------------

function zeigePdf($pdf, $sMailEmpfaenger = "", $nCoId = 0)
{
    if ($sMailEmpfaenger != "")                                     // Wenn Mailempfaenger dann als Mail
    {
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
                protoc("InvoiceFunctions - ErrInfo=Time Out erreicht", "", "Err.log");
                exit;
            }
            usleep(100);                                            //100 Mikrosekunden warten
        } // while


//---
//- PDF File als Anhang mit Mail versenden
//---
        ProtocN("InvoiceFunctions: sMailEmpfaenger", $sMailEmpfaenger, false, __FUNCTION__, __LINE__, "test.log");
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
    else                                                            // PDF Datei anzeigen - Preview
    {
        header("Content-Transfer-Encoding", "binary");
        header("Content-Type: application/pdf");
        header("Pragma: public");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");

        $pdf->Output();
    }
} // zeigePdf()


?>
