<?php

//---------------------------------------------------------------------------
//- Name	:	kalender.php												-
//- Descript:	Kalenderbox zur einfach selektion eines Datums				-
//- created	:	B. Fischer													-
//- change	:	24.05.2012 - B. Fischer										-
//-					- Elendig lange if / elseif / else geraffel gegen 		-
//-						for/foreach Schleifen mit dynamischen Variablen 	-
//-						ausgetauscht + CSS eingebunden						-
//-				11.09.2014 - B. Fischer										-
//-					- Kalender englisch (EN) / deutsch (DE) Sprachig		-
//-					- Monat + Jahr als Dropdown (Schaltbar)					-
//-					- JS:SetMonat() zugefuegt								-
//-					- JS:SetJahr() zugefuegt								-
//---------------------------------------------------------------------------

    require_once ('lib/wuerth.php');									// Lib Funktionen
    require_once ('lib/functions.php');									// Lib Funktionen

//ShowGET();
//ShowPOST();

    $sLang = "EN";
    $sMonJahrAsDropDown = true;

    switch ($sLang)
    {
        case "EN":
            $aMonate 	 = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
            $aWochenTage = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];
            break;

        default:
            $aMonate 	 = ["Januar", "Februar", "M&auml;rz", "April", "Mai", "Juni", "Juli", "August", "September", "Oktober", "November", "Dezember"];
            $aWochenTage = ["Mo", "Di", "Mi", "Do", "Fr", "Sa", "So"];
            break;
    } // switch

    $_GET['monat'] == "" ? $monat = date("m") : $monat = $_GET['monat'];
    $_GET['jahr']  == "" ? $jahr  = date("Y") : $jahr  = $_GET['jahr'];

    $monatsanfang	 = mktime(0, 0, 1, $monat, 1, $jahr);
    $ersterwochentag = date("w", $monatsanfang);
    $ersterwochentag == 0 ? $nTagVar = 7 : $nTagVar = $ersterwochentag;		// Wochentag 0 durch 7 ersetzt

    for ($i = $nTagVar, $j = 1; $i <= ($nTagVar + 30); $i++, $j++)
    {
        $tmp = "tag".$i;											// Variablennamen erstellen
        ${$tmp} = $tmp;												// zur Variablen machen

        ${$tmp}  = date("m", mktime(0, 0, 1, $monat,  $j, $jahr));
        ${$tmp}  == $monat ? ${$tmp}  =  $j : ${$tmp}  = "";
    } // for

    echo "<!DOCTYPE html>\n";
    echo "\n<HTML>\n";
    echo "	<HEAD>\n";
    echo "	<title> ". ucfirst($_GET['option']) ."</title>\n";
    echo "	<META http-equiv='X-UA-Compatible' content='IE=8' />\n";
    echo "	<META http-equiv=Content-Type content='text/html; charset=iso-8859-1'>\n";
    echo "	<META name='author' content='C@mper' />\n";
    echo "	<META name='robots' content='noindex' />\n";
    echo "	<link rel='stylesheet' type='text/css' href='css/lus.css'>\n";
    echo "	<script type=text/javascript>\n";
    echo "	<!--\n";
    echo "	

			function close_window()
			{
		 		window.close();
			} // close_window()


			function insertDate(inputfield, date)
			{
				//if (date.length == 9)
				//	date = '0' + date;
				//window.opener.top.frames.Fussnoten.document.getElementById(inputfield).value = date;
				window.opener.document.getElementById(inputfield).value = date;
				if 	((inputfield == 'RepDateFrom') ||
					(inputfield == 'ArbeitszeitVon') ||
					(inputfield == 'opendate') ||
					(inputfield == 'ArbeitszeitBis'))
					window.opener.document.getElementById(inputfield).onchange();
			} // insertDate()


			function SetMonat(nMonat, nJahr)
			{
				nMonat++;
 	 			document.kal.action='kalender.php?option=". $_GET['option'] ."&monat='+nMonat+'&jahr='+nJahr+'';
				document.kal.submit();
			} // SetMonat()


			function SetJahr(Dieses, nMonat)
			{
 	 			document.kal.action='kalender.php?option=". $_GET['option'] ."&jahr='+Dieses.value+'&monat='+nMonat+'';
				document.kal.submit();
			} // SetJahr()

	";

    echo "	-->\n";
    echo "	</script>\n";
    echo "	</HEAD>\n";

    echo "<BODY style='margin:0px;'>\n";
    echo "<form id='kal' name='kal' method='post'>\n";
    echo "<TABLE border='0' id='table1' class='kal_table'>\n";


//---
//- Headline Jahr
//---
    echo "<TR>\n";
    echo "	<TD colspan='3' class='kal_text_head'>\n";

    if ($sMonJahrAsDropDown == false)
    {
        echo "	<a class='kalender_head' href=\"kalender.php?option=". $_GET['option'] ."&jahr=". ($jahr - 1) ."&monat=". $monat ."\"><span style='text-decoration:none;'><</a> ". $jahr ." 
			<a class='kalender_head' href=\"kalender.php?option=". $_GET['option'] ."&jahr=". ($jahr + 1) ."&monat=". $monat ."\"><span style='text-decoration:none;'>></a>\n";
    }
    else
    {
        $aJahr = [];												// Jahr Array
        $nSelJahr = date('Y');											// Aktuelles Jahr

        for ($i = ($nSelJahr + 10); $i >= ($nSelJahr - 90); $i--)		// Jahre von akt Jahr + 1 bis akt Jahr - 90
        {
            $aJahr[] = $i;												// Jahre in Array
        } // for

        //DebugArray($aJahr, "aJahr");									// Debug Ausgabe

        echo "<SELECT name='jahr' id='jahr' class='kal_text_norm' onchange=\"javascript:SetJahr(this, '". $monat ."'); return true;\">\n";

        foreach ($aJahr AS $aJahrEntry)
        {
            $aJahrEntry == $jahr ? $sSelect = " selected" : $sSelect = "";
            echo "<OPTION value='". $aJahrEntry ."' ". $sSelect ."> ". $aJahrEntry ."</OPTION>\n";
        } // foreach

        echo "</SELECT>\n";
    }
    echo "	</TD>\n";


//---
//- Headline Monat
//---
    $monat == "1" ? $sJahrZurueck = $jahr - 1 : $sJahrZurueck = $jahr;
    $monat == "1" ? $sMonatZurueck = "12" : $sMonatZurueck = $monat - 1;

    $sMonatsname = $aMonate[$monat - 1];

    $monat == "12" ? $sJahrWeiter = $jahr + 1 : $sJahrWeiter = $jahr;
    $monat == "12" ? $sMonatWeiter = "1" : $sMonatWeiter = $monat + 1;

    echo "	<TD colspan='4' class='kal_text_head' align='right'>\n";

    if ($sMonJahrAsDropDown == false)
    {
        echo "		<a class='kalender_head' href=\"kalender.php?option=". $_GET['option'] ."&jahr=". $sJahrZurueck ."&monat=". $sMonatZurueck ."\"><span style='text-decoration: none;'><</a> ". $sMonatsname ."
				<a class='kalender_head' href=\"kalender.php?option=". $_GET['option'] ."&jahr=". $sJahrWeiter ." &monat=". $sMonatWeiter ."\"><span style='text-decoration:none;'>></a>\n";
    }
    else
    {
        $aMonat = [];												// Monat Array
        $nSelMonat = date('m');											// Aktueller Monat
        //DebugArray($aMonate, "aMonate");								// Debug Ausgabe

        echo "<SELECT name='monat' id='monat' class='kal_text_norm' onchange=\"javascript:SetMonat(this.options[this.selectedIndex].value, '". $jahr ."'); return true;\">\n";

        foreach ($aMonate AS $nMonatKey => $aMonateEntry)
        {
            ($nMonatKey + 1) == $monat ? $sSelect = " selected" : $sSelect = "";
            echo "<OPTION value='". $nMonatKey ."' ". $sSelect ."> ". $aMonateEntry ."</OPTION>\n";
        } // foreach

        echo "</SELECT>\n";
    }

    echo "	</TD>\n";
    echo "</TR>\n";


//---
//- Subheadline Wochentage
//---
    echo "<TR>\n";
    foreach ($aWochenTage AS $sWochenTag)
        echo "	<TD class='kal_text_head' width='40'>". $sWochenTag ."</TD>\n";
    echo "</TR>\n";


//---
//- Tage
//---
    for ($i = 1, $j = 1; $i <= 42; $i++, $j++)
    {
        $nTrCount = 0;
        $tmp = "tag".$i;											// Variablennamen erstellen

        $sMonat = sprintf("%02d", $monat);
        $sTag = sprintf("%02d", ${$tmp});

        echo "<TD class='kal_text_norm' width='40'>\n";
        echo "<a class='kalender' href=\"javascript:insertDate('". $_GET['option'] ."', '". $sTag .".". $sMonat .".". $jahr ."'); window.close();\"> ". ${$tmp} ."</a>&nbsp;\n";
        echo "</TD>\n";

        if ($j == 7)
        {
            $j = 0;
            echo "</TR>\n";
            echo "<TR>\n";
        }
    } // for

    echo "</TR>\n";
    echo "</TABLE>\n";
    echo "</form>\n";
    echo "</BODY>\n";
    echo "</HTML>\n";
?>