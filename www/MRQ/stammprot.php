<?php

//---------------------------------------------------------------------------
//- Name	:	stammprot.php												-
//- Descript:	Aufbau der HTML Page Stammdatenprotokoll					-
//- created	:	10.07.2009 - B. Fischer										-
//- change	:	16.07.2009 - B. Fischer										-
//-					- bShowAll 					zugefuegt					-
//-					- StammProtOut()			geaendert					-
//-				17.07.2009 - B. Fischer										-
//-					- $sHelpFile zugefuegt									-
//-				14.04.2010 - B. Fischer										-
//-					- StammProtOut()			geaendert					-
//-				 1.02.2011 - B. Fischer										-
//-					- DispatchAll()				zugefuegt					-
//-				 3.11.2011 - B. Fischer										-
//-					- Berechtigungsverwaltung eingebunden, hierfuer			-
//-						$aBerechtigung, $nMenuID, $nBerID  zugefuegt		-
//-					- StammProtOut()				geaendert				-
//-																			-
//-				12.12.2014 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				 5.03.2019 - B. Fischer										-
//-					- ReadStProt()					geaendert				-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
StammProtOut();
SaveErlVermerk();
ReadStProt();
DispatchAll();
*/


require_once('lib/constant.php');
require_once('lib/wuerth.php');										// Lib Funktionen
require_once('lib/functions.php');

$bSqlExecAUS = false;												// speichern der Datensaetze (Global)

if (constant('APL_DEBUG'))											// Debug Modus
{
	printf("GET<br>\n");
	var_dump($_GET);												// Get  Variablen ausgeben
	printf("<br>POST<br>\n");
	var_dump($_POST);												// Post Variablen ausgeben
}


//---
//- Vars belegen
//---
$aBerechtigung	= $_SESSION['Auth'];								// Berechtigungsarray
$nMenuID		= $_GET['B'];										// MenuID
$nBerID			= -1;												// BerechtigungsID
$sName			= "Stammdaten Protokoll";							// Name HTML Funktion
$sHelpFile		= "stammprot";										// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sMode 			= $_GET['mode'];									// Modus uebernehmen
$nDsnr			= $_GET['key'];										// Datensatznummer
$sTable			= "stammlog";										// DB Tabellenname
$sTitle			= "Stammdaten Protokoll";							// Tabellentitel
$aColumnheader	= ["Datum", "Benutzer", "Beschreibung", "Erledigt", "Erledigt am", "Erledigt von"];	 	
$aDbFields		= ["DatumZeit", "Benutzer", "Logtext", "Erledigt", "ErlAm", "Erl_Von"];
$sMsg			= "";												// Feld fuer Messages
$bReadOnly		= TRUE;							
$bShowAll		= FALSE;											// Nur unerledigte Protokolleintraege anzeigen


//---
//- BerechtigungsID ermitteln
//---
if (($nBerID = GetBerechtigungsID($aBerechtigung, $nMenuID)) == -1)
	die("Not authorized to use!!");

if (isset($_GET['a']) && $_GET['a'] == "all")
	$bShowAll = true;

if (isset($_GET['a']) && $_GET['a'] == "dispatch")
	DispatchAll($sTable);

if ($sMode == "edit")							// Edit Modus?
{
	if ($aBerechtigung[$nBerID]['RW'] == 1)
		$bReadOnly = false;
	else
		$sMsg = "You are not entitled!";
}

if ($sMode == "save")							// Save Modus?
	SaveErlVermerk($sTable, $nDsnr, $_POST);	// Daten Speichern


//---
//- HTML Header Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID);				// HTML Header aufbauen (lib)
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, $sMode, $sOriginalFile, $sHelpFile, $sMsg, "", "", "", $position);	// HTML Body mit Buttons erzeugen (lib)
HtmlTabHeader($sName, $aColumnheader, $aDbFields);					// Tabelle mit Ueberschrift erzeugen (lib)


//---
//- Stammprotokoll Eigener Daten-/Tabellenbereich 
//---
StammProtOut($aDbFields, $aBerechtigung, $nBerID, $nMenuID, $bReadOnly, $sTable, $nDsnr, $position, $bShowAll);


//---
//- HTML Foot Bereich erzeugen
//---
HtmlTabHeaderFoot();							// Tabelheader ende
HtmlBodyFoot($sName);							// HTML Bodyende (lib)
HtmlFoot($sName);								// HTML Seitenende (lib)



//---
//- Funktionen --------------------------------------------------------------
//--- 

//---------------------------------------------------------------------------
//- Name		: 	StammProtOut											-
//- Descript	:	Tabelle Stammdaten Protokoll erzeugen					-
//- Args		:	(array)  $aDbFields		- DB Feldnamen (tab.namen)		-
//-					(array)  $aBerechtigung - Berechtigungsarray			-
//-					(int)	 $nBerID		- Berechtigungs ID				-
//-					(int)	 $nMenuID		- Menue ID						- 
//-					(bool)	 $bReadOnly		- Datenfelder nur lesen / edit	-
//-					(string) $sTable		- Tabellenname					-
//-					(int)    $nDsnr			- Datensatznummer				-
//-					(string) $sPosition		- User Status					-
//-					(bool)	 $bShowAll		- Anzeige alle / nur unerledigte-
//- Ret-Values	:	keine (void)											-
//- created		:	10.07.2009 - B. Fischer									-
//- change		:	14.04.2010 - B. Fischer									-
//-						- sPosition eingefuegt (edit nur admin)				-
//-					 3.11.2011 - B. Fischer									-
//-						- Berechtigungspruefung eingebunden					- 
//---------------------------------------------------------------------------

function StammProtOut($aDbFields, $aBerechtigung, $nBerID, $nMenuID, $bReadOnly, $sTable, $nDsnr, $sPosition, $bShowAll = false)
{
	$sOriginalFile = basename(__FILE__);
	$aStammLog = ReadStProt($sTable, FALSE, $bShowAll);

	if (!empty($aStammLog))
	{
		foreach($aStammLog AS $nStammKey => $aStammEntry)
		{
			$nDontEdit = 0;
			echo "	<TR>\n";
			foreach ($aDbFields AS $nDbKey => $sFn)
			{
				$sText	= $aStammEntry[$sFn];
				$nId	= $aStammEntry['ID'];						// Stammprotokoll ID
				$nWidth = "";										// Spaltenbreiten 

				if (constant('APL_DEBUG'))							// Debug Modus
					printf("aDbFields=(%s), nDbKey=(%s), sFn=(%s), aStammEntry[$sFn]=(%s), nId=(%s), nDsnr=(%s)<br>\n", $aDbFields, $nDbKey, $sFn, $sText, $nId, $nDsnr);	

				switch ($sFn)										// Auswerten den Feldnamens
				{
					case "Erledigt":								// Erledigt
						if ($bReadOnly == TRUE)						// Nur Anzeigen
						{
							$aStammEntry['Erledigt'] == 1 ? printf("<TD align=center><img src=\"images/ok.jpg\" border=0></TD>\n") : printf("<TD>&nbsp</TD>");
							$aStammEntry['Erledigt'] == 1 ? $nDontEdit = $nId : $nDontEdit = 0;
						}
						elseif ($nDsnr == $nId)						// Editmode
						{
							$nDontEdit = 0;
							if ($aStammEntry[$sFn] == 1)
								$sChk = "checked";

							$sText = $aStammEntry[$sFn];
							echo "<TD align=center> <INPUT type=checkbox name=". $nId .":". $sFn ." id=". $nId ." value='". $sText ."' ". $sChk ."> </TD>\n";
						}
						else
						{
							$aStammEntry['Erledigt'] == 1 ? printf("<TD align=center><img src=\"images/ok.jpg\" border=0></TD>\n") : printf("<TD>&nbsp</TD>");
							$aStammEntry['Erledigt'] == 1 ? $nDontEdit = $nId : $nDontEdit = 0;
						}
						break;
					case "Logtext":
						$nWidth = "300px";
					default:
						echo "<td width=". $nWidth .">". $sText ."</td>\n";
						break;
				} // switch
			} // foreach

			if ($bReadOnly == TRUE)									// Im Anzeigemode kann auf Edit gewechselt werden
			{
				if ($nId == $nDontEdit)
					echo "<td colspan=2> &nbsp; </td>\n";			// Sonst fehlt die Linie 
				elseif ($aBerechtigung[$nBerID]['RW'] == 1)
					echo "<td class='width_button_stammprot'><a href='". $sOriginalFile ."?B=". $nMenuID ."&mode=edit&key=". $nId ."'>edit</a></td>\n";
				else
					echo "<td colspan=2> &nbsp; </td>\n";			// Sonst fehlt die Linie 
			}
			else
			{
				if ($nDsnr == $nId)									// Im Editmode. Nur in dieser Zeile Buttons ausgeben
				{
					echo "<td class='width_button_stammprot'><a href='javascript:doit(\"save\",\"". $nId ."\");'>save</a></td>\n";
					echo "<td class='width_button_stammprot'><a href='". $sOriginalFile ."?B=". $nMenuID ."&mode=cancel'>cancel</a></td>\n";
				}
				else
					echo "<td colspan=2> &nbsp; </td>\n";			// Sonst fehlt die Linie 
			}
		} // foreach
	}
	echo "	</tr>\n";
} // StammProtOut()


//---------------------------------------------------------------------------
//- Name		:	SaveErlVermerk											-
//- Descript	:	Erledigungskennzeichen und akt Uhrzeit in den 			-
//-					Stammdaten Logbereich schreiben							-
//- Args		:	(string) $sTable	- Tabellenname						-
//-					(int)	 $nDsnr		- Datensatznummer					-
//-					(array)  $aPostData - POST Variablen					-
//- Ret-Values	:	(bool) FALSE wenn Fehler beim schreiben in DB			-
//- created		:	10.07.2009 - B. Fischer									-
//- change		:															-
//---------------------------------------------------------------------------

function SaveErlVermerk($sTable, $nDsnr, $aPostData)
{
	global $bSqlExecAUS;											// Globaler Schalter fuer Speichern

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData, "aPostData");						// Debugausgabe des Arrays
	}

	isset($aPostData[$nDsnr.':Erledigt']) ? $sErledigt	= 1 				  : $sErledigt	= 0; 
	isset($aPostData[$nDsnr.':Erledigt']) ? $sErlAm		= "CURRENT_TIMESTAMP" : $sErlAm = "NULL"; 
	$sMe 	= $_SESSION['whoiswho'];
	$sSql	= " UPDATE ". $sTable ."  
				SET Erledigt = '". $sErledigt ."', Erl_Am = ". $sErlAm .", Erl_Von = '". $sMe ."' 
				WHERE ID=". $nDsnr ."
			;";
	//ProtocN("stammprot: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db = new db();
		$aRetValue = $db->execute($sSql);
		unset($db);

		if ($aRetValue == false)
			return FALSE;
	}
} // SaveErlVermerk()


//---------------------------------------------------------------------------
//-	Name		:   ReadStProt												-
//- Descript	:   Stammprotokolleintraege lesen							-
//- Args		:   (bool) $bErl	 - True = Erledigte, FALSE = Offene		-
//-				: 	(bool) $bAlle	 - Zeigt alle Eintraege an				-
//-	Ret-Values	:   (array) $aDbData - Eintraege aus DB						-
//- created		:	10.07.2009 - Bernd Fischer								-
//- change		:	 5.03.2019 - B. Fischer									-
//-						- auf Max 2000 Datensaetze beschraenkt				-
//---------------------------------------------------------------------------

function ReadStProt($sTable, $bErl = FALSE, $bAll = FALSE)
{
	$sDbRules = ", DATE_FORMAT(Zeitstempel, '%d.%m.%Y %H:%i:%s')	AS DatumZeit
				 , DATE_FORMAT(Erl_Am, '%d.%m.%Y %H:%i:%s')			AS ErlAm";

	$sSql = "SELECT * ". $sDbRules ." FROM ". $sTable ."";

	if ($bAll == FALSE)
		$bErl == FALSE ? $sSql .= " WHERE Erledigt='FALSE'" : $sSql .= " WHERE Erledigt='TRUE'"; 

	$sSql .= " ORDER BY Zeitstempel DESC LIMIT 2000";

	$db 	 = new db();
	$aDbData = $db->GetDBAssoc($sSql);
	if ($db->num_rows() == 0)
		$aDbData = [];
	unset($db);

	return $aDbData;
} // ReadStProt()


//---------------------------------------------------------------------------
//-	Name		:	DispatchAll											-
//- Descript	:	Alle Eintraege auf einmal auf Erledigt setzen		-
//-					Diese Funktion bleibt nur dem Admin vorbehalten		-
//- Args		:	keine (void)										-
//-	Ret-Values	:	keine (void)										-
//- created		:	Bernd Fischer											-
//- change		:															-
//---------------------------------------------------------------------------

function DispatchAll($sTable)
{
    $aPostData = null;
    global $bSqlExecAUS;											// Globaler Schalter fuer Speichern

	if ($bSqlExecAUS == true)
	{
		printf("<h1> TESTMODUS ... DATEN WERDEN ZUR ZEIT NICHT IN DB GESCHRIEBEN </h1><br>\n");
		DebugArray($aPostData);										// Debugausgabe des Arrays
	}

	$sSql = "	UPDATE 		". $sTable ."  
				SET 		Erl_von = '". $_SESSION['whoiswho'] ."'
							, Erl_am = CURRENT_TIMESTAMP
							, Erledigt = 1 
				WHERE 		Erl_von IS NULL 
							AND Erl_am IS NULL 
							AND Erledigt = '0'
			;";
	//ProtocN("stammprot: sSql", $sSql, false, __FUNCTION__, __LINE__, DEBUG_LOGFILE);

	if ($bSqlExecAUS == false)
	{
		$db = new db();
		$aRetValue = $db->execute($sSql);
		unset($db);

		if ($aRetValue == false)
			return FALSE;
	}
} // DispatchAll()

?>
