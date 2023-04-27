<?php
//---------------------------------------------------------------------------
//- Name	:	GeneralTerm.php												-
//- Descript:	Anzeige von General Terms									-
//- created	:	25.06.2013 - B. Fischer										-
//- change	:	 7.10.2013 - B. Fischer										-
//-					- SelectRegion()		zugefuegt						-
//-				10.02.2014 - B. Fischer										-
//-					- Wenn kein Image, Send2Export() aufrufen				-
//-				13.02.2014 - B. Fischer										-
//-					- Je nach Extension, Ausgabeart festlegen				-
//-				24.03.2014 - B. Fischer										-
//-					- Browser MS IE braucht bei DOCX Files eine Sonderbe-	-
//-						handlung. (Extra File Open Button, da mit Body		-
//-						onload nicht funktioniert)							-
//-																			-
//- 			 8.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    GetFileName();
    SelectRegion();
    */

    require_once('lib/constant.php');                                    // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                        // Lib Funktionen
    require_once('lib/functions.php');                                    // Lib Funktionen

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
    $aBerechtigung = $_SESSION['Auth'];                                // Berechtigungsarray
    $nMenuID = $_GET['B'];                                        // MenuID
    $nBerID = -1;                                                // BerechtigungsID
    $sName = "GeneralTerm";                                    // Name HTML Funktion
    $sHelpFile = "";                                                // Hilfedatei
    $sOriginalFile = basename(__FILE__);                                // Original Filename
    $sMode = $_GET['mode'];                                    // Modus uebernehmen
    $nDsnr = $_GET['key'];                                        // Datensatznummer
    $sTitle = "General Term";                                    // Fenstertitel
    $bDeb = false;                                            // Debugschalter
    $sReadOnly = true;                                                // Read Only Flag
    $sMsg = "";                                                // Fehlernachrichten
    $nDefIdx = 1;                                                // Default Index


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['F']) && $_GET['F'] != "" ? $nFileId = $_GET['F'] : $nFileId = 0;
    isset($_GET['k']) && $_GET['k'] != "" ? $sKat = $_GET['k'] : $sKat = "";
    isset($_GET['c']) && $_GET['c'] != "" ? $nClientId = $_GET['c'] : $nClientId = 0;
    isset($_GET['R']) && $_GET['R'] != "" ? $nRegionId = $_GET['R'] : $nRegionId = 0;


//protoc("nFileId", $nFileId, DEBUG_LOGFILE);
//protoc("sKat", $sKat, DEBUG_LOGFILE);


//---
//- JavaScript
//---
    $sJs = "

			function OpenWindowShowPic(nMenuId, sKat, nFileId)
			{
				//alert('OpenWindowShowFile: nMenuId=('+nMenuId+'), sKat=('+sKat+'), nFileId=('+nFileId+')');

				var width	= 500;
				var height	= 350;
		 		var left	= (screen.width  - width) / 2;
				var top		= (screen.height - height) / 2;

				window.open('ShowPic.php?B='+nMenuId+'&k='+sKat+'&F='+nFileId+'', 'ShowPic', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no,dependent=no,');
			} // OpenWindowShowPic()


			function xOpenWindowShowFile(sFile) 
			{
				alert('sFile=('+sFile+')');
				window.open(sFile, 'Name');
			} // OpenWindowShowFile()


			function OpenWindowShowFile(sPath, sFile) 
			{
				if (sPath.lastIndexOf('/') == sPath.length - 1)
					sOpenFile = sPath+sFile;
				else
					sOpenFile = sPath+'/'+sFile;
				window.open(sOpenFile, 'Name');
				SetMenu();
			} // OpenWindowShowFile()


			function SetMenu()
			{
				window.location.href='Menu.php';
			} // SetMenu()


			function ViewFile(sFile) 
			{
				//alert('sFile=('+sFile+')');
				window.open(sFile, 'Name', 'dependent=no, resizable=no, scrollbars=yes');
				SetMenu();
			} // ViewFile()

		";


//---
//- Fileinfo aus DB lesen
//---
    $aDbData = GetFileName($sKat, $nFileId, $nRegionId);
    $sFileName = $aDbData[$nDefIdx]['PathName'].$aDbData[$nDefIdx]['UplFileName'];

    if ((!isset($_GET['R'])) ||
        (isset($_GET['R']) && $_GET['R'] > 0)) {
        if ($sFileName == "") {
            $sBodyFunction = "<body id='myBody' onload='SetMenu();'>\n";
        } else {
            $aBrowser = get_browser(null, true);
            $sExtension = strtoupper(GetExtension($sFileName));
            //protoc("sExtension", $sExtension, "test.log");

            switch ($sExtension) {
                case "GIF":
                case "JPG":
                case "JPEG":
                    $sBodyFunction = "<body id='myBody' onload=\"OpenWindowShowPic('".$nMenuID."', '".$sKat."', '".$nFileId."');\">\n";
                    break;

                case "PDF":
                    $sBodyFunction = "<body id='myBody' onload=\"ViewFile('".$sFileName."');\">\n";
                    break;

                case "DOC":
                    if ((isset($_SERVER['HTTP_USER_AGENT']) && strpos((string)$_SERVER['HTTP_USER_AGENT'], 'MSIE')) ||
                        ($aBrowser['browser'] == "IE")) {
                        Send2Export($sFileName);
                    } else {
                        $sBodyFunction = "<body id='myBody' onload=\"OpenWindowShowFile('".$aDbData[$nDefIdx]['PathName']."', '".$aDbData[$nDefIdx]['UplFileName']."');\">\n";
                    }
                    break;

                case "DOCX":
                    if ((isset($_SERVER['HTTP_USER_AGENT']) && strpos((string)$_SERVER['HTTP_USER_AGENT'], 'MSIE')) ||
                        ($aBrowser['browser'] == "IE")) {
                        HtmlTrOpen();                                    // TR Oeffnen
                        HtmlMakeInputField(
                            "show",
                            "button",
                            "button",
                            "Open File",
                            false,
                            $sButtonColor,
                            "",
                            "onclick=\"javascript:OpenWindowShowFile('".$aDbData[$nDefIdx]['PathName']."', '".$aDbData[$nDefIdx]['UplFileName']."');\"",
                            1,
                            "style='".$sStyle."'",
                            "",
                            "",
                            $bExport
                        );
                        HtmlTrClose();                                    // TR Schliessen
                    } else {
                        $sBodyFunction = "<body id='myBody' onload=\"OpenWindowShowFile('".$aDbData[$nDefIdx]['PathName']."', '".$aDbData[$nDefIdx]['UplFileName']."');\">\n";
                    }
                    break;

                default:
                    Send2Export($sFileName);
                    break;
            } // switch
        }
    }


//---
//- HTML Header Bereich erzeugen
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);        // HTML Header aufbauen (lib)
    HtmlBody(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sTitle,
        $sOriginalFile,
        $sMode,
        $sHelpFile,
        $sMsg,
        $sBodyFunction
    );
    if (isset($_GET['R'])) {
        SelectRegion($sOriginalFile, $nMenuID, $nClientId, $sKat, $nFileId, $nRegionId);
    }


//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);                                                // HTML Bodyende (lib)
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---------------------------------------------------------------------------
//- Name		:	GetFileName												-
//- Descript	:	Filename fuer Anzeige aus DB lesen						-
//- Args		:	(string)  $sKat			- Kategorie						-
//-					(int)	  $nFileId		- File ID						-
//- Ret-Values	:	(string)  $sFileName	- Filename incl. Pfad			-
//- created		:	25.06.2013 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

    function GetFileName($sKat, $nFileId, $nRegionId)
    {
        $sSql = null;
        $nDefIdx = 1;
        //protoc("GeneralTerm - GetFileName: nRegionId", $nRegionId, DEBUG_LOGFILE);
        $nRegionId > 0 ? $sWhereAdd = " AND RegionID = ".$nRegionId."" : $sWhereAdd = "";

        switch ($sKat) {
            case "GTM":
                $sSql = "	SELECT		gt.ID 
									, gt.UplFileName 								AS	UplFileName 
									, gt.PathName 									AS	PathName
									, DATE_FORMAT(gt.ActiveFrom, '%d.%m.%Y')		AS	ActiveFrom
									, DATE_FORMAT(gt.ActiveFrom, '%Y%m%d')			AS	ActiveFromTest
									, DATE_FORMAT(CURRENT_TIMESTAMP, '%Y%m%d')		AS	CurrentTest

						FROM		GeneralTerms									AS	gt
						INNER JOIN	(	SELECT 	MAX(ActiveFrom) 					AS	MaxActivFrom 
										FROM 	GeneralTerms 
										WHERE 	Category = ".$nFileId."
												AND ActiveFrom IS NOT NULL 
												AND ValidFrom IS NOT NULL)			AS	p	ON gt.ActiveFrom = p.MaxActivFrom
						WHERE 		Category = ".$nFileId."
									".$sWhereAdd."
						LIMIT		1
				;";

                break;

            default:
                break;
        } // switch
        //ProtocN("GeneralTerm: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDbData = $db->GetDBAssoc($sSql);
        unset($db);

        return $aDbData;
//	return $aDbData[$nDefIdx]['PathName'].$aDbData[$nDefIdx]['UplFileName']; 
    } // GetFileName()


//---------------------------------------------------------------------------
//- Name		:	SelectRegion											-
//- Descript	:	Selektieren der Region									-
//- Args		:	(string)  $sOriginalFile	- Filename (dieser)			-
//-					(int)	  $nMenuID			- Menu ID					-
//-					(int)	  $nClientID		- Client ID					-
//-					(string)  $sKat				- Kategorie					-
//-					(int)	  $nFileId			- File ID					-
//-					(int)	  $nRegionId		- Region ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	 7.10.2013 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

    function SelectRegion($sOriginalFile, $nMenuID, $nClientId, $sKat, $nFileId, $nRegionId)
    {
        $sSql = " SELECT * FROM lov_areas WHERE deleted IS NULL ORDER BY sort, name ;";
        //ProtocN("GeneralTerm: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aRegion = $db->GetDBAssoc($sSql);
        unset($db);
        //DebugArray($aRegion, "GeneralTerm - SelectRegion: aRegion");

        HtmlTrOpen();                                                    // TR Tag Oeffnen
        echo "<TD class='ohne_rahmen text_norm'>\n";
        echo "Select Region: \n";                                        // Label

        echo "<SELECT name='Region' id='Region' onChange=\"self.location='".$sOriginalFile."?B=".$nMenuID."&F=".$nFileId."&k=".$sKat."&R=' + this.options[this.selectedIndex].value; return true;\">\n";
        echo "<OPTION value='0'>&nbsp;</OPTION>\n";                        // Leere Option

        foreach ($aRegion AS $nKey => $aRegionEntry) {
            if ($aRegionEntry['active'] == 1) {
                $nRegionId == $aRegionEntry['ID'] ? $sSelect = "selected" : $sSelect = "";
                echo "<OPTION value=".$aRegionEntry['ID']." ".$sSelect."> ".$aRegionEntry['Name']." </OPTION>\n";
            }
        } // foreach

        echo "</SELECT>\n";
        echo "</TD>\n";
        HtmlTrClose();                                                    // TR Tag Oeffnen
    } // SelectRegion();


?>