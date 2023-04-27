<?php

//---------------------------------------------------------------------------
//- Name	:	lov_MRQ.php													-
//- Descript:	MRQ Stammdaten Verwaltung									-
//- created	:	21.08.2013 - B. Fischer										-
//- change	:	 7.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    MrqStammOut();
    GetMrqStammdaten();
    MrqStammSave();
    */

    require_once('lib/constant.php');                                // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                    // Lib Funktionen
    require_once('lib/functions.php');                                    // Lib Funktionen

    $bSqlExecAUS = false;                                                // speichern der Datensaetze (Global)

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
    $aBerechtigung = $_SESSION['Auth'];                            // Berechtigungsarray
    $nMenuID = $_GET['B'];                                    // MenuID
    $nBerID = -1;                                            // BerechtigungsID
    $sName = "MRQ_Stamm";                                    // Name HTML Funktion
    $sJSFileName = "";                                            // JavaScript File
    $sBodyJSFileName = "wz_tooltip";                                    // JavaScript File
    $sHelpFile = "MRQ_Stamm";                                    // Hilfedatei
    $sOriginalFile = basename(__FILE__);                            // Original Filename
    $sMode = $_GET['mode'];                                // Modus uebernehmen
    $sDsId = $_GET['key'];                                    // Datensatznummer
    $sTitle = "MRQ";                                        // Fenstertitel
    $bBack = true;                                            // Ruecksprung / close
    $bExport = false;                                        // Export -> csv File
    $bDeb = false;                                        // Debugschalter
    $sMsg = "";                                            // Fehlernachrichten


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }


//---
//- HTML Ueberparameter auswerten
//---
    $_SESSION[$sName] = "B=".$nMenuID;

    if ($sMode == "save") {
        $sMsg = MrqStammSave($_POST);
    }


//---
//- JavaScript
//---
    $sJs = "

			function MrqStammEdit(nMenuID, sMode)
			{
				 self.location='".$sOriginalFile."?B='+nMenuID+'&mode='+sMode+''; 
			} // MrqStammEdit()


			function MrqStammSave(nMenuID, sMode)
			{
				document.data.action='".$sOriginalFile."?B='+nMenuID+'&mode='+sMode+''; 
				document.data.submit();
			} // MrqStammSave()

		";


//---
//- HTML Ausgabe
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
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
        "",
        50
    );
    MrqStammOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode);


//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);                                                // HTML Bodyende (lib)
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	MrqStammOut												-
//- Descript	:	HTML Maske fuer Stammdatenerfassung						-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name dieses Progs.			-
//-					(array)	 $sOriginalFile	- Dieses php file				-
//-					(string) $sMode			- Modus							-					
//- Ret-Values	:	keine (void)											-
//- created		:	21.08.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function MrqStammOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode)
    {
        $bExport = null;
        $nTabIndex = 0;                                                // Tabfeld Index
        $nDefIdx = 1;                                                // Default Index

        $sReadOnly = $sMode == "edit" ? false : true;
        $aMrqStamm = GetMrqStammdaten();                                // Stammdaten einlesen
        //DebugArray($aMrqStamm, "aMrqStamm");							// Debug Ausgabe


//---
//- Hauptrahmen
//---
        HtmlTrOpen();
        echo "<TD class='ohne_rahmen'>\n";
        echo "<TABLE class='width_90pr' id='Rahmen' cellSpacing='0' cellPadding='0' border='0'>\n"; //style='border 1px;'>\n";


//---
//- Adressrahmen
//---
        HtmlTrOpen();
        echo "<TD  class='ohne_rahmen' style='background-color:Gainsboro;'>\n";
        echo "<TABLE class='width_100pr' id='Adress' cellSpacing='0' cellPadding='0' border='1'>\n"; //style='border 1px;'>\n";

        HtmlTrOpen();
        echo "<TD class='ohne_rahmen text_bold width_100px'>Address</TD>\n";
        HtmlLeerTd(1, "ohne_rahmen");
        HtmlTrClose();

        HtmlTrOpen();
        $nTabIndex++;
        HtmlMakeLabel("Name:", "ohne_rahmen text_norm");                // Label Name
        HtmlMakeInputField(
            "MrqName",
            "text",
            "width_330px",
            $aMrqStamm[$nDefIdx]['MrqName'],
            $sReadOnly,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'",
            "",
            $bExport,
            $nTabIndex
        );
        HtmlTrClose();

        HtmlTrOpen();
        $nTabIndex++;
        HtmlMakeLabel("Street:", "ohne_rahmen text_norm");                // Label Street
        HtmlMakeInputField(
            "MrqStreet",
            "text",
            "width_330px",
            $aMrqStamm[$nDefIdx]['MrqStreet'],
            $sReadOnly,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'",
            "",
            $bExport,
            $nTabIndex
        );
        HtmlTrClose();

        HtmlTrOpen();
        $nTabIndex++;
        HtmlMakeLabel("Postcode:", "ohne_rahmen text_norm");            // Label Postcode
        HtmlMakeInputField(
            "MrqPostcode",
            "text",
            "width_60px",
            $aMrqStamm[$nDefIdx]['MrqPostcode'],
            $sReadOnly,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'",
            "",
            $bExport,
            $nTabIndex
        );
        HtmlTrClose();

        HtmlTrOpen();
        $nTabIndex++;
        HtmlMakeLabel("Town:", "ohne_rahmen text_norm");                // Label Town
        HtmlMakeInputField(
            "MrqTown",
            "text",
            "width_330px",
            $aMrqStamm[$nDefIdx]['MrqTown'],
            $sReadOnly,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'",
            "",
            $bExport,
            $nTabIndex
        );
        HtmlTrClose();

        HtmlTrOpen();
        $nTabIndex++;
        HtmlMakeLabel("eMail:", "ohne_rahmen text_norm");                // Label eMail
        HtmlMakeInputField(
            "MrqeMail",
            "text",
            "width_330px",
            $aMrqStamm[$nDefIdx]['MrqeMail'],
            $sReadOnly,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'",
            "",
            $bExport,
            $nTabIndex
        );
        HtmlTrClose();

        HtmlTrOpen();
        $nTabIndex++;
        HtmlMakeLabel("Tel:", "ohne_rahmen text_norm");                    // Label Tel
        HtmlMakeInputField(
            "MrqTel",
            "text",
            "width_330px",
            $aMrqStamm[$nDefIdx]['MrqTel'],
            $sReadOnly,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'",
            "",
            $bExport,
            $nTabIndex
        );
        HtmlTrClose();

        echo "</TABLE>\n";
        echo "</TD>\n";
        HtmlTrClose();


//---
//- Bankrahmen
//---
        HtmlTrOpen();
        echo "<TD  class='ohne_rahmen' style='background-color:Gainsboro;'>\n";
        echo "<TABLE class='width_100pr' id='Adress' cellSpacing='0' cellPadding='0' border='1'>\n"; //style='border 1px;'>\n";

        HtmlTrOpen();
        echo "<TD class='ohne_rahmen text_bold width_100px'>Bankaccount</TD>\n";
        HtmlLeerTd(1, "ohne_rahmen");
        HtmlTrClose();

        HtmlTrOpen();
        $nTabIndex++;
        HtmlMakeLabel("Bankname:", "ohne_rahmen text_norm");            // Label Bankname
        HtmlMakeInputField(
            "MrqBankname",
            "text",
            "width_330px",
            $aMrqStamm[$nDefIdx]['MrqBankname'],
            $sReadOnly,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'",
            "",
            $bExport,
            $nTabIndex
        );
        HtmlTrClose();

        HtmlTrOpen();
        $nTabIndex++;
        HtmlMakeLabel("Bankaddress:", "ohne_rahmen text_norm");            // Label Bankaddress
        HtmlMakeInputField(
            "MrqBankaddress",
            "text",
            "width_330px",
            $aMrqStamm[$nDefIdx]['MrqBankaddress'],
            $sReadOnly,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'",
            "",
            $bExport,
            $nTabIndex
        );
        HtmlTrClose();

        HtmlTrOpen();
        $nTabIndex++;
        HtmlMakeLabel("Account:", "ohne_rahmen text_norm");                // Label Account
        HtmlMakeInputField(
            "MrqAccount",
            "text",
            "width_80px",
            $aMrqStamm[$nDefIdx]['MrqAccount'],
            $sReadOnly,
            "",
            "",
            "maxlength=10",
            1,
            "class='ohne_rahmen'",
            "",
            $bExport,
            $nTabIndex
        );
        HtmlTrClose();

        HtmlTrOpen();
        $nTabIndex++;
        HtmlMakeLabel("Bankcode:", "ohne_rahmen text_norm");            // Label Bankcode
        HtmlMakeInputField(
            "MrqBankcode",
            "text",
            "width_70px",
            $aMrqStamm[$nDefIdx]['MrqBankcode'],
            $sReadOnly,
            "",
            "maxlength=8",
            "",
            1,
            "class='ohne_rahmen'",
            "",
            $bExport,
            $nTabIndex
        );
        HtmlTrClose();

        HtmlTrOpen();
        $nTabIndex++;
        HtmlMakeLabel("SWIFT:", "ohne_rahmen text_norm");                // Label SWIFT
        HtmlMakeInputField(
            "MrqSwift",
            "text",
            "width_180px",
            $aMrqStamm[$nDefIdx]['MrqSwift'],
            $sReadOnly,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'",
            "",
            $bExport,
            $nTabIndex
        );
        HtmlTrClose();

        HtmlTrOpen();
        $nTabIndex++;
        HtmlMakeLabel("IBAN:", "ohne_rahmen text_norm");             // Label IBAN
        HtmlMakeInputField(
            "MrqIban",
            "text",
            "width_330px",
            $aMrqStamm[$nDefIdx]['MrqIban'],
            $sReadOnly,
            "",
            "",
            "",
            1,
            "class='ohne_rahmen'",
            "",
            $bExport,
            $nTabIndex
        );
        HtmlTrClose();

        echo "</TABLE>\n";
        echo "</TD>\n";
        HtmlTrClose();


        echo "</TABLE>\n";
        echo "</TD>\n";
        HtmlTrClose();
    } // MrqStammOut()


//---------------------------------------------------------------------------
//- Name		:	GetMrqStammdaten										-
//- Descript	:	MRQ Stammdaten aus DB lesen								-
//- Args		:	keine (void)											-
//- Ret-Values	:	(array) $s$aMrqStammMsg		- Stammdaten aus DB			-
//- created		:	21.08.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetMrqStammdaten()
    {
        $sSql = "	SELECT	*	FROM MrqStammdaten;";
        //ProtocN("lov_MRQ: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aMrqStamm = $db->GetDBAssoc($sSql);
        unset($db);

        return $aMrqStamm;
    } // GetMrqStammdaten()


//---------------------------------------------------------------------------
//- Name		:	MrqStammSave											-
//- Descript	:	Speichern der MRQ Stammdaten							-
//- Args		:	(array)   $aPostData	- POST Daten					-
//- Ret-Values	:	(string)  $sMsg			- Message bei Fehler			-
//- created		:	21.08.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function MrqStammSave($aPostData)
    {
        global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
        $sMsg = "";

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            DebugArray($aPostData);                                        // Debugausgabe des Arrays
        }

        $sMrqName = SecureInput($aPostData['MrqName']);
        $sMrqStreet = SecureInput($aPostData['MrqStreet']);
        $sMrqPostcode = SecureInput($aPostData['MrqPostcode']);
        $sMrqTown = SecureInput($aPostData['MrqTown']);
        $sMrqeMail = SecureInput($aPostData['MrqeMail']);
        $sMrqTel = SecureInput($aPostData['MrqTel']);
        $sMrqBankname = SecureInput($aPostData['MrqBankname']);
        $sMrqBankaddress = SecureInput($aPostData['MrqBankaddress']);
        $sMrqAccount = SecureInput($aPostData['MrqAccount']);
        $sMrqBankcode = SecureInput($aPostData['MrqBankcode']);
        $sMrqSwift = SecureInput($aPostData['MrqSwift']);
        $sMrqIban = SecureInput($aPostData['MrqIban']);

        $sSqlMrqStamm = "	UPDATE 	MrqStammdaten
						SET		MrqName				= '".$sMrqName."'
								, MrqStreet			= '".$sMrqStreet."'
								, MrqPostcode		= '".$sMrqPostcode."'
								, MrqTown			= '".$sMrqTown."'
								, MrqeMail			= '".$sMrqeMail."'
								, MrqTel			= '".$sMrqTel."'
								, MrqBankname		= '".$sMrqBankname."'
								, MrqBankaddress	= '".$sMrqBankaddress."'
								, MrqAccount		= '".$sMrqAccount."'
								, MrqBankcode		= '".$sMrqBankcode."'
								, MrqSwift			= '".$sMrqSwift."'
								, MrqIban			= '".$sMrqIban."'

						WHERE	ID = 1
					;";
        //ProtocN("lov_MRQ: sSqlMrqStamm", $sSqlMrqStamm, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {
            $db = new db();
            $aDbResult = $db->execute($sSqlMrqStamm);
            unset($db);

            if ($aDbResult == false) {
                ProtocN(
                    "lov_MRQ: Problems occurred when saving",
                    $sSqlMrqStamm,
                    false,
                    __FUNCTION__,
                    __LINE__,
                    "Err.log"
                );
                $sMsg = "lov_MRQ - MrqStammSave: Problems occurred when saving<br>";
            }
        }

        return $sMsg;
    } // MrqStammSave()


?>