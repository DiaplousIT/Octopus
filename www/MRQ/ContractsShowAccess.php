<?php

//---------------------------------------------------------------------------
//- Name	:	ContractShowAccess.php										-
//- Descript:	Temporaeren Contract Show Zugang anlegen					-
//- created	:	19.07.2013 - B. Fischer										-
//- change	:	22.07.2013 - B. Fischer										-
//-					- SendAccessInfoMail()				zugefuegt			-
//-																			-
//-				15.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				27.04.2017 - B. Fischer										-
//-					- GrantedAccess()						geaendert		-
//-					- ContractShowAccessOut()				geaendert		-
//-					- SendAccessInfoMail()					geaendert		-
//-				15.11.2017 - B. Fischer										-
//-					- ContractShowAccessOut()				geaendert		-
//-					- GrantedAccess()						geaendert		-
//---------------------------------------------------------------------------


//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    ContractShowAccessOut();
    CreateShowPw();
    GrantedAccess();
    SendAccessInfoMail();
    */

    require_once('lib/constant.php');                                // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                    // Lib Funktionen
    require_once('lib/functions.php');                                    // Lib Funktionen
    require_once('lib/email.php');                                        // Lib Funktionen

    $bSqlExecAUS = false;                                                // speichern der Datensaetze (Global)

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
    $aBerechtigung = $_SESSION['Auth'];                            // Berechtigungsarray
    $nMenuID = $_GET['B'];                                    // MenuID
    $nBerID = -1;                                            // BerechtigungsID
    $sTitle = "Create temporary access";                    // Fenstertitel
    $sName = "ContractShowAccess";                            // Name HTML Funktion
    $sOriginalFile = basename(__FILE__);                            // Original Filename
    $sMode = $_GET['mode'];                                // Modus uebernehmen
    $nCDbId = $_GET['key'];                                    // Datensatznummer
    $nDefIdx = 1;                                            // Default Index
    $sPwKey = "";                                            // Tmp Password
    $aShowEntry = [];                                        // aShowEntry Array

    $aAccessTime = ["", "1 Day", "1 Week", "2 Weeks", "1 Month", "2 Month"];    // Access Time Array


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['CoId']) && $_GET['CoId'] != "" ? $sCoId = $_GET['CoId'] : $sCoId = "";
    isset($_GET['cpy']) && $_GET['cpy'] != "" ? $nCompanyId = $_GET['cpy'] : $nCompanyId = 0;
    isset($_GET['at']) && $_GET['at'] != "" ? $nAccessTime = $_GET['at'] : $nAccessTime = 0;
    isset($_POST['at']) && $_POST['at'] != "" ? $nAccessTime = SecureInput($_POST['at']) : "";


    if ($nAccessTime > 0) {
        $sPwKey = GrantedAccess($_POST, $aShowEntry, $aAccessTime, $nAccessTime, $sCoId, $nCDbId, $nCompanyId);
    }


    if ($sCoId != "") {
        $aShowEntry = GetShowEntryByContractId($sCoId);                    // Bestehendes Show Eintrag aus DB lesen
        //DebugArray($aShowEntry, "ContractShowAccess - ". __FUNCTION__ ." - ". __LINE__ ." - aShowEntry", DEBUG_LOGFILE);
    }


//---
//- JavaScript
//---
    $sJs = "	

			function ContractShowAccessClose()
			{
				window.close();
			} // ContractShowAccessClose()


			function GrantAccess(nMenuID, sCoId, nCDbId, nCompanyId)
			{
				document.data.action='ContractsShowAccess.php?B='+nMenuID+'&CoId='+sCoId+'&key='+nCDbId+'&cpy='+nCompanyId+'';
				document.data.submit();
			} // GrantAccess()


		";


//---
//- HTML Header Bereich erzeugen
//---
    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);        // HTML Header aufbauen (lib)
    HtmlBody(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sTitle,
        $sOriginalFile,
        $sMode,
        $sHelpFile,
        $sMsg,
        "",
        "",
        "",
        "",
        "",
        "",
        100
    );


//---
//- Menu Eigener Daten-/Tabellenbereich 
//---
    ContractShowAccessOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $aShowEntry,
        $nCDbId,
        $sCoId,
        $nCompanyId,
        $aAccessTime,
        $nAccessTime,
        $sPwKey
    );


//---
//- HTML Foot Bereich erzeugen
//---
    HtmlBodyFoot($sName);                                                // HTML Bodyende (lib)
    HtmlFoot($sName);                                                    // HTML Seitenende (lib)


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	ContractShowAccessOut									-
//- Descript	:	Ausgabe der Contract Show Access Maske zum Anlegen		-
//-						eines temporaeren Logins							-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(int)	 $nCDbId		- Contract Referenz ID			-
//-					(string) $sCoId			- Contract ID					-
//-					(int)	 $nCompanyID	- Company ID					-
//-					(array)	 $aAccessTime	- Access Time Array				-
//-					(int)	 $nAccessTime	- Selektierte Access Time		-
//-					(string) $nAccessTime	- Password Key					-
//- Ret-Values	:	keine (void)											-
//- created		:	19.07.2013 - B. Fischer									-
//- change		:	27.04.2017 - B. Fischer									-
//-						- ProposedListOnly eingebunden						-
//-					15.11.2017 - B. Fischer									-
//-						- UploadTransitFolder eingebunden					-
//---------------------------------------------------------------------------

    function ContractShowAccessOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $aShowEntry,
        $nCDbId,
        $sCoId,
        $nCompanyId,
        $aAccessTime,
        $nAccessTime,
        $sPwKey
    ) {
        $nProposedListOnly = null;
        $sStyle = null;
        $nUploadTransitFolder = null;
        $nDefIdx = 1;                                                    // Default Index
        $nAnzTabs = 6;                                                    // Anz. Tabs

        HTMLSpaceline("ohne_rahmen", 1, 0, 5);                            // Leerzeile
        HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;");
        HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");

        HtmlTrOpen();                                                    // TR oeffnen
        echo "<TD class='norm_text ohne_rahmen' colspan='".$nAnzTabs."'> Select Access Time:\n";
        echo "<SELECT name='at' id='at'>\n";

        foreach ($aAccessTime AS $nKey => $aAccessTimeEntry) {
            $nAccessTime == $nKey ? $sSelected = "selected" : $sSelected = "";
            echo "<OPTION value='".$nKey."' ".$sSelected."> ".$aAccessTimeEntry."</OPTION>\n";
        } // foreach

        echo "</SELECT>\n";
        echo "</TD>\n";

        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Proposed List Only: ", "ohne_rahmen text_norm", "", 2);
        $sProposedListOnlyChk = $aShowEntry[$nDefIdx]['OnlyProposedList'] == 1 ? "checked" : "";
        HtmlMakeInputField(
            "ProposedListOnly",
            "checkbox",
            "",
            $nProposedListOnly,
            false,
            $sStyle,
            $sProposedListOnlyChk,
            "",
            1,
            "class='ohne_rahmen'"
        );
        HtmlLeerTd(3, "ohne_rahmen");                                    // Leeres Tab
        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Upload Transit Folder: ", "ohne_rahmen text_norm", "", 2);
        $sUploadTransitFolderChk = $aShowEntry[$nDefIdx]['UploadTransitFolder'] == 1 ? "checked" : "";
        HtmlMakeInputField(
            "UploadTransitFolder",
            "checkbox",
            "",
            $nUploadTransitFolder,
            false,
            $sStyle,
            $sUploadTransitFolderChk,
            "",
            1,
            "class='ohne_rahmen'"
        );
        HtmlLeerTd(1, "ohne_rahmen");                                    // Leeres Tab
        HtmlMakeInputField(
            "SetAccess",
            "button",
            "button_border",
            "Set access",
            true,
            "",
            "",
            "onclick=\"javascript:GrantAccess('".$nMenuID."', '".$sCoId."', '".$nCDbId."', '".$nCompanyId."');\"",
            2,
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR schliessen

        $sPwKey = $aShowEntry[$nDefIdx]['PwKey'];                        // Bestehendes PW uebernehmen

        HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);                    // Leerzeile

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Temporary access with following data granted to:", "ohne_rahmen text_bold", "", $nAnzTabs);
        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Login: ", "ohne_rahmen text_norm", "", 2);
        HtmlMakeLabel($sCoId, "ohne_rahmen text_norm", "", ($nAnzTabs - 2));
        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Password: ", "ohne_rahmen text_norm", "", 2);
        HtmlMakeLabel($sPwKey, "ohne_rahmen text_norm", "", ($nAnzTabs - 2));
        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Expiration Date:", "ohne_rahmen text_norm", "", 2);
        HtmlMakeLabel($aShowEntry[$nDefIdx]['Expiration'], "ohne_rahmen text_norm", "", ($nAnzTabs - 2));
        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Created by:", "ohne_rahmen text_norm", "", 2);
        HtmlMakeLabel($aShowEntry[$nDefIdx]['LoginName'], "ohne_rahmen text_norm", "", ($nAnzTabs - 2));
        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("at:", "ohne_rahmen text_norm", "", 2);
        HtmlMakeLabel($aShowEntry[$nDefIdx]['Created'], "ohne_rahmen text_norm", "", ($nAnzTabs - 2));
        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("comment:", "ohne_rahmen text_norm", "", 2);
        HtmlMakeInputField(
            "comment",
            "text",
            "width_300px",
            $aShowEntry[$nDefIdx]['Comment'],
            false,
            "",
            "",
            "",
            ($nAnzTabs - 2),
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR schliessen

        HtmlTrOpen();                                                    // TR oeffnen
        HtmlMakeLabel("Send access info Mail to:", "ohne_rahmen text_norm", "", 2);
        HtmlMakeInputField(
            "eMailaddr",
            "text",
            "width_300px",
            $aShowEntry[$nDefIdx]['eMailAdr'],
            false,
            "",
            "",
            "",
            ($nAnzTabs - 2),
            "class='ohne_rahmen'"
        );
        HtmlTrClose();                                                    // TR schliessen
        HtmlSubTableEnd();                                                // Tabelle schliessen
    } // ContractShowAccessOut()


//---------------------------------------------------------------------------
//- Name		:	CreateShowPw											-
//- Descript	:	temporaeres Password erzeugen							-
//- Args		:	keine (void)											-
//- Ret-Values	:	(string) $sNewPass		- Erzeugtes Password			-
//- created		:	19.07.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function CreateShowPw()
    {
        require_once('lib/cl_createPW.php');                            // PW Class
        $pw = new cl_createPW();                                    // Neues PW Objekt
        $i = 0;                                                    // Sicherheitszaehler
        $bNoPw = false;                                                // PW erzeugt ?
        $db = new db();                                                // Neue DB Class

        do {
            $sNewPass = $pw->GetRandomPassword(8);                        // PW erzeugen
            $i++;                                                        // Sicherheitszaehler erhoehen

            if ($i > 10000)                                                // Nach 10000 Versuchen
            {
                $bNoPw = true;
                break;                                                    // Endlosschleife verlassen
            }

            $sSqlPw = "SELECT PwKey FROM ContractShowLogin WHERE PwKey='".$sNewPass."';";
            //ProtocN("ContractShowAccess: sSqlPw", $sSqlPw, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
            $aDummy = $db->execute($sSqlPw);
        } while ($db->num_rows() == 1);                                    // Solange bis neues PW gefunden

        unset($db);                                                        // DB Objekt zerstoeren
        unset($pw);                                                        // Objekt zerstoeren

        return $sNewPass;                                                // Temp PassKey zurueck
    } // CreateShowPw()


//---------------------------------------------------------------------------
//- Name		:	GetShowEntryByContractId								-
//- Descript	:	Bestehendes Show Login aus DB lesen						-
//- Args		:	(string) $sContractId	- Contract ID					-
//- Ret-Values	:	(array)  $aShowEntry	- Show Login Array				-
//- created		:	19.07.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetShowEntryByContractId($sContractId)
    {
        $sSql = "	SELECT 		csl.*
							, lu.LoginName									AS	LoginName
							, DATE_FORMAT(csl.ExpirationDate, '%d.%m.%Y')	AS	Expiration
							, DATE_FORMAT(csl.DateCreate, '%d.%m.%Y')		AS	Created

				FROM 		ContractShowLogin								AS	csl
				LEFT JOIN	lov_user										AS	lu	ON	lu.User_ID = csl.UserID
				WHERE 		ContractID = '".$sContractId."' 
			;";
        //ProtocN("ContractsShowAccess: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aShowEntry = $db->GetDBAssoc($sSql);
        unset($db);

        return $aShowEntry;
    } // GetShowEntryByContractId()


//---------------------------------------------------------------------------
//- Name		:	GrantedAccess											-
//- Descript	:	Accessdaten in die Datenbank speichern					-
//- Args		:	(array)	 $aPostData			- POST Daten Array			-
//-					(int) 	 $nAccessTime		- Selektierte Access Zeit	-
//-					(string) $sCoId				- Contract ID				-
//-					(int)	 $nContractRefId	- Contract Referenz ID		-
//-					(int)	 $nCompanyId		- Company ID				-
//- Ret-Values	:	(string) $sPwKey			- Tmp Password				-
//- created		:	19.07.2013 - B. Fischer									-
//- change		:	22.07.2013 - B. Fischer									-
//-						- SendAccessInfoMail()		eingebunden				-
//-					27.04.2017 - B. Fischer									-
//-						- $nProposedListOnly eingebunden					-
//-					15.11.2017 - B. Fischer									-
//-						- $nUploadTransitFolder eingebunden					-
//---------------------------------------------------------------------------

    function GrantedAccess($aPostData, $aShowEntry, $aAccessTime, $nAccessTime, $sCoId, $nContractRefId, $nCompanyId)
    {
        $sExpirationDate = null;
        global $bSqlExecAUS;                                            // Globaler Schalter fuer Speichern
        $nExistID = "";

        $sSqlExist = "SELECT ID FROM ContractShowLogin WHERE ContractID = '".$sCoId."';";
        //ProtocN("ContractShowAccess: sSqlExist", $sSqlExist, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDummy = $db->GetSqlValue($sSqlExist, $nExistID);
        unset($db);

        $sPwKey = CreateShowPw();                                        // neues Tmp Password erzeugen
        //protoc("ContractShowAccess - GrantedAccess : sPwKey", $sPwKey);

        if ($bSqlExecAUS == true) {
            printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
            DebugArray($aPostData);                                        // Debugausgabe des Arrays
        }


//---
//- Expiration Time festlegen
//---

        switch ($nAccessTime) {
            case 1:
                $sExpirationDate = "DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 1 DAY)";
//			$sExpirationDate = "DATEADD(day, 1, CURRENT_TIMESTAMP)";
                break;

            case 2:
                $sExpirationDate = "DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 1 WEEK)";
                break;

            case 3:
                $sExpirationDate = "DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 2 WEEK)";
                break;

            case 4:
                $sExpirationDate = "DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 1 MONTH)";
                break;

            case 5:
                $sExpirationDate = "DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 2 MONTH)";
                break;
        } // switch


        $sComment = SecureInput($aPostData['comment']);
        $eMailaddr = SecureInput($aPostData['eMailaddr']);
        isset($aPostData['ProposedListOnly']) ? $nProposedListOnly = 1 : $nProposedListOnly = 0;
        isset($aPostData['UploadTransitFolder']) ? $nUploadTransitFolder = 1 : $nUploadTransitFolder = 0;


//---
//- Datenbankeintrag schreiben
//---
        if ($nExistID != "")                                            // Update
        {
            $sSql = "	UPDATE 	ContractShowLogin 
					SET		ContractID				=	'".$sCoId."'
							, ContractRefID			=	".$nContractRefId."
							, PwKey					=	'".$sPwKey."'
							, DateCreate			=	CURRENT_TIMESTAMP
							, UserID				=	".$_SESSION['myid']."
							, CompanyID				=	".$nCompanyId."
							, ExpirationDate		=	".$sExpirationDate."
							, OnlyProposedList		=	".$nProposedListOnly."
							, UploadTransitFolder	=	".$nUploadTransitFolder."
							, Comment				=	'".$sComment."'
							, eMailAdr				=	'".$eMailaddr."'
							, Activ					=	1
					WHERE	ID = ".$nExistID."
				;";
        } else                                                            // Insert
        {
            $sSql = "	INSERT INTO ContractShowLogin
								(
									ContractID
									, ContractRefID
									, PwKey
									, DateCreate
									, UserID
									, CompanyID
									, ExpirationDate
									, OnlyProposedList
									, UploadTransitFolder
									, Comment
									, eMailAdr
									, Activ
								)
							VALUES
								(
									'".$sCoId."'
									, ".$nContractRefId."
									, '".$sPwKey."'
									, CURRENT_TIMESTAMP
									, ".$_SESSION['myid']."
									, ".$nCompanyId."
									, ".$sExpirationDate."
									, ".$nProposedListOnly."
									, ".$nUploadTransitFolder."
									, '".$sComment."'
									, '".$eMailaddr."'
									, 1
								)	
				;";
        }
        //ProtocN("ContractShowAccess: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

        if ($bSqlExecAUS == false) {

            $db = new db();
            $aDbResult = $db->execute($sSql);
            unset($db);
        } else {
            ProtocN("ContractShowAccess: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        }

        SendAccessInfoMail(
            $aShowEntry,
            $nContractRefId,
            $sCoId,
            $aAccessTime,
            $nAccessTime,
            $eMailaddr,
            $sExpirationDate,
            $nCompanyId,
            $sPwKey
        );

        return $sPwKey;
    } // GrantedAccess()


//---------------------------------------------------------------------------
//- Name		:	SendAccessInfoMail										-
//- Descript	:	Sendet eine Access Info Mail							-
//- Args		:	(int)    $nContrRefId	- Contract DB ID				-
//-					(string) $sCoId			- Contract ID					-
//-					(string) $sRoleID		- Role							-
//-					(int)	 $nList			- Contract Typ					-
//- Ret-Values	:	(string) $sMsg			- Mail Message					-
//- created		:	 8.05.2013 - B. Fischer									-
//- change		:	22.05.2013 - B. Fischer									-
//-						- $bActivateTestEmail + $sTestEmailAddress zuge-	-
//-							fuegt fuer Testmail Versandt					-
//-					10.07.2013 - B. Fischer									-
//-						- Contract ID in Messagetext eingebunden			-
//-					16.07.2013 - B. Fischer									-
//-						- global $bSendMail (Konfig) zugefuegt				-
//-					27.04.2017 - B. Fischer									-
//-						- Betreff geaendert zu OCTOPUS temporary access		-
//---------------------------------------------------------------------------

    function SendAccessInfoMail(
        $aShowEntry,
        $nContrRefId,
        $sCoId,
        $aAccessTime,
        $nAccessTime,
        $eMailaddr,
        $sExpirationDate,
        $nCompanyId,
        $sPwKey
    ) {
        $sMsg = null;
        global $bSendMail;                                                // Mail versenden?
        global $bActivateTestEmail;                                        // Test Email Adresse aktivieren
        global $sTestEmailAddress;                                        // Test Email Adresse

        $nDefIdx = 1;                                                    // Default DB Index

        //protoc("ContractsShowAccess - SendAccessInfoMail: nContrRefId", $nContrRefId, DEBUG_LOGFILE);

        if ($bSendMail == false)                                        // Mail deaktiviert
        {
            printf("<h1> TESTMODUS ... Es wird keine eMail versandt </h1><br>\n");
        }

        if ($eMailaddr != "") {
            $sText = "Mail send to: ".$eMailaddr."";
            $sMailText = "Please do NOT respond to this message. Thank you.\n\n";
            $sMailText .= "Dear Sir or Madam,

						you have been given a temporary access to the MRQ web system via which we organize the safe
						transit of MV ".GetShipnameByContractId($nContrRefId).".

						You can view the communication that is exchanged with the respective parties.

						Your access is valid for ".$aAccessTime[$nAccessTime]." (until ".$aShowEntry[$nDefIdx]['Expiration'].") after which it automatically expires.
						You are requested to keep this access confidential.

						Your Login data is as follows:

						URL: ".MY_URL."

						Name: ".$sCoId."

						Password: ".$sPwKey."

						Any login will be registered.
						If you encounter any problem, please advise.


						Kind regards

						".GetCompanyNameById($nCompanyId)."
						".$aShowEntry[$nDefIdx]['LoginName']."
					";
            //protoc("sMailText", $sMailText, DEBUG_LOGFILE);
            //ProtocN("ContractsShowAccess: eMailaddr", $eMailaddr, false, __FUNCTION__, __LINE__, "test.log");

            if ($bSendMail == true)                                        // Mail aktiviert
            {
                $sMsg = PostMail($eMailaddr, "", "", "OCTOPUS temporary access", $sMailText, $nContrRefId, "CA");

                if ($bActivateTestEmail == 1) {
                    echo "<script type='text/javascript'> alert('eMail Testmode: Send Mail to ".$sTestEmailAddress." instead ".$sText."'); </script>";
                } else {
                    echo "<script type='text/javascript'> alert('".$sText."'); </script>";
                }

            }
        } else {
            $sMsg = "ERROR - Found no Mail receiver!";
        }

        return $sMsg;
    } // SendAccessInfoMail()

?>