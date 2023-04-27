<?php

//---------------------------------------------------------------------------
//- Name	:	MrqNews.php													-
//- Descript:	MRQ News anzeigen											-
//- created	:	10.01.2018 - B. Fischer										-
//- change	:	12.01.2018 - B. Fischer										-
//-					- SetSeen()								geaendert		-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    NewsOut();
    SetSeen();
    */


    require_once('lib/constant.php');                                    // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                        // Lib Funktionen
    require_once('lib/cl_db_mysqli.php');                                // Class MySql Methoden
    require_once('lib/cl_dbi.php');                                        // Class MySql Access
    require_once('lib/functions.php');                                    // Funktionslib

// ShowGET();
// ShowPOST();


    $bSqlExecAUS = false;                                                // speichern der Datensaetze (Global)


//---
//- Vars belegen
//---
    $nUID = $_SESSION['UID'];                                // User ID
    $aBerechtigung = $_SESSION['Auth'];                            // Berechtigungsarray
    $nMenuID = $_GET['B'];                                    // MenuID
    $nBerID = -1;                                            // BerechtigungsID
    $sRoleID = $_SESSION['Role'];                            // Role ID
    $sName = "MrqNews";                                    // Name HTML Funktion
    $sJSFileName = "";                                            // JavaScript File
    $sBodyJSFileName = "wz_tooltip";                                    // JavaScript File
    $sHelpFile = "";                                            // Hilfedatei
    $sOriginalFile = basename(__FILE__);                            // Original Filename
    $sMode = $_GET['mode'];                                // Modus uebernehmen
    $nDsnr = $_GET['key'];                                    // Client ID
    $sTitle = "News";                                        // Fenstertitel
    $bBack = true;                                            // Ruecksprung / close
    $bExport = false;                                        // Export -> csv File
    $bDeb = false;                                        // Debugschalter
    $sMsg = "";                                            // Fehlernachrichten
    $nDefIdx = 1;                                            // Default Index

    global $aHtmlKategorien;                                            // Html Kategorien


//---
//- BerechtigungsID ermitteln
//---
// if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
// 	die("Not authorized to use!!");


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['C']) && $_GET['C'] != "" ? $nClientId = $_GET['C'] : $nClientId = 0;
    isset($_GET['k']) && $_GET['k'] != "" ? $nKatId = $_GET['k'] : $nKatId = 0;

    switch ($sMode)                                                        // Mode auswerten
    {
        case 'seen':                                                    // Mode Save
            SetSeen($nDsnr, $nKatId, $nClientId, $nUID);                // Erfassten Text speichern
            break;
    } // switch


//---
//- JavaScript
//---
    $sJs = "
			function NewsClose()
			{
				window.close();
				window.opener.location.reload();
			} // NewsClose()


			function SetNewsSeen(nNewsId, nKatId, nClientId)
			{
				//alert('MrqNews - nNewsId=('+nNewsId+'), nKatId=('+nKatId+'), nClientId=('+nClientId+')');
				document.data.action='".$sOriginalFile."?mode=seen&key='+nNewsId+'&C='+nClientId+'&k='+nKatId+'';
				document.data.submit();
			} // SetNewsSeen()

		";


//---
//- HTML Ausgabe
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);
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
        $nDsnr,
        "",
        "",
        "",
        "",
        98,
        $aTmpArg
    );
    NewsOut($nUID, $sRoleID);


//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);                                                // HTML Bodyende (lib)
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//---


//---------------------------------------------------------------------------
//- Name		:	NewsOut													-
//- Descript	:	News anzeigen											-
//- Args		:	(int)	 $nUID			- User ID						-
//-					(string) $sRoleID		- Role 							-
//- Ret-Values	:	keine (void)											-
//- created		:	11.01.2018 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function NewsOut($nUID, $sRoleID)
    {
        $nRoleID = null;
        $nCols = 8;

        $aNews = GetAdmHtmlTexte($nUID, $sRoleID, HTML_TXT_NEWS, "DESC");    // News aus DB lesen
        //DebugArray($aNews, "MrqNews - ". __FUNCTION__ ." - ". __LINE__ ." - aNews", DEBUG_LOGFILE);	// Debugausgabe des Arrays

        $aNewsTexte = GetNewsUnSeen($nUID, $nRoleID, HTML_TXT_NEWS, $aNews);    // Gelesene rausfiltern
        //DebugArray($aNewsTexte, "MrqNews - ". __FUNCTION__ ." - ". __LINE__ ." - aNewsTexte", DEBUG_LOGFILE);	// Debugausgabe des Arrays

        if ((is_countable($aNewsTexte) ? count(
                $aNewsTexte
            ) : 0) > 0)                                        // Noch News vorhanden
        {
            foreach ($aNewsTexte AS $nKey => $aNewsTexteEntry)            // alle Durchlaufen / Anzeigen
            {
                HTMLSpaceline("or", $nCols, 1, 30);                        // Abstandshalter
                HtmlSubTableStart($nCols, "", "");                        // Neue Tabelle
                HtmlEmptyTabColums($nCols);                                // Tabel formatieren
                HtmlTrOpen();                                            // TR Open
                HtmlMakeLabel(
                    html_entity_decode((string)$aNewsTexteEntry['HtmlText'], ENT_NOQUOTES),
                    "ohne_rahmen",
                    "border:1px solid #A0A0A0;",
                    ($nCols - 1)
                );    // Daten anzeigen
                HtmlMakeInputField(
                    "Seen",
                    "button",
                    "button_small",
                    "Seen",
                    false,
                    "background-color:#DCDCDC;",
                    "",
                    "onclick=\"javascript:SetNewsSeen('".$aNewsTexteEntry['ID']."', '".$aNewsTexteEntry['Kategorie']."', '".$aNewsTexteEntry['ClientID']."');\"",
                    1,
                    "class='or'"
                );
                HtmlTrClose();                                            // TR Close
                HtmlSubTableEnd();                                        // Neue Tabelle Ende
            } // foreach
        }
    } // NewsOut()


//---------------------------------------------------------------------------
//- Name		:	SetSeen													-
//- Descript	:	Seen in DB speichern									-
//- Args		:	(int)	 $nNewsId			- News ID					-
//-					(int)	 $nKatId			- Kategorie ID				-
//-					(int)	 $nClientId			- Client ID					-
//-					(int)	 $nUserId			- User ID					-
//- Ret-Values	:	keine (void)											-
//- created		:	11.01.2018 - B. Fischer									-
//- change		:	12.01.2018 - B. Fischer									-
//-						- $nUserId zugefuegt								-
//---------------------------------------------------------------------------

    function SetSeen($nNewsId, $nKatId, $nClientId, $nUserId)
    {
        global $bSqlExecAUS;
        $aMsg = [];
        $sMsg = "";
        $sInfo = "";

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN.</h1><br>\n");
            ProtocN("MrqNews: nNewsId", $nNewsId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            ProtocN("MrqNews: nKatId", $nKatId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            ProtocN("MrqNews: nClientId", $nClientId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            ProtocN("MrqNews: nUserId", $nUserId, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        $nClientId = $nClientId == 0 ? "null" : $nClientId;


//---
//- Pruefen, ob Bereits ein Eintrag in der DB steht
//---
        $sSqlTest = "	SELECT		ID
					FROM		NewsSeen
					WHERE		NewsID		 = ".$nNewsId."
								AND ClientID = ".$nClientId."
								AND UserID	 = ".$nUserId."
				;";
        //ProtocN("MrqNews: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();                                                // Neues DB Object
        $aDummy = $db->GetDBOject($sSqlTest);                            // Query


//---
//- Seen setzen
//---
        if ((is_countable($aDummy) ? count(
                $aDummy
            ) : 0) > 0)                                            // DB Eintrag gefunden = Update
        {
            $sSql = "	UPDATE 	NewsSeen
					SET 	SeenDate	= CURRENT_TIMESTAMP
					WHERE 	ID			 = ".$aDummy->ID."
							AND NewsID	 = ".$nNewsId."
							AND ClientID = ".$nClientId."
							AND UserID 	 = ".$nUserId."
				;";
        } else                                                            // DB Eintrag nicht gefunden = Insert
        {
            $sSql = "	INSERT INTO NewsSeen
								(
									NewsID
									, ClientID
									, UserID
									, SeenDate
								)
							VALUES
								(
									".$nNewsId."
									, ".$nClientId."
									, ".$nUserId."
									, CURRENT_TIMESTAMP
								)
				;";
        }

        if ($bSqlExecAUS == false)                                        // Debug Modus
        {
            $aDbResult = $db->execute($sSql);
        }                            // Query
        else {
            ProtocN("MrqNews: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        unset($db);                                                        // DB Object zerstoeren
    } // SetSeen()


?>