<?php

//---------------------------------------------------------------------------
//- Name:       SimpleUpload.php                                            -
//- Descript:   HTML Formular und Filetransfer Routine fuer Dateiupload     -
//- created:    07.12.2012 - B. Fischer                                     -
//- change:     26.06.2013 - B. Fischer                                     -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             zugefuegt               -
//-                 - SaveFile()                    geaendert               -
//-             18.07.2013 - B. Fischer                                     -
//-              3.09.2013 - B. Fischer                                     -
//-                 - sFileKat PCASP zugefuegt                              -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-              7.10.2013 - B. Fischer                                     -
//-                 - $bWithRegion      zugefuegt                           -
//-                 - SelectRegion()                zugefuegt               -
//-             22.10.2013 - B. Fischer                                     -
//-                 - DisplayMe()                   geaendert               -
//-                 - $sFileKat TIMESHEET zugefuegt                         -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             11.11.2013 - B. Fischer                                     -
//-                 - GetAllowedFiles()             geaendert               -
//-             26.11.2013 - B. Fischer                                     -
//-                 - GetAllowedFiles()             geaendert               -
//-             27.11.2013 - B. Fischer                                     -
//-                 - SaveFile()                    geaendert               -
//-             13.12.2013 - B. Fischer                                     -
//-                 - $sFileKat FSR zugefuegt                               -
//-                 - SaveFile()                    geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-             19.12.2013 - B. Fischer                                     -
//-                 - FileKat PCASP -> PCASP_PIC geaendert                  -
//-                 - FileKat PCASP_PASS zugefuegt                          -
//-                 - FileKat PCASP_VAC zugefuegt                           -
//-                 - SaveFile()                    geaendert               -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - $nPcaspId zugefuegt                                   -
//-              5.02.2014 - B. Fischer                                     -
//-                 - SaveFile()                    geaendert               -
//-              6.02.2014 - B. Fischer                                     -
//-                 - PCASP_VAC1 + PCASP_VAC2 - PCASP_VISA zugefuegt        -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-                 - FileKat PCASP_QUALI zugefuegt                         -
//-             19.02.2014 - B. Fischer                                     -
//-                 - FileKat MissionFolderPcasp zugefuegt                  -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             20.02.2014 - B. Fischer                                     -
//-                 - FileKat PuI zugefuegt                                 -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-              6.03.2014 - B. Fischer                                     -
//-                 - FileKat PCASP_DEFQUALI zugefuegt                      -
//-                 - FileKat PCASP_DEFS10 zugefuegt                        -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             19.03.2014 - B. Fischer                                     -
//-                 - FileKat MissionWaiver zugefuegt                       -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             24.03.2014 - B. Fischer                                     -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - FileKat PirPmsc, PmrPmsc, PirReeder und  PmrReeder    -
//-                             geaendert                                   -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-              1.04.2014 - B. Fischer                                     -
//-                 - SaveFile()                    geaendert               -
//-              9.04.2014 - B. Fischer                                     -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             11.04.2014 - B. Fischer                                     -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             28.04.2014 - B. Fischer                                     -
//-                 - FileKat CompanyLogo zugefuegt                         -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-              6.05.2014 - B. Fischer                                     -
//-                 - FileKat PCASP_SMB zugefuegt                           -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             19.08.2014 - B. Fischer                                     -
//-                 - FileKat PCASP_PASS2 zugefuegt                         -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             21.08.2014 - B. Fischer                                     -
//-                 - FileKat MissionEmbark zugefuegt                       -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             22.08.2014 - B. Fischer                                     -
//-                 - FileKat PCASP_SMCARD zugefuegt                        -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             25.08.2014 - B. Fischer                                     -
//-                 - FileKat FSREG zugefuegt                               -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             21.09.2014 - B. Fischer                                     -
//-                 - FileKat TransitFolderFile zugefuegt                   -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             23.09.2014 - B. Fischer                                     -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             29.09.2014 - B. Fischer                                     -
//-                 - -PCASP_DEFS10 -> PCASP_QUALIFLAG geaendert            -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-              7.11.2014 - B. Fischer                                     -
//-                 - FileKat PCASP_CV zugefuegt                            -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-              3.12.2014 - B. Fischer                                     -
//-                 - $nTypId zugefuegt                                     -
//-                 - SaveFile()                    geaendert               -
//-                 - DisplayMe()                   geaendert               -
//-                                                                         -
//-             14.01.2015 - B. Fischer                                     -
//-                 - Umstellung auf MySql                                  -
//-                                                                         -
//-             26.01.2015 - B. Fischer                                     -
//-                 - FileKat AMENDED_GUARDCON, AMENDED_RUF,                -
//-                         AMENDED_SOP + AMENDED_ANY zugefuegt             -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             24.03.2015 - B. Fischer                                     -
//-                 - SaveFile()                    geaendert               -
//-             11.06.2015 - B. Fischer                                     -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-              6.08.2015 - B. Fischer                                     -
//-                 - GetAllowedFiles()             geaendert               -
//-             19.10.2017 - B. Fischer                                     -
//-                 -   FileKat "PurchaseDocument", "ExportCertificate",    -
//-                         "EUC_OGCTL", "DecommissionCertificate" +        -
//-                         "SoldDestroyDoc" zugefuegt                      -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-              6.11.2017 - B. Fischer                                     -
//-                 - SaveFile()                    geaendert               -
//-              8.01.2018 - B. Fischer                                     -
//-                 - FileKat "AdmLoginImage" zugefuegt                     -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             12.01.2018 - B. Fischer                                     -
//-                 - FileKat EUC_OGCTL in EUR + OGCTL getrennt             -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             16.01.2018 - B. Fischer                                     -
//-                 - FileKat MissionFolderWeapon zugefuegt                 -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             12.02.2018 - B. Fischer                                     -
//-                 - SaveFile()                    geaendert               -
//-              9.05.2018 - B. Fischer                                     -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//-              5.03.2020 - B. Fischer                                     -
//-                 - lib/email eingehaengt                                 -
//-                 - FileKat PROPOSE_ADD zugefuegt                         -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - MakeRandFilename()            geaendert               -
//-                 - SaveFile()                    geaendert               -
//-             25.03.2020 - B. Fischer                                     -
//-                 - FileKat CORONA_NEWS zugefuegt                         -
//-                 - DisplayMe()                   geaendert               -
//-                 - GetAllowedFiles()             geaendert               -
//-                 - SaveFile()                    geaendert               -
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
DisplayMe();
GetAllowedFiles();
MakeRandFilename();
SaveFile();
SelectRegion();
*/

require_once ('lib/constant.php');                                  // Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');                                    // Lib Funktionen
require_once ('lib/functions.php');                                 // Lib Funktionen
require_once ('lib/email.php');                                     // Lib Funktionen

$bSqlExecAUS  = false;                                              // speichern der Datensaetze
$bSaveFileAUS = false;                                              // Speichern der Datei

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$nUID           = $_SESSION['UID'];                                 // User ID
$aBerechtigung  = $_SESSION['Auth'];                                // Berechtigungsarray
$nMenuID        = $_GET['B'];                                       // MenuID
$nBerID         = -1;                                               // BerechtigungsID
$sTitle         = "File Upload";                                    // Formulartitel - wird unten geaendert
$sName          = "SimpleUpload";                                   // Name HTML Funktion
$sHelpFile      = "SimpleUpload";                                   // Hilfedatei
$sOriginalFile  = basename(__FILE__);                               // Original Filename
$nClientID      = $_GET['client'];                                  // Client ID
$sFileKat       = $_GET['filekat'];                                 // Filekategorie ID
$sListProg      = $_GET['lst'];                                     // zugehoeriges Listenformular von dem der Aufruf stammt
$sMsg           = "";                                               // Fehlertext
$sBodyFunction  = '';


isset($_GET['t'])   && $_GET['t']   != "" ? $sAddTitel      = $_GET['t']    : $sAddTitel    = "";
isset($_GET['r'])   && $_GET['r']   != "" ? $bWithRegion    = $_GET['r']    : $bWithRegion  = false;
isset($_GET['li'])  && $_GET['li']  != "" ? $nListe         = $_GET['li']   : $nListe       = "";
isset($_GET['ro'])  && $_GET['ro']  != "" ? $sRoleID        = $_GET['ro']   : $sRoleID      = "";
isset($_GET['key']) && $_GET['key'] != "" ? $nDsnr          = $_GET['key']  : $nDsnr        = 0;
isset($_GET['pc'])  && $_GET['pc']  != "" ? $nPcaspId       = $_GET['pc']   : $nPcaspId     = 0;
isset($_GET['f'])   && $_GET['f']   != "" ? $sFilename      = $_GET['f']    : $sFilename    = "";
isset($_GET['qt'])  && $_GET['qt']  != "" ? $nTypId         = $_GET['qt']   : $nTypId       = 0;
isset($_GET['tmp']) && $_GET['tmp'] != "" ? $sTmp           = $_GET['tmp']  : $sTmp         = "";

isset($_GET['p'])   && $_GET['p']   != "" ? $nPmscId        = $_GET['p']    : $nPmscId      = 0;
isset($_GET['sm'])  && $_GET['sm']  != "" ? $nSmId          = $_GET['sm']   : $nSmId        = 0;


switch ($sFileKat)
{
    case "AMENDED_GUARDCON":                                    //                      - Amended Guardcon
    case "AMENDED_RUF":                                         //                      - Amended RUF
    case "AMENDED_SOP":                                         //                      - Amended SOP
    case "AMENDED_ANY":                                         //                      - Amended Any
        $sUrlAdd = "&r=". $sRoleID ."&key=". $nDsnr;
        break;

    case "CompanyLogo":
        $sUrlAdd = "&r=". $sRoleID ."&key=". $nDsnr;
        break;

    case "FSR":
        $sUrlAdd = "&r=". $sRoleID ."&cl=". $nClientID;
        break;

    case "FSREG":
        $sAddTitel = 'Flagstate_Details';
        break;

    case "GTM":
        $sUrlAdd = "&GTM=". $nClientID;
        break;

    case "MissionFolderPcasp":
    case "MissionFolderWeapon":
        $sAddTitel = $sFileKat;
        $sUrlAdd = "&c=". $nClientID ."&li=". $nListe;
        break;

    case "MissionWaiver":
        $sAddTitel = 'Signed_Waiver';
        $sUrlAdd = "&c=". $nClientID ."&li=". $nListe;
        break;

    case "MissionEmbark":
        $sAddTitel = 'Embarkation_Form';
        $sUrlAdd = "&c=". $nClientID ."&li=". $nListe;
        break;

    case "PCASP_PIC":
    case "PCASP_PASS":
    case "PCASP_PASS2":
        $sUrlAdd = "&key=". $nDsnr ."&p=". $nClientID. "&bk=1";
        break;

    case "PCASP_VAC":
    case "PCASP_VAC1":
    case "PCASP_VAC2":
    case "PCASP_VISA":
    case "PCASP_QUALI":
    case "PCASP_SMB":
    case "PCASP_SMCARD":
    case "PCASP_CV":
        $sUrlAdd = "&key=". $nDsnr ."&p=". $nClientID. "&bk=1";
        break;

    case "PCASP_DEFQUALI":
    case "PCASP_QUALIFLAG":
        $sUrlAdd = "&key=". $nPcaspId ."&p=". $nClientID. "&bk=1";
        break;

    case "PirPmsc":
    case "PmrPmsc":
    case "PirReeder":
    case "PmrReeder":
        $sAddTitel = 'Report';
        $sUrlAdd = "&c=". $nClientID ."&li=". $nListe;
        break;

    case "PROPOSE_ADD":
        $sAddTitel = 'Proposal';
        $sUrlAdd = "&key=". $nDsnr ."&pi=". $sTmp. "&r=". $sRoleID. "&li=". $nListe. "";
        break;

    case "PuI":
        $sUrlAdd = "&key=". $nDsnr ."&u=". $nClientID. "";
        break;

    case "TIMESHEET":
        $sUrlAdd = "&key=". $nClientID ."&li=".$nListe;
        break;

    case "TERMS":
        $sUrlAdd = "&client=". $nClientID;
        break;

    case "TransitFolderFile":
        $sAddTitel = "Transit Folder File";
        $sUrlAdd = "&c=". $nClientID ."&li=". $nListe;
        break;

//- Weapons
    case "PurchaseDocument":
    case "ExportCertificate":
    case "EUC":
    case "OGCTL":
    case "DecommissionCertificate":
    case "SoldDestroyDoc":
        $sAddTitel = "Weapon documents";
        $sUrlAdd = "&key=". $nDsnr ."&p=". $nClientID. "";
        break;

    default:
        $sUrlAdd = "";
        break;
} // switch

$sAddTitel != "" ? $sTitle .= " for ". $sAddTitel ."" : "";

if (isset($_FILES['uploadedfile']))
{
    $sMsg = SaveFile($_POST, $_FILES['uploadedfile'], $nClientID, $sFileKat, $nUID, $bWithRegion, $nDsnr, $nPcaspId, $sRoleID, $nPmscId, $nSmId, $nTypId);
    if ($sMsg == '')
    {                                                               // ok, also dieses Fenster schliessen
        if ($sBgColor2 != "")
            $sBodyFunction =  "<BODY style='background:linear-gradient(". $sBgColor .", ". $sBgColor2 .") no-repeat; background-size: 100% auto; min-height: 100%;' onload=\"StopTransfer();\">\n";
        else
            $sBodyFunction =  "<BODY style='background-color:". $sBgColor .";' onload=\"StopTransfer();\">\n";
    }
    else                                                            // Hierdurch wird die aufrufende Liste aktualisiert und zeigt Aenderungen sofort an
    {
        if ($sBgColor2 != "")
            $sBodyFunction =  "<BODY style='background:linear-gradient(". $sBgColor .", ". $sBgColor2 .") no-repeat; background-size: 100% auto; min-height: 100%;' onload=\"RefreshOpener();\">\n";
        else
            $sBodyFunction = "<BODY style='background-color:". $sBgColor .";' onload=\"RefreshOpener();\">";
    }
}
else
    $sBodyFunction = "";


//---
//- JavaScript
//---

$sJs = "

            function funSimpleUpload(mode)
            {
                switch (mode)
                {
                    case 'close':
                        window.close();
                        break;

                    default:
                        alert('Error: unknown mode');
                        break;
                }
            } // funSimpleUpload()


            function RefreshOpener()                                // aufrufende Liste aktualisieren!
            {
                var form = window.opener.document.data;
                form.action='". $sListProg ."?B=". $nMenuID . $sUrlAdd ."';
                form.submit();
            } // RefreshOpener()


            function StopTransfer()
            {
//              window.close();
            } // StopTransfer()

        ";


//---
//- HTML Start Bereich erzeugen
//---

HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, '', $sOriginalFile, $sHelpFile, $sMsg, $sBodyFunction);
HtmlEmptyTabColums(1, 'ohne_rahmen');
echo "      </TABLE>\n";
echo "      </form>\n";


DisplayMe($sOriginalFile, $nMenuID, $sRoleID, $nClientID, $sFileKat, $bWithRegion, $nListe, $nDsnr, $nPcaspId, $sFilename, $nPmscId, $nSmId, $nTypId, $sTmp);


//---
//- HTML Foot Bereich erzeugen
//---
echo "</BODY>\n";
HtmlFoot($sName);                                                   // HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//---

//---------------------------------------------------------------------------
//- Name        :   DisplayMe                                               -
//- Descript    :   HTML-Felder fuer den Upload aufbauen                    -
//- Args        :   (string) $sOriginalFile - ausfuehrendes Script (action) -
//-                 (int)    $nMenuID       - Menu ID                       -
//-                 (int)    $nClientID     - Client ID                     -
//-                 (string) $sRoleID       - Role ID                       -
//-                 (string) $sFileKat      - File Kategorie                -
//-                 (bool)   $bWithRegion   - Mit Region verarbeiten        -
//-                 (int)    $nListe        - Contract Listenart            -
//-                 (int)    $nDsnr         - Datensatz Nr                  -
//-                 (int)    $nPcaspId      - PCASP Id                      -
//-                 (int)    $sSmId         - ShipManager ID                -
//-                 (int)    $nTypId        - Quali Typ ID                  -
//- Ret-Values  :   keine (void)                                            -
//- created     :    7.12.2012 - B. Fischer                                 -
//- change      :   26.06.2013 - B. Fischer                                 -
//-                     - $sAllowedExt anzeigen                             -
//-                  3.09.2013 - B. Fischer                                 -
//-                     - FileKat PCASP ohne Kommentarzeile                 -
//-                  7.10.2013 - B. Fischer                                 -
//-                     - $bWithRegion zugefuegt                            -
//-                     - SelectRegion() eingebunden                        -
//-                 22.10.2013 - B. Fischer                                 -
//-                     - $nListe zugefuegt (Time Sheet upload)             -
//-                 19.12.2013 - B. Fischer                                 -
//-                     - FileKat PCASP -> PCASP_PIC geaendert              -
//-                     - FileKat PCASP_PASS zugefuegt                      -
//-                     - $nPcaspId zugefuegt                               -
//-                  6.02.2014 - B. Fischer                                 -
//-                     - PCASP_VAC1 + PCASP_VAC2 zugefuegt                 -
//-                 19.02.2014 - B. Fischer                                 -
//-                     - FileKat MissionFolderPcasp zugefuegt              -
//-                 20.02.2014 - B. Fischer                                 -
//-                     - FileKat PuI zugefuegt                             -
//-                  6.03.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_DEFQUALI zugefuegt                  -
//-                     - FileKat PCASP_DEFS10 zugefuegt                    -
//-                 19.03.2014 - B. Fischer                                 -
//-                     - FileKat MissionWaiver zugefuegt                   -
//-                 24.03.2014 - B. Fischer                                 -
//-                     - FileKat PirPmsc, PmrPmsc, PirReeder, PmrReeder    -
//-                             zugefuegt                                   -
//-                  9.04.2014 - B. Fischer                                 -
//-                     - FileKat AdmHelpFiles zugefuegt                    -
//-                 11.04.2014 - B. Fischer                                 -
//-                     - FileKat AdmSetHelpFiles zugefuegt                 -
//-                 28.04.2014 - B. Fischer                                 -
//-                     - $sRoleID zugefuegt                                -
//-                     - FileKat CompanyLogo zugefuegt                     -
//-                  6.05.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_SMB zugefuegt                       -
//-                 19.08.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_PASS2 zugefuegt                     -
//-                 21.08.2014 - B. Fischer                                 -
//-                     - FileKat MissionEmbark zugefuegt                   -
//-                 22.08.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_SMCARD zugefuegt                    -
//-                 25.08.2014 - B. Fischer                                 -
//-                     - FileKat FSREG zugefuegt                           -
//-                 21.09.2014 - B. Fischer                                 -
//-                     - $sFilename, $nPmscId + $nSmId zugefuegt           -
//-                 29.09.2014 - B. Fischer                                 -
//-                     - -PCASP_DEFS10 -> PCASP_QUALIFLAG geaendert        -
//-                  7.11.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_CV zugefuegt                        -
//-                  3.12.2014 - B. Fischer                                 -
//-                     - $nTypId zugefuegt                                 -
//-                 26.01.2015 - B. Fischer                                 -
//-                     - FileKat AMENDED_GUARDCON, AMENDED_RUF,            -
//-                             AMENDED_SOP + AMENDED_ANY zugefuegt         -
//-                 11.06.2015 - B. Fischer                                 -
//-                     - FileKat BIANNUAL_REPORT zugefuegt                 -
//-                     - FileKat WEEKLY_REPORT zugefuegt                   -
//-                 19.10.2017 - B. Fischer                                 -
//-                     -   FileKat "PurchaseDocument", "ExportCertificate",-
//-                             "EUC_OGCTL", "DecommissionCertificate" +    -
//-                             "SoldDestroyDoc" zugefuegt                  -
//-                  8.01.2018 - B. Fischer                                 -
//-                     - FileKat "AdmLoginImage" zugefuegt                 -
//-                 12.01.2018 - B. Fischer                                 -
//-                     - FileKat EUC_OGCTL in EUR + OGCTL getrennt         -
//-                 16.01.2018 - B. Fischer                                 -
//-                     - FileKat MissionFolderWeapon zugefuegt             -
//-                  9.05.2018 - B. Fischer                                 -
//-                     - FileKat VettingReportFile,                        -
//-                         VettingCertificateFile, VettingIsoFile zugef.   -
//-                  5.03.2020 - B. Fischer                                 -
//-                     - FileKat PROPOSE_ADD zugefuegt                     -
//-                 25.03.2020 - B. Fischer                                 -
//-                     - FileKat CORONA_NEWS zugefuegt                     -
//---------------------------------------------------------------------------

function DisplayMe($sOriginalFile, $nMenuID, $sRoleID, $nClientID, $sFileKat, $bWithRegion, $nListe, $nDsnr, $nPcaspId, $sFilename, $nPmscId, $nSmId, $nTypId, $sTmp)
{
    $sAllowedExt = null;
    $nRegionId = null;
    $sFileAccept = "";

    $aAllowedFiles = GetAllowedFiles($sFileKat);                    // Erlaubte Extension ermitteln
    foreach ($aAllowedFiles AS $sEntry)                             // Alle Arrayelemente
        $sAllowedExt .= $sEntry.", ";                               // Extension -> String
    $sAllowedExt = substr_replace($sAllowedExt, "", -2);            // letztes Komma entfernen

    echo "<form enctype='multipart/form-data' action='". $sOriginalFile ."?B=". $nMenuID ."&amp;filekat=". $sFileKat ."&amp;ro=". $sRoleID ."&amp;client=". $nClientID ."&amp;li=". $nListe ."&amp;key=". $nDsnr ."&amp;pc=". $nPcaspId ."&amp;p=". $nPmscId ."&amp;sm=". $nSmId ."&amp;qt=". $nTypId ."&amp;tmp=". $sTmp ."' method='POST'>\n";
    echo "<TABLE class='ohne_rahmen width_100pr'>\n";

    switch ($sFileKat)
    {
        case "PCASP_PIC":                                           // PCASP Picture
            HtmlTrOpen();                                           // TR Tag Oeffnen
            HtmlMakeLabel('PCASP Pictures should have the size of 136 x 175 px', 'ohne_rahmen text_norm_rot', "", 2);
            HtmlTrClose();                                          // TR Tag schliessen
            break;

        case "AdmHelpFiles":                                        // Kein Kommentar fuer  - Admin Helpfiles
        case "AdmLoginImage":                                       //                      - Login Image
        case "AMENDED_GUARDCON":                                    //                      - Amended Guardcon
        case "AMENDED_RUF":                                         //                      - Amended RUF
        case "AMENDED_SOP":                                         //                      - Amended SOP
        case "AMENDED_ANY":                                         //                      - Amended Any
        case "CompanyLogo":                                         //                      - Client Details
        case "DecommissionCertificate":                             //                      - Weapon Decommission Certificate
        case "ExportCertificate":                                   //                      - Weapon Export Certificate
        case "EUC":                                                 //                      - Weapon EUC Document
        case "OGCTL":                                               //                      - Weapon OGCTL Document
        case "FSR":                                                 //                      - Flagstate Regulation
        case "MissionFolderPcasp":                                  //                      - Mission Folder PCASP
        case "MissionFolderWeapon":                                 //                      - Mission Folder Weapon
        case "MissionWaiver":                                       //                      - Signed Waiver
        case "MissionEmbark":                                       //                      - Embarkation Form
        case "PCASP_PASS":                                          //                      - PCASP Pass 1
        case "PCASP_PASS2":                                         //                      - PCASP Pass 2
        case "PCASP_VAC":                                           //                      - PCASP Vaccination
        case "PCASP_VAC1":                                          //                      - PCASP_Vaccination 1st Page
        case "PCASP_VAC2":                                          //                      - PCASP Vaccination 2nd Page
        case "PCASP_VISA":                                          //                      - PCASP Visa
        case "PCASP_SMB":                                           //                      - PCASP Seamansbook
        case "PCASP_SMCARD":                                        //                      - PCASP Seamanscard
        case "PCASP_CV":                                            //                      - PCASP CV (Lebenslauf)
        case "PCASP_QUALI":                                         //                      - PCASP Qualification
        case "PCASP_DEFQUALI":                                      //                      - PCASP Default Qualification
        case "PCASP_QUALIFLAG":                                     //                      - PCASP Flag Qualification
        case "PirPmsc":                                             //                      - Post Incident Report Pmsc (MF)
        case "PmrPmsc":                                             //                      - Post Mission Report Pmsc (MF)
        case "PirReeder":                                           //                      - Post Incident Report Reeder (MF)
        case "PmrReeder":                                           //                      - Post Mission Report Reeder (MF)
        case "PuI":                                                 //                      - PuI
        case "PROPOSE_ADD":                                         //                      - Proposal
        case "PurchaseDocument":                                    //                      - Weapon Purchase Document
        case "SoldDestroyDoc":                                      //                      - Weapon Sold/Destroy Document
        case "VettingReportFile":                                   //                      - PMSC Vetting Report File
        case "VettingCertificateFile":                              //                      - PMSC Vetting Certificate File
        case "VettingIsoFile":                                      //                      - PMSC Vetting ISO File
            break;

        case "FSREG":                                               // Flagstate Details (Countries)
            HtmlTrOpen();                                           // TR Tag Oeffnen
            HtmlMakeLabel('Language:', 'ohne_rahmen text_norm');
            echo "<TD class='ohne_rahmen' colspan='2'>\n";
            echo "DE: <INPUT name='Lang' id='Lang' type='radio' value='DE' checked='checked'>\n";
            echo "EN: <INPUT name='Lang' id='Lang' type='radio' value='EN'>\n";
            echo "</TD>\n";
            HtmlTrClose();                                          // TR Tag schliessen
            break;

        case "AdmSetHelpFiles":                                     // Auswahl fuer Art des Helpfiles
            HtmlTrOpen();                                           // TR Tag Oeffnen
            HtmlMakeLabel("Send Helpfile for:", "ohne_rahmen text_norm", "", 1);
            HtmlTrClose();                                          // TR Tag schliessen
            HtmlTrOpen();                                           // TR Tag Oeffnen
            HtmlMakeLabel("MRQ=\"M_". $sFilename .".pdf\"", "ohne_rahmen text_bold", "", 1);
            HtmlMakeLabel("&nbsp;PMSC=\"P_". $sFilename .".pdf\"", "ohne_rahmen text_bold", "", 1);
            HtmlMakeLabel("&nbsp;Ship Owner=\"S_". $sFilename .".pdf\"", "ohne_rahmen text_bold", "", 1);
            HtmlTrClose();                                          // TR Tag schliessen
            HTMLSpaceline("ohne_rahmen", 3, 0, 10);                 // Leerzeile
            $sFileAccept = "accept='application/pdf'";
            break;

        case "BIANNUAL_REPORT":
        case "WEEKLY_REPORT":
        case "CORONA_NEWS":
            HtmlTrOpen();                                           // TR Tag Oeffnen
            HtmlMakeLabel('Comment:', 'ohne_rahmen text_norm');
            HtmlMakeInputField('comment', 'text', '', '', false, "text-align:left;width:300px;", '', '', 1, 'class=td_ohneRahmen');
            HtmlMakeLabel('Valid from:', 'ohne_rahmen text_norm');
            HtmlMakeInputField('ValidDate', 'text', '', '', false, "text-align:left;width:70px;", '', '', 1, 'class=td_ohneRahmen');
            HtmlTrClose();                                          // TR Tag schliessen
            break;

        default:                                                    // Kommentar einfuegen
            HtmlTrOpen();                                           // TR Tag Oeffnen
            HtmlMakeLabel('Comment:', 'ohne_rahmen text_norm');
            HtmlMakeInputField('comment', 'text', '', '', false, "text-align:left;width:300px;", '', '', 2, 'class=td_ohneRahmen');
            if ($bWithRegion == true)
                SelectRegion($sOriginalFile, $nMenuID, $nClientID);
            HtmlTrClose();                                          // TR Tag schliessen
            break;
    } // switch

    HtmlTrOpen();                                                   // TR Tag Oeffnen
    HtmlMakeLabel('Choose a file to upload:', 'ohne_rahmen text_norm');
    echo "<TD class='td_ohneRahmen'><input name='uploadedfile' type='file' ". $sFileAccept ."></TD>";
    echo "<TD class=td_ohneRahmen><input type='submit' value='Upload File'></TD>";
    HtmlTrClose();                                                  // TR Tag schliessen

    HtmlTrOpen();                                                   // TR Tag Oeffnen
    HtmlMakeLabel('Allowed Files are:', 'ohne_rahmen text_norm_rot');   // Text ausgeben
    HtmlMakeLabel($sAllowedExt, 'ohne_rahmen text_norm_rot');           // Text ausgeben
    HtmlTrClose();                                                  // TR Tag schliessen
    HtmlTrOpen();
    HtmlMakeLabel('','ohne_rahmen');
    HtmlMakeLabel('<span class="text_norm_rot" style="font-size:1.35em">* max. filename length: 80 characters.<br>* No whitespace in filenames allowed.</span>', 'ohne_rahmen text_norm_rot');
    HtmlTrClose();

    echo "</TABLE>\n";
    echo '</form>';
} // DisplayMe


//---------------------------------------------------------------------------
//- Name        :   GetAllowedFiles                                         -
//- Descript    :   Ermitteln der erlaubten Uploadfiles anhand der File-    -
//-                     Kategorie                                           -
//- Args        :   (string) $sFileKat      - Filekategorie                 -
//- Ret-Values  :   (array)  $sFileKat      - Erlaubte Extensions           -
//- created     :   26.06.2013 - B. Fischer                                 -
//- change      :   18.07.2013 - B. Fischer                                 -
//-                     - Fuer GTM  DOCX, XLS + XLSX zugefuegt              -
//-                  3.09.2013 - B. Fischer                                 -
//-                     - FileKat PCASP zugefuegt                           -
//-                 22.10.2013 - B. Fischer                                 -
//-                     - $sFileKat TIMESHEET zugefuegt                     -
//-                 11.11.2013 - B. Fischer                                 -
//-                     - Fuer TIMESHEET  DOCX, TXT, XLS + XLSX zugefuegt   -
//-                 26.11.2013 - B. Fischer                                 -
//-                     - JPG + JPEG in TIMESHEET zulassen                  -
//-                 13.12.2013 - B. Fischer                                 -
//-                     - $sFileKat FSR zugefuegt                           -
//-                 19.12.2013 - B. Fischer                                 -
//-                     - FileKat PCASP -> PCASP_PIC geaendert              -
//-                     - FileKat PCASP_PASS zugefuegt                      -
//-                     - FileKat PCASP_VAC zugefuegt                       -
//-                  6.02.2014 - B. Fischer                                 -
//-                     - PCASP_VAC1 + PCASP_VAC2 + PCASP_VISA zugefuegt    -
//-                     - PCASP_QUALI zugefuegt                             -
//-                 19.02.2014 - B. Fischer                                 -
//-                     - FileKat MissionFolderPcasp zugefuegt              -
//-                 20.02.2014 - B. Fischer                                 -
//-                     - FileKat PuI zugefuegt                             -
//-                  6.03.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_DEFQUALI zugefuegt                  -
//-                     - FileKat PCASP_DEFS10 zugefuegt                    -
//-                 19.03.2014 - B. Fischer                                 -
//-                     - FileKat MissionWaiver zugefuegt                   -
//-                 24.03.2014 - B. Fischer                                 -
//-                     - docx + xlsx ueberall rausgenommen (Office 2007)   -
//-                 24.03.2014 - B. Fischer                                 -
//-                     - FileKat PirPmsc, PmrPmsc, PirReeder, PmrReeder    -
//-                             zugefuegt                                   -
//-                  9.04.2014 - B. Fischer                                 -
//-                     - FileKat AdmHelpFiles zugefuegt                    -
//-                 11.04.2014 - B. Fischer                                 -
//-                     - FileKat AdmSetHelpFiles zugefuegt                 -
//-                 28.04.2014 - B. Fischer                                 -
//-                     - FileKat CompanyLogo zugefuegt                     -
//-                  6.05.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_SMB zugefuegt                       -
//-                 19.08.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_PASS2 zugefuegt                     -
//-                 21.08.2014 - B. Fischer                                 -
//-                     - FileKat MissionEmbark zugefuegt                   -
//-                 22.08.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_SMCARD zugefuegt                    -
//-                 25.08.2014 - B. Fischer                                 -
//-                     - FileKat FSREG zugefuegt                           -
//-                 21.09.2014 - B. Fischer                                 -
//-                     - FileKat TransitFolderFile zugefuegt               -
//-                 23.09.2014 - B. Fischer                                 -
//-                     - FileKat BlankForm zugefuegt                       -
//-                 29.09.2014 - B. Fischer                                 -
//-                     - PCASP_DEFS10 -> PCASP_QUALIFLAG geaendert         -
//-                  7.11.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_CV zugefuegt                        -
//-                 26.01.2015 - B. Fischer                                 -
//-                     - FileKat AMENDED_GUARDCON, AMENDED_RUF,            -
//-                             AMENDED_SOP + AMENDED_ANY zugefuegt         -
//-                 11.06.2015 - B. Fischer                                 -
//-                     - FileKat BIANNUAL_REPORT zugefuegt                 -
//-                     - FileKat WEEKLY_REPORT zugefuegt                   -
//-                  6.08.2015 - B. Fischer                                 -
//-                     - DOC Files in TransitFolderFile zugelassen         -
//-                 19.10.2017 - B. Fischer                                 -
//-                     -   FileKat "PurchaseDocument", "ExportCertificate",-
//-                             "EUC_OGCTL", "DecommissionCertificate" +    -
//-                             "SoldDestroyDoc" zugefuegt                  -
//-                  8.01.2018 - B. Fischer                                 -
//-                     - FileKat "AdmLoginImage" zugefuegt                 -
//-                 12.01.2018 - B. Fischer                                 -
//-                     - FileKat EUC_OGCTL in EUR + OGCTL getrennt         -
//-                 16.01.2018 - B. Fischer                                 -
//-                     - FileKat MissionFolderWeapon zugefuegt             -
//-                  9.05.2018 - B. Fischer                                 -
//-                     - FileKKat VettingReportFile,                       -
//-                         VettingCertificateFile, VettingIsoFile zugef.   -
//-                  5.03.2020 - B. Fischer                                 -
//-                     - FileKat PROPOSE_ADD zugefuegt                     -
//-                 25.03.2020 - B. Fischer                                 -
//-                     - FileKat CORONA_NEWS zugefuegt                     -
//---------------------------------------------------------------------------

function GetAllowedFiles($sFileKat)
{
    $aAllowedFiles = match ($sFileKat) {
        "AdmHelpFiles", "AdmSetHelpFiles" => ['PDF'],
        "AdmLoginImage" => ['JPG', 'PNG'],
        "AMENDED_GUARDCON", "AMENDED_RUF", "AMENDED_SOP", "AMENDED_ANY" => ['PDF'],
        "BIANNUAL_REPORT", "WEEKLY_REPORT", "CORONA_NEWS" => ['PDF'],
        "BlankForm" => ['DOC', 'DOCX', 'PDF', 'XLS', 'XLSX'],
        "CompanyLogo" => ['JPG'],
        "MissionEmbark" => ['DOC', 'PDF'],
        "FSR" => ['PDF', 'TXT'],
        "GTM" => ['DOC', 'JPG', 'JPEG', 'PDF', 'XLS'],
        "FSREG", "MissionFolderPcasp", "MissionFolderWeapon", "MissionWaiver", "PirPmsc", "PmrPmsc", "PirReeder", "PmrReeder" => ['PDF'],
        "PCASP_PIC" => ['GIF', 'JPG', 'JPEG'],
        "PCASP_PASS", "PCASP_PASS2" => ['PDF'],
        "PCASP_VAC", "PCASP_VAC1", "PCASP_VAC2", "PCASP_VISA", "PCASP_SMB", "PCASP_SMCARD", "PCASP_QUALI", "PCASP_DEFQUALI", "PCASP_QUALIFLAG", "PCASP_CV" => ['PDF'],
        "PROPOSE_ADD" => ['PDF'],
        "PuI" => ['DOC', 'GIF', 'JPG', 'JPEG', 'PDF'],
        "TERMS" => ['PDF'],
        "TIMESHEET" => ['DOC', 'JPG', 'JPEG', 'PDF', 'TXT', 'XLS'],
        "TransitFolderFile" => ['DOC', 'PDF'],
        "PurchaseDocument", "ExportCertificate", "EUC", "OGCTL", "DecommissionCertificate", "SoldDestroyDoc" => ['DOC', 'PDF'],
        "VettingReportFile", "VettingCertificateFile", "VettingIsoFile" => ['PDF'],
        default => [],
    }; // switch

    return $aAllowedFiles;
} // GetAllowedFiles()


//---------------------------------------------------------------------------
//-  Name       :   MakeRandFilename                                        -
//-  Descript   :   Erzeugt eine zufaellige 4stellige Ziffer, welche        -
//-                     mit '_' hinter dem Dateinamen und vor der Datei-    -
//-                     Erweiterung eingefuegt wird, um doppelte Dateinamen -
//-                     zu vermeiden.                                       -
//-  Args       :   (string)  $sFileName    - Dateiname (original)          -
//-                 (string)  $sRandNo      - (Adresse) Zufallsnummer       -
//-  Ret-Value  :   (string)  $sFileName    - geaenderten Dateinamen        -
//-                                 oder false, wenn ungueltiger Name       -
//-  created    :   18.06.2013 - B. Fischer                                 -
//-  change     :    5.03.2020 - B. Fischer                                 -
//-                     - Random Ziffer 5 stellig                           -
//---------------------------------------------------------------------------

function MakeRandFilename($sFileName, &$sRandNo)
{
    if (($nPos = strrpos((string) $sFileName, '.')) != false)
    {
        $sFname = substr((string) $sFileName, 0, $nPos);
        $sFext = substr((string) $sFileName, $nPos);
        $sRandNo = random_int(10000, 99999);

        $sFileName = $sFname . '_' . $sRandNo . $sFext;
        return $sFileName;
    }
    return false;
} // MakeRandFilename()


//---------------------------------------------------------------------------
//- Name        :   SaveFile                                                -
//- Descript    :   Speichern der uebertragenen Datei in DB + Filesystem    -
//- Args        :   (array)   $aPostData    - POST Daten                    -
//-                 (array)   $aFile        - FILE Daten                    -
//-                 (int)     $nClientID    - Client ID                     -
//-                 (string)  $sFileKat     - File Kategorie                -
//-                 (int)     $nUID         - User ID                       -
//-                 (bool)    $bWithRegion  - Mit Region speichern          -
//-                 (int)     $nDsnr        - Datensatz Nr                  -
//-                 (int)     $nPcaspId     - Pcasp ID                      -
//- Ret-Values  :   (string)  $sMsg         - (fehler-)Meldung              -
//- created     :   07.02.2013 - B. Fischer                                 -
//- change      :   26.06.2013 - B. Fischer                                 -
//-                     - GetAllowedFiles()     eingebunden                 -
//-                  3.09.2013 - B. Fischer                                 -
//-                     - FileKat PCASP zugefuegt                           -
//-                         Upload von PCASP Passfotos                      -
//-                  7.10.2013 - B. Fischer                                 -
//-                     - $bWithRegion zugefuegt                            -
//-                     - $sDbRegion + $sRegion zugefuegt                   -
//-                 22.10.2013 - B. Fischer                                 -
//-                     - $sFileKat TIMESHEET zugefuegt                     -
//-                 27.11.2013 - B. Fischer                                 -
//-                     - Bereich 'Nachbearbeitung' zugefuegt               -
//-                     - WriteToDoEntry() in Nachbearbeitung eingefuegt    -
//-                 13.12.2013 - B. Fischer                                 -
//-                     - $sFileKat FSR zugefuegt                           -
//-                 19.12.2013 - B. Fischer                                 -
//-                     - FileKat PCASP -> PCASP_PIC geaendert              -
//-                     - FileKat PCASP_PASS zugefuegt                      -
//-                     - FileKat PCASP_VAC zugefuegt                       -
//-                     - $nPcaspId zugefuegt                               -
//-                  5.02.2014 - B. Fischer                                 -
//-                     - case PCASP_VAC auf Tabelle PcaspVaccination angep.-
//-                  6.02.2014 - B. Fischer                                 -
//-                     - PCASP_VAC1 + PCASP_VAC2 + PCASP_VISA zugefuegt    -
//-                     - PCASP_QUALI zugefuegt                             -
//-                 19.02.2014 - B. Fischer                                 -
//-                     - FileKat MissionFolderPcasp zugefuegt              -
//-                 20.02.2014 - B. Fischer                                 -
//-                     - FileKat PuI zugefuegt                             -
//-                  6.03.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_DEFQUALI zugefuegt                  -
//-                     - FileKat PCASP_DEFS10 zugefuegt                    -
//-                 19.03.2014 - B. Fischer                                 -
//-                     - FileKat MissionWaiver zugefuegt                   -
//-                 24.03.2014 - B. Fischer                                 -
//-                     - FileKat PirPmsc, PmrPmsc, PirReeder, PmrReeder    -
//-                             zugefuegt                                   -
//-                  1.04.2014 - B. Fischer                                 -
//-                     - Upload in "PCASP_VAC", "PCASP_VISA" +             -
//-                         "PCASP_QUALI" setzt Approval Flag zurueck       -
//-                  9.04.2014 - B. Fischer                                 -
//-                     - FileKat AdmHelpFiles zugefuegt                    -
//-                 11.04.2014 - B. Fischer                                 -
//-                     - FileKat AdmSetHelpFiles zugefuegt                 -
//-                 28.04.2014 - B. Fischer                                 -
//-                     - FileKat CompanyLogo zugefuegt                     -
//-                  6.05.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_SMB zugefuegt                       -
//-                 19.08.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_PASS2 zugefuegt                     -
//-                 21.08.2014 - B. Fischer                                 -
//-                     - FileKat MissionEmbark zugefuegt                   -
//-                 22.08.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_SMCARD zugefuegt                    -
//-                 25.08.2014 - B. Fischer                                 -
//-                     - FileKat FSREG zugefuegt                           -
//-                 21.09.2014 - B. Fischer                                 -
//-                     - FileKat TransitFolderFile zugefuegt               -
//-                 23.09.2014 - B. Fischer                                 -
//-                     - FileKat BlankForm zugefuegt                       -
//-                 29.09.2014 - B. Fischer                                 -
//-                     - -PCASP_DEFS10 -> PCASP_QUALIFLAG geaendert        -
//-                  7.11.2014 - B. Fischer                                 -
//-                     - FileKat PCASP_CV zugefuegt                        -
//                   3.12.2014 - B. Fischer                                 -
//-                     - PCASP_DEFQUALI + PCASP_QUALIFLAG Speichern Fehler -
//-                             behoben                                     -
//-                     - $nTypId zugefuegt                                 -
//-                 24.03.2015 - B. Fischer                                 -
//-                     - RemoveSingleQuotation() eingebunden               -
//-                 11.06.2015 - B. Fischer                                 -
//-                     - FileKat BIANNUAL_REPORT zugefuegt                 -
//-                     - FileKat WEEKLY_REPORT zugefuegt                   -
//-                 19.10.2017 - B. Fischer                                 -
//-                     -   FileKat "PurchaseDocument", "ExportCertificate",-
//-                             "EUC_OGCTL", "DecommissionCertificate" +    -
//-                             "SoldDestroyDoc" zugefuegt                  -
//-                  6.11.2017 - B. Fischer                                 -
//-                     - Waffen Status nach Upload auf Pending             -
//-                  8.01.2018 - B. Fischer                                 -
//-                     - FileKat "AdmLoginImage" zugefuegt                 -
//-                 12.01.2018 - B. Fischer                                 -
//-                     - FileKat EUC_OGCTL in EUR + OGCTL getrennt         -
//-                 16.01.2018 - B. Fischer                                 -
//-                     - FileKat MissionFolderWeapon zugefuegt             -
//-                 12.02.2018 - B. Fischer                                 -
//-                     - PCASP Upload setzt Status auf Pending (Nachbearb.)-
//-                  9.05.2018 - B. Fischer                                 -
//-                     - FileKKat VettingReportFile,                       -
//-                         VettingCertificateFile, VettingIsoFile zugef.   -
//-                  5.03.2020 - B. Fischer                                 -
//-                     - FileKat PROPOSE_ADD zugefuegt                     -
//-                     - SendEmailAlert(20     eingebunden                 -
//-                 25.03.2020 - B. Fischer                                 -
//-                     - FileKat CORONA_NEWS zugefuegt                     -
//---------------------------------------------------------------------------

function SaveFile($aPostData, $aFile, $nClientID, $sFileKat, $nUID, $bWithRegion, $nDsnr, $nPcaspId, $sRoleID, $nPmscId, $nSmId, $nTypId)
{
    $sTable = null;
    $sDbFile = null;
    $sLfdWhere = null;
    $sDbClient = null;
    $sDbCategory = null;
    $sDbRegion = null;
    $sDbPath = null;
    $sDbComment = null;
    $sDbValid = null;
    $sDbUploaded = null;
    $sDbUplBy = null;
    $nClient = null;
    $sKat = null;
    $sRegion = null;
    $sDbKey = null;
    $sWhereID = null;
    $sDbTyp = null;
    $sFileTyp = null;
    $sDbApproved = null;
    $sDBPcaspID = null;
    $sDbAccess = null;
    $nFileOwner = null;
    $nAccess = null;
    $sBy = null;
    $sByVal = null;
    $sOldFile = null;
    $sFileName = null;
    global $bSqlExecAUS;
    global $bSaveFileAUS;

    $sMsg        = "";
    $sAllowedExt = "";
    $nLfdNr      = "";
    $sSql        = "";
    $sFileStart  = "";
    $bInsert     = true;

    switch ($sFileKat)
    {
        case "AdmHelpFiles":
        case "AdmSetHelpFiles":
            $sPath = "help/";
            break;

        case "AdmLoginImage":
            $sPath = "images/";
            break;

        case "AMENDED_GUARDCON":                                    // Amended Guardcon
            $sPath = "uploads/Contracts/". $nClientID ."/terms/";
            $sTable  = "Contracts";
            $sDbFile = "AmendedGuardcon";
            break;

        case "AMENDED_RUF":                                         // Amended RUF
            $sPath = "uploads/Contracts/". $nClientID ."/terms/";
            $sTable  = "Contracts";
            $sDbFile = "AmendedRuf";
            break;

        case "AMENDED_SOP":                                         // Amended SOP
            $sPath = "uploads/Contracts/". $nClientID ."/terms/";
            $sTable  = "Contracts";
            $sDbFile = "AmendedSop";
            break;

        case "AMENDED_ANY":                                         // Amended Any
            $sPath = "uploads/Contracts/". $nClientID ."/terms/";
            $sTable  = "Contracts";
            $sDbFile = "AmendedAny";
            break;

        case "BIANNUAL_REPORT":
            $sPath = "uploads/BW_Reports/";
            $sTable  = "BiannualReports";
            break;

        case "BlankForm":
            $sPath = "Documents/BlankForms/";
            $sTable  = "BlankFormFiles";
            break;

        case "CompanyLogo":
            $sPath = "images/companies/";
            $sTable  = "lov_clients";
            $sDbFile = "ImageFile";
            break;

        case "CORONA_NEWS":
            $sPath  = "uploads/BW_Reports/";
            $sTable = "CoronaNews";
            break;

        case "FSR":
            $sPath = "uploads/FSR/". $nClientID ."/";
            $sTable  = "FlagStateReg";
            $sDbClient = "ClientID";
            $nClient = $nClientID;
            $sDbFile = "RegFilename";
            break;

        case "FSREG":                                               // Flagstate Details (Countries)
            $sLang   = SecureInput($aPostData['Lang']);
            $sPath   = "uploads/FsReg/";
            $sTable  = "lov_countries";
            $sDbFile = $sLang == "DE" ? "FsFile_DE" : "FsFile_EN";
            break;

        case "GTM":
            $sPath = "uploads/GTM/". $nClientID ."/";
            $sTable  = "GeneralTerms";
            $sDbClient = "ClientID";
            $sDbCategory = "Category";
            $sDbPath = "PathName";
            $sDbFile = "UplFileName";
            $sDbComment = "Comment";
            $sDbValid = "ValidFrom";
            $sDbUploaded = "Uploaded";
            $sDbUplBy = "UploadedBy";
            $sKat = $nClientID;
            $nClient = "NULL";
            $sDbRegion = ", RegionID";
            $sRegion = SecureInput($aPostData['Region']);
            $sRegion == "" ? $sRegion = ", NULL" : ", ".$sRegion;
            $sLfdWhere = " WHERE ". $sDbCategory ." = ". $sKat ."";
            break;

        case "MissionEmbark":
            $sPath   = "uploads/Contracts/". $nClientID ."/MF/";
            $sTable  = "ContractMissionFolder";
            $sDbFile = "EmbarkationForm";
            $sDbKey  = "PcaspID";
            break;

        case "MissionFolderPcasp":
            $sPath   = "uploads/Contracts/". $nClientID ."/MF/";
            $sTable  = "ContractMissionFolder";
            $sDbFile = "UploadFile";
            $sDbKey  = "PcaspID";
            break;

        case "MissionFolderWeapon":
            $sPath   = "uploads/Contracts/". $nClientID ."/MF/";
            $sTable  = "ContractMissionFolder";
            $sDbFile = "WeaponUploadFile";
            $sDbKey  = "WeaponID";
            break;

        case "MissionWaiver":
            $sPath = "uploads/Client/". $nPmscId ."/PCASP/";
            $sTable  = "ContractMissionFolder";
            $sDbFile = "SignedWaiver";
            break;

        case "PCASP_PASS":
            $sPath = "uploads/Client/". $nClientID ."/PCASP/";
            $sTable  = "PcaspStammdaten";
            $sDbFile = "PassFileName";
            break;

        case "PCASP_PASS2":
            $sPath = "uploads/Client/". $nClientID ."/PCASP/";
            $sTable  = "PcaspStammdaten";
            $sDbFile = "Pass2FileName";
            break;

        case "PCASP_PIC":
            $sPath = "uploads/Client/". $nClientID ."/PCASP/";
            $sTable  = "PcaspStammdaten";
            $sDbFile = "PicFileName";
            break;

        case "PCASP_VAC":
            $sPath = "uploads/Client/". $nClientID ."/PCASP/";
            $sTable  = "PcaspVaccination";
            $sWhereID = "ID";
            $sDbPcasp = "PcaspID";
            $sDbClient = "PmscID";
            $nClient = $nClientID;
            $sDbTyp = "VacFileTyp";
            $sFileTyp = 1;
            $sDbFile = "VacFileName";
            $sDbComment = "VacFileComment";
            $sDbUploaded = "VacDateUpload";
            $sDbApproved = "VacApproved";
            break;

        case "PCASP_VISA":
            $sPath = "uploads/Client/". $nClientID ."/PCASP/";
            $sTable  = "PcaspVisa";
            $sWhereID = "ID";
            $sDbPcasp = "PcaspID";
            $sDbClient = "PmscID";
            $nClient = $nClientID;
            $sDbTyp = "VisaFileTyp";
            $sFileTyp = 1;
            $sDbFile = "VisaFileName";
            $sDbComment = "VisaFileComment";
            $sDbUploaded = "VisaDateUpload";
            $sDbApproved = "VisaApproved";
            break;

        case "PCASP_SMB":
            $sPath = "uploads/Client/". $nClientID ."/PCASP/";
            $sTable  = "PcaspSmb";
            $sWhereID = "ID";
            $sDbPcasp = "PcaspID";
            $sDbClient = "PmscID";
            $nClient = $nClientID;
            $sDbTyp = "SmbFileTyp";
            $sFileTyp = 1;
            $sDbFile = "SmbFileName";
            $sDbComment = "SmbFileComment";
            $sDbUploaded = "SmbDateUpload";
            $sDbApproved = "SmbApproved";
            break;

        case "PCASP_SMCARD":
            $sPath = "uploads/Client/". $nClientID ."/PCASP/";
            $sTable  = "PcaspSmb";
            $sWhereID = "ID";
            $sDbPcasp = "PcaspID";
            $sDbClient = "PmscID";
            $nClient = $nClientID;
            $sDbTyp = "SmCardFileTyp";
            $sFileTyp = 1;
            $sDbFile = "SmCardFileName";
            $sDbComment = "SmCardFileComment";
            $sDbUploaded = "SmCardDateUpload";
            $sDbApproved = "SmCardApproved";
            break;

        case "PCASP_CV":
            $sPath = "uploads/Client/". $nClientID ."/PCASP/";
            $sTable  = "PcaspStammdaten";
            $sDbFile = "CvFileName";
            break;

        case "PCASP_QUALI":
            $sPath = "uploads/Client/". $nClientID ."/PCASP/";
            $sTable  = "PcaspQualification";
            $sWhereID = "ID";
            $sDbPcasp = "PcaspID";
            $sDbClient = "PmscID";
            $nClient = $nClientID;
            $sDbTyp = "QualiFileTyp";
            $sFileTyp = 1;
            $sDbFile = "QualiFileName";
            $sDbComment = "QualiFileComment";
            $sDbUploaded = "QualiDateUpload";
            $sDbApproved = "QualiApproved";
            break;

        case "PCASP_DEFQUALI":
            $sPath = "uploads/Client/". $nClientID ."/PCASP/";
            $sTable  = "PcaspFlagQualification";
            $sWhereID = "QualiID";
            $sDbTyp = "QualiFileTyp";
            $sFileTyp = 1;
            $sDbFile = "QualiFileName";
            $sDbComment = "QualiFileComment";
            $sDbUploaded = "QualiDateUpload";
            $sDBPcaspID = "QualiPcaspID";
            $sDbApproved = "QualiApproved";
            break;

        case "PCASP_QUALIFLAG":
            $sPath = "uploads/Client/". $nClientID ."/PCASP/";
            $sTable  = "PcaspFlagQualification";
            $sWhereID = "QualiID";
            $sDbTyp = "QualiFileTyp";
            $sFileTyp = 1;
            $sDbFile = "QualiFileName";
            $sDbComment = "QualiFileComment";
            $sDbUploaded = "QualiDateUpload";
            $sDBPcaspID = "QualiPcaspID";
            $sDbApproved = "QualiApproved";
            break;

        case "PCASP_VAC1":
            $sPath = "uploads/Client/". $nClientID ."/PCASP/";
            $sTable  = "PcaspStammdaten";
            $sDbFile = "Vac1stPage";
            break;

        case "PCASP_VAC2":
            $sPath = "uploads/Client/". $nClientID ."/PCASP/";
            $sTable  = "PcaspStammdaten";
            $sDbFile = "Vac2ndPage";
            break;

        case "PirPmsc":                                             // Post Incident Report Pmsc (MF)
        case "PmrPmsc":                                             // Post Mission Report Pmsc (MF)
        case "PirReeder":                                           // Post Incident Report Reeder (MF)
        case "PmrReeder":                                           // Post Mission Report Reeder (MF)
            $sPath = "uploads/Contracts/". $nClientID ."/MF/";
            $sTable  = "ContractPostReports";
            $sDbFile = $sFileKat;
            break;

        case "PROPOSE_ADD":                                         // Proposal Upload
            $sPath = "uploads/Pricing/";
            $sTable  = "PricingUploads";
            $sFileStart = "P_". $nClientID ."_";
            break;

        case "PuI":
            $sPath = "uploads/PuI/". $nClientID ."/";
            $sTable  = "PuI";
            $sDbFile = "PuIFileName";
            break;

        case "TERMS":
            $sPath = "uploads/Contracts/". $nClientID ."/terms/";
            $sTable  = "client_terms";
            $sDbClient = "fk_client";
            $sDbCategory = "category";
            $sDbPath = "path";
            $sDbFile = "filename";
            $sDbComment = "comment";
            $sDbValid = "validfrom";
            $sDbUploaded = "uploaded";
            $sDbUplBy = "uploadedBy";
            $sDbRegion = "";
            $sRegion = "";
            $sKat = 1;
            $nClient = $nClientID;
            $sLfdWhere = " WHERE ". $sDbClient ." = ". $nClient ." AND ". $sDbCategory ." = ". $sKat ."";
            break;

        case "TIMESHEET":
            $sPath = "uploads/TimeSheet/". $nClientID ."/";
            $sTable  = "TimeSheetUploads";
            $sDbClient = "ContractRefID";
            $sDbPath = "path";
            $sDbFile = "filename";
            $sDbComment = "comment";
            $sDbUploaded = "uploaded";
            $sDbUplBy = "uploadedBy";
            $nClient = $nClientID;
            $sLfdWhere = " WHERE ". $sDbClient ." = ". $nClient ."";
            break;

        case "TransitFolderFile":
            $sPath = "uploads/Contracts/". $nClientID ."/MF/";
            $sTable  = "TransitFolderFiles";
            switch ($sRoleID)
            {
                case CLIENT_REEDER:
                case CLIENT_BROKER:
                    $nFileOwner = $nSmId;
                    $sDbAccess = "AccessSm";
                    $nAccess = 1;
                    break;

                case CLIENT_PMSC:
                    $nFileOwner = $nPmscId;
                    $sDbAccess = "AccessPmsc";
                    $nAccess = 1;
                    break;

                case CLIENT_MRQ:
                    $nFileOwner = 0;
                    break;
            } // switch
            break;

        case "WEEKLY_REPORT":
            $sPath  = "uploads/BW_Reports/";
            $sTable = "WeeklyReports";
            break;

//- Weapons
        case "PurchaseDocument":
            $sPath  = "uploads/Client/". $nPmscId ."/WEAPONS/";     // Upload Pfad
            $sTable = "Weapons";
            $sDbApproved = "Approved_PurchaseDocument";
            $sBy = "AP_By";
            $sByVal = "null";
            $sDbFile = $sFileKat;
            break;

        case "ExportCertificate":
            $sPath  = "uploads/Client/". $nPmscId ."/WEAPONS/";     // Upload Pfad
            $sTable = "Weapons";
            $sDbApproved = "Approved_ExportCertificate";
            $sBy = "AE_By";
            $sByVal = "null";
            $sDbFile = $sFileKat;
            break;

        case "EUC":
            $sPath  = "uploads/Client/". $nPmscId ."/WEAPONS/";     // Upload Pfad
            $sTable = "Weapons";
            $sDbApproved = "Approved_EUC";
            $sBy = "AEU_By";
            $sByVal = "null";
            $sDbFile = $sFileKat;
            break;

        case "OGCTL":
            $sPath  = "uploads/Client/". $nPmscId ."/WEAPONS/";     // Upload Pfad
            $sTable = "Weapons";
            $sDbApproved = "Approved_OGCTL";
            $sBy = "AOG_By";
            $sByVal = "null";
            $sDbFile = $sFileKat;
            break;

        case "DecommissionCertificate":
            $sPath  = "uploads/Client/". $nPmscId ."/WEAPONS/";     // Upload Pfad
            $sTable = "Weapons";
            $sDbApproved = "Approved_DecommissionCertificate";
            $sBy = "AD_By";
            $sByVal = "null";
            $sDbFile = $sFileKat;
            break;

        case "SoldDestroyDoc":
            $sPath  = "uploads/Client/". $nPmscId ."/WEAPONS/";     // Upload Pfad
            $sTable = "Weapons";
            $sDbApproved = "Approved_SoldDestroy";
            $sBy = "SD_By";
            $sByVal = "null";
            $sDbFile = $sFileKat;
            break;

        case "VettingReportFile":
        case "VettingCertificateFile":
        case "VettingIsoFile":
            $sPath   = "uploads/Client/". $nPmscId ."/Vetting/";
            $sTable = "PmscVetting";
            $sDbFile = $sFileKat;
            break;

        default:
            $sPath = "uploads/div/$nClientID/";
            break;
    } // switch

    $aAllowedFiles  = GetAllowedFiles($sFileKat);                   // Erlaubte Extension ermitteln
    $sSrcFN         = basename( (string) $_FILES['uploadedfile']['name']);   // Sourcefile ermitteln


//---
//- Check Extension
//---
    $sExt = GetExtension($sSrcFN);
    //ProtocN("SimpleUpload: sExt", $sExt, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if (in_array(strtoupper($sExt), $aAllowedFiles) == false)       // Extension zugelassen?
    {
        foreach ($aAllowedFiles AS $sEntry)
            $sAllowedExt .= $sEntry.",";                            // Extension -> String
        $sAllowedExt = substr_replace($sAllowedExt, "", -1);        // letztes Komma entfernen
        return "Only (". $sAllowedExt .") files are allowed!";
    }

    $sTmpFN = $_FILES['uploadedfile']['tmp_name'];
    //ProtocN("SimpleUpload: sTmpFN", $sTmpFN, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    //ProtocN("SimpleUpload: sPath", $sPath, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if (!is_dir($sPath))                                            // Wenn Verzeichnis noch nicht vorhanden ...
        mkdir($sPath, 0777, true);                                  // ... anlegen, rekursiv


//---
//- Existiert bereits dieses File
//---
    if (($sFileKat != "AdmHelpFiles") &&                            // Helpfiles bekommen keine num Erweiterung
        ($sFileKat != "AdmLoginImage") &&                           // --"--
        ($sFileKat != "AdmSetHelpFiles") &&                         // --"--
        ($sFileKat != "CompanyLogo"))                               // Company Logos auch nicht
    {
        do
        {
            clearstatcache();
            $sNewFN = MakeRandFilename($sSrcFN, $sRandNo);          // Filenamen mit Zufallszahl erweitern

            if ($sNewFN == false)
                break;

            //ProtocN("SimpleUpload: Neuer Filename - sFilename", $sFilename, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }
        while (file_exists($sPath.$sNewFN) == true);                // Neue Zufallszahl bis nicht benutzer Filename gefunden
    }
    else
    {
        $sNewFN = $sSrcFN;                                          // Filenamen 1:1 uebernehmen
    }

    $sNewFN = $sFileStart != "" ? $sFileStart.$sNewFN : $sNewFN;    // Pre Extension anfuegen, wenn vorhanden
    $sNewFN     = RemoveSingleQuotation($sNewFN);                   // Zeichen ' aus Filename entfernen
    //ProtocN("SimpleUpload: sNewFN", $sNewFN, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($bSaveFileAUS == false)
    {
        if (move_uploaded_file($sTmpFN, $sPath . $sNewFN))
        {
            if ($sSrcFN == $sNewFN)
                $sMsg = "The file '".  $sSrcFN . "' has been uploaded";
            else
                $sMsg = "The file '".  $sSrcFN . "' has been uploaded as '". $sNewFN . "'";




//---
//- Warten bis das Dokument komplett gespeichert ist
//---
            $nTimeout = 20;
            $nStart = date('s');
            $nEnde = $nStart + $nTimeout;
            $sFileName = $sPath . $sNewFN;

            while (! file_exists($sFileName))
            {
                if (date('s') >= $nEnde)
                {
                    protoc("SimpleUpload - ErrInfo=Time Out erreicht", "", "Err.log");
                    exit;
                }
                usleep(100);                                        //100 Mikrosekunden warten
            } // while


            //ProtocN("SimpleUpload: sPath", $sPath, false, __FUNCTION__, __LINE__, "test.log");
            //ProtocN("SimpleUpload: sNewFN", $sNewFN, false, __FUNCTION__, __LINE__, "test.log");


//---
//- DB Eintrag schreiben
//---
            switch ($sFileKat)
            {
                case "AMENDED_GUARDCON":                            // Company Logo
                case "AMENDED_RUF":                                 // Amended RUF
                case "AMENDED_SOP":                                 // Amended SOP
                case "AMENDED_ANY":                                 // Amended Any
                    $sSql = "   UPDATE  ". $sTable ."
                                SET     ". $sDbFile ." = '". $sNewFN ."'
                                WHERE   ID = ". $nClientID ."
                            ;";
                    $bInsert = false;
                    break;

                case "BIANNUAL_REPORT":
                case "WEEKLY_REPORT":
                case "CORONA_NEWS":
                    $sContents  = SecureInput($aPostData['comment']);
                    $sValidDate = sqlPrepareDate($aPostData['ValidDate']);

                    $sSql = "   INSERT INTO ". $sTable ."
                                            (
                                                Contents
                                                , ReportDate
                                                , UploadedDate
                                                , UploadedBy
                                                , Path
                                                , Filename
                                                , Aktiv
                                            )
                                        VALUES
                                            (
                                                '". $sContents ."'
                                                , ". $sValidDate ."
                                                , CURRENT_TIMESTAMP
                                                , ". $nUID ."
                                                , '". $sPath ."'
                                                , '". $sNewFN ."'
                                                , 1
                                            )
                            ;";
                    $bInsert = true;
                    break;

                case "BlankForm":
                    $sComment = SecureInput($aPostData['comment']);

                    $sSql = "   INSERT INTO ". $sTable ."
                                            (
                                                FormFileName
                                                , FormFileComment
                                                , FormUplDate
                                                , FormUplByUserID
                                            )
                                        VALUES
                                            (
                                                '". $sNewFN ."'
                                                , '". $sComment ."'
                                                , CURRENT_TIMESTAMP
                                                , ". $nUID ."
                                            )
                            ;";
                    $bInsert = true;
                    break;

                case "CompanyLogo":                                 // Company Logo
                    $sSql = "   UPDATE  ". $sTable ."
                                SET     ". $sDbFile ." = '". $sNewFN ."'
                                WHERE   ID = ". $nDsnr ."
                        ;";
                    $bInsert = false;
                    break;

                case "FSR":                                         // Flagstate Regulations
                    {
                        $sSql = "   UPDATE  ". $sTable ."
                                    SET     ". $sDbFile ." = '". $sNewFN ."'
                                    WHERE   ID = ". $nDsnr ."
                            ;";
                        $bInsert = false;
                    }
                    break;

                case "FSREG":                                       // Flagstate Details (Countries)
                    $sSql = "   UPDATE  ". $sTable ."
                                SET     ". $sDbFile ." = '". $sNewFN ."'
                                WHERE   ID = ". $nDsnr ."
                        ;";
                    $bInsert = false;
                    break;

                case "GTM":                                         // General Terms
                case "TERMS":                                       // Terms
                    $sSqlLfdnr = "  SELECT      MAX(LfdNr) AS LfdNr
                                    FROM        ". $sTable ."
                                    ". $sLfdWhere ."
                            ;";
                    //ProtocN("SimpleUpload: sSql", $sSqlLfdnr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    $dbTerms = new db();
                    $aDummy  = $dbTerms->GetSqlValue($sSqlLfdnr, $nLfdNr);
                    unset($dbTerms);

                    $nLfdNr++;

                    $sComment = SecureInput($aPostData['comment']);

                    $sSql = "   INSERT INTO ". $sTable ."
                                            (
                                                ". $sDbClient ."
                                                , ". $sDbCategory ."
                                                ". $sDbRegion."
                                                , LfdNr
                                                , ". $sDbPath ."
                                                , ". $sDbFile ."
                                                , ". $sDbComment ."
                                                , ". $sDbValid ."
                                                , ". $sDbUploaded ."
                                                , ". $sDbUplBy ."
                                            )
                                        VALUES
                                            (
                                                ". $nClient ."
                                                , ". $sKat ."
                                                ". $sRegion ."
                                                , ". $nLfdNr ."
                                                , '". $sPath ."'
                                                , '". $sNewFN ."'
                                                , '". $sComment ."'
                                                , CURRENT_TIMESTAMP
                                                , CURRENT_TIMESTAMP
                                                , ". $nUID ."
                                            )
                            ;";
                    $bInsert = true;
                    break;

                case "MissionFolderPcasp":
                case "MissionFolderWeapon":
                case "MissionEmbark":
                    $sSql = "   UPDATE  ". $sTable ."
                                SET     ". $sDbFile ." = '". $sNewFN ."'
                                WHERE   ". $sDbKey ." = ". $nPcaspId ."
                                        AND ContractRefID = ". $nClientID ."
                            ;";
                    $bInsert = false;
                    break;

                case "MissionWaiver":
                    $sSqlOldFile = "    SELECT      ". $sDbFile ."
                                        FROM        ". $sTable ."
                                        WHERE   PcaspID = ". $nPcaspId ."
                                                AND ContractRefID = ". $nClientID ."
                                ;";
                    //ProtocN("SimpleUpload: sSqlOldFile", $sSqlOldFile, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    $dbMW   = new db();
                    $aDummy = $dbMW->GetSqlValue($sSqlOldFile, $sOldFile);
                    unset($dbMW);

                    $sSql = "   UPDATE  ". $sTable ."
                                SET     ". $sDbFile ." = '". $sNewFN ."'
                                WHERE   PcaspID = ". $nPcaspId ."
                                        AND ContractRefID = ". $nClientID ."
                            ;";
                    $bInsert = false;
                    //ProtocN("SimpleUpload: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    break;

                case "PirPmsc":                                     // Post Incident Report Pmsc (MF)
                case "PmrPmsc":                                     // Post Mission Report Pmsc (MF)
                case "PirReeder":                                   // Post Incident Report Reeder (MF)
                case "PmrReeder":                                   // Post Mission Report Reeder (MF)
                    $sSql = "   INSERT INTO ". $sTable ."
                                            (
                                                ContractRefID
                                                , ". $sDbFile ."
                                            )
                                        VALUES
                                            (
                                                ". $nClientID ."
                                                , '". $sNewFN ."'
                                            )
                            ;";
                    $bInsert = true;
                    break;

                case "TIMESHEET":                                   // Timesheet
                    $sComment = SecureInput($aPostData['comment']);

                    $sSql = "   INSERT INTO ". $sTable ."
                                            (
                                                ". $sDbClient ."
                                                , ". $sDbPath ."
                                                , ". $sDbFile ."
                                                , ". $sDbComment ."
                                                , ". $sDbUploaded ."
                                                , ". $sDbUplBy ."
                                            )
                                        VALUES
                                            (
                                                ". $nClient ."
                                                , '". $sPath ."'
                                                , '". $sNewFN ."'
                                                , '". $sComment ."'
                                                , CURRENT_TIMESTAMP
                                                , ". $nUID ."
                                            )
                            ;";
                    $bInsert = true;
                    break;

                case "PCASP_PASS":                                  // PCASP PASS 1
                case "PCASP_PASS2":                                 // PCASP PASS 2
                case "PCASP_PIC":                                   // PCASP PIC
                case "PCASP_VAC1":                                  // PCASP Vac 1st Page
                case "PCASP_VAC2":                                  // PCASP Vac 2nd Page
                case "PCASP_CV":                                    // PCASP CV (Lebenslauf)
                    $sOldFile = "";
                    $sSqlOldFile = "    SELECT      ". $sDbFile ."
                                        FROM        ". $sTable ."
                                        WHERE   ID = ". $nDsnr ."
                                ;";
                    //ProtocN("SimpleUpload: sSqlOldFile", $sSqlOldFile, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    $dbPcasp    = new db();
                    $aDummy     = $dbPcasp->GetSqlValue($sSqlOldFile, $sOldFile);
                    unset($dbPcasp);
                    //ProtocN("SimpleUpload: sOldFile", $sOldFile, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                    $sSql = "   UPDATE  ". $sTable ."
                                SET     ". $sDbFile ."      = '". $sNewFN ."'
                                WHERE   ID = ". $nDsnr ."
                            ;";
                    $bInsert = false;
                    break;

                case "PCASP_VAC":
                case "PCASP_VISA":
                case "PCASP_SMB":
                case "PCASP_SMCARD":
                case "PCASP_QUALI":
                    $sSqlOldFile = "    SELECT      ". $sDbFile ."
                                        FROM        ". $sTable ."
                                        WHERE   ". $sWhereID ." = ". $nPcaspId ."
                                ;";
                    //ProtocN("SimpleUpload: sSqlOldFile", $sSqlOldFile, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    $dbPcasp2   = new db();
                    $aDummy     = $dbPcasp2->GetSqlValue($sSqlOldFile, $sOldFile);
                    unset($dbPcasp2);
                    //ProtocN("SimpleUpload: sOldFile", $sOldFile, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                    $sComment   = SecureInput($aPostData['comment']);

                    $sSql = "   UPDATE  ". $sTable ."
                                SET     ". $sDbTyp ."        = ". $sFileTyp ."
                                        , ". $sDbFile ."     = '". $sNewFN ."'
                                        , ". $sDbComment ."  = '". $sComment ."'
                                        , ". $sDbApproved ." = 0
                                        , ". $sDbUploaded ." = CURRENT_TIMESTAMP
                                WHERE   ". $sWhereID ." = ". $nPcaspId ."
                            ;";
                    $bInsert = false;
                    break;

                case "PCASP_DEFQUALI":
                case "PCASP_QUALIFLAG":
                    $sSqlOldFile = "    SELECT      ". $sDbFile ."
                                        FROM        ". $sTable ."
                                        WHERE       ". $sWhereID ."         = ". $nDsnr ."
                                                    AND ". $sDBPcaspID ."   = ". $nPcaspId ."
                                    ;";
                    //ProtocN("SimpleUpload: sSqlOldFile", $sSqlOldFile, false, __FUNCTION__, __LINE__, "test.log");
                    $dbPcasp3   = new db();
                    $aDummy     = $dbPcasp3->GetSqlValue($sSqlOldFile, $sOldFile);
                    unset($dbPcasp3);
                    //ProtocN("SimpleUpload: sOldFile", $sOldFile, false, __FUNCTION__, __LINE__, "test.log");

                    $sSqlTest = "   SELECT      ID
                                    FROM        ". $sTable ."
                                    WHERE       ". $sWhereID ."         = ". $nDsnr ."
                                                AND ". $sDBPcaspID ."   = ". $nPcaspId ."
                                ;";

                    //ProtocN("SimpleUpload: sSqlTest", $sSqlTest, false, __FUNCTION__, __LINE__, "test.log");
                    $dbPcasp4   = new db();
                    $aDummy     = $dbPcasp4->GetSqlValue($sSqlTest, $sId);
                    unset($dbPcasp4);
                    //ProtocN("SimpleUpload: sId", $sId, false, __FUNCTION__, __LINE__, "test.log");

                    $sComment = SecureInput($aPostData['comment']);

                    if ($sId == "")
                    {
                        $sSql = "   INSERT INTO ". $sTable ."
                                            (
                                                QualiTypID
                                                , QualiID
                                                , QualiPcaspID
                                                , QualiPmscID
                                                , QualiFileTyp
                                                , QualiFileName
                                                , QualiFileComment
                                                , QualiDateUpload
                                            )
                                        VALUES
                                            (
                                                ". $nTypId ."
                                                , ". $nDsnr ."
                                                , ". $nPcaspId ."
                                                , ". $nClientID ."
                                                , ". $sFileTyp ."
                                                , '". $sNewFN ."'
                                                , '". $sComment ."'
                                                , CURRENT_TIMESTAMP
                                            )
                            ;";
                        $bInsert = true;
                    }
                    else
                    {
                        $sSql = "   UPDATE  ". $sTable ."
                                    SET     ". $sDbTyp ."        = ". $sFileTyp ."
                                            , ". $sDbFile ."     = '". $sNewFN ."'
                                            , ". $sDbComment ."  = '". $sComment ."'
                                            , ". $sDbApproved ." = 0
                                            , ". $sDbUploaded ." = CURRENT_TIMESTAMP
                                    WHERE   ID  = ". $sId ."
                                            AND ". $sWhereID ."     = ". $nDsnr ."
                                            AND ". $sDBPcaspID ."   = ". $nPcaspId ."
                            ;";
                        $bInsert = false;
                    }

                    break;

                case "PROPOSE_ADD":                                 // Proposal Upload
                    $sSql = "   INSERT INTO ". $sTable ."
                                            (
                                                PricingID
                                                , FileName
                                                , Datum
                                            )
                                        VALUES
                                            (
                                                ". $nClientID ."
                                                , '". $sNewFN ."'
                                                , CURRENT_TIMESTAMP
                                            )
                            ;";
                    $bInsert = false;                               // Insert ID wird nicht benoetigt
                    break;

                case "PuI":
                    $sSql = "   UPDATE  ". $sTable ."
                                SET     ". $sDbFile ." = '". $sNewFN ."'
                                WHERE   ID = ". $nDsnr ."
                            ;";
                    $bInsert = false;
//                  ProtocN("SimpleUpload: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
                    break;

                case "TransitFolderFile":
                    $sComment = SecureInput($aPostData['comment']);

                    $sSql = "   INSERT INTO ". $sTable ."
                                            (
                                                ContractRefID
                                                , PmscID
                                                , SmID
                                                , UplPath
                                                , UplFileName
                                                , UplFileComment
                                                , UplFileOwner
                                                , UplDate
                                                , UplByUserID
                                                , ". $sDbAccess ."
                                                , AccessMrq
                                            )
                                        VALUES
                                            (
                                                ". $nClientID ."
                                                , ". $nPmscId ."
                                                , ". $nSmId ."
                                                , '". $sPath ."'
                                                , '". $sNewFN ."'
                                                , '". $sComment ."'
                                                , ". $nFileOwner ."
                                                , CURRENT_TIMESTAMP
                                                , ". $nUID ."
                                                , ". $nAccess ."
                                                , 1
                                            )
                            ;";
                    $bInsert = true;
                    break;

                case "PurchaseDocument":
                case "ExportCertificate":
                case "EUC":
                case "OGCTL":
                case "DecommissionCertificate":
                case "SoldDestroyDoc":
                    $sSql = "   UPDATE  ". $sTable ."
                                SET     ". $sDbFile ."          = '". $sNewFN ."'
                                        , ". $sDbApproved ."    = 0
                                        , ". $sBy ."            = ". $sByVal ."
                                        , Status                = 0
                                WHERE   ID                      = ". $nDsnr ."
                                        AND PmscID              = ". $nPmscId ."
                            ;";
                    $bInsert = false;
                    //ProtocN("SimpleUpload: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
                    break;

                case "VettingReportFile":
                case "VettingCertificateFile":
                case "VettingIsoFile":
                    if ($nDsnr == 0)                                // Insert
                    {
                        $sSql = "   INSERT INTO ". $sTable ."
                                (
                                    PmscID
                                    , ". $sDbFile ."
                                )
                            VALUES
                                (
                                    ". $nPmscId ."
                                    , '". $sNewFN ."'
                                )
                            ;";
                    }
                    else                                            // Update
                    {
                        $sSql = "   UPDATE  ". $sTable ."
                                    SET     ". $sDbFile ."          = '". $sNewFN ."'
                                    WHERE   ID                      = ". $nDsnr ."
                                            AND PmscID              = ". $nPmscId ."
                                ;";
                    }
                    //ProtocN("SimpleUpload: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
                    break;
            } // switch

            //ProtocN("SimpleUpload: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            //ProtocN("SimpleUpload: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
            //protoc("SimpleUpload - SaveFile: sSql", $sSql, DEBUG_LOGFILE);
            //protoc("SimpleUpload - SaveFile: sSql", $sSql, "test.log");

            if (($bSqlExecAUS == false) &&
                ($sSql != ""))
            {
                $dbEx       = new db();
                $aDbResult  = $dbEx->execute($sSql);

                if ($aDbResult === false)
                {
                    unset($dbEx);
                    ProtocN("SimpleUpload: There was an error saving the upload data in database, please inform your system administrator! sSql", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
                    return 'There was an error saving the upload data in database, please inform your system administrator!';
                }

                if ($bInsert == true)
                    $nDsnr  = $dbEx->insert_id();

                unset($dbEx);

                switch ($sFileKat)                                  // File Kat auswerten
                {
                    case "MissionWaiver":                           // Mission Signed Waiver
                    case "PCASP_PASS":                              // PCASP PASS 1
                    case "PCASP_PASS2":                             // PCASP PASS 2
                    case "PCASP_PIC":                               // PCASP PIC
                    case "PCASP_VAC":                               // PCASP Vac 1st Page
                    case "PCASP_VAC1":                              // PCASP Vac 1st Page
                    case "PCASP_VAC2":                              // PCASP Vac 2nd Page
                    case "PCASP_VISA":
                    case "PCASP_SMB":
                    case "PCASP_SMCARD":
                    case "PCASP_QUALI":
                    case "PCASP_DEFQUALI":
                    case "PCASP_QUALIFLAG":
                    case "PCASP_CV":
                        if ($sOldFile != "")
                        {
                            $sDeleteFile = $sPath.$sOldFile;
                            //ProtocN("SimpleUpload: sDeleteFile", $sDeleteFile, false, __FUNCTION__, __LINE__, "test.log");
                            unlink($sDeleteFile);                   // Altes Bild loeschen
                        }
                        break;
                } // switch
            }
            else
                ProtocN("SimpleUpload: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");


//---
//- Nachbearbeitung (Protokoll, Info etc.
//---
            switch ($sFileKat)
            {
                case "PCASP_PASS":                                  // PCASP PASS 1
                case "PCASP_PASS2":                                 // PCASP PASS 2
                case "PCASP_PIC":                                   // PCASP PIC
                case "PCASP_VAC1":                                  // PCASP Vac 1st Page
                case "PCASP_VAC2":                                  // PCASP Vac 2nd Page
                case "PCASP_CV":
                case "PCASP_VAC":
                case "PCASP_VISA":
                case "PCASP_SMB":
                case "PCASP_SMCARD":
                case "PCASP_QUALI":
                case "PCASP_QUALIFLAG":
                case "PCASP_DEFQUALI":
                case "PCASP_DEFS10":
                    //ProtocN("SimpleUpload: Pending -> nClientID", $nClientID, false, __FUNCTION__, __LINE__, "test.log");
                    //ProtocN("SimpleUpload: Pending -> nPcaspId", $nPcaspId, false, __FUNCTION__, __LINE__, "test.log");
                    //ProtocN("SimpleUpload: Pending -> nDsnr", $nDsnr, false, __FUNCTION__, __LINE__, "test.log");

                    $nID  = $nPcaspId > 0 ? $nPcaspId : $nDsnr;
                    $sSql = "   UPDATE  PcaspStammdaten
                                    SET     Status              = 0
                                            , StatusChanged     = CURRENT_TIMESTAMP
                                            , StatusChangedBy   = " . $_SESSION['UID'] ."
                                    WHERE   ID  = ". $nID ."
                            ;";
                    //ProtocN("SimpleUpload: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");

                    if (($bSqlExecAUS == false) &&
                        ($sSql != ""))
                    {
                        $dbEx       = new db();
                        $aDbResult  = $dbEx->execute($sSql);

                        if ($aDbResult === false)
                        {
                            unset($dbEx);
                            ProtocN("SimpleUpload: There was an error saving the upload data in database, please inform your system administrator! sSql", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
                            return 'There was an error saving the upload data in database, please inform your system administrator!';
                        }

                        unset($dbEx);
                    }
                    else
                        ProtocN("SimpleUpload: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");

                    break;

                case "PROPOSE_ADD":                                 // Proposal Upload
                    SendEmailAlert(20, $nDsnr, "", "", __FUNCTION__, __LINE__);     // 20 - Infomail fuer uploaded File in Proposal
                    break;

                case "TERMS":                                       // Terms
                    $sInfoText = "New Term of ". GetCompanyNameById($nClientID) ." must be confirmed";
                    $sRole = GetRoleByClientId($nClientID);
                    if ($sRole != "")
                        WriteToDoEntry($sInfoText, $sRole);
                    break;
            } // switch
        }
        else
        {
            ProtocN("SimpleUpload: There was an error uploading the file, please try again! sTmpFN", $sTmpFN, false, __FUNCTION__, __LINE__, "Err.log");
            ProtocN("SimpleUpload: There was an error uploading the file, please try again! sPath ", $sPath , false, __FUNCTION__, __LINE__, "Err.log");
            ProtocN("SimpleUpload: There was an error uploading the file, please try again! sNewFN", $sNewFN, false, __FUNCTION__, __LINE__, "Err.log");
            $sMsg = "There was an error uploading the file, please try again!";
        }
    }
        //error_log($sFileName,0);
    chmod($sFileName, 0777);                                        // Schreibrechte festlegen
    return $sMsg;
} // SaveFile


//---------------------------------------------------------------------------
//- Name        :   SelectRegion                                            -
//- Descript    :   Selektieren der Region                                  -
//- Args        :   (string)  $sOriginalFile    - Filename (dieser)         -
//-                 (int)     $nMenuID          - Menu ID                   -
//-                 (int)     $nClientID        - Client ID                 -
//-                 (string)  $sKat             - Kategorie                 -
//-                 (int)     $nFileId          - File ID                   -
//-                 (int)     $nRegionId        - Region ID                 -
//- Ret-Values  :   keine (void)                                            -
//- created     :    7.10.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SelectRegion($sOriginalFile, $nMenuID, $nClientId, $sFileKat, $nRegionId)
{
    $sSql = " SELECT * FROM lov_areas WHERE deleted IS NULL ORDER BY sort, name ;";
    //ProtocN("SimpleUpload: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $dbSelReg   = new db();
    $aRegion    = $dbSelReg->GetDBAssoc($sSql);
    unset($dbSelReg);
    //DebugArray($aRegion, "SimpleUpload - SelectRegion: aRegion");

    HtmlTrOpen();                                                   // TR Tag Oeffnen
    echo "<TD class='ohne_rahmen text_norm'>Select Region: </TD>\n";    // Label
    echo "<TD class='ohne_rahmen text_norm'>\n";
    echo "<SELECT name='Region' id='Region'>\n";
    echo "<OPTION value='0'>&nbsp;</OPTION>\n";                     // Leere Option

    foreach ($aRegion AS $nKey => $aRegionEntry)
    {
        if ($aRegionEntry['active'] == 1)
        {
            $nRegionId == $aRegionEntry['ID'] ? $sSelect = "selected" : $sSelect = "";
            echo "<OPTION value=". $aRegionEntry['ID'] ." ". $sSelect ."> ". $aRegionEntry['Name'] ." </OPTION>\n";
        }
    } // foreach

    echo "</SELECT>\n";
    echo "</TD>\n";
    HtmlTrClose();                                                  // TR Tag Oeffnen
} // SelectRegion();


?>
