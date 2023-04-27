<?php

    //---------------------------------------------------------------------------
    //- Name	:	ImportantContacts.php										-
    //- Descript:	Anzeige von wichtigen Adressen								-
    //- created	:	 3.09.2014 - B. Fischer										-
    //- change	:	23.09.2014 - B. Fischer										-
    //-					- ImportantContactsMenuOut()				geaendert	-
    //-				16.10.2014 - B. Fischer										-
    //-					- SaveAdress()								geaendert	-
    //-																			-
    //- 			 8.01.2015 - B. Fischer										-
    //-					- Umstellung auf MySql									-
    //-																			-
    //---------------------------------------------------------------------------

    //---
    //- In diesem Modul enthaltene Funktionen
    //---
    /*
    ImportantContactsMenuOut();
    ImportantContactsOut();
    EditAdrEntries();
    GetICAdress();
    GetICMenu();
    GetICMenuNameById();
    SaveAdress();
    SelectRegion();
    ShowAdrEntries();
    */


    require_once('lib/constant.php');                                    // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                        // Lib Funktionen
    require_once('lib/functions.php');


    //ShowGET();
    //ShowPOST();


    $bSqlExecAUS = false;                                                // speichern der Datensaetze (Global)


    //---
    //- Vars belegen
    //---
    $aBerechtigung = $_SESSION['Auth'];                            // Berechtigungsarray
    $nMenuID = $_GET['B'];                                    // MenuID
    $nBerID = -1;                                            // BerechtigungsID
    $nUID = $_SESSION['UID'];                                // User ID
    $sRoleID = $_SESSION['Role'];                            // Role ID
    $sName = "ImportantContacts";                            // Name HTML Funktion
    $sJSFileName = "";                                            // JavaScript File
    $sBodyJSFileName = "wz_tooltip";                                    // JavaScript File
    $sHelpFile = "ImportantContacts";                            // Hilfedatei
    $sOriginalFile = basename(__FILE__);                            // Original Filename
    $sMode = $_GET['mode'];                                // Modus uebernehmen
    $nDsnr = $_GET['key'];                                    // Client ID
    $sTitle = "Important Contacts";                            // Fenstertitel
    $bBack = true;                                            // Ruecksprung / close
    $bExport = false;                                        // Export -> csv File
    $bDeb = false;                                        // Debugschalter
    $sMsg = "";                                            // Fehlernachrichten
    $nDefIdx = 1;                                            // Default Index
    $nCols = 4;                                            // Anz. Spalten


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

    $sRoleID == CLIENT_MRQ ? $nClientID = -1 : "";
    //ProtocN("ImportantContacts: nClientID", $nClientID, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


    //---
    //- HTML Ueberparameter auswerten
    //---
    isset($_GET['Reg']) && $_GET['Reg'] != "" ? $nRegionId = $_GET['Reg'] : $nRegionId = 0;
    isset($_GET['ic']) && $_GET['ic'] != "" ? $nIcMenu = $_GET['ic'] : $nIcMenu = 0;
    isset($_GET['p']) && $_GET['p'] > 0 ? $bPrivatAdr = true : $bPrivatAdr = false;

    isset($_POST['Region']) && (($_POST['Region'] != "") && ($sMode == "save")) ? $nRegionId = SecureInput(
        $_POST['Region']
    ) : "";

    $aTmpArg['IcId'] = $nDsnr;
    $aTmpArg['bk'] = $nIcMenu;
    $aTmpArg['Reg'] = $nRegionId;
    $aTmpArg['p'] = $bPrivatAdr;

    $sTitle .= $nIcMenu > 0 ? " - ".GetICMenuNameById($nIcMenu) : "";


    //---
    //- JavaScript
    //---
    $sJs = "

			function MenuOpen(nMenuId, nIcId, bPrivat, nRegionId)
			{
 	 			document.data.action='".$sOriginalFile."?B='+nMenuId+'&ic='+nIcId+'&p='+bPrivat+'&Reg='+nRegionId+'';
				document.data.submit();
			} // MenuOpen()


			function ICPerform(nMenuId, sMode, nRegionId, nIcId, nIcMenu, bPrivat)
			{
				//alert('ICPerform - sMode=('+sMode+'), nRegionId=('+nRegionId+'), nIcId=('+nIcId+'), nIcMenu=('+nIcMenu+'), bPrivat=('+bPrivat+'), ');

				switch (sMode)
				{
					case 'na':
					case 'edit':
					case 'save':
						document.data.action='".$sOriginalFile."?B='+nMenuId+'&mode='+sMode+'&key='+nIcId+'&ic='+nIcMenu+'&p='+bPrivat+'&Reg='+nRegionId+'';
						break;
				} // switch
				document.data.submit();
			} // ICPerform()


			function SelRegion(nMenuId, nRegionId)
			{
 	 			document.data.action='".$sOriginalFile."?B='+nMenuId+'&ic=".$nIcMenu."&p=".$bPrivatAdr."&Reg='+nRegionId+'';
				document.data.submit();
			} // SelRegion()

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
        $nDsnr,
        "",
        "",
        "",
        "",
        70,
        $aTmpArg
    );

    switch ($sMode)                                                        // Modus auswerten
    {
        case "edit":                                                    // Adresse aendern
            SelectRegion($nMenuID, $nRegionId, $nDsnr);
            $aICAdr = GetICAdress($nDsnr, $nClientID, $nIcMenu, $bPrivatAdr, $nRegionId);
            EditAdrEntries($nIcMenu, $aICAdr, $nCols, $nRegionId, $bPrivatAdr);
            break;

        case "na":                                                        // New Adress
            $aICAdr = [];
            SelectRegion($nMenuID, $nRegionId, $nDsnr);
            EditAdrEntries($nIcMenu, $aICAdr, $nCols, $nRegionId, $bPrivatAdr);
            break;

        case "save":                                                    // speichern
            SaveAdress($_POST, $nDsnr, $nIcMenu, $bPrivatAdr, $nRegionId, $nClientID);
            $sMode = "";
            $nDsnr = 0;
            break;
    } // switch


    if (($nDsnr == 0) &&
        ($sMode != "na")) {
        SelectRegion($nMenuID, $nRegionId, $nDsnr);

        if ($nIcMenu > 0) {
            ImportantContactsOut(
                $aBerechtigung,
                $nBerID,
                $nMenuID,
                $sName,
                $sOriginalFile,
                $sMode,
                $nClientID,
                $nIcMenu,
                $bPrivatAdr,
                $nRegionId
            );
        } else {
            ImportantContactsMenuOut(
                $aBerechtigung,
                $nBerID,
                $nMenuID,
                $sName,
                $sOriginalFile,
                $sMode,
                $nClientID,
                $nIcMenu,
                $nRegionId,
                $bPrivatAdr
            );
        }
    }

    //---
    //- HTML Foot Bereich erzeugen
    //---
    HtmlBodyFoot($sName);                                                // HTML Bodyende (lib)
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


    //---
    //- Funktionen ----------------------------------------
    //---


    //---------------------------------------------------------------------------
    //- Name		:	ImportantContactsMenuOut								-
    //- Descript	:	Ausgabe der wichtigen Adressen							-
    //- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
    //-					(int)	 $nBerID			- Berechtigungs ID			-
    //-					(int) 	 $nMenuID			- Menue ID					-
    //-					(string) $sName				- Prog Name					-
    //-					(array)	 $sOriginalFile		- Dieses php file			-
    //-					(string) $sMode				- Modus						-
    //-					(int) 	 $nClientID			- Client ID					-
    //-					(int)	 $nIcMenu			- IC Menu ID				-
    //-					(int)	 $nRegionId			- Region ID					-
    //-					(bool)	 $bPrivatAdr		- Privat Adr Flag			-
    //- Ret-Values	:	keine (void)											-
    //- created		:	 3.09.2014 - B. Fischer									-
    //- change		:	23.09.2014 - B. Fischer									-
    //-						- Hinweis Public/Privat unter die Menuebuttons		-
    //---------------------------------------------------------------------------

    function ImportantContactsMenuOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sOriginalFile,
        $sMode,
        $nClientID,
        $nIcMenu,
        $nRegionId,
        $bPrivatAdr
    ) {
        $nDefIdx = 1;                                                    // Default Index
        $nCols = 4;


//---
//- Menu
//---
        $aICMenu = GetICMenu($nClientID);
        //DebugArray($aICMenu, "ImportantContacts - aICMenu");

        if ((is_countable($aICMenu) ? count($aICMenu) : 0) > 0) {
            HtmlSubTableStart(
                is_countable($aICMenu) ? count($aICMenu) : 0,
                "width_100pr"
            );            // Sub Table oeffnen
            HtmlEmptyTabColums(
                is_countable($aICMenu) ? count($aICMenu) : 0,
                "ohne_rahmen"
            );            // Tab Spalten formatieren
            HtmlTrOpen();                                                // TR oeffnen

            foreach ($aICMenu AS $aICMenuEntry) {
                HtmlMakeInputField(
                    "m".$aICMenuEntry['ID'],
                    "button",
                    "menu_input",
                    $aICMenuEntry['MenuName'],
                    true,
                    "",
                    "",
                    "onclick=\"javascript:MenuOpen('".$nMenuID."', '".$aICMenuEntry['ID']."', '".$aICMenuEntry['Privat']."', '".$nRegionId."');\"",
                    1,
                    "class='ohne_rahmen'"
                );
            } // foreach

            HtmlTrClose();                                                // TR oeffnen


            HtmlTrOpen();                                                // TR oeffnen

            foreach ($aICMenu AS $aICMenuEntry) {
                $sText = $aICMenuEntry['Privat'] == 0 ? " public addresses " : " company addresses ";
                HtmlMakeLabel($sText, "ohne_rahmen text_bold_rot", "", 1);
            } // foreach

            HtmlTrClose();                                                // TR oeffnen
            HtmlSubTableEnd();                                            // Sub Table schliessen
        }


//---
//- Wichtige Telefonnummern / Adressen anzeigen
//---
        $aICAdress = GetICAdress(0, $nClientID, 0, $bPrivatAdr, $nRegionId);
        //DebugArray($aICAdress, "ImportantContacts - aICAdress");

        if ((is_countable($aICAdress) ? count($aICAdress) : 0) > 0) {
            ShowAdrEntries($aBerechtigung, $nBerID, $nMenuID, $nIcMenu, $aICAdress, $nCols, $nRegionId, $bPrivatAdr);
        } else {
            HtmlMakeLabel("No addresses available!", "ohne_rahmen text_bold_rot", "", $nCols);
        }

    } // ImportantContactsMenuOut()


    //---------------------------------------------------------------------------
    //- Name		:	ImportantContactsOut									-
    //- Descript	:	Ausgabe der wichtigen Adressen							-
    //- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
    //-					(int)	 $nBerID			- Berechtigungs ID			-
    //-					(int) 	 $nMenuID			- Menue ID					-
    //-					(string) $sName				- Prog Name					-
    //-					(array)	 $sOriginalFile		- Dieses php file			-
    //-					(string) $sMode				- Modus						-
    //-					(int) 	 $nClientID			- Client ID					-
    //-					(int)	 $nIcMenu			- IC Menu ID				-
    //-					(bool)	 $bPrivatAdr		- Meine Adressen anzeigen	-
    //-					(int)	 $nRegionId			- Region ID					-
    //- Ret-Values	:	keine (void)											-
    //- created		:	 3.09.2014 - B. Fischer									-
    //- change		:															-
    //---------------------------------------------------------------------------

    function ImportantContactsOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sOriginalFile,
        $sMode,
        $nClientID,
        $nIcMenu,
        $bPrivatAdr,
        $nRegionId
    ) {
        $nDefIdx = 1;
        $nCols = 4;

        $aICAdress = GetICAdress(0, $nClientID, $nIcMenu, $bPrivatAdr, $nRegionId);
        //DebugArray($aICAdress, "ImportantContacts - aICAdress");

        if ((is_countable($aICAdress) ? count($aICAdress) : 0) > 0) {
            ShowAdrEntries($aBerechtigung, $nBerID, $nMenuID, $nIcMenu, $aICAdress, $nCols, $nRegionId, $bPrivatAdr);
        } else {
            HtmlMakeLabel("No addresses available!", "ohne_rahmen text_bold_rot", "", $nCols);
        }

    } // ImportantContactsOut()


    //---------------------------------------------------------------------------
    //- Name		:	EditAdrEntries											-
    //- Descript	:	Adressen anzeigen										-
    //- Args		:	(int) 	 $nMenuID		- Menue ID						-
    //-					(int)	 $nIcMenu		- IC Menu ID					-
    //-					(array)	 $aICAdr		- Adress Array					-
    //-					(int)	 $nCols			- Spalten						-
    //-					(int)	 $nRegionId		- Region ID						-
    //-					(bool)	 $bPrivatAdr	- Meine Adressen anzeigen		-
    //- Ret-Values	:	keine (void)											-
    //- created		:	 8.09.2014 - B. Fischer									-
    //- change		:															-
    //---------------------------------------------------------------------------

    function EditAdrEntries($nIcMenu, $aICAdr, $nCols, $nRegionId, $bPrivatAdr)
    {
        $sTel24h = null;
        $bReadOnly = null;
        $sReadOnly = false;
        $nDefIdx = 1;                                                    // Default Index

        HtmlSubTableStart($nCols, "width_100pr");
        HtmlEmptyTabColums($nCols, "ohne_rahmen");

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Label", "ohne_rahmen text_bold", "", 1);
        HtmlMakeInputField(
            "Bezeichnung",
            "text",
            "width_300px",
            $aICAdr[$nDefIdx]['Bezeichnung'],
            $sReadOnly,
            "",
            "",
            "",
            3,
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR oeffnen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Telephone", "ohne_rahmen text_norm", "", 1);
        HtmlMakeInputField(
            "Tel",
            "text",
            "width_150px",
            $aICAdr[$nDefIdx]['Tel'],
            $sReadOnly,
            "",
            "",
            "",
            3,
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR oeffnen

        HtmlTrOpen();                                                    // TR oeffnen
        $aICAdr[$nDefIdx]['Tel24h'] == 1 ? $sChk = "checked" : $sChk = "";
        HtmlMakeLabel("Tel 24h ", "ohne_rahmen text_norm", "", 1);
        HtmlMakeInputField("Tel24h", "checkbox", "", $sTel24h, $bReadOnly, "", $sChk, "", 3, "class='ohne_rahmen'");
        HtmlTrClose();                                                    // TR oeffnen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Email", "ohne_rahmen text_norm", "", 1);
        HtmlMakeInputField(
            "Email",
            "text",
            "width_250px",
            $aICAdr[$nDefIdx]['Email'],
            $sReadOnly,
            "",
            "",
            "",
            3,
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR oeffnen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Fax", "ohne_rahmen text_norm", "", 1);
        HtmlMakeInputField(
            "Fax",
            "text",
            "width_250px",
            $aICAdr[$nDefIdx]['Fax'],
            $sReadOnly,
            "",
            "",
            "",
            3,
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR oeffnen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Telex", "ohne_rahmen text_norm", "", 1);
        HtmlMakeInputField(
            "Telex",
            "text",
            "width_250px",
            $aICAdr[$nDefIdx]['Telex'],
            $sReadOnly,
            "",
            "",
            "",
            3,
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR oeffnen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Web", "ohne_rahmen text_norm", "", 1);
        HtmlMakeInputField(
            "Web",
            "text",
            "width_250px",
            $aICAdr[$nDefIdx]['Web'],
            $sReadOnly,
            "",
            "",
            "",
            3,
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR oeffnen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Zip Code", "ohne_rahmen text_norm", "", 1);
        HtmlMakeInputField(
            "Plz",
            "text",
            "width_60px",
            $aICAdr[$nDefIdx]['Plz'],
            $sReadOnly,
            "",
            "",
            "",
            3,
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR oeffnen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Town", "ohne_rahmen text_norm", "", 1);
        HtmlMakeInputField(
            "Ort",
            "text",
            "width_250px",
            $aICAdr[$nDefIdx]['Ort'],
            $sReadOnly,
            "",
            "",
            "",
            3,
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR oeffnen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Street", "ohne_rahmen text_norm", "", 1);
        HtmlMakeInputField(
            "Street",
            "text",
            "width_250px",
            $aICAdr[$nDefIdx]['Street'],
            $sReadOnly,
            "",
            "",
            "",
            3,
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR oeffnen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Country", "ohne_rahmen text_norm", "", 1);
        HtmlMakeInputField(
            "Country",
            "text",
            "width_250px",
            $aICAdr[$nDefIdx]['Country'],
            $sReadOnly,
            "",
            "",
            "",
            3,
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR oeffnen

        HtmlSubTableEnd();
    } // EditAdrEntries()


    //---------------------------------------------------------------------------
    //- Name		:	GetICAdress												-
    //- Descript	:	Important Adress aus DB lesen							-
    //- Args		:	(int)	 $nDsnr				- Datensatz ID				-
    //-					(int) 	 $nClientID			- Client ID					-
    //-					(bool)	 $bPrivatAdr		- Meine Adressen anzeigen	-
    //-					(int)	 $nIcMenu			- IC Menu ID				-
    //-					(int)	 $nRegionId			- Region ID					-
    //- Ret-Values	:	keine (void)											-
    //- created		:	 8.09.2014 - B. Fischer									-
    //- change		:															-
    //---------------------------------------------------------------------------

    function GetICAdress($nDsnr, $nClientID, $nIcMenu, $bPrivatAdr, $nRegionId)
    {
        $sRegion = "";
        $nAdrID = $bPrivatAdr == true ? $nClientID : 0;

        if ($nDsnr == 0) {
            $sSqlGleich = " SELECT	ID
						FROM	lov_areas
						WHERE	Gleich = (SELECT Gleich FROM lov_areas WHERE ID = ".$nRegionId.")
					  ;";
            //ProtocN("ImportantContacts: sSqlGleich", $sSqlGleich, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $db = new db();
            $aGleich = $db->GetDBAssoc($sSqlGleich);
            unset($db);

            if ((is_countable($aGleich) ? count(
                    $aGleich
                ) : 0) > 0)                                    // Gleiche Regionen ?
            {
                foreach ($aGleich AS $aGleichEntry) {
                    $sRegion .= $aGleichEntry['ID'].",";                // Aneinander ketten
                } // foreach
                $sRegion = substr_replace($sRegion, "", -1);            // letztes Komma entfernen
            } else {
                $sRegion = $nRegionId;
            }                                    // Region direkt uebernehmen

            $sSql = "	SELECT		ica.*
					FROM		ImportantContactAdr	AS	ica
					WHERE		ica.ClientID = ".$nAdrID."
								AND ica.MenuID = ".$nIcMenu."
								AND Region IN (".$sRegion.")
					ORDER BY	ica.Bezeichnung
				;";
        } else {
            $sSql = "	SELECT		ica.*
					FROM		ImportantContactAdr	AS	ica
					WHERE		ID = ".$nDsnr."
				;";
        }
        //ProtocN("ImportantContacts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aICAdress = $db->GetDBAssoc($sSql);
        unset($db);

        return $aICAdress;
    } // GetICAdress()


    //---------------------------------------------------------------------------
    //- Name		:	GetICMenu												-
    //- Descript	:	Important Adress Menu aus DB lesen						-
    //- Args		:	(int) 	 $nClientID			- Client ID					-
    //- Ret-Values	:	keine (void)											-
    //- created		:	 8.09.2014 - B. Fischer									-
    //- change		:															-
    //---------------------------------------------------------------------------

    function GetICMenu($nClientID)
    {
        $sSql = "	SELECT		icm.*
				FROM		ImportantContactMenu	AS	icm
				ORDER BY	icm.SortOrder
			;";
        //ProtocN("ImportantContacts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aICMenu = $db->GetDBAssoc($sSql);
        unset($db);

        return $aICMenu;
    } // GetICMenu()


    //---------------------------------------------------------------------------
    //- Name		:	GetICMenuNameById										-
    //- Descript	:	Important Adress MenuName Anhand der ID aus DB lesen	-
    //- Args		:	(int) 	 $nIcMenu			- Adress Menu ID			-
    //- Ret-Values	:	keine (void)											-
    //- created		:	 8.09.2014 - B. Fischer									-
    //- change		:															-
    //---------------------------------------------------------------------------

    function GetICMenuNameById($nIcMenu)
    {
        $sMenuName = "";

        $sSql = "	SELECT	MenuName 
				FROM	ImportantContactMenu
				WHERE	ID = ".$nIcMenu."
			;";
        //ProtocN("ImportantContacts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDummy = $db->GetSqlValue($sSql, $sMenuName);
        unset($db);

        return $sMenuName;
    } // GetICMenuNameById()


    //---------------------------------------------------------------------------
    //- Name		:	SaveAdress												-
    //- Descript	:	Adresse speichern										-
    //- Args		:	(array)	 $aPostData			- POST Daten				-
    //-					(int)	 $nDsnr				- Datensatz Nr				-
    //-					(bool)	 $bPrivatAdr		- Privat Adr Flag			-
    //-					(int)	 $nRegionId			- Region ID					-
    //-					(int)	 $nClientID			- Client ID					-
    //- Ret-Values	:	keine (void)											-
    //- created		:	 8.09.2014 - B. Fischer									-
    //- change		:	16.10.2014 - B. Fischer									-
    //-						- MSSqlRealEscapeString() eingebunden				-
    //---------------------------------------------------------------------------

    function SaveAdress($aPostData, $nDsnr, $nIcMenu, $bPrivatAdr, $nRegionId, $nClientID)
    {
        global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
        $sMsg = "";                                                // Messagestring

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            DebugArray($aPostData);                                        // Debugausgabe des Arrays
        }

        $sRegion = MSSqlRealEscapeString(SecureInput($aPostData['Region']));
        $sBezeichnung = trim(MSSqlRealEscapeString(SecureInput($aPostData['Bezeichnung'])));
        $sTel = trim(SecureInput($aPostData['Tel']));
        $sEmail = trim(SecureInput($aPostData['Email']));
        $sFax = trim(SecureInput($aPostData['Fax']));
        $sTelex = trim(SecureInput($aPostData['Telex']));
        $sWeb = trim(SecureInput($aPostData['Web']));
        $sPlz = trim(SecureInput($aPostData['Plz']));
        $sOrt = trim(MSSqlRealEscapeString(SecureInput($aPostData['Ort'])));
        $sStreet = trim(MSSqlRealEscapeString(SecureInput($aPostData['Street'])));
        $sCountry = trim(MSSqlRealEscapeString(SecureInput($aPostData['Country'])));

        isset($aPostData['Tel24h']) ? $nTel24h = 1 : $nTel24h = 0;
        $bPrivatAdr == 1 ? $nClient = $nClientID : $nClient = 0;

        if ($nDsnr == 0) {
            $sSql = "	INSERT INTO ImportantContactAdr
									(
										MenuID
										, Region
										, Bezeichnung
										, Tel
										, Tel24h
										, Email
										, Fax
										, Telex
										, Web
										, Plz
										, Ort
										, Street
										, Country
										, ClientID
									)
								VALUES
									(
										".$nIcMenu."
										, ".$sRegion."
										, '".$sBezeichnung."'
										, '".$sTel."'
										, ".$nTel24h."
										, '".$sEmail."'
										, '".$sFax."'
										, '".$sTelex."'
										, '".$sWeb."'
										, '".$sPlz."'
										, '".$sOrt."'
										, '".$sStreet."'
										, '".$sCountry."'
										, ".$nClient."
									)
						;";
        } else {
            $sSql = "	UPDATE 	ImportantContactAdr
					SET		MenuID			= ".$nIcMenu."
							, Region		= ".$sRegion."
							, Bezeichnung	= '".$sBezeichnung."'
							, Tel			= '".$sTel."'
							, Tel24h		= ".$nTel24h."
							, Email			= '".$sEmail."'
							, Fax			= '".$sFax."'
							, Telex			= '".$sTelex."'
							, Web			= '".$sWeb."'
							, Plz			= '".$sPlz."'
							, Ort			= '".$sOrt."'
							, Street		= '".$sStreet."'
							, Country		= '".$sCountry."'
							, ClientID		= ".$nClient."

							WHERE	ID 	  	= ".$nDsnr."
			;";
        }
        //ProtocN("ImportantContacts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);

            if ($aDbResult == false) {
                ProtocN(
                    "ImportantContacts: Problems occurred when saving",
                    $sSql,
                    false,
                    __FUNCTION__,
                    __LINE__,
                    "Err.log"
                );
                $sMsg .= "ImportantContacts: Problems occurred when saving <br>";
            }
        } else {
            ProtocN("ImportantContacts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        return $sMsg;
    } // SaveAdress()


    //---------------------------------------------------------------------------
    //- Name		:	SelectRegion											-
    //- Descript	:	Region auswaehlen										-
    //- Args		:	(int) 	 $nMenuId			- Menu ID					-
    //-					(int)	 $nRegionId			- Region ID					-
    //-					(int)	 $nDsnr				- Datensatz Nr				-
    //- Ret-Values	:	keine (void)											-
    //- created		:	 8.09.2014 - B. Fischer									-
    //- change		:															-
    //---------------------------------------------------------------------------

    function SelectRegion($nMenuId, $nRegionId, $nDsnr)
    {
        $nCols = null;
        $sSql = "SELECT ID, Name FROM lov_areas WHERE deleted IS NULL ORDER BY sort, name;";
        //ProtocN("ImportantContacts: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aRegions = $db->GetDBAssoc($sSql);
        unset($db);
        //DebugArray($aRegions, "ImportantContacts - SelectRegion - aRegions");

        HtmlSubTableStart($nCols, "width_100pr", "");
        HtmlTrOpen();                                                    // TR oeffnen
        HTMLSpaceline("ohne_rahmen", 10, 4, 15);                        // Leerzeile ausgeben (Abstand)
        echo "<TD colspan='4' class='ohne_rahmen text_norm'>Select region: \n";

        if ($nDsnr == 0) {
            echo "<SELECT name='Region' id='Region' onchange=\"javascript:SelRegion('".$nMenuId."', this.options[this.selectedIndex].value); return true;\">\n";
        } else {
            echo "<SELECT name='Region' id='Region'>\n";
        }

        echo "<OPTION value=0> </OPTION>\n";

        foreach ($aRegions AS $nRegionKey => $aRegionValue) {
            $aRegionValue['ID'] == $nRegionId ? $sSelect = " selected" : $sSelect = "";
            echo "<OPTION value='".$aRegionValue['ID']."' ".$sSelect."> ".$aRegionValue['Name']."</OPTION>\n";
        } // foreach

        echo "</SELECT>\n";
        echo "</TD>\n";
        HtmlTrClose();                                                    // TR oeffnen
        HtmlSubTableEnd();
    } // SelectRegion()


    //---------------------------------------------------------------------------
    //- Name		:	ShowAdrEntries											-
    //- Descript	:	Adressen anzeigen										-
    //- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
    //-					(int)	 $nBerID		- Berechtigungs ID				-
    //-					(int) 	 $nMenuID		- Menue ID						-
    //-					(int)	 $nIcMenu		- IC Menu ID					-
    //-					(array)	 $aICAdr		- Adress Array					-
    //-					(int)	 $nCols			- Spalten						-
    //-					(int)	 $nRegionId		- Region ID						-
    //-					(bool)	 $bPrivatAdr	- Meine Adressen anzeigen		-
    //- Ret-Values	:	keine (void)											-
    //- created		:	 8.09.2014 - B. Fischer									-
    //- change		:															-
    //---------------------------------------------------------------------------

    function ShowAdrEntries($aBerechtigung, $nBerID, $nMenuID, $nIcMenu, $aICAdr, $nCols, $nRegionId, $bPrivatAdr)
    {
        HtmlSubTableStart($nCols, "width_100pr");                        // Sub Table oeffnen
        HtmlEmptyTabColums($nCols, "ohne_rahmen");                        // Tab Spalten formatieren

        foreach ($aICAdr AS $aICAdrEntry) {
            HtmlTrOpen();                                                // TR oeffnen
            HtmlMakeLabel($aICAdrEntry['Bezeichnung'], "ohne_rahmen text_bold", "", ($nCols - 1));
            if ($aBerechtigung[$nBerID]['RW'] == 1) {
                HtmlMakeInputField(
                    "e".$aICAdrEntry['ID'],
                    "button",
                    "button_tiny",
                    "edit",
                    true,
                    "",
                    "",
                    "onclick=\"javascript:ICPerform('".$nMenuID."', 'edit', '".$nRegionId."', '".$aICAdrEntry['ID']."', '".$nIcMenu."', '".$bPrivatAdr."');\"",
                    1,
                    "class='ohne_rahmen'"
                );
            } else {
                HtmlLeerTd(1, "ohne_rahmen");
            }
            HtmlTrClose();                                                // TR oeffnen

            if (trim($aICAdrEntry['Tel']) != "") {
                HtmlTrOpen();                                            // TR oeffnen
                $sTel24h = $aICAdrEntry['Tel24h'] == 1 ? "(24hrs)" : "";
                HtmlMakeLabel("Telephone ".$sTel24h, "ohne_rahmen text_norm", "", 1);
                HtmlMakeLabel($aICAdrEntry['Tel'], "ohne_rahmen text_norm", "", 3);
                HtmlTrClose();                                            // TR oeffnen
            }

            if (trim($aICAdrEntry['Email']) != "") {
                $sMail = "mailto:".$aICAdrEntry['Email'];
                HtmlTrOpen();                                            // TR oeffnen
                HtmlMakeLabel("Email ", "ohne_rahmen text_norm", "", 1);
                echo "<TD colspan='3' class='ohne_rahmen text_norm' >  <a href='".$sMail.";'> ".$aICAdrEntry['Email']."</a></TD>\n";
                HtmlTrClose();                                            // TR oeffnen
            }

            if (trim($aICAdrEntry['Fax']) != "") {
                HtmlTrOpen();                                            // TR oeffnen
                HtmlMakeLabel("Fax ", "ohne_rahmen text_norm", "", 1);
                HtmlMakeLabel($aICAdrEntry['Fax'], "ohne_rahmen text_norm", "", 3);
                HtmlTrClose();                                            // TR oeffnen
            }

            if (trim($aICAdrEntry['Telex']) != "") {
                HtmlTrOpen();                                            // TR oeffnen
                HtmlMakeLabel("Telex ", "ohne_rahmen text_norm", "", 1);
                HtmlMakeLabel($aICAdrEntry['Telex'], "ohne_rahmen text_norm", "", 3);
                HtmlTrClose();                                            // TR oeffnen
            }

            if (trim($aICAdrEntry['Web']) != "") {
                $sLink = "https://".$aICAdrEntry['Web'];
                HtmlTrOpen();                                            // TR oeffnen
                HtmlMakeLabel("Web ", "ohne_rahmen text_norm", "", 1);
                echo "<TD colspan='3' class='ohne_rahmen text_norm' >  <a href='".$sLink."' target='blank'> ".$aICAdrEntry['Web']." </a></TD>\n";
                HtmlTrClose();                                            // TR oeffnen
            }

            if (trim($aICAdrEntry['Ort']) != "") {
                HtmlTrOpen();                                            // TR oeffnen
                HtmlMakeLabel("Ort ", "ohne_rahmen text_norm", "", 1);
                HtmlMakeLabel($aICAdrEntry['Plz']." ".$aICAdrEntry['Ort'], "ohne_rahmen text_norm", "", 3);
                HtmlTrClose();                                            // TR oeffnen
            }

            if (trim($aICAdrEntry['Street']) != "") {
                HtmlTrOpen();                                            // TR oeffnen
                HtmlMakeLabel("Street ", "ohne_rahmen text_norm", "", 1);
                HtmlMakeLabel($aICAdrEntry['Street'], "ohne_rahmen text_norm", "", 3);
                HtmlTrClose();                                            // TR oeffnen
            }

            if (trim($aICAdrEntry['Country']) != "") {
                HtmlTrOpen();                                            // TR oeffnen
                HtmlMakeLabel("Country ", "ohne_rahmen text_norm", "", 1);
                HtmlMakeLabel($aICAdrEntry['Country'], "ohne_rahmen text_norm", "", 3);
                HtmlTrClose();                                            // TR oeffnen
            }

            HTMLSpaceline("", 10, 1, 15);                                // Leerzeile ausgeben (Abstand)

        } // foreach

        HtmlSubTableEnd();                                                // Sub Table schliessen
    } // ShowAdrEntries()


?>
