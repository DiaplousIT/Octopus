<?php

    //---------------------------------------------------------------------------
    //- Name    :   MissionFolder.php                                           -
    //- Descript:   Mission Folder anzeigen/aendern                             -
    //- created :   24.02.2014 - B. Fischer                                     -
    //- change  :   17.03.2014 - B. Fischer                                     -
    //-                 - CreatePcaspMissionFolder()            geaendert       -
    //-             18.03.2014 - B. Fischer                                     -
    //-                 - VerkettePdfFiles()                    geaendert       -
    //-             19.03.2014 - B. Fischer                                     -
    //-                 - MissionFolderOut()                    geaendert       -
    //-                 - SelectPcaspRank()                     zugefuegt       -
    //-             21.08.2014 - B. Fischer                                     -
    //-                 - GetPcaspPassNr()                      zugefuegt       -
    //-                 - SelectPcaspPass()                     zugefuegt       -
    //-                 - SaveMissionFolder()                   geaendert       -
    //-                 - MissionFolderOut()                    geaendert       -
    //-                 - JS:MfDl()                             zugefuegt       -
    //-             21.09.2014 - B. Fischer                                     -
    //-                 - SwitchUplAccess()                     zugefuegt       -
    //-                 - GetTransitFolderFiles()               zugefuegt       -
    //-             22.09.2014 - B. Fischer                                     -
    //-                 - GetTransitFolderFilenameById()        zugefuegt       -
    //-                 - GetTransitFolderPcaspFiles()          zugefuegt       -
    //-                 - MailMissionFolder()                   zugefuegt       -
    //-                 - TransitFolderFiles()                  zugefuegt       -
    //-                 - DeleteMissionFolderFile()             zugefuegt       -
    //-             23.09.2014 - B. Fischer                                     -
    //-                 - TransitFolderFiles()                  zugefuegt       -
    //-                 - GetUserDaten()                        zugefuegt       -
    //-                 - MailMissionFolder()                   zugefuegt       -
    //-                 - SaveMissionFolder()                   geaendert       -
    //-             02.10.2014 - B. Fischer                                     -
    //-                 - VerkettePdfFiles()                    geaendert       -
    //-                 - MailMissionFolder()                   geaendert       -
    //-             08.10.2014 - B. Fischer                                     -
    //-                 - MissionFolderOut()                    geaendert       -
    //-                 - MailMissionFolder()                   geaendert       -
    //-                 - TransitFolderFiles()                  geaendert       -
    //-             09.10.2014 - B. Fischer                                     -
    //-                 - JS:OpenWindowPersWaiver()             zugefuegt       -
    //-                 - MissionFolderOut()                    geaendert       -
    //-                 - CreatePcaspMissionFolder()            geaendert       -
    //-             10.10.2014 - B. Fischer                                     -
    //-                 - MissionFolderOut()                    geaendert       -
    //-              1.12.2014 - B. Fischer                                     -
    //-                 - VerkettePdfFiles()                    geaendert       -
    //-                                                                         -
    //-             14.01.2015 - B. Fischer                                     -
    //-                 - Umstellung auf MySql                                  -
    //-                                                                         -
    //-             30.10.2015 - B. Fischer                                     -
    //-                 - VerkettePdfFiles()                    geaendert       -
    //-              8.12.2015 - B. Fischer                                     -
    //-                 - VerkettePdfFiles()                    geaendert       -
    //-             25.04.2017 - B. Fischer                                     -
    //-                 - TransitFolderFiles()                  geaendert       -
    //-             15.11.2017 - B. Fischer                                     -
    //-                 - TransitFolderFiles()                  geaendert       -
    //-             15.01.2018 - B. Fischer                                     -
    //-                 - MissionFolderOut()                    geaendert       -
    //-                 - DeleteMissionFolderWeapon()           zugefuegt       -
    //-                 - GetMissionFolderDaten()               geaendert       -
    //-                 - SaveMissionFolder()                   geaendert       -
    //-                 - GetWeaponFiles()                      zugefuegt       -
    //-             16.01.2018 - B. Fischer                                     -
    //-                 - CreatePcaspMissionFolder()            geaendert       -
    //-                 - GetMissionFolderDaten()               geaendert       -
    //-                 - VerkettePdfFiles()                    geaendert       -
    //-             12.02.2018 - B. Fischer                                     -
    //-                 - MyGetPmscIdByPcaspId()                zugefuegt       -
    //-                 - VerkettePdfFiles()                    geaendert       -
    //-             26.02.2018 - B. Fischer                                     -
    //-                 - SaveMissionFolder()                   geaendert       -
    //-             27.02.2018 - B. Fischer                                     -
    //-                 - MailMissionFolder()                   geaendert       -
    //-                 - GetTransitFolderWeaponFiles()         zugefuegt       -
    //-             20.06.2018 - B. Fischer                                     -
    //-                 - GetAccess4() eingebunden                              -
    //-                 - MissionFolderOut()                    geaendert       -
    //-                 - TransitFolderFiles()                  geaendert       -
    //-              8.04.2019 - B. Fischer                                     -
    //-                 - Button "Select PCASP Data" eingebunden                -
    //-              3.07.2019 - B. Fischer                                     -
    //-                 - MissionFolderOut()                    geaendert       -
    //-                 - Buttons Edit, Cancel, Save fuer Westafrika rausgen.   -
    //---------------------------------------------------------------------------

    //---
    //- In diesem Modul enthaltene Funktionen
    //---
    /*
    MissionFolderOut();
    CreatePcaspMissionFolder();
    DeleteMissionFolderFile();
    DeleteMissionFolderPcasp();
    DeleteMissionFolderWeapon();
    GetMissionFolderDaten();
    GetPcaspPassNr();
    GetTransitFolderFiles();
    GetTransitFolderFilenameById();
    GetTransitFolderPcaspFiles();
    GetTransitFolderWeaponFiles();
    GetUserDaten();
    GetWeaponFiles();
    MailMissionFolder();
    MyGetPmscIdByPcaspId();
    SaveMissionFolder();
    SelectPcaspPass();
    SelectPcaspRank();
    SwitchUplAccess();
    TransitFolderFiles();
    VerkettePdfFiles();
    */


    require_once('lib/constant.php');                                  // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                    // Lib Funktionen
    require_once('lib/functions.php');                                 // Lib Funktionen
    require_once('lib/email.php');                                     // Lib Funktionen

    require_once('lib/PrintMissionFolder.php');                        // Lib Funktionen Print
    require_once('lib/fpdf/fpdf.php');
    require_once('lib/fpdi/fpdi.php');
    require_once('lib/cl_PrintDivPdf.php');                            // Klasse PDF fuer Print Details


    $bSqlExecAUS = false;                                              // speichern der Datensaetze (Global)
    $bMailExecAUS = false;                                              // Mail versandt (Global)

    // ShowGET();
    // ShowPOST();


    //---
    //- Vars belegen
    //---
    $nUID = $_SESSION['UID'];                             // User ID
    $aBerechtigung = $_SESSION['Auth'];                            // Berechtigungsarray
    $nMenuID = $_GET['B'];                                   // MenuID
    $nBerID = -1;                                           // BerechtigungsID
    $sName = "MissionFolder";                              // Name HTML Funktion
    $sJSFileName = "MissionFolder";                              // JavaScript File
    $sBodyJSFileName = "wz_tooltip";                                 // JavaScript File
    $sHelpFile = "MissionFolder";                              // Hilfedatei
    $sOriginalFile = basename(__FILE__);                           // Original Filename
    $sMode = $_GET['mode'] ?? "";    // Modus uebernehmen
    $nDsnr = $_GET['key'];                                 // Datensatz ID
    $sTitle = "Transit Folder";                             // Fenstertitel
    $bBack = true;                                         // Ruecksprung / close
    $bExport = false;                                        // Export -> csv File
    $bDeb = false;                                        // Debugschalter
    $sMsg = "";                                           // Fehlernachrichten
    $nDefIdx = 1;                                            // Default Index
    $nReederID = 0;                                            // Reeder ID
    $bSwitchAccess = false;                                        // Access Schalten
    $aTmpArg = [];                                      // Temp Array


    //---
    //- BerechtigungsID ermitteln
    //---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }


    //---
    //- Userdaten festhalten
    //---
    $aUserData = GetUserDetailsByUserId($nUID);                        // Userdaten in Array ablegen
    $sRoleID = $_SESSION['Role'];                                    // Role ID merken
    if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '') {
        $nClientID = $aUserData[$nDefIdx]['fk_company'];
    }


    //---
    //- JavaScript
    //---
    $sJs = "";


    //---
    //- HTML Ueberparameter auswerten
    //---
    isset($_GET['li']) && $_GET['li'] != "" ? $nList = $_GET['li'] : $nList = 0;
    isset($_GET['c']) && $_GET['c'] != "" ? $nContractRefId = $_GET['c'] : $nContractRefId = 0;
    isset($_GET['mfrm']) && $_GET['mfrm'] != "" ? $nMfRemove = $_GET['mfrm'] : $nMfRemove = 0;


    $aAccess4 = ($sRoldID == CLIENT_MRQ) ? GetAccess4(GetCompanyIdByContractId($nContractRefId)) : GetAccess4(
        $aUserData[$nDefIdx]['fk_company']
    );
    $nWaIoRegion = GetOceanRegionByContractId($nContractRefId);     // Ocean Region aus Contract lesen

    $aTmpArg['nList'] = $nList;
    $aTmpArg['nContractRefId'] = $nContractRefId;
    $aTmpArg['WaIoRegion'] = $nWaIoRegion;


    if (($nDsnr != "") &&
        ($sMode == "sw")) {
        isset($_GET['s']) && $_GET['s'] != "" ? $sSwitchAcc = $_GET['s'] : $sSwitchAcc = 0;
        isset($_GET['a']) && $_GET['a'] != "" ? $sAccess = $_GET['a'] : $sAccess = "";
        isset($_GET['m']) && $_GET['m'] == "1" ? $sOldMode = "edit" : $sOldMode = "";
        $sMsg = SwitchUplAccess($nDsnr, $sSwitchAcc, $sAccess);
        $sMode = $sOldMode;
    }

    if ($sMode == "MfPcaspDel")                                         // Mission Folder Pcasp loeschen
    {
        $sMsg = DeleteMissionFolderPcasp($_POST, $nMfRemove, $nContractRefId);
    }

    if ($sMode == "MfWeaponDel")                                        // Mission Folder Weapon loeschen
    {
        $sMsg = DeleteMissionFolderWeapon($_POST, $nMfRemove, $nContractRefId);
    }

    if ($sMode == "TfFileDel")                                          // Mission Folder Pcasp loeschen
    {
        $sMsg = DeleteMissionFolderFile($_POST, $nDsnr, $nContractRefId);
    }

    if ($sMode == "save")                                               // Mission Folder Pcasp loeschen
    {
        $sMsg = SaveMissionFolder($_POST, $nContractRefId);
    }

    if ($sMode == "sendmail") {
        $sMailMsg = MailMissionFolder($_POST, $nContractRefId, $sRoleID, $nUID);
    }


    //---
    //- HTML Header Bereich erzeugen
    //---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);      // HTML Header aufbauen (lib)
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
        $sBodyJSFileName,
        100,
        $aTmpArg
    );


    //---
    //- Eigener Daten-/Tabellenbereich
    //---
    MissionFolderOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sMode,
        $nContractRefId,
        $nList,
        $sRoleID,
        $nClientID,
        $sOriginalFile,
        $aAccess4,
        $nWaIoRegion
    );        // Mission Folder anzeigen


    //---
    //- HTML Foot Bereich erzeugen
    //---
    HtmlBodyFoot($sName);
    HtmlFoot($sName);


    //---
    //- Funktionen --------------------------------------------------------------
    //---


    //---------------------------------------------------------------------------
    //- Name        :   MissionFolderOut                                        -
    //- Descript    :   Mission Folder anzeigen                                 -
    //- Args        :   (array)  $aBerechtigung         - Berechtigungsarray    -
    //-                 (int)    $nBerID                - Berechtigungs ID      -
    //-                 (int)    $nMenuID               - Menue ID              -
    //-                 (string) $sMode                 - Modus                 -
    //-                 (int)    $nContractRefId        - Contract Ref ID       -
    //-                 (int)    $nList                 - Listen Art            -
    //-                 (string) $sRoleID               - Role ID               -
    //-                 (string) $sOriginalFile         - Dieses php file       -
    //-                 (array)  $aAccess4              - Access For            -
    //- Ret-Values  :   keine (void)                                            -
    //- created     :   24.02.2014 - B. Fischer                                 -
    //- change      :   19.03.2014 - B. Fischer                                 -
    //-                     - Layout ueberarbeitet, Upload Signed Waiver zugef. -
    //-                     - SelectPcaspRank() eingebunden                     -
    //-                 21.08.2014 - B. Fischer                                 -
    //-                     - Pass Selektion eingebunden                        -
    //-                     - MfDl() eingebunden                                -
    //-                     - Upload + View fuer Embarkation Form eingebunden   -
    //-                  8.10.2014 - B. Fischer                                 -
    //-                     - PCASP Files koennen fuer versand selektiert werden-
    //-                     - Mail Datenerfassung hierher verschoben            -
    //-                  9.10.2014 - B. Fischer                                 -
    //-                     - Download pers. Waiver  zugefuegt                  -
    //-                 10.10.2014 - B. Fischer                                 -
    //-                     - Files und View nur anzeigen, wenn Files vorhanden -
    //-                 15.01.2018 - B. Fischer                                 -
    //-                     - Weapon Bereich zugefuegt                          -
    //-                 20.01.2018 - B. Fischer                                 -
    //-                     - $aAccess4 zugefuegt                               -
    //-                  3.07.2019 - B. Fischre                                 -
    //-                     - $nWaIoRegion zugefuegt                            -
    //---------------------------------------------------------------------------

    function MissionFolderOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sMode,
        $nContractRefId,
        $nList,
        $sRoleID,
        $nClientID,
        $sOriginalFile,
        $aAccess4,
        $nWaIoRegion
    ) {
        $nCDBID = null;
        $nAnzPcasp = null;
        $nAnzWeapon = null;
        $aPmscPortData = [];
        $aMfData = null;
        $nDefIdx = 1;                                                // Default Index
        $nAnzTabs = 11;                                               // Anzahl Tabs


//---
//- Mail Daten Erfassung
//---
        if ($sMode == "mail") {
            HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "Mail");    // Sub Table oeffnen
            HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");               // Spalten aufteilen/formatieren

            HtmlTrOpen();                                               // TR Oeffnen
            HtmlMakeLabel("mail recipient:", "ohne_rahmen text_bold", "", 2);   // Label anzeigen
            HtmlMakeInputField("MfMailEmpf", "text", "width_400px", "", false, "", "", "", 4, "class='ohne_rahmen'");
            HtmlLeerTd(($nAnzTabs - 6), "ohne_rahmen");                 // Leere Tab Felder
            HtmlTrClose();                                              // TR schliessen

            HtmlTrOpen();                                               // TR Oeffnen
            HtmlMakeLabel("mail text:", "ohne_rahmen text_bold", "", 2);    // Label anzeigen
            echo "<TD class='ohne_rahmen' colspan=".($nAnzTabs - 2)."> <textarea name='MfMailText' id='MfMailText' cols='150' rows='4' wrap='soft'> </textarea></TD>\n";
            HtmlTrClose();                                              // TR schliessen

            HtmlSubTableEnd();                                          // Sub Table schliessen
        }


        if ($nWaIoRegion != WESTAFRICA)                                 // Westafrika braucht keine PCASP + Weapons
        {
//---
//- PCASP
//---
            HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "MfPcasp");
            HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");

            if (($nList == CONCLUDED_CONTRACTS) ||                      // Nur anzeigen, wenn concluded
                ($nList == COMPLETED_CONTRACTS))                        // oder completed
            {
                $aMfData = GetMissionFolderDaten(
                    $nContractRefId,
                    $nAnzPcasp,
                    $nAnzWeapon
                );         // Mission Folder Daten aus DB holen
                $aPmscPortData = GetPmscPortDataByContractId($nContractRefId);  // PMSC Port Daten aus DB holen

                HtmlTrOpen();                                           // TR Oeffnen
                HtmlMakeLabel("PCASP", "ohne_rahmen text_bold");        // Header - PCASP

                if (($sMode == "edit") &&                               // Nur wenn edit concluded
                    ($nList == CONCLUDED_CONTRACTS) &&                  //      Contract concluded
                    (($sRoleID == CLIENT_PMSC) ||                       //      PMSC
                        ($sRoleID == CLIENT_MRQ)))                          //      oder MRQ
                {
                    HtmlMakeInputField(
                        "MissionPcasp",
                        "button",
                        "button_border width_100px",
                        "Add PCASP",
                        true,
                        "",
                        "",
                        "onclick=\"javascript:MissionPcaspSelect('".$nMenuID."', '".$nList."', '".$nCDBID."', '".$aPmscPortData[$nDefIdx]['fk_pmsc']."', '".($nAnzPcasp + 1)."');\"",
                        2,
                        "class='ohne_rahmen width_100px'"
                    );
                } else {
                    HtmlLeerTd(2, "ohne_rahmen");
                }                       // Header - (Add Button)

                HtmlMakeLabel("Pass", "ohne_rahmen text_bold");             // Header - Pass
                HtmlMakeLabel("Rank", "ohne_rahmen text_bold");             // Header - Rang
                HtmlMakeLabel("Download Waiver", "ohne_rahmen text_bold");  // Header - Signed Waiver File
                HtmlMakeLabel("Signed Waiver", "ohne_rahmen text_bold");    // Header - Signed Waiver File
                HtmlMakeLabel("Additional File", "ohne_rahmen text_bold");  // Header - Additional File

                if (($sMode == "edit") &&                               // Nur wenn edit concluded
                    ($nList == CONCLUDED_CONTRACTS) &&                  //      Contract concluded
                    (($sRoleID == CLIENT_PMSC) ||                       //      PMSC
                        ($sRoleID == MRQ))) {
                    HtmlLeerTd(1, "ohne_rahmen");                       // Header - (view + delete Button)
                    HtmlMakeLabel("Upload", "ohne_rahmen text_bold");   // Header - Upload
                    HtmlMakeLabel("Upload", "ohne_rahmen text_bold");   // Header - Upload
                } else {
                    HtmlLeerTd(3, "ohne_rahmen");
                }                       // Header - (Upload Button)

                HtmlTrClose();                                          // TR schliessen

                if ($nAnzPcasp > 0)                                     // Nur wenn Daten vorhande
                {
                    $nAnzPcaspFiles = 0;                                // Anzahl PCASP Files

                    foreach ($aMfData AS $nMfKey => $aMfEntry) {
                        if ($aMfEntry['PcaspID'] == "")                 // Nur PCASP anzeigen, Weapons
                        {
                            continue;
                        }                                   //  uebergehen
//---
//- PCASP
//---
                        HtmlTrOpen();                                   // TR oeffnen
                        HtmlMakeInputField(
                            "MfPcaspName[".$nMfKey."]",
                            "text",
                            "width_300px contract_info_bg",
                            $aMfEntry['PcaspName'],
                            true,
                            "",
                            "",
                            "",
                            3,
                            "class='ohne_rahmen'"
                        );
                        HtmlMakeInputField("MfPcaspId[".$nMfKey."]", "hidden", "", $aMfEntry['PcaspID']);    // Pcasp ID


//---
//- Pass
//---
                        if ((($sRoleID == CLIENT_PMSC) ||               // PMSC darf uploaden
                                ($sRoleID == CLIENT_MRQ)) &&                // oder MRQ
                            ($sMode == "edit"))                         // nur im edit concluded Modus
                        {
                            SelectPcaspPass($aMfEntry['PcaspID'], $nMfKey, $aMfEntry['PcaspPass']);
                        } else {
                            HtmlMakeLabel(
                                GetPcaspPassNr($aMfEntry['PcaspPass'], $aMfEntry['PcaspID']),
                                "ohne_rahmen text_norm"
                            );
                        }


//---
//- Rank
//---
                        if ((($sRoleID == CLIENT_PMSC) ||               // PMSC darf uploaden
                                ($sRoleID == CLIENT_MRQ)) &&               // oder MRQ
                            ($sMode == "edit"))                        // nur im edit concluded Modus
                        {
                            $nRank = (($aMfEntry['PcaspRankID'] == "") && ($nMfKey == 1)) ? 1 : $aMfEntry['PcaspRankID'];
                            //ProtocN("MissionFolder: nRank 1", $nRank, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                            SelectPcaspRank($nRank, $nMfKey);
                        } else {
                            HtmlMakeLabel($aMfEntry['PcaspRank'], "ohne_rahmen text_norm");
                            HtmlMakeInputField(
                                "Rank[".$nMfKey."]",
                                "hidden",
                                "",
                                $aMfEntry['PcaspRankID']
                            );  // Rank ID merken
                        }


//---
//- Download pers. Waiver
//---
                        $sPersWaiverJs = "onclick=\"javascript:OpenWindowPersWaiver('".$nMenuID."', '".$aMfEntry['PcaspID']."', '".$nContractRefId."');\"";
                        $sPersWaiverImage = "<img src='images/pdf_extension.jpeg' title='personal Waiver' alt='personal Waiver' width='25' border='0' ".$sPersWaiverJs.">";
                        HtmlMakeLabel($sPersWaiverImage, "ohne_rahmen text_norm", "text-align:center;", 1);


//---
//- View uploaded Signed Waiver
//---
                        if ($aMfEntry['SignedWaiver'] != "") {
                            $sMfPath = "uploads/Client/".GetPmscIdByContractId($nContractRefId)."/PCASP/";
                            HtmlMakeLabel(
                                GetExtensionSymbol(
                                    $nMenuID,
                                    $sMfPath,
                                    $aMfEntry['SignedWaiver'],
                                    15,
                                    15,
                                    $aMfEntry['PcaspID']
                                ),
                                "width_40px ohne_rahmen text_norm",
                                "text-align:center;"
                            );
                        } else {
                            HtmlLeerTd(1, "ohne_rahmen");
                        }               // Leere Tab Felder


//---
//- View uploaded Add File
//---
                        if ($aMfEntry['UploadFile'] != "") {
                            $sMfPath = "uploads/Contracts/".$nContractRefId."/MF/";
                            HtmlMakeLabel(
                                GetExtensionSymbol(
                                    $nMenuID,
                                    $sMfPath,
                                    $aMfEntry['UploadFile'],
                                    15,
                                    15,
                                    $aMfEntry['PcaspID']
                                ),
                                "width_40px ohne_rahmen text_norm",
                                "text-align:center;"
                            );
                        } else {
                            HtmlLeerTd(1, "ohne_rahmen");
                        }               // Leere Tab Felder


//---
//- Delete, Signed Waiver, Add File Button oder View PCASP
//---
                        if ((($sRoleID == CLIENT_PMSC) ||               // PMSC darf uploaden
                                ($sRoleID == CLIENT_MRQ)) &&                // oder MRQ
                            ($sMode == "edit"))                         // nur im edit concluded Modus
                        {
                            HtmlMakeInputField(
                                "MfPcaspDelete[".$nMfKey."]",
                                "button",
                                "button_border",
                                "delete",
                                true,
                                "",
                                "",
                                "onclick=\"javascript:MfPcaspDelete('".$nMenuID."', '".$nList."', '".$aMfEntry['PcaspID']."', '".$nContractRefId."');\"",
                                1,
                                "class='ohne_rahmen'"
                            );
                            HtmlMakeInputField(
                                "MfPcaspUpload[".$nMfKey."]",
                                "button",
                                "button_border",
                                "Signed Waiver",
                                true,
                                "",
                                "",
                                "onclick=\"javascript:MfPcaspUpload('".$nMenuID."', '".$nList."', 'MissionWaiver',      '".GetPmscIdByContractId(
                                    $nContractRefId
                                )."', '".$aMfEntry['PcaspID']."', '".$nContractRefId."', '".$sOriginalFile."');\"",
                                1,
                                "class='ohne_rahmen'"
                            );
                            HtmlMakeInputField(
                                "MfPcaspUpload[".$nMfKey."]",
                                "button",
                                "button_border",
                                "Addition File",
                                true,
                                "",
                                "",
                                "onclick=\"javascript:MfPcaspUpload('".$nMenuID."', '".$nList."', 'MissionFolderPcasp', '".GetPmscIdByContractId(
                                    $nContractRefId
                                )."', '".$aMfEntry['PcaspID']."', '".$nContractRefId."', '".$sOriginalFile."');\"",
                                1,
                                "class='ohne_rahmen'"
                            );
                        } else {
                            if ($aMfEntry['PcaspFile'] != "") {
                                $nAnzPcaspFiles++;                      // PCASP File zaehler
                                HtmlMakeInputField(
                                    "MfPcaspShow[".$nMfKey."]",
                                    "button",
                                    "button_border",
                                    "view",
                                    true,
                                    "",
                                    "",
                                    "onclick=\"javascript:MfPcaspDetails('".$nMenuID."', '".$aMfEntry['PcaspID']."', '".$nContractRefId."', '".$aMfEntry['PcaspFile']."');\"",
                                    4,
                                    "class='ohne_rahmen'"
                                );
                            } else {
                                HtmlLeerTd(4, "ohne_rahmen");
                            }           // Leere Tab Felder
                        }

                        HtmlTrClose();                                  // TR schliessen
                    } // foreach

                    if (($sMode == "mail") &&
                        ($nAnzPcaspFiles > 0)) {
                        HtmlMakeLabel("select for mail", "text_table_header", "", 1);
                        HtmlMakeInputField(
                            "MailCheckP[0]",
                            "checkbox",
                            "",
                            "1",
                            false,
                            "",
                            "",
                            "",
                            1,
                            "class='ohne_rahmen' style='text-align:center;'"
                        );
                        HtmlLeerTd(($nAnzTabs - 2), "ohne_rahmen");     // Leere Tab Felder
                    }
                }
            }
            HtmlSubTableEnd();                                          // Sub Table Ende
            HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 20);             // Leerzeile


//---
//- Weapons
//---
            HtmlSubTableStart(
                $nAnzTabs,
                "width_100pr",
                "border:dotted black 1px;",
                "",
                "MfWeapon"
            );    // Sub Table Start
            HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");               // Tabs formatieren

            if (($nList == CONCLUDED_CONTRACTS) ||                      // Nur anzeigen, wenn concluded
                ($nList == COMPLETED_CONTRACTS))                        // oder completed
            {
                HtmlTrOpen();                                           // TR Oeffnen
                HtmlMakeLabel("Weapons", "ohne_rahmen text_bold");      // Header - Weapons

                $nAnzWeapon = $nAnzPcasp > 0 ? $nAnzWeapon : ($nAnzWeapon == 0 ? $nAnzWeapon : ($nAnzWeapon));  //  ($nAnzWeapon + 1)
                //ProtocN("MissionFolder: nAnzWeapon", $nAnzWeapon, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if (($sMode == "edit") &&                               // Nur wenn edit concluded
                    ($nList == CONCLUDED_CONTRACTS) &&                  //      Contract concluded
                    (($sRoleID == CLIENT_PMSC) ||                       //      PMSC
                        ($sRoleID == CLIENT_MRQ)))                          //      oder MRQ
                {
                    HtmlMakeInputField(
                        "MissionWeapons",
                        "button",
                        "button_border width_100px",
                        "Add Weapons",
                        true,
                        "",
                        "",
                        "onclick=\"javascript:MissionWeaponsSelect('".$nMenuID."', '".$nList."', '".$nCDBID."', '".$aPmscPortData[$nDefIdx]['fk_pmsc']."', '".($nAnzWeapon + 1)."');\"",
                        2,
                        "class='ohne_rahmen width_100px'"
                    );
                } else {
                    HtmlLeerTd(2, "ohne_rahmen");
                }                       // Header - (Add Button)

                HtmlMakeLabel("Serial No", "ohne_rahmen text_bold");        // Header - Serial No
                HtmlMakeLabel("Calibre", "ohne_rahmen text_bold");          // Header - Calibre
                HtmlLeerTd(2, "ohne_rahmen");                               // Leer
                HtmlMakeLabel("Additional File", "ohne_rahmen text_bold");  // Header - Additional File
                HtmlLeerTd(3, "ohne_rahmen");                               // Leer
                HtmlTrClose();                                              // TR schliessen

                if ($nAnzWeapon > 0)                                    // Nur wenn Daten vorhande
                {
                    $nAnzWeaponFiles = 0;                               // Anzahl Weapon Files

                    $nMfKey = 0;

                    foreach ($aMfData AS $nMfKeyx => $aMfEntry) {
                        if ($aMfEntry['WeaponID'] == "")                // Nur Weapons anzeigen, Pcasp
                        {
                            continue;
                        }                                   //  uebergehen
//---
//- Weapon
//---
                        $nMfKey++;
                        HtmlTrOpen();                                   // TR oeffnen
                        HtmlMakeInputField(
                            "MfWeaponType[".$nMfKey."]",
                            "text",
                            "width_300px contract_info_bg",
                            $aMfEntry['WeaponType'],
                            true,
                            "",
                            "",
                            "",
                            3,
                            "class='ohne_rahmen'"
                        );
                        HtmlMakeInputField(
                            "MfSerialNo[".$nMfKey."]",
                            "text",
                            "contract_info_bg",
                            $aMfEntry['WeaponSN'],
                            true,
                            "",
                            "",
                            "",
                            1,
                            "class='ohne_rahmen'"
                        );
                        HtmlMakeInputField(
                            "MfWeaponCalibre[".$nMfKey."]",
                            "text",
                            "contract_info_bg",
                            $aMfEntry['WeaponCalibre'],
                            true,
                            "",
                            "",
                            "",
                            1,
                            "class='ohne_rahmen'"
                        );
                        HtmlMakeInputField(
                            "MfWeaponID[".$nMfKey."]",
                            "hidden",
                            "",
                            $aMfEntry['WeaponID']
                        );  // Weapon ID


//---
//- View uploaded Add File
//---
                        HtmlLeerTd(2, "ohne_rahmen");                   // Leer

                        if ($aMfEntry['WeaponUploadFile'] != "") {
                            $sMfPath = "uploads/Contracts/".$nContractRefId."/MF/";
                            HtmlMakeLabel(
                                GetExtensionSymbol(
                                    $nMenuID,
                                    $sMfPath,
                                    $aMfEntry['WeaponUploadFile'],
                                    15,
                                    15,
                                    $aMfEntry['WeaponID']
                                ),
                                "width_40px ohne_rahmen text_norm",
                                "text-align:center;"
                            );
                        } else {
                            HtmlLeerTd(1, "ohne_rahmen");
                        }               // Leere Tab Felder


//---
//- Delete, Signed Waiver, Add File Button oder View Weapon
//---
                        if ((($sRoleID == CLIENT_PMSC) ||               // PMSC darf uploaden
                                ($sRoleID == CLIENT_MRQ)) &&                // oder MRQ
                            ($sMode == "edit"))                         // nur im edit concluded Modus
                        {
                            HtmlMakeInputField(
                                "MfWeaponDelete[".$nMfKey."]",
                                "button",
                                "button_border",
                                "delete",
                                true,
                                "",
                                "",
                                "onclick=\"javascript:MfWeaponDelete('".$nMenuID."', '".$nList."', '".$aMfEntry['WeaponID']."', '".$nContractRefId."');\"",
                                1,
                                "class='ohne_rahmen'"
                            );
                            HtmlLeerTd(1, "ohne_rahmen");               // Leere Tab Felder
                            HtmlMakeInputField(
                                "MfWeaponUpload[".$nMfKey."]",
                                "button",
                                "button_border",
                                "Addition File",
                                true,
                                "",
                                "",
                                "onclick=\"javascript:MfWeaponUpload('".$nMenuID."', '".$nList."', 'MissionFolderWeapon', '".$nClientID."', '".$aMfEntry['WeaponID']."', '".$nContractRefId."', '".$sOriginalFile."');\"",
                                1,
                                "class='ohne_rahmen'"
                            );
                        } else {
                            if ($aMfEntry['WeaponFile'] != "") {
                                $nAnzWeaponFiles++;                     // Weapon File zaehler
                                HtmlMakeInputField(
                                    "MfPcaspShow[".$nMfKey."]",
                                    "button",
                                    "button_border",
                                    "view",
                                    true,
                                    "",
                                    "",
                                    "onclick=\"javascript:MfWeaponDetails('".$nMenuID."', '".$aMfEntry['WeaponID']."', '".$nContractRefId."', '".$aMfEntry['WeaponFile']."');\"",
                                    3,
                                    "class='ohne_rahmen'"
                                );
                            } else {
                                HtmlLeerTd(5, "ohne_rahmen");
                            }           // Leere Tab Felder
                        }

                        HtmlTrClose();                                  // TR schliessen
                    } // foreach

                    if (($sMode == "mail") &&
                        ($nAnzWeaponFiles > 0)) {
                        HtmlMakeLabel("select for mail", "text_table_header", "", 1);
                        HtmlMakeInputField(
                            "MailCheckW[0]",
                            "checkbox",
                            "",
                            "1",
                            false,
                            "",
                            "",
                            "",
                            1,
                            "class='ohne_rahmen' style='text-align:center;'"
                        );
                        HtmlLeerTd(($nAnzTabs - 2), "ohne_rahmen");     // Leere Tab Felder
                    }
                }
            }

            HtmlSubTableEnd();                                          // Sub Table Ende
            HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 20);             // Leerzeile
        } // if nicht WESTAFRICA


//---
//- TransitFolderFiles
//---
        TransitFolderFiles(
            $aBerechtigung,
            $nBerID,
            10,
            $nMenuID,
            $nContractRefId,
            $nList,
            $sRoleID,
            $nClientID,
            $sOriginalFile,
            $sMode,
            $aMfData,
            $aAccess4
        );

    } // MissionFolderOut()


    //---------------------------------------------------------------------------
    //- Name        :   CreatePcaspMissionFolder                                -
    //- Descript    :   Pcasp Mission Folder erzeugen                           -
    //- Args        :   (array)  $aNewMf            - Mission Folder Array      -
    //-                 (int)    $nContractRefId    - Contract Ref Id           -
    //- Ret-Values  :   (string) $sMsg              - Message bei Fehler        -
    //- created     :   24.02.2014 - B. Fischer                                 -
    //- change      :   17.03.2014 - B. Fischer                                 -
    //-                     - PrintPcaspIndividualWaiver()      eingebunden     -
    //-                  9.10.2014 - B. Fischer                                 -
    //-                     - PrintPcaspIndividualWaiver() -> ShowPdfFile.php   -
    //-                 16.01.2018 - B. Fischer                                 -
    //-                     - Weapon zugefuegt                                  -
    //---------------------------------------------------------------------------

    function CreatePcaspMissionFolder($aNewMf, $nContractRefId)
    {
        $aAddPdf = [];
        foreach ($aNewMf AS $nNewMfKey => $aNewMfEntry) {
            $pdf = new PDF();                                          // Neues PDF Object

            if ($aNewMfEntry['PcaspID'] > 0)                            // Pcasp ?
            {
                $aAddPdf[$nNewMfKey] = PrintPcaspMissionFolder(
                    $pdf,
                    $aNewMfEntry['ID'],
                    $aNewMfEntry['PcaspID'],
                    $nContractRefId
                );
                $sSaveFileName = zeigePdf(
                    $pdf,
                    "",
                    $nContractRefId,
                    $aNewMfEntry['PcaspID'],
                    $aNewMfEntry['WeaponID'],
                    "PcaspMissionFolder",
                    true
                );    // Files -> Array
                $aAddPdf[$nNewMfKey]['SaveFile'] = $sSaveFileName;              // Filenamen erzeugen
                $aAddPdf[$nNewMfKey]['PcaspId'] = $aNewMfEntry['PcaspID'];      // Pcasp ID anfuegen
                $aAddPdf[$nNewMfKey]['WeaponID'] = 0;                           // Weapon ID anfuegen
            }

            if ($aNewMfEntry['WeaponID'] > 0)                           // Weapon
            {
                $aAddPdf[$nNewMfKey] = GetWeaponFiles(
                    $pdf,
                    $aNewMfEntry['ID'],
                    $aNewMfEntry['WeaponID'],
                    $nContractRefId
                ); // Files -> Array

                // Wenn ein Weapon Deckblatt benoetigt wird, mit zeigePdf() arbeiten
                //      $sSaveFileName = zeigePdf($pdf, "", $nContractRefId, $aNewMfEntry['PcaspID'], $aNewMfEntry['WeaponID'], "PcaspMissionFolder", true);    // Files -> Array
                // Ansonsten werden die bestehenden Weapon Files bei VerkettePdfFiles() verkettet
                $sSaveFileName = "MF_W_".$aNewMfEntry['WeaponID'].".pdf";     // Filename erzeugen
                $aAddPdf[$nNewMfKey]['SaveFile'] = $sSaveFileName;              // Filename an Array haengen
                $aAddPdf[$nNewMfKey]['WeaponID'] = $aNewMfEntry['WeaponID'];    // Weapon ID anfuegen
                $aAddPdf[$nNewMfKey]['PcaspId'] = 0;                            // Pcasp ID anfuegen
            }
        } // foreach

        //DebugArray($aAddPdf, "MissionFolder - ". __FUNCTION__ ." - ". __LINE__ ." - aAddPdf", DEBUG_LOGFILE); // Debugausgabe des Arrays

        VerkettePdfFiles($nContractRefId, $aAddPdf);                    // Files zu einem PDF verketten
    } // CreatePcaspMissionFolder()


    //---------------------------------------------------------------------------
    //- Name        :   DeleteMissionFolderFile                                 -
    //- Descript    :   Mission Folder File deaktivieren                        -
    //- Args        :   (array)  $aPostData         - POST Daten                -
    //-                 (int)    $nDsnr             - Datensatz ID              -
    //-                 (int)    $nContractRefId    - Contract Ref Id           -
    //- Ret-Values  :   (string) $sMsg              - Message bei Fehler        -
    //- created     :   22.09.2014 - B. Fischer                                 -
    //- change      :                                                           -
    //---------------------------------------------------------------------------

    function DeleteMissionFolderFile($aPostData, $nDsnr, $nContractRefId)
    {
        global $bSqlExecAUS;
        $sMsg = "";

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
        }

        $sSql = "UPDATE TransitFolderFiles SET UplFileAktiv = 0 WHERE ID = ".$nDsnr." AND ContractRefID = ".$nContractRefId.";";
        //ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);

            if ($aDbResult == false) {
                ProtocN(
                    "MissionFolder: Problems occurred when saving",
                    $sSql,
                    false,
                    __FUNCTION__,
                    __LINE__,
                    "Err.log"
                );
                $sMsg .= "MissionFolder - DeleteMissionFolderFile: Problems occurred when saving<br>";
            } else {
                InsertContractLastAction($nContractRefId, "Mission Folder changed.");
            }
        } else {
            ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        return $sMsg;
    } // DeleteMissionFolderFile()


    //---------------------------------------------------------------------------
    //- Name        :   DeleteMissionFolderPcasp                                -
    //- Descript    :   Pcasp aus Mission Folder deaktivieren                   -
    //- Args        :   (array)  $aPostData         - POST Daten                -
    //-                 (int)    $nMfPcaspId        - Pcasp ID                  -
    //-                 (int)    $nContractRefId    - Contract Ref Id           -
    //- Ret-Values  :   (string) $sMsg              - Message bei Fehler        -
    //- created     :   24.02.2014 - B. Fischer                                 -
    //- change      :                                                           -
    //---------------------------------------------------------------------------

    function DeleteMissionFolderPcasp($aPostData, $nMfPcaspId, $nContractRefId)
    {
        global $bSqlExecAUS;
        $sMsg = "";

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
        }

        $sSql = "UPDATE ContractMissionFolder SET MfActive = 0 WHERE PcaspID = ".$nMfPcaspId." AND ContractRefID = ".$nContractRefId.";";
        //ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);

            if ($aDbResult == false) {
                ProtocN(
                    "MissionFolder: Problems occurred when saving",
                    $sSql,
                    false,
                    __FUNCTION__,
                    __LINE__,
                    "Err.log"
                );
                $sMsg .= "MissionFolder - DeleteMissionFolderPcasp: Problems occurred when saving<br>";
            } else {
                InsertContractLastAction($nContractRefId, "Mission Folder changed.");
            }
        } else {
            ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        return $sMsg;
    } // DeleteMissionFolderPcasp()


    //---------------------------------------------------------------------------
    //- Name        :   DeleteMissionFolderWeapon                               -
    //- Descript    :   Weapon aus Mission Folder deaktivieren                  -
    //- Args        :   (array)  $aPostData         - POST Daten                -
    //-                 (int)    $nMfWeaponId       - Weapon ID                 -
    //-                 (int)    $nContractRefId    - Contract Ref Id           -
    //- Ret-Values  :   (string) $sMsg              - Message bei Fehler        -
    //- created     :   15.01.2018 - B. Fischer                                 -
    //- change      :                                                           -
    //---------------------------------------------------------------------------

    function DeleteMissionFolderWeapon($aPostData, $nMfWeaponId, $nContractRefId)
    {
        global $bSqlExecAUS;
        $sMsg = "";

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
        }

        $sSql = "UPDATE ContractMissionFolder SET MfActive = 0 WHERE WeaponID = ".$nMfWeaponId." AND ContractRefID = ".$nContractRefId.";";
        //ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);

            if ($aDbResult == false) {
                ProtocN(
                    "MissionFolder: Problems occurred when saving",
                    $sSql,
                    false,
                    __FUNCTION__,
                    __LINE__,
                    "Err.log"
                );
                $sMsg .= "MissionFolder - DeleteMissionFolderPcasp: Problems occurred when saving<br>";
            } else {
                InsertContractLastAction($nContractRefId, "Mission Folder changed.");
            }
        } else {
            ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        return $sMsg;
    } // DeleteMissionFolderWeapon()


    //---------------------------------------------------------------------------
    //- Name        :   GetMissionFolderDaten                                   -
    //- Descript    :   Mission Folder Daten aus DB lesen                       -
    //- Args        :   (int)   $nContractRefId     - Contract Ref ID           -
    //-                 (int)   $nAnzPcasp          - Anzahl Pcasp (Adr)        -
    //-                 (int)   $nAnzWeapon         - Anzahl Weapons (Adr)      -
    //- Ret-Values  :   (array) $aMfData            - array mit Mission F. Daten-
    //- created     :   24.02.2014 - B. Fischer                                 -
    //- change      :   15.01.2018 - B. Fischer                                 -
    //-                     - Fuer Weapon Anz Weapons + Pcasp ermitteln         -
    //-                     - $nAnzPcasp + $nAnzWeapon zugefuegt                -
    //---------------------------------------------------------------------------

    function GetMissionFolderDaten($nContractRefId, &$nAnzPcasp, &$nAnzWeapon)
    {
        $nDefIdx = 1;                                                   // Default Index

        $sSql = "   SELECT      cmf.*
                            , pr.PcaspRank              AS  PcaspRank
                            , c. fk_pmsc                AS  PmscID
                            , c.CompanyID               AS  SmID
                FROM        ContractMissionFolder       AS  cmf
                LEFT JOIN   PcaspRank                   AS  pr  ON  pr.ID = cmf.PcaspRankID
                LEFT JOIN   Contracts                   AS  c   ON  c.ID = cmf.ContractRefId
                WHERE       cmf.ContractRefID = ".$nContractRefId."
                AND         cmf.MfActive = 1
            ;";
        //ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aMfData = $db->GetDBAssoc($sSql);

        $sSqlAnz = "   SELECT      count(cmf.ID)               AS  AnzWeapon
                    FROM        ContractMissionFolder       AS  cmf
                    LEFT JOIN   PcaspRank                   AS  pr  ON  pr.ID = cmf.PcaspRankID
                    LEFT JOIN   Contracts                   AS  c   ON  c.ID = cmf.ContractRefId
                    WHERE       cmf.ContractRefID = ".$nContractRefId."
                                AND cmf.MfActive = 1
                                AND WeaponType IS NOT NULL
                                AND WeaponID IS NOT NULL
                ;";
        //ProtocN("MissionFolder: sSqlAnz", $sSqlAnz, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $aDummy = $db->GetDBAssoc($sSqlAnz);
        unset($db);

        $nAnzWeapon = $aDummy[$nDefIdx]['AnzWeapon'];
        $nAnzPcasp = (is_countable($aMfData) ? count($aMfData) : 0) - $nAnzWeapon;

        return $aMfData;
    } // GetMissionFolderDaten()


    //---------------------------------------------------------------------------
    //- Name        :   GetPcaspPassNr                                          -
    //- Descript    :   Pcasp Pass Nr aus DB lesen                              -
    //- Args        :   (int)    $nPassId           - Pass ID                   -
    //-                 (int)    $nPcaspId          - PCASP ID                  -
    //- Ret-Values  :   (string) $sPassnr           - Pass Nr                   -
    //- created     :   21.08.2014 - B. Fischer                                 -
    //- change      :                                                           -
    //---------------------------------------------------------------------------

    function GetPcaspPassNr($nPassId, $nPcaspId)
    {
        $sPassNr = "";
        $sSelPassEntry = $nPassId == 1 ? "PassportNumber" : "PassportNumber2";

        $sSql = "   SELECT      ".$sSelPassEntry."
                    FROM        PcaspStammdaten
                    WHERE       ID = ".$nPcaspId."
                ;";
        //ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDummy = $db->GetSqlValue($sSql, $sPassNr);
        unset($db);

        return $sPassNr;
    } // GetPcaspPassNr()


    //---------------------------------------------------------------------------
    //- Name        :   GetTransitFolderFiles                                   -
    //- Descript    :   Transit Folder Files aus DB lesen                       -
    //- Args        :   (int)    $nContractRefId    - Contract Ref Id           -
    //-                 (string) $sRoleID           - Role                      -
    //-                 (int)    $nPmscId           - Pmsc ID                   -
    //-                 (int)    $nSmId             - SM ID                     -
    //-                 (bool)   $bMyFiles          - Meine / Other Files       -
    //- Ret-Values  :   (array)  $aTfFiles          - Array mit Files           -
    //- created     :   21.09.2014 - B. Fischer                                 -
    //- change      :                                                           -
    //---------------------------------------------------------------------------

    function GetTransitFolderFiles($nContractRefId, $sRoleID, $nPmscId, $nSmId, $bMyFiles = false, $sFilesFrom = "")
    {
        $sAddWhere = "";

        switch ($sRoleID) {
            case CLIENT_MRQ:                                            // MRQ
                if ($sFilesFrom == "PMSC") {
                    $sAddWhere = " AND PmscID = UplFileOwner ";
                } elseif ($sFilesFrom == "SM") {
                    $sAddWhere = " AND SmID = UplFileOwner ";
                }
                break;

            case CLIENT_REEDER:                                         // Ship Manager
            case CLIENT_BROKER:                                         // Broker
                $sAddWhere = $bMyFiles == true ? " AND SmID = UplFileOwner " : " AND AccessSm = 1 ";
                break;

            case CLIENT_PMSC:                                           // PMSC
                $sAddWhere = $bMyFiles == true ? " AND PmscID = UplFileOwner " : " AND AccessPmsc = 1 ";
                break;
        } // switch

        $sSql = "   SELECT      *
                FROM        TransitFolderFiles
                WHERE       ContractRefId = ".$nContractRefId."
                            AND UplFileAktiv = 1
                            ".$sAddWhere."
            ;";
        //ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aTfFiles = $db->GetDBAssoc($sSql);
        unset($db);

        return $aTfFiles;
    } // GetTransitFolderFiles()


    //---------------------------------------------------------------------------
    //- Name        :   GetTransitFolderFilenameById                            -
    //- Descript    :   Transit Folder Filename Anhand der ID aus DB lesen      -
    //- Args        :   (int)    $nId           - Db Id                         -
    //- Ret-Values  :   (array)  $sTsFilename   - Array mit Filesnamen          -
    //- created     :   22.09.2014 - B. Fischer                                 -
    //- change      :                                                           -
    //---------------------------------------------------------------------------

    function GetTransitFolderFilenameById($nId)
    {
        $sTsFilename = "";
        $sSql = "SELECT UplFileName FROM TransitFolderFiles WHERE ID='".$nId."';";
        //ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDummy = $db->GetSqlValue($sSql, $sTsFilename);
        unset($db);

        return $sTsFilename;
    } // GetTransitFolderFilenameById()


    //---------------------------------------------------------------------------
    //- Name        :   GetTransitFolderPcaspFiles                              -
    //- Descript    :   Transit Folder Pcasp Filename aus DB lesen              -
    //- Args        :   (int)    $nContractRefId    - Contract Ref ID           -
    //- Ret-Values  :   (array)  $aPcaspFiles       - Array mit Filenamen       -
    //- created     :   22.09.2014 - B. Fischer                                 -
    //- change      :                                                           -
    //---------------------------------------------------------------------------

    function GetTransitFolderPcaspFiles($nContractRefId)
    {
        $sSql = "   SELECT      PcaspFile
                FROM        ContractMissionFolder
                WHERE       ContractRefId = ".$nContractRefId."
                            AND MfActive = 1
            ;";

        //ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aPcaspFiles = $db->GetDBAssoc($sSql);
        unset($db);

        return $aPcaspFiles;
    } // GetTransitFolderPcaspFiles()


    //---------------------------------------------------------------------------
    //- Name        :   GetTransitFolderWeaponFiles                             -
    //- Descript    :   Transit Folder Weapon Filename aus DB lesen             -
    //- Args        :   (int)    $nContractRefId    - Contract Ref ID           -
    //- Ret-Values  :   (array)  $aWeaponFiles      - Array mit Filenamen       -
    //- created     :   27.02.2018 - B. Fischer                                 -
    //- change      :                                                           -
    //---------------------------------------------------------------------------

    function GetTransitFolderWeaponFiles($nContractRefId)
    {
        $sSql = "   SELECT      WeaponFile
                FROM        ContractMissionFolder
                WHERE       ContractRefId = ".$nContractRefId."
                            AND MfActive = 1
            ;";

        //ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aWeaponFiles = $db->GetDBAssoc($sSql);
        unset($db);

        return $aWeaponFiles;
    } // GetTransitFolderWeaponFiles()


    //---------------------------------------------------------------------------
    //- Name        :   GetUserDaten                                            -
    //- Descript    :   Userdaten aus DB lesen                                  -
    //- Args        :   (int)    $nUID          - User ID                       -
    //- Ret-Values  :   (array)  $aUser         - Array mit Userdaten           -
    //- created     :   23.09.2014 - B. Fischer                                 -
    //- change      :                                                           -
    //---------------------------------------------------------------------------

    function GetUserDaten($nUID)
    {
        $sSql = "   SELECT      u.UserName      AS  UserName
                            , u.eMail       AS  eMail
                            , c.Name        AS  Company
                            , c.ZipCode     AS  ZipCode
                            , c.Town        AS  Town
                            , c.Street      AS  Street
                            , c.HouseNo     AS  HouseNo
                FROM        lov_user        AS  u
                LEFT JOIN   lov_clients     AS  c   ON  c.ID = u.fk_company
                WHERE       u.User_ID = ".$nUID."
            ;";
        //ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aUser = $db->GetDBAssoc($sSql);
        unset($db);

        return $aUser;
    } // GetUserDaten()


    //---------------------------------------------------------------------------
    //- Name        :   GetWeaponFiles                                          -
    //- Descript    :   Weapon Files aus System lesen                           -
    //- Args        :   (zeiger) $pdf               - PDF file pointer          -
    //-                 (int)    $nMfDsnr           - Mission Folder DatensatzID-
    //-                 (int)    $nWeaponID         - Weapon ID                 -
    //-                 (int)    $nContractRefId    - Contract Ref Id           -
    //- Ret-Values  :   (string) $sMsg              - Message bei Fehler        -
    //- created     :   15.01.2018 - B. Fischer                                 -
    //- change      :                                                           -
    //---------------------------------------------------------------------------

    function GetWeaponFiles($pdf, $nMfDsnr, $nWeaponID, $nContractRefId)
    {
        $aAddPdf = [];
        $nDefIdx = 1;                                                   // Default Index

        $sSql = "   SELECT      PurchaseDocument
                            , ExportCertificate
                            , EUC
                            , OGCTL
                            , DecommissionCertificate
                            , SoldDestroyDoc
                FROM        Weapons
                WHERE       ID = ".$nWeaponID."
            ;";
        //ProtocN("Weapons: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();                                     // Neues DB Object
        $aWeaponFiles = $db->GetDBAssoc($sSql);                       // Query
        unset($db);                                                     // DB Object zerstoeren

        //DebugArray($aWeaponFiles, "MissionFolder - ". __FUNCTION__ ." - ". __LINE__ ." - aWeaponFiles", DEBUG_LOGFILE);   // Debugausgabe des Arrays

        $aWeaponFiles[$nDefIdx]['PurchaseDocument'] != "" ? $aAddPdf[] = $aWeaponFiles[$nDefIdx]['PurchaseDocument'] : "";
        $aWeaponFiles[$nDefIdx]['ExportCertificate'] != "" ? $aAddPdf[] = $aWeaponFiles[$nDefIdx]['ExportCertificate'] : "";
        $aWeaponFiles[$nDefIdx]['EUC'] != "" ? $aAddPdf[] = $aWeaponFiles[$nDefIdx]['EUC'] : "";
        $aWeaponFiles[$nDefIdx]['OGCTL'] != "" ? $aAddPdf[] = $aWeaponFiles[$nDefIdx]['OGCTL'] : "";
        $aWeaponFiles[$nDefIdx]['DecommissionCertificate'] != "" ? $aAddPdf[] = $aWeaponFiles[$nDefIdx]['DecommissionCertificate'] : "";
        $aWeaponFiles[$nDefIdx]['SoldDestroyDoc'] != "" ? $aAddPdf[] = $aWeaponFiles[$nDefIdx]['SoldDestroyDoc'] : "";

        return $aAddPdf;
    } // GetWeaponFiles()


    //---------------------------------------------------------------------------
    //- Name        :   MailMissionFolder                                       -
    //- Descript    :   Transit Folder Mail zusammenstellen / versenden         -
    //- Args        :   (array)  $aPostData         - POST Daten                -
    //-                 (int)    $nContractRefId    - Contract Ref ID           -
    //-                 (string) $sRoleID           - Role ID                   -
    //-                 (int)    $nUID              - User ID                   -
    //- Ret-Values  :   (string) $sMsg              - Fehlernachricht           -
    //- created     :   22.09.2014 - B. Fischer                                 -
    //- change      :   23.09.2014 - B. Fischer                                 -
    //-                     - GetUserDaten()        eingebunden                 -
    //-                  2.10.2014 - B. Fischer                                 -
    //-                     - ZipFile()             eingebunden                 -
    //-                  8.10.2014 - B. Fischer                                 -
    //-                     - PCASP Files nur versenden, wenn selektiert        -
    //-                 27.02.2018 - B. Fischer                                 -
    //-                     - Weapon Files eingebunden                          -
    //---------------------------------------------------------------------------

    function MailMissionFolder($aPostData, $nContractRefId, $sRoleID, $nUID)
    {
        global $bMailExecAUS;
        $nDefIdx = 1;
        $aMailAttachment = [];
        $sMailMsg = "";
        $sPcaspPath = "Documents/Contracts/".$nContractRefId."/";
        $sMfFilePath = "uploads/Contracts/".$nContractRefId."/MF/";
        $sMfMailText = "";

        if ($bMailExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN VERSANDT.</h1><br>\n");
            DebugArray(
                $aPostData,
                "MissionFolder - ".__FUNCTION__." - ".__LINE__." - PostData",
                DEBUG_LOGFILE
            );    // Debugausgabe des Arrays
        }

        $aUser = GetUserDaten($nUID);
        //ProtocN("MissionFolder: sRoleID", $sRoleID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($sRoleID == CLIENT_MRQ) {
            $aUser[$nDefIdx]['Company'] == "" ? $aUser[$nDefIdx]['Company'] = "MRQ Octopus UG" : "";
            $aUser[$nDefIdx]['ZipCode'] == "" ? $aUser[$nDefIdx]['ZipCode'] = "28359" : "";
            $aUser[$nDefIdx]['Town'] == "" ? $aUser[$nDefIdx]['Town'] = "Bremen" : "";
            $aUser[$nDefIdx]['Street'] == "" ? $aUser[$nDefIdx]['Street'] = "Marcusallee" : "";
            $aUser[$nDefIdx]['HouseNo'] == "" ? $aUser[$nDefIdx]['HouseNo'] = "16" : "";
        }
        //DebugArray($aUser, "MissionFolder - ". __FUNCTION__ ." - ". __LINE__ ." - aUser", DEBUG_LOGFILE); // Debugausgabe des Arrays

        if (((is_countable($aPostData['MailCheck']) ? count(
                    $aPostData['MailCheck']
                ) : 0) > 0) ||                     // Nur wenn Files selektiert wurden
            ($aPostData['MailCheckP'][0] == 1) ||                     //  oder PCASP
            ($aPostData['MailCheckW'][0] == 1))                         //  oder Weapons
        {
            if ($aPostData['MailCheckP'][0] == 1)                       // PCASP Files versenden?
            {
                $aPcaspFiles = GetTransitFolderPcaspFiles($nContractRefId); // PCASP Files aus DB lesen
                //DebugArray($aPcaspFiles, "MissionFolder - ". __FUNCTION__ ." - ". __LINE__ ." - aPcaspFiles", DEBUG_LOGFILE); // Debugausgabe des Arrays

                foreach ($aPcaspFiles AS $aPcaspFilesEntry)             // Alle PCASP Files
                {
                    $sZipFilename = ZipFile($sPcaspPath, $aPcaspFilesEntry['PcaspFile']);
                    $aMailAttachment[] = $sZipFilename;                 // -> Attachment
                } // foreach
            }

            if ($aPostData['MailCheckW'][0] == 1)                       // Weapon Files versenden?
            {
                $aWeaponFiles = GetTransitFolderWeaponFiles($nContractRefId);   // Weapon Files aus DB lesen
                //DebugArray($aWeaponFiles, "MissionFolder - ". __FUNCTION__ ." - ". __LINE__ ." - aWeaponFiles", DEBUG_LOGFILE);   // Debugausgabe des Arrays

                foreach ($aWeaponFiles AS $aWeaponFilesEntry)           // Alle Weapon Files
                {
                    $sZipFilename = ZipFile($sPcaspPath, $aWeaponFilesEntry['WeaponFile']);
                    $aMailAttachment[] = $sZipFilename;                 // -> Attachment
                } // foreach
            }

            if ((is_countable($aPostData['MailCheck']) ? count(
                    $aPostData['MailCheck']
                ) : 0) > 0)                     // Uploaded Files ?
            {
                foreach ($aPostData['MailCheck'] AS $nMailKey => $aMailEntry)   // Selektierte Files
                {
                    if ($nMailKey == 0) {
                        continue;
                    }

                    $sFilename = GetTransitFolderFilenameById($nMailKey);   // Filenamen aus DB lesen
                    $sZipFilename = ZipFile($sMfFilePath, $sFilename);
                    $aMailAttachment[] = $sZipFilename;                     // -> Attachment
                } // foreach
            }

            if ($bMailExecAUS == true)                                      // Senden aktiviert ?
                //DebugArray($aMailAttachment, "MissionFolder - ". __FUNCTION__ ." - ". __LINE__ ." - aMailAttachment", DEBUG_LOGFILE); // Debugausgabe des Arrays

            {
                $sMfMailText .= "Please do NOT respond to this message but send your information to the contact data contained in this message. Thank you.\n\n";
            }
            $sMfMailText .= "This mail was generated by:\n";
            $sMfMailText .= $aUser[$nDefIdx]['UserName']."\n";
            $sMfMailText .= $aUser[$nDefIdx]['eMail']."\n";
            $sMfMailText .= $aUser[$nDefIdx]['Company']."\n";
            $sMfMailText .= $aUser[$nDefIdx]['ZipCode']." ".$aUser[$nDefIdx]['Town']."\n";
            $sMfMailText .= $aUser[$nDefIdx]['Street']." ".$aUser[$nDefIdx]['HouseNo']."\n\n";

            $sMfMailEmpf = SecureInput($aPostData['MfMailEmpf']);       // Mail Empfaenger
            $sMfMailText .= SecureInput($aPostData['MfMailText']);      // Mail Text
            //ProtocN("MissionFolder: sMfMailText", $sMfMailText, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bMailExecAUS == false)                                 // Senden aktiviert ?
            {
                $sMailMsg = _SendeMail($sMfMailEmpf, "", "", "Transit Folder", $sMfMailText, "TF", $aMailAttachment);
            }   // Mail versenden
        } else {
            echo "<script type='text/javascript'> alert('No Files selected'); </script>";
        }   // Fehlerhinweis

        if ($sMailMsg == "") {
            $sMailMsg = "OK";
        }

        return $sMailMsg;                                               // Zurueck mit Wert aus Mail send
    } // MailMissionFolder()


    //---------------------------------------------------------------------------
    //- Name        :   MyGetPmscIdByPcaspId                                    -
    //- Descript    :   PMSC ID des PCASP aus DB lesen                          -
    //-                     Wegen Depot PCASP muss diese ID nachgeladen werden  -
    //- Args        :   (int)   $nPcaspId       - PCASP ID                      -
    //- Ret-Values  :   (int)   $nPmscId        - PMSC ID des PCASP             -
    //- created     :   12.02.2018 - B. Fischer                                 -
    //- change      :                                                           -
    //---------------------------------------------------------------------------

    function MyGetPmscIdByPcaspId($nPcaspId)
    {
        $nPmscId = "";

        $sSql = "   SELECT      PmscID
                FROM        PcaspStammdaten
                WHERE       ID = ".$nPcaspId."
            ;";
        $db = new db();
        $adummy = $db->GetSqlValue($sSql, $nPmscId);
        unset($db);

        return $nPmscId;
    } // MyGetPmscIdByPcaspId()


    //---------------------------------------------------------------------------
    //- Name        :   SaveMissionFolder                                       -
    //- Descript    :   Mission Folder Pcasp speichern                          -
    //- Args        :   (array)  $aPostData         - POST Daten                -
    //-                 (int)    $nContractRefId    - Contract Ref Id           -
    //- Ret-Values  :   (string) $sMsg              - Message bei Fehler        -
    //- created     :   24.02.2014 - B. Fischer                                 -
    //- change      :   21.08.2014 - B. Fischer                                 -
    //-                     - $sMfPass zugefuegt                                -
    //-                 23.09.2014 - B. Fischer                                 -
    //-                     - Beim reaktivieren, alte Pass Info uebernehmen     -
    //-                 15.01.2018 - B. Fischer                                 -
    //-                     - Speichern Weapons zugefuegt                       -
    //-                 26.02.2018 - B. Fischer                                 -
    //-                     - $aPcaspMf + $aWeaponMf zugefuegt                  -
    //---------------------------------------------------------------------------

    function SaveMissionFolder($aPostData, $nContractRefId)
    {
        global $bSqlExecAUS;
        $nDefIdx = 1;
        $sMsg = "";
        $bNew = false;
        $aNewMf = [];
        $aPcaspMf = [];
        $aWeaponMf = [];

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
            DebugArray(
                $aPostData,
                "MissionFolder - ".__FUNCTION__." - ".__LINE__." - PostData",
                DEBUG_LOGFILE
            );    // Debugausgabe des Arrays

            foreach ($aPostData['MfWeaponID'] AS $nMfKey => $aMfEntry) {
                ProtocN(
                    "MissionFolder: aPostData['MfWeaponID']",
                    $aPostData['MfWeaponID'],
                    false,
                    __FUNCTION__,
                    __LINE__,
                    DEBUG_LOGFILE
                );
                DebugArray(
                    $aPostData['MfWeaponID'],
                    "MissionFolder - ".__FUNCTION__." - ".__LINE__." - aPostData['MfWeaponID']",
                    DEBUG_LOGFILE
                );   // Debugausgabe des Arrays
            }
        }

        if ($sMsg == "")                                                // Wenn kein Fehler vorliegt
        {
//---
//- Pcasp speichern
//---
            if ((is_countable($aPostData['MfPcaspId']) ? count(
                    $aPostData['MfPcaspId']
                ) : 0) > 0)                     // PCASP vorhanden ?
            {
                foreach ($aPostData['MfPcaspId'] AS $nMfKey => $aMfEntry) {
                    $sMfPcaspName = SecureInput($aPostData['MfPcaspName'][$nMfKey]);
                    $sMfPcaspId = SecureInput($aPostData['MfPcaspId'][$nMfKey]);
                    $sMfPass = SecureInput($aPostData['MfPass'][$nMfKey]);
                    $sMfPcaspRank = SecureInput($aPostData['Rank'][$nMfKey]);

                    if ($sMfPcaspName == "") {
                        continue;
                    }

                    $sSqlMfCheck = " SELECT  ID
                                            , PcaspPass
                                    FROM    ContractMissionFolder
                                    WHERE   PcaspID = ".$sMfPcaspId."
                                            AND ContractRefID = ".$nContractRefId."
                                ;";
                    //ProtocN("MissionFolder: sSqlMfCheck", $sSqlMfCheck, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    $db = new db();                         // Neues DB Object
                    $aMfCheckData = $db->GetDBAssoc($sSqlMfCheck);    // Query
                    unset($db);                                         // DB Object zerstoeren
                    (is_countable($aMfCheckData) ? count(
                        $aMfCheckData
                    ) : 0) > 0 ? $bNew = false : $bNew = true;    // Update oder Insert

                    if ($bNew == false)                                 // Update
                    {
                        if ($sMfPass == "") {
                            $sMfPass = $aMfCheckData[1]['PcaspPass'];
                        }

                        $sSqlMf = " UPDATE  ContractMissionFolder
                                        SET       PcaspID       = ".$sMfPcaspId."
                                                , PcaspName     = '".$sMfPcaspName."'
                                                , PcaspRankID   = ".$sMfPcaspRank."
                                                , PcaspPass     = ".$sMfPass."
                                                , MfActive      = 1
                                        WHERE   ID = ".$aMfCheckData[$nDefIdx]['ID']."
                                                AND ContractRefID = ".$nContractRefId."
                            ;";
                    } else                                                // Insert
                    {
                        $sSqlMf = "INSERT INTO ContractMissionFolder
                                                    (
                                                        PcaspID
                                                        , ContractRefID
                                                        , PcaspName
                                                        , PcaspRankID
                                                        , PcaspPass

                                                    )
                                                VALUES
                                                    (
                                                        ".$sMfPcaspId."
                                                        , ".$nContractRefId."
                                                        , '".$sMfPcaspName."'
                                                        , ".$sMfPcaspRank."
                                                        , 1

                                                    )
                            ;";
                    }
                    //ProtocN("MissionFolder: sSqlMf", $sSqlMf, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                    if ($bSqlExecAUS == false) {
                        $db = new db();                         // Neues DB Object
                        $aDbResult = $db->execute($sSqlMf);            // Query

                        if ($aDbResult == false)                        // Fehler beim speichern
                        {
                            ProtocN(
                                "MissionFolder: Problems occurred when saving Mission Folder",
                                $sSqlMf,
                                false,
                                __FUNCTION__,
                                __LINE__,
                                "Err.log"
                            );
                            $sMsg .= "MissionFolder: Problems occurred when saving Mission Folder<br>";
                        }

                        if ($bNew == true)                              // Insert ?
                        {
                            $aPcaspMf[$nMfKey]['ID'] = $db->insert_id();
                        } // neue ID uebernehmen
                        else                                            // Update
                        {
                            $aPcaspMf[$nMfKey]['ID'] = $aMfCheckData[$nDefIdx]['ID'];
                        }    // ID uebernehmen

                        $aPcaspMf[$nMfKey]['PcaspID'] = $sMfPcaspId;    // Pcasp ID uebernehmen
                        $aPcaspMf[$nMfKey]['WeaponID'] = 0;             // Weapon ID

                        unset($db);                                     // DB Object zerstoeren
                    } else                                                // Debug Mode
                    {
                        ProtocN("MissionFolder: sSqlMf", $sSqlMf, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    }
                } // foreach
            }

//---
//- Weapons speichern
//---
            //DebugArray($aPostData, "MissionFolder - ". __FUNCTION__ ." - ". __LINE__ ." - PostData", DEBUG_LOGFILE);  // Debugausgabe des Arrays

            if ((is_countable($aPostData['MfWeaponID']) ? count(
                    $aPostData['MfWeaponID']
                ) : 0) > 0)                    // Weapons vorhanden ?
            {
                foreach ($aPostData['MfWeaponID'] AS $nMfKey => $aMfEntry) {
                    $sMfWeaponType = SecureInput($aPostData['MfWeaponType'][$nMfKey]);
                    $sMfWeaponId = SecureInput($aPostData['MfWeaponID'][$nMfKey]);
                    $sMfSerialNo = SecureInput($aPostData['MfSerialNo'][$nMfKey]);
                    $sMfCalibre = SecureInput($aPostData['MfWeaponCalibre'][$nMfKey]);

                    if ($sMfWeaponType == "")                           // Leeren Typ uebergehen
                    {
                        continue;
                    }

                    $sSqlMfCheck = " SELECT  ID
                                            , WeaponID
                                    FROM    ContractMissionFolder
                                    WHERE   WeaponID = ".$sMfWeaponId."
                                            AND ContractRefID = ".$nContractRefId."
                                ;";
                    //ProtocN("MissionFolder: sSqlMfCheck", $sSqlMfCheck, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    $db = new db();                         // Neues DB Object
                    $aMfCheckData = $db->GetDBAssoc($sSqlMfCheck);    // Query
                    unset($db);                                         // DB Object zerstoeren
                    (is_countable($aMfCheckData) ? count(
                        $aMfCheckData
                    ) : 0) > 0 ? $bNew = false : $bNew = true;    // Update oder Insert

                    if ($bNew == false)                                 // Update
                    {
                        $sSqlMf = " UPDATE  ContractMissionFolder
                                        SET       WeaponID      = ".$sMfWeaponId."
                                                , WeaponType    = '".$sMfWeaponType."'
                                                , WeaponSN      = '".$sMfSerialNo."'
                                                , WeaponCalibre = '".$sMfCalibre."'
                                                , MfActive      = 1
                                        WHERE   ID = ".$aMfCheckData[$nDefIdx]['ID']."
                                                AND ContractRefID = ".$nContractRefId."
                            ;";
                    } else                                                // Insert
                    {
                        $sSqlMf = "INSERT INTO ContractMissionFolder
                                                    (
                                                        WeaponID
                                                        , ContractRefID
                                                        , WeaponType
                                                        , WeaponSN
                                                        , WeaponCalibre

                                                    )
                                                VALUES
                                                    (
                                                        ".$sMfWeaponId."
                                                        , ".$nContractRefId."
                                                        , '".$sMfWeaponType."'
                                                        , '".$sMfSerialNo."'
                                                        , '".$sMfCalibre."'

                                                    )
                            ;";
                    }
                    //ProtocN("MissionFolder: sSqlMf", $sSqlMf, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                    if ($bSqlExecAUS == false)                          // Debug Modus ?
                    {
                        $db = new db();                         // Neues DB Object
                        $aDbResult = $db->execute($sSqlMf);            // Query

                        if ($aDbResult == false)                        // Fehler beim Speichern
                        {
                            ProtocN(
                                "MissionFolder: Problems occurred when saving Mission Folder",
                                $sSqlMf,
                                false,
                                __FUNCTION__,
                                __LINE__,
                                "Err.log"
                            );
                            $sMsg .= "MissionFolder: Problems occurred when saving Mission Folder<br>";
                        }

                        if ($bNew == true)                              // Insert ?
                        {
                            $aWeaponMf[$nMfKey]['ID'] = $db->insert_id();
                        } // neue ID uebernehmen
                        else                                            // Update
                        {
                            $aWeaponMf[$nMfKey]['ID'] = $aMfCheckData[$nDefIdx]['ID'];
                        }    // ID uebernehmen

                        $aWeaponMf[$nMfKey]['WeaponID'] = $sMfWeaponId; // Weapon ID uebernehmen
                        $aWeaponMf[$nMfKey]['PcaspID'] = 0;            // Pcasp ID

                        unset($db);                                     // DB Object zerstoeren
                    } else                                                // Debug Mode
                    {
                        ProtocN("MissionFolder: sSqlMf", $sSqlMf, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    }
                } // foreach
            }
        }

        //DebugArray($aPcaspMf, "MissionFolder - ". __FUNCTION__ ." - ". __LINE__ ."  - aPcaspMf", DEBUG_LOGFILE);  // Debugausgabe des Arrays
        //DebugArray($aWeaponMf, "MissionFolder - ". __FUNCTION__ ." - ". __LINE__ ." - aWeaponMf", DEBUG_LOGFILE); // Debugausgabe des Arrays

        $aNewMf = array_merge($aPcaspMf, $aWeaponMf);                   // Array zusammenkopieren

        //DebugArray($aNewMf, "MissionFolder - ". __FUNCTION__ ." - ". __LINE__ ." - aNewMf", DEBUG_LOGFILE);   // Debugausgabe des Arrays

        if ($bSqlExecAUS == false)                                      // Speichermodus aktiv
        {
            CreatePcaspMissionFolder($aNewMf, $nContractRefId);
        }         // Pcasp Mission Folder erzeugen

        return $sMsg;                                                   // zurueck mit Fehlertext
    } // SaveMissionFolder()


    //---------------------------------------------------------------------------
    //- Name        :   SelectPcaspPass                                         -
    //- Descript    :   HTML Selectionsbox (DropDown) PMSC                      -
    //- Args        :   (int)    $nPcaspId          - Pcasp ID                  -
    //-                 (string) $sStyleFirst       - Style                     -
    //- Ret-Values  :   keine (void)                                            -
    //- created     :   20.08.2014 - B. Fischer                                 -
    //- changes     :                                                           -
    //---------------------------------------------------------------------------

    function SelectPcaspPass($nPcaspId, $nMfKey, $nPassId)
    {
        $nDefIdx = 1;
        $aPass = ['1', '2'];

        //DebugArray($aPass, "MissionFolder - SelectPcaspPass - $aPass");       // Debug Ausgabe

//---
//- Passdaten aus DB lesen
//---
        $sSql = "   SELECT      PassportNumber  AS PassportNumber1
                                , PassportNumber2
                                , PassDateIssued2
                                , PassValidUntil2
                                , Pass2FileName
                                , PlaceIssued2
                    FROM        PcaspStammdaten
                    WHERE       ID = ".$nPcaspId."
                ;";
        //ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aPcasp = $db->GetDBAssoc($sSql);
        unset($db);
        //DebugArray($aPcasp, "MissionFolder - SelectPcaspPass - aPcasp");  // Debug Ausgabe

        if (($aPcasp[$nDefIdx]['PassportNumber2'] != "") &&
            ($aPcasp[$nDefIdx]['PassDateIssued2'] != "") &&
            ($aPcasp[$nDefIdx]['PassValidUntil2'] != "") &&
            ($aPcasp[$nDefIdx]['Pass2FileName'] != "") &&
            ($aPcasp[$nDefIdx]['PlaceIssued2'] != ""))                  // Nur wenn Pass 2 Daten vorhande
        {
            echo "<TD class='ohne_rahmen norm_text'>\n";
            echo "<SELECT name='MfPass[".$nMfKey."]' id='MfPass[".$nMfKey."]'>\n";  // Pass selektieren

            foreach ($aPass AS $nKey => $aPassEntry) {
                $sTmp = "PassportNumber".($nKey + 1);
                //ProtocN("MyPcasp: sTmp", $sTmp, false, __FUNCTION__, __LINE__, "test.log");

                $sText = $aPcasp[$nDefIdx][$sTmp];
                //ProtocN("MyPcasp: sText", $sText, false, __FUNCTION__, __LINE__, "test.log");

                $nPassId == ($nKey + 1) ? $sSelect = " selected" : $sSelect = "";
                echo "<OPTION value='".($nKey + 1)."' ".$sSelect.">".$sText."</OPTION>\n";
            } // foreach

            echo "</SELECT>\n";
            echo "</TD>\n";
        } else                                                            // Pass 1 anzeigen
        {
            HtmlMakeLabel($aPcasp[$nDefIdx]['PassportNumber1'], "ohne_rahmen norm_text");
            HtmlMakeInputField("MfPass[".$nMfKey."]", "hidden", "", "1"); // Pcasp Pass
        }
    } // SelectPcaspPass()


    //---------------------------------------------------------------------------
    //- Name        :   SelectPcaspRank                                         -
    //- Descript    :   PCASP Rang selektieren                                  -
    //- Args        :   (int)   $nRank      - Rang ID                           -
    //-                 (int)   $nMfIdx     - Mission Folder Index              -
    //- Ret-Values  :   keine (void)                                            -
    //- created     :   19.03.2014 - B. Fischer                                 -
    //- change      :                                                           -
    //---------------------------------------------------------------------------

    function SelectPcaspRank($nRank, $nMfIdx)
    {
        $sSql = "   SELECT  ID
                        , PcaspRank
                FROM    PcaspRank
            ;";
        //ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aRank = $db->GetDBAssoc($sSql);
        unset($db);
        //DebugArray($aRank, "MissionFolder - SelectPaspRank - aRank"); // Debug Ausgabe

        echo "<TD class='norm_text ohne_rahmen'>\n";
        echo "<SELECT name='Rank[".$nMfIdx."]' id='Rank[".$nMfIdx."]'>\n";

        foreach ($aRank AS $nKey => $aRankEntry) {
            $nRank == $aRankEntry['ID'] ? $sFilter = "selected" : $sFilter = "";
            echo "<OPTION value='".$aRankEntry['ID']."' ".$sFilter."> ".$aRankEntry['PcaspRank']." </OPTION>\n";
        } // foreach

        echo "</SELECT>";
        echo "</TD>\n";
    } // SelectPcaspRank()


    //---------------------------------------------------------------------------
    //- Name        :   SwitchUplAccess                                         -
    //- Descript    :   Upload View Access aendern                              -
    //- Args        :   (int)    $nDsnr         - Datensatznr                   -
    //-                 (string) $sSwitchAcc    - Access On/Off                 -
    //-                 (string) $sAccess       - wessen Access (Pmsc / Sm)     -
    //- Ret-Values  :   (string) $sMsg          - Fehlernachricht               -
    //- created     :   21.09.2014 - B. Fischer                                 -
    //- change      :                                                           -
    //---------------------------------------------------------------------------

    function SwitchUplAccess($nDsnr, $sSwitchAcc, $sAccess)
    {
        global $bSqlExecAUS;
        $sMsg = "";
        $sDbAccess = $sAccess == "s" ? " AccessSm " : " AccessPmsc ";

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
        }

        $sSql = "   UPDATE  TransitFolderFiles
                SET     ".$sDbAccess." = ".$sSwitchAcc."
                WHERE   ID = ".$nDsnr."
            ;";
        //ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);

            if ($aDbResult === false) {
                ProtocN(
                    "MissionFolder: Problems occurred when switch Access",
                    $sSql,
                    false,
                    __FUNCTION__,
                    __LINE__,
                    "Err.log"
                );
                $sMsg .= "TransitFolder: Problems occurred when switch Access<br>";
            }
        } else {
            ProtocN("MissionFolder: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        return $sMsg;
    } // SwitchUplAccess()


    //---------------------------------------------------------------------------
    //- Name        :   TransitFolderFiles                                      -
    //- Descript    :   Aktensack / Files fuer Mission Folder                   -
    //- Args        :   (array)  $aBerechtigung         - Berechtigungsarray    -
    //-                 (int)    $nBerID                - Berechtigungs ID      -
    //-                 (int)    $nAnzTabs          - Anz. Tab Spalten          -
    //-                 (int)    $nMenuId           - Menu ID                   -
    //-                 (int)    $nContractRefId    - Contract Ref Id           -
    //-                 (int)    $nList             - Listen Art                -
    //-                 (string) $sRoleID           - Role ID                   -
    //-                 (string) $sOriginalFile     - Dieses php file           -
    //-                 (string) $sMode             - Modus                     -
    //-                 (array)  $aMfData           - Mission Folder Daten      -
    //-                 (array)  $aAccess4          - Access For                -
    //- Ret-Values  :   keine (void)                                            -
    //- created     :   19.09.2014 - B. Fischer                                 -
    //- change      :   23.09.2014 - B. Fischer                                 -
    //-                     - GetPmscFromContractByContractId() zugefuegt       -
    //-                     - GetShipManagerFromContractByContractId() zugefuegt-
    //-                  8.10.2014 - B. Fischer                                 -
    //-                     - Mail Datenerfassung -> MissionFolderOut()         -
    //-                 25.04.2017 - B. Fischer                                 -
    //-                     - Leserechte fuer _SESSION['TmpShow'] eingebunden   -
    //-                 15.11.2017 - B. Fischer                                 -
    //-                     - Temp Access mit Upload Berechtigung eingebunden   -
    //-                 20.06.2018 - B. Fischer                                 -
    //-                     - $aAccess4 zugefuegt                               -
    //---------------------------------------------------------------------------

    function TransitFolderFiles(
        $aBerechtigung,
        $nBerID,
        $nAnzTabs,
        $nMenuId,
        $nContractRefId,
        $nList,
        $sRoleID,
        $nClientID,
        $sOriginalFile,
        $sMode,
        $aMfData,
        $aAccess4
    ) {
        $nDefIdx = 1;                                            // Default Index
        $sMfPath = "uploads/Contracts/".$nContractRefId."/MF/"; // Pfad
        $bTmpUplAccess = false;
        $aAcc4 = [];

        //DebugArray($aAccess4, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aAccess4", DEBUG_LOGFILE);

        if (($_SESSION['TmpShow'] == 1) &&
            ($_SESSION['UploadTransitFolder'] == 1)) {
            $sRoleID = CLIENT_REEDER;
            $bTmpUplAccess = true;
        }

        switch ($sRoleID)                                               // Role auswerten
        {
            case CLIENT_REEDER:                                         // Ship Manager
            case CLIENT_BROKER:                                         // Broker
                $sAccess4 = "AccessPmsc";                             // Accessberechtigung
                $sSwitchAcc = "p";                                      // Switch Access
                break;

            case CLIENT_PMSC:                                           // PMSC
                $sAccess4 = "AccessSm";                                // Accessberechtigung
                $sSwitchAcc = "s";                                      // Switch Access
                break;
        } // switch

        $nPmscId = GetPmscFromContractByContractId($nContractRefId);
        $nSmId = GetShipManagerFromContractByContractId($nContractRefId);


//---
//- My Transit Folder Files
//---
        HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "MfAnything2"); // Sub Table oeffnen
        HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");                   // Spalten aufteilen/formatieren
        HtmlTrOpen();                                                   // TR Oeffnen

        if ($sRoleID == CLIENT_MRQ)                                     // MRQ
        {
            $sAccess4 = "AccessSm";                                    // Accessberechtigung
            $sSwitchAcc = "s";                                          // Switch Access
            HtmlMakeLabel("PMSC Transit Folder Files:", "ohne_rahmen text_bold", "", 2);    // Label anzeigen
        } else {
            HtmlMakeLabel("My Transit Folder Files:", "ohne_rahmen text_bold", "", 2);
        }      // Label anzeigen

//  ProtocN("MissionFolder: sAccess4", $sAccess4, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("MissionFolder: aBerechtigung[$nBerID]['RW']", $aBerechtigung[$nBerID]['RW'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("MissionFolder: nClientID", $nClientID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("MissionFolder: sRoleID", $sRoleID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("MissionFolder: sMode", $sMode, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("MissionFolder: nList", $nList, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("MissionFolder: _SESSION['TmpShow']", $_SESSION['TmpShow'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("MissionFolder: _SESSION['UploadTransitFolder']", $_SESSION['UploadTransitFolder'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
//  ProtocN("MissionFolder: bTmpUplAccess", $bTmpUplAccess, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


        if ((($aBerechtigung[$nBerID]['RW'] == 1) ||                    // Berechtigt fuer Upload
                ($sRoleID == CLIENT_MRQ) ||                             // MRQ darf
                ($bTmpUplAccess == true)) &&
            ($sMode != "mail") &&
            ($sMode != "edit") &&
            ($nList == CONCLUDED_CONTRACTS) &&
            (($_SESSION['TmpShow'] != 1) || ($bTmpUplAccess == true))) {
            HtmlMakeInputField(
                "DlBlankEmbForm",
                "button",
                "button_border",
                "Upload",
                true,
                "",
                "",
                "onclick=\"javascript:MfFilesUpload('".$nMenuId."', '".$nList."', 'TransitFolderFile', '".$nPmscId."', '".$nSmId."', '".$sRoleID."', '".$nContractRefId."', '".$sOriginalFile."', 'PMSC');\"",
                2,
                "class='ohne_rahmen'"
            );
        } else {
            HtmlLeerTd(1, "ohne_rahmen");
        }                               // Leere Tab Felder

        HtmlLeerTd(($nAnzTabs - 3), "ohne_rahmen");                     // Leere Tab Felder
        HtmlTrClose();                                                  // TR schliessen

        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);                  // Leerzeile
        $aTfFiles = GetTransitFolderFiles($nContractRefId, $sRoleID, $nPmscId, $nSmId, true, "PMSC");
        //DebugArray($aTfFiles, "MissionFolder - TransitFolderFiles - PMSC aTfFiles". __FUNCTION__ ." - ". __LINE__ ." - aTfFiles", DEBUG_LOGFILE); // Debugausgabe des Arrays

        HtmlTrOpen();                                                   // TR Oeffnen

        if ((is_countable($aTfFiles) ? count($aTfFiles) : 0) > 0) {
            HtmlMakeLabel("Filename", "text_table_header", "", 2);      // Label anzeigen
            HtmlMakeLabel("File", "text_table_header", "", 1);          // Label anzeigen

            if ($sMode == "mail") {
                HtmlMakeLabel("select for mail", "text_table_header", "text-align:center;", 2); // Label anzeigen
                HtmlLeerTd(1, "ohne_rahmen");                           // Leere Tab Felder
            } else {
                if (($_SESSION['TmpShow'] != 1) || ($bTmpUplAccess == true)) {
                    HtmlMakeLabel("Released for view", "text_table_header", "text-align:center;", 2);
                }   // Label anzeigen
                else {
                    HtmlLeerTd(1, "text_table_header");
                }                 // Leere Tab Felder
                HtmlLeerTd(1, "text_table_header");                     // Leere Tab Felder
            }

            HtmlLeerTd(($nAnzTabs - 6), "ohne_rahmen");                 // Leere Tab Felder
            HtmlTrOpen();                                               // TR Oeffnen

            if ((is_countable($aAccess4) ? count(
                    $aAccess4
                ) : 0) > 0)                                   // Access 4 vorhanden
            {
                foreach ($aAccess4 AS $aAccess4Entry)                   // Berechtigung durchlaufen
                {
                    $aAcc4[] = $aAccess4Entry['fk_client'];
                }            //  Berechtigte ID uebernehmen
            }

            //DebugArray($aAcc4, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aAcc4", DEBUG_LOGFILE);

            foreach ($aTfFiles AS $aTfFilesEntry) {
                // ProtocN("MissionFolder: 1 aTfFilesEntry['AccessSm']", $aTfFilesEntry['AccessSm'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                // ProtocN("MissionFolder: 1 aTfFilesEntry['AccessPmsc']", $aTfFilesEntry['AccessPmsc'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if ((($nClientID == $aTfFilesEntry['UplFileOwner']) ||  // Inhaber
                        (in_array($aTfFilesEntry['UplFileOwner'], $aAcc4)) ||
                        ($sRoleID == CLIENT_MRQ)) ||                        // MRQ darf
                    (($_SESSION['TmpShow'] == 1) &&                     // Tmp Show Access
                        ($aTfFilesEntry['AccessPmsc'] == 1 && $aTfFilesEntry['AccessSm'] == 1))) {
                    HtmlTrOpen();                                       // TR Oeffnen
                    HtmlMakeLabel(
                        $aTfFilesEntry['UplFileComment'],
                        "ohne_rahmen text_bold",
                        "",
                        2
                    );        // Label anzeigen
                    HtmlMakeLabel(
                        GetExtensionSymbol($nMenuId, $sMfPath, $aTfFilesEntry['UplFileName'], 15, 15, $nContractRefId),
                        "width_40px ohne_rahmen text_norm",
                        "text-align:center;",
                        1
                    );

                    if ($sMode == "mail") {
                        HtmlMakeInputField(
                            "MailCheck[".$aTfFilesEntry['ID']."]",
                            "checkbox",
                            "",
                            "1",
                            false,
                            "",
                            $sChkMail,
                            $sJsMail,
                            2,
                            "class='ohne_rahmen' style='text-align:center;'"
                        );
                        HtmlLeerTd(1, "ohne_rahmen");                   // Leere Tab Felder
                    } else {
                        $sChkView = $aTfFilesEntry[$sAccess4] == 1 ? "checked" : "";
                        $sJsView = "onclick=\"javascript:SetTfFileAccess(this, '".$nMenuId."', '".$nContractRefId."', '".$nList."', '".$sSwitchAcc."', '".$aTfFilesEntry['ID']."', '".$aTfFilesEntry['PmscID']."', '".$aTfFilesEntry['SmID']."', '".$sMode."', '".$sOriginalFile."');\"";

                        if (($_SESSION['TmpShow'] != 1) || ($bTmpUplAccess == true)) {
                            HtmlMakeInputField(
                                "viewaccess",
                                "checkbox",
                                "",
                                "1",
                                false,
                                "",
                                $sChkView,
                                $sJsView,
                                2,
                                "class='ohne_rahmen' style='text-align:center;'"
                            );
                            HtmlMakeInputField(
                                "DeleteTfFile",
                                "button",
                                "button_border",
                                "delete",
                                true,
                                "",
                                "",
                                "onclick=\"javascript:TfFileDelete(this, '".$nMenuId."', '".$nContractRefId."', '".$nList."', '".$aTfFilesEntry['ID']."', '".$sOriginalFile."');\"",
                                2,
                                "class='ohne_rahmen'"
                            );
                        } else {
                            HtmlLeerTd(4, "ohne_rahmen");
                        }               // Leere Tab Felder
                    }

                    HtmlLeerTd(($nAnzTabs - 6), "ohne_rahmen");         // Leere Tab Felder
                    HtmlTrClose();                                      // TR schliessen
                }
            } // foreach
        } else {
            HtmlMakeLabel("No Files available!", "ohne_rahmen text_bold_rot", "", $nAnzTabs);
            HtmlTrClose();                                              // TR schliessen
        }

        HtmlSubTableEnd();                                              // Sub Table schliessen


//---
//- Other Transit Folder Files
//---
        HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "MfAnything3"); // Sub Table oeffnen
        HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");                   // Spalten aufteilen/formatieren
        HtmlTrOpen();                                                   // TR Oeffnen

        if ($sRoleID == CLIENT_MRQ)                                     // MRQ
        {
            HtmlMakeLabel("Ship Manager Transit Folder Files:", "ohne_rahmen text_bold", "", 2);    // Label anzeigen
            $sAccess4 = "AccessPmsc";                                  // Accessberechtigung
            $sSwitchAcc = "p";                                          // Switch Access
        } else {
            HtmlMakeLabel("Other Transit Folder Files:", "ohne_rahmen text_bold", "", 2);
        }       // Label anzeigen

        if (($sRoleID == CLIENT_MRQ) &&                                 // MRQ darf
            ($sMode != "mail") &&
            ($sMode != "edit") &&
            ($nList == CONCLUDED_CONTRACTS) &&
            ($_SESSION['TmpShow'] != 1))                                // Tmp Show Access
        {
            HtmlMakeInputField(
                "DlBlankEmbForm",
                "button",
                "button_border",
                "Upload",
                true,
                "",
                "",
                "onclick=\"javascript:MfFilesUpload('".$nMenuId."', '".$nList."', 'TransitFolderFile', '".$nPmscId."', '".$nSmId."', '".$sRoleID."', '".$nContractRefId."', '".$sOriginalFile."', 'SM');\"",
                2,
                "class='ohne_rahmen'"
            );
        } else {
            HtmlLeerTd(2, "ohne_rahmen");
        }                               // Leere Tab Felder

        HtmlLeerTd(($nAnzTabs - 3), "ohne_rahmen");                     // Leere Tab Felder
        HtmlTrClose();                                                  // TR schliessen

        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);                  // Leerzeile
        $aTfFiles = GetTransitFolderFiles($nContractRefId, $sRoleID, $nPmscId, $nSmId, false, "SM");
        //DebugArray($aTfFiles, "MissionFolder - TransitFolderFiles - SM aTfFiles". __FUNCTION__ ." - ". __LINE__ ." - aTfFiles", DEBUG_LOGFILE);   // Debugausgabe des Arrays
        HtmlTrOpen();                                                   // TR Oeffnen

        if ((is_countable($aTfFiles) ? count($aTfFiles) : 0) > 0) {
            HtmlMakeLabel("Filename", "text_table_header", "", 2);      // Label anzeigen
            HtmlMakeLabel("File", "text_table_header", "", 1);          // Label anzeigen

            if ($sMode == "mail") {
                HtmlMakeLabel("select for mail", "text_table_header", "text-align:center;", 2);
            } // Label anzeigen

            if (($sRoleID == CLIENT_MRQ) &&                             // MRQ darf
                ($sMode != "mail") &&
                ($_SESSION['TmpShow'] != 1))                            // Tmp Show Access
            {
                HtmlMakeLabel("Released for view", "text_table_header", "text-align:center;", 2);
            }   // Label anzeigen
            else {
                HtmlLeerTd(2, "ohne_rahmen");
            }                           // Leeres Tab

            HtmlLeerTd(($nAnzTabs - 5), "ohne_rahmen");                 // Leere Tab Felder
            HtmlTrClose();                                              // TR schliessen

            HtmlTrOpen();                                               // TR Oeffnen

            foreach ($aTfFiles AS $aTfFilesEntry) {
                //ProtocN("MissionFolder: 2 aTfFilesEntry['AccessSm']", $aTfFilesEntry['AccessSm'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //ProtocN("MissionFolder: 2 aTfFilesEntry['AccessPmsc']", $aTfFilesEntry['AccessPmsc'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if ((($nClientID != $aTfFilesEntry['UplFileOwner']) &&
                        (!in_array($aTfFilesEntry['UplFileOwner'], $aAcc4))) ||
                    ((($_SESSION['TmpShow'] == 1) && ($bTmpUplAccess == false)) &&                      // Tmp Show Access
                        ($aTfFilesEntry['AccessSm'] == 1 && $aTfFilesEntry['AccessPmsc'] == 1))) {
                    HtmlTrOpen();                                       // TR Oeffnen
                    HtmlMakeLabel(
                        $aTfFilesEntry['UplFileComment'],
                        "ohne_rahmen text_bold",
                        "",
                        2
                    );        // Label anzeigen
                    HtmlMakeLabel(
                        GetExtensionSymbol($nMenuId, $sMfPath, $aTfFilesEntry['UplFileName'], 15, 15, $nContractRefId),
                        "width_40px ohne_rahmen text_norm",
                        "text-align:center;",
                        1
                    );

                    if ($sMode == "mail") {
                        HtmlMakeInputField(
                            "MailCheck[".$aTfFilesEntry['ID']."]",
                            "checkbox",
                            "",
                            "1",
                            false,
                            "",
                            $sChkMail,
                            $sJsMail,
                            2,
                            "class='ohne_rahmen' style='text-align:center;'"
                        );
                        HtmlLeerTd(($nAnzTabs - 5), "ohne_rahmen");     // Leere Tab Felder
                    } else {
                        if ($sRoleID == CLIENT_MRQ) {
                            $sChk = $aTfFilesEntry[$sAccess4] == 1 ? "checked" : "";
                            $sJs = "onclick=\"javascript:SetTfFileAccess(this, '".$nMenuId."', '".$nContractRefId."', '".$nList."', '".$sSwitchAcc."', '".$aTfFilesEntry['ID']."', '".$aTfFilesEntry['PmscID']."', '".$aTfFilesEntry['SmID']."', '".$sMode."', '".$sOriginalFile."');\"";

                            if ($_SESSION['TmpShow'] != 1)              // Tmp Access
                            {
                                HtmlMakeInputField(
                                    "viewaccess",
                                    "checkbox",
                                    "",
                                    "1",
                                    false,
                                    "",
                                    $sChk,
                                    $sJs,
                                    2,
                                    "class='ohne_rahmen' style='text-align:center;'"
                                );
                                HtmlMakeInputField(
                                    "DeleteTfFile",
                                    "button",
                                    "button_border",
                                    "delete",
                                    true,
                                    "",
                                    "",
                                    "onclick=\"javascript:TfFileDelete(this, '".$nMenuId."', '".$nContractRefId."', '".$nList."', '".$aTfFilesEntry['ID']."', '".$sOriginalFile."');\"",
                                    2,
                                    "class='ohne_rahmen'"
                                );
                            } else {
                                HtmlLeerTd(4, "ohne_rahmen");
                            }           // Leere Tab Felder
                            HtmlLeerTd(($nAnzTabs - 7), "ohne_rahmen"); // Leere Tab Felder
                        } else {
                            HtmlLeerTd(($nAnzTabs - 3), "ohne_rahmen");
                        } // Leere Tab Felder
                    }

                    HtmlTrClose();                                      // TR schliessen
                }
            } // foreach
        } else {
            HtmlMakeLabel("No Files available!", "ohne_rahmen text_bold_rot", "", $nAnzTabs);
            HtmlTrClose();                                              // TR schliessen
        }

        HtmlSubTableEnd();                                              // Sub Table schliessen
    } // TransitFolderFiles()


    //---------------------------------------------------------------------------
    //- Name        :   VerkettePdfFiles                                        -
    //- Descript    :   PDF Files verketten                                     -
    //- Args        :   (int)   $nContractRefId - Contract Ref ID               -
    //-                 (array) $aAddPdf        - Array mit PDF Files           -
    //- Ret-Values  :   keine (void)                                            -
    //- created     :   24.02.2014 - B. Fischer                                 -
    //- change      :   18.03.2014 - B. Fischer                                 -
    //-                     - PDF Files werden nicht mehr mit concat verkettet  -
    //-                         sondern in Templates geladen, damit die         -
    //-                         Contract ID nachtraeglich in die PDF Files      -
    //-                         geschrieben werden kann                         -
    //-                 02.10.2014 - B. Fischer                                 -
    //-                     - ConvertJpg2Pdf()          eingebunden             -
    //-                  1.12.2014 - B. Fischer                                 -
    //-                     - Optimierung + Anpassung an commercial FPDI        -
    //-                 30.10.2015 - B. Fischer                                 -
    //-                     - Verzeichnis anlegen, wenn noch nicht vorhanden    -
    //-                  8.12.2015 - B. Fischer                                 -
    //-                     - $aFormTest zugefuegt. Landscape -> Portrait       -
    //-                 16.01.2018 - B. Fischer                                 -
    //-                     - Weapon eingebunden                                -
    //-                 12.02.2018 - B. Fischer                                 -
    //-                     - MyGetPmscIdByPcaspId() eingebunden                -
    //---------------------------------------------------------------------------

    function VerkettePdfFiles($nContractRefId, $aAddPdf)
    {
        global $bSqlExecAUS;

        $sContractId = GetContractIdByContractDbId($nContractRefId);    // Contract ID ermitteln
        $nPmscId = GetPmscFromContractByContractId($nContractRefId); // Pmsc ID ermitteln
        //ProtocN("MissionFolder: nPmscId", $nPmscId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        //DebugArray($aAddPdf, "MissionFolder - ". __FUNCTION__ ." - ". __LINE__ ." - aAddPdf", "test.log");    // Debuginfo

        $s1stFilePathName = "Documents/Contracts/".$nContractRefId."/"; // 1st File Pfad
        //ProtocN("MissionFolder: s1stFilePathName", $s1stFilePathName, false, __FUNCTION__, __LINE__, "test.log");

        if (!is_dir($s1stFilePathName))                                 // Wenn Verzeichnis noch nicht vorhanden ...
        {
            //ProtocN("MissionFolder: s1stFilePathName existiert nicht... anlegen", $s1stFilePathName, false, __FUNCTION__, __LINE__, "test.log");

            if (!mkdir($s1stFilePathName, 0777, true))                  // ... anlegen, rekursiv
            {
                ProtocN(
                    "MissionFolder: mkdir Err. s1stFilePathName",
                    $s1stFilePathName,
                    false,
                    __FUNCTION__,
                    __LINE__,
                    "Err.log"
                );
            }
        }

        if ((is_countable($aAddPdf) ? count(
                $aAddPdf
            ) : 0) > 0)                                        // Files vorhanden ?
        {
            foreach ($aAddPdf AS $nAddPdfKey => $aAddPdfEntry) {
                //ProtocN("MissionFolder: nAddPdfKey", $nAddPdfKey, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                //DebugArray($aAddPdfEntry, "MissionFolder - VerkettePdfFiles ". __FUNCTION__ ." - ". __LINE__ ." - aAddPdfEntry", DEBUG_LOGFILE);  // Debugausgabe des Arrays

                $nPcaspId = $aAddPdfEntry['PcaspId'];                  // Pcasp ID
                $nWeaponId = $aAddPdfEntry['WeaponID'];                 // Weapon ID

                $s1stFile = $s1stFilePathName.$aAddPdfEntry['SaveFile'];    // File + Pfad

                if ($nPcaspId > 0)                                      // PCASP ?
                {
                    $sPath = "uploads/Client/".MyGetPmscIdByPcaspId($nPcaspId)."/PCASP/"; // Upload Pfad
                } elseif ($nWeaponId > 0)                                 // Weapon ?
                {
                    $sPath = "uploads/Client/".$nPmscId."/WEAPONS/";  // Upload Pfad
                }

                $aFiles = [];                                      // Array erzeugen
                $aFiles[] = $s1stFile;                                  // erstes File ins Array
                //DebugArray($aFiles, "MissionFolder - VerkettePdfFiles ". __FUNCTION__ ." - ". __LINE__ ." - aFiles1", DEBUG_LOGFILE); // Debugausgabe des Arrays

                foreach ($aAddPdfEntry AS $sKey => $aPdfFile) {
                    if (($sKey == "0") ||                               // erster Datensatz uebergehen
                        ($sKey != "SaveFile") &&                        // Savefile uebergehen
                        ($sKey != "PcaspId") &&                         // Pcasp ID uebergehen
                        ($sKey != "WeaponID"))                          // Weapon ID uebergehen
                    {
                        //ProtocN("MissionFolder: aPdfFile", $aPdfFile, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                        if ($aPdfFile != "") {
                            $sAddFileName = $sPath.$aPdfFile;
                            $sFileExt = strtoupper(GetExtension($sAddFileName));
                            //ProtocN("MissionFolder: sFileExt", $sFileExt, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                            switch ($sFileExt) {
                                case "JPEG":
                                case "JPG":
                                    $pdf = new PDF();
                                    $sConvertedFile = ConvertJpg2Pdf($pdf, $sAddFileName, $sPath, $aPdfFile);
                                    $pdf->Output($sConvertedFile, "F");
                                    $aFiles[] = $sConvertedFile;        // File anhaengen
                                    break;

                                default:
                                    $aFiles[] = $sAddFileName;          // File anhaengen
                                    break;
                            } // switch
                        }
                    }
                } // foreach

                //DebugArray($aFiles, "MissionFolder - VerkettePdfFiles ". __FUNCTION__ ." - ". __LINE__ ." - aFiles1", "test.log");    // Debugausgabe des Arrays


                $nTest = 0;

                if ($nTest == 0) {
                    $pdf = new FPDI();                                 // Neues PDFI Objekt (Pcasp Files)
                    $pdfW = new concat_pdf();                           // Neues concat_pdf (PDFI) Object (Weapon Files)

                    foreach ($aFiles AS $nKey => $aSFile)               // Alle Files durchlaufen
                    {
                        if ($nPcaspId > 0)                              // PCASP Files hier verketten
                        {
                            $nAnz = $pdf->setSourceFile($aSFile);       // Source File festlegen

                            for ($i = 1; $i <= $nAnz; $i++)             // Ueber alle Seiten
                            {
                                $pdf->AddPage();                        // Seite hinzufuegen
                                $tplIdx = $pdf->importPage($i);         // Seite importieren

                                $aFormTest = $pdf->getTemplateSize($tplIdx); // Als Template definieren
                                //DebugArray($aFormTest, "MissionFolder - ". __FUNCTION__ ." - ". __LINE__ ." - aFormTest", "test.log");    // Debuginfo

                                if ($aFormTest['w'] > $aFormTest['h'])  // Landscape ?
                                {
                                    $nBreit = $aFormTest['h'];          // Verhaeltnis
                                    $nHoch = $aFormTest['w'];          //  drehen
                                } else                                    // Portrait ?
                                {
                                    $nBreit = $aFormTest['w'];          // Breite + Hoehe
                                    $nHoch = $aFormTest['h'];          //  uebernehmen
                                }

                                $pdf->useTemplate($tplIdx, 0, 0, $nBreit, $nHoch);  // Als Template definieren

                                if ($nKey == 0)                         // Im ersten File keine
                                {
                                    continue;
                                }                           // Contract ID eintragen

                                $pdf->SetFont('Times', '', 12);         // Schriftart festlegen
                                $pdf->SetXY(20, 10);                    // Position festlegen
                                $pdf->Cell(0, 0, $sContractId, 0, 0, 'R');  // Contract ID nachtragen
                            }
                        }

                        if ($nWeaponId > 0)                             // Weapon Files verketten
                        {
                            if ($nKey == 0)                             // Im ersten File keine
                            {
                                continue;
                            }                               // Contract ID eintragen
                            //ProtocN("MissionFolder: nWeaponId", $nWeaponId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                            //ProtocN("MissionFolder: aSFile", $aSFile, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                            //ProtocN("MissionFolder: nKey", $nKey, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                            $pdfW->setFiles([$aSFile]);            // File Array erzeugen
                            $pdfW->concat("cp");                        // PDF aneinanderhaengen
                        }
                    } // foreach

                    if ($nPcaspId > 0)                                  // PCASP Files
                    {
                        $pdf->Output($s1stFile, "F");                   // PDF speichern
                        $sIDKey = "PcaspID";                            // DB Key festlegen
                        $nId = $nPcaspId;                               // ID merken
                        $sFileKey = "PcaspFile";                        // Filekey festlegen
                    } elseif ($nWeaponId > 0)                             // Weapon File
                    {
                        $pdfW->Output($s1stFile, 'F');                  // File speichern
                        $sIDKey = "WeaponID";                           // DB Key festlegen
                        $nId = $nWeaponId;                              // ID merken
                        $sFileKey = "WeaponFile";                       // Filekey festlegen
                    }

                    chmod($s1stFile, 0777);                             // Schreibrechte festlegen

                    $sSqlMf = " UPDATE  ContractMissionFolder
                            SET     ".$sFileKey." = '".$aAddPdfEntry['SaveFile']."'
                            WHERE   ".$sIDKey."   = ".$nId."
                        ;";
                    //ProtocN("MissionFolder: sSqlMf", $sSqlMf, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                    if ($bSqlExecAUS == false) {
                        $db = new db();
                        $aDbResult = $db->execute($sSqlMf);
                        unset($db);

                        if ($aDbResult == false) {
                            ProtocN(
                                "MissionFolder: Problems occurred when saving Mission Folder",
                                $sSqlMf,
                                false,
                                __FUNCTION__,
                                __LINE__,
                                "Err.log"
                            );
                            $sMsg .= "MissionFolder - VerkettePdfFiles: Problems occurred when saving Mission Folder<br>";
                        }
                    } else {
                        ProtocN("MissionFolder: sSqlMf", $sSqlMf, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    }
                }
            } // foreach
        }
    } // VerkettePdfFiles()


?>
