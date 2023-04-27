<?php

//---------------------------------------------------------------------------
//- Name	:	function.php												-
//- Descript:	Div. Globale Funktionen fuer Lampe & Schwartze Projekte		-
//-					wie z.B. Ruchi Certificate, Ruchi Landing				-
//- created	:	23.02.2012 - B. Fischer										-
//- change	: 	27.02.2012 - B. Fischer										-
//-					- SlKeyArray2String()			zugefuegt				-
//-				12.04.2012 - B. Fischer										-
//-					- MakeMaxStringLen()					zugefuegt		-
//-				20.04.2012 - B. Fischer										-
//-					- MakeMaxStringLen()					zugefuegt		-
//-				 1.11.2012 - B. Fischer										-
//-					- SortAssocArrayByMultipleKeys()		zugefuegt		-
//-				21.11.2014 - B. Fischer										-
//-					- MakeMaxStringLen()					geaendert		-
//-				16.12.2015 - B. Fischer										-
//-					- MultiArray2Array()					zugefuegt		-
//-				15.03.2019 - B. Fischer										-
//-					- MakeAssocArrayToArray()				zugefuegt		-
//---------------------------------------------------------------------------


/* In dieser Lib enthaltene Funktionen
MakeAssocArrayToArray();
MakeMaxStringLen();
MultiArray2Array();
SlKeyArray2String();
SortAssocArrayByMultipleKeys();
*/



//-----------------------------------------------------------------------------
//- Funktionsdefinitionen -
//-----------------------------------------------------------------------------



//---------------------------------------------------------------------------
//- Name		:	function MakeAssocArrayToArray							-
//- Descript	:	Wandelt ein Assoziatives Array in ein eindimensionales	-
//-						Array um.											-
//-			-------------------------------------------------------			-
//-																			-
//-	Example		:	$aNewArray = MakeAssocArrayToArray($aMultiArray);		-
//-					Ergebnis = eindimensionales Array						-
//-																			-
//-			-------------------------------------------------------			-
//-																			-
//- Args		:	(array)  $aMultiArray	- Assoziatives Array			-
//- Ret-Values	:	(array)  $aNewArray		- eindimensionales Array		-
//- created		:	15.03.2019 - B. Fischer									-
//-	changes		:															-
//---------------------------------------------------------------------------

function MakeAssocArrayToArray($aMultiArray)
{
	$aNewArray = [];

	if ((is_countable($aMultiArray) ? count($aMultiArray) : 0) == 1)
	{
		foreach ($aMultiArray AS $aMultiArrayEntry)
		{
			$aNewArray = $aMultiArrayEntry;
		} // foreach
	}

	return $aNewArray;
} // MakeAssocArrayToArray()


//---------------------------------------------------------------------------
//- Name		: 	String auf Max Laenge einkuerzen						-
//- Descript	:	Damit ein String noch Sinn ergibt, wird ein durch Kommas-
//-						separierter String zunaechst auf die Max laenge	und -
//-						dann bis vor das letzte Komma verkuerzt				-
//- Args		:	(string)  $sTextString	 - Textstring 					-
//-					(int)	  $nMaxStrLen	 - Max. Stringlaenge			-
//-					(string)  $sTrennzeichen - (optional) Trennzeichen		-
//-					(bool)	  $bUseSeparator - Flag fuer Sep. Benutzung		-
//-					(bool)	  $bBackInArray	 - Rueckgabe in Array			-
//- Ret-Values	:	(string)  $sTextString	 - gekuerzter String			-
//- created		:	31.01.2012 - B. Fischer									-
//- change		:	 1.02.2012 - B. Fischer									-
//-						- sTrennzeichen zugefuegt							-
//-					20.04.2012 - B. Fischer									-
//-						- bUseSeparator zugefuegt (String einfach abschneid.-
//-					21.11.2014 - B. Fischer									-
//-						- $bBackInArray zugefuegt.  						-
//-							Rueckgabe in Array Element 0 - gekuerzt String	-
//-										 Array Element 1 - Rest String		- 
//---------------------------------------------------------------------------


function MakeMaxStringLen($sTextString, $nMaxStrLen, $sTrennzeichen = ",", $bUseSeparator = true, $bBackInArray = false)
{
	$aMyString = [];
 $sMyString = $sTextString;

	if ($bUseSeparator == true)							// Trennen mit Separator
	{
		if (strlen((string) $sMyString) > $nMaxStrLen)
		{
			$sMyString = substr((string) $sMyString, 0, $nMaxStrLen);

			if (($nPos = strrpos($sMyString, (string) $sTrennzeichen, -1)) > 0)
			{
				$sMyString = substr($sMyString, 0, $nPos);
			}
			elseif (($nPos = strrpos($sMyString, (string) $sTrennzeichen, -1)) > 0)
			{
				$sMyString = substr_replace($sMyString, '', strlen($sMyString) - 1, 1);
			}
		}
	}
	else												// String einfach abschneiden
	{
		$sMyString = substr((string) $sMyString, 0, $nMaxStrLen);
	}

	if ($bBackInArray == true)
	{
		$sTest = $sMyString;
		$sRest = substr((string) $sTextString, strlen((string) $sMyString));
		$aMyString[0] = $sMyString;
		$aMyString[1] = substr((string) $sTextString, strlen((string) $sMyString));
		return $aMyString;
	}
	else
		return $sMyString;
} // MakeMaxStringLen()


//---------------------------------------------------------------------------
//- Name		:	MultiArray2Array										-
//- Descript	:	Wandelt ein Assoziatives Array in ein eindimensionales	-
//-						Array um.											-
//-			-------------------------------------------------------			-
//-																			-
//-	Example		:	$aPort = MultiArray2Array($aPort, "PortOfLoading");		-
//-					Ergebnis = eindimensionales Array, welches nur das		-
//-								Element "PortOfLoading" enthaelt.			-
//-																			-
//-			-------------------------------------------------------			-
//-																			-
//- Args		:	(array)  $aMultiArray	- Assoziatives Array			-
//-					(string) $sArrayElement	- Arrayelement (wird eindim.)	-
//- Ret-Values	:	(array)  $aNormArray	- eindimensionales Array		-
//- created		:	16.12.2015 - B. Fischer									-
//-	changes		:															-
//---------------------------------------------------------------------------

function MultiArray2Array($aMultiArray, $sArrayElement = "")
{
	$aNormArray = [];											// leeres Array anlegen

	if ((is_array($aMultiArray) == true) ||							// Ist Array ?
		($sArrayElement != ""))										// Arrayelement definiert
	{
		foreach ($aMultiArray AS $nKey => $aMultiArrayEntry)
		{
			//ProtocN("LIB: aMultiArrayEntry[$sArrayElement]", $aMultiArrayEntry[$sArrayElement], false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);
			$aNormArray[] = $aMultiArrayEntry[$sArrayElement];
		}
	}

	return $aNormArray;												// Array zurueck
} // MultiArray2Array()


//---------------------------------------------------------------------------
//- Name		:	SlKeyArray2String										-
//- Descript	:	Erzeugt Komma Separierten String mit den SlKeys aus 	-
//-							dem Array										-
//- Args		:	(array)  $aSlKeys	- SlKey Array						-
//- Ret-Values	:	(string) $sSlKeys	- SlKey String						-
//- created		:	22.02.2012 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SlKeyArray2String($aSlKeys)
{
	$sSlKeys = "";

	foreach ($aSlKeys AS $aSlKey)
		$sSlKeys .= $aSlKey['SlKey'].",";
	$sSlKeys = substr_replace($sSlKeys, "", -1);	// letztes Komma entfernen
	//	protoc("LIB - SlKeyArray2String: sSlKeys", $sSlKeys);

	return $sSlKeys;
} // SlKeyArray2String()


//---------------------------------------------------------------------------
//- Name		:	SortAssocArrayByMultipleKeys							-
//- Descript	:	Assoziatives Array Sortieren.							-
//-						Es kann nach mehreren Keys gleichzeitig und 		-
//-						case sensitiv sortiert werden.						-
//-																			-
//-			-------------------------------------------------------			-
//-																			-
//-	Example		:	$aMuster[0]['Name']  = 'Bernd';							-
//-					$aMuster[0]['Alter'] = '51';							-
//-					$aMuster[1]['Name']  = 'Fischer';						-
//-					$aMuster[1]['Alter'] = '54';							-
//-					$aMuster[2]['Name']  = 'Fischer';						-
//-					$aMuster[2]['Alter'] = '55';							-
//-																			-
//-					$aSortOptions[0]['name'] = 'Name'; 						-
//-					$aSortOptions[0]['sort'] = "ASC";						- 
//-					$aSortOptions[0]['case'] = "TRUE";						- 
//-																			-
//-					$aSortOptions[1]['name'] = 'Alter'; 					-
//-					$aSortOptions[1]['sort'] = "DESC";						- 
//-					$aSortOptions[1]['case'] = "FALSE";						- 
//-																			-
//-					SortAssocArrayByMultipleKeys($aMuster, $aSortOptions);	-
//-																			-
//-			-------------------------------------------------------			-
//-																			-
//- Args		:	(array)	$aArray		  - (Adresse) zu sortierendes Array	-
//-					(array)	$aSortOptions - Sortier Optionen				-
//- Ret-Values	:	keine (void)											-
//- created		:	14.07.2011 - B. Fischer									-
//- changes		:															-
//---------------------------------------------------------------------------

function SortAssocArrayByMultipleKeys(&$aArray, $aSortOptions = []) 
{
	$sFunction = '';									// String nimmt den kompl. Funktionsinhalt auf

	foreach (array_keys($aSortOptions) as $key) {
     if (isset($aSortOptions[$key]['case']) && ($aSortOptions[$key]['case'] == TRUE)) 
   			$sFunction .= 'if (strtolower($a["' . $aSortOptions[$key]['name'] . '"])<>strtolower($b["' . $aSortOptions[$key]['name'] . '"])) { return (strtolower($a["' . $aSortOptions[$key]['name'] . '"]) ';
   		else 
   			$sFunction .= 'if ($a["' . $aSortOptions[$key]['name'] . '"]<>$b["' . $aSortOptions[$key]['name'] . '"]) { return ($a["' . $aSortOptions[$key]['name'] . '"] ';
     if (isset($aSortOptions[$key]['sort']) && ($aSortOptions[$key]['sort'] == "DESC")) 
   			$sFunction .= '<';
   		else 
   			$sFunction .= '>';
     if (isset($aSortOptions[$key]['case']) && ($aSortOptions[$key]['case'] == TRUE)) 
   			$sFunction .= ' strtolower($b["' . $aSortOptions[$key]['name'] . '"])) ? 1 : -1; } else';
   		else 
   			$sFunction .= ' $b["' . $aSortOptions[$key]['name'] . '"]) ? 1 : -1; } else';
 }
	$sFunction .= ' { return 0; }';
	usort($aArray, function ($a, $b) use ($sFunction) {
     eval($sFunction);
 });
} // SortAssocArrayByMultipleKeys()



?>