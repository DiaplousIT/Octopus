<?php

//---------------------------------------------------------------------------
//- Name	:	MrqToDo.php													-
//- Descript:	MRQ ToDo Liste anzeigen										-
//- created	:	 5.09.2013 - B. Fischer										-
//- change	:	27.11.2013 - B. Fischer										-
//-					- GetToDoData()					geaendert				-
//-																			-
//-				13.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    ToDoOut();
    GetToDoData();
    Set2Done();
    ShowFilter();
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
    $aBerechtigung = $_SESSION['Auth'];                            // Berechtigungsarray
    $nMenuID = $_GET['B'];                                    // MenuID
    $nBerID = -1;                                            // BerechtigungsID
    $sName = "MrqToDo";                                    // Name HTML Funktion
    $sJSFileName = "";                                            // JavaScript File
    $sBodyJSFileName = "wz_tooltip";                                    // JavaScript File
    $sHelpFile = "MrqToDo";                                    // Hilfedatei
    $sOriginalFile = basename(__FILE__);                            // Original Filename
    $sMode = $_GET['mode'];                                // Modus uebernehmen
    $sDsId = $_GET['key'];                                    // Datensatz ID
    $sTitle = "ToDo";                                        // Fenstertitel
    $bBack = true;                                            // Ruecksprung / close
    $bExport = false;                                        // Export -> csv File
    $bDeb = false;                                        // Debugschalter
    $sMsg = "";                                            // Fehlernachrichten
    $nDefIdx = 1;                                            // Default Index

    $aDoneFilter = ["all", "To Do", "Done"];
    $sStartDate = $sDatum = date(
        'd.m.Y',
        mktime(0, 0, 0, (date("m") - 3), date("d"), date("Y"))
    );    // Heute - 3 Monat als Timestamp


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
    $sRoleID = $aUserData[$nDefIdx]['role'];                            // Role ID merken
    if ($sRoleID != "")                                                    // Nur MRQ darf hierher
    {
        die("Not authorized to use!!");
    }


//---
//- HTML Ueberparameter auswerten
//---
    isset($_POST['SetDone']) && $_POST['SetDone'] != "" ? $nSetDoneId = SecureInput(
        $_POST['SetDone']
    ) : $nSetDoneId = 0;
    isset($_POST['DateFrom']) && $_POST['DateFrom'] != "" ? $sDateFrom = SecureInput(
        $_POST['DateFrom']
    ) : $sDateFrom = $sStartDate;
    isset($_POST['DateTo']) && $_POST['DateTo'] != "" ? $sDateTo = SecureInput($_POST['DateTo']) : $sDateTo = "";
    isset($_POST['DoneFilter']) && $_POST['DoneFilter'] != "" ? $nDoneFilter = SecureInput(
        $_POST['DoneFilter']
    ) : $nDoneFilter = 1;

    isset($_GET['DateFrom']) && $_GET['DateFrom'] != "" ? $sDateFrom = $_GET['DateFrom'] : "";
    isset($_GET['DateTo']) && $_GET['DateTo'] != "" ? $sDateTo = $_GET['DateTo'] : "";
    isset($_GET['Deb']) && $_GET['Deb'] == "1" ? $bDeb = true : $bDeb = false;
    isset($_GET['CRep']) && $_GET['CRep'] != "" ? $nBack2Report = $_GET['CRep'] : $nBack2Report = "";

    $aTmpArg['Back2Report'] = $nBack2Report;

    $_SESSION[$sName] = "B=".$nMenuID;
    $sDateFrom != "" ? $_SESSION[$sName] .= "&DateFrom=".$sDateFrom : "";
    $sDateTo != "" ? $_SESSION[$sName] .= "&DateTo=".$sDateTo : "";


    if ($nSetDoneId > 0) {
        Set2Done($nSetDoneId);
    }


//---
//- JavaScript
//---
    $sJs = "

			function MrqToDoUnload()
			{
				window.close();										// Fenster schliessen
			} // MrqToDoUnload()


			function SetToDone(nId)
			{
				//alert('Datensatz ('+nId+') auf erledigt setzen');
				document.data.SetDone.value = nId;
				document.data.action='".$sOriginalFile."?B=".$nMenuID."';
				document.data.submit();
			} // SetToDone()


			function ShowFromTo(nMenuID)
			{
				document.data.action='".$sOriginalFile."?B='+nMenuID+'';
				document.data.submit();
			} // ShowFromTo()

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
        "",
        "",
        "",
        "",
        "",
        "",
        "",
        70,
        $aTmpArg
    );
    ShowFilter($nMenuID, $sDateFrom, $sDateTo, $aDoneFilter, $nDoneFilter);
    ToDoOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sOriginalFile,
        $sDateFrom,
        $sDateTo,
        $aDoneFilter,
        $nDoneFilter,
        $bDeb
    );


//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);                                                // HTML Bodyende (lib)
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	ToDoOut													-
//- Descript	:	Auflisten der To Do Eintraege							-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(string) $sDateFrom		- Liste ab Datum				-
//-					(string) $sDateTo		- Liste bis Datum				-
//-					(array)	 $aDoneFilter	- Array mit Filtereintraegen	-
//-					(int)	 $nDoneFilter	- Akt. Filter					-
//- Ret-Values	:	keine (void)											-
//- created		:	05.09.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function ToDoOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sOriginalFile,
        $sDateFrom,
        $sDateTo,
        $aDoneFilter,
        $nDoneFilter,
        $bDeb
    ) {

        if ($bDeb == true) {
            $aColumnheader = ["Info", "Date Created", "Date Done", "Done by", "Account", ""];
            $aDbFields = ["InfoText", "CreateDate", "DoneDate", "UserName", "Account", "Done"];
        } else {
            $aColumnheader = ["Info", "Date Created", "Date Done", "Done by", ""];
            $aDbFields = ["InfoText", "CreateDate", "DoneDate", "UserName", "Done"];
        }

        $aTodos = GetToDoData($sDateFrom, $sDateTo, $nDoneFilter, $bDeb);    // To Do Infos aus DB holen
        //DebugArray($aBordero, "aBordero");
        $nZeile = 0;

        HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 0, "", "", false, false, false, array(), 100);

        foreach ($aTodos AS $aDbEntry)                                    // Bordero Array durchlaufen
        {
            HtmlTrOpen();                                                // TR oeffnen

            foreach ($aDbFields AS $sFn)                                // Db Felder durchlaufen
            {
                $nId = $aDbEntry['ID'];                        // Datensatz ID
                $sStyle2 = "";                                    // Style 2 String

                if ($nZeile % 2 == 0) {
                    $sStyleFirst = "background-color:Gainsboro;";
                } else {
                    $sStyleFirst = "background-color: #FFFFFF; ";
                }

                $sFn != "" ? $sText = $aDbEntry[$sFn] : "";

                switch ($sFn)                                            // Auswerten den Feldnamens
                {
                    case "Account":
                        $sText = RoleId2Text($sText, false);
                        break;

                    case "Done":
                        if (($aDbEntry['DoneDate'] == "") &&
                            ($aDbEntry['UserID'] == "")) {
                            $sJs = "onclick=\"javascript:SetToDone('".$nId."');\"";
                            $sText = "<input type='button' value='Done' class='button_small' ".$sJs.">\n";
                        } else {
                            $sText = "";
                        }
                        break;

                    default:                                            // Alles andere default
                        $sStyle2 = "";
                        break;
                } // switch

                $sStyle = $sStyleFirst.$sStyle2;
                $sText = $sText == "" ? "&nbsp;" : $sText;
                HtmlMakeLabel($sText, "ohne_rahmen norm_text", $sStyle);
            } // foreach

            HtmlTrClose();                                                // TR Schliessen
            $nZeile++;                                                    // Zeilenzaehler erhoehen
        } // foraech
        HtmlMakeInputField("SetDone", "hidden", "", "0", true);
        HtmlTabHeaderFoot();                                            // Tabelle schliessen
    } // ToDoOut()


//---------------------------------------------------------------------------
//- Name		:	GetToDoData												-
//- Descript	:	Todo Daten aus DB lesen									-
//- Args		:	(string) $sDateFrom		- Datum Ab						-
//-					(string) $sDateTo		- Datum Bis						-
//-					(int)	 $nDoneFilter	- Done / ToDo / all				-
//- Ret-Values	:	(array)	 $aTodos		- ToDo Eintraege aus DB (array)	-
//- created		:	05.09.2013 - B. Fischer									-
//- change		:	27.11.2013 - B. Fischer									-
//-						- Auswerten Account 0 (all) eingebunden				-
//---------------------------------------------------------------------------

    function GetToDoData($sDateFrom, $sDateTo, $nDoneFilter, $bDeb)
    {
        $sWhereAdd = "";

        switch ($nDoneFilter) {
            case 0:                                                        // ALL
                $sWhereAdd = "";
                break;
            case 1:                                                        // To Do
                $sWhereAdd = "		AND DoneDate IS NULL
								AND UserID IS NULL
						 ";
                break;
            case 2:                                                        // DONE
                $sWhereAdd = "		AND DoneDate IS NOT NULL
								AND UserID IS NOT NULL
						 ";
                break;
        }

        if ($sDateFrom != "") {
            $sDateFrom = Date2SearchDate($sDateFrom);
            $sWhereAdd .= " AND DATE_FORMAT(CreateDate, '%Y%m%d') >= ".$sDateFrom."";

        }

        if ($sDateTo != "") {
            $sDateTo = Date2SearchDate($sDateTo);
            $sWhereAdd .= " AND DATE_FORMAT(CreateDate, '%Y%m%d') <= ".$sDateTo."";
        }

        if (isset($_GET['Deb']) && $_GET['Deb'] == "1") {
            $sWhere = "WHERE ID IS NOT NULL ";
            $sWhereAdd = "";
        } else {
            $sWhere = $_SESSION['ManAcc'] == "0" ? "WHERE Account	!= ''" : "WHERE Account	= '".$_SESSION['ManAcc']."'";
        }

        $sSql = "		SELECT		ID											AS	ID
								, InfoText									AS	InfoText
								, DATE_FORMAT(CreateDate, '%d.%m.%Y')		AS	CreateDate
								, DATE_FORMAT(DoneDate, '%d.%m.%Y')			AS	DoneDate
								, UserID									AS	UserID
								, Account									AS	Account
								, u.UserName								AS	UserName

					FROM		MrqToDo										AS	m
					LEFT JOIN	lov_user									AS	u	ON	u.User_ID = m.UserID
								".$sWhere."
								".$sWhereAdd."
					ORDER BY	ID DESC
				;";
        //ProtocN("MrqToDo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aTodos = $db->GetDBAssoc($sSql);
        unset($db);

        return $aTodos;
    } // GetToDoData()


//---------------------------------------------------------------------------
//- Name		:	Set2Done												-
//- Descript	:	Todo Listeneintrag auf Erledigt setzen					-
//- Args		:	(int)	 $nSetDoneId		- Datensatz ID				-
//- Ret-Values	:	keine (void)											-
//- created		:	05.09.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function Set2Done($nSetDoneId)
    {
        global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern

        $sSql = "	UPDATE 	MrqToDo
				SET		  DoneDate	= CURRENT_TIMESTAMP
						, UserID	= ".$_SESSION['UID']."
				WHERE	ID	= ".$nSetDoneId."
			;";
        //ProtocN("MrqToDo: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);
        }
    } // Set2Done()


//---------------------------------------------------------------------------
//- Name		:	ShowFilter												-
//- Descript	:	Anzeigen der Dropdown / Select Filter					-
//- Args		:	(int)	 $nMenuID		- Menu ID						-
//-					(string) $sDateFrom		- Liste ab Datum				-
//-					(string) $sDateTo		- Liste bis Datum				-
//- Ret-Values	:	keine (void)											-
//- created		:	27.08.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function ShowFilter($nMenuID, $sDateFrom, $sDateTo, $aDoneFilter, $nDoneFilter)
    {
        $nAnzTabs = 8;

        HtmlSubTableStart($nAnzTabs, "width_100pr");
        HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");
        HtmlTrOpen();
        HtmlMakeLabel("Show", "ohne_rahmen text_norm", "", 1);


//---
//- Status (Select)
//---
        HtmlMakeLabel("Status", "ohne_rahmen text_norm", "text-align:right;", 1);
        echo "<TD class='ohne_rahmen text_norm'><SELECT name='DoneFilter' id='DoneFilter'>\n";

        foreach ($aDoneFilter AS $nDoneFilterKey => $aDoneFilterEntry) {
            $sSelected = $nDoneFilter == $nDoneFilterKey ? " selected" : "";
            echo "<OPTION value='".$nDoneFilterKey."' ".$sSelected."> ".$aDoneFilterEntry."</OPTION>\n";
        } // foreach

        echo "</SELECT></TD>\n";


//---
//- Date From
//---
        HtmlMakeLabel("from", "ohne_rahmen text_norm", "text-align:right;", 1);
        HtmlMakeInputField(
            "DateFrom",
            "text",
            "width_70px",
            $sDateFrom,
            false,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'",
            "<a href=\"javascript:OpenKalender('DateFrom')\"><img src='images/calendar.png' border='0'></a>"
        );


//---
//- Date To
//---
        HtmlMakeLabel("to", "ohne_rahmen text_norm", "text-align:right;", 1);
        HtmlMakeInputField(
            "DateTo",
            "text",
            "width_70px",
            $sDateTo,
            false,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'",
            "<a href=\"javascript:OpenKalender('DateTo')\"><img src='images/calendar.png' border='0'></a>"
        );


//---
//- View Button
//---
        HtmlMakeInputField(
            "SetFilter",
            "button",
            "button_border",
            "Show",
            true,
            "",
            "",
            "onclick=\"javascript:ShowFromTo('".$nMenuID."');\"",
            1,
            "class='ohne_rahmen'"
        );

        HtmlTrClose();
        HtmlSubTableEnd();
    } // ShowFilter()

?>