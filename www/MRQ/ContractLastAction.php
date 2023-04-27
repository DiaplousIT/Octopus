<?php

//---------------------------------------------------------------------------
//- Name	:	ContractLastAction.php										-
//- Descript:	Last Action eines Contracts anzeigen						-
//- created	:	10.07.2013 - B. Fischer										-
//- change	:	 4.11.2013 - B. Fischer										-
//-					- LastActionOut()						geaendert		-
//-				31.03.2013 - B. Fischer										-
//-					- GetContractDataById() local geloescht. LIB Version	-
//-						verwenden.											-
//-																			-
//-				14.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				21.07.2015 - B. Fischer										-
//-					- $nBack2Report zugefuegt								-
//-				30.01.2018 - B. Fischer										-
//-					- WITHOUT_PMSC_CONTRACTS eingebunden					-
//-					- LastActionOut()						geaendert		-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
LastActionOut();
SetzeLastActionSeen();
*/

require_once('lib/constant.php');
require_once ('lib/wuerth.php');									// Lib Funktionen


//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "ContractLastAction";								// Name HTML Funktion
$sHelpFile		= "";												// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET['mode'];									// Modus uebernehmen
$nDsnr			= $_GET['key'];										// Datensatznummer
$sTitle			= "Last actions in Contract";						// Fenstertitel
$bDeb			= false;											// Debugschalter
$sReadOnly		= true;												// Read Only Flag
$nDefIdx		= 1;												// Default Index
$sMsg			= "";												// Fehlernachrichten


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- Userdaten festhalten
//---
$sRoleId	= $_SESSION['Role'];									// Role ID merken


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['CoId']) 	&& $_GET['CoId']	!= "" ? $nContractId 	= $_GET['CoId'] 	: $nContractId	= 0;
isset($_GET['li']) 		&& $_GET['li']		!= "" ? $nList 			= $_GET['li'] 		: $nList		= 0;
isset($_GET['cf'])		&& $_GET['cf'] 		!= "" ? $nCancelFilter	= $_GET['cf']		: "";
isset($_GET['CRep'])	&& $_GET['CRep'] 	!= "" ? $nBack2Report	= $_GET['CRep']		: $nBack2Report = "";

$aTmpArg['Back2Report']  = $nBack2Report;


if ($nList == WITHOUT_PMSC_CONTRACTS)								// 11
{
	$nList = CONCLUDED_CONTRACTS;
	$nOldList = WITHOUT_PMSC_CONTRACTS;
	$aTmpArg['CancelFilter'] = WITHOUT_PMSC_CONTRACTS;
	$aTmpArg['OldList'] = WITHOUT_PMSC_CONTRACTS;
	$sTitle = "Transit";
}

//---
//- Mode / Key auswerten
//---
if ($nDsnr != "")
	SetzeLastActionSeen($nDsnr, $nContractId, $sRoleId);


//---
//- JavaScript
//---
$sJs =  "

			function LastActionClose(nBack2Report, nList)
			{
				if (nList != '11')
				{
					var form = window.opener.document.data;
					form.action='Contracts.php?B=". $nMenuID ."&li=". $nList ."&cf=". $nCancelFilter ."&CRep='+nBack2Report+'';
					form.submit();
				}

				window.close();
			} // LastActionClose()


			function SetLastActionSeen(nMenuID, nContrRefId, nList, nId)
			{
				document.data.action='ContractLastAction.php?B='+nMenuID+'&li='+nList+'&CoId='+nContrRefId+'&key='+nId+'';
				document.data.submit();
			} // SetLastActionSeen()


		";


//---
//- HTML Header Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);		// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sOriginalFile, $sMode, $sHelpFile, $sMsg, "", "", "", "", "", "", 100, $aTmpArg);


//---
//- Menu Eigener Daten-/Tabellenbereich 
//---
LastActionOut($aBerechtigung, $nBerID, $nMenuID, $nContractId, $sRoleId, $nList, $aTmpArg);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen --------------------------------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		:	LastActionOut											-
//- Descript	:	Letzte Aktionen am Contract anzeigen					-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(int) 	 $nContractId	- Contract ID					-
//-					(string) $sRoleID		- Role ID						-
//-					(int)	 $nList			- Listen Typ					-
//-					(array)	 $aTmpArg		- Temp Arg Array				-
//- Ret-Values	:	keine (void)											-
//- created		:	10.07.2013 - B. Fischer									-
//- change		:	 4.11.2013 - B. Fischer									-
//-						- ActionTime + SeenTime in Tabelle zugefuegt		-
//-					30.01.2018 - B. Fischer									-
//-						- $aTmpArg zugefuegt								-
//---------------------------------------------------------------------------

function LastActionOut($aBerechtigung, $nBerID, $nMenuID, $nContractId, $sRoleId, $nList, $aTmpArg)
{
	$sName = null;
 $nDefIdx		= 1;											// Default Index

	$aColumnheader	= ["Contract ID", "Last Action", "Performed by", "Date<br>(System)", "Time<br>(System)", "Viewed from", "Date<br>(System)", "Time<br>(System)", ""];
	$aDbFields		= ["ContractID", "ActionText", "DoneByUser", "ActionDate", "ActionTime", "SeenByUser", "SeenDate", "SeenTime", "Seen"];
	HtmlTabHeader($sName, $aColumnheader, $aDbFields);				// Tabelle mit Ueberschrift erzeugen (lib)

	$aContractData	= GetContractDataById($nContractId);
	//DebugArray($aContractData, "ContractLastAction - ". __FUNCTION__ ." - ". __LINE__ ." - aContractData", DEBUG_LOGFILE);	// Debugausgabe des Arrays

	$aLastAction 	= GetContractLastAction($sRoleId, $nContractId);
	//DebugArray($aLastAction, "ContractLastAction - ". __FUNCTION__ ." - ". __LINE__ ." - $aLastAction", DEBUG_LOGFILE);	// Debugausgabe des Arrays


//---
//- Daten anzeigen
//---
	foreach($aLastAction AS $aDbEntry)
	{
		$nSeenButton	= false;									// Seen Button anzeigen

		HtmlTrOpen();												// TR oeffnen

		foreach ($aDbFields AS $sFn)
		{
			$nId			= $aDbEntry['ID'];						// Contract ID
			$nContrRefId	= $aDbEntry['ContractRefID'];			// Contract Ref ID
			$sStyle2		= "";

			if ($nZeile % 2 == 0)
				$sStyleFirst = "background-color:Gainsboro;";
			else 
				$sStyleFirst = "background-color:#FFFFFF;color:#000000; ";

			if ($aDbEntry['SeenByUser'] == false)					// Status ungelsen
			{
				$nSeenButton = true;								// Seen Button aktivieren
				$sStyleFirst = "background-color:#FF0000;color:#FFFFFF ";	// Hintergrundfarbe komplett auf rot
			}

			$sFn != "" ? $sText = $aDbEntry[$sFn] : "";

			switch ($sFn)											// Auswerten den Feldnamens
			{
				case "ContractID":
					$sText = $aContractData[$nDefIdx]['ContractID'];
					break;

				case "Seen":										// Seen Button anzeigen
					if ($nSeenButton == true)
					{
						$nMyList = $aTmpArg['OldList'] == WITHOUT_PMSC_CONTRACTS ? WITHOUT_PMSC_CONTRACTS : $nList;
						$sText = "<input type='button' value='Seen' class='button_small' style='background-color:#DCDCDC;' onclick=\"javascript:SetLastActionSeen('". $nMenuID ."', '". $nContrRefId ."', '". $nMyList ."', '". $nId ."');\">\n";
					}
					break;

				default:											// Alles andere default
					$sStyle2 = "";
					break;
			} // switch

			$sStyle = $sStyleFirst . $sStyle2;
			HtmlMakeLabel($sText, "norm_text", $sStyle);			// Text anzeigen
		} // foreach

		HtmlTrClose();												// TR Schliessen
		$nZeile++;													// Zeilenzaehler erhoehen
	} // foraech
} // LastActionOut()


//---------------------------------------------------------------------------
//- Name		:	SetzeLastActionSeen										-
//- Descript	:	Last Action Eintrag auf Seen setzen						-
//- Args		:	(int)	 $nDsnr			- Datensatznummer				-
//-					(int)	 $nContractId	- Contract Ref ID				-
//-					(string) $sRoleId		- Role							-
//- Ret-Values	:	keine (void)											-
//- created		:	10.07.2012 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SetzeLastActionSeen($nDsnr, $nContractId, $sRoleId)
{
	switch ($sRoleId)
	{
		case CLIENT_REEDER:											// Reeder
		case CLIENT_BROKER:											// Broker
			$sSelect	= "SeenSO";
			$sSeenBy	= "SeenSoUserId";
			$sSeenDate	= "SeenSoDate";
			break;

		case CLIENT_PMSC:											// Pmsc
			$sSelect	= "SeenPmsc";
			$sSeenBy	= "SeenPmscUserId";
			$sSeenDate	= "SeenPmscDate";
			break;

		default:													// MRQ
			$sSelect	= "SeenMrq";
			$sSeenBy	= "SeenMrqUserId";
			$sSeenDate	= "SeenMrqDate";
			break;
	} // switch

	$sSql = "	UPDATE 	ContractLastAction 
				SET		". $sSelect ."		= 1,
						". $sSeenBy ."		= ". $_SESSION['myid'] .",
						". $sSeenDate ."	= CURRENT_TIMESTAMP
				WHERE	ID = ". $nDsnr ."
			;";
	//ProtocN("ContractLastAction: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 		= new db();
	$aDbResult	= $db->execute($sSql);
	unset($db);
} // SetzeLastActionSeen()


?>