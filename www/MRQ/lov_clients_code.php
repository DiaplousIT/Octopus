<?php

//---------------------------------------------------------------------------
//- Name	: 	lov_clients_code.php										-
//- Descript:	Aufbau der HTML Page Reeder Erfassung						-
//- created	:	 6.04.2011 - B. Fischer										-
//- change	:	23.11.2011 - B. Fischer										-
//-					- Berechtigungsverwaltung eingebunden, hierfuer			-
//-						$aBerechtigung, $nMenuID, $nBerID  zugefuegt		-
//-					- DisplayRows()				geaendert					-
//-					- OwnHtmlBody()				geaendert					-
//-					- OwnHtmlTabHeader()		geaendert					-
//-				10.12.2012 - B. Fischer										-
//-					- DisplayRows()				geaendert					-
//-				 2.10.2013 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				28.11.2013 - B. Fischer										-
//-					- Source Beautify										-
//-				13.12.2013 - B. Fischer										-
//-					- DisplayRows()				geaendert					-
//-				16.12.2013 - B. Fischer										-
//-					- DisplayRows()				geaendert					-
//-				 7.05.2014 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-				20.10.2014 - B. Fischer										-
//-					- OwnHtmlBody()				geaendert					-
//-																			-
//- 			 7.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				21.07.2015 - B. Fischer										-
//-					- DisplayRows()				geaendert					-
//-				26.03.2018 - B. Fischer										-
//-					- DeleteMe()				geaendert					-
//-				 8.05.2018 - B. Fischer										-
//-					- Button Vetting eingebunden							- 
//-				25.06.2019 - B. Fischer										-
//-					- DisplayRows()				geaendert					-
//-					- SelectFilter()			geaendert					-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    DisplayRows();
    DeleteMe();
    OwnHtmlBody();
    OwnHtmlTabHeader();
    OwnHtmlBodyFoot();
    SelectFilter();
    */


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	DisplayRows												-
//- Descript	:	HTML Tabelle fuer Reeder Verwaltung erzeugen				-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Programmname					-
//-					(array)	 $aOrigDbData	- Assoziat. Array aus DB Daten	-
//-					(array)  $aDbFields		- DB Feldnamen (tab.namen)		-
//-					(array)  $aColumnheader - Tabellenbezeichnungen			-
//-					(bool)	 $bReadOnly		- Datenfelder nur lesen / edit	-
//-					(int)	 $nDsnr			- Datensatznummer fuer Edit		-
//-					(bool)	 $bTerms		- Button Terms anzeigen			-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.04.2011 - A. Bruckardt								-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//-					10.12.2012 - B. Fischer									-
//-						- button_tiny gegen button_border ausgetauscht		-
//-					13.12.2013 - B. Fischer									-
//-						- Button Flagstate eingebunden						-
//-					16.12.2013 - B. Fischer									-
//-						- ExistValidFlagstateReg() fuer farbigen Flagstate	-
//-							Button eingebunden								-
//-					21.07.2015 - B. Fischer									-
//-						- Anzeige der eMail Adr auf 30 Stellen gekuerzt		-
//-					25.06.2019 - B. Fischer									-
//						- Westafrica + IndianOcean zugefuegt				-
//---------------------------------------------------------------------------

    function DisplayRows(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $aOrigDbData,
        $aDbFields,
        $aColumnheader,
        $bReadOnly,
        $nDsnr,
        $bTerms = false,
        $nAnzTabs = 1
    ) {
        $sOriginalFile = basename(__FILE__);
        $nZeile = 0;
        $nOffset = 0;

        $aDbData = $aOrigDbData;
        //DebugArray($aDbData, "lov_clients_code - ". __FUNCTION__ ." - ". __LINE__ ." - aDbData", DEBUG_LOGFILE);

        foreach ($aDbData as $nDbKey => $aDbEntry) {
            HtmlTrOpen();                                                // TR Oeffnen
            $nId = $aDbEntry['ID'];                                        // Bnr ID
            $sFsStyle = "";

            foreach ($aDbFields as $nKey => $sFn) {
                $sType = "text";                                    // default Textfeld
                $sText = "";                                        // Ausgabetext
                $sStyle2 = "";                                        // Style
                $sOption = "";                                        // Option
                $nShowArt = 0;                                        // 0 = Anzeige, 1 = Inputfield
                $nEmailLen = 0;                                        // Laenge der eMailAdr

                if ($nZeile % 2 == 0) {
                    $sStyleFirst = "";
                } else {
                    $sStyleFirst = "background-color:Gainsboro;";
                }

                $sText = $aDbEntry[$sFn];

                switch ($sFn)                                            // Auswerten den Feldnamens
                {
                    case "activated":
                        $sStyle2 = "width:30px;";
                        break;

                    case "ID":
                        $sStyle2 = "width:30px;";
                        break;

                    case "Email":
                        $nEmailLen = strlen((string)$sText);
                        $sText = $nEmailLen > 30 ? MakeMaxStringLen($sText, 30, " ", false, false)."..." : $sText;
                        $sStyle2 = "white-space:nowrap;";
                        break;

                    case "LfdNr":
                        $sStyle2 = "width:30px;";
                        $sText = $aDbEntry['role'].$sText;
                        break;

                    case "Name":
                        $sText = htmlentities((string)$sText);
                        $sStyle2 = "width:300px;";
                        break;

                    case 'Street':    // separate Hausnummer anhaengen
                        $sText .= ' '.$aDbEntry['HouseNo'];
                        $sStyle2 = "white-space:nowrap;";
                        break;

                    case 'TelNr':
                    case 'TelNr2':
                        $sText = str_replace('/', ' ', (string)$sText);
                    // fall thru

                    default:
                        $sStyle2 = "width:100px;white-space:nowrap;";
                        break;
                } // switch

                $sStyle = "style='".$sStyleFirst.$sStyle2."'";

                switch ($sFn) {
                    case 'activated':
                        if ($sText == '') {
                            echo "<TD ".$sStyle." align=center><img src=\"images/nok.jpg\" border=0></TD>\n";
                        } else {
                            echo "<TD ".$sStyle." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";
                        }

                        break;

                    case 'Westafrica':
                        if ($sText == 0) {
                            echo "<TD ".$sStyle." align=center><img src=\"images/nok.jpg\" border=0></TD>\n";
                        } else {
                            echo "<TD ".$sStyle." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";
                        }

                        break;

                    case 'IndianOcean':
                        if ($sText == 0) {
                            echo "<TD ".$sStyle." align=center><img src=\"images/nok.jpg\" border=0></TD>\n";
                        } else {
                            echo "<TD ".$sStyle." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";
                        }

                        break;

                    default:
                        echo "<TD ".$sStyle.">".$sText."</TD>\n";
                        break;
                } // switch $sFn
            } // foreach

            $sM = isset($_GET['m']) && $_GET['m'] != '' ? $_GET['m'] : '0';
            $sStyle = "style='".$sStyleFirst."'";


//---
//-	Buttons
//---
            echo "<TD class='width_button_bordero' ".$sStyle.">\n";
            echo "<input class='button_border' ".$sStyle." type='button' value='Details' name='Details' onclick=\"javascript:perform('details', '".$nId."', '".$sM."');\">\n";
            echo "</TD>\n";

            if ($sName == "PMSC")                                            // Nur im Programmteil PMSC
            {
                $sFsStyle = ExistValidFlagstateReg($nId) > 0 ? "background-color:#00FF00;" : $sStyleFirst."'";
                HtmlMakeInputField(
                    "Flagstate",
                    "button",
                    "button_border",
                    "Flagstate",
                    true,
                    $sFsStyle,
                    "",
                    "onclick=\"javascript:perform('Flagstate', '".$nId."', '".$sM."');\"",
                    1,
                    "class='width_button_bordero' ".$sStyle.""
                );
            }

            if ($bTerms)                                                // Button Terms
            {
                echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                echo "<input class='button_border' ".$sStyle." type='button' value='Terms' name='Terms' onclick=\"javascript:perform('terms', '".$nId."', '".$sM."');\">\n";
                echo "</TD>\n";
            }

            if (($aBerechtigung[$nBerID]['RW'] == 1) &&
                ($aDbEntry['activated'] != "")) {
                echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                echo "<input class='button_border' ".$sStyle." type='button' value='delete' name='delete' onclick=\"javascript:perform('delete', '".$nId."', '".$sM."');\">\n";
                echo "</TD>\n";
            } else {
                echo "<TD class='width_button_bordero' ".$sStyle.">&nbsp;</TD>\n";
            }

            HtmlTrClose();                                                // TR Schliessen
            $nZeile++;
        } // foreach
    } // DisplayRows()


//---------------------------------------------------------------------------
//- Name		:	DeleteMe												-
//- Descript	:	Reeder Eintrag als geloescht kennzeichnen				-
//- Args		:	(int)	 $nDsnr		- Datensatznummer					-
//- 			:	(int)	 $nUID		- Datensatznummer					-
//- Ret-Values	:	(string) $sMsg		- Fehlertext oder leer wenn ok		-
//- created		:	 6.04.2011 - A. Bruckardt								-
//- changes		:	 7.01.2015 - B. Fischer									-
//-						- Ueberarbeitet und optimiert						-
//-					26.03.2018 - B. Fischer									-
//-						- deletedBy auf null setzen							-
//---------------------------------------------------------------------------

    function DeleteMe($nDsnr, $nUID)
    {
        global $bSqlExecAUS;
        $sMsg = "";

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");
        }

        $sSql = "	UPDATE 	lov_clients 
				SET 				deleted			= CURRENT_TIMESTAMP
									, deletedBy		= ".$nUID."
									, activated		= null
									, activatedBy	= null 
				WHERE 				ID = ".$nDsnr."
			;";
        //ProtocN("lov_clients_code: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);

            if ($aDbResult == false) {
                ProtocN(
                    "lov_clients_code: Problems occurred when saving",
                    $sSql,
                    false,
                    __FUNCTION__,
                    __LINE__,
                    "Err.log"
                );
                $sMsg = "lov_clients_code - DeleteMe: Problems occurred when saving.<br>";
            }
        }

        return $sMsg;
    } // DeleteMe()


//---------------------------------------------------------------------------
//- Name		: 	OwnHtmlBody												-
//- Descript	:	HTML Body erzeugen										-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion.. -
//- 				(string) $sTitle		- HTML Seitentitel				-
//-					(bool) 	 $sMode			- Bearbeitungsmodus				-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(string) $sHelpFile		- Hilfetext Dateiname			-
//-					(string) $sMsg			- Message (optional)			-
//-         	    (string) $sBodyFunction - Funktion, wird mit BODY aufger-
//-					(string) $nWert			- Wert fuer JS Funktion			-
//-					(int)	 $nReceiveID	- Neue ID aus Insert in DB		-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.04.2011 - A. Bruckardt								-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//-					 7.05.2014 - B. Fischer									-
//-						- CLIENT_LOGISTIC eingebunden						-
//-					20.10.2014 - B. Fischer									-
//-						- $bMrqHelp, $bPmscHelp, $bSmHelp zugefuegt			-
//---------------------------------------------------------------------------

    function OwnHtmlBody(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sTitle,
        $sMode,
        $sOriginalFile,
        $sHelpFile = "",
        $sMsg = "",
        $sWert = "",
        $sMenu = "",
        $nReceiveID,
        $nAnzTabs = 1
    ) {
        $sBodyFunction = null;
        $nId = null;
        $sM = null;
        global $sBgColor;
        global $sBgColor2;
        global $bMrqHelp;
        global $bPmscHelp;
        global $bSmHelp;
        $nDefIdx = 1;

        $sRoleID = $_SESSION['Role'];                                    // Role ID merken

        if ($sBodyFunction == "") {
            if ($sBgColor2 != "") {
                echo "<body style='background:linear-gradient(".$sBgColor.", ".$sBgColor2.") no-repeat; background-size: 100% auto; min-height: 100%;'>\n";
            } else {
                echo "<body style='background-color:".$sBgColor.";'>\n";
            }
        } else {
            echo $sBodyFunction;
        }

        echo "<form name='cc' method=post action=".$sOriginalFile.">\n";
        echo "<TABLE class='ohne_rahmen'>\n";
        HtmlEmptyTabColums($nAnzTabs, "", "border:2px;");            // Spalten formatieren
        HtmlTrOpen();                                                    // TR Oeffnen
        echo "<TD colspan='".$nAnzTabs."' class='ohne_rahmen'>&nbsp;\n";
        if ($sMode != "edit" && $sMode != "insert") {
            echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";
        }
//		echo "<input type='button' value='Back' class='button' onclick=\"return funUnloadMe();\">\n";

        if ($aBerechtigung[$nBerID]['RW'] == 1) {
            if ($sMode != "edit" && $sMode != "insert") {
                echo "<input type='button' value='New' class='button' onclick=\"return perform('insert', 'wonder', '".$sMenu."');\">\n";
            }
        }

        echo "&nbsp;<input type='button' value='Vetting' class='button' onclick=\"return perform('Vetting', 	'".$nId."', '".$sM."');\">\n";

        if ($sHelpFile != "") {
            $sHelpFileName = match($sRoleID){
            CLIENT_REEDER, CLIENT_BROKER => $bSmHelp == true ? "S_".$sHelpFile : "",
      CLIENT_PMSC, CLIENT_LOGISTIC => $bPmscHelp == true ? "P_".$sHelpFile : "",
      default => $bMrqHelp == true ? "M_".$sHelpFile : "",
  }; // switch

		if ($sHelpFileName != "") {
            echo "&nbsp;<input type='button' value='Help' class='menu_help' onclick=\"window.open('help/".$sHelpFileName.".pdf');\">\n";
        }
	}

        if ($sRoleID != CLIENT_MRQ) {
            $aPersContact = GetPersonalContact($sRoleID);
            echo "<script type='text/javascript'> var aPersContact = ".json_encode(
                    $aPersContact,
                    JSON_THROW_ON_ERROR
                )."; </script>";
            echo "<input type='button' value='Your personal contact' class='button' onclick=\"PersonalContact(aPersContact, '".(is_countable(
                    $aPersContact
                ) ? count(
                    $aPersContact
                ) : 0)."', '".$sName."', '".$sTitle."', '".$_SESSION['myid']."', '".$_SESSION['whoiswho']."', '".$_SERVER['HTTP_HOST']."', '".$_SERVER['REQUEST_URI']."', '".$nMenuID."', '".$sRoleID."');\">\n";
        }

        if (($sRoleID == CLIENT_MRQ) &&
            (IsAdmHelpButtonEntitled($_SESSION['UID']) == true)) {
            echo "<input type='button' value='Admin Set Help' class='button' onclick=\"SetAdmHelp('".$sName."', '".$nMenuID."', '".$sOriginalFile."', '".$sHelpFile."');\">\n";
        }

        echo "</TD>\n";
        HtmlTrClose();                                                    // TR Schliessen

        HtmlTrOpen();                                                    // TR Oeffnen
        echo "<TD colspan='".$nAnzTabs."' class='ohne_rahmen' height='40' valign='bottom'>\n";
        echo "<span class='title text_schatten' id='title'>&nbsp;&nbsp;".$sTitle."</span>\n";
        echo "</TD>\n";
        HtmlTrClose();                                                    // TR Schliessen

        HtmlTrOpen();                                                    // TR Oeffnen
        if ($sMsg != "") {
            echo "<TD colspan='".$nAnzTabs."' class='ohne_rahmen' height='40px' valign='bottom'>\n";
            echo "<span class='error' id='error'> ".$sMsg." </span>\n";
            echo "</TD>\n";
        }
        HtmlTrClose();                                                    // TR Schliessen
    } // OwnHtmlBody()


//---------------------------------------------------------------------------
//- Name		:	OwnHtmlTabHeader										-
//- Descript	:	Tabellen Header fuer HTML Page erzeugen					-
//-					bzw. Spaltenueberschriften erzeugen.					-
//-																			-
//-				ACHTUNG. Aufgrund der vielen speziellen Besonderheiten		-
//-							kann nicht auf die LIB Funktion zurueck-		-
//-							gegriffen werden, sondern gibt es hier die 		-
//-							eigene Version									-
//-																			- 
//- Args		:	(string) $sName			- Name der HTML Page/Funktion...-
//- 				(array)  $aColumnheader	- Spaltenueberschriften			-
//-					(array)	 $aDbFields		- Datenbankfelder				-
//-					(bool)	 $bReadOnly		- Nur Anzeige					-
//-					(string) $sFilter		- Filterwert fuer evtl. sort	-
//-					(bool)	 $bExport		- File Format					-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.04.2011 - A. Bruckardt								-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//---------------------------------------------------------------------------

    function OwnHtmlTabHeader(
        $sName,
        $aColumnheader,
        $aDbFields,
        $sMode,
        $bReadOnly = false,
        $nAnzahlLeer = 2,
        $sFilter = "",
        $bExport = false,
        $bSort = false,
        $aColumsize = []
    ) {
        $bExport == true ? $nBorder = 1 : $nBorder = 0;
        $sMode == "insert" ? $bReadOnly = false : '';
        echo "<TABLE class='table' style='margin-top:10px;width:100%;' border='".$nBorder."'>\n";
        echo "	<thead ><TR>\n";


//---
//- Tabellenspalten (Ueberschriften) ausgeben
//---
        foreach ($aColumnheader AS $nKey => $sHeader) {
            $aDbFields[$nKey] != "" ? $sFn = $aDbFields[$nKey] : "";

            !empty($aColumsize) ? $sWidth = "width:".$aColumsize[$nKey].";" : $sWidth = "";
            echo "	<th class='tabheader' style='".$sWidth." vertical-align:top;' ".$sWrap.">".$sHeader."";

            if ($bSort == true) {
                switch ($sHeader)                                    // Sort Ausnahmen
                {
                    default:
                        switch ($sName) {
                            default:
                                echo "<span style='white-space:pre;'>";
                                echo "&nbsp;&nbsp;<a href='javascript:funOrderTab(\"".$sFn."\",\"".$nFilter."\",\"".$sShow."\",\"".$sAddStr."\")'><img src='images/pfeil_oben_b.gif' border=0></a>".
                                    "&nbsp;<a href='javascript:funOrderTab(\"".$sFn."%20DESC\",\"".$nFilter."\",\"".$sShow."\",\"".$sAddStr."\")'><img src='images/pfeil_unten_b.gif' border=0></a>";
                                echo "</span>";
                                break;
                        } // switch
                        break;
                } // switch
            }
            echo "</TH>\n";
        } // foreach


//---
//- Tabellenverlaengerung fuer z.B. Buttons 
//---
        echo "	<TH class='tabheader' colspan='".$nAnzahlLeer."' style='vertical-align: top;'>&nbsp;</TH>\n";
        echo "	</TR></thead>\n";
    } // OwnHtmlTabHeader()


//---------------------------------------------------------------------------
//- Name:	 	OwnHtmlBodyFoot												-
//- Descript:	HTML Tab Header Ende										-
//- Args:		(int) $nSeite		- aktuelle Seitennummer					-
//- Ret-Values:	keine (void)												-
//- created:	 6.04.2011 - A. Bruckardt									-
//- change:																	-
//---------------------------------------------------------------------------

    function OwnHtmlBodyFoot($nSeite, $sDbOrder = '', $sFilter = '')
    {
        echo "</TABLE>\n";
        echo "<input type='hidden' name='Seite' id='Seite' value=".$nSeite.">\n";

        if ($sDbOrder != '')                                            // aktuelle Sortierung merken
        {
            echo "<input type='hidden' name='orderby' id='orderby' value='".$sDbOrder."'>\n";
        }

        if ($sDbOrder != '')                                            // aktuellen Filter merken
        {
            echo "<input type='hidden' name='xfilter' id='xfilter' value='".$sFilter."'>\n";
        }

        //echo "<input type='hidden' name='receiveid' id='receiveid' value=". $nReceiveID .">";
        echo "</form>\n";
        echo "</body>\n";
    } // OwnHtmlBodyFoot()


//---------------------------------------------------------------------------
//- Name		: 	SelectFilter											-
//- Descript	:	Filter Auswahl											-
//- Args		:	(int)	 $nMenuID			- Menu ID					-
//-					(int)	 $nFilterID			- Filter ID					-
//-					(string) $sOriginalFile		- Original Filename			-
//-					(string) $sWhat				- Was						-
//-					(int)	 $nAnzTabs			- Anzahl Tabs				-
//-					(int)	 $nRegFilter		- Region Filter				-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.04.2011 - A. Bruckardt								-
//- change		:	25.06.2019 - B. Fischer									-
//-						- nRegFilter zugefuegt								-
//---------------------------------------------------------------------------

    function SelectFilter($nMenuID, $nFilterID, $sOriginalFile, $sWhat, $nAnzTabs = 1, $nRegFilterId = 0)
    {
        $sJs = "";

        if ($sWhat != 'PMSC') {
            $sJs = "onchange='funFilter(this);'";
        } else {
            $nAnzTabs++;
        }

        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 1, 15);                    // Leerzeile ausgeben (Abstand)
        HtmlTrOpen();                                                    // TR oeffnen


//---
//- Aktiv/Passiv Filter
//---
        $aData = ['all', 'active', 'non active'];

        echo "<TD class='norm_text ohne_rahmen'> Select ".$sWhat.":\n";
        echo "<SELECT class='width_100px' name='filter' id='filter' ".$sJs.">\n";

        foreach ($aData AS $nKey => $sText) {
            $sSelect = $nFilterID == $nKey ? 'selected' : '';
            echo "<OPTION value='".$nKey."' ".$sSelect.">$sText</OPTION>\n";
        } // foreach

        echo "</SELECT>\n";
        echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
        echo "</TD>\n";


        if ($sWhat == 'PMSC') {
//---
//- Westafrika / Indian Ocean Filter
//---
            $aReg = ['all', 'Westafrica', 'India Ocean'];
            echo "<TD class='norm_text ohne_rahmen'> Select region:\n";
            //	echo "<SELECT class='width_100px' name='RegFilter' id='RegFilter' onchange='funRegFilter(this);'>\n";
            echo "<SELECT class='width_110px' name='RegFilter' id='RegFilter'>\n";

            foreach ($aReg AS $nRegKey => $sRegText) {
                $sSelect = $nRegFilterId == $nRegKey ? 'selected' : '';
                echo "<OPTION value='".$nRegKey."' ".$sSelect.">$sRegText</OPTION>\n";
            } // foreach

            echo "</SELECT>\n";
            echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
            echo "</TD>\n";


// //---
// //- View Button
// //---
            HtmlMakeInputField(
                "SetFilter",
                "button",
                "button_border",
                "Select",
                true,
                "",
                "",
                "onclick=\"javascript:SelFilter('".$nMenuID."');\"",
                1,
                "class='ohne_rahmen'"
            );
        }


        HtmlTrClose();                                                    // TR schliessen

    } // SelectFilter()


?>