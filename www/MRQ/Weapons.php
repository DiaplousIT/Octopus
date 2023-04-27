<?php
//---------------------------------------------------------------------------
//- Name	:	Weapons.php													-
//- Descript:	Weapons Stammdaten Verwaltung								-
//- created	:	11.10.2017 - B. Fischer										-
//- change	:	20.10.2017 - B. Fischer										-
//-					- WeaponStammOut()						geaendert		-
//-					- GetOldApproved()						zugefuegt		-
//-					- WeaponStammSave()						geaendert		-
//-				 6.11.2017 - B. Fischer										-
//-					- SetStatusDropdownBox()				geaendert		-
//-					- WeaponStammOut()						geaendert		-
//-				12.01.2018 - B. Fischer										-
//-					- GetOldApproved()						geaendert		-
//-					- WeaponStammOut()						geaendert		-
//-					- GetWeaponStammdaten()					geaendert		-
//-					- WeaponStammSave()						geaendert		-
//-				29.01.2018 - B. Fischer										-
//-					- WeaponStammOut()						geaendert		-
//-				16.02.2018 - B. Fischer										-
//-					- WeaponStammOut()						geaendert		-
//-					- WeaponStammSave()						geaendert		-
//-					- GetWeaponStammdaten()					geaendert		-
//-					- WeaponListenOut()						geaendert		-
//-					- SelectWeaponsFilter()					zugefuegt		-
//-					- SelectWeaponsAktivFilter() auskommentiert				-
//-					- GetWhereAdd()							zugefuegt		-
//-				12.11.2019 - B. Fischer										-
//-					- WeaponStammOut()						geaendert		-
//-					- WeaponStammSave()						geaendert		-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    WeaponListenOut();
    WeaponStammOut;
    DeaktivateWeapon();
    GetApprovedDestroyed();
    GetOldApproved();
    GetWeaponAktivStatus();
    GetWeaponStammdaten();
    GetWhereAdd();
    SelectPMSC();
    SelectWeaponsFilter();
    SetStatusDropdownBox();
    WeaponStammSave();
    */


    require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');										// Lib Funktionen
    require_once('lib/functions.php');									// Lib Funktionen

    $bSqlExecAUS = false;												// speichern der Datensaetze (Global)


// ShowGET();
// ShowPOST();


//---
//- Vars belegen
//---
    $aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
    $nMenuID			= $_GET['B'];									// MenuID
    $nBerID				= -1;											// BerechtigungsID
    $sName				= "Weapons";									// Name HTML Funktion
    $sJSFileName		= "Weapons";									// JavaScript File
    $sBodyJSFileName	= "wz_tooltip";									// JavaScript File
    $sHelpFile			= "Weapons";									// Hilfedatei
    $sOriginalFile  	= basename(__FILE__);							// Original Filename
    $sMode 				= $_GET['mode'];								// Modus uebernehmen
    $sDsId				= $_GET['key'];									// Datensatznummer
    $sTitle				= "Weapons";									// Fenstertitel
    $nDefIdx			= 1;											// Default Index
    $nPmscId			= 0;											// Default Pmsc Id
    $bBack				= true;											// Ruecksprung / close
    $bExport 			= false;										// Export -> csv File
    $bDeb				= false;										// Debugschalter
    $sMsg				= "";											// Fehlernachrichten
    $sChMode			= "";
    $aTmpArg 			= [];										// Body Args
    $aStatusOption 		= ["pending", "positive", "concerns", "negative", "expired"];
    $nAktivFilter		= 1;


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
        die("Not authorized to use!!");


//---
//- Userdaten festhalten
//---
    $aUserData	= GetUserDetailsByUserId($_SESSION['UID']);				// Userdaten in Array ablegen
    $sRoleID	= $_SESSION['Role'];									// Role ID merken

    if (isset($aUserData[$nDefIdx]['fk_company']) && $aUserData[$nDefIdx]['fk_company'] != '')
        $nPmscId = $aUserData[$nDefIdx]['fk_company'];


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['p']) 		&& $_GET['p']		!= "" ? $nPmscId		= $_GET['p'] 		: "";
    isset($_GET['CRep'])	&& $_GET['CRep'] 	!= "" ? $nBack2Report	= $_GET['CRep']		: $nBack2Report = "0";
    isset($_GET['cmf'])		&& $_GET['cmf'] 	!= "" ? $nContrMissionF	= $_GET['cmf']		: $nContrMissionF = 0;
    isset($_GET['orderby']) && $_GET['orderby'] != "" ? $sDbOrder 		= $_GET['orderby']	: $sDbOrder = "w.SerialNo";
    isset($_GET['a'])		&& $_GET['a'] 		!= "" ? $nAnzWeapon		= $_GET['a']		: $nAnzWeapon 	= 3;

    isset($_POST['AktivFilter'])	&& $_POST['AktivFilter']	!= "" ? $nAktivFilter	= SecureInput($_POST['AktivFilter']) 	: "";
    isset($_POST['SearchSN'])		&& $_POST['SearchSN']		!= "" ? $sSearchSN		= SecureInput($_POST['SearchSN']) 		: $sSearchSN = "";
    isset($_POST['sc']) 			&& $_POST['sc'] 			!= '' ? $sSearchText	= SecureInput($_POST['sc']) 			: $sSearchText 			= "";
    isset($_POST['it'])				&& $_POST['it'] 			!= '' ? $nSearchInType	= SecureInput($_POST['it']) 			: $nSearchInType 		= 0;

    if ($nPmscId == 0)													// POST nur wenn kein GET vorhanden
        isset($_POST['p']) 		 && $_POST['p']				!= "" ? $nPmscId		= SecureInput($_POST['p']) 				: "";


$nContrMissionF == 1 ? $nBack2Report = 1 : "";

    $aTmpArg['DontEdit']		= ((GetWeaponAktivStatus($sDsId) == 0) && (GetApprovedDestroyed($sDsId) == 1)) ? true : false;
    $aTmpArg['PmscId']			= $nPmscId;
    $aTmpArg['Back2Report']		= $nBack2Report;
    $aTmpArg['MissionFolder']	= $nContrMissionF;


    switch ($sMode)														// Modus auswerten
    {
        case "rem":														// Waffe deaktivieren
            isset($_GET['wy'])	&& $_GET['wy'] 	!= "" ? $nWay	= $_GET['wy']	: "";
            $sMsg = DeaktivateWeapon($sDsId, $nWay, $_POST);			// Deaktivieren
            $sDsId = 0;													// ID = 0
            break;

        case "save":													// Speichern
            $aMsg = WeaponStammSave($sDsId, $sRoleID, $nPmscId, $_POST);	// Daten speichern
            $sMsg = $aMsg['Text'];										// Fehlertext uebernehmen
            $sDsId = $aMsg['NewId'];									// ID setzen
            $nAktivFilter = $aMsg['Aktiv'];								// Aktiv status setzen
            break;
    } // switch



//---
//- JavaScript
//---
    $sJs =  "

			var nMfWeaponLine    = parseInt(". $nAnzWeapon .");
			var nMfWeaponIdx     = parseInt(". ($nAnzWeapon - 1) .");

			function KeyCheck(e)
			{
				//alert ('keyCode=('+e.keyCode+')');
				if (e.keyCode != 13) 
					return true; 
				else 
					return false;
			} // KeyCheck()


		";


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $sDsId, "", "", "", $sBodyJSFileName, 80, $aTmpArg);


    if (($sDsId > 0) ||
        ($sMode == "new") ||
        ($sMode == "save"))
    {
        WeaponStammOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nPmscId, $sRoleID, $sMode, $sDsId, $nAktivFilter, $sDbOrder, $aStatusOption, $aTmpArg, $_POST, $sMsg);
    }
    else
    {
        WeaponListenOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nPmscId, $sRoleID, $sMode, $aStatusOption, $nContrMissionF, $nContractId, $nAktivFilter, $sSearchText, $nSearchInType, $sDbOrder, $aTmpArg, $nAnzWeapon);
    }


//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);												// HTML Bodyende (lib)
    HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	WeaponListenOut											-
//- Descript	:	Auflisten der Weapons									-
//- Args		:	(array)	 $aBerechtigung			- Berechtigungsarray	-
//-					(int)	 $nBerID				- Berechtigungs ID		-
//-					(int) 	 $nMenuID				- Menue ID				-
//-					(string) $sName					- Name dieses Progs.	-
//-					(string) $sOriginalFile			- Dieses php file		-
//-					(int)	 $nPmscId				- PMSC ID				-
//-					(string) $sRoleID				- Role ID				-
//-					(string) $sMode					- Modus					-
//-					(array)	 $aStatusOption			- Status Optionen		-
//-					(int)	 $nContrMissionF		- Mission Folder selekt	-
//-					(int)	 $nContractId			- Contract Ref ID		-
//-					(int)	 $nAktivFilter			- De-/Aktiv Filter		-
//-					(string) $sSearchSN				- Suchmuster			-
//-					(string) $sDbOrder				- DB Sort				-
//-					(array)	 $aTmpArg				- Temp Arguments		-
//- Ret-Values	:	keine (void)											-
//- created		:	11.10.2017 - B. Fischer									-
//- change		:	16.02.2018 - B. Fischer									-
//-						- SelectWeaponsFilter() eingebunden					-
//---------------------------------------------------------------------------

    function WeaponListenOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nPmscId, $sRoleID, $sMode, $aStatusOption, $nContrMissionF, $nContractId, $nAktivFilter, $sSearchText, $nSearchInType, $sDbOrder, $aTmpArg, $nAnzWeapon)
    {
        $aWeaponStamm	= GetWeaponStammdaten($nPmscId, 0, $nAktivFilter, $sSearchText, $nSearchInType, $sDbOrder);	// Stammdaten einlesen

        if (($nPmscId == 0) && (is_countable($aWeaponStamm) ? count($aWeaponStamm) : 0) > 0)
        {
            $aColumnheader	= ["PMSC", "Weapon Type", "Serial No", "Calibre", "Last Test Fire", "Last Inspection", "Set", "Status", ""];
            $aDbFields		= ["PMSC", "WeaponType", "SerialNo", "Calibre", "FireTestLast", "InspectionLast", "WeaponSet", "Status", "Details"];
            $aColumnSort	= [true, true, true, false, false, false, true, true, false];
        }
        else
        {
            $aColumnheader	= ["Weapon Type", "Serial No", "Calibre", "Last Test Fire", "Last Inspection", "Set", "Status", ""];
            $aDbFields		= ["WeaponType", "SerialNo", "Calibre", "FireTestLast", "InspectionLast", "WeaponSet", "Status", "Details"];
            $aColumnSort	= [true, true, false, false, false, true, true, false];
        }

        if ($nContrMissionF == 0)										// Nicht aus Contract Mission Folder
        {
            HtmlSubTableStart(11, "width_70pr", "border:0;");			// Subtable oeffen
            HtmlEmptyTabColums(11);										// Spalten formatieren
            HtmlTrOpen();												// TR Oeffnen

            if ($sRoleID == CLIENT_MRQ)									// MRQ ?
                SelectPMSC($nMenuID, $nPmscId, $sOriginalFile);			// PMSC auswaehlen
            else
                HtmlLeerTd(2, "ohne_rahmen");							// Leere Tab Spalte

            SelectWeaponsFilter($nMenuID, $nPmscId, $sOriginalFile, $nAktivFilter, $sSearchText, $nSearchInType);
            HtmlTrClose();												// TR schliessen
            HtmlSubTableEnd();											// Subtable schliessen
        }

        if ($nContrMissionF == 1)										// Mission Folder
        {
            $aColumnheader[(count($aColumnheader) - 1)] = "Select for Transit Folder";	// Letzte Tab Spalte umbenennen
        }

        $sTabHeaderSortAdd = $nContrMissionF == 1 ? "&p=". $nPmscId ."&a=". $nAnzWeapon ."&cmf=1" : "";
        HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 0, "", $sTabHeaderSortAdd, false, false, false, [], 100, 1, $aColumnSort);


//---
//- Tabellen Daten
//---
        if ((is_countable($aWeaponStamm) ? count($aWeaponStamm) : 0) > 0)
        {
            foreach($aWeaponStamm AS $aDbEntry)							// Ueber alle Weapon Stammdaten
            {
                HtmlTrOpen();											// TR Open

                foreach ($aDbFields AS $sFn)							// Ueber alle DB Felder
                {
                    $nId			= $aDbEntry['ID'];					// Datensatz ID
                    $sStyle2		= "";								// Style Buffer
                    $bShow			= true;								// Daten anzeige
                    $nShowPmscId	= $nPmscId == 0 ? $aDbEntry['PmscID'] : $nPmscId;

                    if ($nZeile % 2 == 0)								// jede 2te Zeile
                        $sStyleFirst = "background-color:Gainsboro;";	// Background wechsel
                    else
                        $sStyleFirst = "background-color: #FFFFFF; ";	// Background wechsel

                    $sFn != "" ? $sText = $aDbEntry[$sFn] : "";			// Inhalt aus DB uebernehmen

                    switch ($sFn)										// Auswerten den Feldnamens
                    {
                        case "Status":
                            $sStyle2 = match ($aDbEntry['Status']) {
                                "0" => "background-color:#0000FF;color:#FFFFFF",
                                "1" => "background-color:#00FF00;",
                                "2" => "background-color:#FFFF00;",
                                "3" => "background-color:#FF0000;",
                                "4" => "background-color:#00FFFF;",
                                default => "background-color:Gainsboro;",
                            }; // switch

                            $sText = $aStatusOption[$aDbEntry['Status']];
                            break;

                        case "Details":
                            if ($nContrMissionF == 1)
                            {
                                if ((($aDbEntry['Status'] == 0) ||				// Pending ausschliessen
                                    ($aDbEntry['Status'] == 3)	||				// Negativ ausschliessen
                                    ($aDbEntry['Status'] == 4)))				// Expired ausschliessen
                                    $sText = "";
                                else
                                {
                                    echo "<script type='text/javascript'> var aWeaponStamm = ". json_encode($aWeaponStamm, JSON_THROW_ON_ERROR) ."; </script>";
                                    $sJs = "onclick=\"javascript:MissionSelectWeapon(this, '". $nId ."', '". $nContractId ."', '". (is_countable($aWeaponStamm) ? count($aWeaponStamm) : 0) ."', aWeaponStamm);\"";
                                    $sText = "<INPUT type='checkbox' name='Sel4MissionF' id='Sel4MissionF' value='' ". $sJs .">\n";
                                    $sStyle2 = "text-align:center;";
                                }
                            }
                            else
                            {
                                $sJs = "onclick=\"javascript:WeaponPerform('". $sOriginalFile ."', 'Details', '". $nMenuID ."', '". $nId ."', '". $nShowPmscId ."');\"";
                                $sText = "<input type='button' value='Details' class='button_border' ". $sJs .">\n";

                                if ($aDbEntry['Aktiv'] == 1)					// Nur wenn aktiv
                                {
                                    $sJs2 = "onclick=\"javascript:WeaponPerform('". $sOriginalFile ."', 'delete', '". $nMenuID ."', '". $nId ."', '0');\"";
                                    $sText .= "<input type='button' value='Delete' class='button_border' ". $sJs2 .">\n";
                                }
                            }
                            break;

                        default:										// Alles andere default
                            $sStyle2 = "";								// Style zuruecksetzen
                            break;
                    } // switch

                    $sStyle = $sStyleFirst . $sStyle2;					// Style festlegen

                    if ($bShow == true)									// Show Mode
                        HtmlMakeLabel($sText, "norm_text", $sStyle);	// Daten anzeigen
                } // foreach

                HtmlTrClose();
                $nZeile++;												// Zeilenzaehler erhoehen
            } // foraech
        }

        HtmlTabHeaderFoot();
    } // WeaponListenOut()


//---------------------------------------------------------------------------
//- Name		:	WeaponStammOut											-
//- Descript	:	Stammdaten der Weapons									-
//- Args		:	(array)	 $aBerechtigung			- Berechtigungsarray	-
//-					(int)	 $nBerID				- Berechtigungs ID		-
//-					(int) 	 $nMenuID				- Menue ID				-
//-					(string) $sName					- Name dieses Progs.	-
//-					(string) $sOriginalFile			- Dieses php file		-
//-					(int)	 $nPmscId				- PMSC ID				-
//-					(string) $sRoleID				- Role ID				-
//-					(string) $sMode					- Modus					-
//-					(int)	 $nAktivFilter			- De-/Aktiv Filter		-
//-					(string) $sDbOrder				- DB Sort				-
//-					(array)	 $aStatusOption			- Status Optionen		-
//-					(array)	 $aTmpArg				- Temp Arguments		-
//-					(array)	 $aPostData				- POST Daten			-
//-					(string) $sMsg					- Fehlertext			-
//- Ret-Values	:	keine (void)											-
//- created		:	11.10.2017 - B. Fischer									-
//- change		:	18.10.2017 - B. Fischer									-
//-						- JS:ajax_call_back() eingebunden					-
//-					20.10.2017 - B. Fischer									-
//-						- MRQ bekommt Pmsc Name in Details angezeigt		-
//-						- Approved by zugefuegt								-
//-					 6.11.2017 - B. Fischer									-
//-						- ADMIN Berechtigung auf bUpload umgestellt			-
//-					12.01.2018 - B. Fischer									-
//-						- EUC/OGCTL in EUC + OGCTL getrennt					-
//-					29.01.2018 - B. Fischer									-
//-						- NextInspection ausgeblendet (Kommentiert)			-
//-					16.02.2018 - B. Fischer									-
//-						- WeaponSet zugefuegt								-
//-					12.11.2019 - B. Fischer									-
//-						- Block Remark zugefuegt							-
//---------------------------------------------------------------------------

    function WeaponStammOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $nPmscId, $sRoleID, $sMode, $nDsId, $nAktivFilter, $sDbOrder, $aStatusOption, $aTmpArg, $aPostData, $sMsg)
    {
        $nAnzTabs1	  = 4;												// Anzahl Tabs Tabelle 1
        $nAnzTabs2	  = 8;												// Anzahl Tabs Tabelle 2
        $nAnzTabs3	  = 5;												// Anzahl Tabs Tabelle 3
        $nTabIndex	  = 0;												// Tabfeld Index
        $nDefIdx	  = 1;												// Default Index
        $nInputCols	  = 1;
        $bUpload	  = false;											// Upload
        $aWeaponStamm = [];										// Leeres Stammdaten Array
        $sPath 		  = "uploads/Client/". $nPmscId ."/WEAPONS/";		// Upload Pfad
        $sJsDatum	  = "onchange=\"javascript:CheckDatum(this.value, this, 0);\"";		// JS Datumspruefung
        $bReadOnly	  = ((($sRoleID == CLIENT_PMSC) || ($sRoleID == CLIENT_MRQ)) && (($sMode == "edit") || ($sMode == "new"))) ? false : true;

        if ((($sRoleID == CLIENT_PMSC) || ($sRoleID == CLIENT_MRQ)) &&
            ($aBerechtigung[$nBerID]['RW'] == 1) &&						// Schreibberechtigt
            ($bReadOnly == true))
            $bUpload = true;

        if ($nDsId > 0)													// Datensatz ID gegeben?
            $aWeaponStamm = GetWeaponStammdaten($nPmscId, $nDsId, $nAktivFilter, "", "", $sDbOrder);	// Stammdaten einlesen

        if (($sMode == "save") && ($sMsg != ""))						// Daten aus speichern
        {
            $sWeaponType						= SecureInput($aPostData['WeaponType']);
            $sSerialNo							= SecureInput($aPostData['SerialNo']);
            $sCalibre							= SecureInput($aPostData['Calibre']);
            $sFireTestLast						= SecureInput($aPostData['LastTestFire']);
            $sInspectionLast					= SecureInput($aPostData['LastInspection']);
            $sInspectionNext					= SecureInput($aPostData['NextInspection']);
            $sWeaponSet							= SecureInput($aPostData['WeaponSet']);
            $sPurchaseDocument					= SecureInput($aPostData['PurchaseDocument']);
            $sAP_ValidFrom						= SecureInput($aPostData['AP_ValidFrom']);
            $sAP_Until							= SecureInput($aPostData['AP_Until']);
            $sExportCertificate					= SecureInput($aPostData['ExportCertificate']);
            $sAE_ValidFrom						= SecureInput($aPostData['AE_ValidFrom']);
            $sAE_Until							= SecureInput($aPostData['AE_Until']);
            $sEUC								= SecureInput($aPostData['EUC']);
            $sAEU_ValidFrom						= SecureInput($aPostData['AEU_ValidFrom']);
            $sAEU_Until							= SecureInput($aPostData['AEU_Until']);
            $sOGCTL								= SecureInput($aPostData['OGCTL']);
            $sAOG_ValidFrom						= SecureInput($aPostData['AOG_ValidFrom']);
            $sAOG_Until							= SecureInput($aPostData['AOG_Until']);
            $sDecommissionCertificate			= SecureInput($aPostData['DecommissionCertificate']);
            $sAD_ValidFrom						= SecureInput($aPostData['AD_ValidFrom']);
            $sAD_Until							= SecureInput($aPostData['AD_Until']);
            $sSoldDestroyDoc					= SecureInput($aPostData['SoldDestroyedDoc']);
            $sSoldDestroyedDate					= SecureInput($aPostData['SoldDestroyedDate']);
            $nStatus							= SecureInput($aPostData['Status']);
            $sStatRemark						= SecureInput($aPostData['StatRemark']);
            $sPmscRemark						= SecureInput($aPostData['PmscRemark']);

            $nAP_By								= SecureInput($aPostData['AP_By']);
            $nAE_By								= SecureInput($aPostData['AE_By']);
            $nAEU_By							= SecureInput($aPostData['AEU_By']);
            $nAOG_By							= SecureInput($aPostData['AOG_By']);
            $nAD_By								= SecureInput($aPostData['AD_By']);
            $nSD_By								= SecureInput($aPostData['SD_By']);

            $nApproved_PurchaseDocument			= isset($aPostData['Approved_PurchaseDocument'])		? 1 : 0 ;
            $nApproved_ExportCertificate		= isset($aPostData['Approved_ExportCertificate'])		? 1 : 0 ;
            $nApproved_EUC						= isset($aPostData['Approved_EUC'])						? 1 : 0 ;
            $nApproved_OGCTL					= isset($aPostData['Approved_OGCTL'])					? 1 : 0 ;
            $nApproved_DecommissionCertificate	= isset($aPostData['Approved_DecommissionCertificate'])	? 1 : 0 ;
            $nApproved_SoldDestroy				= isset($aPostData['Approved_SoldDestroyed'])			? 1	: 0 ;
            $nAktiv  							= isset($aPostData['Aktiv']) 							? 1 : 0 ;
        }
        else															// Daten aus DB
        {
            $sWeaponType						= $aWeaponStamm[$nDefIdx]['WeaponType'];
            $sSerialNo							= $aWeaponStamm[$nDefIdx]['SerialNo'];
            $sCalibre							= $aWeaponStamm[$nDefIdx]['Calibre'];
            $sFireTestLast						= $aWeaponStamm[$nDefIdx]['FireTestLast'];
            $sInspectionLast					= $aWeaponStamm[$nDefIdx]['InspectionLast'];
            $sInspectionNext					= $aWeaponStamm[$nDefIdx]['InspectionNext'];
            $sWeaponSet							= $aWeaponStamm[$nDefIdx]['WeaponSet'];
            $sPurchaseDocument					= $aWeaponStamm[$nDefIdx]['PurchaseDocument'];
            $nApproved_PurchaseDocument			= $aWeaponStamm[$nDefIdx]['Approved_PurchaseDocument'];
            $nAP_By								= $aWeaponStamm[$nDefIdx]['AP_By'];
            $sAP_ValidFrom						= $aWeaponStamm[$nDefIdx]['ApValidFrom'];
            $sAP_Until							= $aWeaponStamm[$nDefIdx]['ApUntil'];
            $sExportCertificate					= $aWeaponStamm[$nDefIdx]['ExportCertificate'];
            $nApproved_ExportCertificate		= $aWeaponStamm[$nDefIdx]['Approved_ExportCertificate'];
            $nAE_By								= $aWeaponStamm[$nDefIdx]['AE_By'];
            $sAE_ValidFrom						= $aWeaponStamm[$nDefIdx]['AeValidFrom'];
            $sAE_Until							= $aWeaponStamm[$nDefIdx]['AeUntil'];
            $sEUC								= $aWeaponStamm[$nDefIdx]['EUC'];
            $nApproved_EUC						= $aWeaponStamm[$nDefIdx]['Approved_EUC'];
            $nAEU_By							= $aWeaponStamm[$nDefIdx]['AEU_By'];
            $sAEU_ValidFrom						= $aWeaponStamm[$nDefIdx]['AeuValidFrom'];
            $sAEU_Until							= $aWeaponStamm[$nDefIdx]['AeuUntil'];
            $sOGCTL								= $aWeaponStamm[$nDefIdx]['OGCTL'];
            $nApproved_OGCTL					= $aWeaponStamm[$nDefIdx]['Approved_OGCTL'];
            $nAOG_By							= $aWeaponStamm[$nDefIdx]['AOG_By'];
            $sAOG_ValidFrom						= $aWeaponStamm[$nDefIdx]['AogValidFrom'];
            $sAOG_Until							= $aWeaponStamm[$nDefIdx]['AogUntil'];
            $sDecommissionCertificate			= $aWeaponStamm[$nDefIdx]['DecommissionCertificate'];
            $nApproved_DecommissionCertificate	= $aWeaponStamm[$nDefIdx]['Approved_DecommissionCertificate'];
            $nAD_By								= $aWeaponStamm[$nDefIdx]['AD_By'];
            $sAD_ValidFrom						= $aWeaponStamm[$nDefIdx]['AdValidFrom'];
            $sAD_Until							= $aWeaponStamm[$nDefIdx]['AdUntil'];
            $sSoldDestroyedDate					= $aWeaponStamm[$nDefIdx]['SoldDestroyedDate'];
            $sSoldDestroyDoc					= $aWeaponStamm[$nDefIdx]['SoldDestroyDoc'];
            $nApproved_SoldDestroy				= $aWeaponStamm[$nDefIdx]['Approved_SoldDestroy'];
            $nSD_By								= $aWeaponStamm[$nDefIdx]['SD_By'];

            $nStatus							= $aWeaponStamm[$nDefIdx]['Status'];
            $sStatRemark						= $aWeaponStamm[$nDefIdx]['StatRemark'];
            $sPmscRemark						= $aWeaponStamm[$nDefIdx]['PmscRemark'];

            $nAktiv								= $aWeaponStamm[$nDefIdx]['Aktiv'];
        }

        HtmlSubTableStart($nAnzTabs1, "", "background-color:Gainsboro;border:0;", "", "", "", 0, 0, 35);		// Subtable
        HtmlEmptyTabColums($nAnzTabs1);									// Spalten formatieren
        HtmlMakeInputField("AktivFilter", "hidden", "", $nAktivFilter, true, "", "", "", 1);


//---
//- PMSC (Nur Anzeige fuer MRQ)
//---
        if ($sRoleID == CLIENT_MRQ)										// MRQ ?
        {
            HtmlTrOpen();												// TR Oeffnen
            HtmlMakeLabel("PMSC:", "text_norm or", ";", 2);				// Label
            HtmlMakeLabel(GetCompanyNameById($nPmscId), "text_bold or", ";", 2);		// Label
            HtmlLeerTd(($nAnzTabs1 - 4), "ohne_rahmen");				// Leere Tab Spalte
            HtmlTrClose();												// TR schliessen
        }


//---
//- Weapon
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("Weapon Type:", "text_norm or", ";", 2);			// Label
        HtmlMakeInputField("WeaponType", "text", "width_180px", $sWeaponType, $bReadOnly, "", "", "", 2, "class='or'");
        HtmlLeerTd(($nAnzTabs1 - 4), "ohne_rahmen");					// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen


//---
//- Serial No
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("Serial No:", "text_norm or", ";", 2);			// Label SN
        HtmlMakeInputField("Old_SN", "hidden", "", $sSerialNo, true, "", "", "", 1);	// Alten Wert merken
        HtmlMakeInputField("SerialNo", "text", "width_180px", $sSerialNo, $bReadOnly, "", "", "onChange=\"javascript:ajax_call_back('WeaponSN', this)\"", 2, "class='or'");
        HtmlLeerTd(($nAnzTabs1 - 4), "ohne_rahmen");					// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen


//---
//- Calibre
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("Calibre:", "text_norm or", ";", 2);				// Label SN
        HtmlMakeInputField("Calibre", "text", "width_70px", $sCalibre, $bReadOnly, "", "", "", 2, "class='or'");
        HtmlLeerTd(($nAnzTabs1 - 4), "ohne_rahmen");					// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen


//---
//- Last Fire Test
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("Last Test Fire:", "text_norm or", ";", 2);		// Label SN
        HtmlMakeInputField("LastTestFire", "text", "width_80px", $sFireTestLast, $bReadOnly, "", "", "onchange=\"javascript:WeaponCheckDatum(this.value, this, 1, 0);\"", 2, "class='or'");
        HtmlLeerTd(($nAnzTabs1 - 4), "ohne_rahmen");					// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen


//---
//- Last Inspection
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("Last Inspection:", "text_norm or", ";", 2);		// Label SN
        HtmlMakeInputField("LastInspection", "text", "width_80px", $sInspectionLast, $bReadOnly, "", "", "onchange=\"javascript:WeaponCheckDatum(this.value, this, 1, 0);\"", 2, "class='or'");
        HtmlLeerTd(($nAnzTabs1 - 4), "ohne_rahmen");					// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen


//---
//- Weapon Set
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("Weapon Set:", "text_norm or", ";", 2);			// Label SN
        HtmlMakeInputField("WeaponSet", "text", "width_180px", $sWeaponSet, $bReadOnly, "", "", "", 2, "class='or'");
        HtmlLeerTd(($nAnzTabs1 - 4), "ohne_rahmen");					// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen


//---
//- Tab2
//---
        HtmlSubTableEnd();												// Subtable schliessen
        HTMLSpaceline("or", $nAnzTabs1, 0, 10);							// Leerzeile
        HtmlSubTableStart($nAnzTabs2, "", "background-color:Gainsboro;border:0;", "", "", "", 0, 0, 80);	// Subtable
        HtmlEmptyTabColums($nAnzTabs2);									// Spalten formatieren

//---
//- Headline
//---
        HtmlTrOpen();
        echo "<TH class='tabheader' style='vertical-align:top;' colspan='3'> &nbsp; </TH>\n";
        echo "<TH class='tabheader' style='vertical-align:top;'> valid from </TH>\n";
        echo "<TH class='tabheader' style='vertical-align:top;'> until </TH>\n";
        echo "<TH class='tabheader' style='vertical-align:top;'> approved </TH>\n";
        echo "<TH class='tabheader' style='vertical-align:top;'> approved by</TH>\n";
        echo "<TH class='tabheader' style='vertical-align:top;'> &nbsp; </TH>\n";
        HtmlTrClose();


//---
//- Document - Purchase
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("Purchase Document:", "text_norm or", ";", 2);	// Label SN
        HtmlMakeInputField("PurchaseDocument", "hidden", "", $sPurchaseDocument, true, "", "", "", 1);
        HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $sPurchaseDocument, 15, 15, $nPmscId), "width_70px ohne_rahmen text_norm", "text-align:center;", 1);
        HtmlMakeInputField("AP_ValidFrom",	"text", "width_80px", $sAP_ValidFrom, $bReadOnly, "", "", "onchange=\"javascript:WeaponCheckDatum(this.value, this, 1, 0);\"", 1, "class='or'");
        HtmlMakeInputField("AP_Until",		"text", "width_80px", $sAP_Until, $bReadOnly, "", "", "onchange=\"javascript:WeaponCheckDatum(this.value, this, 0, 1);\"", 1, "class='or'");

        if (($bReadOnly == true) ||										// Lese Modus
            ($sRoleID != CLIENT_MRQ))									// Nicht MRQ
        {
            $sText_AP = $nApproved_PurchaseDocument ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
            HtmlMakeLabel($sText_AP, "ohne_rahmen text_norm", "text-align:center;", 1);
        }
        else 															// MRQ + Schreibmodus
        {
            $bChk_AP = $nApproved_PurchaseDocument == 1 ? " checked " : "";
            HtmlMakeInputField("Approved_PurchaseDocument", "checkbox", "width_70px", $nApproved_PurchaseDocument, 	$bReadOnly, "", $bChk_AP, "", 1, "class='or text_norm width_70px' style='text-align:center;'");
        }

        HtmlMakeLabel(GetUserNameById($nAP_By), "ohne_rahmen text_norm", "text-align:center;", 1);
        $sJs = "onclick=\"javascript:WeaponOpenUpload('". $nMenuID ."','PurchaseDocument', '". $nDsId ."', '". $sOriginalFile ."', '". $nPmscId ."');\"";

        if ($bUpload == true)
            HtmlMakeInputField("PurchaseDocument_Upload", "button", "button_border width_60px", "Upload", true, "", "", $sJs, 1, "class='or width_60px'");
        else
            HtmlLeerTd(1, "ohne_rahmen width_12px");					// Leeres Feld anzeigen

        HtmlLeerTd(($nAnzTabs2 - 8), "ohne_rahmen");					// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen


//---
//- Document - Export Certificate
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("Export Certificate:", "text_norm or", ";", 2);	// Label SN
        HtmlMakeInputField("ExportCertificate", "hidden", "", $sExportCertificate, true, "", "", "", 1);
        HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $sExportCertificate, 15, 15, $nPmscId), "width_70px ohne_rahmen text_norm", "text-align:center;", 1);
        HtmlMakeInputField("AE_ValidFrom",	"text", "width_80px", $sAE_ValidFrom, $bReadOnly, "", "", "onchange=\"javascript:WeaponCheckDatum(this.value, this, 1, 0);\"", 1, "class='or'");
        HtmlMakeInputField("AE_Until",		"text", "width_80px", $sAE_Until, $bReadOnly, "", "", "onchange=\"javascript:WeaponCheckDatum(this.value, this, 0, 1);\"", 1, "class='or'");

        if (($bReadOnly == true) ||										// Lese Modus
            ($sRoleID != CLIENT_MRQ))									// Nicht MRQ
        {
            $sText_AE = $nApproved_ExportCertificate ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
            HtmlMakeLabel($sText_AE, "ohne_rahmen text_norm", "text-align:center;", 1);
        }
        else 															// MRQ + Schreibmodus
        {
            $bChk_AE = $nApproved_ExportCertificate == 1 ? " checked " : "";
            HtmlMakeInputField("Approved_ExportCertificate", "checkbox", "width_70px", $nApproved_ExportCertificate, $bReadOnly, "", $bChk_AE, "", 1, "class='or text_norm width_70px' style='text-align:center;'");
        }

        HtmlMakeLabel(GetUserNameById($nAE_By), "ohne_rahmen text_norm", "text-align:center;", 1);
        $sJs = "onclick=\"javascript:WeaponOpenUpload('". $nMenuID ."','ExportCertificate', '". $nDsId ."', '". $sOriginalFile ."', '". $nPmscId ."');\"";

        if ($bUpload == true)
            HtmlMakeInputField("ExportCertificate_Upload", "button", "button_border width_60px", "Upload", true, "", "", $sJs, 1, "class='or width_60px'");
        else
            HtmlLeerTd(1, "ohne_rahmen width_12px");					// Leeres Feld anzeigen

        HtmlLeerTd(($nAnzTabs2 - 8), "ohne_rahmen");					// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen


//---
//- Document - EUC
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("EUC:", "text_norm or", ";", 2);					// Label SN
        HtmlMakeInputField("EUC", "hidden", "", $sEUC, true, "", "", "", 1);
        HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $sEUC, 15, 15, $nPmscId), "width_70px ohne_rahmen text_norm", "text-align:center;", 1);
        HtmlMakeInputField("AEU_ValidFrom",	"text", "width_80px", $sAEU_ValidFrom, $bReadOnly, "", "", "onchange=\"javascript:WeaponCheckDatum(this.value, this, 1, 0);\"", 1, "class='or'");
        HtmlMakeInputField("AEU_Until",		"text", "width_80px", $sAEU_Until, $bReadOnly, "", "", "onchange=\"javascript:WeaponCheckDatum(this.value, this, 0, 1);\"", 1, "class='or'");

        if (($bReadOnly == true) ||										// Lese Modus
            ($sRoleID != CLIENT_MRQ))									// Nicht MRQ
        {
            $sText_AEU = $nApproved_EUC ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
            HtmlMakeLabel($sText_AEU, "ohne_rahmen text_norm", "text-align:center;", 1);
        }
        else															// MRQ + Schreibmodus
        {
            $bChk_AEU = $nApproved_EUC == 1 ? " checked " : "";
            HtmlMakeInputField("Approved_EUC", "checkbox", "width_70px", $nApproved_EUC, $bReadOnly, "", $bChk_AEU, "", 1, "class='or text_norm width_70px' style='text-align:center;'");
        }

        HtmlMakeLabel(GetUserNameById($nAEU_By), "ohne_rahmen text_norm", "text-align:center;", 1);
        $sJs = "onclick=\"javascript:WeaponOpenUpload('". $nMenuID ."','EUC', '". $nDsId ."', '". $sOriginalFile ."', '". $nPmscId ."');\"";

        if ($bUpload == true)
            HtmlMakeInputField("EUC_Upload", "button", "button_border width_60px", "Upload", true, "", "", $sJs, 1, "class='or width_60px'");
        else
            HtmlLeerTd(1, "ohne_rahmen width_12px");					// Leeres Feld anzeigen

        HtmlLeerTd(($nAnzTabs2 - 8), "ohne_rahmen");					// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen


//---
//- Document - OGCTL
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("OGTCL:", "text_norm or", ";", 2);				// Label SN
        HtmlMakeInputField("OGCTL", "hidden", "", $sOGCTL, true, "", "", "", 1);
        HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $sOGCTL, 15, 15, $nPmscId), "width_70px ohne_rahmen text_norm", "text-align:center;", 1);
        HtmlMakeInputField("AOG_ValidFrom",	"text", "width_80px", $sAOG_ValidFrom, $bReadOnly, "", "", "onchange=\"javascript:WeaponCheckDatum(this.value, this, 1, 0);\"", 1, "class='or'");
        HtmlMakeInputField("AOG_Until",		"text", "width_80px", $sAOG_Until, $bReadOnly, "", "", "onchange=\"javascript:WeaponCheckDatum(this.value, this, 0, 1);\"", 1, "class='or'");

        if (($bReadOnly == true) ||										// Lese Modus
            ($sRoleID != CLIENT_MRQ))									// Nicht MRQ
        {
            $sText_AOG = $nApproved_OGCTL ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
            HtmlMakeLabel($sText_AOG, "ohne_rahmen text_norm", "text-align:center;", 1);
        }
        else															// MRQ + Schreibmodus
        {
            $bChk_AOG = $nApproved_OGCTL == 1 ? " checked " : "";
            HtmlMakeInputField("Approved_OGCTL", "checkbox", "width_70px", $nApproved_OGCTL, $bReadOnly, "", $bChk_AOG, "", 1, "class='or text_norm width_70px' style='text-align:center;'");
        }

        HtmlMakeLabel(GetUserNameById($nAOG_By), "ohne_rahmen text_norm", "text-align:center;", 1);
        $sJs = "onclick=\"javascript:WeaponOpenUpload('". $nMenuID ."','OGCTL', '". $nDsId ."', '". $sOriginalFile ."', '". $nPmscId ."');\"";

        if ($bUpload == true)
            HtmlMakeInputField("OGCTL_Upload", "button", "button_border width_60px", "Upload", true, "", "", $sJs, 1, "class='or width_60px'");
        else
            HtmlLeerTd(1, "ohne_rahmen width_12px");					// Leeres Feld anzeigen

        HtmlLeerTd(($nAnzTabs2 - 8), "ohne_rahmen");					// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen


//---
//- Document - Decommission Certificate
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("Decommission Certificate:", "text_norm or", ";", 2);	// Label SN
        HtmlMakeInputField("DecommissionCertificate", "hidden", "", $sDecommissionCertificate, true, "", "", "", 1);
        HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $sDecommissionCertificate, 15, 15, $nPmscId), "width_70px ohne_rahmen text_norm", "text-align:center;", 1);
        HtmlMakeInputField("AD_ValidFrom",	"text", "width_80px", $sAD_ValidFrom, $bReadOnly, "", "", "onchange=\"javascript:WeaponCheckDatum(this.value, this, 1, 0);\"", 1, "class='or'");
        HtmlMakeInputField("AD_Until",		"text", "width_80px", $sAD_Until, $bReadOnly, "", "", "onchange=\"javascript:WeaponCheckDatum(this.value, this, 0, 1);\"", 1, "class='or'");

        if (($bReadOnly == true) ||										// Lese Modus
            ($sRoleID != CLIENT_MRQ))									// Nicht MRQ
        {
            $sText_AD = $nApproved_DecommissionCertificate ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
            HtmlMakeLabel($sText_AD, "ohne_rahmen text_norm", "text-align:center;", 1);
        }
        else 															// MRQ + Schreibmodus
        {
            $bChk_AD = $nApproved_DecommissionCertificate == 1 ? " checked " : "";
            HtmlMakeInputField("Approved_DecommissionCertificate", "checkbox", "width_70px", $nApproved_DecommissionCertificate, $bReadOnly, "", $bChk_AD, "", 1, "class='or text_norm width_70px' style='text-align:center;'");
        }

        HtmlMakeLabel(GetUserNameById($nAD_By), "ohne_rahmen text_norm", "text-align:center;", 1);
        $sJs = "onclick=\"javascript:WeaponOpenUpload('". $nMenuID ."','DecommissionCertificate', '". $nDsId ."', '". $sOriginalFile ."', '". $nPmscId ."');\"";

        if ($bUpload == true)
            HtmlMakeInputField("DecommissionCertificate_Upload", "button", "button_border width_60px", "Upload", true, "", "", $sJs, 1, "class='or width_60px'");
        else
            HtmlLeerTd(1, "ohne_rahmen width_12px");					// Leeres Feld anzeigen

        HtmlLeerTd(($nAnzTabs2 - 8), "ohne_rahmen");					// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen


//---
//- Sold / Destroyed
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("Sold / Decommissioned:", "text_norm or", ";", 2); // Label SN
        HtmlMakeInputField("SoldDestroyedDoc", "hidden", "", $sSoldDestroyDoc, true, "", "", "", 1);
        HtmlMakeLabel(GetExtensionSymbol($nMenuID, $sPath, $sSoldDestroyDoc, 15, 15, $nPmscId), "width_70px ohne_rahmen text_norm", "text-align:center;");
        HtmlMakeInputField("SoldDestroyedDate", "text", "width_80px", $sSoldDestroyedDate, $bReadOnly, "", "", "onchange=\"javascript:WeaponCheckDatum(this.value, this, 1, 0);\"", 1, "class='or'");
        HtmlLeerTd(1, "ohne_rahmen");									// Leere Tab Spalte

        if (($bReadOnly == true) ||										// Lese Modus
            ($sRoleID != CLIENT_MRQ))									// Nicht MRQ
        {
            $sText_SD = $nApproved_SoldDestroy ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
            HtmlMakeLabel($sText_SD, "ohne_rahmen text_norm", "text-align:center;", 1);
        }
        else															// MRQ + Schreibmodus
        {
            $bChk_SD = $nApproved_SoldDestroy == 1 ? " checked " : "";
            HtmlMakeInputField("Approved_SoldDestroyed", "checkbox", "width_70px", $nApproved_SoldDestroy, $bReadOnly, "", $bChk_SD, "", 1, "class='or text_norm width_70px' style='text-align:center;'");
        }

        HtmlMakeLabel(GetUserNameById($nSD_By), "ohne_rahmen text_norm", "text-align:center;", 1);
        $sJs = "onclick=\"javascript:WeaponOpenUpload('". $nMenuID ."','SoldDestroyDoc', '". $nDsId ."', '". $sOriginalFile ."', '". $nPmscId ."');\"";

        if ($bUpload == true)
            HtmlMakeInputField("SoldDestroyed_Upload", "button", "button_border width_60px", "Upload", true, "", "", $sJs, 1, "class='or width_60px'");
        else
            HtmlLeerTd(1, "ohne_rahmen width_12px");					// Leeres Feld anzeigen

        HtmlLeerTd(($nAnzTabs2 - 8), "ohne_rahmen");					// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen
        HtmlSubTableEnd();												// Subtable schliessen


//---
//- Tab3
//---
        HTMLSpaceline("or", $nAnzTabs3, 0, 10);							// Leerzeile
        HtmlSubTableStart($nAnzTabs3, "", "background-color:Gainsboro;border:0;", "", "", "", 0, 0, 45);		// Subtable
        HtmlEmptyTabColums($nAnzTabs3);									// Spalten formatieren


//---
//- Status
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("Status:", "text_norm or", ";", 2);				// Label SN
        SetStatusDropdownBox($aBerechtigung, $nBerID, $nStatus, $bReadOnly, $aStatusOption, $sMode);
        HtmlLeerTd(($nAnzTabs3 - 3), "ohne_rahmen");					// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen


//---
//- Remark
//---
        $bNurLesen = true;												// Nur Lesen / ON

        if ($sRoleID == CLIENT_MRQ)										// Nur MRQ
            $bNurLesen = $bReadOnly;									// Lese-/Schreibberechtigung uebernehmen

        if (($sRoleID == CLIENT_PMSC) &&								// PMSC
            (($nStatus != 2) &&
                ($nStatus != 3)))											// bekommt nur concerns angezeigt
        {
            HtmlMakeInputField("StatRemark", "hidden", "", $sStatRemark, true, "", "", "", 3);
        }
        else
        {
            HtmlTrOpen();												// TR Oeffnen
            HtmlMakeLabel("Status Remark:", "text_norm or", ";", 2);	// Label SN
            HtmlMakeInputField("StatRemark", "text", "width_330px", $sStatRemark, $bNurLesen, "", "", "", 3, "class='or width_330px'");
            HtmlTrClose();												// TR schliessen
        }

        $bNurLesen = true;												// Nur Lesen / ON

        if (($sRoleID == CLIENT_MRQ) ||									// MRQ
            (($sRoleID == CLIENT_PMSC) &&								// PMSC
                (($nStatus == 2) ||											// darf concerns sehen + schreiben
                    ($nStatus == 3))))
        {
            if ($sRoleID == CLIENT_PMSC)								// Nur MRQ
                $bNurLesen = $bReadOnly;								// Lese-/Schreibberechtigung uebernehmen

            HtmlTrOpen();												// TR Oeffnen
            HtmlMakeLabel("PMSC Remark:", "text_norm or", ";", 2);		// Label SN
            HtmlMakeInputField("PmscRemark", "text", "width_330px", $sPmscRemark, $bNurLesen, "", "", "", 3, "class='or width_330px'");
            HtmlTrClose();												// TR schliessen
        }
        else
            HtmlMakeInputField("PmscRemark", "hidden", "", $sPmscRemark, true, "", "", "", 3);


//---
//- Aktiv
//---
        HtmlTrOpen();													// TR Oeffnen
        HtmlMakeLabel("Activ:", "text_norm or", ";", 2);				// Label SN

        if ($bReadOnly == true)
        {
            $sText = $nAktiv ? "<img src=\"images/ok.jpg\" border='0'>" : "<img src=\"images/nok.jpg\" border='0'>";
            HtmlMakeLabel($sText, "ohne_rahmen text_norm", "text-align:center;");
        }
        else
        {
            $bChk = $nAktiv == 1 ? " checked " : "";
            HtmlMakeInputField("Aktiv", "checkbox", "width_70px", $nAktiv, $bReadOnly, "", $bChk, "", 1, "class='ohne_rahmen width_70px'");
        }

        HtmlLeerTd(($nAnzTabs3 - 3), "ohne_rahmen");						// Leere Tab Spalte
        HtmlTrClose();													// TR schliessen



        HtmlSubTableEnd();												// Subtable schliessen
    } // WeaponStammOut()



//---------------------------------------------------------------------------
//- Name		:	DeaktivateWeapon										-
//- Descript	:	Weapon aktivieren / deaktivieren						-
//- Args		:	(int)	 $sDsId			- Datensatz (PCASP) ID			-
//-					(int)	 $nWay			- Aktivieren / Deaktivieren		-
//-					(array)	 $aPostData		- POST Daten					-
//- Ret-Values	:	keine (void)											-
//- created		:	12.10.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function DeaktivateWeapon($sDsId, $nWay, $aPostData)
    {
        global $bSqlExecAUS;											// Globaler Schalter fuer Speichern

        //ProtocN("Weapons: sDsId", $sDsId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == true)
        {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            DebugArray($aPostData);										// Debugausgabe des Arrays
        }

        $sSqlRemWeapon = 	"	UPDATE		Weapons
							SET			Aktiv = ". $nWay ."
							WHERE		ID = ". $sDsId ."
					;";
        //ProtocN("Weapons: sSqlRemPcasp", $sSqlRemPcasp, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false)										// Speichern aktiviert ?
        {
            $db 		= new db();
            $aDbResult	= $db->execute($sSqlRemWeapon);
            unset($db);

            if ($aDbResult == false)									// Query fehler
            {
                ProtocN("Weapons - PcaspStammSave: Problems occurred when saving", $sSqlRemWeapon, false, __FUNCTION__, __LINE__, "Err.log");
            }
        }
        else
            ProtocN("Weapons: sSqlRemWeapon", $sSqlRemWeapon, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
    } // DeaktivateWeapon()


//---------------------------------------------------------------------------
//- Name		:	GetApprovedDestroyed									-
//- Descript	:	Destroyed Approved Flag einer Waffe aus DB lesen		-
//- Args		:	(int)	 $nDsId					- Datensatz ID			-
//- Ret-Values	:	(int)	 $nApprovedDestroyed	- Approved Flag			-
//- created		:	18.10.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetApprovedDestroyed($nDsId)
    {
        $nApprovedDestroyed = 0;
        if(is_int($nDsId) > 0) {
            $sSql = "	SELECT		Approved_SoldDestroy
				FROM		Weapons
				WHERE		ID = ".$nDsId."
			;";
            //ProtocN("Weapons: sSql",  $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $db = new db();
            $aDbData = $db->GetSqlValue($sSql, $nApprovedDestroyed);
            unset($db);

            return $nApprovedDestroyed;
        }
        return $nApprovedDestroyed;
    } // GetApprovedDestroyed()


//---------------------------------------------------------------------------
//- Name		:	GetOldApproved											-
//- Descript	:	Aktuellen Approved Status aus DB laden					-
//- Args		:	(int)	 $nDsId					- Datensatz ID			-
//- Ret-Values	:	(int)	 $nOldApproved			- Approved Status		-
//- created		:	20.10.2017 - B. Fischer									-
//- change		:	12.01.2018 - B. Fischer									-
//-						- Approved_EUC_OGCTL  aufgeteilt in EUC + OGCTL		-
//---------------------------------------------------------------------------

    function GetOldApproved($nDsId)
    {
        $sSql = "	SELECT		Approved_PurchaseDocument
				, Approved_ExportCertificate
				, Approved_EUC
				, Approved_OGCTL
				, Approved_DecommissionCertificate
				, Approved_SoldDestroy
				FROM		Weapons
				WHERE		ID = ". $nDsId ."
			;";
        //ProtocN("Weapons: sSql",  $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db  					= new db();
        $aOldApproved	= $db->GetDBAssoc($sSql);
        unset($db);

        return $aOldApproved;
    } // GetOldApproved()


//---------------------------------------------------------------------------
//- Name		:	GetWeaponAktivStatus									-
//- Descript	:	Aktivstatus einer Waffe aus DB lesen					-
//- Args		:	(int)	 $nDsId					- Datensatz ID			-
//- Ret-Values	:	(int)	 $nAktivStatus			- Aktiv Status			-
//- created		:	18.10.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetWeaponAktivStatus($sDsId)
    {
        $nAktivStatus = 0;

        if(is_int($sDsId) > 0) {
            var_dump('df'); exit;

            $sSql = "	SELECT		Aktiv
				FROM		Weapons
				WHERE		ID = ".$sDsId."
			;";
            //ProtocN("Weapons: sSql",  $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $db = new db();
            $aDbData = $db->GetSqlValue($sSql, $nAktivStatus);
            unset($db);

            return $nAktivStatus;

        }

        return $nAktivStatus;
    } // GetWeaponAktivStatus()


//---------------------------------------------------------------------------
//- Name		:	GetWeaponStammdaten										-
//- Descript	:	Weapon Stammdaten aus DB lesen							-
//- Args		:	(int)	 $nPmscId			- PMSC ID					-
//-					(int)	 $nDsId				- Datensatz ID				-
//-					(int)	 $nAktiv			- De-/Aktiv Filter			-
//-					(string) $sSearchText		- Search Text				-
//-					(int)	 $nSearchInType		- Such Typ					-
//-					(string) $sDbOrder			- Sortierung				-
//- Ret-Values	:	(array) $aWeaponsStamm		- Stammdaten aus DB			-
//- created		:	11.10.2017 - B. Fischer									-
//- change		:	12.01.2018 - B. Fischer									-
//-						- Approved_EUC_OGCTL  aufgeteilt in EUC + OGCTL		-
//-					16.02.2018 - B. Fischer									-
//-						- $sSearchText + $nSearchInType zugefuegt fuer		-
//-								Volltextsuche								-
//-						- GetWhereAdd()	eingebunden							-
//---------------------------------------------------------------------------

    function GetWeaponStammdaten($nPmscId, $nDsId = 0, $nAktiv = 1, $sSearchText = "", $nSearchInType = 0, $sDbOrder = "")
    {
        $bSeach4Text = true;

        if (($nPmscId > 0) && ($nDsId > 0))
        {
            $sWhere = "WHERE w.PmscID = ". $nPmscId ."
						 AND w.ID = ". $nDsId ."";
        }
        elseif (($nPmscId > 0) && ($nDsId == 0))
        {
            $sWhere = "WHERE w.PmscID = ". $nPmscId ."";
        }
        elseif (($nPmscId == 0) && ($nDsId > 0))
        {
            $sWhere = "WHERE w.ID = ". $nDsId ."";
        }
        elseif (($nPmscId == 0) && ($sSearchText != ""))
        {
            $sWhere = GetWhereAdd($sSearchText, $nSearchInType, "WHERE");
            $bSeach4Text = false;
        }
        else
            return [];

        $sWhereAdd = $nAktiv < 2 ? " AND w.Aktiv = ". $nAktiv ." " : "";

        if ($bSeach4Text == true)
            $sWhereAdd .= GetWhereAdd($sSearchText, $nSearchInType, "AND");

        $sSql = "	SELECT		w.*
							, DATE_FORMAT(w.LastFireTest, 	'%d.%m.%Y')		AS	FireTestLast
							, DATE_FORMAT(w.LastInspection,	'%d.%m.%Y')		AS	InspectionLast
							, DATE_FORMAT(w.NextInspection,	'%d.%m.%Y')		AS	InspectionNext
							, DATE_FORMAT(w.Sold_Destroyed,	'%d.%m.%Y')		AS	SoldDestroyedDate
							, DATE_FORMAT(w.AP_ValidFrom,	'%d.%m.%Y')		AS	ApValidFrom
							, DATE_FORMAT(w.AP_Until,		'%d.%m.%Y')		AS	ApUntil
							, DATE_FORMAT(w.AE_ValidFrom,	'%d.%m.%Y')		AS	AeValidFrom
							, DATE_FORMAT(w.AE_Until,		'%d.%m.%Y')		AS	AeUntil
							, DATE_FORMAT(w.AEU_ValidFrom,	'%d.%m.%Y')		AS	AeuValidFrom
							, DATE_FORMAT(w.AEU_Until,		'%d.%m.%Y')		AS	AeuUntil
							, DATE_FORMAT(w.AOG_ValidFrom,	'%d.%m.%Y')		AS	AogValidFrom
							, DATE_FORMAT(w.AOG_Until,		'%d.%m.%Y')		AS	AogUntil
							, DATE_FORMAT(w.AD_ValidFrom,	'%d.%m.%Y')		AS	AdValidFrom
							, DATE_FORMAT(w.AD_Until,		'%d.%m.%Y')		AS	AdUntil
							,c.Name											AS	PMSC

				FROM 		Weapons			AS	w
				LEFT JOIN	lov_clients		AS	c	ON	c.ID = w.PmscID
				". $sWhere ."
				". $sWhereAdd ."
				ORDER BY	". $sDbOrder ."
			;";
        //ProtocN("Weapons: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db  			= new db();
        $aWeaponsStamm	= $db->GetDBAssoc($sSql);
        unset($db);

        return $aWeaponsStamm;
    } // GetWeaponStammdaten()


//---------------------------------------------------------------------------
//- Name		:	GetWhereAdd												-
//- Descript	:	Where fuer DB Suche										-
//- Args		:	(string) $sSearchText		- Search Text				-
//-					(int)	 $nSearchInType		- Such Typ					-
//-					(string) $sType				- Type WHERE / AND			-
//- Ret-Values	:	(string) $sWhereAdd			- Where String				-
//- created		:	16.02.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetWhereAdd($sSearchText, $nSearchInType, $sType)
    {
        $sWhereAdd = "";

        match ($nSearchInType) {
            0 => $sWhereAdd .= ltrim((string) $sSearchText) != "" 	? " ". $sType ." w.SerialNo LIKE '%". $sSearchText ."%'" 	: "",
            1 => $sWhereAdd .= ltrim((string) $sSearchText) != "" 	? " ". $sType ." w.WeaponType LIKE '%". $sSearchText ."%'" 	: "",
            2 => $sWhereAdd .= ltrim((string) $sSearchText) != "" 	? " ". $sType ." w.WeaponSet LIKE '%". $sSearchText ."%'" 	: "",
            default => $sWhereAdd,
        }; // switch

        return $sWhereAdd;
    } // GetWhereAdd()

//---------------------------------------------------------------------------
//- Name		:	SelectPMSC												-
//- Descript	:	HTML Selectionsbox (DropDown) PMSC						-
//- Args		:	(int) 	 $nMenuID			- Menue ID					-
//-					(int) 	 $nPmscID			- PMSC ID					-
//-					(string) $sOriginalFile		- Dieses php file			-
//- Ret-Values	:	keine (void)											-
//- created		:	11.10.2017 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function SelectPMSC($nMenuID, $nPmscID, $sOriginalFile)
    {
        $sSql	= 	"	SELECT		*
					FROM		lov_clients
					WHERE		role = '" . CLIENT_PMSC . "'
								AND deleted IS NULL
								AND activated IS NOT NULL
					ORDER BY	Name
				;";
        //ProtocN("Weapons: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db  	= new db();
        $aPmsc	= $db->GetDBAssoc($sSql);
        unset($db);
        //DebugArray($aPmsc, "Weapons - ". __FUNCTION__ ." - ". __LINE__ ." - aPmsc", DEBUG_LOGFILE);	// Debugausgabe des Arrays

        echo "<TD colspan='2' class='norm_text ohne_rahmen'>PMSC:\n";
        echo "<SELECT name='p' id='p'>\n";
        echo "<OPTION value='0'> </OPTION>\n";

        foreach ($aPmsc AS $aPmscEntry)
        {
            $nPmscID == $aPmscEntry['ID'] ? $sSelect = " selected" : $sSelect = "";
            echo "<OPTION value='". $aPmscEntry['ID'] ."' ". $sSelect .">". $aPmscEntry['Name'] ."</OPTION>\n";
        } // foreach

        echo "</SELECT>\n";
        echo "</TD>\n";
    } // SelectPMSC()


//---------------------------------------------------------------------------
//- Name		:	SelectWeaponsFilter										-
//- Descript	:	HTML Selectionsbox (DropDown) PMSC						-
//- Args		:	(int) 	 $nMenuID			- Menue ID					-
//-					(int) 	 $nPmscID			- PMSC ID					-
//-					(string) $sOriginalFile		- Dieses php file			-
//-					(int)	 $nAktivFilter		- De-/Aktiv Filter			-
//-					(string) $sSearchText		- Suchtext					-
//-					(int)	 $nSearchInType		- Suchtyp (Volltextsuche)	-
//- Ret-Values	:	keine (void)											-
//- created		:	16.02.2018 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

    function SelectWeaponsFilter($nMenuID, $nPmscID, $sOriginalFile, $nAktivFilter, $sSearchText, $nSearchInType)
    {
//---
//- Aktiv Filter
//---
        $aAktivStatus = ["deleted", "activ", "all"];

        echo "<TD colspan='2' class='norm_text or width_240px'> Weapon Status:\n";
        echo "<SELECT name='AktivFilter' id='AktivFilter'>\n";

        foreach ($aAktivStatus AS $nKey => $aAktivStatusEntry)
        {
            $nAktivFilter == $nKey ? $sSelect = " selected" : $sSelect = "";
            echo "<OPTION value='". $nKey ."' ". $sSelect .">". $aAktivStatusEntry ."</OPTION>\n";
        } // foreach

        echo "</SELECT>\n";
        echo "</TD>\n";


//---
//- Textsuche
//---
        HtmlMakeLabel("Search:", "text_norm ohne_rahmen", "text-align:right;", 2);
        HtmlMakeInputField("sc", "text", "width_180px", $sSearchText, false, "", "", "onkeydown=\"javascript:return KeyCheck(event);\"", 2, "class='ohne_rahmen width_180px'");

        $aInTapType = ["Serial No", "Weapon Type", "Weapon Set"];	// Filterarray

        echo "<TD colspan='2' class='norm_text or width_240px'>\n";
        echo " in <SELECT class='mr bw' name='it' id='it'>\n";

        foreach ($aInTapType AS $nKey => $aInTapTypeEntry)
        {
            $nSearchInType == $nKey ? $sSelect = "selected" : $sSelect = "";
            echo "<OPTION value=". $nKey ." ". $sSelect ."> ". $aInTapTypeEntry ." </OPTION>\n";
        } // foreach

        echo "</SELECT>\n";
        echo "</TD>\n";


//---
//- Button
//---
        HtmlMakeInputField("SelPmsc", "button", "button_border", "select", true, "", "", "onclick=\"javascript:PmscSelect('". $nMenuID ."', '". $sOriginalFile ."');\"", 1, "class='ohne_rahmen'");
    } // SelectWeaponsFilter()


//---------------------------------------------------------------------------
//- Name		:	SetStatusDropdownBox									-
//- Descript	:	Erzeugen einer Dropdownbox								-
//- Args		:	(array)	 $aBerechtigung			- Berechtigungsarray	-
//-					(int)	 $nBerID				- Berechtigungs ID		-
//-					(array)	 $nWeaponStammStatus	- Status				-
//-					(bool)	 $bReadOnly				- Schreibmodus			-
//-					(array)	 $aStatusOption			- Status Optionen		-
//-					(string) $sMode					- Modus					-
//- Ret-Values	:	keine (void)											-
//- created		:	16.10.2017 - B. Fischer									-
//- change		:	 6.11.2017 - B. Fischer									-
//-						- Berechtigung geaendert. Gruppe MRQ darf aendern	-
//---------------------------------------------------------------------------

    function SetStatusDropdownBox($aBerechtigung, $nBerID, $nWeaponStammStatus, $bReadOnly, $aStatusOption, $sMode)
    {
        $sRoleID = null;
        $sStyle	 = "";													$sStyle = match ($nWeaponStammStatus) {
            "0" => "background-color:#0000FF;color:#FFFFFF",
            "1" => "background-color:#00FF00;",
            "2" => "background-color:#FFFF00;",
            "3" => "background-color:#FF0000;",
            "4" => "background-color:#00FFFF;",
            default => "background-color:Gainsboro;",
        }; // switch


        if (((strtoupper((string) GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "ADMIN") ||
                (strtoupper((string) GetGroupByUserId($aBerechtigung[$nBerID]['UserID'])) == "EDIT_INTERN") ||
                ($sRoleID != CLIENT_MRQ)) &&
            ($bReadOnly == false))
        {
            echo "<TD class='or text_norm'><SELECT name='Status' id='Status'>\n";

            foreach ($aStatusOption AS $nOptionKey => $aOptionEntry)
            {
                $sSelected = $nWeaponStammStatus == $nOptionKey ? " selected" : "";
                echo "<OPTION value='". $nOptionKey ."' ". $sSelected ."> ". $aOptionEntry ."</OPTION>\n";
            } // foreach

            echo "</SELECT></TD>\n";
        }
        else
        {
            HtmlMakeLabel($aStatusOption[$nWeaponStammStatus], "ohne_rahmen text_bold", $sStyle);
            HtmlMakeInputField("Status", "hidden", "", $nWeaponStammStatus, true, "", "", "", 1);
        }
    } // SetStatusDropdownBox()


//---------------------------------------------------------------------------
//- Name		:	WeaponStammSave											-
//- Descript	:	Speichern der Weapon Stammdaten							-
//- Args		:	(int)	 $nDsId			- Datensatz ID					-
//-					(string) $sRoleID		- Role ID						-
//-					(int)	 $nPmscId		- PMSC ID						-
//-					(array)	 $aPostData		- POST Daten					-
//- Ret-Values	:	(array)   $aMsg			- Message array					-
//- created		:	19.10.2017 - B. Fischer									-
//- change		:	20.10.2017 - B. Fischer									-
//-						- 	GetOldApproved() eingebunden + Approved by zugef-
//-					12.01.2018 - B. Fischer									-
//-						- Approved_EUC_OGCTL  aufgeteilt in EUC + OGCTL		-
//-					16.02.2018 - B. Fischer									-
//-						- WeaponSet zugefuegt								-
//-					12.11.2019 - B. Fischer									-
//-						- StatRemark + PmscRemark eingebunden				-
//---------------------------------------------------------------------------

    function WeaponStammSave($nDsId, $sRoleID, $nPmscId, $aPostData)
    {
        $sSetAP_By = null;
        $sSetAE_By = null;
        $sSetAEU_By = null;
        $sSetAOG_By = null;
        $sSetAD_By = null;
        $sSetSD_By = null;
        global $bSqlExecAUS;											// Globaler Schalter fuer Speichern
        $aMsg 		 = [];											// Fehlertext
        $nDefIdx	 = 1;												// Default Index

        if ($bSqlExecAUS == true)
        {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            DebugArray($aPostData, "Weapons - ". __FUNCTION__ ." - ". __LINE__ ." - aPostData", DEBUG_LOGFILE);	// Debugausgabe des Arrays
            ProtocN("Weapons: nDsId", $nDsId, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            ProtocN("Weapons: sRoleID", $sRoleID, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            ProtocN("Weapons: nPmscId", $nPmscId, true, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }


//---
//- POST zuordnen
//---
        $sWeaponType 		= SecureInput($aPostData['WeaponType']);
        $sSerialNo 			= SecureInput($aPostData['SerialNo']);
        $sCalibre 			= SecureInput($aPostData['Calibre']);
        $sWeaponSet			= SecureInput($aPostData['WeaponSet']);
        $sLastTestFire 		= sqlPrepareDate(SecureInput($aPostData['LastTestFire']));
        $sLastInspection 	= sqlPrepareDate(SecureInput($aPostData['LastInspection']));
        $sNextInspection 	= sqlPrepareDate(SecureInput($aPostData['NextInspection']));

        $sAP_ValidFrom 		= sqlPrepareDate(SecureInput($aPostData['AP_ValidFrom']));
        $sAP_Until 			= sqlPrepareDate(SecureInput($aPostData['AP_Until']));
        $sAE_ValidFrom 		= sqlPrepareDate(SecureInput($aPostData['AE_ValidFrom']));
        $sAE_Until 			= sqlPrepareDate(SecureInput($aPostData['AE_Until']));
        $sAEU_ValidFrom 	= sqlPrepareDate(SecureInput($aPostData['AEU_ValidFrom']));
        $sAEU_Until 		= sqlPrepareDate(SecureInput($aPostData['AEU_Until']));
        $sAOG_ValidFrom 	= sqlPrepareDate(SecureInput($aPostData['AOG_ValidFrom']));
        $sAOG_Until 		= sqlPrepareDate(SecureInput($aPostData['AOG_Until']));
        $sAD_ValidFrom 		= sqlPrepareDate(SecureInput($aPostData['AD_ValidFrom']));
        $sAD_Until 			= sqlPrepareDate(SecureInput($aPostData['AD_Until']));
        $sSoldDestroyedDate = sqlPrepareDate(SecureInput($aPostData['SoldDestroyedDate']));

        $nStatus			= SecureInput(sqlPrepareNumber($aPostData['Status'], "0"));
        $sStatRemark		= SecureInput($aPostData['StatRemark']);
        $sPmscRemark		= SecureInput($aPostData['PmscRemark']);

        $nAktiv  					= isset($aPostData['Aktiv']) 					? 1 	: 0;
        $bInsert 					= $nDsId > 0 									? false : true;


//---
//- Approved Flags pruefen
//---
        if ($sRoleID == CLIENT_MRQ)										// Nur MRQ darf Approved setzen
        {
            $aOldApproved = GetOldApproved($nDsId);

            $nApproved_PurchaseDocument			= isset($aPostData['Approved_PurchaseDocument'])		? 1 : 0 ;
            $nApproved_ExportCertificate		= isset($aPostData['Approved_ExportCertificate'])		? 1 : 0 ;
            $nApproved_EUC						= isset($aPostData['Approved_EUC'])						? 1 : 0 ;
            $nApproved_OGCTL					= isset($aPostData['Approved_OGCTL'])					? 1 : 0 ;
            $nApproved_DecommissionCertificate	= isset($aPostData['Approved_DecommissionCertificate'])	? 1 : 0 ;
            $nApproved_SoldDestroyed			= isset($aPostData['Approved_SoldDestroyed'])			? 1	: 0 ;

            $sSetApp_PurchaseDocument 			= ", Approved_PurchaseDocument			= ". $nApproved_PurchaseDocument ." ";
            $sSetApp_ExportCertificate			= ", Approved_ExportCertificate 		= ". $nApproved_ExportCertificate ." ";
            $sSetApp_EUC						= ", Approved_EUC						= ". $nApproved_EUC ." ";
            $sSetApp_OGCTL						= ", Approved_OGCTL						= ". $nApproved_OGCTL ." ";
            $sSetApp_DecommissionCertificate	= ", Approved_DecommissionCertificate	= ". $nApproved_DecommissionCertificate ." ";
            $sSetApp_SoldDestroyed				= ", Approved_SoldDestroy				= ". $nApproved_SoldDestroyed ." ";

            $sSetAP_By  = ($nApproved_PurchaseDocument 			 != $aOldApproved[$nDefIdx]['Approved_PurchaseDocument']) 		 ? ", AP_By  = ". $_SESSION['UID'] ." " : "";
            $sSetAE_By  = ($nApproved_ExportCertificate			 != $aOldApproved[$nDefIdx]['Approved_ExportCertificate'])		 ? ", AE_By  = ". $_SESSION['UID'] ." " : "";
            $sSetAEU_By = ($nApproved_EUC						 != $aOldApproved[$nDefIdx]['Approved_EUC'])					 ? ", AEU_By = ". $_SESSION['UID'] ." " : "";
            $sSetAOG_By = ($nApproved_OGCTL						 != $aOldApproved[$nDefIdx]['Approved_OGCTL'])					 ? ", AOG_By = ". $_SESSION['UID'] ." " : "";
            $sSetAD_By  = ($nApproved_DecommissionCertificate	 != $aOldApproved[$nDefIdx]['Approved_DecommissionCertificate']) ? ", AD_By  = ". $_SESSION['UID'] ." " : "";
            $sSetSD_By  = ($nApproved_SoldDestroyed 			 != $aOldApproved[$nDefIdx]['Approved_SoldDestroy'])			 ? ", SD_By  = ". $_SESSION['UID'] ." " : "";
        }
        else															// Nicht MRQ
        {
            $sSetApp_PurchaseDocument 			= "";
            $sSetApp_ExportCertificate			= "";
            $sSetApp_EUC						= "";
            $sSetApp_OGCTL						= "";
            $sSetApp_DecommissionCertificate	= "";
            $sSetApp_SoldDestroyed				= "";
            $nApproved_SoldDestroyed = GetApprovedDestroyed($nDsId);	// Destroyed Approved ?
        }


//---
//- Pruefungen
//---
        if ((($sSoldDestroyedDate != "") &&								// Sold / Destroyed Datum gesetzt
                ($sSoldDestroyedDate != "NULL")) &&							// Sold / Destroyed Datum NULL
            ($nApproved_SoldDestroyed == 1))							// + Approved
            $nAktiv = 0;												// Waffe deaktivieren

        if ($bInsert == true)											// Insert
        {
//---
//- INSERT
//---
            $sSqlWeapon = 	"	INSERT INTO Weapons
										(
											PmscID
											, WeaponType
											, SerialNo
											, Calibre
											, LastFireTest
											, LastInspection
											, NextInspection
											, WeaponSet
											, Approved_PurchaseDocument
											, AP_ValidFrom
											, AP_Until
											, Approved_ExportCertificate
											, AE_ValidFrom
											, AE_Until
											, Approved_EUC
											, AEU_ValidFrom
											, AEU_Until
											, Approved_OGCTL
											, AOG_ValidFrom
											, AOG_Until
											, Approved_DecommissionCertificate
											, AD_ValidFrom
											, AD_Until
											, Sold_Destroyed
											, Approved_SoldDestroy
											, Aktiv
											, Status
											, StatRemark
											, PmscRemark
										)
									VALUES
										(
											". $nPmscId ."
											, '". $sWeaponType ."'
											, '". $sSerialNo ."'
											, '". $sCalibre ."'
											, ". $sLastTestFire ."
											, ". $sLastInspection ."
											, ". $sNextInspection ."
											, '". $sWeaponSet ."'
											, 0
											, ". $sAP_ValidFrom ."
											, ". $sAP_Until ."
											, 0
											, ". $sAE_ValidFrom ."
											, ". $sAE_Until ."
											, 0
											, ". $sAEU_ValidFrom ."
											, ". $sAEU_Until ."
											, 0
											, ". $sAOG_ValidFrom ."
											, ". $sAOG_Until ."
											, 0
											, ". $sAD_ValidFrom ."
											, ". $sAD_Until ."
											, ". $sSoldDestroyedDate ."
											, 0
											, ". $nAktiv ."
											, ". $nStatus ."
											, '". $sStatRemark ."'
											, '". $sPmscRemark ."'
										)
						;";
        }
        else 															// Update
        {
//---
//- UPDATE
//---

            $sSqlWeapon = 	"	UPDATE 	Weapons
							SET		WeaponType 							= '". $sWeaponType ."'
									, SerialNo							= '". $sSerialNo ."'
									, Calibre							= '". $sCalibre ."'
									, LastFireTest						= ". $sLastTestFire ."
									, LastInspection					= ". $sLastInspection ."
									, NextInspection					= ". $sNextInspection ."
									, WeaponSet							= '". $sWeaponSet ."'
									". $sSetApp_PurchaseDocument ."
									". $sSetAP_By ."
									, AP_ValidFrom						= ". $sAP_ValidFrom ."
									, AP_Until							= ". $sAP_Until ."
									". $sSetApp_ExportCertificate ."
									". $sSetAE_By ."
									, AE_ValidFrom						= ". $sAE_ValidFrom ."
									, AE_Until							= ". $sAE_Until ."
									". $sSetApp_EUC ."
									". $sSetAEU_By ."
									, AEU_ValidFrom						= ". $sAEU_ValidFrom ."
									, AEU_Until							= ". $sAEU_Until ."
									". $sSetApp_OGCTL ."
									". $sSetAOG_By ."
									, AOG_ValidFrom						= ". $sAOG_ValidFrom ."
									, AOG_Until							= ". $sAOG_Until ."
									". $sSetApp_DecommissionCertificate ."
									". $sSetAD_By ."
									, AD_ValidFrom						= ". $sAD_ValidFrom ."
									, AD_Until							= ". $sAD_Until ."
									, Sold_Destroyed					= ". $sSoldDestroyedDate ."
									". $sSetApp_SoldDestroyed ."
									". $sSetSD_By ."
									, Aktiv								= ". $nAktiv ."
									, Status							= ". $nStatus ."
									, StatRemark						= '". $sStatRemark ."'
									, PmscRemark						= '". $sPmscRemark ."'

							WHERE	ID 			= ". $nDsId ."
									AND PmscID	= ". $nPmscId ."
						;";
        }

        //ProtocN("Weapons: sSqlWeapon", $sSqlWeapon, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false)										// Speichern aktiviert ?
        {
            $db 		= new db();										// Neues DB Object
            $aDbResult	= $db->execute($sSqlWeapon);					// Query ausfuehren

            if ($bInsert == true)										// Insert ?
                $nDsId = $db->insert_id();								// DB ID merken

            $aMsg['NewId'] = $nDsId;									// ID speichern
            $aMsg['Aktiv'] = $nAktiv;									// Aktivstatus speichern
            unset($db);													// DB Object zerstoeren

            if ($aDbResult == false)									// Query fehler
            {
                ProtocN("Weapons: Problems occurred when saving ", $sSqlWeapon, false, __FUNCTION__, __LINE__, "Err.log");
                $aMsg['Text'] .= "Weapons: Problems occurred when saving<br>";
            }
        }
        else
            ProtocN("Weapons: sSqlWeapon", $sSqlWeapon, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        return $aMsg;
    } // WeaponStammSave()


?>