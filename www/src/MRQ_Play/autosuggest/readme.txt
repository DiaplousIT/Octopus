Auto-Suggest with "Ajax Dynamic List"
=====================================

The original sources in this package are from:
http://www.dhtmlgoodies.com/scripts/ajax-dynamic-list/ajax-dynamic-list.zip

License: LGPL

Changes to the original:
- simplified format of the provied items (see beneath)
- more usage of already cached values
- optional auto submit when selecting an option
- inherit width of option list from input field


Usage:
-----

Add these lines to the head section of the document:

	<style type="text/css">
		@IMPORT "autosuggest/autosuggest.css";
	</style>
	<script type="text/javascript" src="autosuggest/ajax.js"></script>
	<script type="text/javascript" src="autosuggest/ajax-dynamic-list.js"></script>

How to apply the script to a text field:
---------------------------------------
You apply this script by adding an onkeyup event to an input. Example:

<form id="myform" name="myform" method="POST" action="..." {...}>

	<input type="text" id="id" name="name" autocomplete="off" onkeyup="ajax_showOptions(this,'getAuftraegeByLetters',event, 'myform')">
	</input>

</form>

The ajax_showOptions function takes four (!) arguments.
The first one should always be "this", i.e. a reference to the text field.
The second one is just a string that is sent to the file on the server.
This is useful in case you are applying this feature to more than one text field.
If you do, this string is something you could check on the server
(example: if "getCountriesByLetters" is set, find countries, if "getStatesByLetters" is set, get states etc.).
The 3rd argument is always event.
If the 4th argument is not NULL, then the named form will be submitted on selection of a value.

Beware:
Don't use onchange="submit()" because setting of the value on mouseclick doesn't work!

Javascript variables:

There are 4 Javascript variables at the top of ajax-dynamic-list.js which you could modify:

var ajaxBox_offsetX = 0;
var ajaxBox_offsetY = 0;
var ajax_list_externalFile = 'ajax-list-data.php'; // Path to external file
var minimumLettersBeforeLookup =2; // Number of letters entered before a lookup is performed.

    * ajaxBox_offsetX = X position offset of the list
    * ajaxBox_offsetY = Y position offset of the list.
    * ajax_list_externalFile = Path to file contacted by Ajax. This is the file that outputs content back to the script.
    * minimumLettersBeforeLookup = How many letters do the user have to type in before the script search for matches

ajax_list_externalFile(ajax-list-data.php):

This external file outputs items back to our script. It outputs the items in the following string format:

	Namibia|Nauru|Nepal|Netherlands|

I.e.: A list where the each item is separated by a pipe(|).
(Also the last item should be followed by the pipe sign
in order to show the option list with one item only)

--- Some parts of this text copied from original description ---
