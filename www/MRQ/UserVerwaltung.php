<?php

//---------------------------------------------------------------------------
//- Name    :   UserVerwaltung.php                                          -
//- Descript:   Aufbau der HTML Page User (Verwaltung)                      -
//- created :   16.11.2011 - B. Fischer                                     -
//- change  :   15.01.2013 - A.Bruckardt                                    -
//-                 Auch Sub-Admins sind hier zugelassen                    -
//-                 duerfen aber nur User fuer ihre company bearbeiten      -
//-              5.09.2013 - B. Fischer                                     -
//-                 - SelectManageAccount()         zugefuegt               -
//-                 - DisplayRows()                 geaendert               -
//-                 - SaveMe()                      geaendert               -
//-              8.10.2013 - B. Fischer                                     -
//-                 - Sub-Admin Bearbeitung auskommentiert                  -
//-             10.10.2013 - B. Fischer                                     -
//-                 - Group edit_intern fuer UserVerwaltung zugelassen      -
//-                     edit_intern bekommt aber Admins nicht zu sehen      -
//-             21.10.2013 - B. Fischer                                     -
//-                 - DisplayRows()                 geaendert               -
//-             27.11.2013 - B. Fischer                                     -
//-                 - SelectManageAccount()         geaendert               -
//-                 - MyRoleId2Text()               zugefuegt               -
//-             21.01.2014 - B. Fischer                                     -
//-                 - SaveMe()                      geaendert               -
//-             27.01.2014 - B. Fischer                                     -
//-                 - $_SESSION['CsrfToken']    eingebunden                 -
//-                 - SaveMe()                      geaendert               -
//-             12.03.2014 - B. Fischer                                     -
//-                 - $sViewPw zugefuegt (Filter fuer PW Anzeige)           -
//-                 - PwChange (Datum) in Tabelle eingebunden               -
//-                 - DisplayRows()                 geaendert               -
//-                 - OwnFilter()                   geaendert               -
//-                 - SaveMe()                      geaendert               -
//-             15.05.2014 - B. Fischer                                     -
//-                 - SysStartButton zugefuegt                              -
//-                 - DisplayRows()                 geaendert               -
//-                 - SaveMe()                      geaendert               -
//-             16.10.2014 - B. Fischer                                     -
//-                 - SaveMe()                      geaendert               -
//-                                                                         -
//-              5.01.2015 - B. Fischer                                     -
//-                 - Umstellung auf MySql                                  -
//-                                                                         -
//-             29.07.2015 - B. Fischer                                     -
//-                 - $nCompanyId zugefuegt                                 -
//-                 - OwnFilter()                   geaendert               -
//-              1.03.2018 - B. Fischer                                     -
//-                 - Last Logindate (logindatetime) aus DB lesen           -
//-                 - DisplayRows()                         geaendert       -
//-                 - CheckLastLogin()                      zugefuegt       -
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
DisplayRows();
CheckLastLogin();
CheckUserExist();
MyRoleId2Text();
OwnFilter();
SelectGroup();
SelectManageAccount();
SetDefaultAccess4Group();
SaveMe();
*/


require_once('lib/constant.php');                                   // Datenbankverbindung aufbauen
require_once('lib/wuerth.php');                                     // Lib Funktionen
require_once('lib/functions.php');                                  // Locale Lib Funktion
require_once('lib/cl_createPW.php');


$bSqlExecAUS = false;                                               // speichern der Datensaetze (Global)


//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$nUID           = $_SESSION['UID'];                                 // User ID
$aBerechtigung  = $_SESSION['Auth'];                                // Berechtigungsarray
$nMenuID        = $_GET['B'];                                       // MenuID
$nBerID         = -1;                                               // BerechtigungsID
$sName          = "Usermanagement";                                 // Name HTML Funktion
$sHelpFile      = "";                                               // Hilfedatei
$sOriginalFile  = basename(__FILE__);                               // Original Filename
$sMode          = $_GET['mode'];                                    // Modus uebernehmen
$sKey           = $_GET['key'];                                     // Datensatznummer
$sLogTable      = "User Management";                                // Logfile Tabelle
$sTitle         = "Usermanagement";                                 // Fenstertitel
$sJSFileName    = "UserVerwaltung";                                 // JavaScript File
$sMsg           = "";                                               // Feld fuer Messages
$sDbOrder       = "";                                               // DB Order (Sort)
$nFilter        = 0;                                                // Filterwert
$nSeite         = 0;                                                // Seitenzahl
$nClientId      = '';                                               // Client-ID (fuer SubAdmins)


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
    die("Not authorized to use!!");

if ($_SESSION['CsrfToken'] == '')
    $_SESSION['CsrfToken'] = md5(uniqid(random_int(0, mt_getrandmax()), true));

$aUserData      = GetUserDetailsByUserId($nUID);                    // ein Client darf hier nur seine eigenen User sehen

$bAdmin = strtoupper($aUserData[1]['position']) == "ADMIN";
$bIntern = strtoupper($aUserData[1]['position']) == "EDIT_INTERN";
$bExtern = strtoupper($aUserData[1]['position']) == "EDIT_EXTERN";

if (!$bAdmin && !$bIntern)
{
    if ($aUserData[1]['SubAdmin'] != 1)                             // nur Admins und Sub-Admins duerfen dies hier benutzen
        header("Location:Menu.php");

    if (isset($aUserData[1]['fk_company']) && $aUserData[1]['fk_company'] != '')
        $nClientId = $aUserData[1]['fk_company'];
    else
        $nClientId = 0;                                             // das ist MRQ!
}


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['a'])       && $_GET['a']       != "" ? $sActiv     = $_GET['a']        : $sActiv       = "active";
isset($_GET['p'])       && $_GET['p']       != "" ? $sViewPw    = $_GET['p']        : $sViewPw      = "without password";
isset($_GET['cid'])     && $_GET['cid']     != "" ? $nCompanyId = $_GET['cid']      : $nCompanyId   = 0;
isset($_GET['orderby']) && $_GET['orderby'] != "" ? $sDbOrder   = $_GET['orderby']  : $sDbOrder     = "u.LoginName";

if ($sMode == "insert")
    $sViewPw = "with password";

if ($sViewPw == "without password")
{
    $aColumnheader  = ["Login", "Name", "Group", "Company", "Company's<br>Role", "Manage<br>Account", "eMail", "Phone", "PW Change", "Export<br>Button", "Adm Help<br>Button", "System Start<br>Button", "active", "Last Login"];
    $aDbFields      = ["LoginName", "UserName", "position", "company", "role", "ManageAccount", "eMail", "Phone", "PwChange", "ExportButton", "AdmHelpButton", "SysStartButton", "Status", "LastLogin"];
}
else
{
    $aColumnheader  = ["Login", "Password", "Name", "Group", "Company", "Company's<br>Role", "Manage<br>Account", "eMail", "Phone", "PW Change", "Export<br>Button", "Adm Help<br>Button", "System Start<br>Button", "active", "Last Login"];
    $aDbFields      = ["LoginName", "password", "UserName", "position", "company", "role", "ManageAccount", "eMail", "Phone", "PwChange", "ExportButton", "AdmHelpButton", "SysStartButton", "Status", "LastLogin"];
}


$bEditMode = $sMode == 'edit' || $sMode == 'insert';

if ($sMode == "save")
{                                                                   // Save Modus
    if ($aBerechtigung[$nBerID]['RW'] == 1)                         // Berechtigung noch vorhanden ?
    {
        $nInsId = 0;
        $sMsg = SaveMe($_POST, $sKey, $nInsId, $sLogTable, $bAdmin, $nClientId, $nUID, $sViewPw);       // Aenderungen speichern
        if ($nInsId > 0)                                            // Neuer User verweigt auf Accesverwaltung
            header("Location:MenuAuthManagement.php?B=". $nMenuID ."&u=". $nInsId ."&n=1");
    }
}


//---
//- JavaScript
//---
$sJs =  "

            function SubmitEdit(mode, key)
            {
                document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&m=". $_GET['m'] ."&a=". $sActiv ."&p=". $sViewPw ."&cid=". $nCompanyId ."&mode='+mode+'&key='+key;
                document.data.submit();
            } // SubmitMe


            function SubmitMe(mode, key)
            {
                document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&m=". $_GET['m'] ."&a=". $sActiv ."&p=". $sViewPw ."&cid=". $nCompanyId ."&mode='+mode+'&key='+key;
                document.data.submit();
            } // SubmitMe


            function UserMsg(key)
            {
                document.data.action='UserMsg.php?B=". $nMenuID ."&u='+key;
                document.data.submit();
            } // UserMsg()


            function MenuAuthManagement(key)
            {
                document.data.action='MenuAuthManagement.php?B=". $nMenuID ."&m=". $_GET['m'] ."&a=". $sActiv ."&u='+key+'&Seite=". $nSeite ."';
                document.data.submit();
            } // MenuAuthManagement()

        ";



$sWhereAdd = match ($sActiv) {
    "all" => "",
    "active" => " WHERE Status = 1",
    "non active" => " WHERE Status = 0",
    default => " WHERE Status = 1",
}; // switch

if ((string)$nClientId != '')
{
    if ($sWhereAdd != "")
        $sWhereAdd .= " AND ";
    else
        $sWhereAdd = " WHERE ";

    if ($nClientId == '0')                                          // MRQ
        $sWhereAdd .= "(fk_company IS NULL OR fk_company = 0)";
    else
        $sWhereAdd .= "fk_company = $nClientId";
}


if ($bIntern || $bExtern)
{
    if ($sWhereAdd != "")
        $sWhereAdd .= " AND position != 'admin'";
    else
        $sWhereAdd = " WHERE position != 'admin'";
}

if ($nCompanyId > 0)
{
    $sWhereAdd != "" ? $sWhereAdd .= " AND " : $sWhereAdd = " WHERE ";
    $sWhereAdd .= " fk_company = ". $nCompanyId ."";
}


//---
//- Daten aus DB lesen
//---
$sSql = "   SELECT      u.*
                        , lc.name       AS  company
                        , lc.role       AS  role
                        , DATE_FORMAT(u.PwChange, '%d.%m.%Y')   AS PwChange
                        , DATE_FORMAT((SELECT logindatetime FROM user_logins AS l WHERE l.name = u.LoginName AND l.password = u.password ORDER BY logindatetime DESC LIMIT 1), '%d.%m.%Y')  AS LastLogin
                        , DATE_FORMAT((SELECT logindatetime FROM user_logins AS l WHERE l.name = u.LoginName AND l.password = u.password ORDER BY logindatetime DESC LIMIT 1), '%Y%m%d') AS SortLastLogin

            FROM        lov_user        AS  u
            LEFT JOIN   lov_clients     AS  lc  ON lc.ID = u.fk_company

            ". $sWhereAdd ."
            ORDER BY    ". $sDbOrder ."
        ;";
//ProtocN("UserVerwaltung: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

$db         = new db();
$aDbData    = $db->GetDBAssoc($sSql);
unset($db);


//---
//- HTML Header Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);        // HTML Header erzeugen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, '', '', '', '', '', $sJSFileName);  // HTML Body mit Buttons erzeugen (lib)
OwnFilter($sActiv, $sViewPw, $nCompanyId, $sOriginalFile, $nMenuID);
HtmlTabHeader($sName, $aColumnheader, $aDbFields, $nFilter, "", 3, "", "", false);  // Tabelle mit Ueberschrift erzeugen (lib)


if ($sMode == "insert")                                             // Neuen Satz einfuegen
{
    $pw = new cl_createPW();
    $newPass = $pw->GetRandomPassword(12);
    unset($pw);

    echo "<TD> <input type='text' name='UserLoginNew'  id='UserLoginNew'   value=''> </TD>\n";
    echo "<TD> <input type='text' name='password' id='password'  value='". $newPass ."'> </TD>\n";
    echo "<TD> <input type='text' name='UserNameNew'  id='UserNameNew'   value=''> </TD>\n";

    SelectGroup('', $bAdmin, $nClientId);

    if ((string)$nClientId == '')
    {
        SelectCompany('');
        echo "<TD id='role'>&nbsp;</TD>\n";
    }
    else
    {
        echo "<TD id='role'>". $aUserData[1]['company'] ."</TD>\n";
        echo "<TD id='role'>". RoleId2Text($aUserData[1]['role']) ."</TD>\n";
    }

    echo "<TD> &nbsp;\n";
    HtmlMakeInputField("ManAcc", "hidden", "", "", true, "", "", "", 1);
    echo "</TD>\n";
    echo "<TD> <input type='text' name='eMail'    id='eMail'            value=''> </TD>\n";
    echo "<TD> <input type='text' name='Phone'    id='Phone'            value=''> </TD>\n";

    echo "<TD> &nbsp;\n";
    echo "<TD align=center><input type='checkbox' name='ExportButton'   value='0'></TD>\n";
    echo "<TD align=center><input type='checkbox' name='AdmHelpButton'  value='0'></TD>\n";
    echo "<TD align=center><input type='checkbox' name='SysStartButton' value='0'></TD>\n";
    echo "<TD align=center><input type='checkbox' name='Status'         value='1' checked></TD>\n";

    echo "<TD class='width_button_bordero'>\n";
    echo "<input class='button_border' type='button' value='save' name='save' onclick=\"javascript:perform('save', 0);\">\n";
    echo "</TD>\n";

    echo "<TD class='width_button_bordero'>\n";
    echo "<input class='button_border' type='button' value='cancel' name='cancel' onclick=\"javascript:perform('cancel', 0);\">\n";
    echo "</TD>\n";

    echo "<TD>&nbsp;</TD>\n";
}


//---
//- Menu Eigener Daten-/Tabellenbereich
//---
DisplayRows($aDbData, $aDbFields, $aBerechtigung, $nBerID, $nMenuID, $sKey, $bEditMode, $sOriginalFile, $nClientId, $sViewPw, $sActiv, $nCompanyId);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlTabHeaderFoot();                            // HTML TabHeader Ende (lib)
HtmlBodyFoot($sName);                           // HTML Bodyende (lib)
HtmlFoot($sName);                               // HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---

//---------------------------------------------------------------------------
//- Name        :   DisplayRows                                             -
//- Descript    :   Tabelle mit Inputfelder fuer User Verwaltung            -
//-                 HTML Dialog erzeugen                                    -
//- Args        :   (array)  $aDbData       - Datenbank Daten               -
//-                 (array)  $aDbFields     - Datenbank Feld-/Tabnamen      -
//-                 (array)  $sBerechtigung - Berechtigungen                -
//-                 (int)    $nBerID        - Berechtigungs ID              -
//-                 (int)    $nMenuID       - Menue ID                      -
//-                 (int)    $nDsnr         - Datensatznummer               -
//-                 (bool)   $bEditMode     - Editiertmodus                 -
//-                 (string) $sOriginalFile - dieser Filename hier          -
//-                 (int)    $nClientId     - Client ID falls nicht leer    -
//-                 (string) $sViewPw       - Anzeige PW (Filter)           -
//-                 (string) $sActiv        - Aktiv Kennz.                  -
//-                 (int)    $nCompanyId    - Company ID                    -
//- Ret-Values  :   keine (void)                                            -
//- created     :    3.08.2010 - B. Fischer                                 -
//- change      :    4.08.2010 - B. Fischer                                 -
//-                     - Berechtigung integriert                           -
//-                 12.08.2010 - B. Fischer                                 -
//-                     - SelectPortByID()  eingebunden                     -
//-                  6.09.2010 - B. Fischer                                 -
//-                     - UserAuthManagement direkt ueber Namen aufrufen    -
//-                  5.01.2012 - B. Fischer                                 -
//-                     - Gruppe Admin hat immer Edit Rechte                -
//-                  6.03.2012 - B. Fischer                                 -
//-                     - Export Button Checkbox zugefuegt                  -
//-                  5.09.2013 - B. Fischer                                 -
//-                     - SelectManageAccount() eingebunden                 -
//-                 21.10.2013 - B. Fischer                                 -
//-                     - SelectManageAccount() auch fuer edit_intern offen -
//-                 12.03.2014 - B. Fischer                                 -
//-                     - $sViewPw zugefuegt                                -
//-                     - case "PwChange" zugefuegt                         -
//-                 15.05.2014 - B. Fischer                                 -
//-                     - SysStartButton zugefuegt                          -
//-                 29.07.2015 - B. Fischer                                 -
//-                     - $sActiv + $nCompanyId zugefuegt                   -
//-                  1.03.2018 - B. Fischer                                 -
//-                     - case "LastLogin" zugefuegt                        -
//-                     - CheckLastLogin() eingebunden                      -
//---------------------------------------------------------------------------

function DisplayRows($aDbData, $aDbFields, $aBerechtigung, $nBerID, $nMenuID, $nDsnr, $bEditMode, $sOriginalFile, $nClientId, $sViewPw, $sActiv, $nCompanyId)
{
    $nZeile = 0;
    $nSeite = 0;

    $bAdmin  = strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "ADMIN";
    $bIntern = strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "EDIT_INTERN";

    foreach($aDbData as $nDbKey => $aDbEntry)
    {
        HtmlTrOpen();                                               // TR oeffnen
        $nId = $aDbEntry['User_ID'];                                // DB ID

        foreach ($aDbFields as $nKey => $sFn)
        {
            $sType      = "text";                                   // default Textfeld
            $sText      = "";                                       // Ausgabetext
            $sStyle2    = "";                                       // Style
            $sStyle3    = "";                                       // Style
            $sOption    = "";                                       // Option
            $sChk       = '';
            $nShowArt   = $bEditMode ? 1 : 0;

            $sStyleFirst = ($nZeile % 2 == 0) ? "" : "background-color:Gainsboro;";

            $sText = $aDbEntry[$sFn];

            switch ($sFn)                                           // Auswerten den Feldnamens
            {
                case "company":                                     // darf nur ein Admin �ndern
                    $nShowArt = (($bAdmin == true) || ($bIntern == true)) ? $nShowArt : 0;
                    break;

                case 'SubAdmin':                                    // darf nur ein Admin �ndern
                    $nShowArt = (($bAdmin == true) || ($bIntern == true)) ? $nShowArt : 0;
                    // fall thru
                case "Status":
                case "ExportButton":
                case "AdmHelpButton":
                case "SysStartButton":
                    $sStyle2    = "text-align:center;padding-right:5pt";
                    break;

                case "ManageAccount":
                    $nShowArt = (($bAdmin == true) || ($bIntern == true)) ? $nShowArt : 0;
                    $sText = $sText == "" ? "&nbsp;" : MyRoleId2Text($sText, false);
                    break;

                case "PwChange":
                    $sOption = " readonly='readonly' ";
                    break;

                case "role":
                    $sText = RoleId2Text($sText);
                    break;

                case "LastLogin":
                    $nLastLoginColor = CheckLastLogin($aDbEntry['SortLastLogin']);
                    $sStyle3 = $nLastLoginColor != "" ? "background-color:".$nLastLoginColor : "";
                    break;

                default:
                    $sStyle2    = "white-space:nowrap;";
                    break;
            } // switch

            $sStyle = "style='". $sStyleFirst . $sStyle2 . $sStyle3 ."'";

            if ($nShowArt == 0 || $nDsnr != $nId)
            {
                switch ($sFn)
                {
                    case "SubAdmin":
                    case "Status":
                    case "ExportButton":
                    case "AdmHelpButton":
                    case "SysStartButton":
                        $sText = ($sText == "1") ? "<img src='images/ok.jpg' border=0>" : "<img src='images/nok.jpg' border=0>";
                        break;
                } // switch $sFn

                if (($sFn == "password") && ($aBerechtigung[$nBerID]['RW'] != 1))
                    echo "<TD ". $sStyle .">&nbsp;</TD>\n";
                else
                    echo "<TD ". $sStyle .">". $sText ."</TD>\n";

            }
            else                                                    // edit mode
            {
                switch ($sFn)
                {
                    case 'SubAdmin':
                    case "Status":
                    case "ExportButton":
                    case "AdmHelpButton":
                    case "SysStartButton":
                        $sChk = $sText == 1 ? "checked" : '';
                        echo "<TD ". $sStyle ." align='center'><input type='checkbox' ". $sStyle ." name='". $sFn ."' value='". $nId ."' ". $sChk."></TD>\n";
                        break;

                    case "position":
                        SelectGroup($sText, $bAdmin, $nClientId);
                        break;

                    case "company":
                        SelectCompany($aDbEntry['fk_company']);
                        break;

                    case "ManageAccount":
                        if ($aDbEntry['role'] == "")
                        {
                            SelectManageAccount($aDbEntry['ManageAccount']);
                        }
                        else
                        {
                            echo "<TD ". $sStyle ." id='". $sFn ."'>". $sText ."\n";
                            HtmlMakeInputField("ManAcc", "hidden", "", "", true);
                            echo "</TD>\n";
                        }
                        break;

                    case 'role':
                        echo "<TD ". $sStyle ." id='". $sFn ."'>". $sText ."</TD>\n";
                        break;

                    default:
                        echo "<TD><input type='text' ". $sStyle ." name='". $sFn ."' value=\"". $sText ."\" $sOption></TD>\n";
                        break;
                } // switch $sFn
            }
        } // foreach

        $sStyle = "style='". $sStyleFirst . "'";


        if ($bEditMode == false)
        {
            if (($aBerechtigung[$nBerID]['RW'] == 1) || $bAdmin)
            {
                // edit
                echo "<TD class='width_button_bordero' ". $sStyle .">\n";
                echo "<input class='button_border' ". $sStyle ." type='button' value='edit' name='edit' onclick=\"javascript:perform('edit', '". $nId ."', '". $sViewPw ."', '". $sActiv ."', '". $nCompanyId ."');\">\n";
                echo "</TD>\n";
                // MenuAuthManagement
                echo "<TD class='width_button_bordero' ". $sStyle .">\n";
                echo "<input class='button_border' ". $sStyle ." type='button' value='Access Management' name='MenuAuthManagement' onclick=\"javascript:perform('MenuAuthManagement', '". $nId ."', '". $sViewPw ."', '". $sActiv ."', '". $nCompanyId ."');\">\n";
                echo "</TD>\n";
                // User Message
                echo "<TD class='width_button_bordero' ". $sStyle .">\n";
                echo "<input class='button_border' ". $sStyle ." type='button' value='User Message' name='UserMsg' onclick=\"javascript:perform('UserMsg', '". $nId ."', '". $sViewPw ."', '". $sActiv ."', '". $nCompanyId ."');\">\n";
                echo "</TD>\n";
            }
            else
                echo "<TD colspan=3 ". $sStyle .">&nbsp;</TD>\n";
        }
        else
        {
            if ($nDsnr == $nId)
            {
                // save
                echo "<TD class='width_button_bordero' ". $sStyle .">\n";
                echo "<input class='button_border' ". $sStyle ." type='button' value='save' name='save' onclick=\"javascript:perform('save', '". $nId ."', '". $sViewPw ."', '". $sActiv ."', '". $nCompanyId ."');\">\n";
                echo "</TD>\n";
                // cancel
                echo "<TD class='width_button_bordero' ". $sStyle .">\n";
                echo "<input class='button_border' ". $sStyle ." type='button' value='cancel' name='cancel' onclick=\"javascript:perform('cancel', '". $nId ."', '". $sViewPw ."', '". $sActiv ."', '". $nCompanyId ."');\">\n";
                echo "</TD>\n";
                // empty
                echo "<TD ". $sStyle .">&nbsp;</TD>\n";
            }
            else
                echo "<TD colspan=3 ". $sStyle .">&nbsp;</TD>\n";
        }

        HtmlTrClose();                                              // TR oeffnen
        $nZeile++;
    } // foreach

    HtmlMakeInputField("Seite", "hidden", "", $nSeite, true);
    HtmlMakeInputField("CsrfT", "hidden", "", $_SESSION['CsrfToken'], true);
} // DisplayRows()


//---------------------------------------------------------------------------
//- Name        :   CheckLastLogin                                          -
//- Descript    :   Last Login auswerten                                    -
//-                     Background-color anpassen 3 Mon = gelb 6 Mon = rot  -
//- Args        :   (string) $sLastLoginDate    - Letztes Login Datum       -
//- Ret-Values  :   (string) $sLastLoginColor   - Farbcode                  -
//- created     :    1.03.2018 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function CheckLastLogin($sLastLoginDate)
{
    $sLastLoginColor = "";                                          // Buffer Farbcode
    $aLogDate       = new DateTime($sLastLoginDate);                // letztes Login Datum
    $aNow           = new DateTime("now");                          // jetzt
    $aDateInterval  = $aNow->diff($aLogDate);                       // Diff Array erzeugen
    $nInterval      = ($aDateInterval->y * 12)+$aDateInterval->m;   // Interval (Monat)

    if ($sLastLoginDate != "")                                      // Login Datum vorhanden
    {
        if ($nInterval >= 3)                                        // Diff groesser 3 Mon
            $sLastLoginColor = "#FFFF00;";                          // Farbcode gelb
        else                                                        // Alles andere
            $sLastLoginColor = "";                                  //  unveraendert

        if ($nInterval >= 6)                                        // Diff groesser 6 Mon
            $sLastLoginColor = "#FF0000";                           // Farbcode rot
    }
    else
        $sLastLoginColor = "#FF0000";                               // Leeres Datum in Rot

    return $sLastLoginColor;                                        // zurueck mit Farbcode
} // CheckLastLogin()


//---------------------------------------------------------------------------
//- Name            :   CheckUserExist                                      -
//- Descript        :   Ueberpruefen, ob ein Benutzer bereits existiert     -
//-                 Es wird auf Eindeutigkeit des Namens geprueft           -
//- Args            :   (string) $sName     - Benutzername                  -
//- Ret-Values  :   (bool) true/false   - true - Benutzer existiert         -
//-                                       false - Benutzer nicht vorhanden  -
//- created     :    3.08.2010 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function CheckUserExist($sName)
{
    $sSql   = "SELECT * FROM lov_user WHERE LoginName='". $sName ."';";
    $db = new db();
    $result = $db->execute($sSql);

    if ($db->num_rows() > 0)                                        // Passenden Datenbankeintrag gefunden
        return true;

    return false;
} // CheckUserExist()


//---------------------------------------------------------------------------
//- Name        :   MyRoleId2Text                                           -
//- Descript    :   Umwandeln der RoleID ABC in Klartext                    -
//- Args        :   (string/char)   $sRole      - Role ID                   -
//-                 (bool)          $bInclMrq   - true gibt MRQ / false ''  -
//- Ret-Values  :   (string)    - User role as text                         -
//- created     :   ?          - A. Bruckhardt                              -
//- change      :                                                           -
//---------------------------------------------------------------------------

function MyRoleId2Text($sRole, $bInclMrq = true)
{
    switch ($sRole)
    {
        case "0":
            return 'all';

        case CLIENT_PMSC:
            return 'PMSC';

        case CLIENT_REEDER:
            return 'ship manager';

        case CLIENT_BROKER:
            return 'broker';
    } // switch

    if ($bInclMrq == false)
        return '';
    else
        return 'MRQ';
} // MyRoleId2Text


//---------------------------------------------------------------------------
//- Name        :   OwnFilter                                               -
//- Descript    :   Filter (dropdown) fuer selektion der User Anzeige       -
//- Args        :   (string) $sActiv        - Aktiv Kennzeichen             -
//-                 (string) $sViewPw       - Anzeige PW Kennzeichen        -
//-                 (int)    $nCompanyId    - Company ID                    -
//-                 (string) $sOriginalFile - Dieser php Filename           -
//-                 (int)    $sMenuID       - Menu ID (Berechtigung)        -
//- Ret-Values  :   keine (void)                                            -
//- created     :   24.04.2012 - B. Fischer                                 -
//- changes     :   12.03.2014 - B. Fischer                                 -
//-                     - Selektion (Filter) fuer Anzeige PW eingebunden    -
//-                 29.07.2015 - B. Fischer                                 -
//-                     - $nCompanyId + Select nach Company zugefuegt       -
//---------------------------------------------------------------------------

function OwnFilter($sActiv, $sViewPw, $nCompanyId, $sOriginalFile, $nMenuID)
{
    $aActiv = ["active", "non active", "all"];
    echo "<TD class='ohne_rahmen norm_text'>\n";
    echo "View: <SELECT name='usractiv' id='usractiv' onChange=\"self.location='". $sOriginalFile ."?B=". $nMenuID ."&amp;p=". $sViewPw ."&amp;a=' + this.options[this.selectedIndex].value; return true;\">\n";

    foreach ($aActiv AS $nKey => $sEntry)
    {
        $sEntry == $sActiv ? $sFilter = "selected" : $sFilter = "";
        echo "<OPTION value='". $sEntry ."' ". $sFilter ."> ". $sEntry ." </OPTION>\n";
    } // foreach

    echo "</SELECT>\n";


//---
//- Show PW
//---
    $aViewPw = ["without password", "with password"];
    echo "<SELECT name='usrpw' id='usrpw' onChange=\"self.location='". $sOriginalFile ."?B=". $nMenuID ."&amp;a=". $sActiv ."&amp;p=' + this.options[this.selectedIndex].value; return true;\">\n";

    foreach ($aViewPw AS $nKey => $sEntry)
    {
        $sEntry == $sViewPw ? $sFilter = "selected" : $sFilter = "";
        echo "<OPTION value='". $sEntry ."' ". $sFilter ."> ". $sEntry ." </OPTION>\n";
    } // foreach

    echo "</SELECT>\n";


//---
//- Select Companies
//---
    $sSql       = " SELECT      lc.ID
                                , lc.Name
                    FROM        lov_clients     AS  lc
                    ORDER BY    lc.Name
                ;";
    //ProtocN("UserVerwaltung: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aCompanies = $db->GetDBAssoc($sSql);
    unset($db);

    echo " Select Company: <SELECT name='cid' id='cid' onChange=\"self.location='". $sOriginalFile ."?B=". $nMenuID ."&amp;a=". $sActiv ."&amp;p=". $sViewPw ."&amp;cid=' + this.options[this.selectedIndex].value; return true;\">\n";
    echo "<OPTION value='0'>all</OPTION>\n";

    foreach ($aCompanies AS $nKey => $aCompany)
    {
        $aCompany['ID'] == $nCompanyId ? $sFilter = "selected" : $sFilter = "";
        echo "<OPTION value='". $aCompany['ID'] ."' ". $sFilter ."> ". $aCompany['Name'] ." </OPTION>\n";
    } // foreach

    echo "</SELECT>\n";

    echo "</TD>\n";
} // OwnFilter()


//---------------------------------------------------------------------------
//- Name        :   SelectGroup                                             -
//- Descript    :   HTML Selectionsbox (DropDown) User Gruppe               -
//- Args        :   (string) $sGruppe   - Gruppenname                       -
//-                 (bool)   $bAdmin    - alt. User ist Admin true/false    -
//-                 (int)    $nClientId - Client ID falls nicht leer        -
//- Ret-Values  :   keine (void)                                            -
//- created     :    3.08.2010 - B. Fischer                                 -
//- changes     :    8.03.2012 - B. Fischer                                 -
//-                     - JS:CheckGroup() eingebunden                       -
//---------------------------------------------------------------------------

function SelectGroup($sGruppe, $bAdmin, $nClientId)
{
    if ($bAdmin)                                                    // nur ein Admin darf auch die Gruppe admin vergeben
        $aGroup = ["", "admin", "edit_extern", "edit_intern"];
    else
    {
        if ($nClientId == 0)                                        // MRQ ist entweder extern oder intern
            $aGroup = ["", "edit_extern", "edit_intern"];
        else                                                        // alle anderen sind nur extern
            $aGroup = ["edit_extern"];
    }

    echo "<TD>\n";
    echo "<SELECT class='width_180px' name='position' id='position' onChange=\"CheckGroup(this.options[this.selectedIndex].value)\">\n";
    foreach ($aGroup AS $sGroup)
    {
        $sGruppe == $sGroup ? $sSelect = " selected" : $sSelect = "";
        echo "<OPTION value='". $sGroup ."' ". $sSelect ."> ". $sGroup ."</OPTION>\n";
    } // foreach
    echo "</SELECT>\n";
    echo "</TD>\n";
} // SelectGroup()


//---------------------------------------------------------------------------
//- Name        :   SelectCompany                                           -
//- Descript    :   HTML Selectionsbox (DropDown) Company                   -
//- Args        :   (string) $sCompany  - Company                           -
//- Ret-Values  :   keine (void)                                            -
//- created     :    3.08.2010 - B. Fischer                                 -
//- changes     :    8.03.2012 - B. Fischer                                 -
//-                     - JS:CheckGroup() eingebunden                       -
//---------------------------------------------------------------------------

function SelectCompany($sCompany)
{
// das Kennzeichen activated wird hier derzeit nicht beruecksichtigt,
// damit User auch fuer einen noch nicht freigegebenen Client aufgenommen werden koennen

    $sSql   =   "   SELECT      *
                    FROM        lov_clients
                    WHERE       deleted IS NULL
                    ORDER BY    Name
                ;";
    //ProtocN("UserVerwaltung: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db       = new db();
    $aClients = $db->GetDBAssoc($sSql);
    unset($db);

    echo "<TD class='width_180px'>\n";
    echo "<SELECT class='width_180px' name='fk_company' id='fk_company' onChange='AdjustRole(this);'>\n";
    echo "<OPTION value=0>&nbsp;</OPTION>\n";                       // Erstes Feld leer

    foreach ($aClients AS $nKey => $aClient)
    {
        $sCompany == $aClient['ID'] ? $sSelect = " selected" : $sSelect = "";
        echo "<OPTION value='". $aClient['ID'] ."' ". $sSelect ."> ". $aClient['Name'] ."</OPTION>\n";
    } // foreach

    echo "</select>\n";
    echo "</TD>\n";
} // SelectCompany()


//---------------------------------------------------------------------------
//- Name        :   SelectManageAccount                                     -
//- Descript    :   Selektion (Dropdown) der Account Management             -
//- Args        :   (string) $sManAcc       - Account                       -
//- Ret-Values  :   keine (void)                                            -
//- created     :    5.09.2013 - B. Fischer                                 -
//- changes     :   27.11.2013 - B. Fischer                                 -
//-                     - MyRoleId2Text() eingebunden                       -                                                       -
//---------------------------------------------------------------------------

function SelectManageAccount($sManAcc)
{
    $aAccounts = ["0", "A", "B", "C"];

    echo "<TD class='width_180px'>\n";
    echo "<SELECT class='width_180px' name='ManAcc' id='ManAcc'>\n"; // onChange='AdjustRole(this);'>\n";
    echo "<OPTION value=''></OPTION>\n";                            // Erstes Feld leer

    foreach ($aAccounts AS $nKey => $aAccountsEntry)
    {
        $sManAcc == $aAccountsEntry ? $sSelect = " selected" : $sSelect = "";
        echo "<OPTION value='". $aAccountsEntry ."' ". $sSelect ."> ". MyRoleId2Text($aAccountsEntry, false) ."</OPTION>\n";
    } // foreach

    echo "</SELECT>\n";
    echo "</TD>\n";
} // SelectManageAccount()


//---------------------------------------------------------------------------
//- Name        :   SetDefaultAccess4Group                                  -
//- Descript    :   Default Access Einstellungen gemaess der Gruppe setzen  -
//- Args        :   (string) $sGroup    - Gruppe                            -
//-                 (int)    $nActiv    - (Adresse) Menueaktiv              -
//-                 (int)    $nRW       - (Adresse) Menue Read/Write        -
//- Ret-Values  :   keine (void)                                            -
//- created     :    9.09.2010 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function SetDefaultAccess4Group($sGroup, &$nActiv, &$nRW)
{
    switch ($sGroup)
    {
        case "admin":
            $nActiv = 1;
            $nRW    = 1;
            break;

        default:
            $nActiv = 0;
            $nRW    = 0;
            break;
    } // switch
} // SetDefaultAccess4Group()


//---------------------------------------------------------------------------
//- Name        :   SaveMe                                                  -
//- Descript    :   Im HTML Formular erfasste Daten in DB Speichern         -
//- Args        :   (array)  $aPostData     - Daten aus Formular (POST)     -
//-                 (int)    $nDsnr         - Datensatznummer               -
//-                 (int)    &$nInsId       - Adresse Insert ID             -
//-                 (string) $sLogTable     - fuer Stammdatenprotokoll      -
//-                 (bool)   $bAdmin        - User ist Admin true/false     -
//-                 (int)    $nClientId     - Client ID falls nicht leer    -
//-                 (int)    $nUID          - User ID des Anlegers          -
//-                 (string) $sViewPw       - Anzeige PW                    -
//- Ret-Values  :   (string) Fehlertext                                     -
//- created     :    3.08.2010 - B. Fischer                                 -
//- changes     :    6.09.2010 - B. Fischer                                 -
//-                     - Bei neuem User wird die ID in die Adr. nInsID     -
//-                         zurueckgegeben.                                 -
//-                  9.09.2010 - B. Fischer                                 -
//-                     - SetDefaultAccess4Group() eingebunden              -
//-                  6.3.2012 - B. Fischer                                  -
//-                     - Speichern des Export Button zugefuegt             -
//-                  5.09.2013 - B. Fischer                                 -
//-                     - $sManAcc zugefuegt                                -
//-                 21.01.2014 - B. Fischer                                 -
//-                     - Passwordverschluesselung eingebunden              -
//-                 27.01.2014 - B. Fischer                                 -
//-                     - CSRF Token eingebunden                            -
//-                 12.03.2014 - B. Fischer                                 -
//-                     - $sViewPw zugefuegt                                -
//-                 15.05.2014 - B. Fischer                                 -
//-                     - SysStartButton zugefuegt                          -
//-                 16.10.2014 - B. Fischer                                 -
//-                     - MSSqlRealEscapeString() eingebunden               -
//---------------------------------------------------------------------------

function SaveMe($aPostData, $nDsnr, &$nInsId, $sLogTable, $bAdmin, $nClientId, $nUID, $sViewPw)
{
    $sSaltPW = null;
    global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern

    $bPwChange  = true;
    $nActiv     = 0;
    $nRW        = 0;
    $sPW        = stripslashes($aPostData['password']);
    $sGroup     = stripslashes($aPostData['position']);
    $sEmail     = SecureInput($aPostData['eMail']);
    $sPhone     = SecureInput($aPostData['Phone']);
    $sManAcc    = SecureInput($aPostData['ManAcc']);
    $sCsrfT     = SecureInput($aPostData['CsrfT']);

    if ($bSqlExecAUS == true)
    {
        printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
        DebugArray($aPostData, "UserVerwaltung - SaveMe - aPostData");  // Debugausgabe des Arrays
    }

/*
 * Parent-Id ($nParentId hier, fk_parent in lov_user):
 *
 * Wenn ein User nicht von einem Admin angelegt wird [$bAdmin == false && (string)$nClientId != ''],
 * dann wird die ID des anlegenden Users (das muesste also ein Sub-Admin sein) als Parent-ID vermerkt.
 * Anhand dieser Parent ID (fk_parent) sollten die Berechtigungen vererbt werden.
 * Bei Anlage durch einen Admin is die Parent ID = NULL.
 *
 * Gilt nur fuer die INSERT-Aktion.
 */

    if ($sCsrfT != $_SESSION['CsrfToken'])
    {
        header("Location:Menu.php");
        return "Not authorized to use!!";
    }

    $nParentId  = 0;

    if ((string)$nClientId != '')
    {
        $nCompany = $nClientId;
        $nParentId = $nUID;
    }
    else                                                            // sollte nur fuer Admins gelten
        $nCompany   = stripslashes($aPostData['fk_company']);

    if ($nCompany == 0)
        $nCompany = 'NULL';

    if ($nParentId == 0)
        $nParentId = 'NULL';

    isset($aPostData['Status'])         && $aPostData['Status']         != "" ? $nStatus = 1         : $nStatus = 0;
    isset($aPostData['ExportButton'])   && $aPostData['ExportButton']   != "" ? $nExport = 1         : $nExport = 0;
    isset($aPostData['AdmHelpButton'])  && $aPostData['AdmHelpButton']  != "" ? $nAdmHelpButton  = 1 : $nAdmHelpButton = 0;
    isset($aPostData['SysStartButton']) && $aPostData['SysStartButton'] != "" ? $nSysStartButton = 1 : $nSysStartButton = 0;

    if (isset($aPostData['UserLoginNew']) && ($aPostData['UserLoginNew'] != ''))    // Neuer User
    {
        $nSalt = SALTPW;
        $sSaltPW = SaltPassword($sPW, $nSalt);
    }
    else
    {
        if ($sViewPw == "with password")
        {
            $sOldPw = "";
            $sOpSql = " SELECT password FROM lov_user WHERE User_ID = ". $nDsnr .";";
            $db = new db();
            $aDbData = $db->GetSqlValue($sOpSql, $sOldPw);
            unset($db);

            if ((strlen((string) $sOldPw) < 20) ||
                ($sOldPw != $sPW))
            {
                $nSalt = SALTPW;
                $sSaltPW = SaltPassword($sPW, $nSalt);
            }
            else
            {
                $sSaltPW = $sPW;
                $bPwChange = false;
            }
        }
        else
            $bPwChange = false;
    }

    if (isset($aPostData['UserLoginNew']) && ($aPostData['UserLoginNew'] != ''))
    {
        $sLoginName = stripslashes($aPostData['UserLoginNew']);
        $sUserName  = MSSqlRealEscapeString(stripslashes($aPostData['UserNameNew']));
        $nSubAdmin  = isset($aPostData['SubAdmin']) && $aPostData['SubAdmin'] != '' ? 1 : 0;

        if (CheckUserExist($sLoginName) == true)
            return "This User ". $sLoginName ." already exist!";

        $sSql = "INSERT INTO lov_user
                            (     LoginName
                                , password
                                , UserName
                                , position
                                , fk_company
                                , eMail
                                , Phone
                                , AccessAuth
                                , SubAdmin
                                , Status
                                , ExportButton
                                , AdmHelpButton
                                , SysStartButton
                                , fk_parent
                                , ManageAccount
                                , Angelegt
                            )
                    VALUES  (     '". $sLoginName ."'
                                , '". $sSaltPW ."'
                                , '". $sUserName ."'
                                , '". $sGroup ."'
                                , ". $nCompany ."
                                , '". $sEmail ."'
                                , '". $sPhone ."'
                                , '0'
                                , ". $nSubAdmin ."
                                , '". $nStatus ."'
                                , '". $nExport ."'
                                , '". $nAdmHelpButton ."'
                                , '". $nSysStartButton ."'
                                , ". $nParentId ."
                                , '". $sManAcc ."'
                                , CURRENT_TIMESTAMP
                            )
                ;";
        //ProtocN("UserVerwaltung: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $db = new db();

        if ($bSqlExecAUS == false)                                  // Speichern aktiviert ?
            $aDbResult = $db->execute($sSql);
        else
            ProtocN("UserVerwaltung: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $nExchId = $db->insert_id();
        $nInsId = $nExchId;
        unset($db);

        $sSqlAuth   = "SELECT MenuID FROM Berechtigungen GROUP BY MenuID;";
        $db         = new db();
        $aAuthData  = $db->GetDBAssoc($sSqlAuth);
        unset($db);


//---
//- Berechtigungen fuer jeden Menuepunkt auf Default anlegen (Anlage ohne Rechte)
//---
        SetDefaultAccess4Group($sGroup, $nActiv, $nRW);             // Defaulteinstellungen entspr. der Gruppe setzen
        $db = new db();

        foreach ($aAuthData AS $aAuth)
        {
            $sSqlAuth   = " INSERT INTO Berechtigungen
                                        (
                                              UserID
                                            , MenuID
                                            , Activ
                                            , RW
                                        )
                                VALUES  (
                                              ". $nExchId ."
                                            , ". $aAuth['MenuID'] ."
                                            , ". $nActiv ."
                                            , ". $nRW ."
                                        )
                            ;";
            //ProtocN("UserVerwaltung: sSqlAuth", $sSqlAuth, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false)                              // Speichern aktiviert ?
                $aDbResult = $db->execute($sSqlAuth);
            else
                ProtocN("UserVerwaltung: sSqlAuth", $sSqlAuth, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        } // foreach
        unset($db);

        if ($bSqlExecAUS == false)                                  // Speichern aktiviert ?
            WriteStProt("Tabelle: ". $sLogTable ." ". $sLoginName ." neu angelegt");

    }
    else
    {
        $sLoginName = stripslashes($aPostData['LoginName']);
        $sUserName  = MSSqlRealEscapeString(stripslashes($aPostData['UserName']));

        if ($sViewPw == "with password")
            $sSetPw = ", password       = '". $sSaltPW ."'";
        else
            $sSetPw = "";

        if ($bAdmin)                                                // nur ein Admin darf das Kennzeichen SubAdmin aendern
            $nSubAdmin = isset($aPostData['SubAdmin']) && $aPostData['SubAdmin'] != '' ? 1 : 0;
        else                                                        // bestehenden Wert unveraendert lassen
            $nSubAdmin = 'SubAdmin';

        $sSql = "UPDATE     lov_user
                    SET       LoginName      = '". $sLoginName ."'
                            ". $sSetPw ."
                            , UserName       = '". $sUserName ."'
                            , position       = '". $sGroup ."'
                            , fk_company     = ". $nCompany ."
                            , eMail          = '". $sEmail ."'
                            , Phone          = '". $sPhone ."'
                            , AccessAuth     = '0'
                            , SubAdmin       = ". $nSubAdmin ."
                            , Status         = '". $nStatus ."'
                            , ExportButton   = '". $nExport ."'
                            , AdmHelpButton  = '". $nAdmHelpButton ."'
                            , SysStartButton = '". $nSysStartButton ."'
                            , ManageAccount  = '". $sManAcc ."'
                    WHERE   User_ID          =". $nDsnr ."
                ;";
        //ProtocN("UserVerwaltung: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false)                                  // Speichern aktiviert ?
        {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);

            if ($aDbResult == false)
                return "Usermanagement change error!";

            WriteStProt("Tabelle: ". $sLogTable ." ". $sLoginName." geaendert");
        }
        else
            ProtocN("UserVerwaltung: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    }
} // SaveMe()



?>
