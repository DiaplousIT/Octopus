<?php
//---------------------------------------------------------------------------
//- Name    :   AjxServer.php                                               -
//- Descript:   Ajax Servermodul fuer Hintergrund Kommunikation zwischen    -
//-                 Browser + Server                                        -
//- created :   18.06.2013 - B. Fischer                                     -
//- change  :   31.01.2014 - B. Fischer                                     -
//-                 - SmsPicSize()                  geaendert               -
//-                 - resizeImage()                 zugefuegt               -
//-             16.05.2014 - B. Fischer                                     -
//-                 - SetPersonalConatactInfos()    zugefuegt               -
//-                                                                         -
//-             13.01.2015 - B. Fischer                                     -
//-                 - Umstellung auf MySql                                  -
//-                                                                         -
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
SmsSize();
resizeImage();
*/

require_once('lib/constant.php');                                   // Datenbankverbindung aufbauen
require_once('lib/wuerth.php');                                     // Lib Funktionen
require_once('lib/functions.php');                                  // Lib Funktionen

//protoc("AjxServer Post", print_r($_POST, true), "test.log");

if (isset($_POST['Vers']) && $_POST['Vers'] == "SMSbild")
    SmsPicSize($_POST);

if (isset($_POST['Vers']) && $_POST['Vers'] == "PersContact")
    SetPersonalContactInfos($_POST);


//---------------------------------------------------------------------------
//- Name        :   SetPersonalContactInfos                             -
//- Descript    :   Daten einer Personal Contact Anfrage speichern          -
//- Args        :   (array) $aPostData      - POST Variablen                -
//- Ret-Values  :   keine (void)                                            -
//- created     :   16.05.2014 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

function SetPersonalContactInfos($aPostData)
{
    $sPostPar = "";
    //ProtocN("AjxServer: aPostData", print_r($aPostData, true), false, __FUNCTION__, __LINE__, "test.log");

    foreach ($aPostData AS $sPostKey => $sPostValue)                    // Postparameter herausfiltern
    {
        //protoc("sPostKey", $sPostKey, "test.log");
        //protoc("sPostValue", $sPostValue, "test.log");

        if (($sPostKey != "Vers") &&
            ($sPostKey != "sName") &&
            ($sPostKey != "sTitle") &&
            ($sPostKey != "nUserId") &&
            ($sPostKey != "sUserName") &&
            ($sPostKey != "sURI"))
        $sPostPar .= "&".$sPostKey."=".$sPostValue;
    } // foreach
    //protoc("sPostPar", $sPostPar, "test.log");

    $sPage      = SecureInput($aPostData['sName']);                     // Name PHP File
    $sTitel     = SecureInput($aPostData['sTitle']);                    // Titel PHP File
    $nUserId    = SecureInput($aPostData['nUserId']);                   // User ID
    $sUserName  = SecureInput($aPostData['sUserName']);                 // User Name
    $sUserId    = SecureInput($aPostData['nUserId']);                   // User ID
    $sUrl       = SecureInput($aPostData['sURI']);              // URL
    $sUrl       .= $sPostPar;
    $nAktiv     = 1;

    $sSql = "   INSERT INTO PersContactInfo
                                (
                                    Page
                                    , Titel
                                    , Uri
                                    , UserName
                                    , UserID
                                    , Datum
                                    , Aktiv
                                )
                            VALUES
                                (
                                    '". $sPage ."'
                                    , '". $sTitel ."'
                                    , '". $sUrl ."'
                                    , '". $sUserName ."'
                                    , ". $nUserId ."
                                    , CURRENT_TIMESTAMP
                                    , ". $nAktiv ."
                                )
            ;";
    //ProtocN("AjxServer: sSql", $sSql, false, __FUNCTION__, __LINE__, "test.log");
    $db         = new db();
    $aDbResult  = $db->execute($sSql);
    unset($db);

    if ($aDbResult == false)
        ProtocN("AjxServer: Problems occurred when saving", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
} // SetPersonalContactInfos()


//---------------------------------------------------------------------------
//- Name        :   SmsPicSize                                              -
//- Descript    :   Speichert die Breite + Hoehe es aktuellen Browserfensters-
//-                     in den entspr. Session Variablen + gibt diese       -
//-                     masse zurueck an den Browser                        -
//- Args        :   (array) $aPostData      - POST Variablen                -
//- Ret-Values  :   keine (void)                                            -
//- created     :   18.06.2013 - B. Fischer                                 -
//- change      :   31.01.2014 - B. Fischer                                 -
//-                     - resizeImage() eingebunden                         -                                                       -
//---------------------------------------------------------------------------

function SmsPicSize($aPostData)
{
    //  protoc("File", print_r($aPostData['File'], true), "test.log");
    //  printf("PostWidth=(%s), PostHeight=(%s)<br>\n", $aPostData['Width'], $aPostData['Height']);
    //  printf("SessWidth=(%s), SessHeight=(%s)<br>\n", $_SESSION['Width'], $_SESSION['Height']);

    if (isset($aPostData['Width']) && isset($aPostData['Height']))
    {
        $sPicfile = $_POST['File'];


//---
//- Proportionen berechnen
//---
        $aSize = getimagesize($sPicfile);
        //  DebugArray($aSize, "aSize");

        $nBreite    = $aSize[0];
        $nHoehe     = $aSize[1];
        $nNeueBreite = intval($_REQUEST['Width'] - 150);
        $nNeueHoehe  = intval($_REQUEST['Height'] - 150);
        //printf("1 - nBreite=(%s), nHoehe=(%s), nNeueBreite=(%s), nNeueHoehe=(%s)<br>\n", $nBreite, $nHoehe, $nNeueBreite, $nNeueHoehe);

        $aNewSize = resizeImage($nBreite, $nHoehe, $nNeueBreite, $nNeueHoehe);
        //DebugArray($aWert, "aWert");
        $nBreite = $aNewSize[0];
        $nHoehe  = $aNewSize[1];

        echo "<DIV id='objfoto'>
            <img alt='' src='". $sPicfile ."' width='". $nBreite ."' height='". $nHoehe ."' border='0'>
            </DIV>\n";
    }
} // SmsPicSize()


function xSmsPicSize($aPostData)
{
    if (isset($aPostData['Width']) && isset($aPostData['Height']))
    {
        $sPicfile = SecureInput($aPostData['File']);
        //protoc("sPicFile", $sPicFile);
        $nBreite = intval($_REQUEST['Width']);
        $nHoehe  = intval($_REQUEST['Height']);

        //protoc("nHoehe", $nHoehe);

        if (($nBreite > 300) && ($nBreite > 300))
        {
            $nBreite = ($nBreite - 250);
            $nHoehe  = ($nHoehe - 250);
        }
        $_SESSION['Width']  = $nBreite;
        $_SESSION['Height'] = $nHoehe;

        //protoc("Ausgabe-nBreite", $nBreite);
        //protoc("Ausgabe-nHoehe", $nHoehe);
        //protoc("Ausgabe-sPicfile", $sPicfile);

        echo "<DIV id='objfoto'>
            <img alt='' src='". $sPicfile ."' width='". $nBreite ."' height='". $nHoehe ."' border='0'>
            </DIV>\n";
    }
} // SmsPicSize()


//---------------------------------------------------------------------------
//- Name        :   resizeImage                                             -
//- Descript    :   Berechnung der Bildmasse proportional zur Fenstergroesse-
//- Args        :   (int) $nWidth           - Breite                        -
//-                 (int) $nHeight          - Hoehe                         -
//-                 (int) $nMaxWidth        - Max. Breite                   -
//-                 (int) $nMaxHeight       - Max. Hoehe                    -
//- Ret-Values  :   keine (void)                                            -
//- created     :   31.01.2014 - B. Fischer                                 -
//---------------------------------------------------------------------------

function resizeImage($nWidth, $nHeight, $nMaxWidth, $nMaxHeight)
{
    $aDestSize  = [];
    $nSrcRatio  = $nWidth / $nHeight;                               // width/height ratio
    $nDestRatio = $nMaxWidth / $nMaxHeight;

    if ($nDestRatio > $nSrcRatio)
    {
        $aDestSize[1] = $nMaxHeight;                                // Hoehe
        $aDestSize[0] = ceil($nMaxHeight * $nSrcRatio);             // Breite
    }
    else
    {
        $aDestSize[0] = $nMaxWidth;                                 // Breite
        $aDestSize[1] = ceil($nMaxWidth / $nSrcRatio);              // Hoehe
    }

    return $aDestSize;
} // resizeImage()



?>
