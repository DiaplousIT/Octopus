<?php

//---------------------------------------------------------------------------
//- Name	: 	ajax-get-tootltip.php										-
//- Descript:	Daten fuer Tooltipp HTML-bereitstellen						-
//- created	:	08.01.2013 - Arno Bruckardt									-
//- change	:																-
//---------------------------------------------------------------------------

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen


$content = '';
$sSrc = $_GET['src'] ?? '';


switch ($sSrc) 
{
	
	case 'flags':
		$sImg = $_GET['key'];
		if (trim($sImg) != '') 
		{
			$sImg = htmlentities((string) $sImg);
			echo "<img src=\"images/flags/medium/".$sImg."\" title=\"".$sImg."\" alt=\"".$sImg."\" border=0>\n";
		} 
		else 
		{
			echo "<img src=\"images/spacer.gif\" title='' alt='' border=0>\n";
		}		

		break;
		
	case 'ext_flags': 												// extended flags - zZt unbenutzt, steht als Muster hier 
		$sImg = $_GET['key'];
																	// ggf. Daten aus der DB lesen
		echo '<table class="table">';		
		echo '<tr>';
		echo '<td class="ohne_rahmen">';
		echo "<img src=\"images/flags/medium/".$sImg."\" title=\"".$sImg."\" alt=\"".$sImg."\" border=0>\n";		
		echo '</td>';
		echo '</tr>';
		echo '<tr>';
		echo '<td class="ohne_rahmen" align="center">';
		echo $sImg;
		echo '</td>';
		echo '</tr>';
		echo '</table>';		
		break;
} // switch $sSrc

echo $content;

?>