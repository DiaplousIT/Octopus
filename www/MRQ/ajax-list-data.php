<?php

//---------------------------------------------------------------------------
//- Name	: 	ajax-list-data.php											-
//- Descript:	Autosuggest DropDown Liste									-
//- created	:	B. Fischer													-
//- change	:	16.06.2010 - B. Fischer										-
//-					- getProjektByLetters		zugefuegt					-
//-				11.12.2012 - B. Fischer										-
//-					- VesselInContract DB Abfrage geaendert					-
//-				11.10.2013 - B. Fischer										-
//-					- utf8_encode() eingebunden (Umlaute aus AJAX)			-
//-																			-
//-				15.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

require_once('lib/constant.php');
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');									// Locale Lib Funktion

$data = ''; // dies wird das Suchergebnis
if (!isset($_GET['letters'])) 
{
	echo $data;
	return;
}

$sFn = '';
if (isset($_GET['IMO'])) 
{
	$sFn = 'IMO'; 
}

if (isset($_GET['vessel'])) 
{
	$sFn = 'name'; 
}

if (isset($_GET['VesselInContract']))
	$sFn = "VesselInContract";

if (isset($_GET['MyBroker']))
	$sFn = "MyBroker";
	
if ($sFn == '') 
{
	echo $data;
	return;
}

$sInput = $_GET['letters']; // dies ist der Suchbegriff

// ProtocN("ajax-list-data: _GET ", print_r($_GET, true), false, __FUNCTION__, __LINE__, "test.log");
// ProtocN("ajax-list-data: sFn ", $sFn, false, __FUNCTION__, __LINE__, "test.log");

switch ($sFn) 
{
	case 'MyBroker':
		$sSql = "SELECT ID, Name FROM lov_clients WHERE deleted IS NULL AND role = '".CLIENT_BROKER."' AND Name like '". $sInput ."%' ORDER BY Name";
		//ProtocN("ajax-list-data: MyBroker - sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
 		$db = new db();
 		$aDbData = $db->GetDBAssoc($sSql);
 		unset($db);

 		foreach ($aDbData AS $aDbEntry)
 		{
 			$data .= $aDbEntry['ID']. '###' . $aDbEntry['Name'] . '|';
 		} // foreach
 
	    //ProtocN("ajax-list-data: AJAX CLIENT RESULT data", $data, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
	    break;
	
	case 'IMO':
		$n1 = $sInput;
		$n2 = $sInput;
		$len = strlen((string) $sInput);

		if ($len < 7) 
		{
			$n1 .= str_repeat('0', 7-$len);
			$n2 .= str_repeat('9', 7-$len);
		}
		$sSql = "SELECT ID, ". $sFn ." FROM lov_vessels WHERE deleted IS NULL AND ". $sFn ." >= ". $n1 ." AND ". $sFn ." <= ". $n2 ." ORDER BY ". $sFn .";";
		//ProtocN("ajax-list-data: IMO - sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db = new db();
		$aDbData = $db->GetDBAssoc($sSql);
		unset($db);

		foreach ($aDbData AS $aDbEntry)
		{
			$data .= $aDbEntry['ID']. '###' . mb_convert_encoding($aDbEntry[$sFn], 'UTF-8', 'ISO-8859-1') . '|';
		} // foreach

	    break;

	case 'name':
		$sSql = "SELECT ID, ". $sFn ." FROM lov_vessels WHERE deleted IS NULL AND ". $sFn ." like '". $sInput ."%' ORDER BY ". $sFn .";";
		//ProtocN("ajax-list-data: name - sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db = new db();
		$aDbData = $db->GetDBAssoc($sSql);
		unset($db);
		
		foreach ($aDbData AS $aDbEntry)
		{
			$data .= $aDbEntry['ID']. '###' . mb_convert_encoding($aDbEntry[$sFn], 'UTF-8', 'ISO-8859-1') . '|';
		} // foreach

		break;

	case 'description':
	    $sSql = "SELECT ID, Name FROM kindsofgoods WHERE aktiv=1 AND Name like '". $sInput ."%' ORDER BY Name;";
		//ProtocN("ajax-list-data: description - sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
		$db = new db();
		$aDbData = $db->GetDBAssoc($sSql);
		unset($db);
		
		foreach ($aDbData AS $aDbEntry)
		{
			$data .= $aDbEntry['Name']. '###' . mb_convert_encoding($aDbEntry[\NAME], 'UTF-8', 'ISO-8859-1') . '|';
		} // foreach

		break;

	case 'VesselInContract':
		$sSql = "	SELECT		cv.*
								, lv.IMO					AS	IMO 
								, lv.name					AS	VesselName 
								, lv.year_of_building		AS	year_of_building 
								, lv.length					AS	length 
								, lv.width					AS	width
								, lst.ShipType				AS	ShipType
								, lc.Name					AS	broker 
					FROM		client_vessels				AS	cv
					LEFT JOIN	lov_vessels					AS	lv	ON	lv.ID = cv.fk_vessel 
					LEFT JOIN	lov_ship_types				AS	lst	ON	lst.ID = lv.fk_type 
					LEFT JOIN	lov_clients					AS	lc	ON	lc.ID = cv.fk_broker 
					WHERE		cv.deleted IS NULL 
								AND lv.deleted IS NULL
								AND fk_client= ". $_SESSION['compid'] ."
								AND lv.name like '". $sInput ."%'
					ORDER BY 	lv.name
				;";
		//ProtocN("ajax-list-data: VesselInContract - sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
		$db = new db();
		$aDbData = $db->GetDBAssoc($sSql);
		unset($db);
		
		foreach ($aDbData AS $aDbEntry)
		{
		    $data .= $aDbEntry['ID']. '###' . mb_convert_encoding($aDbEntry['VesselName'], 'UTF-8', 'ISO-8859-1') . '|';
		} // foreach

	    break;

} // switch $sFn

echo $data;

?>
