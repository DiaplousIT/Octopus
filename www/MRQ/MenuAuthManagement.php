<?php

//---------------------------------------------------------------------------
//- Name	:	MenuAuthManagement.php										-
//- Descript:	Aufbau der Menueverwaltung fuer Berechtigungen				-
//-				Die Daten fuer das Menue stehen komplett in der Datenbank	-
//-				und koennen hierueber verwaltet/sortiert werden				-
//- created	:	19.02.2009 - B. Fischer										-
//- change	:	24.07.2013 - B. Fischer										-
//-					- ShowMenu()					geaendert				-
//-				10.10.2013 - B. Fischer										-
//-					- Group edit_intern zugelassen							-
//-						edit_intern bekommt aber Admins nicht zu sehen		-
//-					- SelectAuthUser()				geaendert				-
//-				27.01.2014 - B. Fischer										-
//-					- SelectAuthUser()				geaendert				-
//-					- Externe User bekommen keine Intern + Admin zu sehen	-
//-					- $_SESSION['CsrfToken']	eingebunden					-
//-					- SaveMenuAuthManagement()			geaendert			-
//-																			-
//-				 5.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				19.09.2016 - B. Fischer										-
//-					- SaveMenuAuthManagement()			geaendert			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    ShowMenu();
    GetMenuSpalten();
    SaveMenuAuthManagement();
    SelectAuthUser();
    GetAccessByMenuAndUser();
    GetAccessByUserId();
    */


    require_once('lib/constant.php');                                    // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                        // Lib Funktionen
    require_once('lib/functions.php');                                    // Locale Lib Funktion


//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
    $nUID = $_SESSION['UID'];                                    // User ID
    $aBerechtigung = $_SESSION['Auth'];                                // Berechtigungsarray
    $nBerID = -1;                                                // BerechtigungsID
    $nMenuID = $_GET['B'];                                        // MenuID
    $sName = "MenuAuthManagement";                                // Name HTML Funktion
    $sHelpFile = "";                                                // Hilfedatei
    $sOriginalFile = basename(__FILE__);                                // Original Filename
    $sMode = $_GET['mode'];                                    // Modus uebernehmen
    $sKey = $_GET['key'];                                        // Datensatznummer
    $sTable = "Menu";                                            // DB Tabellenname
    $sTitle = "Menu Access Management";                            // Fenstertitel
    $sMsg = "";                                                // Feld fuer Messages
    $bDeb = false;
    $aMenu = [];
    $aSpalte = [];


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }

    if ($_SESSION['CsrfToken'] == '') {
        $_SESSION['CsrfToken'] = md5(uniqid(random_int(0, mt_getrandmax()), true));
    }


//---
// ein Client darf hier nur seine eigenen User sehen
//---
    $aUserData1 = GetUserDetailsByUserId($nUID);                    // Daten des handelnden Users holen

    $bAdmin = strtoupper($aUserData1[1]['position']) == "ADMIN";
    $bIntern = strtoupper($aUserData1[1]['position']) == "EDIT_INTERN";
    $bExtern = strtoupper($aUserData1[1]['position']) == "EDIT_EXTERN";

    $nClientId = 0;
    if (!$bAdmin && !$bIntern) {
        if (isset($aUserData1[1]['fk_company']) && $aUserData1[1]['fk_company'] != '') {
            $nClientId = $aUserData1[1]['fk_company'];
        } else {
            $nClientId = 0;
        }                                                // das ist MRQ!
    }


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['deb']) ? $bDeb = true : "";
    isset($_GET['u']) && $_GET['u'] != "" ? $nUserID = $_GET['u'] : $nUserID = 0;            // User ID aus GET
    isset($_POST['u']) && $_POST['u'] != "" ? $nUserID = SecureInput(
        $_POST['u']
    ) : "";                    // 		oder POST speichern
    isset($_GET['n']) && $_GET['n'] == "1" ? $bNewUser = true : $bNewUser = false;    // Neuer User mit Defaulteinstellungen

    $aUserData2 = GetUserDetailsByUserId($nUserID);                    // Daten des gewaehlten(!) Users lesen
    $sRoleID = $aUserData2[1]['role'];
    $nParentId = $aUserData2[1]['fk_parent'];

    if ($sMode == "save") {
        $sMsg = SaveMenuAuthManagement($_POST, $nUserID, $sTable, $sRoleID);    // Neue Einstellungen speichern
    }


//---
//- JavaScript
//---
    $sJs = "

			function new_save_doit(mode, key, menu)
			{
				if (mode == 'delete') 
				{
					if (!confirm('You really want to delete this?') == true)
						return;
				}

				if (mode == 'cancel')
				{
					var s = 'Cancelling means the data you have entered since the last saving will be lost!\\n ' +
					        'Do you really want to cancel?';
					if (confirm(s) == false)
					return;
				}

				document.data.action='".$sOriginalFile."?B=".$nMenuID."&mode='+mode+'&key='+key+'&m='+menu;
				document.data.submit();
			} // new_save_doit()


			function UserChanged(obj) 
			{
				var idx	  = obj.selectedIndex;
				var o	  = document.getElementById('role');
				var value = obj.options[idx].value;
				//alert(value);

				if (o) 
				{
					o.innerHTML = '&nbsp;reading data ...';
				}
			 	self.location='".$sOriginalFile."?B=".$nMenuID."&u='+value; 
			} // UserChanged

		";


//---
//- HTML Header Bereich erzeugen
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);        // HTML Header aufbauen (lib)
    HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg);
    SelectAuthUser($nMenuID, $nUserID, $sOriginalFile, $sRoleID, $nClientId, $bAdmin, $bIntern, $bExtern);


//---
//- Menu Eigener Daten-/Tabellenbereich 
//---
    if ($nUserID > 0)                                                    // Accessverwaltung nur anzeigen, wenn Benutzer bekannt.
    {
        if (($bAdmin == 0 && $bIntern == 0) && (strtoupper(GetPositionByUserId($nUserID)) != "EDIT_EXTERN")) {
            die("Not authorized to use!!");
        }

        $aMenu = GetMenuDataFromDb($sRoleID);                            // Menuedaten aus DB holen
        //DebugArray($aMenu, "DataFromDb - aMenu");						// Debugausgabe des Arrays
        // ggf. das Menue reduzieren um diejenigen Menuepunkte, fuer die der Parent (Sub-Admin) keine Berechtigung hat
        $aMenu = CheckParentAccess($aMenu, $nParentId);
        //DebugArray($aMenu, "nach CheckParentAccess - aMenu");			// Debugausgabe des Arrays
        ShowMenu($aMenu, $aBerechtigung, $nUserID, $nParentId);            // Menue anzeigen
    }


//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);                                                // HTML Bodyende (lib)
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---
//- Funktionen --------------------------------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		: 	ShowMenu												-
//- Descript	:	Anzeige (Ausgabe) des HTML Menues						-
//- Args		:	(array)  $aMenu			- Menudaten aus DB				-
//-					(array)  $aBerechtigung - Berechtigungen				-
//-					(int)	 $nUserID		- User ID						-
//-					(bool)	 $bNewUser		- Neuer Benutzer				-
//- Ret-Values	:	keine (void)											-
//- created		:	 2.08.2010 - B. Fischer									-
//- change		:	 8.09.2010 - B. Fischer									-
//-						- Deaktivierte Menuepunkte nicht anzeigen			-
//-						- GetGroupByUserId() eingebunden					-
//-					24.07.2013 - B. Fischer									-
//-						- 2nd Headline mit Abstand "H" eingebunden			-
//---------------------------------------------------------------------------

    function ShowMenu($aMenu, $aBerechtigung, $nUserID, $nParentId, $bNewUser = false)
    {
        $nLine = 1;

        HtmlSubTableStart();                                            // Neue Tabelle
        HTMLSpaceline("ohne_rahmen", 8, 1, 15);                            // Leerzeile ausgeben (Abstand)

        echo "<TR>\n";

        for ($i = 1; $i <= MENU_SPALTEN; $i++)                            // Ueber jede Spalte
        {
            $aSpalte = GetMenuSpalten($aMenu, $i);                        // Spaltendaten ermitteln

            echo "	<TD class='ohne_rahmen' style='vertical-align:top;'>\n";            // Spalte anlegen
            echo "		<TABLE class='table' cellSpacing=1 cellPadding=1 style='border:solid 1px;'>\n";        // Eine eigene Tabelle je Spalte
            echo "		<TR>\n";
            echo "		<TD class='ohne_rahmen' rowspan=2>&nbsp;</TD>\n";
            echo "		<TD class='ohne_rahmen' colspan=2 align=center> Access </TD>\n";
            echo "		</TR>\n";
            echo "		<TR>\n";
            echo "		<TD class='ohne_rahmen norm_text' style='text-align:center;'> Show </TD>\n";
            echo "		<TD class='ohne_rahmen norm_text' style='text-align:center;'> Write </TD>\n";
            echo "		</TR>\n";

            if (empty($aSpalte)) {
                echo "		<TR>\n";
                HtmlMakeInputField(
                    "mm:0:leer:0",
                    "button",
                    "menu_headbutton",
                    "-",
                    true,
                    "",
                    "",
                    "",
                    1,
                    "class=ohne_rahmen"
                );
                echo "<TD class='ohne_rahmen norm_text'> &nbsp; </TD>\n";
                echo "<TD class='ohne_rahmen norm_text'> &nbsp; </TD>\n";
                echo "		</TR>\n";
            }

            foreach ($aSpalte AS $sKey => $sEntry)                        // Spalteninhalt ausgeben
            {
                //protoc("Menu.php - ShowMenu: sEntry", print_r($sEntry, true), DEBUG_LOGFILE);
                $sText = $sEntry['Text'];

                if ($sEntry['Abstand'] == -1)                            // Deaktiviert ??
                {
                    continue;
                }

                if (($sEntry['Line'] != 0) && ($sEntry['Line'] > ($nLine + 1))) {
                    $sEntry['Abstand'] == "H" ? $nAbstand = 40 : $nAbstand = $sEntry['Abstand'];
                    HTMLSpaceline("td_ohneRahmen", 0, 1, $nAbstand);
                }

                $nLine = $sEntry['Line'];
                $aMenuAccess = GetAccessByMenuAndUser($sEntry['ID'], $nUserID);
                //DebugArray($aMenuAccess);		// Debugausgabe des Arrays

                if ($nParentId > 0) {
                    $aParentAccess = GetAccessByMenuAndUser($sEntry['ID'], $nParentId);
                    //DebugArray($aParentAccess);						// Debugausgabe des Arrays
                } else {
                    $aParentAccess = [];
                }

                if (($sEntry['Line'] == 0) ||                            // Ueberschrift ??
                    ($sEntry['Abstand'] == "H"))                        // Sub Ueberschrift ?
                {
                    echo "<TR>\n";
                    HtmlMakeInputField(
                        "mm:".$sEntry['ID'].":".$aMenuAccess[1]['ID'],
                        "button",
                        "menu_headbutton",
                        $sText,
                        true,
                        "",
                        "",
                        "",
                        1,
                        "class=ohne_rahmen",
                        "",
                        false,
                        0,
                        false
                    );
                    $aMenuAccess[1]['Activ'] == 1 ? $sSelected = "checked" : $sSelected = "";
                    HtmlMakeInputField(
                        "mas:".$sEntry['ID'].":".$aMenuAccess[1]['ID'],
                        "checkbox",
                        "ohne_rahmen",
                        1,
                        true,
                        "",
                        $sSelected,
                        "",
                        1,
                        "class=ohne_rahmen",
                        "",
                        false,
                        0,
                        false
                    );
                    echo "<TD class='ohne_rahmen' colspan=2> &nbsp; </TD>\n";
                    echo "</TR>\n";
                    HTMLSpaceline("ohne_rahmen", 0, "1", "6");
                } else {
                    echo "<TR>\n";
                    HtmlMakeInputField(
                        "mm:".$sEntry['ID'].":".$aMenuAccess[1]['ID'],
                        "button",
                        "menu_input",
                        $sText,
                        true,
                        "",
                        "",
                        "",
                        1,
                        "class=ohne_rahmen",
                        "",
                        false,
                        0,
                        false
                    );
                    $aMenuAccess[1]['Activ'] == 1 ? $sSelected = "checked" : $sSelected = "";
                    HtmlMakeInputField(
                        "mas:".$sEntry['ID'].":".$aMenuAccess[1]['ID'],
                        "checkbox",
                        "",
                        1,
                        true,
                        "",
                        $sSelected,
                        "",
                        1,
                        "class=ohne_rahmen",
                        "",
                        false,
                        0,
                        false
                    );
                    if (empty($aParentAccess) || $aParentAccess[1]['RW'] == 1) {
                        $aMenuAccess[1]['RW'] == 1 ? $sSelected = "checked" : $sSelected = "";
                        HtmlMakeInputField(
                            "maw:".$sEntry['ID'].":".$aMenuAccess[1]['ID'],
                            "checkbox",
                            "",
                            1,
                            true,
                            "",
                            $sSelected,
                            "",
                            1,
                            "class=ohne_rahmen",
                            "",
                            false,
                            0,
                            false
                        );
                    } else {
                        echo "<TD class='ohne_rahmen' colspan=2> &nbsp; </TD>\n";
                    }
                    echo "</TR>\n";
                }
            } // foreach
            echo "		</TABLE>\n";                                    // Spaltentabelle Schliessen
            echo "	</TD>\n";                                            // Spalte beenden
        } // for

        HtmlMakeInputField("u", "hidden", "", $nUserID, true);
        HtmlMakeInputField("CsrfT", "hidden", "", $_SESSION['CsrfToken'], true);

        echo "</TR>\n";
        HtmlSubTableEnd();                                                // Tabelle beenden
    } // ShowMenu()


//---------------------------------------------------------------------------
//- Name		: 	GetMenuSpalten											-
//- Descript	:	Daten fuer jede Menuespalte aus dem Menu Array lesen	-
//- 				Es wird so aus dem Datenbank Menuarray jeweils ein 		-
//-					Spaltenarray erstellt.									-
//- Args		:	(array)  $aMenu		- Menudaten aus DB					-
//-					(int)	 $nSpalte	- Spaltennummer						-
//- Ret-Values	:	(array) $aSpalte	- Array mit Spaltendaten			-
//- created		:	 2.08.2010 - B. Fischer									-
//- change		:	 6.09.2010 - B. Fischer									-
//-						- Ausnahme: Logout eingebunden						-
//---------------------------------------------------------------------------

    function GetMenuSpalten($aMenu, $nSpalte)
    {
        global $bDeb;
        $aSpalte = [];
        //protoc("MenuAuthManagement - GetMenuSpalten: nSpalte", $nSpalte, DEBUG_LOGFILE);

        foreach ($aMenu AS $aMenuEntry) {
            $bDeb == true ? protoc(
                "Menu.php - GetMenuSpalten: aMenuEntry",
                print_r($aMenuEntry, true),
                DEBUG_LOGFILE
            ) : "";
            if ($aMenuEntry['Spalte'] == $nSpalte) {
                $aSpalte[] = $aMenuEntry;
            }
        } // foreach

        //protoc("MenuAuthManagement - GetMenuSpalten: aSpalte", print_r($aSpalte, true), DEBUG_LOGFILE);
        return $aSpalte;
    } // GetMenuDataFromDb()


//---------------------------------------------------------------------------
//- Name		:	CheckParentAccess										-
//- Descript	: 	Vergleicht das uebergebene Menue mit den Berechtigungen	-
//-						des Parent-Users und entfernt alle Menueitems, fuer -
//-						die der Parent nicht berechtigt ist					-
//- Args		:	(array)	$aMenu		- das Menue fuer den gewaehlten User-
//-					(int)	$nParentId	- falls > 0 die ID des Parent-Users -
//-													(Sub-Admin)				-
//- Ret-Values	:	(array)	$aMenu2		- evtl. reduziertes Menue			-
//- created		:	14.01.2013	A.Bruckardt 								-
//-	change		:															-
//---------------------------------------------------------------------------

    function CheckParentAccess($aMenu, $nParentId)
    {
        if (!($nParentId > 0))                                            // nothing to do
        {
            return $aMenu;
        }

        $aMenu2 = [];
        foreach ($aMenu AS $aMenuEntry) {
            //ProtocN("LIB: aMenuEntry['ID']", $aMenuEntry['ID'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $nAuth = GetMenuAccess($aMenuEntry['ID'], $nParentId);

            if ($nAuth == 1) {
                $aMenu2[] = $aMenuEntry;
            }
        } // foreach

        return $aMenu2;
    } // CheckParentAccess


//---------------------------------------------------------------------------
//- Name		:	SaveMenuAuthManagement									-
//- Descript	:	Die erfassten Menu Positionierungsdaten in DB schreiben	-
//- Args		:	(array)  $aPostData		- POST Daten					-
//-					(int)	 $nUserID		- User ID						-
//-					(string) $sTable		- Tabellenname					-
//-					(string) $sRoleID		- Role ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	31.08.2010 - B. Fischer									-
//- changes		:	27.01.2014 - B. Fischer									-
//-						- CSRF Token eingebunden							-
//-					19.09.2016 - B. Fischer									-
//-						- split() gegen preg_split() ausgetauscht			-
//---------------------------------------------------------------------------

    function SaveMenuAuthManagement($aPostData, $nUserID, $sTable, $sRoleID)
    {
        $sMsg = "";                                                // Message String
        $nMenuId = GetMenuID("logout.php", $sRoleID);                // Menue ID ermitteln
        $nUserMenuId = GetMenuID("UserVerwaltung.php", $sRoleID);        // Menue ID UserVerwaltung
        $aOldAccess = GetAccessByUserId($nUserID);                        // Alle alten Eintraege aus DB lesen
        //DebugArray($aOldAccess);										// Debugausgabe des Arrays


//---
//- CSRF Pruefung
//---
        $sCsrfT = SecureInput($aPostData['CsrfT']);

        if ($sCsrfT != $_SESSION['CsrfToken']) {
            header("Location:Menu.php");

            return "Not authorized to use!!";
        }


//---
//- Werte aus POST Array zerlegen und in ein eigenes Array schreiben
//---
        foreach ($aPostData AS $nPostKey => $sPostVar)                    // Variablen aus POST herausziehen
        {
            //printf("nPostKey=(%s), sPostVar=(%s)<br>\n", $nPostKey, $sPostVar);
            if (strlen((string)$nPostKey) >= 4) {
                if (substr_compare($nPostKey, "mas:", 0, 4) === 0)        // Kennzeichen SHOW im POST Var enthalten ?
                {
                    $aTmp = preg_split('/[\:]+/', (string)$nPostKey, -1, PREG_SPLIT_DELIM_CAPTURE);
                    $sIdentifier = $aTmp[0];
                    $nMenuID = $aTmp[1];
                    $nDsNr = $aTmp[2];
                    //printf("sIdentifier=(%s), $nMenuID=(%s), nDsNr=(%s), sPostVar=(%s)<br>\n", $sIdentifier, $nMenuID, $nDsNr, print_r($sPostVar, true));
                    $aMenuAccess[$nDsNr] = $sPostVar;                    // Schluesselwort + Wert ins Array schreiben
                } elseif (substr_compare($nPostKey, "maw:", 0, 4) === 0)    // Kennzeichen RW im POST Var enthalten ?
                {
                    $aTmp = preg_split('/[\:]+/', (string)$nPostKey, -1, PREG_SPLIT_DELIM_CAPTURE);
                    $sIdentifier = $aTmp[0];
                    $nMenuID = $aTmp[1];
                    $nDsNr = $aTmp[2];
                    //printf("sIdentifier=(%s), $nMenuID=(%s), nDsNr=(%s), sPostVar=(%s)<br>\n", $sIdentifier, $nMenuID, $nDsNr, print_r($sPostVar, true));
                    $aWriteAccess[$nDsNr] = $sPostVar;                    // Schluesselwort + Wert ins Array schreiben
                }
            }
        } // foreach


//---
//- Neue Berechtigungen in die Datenbank schreiben
//---
        foreach ($aOldAccess AS $nOldKey => $sOldVar) {
            $aMenuAccess[$sOldVar['ID']] != "" ? $nMenuVal = 1 : $nMenuVal = 0;
            $aWriteAccess[$sOldVar['ID']] != "" ? $nWriteVal = 1 : $nWriteVal = 0;


//---
//- AUSNAHMEN......
//- Zur Sicherheit, damit sich der Admin nicht selbst aussperrt, wird ihm immer Schreibrecht auf Benutzerverwaltung gegeben.
//---
            if ((strtoupper(GetGroupByUserId($nUserID)) == "ADMIN") && ($sOldVar['MenuID'] == $nUserMenuId)) {
                $nWriteVal = 1;
            }


//---
//- Programmende wird immer zur Verfuegung gestellt.
//---
            if ($sOldVar['MenuID'] == $nMenuId) {
                $nMenuVal = 1;
            }


//---
//- SQL Query erstellen
//---
            $sSql = "	UPDATE	Berechtigungen
					SET 	Activ	= '".$nMenuVal."',
							RW		= '".$nWriteVal."'
					WHERE	ID = ".$sOldVar['ID']."
				;";
            //ProtocN("MenuAuthManagement: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $db = new db();
            $aDbResult = $db->execute($sSql);                            // Query ausfuehren
            unset($db);


            if ($aDbResult == false) {
                protoc("LandingStore: Problems occurred when saving sSqlUnion", $sSqlUnion, "Err.log");
                $sMsg .= "LandingStore: Problems occurred when saving sSqlUnion<br>";
            }

        } // foreach
        $sMsg = $sMsg == "" ? "Save complete" : "";

        return $sMsg;
    } // SaveMenuAuthManagement()


//---------------------------------------------------------------------------
//- Name		:	SelectAuthUser											-
//- Descript	:	HTML Selectionsbox (DropDown) User						-
//- Args		:	(int) 	 $nMenuID			- Menue ID					-
//-					(int) 	 $nUserID			- User ID					-
//-					(string) $sOriginalFile		- Dieser Filename hier		-
//-					(string) $sRoleID			- Role ID					-
//-					(int)	 $nClientId			- Client ID					-
//-					(bool)	 $bAdmin			- Admin Flag				-
//-					(bool)	 $bIntern			- Intern Flag				-
//-					(bool)	 $bExtern			- Extern Flag				-
//- Ret-Values	:	keine (void)											-
//- created		:	31.08.2010 - B. Fischer									-
//- changes		:	10.10.2013 - B. Fischer									-
//-						- Nur Admin darf Adminberechtigungen sehen			-
//-					27.01.2014 - B. Fischer									-
//-						- $bIntern, $bExtern zugefuegt						-
//---------------------------------------------------------------------------

    function SelectAuthUser($nMenuID, $nUserID, $sOriginalFile, $sRoleID, $nClientId, $bAdmin, $bIntern, $bExtern)
    {
        $sWhereAdd = null;
        HTMLSpaceline("ohne_rahmen", 1, 1, 15);                            // Leerzeile ausgeben (Abstand)
        $aUserIdListe = [];

        if ((string)$nClientId != '') {
            if ($nClientId == 0) {
                $sWhereAdd = " WHERE (fk_company IS NULL OR fk_company = 0)";
            } else {
                $sWhereAdd = " WHERE fk_company = ".$nClientId."";
            }
        }

        if (!$bAdmin) {
            if ($sWhereAdd != "") {
                $sWhereAdd .= " AND position != 'admin'";
            } else {
                $sWhereAdd = " WHERE position != 'admin'";
            }
        }

        $sSql = "	SELECT		User_ID			AS	UserID
								, LoginName		AS	Name
					FROM		lov_user
					".$sWhereAdd."
					ORDER BY name
				;";
        //ProtocN("MenuAuthManagement: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $db = new db();
        $aUsers = $db->GetDBAssoc($sSql);
        unset($db);

        echo "<TD class='norm_text ohne_rahmen'> Select User:\n";
        echo "<SELECT class=width_180px name='user' id='user' onChange=\"UserChanged(this);\">\n";
        echo "<OPTION value=''> </OPTION>\n";

        foreach ($aUsers AS $aUser) {
            $nUserID == $aUser['UserID'] ? $sSelect = " selected" : $sSelect = "";
            echo "<OPTION value='".$aUser['UserID']."' ".$sSelect."> ".$aUser['Name']."</OPTION>\n";
        } // foreach

        echo "</select>\n";
        $sText = $nUserID != 0 ? RoleId2Text($sRoleID) : '';
        echo "<span id='role' class='info'>&nbsp;".$sText."</span>";
        echo "</TD>\n";
    } // SelectAuthUser()


//---------------------------------------------------------------------------
//- Name		:	GetAccessByMenuAndUser									-
//- Descript	:	Auslesen der Menuerechte fuer einen Benutzer			-
//- Args		:	(int) 	 $nMenuID		- Menue ID						-
//-					(int) 	 $nUserID		- User ID						-
//- Ret-Values	:	(array)	 $aAccess		- Array mit Rechten				-
//- created		:	31.08.2010 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function GetAccessByMenuAndUser($nMenuID, $nUserID)
    {
        $sSql = "	SELECT	ID, UserID, Activ, RW 
				FROM	Berechtigungen 
				WHERE	MenuID='".$nMenuID."' 
						AND UserID='".$nUserID."'
			;";

        //ProtocN("MenuAuthManagement: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $db = new db();
        $aAccess = $db->GetDBAssoc($sSql);
        unset($db);

        return $aAccess;
    } // GetAccessByMenuAndUser()


//---------------------------------------------------------------------------
//- Name		:	GetAccessByUserId										-
//- Descript	:	Auslesen der Menuerechte fuer einen Benutzer			-
//- Args		:	(int) 	 $nUserID		- User ID						-
//- Ret-Values	:	(array)	 $aAccess		- Array mit Rechten				-
//- created		:	31.08.2010 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function GetAccessByUserId($nUserID)
    {
        $sSql = "	SELECT	ID, UserID, MenuID, Activ, RW 
				FROM	Berechtigungen 
				WHERE	UserID='".$nUserID."'
			;";

        //ProtocN("MenuAuthManagement: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $db = new db();
        $aAccess = $db->GetDBAssoc($sSql);
        unset($db);

        return $aAccess;
    } // GetAccessByUserId()


?>