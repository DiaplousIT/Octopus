<?php

//---------------------------------------------------------------------------
//- Name	: 	ajax-get-data.php											-
//- Descript:	Autosuggest DropDown Liste									-
//- created	:	B. Fischer													-
//- change	:	30.11.2012 - B. Fischer										-
//-					- case ImoByVesselName  zugefuegt						-
//-					- case VesselNameByImo  zugefuegt						-
//-					- case VesselDataByImo  zugefuegt						-
//-				11.12.2012 - B. Fischer										-
//-					- VesselInContract DB Abfrage geaendert					-
//-					- VesselDataByImo  DB Abfrage geaendert					-
//-				11.10.2013 - B. Fischer										-
//-					- VesselNameByImo mit utf8_encode fuer Umlaute im		-
//-						Schiffsnamen										-
//-				17.02.2014 - B. Fischer										-
//-					- P&I Daten in case 'VesselDataByImo' eingebunden		-
//-																			-
//-				15.12.2014 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				18.10.2017 - B. Fischer										-
//-					- case "WeaponSN" zugefuegt								-
//---------------------------------------------------------------------------

    require_once('lib/constant.php');
    require_once('lib/wuerth.php');										// Lib Funktionen
    require_once('lib/cl_db_mysqli.php');								// Class MySql Methoden
    require_once('lib/cl_dbi.php');										// Class MySql Access
    require_once('lib/functions.php');									// Locale Lib Funktion

    $data = '';

    $sSrc = $_GET['src'] ?? '';
//protoc("ajax-get-data - sSrc", $sSrc, "test.log");

    switch ($sSrc)
    {
        case 'ClientName':
            // Existenz und Eindeutigkeit eines client namen anhand der folgenden 3 parameter pruefen
            $sRoleId = $_GET['role']; 									// Role ID
            $sName = $_GET['name']; 									// Name
            $sSql = "SELECT ID FROM lov_clients WHERE deleted IS NULL AND role = '". $sRoleId ."' AND name = '". $sName ."'";
            //ProtocN("ajax-get-data: $sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : ClientName");

            echo $aDbData[1]['ID'];
            // evtl weitere vorhanden?
            if (isset($aDbData[2]['ID']))								// das waere nicht in Ordnung
            {
                echo ' ';
                echo $aDbData[2]['ID'];
            }
            break;

        case 'ClientClient':
            // Existenz und Eindeutigkeit eines client namen anhand der folgenden 3 parameter pruefen
            $nOwner = $_GET['owner']; 									// Role ID
            $nClient = $_GET['client']; 								// Name
            $sSql = "SELECT ID FROM client_clients WHERE fk_owner = '". $nOwner ."' AND fk_client = '". $nClient ."'";
            //ProtocN("ajax-get-data: $sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : ClientClient");

            echo $aDbData[1]['ID'];
            // evtl weitere vorhanden?
            if (isset($aDbData[2]['ID']))								// das waere nicht in Ordnung
            {
                echo ' ';
                echo $aDbData[2]['ID'];
            }
            break;

        case 'clientrole':
            $nId = $_GET['id'];
            $sSql = "SELECT role FROM lov_clients WHERE ID = ". $nId .";";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : clientrole");

            echo RoleId2Text($aDbData[1]['role']);
            break;

        case 'userrole':
            $nId = $_GET['id'];
            $sRole = GetUserRoleByUserId($nId);
            //DebugArray($aDbData, "ajax-get-data : clientrole");
            echo RoleId2Text($sRole);
            break;

        case 'vessel_name':
            $nId = $_GET['id'];
            $sSql = "SELECT * FROM lov_vessels WHERE ID = ". $nId .";";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : vessel_name");

            echo $aDbData[1]['name'];
            break;

        case 'vessel_imo':
            $nId = $_GET['id'];
            $sSql = "SELECT imo FROM lov_vessels WHERE ID = ". $nId .";";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : vessel_imo");

            echo $aDbData[1]['imo'];
            break;

        case 'boardings':
            // Existenz und Eindeutigkeit eines boarding points anhand der folgenden 3 parameter pruefen
            $nRegionId = $_GET['rid']; 									// Region ID
            $nPmscId = $_GET['pmsc']; 									// PMSC ID
            $sPort = $_GET['port']; 									// Port Name
            $sSql = "SELECT ID FROM PMSC_points WHERE deleted IS NULL AND fk_region = ". $nRegionId ." AND fk_pmsc = ". $nPmscId ." AND port = '". $sPort ."';";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : boardings");

            echo $aDbData[1]['ID'];
            // evtl weitere vorhanden?
            if (isset($aDbData[2]['ID']))								// das waere nicht in Ordnung
            {
                echo ' ';
                echo $aDbData[2]['ID'];
            }
            break;

        case 'dropoffs':
            // Existenz und Eindeutigkeit eines drop off points anhand der folgenden 2 parameter pruefen
            // Es gilt: jeder boarding point soll nur einmal einen drop off point 'xxxx' haben
            $nBoardingId = $_GET['bid']; 								// boarding id
            $sDropoff = $_GET['drop']; 									// Name drop off point
            $sSql = "SELECT ID FROM dropoffs WHERE deleted IS NULL AND fk_boarding = ". $nBoardingId ." AND Name = '". $sDropoff ."';";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : dropoffs");

            echo $aDbData[1]['ID'];
            // evtl weitere vorhanden?
            if (isset($aDbData[2]['ID']))								// das waere nicht in Ordnung
            {
                echo ' ';
                echo $aDbData[2]['ID'];
            }
            break;

        case 'ImoByVesselName':											// IMO Anhand Vessel Name
            $sVesselName = $_GET['vesselname'];
            $sSql = "SELECT imo FROM lov_vessels WHERE deleted IS NULL AND name = '". $sVesselName ."';";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : ImoByVesselName");

            echo $aDbData[1]['imo'];
            break;

        case 'VesselNameByImo':											// Vessel Name Anhand der IMO
            $sImo = $_GET['imo'];
            $sSql = "SELECT name AS VesselName FROM lov_vessels WHERE deleted IS NULL AND IMO = '". $sImo ."';";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : VesselNameByImo");

            echo mb_convert_encoding((string) $aDbData[1]['VesselName'], 'UTF-8', 'ISO-8859-1');
            break;

        case 'ClientDataById':
            $nId = $_GET['id'];
            $sSql = "SELECT 		* 
    				FROM 		lov_clients 
    				WHERE 		ID = $nId";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : ClientDataById");

            echo json_encode($aDbData[1], JSON_THROW_ON_ERROR);
            break;

        /*
         * Fuer My Brokers [Details]:
         * Client-Daten (Broker) fuer einen Ship Manager (ebenfalls Client) aus den Stammdaten (lov_clients) lesen.
         * Wenn der gesuchte Client sich bereits in der Liste des Ship Managers (client_clients) befindet,
         * dann werden die Kontaktdaten (s.u.) hieraus entnommen und die entsprechenden Stammdatenfelder ueberschrieben!
         */
        case 'ClientClientDataById':
            $nOwnerID = $_GET['ownerid'];
            $nClientID = $_GET['clid'];
            $sSql = "SELECT 		* 
    				FROM 		lov_clients 
    				WHERE 		ID = ". $nClientID ."
    			;";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : ClientClientDataById");

            if (is_array($aDbData[1]))
            {
                $sSql = "SELECT 		* 
	    				FROM 		client_clients 
	    				WHERE 		fk_owner = ". $nOwnerID ." 
	    				AND 		fk_client = ". $nClientID ."
	    			;";
                //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

                $db = new db();
                $aDbData2 = $db->GetDBAssoc($sSql);
                unset($db);

                if (is_array($aDbData2[1])) {
                    $aDbData[1]['Contact'] = $aDbData2[1]['Contact'];
                    $aDbData[1]['TelNr'] = $aDbData2[1]['TelNr'];
                    $aDbData[1]['TelNr2'] = $aDbData2[1]['TelNr2'];
                    $aDbData[1]['Email'] = $aDbData2[1]['Email'];
                }
            }
            //DebugArray($aDbData, "ajax-get-data : ClientClientDataById");

            echo json_encode($aDbData[1], JSON_THROW_ON_ERROR);
            break;

        case 'VesselDataById':											// Schiffsdaten incl. Typ, Country und Flagge lesen
            $nId = $_GET['id'];
            $sSql = "SELECT 		*
    							, lov_ship_types.ShipType 	AS	type
    							, lov_countries.country
    							, lov_countries.flag 
    				FROM 		lov_vessels 
    				LEFT JOIN 	lov_ship_types 	ON lov_ship_types.ID 	= lov_vessels.fk_type 
    				LEFT JOIN 	lov_countries 	ON lov_countries.ID 	= lov_vessels.fk_flag 
    				WHERE 		lov_vessels.ID = ". $nId ."
    			;";

            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : VesselDataById");

            echo json_encode($aDbData[1], JSON_THROW_ON_ERROR);
            // Achtung: json_encode() funktioniert nicht mit (z.B.): "Sao Tom? and Pr?ncipe"; hier wird 'null' zurueckgeliefert!
            break;

        case 'VesselBaseDataByImo':										// kompl Vesselarray Anhand der IMO
            $sImo = $_GET['imo'];
            // Schiffsdaten incl. Typ, Country und Flagge lesen
            $sSql = "SELECT 		*
    							, lov_ship_types.ShipType	AS	type
    							, lov_countries.country
    							, lov_countries.flag 
    				FROM 		lov_vessels 
    				LEFT JOIN 	lov_ship_types	ON lov_ship_types.ID	= lov_vessels.fk_type 
    				LEFT JOIN 	lov_countries	ON lov_countries.ID		= lov_vessels.fk_flag 
    				WHERE 		lov_vessels.IMO = '$sImo'";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : VesselBaseDataByImo");

            //$aDbData[1] = preg_replace( "/\"(\d+)\"/", '$1', $aDbData[1] );
            echo isset($aDbData[1]) ? json_encode($aDbData[1], JSON_THROW_ON_ERROR) : '';
            break;

        case 'VesselDataByImo':											// kompl Vesselarray Anhand der IMO
            $sImo = $_GET['imo'];

            $sSql = "	SELECT		cv.* 
								, lv.IMO								AS	IMO 
								, lv.name
								, lv.year_of_building 
								, lv.length								AS	length 
								, lv.width								AS	width
								, lv.speed								AS	speed
								, lv.fk_flag							AS	flag 
								, lst.ShipType							AS	ShipType
								, lc.Name								AS	broker
								, cou.country							AS	Country
								, cou.flag								AS	Flagfile
								, p.PuIName								AS	PuIName

					FROM		client_vessels							AS	cv
					LEFT JOIN	lov_vessels								AS	lv	ON	lv.ID = cv.fk_vessel 
					LEFT JOIN	lov_ship_types							AS	lst	ON	lst.ID = lv.fk_type 
					LEFT JOIN	lov_clients								AS	lc	ON	lc.ID = cv.fk_broker 
					LEFT JOIN	lov_countries							AS	cou	ON	cou.ID = lv.fk_flag
					LEFT JOIN	PuI										AS	p	ON	p.ID = cv.PuIID
					WHERE		cv.deleted IS NULL 
								AND lv.deleted IS NULL
								AND lv.IMO='". $sImo ."'
				;";

            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : VesselDataByImo", "test.log");

            $aDbData[1] = preg_replace( "/\"(\d+)\"/", '$1', $aDbData[1] );
            echo json_encode($aDbData[1]);

            //$aDbData[1] = preg_replace( "/\"(\d+)\"/", '$1', $aDbData[1] );
            //echo json_encode($aDbData[1]);
            //ProtocN("ajax-get-data: json_last_error()", json_last_error(), false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            //echo $aDbData[1];
            //protoc("aDbData json", print_r(json_encode($aDbData[1]), true), DEBUG_LOGFILE);
            //protoc("aDbData", print_r($aDbData[1], true), DEBUG_LOGFILE);
            break;

        case 'VesselInContract':									// kompl Vesselarray Anhand der IMO
            $sID = $_GET['ID'];
            $sSql = "	SELECT 		lv.IMO				AS	imo
    				FROM 		client_vessels		AS	cv
    				LEFT JOIN	lov_vessels			AS	lv	ON	lv.ID = cv.fk_vessel
    				WHERE 		cv.fk_client = ". $_SESSION['compid'] ." 
    							AND cv.ID 	 = ". $sID ."
    			;";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : VesselInContract");

            echo $aDbData[1]['imo'];
            break;

        case 'VesselIDByIMO':
            $sIMO = $_GET['imo']; 										// IMO number
            $sSql = "SELECT ID FROM lov_vessels WHERE deleted IS NULL AND IMO = '". $sIMO ."';";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : VesselIDByIMO");

            echo $aDbData[1]['ID'];										// evtl weitere vorhanden?

            if (isset($aDbData[2]['ID']))								// das waere nicht in Ordnung
            {
                echo ' ';
                echo $aDbData[2]['ID'];
            }
            break;

        case 'MyVesselIDByIMO':											// von My Vessels
            $sIMO = $_GET['imo'];										// IMO number
            $nClientID = $_GET['clid'];									// Client ID
            $sSql = "	SELECT		client_vessels.ID 
    				FROM 		client_vessels 
    				LEFT JOIN 	lov_vessels 	ON lov_vessels.ID = client_vessels.fk_vessel
    				WHERE 		client_vessels.fk_client = ". $nClientID ." 
    							AND lov_vessels.IMO = '". $sIMO ."'
    			;";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : MyVesselIDByIMO");

            echo $aDbData[1]['ID'];										// evtl weitere vorhanden?
            if (isset($aDbData[2]['ID']))								// das waere nicht in Ordnung
            {
                echo ' ';
                echo $aDbData[2]['ID'];
            }
            break;

        case 'ShipTypeIDByName':
            $sType = $_GET['type']; 									// Typbezeichnung
            $sSql = "SELECT ID FROM lov_ship_types WHERE deleted IS NULL AND ShipType = '". $sType ."';";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : ShipTypeIDByName");

            echo $aDbData[1]['ID'];										// evtl weitere vorhanden?
            if (isset($aDbData[2]['ID']))								// das waere nicht in Ordnung
            {
                echo ' ';
                echo $aDbData[2]['ID'];
            }
            break;

        case 'FlagById':
            $nId = $_GET['id']; // Country-ID
            $sSql = "SELECT flag FROM lov_countries WHERE ID = ". $nId .";";
            //ProtocN("ajax-get-data: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $db = new db();
            $aDbData = $db->GetDBAssoc($sSql);
            unset($db);

            //DebugArray($aDbData, "ajax-get-data : FlagById");

            echo htmlentities((string) $aDbData[1]['flag']);
            break;

        case 'WeaponSN':
            $sSn = $_GET['SN'];											// Serial No
            //ProtocN("ajax-get-data: sSn", $sSn, false, __FUNCTION__, __LINE__, "test.log");

            if ($sSn != "")												// Serial No vorhanden
                echo ExistWeaponSN($sSn) == true ? 1 : 0;
            break;

    } // switch $sSrc
