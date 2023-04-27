<?php

//---------------------------------------------------------------------------
//- Name	:	MfPcaspDoku.php												-
//- Descript:	Pcasp Daten im Mission Folder selektieren					-
//- created	:	 9.04.2019 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    MfPcaspDokuOut();
    GetMfPcaspDokuData();
    SaveMfPcaspDoku();
    SetDefaultMissionDokuArray();
    */


    require_once('lib/constant.php');                                // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                    // Lib Funktionen
    require_once('lib/functions.php');                                    // Lib Funktionen
    require_once('lib/email.php');                                        // Lib Funktionen

    $bSqlExecAUS = false;                                                // speichern der Datensaetze (Global)

// ShowGET();
// ShowPOST();


//---
//- Vars belegen
//---
    $nUID = $_SESSION['UID'];                                // User ID
    $aBerechtigung = $_SESSION['Auth'];                            // Berechtigungsarray
    $nMenuID = SecureInput($_GET['B']);                        // MenuID
    $nBerID = -1;                                            // BerechtigungsID
    $sName = "MfPcaspDoku";                                // Name HTML Funktion
    $sJSFileName = "MissionFolder";                                // JavaScript File
    $sBodyJSFileName = "wz_tooltip";                                    // JavaScript File
    $sHelpFile = "MfPcaspDoku";                                // Hilfedatei
    $sOriginalFile = basename(__FILE__);                            // Original Filename
    $sMode = isset($_GET['mode']) ? SecureInput($_GET['mode']) : "";    // Modus uebernehmen
    $nDsnr = SecureInput($_GET['key']);                    // Datensatz ID
    $sTitle = "Mission Folder PCASP Data select";            // Fenstertitel
    $sMsg = "";                                            // Fehlernachrichten
    $nDefIdx = 1;                                            // Default Index
    $aTmpArg = [];                                        // Temp Array


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }


//---
//- JavaScript
//---
    $sJs = "";


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['c']) && $_GET['c'] != "" ? $nContractRefId = SecureInput($_GET['c']) : $nContractRefId = 0;
    isset($_GET['li']) && $_GET['li'] != "" ? $nList = SecureInput($_GET['li']) : $nList = 0;

    $aTmpArg['nContractRefId'] = $nContractRefId;
    $aTmpArg['nList'] = $nList;

    $aMissionDoku = SetDefaultMissionDokuArray();                        //  Default Array anlegen

    if ($sMode == "save")                                                // Mission Folder Pcasp loeschen
    {
        $sMsg = SaveMfPcaspDoku($_POST, $nContractRefId, $aMissionDoku);
    }


//---
//- HTML Header Bereich erzeugen
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);        // HTML Header aufbauen (lib)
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
        "",
        "",
        "",
        "",
        "",
        $sBodyJSFileName,
        100,
        $aTmpArg
    );


//---
//- Eigener Daten-/Tabellenbereich
//---
    MfPcaspDokuOut($aBerechtigung, $nBerID, $nMenuID, $sMode, $nContractRefId, $aMissionDoku);


//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);
    HtmlFoot($sName);


//---
//- Funktionen --------------------------------------------------------------
//---


//---------------------------------------------------------------------------
//- Name		:	MfPcaspDokuOut											-
//- Descript	:	Anzeige der Auswahl von PCASP Dokumente fuer Mission	-
//-						Folder. Auswahl erfolgt ueber Checkbox				-
//- Args		:	(array)	 $aBerechtigung			- Berechtigungsarray	-
//-					(int)	 $nBerID				- Berechtigungs ID		-
//-					(int) 	 $nMenuID				- Menue ID				-
//-					(string) $sMode					- Modus					-
//-					(int)	 $nContractRefId		- Contract Ref ID		-
//-					(array)	 $aMissionDoku		- PCASP Doku Array			-
//- Ret-Values	:	keine (void)											-
//- created		:	 9.04.2019 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function MfPcaspDokuOut($aBerechtigung, $nBerID, $nMenuID, $sMode, $nContractRefId, $aMissionDoku)
    {
        $nDefIdx = 1;
        $nAnzTabs = 3;

        $aMissionDokuDB = GetMfPcaspDokuData($nContractRefId);            // Mission/PCASP Daten aus DB lesen
        //DebugArray($aMissionDokuDB, "MfPcaspDoku - ". __FUNCTION__ ." - ". __LINE__ ." - aMissionDokuDB", DEBUG_LOGFILE);

        HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;", "", "MfPcasp");
        HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");
        HtmlMakeInputField("ContrRefId", "hidden", "", $nContractRefId);    // Contract ID merken

        foreach ($aMissionDoku AS $nKey => $aMissionDokuEntry) {
            HtmlTrOpen();                                                // TR oeffnen
            $sChk = $nKey <= 1 ? " checked disabled " : ((is_countable($aMissionDokuDB) ? count(
                $aMissionDokuDB
            ) : 0) > 0 ? ($aMissionDokuDB[$nDefIdx][$aMissionDokuEntry['DB']] == 1 ? " checked " : "") : ($aMissionDokuEntry['Print'] == 1 ? " checked " : ""));
            HtmlMakeLabel($aMissionDokuEntry['Name'], "or text_norm", "", 2);
            HtmlMakeInputField(
                $aMissionDokuEntry['DB'],
                "checkbox",
                "width_70px",
                $aMissionDokuEntry['Print'],
                false,
                "",
                $sChk,
                "",
                1,
                "class='or' style='text-align:center;'"
            );
            HtmlTrClose();                                                // TR schliessen
        } // foreach

        HtmlSubTableEnd();                                                // Sub Table Ende
    } // MfPcaspDokuOut()


//---------------------------------------------------------------------------
//- Name		:	SaveMfPcaspDoku											-
//- Descript	:	Speichern der Dokumentenauswahl							-
//- Args		:	(array)  $aPostData			- POST Daten				-
//-					(int)	 $nContractRefId	- Contract Ref Id			-
//-					(array)	 $aMissionDoku		- PCASP Doku Array			-
//- Ret-Values	:	(string) $sMsg				- Message bei Fehler		-
//- created		:	 9.04.2019 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function SaveMfPcaspDoku($aPostData, $nContractRefId, $aMissionDoku)
    {
        global $bSqlExecAUS;
        $nDefIdx = 1;
        $sMsg = "";

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
            DebugArray(
                $aPostData,
                "MfPcaspDoku - ".__FUNCTION__." - ".__LINE__." - PostData",
                DEBUG_LOGFILE
            );    // Debugausgabe des Arrays
        }

        $nContrRefId = SecureInput($aPostData['ContrRefId']);            // ID uebernehmen
        $sSql = "	SELECT		ContractRefID
						FROM		MfPcaspDoku
						WHERE		ContractRefID = ".$nContrRefId."
					;";                                                // Query String
        //ProtocN("MfPcaspDoku: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();                                            // Neues DB Object
        $aDummy = $db->execute($sSql);                                    // Query
        $bInsert = $db->num_rows() > 0 ? false : true;                    // Modus setzen
        unset($db);                                                        // DB Object zerstoeren

        foreach ($aMissionDoku AS $nKey => $aMissionDokuEntry) {
            if ($nKey <= 1) {
                continue;
            }

            $sSqlKey = $aMissionDokuEntry['DB'];
            $sSqlVal = isset($aPostData[$aMissionDokuEntry['DB']]) ? 1 : 0;
            //ProtocN("MfPcaspDoku: sSqlKey", $sSqlKey, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            //ProtocN("MfPcaspDoku: sSqlVal", $sSqlVal, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

            $sUpdKey .= ", ".$sSqlKey." = ".$sSqlVal;
            $sInsKey .= ", ".$sSqlKey;
            $sInsVal .= ", ".$sSqlVal;

            if ($bInsert == true)                                        // Insert
            {
                $sSql = "INSERT INTO MfPcaspDoku
								(
									ContractRefID
									, Stammdaten
									, MfData
									".$sInsKey."
								)
							VALUES
								(
									".$nContrRefId."
									, 1
									, 1
									".$sInsVal."
								)
							;";
            } else                                                        // Update
            {
                $sSql = "	UPDATE 	MfPcaspDoku
								SET		Stammdaten	= 1
										, MfData	= 1		 
										 ".$sUpdKey."
								WHERE	ContractRefID = ".$nContrRefId."
							;";
            }
        } // foreach
        //ProtocN("MfPcaspDoku: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();                                        // Neues DB Object
            $aDbResult = $db->execute($sSql);                            // Query

            if ($aDbResult == false)                                    // Fehler beim speichern
            {
                ProtocN(
                    "MfPcaspDoku: Problems occurred when saving Mission Folder PCASP Doku",
                    $sSql,
                    false,
                    __FUNCTION__,
                    __LINE__,
                    "Err.log"
                );
                $sMsg .= "MfPcaspDoku: Problems occurred when saving Mission Folder PCASP Doc.<br>";
            }

            unset($db);                                                    // DB Object zerstoeren
        } else                                                            // Debug Mode
        {
            ProtocN("MfPcaspDoku: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        return $sMsg;
    } // SaveMfPcaspDokur()


//---------------------------------------------------------------------------
//- Name		:	SetDefaultMissionDokuArray								-
//- Descript	:	Default Array fuer PCASP Dokumente im Mission Folder	-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array) $aMissionDoku	- Default array					-
//- created		:	 9.04.2019 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function SetDefaultMissionDokuArray()
    {
        $aMissionDoku = [];
        $aMissionDoku[0]['Name'] = 'Stammdaten';                        // Anzeigetext Stammdaten
        $aMissionDoku[0]['DB'] = 'Stammdaten';                        // DB Datenfeld
        $aMissionDoku[0]['Print'] = 1;                                //	IMMER DRUCKEN
        $aMissionDoku[1]['Name'] = 'MfDaten';                        // Mission Folder Daten
        $aMissionDoku[1]['DB'] = 'MfDaten';                        // DB Datenfeld
        $aMissionDoku[1]['Print'] = 1;                                //	IMMER DRUCKEN
        $aMissionDoku[2]['Name'] = 'PassData';                        // Passdaten
        $aMissionDoku[2]['DB'] = 'PassData';                        //DB Datenfeld
        $aMissionDoku[2]['Print'] = 1;                                //	IMMER DRUCKEN
        $aMissionDoku[3]['Name'] = 'SeamansBook';                    // Seamans Book
        $aMissionDoku[3]['DB'] = 'SeamansBook';                    // DB Datenfeld
        $aMissionDoku[3]['Print'] = 0;
        $aMissionDoku[4]['Name'] = 'SeamansCard';                    // Seamans Card
        $aMissionDoku[4]['DB'] = 'SeamansCard';                    // DB Datenfeld
        $aMissionDoku[4]['Print'] = 0;
        $aMissionDoku[5]['Name'] = 'Curriculum';                        // Lebenslauf
        $aMissionDoku[5]['DB'] = 'Curriculum';                        // DB Datenfeld
        $aMissionDoku[5]['Print'] = 0;
        $aMissionDoku[6]['Name'] = 'Visa';                            // Visa
        $aMissionDoku[6]['DB'] = 'Visa';                            // DB Datenfeld
        $aMissionDoku[6]['Print'] = 0;
        $aMissionDoku[7]['Name'] = 'Vaccination';                    // Vaccination
        $aMissionDoku[7]['DB'] = 'Vaccination';                    // DB Datenfeld
        $aMissionDoku[7]['Print'] = 0;
        $aMissionDoku[8]['Name'] = 'IntQuali';                        // International Qualifications
        $aMissionDoku[8]['DB'] = 'IntQuali';                        // DB Datenfeld
        $aMissionDoku[8]['Print'] = 0;
        $aMissionDoku[9]['Name'] = 'Quali';                            // Qualifications
        $aMissionDoku[9]['DB'] = 'Quali';                            // DB Datenfeld
        $aMissionDoku[9]['Print'] = 0;
        $aMissionDoku[10]['Name'] = 'FlagRequest';                    // Flag requests
        $aMissionDoku[10]['DB'] = 'FlagRequest';                    // DB Datenfeld
        $aMissionDoku[10]['Print'] = 0;

        return $aMissionDoku;
    } // SetDefaultMissionDokuArray()


?>