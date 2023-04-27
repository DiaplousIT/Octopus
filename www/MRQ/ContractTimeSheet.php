<?php

//---------------------------------------------------------------------------
//- Name	:	ContractTimeSheet.php										-
//- Descript:	Contract Time Sheet Erfassung								-
//- created	:	22.10.2013 - B. Fischer										-
//- change	:	23.10.2013 - B. Fischer										-
//-					- JS File ContractTimeSheet.js eingebunden				-
//-					- SelectTsType()				zugefuegt				-
//-					- UnlockTimeSheet()				zugefuegt				-
//-				28.10.2013 - B. Fischer										-
//-					- UnlockTimeSheet()				geaendert				-
//-				29.10.2013 - B. Fischer										-
//-					- PrintDiv()					eingebunden				-
//-				 4.11.2013 - B. Fischer										-
//-					- SaveTimeSheet()				geaendert				-	
//-					- TimeSheetOut()				geaendert				-
//-					- GetPricingIdByContractId()	zugefuegt				-
//-				 6.11.2013 - B. Fischer										-
//-					- TimeSheetOut()				geaendert				-
//-					- SaveTimeSheet()				geaendert				-
//-				 7.11.2013 - B. Fischer										-
//-					- TimeSheetOut()				geaendert				-
//-				 8.11.2013 - B. Fischer										-
//-					- PrintDiv("EmptyTimeSheet")	zugefuegt				-
//-						JS download Funktion oeffnet kein statisches File	-
//-						mehr, sondern erzeugt ein leeres PDF Dokument		- 
//-				13.12.2013 - B. Fischer										-
//-					- GetExtensionSymbol() Ausgelagert nach -> LIB			-
//-				18.06.2014 - B. Fischer										-
//-					- TimeSheetOut()				geaendert				-
//-				16.09.2014 - B. Fischer										-
//-					- JS:ComputeHours()	ueberarbeitet						-
//-				21.10.2014 - B. Fischer										-
//-					- JS:ContractTimeSheetDos()		geaendert				-
//-							Button FinalInvoice zugefuegt					-
//-				22.10.2014 - B. Fischer										-
//-					- JS:DisableButton() zugefuegt							-
//-					- TimeSheetOut()				geaendert				-
//-				 3.11.2014 - B. Fischer										-
//-					- JS:AddTimeSheetRow()		neu Aufgebaut				-
//-					- JS:ComputeHours()		geaendert 						-
//-											(Zeitreihenfolge pruefen)		-
//-					- JS:ComputeTime()		Fehlerhinweis bei Minuszeit		-
//-				10.11.2014 - B. Fischer										-
//-					- LockContract()				zugefuegt				-
//-					- JS:isMESZ()					zugefuegt				-
//-																			-
//-				14.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    TimeSheetOut();
    GetPricingIdByContractId();
    GetUploadedTimesheets();
    LockContract();
    SelectTsType();
    SaveTimeSheet();
    UnlockTimeSheet();
    */

    require_once('lib/constant.php');                                // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                    // Lib Funktionen
    require_once('lib/functions.php');                                    // Lib Funktionen

    require_once('lib/PrintDivFunctions.php');                            // Lib Funktionen Print
    require_once('lib/fpdf/fpdf.php');
    require_once('lib/fpdi/fpdi.php');
    require_once('lib/cl_PrintDivPdf.php');                            // Klasse PDF fuer Print Details

    $bSqlExecAUS = false;                                                // speichern der Datensaetze (Global)

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
    $aBerechtigung = $_SESSION['Auth'];                            // Berechtigungsarray
    $nMenuID = $_GET['B'];                                    // MenuID
    $nBerID = -1;                                            // BerechtigungsID
    $sName = "ContractTimeSheet";                            // Name HTML Funktion
    $sJSFileName = "ContractTimeSheet";                            // JavaScript File
    $sBodyJSFileName = "wz_tooltip";                                    // JavaScript File
    $sHelpFile = "ContractTimeSheet";                            // Hilfedatei
    $sOriginalFile = basename(__FILE__);                            // Original Filename
    $sMode = $_GET['mode'];                                // Modus uebernehmen
    $nContractRefId = $_GET['key'];                                    // Contract ID
    $sTitle = "Contract time sheet";                        // Fenstertitel
    $bBack = true;                                            // Ruecksprung / close
    $bExport = false;                                        // Export -> csv File
    $bDeb = false;                                        // Debugschalter
    $sMsg = "";                                            // Fehlernachrichten
    $nClientId = 0;                                            // Client ID
    $nDefIdx = 1;                                            // Default Index
    $nLock = 0;                                            // Timesheet locked


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }


//---
//- Userdaten festhalten
//---
    $aUserData = GetUserDetailsByUserId($_SESSION['UID']);                // Userdaten in Array ablegen
    $sRoleID = $_SESSION['Role'];                                    // Role ID merken

    if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '') {
        $nReederID = $aUserData[$nDefIdx]['fk_company'];
    }
    $nClientId = $nReederID;


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['li']) && $_GET['li'] != "" ? $nList = $_GET['li'] : $nList = 0;
    isset($_GET['CRep']) && $_GET['CRep'] != "" ? $nBack2Report = $_GET['CRep'] : $nBack2Report = "0";

    $aTmpArg['li'] = $nList;
    $aTmpArg['nContractRefId'] = $nContractRefId;
    $aTmpArg['CoId'] = GetContractIdByContractDbId($nContractRefId);
    $aTmpArg['Back2Report'] = $nBack2Report;
    $aTmpArg['NoEdit'] = 0;

    switch ($sMode) {
        case "download":
            PrintDiv("EmptyTimeSheet", $aTmpArg);
            break;

        case "Lock":
            $sMsg = SaveTimeSheet($_POST);

            if ($sMsg == "") {
                LockContract($nContractRefId);
            }
            $nLock = 1;
            $aTmpArg['NoEdit'] = 1;
            break;

        case "print":
            PrintDiv("TimeSheet", $aTmpArg);
            break;

        case "save":
            $sMsg = SaveTimeSheet($_POST);
            break;

        case "UnLock":
            $sMsg = UnlockTimeSheet($nContractRefId);
            break;
    } // switch


//---
//- JavaScript
//---
    $sJs = "
			//var nLfdTsLine = 2;

			function TimeSheetUnload(sBack)
			{
				sBack == '' ? sBack = 0 : '';

				window.opener.document.data.action='Contracts.php?B=".$nMenuID."&li=".$nList."&CRep='+sBack+'&cl=0&p=1&CoId=".$nContractRefId."&l=".$nLock."';	// Refresh des Opener Windows
				window.opener.document.data.submit();

				if (OpFI && !OpFI.closed) 
				{
					OpFI.close();
				}

				window.close();										// Fenster schliessen
			}


		";

//---
//- HTML Ausgabe
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);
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
        100,
        $aTmpArg
    );
    TimeSheetOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sOriginalFile,
        $sMode,
        $_POST,
        $nContractRefId,
        $sRoleID,
        $nList,
        $aTsType
    );


//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);                                                // HTML Bodyende (lib)
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	TimeSheetOut											-
//- Descript	:	Time Sheet Formular anzeigen							-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Programm Name				-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(string) $sMode				- Modus						-
//-					(array)	 $aPostData			- POST Daten				-
//-					(int) 	 $nContractRefId	- Contract Referenz ID		-
//-					(string) $sRoleID			- Role ID					-
//-					(int)	 $nList				- Listentyp					-
//-					(array)	 $aTsType			- Time Sheet Type Array		-
//- Ret-Values	:	(string) $sSymbol		- Image mit Link				-
//- created		:	22.10.2013 - B. Fischer									-
//- change		:	 4.11.2013 - B. Fischer									-
//-						- Date + Time Formatvorgabe in Header anzeigen		-
//-						- GetPmscPortDataByContractId() eingebunden			-
//-						- GetPricingDetails()	eingebunden					-
//-						- Pers Anzahl, From + To aus Contract nehmen, nicht	-
//-							mehr editierbar									-
//-						- Spaltenposition von Type + Comment getauscht		-
//-					 6.11.2013 - B. Fischer									-
//-						- TsHours eingebunden								-
//-					 7.11.2013 - B. Fischer									-
//-						- Timesheet Tabelle 2zeilig + Leerzeile				-
//-					18.06.2014 - B. Fischer									-
//-						- individueller Starting Point eingebunden			-
//-					22.10.2014 - B. Fischer									-
//-						- FinalInvoice Button eingebunden					-
//-						- GetFinalInvoiceIdByContractRefId() eingebunden	-
//-						- JS:Disable Button() eingebunden					-
//---------------------------------------------------------------------------

    function TimeSheetOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sOriginalFile,
        $sMode,
        $aPostData,
        $nContractRefId,
        $sRoleID,
        $nList,
        $aTsType
    ) {
        $sValueClass = null;
        $nDefIdx = 1;                                                // Default Index
        $nAnzTabs = 10;                                                // Anzahl Tab Spalten
        $bReadOnly = true;                                                // Default = Lesemodus

        $sMode == "edit" ? $bReadOnly = false : $bReadOnly = true;
        $bReadOnly == true ? $sReadOnly = "readonly='readonly'" : $sReadOnly = "";
        $bReadOnly == true ? $sValueClass .= " background_inactive" : "";

        $aTsData = GetTimeSheetData($nContractRefId);                    // Time Sheet Daten aus DB holen
        $aBoardingData = GetPmscPortDataByContractId($nContractRefId);    // Boarding Data aus DB holen
        $aPricingData = GetPricingDetails(
            $nContractRefId,
            GetPricingIdByContractId($nContractRefId)
        );     // Pricing Data aus DB holen

        //DebugArray($aTsData, "ContractTimeSheet - ". __FUNCTION__ ." - ". __LINE__ ." - aTsData");	// Debug Ausgabe
        //DebugArray($aBoardingData, "aBoardingData");					// Debug Ausgabe
        //DebugArray($aPricingData, "aPricingData");					// Debug Ausgabe

        HtmlSubTableStart(
            $nAnzTabs,
            "width_100pr",
            "border:dotted black 1px;",
            "",
            "TimeSheets"
        );    // TimeSheets oeffnen
        HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");                    // Leere Spalte (format)
        HtmlMakeInputField("crid", "hidden", "", $nContractRefId, true, "", "", "", 1);


//---
//- Personenanzahl
//---
        $nPersAnz = $aPricingData[$nDefIdx]['SecTeamLeaderUsd24Anz'] + $aPricingData[$nDefIdx]['SecTeamMembersUsd24Anz'];
        HtmlTrOpen();                                                    // TR oeffnen
        echo "<TD class='ohne_rahmen text_norm' colspan='".$nAnzTabs."'><STRONG>Time sheet</STRONG> of the security team of \n";
        echo "<input class='background_inactive width_20px' style='text-align:center;' readonly='readonly' type='text' id='PersAnz' name='PersAnz' value='".$nPersAnz."' maxlength='2' title='PersAnz'>\n";
        echo " persons</TD>\n";
        HtmlTrClose();                                                    // TR schliessen


//---
//- Contract Header
//---
        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("MV: ".GetShipnameByContractId($nContractRefId), "ohne_rahmen text_bold", "", 2);
        HtmlMakeLabel("From: ", "ohne_rahmen text_bold", "text-align:right;", 1);
        HtmlMakeInputField(
            "From",
            "text",
            "",
            $aBoardingData[$nDefIdx]['BoardingPoint'],
            true,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'"
        );
        HtmlMakeLabel("To: ", "ohne_rahmen text_bold", "text-align:right;", 1);
        HtmlMakeInputField(
            "To",
            "text",
            "",
            $aBoardingData[$nDefIdx]['DropOffPoint'],
            true,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'"
        );
        HtmlMakeLabel("Contract: ".GetContractIdByContractDbId($nContractRefId), "ohne_rahmen text_bold", "", 4);
        HtmlTrClose();                                                    // TR schliessen


//---
//- Infotext
//---
        HtmlTrOpen();                                                    // TR oeffnen
        $sInfoText = "Please record any change in the prior activity. This document shall serve as binding evidence for issuing the final service invoice.";
        HtmlMakeLabel($sInfoText, "ohne_rahmen text_bold", "", $nAnzTabs);
        HtmlTrClose();                                                    // TR schliessen


//---
//- Tabellen Header
//---
        HtmlTrOpen();                                                    // TR oeffnen
        HtmlSubTableStart(
            $nAnzTabs,
            "width_100pr",
            "border:dotted black 1px;",
            "",
            "TimeSheetTab"
        );    // TimeSheet Tab oeffnen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlLeerTd(1, "width_60px ohne_rahmen contract_info_bg");
        HtmlMakeLabel("Place", "width_100px ohne_rahmen text_bold contract_info_bg");
        HtmlMakeLabel("Date local<br>(dd.mm.YYYY)", "width_70px  ohne_rahmen text_bold contract_info_bg");
        HtmlMakeLabel("Time local<br>(hh:mm)", "width_70px  ohne_rahmen text_bold contract_info_bg");
        HtmlMakeLabel("Date GMT<br>(dd.mm.YYYY)", "width_70px  ohne_rahmen text_bold contract_info_bg");
        HtmlMakeLabel("Time GMT<br>(hh:mm)", "width_70px  ohne_rahmen text_bold contract_info_bg");
        HtmlMakeLabel("hours<br>(hh:mm)", "width_40px  ohne_rahmen text_bold contract_info_bg");
        HtmlMakeLabel("Status", "width_70px  ohne_rahmen text_bold contract_info_bg");
        HtmlMakeLabel("Comment", "width_100px ohne_rahmen text_bold contract_info_bg");
        HtmlLeerTd(1, "width_40px ohne_rahmen text_bold contract_info_bg");
        HtmlTrClose();                                                    // TR schliessen


//---
//- Tabellen Daten
//---
        echo "<script type='text/javascript'> var aTsType = ".json_encode($aTsType, JSON_THROW_ON_ERROR)."; </script>";
        $nAnzTsData = is_countable($aTsData) ? count($aTsData) : 0;

        if ($nAnzTsData > 1)                                            // Wenn bereits Daten vorhanden sind
        {
            $bFirst = true;

            $sMaxTsKey = "";
            $sSqlTsKey = "SELECT MAX(TsKey) FROM ContractTimeSheets WHERE ContractRefId = ".$nContractRefId.";";
            //ProtocN("ContractTimeSheet: sSqlTsKey", $sSqlTsKey, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $db = new db();
            $aDummy = $db->GetSqlValue($sSqlTsKey, $sMaxTsKey);
            unset($db);

            echo "<script type='text/javascript'> var nTsKey = ".$sMaxTsKey."; </script>";
            echo "<script type='text/javascript'> var nLfdTsLine = ".((($nAnzTsData - 1) * 2) + 1)."; </script>";

            foreach ($aTsData AS $nTsKey => $aTsEntry) {
                $sTsDateGmt = $aTsEntry['TsDateGmt'] == "01.01.1900" ? "" : $aTsEntry['TsDateGmt'];
                $TsDateLocal = $aTsEntry['TsDateLocal'] == "01.01.1900" ? "" : $aTsEntry['TsDateLocal'];


//---
//- Timesheet FROM Zeile
//---
                HtmlTrOpen();                                            // TR oeffnen

                if ($aTsEntry['TsKey'] == 1) {
                    HtmlMakeLabel("From", "width_60px ohne_rahmen text_bold contract_info_bg");
                    HtmlMakeInputField(
                        "Place[".$aTsEntry['TsKey']."]",
                        "text",
                        "width_120px",
                        $aTsEntry['TsPlace'],
                        $bReadOnly,
                        "",
                        "",
                        "",
                        1,
                        "class='ohne_rahmen'"
                    );
                    HtmlMakeInputField(
                        "DateLocal[".$aTsEntry['TsKey']."]",
                        "text",
                        "width_70px",
                        $TsDateLocal,
                        $bReadOnly,
                        "",
                        "",
                        "",
                        1,
                        "class='ohne_rahmen'"
                    );
                    HtmlMakeInputField(
                        "TimeLocal[".$aTsEntry['TsKey']."]",
                        "text",
                        "width_40px",
                        $aTsEntry['TsTimeLocal'],
                        $bReadOnly,
                        "",
                        "",
                        "",
                        1,
                        "class='ohne_rahmen'"
                    );
                    HtmlMakeInputField(
                        "DateGmt[".$aTsEntry['TsKey']."]",
                        "text",
                        "width_70px",
                        $sTsDateGmt,
                        $bReadOnly,
                        "",
                        "",
                        "",
                        1,
                        "class='ohne_rahmen'"
                    );
                    HtmlMakeInputField(
                        "TimeGmt[".$aTsEntry['TsKey']."]",
                        "text",
                        "width_40px",
                        $aTsEntry['TsTimeGmt'],
                        $bReadOnly,
                        "",
                        "",
                        "",
                        1,
                        "class='ohne_rahmen'"
                    );
                    HtmlMakeInputField("Type[1]", "hidden", "", "0", true, "", "", "", 1);
                    HtmlLeerTd(($nAnzTabs - 7), "width_40px ohne_rahmen text_norm");
                } else {
                    if ($bFirst == false) {
                        HtmlMakeLabel("From", "width_60px ohne_rahmen text_bold contract_info_bg");
                        HtmlMakeLabel($sFromPlace, "width_120px ohne_rahmen text_norm");
                        HtmlMakeLabel($sFromDateLocal, "width_70px ohne_rahmen text_norm");
                        HtmlMakeLabel($sFromTimeLocal, "width_40px ohne_rahmen text_norm");
                        HtmlMakeLabel($sFromDateGmt, "width_70px ohne_rahmen text_norm");
                        HtmlMakeLabel($sFromTimeGmt, "width_40px ohne_rahmen text_norm");
                        HtmlLeerTd(($nAnzTabs - 5), "width_40px ohne_rahmen text_norm");
                    }
                }
                HtmlTrClose();                                            // TR schliessen


//---
//- Timesheet Erfassung Zeile
//---
                if ($aTsEntry['TsKey'] > 1) {
                    HtmlTrOpen();                                        // TR oeffnen
                    HtmlMakeLabel("Until / to", "width_60px ohne_rahmen text_bold contract_info_bg");
                    HtmlMakeInputField(
                        "Place[".$aTsEntry['TsKey']."]",
                        "text",
                        "width_120px",
                        $aTsEntry['TsPlace'],
                        $bReadOnly,
                        "",
                        "",
                        "",
                        1,
                        "class='ohne_rahmen'"
                    );
                    HtmlMakeInputField(
                        "DateLocal[".$aTsEntry['TsKey']."]",
                        "text",
                        "width_70px",
                        $TsDateLocal,
                        $bReadOnly,
                        "",
                        "",
                        "",
                        1,
                        "class='ohne_rahmen'"
                    );
                    HtmlMakeInputField(
                        "TimeLocal[".$aTsEntry['TsKey']."]",
                        "text",
                        "width_40px",
                        $aTsEntry['TsTimeLocal'],
                        $bReadOnly,
                        "",
                        "",
                        "",
                        1,
                        "class='ohne_rahmen'"
                    );
                    HtmlMakeInputField(
                        "DateGmt[".$aTsEntry['TsKey']."]",
                        "text",
                        "width_70px",
                        $sTsDateGmt,
                        $bReadOnly,
                        "",
                        "",
                        "onchange=\"javascript:CheckDatum(this.value, this);ComputeHours(this, '".$sMaxTsKey."', ".($nAnzTsData * 3).");\"",
                        1,
                        "class='ohne_rahmen'"
                    );
                    HtmlMakeInputField(
                        "TimeGmt[".$aTsEntry['TsKey']."]",
                        "text",
                        "width_40px",
                        $aTsEntry['TsTimeGmt'],
                        $bReadOnly,
                        "",
                        "",
                        "onchange=\"javascript:CheckZeit(this.value, this);ComputeHours(this, '".$sMaxTsKey."', ".($nAnzTsData * 3).");\"",
                        1,
                        "class='ohne_rahmen'"
                    );
                    HtmlMakeInputField(
                        "Hours[".$aTsEntry['TsKey']."]",
                        "text",
                        "width_40px",
                        $aTsEntry['TsHours'],
                        true,
                        "",
                        "",
                        "",
                        1,
                        "class='ohne_rahmen'"
                    );

                    if ($bReadOnly == false) {
                        SelectTsType($aTsType, $aTsEntry['TsKey'], $aTsEntry['TsType']);
                    } else {
                        HtmlMakeInputField(
                            "Type[".$aTsEntry['TsKey']."]",
                            "text",
                            "width_70px",
                            $aTsType[$aTsEntry['TsType']],
                            $bReadOnly,
                            "",
                            "",
                            "",
                            1,
                            "class='ohne_rahmen'"
                        );
                    }

                    HtmlMakeInputField(
                        "Comment[".$aTsEntry['TsKey']."]",
                        "text",
                        "width_150px",
                        $aTsEntry['TsComment'],
                        $bReadOnly,
                        "",
                        "",
                        "",
                        1,
                        "class='ohne_rahmen'"
                    );

                    if (($bReadOnly == false) && ($nTsKey == 2)) {
                        //ProtocN("ContractTimeSheet: bReadOnly", $bReadOnly, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                        //ProtocN("ContractTimeSheet: nTsKey", $nTsKey, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                        HtmlMakeInputField(
                            "TimeSheetButton",
                            "button",
                            "width_40px button_border",
                            "add",
                            true,
                            "",
                            "",
                            "onclick=\"javascript:AddTimeSheetRow(this, '".(($nAnzTsData * 3) - 1)."');\"",
                            1,
                            "class='ohne_rahmen'"
                        ); //". (($nAnzTsData / 2) * 3) ."
                    } else {
                        HtmlLeerTd(1, "width_40px ohne_rahmen text_bold");
                    }

                    HtmlTrClose();                                        // TR schliessen

                    $sFromPlace = $aTsEntry['TsPlace'];
                    $sFromDateLocal = $TsDateLocal;
                    $sFromTimeLocal = $aTsEntry['TsTimeLocal'];
                    $sFromDateGmt = $sTsDateGmt;
                    $sFromTimeGmt = $aTsEntry['TsTimeGmt'];
                    $bFirst = false;
                }
            } // foreach
        } else {
            HtmlTrOpen();                                                // TR oeffnen
            HtmlMakeLabel("From", "width_60px ohne_rahmen text_bold contract_info_bg");
            HtmlMakeInputField(
                "Place[1]",
                "text",
                "width_120px",
                "Starting Point",
                $bReadOnly,
                "",
                "",
                "",
                1,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField(
                "DateLocal[1]",
                "text",
                "width_70px",
                "",
                $bReadOnly,
                "",
                "",
                "onchange=\"javascript:CheckDatum(this.value, this);\"",
                1,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField(
                "TimeLocal[1]",
                "text",
                "width_40px",
                "",
                $bReadOnly,
                "",
                "",
                "onchange=\"javascript:CheckZeit(this.value, this);\"",
                1,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField(
                "DateGmt[1]",
                "text",
                "width_70px",
                "",
                $bReadOnly,
                "",
                "",
                "onchange=\"javascript:CheckDatum(this.value, this);ComputeHours(this, 0, 2);\"",
                1,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField(
                "TimeGmt[1]",
                "text",
                "width_40px",
                "",
                $bReadOnly,
                "",
                "",
                "onchange=\"javascript:CheckZeit(this.value, this);ComputeHours(this, 0, 2);\"",
                1,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField("Type[1]", "hidden", "", "0", true, "", "", "", 1);
            HtmlLeerTd(($nAnzTabs - 6), "width_40px ohne_rahmen text_norm");
            HtmlTrClose();                                                // TR schliessen

            HtmlTrOpen();                                                // TR oeffnen
            HtmlMakeLabel("Until / to", "width_60px ohne_rahmen text_bold contract_info_bg");
            HtmlMakeInputField("Place[2]", "text", "width_120px", "", $bReadOnly, "", "", "", 1, "class='ohne_rahmen'");
            HtmlMakeInputField(
                "DateLocal[2]",
                "text",
                "width_70px",
                "",
                $bReadOnly,
                "",
                "",
                "onchange=\"javascript:CheckDatum(this.value, this);\"",
                1,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField(
                "TimeLocal[2]",
                "text",
                "width_40px",
                "",
                $bReadOnly,
                "",
                "",
                "onchange=\"javascript:CheckZeit(this.value, this);\"",
                1,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField(
                "DateGmt[2]",
                "text",
                "width_70px ",
                "",
                $bReadOnly,
                "",
                "",
                "onchange=\"javascript:CheckDatum(this.value, this);ComputeHours(this, 0, 2);\"",
                1,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField(
                "TimeGmt[2]",
                "text",
                "width_40px",
                "",
                $bReadOnly,
                "",
                "",
                "onchange=\"javascript:CheckZeit(this.value, this);ComputeHours(this, 0, 2);\"",
                1,
                "class='ohne_rahmen'"
            );
            HtmlMakeInputField("Hours[2]", "text", "width_40px", "", true, "", "", "", 1, "class='ohne_rahmen'");

            if ($bReadOnly == false) {
                SelectTsType($aTsType, 2);
            } else {
                HtmlMakeInputField(
                    "Type[2]",
                    "text",
                    "width_70px",
                    "",
                    $bReadOnly,
                    "",
                    "",
                    "",
                    1,
                    "class='ohne_rahmen'"
                );
            }

            HtmlMakeInputField(
                "Comment[2]",
                "text",
                "width_150px",
                "",
                $bReadOnly,
                "",
                "",
                "",
                1,
                "class='ohne_rahmen'"
            );

            if ($bReadOnly == false) {
                HtmlMakeInputField(
                    "TimeSheetButton",
                    "button",
                    "width_40px button_border",
                    "add",
                    true,
                    "",
                    "",
                    "onclick=\"javascript:AddTimeSheetRow(this, '0');\"",
                    1,
                    "class='ohne_rahmen'"
                );
            } else {
                HtmlLeerTd(1, "width_40px ohne_rahmen text_bold");
            }
            HtmlTrClose();                                                // TR schliessen
        }

        HtmlSubTableEnd();                                                // TimeSheet Tab schliessen
        HtmlTrClose();                                                    // TR schliessen


//---
//- Lock Button
//---
        HtmlTrOpen();                                                    // TR oeffnen

        if ($bReadOnly == false) {
            HtmlMakeInputField(
                "SaveLock",
                "button",
                "button_border",
                "Times completed / Lock",
                true,
                "",
                "",
                "onclick=\"javascript:ContractTimeSheetDos('".$nMenuID."', '".$nList."', '".$nContractRefId."', '".$sOriginalFile."', 'Lock', '".$aPricingData[$nDefIdx]['ID']."');\"",
                2,
                "class='ohne_rahmen'"
            );
            HtmlLeerTd($nAnzTabs, "ohne_rahmen");                        // Leere Tabs anzeigen
        }

        if (($sRoleID == CLIENT_MRQ) &&                                    // MRQ
            ($aTsData[$nDefIdx]['TsLock'] != ""))                        // TimeSheet Locked
        {
            HtmlMakeInputField(
                "UnlockTimeSheet",
                "button",
                "button_border",
                "Unlock time sheet",
                true,
                "",
                "",
                "onclick=\"javascript:ContractTimeSheetDos('".$nMenuID."', '".$nList."', '".$nContractRefId."', '".$sOriginalFile."', 'UnLock');\"",
                $nAnzTabs,
                "class='ohne_rahmen'"
            );
        }

        HtmlTrClose();                                                    // TR schliessen


//---
//- Uploaded Timesheets anzeigen
//---
        $aTimeSheets = GetUploadedTimesheets($nContractRefId);
        //DebugArray($aTimeSheets, "ContractTimeSheet - TimeSheetOut: aTimeSheets");

        $nAnzTabs = 10;                                        // Anzahl Tab Spalten
        $nTimeSheetCounter = 1;                                        // Timesheet Counter
        $aTsComment = [];                                    // Comment Array

        HtmlSubTableStart(
            $nAnzTabs,
            "width_100pr",
            "border:dotted black 1px;",
            "",
            "TimeSheetsUploads"
        );    // TimeSheetsUploads oeffnen
        HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");                    // Leere Spalte (format)
        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Uploaded time sheets", "ohne_rahmen text_bold", "", $nAnzTabs);
        HtmlTrClose();                                                    // TR schliessen

        if ((is_countable($aTimeSheets) ? count(
                $aTimeSheets
            ) : 0) > 0)                                    // Nur anzeigen wenn Uploads vorhanden
        {
            HtmlTrOpen();                                                // TR oeffnen

            foreach ($aTimeSheets AS $aTimeSheetsEntry)                    // Alle uploaded Timesheets
            {
                HtmlMakeLabel(
                    GetExtensionSymbol($nMenuID, $aTimeSheetsEntry['path'], $aTimeSheetsEntry['Filename']),
                    "ohne_rahmen text_norm",
                    "",
                    2
                );
                $aTsComment[$nTimeSheetCounter] = $aTimeSheetsEntry['comment'];
                $nTimeSheetCounter++;                                    // Timesheet Counter erhoehen
                if ($nTimeSheetCounter > ($nAnzTabs / 2))                // Max Anzahl erreicht
                {
                    HtmlTrClose();                                        // TR schliessen
                    HtmlTrOpen();                                        // TR oeffnen

                    foreach ($aTsComment AS $aTsCommentEntry)            // Commentare anzeigen
                    {
                        HtmlMakeLabel($aTsCommentEntry, "ohne_rahmen text_norm", "", 2);
                    } // foreach

                    $nTimeSheetCounter = 0;                                // Counter loeschen
                    $aTsComment = [];                                // Array loeschen
                    HtmlTrClose();                                        // TR schliessen
                    HtmlTrOpen();                                        // TR oeffnen
                }
            } // foreach

            HtmlTrClose();                                                // TR schliessen
            HtmlTrOpen();                                                // TR oeffnen

            foreach ($aTsComment AS $aTsCommentEntry)                    // Commentare anzeigen
            {
                HtmlMakeLabel($aTsCommentEntry, "ohne_rahmen text_norm", "", 2);
            } // foreach

            HtmlTrClose();                                                // TR schliessen
        }
        HtmlSubTableEnd();                                                // TimeSheetsUploads schliessen
    } // TimeSheetOut()


//---------------------------------------------------------------------------
//- Name		:	GetPricingIdByContractId								-
//- Descript	:	Pricing ID aus Concluded Contract lesen					-
//- Args		:	(int)    $nContractRefId	- Contract Referenz ID		-
//- Ret-Values	:	(string) $sPricingId		- Concluded Pricing ID		-
//- created		:	 4.11.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetPricingIdByContractId($nContractRefId)
    {
        $sPricingId = "";
        $sSql = "SELECT ConcludeWithPricingID FROM Contracts WHERE ID = ".$nContractRefId.";";
        //ProtocN("ContractTimeSheet: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDummy = $db->GetSqlValue($sSql, $sPricingId);
        unset($db);

        return $sPricingId;
    } // GetPricingIdByContractId()


//---------------------------------------------------------------------------
//- Name		:	GetUploadedTimesheets									-
//- Descript	:	Uploaded Timesheets aus DB lesen						-
//- Args		:	(int)    $nContractRefId	- Contract Referenz ID		-
//- Ret-Values	:	(array)  $aTimeSheets		- Array mit Timesheet Daten	-
//- created		:	22.10.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetUploadedTimesheets($nContractRefId)
    {
        $sSql = "SELECT * FROM TimeSheetUploads WHERE ContractRefID = ".$nContractRefId.";";
        //ProtocN("ContractTimeSheet: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aTimeSheets = $db->GetDBAssoc($sSql);
        unset($db);

        return $aTimeSheets;
    } // GetUploadedTimesheets()


//---------------------------------------------------------------------------
//- Name		:	LockContract											-
//- Descript	:	Sperren des Timesheets									-
//- Args		:	(int)  	 $nContractRefId	- Contract Ref ID			-
//- Ret-Values	:	keine (void)											-
//- created		:	10.11.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function LockContract($nContractRefId)
    {
        global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern

        $sSqlTs = "	UPDATE 	ContractTimeSheets 
				SET		TsLock = CURRENT_TIMESTAMP
				WHERE	ContractRefID	= ".$nContractRefId."
			  ;";
        //ProtocN("ContractTimeSheet: sSqlTs", $sSqlTs, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSqlTs);
            unset($db);
        } else {
            ProtocN("ContractTimeSheet: sSqlTs", $sSqlTs, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

    } // LockContract()


//---------------------------------------------------------------------------
//- Name		:	SelectTsType											-
//- Descript	:	Selektieren des TimeSheet Typs							-
//- Args		:	(array)  $aTsType		- Typen Array					-
//-					(int)	 $nTsKey		- TsKey fuer ID + Name			-
//-					(int)	 $nType			- Selektierter Typ (optional)	-
//- Ret-Values	:	keine (void)											-
//- created		:	23.10.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function SelectTsType($aTsType, $nTsKey, $nType = 0)
    {
        echo "<TD class='ohne_rahmen '>\n";
        echo "<SELECT name='Type[$nTsKey]' id='Type[$nTsKey]'>\n";

        foreach ($aTsType AS $nKey => $aTsTypeEntry) {
            if ($nKey == 0) {
                continue;
            }

            $nKey == $nType ? $sSelect = " selected" : $sSelect = "";
            echo "<OPTION value='".$nKey."' ".$sSelect."> ".$aTsTypeEntry." </OPTION>\n";
        } // foreach

        echo "</SELECT>";
        echo "</TD>\n";
    } // SelectTsType()


//---------------------------------------------------------------------------
//- Name		:	SaveTimeSheet											-
//- Descript	:	Erfasste Timesheet Daten speichern						-
//- Args		:	(array)  $aPostData		- POST Daten					-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	22.10.2013 - B. Fischer									-
//- change		:	 4.11.2013 - B. Fischer									-
//-						- Zeittrennzeichen '.' -> ':' umsetzen				-
//-					 6.11.2013 - B. Fischer									-
//-						- TsHours eingebunden								-
//---------------------------------------------------------------------------

    function SaveTimeSheet($aPostData)
    {
        global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
        $sMsg = "";

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            DebugArray($aPostData);                                        // Debugausgabe des Arrays
        }
        //	DebugArray($aPostData);										// Debugausgabe des Arrays

        $nContractRefId = SecureInput($aPostData['crid']);
        $sPersAnz = SecureInput($aPostData['PersAnz']);
        $sFrom = SecureInput($aPostData['From']);
        $sTo = SecureInput($aPostData['To']);

        if ($sPersAnz == "") {
            $sMsg = "Number of persons missing!";
        }

        $aTsData = GetTimeSheetData($nContractRefId);                    // Time Sheet Daten aus DB holen
        //DebugArray($aTsData, "SaveTimeSheet - aTsData");


        if ($sMsg == "") {
            foreach ($aPostData['Place'] AS $nTsKey => $aTsEntry) {
                $sTsPlace = SecureInput($aPostData['Place'][$nTsKey]);
                $sTsDateLocal = SecureInput($aPostData['DateLocal'][$nTsKey]);
                $sTsTimeLocal = SecureInput($aPostData['TimeLocal'][$nTsKey]);
                $sTsDateGmt = SecureInput($aPostData['DateGmt'][$nTsKey]);
                $sTsTimeGmt = SecureInput($aPostData['TimeGmt'][$nTsKey]);
                $sTsHours = SecureInput($aPostData['Hours'][$nTsKey]);
                $sTsType = SecureInput($aPostData['Type'][$nTsKey]);
                $sTsComment = SecureInput($aPostData['Comment'][$nTsKey]);
                //ProtocN("ContractTimeSheet: nTsKey", $nTsKey, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if (($sTsPlace == "") &&
                    ($sTsDateGmt == "") &&
                    ($sTsTimeGmt == "") &&
                    ($sTsDateLocal == "") &&
                    ($sTsTimeLocal == "") &&
                    ($sTsComment == "")) {
                    continue;
                } else {
                    $sTsDateGmt == "" ? $sTsDateGmt = null : "";
                    $sTsTimeGmt == "" ? $sTsTimeGmt = null : "";
                    $sTsDateLocal == "" ? $sTsDateLocal = null : "";
                    $sTsTimeLocal == "" ? $sTsTimeLocal = null : "";
                }

                strpos((string)$sTsTimeGmt, '.') == 2 ? $sTsTimeGmt[2] = ':' : '';
                strpos((string)$sTsTimeLocal, '.') == 2 ? $sTsTimeLocal[2] = ':' : '';

                if ((in_assoc_array($nContractRefId, $aTsData, "ContractRefID") == true) &&
                    (in_assoc_array($nTsKey, $aTsData, "TsKey") == true)) {
//---
//- Update bestehenden Satz
//---
                    $sSqlTs = "	UPDATE 	ContractTimeSheets
							SET		PersonenAnzahl		= ".$sPersAnz."
									, TsFrom			= '".$sFrom."'
									, TsTo				= '".$sTo."'
									, TsPlace			= '".$sTsPlace."'
									, TsDateTimeGmt		= ".sqlPrepareDate($sTsDateGmt, $sTsTimeGmt)."
									, TsHours			= '".$sTsHours."'
									, TsDateTimeLocal	= ".sqlPrepareDate($sTsDateLocal, $sTsTimeLocal)."
									, TsType			= ".$sTsType."
									, TsComment			= '".$sTsComment."'
									, UserID			= ".$_SESSION['myid']."
							WHERE	ContractRefID	= ".$nContractRefId."
									AND TsKey		= ".$nTsKey."
						;";
                } else {
//---
//- Insert neuen Satz
//---
                    $sSqlTs = "	INSERT INTO ContractTimeSheets
										(
											ContractRefID
											, PersonenAnzahl
											, TsFrom
											, TsTo
											, TsPlace
											, TsDateTimeGmt
											, TsHours
											, TsDateTimeLocal
											, TsType
											, TsComment
											, TsKey
											, UserID
											".$sDbVar."
										)
									VALUES
										(
											".$nContractRefId."
											, ".$sPersAnz."
											, '".$sFrom."'
											, '".$sTo."'
											, '".$sTsPlace."'
											, ".sqlPrepareDate($sTsDateGmt, $sTsTimeGmt)."
											, '".$sTsHours."'
											, ".sqlPrepareDate($sTsDateLocal, $sTsTimeLocal)."
											, ".$sTsType."
											, '".$sTsComment."'
											, ".$nTsKey."
											, ".$_SESSION['myid']."
											)	
							;";
                }

                //ProtocN("ContractTimeSheet: sSqlTs", $sSqlTs, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if ($bSqlExecAUS == false) {
                    $db = new db();
                    $aDbResult = $db->execute($sSqlTs);
                    unset($db);

                    if ($aDbResult == false) {
                        ProtocN(
                            "ContractTimeSheet: Problems occurred when saving",
                            $sSqlTs,
                            false,
                            __FUNCTION__,
                            __LINE__,
                            "Err.log"
                        );
                        $sMsg .= "SaveTimeSheet: Problems occurred when saving <br>";
                    }
                } else {
                    ProtocN("ContractTimeSheet: sSqlTs", $sSqlTs, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                }
            } // foreach
        }

        if (($sMsg == "") &&
            ($bSqlExecAUS == false)) {
            InsertContractLastAction($nContractRefId, "Contract time sheet changed");
        }

        return $sMsg;
    } // SaveTimeSheet()


//---------------------------------------------------------------------------
//- Name		:	UnlockTimeSheet											-
//- Descript	:	Unlock des gesperrten Timesheets						-
//- Args		:	(int)  	 $nContractRefId	- Contract Ref ID			-
//- Ret-Values	:	(string) $sMsg				- Fehlernachricht			-
//- created		:	24.10.2013 - B. Fischer									-
//- change		:	28.10.2013 - B. Fischer									-
//-						- InsertContractLastAction() eingebunden			-
//---------------------------------------------------------------------------

    function UnlockTimeSheet($nContractRefId)
    {
        $sMsg = "";

//---
//- Unlock auf Timesheet
//---
        $sSql = "UPDATE ContractTimeSheets SET TsLock = NULL WHERE ContractRefID = ".$nContractRefId.";";
        //ProtocN("ContractTimeSheet: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDbResult = $db->execute($sSql);
        unset($db);

        if ($aDbResult == false) {
            ProtocN(
                "ContractTimeSheet: Problems occurred when saving",
                $sSql,
                false,
                __FUNCTION__,
                __LINE__,
                "Err.log"
            );
            $sMsg .= "ContractTimeSheet - UnlockTimeSheet: Problems occurred when saving <br>";
        }


//---
//- Final Invoice auf Cancel
//---
        $sSql = "UPDATE InvoiceFinal SET Canceled = CURRENT_TIMESTAMP WHERE ContractRefID = ".$nContractRefId." AND Canceled IS NULL;";
        //ProtocN("ContractTimeSheet: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDbResult = $db->execute($sSql);
        unset($db);

        if ($aDbResult == false) {
            ProtocN(
                "ContractTimeSheet: Problems occurred when Cancel Final Invoice",
                $sSql,
                false,
                __FUNCTION__,
                __LINE__,
                "Err.log"
            );
            $sMsg .= "ContractTimeSheet - UnlockTimeSheet: Problems occurred when Cancel Final Invoice <br>";
        }

        InsertContractLastAction($nContractRefId, "Contract time sheet unlocked by MRQ");

        return $sMsg;
    } // UnlockTimeSheet()


?>