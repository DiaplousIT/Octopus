<?php

//---------------------------------------------------------------------------
//- Name	:	function.php												-
//- Descript:	Div. Globale Funktionen fuer Lampe & Schwartze Projekte		-
//-					wie z.B. Ruchi Certificate, Ruchi Landing				-
//- created	:	23.02.2012 - B. Fischer										-
//- change	: 	27.02.2012 - B. Fischer										-
//-					- SlKeyArray2String()			zugefuegt				-
//-				29.02.2012 - B. Fischer										-
//-					- GetAllCertIdInSameVoyageByCertId()	zugefuegt		-
//-					- IsSinglePort()						zugefuegt		-
//-				11.04.2012 - B. Fischer										-
//-					- SameVoyage()							geaendert		-
//-				12.04.2012 - B. Fischer										-
//-					- MakeMaxStringLen()					zugefuegt		-
//-				13.04.2012 - B. Fischer										-
//-					- SameVoyage()							geaendert		-
//-				17.04.2012 - B. Fischer										-
//-					- SameVoyage()							geaendert		-
//-				19.04.2012 - B. Fischer										-
//-					- FormatClaimStammNr()					zugefuegt		-
//-				20.04.2012 - B. Fischer										-
//-					- MakeMaxStringLen()					zugefuegt		-
//-				28.08.2012 - B. Fischer										-
//-					- GetClaimExtension()					zugefuegt		-
//-				 1.11.2012 - B. Fischer										-
//-					- SortAssocArrayByMultipleKeys()		zugefuegt		-
//-				20.11.2012 - B. Fischer										-
//-					- OpenDb()								zugefuegt		-
//-				21.11.2014 - B. Fischer										-
//-					- MakeMaxStringLen()					geaendert		-
//-				16.12.2015 - B. Fischer										-
//-					- MultiArray2Array()					zugefuegt		-
//---------------------------------------------------------------------------


/* In dieser Lib enthaltene Funktionen

FormatClaimStammNr();
GetAllCertIdBySameVoyageId();
GetAllCertIdInSameVoyageByCertId();
GetBldateAvg();
GetClaimExtension();
GetClaimStammNrByCertId();
GetSameVoyageNrByCertId();
IsLongSeaVoyage();
IsSinglePort();
MakeMaxStringLen();
MultiArray2Array();
OpenDb();
SameVoyage();
SlKeyArray2String();
SortAssocArrayByMultipleKeys();
*/


//---
//-- Noch Kommentieren und einordnen--------
//---



//-----------------------------------------------------------------------------
//- Funktionsdefinitionen -
//-----------------------------------------------------------------------------


//---------------------------------------------------------------------------
//- Name		:	FormatClaimStammNr										-
//- Descript	:	Aus der laufenden Claim No, dem Bl Jahr + der Police	-
//-						eine Formatierte MasterClaim No erzeugen			-
//- Args		:	(int)	$nSvLfdNr	- Same Voyage No					-
//-					(string) $sBlYear	- BL Jahr							-
//-					(string) $sPolice	- Police mit fuehrendem 7 + Blanks	-
//- Ret-Values	:	(string) $sClaimMainNo	- Master Claim No				-
//- created		:	19.04.2012 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function FormatClaimStammNr($nSvLfdNr, $sBlYear, $sPolice)
{
	//printf("nSvLfdNr=(%s), sBlYear=(%s), sPolice=(%s)<br>\n", $nSvLfdNr, $sBlYear, $sPolice);
	$sClaimMainNo = intval(str_replace(' ', '', substr((string) $sPolice, 1)));
	//printf("Police: sClaimMainNo=(%s)<br>\n", $sClaimMainNo);
	$sClaimMainNo .= "/".sprintf("%04d", $sBlYear);
	//printf("BlYear: sClaimMainNo=(%s)<br>\n", $sClaimMainNo);
	$sClaimMainNo .= "/".sprintf("%04d", $nSvLfdNr);
	//printf("nSvLfdNr: sClaimMainNo=(%s)<br>\n", $sClaimMainNo);

	return $sClaimMainNo;
} // FormatClaimStammNr()


// //---------------------------------------------------------------------------
// //- Name		:	GetAllCertIdBySameVoyageId								-
// //- Descript	:	Alle in der Same voyage Enthaltenen Certificate IDs		-
// //-						aus Datenbank einlesen								-
// //- Args		:	(int)	$nSvLfdNr	- Same Voyage No					-
// //- Ret-Values	:	(array) $aCertIds	- Array mit Certificate Ids			-
// //- created		:	14.02.2012 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function GetAllCertIdBySameVoyageId($nSvLfdNr)
// {
// 	$sSql = "	SELECT CertID FROM ClaimStammNo WHERE SvLfdNr = ". $nSvLfdNr .";";
// 	$aDbResult	= MSSqlExecute($sSql);
// 	$aCertIds	= MSSqlFetchAssocArray($aDbResult);
// 	return $aCertIds;
// } // GetAllCertIdBySameVoyageId()


// //---------------------------------------------------------------------------
// //- Name		:	GetAllCertIdInSameVoyageByCertId						-
// //- Descript	:	Liefert alle in der Same Voyage enthaltenen 			-
// //-						Certificate IDs										-
// //- Args		:	(int)	$nCertId	- Certificate ID					-
// //- Ret-Values	:	(array) $aDbCertIds	- Array mit Certificate Ids			-
// //- created		:	29.02.2012 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function GetAllCertIdInSameVoyageByCertId($nCertId)
// {
// 	$sSql = "	SELECT	CertID 
// 				FROM	ClaimStammNo 
// 				WHERE	SvLfdNr = (	SELECT	SvLfdNr 
// 									FROM	ClaimStammNo 
// 									WHERE CertID = ". $nCertId ."
// 								  );";
// 	//protoc("sSql", $sSql);

// 	$aDbResult	= MSSqlExecute($sSql);
// 	$aDbCertIds	= MSSqlFetchAssocArray($aDbResult);	// assoziatives  Array aus DB Daten erzeugen
// 	return $aDbCertIds;
// } // GetAllCertIdInSameVoyageByCertId()


// //---------------------------------------------------------------------------
// //- Name		:   GetBldateAvg											-
// //- Descript	:   Mittleres B/L-Datum eines Zertifikats als Timestamp		-
// //-						aus DB lesen										-
// //- Args		:	(int) $nId		- Certificate ID						-	
// //- Ret-Values	:   (int) $nAvgBlDate	- Mittleres B/L Datum (Timestamp)	-
// //- created		:    ? - ?													-
// //- change		:	 2.02.2012 - B. Fischer									-
// //-						- Ueberarbeitet und hierher in LIB verlegt			-
// //---------------------------------------------------------------------------

// function GetBldateAvg($nId)
// {
// 	$nDiff 			= 0;
//     $bl_date_start	= "";
//     $bl_date_end	= "";
//     $max_date		= "";
//     $min_date		= "";

// 	$sSql = "SELECT CONVERT(varchar, min(B_L_Date), 104) AS xmin FROM B_L_Data WHERE Certificate=". $nId .";";

// 	$result = mssql_query($sSql);

//  	while ($row = mssql_fetch_object($result))
//  			$min_date = $row->xmin; 

//  	if ($min_date == "")
//  		return false;		

//  	//echo "sql getdatavg: ".$sql."<br>";	

//  	$sSql = "SELECT CONVERT(varchar, max(B_L_Date), 104) AS xmax FROM B_L_Data WHERE Certificate=". $nId .";";
//  	$result = mssql_query($sSql);

//  	while ($row = mssql_fetch_object($result))
//  			$max_date = $row->xmax; 


//  	// da machen wir ein timestamp draus...
// 	 //printf("echo vor mindate=(%s)<br>\n", $min_date);
// 	$min_date = MakeTimestamp($min_date);						// Timestamp erzeugen
// 	$max_date = MakeTimestamp($max_date);						// Timestamp erzeugen

//     $nDiff = $max_date - $min_date;
//     $nDiff = $nDiff / 2;
//     $nAvgBlDate = $min_date + $nDiff;
//     $mitteldatum = DatumVonTimestamp($nAvgBlDate);

// 	return $nAvgBlDate;
// } // GetBldateAvg()


// //---------------------------------------------------------------------------
// //- Name		:   GetClaimExtension										-
// //- Descript	:   Claim Extension aus DB lesen							-
// //- Args		:	(string) $sErwTyp		- Erweiterungstyp (DPS, LPS)	-
// //-					(int)	 $nSvLfd		- Lfd. Same Voyage Nr.			-
// //-					(int)	 $nDestPortId	- Destination Port ID			-
// //-					(int)	 $nProductId	- Produkt ID					-
// //-					(int)	 $nReceiverId	- Receiver ID					-
// //-					(string) $sDefaultExt	- Default Extension 'A'			-
// //-					(bool)	 $bErweitern	- Autom Erweitern der Ext		-	
// //- Ret-Values	:   (string) $sExt			- Extension						-
// //- created		:   28.08.2012 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function GetClaimExtension($sErwTyp, $nSvLfd, $nDestPortId, $nProductId, $nReceiverId, $sDefaultExt = "A", $bErweitern = false)
// {
// 	$sExt = "";

// 	$nDestPortId != "" ? $sDestPortWhere = " AND DestPortID = ".$nDestPortId : $sDestPortWhere = "";
// 	$nProductId  != "" ? $sProductWhere  = " AND ProductID  = ".$nProductId  : $sProductWhere  = "";
// 	$nReceiverId != "" ? $sReceiverWhere = " AND ReceiverID = ".$nReceiverId : $sReceiverWhere = "";

// 	$sSql = "	SELECT		MAX(". $sErwTyp .")
// 				FROM		ClaimStammErweiterung 
// 				WHERE		SvLfdNr = ". $nSvLfd ." 
// 							". $sDestPortWhere ." 
// 							". $sProductWhere ." 
// 							". $sReceiverWhere ."
// 			;";
// 	//protoc("DPS_UplForm - GetClaimExtension: sSql", $sSql);
// 	GetSqlSingleValue($sSql, $sExt, $nDbConn);

// 	if ($bErweitern == true)
// 		$sExt != "" ? $sExt = chr(ord($sExt) + 1) : $sExt = $sDefaultExt;

// 	return $sExt;
// } // GetClaimExtension()


// //---------------------------------------------------------------------------
// //- Name		: 	GetClaimStammNrByCertId									-
// //- Descript	:	Claim Master Nr aus DB aufgrund er Certificate ID holen	-
// //- Args		:	(int)    $nCertID		- Zertifikats ID				-
// //- Ret-Values	:	(string) $sClaimMainNo	- Claim Number Master Nr.		-
// //- created		:	 6.02.2012 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function GetClaimStammNrByCertId($nCertId)
// {
// 	$sSql = "SELECT * FROM ClaimStammNo WHERE CertID = ". $nCertId .";";
// 	//protoc("sSql", $sSql);
// 	$aDbData = GetSqlDbObject($sSql);
// 	//DebugArray($aDbData);
// 	$sClaimMainNo = intval(str_replace(' ', '', substr($aDbData->Police, 1)));
// 	$sClaimMainNo .= "/".sprintf("%04d", $aDbData->BlYear);
// 	$sClaimMainNo .= "/".sprintf("%04d", $aDbData->SvLfdNr);
// 	//protoc("sClaimMainNo", $sClaimMainNo);

// 	return $sClaimMainNo;
// } // GetClaimStammNrByCertId()


// //---------------------------------------------------------------------------
// //- Name		: 	GetSameVoyageNrByCertId									-
// //- Descript	:	Same Voyage Nr Anhand der Certificate ID aus DB	lesen	-
// //- Args		:	(int) $nCertID		- Zertifikats ID					-
// //- Ret-Values	:	(int) $nSvNo		- Same Voyage Nr					-
// //- created		:	 7.02.2012 - B. Fischer									-
// //- change		:															-
// //---------------------------------------------------------------------------

// function GetSameVoyageNrByCertId($nCertId)
// {
// 	$nSvNo = "";
// 	$sSql = "SELECT SvLfdNr FROM ClaimStammNo WHERE CertID = ". $nCertId .";";
// 	//protoc("sSql", $sSql);
// 	GetSqlSingleValue($sSql, $nSvNo, $nDbConn);

// 	return $nSvNo;
// } // GetSameVoyageNrByCertId()


// //---------------------------------------------------------------------------
// //- Name		: 	IsLongSeaVoyage											-
// //- Descript	:	Ermitteln, ob es sich bei der Country ID um eine Long-	-
// //-						SeaVoyage handelt.									-
// //- Args		:	(int) 	 $nCountryId	- Country ID					-
// //- Ret-Values	:	(bool)   $true = LongSeaVoyage / false = ShortSeaVoyage	-
// //- created		:	  2.02.2012 - B. Fischer								-
// //- change		:															-
// //---------------------------------------------------------------------------

// function IsLongSeaVoyage($nCountryId)
// {
// 	$nLongSeaVoyage = 0;
// 	$sSql = "SELECT LongSeaVoyage FROM lov_country_origin WHERE ID = ". $nCountryId .";";
// 	GetSqlSingleValue($sSql, $nLongSeaVoyage, $connection);
// 	return $nLongSeaVoyage; 
// } // IsLongSeaVoyage()


// //---------------------------------------------------------------------------
// //- Name		: 	IsSinglePort											-
// //- Descript	:	Ermitteln, ob es sich bei diesem Zertifikat um einem 	-
// //-						zu einer gleichen Reise zusammengefassten Schiff	-
// //-						handelt und ob das Schiff (Ein Produkt) in einem 	-
// //-						oder mehreren Haefen entladen wurde					-
// //- Args		:	(int)  $nCertId		- Certificate ID					-
// //- Ret-Values	:	(int)  $nSinglePort - NULL = Schiff nicht kompl. entlad.-
// //-										  TRUE = Single Port				-
// //-										  FALSE = NICHT Single Port			-
// //- created		:	 29.02.2012 - B. Fischer								-
// //- change		:															-
// //---------------------------------------------------------------------------

// function IsSinglePort($nCertId)
// {
// 	global $nPostCurrency;											// Nachkommastellen Currency 
// 	global $nPostQuantity;											// Nachkommastellen Quantity
// 	global $nPostDensity;											// Nachkommastellen Density
// 	$bDeb		 = false;											// Debug Modus
// 	$nDefIdx	 = 1;												// Default Datenbank Array Index (1ter Eintag)
// 	$nSinglePort = NULL;											// Flag fuer Single Port (default auf NULL)

// 	if (($nCertId == 0) ||											// Keine Zertifikats ID 
// 		($nCertId == ""))											//		uebergeben
// 		return $nSinglePort;										// NULL zurueck


// //---
// //- Alle Certificate IDs aus der Same Voyage ermitteln
// //---
// 	$aDbCertIds = GetAllCertIdInSameVoyageByCertId($nCertId);		// Alle Beteiligten Zertifikate der Same Voyage ermitteln
// 	if ($bDeb == true)												// Debug aktiv?
// 		protoc("sCertIds", $sCertIds);								// Debug Ausgabe

// 	if (count($aDbCertIds) == 0)									// Zertifikat nicht gefunden
// 		return $nSinglePort;										// NULL zurueck

// 	$sCertIds = CertIdArray2String($aDbCertIds);					// Cert IDs in String mit ',' packen
// 	if ($bDeb == true)												// Debug aktiv?
// 		protoc("sCertIds", $sCertIds);								// Debug Ausgabe


// //---
// //- Shipped Quantity aller Certificates Same Voyage errechnen, 
// //-		$sShippedQuantity enthaelt das verladene Gesamtgewicht aller Zertifikate aus certificate dieser gleichen Reise
// //---
// 	$sSqlShippedQuantity = "	SELECT		SUM(ISNULL(shipped_quantity, 0)) AS Quantity
// 								FROM		certificate
// 								WHERE		ID IN (". $sCertIds .")
// 							;";
// 	if ($bDeb == true)																	// Debug aktiv?
// 		protoc("sSqlShippedQuantity", $sSqlShippedQuantity);							// Debug Ausgabe

// 	GetSqlSingleValue($sSqlShippedQuantity, $sShippedQuantity, $connection);			// Wert aus DB lesen
// 	if ($bDeb == true)																	// Debug aktiv?
// 		protoc("nShippedQuantity", myNumberFormat($sShippedQuantity, $nPostQuantity));	// Debug Ausgabe


// //---
// //- Alle Landings zur Same Voyage ermitteln,
// //-			$aDbLandingData	 enthaelt die Landingdaten der Zertifikate aus dieser gleichen Reise
// //---
// 	$sSqlLandings = "	SELECT		CertID,
// 									TruckLandingUnionID,
// 									PortID,
// 									ProductID,
// 									SUM(ISNULL(LandingOut, 0))	AS LandingOut,
// 									(	SELECT 	SUM(ISNULL(LandingOut, 0)) 
// 										FROM 	TruckLanding 
// 										WHERE 	CertID IN (". $sCertIds .") 
// 									) 											AS Landed
// 						FROM		TruckLanding
// 						WHERE		CertID IN (". $sCertIds .")
// 						GROUP BY	CertID, PortID, ProductID, TruckLandingUnionID
// 					;";
// 	if ($bDeb == true)												// Debug aktiv?
// 		protoc("sSqlLandings", $sSqlLandings);						// Debug Ausgabe

// 	$aDbResult		= MSSqlExecute($sSqlLandings);					// DB Query
// 	$aDbLandingData	= MSSqlFetchAssocArray($aDbResult);				// assoziatives  Array aus DB Daten erzeugen
// 	if ($bDeb == true)												// Debug aktiv?
// 		DebugArray($aDbLandingData, "aDbLandingData");				// Debug Ausgabe


// //---
// //- pruefen ob, entladenes Gewicht dem verladenem Gewicht entspricht
// //--- 
// 	//printf("sShippedQuantity=(%s), Landed aus DB=(%s)<br>\n", $sShippedQuantity, $aDbLandingData[$nDefIdx]['Landed']);

// 	if ($sShippedQuantity == $aDbLandingData[$nDefIdx]['Landed'])	// Entspricht entladenes Gewicht verladenem Gewicht?
// 	{																// 	Nein = Schiff noch nicht leer, Ja = Dann Port pruefen
// 		$aPortTest = ArrayMultiUnique($aDbLandingData, "PortID");	// Array nach Ports zusammenfassen
// 		if ($bDeb == true)											// Debug aktiv?
// 		{
// 			DebugArray($aPortTest, "aPortTest");					// Debug Ausgabe
// 			protoc("Anzahl Ports", count($aPortTest));				// Debug Ausgabe
// 		}

// 		if (count($aPortTest) > 1)									// Mehr als 1 Port ?
// 		{															//	Nein - pruefen ob, verschiedene Produkte
// 			$aProductTest = ArrayMultiUnique($aDbLandingData, "ProductID");	// Array nach Produkte zusammenfassen
// 			if ($bDeb == true)										// Debug aktiv?
// 			{
// 				DebugArray($aProductTest, "aProductTest");			// Debug Ausgabe
// 				protoc("Anzahl Produkte", count($aProductTest));	// Debug Ausgabe
// 			}

// 			if (count($aProductTest) > 1)							// Mehr als 1 Produkt ?
// 			{														//	Ja - pruefen ob, gleiches Produkt auf verschiedene Ports
// 				foreach ($aProductTest AS $aProductEntry)			// Ueber alle Produkte
// 				{
// 					foreach ($aPortTest AS $aPortEntry)				// und ueber alle Ports pruefen
// 					{


// //---
// //- Summen der Gewichte (Verladung / Entladung) jedes Produktes + jeden Ports fuer alle beteiliten Zertifikate einlesen
// //---
// 						$sSqlProdSamePort = "	SELECT		SUM(ISNULL(LandingOut, 0))	AS LandingOut,
// 															(	SELECT 	SUM(ISNULL(LandingOut, 0)) 
// 																FROM 	TruckLanding 
// 																WHERE 	CertID IN (". $sCertIds .")
// 																		AND ProductID = ". $aProductEntry['ProductID'] ."
// 															) 											AS Landed
// 												FROM		TruckLanding
// 												WHERE		CertID IN (". $sCertIds .")
// 															AND ProductID = ". $aProductEntry['ProductID'] ."
// 															AND PortID = ". $aPortEntry['PortID'] ."
// 											;";
// 						if ($bDeb == true)											// Debug aktiv?
// 							protoc("sSqlProdSamePort", $sSqlProdSamePort);			// Debug Ausgabe

// 						$aDbResult			= MSSqlExecute($sSqlProdSamePort);		// DB Query
// 						$aDbProdSamePort	= MSSqlFetchAssocArray($aDbResult);		// assoziatives  Array aus DB Daten erzeugen
// 						if ($bDeb == true)											// Debug aktiv?
// 							DebugArray($aDbProdSamePort, "aDbProdSamePort");		// Debug Ausgabe

// 						if (($aDbProdSamePort[$nDefIdx]['LandingOut'] != "") &&		// geloeschte Menge vorhanden
// 							($aDbProdSamePort[$nDefIdx]['LandingOut'] != $aDbProdSamePort[$nDefIdx]['Landed']))		// Gewichte ungleich
// 						{
// 							$nSinglePort = false;					// Ja - ungleich also kein Single Port
// 							break;									// weitersuchen unnoetig, Schleife beenden
// 						}
// 						else
// 							$nSinglePort = true;					// Nein - Gewichte sind gleich, also weiter suchen
// 					} // foreach
// 					if ($nSinglePort == false)						// ungleiches Gewicht gefunden, dann auch diese
// 						break;										// Schleife beenden, weitersuchen unnoetig
// 				} // foreach
// 			}
// 			else													// Mehr als ein Produkt und mehr als 1 Hafen
// 				$nSinglePort = false;								// also nicht Single Port
// 		}
// 		else														// Ja - SINGLE PORT	- Komplettes Schiff wurde in einem Port entladen
// 			$nSinglePort = true;
// 	}

// 	return $nSinglePort;											// Zurueck mit Info ueber Single Port
// } // IsSinglePort()


// //---------------------------------------------------------------------------
// //- Name		: 	String auf Max Laenge einkuerzen						-
// //- Descript	:	Damit ein String noch Sinn ergibt, wird ein durch Kommas-
// //-						separierter String zunaechst auf die Max laenge	und -
// //-						dann bis vor das letzte Komma verkuerzt				-
// //- Args		:	(string)  $sTextString	 - Textstring 					-
// //-					(int)	  $nMaxStrLen	 - Max. Stringlaenge			-
// //-					(string)  $sTrennzeichen - (optional) Trennzeichen		-
// //-					(bool)	  $bUseSeparator - Flag fuer Sep. Benutzung		-
// //- Ret-Values	:	(string)  $sTextString	 - gekuerzter String			-
// //- created		:	31.01.2012 - B. Fischer									-
// //- change		:	 1.02.2012 - B. Fischer									-
// //-						- sTrennzeichen zugefuegt							-
// //-					20.04.2012 - B. Fischer									-
// //-						- bUseSeparator zugefuegt (String einfach abschneid.-
// //---------------------------------------------------------------------------

// function xMakeMaxStringLen($sTextString, $nMaxStrLen, $sTrennzeichen = ",", $bUseSeparator = true)
// {
// 	//printf("Original: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));

// 	if ($bUseSeparator == true)							// Trennen mit Separator
// 	{
// 		if (($nPos = strrpos($sTextString, $sTrennzeichen, -1)) > 0)
// 		{
// 			$sTextString = substr($sTextString, 0, $nPos);
// 			//printf("letztes Komma weg: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));
// 		}


// 		if (strlen($sTextString) > $nMaxStrLen)
// 		{
// 			//printf("vorher: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));
// 			$sTextString = substr($sTextString, 0, $nMaxStrLen);
// 			//printf("nach kuerzen: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));

// 			if (($nPos = strrpos($sTextString, $sTrennzeichen, -1)) > 0)
// 			{
// 				$sTextString = substr($sTextString, 0, $nPos);
// 				//printf("nach kuerzen bis letztem Blank: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));
// 			}
// 			elseif (($nPos = strrpos($sTextString, $sTrennzeichen, -1)) > 0)
// 			{
// 				$sTextString = substr_replace($sTextString, '', strlen($sTextString) - 1, 1);
// 				//printf("nach letzem Komma entfernen: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));
// 			}
// 		}
// 	}
// 	else												// String einfach abschneiden
// 	{
// 		$sTextString = substr($sTextString, 0, $nMaxStrLen);
// 	}
// 	//printf("nachher: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));
// 	return $sTextString;
// } // xMakeMaxStringLen()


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
 //printf("Original: sTextString=(%s), Laenge=(%d)<br>\n", $sTextString, strlen($sTextString));

	$sMyString = $sTextString;
	//printf("Arbeitskopie: sMyString=(%s), Laenge=(%d)<br>\n", $sMyString, strlen($sMyString));

	if ($bUseSeparator == true)							// Trennen mit Separator
	{
		// 		if (($nPos = strrpos($sMyString, $sTrennzeichen, -1)) > 0)
			// 		{
			// 			$sMyString = substr($sMyString, 0, $nPos);
			// 			printf("letztes Trennzeichen weg: sMyString=(%s), Laenge=(%d)<br>\n", $sMyString, strlen($sMyString));
			// 		}

		if (strlen((string) $sMyString) > $nMaxStrLen)
		{
			//printf("vorher: sMyString=(%s), Laenge=(%d)<br>\n", $sMyString, strlen($sMyString));
			$sMyString = substr((string) $sMyString, 0, $nMaxStrLen);
			//printf("nach kuerzen: sMyString=(%s), Laenge=(%d)<br>\n", $sMyString, strlen($sMyString));

			if (($nPos = strrpos($sMyString, (string) $sTrennzeichen, -1)) > 0)
			{
				$sMyString = substr($sMyString, 0, $nPos);
				//printf("nach kuerzen bis letztem Blank: sMyString=(%s), Laenge=(%d)<br>\n", $sMyString, strlen($sMyString));
			}
			elseif (($nPos = strrpos($sMyString, (string) $sTrennzeichen, -1)) > 0)
			{
				$sMyString = substr_replace($sMyString, '', strlen($sMyString) - 1, 1);
				//printf("nach letzem Trennzeichen entfernen: sMyString=(%s), Laenge=(%d)<br>\n", $sMyString, strlen($sMyString));
			}
		}
	}
	else												// String einfach abschneiden
	{
		$sMyString = substr((string) $sMyString, 0, $nMaxStrLen);
	}
	//printf("nachher: sMyString=(%s), Laenge=(%d)<br>\n", $sMyString, strlen($sMyString));

	if ($bBackInArray == true)
	{
		$sTest = $sMyString;
		$sRest = substr((string) $sTextString, strlen((string) $sMyString));
		$aMyString[0] = $sMyString;
		$aMyString[1] = substr((string) $sTextString, strlen((string) $sMyString));
		//DebugArray($aMyString, "aMyString");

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

	//DebugArray($aMultiArray, "LIB - ". __FUNCTION__ ." - ". __LINE__ ." - aMultiArray", DEBUG_LOGFILE);	// Debugausgabe des Arrays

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



// //---------------------------------------------------------------------------
// //- Name		:	OpenDb													-
// //- Descript	:	DB Verbindung herstellen								-
// //- Args		:	(string) $sDb			- Datenbank Name				-
// //-					(string) $sLogin		- Datenbank Login				-
// //-					(string) $sPw			- Datenbank Password			-
// //-					(int)	 $nDb			- Referenz DB Nummer			-
// //-					(string) $sDbConnection	- Referenz Datenbankverbindugn	-
// //- Ret-Values	:	(string) $sDbConnection	- Verbindungspointer			-
// //- created		:	20.11.2012 - B. Fischer									-
// //-	changes		:															-
// //---------------------------------------------------------------------------

// function OpenDb($sDb, $sLogin, $sPw, &$nDb, &$sDbConnection)
// {
// 	//printf("GlbLIB - OpenDb: sDb=(%s), sLogin=(%s), sPw=(%s)<br>\n", $sDb, $sLogin, $sPw);

// 	if (file_exists("c:\\fischer.par"))
// 		$sDbConnection = @mssql_connect('FISCHER\SQLEXPRESS', $sLogin, $sPw) or die("Connection to database-server is not possible!");
// 	else
// 		$sDbConnection = mssql_connect('10.1.0.7\SQLEXPRESS', $sLogin, $sPw) or die("Connection to database-server is not possible!");
// 	$nDb 	   = @mssql_select_db($sDb, $sDbConnection) or die("Connection to database ". $sDb ." is not possible!");

// 	return $sDbConnection;
// } // OpenDb()


// //---------------------------------------------------------------------------
// //- Name		:	SameVoyage												-
// //- Descript	:	Gibt SQL-Ausdruck zurueck zur Ermittlung der reisen des -
// //-						gleichen schiffes ueberprueft						-
// //-							- Schiff										-
// //-							- BL-Datum										-
// //-							- country-origin (nicht das Land entscheidet, 	-
// //-										sondern der Hafen!					-
// //-							- voyage-number, wenn vorhanden (nicht mehr)	-
// //-	Hinweise	:	Aufruf von  zSave (certificates_save.php)				-
// //-								same_voyage.php								-
// //- Args		:	(string) $message		- (Referenz) Nachricht			-
// //-					(?)		 $ID			-								-
// //-					(int)	 $nCountryOrigin - Country ID					-
// //-					(int)	 $nPortOrigin	 - Port ID						-
// //-					(string) $vessel		- Schiff						-
// //-					(?)		 $mittel		- Mittleres B/L Datum Sekunden	-
// //-					(?)		 $voyage		- Reise							-
// //- Ret-Values	:	(string) ID				- ID des angelegten Zertifikats	-
// //- created		:	 ??														-
// //-	changes		:	?	- ?													-
// //-						- Gleichheit nicht mehr bei country_of_origin,		-
// //-							sondern Port_of_origin							-
// //-					25.09.2009 - B. Fischer									-
// //-						- voyage wird nicht mehr zu Pruefung mit verwendet	-
// //-					18.11.2009 - B. Fischer									-
// //-						- Abgangshafen fuer gleiche Reise nicht relevant	-
// //-					14.06.2010 - B. Fischer									-
// //-						- certificate.IccaInsValue mit einlesen				-
// //-					 2.02.2012 - B. Fischer									-
// //-						- IsLongSeaVoyage()		eingebunden					-
// //-					11.04.2012 - B. Fischer									-
// //-						- global $sKurzeReise + $sLangeReise eingebunden	-
// //-					13.04.2012 - B. Fischer									-
// //-						- Receiver + Form Of Cover in Tabelle eingebunden	-
// //-					17.04.2012 - B. Fischer									-
// //-						- PortDestination in DB Abfrage zugefuegt			-
// //---------------------------------------------------------------------------

// function SameVoyage(&$message, $ID, $nCountryOrigin, $nPortOrigin, $vessel, $mittel, $voyage = "") 
// {
// 	global $sKurzeReise;
// 	global $sLangeReise;

// 	$diff			=	0;
//     $bl_date_start	=	"";
//     $bl_date_end	=	"";


//     if ($nPortOrigin == "")
//     {
//     	$message = "Port of origin is missing.";
//     	return false;
//     }

//     if ($nCountryOrigin == "")
//     {
//     	$message = "Country of origin is missing.";
//     	return false;
//     }

//     if ($vessel == "")
//     {
//     	$message = "vessel is missing.";
//     	return false;
//     }

//     // argentina oder brasil - unterschiedliche Differenztage beruecksichtigen
//     //($nCountryOrigin == 4 || $nCountryOrigin == 5) ? $diff = $sLangeReise : $diff = $sKurzeReise;

//     IsLongSeaVoyage($nCountryOrigin) ? $diff = $sLangeReise : $diff = $sKurzeReise;


// //---
// //- vom Mitteldatum die Difftage abziehen
// //---
// 	$bl_date_start = DatumVonTimestamp($mittel - ($diff * SEKUNDEN_AM_TAG));
// 	$bl_date_end   = DatumVonTimestamp($mittel + ($diff * SEKUNDEN_AM_TAG));

// 	$sql = "	SELECT 	certificate.ID, 
// 	   					certificate.police_number, 
// 	   					lv.VesselID,
// 	   					certificate.vessel_name, 
// 	   					certificate.product, 
// 	   					lov_product.token, 
// 	   					certificate.insurance_value, 
// 	   					certificate.IccaInsValue, 
// 	   					certificate.voyage_number, 
// 	   					certificate.Currency, 
// 	   					certificate.port_origin,
// 	   					certificate.country_origin, 
// 	   					certificate.shipped_quantity,
// 	   					lpo.port 					AS 	portname, 
// 	   					lpd.port 					AS	PortDestination, 
// 	   					B_L_number as bl_number,
// 						certificate.ReceiverText	AS	Receiver,
// 						fc.token					AS	FormOfCover
// 			FROM 		(lov_product 
// 			RIGHT JOIN 	(certificate INNER JOIN B_L_data 
// 	   					ON certificate.ID = B_L_data.certificate) 
// 	         			ON lov_product.ID = certificate.product)
// 			LEFT JOIN	lov_port_origin			AS	lpo	ON	certificate.port_origin = lpo.ID 
// 			LEFT JOIN	lov_port_destination	AS	lpd ON	lpd.ID = certificate.port_destination
// 	   		LEFT JOIN	lov_vessel_name 		AS	lv	ON 	lv.name = certificate.vessel_name
// 	   		LEFT JOIN	lov_form_cover			AS	fc	ON	fc.ID = certificate.form_cover   
// 		";


// //- Auskommentiert, weil voyage zu ungenau erfasst wird und zur Ueberpruefung deshalb nicht
// //-		mehr mit herangezogen werden soll.	(BF 25.09.2009 - eMail Herr Diegner 28.08.2009 - 17:55)
// //-
// //	if(	$voyage==""	) 
// //	{
// 		// keine voyage-number vorhanden
// 		/*  HIER NOCH MIT BEZUG AUF country_origin
// 		$sql.=" WHERE  vessel_name='".$vessel."' and country_origin=".$country.
//               			" and b_l_Date > convert(varchar,'".$bl_date_start."',104) ".
// 		        		" and b_l_Date < convert(varchar,'".$bl_date_end."',104) ".
// 		        		" and (voyage_number='' or voyage_number is null) and CancellationDate Is Null";
// 		*/


// 	$sql .= " WHERE	vessel_name='". $vessel ."' 
// /*					AND certificate.port_origin=". $nPortOrigin ."	*/
//            			AND b_l_Date > convert(varchar,'". $bl_date_start ."', 104)
// 	        		AND b_l_Date < convert(varchar,'". $bl_date_end ."',   104) 
// 	        		AND CancellationDate Is Null";
// /*
// 	        		" AND (voyage_number='' or voyage_number is null) and CancellationDate Is Null";

// 	} 	
// 	else
// 	{   // voyage-number vorhanden
// 			//
// 			// mit bezugau f country origin 
// 			// $sql.=" WHERE  vessel_name='".$vessel."' and country_origin=".$country." AND ".
//          	//			 " voyage_number='".$voyage."' and CancellationDate Is Null";
// 			//
// 			 $sql.=" WHERE  vessel_name='".$vessel."' AND certificate.port_origin=".$nPortOrigin." AND ".
//         	 				 " voyage_number='".$voyage."' and CancellationDate Is Null";


// 	}         
// */

// 	$sql .= " GROUP BY 	certificate.ID, 
// 					   	certificate.police_number,
// 					   	lv.VesselID,
// 	                   	certificate.vessel_name, 
// 					   	certificate.product, 
// 					   	lov_product.token, 
// 					   	certificate.insurance_value,
// 					   	certificate.IccaInsValue, 
// 						certificate.voyage_number, 
// 						certificate.Currency, 
// 					    certificate.port_origin,
// 						certificate.country_origin,
// 						lpo.port, 
// 						lpd.port, 
// 						certificate.shipped_quantity,
// 						B_L_number,
// 						certificate.ReceiverText,
// 						fc.token
// 			 ;";
// 	//protoc("same Voyage: sql", $sql);

// 	return $sql;
// } // SameVoyage()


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


function XyzTest($sTestVar)
{
	protoc("huhu hier die sTestVar aus der LuSGlobal LIB", $sTestVar);	
} // XyzTest();


?>
