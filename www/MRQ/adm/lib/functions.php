<?php

//---------------------------------------------------------------------------
//- Name	:	function.php												-
//- Descript:	Div. Funktionen fuer ADM Tool								-
//- created	:	21.01.2014 - B. Fischer										-
//- change	: 	27.05.2014 - B. Fischer										-
//-					- database_connection()					geaendert		-
//-				15.12.2014 - B. Fischer										-
//-																			-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

/* In dieser Lib enthaltene Funktionen

HtmlBody();
HtmlBodyFoot();
HtmlFoot();
HtmlHeader();
HtmlMakeLabel(),
HtmlTabHeader();
HtmlTabHeaderFoot();
HtmlTrClose();
HtmlTrOpen();
SaltPassword();
SecureInput();
*/



//---
//- LIB Funktionen ----------------------------------------
//--- 




//---------------------------------------------------------------------------
//- Name		: 	HtmlBody												-
//- Descript	:	HTML Body erzeugen										-
//- Args		:	(string) $sOriginalFile	- Original Dateiname			-
//- Ret-Values	:	keine (void)											-
//- created		:	21.01.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function HtmlBody($sTitle, $sOriginalFile)
{
	$nDefIdx = 1;

	echo "<body>\n";
	echo "<form id='data' name='data' method=post action=". $sOriginalFile .">\n";

	echo "<TABLE class='ohne_rahmen' style='width:50%'>\n";

	echo "<TR>\n";
	echo "<TD class='ohne_rahmen'>&nbsp;\n";
	echo "<input type='button' value='Close' class='button' onclick=\"location.href='MrqPW.php'\">\n";
	echo "</TD>\n";
	echo "</TR>\n";

	echo "<TR>\n";
	echo "<TD class='ohne_rahmen' height='40' valign=bottom>\n";
	echo "<span class='title text_schatten' id='title'>&nbsp;&nbsp;". $sTitle ."</span>\n";
	echo "</TD>\n";
	echo "</TR>\n";
} // HtmlBody()


//---------------------------------------------------------------------------
//- Name		: 	HtmlBodyFoot											-
//- Descript	:	HTML Tab Header Ende									-
//- Args		:	keine (void)											-
//- Ret-Values	:	keine (void)											-
//- created		:	21.01.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function HtmlBodyFoot()
{
	echo "</TABLE>\n";
	echo "</form>\n";
	echo "</body>\n";
} // HtmlBodyFoot()


//---------------------------------------------------------------------------
//- Name		: 	HtmlFoot												-
//- Descript	:	HTML Seitenende ausgeben								-
//- Args		:	keine (void)											-
//- Ret-Values	:	keine (void)											-
//- created		:	21.01.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function HtmlFoot()
{
	echo "</HTML>\n";
} // HtmlFoot()


//---------------------------------------------------------------------------
//- Name		:	HtmlHeader												-
//- Descript	:	HTML Header erzeugen									-
//- Args		:	(string) $sTitle		- HTML Seitentitel				-
//-					(string) $sFunction		- JavaScriptFunktion			-
//-					(string) $sJSFile		- Java Script File				-
//- Ret-Values	:	keine (void)											-
//- created		:	21.01.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function HtmlHeader($sTitle, $sFunction = "", $sJSFile = "")
{
	echo "<!DOCTYPE html PUBLIC '-//W3C//DTD HTML 4.01 Transitional//EN' 'http://www.w3.org/TR/html4/loose.dtd'>";
	echo "\n<HTML>\n";
	echo "<HEAD>\n";
	echo "<TITLE> ". $sTitle ."</title>\n";
	echo "<META http-equiv='X-UA-Compatible' content='IE=8' />\n";
	echo "<META http-equiv=Content-Type content=\"text/html; charset=iso-8859-1\">\n";
	echo "<META name='author' content='C@mper' />\n";
	echo "<META name='robots' content='noindex' />\n";
	echo "<link rel=\"stylesheet\" type=\"text/css\" href=\"css/lus.css\">\n";

	if ($sJSFile != "")
		echo "	<script type=text/javascript src=jscript/". $sJSFile .".js></script>\n";

	echo "<script type=text/javascript>\n";
	echo "<!--\n";
	echo "". $sFunction ."";
	echo "-->\n";
	echo "</script>\n";

	echo "</HEAD>\n";
} // HtmlHeader()


//---------------------------------------------------------------------------
//- Name		:	HtmlMakeLabel											-
//- Descript	:	HTML Eingabefeld erstellen oder wenn ReadOnly gesetzt	-
//-						Text nur Anzeigen									-
//- Args		:	(string)  $sLabel			- Feldbeschreibung			-
//-					(string)  $sLabelClass		- CSS Class	Label			-
//-					(string)  $sStyle			- Style format				-
//-					(int)	  $nColspan			- TD colspan				-
//-					(bool)	  $bMandantoryField	- Pflichtfeld				-
//-					(string)  $sTdAdd			- TD zusaetze				-
//- Ret-Values	:	keine (void)											-
//- created		:	21.01.2014 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function HtmlMakeLabel($sLabel, $sLabelClass = "", $sStyle = "", $nColspan = 1, $sTdAdd = "")
{
	$sStyle 	 != "" ?	$sStyle 	 = "style='".$sStyle."'" 		: $sStyle 		= "";
	$sLabelClass != "" ?	$sLabelClass = "class='".$sLabelClass."'" 	: $sLabelClass  = "";

	echo "<TD colspan=". $nColspan ." ". $sTdAdd ." ". $sLabelClass ." ". $sStyle ."> ". $sLabel ."</TD>\n";
} // HtmlMakeLabel()


//---------------------------------------------------------------------------
//- Name		: 	HtmlTabHeader											-
//- Descript	:	Tabellen Header fuer HTML Page erzeugen					-
//-						bzw. Spaltenueberschriften erzeugen.				-
//- Args		:	(string) $sName			- Name der HTML Page/Funktion...-
//- 				(array)  $aColumnheader	- Spaltenueberschriften			-
//-					(array)  $aDbFields		- Datenbank Felder				-
//-					(int)	 $nFilter 		- Filter						-
//-					(string) $sWrap			- Wrappen der Ueberschriftsspal.-
//-					(int)	 $nAnzLeer 		- Anzahl Leerfelder am Ende		-
//-					(string) $sShow			- Feld anzeigen					-
//-					(string) $sAddStr		- String wird angefuegt			-
//-					(bool)	 $bSort			- true Sortierung  zulassen		-
//-					(bool)	 $bReadOnly		- Nur Anzeige					-
//-					(bool)	 $bExport		- Export Version				-
//-					(array)	 $aColumsize	- Spaltenbreite					-
//-					(int)	 $nTableWidth	- Tabellenbreite				-
//- Ret-Values	:	keine (void)											-
//- created		:	21.01.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function HtmlTabHeader($aColumnheader, $aDbFields, $nFilter = 0, $sWrap = "nowrap", $nAnzLeer = 0, $sShow = "", $sAddStr = "", $bSort = false, $bReadOnly = false, $bExport = false, $aColumsize = [])
{
	$bExport == true ? $nBorder = 1  : $nBorder = 0;
	$bExport == true ? $nAnzLeer = 0 : "";

	echo "<TR><TD class='ohne_rahmen'>\n";
	echo "<TABLE class='table' style='margin-top:10px; border:solid 1px;width:100%'>\n";
	echo "<thead ><TR>\n";


//---
//- Tabellenspalten (Ueberschriften) ausgeben
//---
	foreach ($aColumnheader AS $nKey => $sHeader) 
	{
		$aDbFields[$nKey] != "" ? $sFn = $aDbFields[$nKey] : "";

		!empty($aColumsize) ? $sWidth = "width:".$aColumsize[$nKey].";" : $sWidth = "";
		echo "	<th class='tabheader' style='". $sWidth ." vertical-align:top;' ". $sWrap .">". $sHeader ."";

		if ($bSort == true)
		{
			echo "<span style='white-space:pre;'>";
			echo "&nbsp;&nbsp;<a href='javascript:funOrderTab(\"". $sFn ."\",\"". $nFilter ."\",\"". $sShow ."\",\"". $sAddStr ."\")'><img src='images/pfeil_oben_b.gif' border=0></a>".
				 "&nbsp;<a href='javascript:funOrderTab(\"". $sFn ."%20DESC\",\"". $nFilter ."\",\"". $sShow ."\",\"". $sAddStr ."\")'><img src='images/pfeil_unten_b.gif' border=0></a>";
			echo "</span>";
		}
		echo "</TH>\n";
 	} // foreach

	echo "</TR></thead>\n";
} // HtmlTabHeader()

//---------------------------------------------------------------------------
//- Name		: 	HtmlTabHeaderFoot										-
//- Descript	:	HTML Tab Header Ende									-
//- Args		:	keine (void)											-
//- Ret-Values	:	keine (void)											-
//- created		:	21.01.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function HtmlTabHeaderFoot()
{
	echo "</TABLE>\n";
	echo "</TD></TR>\n";
} // HtmlTabHeaderFoot


//---------------------------------------------------------------------------
//- Name:	 	HtmlTrClose													-
//- Descript:	HTML Table Row Close										-
//- Args:		keine (void) 												-
//- Ret-Values:	keine (void)												-
//- created:	18.01.2013 - B. Fischer										-
//- change:																	-
//---------------------------------------------------------------------------

function HtmlTrClose()
{
	echo "</TR>\n";
} // HtmlTrClose()


//---------------------------------------------------------------------------
//- Name:	 	HtmlTrOpen													-
//- Descript:	HTML Table Row Open											-
//- Args:		(string) $sTrAdd	- Add zum TR							-
//- Ret-Values:	keine (void)												-
//- created:	18.01.2013 - B. Fischer										-
//- change:																	-
//---------------------------------------------------------------------------

function HtmlTrOpen($sTrAdd = "")
{
	echo "<TR ". $sTrAdd .">\n";
} // HtmlTrOpen()


//---------------------------------------------------------------------------
//- Name		: 	SaltPassword											-
//- Descript	:	Verschluesseln von Passworten							-
//- Args		:	(string) $sPassword		- Password						-
//-					(int)	 $nSalt			- Salt Schluessel				-
//- Ret-Values	:	(string) 				- Verschluesseltes Password		-
//- created		:	21.01.2014 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SaltPassword($sPassword, $nSalt)
{
     return hash('sha256', $sPassword . $nSalt);
} //SaltPassword()


//---------------------------------------------------------------------------
//- Name		: 	SecureInput												-
//- Descript	:	Entfernen aller Sonderzeichen und Tags aus dem 			-
//-						per HTML eingegeben String, um Manipulationen		-
//-						wie z.B. Ausfuehren von eingegebenen Script in den 	-
//-						Feldern zu unterbinden								-
//- Args		:	(string)  $sPostVar		- Post Variable					-
//- Ret-Values	:	(string)  gereinigte Eingabe							-
//- created		:	21.01.2014 - B. Fischer									-
//- change		: 															-
//---------------------------------------------------------------------------

function SecureInput($sPostVar)
{
	//$sPostVar = mysql_real_escape_string($sPostVar); 
	return strip_tags(stripslashes($sPostVar));
} // SecureInput()

?>