<?php

//---------------------------------------------------------------------------
//- Name	:	ContractPricingDynamic.php									-
//- Descript:	Contract Pricing erfassen/anzeigen							-
//- created	:	17.01.2013 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ContractPricingOut();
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
$sName			= "ContractPricing";								// Name HTML Funktion
$sJSFileName	= "ContractPricing";								// JavaScript File
$sHelpFile		= "ContractPricing";								// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET['mode'];									// Modus uebernehmen
$nDsnr			= $_GET['key'];										// Datensatznummer
$sTitle			= "DEMO - Contract Pricing Details";						// Fenstertitel
$bDeb			= false;											// Debugschalter
$sReadOnly		= true;												// Read Only Flag
$sMsg			= "";												// Fehlernachrichten
$nDefIdx		= 1;												// Default Index


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");

$aUserData	= GetUserDetailsByUserId($_SESSION['UID']);				// Userdaten in Array ablegen
$sRoleID	= $aUserData[$nDefIdx]['role'];							// Role ID merken


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['r']) 		&& $_GET['r']		!= "" ? $nRole			= $_GET['r'] 		: $nRole		= 0;



//---
//- JavaScript
//---
$sJs =  "

//			var nLfdFeldNr 		= 2;
			var	nLfdDemobiliNr	= 2;
			var	nLfdMobiliNr	= 2;
			var	nLfdOtherCoNr	= 2;
			var nLfdPabNr		= 2;
			var nLfdPadoNr		= 2;
			var nLfdSecTeamNr	= 2;

		";


HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs, $sJSFileName);		// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $sRoleID, "", "", "", "", 100);


//---
//- Eigener Daten-/Tabellenbereich
//---
ContractPricingOut($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile, $nContractId, $sRoleID);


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
//- Name		:	ContractPricingOut										-
//- Descript	:	Contract Terms editieren								-
//- Args		:	(array)	 $aBerechtigung	- Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(array)	 $sOriginalFile	- Dieses php file				-
//-					(int)	 $nContractId	- Contract ID					-
//-					(string) $sRoleID		- Role							-
//- Ret-Values	:	keine (void)											-
//- created		:	 8.01.2013 - B. Fischer									-
//- change		:	11.01.2013 - B. Fischer									-
//-						- MRQ Anzeige mit farbigen Accept, Decline, Withdrawn-
//---------------------------------------------------------------------------

function ContractPricingOut($aBerechtigung, $nBerID, $nMenuID, $sOriginalFile, $nContractId, $sRoleID)
{
	$nAnzTabs 		= 9;
	$nDefIdx		= 1;
	$aPricingData 	= [];
	$bExport		= false;
	$sReadOnly		= true;

	$sReadOnly = $sRoleID == CLIENT_PMSC ? false : true;

	HtmlSubTableStart($nAnzTabs, "width_100pr", "border:dotted black 1px;");
	HtmlEmptyTabColums($nAnzTabs, "ohne_rahmen");

	HtmlTrOpen();																	// TR Oeffnen
	HtmlMakeLabel("Summary of expected costs:", "ohne_rahmen text_bold", "", 3);	// Headline
	HtmlLeerTd(4, "ohne_rahmen");													// leere Tabs
	HtmlMakeLabel("Total USD:", "ohne_rahmen text_bold", "text-align:center;", 1);	// Headline
	HtmlLeerTd(1, "ohne_rahmen");													// leere Tabs
	HtmlTrClose();																	// TR Schliessen

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);					// Leerzeile


//---
//- Security Team
//---
	HtmlTrOpen();
	HtmlMakeLabel("Security Team:", "ohne_rahmen text_bold", "", 2);
	echo "<TD colspan='". ($nAnzTabs - 2) ."' class='ohne_rahmen'>\n";
	echo "<TABLE id='SecurityTeam' style='border:1px dotted Gray;'>\n";
	HtmlEmptyTabColums(($nAnzTabs - 2), "ohne_rahmen");

	HtmlMakeInputField("SecTeamText[]",	  "text", 	"width_450px",	 "",	$sReadOnly, "", "", "", 3, "class='ohne_rahmen'", "", $bExport);
	HtmlMakeInputField("SecTeamSteps[]",  "text",	"", 			 "",	$sReadOnly, "", "", "onchange=\"javascript:CheckContractDate(this.value, this);\"", 1, "class='ohne_rahmen'", "", $bExport);
	HtmlMakeInputField("SecTeamAmount[]", "text", 	"width_80px",	 "",	$sReadOnly, "text-align:right;", "", "onchange=\"javascript:ContractDateOk(this);\"", 1, "class='ohne_rahmen'", "", $bExport);
	HtmlLeerTd(1, "ohne_rahmen");
	if ($sRoleID == CLIENT_PMSC)
		HtmlMakeInputField("SecTeamButton",  "button", 	"button_border", "add", true,  "", "", "onclick=\"javascript:PricingField('SecTeam');\"", 1, "class='ohne_rahmen'");
	else
		HtmlLeerTd(1, "ohne_rahmen");

	echo "</TABLE>\n";
	echo "</TD>\n";
	HtmlTrClose();

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);					// Leerzeile


//---
//- Mobilisation 
//---
	HtmlTrOpen();
	HtmlMakeLabel("Mobilisation:", "ohne_rahmen text_bold", "", 2);
	echo "<TD colspan='". ($nAnzTabs - 2) ."' class='ohne_rahmen'>\n";
	echo "<TABLE id='Mobilisation' style='border:1px dotted Gray;'>\n";
	HtmlEmptyTabColums(($nAnzTabs - 2), "ohne_rahmen");

	HtmlMakeInputField("MobiliText[]",	 "text", 	"width_450px",	 "",	$sReadOnly, "", "", "", 3, "class='ohne_rahmen'", "", $bExport);
	HtmlMakeInputField("MobiliSteps[]",	 "text",	"", 			 "",	$sReadOnly, "", "", "onchange=\"javascript:CheckContractDate(this.value, this);\"", 1, "class='ohne_rahmen'", "", $bExport);
	HtmlMakeInputField("MobiliAmount[]", "text", 	"width_80px",	 "",	$sReadOnly, "text-align:right;", "", "onchange=\"javascript:ContractDateOk(this);\"", 1, "class='ohne_rahmen'", "", $bExport);
	HtmlLeerTd(1, "ohne_rahmen");
	if ($sRoleID == CLIENT_PMSC)
		HtmlMakeInputField("MobiliButton", 	 "button", 	"button_border", "add", true,  "", "", "onclick=\"javascript:PricingField('Mobili');\"", 1, "class='ohne_rahmen'");
	else
		HtmlLeerTd(1, "ohne_rahmen");

	echo "</TABLE>\n";
	echo "</TD>\n";
	HtmlTrClose();


	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);					// Leerzeile


//---
//- Port Agency Boarding 
//---
	HtmlTrOpen();
	HtmlMakeLabel("Port Agency Boarding:", "ohne_rahmen text_bold", "", 2);
	echo "<TD colspan='". ($nAnzTabs - 2) ."' class='ohne_rahmen'>\n";
	echo "<TABLE id='PortAgencyBoarding' style='border:1px dotted Gray;'>\n";
	HtmlEmptyTabColums(($nAnzTabs - 2), "ohne_rahmen");

	HtmlMakeInputField("PabText[]",		"text", 	"width_450px",	 "",	$sReadOnly, "", "", "", 3, "class='ohne_rahmen'", "", $bExport);
	HtmlMakeInputField("PabSteps[]",	"text",		"", 			 "",	$sReadOnly, "", "", "onchange=\"javascript:CheckContractDate(this.value, this);\"", 1, "class='ohne_rahmen'", "", $bExport);
	HtmlMakeInputField("PabAmount[]",	"text", 	"width_80px",	 "",	$sReadOnly, "text-align:right;", "", "onchange=\"javascript:ContractDateOk(this);\"", 1, "class='ohne_rahmen'", "", $bExport);
	HtmlLeerTd(1, "ohne_rahmen");
	if ($sRoleID == CLIENT_PMSC)
		HtmlMakeInputField("PabButton",		"button", 	"button_border", "add", true,  "", "", "onclick=\"javascript:PricingField('Pab');\"", 1, "class='ohne_rahmen'");
	else
		HtmlLeerTd(1, "ohne_rahmen");

	echo "</TABLE>\n";
	echo "</TD>\n";
	HtmlTrClose();


	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);					// Leerzeile


//---
//- Port Agency Drop Off 
//---
	HtmlTrOpen();
	HtmlMakeLabel("Port Agency Drop Off:", "ohne_rahmen text_bold", "", 2);
	echo "<TD colspan='". ($nAnzTabs - 2) ."' class='ohne_rahmen'>\n";
	echo "<TABLE id='PortAgencyDropOff' style='border:1px dotted Gray;'>\n";
	HtmlEmptyTabColums(($nAnzTabs - 2), "ohne_rahmen");

	HtmlMakeInputField("PadoText[]",	"text", 	"width_450px",	 "",	$sReadOnly, "", "", "", 3, "class='ohne_rahmen'", "", $bExport);
	HtmlMakeInputField("PadoSteps[]",	"text",		"", 			 "",	$sReadOnly, "", "", "onchange=\"javascript:CheckContractDate(this.value, this);\"", 1, "class='ohne_rahmen'", "", $bExport);
	HtmlMakeInputField("PadoAmount[]",	"text", 	"width_80px",	 "",	$sReadOnly, "text-align:right;", "", "onchange=\"javascript:ContractDateOk(this);\"", 1, "class='ohne_rahmen'", "", $bExport);
	HtmlLeerTd(1, "ohne_rahmen");
	if ($sRoleID == CLIENT_PMSC)
		HtmlMakeInputField("PadoButton",	"button", 	"button_border", "add", true,  "", "", "onclick=\"javascript:PricingField('Pado');\"", 1, "class='ohne_rahmen'");
	else
		HtmlLeerTd(1, "ohne_rahmen");

	echo "</TABLE>\n";
	echo "</TD>\n";
	HtmlTrClose();


	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);					// Leerzeile


//---
//- Demobilisation 
//---
	HtmlTrOpen();
	HtmlMakeLabel("Demobilisation:", "ohne_rahmen text_bold", "", 2);
	echo "<TD colspan='". ($nAnzTabs - 2) ."' class='ohne_rahmen'>\n";
	echo "<TABLE id='Demobilisation' style='border:1px dotted Gray;'>\n";
	HtmlEmptyTabColums(($nAnzTabs - 2), "ohne_rahmen");

	HtmlMakeInputField("DemobiliText[]",	"text", 	"width_450px",	 "",	$sReadOnly, "", "", "", 3, "class='ohne_rahmen'", "", $bExport);
	HtmlMakeInputField("DemobiliSteps[]",	"text",		"", 			 "",	$sReadOnly, "", "", "onchange=\"javascript:CheckContractDate(this.value, this);\"", 1, "class='ohne_rahmen'", "", $bExport);
	HtmlMakeInputField("DemobiliAmount[]",	"text", 	"width_80px",	 "",	$sReadOnly, "text-align:right;", "", "onchange=\"javascript:ContractDateOk(this);\"", 1, "class='ohne_rahmen'", "", $bExport);
	HtmlLeerTd(1, "ohne_rahmen");
	if ($sRoleID == CLIENT_PMSC)
		HtmlMakeInputField("DemobiliButton", 	 "button", 	"button_border", "add", true,  "", "", "onclick=\"javascript:PricingField('Demobili');\"", 1, "class='ohne_rahmen'");
	else
		HtmlLeerTd(1, "ohne_rahmen");

	echo "</TABLE>\n";
	echo "</TD>\n";
	HtmlTrClose();


	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);					// Leerzeile


//---
//- Demobilisation 
//---
	HtmlTrOpen();
	HtmlMakeLabel("Other Costs:", "ohne_rahmen text_bold", "", 2);
	echo "<TD colspan='". ($nAnzTabs - 2) ."' class='ohne_rahmen'>\n";
	echo "<TABLE id='OtherCosts' style='border:1px dotted Gray;'>\n";
	HtmlEmptyTabColums(($nAnzTabs - 2), "ohne_rahmen");

	HtmlMakeInputField("OtherCoText[]",		"text", 	"width_450px",	 "",	$sReadOnly, "", "", "", 3, "class='ohne_rahmen'", "", $bExport);
	HtmlMakeInputField("OtherCoSteps[]",	"text",		"", 			 "",	$sReadOnly, "", "", "onchange=\"javascript:CheckContractDate(this.value, this);\"", 1, "class='ohne_rahmen'", "", $bExport);
	HtmlMakeInputField("OtherCoAmount[]",	"text", 	"width_80px",	 "",	$sReadOnly, "text-align:right;", "", "onchange=\"javascript:ContractDateOk(this);\"", 1, "class='ohne_rahmen'", "", $bExport);
	HtmlLeerTd(1, "ohne_rahmen");
	if ($sRoleID == CLIENT_PMSC)
		HtmlMakeInputField("OtherCoButton", 	"button", 	"button_border", "add", true,  "", "", "onclick=\"javascript:PricingField('OtherCo');\"", 1, "class='ohne_rahmen'");
	else
		HtmlLeerTd(1, "ohne_rahmen");

	echo "</TABLE>\n";
	echo "</TD>\n";
	HtmlTrClose();


//---
//- Grand Total 
//---
	HtmlTrOpen();															// TR Oeffnen
	HtmlMakeLabel("Grand Total:", "ohne_rahmen text_bold", "", 2);			// Headline
	HtmlMakeLabel("partly \"expected\"", "ohne_rahmen text_norm", "", 3);	// Headline
	HtmlLeerTd(2, "ohne_rahmen");											// leere Tabs
	HtmlMakeInputField("Grand Total",	"text", 	"text_bold",	 "",	false, "text-align:right;border:0;", "", "onchange=\"javascript:ContractDateOk(this);\"", 1, "class='ohne_rahmen text_bold'", "", $bExport);
	HtmlLeerTd(1, "ohne_rahmen");											// leere Tabs
	HtmlTrClose();															// TR Schliessen


//---
//- Comment
//---
	HtmlTrOpen();															// TR Oeffnen
	HtmlMakeLabel("Comment:", "ohne_rahmen text_bold", "", 2);				// Headline
	$sComment = "Amounts named under \"expected\" are base on a \"best guess\" - will be charged at actual.<br>All monetary amounts mentioned are in USD.<br>Any applicable local taxes will be charged additionally";
	HtmlMakeLabel($sComment, "ohne_rahmen text_norm", "", 7);				// Headline
	HtmlTrClose();															// TR Schliessen

	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 0, 5);							// Leerzeile

	HtmlTrOpen();															// TR Oeffnen
	HtmlLeerTd(2, "ohne_rahmen");											// leere Tabs
	$sComment = "The above is NO PRELIMINARY INVOICE but an information about expected cost.<br>The above proposal does not bind the PMSC until finally confirmed from either side.";
	HtmlMakeLabel($sComment, "ohne_rahmen text_norm", "", 7);				// Headline
	HtmlTrClose();															// TR Schliessen

	HtmlSubTableEnd();
} // ContractPricingOut()



?>