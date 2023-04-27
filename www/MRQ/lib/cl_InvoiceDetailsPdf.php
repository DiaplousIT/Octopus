<?php
//---------------------------------------------------------------------------
//- Name    :   cl_InvoiceDetailsPdf.php                                    -
//- Descript:   Invoice Pdf Klasse                                          -
//- created :   14.08.2013 - B. Fischer                                     -
//- change  :   27.03.2014 - B. Fischer                                     -
//-                 - getLogoImage()                        zugefuegt       -
//-                 - setLogoImage()                        zugefuegt       -
//-                 - Header() geaendert - Logo Anzeige eingebunden         -
//-              3.06.2014 - B. Fischer                                     -
//-                 - Footer()                              geaendert       -
//-                 - MrqFooter()                           zugefuegt       -
//-             19.07.2018 - B. Fischer                                     -
//-                 - StornoFooter()                        zugefuegt       -
//-             17.09.2018 - B. Fischer                                     -
//-                 - StornoFooter()                        geaendert       -
//-                     Unterscheidung So / PMSC, MRQ Footer                -
//-             21.09.2018 - B. Fischer                                     -
//-                 - MRQ Bankdaten im Footer geaendert                     -
//---------------------------------------------------------------------------

class PDF extends FPDI
{
    public  $sSchriftart    = "Times";
    private int $nZeile         = 5;
    private int|float $nZPos          = 3;
    private $nWithWatermark = 0;
    public  $nZeilenPos     = 30;
    public  $sLogo          = "";
    public  $sInvoiceId     = "";

    public  $sType          = "";
    public  $sAbsType       = "";                                   // Absender Type merken
    public  $nDefLSpPos     = 0;
    public  $nLineFooter    = 0;
    public  $nFontSizeFooter = 0;
    public  $nWithBankData   = 0;
    public  $aContractDetails = [];


    function Header()
    {
        $this->AliasNbPages('{nb}');
        $this->nZPos = $this->nZeile * 3;

        if ($this->sType == 'REMINDER')
            $this->Image($this->sLogo, 136, 8, 60);
        elseif ($this->sLogo != '')
            $this->Image($this->sLogo, 155, 8, 40);

        if ($this->getWithWatermark() == 1)
        {
            $this->Image("images/draft.png", 15, 35, 170, 170, '');     //75, 125, 200, 200, '');
        }

        $this->Ln(20);
        $this->nZPos = 15;
        $this->nZeilenPos = 30;
    } // Header()


    function Footer()
    {
        if ($this->sType == 'MRQ')
            $this->MrqFooter($this->nDefLSpPos, $this->nLineFooter, $this->sSchriftart, $this->nFontSizeFooter, $this->nWithBankData);
        if ($this->sType == 'PMSC')
            $this->PmscFooter($this->nDefLSpPos, $this->nLineFooter, $this->sSchriftart, $this->nFontSizeFooter, $this->aContractDetails);
        if ($this->sType == 'STORNO')
            $this->StornoFooter($this->nDefLSpPos, $this->nLineFooter, $this->sSchriftart, $this->nFontSizeFooter, $this->aContractDetails, $this->sAbsType);
    } // Footer()

    public function getLogoImage()
    {
        return $this->sLogo;
    } // getLogoImage()


    public function setLogoImage($nValue)
    {
        if ($nValue != "")
            $this->sLogo = $nValue;
    } // setLogoImage()


    public function getWithWatermark()
    {
        return $this->nWithWatermark;
    } // getWithWatermark()


    public function setWithWatermark($nValue)
    {
        $this->nWithWatermark = $nValue;
    } // setWithWatermark()


    public function MrqFooter($nDefLSpPos, $nLineFooter, $sSchriftart, $nFontSizeFooter, $nWithBankData)
    {
        $this->SetY(-21);
        $nZeile = $this->GetY();
        $this->SetFont($sSchriftart, '', $nFontSizeFooter);
        $this->SetXY($nDefLSpPos - 3, $nZeile);
        $this->Write(0,  "Managing Directors: Dr. Konstantinos Tsetsos ". chr(149) ." Phone: +49 (0) 151 113 484 77");
        $nZeile += 3;
        $this->SetXY($nDefLSpPos - 3, $nZeile);
        if ($nWithBankData == 1)
        {
            $this->Write(0,  "Mail: contact@mrquality.de");
            $nZeile += 3;
            $this->SetXY($nDefLSpPos - 3, $nZeile);
            $this->Write(0,  "Ostfriesische Volksbank eG, Germany ". chr(149) ." IBAN: DE31285900750033496031". chr(149) ." SWIFT/BIC: GENODEF1LER ". chr(149) ." Amtsgericht Bremen ". chr(149) ." VAT-ID: DE348336825");
            $nZeile += 3;
        }
        else
        {
            $this->Write(0,  "Mail: contact@mrquality.de ". chr(149) ." Amtsgericht Bremen ". chr(149) ." VAT-ID: DE348336825");
        }
    } // MrqFooter()


    public function PmscFooter($nDefLSpPos, $nLineFooter, $sSchriftart, $nFontSizeFooter, $aContractDetails)
    {
        $nDefIdx = 1;

        $this->SetY(-19);
        $nZeile = $this->GetY();
        $this->SetFont($sSchriftart, '', $nFontSizeFooter);
        $this->SetXY($nDefLSpPos, $nZeile);

        $sAddrZeile = $aContractDetails[$nDefIdx]['PmscName']." ".chr(149)." ".$aContractDetails[$nDefIdx]['PmscStreet']." ".$aContractDetails[$nDefIdx]['PmscHouseNo']." ".chr(149)." ".$aContractDetails[$nDefIdx]['PmscZip']." ".$aContractDetails[$nDefIdx]['PmscTown'];
        $sContactZeile = " ".chr(149)." Phone: ".$aContractDetails[$nDefIdx]['PmscTelNr']." ".chr(149)." Email: ".$aContractDetails[$nDefIdx]['PmscEmail']." ".chr(149)." Contact: ".$aContractDetails[$nDefIdx]['PmscContact']." ".chr(149)." VAT: ".$aContractDetails[$nDefIdx]['PmscVat'];

        $this->SetXY($nDefLSpPos, $nZeile);
        $this->MultiCell(0, 3, $sAddrZeile.$sContactZeile, 0, 'L', 0);
    } // PmscFooter()

    public function StornoFooter($nDefLSpPos, $nLineFooter, $sSchriftart, $nFontSizeFooter, $aContractDetails, $sAbsType)
    {
        $nDefIdx = 1;

        if ($sAbsType == 'So')
        {
            $this->SetY(-19);
            $nZeile = $this->GetY();
            $this->SetFont($sSchriftart, '', $nFontSizeFooter);
            $this->SetXY($nDefLSpPos, $nZeile);

            $sAddrZeile = $aContractDetails[$nDefIdx]['PmscName']." ".chr(149)." ".$aContractDetails[$nDefIdx]['PmscStreet']." ".$aContractDetails[$nDefIdx]['PmscHouseNo']." ".chr(149)." ".$aContractDetails[$nDefIdx]['PmscZip']." ".$aContractDetails[$nDefIdx]['PmscTown'];
            $sContactZeile = " ".chr(149)." Phone: ".$aContractDetails[$nDefIdx]['PmscTelNr']." ".chr(149)." Email: ".$aContractDetails[$nDefIdx]['PmscEmail']." ".chr(149)." Contact: ".$aContractDetails[$nDefIdx]['PmscContact']." ".chr(149)." VAT: ".$aContractDetails[$nDefIdx]['PmscVat'];

            $this->SetXY($nDefLSpPos, $nZeile);
            $this->MultiCell(0, 3, $sAddrZeile.$sContactZeile, 0, 'L', 0);
        }
        else
        {
            $this->SetY(-25);
            $nZeile = $this->GetY();
            $this->SetFont($sSchriftart, '', $nFontSizeFooter);
            $this->SetXY($nDefLSpPos, $nZeile);
            $nSpalte1 = $nDefLSpPos + 60;
            $nSpalte2 = $nDefLSpPos + 120;
            $nBl1Zeile = $nBl2Zeile = $nBl3Zeile = $nZeile;

//---
//- Footer Block 1
//---
            WritePdf($this, $nDefLSpPos,  $nBl1Zeile, mb_convert_encoding("MRQ Octopus UG", 'ISO-8859-1'));
            $nBl1Zeile += 3;
            WritePdf($this, $nDefLSpPos,  $nBl1Zeile, "Marcusallee 16 ".chr(149)." 28359 Bremen");
            $nBl1Zeile += 3;
            WritePdf($this, $nDefLSpPos,  $nBl1Zeile, "Tel. +49 (0)151 571 674 51");
            //~ $nBl1Zeile += 3;
            //~ WritePdf($this, $nDefLSpPos,  $nBl1Zeile, "Fax. +49 (0)421 989607-4140");
            $nBl1Zeile += 3;
            WritePdf($this, $nDefLSpPos,  $nBl1Zeile, "contact@mrquality.de ".chr(149)." www.mrquality.de");


//---
//- Footer Block 2
//---
            WritePdf($this, $nSpalte1,  $nBl2Zeile, "Registry court: Amtsgericht Bremen ".chr(149)." HRB 37073");
            $nBl2Zeile += 3;
            $nBl2Zeile += 3;
            WritePdf($this, $nSpalte1,  $nBl2Zeile, "VAT-ID: DE348336825");
            $nBl2Zeile += 3;
            $nBl2Zeile += 3;
            WritePdf($this, $nSpalte1,  $nBl2Zeile, "Managing director:");
            $nBl2Zeile += 3;
            WritePdf($this, $nSpalte1,  $nBl2Zeile, "Dr. Konstantinos Tsetsos");


//---
//- Footer Block 3
//---
            WritePdf($this, $nSpalte2,  $nBl3Zeile, "Ostfriesische Volksbank eG, Germany");
            $nBl3Zeile += 3;
            WritePdf($this, $nSpalte2,  $nBl3Zeile, "Konto-Nr.: 0033496031 ".chr(149)." BLZ 285 900 75");
            $nBl3Zeile += 3;
            WritePdf($this, $nSpalte2,  $nBl3Zeile, "IBAN: DE31285900750033496031");
            $nBl3Zeile += 3;
            WritePdf($this, $nSpalte2,  $nBl3Zeile, "BIC: GENODEF1LER");
        }
    } // PmscFooter()

} // class PDF

?>
