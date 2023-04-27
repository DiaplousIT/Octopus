<?php

//---------------------------------------------------------------------------
//- Name	: 	lov_countries.php											-
//- Descript:	Aufbau der HTML Page Countries Erfassung					-
//- created	:	 7.01.2013 - B. Fischer										-
//- change	:	28.02.2013 - B. Fischer										-
//-					- SaveMe()		geaendert								-
//-				 1.03.2013 - B. Fischer										-
//-					- SelectFilter()			zugefuegt					-
//-					- JS:funFilter()			zugefuegt					-
//-					- $nFilter					zugefuegt					-
//-				 7.03.2013 - B. Fischer										-
//-					- DisplayRows()				geaendert					-
//-				 8.10.2013 - B. Fischer										-
//-					- BUGFIX. Filter wurde bei POST nicht ausgewertet.		-
//-				28.11.2013 - B. Fischer										-
//-					- OwnFlagstateRegulations in Tabelle zugefuegt			-
//-					- DisplayRows()				geaendert					-
//-					- SaveMe()					geaendert					-
//-				25.08.2014 - B. Fischer										-
//-					- JS:UploadFsDetail()		zugefuegt					-
//-					- JS:ViewDetails()			zugefuegt					-
//-					- Flagstate Details in Tabelle zugefuegt				-
//-					- DisplayRows()				geaendert					-
//-				24.09.2014 - B. Fischer										-
//-					- FlagstatePCASP in Tabelle zugefuegt					-
//-					- SaveMe()					geaendert					-
//-					- DisplayRows()				geaendert					-
//-																			-
//- 			 8.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-																			-
//-	CAVE	:	DERZEIT NOCH OHNE MOEGLICHKEIT DES HINZUFUEGENS 			-
//-				(da muesste ein Upload einer Flagge moeglich sein)			-
//-				UND OHNE LOESCHEN											-
//-				UND KEIN AENDERN DES LAENDERNAMENS							-
//---------------------------------------------------------------------------

    define('XBTOOLTIP', true);                                            // XBT - Cross-Browser Tooltip aktivieren

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    DisplayRows();
    SaveMe();
    DeleteMe();		--- UNUSED!
    SelectFilter();
    */

    require_once('lib/constant.php');                                // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                    // Lib Funktionen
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
    $sName = "countries";                                        // Name HTML Funktion
    $sHelpFile = "countries";                                        // Hilfedatei
    $sOriginalFile = basename(__FILE__);                                // Original Filename

    $sMode = $_GET["mode"];                                    // Modus uebernehmen
    $nDsnr = $_GET["key"];                                        // Datensatznummer
    $sLogTable = "countries";                                        // Logfile Tabelle
    $sTitle = "Countries";                                        // Tabellentitel
    $bReadOnly = true;                                                // Default nur Tabelle anzeigen
    $bExport = false;                                            // Export
    $nSeite = 0;                                                // Seitenzahl
    $nMaxRows = 20;                                                // Max Anzahl Zeile pro Seite
    $nAnzahl = 0;                                                // Anzahl Datensaetze aus DB
    $nReceiveID = 0;

    $aColumnheader = [
        "Country",
        "active",
        "Flag",
        "Own flagstate<br>regulations",
        "Flagstate<BR>PCASP",
        "Flagstate<BR>Details",
    ];    // Spalten
    $aDbFields = [
        "country",
        "active",
        "flag",
        "OwnFlagstateRegulations",
        "FlagstatePCASP",
        "FlDetails",
    ];            // DB Felder
    $aColumsize = ["30%", "10%", "10%", "10%", "10%", "10%"];                    // Spaltenbreite
    $sDbOrder = "ORDER BY ";


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['filter']) && $_GET['filter'] != "" ? $nFilter = $_GET['filter'] : $nFilter = 1;
    isset($_POST['filter']) && $_POST['filter'] != "" ? $nFilter = SecureInput($_POST['filter']) : "";

    isset($_GET['orderby']) && $_GET['orderby'] != "" ? $sDbOrder .= $_GET['orderby'] : $sDbOrder .= "country";    // per default nach der festgelegten Reihenfolge sortieren

    if (isset($_GET['Seite']) && $_GET['Seite'] != "") {
        $nSeite = $_GET['Seite'];
    } else {
        isset($_POST['Seite']) && $_POST['Seite'] != "" ? $nSeite = SecureInput($_POST['Seite']) : $nSeite = 0;

        if ($sMode == "next") {
            $nSeite++;
        }

        if ($sMode == "previous") {
            $nSeite--;
        }
    }


    switch ($sMode)                                                        // Mode auswerten
    {
        case 'edit':
        case 'insert':
            $bReadOnly = false;                                            // Felder freigeben
            break;

        case 'save':
            $nReceiveID = SaveMe($_POST, $nDsnr, $aDbFields, $sLogTable);    // Aenderungen speichern
            $nDsnr = 0;
            break;

        case 'delete':
            $sMsg = DeleteMe($nDsnr, $nUID);
            $nDsnr = 0;
            break;

        default:
            $nDsnr = 0;
            break;
    } // switch $sMode


//---
//- JavaScript
//---
    $sJs = "

			function SubmitMe(mode, key) 
			{
				document.data.action='".$sOriginalFile."?B=".$nMenuID."&m=".$_GET['m']."&key='+key+'&mode='+mode;
				document.data.submit();
			} // SubmitMe


			function funFilter(obj)
			{
				var idx=obj.selectedIndex;
				var selected=obj.options[idx].value;
				var o = document.getElementById('reading');

				if (o) 
				{
					o.innerHTML = 'reading data ...';
				}

				self.location='$sOriginalFile?B=$nMenuID&filter=' + selected; 
			} // funFilter()


			function funUnload_Me(wert) 
			{
				document.cc.action='Menu.php';
				document.cc.submit();
			} // funUnload_Me()


			function perform(mode, key)	
			{
				switch (mode) 
				{
					case 'delete':
						if (!confirm('Do you really want to delete this country?')) 
						{
							return false;
						}
						break;
				} // switch

				return SubmitMe(mode, key);
			} // perform()


			function UploadFsDetail(nMenuID, nId)
			{
				//alert('upload Details nId=('+nId+')');
				return window.open('SimpleUpload.php?B='+nMenuID+'&lst=".$sOriginalFile."&filekat=FSREG&key='+nId+'', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=300');
			} // UploadFsDetail()


			function ViewDetails(nId, sLang, sFilename)
			{
				//alert('nId=('+nId+'), sLang=('+sLang+'), sFilename=('+sFilename+')');
				sFile = '/MRQ/uploads/FsReg/'+sFilename;
				window.open(sFile, 'Name', 'dependent=no, resizable=no, scrollbars=yes');
			} // ViewDetails()


		";


//---
//- DB Vars
//---
//protoc("nFilter", $nFilter);

    if ($nFilter == 1) {
        $sWhere = " WHERE	active = 1 ";
    } elseif ($nFilter == 2) {
        $sWhere = " WHERE active = 0 ";
    } elseif ($nDsnr > 0) {
        $sWhere = " WHERE ID = ".$nDsnr."";
    }

    $sSql = "	SELECT 	* 
			FROM 	lov_countries
			".$sWhere." 
		";

    $sSql .= $sDbOrder.";";
//ProtocN("lov_countries: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

    $db = new db();
    $aDbData = $db->GetDBAssoc($sSql);
    unset($db);
    $nAnzahl = sizeof($aDbData);                                        // Anzahl Eintraege im Array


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
        '',
        $nDsnr,
        $_GET['m'],
        $nReceiveID
    );    // HTML Body mit Buttons erzeugen (lib)
    SelectFilter($nMenuID, $nFilter, $sOriginalFile, 'Country');
    HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, '', 3, '', '', $bReadOnly, $bReadOnly, $bExport, $aColumsize);


//---
//- Eigener Daten-/Tabellenbereich
//---
    DisplayRows(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $aDbData,
        $aDbFields,
        $aColumnheader,
        $bReadOnly,
        $nDsnr,
        $position,
        $nSeite,
        $nAnzahl,
        $nMaxRows,
        $nReceiveID
    );


//---
//- HTML End Bereich erzeugen
//---
    HtmlTabHeaderFoot();
    HtmlBodyFoot($sName);                                                // Body Ende
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	DisplayRows												-
//- Descript	:	HTML Tabelle fuer Countries Verwaltung erzeugen			-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(array)	 $aOrigDbData	- Assoziat. Array aus DB Daten	-
//-					(array)  $aDbFields		- DB Feldnamen (tab.namen)		-
//-					(array)  $aColumnheader - Tabellenbezeichnungen			-
//-					(bool)	 $bReadOnly		- Datenfelder nur lesen / edit	-
//-					(int)	 $nDsnr			- Datensatznummer fuer Edit		-
//-					(string) $sPosition		- Position fuer Rechte			-
//-					(int)	 $nSeite		- Seitenzahl (blaettern)		-
//-					(int)	 $nAnzahl		- Ges Anzahl Datensaetze		-
//-					(int)	 $nMaxRows		- Max Anzahl Zeilen anzeigen	-
//-					(int)	 $nReceiveID	- DS ID							-
//- Ret-Values	:	keine (void)											-
//- created		:	 7.01.2013 - A. Bruckardt								-
//- change		:	 7.03.2013 - B. Fischer									-
//-						- Flag Vergr.effekt (onmouseover) deaktiviert		-
//-					28.11.2013 - B. Fischer									-
//-						- case OwnFlagstateRegulations zugefuegt			-
//-					25.08.2014 - B. Fischer									-
//-						- case FlDetails zugefuegt							-
//-					24.09.2014 - B. Fischer									-
//-						- case FlagstatePCASP zugefuegt						-
//---------------------------------------------------------------------------

    function DisplayRows(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $aOrigDbData,
        $aDbFields,
        $aColumnheader,
        $bReadOnly,
        $nDsnr,
        $sPosition,
        $nSeite,
        $nAnzahl,
        $nMaxRows,
        $nReceiveID
    ) {
        $sOriginalFile = basename(__FILE__);
        $nZeile = 0;
        $nOffset = 0;

        strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "GUEST" ? $bGast = true : $bGast = false;

        $aDbData = $aOrigDbData;
        //DebugArray($aDbData, "lov_countries - DisplayRows - aDbData");

        foreach ($aDbData as $nDbKey => $aDbEntry) {
            echo "	<TR>\n";
            $nId = $aDbEntry['ID'];    // Bnr ID

            foreach ($aDbFields as $nKey => $sFn) {
                $sType = "text";                                    // default Textfeld
                $sText = "";                                        // Ausgabetext
                $sStyle2 = "";                                        // Style
                $sOption = "";                                        // Option
                $sChk = '';
                $nShowArt = $bReadOnly ? 0 : 1;                        // 0 = nur Anzeige, 1 = Inputfield

                if ($nZeile % 2 == 0) {
                    $sStyleFirst = "background-color:#FFFFFF;color:#000000; ";
                } else {
                    $sStyleFirst = "background-color:Gainsboro;";
                }

                $sText = $aDbEntry[$sFn];

                switch ($sFn)                                            // Auswerten den Feldnamens
                {
                    case "active":                                        // Das active-Feld ist derzeit das einzige, das geaendert werden kann!
                        $sChk = $sText == 1 ? 'checked' : '';
                        $sStyle2 = "width:30px;text-align:center;padding-right:5pt";
                        break;

                    case "flag":
                        $nShowArt = 0;
                        $sStyle2 = "text-align:center;";
                        break;

                    case "FlDetails":
                        $nShowArt = 0;
                        $sStyle2 = "text-align:center;";
                        $sText = "";

                        if ($aDbEntry['OwnFlagstateRegulations'] == 1) {
                            if (trim($aDbEntry['FsFile_DE']) != "") {
                                $sText .= "<img src='images/flags/tiny/Germany.png' 		width='20' onclick=\"javascript:ViewDetails('".$nId."', 'DE', '".$aDbEntry['FsFile_DE']."');\">";
                            }

                            if (trim($aDbEntry['FsFile_EN']) != "") {
                                $sText != "" ? $sText .= "&nbsp &nbsp" : "";
                                $sText .= "<img src='images/flags/tiny/United_Kingdom.png'	width='20' onclick=\"javascript:ViewDetails('".$nId."', 'EN', '".$aDbEntry['FsFile_EN']."');\">";
                            }

                            $sText != "" ? $sText .= "\n" : "";
                        }
                        break;

                    case "OwnFlagstateRegulations":
                    case "FlagstatePCASP":
                        $sChk = $sText == 1 ? 'checked' : '';
                        $sStyle2 = "width:30px;text-align:center;padding-right:5pt";
                        break;

                    default:
                        $nShowArt = 0;
                        $sStyle2 = "width:300px;white-space:nowrap;";
                        break;
                } // switch

                $sStyle = "style='".$sStyleFirst.$sStyle2."'";

                if ($nShowArt == 0 || $nDsnr != $nId) {
                    switch ($sFn) {
                        case "active":
                            $sText = $sText == "1" ? "<img src='images/ok.jpg' border=0>" : "<img src='images/nok.jpg' border=0>";
                            echo "<TD ".$sStyle.">$sText</TD>\n";
                            break;

                        case "flag":
                            $sImg = "<img src='images/flags/medium/".$sText."' title='".$sText."' alt='".$sText."' border=0>";
                            $sImg = htmlentities($sImg, ENT_QUOTES);
                            //$sOnMouseOver = "onmouseover=\"XBT(this, {text: '$sImg', className: 'xbtooltip'})\"";
                            $sOnMouseOver = "";
                            $sText = htmlentities((string)$sText, ENT_QUOTES);
                            echo "<TD ".$sStyle."><img src='images/flags/tiny/".$sText."' title='".$sText."' alt='".$sText."' $sOnMouseOver border='0'></TD>\n";
                            break;

                        case "OwnFlagstateRegulations":
                        case "FlagstatePCASP":
                            $sText = $sText == "1" ? "<img src='images/ok.jpg' border=0>" : "<img src='images/nok.jpg' border=0>";
                            echo "<TD ".$sStyle.">$sText</TD>\n";
                            break;

                        default:
                            echo "<TD ".$sStyle.">$sText</TD>\n";
                            break;
                    } // switch
                } else {
                    switch ($sFn) {
                        case 'active':
                            $sChk = $sText == "1" ? ' checked' : '';
                            echo "<TD align=center><INPUT type=checkbox name='".$sFn."' id='".$sFn."' value='".$sText."' ".$sChk."></TD>\n";
                            break;

                        case "FlDetails":
                            break;

                        case "OwnFlagstateRegulations":
                        case "FlagstatePCASP":
                            $sChk = $sText == "1" ? ' checked' : '';
                            echo "<TD align=center><INPUT type=checkbox name='".$sFn."' id='".$sFn."' value='".$sText."' ".$sChk."></TD>\n";
                            break;

                        default:
                            echo "<TD><input type='text' ".$sStyle." name='".$sFn."' value='".$sText."' ".$sOption."></TD>\n";
                            break;
                    } // switch
                }
            } // foreach

            $sStyle = "style='".$sStyleFirst."'";


            if ($bReadOnly == true) {
                if ($aBerechtigung[$nBerID]['RW'] == 1 && $nDsnr == 0) {
                    echo "<TD class='width_button_bordero' $sStyle>\n";
                    echo "<input class='button_border' ".$sStyle." type='button' value='edit' name='edit' onclick=\"javascript:perform('edit', '".$nId."');\">\n";
                    echo "</TD>\n";
// delete
// zZt kein delete
                    echo "<TD class='width_button_bordero' ".$sStyle.">&nbsp;</TD>\n";
                } else {
                    HtmlLeerTd(3, "", $sStyleFirst);
                }                    // leere Tabs
            } else {
                if ($nDsnr == $nId) {
                    echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                    echo "<input class='button_border' ".$sStyle." type='button' value='upload' name='upload' onclick=\"javascript:UploadFsDetail('".$nMenuID."', '".$nId."');\">\n";
                    echo "</TD>\n";
                    echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                    echo "<input class='button_border' ".$sStyle." type='button' value='save' name='save' onclick=\"javascript:perform('save','".$nId."');\">\n";
                    echo "</TD>\n";
                    echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                    echo "<input class='button_border' ".$sStyle." type='button' value='cancel' name='cancel' onclick=\"javascript:perform('cancel','".$nId."');\">\n";
                    echo "</TD>\n";
                } else {
                    HtmlLeerTd(3, "", $sStyleFirst);
                }                    // leere Tabs
            }
            echo "	</TR>\n";
            $nZeile++;
        } // foreach

        echo "<input type='hidden' name='Seite' id='Seite' value=".$nSeite.">";
        echo "<input type='hidden' name='receiveid' id='receiveid' value=".$nReceiveID.">";
    } // DisplayRows()


//---------------------------------------------------------------------------
//- Name		:	SaveMe													-
//- Descript	:	Im HTML Formular erfasste Daten in DB Speichern			-
//- Args		:	(array)	 $aPostData		- Daten aus Formular (POST)		-
//-					(int)	 $nDsnr			- Datensatznummer				-
//-					(array)  $aDbFields		- DB Feldnamen (tab.namen)		-
//-					(string) $sLogTable		- fuer Stammdatenprotokoll		-
//- Ret-Values	:	(bool) true = ok, false = Datenbankfehler				-
//- created		:	 7.01.2013 - A. Bruckardt								-
//- changes		:	28.02.2013 - B. Fischer									-
//-						- Beim Aendern des Aktiv Kennzeichens, wird kein	-
//-							Country Name uebergeben, deshalb Abfrage auf	-
//-							leeres Country mit Return auskommentiert.		-
//-					28.11.2013 - B. Fischer									-
//-						- $nOwnFlagstateRegulations zugefuegt				-
//-					24.09.2014 - B. Fischer									-
//-						- $nFlagstatePCASP zugefuegt						-
//-																			-
//-	DERZEIT KANN LEDIGLICH DAS ACTIVE-KENNZEICHEN GEAENDERT WERDEN!!			-
//---------------------------------------------------------------------------

    function SaveMe($aPostData, $nDsnr, $aDbFields, $sLogTable)
    {
        $sType = null;
        $nReceiveId = null;
        global $bSqlExecAUS;

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            DebugArray($aPostData, "aPostData");                        // Debugausgabe des Arrays
        }

        $sCountry = trim(SecureInput($aPostData['country']));
        $nActive = isset($aPostData['active']) ? 1 : 0;
        $nOwnFlagstateRegulations = isset($aPostData['OwnFlagstateRegulations']) ? 1 : 0;
        $nFlagstatePCASP = isset($aPostData['FlagstatePCASP']) ? 1 : 0;

        if ($nDsnr <= 0)                                                // INSERT ist derzeit via GUI nicht moeglich!
        {
            $sSql = "INSERT INTO lov_countries 
							(	
								country
								, active
								, OwnFlagstateRegulations
								, FlagstatePCASP 
							) 
					VALUES 	(	
								'".$sCountry."'
								, ".$nActive."
								, ".$nOwnFlagstateRegulations."
								, ".$nFlagstatePCASP."
							)
				;";

            //ProtocN("lov_countries: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false) {
                $db = new db();
                $aDbResult = $db->execute($sSql);
                $nReceiveId = $db->insert_id();
                unset($db);

                if ($aDbResult == false) {
                    return 0;
                }
            }

            WriteStProt("Table: ".$sLogTable." ".$sType." created");

            return $nReceiveId;
        } else {
            $sSql = "UPDATE 	lov_countries  
					SET 	active						= ".$nActive."
							, OwnFlagstateRegulations	= ".$nOwnFlagstateRegulations."
							, FlagstatePCASP			= ".$nFlagstatePCASP."
					WHERE 	ID = ".$nDsnr.";";

            //ProtocN("lov_countries: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            if ($bSqlExecAUS == false) {
                $db = new db();
                $aDbResult = $db->execute($sSql);
                unset($db);

                if ($aDbResult == false) {
                    return 0;
                }
            }

            WriteStProt("Table: ".$sLogTable." ".$sType." changed");

            return 0;
        }
    } // SaveMe()


//---------------------------------------------------------------------------
//- Name		:	DeleteMe												-
//- Descript	:	Datensatz loeschen										-
//- Args		:	(int)	 $nDsnr		- Datensatznummer					-
//- Ret-Values	:	(string) $sRetValue	- Fehlertext oder leer wenn ok		-
//- created		:	  7.01.2013 - A. Bruckardt								-
//- changes		:															-
//-																			-
//- DERZEIT IST EIN LOESCHEN PER GUI NICHT MOEGLICH!						-
//- ES GIBT AUCH KEIN Feld deleted usw. !!									-
//---------------------------------------------------------------------------

    function DeleteMe($nDsnr, $nUID)
    {
        global $bSqlExecAUS;

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");
        }

        $sRetValue = "";

        $sSql = "UPDATE lov_countries SET deleted = CURRENT_TIMESTAMP, deletedBy = ".$nUID." WHERE ID = ".$nDsnr."";
        //ProtocN("lov_countries: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);

            if ($aDbResult == false) {
                return "Error deleting region!";
            }
        }

        WriteStProt("Table: countries ID: ".$nDsnr." deleted");

        return $sRetValue;
    } // DeleteMe()


//---------------------------------------------------------------------------
//- Name		:	SelectFilter											-
//- Descript	:	Selektionsfilter										-
//- Args		:	(int)	 $nMenuID		- Menu ID						-
//-					(int)	 $nFilterID		- Filter						-
//-					(string) $sOriginalFile	- Dieses php File				-
//-					(string) $sWhat			- Filterlabel					-
//- Ret-Values	:	keine (void)											-
//- created		:	  7.01.2013 - A. Bruckardt								-
//- changes		:															-
//---------------------------------------------------------------------------

    function SelectFilter($nMenuID, $nFilterID, $sOriginalFile, $sWhat)
    {
        HTMLSpaceline("ohne_rahmen", 1, 1, 15);                                    // Leerzeile ausgeben (Abstand)

        $aData = ['all', 'active', 'non active'];

        echo "<TR><TD class='norm_text ohne_rahmen'> Select ".$sWhat.":\n";
        echo "<SELECT class='width_100px' name='filter' id='filter' onchange='funFilter(this);'>\n";

        foreach ($aData AS $nKey => $sText) {
            $sSelect = $nFilterID == $nKey ? 'selected' : '';
            echo "<OPTION value='".$nKey."' ".$sSelect."> ".$sText."</OPTION>\n";
        } // foreach

        echo "</select>\n";
        echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
        echo "</TD>\n";
        echo "</TR>\n";
    } // SelectFilter()


?>