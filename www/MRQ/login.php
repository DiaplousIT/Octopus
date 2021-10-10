<?php

//---------------------------------------------------------------------------
//- Name:       login.php                                                   -
//- Descript:   Aufbau der HTML Login Page                                  -
//- created:    ??                                                          -
//- change:     17.07.2009 - B. Fischer                                     -
//-                 - System gegen Hackerangriffe schuetzen. Bei 60 Fehl-   -
//-                     versuchen innerhalb 1 Std. wird das System gesperrt -
//-                 - HTML Ausgabe von Systemstatus in DB config abhaengig  -
//-                 - SystemSperren() eingebunden                           -
//-                 - GetAnzahlFalseLogins() zugefuegt                      -
//-                 - WriteLoginProtokoll()  zugefuegt                      -
//-             13.04.2011 - B. Fischer                                     -
//-                 - BenutzerID in Session speichern                       -
//-              4.01.2012 - B. Fischer                                     -
//-                 - Wenn System geschlossen, nur Admins zulassen          -
//-             18.07.2013 - B. Fischer                                     -
//-                 - Tmp Show Zugang eingebunden                           -
//-              2.01.2014 - B. Fischer                                     -
//-                 - autocomplete off in Input eingebunden                 -
//-             14.01.2014 - B. Fischer                                     -
//-                 - Layoutaenderung (Kooperationspartner Logos / Grafik)  -
//-             20.01.2014 - B. Fischer                                     -
//-                 - Unteren Schriftbalken Textaenderung                   -
//-             21.01.2014 - B. Fischer                                     -
//-                 - PW Verschluesselung eingebunden                       -
//-             22.04.2014 - B. Fischer                                     -
//-                 - Max Anz False Login aus DB Config                     -
//-                 - eMail versand bei Systemsperre                        -
//-             15.05.2014 - B. Fischer                                     -
//-                 - SysStartButton zugefuegt                              -
//-             28.05.2014 - B. Fischer                                     -
//-                 - RemoteIP + RemotePort mit speichern                   -
//-              5.11.2014 - B. Fischer                                     -
//-                 - Links der Partnergrafiken entfernt                    -
//-                                                                         -
//-             12.12.2014 - B. Fischer                                     -
//-                 - Umstellung auf MySql                                  -
//-                                                                         -
//-             14.09.2015 - B. Fischer                                     -
//-                 - Bowline Logo statt LuS eingebunden                    -
//-             27.10.2015 - B. Fischer                                     -
//-                 - Neues Bowline Logo eingebunden                        -
//-              2.11.2015 - B. Fischer                                     -
//-                 - Neptune Logo eingebunden                              -
//-                 - Company Logos auf 2 Zeilen aufgeteilt                 -
//-             18.04.2016 - B. Fischer                                     -
//-                 - SLC_logo eingebunden                                  -
//-             29.11.2016 - B. Fischer                                     -
//-                 - Links der Partnergrafiken wieder eingebunden          -
//-             22.03.2017 - B. Fischer                                     -
//-                 - BMS_Logo eingebunden                                  -
//-             27.04.2017 - B. Fischer                                     -
//-                 - OnlyProposedList eingebunden                          -
//-              5.10.2017 - B. Fischer                                     -
//-                 - WriteLoginProtokoll mit CompanyID aufrufen            -
//-             15.11.2017 - B. Fischer                                     -
//-                 - _SESSION['UploadTransitFolder'] zugefuegt             -
//-              7.03.2018 - B. Fischer                                     -
//-                 - Logo Neptune gegen Mast ausgetauscht                  -
//-              9.04.2018 - B. Fischer                                     -
//-                 - SalamaFikira Logo ausgetauscht                        -
//-              3.07.2018 - B. Fischer                                     -
//-                 - Sapu + Zeal Logo eingebunden. 3te Logo Zeile          -
//-              5.07.2018 - B. Fischer                                     -
//-                 - Sapu Logo ausgetauscht                                .
//-              6.07.2018 - B. Fischer                                     -
//-                 - Matomo Code integriert                                -
//-              6.11.2018 - B. Fischer                                     -
//-                 - HMRC Logo eingebunden                                 -
//-              6.03.2019 - B. Fischer                                     -
//-                 - Nico Logo eingebunden                                 -
//-             13.03.2019 - B. Fischer                                     -
//-                 - ESS & SA Logo eingebunden                             -
//-             11.05.2020 - B. Fischer                                     -
//-                 - Logo Solace rausgenommen                              -
//-                 - Logo LSS rausgenommen                                 -
//-                 - Logo PVI eingebunden                                  -
//-                 - Logo IBS eingebunden                                  -
//-             17.07.2020 - B. Fischer                                     -
//-                 - Logo IBS gegen Diaplus ausgetauscht                   -
//-             25.08.2020 - B. Fischer                                     -
//-                 - Logo ess-sa gegen EOS Risk Group ausgetauscht         -
//-             30.09.2020 - B. Fischer                                     -
//-                 - Logo M1 – Marine One, CITADEL entfernt                -
//-                 - Links aus Logo herausgenommen                         -
//-             20.01.2021 - B. Fischer                                     -
//-                 - Logo LGS_LOGO + Securewest_Logo eingebunden           -
//-              7.07.2021 - B. Fischer                                     -
//-                 - Logo HR Maritime Consultants entfernt                 -
//---------------------------------------------------------------------------

require_once('tools.php');                                          // tools
require_once('lib/wuerth.php');                                     // Lib Funktionen
require_once('lib/cl_db_mysqli.php');                               // Class MySql Methoden
require_once('lib/cl_dbi.php');                                     // Class MySql Access
require_once('lib/functions.php');                                  // Lib Funktionen

//session_cache_limiter('nocache');

$aConf = GetConfig();                                               // Konfig Daten lesen
//DebugArray($aConf, "Contracts - ". __FUNCTION__ ." - ". __LINE__ ." - aConf");    // Debug Ausgabe

//---
//- Wenn System aktiv, Loginseite anzeigen
//---
$bHtmlAusgabe = true;                                               // HTML Ausgabe aktivieren
$nDefIdx      = 1;                                                  // Default Index
$bLogInfoText = true;                                               // Infotext anzeige
session_start();                                                    // Session starten


if ((count($_POST) > 0) && $_POST['user'] != "" && $_POST['pw'] != "")  // User + PW erfasst?
{
    $name    = SecureInput($_POST['user']);                         // Usernamen aus HTML Arg uebernehmen
    $pw      = SecureInput($_POST['pw']);                           // PW aus HTML Arg uebernehmen
    $nSalt   = 12014;
    $sSaltPW = SaltPassword($pw, $nSalt);
    //ProtocN("login: name", $name, false, __FUNCTION__, __LINE__, "test.log");


//---
//- User Datenbank lesen
//---
    $sSql = "   SELECT      *
                FROM        lov_user
                WHERE       LoginName='". $name ."'
                            AND password='". $sSaltPW ."'
            ;";
    //ProtocN("login: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");

    $db = new db();
    $aUser = $db->execute($sSql);
    //DebugArray($aUser, "aUser", "test.log");                      // DEBUG Ausgabe


//---
//- Contract Show Login Datenbank lesen
//---
    $sShowSql = "   SELECT  *
                    FROM    ContractShowLogin
                    WHERE   ContractID = '". $name ."'
                            AND PwKey = '". $pw ."'
                            AND DATE_FORMAT(CURRENT_TIMESTAMP, GET_FORMAT(DATE,'INTERNAL')) <= DATE_FORMAT(ExpirationDate, GET_FORMAT(DATE,'INTERNAL'))
                ;";
    //ProtocN("login: sShowSql", $sShowSql, false, __FUNCTION__, __LINE__, "test.log");

    $dbShow = new db();
    $aUserShow = $dbShow->execute($sShowSql);
    //DebugArray($aUserShow, "aUserShow", "test.log");              // DEBUG Ausgabe

    if ($db->num_rows() > 0)                                        // Passenden Datenbankeintrag gefunden
    {
        if ($aUser[$nDefIdx]['Status'] == 1)                        // nur wenn aktiv
        {


//---
//- Wenn System geschlossen, nur Admin zulassen
//---
            if (($aConf['system_activ'] == false) &&                                        // System gesperrt
                (strtoupper(GetGroupByUserId($aUser[$nDefIdx]['User_ID'])) != "ADMIN") &&   // nur Admin darf noch
                ($aUser[$nDefIdx]['SysStartButton'] == false))                              // User darf System nicht starten
            {
                header("Location:SysInfo.php");                     // SysInfo ausgeben
                die();                                              // Schluss, Ende Aus
            }

            $_SESSION['look_this']  = "9tXci.!42MRQ";               // Session Param setzen
            $_SESSION['whoiswho']   = SecureInput($_POST['user']);  // Session Param setzen
            $_SESSION['myid']       = $aUser[$nDefIdx]['User_ID'];  // Session Param setzen
            $_SESSION['compid']     = $aUser[$nDefIdx]['fk_company'];   // Session Param setzen
            $_SESSION['ManAcc']     = $aUser[$nDefIdx]['ManageAccount']; // Session Param setzen
            $_SESSION['TmpShow']    = 0;                            // Session Param setzen

            //DebugArray($_SESSION, "SESSION", "test.log");         // Debug Ausgabe

            //protoc("header", "Location:Menu.php", "test.log");

            if (($aConf['system_activ'] == false) &&                // System gesperrt
                ($aUser[$nDefIdx]['SysStartButton'] == true))       // User darf System starten
            {
                header("Location:AdmStartSystem.php");              // Systemstart anzeigen
            }
            else
            {
                header("Location:Menu.php");                        // Menu anzeigen
                WriteLoginProtokoll($name, $sSaltPW, $aUser[$nDefIdx]['fk_company'], $_SERVER['REMOTE_ADDR'], $_SERVER['REMOTE_PORT'], true);   // Login Erfolgreich - Protokoll
            }
        }
    }
    elseif ($dbShow->num_rows() > 0)                                // Tmp Show Zugang ?
    {
        $_SESSION['look_this']   = "9tXci.!42MRQ";                  // Session Param setzen
        $_SESSION['whoiswho']    = SecureInput($_POST['user']);     // Session Param setzen
        $_SESSION['myid']        = $aUserShow[$nDefIdx]['UserID'];      // Session Param setzen
        $_SESSION['compid']      = $aUserShow[$nDefIdx]['CompanyID'];   // Session Param setzen
        $_SESSION['TmpShow']     = 1;                               // Session Param setzen
        $_SESSION['TmpContract'] = SecureInput($_POST['user']);     // Session Param setzen

        $_SESSION['UploadTransitFolder'] = $aUserShow[$nDefIdx]['UploadTransitFolder'] == 1 ? 1 : 0;

        if ($aUserShow[$nDefIdx]['OnlyProposedList'] == 1)          // Nur Proposed Liste Tmp Access anzeigen
        {
            $_SESSION['OnlyProposedList'] = $aUserShow[$nDefIdx]['ContractRefID'];  // Session Param setzen
            header("Location:Contracts.php?B=0");                   // Contract anzeigen
        }
        else                                                        // Contract Tmp Access anzeigen
        {
            $_SESSION['OnlyProposedList'] = 0;                      // Session Param setzen
            header("Location:Contracts.php?B=0");                   // Contract anzeigen
        }

        WriteLoginProtokoll($name, $pw, $aUserShow[$nDefIdx]['CompanyID'], $_SERVER['REMOTE_ADDR'], $_SERVER['REMOTE_PORT'], true); // Login Erfolgreich - Protokoll
    }
    else                                                            // Login inkorrekt
    {
        //protoc("LOGIN FALSCH!", "");
        $sAnzFalseLogins = GetAnzahlFalseLogins();                  // Fehlerhafte Logins ermitteln
        //printf("fehlversuch (%s), MaxFalseLogin=(%s)<br>\n", $sAnzFalseLogins, $aConf['MaxFalseLogin']);  // DEBUG

        if ($sAnzFalseLogins >= $aConf['MaxFalseLogin'])            // Max Fehlerhafte Logins ueberschritten
        {
            SystemSperren();                                        // System Sperren
        }
        WriteLoginProtokoll($name, $pw, 0, $_SERVER['REMOTE_ADDR'], $_SERVER['REMOTE_PORT'], false);    // Login Fehler - Protokoll
    }

    unset($db);
    unset($dbShow);
}


if ($bHtmlAusgabe)
{
    //printf("bHtmlAusgabe=(%s)<br>\n", $bHtmlAusgabe);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>

<head>
<title>Login</title>
<META http-equiv='X-UA-Compatible' content='IE=8' />
<META http-equiv=Content-Type content='text/html; charset=iso-8859-1'>
<META name='author' content='C@mper' />
<META name='robots' content='noindex' />
<link rel="SHORTCUT ICON" href="images/MRQ.ico">
<!-- Matomo -->
<script type="text/javascript">
    var _paq = _paq || [];
    /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
    _paq.push(["setCookieDomain", "*.octopus.mrquality.de"]);
    _paq.push(['trackPageView']);
    _paq.push(['enableLinkTracking']);
    (function()
    {
        var u="//matomo.lampe-schwartze.de/";
        _paq.push(['setTrackerUrl', u+'piwik.php']);
        _paq.push(['setSiteId', '12']);
        var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
        g.type='text/javascript'; g.async=true; g.defer=true; g.src=u+'piwik.js'; s.parentNode.insertBefore(g,s);
    })();
</script>
<!-- End Matomo Code -->

<?php
    if ($aConf['XMasVersion'] == 1)
        echo "<script type='text/javascript' src='jscript/schnee.js'></script>\n";
?>

<style type="text/css">
    @import "css/lus.css";
    td {padding:5px}
</style>

</head>
<body style="margin-left:50px;margin-top:70px;" onload="document.data.user.focus();">

<?php

    if ((file_exists("ab_test.par")))
    {
        echo "<center><img alt='' src='images/test1.jpg' width=250 border='0'></center>\n";
        echo "<br><br>\n";
    }

?>

    <form name="data" method="post" action="login.php" autocomplete="off">
<div id="winter">

    <table width='98%' border='0' style='border-spacing:0pt;'>
        <tr class='ohne_rahmen'>
            <td class='ohne_rahmen' width='60%'><img src='images/OctopusVerlauf.png' width='100%' height='40px' border='0'></td>

<?php
    if ($aConf['XMasVersion'] == 1)
        echo "<td colspan='2' class='ohne_rahmen'><img src='images/OCTOPUS_Deskriptor_XMas.png' width='95%' border='0'></td>\n";
    else
        echo "<td colspan='2' class='ohne_rahmen'><img src='images/OCTOPUS_Deskriptor.png' width='95%' border='0'></td>\n";
?>
        </tr>
    </table>

    <br></br>
    <table width='98%' border='0' style='border:2px solid #B0C4DE'>
        <tr class='ohne_rahmen'>
            <td class='norm_text or'>
                <table border =0 style="border:1px solid #B0C4DE">
                    <tr>
                    <td colspan="2"><img border='0' src='images/companies/mrq.jpg'></td>
                    </tr>

                    <tr style="background-color:#B0C4DE">
                        <td colspan="2"><br>&nbsp;<span class="title">Welcome !</span>&nbsp;&nbsp;&nbsp;Please login</td>
                    </tr>

                    <tr >
                        <td class="unten_ohne">name:</td>
                        <td class="unten_ohne"><input type='text' name='user' autocomplete='off'></td>
                    </tr>

                    <tr>
                        <td >password:</td><td><input type='password' name='pw' autocomplete='off'></td>
                    </tr>

                    <tr style="background-color:#B0C4DE">
                        <td colspan="1" style='text-align:left; width:50%'>
                        &nbsp;
 <!--
                        <input type="button" class="button" value="registration" onclick="location.href='Regist.php'">
 -->
                        </td>
                        <td colspan="1" style='text-align:right; width:50%'>
                        <input type="button" class="button" value="login" onclick="submit();">&nbsp;
                        </td>
                    </tr>
                </table>

            </td>
            <td width='50px' class='norm_text or'>
                &nbsp;
            </td>
            <td class='norm_text or'>
            <p><center><strong>
                Software Licence Agreement for Marine Risk &amp; Quality (MRQ) Web based Programs
            </strong></center>

            <p>
                By using the login and using this software you shall be deemed to have accepted the terms and conditions set out below:

            <ul>
                <li>
                    MRQ is making this software available to you free of any cost or charges on the basis 'as-is',
                    without any express or implied warranties whatsoever.
                </li>
                <li>
                    MRQ shall use best reasonable efforts to ensure data safety and availability of the system at all times.
                    Necessary service times will be kept at a reasonable minimum.
                </li>
                <li>
                    You must not alter the software, user licence or installer in any way.
                </li>
                <li>
                    You acknowledge that Marine Risk &amp; Quality owns all associated intellectual
                    property rights relating to the software.
                </li>
                <li>
                    In no event will the authors, partners or contributors be held liable for any damages, claims or
                    other liabilities direct or indirect, arising from the use of this software.
                </li>
            </ul>

            <p><strong><center>
                This software licence is governed by and construed in accordance with the laws of Germany and
                you agree to submit to the exclusive jurisdiction of the courts in Bremen, Germany.
            </center></strong>

            </td>
        </tr>


        <TR>
            <TD class='impressum td_ohneRahmen' colspan='1' style='text-align:center;'>
                <a class='impressum td_ohneRahmen' onclick=javascript:window.open('Imprint.html','_blank','left=80,width=825,height=400,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');>Imprint</a> &nbsp;
                | &nbsp; <a class='impressum td_ohneRahmen' onclick=javascript:window.open('DataPrivacy.html','_blank','left=80,width=825,height=560,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');>Data Privacy</a>
            </TD>
            <TD class='norm_text or' colspan='2'>
                &nbsp;
            </TD>
        </TR>


    </table>

    </form>


<?php

//  if ($bLogInfoText == true)
    $sFile        = "";                                             // Buffer fuer Image File
    $sLoginImage1 = "images/Login.png";                             // heisst entweder so
    $sLoginImage2 = "images/Login.jpg";                             // oder so

    if (file_exists($sLoginImage1))                                 // File vorhanden ?
        $sFile = $sLoginImage1;                                     // File benennen
    elseif (file_exists($sLoginImage2))                             // File vorhanden ?
        $sFile = $sLoginImage2;                                     // File benennen

    if ($sFile != "")                                               // File vorhanden ?
    {
        echo "<table width='98%' border='0' style='border-spacing:0pt;'>\n";

        echo "<tr>\n";
        echo "<td class='ohne_rahmen text_norm' width='20%' > &nbsp; </td>\n";
        echo "<td class='ohne_rahmen' width='60%' align='center'><img src='". $sFile ."' width='70%' border='0'></td>\n";
        echo "<td class='ohne_rahmen text_norm' width='20%' > &nbsp; </td>\n";
        echo "</tr>\n";
    }
    else
    {
        echo "<table width='98%' border='0' style='border-spacing:0pt;'>\n";

//---
//- Logo Zeile 1
//---
        echo "<tr>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/CastorValiLogo2.png'                   width='50%' border='0'></a></td>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/BowlineDefenceNewLogoWeb.png'          width='45%' border='0'></a></td>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/PVI_logo_4c_CS-01.jpg'                 width='50%' border='0'></a></td>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/163105-SalamaFikira-Logo-Large.png'    width='40%' border='0'></a></td>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/SeagullLogo.png'                       width='45%' border='0'></a></td>\n";
        echo "</tr>\n";

//---
//- Logo Zeile 2
//---
        echo "<tr>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/SAS_Logo.png'                          width='45%' border='0'></a></td>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/ESC_GlobalSecurity_logo.png'           width='40%' border='0'></a></td>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/MAST_Logo.png'                         width='30%' border='0'></a></td>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/EOS_Risk_Group_Logo.jpg'               width='60%' border='0'></a></td>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/DiaplousLogo.jpg'                      width='50%' border='0'></a></td>\n";
        echo "</tr>\n";

//---
//- Logo Zeile 3
//---
        echo "<tr>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/zeal-logo.jpg'                         width='45%' border='0'></a></td>\n";
//      echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/HRMC_Logo.jpg'                         width='45%' border='0'></a></td>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/Nico.png'                              width='60%' border='0'></a></td>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/LGS_LOGO.png'                          width='65%' border='0'></a></td>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'><a>  <img src='images/Securewest_Logo.jpg'                   width='55%' border='0'></a></td>\n";
        echo "<td class='ohne_rahmen' width='19.6%' align='center'></td>\n";
        echo "</tr>\n";
    }

?>

    </table>
</div>
</body>
</html>
<?php  } ?>
