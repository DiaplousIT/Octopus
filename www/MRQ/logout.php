<?php

    //---------------------------------------------------------------------------
    //- Name	: 	logout.php													-
    //- Descript:	Logoutpage													-
    //-					- Zerstoeren der Session								-
    //- created	:	27.07.2009 - B. Fischer										-
    //- change	:	21.12.2012 - B. Fischer										-
    //-					- Header zu https auskommentiert, MRQ Test laeuft noch	-
    //-						nicht unter https									-
    //---------------------------------------------------------------------------


    session_destroy();

    $hostname = $_SERVER['HTTP_HOST'];
    $path = dirname((string)$_SERVER['PHP_SELF']);
    $path = $path == '\\' ? '/' : $path;
    $sTimestamp = time();

    if ($hostname == "localhost") {
        header('Location: http:login.php?'.$sTimestamp.'');
    } else {
        header('Location: https://'.$hostname.($path == '/' ? '' : $path).'/login.php');
    }

?>
