<?php
//---------------------------------------------------------------------------
//- Name	:	cl_PrintDivPdf.php											-
//- Descript:	Invoice Pdf Klasse											-
//- created	:	29.10.2013 - B. Fischer										-
//- change	:	 8.11.2013 - B. Fischer										-
//-					- Je nach Prog., unterschiedliche Header/Footer			-
//-					- getProgName()						zugefuegt			-
//-					- setProgName()						zugefuegt			-
//-				12.11.2013 - B. Fischer										-
//-					- class concat_pdf()			 	zugefuegt			-
//-				18.03.2014 - B. Fischer										-
//-					- getContractId()					zugefuegt			-
//-					- setContractId()					zugefuegt			-
//---------------------------------------------------------------------------

class PDF extends FPDI
{
	public  $sSchriftart	= "Times";
	private int|float $nZPos			= 3;
	private $nWithWatermark	= 0;
	private $sProgName		= "";
	public  $nZeile			= 5;
	public  $nZeilenPos		= 10;
	public	$sContractId	= "";
	public	$nDefLSpPos		= 0;
	public	$nLineFooter	= 0;
	public	$nFontSizeFooter = 0;

	function Header()
	{
		$this->AliasNbPages('{nb}');
		$this->nZPos = $this->nZeile * 3;

		if ($this->getProgName() == 'PcaspIndividualWaiver')
		{
			$this->SetFont('Times', '', 12);						// Schriftart festlegen
			$this->SetXY(20, 10);									// Position festlegen
			$this->Cell(0, 0, $this->sContractId, 0, 0, 'R');
			$this->SetXY(20, 18);									// Position festlegen
			$this->nZeilenPos = 18;									// Y Pos
			$this->nZPos = 15;
		}

		if ($this->getProgName() == 'MrqReport')
		{
			$this->SetXY($this->nDefLSpPos, 10);					// Position festlegen
			$this->SetFont($this->sSchriftart, 'B', 12);			// Labelschrift
			$this->Cell(0, 0, "MRQ Report - ".date('d.m.Y - H:i:s'), 0, 0, 'L');
			$this->nZeilenPos = 22;									// Y Pos
			$this->SetXY($this->nDefLSpPos, $this->nZeilenPos);		// Position festlegen
		}
	} // Header()


	function Footer()
	{
		if ($this->sProgName == 'EmptyTimeSheet')					// Header fuer EmptyTimeSheet
		{
			$this->SetY(-15);										// 1,5 cm ueber dem unteren Seitenrand positionieren
			$this->SetFont('Arial', 'I', 8);						// Schriftart Arial, kursiv in Groesse 8 definieren
			$this->Cell(0, 10, 'Page       /', 0, 0, 'C');			// Ausgabe des Fusszeilentext
		}
		elseif ($this->sProgName == 'TimeSheet')					// Header fuer TimeSheet
		{
			$this->SetY(-15);													// 1,5 cm ueber dem unteren Seitenrand positionieren
			$this->SetFont('Arial', 'I', 8);									// Schriftart Arial, kursiv in Groesse 8 definieren
			$this->Cell(0, 10, 'Page '.$this->PageNo().'/{nb}', 0, 0, 'C');		// Ausgabe des Fusszeilentext
		}
		elseif ($this->sProgName == 'MrqReport')					// Header fuer TimeSheet
		{
			$this->SetY(-15);													// 1,5 cm ueber dem unteren Seitenrand positionieren
			$this->SetFont('Arial', 'I', 8);									// Schriftart Arial, kursiv in Groesse 8 definieren
			$this->Cell(0, 10, 'Page '.$this->PageNo().'/{nb}', 0, 0, 'C');		// Ausgabe des Fusszeilentext
		}
		else														// Default Header
		{
			$this->SetY(-15);										// 1,5 cm ueber dem unteren Seitenrand positionieren
		}
    } // Footer() 

	public function getContractId()
	{
		return $this->sContractId;
	} // getContractId()


	public function setContractId($sValue)
	{
		$this->sContractId = $sValue;
	} // setContractId()


	public function getProgName() 
	{
		return $this->sProgName;
	} // getProgName()


	public function setProgName($sValue)
	{
		$this->sProgName = $sValue;
	} // setProgName()


	public function getWithWatermark() 
	{
		return $this->nWithWatermark;
	} // getWithWatermark()


	public function setWithWatermark($nValue)
	{
		$this->nWithWatermark = $nValue;
	} // setWithWatermark()

} // class PDF


class concat_pdf extends FPDI 
{
	public $files = [];
 
	function setFiles($files) 
	{
		$this->files = $files;
	}
 
	function concat($sTyp) 
	{
		$j = 0;														// Filezaehler auf 0
		foreach($this->files AS $file) 
		{
			$j++;													// Filezaehler erhoehen
			$pagecount = $this->setSourceFile($file);

			for ($i = 1; $i <= $pagecount; $i++)					// Alle Files 
			{
				$tplidx = $this->ImportPage($i);					// Importieren

				if ($sTyp == "invoice")								// nur bei Invoice
				{
					if ($j == 1)									// erstes File
						$this->AddPage('P');						//	Portrait
					else											// alle anderen
						$this->AddPage('L');						//	Landscape
                }
                else
    	           	$this->AddPage('P');							//	Portrait

				$this->useTemplate($tplidx);
			}
		}
	}
}


?>