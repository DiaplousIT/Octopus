
//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ajax_call_back();
CreateWeaponMissionFolder();
DeleteMissionSelectWeaponRow();
MissionSelectWeapon();
OpenWindowShowFile();
PmscSelect();
WeaponCheckDatum();
WeaponPerform();
WeaponOpenUpload();
*/


function ajax_call_back(name, value)								// Ajax Callback Funktion 
{
	//alert('ajax_call_back - name=('+name+'), value=('+value+')');
	//alert('ajax_call_back - name=('+name+'), value=('+value.value+')');

	switch (name) 
	{
		case 'WeaponSN':											// Pruefen, ob Serial No bereits vorhanden
			var ajax = new sack();
			var url = 'ajax-get-data.php?src=WeaponSN&SN='+value.value+'';	// URL
			ajax.requestFile = url;									// Url aufrufen
			ajax.onCompletion = function()							// Antwort von Ajax abholen 
			{
				var content = ajax.response;						// Daten einlesen

				if (content == 1)									// SN bereits vorhanden
				{
					if (document.getElementById('SerialNo').value != document.getElementById('Old_SN').value)
					{
						document.getElementById('SerialNo').value = document.getElementById('Old_SN').value;
						alert('Serial number already exists!'); 		// Message
					}
				}
			};
			ajax.runAJAX();
			break;

		default: 													// unknown
			break;
	} // switch()
} // ajax_call_back()


function CreateWeaponMissionFolder(sTabName, sField, sFieldValue, TbRow, nCellNr, sType, sReadOnly, sBgColor, nWidth, sColspan, sHidden, sCssClass, sJs)
{
	var sRowName 	= 'Row'+sField;									// Row ID
	var sCelName 	= 'Cel'+sField;									// Cell ID
	var sFieldName 	= sField;										// Field ID

	var Tb = window.opener.document.getElementById(sTabName);		// Tabelle lokalisieren

	if (TbRow == '')												// Kein Row Objekt vorhanden
	{
		if (sTabName == 'MfWeapon')									// Mission Folder
		{
			var nZeile = nMfWeaponLine;
		}

		var TbRow = Tb.insertRow(nZeile);							// Row erzeugen
		TbRow.setAttribute('id', sRowName);							// Row ID festlegen
	}

	if (sType == 'textarea')										// Textarea ?
	{
		var TbElement = window.opener.document.createElement('textarea');		// Textarea erzeugen
		TbElement.cols='30';										// Zeichenanzahl Breite
		TbElement.rows='1';											// Zeilenanzahl
		TbElement.name=sFieldName;									// Textarea Name
	}
	else if (sType == 'dropdown')									// Dropdown
	{
		var TbElement = window.opener.document.createElement("select");			// Select Box erzeugen
		TbElement.setAttribute('id', sFieldName);					// Select Box ID
		TbElement.setAttribute('name', sFieldName);					// Select Box Name
		TbElement.style.textAlign='center';

		for (i = 1; i < aTsType.length; i++)						// aTsType Array durchlaufen
		{
			DBoxOption = window.opener.document.createElement("option");			// Optionsfeld anlegen
			DBoxOption.setAttribute("value", i);					// Options Value
			DBoxOption.innerHTML = aTsType[i];						// Options Text
			TbElement.appendChild(DBoxOption);						// Element anlegen
		} // for
	}
	else if (sType == 'text')										// Textfeld
	{
		var TbElement = window.opener.document.createElement('p');				// Input Feld erzeugen
		TbElement.setAttribute('name', sFieldName);					// Input Feld Name
		TbElement.setAttribute('id', sFieldName);					// Input Feld ID

		sBgColor 	!= '' ? TbElement.style.backgroundColor = sBgColor 		: '';	// BG Farbe
		sCssClass	!= '' ? TbElement.className = sCssClass	: '';	// Css Class
		LeerFeld = window.opener.document.createElement("leer");					// Optionsfeld anlegen
		LeerFeld.innerHTML = sFieldValue;							// Options Text
		TbElement.appendChild(LeerFeld);							// Element anlegen
	}
	else if (sType == 'button')										// input button
	{
		var TbElement = window.opener.document.createElement('input');			// Input Feld erzeugen
		TbElement.setAttribute('name', sFieldName);					// Input Feld Name
		TbElement.setAttribute('id', sFieldName);					// Input Feld ID

		sType 		!= '' ? TbElement.setAttribute('type', sType) 			: '';	// Type festlegen
		sFieldValue != '' ? TbElement.setAttribute('value', sFieldValue) 	: '';	// Value eintragen
		sReadOnly 	!= '' ? TbElement.setAttribute('readonly', sReadOnly) 	: '';	// Readonly
		sBgColor 	!= '' ? TbElement.style.backgroundColor = sBgColor 		: '';	// BG Farbe
		nWidth		!= '' ? TbElement.style.width = nWidth+'px'				: '';	// Input Feld nWidth
		sCssClass	!= '' ? TbElement.className = sCssClass					: '';	// Css Class
		sJs			!= '' ? TbElement.setAttribute('onClick', sJs)			: '';	// Javascript Funktion

		TbElement.style.color = '#000000';							// Textfarbe
	}
	else															// Text / hidden ?
	{
		var TbElement = window.opener.document.createElement('input');			// Input Feld erzeugen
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
	sHidden	 != '' ? TbCell1.style.visibility = 'hidden' : '';		// Verdeckt
	sColspan != '' ? TbCell1.colSpan = sColspan : '';				// Colspan
	TbCell1.className = 'jstab';									// Css Class
	TbCell1.appendChild(TbElement);									// Element anlegen

	return TbRow;													// Row Objekt zurueck
} // CreateWeaponMissionFolder()



function DeleteMissionSelectWeaponRow(nId, nArrAnz, aPcaspStamm)
{
	for (i = 1; i <= nArrAnz; i++)									// aPcaspStamm Array durchlaufen
	{
		if (aPcaspStamm[i]['ID'] == nId)
			nIdx = i;
	} // for

	var TbRow = window.opener.document.getElementById('MfWeaponType['+nMfWeaponIdx+']');
	TbRow.parentNode.removeChild(TbRow);
	nMfWeaponIdx--;
	nMfWeaponLine--;
} // DeleteMissionSelectWeaponRow()


function MissionSelectWeapon(Dieses, nId, nContractId, nArrAnz, aWeaponStamm)
{
	if ((Dieses.type == 'checkbox') && (Dieses.checked == true))
	{
		nArrAnz = parseInt(nArrAnz);
		nId = parseInt(nId);
		nMfWeaponIdx++;
		nMfWeaponLine++;
		sTabName = 'MfWeapon';

		for (i = 1; i <= nArrAnz; i++)								// aWeaponStamm Array durchlaufen
		{
			if (aWeaponStamm[i]['ID'] == nId)
				nIdx = i;
		} // for

		sWeaponType = aWeaponStamm[nIdx]['WeaponType'];
		sSerialNo 	= aWeaponStamm[nIdx]['SerialNo'];
		sWeaponId 	= aWeaponStamm[nIdx]['ID'];
		sCalibre 	= aWeaponStamm[nIdx]['Calibre'];

		TbRow = CreateWeaponMissionFolder(sTabName, 'MfWeaponType['+nMfWeaponIdx+']',	sWeaponType,	'', 	0, 'input',		true, '',  '300', 2, '',	'jstab text_norm',	'');
		CreateWeaponMissionFolder(sTabName, 'MfSerialNo['+nMfWeaponIdx+']',				sSerialNo,		TbRow,	1, 'input',		true, '',     '', 1, true,	'jstab text_norm',	'');
		CreateWeaponMissionFolder(sTabName, 'MfWeaponCalibre['+nMfWeaponIdx+']',				sCalibre,		TbRow,	2, 'input',		true, '',     '', 1, true,	'jstab text_norm',	'');
		CreateWeaponMissionFolder(sTabName, 'MfWeaponID['+nMfWeaponIdx+']',				sWeaponId,		TbRow, 	3, 'input',		true, '',     '', 1, true,	'jstab text_norm',	'');
	}
	else if ((Dieses.type == 'checkbox') && (Dieses.checked == false))
	{
		DeleteMissionSelectWeaponRow('MfWeaponType['+nMfWeaponIdx+']', nArrAnz, aWeaponStamm);
	}
} // MissionSelectWeapon()


function OpenWindowShowFile(nMenuId, sPath, sFile, bPic, nPmscId)
{
	if (bPic == true)
	{
		var width	= 500;
		var height	= 350;
 		var left	= (screen.width  - width) / 2;
		var top		= (screen.height - height) / 2;

		window.open('ShowPic.php?B='+nMenuId+'&t=PCASP&fn='+sFile+'&c='+nPmscId+'', 'ShowPic', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no,dependent=no,');
	}
	else
	{
		sOpenFile = sPath+sFile;
		window.open(sOpenFile, 'Name');
	}
} // OpenWindowShowfile()


function PmscSelect(nMenuId, sOriginalFile) 
{
	document.data.action=sOriginalFile+'?B='+nMenuId+''; 
	document.data.submit();
} // PmscSelect()


function WeaponCheckDatum(nDate, Dieses, nWithFuture, nWithPast)
{
	if (nDate.length < 9)											// Falsches Format
	{
		alert('Wrong form of Date. Please use DD.MM.YYYY');			// Hinweis ausgeben
		if (Dieses != '')
			document.getElementById(Dieses.id).value = "";			// Feld loeschen
		return false;												// + zurueck
	}

	if (nDate.indexOf(':', 0) > -1)									// Datum mit : getrennt
	{
		nDate = nDate.replace(/:/g, '.');							// Alle : gegen . austauschen
		document.getElementById(Dieses.id).value = nDate;
	}

	Datum = nDate.split('.');										// Datum zerlegen
	Datum[0] = parseInt(Datum[0], 10);								// Tag erzeugen
	Datum[1] = parseInt(Datum[1], 10) - 1;							// Monat korrigieren + erzeugen

	NewDate = new Date(Datum[2], Datum[1], Datum[0]);				// Neues Datumsobjekt

	if (NewDate.getDate() == Datum[0] && NewDate.getMonth() == Datum[1] && NewDate.getFullYear() == Datum[2])
	{
		if (nWithFuture == 1)										// Auf Zukunft pruefen
		{
			Jetzt = new Date();										// Aktuelles Daten 
			if (NewDate > Jetzt)									// Datum > akt. Datum
			{
				alert('Date in the future.');						// Zukunft
				document.getElementById(Dieses.id).value = "";		// Feld loeschen
			}
		}

		if (nWithPast == 1)											// Auf Vergangenheit pruefen
		{
			Jetzt = new Date();										// Aktuelles Daten 
			if (NewDate < Jetzt)									// Datum < akt. Datum
			{
				alert('Date cannot be in the past.');				// Vergangenheit
				document.getElementById(Dieses.id).value = "";		// Feld loeschen
			}
		}
	}
	else															// Ungueltiges Datum
	{
		alert('Wrong Date');										// Hinweis ausgeben
		if (Dieses != '')
			document.getElementById(Dieses.id).value = "";			// Feld loeschen
		return false;												// zurueck Fehler
	}
	return true;													// zurueck Ok
} // WeaponCheckDatum()


function WeaponPerform(sOriginalFile, mode, nMenuId, nDsId, nFlag, nBack)
{
	switch (mode)
	{
		case 'Back':
			if (nDsId > 0)
				self.location=sOriginalFile+'?B='+nMenuId+'&p='+nFlag+'';
			else
				self.location='Menu.php';
			break;

		case 'cancel':
			document.data.action=sOriginalFile+'?B='+nMenuId+'&key='+nDsId+'&p='+nFlag+'&CRep='+nBack+'';
			document.data.submit();
			break;

		case 'Close':
			window.close();								// Fenster schliessen
			break;

		case 'delete':
			document.data.action=sOriginalFile+'?B='+nMenuId+'&key='+nDsId+'&mode=rem&wy='+nFlag+'&CRep='+nBack+'';
			document.data.submit();
			break;

		case 'edit':
			document.data.action=sOriginalFile+'?B='+nMenuId+'&key='+nDsId+'&p='+nFlag+'&CRep='+nBack+'&mode=edit';
			document.data.submit();
			break;

		case 'new':
			document.data.action=sOriginalFile+'?B='+nMenuId+'&key=0&p='+nFlag+'&CRep='+nBack+'&mode=new';
			document.data.submit();
			break;

		case 'save':
			document.data.action=sOriginalFile+'?B='+nMenuId+'&key='+nDsId+'&mode='+mode+'&p='+nFlag+'&CRep='+nBack+'';
			document.data.submit();
			break;

		case 'Details':
			document.data.action=sOriginalFile+'?B='+nMenuId+'&key='+nDsId+'&p='+nFlag+'&CRep='+nBack+'';
			document.data.submit();
			break;
	} // switch
} // WeaponPerform()


function WeaponOpenUpload(nMenuId, sFileKat, nKey, sOriginalfile, nPmscId, nQualiTypId) 
{
	return window.open('SimpleUpload.php?B='+nMenuId+'&lst='+sOriginalfile+'&filekat='+sFileKat+'&key='+nKey+'&client='+nPmscId+'&p='+nPmscId+'&t=WEAPON', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=240');
} // WeaponOpenUpload()

