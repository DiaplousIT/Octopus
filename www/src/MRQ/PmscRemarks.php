<?php

//---------------------------------------------------------------------------
//- Name	:	PmscRemarks.php												-
//- Descript:	Remarks erfassen/anzeigen									-
//- created	:	17.12.2012 - B. Fischer										-
//- change	:	16.01.2013 - B. Fischer										-
//-					- GET['E'] + $nEdit zugefuegt							-
//-				 8.10.2013 - B. Fischer										-
//-					- PmscRemarksOut()				geaendert				-
//-					- SavePmscRemarks()				geaendert				-
//-																			-
//- 			12.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
PmscRemarksOut();
SavePmscRemarks();
*/

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "PmscRemarks";									// Name HTML Funktion
$sHelpFile		= "";												// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET['mode'];									// Modus uebernehmen
$nDsnr			= $_GET['key'];										// Datensatznummer
$sTitle			= "PMSC Remarks";									// Fenstertitel
$bDeb			= false;											// Debugschalter
$sReadOnly		= true;												// Read Only Flag
$sMsg			= "";												// Fehlernachrichten


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['C']) 	&& $_GET['C']	!= "" ? $nPmscId	= $_GET['C'] 	: $nPmscId 	= 0;
isset($_GET['E']) 	&& $_GET['E']	!= "" ? $nEdit		= $_GET['E'] 	: $nEdit 	= 1;

if ($sMode == "save")
	SavePmscRemarks($_POST, $_GET);


//---
//- JavaScript
//---
$sJs =  "

			function PmscRemarksUnload()
			{
				window.close();
			} // PmscRemarksUnload()


			function PmscRemarksSave()
			{
 	 			document.data.action='". $sOriginalFile ."?B=". $nMenuID ."&mode=save&C=". $nPmscId ."';
				document.data.submit();
			} // PmscRemarksSave()

		";


HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);		// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nEdit);


//---
//- Eigener Daten-/Tabellenbereich
//---
PmscRemarksOut($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile, $nPmscId, $nEdit);


//---
//- HTML End Bereich erzeugen
//---
if ($bExport == false)
{
	HtmlBodyFoot($sName);											// Body Ende
	HtmlFoot($sName);												// HTML Seitenende (lib)
}



//---
//- Funktionen ----------------------------------------
//--- 


//---------------------------------------------------------------------------
//- Name		:	PmscRemarksOut											-
//- Descript	:	Remark editieren										-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(array)	 $sOriginalFile	- Dieses php file				-
//-					(int)	 $nPmscId		- PMSCID						-
//-					(int)	 $nEdit			- Edit Modus					-
//- Ret-Values	:	keine (void)											-
//- created		:	17.12.2012 - B. Fischer									-
//- change		:	16.01.2013 - B. Fischer									-
//-						- $nEdit zugefuegt. Nur Lesen Funktion eingebunden	-
//-					 8.10.2013 - B. Fischer									-
//-						- Remarks aus dropoffs und nicht mehr aus 			-
//-								PMSC_Points lesen							-
//---------------------------------------------------------------------------

function PmscRemarksOut($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile, $nPmscId, $nEdit)
{
	$sRemark = "";

	$sSql = " SELECT DISTINCT Remarks FROM dropoffs WHERE ID = ". $nPmscId .";";
	//ProtocN("PmscRemarks: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 	= new db();
	$aDummy	= $db->GetSqlValue($sSql, $sRemark);
	unset($db);

	$sAdd = $nEdit == 0 ? "class='background_inactive' readonly" : "";

	echo "	<TD style='text-align:center;border:0px solid;'> 
				<textarea ". $sAdd ." name='remark' id='remark' cols='100' rows='8' wrap='soft'>". $sRemark."</textarea></TD>\n";
} // PmscRemarksOut()


//---------------------------------------------------------------------------
//- Name		:	SavePmscRemarks											-
//- Descript	:	Remark speichern										-
//- Args		:	(array)	 $aPostData		- POST Daten					-
//-					(array)	 $aGetData		- GET Daten						-
//- Ret-Values	:	keine (void)											-
//- created		:	17.12.2012 - B. Fischer									-
//- change		:	 8.10.2013 - B. Fischer									-
//-						- Remarks in dropoffs und nicht mehr in 			-
//-								PMSC_Points speichern						-
//---------------------------------------------------------------------------

function SavePmscRemarks($aPostData, $aGetData)
{
	$nPmscId = SecureInput($aGetData['C']);
	$sRemark = SecureInput($aPostData['remark']);

	$sSql 	= "UPDATE dropoffs SET Remarks = '". ltrim((string) ConvertStr2JsStr($sRemark)) ."' WHERE ID = ". $nPmscId .";";
	//ProtocN("PmscRemarks: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db 		= new db();
	$aDbResult	= $db->execute($sSql);
	unset($db);
} // SavePmscRemarks()


?>
