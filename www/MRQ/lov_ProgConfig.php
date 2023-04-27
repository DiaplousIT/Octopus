<?php

//---------------------------------------------------------------------------
//- Name	: 	lov_ProgConfig.php											-
//- Descript:	Aufbau der HTML Page fuer Programm Konfiguration			-
//- created	:	31.10.2012 - B. Fischer										-
//- change	:	22.05.2013 - B. Fischer										-
//-					- ProgConfigSave()			geaendert					-
//-					- AdditionalProgConfigOut()	geaendert					-
//-				16.07.2013 - B. Fischer										-
//-					- ProgConfigSave()			geaendert					-
//-					- AdditionalProgConfigOut()	geaendert					-
//-				 7.08.2013 - B. Fischer										-
//-					- ProgConfigOut()			geaendert					-
//-				15.08.2013 - B. Fischer										-
//-					- ProgConfigSave()			geaendert					-
//-					- $sMsg aus ProgConfigSave() auswerten + anzeigen		-
//-					- ProgConfigOut()			geaendert					-
//-				25.10.2013 - B. Fischer										-
//-					- ProgConfigSave()			geaendert					-
//-					- ProgConfigOut()			geaendert					-
//-				22.04.2014 - B. Fischer										-
//-					- ProgConfigSave()			geaendert					-
//-					- ProgConfigOut()			geaendert					-
//-				20.10.2014 - B. Fischer										-
//-					- AdditionalProgConfigOut()	geaendert					-
//-					- ProgConfigSave()			geaendert					-
//-				13.11.2014 - B. Fischer										-
//-					- ProgConfigOut()			geaendert					-
//-					- ProgConfigSave()			geaendert					-
//-																			-
//- 			 5.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				18.02.2015 - B. Fischer										-
//-					- ProgConfigOut()			geaendert					-
//-					- ProgConfigSave()			geaendert					-
//-				23.02.2015 - B. Fischer										-
//-					- ProgConfigOut()			geaendert					-
//-					- ProgConfigSave()			geaendert					-
//-				10.08.2015 - B. Fischer										-
//-					- ProgConfigOut()			geaendert					-
//-					- ProgConfigSave()			geaendert					-
//-				14.12.2015 - B. Fischer										-
//-					- AdditionalProgConfigOut()	geaendert					-
//-					- ProgConfigSave()			geaendert					-
//-				15.03.2018 - B. Fischer										-
//-					- AdditionalProgConfigOut()	geaendert					-
//-					- ProgConfigSave()			geaendert					-
//-				11.11.2019 - B. Fischer										-
//-					- ProgConfigSave()							geaendert	-
//-					- ProgConfigOut()							geaendert	-
//---------------------------------------------------------------------------

    require_once('lib/constant.php');                                    // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                        // Lib Funktionen
    require_once('lib/functions.php');

    $bSqlExecAUS = false;                                                // speichern der Datensaetze (Global)

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
    $aBerechtigung = $_SESSION['Auth'];                                // Berechtigungsarray
    $nMenuID = $_GET['B'];                                        // MenuID
    $nBerID = -1;                                                // BerechtigungsID
    $sTitle = "Program Configuration";                            // Tabellentitel
    $sName = "ProgConfig";                                        // Name HTML Funktion
    $sHelpFile = "ProgConfig";                                        // Hilfedatei
    $sLogTable = "Program config";                                    // Logfile Tabelle
    $sOriginalFile = basename(__FILE__);                                // Original Filename
    $sMsg = "";                                                // Fehlertext
    $nFilter = 0;                                                // Filterwert
    $sMode = $_GET["mode"];                                    // Modus uebernehmen
    $nDsnr = SecureInput($_POST['key']);                        // Zertifikats ID


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }

    strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) != "ADMIN" ? header("Location:menu.php") : "";


//---
//- Mode Auswerten
//---
    $sMode == "edit" ? $bReadOnly = false : $bReadOnly = true;            // Edit Modus ?

    if ($sMode == "save")                                                // Save Modus?
    {
        $sMsg = ProgConfigSave($_POST, $nDsnr, $sLogTable);
    }    // Aenderungen speichern


//---
//- JavaScript
//---
    $sJs = "	

			function exchange_doit(mode, key, menu)
			{
				if (mode == \"delete\") 
				{
					if (!confirm(\"You really want to delete this? \") == true)
						return;
				}

				document.data.action='".$sOriginalFile."?B=".$nMenuID."&mode='+mode+'&key='+key+'&m='+menu;
				document.data.submit();
			} // exchange_doit()


			function ChangeColor(Dieses)
			{
				var bgColor = '#'+Dieses.value;
				var sFeldId = Dieses.id+'color';
				// alert('value=('+Dieses.value+'), id=('+Dieses.id+'), bgColor=('+bgColor+'), sFeldId=('+sFeldId+')');
				document.getElementById(sFeldId).style.backgroundColor = bgColor;	
			} // ChangeColor()

		";


//---
//- HTML Start Bereich erzeugen
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);    // HTML Header aufbauen (lib)
    HtmlBody(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sTitle,
        $sMode,
        $sOriginalFile,
        $sHelpFile,
        $sMsg,
        "",
        "",
        "",
        "",
        "",
        "",
        70
    );    // HTML Body aufbauen (lib)


//---
//- Eigener Daten-/Tabellenbereich
//---
    ProgConfigOut($aBerechtigung, $nMenuID, $nBerID, $aDbData, $aDbFields, $sMode, $nDsnr, $bReadOnly, $sOriginalFile);
    AdditionalProgConfigOut(
        $aBerechtigung,
        $nMenuID,
        $nBerID,
        $aDbData,
        $aDbFields,
        $sMode,
        $nDsnr,
        $bReadOnly,
        $sOriginalFile
    );


//---
//- HTML End Bereich erzeugen
//---
    HtmlTabHeaderFoot();
    HtmlBodyFoot($sName);                                // Body Ende
    HtmlFoot($sName);                                    // HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 

//---------------------------------------------------------------------------
//- Name		:	ProgConfigOut											-
//- Descript	:	Tabelle mit Inputfelder fuer Programm Konfiguration		-
//-					HTML Dialog	erzeugen									-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(array)  $aDbData		- Datenbank Daten				-
//-					(array)  $aDbFields		- Datenbank Feld-/Tabnamen		-
//-					(string) $sMode			- Modus (z.B. Edit)				-
//-					(int)    $nDsnr			- Datensatznummer				-
//-					(bool)   $bReadOnly		- Nur Lesemodus (schreibgesch.) -
//-					(string) $sOriginalFile	- dieser Filename hier			-
//- Ret-Values	:	keine (void)											-
//- created		:	31.10.2012 - B. Fischer									-
//- change		:	 7.08.2013 - B. Fischer									-
//-						- case "PrgLabel", "MailIntern1", "MailIntern2" +	-
//-							"MailAdmin"	zugefuegt							-
//-					15.08.2013 - B. Fischer									-
//-						- case "MaxDiffMin" zugefuegt						-
//-					25.10.2013 - B. Fischer									-
//-						- MaxDiffMin auskommentiert							-
//-					22.04.2014 - B. Fischer									-
//-						- MaxFalseLogin zugefuegt							-
//-					13.11.2014 - B. Fischer									-
//-						- StatusReportRefresh zugefuegt						-
//-					20.11.2014 - B. Fischer									-
//-						- MailOperations zugefuegt							-
//-					18.02.2015 - B. Fischer									-
//-						- BgColor2 zugefuegt								-
//-					23.02.2015 - B. Fischer									-
//-						- $sMainMenuButtonBg, MainMenuButtonFont +			-
//-							MainMenuButtonFontWeight zugefuegt				-
//-					10.08.2015 - B. Fischer									-
//-						- MailBookkeeping zugefuegt							-
//-					11.11.2019 - B. Fischer									-
//-						- MailPcaspCheck zugefuegt							-
//---------------------------------------------------------------------------

    function ProgConfigOut(
        $aBerechtigung,
        $nMenuID,
        $nBerID,
        $aDbData,
        $aDbFields,
        $sMode,
        $nDsnr,
        $bReadOnly,
        $sOriginalFile
    ) {
        $nMaxCol = 7;
        $nLabelColumn = 2;
        $nTabIndex = 0;
        $nZeile = 0;
        $aColumnheader = [
            "System active",
            "Max. False Login",
            "BG Color (RGB)",
            "BG Color Gradiant to (RGB)",
            "Prg. Headline",
            "HeadlineColor (RGB)",
            "Button BG Color Main Menu",
            "Main Menue Button Font",
            "Main Menu Button Font Weight",
            "Status Report Refresh",
            "Currency decimals",
            "Quantity decimals",
            "Reminder Days",
            "Programm Label",
            "Mail Intern1",
            "Mail Intern2",
            "Mail Operations",
            "Mail Bookkeeping",
            "Mail Admin",
            "Mail PCASP Check",
        ];
        $aDbFields = [
            "system_activ",
            "MaxFalseLogin",
            "BgColor",
            "BgColor2",
            "ProgramHeadline",
            "HeadlineColor",
            "MainMenuButtonBg",
            "MainMenuButtonFont",
            "MainMenuButtonFontWeight",
            "StatusReportRefresh",
            "PostCommaCurrency",
            "PostCommaQuantity",
            "ReminderDays",
            "PrgLabel",
            "MailIntern1",
            "MailIntern2",
            "MailOperations",
            "MailBookkeeping",
            "MailAdmin",
            "MailPcaspCheck",
        ];


//---
//- DB Vars
//---
        $sSql = " SELECT * FROM config WHERE ConfID='1'; ";
        $db = new db();
        $aDbData = $db->GetDBAssoc($sSql);
        unset($db);

        HtmlSubTableStart($nMaxCol, "table_ohneRahmen");                // Neue Tabelle
        HtmlEmptyTabColums($nMaxCol, "table_ohneRahmen");                // Leere Tabs fuer festen Aufbau

        foreach ($aDbData as $nDbKey => $aDbEntry) {
            foreach ($aDbFields as $nKey => $sFn) {
                $sText = "";                                        // Ausgabetext
                $sStyle2 = "";                                        // Style
                $sInputAdd = "";                                        // checked loschen
                $sJs = "";
                $bDontView = false;
                $bColField = false;
                $nTabs = 5;
                $sType = "text";
                $sChk = "";
                $sAddText = "";
                $sText = $aDbEntry[$sFn];

                switch ($sFn)                                            // Auswerten den Feldnamens
                {
                    case "system_activ":                                // System aktivieren/deaktivieren
                        $bDontView = true;
                        HtmlMakeLabel($aColumnheader[$nKey].":", "ohne_rahmen", "", $nLabelColumn);
                        $sStyle2 = "text-align:left;";

                        if ($bReadOnly == true) {
                            if ($aDbEntry[$sFn] == 1) {
                                echo "<TD class='td_ohneRahmen' colspan='".$nTabs."' style='".$sStyle2."'><img src='images/ok.jpg' border=0></TD>\n";
                            } else {
                                echo "<TD class='td_ohneRahmen' colspan='".$nTabs."' style='".$sStyle2."'><img src='images/checkbox_unchecked.jpg' border=0></TD>\n";
                            }
                        } else {
                            $sType = "checkbox";

                            if ($aDbEntry[$sFn] == 1) {
                                $sChk = "checked";
                            }
                        }
                        break;

                    case "MaxFalseLogin":
                        $sInputAdd = "size='3' maxlength='2'";
                        break;

                    case "PostCommaCurrency":                            // Post Commas
                    case "PostCommaQuantity":
                        $sInputAdd = "size='3' maxlength='2'";
                        break;

                    case "ProgramHeadline":                                // Programm Headline
                        $sInputAdd = "size='80' maxlength='80'";
                        $sStyle2 = "text-align:center;";
                        break;

                    case "HeadlineColor (RGB)":                            // Headline Color
                    case "HeadlineColor":                                // Headline Color
                    case "BgColor":                                        // Background Color
                    case "BgColor2":                                    // Background Color Gradiant to
                    case "MainMenuButtonBg":                            // Main Menu Button BG Color
                        if ($sText != "" && substr_compare($sText, "#", 0, 1) == 0) {
                            $sText = substr((string)$sText, 1);
                        }
                        $bColField = true;
                        $sInputAdd = "size='10' maxlength='6'";
                        $sJs = "onchange='javascript:ChangeColor(this)'";
                        $nTabs = 0;
                        break;

                    case "PrgLabel":
                        $sInputAdd = "size='40' maxlength='50'";
                        $sStyle2 = "text-align:center;";
                        break;

                    case "MailIntern1":
                    case "MailIntern2":
                    case "MailOperations":
                    case "MailBookkeeping":
                    case "MailAdmin":
                        $sInputAdd = "size='40' maxlength='50'";
                        $sStyle2 = "text-align:left;";
                        break;

                    case "MailPcaspCheck":
                        $sInputAdd = "size='60' maxlength='100'";
                        $sStyle2 = "text-align:left;";
                        break;

                    case "MainMenuButtonFont":
                        $sInputAdd = "size='40' maxlength='40'";
                        $sStyle2 = "text-align:left;";
                        break;

                    case "MainMenuButtonFontWeight":
                        $sInputAdd = "size='20' maxlength='12'";
                        $sStyle2 = "text-align:left;";
                        break;

                    case "ReminderDays":                                // Reminder + Days zu Invoice Date
                        $sAddText = " Days + Invoice Date";
                        $sInputAdd = "size='3' maxlength='3'";
                        break;

                    case "StatusReportRefresh":                            // Refresh Zeit in Sek
                        $sAddText = " Sec";
                        $sInputAdd = "size='3' maxlength='3'";
                        break;

                    default:                                            // default
                        $sInputAdd = "";
                        break;
                } // switch

                if ($bDontView == false) {
                    HtmlMakeLabel($aColumnheader[$nKey].":", "ohne_rahmen", "", $nLabelColumn);
                    HtmlMakeInputField(
                        $sFn,
                        $sType,
                        "",
                        $sText,
                        $bReadOnly,
                        $sStyle2,
                        "tabindex='".++$nTabIndex."'".$sInputAdd,
                        $sJs,
                        $nTabs,
                        'class=td_ohneRahmen',
                        $sAddText
                    );
                } else {
                    if ($sType == "checkbox") {
                        echo "<TD class='td_ohneRahmen' colspan='".$nTabs."' > <INPUT type='".$sType."' name='".$sFn."' id='".$sFn."' value='".$sText."' ".$sJS." ".$sChk."></TD>\n";
                    }
                }

                if ($bColField) {
                    HtmlMakeInputField(
                        $sFn."color",
                        "text",
                        "",
                        "Example",
                        true,
                        "text-align:center;background-color:#".$sText.";",
                        $sInputAdd,
                        "",
                        3,
                        'class=td_ohneRahmen'
                    );
                    echo "<TD colspan='3' class='td_ohneRahmen'>&nbsp;</TD>\n";
                }

                echo "	</TR>\n";
            } // foreach

            HtmlMakeInputField("key", "hidden", "", $aDbEntry['ConfID'], true);        // Port merken
        } // foreach

        HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);                            // Leerzeile ausgeben (Abstand)
        HtmlSubTableEnd();                                                            // Tabelle beenden
    } // ProgConfigOut()


//---------------------------------------------------------------------------
//- Name		:	AdditionalProgConfigOut									-
//- Descript	:	Tabelle mit zusaetzlichen Inputfelder fuer Erweiterte	-
//-						Programm Konfiguration	HTML Dialog	erzeugen		-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(array)  $aDbData		- Datenbank Daten				-
//-					(array)  $aDbFields		- Datenbank Feld-/Tabnamen		-
//-					(string) $sMode			- Modus (z.B. Edit)				-
//-					(int)    $nDsnr			- Datensatznummer				-
//-					(bool)   $bReadOnly		- Nur Lesemodus (schreibgesch.) -
//-					(string) $sOriginalFile	- dieser Filename hier			-
//- Ret-Values	:	keine (void)											-
//- created		:	31.10.2012 - B. Fischer									-
//- change		:	22.05.2013 - B. Fischer									-
//-						- ActivateTestEmail + TestEmailAddress	zugefuegt	-
//-					16.07.2013 - B. Fischer									-
//-						- SendMail zugefuegt								-
//-					20.10.2014 - B. Fischer									-
//-						- "Mrq_Help_Button", "Pmsc_Help_Button" und			-
//-							"Sm_Help_Button" zugefuegt						-
//-					14.12.2015 - B. Fischer									-
//-						- XMasVersion zugefuegt								-
//-					15.03.2018 - B. Fischer									-
//-						- LayoutTest zugefuegt								-
//---------------------------------------------------------------------------

    function AdditionalProgConfigOut(
        $aBerechtigung,
        $nMenuID,
        $nBerID,
        $aDbData,
        $aDbFields,
        $sMode,
        $nDsnr,
        $bReadOnly,
        $sOriginalFile
    ) {
        //protoc("lov_ProgConfig: ProgConfigOut - aDbData", print_r($aDbData, true));

        $nMaxCol = 7;
        $nLabelColumn = 2;
        $nTabIndex = 0;
        $nZeile = 0;

        $aColumnheader = [
            "MRQ Help Button",
            "PMSC Help Button",
            "SM Help Button",
            "Advertising",
            "Test Label",
            "Send Mail",
            "Activate Test eMail",
            "Test eMail address",
            "Beta Release",
            "X-Mas Version",
            "Layout Test",
        ];

        $aDbFields = [
            "Mrq_Help_Button",
            "Pmsc_Help_Button",
            "Sm_Help_Button",
            "Advertising",
            "TestLabel",
            "SendMail",
            "ActivateTestEmail",
            "TestEmailAddress",
            "BetaRelease",
            "XMasVersion",
            "LayoutTest",
        ];


//---
//- DB Vars
//---
        $sSql = " SELECT * FROM config WHERE ConfID='1'; ";        // Konfiguration aus DB lesen
        $db = new db();
        $aDbData = $db->GetDBAssoc($sSql);
        unset($db);

        HtmlSubTableStart($nMaxCol, "table_ohneRahmen");                // Neue Tabelle
        HtmlEmptyTabColums($nMaxCol, "table_ohneRahmen");                // Leere Tabs fuer festen Aufbau


        foreach ($aDbData as $nDbKey => $aDbEntry) {
            foreach ($aDbFields as $nKey => $sFn) {
                $sText = "";                                        // Ausgabetext
                $sStyle = "";                                        // Style
                $sStyle2 = "";                                        // Style2
                $sInputAdd = "";                                        // checked loschen
                $sJs = "";
                $bDontView = false;
                $bColField = false;
                $nTabs = 5;
                $sType = "text";
                $sChk = "";
                $sText = $aDbEntry[$sFn];
                $sText2 = "";

                switch ($sFn)                                            // Auswerten den Feldnamens
                {
                    case "BetaRelease":                                    // Beta Release (Test Mode)
                    case "SendMail":                                    // Mail versandt aktivieren
                    case "ActivateTestEmail":                            // Test eMail aktivieren
                    case "TestLabel":                                    // Test Label anzeigen
                    case "Mrq_Help_Button":                                // MRQ Help Button anzeigen
                    case "Pmsc_Help_Button":                            // PMSC Help Button anzeigen
                    case "Sm_Help_Button":                                // ShipManager Help Button anzeigen
                    case "Advertising":                                    // Werbung
                    case "XMasVersion":                                    // Christmas Version (Schneetreiben)
                    case "LayoutTest":                                    // Layout Test Version
                        $bDontView = true;
                        HtmlMakeLabel($aColumnheader[$nKey].":", "ohne_rahmen", "", $nLabelColumn);

                        if ($bReadOnly == true) {
                            if ($aDbEntry[$sFn] == 0) {
                                echo "<TD class='td_ohneRahmen' colspan='".$nTabs."' style='".$sStyle."'><img src='images/fehler.jpg' border=0></TD>\n";
                            } else {
                                echo "<TD class='td_ohneRahmen' colspan='".$nTabs."' style='".$sStyle."'><img src='images/ok.jpg' border=0></TD>\n";
                            }
                        } else {
                            $sType = "checkbox";

                            if ($aDbEntry[$sFn] == 1) {
                                $sChk = "checked";
                            }
                        }

                        break;

                    case "TestEmailAddress":                            // Test eMail Adresse
                        //$sText2 = "Only in conjunction with xyz";
                        $sStyle2 = "text-align:center;color:#000000;font-size:7pt;";
                        break;

                    default:                                            // default
                        $sInputAdd = "";
                        $sStyle = "text-align:center;";
                        break;
                } // switch

                if ($bDontView == false) {
                    HtmlMakeLabel($aColumnheader[$nKey].":", "ohne_rahmen", "", $nLabelColumn);
                    HtmlMakeInputField(
                        $sFn,
                        $sType,
                        "",
                        $sText,
                        $bReadOnly,
                        $sStyle,
                        "tabindex='".++$nTabIndex."'".$sInputAdd,
                        $sJs,
                        $nTabs,
                        'class=td_ohneRahmen'
                    );
                    if ($sText2 != "") {
                        HtmlMakeLabel($sText2, "ohne_rahmen", $sStyle2, 2);
                    }
                } else {
                    if ($sType == "checkbox") {
                        echo "<TD class='td_ohneRahmen' colspan='".$nTabs."'> <INPUT type='".$sType."' name='".$sFn."' id='".$sFn."' value='".$sText."' ".$sJS." ".$sChk."></TD>\n";
                    }
                }

                echo "	</TR>\n";
            } // foreach
        } // foreach

        HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);                            // Leerzeile ausgeben (Abstand)
        HtmlSubTableEnd();                                                            // Tabelle beenden
    } // AdditionalProgConfigOut()


//---------------------------------------------------------------------------
//- Name		:	ProgConfigSave											-
//- Descript	:	Im HTML Formular erfasste Daten in DB Speichern			-
//- Args		:	(array)	 $aPostData		- Daten aus Formular (POST)		-
//-					(int)	 $nDsnr			- Datensatznummer				-
//-					(string) $sLogTable		- fuer Stammdatenprotokoll		-
//- Ret-Values	:	(string) Fehlertext										-
//- created		:	31.10.2012 - B. Fischer									-
//- changes		:	22.05.2013 - B. Fischer									-
//-						- ActivateTestEmail + TestEmailAddress zugefuegt	-
//-					16.07.2013 - B. Fischer									-
//-						- $bSendMail zugefuegt								-
//-					 7.08.2013 - B. Fischer									-
//-						- $sPrgLabel, $sMailIntern1, $sMailIntern2 +		-
//-							$sMailAdmin	zugefuegt							-
//-					15.08.2013 - B. Fischer									-
//-						- MaxDiffMin zugefuegt								-
//-						- $sMsg (Fehlertext) eingebunden					-
//-					25.10.2013 - B. Fischer									-
//-						- MaxDiffMin  auskommentiert						-
//-					22.04.2014 - B. Fischer									-
//-						- MaxFalseLogin zugefuegt							-
//-					20.10.2014 - B. Fischer									-
//-						- $bMrqHelp, $bPmscHelp, $bSmHelp zugefuegt			-
//-					13.11.2014 - B. Fischer									-
//-						- StatusReportRefresh zugefuegt						-
//-					20.11.2014 - B. Fischer									-
//-						- MailOperations zugefuegt							-
//-					18.02.2015 - B. Fischer									-
//-						- BgColor2 zugefuegt								-
//-					23.02.2015 - B. Fischer									-
//-						- $sMainMenuButtonBg zugefuegt						-
//-					10.08.2015 - B. Fischer									-
//-						- MailBookkeeping zugefuegt							-
//-					14.12.2015 - B. Fischer									-
//-						- XMasVersion zugefuegt								-
//-					15.03.2018 - B. Fischer									-
//-						- LayoutTest zugefuegt								-
//-					11.11.2019 - B. Fischer									-
//-						- MailPcaspCheck zugefuegt							-
//---------------------------------------------------------------------------

    function ProgConfigSave($aPostData, $nDsnr, $sLogTable)
    {
        $nMaxDiffMin = null;
        global $bSqlExecAUS;
        $sMsg = "";                                                        // Fehlertext

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
            DebugArray(
                $aPostData,
                "lov_ProgConfig - ".__FUNCTION__." - ".__LINE__." - aPostData",
                DEBUG_LOGFILE
            );    // Debugausgabe des Arrays
        }

        isset($aPostData['system_activ']) ? $sSystemAktiv = 1 : $sSystemAktiv = 0;
        isset($aPostData['TestLabel']) ? $bTestLabel = 1 : $bTestLabel = 0;
        isset($aPostData['Mrq_Help_Button']) ? $bMrqHelp = 1 : $bMrqHelp = 0;
        isset($aPostData['Pmsc_Help_Button']) ? $bPmscHelp = 1 : $bPmscHelp = 0;
        isset($aPostData['Sm_Help_Button']) ? $bSmHelp = 1 : $bSmHelp = 0;
        isset($aPostData['Advertising']) ? $bWerbung = 1 : $bWerbung = 0;
        isset($aPostData['SendMail']) ? $bSendMail = 1 : $bSendMail = 0;
        isset($aPostData['ActivateTestEmail']) ? $bActivateTestEmail = 1 : $bActivateTestEmail = 0;
        isset($aPostData['BetaRelease']) ? $bBetaRelease = 1 : $bBetaRelease = 0;
        isset($aPostData['XMasVersion']) ? $bXMasVersion = 1 : $bXMasVersion = 0;
        isset($aPostData['LayoutTest']) ? $bLayoutTest = 1 : $bLayoutTest = 0;

        $sMaxFalseLogin = SecureInput($aPostData['MaxFalseLogin']);
        $sBgColor = SecureInput($aPostData['BgColor']);
        $sBgColor2 = SecureInput($aPostData['BgColor2']);
        $sPrgHeadline = SecureInput($aPostData['ProgramHeadline']);
        $sHeadlineColor = SecureInput($aPostData['HeadlineColor']);
        $sMainMenuButtonBg = SecureInput($aPostData['MainMenuButtonBg']);
        $sMainMenuButtonFont = SecureInput($aPostData['MainMenuButtonFont']);
        $sMainMenuButtonFontWeight = SecureInput($aPostData['MainMenuButtonFontWeight']);
        $sStatusReportRefresh = SecureInput($aPostData['StatusReportRefresh']);
        $sPostCommaCurrency = SecureInput($aPostData['PostCommaCurrency']);
        $sPostCommaQuantity = SecureInput($aPostData['PostCommaQuantity']);
        $sReminderDays = SecureInput($aPostData['ReminderDays']);
        $sPrgLabel = SecureInput($aPostData['PrgLabel']);
        $sMailIntern1 = SecureInput($aPostData['MailIntern1']);
        $sMailIntern2 = SecureInput($aPostData['MailIntern2']);
        $sMailOperations = SecureInput($aPostData['MailOperations']);
        $sMailBookkeeping = SecureInput($aPostData['MailBookkeeping']);
        $sMailAdmin = SecureInput($aPostData['MailAdmin']);
        $sTestEmailAddress = SecureInput($aPostData['TestEmailAddress']);
        $sMailPcaspCheck = SecureInput($aPostData['MailPcaspCheck']);

        if ($sHeadlineColor != "" && substr_compare($sHeadlineColor, "#", 0, 1) != 0) {
            $sHeadlineColor = '#'.$sHeadlineColor;
        }

        if ($sBgColor != "" && substr_compare($sBgColor, "#", 0, 1) != 0) {
            $sBgColor = '#'.$sBgColor;
        }

        if ($sBgColor2 != "" && substr_compare($sBgColor2, "#", 0, 1) != 0) {
            $sBgColor2 = '#'.$sBgColor2;
        }

        if ($sMainMenuButtonBg != "" && substr_compare($sMainMenuButtonBg, "#", 0, 1) != 0) {
            $sMainMenuButtonBg = '#'.$sMainMenuButtonBg;
        }

        if ($sMsg == "") {
            $sSql = "	UPDATE 	config  
					SET 	system_activ		 		= ".$sSystemAktiv."
							, MaxFalseLogin				= ".$sMaxFalseLogin."
							, BgColor 			 		= '".$sBgColor."'
							, BgColor2 			 		= '".$sBgColor2."'
							, StatusReportRefresh 		= ".$sStatusReportRefresh."
							, PostCommaCurrency	 		= ".$sPostCommaCurrency."
							, PostCommaQuantity	 		= ".$sPostCommaQuantity."
							, ReminderDays	 			= ".$sReminderDays."
							, ProgramHeadline			= '".$sPrgHeadline."'
							, HeadlineColor		 		= '".$sHeadlineColor."'
							, MainMenuButtonBg			= '".$sMainMenuButtonBg."'
							, MainMenuButtonFont		= '".$sMainMenuButtonFont."'
							, MainMenuButtonFontWeight	= '".$sMainMenuButtonFontWeight."'
							, Mrq_Help_Button			= ".$bMrqHelp."
							, Pmsc_Help_Button			= ".$bPmscHelp."
							, Sm_Help_Button			= ".$bSmHelp."
							, Advertising				= ".$bWerbung."
							, TestLabel		 			= ".$bTestLabel."
							, SendMail		 			= ".$bSendMail."
							, ActivateTestEmail 		= ".$bActivateTestEmail."
							, PrgLabel					= '".$sPrgLabel."'
						/*	, MaxDiffMin				= ".$nMaxDiffMin."	*/
							, MailIntern1				= '".$sMailIntern1."'
							, MailIntern2				= '".$sMailIntern2."'
							, MailOperations			= '".$sMailOperations."'
							, MailBookkeeping			= '".$sMailBookkeeping."'
							, MailAdmin					= '".$sMailAdmin."'
							, TestEmailAddress			= '".$sTestEmailAddress."'
							, MailPcaspCheck			= '".$sMailPcaspCheck."'
							, BetaRelease		 		= ".$bBetaRelease."
							, XMasVersion				= ".$bXMasVersion."
							, LayoutTest				= ".$bLayoutTest."
					WHERE 	ConfID = ".$nDsnr.";";

            //ProtocN("lov_ProgConfig: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false) {
                $db = new db();
                $aDbResult = $db->execute($sSql);
                unset($db);

                if ($aDbResult == false) {
                    $sMsg = "Programm configuration change error!";
                    ProtocN(
                        "lov_ProgConfig: Programm configuration change error! sSql",
                        $sSql,
                        false,
                        __FUNCTION__,
                        __LINE__,
                        "Err.log"
                    );
                } else {
                    WriteStProt("Tabelle: ".$sLogTable."  geaendert");
                }
            } else {
                ProtocN("lov_ProgConfig: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            }
        }

        return $sMsg;
    } // ProgConfigSave()


?>