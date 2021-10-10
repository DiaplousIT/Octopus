//---------------------------------------------------------------------------
//- Name	:	SelectPmsc4Contract.js										-
//- Descript:	JScripte zu Contracts Pmsc Selection						-
//- created	:	30.11.2012 - B. Fischer										-
//- change	:	14.01.2013 - B. Fischer										-
//-					- SelectedPmsc() geaendert								-
//-						PmscText (textarea) rausgenommen					-
//-				25.11.2013 - B. Fischer										-
//-					- CreateContractInputField() geaendert 					-
//-						dropdown zugefuegt									- 
//-					- SelectedPmsc()			geaendert					-
//-						UseCondition zugefuegt								-
//-				17.12.2013 - B. Fischer										-
//-					- SelectedPmsc()			geaendert					-
//-						Hinweis wenn Flagstate Reg needed und PMSC			-
//-							nicht ueber Regulation verfuegt.				-
//-				10.09.2014 - B. Fischer										-
//-					- SelPmsc()					zugefuegt					-
//-				 6.10.2014 - B. Fischer										-
//-					- SelectedPmsc()			geaendert					-
//-						Dropoff Point editierbar							-
//-				15.10.2014 - B. Fischer										-
//-					- JS:SelView() zugefuegt								-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ContractPmscClose();
CreateContractInputField();
DeleteContractedInputRow();
GetDateTimeDiff();
Go2MyRemark();
SelectedPmsc();
SelPmsc();
*/


function ContractPmscClose()
{
	window.close();
} // ContractPmscClose()


function CreateContractInputField(sField, sFieldValue, nId, TbRow, nCellNr, sType, sReadOnly, sBgColor, aUseContr)
{
	var sRowName 	= 'Row'+sField+'['+nId+']';						// Row ID
	var sCelName 	= 'Cel'+sField+'['+nId+']';						// Cell ID
	var sFieldName 	= sField+'['+nId+']';							// Field ID

	var Tb = window.opener.document.getElementById('PmscTable');	// Tabelle lokalisieren

	if (TbRow == '')												// Kein Row Objekt vorhanden
	{
		var TbRow = Tb.insertRow(1);								// Row erzeugen
		TbRow.setAttribute('id', sRowName);							// Row ID festlegen
	}

	if (sType == 'textarea')										// Textarea ?
	{
		var TbElement = window.opener.document.createElement('textarea');	// Textarea erzeugen
		TbElement.cols='30';												// Zeichenanzahl Breite
		TbElement.rows='1';													// Zeilenanzahl
		TbElement.name=sFieldName;											// Textarea Name
	}
	else if (sType == 'dropdown')									// Dropdown
	{
		var TbElement = window.opener.document.createElement("select");		// Select Box erzeugen
		TbElement.setAttribute('id', sFieldName);					// Select Box ID
		TbElement.setAttribute('name', sFieldName);					// Select Box Name
		TbElement.style.width = '95px';								// Feldbreite

		for (i = 1; i < aUseContract.length; i++)					// aUseContract Array durchlaufen
		{
			if (aUseContr[i] == 'X')
				continue;

			DBoxOption = window.opener.document.createElement("option");			// Optionsfeld anlegen
			DBoxOption.setAttribute("value", i);					// Options Value
			DBoxOption.innerHTML = aUseContr[i];					// Options Text
			TbElement.appendChild(DBoxOption);						// Element anlegen
		} // for
	}
	else															// Text / hidden ?
	{
		var TbElement = window.opener.document.createElement('input');		// Input Feld erzeugen
		TbElement.setAttribute('name', sFieldName);							// Input Feld Name
		TbElement.setAttribute('id', sFieldName);							// Input Feld ID

		sType 		!= '' ? TbElement.setAttribute('type', sType) 			: '';	// Type festlegen
		sFieldValue != '' ? TbElement.setAttribute('value', sFieldValue) 	: '';	// Value eintragen
		sReadOnly 	!= '' ? TbElement.setAttribute('readonly', sReadOnly) 	: '';	// Readonly
		sBgColor 	!= '' ? TbElement.style.backgroundColor = sBgColor 		: '';	// BG Farbe

		TbElement.style.color = '#000000';											// Textfarbe
	}

	var TbCell1 = TbRow.insertCell(nCellNr);						// Tab Zelle einfuegen
	TbCell1.style.border='0px solid';								// Zellenrahmen
	TbCell1.setAttribute('id', sCelName);							// Zellen ID
	TbCell1.appendChild(TbElement);									// Element anlegen

	return TbRow;													// Row Objekt zurueck
} // CreateContractInputField()


function DeleteContractedInputRow(nId)
{
	var sRowName 	= 'RowPmscName['+nId+']';
	var TbRow = window.opener.document.getElementById(sRowName);
	TbRow.parentNode.removeChild(TbRow);
} // DeleteContractedInputRow()



function GetDateTimeDiff(sInitialdate, sInitialtime, sFinaldate, sFinaltime)
{
	sInitialdate = sInitialdate.split('.');					// Datum zerlegen
	sInitialdate[0] = parseInt(sInitialdate[0], 10);		// Tag erzeugen
	sInitialdate[1] = parseInt(sInitialdate[1], 10) - 1;	// Monat korrigieren + erzeugen

	if (sInitialtime.indexOf('.', 0) > -1)					// Zeit mit . getrennt
	{
		sInitialtime = sInitialtime.split('.');				// Zeit zerlegen
		sInitialtime[0] = parseInt(sInitialtime[0], 10);	// Stunde erzeugen
		sInitialtime[1] = parseInt(sInitialtime[1], 10);	// Minute erzeugen
	}
	else													// Zeit mit : getrennt
	{
		sInitialtime = sInitialtime.split(':');				// Zeit zerlegen
		sInitialtime[0] = parseInt(sInitialtime[0], 10);	// Stunde erzeugen
		sInitialtime[1] = parseInt(sInitialtime[1], 10);	// Minute erzeugen
	}

	sFinaldate = sFinaldate.split('.');						// Datum zerlegen
	sFinaldate[0] = parseInt(sFinaldate[0], 10);			// Tag erzeugen
	sFinaldate[1] = parseInt(sFinaldate[1], 10) - 1;		// Monat korrigieren + erzeugen

	if (sFinaltime.indexOf('.', 0) > -1)					// Zeit mit . getrennt
	{
		sFinaltime = sFinaltime.split('.');					// Zeit zerlegen
		sFinaltime[0] = parseInt(sFinaltime[0], 10);		// Stunde erzeugen
		sFinaltime[1] = parseInt(sFinaltime[1], 10);		// Minute erzeugen
	}
	else													// Zeit mit . getrennt
	{
		sFinaltime = sFinaltime.split(':');					// Zeit zerlegen
		sFinaltime[0] = parseInt(sFinaltime[0], 10);		// Stunde erzeugen
		sFinaltime[1] = parseInt(sFinaltime[1], 10);		// Minute erzeugen
	}

	InitialDate  = new Date(sInitialdate[2], sInitialdate[1], sInitialdate[0], sInitialtime[0], sInitialtime[1]);		// Neues Datumsobjekt
	FinalDate	 = new Date(sFinaldate[2], sFinaldate[1], sFinaldate[0], sFinaltime[0], sFinaltime[1]);					// Neues Datumsobjekt

	if (InitialDate > FinalDate)
	{
		alert('Initial Date should be before Final!!');
		return false;
	}

	Datediff = (FinalDate - InitialDate);
	Datediff = Math.abs(Datediff);
	
	return Datediff;
} // GetDateTimeDiff()


function Go2MyRemark(nMenuID, nId)
{
	window.open('PmscRemarks.php?B='+nMenuID+'&C='+nId+'&E=0', '_blank', 'dependent=no, resizable=yes, scrollbar=yes, left=80, width=710, height=250');
} // Go2MyRemark()


function SelectedPmsc(Dieses, aUseContr, bFlagstateRegNeeded, sFlagstateUntil, nPmscHasFlagReg)
{
	if ((bFlagstateRegNeeded == true) && (nPmscHasFlagReg == 0))
	{
		var messagebox = 'Flagstate regulations apply. This PMSC does not comply.\n ' +
		 				 'Do you want to select this PMSC at your risk?';

		if (confirm(messagebox) == false)
		{
			document.getElementById(Dieses.id).checked = false;
			return;
		}
	}

	sTemp = Dieses.id.split(':');
	var nDbId = sTemp[0];								// PMSC ID
	var nPmscId = sTemp[1];								// fk_pmsc
	var nDropOffId = sTemp[2];							// DropOff ID
	var nDropOffPort = sTemp[3];						// DropOff Port
	var sPmscName = sTemp[4];							// PMSC Name

	if ((Dieses.type == 'checkbox') && (Dieses.checked == true))
	{
		TbRow = CreateContractInputField('PmscName', sPmscName,   nDropOffId, '', 	 		0, 		'text', 	'readonly', '#dcdcdc');
		CreateContractInputField('BoardingPoint', 	Dieses.name,  nDropOffId, TbRow, 		1, 		'text', 	'readonly', '#dcdcdc');
		CreateContractInputField('BoardingEta', 	'', 		  nDropOffId, TbRow, 		2, 		'text', 	'', 		'');
		CreateContractInputField('BoardingTime', 	'', 		  nDropOffId, TbRow, 		3, 		'text', 	'', 		'');
		CreateContractInputField('DropOffPoint', 	nDropOffPort, nDropOffId, TbRow, 		4, 		'text', 	'', 		'');
		CreateContractInputField('DropOffEta', 		'',			  nDropOffId, TbRow, 		5, 		'text', 	'', 		'');
		CreateContractInputField('DropOffTime', 	'12:00', 	  nDropOffId, TbRow, 		6, 		'text', 	'', 		'');
		CreateContractInputField('UseCondition', 	'0', 	  	  nDropOffId, TbRow, 		7, 		'dropdown', '', 		'', aUseContr);
		CreateContractInputField('PmscId', 			nPmscId, 	  nDropOffId, TbRow, 		8, 		'hidden', 	'', 		'');
		CreateContractInputField('PmscDbId', 		nDbId, 		  nDropOffId, TbRow, 		9, 		'hidden', 	'', 		'');
	}
	else if ((Dieses.type == 'checkbox') && (Dieses.checked == false))
	{
		DeleteContractedInputRow(nDropOffId);
	}
} // SelectedPmsc()


function SelPmsc(Dieses, nMenuId, nRegion, nFlagId)
{
	document.data.action='SelectPmsc4Contract.php?B='+nMenuId+'&key='+nRegion+'&f='+nFlagId+'&p='+Dieses.value+'';
	document.data.submit();
} // SelPmsc()


function SelView(nMenuId, sOriginalFile, nRegion, nReederId, nFlagId, nPmscId, nViewBox)
{
	document.data.action=sOriginalFile+'?B='+nMenuId+'&key='+nRegion+'&f='+nFlagId+'&vb='+nViewBox+'&p='+nPmscId+''; 
	document.data.submit();
} // SelView()


function xSelectedPmsc(Dieses)
{
		var Tb = window.opener.document.getElementById('TdDropOffTime');
		Tb.appendChild(window.opener.document.createElement('TR'));
		var cel = window.opener.document.createElement('TD');
		cel.setAttribute('id', 'CelDropOffTime['+nDropOffId+']');
		cel.style.border='0px solid';
		var DropOffTimeInput = window.opener.document.createElement('input');
		DropOffTimeInput.setAttribute('type', 'text');
		DropOffTimeInput.setAttribute('name', 'DropOffTime['+nDropOffId+']');
		DropOffTimeInput.setAttribute('id', 'DropOffTime['+nDropOffId+']');
		DropOffTimeInput.style.color = '#000000';
		cel.appendChild(DropOffTimeInput);
		Tb.appendChild(cel);
} // xSelectedPmsc()

