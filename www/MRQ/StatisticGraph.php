<?php

//---------------------------------------------------------------------------
//- Name	: 	StatisticGraph.php											-
//- Descript:	Aufbau der HTML Page Statistic Charts						-
//- created	:	25.07.2017 - B. Fischer										-
//- change	:	19.09.2017 - B. Fischer										-
//-					- StatisticGraphOut()					geaendert		-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
StatisticGraphOut();
SetFilter();
*/


require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('wuerth.php');										// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen


// ShowGET();
// ShowPOST();


$bSqlExecAUS = false;												// speichern der Datensaetze


//---
//- Vars belegen
//---
$nUID			= $_SESSION['UID'];									// User ID
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "StatisticGraph";									// Name HTML Funktion
$sHelpFile		= "StatisticGraph";									// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET["mode"];									// Modus uebernehmen
$nDsnr			= $_GET["key"];										// Datensatznummer
$sTitle			= "Statistic charts";								// Tabellentitel
$bReadOnly		= true;												// Default nur Tabelle anzeigen
$nStartYear		= date('Y');										// Akt. Jahr
$nStartTo		= date('Y');										// Akt. Jahr
$nAnzTabs		= 8;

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


//---
//- HTML Ueberparameter auswerten
//---
isset($_POST['YearFrom'])	&& $_POST['YearFrom'] 	!= "" ? $nYearFrom		= SecureInput($_POST['YearFrom'])	: $nYearFrom 	= $nStartYear;
isset($_POST['YearTo'])		&& $_POST['YearTo'] 	!= "" ? $nYearTo		= SecureInput($_POST['YearTo'])		: ""; //$sDateTo 		= "";

//isset($_GET['fn']) 		&& $_GET['fn']		!= ""  ? $sRemoveFileName		= $_GET['fn'] 		: $sRemoveFileName	= "";



//---
//- JavaScript
//---
$sJs =  " 

			function CheckFromDate(Dieses)
			{
				nFromDate	= parseInt(Dieses.value, 10);
				nToDate		= parseInt(Dieses.value, 10) + 4;
				nToDate > ". date('Y') ." ? nToDate = ". date('Y') ." : '';
				//alert('nFromDate=('+nFromDate+'), nToDate=('+nToDate+')');
				document.getElementById('YearTo').value = nToDate;
			} // CheckFromDate()


			function ShowFilter(nMenuID)
			{
			//	alert('nMenuID=('+nMenuID+')');

				document.data.action='StatisticGraph.php?B='+nMenuID+'';
				document.data.submit();
			}

		";


//---
//- HTML Start Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);	// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nDsnr, "", "", "", "", 60, $aTmpArg, $nAnzTabs);

SetFilter($nMenuID, $nYearFrom, $nYearTo, $nAnzTabs);
StatisticGraphOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nYearFrom, $nYearTo, $nAnzTabs);


//---
//- HTML End Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	StatisticGraphOut										-
//- Descript	:	Statistic Charts anzeigen								-
//- Args		:	(array)	 $aBerechtigung		- Berechtigungsarray		-
//-					(int)	 $nBerID			- Berechtigungs ID			-
//-					(int) 	 $nMenuID			- Menue ID					-
//-					(string) $sName				- Programmname				-
//-					(array)	 $sOriginalFile		- Dieses php file			-
//-					(array)	 $sMode				- Modus						-
//-					(int) 	 $nYearFrom			- Jahr von					-
//-					(int) 	 $nYearTo			- Jahr bis					-
//-					(int)	 $nAnzTabs			- Anzahl Tabs				-
//- Ret-Values	:	keine (void)											-
//- created		:	25.07.2017 - B. Fischer									-
//- change		:	29.09.2017 - B. Fischer									-
//-						- InvoiceMrqChart zugefuegt							-
//---------------------------------------------------------------------------

function StatisticGraphOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sMode, $nYearFrom, $nYearTo, $nAnzTabs)
{
	HtmlTrOpen();													// TR Oeffnen
	echo "<TD colspan = '4' class='or'> <img src='makeBarChart.php?B=". $nMenuID ."&c=ConcludeChart&f=". $nYearFrom ."&t=". $nYearTo ."' border=0></TD>\n";
	HtmlLeerTd(1, "ohne_rahmen");									// Leere Tabfelder
	echo "<TD colspan = '4' class='or'> <img src='makeBarChart.php?B=". $nMenuID ."&c=InvoiceSumChart&f=". $nYearFrom ."&t=". $nYearTo ."' border=0></TD>\n";
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	echo "<TD colspan = '4' class='or'> <img src='makeBarChart.php?B=". $nMenuID ."&c=InvoiceMrqChart&f=". $nYearFrom ."&t=". $nYearTo ."' border=0></TD>\n";
	HtmlLeerTd(1, "ohne_rahmen");									// Leere Tabfelder
	HtmlLeerTd(4, "ohne_rahmen");									// Leere Tabfelder
	HtmlTrClose();													// TR Schliessen

} // StatisticGraphOut()


//---------------------------------------------------------------------------
//- Name		:	SetFilter											-
//- Descript	:	Filter Einstellungen setzen								-
//- Args		:	(int) 	 $nMenuID			- Menue ID					-
//-					(int) 	 $nYearFrom			- Jahr von					-
//-					(int) 	 $nYearTo			- Jahr bis					-
//-					(int)	 $nAnzTabs			- Anzahl Tabs				-
//- Ret-Values	:	keine (void)											-
//- created		:	25.07.2017 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SetFilter($nMenuID, $nYearFrom, $nYearTo, $nAnzTabs)
{
//---
//- From
//---
	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Year from", "ohne_rahmen text_norm", "text-align:right;", 1);
	HtmlMakeInputField("YearFrom", "text", "width_50px", $nYearFrom, false, "", "", "onchange=\"javascript:CheckFromDate(this);\"", 1, "class='ohne_rahmen' nowrap");

//---
//- To
//---
	HtmlMakeLabel("Year to", "ohne_rahmen text_norm", "text-align:right;", 1);
	HtmlMakeInputField("YearTo",   "text", "width_50px", $nYearTo,   false, "", "", "", 1, "class='ohne_rahmen' nowrap");

	HtmlMakeInputField("SetFilter", "button", "button_border", "Show", true, "", "", "onclick=\"javascript:ShowFilter('". $nMenuID ."');\"", 1, "class='ohne_rahmen'");
	HtmlLeerTd(($nAnzTabs - 4), "ohne_rahmen");						// Leere Tabfelder

	HtmlTrClose();													// TR Schliessen
	HTMLSpaceline("ohne_rahmen", $nAnzTabs, 1, 15);					// Leerzeile ausgeben (Abstand)

} // SetFilter()

?>