<?php

//---------------------------------------------------------------------------
//- Name	: 	lov_vessels.php												-
//- Descript:	Aufbau der HTML Page Vessels Erfassung						-
//- created	:	 ?? - A. Bruckardt											-
//- change	:	16.12.2012 - B. Fischer										-
//-					- ID aus Tabelle entfernt								-
//-					- Vessel mindestmasse in Script geaendert				-
//-				17.12.2012 - B. Fischer										-
//-					- OwnHtmlBody() zugefuegt								-
//-				28.02.2013 - B. Fischer										-
//-					- DisplayFields()				geaendert				-
//-					- SaveMe()						geaendert				-
//-				 6.03.2013 - B. Fischer										-
//-					- DisplayRows()					geaendert				-
//-					- ShowFlag()					geaendert				-
//-				29.04.2013 - B. Fischer										-
//-					- SaveMe()						geaendert				-
//-					- DisplayFields()				geaendert				-
//-				 1.07.2013 - B. Fischer										-
//-					- SatPhone in Tabelle eingefuegt						-
//-					- DisplayFields()				geaendert				-
//-					- SaveMe()						geaendert				-
//-				 2.10.2013 - B. Fischer										-
//-					- OwnHtmlBody()					geaendert				-
//-				11.12.2013 - B. Fischer										-
//-					- SOURCE BEAUTIFY										-
//-				20.10.2014 - B. Fischer										-
//-					- OwnHtmlBody()					geaendert				-
//-																			-
//- 			 6.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

    define('XBTOOLTIP', true);                                            // XBT - Cross-Browser Tooltip aktivieren

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    DisplayRows();
    SaveMe();
    DeleteMe();
    OwnHtmlTabHeader();
    OwnHtmlBody();
    */

    require_once('lib/constant.php');                                // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                    // Lib Funktionen
    require_once('lib/functions.php');                                    // Lib Funktionen

//ShowGET();
//ShowPOST();

    $bSqlExecAUS = false;                                                // speichern der Datensaetze


//---
//- Vars belegen
//---
    $nUID = $_SESSION['UID'];                                    // User ID
    $aBerechtigung = $_SESSION['Auth'];                                // Berechtigungsarray
    $nMenuID = $_GET['B'];                                        // MenuID
    $nBerID = -1;                                                // BerechtigungsID
    $sName = "vessels";                                        // Name HTML Funktion
    $sHelpFile = "ships";                                            // Hilfedatei
    $sOriginalFile = basename(__FILE__);                                // Original Filename
    $sMode = $_GET["mode"];                                    // Modus uebernehmen
    $nDsnr = $_GET["key"];                                        // Datensatznummer
    $nClientID = $_GET['client'] ?? 0;        // Client ID
    $sTable = "lov_vessels";                                    // DB Tabellenname
    $sLogTable = "Ships";                                            // Logfile Tabelle
    $sTitle = "Ships Base Data";                                // Tabellentitel
    $sJSFileName = "lov_vessels";                                    // JavaScript File
    $aColumnheader = [
        "Name",
        "IMO",
        "Flag",
        "Type",
        "Building Year",
        "Length [m]",
        "Breadth [m]",
        "Speed [kn]",
        "Ship eMail",
        "Sat Phone Ship",
        "active ",
    ];
    $aDbFields = [
        "name",
        "IMO",
        "flag",
        "type",
        "year_of_building",
        "length",
        "width",
        "speed",
        "eMail",
        "SatPhone",
        "deleted",
    ];
    $aMandatory = [
        "name",
        "IMO",
        "fk_flag",
        "fk_type",
        "year_of_building",
        "length",
        "width",
        "speed",
    ];  // Pflichtfelder (alle)
    $sDbOrder = "ORDER BY ";
    $bReadOnly = true;                                                // Default nur Tabelle anzeigen
    $nSeite = 0;                                                // Seitenzahl
    $nMaxRows = 20;                                                // Max Anzahl Zeile pro Seite
    $nAnzahl = 0;                                                // Anzahl Datensaetze aus DB
    $nReceiveID = 0;


    if (!isset($_GET['m']) && isset($_POST['menu']))                    // gemerkte Menuekennung wieder verwenden
    {
        $_GET['m'] = SecureInput($_POST['menu']);
    }

// evtl wurde per AJAX ein anderer DS gelesen und die ID ge�ndert!
    if (isset($_POST['VesselID']) && is_numeric($_POST['VesselID']) && $_POST['VesselID'] > 0) {
        $nDsnr = SecureInput($_POST['VesselID']);
    }


//---
//- BerechtigungsID ermitteln
//---
//protoc("lov_vessels MenuID: ", $nMenuID);
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }


//---
//- HTML Ueberparameter auswerten
//---
// per default soll nach Namen sortiert werden
    isset($_GET['orderby']) && $_GET['orderby'] != "" ? $sDbOrder .= $_GET['orderby'] : $sDbOrder .= "Name";
    isset($_GET['a']) && $_GET['a'] != "" ? $sActive = $_GET['a'] : $sActive = "active";


    if (isset($_GET['Seite']) && $_GET['Seite'] != "") {
        $nSeite = $_GET['Seite'];
    } else {
        isset($_POST['Seite']) && $_POST['Seite'] != "" ? $nSeite = SecureInput($_POST['Seite']) : $nSeite = 0;
        if ($sMode == "next") {
            $nSeite++;
        }

        if ($sMode == "previous") {
            $nSeite--;
        }
    }

    switch ($sMode) {
        case 'edit':
        case 'insert':
            $bReadOnly = false;                                            // Felder freigeben
            break;

	case 'save':
		$nReceiveID = SaveMe($_POST, $nDsnr, $aDbFields, $sTable, $sLogTable, $nClientID);	// Aenderungen speichern
		$nDsnr = 0;
		break;

        case 'delete':
            $sMsg = DeleteMe($nDsnr, $sTable, $nUID);
            $nDsnr = 0;
            break;

        case 'undelete':
            $sMsg = UnDeleteMe($nDsnr, $sTable);
            $nDsnr = 0;
            break;

        default:
            $nDsnr = 0;
            break;
    } // switch $sMode


//---
//- JavaScript
//---
    $sJs = "

			var popup = null; // master data ship types


			function SubmitVessels(mode, key) 
			{
				if (popup && !popup.closed) 
					popup.close();

				document.data.action='".$sOriginalFile."?B=".$nMenuID."&a=".$sActive."&m=".$_GET['m']."&key='+key+'&mode='+mode;
				document.data.submit();
			} // SubmitVessels


			function ValueChanged(sFn) 
			{
				if (sFn == 'IMO')
					return IMOChanged(sFn, '".json_encode($aMandatory)."');

				if (!CheckData(".Date('Y').", sFn)) 
					return false;

				return true;
			} // ValueChanged


			function perform(mode, key)	
			{
				switch (mode) 
				{
					case 'save':
						if (!CheckMandatories('".json_encode($aMandatory)."')) 
							return false;

						if (!CheckData(".Date('Y')."))
							return false;

						break;

					case 'delete':
						if (!confirm('Do you really want to deactivate this ship?'))
							return false;

						break;

					case 'shiptypes':
						popup = funOpenShiptypes($nMenuID, '$sOriginalFile');
						return; // TODO --- Danach muss der Inhalt des hiesigen SELECT-Felds aktualisiert werden!

				} // switch

				return PerformVessels(mode, key);
			} // perform()


			function FilterMe(obj) 
			{
				var idx=obj.selectedIndex;
				var selected=obj.options[idx].value;
				var o = document.getElementById('reading');
				if (o)
					o.innerHTML = 'reading data ...';

				self.location='".$sOriginalFile."?B=".$nMenuID."&m=".$_GET['m']."&a=' + selected; 
			} // FilterMe


			function funOrderTab(s_spalte, sFilter, menu)
		 	{
		 		document.data.action='".$sOriginalFile."?B=".$nMenuID."&a=".$sActive."&mode=order&orderby='+s_spalte+'&filter='+sFilter+'&m='+menu+'';
		 		document.data.submit();
		 	}  // funOrderTab()


		";


//---
//- DB Vars
//---
    if ($sMode == "insert")                                                // Neuen Satz einfuegen
    {
        $nDsnr = 0;
        $aDbData[1] = [''];                                        // alle Felder leer
    } else {
        $sSql = "	SELECT		".$sTable.".*
							, lov_ship_types.ShipType 		AS type
							, lov_countries.country
							, lov_countries.flag
				FROM 		".$sTable." 
				LEFT JOIN 	lov_ship_types 			ON fk_type = lov_ship_types.ID
				LEFT JOIN 	lov_countries 			ON fk_flag = lov_countries.ID
			";

        if ($nDsnr > 0)                                                    // edit mode
        {
            $sSql .= " WHERE ".$sTable.".ID = ".$nDsnr."";
        } else {
            switch ($sActive) {
                case 'active':
                    $sSql .= " WHERE ".$sTable.".deleted IS NULL ";
                    break;

                case 'non active':
                    $sSql .= "WHERE ".$sTable.".deleted IS NOT NULL ";
                    break;

                case 'all':
                    break;
            } // switch $sActive
        }

        $sSql .= " ".$sDbOrder.";";
        //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDbData = $db->GetDBAssoc($sSql);
        unset($db);
    }


    $nAnzahl = sizeof($aDbData);

//DebugArray($aDbData);


//---
//- HTML Start Bereich erzeugen
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);        // HTML Header aufbauen (lib)
    OwnHtmlBody(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sTitle,
        $sMode,
        $sOriginalFile,
        $sHelpFile,
        $sMsg,
        $nDsnr,
        $_GET['m'],
        '',
        $nReceiveID,
        $sJSFileName
    );    // HTML Body aufbauen (lib)


//---
//- Eigener Daten-/Tabellenbereich
//---
    if ($sMode == 'edit' || $sMode == 'insert') {
        echo "</TABLE>\n";
        DisplayFields(
            $aBerechtigung,
            $sTable,
            $sMode,
            $nDsnr,
            $aDbData,
            $aDbFields,
            $aColumnheader,
            $bReadOnly,
            $sOriginalFile
        );
    } else {
        OwnFilter($sActive, $sOriginalFile, $nMenuID);
        echo "</TABLE>\n";
        HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, '', 2, '', '', $bReadOnly, $bReadOnly);
        DisplayRows(
            $aBerechtigung,
            $nBerID,
            $nMenuID,
            $aDbData,
            $aDbFields,
            $aColumnheader,
            $bReadOnly,
            $nDsnr,
            $position,
            $nSeite,
            $nAnzahl,
            $nMaxRows,
            $nReceiveID
        );
        HtmlTabHeaderFoot($sName);
    }


//---
//- HTML End Bereich erzeugen
//---
    if ($sMode == 'insert' || $sMode == 'edit') {
        echo "<span class='MandantoryField'>* = Mandatory fields</span>";
    } else {
        echo "<input type='hidden' name='Seite' id='Seite' value=".$nSeite.">\n";
        echo "<input type='hidden' name='receiveid' id='receiveid' value=".$nReceiveID.">\n";
    }

    HtmlMakeInputField("menu", "hidden", "", $_GET['m'], true);            // Menuekennung merken
    HtmlMakeInputField("VesselID", "hidden", "", $nDsnr, true);            // ID wird evtl. durch AJAX ausgetauscht
    HtmlBodyFoot($sName);                                                // Body Ende
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 

//---------------------------------------------------------------------------
//- Name		:	DisplayFields											-
//- Descript	:	Tabelle mit Inputfelder fuer Programm Konfiguration		-
//-					HTML Dialog	erzeugen									-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(string) $sMode			- Modus (z.B. Edit)				-
//-					(int)    $nDsnr			- Datensatznummer				-
//-					(bool)   $bReadOnly		- Nur Lesemodus (schreibgesch.) -
//-					(string) $sOriginalFile	- dieser Filename hier			-
//- Ret-Values	:	keine (void)											-
//- created		:	22.06.2010 - B. Fischer									-
//- change		:	28.02.2013 - B. Fischer									-
//-						- Speed mit Nachkommastelle und MyNumberFormat		-
//-					29.04.2013 - B. Fischer									-
//-						- eMail zugefuegt									-
//-					 1.07.2013 - B. Fischer									-
//-						- SatPhone zugefuegt								-
//---------------------------------------------------------------------------

    function DisplayFields(
        $aBerechtigung,
        $sTable,
        $sMode,
        $nDsnr,
        $aDbData,
        $aDbFields,
        $aColumnheader,
        $bReadOnly,
        $sOriginalFile
    ) {
        $nMaxCol = 5;
        $nLabelColumn = 2;
        $nTabIndex = 0;

        echo "<TABLE class='ohne_rahmen'>\n";

        HtmlSubTableStart($nMaxCol, "table_ohneRahmen");                // Neue Tabelle
        HtmlEmptyTabColums($nMaxCol, "table_ohneRahmen");

        $nZeile = 0;

        foreach ($aDbData as $nDbKey => $aDbEntry) {
            foreach ($aDbFields as $nKey => $sFn) {
                $sText = "";                                        // Ausgabetext
                $sStyle2 = "";                                        // Style
                $sInputAdd = "";                                        // checked loschen
                $sJs = "";
                $bDontView = false;
                $bDontShow = false;
                $nTabs = 3;
                $sType = "text";
                $sChk = "";
                $sText = $aDbEntry[$sFn];
                $nShowArt = $bReadOnly ? 0 : 1;
                $bMandatory = true;                                    // alles Pflichtfelder
                $sOption = '';

                switch ($sFn)                                            // Auswerten den Feldnamens
                {
                    case "ID":
                        $sStyle2 = "width:30px;";
                        $nShowArt = 0;
                        break;

                    case "IMO":
                        $sStyle2 = "width:50px;";
                        $sOption = " maxlength='7' onchange=\"return ValueChanged('".$sFn."');\"";
                        break;

                    case "name":
                        $sStyle2 = "width:300px;white-space:nowrap;";
                        break;

                    case "year_of_building":
                        $sStyle2 = "width:30px;";
                        $sOption = " maxlength='4'";
                        break;

                    case "length":
                    case "width":
                        $sStyle2 = "width:26px;text-align:right;";
                        $sOption = " maxlength='3'";
                        break;

                    case "speed":
                        $sText = MyNumberFormat($sText, 1);
                        $sStyle2 = "width:26px;text-align:right;";
                        $sOption = " maxlength='4'";
                        break;

                    case "flag":
                        $sStyle2 = "valign='top'";
                        break;

                    case "eMail":
                        $bMandatory = false;                            // kein Pflichtfeld
                        $sStyle2 = "width:250px;white-space:nowrap;";
                        break;

                    case "SatPhone":
                        $bMandatory = false;                            // kein Pflichtfeld
                        $sStyle2 = "white-space:nowrap;";
                        break;

                    case "deleted":
                        $bMandatory = false;                            // kein Pflichtfeld
                        $sStyle2 = "width:20px;text-align:center;";
                        $nShowArt = 0;
                        break;

                    default:
                        $sStyle2 = "width:120px;white-space:nowrap;";
                        break;
                } // switch

                $sStyle = $sStyle2;


                if ($bDontView == false) {
                    if ($bDontShow) {
                        HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);    // Leerzeile ausgeben (Abstand)
                    } else {
                        echo "	<TR>\n";
                        HtmlMakeLabel(
                            $aColumnheader[$nKey].":",
                            'ohne_rahmen text_norm',
                            'vertical-align:top;white-space:nowrap;',
                            $nLabelColumn,
                            $bMandatory
                        );

                        switch ($sFn) {
                            case "type":
                                SelectType($aDbEntry['fk_type'], "tabindex='".++$nTabIndex."'");
                                break;

                            case "flag":
                                $sFlag = SelectFlag(
                                    $aDbEntry['fk_flag'],
                                    "valign='top'",
                                    "tabindex='".++$nTabIndex."'",
                                    'medium'
                                );
                                break;

                            case "IMO":
                                echo "<TD class='td_ohneRahmen' colspan='".$nTabs."'>";
                                HtmlMakeInputField(
                                    $sFn,
                                    $sType,
                                    "",
                                    $sText,
                                    $nShowArt == 0,
                                    $sStyle,
                                    "tabindex='".++$nTabIndex."'".$sOption,
                                    $sJs,
                                    $nTabs,
                                    'NoTD'
                                );
                                // Hinweisfeld dass per AJAX Daten gelesen werden
                                echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
                                echo "</TD>\n";
                                break;

                            case "deleted":
                                $sText = $sText == '' ? "<img src='images/ok.jpg' border=0>" : "<img src='images/nok.jpg' border=0>";
                                echo "<TD class='td_ohneRahmen' ".$sStyle."> ".$sText."</TD>\n";
                                break;

                            default:
                                HtmlMakeInputField(
                                    $sFn,
                                    $sType,
                                    "",
                                    $sText,
                                    $nShowArt == 0,
                                    $sStyle,
                                    "tabindex='".++$nTabIndex."'".$sOption,
                                    $sJs,
                                    $nTabs,
                                    'class=td_ohneRahmen'
                                );
                                break;
                        } // switch $sfN

                        echo "	</TR>\n";

                        if ($sFn == 'flag')                                // Flagge in einer eigenen Zeile anzeigen
                        {
                            echo "	<TR>\n";
                            HtmlMakeLabel('', 'ohne_rahmen text_norm', '', $nLabelColumn, false);
                            ShowFlag($sFlag, $sStyle, 'small');
                            echo "	</TR>\n";
                        } // switch $sfN
                    }
                }
            } // foreach
        } // foreach

        HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);                // Leerzeile ausgeben (Abstand)
        HtmlSubTableEnd();                                                // Tabelle beenden
        echo "</TABLE>\n";
    } // DisplayFields()


//---------------------------------------------------------------------------
//- Name		:	DisplayRows												-
//- Descript	:	HTML Tabelle fuer Agent Verwaltung erzeugen				-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(array)	 $aOrigDbData	- Assoziat. Array aus DB Daten	-
//-					(array)  $aDbFields		- DB Feldnamen (tab.namen)		-
//-					(array)  $aColumnheader - Tabellenbezeichnungen			-
//-					(bool)	 $bReadOnly		- Datenfelder nur lesen / edit	-
//-					(int)	 $nDsnr			- Datensatznummer fuer Edit		-
//-					(string) $sPosition		- Position fuer Rechte			-
//-					(int)	 $nSeite		- Seitenzahl (blaettern)		-
//-					(int)	 $nAnzahl		- Ges Anzahl Datensaetze		-
//-					(int)	 $nMaxRows		- Max Anzahl Zeilen anzeigen	-
//-					(int)	 $nReceiveID	- Agent ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.4.2011 - B. Fischer									-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//-					 6.03.2013 - B. Fischer									-
//-						- Flag Vergr.effekt (onmouseover) deaktiviert		-
//---------------------------------------------------------------------------

    function DisplayRows(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $aOrigDbData,
        $aDbFields,
        $aColumnheader,
        $bReadOnly,
        $nDsnr,
        $sPosition,
        $nSeite,
        $nAnzahl,
        $nMaxRows,
        $nReceiveID
    ) {
        $sOriginalFile = basename(__FILE__);
        $nZeile = 0;
        $nOffset = 0;

        $aDbData = $aOrigDbData;
        foreach ($aDbData as $nDbKey => $aDbEntry) {
            echo "<TR>\n";
            //DebugArray($aDbEntry);

            foreach ($aDbFields as $nKey => $sFn) {
                $nId = $aDbEntry['ID'];                            // Bnr ID
                $sType = "text";                                    // default Textfeld
                $sText = "";                                        // Ausgabetext
                $sStyle2 = "";                                        // Style
                $sOption = "";                                        // Option
                $nShowArt = $bReadOnly ? 0 : 1;                        // 0 = nur Anzeige, 1 = Inputfield

                if ($nZeile % 2 == 0) {
                    $sStyleFirst = "'";
                } else {
                    $sStyleFirst = "'background-color:Gainsboro;";
                }

                $sText = $aDbEntry[$sFn];

                switch ($sFn)                                            // Auswerten den Feldnamens
                {
                    case "ID":
                        $sStyle2 = "width:30px;";
                        $nShowArt = 0;
                        break;

                    case "IMO":
                        $sStyle2 = "width:50px;";
                        $sOption = " maxlength='7'";
                        break;

                    case "name":
                        $sStyle2 = "width:300px;white-space:nowrap;";
                        break;

                    case "year_of_building":
                        $sStyle2 = "width:30px;";
                        $sOption = " maxlength='4'";
                        break;

                    case "length":
                    case "width":
                        $sStyle2 = "width:26px;text-align:right;";
                        $sOption = " maxlength='3'";
                        break;

                    case "speed":
                        $sText = MyNumberFormat($sText, 1);
                        $sStyle2 = "width:26px;text-align:right;";
                        $sOption = " maxlength='4'";
                        break;

                    case "flag":
                        $sStyle2 = "text-align:left;white-space:nowrap;";
                        break;

                    case "deleted":
                        $sStyle2 = "width:20px;text-align:center;";
                        $nShowArt = 0;
                        break;

                    default:
                        $sStyle2 = "width:120px;white-space:nowrap;";
                        break;
                } // switch

                $sStyle = "style=".$sStyleFirst.$sStyle2."'";

                if ($nShowArt != 0 && $nDsnr == $nId)                    // das passiert hier nicht mehr
                {
                    switch ($sFn) {
                        case "flag":
                            SelectFlag($aDbEntry['fk_flag'], "tabindex='".++$nTabIndex."'", "valign='top'");
                            break;

                        case "type":
                            SelectType($aDbEntry['fk_type']);
                            break;

                        default:
                            echo "<TD><input type=text ".$sStyle." name='".$sFn."' id='".$sFn."' value='".$sText."' ".$sOption."></TD>\n";
                            break;
                    } // switch
                } else {
                    switch ($sFn) {
                        case "flag":
                            if ($sText != "") {
                                echo "<TD ".$sStyle.">";
                                $sImg = "<img src=\"images/flags/medium/".$sText."\" title=\"".$sText."\" alt=\"".$sText."\" border=0>";
                                $sImg = htmlentities($sImg, ENT_QUOTES);
                                $sOnMouseOver = "";
                                $sText = htmlentities((string)$sText, ENT_QUOTES);
                                $sTitle = htmlentities((string)$aDbEntry['country'], ENT_QUOTES);
                                echo "<img src=\"images/flags/tiny/".$sText."\" title=\"".$sTitle."\" alt=\"".$sTitle."\" ".$sOnMouseOver." border=0>";
                                $sText = $aDbEntry['country'];
                                echo '&nbsp;', htmlentities((string)$sText, ENT_QUOTES);
                                echo "</TD>\n";
                            } else {
                                echo "<TD ".$sStyle.">&nbsp;</TD>\n";
                            }
                            break;

                        case "deleted":
                            $sText = $sText == '' ? "<img src='images/ok.jpg' border=0>" : "<img src='images/nok.jpg' border=0>";
                            echo "<TD ".$sStyle."> ".$sText."</TD>\n";
                            break;

                        default:
                            echo "<TD ".$sStyle."> ".$sText."</TD>\n";
                            break;
                    } // switch
                }
            } // foreach

            $sStyle = "style=".$sStyleFirst."'";
            if ($bReadOnly == true) {
                if ($aBerechtigung[$nBerID]['RW'] == 1 && $nDsnr == 0) {
                    if ($aDbEntry['deleted'] == '') {
                        echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                        echo "<input class='button_border' ".$sStyle." type='button' value='edit' name='edit' onclick=\"javascript:perform('edit','".$nId."');\">\n";
                        echo "</TD>\n";
                        echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                        echo "<input class='button_border' ".$sStyle." type='button' value='deactivate' name='delete' onclick=\"javascript:perform('delete','".$nId."');\">\n";
                        echo "</TD>\n";
                    } else {
                        echo "<TD class='width_button_bordero' ".$sStyle.">&nbsp;</TD>\n";    // empty cell
                        echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                        echo "<input class='button_border' ".$sStyle." type='button' value='activate' name='undelete' onclick=\"javascript:perform('undelete','".$nId."');\">\n";
                        echo "</TD>\n";
                    }
                } else {
                    echo "<TD class='width_button_bordero' colspan='2' ".$sStyle.">&nbsp;</TD>\n";
                }
            } else {
                if ($nDsnr == $nId)                                        // ist hier obsolet
                {
                    echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                    echo "<input class='button_border' ".$sStyle." type='button' value='save' name='save' onclick=\"javascript:perform('save','".$nId."');\">\n";
                    echo "</TD>\n";
                    echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                    echo "<input class='button_border' ".$sStyle." type='button' value='cancel' name='cancel' onclick=\"javascript:perform('cancel','".$nId."');\">\n";
                    echo "</TD>\n";
                } else {
                    echo "<TD class='width_button_bordero' colspan='2' ".$sStyle.">&nbsp;</TD>\n";
                }
            }
            echo "	</TR>\n";
            $nZeile++;
        } // foreach
    } // DisplayRows()


//---------------------------------------------------------------------------
//- Name		:	SaveMe													-
//- Descript	:	Im HTML Formular erfasste Daten in DB Speichern			-
//- Args		:	(array)	 $aPostData		- Daten aus Formular (POST)		-
//-					(int)	 $nDsnr			- Datensatznummer				-
//-					(array)  $aDbFields		- DB Feldnamen (tab.namen)		-
//-					(string) $sTable		- DB Tabellenname				-
//-					(string) $sLogTable		- fuer Stammdatenprotokoll		-
//-					(int)	 $nClientID		- angelegt von Client ID		-
//-					 							falls >0 sonst von MRQ		-
//- Ret-Values	:	(bool) true = ok, false = Datenbankfehler				-
//- created		:	 6.04.2011 - B. Fischer									-
//- changes		:	28.02.2013 - B. Fischer									-
//-						- SecureInput vor sqlPrepare bei Speed				-
//-					29.04.2013 - B. Fischer									-
//-						- eMail zugefuegt									-
//-					 1.07.2013 - B. Fischer									-
//-						- SatPhone zugefuegt								-
//---------------------------------------------------------------------------

    function SaveMe($aPostData, $nDsnr, $aDbFields, $sTable, $sLogTable, $nClientID)
    {
        $nReceiveId = null;
        global $bSqlExecAUS;
        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            DebugArray($aPostData);                                        // Debugausgabe des Arrays
        }

        $sName = SecureInput($aPostData['name']);
        $sName = strtoupper($sName);
        $nYear = sqlPrepareNumber(SecureInput($aPostData['year_of_building']));
        $nType = sqlPrepareNumber(SecureInput($aPostData['fk_type']));
        $nLength = sqlPrepareNumber(SecureInput($aPostData['length']));
        $nWidth = sqlPrepareNumber(SecureInput($aPostData['width']));
        $nSpeed = SecureInput(sqlPrepareNumber($aPostData['speed']));
        $nFlag = sqlPrepareNumber(SecureInput($aPostData['fk_flag']));
        $nIMO = sqlPrepareNumber(SecureInput($aPostData['IMO']));
        $sEMail = SecureInput($aPostData['eMail']);
        $sSatPhone = SecureInput($aPostData['SatPhone']);

        if ($nDsnr == 0) {
            $sSql = "INSERT INTO ".$sTable." 
							(	IMO,
								Name,
								year_of_Building,
								fk_type,
								length,
								width,
								speed,
								fk_flag,
								eMail,
								SatPhone,
								fk_creator
							) 
					VALUES 	(	
								".$nIMO.",
								'".$sName."',
								".$nYear.",
								".$nType.",
								".$nLength.",
								".$nWidth.",
								".$nSpeed.",
								".$nFlag.",
								'".$sEMail."',
								'".$sSatPhone."',
								".$nClientID."
							)
				;";

            //ProtocN("lov_vessels: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            if ($bSqlExecAUS == false) {
                $db = new db();
                $aDbResult = $db->execute($sSql);
                $nReceiveId = $db->insert_id();
                unset($db);

                if ($aDbResult == false) {
                    return 0;
                }
            }

            WriteStProt("Table: ".$sLogTable." ".$sName." created");

            return $nReceiveId;
        } else {
            $sSql = "UPDATE 	".$sTable."  
					SET 	IMO					= ".$nIMO.",
						 	name				= '".$sName."',
						 	year_of_Building 	= ".$nYear.",
						 	fk_type				= ".$nType.",
						 	length				= ".$nLength.",
						 	width				= ".$nWidth.",
						 	speed				= ".$nSpeed.",
						 	fk_flag				= ".$nFlag.",
						 	eMail				= '".$sEMail."',
						 	SatPhone			= '".$sSatPhone."'
					WHERE 	ID = ".$nDsnr.";
		";

            //ProtocN("lov_vessels: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false) {
                $db = new db();
                $aDbResult = $db->execute($sSql);
                unset($db);

                if ($aDbResult == false) {
                    return 0;
                }
            }

            WriteStProt("Table: ".$sLogTable." ".$sName." changed");

            return 0;
        }
    } // SaveMe()


//---------------------------------------------------------------------------
//- Name		:	DeleteMe												-
//- Descript	:	Datensatz als geloescht markieren						-
//- Args		:	(int)	 $nDsnr		- Datensatznummer					-
//-					(string) $sTable	- DB-Tabelle						-
//-					(int)	 $nUID		- User ID							-
//- Ret-Values	:	(string) $sRetValue	- Fehlertext oder leer wenn ok		-
//- created		:	  														-
//- changes		:															-
//---------------------------------------------------------------------------

    function DeleteMe($nDsnr, $sTable, $nUID)
    {
        global $bSqlExecAUS;
        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");
        }

        $sRetValue = "";
        $sSql = "UPDATE ".$sTable." SET deleted = CURRENT_TIMESTAMP, deletedBy = ".$nUID." WHERE ID = ".$nDsnr."";
        //ProtocN("lov_vessels: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);

            if ($aDbResult == false) {
                return "Error deactivating ship";
            }
        }

        WriteStProt("Table: ".$sTable." Ship ID: ".$nDsnr." deactivated");

        return $sRetValue;
    } // DeleteMe()


//---------------------------------------------------------------------------
//- Name		:	UnDeleteMe												-
//- Descript	:	DS Loeschmarkierung aufheben								-
//- Args		:	(int)	 $nDsnr		- Datensatznummer					-
//-					(string) $sTable	- DB-Tabelle						-
//- Ret-Values	:	(string) $sRetValue	- Fehlertext oder leer wenn ok		-
//- created		:	22.01.2013 A.Bruckardt  														-
//- changes		:															-
//---------------------------------------------------------------------------

    function UnDeleteMe($nDsnr, $sTable)
    {
        global $bSqlExecAUS;
        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");
        }

        $sRetValue = "";
        $sSql = "UPDATE ".$sTable." SET deleted = NULL, deletedBy = NULL WHERE ID = ".$nDsnr."";
        //ProtocN("lov_vessels: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);

            if ($aDbResult == false) {
                return "Error activating ship";
            }
        }

        WriteStProt("Table: ".$sTable." Ship ID: ".$nDsnr." re-activated");

        return $sRetValue;
    } // UnDeleteMe()


//---------------------------------------------------------------------------
//- Name		:	SelectType												-
//- Descript	:	HTML Selectionsbox (DropDown) ship type					-
//- Args		:	(string) $nType	- Type ID								-
//- Ret-Values	:	keine (void)											-
//- created		:	 A.Bruckardt											-
//- changes		:	 														-
//---------------------------------------------------------------------------

    function SelectType($nType, $sInputAdd)
    {
        $sSql = "	SELECT		*
					FROM		lov_ship_types
					WHERE		deleted IS NULL
					ORDER BY	ShipType
				;";
        //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aTypes = $db->GetDBAssoc($sSql);
        unset($db);

        echo "<td class='td_ohneRahmen' style='white-space:nowrap;'>\n";
        echo "<SELECT class='width_180px' name='fk_type' id='fk_type' ".$sInputAdd." onChange=\"CheckType(this.options[this.selectedIndex].value)\">\n";
        echo "			<OPTION value=0>&nbsp;</OPTION>\n";        // Erstes Feld leer

        foreach ($aTypes AS $nKey => $aType) {
            $nType == $aType['ID'] ? $sSelect = " selected" : $sSelect = "";
            echo "			<OPTION value='".$aType['ID']."' ".$sSelect."> ".$aType['ShipType']."</OPTION>\n";
        } // foreach

        echo "</select>\n";
//	// Verzweigung in die Master Data
//	// Auf Wunsch von Herrn Diegner entfernt
        echo "</td>\n";
    } // SelectType()


//---------------------------------------------------------------------------
//- Name		:	SelectFlag												-
//- Descript	:	HTML Selectionsbox (DropDown) flag (country)			-
//- Args		:	(string) $nType	- Type ID								-
//- Ret-Values	:	keine (void)											-
//- created		:	07.01.2013	- A.Bruckardt								-
//- changes		:	 														-
//---------------------------------------------------------------------------

    function SelectFlag($nCountry, $sStyle, $sInputAdd, $sFlagSize = 'small')
    {
        $sSql = "	SELECT		*
					FROM		lov_countries
					WHERE		active = 1
					ORDER BY	country
				;";
        //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aCountries = $db->GetDBAssoc($sSql);
        unset($db);

        echo "<td class='td_ohneRahmen' ".$sStyle.">\n";
        echo "<SELECT name='fk_flag' id='fk_flag' ".$sInputAdd." onChange=\"CheckFlag(this.options[this.selectedIndex].value, 'flag', 'small')\">\n";
        echo "			<OPTION value=0>&nbsp;</OPTION>\n";        // Erstes Feld leer
        $sFlag = '';

        foreach ($aCountries AS $nKey => $aCountry) {
            $sSelect = '';
            if ($nCountry == $aCountry['ID']) {
                $sSelect = ' selected';
                $sFlag = $aCountry['flag'];
            }
            echo "			<OPTION value='".$aCountry['ID']."' ".$sSelect."> ".$aCountry['country']."</OPTION>\n";
            // Folgendes funktioniert leider nur im FF - im IE auch, dort aber ohne Bilder (style wird dort komplett ignoriert)
            //echo "			<OPTION style=\"background:url('images/flags/tiny/".$aCountry['flag']."') left center no-repeat;  padding-left:30px; padding-top:2px; padding-bottom:2px;\" value='". $aCountry['ID'] ."' ". $sSelect ."> ". $aCountry['country'] ."</OPTION>\n";
        } // foreach

        echo "</select>\n";
        echo "</td>\n";

        return $sFlag;
    } // SelectFlag()


//---------------------------------------------------------------------------
//- Name		:	ShowFlag												-
//- Descript	:	Anzeigen der Flagge										-
//- Args		:	(string) $sFlag		- Flagge (Filename)					-
//-					(string) $sStyle	- Style								-
//-					(string) $sFlagSize	- Flaggengroesse					-
//- Ret-Values	:	keine (void)											-
//- created		:	07.01.2013	- A.Bruckardt								-
//- changes		:	 6.03.2013 - B. Fischer									-
//-						- Vergroesserungseffekt (onmouseover) deaktiviert	-
//---------------------------------------------------------------------------

    function ShowFlag($sFlag, $sStyle, $sFlagSize = 'small')
    {
        // Flagge anzeigen
        echo "<td class='td_ohneRahmen' $sStyle>\n";
        if ($sFlag == '') {
            echo "<img id='flag' src=\"images/spacer.gif\" title='' alt='' border=0></TD>\n";
        } else                                                            // Tooltipp bauen
        {
            $sImg = "<img src=\"images/flags/medium/".$sFlag."\" title=\"".$sFlag."\" alt=\"".$sFlag."\" border=0>";
            $sImg = htmlentities($sImg, ENT_QUOTES);
            $sOnMouseOver = "";
            echo "<img id='flag' src=\"images/flags/".$sFlagSize."/".$sFlag."\" title=\"".$sFlag."\" alt=\"".$sFlag."\" ".$sOnMouseOver." border=0></TD>\n";
        }
        echo "</td>\n";
    } // SelectFlag()


//---------------------------------------------------------------------------
//- Name		: 	OwnHtmlBody												-
//- Descript	:	HTML Body erzeugen										-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//- 				(string) $sTitle		- HTML Seitentitel				-
//-					(bool) 	 $sMode			- Bearbeitungsmodus				-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(string) $sHelpFile		- Hilfetext Dateiname			-
//-					(string) $sMsg			- Message (optional)			-
//-					(string) $nWert			- Wert fuer JS Funktion			-
//- Ret-Values	:	keine (void)											-
//- created		:	17.12.2012 - B. Fischer									-
//- change		:	 2.10.2013 - B. Fischer									-
//-						- Separate Helpfiles je Role 						-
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
        $sPosition = "",
        $sAddWert = "",
        $sBodyJSFileName = ""
    ) {
        global $sBgColor;
        global $sBgColor2;
        global $position;
        global $bMrqHelp;
        global $bPmscHelp;
        global $bSmHelp;
        $nDefIdx = 1;
        $sRoleID = $_SESSION['Role'];                                    // Role ID merken

        if ($sBgColor2 != "") {
            echo "<body style='background:linear-gradient(".$sBgColor.", ".$sBgColor2.") no-repeat; background-size: 100% auto; min-height: 100%;'>\n";
        } else {
            echo "<body style='background-color:".$sBgColor.";'>\n";
        }

        if ($sBodyJSFileName != "") {
            echo "	<script type=text/javascript src=jscript/".$sBodyJSFileName.".js></script>\n";
        }

        echo "<form id='data' name='data' method=post action=".$sOriginalFile.">\n";

        echo "<TABLE class='ohne_rahmen'>\n";
        echo "	<TR>\n";
        echo "		<TD class='ohne_rahmen'>&nbsp;\n";

        if ($sMode == "edit" || $sMode == "insert") {
            echo "<input class='button' type=button value=Cancel onclick='return perform(\"cancel\", ".$sWert.");'>\n";
            echo "<input class='button' type=button value=Save   onclick='return perform(\"save\", ".$sWert.");'>\n";

            return;
        }

        if ($sMenu == 'close') {
            echo "<input type='button' value='Close' class='button' onclick=\"window.close();\">\n";
        } else {
            echo "<input type='button' value='Back' class='button' onclick=\"location.href='Menu.php'\">\n";
        }

        if ($aBerechtigung[$nBerID]['RW'] == 1) {
            echo "<input type='button' value='New' class='button' onclick=\"javascript:data_doit('insert', 'wonder', '".$sMenu."');\">\n";
        }

        if ($sHelpFile != "") {
            $sHelpFileName = match($sRoleID){
            CLIENT_REEDER, CLIENT_BROKER => $bSmHelp == true ? "S_".$sHelpFile : "",
      CLIENT_PMSC => $bPmscHelp == true ? "P_".$sHelpFile : "",
      default => $bMrqHelp == true ? "M_".$sHelpFile : "",
  }; // switch

		if ($sHelpFileName != "") {
            echo "<input type='button' value='Help' class='menu_help' onclick=\"window.open('help/".$sHelpFileName.".pdf');\">\n";
        }
	}

        echo "		</TD>\n";
        echo "	</TR>\n";

        if (!empty($sTitle) && $sTitle != "Menu") {
            echo "	<TR>\n";
            echo "		<TD colspan='2' class='ohne_rahmen' height=40 valign=bottom>\n";
            echo "			<span class='title text_schatten' id='title'>&nbsp;&nbsp;".$sTitle."</span>\n";
            echo "		</TD>\n";
            echo "	</TR>\n";
        }

        if ($sMsg != "") {
            echo "	<TR>\n";
            echo "		<TD colspan='2' class='ohne_rahmen' height=40px valign=bottom>\n";
            echo "			<span class='error' id='error'> ".$sMsg." </span>\n";
            echo "		</TD>\n";
            echo "	</TR>\n";
        }
    } // OwnHtmlBody()


//---------------------------------------------------------------------------
//- Name		:	OwnFilter												-
//- Descript	:	Filter (dropdown) fuer selektion der User Anzeige 		-
//- Args		:	(string) $sActiv		- Aktiv Kennzeichen				-
//-					(string) $sOriginalFile	- Dieser php Filename			-
//-					(int)	 $sMenuID		- Menu ID (Berechtigung)		-
//- Ret-Values	:	keine (void)											-
//- created		:	24.04.2012 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function OwnFilter($sActiv, $sOriginalFile, $nMenuID)
    {
        HTMLSpaceline("ohne_rahmen", 2, 1, 2);                                    // Leerzeile ausgeben (Abstand)
        $aActiv = ["active", "non active", "all"];
        echo "<TR><TD class='ohne_rahmen norm_text' colspan='2'>\n";
        echo "&nbsp;&nbsp;View: <SELECT name='active' id='active' onChange=\"javascript:FilterMe(this);\">\n";

        foreach ($aActiv AS $nKey => $sEntry) {
            $sEntry == $sActiv ? $sFilter = "selected" : $sFilter = "";
            echo "<OPTION value='".$sEntry."' ".$sFilter."> ".$sEntry." </OPTION>\n";
        } // foreach

        echo "</SELECT>";
        echo "</TD></TR>\n";
    } // OwnFilter()


?>