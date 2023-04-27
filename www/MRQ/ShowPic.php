<?php

//---------------------------------------------------------------------------
//- Name	:	ShowPic.php													-
//- Descript:	Anzeige von Bildern											-
//- created	:	25.06.2013 - B. Fischer										-
//- change	:	01.10.2014 - B. Fischer										-
//-					- sType PCASP zugefuegt									-
//-																			-
//- 			 8.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ShowPicOut();
GetPicData();
*/

require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');									// Lib Funktionen

//ShowGET();
//ShowPOST();


//---
//- Vars belegen
//---
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "ShowPic";										// Name HTML Funktion
$sHelpFile		= "";												// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET['mode'];									// Modus uebernehmen
$nDsnr			= $_GET['key'];										// Datensatznummer
$sTitle			= "Show Picture";									// Fenstertitel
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
isset($_GET['F']) 	&& $_GET['F']	!= "" ? $nFileId 	= $_GET['F'] 	: $nFileId		= 0;
isset($_GET['k']) 	&& $_GET['k']	!= "" ? $sKat 	 	= $_GET['k'] 	: $sKat			= "";
isset($_GET['fn']) 	&& $_GET['fn']	!= "" ? $sFileName 	= $_GET['fn'] 	: $sFileName	= "";
isset($_GET['c']) 	&& $_GET['c']	!= "" ? $nClientId	= $_GET['c'] 	: $nClientId	= 0;
isset($_GET['t']) 	&& $_GET['t']	!= "" ? $sType		= $_GET['t'] 	: $sType		= 0;

//printf("sKat=(%s), nFileId=(%s), sFileName=(%s), sType=(%s), nClientId=(%s)<br>\n", $sKat, $sFileId, $sFileName, $sType, $nClientId);


//---
//- Fileinfo aus DB lesen
//---
if ($sKat == "")
{
	$sFileName = match ($sType) {
     "PuI" => "uploads/PuI/". $nClientId ."/". $sFileName ."",
     "PCASP" => "uploads/Client/". $nClientId ."/PCASP/". $sFileName ."",
     default => "uploads/". $nClientId ."/". $sType ."/". $sFileName ."",
 }; // switch

	$sBodyFunction = "<body id='myBody' onresize='refreshSize();'>";
}
else
{
	$sFileName = GetFileName($sKat, $nFileId);
	$sBodyFunction = "<body id='myBody' onresize='refreshSize();' onload=\"SetMenu();\">";
}


//---
//- JavaScript
//---
$sJs =  "

			function ajaxCall(obj, nWidth, nHeight, sTyp)
			{
				var strURL='AjxServer.php';							//Seite mit den moeglichen Orte als XML-Datei
				var xmlHttpReq = false;
		    	var self = this;

				self.xmlHttpReq = window.XMLHttpRequest ? self.xmlHttpReq = new XMLHttpRequest(): self.xmlHttpReq = new ActiveXObject('Microsoft.XMLHTTP'); 

		    	self.xmlHttpReq.open('POST', strURL, true);
		    	self.xmlHttpReq.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

		    	self.xmlHttpReq.onreadystatechange = function() 
				{
			        if (self.xmlHttpReq.readyState == 4)			//Sobald die Daten vom Server zurueckkommen 
			        {
						//alert('huhu'+self.xmlHttpReq.responseText);
						obj.innerHTML = self.xmlHttpReq.responseText;
					}
		    	}
		    	var querystring = 'Vers=SMS'+sTyp+'&Width='+nWidth+'&Height='+nHeight+'&File=". $sFileName. "';
		    	self.xmlHttpReq.send(querystring);					//Anfrage wird gesendet
			} // ajaxCall()


			function getWindowDimension() 
			{
				var height;
				var width;
				var dimension = new Array();

				if (window.innerHeight) 														// alle Browser ausser MS IE
					height = window.innerHeight;												// alle Browser ausser MS IE
				else if (document.documentElement && document.documentElement.clientHeight)		// MS IE 
					height = document.documentElement.clientHeight;								// MS IE
				else 
					height = 0;

				if (window.innerWidth) 															// alle Browser ausser MS IE
					width = window.innerWidth;													// alle Browser ausser MS IE
				else if (document.documentElement && document.documentElement.clientWidth) 		// MS IE
					width = document.body.offsetWidth;											// MS IE
				else 
					width = 0;

				dimension[0] = width;
				dimension[1] = height;

				return dimension;
			} // getWindowDimension()


			function refreshSize() 
			{
				windowDimension = getWindowDimension();
				totalWidth = windowDimension[0];
				totalHeight = windowDimension[1];	

				//alert(totalWidth+' x '+totalHeight);

				obj = document.getElementById('objfotoplatz');
				ajaxCall(obj, totalWidth, totalHeight, 'bild');		// Ajax Aufruf Bild mit Size
			} // refreshSize()


			function SetMenu()
			{
				window.opener.location.href='Menu.php';
			} // SetMenu()


		";


//---
//- HTML Header Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);		// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sOriginalFile, $sMode, $sHelpFile, $sMsg, $sBodyFunction, "", "", "", "", "", 100);


//---
//- Menu Eigener Daten-/Tabellenbereich 
//---
ShowPicOut($aBerechtigung, $nBerID, $nMenuID, $sFileName);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen --------------------------------------------------------------
//--- 



//---------------------------------------------------------------------------
//- Name		:	ShowPicOut												-
//- Descript	:	Bild ausgeben											-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menue ID						-
//-					(string) $sFileName		- Filename						-
//- Ret-Values	:	keine (void)											-
//- created		:	25.06.2013 - B. Fischer									-
//- change		:	 														-
//---------------------------------------------------------------------------

function ShowPicOut($aBerechtigung, $nBerID, $nMenuID, $sFileName)
{
	$nMaxBreite	= 600;
	$nMaxHoehe  = 400;

	$aSize = getimagesize($sFileName);
	$nBreite = $nWidth  = $aSize[0];
	$nHoehe = $nHeight = $aSize[1];

	if ($nHoehe > $nMaxHoehe)										// Grosse Bilder anpassen
	{
		while ($nHoehe > $nMaxHoehe)
		{
			$nHoehe = $nHoehe / 2;									// Hoehe halbieren
			$nBreite = $nBreite / 2;								// Breite halbieren
		} // while
	}

	$_SESSION['Width'] = $nBreite;
	$_SESSION['Height'] = $nHoehe;


//---
//- Frontbild anzeigen
//---
	HtmlTrOpen();													// TR Tag Oeffnen
	echo "<TD class='ohne_rahmen'>\n";
	echo "<TABLE class='ohne_rahmen width_100pr'>\n";
	HtmlTrOpen();													// TR Tag Oeffnen
	echo "<TD class='ohne_rahmen' align='center'>\n";
	echo "<DIV id='objfotoplatz'>\n";
	echo "<img alt='' src='". $sFileName ."' width='". $nBreite ."' height='". $nHoehe ."' border='0'>\n";	// width='240'
	echo "</DIV>\n";
	echo "</TD>\n";
	HtmlTrClose();													// TR Tag schliessen
	echo "</TABLE>\n";
	echo "</TD>\n";
	HtmlTrClose();													// TR Tag schliessen
} // ShowPicOut()


//---------------------------------------------------------------------------
//- Name		:	GetFileName												-
//- Descript	:	Filename fuer Anzeige aus DB lesen						-
//- Args		:	(string)  $sKat			- Kategorie						-
//-					(int)	  $nFileId		- File ID						-
//- Ret-Values	:	(string)  $sFileName	- Filename incl. Pfad			-
//- created		:	25.06.2013 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetFileName($sKat, $nFileId)
{
	$sSql = null;
    $nDefIdx	= 1;

	switch ($sKat)
	{
		case "GTM":
			$sSql = "	SELECT		gt.ID
									, gt.UplFileName 								AS	UplFileName 
									, gt.PathName 									AS	PathName 
									, DATE_FORMAT(gt.ActiveFrom, '%d.%m.%Y')		AS	ActiveFrom
									, DATE_FORMAT(gt.ActiveFrom, '%Y%m%d')			AS	ActiveFromTest
									, DATE_FORMAT(CURRENT_TIMESTAMP, '%Y%m%d')		AS	CurrentTest

						FROM		GeneralTerms									AS	gt
						INNER JOIN	(	SELECT 	MAX(ActiveFrom) 					AS	MaxActivFrom 
										FROM 	GeneralTerms 
										WHERE 	Category = ". $nFileId ."
												AND ActiveFrom IS NOT NULL 
												AND ValidFrom IS NOT NULL)			AS	p	ON gt.ActiveFrom = p.MaxActivFrom
						WHERE 		Category = ". $nFileId ."
						LIMIT		1
				;";
			break;

		default:
			break;
	} // switch
	//ProtocN("ShowPic: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	$db  	 = new db();
	$aDbData = $db->GetDBAssoc($sSql);
	unset($db);

	return $aDbData[$nDefIdx]['PathName'].$aDbData[$nDefIdx]['UplFileName']; 
} // GetFileName()





?>