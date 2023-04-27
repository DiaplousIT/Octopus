<?php


//---------------------------------------------------------------------------
//- Name	:	RegistManage.php											-
//- Descript:	Registrierungen Verwalten									-
//- created	:	30.01.2015 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
RegistrationOut();
GetRegistrations();
RegistAcquire();
RegistReject();
SelectFilter();
ShowDetails();
*/


require_once('lib/constant.php');  									// Datenbankverbindung aufbauen
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');


// ShowGET();
// ShowPOST();


$bSqlExecAUS = false;												// speichern der Datensaetze (Global)


//---
//- Vars belegen
//---
$aBerechtigung		= $_SESSION['Auth'];							// Berechtigungsarray
$nMenuID			= $_GET['B'];									// MenuID
$nBerID				= -1;											// BerechtigungsID
$nUID				= $_SESSION['UID'];								// User ID
$sRoleID			= $_SESSION['Role'];							// Role ID
$sName				= "RegistManage";								// Name HTML Funktion
$sJSFileName		= "";											// JavaScript File
$sBodyJSFileName	= "wz_tooltip";									// JavaScript File
$sHelpFile			= "RegistManage";								// Hilfedatei
$sOriginalFile  	= basename(__FILE__);							// Original Filename
$sMode 				= $_GET['mode'];								// Modus uebernehmen
$nDsnr				= $_GET['key'];									// Client ID
$sTitle				= "Registration Management";					// Fenstertitel
$bBack				= true;											// Ruecksprung / close
$bExport 			= false;										// Export -> csv File
$bDeb				= false;										// Debugschalter
$sMsg				= "";											// Fehlernachrichten
$nDefIdx			= 1;											// Default Index
$bShowDetails		= false;										// Details Anzeige AUS

//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");


//---
//- Userdaten festhalten
//---
$aUserData	= GetUserDetailsByUserId($nUID);						// Userdaten in Array ablegen

if ((strtoupper($aUserData[1]['position']) != "ADMIN") &&
	(strtoupper($aUserData[1]['position']) != "EDIT_INTERN"))
	header("Location:Menu.php");

$sRoleID	= $_SESSION['Role'];									// Role ID merken


//---
//- HTML Ueberparameter auswerten
//---
isset($_GET['filter'])		&& $_GET['filter']		!= ""	? $nFilter		 = $_GET['filter']		: $nFilter	= 1;
isset($_POST['filter'])		&& $_POST['filter']		!= ""	? $nFilter		 = $_POST['filter']		: "";


//---
//- JavaScript
//---
$sJs =  "

			function AcquireRegist(nMenuId, sOriginalFile, nId)
			{
				//alert('Acquire Registration: nMenuId=('+nMenuId+'), nId=('+nId+')');
				document.data.action=sOriginalFile+'?B='+nMenuId+'&key='+nId+'&mode=ar';
				document.data.submit();
			} // AcquireRegist


			function DetailsRegist(nMenuId, sOriginalFile, nId)
			{
				//alert('Registration Details: nMenuId=('+nMenuId+'), nId=('+nId+')');
				document.data.action=sOriginalFile+'?B='+nMenuId+'&key='+nId+'&mode=sd';
				document.data.submit();
			} // DetailsRegist


			function funFilter(obj, sOriginalFile, nMenuId)
			{
				 var idx		= obj.selectedIndex;
				 var selected	= obj.options[idx].value;
				 var o 			= document.getElementById('reading');

				 if (o)
				 	o.innerHTML = 'reading data ...';

				 self.location=sOriginalFile+'?B='+nMenuId+'&filter='+selected+''; 
			} // funFilter()


			function TTPerform(nMenuId, sOriginalFile, nReederId, sMode)
			{
				//alert('TTPerform - nMenuId=('+nMenuId+'), sOriginalFile=('+sOriginalFile+'), sMode=('+sMode+')');

				switch (sMode)
				{
					case 'cancel':
						document.data.action=sOriginalFile+'?B='+nMenuId+'&u='+nReederId+'';
						document.data.submit();
						break;

					case 'edit':
					case 'save':
						document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'';
						document.data.submit();
						break;

				} // switch
			} // TTPerform()


			function RejectRegist(nMenuId, sOriginalFile, nId)
			{
				//alert('Reject Registration: nMenuId=('+nMenuId+'), nId=('+nId+')');
				document.data.action=sOriginalFile+'?B='+nMenuId+'&key='+nId+'&mode=r';
				document.data.submit();
			} // RejectRegist


		";


switch ($sMode)														// Modus auswerten
{
	case "ar":
		$sMsg = RegistAcquire($nDsnr);
		break;

	case "r":
		$sMsg = RegistReject($nDsnr);
		break;

	case "sd":
		$bShowDetails = true;
		break;
} // switch

$aTmpArg['bShowDetails'] = $bShowDetails;
$aTmpArg['nFilter'] = $nFilter;


//---
//- HTML Ausgabe
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID, $sJs);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", $nDsnr, "", "", "", "", 90, $aTmpArg);

if ($bShowDetails == true)
	ShowDetails($nDsnr, $nFilter);
else
{
	SelectFilter($nMenuID, $nFilter, $sOriginalFile);					// Filter auswaehlen
	RegistrationOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sRoleID, $sMode, $nFilter);	// Page ausgeben
}


//---
//- HTML Foot Bereich erzeugen
//---
HtmlBodyFoot($sName);												// HTML Bodyende (lib)
HtmlFoot($sName);													// HTML Seitenende (lib)



//---
//- Funktionen ----------------------------------------
//---



//---------------------------------------------------------------------------
//- Name		:	RegistrationOut											-
//- Descript	:	Registraturen anzeigen									-
//- Args		:	(array)  $sBerechtigung	- Berechtigungen				-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int) 	 $nMenuID		- Menue ID						-
//-					(string) $sName			- Name der HTML Page/Funktion...-
//-					(string) $sOriginalFile	- dieser Filename hier			-
//-					(int)	 $sRoleID		- Role ID						-
//-					(string) $sMode			- Modus							-
//-					(int)	 $nFilter		- Filter ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	30.01.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function RegistrationOut($aBerechtigung, $nBerID, $nMenuID, $sName, $sOriginalFile, $sRoleID, $sMode, $nFilter)
{
	$aRegist = [];
	$nZeile 		= 0;
	$aColumnheader	= ["Company Name", "Zip Code", "Town", "Country", "Contact Person", "Phone", "Mobile", "eMail", "Date"];
	$aDbFields		= ["CompanyName", "ZipCode", "Town", "Country", "ContactPerson", "Phone", "Mobile", "eMail", "Datum"];
	HtmlTabHeader($sName, $aColumnheader, $aDbFields, 0, "nowrap", 3);

	$aDbData = GetRegistrations($nFilter, 0);

	foreach($aDbData as $nDbKey => $aDbEntry)
	{
		HtmlTrOpen();												// TR Oeffnen
		$nId = $aDbEntry['ID'];										// Bnr ID

		foreach ($aDbFields as $nKey => $sFn)
		{
			$sText		= "";										// Ausgabetext
			$sStyle2 	= "";										// Style
			$sOption 	= "";										// Option
			$nShowArt	= 0;										// 0 = Anzeige, 1 = Inputfield

			if ($nZeile % 2 == 0)
				$sStyleFirst = "'";
			else
				$sStyleFirst = "'background-color:Gainsboro;";

			$sText = $aDbEntry[$sFn];

			switch ($sFn)											// Auswerten den Feldnamens
			{
				default:
					$sStyle2 	= "width:100px;white-space:nowrap;";
					break;
			} // switch

			$sStyle = "style=". $sStyleFirst . $sStyle2 ."'";

			switch ($sFn)
			{
				default:
					echo "<TD ". $sStyle .">". $sText ."</TD>\n";
					break;
			} // switch $sFn
		} // foreach

		$sStyle = "style=". $sStyleFirst . "'";


//---
//-	Buttons
//---
		HtmlMakeInputField("Registration", "button", "button_border", "Details", true, "", "",  "onclick=\"javascript:DetailsRegist('". $nMenuID ."', '". $sOriginalFile ."', '". $nId ."');\"", 1, "class=ohne_rahmen");

		switch ($nFilter)
		{
			case 1:													// current
				if ($aBerechtigung[$nBerID]['RW'] == 1)
				{
					HtmlMakeInputField("Registration", "button", "button_border", "Reject", true, "", "",  "onclick=\"javascript:RejectRegist('". $nMenuID ."', '". $sOriginalFile ."', '". $nId ."');\"", 1, "class=ohne_rahmen");
					HtmlMakeInputField("Registration", "button", "button_border", "Acquire", true, "", "", "onclick=\"javascript:AcquireRegist('". $nMenuID ."', '". $sOriginalFile ."', '". $nId ."');\"", 1, "class=ohne_rahmen");
				}
				else
					HtmlLeerTd(2, "ohne_rahmen");					// Leeres Feld anzeigen

				break;

			case 3:													// rejected
				if ($aBerechtigung[$nBerID]['RW'] == 1)
				{
					HtmlMakeInputField("Registration", "button", "button_border", "Acquire", true, "", "", "onclick=\"javascript:AcquireRegist('". $nMenuID ."', '". $sOriginalFile ."', '". $nId ."');\"", 2, "class=ohne_rahmen");
				}
				else
					HtmlLeerTd(2, "ohne_rahmen", "", $sStyle);		// Leeres Feld anzeigen

				break;

			default:
				HtmlLeerTd(2, "ohne_rahmen", "", $sStyle);			// Leeres Feld anzeigen
				break;
		} // switch

		HtmlTrClose();												// TR Schliessen
		$nZeile++;
	} // foreach
} // RegistrationOut()


//---------------------------------------------------------------------------
//- Name		:	GetRegistrations										-
//- Descript	:	Registraturen aus DB lesen								-
//- Args		:	(int)	 $nFilter		- Filter ID						-
//-					(int)	 $nDsnr			- Datensatz Nr					.
//- Ret-Values	:	(array)	 $aRegist		- Registrierungsdaten			-
//- created		:	30.01.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function GetRegistrations($nFilter, $nDsnr = 0)
{
	$sWhere = null;
 if ($nDsnr > 0)
		$sWhere = "WHERE ID = ". $nDsnr ." ";						// Datensatz mit ID lesen
	else
	{
		switch ($nFilter)
		{
			case 1:													// current
				$sWhere = "WHERE Aktiv = 1";
				break;

			case 2:													// acquired
				$sWhere = "WHERE Uebernommen = 1";
				break;

			case 3:													// rejected
				$sWhere = "WHERE Aktiv = 0 AND Uebernommen = 0";
				break;

			default:												// all
				break;
		} // switch
	}

	$sSql = "	SELECT		*
							, DATE_FORMAT(r.Datum, '%d.%m.%Y %H:%i')		AS	RegDatum
 				FROM		Regist											AS r
 				". $sWhere ."
 			;";
	//ProtocN("RegistManage: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	$db  	 = new db();
	$aRegist = $db->GetDBAssoc($sSql);
	unset($db);

	return $aRegist;												// Array zurueck
} // GetRegistrations()


//---------------------------------------------------------------------------
//- Name		:	RegistAcquire											-
//- Descript	:	Registratur uebernehmen									-
//- Args		:	(int)	 $nDsnr		- Datensatz ID						-
//- Ret-Values	:	(string) $sMsg		- Fehlermeldung						-
//- created		:	30.01.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function RegistAcquire($nDsnr)
{
	global $bSqlExecAUS;
	$sMsg = "";

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DIE DB GESCHRIEBEN! </h1><br>\n");

	$sSql = "	UPDATE 		Regist 
					SET 	Uebernommen = 1
							, Aktiv		= 0
					WHERE 	ID = ". $nDsnr ."
			;";

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("RegistManage: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg = "RegistManage: Problems occurred when saving<br>";
		}
	}
	else
		ProtocN("RegistManage: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // RegistAcquire()


//---------------------------------------------------------------------------
//- Name		:	RegistReject											-
//- Descript	:	Registratur ablehnen									-
//- Args		:	(int)	 $nDsnr		- Datensatz ID						-
//- Ret-Values	:	(string) $sMsg		- Fehlermeldung						-
//- created		:	30.01.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function RegistReject($nDsnr)
{
	global $bSqlExecAUS;
	$sMsg = "";

	if ($bSqlExecAUS == true)
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DIE DB GESCHRIEBEN! </h1><br>\n");

	$sSql = "	UPDATE 		Regist 
					SET 	Aktiv = 0
					WHERE 	ID = ". $nDsnr ."
			;";

	if ($bSqlExecAUS == false)
	{
		$db 		= new db();
		$aDbResult	= $db->execute($sSql);
		unset($db);

		if ($aDbResult == false)
		{
			ProtocN("RegistManage: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
			$sMsg = "RegistManage: Problems occurred when saving<br>";
		}
	}
	else
		ProtocN("RegistManage: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	return $sMsg;
} // RegistReject()


//---------------------------------------------------------------------------
//- Name		: 	SelectFilter											-
//- Descript	:	Filter Auswahl											-
//- Args		:	(int) 	 $nMenuID		- Menu ID						-
//-					(int)	 $nFilterID		- Filter ID						-
//-					(string) $sOriginalFile	- Dieses File hier				-
//- Ret-Values	:	keine (void)											-
//- created		:	30.01.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SelectFilter($nMenuID, $nFilterID, $sOriginalFile)
{
	HTMLSpaceline("ohne_rahmen", 1, 1, 15);							// Leerzeile ausgeben (Abstand)

	$aFilter = ['all', 'current', 'acquired', 'rejected'];		// Filterarray

	HtmlTrOpen();													// TR oeffnen
	echo "<TD class='norm_text ohne_rahmen'> Select:\n";
	echo "<SELECT class='width_100px' name='filter' id='filter' onchange=\"javascript:funFilter(this, '". $sOriginalFile ."', '". $nMenuID ."');\">\n";

	foreach ($aFilter AS $nKey => $sText)
	{
		$sSelect = $nFilterID == $nKey ? 'selected' : '';
		echo "<OPTION value='". $nKey ."' ". $sSelect .">$sText</OPTION>\n";
	} // foreach

	echo "</SELECT>\n";
	echo "&nbsp;&nbsp;<SPAN id='reading' class='ohne_rahmen info'>&nbsp;</SPAN>\n";
	echo "</TD>\n";
	HtmlTrClose();													// TR schliessen
} // SelectFilter()


//---------------------------------------------------------------------------
//- Name		: 	ShowDetails												-
//- Descript	:	Registrierungsdetails anzeigen							-
//- Args		:	(int) 	 $nDsnr			- Datensatz ID					-
//-					(int)	 $nFilter		- Filter ID						-
//- Ret-Values	:	keine (void)											-
//- created		:	30.01.2015 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function ShowDetails($nDsnr, $nFilter)
{
	$sValueClass = null;
 $nDefIdx = 1;
	$bReadOnly = true;

	$bReadOnly == true ? $sReadOnly  	= "readonly='readonly'" 	: $sReadOnly = "";
	$bReadOnly == true ? $sValueClass 	.= " background_inactive"  	: "";

	$aRegist = GetRegistrations($nFilter, $nDsnr);

	HtmlSubTableStart(2, "width_100pr", "border:dotted black 1px;", "", "RegistDetails");	// Subtable oeffnen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Company Name:", "ohne_rahmen text_norm" , "width:15%", 1);	// Label anzeigen
	HtmlMakeInputField("CompanyName", "text", "text_norm width_400px", $aRegist[$nDefIdx]['CompanyName'], $bReadOnly, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Zip Code / Town:", "ohne_rahmen text_norm", "", 1);	// Label anzeigen
	echo "<TD class='ohne_rahmen text_norm'>\n";
	echo "<INPUT ". $sReadOnly ." class='text_norm width_60px ". $sValueClass ."'  style='' name='ZipCode' id='ZipCode' title='ZipCode' type='text' value='". $aRegist[$nDefIdx]['ZipCode'] ."'>\n";
	echo "<INPUT ". $sReadOnly ." class='text_norm width_370px ". $sValueClass ."' style='' name='Town' id='Town' title='Town' type='text' value='". $aRegist[$nDefIdx]['Town'] ."'>\n";
	echo "</TD>\n";
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Street / Number:", "ohne_rahmen text_norm", "", 1);	// Label anzeigen
	echo "<TD class='ohne_rahmen text_norm'>\n";
	echo "<INPUT ". $sReadOnly ." class='text_norm width_400px ". $sValueClass ."' style='' name='Street' id='Street' title='Street' type='text' value='". $aRegist[$nDefIdx]['Street'] ."'>\n";
	echo "<INPUT ". $sReadOnly ." class='text_norm width_30px ". $sValueClass ."' style='' name='Number' id='Number' title='Number' type='text' value='". $aRegist[$nDefIdx]['Number'] ."'>\n";
	echo "</TD>\n";
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Country:", "ohne_rahmen text_norm", "", 1);		// Label anzeigen
	HtmlMakeInputField("Country", "text", "text_norm width_150px", $aRegist[$nDefIdx]['Country'], $bReadOnly, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Contact Person:", "ohne_rahmen text_norm", "", 1);	// Label anzeigen
	HtmlMakeInputField("ContactPerson", "text", "text_norm width_300px", $aRegist[$nDefIdx]['ContactPerson'], $bReadOnly, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Phone:", "ohne_rahmen text_norm", "", 1);		// Label anzeigen
	HtmlMakeInputField("Phone", "text", "text_norm width_150px", $aRegist[$nDefIdx]['Phone'], $bReadOnly, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Mobile:", "ohne_rahmen text_norm", "", 1);		// Label anzeigen
	HtmlMakeInputField("Mobile", "text", "text_norm width_150px", $aRegist[$nDefIdx]['Mobile'], $bReadOnly, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("eMail:", "ohne_rahmen text_norm", "", 1);		// Label anzeigen
	HtmlMakeInputField("eMail", "text", "text_norm width_200px", $aRegist[$nDefIdx]['eMail'], $bReadOnly, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Operations:", "ohne_rahmen text_norm", "", 1);	// Label anzeigen
	HtmlMakeInputField("Operations", "text", "text_norm width_300px", $aRegist[$nDefIdx]['Operations'], $bReadOnly, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlTrOpen();													// TR Oeffnen
	HtmlMakeLabel("Registration Date:", "ohne_rahmen text_norm", "", 1);	// Label anzeigen
	HtmlMakeInputField("RegistrationDate", "text", "text_norm width_100px", $aRegist[$nDefIdx]['RegDatum'], $bReadOnly, "", "", "", 1, "class=ohne_rahmen");
	HtmlTrClose();													// TR Schliessen

	HtmlSubTableEnd();												// Subtable schliessen
} // ShowDetails();

?>