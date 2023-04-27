<?php

    //---------------------------------------------------------------------------
    //- Name	:	lov_regions.php												-
    //- Descript:	Aufbau der HTML World regions								-
    //- created	:	??															-
    //- change	:	17.07.2009 - B. Fischer										-
    //-					- $sHelpFile zugefuegt									-
    //-				17.11.2011 - B. Fischer										-
    //-					- Berechtigungsverwaltung eingebunden, hierfuer			-
    //-						$aBerechtigung, $nMenuID, $nBerID  zugefuegt		-
    //-						und dafuer gast + position Abfragen entfernt		-
    //-					- writeGrid()					geaendert				-
    //-				26.01.2012 - B. Fischer										-
    //-					- $bLSV zugefuegt (Speichern der Long Sea Voyage Kennz.	-
    //-				 2.10.2013 - B. Fischer										-
    //-					- Separate Helpfiles je Role 							-
    //-				20.10.2014 - B. Fischer										-
    //-					- $bMrqHelp, $bPmscHelp, $bSmHelp zugefuegt				-
    //-																			-
    //-				13.01.2015 - B. Fischer										-
    //-					- Umstellung auf MySql		+ deaktiviert				-
    //-																			-
    //---------------------------------------------------------------------------

    require_once('lib/constant.php');                                    // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                        // Lib Funktionen
    require_once('lib/functions.php');
    require_once('lov_regions_code.php');

    //ShowGET();
    //ShowPOST();

    global $bMrqHelp;
    global $bPmscHelp;
    global $bSmHelp;

    $aBerechtigung = $_SESSION['Auth'];                                // Berechtigungsarray
    $nMenuID = $_GET['B'];                                        // MenuID
    $nBerID = -1;                                                // BerechtigungsID
    $sOriginalFile = basename(__FILE__);                                // Original Filename

    $nDefIdx = 1;

    $aUserData = GetUserDetailsByUserId($_SESSION['UID']);                // Userdaten in Array ablegen
    $sRoleID = $aUserData[$nDefIdx]['role'];                            // Role ID merken


    //---
    //- BerechtigungsID ermitteln
    //---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }

    //---
    //- HTML Ueberparameter auswerten
    //---
    isset($_GET['deb']) ? $bDeb = true : "";
    isset($_GET['u']) && $_GET['u'] != "" ? $nAreaID = $_GET['u'] : $nAreaID = 0;            // Area ID aus GET
    isset($_POST['u']) && $_POST['u'] != "" ? $nAreaID = SecureInput(
        $_POST['u']
    ) : "";                    // 		oder POST speichern
    isset($_GET['n']) && $_GET['n'] == "1" ? $bNewArea = true : $bNewArea = false;    // Neuer User mit Defaulteinstellungen


    strtoupper(GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "GUEST" ? $gast = true : $gast = false;


    $sLogTable = "Regions";                                        // DB Tabellenname fuer Logbuch
    $sHelpFile = "regions";                                        // Hilfedatei

    $sql_list = "SELECT * from lov_regions WHERE area = ".$nAreaID;    // variable wird nur zum aufbau dieer liste genutzt
    $table = "lov_regions";

    $title = "Sub Regions";

    $aFields = ["Name", "Lat", "Lng", "Zoom"];
    $aColumnheader = ["Region", "Latitude", "Longitude", "Zoom"];
    $primarykey = "ID";

    $mode = $_GET["mode"];
    $key = $_GET["key"];

    $AllowEdit = true;
    $AllowDelete = true;
    $AllowSelect = false;


    // ----------------------- HANDLE incomming requests.............................
    if ($mode == "delete") {
        $sSql = "SELECT ID FROM lov_regions WHERE ID = ".$key.";";
        $sAreaName = "";
        //ProtocN("lov_regions: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDummy = $db->GetSqlValue($sSql, $sAreaName);
        unset($db);

        $sql = "DELETE FROM lov_regions WHERE ID=".$key;
        //ProtocN("lov_regions: sql", $sql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDbResult = $db->execute($sql);
        unset($db);

        if ($aDbResult == false) {
            $message = "The area could not be deleted";
        } else {
            WriteStProt("Table: ".$sLogTable." ".$sAreaName." deleted");
        }
    }


    if ($mode == "edit") {
        $savecancel = true;
    }

    if ($mode == "cancel") {
        $cancel = true;
    }

    // ---------------- speichern nach EDIT ------------------------
    if ($mode == "saveedit") {
        // Aenderungen speichern
        // wenn keyfield geaendert wurde, muss ueberprueft werden, ob es den wert schon gibt. andernfalls...

        isset($_POST['lsv']) ? $bLSV = true : $bLSV = false;

        $sql = "UPDATE ".$table." SET ";
        // alle felder durchlaufen..
        foreach ($aFields as $fieldname) {
            if ($fieldname == "LongSeaVoyage") {
                $sql .= $fieldname."='".$bLSV."',";
            } else {
                $sql .= $fieldname."='".SecureInput($_POST[$fieldname])."',";
            }
        } // foreach


        // das letzte komma wegnehmen
        $sql = substr($sql, 0, strlen($sql) - 1);

        $sql .= " WHERE ".$primarykey."='".$key."'";
        //ProtocN("lov_regions: sql", $sql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDbResult = $db->execute($sql);
        unset($db);

        if ($aDbResult == false) {
            $message = "An error occured when saving the data.";
        } else {
            WriteStProt("Table: ".$sLogTable." ".SecureInput($_POST['Name'])." changed");
        }

    }   // mode =saveedit;


    // ---------------- speichern nach INSERT ------------------------
    if ($mode == "saveadd") {
        $sql = "SELECT ID FROM ".$table." WHERE Name='".SecureInput($_POST["Name"])."'";
        //ProtocN("lov_regions: sql", $sql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDummy = $db->execute($sql);

        if ($db->num_rows() > 0)                                        // Passenden Datenbankeintrag gefunden
        {
            $message = "This region (".SecureInput($_POST["Name"]).") exists already!";
        }

        if ($message == "") {
            $nLng = SecureInput($_POST['Lng']);
            if ($nLng == '') {
                $nLng = 0.0;
            }

            $nLat = SecureInput($_POST['Lat']);

            if ($nLat == '') {
                $nLat = 0.0;
            }

            $nZoom = SecureInput($_POST['Zoom']);

            if ($nZoom == '') {
                $nZoom = 2;
            }

            $sSql = "	INSERT  INTO lov_regions 
							(	
								Name,
								Area,
								Lng,
								Lat,
								Zoom
							) 
							VALUES	
							(
								'".SecureInput($_POST['Name'])."',
								".$nAreaID.",
								".$nLng.",
								".$nLat.",
								".$nZoom."
								)
				;";
            //ProtocN("lov_regions: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $aDbResult = $db->execute($sSql);

            if ($aDbResult == false) {
                $message = "An error occurred when adding the new data";
            } else {
                WriteStProt("Table: ".$sLogTable." ".SecureInput($_POST['Name'])." added");
            }
        }
        unset($db);
    }


    if ($mode == "insert") {
        $insert = true;
        $AllowEdit = false;
        $AllowDelete = false;
    }


    if ($gast == true) {
        $AllowEdit = false;
        $AllowDelete = false;
    }


    // ---------------------------- AUFBAU HTML-Seite ----------------------------------------------

?>
<html>
<head>
    <title><?php echo $title ?></title>
    <META http-equiv='X-UA-Compatible' content='IE=8'/>
    <META name='author' content='C@mper'/>
    <META name='robots' content='noindex'/>
    <style type="text/css">
        @import "css/lus.css";

        input {
            width: 60px;
        }
    </style>
    <script type="text/javascript"
            src="https://maps.google.com/maps/api/js?libraries=geometry&amp;sensor=false"></script>
    <script type="text/javascript" src="jscript/gmaps2.js"></script>

    <script type='text/javascript'>
        <!--


        function doit(mode, key) {

            if (mode == "delete")
                if (!confirm("You really want to delete this area?") == true)
                    return;

            document.data.action = "<? echo basename(
                __FILE__
            ); ?>?B=<?php echo $nMenuID; ?>&u=<?php echo $nAreaID; ?>&mode=" + mode + "&key=" + key;
            document.data.submit();
        }


        -->
    </script>

</head>


<body>


<table class="ohne_rahmen">
    <tr>
        <td class="ohne_rahmen">&nbsp;
            <?
                if ($mode != "edit" && $mode != "insert") {
                    echo "<input type='button' value='Back' class='button'  onclick=\"location.href='menu.php';\">";
                }

                if ($sHelpFile != "") {
                    switch ($sRoleID)                                            // Role ID auswerten
                    {
                        case CLIENT_REEDER:                                        // Reeder
                        case CLIENT_BROKER:                                        // Broker
                            $sHelpFileName = $bSmHelp == true ? "S_".$sHelpFile : "";
                            break;

                        case CLIENT_PMSC:                                        // PMSC
                            $sHelpFileName = $bPmscHelp == true ? "P_".$sHelpFile : "";
                            break;

                        default:                                                // MRQ
                            $sHelpFileName = $bMrqHelp == true ? "M_".$sHelpFile : "";
                            break;
                    } // switch

                    if ($sHelpFileName != "") {
                        echo "<input type='button' value='Help' class='menu_help' onclick=\"window.open('help/".$sHelpFileName.".pdf');\">\n";
                    }
                }
            ?>
        </td>
    </tr>
    <tr>
    </tr>
    <tr>
        <td class="ohne_rahmen" height="40px" valign="bottom">
            <span class="title text_schatten" id="title"><? echo "&nbsp;&nbsp;".$title; ?></span>
        </td>
    </tr>
    <? if ($message != "") { ?>
        <tr>
            <td class="ohne_rahmen" height="40px" valign="bottom">
				<span class="error" id="error">
				<? echo $message; ?>
				</span>
            </td>
        </tr>
    <? } ?>

    <?php
        if ($mode != "edit" && $mode != "insert") {
            SelectArea($nMenuID, $nAreaID, $sOriginalFile);
        } else {
            DisplayArea($nAreaID);
        }
    ?>


</table>
<div style="float:left; padding-right:16px">
    <?
        $db = new db();
        $aDbResult = $db->execute($sql_list);
        unset($db);

        echo "not implemented<br>\n";


    ?>
</div>
<div id="map_canvas"></div>
<br></br>
</body>
</html>

