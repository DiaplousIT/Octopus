<?php

//---------------------------------------------------------------------------
//- Name	:	PdfFunction.php												-
//- Descript:	Div. Funktionen, Tools, Lib.... fuer PDF					-
//- created	:	14.08.2013 - B. Fischer										-
//- change	: 	12.02.2014 - B. Fischer										-
//-					- protocPdf()					geaendert				-
//-					- DebugArrayPdf()				geaendert				-
//-				14.03.2014 - B. Fischer										-
//-					- ZeichneLinie()				zugefuegt				-
//-					- ZeichneDoppelteLinie()		zugefuegt				-
//-				02.10.2014 - B. Fischer										-
//-					- ConvertJpg2Pdf()				zugefuegt				-
//-				 8.10.2015 - B. Fischer										-
//-					- ZeichneLinieHorizontal()					zugefuegt	-
//-					- ZeichneLinieVertical()					zugefuegt	-
//-					- ZeichneDoppelteLinieHorizontal()			zugefuegt	-
//-				19.07.2018 - B. Fischer										-
//-					- ZeichneBox()								zugefuegt	-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
DebugArrayPdf();
DeleteHtmlBR();
protocPdf();
WritePdf();
ZeichneBlock();
ZeichneBox();
ZeichneCheckBox();
ZeichneLinie();
ZeichneDoppelteLinie();
ZeichneLinieHorizontal();
ZeichneLinieVertical();
ZeichneDoppelteLinieHorizontal();
*/



//---
//- PDF LIB Funktionen ----------------------------------------
//--- 



//---------------------------------------------------------------------------
//-	Name		:	ConvertJpg2Pdf											-
//-	Descript	:	Convertieren einer JPG / JPEG Datei -> PDF				-
//-																			-
//-	Beispiel	:	$sConvFile = ConvertJpg2Pdf($pdf, $sPathFileName, $sPath, $sFile) -
//-																			-
//- Args		:	(Pointer)	$pdf			- Zeigt auf PDF Klasse		-
//-					(string)	$sPathFileName	- Filename inkl. Pfad		-
//-					(string)	$sPath			- Speicher Pfad				-
//-					(string)	$sFile			- Original File Name		-
//-	Ret-Values	:	(string) 	$sConvertedFile	- PDF File mit Pfad			-
//- created		:	02.10.2014 - B. Fischer									-
//-	Changes		:															-
//---------------------------------------------------------------------------

function ConvertJpg2Pdf($pdf, $sAddFileName, $sPathName, $sOrigFileName)
{
	$pdf->SetAutoPageBreak(true, 20);								// Page Break setzen
	$pdf->AddPage('P');												// Blank Page erzeugen

	$pdf->Image($sAddFileName, 20, 20, 150, 0);	// Pic Anzeigen

	if (($nPos = strrpos((string) $sOrigFileName, '.')) != false)
		$sOrigFileName = substr_replace($sOrigFileName, ".PDF", $nPos);

	$sConvertedFile = $sPathName."Conv_".$sOrigFileName;

	return $sConvertedFile;
} // ConvertJpg2Pdf();


//---------------------------------------------------------------------------
//-	Name		:	DebugArrayPdf											-
//-	Descript	:	Gibt ein Array in eine Log Datei aus					-
//-																			-
//-	Beispiel	:	DebugArrayPdf($aArray, "InfoText");						-
//-																			-
//- Args		:	(array)  $aArray		- Array							-
//-					(string) $sInfoText		- Infotext						-
//-	Ret-Values	:	(void) keine											-
//- created		:	14.08.2013 - B. Fischer									-
//-	Changes		:	12.02.2014 - B. Fischer									-
//-						- Wenn kein Logfile, zurueck (Logfile muss sein),	-
//-							da diese Funktion NUR in File ausgiebt			-
//---------------------------------------------------------------------------

function DebugArrayPdf($aArray, $sInfoText = "", $sPrFile = DEBUG_LOGFILE)
{
	if ($sPrFile == "")
		return;

	$fp = fopen($sPrFile, 'a+');

	if ($sInfoText != "")
		fprintf($fp, "%s:\n", $sInfoText);

	fprintf($fp, "Array=(%s)\n", print_r($aArray, true));
	fclose($fp);
} // DebugArrayPdf()



//---------------------------------------------------------------------------
//- Name		: 	DeleteHtmlBR											-
//- Descript	:	Loeschen des HTML BR aus dem Text						-
//- Example		:	sText = DeleteHtmlBR(sText);							-
//- Args		:   (string)  $sText	- Text mit <br>						-
//- Ret-Values	:	(string)  $sText	- Text ohne <br>					-
//- created		:	14.08.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function DeleteHtmlBR($sText)
{
	$aOrder = (["<BR>", "<br>"]);					// Filterarray mit Zeilenumbruechen erzeugen
	$sText = str_replace($aOrder, "", (string) $sText);			// Zeilenumbrueche in HTML Format umsetzen
	return $sText;
} // DeleteHtmlBR()


//---------------------------------------------------------------------------
//-	Name		:	protocPdf												-
//-	Descript	:	Protokollausgabe mit spezieller Anpassung an PDF		-
//-																			-
//-	Beispiel	:	protoc("sTest", $sTest);								-
//-					Gibt  Datum Uhrzeit	sTest=(xyz) in Datei test.log aus	-
//-																			-
//- Args		:	(string) $sText		- Beschreibung						-
//-					(string) $sWert		- Variable							-
//-	Ret-Values	:	(void) keine											-
//- created		:	14.08.2013 - B. Fischer									-
//-	Changes		:	12.02.2014 - B. Fischer									-
//-						- Wenn kein Logfile, zurueck (Logfile muss sein),	-
//-							da diese Funktion NUR in File ausgiebt			-
//---------------------------------------------------------------------------

function protocPdf($sText, $sWert, $sPrFile = DEBUG_LOGFILE)
{
	if ($sPrFile == "")
		return;

	$fp = fopen($sPrFile, 'a+');
	fprintf($fp, "%s\t %s=(%s)\n", date('d.m.Y - H:i:s'), $sText, $sWert);
	fclose($fp);
} // protocPdf()


//---------------------------------------------------------------------------
//- Name		: 	WritePdf												-
//- Descript	:	PDF String ausgeben										-
//- Args		:	(Pointer)	$pdf		- Zeigt auf PDF Klasse			-
//-					(int)		$x			- x Position (spalte)			-
//-					(int)		$y			- (Adr.) y Pos. (Zeile)			-
//-					(string)	$was		- Text							-
//-					(string)	$ausrichtung - Positionierung (Links/Rechts)-
//-					(int)		$nMaxLines	- Maximale Zeilen pro Blatt		-
//-					(int)		$nFirstLine	- Erste Zeile nach Vorschub		-
//- Ret-Values	:	keine (void)											-
//- created		:	14.08.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function WritePdf($pdf, $x, &$y, $was, $ausrichtung = "", $nMaxLines = 0, $nFirstLine = 0) //$bNewPage = false) 
{
	$pdf->SetXY($x, $y);
	if ($ausrichtung == "")
		$pdf->Write(0, $was);	
	else 
		$pdf->Cell($x, 0, $was, 0, 0, $ausrichtung); // x war 20

	if ($nMaxLines > 0)
	{
		if ($y >= $nMaxLines)
		{
			$pdf->AddPage();
			$y = $nFirstLine;
			WriteLossAdjHeader($pdf, $y);
		}
	}

	return $y;
} // WritePdf()


//---------------------------------------------------------------------------
//-	Name		:	ZeichneBlock											-
//-	Descript	:	Zeichnet die Blockrahmen im Contract					-
//- Args		:	(Pointer)	$pdf			- Zeigt auf PDF Klasse		-
//-					(int) 		$nBlockLStartX	- Block Links Start X-Achse	-
//-					(int)		$nBlockLStartY	- Block Links Start Y-Achse	-
//-					(int)		$nBlockRStartX	- Block Rechts Start X Achse-
//-					(int)		$nBlockREndX	- Block Rechts Ende X Achse	-
//-					(int)		$nZeileBL		- Lfd Zeile Block Links		-
//-					(int)		$nZeileBR		- Lfd Zeile Block Rechts	-
//-					(int)		$nZeile			- Zeilenhoehe				-
//-					(bool)		$bObereLinie	- true = obere Linie zeichn.-
//-	Ret-Values	:	(void) keine											-
//- created		:	14.08.2013 - B. Fischer									-
//-	Changes		:															-
//---------------------------------------------------------------------------

function ZeichneBlock($pdf, $nBlockLStartX, $nBlockLStartY, $nBlockRStartX, $nBlockREndX, $nZeileBL, $nZeileBR, $nZeile, $bObereLinie = false)
{
	$nBlockEndY = $nZeileBL >= $nZeileBR ? ($nZeileBL - 1) : ($nZeileBR - 1);

	$pdf->SetLineWidth(0.2);
	if ($bObereLinie == true)
		$pdf->Line($nBlockLStartX, $nBlockLStartY, $nBlockREndX, $nBlockLStartY);	// Linie Oben
	$pdf->Line($nBlockLStartX, $nBlockLStartY, $nBlockLStartX, $nBlockEndY);		// Linie Links von oben nach unten
	$pdf->Line($nBlockREndX, $nBlockLStartY, $nBlockREndX, $nBlockEndY);			// Linie Rechts von oben nach unten
	$pdf->Line($nBlockRStartX, $nBlockLStartY, $nBlockRStartX, $nBlockEndY);		// Linie Mitte von oben nach unten
	$pdf->Line($nBlockLStartX, $nBlockEndY, $nBlockREndX, $nBlockEndY);				// Linie Unten
	return ($nBlockEndY += $nZeile);
} // ZeichneBlock()


//---------------------------------------------------------------------------
//-	Name		:	ZeichneBox												-
//-	Descript	:	Zeichnet die Blockrahmen im Contract					-
//- Args		:	(Pointer)	$pdf			- Zeigt auf PDF Klasse		-
//-					(int) 		$nBlockLStartX	- Block Links Start X-Achse	-
//-					(int)		$nBlockLStartY	- Block Links Start Y-Achse	-
//-					(int)		$nBlockRStartX	- Block Rechts Start X Achse-
//-					(int)		$nBlockREndX	- Block Rechts Ende X Achse	-
//-					(int)		$nZeileBL		- Lfd Zeile Block Links		-
//-					(int)		$nZeileBR		- Lfd Zeile Block Rechts	-
//-					(int)		$nZeile			- Zeilenhoehe				-
//-					(bool)		$bObereLinie	- true = obere Linie zeichn.-
//-					(bool)		$bMittlereLinie	- true = mittl. Linie zeichn-
//-	Ret-Values	:	(void) keine											-
//- created		:	14.08.2013 - B. Fischer									-
//-	Changes		:	18.08.2017 - B. Fischer									-
//-						- $bMittlereLinie zugefuegt							-
//---------------------------------------------------------------------------

function ZeichneBox($pdf, $nBlockLStartX, $nBlockLStartY, $nBlockRStartX, $nBlockREndX, $nZeileBL, $nZeileBR, $nZeile, $bObereLinie = false, $bMittlereLinie = true)
{
	$nBlockEndY = $nZeileBL >= $nZeileBR ? ($nZeileBL - 1) : ($nZeileBR - 1);

	$pdf->SetLineWidth(0.2);
	if ($bObereLinie == true)
		$pdf->Line($nBlockLStartX, $nBlockLStartY, $nBlockREndX, $nBlockLStartY);	// Linie Oben
	$pdf->Line($nBlockLStartX, $nBlockLStartY, $nBlockLStartX, $nBlockEndY);		// Linie Links von oben nach unten
	$pdf->Line($nBlockREndX, $nBlockLStartY, $nBlockREndX, $nBlockEndY);			// Linie Rechts von oben nach unten
	if ($bMittlereLinie == true)
		$pdf->Line($nBlockRStartX, $nBlockLStartY, $nBlockRStartX, $nBlockEndY);	// Linie Mitte von oben nach unten
	$pdf->Line($nBlockLStartX, $nBlockEndY, $nBlockREndX, $nBlockEndY);				// Linie Unten
	return ($nBlockEndY += $nZeile);
} // ZeichneBox()


//---------------------------------------------------------------------------
//-	Name		:	ZeichneCheckBox											-
//-	Descript	:	Zeichnet eine Checkbox									-
//- Args		:	(zeiger)	$pdf			- Zeigt auf PDF Klasse		-
//-					(int)		$nStart			- Startposition	X			-
//-					(int)		$nZeilenPos		- Zeilenposition Y			-
//-					(bool)		$bChecked		- true = Kreuz einzeichnen	-
//-	Ret-Values	:	(void) keine											-
//- created		:	14.08.2013 - B. Fischer									-
//-	Changes		:															-
//---------------------------------------------------------------------------

function ZeichneCheckBox($pdf, $nStart, $nZeilenPos, $bChecked = false)
{
	$nZeilenPos = $nZeilenPos - 2;
	$pdf->SetLineWidth(0.2);
	$pdf->Line($nStart, $nZeilenPos, $nStart + 4, $nZeilenPos);			// Linie Oben
	$pdf->Line($nStart, $nZeilenPos, $nStart, $nZeilenPos + 4);			// Linie Links von oben nach unten
	$pdf->Line($nStart + 4, $nZeilenPos, $nStart + 4, $nZeilenPos + 4);	// Linie Rechts von oben nach unten
	$pdf->Line($nStart, $nZeilenPos + 4, $nStart + 4, $nZeilenPos + 4);	// Linie Unten

	if ($bChecked == true)												// Kreuz zeichnen
	{
		$pdf->Line($nStart, $nZeilenPos, $nStart + 4, $nZeilenPos + 4);	// Linie links oben nach rechts unten
		$pdf->Line($nStart, $nZeilenPos + 4, $nStart + 4, $nZeilenPos);	// Linie links unten nach rechts oben
	}	
} // ZeichneCheckBox()


//---------------------------------------------------------------------------
//- Name		: 	ZeichneLinie											-
//- Descript	:	Linie ausgeben 											-
//- Args		:	(object)	$pdf			- Zeigt auf das Objekt		-
//-					(int)		$nDefLSpPos		- Startposition				-
//-					(int)		$nZeilenPos		- Zeile						-
//-					(int)		$nStaerke		- Linienstaerke				-
//- Ret-Values	:	keine (void)											-
//- created		:	14.03.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ZeichneLinie($pdf, $nDefLSpPos, $nZeilenPos, $nStaerke)
{
	$pdf->SetLineWidth($nStaerke);									// Liniestaerke
	$pdf->Line($nDefLSpPos, $nZeilenPos, 190, $nZeilenPos);			// Linie ausgeben
} // ZeichneLinie()


//---------------------------------------------------------------------------
//- Name		: 	ZeichneDoppelteLinie									-
//- Descript	:	Doppelte Linie ausgeben 								-
//- Args		:	(object)	$pdf			- Zeigt auf das Objekt		-
//-					(int)		$nDefLSpPos		- Startposition				-
//-					(int)		$nZeilenPos		- Zeile						-
//-					(int)		$nStaerke		- Linienstaerke				-
//- Ret-Values	:	keine (void)											-
//- created		:	14.03.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ZeichneDoppelteLinie($pdf, $nDefLSpPos, $nZeilenPos, $nStaerke)
{
	$pdf->SetLineWidth($nStaerke);									// Liniestaerke
	$pdf->Line($nDefLSpPos, $nZeilenPos, 190, $nZeilenPos);			// Linie ausgeben
	$nZeilenPos += ($nStaerke + 0.3);
	$pdf->SetLineWidth($nStaerke);							// Liniestaerke
	$pdf->Line($nDefLSpPos, $nZeilenPos, 190, $nZeilenPos);		// Linie ausgeben
} // ZeichneDoppelteLinie()


//---------------------------------------------------------------------------
//- Name		: 	ZeichneLinieHorizontal									-
//- Descript	:	Linie ausgeben 											-
//- Args		:	(object)	$pdf			- Zeigt auf das Objekt		-
//-					(int)		$nXPos			- X Startposition			-
//-					(int)		$nLaenge		- Laenge					-
//-					(int)		$nStaerke		- Linienstaerke				-
//- Ret-Values	:	keine (void)											-
//- created		:	16.09.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ZeichneLinieHorizontal($pdf, $nXPos, $nYPos, $nLaenge = 0, $nRx = 0, $nStaerke = 0.2)
{
	//	x1	  	float	  	Horizontale Position (X-Achse) des Startpunkts der Linie.
	//	y1	  	float	  	VertikalePosition (Y-Achse) des Startpunkts der Linie.
	//	x2	  	float	  	Horizontale Position (X-Achse) des Endpunkts der Linie.
	//	y2	  	float	  	Vertikale Position (Y-Achse) des Endpunkts der Linie.

	$nXRechts = $nLaenge > 0 ? $nXPos + $nLaenge : $nRx;

	$pdf->SetLineWidth($nStaerke);									// Liniestaerke
	$pdf->Line($nXPos, $nYPos, $nXRechts, $nYPos);					// Linie ausgeben
} // ZeichneLinieHorizontal()


//---------------------------------------------------------------------------
//- Name		: 	ZeichneLinieVertical									-
//- Descript	:	Linie ausgeben 											-
//- Args		:	(object)	$pdf			- Zeigt auf das Objekt		-
//-					(int)		$nXPos			- X Startposition			-
//-					(int)		$nYPos			- Y Startposition			-
//-					(int)		$nLaenge		- Laenge					-
//-					(int)		$nStaerke		- Linienstaerke				-
//- Ret-Values	:	keine (void)											-
//- created		:	16.09.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ZeichneLinieVertical($pdf, $nXPos, $nYPos, $nHoehe = 4, $nStaerke = 0.2)
{
	//	x1	  	float	  	Horizontale Position (X-Achse) des Startpunkts der Linie.
	//	y1	  	float	  	VertikalePosition (Y-Achse) des Startpunkts der Linie.
	//	x2	  	float	  	Horizontale Position (X-Achse) des Endpunkts der Linie.
	//	y2	  	float	  	Vertikale Position (Y-Achse) des Endpunkts der Linie.

	$pdf->SetLineWidth($nStaerke);									// Liniestaerke
	$pdf->Line($nXPos, $nYPos, $nXPos, $nYPos + $nHoehe);			// Linie ausgeben
} // ZeichneLinieVertical()


//---------------------------------------------------------------------------
//- Name		: 	ZeichneDoppelteLinieHorizontal							-
//- Descript	:	Doppelte Linie ausgeben 								-
//- Args		:	(object)	$pdf			- Zeigt auf das Objekt		-
//-					(int)		$nDefLSpPos		- Startposition				-
//-					(int)		$nZeilenPos		- Zeile						-
//-					(int)		$nStaerke		- Linienstaerke				-
//- Ret-Values	:	keine (void)											-
//- created		:	16.09.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ZeichneDoppelteLinieHorizontal($pdf, $nXPos, $nYPos, $nLaenge = 0, $nRx = 0, $nStaerke = 0.2)
{
	$nXRechts = $nLaenge > 0 ? $nXPos + $nLaenge : $nRx;

	$pdf->SetLineWidth($nStaerke);									// Liniestaerke
	$pdf->Line($nXPos, $nYPos, $nXRechts, $nYPos);					// Linie ausgeben
	$nYPos += ($nStaerke + 0.3);
	$pdf->Line($nXPos, $nYPos, $nXRechts, $nYPos);					// Linie ausgeben
} // ZeichneDoppelteLinieHorizontal()


?>