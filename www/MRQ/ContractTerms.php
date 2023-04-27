<?php

//---------------------------------------------------------------------------
//- Name	:	ContractTerms.php											-
//- Descript:	Contract Terms erfassen/anzeigen							-
//- created	:	 8.01.2013 - B. Fischer										-
//- change	:	11.01.2013 - B. Fischer										-
//-					- ContractTermsOut()			geaendert				-
//-				 8.03.2013 - B. Fischer										-
//-					- GetContractTerms() in LIB ausgelagert					-
//-				 7.05.2013 - B. Fischer										-
//-					- ContractTermsOut()			geaendert				-
//-					- nList (auch in JS) zugefuegt							-
//-				11.07.2013 - B. Fischer										-
//-					- ContractTermsUnload() 		geaendert				-
//-						Refresh auf opener Window							-
//-					- $nPricing + $sContract zugefuegt						-
//-				18.07.2013 - B. Fischer										-
//-					- ContractTermsOut()			geaendert				-
//-				 2.10.2013 - B. Fischer										-
//-					- OwnHtmlBody()					geaendert				-
//-				21.10.2013 - B. Fischer										-
//-					- ProposeContractTerms()		geaendert				-
//-				30.04.2014 - B. Fischer										-
//-					- CheckIfConcludeFrom1Side()	zugefuegt				-
//-					- ContractTermsOut()			geaendert				-
//-				13.06.2014 - B. Fischer										-
//-					- ProposeContractTerms()		geaendert				-
//-					- SetContractTerms()			geaendert				-
//-				20.10.2014 - B. Fischer										-
//-					- OwnHtmlBody()					geaendert				-
//-				 5.11.2014 - B. Fischer										-
//-					- ConvertStr(); -> LIB									-
//-				18.12.2014 - B. Fischer										-
//-					- JS:ViewTextTemplates()		zugefuegt				-
//-					- GetTextTemplateText()			zugefuegt				-
//-					- ContractTermsOut()			geaendert				-
//-				 9.01.2015 - B. Fischer										-
//-					- ContractTermsOut()			geaendert				-
//-																			-
//-				14.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				20.11.2019 - B. Fischer 									-
//-					- $nWestafrica + $nIndianOcean eingebunden				-
//-					- ContractTermsOut()						geaendert	-
//-					- JS:ViewTextTemplates() Westafrica+IndiaOcean eingeb.	-
//-					- GetTextTemplateText()						geaendert	-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
    /*
    ContractTermsOut();
    CheckIfConcludeFrom1Side();
    GetTextTemplateText();
    OwnHtmlBody();
    ProposeContractTerms();
    SetContractTerms();
    */

    require_once('lib/constant.php');                                // Datenbankverbindung aufbauen
    require_once('lib/wuerth.php');                                    // Lib Funktionen
    require_once('lib/functions.php');                                    // Lib Funktionen
    require_once('lib/email.php');                                        // Lib Funktionen

//ShowGET();
//ShowPOST();

    define('MRQ', 0);                                // MRQ
    define('SO', 1);                                // Ship Owner
    define('PMSC', 2);                                // PMSC
    define('NEW_VOYAGE', 1);
    define('VIEW_NEW_VOYAGE', 2);                                    // unbenutzt
    define('CONTRACTED_VOYAGES', 3);
    define('CONCLUDED_CONTRACTS', 4);
    define('PROPOSED_CONTRACTS', 3);
    define('ACCEPTED_CONTRACTS', 6);
    define('COMPLETED_CONTRACTS', 7);


//---
//- Vars belegen
//---
    $aBerechtigung = $_SESSION['Auth'];                                // Berechtigungsarray
    $nMenuID = $_GET['B'];                                        // MenuID
    $nBerID = -1;                                                // BerechtigungsID
    $sName = "ContractTerms";                                    // Name HTML Funktion
    $sHelpFile = "ContractTerms";                                    // Hilfedatei
    $sOriginalFile = basename(__FILE__);                                // Original Filename
    $sMode = $_GET['mode'];                                    // Modus uebernehmen
    $nDsnr = $_GET['key'];                                        // Datensatznummer
    $sTitle = "Contract Terms";                                    // Fenstertitel
    $bDeb = false;                                            // Debugschalter
    $sReadOnly = true;                                                // Read Only Flag
    $sMsg = "";                                                // Fehlernachrichten
    $nDefIdx = 1;                                                // Default Index


//---
//- BerechtigungsID ermitteln
//---
    if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1) {
        die("Not authorized to use!!");
    }

    $aUserData = GetUserDetailsByUserId($_SESSION['UID']);                // Userdaten in Array ablegen
    $sRoleID = $aUserData[$nDefIdx]['role'];                            // Role ID merken


//---
//- HTML Ueberparameter auswerten
//---
    isset($_GET['CoId']) && $_GET['CoId'] != "" ? $nContractId = $_GET['CoId'] : $nContractId = 0;
    isset($_GET['DbId']) && $_GET['DbId'] != "" ? $nDbId = $_GET['DbId'] : $nDbId = 0;
    isset($_GET['r']) && $_GET['r'] != "" ? $nRole = $_GET['r'] : $nRole = 0;
    isset($_GET['li']) && $_GET['li'] != "" ? $nList = $_GET['li'] : $nList = 0;
    isset($_GET['p']) && $_GET['p'] != "" ? $nPricing = $_GET['p'] : $nPricing = 0;
    isset($_GET['cId']) && $_GET['cId'] != "" ? $sContract = $_GET['cId'] : $sContract = "";
    isset($_GET['CRep']) && $_GET['CRep'] != "" ? $nBack2Report = $_GET['CRep'] : $nBack2Report = "";
    isset($_GET['wa']) && $_GET['wa'] != "" ? $nWestafrica = $_GET['wa'] : $nWestafrica = 0;
    isset($_GET['io']) && $_GET['io'] != "" ? $nIndianOcean = $_GET['io'] : $nIndianOcean = 0;

    $aTmpArg['Back2Report'] = $nBack2Report;

//protoc("nList", $nList, DEBUG_LOGFILE);

    if (($sMode == "A") ||
        ($sMode == "D") ||
        ($sMode == "W")) {
        SetContractTerms($sMode, $nContractId, $nDbId, $nRole, $_POST, $_GET);
    }

    if ($sMode == "P") {
        ProposeContractTerms($nContractId, $nRole, $_POST, $_GET);
    }


//---
//- JavaScript
//---
    $sJs = "

			function ContractTermsUnload()
			{
				window.opener.document.data.action='Contracts.php?B=".$nMenuID."&li=".$nList."&p=".$nPricing."&CRep=".$nBack2Report."&cl=0&CoId=".$sContract."';		// Refresh des Opener Windows
				window.opener.document.data.submit();

				window.close();
			} // ContractTermsUnload()


			function TermAccepted(nMenuID, nContractRefId, nDbId, nRole, nList)
			{
 	 			document.data.action='".$sOriginalFile."?B='+nMenuID+'&CoId='+nContractRefId+'&DbId='+nDbId+'&r='+nRole+'&li='+nList+'&mode=A';
				document.data.submit();
			} // TermAccepted()


			function TermDeclined(nMenuID, nContractRefId, nDbId, nRole, nList)
			{
 	 			document.data.action='".$sOriginalFile."?B='+nMenuID+'&CoId='+nContractRefId+'&DbId='+nDbId+'&r='+nRole+'&li='+nList+'&mode=D';
				document.data.submit();
			} // TermDeclined()


			function TermPropose(nMenuID, nContractRefId, nRole, nList)
			{
 	 			document.data.action='".$sOriginalFile."?B='+nMenuID+'&CoId='+nContractRefId+'&r='+nRole+'&li='+nList+'&mode=P';
				document.data.submit();
			} // TermPropose()


			function TermWithdrawn(nMenuID, nContractRefId, nDbId, nRole, nList)
			{
 	 			document.data.action='".$sOriginalFile."?B='+nMenuID+'&CoId='+nContractRefId+'&DbId='+nDbId+'&r='+nRole+'&li='+nList+'&mode=W';
				document.data.submit();
			} // TermWithdrawn()


 	 		function ViewTextTemplates(nMenuId, nList, nReederId, nWestafrica, nIndianOcean)
			{
			 	var width	= 1380;
				var height	= 800;
			 	var left	= (screen.width  - width) / 2;
				var top		= (screen.height - height) / 2;

				window.open('TextTemplates.php?B='+nMenuId+'&bk=1&u='+nReederId+'&wa='+nWestafrica+'&io='+nIndianOcean+'&d=Spec', 'TextTemplates', 'top='+top+', left='+left+', width='+width+'px, height='+height+'px, alwaysRaised=yes, scrollbars=yes, resizable=yes, toolbar=no, menubar=no, titlebar=no, location=no, status=no');
			} // ViewTextTemplates()


		";


    HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);        // HTML Header aufbauen (lib)
    OwnHtmlBody(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sTitle,
        $sMode,
        $sOriginalFile,
        $sHelpFile,
        $sMsg,
        $sRoleID
    );


//---
//- Eigener Daten-/Tabellenbereich
//---
    ContractTermsOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sOriginalFile,
        $nContractId,
        $sRoleID,
        $nList,
        $nWestafrica,
        $nIndianOcean
    );


//---
//- HTML End Bereich erzeugen
//---
    if ($bExport == false) {
        HtmlBodyFoot($sName);                                            // Body Ende
        HtmlFoot($sName);                                                // HTML Seitenende (lib)
    }


//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	ContractTermsOut										-
//- Descript	:	Contract Terms editieren								-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(array)	 $sOriginalFile	- Dieses php file				-
//-					(int)	 $nContractId	- Contract ID					-
//-					(string) $sRoleID		- Role							-
//-					(int)	 $nList			- Contract Art					-
//- Ret-Values	:	keine (void)											-
//- created		:	 8.01.2013 - B. Fischer									-
//- change		:	11.01.2013 - B. Fischer									-
//-						- MRQ Anzeige mit farbigen Accept, Decline, Withdrawn-
//-					 7.05.2013 - B. Fischer									-
//-						- $nList zugefuegt. Nur in Proposted Contracts		-
//-							duerfen Terms angelegt werden.					-
//-						- Buttons nur, wenn Schreibberechtigung vorliegt	-
//-					18.07.2013 - B. Fischer									-
//-						- $_SESSION['TmpShow'] eingebunden					-
//-					30.04.2014 - B. Fischer									-
//-						- CheckIfConcludeFrom1Side() eingebunden um Propose--
//-							Box zu sperren, wenn von einer Seite concluded	-
//-					18.12.2014 - B. Fischer									-
//-						- GetTextTemplateText() eingebunden					-
//-					 9.01.2015 - B. Fischer									-
//-						- PMSC bekommt keine Textvorlagen					-
//-					20.11.2019 - B. Fischer									-
//-						- $nWestafrica, $nIndianOcean zugefuegt				-
//-						- GetTextTemplateText() mit Westafrica/Ind. Ocean	-
//---------------------------------------------------------------------------

    function ContractTermsOut(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sOriginalFile,
        $nContractId,
        $sRoleID,
        $nList,
        $nWestafrica,
        $nIndianOcean
    ) {
        $aContractTerms = [];                                        // leeres Array anlegen
        $nAnzCols = 3;
        $nRole = match($sRoleID){
        CLIENT_BROKER, CLIENT_REEDER => SO,
     CLIENT_PMSC => PMSC,
     default => MRQ,
 }; // switch

	$aContractTerms = GetContractTerms($nContractId);				// Contract Terms aus DB lesen
	//DebugArray($aContractTerms, "ContractTerms - ContractTermsOut: aContractTerms");

	$nAnzTerms = is_countable($aContractTerms) ? count($aContractTerms) : 0;							// Anzahl Contract Terms

	echo "<TR><TD class='ohne_rahmen' style='width:100%;'>\n";
	echo "<TABLE class='table' style='margin-top:10px;border:solid 1px;width:100%;'>\n";
 	echo "<thead ><TR>\n";
	echo "<TH colspan='".$nAnzCols."' class='tabheader' style='width:50%'> Terms </TH>\n";

	if ($nRole != MRQ) {
        echo "<TH class='tabheader' style='width:50%'> New Term </TH>\n";
    }
	echo "</TR>\n";


	echo "<TR>\n";
	$sMyStyle = "width:".(100 / $nAnzCols)."%;font-size:0pt;border:0px solid;";
	$sMyStyle2 = "width:".(100 / $nAnzCols)."%;font-size:0pt;border-right:1px solid black;border-bottom:0px solid;";
	HtmlLeerTd(1, "", $sMyStyle);
	HtmlLeerTd(1, "", $sMyStyle);
	HtmlLeerTd(1, "", $sMyStyle2);
	HtmlLeerTd(1, "ohne_rahmen");
	echo "</TR>\n";

	//ProtocN("ContractTerms: nList", $nList, false, __FUNCTION__, __LINE__);
	$bGesperrt = CheckIfConcludeFrom1Side($nContractId);
	//ProtocN("ContractTerms: nGesperrt", $nGesperrt, true, __FUNCTION__, __LINE__);

	if (isset($_SESSION['TmpShow']) && $_SESSION['TmpShow'] == 1) {
        $sNurLesen = "class='background_inactive' readonly";
    }        // Schreibschutz ON
    elseif ($bGesperrt == true) {
        $sNurLesen = "class='background_inactive' readonly";
    }        // Schreibschutz ON
    elseif ($nList == PROPOSED_CONTRACTS) {
        $sNurLesen = "";
    }                                            // Schreibschutz OFF
    else {
        $sNurLesen = "class='background_inactive' readonly";
    }		// Schreibschutz ON

	if ($nAnzTerms > 0)                                                // Terms vorhanden?
    {
        $nAnzTerms = $nAnzTerms * 2;                                // Anzahl verdoppeln wegen buttons

        foreach ($aContractTerms AS $nKey => $aContractTermsEntry)    // Alle Contract Terms
        {
            $sAccepted = 0;
            $sDeclined = 0;
            $sWithdrawn = 0;
            $sSoProposed = $aContractTermsEntry['SoBr_Proposed'] != "" ? $aContractTermsEntry['SoBr_Proposed'] : "";
            $sPmscProposed = $aContractTermsEntry['Pmsc_Proposed'] != "" ? $aContractTermsEntry['Pmsc_Proposed'] : "";
            $sSoWithdrawn = $aContractTermsEntry['SoBr_Withdrawn'] != "" ? $aContractTermsEntry['SoBr_Withdrawn'] : "";
            $sPmscWithdrawn = $aContractTermsEntry['Pmsc_Withdrawn'] != "" ? $aContractTermsEntry['Pmsc_Withdrawn'] : "";
            $sSoAccepted = $aContractTermsEntry['SoBr_Accepted'] != "" ? $aContractTermsEntry['SoBr_Accepted'] : "";
            $sPmscAccepted = $aContractTermsEntry['Pmsc_Accepted'] != "" ? $aContractTermsEntry['Pmsc_Accepted'] : "";
            $sSoDeclined = $aContractTermsEntry['SoBr_Declined'] != "" ? $aContractTermsEntry['SoBr_Declined'] : "";
            $sPmscDeclined = $aContractTermsEntry['Pmsc_Declined'] != "" ? $aContractTermsEntry['Pmsc_Declined'] : "";

            echo "<TR>\n";
            HtmlMakeLabel(
                $aContractTermsEntry['ContractTermsText'],
                "ohne_rahmen norm_text",
                "",
                $nAnzCols
            );        // Termtext anzeigen


//---
//- MRQ - Nur Terms anzeigen
//---
            if ($nRole == 0) {
                $sText = "";

                if ($sSoWithdrawn != "") {
                    $sText = "Withdraw: ".$sSoWithdrawn;
                    $sClass = "text_bold_rot";
                } elseif ($sPmscWithdrawn != "") {
                    $sText = "Withdraw: ".$sPmscWithdrawn;
                    $sClass = "text_bold_rot";
                } elseif ($sSoAccepted != "") {
                    $sText = "Accept: ".$sSoAccepted;
                    $sClass = "text_bold_gruen";
                } elseif ($sPmscAccepted != "") {
                    $sText = "Accept: ".$sPmscAccepted;
                    $sClass = "text_bold_gruen";
                } elseif ($sSoDeclined != "") {
                    $sText = "Decline: ".$sSoDeclined;
                    $sClass = "text_bold_rot";
                } elseif ($sPmscDeclined != "") {
                    $sText = "Decline: ".$sPmscDeclined;
                    $sClass = "text_bold_rot";
                }

                echo "<TR>\n";
                if ($sText != "") {
                    HtmlMakeLabel($sText, $sClass, "", $nAnzCols);
                }    // Termtext anzeigen
                else {
                    HtmlLeerTd($nAnzCols, $sClass);
                }
                echo "</TR>\n";
            }


//---
//- Ship Owner / Broker / PMSC  Terms + Proposebox anzeigen
//---
            if (($nKey == 1) &&                                        // Nur beim ersten Term die Textbox anzeigen
                ($nRole > 0))                                        // MRQ darf kein Text einstellen
            {
                echo "<TD rowspan='".($nAnzTerms)."' style='vertical-align:top;text-align:center;border:1px solid;'> 
					<textarea name='newterm' id='newterm' ".$sNurLesen." cols='100' rows='10' wrap='soft'></textarea>";
                echo "<BR><BR>\n";
                if ($sNurLesen == "") {
                    if ($aBerechtigung[$nBerID]['RW'] == 1) {
                        echo "<INPUT class='button_border width_70px'	name='Propose' 			id='Propose' 		title='Propose' 		type='button' value='Propose' 				onclick=\"javascript:TermPropose('".$nMenuID."', '".$nContractId."', '".$nRole."', '".$nList."');\">\n";

                        if ($sRoleID != CLIENT_PMSC) {
                            echo "<INPUT class='button_border' 			name='TextTemplates'	id='TextTemplates'	title='Text Templates' 	type='button' value='View text templates'	onclick=\"javascript:ViewTextTemplates('".$nMenuID."', '".$nList."', '".GetShipManagerFromContractByContractId(
                                    $nContractId
                                )."', '".$nWestafrica."', '".$nIndianOcean."');\">\n";
                        }
                    }
                }
                echo "</TD>\n";
            }
            echo "</TR>\n";


//---
//- SO + SO hat Proposed
//---
            if ($nRole > 0)                                            // MRQ bekommt keine Buttons
            {
                if (($nRole == SO) && ($sSoProposed != "")) {
                    if ($sPmscAccepted == "") {
                        $sAccepted = 0;

                        if ($sPmscDeclined == "") {
                            $sDeclined = 0;
                            $sSoWithdrawn == "" ? $sWithdrawn = 1 : $sWithdrawn = $sSoWithdrawn;
                        } else                                        // SO + Pmsc hat Declined
                        {
                            $sDeclined = $sPmscDeclined;            // Decline Datum eintragen
                            $sWithdrawn = 0;
                        }
                    } else                                            // SO + Pmsc hat Accepted
                    {
                        $sAccepted = $sPmscAccepted;                // Accept Datum eintragen
                        $sDeclined = 0;
                        $sWithdrawn = 0;
                    }
                }


//---
//-	SO + PMSC hat proposed
//---
                elseif (($nRole == SO) && ($sPmscProposed != ""))    // SO + Pmsc hat Proposed
                {
                    if ($sPmscWithdrawn == "") {
                        $sWithdrawn = 0;

                        if ($sSoAccepted == "") {
                            if ($sSoDeclined == "") {
                                $sAccepted = 1;
                                $sDeclined = 1;
                            } else                                    // SO + SO hat Declined
                            {
                                $sAccepted = 0;
                                $sDeclined = $sSoDeclined;            // Decline Datum eintragen
                            }
                        } else                                        // SO + PMSC hat Accepted
                        {
                            $sAccepted = $sSoAccepted;                // Accept Datum eintragen
                            $sDeclined = 0;
                        }
                    } else                                            // SO + PMSC hat withdrawn
                    {
                        $sAccepted = 0;
                        $sDeclined = 0;
                        $sWithdrawn = $sPmscWithdrawn;                // Withdrawn Datum eintragen
                    }
                }


//---
//-	PMSC + PMSC hat proposed
//---
                elseif (($nRole == PMSC) && ($sPmscProposed != ""))    // PMSC + Pmsc hat Proposed
                {
                    if ($sSoAccepted == "") {
                        $sAccepted = 0;

                        if ($sSoDeclined == "") {
                            $sDeclined = 0;
                            $sPmscWithdrawn == "" ? $sWithdrawn = 1 : $sWithdrawn = $sPmscWithdrawn;
                        } else {
                            $sDeclined = $sSoDeclined;                // Decline Datum eintragen
                            $sWithdrawn = 0;
                        }
                    } else                                            // PMSC + SO hat Accepted
                    {
                        $sAccepted = $sSoAccepted;                    // Accept Datum eintragen
                        $sDeclined = 0;
                        $sWithdrawn = 0;
                    }
                }


//---
//-	PMSC + SO hat proposed
//---
                elseif (($nRole == PMSC) && ($sSoProposed != ""))    // PMSC + SO hat Proposed
                {
                    if ($sSoWithdrawn == "") {
                        $sWithdrawn = 0;

                        if ($sPmscAccepted == "") {
                            if ($sPmscDeclined == "") {
                                $sAccepted = 1;
                                $sDeclined = 1;
                            } else                                    // PMSC + PMSC hat Declined
                            {
                                $sAccepted = 0;
                                $sDeclined = $sPmscDeclined;        // Decline Datum eintragen
                            }
                        } else                                        // PMSC + PMSC hat Accepted
                        {
                            $sAccepted = $sPmscAccepted;            // Accept Datum eintragen
                            $sDeclined = 0;
                        }
                    } else                                            // PMSC + SO hat withdrawn
                    {
                        $sWithdrawn = $sSoWithdrawn;                // Withdrawn Datum eintragen
                        $sAccepted = 0;
                        $sDeclined = 0;
                    }
                }


//---
//- Buttons ausgeben
//---
                echo "<TR>\n";

                if ($sAccepted == 1) {
                    if ($aBerechtigung[$nBerID]['RW'] == 1) {
                        echo "<TD colspan='1' nowrap><INPUT class='button_border width_70px' name='Accepted' id='Accepted' title='Accept' type='button' value='Accept' onclick=\"javascript:TermAccepted('".$nMenuID."', '".$nContractId."', '".$aContractTermsEntry['ID']."', '".$nRole."', '".$nList."');\"></TD>\n";
                    } else {
                        HtmlLeerTd(1);
                    }
                } elseif ($sAccepted != 0) {
                    echo "<TD colspan='1' class='text_bold_gruen' nowrap> Accepted: ".$sAccepted."</TD>\n";
                } else {
                    HtmlLeerTd(1);
                }

                if ($sDeclined == 1) {
                    if ($aBerechtigung[$nBerID]['RW'] == 1) {
                        echo "<TD colspan='1' nowrap><INPUT class='button_border width_70px' name='Declined' id='Declined' title='Decline' type='button' value='Decline' onclick=\"javascript:TermDeclined('".$nMenuID."', '".$nContractId."', '".$aContractTermsEntry['ID']."', '".$nRole."', '".$nList."');\"></TD>\n";
                    } else {
                        HtmlLeerTd(1);
                    }
                } elseif ($sDeclined != 0) {
                    echo "<TD colspan='1' class='text_bold_rot' nowrap> Declined: ".$sDeclined."</TD>\n";
                } else {
                    HtmlLeerTd(1);
                }

                if ($sWithdrawn == 1) {
                    if ($aBerechtigung[$nBerID]['RW'] == 1) {
                        echo "<TD colspan='1' nowrap><INPUT class='button_border width_70px' name='Withdrawn' id='Withdrawn' title='Withdraw' type='button' value='Withdraw' onclick=\"javascript:TermWithdrawn('".$nMenuID."', '".$nContractId."', '".$aContractTermsEntry['ID']."', '".$nRole."', '".$nList."');\"></TD>\n";
                    } else {
                        HtmlLeerTd(1);
                    }
                } elseif ($sWithdrawn != 0) {
                    echo "<TD colspan='1' class='text_bold_rot' nowrap> Withdrawn: ".$sWithdrawn."</TD>\n";
                } else {
                    HtmlLeerTd(1);
                }

                echo "</TR>\n";
            }
        } // foreach
    } else                                                            // keine Terms vorhanden
    {


//---
//- Leere Propose Box ausgeben
//---
        if ($nRole != MRQ) {
            $sContractText = "";

            if ($nRole == SO) {
                $sContractText = GetTextTemplateText($nContractId);
            }    // Auto Texte einfuegen

            echo "<TR>\n";
            HtmlLeerTd($nAnzCols, "ohne_rahmen", "width:50%;");
            echo "<TD style='vertical-align:top;text-align:center;border:1px solid;'> 
						<textarea name='newterm' id='newterm' ".$sNurLesen." cols='100' rows='10' wrap='soft'>".$sContractText."</textarea>";
            echo "<BR><BR>\n";

            if ($sNurLesen == "") {
                if ($aBerechtigung[$nBerID]['RW'] == 1) {
                    echo "<INPUT class='button_border width_70px'	name='Propose' 			id='Propose'		title='Propose' 		type='button' value='Propose' 				onclick=\"javascript:TermPropose('".$nMenuID."', '".$nContractId."', '".$nRole."', '".$nList."');\">\n";

                    if ($sRoleID != CLIENT_PMSC) {
                        echo "<INPUT class='button_border' 			name='TextTemplates'	id='TextTemplates'	title='Text Templates' 	type='button' value='View text templates'	onclick=\"javascript:ViewTextTemplates('".$nMenuID."', '".$nList."', '".GetShipManagerFromContractByContractId(
                                $nContractId
                            )."', '".$nWestafrica."', '".$nIndianOcean."');\">\n";
                    }
                }
            }
            echo "</TD>\n";
            echo "</TR>\n";
        }
    }

	echo "</TABLE>\n";
	echo "</TD></TR>\n";
} // ContractTermsOut()


//---------------------------------------------------------------------------
//- Name		: 	CheckIfConcludeFrom1Side								-
//- Descript	:	Pruefen, ob der Contract einseitig concluded wurde		-
//- Args		:   (int)  $nContractRefId	- Contract Ref ID				-
//- Ret-Values	:	(bool) $bGesperrt		- true wenn concluded sonst false-
//- created		:	30.04.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function CheckIfConcludeFrom1Side($nContractRefId)
    {
        $nDefIdx = 1;
        $bGesperrt = false;

        $sSql = "	SELECT		ConcludedByPmsc
							, ConcludedBySo
				FROM		Contracts 
				WHERE		ID = ".$nContractRefId."
			;";
        //ProtocN("ContractTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aContrStatus = $db->GetDBAssoc($sSql);
        unset($db);

        if (($aContrStatus[$nDefIdx]['ConcludedByPmsc'] != "") ||
            ($aContrStatus[$nDefIdx]['ConcludedBySo'] != "")) {
            $bGesperrt = true;
        }

        return $bGesperrt;
    } // CheckIfConcludeFrom1Side()


//---------------------------------------------------------------------------
//- Name		:	GetTextTemplateText										-
//- Descript	:	Auto Insert Text Templates aus DB lesen					-
//- Args		:	(int) 	 $nContractRefId	- Contract Ref ID			-
//-					(int)	 $nWestafrica		- Westafrica				-
//-					(int)	 $nIndianOcean		- Indian Ocean				-
//- Ret-Values	:	(string) $sText				- Auto Insert Text			-
//- created		:	18.12.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

    function GetTextTemplateText($nContractRefId, $nWestafrica = 0, $nIndianOcean = 0)
    {
        $sText = "";

        $sWhereAdd = $nWestafrica == 1 ? " AND tt.Westafrica = 1 " : "";
        $sWhereAdd .= $nIndianOcean == 1 ? " AND tt.IndianOcean = 1 " : "";

        $sSql = "	SELECT		tt.TextTemplate
				FROM 		Contracts			AS	c
				LEFT JOIN	TextTemplates		AS	tt	ON	tt.ReederID = c.CompanyID
				WHERE 		c.ID = ".$nContractRefId."
							AND tt.Aktiv = 1
							AND tt.AutoSpecNotification = 1
							".$sWhereAdd."
				ORDER BY	tt.LfdNr
			;";
        //ProtocN("ContractTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aText = $db->GetDBAssoc($sSql);
        unset($db);
        //DebugArray($aText, "ContractTerms - GetTextTemplateText - aText");

        foreach ($aText AS $aTextEntry) {
            $sText .= "\n".$aTextEntry['TextTemplate'];
        } // foreach

        return $sText;
    } // GetTextTemplateText()


//---------------------------------------------------------------------------
//- Name		: 	OwnHtmlBody												-
//- Descript	:	HTML Body erzeugen										-
//-																			-
//-					Eigene Body Funktion, da Abweichungen von Lib Version	-
//-																			-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//- 				(string) $sTitle		- HTML Seitentitel				-
//-					(bool) 	 $sMode			- Bearbeitungsmodus				-
//-					(string) $sOriginalFile	- Original Dateiname			-
//-					(string) $sHelpFile		- Hilfetext Dateiname			-
//-					(string) $sMsg			- Message (optional)			-
//-     	        (string) $sRoleID		- Role							-
//- Ret-Values	:	keine (void)											-
//- created		:	 9.01.2013 - B. Fischer									-
//- change		:	 2.10.2013 - B. Fischer									-
//-						- Separate Helpfiles je Role 						-
//-					20.10.2014 - B. Fischer									-
//-						- $bMrqHelp, $bPmscHelp, $bSmHelp zugefuegt			-
//---------------------------------------------------------------------------

    function OwnHtmlBody(
        $aBerechtigung,
        $nBerID,
        $nMenuID,
        $sName,
        $sTitle,
        $sMode,
        $sOriginalFile,
        $sHelpFile = "",
        $sMsg = "",
        $sRoleID = ""
    ) {
        global $sBgColor;                                                // Globale Background Color
        global $sBgColor2;                                                // Globale Background Color
        global $bMrqHelp;
        global $bPmscHelp;
        global $bSmHelp;

        if (strlen((string)$sBgColor) < 7) {
            $sBgColor = "#FFFFFF";
        }

        if ($sBgColor2 != "") {
            echo "<body style='background:linear-gradient(".$sBgColor.", ".$sBgColor2.") no-repeat; background-size: 100% auto; min-height: 100%;'>\n";
        } else {
            echo "<body style='background-color:".$sBgColor.";'>\n";
        }

        echo "		<form id='data' name='data' method='post' action=".$sOriginalFile.">\n";

        echo "<TABLE class='ohne_rahmen' style='width:100%;'>\n";
        echo "	<TR>\n";
        echo "		<TD class='ohne_rahmen'>&nbsp;\n";

        echo "<input type='button' class='button' value='Close' onclick=\"return ContractTermsUnload();\">\n";

        if ($sHelpFile != "") {
            $sHelpFileName = match($sRoleID){
            CLIENT_REEDER, CLIENT_BROKER => $bSmHelp == true ? "S_".$sHelpFile : "",
      CLIENT_PMSC => $bPmscHelp == true ? "P_".$sHelpFile : "",
      default => $bMrqHelp == true ? "M_".$sHelpFile : "",
  }; // switch

		if ($sHelpFileName != "") {
            echo "&nbsp;<input type='button' value='Help' class='menu_help' onclick=\"window.open('help/".$sHelpFileName.".pdf');\">\n";
        }
	}

        echo "	<TR>\n";
        echo "		<TD class='ohne_rahmen' height=40 valign=bottom>\n";
        echo "			<span class='title text_schatten' id='title'>&nbsp;&nbsp;".$sTitle."</span>\n";
        echo "		</TD>\n";
        echo "	</TR>\n";

        if ($sMsg != "") {
            echo "	<TR>\n";
            echo "		<TD class='ohne_rahmen' height=40px valign=bottom>\n";
            echo "			<span class='error' id='error'> ".$sMsg." </span>\n";
            echo "		</TD>\n";
            echo "	</TR>\n";
        }
    } // OwnHtmlBody()


//---------------------------------------------------------------------------
//- Name		:	ProposeContractTerms									-
//- Descript	:	Neuen Contract Term Proposen							-
//- Args		:	(int)	 $nContractId	- Contract Referenz ID			-
//-					(int)	 $nRole			- Role							-
//-					(array)	 $aPostData		- POST Daten					-
//-					(array)	 $aGetData		- GET Daten						-
//- Ret-Values	:	keine (void)											-
//- created		:	10.01.2013 - B. Fischer									-
//- change		:	21.10.2013 - B. Fischer									-
//-						- SendInfoMail() eingebunden						-
//- 				13.06.2013 - B. Fischer									-
//-						- InsertContractLastAction() eingebunden			-
//---------------------------------------------------------------------------

    function ProposeContractTerms($nContractId, $nRole, $aPostData, $aGetData)
    {
        $sTerm = SecureInput($aPostData['newterm']);                    // Text uebernehmen
        $sTerm = ltrim($sTerm);                                            // Fuehrende Blank loeschen
        $sTerm = ConvertStr($sTerm);                                    // Sonderzeichen konvertieren

        if ($sTerm == "")                                                // Leere Texte nicht speichern
        {
            return;
        }                                                        // zurueck

        $sMe = $_SESSION['whoiswho'];
        $sSaveDate = date('d.m.Y H:i:s')." - ".$sMe.":";
        $sTermText = $sSaveDate."<br>\n".$sTerm;

        $sSet = "";
        if ($nRole == SO) {
            $sSet = "SoBr_Proposed";
            $sRoleId = CLIENT_REEDER;
        } elseif ($nRole == PMSC) {
            $sSet = "Pmsc_Proposed";
            $sRoleId = CLIENT_PMSC;
        }

        $sSql = "	INSERT INTO ContractTerms 
						(
							ContractRefID,
							ContractTermsText,
							".$sSet."
						)
					VALUES
						(
							'".$nContractId."',
							'".$sTermText."',
							CURRENT_TIMESTAMP
						)
			;";
        //ProtocN("ContractTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDbResult = $db->execute($sSql);
        unset($db);

        InsertContractLastAction($nContractId, "Specific contract modifications changed.");
    } // ProposeContractTerms()


//---------------------------------------------------------------------------
//- Name		:	SetContractTerms										-
//- Descript	:	Contract Terms Zeitstemple speichern					-
//- Args		:	(string) $sMode			- Modus							-
//-					(int)	 $nContractId	- Contract Referenz ID			-
//-					(int)	 $nDbId			- Datensatz ID					-
//-					(int)	 $nRole			- Role							-
//-					(array)	 $aPostData		- POST Daten					-
//-					(array)	 $aGetData		- GET Daten						-
//- Ret-Values	:	keine (void)											-
//- created		:	10.01.2013 - B. Fischer									-
//- change		:	13.06.2013 - B. Fischer									-
//-						- InsertContractLastAction() eingebunden			-
//---------------------------------------------------------------------------

    function SetContractTerms($sMode, $nContractId, $nDbId, $nRole, $aPostData, $aGetData)
    {
        $sSet = null;
        switch ($sMode) {
            case "A":
                if ($nRole == SO) {
                    $sSet = "SoBr_Accepted = CURRENT_TIMESTAMP";
                } elseif ($nRole == PMSC) {
                    $sSet = "Pmsc_Accepted = CURRENT_TIMESTAMP";
                }
                break;

            case "D":
                if ($nRole == SO) {
                    $sSet = "SoBr_Declined = CURRENT_TIMESTAMP";
                } elseif ($nRole == PMSC) {
                    $sSet = "Pmsc_Declined = CURRENT_TIMESTAMP";
                }

                break;

            case "W":
                if ($nRole == SO) {
                    $sSet = "SoBr_Withdrawn = CURRENT_TIMESTAMP";
                } elseif ($nRole == PMSC) {
                    $sSet = "Pmsc_Withdrawn = CURRENT_TIMESTAMP";
                }

                break;

            default:
                break;
        } // switch

        $sSql = "UPDATE ContractTerms SET ".$sSet." WHERE ID = ".$nDbId.";";
        //ProtocN("ContractTerms: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
        $db = new db();
        $aDbResult = $db->execute($sSql);
        unset($db);

        InsertContractLastAction($nContractId, "Specific contract modifications changed.");
    } // SetContractTerms()


?>