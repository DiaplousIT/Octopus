
/*
AddCommission();
CheckMandatory();
CreateCdInputField();
GetValue();
OpenShareOfCommission();
ClientDetails_isNumber();
SaveClientDetails();
SaveClientDetails2();
*/



function AddCommission(Dieses, nZeile)
{
	nZeile = parseInt(nZeile);
	if (nLfdCdLine < nZeile)
		nLfdCdLine = nZeile;

	nLfdCdLine++;

	TbRow = CreateCdInputField('So['+nLfdCdLine+']',		'', '',		0, 'dropdown',	2, '', '', '100%', 'jstab text_norm', '', '');
			CreateCdInputField('ShComm['+nLfdCdLine+']',	'',	TbRow,	1, 'input',		1, '', '', '40px', 'jstab text_norm', '%',  '');
			CreateCdInputField('Leer['+nLfdCdLine+']',		'', TbRow,	2, 'text',	 	1, '', '', '',	   'jstab text_norm', '',  '');
} // AddCommission()


function CheckMandatory(fn, errmsg) 
{
 	var o = document.getElementById(fn);

 	if (o) 
 	{
 		var val = o.value;

 		if (!val || val == '') // || val == 0) 
 		{
 			o.style.backgroundColor ='#FF0000'; 					// error
 			return errmsg;
 		}

 		o.style.backgroundColor ='#FFFFFF'; 						// ok
 	}
 	return '';
} // CheckMandatory


function CreateCdInputField(sField, sFieldValue, TbRow, nCellNr, sType, nColspan, sReadOnly, sBgColor, nWidth, sCssClass, sAddText, sJs)
{
	var sRowName 	= 'Row'+sField;									// Row ID
	var sCelName 	= 'Cel'+sField;									// Cell ID
	var sFieldName 	= sField;										// Field ID
	var Tb = document.getElementById('CommissionTab');				// Tabelle lokalisieren

	if (TbRow == '')												// Kein Row Objekt vorhanden
	{
		var TbRow = Tb.insertRow(nLfdCdLine);						// Row erzeugen
		TbRow.setAttribute('id', sRowName);							// Row ID festlegen
	}

	if (sType == 'dropdown')										// Dropdown
	{
		var TbElement = document.createElement('select');			// Select Box erzeugen
		TbElement.setAttribute('id', sFieldName);					// Select Box ID
		TbElement.setAttribute('name', sFieldName);					// Select Box Name
		nWidth		!= '' ? TbElement.style.width = nWidth	: '';	// Input Feld nWidth
		sCssClass	!= '' ? TbElement.className = sCssClass	: '';	// Css Class

		for (i = 0; i < aSoName.length; i++)						// aSoName Array durchlaufen
		{
			DBoxOption = document.createElement('option');			// Optionsfeld anlegen
			DBoxOption.setAttribute('value', aSoId[i]);				// Options Value
			DBoxOption.innerHTML = aSoName[i];						// Options Text
			TbElement.appendChild(DBoxOption);						// Element anlegen
		} // for
	}
	else if (sType == 'text')										// Textfeld
	{
		var TbElement = document.createElement('p');				// Input Feld erzeugen
		TbElement.setAttribute('name', sFieldName);					// Input Feld Name
		TbElement.setAttribute('id', sFieldName);					// Input Feld ID

		nWidth		!= '' ? TbElement.style.width = nWidth				: '';	// Input Feld nWidth
		sBgColor 	!= '' ? TbElement.style.backgroundColor = sBgColor 	: '';	// BG Farbe
		sCssClass	!= '' ? TbElement.className = sCssClass				: '';	// Css Class

		LeerFeld = document.createElement("leer");					// Optionsfeld anlegen
		LeerFeld.innerHTML = sFieldValue;							// Options Text
		TbElement.appendChild(LeerFeld);							// Element anlegen
	}
	else															// Text / hidden ?
	{
		var TbElement = document.createElement('input');			// Input Feld erzeugen
		TbElement.setAttribute('name', sFieldName);					// Input Feld Name
		TbElement.setAttribute('id', sFieldName);					// Input Feld ID

		sType 		!= '' ? TbElement.setAttribute('type', sType) 			: '';	// Type festlegen
		sFieldValue != '' ? TbElement.setAttribute('value', sFieldValue) 	: '';	// Value eintragen
		sReadOnly 	!= '' ? TbElement.setAttribute('readonly', sReadOnly) 	: '';	// Readonly
		sBgColor 	!= '' ? TbElement.style.backgroundColor = sBgColor 		: '';	// BG Farbe
		nWidth		!= '' ? TbElement.style.width = nWidth					: '';	// Input Feld nWidth
		sCssClass	!= '' ? TbElement.className = sCssClass					: '';	// Css Class
		sJs			!= '' ? TbElement.setAttribute('onchange', sJs)			: '';	// Javascript Funktion

		TbElement.style.color = '#000000';							// Textfarbe
	}
	
	var TbCell1 = TbRow.insertCell(nCellNr);						// Tab Zelle einfuegen
	TbCell1.style.border='0px solid';								// Zellenrahmen
	TbCell1.setAttribute('id', sCelName);							// Zellen ID
	TbCell1.colSpan = nColspan;										// Colspan
	sBgColor != '' ? TbCell1.style.backgroundColor = sBgColor : '';	// BG Farbe
	TbCell1.className = 'jstab';										// Css Class
	TbCell1.appendChild(TbElement);									// Element anlegen

	sAddText != '' ? TbCell1.appendChild(document.createTextNode(sAddText)) : ''; 	// Text anfuegen

	return TbRow;													// Row Objekt zurueck
} // CreateCdInputField()


function GetValue(fn) 
{
 	var o = document.getElementById(fn);

 	if (o)
 		return o.value;

 	return '';
} // GetValue


function OpenShareOfCommission(Dieses, nMenuId, sRoleId, nPmscId, nRegion)
{
 	var width	= 1375;
	var height	= 620;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('PmscShareOfCommission.php?B='+nMenuId+'&r='+sRoleId+'&p='+nPmscId+'&rg='+nRegion+'', 'ShareOfCommissionAction', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // OpenShareOfCommission()


function ClientDetails_isNumber(Dieses)
{
	sValue	= Dieses.value;
	sId		= Dieses.id;
	sValue = sValue.replace('.', '');
	sValue = sValue.replace(',', '.');

	if ((sValue != parseFloat(sValue)) ||
		(sValue == ''))
	{
		alert('Not a number ('+sValue+')');
		document.getElementById(sId).value = "";
	}
	else
		document.getElementById(sId).value = sValue;
} // my_isNumber()


function SaveClientDetails(roleid, key, sMandatory) 
{
	var aMandatory = json_decode(sMandatory);

	for (var fi in aMandatory) 
	{
		var fn = aMandatory[fi];
		var msg = CheckMandatory(fn, 'Missing mandatory data!');
		if (msg != '') 
		{
			alert(msg);
			return;
		}
	}

	// Eindeutigkeit des Namens pruefen
	var ajax = new sack();
	var name = GetValue('Name');
	var url = 'ajax-get-data.php?src=ClientName&name='+name+'&role='+roleid;

	ajax.requestFile = url;
	ajax.onCompletion = function() 
	{
		SaveClientDetails2(ajax, key); 								// hier wird ggf. ein submit ausgeloest!
	};
	var o = document.getElementById('checking');

	if (o)
		o.innerHTML = 'checking data ...';

	ajax.runAJAX();
} // SaveClientDetails


function SaveClientDetails2(ajax, key) 
{
	var content = ajax.response;									// Antwort von Ajax abholen

	if (content != '' && content != key) 
	{
		var o = document.getElementById('checking');
		if (o)
			o.innerHTML = '';

		alert('Company name already exists!');
		return;
	}

	SubmitClientDetails('save');									// (alle) Pruefungen sind ok - nun also submit
} // SaveClientDetails2

