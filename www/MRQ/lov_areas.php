<?php

//---------------------------------------------------------------------------
//- Name	: 	lov_areas.php												-
//- Descript:	Aufbau der HTML Page Regions (Areas) Erfassung				-
//- created	:	 6.04.2011 - A. Bruckardt									-
//- change	:	16.12.2012 - B. Fischer										-
//-					- ID aus Tabelle entfernt								-
//-																			-
//- 			 5.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    DisplayRows();
    SaveMe();
    DeleteMe();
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
    $sName = "areas";                                            // Name HTML Funktion
    $sHelpFile = "areas";                                            // Hilfedatei
    $sOriginalFile = basename(__FILE__);                                // Original Filename

    $sMode = $_GET["mode"];                                    // Modus uebernehmen
    $nDsnr = $_GET["key"];                                        // Datensatznummer
    $sLogTable = "areas";                                            // Logfile Tabelle
    $sTitle = "Regions of the World";                            // Tabellentitel
    $aColumnheader = ['Sort', 'Region'];                            // Table Header
    $aDbFields = ['sort', 'Name'];                            // Table (DB) Fields
    $sDbOrder = "ORDER BY ";                                        // Sortreihenfolge
    $bReadOnly = true;                                                // Default nur Tabelle anzeigen
    $nSeite = 0;                                                // Seitenzahl
    $nMaxRows = 20;                                                // Max Anzahl Zeile pro Seite
    $nAnzahl = 0;                                                // Anzahl Datensaetze aus DB
    $nReceiveID = 0;

//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }

//---
//- HTML Ueberparameter auswerten
//---
// per default nach der festgelegten Reihenfolge sortieren
    isset($_GET['orderby']) && $_GET['orderby'] != "" ? $sDbOrder .= $_GET['orderby'] : $sDbOrder .= "sort, name";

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

    switch ($sMode) {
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


			function SubmitAreas(mode, key) 
			{
				document.data.action='".$sOriginalFile."?B=".$nMenuID."&m=".$_GET['m']."&key='+key+'&mode='+mode;
				document.data.submit();
			} // SubmitAreas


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
						if (!confirm('Do you really want to delete this region?')) 
						{
							return false;
						}
						break;
				} // switch

			return SubmitAreas(mode, key);
			} // perform()

";


//---
//- DB Vars
//---
    $sSql = " SELECT * FROM lov_areas WHERE deleted IS NULL ".$sDbOrder." ;";
//ProtocN("lov_areas: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    $db = new db();
    $aDbData = $db->GetDBAssoc($sSql);
    unset($db);
    $nAnzahl = sizeof($aDbData);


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
    HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, '', 2, '', '', $bReadOnly, $bReadOnly);


    if ($sMode == "insert")                                                // Neuen Satz einfuegen
    {
        $sStyle = '';
        echo "<TD> <input style='width:30px;text-align:right;' type='text' name='sort'	id='sort'   	 	value=''>				 </TD>\n";
        echo "<TD> <input style='width:300px;' type='text' name='Name'	id='Name'   	 	value=''>				 </TD>\n";
        echo "<TD class='width_button_bordero' ".$sStyle.">\n";
        echo "<input class='button_border' ".$sStyle." type='button' value='save' name='save' onclick=\"javascript:perform('save','".$nId."');\">\n";
        echo "</TD>\n";
        echo "<TD class='width_button_bordero' ".$sStyle.">\n";
        echo "<input class='button_border' ".$sStyle." type='button' value='cancel' name='cancel' onclick=\"javascript:perform('cancel','".$nId."');\">\n";
        echo "</TD>\n";
        $nDsnr = -1;                                                    // Kennzeichen fuer DisplayRows dass es sich um ein INSERT handelt
    }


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
//- Descript	:	HTML Tabelle fuer Araeas Verwaltung erzeugen			-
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
//-					(int)	 $nReceiveID	- Agent ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	 6.4.2011 - B. Fischer									-
//- change		:	23.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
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

        foreach ($aDbData as $nDbKey => $aDbEntry) {
            echo "	<TR>\n";

            foreach ($aDbFields AS $nKey => $sFn) {
                $nId = $aDbEntry['ID'];                            // Bnr ID
                $sType = "text";                                    // default Textfeld
                $sText = "";                                        // Ausgabetext
                $sStyle2 = "";                                        // Style
                $sOption = "";                                        // Option
                $nShowArt = $bReadOnly ? 0 : 1;                        // 0 = nur Anzeige, 1 = Inputfield

                if ($nZeile % 2 == 0) {
                    $sStyleFirst = "'";
                } else {
                    $sStyleFirst = "'background-color:Gainsboro;";
                }

                $sText = $aDbEntry[$sFn];

                $sStyle2 = match($sFn){
                'sort' => "width:30px;text-align:right;",
       default => "width:300px;white-space:nowrap;",
   }; // switch

			$sStyle = "style=".$sStyleFirst.$sStyle2."'";

			if ($nShowArt == 0) {
                echo "<TD ".$sStyle.">".$sText."</TD>\n";
            } else {
                if ($nDsnr == $nId) {
                    echo "<TD><input type=text ".$sStyle." name='".$sFn."' value='".$sText."' ".$sOption."></TD>\n";
                } else {
                    echo "<TD ".$sStyle.">".$sText."</TD>\n";
                }
            }
		} // foreach

            $sStyle = "style=".$sStyleFirst."'";
            if ($bReadOnly == true) {
                if ($aBerechtigung[$nBerID]['RW'] == 1 && $nDsnr == 0) {
                    echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                    echo "<input class='button_border' ".$sStyle." type='button' value='edit' name='edit' onclick=\"javascript:perform('edit','".$nId."');\">\n";
                    echo "</TD>\n";
                    echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                    echo "<input class='button_border' ".$sStyle." type='button' value='delete' name='delete' onclick=\"javascript:perform('delete','".$nId."');\">\n";
                    echo "</TD>\n";
                } else {
                    echo "<TD class='width_button_bordero' colspan='2' ".$sStyle.">&nbsp;</TD>\n";
                }
            } else {
                if ($nDsnr == $nId) {
                    echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                    echo "<input class='button_border' ".$sStyle." type='button' value='save' name='save' onclick=\"javascript:perform('save','".$nId."');\">\n";
                    echo "</TD>\n";
                    echo "<TD class='width_button_bordero' ".$sStyle.">\n";
                    echo "<input class='button_border' ".$sStyle." type='button' value='cancel' name='cancel' onclick=\"javascript:perform('cancel','".$nId."');\">\n";
                    echo "</TD>\n";
                } else {
                    echo "<TD class='width_button_bordero' colspan='2' ".$sStyle.">&nbsp;</TD>\n";
                }
            }
            echo "</TR>\n";
            $nZeile++;
        } // foreach

        echo "<input type='hidden' name='Seite' id='Seite' value='".$nSeite."'>\n";
        echo "<input type='hidden' name='receiveid' id='receiveid' value='".$nReceiveID."'>\n";
    } // DisplayRows()


//---------------------------------------------------------------------------
//- Name		:	SaveMe													-
//- Descript	:	Im HTML Formular erfasste Daten in DB Speichern			-
//- Args		:	(array)	 $aPostData		- Daten aus Formular (POST)		-
//-					(int)	 $nDsnr			- Datensatznummer				-
//-					(array)  $aDbFields		- DB Feldnamen (tab.namen)		-
//-					(string) $sLogTable		- fuer Stammdatenprotokoll		-
//- Ret-Values	:	(bool) true = ok, false = Datenbankfehler				-
//- created		:	 6.04.2011 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function SaveMe($aPostData, $nDsnr, $aDbFields, $sLogTable)
    {
        $sType = null;
        $nReceiveId = null;
        global $bSqlExecAUS;
        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
        }

        //DebugArray($aPostData);										// Debugausgabe des Arrays

        $sName = trim(SecureInput($aPostData['Name']));
        $nSort = sqlPrepareNumber(SecureInput($aPostData['sort']));

        if ($sName == '')                                                // leere Daten werden nicht gespeichert
        {
            return 0;
        }
        if ($nDsnr <= 0) {
            $sSql = "INSERT INTO lov_areas 
							(	
								Name
								,sort 
							) 
					VALUES 	(	
								'".$sName."'
								,".$nSort."
							);";
            //ProtocN("lov_areas: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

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

            $sSql = "UPDATE 	lov_areas  
					SET 	Name 	= '".$sName."'
							,sort	= ".$nSort."
					WHERE 	ID = ".$nDsnr.";";
            //ProtocN("lov_areas: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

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
//- Descript	:	Eintrag loeschen										-
//- Args		:	(int)	 $nDsnr		- Datensatznummer					-
//- Ret-Values	:	(string) $sRetValue	- Fehlertext oder leer wenn ok		-
//- created		:	A.Bruckardt												-
//- changes		:															-
//---------------------------------------------------------------------------

    function DeleteMe($nDsnr, $nUID)
    {
        global $bSqlExecAUS;
        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT AUS DB GELOESCHT </h1><br>\n");
        }

        $sRetValue = "";

        $sSql = "UPDATE lov_areas SET deleted = CURRENT_TIMESTAMP, deletedBy = ".$nUID." WHERE ID = ".$nDsnr.";";
        //ProtocN("lov_areas: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);

            if ($aDbResult == false) {
                return "Error deleting region!";
            }
        }

        WriteStProt("Table: lov_areas ID: ".$nDsnr." deleted");

        return $sRetValue;
    } // DeleteMe()

?>