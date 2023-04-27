<?php

//---------------------------------------------------------------------------
//- Name	:	MenuPosManagement.php										-
//- Descript:	Aufbau der Menueverwaltung									-
//-				Die Daten fuer das Menue stehen komplett in der Datenbank	-
//-				und koennen hierueber verwaltet/sortiert werden				-
//- created	:	19.08.2010 - B. Fischer										-
//- change	:	27.06.2012 - B. Fischer										-
//-					- $sBack zugefuegt fuer Ruecksprung.					-
//- 			24.07.2013 - B. Fischer										-
//-					- ShowMenu()			geaendert						-
//-				27.01.2014 - B. Fischer										-
//-					- Zugriff nur auf Admin + Intern beschraenkt			-
//-					- SaveMenuPosManagement()				geaendert		-
//-					- $_SESSION['CsrfToken']	eingebunden					-
//-																			-
//- 			 5.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				19.09.2016 - B. Fischer										-
//-					- SaveMenuPosManagement()			geaendert			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    ShowMenu();
    SetNewMenuEntry();
    GetMenuSpalten();
    SaveMenuPosManagement();
    */


    require_once('lib/constant.php');                                    // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                        // Lib Funktionen
    require_once('lib/functions.php');                                    // Locale Lib Funktion

    $bSqlExecAUS = false;                                                // speichern der Datensaetze (Global)

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
    $aBerechtigung = $_SESSION['Auth'];                                // Berechtigungsarray
    $nBerID = -1;                                                // BerechtigungsID
    $nMenuID = $_GET['B'];                                        // MenuID
    $sName = "MenuPosManagement";                                // Name HTML Funktion
    $sHelpFile = "";                                                // Hilfedatei
    $sOriginalFile = basename(__FILE__);                                // Original Filename
    $sMode = $_GET['mode'];                                    // Modus uebernehmen
    $sKey = $_GET['key'];                                        // Datensatznummer
    $sTable = "Menu";                                            // DB Tabellenname
    $sTitle = "Menu Position Management";                        // Fenstertitel
    $sMsg = "";                                                // Feld fuer Messages
    $bDeb = true;
    $aMenu = [];
    $aSpalte = [];
    $sRoleID = $_GET['role'] ?? '';


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }

    if ((strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) != "ADMIN") &&
        (strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) != "EDIT_INTERN")) {
        header("Location:Menu.php");

        return;
    }

    if ($_SESSION['CsrfToken'] == '') {
        $_SESSION['CsrfToken'] = md5(uniqid(random_int(0, mt_getrandmax()), true));
    }


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['bk']) && $_GET['bk'] != "" ? $sBack = $_GET['bk'] : $sBack = "";
    isset($_POST['bk']) && $_POST['bk'] != "" ? $sBack = SecureInput($_POST['bk']) : "";

    if ($sMode == "save") {
        SaveMenuPosManagement($_POST, $sTable, $sRoleID);
    }


//---
//- JavaScript
//---
    $sJs = "

			function MenuSettings(nMenueId, nSpalte, sText)
			{
//				alert('MenuSettings: nMenueId=('+nMenueId+'), nSpalte=('+nSpalte+'), sText=('+sText+')');
				var s = 'You will loose your changes which are not yet saved! \\n' +
				        'Still proceed?';
				if (confirm(s) == false)
					return;

				document.data.action = 'MenuPosManagement.php?B=".$nMenuID."&role=".$sRoleID."&mode=save';
				document.data.submit();
				window.open('MenuSettings.php?B=".$nMenuID."&role=".$sRoleID."&MenueId='+nMenueId, '_blank', 'dependent=no, resizable=no, left=80, width=718, height=350');
			} // MenuSettings()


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

				document.data.action='".$sOriginalFile."?B=".$nMenuID."&role=".$sRoleID."&mode='+mode+'&key='+key+'&m='+menu;
				document.data.submit();
			} // new_save_doit()

		";


//---
//- HTML Header Bereich erzeugen
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);    // HTML Header aufbauen (lib)
    HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $sBack);
    OwnFilter($sRoleID, $sOriginalFile, $nMenuID, $sBack);


//---
//- Menu Eigener Daten-/Tabellenbereich 
//---
    if ($sMode == "insert")                                            // Neuen Menupunkt einrichten
    {
        SetNewMenuEntry($aBerechtigung, $nBerID, $nMenuID);
    }

    $aMenu = GetMenuDataFromDb($sRoleID);                            // Menuedaten aus DB holen

    ShowMenu($aMenu, $aBerechtigung, $sBack);                        // Menue anzeigen

//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);                                            // HTML Bodyende (lib)
    HtmlFoot($sName);                                                // HTML Seitenende (lib)


//---
//- Funktionen --------------------------------------------------------------
//--- 

//---------------------------------------------------------------------------
//- Name		:	OwnFilter												-
//- Descript	:	Filter (dropdown) fuer selektion der User Anzeige 		-
//- Args		:	(string) $sActiv		- Aktiv Kennzeichen				-
//-					(string) $sOriginalFile	- Dieser php Filename			-
//-					(int)	 $sMenuID		- Menu ID (Berechtigung)		-
//- Ret-Values	:	keine (void)											-
//- created		:	24.04.2012 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function OwnFilter($sActiv, $sOriginalFile, $nMenuID, $sBack)
    {
        $aItems = [];
        $aItems[''] = 'MRQ';
        $aItems[CLIENT_REEDER] = 'ship manager';
        $aItems[CLIENT_BROKER] = 'broker';
        $aItems[CLIENT_PMSC] = 'PMSC';
        $aItems[CLIENT_LOGISTIC] = 'logistic';
        echo "<TD class='ohne_rahmen norm_text'>\n";
        echo "Role: <SELECT name='role' id='role' onChange=\"self.location='".$sOriginalFile."?B=".$nMenuID."&amp;bk=".$sBack."&amp;role=' + this.options[this.selectedIndex].value; return true;\">\n";

        foreach ($aItems AS $sKey => $sEntry) {
            $sKey == $sActiv ? $sFilter = "selected" : $sFilter = "";
            echo "<OPTION value='".$sKey."' ".$sFilter."> ".$sEntry." </OPTION>\n";
        } // foreach

        echo "</SELECT></TD>\n";
    } // OwnFilter()


//---------------------------------------------------------------------------
//- Name		: 	ShowMenu												-
//- Descript	:	Anzeige (Ausgabe) des HTML Menues						-
//- Args		:	(array)  $aMenu			- Menudaten aus DB				-
//-					(array)  $aBerechtigung - Berechtigungen				-
//-					(string) $sBack			- Flag fuer Ruecksprung			-
//- Ret-Values	:	keine (void)											-
//- created		:	 2.08.2010 - B. Fischer									-
//- change		:	24.07.2013 - B. Fischer									-
//-						- 2nd Headline mit Abstand "H" eingebunden			-
//---------------------------------------------------------------------------

    function ShowMenu($aMenu, $aBerechtigung, $sBack)
    {
        $nLine = 1;

        HTMLSpaceline("ohne_rahmen", 8, 1, 15);                            // Leerzeile ausgeben (Abstand)
        HtmlSubTableStart();                                            // Neue Tabelle
        HTMLSpaceline("ohne_rahmen", 8, 1, 15);                            // Leerzeile ausgeben (Abstand)

        echo "<TR>\n";

        for ($i = 1; $i <= MENU_SPALTEN; $i++)                            // Ueber jede Spalte
        {
            $aSpalte = GetMenuSpalten($aMenu, $i);                        // Spaltendaten ermitteln
            echo "	<TD class='ohne_rahmen' style='vertical-align:top;'>\n";            // Spalte anlegen
            echo "		<TABLE class='table' cellSpacing=1 cellPadding=1 style='border:solid 1px;'>\n";        // Eine eigene Tabelle je Spalte
            echo "		<TR>\n";
            echo "		<TD class='ohne_rahmen'>&nbsp;</TD>\n";
            echo "	 	<TD class='ohne_rahmen' style='width:10px'>Row</TD>\n";
            echo "		<TD class='ohne_rahmen'>Column</TD>\n";
            echo "		<TD class='ohne_rahmen'>Distance</TD>\n";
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
                    "onclick=\"javascript:MenuSettings('0', '".$i."', '');\"",
                    1,
                    "class=ohne_rahmen"
                );
                HtmlMakeInputField(
                    "mm:0:li:0",
                    "text",
                    "menu_lineinput",
                    "0",
                    false,
                    "",
                    "maxlength=2",
                    "",
                    1,
                    "class=ohne_rahmen"
                );
                HtmlMakeInputField(
                    "mm:0:sp:".$i,
                    "text",
                    "menu_lineinput",
                    $i,
                    false,
                    "",
                    "maxlength=2",
                    "",
                    1,
                    "class=ohne_rahmen"
                );
                HtmlMakeInputField(
                    "mm:0:ab:0",
                    "text",
                    "menu_lineinput",
                    "0",
                    false,
                    "",
                    "maxlength=3",
                    "",
                    1,
                    "class=ohne_rahmen"
                );
                echo "		</TR>\n";
            }

            foreach ($aSpalte AS $sKey => $sEntry)                        // Spalteninhalt ausgeben
            {
                $sText = $sEntry['Text'];
                if (($sEntry['Line'] != 0) && ($sEntry['Line'] > ($nLine + 1))) {
                    $sEntry['Abstand'] == "H" ? $nAbstand = 40 : $nAbstand = $sEntry['Abstand'];
                    HTMLSpaceline("td_ohneRahmen", 0, 1, $nAbstand);
                }

                $nLine = $sEntry['Line'];

                if (($sEntry['Line'] == 0) ||                            // Ueberschrift ??
                    ($sEntry['Abstand'] == "H"))                        // Sub Ueberschrift ?
                {
                    echo "<TR>\n";
                    HtmlMakeInputField(
                        "mm:".$sEntry['ID'].":".$sText,
                        "button",
                        "menu_headbutton",
                        $sText,
                        true,
                        "",
                        "",
                        "onclick=\"javascript:MenuSettings('".$sEntry['ID']."', '".$i."', '');\"",
                        1,
                        "class=ohne_rahmen"
                    );
                    HtmlMakeInputField(
                        "mm:".$sEntry['ID'].":li",
                        "text",
                        "menu_lineinput",
                        $sEntry['Line'],
                        false,
                        "",
                        "maxlength=2",
                        "",
                        1,
                        "class=ohne_rahmen"
                    );
                    HtmlMakeInputField(
                        "mm:".$sEntry['ID'].":sp",
                        "text",
                        "menu_lineinput",
                        $i,
                        false,
                        "",
                        "maxlength=2",
                        "",
                        1,
                        "class=ohne_rahmen"
                    );
                    HtmlMakeInputField(
                        "mm:".$sEntry['ID'].":ab",
                        "text",
                        "menu_lineinput",
                        $sEntry['Abstand'],
                        false,
                        "",
                        "maxlength=3",
                        "",
                        1,
                        "class=ohne_rahmen"
                    );
                    echo "</TR>\n";
                    HTMLSpaceline("ohne_rahmen", 0, "1", "6");
                } else {
                    echo "<TR>\n";
                    HtmlMakeInputField(
                        "mm:".$sEntry['ID'].":".$sText,
                        "button",
                        "menu_input",
                        $sText,
                        true,
                        "",
                        "",
                        "onclick=\"javascript:MenuSettings('".$sEntry['ID']."', '".$i."', '');\"",
                        1,
                        "class=ohne_rahmen"
                    );
                    HtmlMakeInputField(
                        "mm:".$sEntry['ID'].":li",
                        "text",
                        "menu_lineinput",
                        $sEntry['Line'],
                        false,
                        "",
                        "maxlength=2",
                        "",
                        1,
                        "class=ohne_rahmen"
                    );
                    HtmlMakeInputField(
                        "mm:".$sEntry['ID'].":sp",
                        "text",
                        "menu_lineinput",
                        $i,
                        false,
                        "",
                        "maxlength=2",
                        "",
                        1,
                        "class=ohne_rahmen"
                    );
                    HtmlMakeInputField(
                        "mm:".$sEntry['ID'].":ab",
                        "text",
                        "menu_lineinput",
                        $sEntry['Abstand'],
                        false,
                        "",
                        "maxlength=3",
                        "",
                        1,
                        "class=ohne_rahmen"
                    );
                    echo "</TR>\n";
                }
            } // foreach
            echo "		</TABLE>\n";                                    // Spaltentabelle Schliessen
            echo "	</TD>\n";                                            // Spalte beenden
        } // for
        HtmlMakeInputField("bk", "hidden", "", $sBack, true);
        HtmlMakeInputField("CsrfT", "hidden", "", $_SESSION['CsrfToken'], true);

        echo "</TR>\n";
        HtmlSubTableEnd();                                                // Tabelle beenden
    } // ShowMenu()


//---------------------------------------------------------------------------
//- Name		: 	SetNewMenuEntry											-
//- Descript	:	HTML Eingabefelder fuer neuen Menueeintrag ausgeben		-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menue ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	 9.09.2010 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function SetNewMenuEntry($aBerechtigung, $nBerID, $nMenuID)
    {
        HTMLSpaceline("ohne_rahmen", 8, 1, 15);                            // Leerzeile ausgeben (Abstand)
        HtmlSubTableStart();                                            // Neue Tabelle
        echo "<TR>\n";
        echo "<TD class='ohne_rahmen'>Menutext: <input type='text' name='NewMenuText'  id='NewMenuText' value='' size='50'> </TD>\n";
        echo "<TD class='ohne_rahmen'>Row: 	 <input type='text' name='line' 		id='line'  		 value='' size='2' maxlength='2'> </TD>\n";
        echo "<TD class='ohne_rahmen'>Column: 	 <input type='text' name='spalte' 		id='spalte'		 value='' size='2' maxlength='2'> </TD>\n";
        echo "<TD class='ohne_rahmen'>Distance:  <input type='text' name='abstand' 		id='abstand'	 value='' size='2' maxlength='2'> </TD>\n";
        echo "<TD class='ohne_rahmen'>Link:  	 <input type='text' name='link' 		id='link'	 	 value='' size='50'> </TD>\n";
        echo "</TR>\n";
        HTMLSpaceline("ohne_rahmen", 8, 1, 15);                    // Leerzeile ausgeben (Abstand)
        HtmlSubTableEnd();                                            // Tabelle beenden
    } // SetNewMenuEntry()


//---------------------------------------------------------------------------
//- Name		: 	GetMenuSpalten											-
//- Descript	:	Daten fuer jede Menuespalte aus dem Menu Array lesen	-
//- 				Es wird so aus dem Datenbank Menuarray jeweils ein 		-
//-					Spaltenarray erstellt.									-
//- Args		:	(array)  $aMenu		- Menudaten aus DB					-
//-					(int)	 $nSpalte	- Spaltennummer						-
//- Ret-Values	:	(array) $aSpalte	- Array mit Spaltendaten			-
//- created		:	 2.08.2010 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetMenuSpalten($aMenu, $nSpalte)
    {
        $bDeb = null;
        $aSpalte = [];

        $bDeb == true ? protoc("Menu.php - GetMenuSpalten: nSpalte", $nSpalte, DEBUG_LOGFILE) : "";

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

        //protoc("Menu.php - GetMenuSpalten: aSpalte", print_r($aSpalte, true), DEBUG_LOGFILE);
        return $aSpalte;
    } // GetMenuDataFromDb()


//---------------------------------------------------------------------------
//- Name		:	SaveMenuPosManagement									-
//- Descript	:	Die erfassten Menu Positionierungsdaten in DB schreiben	-
//- Args		:	(array)  $aPostData	- POST Daten						-
//-					(string) $sTable	- Tabellenname						-
//- Ret-Values	:	keine (void)											-
//- created		:	20.08.2010 - B. Fischer									-
//- changes		:	 9.09.2010 - B. Fischer									-
//-						- Neuen Menueintrag speichern 	zugefuegt			-
//-					27.01.2014 - B. Fischer									-
//-						- CSRF Token eingebunden							-
//-					19.09.2016 - B. Fischer									-
//-						- split() gegen preg_split() ausgetauscht			-
//---------------------------------------------------------------------------

    function SaveMenuPosManagement($aPostData, $sTable, $sRoleID)
    {
        global $bSqlExecAUS;
        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            DebugArray($aPostData);                                        // Debugausgabe des Arrays
        }

//---
//- CSRF Pruefung
//---
        $sCsrfT = SecureInput($aPostData['CsrfT']);

        if ($sCsrfT != $_SESSION['CsrfToken']) {
            header("Location:Menu.php");

            return "Not authorized to use!!";
        }


//---
//- Neuen Menueintrag speichern
//---
        if (isset($aPostData['NewMenuText']) && $aPostData['NewMenuText'] != "") {
            $sNewMenuText = stripslashes($aPostData['NewMenuText']);
            $sNewMenuLine = stripslashes($aPostData['line']);
            $sNewMenuSpalte = stripslashes($aPostData['spalte']);
            $sNewMenuAbstand = stripslashes($aPostData['abstand']);
            $sNewMenuLink = stripslashes($aPostData['link']);

            if ($sRoleID == '') {
                $sRoleID = 'NULL';
            } else {
                $sRoleID = sprintf("'%s'", $sRoleID);
            }

            $sSql = "	INSERT INTO ".$sTable." 
								(	
									Text,
									role, 
									Spalte,
									Line,
									Link,
									Abstand
								) 
					VALUES 	
								(	
									'".$sNewMenuText."',
									".$sRoleID.", 
									'".$sNewMenuSpalte."',
									'".$sNewMenuLine."',
									'".$sNewMenuLink."',
									'".$sNewMenuAbstand."'
								);
				";
            //ProtocN("MenuPosmanagement: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false) {
                $db = new db();
                $aDbResult = $db->execute($sSql);
                $nExchId = $db->insert_id();
                $nInsId = $nExchId;
                $sSqlUser = "SELECT User_ID FROM lov_user;";
                $aUser = $db->GetDBAssoc($sSqlUser);

                //DebugArray($aUser, "MenuPosManagement - SaveMenuPosManagement - aUser");	// Debugausgabe des Arrays

                foreach ($aUser AS $sUserId)                            // Defaulteinstellung in Berechtigung schreiben
                {
                    $sSqlAccess = "	INSERT INTO Berechtigungen
											(	
												UserID,
												MenuID,
												Activ,
												RW
											)
								VALUES		(
												'".$sUserId['User_ID']."',
												'".$nInsId."',
												'0',
												'0'
											);
								";
                    //ProtocN("MenuPosmanagement: sSqlAccess", $sSqlAccess, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    $aDbResult = $db->execute($sSqlAccess);            // Query ausfuehren
                } // foreach

                unset($db);
            } else {
                ProtocN("MenuPosManagement: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            }
        }


//---
//- Werte aus POST Array zerlegen und in ein eigenes Array schreiben
//---
        foreach ($aPostData AS $nPostKey => $sPostVar)                    // Variablen aus POST herausziehen
        {
            if (strlen((string)$nPostKey) >= 3 && substr_compare(
                    $nPostKey,
                    "mm:",
                    0,
                    3
                ) == 0)    // Kennzeichen im POST Var enthalten ?
            {
                $aTmp = preg_split('/[\:]+/', (string)$nPostKey, -1, PREG_SPLIT_DELIM_CAPTURE);
                $sIdentifier = $aTmp[0];
                $nID = $aTmp[1];
                $sKey = $aTmp[2];
                $aMenuSettings[$nID][$sKey] = $sPostVar;                // Schluesselwort + Wert ins Array schreiben
            }
        } // foreach


//---
//- Werte aus eigenem Array in die Datenbank schreiben
//---
        $db = new db();

        foreach ($aMenuSettings AS $nMsKey => $sMsVal) {
            if ($nMsKey != 0) {
                $sSql = "	UPDATE	".$sTable."
						SET 	Spalte	= '".$sMsVal['sp']."',
								Line	= '".$sMsVal['li']."',
								Abstand	= '".$sMsVal['ab']."'
						WHERE	ID = ".$nMsKey."
					;";

                if ($bSqlExecAUS == false) {
                    $aDbResult = $db->execute($sSql);
                } else {
                    ProtocN("MenuPosManagement: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                }
            }
        } // foreach

        unset($db);

    } // SaveMenuPosManagement()


?>