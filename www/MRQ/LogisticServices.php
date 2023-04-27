<?php

//---------------------------------------------------------------------------
//- Name	:	LogisticServices.php										-
//- Descript:	Logistic Service erfassen/anzeigen							-
//- created	:	14.05.2014 - B. Fischer										-
//- change	:	 5.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    LogisticServicesOut();
    LogisticServicesListOut();
    FilterOut();
    GetAuftraege();
    GetAuftragDetails();
    GetAuftragsNr();
    GetLogisticOffer();
    SaveLogisticServices();
    */

    require_once('lib/constant.php');                                // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                    // Lib Funktionen
    require_once('lib/functions.php');                                    // Lib Funktionen

    $bSqlExecAUS = false;                                                // speichern der Datensaetze (Global)

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
    $aBerechtigung = $_SESSION['Auth'];                                // Berechtigungsarray
    $nMenuID = $_GET['B'];                                        // MenuID
    $nBerID = -1;                                                // BerechtigungsID
    $sName = "LogisticServices";                                // Name HTML Funktion
    $sJSFileName = "LogisticServices";                                // JavaScript File
    $sHelpFile = "LogisticServices";                                // Hilfedatei
    $sOriginalFile = basename(__FILE__);                                // Original Filename
    $sMode = $_GET['mode'];                                    // Modus uebernehmen
    $nLsId = $_GET['key'];                                        // Datensatznummer
    $sTitle = "Logistic Services Details";                        // Fenstertitel
    $sReadOnly = true;                                                // Read Only Flag
    $sMsg = "";                                                // Fehlernachrichten
    $nDefIdx = 1;                                                // Default Index
    $nClientId = 0;                                                // Client ID
    $nVendorId = 0;                                                // Anbieter ID
    $nPortId = 0;                                                // Port ID


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }

    $aUserData = GetUserDetailsByUserId($_SESSION['UID']);                // Userdaten in Array ablegen
    $sRoleID = $aUserData[$nDefIdx]['role'];                            // Role ID merken
    if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '') {
        $nClientId = $aUserData[$nDefIdx]['fk_company'];
    }

    if (($sRoleID == CLIENT_LOGISTIC) ||
        ($sRoleID == CLIENT_MRQ)) {
        $nVendorId = $nClientId;
        $nClientId = 0;
    }


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['Ve']) && $_GET['Ve'] != "" ? $nVendorId = SecureInput($_GET['Ve']) : "";
    isset($_GET['Po']) && $_GET['Po'] != "" ? $nPortId = SecureInput($_GET['Po']) : "";

    $aTmpArg['PortId'] = $nPortId;
    $aTmpArg['VendorId'] = $nVendorId;
    $aTmpArg['key'] = $nLsId;

    if ($sMode == "save") {
        $sMsg = SaveLogisticServices($_POST, $nLsId);
        $nDsnr = 0;
    }

    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);        // HTML Header aufbauen (lib)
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
        $sRoleID,
        "",
        "",
        "",
        "",
        60,
        $aTmpArg
    );


//---
//- Eigener Daten-/Tabellenbereich
//---
    if ($nLsId == 0) {
        $aReg = FilterOut(
            $aBerechtigung,
            $nBerID,
            $sOriginalFile,
            $nMenuID,
            $sMode,
            $sRoleID,
            $nVendorId,
            $nClientId,
            $nPortId,
            $nLsId
        );
    }
//DebugArray($aReg, "aReg");
    $nPortId == 0 && $aReg['PortId'] > 0 ? $nPortId = $aReg['PortId'] : "";


    if (($nLsId > 0) ||
        ($sMode == "new")) {
        LogisticServicesOut(
            $aBerechtigung,
            $nBerID,
            $nMenuID,
            $sName,
            $sMode,
            $sOriginalFile,
            $sRoleID,
            $nVendorId,
            $nClientId,
            $nPortId,
            $nLsId
        );
    } else {
        LogisticServicesListOut(
            $aBerechtigung,
            $nBerID,
            $nMenuID,
            $sName,
            $sMode,
            $sOriginalFile,
            $sRoleID,
            $nVendorId,
            $nClientId,
            $nPortId,
            $nLsId
        );
    }


//---
//- HTML End Bereich erzeugen
//---
//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);                                                // HTML Bodyende (lib)
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	LogisticServicesOut										-
//- Descript	:	Anzeigen Logistic Ports									-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Programm Name					-
//-					(string) $sMode			- Modus							-
//-					(array)	 $sOriginalFile	- Dieses php file				-
//-					(string) $sRoleID		- Role ID						-
//-					(int)	 $nVendorId		- Vendor ID						-
//-					(int)	 $nClientId		- Client ID						-
//-					(int)	 $nPortId		- Port ID						-
//-					(int)	 $nLsId			- Logistic Service ID			-
//- Ret-Values	:	keine (void)											-
//- created		:	14.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function LogisticServicesOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sMode,
        $sOriginalFile,
        $sRoleID,
        $nVendorId,
        $nClientId,
        $nPortId,
        $nLsId
    ) {
        $nGrandTotal = null;
        global $nPostCurrency;
        $nAnzTabs = 9;
        $nDefIdx = 1;
        $nTabIndex = 1;
        $aAuftragsHeader = [];

        //ProtocN("LogisticServices: Detail Ausgabe - nLsId", $nLsId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $bReadOnly = (($sMode == "edit") || ($sMode == "new")) ? false : true;    // Lesen / Schreiben

        $aLogisticsOffer = GetLogisticOffer($nVendorId, $nPortId, 1);
        //DebugArray($aLogisticsOffer, "LogisticServicesOut - aLogisticsOffer");

        if (($sMode == "edit") ||
            ($sMode == "view")) {
            $aAuftragsHeader = GetAuftraege($nVendorId, $nClientId, $nPortId, $nLsId);
            //DebugArray($aAuftragsHeader, "LogisticServicesOut - aAuftragsHeader");
            $sPortName = $aAuftragsHeader[$nDefIdx]['PortName'];
            $sCustomer = $aAuftragsHeader[$nDefIdx]['Customer'];
            $sComment = $aAuftragsHeader[$nDefIdx]['LsComment'];
            $sOrderDate = $aAuftragsHeader[$nDefIdx]['OrderDate'];
        } else {
            $sPortName = GetLogisticPortNameById($nPortId);
            $sCustomer = GetCompanyNameById($nClientId);
            $sOrderDate = date('d.m.Y');
            $sComment = "";
            HtmlMakeInputField("LsClientID", "hidden", "", $nClientId, true);            // Customer ID
            HtmlMakeInputField("LsVendorID", "hidden", "", $nVendorId, true);            // Vendor ID
            HtmlMakeInputField("LsPortID", "hidden", "", $nPortId, true);                // Port ID

        }


//---
//- Logistic Order Header
//---
        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 10);                    // Leerzeile
        HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;");    // Sub Table oeffen
        HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");                    // Anz Tab formatieren

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Order No.:", "ohne_rahmen text_bold", "", 1);
        HtmlMakeLabel($aAuftragsHeader[$nDefIdx]['Bestellnr'], "ohne_rahmen text_bold", "", 2);
        HtmlMakeLabel("Order Date:", "ohne_rahmen text_bold", "", 1);
        HtmlMakeLabel($sOrderDate, "ohne_rahmen text_bold", "", 2);
        HtmlLeerTd(($nAnzTabs - 6), "ohne_rahmen");                        // leere Tabs
        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Port:", "ohne_rahmen text_bold", "", 1);
        HtmlMakeLabel($sPortName, "ohne_rahmen text_bold", "", 2);
        HtmlMakeLabel("Orderer:", "ohne_rahmen text_bold", "", 1);
        HtmlMakeLabel($sCustomer, "ohne_rahmen text_bold", "", 2);
        HtmlLeerTd(($nAnzTabs - 6), "ohne_rahmen");                        // leere Tabs
        HtmlTrClose();                                                    // TR schliessen

        HtmlSubTableEnd();                                                // Sub Table schliessen


//---
//- Logistic Order Daten
//---
        HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;");    // Subtable oeffnen
        HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");                    // Tabspalten festlegen


//---
//- Remarks
//---

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Comment:", "ohne_rahmen text_bold", "", 1);        // Label Notice History
        HtmlMakeInputField(
            "Comment",
            "text",
            "width_600px",
            $sComment,
            $bReadOnly,
            "",
            "tabindex='".++$nTabIndex."'",
            "",
            ($nAnzTabs - 1),
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR schliessen

        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);                    // Leerzeile


//---
//- Bestell Details anzeigen
//---
        HtmlMakeLabel("Quantity", "ohne_rahmen text_bold", "", 1);        // Label Notice History
        HtmlMakeLabel("Offer/Service", "ohne_rahmen text_bold", "", 4);    // Label Notice History
        HtmlMakeLabel("$ per unit", "ohne_rahmen text_bold", "", 1);    // Label Notice History
        HtmlMakeLabel("$ Total", "ohne_rahmen text_bold", "", 1);        // Label Notice History
        HtmlLeerTd(($nAnzTabs - 7), "ohne_rahmen");                        // leere Tabs

        foreach ($aLogisticsOffer AS $nOfferKey => $aOfferEntry) {
            $aAuftragDetails = GetAuftragDetails($nLsId, $aOfferEntry['ID']);
            //DebugArray($aAuftragDetails, "LogisticServicesOut - aAuftragDetails");

            $nAnzahl = ((is_countable($aAuftragDetails) ? count(
                    $aAuftragDetails
                ) : 0) > 0) ? $aAuftragDetails[$nDefIdx]['LdAnzahl'] : "";
            $sArtikel = ((is_countable($aAuftragDetails) ? count(
                    $aAuftragDetails
                ) : 0) > 0) ? $aAuftragDetails[$nDefIdx]['LdArtikel'] : $aOfferEntry['Artikel'];
            $nEinzelPreis = ((is_countable($aAuftragDetails) ? count(
                    $aAuftragDetails
                ) : 0) > 0) ? $aAuftragDetails[$nDefIdx]['LdEinzelpreis'] : $aOfferEntry['Einzelpreis'];
            $nTotalPreis = ((is_countable($aAuftragDetails) ? count(
                    $aAuftragDetails
                ) : 0) > 0) ? $aAuftragDetails[$nDefIdx]['LdGesamtpreis'] : 0;
            $nLdId = ((is_countable($aAuftragDetails) ? count(
                    $aAuftragDetails
                ) : 0) > 0) ? $aAuftragDetails[$nDefIdx]['LdID'] : 0;
            $nTotalId = "PriceTotal:".$nOfferKey;
            $nGrandTotal += $nTotalPreis;

            if (((is_countable($aAuftragDetails) ? count($aAuftragDetails) : 0) == 0) && ($aOfferEntry['Aktiv'] == 0)) {
                continue;
            }

            HtmlTrOpen();                                                // TR oeffnen
            $sFieldname = "Quantity:".$nOfferKey;
            HtmlMakeInputField(
                "Quantity:".$nOfferKey,
                "text",
                "width_30px",
                $nAnzahl,
                $bReadOnly,
                "text-align:right",
                "tabindex='".++$nTabIndex."'",
                "onchange=\"SetLsPrice(this, '".$nEinzelPreis."', '".$nTotalId."');\"",
                1,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField(
                "Artikel:".$nOfferKey,
                "text",
                "width_400px",
                $sArtikel,
                true,
                "",
                "",
                "",
                4,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField(
                "PricePerUnit:".$nOfferKey,
                "text",
                "width_70px",
                myNumberFormat($nEinzelPreis, $nPostCurrency),
                true,
                "text-align:right",
                "",
                "",
                1,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField(
                $nTotalId,
                "text",
                "width_70px",
                myNumberFormat($nTotalPreis, $nPostCurrency),
                true,
                "text-align:right",
                "",
                "",
                1,
                "class='ohne_rahmen'"
            );
            HtmlLeerTd(($nAnzTabs - 7), "ohne_rahmen");                    // leere Tabs
            HtmlMakeInputField(
                "OfferId:".$nOfferKey,
                "hidden",
                "",
                $aOfferEntry['ID'],
                true
            );        // Artikel ID merken
            HtmlMakeInputField(
                "LdId:".$nOfferKey,
                "hidden",
                "",
                $nLdId,
                true
            );                        // Datensatz ID merken
            HtmlMakeInputField(
                "Anz",
                "hidden",
                "",
                is_countable($aLogisticsOffer) ? count($aLogisticsOffer) : 0,
                true
            );                    // Anzahl Datensaetze
            HtmlTrClose();                                                // TR schliessen
        } // foreach

        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);                    // Leerzeile
        HtmlTrOpen();                                                    // TR oeffnen
        HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");                        // leere Tabs
        HtmlMakeLabel("Grand total:", "ohne_rahmen text_bold", "", 1);    // Label Notice History
        HtmlMakeInputField(
            "GrandTotal",
            "text",
            "width_70px",
            myNumberFormat($nGrandTotal, $nPostCurrency),
            true,
            "text-align:right",
            "",
            "",
            1,
            "class='ohne_rahmen'"
        );
        HtmlLeerTd(($nAnzTabs - 7), "ohne_rahmen");                        // leere Tabs
        HtmlTrClose();                                                    // TR schliessen

        HtmlSubTableEnd();                                                // Subtable schliessen
    } // LogisticServicesOut()


//---------------------------------------------------------------------------
//- Name		:	LogisticServicesListOut									-
//- Descript	:	Anzeigen Logistic Ports									-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Programm Name					-
//-					(string) $sMode			- Modus							-
//-					(array)	 $sOriginalFile	- Dieses php file				-
//-					(string) $sRoleID		- Role ID						-
//-					(int)	 $nVendorId		- Vendor ID						-
//-					(int)	 $nClientId		- Client ID						-
//-					(int)	 $nPortId		- Port ID						-
//-					(int)	 $nLsId			- Logistic Service ID			-
//- Ret-Values	:	keine (void)											-
//- created		:	14.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function LogisticServicesListOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sMode,
        $sOriginalFile,
        $sRoleID,
        $nVendorId,
        $nClientId,
        $nPortId,
        $nLsId
    ) {
        $aColumnheader = null;
        $aDbFields = null;
        $aColumsize = null;
        $nZeile = 0;
        global $nPostCurrency;

        //ProtocN("LogisticServices: nLsId", $nLsId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if (($sRoleID == CLIENT_LOGISTIC) ||
            ($sRoleID == CLIENT_MRQ)) {
            $aColumnheader = ["Customer", "Order No.", "Comment", "$ Price", "Order date"];    // Tab Ueberschriften
            $aDbFields = ["Customer", "Bestellnr", "LsComment", "GesSum", "OrderDate"];    // DB Felder
            $aColumsize = ["30%", "10%", "40%", "10%", "10%"];            // Spaltenbreite
        } elseif ($sRoleID == CLIENT_PMSC) {
            $aColumnheader = ["Order No.", "Comment", "$ Price", "Order date"];    // Tab Ueberschriften
            $aDbFields = ["Bestellnr", "LsComment", "GesSum", "OrderDate"];    // DB Felder
            $aColumsize = ["10%", "40%", "10%", "10%"];            // Spaltenbreite
        }

        HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 1, "", "", false, false, false);

        $aDbData = GetAuftraege($nVendorId, $nClientId, $nPortId, 0);
        //DebugArray($aDbData, "LogisticServicesListOut - aDbData");

        foreach ($aDbData as $nDbKey => $aDbEntry) {
            HtmlTrOpen();                                                // TR Oeffnen
            $nId = $aDbEntry['LsID'];                                    // Datensatz ID

            foreach ($aDbFields as $nKey => $sFn) {
                $sText = "";                                        // Ausgabetext
                $sStyle2 = "";                                        // Style
                $sOption = "";                                        // Option
                $nShowArt = 0;                                        // 0 = Anzeige, 1 = Inputfield
                $sType = "text";                                    // Input Type

                if ($nZeile % 2 == 0) {
                    $sStyleFirst = "";
                } else {
                    $sStyleFirst = "background-color:Gainsboro;";
                }

                $sText = $aDbEntry[$sFn];
                $sStyle2 = "";

                switch ($sFn)                                            // Tabellenfelder auswerten
                {
                    case "GesSum":
                        $sText = myNumberFormat($sText, $nPostCurrency);
                        $sStyle2 = "text-align:right;";
                        break;

                    case "OrderDate":
                        $sStyle2 = "text-align:right;";
                        break;

                    default:
                        break;
                } // switch $sFn

                $sStyle = $sStyleFirst.$sStyle2;
                HtmlMakeLabel($sText, "norm_text", $sStyle);
            } // foreach


//---
//-	Buttons
//---
            if (($aBerechtigung[$nBerID]['RW'] == 1) &&
                ($aDbEntry['Gesperrt'] == 0) &&
                ($sRoleID == CLIENT_PMSC)) {
                HtmlMakeInputField(
                    "Edit",
                    "button",
                    "button_border width_50px",
                    "Edit",
                    true,
                    "",
                    "",
                    "onclick=\"javascript:LsPerform('".$sOriginalFile."', '".$nMenuID."', 'edit', '".$nVendorId."', '".$nPortId."', '".$nId."');\"",
                    1,
                    "style='".$sStyle."'"
                );
            } else {
                HtmlMakeInputField(
                    "View",
                    "button",
                    "button_border width_50px",
                    "View",
                    true,
                    "",
                    "",
                    "onclick=\"javascript:LsPerform('".$sOriginalFile."', '".$nMenuID."', 'view', '".$nVendorId."', '".$nPortId."', '".$nId."');\"",
                    1,
                    "style='".$sStyle."'"
                );
            }

            HtmlTrClose();                                                // TR Schliessen
            $nZeile++;
        } // foreach
        HtmlTabHeaderFoot();
    } // LogisticServicesListOut()


//---------------------------------------------------------------------------
//- Name		:	FilterOut												-
//- Descript	:	Filter (dropdown) fuer Selektion 						-
//-						Client, Port + Aktiv/Non Aktiv						-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(string) $sOriginalFile - Dieses php File				-
//-					(int)	 $nMenuID		- Menu ID						-
//-					(int)	 $sMode			- Modus							-
//-					(string) $sRoleID		- Role ID						-
//-					(int)	 $nVendorId		- Vendor ID						-
//-					(int) 	 $nClientId		- Client ID						-
//-					(int)	 $nPortId		- Port ID 						-
//-					(string) $sActive		- Aktiv Kennzeichen				-
//- Ret-Values	:	$aRet					- Array mit Returnwerten		-
//- created		:	14.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function FilterOut(
        $aBerechtigung,
        $nBerID,
        $sOriginalFile,
        $nMenuID,
        $sMode,
        $sRoleID,
        $nVendorId,
        $nClientId,
        $nPortId,
        $nLsId
    ) {
        $nDefIdx = 1;                                                    // Default Index
        $aReg = [];                                                // Array fuer Returnwerte
        //ProtocN("LogisticServices: nLsId", $nLsId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        HTMLSpaceline("ohne_rahmen", 0, 0, 10);                            // Leerzeile
        HtmlTrOpen();                                                    // TR oeffnen
        echo "<TD class='norm_text ohne_rahmen'>\n";


//---
//- Wenn MRQ oder PMSC, erst Vendor selektieren
//---
        if (($sRoleID == CLIENT_MRQ) ||                                    // MRQ
            ($sRoleID == CLIENT_PMSC))                                    // PMSC
        {
            $sSqlVendor = "	SELECT * FROM lov_clients WHERE role = '".CLIENT_LOGISTIC."';";
            //ProtocN("LogisticServices: sSqlVendor", $sSqlVendor, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aLogisticVendor = $db->GetDBAssoc($sSqlVendor);
            unset($db);

            //DebugArray($aLogisticVendor, "aLogisticVendor"); 			// DEBUG

            echo "Vendor: <SELECT name='Ve' id='Ve' onchange=\"LsFilter(this, '".$sOriginalFile."', '".$nMenuID."', 'Po=".$nPortId."');\">\n";
            echo "<OPTION value=''>&nbsp;</OPTION>\n";

            foreach ($aLogisticVendor AS $aLogisticVendorEntry) {
                if ($nVendorId == $aLogisticVendorEntry['ID']) {
                    $sSelect = " selected";
                } else {
                    $sSelect = "";
                }

                echo "<OPTION value='".$aLogisticVendorEntry['ID']."' ".$sSelect."> ".$aLogisticVendorEntry['Name']."</OPTION>\n";
            } // foreach

            echo "</SELECT>&nbsp;&nbsp;\n";
        }


//---
//- Port Selektieren
//---
        $aLogisticPorts = [];

        if ($nVendorId > 0)                                                // Selektion nur, wenn Vendor vorhanden
        {
            $sWhere = " ClientID = ".$nVendorId."
					AND lo.Aktiv = 1";

            $sSqlPort = "	SELECT		DISTINCT
									lo.PortID 
									, lp.PortName 
						FROM		LogisticOffer			AS	lo
						LEFT JOIN	LogisticPorts			AS	lp	ON lp.PortID = lo.PortID
						WHERE		".$sWhere."
					;";
            //ProtocN("LogisticServices: sSqlPort", $sSqlPort, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aLogisticPorts = $db->GetDBAssoc($sSqlPort);
            unset($db);

            //DebugArray($aLogisticPorts, "aLogisticPorts");			// DEBUG

            ($nPortId == 0 && ((is_countable($aLogisticPorts) ? count(
                        $aLogisticPorts
                    ) : 0) > 0)) ? $aReg['PortId'] = $nPortId = $aLogisticPorts[$nDefIdx]['PortID'] : "";
        }

        echo "Port: <SELECT name='Po' id='Po' onchange=\"LsFilter(this, '".$sOriginalFile."', '".$nMenuID."', 'Ve=".$nVendorId."');\">\n";
        foreach ($aLogisticPorts AS $aLogisticPortsEntry) {
            if ($nPortId == $aLogisticPortsEntry['PortID']) {
                $sSelect = " selected";
            } else {
                $sSelect = "";
            }

            echo "<OPTION value='".$aLogisticPortsEntry['PortID']."' ".$sSelect."> ".$aLogisticPortsEntry['PortName']."</OPTION>\n";
        } // foreach

        echo "</SELECT>\n";

        echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";


//---
//- New Button
//---
        if (($sRoleID == CLIENT_PMSC) &&
            ($nVendorId > 0) &&
            ($nPortId > 0) &&
            ($nLsId == 0) &&
            ($aBerechtigung[$nBerID]['RW'] == 1)) {
            if ($sMode != "new") {
                HtmlMakeInputField(
                    "New",
                    "button",
                    "button_border",
                    "New",
                    true,
                    "",
                    "",
                    "onclick=\"javascript:LsPerform('".$sOriginalFile."', '".$nMenuID."', 'new', '".$nVendorId."', '".$nPortId."', '0');\"",
                    1,
                    "NoTD"
                );
            }
        }

        echo "</TD>\n";
        HtmlTrClose();                                                    // TR schliessen

        return $aReg;
    } // FilterOut()


//---------------------------------------------------------------------------
//- Name		:	GetAuftraege											-
//- Descript	:	Auftragsheader aus DB lesen								-
//- Args		:	(int)	 $nVendorId		- Vendor ID						-
//-					(int) 	 $nClientId		- Client ID						-
//-					(int)	 $nPortId		- Port ID 						-
//- Ret-Values	:	$aAuftraege				- Array mit Auftragsheader		-
//- created		:	14.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function GetAuftraege($nVendorId, $nClientId, $nPortId, $nLsId)
    {
        $sRoleID = null;
        $nMaxDaysEdit = 2;

        if (($sRoleID == CLIENT_LOGISTIC) ||
            ($sRoleID == CLIENT_MRQ)) {
            $sWhereAdd = "";
        } else {
            $sWhereAdd = "AND lol.LsClientID	= ".$nClientId."";
        }

        $nLsId > 0 ? $sWhereAdd2 = "AND lol.LsID = ".$nLsId." " : $sWhereAdd2 = "";

        $sSql = "	SELECT		lol.LsID																			AS	LsID	
							, lol.LsAuftragsNr																	AS	Bestellnr
							, lol.LsComment																		AS	LsComment
							, DATE_FORMAT(lol.LsOrderDate, '%d.%m.%Y')											AS	OrderDate
							, lc.Name																			AS	Customer
							, lp.PortName																		AS	PortName
							, (SELECT	SUM(LdGesamtpreis) FROM	LogisticOrderDetails WHERE LsID = lol.LsID)		AS	GesSum
							, CASE	WHEN	(DATEDIFF(CURRENT_TIMESTAMP, lol.LsOrderDate) > ".$nMaxDaysEdit.")
									THEN	1
									ELSE	0
									END																			AS	Gesperrt 

				FROM		LogisticOrderListe																	AS	lol
				LEFT JOIN	lov_clients																			AS	lc	ON	lc.ID 		= lol.LsClientID
				LEFT JOIN	LogisticPorts																		AS	lp	ON	lp.PortID	= lol.LsPortID
				WHERE		lol.LsVendorID 		= ".$nVendorId."
							AND lol.LsPortID		= ".$nPortId."
							".$sWhereAdd."
							".$sWhereAdd2."
			;";
        //ProtocN("LogisticServices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $db = new db();
        $aAuftraege = $db->GetDBAssoc($sSql);
        unset($db);

        return $aAuftraege;
    } // GetAuftraege()


//---------------------------------------------------------------------------
//- Name		:	GetAuftragDetails										-
//- Descript	:	Auftrags Details aus DB lesen							-
//- Args		:	(int)	 $nLsId			- Logistic ID					-
//- Ret-Values	:	$aAuftragDetails		- Array mit Auftragsdaten		-
//- created		:	14.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function GetAuftragDetails($nLsId, $nOfferId)
    {
        $sSql = "	SELECT		lod.*
							, lol.LsAuftragsNr								AS	Auftragsnr
							, lol.LsComment									AS	LsComment
							, lo.Artikel									AS	Artikel
							, DATE_FORMAT(lol.LsOrderDate, '%d.%m.%Y')		AS	OrderDate
							, lc.Name										AS	VendorName
							, lc2.Name										AS	ClientName
							, lp.PortName									AS	PortName

				FROM		LogisticOrderDetails							AS	lod
				LEFT JOIN	LogisticOrderListe								AS	lol	ON	lol.LsID	= lod.LsID
				LEFT JOIN	LogisticPorts									AS	lp	ON	lp.PortID	= lol.LsPortID
				LEFT JOIN	LogisticOffer									AS	lo	ON	lo.ID		= lod.LdOfferID
				LEFT JOIN	lov_clients										AS	lc	ON	lc.ID		= lol.LsVendorID
				LEFT JOIN	lov_clients										AS	lc2	ON	lc2.ID		= lol.LsClientID

				WHERE		lod.LsID = ".$nLsId."
							AND lod.LdOfferID = ".$nOfferId."
			;";
        //ProtocN("LogisticServices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $db = new db();
        $aAuftragDetails = $db->GetDBAssoc($sSql);
        unset($db);

        return $aAuftragDetails;
    } // GetAuftragDetails()


//---------------------------------------------------------------------------
//- Name		:	GetAuftragsNr											-
//- Descript	:	Naechste Auftragsnummer festlegen						-
//- Args		:	keine (void)											-
//- Ret-Values	:	(int) $nBestellNr		- Bestellnummer					-
//- created		:	14.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function GetAuftragsNr()
    {
        $nBestellNr = "";

        $sSql = " 	SELECT		MAX(lol.LsAuftragsNr)	AS	Bestellnr
				FROM		LogisticOrderListe		AS	lol
			;";
        $db = new db();
        $aDbData = $db->GetSqlValue($sSql, $nBestellNr);
        unset($db);

        return 0 + 1;
    } // GetAuftragsNr()


//---------------------------------------------------------------------------
//- Name		:	GetLogisticOffer										-
//- Descript	:	Lesen der Logistic Offer aus der DB						-
//- Args		:	(int)	  $nClientId		- Client ID					-
//-					(int)	  $nPortId			- Port ID					-
//-					(string)  $sActive			- Aktivfilter				-
//- Ret-Values	:	(array)	  $aLogisticOffer	- Array mit Offer Daten		-
//- created		:	14.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function GetLogisticOffer($nClientId, $nPortId, $sActive)
    {
        $sWhereAdd = null;
        switch ($sActive) {
            case 'active':
                $sWhereAdd .= "AND Aktiv = 1 ";
                break;

            case 'non active':
                $sWhereAdd .= "AND Aktiv = 0 ";
                break;

            case 'all':
                break;
        } // switch $sActive

        $sSql = "	SELECT		* 
					FROM		LogisticOffer 
					WHERE		ClientID = ".$nClientId."
								AND PortID = ".$nPortId."
								".$sWhereAdd."
					ORDER BY	Artikel
				;";
        //ProtocN("LogisticServices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $db = new db();
        $aLogisticOffer = $db->GetDBAssoc($sSql);
        unset($db);

        return $aLogisticOffer;
    } //GetLogisticOffer()


//---------------------------------------------------------------------------
//- Name		:	SaveLogisticServices									-
//- Descript	:	Logistic Details speichern								-
//- Args		:	(array)	  $aPostData	- POST Daten					-
//-					(int)	  $nLsId		- LS ID							-
//- Ret-Values	:	(string)  $sMsg			- Fehlertext					-
//- created		:	14.05.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function SaveLogisticServices($aPostData, $nLsId)
    {
        $nNewHeaderID = null;
        global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
        $sMsg = "";                                                        // Fehler Message

        if ($bSqlExecAUS == true)                                        // Speichern aktiviert ?
        {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            DebugArray($aPostData);                                        // Debugausgabe des Arrays
            ProtocN("LogisticServices: nLsId", $nLsId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        $nAnzDsnr = SecureInput($aPostData['Anz']);                // Anz Datensaetze
        $sComment = SecureInput($aPostData['Comment']);            // Comment einlesen


        if ($nLsId == 0)                                                // Neue Datensaetze anlegen
        {
//---
//- Header speichern
//---
            $sLsClientId = SecureInput($aPostData['LsClientID']);    // Client einlesen
            $sLsVendorId = SecureInput($aPostData['LsVendorID']);    // Vendor einlesen
            $sLsPortId = SecureInput($aPostData['LsPortID']);        // Port einlesen
            $sBestellNr = GetAuftragsNr();

            $sSql = "	INSERT INTO LogisticOrderListe
									(	
										LsClientID
										, LsVendorID
										, LsPortID
										, LsAuftragsNr
										, LsComment
										, LsOrderDate
									) 
								VALUES	
									(	
										".$sLsClientId."
										, ".$sLsVendorId." 
										, ".$sLsPortId."
										, '".$sBestellNr."'
										, '".$sComment."'
										, CURRENT_TIMESTAMP
									)
				;";

            if ($bSqlExecAUS == false)                                    // Speichern aktiviert ?
            {
                $db = new db();
                $aDbResult = $db->execute($sSql);

                if ($aDbResult == false) {
                    ProtocN(
                        "LogisticServices: Problems occurred when saving",
                        $sSql,
                        false,
                        __FUNCTION__,
                        __LINE__,
                        "Err.log"
                    );
                    $sMsg .= "LogisticServices: Problems occurred when saving <br>";
                }

                $nNewHeaderID = $db->insert_id();
                unset($db);
            } else {
                ProtocN("LogisticServices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            }


//---
//- Details speichern
//---
            if ($sMsg == "") {
                for ($i = 1; $i <= $nAnzDsnr; $i++) {
                    $sQuantityLabel = "Quantity:".$i;
                    $sOfferLabel = "OfferId:".$i;
                    $sArtikelLabel = "Artikel:".$i;
                    $sPricePerUnitLabel = "PricePerUnit:".$i;
                    $sGesamtPriceLabel = "PriceTotal:".$i;
                    $sLdIdLabel = "LdId:".$i;

                    $sQuantity = SecureInput(
                        $aPostData[$sQuantityLabel]
                    );                            // Quantity einlesen
                    $sOfferId = SecureInput($aPostData[$sOfferLabel]);                            // Artikel einlesen
                    $sArtikel = SecureInput($aPostData[$sArtikelLabel]);                            // Artikel einlesen
                    $sEinzelpreis = SecureInput(
                        sqlPrepareNumber($aPostData[$sPricePerUnitLabel])
                    );    // Einzelpreis einlesen
                    $sGesamtpreis = SecureInput(
                        sqlPrepareNumber($aPostData[$sGesamtPriceLabel])
                    );    // Gesamtpreis einlesen
                    $sLdId = SecureInput($aPostData[$sLdIdLabel]);

                    $sQuantity == "" ? $sQuantity = 0 : "";
                    $sQuantity == "" ? $sGesamtpreis = 0 : "";

                    //protoc("sLdIdLabel", $sLdIdLabel);
                    //protoc("sLdId", $sLdId);

                    $sSql = "	INSERT INTO LogisticOrderDetails
											(	
												LsID
												, LdOfferID
												, LdAnzahl
												, LdArtikel
												, LdEinzelpreis
												, LdGesamtpreis
											) 
										VALUES	
											(	
												".$nNewHeaderID."
												, ".$sOfferId." 
												, ".$sQuantity."
												, '".$sArtikel."'
												, '".$sEinzelpreis."'
												, '".$sGesamtpreis."'
											)
						;";

                    if ($bSqlExecAUS == false)                            // Speichern aktiviert ?
                    {
                        $db = new db();
                        $aDbResult = $db->execute($sSql);
                        unset($db);

                        if ($aDbResult == false) {
                            ProtocN(
                                "LogisticServices: Problems occurred when saving",
                                $sSql,
                                false,
                                __FUNCTION__,
                                __LINE__,
                                "Err.log"
                            );
                            $sMsg .= "LogisticServices: Problems occurred when saving <br>";
                        }
                    } else {
                        ProtocN("LogisticServices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    }
                } // for
            }
        } else                                                            // Update bestehende Saetze
        {
//---
//- Details speichern
//---
            for ($i = 1; $i <= $nAnzDsnr; $i++) {
                $sQuantityLabel = "Quantity:".$i;
                $sOfferLabel = "OfferId:".$i;
                $sArtikelLabel = "Artikel:".$i;
                $sPricePerUnitLabel = "PricePerUnit:".$i;
                $sGesamtPriceLabel = "PriceTotal:".$i;
                $sLdIdLabel = "LdId:".$i;

                $sQuantity = SecureInput($aPostData[$sQuantityLabel]);                            // Quantity einlesen
                $sOfferId = SecureInput($aPostData[$sOfferLabel]);                            // Artikel einlesen
                $sArtikel = SecureInput($aPostData[$sArtikelLabel]);                            // Artikel einlesen
                $sEinzelpreis = SecureInput(
                    sqlPrepareNumber($aPostData[$sPricePerUnitLabel])
                );    // Einzelpreis einlesen
                $sGesamtpreis = SecureInput(
                    sqlPrepareNumber($aPostData[$sGesamtPriceLabel])
                );    // Gesamtpreis einlesen
                $sLdId = SecureInput($aPostData[$sLdIdLabel]);

                $sQuantity == "" ? $sQuantity = 0 : "";
                $sQuantity == "" ? $sGesamtpreis = 0 : "";

                if ($sLdId == 0) {
                    $sSql = "	INSERT INTO LogisticOrderDetails
											(	
												LsID
												, LdOfferID
												, LdAnzahl
												, LdArtikel
												, LdEinzelpreis
												, LdGesamtpreis
											) 
										VALUES	
											(	
												".$nLsId."
												, ".$sOfferId." 
												, ".$sQuantity."
												, '".$sArtikel."'
												, '".$sEinzelpreis."'
												, '".$sGesamtpreis."'
											)
						;";
                } else {
                    $sSql = "	UPDATE 	LogisticOrderDetails  
							SET 	LdOfferID		= ".$sOfferId."
									, LdAnzahl		= ".$sQuantity."
									, LdEinzelpreis	= '".$sEinzelpreis."'
									, LdGesamtpreis	= '".$sGesamtpreis."'
							WHERE 	LdID	 = ".$sLdId."
									AND LsID = ".$nLsId." 
						;";
                }

                if ($bSqlExecAUS == false)                                // Speichern aktiviert ?
                {
                    $db = new db();
                    $aDbResult = $db->execute($sSql);
                    unset($db);

                    if ($aDbResult == false) {
                        ProtocN(
                            "LogisticServices: Problems occurred when saving",
                            $sSql,
                            false,
                            __FUNCTION__,
                            __LINE__,
                            "Err.log"
                        );
                        $sMsg .= "LogisticServices: Problems occurred when saving <br>";
                    }
                } else {
                    ProtocN("LogisticServices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                }
            } // for


//---
//- Header speichern
//---
            if ($sMsg == "") {
                $sSql = "	UPDATE 	LogisticOrderListe  
							SET 	LsComment = '".$sComment."'
							WHERE 	LsID	  = ".$nLsId."
						;";

                if ($bSqlExecAUS == false)                                // Speichern aktiviert ?
                {
                    $db = new db();
                    $aDbResult = $db->execute($sSql);
                    unset($db);

                    if ($aDbResult == false) {
                        ProtocN(
                            "LogisticServices: Problems occurred when saving",
                            $sSql,
                            false,
                            __FUNCTION__,
                            __LINE__,
                            "Err.log"
                        );
                        $sMsg .= "LogisticServices: Problems occurred when saving <br>";
                    }
                } else {
                    ProtocN("LogisticServices: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                }
            }
        }

        return $sMsg;                                                    // zurueck mit Fehlerhinweis
    } // SaveLogisticServices()

?>