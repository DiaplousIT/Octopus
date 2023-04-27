<?php

//---------------------------------------------------------------------------
//- Name	:	EmailAlertConf.php											-
//- Descript:	Bearbeiten der eMail Alerts									-
//- created	:	 7.07.2015 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------

    define('AUTOSUGGEST', true);                                        // Autosuggest einbinden
    define('XBTOOLTIP', true);                                            // XBT - Cross-Browser Tooltip aktivieren


//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    EmailAlertsOut();
    GetEmailAlerts();
    SaveEmailAlerts();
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
    $nUID = $_SESSION['UID'];                                // User ID
    $aBerechtigung = $_SESSION['Auth'];                            // Berechtigungsarray
    $nMenuID = $_GET['B'];                                    // MenuID
    $nBerID = -1;                                            // BerechtigungsID
    $sName = "EditEmailAlerts";                            // Name HTML Funktion
    $sJSFileName = "";                                            // JavaScript File
    $sBodyJSFileName = "wz_tooltip";                                    // JavaScript File
    $sHelpFile = "EditEmailAlerts";                            // Hilfedatei
    $sOriginalFile = basename(__FILE__);                            // Original Filename
    $sMode = $_GET['mode'];                                // Modus uebernehmen
    $nDsnr = $_GET['key'];                                    // Datensatznummer
    $sTitle = "Edit eMail Alerts";                            // Fenstertitel
    $bBack = true;                                            // Ruecksprung / close
    $bExport = false;                                        // Export -> csv File
    $bDeb = false;                                        // Debugschalter
    $sMsg = "";                                            // Fehlernachrichten
    $nDefIdx = 1;                                            // Default Index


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

    if ($sRoleID != CLIENT_MRQ) {
        die("Not authorized to use!!");
    }

    strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) != "ADMIN" ? header("Location:menu.php") : "";


//---
//- HTML Ueberparameter auswerten
//---
    $sDsnr == "" ? $sDsnr = 0 : "";                                        // Leere Datensatz Nr -> 0

    if ($sMode == "save")                                                // Modus Speichern ?
    {
        $sMsg = SaveEmailAlerts($_POST, $nDsnr);                        // Daten speichern
        $nDsnr = 0;                                                        // Datensatz -> 0
    }


//---
//- JavaScript
//---
    $sJs = "

			function perform(mode, key)
			{
				switch (mode)
				{
					case 'cancel':
						document.data.action='".$sOriginalFile."?B=".$nMenuID."';
						document.data.submit();
						break;

					case 'new':
						document.data.action='".$sOriginalFile."?B=".$nMenuID."&mode='+mode+'&key='+key+'';
						document.data.submit();
						break;

					case 'edit':
					case 'save':
						document.data.action='".$sOriginalFile."?B=".$nMenuID."&mode='+mode+'&key='+key+'';
						document.data.submit();
						break;
				} // switch
			} // perform()

		";


//---
//- HTML Ausgabe
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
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
        80,
        $aTmpArg
    );

    EmailAlertsOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nDsnr);


//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);                                                // HTML Bodyende (lib)
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---
//- Funktionen -------------------------------------------------------------------------------
//---


//---------------------------------------------------------------------------
//- Name		:	EmailAlertsOut											-
//- Descript	:	Anzeigen eMail Alerts									-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Programm Name					-
//-					(array)	 $sOriginalFile	- Dieses php file				-
//-					(string) $sMode			- Modus							-
//-					(int)	 $nDsnr			- Datensatz Nr					-
//- Ret-Values	:	keine (void)											-
//- created		:	 7.07.2015 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function EmailAlertsOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nDsnr)
    {
        $sActive = null;
        $nZeile = 0;

        $sMode == "edit" ? $bReadOnly = false : $bReadOnly = true;        // Felder freigeben

        $aColumnheader = ["ID", "Mailtyp", "Subject", "Text", "MRQ Copy"];
        $aDbFields = ["ID", "Mailtyp", "Betreff", "Text", "Mrq"];
        HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 2);

        $aDbData = GetEmailAlerts($sActive);                            // eMail Alerts aus DB holen
        //DebugArray($aDbData, "EmailAlertConfig - ". __FUNCTION__ ." - ". __LINE__ ." - aDbData");	// Debug Ausgabe

        foreach ($aDbData as $nDbKey => $aDbEntry) {
            HtmlTrOpen();                                                // TR Oeffnen
            $nId = $aDbEntry['ID'];                                        // Bnr ID

            foreach ($aDbFields as $nKey => $sFn) {
                $sText = "";                                        // Ausgabetext
                $sStyle2 = "white-space:nowrap;";                    // Style
                $sOption = "text";                                    // Option
                $bNoEdit = false;                                    // Feldsperre
                $sChk = "";                                        // Checkbox Status

                if ($nZeile % 2 == 0)                                    // jede 2te zeile
                {
                    $sStyleFirst = "";
                }                                    // Std Hintergrund
                else {
                    $sStyleFirst = "background-color:Gainsboro;";
                }        // farbiger Hintergrund

                $sText = $aDbEntry[$sFn];
                //ProtocN("EmailAlertConfig: sText -----1", $sText, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                switch ($sFn) {
                    case "ID":                                            // ID
                        $bNoEdit = true;                                // Nur anzeigen
                        $sStyle2 .= "width:30px;";                        // Feldbreite festlegen
                        break;

                    case "Mailtyp":                                        // Mailtyp
                        $bNoEdit = true;                                // Nur anzeigen
                        $sStyle2 .= "width:120px;";                        // Feldbreite festlegen
                        break;

                    case "Betreff":                                        // Betreff
                        $sStyle2 .= "width:180px;";                        // Feldbreite festlegen
                        break;

                    case "Text":                                        // Nachrichtentext
                        $sStyle2 .= "width:600px;";                        // Feldbreite festlegen
                        break;

                    case "Mrq":                                            // MRQ Copy Feld
                        $sOption = "checkbox";                            // Type Checkbox
                        $sChk = $sText == '1' ? "checked" : '';            // Check Flag setzen
                        $sStyle2 .= "text-align:center;width:80px;";    // Style auf zentriert
                        $sText = $sText == '0' && ($bReadOnly == true || ($bReadOnly == false && $nDsnr != $nId)) ? "<img src='images/nok.jpg' border='0'>" : "<img src='images/ok.jpg' border='0'>";
                        break;

                    default:                                            // Alle anderen Felder
                        break;
                } // switch $sFn

                $sStyle = $sStyleFirst.$sStyle2;                        // Style verbinden

                if (($nDsnr == $nId) &&                                    // Datensatz identisch
                    ($bReadOnly == false) &&                            // 	und Edit Modus
                    ($bNoEdit == false))                                //  und Feld nicht gesperrt
                {
                    HtmlMakeInputField(
                        $sFn,
                        $sOption,
                        "text_norm",
                        $sText,
                        false,
                        $sStyle,
                        $sChk,
                        "",
                        1,
                        "style='".$sStyle."'"
                    );
                }    // Input Field
                else {
                    HtmlMakeLabel($sText, "text_norm", $sStyle, 1);
                }        // Label anzeigen
            } // foreach


//---
//-	Buttons
//---
            if (($bReadOnly == true) &&
                ($aBerechtigung[$nBerID]['RW'] == 1) &&
                ($nDsnr == 0) &&
                ($sMode != "new")) {
                HtmlMakeInputField(
                    "Edit",
                    "button",
                    "button_border",
                    "Edit",
                    false,
                    "",
                    "",
                    "onclick=\"javascript:perform('edit', '".$nId."');\"",
                    1,
                    "style='".$sStyle."'"
                );
            } else {
                if ($nDsnr == $nId)                                        // ID + Datensatz identisch
                {
                    HtmlMakeInputField(
                        "Cancel",
                        "button",
                        "button_border",
                        "Cancel",
                        false,
                        "",
                        "",
                        "onclick=\"javascript:perform('cancel', '".$nId."');\"",
                        1,
                        "style='".$sStyle."'"
                    );
                    HtmlMakeInputField(
                        "Save",
                        "button",
                        "button_border",
                        "Save",
                        false,
                        "",
                        "",
                        "onclick=\"javascript:perform('save',   '".$nId."');\"",
                        1,
                        "style='".$sStyle."'"
                    );
                } else {
                    HtmlLeerTd(2, "", $sStyle);
                }                            // Leere Tab Spalten
            }

            HtmlTrClose();                                                // TR Schliessen
            $nZeile++;                                                    // Zeilenzaehler erhoehen
        } // foreach

        HtmlTabHeaderFoot();                                            // Tabelle schliessen
    } // EmailAlertsOut()


//---------------------------------------------------------------------------
//- Name		:	GetEmailAlerts											-
//- Descript	:	Lesen der eMail Alerts aus der DB						-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array)	  $aEmailAlerts		- Array mit eMail Alerts	-
//- created		:	 7.07.2015 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function GetEmailAlerts()
    {
        $sWhereAdd = null;
        $sSql = "	SELECT		*
					FROM		EmAlert
								".$sWhereAdd."
				;";
        //ProtocN("EmailAlertConfig: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aEmailAlerts = $db->GetDBAssoc($sSql);
        unset($db);

        return $aEmailAlerts;
    } //GetEmailAlerts()


//---------------------------------------------------------------------------
//- Name		:	SaveEmailAlerts											-
//- Descript	:	Speichern der eMail Alerts								-
//- Args		:	(array)  $aPostData		- POST Daten					-
//-					(int) 	 $nDsnr			- Datensatz ID					-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	 7.07.2015 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function SaveEmailAlerts($aPostData, $nDsnr)
    {
        $sSql = null;
        global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
        $sMsg = "";                                                        // Fehler Message

        if ($bSqlExecAUS == true)                                        // Speichern aktiviert ?
        {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            DebugArray(
                $aPostData,
                "EmailAlertConfig - ".__FUNCTION__." - ".__LINE__." - aPostData"
            );    // Debug Ausgabe
        }

        $nDsnr > 0 ? $bUpdate = true : $bUpdate = false;

        $sBetreff = SecureInput($aPostData['Betreff']);                // Betreff einlesen
        $sText = SecureInput($aPostData['Text']);                    // Text einlesen

        if ($bUpdate == false) {
            isset($aPostData['Mrq']) ? $nMrq = 1 : $nMrq = 0;
        }            // Mrq Copy ?
        else {
            isset($aPostData['Mrq']) && $aPostData['Mrq'] != "" ? $nMrq = 1 : $nMrq = 0;
        }    // Mrq Copy ?


        if ($bUpdate == true)                                            // Update
        {
            $sSql = "	UPDATE 	EmAlert
					SET 	Betreff 	= '".$sBetreff."'
							, Text		= '".$sText."'
							, Mrq		= ".$nMrq."
					WHERE 	ID		= ".$nDsnr."
				;";
        }
        //ProtocN("EmailAlertConfig: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false)                                        // Speichern aktiviert ?
        {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);

            if ($aDbResult == false) {
                ProtocN(
                    "EmailAlertConfig: Problems occurred when saving",
                    $sSql,
                    false,
                    __FUNCTION__,
                    __LINE__,
                    "Err.log"
                );
                $sMsg .= "EmailAlertConfig: Problems occurred when saving <br>";
            }
        } else {
            ProtocN("EmailAlertConfig: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        return $sMsg;                                                    // zurueck mit Fehlerhinweis
    } // SaveEmailAlerts()


?>