<?php

//---------------------------------------------------------------------------
//- Name    :   PcaspMdQuali.php                                            -
//- Descript:   Pcasp Qualification Stammdaten verwalten                    -
//- created :    4.03.2014 - B. Fischer                                     -
//- change  :   13.03.2014 - B. Fischer                                     -
//-                 - JS:perform  new zugefuegt                             -
//-                 - PcaspMdQualiOut()                 geaendert           -
//-                 - SavePcaspMdQuali()                geaendert           -
//-             24.09.2014 - B. Fischer                                     -
//-                 - EditNewPcaspMdQualiType()         zugefuegt           -
//-                 - SelectCountry()                   zugefuegt           -
//-              1.10.2014 - B. Fischer                                     -
//-                 - EditMdQualiType()                 zugefuegt           -
//-                 - SaveMdQualiType()                 zugefuegt           -
//-                 - SelectQualificationTyp()          geaendert           -
//-                 - JS:EditQualiType()                zugefuegt           -
//-                 - JS:SaveQualiType()                zugefuegt           -
//-                                                                         -
//-              8.01.2015 - B. Fischer                                     -
//-                 - Umstellung auf MySql                                  -
//-                                                                         -
//-             28.10.2015 - B. Fischer                                     -
//-                 - PcaspMdQualiOut()                 geaendert           -
//---------------------------------------------------------------------------

define('AUTOSUGGEST', true);                                        // Autosuggest einbinden
define('XBTOOLTIP', true);                                          // XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
/*
PcaspMdQualiOut();
EditNewPcaspMdQualiType();
EditMdQualiType();
GetQualificationData();
SaveMdQualiType();
SavePcaspMdQuali();
SelectActiv();
SelectCountry();
SelectQualificationTyp();
*/

require_once ('lib/constant.php');                                  // Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');                                    // Lib Funktionen
require_once ('lib/functions.php');                                 // Lib Funktionen

$bSqlExecAUS = false;                                               // speichern der Datensaetze (Global)

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$nUID               = $_SESSION['UID'];                             // User ID
$aBerechtigung      = $_SESSION['Auth'];                            // Berechtigungsarray
$nMenuID            = $_GET['B'];                                   // MenuID
$nBerID             = -1;                                           // BerechtigungsID
$sName              = "PcaspMdQuali";                               // Name HTML Funktion
$sJSFileName        = "";                                           // JavaScript File
$sBodyJSFileName    = "wz_tooltip";                                 // JavaScript File
$sHelpFile          = "PcaspMdQuali";                               // Hilfedatei
$sOriginalFile      = basename(__FILE__);                           // Original Filename
$sMode              = $_GET['mode'];                                // Modus uebernehmen
$nDsnr              = $_GET['key'];                                 // Datensatznummer
$sTitle             = "PCASP Qualification Manager";                // Fenstertitel
$bBack              = true;                                         // Ruecksprung / close
$bExport            = false;                                        // Export -> csv File
$bDeb               = false;                                        // Debugschalter
$sMsg               = "";                                           // Fehlernachrichten
$nDefIdx            = 1;                                            // Default Index


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
    die("Not authorized to use!!");


//---
//- Userdaten festhalten
//---
$aUserData  = GetUserDetailsByUserId($_SESSION['UID']);             // Userdaten in Array ablegen
$sRoleID    = $_SESSION['Role'];                                    // Role ID merken

if ($sRoleID != CLIENT_MRQ)
    die("Not authorized to use!!");


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['q']) && $_GET['q'] != "" ? $nQualiTypId    = $_GET['q'] : $nQualiTypId = 0;
isset($_GET['a']) && $_GET['a'] != "" ? $sActive        = $_GET['a'] : $sActive     = "active";
$sDsnr == "" ? $sDsnr = 0 : "";

if ($sMode == "save")
{
    $sMsg = SavePcaspMdQuali($_POST, $nDsnr, $nQualiTypId);
    $nDsnr = 0;
}

if ($sMode == "sqt")
{
    SaveMdQualiType($nMenuID, $nDsnr, $sOriginalFile, $_POST);
}


//---
//- JavaScript
//---
$sJs =  "


            function ActFilter(obj)
            {
                var idx=obj.selectedIndex;
                var selected=obj.options[idx].value;
                var o = document.getElementById('reading');
                if (o)
                    o.innerHTML = 'reading data ...';

                self.location='". $sOriginalFile ."?B=". $nMenuID ."&q=". $nQualiTypId ."&m=". $_GET['m']."&a=' + selected;
            } // ActFilter()


            function perform(mode, key, nQualiTypId)
            {
                switch (mode)
                {
                    case 'cancel':
                        document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&q='+nQualiTypId+'&a=". $sActive ."';
                        document.data.submit();
                        break;

                    case 'new':
                    case 'newtype':
                        document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&key='+key+'&q='+nQualiTypId+'&a=". $sActive ."';
                        document.data.submit();
                        break;

                    case 'edit':
                    case 'save':
                        document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode='+mode+'&key='+key+'&q='+nQualiTypId+'&a=". $sActive ."';
                        document.data.submit();
                        break;
                } // switch
            } // perform()


            function EditQualiType(nMenuId, nQualiTypId, sOriginalFile)
            {
                document.data.action=sOriginalFile+'?B='+nMenuId+'&mode=cqt&key='+nQualiTypId+'';
                document.data.submit();
            } // EditQualiType()


            function SaveQualiType(nMenuId, nQualiTypId, sOriginalFile)
            {
                document.data.action=sOriginalFile+'?B='+nMenuId+'&mode=sqt&key='+nQualiTypId+'';
                document.data.submit();
            } // SaveQualiType()


        ";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nQualiTypId, "", "", "", "", 40, $aTmpArg);

switch ($sMode)
{
    case "newtype":
        EditNewPcaspMdQualiType();
        break;

    case "cqt":
        EditMdQualiType($nMenuID, $nDsnr, $sOriginalFile);
        break;

    default:
        SelectQualificationTyp($nMenuID, $nQualiTypId, $sOriginalFile, $sActive);
        break;
} // switch

if ($nQualiTypId > 0)
    PcaspMdQualiOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nQualiTypId, $sActive, $nDsnr);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);                                               // HTML Bodyende (lib)
HtmlFoot($sName);                                                   // HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name        :   PcaspMdQualiOut                                         -
//- Descript    :   Anzeigen Pcasp Masterdata Qualifications                -
//- Args        :   (array)  $sBerechtigung - Berechtigungen                -
//-                 (int)    $nBerID        - Berechtigungs ID              -
//-                 (int)    $nMenuID       - Menue ID                      -
//-                 (string) $sName         - Programm Name                 -
//-                 (array)  $sOriginalFile - Dieses php file               -
//-                 (string) $sMode         - Modus                         -
//-                 (int)    $nQualiTypId   - Qualification Typ ID          -
//-                 (string) $sActive       - Aktiv Kennzeichen             -
//-                 (int)    $nDsnr         - Datensatz Nr                  -
//- Ret-Values  :   keine (void)                                            -
//- created     :    4.03.2014 - B. Fischer                                 -
//- changes     :   13.03.2014 - B. Fischer                                 -
//-                     - new zugefuegt (anlegen neuer Quali)               -
//-                 28.10.2015 - B. Fischer                                 -
//-                     - Bugfix Aktiv Kennzeichen                          -
//---------------------------------------------------------------------------

function PcaspMdQualiOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nQualiTypId, $sActive, $nDsnr)
{
    $nZeile = 0;

    $sMode == "edit" ? $bReadOnly = false : $bReadOnly = true;      // Felder freigeben

    $aColumnheader  = array("Qualification", "activ");
    $aDbFields      = array("Bezeichnung",   "Aktiv");
    HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 2);

    if ($sMode == "new")                                            // Neuen Satz einfuegen
    {
        HtmlMakeInputField("Bezeichnung", "text", "width_650px", "", false);
        HtmlMakeInputField("Aktiv", "checkbox", "ohne_rahmen", "", false, "", "", "", 1, "style='text-align:center;'");
        HtmlLeerTd(1, "ohne_rahmen");
    }

    $aDbData = GetQualificationData($nQualiTypId, $sActive);
    //DebugArray($aDbData, "PcaspMdQuali - ". __FUNCTION__ ." - ". __LINE__ ." - aDbData", DEBUG_LOGFILE);

    foreach($aDbData as $nDbKey => $aDbEntry)
    {
        HtmlTrOpen();                                               // TR Oeffnen
        $nId = $aDbEntry['ID'];                                     // Bnr ID

        foreach ($aDbFields as $nKey => $sFn)
        {
            $sText      = "";                                       // Ausgabetext
            $sStyle2    = "";                                       // Style
            $sOption    = "";                                       // Option
            $nShowArt   = 0;                                        // 0 = Anzeige, 1 = Inputfield

            if ($nZeile % 2 == 0)
                $sStyleFirst = "'";
            else
                $sStyleFirst = "'background-color:Gainsboro;";

            $sText      = $aDbEntry[$sFn];
            $sStyle2    = "white-space:nowrap;";
            $sStyle     = "style=". $sStyleFirst . $sStyle2 ."'";

            switch ($sFn)
            {
                case "Aktiv":
                    if (($nDsnr == $nId) &&
                        ($bReadOnly == false))
                    {
                        $sChk = $sText == 1 ? "checked" : '';
                        echo "<TD ". $sStyle ." align='center'><input type='checkbox' ". $sStyle ." name='". $sFn ."' value='". $nId ."' ". $sChk ."></TD>\n";
                    }
                    else
                    {
                        if (($sText == '') || ($sText == 0))
                        {
                            echo "<TD ". $sStyle ." align=center><img src=\"images/nok.jpg\" border=0></TD>\n";
                        }
                        else
                        {
                            echo "<TD ". $sStyle ." align=center><img src=\"images/ok.jpg\" border=0></TD>\n";
                        }
                    }
                    break;

                default:
                    if (($nDsnr == $nId) &&
                        ($bReadOnly == false))
                    {
                        echo "<TD><input class='width_600px' type='text' ". $sStyle ." name='". $sFn ."' value='". $sText ."'></TD>\n";
                    }
                    else
                        echo "<TD class='width_600px' ". $sStyle .">". $sText ."</TD>\n";
                    break;
            } // switch $sFn
        } // foreach

        $sStyle = "style=". $sStyleFirst . "'";


//---
//- Buttons
//---
        if (($bReadOnly == true) &&
            ($aBerechtigung[$nBerID]['RW'] == 1) &&
            ($nDsnr == 0) &&
            ($sMode != "new"))
        {
            echo "<TD class='width_button_bordero' ". $sStyle .">\n";
            echo "<input class='button_border' ". $sStyle ." type='button' value='Edit' name='Edit' onclick=\"javascript:perform('edit', '". $nId ."', '". $nQualiTypId ."');\">\n";
            echo "</TD>\n";
        }
        else
        {
            if ($nDsnr == $nId)
            {
                echo "<TD class='width_button_bordero' ". $sStyle .">\n";
                echo "<input class='button_border' ". $sStyle ." type='button' value='Cancel' onclick=\"javascript:perform('cancel', '". $nId ."', '". $nQualiTypId ."');\">\n";
                echo "</TD>\n";
                echo "<TD class='width_button_bordero' ". $sStyle .">\n";
                echo "<input class='button_border' ". $sStyle ." type='button' value='Save'   onclick=\"javascript:perform('save',   '". $nId ."', '". $nQualiTypId ."');\">\n";
                echo "</TD>\n";
            }
            else
                echo "<TD class='width_button_bordero' colspan='2' ". $sStyle .">&nbsp;</TD>\n";
        }

        HtmlTrClose();                                              // TR Schliessen
        $nZeile++;
    } // foreach
} // PcaspMdQualiOut()


//---------------------------------------------------------------------------
//- Name        :   EditNewPcaspMdQualiType                                 -
//- Descript    :   Erfassung eines Pcasp Masterdata Qualifications Type    -
//- Args        :   (int)    $nQualiTypId   - Qualification Typ ID          -
//-                 (string) $sActive       - Aktiv Kennzeichen             -
//- Ret-Values  :   (array)  $aQuali        - Array mit Qualificaten Data   -
//- created     :    4.03.2014 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function EditNewPcaspMdQualiType()
{
    HTMLSpaceline("ohne_rahmen", 10, 1, 15);                        // Leerzeile ausgeben (Abstand)
    HtmlSubTableStart(3);
    HtmlEmptyTabColums(3, "ohne_rahmen");

    HtmlTrOpen();                                                   // TR oeffnen
    HtmlMakeLabel("Please insert new Qualification Type: ", "norm_text ohne_rahmen", "", 1);
    HtmlMakeInputField("NewQualificationType", "text", "width_400px", "", false, "", "", "", 1, "class='ohne_rahmen'");
    SelectCountry();
    HtmlTrClose();                                                  // TR Schliessen
    HtmlSubTableEnd();
} // EditNewPcaspMdQualiType()


//---------------------------------------------------------------------------
//- Name        :   EditMdQualiType                                         -
//- Descript    :   Qualifications  Type aendern                            -
//- Args        :   (int)    $nMenuID       - Menu ID                       -
//-                 (int)    $nDsnr         - Datensatz Nr                  -
//-                 (string) $sOriginalFile - Dieses php File               -
//- Ret-Values  :   keine (void)                                            -
//- created     :   01.10.2014 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function EditMdQualiType($nMenuID, $nDsnr, $sOriginalFile)
{
    $sQualiTypText = "";
    $sSql = "   SELECT  TypBezeichnung  FROM PcaspMdTypen WHERE ID = ". $nDsnr .";";
    //ProtocN("PcaspMdQuali: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aDummy = $db->GetSqlValue($sSql, $sQualiTypText);
    unset($db);
    //ProtocN("PcaspMdQuali: sQualiTypText", $sQualiTypText, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    HtmlSubTableStart(3);
    HtmlTrOpen();                                                   // TR oeffnen
    HtmlMakeInputField("QualificationTypeId", "hidden", "", $nDsnr, true, "", "", "", 1);
    HtmlMakeInputField("QualificationTypeText", "text", "width_400px", $sQualiTypText, false, "", "", "", 2, "class='ohne_rahmen'");
    HtmlMakeInputField("QualificationTypeSave", "button", "button_border", "save", true, "", "", "onclick=\"javascript:SaveQualiType('". $nMenuID ."', '". $nDsnr ."', '". $sOriginalFile ."');\"", 1, "width='20%' class='ohne_rahmen'");
    HtmlTrClose();                                                  // TR Schliessen
    HtmlSubTableEnd();
} // EditMdQualiType()


//---------------------------------------------------------------------------
//- Name        :   GetQualificationData                                    -
//- Descript    :   Pcasp Masterdata Qualifications aus DB lesen            -
//- Args        :   (int)    $nQualiTypId   - Qualification Typ ID          -
//-                 (string) $sActive       - Aktiv Kennzeichen             -
//- Ret-Values  :   (array)  $aQuali        - Array mit Qualificaten Data   -
//- created     :    4.03.2014 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function GetQualificationData($nQualiTypId, $sActive)
{
    switch ($sActive)
    {
        case 'active':
            $sWhereAdd .= "AND pmq.Aktiv = 1 ";
            break;

        case 'non active':
            $sWhereAdd .= "AND pmq.Aktiv = 0 ";
            break;

        case 'all':
            break;
    } // switch $sActive

    $sSql = "   SELECT      pmq.*
                FROM        PcaspMdQuali    AS  pmq
                WHERE       TypID = ". $nQualiTypId ."
                            ". $sWhereAdd ."
            ;";
    //ProtocN("PcaspMdQuali: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aQuali = $db->GetDBAssoc($sSql);
    unset($db);

    return $aQuali;
} // GetQualificationData()


//---------------------------------------------------------------------------
//- Name        :   SaveMdQualiType                                         -
//- Descript    :   Speichern Qualifications Typ                            -
//- Args        :   (int)    $nMenuID       - Menu ID                       -
//-                 (int)    $nDsnr         - Datensatz ID                  -
//-                 (string) $sOriginalFile - Dieses php File               -
//-                 (array)  $aPostData     - POST Daten                    -
//- Ret-Values  :   (string) $sMsg          - Fehlertext                    -
//- created     :   01.10.2014 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function SaveMdQualiType($nMenuID, $nDsnr, $sOriginalFile, $aPostData)
{
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
    $sMsg = "";                                                     // Fehler Message

    if ($bSqlExecAUS == true)                                       // Speichern aktiviert ?
    {
        printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
        DebugArray($aPostData);                                     // Debugausgabe des Arrays
    }

    $sQualificationTypeText = SecureInput($aPostData['QualificationTypeText']); // Typ Bezeichnung  einlesen
    $nQualificationTypeId   = SecureInput($aPostData['QualificationTypeId']);   // Typ ID einlesen

    $sSql = "   UPDATE  PcaspMdTypen
                SET     TypBezeichnung  = '". $sQualificationTypeText ."'
                WHERE   ID  = ". $nQualificationTypeId ."
            ;";

    if ($bSqlExecAUS == false)                                  // Speichern aktiviert ?
    {
        $db         = new db();
        $aDbResult  = $db->execute($sSql);
        unset($db);

        if ($aDbResult == false)
        {
            ProtocN("PcaspMdQuali: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
            $sMsg .= "SaveMdQualiType: Problems occurred when saving <br>";
        }
    }
    else
        ProtocN("PcaspMdQuali: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    return $sMsg;
} // SaveMdQualiType()


//---------------------------------------------------------------------------
//- Name        :   SavePcaspMdQuali                                        -
//- Descript    :   Speichern der Pcasp Masterdata Qualifications           -
//- Args        :   (array)  $aPostData     - POST Daten                    -
//-                 (int)    $nDsnr         - Datensatz ID                  -
//-                 (int)    $nQualiTypId   - Qualification Typ ID          -
//- Ret-Values  :   (string) $sMsg          - Fehlertext                    -
//- created     :    4.03.2014 - B. Fischer                                 -
//- changes     :   13.03.2014 - B. Fischer                                 -
//-                     - Einfuegen neuer Eintraege zugefuegt               -
//-                     - Verteilen neuer Eintraege auf die PCASP           -
//---------------------------------------------------------------------------

function SavePcaspMdQuali($aPostData, $nDsnr, $nQualiTypId)
{
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
    $sMsg = "";                                                     // Fehler Message

    if ($bSqlExecAUS == true)                                       // Speichern aktiviert ?
    {
        printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
        DebugArray($aPostData);                                     // Debugausgabe des Arrays
    }

    if (SecureInput($aPostData['NewQualificationType'] != ""))      // Neuer Qualifikation Typ
    {
        $sNewQualificationType  = SecureInput($aPostData['NewQualificationType']);  // New Quali Typ einlesen
        $sNewCountryID          = SecureInput($aPostData['CountryID']);             // New Country ID einlesen

        $sSqlQType = "  INSERT INTO PcaspMdTypen
                                    (
                                        CountryID
                                        , TypBezeichnung
                                        , Aktiv
                                    )
                                VALUES
                                    (
                                        '". $sNewCountryID ."'
                                        , '". $sNewQualificationType ."'
                                        , 1
                                    )
                    ;";
        //ProtocN("PcaspMdQuali: sSqlQType", $sSqlQType, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false)                                  // Speichern aktiviert ?
        {
            $db         = new db();
            $aDbResult  = $db->execute($sSqlQType);
            unset($db);

            if ($aDbResult == false)
            {
                ProtocN("PcaspMdQuali: Problems occurred when saving", $sSqlQType, false, __FUNCTION__, __LINE__, "Err.log");
                $sMsg .= "SavePcaspMdQuali: Problems occurred when saving <br>";
            }
        }
        else
            ProtocN("PcaspMdQuali: sSqlQType", $sSqlQType, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    }
    else
    {
        $nDsnr > 0 ? $bUpdate = true : $bUpdate = false;

        $sBezeichnung = SecureInput($aPostData['Bezeichnung']);     // Bezeichnung einlesen

        if ($bUpdate == false)
        {
            $nAktiv = 1;                                            // Neuanlage wird immer aktiv
        }
        else
            isset($aPostData['Aktiv']) && $aPostData['Aktiv'] != "" ? $nAktiv = 1 : $nAktiv = 0;    // Aktiv ?

        if ($bSqlExecAUS == true)                                   // Speichern aktiviert ?
        {
            ProtocN("PcaspMdQuali: nDsnr", $nDsnr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            ProtocN("PcaspMdQuali: nAktiv", $nAktiv, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            ProtocN("PcaspMdQuali: bUpdate", $bUpdate, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }


        if ($bUpdate == true)                                       // Update
        {
            $sSql = "   UPDATE  PcaspMdQuali
                            SET       Bezeichnung   = '". $sBezeichnung ."'
                                    , Aktiv         = ". $nAktiv ."
                            WHERE   ID  = ". $nDsnr ."
                                    AND TypID = ". $nQualiTypId ."
                    ;";
        }
        else                                                        // Insert
        {
            $sSql = "   INSERT INTO PcaspMdQuali
                                        (
                                            TypID
                                            , Bezeichnung
                                            , Aktiv
                                        )
                                    VALUES
                                        (
                                            '". $nQualiTypId ."'
                                            , '". $sBezeichnung ."'
                                            , ". $nAktiv ."
                                        )
                        ;";
        }
        //ProtocN("PcaspMdQuali: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $db = new db();

        if ($bSqlExecAUS == false)                                  // Speichern aktiviert ?
        {
            $aDbResult  = $db->execute($sSql);

            if ($aDbResult == false)
            {
                ProtocN("PcaspMdQuali: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
                $sMsg .= "SavePcaspMdQuali: Problems occurred when saving <br>";
            }
        }
        else
            ProtocN("PcaspMdQuali: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bUpdate == false)                                      // Insert ?
            $nNewQualiId = $db->insert_id();                        // neue ID uebernehmen

        unset($db);

    }

    return $sMsg;                                                   // zurueck mit Fehlerhinweis
} // SavePcaspMdQuali()


//---------------------------------------------------------------------------
//- Name        :   SelectActiv                                             -
//- Descript    :   Filter (dropdown) fuer Selektion Aktiv/Non Aktiv        -
//- Args        :   (string) $sActiv        - Aktiv Kennzeichen             -
//-                 (string) $sOriginalFile - Dieser php Filename           -
//-                 (int)    $sMenuID       - Menu ID (Berechtigung)        -
//- Ret-Values  :   keine (void)                                            -
//- created     :    4.03.2014 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function SelectActiv($sActiv, $sOriginalFile, $nMenuID)
{
    $aActiv = array("active", "non active", "all");
    echo "&nbsp;&nbsp;View: <SELECT name='active' id='active' onChange=\"javascript:ActFilter(this);\">\n";

    foreach ($aActiv AS $nKey => $sEntry)
    {
        $sEntry == $sActiv ? $sFilter = "selected" : $sFilter = "";
        echo "<OPTION value='". $sEntry ."' ". $sFilter ."> ". $sEntry ." </OPTION>\n";
    } // foreach

    echo "</SELECT>";
} // SelectActiv()


//---------------------------------------------------------------------------
//- Name        :   SelectCountry                                           -
//- Descript    :   Country fuer New Qualification selektieren              -
//- Args        :   keine (void)                                            -
//-                 keine (void)                                            -
//- Ret-Values  :   keine (void)                                            -
//- created     :   24.09.2014 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function SelectCountry()
{
    $aNewArray = array();

    $sSqlCountries  =   "   SELECT      lc.ID               AS  CountryID
                                        , lc.country        AS  CountryName
                            FROM        lov_countries       AS  lc
                            WHERE       lc.active = 1
                                        AND lc.OwnFlagstateRegulations = 1
                            ORDER BY    lc.country
                        ;";
    //ProtocN("PcaspMdQuali: sSqlCountries", $sSqlCountries, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db         = new db();
    $aCountry   = $db->GetDBAssoc($sSqlCountries);
    unset($db);
    //DebugArray($aCountry, "PcaspMdQuali - SelectCountry - aCountry"); // Debug

    $sSqlMdTypen    =   "   SELECT      CountryID
                            FROM        PcaspMdTypen
                            WHERE       CountryID != 0
                        ;";
    //ProtocN("PcaspMdQuali: sSqlMdTypen", $sSqlMdTypen, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db         = new db();
    $aMdTypen   = $db->GetDBAssoc($sSqlMdTypen);
    unset($db);
    //DebugArray($aMdTypen, "PcaspMdQuali - SelectCountry - aMdTypen"); // Debug

    foreach ($aCountry AS $nKey => $aCountryEntry)
    {
        //ProtocN("PcaspMdQuali: Suche nach", $aCountryEntry['CountryID'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if (in_assoc_array($aCountryEntry['CountryID'], $aMdTypen, "CountryID") == false)
            $aNewArray[] = $aCountryEntry;
    } // foreach

    //DebugArray($aNewArray, "PcaspMdQuali - SelectCountry - aNewArray");   // Debug

    echo "<TD class='ohne_rahmen'> View: <SELECT name='CountryID' id='CountryID'>\n"; // onChange=\"javascript:ActFilter(this);\">\n";

    foreach ($aNewArray AS $nKey => $aNewArrayEntry)
    {
        echo "<OPTION value='". $aNewArrayEntry['CountryID'] ."'> ". $aNewArrayEntry['CountryName'] ." </OPTION>\n";
    } // foreach

    echo "</SELECT></TD>";
} // SelectCountry()


//---------------------------------------------------------------------------
//- Name        :   SelectQualificationTyp                                  -
//- Descript    :   HTML Selectionsbox (DropDown) PCASP Qualification       -
//- Args        :   (int)    $nMenuID       - Menue ID                      -
//-                 (int)    $nQualiTypId   - Qualification Typ ID          -
//-                 (string) $sOriginalFile - Dieser Filename hier          -
//-                 (string) $sActive       - Aktiv Kennzeichen             -
//- Ret-Values  :   keine (void)                                            -
//- created     :    4.03.2014 - B. Fischer                                 -
//- changes     :   10.01.2014 - B. Fischer                                 -
//-                     - Aendern des Qualification Typ eingebunden         -
//---------------------------------------------------------------------------

function SelectQualificationTyp($nMenuID, $nQualiTypId, $sOriginalFile, $sActive)
{
    $bSelected = false;
    $sImg = "";

    HTMLSpaceline("ohne_rahmen", 1, 1, 15);                         // Leerzeile ausgeben (Abstand)
    HtmlSubTableStart(4);

    $sSql   =   "   SELECT      pmt.*
                    FROM        PcaspMdTypen    AS  pmt
                    WHERE       Aktiv = 1
                ;";
    //ProtocN("PcaspMdQuali: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db      = new db();
    $aDbData = $db->GetDBAssoc($sSql);
    unset($db);
    //DebugArray($aDbData, "PcaspMdQuali - SelectQualificationTyp - aDbData");  // Debug Ausgabe

    HtmlTrOpen();                                                   // TR oeffnen
    echo "<TD class='norm_text ohne_rahmen'> Qualification Type:\n";
    echo "<SELECT name='Qualityp' id='Qualityp' onChange=\"self.location='". $sOriginalFile ."?B=". $nMenuID ."&amp;q=' + this.options[this.selectedIndex].value; return true;\">\n";
    echo "<OPTION value=''>&nbsp;</OPTION>\n";

    foreach ($aDbData AS $aData)
    {
        if ($nQualiTypId == $aData['ID'])
        {
            $sSelect = " selected";
            $bSelected = true;
        }
        else
            $sSelect = "";

        echo "<OPTION value='". $aData['ID'] ."' ". $sSelect ."> ". htmlentities($aData['TypBezeichnung']) ."</OPTION>\n";
    } // foreach

    echo "</SELECT>\n";

    if ($bSelected == true)
        SelectActiv($sActive, $sOriginalFile, $nMenuID);

    echo "</TD>\n";


//---
//- Flagge anzeigen
//---
    $nCountryId = 0;
    $sSql = "   SELECT  c.CountryID
                FROM    PcaspMdTypen    AS c
                WHERE   c.ID = ". $nQualiTypId ."
            ;";
    //ProtocN("PcaspMdQuali: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aDummy = $db->GetSqlValue($sSql, $nCountryId);
    unset($db);

    $sFlagFile = GetFlagByID($nCountryId);
    $sImg = "<img src='images/flags/tiny/". $sFlagFile ."' title='". $sFlagFile ."' alt='". $sFlagFile ."' border=0>";

    if ($sImg != "")
        HtmlMakeLabel($sImg, "norm_text ohne_rahmen", "", 1);
    else
        HtmlLeerTd(1, "ohne_rahmen");

    if ($nQualiTypId > 0)
        HtmlMakeInputField("EditType", "button", "button_border", "edit", true, "", "", "onclick=\"javascript:EditQualiType('". $nMenuID ."', '". $nQualiTypId ."', '". $sOriginalFile ."');\"", 1, "width='20%' class='ohne_rahmen'");
    else
        HtmlLeerTd(1, "ohne_rahmen");

    HtmlTrClose();                                                  // TR schliessen
    HtmlSubTableEnd();
} // SelectQualificationTyp()


?>
