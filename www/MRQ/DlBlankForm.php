<?php

//---------------------------------------------------------------------------
//- Name	:	DlBlankForm.php												-
//- Descript:	Download / Verwaltung von Formularen 						-
//- created	:	23.09.2014 - B. Fischer										-
//- change	:	 8.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    DlBlankFormOut();
    GetBlankFormFiles();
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
    $sName = "DlBlankForm";                                // Name HTML Funktion
    $sJSFileName = "";                                            // JavaScript File
    $sBodyJSFileName = "wz_tooltip";                                    // JavaScript File
    $sHelpFile = "DlBlankForm";                                // Hilfedatei
    $sOriginalFile = basename(__FILE__);                            // Original Filename
    $sMode = $_GET['mode'];                                // Modus uebernehmen
    $nDsnr = $_GET['key'];                                    // Client ID
    $sTitle = "Blank Forms";                                // Fenstertitel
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


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['filter']) && $_GET['filter'] != "" ? $nFilter = $_GET['filter'] : $nFilter = 1;


//---
//- JavaScript
//---
    $sJs = "

			function BlankFormUpload(nMenuId, sOriginalFile)
			{
				//alert('BlankFormUpload: nMenuId=('+nMenuId+'), sOriginalFile=('+sOriginalFile+')');
				return window.open('SimpleUpload.php?B='+nMenuId+'&lst='+sOriginalFile+'&filekat=BlankForm', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=300');
			} // BlankFormUpload()


			function BlankFormPerform(sOriginalFile, nMenuId, sMode, nId)
			{
				//alert('BlankFormPerform: sOriginalFile=('+sOriginalFile+'), nMenuId=('+nMenuId+'), sMode=('+sMode+'), nId=('+nId+')');

				switch (sMode)
				{
					case 'cancel':
					case 'delete':
					case 'edit':
					case 'reaktivate':
					case 'save':
						document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'&key='+nId+'';
						break;
				} // switch
				document.data.submit();
			} // BlankFormPerform()


			function funFilter(obj)
			{
				 var idx=obj.selectedIndex;
				 var selected=obj.options[idx].value;
				 var o = document.getElementById('reading');
				 if (o)
				 	o.innerHTML = 'reading data ...';

				 self.location='".$sOriginalFile."?B=".$nMenuID."&filter=' + selected; 
			} // funFilter()


			function OpenWindowShowFile(nMenuId, sPath, sFile, bPic, nClientId)
			{
				//alert('OpenWindowShowFile: nMenuId=('+nMenuId+'), sPath=('+sPath+'), sFile=('+sFile+'), bPic=('+bPic+'), nClientId=('+nClientId+')');

				sOpenFile = sPath+sFile;
				//alert('Upload_File: sOpenFile=('+sOpenFile+')');
				window.open(sOpenFile, 'Name');
			} // OpenWindowShowfile()


		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nDsnr, "", "", "", "", 50, $aTmpArg);

    switch ($sMode)                                                        // Modus auswerten
    {
        case "delete":                                                    // loeschen
        case "save":                                                    // speichern
        case "reaktivate":                                                // reaktivieren
            SaveDlBlankForm($_POST, $nDsnr, $sMode);                    // Daten speichern
            break;

    } // switch

if ($sRoleID == CLIENT_MRQ)											// MRQ
	SelectFilter($nMenuID, $nFilter, $sOriginalFile);				// kann filtern
DlBlankFormOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nDsnr, $sRoleID, $nFilter);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	DlBlankFormOut											-
//- Descript	:	Ausgabe der wichtigen Adressen							-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Prog Name					-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(string) $sMode				- Modus						-
//-					(int)	 $nDsnr				- Datensatz Nr				-
//-					(string) $sRoleID			- Role ID					-
//-					(int)	 $nFilter			- Filter					-
//- Ret-Values	:	keine (void)											-
//- created		:	23.09.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function DlBlankFormOut(
        $aBerechtigung,
        $nBerID,
        $nMenuId,
        $sName,
        $sOriginalFile,
        $sMode,
        $nDsnr,
        $sRoleID,
        $nFilter
    ) {
        $nCols = 3;                                                        // Tabspalten
        $sPath = "Documents/BlankForms/";                                // Pfad setzen

        $bReadOnly = $sMode == "edit" ? false : true;

        $aBlFiles = GetBlankFormFiles($nFilter);                        // Blank Form files aus DB lesen
        //DebugArray($aBlFiles, "DlBlankForm - DlBlankFormOut - aBlFiles");

        if ((is_countable($aBlFiles) ? count(
                $aBlFiles
            ) : 0) > 0)                                        // Datensaetze vorhanden ?
        {
            $aColumnheader = ["Filecomment", "File", "Uploaded"];        // Tabellen Spaltenname
            $aDbFields = ["FormFileComment", "FormFileName", "FormUplDate"];        // Tabellen DB Name
            $aColumsize = ["70%", "10%", "10%", "10%"];        // Tabellen Spaltenbreite
            HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 2, "", "", false, false, false);

            foreach ($aBlFiles as $nDbKey => $aBlFilesEntry) {
                HtmlTrOpen();                                            // TR Oeffnen
                $nId = $aBlFilesEntry['ID'];                            // Datensatz ID

                foreach ($aDbFields as $nKey => $sFn) {
                    $sText = "";                                    // Ausgabetext
                    $sStyle2 = "";                                    // Style
                    $bEdit = false;                                // Darf Editiert werden

                    if ($nZeile % 2 == 0) {
                        $sStyleFirst = "";
                    } else {
                        $sStyleFirst = "background-color:Gainsboro;";
                    }

                    $sText = $aBlFilesEntry[$sFn];                    // DB Eintrag uebernehmen
                    $sStyle2 = "";

                    switch ($sFn)                                        // Tabellenfelder auswerten
                    {
                        case "FormFileComment":
                            $bEdit = true;
                            break;

                        case "FormFileName":
                            $sText = GetExtensionSymbol($nMenuId, $sPath, $aBlFilesEntry['FormFileName'], 15, 15, 0);
                            $sStyle2 = "text-align:center;";
                            break;

                        default:
                            break;
                    } // switch $sFn

                    $sStyle = $sStyleFirst.$sStyle2;

                    if (($bEdit == true) &&
                        ($bReadOnly == false) &&
                        ($nDsnr == $nId)) {
                        HtmlMakeInputField(
                            $sFn,
                            "text",
                            "width_450px",
                            $sText,
                            $bReadOnly,
                            $sStyle,
                            "",
                            "",
                            1,
                            "style='".$sStyle."'"
                        );
                    } else {
                        HtmlMakeLabel($sText, "norm_text", $sStyle);
                    }
                } // foreach


//---
//-	Buttons
//---
                if ($bReadOnly == true) {
                    if (($aBerechtigung[$nBerID]['RW'] == 1) ||            // Schreibberechtigt
                        ($sRoleID == CLIENT_MRQ))                        // Oder MRQ
                    {
                        HtmlMakeInputField(
                            "Edit",
                            "button",
                            "button_border width_50px",
                            "Edit",
                            true,
                            "",
                            "",
                            "onclick=\"javascript:BlankFormPerform('".$sOriginalFile."', '".$nMenuId."', 'edit', '".$nId."');\"",
                            1,
                            "style='".$sStyle."'"
                        );
                    } else {
                        HtmlLeerTd(1, "ohne_rahmen", $sStyle);
                    }            // Leere Tab Felder

                    if ($sRoleID == CLIENT_MRQ)                            // Nur MRQ darf loeschen
                    {
                        if ($aBlFilesEntry['FormFileAktiv'] == 1) {
                            HtmlMakeInputField(
                                "Delete",
                                "button",
                                "button_border width_70px",
                                "delete",
                                true,
                                "",
                                "",
                                "onclick=\"javascript:BlankFormPerform('".$sOriginalFile."', '".$nMenuId."', 'delete', '".$nId."');\"",
                                1,
                                "style='".$sStyle."'"
                            );
                        } else {
                            HtmlMakeInputField(
                                "Aktivate",
                                "button",
                                "button_border width_70px",
                                "reaktivate",
                                true,
                                "",
                                "",
                                "onclick=\"javascript:BlankFormPerform('".$sOriginalFile."', '".$nMenuId."', 'reaktivate', '".$nId."');\"",
                                1,
                                "style='".$sStyle."'"
                            );
                        }
                    } else {
                        HtmlLeerTd(1, "ohne_rahmen", $sStyle);
                    }            // Leere Tab Felder
                } else {
                    if ($nDsnr == $nId) {
                        HtmlMakeInputField(
                            "Save",
                            "button",
                            "button_border width_50px",
                            "save",
                            true,
                            "",
                            "",
                            "onclick=\"javascript:BlankFormPerform('".$sOriginalFile."', '".$nMenuId."', 'save', '".$nId."');\"",
                            1,
                            "style='".$sStyle."'"
                        );
                        HtmlMakeInputField(
                            "Cancel",
                            "button",
                            "button_border width_50px",
                            "cancel",
                            true,
                            "",
                            "",
                            "onclick=\"javascript:BlankFormPerform('".$sOriginalFile."', '".$nMenuId."', 'cancel', '".$nId."');\"",
                            1,
                            "style='".$sStyle."'"
                        );
                    } else {
                        HtmlLeerTd(2, "ohne_rahmen", $sStyle);
                    }            // Leere Tab Felder
                }

                HtmlTrClose();                                            // TR Schliessen
                $nZeile++;
            } // foreach

            HtmlTabHeaderFoot();                                        // Tabelheader ende
        } else {
            HTMLSpaceline("", $nCols, 1, 10);                            // Leerzeile ausgeben (Abstand)
            HtmlTrOpen();                                                // TR oeffnen
            HtmlMakeLabel("No Files available!", "ohne_rahmen text_bold_rot", "", $nCols);
            HtmlTrClose();                                                // TR oeffnen
        }

    } // DlBlankFormOut()


//---------------------------------------------------------------------------
//- Name		:	GetBlankFormFiles										-
//- Descript	:	Ausgabe der wichtigen Adressen							-
//- Args		:	(int)	 $nFilter		- Filter						-
//- Ret-Values	:	(array)	 $aBlFiles		- Array mit Files aus DB		-
//- created		:	23.09.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetBlankFormFiles($nFilter)
    {
        $bAktiv = null;
        $sWhere = "";

        switch ($nFilter) {
            case 0:                                                        // All
                break;

            case 1:                                                        // Nur Aktive
                $sWhere = " WHERE	FormFileAktiv = 1";
                break;

            case 2:                                                        // deaktivierte
                $sWhere = " WHERE	FormFileAktiv = 0";
                break;
        } // switch

        $nAktiv = $bAktiv == true ? 1 : 0;
        $sSql = "	SELECT 		bff.*
							, DATE_FORMAT(bff.FormUplDate, '%d.%m.%Y')		AS	FormUplDate
				FROM 		BlankFormFiles	AS	bff
				".$sWhere."
				ORDER BY	FormFileComment
			;";
        //ProtocN("DlBlankForm: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        $db = new db();
        $aBlFiles = $db->GetDBAssoc($sSql);
        unset($db);

        return $aBlFiles;
    } // GetBlankFormFiles()


//---------------------------------------------------------------------------
//- Name		:	SaveDlBlankForm											-
//- Descript	:	Dl Blank Form Aenderung speichern						-
//- Args		:	(array)  $aPostData		- POST Daten					-
//-					(int)	 $nDsnr			- Datensatz ID					-
//-					(string) $sMode			- Modus							-
//- Ret-Values	:	(string) $sMsg			- Message bei Fehler			-
//- created		:	23.09.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function SaveDlBlankForm($aPostData, $nDsnr, $sMode)
    {
        $sDoDb = null;
        global $bSqlExecAUS;
        $sMsg = "";

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
            DebugArray($aPostData, "PostData");
        }

        $sFormFileComment = SecureInput($aPostData['FormFileComment']);

        switch ($sMode) {
            case "delete":
                $sDoDb = " FormFileAktiv	= 0";
                break;

            case "save":
                $sDoDb = " FormFileComment	= '".$sFormFileComment."'";
                break;

            case "reaktivate":
                $sDoDb = " FormFileAktiv	= 1";
                break;
        } // switch

        $sSql = "	UPDATE 	BlankFormFiles
				SET		".$sDoDb."
				WHERE	ID = ".$nDsnr."
			;";

        //ProtocN("DlBlankForm: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);

            if ($aDbResult == false) {
                ProtocN("DlBlankForm: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
                $sMsg .= "DlBlankForm: Problems occurred when saving<br>";
            }
        } else {
            ProtocN("DlBlankForm: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        return $sMsg;
    } // SaveDlBlankForm()


//---------------------------------------------------------------------------
//- Name:	 	SelectFilter												-
//- Descript:	Filter Auswahl												-
//- Args:		(int) $nSeite		- aktuelle Seitennummer					-
//- Ret-Values:	keine (void)												-
//- created:	23.09.2011 - B. Fischer										-
//- change:																	-
//---------------------------------------------------------------------------

    function SelectFilter($nMenuID, $nFilterID, $sOriginalFile)
    {
        HTMLSpaceline("ohne_rahmen", 1, 1, 5);                            // Leerzeile ausgeben (Abstand)

        $aFilterData = ['all', 'active', 'deleted'];

        HtmlTrOpen();                                                    // TR oeffnen
        echo "<TD class='norm_text ohne_rahmen'> Select files:\n";
        echo "<SELECT class='width_100px' name='filter' id='filter' onchange='funFilter(this);'>\n";

        foreach ($aFilterData AS $nKey => $aFilterEntry) {
            $sSelect = $nFilterID == $nKey ? 'selected' : '';
            echo "<OPTION value='".$nKey."' ".$sSelect.">$aFilterEntry</OPTION>\n";
        } // foreach

        echo "</SELECT>\n";
        echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
        echo "</TD>\n";
        HtmlTrClose();                                                    // TR schliessen
    } // SelectFilter()


?>