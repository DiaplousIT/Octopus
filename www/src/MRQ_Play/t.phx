<?php
ini_set('display_errors', 1);


//require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
//define('DEBUG_LOGFILE', 'test.log');
//require_once ('wuerth.php');										// Lib Funktionen
//require_once ('lib/functions.php');								// Lib Funktionen
////require_once ('stat_functions.php'); 
 
require_once ('lib/cl_db_mysql.php');
require_once ('lib/cl_db.php');
require_once ('lib/constant.php'); 									// Datenbankverbindung aufbauen
require_once ('wuerth.php');										// Lib Funktionen
require_once ('lib/functions.php');									// Locale Lib Funktion
require_once ('lib/email.php');										// Lib Funktionen

//- Invoice Test
require_once ('lib/InvoiceFunctions.php');							// Lib Funktionen fuer Invoice
require_once ('lib/fpdf/fpdf.php');
require_once ('lib/fpdi/fpdi.php');
require_once ('lib/cl_InvoiceDetailsPdf.php');						// Klasse PDF fuer Invoice Details

//- Mission Folder Test
//require_once ('lib/PrintMissionFolder.php');						// Lib Funktionen Print
//require_once ('lib/fpdf/fpdf.php');
//require_once ('lib/fpdi/fpdi.php');
//require_once ('lib/cl_PrintDivPdf.php');							// Klasse PDF fuer Print Details

//- Timesheet Test
//require_once ('lib/PrintDivFunctions.php');							// Lib Funktionen Print
//require_once ('lib/fpdf/fpdf.php');
//require_once ('lib/fpdi/fpdi.php');
//require_once ('lib/cl_PrintDivPdf.php');							// Klasse PDF fuer Print Details

//$sLibPath=($_SERVER['DOCUMENT_ROOT'].'/LuSGlobal/pincl/GlbFunctions.php');
//echo "libpath=".$sLibPath."<br>\n";
//require_once($sLibPath);



$bMitHtmlHeader = false;
$bShowGetPostVar = false;

if ($bShowGetPostVar == true)
{
	printf("GET=(%s)<br>\n", print_r($_GET, true));
	printf("POST=(%s)<br>\n", print_r($_POST, true));
	printf("-------------------------<br><br>\n");
}

if ($bMitHtmlHeader == true)
{
//---
//- Vars belegen
//---
	$aBerechtigung		= $_SESSION['Auth'];						// Berechtigungsarray
	$nMenuID			= $_GET['B'];								// MenuID
	$nBerID				= -1;										// BerechtigungsID
	$sName				= "t.php";									// Name HTML Funktion
	$sOriginalFile  	= basename(__FILE__);						// Original Filename
	$sTitle				= "Testprog.";								// Tabellentitel
	$sMode 				= $_GET["mode"];							// Modus uebernehmen
	$bGast				= false;


//---
//- JavaScript
//---
	$sJs =  "

			function JsTest()
			{
				alert('huhu'+document.cookie);
				
			} // JsTest()

			";

	HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);		// HTML Header aufbauen (lib)
	HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $bGast, $sMode, $sOriginalFile);
}

$sFunktion = $_GET['function'];
//protoc("sFunktion", $sFunktion, "test.log");

switch ($sFunktion)
{
	case "ag":
		AllgTest();
		break;

	case "BarChart":
		BarChart();
		break;

	case "CalcTimezone":
		CalculateTimezone("Europe", "Label");
		break;

	case "Konstanten":
		Konstanten();
		break;

	case "MrqInvoice":
		MrqInvoiceTest();
		break;

	case "MrqCalcTimeSheet":
		MrqCalcTimeSheet();
		break;
		
	case "PdfTest":
		PdfTest();
		break;

	case "phpinfo":
		phpinfo();
		break;

	case "TestMail":
		TestMail();
		break;

	case "testtime":
		testtime();
		break;

	case "x":
		x();
		break;
		
	case "y":
		y();
		break;

	default:
		Info();
		break;	
} // switch

function Info()
{
	echo "Moegliche Funktionen sind (function=):\n";
	echo "<br>\n";
	echo "ag							- Allg Text - weitere Var mit agvar=!<br>\n";
	echo "BarChart						- Grafik Test!<br>\n";
	echo "CalcTimezone					- Zeitzonen berechnen!<br>\n";
	echo "Konstanten					- Predifined Constant anzeigen!<br>\n";
	echo "MrqInvoice					- MRQ Invoice PDF Anzeigen!<br>\n";
	echo "MrqCalcTimeSheet				- MRQ Timesheet Kalkulation!<br>\n";
	echo "PdfTest						- MRQ PDF Anzeigen!<br>\n";
	echo "phpinfo						- PHP INI Variablen + Settings anzeigen!<br>\n";
	echo "TestMail						- Mailversand per SMTP via L+S!<br>\n";
	echo "testtime						- Zeitberechnung!<br>\n";
} // Info()


if ($bMitHtmlHeader == true)
{
	HtmlBodyFoot($sName);											// Body Ende
	HtmlFoot($sName);												// HTML Seitenende (lib)
}


//---------------------------------------
//- FUNKTIONEN
//---------------------------------------


//---
//- AllgTest
//---

function AllgTest()
{
} // AllgTest()



//---
//- Bar Chart Grafik Test
//---

function BarChart()
{
$nImgSize1 = 600;
$nImgSize2 = 900;

//	$aMonthList = array('JAN', 'FEB', 'MAR', 'APR', 'MAI', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEZ');

	$aChartConf = array();														// Chart Konfiguration
	$aChartConf['Groesse']			= $nImgSize2;								// Chart breite (Hoehe 2/3 davon)
 	$aChartConf['Titel']			= "concluded contracts";					// Chart Titel
	$aChartConf['BalkenWertOn']		= 1;										// Wert ueber Balken anzeigen
	$aChartConf['yTickLabel']		= $aMonthList;								// Array mit Ticklabel
	
	$aChartData = array();
// 	$aChartData[0]['WerteAnz'] = 1;
// 	$aChartData[0]['Label'] = "2015";
// 	$aChartData[0]['Werte'] = array(3, 1, 7, 5, 12, 11, 9, 4, 17);			// Werte der Y-Achse 1
// 	$aChartData[1]['Label'] = "2014";
// 	$aChartData[1]['Werte'] = array(6, 2, 14, 10, 24, 22, 18, 8, 34);		// Werte der Y-Achse 2
// 	$aChartData[2]['Label'] = "2013";
// 	$aChartData[2]['Werte'] = array(12, 4, 28, 20, 48, 44, 36, 16, 68);		// Werte der Y-Achse 2
// 	$aChartData[3]['Label'] = "2012";
// 	$aChartData[3]['Werte'] = array(24, 8, 56, 40, 96, 88, 72, 32, 138);		// Werte der Y-Achse 2
// 	$aChartData[4]['Label'] = "2011";
// 	$aChartData[4]['Werte'] = array(12, 4, 28, 20, 48, 44, 36, 16, 68);		// Werte der Y-Achse 2
// 	$aChartData[5]['Label'] = "2010";
// 	$aChartData[5]['Werte'] = array(12, 4, 28, 20, 48, 44, 36, 16, 68);		// Werte der Y-Achse 2

// 	$sSql = "	SELECT 		DISTINCT
// 							ScNo								AS	ScNo
// 							, DATE_FORMAT(DateCreate, '%Y')		AS	Jahr
// 							, DATE_FORMAT(DateCreate, '%m')		AS	Monat
// 				FROM 		Contracts
// 				WHERE 		DATE_FORMAT(DateCreate, '%Y')	= 2015
// 			;";
	$sSql = "	SELECT 		/*DISTINCT*/
							ConcludedByPmsc						AS	Concluded
							, DATE_FORMAT(ConcludedByPmsc, '%Y')		AS	Jahr
							, DATE_FORMAT(ConcludedByPmsc, '%m')		AS	Monat
				FROM 		Contracts
				WHERE 		DATE_FORMAT(ConcludedByPmsc, '%Y')	= 2015
			;";
	//ProtocN("test: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$db  		= new db();
	$aDbData	= $db->GetDBAssoc($sSql);
	unset($db);
	//DebugArray($aDbData, "test - ". __FUNCTION__ ." - ". __LINE__ ." - aDbData", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	foreach ($aDbData AS  $nKey => $aDbEntry)
	{
// 		ProtocN("test: nKey", $nKey, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// 		ProtocN("test: aDbEntry", $aDbEntry, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$aCounter[$aDbEntry['Monat']]++; 
	} // foreach

	for ($i = 1; $i <= 12; $i++)
	{
		$nIdx = sprintf("%02d", $i);
		//ProtocN("test: aCounter[$nIdx]", $aCounter[$nIdx], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$aWert[] = $aCounter[$nIdx] == "" ? 0 : $aCounter[$nIdx];
	} // for

	//DebugArray($aCounter, "test - ". __FUNCTION__ ." - ". __LINE__ ." - aCounter", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	//DebugArray($aWert, "test - ". __FUNCTION__ ." - ". __LINE__ ." - aWert", DEBUG_LOGFILE);	// Debugausgabe des Arrays
	
	$aChartData[0]['WerteAnz'] = 1;
	$aChartData[0]['Label'] = "2015";
	$aChartData[0]['Werte'] = $aWert;

//	makeBarChart($aChartConf, $aChartData);

	unset($_SESSION['ChartConf']);
	unset($_SESSION['ChartData']);

	$_SESSION['ChartConf'] = serialize($aChartConf);
	$_SESSION['ChartData'] = serialize($aChartData);

	echo "<img src='makeBarChart.php' ISMAP USEMAP='#myimagemap001' border=0>\n";

} // BarChart()


function makeBarChart($aChartConf, $aChartData)
{
	include ('lib/jpgraph/src/jpgraph.php');  					// Grafik Functions
//	include ('lib/jpgraph/src/jpgraph_line.php');				// Line Functions
	include ('lib/jpgraph/src/jpgraph_bar.php');  				// Bar Functions

	$aBalkenfarbe = array('darkblue', 'darkred', 'darkgreen', 'cyan', 'red');
// 	$arYWerte1 = array(3, 1, 7, 5, 12, 11, 9, 4, 17);
// 	$arYWerte2 = array(6, 2, 14, 10, 24, 22, 18, 8, 34);


//---
//- Chartfenster
//---
	$graph = new Graph($aChartConf['Groesse'], ($aChartConf['Groesse'] / 3) * 2, 'auto');	// Chartgroesse breite, hoehe (2/3 breite)
	$graph->SetFrame(true, $aChartConf['Rahmenfarbe'], $aChartConf['Rahmenbreite']);		// Grafikfensterrahmen farbe, Linienstaeke
	$graph->SetMarginColor($aChartConf['Fensterfarbe']);									// Rahmenhintergrund
	$graph->SetColor($aChartConf['Balkenhintergrund']);										// Balkenhintergrund
	$graph->SetScale("textlin");															// Grafik Scale
	$graph->img->SetMargin(50, 30, 50, 90);													// Raender l,r,o,unten
	$graph->title->Set($aChartConf['Titel']);												// Grafikheadline
	$graph->title->SetColor($aChartConf['Titelfarbe']);										// Titelfarbe
	$graph->subtitle->Set($aChartConf['Subtitel']);											// Subheadline
	$graph->subtitle->SetColor($aChartConf['Subtitelfarbe']);								// Subtitelfarbe
	$graph->title->SetFont(FF_FONT2,FS_BOLD);												// Titel Font


//---
//- X-Achse
//---
	$graph->xaxis->title->Set($aChartConf['xAchseTitel']);								// X Achsen Headline
	$graph->xaxis->title->SetColor($aChartConf['xTitelfarbe']);							// X Achsen Headline Farbe
	$graph->xaxis->title->SetFont(FF_FONT2,FS_BOLD);									// Headline Font
	$graph->xaxis->SetColor($aChartConf['xLinienfarbe'], $aChartConf['xTextfarbe']); 	// X Achse Linienfarbe, Textfarbe
	$a = $gDateLocale->GetShortMonth();													// GetShortMonth() = kurze Monate, GetMonth() = lange Monatsnamen
	$graph->xaxis->SetTickLabels($a);													// X Achsenbeschriftung
	//$graph->xaxis->SetLabelAngle(50);													// Wert Schraeglage (funktioniert mit Schrifttyp nicht)


//---
//- Y-Achse
//---
	$graph->yaxis->title->Set($aChartConf['yAchseTitel']);								// X Achsen Headline
	$graph->yaxis->title->SetColor($aChartConf['yTitelfarbe']);							// X Achsen Headline Farbe
	$graph->yaxis->title->SetFont(FF_FONT2,FS_BOLD);									// Headline Font
	$graph->yaxis->scale->SetGrace(20);													// Detailiertere Y Achse
	$graph->yaxis->SetColor($aChartConf['yLinienfarbe'], $aChartConf['yTextfarbe']);	// Y Achse Linienfarbe, Textfarbe
	$graph->ygrid->SetColor($aChartConf['yHilfsLinienfarbe']);							// Hilfslinien waagerecht	


//---
//- Balken erzeugen
//---
//	DebugArray($aWerte, "test - ". __FUNCTION__ ." - ". __LINE__ ." - aWerte");	// Debug Ausgabe
	$aPlotListe = array();

	foreach ($aChartData AS $nKey => $aDataEntry)
	{
		//DebugArray($aWerteEntry['Werte'], "test - ". __FUNCTION__ ." - ". __LINE__ ." - aWerteEntry['Werte']");	// Debug Ausgabe
		//ProtocN("test: nWertKey", $nWertKey, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		if (($nKey >= $aChartData[0]['WerteAnz']) ||				// Nur Anzahl Array
			($nKey >= 5))											// 	und max  n  anzeigen
			break;													// foreach beenden


//---
// Balken
//---
		$$pPlot = "Plot".$nKey;										// Plot Variable erzeugen
		$$pPlot = new BarPlot($aDataEntry['Werte']);				// Werte in Balken plotten
//		$$pPlot->SetFillColor('darkblue');							// Balkenfarbe
		$$pPlot->SetFillGradient("". $aBalkenfarbe[$nKey] .":0.9","". $aBalkenfarbe[$nKey] .":1.85", GRAD_LEFT_REFLECTION);	// Balkenfarbe Gradiant
		$$pPlot->SetColor('gray');									// Farbe fuer Linie zwischen Balken und Balkenschatten
		$$pPlot->SetWidth(13);										// Balkenbreite in px. wobei 0.x automatische Breite bewirkt
		$$pPlot->value->SetFormat('$%d');							// Wert ueber Balken formatieren
		$$pPlot->value->Show();										// Wert ueber Balken anzeigen
		//	$plot1->SetShadow('darkgray');							// Balkenschattenfarbe


//---
//- Legende
//---
		$$pPlot->SetLegend($aChartData[$nKey]['Label']);				// Legende Balken
		$graph->legend->Pos(0.5, 0.95, 'center', 'bottom');				// Legende Positionierung
		$graph->legend->SetLayout (LEGEND_HOR);							// Legende Layout Horizontal
		$graph->legend->SetColor ($aChartConf['LegendFarbe']);			// Legende Schriftfarbe
		$graph->legend->SetFont(FF_FONT1 ,FS_NORMAL);					// Legende Font
		//$graph -> legend -> SetFillColor ($aChartConf['LegendBgFarbe']);	// Legende Feldhintergrund

		$aPlotListe[] = $$pPlot;									// Plot in Array einbinden
	} // foreach


//---
//- Balken 1
//---
// 	$pPlot = new BarPlot($arYWerte1);							// Balken 1 erzeugen
// 	$pPlot->SetFillColor('darkblue');							// Balkenfarbe
// 	$pPlot->SetFillGradient("darkblue:0.9","darkblue:1.85",GRAD_LEFT_REFLECTION);	// Balkenfarbe Gradiant
// 	$pPlot->SetColor('gray');									// Farbe fuer Linie zwischen Balken und Balkenschatten
// 	$pPlot->SetWidth(13);										// Balkenbreite in px. wobei 0.x automatische Breite bewirkt
// 	$pPlot->value->SetFormat('$%d');							// Wert ueber Balken formatieren
// 	$pPlot->value->Show();										// Wert ueber Balken anzeigen
// //	$plot1->SetShadow('darkgray');								// Balkenschattenfarbe
	

//---
//- Balken 2
//---
// 	$plot2 = new BarPlot($arYWerte2);							// Balken 2 erzeugen
// 	$plot2->SetFillColor('red');								// Balkenfarbe
// 	$plot2->SetFillGradient("red:0.9","red:1.85",GRAD_LEFT_REFLECTION);	// Balkenfarbe Gradiant
// 	$plot2->SetColor('gray');									// Farbe fuer Linie zwischen Balken	und Balkenschatten
// 	$plot2->SetWidth(13);										// Balkenbreite in px. wobei 0.x automatische Breite bewirkt
// 	$plot2->value->SetFormat('$%d');							// Wert ueber Balken formatieren
// 	$plot2->value->Show();										// Wert ueber Balken anzeigen
// //	$plot2->value->SetAngle(45);								// Wert Schraeglage (funktioniert mit Schrifttyp nicht)
// //	$plot2->SetShadow('darkgray');								// Balkenschattenfarbe


// //---
// //- Legende
// //---
// 	$pPlot->SetLegend("test xy");								// Legende Balken 1
// 	$plot2->SetLegend("test ab");								// Legende Balken 2
// 	$graph -> legend -> Pos( 0.5, 0.95, 'center', 'bottom');	// Legende Positionierung
// 	$graph -> legend -> SetLayout (LEGEND_HOR);					// Legende Layout
// //	$graph -> legend -> SetColor ("darkblue");					// Legende Schriftfarbe
// 	$graph -> legend -> SetFont(FF_FONT1 ,FS_NORMAL);			// Legende Font
// 	$graph -> legend -> SetFillColor ('white');					// Legende Feldhintergrund


//---
//- Chart anzeigen
//---
	//DebugArray($aPlotListe, "test - ". __FUNCTION__ ." - ". __LINE__ ." - aPlotListe");	// Debug Ausgabe

	$gbplot = new GroupBarPlot($aPlotListe);					// Balken gruppieren
//	$gbplot = new GroupBarPlot(array($pPlot, $plot2));			// Balken gruppieren
	$graph->Add($gbplot);										// Balken hinzufuegen
	$graph->Stroke();											// Grafik ausgeben


// 	//	$graph->SetFrame(true, 'blue', 1);			// false = X+Y Scala ohne BG,
// 	//		farbe = border,
// 	//		n = Borderstaerke
// 	//	$graph->SetShadow();						// Grafik mit Schatten

// 		//$graph->SetColor('#FF0000');				// Balkenhintergrund
// 		//$graph->SetMarginColor('gray');		// X+Y Scale BG farbe

// 	// Add some grace to the top so that the scale doesn't
// 	// end exactly at the max value.
// 	$graph->yaxis->scale->SetGrace(20);			// ?? verschiebt den Abstand
// 	// zwischen hoechstem Balken
// 	// und obere Y Linie

// 	// Setup X-axis labels
// 	$a = $gDateLocale->GetShortMonth();			// GetShortMonth() = kurze Monate,
// 	// GetMonth() = lange Monatsnamen

// 	$graph->xaxis->SetTickLabels($a);			// X Achsenbeschriftung

// 	// 	$graph->xaxis->SetFont(FF_FONT1);
// 	// 	$graph->xaxis->SetColor('darkblue','black'); // X Achse (0 Linie) farbe,
// 	// Farbe fuer X Achsenbeschriftung

// 	// Stup "hidden" y-axis by given it the same color
// 	// as the background
// 	//	$graph->yaxis->SetColor('lightblue','darkblue');	// Y Achse (0 Linie) farbe,
// 	// Farbe fuer
// 	// Y Achsenbeschriftung
// 	$graph->ygrid->SetColor('gray');			// Gradlinien der Y Achse hinter
// 												// den Balken

// 	// Setup graph title ands fonts
// 	//	$graph->title->Set('Beispiel fuer Integer Y-Scalierung');	// Grafikheadline
// 	$graph->title->Set($szHeadline);							// Grafikheadline
// 	$graph->subtitle->Set('(mit "versteckter" Y-Achse)');		// Subheadline

// 	$graph->title->SetFont(FF_FONT2,FS_BOLD);
// 	$graph->xaxis->title->Set($szXHeadline);			// X Achsen Headline
// 	$graph->xaxis->title->SetFont(FF_FONT2,FS_BOLD);
// 	$graph->yaxis->title->Set($szYHeadline);			// X Achsen Headline
// 	$graph->yaxis->title->SetFont(FF_FONT2,FS_BOLD);


// 	// Create a bar pot
// 	$bplot = new BarPlot($arYWerte1);
// 	$bplot->SetFillColor('darkblue');			// Balkenfarbe
// 	$bplot->SetColor('darkblue');				// Farbe fuer Linie zwischen Balken
// 	//		und Balkenschatten
// 	$bplot->SetWidth(0.5);						// Balkenbreite in px. wobei 0.x
// 	// 		automatische Breite bewirkt
// 	//	$bplot->SetShadow('darkgray');				// Balkenschattenfarbe

// 	// Setup the values that are displayed on top of each bar
// 	$bplot->value->Show();

// 	// Must use TTF fonts if we want text at an arbitrary angle
// 	//	$bplot->value->SetFont(FF_TIMES,FS_NORMAL,8);
// 	$bplot->value->SetFormat('$%d');

// 	$bplot->SetLegend("test xy");

// 	$bplot2 = new BarPlot($arYWerte2);
// 	$bplot2->SetFillColor('red');				// Balkenfarbe
// 	$bplot2->SetColor('gray');					// Farbe fuer Linie zwischen Balken
// 	//		und Balkenschatten
// 	$bplot2->SetWidth(0.5);						// Balkenbreite in px. wobei 0.x
// 	// 		automatische Breite bewirkt
// 	//	$bplot2->SetShadow('darkgray');				// Balkenschattenfarbe

// 	// Setup the values that are displayed on top of each bar
// 	//	$bplot2->value->Show();

// 	// Must use TTF fonts if we want text at an arbitrary angle
// 	//	$bplot->value->SetFont(FF_TIMES,FS_NORMAL,8);
// 	//	$bplot2->value->SetFormat('$%d');

// 	$bplot2->SetLegend("test ab");

// 	$graph -> legend -> Pos( 0.5, 0.95, 'center', 'bottom');
// 	$graph -> legend -> SetLayout (LEGEND_HOR);
// 	$graph -> legend -> SetColor ("darkblue");
// 	$graph -> legend -> SetFont(FF_FONT1 ,FS_NORMAL);
// 	$graph -> legend -> SetFillColor ('white');

// 	// Black color for positive values and darkred for negative values
// 	$bplot->value->SetColor("black","darkred");	// Positiv-/, Negativbalkenfarbe

// 	$gbplot = new GroupBarPlot(array($bplot, $bplot2));

// 	$graph->Add($gbplot);

// 	// Finally stroke the graph
} // makeBarChart()


//---
//- CalculateTimezone
//---

function CalculateTimezone($selectedzone, $label, $desc = '')
{
	$aAllTimeZones = DateTimeZone::listIdentifiers();
	//DebugArray($aAllTimeZones, "aAllTimeZones");

	echo "<TABLE style='width:50%;border:solid 0px;'>\n";
	HtmlTrOpen();
	echo "<TH>Continent</TH>\n";
	echo "<TH>City</TH>\n";
	echo "<TH>Subcity</TH>\n";
	echo "<TH>Date</TH>\n";
	echo "<TH>Time</TH>\n";
	echo "<TH>GMT +/-</TH>\n";
	HtmlTrClose();

	foreach ($aAllTimeZones as $sZeitzone) 
	{
		$zeitpunktzone = new DateTimeZone($sZeitzone);
		$jetzt = new DateTime(null, $zeitpunktzone);

		//protoc("sZeitzone", $sZeitzone);
		$sZeitzone = explode('/', $sZeitzone);
		$aZonen[$i]['continent'] = isset($sZeitzone[0]) ? $sZeitzone[0] : '';
		$aZonen[$i]['city'] = isset($sZeitzone[1]) ? $sZeitzone[1] : '';
		$aZonen[$i]['subcity'] = isset($sZeitzone[2]) ? $sZeitzone[2] : '';
		$aZonen[$i]['Tag'] = $jetzt->format('d.m.Y');
		$aZonen[$i]['Zeit'] = $jetzt->format('H:i:s');
		$aZonen[$i]['GMT'] = $jetzt->format('P');

//		$sGmtString = explode('/', $sZeitzone);
		
		//DebugArray($aZonen);
			
		HtmlTrOpen();
		echo "<TD>". $aZonen[$i]['continent'] ."</TD>\n";
		echo "<TD>". $aZonen[$i]['city'] ."</TD>\n";
		echo "<TD>". $aZonen[$i]['subcity'] ."</TD>\n";
		echo "<TD>". $aZonen[$i]['Tag'] ."</TD>\n";
		echo "<TD>". $aZonen[$i]['Zeit'] ."</TD>\n";
		echo "<TD>". $aZonen[$i]['GMT'] ."</TD>\n";
//		echo "<TD>". $jetzt->format('H:i:sP') ."</TD>\n";
		//echo $sZeitzone;
//		echo $jetzt->format('d.m.Y H:i:sP');
		HtmlTrClose();
		$i++;
	} // foreach
	//DebugArray($aZonen);
	echo "</TABLE>\n";
} // CalculateTimezone()


//---
//- Konstanten
//---

function Konstanten()
{
	$h = 0;
	$i = 10;
	$j = 20;

	$x = $h * ($i * $j);
	protoc("x", $x);
//	$nTest = 1;
//	protoc("nTest", $nTest);
//	
//	$nTest += ~$nTest;
//	protoc("nTest", $nTest);

 
	$example= new PredefinedConstants;
	$example->show();

} // Konstanten()


class PredefinedConstants
{

	public function show()
	{
		echo "Dies ist die Datei ".__FILE__."<br />";
		echo "Der reine Dateiname ist ".basename(__FILE__)."<br />";
		echo "im Verzeichnis ".__DIR__."<br />";
		echo "in der Klasse ".__CLASS__."<br />";
		echo "Aufruf der Methode ".__FUNCTION__."<br />";
		echo "Klasse::Methode ".__METHOD__."<br />";
		echo "Dies hier steht in Codezeile ".__LINE__."<br />";
	}
} // class PredefinedConstants



//---
//- MrqInvoiceTest
//---

function MrqInvoiceTest()
{
	$bPrintTimeSheet = false;  // Beim Aendern, entsprechende LIB (oben) freigeben

	if ($bPrintTimeSheet == true)
	{
		$aTmpArg  = array();
		$aTmpArg['nContractRefId']	= 4;
//		PrintDiv("EmptyTimeSheet", $aTmpArg);
		PrintDiv('TimeSheet', $aTmpArg, false);
	}
	else
	{
		$nInvoiceId = 136;
		$nCoId = 85;
		$bFinal = 1;
		$bPrintMrqInvoice = false;
	
		$pdf = new PDF();

// 		if ($bFinal == 0)
// 			$aInvoiceAmount = CreateInvoiceSoPdf($pdf, $nInvoiceId, $nCoId, $bFinal, true, true);
// 		else
// 			$aInvoiceAmount = CreateInvoiceSoFinalPdf($pdf, $nInvoiceId, $nCoId, $bFinal, true, true);

 		$aInvoiceAmount = CreateInvoicePmscPdf($pdf, $nInvoiceId, $nCoId, $bFinal, true, true);
		DebugArrayPdf($aInvoiceAmount, "t.php - MrqInvoiceTest - aInvoiceAmount", "test.log");
	
		if ($bPrintMrqInvoice == false)
			$pdf->Output();
		else
		{
			$pdf2 = new PDF();
			CreateInvoiceMrq2PmscPdf($pdf2, $aInvoiceAmount, $nInvoiceId, $nCoId, $bFinal, true, true);
			$pdf2->Output();
		}
	}
} // MrqInvoiceTest()



//---
//- MrqCalcTimeSheet
//---

function MrqCalcTimeSheet()
{
	$nDefIdx = 1;
	$nContractRefId = 14;
	$bFirst = false;
	$bAddTeam2FixCost = false;

	$nPricingId = GetConcludeWithPricingId($nContractRefId);
	//ProtocN("test: nPricingId", $nPricingId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$aPricing = GetPricingDetails($nContractRefId, $nPricingId);
	//DebugArray($aPricing, "aPricing");								// Debug Ausgabe
	//ProtocN("test: SecTeamPriceUp2Days", $aPricing[$nDefIdx]['SecTeamPriceUp2Days'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if (($aPricing[$nDefIdx]['FixCost'] != "") &&
		($aPricing[$nDefIdx]['SecTeamPriceUp2Days'] != ""))
		$bAddTeam2FixCost = true;

	$aTsData = GetTimeSheetData($nContractRefId);					// Time Sheet Daten aus DB holen
	//DebugArray($aTsData, "aTsData");								// Debug Ausgabe

	SortAssocArrayByMultipleKeys($aTsData, CreateSortOptions("TimeSheet"));	// Array Sortieren
	//DebugArray($aTsData, "aTsData");								// Debug Ausgabe

	if ($bAddTeam2FixCost == true)
	{
		//ProtocN("test: StartDay",  $aTsData[$nDefIdx]['TsDateGmt'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		//ProtocN("test: StartTime", $aTsData[$nDefIdx]['TsTimeGmt'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$aTimeStampVon = CreateTimestampPlusDays($aTsData[$nDefIdx]['TsDateGmt'], $aTsData[$nDefIdx]['TsTimeGmt'], 0, $aPricing[$nDefIdx]['SecTeamPriceUp2Days']);
		//DebugArray($aTimeStampVon, "aTimeStampVon");						// Debug Ausgabe
		//ProtocN("test: aTimeStampVon['Time']",  $aTimeStampVon['Time'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$sMyDate = date('d.m.Y', $aTimeStampVon['Time']);
		$sMyTime = date('H:i', $aTimeStampVon['Time']);
		//ProtocN("test: StartDay",  $sMyDate, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		//ProtocN("test: StartTime", $sMyTime, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	}

	foreach ($aTsData AS $nTsDataKey => $aTsDataEntry)				// TimeSheet Daten durchlaufen
	{
		printf("check: sTsDateGmt=(%s), sTsTimeGmt=(%s), sTsType=(%s)<br>\n", $aTsDataEntry['TsDateGmt'], $aTsDataEntry['TsTimeGmt'], $aTsDataEntry['TsType']);

		if ($bAddTeam2FixCost == true)
		{
			$aTimeStampTmp = CreateTimestampPlusDays($aTsDataEntry['TsDateGmt'], $aTsDataEntry['TsTimeGmt'], 0, 0);
			//printf("aTimeStampTmp['Time']=(%s), aTimeStampVon['Time']=(%s), bFirst=(%d)<br>\n", $aTimeStampTmp['Time'], $aTimeStampVon['Time'], $bFirst);
			//ProtocN("test: aTimeStampTmp['Time']",  $aTimeStampTmp['Time'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

			if ($bFirst == false)
			{
				if ($aTimeStampTmp['Time'] > $aTimeStampVon['Time'])
				{
					$sDateVon = $sMyDate;
					$sTimeVon = $sMyTime;
					$bFirst = true;
					//printf("sDateVon=(%s), sTimeVon=(%s), bFirst=(%d)<br>\n", $sDateVon, $sTimeVon, $bFirst);
				}
				else
				{
					continue;
				}
			}
		}

		if ($sDateVon == "")
		{
			$sDateVon = $aTsDataEntry['TsDateGmt'];
			$sTimeVon = $aTsDataEntry['TsTimeGmt'];
		}
		else
		{
			$sDateVon = $sDateBis != "" ? $sDateBis : $sDateVon;
			$sTimeVon = $sTimeBis != "" ? $sTimeBis : $sTimeVon;
			$sDateBis = $aTsDataEntry['TsDateGmt'];
			$sTimeBis = $aTsDataEntry['TsTimeGmt'];
		}

//		$aTsBis = CreateTimestampPlusDays($sDateBis, $sTimeBis, 0, 0);
//		DebugArray($aTsBis, "aTsBis");						// Debug Ausgabe

		printf("Berechne: sDateVon=(%s), sTimeVon=(%s), sDateBis=(%s), sTimeBis=(%s), sTsType=(%s)<br>\n", $sDateVon, $sTimeVon, $sDateBis, $sTimeBis, $aTsDataEntry['TsType']);

		switch ($aTsDataEntry['TsType'])							// Berechnungtyp auswaehlen
		{
			case 1:													// No Charge
				break;

			case 2:													// Stand By
				$aStandBy = CalculateTimeDiff($sDateVon, $sTimeVon, $sDateBis, $sTimeBis);	// Zeiten berechnen
				$sStandBy = $aStandBy['Std'].":".$aStandBy['Min'];							// Std : Min festhalten
				//protoc("sStandBy", $sStandBy);
				$nStandbyDez += GetSecTeamHoursDez(GetHoursFromTime($sStandBy), GetMinutesFromTime($sStandBy));	// Zeiten addieren
				//protoc("nStandbyDez", $nStandbyDez);
				break;

			case 3:													// On Board
				$aOnBoard = CalculateTimeDiff($sDateVon, $sTimeVon, $sDateBis, $sTimeBis);	// Zeiten berechnen
				$sOnBoard = $aOnBoard['Std'].":".$aOnBoard['Min'];							// Std : Min festhalten
				//protoc("sOnBoard", $sOnBoard);
				$nOnBoardDez += GetSecTeamHoursDez(GetHoursFromTime($sOnBoard), GetMinutesFromTime($sOnBoard));	// Zeiten addieren
				//protoc("nOnBoardDez", $nOnBoardDez);
				break;

			default:
				break;
		} // switch
	} // foreach


//---
//- Dez. Zeiten formatieren
//---
	$aInv['StandbyDez'] = $nStandbyDez;								// Stand By Zeiten Dezimal
	$aInv['OnBoardDez'] = $nOnBoardDez;								// On Board Zeiten Dezimal

	$nStandbyDez = sprintf("%1.2f", $nStandbyDez);					// Standby Dez formatieren
	$nOnBoardDez = sprintf("%1.2f", $nOnBoardDez);					// Onboard Dez formatieren
	printf("nStandbyDez=(%s), nOnBoardDez=(%s)<br>\n", $nStandbyDez, $nOnBoardDez);

} // MrqCalcTimeSheet()


function CreateSortOptions($sDbOrder)
{
	switch ($sDbOrder)
	{
		case "TimeSheet":
			$aSortOptions[0]['name'] = 'TsDateGmt';								// Sortieren nach
			$aSortOptions[0]['sort'] = "ASC";									// Aufsteigend  
			$aSortOptions[0]['case'] = "TRUE"; 
			$aSortOptions[1]['name'] = 'TsTimeGmt';								// Sortieren nach
			$aSortOptions[1]['sort'] = "ASC";									// Aufsteigend  
			$aSortOptions[1]['case'] = "TRUE"; 
//			$aSortOptions[2]['name'] = 'BlDate_b';								// Sortieren nach
//			$aSortOptions[2]['sort'] = "DESC";									// Absteigend  
//			$aSortOptions[2]['case'] = "FALSE"; 
			break;
	} // switch

	return $aSortOptions;
} // CreateSortOptions()



//---
//- PdfTest
//---

function PdfTest()
{
	$nMfDsnr		= 1;
	$nPcaspId		= 1;
	$nContractRefId = 1;

	$pdf  = new PDF();
	PrintPcaspIndividualWaiver($pdf, $nMfDsnr, $nPcaspId, $nContractRefId);
	$pdf->Output();

} // PdfTest()



//---
//- TestMail
//---

function TestMail()  
{
	//$sMsg = SendeMail('bfct1@web.de', 'Test', 'Test');
	 
//	$sMsg = PostMail('a.bruckardt@wuerth-edv.de;bfct1@web.de', "Test's", "Dies ist ein ''Test'' mit einem gaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa aaaaaaaaaaaaaanz langen Text.");
//	$sMsg = PostMail("tbf@spambog.com", "Test's", "Dies ist ein ''Test'' mit einem gaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa aaaaaaaaaaaaaanz langen Text.", "help/S_MyBrokers.pdf");
	$sMsg = PostMail("b.fischer@lampe-schwartze.de", "Test's", "Dies ist ein ''Test'' mit einem gaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa aaaaaaaaaaaaaanz langen Text.", "help/", "S_MyBrokers.pdf");
	if ($sMsg != '') 
	{
	    echo "Mailer Error: " . $sMsg;		
	} 
	else
	{
		echo "Mailversand OK";
	}
	echo "<br>\n";
} // TestMail



//---
//- testtime
//---

function testtime()
{
	//	$aGmtTimes['GmtBoarding'] = '-1.0';
	//	$aGmtTimes['GmtDropoff'] = '1.5';
	//	CalculateTimeDiff('18.12.2012', '17:00', '19.12.2012', '20:00', $aGmtTimes);

	$sBoardingDate	= "15.10.2014";
	$sBoardingTime	= "12:00";
	$sDropOffDate	= "25.10.2014";
	$sDropOffTime	= "12:00";
	printf("sBoardingDate=(%s), sBoardingTime=(%s), sDropOffDate=(%s), sDropOffTime=(%s)<br>\n", $sBoardingDate, $sBoardingTime, $sDropOffDate, $sDropOffTime);

	$aOnBoardTime = CalculateTimeDiff($sBoardingDate, $sBoardingTime, $sDropOffDate, $sDropOffTime);
	DebugArray($aOnBoardTime, "aOnBoardTime");
} // testtime()




function x()
{
	printf("huhu wir sind im x(). Heute mit  .. Nur mal so!<br><br>\n");
//	ProtocN("test: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

		//SendEmailAlert(1, 73, "", "", __FUNCTION__, __LINE__); 			// New Transit
		//SendEmailAlert(2, 73, "", "", __FUNCTION__, __LINE__); 			// Proposal
		//SendEmailAlert(3, 73, "", "", __FUNCTION__, __LINE__); 			// Eta Update
		//SendEmailAlert(4, 73, "", CLIENT_PMSC, __FUNCTION__, __LINE__); 	// New Remark ------- RoleId statt CLIENT_PMSC
		//SendEmailAlert(5, 73, "", "", __FUNCTION__, __LINE__); 			// Concluded by SM
		//SendEmailAlert(6, 73, "", "", __FUNCTION__, __LINE__); 			// Concluded by PMSC
		//SendEmailAlert(7, 73, "", "", __FUNCTION__, __LINE__); 			// Declined by PMSC 
		//SendEmailAlert(8, 73, "", "", __FUNCTION__, __LINE__); 			// Declined by SM
SendEmailAlert(9, 73, "", "", __FUNCTION__, __LINE__); 			// Diverse

} // x()


function y()
{
	$nId = 8;
	$var = GetUserLoginNameById($nId);
	
	ProtocN("test: var", $var, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
} // y()

/* ABLAGE



*/

?>