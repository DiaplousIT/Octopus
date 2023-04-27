<?php

//---------------------------------------------------------------------------
//- Name	: 	lov_PMSC.php												-
//- Descript:	Aufbau der HTML Page PMSC Erfassung							-
//- created	:	 6.04.2011 - B. Fischer										-
//- change	:	23.11.2011 - B. Fischer										-
//-					- Berechtigungsverwaltung eingebunden, hierfuer			-
//-						$aBerechtigung, $nMenuID, $nBerID  zugefuegt		-
//-					- DisplayRows()				geaendert					-
//-					- OwnHtmlBody()				geaendert					-
//-					- OwnHtmlTabHeader()		geaendert					-
//-				29.11.2012 - B. Fischer										-
//-					- Tab Spalte + Feld ImageFile zugefuegt					-
//-					- SaveMe()					geaendert					-
//-				28.11.2013 - B. Fischer										-
//-					- Source Beautify										-
//-				13.12.2013 - B. Fischer										-
//-					- JS:perform()  Flagstate eingefuegt					-
//-																			-
//- 			 7.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				21.07.2015 - B. Fischer										-
//-					- ZipCode + Street aus Tabelle entfernt					-
//-				 6.03.2018 - B. Fischer										-
//-					- Filter neu beschrieben (delete war Fehlerhaft)		-
//-				25.06.2019 - B. Fischer										-
//-					- "Westafrica",	"IndianOcean" in Tabelle eingebunden	-
//-					- JS:SelFilter() zugefuegt								-
//-					- $nRegFilterId eingebunden								-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---

    /*
     * Die gemeinsamen Funktionen fuer alle Clients befinden sich im includierten 'lov_clients_code.php' (s.u.).
     */

    require_once('lib/constant.php');                                // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                    // Lib Funktionen
    require_once('lib/functions.php');                                    // Lib Funktionen
    require_once('lov_clients_code.php');                            // gemeinsame Funktionen fuer die Clients

// ShowGET();
// ShowPOST();

    $bSqlExecAUS = false;                                                // speichern der Datensaetze


//---
//- Vars belegen
//---
    $nUID = $_SESSION['UID'];                                    // User ID
    $aBerechtigung = $_SESSION['Auth'];                                // Berechtigungsarray
    $nMenuID = $_GET['B'];                                        // MenuID
    $nBerID = -1;                                                // BerechtigungsID
    $sName = "PMSC";                                            // Name HTML Funktion
    $sHelpFile = "PMSC";                                            // Hilfedatei
    $sOriginalFile = basename(__FILE__);                                // Original Filename

    $sMode = $_GET["mode"];                                    // Modus uebernehmen
    $nDsnr = $_GET["key"];                                        // Datensatznummer
    $sLogTable = "PMSC";                                            // Logfile Tabelle
    $sTitle = "PMSC";                                            // Tabellentitel
    $bReadOnly = true;                                                // Default nur Tabelle anzeigen
    $nSeite = "0";                                                // Seitenzahl
    $nMaxRows = 20;                                                // Max Anzahl Zeile pro Seite
    $nAnzahl = 0;                                                // Anzahl Datensaetze aus DB
    $nReceiveID = 0;
    $nFilter = $_GET['filter'] ?? '';
    $nRegFilterId = $_GET['RegFilter'] ?? '';

    $aColumnheader = [
        "No",
        "Company Name",
        "Town",
        "Country",
        "Bank",
        "Contact Person",
        "West africa",
        "Indian Ocean",
        "Phone",
        'Mobile',
        "eMail",
        "activated",
    ];
    $aDbFields = [
        "LfdNr",
        "Name",
        "Town",
        "Country",
        "Bankname",
        "Contact",
        "Westafrica",
        "IndianOcean",
        "TelNr",
        'TelNr2',
        "Email",
        "activated",
    ];
    $sDbOrder = "ORDER BY lc.Name";


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }

//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['orderby']) && $_GET['orderby'] != "" ? $sDbOrder .= $_GET['orderby'] : $sDbOrder = "ORDER BY lc.Name";
    if ($sDbOrder == '' && isset($_POST['orderby']))                    // gemerkte Sortierung wieder verwenden
    {
        $sDbOrder = SecureInput($_POST['orderby']);
    }

    if ($nFilter == '' && isset($_POST['filter'])) {
        $nFilter = SecureInput($_POST['filter']);
    }

    if ($nFilter == '') {
        $nFilter = 1;
    }                                                    // defalt = active

    if ($nRegFilterId == '' && isset($_POST['RegFilter'])) {
        $nRegFilterId = SecureInput($_POST['RegFilter']);
    }

    if ($nRegFilterId == '') {
        $nRegFilterId = 0;
    }                                                // defalt = active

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

    if ($sMode == "edit")                                                // Edit aktiviert?
    {
        $bReadOnly = false;
    }                                                // Felder freigeben

    if ($sMode == "delete")                                                // Delete
    {
        $sMsg = DeleteMe($nDsnr);
    }                                // Eintrag loeschen


    if ($sMode != 'edit') {
        $nDsnr = 0;
    }


//---
//- JavaScript
//---
    $sJs = "

			var popup = null; // dies ist das Detailfenster falls nicht null

			function funFilter(obj)
			{
				 var idx=obj.selectedIndex;
				 var selected=obj.options[idx].value;
				 var o = document.getElementById('reading');
				 if (o)
				 	o.innerHTML = 'reading data ...';

				 self.location='".$sOriginalFile."?B=".$nMenuID."&filter=' + selected; 
			} // funFilter()


			function funRegFilter(obj)
			{
				 var idx = obj.selectedIndex;
				 var selected = obj.options[idx].value;
				 var o = document.getElementById('reading');
				 if (o)
				 	o.innerHTML = 'reading data ...';

				 self.location='".$sOriginalFile."?B=".$nMenuID."&RegFilter=' + selected; 
			} // funRegFilter()


			function perform(mode, key, menu)
			{
				if (mode == 'delete') 
				{
					if (!confirm('Do you really want to delete this PMSC?') == true)
						return;
				}

				if (mode == 'details') 
				{
					popup = window.open('ClientDetails.php?B=".$nMenuID."&lst=".$sOriginalFile."&r=".CLIENT_PMSC."&key='+key, 'ClientDetails', 'scrollbars=yes, dependent=no, resizable=yes, left=80, width=918, height=920');
					return;
				}

				if (mode == 'Flagstate') 
				{
					popup = window.open('ClientFlagstateReg.php?B=".$nMenuID."&lst=".$sOriginalFile."&r=".CLIENT_PMSC."&cl='+key+'', 'ClientFlagstateReg', 'scrollbars=yes, dependent=no, resizable=yes, left=80, width=918, height=765');
					return;
				}

				if (mode == 'Vetting') 
				{
					popup = window.open('PmscVetting.php?B=".$nMenuID."&lst=".$sOriginalFile."&r=".CLIENT_PMSC."&cl='+key+'', 'PmscVetting', 'scrollbars=yes, dependent=no, resizable=yes, left=80, width=1110, height=765');
					return;
				}

				if (mode == 'insert') 
				{
					popup = window.open('ClientDetails.php?B=".$nMenuID."&lst=".$sOriginalFile."&r=".CLIENT_PMSC."&mode=edit&key=0', 'ClientDetails', 'scrollbars=yes, dependent=no, resizable=yes, left=80, width=918, height=765');
					return;
				}

				if (mode == 'terms') 
				{
					popup = window.open('ClientTerms.php?B=".$nMenuID."&lst=".$sOriginalFile."&m=close&r=".CLIENT_PMSC."&client='+key, 'ClientTerms', 'scrollbars=yes, dependent=no, resizable=yes, left=80, width=1100, height=650');
					return;
				}

				document.cc.action=\"".$sOriginalFile."?B=".$nMenuID."&mode=\"+mode+\"&key=\"+key+\"&m=\"+menu;
				document.cc.submit();
			} // perform()


			function funUnloadMe(wert) 
			{
				// 	wenn das Detailfenster noch geoeffnet ist, dann wird es nun geschlossen 
				if (popup && !popup.closed)
					popup.close();

				document.cc.action='Menu.php';
				document.cc.submit();
			} // funUnloadMe()


			function SelFilter(nMenuID)
			{
				document.cc.action='".$sOriginalFile."?B='+nMenuID+'';
				document.cc.submit();
			} // ShowFromTo()

		";


//---
//- DB Vars
//---
    $sDbFilter = '';

    switch ($nFilter) {
        case 0:                                                        // all
            $sDbFilter = "WHERE role = '".CLIENT_PMSC."'";
            break;

        case 1:                                                        // active
            $sDbFilter = "WHERE lc.deleted IS NULL AND lc.activated IS NOT NULL AND role = '".CLIENT_PMSC."' ";
            break;

        case 2:                                                        // non active
            $sDbFilter = "WHERE lc.deleted IS NOT NULL AND lc.activated IS NULL AND role = '".CLIENT_PMSC."'";
            break;
    } // switch

    switch ($nRegFilterId) {
        case WESTAFRICA:                                                // active
            $sDbFilter .= "AND Westafrica = 1";
            break;

        case INDIANOCEAN:                                                // non active
            $sDbFilter .= "AND IndianOcean = 1";
            break;
    } // switch


    $sSql = " SELECT 		* 
				FROM 		lov_clients AS lc 
					 		".$sDbFilter." 
							".$sDbOrder."
				;";
//ProtocN("lov_PMSC: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetDBAssoc($sSql);
    unset($db);
    $nAnzahl = sizeof($aDbData);
    $nAnzTabs = 3;


//---
//- HTML Start Bereich erzeugen
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);    // HTML Header aufbauen (lib)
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
        $nReceiveID,
        $nAnzTabs
    );    // HTML Body mit Buttons erzeugen (lib)
    SelectFilter($nMenuID, $nFilter, $sOriginalFile, 'PMSC', $nAnzTabs, $nRegFilterId);
    echo "<TR><TD colspan='".$nAnzTabs."' >\n";
    OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, $sMode, $bReadOnly, 4, $nFilter);

//---
//- PMSC Eigener Daten-/Tabellenbereich
//---
    DisplayRows(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $aDbData,
        $aDbFields,
        $aColumnheader,
        $bReadOnly,
        $nDsnr,
        false,
        $nAnzTabs
    );

//---
//- HTML End Bereich erzeugen
//---
    HtmlTabHeaderFoot();
    OwnHtmlBodyFoot($nSeite, $sDbOrder, $nFilter);    // Body Ende
    HtmlFoot($sName);                                // HTML Seitenende (lib)

//---
//- Funktionen ----------------------------------------
//--- 

    /*
     * Die gemeinsamen Funktionen fuer alle Clients befinden sich im includierten 'lov_clients_code.php' (s.o.).
     */

?>