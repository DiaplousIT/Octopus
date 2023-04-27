<?php


//---------------------------------------------------------------------------
//- Name	:	makeBarChart.php											-
//- Descript:	Erzeugt einen Balken Chart.									-
//-																			-
//-				Chart Aufruf erfolgt z.B.									-
//-					echo "<TD colspan = '4' class='or'> 					-
//-						<img src='makeBarChart.php?B=". $nMenuID ."&c=InvoiceSumChart&f=". $nYearFrom ."&t=". $nYearTo ."' border=0></TD>\n";
//-																			-
//-					Der Parameter 'c' definiert die Funktion, welche fuer	-
//-					jedes Chart expliziet angefertigt werden muss			-
//-																			-
//- created	:	25.07.2017 - B. Fischer										-
//- change	:	19.09.2017 - B. Fischer										-
//-					- GetMrqInvoiceSum4Month()					zugefuegt	-
//-					- GetMrqInvoiceData()						zugefuegt	-
//-					- GetMrqInvoiceSum4Month()					zugefuegt	-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    ----- ConcludeChart Funktionen
    MakeConcludeChart();
    GetConcludeData();
    SetConcludeChartData();

    ----- InvoiceMrqChart Funktionen
    GetMrqInvoiceSum4Month();
    GetMrqInvoiceData();
    GetMrqInvoiceSum4Month();

    ----- InvoiceSumChart Funktionen
    MakeInvoiceVolumeChart();
    GetInvoiceData();
    GetInvoiceSum4Month();

    ----- Chart Funktion
    CreateBarChart();

    */


    require_once('lib/constant.php');                                // Datenbankverbindung aufbauen
    require_once('wuerth.php');                                        // Lib Funktionen
    require_once('lib/functions.php');                                    // Lib Funktionen

    require_once('lib/jpgraph/src/jpgraph.php');                        // Grafik Functions
//require_once ('lib/jpgraph/src/jpgraph_line.php');				// Line Functions
    require_once('lib/jpgraph/src/jpgraph_bar.php');                    // Bar Functions


//DebugArray($_GET, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - _GET", "test.log");	// Debugausgabe des Arrays


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['f']) && $_GET['f'] != "" ? $nYearFrom = SecureInput($_GET['f']) : "";
    isset($_GET['t']) && $_GET['t'] != "" ? $nYearTo = SecureInput($_GET['t']) : "";


    switch ($_GET['c']) {
        case 'ConcludeChart':
            MakeConcludeChart($nYearFrom, $nYearTo, 2);
            break;

        case 'InvoiceMrqChart':
            MakeInvoiceMrqVolumeChart($nYearFrom, $nYearTo, 2);
            break;

        case 'InvoiceSumChart':
            MakeInvoiceVolumeChart($nYearFrom, $nYearTo, 2);
            break;

        default:
            break;
    } // switch()


//---------------------------------------------------------------------------
//-	ConcludeChart
//---


//---------------------------------------------------------------------------
//- Name		:	MakeConcludeChart										-
//- Descript	:	Anzahl Conclude in Bar Chart darstellen					-
//- Args		:	(int) 	 $nYearFrom			- Jahr von					-
//-					(int) 	 $nYearTo			- Jahr bis					-
//-					(int)	 $nAnzTabs			- Anzahl Tabs				-
//- Ret-Values	:	keine (void)											-
//- created		:	25.07.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function MakeConcludeChart($nYearFrom, $nYearTo, $nAnzTabs)
    {
        $nImgSize = 500;                                // Chart groesse
        $aChartConf = [];                            // Chart Konfiguration
        $aChartConf['Groesse'] = $nImgSize;                        // Chart breite (Hoehe 2/3 davon)
        $aChartConf['BalkenWertOn'] = 0;                                // Wert ueber Balken anzeigen
        $aChartConf['Titel'] = "Concluded contracts";            // Chart Titel
        $nDefIdx = 0;                                // Default Index
        $aChartData = [];                            // Chart Datenarray

        $nYearTo == "" || $nYearTo == 0 ? $nYearTo = $nYearFrom : "";

        while ($nYearFrom <= $nYearTo) {
            $aDbData = GetConcludeData($nYearFrom);                        // Chart Daten
            //DebugArray($aDbData, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aDbData", "test.log");	// Debugausgabe des Arrays
            SetConcludeChartData($aChartData, $aDbData, $nDefIdx, $nYearFrom);
            //DebugArray($aChartData, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aChartData", "test.log");	// Debugausgabe des Arrays
            $nYearFrom++;
            $nDefIdx++;
        } // while

        $aChartData[0]['WerteAnz'] = $nDefIdx;

        //DebugArray($aChartConf, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aChartConf", "test.log");	// Debugausgabe des Arrays
        //DebugArray($aChartData, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aChartData", "test.log");	// Debugausgabe des Arrays

        CreateBarChart($aChartConf, $aChartData);                        // Bar Chart erzeugen
    } // MakeConcludeChart()


//---------------------------------------------------------------------------
//- Name		:	GetConcludeData											-
//- Descript	:	Conclude Daten aus DB lesen								-
//- Args		:	(int) 	 $nYearFrom			- Jahr von					-
//- Ret-Values	:	(array)	 $aDbData			- DB Daten					-
//- created		:	25.07.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetConcludeData($nYearFrom)
    {
        $sSql = "	SELECT 		ConcludedByPmsc						AS	Concluded
							, DATE_FORMAT(ConcludedByPmsc, '%Y')		AS	Jahr
							, DATE_FORMAT(ConcludedByPmsc, '%m')		AS	Monat
				FROM 		Contracts
				WHERE		(ConcludedByPmsc IS NOT NULL AND ConcludedBySo IS NOT NULL)
							AND (DATE_FORMAT(ConcludedByPmsc, '%Y') = ".$nYearFrom." AND DATE_FORMAT(ConcludedBySO, '%Y') = ".$nYearFrom.")
						;";
        //ProtocN("makeBarChart: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");

        $db = new db();                                            // Neues DB Objecgt
        $aDbData = $db->GetDBAssoc($sSql);                            // Query
        unset($db);                                                        // DB Object zerstoeren

        return $aDbData;
    } // GetConcludeData()


//---------------------------------------------------------------------------
//- Name		:	SetConcludeChartData									-
//- Descript	:	Conclude Daten aus DB in Array verpacken				-
//- Args		:	(array)	 $aChartData		- Chart Daten (adresse)		-
//-					(array)	 $aDbData			- DB Daten					-
//-					(int)	 $nDefIdx			- Default Index				-
//-					(int) 	 $nYear				- Jahr von					-
//- Ret-Values	:	(array)	 $aChartData		- Chart Daten Array			-
//- created		:	25.07.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function SetConcludeChartData(&$aChartData, $aDbData, $nDefIdx, $nYear)
    {
        $aWert = [];
        $aCounter = [];
        foreach ($aDbData AS $nKey => $aDbEntry) {
            $aCounter[$aDbEntry['Monat']]++;
        } // foreach

        for ($i = 1; $i <= 12; $i++)                                    // Daten auf Monate zuweisen
        {
            $nIdx = sprintf("%02d", $i);
            //ProtocN("StatisticGraph: aCounter[$nIdx]", $aCounter[$nIdx], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $aWert[] = $aCounter[$nIdx] == "" ? 0 : $aCounter[$nIdx];
        } // for

        //DebugArray($aCounter, "StatisticGraph - ". __FUNCTION__ ." - ". __LINE__ ." - aCounter", DEBUG_LOGFILE);	// Debugausgabe des Arrays
        //DebugArray($aWert, "StatisticGraph - ". __FUNCTION__ ." - ". __LINE__ ." - aWert", DEBUG_LOGFILE);	// Debugausgabe des Arrays

        $aChartData[$nDefIdx]['Label'] = $nYear;                        // Label -> Chart Daten
        $aChartData[$nDefIdx]['Werte'] = $aWert;                        // Werte -> Chart Daten

        return $aChartData;                                                // Chart Daten zurueck
    } // SetConcludeChartData()


//---------------------------------------------------------------------------
//-	InvoiceMrqChart
//---


//---------------------------------------------------------------------------
//- Name		:	MakeInvoiceMrqVolumeChart								-
//- Descript	:	MRQ Invoice Summen in Chart darstellen					-
//- Args		:	(int) 	 $nYearFrom			- Jahr von					-
//-					(int) 	 $nYearTo			- Jahr bis					-
//-					(int)	 $nAnzTabs			- Anzahl Tabs				-
//- Ret-Values	:	(array)	 $aChartData		- Chart Daten Array			-
//- created		:	19.09.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function MakeInvoiceMrqVolumeChart($nYearFrom, $nYearTo, $nAnzTabs)
    {
        $nImgSize = 500;                                // Chart groesse
        $aChartConf = [];                            // Chart Konfiguration
        $aChartConf['Groesse'] = $nImgSize;                        // Chart breite (Hoehe 2/3 davon)
        $aChartConf['BalkenWertOn'] = 0;                                // Wert ueber Balken anzeigen
        $aChartConf['Titel'] = "MRQ Invoice volume";                // Chart Titel
        $nDefIdx = 0;                                // Default Index
        $aChartData = [];                            // Chart Datenarray

        $nYearTo == "" || $nYearTo == 0 ? $nYearTo = $nYearFrom : "";

        while ($nYearFrom <= $nYearTo)                                    // Ueber die Jahre
        {
            $aDbData = GetMrqInvoiceData($nYearFrom);                        // Chart Daten
            //DebugArray($aDbData, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aDbData", "test.log");	// Debugausgabe des Arrays

            if ((is_countable($aDbData) ? count(
                    $aDbData
                ) : 0) > 0)                                    // Daten vorhanden
            {
                $aCounter = [];                                    // Array neu anlegen
                $aWert = [];                                    // Array neu anlegen

                foreach ($aDbData AS $nKey => $aDbEntry) {
                    $aCounter[$aDbEntry['Monat']]++;
                } // foreach

                for ($i = 1; $i <= 12; $i++)                            // Daten auf Monate zuweisen
                {
                    $nIdx = sprintf("%02d", $i);
                    //ProtocN("makeBarChart: aCounter[$nIdx]", $aCounter[$nIdx], false, __FUNCTION__, __LINE__, "test.log");
                    $aWert[] = $aCounter[$nIdx] == "" ? 0 : GetMrqInvoiceSum4Month($nYearFrom, $nIdx);
                } // for

                //DebugArray($aCounter, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aCounter", "test.log");	// Debugausgabe des Arrays
                //DebugArray($aWert, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aWert", "test.log");	// Debugausgabe des Arrays

                $aChartData[$nDefIdx]['Label'] = $nYearFrom;            // Label -> Chart Daten
                $aChartData[$nDefIdx]['Werte'] = $aWert;                // Werte -> Chart Daten
            } else {
                $aChartData[$nDefIdx]['Label'] = $nYearFrom;            // Label -> Chart Daten
                $aChartData[$nDefIdx]['Werte'] = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];    // Leere Daten -> Chart Daten
            }

            $nYearFrom++;                                                // Jahr erhoehen
            $nDefIdx++;                                                    // Index erhoehen
        } // while

        //ProtocN("makeBarChart: nDefIdx", $nDefIdx, false, __FUNCTION__, __LINE__, "test.log");
        $aChartData[0]['WerteAnz'] = $nDefIdx;                            // Anzahl Daten Arrays

        CreateBarChart($aChartConf, $aChartData);                        // Bar Chart erzeugen
    } // MakeInvoiceMrqVolumeChart()


//---------------------------------------------------------------------------
//- Name		:	GetMrqInvoiceData										-
//- Descript	:	MRQ Invoice  Daten aus DB lesen							-
//- Args		:	(int) 	 $nYearFrom			- Jahr von					-
//- Ret-Values	:	(array)	 $aDbData			- DB Daten					-
//- created		:	19.09.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetMrqInvoiceData($nYearFrom)
    {
        $sSql = "	SELECT 		InvoiceAmountMrq
							, DATE_FORMAT(Issued, '%m')		AS	Monat
				FROM 		InvoiceFinal
				WHERE		DATE_FORMAT(Issued, '%Y') = ".$nYearFrom." AND DATE_FORMAT(Issued, '%Y') = ".$nYearFrom."
			;";
        //ProtocN("makeBarChart: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");

        $db = new db();                                            // Neues DB Object
        $aDbData = $db->GetDBAssoc($sSql);                            // Query
        unset($db);                                                        // DB Object zerstoeren

        return $aDbData;                                                // Zurueck mit Datenarray
    } // GetMrqInvoiceData()


//---------------------------------------------------------------------------
//- Name		:	GetMrqInvoiceSum4Month									-
//- Descript	:	MRQ Invoice  Summen fuer jeden Monat aus DB lesen		-
//- Args		:	(int) 	 $nYearFrom			- Jahr von					-
//-					(int)	 $nMonth			- Monat						-
//- Ret-Values	:	(int)	 $nInvoiceSum		- Invoice Summe				-
//- created		:	19.09.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetMrqInvoiceSum4Month($nYearFrom, $nMonth)
    {
        $nInvoiceSum = 0;                                                // Summe anlegen

        $sSql = "	SELECT 		SUM(InvoiceAmountMrq)
				FROM 		InvoiceFinal
				WHERE 		DATE_FORMAT(Issued, '%Y') = ".$nYearFrom." AND DATE_FORMAT(Issued, '%m') = ".$nMonth."
			;";
        //ProtocN("makeBarChart: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");

        $db = new db();                                            // Neues DB Object
        $aDbData = $db->GetSqlValue($sSql, $nInvoiceSum);                // Query
        unset($db);                                                        // DB Object zerstoeren

        return $nInvoiceSum;                                            // Summe zurueck
    } // GetMrqInvoiceSum4Month()


//---------------------------------------------------------------------------
//-	InvoiceSumChart
//---


//---------------------------------------------------------------------------
//- Name		:	MakeInvoiceVolumeChart									-
//- Descript	:	Invoice Summen in Chart darstellen						-
//- Args		:	(int) 	 $nYearFrom			- Jahr von					-
//-					(int) 	 $nYearTo			- Jahr bis					-
//-					(int)	 $nAnzTabs			- Anzahl Tabs				-
//- Ret-Values	:	(array)	 $aChartData		- Chart Daten Array			-
//- created		:	25.07.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function MakeInvoiceVolumeChart($nYearFrom, $nYearTo, $nAnzTabs)
    {
        $nImgSize = 500;                                // Chart groesse
        $aChartConf = [];                            // Chart Konfiguration
        $aChartConf['Groesse'] = $nImgSize;                        // Chart breite (Hoehe 2/3 davon)
        $aChartConf['BalkenWertOn'] = 0;                                // Wert ueber Balken anzeigen
        $aChartConf['Titel'] = "Invoice volume total";            // Chart Titel
        $nDefIdx = 0;                                // Default Index
        $aChartData = [];                            // Chart Datenarray

        $nYearTo == "" || $nYearTo == 0 ? $nYearTo = $nYearFrom : "";

        while ($nYearFrom <= $nYearTo)                                    // Ueber die Jahre
        {
            $aDbData = GetInvoiceData($nYearFrom);                        // Chart Daten
            //DebugArray($aDbData, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aDbData", "test.log");	// Debugausgabe des Arrays

            if ((is_countable($aDbData) ? count(
                    $aDbData
                ) : 0) > 0)                                    // Daten vorhanden
            {
                $aCounter = [];                                    // Array neu anlegen
                $aWert = [];                                    // Array neu anlegen

                foreach ($aDbData AS $nKey => $aDbEntry) {
                    $aCounter[$aDbEntry['Monat']]++;
                } // foreach

                for ($i = 1; $i <= 12; $i++)                            // Daten auf Monate zuweisen
                {
                    $nIdx = sprintf("%02d", $i);
                    //ProtocN("makeBarChart: aCounter[$nIdx]", $aCounter[$nIdx], false, __FUNCTION__, __LINE__, "test.log");
                    $aWert[] = $aCounter[$nIdx] == "" ? 0 : GetInvoiceSum4Month($nYearFrom, $nIdx);
                } // for

                //DebugArray($aCounter, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aCounter", "test.log");	// Debugausgabe des Arrays
                //DebugArray($aWert, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aWert", "test.log");	// Debugausgabe des Arrays

                $aChartData[$nDefIdx]['Label'] = $nYearFrom;            // Label -> Chart Daten
                $aChartData[$nDefIdx]['Werte'] = $aWert;                // Werte -> Chart Daten
            } else {
                $aChartData[$nDefIdx]['Label'] = $nYearFrom;            // Label -> Chart Daten
                $aChartData[$nDefIdx]['Werte'] = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];    // Leere Daten -> Chart Daten
            }

            $nYearFrom++;                                                // Jahr erhoehen
            $nDefIdx++;                                                    // Index erhoehen
        } // while

        //ProtocN("makeBarChart: nDefIdx", $nDefIdx, false, __FUNCTION__, __LINE__, "test.log");
        $aChartData[0]['WerteAnz'] = $nDefIdx;                            // Anzahl Daten Arrays

        CreateBarChart($aChartConf, $aChartData);                        // Bar Chart erzeugen
    } // MakeInvoiceVolumeChart()


//---------------------------------------------------------------------------
//- Name		:	GetInvoiceData											-
//- Descript	:	Invoice  Daten aus DB lesen								-
//- Args		:	(int) 	 $nYearFrom			- Jahr von					-
//- Ret-Values	:	(array)	 $aDbData			- DB Daten					-
//- created		:	25.07.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetInvoiceData($nYearFrom)
    {
        $sSql = "	SELECT 		GrandTotal
							, DATE_FORMAT(Issued, '%m')		AS	Monat
				FROM 		InvoiceFinal
				WHERE		DATE_FORMAT(Issued, '%Y') = ".$nYearFrom." AND DATE_FORMAT(Issued, '%Y') = ".$nYearFrom."
			;";
        //ProtocN("makeBarChart: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");

        $db = new db();                                            // Neues DB Object
        $aDbData = $db->GetDBAssoc($sSql);                            // Query
        unset($db);                                                        // DB Object zerstoeren

        return $aDbData;                                                // Zurueck mit Datenarray
    } // GetInvoiceData()


//---------------------------------------------------------------------------
//- Name		:	GetInvoiceSum4Month										-
//- Descript	:	Invoice  Summen fuer jeden Monat aus DB lesen			-
//- Args		:	(int) 	 $nYearFrom			- Jahr von					-
//-					(int)	 $nMonth			- Monat						-
//- Ret-Values	:	(int)	 $nInvoiceSum		- Invoice Summe				-
//- created		:	25.07.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetInvoiceSum4Month($nYearFrom, $nMonth)
    {
        $nInvoiceSum = 0;                                                // Summe anlegen

        $sSql = "	SELECT 		SUM(GrandTotal)
				FROM 		InvoiceFinal
				WHERE 		DATE_FORMAT(Issued, '%Y') = ".$nYearFrom." AND DATE_FORMAT(Issued, '%m') = ".$nMonth."
			;";
        //ProtocN("makeBarChart: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");

        $db = new db();                                            // Neues DB Object
        $aDbData = $db->GetSqlValue($sSql, $nInvoiceSum);                // Query
        unset($db);                                                        // DB Object zerstoeren

        return $nInvoiceSum;                                            // Summe zurueck
    } // GetInvoiceSum4Month()


//---------------------------------------------------------------------------
//-	Chart Funktion
//---


//---------------------------------------------------------------------------
//- Name		:	CreateBarChart											-
//- Descript	:	Chart erzeugen											-
//- Args		:	(array)	 $aChartConf		- Chart Config Daten		-
//-					(array)	 $aChartData		- Chart Daten 				-
//- Ret-Values	:	keine (void)											-
//- created		:	25.07.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function CreateBarChart($aChartConf, $aChartData)
    {
        $aPlotListe = [];
        $aBalkenfarbe = ['darkblue', 'darkred', 'darkgreen', 'cyan', 'red'];    // Farbe fuer 5 Balken

        $aChartConf['Groesse'] == 0 ? $aChartConf['Groesse'] = 600 : "";    // Chart breite (Hoehe 2/3 davon)
        $aChartConf['Rahmenfarbe'] == "" ? $aChartConf['Rahmenfarbe'] = "gray" : "";    // Chart Rahmenfarbe
        $aChartConf['Rahmenbreite'] == 0 ? $aChartConf['Rahmenbreite'] = 1 : "";    // Chart Rahmenbreite
        $aChartConf['Fensterfarbe'] == "" ? $aChartConf['Fensterfarbe'] = "gray" : "";    // Chart Fensterfarbe
        $aChartConf['Balkenhintergrund'] == "" ? $aChartConf['Balkenhintergrund'] = "white" : "";    // Chart Fensterfarbe
        $aChartConf['Titel'] == "" ? $aChartConf['Titel'] = "-" : "";    // Chart Titel
        $aChartConf['Titelfarbe'] == "" ? $aChartConf['Titelfarbe'] = "#AA0000" : "";    // Chart Titelfarbe
        $aChartConf['TitelFont'] == "" ? $aChartConf['TitelFont'] = FF_DV_SANSSERIF : "";    // Chart Titel Schriftart
        $aChartConf['TitelWeight'] == "" ? $aChartConf['TitelWeight'] = FS_BOLD : "";    // Chart Titel Schrifttyp
        $aChartConf['TitelSize'] == "" ? $aChartConf['TitelSize'] = 14 : "";    // Chart Titel Schriftgroesse

        $aChartConf['Subtitel'] == "" ? $aChartConf['Subtitel'] = '' : "";    // Chart Subtitel
        $aChartConf['Subtitelfarbe'] == "" ? $aChartConf['Subtitelfarbe'] = "black" : "";    // Chart Titelfarbe
        $aChartConf['xAchseTitel'] == "" ? $aChartConf['xAchseTitel'] = "" : "";    // Beschriftung X Achse
        $aChartConf['xTitelfarbe'] == "" ? $aChartConf['xTitelfarbe'] = "black" : "";    // X Achse Titelfarbe
        $aChartConf['xLinienfarbe'] == "" ? $aChartConf['xLinienfarbe'] = "darkblue" : "";    // X Achse Linienfarbe
        $aChartConf['xTextfarbe'] == "" ? $aChartConf['xTextfarbe'] = "black" : "";    // X Achse Textfarbe
        $aChartConf['yAchseTitel'] == "" ? $aChartConf['yAchseTitel'] = "" : "";    // Beschriftung Y Achse
        $aChartConf['yTitelfarbe'] == "" ? $aChartConf['yTitelfarbe'] = "black" : "";    // Y Achse Titelfarbe
        $aChartConf['yLinienfarbe'] == "" ? $aChartConf['yLinienfarbe'] = "darkblue" : "";    // Y Achse Linienfarbe
        $aChartConf['yTextfarbe'] == "" ? $aChartConf['yTextfarbe'] = "black" : "";    // Y Achse Textfarbe
        $aChartConf['yHilfsLinienfarbe'] == "" ? $aChartConf['yHilfsLinienfarbe'] = "gray" : "";    // Y Achse Hilfslinienfarbe
        $aChartConf['LegendFarbe'] == "" ? $aChartConf['LegendFarbe'] = "black" : "";    // Legende Schriftfarbe
        $aChartConf['BalkenWertOn'] == 1 ? $aChartConf['BalkenWertOn'] = 1 : $aChartConf['BalkenWertOn'] = 0;    // Wert Ueber Balken anzeigen
        //$aChartConf['LegendBgFarbe']		== ""	? $aChartConf['LegendBgFarbe']		= ""				: "";	// Legende Hintergrundfarbe

        $gDateLocale = new DateLocale();
        $a = $aChartConf['yTickLabel'] == "" ? $aChartConf['yTickLabel'] = $gDateLocale->GetShortMonth(
        ) : $aChartConf['yTickLabel'];    // Y Achse Spaltenbeschriftung

        //DebugArray($aChartConf, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aChartConf", "test.log");	// Debugausgabe des Arrays
        //DebugArray($aChartData, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aChartData", "test.log");	// Debugausgabe des Arrays


//---
//- Grafik Hinweis auf fehlende Daten
//---

        if (empty($aChartData)) {
            $data = [0];
            $graph = new Graph(250, 60, 'auto');
            $graph->SetScale("textlin");
            $graph->SetShadow('gray', 2);
            $graph->SetColor('gray');
            $graph->img->SetMargin(20, 10, 20, 30);
            $graph->SetMarginColor('gray');
            $graph->yaxis->SetColor('gray', 'gray');
            $graph->xaxis->SetColor('gray', 'gray');
            $graph->ygrid->SetColor('gray');
            $bar1 = new BarPlot($data);
            $graph->title->Set("No Data for Chart Available!");
            $graph->title->SetFont(FF_FONT2, FS_BOLD);
            $graph->Add($bar1);
            $graph->Stroke();

            return;
        }


//---
//- Chartfenster
//---
        $graph = new Graph(
            $aChartConf['Groesse'], ($aChartConf['Groesse'] / 3) * 2, 'auto'
        );                        // Chartgroesse breite, hoehe (2/3 breite)
        $graph->SetFrame(
            true,
            $aChartConf['Rahmenfarbe'],
            $aChartConf['Rahmenbreite']
        );                            // Grafikfensterrahmen farbe, Linienstaeke
        $graph->SetMarginColor(
            $aChartConf['Fensterfarbe']
        );                                                        // Rahmenhintergrund
        $graph->SetColor(
            $aChartConf['Balkenhintergrund']
        );                                                            // Balkenhintergrund
        $graph->SetScale(
            "textlin"
        );                                                                                // Grafik Scale
        $graph->img->SetMargin(
            60,
            30,
            50,
            90
        );                                                                        // Raender l,r,o,unten
        $graph->title->Set(
            $aChartConf['Titel']
        );                                                                    // Grafikheadline
        $graph->title->SetColor(
            $aChartConf['Titelfarbe']
        );                                                            // Titelfarbe
        $graph->title->SetFont(
            $aChartConf['TitelFont'],
            $aChartConf['TitelWeight'],
            $aChartConf['TitelSize']
        );    // Titel Font
        $graph->subtitle->Set(
            $aChartConf['Subtitel']
        );                                                                // Subheadline
        $graph->subtitle->SetColor(
            $aChartConf['Subtitelfarbe']
        );                                                    // Subtitelfarbe


//---
//- X-Achse (Horizontal)
//---
        $graph->xaxis->title->Set($aChartConf['xAchseTitel']);                                // X Achsen Headline
        $graph->xaxis->title->SetColor(
            $aChartConf['xTitelfarbe']
        );                            // X Achsen Headline Farbe
        $graph->xaxis->title->SetFont(FF_FONT2, FS_BOLD);                                    // Headline Font
        $graph->xaxis->SetColor(
            $aChartConf['xLinienfarbe'],
            $aChartConf['xTextfarbe']
        );    // X Achse Linienfarbe, Textfarbe
        //$a = $gDateLocale->GetShortMonth();												// GetShortMonth() = kurze Monate, GetMonth() = lange Monatsnamen
        $graph->xaxis->SetTickLabels($a);                                                    // X Achsenbeschriftung
        //$graph->xaxis->SetLabelAngle(50);													// Wert Schraeglage


//---
//- Y-Achse (Vertikal)
//---
        $graph->yaxis->title->Set($aChartConf['yAchseTitel']);                                // Y Achsen Headline
        $graph->yaxis->title->SetColor(
            $aChartConf['yTitelfarbe']
        );                            // Y Achsen Headline Farbe
        $graph->yaxis->title->SetFont(FF_FONT2, FS_BOLD);                                    // Headline Font
        $graph->yaxis->scale->SetGrace(
            20
        );                                                    // Abstand Balken zum oberen Anschlag
        $graph->yaxis->SetColor(
            $aChartConf['yLinienfarbe'],
            $aChartConf['yTextfarbe']
        );    // Y Achse Linienfarbe, Textfarbe
        $graph->ygrid->SetColor($aChartConf['yHilfsLinienfarbe']);                            // Hilfslinien waagerecht

        //	$graph->legend->Pos(0.5, 0.95, 'center', 'bottom');				// Legende Positionierung
        $graph->legend->SetLayout(LEGEND_HOR);                                // Legende Layout Horizontal
        $graph->legend->SetColor($aChartConf['LegendFarbe']);                // Legende Schriftfarbe
        $graph->legend->SetFont(FF_FONT1, FS_NORMAL);                        // Legende Font
        //	$graph->legend->SetFillColor ($aChartConf['LegendBgFarbe']);	// Legende Feldhintergrund


//---
//- Balken erzeugen
//---
        foreach ($aChartData AS $nKey => $aDataEntry) {
            //	DebugArray($aDataEntry, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aDataEntry", "test.log");	// Debugausgabe des Arrays
            //	DebugArray($aDataEntry['Werte'], "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aDataEntry['Werte']", "test.log");	// Debugausgabe des Arrays
            //	ProtocN("makeBarChart: aDataEntry['Werte']", $aDataEntry['Werte'], false, __FUNCTION__, __LINE__, "test.log");

            if (($nKey >= $aChartData[0]['WerteAnz']) ||                // Nur Anzahl Array
                ($nKey >= 5))                                            // 	und max  n  anzeigen
            {
                break;
            }                                                    // foreach beenden


//---
// Balken
//---
//		$$pPlot = "Plot".$nKey;										// Plot Variable erzeugen
            ${$pPlot} = new BarPlot($aDataEntry['Werte']);                // Werte in Balken plotten
//		$$pPlot->SetFillColor('darkblue');							// Balkenfarbe
            ${$pPlot}->SetFillGradient(
                "".$aBalkenfarbe[$nKey].":0.9",
                "".$aBalkenfarbe[$nKey].":1.85",
                GRAD_LEFT_REFLECTION
            );    // Balkenfarbe Gradiant
            ${$pPlot}->SetColor(
                'gray'
            );                                    // Farbe fuer Linie zwischen Balken und Balkenschatten
            ${$pPlot}->SetWidth(
                10
            );                                        // Balkenbreite in px. wobei 0.x automatische Breite bewirkt
//		$$pPlot->SetShadow('darkgray');								// Balkenschattenfarbe


//---
//- Legende
//---
            ${$pPlot}->SetLegend($aChartData[$nKey]['Label']);            // Legende Balken

            $aPlotListe[] = ${$pPlot};                                    // Plot in Array einbinden
        } // foreach


//---
//- Chart anzeigen
//---
        //DebugArray($aPlotListe, "makeBarChart - ". __FUNCTION__ ." - ". __LINE__ ." - aPlotListe", "test.log");	// Debugausgabe des Arrays
        $gbplot = new GroupBarPlot($aPlotListe);                        // Balken gruppieren
        $graph->Add($gbplot);                                            // Balken hinzufuegen

        if ($aChartConf['BalkenWertOn'] == 1)                            // Wert ueber Balken anzeigen ?
        {
            foreach ($aPlotListe AS $aPlotEntry) {
                $aPlotEntry->value->Show();                                // Wert ueber Balken anzeigen
                $aPlotEntry->value->SetColor('black', 'black');            // Value Farbe. +Wert -Wert
                $aPlotEntry->value->SetFormat('%2d');                    // '%d' %01.2f Wert ueber Balken formatieren
//			$$pPlot->value->SetFont(FF_ARIAL,FS_BOLD,6);
                $aPlotEntry->value->SetAngle(90);                        // Winkel der Value Beschriftung
//			$$pPlot->value->SetFormatCallback('FormatSum');
            } // foreach
        }

        $graph->Stroke();                                                // Grafik ausgeben
    } // CreateBarChart()

    function FormatSum($nSum)
    {
        ProtocN("makeBarChart: nSum", $nSum, false, __FUNCTION__, __LINE__, "test.log");

        return number_format($nSum);
    }

?>