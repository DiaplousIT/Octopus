<?php

//---------------------------------------------------------------------------
//- Name:       impressum.php                                               -
//- Descript:   Ausgabe des Impressum.                                      -
//-                 REINER HTML CODE.. z.Zt. kein php script enthalten      -
//- created:     7.08.2009 - B. Fischer                                     -
//- change:                                                                 -
//---------------------------------------------------------------------------

?>
<HTML>
<HEAD>
    <TITLE>IMPRESSUM</TITLE>
    <META http-equiv='X-UA-Compatible' content='IE=8' />
    <META name='author' content='C@mper' />
    <META name='robots' content='noindex' />
    <link rel="stylesheet" type="text/css" href="css/lus.css">
<script type=text/javascript>
<!--
    function linkTo_UnCryptMailto(s)
    {
        location.href=decryptString(s, -2);
    } // linkTo_unCryptMailto()


    function decryptString(enc, offset)
    {
        var dec = "";
        var len = enc.length;
        for (var i = 0; i < len; i++)
        {
            var n = enc.charCodeAt(i);
            if (n >= 0x2B && n <= 0x3A)
            {
                dec += decryptCharcode(n, 0x2B, 0x3A, offset);
            }
            else if (n >= 0x40 && n <= 0x5A)
            {
                dec += decryptCharcode(n, 0x40, 0x5A, offset);
            }
            else if (n >= 0x61 && n <= 0x7A)
            {
                dec += decryptCharcode(n, 0x61, 0x7A,offset);
            }
            else
            {
                dec += enc.charAt(i);
            }
        }
        return dec;
    } // decryptString()


    function decryptCharcode(n, start, end, offset)
    {
        n = n + offset;
        if (offset >0 && n > end)
        {
            n = start + (n - end - 1);
        }
        else if (offset < 0 && n < start)
        {
            n = end - (start - n - 1);
        }
        return String.fromCharCode(n);
    } // decryptCharcode()


-->
</script>

</HEAD>

<BODY>

<h1 style=font-family:Arial;font-size:12pt;>Impressum</h1>

<table width=70%>
    <tr>
        <td width=35% class=impr_text_norm>
<!-- linke Seite  -->
            <table class=impr_table>
                <tr><td class=impr_text_headline>   Address:                                        </td></tr>
                <tr><td class=impr_text_norm>       MRQ Octopus UG                                  </td></tr>
                <tr><td class=impr_text_norm>       Marcusallee 16                                  </td></tr>
                <tr><td class=impr_text_norm>       D-28359 Bremen                                  </td></tr>
                <tr><td class=impr_text_norm>&nbsp;</td></tr>
                <tr><td class=impr_text_norm>       Phone: +49 151 571 674 51                       </td></tr>
                <tr><td class=impr_text_norm><a href="mailto:contact@mrquality.de;">contact@mrquality.de</a></td></tr>
                <tr><td class=impr_text_norm>&nbsp;</td></tr>
                <tr><td class=impr_text_headline>   Management:                                     </td></tr>
                <tr><td class=impr_text_norm>       Dr. Konstantinos Tsetsos                        </td></tr>
                <tr><td class=impr_text_norm>&nbsp;</td></tr>
                <tr><td class=impr_text_norm>&nbsp;</td></tr>
                <tr><td class=impr_text_headline>   Commercial Register Number:                     </td></tr>
                <tr><td class=impr_text_norm>       HRB 37073                                       </td></tr>
                <tr><td class=impr_text_norm>&nbsp;</td></tr>
                <tr><td class=impr_text_headline>   Lower District Court:                           </td></tr>
                <tr><td class=impr_text_norm>       Bremen                                          </td></tr>
                <tr><td class=impr_text_norm>&nbsp;</td></tr>
                <tr><td class=impr_text_headline>   Responsible for Editorial Layout:               </td></tr>
                <tr><td class=impr_text_norm>       Y.Fakie                                </td></tr>
                <tr><td class=impr_text_norm>       Phone.: +49 151 113 484 77                        </td></tr>
                <tr><td class=impr_text_norm><a href="mailto:y.fakie@mrquality.de;">y.fakie@mrquality.de</a></td></tr>
            </table>
        </td>

        <td width=10% class=impr_text_norm> &nbsp; </td>

        <td width=55% class=impr_text_norm>
<!-- rechte Seite  -->
            <table class=impr_table>
                <tr><td class=impr_text_headline><center>   Software Licence Agreement for                  </center></td></tr>
                <tr><td class=impr_text_headline><center>   MRQ Octopus UG</center></td></tr>
                <tr><td class=impr_text_headline><center>   German War Cover                                </center></td></tr>
                <tr><td class=impr_text_norm>               By using the login and using this software you shall be     </td></tr>
                <tr><td class=impr_text_norm>               deemed to have accepted the terms and conditions set out    </td></tr>
                <tr><td class=impr_text_norm>               below:                                                      </td></tr>
                <tr><td class=impr_text_norm>&nbsp;</td></tr>
                <tr>
                    <td class=impr_text_norm>
                        <ul class=impr_list>
                            <li> MRQ is making this software available to you free of any cost or charges on the basis 'as-is', without any express or implied warranties whatsoever.  </li>
                            <li> MRQ shall use best reasonable efforts to ensure data safety and availability of the system at all times. Necessary service times will be kept at a reasonable minimum. </li>
                            <li> You must not alter the software, user licence or installer in any way. </li>
                            <li> You acknowledge that MRQ owns all associated intellectual property rights relating to the software. </li>
                            <li> In no event will the authors, partners or contributors be held liable for any damages, claims or other liabilities direct or indirect, arising from the use of this software. </li>
                        </ul>
                    </td>
                </tr>
                <tr><td class=impr_text_headline><center>   This software licence is governed by and construed                  </center></td></tr>
                <tr><td class=impr_text_headline><center>   in accordance with the laws of Germany and you                      </center></td></tr>
                <tr><td class=impr_text_headline><center>   agree to submit to the exclusive jurisdiction of the                </center></td></tr>
                <tr><td class=impr_text_headline><center>   courts in Bremen, Germany.                                          </center></td></tr>
                <tr><td class=impr_text_norm>&nbsp;</td></tr>
                <tr><td class=impr_text_norm>&nbsp;</td></tr>
                <tr><td class=impr_text_small>              Any indication of other internet homepages / publications do not    </td></tr>
                <tr><td class=impr_text_small>              represent a recommendation. We expressly declare not to have        </td></tr>
                <tr><td class=impr_text_small>              any influence on the layout and contents.                           </td></tr>
            </table>
        </td>
    </tr>
</table>

</BODY>
</HTML>
