<?php

//---------------------------------------------------------------------------
//- Name		:	writeGrid												-
//- Descript	:	Ausgabe der Html Tabelle 								-
//- Args		:	div														-	
//- Ret-Values	:	keine (void)											-
//- created		:	??														-
//- change		:	17.11.2011 - B. Fischer									-
//-						- Berechtigungsverwaltung eingebunden, hierfuer		-
//-							$aBerechtigung, $nMenuID, $nBerID  zugefuegt	-
//-							und dafuer gast + position Abfragen entfernt	- 
//-					26.01.2012 - B. Fischer									-
//-						- LongSeaVoyage eingebunden							-
//-																			-
//-				13.01.2015 - B. Fischer										-
//-					- Teil Umstellung auf MySql		+ deaktiviert			-
//-						Wenn wieder benoetigt, komplett neu bauen...		-
//---------------------------------------------------------------------------

    function writeGrid(
        $aColumnheader,
        $aFields,
        $resultset,
        $primarykey,
        $AllowEdit = false,
        $AllowDelete = false,
        $AllowSelect = false,
        $savecancel = false,
        $insert = false,
        $KeyToChange,
        $original_file,
        $aBerechtigung,
        $nMenuID,
        $nBerID,
        $nRegionID
    ) //  ---------------------------------------------------------------------------------------- //

    {

        $aData = [];
        if ($aBerechtigung[$nBerID]['RW'] != 1)                    // Keine Schreibberechtigung ?
        {
            $AllowEdit = false;
            $AllowDelete = false;
        }

        echo "<form id='data' name='data' method='post' action=''>\n";
        echo "<input type='hidden' name='startkey' id='startkey' value=".$_GET["key"].">";
        echo "<table class='table' border=0>\n";


//  ---------------------------------------------------------------------------------------- //
//  ----------------------- die spaltenkoepfe ---------------------------  //
//  ---------------------------------------------------------------------------------------- //

        echo "<thead ><tr>\n";
        foreach ($aColumnheader as $k) {
            echo "<th class='tabheader'>".$k."</th>\n";
        }

        // damit oben die linie auch f�r select, edit etc. erscheint...
        if ($AllowSelect == true) {
            echo "<th class='tabheader'>&nbsp;</th>\n";
        }
        if ($AllowDelete == true) {
            echo "<th class='tabheader'>&nbsp;</th>\n";
        }
        if ($AllowEdit == true) {
            echo "<th class='tabheader'>&nbsp;</th>\n";
        }

        if ($insert == true) {
            // save / cancel
            echo "<th class='tabheader'>&nbsp;</th>\n";
            if ($insert == true) {
                echo "<th class='tabheader'>&nbsp;</th>\n";
            }
        }
        echo "</tr></thead>\n";
        //--------------- ENDE spaltenkoepfe --------------//


//--------------- -------------------------------------------------------------//
//--------------------------- Neuen Satz hinzufuegen ------------------------------------ //
//--------------- -------------------------------------------------------------//

        if ($insert == true) {
            $style = "style='width:100px'";
            foreach ($aFields as $fieldname) {
                switch ($fieldname) {
                    case ("region"):
                        echo "<td>";
                        zBuildRegionOrigin(SecureInput($_POST[$fieldname]), false);
                        echo "</td>";
                        break;

                    case "LongSeaVoyage":
                        $text == 1 ? $sChk = "checked" : $sChk = "";
                        echo "<TD align=center> <INPUT type='checkbox' name='lsv' id='lsv' value='".$sText."' ".$sChk."></TD>\n";
                        break;

                    default:
                        echo "<td><input type=text id='".$fieldname."' name='".$fieldname."' ".$style."></td>\n";
                }  // switch
            }

            // die links fuer save und cancel....
            echo "<td style='padding-right:5pt'><a href='javascript:doit(\"saveadd\",\"".$aData[$primarykey]."\");'>save</a></td>";
            echo "<td style='padding-right:5pt'><a href='".$original_file."?B=".$nMenuID."&u=".$nRegionID."&mode=cancel'>cancel</a></td>\n";
        }
//--------------------------- ENDE Neuen Satz hinzufuegen ------------------------------------ // 	


// ---------------- die inhalte -----------------
        $zeile = 0;


        // durchlauf durch alle zeilen des rs
        $style = "style='width:100px'";
        while ($aData = mssql_fetch_array($resultset)) {

            // wird sind im Modus Sichern oder Abbrechen also Save / Cancel
            // muessen wir das inputfield anzeigen ?
            // naemlich dann, wenn modus savecancel
            if (($savecancel == true) && ($KeyToChange == $aData[$primarykey])) {
                $UseInputfield = true;
            } else {
                $UseInputfield = false;
            }

            echo "<tr>";

            // -----------------  anzeige der Werte aller Spalten einer zeile

            foreach ($aFields as $fieldname) {
                $text = $aData[$fieldname];

                if ($UseInputfield == true) {
                    if ($fieldname == "region") {
                        echo "<TD>";
                        zBuildRegionOrigin($text);
                        echo "</TD>";
                    } elseif ($fieldname == "LongSeaVoyage") {
                        $text == 1 ? $sChk = "checked" : $sChk = "";
                        echo "<TD align=center> <INPUT type='checkbox' name='lsv' id='lsv' value='".$sText."' ".$sChk."></TD>\n";
                    } else {
                        echo "<TD><input type=text id='".$fieldname."' name='".$fieldname."' value='".$text."' ".$style."></TD>\n";
                    }
                } else  // NUR anzeige
                {
                    if ($fieldname == "region") {
                        echo "<TD style='width:130px'>";
                        zBuildRegionOrigin($text, true);
                        echo "</TD>";
                    } elseif ($fieldname == "LongSeaVoyage") {
                        if ($text == 1) {
                            echo "<TD align=center><img src='images/ok.jpg' border=0></TD>\n";
                        } else {
                            echo "<TD> &nbsp; </TD>\n";
                        }
                    } else {
                        if ($text == null) {
                            $text = "&nbsp;";
                        }
                        echo "<TD ".$style.">".$text;
                        //echo "<TD ".$style.">". $text ."</TD>\n";
                        echo "<input type='hidden' id='".$fieldname.$zeile."' name='".$fieldname.$zeile."' value='".$text."'>";
                        echo "</TD>\n";
                    }
                }
            }


            // ------------------- die Links in einer Zeile anzeigen, so sie denn gezeigt werden soll

            if ($savecancel == true) {
                if ($UseInputfield == true)    // speichern - abbrechen anzeigen
                {
                    echo "<td style='padding-right:5pt'"."><a href='javascript:doit(\"saveedit\",\"".$aData[$primarykey]."\");'>save</a></td>";
                    echo "<td style='padding-right:5pt'"."><a href='".$original_file."?B=".$nMenuID."&u=".$nRegionID."&mode=cancel'>cancel</a></td>\n";
                } else {
                    // damit die rahmen erscheinen
                    echo "<td>&nbsp;</td><td>&nbsp;</td>";
                }
            } else {
                if ($AllowEdit == true) {
                    echo "<td style='padding-right:5pt'"."><a href='".$original_file."?B=".$nMenuID."&u=".$nRegionID."&mode=edit&key=".$aData[$primarykey]."'>edit</a></td>\n";
                }

                if ($AllowDelete == true) {
                    echo "<td style='padding-right:5pt'"."><a href='javascript:doit(\"delete\",\"".$aData[$primarykey]."\");'>delete</a></td>\n";
                }
            } // durchlauf durch recordset

            echo "</tr>\n";
            $zeile += 1;
        }

        echo "</table>\n";
        echo "</form>\n";
    }   // end of function writeGrid

    function zBuildRegionOrigin($region, $gesperrt = false)
    {

        $text = null;
        $sql = "SELECT * FROM lov_region_origin";
        $result = mssql_query($sql);

        if ($gesperrt == false) {
            $format = "style='width:130px'";
            echo "<SELECT ".$format." name='region' id='region' >";
            if (trim($region) == "") {
                echo "<option></option>";
            }
            while ($row = mssql_fetch_object($result)) {
                $s = "<OPTION value=".$row->region;
                if ($region == $row->region) {
                    $s = $s." selected='selected'";
                }
                $s = $s.">".$row->region."</OPTION>";
                echo $s;
            }
            echo "</select>";
        } else { // gesperrt, nur input, wird hier nicht genutzt
            $format = "class='width_small background_inactive' readonly='readonly'";
            while ($row = mssql_fetch_object($result)) {
                if ($region == $row->region) {
                    // das zeigen wir an..
                    $text = $row->region;
                    break;
                }
            }
            echo $text;
        }
    }  // end of function zBuildRegionOrigin

//---------------------------------------------------------------------------
//- Name		:	SelectRegion												-
//- Descript	:	HTML Selectionsbox (DropDown) Region						-
//- Args		:	(int) 	 $nMenuID		- Menue ID						-
//-					(int) 	 $nUserID		- User ID						-
//-					(string) $sOriginalFile	- Dieser Filename hier			-
//- Ret-Values	:	keine (void)											-
//- created		:	31.08.2010 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function SelectRegion($nMenuID, $nRegionID, $sOriginalFile)
    {
        HTMLSpaceline("ohne_rahmen", 1, 1, 15);                                    // Leerzeile ausgeben (Abstand)

        $sSql = "	SELECT		*
					FROM		lov_Regions
					ORDER BY	name
				;";
        //ProtocN("lov_points_code: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aRegions = $db->GetDBAssoc($sSql);
        unset($db);

        $nLat = 0.0;
        $nLng = 0.0;
        $nZoom = 4;

        echo "<TD class='norm_text ohne_rahmen'> Select Region:\n";
        echo "<SELECT class='width_180px' name='region' id='region' onChange=\"self.location='".$sOriginalFile."?B=".$nMenuID."&u=' + this.options[this.selectedIndex].value; return true;\">\n";
        echo "<OPTION value=''> </OPTION>\n";
        foreach ($aRegions AS $aRegion) {
            if ($nRegionID == $aRegion['ID']) {
                $sSelect = " selected";
                $nLat = $aRegion['Lat'];
                $nLng = $aRegion['Lng'];
                $nZoom = $aRegion['Zoom'];
            } else {
                $sSelect = "";
            }
            echo "<OPTION value='".$aRegion['ID']."' ".$sSelect."> ".$aRegion['Name']."</OPTION>\n";
        } // foreach
        echo "</select>\n";
        echo "<input type='hidden' id='RegionLat' value='".$nLat."'>";
        echo "<input type='hidden' id='RegionLng' value='".$nLng."'>";
        echo "<input type='hidden' id='RegionZoom' value='".$nZoom."'>";
        echo "</TD>\n";

        HTMLSpaceline("ohne_rahmen", 1, 1, 15);                                    // Leerzeile ausgeben (Abstand)

    } // SelectRegion()


    function DisplayRegion($nRegionID)
    {
        HTMLSpaceline("ohne_rahmen", 1, 1, 15);                                    // Leerzeile ausgeben (Abstand)

        $sSql = "	SELECT		*
					FROM		lov_Regions
					WHERE		ID = ".$nRegionID."
				;";
        //ProtocN("lov_points_code: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aRegion = $db->GetDBAssoc($sSql);
        unset($db);

        echo "<TD class='text_bold ohne_rahmen'> Current Region:\n";
        echo $aRegion[1]['Name'];
        echo "<input type='hidden' id='RegionLat' value='".$aRegion[1]['Lat']."'>";
        echo "<input type='hidden' id='RegionLng' value='".$aRegion[1]['Lng']."'>";
        echo "<input type='hidden' id='RegionZoom' value='".$aRegion[1]['Zoom']."'>";
        echo "</TD>\n";

        HTMLSpaceline("ohne_rahmen", 1, 1, 15);                                    // Leerzeile ausgeben (Abstand)

    } // DisplayRegion()


?>