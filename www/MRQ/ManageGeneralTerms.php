<?php

//---------------------------------------------------------------------------
//- Name	: 	ManageGeneralTerms.php										-
//- Descript:	Aufbau der HTML Page fuer General Terms Verwaltung			-
//- created	:	24.06.2013 - B. Fischer										-
//- change	:	25.06.2013 - B. Fischer										-
//-					- ManageGeneralTermsOut()		geaendert				-
//-				22.07.2013 - B. Fischer										-
//-					- GetGeneralTermsArray()		geaendert				-
//-					- SelectTerm()					geaendert				-
//-				 1.10.2013 - B. Fischer										-
//-					- GetGeneralTermsArray()		geaendert				-
//-				 7.10.2013 - B. Fischer										-
//-					- GetGeneralTermsArray()			geaendert			-
//-					- SortAssocArrayByMultipleKeys()	eingebunden			-
//-					- CreateSortOptions()				zugefuegt			-
//-					- GetGeneralTermName()				zugefuegt			-
//-					- IsTermWithRegion()				zugefuegt			-
//-					- ManageGeneralTermsOut()			geaendert			-
//-					- GetGeneralTermData()				geaendert			-
//-																			-
//- 			 8.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    ManageGeneralTermsOut();
    CreateSortOptions();
    GetGeneralTermsArray();
    GetGeneralTermName();
    GetGeneralTermData();
    IsTermWithRegion();
    SaveManageGeneralTerms();
    SelectTerm();
    */

    require_once('lib/constant.php');                                    // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                        // Lib Funktionen
    require_once('lib/functions.php');                                    // Lib Funktionen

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
    $sTitle = "Manage General Terms";                            // Formulartitel - wird unten geaendert
    $sName = "ManageGeneralTerms";                                // Name HTML Funktion
    $sJSFileName = "";                                                // JavaScript File
    $sHelpFile = "ManageGeneralTerms";                                // Hilfedatei
    $sLogTable = "ManageGeneralTerms";                                // Logfile Tabelle
    $sOriginalFile = basename(__FILE__);                                // Original Filename
    $sBodyFunction = "";                                                // Body Function
    $sMsg = "";                                                // Fehlertext
    $nFilter = 0;                                                // Filterwert
    $sMode = $_GET["mode"];                                    // Modus uebernehmen
    $sListe = $_GET['lst'];                                        // zugehoeriges Listenformular von dem der Aufruf stammt
    $nDsnr = $_GET['key'];                                        // Client ID
    $bTermWithRegion = false;


    if (!isset($_GET['m']) && isset($_POST['m']))                        // gemerkte Menuekennung wieder verwenden
    {
        $_GET['m'] = SecureInput($_POST['m']);
    }


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }

    if ((strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) != "ADMIN") &&
        (strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) != "EDIT_INTERN")) {
        header("Location:menu.php");
    }


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['GTM']) && $_GET['GTM'] != "" ? $nTermId = $_GET['GTM'] : $nTermId = "0";

    $aTerms = GetGeneralTermsArray();
    SortAssocArrayByMultipleKeys($aTerms, CreateSortOptions("Line"));    // Array Sortieren
    $sTermName = GetGeneralTermName($aTerms, $nTermId);
    $bTermWithRegion = IsTermWithRegion($aTerms, $nTermId);


//---
//- Mode Auswerten
//---
    if ($sMode == "save")                                                // Speicher Modus
    {
        $nDsnr = SaveManageGeneralTerms($_POST, $nDsnr, $nTermId, $nUID, $sLogTable);
    }    // Aenderungen speichern


//---
//- JavaScript
//---
    $sJs = "	

		var popup = null;


		function funUnloadMe() 
		{
			document.data.action='Menu.php';
			document.data.submit();
		} // funUnload_e()


		function funManageUploadTerms(mode)	
		{
			switch (mode) 
			{
				case 'back':
				case 'close':
					if (popup && !popup.closed)
						popup.close();

					if (mode == 'close') 
					{
						window.close();
						break;
					}

					funUnloadMe(); 									// zurueck ins Menue
					break;

				case 'cancel':
					document.data.action='".$sOriginalFile."?B=".$nMenuID."&GTM=".$nTermId."';
					document.data.submit();
					break;

				case 'new':
					popup = funOpenUpload(".$nMenuID.", 'GTM', ".$nTermId.", '".$sOriginalFile."');
					break;
			} // switch
		} // funManageUploadTerms()


		function funOpenUpload(nMenuID, sFileKat, nClientId, sOriginalfile) 
		{
			return window.open('SimpleUpload.php?B='+nMenuID+'&lst='+sOriginalfile+'&filekat='+sFileKat+'&client=".$nTermId."&t=".$sTermName."&r=".$bTermWithRegion."', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=300');
		} // funOpenUpload()


		function OpenWindowShowFile(sPath, sFile) 
		{
			//sOpenFile = sPath+'/'+sFile;
			//alert('sPath=('+sPath+'), sFile=('+sFile+')');

			if (sPath.lastIndexOf('/') == sPath.length - 1)
				sOpenFile = sPath+sFile;
			else
				sOpenFile = sPath+'/'+sFile;
			//alert('sOpenFile=('+sOpenFile+')');
			window.open(sOpenFile, 'Name');
		} // OpenWindowShowFile()


		function OWShowFile(sPath, sFile)
		{
			if (sPath.lastIndexOf('/') == sPath.length - 1)
				sOpenFile = sPath+sFile;
			else
				sOpenFile = sPath+'/'+sFile;
			window.open('OwShowFile.php?B=".$nMenuID."&p='+sPath+'&f='+sFile+'', 'Name');
		}


		function Perform(mode, key)	
		{
			document.data.action='".$sOriginalFile."?B=".$nMenuID."&GTM=".$nTermId."&key='+key+'&mode='+mode+'';
			document.data.submit();
		} // Perform()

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
        $nClientID,
        $_GET['m'],
        '',
        '',
        $sJSFileName
    );    // HTML Body aufbauen (lib)
    SelectTerm($sOriginalFile, $nMenuID, $aTerms, $nTermId);


//---
//- Eigener Daten-/Tabellenbereich
//---
    ManageGeneralTermsOut($aBerechtigung, $nBerID, $nMenuID, $sName, $aTerms, $nTermId, $nDsnr, $sMode);


//---
//- HTML End Bereich erzeugen
//---
    HtmlBodyFoot($sName);                                                // Body Ende
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)

//---
//- Funktionen ----------------------------------------
//--- 

//---------------------------------------------------------------------------
//- Name		:	ManageGeneralTermsOut									-
//- Descript	:	Tabelle mit Inputfelder fuer General Terms erzeugen		-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Programm Name					-
//-					(array)  $aTerms		- Term Array					-
//-					(int)    $nTermId		- Term ID						-
//-					(int) 	 $nDsnr			- Datensatznummer				-
//-					(string) $sMode			- Modus							-
//- Ret-Values	:	keine (void)											-
//- created		:	24.06.2013 - B. Fischer									-
//- change		:	25.06.2013 - B. Fischer									-
//-						- Button Show zugefuegt								-
//-					 7.10.2013 - B. Fischer									-
//-						- $bWithRegion eingebunden							-
//-						- case "RegionID" zugefuegt							-
//---------------------------------------------------------------------------

    function ManageGeneralTermsOut($aBerechtigung, $nBerID, $nMenuID, $sName, $aTerms, $nTermId, $nDsnr, $sMode)
    {
        global $position;

        $sOriginalFile = basename(__FILE__);
        $sButtonColor = "background-color:#DCDCDC;";                    // Button BG Farbe
        $nZeile = 0;
        $bExport = false;
        $bWithRegion = false;

        $sMode == "edit" ? $bEditMode = true : $bEditMode = false;        // Edit Modus ?

        $aDbData = GetGeneralTermData($nTermId, $nDsnr);                // Terms aus DB lesen

        foreach ($aDbData as $nDbKey => $aDbEntry) {
            if ($aDbEntry['RegionID'] > 0) {
                $bWithRegion = true;
            }
        } // foreach

        if ((is_countable($aDbData) ? count($aDbData) : 0) > 0) {
            if ($bWithRegion == true) {
                $aColumnheader = [
                    "Contents",
                    "Region",
                    "uploaded",
                    "by",
                    "Valid from",
                    "approved",
                    "at",
                    "by",
                    "active from",
                ];
                $aDbFields = [
                    "Comment",
                    "RegionID",
                    "Uploaded",
                    "UploadedBy",
                    "ValidFrom",
                    "Approved",
                    "ApprovedAt",
                    "ApprovedBy",
                    "ActiveFrom",
                ];
            } else {
                $aColumnheader = ["Contents", "uploaded", "by", "Valid from", "approved", "at", "by", "active from"];
                $aDbFields = [
                    "Comment",
                    "Uploaded",
                    "UploadedBy",
                    "ValidFrom",
                    "Approved",
                    "ApprovedAt",
                    "ApprovedBy",
                    "ActiveFrom",
                ];
            }
            HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "", 2);

            foreach ($aDbData as $nDbKey => $aDbEntry) {
                HtmlTrOpen();                                            // TR Tag Oeffnen
                $nId = $aDbEntry['ID'];                                    // Term ID

                foreach ($aDbFields as $nKey => $sFn) {
                    $sText = "";                                    // Ausgabetext
                    $sStyle2 = "";                                    // Style
                    $sClass = "";                                    // CSS Class
                    $sJs = "";                                    // JavaScript
                    $sChk = '';                                    // Checked fuer Checkbox
                    $bCheckBox = false;                                // Checkbox Status
                    $nShowArt = 0;                                    // 0 = Anzeige, 1 = Inputfield

                    if ($nZeile % 2 == 0) {
                        $sStyleFirst = "background-color:#DCDCDC;";
                    } else {
                        $sStyleFirst = "";
                    }                                //background-color: #FFFFFF; ";

                    $sText = $aDbEntry[$sFn];

                    switch ($sFn)                                        // Auswerten den Feldnamens
                    {
                        case "ActiveFrom":
                            $nShowArt = 1;
                            break;

                        case "Approved":
                            $bCheckBox = true;
                            $sChk = $sText != "" ? "checked" : "";
                            $sText == "" ? $sText = "<img src=\"images/nok.jpg\" border='0'>" : $sText = "<img src=\"images/ok.jpg\" border='0'>";
                            $sStyle2 = "text-align:center;";
                            $nShowArt = $bEditMode == false ? 0 : 1;
                            break;

                        case "Comment":
                            $nShowArt = 1;
                            $sClass = "width_300px";
                            break;

                        case "RegionID":
                            $sText = GetRegionById($sText);
                            break;

                        default:
                            break;
                    } // switch

                    $sStyle = $sStyleFirst.$sStyle2;

                    if ($bEditMode == false) {
                        HtmlMakeLabel($sText, "text_norm plus24px", $sStyle);
                    } else {
                        if (($nDsnr == $nId) && ($nShowArt == 1)) {
                            if ($bCheckBox == true) {
                                HtmlMakeInputField(
                                    $sFn,
                                    "checkbox",
                                    "",
                                    "1",
                                    false,
                                    $sStyle,
                                    $sChk,
                                    "",
                                    1,
                                    "style='".$sStyle."'",
                                    "",
                                    "",
                                    $bExport
                                );
                            } else {
                                HtmlMakeInputField(
                                    $sFn,
                                    "text",
                                    $sClass,
                                    $sText,
                                    false,
                                    $sStyle,
                                    "",
                                    $sJs,
                                    1,
                                    "style='".$sStyle."'",
                                    "",
                                    "",
                                    $bExport
                                );
                            }
                        } else {
                            HtmlMakeLabel($sText, "text_norm plus24px", $sStyle);
                        }
                    }
                } // foreach


                if ($bEditMode == false) {
                    if ($aBerechtigung[$nBerID]['RW'] == 1) {
                        HtmlMakeInputField(
                            "edit",
                            "button",
                            "button_small",
                            "edit",
                            false,
                            $sButtonColor,
                            "",
                            "onclick=\"javascript:Perform('edit','".$nId."');\"",
                            1,
                            "style='".$sStyle."'",
                            "",
                            "",
                            $bExport
                        );
                    }
                } else {
                    if ($nDsnr == $nId) {
                        HtmlMakeInputField(
                            "save",
                            "button",
                            "button_small",
                            "save",
                            false,
                            $sButtonColor,
                            "",
                            "onclick=\"javascript:Perform('save', '".$nId."');\"",
                            1,
                            "style='".$sStyle."'",
                            "",
                            "",
                            $bExport
                        );
                        HtmlMakeInputField(
                            "cancel",
                            "button",
                            "button_small",
                            "cancel",
                            false,
                            $sButtonColor,
                            "",
                            "onclick=\"javascript:funManageUploadTerms('cancel');\"",
                            1,
                            "style='".$sStyle."'",
                            "",
                            "",
                            $bExport
                        );
                    } else {
                        HtmlMakeLabel("&nbsp;", "text_norm plus24px", $sStyle, 2);
                    }
                }

                $nZeile++;
            } // foreach

            HtmlTabHeaderFoot($sName);
        } else {
            HtmlTrOpen();                                                // TR Tag Oeffnen
            HtmlMakeLabel("no data available", "ohne_rahmen error plus24px");
            HtmlTrClose();                                                // TR Tag Schliessen
        }
    } // ManageGeneralTermsOut()


//---------------------------------------------------------------------------
//- Name		:	CreateSortOptions										-
//- Descript	:	Array mit Sortieroptionen fuer Assoc Array erzeugen		-
//- Args		:	(string) $sDbOrder		- Sortierfolge					-
//- Ret-Values	:	(array)	 $aSortOptions	- Sortieroptionen				-
//- created		:	 7.10.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function CreateSortOptions($sDbOrder)
    {
        $aSortOptions = [];
        switch ($sDbOrder) {
            case "Line":
                $aSortOptions[0]['name'] = "Line";
                $aSortOptions[0]['sort'] = "ASC";
                break;
        } // switch

        $aSortOptions[0]['case'] = true;

        return $aSortOptions;
    } // CreateSortOptions()


//---------------------------------------------------------------------------
//- Name		:	GetGeneralTermsArray									-
//- Descript	:	Terms Kategorien + Ids erzeugen							-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array)	 $aTerms		- Array mit Terms				-
//- created		:	24.06.2013 - B. Fischer									-
//- changes		:	22.07.2013 - B. Fischer									-
//-						- Arrayelement Activ zugefuegt						-
//-					 1.10.2013 - B. Fischer									-
//-						- Term ID 12 + 13 zugefuegt							-
//-					 7.10.2013 - B. Fischer									-
//-						- Array Element 'Line' zugefuegt (fuer Sort)		-
//-						- Array Element 'Region' zugefuegt					-
//---------------------------------------------------------------------------

    function GetGeneralTermsArray()
    {
        $aTerms = [];
        $aTerms[0]['ID'] = "0";
        $aTerms[0]['Name'] = "MRQ - use of System";
        $aTerms[0]['KatId'] = "0";
        $aTerms[0]['Line'] = "1";
        $aTerms[0]['Region'] = "0";
        $aTerms[0]['Activ'] = "1";

        $aTerms[1]['ID'] = "1";
        $aTerms[1]['Name'] = "of Business";
        $aTerms[1]['KatId'] = "1";
        $aTerms[1]['Line'] = "0";
        $aTerms[1]['Region'] = "0";
        $aTerms[1]['Activ'] = "0";

        $aTerms[2]['ID'] = "2";
        $aTerms[2]['Name'] = "MRQ - Ship Managers";
        $aTerms[2]['KatId'] = "2";
        $aTerms[2]['Line'] = "2";
        $aTerms[2]['Region'] = "0";
        $aTerms[2]['Activ'] = "1";

        $aTerms[3]['ID'] = "3";
        $aTerms[3]['Name'] = "MRQ - PMSC";
        $aTerms[3]['KatId'] = "3";
        $aTerms[3]['Line'] = "3";
        $aTerms[3]['Region'] = "0";
        $aTerms[3]['Activ'] = "1";

        $aTerms[4]['ID'] = "4";
        $aTerms[4]['Name'] = "MRQ Guardcon";
        $aTerms[4]['KatId'] = "4";
        $aTerms[4]['Line'] = "5";
        $aTerms[4]['Region'] = "0";
        $aTerms[4]['Activ'] = "1";

        $aTerms[5]['ID'] = "5";
        $aTerms[5]['Name'] = "BIMCO Guardcon";
        $aTerms[5]['KatId'] = "5";
        $aTerms[5]['Line'] = "11";
        $aTerms[5]['Region'] = "0";
        $aTerms[5]['Activ'] = "1";

        $aTerms[6]['ID'] = "6";
        $aTerms[6]['Name'] = "RUF";
        $aTerms[6]['KatId'] = "6";
        $aTerms[6]['Line'] = "7";
        $aTerms[6]['Region'] = "0";
        $aTerms[6]['Activ'] = "1";

        $aTerms[7]['ID'] = "7";
        $aTerms[7]['Name'] = "Stand. operat. guideline";
        $aTerms[7]['KatId'] = "7";
        $aTerms[7]['Line'] = "8";
        $aTerms[7]['Region'] = "0";
        $aTerms[7]['Activ'] = "1";

        $aTerms[8]['ID'] = "8";
        $aTerms[8]['Name'] = "Post Incident ICC Report";
        $aTerms[8]['KatId'] = "8";
        $aTerms[8]['Line'] = "17";
        $aTerms[8]['Region'] = "0";
        $aTerms[8]['Activ'] = "1";

        $aTerms[9]['ID'] = "9";
        $aTerms[9]['Name'] = "Post Transit Report";
        $aTerms[9]['KatId'] = "9";
        $aTerms[9]['Line'] = "18";
        $aTerms[9]['Region'] = "0";
        $aTerms[9]['Activ'] = "1";

        $aTerms[10]['ID'] = "10";
        $aTerms[10]['Name'] = "Important Contacts";
        $aTerms[10]['KatId'] = "10";
        $aTerms[10]['Line'] = "19";
        $aTerms[10]['Region'] = "0";
        $aTerms[10]['Activ'] = "1";

        $aTerms[11]['ID'] = "11";
        $aTerms[11]['Name'] = "News";
        $aTerms[11]['KatId'] = "11";
        $aTerms[11]['Line'] = "25";
        $aTerms[11]['Region'] = "0";
        $aTerms[11]['Activ'] = "0";

        $aTerms[12]['ID'] = "12";
        $aTerms[12]['Name'] = "Expl. notes Guardcon";
        $aTerms[12]['KatId'] = "12";
        $aTerms[12]['Line'] = "12";
        $aTerms[12]['Region'] = "0";
        $aTerms[12]['Activ'] = "1";

        $aTerms[13]['ID'] = "13";
        $aTerms[13]['Name'] = "MRQ Guard W-Africa";
        $aTerms[13]['KatId'] = "13";
        $aTerms[13]['Line'] = "6";
        $aTerms[13]['Region'] = "0";
        $aTerms[13]['Activ'] = "1";

        $aTerms[14]['ID'] = "14";
        $aTerms[14]['Name'] = "Guardcon Risk";
        $aTerms[14]['KatId'] = "14";
        $aTerms[14]['Line'] = "13";
        $aTerms[14]['Region'] = "0";
        $aTerms[14]['Activ'] = "1";

        $aTerms[15]['ID'] = "15";
        $aTerms[15]['Name'] = "MRQ Comment";
        $aTerms[15]['KatId'] = "15";
        $aTerms[15]['Line'] = "14";
        $aTerms[15]['Region'] = "0";
        $aTerms[15]['Activ'] = "1";

        return $aTerms;
    } // GetGeneralTermsArray()


//---------------------------------------------------------------------------
//- Name		:	GetGeneralTermName										-
//- Descript	:	Term Name aus Array ermitteln							-
//- Args		:	(array)	 $aTerms		- Terms Array					-
//-					(int)	 $nTermId		- Term ID						-
//- Ret-Values	:	(string) $sTermName		- Term Name						--
//- created		:	 7.10.2013 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function GetGeneralTermName($aTerms, $nTermId)
    {
        $sTermName = null;
        foreach ($aTerms AS $nKey => $aTermsEntry) {
            if ($nTermId == $aTermsEntry['KatId']) {
                $sTermName = $aTermsEntry['Name'];
            }
        } // foreach

        return $sTermName;
    } // GetGeneralTermName()


//---------------------------------------------------------------------------
//- Name		:	GetGeneralTermName										-
//- Descript	:	Term Name aus Array ermitteln							-
//- Args		:	(array)	 $aTerms		- Terms Array					-
//-					(int)	 $nTermId		- Term ID						-
//- Ret-Values	:	(string) $sTermName		- Term Name						--
//- created		:	 7.10.2013 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function IsTermWithRegion($aTerms, $nTermId)
    {
        $bRet = false;

        foreach ($aTerms AS $nKey => $aTermsEntry) {
            if ($nTermId == $aTermsEntry['KatId']) {
                if ($aTermsEntry['Region'] > 0) {
                    $bRet = true;
                }
            }
        } // foreach

        return $bRet;
    } // GetGeneralTermName()


//---------------------------------------------------------------------------
//- Name		:	GetGeneralTermData										-
//- Descript	:	Uploaded Term Files aus DB lesen						-
//- Args		:	(int)	 $nTermId		- Term ID						-
//-					(int)	 $nDsnr			- Datensatz ID					-
//- Ret-Values	:	(array)	 $aDbData		- Array mit DB Daten			-
//- created		:	24.06.2013 - B. Fischer									-
//- changes		:	 7.10.2013 - B. Fischer									-
//-						- RegionID aus DB lesen								-
//---------------------------------------------------------------------------

    function GetGeneralTermData($nTermId, $nDsnr)
    {
        $sAddWhere = $nDsnr > 0 ? " AND gt.ID = ".$nDsnr : "";

        $sSql = "	SELECT 		gt.ID											AS	ID 
							, gt.LfdNr										AS	LfdNr 
							, gt.UplFileName								AS	UplFileName
							, gt.PathName									AS	PathName
							, gt.RegionID									AS	RegionID
							, DATE_FORMAT(gt.Uploaded, '%d.%m.%Y')			AS	Uploaded	
							, DATE_FORMAT(gt.ValidFrom, '%d.%m.%Y')			AS	ValidFrom	
							, DATE_FORMAT(gt.Approved, '%d.%m.%Y')			AS	Approved	
							, DATE_FORMAT(gt.Approved, '%d.%m.%Y')			AS	ApprovedAt	
							, DATE_FORMAT(gt.ActiveFrom, '%d.%m.%Y')		AS	ActiveFrom	
							, DATE_FORMAT(gt.ActiveFrom, '%Y%m%d')			AS	ActiveFromSort
							, gt.Comment									AS	Comment
							, lu.UserName									AS	UploadedBy 
							, lu2.UserName									AS	ApprovedBy

				FROM 		GeneralTerms									AS	gt
				LEFT JOIN 	lov_clients										AS	lc	ON lc.ID = gt.ClientID
				LEFT JOIN 	lov_user										AS	lu	ON lu.User_ID = gt.UploadedBy
				LEFT JOIN 	lov_user										AS	lu2 ON lu2.User_ID = gt.ApprovedBy
				WHERE 		Category = ".$nTermId." 
							".$sAddWhere."
				ORDER BY	ActiveFromSort, LfdNr
			;";
        //ProtocN("ManageGeneralTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDbData = $db->GetDBAssoc($sSql);
        unset($db);

        return $aDbData;
    } // GetGeneralTermData()


//---------------------------------------------------------------------------
//- Name		:	SaveManageGeneralTerms									-
//- Descript	:	Im HTML Formular erfasste Daten in DB Speichern			-
//- Args		:	(array)	 $aPostData		- Daten aus Formular (POST)		-
//-					(int)	 $nDsnr			- Datensatznummer				-
//-					(int)	 $nTermId		- General Term ID				-
//-					(int)	 $nUID			- User ID						-
//-					(string) $sLogTable		- fuer Stammdatenprotokoll		-
//- Ret-Values	:	(string) $sMsg			- Fehlertext					-
//- created		:	24.06.2013 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function SaveManageGeneralTerms($aPostData, $nDsnr, $nTermId, $nUID, $sLogTable)
    {
        global $bSqlExecAUS;
        $sMsg = "";

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            DebugArray($aPostData);                                        // Debugausgabe des Arrays
        }

        isset($aPostData['Approved']) && $aPostData['Approved'] != "" ? $nApproved = 1 : $nApproved = 0;
        $sComment = SecureInput($aPostData['Comment']);
        $sActivFrom = trim(sqlPrepareDate(SecureInput($aPostData['ActiveFrom'])));

        if ($nDsnr > 0) {
            if ($nApproved == 1) {
                $sSql = "	UPDATE GeneralTerms
						SET		Comment		= '".$sComment."',
								Approved 	= CURRENT_TIMESTAMP,
								ApprovedBy	= ".$nUID.",
								ActiveFrom	= ".$sActivFrom."
						WHERE	ID = ".$nDsnr."
					;";
            } else {
                $sSql = "	UPDATE GeneralTerms
						SET		Comment		= '".$sComment."',
								Approved 	= NULL,
								ApprovedBy	= NULL,
								ActiveFrom	= NULL
						WHERE	ID = ".$nDsnr."
					;";
            }
            //ProtocN("ManageGeneralTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false) {
                $db = new db();
                $aDbResult = $db->execute($sSql);
                unset($db);

                if ($aDbResult == false) {
                    ProtocN(
                        "ManageGeneralTerms: Problems occurred when saving",
                        $sSql,
                        false,
                        __FUNCTION__,
                        __LINE__,
                        "Err.log"
                    );
                    $sMsg .= "SaveManageGeneralTerms: Problems occurred when saving <br>";
                }
            } else {
                ProtocN("ManageGeneralTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            }
        }

        return $sMsg;
    } // SaveManageGeneralTerms()


//---------------------------------------------------------------------------
//- Name		:	SelectTerm												-
//- Descript	:	Term Kategorie selektieren (DropDown)					-
//- Args		:	(string) $sOriginalFile		- Diese PHP File			-
//-					(int)	 $nMenuID			- Menu ID					-
//-					(array)	 $aTerms			- Array mit Terms Kategorien-
//-					(int)	 $nTermId			- Term ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	24.06.2013 - B. Fischer									-
//- changes		:	22.07.2013 - B. Fischer									-
//-						- neues Arrayelement  "Activ" auswerten				-
//---------------------------------------------------------------------------

    function SelectTerm($sOriginalFile, $nMenuID, $aTerms, $nTermId)
    {
        HtmlTrOpen();                                                    // TR Tag Oeffnen
        echo "<TD class='ohne_rahmen text_norm'>\n";
        echo "Select Term type: \n";                                    // Label
        echo "<SELECT name='GenTerm' id='GenTerm' onChange=\"self.location='".$sOriginalFile."?B=".$nMenuID."&GTM=' + this.options[this.selectedIndex].value; return true;\">\n";

        foreach ($aTerms AS $nKey => $aTermsEntry) {
            if ($aTermsEntry['Activ'] == 1) {
                $nTermId == $aTermsEntry['KatId'] ? $sSelect = "selected" : $sSelect = "";
                echo "<OPTION value=".$aTermsEntry['ID']." ".$sSelect."> ".$aTermsEntry['Name']." </OPTION>\n";
            }
        } // foreach

        echo "</SELECT>\n";
        echo "</TD>\n";
        HtmlTrClose();                                                    // TR Tag Oeffnen
    } // SelectTerm()


?>