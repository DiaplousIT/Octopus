<?php

//---------------------------------------------------------------------------
//- Name	:	ContractPrint.php											-
//- Descript:	Contract Drucken											-
//- created	:	 4.07.2013 - B. Fischer										-
//- change	:	15.11.2013 - B. Fischer										-
//-					- ContractPrintAuswahl() zugefuegt						-
//-						Drucken des PDF Formulars oder Anzeige mit Auswahl	-
//-							des Druckformulars								-
//-				14.03.2014 - B. Fischer										-
//-					- $nType Term_1 - 3 zugefuegt							-
//-					- Checkbox fuer eigene Terms zugefuegt + Files fuer		-
//-						PDF Druck verkettet									-
//-				19.03.2014 - B. Fischer										-
//-					- MRQ Guardcon 'Guardcon2'				zugefuegt		-
//-					- ContractPrintAuswahl()				geaendert		-
//-																			-
//-				14.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				 5.02.2015 - B. Fischer										-
//-					- Amended Files in Druckauswahl eingebunden				-
//-					- ContractPrintAuswahl()				geaendert		-
//-				26.01.2018 - B. Fischer										-
//-					- ContractPrintAuswahl()				geaendert		-
//-				 1.07.2019 - B. Fischer										-
//-					- $nWaIoRegion zugefuegt								-
//-					- ContractPrintAuswahl()				geaendert		-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    ContractPrintAuswahl();
    GetTermFileName();
    */

    require_once('lib/constant.php');                                // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                    // Lib Funktionen
    require_once('lib/functions.php');                                    // Lib Funktionen
    require_once('lib/ContractDetailsFunctions.php');                    // Lib Funktionen fuer Contract Details
    require_once('lib/fpdf/fpdf.php');
    require_once('lib/fpdi/fpdi.php');
    require_once('lib/cl_ContractDetailsPdf.php');                        // Klasse PDF fuer Contract Details

    $bSqlExecAUS = false;                                                // speichern der Datensaetze (Global)

// ShowGET();
// ShowPOST();


//---
//- Vars belegen
//---
    $aBerechtigung = $_SESSION['Auth'];                            // Berechtigungsarray
    $nMenuID = $_GET['B'];                                    // MenuID
    $nBerID = -1;                                            // BerechtigungsID
    $sName = "ContractPrint";                                // Name HTML Funktion
    $sHelpFile = "ContractPrint";                                // Hilfedatei
    $sOriginalFile = basename(__FILE__);                            // Original Filename
    $sMode = $_GET['mode'];                                // Modus uebernehmen
    $nContractRefId = $_GET['key'];                                    // Datensatznummer
    $sTitle = "Contract Print";                                // Fenstertitel
    $nDefIdx = 1;                                            // Default Index
    $nType = 0;                                            // Druckausgabe Typ
    $sMsg = "";                                            // Fehlernachrichten


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }


//---
//- Userdaten festhalten
//---
    $sRoleId = $_SESSION['Role'];                                    // Role ID merken


//---
//- HTML Ueberparameter auswerten
//---
//$sMode == "print" ? $bPdf	 = true			: $bPdf  = false;

    isset($_GET['CoId']) && $_GET['CoId'] != "" ? $sCoId = $_GET['CoId'] : "";
    isset($_GET['li']) && $_GET['li'] != "" ? $nList = $_GET['li'] : $nList = 0;
    isset($_GET['cl']) && $_GET['cl'] == "0" ? $bBack = false : $bBack = true;
    isset($_GET['t']) && $_GET['t'] != "" ? $nType = $_GET['t'] : $nType = 0;

    isset($_POST['Guardcon']) && $_POST['Guardcon'] != "" ? $nType = SecureInput($_POST['Guardcon']) : "";
    isset($_POST['Guardcon2']) && $_POST['Guardcon2'] != "" ? $nType = 1 : "";
    isset($_POST['Term_1']) && $_POST['Term_1'] != "" ? $nType = SecureInput($_POST['Term_1']) : "";
    isset($_POST['Term_2']) && $_POST['Term_2'] != "" ? $nType = SecureInput($_POST['Term_2']) : "";
    isset($_POST['Term_3']) && $_POST['Term_3'] != "" ? $nType = SecureInput($_POST['Term_3']) : "";
    isset($_POST['Term_WA']) && $_POST['Term_WA'] != "" ? $nType = SecureInput($_POST['Term_WA']) : "";
    isset($_POST['Screenshot']) && $_POST['Screenshot'] != "" ? $nType = SecureInput($_POST['Screenshot']) : "";
    isset($_POST['Specific']) && $_POST['Specific'] != "" ? $nType = SecureInput($_POST['Specific']) : "";
    isset($_POST['AmendedGuardcon']) && $_POST['AmendedGuardcon'] != "" ? $nType = SecureInput(
        $_POST['AmendedGuardcon']
    ) : "";
    isset($_POST['AmendedRuf']) && $_POST['AmendedRuf'] != "" ? $nType = SecureInput($_POST['AmendedRuf']) : "";
    isset($_POST['AmendedSop']) && $_POST['AmendedSop'] != "" ? $nType = SecureInput($_POST['AmendedSop']) : "";
    isset($_POST['AmendedAny']) && $_POST['AmendedAny'] != "" ? $nType = SecureInput($_POST['AmendedAny']) : "";
    isset($_POST['Notice']) && $_POST['Notice'] != "" ? $nType = SecureInput($_POST['Notice']) : "";

    $nWaIoRegion = GetOceanRegionByContractId($nContractRefId);            // Ocean Region aus Contract lesen

//ProtocN("ContractPrint: nContractRefId", $nContractRefId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//ProtocN("ContractPrint: nWaIoRegion", $nWaIoRegion, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- JavaScript
//---
    $sJs = "

			function ContractPrintClose()
			{
				window.close();
			} // LastActionClose()


			function PrintContractSelection(Dieses)
			{
				var zaehler = 0;

				with (Dieses.form)
				{
					for (var i = 0; i < elements.length; i++)
					{
						if ((elements[i].type == 'checkbox') && (elements[i].checked == true))
							zaehler++;
					} // for
				}
				//alert('1: zaehler=('+zaehler+')');

				if (document.getElementById('Screenshot').checked == true)
				{
					//alert('print screen');
					zaehler--;
					window.opener.print();
				}

				//alert('2: zaehler=('+zaehler+')');

				if (zaehler > 0)
				{
					document.data.action='ContractPrint.php?B=".$nMenuID."&mode=print&cl=0&CoId=".$sCoId."&key=".$nContractRefId."&li=".$nList."';
					document.data.submit();
				}
				else
					window.close();
			} // SetLastActionSeen()

		";


    if (($nType == 0) ||                                                // Druckauswahl anzeigen
        ($nType == "")) {
//---
//- HTML Header Bereich erzeugen
//---
        HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);    // HTML Header aufbauen (lib)
        HtmlBody(
            $aBerechtigung,
            $nBerID,
            $nMenuID,
            $sName,
            $sTitle,
            $sOriginalFile,
            $sMode,
            $sHelpFile,
            $sMsg,
            "",
            "",
            "",
            "",
            "",
            "",
            100
        );


//---
//- Menu Eigener Daten-/Tabellenbereich 
//---
        ContractPrintAuswahl($aBerechtigung, $nBerID, $nMenuID, $nContractRefId, $sRoleId, $nList, $nWaIoRegion);


//---
//- HTML Foot Bereich erzeugen
//---
        HtmlBodyFoot($sName);                                            // HTML Bodyende (lib)
        HtmlFoot($sName);                                                // HTML Seitenende (lib)
    } else                                                                // PDF Ausgabe
    {
        $nSpecific = 0;                                        // Druck Specific Modification default AUS
        $nNotice = 0;                                        // Druck Notice History default AUS
        $n1st = 0;                                        // 1st Print
        $sPath = "Documents/tmp/";                            // PDF Pfad
        $sAfPath = "uploads/Contracts/".$nContractRefId."/terms/";        // Amended Files Pfad
        $sFileName = GetUniqueFile($sPath, "CP.PDF");            // Eindeutigen PDF Filenamen erzeugen
        $aFiles = [];                                    // File Array zum Verketten

        $pdf = new PDF_CP();                                            // Pointer PDF

        if (isset($_POST['Guardcon']) && $_POST['Guardcon'] != "")    // Guardcon Page 1
        {
            CreateContractPrintPdf($pdf, $sCoId, $nContractRefId);        // Contract Print aufrufen
            $n1st = true;
        }

        if (isset($_POST['Specific']) && $_POST['Specific'] != "") {
            $nSpecific = 1;
        }                                                // Specific Modification EIN

        if (isset($_POST['Notice']) && $_POST['Notice'] != "") {
            $nNotice = 1;
        }                                                // Notice History EIN

        if (($nSpecific == 1) ||                                        // Specific Notifications
            ($nNotice == 1))                                            //	 oder Notice
        {
            CreateContractDetailsPdf($pdf, $nContractRefId, 0, 1, 0, $nSpecific, 0, $nNotice);    // PDF erzeugen
            $n1st = true;
        }

        if ($n1st == true) {
            $sSaveFileName = zeigePdf($pdf, "", 0, $sFileName, true);    // Tempfile erzeugen
            //protocPdf("sSaveFileName", $sSaveFileName);
            $sSaveFileName != "" ? $aFiles[] = $sSaveFileName : "";        // Tempfile -> zu verketten
        }

        //ProtocN("ContractPrint: (_POST['Guardcon2']", SecureInput($_POST['Guardcon2']), false, __FUNCTION__, __LINE__, "test.log");

        if (isset($_POST['Guardcon2']) && $_POST['Guardcon2'] != "") {
            $aFiles[] = SecureInput($_POST['Guardcon2']);
        }

        //DebugArray($aFiles, "ContractPrint - ContractPrintAuswahl - ". __FUNCTION__ ." - ". __LINE__ ." - aFiles", "test.log");	// Debugausgabe des Arrays

        $aContractData = GetContractDataById($nContractRefId);
        //DebugArray($aContractData, "ContractPrint - ContractPrintAuswahl - ". __FUNCTION__ ." - ". __LINE__ ." - aContractData", "test.log");	// Debugausgabe des Arrays


//---
//- TERMS
//---
        if ($nWaIoRegion == WESTAFRICA)                                    // Westafrica Terms
        {
            //ProtocN("ContractPrint: Westafrika", "---", false, __FUNCTION__, __LINE__, "test.log");
            $sTermName = "Term_WA";                                        // Term Name

            if (isset($_POST[$sTermName]) && $_POST[$sTermName] != "")    // Termname vorhanden
            {
                $sTermFeldName = "PmscTermsId";                            // Feldnamen erzeugen
                $nTermId = $aContractData[$nDefIdx][$sTermFeldName];    // TermID ermitteln
                $aTerms = $nTermId != "" ? GetTermsById($nTermId) : [];    // Meine Terms aus DB lesen

                if ((is_countable($aTerms) ? count(
                        $aTerms
                    ) : 0) > 0)                                    // Term vorhanden
                {
                    $aFiles[] = $aTerms[$nDefIdx]['path'].$aTerms[$nDefIdx]['filename'];
                }    // Term File uebernehmen
            }
        } else                                                            // Alle anderen Terms (IndianOcean)
        {
            for ($nTermNr = 1; $nTermNr <= 3; $nTermNr++)                // Alle Terms durchlaufen
            {
                $sTermName = "Term_".$nTermNr;                            // Term Name festlegen
                //ProtocN("ContractPrint: sTermName", $sTermName, false, __FUNCTION__, __LINE__, "test.log");

                if (isset($_POST[$sTermName]) && $_POST[$sTermName] != "")    // Termname vorhanden
                {
                    $sTermFeldName = "MrqTermsID".$nTermNr;                            // Feldnamen erzeugen
                    $nTermId = $aContractData[$nDefIdx][$sTermFeldName];            // TermID ermitteln
                    $aTerms = $nTermId != "" ? GetTermsById($nTermId) : [];    // Meine Terms aus DB lesen

                    if ($nTermId > 0)                                    // Term ID vorhanden
                    {
                        $aFiles[] = $aTerms[$nDefIdx]['path'].$aTerms[$nDefIdx]['filename'];
                    }    // Term File uebernehmen
                }
            } // for
        }

        if (isset($_POST['AmendedGuardcon']) && $_POST['AmendedGuardcon'] != "")    // Amended Guardcon
        {
            $aFiles[] = $sAfPath.$aContractData[$nDefIdx]['AmendedGuardcon'];
        }            // File anhaengen

        if (isset($_POST['AmendedRuf']) && $_POST['AmendedRuf'] != "")                // Amended RUF
        {
            $aFiles[] = $sAfPath.$aContractData[$nDefIdx]['AmendedRuf'];
        }                // File anhaengen

        if (isset($_POST['AmendedSop']) && $_POST['AmendedSop'] != "")                // Amended SOP
        {
            $aFiles[] = $sAfPath.$aContractData[$nDefIdx]['AmendedSop'];
        }                // File anhaengen

        if (isset($_POST['AmendedAny']) && $_POST['AmendedAny'] != "")                // Amended Any
        {
            $aFiles[] = $sAfPath.$aContractData[$nDefIdx]['AmendedAny'];
        }                // File anhaengen

        //DebugArray($aFiles, "ContractPrint - ContractPrintAuswahl - aFiles", "test.log");

        $pdf = new cp_concat_pdf();
        $pdf->setFiles($aFiles);                                    // File Array erzeugen
        $pdf->concat("cp");                                            // PDF aneinanderhaengen
        $pdf->Output();                                                // PDF anzeigen
        unlink($sSaveFileName);                                        // Temp File loeschen
    }


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	ContractPrintAuswahl									-
//- Descript	:	Ausgabe der Druckauswahl. Selektion ueber Checkboxen	-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(int)  	 $nContractRefId	- Contract Ref ID			-
//-					(string) $sRoleId			- Role ID					-
//-					(int)	 $nList				- Listenart					-
//-					(int)	 $nWaIoRegion		- Ocean Region				-
//- Ret-Values	:	keine (void)											-
//- created		:	15.11.2013 - B. Fischer									-
//- change		:	14.03.2014 - B. Fischer									-
//-						- Block 'Terms' (eigene Terms) zugefuegt			-
//-					19.03.2014 - B. Fischer									-
//-						- MRQ Guardcon (ohne Seite 1) zugefuegt				-
//-					 5.02.2015 - B. Fischer									-
//-						- Amended Files angebunden							-
//-					26.01.2018 - B. Fischer									-
//-						- IsWithoutPmsc() eingebunden						-
//-					 1.07.2019 - B. Fischer									-
//-						- $nWaIoRegion zugefuegt							-
//---------------------------------------------------------------------------

    function ContractPrintAuswahl($aBerechtigung, $nBerID, $nMenuID, $nContractRefId, $sRoleId, $nList, $nWaIoRegion)
    {
        $nAnzTabs = 8;
        $nDefIdx = 1;
        $sTermFileName = "";
//	$nType = 0;	

        $nCtrWithoutPmsc = IsWithoutPmsc($sRoleId, 0, $nContractRefId);    // Mit / Ohne Pmsc Beteiligung
        //ProtocN("ContractPrint: nCtrWithoutPmsc", $nCtrWithoutPmsc, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $aContractData = GetContractDataById($nContractRefId);
        //DebugArray($aContractData, "ContractPrint - ". __FUNCTION__ ." - ". __LINE__ ." - aContractData", DEBUG_LOGFILE);	// Debugausgabe des Arrays

        HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "CancelBlock");
        HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");                    // Leere Tabs

        if ($nWaIoRegion != WESTAFRICA) {

//---
//- Guardcon1
//---
            if ($nCtrWithoutPmsc == 0)                                    // Mit PMSC + Abrechnung
            {
                HtmlTrOpen();                                            // TR oeffnen
                HtmlMakeLabel("MRQ Guardcon Page 1 Plus Price Agreement", "ohne_rahmen text_norm", "", 3);
                echo "<TD class='ohne_rahmen'><input type='checkbox' name='Guardcon' id='Guardcon' value='1'></TD>\n";
                HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");                // Leere Tabs
                HtmlTrClose();                                            // TR Schliessen
            }


//---
//- Guardcon ohne Seite 1
//---
            if ($nCtrWithoutPmsc == 0)                                    // Mit PMSC + Abrechnung
            {
                $sTermFileName = GetTermFileName("GTM", 4);                // Term Name holen

                if ($sTermFileName != "")                                // Term Name vorhanden ?
                {
                    HtmlTrOpen();                                        // TR oeffnen
                    HtmlMakeLabel("MRQ Guardcon", "ohne_rahmen text_norm", "", 3);
                    echo "<TD class='ohne_rahmen'><input type='checkbox' name='Guardcon2' id='Guardcon2' value='".$sTermFileName."'></TD>\n";
                    HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");            // Leere Tabs
                    HtmlTrClose();                                        // TR Schliessen
                }
            }


//---
//- Terms
//---
            for ($nTermNr = 2; $nTermNr <= 3; $nTermNr++)                // Terms durchlaufen
            {
                $sTermFeldName = "MrqTermsID".$nTermNr;                    // Feldnamen erzeugen
                $nTermId = $aContractData[$nDefIdx][$sTermFeldName];    // TermID ermitteln
                $aTerms = $nTermId != "" ? GetTermsById($nTermId) : []; // Meine Terms aus DB lesen

                if ($nTermId > 0)                                        // Term vorhanden
                {
                    HtmlTrOpen();                                        // TR oeffnen
                    HtmlMakeLabel($aTerms[$nDefIdx]['ButtonText'], "ohne_rahmen text_norm", "", 3);
                    echo "<TD class='ohne_rahmen'><input type='checkbox' name='Term_".$nTermNr."' id='Term_".$nTermNr."' value='".$nTermId."'></TD>\n";
                    HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");            // Leere Tabs
                    HtmlTrClose();                                        // TR Schliessen
                }
            } // for
        } else                                                            // West africa contract
        {
            $sTermFeldName = "PmscTermsId";                                // Feldnamen erzeugen
            $nTermId = $aContractData[$nDefIdx][$sTermFeldName];        // TermID ermitteln
            $aTerms = GetTermsById($nTermId);                            // Meine Terms aus DB lesen
            //DebugArray($aTerms, "ContractPrint - ". __FUNCTION__ ." - ". __LINE__ ." - aTerms", DEBUG_LOGFILE);	// Debugausgabe des Arrays

            if ((is_countable($aTerms) ? count(
                    $aTerms
                ) : 0) > 0)                                        // Term vorhanden
            {
                HtmlTrOpen();                                            // TR oeffnen
                HtmlMakeLabel($aTerms[$nDefIdx]['ButtonText'], "ohne_rahmen text_norm", "", 3);
                echo "<TD class='ohne_rahmen'><input type='checkbox' name='Term_WA' id='Term_WA' value='".$nTermId."'></TD>\n";
                HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");                // Leere Tabs
                HtmlTrClose();                                            // TR Schliessen
            }
        }


//---
//- Specific Contract Modifications
//---
        if ($nCtrWithoutPmsc == 0)                                        // Mit PMSC + Abrechnung
        {
            HtmlTrOpen();                                                // TR oeffnen
            HtmlMakeLabel("Specific Contract Modifications", "ohne_rahmen text_norm", "", 3);
            echo "<TD class='ohne_rahmen'><input type='checkbox' name='Specific' id='Specific' value='3'></TD>\n";
            HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");                    // Leere TAbs
            HtmlTrClose();                                                // TR Schliessen
        }


//---
//- Amended Files
//---
        if ($aContractData[$nDefIdx]['AmendedGuardcon'] != "") {
            HtmlTrOpen();                                                    // TR oeffnen
            HtmlMakeLabel("Amended Guardcon", "ohne_rahmen text_norm", "", 3);
            echo "<TD class='ohne_rahmen'><input type='checkbox' name='AmendedGuardcon' id='AmendedGuardcon' value='5'></TD>\n";
            HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");
            HtmlTrClose();                                                    // TR Schliessen
        }

        if ($aContractData[$nDefIdx]['AmendedRuf'] != "") {
            HtmlTrOpen();                                                    // TR oeffnen
            HtmlMakeLabel("Amended RUF", "ohne_rahmen text_norm", "", 3);
            echo "<TD class='ohne_rahmen'><input type='checkbox' name='AmendedRuf' id='AmendedRuf' value='6'></TD>\n";
            HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");
            HtmlTrClose();                                                    // TR Schliessen
        }

        if ($aContractData[$nDefIdx]['AmendedSop'] != "") {
            HtmlTrOpen();                                                    // TR oeffnen
            HtmlMakeLabel("Amended SOP", "ohne_rahmen text_norm", "", 3);
            echo "<TD class='ohne_rahmen'><input type='checkbox' name='AmendedSop' id='AmendedSop' value='7'></TD>\n";
            HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");
            HtmlTrClose();                                                    // TR Schliessen
        }

        if ($aContractData[$nDefIdx]['AmendedAny'] != "") {
            HtmlTrOpen();                                                    // TR oeffnen
            HtmlMakeLabel("Amended File", "ohne_rahmen text_norm", "", 3);
            echo "<TD class='ohne_rahmen'><input type='checkbox' name='AmendedAny' id='AmendedAny' value='8'></TD>\n";
            HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");
            HtmlTrClose();                                                    // TR Schliessen
        }


//---
//- Notice History
//---
        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Notice History", "ohne_rahmen text_norm", "", 3);
        echo "<TD class='ohne_rahmen'><input type='checkbox' name='Notice' id='Notice' value='4'></TD>\n";
        HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");
        HtmlTrClose();                                                    // TR Schliessen


//---
//- Screenshot
//---
        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Screenshot", "ohne_rahmen text_norm", "", 3);
        echo "<TD class='ohne_rahmen'><input type='checkbox' name='Screenshot' id='Screenshot' value='2'></TD>\n";
        HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");
        HtmlTrClose();                                                    // TR Schliessen


//---
//- Print Button
//---
        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeInputField(
            "Print",
            "button",
            "button_border",
            "Print",
            true,
            "",
            "",
            "onclick=\"javascript:PrintContractSelection(this);\"",
            $nAnzTabs,
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR Schliessen

        HtmlSubTableEnd();
    } // ContractPrintAuswahl()


//---------------------------------------------------------------------------
//- Name		:	GetTermFileName											-
//- Descript	:	Filename fuer Anzeige aus DB lesen						-
//- Args		:	(string)  $sKat			- Kategorie						-
//-					(int)	  $nFileId		- File ID						-
//- Ret-Values	:	(string)  $sFileName	- Filename incl. Pfad			-
//- created		:	25.06.2013 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

    function GetTermFileName($sKat, $nFileId)
    {
        $sSql = null;
        $nDefIdx = 1;

        switch ($sKat) {
            case "GTM":
                $sSql = "	SELECT		gt.ID 
									, gt.UplFileName 							AS	UplFileName 
									, gt.PathName 								AS	PathName
									, DATE_FORMAT(gt.ActiveFrom, '%d.%m.%Y')	AS	ActiveFrom
									, DATE_FORMAT(gt.ActiveFrom, '%Y%m%d')		AS	ActiveFromTest
									, DATE_FORMAT(CURRENT_TIMESTAMP, '%Y%m%d')	AS	CurrentTest

						FROM		GeneralTerms								AS	gt
						INNER JOIN	(	SELECT 	MAX(ActiveFrom) 				AS	MaxActivFrom 
										FROM 	GeneralTerms 
										WHERE 	Category = ".$nFileId."
												AND ActiveFrom IS NOT NULL 
												AND ValidFrom IS NOT NULL)		AS	p	ON gt.ActiveFrom = p.MaxActivFrom
						WHERE 		Category = ".$nFileId."
						LIMIT		1
				;";

                break;

            default:
                break;
        } // switch

        //ProtocN("ContractPrint: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDbData = $db->GetDBAssoc($sSql);
        unset($db);

        return $aDbData[$nDefIdx]['PathName'].$aDbData[$nDefIdx]['UplFileName'];
    } // GetTermFileName()


?>