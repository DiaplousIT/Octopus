<?php

//---------------------------------------------------------------------------
//- Name	: 	MyBrokersDetails.php										-
//- Descript:	Aufbau der HTML Page fuer My Brokers Details				-
//-				Hier werden die Detaildaten fuer Broker verwaltet			- 
//-				(INSERT, UPDATE), die in der Liste 'My Brokers' eines 		-
//-				Ship Managers (auch PMSC) enthalten sind. Die Details sind  -
//-				in den Stammdaten enthalten, wobei die Kontaktdaten 		-
//-				abweichen koennen.											-  
//- created	:	18.01.2013 - B. Fischer										-
//- change	:	13.01.2015 - B. Fischer										-
//-					- SOURCE BEAUTIFY										-
//-					- Umstellung auf MySql									-
//-																			-
//-				19.09.2016 - B. Fischer										-
//-					- DisplayFields()						geaendert		-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    DisplayFields();
    MakeNameSelect();
    ReadClient();
    SaveMe();
    */

    define('AUTOSUGGEST', true);                                        // Autosuggest einbinden

    require_once('lib/constant.php');                                    // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                        // Lib Funktionen
    require_once('lib/functions.php');

//ShowGET();
//ShowPOST();

    $bSqlExecAUS = false;                                                // speichern der Datensaetze


//---
//- Vars belegen
//---
    $nUID = $_SESSION['UID'];                                    // User ID
    $aBerechtigung = $_SESSION['Auth'];                                // Berechtigungsarray
    $nMenuID = $_GET['B'];                                        // MenuID
    $nBerID = -1;                                                // BerechtigungsID
    $sTitle = "My Broker's Details";                            // Formulartitel - wird unten geaendert
    $sName = "MyBrokersDetails";                                // Name HTML Funktion
    $sHelpFile = "MyBrokersDetails";                                // Hilfedatei
    $sTable = "client_clients";                                    // DB Tabellenname
    $sLogTable = "MyBrokers";                                        // Logfile Tabelle
    $sJSFileName = "MyBrokersDetails";                                // JavaScript File
    $sOriginalFile = basename(__FILE__);                                // Original Filename
    $sMsg = "";                                                // Fehlertext
    $nFilter = 0;                                                // Filterwert
    $sMode = $_GET["mode"];                                    // Modus uebernehmen
    $nDsnr = $_GET['key1'];                                    //
    $nBrokerId = $_GET['key2'];                                    // Broker ID
    $sListe = $_GET['lst'];                                        // zugehoeriges Listenformular von dem der Aufruf stammt
    $sRoleID = $_GET['r'];                                        // zugehoerige Rolle A (Reeder), B (Broker) oder C (PMSC)
    $sRoleID = CLIENT_BROKER;                                    // !!!!!!
    $nClientID = $_GET['u'] ?? -1;                // das ist die Client ID des Owners (evtl ausgewaehlt durch MRQ)

// Achtung: die folgenden Bezeichner gibt es so oder aehnlich auch in SaveMe(...)   
    $aColumnheader = [
        "No",
        "Company Name",
        "Zip Code",
        "Zip Code / Town",
        "Street / Number",
        'No.',
        "Country",
        "Contact Person",
        "Phone",
        'Mobile',
        "eMail",
        'activated',
        'Bank',
        'Bankname',
        'Bankaddress',
        'Account',
        'Bankcode',
        'SWIFT',
        'IBAN',
    ];
// Beachte die besondere Behandlung von TelNr und TelNr2 in DisplayFields(...) und SaveMe(...) 
    $aDbFields = [
        "LfdNr",
        "Name",
        "ZipCode",
        "Town",
        "Street",
        'HouseNo',
        "Country",
        "Contact",
        "TelNr",
        'TelNr2',
        "Email",
        'activated',
        'Bank',
        'Bankname',
        'Bankaddress',
        'Account',
        'Bankcode',
        'SWIFT',
        'IBAN',
    ];
    $aMandatory = [
        "Name",
        "ZipCode",
        "Town",
        "Street",
        'HouseNo',
        "Country",
        "Contact",
        "TelNrNo",
        'TelNr2No',
        "Email",
        'Bank',
        'Bankname',
        'Bankaddress',
        'Account',
        'Bankcode',
        'SWIFT',
        'IBAN',
    ];

//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }

    $aUserData = GetUserDetailsByUserId($nUID);

    if ($nClientID < 0 && isset($aUserData[1]['fk_company']) && $aUserData[1]['fk_company'] != '') {
        $nClientID = $aUserData[1]['fk_company'];
    }

    if ($nClientID > 0) {
        $sTitle = 'Broker of '.htmlentities((string)ReadClient($nClientID));
    }


    if (isset($_POST['fk_client']) && is_numeric($_POST['fk_client'])) {
        $nBrokerId = SecureInput($_POST['fk_client']);
    }


//---
//- Mode Auswerten
//---
$sMode == "edit" ? 	$bReadOnly = false : $bReadOnly = true;			// Edit Modus ? 
	
if ($sMode == "save")												// Save Modus?
{
	$nDsnr = SaveMe($_POST, $nDsnr, $nBrokerId, $nClientID, $sRoleID, $nUID, $sTable, $sLogTable);	// Aenderungen speichern
	// Hierdurch wird die aufrufende Liste aktualisiert und zeigt Aenderungen sofort an 

        if ($sBgColor2 != "") {
            $sBodyFunction = "<body style='background:linear-gradient(".$sBgColor.", ".$sBgColor2.") no-repeat; background-size: 100% auto; min-height: 100%;' onload=\"RefreshOpener();\">\n";
        } else {
            $sBodyFunction = "<BODY style='background-color:".$sBgColor.";' onload=\"RefreshOpener();\">";
        }
    } else {
        $sBodyFunction = '';
    }


//---
//- JavaScript
//---
    $sJs = "	

	function RefreshOpener()										// aufrufende Liste aktualisieren!
	{ 
		var form = window.opener.document.cc;
		form.action = '".$sListe."?B=".$nMenuID."&u=".$nClientID."&key=".$nDsnr."';
		form.submit();
		// Achtung - eine evtl Sortierung wird nicht beibehalten, falls keine Vorkehrungen dafuer getroffen sind!
	} // RefreshOpener

	function SubmitBrokerDetails(mode, brokerid) 
	{
		if (isNaN(brokerid)) 
			brokerid = ".$nBrokerId.";

		document.data.action='".$sOriginalFile."?B=".$nMenuID."&lst=".$sListe."&u=".$nClientID."&r=".$sRoleID."&key1=".$nDsnr."&key2='+brokerid+'&mode='+mode;
		document.data.submit();
	} // SubmitBrokerDetails

	function funClientDetails(mode)	
	{
		switch (mode) 
		{
			case 'close':
				//RefreshOpener() 									// das wird bereits beim Speichern gemacht
				window.close();
				break;
			case 'cancel':
				document.data.action='".$sOriginalFile."?B=".$nMenuID."&lst=".$sListe."&u=".$nClientID."&r=".$sRoleID."&key1=".$nDsnr."&key2=".$nBrokerId."';
				document.data.submit();
				break;
			case 'save':
				SaveBrokerDetails('".$nClientID."', '".$sRoleID."', '".$nDsnr."', '".json_encode($aMandatory)."');
				break;
			case 'edit':
				document.data.action='".$sOriginalFile."?B=".$nMenuID."&lst=".$sListe."&u=".$nClientID."&r=".$sRoleID."&key1=".$nDsnr."&key2=".$nBrokerId."&mode=edit';
				document.data.submit();
				break;
			case 'new':
				document.data.action='".$sOriginalFile."?B=".$nMenuID."&lst=".$sListe."&u=".$nClientID."&r=".$sRoleID."&key1=0&key2=0&mode=edit';
				document.data.submit();
				break;
		} // switch
	} // funClientDetails()

";


//---
//- HTML Start Bereich erzeugen
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);        // HTML Header aufbauen (lib)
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
        $sBodyFunction,
        $nBrokerId,
        '',
        '',
        '',
        $sJSFileName
    );    // HTML Body aufbauen (lib)


//---
//- DB Daten bereitstellen
//---
    if ($nDsnr > 0) {
        $sSql = " SELECT 		tb.*
								, lc.role
								, lc.LfdNr
								, lc.Name
								, lc.Town
								, lc.ZipCode
								, lc.Street
								, lc.HouseNo
								, lc.Country
								, lc.Bankname
								, lc.Bankaddress
								, lc.Account
								, lc.Bankcode
								, lc.SWIFT
								, lc.IBAN
								, lc.Contact							AS BaseContact
								, lc.TelNr								AS BaseTelNr 
								, lc.TelNr2								AS BaseTelNr2 
								, lc.Email								AS BaseEmail
								, lc.fk_owner
								, DATE_FORMAT(lc.created, '%d %m %Y')	AS	created
								, DATE_FORMAT(lc.activated, '%d.%m.%Y')	AS	activated
								, DATE_FORMAT(lc.changed, '%d %m %Y')	AS	changed
								, lu_crea.UserName 						AS creator 
								, lu_acti.UserName 						AS activator 
								, lu_chng.UserName 						AS changer 

					FROM 		".$sTable."							AS tb
					LEFT JOIN	lov_clients 							AS lc		ON lov_clients.ID  = tb.fk_client
					LEFT JOIN	lov_user 								AS lu_crea	ON lu_crea.User_ID = lc.createdBy
					LEFT JOIN	lov_user 								AS lu_acti	ON lu_acti.User_ID = lc.activatedBy
					LEFT JOIN	lov_user 								AS lu_chng	ON lu_chng.User_ID = lc.changedBy
					WHERE 		tb.ID= ".$nDsnr."
					;";
        //ProtocN("MyBrokersDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDbData = $db->GetDBAssoc($sSql);
        unset($db);
    } else                                                                // leere Felder bei Neuanlage
    {
        $aDbData[1] = ['', '', '', '', '', '', '', '', ''];
    }


//---
//- Eigener Daten-/Tabellenbereich
//---
    DisplayFields(
        $aBerechtigung,
        $sTable,
        $sMode,
        $nDsnr,
        $aDbData,
        $aDbFields,
        $aColumnheader,
        $bReadOnly,
        $sOriginalFile,
        $nClientID
    );


//---
//- HTML End Bereich erzeugen
//---
    HtmlTabHeaderFoot($sName);
    echo "<span class='MandantoryField'>* = Mandatory fields</span>";

    HtmlMakeInputField("key1", "hidden", "", $nDsnr, true);                // ID merken (???)
    HtmlMakeInputField("key2", "hidden", "", $nBrokerId, true);            // ID merken (???)

    HtmlBodyFoot($sName);                                                // Body Ende
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 

//---------------------------------------------------------------------------
//- Name		:	DisplayFields											-
//- Descript	:	Tabelle mit Inputfelder fuer Programm Konfiguration		-
//-					HTML Dialog	erzeugen									-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(string) $sMode			- Modus (z.B. Edit)				-
//-					(int)    $nDsnr			- Datensatznummer				-
//-					(bool)   $bReadOnly		- Nur Lesemodus (schreibgesch.) -
//-					(string) $sOriginalFile	- dieser Filename hier			-
//- Ret-Values	:	keine (void)											-
//- created		:	22.06.2010 - B. Fischer									-
//- change		:	19.09.2016 - B. Fischer									-
//-						- split() gegen preg_split() ausgetauscht			-
//---------------------------------------------------------------------------

    function DisplayFields(
        $aBerechtigung,
        $sTable,
        $sMode,
        $nDsnr,
        $aDbData,
        $aDbFields,
        $aColumnheader,
        $bReadOnly,
        $sOriginalFile,
        $nClientID
    ) {
        global $position;
        $nMaxCol = 5;
        $nLabelColumn = 2;
        $nTabIndex = 0;

        HtmlSubTableStart($nMaxCol, "table_ohneRahmen");                // Neue Tabelle
        HtmlEmptyTabColums($nMaxCol, "table_ohneRahmen");

        $nZeile = 0;

        foreach ($aDbData as $nDbKey => $aDbEntry) {
            // die Basis Felder sind gesperrt, wenn nicht vom aktuellen Client angelegt
            $nOwnerID = $aDbEntry['fk_owner'];                            // d.i. der Owner des Base Client!!
            $bBaseLock = $nDsnr > 0 && (!is_numeric($nOwnerID) || $nOwnerID != $nClientID);

            foreach ($aDbFields as $nKey => $sFn) {
                $sText = "";                                        // Ausgabetext
                $sStyle2 = "";                                        // Style
                $sInputAdd = "";                                        // checked loschen
                $sJs = "";
                $bDontShow = false;
                $nTabs = 3;
                $sType = "text";
                $sChk = "";
                $sValueClass = '';
                $sReadOnly = '';
                $sText = $aDbEntry[$sFn];
                $nShowArt = $bReadOnly ? 0 : 1;
                $bMandatory = true;                                        // alles Pflichtfelder ausser Company Logo + activated

                switch ($sFn)                                            // Auswerten den Feldnamens
                {
                    case "LfdNr":
                        $nShowArt = 0;
                        $bMandatory = false;                            // ist eh' nicht Aenderbar
                        $sInputAdd = "size=10 maxlength=8";
                        $sText = $aDbEntry['role'].$sText;
                        break;

                    case 'ZipCode':                                    // wird zusammen mit 'Town' gesetzt
                    case 'HouseNo':                                    // wird zusammen mit 'Street' gesetzt
                        // ACHTUNG - suche hier die o.g. Literale fuer Aenderungen
                        continue 2;
                        break;

                    case 'Town':
                    case 'Street':
                    case 'Bankaddress':
                        $sInputAdd = "size=90 maxlength=80";
                        $nShowArt = $bBaseLock ? 0 : $nShowArt;
                        break;

                    case 'Name':
                        $bMandatory = true;
                        $sText = htmlentities((string)$sText);
                        $sInputAdd = "size=90 maxlength=80";
                        break;

                    case 'Bankname':
                        $sText = htmlentities((string)$sText);
                        $sInputAdd = "size=90 maxlength=80";
                        $nShowArt = $bBaseLock ? 0 : $nShowArt;
                        break;

                    case 'Bank':
                        $bDontShow = true;                                // das ist bloss ein Zeilentrenner
                        break;

                    case 'activated':
                        $bMandatory = false;
                        $nShowArt = 0;
                        break;

                    case 'Contact':
                        $sInputAdd = "size=60 maxlength=50";
                        break;

                    case 'TelNr2':
                    case 'TelNr':
                    case 'Email':
                        break;

                    case 'ImageFile':
                        $bMandatory = false;
                    default:
                        $sInputAdd = "size=40 maxlength=40";
                        $nShowArt = $bBaseLock ? 0 : $nShowArt;
                        break;
                } // switch

                if ($bDontShow) {
                    HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);
                }    // Leerzeile ausgeben (Abstand)
                else {
                    echo "	<TR>\n";
                    HtmlMakeLabel(
                        $aColumnheader[$nKey].":",
                        'ohne_rahmen text_norm',
                        'vertical-align:top;white-space:nowrap;',
                        $nLabelColumn,
                        $bMandatory
                    );
                    switch ($sFn) {
                        case 'activated':
                            echo "<TD class='td_ohneRahmen' align=left colspan='$nTabs'>\n";

                            if ($nShowArt == 0)                            // nur Anzeige
                            {
                                $sImg = ($sText == '') ? 'nok.jpg' : 'ok.jpg';
                                echo "<img src=\"images/".$sImg."\" border=0>\n";
                            } else {
                                $sChk = $sText == '' ? '' : ' checked';

                                if ($sChk == '' && $nDsnr == 0 && $position == 'admin')    // Admin gibt bei der Neuanlage sofort frei - oder nicht
                                {
                                    $sChk = ' checked';
                                }
                                echo "<INPUT type=checkbox name='".$sFn."' id='".$sFn."' value='".$sText."' ".$sChk.">\n";
                            }

                            $sTmp = $aDbEntry['activator'] ?? '';

                            if ($sTmp != '') {
                                echo '&nbsp;&nbsp;', ". $sText .", ' by ', ". $sTmp .";
                            }

                            echo "</TD>\n";
                            break;

                        case 'Town':                                    // 2 felder zip code + town
                            echo "<TD colspan='".$nTabs."' class='td_ohneRahmen'>\n";
                            $sReadOnly = $nShowArt == 0 ? "readonly='readonly'" : "";
                            $sValueClass = $nShowArt == 0 ? " background_inactive" : "";

                            // Zip Code
                            $sInputAdd = "size=10 maxlength=10";
                            $sInputAdd .= " tabindex='".++$nTabIndex."'";
                            $sFName = 'ZipCode';
                            $sValue = $aDbEntry[$sFName];
                            echo "	<INPUT ".$sReadOnly." ".$sInputAdd." class='".$sValueClass."' style='text-align:left;' name='".$sFName."' id='".$sFName."' title='".$sValue."' type='".$sType."' value='".$sValue."'>\n";

                            // Town
                            $sInputAdd = "size=76 maxlength=76";
                            $sInputAdd .= " tabindex='".++$nTabIndex."'";
                            echo "	<INPUT ".$sReadOnly." ".$sInputAdd." class='".$sValueClass."' style='text-align:left;' name='".$sFn."' id='".$sFn."' title='".$sText."' type='".$sType."' value='".$sText."' ".$sJs.">\n";
                            echo "</TD>\n";
                            break;

                        case 'Street':                                    // 2 felder street + houseno
                            echo "<TD colspan='".$nTabs."' class='td_ohneRahmen'>\n";
                            $nShowArt == 0 ? $sReadOnly = "readonly='readonly'" : $sReadOnly = "";
                            $nShowArt == 0 ? $sValueClass .= " background_inactive" : "";
                            // Street
                            $sInputAdd = "size=76 maxlength=76";
                            $sInputAdd .= " tabindex='".++$nTabIndex."'";
                            echo "	<INPUT ".$sReadOnly." ".$sInputAdd." class='".$sValueClass."' style='text-align:left;' name='".$sFn."' id='".$sFn."' title='".$sText."' type='".$sType."' value='".$sText."' ".$sJs.">\n";
                            // house number
                            $sInputAdd = "size=10 maxlength=10";
                            $sInputAdd .= " tabindex='".++$nTabIndex."'";
                            $sFName = 'HouseNo';
                            $sValue = $aDbEntry[$sFName];
                            echo "	<INPUT ".$sReadOnly." ".$sInputAdd." class='".$sValueClass."' style='text-align:left;' name='".$sFName."' id='".$sFName."' title='".$sValue."' type='".$sType."' value='".$sValue."'>\n";
                            echo "</TD>\n";
                            break;

                        case 'TelNr2':
                        case 'TelNr':                                    // 3 Felder country code + city code + number
                            // die 3 Bestandteile einer TelNr sind in einem einzigen Feld enthalten, getrennt durch '/'
                            // wir stellen hier zunaechst sicher, dass die erwarteten Trennzeichen in ausreichender Anzahl vorhanden sind
                            $nlim = substr_count((string)$sText, '/');

                            for ($i = $nlim; $i < 2; $i++)                // wenn weniger als 2 delimiter '/' vorhanden sind, werden die fehlenden vorangestellt
                            {
                                $sText = '/'.$sText;
                            } // for

                            $aTel = preg_split('/[\/]+/', (string)$sText, -1, PREG_SPLIT_DELIM_CAPTURE);
                            echo "<TD colspan='".$nTabs."' class='td_ohneRahmen'>\n";
                            $nShowArt == 0 ? $sReadOnly = "readonly='readonly'" : $sReadOnly = "";
                            $nShowArt == 0 ? $sValueClass .= " background_inactive" : "";
                            // country code
                            $sInputAdd = "size=8 maxlength=8";
                            $sInputAdd .= " tabindex='".++$nTabIndex."'";
                            $sFName = $sFn.'Co';
                            $sValue = $aTel[0];
                            echo "	<INPUT $sReadOnly $sInputAdd class='$sValueClass' style='text-align:left;' name='$sFName' id='$sFName' title='$sValue' type='$sType' value='$sValue'>\n";
                            // city code
                            $sInputAdd = "size=12 maxlength=12";
                            $sInputAdd .= " tabindex='".++$nTabIndex."'";
                            $sFName = $sFn.'Ci';
                            $sValue = $aTel[1];
                            echo "	<INPUT ".$sReadOnly." ".$sInputAdd." class='".$sValueClass."' style='text-align:left;' name='".$sFName."' id='".$sFName."' title='".$sValue."' type='".$sType."' value='".$sValue."'>\n";
                            // tel number
                            $sInputAdd = "size=44 maxlength=44";
                            $sInputAdd .= " tabindex='".++$nTabIndex."'";
                            $sFName = $sFn.'No';
                            $sValue = $aTel[2];
                            echo "	<INPUT ".$sReadOnly." ".$sInputAdd." class='".$sValueClass."' style='text-align:left;' name='".$sFName."' id='".$sFName."' title='".$sValue."' type='".$sType."' value='".$sValue."'>\n";
                            //
                            echo "</TD>\n";
                            break;

                        case 'Name':
                            MakeNameSelect(
                                $nClientID,
                                $aDbEntry['fk_client'],
                                $sFn,
                                $sStyle,
                                $sInputAdd,
                                $nShowArt == 0
                            );
                            break;

                        default:
                            HtmlMakeInputField(
                                $sFn,
                                $sType,
                                "",
                                $sText,
                                $nShowArt == 0,
                                "text-align:left;",
                                "tabindex='".++$nTabIndex."'".$sInputAdd,
                                $sJs,
                                $nTabs,
                                'class=td_ohneRahmen'
                            );
                            break;
                    } // switch $sfN
                    echo "	</TR>\n";
                }

            } // foreach

//---
//	created, created by, changed, changed by anzeigen
//---
            $sText = '';
            $sTmp = $aDbEntry['created'] ?? '';

            if ($sTmp != '') {
                if (substr_count((string)$sTmp, ':') > 2) {
                    $sTmp = substr((string)$sTmp, 0, strlen((string)$sTmp) - 7);
                }            // Sekunden + Millisekunden weg

                $sText .= 'Created '.$sTmp;
                $sText .= ' by '.$aDbEntry['creator'];
                $sText .= '.&nbsp;&nbsp;';                                // bisschen Abstand zu evtl naechsten Eintrag
            }

            $sTmp = $aDbEntry['changed'] ?? '';

            if ($sTmp != '') {
                if (substr_count((string)$sTmp, ':') > 2) {
                    $sTmp = substr((string)$sTmp, 0, strlen((string)$sTmp) - 7);
                }            // Sekunden + Millisekunden weg

                $sText .= 'Last change '.$sTmp;
                $sText .= ' by '.$aDbEntry['changer'];
                $sText .= '.'; // Punkt ... ;-)
            }

            if ($sText != '') {
                HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);        // Leerzeile ausgeben (Abstand)
                echo "<TR><TD class='td_ohneRahmen' align=left colspan='".$nMaxCol."'> ".$sText."</TD></TR>\n";
            }
        } // foreach

        HTMLSpaceline("table_ohneRahmen", $nMaxCol, 1, 15);                // Leerzeile ausgeben (Abstand)
        HtmlSubTableEnd();                                                // Tabelle beenden
    } // DisplayFields()


//---------------------------------------------------------------------------
//- Name		:	SaveMe											-
//- Descript	:	Im HTML Formular erfasste Daten in DB Speichern			-
//- Args		:	(array)	 $aPostData		- Daten aus Formular (POST)		-
//-					(int)	 $nDsnr			- Datensatznummer				-
//-					(int)	 $nUID			- User ID						-
//-					(string) $sTable		- DB Tabellenname				-
//-					(string) $sLogTable		- fuer Stammdatenprotokoll		-
//- Ret-Values	:	(bool) true = ok, false = Datenbankfehler				-
//- created		:	 6.04.2011 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function SaveMe($aPostData, $nDsnr, $nBrokerID, $nClientID, $sRoleID, $nUID, $sTable, $sLogTable)
    {
        global $bSqlExecAUS;
        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
        }

        //DebugArray($aPostData);										// Debugausgabe des Arrays
        //protoc("SaveMe ClientID: ", $nClientID);

        $sTable = 'lov_clients';

        $sName = SecureInput($aPostData['Name']);
        $sSC = SecureInput($aPostData['ShortCode']);
        $sTown = SecureInput($aPostData['Town']);
        $sZipCode = SecureInput($aPostData['ZipCode']);
        $sStreet = SecureInput($aPostData['Street']);
        $sHouseNo = SecureInput($aPostData['HouseNo']);
        $sCountry = SecureInput($aPostData['Country']);
        $sContact = SecureInput($aPostData['Contact']);
        $sEmail = SecureInput($aPostData['Email']);
        $sLogo = SecureInput($aPostData['ImageFile']);
        $sBankname = SecureInput($aPostData['Bankname']);
        $sBankaddress = SecureInput($aPostData['Bankaddress']);
        $sAccount = SecureInput($aPostData['Account']);
        $sBankcode = SecureInput($aPostData['Bankcode']);
        $sSWIFT = SecureInput($aPostData['SWIFT']);
        $sIBAN = SecureInput($aPostData['IBAN']);

        // Telefonummer zusammenbauen aus country code + city code + number
        $sTelNr = trim(SecureInput($aPostData['TelNrCo']));
        $sTelNr .= '/'.trim(SecureInput($aPostData['TelNrCi']));
        $sTelNr .= '/'.trim(SecureInput($aPostData['TelNrNo']));
        // Telefonummer 2 zusammenbauen aus country code + city code + number
        $sTelNr2 = trim(SecureInput($aPostData['TelNr2Co']));
        $sTelNr2 .= '/'.trim(SecureInput($aPostData['TelNr2Ci']));
        $sTelNr2 .= '/'.trim(SecureInput($aPostData['TelNr2No']));

        if ($nBrokerID == 0) {

            // Lfd Nr im Nummernkreis A bestimmen - TODO Transaction!!
            // Beachte: Als geloescht gekennzeichnete Daten werden hier mitgezaehlt ...
            // wir bekommen also evtl Luecken aber keinen Aerger wegen doppelter IDs

            $sSql = "SELECT MAX(LfdNr) AS LfdNr FROM ".$sTable." WHERE role = '".$sRoleID."';";
            //ProtocN("MyBrokerDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $db = new db();
            $aData = $db->GetDBAssoc($sSql);
            unset($db);

            $nLfdNr = $aData[1]['LfdNr'];
            $nLfdNr++;

            $sSql = "INSERT INTO ".$sTable." 
							(	Name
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
								, ImageFile
								, Bankname
								, Bankaddress
								, Account
								, Bankcode
								, SWIFT
								, IBAN
								, fk_owner
								, created
								, createdBy
							) 
					VALUES 	(	'".$sName."'
								, '".$sRoleID."' 
								, ".$nLfdNr."
								, '".$sSC."'
								, '".$sTown."'
								, '".$sZipCode."'
								, '".$sStreet."'
								, '".$sHouseNo."'
								, '".$sCountry."'
								, '".$sContact."'
								, '".$sTelNr."'
								, '".$sTelNr2."'
								, '".$sEmail."'
								, '".$sLogo."'
								, '".$sBankname."'							
								, '".$sBankaddress."'							
								, '".$sAccount."'							
								, '".$sBankcode."'							
								, '".$sSWIFT."'							
								, '".$sIBAN."'
								, ".$nClientID."
								, CURRENT_TIMESTAMP
								, ".$nUID."															
					);";
            //ProtocN("MyBrokerDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false) {
                $db = new db();
                $aDbResult = $db->execute($sSql);
                $nBrokerID = $db->insert_id();
                unset($db);

                if ($aDbResult == false) {
                    echo "<p>Fehler beim Speichern!</p>";

                    return 0;
                }

                WriteStProt("Table: ".$sLogTable." ".$sName." created");
            }
        } else {
            $sSql = "SELECT * FROM $sTable WHERE ID = $nBrokerID";        // bisherigen Zustand lesen und merken
            //ProtocN("MyBrokersDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $db = new db();
            $aData = $db->GetDBAssoc($sSql);
            unset($db);
            $aDataOld = $aData[1];

            $sSql = "UPDATE 	".$sTable."  
					SET 	Name 			= '".$sName."'
							, ShortCode		= '".$sSC."'
							, Town 			= '".$sTown."'
							, ZipCode 		= '".$sZipCode."'
							, Street		= '".$sStreet."'
							, HouseNo		= '".$sHouseNo."'
							, Country		= '".$sCountry."'
							, Contact		= '".$sContact."'
							, TelNr			= '".$sTelNr."'
							, TelNr2		= '".$sTelNr2."'
							, Email			= '".$sEmail."'
							, ImageFile		= '".$sLogo."'
							, Bankname		= '".$sBankname."'
							, Bankaddress	= '".$sBankaddress."'
							, Account		= '".$sAccount."'
							, Bankcode		= '".$sBankcode."'
							, SWIFT			= '".$sSWIFT."'
							, IBAN			= '".$sIBAN."'
							, changed		= CURRENT_TIMESTAMP
							, changedBy		= ".$nUID."
					WHERE 	ID				=".$nBrokerID.";
					";

            // neue Daten merken fuer spaeteren Vergleich
            $aDataNew = [];
            $aDataNew['Name'] = $sName;
            $aDataNew['Town'] = $sTown;
            $aDataNew['ZipCode'] = $sZipCode;
            $aDataNew['Street'] = $sStreet;
            $aDataNew['HouseNo'] = $sHouseNo;
            $aDataNew['Country'] = $sCountry;
            $aDataNew['Contact'] = $sContact;
            $aDataNew['TelNr'] = $sTelNr;
            $aDataNew['TelNr2'] = $sTelNr2;
            $aDataNew['Email'] = $sEmail;
            $aDataNew['ImageFile'] = $sLogo;
            // Bankdaten
            $aDataNew['Bankname'] = $sBankname;
            $aDataNew['Bankaddress'] = $sBankaddress;
            $aDataNew['Account'] = $sAccount;
            $aDataNew['Bankcode'] = $sBankcode;
            $aDataNew['SWIFT'] = $sSWIFT;
            $aDataNew['IBAN'] = $sIBAN;

            // dies sind die Labels f�r die Felder
            $aLabels = [];
            $aLabels['Name'] = 'Company Name';
            $aLabels['Town'] = 'Town';
            $aLabels['ZipCode'] = 'Zip Code';
            $aLabels['Street'] = 'Street';
            $aLabels['HouseNo'] = '(House) Number';
            $aLabels['Country'] = 'Country';
            $aLabels['Contact'] = 'Contact Person';
            $aLabels['TelNr'] = 'Phone';
            $aLabels['TelNr2'] = 'Mobile';
            $aLabels['Email'] = 'eMail';
            $aLabels['ImageFile'] = 'Company Logo';
            // Bankdaten
            $aLabels['Bankname'] = 'Bankname';
            $aLabels['Bankaddress'] = 'Bankaddress';
            $aLabels['Account'] = 'Account';
            $aLabels['Bankcode'] = 'Bankcode';
            $aLabels['SWIFT'] = 'SWIFT';
            $aLabels['IBAN'] = 'IBAN';


            if (is_numeric(
                    $aDataOld['fk_owner']
                ) && $aDataOld['fk_owner'] == $nClientID)    // nur die eigenen Broker duerfen geaendert werden
            {
                //DebugArray($aLabels);
                //protoc("Save UPDATE: sSql", $sSql, DEBUG_LOGFILE);

                if ($bSqlExecAUS == false) {
                    $db = new db();
                    $aDbResult = $db->execute($sSql);
                    unset($db);

                    if ($aDbResult == false) {
                        return 0;
                    }

                    WriteStProt("Table: ".$sLogTable." ".$sName." changed");
                }


                foreach ($aDataNew AS $sKey => $sValue)                    // Details vergleichen und ggf. Unterschiede im Stammdatenprotokoll (?) vermerken
                {
                    if ($aDataNew[$sKey] != $aDataOld[$sKey]) {
                        $sText = 'Client No '.$aDataOld['role'].$aDataOld['LfdNr'].' '.$aDataOld['Name'].': ';
                        $sText .= $aLabels[$sKey] ?? $sKey;
                        $sText .= ' changed from "'.$aDataOld[$sKey].'" to "'.$aDataNew[$sKey].'"';
                        WriteStProt($sText);
                    }
                } // foreach
            }
        }


        $sTable = 'client_clients';

        if ($nDsnr == 0) {
            $sSql = "INSERT INTO ".$sTable."
							(	fk_owner 
								, fk_client
								, Contact
								, TelNr
								, TelNr2
								, Email
								, created
								, createdBy
							) 
					VALUES 	(	".$nClientID."
								, ".$nBrokerID." 
								, '".$sContact."'
								, '".$sTelNr."'
								, '".$sTelNr2."'
								, '".$sEmail."'
								, CURRENT_TIMESTAMP
								, ".$nUID."															
				);";
            //ProtocN("MyBrokersDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            if ($bSqlExecAUS == false) {
                $db = new db();
                $aDbResult = $db->execute($sSql);
                $nDsnr = $db->insert_id();
                unset($db);

                if ($aDbResult == false) {
                    return 0;
                }
            }
        } else {
            $sSql = "UPDATE 	".$sTable."  
					SET 	fk_client 	= ".$nBrokerID."
							, Contact	= '".$sContact."'
							, TelNr		= '".$sTelNr."'
							, TelNr2	= '".$sTelNr2."'
							, Email		= '".$sEmail."'
							, changed	= CURRENT_TIMESTAMP
							, changedBy	= ".$nUID."
					WHERE 	ID = ".$nDsnr."
				;";
            //ProtocN("MyBrokersDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false) {
                $db = new db();
                $aDbResult = $db->execute($sSql);
                unset($db);

                if ($aDbResult == false) {
                    return 0;
                }
            }
        }

        return $nDsnr;
    } // SaveMe()


//---------------------------------------------------------------------------
//- Name		:	MakeNameSelect											-
//- Descript	:	Autosuggest-Felder fuer client name						-
//- Ret-Values	:	(int)	 $nMyClientID		- Client ID					-
//-					(int)	 $nKey				- Key						-
//-					(string) $sName				- Name						-
//-					(string) $sStyle			- Style						-
//-					(string) $sInputAdd			- Zusaetzl. Input String	-
//-					(bool)	 $bReadOnly			- Readonly					-
//- created		:	keine (void)											-
//- change		:															-
//---------------------------------------------------------------------------

    function MakeNameSelect($nMyClientID, $nKey, $sName, $sStyle, $sInputAdd = '', $bReadOnly = false)
    {
        $sSql = "	SELECT		*
					FROM		lov_clients
					WHERE		ID = ".$nKey."
				;";
        //ProtocN("MyBrokerDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDatas = $db->GetDBAssoc($sSql);
        unset($db);

        $sValue = $aDatas[1]['Name'] ?? '';
        //protoc("MakeNameSelect Key + Value:", $nKey . ' / ' . $sValue);

        echo "<td class='td_ohneRahmen'>\n";
        echo "<div class='inputdiv'>\n";
        $sReadOnly = $bReadOnly ? "readonly='readonly'" : '';
        $sClass = $bReadOnly ? "class='background_inactive'" : '';

        printf(
            "<input $sStyle $sClass $sReadOnly type='text' %s id='%s' name='%s' value='%s' title='%s' autocomplete='off' onkeyup=\"ajax_showOptions(this,'%s',event, 'data', ajax_call_back)\">\n",
            $sInputAdd,
            $sName,
            $sName,
            $sValue,
            $sValue,
            'MyBroker'
        );

        echo "<input type='hidden' id='fk_client' name='fk_client' value='".$nKey."'>";    // the hidden field takes the ID of the vessel
        echo "<input type='hidden' id='fk_myid' name='fk_myid' value='".$nMyClientID."'>";
        echo '</div>';
        echo '</td>';
    } // MakeNameSelect()


//---------------------------------------------------------------------------
//- Name		:	ReadClient												-
//- Descript	:	Client Namen aus DB lesen								-
//- Ret-Values	:	(int)	 $nClientID		- Client ID						-
//- created		:	(string) Client Name									-														-
//- change		:															-
//---------------------------------------------------------------------------

    function ReadClient($nClientID)
    {

        $sSql = "	SELECT		*
					FROM		lov_clients
					WHERE 		ID = ".$nClientID."
				;";
        //ProtocN("MyBrokerDetails: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aData = $db->GetDBAssoc($sSql);
        unset($db);

        return $aData[1]['Name'];
    } // ReadClient()

?>