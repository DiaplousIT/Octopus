<?php
//---------------------------------------------------------------------------
//- Name	:	cl_ContractDetailsPdf.php									-
//- Descript:	Contract Details Pdf Klasse									-
//- created	:	25.04.2013 - B. Fischer										-
//- change	:	16.07.2013 - B. Fischer										-
//-					- class PDF_CP fuer CreateContractPrintPdf 	zugefuegt	-
//-				17.07.2013 - B. Fischer										-
//-					- class PDF_CP geaendert								-
//-						Methoden getWithWatermark() + setWithWatermark()	-
//-						+ private $nWithWatermark zugefuegt					-
//-				14.03.2014 - B. Fischer										-
//-					- class cp_concat_pdf zugefuegt							-
//-					- Zeilenummeriung aus Footer rausgenommen				-
//-				31.03.2014 - B. Fischer										-
//-					- getProgName() +  setProgName() zugefuegt				-
//-					- getContractId() + setContractId() zugefuegt			-
//-					- Contract ID im Header ausgeben						-
//---------------------------------------------------------------------------

class PDF extends FPDI												// CreateContractDetailsPdf
{
	private string $sSchriftart	= "Times";
	private int $nZeile			= 5;
	private int|float $nZeilenPos		= 3;
	public	$sContractId	= "";

	function Header()
	{
		$this->AliasNbPages('{nb}');
		$this->nZeilenPos = $this->nZeile * 3;

		$sImageFile = GetKndImage($_SESSION['UID']);
		$this->Image("images/companies/". $sImageFile ."", 125, 2, 40);	//63, 3, 80);

		$this->Ln(20);	
		$this->nZeilenPos = 15;
	} // Header()


	function Footer()
    {
        // 1,5 cm ueber dem unteren Seitenrand positionieren
        $this->SetY(-15);
        // Schriftart Arial, kursiv in Groesse 8 definieren
        $this->SetFont('Arial', 'I', 8);
        // Ausgabe des Fusszeilentext
        $this->Cell(0, 10, 'Page '.$this->PageNo().'/{nb}', 0, 0, 'C');
    } // Footer()
} // class PDF


class PDF_CP extends FPDI											// CreateContractPrintPdf
{
	private string $sSchriftart	= "Times";
	private int $nZeile			= 5;
	private int|float $nZeilenPos		= 3;
	private $nWithWatermark	= 0;
	private $sProgName		= "";
	public	$sContractId	= "";

	function Header()
	{
		$this->AliasNbPages('{nb}');
		$this->nZeilenPos = $this->nZeile * 3;

		$this->Image("images/companies/mrq.jpg", 19, 8, 40);

		if ($this->getProgName() == 'CreateContractPrintPdf')
		{
			$this->SetFont('Times', '', 12);						// Schriftart festlegen
			$this->SetXY(20, 10);									// Position festlegen
			$this->Cell(0, 0, $this->sContractId, 0, 0, 'R');
		}

		if ($this->getWithWatermark() == 1)
		{
			$this->Image("images/draft.png", 15, 35, 170, 170, '');	//75, 125, 200, 200, '');
		}

		$this->Ln(20);	
		$this->nZeilenPos = 15;
	} // Header()


	function Footer()
	{
		$this->SetY(-15);											// 1,5 cm ueber dem unteren Seitenrand positionieren
		$this->SetFont('Arial', 'I', 8);							// Schriftart Arial, kursiv in Groesse 8 definieren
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
	} // getKndNr()


	public function setWithWatermark($nValue)
	{
		$this->nWithWatermark = $nValue;
	} // setKndNr()

} // class PDF_CP

class cp_concat_pdf extends FPDI 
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