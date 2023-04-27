<?php

//---------------------------------------------------------------------------
//- Name	:	FinalInvoiceAdd.php											-
//- Descript:	Contract Final Invoice Additionals erfassen/anzeigen		-
//-																			-
//-	ACHTUNG: Beim Veraendern der Felder in Save UNBEDINGT auch 				-
//-				UnpaidInvoices.php - CopyStornoEntry()  ANPASSEN			-
//-																			-
//- created	:	29.07.2015 - B. Fischer										-
//- change	:	16.10.2015 - B. Fischer										-
//-					- FinalInvoiceAddSave()						geaendert	-
//-				 2.11.2015 - B. Fischer										-
//-					- FinalInvoiceAddOut()						geaendert	-
//-				 4.11.2015 - B. Fischer										-
//-					- FinalInvoiceAddOut()						geaendert	-
//-					- FinalInvoiceAddSave()						geaendert	-
//-				30.11.2015 - B. Fischer										-
//-					- $nNotApprInv zugefuegt								-
//-				 4.12.2015 - B. Fischer										-
//-					- JS:CheckFinalAddText()					zugefuegt	-
//-					- JS:ComputeFinalAdd()						geaendert	-
//-				14.11.2017 - B. Fischer										-
//-					- JS:CalcSecTeamDays() ueberarbeitet					-
//-					- FinalInvoiceAddOut()						geaendert	-
//-				27.02.2018 - B. Fischer										-
//-					- FinalInvoiceAddOut()						geaendert	-
//-					- FinalInvoiceAddSave()						geaendert	-
//-				16.01.2019 - B. Fischer										-
//-					- FinalInvoiceAddSave()						geaendert	-
//-				17.05.2019 - B. Fischer										-
//-					- FinalInvoiceAddOut()						geaendert	-
//-					- FinalInvoiceAddSave()						geaendert	-
//-					- GetPartialBillNr()						zugefuegt	-
//-				 2.07.2019 - B. Fischer										-
//-					- FinalInvoiceAddOut()						geaendert	-
//-				22.10.2019 - B. Fischer										-
//-					- FinalInvoiceAddOut()						geaendert	-
//-					- FinalInvoiceAddSave()						geaendert	-
//-				 7.11.2019 - B. Fischer										-
//-					- FinalInvoiceAddSave()						geaendert	-
//-				 8.11.2019 - B. Fischer										-
//-					- _POST['InvAdd'] zugefuegt								-
//-				 7.01.2020 - B. Fischer										-
//-					- FinalInvoiceAddOut()						geaendert	-
//-					- JS:CheckNumeric6() zugefuegt							-
//-					- JS:CalcSecTeamDays() mit CheckNumeric6()				-
//-				10.02.2020 - B. Fischer										-
//-					- FinalInvoiceAddSave()						geaendert	-
//-					- FinalInvoiceAddOut()						geaendert	-
//-				18.02.2020 - B. Fischer										-
//-					- FinalInvoiceAddOut()						geaendert	-
//-				20.04.2020 - B. Fischer										-
//-					- GetPartialBillNr()						geaendert	-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    FinalInvoiceAddOut();
    LockFinalInvoice();
    FinalInvoiceAddSave();
    GetContractData();
    GetInvoiceData();
    GetPartialBillNr();
    GetPricingData();
    IsContractConcluded();
    */


    require_once('lib/constant.php');                                // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                    // Lib Funktionen
    require_once('lib/functions.php');                                    // Lib Funktionen
    require_once('lib/email.php');                                        // Lib Funktionen

    require_once('lib/InvoiceFunctions.php');                            // Lib Funktionen fuer Invoice
    require_once('lib/fpdf/fpdf.php');
    require_once('lib/fpdi/fpdi.php');
    require_once('lib/cl_InvoiceDetailsPdf.php');                        // Klasse PDF fuer Invoice Details

    $bSqlExecAUS = false;                                                // speichern der Datensaetze (Global)


// ShowGET();
// ShowPOST();

    define('USD', 1);                                        // USD


//---
//- Vars belegen
//---
    $aBerechtigung = $_SESSION['Auth'];                                // Berechtigungsarray
    $nMenuID = $_GET['B'];                                        // MenuID
    $nBerID = -1;                                                // BerechtigungsID
    $sName = "FinalInvoiceAdd";                                // Name HTML Funktion
    $sJSFileName = "FinalInvoiceAdd";                                // JavaScript File
    $sHelpFile = "FinalInvoiceAdd";                                // Hilfedatei
    $sOriginalFile = basename(__FILE__);                                // Original Filename
    $sMode = $_GET['mode'];                                    // Modus uebernehmen
    $nContractRefId = $_GET['key'];                                        // Datensatznummer
    $sTitle = "Final Invoice";                                    // Fenstertitel
    $bDeb = false;                                            // Debugschalter
    $sReadOnly = true;                                                // Read Only Flag
    $bExport = false;                                            // Export (Print)
    $sMsg = "";                                                // Fehlernachrichten
    $aMsg = [];                                            // Message Array
    $nDefIdx = 1;                                                // Default Index
    $bContractStatus = false;
    $nFiLocked = 0;                                                // Lock Status 0
    $nFinalInvoiceId = 0;                                                // Invoice ID 0
    $aInvLabel = ['Other'];                                    // Invoice Label


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }

    $aUserData = GetUserDetailsByUserId($_SESSION['UID']);                // Userdaten in Array ablegen
    $sRoleID = $aUserData[$nDefIdx]['role'];                            // Role ID merken


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['li']) && $_GET['li'] != "" ? $nList = $_GET['li'] : $nList = 0;
    isset($_GET['nai']) && $_GET['nai'] != "" ? $nNotApprInv = $_GET['nai'] : $nNotApprInv = 0;
    isset($_GET['i']) && $_GET['i'] != "" ? $nInvId = $_GET['i'] : $nInvId = 0;
    isset($_GET['a']) && $_GET['a'] != "" ? $nAdd = $_GET['a'] : $nAdd = 0;
    isset($_POST['InvAdd']) && $_POST['InvAdd'] != "" ? $nAdd = $_POST['InvAdd'] : "";

// ProtocN("FinalInvoiceAdd: nContractRefId", $nContractRefId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
// ProtocN("FinalInvoiceAdd: nAdd", $nAdd, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $nPricingId = GetConcludeWithPricingId($nContractRefId);
//ProtocN("FinalInvoiceAdd: nPricingId", $nPricingId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

// TODO - Umstellen auf bekannte Invoice ID

    $nFinalInvoiceId = $nInvId > 0 ? $nInvId : GetFinalInvoiceIdByContractRefId($nContractRefId);
//ProtocN("FinalInvoiceAdd: nFinalInvoiceId", $nFinalInvoiceId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($sRoleID == CLIENT_PMSC) {
        $bContractStatus = IsContractConcluded($nContractRefId);

        if ($bContractStatus == true) {
            $nList = CONCLUDED_CONTRACTS;
        }
    }
//ProtocN("FinalInvoiceAdd: bContractStatus", $bContractStatus, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($sMode == "lock") {
        $aMsg = FinalInvoiceAddSave($_POST, $nContractRefId, $nPricingId, $nFinalInvoiceId);    // Aenderungen speichern

        if ($aMsg['ERR'] == "") {
            $sMsg = LockFinalInvoice($_POST, $nContractRefId, $nPricingId, $_GET['i']);    // Invoice sperren
            echo "<script type='text/javascript'> alert('Final Invoice data has been locked'); </script>";
        }
    }

    if ($sMode == "save") {
        $aMsg = FinalInvoiceAddSave($_POST, $nContractRefId, $nPricingId, $nFinalInvoiceId);    // Aenderungen speichern

        if (($aMsg['ERR'] == "") &&                                        // Kein Speicherfehler aufgetreten
            ($bSqlExecAUS == false))                                    // Speichern aktiviert
        {
            echo "<script type='text/javascript'> alert('Final Invoice data has been saved'); </script>";
        }

        $nFinalInvoiceId = $aMsg['ID'];
    }

//ProtocN("FinalInvoiceAdd: nFinalInvoiceId", $nFinalInvoiceId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


    if (($nFinalInvoiceId > 0) &&
        ($nAdd == 0)) {
        $nFiLocked = IsFinalInvoiceLocked($nFinalInvoiceId);
    }
//ProtocN("FinalInvoiceAdd: nFiLocked", $nFiLocked, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


    $aTmpArg['PricingId'] = $nPricingId;
    $aTmpArg['ContractRefId'] = $nContractRefId;
    $aTmpArg['li'] = $nList;
    $aTmpArg['FinalInvoiceLocked'] = $nFiLocked;
    $aTmpArg['FinalInvoiceId'] = $nFinalInvoiceId;
    $aTmpArg['NotApprInv'] = $nNotApprInv;
    $aTmpArg['InvAdd'] = $nAdd;


//---
//- JavaScript
//---
    $sJs = "";


    HtmlHeader(
        $sName,
        $sOriginalFile,
        $sTitle,
        $nMenuID,
        $sJs,
        $sJSFileName
    ); //, "", "", $bMo);		// HTML Header aufbauen (lib)
    HtmlBody(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sTitle,
        $sMode,
        $sOriginalFile,
        $sHelpFile,
        $aMsg['ERR'],
        "",
        $sRoleID,
        "",
        "",
        "",
        "",
        100,
        $aTmpArg
    );


//---
//- Eigener Daten-/Tabellenbereich
//---
    FinalInvoiceAddOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sMode,
        $sOriginalFile,
        $_POST,
        $sRoleID,
        $aInvLabel,
        $nContractRefId,
        $nPricingId,
        $nFinalInvoiceId,
        $nFiLocked,
        $nAdd,
        $bExport
    );


//---
//- HTML End Bereich erzeugen
//---
    if ($bExport == false) {
        HtmlBodyFoot($sName);                                            // Body Ende
        HtmlFoot($sName);                                                // HTML Seitenende (lib)
    }


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	FinalInvoiceAddOut										-
//- Descript	:	Final Invoice editieren									-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sMode				- Modus						-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(array)	 $aPostData			- POST Daten				-
//-					(string) $sRoleID			- Role						-
//-					(array)	 $aInvLabel			- Invoice Label				-
//-					(int)	 $nContractRefId	- Contract Ref ID			-
//-					(int)	 $nPricingId		- Pricing ID				-
//					(int)	 $nFinalInvoiceId	- Final Invoice ID			-
//-					(int)	 $nFiLocked			- Lockstatus der Invoice	-
//-					(bool)	 $bExport			- Export					-
//- Ret-Values	:	keine (void)											-
//- created		:	29.07.2015 - B. Fischer									-
//- change		:	 2.11.2015 - B. Fischer									-
//-						- JS:Punkt2Komma() eingebunden						-
//-						- Days Erfassung mit einer Nachkommastelle moeglich	-
//-					 4.11.2015 - B. Fischer									-
//-						- Remarks werden nicht mehr aus Proposol ueber-		-
//-							nommen, sondern hier direkt erfasst				-
//-					14.11.2017 - B. Fischer									-
//-						- TeamDays + StandbyDays mit Decimalstellen			-
//-					27.02.2018 - B. Fischer									-
//-						- Emb-/Disembarkation Point + Date im Header 		-
//-								editierbar									-
//-					17.05.2019 - B. Fischer									-
//-						- PartialBillNr eingebunden							-
//-					 2.07.2019 - B. Fischer									-
//-						- Embarkation/Disembarkaten -> Entry/Exit umbenannt	-
//-						- GetOceanRegionByContractId()	eingebunden			-
//-						- $nWaIoRegion eingebunden (Westafrica Region)		-
//-					22.10.2019 - B. Fischer									-
//-						- Feld PaymentDue eingebunden						-
//-					 7.01.2020 - B. Fischer									-
//-						- StandbyDays + TeamDays mit 4 Nachkommastellen		-
//-					10.02.2020 - B. Fischer									-
//-						- PartialBillNr startet immer mit 1					-
//-					18.02.2020 - B. Fischer									-
//-						- TaxDutyPercent mit myNumberFormat()				-
//---------------------------------------------------------------------------

    function FinalInvoiceAddOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sMode,
        $sOriginalFile,
        $aPostData,
        $sRoleID,
        $aInvLabel,
        $nContractRefId,
        $nPricingId,
        $nFinalInvoiceId,
        $nFiLocked,
        $nAdd,
        $bExport
    ) {
        $sFixSum = null;
        $sValueSum = null;
        $sValueGrandTotal = null;
        global $nPostCurrency;                                            // Global Nachkommastellen

        $nAnzTabs = 9;                                            // Anz Tab Spalten
        $nDefIdx = 1;                                            // Default Index
        $aPricingData = [];                                        // Pricing Array
        $sReadOnly = true;                                        // Read Only
        $nTabIndex = 0;                                            // Tabindex
        $sPricingRemarks = "";                                            // Buffer Remark
        $bFix = false;                                        // Fixkost Flag

        echo "<script type='text/javascript'> var aInvLabel = ".json_encode(
                $aInvLabel,
                JSON_THROW_ON_ERROR
            )."; </script>";

        $nWaIoRegion = GetOceanRegionByContractId($nContractRefId);        // Ocean Region aus Contract lesen
        //ProtocN("FinalInvoiceAdd: nWaIoRegion", $nWaIoRegion, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($sMode == "rn") {
            $bFix = true;
            $sMode = "edit";
            $sFixSum = SecureInput($aPostData['FixCost']);
            $sValueGrandTotal = SecureInput($aPostData['GrandTotal']);
            $sPricingRemarks = SecureInput($aPostData['PricingRemarks']);
        }

        if (($nFinalInvoiceId == 0) ||                                    // Keine Final Invoice
            ($nAdd == 1))                                                //	Invoice ADD
        {
            $aPricing = GetPricingData($nContractRefId, $nPricingId);    // Pricing Data aus Pricing DB lesen
            $aPricing[$nDefIdx]['Remarks'] = '';
        } else                                                            // Final Invoice vorhanden
        {
            $aPricing = GetInvoiceData($nFinalInvoiceId);
        }                // Pricing Data aus FI DB lesen

        //DebugArray($aPricing, "FinalInvoiceAdd - ". __FUNCTION__ ." - ". __LINE__ ." - aPricing", DEBUG_LOGFILE);	// Debugausgabe des Arrays

        $aContractData = GetContractData($nContractRefId);
        //DebugArray($aContractData, "FinalInvoiceAdd - ". __FUNCTION__ ." - ". __LINE__ ." - aContractData", DEBUG_LOGFILE);	// Debugausgabe des Arrays

        if ($aPricing[$nDefIdx]['FixCost'] > 0)                            // Festpreis vorhanden?
        {
            $bFix = true;
        }                                                // Fix setzen

        $sReadOnly = $sMode == "edit" ? false : true;

        $sEmbarkation = $aPricing[$nDefIdx]['EmbarkationPoint'] != "" ? $aPricing[$nDefIdx]['EmbarkationPoint'] : $aContractData[$nDefIdx]['Embarkation'];
        $sDisembarkation = $aPricing[$nDefIdx]['DisembarkationPoint'] != "" ? $aPricing[$nDefIdx]['DisembarkationPoint'] : $aContractData[$nDefIdx]['Disembarkation'];
        $sBoardingDate = $aPricing[$nDefIdx]['BoardingDate'] != "" ? $aPricing[$nDefIdx]['BoardingDate'] : $aContractData[$nDefIdx]['BoardingDate'];
        $sBoardingTime = $aPricing[$nDefIdx]['BoardingTime'] != "" ? $aPricing[$nDefIdx]['BoardingTime'] : $aContractData[$nDefIdx]['BoardingTime'];
        $sDropOffDate = $aPricing[$nDefIdx]['DropOffDate'] != "" ? $aPricing[$nDefIdx]['DropOffDate'] : $aContractData[$nDefIdx]['DropOffDate'];
        $sDropOffTime = $aPricing[$nDefIdx]['DropOffTime'] != "" ? $aPricing[$nDefIdx]['DropOffTime'] : $aContractData[$nDefIdx]['DropOffTime'];


//---
//- Pricing Header
//---
        HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;");    // Sub Table oeffen
        HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");                    // Anz Tab formatieren

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlLeerTd(6, "ohne_rahmen");                                    // leere Tabs
        echo "<TD colspan='3' style='text-align:center;' class='td_ohneRahmen'><img border='0' src='images/companies/".$aContractData[$nDefIdx]['ImageFile']."' height='70'></TD>\n";
        HtmlTrClose();                                                    // TR schliessen
        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 10);                    // Leerzeile

        $sMode == "edit" ? $sNurLesen = false : $sNurLesen = true;
        $sStyle = $sNurLesen == false ? "style='background-color:#FFFF00;'" : '';

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Contract: ".$aContractData[$nDefIdx]['ContractID'], "ohne_rahmen text_bold", "", 3);
        HtmlMakeLabel("Entry Point: ", "ohne_rahmen text_bold", "", 1);    // Label
        HtmlMakeInputField(
            "EmbarkationPoint",
            "text",
            "width_220px text_bold",
            $sEmbarkation,
            $sNurLesen,
            "",
            "",
            "",
            2,
            "class='ohne_rahmen text_norm' ".". $sStyle ."
        );
        HtmlMakeLabel("Exit Point: ", "ohne_rahmen text_bold", "", 1);    // Label
        HtmlMakeInputField(
            "DisembarkationPoint",
            "text",
            "width_220px text_bold",
            $sDisembarkation,
            $sNurLesen,
            "",
            "",
            "",
            2,
            "class='ohne_rahmen text_norm' ".". $sStyle ."
        );
        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Estimated Date / Time : ", "ohne_rahmen text_bold", "", 3);
        HtmlLeerTd(1, "ohne_rahmen");                                    // leere Tabs
        HtmlMakeInputField(
            "BoardingDate",
            "text",
            "width_80px text_bold",
            $sBoardingDate,
            $sNurLesen,
            "",
            "",
            "onchange=\"javascript:MyCheckDatum(this.value, this, 0, '".$sBoardingDate."', true);\"",
            1,
            "class='ohne_rahmen text_norm' ".". $sStyle ."
        );
        HtmlMakeInputField(
            "BoardingTime",
            "text",
            "width_50px text_bold",
            $sBoardingTime,
            $sNurLesen,
            "",
            "",
            "onchange=\"javascript:MyCheckZeit(this.value, this, '".$sBoardingTime."', true);\"",
            1,
            "class='ohne_rahmen text_norm' ".". $sStyle ."
        );
        HtmlLeerTd(1, "ohne_rahmen");                                    // leere Tabs
        HtmlMakeInputField(
            "DropOffDate",
            "text",
            "width_80px text_bold",
            $sDropOffDate,
            $sNurLesen,
            "",
            "",
            "onchange=\"javascript:MyCheckDatum(this.value, this, 0, '".$sDropOffDate."', true);\"",
            1,
            "class='ohne_rahmen text_norm' ".". $sStyle ."
        );
        HtmlMakeInputField(
            "DropOffTime",
            "text",
            "width_50px text_bold",
            $sDropOffTime,
            $sNurLesen,
            "",
            "",
            "onchange=\"javascript:MyCheckZeit(this.value, this, '".$sDropOffTime."', true);\"",
            1,
            "class='ohne_rahmen text_norm' ".". $sStyle ."
        );
        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        $sUserName = $nPricingId > 0 ? GetUserLoginNameById($aPricing[$nDefIdx]['UserId']) : GetUserLoginNameById(
            $_SESSION['UID']
        );
        $sCreateDate = $nPricingId > 0 ? $aPricing[$nDefIdx]['PricingDate'] : "";
        HtmlMakeLabel("Ship: ".$aContractData[$nDefIdx]['VesselName'], "ohne_rahmen text_bold", "", 3);
        HtmlMakeLabel("Created from: ".$sUserName, "ohne_rahmen text_bold", "", 3);
        HtmlMakeLabel("at: ".$sCreateDate, "ohne_rahmen text_bold", "", 3);
        HtmlTrClose();                                                    // TR schliessen

        HtmlSubTableEnd();                                                // Sub Table schliessen


//---
//- Pricing Daten
//---
        HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;");    // Subtable starten
        HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");                                // Spalten formatieren


//---
//- Pricing Remarks
//---
        $sMode == "edit" ? $sNurLesen = false : $sNurLesen = true;
        $sPricingRemarks = $aPricing[$nDefIdx]['Remarks'];
        $sTextAreaAdd = $sNurLesen == true ? "class='background_inactive' readonly" : "";
        $sStyle = $sNurLesen == false ? "style='background-color:#FFFF00;'" : '';

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Notice/Remarks:", "ohne_rahmen text_bold", "", 2);    // Label Notice History
        echo "<TD class='ohne_rahmen' colspan=".($nAnzTabs - 2)." ".$sStyle." >\n";
        echo "<textarea name='PricingRemarks' id='PricingRemarks' cols='150' rows='5' wrap='soft' ".$sTextAreaAdd.">".$sPricingRemarks."</textarea>\n";
        echo "</TD>\n";
        HtmlTrClose();                                                    // TR schliessen


//---
//- Festpreis
//---
        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);                    // Leerzeile
        HtmlTrOpen();                                                    // TR Oeffnen
        $sFixSum == "" ? $sFixSum = myNumberFormat($aPricing[$nDefIdx]['FixCost'], $nPostCurrency) : "";
        HtmlMakeLabel("Lump sum agreement:", "ohne_rahmen text_bold", "", 2);    // Headline
        HtmlLeerTd(($nAnzTabs - 2), "ohne_rahmen");                        // Leere Tabs
        HtmlTrClose();                                                    // TR Schliessen

        HtmlTrOpen();                                                    // TR Oeffnen
        HtmlLeerTd(2, "ohne_rahmen");                                    // Leere Tabs
        $aPmscPortData = GetPmscPortDataByContractId($nContractRefId);
        $aOnBoardTime = CalculateTimeDiff(
            $aPmscPortData[$nDefIdx]['BoardingEta'],
            $aPmscPortData[$nDefIdx]['BoardingTime'],
            $aPmscPortData[$nDefIdx]['DropOffEta'],
            $aPmscPortData[$nDefIdx]['DropOffTime']
        );
        $nSecTeamHoursDez = GetSecTeamHoursDez($aOnBoardTime['Std'], $aOnBoardTime['Min']);
        $nDays = $nSecTeamHoursDez / 24;
        HtmlMakeLabel(
            "The transit time is calculated by Ship Manager with about ".myNumberFormat($nDays, $nPostCurrency)." days",
            "ohne_rahmen text_norm",
            "",
            7
        );            // Headline
        HtmlTrClose();                                                    // TR Schliessen

        HtmlTrOpen();                                                    // TR Oeffnen
        HtmlLeerTd(2, "ohne_rahmen");                                    // Leere Tabs
        HtmlMakeLabel(
            "Transit Prices are calculated on a basis of ",
            "ohne_rahmen text_norm",
            "",
            2
        );        // Headline
        $sButtonText = "";
        $nTage = $aPricing[$nDefIdx]['SecTeamPriceUp2Days'] != "" ? $aPricing[$nDefIdx]['SecTeamPriceUp2Days'] : $nDays;
        HtmlMakeInputField(
            "SecTeamPriceUp2Days",
            "text",
            "text_bold",
            $nTage,
            $sReadOnly,
            "text-align:right;",
            "size='2' maxlength='3'",
            "onchange=\"CheckUp2Days(this);\"",
            2,
            "class='ohne_rahmen text_norm'",
            "days".$sButtonText
        );
        HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 1);            // Currency
        HtmlMakeInputField(
            "FixCost",
            "text",
            "",
            $sFixSum,
            $sReadOnly,
            "text-align:right;",
            "",
            "onchange=\"SumFixCost(this);\"",
            1,
            "class='ohne_rahmen'"
        );
        HtmlLeerTd(1, "ohne_rahmen");                                    // leere Tabs
        HtmlTrClose();                                                    // TR Schliessen


//---
//- Additional Team Cost Info
//---
        if (($aPricing[$nDefIdx]['SecTeamLeaderUsd24'] > 0) ||            // Alter Datensatz
            ($aPricing[$nDefIdx]['SecTeamStandByLeaderUsd24'] > 0))        //	wegen Kompatibilitaet umrechnen
        {
            $nTeamPreis = ($aPricing[$nDefIdx]['SecTeamLeaderUsd24'] * $aPricing[$nDefIdx]['SecTeamLeaderUsd24Anz']) + ($aPricing[$nDefIdx]['SecTeamMembersUsd24'] * $aPricing[$nDefIdx]['SecTeamMembersUsd24Anz']);
            $nStandbyPreis = ($aPricing[$nDefIdx]['SecTeamStandByLeaderUsd24'] * $aPricing[$nDefIdx]['SecTeamLeaderUsd24Anz']) + ($aPricing[$nDefIdx]['SecTeamStandByMemberUsd24'] * $aPricing[$nDefIdx]['SecTeamMembersUsd24Anz']);
        } else {
            $nTeamPreis = $aPricing[$nDefIdx]['TeamPerDay'];            // Neuer Datensatz
            $nStandbyPreis = $aPricing[$nDefIdx]['StandbyPerDay'];        // direkt aus DB uebernehmen
        }

        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);                    // Leerzeile
        HtmlTrOpen();                                                    // TR Oeffnen
        HtmlMakeLabel("Any additional day:", "ohne_rahmen text_bold", "", 2);    // Headline
        HtmlLeerTd(($nAnzTabs - 3), "ohne_rahmen");                        // Leere Tabs
        HtmlMakeLabel("Add. Days", "ohne_rahmen text_bold", "", 1);        // Currency
        HtmlTrClose();                                                    // TR Schliessen

        $sMode == "edit" ? $sNurLesen = false : $sNurLesen = true;
        $sStyle = $sNurLesen == false ? "style='background-color:#FFFF00;'" : '';

        HtmlTrOpen();                                                    // TR Oeffnen
        HtmlLeerTd(2, "ohne_rahmen");                                    // Leere Tabs
        HtmlMakeLabel("Costs per day", "ohne_rahmen text_norm", "", 2);    // Headline
        HtmlLeerTd(2, "ohne_rahmen");                                    // leere Tabs
        HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 1);            // Currency
        HtmlMakeInputField(
            "TeamPerDay",
            "text",
            "",
            myNumberFormat($nTeamPreis, $nPostCurrency),
            $sReadOnly,
            "text-align:right;",
            "",
            "onchange=\"CalcSecTeam(this);\"",
            1,
            "class='ohne_rahmen'"
        );
        HtmlMakeInputField(
            "TeamDays",
            "text",
            "",
            myNumberFormat($aPricing[$nDefIdx]['SecTeamDays'], 4),
            $sNurLesen,
            "text-align:right;",
            "tabindex='".++$nTabIndex."' size='5' maxlength='7'",
            "onchange=\"Punkt2Komma(this);CalcSecTeamDays(this);\"",
            1,
            "class='ohne_rahmen text_norm' ".". $sStyle ."
        );
        HtmlTrClose();                                                    // TR Schliessen

        HtmlTrOpen();                                                    // TR Oeffnen
        $sButtonText = "";
        HtmlLeerTd(2, "ohne_rahmen");                                    // Leere Tabs
        HtmlMakeLabel("Stand by rates per day ".$sButtonText, "ohne_rahmen text_norm", "", 2);    // Headline
        HtmlLeerTd(2, "ohne_rahmen");                                    // leere Tabs
        HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 1);            // Currency
        HtmlMakeInputField(
            "StandbyPerDay",
            "text",
            "",
            myNumberFormat($nStandbyPreis, $nPostCurrency),
            $sReadOnly,
            "text-align:right;",
            "",
            "onchange=\"CalcSecTeam(this);\"",
            1,
            "class='ohne_rahmen'"
        );
        HtmlMakeInputField(
            "StandbyDays",
            "text",
            "",
            myNumberFormat($aPricing[$nDefIdx]['SecTeamStandbyDays'], 4),
            $sNurLesen,
            "text-align:right;",
            "tabindex='".++$nTabIndex."' size='5' maxlength='7'",
            "onchange=\"Punkt2Komma(this);CalcSecTeamDays(this);\"",
            1,
            "class='ohne_rahmen text_norm' ".". $sStyle ."
        );
        HtmlTrClose();                                                    // TR Schliessen


//---
//- Team Total
//---
        //ProtocN("FinalInvoiceAdd: bFix", $bFix, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        //ProtocN("FinalInvoiceAdd: aPricing[$nDefIdx]['SecTeamTotal']", $aPricing[$nDefIdx]['SecTeamTotal'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if (($bFix == true) && ($aPricing[$nDefIdx]['SecTeamTotal'] == 0))    // Alte Rechnungsart
        {
            //ProtocN("FinalInvoiceAdd: Auf neue Invoice Art umstellen", "", false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $nSecTeamTotal = $aPricing[$nDefIdx]['FixCost'] - ($aPricing[$nDefIdx]['MobiliTotal'] + $aPricing[$nDefIdx]['DemobiliTotal']);
        } else                                                            // Bereits neue Invoice Art
        {
            $nSecTeamTotal = $aPricing[$nDefIdx]['SecTeamTotal'];
        }        // Betrag nur uebernehmen

        HtmlTrOpen();                                                    // TR Oeffnen
        HtmlLeerTd(2, "ohne_rahmen");                                    // Leere Tabs
        HtmlMakeLabel("Total", "ohne_rahmen text_norm", "", 4);            // Headline
        HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 2);            // Headline
        HtmlMakeInputField(
            "SecTeamTotal",
            "text",
            "text_bold",
            myNumberFormat($nSecTeamTotal, $nPostCurrency),
            true,
            "text-align:right;",
            "",
            "",
            1,
            "class='ohne_rahmen'"
        );
        HtmlMakeInputField(
            "SecTeamTotalSave",
            "hidden",
            "text_bold",
            myNumberFormat($nSecTeamTotal, $nPostCurrency),
            $sReadOnly,
            "",
            "",
            "",
            1
        );
        HtmlTrClose();                                                    // TR Schliessen


        if ($nWaIoRegion != WESTAFRICA)                                    // Mobilisation + Demobilisation nicht in Westafrica
        {
//---
//- Mobilisation
//---
            HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);                    // Leerzeile
            HtmlTrOpen();                                                    // TR Oeffnen
            HtmlMakeLabel("Mobilisation fees:", "ohne_rahmen text_bold", "", 2);    // Headline
            HtmlMakeLabel("Total", "ohne_rahmen text_norm", "", 4);            // Headline
            HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 2);            // Headline
            HtmlMakeInputField(
                "MobiliTotal",
                "text",
                "text_bold",
                myNumberFormat($aPricing[$nDefIdx]['MobiliTotal'], $nPostCurrency),
                $sReadOnly,
                "text-align:right;",
                "",
                "onchange=\"javascript:CalcSecTeam(this);\"",
                1,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField(
                "MobiliTotalSave",
                "hidden",
                "text_bold",
                myNumberFormat($aPricing[$nDefIdx]['MobiliTotal'], $nPostCurrency),
                $sReadOnly,
                "",
                "",
                "",
                1
            );
            HtmlTrClose();                                                    // TR Schliessen


//---
//- Demobilisation
//---
            HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);                    // Leerzeile
            HtmlTrOpen();                                                    // TR Oeffnen
            HtmlMakeLabel("Demobilisation fees:", "ohne_rahmen text_bold", "", 2);    // Headline
            HtmlMakeLabel("Total", "ohne_rahmen text_norm", "", 4);            // Headline
            HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 2);            // Headline
            HtmlMakeInputField(
                "DemobiliTotal",
                "text",
                "text_bold",
                myNumberFormat($aPricing[$nDefIdx]['DemobiliTotal'], $nPostCurrency),
                $sReadOnly,
                "text-align:right;",
                "",
                "onchange=\"javascript:CalcSecTeam(this);\"",
                1,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField(
                "DemobiliTotalSave",
                "hidden",
                "text_bold",
                myNumberFormat($aPricing[$nDefIdx]['DemobiliTotal'], $nPostCurrency),
                $sReadOnly,
                "",
                "",
                "",
                1
            );
            HtmlTrClose();                                                    // TR Schliessen
        }


//---
//- Invoice Zeilen Other anzeigen
//---
        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);                    // Leerzeile
        $sInvLabel = "Other";
        $aInvPart = GetInvPart($sInvLabel);                                // Invoice Part Array einlesen
        $sJsArrayName = "a".$sInvLabel."Part";
        echo "<script type='text/javascript'> var ".$sJsArrayName." = ".json_encode(
                $aInvPart,
                JSON_THROW_ON_ERROR
            )."; </script>";

        //DebugArray($aInvPart, "ContractPricing - ". __FUNCTION__ ." - ". __LINE__ ." - aInvPart", DEBUG_LOGFILE);	// Debugausgabe des Arrays
        //ProtocN("ContractPricing: count(aInvPart)", count($aInvPart), false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if (($sRoleID == CLIENT_REEDER) &&                                // Reeder bekommt bei
            ($bFix == true))                                            // Festpreis keine Einzelaufstellung
        {
            ;
        } else {
            foreach ($aInvPart AS $nInvPartKey => $aInvPartEntry)        // Jeden Invoice Array Eintrag
            {
                if ($nInvPartKey == 0)                                    // Erste Zeile ?
                {
                    if ($aInvPart[$nInvPartKey]['Name'] != "")            // Part Name enthalten?
                    {
                        HtmlTrOpen();                                    // TR Oeffnen
                        $sJsInfo = "onclick=\"javascript:OtherFeesInfo();\"";                // JS
                        $sButtonText = "&nbsp;&nbsp;&nbsp;&nbsp;<img src='images/InfoButton1.jpg' width='20px' border='0' ".$sJsInfo.">";
                        HtmlMakeLabel(
                            $aInvPart[$nInvPartKey]['Name']." ".$sButtonText,
                            "ohne_rahmen text_bold",
                            "",
                            2
                        );    // Part anzeigen
                    }
                }


//---
//- Nicht ausgefuellte Felder bei der Anzeige unterdruecken
//---
                if (($aPricing[$nDefIdx][$aInvPart[$nInvPartKey]['Field']] == "") && ($sReadOnly == true)) {
                    continue;
                }


//---
//- Ausgefuellte Felder anzeigen
//---
                if ($nInvPartKey > 1)                                    // 2te Zeile
                {
                    HtmlTrOpen();                                        // TR Oeffnen
                    HtmlLeerTd(2, "ohne_rahmen");                        // Leere Tabs
                }

                if ($nInvPartKey > 0) {
                    if (($sInvLabel == "Other") && ($aInvPart[$nInvPartKey]['Text'] == "-input-")) {
                        $sFieldname = $sInvLabel.$nInvPartKey."Text";
                        //HtmlMakeLabel($sFieldname, "ohne_rahmen text_norm", "", 4);
                        if ($nPricingId > 0) {
                            $sTextValue = $aPricing[$nDefIdx][$aInvPart[$nInvPartKey]['Field']."Text"];
                        }

                        HtmlMakeInputField(
                            $sFieldname,
                            "text",
                            "width_300px",
                            $sTextValue,
                            $sReadOnly,
                            "",
                            "",
                            "onchange=\"CheckOtherCostText(this, '".$sInvLabel."', '".$nInvPartKey."');\"",
                            4,
                            "class='ohne_rahmen'",
                            "",
                            $bExport
                        );
                    }

                    HtmlMakeLabel($aInvPart[$nInvPartKey]['Step'], "ohne_rahmen text_norm", "", 1);

                    $sValue = myNumberFormat($aPricing[$nDefIdx][$aInvPart[$nInvPartKey]['Field']], $nPostCurrency);
                    $sNurLesen = $sReadOnly;

                    HtmlMakeInputField(
                        $aInvPart[$nInvPartKey]['Field'],
                        "text",
                        "",
                        $sValue,
                        $sNurLesen,
                        "text-align:right;",
                        "",
                        "onchange=\"CalcOther(this, '".$sInvLabel."');\"",
                        1,
                        "class='ohne_rahmen'",
                        "",
                        $bExport
                    );

                    HtmlLeerTd(1, "ohne_rahmen");                        // Leere Tabs
                    HtmlTrClose();                                        // TR Schliessen
                }
            } // foreach

            HtmlTrOpen();                                                // TR Oeffnen
            HtmlLeerTd(2, "ohne_rahmen");                                // Leere Tabs

            $sNurLesen = true;
            $sTotalText = "Total";
            HtmlMakeLabel($sTotalText, "ohne_rahmen text_norm", "", 4);    // Total Zeile
            HtmlLeerTd(2, "ohne_rahmen");                                // Leere Tabs
            $sFieldname = $sInvLabel."Sum";

            if ($nPricingId > 0) {
                $sValueSum = myNumberFormat($aPricing[$nDefIdx][$sFieldname], $nPostCurrency);
            }

            HtmlMakeInputField(
                $sFieldname,
                "text",
                "text_bold",
                $sValueSum,
                $sNurLesen,
                "text-align:right;",
                "",
                "",
                1,
                "class='ohne_rahmen text_bold'",
                "",
                $bExport
            );

            HtmlTrClose();                                                // TR Schliessen
            HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);                // Leerzeile
        }


//---
//- Additional Invoice Line for Final Invoice
//---
        HtmlTrOpen();                                                    // TR Oeffnen
        $sMode == "edit" ? $sNurLesen = false : $sNurLesen = true;
        $sStyle = $sNurLesen == false ? "style='background-color:#FFFF00;'" : '';

        HtmlMakeLabel("Final alteration:", "ohne_rahmen text_bold", "", 2);    // Final Add
        HtmlMakeInputField(
            "FinalAddText1",
            "text",
            "width_450px text_norm",
            $aPricing[$nDefIdx]['FinalAddText1'],
            $sNurLesen,
            "text-align:left;",
            "tabindex='".++$nTabIndex."'",
            "onchange=\"javascript:CheckFinalAddText(this);\"",
            4,
            "class='ohne_rahmen text_norm' ".". $sStyle .",
            "",
            $bExport
        );
        HtmlMakeLabel("USD", "ohne_rahmen text_norm", "", 1);            // Currency
        HtmlLeerTd(1, "ohne_rahmen");
        $nFinalAddSum1 = myNumberFormat($aPricing[$nDefIdx]['FinalAddSum1'], $nPostCurrency);
        HtmlMakeInputField(
            "FinalAddSum1",
            "text",
            "text_bold",
            $nFinalAddSum1,
            $sNurLesen,
            "text-align:right;",
            "tabindex='".++$nTabIndex."'",
            "onchange=\"javascript:ComputeFinalAdd(this);\"",
            1,
            "class='ohne_rahmen text_bold' ".". $sStyle .",
            "",
            $bExport
        );
        HtmlTrClose();                                                    // TR Schliessen
        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);                    // Leerzeile


//---
//- Tax (Steuern)
//---
        HtmlTrOpen();                                                    // TR Oeffnen
        HtmlMakeLabel("Tax:", "ohne_rahmen text_bold", "", 2);            // Tax Zeile
        HtmlMakeLabel("exemption:", "ohne_rahmen text_norm", "", 1);    // Steuerbefreiung
        HtmlMakeInputField(
            "TaxExemption",
            "text",
            "width_300px text_norm",
            $aPricing[$nDefIdx]['TaxExemption'],
            true,
            "text-align:left;",
            "",
            "",
            1,
            "class='ohne_rahmen text_norm'",
            "",
            $bExport
        );
        HtmlLeerTd(5, "ohne_rahmen");                                    // Leere Tabs
        HtmlTrClose();                                                    // TR Schliessen

        HtmlTrOpen();                                                    // TR Oeffnen
        HtmlLeerTd(2, "ohne_rahmen");                                    // Leere Tabs
        HtmlMakeLabel("duty:", "ohne_rahmen text_norm", "", 1);            // Steuerbefreiung
        HtmlMakeInputField(
            "TaxDutyText",
            "text",
            "width_300px text_norm",
            $aPricing[$nDefIdx]['TaxDutyText'],
            $sReadOnly,
            "text-align:left;",
            "",
            "",
            3,
            "class='ohne_rahmen text_norm'",
            "",
            $bExport
        );
        HtmlMakeLabel("%", "ohne_rahmen text_norm", "", 1);                // % Feld
        HtmlMakeInputField(
            "TaxDutyPercent",
            "text",
            "text_norm",
            myNumberFormat($aPricing[$nDefIdx]['TaxDutyPercent'], $nPostCurrency),
            $sReadOnly,
            "text-align:right;",
            "",
            "onchange=\"javascript:ComputeTax();\"",
            1,
            "class='ohne_rahmen text_norm'",
            "",
            $bExport
        );
        $nTaxDutySum = myNumberFormat($aPricing[$nDefIdx]['TaxDutySum'], $nPostCurrency);
        HtmlMakeInputField(
            "TaxDutySum",
            "text",
            "text_bold",
            $nTaxDutySum,
            true,
            "text-align:right;",
            "",
            "",
            1,
            "class='ohne_rahmen text_bold'",
            "",
            $bExport
        );
        HtmlTrClose();                                                    // TR Schliessen


//---
//- Payment due
//---
        $sPaymentDue = $sMode == "save" ? $aPostData['PaymentDue'] : $aPricing[$nDefIdx]['PaymentDue'];
        HtmlTrOpen();                                                    // TR Oeffnen
        HtmlMakeLabel("Payment due:", "ohne_rahmen text_bold", "", 2);    // Tax Zeile
        if ($sReadOnly == true) {
            HtmlMakeInputField(
                "PaymentDue",
                "text",
                "width_100px text_norm",
                $sPaymentDue,
                true,
                "text-align:left;",
                "",
                "",
                1,
                "class='ohne_rahmen text_norm'",
                "",
                $bExport
            );
        } else {
            SelectPaymentDue($sPaymentDue);
        }
        HtmlTrClose();                                                    // TR Schliessen


//---
//- Grand Total
//---
        if ($nPricingId > 0) {
            $sValueGrandTotal = myNumberFormat($aPricing[$nDefIdx]['GrandTotal'], $nPostCurrency);
        }

        HtmlTrOpen();                                                    // TR Oeffnen
        HtmlMakeLabel("Grand Total:", "ohne_rahmen text_bold", "", 2);    // Headline
        HtmlMakeLabel("", "ohne_rahmen text_norm", "", 4);                // Headline
        HtmlLeerTd(2, "ohne_rahmen");                                    // leere Tabs
        HtmlMakeInputField(
            "GrandTotal",
            "text",
            "text_bold",
            $sValueGrandTotal,
            true,
            "text-align:right;border:0;",
            "",
            "",
            1,
            "class='ohne_rahmen text_bold'",
            "",
            $bExport
        );
        HtmlTrClose();                                                    // TR Schliessen


//---
//- Comment
//---
        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 10);                    // Leerzeile
        HtmlTrOpen();                                                    // TR Oeffnen
        HtmlMakeLabel("Comment:", "ohne_rahmen text_bold", "", 2);        // Headline
        $sComment = "All monetary amounts mentioned are in USD.<br>";    // Kommentartext
        HtmlMakeLabel($sComment, "ohne_rahmen text_norm", "", 8);        // Headline
        HtmlTrClose();                                                    // TR Schliessen

        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);                    // Leerzeile

        HtmlTrOpen();                                                    // TR Oeffnen
        HtmlLeerTd(2, "ohne_rahmen");                                    // leere Tabs
        $sComment = "The above is NO PRELIMINARY INVOICE.<br>The above proposal does not bind the PMSC until finally confirmed from either side.";
        HtmlMakeLabel($sComment, "ohne_rahmen text_norm", "", 8);        // Headline
        HtmlTrClose();                                                    // TR Schliessen

        HtmlMakeInputField("InvAdd", "hidden", "", $nAdd, $sReadOnly, "", "", "", 1);
        $sPartialBillNr = $aPricing[$nDefIdx]['PartialBillNr'] == "" ? 1 : $aPricing[$nDefIdx]['PartialBillNr'];
        //ProtocN("FinalInvoiceAdd: $sPartialBillNr", $sPartialBillNr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        HtmlMakeInputField("PartialBillNr", "hidden", "", $sPartialBillNr, $sReadOnly, "", "", "", 1);
        HtmlMakeInputField("InvId", "hidden", "", $nFinalInvoiceId, $sReadOnly, "", "", "", 1);

        HtmlSubTableEnd();
    } // FinalInvoiceAddOut()


//---------------------------------------------------------------------------
//- Name		:	LockFinalInvoice										-
//- Descript	:	Druck + Sperren der Final Invoice						-
//- Args		:	(array)	 $aPostData			- POST Daten				-
//-					(int)	 $nContractRefId	- Contract Ref ID			-
//-					(int)	 $nPricingId		- Pricing Details Id		-
//-					(int)	 $nFinalInvoiceId	- Final Invoice ID			-
//- Ret-Values	:	keine (void)											-
//- created		:	30.07.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function LockFinalInvoice($aPostData, $nContractRefId, $nPricingId, $nFinalInvoiceId)
    {
        global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            DebugArray(
                $aPostData,
                "FinalInvoiceAddSave - ".__FUNCTION__." - ".__LINE__." - aPostData",
                DEBUG_LOGFILE
            );    // Debugausgabe des Arrays
            ProtocN("FinalInvoiceAdd: nContractRefId", $nContractRefId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            ProtocN("FinalInvoiceAdd: nPricingId", $nPricingId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            ProtocN("FinalInvoiceAdd: nFinalInvoiceId", $nFinalInvoiceId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        $sSqlInvoice = "	UPDATE 	InvoiceFinal
						SET		Issued		 = CURRENT_TIMESTAMP
			 					, Locked     = 1
						WHERE	ID  = ".$nFinalInvoiceId."
								AND PricingID = ".$nPricingId."
								AND ContractRefID = ".$nContractRefId."
					;";

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSqlInvoice);
            unset($db);

            if ($aDbResult == false) {
                ProtocN(
                    "FinalInvoiceAdd: Problems occurred when locking invoice",
                    $sSqlInvoice,
                    false,
                    __FUNCTION__,
                    __LINE__,
                    "Err.log"
                );
            }
        } else {
            ProtocN("FinalInvoiceAdd: sSqlInvoice", $sSqlInvoice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }
    } // LockFinalInvoice()


//---------------------------------------------------------------------------
//- Name		:	FinalInvoiceAddSave										-
//- Descript	:	Speichern der erfassten Final Invoice Details			-
//-																			-
//-																			-
//-	ACHTUNG:   SIEHE HINWEIS IM BESCHREIBUNG  HEADER		 				-
//-																			-
//-																			-
//- Args		:	(array)	 $aPostData			- POST Daten				-
//-					(int)	 $nContractRefId	- Contract Ref ID			-
//-					(int)	 $nPricingId		- Pricing Details Id		-
//- Ret-Values	:	(array)  $aMsg				- Fehlermessage				-
//- created		:	30.07.2015 - B. Fischer									-
//- change		:	16.10.2015 - B. Fischer									-
//-						MSSqlRealEscapeString() eingebunden					-
//-					 4.11.2015 - B. Fischer									-
//-						- Remarks werden direkt erfasst und nicht mehr aus	-
//-							Proposal uebernommen							-
//-					27.02.2018 - B. Fischer									-
//-						- Speichern der Felder 	EmbarkationPoint,			-
//-							DisembarkationPoint, BoardingDate, BoardingTime	-
//-							DropOffDate + DropOffTime eingebunden			-
//-					16.01.2019 - B. Fischer									-
//-						- $nTerm1, $nTerm2, $nTerm3 zugefuegt				-
//-					17.05.2019 - B. Fischer									-
//-						- PartialBillNr eingebunden							-
//-					22.10.2019 - B. Fischer									-
//-						- $sPaymentDue eingebunden							-
//-					 7.11.2019 - B. Fischer									-
//-						- Payment Due muss gefuellt sein (Pflichtfeld)		-
//-					10.02.2020 - B. Fischer									-
//-						- SendEmailAlert() eingebunden						-
//---------------------------------------------------------------------------

    function FinalInvoiceAddSave($aPostData, $nContractRefId, $nPricingId, $nFinalInvoiceId)
    {
        global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
        global $nPostCurrency;                                            // Globaler Postcomma Eintrag

        $aMsg = [];                                                // Fehlermessage
        $sMe = $_SESSION['whoiswho'];                                // User
        $nDefIdx = 1;                                                    // Default Index
        $nInvAdd = 0;                                                    // Add Invoice default aus
        $nPartialBillNr = 0;                                            // Partial Bill default 0
        $bInsert = false;

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            ProtocN("FinalInvoiceAdd: nContractRefId", $nContractRefId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            ProtocN("FinalInvoiceAdd: nPricingId", $nPricingId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            ProtocN("FinalInvoiceAdd: nFinalInvoiceId", $nFinalInvoiceId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            DebugArray(
                $aPostData,
                "FinalInvoiceAddSave - ".__FUNCTION__." - ".__LINE__." - aPostData",
                DEBUG_LOGFILE
            );    // Debugausgabe des Arrays
        }


//---
//- Einlesen und ueberpruefen der POST Daten
//---
        $sSecTeamPriceUp2Days = SecureInput(sqlPrepareNumber($aPostData['SecTeamPriceUp2Days']));
        $sFixCost = SecureInput(sqlPrepareNumber($aPostData['FixCost']));
        $sSecTeamMembersUsd24 = SecureInput(sqlPrepareNumber($aPostData['TeamPerDay']));
        $sTeamDays = SecureInput(sqlPrepareNumber($aPostData['TeamDays']));
        $sSecTeamStandByMemberUsd24 = SecureInput(sqlPrepareNumber($aPostData['StandbyPerDay']));
        $sStandbyDays = SecureInput(sqlPrepareNumber($aPostData['StandbyDays']));
        $sSecTeamSum = SecureInput(sqlPrepareNumber($aPostData['SecTeamTotal']));
        $sMobiliSum = SecureInput(sqlPrepareNumber($aPostData['MobiliTotal']));
        $sDemobiliSum = SecureInput(sqlPrepareNumber($aPostData['DemobiliTotal']));
        $sOther1Text = trim(SecureInput($aPostData['Other1Text']));
        $sOther1 = SecureInput(sqlPrepareNumber($aPostData['Other1']));
        $sOther2Text = trim(SecureInput($aPostData['Other2Text']));
        $sOther2 = SecureInput(sqlPrepareNumber($aPostData['Other2']));
        $sOther3Text = trim(SecureInput($aPostData['Other3Text']));
        $sOther3 = SecureInput(sqlPrepareNumber($aPostData['Other3']));
        $sOther4Text = trim(SecureInput($aPostData['Other4Text']));
        $sOther4 = SecureInput(sqlPrepareNumber($aPostData['Other4']));
        $sOtherSum = SecureInput(sqlPrepareNumber($aPostData['OtherSum']));
        $sFinalAddText1 = SecureInput($aPostData['FinalAddText1']);
        $sFinalAddSum1 = SecureInput(sqlPrepareNumber($aPostData['FinalAddSum1']));
        $sTaxExemption = trim(SecureInput($aPostData['TaxExemption']));
        $sTaxDutyText = trim(SecureInput($aPostData['TaxDutyText']));
        $sTaxDutyPercent = SecureInput(sqlPrepareNumber($aPostData['TaxDutyPercent']));
        $sTaxDutySum = SecureInput(sqlPrepareNumber($aPostData['TaxDutySum']));
        $sGrandTotal = SecureInput(sqlPrepareNumber($aPostData['GrandTotal']));
        $sRemarks = MSSqlRealEscapeString(SecureInput($aPostData['PricingRemarks']));
        $nPartialBillNr = SecureInput($aPostData['PartialBillNr']);
        $sPaymentDue = SecureInput($aPostData['PaymentDue']);

        $sEmbarkationPoint = SecureInput($aPostData['EmbarkationPoint']);
        $sDisembarkationPoint = SecureInput($aPostData['DisembarkationPoint']);
        $sBoardingDate = SecureInput($aPostData['BoardingDate']);
        $sBoardingTime = SecureInput($aPostData['BoardingTime']);
        $sDropOffDate = SecureInput($aPostData['DropOffDate']);
        $sDropOffTime = SecureInput($aPostData['DropOffTime']);

        $sSecTeamPriceUp2Days == "" ? $sSecTeamPriceUp2Days = 0 : "";

        $aPricing = GetPricingData($nContractRefId, $nPricingId);
        //DebugArray($aPricing, "FinalInvoiceAdd - ". __FUNCTION__ ." - ". __LINE__ ." - aPricing", DEBUG_LOGFILE);	// Debugausgabe des Arrays

        $nTerm1 = $aPricing[$nDefIdx]['TermsId1'] != "" && $aPricing[$nDefIdx]['TermsId1'] > 0 ? $aPricing[$nDefIdx]['TermsId1'] : 0;
        $nTerm2 = $aPricing[$nDefIdx]['TermsId2'] != "" && $aPricing[$nDefIdx]['TermsId2'] > 0 ? $aPricing[$nDefIdx]['TermsId2'] : 0;
        $nTerm3 = $aPricing[$nDefIdx]['TermsId3'] != "" && $aPricing[$nDefIdx]['TermsId3'] > 0 ? $aPricing[$nDefIdx]['TermsId3'] : 0;

        $nInvAdd = SecureInput(sqlPrepareNumber($aPostData['InvAdd']));

        if ($sPaymentDue == "")                                            // Payment Due nicht gefuellt
        {
            $aMsg['ERR'] = "Missing due date!";                            // Fehlerhinweis
            $aMsg['ID'] = $nFinalInvoiceId;                            // ID merken

            return $aMsg;                                                // zurueck mit Fehlerhinweis
        }

        if ($nInvAdd > 0) {
            $nPartialBillNr = GetPartialBillNr($nContractRefId, $nPricingId);
        }


//---
//- Final Invoice aendern
//---
        if (($nFinalInvoiceId == 0) ||                                    // Insert New FI
            ($nInvAdd == 1))                                            //	Invoice Add
        {
            $bInsert = true;
        }

        if ($bInsert == true) {
            $sSqlFinalInvoice = "	INSERT INTO InvoiceFinal
										(
											PricingID
											, ContractRefId
											, FixCost
											, SecTeamMembersUsd24
											, SecTeamDays
											, SecTeamStandByMemberUsd24
											, SecTeamStandbyDays
											, SecTeamSum
											, SecTeamPriceUp2Days
											, MobiliSum
											, DemobiliSum
											, Other1Text
											, Other1
											, Other2Text
											, Other2
											, Other3Text
											, Other3
											, Other4Text
											, Other4
											, OtherSum
											, FinalAddText1
											, FinalAddSum1
											, TaxExemption
											, TaxDutyText
											, TaxDutyPercent
											, TaxDutySum
											, GrandTotal
											, PricingDate
											, PaymentDue
											, UserId
											, Remarks
											, TermsCondition
											, TermsId1
											, TermsId2
											, TermsId3
											, TermsChanged
											, EmbarkationPoint
											, DisembarkationPoint
											, BoardingDateTime
											, DropOffDateTime
											, PartialBillNr
										)
										VALUES
										(
											".$nPricingId."
											, ".$nContractRefId."
											, ".$sFixCost."
											, ".$sSecTeamMembersUsd24."
											, ".$sTeamDays."
											, ".$sSecTeamStandByMemberUsd24."
											, ".$sStandbyDays."
											, ".$sSecTeamSum."
											, ".$sSecTeamPriceUp2Days."
											, ".$sMobiliSum."
											, ".$sDemobiliSum."
											, '".$sOther1Text."'
											, ".$sOther1."
											, '".$sOther2Text."'
											, ".$sOther2."
											, '".$sOther3Text."'
											, ".$sOther3."
											, '".$sOther4Text."'
											, ".$sOther4."
											, ".$sOtherSum."
											, '".$sFinalAddText1."'
											, ".$sFinalAddSum1."
											, '".$sTaxExemption."'
											, '".$sTaxDutyText."'
											, ".$sTaxDutyPercent."
											, ".$sTaxDutySum."
											, ".$sGrandTotal."
											, CURRENT_TIMESTAMP
											, '".$sPaymentDue."'
											, ".$_SESSION['myid']."
											, '".$sRemarks."'
											, '".$aPricing[$nDefIdx]['TermsCondition']."'
											, ".$nTerm1."
											, ".$nTerm2."
											, ".$nTerm3."
											, 0
											, '".$sEmbarkationPoint."'
											, '".$sDisembarkationPoint."'
											, ".sqlPrepareDate($sBoardingDate, $sBoardingTime)."
											, ".sqlPrepareDate($sDropOffDate, $sDropOffTime)."
											, ".$nPartialBillNr."
										)
							;";                                        // Query String
        } else                                                            // Update FI
        {
            $sSqlFinalInvoice = "	UPDATE 	InvoiceFinal
								SET		SecTeamPriceUp2Days				= ".$sSecTeamPriceUp2Days."
										, FixCost						= ".$sFixCost."
										, SecTeamMembersUsd24			= ".$sSecTeamMembersUsd24."
										, SecTeamDays					= ".$sTeamDays."
										, SecTeamStandByMemberUsd24		= ".$sSecTeamStandByMemberUsd24."
										, SecTeamStandbyDays			= ".$sStandbyDays."
										, SecTeamSum					= ".$sSecTeamSum."
										, MobiliSum						= ".$sMobiliSum."
										, DemobiliSum					= ".$sDemobiliSum."
										, Other1Text					= '".$sOther1Text."'
										, Other1						= ".$sOther1."
										, Other2Text					= '".$sOther2Text."'
										, Other2						= ".$sOther2."
										, Other3Text					= '".$sOther3Text."'
										, Other3						= ".$sOther3."
										, Other4Text					= '".$sOther4Text."'
										, Other4						= ".$sOther4."
										, OtherSum						= ".$sOtherSum."
										, FinalAddText1					= '".$sFinalAddText1."'
										, FinalAddSum1					= ".$sFinalAddSum1."
										, TaxExemption					= '".$sTaxExemption."'
										, TaxDutyText					= '".$sTaxDutyText."'
										, TaxDutyPercent				= ".$sTaxDutyPercent."
										, TaxDutySum					= ".$sTaxDutySum."
										, GrandTotal					= ".$sGrandTotal."
										, PrincingDateChange			= CURRENT_TIMESTAMP
										, PaymentDue					= '".$sPaymentDue."'
										, UserIdLastChange				= ".$_SESSION['myid']."
										, Remarks						= '".$sRemarks."'
										, EmbarkationPoint				= '".$sEmbarkationPoint."'
										, DisembarkationPoint			= '".$sDisembarkationPoint."'
										, BoardingDateTime				= ".sqlPrepareDate(
                    $sBoardingDate,
                    $sBoardingTime
                )."
										, DropOffDateTime				= ".sqlPrepareDate(
                    $sDropOffDate,
                    $sDropOffTime
                )."
										, PartialBillNr					= ".$nPartialBillNr."

								WHERE	ID 	  							= ".$nFinalInvoiceId."
										AND PricingID					= ".$nPricingId."
										AND ContractRefID				= ".$nContractRefId."
						;";                                            // Query String
            //ProtocN("FinalInvoiceAdd: sSqlFinalInvoice", $sSqlFinalInvoice, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        if ($bSqlExecAUS == false) {
            $db = new db();                                        // Neues DB Object
            $aDbResult = $db->execute($sSqlFinalInvoice);                // Query
            $aMsg['ID'] = $bInsert == true ? $db->insert_id() : $nFinalInvoiceId;    // Id merken
            unset($db);                                                    // DB Object zerstoeren

            if ($aDbResult == false)                                    // Fehler beim Speichern aufgetreten
            {
                ProtocN(
                    "FinalInvoiceAdd: Problems occurred when saving",
                    $sSqlFinalInvoice,
                    false,
                    __FUNCTION__,
                    __LINE__,
                    "Err.log"
                );
                $aMsg['ERR'] = "FinalInvoiceAdd: Problems occurred when saving <br>";
            } else                                                        // Speichern OK
            {
// Mail versenden
                $aAddArgs = [];                                    // Argumentenarray anlegen
                $aAddArgs['InvoiceId'] = $aMsg['ID'];                    // Invoice Id -> array
                SendEmailAlert(
                    19,
                    $nContractRefId,
                    "",
                    "",
                    __FUNCTION__,
                    __LINE__,
                    $aAddArgs
                ); // 19 = Invoice Change - Info mail -> Operations
            }
        } else {
            ProtocN(
                "FinalInvoiceAdd: sSqlFinalInvoice",
                $sSqlFinalInvoice,
                false,
                __FUNCTION__,
                __LINE__,
                DEBUG_LOGFILE
            );
        }

        return $aMsg;
    } // FinalInvoiceAddSave()


//---------------------------------------------------------------------------
//- Name		:	GetContractData											-
//- Descript	:	Contract Daten aus DB lesen								-
//- Args		:	(int)	 $nContractRefId	- Contract Ref ID			-
//- Ret-Values	:	(array)  $aContractData		- Array mit Contract Daten	-
//- created		:	29.07.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetContractData($nContractRefId)
    {
        $sSql = "	SELECT		c.*
							, cbd.BoardingPoint								AS	Embarkation
							, cbd.DropOffPoint								AS	Disembarkation
							, lu.UserName									AS	UserName
							, lc.ImageFile									AS	ImageFile
							, DATE_FORMAT(cbd.BoardingEta, '%d.%m.%Y')		AS	BoardingDate
							, DATE_FORMAT(cbd.BoardingEta, '%H:%i')			AS	BoardingTime
							, DATE_FORMAT(cbd.DropOffEta, '%d.%m.%Y')		AS	DropOffDate
							, DATE_FORMAT(cbd.DropOffEta, '%H:%i')			AS	DropOffTime

				FROM		Contracts										AS	c
				LEFT JOIN	ContractBoardingDropoff							AS	cbd	ON	cbd.ContractRefID = c.ID
				LEFT JOIN	lov_clients										AS	lc	ON	lc.ID = c.fk_pmsc
				LEFT JOIN	lov_user										AS	lu	ON	lu.User_ID = c.UserID
				WHERE		c.ID = ".$nContractRefId."
			;";
        //ProtocN("FinalInvoiceAdd: sSql",  $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aContractData = $db->GetDBAssoc($sSql);
        unset($db);

        return $aContractData;
    } // GetContractData()


//---------------------------------------------------------------------------
//- Name		:	GetInvoiceData											-
//- Descript	:	Pricing Daten aus DB holen								-
//- Args		:	(int) 	$nContractRefId	- Contract Ref Id				-
//-					(int) 	$nPricingId		- Pricing Id					-
//- Ret-Values	:	(array) $aPrincing		- Pricing Daten aus DB			-
//- created		:	29.07.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetInvoiceData($nFinalInvoiceId)
    {
        $aPricings = [];

        $sSql = "	SELECT 		fi.*
							, fi.SecTeamMembersUsd24						AS	TeamPerDay
							, fi.SecTeamStandByMemberUsd24					AS	StandbyPerDay
							, fi.SecTeamSum									AS	SecTeamTotal
							, fi.MobiliSum									AS	MobiliTotal
							, fi.DemobiliSum								AS	DemobiliTotal
							, DATE_FORMAT(fi.PricingDate, '%d.%m.%Y')		AS	PricingDate
							, DATE_FORMAT(fi.BoardingDateTime, '%d.%m.%Y')	AS	BoardingDate
							, DATE_FORMAT(fi.BoardingDateTime, '%H:%i')		AS	BoardingTime
							, DATE_FORMAT(fi.DropOffDateTime, '%d.%m.%Y')	AS	DropOffDate
							, DATE_FORMAT(fi.DropOffDateTime, '%H:%i')		AS	DropOffTime

				FROM 		InvoiceFinal 									AS	fi
				WHERE 		fi.ID = ".$nFinalInvoiceId."
			;";
        //ProtocN("FinalInvoiceAdd: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aPricings = $db->GetDBAssoc($sSql);
        unset($db);

        return $aPricings;
    } // GetInvoiceData()


//---------------------------------------------------------------------------
//- Name		:	GetPartialBillNr										-
//- Descript	:	Partial Bill Nr (Teilrechnung) aus der DB ermitteln		-
//- Args		:	(int) 	$nContractRefId	- Contract Ref Id				-
//-					(int) 	$nPricingId		- Pricing Id					-
//- Ret-Values	:	(int)	$nPartialBillNr	- Neue Partial Bill Nr			-
//- created		:	17.05.2019 - B. Fischer									-
//- change		:	20.04.2020 - B. Fischer									-
//-						- Varchar Wert zu INT gecastet						-
//---------------------------------------------------------------------------

    function GetPartialBillNr($nContractRefId, $nPricingId)
    {
        $nPartialBillNr = 0;

        $sSql = "	SELECT		MAX(CAST(PartialBillNr AS SIGNED)) AS PartialBillNr
				FROM		InvoiceFinal
				WHERE		ContractRefID = ".$nContractRefId."
							AND PricingID = ".$nPricingId."
			;";
        //ProtocN("LIB: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDbData = $db->GetSqlValue($sSql, $nPartialBillNr);
        unset($db);

        $nPartialBillNr++;

        return $nPartialBillNr;
    } // GetPartialBillNr()


//---------------------------------------------------------------------------
//- Name		:	GetPricingData											-
//- Descript	:	Pricing Daten aus DB holen								-
//- Args		:	(int) 	$nContractRefId	- Contract Ref Id				-
//-					(int) 	$nPricingId		- Pricing Id					-
//- Ret-Values	:	(array) $aPrincing		- Pricing Daten aus DB			-
//- created		:	29.07.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetPricingData($nContractRefId, $nPricingId)
    {
        $aPricings = [];

        $sSql = "	SELECT 		cp.*
							, cp.SecTeamMembersUsd24					AS	TeamPerDay
							, cp.SecTeamStandByMemberUsd24				AS	StandbyPerDay
							, cp.SecTeamSum								AS	SecTeamTotal
							, cp.MobiliSum								AS	MobiliTotal
							, cp.DemobiliSum							AS	DemobiliTotal
							, DATE_FORMAT(cp.PricingDate, '%d.%m.%Y')	AS	PricingDate
				FROM 		ContractPricing								AS cp
				WHERE 		cp.ContractRefID = ".$nContractRefId."
							AND cp.ID = ".$nPricingId."
			;";
        //ProtocN("ContractPricing: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aPricings = $db->GetDBAssoc($sSql);
        unset($db);

        return $aPricings;
    } // GetPricingData()


//---------------------------------------------------------------------------
//- Name		:	IsContractConcluded										-
//- Descript	:	Conclude Status des Contractes ermitteln				-
//-						Zur Ueberpruefung, ob der Contract zwischenzeitlich	-
//-						concluded wurde und Proposal nicht mehr geaendert	-
//-						werden darf.										-
//- Args		:	(int) $nContractRefId	- Contract Ref ID				-
//- Ret-Values	:	(bool $bConcluded		- true = concluded				-
//- created		:	29.07.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function IsContractConcluded($nContractRefId)
    {
        $nDefIdx = 1;
        $bConcluded = false;

        $sSql = "SELECT ConcludedByPmsc, ConcludedBySo FROM Contracts WHERE ID = ".$nContractRefId.";";
        //ProtocN("FinalInvoiceAdd: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aStatus = $db->GetDBAssoc($sSql);
        unset($db);

        if (($aStatus[$nDefIdx]['ConcludedByPmsc'] != "") ||
            ($aStatus[$nDefIdx]['ConcludedBySo'] != "")) {
            $bConcluded = true;
        }

        return $bConcluded;
    } // IsContractConcluded()


?>