<?php

//---------------------------------------------------------------------------
//- Name	:	Menu.php													-
//- Descript:	Aufbau der HTML Menues										-
//-				Die Daten fuer das Menue stehen komplett in der Datenbank	-
//- created	:	01.11.2011 - B. Fischer										-
//- change	:	 4.01.2012 - B. Fischer										-
//-					- ShowMenu()			geaendert						-
//-				23.02.2012 - B. Fischer										-
//-					- ShowMenu()			geaendert						-
//-				29.11.2012 - B. Fischer										-
//-					- ShowMenu()			geaendert						-
//-					- GetKndImage()			zugefuegt						-
//-				13.12.2012 - B. Fischer										-
//-					- ShowMenu()			geaendert						-
//-				25.04.2013 - B. Fischer										-
//-					- GetKndImage() in LIB verschoben						-
//-				26.06.2013 - B. Fischer										-
//-					- ShowMenu()			geaendert						-
//-				18.07.2013 - B. Fischer										-
//-					- ShowMenu()			geaendert						-
//- 			24.07.2013 - B. Fischer										-
//-					- ShowMenu()			geaendert						-
//-				 5.09.2013 - B. Fischer										-
//-					- ShowMenu()			geaendert						-
//-				 4.11.2013 - B. Fischer										-
//-					- Role ID in Session Array speichern					-
//-				27.11.2013 - B. Fischer										-
//-					- GetOpenToDoEntries()	geaendert						-
//-				27.01.2014 - B. Fischer										-
//-					- $_SESSION['CsrfToken'] eingebunden					-
//-				19.09.2014 - B. Fischer										-
//-					- ShowMenu()			geaendert						-
//-				13.10.2014 - B. Fischer										-
//-					- ShowMenu()			geaendert						-
//-				14.10.2014 - B. Fischer										-
//-					- ShowMenu()			geaendert						-
//-					- ShowFooter()			geaendert						-
//-					- GetSpaltenAnzahl()	zugefuegt						-
//-					- GetTableWidth()		zugefuegt						-
//-																			-
//-				12.12.2014 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				 3.02.2015 - B. Fischer										-
//-					- GetAnzNewRegistrations()				zugefuegt		-
//-					- ShowMenu()							geaendert		-
//-				23.02.2015 - B. Fischer										-
//-					- ShowMenu()							geaendert		-
//-				12.01.2016 - B. Fischer										-
//-					- ShowMenu()							geaendert		-
//-				 9.02.2016 - B. Fischer										-
//-					- ShowMenu()							geaendert		-
//-				10.01.2018 - B. Fischer										-
//-					- ShowNews()							zugefuegt		-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    GetAnzNewRegistrations();
    GetMenuSpalten();
    GetOpenToDoEntries();
    ShowFooter();
    ShowMenu();
    GetSpaltenAnzahl();
    GetTableWidth();
    ShowNews();
    */


    require_once('lib/wuerth.php');                                        // Lib Funktionen
    require_once('lib/constant.php');
    require_once('lib/functions.php');                                    // Locale Lib Funktion


//ShowGET();
//ShowPOST();

    define('TABLEWIDTH2', 40);
    define('TABLEWIDTH3', 52);
    define('TABLEWIDTH4', 65);
    define('TABLEWIDTH5', 77);


//---
//- Vars belegen
//---
    $nUID = $_SESSION['UID'];                                    // User ID
    $aBerechtigung = $_SESSION['Auth'];                                // Berechtigungsarray
    $nBerID = -1;                                                // BerechtigungsID
    $nMenuID = $_GET['B'];                                        // MenuID
    $sName = "Menu";                                            // Name HTML Funktion
    $sHelpFile = "";                                                // Hilfedatei
    $sOriginalFile = basename(__FILE__);                                // Original Filename
    $sMode = $_GET['mode'];                                    // Modus uebernehmen
    $sKey = $_GET['key'];                                        // Datensatznummer
    $sTable = "Menu";                                            // DB Tabellenname
    $sTitle = "Menu";                                            // Fenstertitel
    $sMsg = "";                                                // Feld fuer Messages
    $bDeb = true;
    $aMenu = [];
    $aSpalte = [];
    $sRoleID = GetUserRoleByUserId($nUID);

    $_SESSION['CsrfToken'] = '';
    $_SESSION['Role'] = $sRoleID;

    isset($_GET['r']) && $_GET['r'] == "1" ? $bRead = true : $bRead = false;


    if ($bRead == true) {
        MarkUserMessageAsRead($_GET['rid']);
    }


//---
//- JavaScript
//---
    $sJs = "


		function OpenExtWindow(sLink)
		{
			//alert('sLink=('+sLink+')');
			window.open(sLink, '_blank', 'dependent=no, resizable=no, scrollbars=yes');
		} // OpenUnloadDetails()


		function OpenNewsWindow(Dieses)
		{
			//alert('Menu - );
		 	var width	= 1000;
			var height	= 750;
 			var left	= (screen.width  - width) / 2;
			var top		= (screen.height - height) / 2;

			window.open('MrqNews.php', 'MrqNews', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
		} // OpenNewsWindow()

		";


//---
//- HTML Header Bereich erzeugen
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);        // HTML Header aufbauen (lib)
    HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg);

//---
//- Menu Eigener Daten-/Tabellenbereich
//---
    $aMenu = GetMenuDataFromDb($sRoleID);                                // Menuedaten aus DB holen
//DebugArray($aMenu, "Menu - ". __FUNCTION__ ." - ". __LINE__ ." - aMenu", "test.log");	// Debugausgabe des Arrays

    $nTableWith = ShowMenu($aMenu, $aBerechtigung, $nUID, $position, $sRoleID);        // Menue anzeigen
    ShowFooter($position, $nTableWith);                                    // Impressum / Copyright


//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);                                                // HTML Bodyende (lib)
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---
//- Funktionen --------------------------------------------------------------
//---


//---------------------------------------------------------------------------
//- Name		: 	GetAnzNewRegistrations									-
//- Descript	:	Anzahl der neuen Registration Eintraege aus DB lesen	-
//- Args		:	keine (void)											-
//- Ret-Values	:	(int) $nAnz				- Offene To Do Eintraege		-
//- created		:	 3.02.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetAnzNewRegistrations()
    {
        $sSql = "	SELECT 		COUNT(ID) AS computed
				FROM 		Regist
				WHERE 		Aktiv = 1
			;";
        //ProtocN("Menu: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $db = new db();
        $aDbData = $db->GetDBAssoc($sSql);
        unset($db);

        return ($aDbData[1]['computed']);
    } // GetAnzNewRegistrations()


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
        $bDeb = false;
        $aSpalte = [];

        $bDeb == true ? protoc("Menu.php - GetMenuSpalten: nSpalte", $nSpalte) : "";

        foreach ($aMenu AS $aMenuEntry) {
            $bDeb == true ? protoc("Menu.php - GetMenuSpalten: aMenuEntry", print_r($aMenuEntry, true)) : "";
            if ($aMenuEntry['Spalte'] == $nSpalte) {
                $aSpalte[] = $aMenuEntry;
            }
        } // foreach

        $bDeb == true ? protoc("Menu.php - GetMenuSpalten: aSpalte", print_r($aSpalte, true)) : "";

        return $aSpalte;
    } // GetMenuDataFromDb()


//---------------------------------------------------------------------------
//- Name		: 	GetOpenToDoEntries										-
//- Descript	:	Anzahl der Offenen To Do Eintraege aus DB lesen			-
//- Args		:	keine (void)											-
//- Ret-Values	:	(int) $nAnz				- Offene To Do Eintraege		-
//- created		:	 5.09.2013 - B. Fischer									-
//- change		:	27.11.2013 - B. Fischer									-
//-						- sAccount (fuer Manage all) zugefuegt				-
//---------------------------------------------------------------------------

    function GetOpenToDoEntries()
    {
        $sAccount = $_SESSION['ManAcc'] == "0" ? "" : " AND Account = '".$_SESSION['ManAcc']."' ";

        $sSql = "	SELECT		COUNT(ID)			AS	computed
				FROM		MrqToDo				AS	m
				WHERE		DoneDate IS NULL
							AND UserID IS NULL
							".$sAccount."
			;";
        //ProtocN("Menu: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $db = new db();
        $aDbData = $db->GetDBAssoc($sSql);
        unset($db);

        return ($aDbData[1]['computed']);
    } // GetOpenToDoEntries()


//---------------------------------------------------------------------------
//- Name		: 	ShowFooter												-
//- Descript	:	Anzeige der Fusszeile mit Impressum + Version			-
//- Args		:	(array)  $aUserGroup	- Benutzergruppe				-
//-					(int)	 $nTableWith	- Tabellenbreite				-
//- Ret-Values	:	keine (void)											-
//- created		:	 2.08.2010 - B. Fischer									-
//- change		:	14.10.2014 - B. Fischer									-
//-						- $nTableWith zugefuegt								-
//---------------------------------------------------------------------------

    function ShowFooter($sUserGroup, $nTableWith)
    {
        if ($sUserGroup == "admin") {
            $sVersion = "<a class='copyr' href=changelog.php>".VERSION."</a>";
        } else {
            $sVersion = VERSION;
        }

        echo "<TABLE id='footertable' cellSpacing=1 cellPadding=1 width='".$nTableWith."%' border=0>\n";            // Haupttabelle anlegen

        HtmlTrOpen();                                                    // TR oeffnen
        echo "	<TD class='impressum td_ohneRahmen' colspan=3 align=center>&nbsp;</TD>\n";
        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        echo "	<TD class='impressum td_ohneRahmen' colspan=3 align=center>\n";
        echo "		<a class='impressum td_ohneRahmen' href='Imprint.html' onclick=\"javascript:window.open('Imprint.html','_blank','left=80,width=825,height=560,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');return false\">Impressum</a>\n";
        echo "	</TD>\n";
        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        echo "	<TD class='copyr td_ohneRahmen' colspan=3 align=center>
			&copy; 2012, 2013, 2014, 2015, 2016, 2017, 2018, 2019, 2020, 2021  Marine Risk &amp Quality  &nbsp; / &nbsp; V. ".$sVersion."</TD>\n";
        HtmlTrClose();                                                    // TR schliessen
        echo "</TABLE>\n";
    } // ShowFooter()


//---------------------------------------------------------------------------
//- Name		: 	ShowMenu												-
//- Descript	:	Anzeige (Ausgabe) des HTML Menues						-
//- Args		:	(array)   $aMenu			- Menudaten aus DB			-
//-					(array)   $aBerechtigung 	- Berechtigungen			-
//-					(int)	  $nUID				- User ID					-
//-					(strings) $sUserGroup		- BenutzerGruppe			-
//- Ret-Values	:	(int)	  $nTableWith		- Tabellenbreite			-
//- created		:	 2.08.2010 - B. Fischer									-
//- change		:	31.08.2010 - B. Fischer									-
//-						- Sicherheitsabfrage eingebunden, damit sich der	-
//-							Admin nicht selbst aussperren kann.				-
//-					10.10.2011 - B. Fischer									-
//-						- ShowUserMsg()				eingebunden				-
//-					 4.01.2012 - B. Fischer									-
//-						- Hinweis anzeigen, wenn System geschlossen			-
//-					23.02.2012 - B. Fischer									-
//-						- Wenn System deaktiviert, werden die Links			-
//-							aufgehoben (ausser fuer den Admin).				-
//-					29.11.2012 - B. Fischer									-
//-						- $sImageFile + GetKndImage() eingebunden			-
//-							Grafiken der beteiligten Firmen	MRQ Links + 	-
//-							Kunde rechts im Header							-
//-					13.12.2012 - B. Fischer									-
//-						- Contracts in Liste mit eig. Args. eingebunden		-
//-					26.06.2013 - B. Fischer									-
//-						- GeneralTerm in Liste mit eig. Args. eingebunden	-
//-					18.07.2013 - B. Fischer									-
//-						- Blanks aus Programmnamen mit eigenen Args filtern	-
//-					24.07.2013 - B. Fischer									-
//-						- 2nd Headline mit Abstand "H" eingebunden			-
//-					 5.09.2013 - B. Fischer									-
//-						- Sonderbehandlung fuer MrqToDo.php eingebunden		-
//-					19.09.2014 - B. Fischer									-
//-						- Abstand bei 2nd Headline von 40 auf 20 geaendert	-
//-					13.10.2014 - B. Fischer									-
//-						- ShowSystemMsg() eingebunden						-
//-					14.10.2014 - B. Fischer									-
//-						- Rueckgabewert $nTableWith eingebunden				-
//-						- Tabellenanzahl auf notwendige reduzieren			-
//-					 3.02.2015 - B. Fischer									-
//-						- Registrations Button im Menu wechselt auf ROT		-
//-							wenn neue Eintraege vorliegen					-
//-					23.02.2015 - B. Fischer									-
//-						- $sMainMenuButtonBg, $sMainMenuButtonFont + 		-
//-							- $sMainMenuButtonFontWeight zugefuegt			-
//-					12.01.2016 - B. Fischer									-
//-						- $bWerbung eingebunden								-
//-					 9.02.2016 - B. Fischer									-
//-						- Werbebanner + Info werden aus DB gelesen			-
//---------------------------------------------------------------------------

    function ShowMenu($aMenu, $aBerechtigung, $nUID, $sUserGroup, $sRoleID)
    {
        global $sPrgHeadline;
        global $sHeadlineColor;
        global $bTestLabel;
        global $bWerbung;
        global $sMainMenuButtonBg;
        global $sMainMenuButtonFont;
        global $sMainMenuButtonFontWeight;

        $bDeb = false;
        $nLine = 1;
        $aLinkCheck = [];
        $nDefIdx = 1;
        $sTestLabel = "";

        $sButtonBgColor = $sMainMenuButtonBg == "" ? "Transparent" : $sMainMenuButtonBg;
        $sButtonFont = $sMainMenuButtonFont != "" ? "font-family:".$sMainMenuButtonFont.";" : "";
        $sButtonFontWeight = $sMainMenuButtonFontWeight != "" ? "font-weight:".$sMainMenuButtonFontWeight.";" : "";

        // 	ProtocN("Menu: sButtonBgColor", $sButtonBgColor, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        // 	ProtocN("Menu: sMainMenuButtonBg", $sMainMenuButtonBg, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $aSpalten = GetSpaltenAnzahl($aMenu, $nUID);                    // Anzahl benoetigter Spalten ermitteln
        //DebugArray($aSpalten, "Menu - ". __FUNCTION__ ." - ". __LINE__ ." - aSpalten", DEBUG_LOGFILE);	// Debugausgabe des Arrays

        $nSpaltenAnz = is_countable($aSpalten) ? count(
            $aSpalten
        ) : 0;                                // Spaltenanzahl festlegen

        if ($bWerbung == true)                                            // Werbespalte einblenden
        {
            $aWerbung = GetWerbungByRole($sRoleID);                        // Werbung aus DB lesen
            //DebugArray($aWerbung, "Menu - ". __FUNCTION__ ." - ". __LINE__ ." - aWerbung", DEBUG_LOGFILE);	// Debugausgabe des Arrays

            if ((is_countable($aWerbung) ? count(
                    $aWerbung
                ) : 0) > 0)                                    // Werbung vorhanden ?
            {
                $nSpaltenAnz += 1;
            }                                        // Spaltenanzahl erhoehen
        }

        $nTableWith = GetTableWidth($nSpaltenAnz);                        // notwendige Tabellenbreite ermitteln
        //ProtocN("Menu: nTableWith", $nTableWith, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);


//---
//- Logos anzeigen.   Client Logo links / OCTOPUS rechts
//---
        echo "<TABLE id='MenuLogos' cellSpacing=1 cellPadding=1 width='".$nTableWith."%' border=0>\n";    // Haupttabelle anlegen
        HtmlEmptyTabColums($nSpaltenAnz, "ohne_rahmen");                // Spaltenbreite festlegen

        $sImageFile = GetKndImage($nUID);                                // Kunden Image aus DB holen
        HtmlTrOpen();                                                    // TR oeffnen

        if ($sImageFile != "")                                            // Image vorhanden?
        {
            echo "<TD colspan='1' style='text-align:left;' class='td_ohneRahmen'><img border='0' src='images/companies/".$sImageFile."' height='70'></TD>\n";
        }    // Image anzeigen
        else {
            HtmlLeerTd(1, "td_ohne_rahmen");
        }
        $sOctopusLogoWith = match($sRoleID){
        CLIENT_MRQ => "75%",
     CLIENT_PMSC, CLIENT_LOGISTIC => "100%",
     CLIENT_REEDER, CLIENT_BROKER => "80%",
     default => "80%",
 }; // switch

	echo "<TD colspan='".($nSpaltenAnz - 1)."' style='text-align:right;' class='td_ohneRahmen'><img border='0' src='images/companies/OCTOPUS-Logo.png' width='".$sOctopusLogoWith."'></TD>\n";

	HtmlTrClose();													// TR schliessen
	echo "</TABLE>\n";												// Tabelle schliessen


//---
//- Menue anzeigen
//---
	echo "<TABLE id='menu' cellSpacing=1 cellPadding=1 width='".$nTableWith."%' border=0>\n";	// Haupttabelle anlegen
	HtmlEmptyTabColums($nSpaltenAnz, "ohne_rahmen");				// Spaltenbreite festlegen


//---
//- News anzeigen
//---
	ShowNews($nUID, $sRoleID, $nSpaltenAnz);


//---
//- User Message anzeigen
//---
	ShowUserMsg($nUID, $nSpaltenAnz);								// Nachricht ausgeben
	//DebugArray($aMenu, "Menu - ShowMenu - aMenu", DEBUG_LOGFILE);	// Debug Ausgabe


//---
//- Hinweis anzeigen, wenn System geschlossen
//---
	$aConf = GetConfig();											// Programm Config einlesen

	if (($sSysMsg = ShowSystemMsg()) != "")                            // Systemmessage vorhanden?
    {
        echo "<TR>\n";
        HtmlMakeLabel($sSysMsg, "sysinfo_text_rot", "", $nSpaltenAnz);    // Label anzeigen
        echo "</TR>\n";
    }

	if ($aConf['system_activ'] == false) {
        echo "<TR> <TD colspan='".$nSpaltenAnz."' class='sysinfo_text_rot'>	System temporarily closed!  </TD> </TR>\n";
    }


	if ($bTestLabel == true) {
        $sTestLabel = match($sRoleID){
        CLIENT_REEDER, CLIENT_BROKER => " (Shipowner)",
      CLIENT_PMSC => " (PMSC)",
      CLIENT_LOGISTIC => " (Logistic)",
      default => " (MRQ)",
  };
	}

	if ($sPrgHeadline != "") {
        HtmlTrOpen();                                                // TR oeffnen
        echo "<TD colspan='".$nSpaltenAnz."' class='td_ohneRahmen progheadline' style='color:".$sHeadlineColor.";'>\n";
        echo "<H2> ".$sPrgHeadline." <span style='color:#FF0000;'> ".$sTestLabel." </span></H2>\n";
        echo "</TD>\n";
        HtmlTrClose();                                                // TR schliessen
    }

	HtmlEmptyTabColums($nSpaltenAnz, "td_ohneRahmen");				// Spaltenbreite festlegen

	HTMLSpaceline("td_ohneRahmen", $nSpaltenAnz, 1, 20);
	echo "</TABLE>\n";												// Haupttabelle schliessen.


	echo "<TABLE id='men' class='or HorMenu' cellSpacing='1' cellPadding='1' width='".$nTableWith."%' border='0'>\n";				// Menu Tabelle

	if (($bWerbung == true) &&                                        // Werbespalte aktiviert ?
        ((is_countable($aWerbung) ? count(
                $aWerbung
            ) : 0) > 0))                                        // und Werbung vorhanden ?
    {
        echo "<TR><TD style='vertical-align:top;' width='".(($nTableWith / 4) * 3)."%' class='or HorMenu'>\n";
    }                        // Menu aufteilen
    else {
        echo "<TR><TD colspan='".$nSpaltenAnz."' style='vertical-align:top;' width='".$nTableWith."%' class='or HorMenu'>\n";
    }	// Menue auf ganze Seite


//---
//- Horizontales Menu anzeigen
//---
	MakeMenuHorizon($aMenu);										// Horizontales Menu anzeigen

	echo "</TD>\n";

//---
//- Werbebanner anzeigen
//---
	if ($bWerbung == true)                                            // Werbespalte aktiviert ?
    {
        if ((is_countable($aWerbung) ? count($aWerbung) : 0) > 0) {
            echo "<TD class='td_ohneRahmen' style='vertical-align:top;' width='".(($nTableWith / 4) * 1)."%'><center>\n";    // Spalte anlegen
            echo "<TABLE id='werbung' cellSpacing='1' cellPadding='1' border='0', class='WerbeBG'>\n";                        // Eine eigene Tabelle je Spalte

            foreach ($aWerbung AS $aWerbeEntry) {
                if ($sRoleID == $aWerbeEntry['Role']) {
                    //ProtocN("Menu: aWerbeEntry['LinkAdr']", $aWerbeEntry['LinkAdr'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    //ProtocN("Menu: aWerbeEntry['FileName']", $aWerbeEntry['FileName'], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                    echo "<TR><TD class='ohne_rahmen' align='center'><a href='".$aWerbeEntry[\LINKADR]."'	target='blank'> <img src='images/".$aWerbeEntry[\FILENAME]."'width='".$aWerbeEntry[\WIDTHSCAR]."%' border='0'></a></TD></TR>\n";
                }
            } // foreach

            echo "</TABLE>\n";                                        // Spaltentabelle Schliessen
            echo "</center></TD>\n";                                // Spalte beenden
        }
    }

	HtmlTrOpen();													// TR Open
	HtmlMakeLabel("Hier könnten dann", "or text_label_test", "", $nSpaltenAnz);			// Daten anzeigen
	HtmlTrClose();													// TR Schliessen
	HtmlTrOpen();													// TR Open
	HtmlMakeLabel("jede Menge Infos oder kleine Boxen kommen", "or text_label_test", "", $nSpaltenAnz);			// Daten anzeigen
	HtmlTrClose();													// TR Schliessen

	for ($i = 0; $i < 23; $i++) {
        HtmlTrOpen();                                                    // TR Open
        HtmlLeerTd(1, "or");                                            // Leeres Tab
        HtmlTrClose();                                                    // TR Schliessen
    } // for


	echo "</TABLE>\n";											// Menu Tabelle schliessen

	return $nTableWith;
} // ShowMenu()


    function MakeMenuHorizon($aMenu)
    {
        //DebugArray($aMenu, "Menu - ". __FUNCTION__ ." - ". __LINE__ ." - aMenu", DEBUG_LOGFILE);	// Debugausgabe des Arrays
        $bOpenLi = false;
        $bOpenUl = false;

        echo "<ul class='BfMenu1_dropdown BfMenu1_dropdown-horizontal'>\n";

        for ($i = 1; $i <= MENU_SPALTEN; $i++)                            // Ueber jede Spalte
        {
            $aSpalte = GetMenuSpalten($aMenu, $i);                        // Spaltendaten ermitteln
            //DebugArray($aSpalte, "Menu - ". __FUNCTION__ ." - ". __LINE__ ." - aSpalte", DEBUG_LOGFILE);	// Debugausgabe des Arrays

            foreach ($aSpalte AS $aSpalteEntry) {
                if ($aSpalteEntry['Abstand'] == '-1') {
                    continue;
                }

                //ProtocN("Menu: aSpalteEntry", $aSpalteEntry, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                if (($aSpalteEntry['Line'] == 0) ||
                    ($aSpalteEntry['Abstand'] == 'H')) {
                    if ($bOpenUl == true) {
                        echo "</ul>\n";
                        $bOpenUl = true;
                    }

                    if ($bOpenLi == true) {
                        echo "</li>\n";
                        $bOpenLi = true;
                    }

                    echo "<li class='dir'> ".$aSpalteEntry['Text']."\n";
                    echo "<ul>\n";
                    $bOpenLi = true;
                    $bOpenUl = true;
                } else {
                    [$sLinkAdr, $sTemp] = explode('?', $aSpalteEntry['Link'], 2);    // POST Var Zerlegen Link Adr + Arg
                    //printf("sEntry[Link]=(%s), sLinkAdr=(%s), sEntry['ID']=(%s), sTemp=(%s)<br>\n", $sEntry['Link'], $sLinkAdr, $sEntry['ID'], $sTemp);

//---
//- Programme mit eigenen Argumenten auswerten
//---
                    switch (trim($sLinkAdr))                            //$sEntry['Link'])
                    {
                        case "Contracts.php":
                        case "ContractsWP.php":
                        case "lov_Reeder.php":
                        case "lov_PMSC.php":
                        case "lov_Logistic.php":
                        case "GeneralTerm.php":
                        case "ClientTerms.php":
                            $sLink = $sLinkAdr."?B=".$aSpalteEntry['ID']."&".$sTemp;
                            break;

                        case "RegistManage.php":
                            $sLink = $sEntry['Link']."?B=".$sEntry['ID'];
                            $nAnzNewEntries = GetAnzNewRegistrations();
                            //ProtocN("Menu: nAnzNewEntries", $nAnzNewEntries, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
                            break;

                        default:
                            $sLink = $aSpalteEntry['Link']."?B=".$aSpalteEntry['ID'];
                            break;
                    } // switch

                    echo "<li> <a href='".$sLink."'> ".$aSpalteEntry['Text']." </a></li>\n";
                }
            }
        } // for

        if ($bOpenUl == true) {
            echo "</ul>\n";
        }

        if ($bOpenLi == true) {
            echo "</li>\n";
        }

        echo "</ul>\n";
    } // MakeMenuHorizon()


//---------------------------------------------------------------------------
//- Name		: 	GetSpaltenAnzahl										-
//- Descript	:	Anzahl max benoetigter Tabellen ermitteln				-
//- Args		:	(array)	$aMenu			- array mit Menu Eintraegen		-
//- Ret-Values	:	(int)	$nUiD			- User ID						-
//- created		:	14.10.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetSpaltenAnzahl($aMenu, $nUID)
    {
        $aSpalten = [];

        foreach ($aMenu AS $aMenuEntry) {
            $nAuth = GetMenuAccess($aMenuEntry['ID'], $nUID);
            //ProtocN("Menu: nAuth", $nAuth, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if (($aMenuEntry['Line'] == "0") &&
                (($aMenuEntry['Abstand'] != "-1") && ($aMenuEntry['Text'] != "")) &&
                ($aMenuEntry['Abstand'] != "H") &&
                ($nAuth == 1)) {
                $aSpalten[] = $aMenuEntry['Spalte'];
            }
        } // foreach

        return $aSpalten;
    } // GetSpaltenAnzahl()


//---------------------------------------------------------------------------
//- Name		: 	GetTableWidth											-
//- Descript	:	Tabellenbreite ermitteln								-
//- Args		:	(int)	 $nSpaltenAnz	- Spaltenanzahl					-
//- Ret-Values	:	(int)	 $nTableWith	- Tabellenbreite				-
//- created		:	14.10.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetTableWidth($nSpaltenAnz)
    {
        $nTableWith = match($nSpaltenAnz){
        2 => TABLEWIDTH2,
     3 => TABLEWIDTH3,
     4 => TABLEWIDTH4,
     5 => TABLEWIDTH5,
     default => TABLEWIDTH4,
 }; // switch
	//$nSpaltenAnz = MENU_SPALTEN;

	return $nTableWith;
} // GetTableWidth()


//---------------------------------------------------------------------------
//- Name		:	ShowNews												-
//- Descript	:	Anzeige eines News Banners auf dem Bildschirm.			-
//- Args		:	(int)    $nUID			- User ID						-
//-					(string) $sRoleID		- Role ID						-
//-					(int)	 $nSpaltenAnz	- Spaltenanzahl					-
//- Ret-Values	:	keine (void)											-
//- created		:	10.01.2018 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function ShowNews($nUID, $sRoleID, $nSpaltenAnz)
    {
        $bMarquee = false;                                                // Schalter fuer Lauftext

        if (ExistNews($nUID, $sRoleID) == true)                            // Nur wenn neue News anliegen
        {
            HtmlTrOpen();                                                // TR oeffnen

            $sNewsText = "News - News (Click here) News - News";        // News Textstring

            if ($bMarquee == true)                                        // Lauftext
            {
                echo "<TD class='or' colspan='".$nSpaltenAnz."'>\n";    // TD oeffnen
                $sMarqueeString = "<marquee class='marquee' behavior='alternate' direction='left' scrollamount='5' scrolldelay='80' onmouseover='this.stop()' onmouseout='this.start()' onclick=\"javascript:OpenNewsWindow(this);\">  ".$sNewsText."  </marquee>\n";
                echo $sMarqueeString;                                    // Marquee anzeigen
                echo "</TD>\n";                                            // TD schliessen
            } else                                                        // Fester Text
            {
                $sJs = "onclick=\"javascript:OpenNewsWindow(this)\"";    // als Button
                HtmlMakeLabel($sNewsText, "text_news", "", $nSpaltenAnz, false);    // Label anzeigen
            }

            HtmlTrClose();                                                // TR schliessen
        }
    } // ShowNews()


//---------------------------------------------------------------------------
//- Name		:	ExistNews												-
//- Descript	:	pruefen, ob neue News vorliegen							-
//- Args		:	(int)    $nUID			- User ID						-
//-					(string) $sRoleID		- Role ID						-
//- Ret-Values	:	(bool)		true = News vorhanden, false = keine News	-
//- created		:	10.01.2018 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function ExistNews($nUID, $sRoleID)
    {
        $nRoleID = null;
        $aNews = GetAdmHtmlTexte($nUID, $sRoleID, HTML_TXT_NEWS);
        //DebugArray($aNews, "AdmHtmlTxtEd - ". __FUNCTION__ ." - ". __LINE__ ." - aNews", DEBUG_LOGFILE);	// Debugausgabe des Arrays
        $aNewsTexte = GetNewsUnSeen($nUID, $nRoleID, HTML_TXT_NEWS, $aNews);
        //DebugArray($aNewsTexte, "AdmHtmlTxtEd - ". __FUNCTION__ ." - ". __LINE__ ." - aNewsTexte", DEBUG_LOGFILE);	// Debugausgabe des Arrays

        if ((is_countable($aNewsTexte) ? count($aNewsTexte) : 0) > 0) {
            return true;
        } else {
            return false;
        }
    } // ExistNews()


?>