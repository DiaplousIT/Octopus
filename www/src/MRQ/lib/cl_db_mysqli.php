<?php
//---------------------------------------------------------------------------
//- Name:       db_mysqli.php                                               -
//- Descript:   mySQLi DB Klasse                                            -
//- created:     9.08.2016 - B. Fischer                                     -
//- history:                                                                -
//---------------------------------------------------------------------------

require_once("wuerth.php");

class db_mysqli
{
    PROTECTED $db_user;
    PROTECTED $db_pass;
    PROTECTED $db_server;
    PROTECTED $db_port;
    PROTECTED $insert_id;
    PROTECTED $affected_rows;
    PROTECTED $num_rows;
    PROTECTED STATIC $con;
    PROTECTED STATIC $queries;
    PROTECTED STATIC $verbindungen;

    PUBLIC function __construct($datenbank)
    {
        if (!is_resource(self::$con))
        {
            self::$con = new mysqli($this->db_server, $this->db_user, $this->db_pass, $datenbank, $this->db_port);
            if (!self::$con)
                die('Fehler beim Verbinden zur Datenbank ('. $datenbank .' / '. $this->db_server .' / '. $this->db_user .')');
                //die('Fehler bei connect! ErrNo ('. mysql_errno() .') ErrMsg ('. mysql_error() .')');
            ++self::$verbindungen;
        }
    }


    PUBLIC function prepare($var)
    {
        return mysqli_real_escape_string($var);
    } // prepare()


    PUBLIC function execute($sSql)
    {
        mysqli_set_charset(self::$con, 'utf8');
        ++self::$queries;
        ProtocN("SQL", $sSql, false, __FUNCTION__, __LINE__, "../debug.log");
        $erg = mysqli_query(self::$con, $sSql);

        if (gettype($erg) == 'boolean')
            return $erg;

        $this->affected_rows = mysqli_affected_rows(self::$con);
        $this->num_rows = mysqli_num_rows($erg);
        if ($this->num_rows)
        {
            $i = 1;
            while($array[$i] = mysqli_fetch_assoc($erg))
            {
                ++$i;
            } // while
            mysqli_free_result($erg);
            unset($array[$i]);
            return $array;
        }

        $this->insert_id = mysqli_insert_id(self::$con);
        return true;
    } // execute()


//---------------------------------------------------------------------------
//- Name:       GetDBAssoc                                                  -
//- Descript:   Erzeugen eines Assoziativen Arrays aus dem DB Result von    -
//-                 query.                                                  -
//- Args:       (string) $sSql          - Sql query String                  -
//- Ret-Values: (array)  $array         - Assoziative Array                 -
//- created:    30.05.2007 - B. Fischer                                     -
//- change:      5.01.2015 - B. Fischer                                     -
//-                 - Wenn keine Eintraege vorhanden, leeres Array zurueck  -
//---------------------------------------------------------------------------

    PUBLIC function GetDBAssoc($sSql)
    {
        mysqli_set_charset(self::$con, 'utf8');
        ++self::$queries;
        ProtocN("SQL", $sSql, false, __FUNCTION__, __LINE__, "../debug.log");
        $erg = mysqli_query(self::$con, $sSql);

        if (gettype($erg) == 'boolean')
            return $erg;

        $this->affected_rows = mysqli_affected_rows(self::$con);
        $this->num_rows = mysqli_num_rows($erg);

        if ($this->num_rows() == 0)
            return array();

        if ($this->num_rows)
        {
            $i = 1;

            while ($array[$i] = mysqli_fetch_assoc($erg))
            {
                ++$i;
            } // while

            mysqli_free_result($erg);
            unset($array[$i]);

            return $array;
        }

        $this->insert_id = mysqli_insert_id(self::$con);
        return true;
    } // GetDBAssoc()


//---------------------------------------------------------------------------
//- Name:       GetDBArray                                                  -
//- Descript:   Erzeugen eines Arrays mit den kompletten Daten aus dem      -
//-                 DB Result von query.                                    -
//- Args:       (string) $sSql          - Sql query String                  -
//- Ret-Values: (array) $array          - Array mit kompl. Dateninhalt      -
//- created:    30.05.2007 - B. Fischer                                     -
//- change:      5.01.2015 - B. Fischer                                     -
//-                 - Wenn keine Eintraege vorhanden, leeres Array zurueck  -
//---------------------------------------------------------------------------

    PUBLIC function GetDBArray($sSql)
    {
        mysqli_set_charset(self::$con, 'utf8');
        ++self::$queries;
        ProtocN("SQL", $sSql, false, __FUNCTION__, __LINE__, "../debug.log");
        $erg = mysqli_query(self::$con, $sSql);

        if (gettype($erg) == 'boolean')
            return $erg;

        $this->affected_rows = mysqli_affected_rows(self::$con);
        $this->num_rows = mysqli_num_rows($erg);

        if ($this->num_rows() == 0)
            return array();

        if ($this->num_rows)
        {
            $i = 1;
            while ($array[$i] = mysqli_fetch_array($erg, MYSQL_ASSOC))
            {
                ++$i;
            } // while
            mysqli_free_result($erg);
            unset($array[$i]);

            $aDbData = array();
            foreach($array[1] AS $nKey => $sVar)
            {
                $aDbData[$nKey] = $sVar;
            } // foreach

            return $aDbData;
        }

        $this->insert_id = mysqli_insert_id(self::$con);
        return true;
    } // GetDBArray()


//---------------------------------------------------------------------------
//- Name        :   GetDBOject                                              -
//- Descript    :   Erzeugen eines Objects mit den kompletten Daten aus dem -
//-                 DB Result von query.                                    -
//- Args        :   (string) $sSql          - Sql query String              -
//- Ret-Values  :   (object) $DbObjcet      - Object mit kompl. Dateninhalt -
//- created     :   10.03.2015 - B. Fischer                                 -
//- change      :                                                           -
//---------------------------------------------------------------------------

    PUBLIC function GetDBOject($sSql)
    {
        mysqli_set_charset(self::$con, 'utf8');
        ++self::$queries;
        ProtocN("SQL", $sSql, false, __FUNCTION__, __LINE__, "../debug.log");
        $erg = mysqli_query(self::$con, $sSql);

        if (gettype($erg) == 'boolean')
            return $erg;

        $this->affected_rows = mysqli_affected_rows(self::$con);
        $this->num_rows = mysqli_num_rows($erg);

        if ($this->num_rows() == 0)
            return array();

        if ($this->num_rows)
        {
            $row = mysqli_fetch_object($erg);
            mysqli_free_result($erg);

            return $row;
        }

        $this->insert_id = mysqli_insert_id(self::$con);
        return true;
    } // GetDBOject()


//---------------------------------------------------------------------------
//- Name:       GetDBRow                                                    -
//- Descript:   Erzeugen eines Arrays mit nur einem Eintrag aus dem         -
//-                 DB Result von query.                                    -
//- Args:       (string) $sSql          - Sql query String                  -
//- Ret-Values: (array) $array          - Array mit kompl. Dateninhalt      -
//- created:    30.05.2007 - B. Fischer                                     -
//- change:                                                                 -
//---------------------------------------------------------------------------

    PUBLIC function GetDBRow($sSql)
    {
        mysqli_set_charset(self::$con, 'utf8');
        ++self::$queries;
        ProtocN("SQL", $sSql, false, __FUNCTION__, __LINE__, "../debug.log");
        $erg = mysqli_query(self::$con, $sSql);

        if (gettype($erg) == 'boolean')
            return $erg;

        $this->affected_rows = mysqli_affected_rows(self::$con);
        $this->num_rows = mysqli_num_rows($erg);
        if ($this->num_rows)
        {
            $row = mysqli_fetch_array($erg);
            mysqli_free_result($erg);
            return $row;
        }

        $this->insert_id = mysqli_insert_id(self::$con);
        return true;
    } // GetDBArray()


//---------------------------------------------------------------------------
//- Name:       GetSqlValue                                                 -
//- Descript:   Auslesen eines einzelnen Wertes aus einer Tabelle           -
//-                                                                         -
//- Example:    $sString = "";                                              -
//              $db->GetSqlValue($sSql, $sString);                          -
//              printf("sString=(%s)\n", $sString);                         -
//                                                                          -
//- Args:       (string) $sSql          - Sql query String                  -
//-             (string) Referenz auf $sRetValue - Returnwert mit DB Daten  -
//- Ret-Values: (bool) false = Fehler, true = ok                            -
//-                 +  $sRetValue in Referenz                               -
//- created:    30.05.2007 - B. Fischer                                     -
//- change:                                                                 -
//---------------------------------------------------------------------------

    PUBLIC function GetSqlValue($sSql, &$sRetValue = "")
    {
        mysqli_set_charset(self::$con, 'utf8');
        $aDbData = array();
        ++self::$queries;
        ProtocN("SQL", $sSql, false, __FUNCTION__, __LINE__, "../debug.log");
        $erg = mysqli_query(self::$con, $sSql);

        if (gettype($erg) == 'boolean')
            $sRetValue = null;
            return $erg;

        $this->affected_rows = mysqli_affected_rows(self::$con);
        $this->num_rows = mysqli_num_rows($erg);
        $aDbData = mysqli_fetch_array($erg);
        $aDbData ? $sRetValue = $aDbData[0] : $sRetValue = null;
        return true;
    } // GetSqlValue()


    PUBLIC function insert_id()
    {
        return $this->insert_id;
    } // insert_id()


    PUBLIC function affected_rows()
    {
        return $this->affected_rows;
    } // affected_rows()


    PUBLIC function num_rows()
    {
        return $this->num_rows;
    } // num_rows()


    PUBLIC function queries()
    {
        return self::$queries;
    } // queries()


    PUBLIC function verbindungen()
    {
        return self::$verbindungen;
    } // verbindungen()


//---------------------------------------------------------------------------
//- Name:       GetFieldType                                                -
//- Descript:   Ermitteln der Feldtypen                                     -
//- Args:       (string) $sSql          - Sql query String                  -
//- Ret-Values: (array) $array          - Array mit Feldtypen               -
//- created:    15.01.2010 - B. Fischer                                     -
//- change:                                                                 -
//---------------------------------------------------------------------------

    PUBLIC function GetFieldType($sSql)
    {
        ++self::$queries;
        $erg    = mysqli_query(self::$con, $sSql);
        $nFields = mysqli_num_fields($erg);
        $this->affected_rows = mysqli_affected_rows(self::$con);
        $this->num_rows = mysqli_num_rows($erg);
        $table  = mysqli_field_table($erg, 0);

        for ($i = 0; $i < $nFields; $i++)
        {
            $sType  = mysqli_field_type($erg, $i);
            $sName  = mysqli_field_name($erg, $i);
            $nLen   = mysqli_field_len($erg, $i);
            $sFlags = mysqli_field_flags($erg, $i);
            $array[$i] = $sType;
        }
        mysqli_free_result($erg);
        return $array;
    } // GetFieldType()


}//Ende class db_mysqli

?>
