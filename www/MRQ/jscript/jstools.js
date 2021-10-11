//---------------------------------------------------------------------------
//- Name    :   jstools.js                                                  -
//- Descript:   JScripte tools                                              -
//- created :   30.10.2012 - B. Fischer                                     -
//- change  :   25.03.2014 - B. Fischer                                     -
//-                 - PersonalContact()                     zugefuegt       -
//-             16.05.2014 - B. Fischer                                     -
//-                 - ajxCall()                             zugefuegt       -
//-                 - PersonalContact()                     geaendert       -
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ajxCall();
PersonalContact();
*/


var nPostCurrency   =   2;
var nPostQuantity   =   3;
var nPostDensity    =   4;


// unkontrolliertes backspace unterdruecken
if (typeof window.event != 'undefined')
{
    document.onkeydown = function() // IE
    {
        var nKeycode = event.keyCode;
        if (nKeycode == 8)
        {
            if (event.srcElement.name == undefined)
                return false;

            if (event.srcElement.readOnly == true)
                return false;

            // backspace auf dropdown unterdruecken..
            if (event.srcElement.type == "select-one")
                return false;
        }
    };
}


//-----------------
//- Functions
//-----------------

function ajxCall(sName, sTitle, nUserId, sUserName, sURI, sTyp)
{
    var strURL='AjxServer.php';                         //Seite mit den moeglichen Orte als XML-Datei
    var xmlHttpReq = false;
    var self = this;

    self.xmlHttpReq = window.XMLHttpRequest ? self.xmlHttpReq = new XMLHttpRequest(): self.xmlHttpReq = new ActiveXObject('Microsoft.XMLHTTP');

    self.xmlHttpReq.open('POST', strURL, true);
    self.xmlHttpReq.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    var querystring = 'Vers='+sTyp+'&sName='+sName+'&sTitle='+sTitle+'&nUserId='+nUserId+'&sUserName='+sUserName+'&sURI='+sURI+'';
    self.xmlHttpReq.send(querystring);                  //Anfrage wird gesendet
} // ajxCall()


    function CheckDate(X)
    {
      var S;
      X =X.split('.');if(X.length!=3)return !1;
      var i,D=new Date(X[2],--X[1],X[0]);
      var M='getDate/getMonth/getFullYear'.split('/');
      i=1;
      i=X[2]-1+i;
      if(i<1000)
        {
        if (i>80)
            X[2]=1900+i;
         else
            X[2]=2000+i ;

        D=new Date(X[2],X[1],X[0]);
        }

      for(i=0;i<3;i++)
      if((X[i]-(X[i]=D[M[i]]()))||(''+X[i]=='NaN'))return !1;

        X[1]++;return X.join('.');
    } // CheckDate()

    // ist das eine zahl ?
    // wir erwarten , als Decimal-Separator und den Punkt als Tausendertrenner




    function toNumber(s)
    {
        var n="";
        n = s.replace(".", "");                                     // erst die punkt raus
        n = n.replace(",", ".");                                    // dann kommas durch punkte ersetzen
        n = parseFloat(n);

        if (isNaN(n))
            n = 0;

        return n;
    } // toNumber()


function showNumber(zahl, Kommastellen, Kommazeichen, Tausenderzeichen)
{
    var neu = '';
    // Runden
    var f = Math.pow(10, Kommastellen);
    zahl = '' + parseInt( zahl * f + (.5 * (zahl > 0 ? 1 : -1)) ) / f ;
    // Komma ermittlen
    var idx = zahl.indexOf(".");


    // fehlende Nullen einfuegen
    // wenn kommastellen gefordert...

    zahl += (idx == -1 ? '.' : '' )
     + f.toString().substring(1);

    // Nachkommastellen ermittlen
    idx = zahl.indexOf('.');
    if (idx == -1)
        idx = zahl.length;
    else
        neu = Kommazeichen + zahl.substr(idx + 1, Kommastellen);

    // Tausendertrennzeichen einfuegen
    while(idx > 0)
    {
        if (idx - 3 > 0)
            neu = Tausenderzeichen + zahl.substring( idx - 3, idx) + neu;
        else
            neu = zahl.substring(0, idx) + neu;

        idx -= 3;
    }
    return neu;
} // showNumber()


function CheckDatum(nDate, Dieses, nWithFuture, bDelField)
{
    var bDelField = (bDelField == null) ? true : bDelField;         // es gibt in JS kein default, deshalb hier (true) setzen, wenn nicht uebergeben

    if (nDate.length < 9)                                           // Falsches Format
    {
        alert('Wrong form of Date. Please use DD.MM.YYYY');         // Hinweis ausgeben
        if (Dieses != '')
            document.getElementById(Dieses.id).value = "";          // Feld loeschen
        return false;                                               // + zurueck
    }

    if (nDate.indexOf(':', 0) > -1)                                 // Datum mit : getrennt
    {
        nDate = nDate.replace(/:/g, '.');                           // Alle : gegen . austauschen
        document.getElementById(Dieses.id).value = nDate;
    }

    Datum = nDate.split('.');                                       // Datum zerlegen
    Datum[0] = parseInt(Datum[0], 10);                              // Tag erzeugen
    Datum[1] = parseInt(Datum[1], 10) - 1;                          // Monat korrigieren + erzeugen

    NewDate = new Date(Datum[2], Datum[1], Datum[0]);               // Neues Datumsobjekt
    if (NewDate.getDate() == Datum[0] && NewDate.getMonth() == Datum[1] && NewDate.getFullYear() == Datum[2])
    {
        if (nWithFuture == 1)                                       // Auf Zukunft pruefen
        {
            Jetzt = new Date();                                     // Aktuelles Daten
            if (NewDate > Jetzt)                                    // Datum > akt. Datum
                alert('Future Date.');                              // Zukunft
        }
    }
    else                                                            // Ungueltiges Datum
    {
        alert('Wrong Date');                                        // Hinweis ausgeben
        if ((Dieses != '') && (bDelField == true))
            document.getElementById(Dieses.id).value = "";          // Feld loeschen
        return false;                                               // zurueck Fehler
    }
    return true;                                                    // zurueck Ok
} // CheckDatum()


function CheckZeit(nTime, Dieses, bDelField)
{
    var bDelField = (bDelField == null) ? true : bDelField;         // es gibt in JS kein default, deshalb hier (true) setzen, wenn nicht uebergeben

    if (nTime.length < 5)                                           // Falsches Format
    {
        alert('Wrong form of Time. Please use HH:MM');              // Hinweis ausgeben
        if (Dieses != '')
            document.getElementById(Dieses.id).value = "";          // Feld loeschen
        return false;                                               // + zurueck
    }

    if (nTime.indexOf('.', 0) > -1)                                 // Zeit mit . getrennt
    {
        Zeit = nTime.split('.');                                    // Zeit zerlegen
        Zeit[0] = parseInt(Zeit[0], 10);                            // Stunde erzeugen
        Zeit[1] = parseInt(Zeit[1], 10);                            // Minute erzeugen
    }
    else                                                            // Zeit mit : getrennt
    {
        Zeit = nTime.split(':');                                    // Zeit zerlegen
        Zeit[0] = parseInt(Zeit[0], 10);                            // Stunde erzeugen
        Zeit[1] = parseInt(Zeit[1], 10);                            // Minute erzeugen
    }

    NewTime = new Date();                                           // Neues Datumsobjekt
    NewTime.setHours(Zeit[0], Zeit[1]);                             // Zeit setzen
    if (NewTime.getHours() == Zeit[0] && NewTime.getMinutes() == Zeit[1])
    {
        //alert('Time ok.');                                        // Datum ok
        return true;
    }
    else                                                            // Ungueltiges Datum
    {
        alert('Wrong Time');                                        // Hinweis ausgeben
        if ((Dieses != '') && (bDelField == true))
            document.getElementById(Dieses.id).value = "";          // Feld loeschen
        return false;                                               // zurueck
    }
} // CheckZeit()


function dump(arr, level)
{
    var dumped_text = '';
    if (!level)
        level = 0;

    // The padding given at the beginning of the line.
    var level_padding = '';

    for (var j = 0; j < level + 1; j++)
        level_padding += '    ';

    if (typeof(arr) == 'object')            // Array/Hashes/Objects
    {
        for(var item in arr)
        {
            var value = arr[item];

            if (typeof(value) == 'object')  // If it is an array,
            {
                dumped_text += level_padding + '\"' + item + '\" ...\\n';
                dumped_text += dump(value, level + 1);
            }
            else
            {
                dumped_text += level_padding + '\"' + item + '\" => \"' + value + '\"\\n';
            }
        } // for
    }
    else                                    // Stings/Chars/Numbers etc.
    {
        dumped_text = '===>'+arr+'<===('+typeof(arr)+')';
    }
    return dumped_text;
} // dump()


function number_format( /* in: float   */ number,
        /* in: integer */ laenge,
        /* in: String  */ sep,
        /* in: String  */ th_sep )
{
    number = Math.round( number * Math.pow(10, laenge) ) / Math.pow(10, laenge);
    str_number = number+'';
    arr_int = str_number.split('.');

    if (!arr_int[0])
        arr_int[0] = '0';

    if (!arr_int[1])
        arr_int[1] = '';

    if (arr_int[1].length < laenge)
    {
        nachkomma = arr_int[1];

        for (i = arr_int[1].length + 1; i <= laenge; i++)
        {
                nachkomma += '0';
        } // for

        arr_int[1] = nachkomma;
    }

    if (th_sep != '' && arr_int[0].length > 3)
    {
        Begriff = arr_int[0];
        arr_int[0] = '';

        for(j = 3; j < Begriff.length ; j += 3)
        {
            Extrakt = Begriff.slice(Begriff.length - j, Begriff.length - j + 3);
            arr_int[0] = th_sep + Extrakt +  arr_int[0] + '';
        } // for

        str_first = Begriff.substr(0, (Begriff.length % 3 == 0)?3:(Begriff.length % 3));
        arr_int[0] = str_first + arr_int[0];
    }

    return arr_int[0]+sep+arr_int[1];
} // number_format()


function GetDocumentValueById(nId, nZahl)
{
    if (nZahl == 1)                                 // Als Zahl einlesen
    {
        var sValue = 0;
        if (document.getElementById(nId))
            if (document.getElementById(nId).value != '')
                sValue = InZahl(document.getElementById(nId).value);
    }
    else                                            // Als Text einlesen
    {
        var sValue = "";
        if (document.getElementById(nId))
            if (document.getElementById(nId).value != '')
                sValue = document.getElementById(nId).value;
    }

    return sValue;
} // GetDocumentValueById()


function in_array(item, arr)
{
    for (p = 0; p < arr.length; p++)
    {
        if (item == arr[p])
            return true;
    }
    return false;
} // in_array()


function InZahl(Wert)
{
    var PosPunkt = Wert.indexOf('.', 0);
    var PosKomma = Wert.indexOf(',', 0);
    if (PosKomma < 0)
        PosKomma = Wert.length;

    while ((0 <= PosPunkt) && (PosPunkt < PosKomma))
    {
        Wert = Wert.substring(0, PosPunkt) + Wert.substring(PosPunkt + 1, Wert.length);
        PosPunkt = Wert.indexOf('.', 0);
        PosKomma--;
    } // while

    PosKomma = Wert.indexOf(',', 0);
    if (PosKomma >= 0)
        Wert = Wert.substring(0, PosKomma) + '.' + Wert.substring(PosKomma + 1, Wert.length);

    return parseFloat(Wert);
} // InZahl()


function my_isNaN(s)
{
    var n = "";
    n = s.replace(".", "");                     // Punkte rausnehmen
    n = n.replace(",", ".");                    // dann Kommas durch Punkte ersetzen
    n = parseFloat(n);

    if (isNaN(n))                               // keine Zahl
    {
        alert("This is no number:\n"+element.value);
        return true;
    }
    else                                        // Es ist 'ne Zahl
        return false;
} // my_isNaN()


function my_isNumber(Dieses)
{
    sValue  = Dieses.value;
    sId     = Dieses.id;

    sValue = sValue.replace('.', '');
    sValue = sValue.replace(',', '.');

    if (sValue != parseFloat(sValue))
    {
        alert('Not a number ('+sValue+')');
        document.getElementById(sId).value = "";
    }
    else
        document.getElementById(sId).value = sValue;
} // my_isNumber()


function OpenKalender(option, bShow)
{
    var bShow = (bShow == null) ? true : bShow;         // es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
    if (bShow == false)
        return;

    var width   = 304;
    var height  = 220;
    var left    = (screen.width  - width) / 2;
    var top     = (screen.height - height) / 2;

    window.open('kalender.php?option='+option,'Anwender','top='+top+',left='+left+',width='+width+'px,height='+height+'px');
} // OpenKalender()


function PersonalContact(aPersContact, nAnz, sName, sTitel, nUserId, sUserName, sHost, sURI, nMenuId, sRoleId)
{
    var sText = '';
    var height  = 500;
    var width   = 900;
    var left    = (screen.width  - width) / 2;
    var top     = (screen.height - height) / 2;

    nAnz = parseInt(nAnz);

    for (i = 1; i <= nAnz; i++)
    {
        sText = sText +aPersContact[i]['UserName']+'\n';
        sText = sText +aPersContact[i]['Phone']+'\n';
        sText = sText +aPersContact[i]['Info1']+'\n\n';
        sText = sText +aPersContact[i]['eMail']+'\n';
        sText = sText +aPersContact[i]['Info2']+'\n';
        sText = sText + '\n';
    } // for

    ajxCall(sName, sTitel, nUserId, sUserName, sURI, 'PersContact');    // Ajax Aufruf

    window.open('PersContInfo.php?B='+nMenuId+'&r='+sRoleId+'', '_blank', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,dependent=no,resizable=no,');
} // PersonalContact()


function Punkt2Komma(Dieses)
{
    var sVar = Dieses.value;
    var PosPunkt = sVar.indexOf('.', 0);

    if (PosPunkt >= 0)
        sVar = sVar.substring(0, PosPunkt) + ',' + sVar.substring(PosPunkt + 1, sVar.length);

    document.getElementById(Dieses.id).value = sVar;
} // Punkt2Komma()


function ReloadOpenerWindow()
{
    if (window.opener && !window.opener.closed)
        window.opener.location.reload();
} // ReloadOpenerWindow()


function SetAdmHelp(sName, nMenuId, sOriginalfile, sHelpFile)
{
    var width   = 790;
    var height  = 280;
    var left    = (screen.width  - width) / 2;
    var top     = (screen.height - height) / 2;

    return window.open('SimpleUpload.php?B='+nMenuId+'&lst='+sOriginalfile+'&f='+sHelpFile+'&filekat=AdmSetHelpFiles&t=Helpfiles', '_blank', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,dependent=no,resizable=no,');
} // SetAdmHelp()


function SetDocumentValueById(nId, sValue)
{
    document.getElementById(nId).value = sValue;
} // SetDocumentValueById()


function sleep(ms)
{
    var zeit =(new Date()).getTime();
    var stoppZeit = zeit + ms;
    while((new Date()).getTime() < stoppZeit){};
} // sleep()


function strncmp(a, b, length)
{
    var a = a.substring(0, length);
    var b = b.substring(0, length);

    return a == b;
} // strncmp()





function json_decode(str_json)
{
    var json = this.window.JSON;

    if (typeof json === 'object' && typeof json.parse === 'function')
    {
        try
        {
            return json.parse(str_json);
        }
        catch (err)
        {
            if (!(err instanceof SyntaxError))
            {
                throw new Error('Unexpected error type in json_decode()');
            }
            this.php_js = this.php_js || {};
            this.php_js.last_error_json = 4; // usable by json_last_error()
            return null;
        }
    }

    var cx = /[\u0000\u00ad\u0600-\u0604\u070f\u17b4\u17b5\u200c-\u200f\u2028-\u202f\u2060-\u206f\ufeff\ufff0-\uffff]/g;
    var j;
    var text = str_json;

// Parsing happens in four stages. In the first stage, we replace certain
// Unicode characters with escape sequences. JavaScript handles many characters
// incorrectly, either silently deleting them, or treating them as line endings.
    cx.lastIndex = 0;

    if (cx.test(text))
    {
        text = text.replace(cx, function (a) {
            return '\\u' + ('0000' + a.charCodeAt(0).toString(16)).slice(-4);
        });
    }

// In the second stage, we run the text against regular expressions that look
// for non-JSON patterns. We are especially concerned with '()' and 'new'
// because they can cause invocation, and '=' because it can cause mutation.
// But just to be safe, we want to reject all unexpected forms.
// We split the second stage into 4 regexp operations in order to work around
// crippling inefficiencies in IE's and Safari's regexp engines. First we
// replace the JSON backslash pairs with '@' (a non-JSON character). Second, we
// replace all simple value tokens with ']' characters. Third, we delete all
// open brackets that follow a colon or comma or that begin the text. Finally,
// we look to see that the remaining characters are only whitespace or ']' or
// ',' or ':' or '{' or '}'. If that is so, then the text is safe for eval.

    if ((/^[\],:{}\s]*$/).
            test(text.replace(/\\(?:["\\\/bfnrt]|u[0-9a-fA-F]{4})/g, '@').
            replace(/"[^"\\\n\r]*"|true|false|null|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?/g, ']').
            replace(/(?:^|:|,)(?:\s*\[)+/g, '')))
    {
// In the third stage we use the eval function to compile the text into a
// JavaScript structure. The '{' operator is subject to a syntactic ambiguity
// in JavaScript: it can begin a block or an object literal. We wrap the text
// in parens to eliminate the ambiguity.
        j = eval('(' + text + ')');

        return j;
    }

    this.php_js = this.php_js || {};
    this.php_js.last_error_json = 4;                                // usable by json_last_error()
    return null;
} // json_decode()

if (typeof String.prototype.trim === "undefined") {
    String.prototype.trim = function () {
            return this.replace(/\s+$/, "").replace(/^\s+/, "");
    };
}

function is_numeric (mixed_var) {
      // http://kevin.vanzonneveld.net
      // +   original by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
      // +   improved by: David
      // +   improved by: taith
      // +   bugfixed by: Tim de Koning
      // +   bugfixed by: WebDevHobo (http://webdevhobo.blogspot.com/)
      // +   bugfixed by: Brett Zamir (http://brett-zamir.me)
      // *     example 1: is_numeric(186.31);
      // *     returns 1: true
      // *     example 2: is_numeric('Kevin van Zonneveld');
      // *     returns 2: false
      // *     example 3: is_numeric('+186.31e2');
      // *     returns 3: true
      // *     example 4: is_numeric('');
      // *     returns 4: false
      // *     example 4: is_numeric([]);
      // *     returns 4: false
      return (typeof(mixed_var) === 'number' || typeof(mixed_var) === 'string') && mixed_var !== '' && !isNaN(mixed_var);
}

/*
 * http://murphys-world.dyndns.org/pages/javascript-htmlentities.php
 *
 * typ:
 * 0    = Keine Anfuehrungszeichen umwandeln
 * 1    = Nur einfache Anfuehrungszeichen umwandeln
 * 2    = Nur doppelte Anfuehrungszeichen umwandeln (Standardeinstellung)
 + 3    = Beide Arten (einfache und doppelte Anfuehrungszeichen) umwandeln
 */
function js_htmlentities(str,typ) {
      if(typeof str=="undefined") str="";
      if(typeof typ!="number") typ=2;
      typ=Math.max(0,Math.min(3,parseInt(typ)));
      var html=new Array();
      html[38]="amp"; html[60]="lt"; html[62]="gt";
      if(typ==1 || typ==3) html[39]="#039";
      if(typ==2 || typ==3) html[34]="quot";
      for(var i in html)
        eval("str=str.replace(/"+String.fromCharCode(i)+"/g,\"&"+html[i]+";\");");
      var entity=new Array(
        "nbsp","iexcl","cent","pound","curren","yen","brvbar","sect",
        "uml","copy","ordf","laquo","not","shy","reg","macr",
        "deg","plusmn","sup2","sup3","acute","micro","para","middot",
        "cedil","sup1","ordm","raquo","frac14","frac12","frac34","iquest",
        "Agrave","Aacute","Acirc","Atilde","Auml","Aring","AElig","Ccedil",
        "Egrave","Eacute","Ecirc","Euml","Igrave","Iacute","Icirc","Iuml",
        "ETH","Ntilde","Ograve","Oacute","Ocirc","Otilde","Ouml","times",
        "Oslash","Ugrave","Uacute","Ucirc","Uuml","Yacute","THORN","szlig",
        "agrave","aacute","acirc","atilde","auml","aring","aelig","ccedil",
        "egrave","eacute","ecirc","euml","igrave","iacute","icirc","iuml",
        "eth","ntilde","ograve","oacute","ocirc","otilde","ouml","divide",
        "oslash","ugrave","uacute","ucirc","uuml","yacute","thorn","yuml"
      );
      for(var i in entity)
        eval("str=str.replace(/"+String.fromCharCode(i*1+160)+"/g,\"&"+entity[i]+";\");");
      return str;

} // js_htmlentities

/*
 * http://phpjs.org/functions/get_html_translation_table/
 *
 * quote_style:
 *      'ENT_NOQUOTES'
 *      'ENT_COMPAT'    (default)
 *      'ENT_QUOTES'
 */
function get_html_translation_table_js (table, quote_style) {
      // http://kevin.vanzonneveld.net
      // +   original by: Philip Peterson
      // +    revised by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
      // +   bugfixed by: noname
      // +   bugfixed by: Alex
      // +   bugfixed by: Marco
      // +   bugfixed by: madipta
      // +   improved by: KELAN
      // +   improved by: Brett Zamir (http://brett-zamir.me)
      // +   bugfixed by: Brett Zamir (http://brett-zamir.me)
      // +      input by: Frank Forte
      // +   bugfixed by: T.Wild
      // +      input by: Ratheous
      // %          note: It has been decided that we're not going to add global
      // %          note: dependencies to php.js, meaning the constants are not
      // %          note: real constants, but strings instead. Integers are also supported if someone
      // %          note: chooses to create the constants themselves.
      // *     example 1: get_html_translation_table('HTML_SPECIALCHARS');
      // *     returns 1: {'"': '&quot;', '&': '&amp;', '<': '&lt;', '>': '&gt;'}
      var entities = {},
        hash_map = {},
        decimal;
      var constMappingTable = {},
        constMappingQuoteStyle = {};
      var useTable = {},
        useQuoteStyle = {};

      // Translate arguments
      constMappingTable[0] = 'HTML_SPECIALCHARS';
      constMappingTable[1] = 'HTML_ENTITIES';
      constMappingQuoteStyle[0] = 'ENT_NOQUOTES';
      constMappingQuoteStyle[2] = 'ENT_COMPAT';
      constMappingQuoteStyle[3] = 'ENT_QUOTES';

      useTable = !isNaN(table) ? constMappingTable[table] : table ? table.toUpperCase() : 'HTML_SPECIALCHARS';
      useQuoteStyle = !isNaN(quote_style) ? constMappingQuoteStyle[quote_style] : quote_style ? quote_style.toUpperCase() : 'ENT_COMPAT';

      if (useTable !== 'HTML_SPECIALCHARS' && useTable !== 'HTML_ENTITIES') {
        throw new Error("Table: " + useTable + ' not supported');
        // return false;
      }

      entities['38'] = '&amp;';
      if (useTable === 'HTML_ENTITIES') {
        entities['160'] = '&nbsp;';
        entities['161'] = '&iexcl;';
        entities['162'] = '&cent;';
        entities['163'] = '&pound;';
        entities['164'] = '&curren;';
        entities['165'] = '&yen;';
        entities['166'] = '&brvbar;';
        entities['167'] = '&sect;';
        entities['168'] = '&uml;';
        entities['169'] = '&copy;';
        entities['170'] = '&ordf;';
        entities['171'] = '&laquo;';
        entities['172'] = '&not;';
        entities['173'] = '&shy;';
        entities['174'] = '&reg;';
        entities['175'] = '&macr;';
        entities['176'] = '&deg;';
        entities['177'] = '&plusmn;';
        entities['178'] = '&sup2;';
        entities['179'] = '&sup3;';
        entities['180'] = '&acute;';
        entities['181'] = '&micro;';
        entities['182'] = '&para;';
        entities['183'] = '&middot;';
        entities['184'] = '&cedil;';
        entities['185'] = '&sup1;';
        entities['186'] = '&ordm;';
        entities['187'] = '&raquo;';
        entities['188'] = '&frac14;';
        entities['189'] = '&frac12;';
        entities['190'] = '&frac34;';
        entities['191'] = '&iquest;';
        entities['192'] = '&Agrave;';
        entities['193'] = '&Aacute;';
        entities['194'] = '&Acirc;';
        entities['195'] = '&Atilde;';
        entities['196'] = '&Auml;';
        entities['197'] = '&Aring;';
        entities['198'] = '&AElig;';
        entities['199'] = '&Ccedil;';
        entities['200'] = '&Egrave;';
        entities['201'] = '&Eacute;';
        entities['202'] = '&Ecirc;';
        entities['203'] = '&Euml;';
        entities['204'] = '&Igrave;';
        entities['205'] = '&Iacute;';
        entities['206'] = '&Icirc;';
        entities['207'] = '&Iuml;';
        entities['208'] = '&ETH;';
        entities['209'] = '&Ntilde;';
        entities['210'] = '&Ograve;';
        entities['211'] = '&Oacute;';
        entities['212'] = '&Ocirc;';
        entities['213'] = '&Otilde;';
        entities['214'] = '&Ouml;';
        entities['215'] = '&times;';
        entities['216'] = '&Oslash;';
        entities['217'] = '&Ugrave;';
        entities['218'] = '&Uacute;';
        entities['219'] = '&Ucirc;';
        entities['220'] = '&Uuml;';
        entities['221'] = '&Yacute;';
        entities['222'] = '&THORN;';
        entities['223'] = '&szlig;';
        entities['224'] = '&agrave;';
        entities['225'] = '&aacute;';
        entities['226'] = '&acirc;';
        entities['227'] = '&atilde;';
        entities['228'] = '&auml;';
        entities['229'] = '&aring;';
        entities['230'] = '&aelig;';
        entities['231'] = '&ccedil;';
        entities['232'] = '&egrave;';
        entities['233'] = '&eacute;';
        entities['234'] = '&ecirc;';
        entities['235'] = '&euml;';
        entities['236'] = '&igrave;';
        entities['237'] = '&iacute;';
        entities['238'] = '&icirc;';
        entities['239'] = '&iuml;';
        entities['240'] = '&eth;';
        entities['241'] = '&ntilde;';
        entities['242'] = '&ograve;';
        entities['243'] = '&oacute;';
        entities['244'] = '&ocirc;';
        entities['245'] = '&otilde;';
        entities['246'] = '&ouml;';
        entities['247'] = '&divide;';
        entities['248'] = '&oslash;';
        entities['249'] = '&ugrave;';
        entities['250'] = '&uacute;';
        entities['251'] = '&ucirc;';
        entities['252'] = '&uuml;';
        entities['253'] = '&yacute;';
        entities['254'] = '&thorn;';
        entities['255'] = '&yuml;';
      }

      if (useQuoteStyle !== 'ENT_NOQUOTES') {
        entities['34'] = '&quot;';
      }
      if (useQuoteStyle === 'ENT_QUOTES') {
        entities['39'] = '&#39;';
      }
      entities['60'] = '&lt;';
      entities['62'] = '&gt;';


      // ascii decimals to real symbols
      for (decimal in entities) {
        if (entities.hasOwnProperty(decimal)) {
          hash_map[String.fromCharCode(decimal)] = entities[decimal];
        }
      }

      return hash_map;
} // get_html_translation_table_js

/*
 * http://phpjs.org/functions/html_entity_decode/
 */
function js_html_entity_decode (string, quote_style) {
      // http://kevin.vanzonneveld.net
      // +   original by: john (http://www.jd-tech.net)
      // +      input by: ger
      // +   improved by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
      // +    revised by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
      // +   bugfixed by: Onno Marsman
      // +   improved by: marc andreu
      // +    revised by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
      // +      input by: Ratheous
      // +   bugfixed by: Brett Zamir (http://brett-zamir.me)
      // +      input by: Nick Kolosov (http://sammy.ru)
      // +   bugfixed by: Fox
      // -    depends on: get_html_translation_table
      // *     example 1: html_entity_decode('Kevin &amp; van Zonneveld');
      // *     returns 1: 'Kevin & van Zonneveld'
      // *     example 2: html_entity_decode('&amp;lt;');
      // *     returns 2: '&lt;'
      var hash_map = {},
        symbol = '',
        tmp_str = '',
        entity = '';
      tmp_str = string.toString();

      if (false === (hash_map = get_html_translation_table_js('HTML_ENTITIES', quote_style))) {
        return false;
      }

      // fix &amp; problem
      // http://phpjs.org/functions/get_html_translation_table:416#comment_97660
      delete(hash_map['&']);
      hash_map['&'] = '&amp;';

      for (symbol in hash_map) {
        entity = hash_map[symbol];
        tmp_str = tmp_str.split(entity).join(symbol);
      }
      tmp_str = tmp_str.split('&#039;').join("'");

      return tmp_str;
} // js_html_entity_decode
