<?php
//---------------------------------------------------------------------------
//- Name	:	MenuSettings.php											-
//- Descript:	Menu Eintrag Aendern										-
//- created	:	27.10.2010 - B. Fischer										-
//- change	:	 5.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    SaveMenuSettings();
    */


    require_once('lib/constant.php');                                    // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                        // Lib Funktionen
    require_once('lib/functions.php');                                    // Locale Lib Funktion

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
    $aBerechtigung = $_SESSION['Auth'];                                // Berechtigungsarray
    $nBerID = -1;                                                // BerechtigungsID
    $nMenuID = $_GET['B'];                                        // MenuID
    $sName = "MenuSettings";                                    // Name HTML Funktion
    $sHelpFile = "";                                                // Hilfedatei
    $sOriginalFile = basename(__FILE__);                                // Original Filename
    $sMode = $_GET['mode'];                                    // Modus uebernehmen
    $sKey = $_GET['key'];                                        // Datensatznummer
    $sTable = "Menu";                                            // DB Tabellenname
    $sTitle = "Menu Settings";                                    // Fenstertitel
    $sMsg = "";                                                // Feld fuer Messages
    $aMenu = [];                                            // leeres Menu Array
    $sRoleID = $_GET['role'] ?? '';

//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['MenueId']) && $_GET['MenueId'] != "" ? $nMenuEintrag = $_GET['MenueId'] : $nMenuEintrag = 0;

    if ($sMode == "save") {                            // Daten Speichern
        SaveMenuSettings($_POST, $sTable);
    }


//---
//- JavaScript
//---
    $sJs = "


		function funMenuSettingClose() 
		{
			var form = window.opener.document.data;
			form.action='MenuPosManagement.php?B=".$nMenuID."&role=".$sRoleID."';
			form.submit();
			window.close();
		} // funUnloadDetailsClose()


		function SaveAndCloseMenuSettings()
		{
			document.data.action='MenuSettings.php?B=".$nMenuID."&role=".$sRoleID."&mode=save&MenueId=".$nMenuEintrag."';
			document.data.submit();
			var form = window.opener.document.data;
			form.action='MenuPosManagement.php?B=".$nMenuID."&role=".$sRoleID."';
			form.submit();
//			window.close();
		} // Go2LandingDischarge()


		";


//---
//- HTML Header Bereich erzeugen
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);        // HTML Header aufbauen (lib)
    HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sOriginalFile, $sMode, $sHelpFile, $sMsg);


    $aMenu = GetMenuDataFromDb($sRoleID, $nMenuEintrag);                // Menuedaten aus DB holen
    ShowMenuSettings($aMenu, $aBerechtigung);                            // Menueaenderungsmaske anzeigen


//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);                                                // HTML Bodyende (lib)
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---
//- Funktionen --------------------------------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	ShowMenuSettings										-
//- Descript	:	Menueeintraege anzeigen und Aenderungsfelder aufbauen	-
//- Args		:	(array)	 $aMenu			- Menueinstellungen				-
//-					(array)  $sBerechtigung	- Berechtigungen				-
//- Ret-Values	:	keine (void)											-
//- created		:	27.10.2010 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function ShowMenuSettings($aMenu, $aBerechtigung)
    {
        $nDbIndex = 1;                                                // Default Datenbankindex

        HTMLSpaceline("", 3, 1, 15);                                    // Leerzeile
        HtmlSubTableStart();                                            // Neue Tabelle
        HtmlEmptyTabColums(3, "", "width:33%;");                        // Leere Spalten ueber alle colspan ausgeben


//---
//-	ID / Spalte / Zeile / Abstand - Nur Anzeigen
//---
        echo "<tr>\n";
        HtmlMakeLabel("ID", "width_130px", "", 0);
        HtmlMakeInputField("id", "text", "width_30px", $aMenu[$nDbIndex]['ID'], true, "", "", "", 2);
        echo "</tr>\n";
        echo "<tr>\n";
        HtmlMakeLabel("Column", "width_130px", "", 0);
        HtmlMakeInputField("spalte", "text", "width_30px", $aMenu[$nDbIndex]['Spalte'], true, "", "", "", 2);
        echo "</tr>\n";
        echo "<tr>\n";
        HtmlMakeLabel("Row", "width_130px", "", 0);
        HtmlMakeInputField("line", "text", "width_30px", $aMenu[$nDbIndex]['Line'], true, "", "", "", 2);
        echo "</tr>\n";
        echo "<tr>\n";
        HtmlMakeLabel("Distance", "width_130px", "", 0);
        HtmlMakeInputField("abstand", "text", "width_30px", $aMenu[$nDbIndex]['Abstand'], true, "", "", "", 2);
        echo "</tr>\n";


//---
//- Buttontext / Buttonlink - Aenderungsfeld
//---
        echo "<tr>\n";
        HtmlMakeLabel("Buttontext", "width_130px", "", 0);
        HtmlMakeInputField("buttontext", "text", "width_350px", $aMenu[$nDbIndex]['Text'], false, "", "", "", 2);
        echo "</tr>\n";
        echo "<tr>\n";
        HtmlMakeLabel("Link", "width_130px", "", 0);
        HtmlMakeInputField("buttonlink", "text", "width_350px", $aMenu[$nDbIndex]['Link'], false, "", "", "", 2);
        echo "</tr>\n";

        HtmlSubTableEnd();                                                // Subtable schliessen
    } // ShowMenuSettings()


//---------------------------------------------------------------------------
//- Name		:	SaveMenuSettings										-
//- Descript	:	Neue Menueinstellungen speichern						-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//-					(array)  $sTable		- Tabellenname					-
//- Ret-Values	:	keine (void)											-
//- created		:	27.10.2010 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function SaveMenuSettings($aPostData, $sTable)
    {
        $sSql = "	UPDATE	".$sTable."
				SET 	Text = '".SecureInput($aPostData['buttontext'])."',
						Link = '".SecureInput($aPostData['buttonlink'])."'
				WHERE	ID = ".$aPostData['id']."
			;";
        //ProtocN("MenuSettings: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $db = new db();
        $aDbResult = $db->execute($sSql);
        unset($db);

        return;
    } // SaveMenuSettings()

?>