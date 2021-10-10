<?php
include_once('base/base.php');  // Datenbankverbindung aufbauen

$data = "";
if(isset($_GET['getAuftraegeByLetters']) && isset($_GET['letters'])) 
{

    $letters = $_GET['letters'];
    //$letters = preg_replace("/[^a-z0-9 ]/si","",$letters);

    $abauftragnr = sprintf("SELECT ID_Auftrag, Auftrag FROM auftrag where Auftrag like '%s%%' order by Auftrag DESC", $letters);
    $abauftragnrergebnis1 = mysql_query($abauftragnr);
    $i = 0;
    $data = '';
    while($row = mysql_fetch_object($abauftragnrergebnis1)) 
    {
        $data .= $row->Auftrag . '|';
        $i++;
    }

}
// the echoed items must look like ...
// echo "Item1|Item2|Item3|Item4|...|";
echo $data;

?>
