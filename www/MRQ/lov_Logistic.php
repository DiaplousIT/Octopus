<?php

//---------------------------------------------------------------------------
//- Name	: 	lov_Logistic.php											-
//- Descript:	Aufbau der HTML Page Logistic Erfassung						-
//- created	:	 7.05.2011 - B.Fischer										-
//- change	:	 8.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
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
    $sName = "Logistic";                                        // Name HTML Funktion
    $sHelpFile = "Logistic";                                        // Hilfedatei
    $sOriginalFile = basename(__FILE__);                                // Original Filename

    $sMode = $_GET["mode"];                                    // Modus uebernehmen
    $nDsnr = $_GET["key"];                                        // Datensatznummer
    $sLogTable = "Logistic";                                        // Logfile Tabelle
    $sTitle = "Logistic";                                        // Tabellentitel
    $bReadOnly = true;                                                // Default nur Tabelle anzeigen
    $nSeite = "0";                                                // Seitenzahl
    $nMaxRows = 20;                                                // Max Anzahl Zeile pro Seite
    $nAnzahl = 0;                                                // Anzahl Datensaetze aus DB
    $nReceiveID = 0;
    $nFilter = $_GET['filter'] ?? '';

    $aColumnheader = [
        "No",
        "Company Name",
        "Town",
        "Zip Code",
        "Street",
        "Country",
        "Bank",
        "Contact Person",
        "Phone",
        'Mobile',
        "eMail",
        "activated",
    ];
    $aDbFields = [
        "LfdNr",
        "Name",
        "Town",
        "ZipCode",
        "Street",
        "Country",
        "Bankname",
        "Contact",
        "TelNr",
        'TelNr2',
        "Email",
        "activated",
    ];
    $sDbOrder = "ORDER BY ";


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }

//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['orderby']) && $_GET['orderby'] != "" ? $sDbOrder .= $_GET['orderby'] : $sDbOrder = "";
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


			function perform(mode, key, menu)
			{
				if (mode == 'delete') 
				{
					if (!confirm('Do you really want to delete this Logistic Entry?') == true)
						return;
				}

				if (mode == 'details') 
				{
					popup = window.open('ClientDetails.php?B=".$nMenuID."&lst=".$sOriginalFile."&r=".CLIENT_LOGISTIC."&key='+key, 'ClientDetails', 'scrollbars=yes, dependent=no, resizable=yes, left=80, width=918, height=765');
					return;
				}

				if (mode == 'insert') 
				{
					popup = window.open('ClientDetails.php?B=".$nMenuID."&lst=".$sOriginalFile."&r=".CLIENT_LOGISTIC."&mode=edit&key=0', 'ClientDetails', 'scrollbars=yes, dependent=no, resizable=yes, left=80, width=918, height=765');
					return;
				}

				if (mode == 'terms') 
				{
					popup = window.open('ClientTerms.php?B=".$nMenuID."&lst=".$sOriginalFile."&m=close&r=".CLIENT_LOGISTIC."&client='+key, 'ClientTerms', 'scrollbars=yes, dependent=no, resizable=yes, left=80, width=1100, height=650');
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

		";


//---
//- DB Vars
//---
    $sDbFilter = '';
    switch ($nFilter) {
        case 0:                                                        // all
            break;

        case 1:                                                        // active
            $sDbFilter = 'AND activated IS NOT NULL';
            break;

        case 2:                                                        // non active
            $sDbFilter = 'AND activated IS NULL';
            break;
    } // switch

    $sSql = " SELECT * FROM lov_clients AS lc WHERE lc.deleted IS NULL ".$sDbFilter." AND role = '".CLIENT_LOGISTIC."' ".$sDbOrder.";";
//ProtocN("lov_Logistic: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetDBAssoc($sSql);
    unset($db);
    $nAnzahl = sizeof($aDbData);
    $nAnzTabs = 2;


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
    SelectFilter($nMenuID, $nFilter, $sOriginalFile, 'Logistic', $nAnzTabs);
    echo "<TR><TD colspan='".$nAnzTabs."' >\n";
    OwnHtmlTabHeader($sName, $aColumnheader, $aDbFields, $sMode, $bReadOnly, 3, $nFilter);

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
        false
    );

//---
//- HTML End Bereich erzeugen
//---
    HtmlTabHeaderFoot();
    OwnHtmlBodyFoot($nSeite, $sDbOrder, $nFilter);    // Body Ende
    HtmlFoot("");                                // HTML Seitenende (lib)

//---
//- Funktionen ----------------------------------------
//--- 

    /*
     * Die gemeinsamen Funktionen fuer alle Clients befinden sich im includierten 'lov_clients_code.php' (s.o.).
     */

?>