


function AddRow(Dieses, sTabName)
{
	if (sTabName == 'Vaccination')
	{
		nVacIdx++;
		nVacLine++;

		TbRow = CreatePcaspInputField(sTabName, 'Vaccination['+nVacIdx+']',		'', '', 	0, 'input', '', '',  180, 1, 180, 'jstab text_norm', '');
		CreatePcaspInputField(sTabName, 'VacValidFrom['+nVacIdx+']',			'', TbRow,	1, 'input', '', '',   70, 1,  70, 'jstab text_norm', 'CheckDatum(this.value, this);');
		CreatePcaspInputField(sTabName, 'VacUntil['+nVacIdx+']',				'', TbRow,	2, 'input', '', '',   70, 1,  70, 'jstab text_norm', 'CheckDatum(this.value, this);');
		CreatePcaspInputField(sTabName, 'Leer['+nVacIdx+']',					'', TbRow,	3, 'text',  '', '',   10, 4,  70, 'jstab text_norm', '');
	}
	else if (sTabName == 'Visa')
	{
		nVisaIdx++;
		nVisaLine++;

		TbRow = CreatePcaspInputField(sTabName, 'Visa['+nVisaIdx+']',	'',	 '', 	0, 'input', '', '',  180, 1, 180, 'jstab text_norm', '');
		CreatePcaspInputField(sTabName, 'VisaValidFrom['+nVisaIdx+']',	'', TbRow,	1, 'input', '', '',   70, 1,  70, 'jstab text_norm', 'CheckDatum(this.value, this);');
		CreatePcaspInputField(sTabName, 'VisaUntil['+nVisaIdx+']',		'', TbRow,	2, 'input', '', '',   70, 1,  70, 'jstab text_norm', 'CheckDatum(this.value, this);');
		CreatePcaspInputField(sTabName, 'Leer['+nVisaIdx+']',			'', TbRow,	3, 'text',  '', '',   10, 4,  70, 'jstab text_norm', '');
	}
	else if (sTabName == 'Visa2')
	{
		nVisa2Idx++;
		nVisa2Line++;

		TbRow = CreatePcaspInputField(sTabName, 'Visa2['+nVisa2Idx+']',	 '', '', 	0, 'input', '', '',  180, 1, 180, 'jstab text_norm', '');
		CreatePcaspInputField(sTabName, 'Visa2ValidFrom['+nVisa2Idx+']', '', TbRow,	1, 'input', '', '',   70, 1,  70, 'jstab text_norm', 'CheckDatum(this.value, this);');
		CreatePcaspInputField(sTabName, 'Visa2Until['+nVisa2Idx+']',	 '', TbRow,	2, 'input', '', '',   70, 1,  70, 'jstab text_norm', 'CheckDatum(this.value, this);');
		CreatePcaspInputField(sTabName, 'Leer['+nVisa2Idx+']',			 '', TbRow,	3, 'text',  '', '',   10, 4,  70, 'jstab text_norm', '');
	}
	else if (sTabName == 'Qualification')
	{
		nQualiIdx++;
		nQualiLine++;

		TbRow = CreatePcaspInputField(sTabName, 'Qualification['+nQualiIdx+']',	'', '', 	0, 'input', '', '',  180, 1, 180, 'jstab text_norm', '');
		CreatePcaspInputField(sTabName, 'QualiValidFrom['+nQualiIdx+']',		'', TbRow,	1, 'input', '', '',   70, 1,  70, 'jstab text_norm', 'CheckDatum(this.value, this);');
		CreatePcaspInputField(sTabName, 'QualiUntil['+nQualiIdx+']',			'', TbRow,	2, 'input', '', '',   70, 1,  70, 'jstab text_norm', 'CheckDatum(this.value, this);');
		CreatePcaspInputField(sTabName, 'Leer['+nQualiIdx+']',					'', TbRow,	3, 'text',  '', '',   10, 4,  70, 'jstab text_norm', '');
	}
	else if (sTabName == 'Lang')
	{
		nLangIdx++;
		nLanguageZeilen++;

		TbRow = CreatePcaspInputField(sTabName, 'Lang['+nLangIdx+']',	'', 		'', 	0, 'input', '', '',  180, 1, 180, 'jstab text_norm', '');
		CreatePcaspInputField(sTabName, 'LangQuali['+nLangIdx+']',		'Fluent', 	TbRow,	1, 'radio', '', '',   80, 1,  80, 'jstab text_norm', '');
		CreatePcaspInputField(sTabName, 'LangQuali['+nLangIdx+']',		'Moderate', TbRow,	2, 'radio', '', '',   80, 1,  80, 'jstab text_norm', '');
		CreatePcaspInputField(sTabName, 'LangQuali['+nLangIdx+']',		'Basic', 	TbRow,	3, 'radio', '', '',   80, 1,  80, 'jstab text_norm', '');
		CreatePcaspInputField(sTabName, 'Leer['+nLangIdx+']',			'', TbRow,	4, 'text',  '', '',   10, 4,  70, 'jstab text_norm', '');
	}
} // AddRow()


function CreatePcaspInputField(sTabName, sField, sFieldValue, TbRow, nCellNr, sType, sReadOnly, sBgColor, nWidth, sColspan, nTdWidth, sCssClass, sJs)
{
	var sRowName 	= 'Row'+sField;									// Row ID
	var sCelName 	= 'Cel'+sField;									// Cell ID
	var sFieldName 	= sField;										// Field ID

	var Tb = document.getElementById(sTabName);						// Tabelle lokalisieren

	if (TbRow == '')												// Kein Row Objekt vorhanden
	{
		if (sTabName == 'Vaccination')								// Vaccination ?
		{
			var nZeile = nVacLine;
		}
		else if (sTabName == 'Visa')								// Visa ?
		{
			var nZeile = nVisaLine;
		}
		else if (sTabName == 'Visa2')								// Visa ?
		{
			var nZeile = nVisa2Line;
		}
		else if (sTabName == 'Qualification')						// Qualification ?
		{
			var nZeile = nQualiLine;
		}
		else if (sTabName == 'Lang')								// Qualification ?
		{
			var nZeile = nLanguageZeilen;
		}

		var TbRow = Tb.insertRow(nZeile);							// Row erzeugen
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
	else if (sType == 'radio')										// Radiobutton
	{
		var TbElement = document.createElement('input');			// Input Feld erzeugen
		TbElement.setAttribute('name', sFieldName);					// Input Feld Name
		TbElement.setAttribute('id', sFieldName);					// Input Feld ID
		TbElement.style.textAlign='center';

		sType 		!= '' ? TbElement.setAttribute('type', sType) 			: '';	// Type festlegen
		sFieldValue != '' ? TbElement.setAttribute('value', sFieldValue) 	: '';	// Value eintragen
		sReadOnly 	!= '' ? TbElement.setAttribute('readonly', sReadOnly) 	: '';	// Readonly
		sBgColor 	!= '' ? TbElement.style.backgroundColor = sBgColor 		: '';	// BG Farbe
		nWidth		!= '' ? TbElement.style.width = nWidth+'px'				: '';	// Input Feld nWidth
		sCssClass	!= '' ? TbElement.className = sCssClass					: '';	// Css Class
		sJs			!= '' ? TbElement.setAttribute('onchange', sJs)			: '';	// Javascript Funktion

		TbElement.style.color = '#000000';							// Textfarbe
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
	sColspan != '' ? TbCell1.colSpan = sColspan : '';				// Colspan
	nTdWidth != '' ? TbCell1.style.width = nTdWidth+'px' : '';		// TD Width
	TbCell1.className = 'jstd';										// Css Class
	TbCell1.appendChild(TbElement);									// Element anlegen

	return TbRow;													// Row Objekt zurueck
} // CreatePcaspInputField()


function CreatePcaspMissionFolder(sTabName, sField, sFieldValue, TbRow, nCellNr, sType, sReadOnly, sBgColor, nWidth, sColspan, sHidden, sCssClass, sJs)
{
	var sRowName 	= 'Row'+sField;									// Row ID
	var sCelName 	= 'Cel'+sField;									// Cell ID
	var sFieldName 	= sField;										// Field ID
	var Tb = window.opener.document.getElementById(sTabName);		// Tabelle lokalisieren

	if (TbRow == '')												// Kein Row Objekt vorhanden
	{
		if (sTabName == 'MfPcasp')									// Mission Folder
		{
			var nZeile = nMfLine;
		}

		var TbRow = Tb.insertRow(nZeile);							// Row erzeugen
		TbRow.setAttribute('id', sRowName);							// Row ID festlegen
	}

	if (sType == 'textarea')										// Textarea ?
	{
		var TbElement = window.opener.document.createElement('textarea');			// Textarea erzeugen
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
} // CreatePcaspMissionFolder()


function MissionSelect(Dieses, nId, nContractId, nArrAnz, aPcaspStamm)
{
	if ((Dieses.type == 'checkbox') && (Dieses.checked == true))
	{
		nArrAnz = parseInt(nArrAnz);
		nId = parseInt(nId);
		nMfIdx++;
		nMfLine++;
		sTabName = 'MfPcasp';

		for (i = 1; i <= nArrAnz; i++)								// aPcaspStamm Array durchlaufen
		{
			if (aPcaspStamm[i]['ID'] == nId)
				nIdx = i;
		} // for

		sFamilyName = aPcaspStamm[nIdx]['FamilyName'];
		sPcaspId 	= aPcaspStamm[nIdx]['ID'];

		TbRow = CreatePcaspMissionFolder(sTabName, 'MfPcaspName['+nMfIdx+']',	sFamilyName,	'', 	0, 'input',		true, '',  '300', 2, '',	'jstab text_norm',	'');
		CreatePcaspMissionFolder(sTabName, 'MfPcaspId['+nMfIdx+']',				sPcaspId,		TbRow, 	1, 'input',		true, '',   '10', 1, true,	'jstab text_norm',	'');
		CreatePcaspMissionFolder(sTabName, 'Rank['+nMfIdx+']',					2,				TbRow,	2, 'hidden',	'',   '',     '', 1, true,	'jstab text_norm',	'');
	}
	else if ((Dieses.type == 'checkbox') && (Dieses.checked == false))
	{
		DeleteMissionSelectRow('MfPcaspName['+nMfIdx+']', nArrAnz, aPcaspStamm);
	}
} // MissionSelect()


function DeleteMissionSelectRow(nId, nArrAnz, aPcaspStamm)
{
	for (i = 1; i <= nArrAnz; i++)									// aPcaspStamm Array durchlaufen
	{
		if (aPcaspStamm[i]['ID'] == nId)
			nIdx = i;
	} // for

	var TbRow = window.opener.document.getElementById('MfPcaspName['+nMfIdx+']');
	TbRow.parentNode.removeChild(TbRow);
	nMfIdx--;
	nMfLine--;
} // DeleteMissionSelectRow()


function FlagReqView(nMenuID, sOriginalFile, sMode, nPmscId, nPcaspId, nFlagTypId, nBack2Report, nViewFlagBox)
{
	var sMyMode = '';

	if (sMode == 'edit')
		sMyMode = '&mode=save&chm=edit';

	document.data.action=sOriginalFile+'?B='+nMenuID+sMyMode+'&key='+nPcaspId+'&p='+nPmscId+'&vft='+nFlagTypId+'&vfb='+nViewFlagBox+'&CRep='+nBack2Report+''; 
	document.data.submit();
} // FlagReqView()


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


function SetFlagstateAktiv(Dieses, nMenuID, nPmscId, nPcaspId, nFlagTypId, sOriginalFile, nBack2Report, nStammPmscId)
{
	Dieses.checked == true ? bFS_AktivOn = 1 : bFS_AktivOn = 0;

	document.data.action='MyPcasp.php?B='+nMenuID+'&mode=swsave&key='+nPcaspId+'&p='+nPmscId+'&CRep='+nBack2Report+'&Typ='+nFlagTypId+'&FS='+bFS_AktivOn+'&stid='+nStammPmscId+''; 
	document.data.submit();
} // SetFlagstateAktiv()


function SetFlagstateApproved(Dieses, nMenuID, nPmscId, nPcaspId, nFlagTypId, sOriginalFile, nBack2Report, nStammPmscId)
{
	Dieses.checked == true ? bFS_ApprovedOn = 1 : bFS_ApprovedOn = 0;

	document.data.action='MyPcasp.php?B='+nMenuID+'&mode=swapp&key='+nPcaspId+'&p='+nPmscId+'&CRep='+nBack2Report+'&Typ='+nFlagTypId+'&FS='+bFS_ApprovedOn+'&stid='+nStammPmscId+''; 
	document.data.submit();
} // SetFlagstateApproved()


