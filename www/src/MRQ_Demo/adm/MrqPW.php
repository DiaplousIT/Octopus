<?php
//---------------------------------------------------------------------------
//- Name	:	MrqPW														-
//- Descript:																-
//- created	:	21.01.2014 - B. Fischer										-
//- change	:	15.12.2014 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
MrqPwOut();
*/


require_once('wuerth.php');											// Lib Funktionen
require_once('lib/cl_db_mysqli.php');
require_once('lib/cl_dbi.php');
require_once('lib/functions.php');									// Locale Lib Funktion

session_cache_limiter('nocache');



// ShowGET();
// ShowPOST();

$bHtmlAusgabe = true;												// HTML Ausgabe aktivieren


if ($_POST["user"] != "" && $_POST["pw"] != "")						// User + PW erfasst?
{
	$name = SecureInput($_POST['user']);							// Usernamen aus HTML Arg uebernehmen
	$pw = SecureInput($_POST['pw']);								// PW aus HTML Arg uebernehmen
	$nSalt = 12014;
	$sSaltPW = SaltPassword($pw, $nSalt);

	$sSql = "	SELECT 		* 
				FROM 		lov_user 
				WHERE 		LoginName	  = '". $name ."' 
							AND position = 'admin'
							AND password  = '". $sSaltPW ."'
			;";
	//ProtocN("MrqPW: sSql", $sSql, false, __FUNCTION__, __LINE__);

	$db = new db();
	$aUser = $db->execute($sSql);
	//DebugArray($aUser, "MrqPW - ". __FUNCTION__ ." - ". __LINE__ ." - aUser", DEBUG_LOGFILE);

	if ($db->num_rows() > 0)										// Passenden Datenbankeintrag gefunden
	{
//---
//- Vars belegen
//---
		$bHtmlAusgabe 	= false;									// HTML Ausgabe aktivieren
		$sOriginalFile  = basename(__FILE__);						// Original Filename
		$sTitle			= "Mrq PW";									// Fenstertitel
		$sJSFileName	= "UserVerwaltung";							// JavaScript File
		$sMsg			= "";										// Feld fuer Messages
		$sDbOrder		= "";										// DB Order (Sort)
		$nFilter		= 0;										// Filterwert
		$nSeite			= 0;										// Seitenzahl
		$nClientId		= '';										// Client-ID (f�r SubAdmins)
		$aColumnheader	= array("ID",	 "Name", 	 "Login",	  "Password");	// Tabellenheader
		$aDbFields		= array("MrqID", "UserName", "LoginName", "Password");	// DB Fields


//---
//- Daten aus DB lesen
//---
		$sSql = "	SELECT 		u.*
					FROM 		MrqUser			AS	u
					ORDER BY 	UserName;
				";
		//protoc("MrqPW.php - Main: sSql", $sSql);

		$dbpw = new dbpw();
		$aDbData = $dbpw->GetDBAssoc($sSql);
		//DebugArray($aDbData, "aDbData");
		unset($dbpw);


//---
//- HTML Header Bereich erzeugen
//---
		HtmlHeader($sTitle);										// HTML Header
		HtmlBody($sTitle, $sOriginalFile);							// HTML Body
		HtmlTabHeader($aColumnheader, $aDbFields);					// Tabelle

		MrqPwOut($aDbData, $aDbFields);


//---
//- HTML Foot Bereich erzeugen
//---
		HtmlTabHeaderFoot();												// HTML TabHeader Ende (lib)
		HtmlBodyFoot();														// HTML Bodyende (lib)
		HtmlFoot();															// HTML Seitenende (lib)
	}
	unset($db);
}


//---
//- Funktionen ----------------------------------------
//--- 


function MrqPwOut($aDbData, $aDbFields)
{
	$nZeile = 0;

	foreach($aDbData as $nDbKey => $aDbEntry)
	{
		HtmlTrOpen();
		
		foreach ($aDbFields as $nKey => $sFn)
		{
			$sStyle2 	 = "";										// Style
			$sText		 = "";										// Ausgabetext
			$sStyleFirst = ($nZeile % 2 == 0) ? "" : "background-color:Gainsboro;";
			$sText 		 = $aDbEntry[$sFn];		
	
			$sStyle2 = "white-space:nowrap;";
			$sStyle  = $sStyleFirst . $sStyle2;

			HtmlMakeLabel($sText, "ohne_rahmen", $sStyle);

//			echo "<TD><input type='text' $sStyle name='$sFn' value='$sText' $sOption></TD>\n";
		} // foreach
		HtmlTrClose();
		$nZeile++;
	} // foreach
} // MrqPwOut()



if ($bHtmlAusgabe)
{
//	printf("bHtmlAusgabe=(%s)<br>\n", $bHtmlAusgabe);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>

<head>
<title>Login</title>
<META http-equiv=Content-Type content='text/html; charset=iso-8859-1'>
<META name='author' content='C@mper'>
<META name='robots' content='noindex'>

<style type="text/css">
	@import "css/lus.css";
	td {padding:5px}
</style>

</head>
<body style="margin-left:50px;margin-top:80px" onload="document.data.user.focus();">

<?php 

	if ((file_exists("ab_test.par")))
	{
		echo "<center><img alt='' src='images/test1.jpg' width=250 border='0'></center>\n";
		echo "<br><br>\n";
	}

?>

	<form name="data" method="post" action="MrqPW.php" autocomplete="off">
	<table width='98%' border='0' style='border:2px solid #B0C4DE'>
		<tr>
			<td>
				<table border =0 style="border:1px solid #B0C4DE">
					<tr style="background-color:#B0C4DE">
						<td colspan="2"><br>&nbsp;<span class="title">Welcome !</span>&nbsp;&nbsp;&nbsp;Please login</td>
					</tr>
			
					<tr >
						<td class="unten_ohne" colspan="2">&nbsp;<? echo $_GET["mode"]; ?> </td>
					</tr>
			
					<tr >
						<td class="unten_ohne">name:</td>
						<td class="unten_ohne"><input type='text' name='user' autocomplete='off'></td>
					</tr>
			
					<tr>
						<td >password:</td><td><input type='password' name='pw' autocomplete='off'></td>
					</tr>
			
					<tr style="background-color:#B0C4DE">
						<td colspan="2" align="right">
						<input type="button" class="button" value="login" onclick="submit();">&nbsp;
						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>

	</form>
</body>
</html>
<? }?>