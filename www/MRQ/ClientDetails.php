<?php

//---------------------------------------------------------------------------
//- Name    :   ClientDetails.php                                           -
//- Descript:   Aufbau der HTML Page fuer Client Details                    -
//- created :   ??.12.2012 - A. Bruckardt                                   -
//- change  :   19.08.2013 - B. Fischer                                     -
//-                 - Source Beautify                                       -
//-                 - ShareOfCommission in Tabelle zugefuegt                -
//-                 - SaveMe()              geaendert                       -
//-                 - DisplayFields()       geaendert                       -
//-              3.09.2013 - B. Fischer                                     -
//-                 - MRQ Bankdaten zugefuegt (Nur Reeder / Broker)         -
//-                 - DisplayFields()       geaendert                       -
//-                 - SaveMe()              geaendert                       -
//-              3.12.2013 - B. Fischer                                     -
//-                 - DisplayShareOfCommissions()       zugefuegt           -
//-                 - GetShareOfCommissions()           zugefuegt           -
//-                 - SelectShipOwner()                 zugefuegt           -
//-                 - GetShipOwner()                    zugefuegt           -
//-                 - DeleteCommission()                zugefuegt           -
//-                 - SaveMe()                          geaendert           -
//-              4.12.2013 - B. Fischer                                     -
//-                 - JS:AddCommission() + JS:CreateCdInputField() neu      -
//-             28.04.2014 - B. Fischer                                     -
//-                 - JS:UploadLogo()                   zugefuegt           -
//-                 - DisplayFields()                   geaendert           -
//-              7.05.2014 - B. Fischer                                     -
//-                 - CLIENT_LOGISTIC eingebunden                           -
//-                 - SaveMe()                          geaendert           -
//-                 - DisplayFields()                   geaendert           -
//-                 - SelectLogisticPort()              zugefuegt           -
//-              8.05.2014 - B. Fischer                                     -
//-                 - DisplayFields()                   geaendert           -
//-                 - SaveMe()                          geaendert           -
//-             27.05.2014 - B. Fischer                                     -
//-                 - DisplayShareOfCommissions()       geaendert           -
//-                     Es werden keine Felder mehr ausgegeben, sondern     -
//-                     lediglich ein Button zum Oeffnen einer neuen Seite  -
//-             29.07.2014 - B. Fischer                                     -
//-                 - VAT in Tabelle eingebunden                            -
//-                 - SaveMe()                          geaendert           -
//-                 - VAT zugefuegt. VAT + Bankcode keine Pflichtfelder mehr-
//-             17.09.2014 - B. Fischer                                     -
//-                 - Operations in Tabelle zugefuegt                       -
//-                 - SaveMe()                          geaendert           -
//-             18.09.2014 - B. Fischer                                     -
//-                 - Aufruf DisplayShareOfCommissions() im Edit Modus      -
//-                     deaktiviert                                         -
//-                 - JS:ClientDetails_isNumber() zugefuegt                 -
//-                 - DisplayFields()                   geaendert           -
//-             16.10.2014 - B. Fischer                                     -
//-                 - SaveMe()                          geaendert           -
//-              1.12.2014 - B. Fischer                                     -
//-                 - OfPreInvoice in Tabelle eingefuegt                    -
//-                 - DisplayFields()                   geaendert           -
//-                 - SaveMe()                          geaendert           -
//-                                                                         -
//-              7.01.2015 - B. Fischer                                     -
//-                 - Umstellung auf MySql                                  -
//-                                                                         -
//-              1.04.2015 - B. Fischer                                     -
//-                 - Bankdaten bei Neuanlage Reeder vorbelegen             -
//-             15.07.2015 - B. Fischer                                     -
//-                 - InvoiceTo in Tabelle eingebunden                      -
//-                 - SaveMe()                          geaendert           -
//-             28.07.2015 - B. Fischer                                     -
//-                 - Share of Commission bei SM entfernt                   -
//-                     OfPreInvoice + ShareOfCommission aus Tabelle entfernt-
//-                 - SaveMe()                          geaendert           -
//-                 - DisplayFields()                   geaendert           -
//-              2.11.2015 - B. Fischer                                     -
//-                 - DisplayFields()                   geaendert           -
//-             19.09.2016 - B. Fischer                                     -
//-                 - DisplayFields()                   geaendert           -
//-             16.12.2016 - B. Fischer                                     -
//-                 - Recipient in Tabelle zugefuegt                        -
//-                 - SaveMe()                          geaendert           -
//-             13.10.2017 - B. Fischer                                     -
//-                 - DisplayFields()                   geaendert           -
//-             18.01.2018 - B. Fischer                                     -
//-                 - PcaspDepot in Tabelle zugefuegt                       -
//-                 - SelectDepositPmsc()               zugefuegt           -
//-                 - DisplayFields()                   geaendert           -
//-                 - SaveMe()                          geaendert           -
//-                 - GetDepotPmscName()                zugefuegt           -
//-             24.01.2018 - B. Fischer                                     -
//-                 - WithoutPmsc in Reeder Tabelle eingebunden             -
//-                 - DisplayFields()                   geaendert           -
//-                 - SaveMe()                          geaendert           -
//-             10.07.2018 - B. Fischer                                     -
//-                 - SetClientReeder2Db()              zugefuegt           -
//-                 - SaveMe()                          geaendert           -
//-             21.09.2018 - B. Fischer                                     -
//-                 - MRQ Bankdaten geaendert (Neue Bank)                   -
//-             16.04.2019 - B. Fischer                                     -
//-                 - MrqBankaddress bei Neu Anlage vorbelegt               -
//-                 - Mobile, Bankname, Bankaddress, Account, Bankcode,     -
//-                     SWIFT + IBAN keine Pflichtfelder mehr               -
//-             25.06.2019 - B. Fischer                                     -
//-                 - Westafrica + IndianOcean in Tabelle eingebunden       -
//-                 - DisplayFields()                   geaendert           -
//-                 - SaveMe()                          geaendert           -
//-              9.09.2019 - B. Fischer                                     -
//-                 - DisplayShareOfCommissions()       geaendert           -
//-              8.10.2019 - B. Fischer                                     -
//-                 - DisplayFields()                   geaendert           -
//-              2.06.2020 - B. Fischer                                     -
//-                 - DisplayFields()                   geaendert           -
//-              5.06.2020 - B. Fischer                                     -
//-                 - DisplayFields()                   geaendert           -
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
DisplayFields();
DeleteCommission();
DisplayShareOfCommissions();
GetDepotPmscName();
GetShareOfCommissions();
GetShipOwner();
SaveMe();
SelectDepositPmsc();
SelectLogisticPort();
SelectShipOwner();
SetClientReeder2Db();
*/

require_once('lib/constant.php');                                   // Datenbankverbindung aufbauen
require_once('lib/wuerth.php');                                     // Lib Funktionen
require_once('lib/functions.php');

// ShowGET();
// ShowPOST();

$bSqlExecAUS = false;                                               // speichern der Datensaetze (Global)


//---
//- Vars belegen
//---
$nUID           = $_SESSION['UID'];                                 // User ID
$aBerechtigung  = $_SESSION['Auth'];                                // Berechtigungsarray
$nMenuID        = $_GET['B'];                                       // MenuID
$nBerID         = -1;                                               // BerechtigungsID
$sTitle         = "Client Details";                                 // Formulartitel - wird unten geaendert
$sName          = "ClientDetails";                                  // Name HTML Funktion
$sHelpFile      = "ClientDetails";                                  // Hilfedatei
$sLogTable      = "ClientDetails";                                  // Logfile Tabelle
$sJSFileName    = "ClientDetails";                                  // JavaScript File
$sOriginalFile  = basename(__FILE__);                               // Original Filename
$sMode          = $_GET["mode"];                                    // Modus uebernehmen
$nDsnr          = $_GET['key'];                                     // Client ID
$sListe         = $_GET['lst'];                                     // zugehoeriges Listenformular von dem der Aufruf stammt
$sRoleID        = $_GET['r'];                                       // zugehoerige Rolle A (Reeder), B (Broker) oder C (PMSC)
$sMsg           = "";                                               // Fehlertext
$nFilter        = 0;                                                // Filterwert
$nDefIdx        = 1;                                                // Default Index


if (($sRoleID == CLIENT_REEDER) ||
    ($sRoleID == CLIENT_BROKER))
{
// Achtung: die folgenden Bezeichner gibt es so oder aehnlich auch in SaveMe(...)
    $aColumnheader  = ["No", "Company Name", "Zip Code", "Zip Code / Town", "Street / Number", "No.", "Country", "Contact Person", "Phone", "Mobile", "eMail", "Westafrica", "Indian Ocean", "Operations", "Send invoices to", "Company Logo", "Without PMSC", "activated", "Bank", "Bankname", "Bankaddress", "Account", "Bankcode", "SWIFT", "IBAN", "MrqBankDaten", "MRQ Bankname", "MRQ Bankaddress", "MRQ Account", "MRQ Bankcode", "MRQ SWIFT", "MRQ IBAN", "VAT"];
// Beachte die besondere Behandlung von TelNr und TelNr2 in DisplayFields(...) und SaveMe(...)
    $aDbFields      = ["LfdNr", "Name", "ZipCode", "Town", "Street", "HouseNo", "Country", "Contact", "TelNr", "TelNr2", "Email", "Westafrica", "IndianOcean", "Operations", "InvoiceTo", "ImageFile", "WithoutPmsc", "activated", "Bank", "Bankname", "Bankaddress", "Account", "Bankcode", "SWIFT", "IBAN", "MrqBankDaten", "MrqBankname", "MrqBankaddress", "MrqAccount", "MrqBankcode", "MrqSWIFT", "MrqIBAN", "VAT"];
    $aMandatory     = ["Name", "ZipCode", "Town", "Street", "HouseNo", "Country", "Contact", "TelNrNo", "Email", "Operations", "InvoiceTo", "Bank", "MrqBankDaten", "MrqBankname", "MrqBankaddress", "MrqAccount", "MrqBankcode", "MrqSWIFT", "MrqIBAN"];
}
elseif ($sRoleID == CLIENT_LOGISTIC)
{
// Achtung: die folgenden Bezeichner gibt es so oder aehnlich auch in SaveMe(...)
    $aColumnheader  = ["No", "Company Name", "Zip Code", "Zip Code / Town", "Street / Number", "No.", "Country", "Contact Person", "Phone", "Mobile", "eMail", "Westafrica", "Indian Ocean", "Operations", "Send invoice to", "Company Logo", "activated", "Bank", "Bankname", "Bankaddress", "Account", "Bankcode", "SWIFT", "IBAN", "VAT"];
// Beachte die besondere Behandlung von TelNr und TelNr2 in DisplayFields(...) und SaveMe(...)
    $aDbFields      = ["LfdNr", "Name", "ZipCode", "Town", "Street", "HouseNo", "Country", "Contact", "TelNr", "TelNr2", "Email", "Westafrica", "IndianOcean", "Operations", "InvoiceTo", "ImageFile", "activated", "Bank", "Bankname", "Bankaddress", "Account", "Bankcode", "SWIFT", "IBAN", "VAT"];
    $aMandatory     = ["Name", "ZipCode", "Town", "Street", "HouseNo", "Country", "Contact", "TelNrNo", "Email", "Operations", "InvoiceTo", "Bank"];
}
else
{
// Achtung: die folgenden Bezeichner gibt es so oder aehnlich auch in SaveMe(...)
    $aColumnheader  = ["No", "Company Name", "Zip Code", "Zip Code / Town", "Street / Number", "No.", "Country", "Contact Person", "Phone", 'Mobile', "eMail", "Westafrica", "Indian Ocean", "Operations", "Send invoice to", "Company Logo", "activated", "Recipient", "PCASP Depot for", "Bank", "Bankname", "Bankaddress", "Account", "Bankcode", "SWIFT", "IBAN", "VAT"];
// Beachte die besondere Behandlung von TelNr und TelNr2 in DisplayFields(...) und SaveMe(...)
    $aDbFields      = ["LfdNr", "Name", "ZipCode", "Town", "Street", "HouseNo", "Country", "Contact", "TelNr", 'TelNr2', "Email", "Westafrica", "IndianOcean", "Operations", "InvoiceTo", "ImageFile", "activated", "Recipient", "PcaspDepot", "Bank", "Bankname", "Bankaddress", "Account", "Bankcode", "SWIFT", "IBAN", "VAT"];
    $aMandatory     = ["Name", "ZipCode", "Town", "Street", "HouseNo", "Country", "Contact", "TelNrNo", "Email", "Operations", "InvoiceTo", "Bank"];
}


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
    die("Not authorized to use!!");


//---
//- Titel anpassen an die Role
//---
switch ($sRoleID)
{
    case CLIENT_REEDER:
        $sTitle = "Ship Manager's Details";
        break;

    case CLIENT_BROKER:
        $sTitle = "Broker's Details";
        break;

    case CLIENT_PMSC:
        $sTitle = "PMSC's Details";
        break;

    case CLIENT_LOGISTIC:
        $sTitle = "Logistic's Details";
        break;
} // switch RoleID


//---
//- Mode Auswerten
//---
$sMode == "edit" ?  $bReadOnly = false : $bReadOnly = true;         // Edit Modus ?

if ($sMode == "save")                                               // Save Modus?
{
    $nDsnr = SaveMe($_POST, $nDsnr, $sRoleID, $nUID, $sLogTable);   // Aenderungen speichern
    // Hierdurch wird die aufrufende Liste aktualisiert und zeigt Aenderungen sofort an
    //  $sBodyFunction = "<BODY style='background-color:". $sBgColor .";' onload=\"RefreshOpener();\">";

    if ($sBgColor2 != "")
        $sBodyFunction =  "<body style='background:linear-gradient(". $sBgColor .", ". $sBgColor2 .") no-repeat; background-size: 100% auto; min-height: 100%;' onload=\"RefreshOpener();\">\n";
    else
        $sBodyFunction =  "<body style='background-color:". $sBgColor .";' onload=\"RefreshOpener();\">\n";

}
else
    $sBodyFunction = '';


//---
//- JavaScript
//---
$sJs =  "

            var nLfdCdLine = 2;

            function RefreshOpener()                                // aufrufende Liste aktualisieren!
            {
                var form = window.opener.document.cc;
//              form.action='".$sListe."?B=". $nMenuID ."&key=". $nDsnr ."&m=1';
//              form.submit();
// Achtung - eine evtl Sortierung wird nicht beibehalten, falls keine Vorkehrungen dafuer getroffen sind!
//              window.opener.document.cc.action='". $sListe ."?B=". $nMenuID ."&key=". $nDsnr ."&m=1';
//              window.opener.document.cc.submit();
            } // RefreshOpener()


            function SubmitClientDetails(mode)
            {
                document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&lst=". $sListe ."&r=". $sRoleID ."&key=". $nDsnr ."&mode='+mode;
                document.data.submit();
            } // SubmitBoarding


            function funClientDetails(mode)
            {
                switch (mode)
                {
                    case 'close':
                        window.close();
                        break;

                    case 'cancel':
                        document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&lst=". $sListe ."&r=". $sRoleID ."&key=". $nDsnr ."';
                        document.data.submit();
                        break;

                    case 'save':
                        SaveClientDetails('". $sRoleID ."', '". $nDsnr ."', '".json_encode($aMandatory, JSON_THROW_ON_ERROR)."');
                        break;

                    case 'edit':
                        document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&lst=". $sListe ."&r=". $sRoleID ."&key=". $nDsnr ."&mode=edit';
                        document.data.submit();
                        break;

                    case 'new':
                        document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&lst=". $sListe ."&r=". $sRoleID ."&key=0&mode=edit';
                        document.data.submit();
                        break;
                } // switch
            } // funClientDetails()


            function UploadLogo(nKey)
            {
                var width   = 750;
                var height  = 280;
                var left    = (screen.width  - width) / 2;
                var top     = (screen.height - height) / 2;

                return window.open('SimpleUpload.php?B=". $nMenuID ."&lst=". $sOriginalFile ."&ro=". $sRoleID ."&key='+nKey+'&filekat=CompanyLogo', '_blank', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,dependent=no,resizable=no,');
            } // UploadLogo()

        ";


//---
//- HTML Start Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);    // HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, $sBodyFunction, $nDsnr, '', '', '', $sJSFileName);  // HTML Body aufbauen (lib)


//---
//- DB Daten bereitstellen
//---
if ($nDsnr > 0)
{
    $sSql   =   "   SELECT      *
                                , DATE_FORMAT(lc.created, '%d %m %Y')   AS  created
                                , DATE_FORMAT(lc.activated, '%d.%m.%Y') AS  activated
                                , DATE_FORMAT(lc.changed, '%d %m %Y')   AS  changed
                                , lu_crea.UserName                      AS  creator
                                , lu_acti.UserName                      AS  activator
                                , lu_chng.UserName                      AS  changer
                    FROM        lov_clients                             AS  lc
                    LEFT JOIN   lov_user                                AS  lu_crea ON  lu_crea.User_ID = lc.createdBy
                    LEFT JOIN   lov_user                                AS  lu_acti ON  lu_acti.User_ID = lc.activatedBy
                    LEFT JOIN   lov_user                                AS  lu_chng ON  lu_chng.User_ID = lc.changedBy
                    WHERE ID    =   ". $nDsnr ."
                ;";
    //ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aDbData    = $db->GetDBAssoc($sSql);
    unset($db);
}
else                                                                // leere Felder bei Neuanlage
{
    //$aDbData[$nDefIdx] = array('', '', '', '', '', '', '', '', '');
    $aDbData[$nDefIdx] = [];

    if (($sRoleID == CLIENT_REEDER) &&
        ($sMode == "edit"))
    {
        //ProtocN("ClientDetails: Bankdaten vorbelegen - sRoleID", $sRoleID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $aDbData[$nDefIdx]['MrqBankname']       = "Ostfriesische Volksbank eG, Germany";    // "Bankhaus Neelmeyer AG";
        $aDbData[$nDefIdx]['MrqBankaddress']    = "Mühlenstraße 6-12, 26789 Leer";          // "Am Markt 14-16, 28195 Bremen";
        $aDbData[$nDefIdx]['MrqAccount']        = "0033496000";                             // "1000741098";
        $aDbData[$nDefIdx]['MrqBankcode']       = "28590075";                               // "29020000";
        $aDbData[$nDefIdx]['MrqSWIFT']          = "GENODEF1LER";                            // "NEELDE22";
        $aDbData[$nDefIdx]['MrqIBAN']           = "DE31285900750033496031";                 // "DE89290200001000741098";
    }
}


//---
//- Eigener Daten-/Tabellenbereich
//---
DisplayFields($aBerechtigung, $sMode, $nDsnr, $aDbData, $aDbFields, $aColumnheader, $bReadOnly, $sOriginalFile, $sRoleID);

if (($sRoleID == CLIENT_PMSC) &&
    ($sMode != "edit"))
    DisplayShareOfCommissions($nDsnr, $sRoleID, $nMenuID, $bReadOnly, $aDbData[$nDefIdx]['ShareOfCommission']);


//---
//- HTML End Bereich erzeugen
//---
HtmlTabHeaderFoot($sName);

// Hinweis auf mandatory fields
echo "<span class='MandantoryField'>* = Mandatory fields</span>";
HtmlMakeInputField("key", "hidden", "", $nDsnr, true);              // ID merken (???)

HtmlBodyFoot($sName);                                               // Body Ende
HtmlFoot($sName);                                                   // HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name        :   DisplayFields                                           -
//- Descript    :   Tabelle mit Inputfelder fuer Programm Konfiguration     -
//-                 HTML Dialog erzeugen                                    -
//- Args        :   (array)  $sBerechtigung - Berechtigungen                -
//-                 (string) $sMode         - Modus (z.B. Edit)             -
//-                 (int)    $nDsnr         - Datensatznummer               -
//-                 (array)  $aDbData       - Datenbank Array               -
//-                 (array)  $aDbFields     - Datenbank Felder              -
//-                 (array)  $aColumnheader - Tabellenfelder                -
//-                 (bool)   $bReadOnly     - Nur Lesemodus (schreibgesch.) -
//-                 (string) $sOriginalFile - dieser Filename hier          -
//- Ret-Values  :   keine (void)                                            -
//- created     :   ??.12.2012 - A. Bruckardt                               -
//- change      :   19.08.2013 - B. Fischer                                 -
//-                     - case "ShareOfCommission"  zugefuegt               -
//-                  3.09.2013 - B. Fischer                                 -
//-                     - case "MrqBankDaten" zugefuegt                     -
//-                 28.04.2014 - B. Fischer                                 -
//-                     - case "ImageFile" - Button fuer Upload Logo zugef. -
//-                  7.05.2014 - B. Fischer                                 -
//-                     - case "Port" zugefuegt                             -
//-                  8.05.2014 - B. Fischer                                 -
//-                     - case "Port" wieder entfernt                       -
//-                 29.07.2014 - B. Fischer                                 -
//-                     - VAT zugefuegt. VAT + Bankcode keine Pflichtfelder -
//-                 18.09.2014 - B. Fischer                                 -
//-                     - Account + MrqAccount nur noch nummerisch          -
//-                  1.12.2014 - B. Fischer                                 -
//-                     - case OfPreInvoice zugefuegt                       -
//-                 28.07.2015 - B. Fischer                                 -
//-                     - case OfPreInvoice + ShareOfCommission entfernt    -
//-                  2.11.2015 - B. Fischer                                 -
//-                     - Feld InvoiceTo auf 160 Stellen erweitert          -
//-                 19.09.2016 - B. Fischer                                 -
//-                     - split() gegen preg_split() ausgetauscht           -
//-                 13.10.2017 - B. Fischer                                 -
//-                     - eMail Laenge von 159 auf 195 Zeichen erhoeht      -
//-                 18.01.2018 - B. Fischer                                 -
//-                     - case PcaspDepot zugefuegt                         -
//-                     - SelectDepositPmsc() eingebunden                   -
//-                     - GetDepotPmscName() eingebunden                    -
//-                 24.01.2018 - B. Fischer                                 -
//-                     - case WithoutPmsc zugefuegt                        -
//-                 25.06.2019 - B. Fischer                                 -
//-                     - Westafrica + IndianOcean zugefuegt                -
//-                  8.10.2019 - B. Fischer                                 -
//-                     - ZipCode auf 15 Chars erhoeht                      -
//-                  2.06.2020 - B. Fischer                                 -
//-                     - eMail Laenge auf 250 Zeichen erhoeht              -
//-                  5.06.2020 - B. Fischer                                 -
//-                     - eMail Laenge auf 250 Zeichen erhoeht              -
//---------------------------------------------------------------------------

function DisplayFields($aBerechtigung, $sMode, $nDsnr, $aDbData, $aDbFields, $aColumnheader, $bReadOnly, $sOriginalFile, $sRoleID)
{
    global $nPostCurrency;
    global $position;
    $nMaxCol        = 5;
    $nLabelColumn   = 2;
    $nTabIndex      = 0;

    //DebugArray($aDbData, "ClientDetails - ". __FUNCTION__ ." - ". __LINE__ ." - aDbData", DEBUG_LOGFILE); // Debugausgabe des Arrays

    HtmlSubTableStart($nMaxCol, "table_ohneRahmen");                // Neue Tabelle
    HtmlEmptyTabColums($nMaxCol, "table_ohneRahmen");

    $nZeile         = 0;

    foreach($aDbData as $nDbKey => $aDbEntry)
    {
        foreach ($aDbFields as $nKey => $sFn)
        {
            $sText      = "";                                       // Ausgabetext
            $sStyle2    = "";                                       // Style
            $sInputAdd  = "";                                       // checked loschen
            $sJs        = "";
            $bDontShow  = false;
            $nTabs      = 3;
            $sType      = "text";
            $sChk       = "";
            $sText      = $aDbEntry[$sFn];
            $nShowArt   = $bReadOnly ? 0 : 1;
            $bMandatory = true;                                     // alles Pflichtfelder ausser Company Logo + activated

            switch ($sFn)                                           // Auswerten den Feldnamens
            {
                case "LfdNr":                                       // wird automatisch ermittelt
                    $nShowArt   = 0;
                    $bMandatory = false;                            // ist eh' nicht aenderbar
                    $sInputAdd = "size='10' maxlength='8'";
                    $sText      = $aDbEntry['role'] . $sText;
                    break;

                case "ZipCode":                                     // wird zusammen mit 'Town' gesetzt
                case "HouseNo":                                     // wird zusammen mit 'Street' gesetzt
                    // ACHTUNG - suche hier die o.g. Literale fuer Aenderungen
                    continue 2;
                    break;

                case "Town":
                case "Street":
                case "Contact":
                    $sInputAdd = "size='90' maxlength='80'";
                    break;

                case "Bankaddress":
                    $sInputAdd = "size='90' maxlength='80'";
                    $bMandatory = false;
                    break;

                case "Name":
                    $bMandatory = true;

                case "Bankname":
                    $sText      = htmlentities((string) $sText);
                    $sInputAdd  = "size='90' maxlength='80'";
                    $bMandatory = false;
                    break;

                case "Commission":
                    $bDontShow = true;                              // das ist bloss ein Zeilentrenner
                    $sText = "Part Payment";
                    $bBoldText = true;
                    break;

                case "Bank":
                case "MrqBankDaten":
                    $bDontShow = true;                              // das ist bloss ein Zeilentrenner
                    break;

                case "activated":
                case "ImageFile":
                case "Bankcode":
                case "VAT":
                case "Recipient":
                case "WithoutPmsc":
                case "TelNr2":
                case "Account":
                case "Bankcode":
                case "SWIFT":
                case "IBAN":
                case "Westafrica":
                case "IndianOcean":
                    $bMandatory = false;
                    break;

                case "PcaspDepot":
                    $sInputAdd = "size='40' maxlength='80'";
                    $bMandatory = false;
                    break;

                case "Email":
                    $sInputAdd = "size='90' maxlength='350'";
                    break;

                case "InvoiceTo":
                    $sInputAdd = "size='90' maxlength='1024'";
                    break;

                default:
                    $sInputAdd = "size='40' maxlength='40'";
                    break;
            } // switch

            if ($bDontShow)
            {
                if ($bBoldText == true)
                {
                    HtmlTrOpen();                                   // TR oeffnen
                    HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15); // Leerzeile ausgeben (Abstand)
                    HtmlMakeLabel($sText, 'ohne_rahmen text_bold', '', $nMaxCol);
                    HtmlTrClose();                                  // TR schliessen
                }
                else
                    HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15); // Leerzeile ausgeben (Abstand)
            }
            else
            {
                HtmlTrOpen();                                       // TR oeffnen
                HtmlMakeLabel($aColumnheader[$nKey].":", 'ohne_rahmen text_norm', '', $nLabelColumn, $bMandatory);

                switch ($sFn)
                {
                    case "Account":
                    case "MrqAccount":
                        HtmlMakeInputField($sFn, $sType, "", $sText, $nShowArt == 0, "text-align:left;", "tabindex='". ++$nTabIndex ."'".$sInputAdd, "onchange=\"javascript:ClientDetails_isNumber(this);\"", $nTabs, 'class=td_ohneRahmen');
                        break;

                    case "activated":
                        echo "<TD class='td_ohneRahmen text_norm' align=left colspan='". $nTabs ."'>\n";

                        if ($nShowArt == 0)                         // nur Anzeige
                        {
                            $sImg = ($sText == '') ? 'nok.jpg' : 'ok.jpg';
                            echo "<img src=\"images/". $sImg ."\" border='0'>\n";
                        }
                        else
                        {
                            $sChk = $sText == '' ? '' : ' checked';

                            if ($sChk == '' && $nDsnr == 0 && $position == 'admin') // Admin gibt bei der Neuanlage sofort frei - oder nicht
                                $sChk = ' checked';

                            echo "<INPUT type='checkbox' name='". $sFn ."' id='". $sFn ."' value='". $sText ."' ". $sChk .">\n";
                        }

                        $sTmp = $aDbEntry['activator'] ?? '';

                        if ($sTmp != '')
                            echo "&nbsp;&nbsp;". $sText ." by ". $sTmp ."";

                        echo "</TD>\n";
                        break;

                    case "Westafrica":
                        echo "<TD class='td_ohneRahmen text_norm' align=left colspan='". $nTabs ."'>\n";

                        if ($nShowArt == 0)                         // nur Anzeige
                        {
                            $sImg = ($sText == 0) ? 'nok.jpg' : 'ok.jpg';
                            echo "<img src=\"images/". $sImg ."\" border='0'>\n";
                        }
                        else
                        {
                            $sChk = $sText == 0 ? '' : ' checked';

                            if ($sChk == '' && $nDsnr == 0)         //
                                $sChk = ' checked';

                            echo "<INPUT type='checkbox' name='". $sFn ."' id='". $sFn ."' value='". $sText ."' ". $sChk .">\n";
                        }

                        echo "</TD>\n";
                        break;

                    case "IndianOcean":
                        echo "<TD class='td_ohneRahmen text_norm' align=left colspan='". $nTabs ."'>\n";

                        if ($nShowArt == 0)                         // nur Anzeige
                        {
                            $sImg = ($sText == 0) ? 'nok.jpg' : 'ok.jpg';
                            echo "<img src=\"images/". $sImg ."\" border='0'>\n";
                        }
                        else
                        {
                            $sChk = $sText == 0 ? '' : ' checked';

                            if ($sChk == '' && $nDsnr == 0)         //
                                $sChk = ' checked';

                            echo "<INPUT type='checkbox' name='". $sFn ."' id='". $sFn ."' value='". $sText ."' ". $sChk .">\n";
                        }

                        echo "</TD>\n";
                        break;

                    case "WithoutPmsc":
                        echo "<TD class='td_ohneRahmen text_norm' align=left colspan='". $nTabs ."'>\n";

                        if ($nShowArt == 0)                         // nur Anzeige
                        {
                            $sImg = ($sText == 1) ? 'ok.jpg' : 'nok.jpg';
                            echo "<img src=\"images/". $sImg ."\" border='0'>\n";
                        }
                        else
                        {
                            $sChk = $sText == 1 ? ' checked' : "";
                            echo "<INPUT type='checkbox' name='". $sFn ."' id='". $sFn ."' value='". $sText ."' ". $sChk .">\n";
                        }

                        echo "</TD>\n";
                        break;

                    case "Street":                                  // 2 felder street + houseno
                        echo "<TD colspan='". $nTabs ."' class='td_ohneRahmen'>\n";
                        $bReadOnly ? $sReadOnly     = "readonly='readonly'"     : $sReadOnly = "";
                        $bReadOnly ? $sValueClass   .= " background_inactive"   : "";

                        $sInputAdd = "size='76' maxlength='76'";    // Street
                        $sInputAdd .= " tabindex='". ++$nTabIndex ."'";
                        echo "  <INPUT ". $sReadOnly ." ". $sInputAdd ." class='". $sValueClass ."' style='text-align:left;' name='". $sFn ."' id='". $sFn ."' title='". $sText ."' type='". $sType ."' value=\"". $sText ."\" ". $sJs .">\n";

                        $sInputAdd = "size='10' maxlength='10'";    // House No
                        $sInputAdd .= " tabindex='". ++$nTabIndex ."'";
                        $sFName = 'HouseNo';
                        $sValue = $aDbEntry[$sFName];
                        echo "  <INPUT ". $sReadOnly ." ". $sInputAdd ." class='". $sValueClass ."' style='text-align:left;' name='". $sFName ."' id='". $sFName ."' title='". $sValue ."' type='". $sType ."' value='". $sValue ."'>\n";
                        echo "</TD>\n";
                        break;

                    case "TelNr2":
                    case "TelNr":                   // 3 Felder country code + city code + number
                                                    // die 3 Bestandteile einer TelNr sind in einem einzigen Feld enthalten, getrennt durch '/'
                                                    // wir stellen hier zunaechst sicher, dass die erwarteten Trennzeichen in ausreichender Anzahl vorhanden sind
                        $nlim = substr_count((string) $sText, '/');

                        for ($i = $nlim; $i < 2; $i++)  // wenn weniger als 2 delimiter '/' vorhanden sind, werden die fehlenden vorangestellt
                        {
                            $sText = '/' . $sText;
                        } // for


                        $aTel = preg_split('/[\/]+/', (string) $sText, -1, PREG_SPLIT_DELIM_CAPTURE);
                        echo "<TD colspan='". $nTabs ."' class='td_ohneRahmen'>\n";
                        $bReadOnly ? $sReadOnly     = "readonly='readonly'"     : $sReadOnly = "";
                        $bReadOnly ? $sValueClass   .= " background_inactive"   : "";

                        $sInputAdd = "size='8' maxlength='8'";      // country code
                        $sInputAdd .= " tabindex='". ++$nTabIndex ."'";
                        $sFName = $sFn . 'Co';
                        $sValue = $aTel[0];
                        echo "  <INPUT ". $sReadOnly ." ". $sInputAdd ." class='". $sValueClass ."' style='text-align:left;' name='". $sFName ."' id='". $sFName ."' title='". $sValue ."' type='". $sType ."' value='". $sValue ."'>\n";

                        $sInputAdd = "size='12' maxlength='12'";    // city code
                        $sInputAdd .= " tabindex='". ++$nTabIndex ."'";
                        $sFName = $sFn . 'Ci';
                        $sValue = $aTel[1];
                        echo "  <INPUT ". $sReadOnly ." ". $sInputAdd ." class='". $sValueClass ."' style='text-align:left;' name='". $sFName ."' id='". $sFName ."' title='". $sValue ."' type='". $sType ."' value='". $sValue ."'>\n";

                        $sInputAdd = "size='44' maxlength='44'";    // tel number
                        $sInputAdd .= " tabindex='". ++$nTabIndex ."'";
                        $sFName = $sFn . 'No';
                        $sValue = $aTel[2];
                        echo "  <INPUT ". $sReadOnly ." ". $sInputAdd ." class='". $sValueClass ."' style='text-align:left;' name='". $sFName ."' id='". $sFName ."' title='". $sValue ."' type='". $sType ."' value='". $sValue ."'>\n";
                        echo "</TD>\n";
                        break;

                    case "Town":                                    // 2 felder zip code + town
                        echo "<TD colspan='". $nTabs ."' class='td_ohneRahmen'>\n";
                        $bReadOnly ? $sReadOnly     = "readonly='readonly'"     : $sReadOnly = "";
                        $bReadOnly ? $sValueClass   .= " background_inactive"   : "";

                        $sInputAdd = "size='12' maxlength='15'";
                        $sInputAdd .= " tabindex='". ++$nTabIndex ."'";
                        $sFName = 'ZipCode';
                        $sValue = $aDbEntry[$sFName];
                        echo "  <INPUT ". $sReadOnly ." ". $sInputAdd ." class='$sValueClass' style='text-align:left;' name='". $sFName ."' id='". $sFName ."' title='". $sValue ."' type='". $sType ."' value='". $sValue ."'>\n";

                        $sInputAdd = "size='76' maxlength='76'";    // Town
                        $sInputAdd .= " tabindex='". ++$nTabIndex ."'";
                        echo "  <INPUT ". $sReadOnly ." ". $sInputAdd ." class='". $sValueClass ."' style='text-align:left;' name='". $sFn ."' id='". $sFn ."' title='". $sText ."' type='". $sType ."' value=\"". $sText ."\" ". $sJs .">\n";
                        echo "</TD>\n";
                        break;

                    case "ImageFile":
                        echo "<TD colspan='". $nTabs ."' class='td_ohneRahmen'>\n";
                        $sReadOnly = "readonly='readonly'";
                        $sValueClass .= " background_inactive";

                        $sFName = 'ImageFile';
                        $sValue = $aDbEntry[$sFName];
                        echo "  <INPUT ". $sReadOnly ." ". $sInputAdd ." class='$sValueClass' style='text-align:left;' name='". $sFName ."' id='". $sFName ."' title='". $sValue ."' type='". $sType ."' value='". $sValue ."'>\n";

                        if ($bReadOnly == true)
                            echo "<INPUT class='button_border' name='LogoUpload' id='LogoUpload' title='LogoUpload' type='button' value='Upload' onclick=\"javascript:UploadLogo('". $nDsnr ."');\">\n";

                        echo "</TD>\n";
                        break;

                    case "PcaspDepot":
                        if ($bReadOnly == false)
                            SelectDepositPmsc($aDbEntry['ID']);
                        else
                        {
                            $aPmscDepot = GetDepotPmscName($aDbEntry['ID']);
                            //DebugArray($aPmscDepot, "ClientDetails - ". __FUNCTION__ ." - ". __LINE__ ." - aPmscDepot", DEBUG_LOGFILE);   // Debugausgabe des Arrays

                            if ((is_countable($aPmscDepot) ? count($aPmscDepot) : 0) > 0)             // PMSC Depot vorhanden ?
                            {
                                foreach ($aPmscDepot AS $aPmscDepotEntry)
                                {
                                    HtmlMakeInputField("DepotPmsc",     "text",   "", $aPmscDepotEntry['Name'],         true, "text-align:left;", "tabindex='". ++$nTabIndex ."'".$sInputAdd, "", 3, "class='td_ohneRahmen'");
                                    HtmlMakeInputField("DepotPmscID[]", "hidden", "", $aPmscDepotEntry['LendPmscID'],   true, "", "", "", 1);
                                    HtmlTrClose();                  // TR Schliessen
                                    HtmlTrOpen();                   // TR Oeffnen
                                    HtmlLeerTd(2, "ohne_rahmen");   // Leere Tabs
                                } // foreach
                            }
                        }
                        break;

                    default:
                        HtmlMakeInputField($sFn, $sType, "", $sText, $nShowArt == 0, "text-align:left;", "tabindex='". ++$nTabIndex ."'".$sInputAdd, $sJs, $nTabs, 'class=td_ohneRahmen');
                        break;
                } // switch $sfN
                HtmlTrClose();                                      // TR Schliessen
            }
        } // foreach

        // created, created by, changed, changed by anzeigen
        $sText = '';
        $sTmp = $aDbEntry['created'] ?? '';

        if ($sTmp != '')
        {
            if (substr_count((string) $sTmp, ':') > 2)                       // Sekunden + Millisekunden weg
                $sTmp = substr((string) $sTmp, 0, strlen((string) $sTmp)-7);

            $sText .= 'Created ' .$sTmp;
            $sText .= ' by ' .$aDbEntry['creator'];
            $sText .= '.&nbsp;&nbsp;';                              // bisschen Abstand zu evtl naechsten Eintrag
        }

        $sTmp = $aDbEntry['changed'] ?? '';

        if ($sTmp != '')
        {
            if (substr_count((string) $sTmp, ':') > 2)                       // Sekunden + Millisekunden weg
                $sTmp = substr((string) $sTmp, 0, strlen((string) $sTmp)-7);

            $sText .= 'Last change ' .$sTmp;
            $sText .= ' by ' .$aDbEntry['changer'];
            $sText .= '.'; // Punkt ... ;-)
        }

        if ($sText != '')
        {
            HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);     // Leerzeile ausgeben (Abstand)
            HtmlTrOpen();                                           // TR oeffnen
            echo "<TD class='td_ohneRahmen text_norm' align=left colspan='". $nMaxCol ."'>". $sText ."</TD>\n";
            HtmlTrClose();                                          // TR Schliessen
        }
    } // foreach

    HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);             // Leerzeile ausgeben (Abstand)
    HtmlSubTableEnd();                                              // Tabelle beenden
} // DisplayFields()


//---------------------------------------------------------------------------
//- Name        :   DeleteCommission                                        -
//- Descript    :   Commission Eintrag aus DB loeschen                      -
//- Args        :   (int)    $nSoKey        - DB ID                         -
//- Ret-Values  :   keine (void)                                            -
//- created     :    3.12.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function DeleteCommission($nSoKey)
{
    global $bSqlExecAUS;

    $sSql = "DELETE FROM PmscShareOfCommission WHERE ID = ". $nSoKey .";";
    //ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($bSqlExecAUS == false)
    {
        $db         = new db();
        $aDbResult  = $db->execute($sSql);
        unset($db);
    }
} // DeleteCommission()


//---------------------------------------------------------------------------
//- Name        :   DisplayShareOfCommissions                               -
//- Descript    :   Tabelle mit Share Of Commissions anzeigen               -
//- Args        :   (int)    $nPmscId           - PMSC ID                   -
//-                 (string) $sRoleID           - Role                      -
//-                 (int)    $nMenuID           - Menu ID                   -
//-                 (bool)   $bReadOnly         - Readonly Flag             -
//-                 (int)    $nDefCommission    - Default Commission        -
//- Ret-Values  :   keine (void)                                            -
//- created     :    3.12.2013 - B. Fischer                                 -
//- change      :    9.09.2019 - B. Fischer                                 -
//-                     - Buttons Commission getrennt Westafrica / Indianocean-                                                     -
//---------------------------------------------------------------------------

function DisplayShareOfCommissions($nPmscId, $sRoleID, $nMenuID, $bReadOnly, $nDefCommission)
{
    $nDefIdx     = 1;                                               // Default Index
    $nWaIoRegion = -1;                                              // Region OFF
    $aSmReg      = GetPmscOceanRegionByClientId($nPmscId);          // Region vom Client aus DB lesen
    //DebugArray($aSmReg, "ClientDetails - ". __FUNCTION__ ." - ". __LINE__ ." - aSmReg", DEBUG_LOGFILE);   // Debugausgabe des Arrays

    if (($aSmReg[$nDefIdx]['Westafrica'] == 1) && ($aSmReg[$nDefIdx]['IndianOcean'] == 1))
        $nWaIoRegion = 0;
    elseif (($aSmReg[$nDefIdx]['Westafrica'] == 1) && ($aSmReg[$nDefIdx]['IndianOcean'] == 0))
        $nWaIoRegion = WESTAFRICA;
    elseif (($aSmReg[$nDefIdx]['Westafrica'] == 0) && ($aSmReg[$nDefIdx]['IndianOcean'] == 1))
        $nWaIoRegion = INDIANOCEAN;

    HtmlSubTableStart(4, "table_ohneRahmen");                       // Neue Tabelle
    HtmlEmptyTabColums(4, "table_ohneRahmen");                      // Tab formatieren
    HtmlTrOpen();                                                   // TR oeffnen

    if ($nWaIoRegion == WESTAFRICA)
    {
        HtmlMakeInputField("CommissionButtonWA", "button", "button_border", "Commissions Westafrica", true, "", "", "onclick=\"javascript:OpenShareOfCommission(this, '". $nMenuID ."', '". $sRoleID ."', '". $nPmscId ."', '". $nWaIoRegion ."');\"", 1, "class='ohne_rahmen'");
        HtmlLeerTd(1, "ohne_rahmen");                               // Leere Tabs
    }
    elseif ($nWaIoRegion == INDIANOCEAN)
    {
        HtmlMakeInputField("CommissionButtonIO", "button", "button_border", "Commissions Indian Ocean", true, "", "", "onclick=\"javascript:OpenShareOfCommission(this, '". $nMenuID ."', '". $sRoleID ."', '". $nPmscId ."', '". $nWaIoRegion ."');\"", 1, "class='ohne_rahmen'");
        HtmlLeerTd(1, "ohne_rahmen");                               // Leere Tabs
    }
    elseif ($nWaIoRegion == 0)                                      // Beide Regionen
    {
        HtmlMakeInputField("CommissionButtonWA", "button", "button_border", "Commissions Westafrica",   true, "", "", "onclick=\"javascript:OpenShareOfCommission(this, '". $nMenuID ."', '". $sRoleID ."', '". $nPmscId ."', '1');\"", 1, "class='ohne_rahmen'");
        HtmlMakeInputField("CommissionButtonIO", "button", "button_border", "Commissions Indian Ocean", true, "", "", "onclick=\"javascript:OpenShareOfCommission(this, '". $nMenuID ."', '". $sRoleID ."', '". $nPmscId ."', '2');\"", 1, "class='ohne_rahmen'");
    }

    HtmlLeerTd(2, "ohne_rahmen");                                   // Leere Tabs
    HtmlTrClose();                                                  // TR schliessen
    HtmlSubTableEnd();                                              // Tabelle beenden
} // DisplayShareOfCommissions()


//---------------------------------------------------------------------------
//- Name        :   DisplayShareOfCommissions                               -
//- Descript    :   Tabelle mit Share Of Commissions anzeigen               -
//- Args        :   (int)    $nPmscId           - PMSC ID                   -
//-                 (string) $sRoleID           - Role                      -
//-                 (bool)   $bReadOnly         - Readonly Flag             -
//-                 (int)    $nDefCommission    - Default Commission        -
//- Ret-Values  :   keine (void)                                            -
//- created     :    3.12.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function xDisplayShareOfCommissions($nPmscId, $sRoleID, $bReadOnly, $nDefCommission)
{
    $nSoID = null;
    $aJsSoName = [];
    $aJsSoId = [];
    global $nPostCurrency;
    $nMaxCol        = 4;
    $aUseShCommIds  = [];

    $aShComm = GetShareOfCommissions($nPmscId);
    //DebugArray($aShComm, "ClientDetails - ". __FUNCTION__ ." - ". __LINE__ ." - aShComm", DEBUG_LOGFILE); // Debugausgabe des Arrays

    foreach ($aShComm AS $aShCommEntry)
    {
        $aUseShCommIds[] = $aShCommEntry['SoID'];
    } // foreach

    $aSo = GetShipOwner($nSoID);
    foreach ($aSo AS $aSoEntry)
    {
        $aJsSoName[] = $aSoEntry['Name'];
        $aJsSoId[]   = $aSoEntry['ID'];
    } // foreach

    //DebugArray($aSo, "ClientDetails - ". __FUNCTION__ ." - ". __LINE__ ." - aSo", DEBUG_LOGFILE); // Debugausgabe des Arrays
    echo "<script type='text/javascript'> var aSoName = ". json_encode($aJsSoName, JSON_THROW_ON_ERROR) ."; </script>";
    echo "<script type='text/javascript'> var aSoId = ". json_encode($aJsSoId, JSON_THROW_ON_ERROR) ."; </script>";

    HtmlSubTableStart($nMaxCol, "table_ohneRahmen", "border:dotted black 1px;", "", "CommissionTab");
    HtmlEmptyTabColums($nMaxCol, "table_ohneRahmen");               // Spalten formatieren

    HtmlTrOpen();                                                   // TR oeffnen
    HtmlMakeLabel(\COMMISSION, "ohne_rahmen text_bold", "", $nMaxCol);
    HtmlTrClose();                                                  // TR schliessen


//---
//- Default Commission
//---
    HtmlTrOpen();                                                   // TR oeffnen
    HtmlMakeInputField("Def", "text", "", "Default", true, "width:100%", "", "", 2, "class='ohne_rahmen'");
    HtmlMakeInputField("ShareOfCommission", "text", "width_40px", myNumberFormat($nDefCommission, $nPostCurrency), $bReadOnly, "text-align:right;",  "", "", 1, "class='ohne_rahmen'", " %");

    if ($bReadOnly == false)
        HtmlMakeInputField("AddCommissionButton", "button", "width_40px button_border", "add", true, "", "", "onclick=\"javascript:AddCommission(this, '". ((is_countable($aShComm) ? count($aShComm) : 0) + 2) ."');\"", 1, "class='ohne_rahmen'");
    else
        HtmlLeerTd(($nMaxCol - 2), "ohne_rahmen");                  // Leere Tabs
    HtmlTrClose();                                                  // TR schliessen


//---
//- ShipOwner Commissions
//---
    foreach ($aShComm AS $aShCommEntry)
    {
        HtmlTrOpen();                                                   // TR oeffnen
        HtmlMakeInputField("SoId[". $aShCommEntry['ID'] ."]", "hidden", "", $aShCommEntry['SoID'], true, "", "", "", 1);
        if ($bReadOnly == true)
            HtmlMakeInputField("So[". $aShCommEntry['ID'] ."]", "text", "", $aShCommEntry['ShipOwnerName'], $bReadOnly, "width:100%", "", "", 2, "class='ohne_rahmen'");
        else
            SelectShipOwner($aSo, $aShCommEntry['ID'], $aShCommEntry['SoID'], $aUseShCommIds);
        HtmlMakeInputField("ShComm[". $aShCommEntry['ID'] ."]", "text", "width_40px", myNumberFormat($aShCommEntry['ShareOfCommission'], $nPostCurrency), $bReadOnly, "text-align:right;",  "", "", 1, "class='ohne_rahmen'", " %");
        HtmlLeerTd(($nMaxCol - 2), "ohne_rahmen");                  // Leere Tabs
        HtmlTrClose();                                              // TR schliessen
    } // foreach

    HtmlSubTableEnd();                                              // Tabelle beenden
} // xDisplayShareOfCommissions()


//---------------------------------------------------------------------------
//- Name        :   GetDepotPmscName                                        -
//- Descript    :   Depot PMSC Namen aus DB holen                           -
//- Args        :   (int)    $nPmscId       - PMSC ID                       -
//- Ret-Values  :   (array)  $aPmsc         - PMSC Daten Array              -
//- created     :   18.01.2018 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetDepotPmscName($nPmscId)
{
    $sSql = "   SELECT      pd.LendPmscID
                            , lc.Name
                FROM        PmscDeposit             AS  pd
                LEFT JOIN   lov_clients                 AS  lc  ON  lc.ID   = pd.LendPmscID
                WHERE       pd.StammPmscID = ". $nPmscId ."
            ;";
    $db     = new db();                                             // Neues DB Object
    $aPmsc  = $db->GetDBAssoc($sSql);                               // Query
    unset($db);                                                     // DB Object zerstoeren

    return $aPmsc;
} // GetDepotPmscName()


//---------------------------------------------------------------------------
//- Name        :   GetShareOfCommissions                                   -
//- Descript    :   Share Of Commissions aus DB lesen                       -
//- Args        :   (int)    $nPmscId           - PMSC ID                   -
//- Ret-Values  :   (array)  $aShComm           - Array mit Share Of Comm.  -
//- created     :    3.12.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetShareOfCommissions($nPmscId)
{
    $sSql       = " SELECT      psoc.*
                                , Name                  AS  ShipOwnerName
                    FROM        PmscShareOfCommission   AS  psoc
                    LEFT JOIN   lov_clients             AS  lc      ON lc.ID = psoc.SoID
                    WHERE       PmscID = ". $nPmscId ."
                ;";
    //ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db         = new db();
    $aShComm    = $db->GetDBAssoc($sSql);
    unset($db);

    return $aShComm;
} // GetShareOfCommissions()


//---------------------------------------------------------------------------
//- Name        :   GetShipOwner                                            -
//- Descript    :   Shipowner aus DB lesen                                  -
//- Args        :   (int)    $nSoID         - ShipOwner ID                  -
//- Ret-Values  :   (array)  $aSo           - Array mit Shipowner           -
//- created     :    3.12.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function GetShipOwner($nSoID)
{
    $sSql   =   "   SELECT      ID
                                , Name
                    FROM        lov_clients
                    WHERE       deleted IS NULL
                                AND activated IS NOT NULL
                                AND role = '" . CLIENT_REEDER . "'
                    ORDER BY    Name
                ;";
    //ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db  = new db();
    $aSo = $db->GetDBAssoc($sSql);
    unset($db);

    return $aSo;
} // GetShipOwner()


//---------------------------------------------------------------------------
//- Name        :   SaveMe                                                  -
//- Descript    :   Im HTML Formular erfasste Daten in DB Speichern         -
//- Args        :   (array)  $aPostData     - Daten aus Formular (POST)     -
//-                 (int)    $nDsnr         - Datensatznummer               -
//-                 (string) $sRoleID       - Role                          -
//-                 (int)    $nUID          - User ID                       -
//-                 (string) $sLogTable     - fuer Stammdatenprotokoll      -
//- Ret-Values  :   (bool) true = ok, false = Datenbankfehler               -
//- created     :   ??.12.2012 - B. Fischer                                 -
//- changes     :   19.08.2013 - B. Fischer                                 -
//-                     - $sShareOfCommission  zugefuegt                    -
//-                  3.09.2013 - B. Fischer                                 -
//-                     - MRQ Bankdaten zugefuegt                           -
//-                  3.12.2013 - B. Fischer                                 -
//-                     - Bereich PMSC Commissions speichern zugefuegt      -
//-                  7.05.2014 - B. Fischer                                 -
//-                     - Leere ShareOfCommission auf 0 gesetzt             -
//-                     - nPortId zugefuegt                                 -
//-                  8.05.2014 - B. Fischer                                 -
//-                     - nPortId wieder entfernt                           -
//-                 29.07.2014 - B. Fischer                                 -
//-                     - VAT zugefuegt                                     -
//-                 17.09.2014 - B. Fischer                                 -
//-                     - $sOperations zugefuegt                            -
//-                 16.10.2014 - B. Fischer                                 -
//-                     - MSSqlRealEscapeString() eingebunden               -
//-                  1.12.2014 - B. Fischer                                 -
//-                     - OfPreInvoice zugefuegt                            -
//-                 15.07.2015 - B. Fischer                                 -
//-                     - InvoiceTo zugefuegt                               -
//-                 28.07.2015 - B. Fischer                                 -
//-                     - OfPreInvoice +ShareOfCommission entfernt          -
//-                 16.12.2016 - B. Fischer                                 -
//-                     - $sRecipient  zugefuegt                            -
//-                 18.01.2018 - B. Fischer                                 -
//-                     - PmscDepot Daten speichern zugefuegt               -
//-                 24.01.2018 - B. Fischer                                 -
//-                     - $nWithoutPmsc zugefuegt                           -
//-                 10.07.2018 - B. Fischer                                 -
//-                     - SetClientReeder2Db() eingebunden                  -
//-                 25.06.2019 - B. Fischer                                 -
//-                     - Westafrica + IndianOcean zugefuegt                -
//---------------------------------------------------------------------------

function SaveMe($aPostData, $nDsnr, $sRoleID, $nUID, $sLogTable)
{
    $sShareOfCommission = null;
    $sOfPreInvoice = null;
    global $bSqlExecAUS;
    if ($bSqlExecAUS == true)
    {
        printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
        DebugArray($aPostData, "ClientDetails - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);   // Debugausgabe des Arrays
    }

    $sName              = MSSqlRealEscapeString(SecureInput($aPostData['Name']));
    $sSC                = SecureInput($aPostData['ShortCode']);
    $sTown              = MSSqlRealEscapeString(SecureInput($aPostData['Town']));
    $sZipCode           = SecureInput($aPostData['ZipCode']);
    $sStreet            = MSSqlRealEscapeString(SecureInput($aPostData['Street']));
    $sHouseNo           = SecureInput($aPostData['HouseNo']);
    $sCountry           = MSSqlRealEscapeString(SecureInput($aPostData['Country']));
    $sContact           = MSSqlRealEscapeString(SecureInput($aPostData['Contact']));
    $sEmail             = SecureInput($aPostData['Email']);
    $sOperations        = MSSqlRealEscapeString(SecureInput($aPostData['Operations']));
    $sInvoiceTo         = MSSqlRealEscapeString(SecureInput($aPostData['InvoiceTo']));
    $sLogo              = SecureInput($aPostData['ImageFile']);

    $sRecipient         = MSSqlRealEscapeString(SecureInput($aPostData['Recipient']));

    $sBankname          = MSSqlRealEscapeString(SecureInput($aPostData['Bankname']));
    $sBankaddress       = MSSqlRealEscapeString(SecureInput($aPostData['Bankaddress']));
    $sAccount           = SecureInput($aPostData['Account']);
    $sBankcode          = SecureInput($aPostData['Bankcode']);
    $sSWIFT             = SecureInput($aPostData['SWIFT']);
    $sIBAN              = SecureInput($aPostData['IBAN']);
    $sVAT               = SecureInput($aPostData['VAT']);

    $sMrqBankname       = MSSqlRealEscapeString(SecureInput($aPostData['MrqBankname']));
    $sMrqBankaddress    = MSSqlRealEscapeString(SecureInput($aPostData['MrqBankaddress']));
    $sMrqAccount        = SecureInput($aPostData['MrqAccount']);
    $sMrqBankcode       = SecureInput($aPostData['MrqBankcode']);
    $sMrqSWIFT          = SecureInput($aPostData['MrqSWIFT']);
    $sMrqIBAN           = SecureInput($aPostData['MrqIBAN']);

    $sTelNr             = trim(SecureInput($aPostData['TelNrCo']));     // Telefonummer zusammenbauen aus country code + city code + number
    $sTelNr             .= '/' . trim(SecureInput($aPostData['TelNrCi']));
    $sTelNr             .= '/' . trim(SecureInput($aPostData['TelNrNo']));

    $sTelNr2            = trim(SecureInput($aPostData['TelNr2Co']));    // Telefonummer 2 zusammenbauen aus country code + city code + number
    $sTelNr2            .= '/' . trim(SecureInput($aPostData['TelNr2Ci']));
    $sTelNr2            .= '/' . trim(SecureInput($aPostData['TelNr2No']));

    $nWithoutPmsc = isset($aPostData['WithoutPmsc']) ? 1 : 0;
    //ProtocN("ClientDetails: nWithoutPmsc", $nWithoutPmsc, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $nWestafrica = (isset($aPostData['Westafrica'])) ? 1 : 0;
    $nIndianOcean = (isset($aPostData['IndianOcean'])) ? 1 : 0;

    if ($nDsnr == 0)
    {
        // Lfd Nr im Nummernkreis A bestimmen (hoffentlich funkt niemand dazwischen)
        // Beachte: Als geloescht gekennzeichnete Daten werden hier mitgezaehlt ...
        // wir bekommen also evtl Luecken aber keinen Aerger wegen doppelter IDs
        $sSql       = "SELECT MAX(LfdNr) AS LfdNr FROM lov_clients WHERE role = '".$sRoleID."'";
        //ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db     = new db();
        $aData  = $db->GetDBAssoc($sSql);
        unset($db);

        $nLfdNr     = $aData[1]['LfdNr'];
        $nLfdNr++;

        $sSql = "   INSERT INTO lov_clients
                                        (   Name
                                            , role
                                            , LfdNr
                                            , ShortCode
                                            , Town
                                            , ZipCode
                                            , Street
                                            , HouseNo
                                            , Country
                                            , Contact
                                            , TelNr
                                            , TelNr2
                                            , Email
                                            , Westafrica
                                            , IndianOcean
                                            , Operations
                                            , InvoiceTo
                                            , ImageFile
                                            , Recipient
                                            , Bankname
                                            , Bankaddress
                                            , Account
                                            , Bankcode
                                            , SWIFT
                                            , IBAN
                                            , VAT
                                            , MrqBankname
                                            , MrqBankaddress
                                            , MrqAccount
                                            , MrqBankcode
                                            , MrqSWIFT
                                            , MrqIBAN
                                        /*  , ShareOfCommission
                                            , OfPreInvoice */
                                            , created
                                            , createdBy
                                            , WithoutPmsc
                                        )
                                VALUES  (   '". $sName ."'
                                            , '". $sRoleID ."'
                                            , ". $nLfdNr ."
                                            , '". $sSC ."'
                                            , '". $sTown ."'
                                            , '". $sZipCode ."'
                                            , '". $sStreet ."'
                                            , '". $sHouseNo ."'
                                            , '". $sCountry ."'
                                            , '". $sContact ."'
                                            , '". $sTelNr ."'
                                            , '". $sTelNr2 ."'
                                            , '". $sEmail ."'
                                            , ". $nWestafrica ."
                                            , ". $nIndianOcean ."
                                            , '". $sOperations ."'
                                            , '". $sInvoiceTo ."'
                                            , '". $sLogo ."'
                                            , '". $sRecipient ."'
                                            , '". $sBankname ."'
                                            , '". $sBankaddress ."'
                                            , '". $sAccount ."'
                                            , '". $sBankcode ."'
                                            , '". $sSWIFT ."'
                                            , '". $sIBAN ."'
                                            , '". $sVAT ."'
                                            , '". $sMrqBankname ."'
                                            , '". $sMrqBankaddress ."'
                                            , '". $sMrqAccount ."'
                                            , '". $sMrqBankcode ."'
                                            , '". $sMrqSWIFT ."'
                                            , '". $sMrqIBAN ."'
                                        /*  , ". $sShareOfCommission ."
                                            , ". $sOfPreInvoice ." */
                                            , CURRENT_TIMESTAMP
                                            , ". $nUID ."
                                            , ". $nWithoutPmsc ."
                                        )
                ;";
        //ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false)
        {
            $db         = new db();
            $aDbResult  = $db->execute($sSql);

            if ($aDbResult == false)
            {
                protoc("ClientDetails: Problems occurred when Execute", $sSql, "Err.log");
                protoc("ClientDetails: Problems occurred when saving <br>");
                unset($db);
                return 0;
            }

            $nDsnr  = $db->insert_id();
            unset($db);
            WriteStProt("Table: ". $sLogTable ." ". $sName ." created");
        }
        else
            ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    }
    else
    {
        // bisherigen Zustand lesen und merken
        $sSql       = "SELECT * FROM lov_clients WHERE ID = ". $nDsnr ."";
        //ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db     = new db();
        $aData  = $db->GetDBAssoc($sSql);
        unset($db);

        $aDataOld   = $aData[1];
        //DebugArray($aDataOld, "ClientDetails - SaveMe - aDataOld");

        $sSql = "   UPDATE  lov_clients
                    SET     Name                = '". $sName ."'
                            , ShortCode         = '". $sSC ."'
                            , Town              = '". $sTown ."'
                            , ZipCode           = '". $sZipCode ."'
                            , Street            = '". $sStreet ."'
                            , HouseNo           = '". $sHouseNo ."'
                            , Country           = '". $sCountry ."'
                            , Contact           = '". $sContact ."'
                            , TelNr             = '". $sTelNr ."'
                            , TelNr2            = '". $sTelNr2 ."'
                            , Email             = '". $sEmail ."'
                            , Westafrica        = ". $nWestafrica ."
                            , IndianOcean       = ". $nIndianOcean ."
                            , Operations        = '". $sOperations ."'
                            , InvoiceTo         = '". $sInvoiceTo ."'
                            , ImageFile         = '". $sLogo ."'
                            , Recipient         = '". $sRecipient ."'
                            , Bankname          = '". $sBankname ."'
                            , Bankaddress       = '". $sBankaddress ."'
                            , Account           = '". $sAccount ."'
                            , Bankcode          = '". $sBankcode ."'
                            , SWIFT             = '". $sSWIFT ."'
                            , IBAN              = '". $sIBAN ."'
                            , VAT               = '". $sVAT ."'
                            , MrqBankname       = '". $sMrqBankname ."'
                            , MrqBankaddress    = '". $sMrqBankaddress ."'
                            , MrqAccount        = '". $sMrqAccount ."'
                            , MrqBankcode       = '". $sMrqBankcode ."'
                            , MrqSWIFT          = '". $sMrqSWIFT ."'
                            , MrqIBAN           = '". $sMrqIBAN ."'
                        /*  , ShareOfCommission = ". $sShareOfCommission ."
                            , OfPreInvoice      = ". $sOfPreInvoice ." */
                            , changed           = CURRENT_TIMESTAMP
                            , changedBy         = ". $nUID ."
                            , WithoutPmsc       = ". $nWithoutPmsc ."
                    WHERE   ID=". $nDsnr .";
                ";

// neue Daten merken fuer spaeteren Vergleich
        $aDataNew = [];
        $aDataNew['Name']           = $sName;
//      $aDataNew['ShortCode']      = $sSC;
        $aDataNew['Town']           = $sTown;
        $aDataNew['ZipCode']        = $sZipCode;
        $aDataNew['Street']         = $sStreet;
        $aDataNew['HouseNo']        = $sHouseNo;
        $aDataNew['Country']        = $sCountry;
        $aDataNew['Contact']        = $sContact;
        $aDataNew['TelNr']          = $sTelNr;
        $aDataNew['TelNr2']         = $sTelNr2;
        $aDataNew['Email']          = $sEmail;
        $aDataNew['Operations']     = $sOperations;
        $aDataNew['InvoiceTo']      = $sInvoiceTo;
        $aDataNew['ImageFile']      = $sLogo;
        $aDataNew['Recipient']      = $sRecipient;

// Bankdaten
        $aDataNew['Bankname']       = $sBankname;
        $aDataNew['Bankaddress']    = $sBankaddress;
        $aDataNew['Account']        = $sAccount;
        $aDataNew['Bankcode']       = $sBankcode;
        $aDataNew['SWIFT']          = $sSWIFT;
        $aDataNew['IBAN']           = $sIBAN;
        $aDataNew['VAT']            = $sVAT;

// MRQ Bankdaten
        $aDataNew['MrqBankname']    = $sMrqBankname;
        $aDataNew['MrqBankaddress'] = $sMrqBankaddress;
        $aDataNew['MrqAccount']     = $sMrqAccount;
        $aDataNew['MrqBankcode']    = $sMrqBankcode;
        $aDataNew['MrqSWIFT']       = $sMrqSWIFT;
        $aDataNew['MrqIBAN']        = $sMrqIBAN;

        $aDataNew['ShareOfCommission'] = $sShareOfCommission;
        //DebugArray($aDataNew);

// dies sind die Labels fuer die Felder
        $aLabels = [];
        $aLabels['Name']            = 'Company Name';
        //$aLabels['ShortCode']     = $sSC;
        $aLabels['Town']            = 'Town';
        $aLabels['ZipCode']         = 'Zip Code';
        $aLabels['Street']          = 'Street';
        $aLabels['HouseNo']         = '(House) Number';
        $aLabels['Country']         = 'Country';
        $aLabels['Contact']         = 'Contact Person';
        $aLabels['TelNr']           = 'Phone';
        $aLabels['TelNr2']          = 'Mobile';
        $aLabels['Email']           = 'eMail';
        $aLabels['Operations']      = 'Operations';
        $aLabels['InvoiceTo']       = 'Send Invoice To';
        $aLabels['ImageFile']       = 'Company Logo';
        $aLabels['Recipient']       = 'Recipient';

// Bankdaten
        $aLabels['Bankname']        = 'Bankname';
        $aLabels['Bankaddress']     = 'Bankaddress';
        $aLabels['Account']         = 'Account';
        $aLabels['Bankcode']        = 'Bankcode';
        $aLabels['SWIFT']           = 'SWIFT';
        $aLabels['IBAN']            = 'IBAN';
        $aLabels['VAT']             = 'VAT';

// MRQ Bankdaten
        $aLabels['MrqBankname']     = 'MRQ Bankname';
        $aLabels['MrqBankaddress']  = 'MRQ Bankaddress';
        $aLabels['MrqAccount']      = 'MRQ Account';
        $aLabels['MrqBankcode']     = 'MRQ Bankcode';
        $aLabels['MrqSWIFT']        = 'MRQ SWIFT';
        $aLabels['MrqIBAN']         = 'MRQ IBAN';

        $aLabels['ShareOfCommission'] = 'ShareOfCommission';
        //ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        //DebugArray($aLabels, "ClientDetails - SaveMe - aLabels");

        if ($bSqlExecAUS == false)
        {
            $db         = new db();
            $aDbResult  = $db->execute($sSql);
            unset($db);

            if ($aDbResult == false)
            {
                protoc("ClientDetails: Problems occurred when Execute", $sSql, "Err.log");
                return 0;
            }

            WriteStProt("Table: ". $sLogTable ." ". $sName ." changed");

            foreach ($aDataNew AS $sKey => $sValue)                 // Details vergleichen und ggf. Unterschiede im Stammdatenprotokoll (?) vermerken
            {
                //printf("key=%s value=%s<br>\n", $sKey, $sValue);  // Debug Ausgabe

                if (trim($aDataNew[$sKey]) != trim($aDataOld[$sKey]))
                {
                    $sText = 'Client No ' . $aDataOld['role'] . $aDataOld['LfdNr'] . ' ' . $aDataOld['Name'] . ': ';
                    $sText .= $aLabels[$sKey] ?? $sKey;
                    $sText .= ' changed from "' . $aDataOld[$sKey] . '" to "' . $aDataNew[$sKey] . '"';
                    WriteStProt($sText);
                }
            } // foreach
        }
        else
            ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    }

    if (isset($aPostData['activated']))
        $sSql = "UPDATE lov_clients SET activated = CURRENT_TIMESTAMP, activatedBy = ". $nUID .", deleted = NULL WHERE activated IS NULL AND ID=". $nDsnr .";";
    else
        $sSql = "UPDATE lov_clients SET activated = NULL, activatedBy = NULL WHERE activated IS NOT NULL AND ID=". $nDsnr .";";

    //ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    if ($bSqlExecAUS == false)
    {
        $db         = new db();
        $aDbResult  = $db->execute($sSql);
        unset($db);

        if ($aDbResult == false)
        {
            protoc("ClientDetails: Problems occurred when Execute", $sSql, "Err.log");
            return 0;
        }
    }


//---
//- PMSC Commissions speichern
//---
    if ($sRoleID == CLIENT_PMSC)
    {
        $aUsedIds = [];

        if (isset($aPostData['So']))
        {
            foreach ($aPostData['So'] AS $nSoKey => $aSoEntry)
            {
                //printf("nSoKey=(%s), aSoEntry=(%s)<br>\n", $nSoKey, $aSoEntry);

                $sSqlTest    = "SELECT ID FROM PmscShareOfCommission WHERE ID = ". $nSoKey ."";
                $db = new db();
                $aDummy = $db->execute($sSqlTest);

                if ($db->num_rows() > 0)                            // Passenden Datenbankeintrag gefunden
                {
                    if ($aSoEntry == "")
                        DeleteCommission($nSoKey);
                    else
                    {
                        if (in_array($aSoEntry, $aUsedIds) == true)
                        {
                            DeleteCommission($nSoKey);
                            continue;
                        }
                        else
                        {
                            $aUsedIds[] = $aSoEntry;
                            //protoc("Id Merken", $aSoEntry);
                            //DebugArray($aUsedIds, "aUsedIds");

                            $sShareOfCommission = SecureInput(sqlPrepareNumber($aPostData['ShComm'][$nSoKey]));
                            //protoc("sShareOfCommission", $sShareOfCommission);
                            if ($sShareOfCommission == 'NULL')
                                $sShareOfCommission = 0;

                            $sSqlCom = "    UPDATE PmscShareOfCommission
                                            SET         PmscID              = ". $nDsnr ."
                                                        , SoID              = ". $aSoEntry ."
                                                        , ShareOfCommission = ". $sShareOfCommission ."
                                            WHERE       ID = ". $nSoKey ."
                                        ;";
                            //protoc("ClientDetails - SaveMe UPDATE: sSqlCom", $sSqlCom, DEBUG_LOGFILE);

                            if ($bSqlExecAUS == false)
                            {
                                if ($db->execute($sSqlCom) == false)
                                {
                                    protoc("ClientDetails: Problems occurred when Execute", $sSqlCom, "Err.log");
                                }
                            }
                        }
                    }
                }
                else                                                // ID existiert nicht
                {
                    $sShareOfCommission = SecureInput(sqlPrepareNumber($aPostData['ShComm'][$nSoKey]));

                    if (($aSoEntry != "") &&
                        ($sShareOfCommission > 0))
                    {
                        if (in_array($aSoEntry, $aUsedIds) == true)
                            continue;
                        else
                        {
                            $aUsedIds[] = $aSoEntry;

                            $sSqlCom = "    INSERT INTO PmscShareOfCommission
                                                            (
                                                                PmscID
                                                                , SoID
                                                                , ShareOfCommission
                                                            )
                                                    VALUES
                                                            (
                                                                ". $nDsnr ."
                                                                , ". $aSoEntry ."
                                                                , ". $sShareOfCommission ."
                                                            )
                                        ;";
                            //protoc("ClientDetails - SaveMe INSERT: sSqlCom", $sSqlCom, DEBUG_LOGFILE);

                            if ($bSqlExecAUS == false)
                            {
                                if ($db->execute($sSqlCom) == false)
                                {
                                    protoc("ClientDetails: Problems occurred when Execute", $sSqlCom, "Err.log");
                                }
                            }
                        }
                    }
                }

                unset($db);
            } // foreach
        }

        if (SetClientReeder2Db($nDsnr) == false)
            ProtocN("ClientDetails: Error set MyPmsc (PMSC ID)", $nDsnr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    }


//---
//- PCASP Depot speichern
//---
    //ProtocN("ClientDetails: nDsnr", $nDsnr, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    //ProtocN("ClientDetails: count aPostData['LendPmscID']", count($aPostData['LendPmscID']), false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    //DebugArray($aPostData['DepotPmscID'], "ClientDetails - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData['DepotPmscID']", DEBUG_LOGFILE);   // Debugausgabe des Arrays

    if ((is_countable($aPostData['DepotPmscID']) ? count($aPostData['DepotPmscID']) : 0) > 0)                       // Depot Daten vorhanden ?
    {
        $sSql = "DELETE FROM PmscDeposit WHERE StammPmscID = ". $nDsnr .";";
        //ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false)
        {
            $db         = new db();                                 // Neues DB Object
            $aDbResult  = $db->execute($sSql);                      // Query
            unset($db);                                             // DB Object zerstoeren
        }
        else
            ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        foreach ($aPostData['DepotPmscID'] AS $sDepotEntry)
        {
            if (SecureInput(sqlPrepareNumber($sDepotEntry, "0")) != 0)  // Leere uebergehen
            {
                $sSqlDepot = "  INSERT INTO PmscDeposit
                                                (
                                                    StammPmscID
                                                    , LendPmscID
                                                )
                                        VALUES
                                                (
                                                    ". $nDsnr ."
                                                    , ". SecureInput(sqlPrepareNumber($sDepotEntry, "0")) ."
                                                )
                            ;";
                //ProtocN("ClientDetails: sSqlDepot", $sSqlDepot, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if ($bSqlExecAUS == false)
                {
                    $db         = new db();                         // neues DB Object
                    $aDbResult  = $db->execute($sSqlDepot);         // Query
                    unset($db);                                     // DB Object zerstoeren

                    if ($aDbResult == false)                        // Query Fehler
                        protoc("ClientDetails: Problems occurred when Execute", $sSqlDepot, "Err.log");
                }
                else
                    ProtocN("ClientDetails: sSqlDepot", $sSqlDepot, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            }
        } // foreach
    }


    return $nDsnr;
} // SaveMe()


//---------------------------------------------------------------------------
//- Name        :   SelectDepositPmsc                                       -
//- Descript    :   Dropdown fuer Auswahl der PMSC                          -
//- Args        :   (int)    $nPmscId       - Pmsc ID                       -
//- Ret-Values  :   (void) keine                                            -
//- created     :   18.01.2018 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SelectDepositPmsc($nPmscId)
{
    $aDepot = GetDepotPmscId($nPmscId);                             // Pmsc ID aus Depot DB auslesen
    //DebugArray($aDepot, "ClientDetails - ". __FUNCTION__ ." - ". __LINE__ ." - aDepot", DEBUG_LOGFILE);   // Debugausgabe des Arrays

//---
//- Pmsc aus Client DB auslesen
//---
    $sSql   =   "   SELECT      *
                    FROM        lov_clients
                    WHERE       role = '" . CLIENT_PMSC . "'
                                AND deleted IS NULL
                                AND activated IS NOT NULL
                    ORDER BY    Name
                ;";
    //ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();                                             // Neues DB Object
    $aPmsc  = $db->GetDBAssoc($sSql);                               // Query
    unset($db);                                                     // DB Object zerstoeren

    //ProtocN("ClientDetails: nPmscId", $nPmscId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    //DebugArray($aDepot, "ClientDetails - ". __FUNCTION__ ." - ". __LINE__ ." - aDepot", DEBUG_LOGFILE);   // Debugausgabe des Arrays
    //DebugArray($aPmsc, "ClientDetails - ". __FUNCTION__ ." - ". __LINE__ ." - aPmsc", DEBUG_LOGFILE); // Debugausgabe des Arrays

    echo "<TD class='norm_text ohne_rahmen'>\n";
    //  echo "<SELECT name='Pmsc' id='Pmsc' onchange=\"PmscSelect(this, '". $nMenuID ."', '". $sOriginalFile ."');\">\n";
    echo "<SELECT name='DepotPmscID[]' id='DepotPmscID[]' multiple>\n";
    echo "<OPTION value='0'> </OPTION>\n";

    foreach ($aPmsc AS $aPmscEntry)
    {
        if ($nPmscId == $aPmscEntry['ID'])                          // Eigene Nummer
            continue;                                               //  uebergehen

        $nPmscId == in_assoc_array($aPmscEntry['ID'], $aDepot, "LendPmscID") ? $sSelect = " selected" : $sSelect = "";  // In Depot = selectieren
        echo "<OPTION value='". $aPmscEntry['ID'] ."' ". $sSelect .">". $aPmscEntry['Name'] ."</OPTION>\n";
    } // foreach

    echo "</SELECT>\n";
    echo "</TD>\n";
} // SelectDepositPmsc()


//---------------------------------------------------------------------------
//- Name        :   SelectLogisticPort                                      -
//- Descript    :   Logistic Portname Dropdown                              -
//- Args        :   (int)    $nPortId       - Port ID                       -
//- Ret-Values  :   (void) keine                                            -
//- created     :    7.05.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SelectLogisticPort($nPortId)
{
    $sSql   =   "   SELECT      PortName
                                , PortID
                    FROM        LogisticPorts
                    WHERE       Aktiv = 1
                    ORDER BY    PortName
                ;";
    //ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db             = new db();                                     // Neues DB Object
    $aLogisticPorts = $db->GetDBAssoc($sSql);                       // Query
    unset($db);                                                     // DB Object zerstoeren

    //DebugArray($aLogisticPorts, "ClientDetails - SelectLogisticPort - aLogisticPorts");   // Debug Ausgabe

    echo "<TD class='norm_text ohne_rahmen'>\n";
    echo "<SELECT name='PortID' id='PortID'>\n";
    foreach ($aLogisticPorts AS $aLogisticPortsEntry)
    {
        if ($nPortId == $aLogisticPortsEntry['PortID'])
            $sSelect = " selected";
        else
            $sSelect = "";

        echo "<OPTION value='". $aLogisticPortsEntry['PortID'] ."' ". $sSelect ."> ". $aLogisticPortsEntry['PortName'] ."</OPTION>\n";
    } // foreach

    echo "</SELECT>\n";
    echo "</TD>\n";
} // SelectLogisticPort()


//---------------------------------------------------------------------------
//- Name        :   SelectShipOwner                                         -
//- Descript    :   Dropdown Box mit Shipowner Selektion                    -
//- Args        :   (array)  $aSo           - Array mit Ship Owner          -
//-                 (int)    $nShCommId     - Share of Comm. ID             -
//-                 (int)    $nSoId         - Ship Owner ID                 -
//-                 (array)  $aUseShCommIds - Benutzte Share Of Comm. IDs   -
//- Ret-Values  :   (array)  $aShComm           - Array mit Share Of Comm.  -
//- created     :    3.12.2013 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SelectShipOwner($aSo, $nShCommId, $nSoId, $aUseShCommIds)
{
    //  DebugArray($aUseShCommIds, "ClientDetails - DisplayShareOfCommissions: aUseShCommIds");
    //  DebugArray($aSo, "ClientDetails - DisplayShareOfCommissions: aSo");

    echo "<TD colspan='2' class='ohne_rahmen'>\n";
    echo "<SELECT name='So[". $nShCommId ."]' id='So[". $nShCommId ."]' style='width:100%;'>\n";
    echo "<OPTION value=''> </OPTION>\n";

    foreach ($aSo AS $nKey => $aSoEntry)
    {
        $aSoEntry['ID'] == $nSoId ? $sSelect = " selected" : $sSelect = "";
        echo "<OPTION value='". $aSoEntry['ID'] ."' ". $sSelect ."> ". $aSoEntry['Name'] ." </OPTION>\n";
    } // foreach

    echo "</SELECT>";
    echo "</TD>\n";
} // SelectShipOwner()


//---------------------------------------------------------------------------
//- Name        :   SetClientReeder2Db                                      -
//- Descript    :   Client/Reeder Eintrag in DB schreiben                   -
//- Args        :   (int)    $nNewPmscID    - Neue PMSC ID                  -
//- Ret-Values  :   (bool)   $bOk           - OK true / Fehler false        -
//- created     :    9.07.2018 - B. Fischer                                 -
//- changes     :                                                           -
//---------------------------------------------------------------------------

function SetClientReeder2Db($nNewPmscID)
{
    global $bSqlExecAUS;

    $bRetWert = true;                                               // Returnwert

    $sSqlSo = " SELECT      DISTINCT
                            ReederID
                FROM        ReederPmsc
                ORDER BY    ReederID
            ;";
    //ProtocN("ClientDetails: sSqlSo", $sSqlSo, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db     = new db();
    $aSo    = $db->GetDBAssoc($sSqlSo);
    unset($db);
    //DebugArray($aSo, "ClientDetails - ". __FUNCTION__ ." - ". __LINE__ ." - aSo", DEBUG_LOGFILE); // Debugausgabe des Arrays

    foreach ($aSo AS $aSoEntry)
    {
        $sSql   = " SELECT      ID
                    FROM        ReederPmsc
                    WHERE       ReederID = ". $aSoEntry['ReederID'] ."
                                AND PmscID = ". $nNewPmscID ."
                ;";
        //ProtocN("ClientDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db     = new db();
        $aDummy = $db->execute($sSql);

        if ($db->num_rows() == 0)                                   // Keinen passenden Datenbankeintrag gefunden
        {
            //ProtocN("ClientDetails: Reeder (". $aSoEntry['ReederID'] ." eintragen. nNewPmscID", $nNewPmscID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $sSqlClientReeder = "   INSERT INTO ReederPmsc
                                                    (
                                                        ReederID
                                                        , PmscID
                                                        , Aktiv
                                                    )
                                            VALUES
                                                    (
                                                        ". $aSoEntry['ReederID'] ."
                                                        , ". $nNewPmscID ."
                                                        , 1
                                                    )
                            ;";
            //ProtocN("ClientDetails: sSqlClientReeder", $sSqlClientReeder, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false)
            {
                $db2        = new db();                             // Neues DB Object
                $aDbResult  = $db2->execute($sSqlClientReeder);     // Query
                unset($db2);                                        // DB Object zerstoeren

                if ($aDbResult == false)                            // Query Fehler
                {
                    protoc("ClientDetails: Problems occurred when Execute", $sSqlClientReeder, "Err.log");
                    $bRetWert = false;
                }
            }
            else
                ProtocN("ClientDetails: sSqlClientReeder", $sSqlClientReeder, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }
    } // foreach

    unset($db);
    return $bRetWert;
} // SetClientReeder2Db()


?>
