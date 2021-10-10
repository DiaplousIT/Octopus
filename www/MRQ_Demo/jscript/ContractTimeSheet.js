
/*
AddTimeSheetRow();
ComputeHours();
ComputeTime();
isMESZ();
ContractTimeSheetDos();
CreateTsEmptyLine();
CreateTsFromLine();
CreateTsInputField();
DisableButton();
OpenWindowShowFile();
PrintTimeSheet();
*/

var OpFI = null; 													// Final Invoice Fenster falls nicht null
var nLfdTsLine = 3;													// Line Nr
var nTsKey = 0;														// Key Index

function AddTimeSheetRow(Dieses, nZeile)
{
	var nDeb = false;												// Debug Mode 
	nZeile = parseInt(nZeile);										// -> int casten

	nDeb == true ? alert('start mit nTsKey=('+nTsKey+')') : '';

	//nLfdTsLine++;
	switch (nTsKey)
	{
		case 0:
			nDeb == true ? alert('case 0') : '';
			nOldKey = 2;
			nLfdTsLine = 2;
			nTsKey = 3;
			break;

		case 2:
			nDeb == true ? alert('case 2') : '';
			nOldKey = 2;
			nLfdTsLine = 3;
			nTsKey = 3;
			break;

		default:
			nDeb == true ? alert('default: nTsKey=('+nTsKey+')') : '';
			nOldKey = nTsKey;
			nTsKey++;// += 3;
			break;
	} // switch

	nDeb == true ? alert('nLfdTsLine=('+nLfdTsLine+'), nTsKey=('+nTsKey+'), nOldKey=('+nOldKey+')') : '';

	sFromPlaceId		= 'Place['+nOldKey+']';
	sFromDateLocalId	= 'DateLocal['+nOldKey+']';
	sFromTimeLocalId	= 'TimeLocal['+nOldKey+']';
	sFromDateGmtId		= 'DateGmt['+nOldKey+']';
	sFromTimeGmtId		= 'TimeGmt['+nOldKey+']';

	sFromPlace		= document.getElementById(sFromPlaceId).value;
	sFromDateLocal	= document.getElementById(sFromDateLocalId).value;
	sFromTimeLocal	= document.getElementById(sFromTimeLocalId).value;
	sFromDateGmt	= document.getElementById(sFromDateGmtId).value;
	sFromTimeGmt	= document.getElementById(sFromTimeGmtId).value;

	nLfdTsLine++;
	nTsKey++
	nDeb == true ? alert('FromLine - nLfdTsLine=('+nLfdTsLine+'), nTsKey=('+nTsKey+')') : '';

	TbRow = CreateTsFromLine('Leer['+nTsKey+']',	'From', 		'',		0, '#dcdcdc',	 60, 'jstab ohne_rahmen text_bold');
	CreateTsFromLine('LabelPlace['+nTsKey+']', 		sFromPlace, 	TbRow,	1, '#ffffff', 	120, 'jstab ohne_rahmen text_norm');
	CreateTsFromLine('LabelDateLocal['+nTsKey+']', 	sFromDateLocal, TbRow,	2, '#ffffff', 	 70, 'jstab ohne_rahmen text_norm');
	CreateTsFromLine('LabelTimeLocal['+nTsKey+']', 	sFromTimeLocal, TbRow,	3, '#ffffff', 	 40, 'jstab ohne_rahmen text_norm');
	CreateTsFromLine('LabelDateGmt['+nTsKey+']', 	sFromDateGmt, 	TbRow,	4, '#ffffff', 	 70, 'jstab ohne_rahmen text_norm');
	CreateTsFromLine('LabelTimeGmt['+nTsKey+']', 	sFromTimeGmt, 	TbRow,	5, '#ffffff', 	 70, 'jstab ohne_rahmen text_norm');
	CreateTsFromLine('Leer['+nTsKey+']',			'', 			TbRow,	6, '#ffffff',	 60, 'jstab ohne_rahmen text_bold');
	CreateTsFromLine('Leer['+nTsKey+']',			'', 			TbRow,	6, '#ffffff',	 60, 'jstab ohne_rahmen text_bold');
	CreateTsFromLine('Leer['+nTsKey+']',			'', 			TbRow,	6, '#ffffff',	 60, 'jstab ohne_rahmen text_bold');
	CreateTsFromLine('Leer['+nTsKey+']',			'', 			TbRow,	6, '#ffffff',	 60, 'jstab ohne_rahmen text_bold');

	nLfdTsLine++;
	nTsKey++
	nDeb == true ? alert('Create Input Line - nLfdTsLine=('+nLfdTsLine+'), nTsKey=('+nTsKey+')') : '';

	TbRow = CreateTsInputField('Leer['+nTsKey+']',	'Until / to',	'', 	0, 'text',		'', 	'#dcdcdc',   60, 'jstab ohne_rahmen text_bold contract_info_bg',	'');
	CreateTsInputField('Place['+nTsKey+']',			'',				TbRow,	1, 'input',		'', 	'', 		120, 'jstab text_norm',									'');
	CreateTsInputField('DateLocal['+nTsKey+']',		'',				TbRow,	2, 'input',		'', 	'',  		 70, 'jstab text_norm',									'CheckDatum(this.value, this);');
	CreateTsInputField('TimeLocal['+nTsKey+']',		'',				TbRow,	3, 'input',		'', 	'',  		 40, 'jstab text_norm',									'CheckZeit(this.value, this);');
	CreateTsInputField('DateGmt['+nTsKey+']',		'',				TbRow,	4, 'input',		'', 	'',  		 70, 'jstab text_norm',									'CheckDatum(this.value, this);ComputeHours(this, 0);');
	CreateTsInputField('TimeGmt['+nTsKey+']',		'',				TbRow,	5, 'input',		'', 	'',  		 40, 'jstab text_norm',									'CheckZeit(this.value, this);ComputeHours(this, 0);');
	CreateTsInputField('Hours['+nTsKey+']',			'',				TbRow,	6, 'input',		'true', '',  		 40, 'jstab text_norm',									'');
	CreateTsInputField('Type['+nTsKey+']',			'',				TbRow,	7, 'dropdown',	'', 	'',  		 70, 'jstab text_norm',									'');
	CreateTsInputField('Comment['+nTsKey+']',		'',				TbRow,	8, 'input', 	'', 	'', 		150, 'jstab text_norm',									'');
	CreateTsInputField('Leer['+nTsKey+']',			'', 			TbRow,	9, 'text',	 	'',		'',			 60, 'jstab ohne_rahmen text_bold');
} // AddTimeSheetRow()


function ComputeHours(Dieses, nMaxTsKey, nAnzLines)
{
	var nAnzLines = (nAnzLines == null) ? 0 : nAnzLines;			// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
	var nMyLine   = nTsKey > nAnzLines ? nTsKey : nAnzLines;
	var nMaxTsKey = parseInt(nMaxTsKey);

	if (nMyLine > 2)
	{
		for (i = 2; i <= nMyLine; i+=3)		// 5
		{
			var sTimeIdBis	= 'TimeGmt['+i+']';
			var sTimeBis	= GetDocumentValueById(sTimeIdBis, 0);

			var sDateIdBis	= 'DateGmt['+i+']';
			var sDateBis	= GetDocumentValueById(sDateIdBis, 0);
	
			var sTypeId		= 'Type['+i+']';
			var sType		= GetDocumentValueById(sTypeId, 0);

			if (i == 2)
				var sTimeIdVon	= 'TimeGmt[1]';
			else
				var sTimeIdVon	= 'TimeGmt['+(i - 3)+']';

			var sTimeVon	= GetDocumentValueById(sTimeIdVon, 0);

			if (i == 2)
				var sDateIdVon	= 'DateGmt[1]';
			else
				var sDateIdVon	= 'DateGmt['+(i - 3)+']';

			var sDateVon		= GetDocumentValueById(sDateIdVon, 0);

			var sHoursId 	= 'Hours['+i+']';

			if ((sDateVon != '') &&
				(sDateBis != '') &&
				(sTimeVon != '') &&
				(sTimeBis != ''))
			{
				var aCompTime 	= new Array();

				aCompTime = ComputeTime(sDateVon, sDateBis, sTimeVon, sTimeBis);

				if (aCompTime[0] == 'ERR')							// Fehler
				{
					document.getElementById(Dieses.id).value = '';	// Eingabefeld loeschen
					document.getElementById(sHoursId).value = '';	// hours Feld loeschen
				}
				else
					document.getElementById(sHoursId).value = (aCompTime[0] < 10 ? '0' + aCompTime[0] : aCompTime[0])+':'+(aCompTime[1] < 10 ? '0' + aCompTime[1] : aCompTime[1]);
			}
			else
			{
				if (i <= nMaxTsKey)
					document.getElementById(sHoursId).value = '';
			}
		} // for
	}
	else if (nMyLine == 2)
	{
		var sTimeIdBis	= 'TimeGmt[2]';
		var sTimeBis 	= document.getElementById(sTimeIdBis).value;
		var sDateIdBis	= 'DateGmt[2]';
		var sDateBis	= document.getElementById(sDateIdBis).value;

		var sTypeId		= 'Type[2]';
		var sType		= document.getElementById(sTypeId).value;
		var sTimeIdVon	= 'TimeGmt[1]';
		var sTimeVon	= document.getElementById(sTimeIdVon).value;
		var sDateIdVon	= 'DateGmt[1]';
		var sDateVon	= document.getElementById(sDateIdVon).value;
		var sHoursId 	= 'Hours[2]';

		if ((sDateVon != '') &&
			(sDateBis != '') &&
			(sTimeVon != '') &&
			(sTimeBis != ''))
		{
			var aCompTime 	= new Array();

			aCompTime = ComputeTime(sDateVon, sDateBis, sTimeVon, sTimeBis);

			if (aCompTime[0] == 'ERR')								// Fehler
			{
				document.getElementById(Dieses.id).value = '';		// Eingabefeld loeschen
				document.getElementById(sHoursId).value = '';		// hours Feld loeschen
			}
			else
				document.getElementById(sHoursId).value = (aCompTime[0] < 10 ? '0' + aCompTime[0] : aCompTime[0])+':'+(aCompTime[1] < 10 ? '0' + aCompTime[1] : aCompTime[1]);
		}
		else
		{
			document.getElementById(sHoursId).value = '';
		}
	}
} // ComputeHours()


function ComputeTime(sDateVon, sDateBis, sTimeVon, sTimeBis)
{
	var aCompTime 	= new Array();

	if ((sDateVon != '') &&
		(sDateBis != '') &&
		(sTimeVon != '') &&
		(sTimeBis != ''))
	{
		sDateVon = sDateVon.split('.');								// Datum zerlegen
		sDateVon[0] = parseInt(sDateVon[0], 10);					// Tag erzeugen
		sDateVon[1] = parseInt(sDateVon[1], 10) - 1;				// Monat korrigieren + erzeugen

		if (sTimeVon.indexOf('.', 0) > -1)							// Zeit mit . getrennt
		{
			sTimeVon = sTimeVon.split('.');							// Zeit zerlegen
			sTimeVon[0] = parseInt(sTimeVon[0], 10);				// Stunde erzeugen
			sTimeVon[1] = parseInt(sTimeVon[1], 10);				// Minute erzeugen
		}
		else														// Zeit mit : getrennt
		{
			sTimeVon = sTimeVon.split(':');							// Zeit zerlegen
			sTimeVon[0] = parseInt(sTimeVon[0], 10);				// Stunde erzeugen
			sTimeVon[1] = parseInt(sTimeVon[1], 10);				// Minute erzeugen
		}

		sDateBis = sDateBis.split('.');								// Datum zerlegen
		sDateBis[0] = parseInt(sDateBis[0], 10);					// Tag erzeugen
		sDateBis[1] = parseInt(sDateBis[1], 10) - 1;				// Monat korrigieren + erzeugen

		if (sTimeBis.indexOf('.', 0) > -1)							// Zeit mit . getrennt
		{
			sTimeBis = sTimeBis.split('.');							// Zeit zerlegen
			sTimeBis[0] = parseInt(sTimeBis[0], 10);				// Stunde erzeugen
			sTimeBis[1] = parseInt(sTimeBis[1], 10);				// Minute erzeugen
		}
		else														// Zeit mit . getrennt
		{
			sTimeBis = sTimeBis.split(':');							// Zeit zerlegen
			sTimeBis[0] = parseInt(sTimeBis[0], 10);				// Stunde erzeugen
			sTimeBis[1] = parseInt(sTimeBis[1], 10);				// Minute erzeugen
		}

		var StartDate	= new Date(sDateVon[2], sDateVon[1], sDateVon[0], sTimeVon[0], sTimeVon[1]);	// Neues Datumsobjekt
		var EndDate		= new Date(sDateBis[2], sDateBis[1], sDateBis[0], sTimeBis[0], sTimeBis[1]);	// Neues Datumsobjekt
		
		if (EndDate < StartDate)
		{
			alert('Incorrect time order.');							// Fehlerhinweis
			aCompTime[0] = 'ERR';									// Fehlercode -> array
		}
		else
		{
			var nDatediff 	= (EndDate - StartDate) / 1000;			// Weil millisek, durch 1000
			var nStd 	= Math.floor(nDatediff / 3600);				// Stunden berechnen
			var nMin 	= Math.floor((nDatediff % 3600) / 60);		// Minuten berechnen

			if ((isMESZ(StartDate) == true) && (isMESZ(EndDate) == false))	// Start Sommerzeit - End Winterzeit
				nStd--;

			if ((isMESZ(EndDate) == true) && (isMESZ(StartDate) == false))	// Start Winterzeit - End Sommerzeit
				nStd++;
			
			aCompTime[0] = nStd;
			aCompTime[1] = nMin;
		}
		return aCompTime;
	}
} // ComputeTime()


function isMESZ(d)													// Sommer-/ Winterzeit
{
	var df = typeof(d) == "object" ? d : d == "" ? new Date() : new Date(d);
	return (df.getTimezoneOffset() - (new Date("2000/1/1")).getTimezoneOffset() != 0);
} // isMESZ()


function ContractTimeSheetDos(nMenuId, nList, nContractRefId, sOriginalFile, sMode, nPi)
{
	var nPi = (nPi == null) ? 0 : nPi;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben

	switch (sMode)
	{
		case 'edit':												// Do Edit
		case 'save':												// Do Save
			document.data.action='ContractTimeSheet.php?B='+nMenuId+'&li='+nList+'&key='+nContractRefId+'&mode='+sMode+'';
			document.data.submit();
			break;

		case 'download':											// Do Download
			document.data.action='ContractTimeSheet.php?B='+nMenuId+'&li='+nList+'&key='+nContractRefId+'&mode='+sMode+'';
			document.data.submit();
			break;

		case 'FinalInvoice':
			var width	= 1280;
			var height	= 890;
		 	var left	= (screen.width  - width) / 2;
			var top		= (screen.height - height) / 2;

			window.open('FinalInvoiceAdd.php?B='+nMenuId+'&key='+nContractRefId+'&li='+nList+'', 'FinalInvoiceAdd', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
			break;

		case 'Lock':
		 	var width	= 1300;
			var height	= 850;
		 	var left	= 50; //(screen.width  - width) / 2;
			var top		= 50; //(screen.height - height) / 2;
			var messagebox =	'This will lock the time sheet!\n ' +
								'If you are sure you want to lock this time sheet,\n ' +
								'please click OK and then close the time sheet via the button [close].';

			if (confirm(messagebox) == false)
				return;

			document.data.action='ContractTimeSheet.php?B='+nMenuId+'&li='+nList+'&key='+nContractRefId+'&mode='+sMode+'';
			document.data.submit();
			break;

		case 'print':												// Print
			document.data.action='ContractTimeSheet.php?B='+nMenuId+'&li='+nList+'&key='+nContractRefId+'&mode='+sMode+'';
			document.data.submit();
			break;

		case 'UnLock':
			var messagebox = 'This will Unlock this time sheet!\n ' +
							 'You really want to Unlock this time sheet now ?';

			if (confirm(messagebox) == false)
				return;

			document.data.action='ContractTimeSheet.php?B='+nMenuId+'&li='+nList+'&key='+nContractRefId+'&mode='+sMode+'';
			document.data.submit();
			break;

		case 'upload':												// Do Upload
			return window.open('SimpleUpload.php?B='+nMenuId+'&lst='+sOriginalFile+'&filekat=TIMESHEET&client='+nContractRefId+'&li='+nList+'&t=TimeSheet', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=240');
			break;
	}
} // ContractTimeSheetDos()


function CreateTsEmptyLine(sField, nLine, nCellNr, sBgColor, nWidth, sCssClass)
{
	var sRowName 	= 'Row'+sField;									// Row ID
	var sCelName 	= 'Cel'+sField;									// Cell ID
	var sFieldName 	= sField;										// Field ID

	var Tb = document.getElementById('TimeSheetTab');				// Tabelle lokalisieren
	var TbRow = Tb.insertRow(nLine);								// Row erzeugen
	TbRow.setAttribute('id', sRowName);								// Row ID festlegen

	var TbElement = document.createElement('p');					// Input Feld erzeugen
	TbElement.setAttribute('name', sFieldName);						// Input Feld Name
	TbElement.setAttribute('id', sFieldName);						// Input Feld ID

	sBgColor 	!= '' ? TbElement.style.backgroundColor = sBgColor	: '';	// BG Farbe
	sCssClass	!= '' ? TbElement.className 			= 'jstd'	: '';	// Css Class
	TbElement.setAttribute('colSpan', '10');						// Colspan
	LeerFeld = document.createElement("leer");						// Optionsfeld anlegen
	LeerFeld.innerHTML = '&nbsp;';									// Options Text
	TbElement.appendChild(LeerFeld);								// Element anlegen

	var TbCell1 = TbRow.insertCell(nCellNr);						// Tab Zelle einfuegen
	TbCell1.style.border='0px solid';								// Zellenrahmen
	TbCell1.setAttribute('id', sCelName);							// Zellen ID
	sCssClass	!= '' ? TbCell1.className = sCssClass	: '';		// Css Class
	TbCell1.appendChild(TbElement);									// Element anlegen

	return TbRow;													// Row Objekt zurueck
} // CreateTsEmptyLine()


function CreateTsFromLine(sField, sFieldValue, TbRow, nCellNr, sBgColor, nWidth, sCssClass)
{
	var sRowName 	= 'Row'+sField;									// Row ID
	var sCelName 	= 'Cel'+sField;									// Cell ID
	var sFieldName 	= sField;										// Field ID

	var Tb = document.getElementById('TimeSheetTab');				// Tabelle lokalisieren

	if (TbRow == '')												// Kein Row Objekt vorhanden
	{
		var TbRow = Tb.insertRow(nLfdTsLine);						// Row erzeugen
		TbRow.setAttribute('id', sRowName);							// Row ID festlegen
	}

	var TbElement = document.createElement('p');					// Input Feld erzeugen
	TbElement.setAttribute('name', sFieldName);						// Input Feld Name
	TbElement.setAttribute('id', sFieldName);						// Input Feld ID

	sBgColor 	!= '' ? TbElement.style.backgroundColor = sBgColor : '';	// BG Farbe
	sCssClass	!= '' ? TbElement.className = sCssClass	: '';		// Css Class
	LeerFeld = document.createElement("leer");						// Optionsfeld anlegen
	LeerFeld.innerHTML = sFieldValue;								// Options Text
	TbElement.appendChild(LeerFeld);								// Element anlegen

	var TbCell1 = TbRow.insertCell(nCellNr);						// Tab Zelle einfuegen
	TbCell1.setAttribute('id', sCelName);							// Zellen ID
	TbCell1.className = 'jstd';										// Css Class
	sBgColor != '' ? TbCell1.style.backgroundColor = sBgColor : '';	// BG Farbe
	TbCell1.appendChild(TbElement);									// Element anlegen

	return TbRow;													// Row Objekt zurueck
} // CreateTsFromLine()


function CreateTsInputField(sField, sFieldValue, TbRow, nCellNr, sType, sReadOnly, sBgColor, nWidth, sCssClass, sJs)
{
	var sRowName 	= 'Row'+sField;									// Row ID
	var sCelName 	= 'Cel'+sField;									// Cell ID
	var sFieldName 	= sField;										// Field ID
	var Tb = document.getElementById('TimeSheetTab');				// Tabelle lokalisieren

	if (TbRow == '')												// Kein Row Objekt vorhanden
	{
		var TbRow = Tb.insertRow(nLfdTsLine);						// Row erzeugen
		TbRow.setAttribute('id', sRowName);							// Row ID festlegen
	}

	if (sType == 'textarea')										// Textarea ?
	{
		var TbElement = document.createElement('textarea');			// Textarea erzeugen
		TbElement.cols='30';										// Zeichenanzahl Breite
		TbElement.rows='1';											// Zeilenanzahl
		TbElement.name=sFieldName;									// Textarea Name
	}
	else if (sType == 'dropdown')									// Dropdown
	{
		var TbElement = document.createElement("select");			// Select Box erzeugen
		TbElement.setAttribute('id', sFieldName);					// Select Box ID
		TbElement.setAttribute('name', sFieldName);					// Select Box Name
		TbElement.style.textAlign='center';

		for (i = 1; i < aTsType.length; i++)						// aTsType Array durchlaufen
		{
			DBoxOption = document.createElement("option");			// Optionsfeld anlegen
			DBoxOption.setAttribute("value", i);					// Options Value
			DBoxOption.innerHTML = aTsType[i];						// Options Text
			TbElement.appendChild(DBoxOption);						// Element anlegen
		} // for
	}
	else if (sType == 'text')										// Textfeld
	{
		var TbElement = document.createElement('p');				// Input Feld erzeugen
		TbElement.setAttribute('name', sFieldName);					// Input Feld Name
		TbElement.setAttribute('id', sFieldName);					// Input Feld ID

		sBgColor 	!= '' ? TbElement.style.backgroundColor = sBgColor 		: '';	// BG Farbe
		sCssClass	!= '' ? TbElement.className = sCssClass	: '';	// Css Class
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
		nWidth		!= '' ? TbElement.style.width = nWidth+'px'				: '';	// Input Feld nWidth
		sCssClass	!= '' ? TbElement.className = sCssClass					: '';	// Css Class
		sJs			!= '' ? TbElement.setAttribute('onchange', sJs)			: '';	// Javascript Funktion

		TbElement.style.color = '#000000';							// Textfarbe
	}

	var TbCell1 = TbRow.insertCell(nCellNr);						// Tab Zelle einfuegen
	TbCell1.style.border='0px solid';								// Zellenrahmen
	TbCell1.setAttribute('id', sCelName);							// Zellen ID
	sBgColor != '' ? TbCell1.style.backgroundColor = sBgColor : '';	// BG Farbe
	TbCell1.className = 'jstd';										// Css Class
	TbCell1.appendChild(TbElement);									// Element anlegen

	return TbRow;													// Row Objekt zurueck
} // CreateTsInputField()


function DisableButton(nButtonId, way, info)
{
	document.getElementById(nButtonId).disabled = way;
} // DisableButton()


function OpenWindowShowFile(nMenuId, sPath, sFile)
{
	sOpenFile = sPath+sFile;
	window.open(sOpenFile, 'Name');
} // OpenWindowShowfile()


function PrintTimeSheet(nMenuID, nList, nContractRefId, sOriginalFile)
{
	document.data.action='PrintDiv.php?B='+nMenuID+'&key='+nContractRefId+'&li='+nList+'';
	document.data.submit();
} // PrintTimeSheet()


