
/*
CalcGrandTotal();
CalcOther();
CalcSecTeam();
CalcSecTeamDays();
xCalcSecTeamDays();
CheckFinalAddText();
CheckInvoice();
CheckOtherCostText();
CheckNumeric();
CheckNumeric6();
CheckUp2Days();
CheckTax();
CheckTaxFree();
CheckTerm();
ComputeFinalAdd();
ComputeTax();
DisableField();
FinalInvoiceAddEdit();
FinalInvoiceAddLock();
FinalInvoiceAddPrint();
FinalInvoiceAddSave();
FinalInvoiceAddUnload();
GetInvPartSum();
MyCheckDatum();
MyCheckZeit();
OtherFeesInfo();
SetAmount();
SumFixCost();
TeamDayInfo();
ViewTerms();
*/




function CalcGrandTotal()
{
	nSecTeamTotal	= GetDocumentValueById('SecTeamTotal', 1);		// Team Total einlesen
	nMobiliTotal	= GetDocumentValueById('MobiliTotal', 1);		// Mobili Total einlesen
	nDemobiliTotal	= GetDocumentValueById('DemobiliTotal', 1);		// Demobili Total einlesen
	nSumOther		= GetInvPartSum('Other');						// Other Total einlesen

	if (nSumOther == 0)												// Other Total = 0?
		nSumOther = GetDocumentValueById('OtherSum', 1);			// Alle Other Felder addieren

	nFinalAddSum1	= GetDocumentValueById('FinalAddSum1', 1);		// Final Add Total einlesen

	nGrandTotal = nSecTeamTotal + nMobiliTotal + nDemobiliTotal + nSumOther + nFinalAddSum1;	// Grand Total berechnen
	nGrandTotal = nGrandTotal.toFixed(2);							// Grand Total formatieren
	nGrandTotal = number_format(nGrandTotal, 2, ',', '.');			// Dezimal mit 2 Nachkomma
	document.getElementById('GrandTotal').value = nGrandTotal;		// Wert anzeigen
} // CalcGrandTotal()


function CalcOther(Dieses, sInvLabel)
{
	var nAnzFelder	= 4;
	var nId = Dieses.id;
	var nValue = Dieses.value;
	var sSumId = sInvLabel+'Sum';

	for (var i = 1; i <= nAnzFelder; i++)
	{
		var sChkId = sInvLabel+i;
		var sChkTxt = sInvLabel+i+'Text';

		var sText = GetDocumentValueById(sChkTxt, 0);

		if (((nId == sChkId) || (nId == sChkTxt)) && (sText.trim(sText) == '') && (GetDocumentValueById(sChkId, 1) > 0.0))
		{
			alert('Fixed other costs Text needed...');
			document.getElementById(sChkId).value = '';
		}
	} // for

	nMyAmount = GetDocumentValueById(nId, 1);						// geaendertes Feld einlesen
	nMyAmount = nMyAmount.toFixed(2);								// Summe formatieren
	nMyAmount = number_format(nMyAmount, 2, ',', '.');				// Summe formatieren

	var nSumme = GetInvPartSum(sInvLabel);

	nSumme		= nSumme.toFixed(2);
	nSumme		= number_format(nSumme, 2, ',', '.');

	var bSetLeer = false;

	for (var i = 1; i <= nAnzFelder; i++)
	{
		var sChkTxt = sInvLabel+i+'Text';
		
		if (sChkTxt == nId)
			bSetLeer = true;
	} // for

	if (bSetLeer == false)
		document.getElementById(nId).value = nMyAmount;
	else
		document.getElementById(nId).value = '';

	if (sSumId == 'OtherSum')
		document.getElementById(sSumId).value = nSumme;

	CalcSecTeam(Dieses);
	CalcGrandTotal();
	ComputeTax();
} // CalcOther()


function CalcSecTeam(Dieses)
{
	if (Dieses.id != 'SecTeamPriceUp2Days')							// Tage nicht 
		SetAmount(Dieses);											// 	num formatieren mit Dezimalstellen

	var nSecTeamTotal			= 0;								// Total Summe
	var nSecTeamPriceUp2Days	= GetDocumentValueById('SecTeamPriceUp2Days', 1);	// Tage
	var nFixCost				= GetDocumentValueById('FixCost', 1);				// Festpreis
	var nMobiliTotal			= GetDocumentValueById('MobiliTotal', 1);			// Mobilisation
	var nDemobiliTotal			= GetDocumentValueById('DemobiliTotal', 1);			// Demobilisation
	var nSumOther				= GetInvPartSum('Other');							// Other

	if (nSumOther == 0)																// Summe 0
		nSumOther = GetDocumentValueById('OtherSum', 1);							// Alle Other Felder addieren

	if (nFixCost > 0)																// Festpreise vorhanden
	{
		nSecTeamTotal = nFixCost - nMobiliTotal - nDemobiliTotal - nSumOther;		// Sec Team Total berechnen
	}
	else																			// kein Festpreis
	{
		var nTeamPerDay		= GetDocumentValueById('TeamPerDay', 1);				// Teamkosten
		var nStandbyPerDay	= GetDocumentValueById('StandbyPerDay', 1);				// Standbykosten
		var nOnBoard 		= nSecTeamPriceUp2Days * nTeamPerDay;					// Tage * Team
		var nStandby 		= nSecTeamPriceUp2Days * nStandbyPerDay;				// Tage * Standby
		nSecTeamTotal = nOnBoard + nStandby;
	}
		
	nSecTeamTotal = nSecTeamTotal.toFixed(2);						// Wert formatieren
	nSecTeamTotal = number_format(nSecTeamTotal, 2, ',', '.');		// 2 stellig Dezimal
	document.getElementById('SecTeamTotal').value = nSecTeamTotal;	// Wert anzeigen

	CalcGrandTotal();												// Grand Total berechnen
	ComputeTax();													// Tax berechnen
} // CalcSecTeam()


function CalcSecTeamDays(Dieses)
{
	if (CheckNumeric6(Dieses.value, Dieses.id, true) == false)		// Numeric pruefen bis 6 Nachkommstellen
	{
		document.getElementById(Dieses.id).value = 0;				// Wert zuruecksetzen
	}

	var nFixCost		= GetDocumentValueById('FixCost', 1);			// Festpreis
	var nTeamDays 		= GetDocumentValueById('TeamDays', 1);			// Team Days
	var nStandbyDays	= GetDocumentValueById('StandbyDays', 1);		// Standby Days
	var nTeamPerDay		= GetDocumentValueById('TeamPerDay', 1);		// Teamkosten
	var nStandbyPerDay	= GetDocumentValueById('StandbyPerDay', 1);		// Standbykosten
	var nSecTeamTotal	= GetDocumentValueById('SecTeamTotalSave', 1);	// Team Total

	nMobiliTotal	= GetDocumentValueById('MobiliTotal', 1);		// Mobili Total einlesen
	nDemobiliTotal	= GetDocumentValueById('DemobiliTotal', 1);		// Demobili Total einlesen
	nSumOther 		= GetDocumentValueById('OtherSum', 1);			// Alle Other Felder addieren
	nTmpSecTeamTotal = nFixCost - nMobiliTotal - nDemobiliTotal - nSumOther; // - nFinalAddSum1;

	var AddSum = nTmpSecTeamTotal + (nTeamDays * nTeamPerDay) + (nStandbyDays * nStandbyPerDay);

	AddSum = AddSum.toFixed(2);									// Wert formatieren
	AddSum = number_format(AddSum, 2, ',', '.');				// 2 stellig Dezimal
	document.getElementById('SecTeamTotal').value = AddSum;		// Wert anzeigen

	CalcGrandTotal();												// Grand Total berechnen
	ComputeTax();													// Tax berechnen
} // CalcSecTeamDays()


function xCalcSecTeamDays(Dieses)
{
	if (CheckNumeric(Dieses.value, Dieses.id, true) == true)
	{
		var nFixCost		= GetDocumentValueById('FixCost', 1);			// Festpreis
		var nTeamDays 		= GetDocumentValueById('TeamDays', 1);			// Team Days
		var nStandbyDays	= GetDocumentValueById('StandbyDays', 1);		// Standby Days
		var nTeamPerDay		= GetDocumentValueById('TeamPerDay', 1);		// Teamkosten
		var nStandbyPerDay	= GetDocumentValueById('StandbyPerDay', 1);		// Standbykosten
		var nSecTeamTotal	= GetDocumentValueById('SecTeamTotalSave', 1);	// Team Total

		nMobiliTotal	= GetDocumentValueById('MobiliTotal', 1);		// Mobili Total einlesen
		nDemobiliTotal	= GetDocumentValueById('DemobiliTotal', 1);		// Demobili Total einlesen
		nSumOther 		= GetDocumentValueById('OtherSum', 1);			// Alle Other Felder addieren
		nTmpSecTeamTotal = nFixCost - nMobiliTotal - nDemobiliTotal - nSumOther; // - nFinalAddSum1;

		var AddSum = nTmpSecTeamTotal + (nTeamDays * nTeamPerDay) + (nStandbyDays * nStandbyPerDay);

		AddSum = AddSum.toFixed(2);									// Wert formatieren
		AddSum = number_format(AddSum, 2, ',', '.');				// 2 stellig Dezimal
		document.getElementById('SecTeamTotal').value = AddSum;		// Wert anzeigen
	}
	else
	{
		document.getElementById(Dieses.id).value = 0;				// Wert zuruecksetzen

		var nFixCost		= GetDocumentValueById('FixCost', 1);			// Festpreis
		var nTeamDays 		= GetDocumentValueById('TeamDays', 1);			// Team Days
		var nStandbyDays	= GetDocumentValueById('StandbyDays', 1);		// Standby Days
		var nTeamPerDay		= GetDocumentValueById('TeamPerDay', 1);		// Teamkosten
		var nStandbyPerDay	= GetDocumentValueById('StandbyPerDay', 1);		// Standbykosten
		var nSecTeamTotal	= GetDocumentValueById('SecTeamTotalSave', 1);	// Team Total

		nMobiliTotal	= GetDocumentValueById('MobiliTotal', 1);		// Mobili Total einlesen
		nDemobiliTotal	= GetDocumentValueById('DemobiliTotal', 1);		// Demobili Total einlesen
		nSumOther 		= GetDocumentValueById('OtherSum', 1);			// Alle Other Felder addieren
		nTmpSecTeamTotal = nFixCost - nMobiliTotal - nDemobiliTotal - nSumOther; // - nFinalAddSum1;

		var AddSum = nTmpSecTeamTotal + (nTeamDays * nTeamPerDay) + (nStandbyDays * nStandbyPerDay);

		AddSum = AddSum.toFixed(2);									// Wert formatieren
		AddSum = number_format(AddSum, 2, ',', '.');				// 2 stellig Dezimal
		document.getElementById('SecTeamTotal').value = AddSum;		// Wert anzeigen
	}

	CalcGrandTotal();												// Grand Total berechnen
	ComputeTax();													// Tax berechnen
} // CalcSecTeamDays()


function CheckFinalAddText(Dieses)
{
	if (Dieses.value == '')
	{
		document.getElementById('FinalAddSum1').value = 0;
		CalcGrandTotal();
		ComputeTax();
	}
} // CheckFinalAddText()


function CheckInvoice()
{
	var sTaxExemption	= GetDocumentValueById('TaxExemption', 0);
	var sTaxDutyText	= GetDocumentValueById('TaxDutyText', 0);
	var sTaxDutyPercent	= GetDocumentValueById('TaxDutyPercent', 0);

	if ((sTaxExemption == '') &&
		((sTaxDutyText == '') ||
		(sTaxDutyPercent == '')))
	{
		alert('Tax or Tax exemption not defined');
		return false;
	}

	var nFixCost	= GetDocumentValueById('FixCost', 1);

	if (nFixCost > 0)
	{
		var sTeamPerDay		= GetDocumentValueById('TeamPerDay', 0);
		var sStandbyPerDay	= GetDocumentValueById('StandbyPerDay', 0);

		if ((sTeamPerDay == '') ||
			(sStandbyPerDay == ''))
		{
			alert('Please insert Team Cost for additional days');
			return false;
		}
	}

	return true;
} // CheckInvoice()


function CheckOtherCostText(Dieses, sInvLabel, nInvPartKey)
{
	sTextFieldId  = sInvLabel+nInvPartKey+'Text';
	sValueFieldId = sInvLabel+nInvPartKey;
	sText  = GetDocumentValueById(sTextFieldId, 0);
	nValue = GetDocumentValueById(sValueFieldId, 1);

	if ((sText == "") && (nValue > 0))
	{
		document.getElementById(sValueFieldId).value = '';
		document.getElementById('OtherSum').value = 0.00;
		
		CalcGrandTotal();
		ComputeTax();
	}
} // CheckOtherCostText()


function CheckNumeric(value, id, bDelField)
{
	var bDelField = (bDelField == null) ? true : bDelField;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben

	if (value.match('^([-]?[0-9.]{1,}[,.]?[0-9]{0,2})$'))
	{
		return true;
	}
	else
	{
		alert('please use numeric character!');
		if (bDelField == true)
			document.getElementById(id).value = '';

		return false;
	}
} // CheckNumeric()


function CheckNumeric6(value, id, bDelField)
{
	var bDelField = (bDelField == null) ? true : bDelField;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben

	if (value.match('^([-]?[0-9.]{1,}[,.]?[0-9]{0,6})$'))
	{
		return true;
	}
	else
	{
		alert('please use numeric character!');
		if (bDelField == true)
			document.getElementById(id).value = '';

		return false;
	}
} // CheckNumeric6()


function CheckUp2Days(Dieses)
{
	if (CheckNumeric(Dieses.value, Dieses.id, true) == true)
	{
		var nAnz = GetDocumentValueById(Dieses.id, 1);
	}
	else
	{
		document.getElementById(Dieses.id).value = 0;
		CheckUp2Days(Dieses);
	}

	CalcSecTeam(Dieses);
} // CheckUp2Days()


function CheckTax(Dieses)
{
	var sExemption	= GetDocumentValueById('TaxExemption', 0);		// Exemption Feld einlesen
	var sTaxDuty	= GetDocumentValueById('TaxDutyText', 0);		// Duty Text Feld einlesen
	var sTaxPercent	= GetDocumentValueById('TaxDutyPercent', 1);	// Tax % einlesen

	if ((sExemption != '') &&										// Exemption gesetzt
		((sTaxDuty != '') ||										// Duty Text vorhanden
		(sTaxPercent > 0)))											// Tax % vorhanden
	{
		alert('duty exist!');										// Hinweise ausgeben
		document.getElementById('TaxExemption').selectedIndex = 0;	// Exemption loeschen
	}
} // CheckTax()


function CheckTaxFree()
{
	sCheck = GetDocumentValueById('TaxExemption');					// Exemption Feld einlesen

	if (sCheck != '')												// Auf Inhalt pruefen
	{
		alert('Tax exemption exist!');								// Hinweise ausgeben
		document.getElementById('TaxDutyPercent').value = 0;		// Tax % loeschen
		return false;												// Zurueck Fehler
	}

	return true;													// Zurueck OK
} // CheckTaxFree()


function CheckTerm(Dieses, nContractTerm)
{
	var o = document.getElementById('termchange');

	if ((Dieses.value != nContractTerm) && (o))
	{
		o.innerHTML = 'terms changed';
		document.getElementById('TermsChanged').value = 1;
	}
	else
	{
		o.innerHTML = '              ';
		document.getElementById('TermsChanged').value = 0;
	}
} // CheckTerm()


function ComputeFinalAdd(Dieses)
{
	var sFinalAddText1	= GetDocumentValueById('FinalAddText1', 0);

	if (sFinalAddText1 != '')
	{
		SetAmount(Dieses);												// Num pruefen und formatieren
	}
	else
	{
		alert('Final alteration text missing');
		document.getElementById(Dieses.id).value = 0;
	}

	CalcGrandTotal();
	ComputeTax();
} // ComputeFinalAdd()


function ComputeTax()
{
	var nTaxDutySum 	= 0;
	var nSecTeamTotal	= GetDocumentValueById('SecTeamTotal', 1);
	var nMobiliTotal	= GetDocumentValueById('MobiliTotal', 1);
	var nDemobiliTotal	= GetDocumentValueById('DemobiliTotal', 1);
	var nSumOther		= GetInvPartSum('Other');
	var nFinalAddSum1	= GetDocumentValueById('FinalAddSum1', 1);
	var nTax 			= GetDocumentValueById('TaxDutyPercent', 1);

	if (nTax > 0 && CheckTaxFree() == false)
		return;

	nGrandTotal = nSecTeamTotal + nMobiliTotal + nDemobiliTotal + nSumOther + nFinalAddSum1;
	nTaxDutySum = (nGrandTotal / 100) * nTax;
	nGrandTotal = nGrandTotal + nTaxDutySum;
	sTaxDutySum = nTaxDutySum.toFixed(2);
	sTaxDutySum = number_format(sTaxDutySum, 2, ',', '.');
	sGrandTotal = nGrandTotal.toFixed(2);
	sGrandTotal = number_format(sGrandTotal, 2, ',', '.');

	document.getElementById('TaxDutySum').value = sTaxDutySum;
	document.getElementById('GrandTotal').value = sGrandTotal;
} // ComputeTax()


function DisableField(sId, bStatus)									// Feld deaktivieren / aktivieren
{
	document.data.elements[sId].disabled = bStatus;
} // DisableField()


function FinalInvoiceAddEdit(nMenuID, nContractRefId, nList, nNai, nId, nAdd)
{
	document.data.action='FinalInvoiceAdd.php?B='+nMenuID+'&key='+nContractRefId+'&li='+nList+'&nai='+nNai+'&i='+nId+'&mode=edit&a='+nAdd+'';
	document.data.submit();
} // FinalInvoiceAddEdit()


function FinalInvoiceAddLock(nMenuID, nContractRefId, nList, nFinalInvoiceLocked, nFinalInvoiceId, nNai)
{
	var messagebox =	'Final Invoice will be locked, there are no further changes be possible!\n ' +
						'Do you really want to lock?';
	if (confirm(messagebox) == false)
		return;

	document.data.action='FinalInvoiceAdd.php?B='+nMenuID+'&key='+nContractRefId+'&li='+nList+'&i='+nFinalInvoiceId+'&nai='+nNai+'&mode=lock';
	document.data.submit();
} // FinalInvoiceAddLock()


function FinalInvoiceAddPrint(nMenuID, nContractRefId, nList)
{
	window.print();
} // FinalInvoiceAddPrint()


function FinalInvoiceAddSave(nMenuID, nContractRefId, nList, nNai, nId, nAdd)
{
	if (CheckInvoice() == false)
		return;

	document.data.action='FinalInvoiceAdd.php?B='+nMenuID+'&key='+nContractRefId+'&li='+nList+'&nai='+nNai+'&i='+nId+'&mode=save&a='+nAdd+'';
	document.data.submit();

	sleep(100);
} // FinalInvoiceAddSave()


function FinalInvoiceAddUnload(nBack, nNai)
{
	if (nNai > 0)													// kommt aus NotApprovedInvoices
	{
		window.opener.document.data.action='NotApprovedInvoices.php?B='+nNai+'';	// mit deren MenuId zurueck
		window.opener.document.data.submit();										// neu laden
	}

	window.close();													// Fenster schliessen
} // FinalInvoiceAddUnload()


function GetInvPartSum(sInvLabel)
{
	var bWithTrOther = (bWithTrOther == null) ? false : bWithTrOther;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
	var aArrName 	= new Array();
	var nSum		= 0;

	switch (sInvLabel)
	{
		case 'Other':
			aArrName = aOtherPart;
			break;

		default:
			break;
	} // switch

	for (var item in aArrName) 
	{
		var sFieldId = aArrName[item]['Field'];

		if (typeof(sFieldId) == 'string')
		{
			nSum += GetDocumentValueById(sFieldId, 1);
		}
	} // for

	return nSum;
} // GetInvPartSum()


function MyCheckDatum(nDate, Dieses, nWithFuture, sOrigDate, bDelField)
{
	var bDelField = (bDelField == null) ? true : bDelField;			// es gibt in JS kein default, deshalb hier (true) setzen, wenn nicht uebergeben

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
				alert('Future Date.');								// Zukunft
		}
	}
	else															// Ungueltiges Datum
	{
		alert('Wrong Date');										// Hinweis ausgeben
		if ((Dieses != '') && (bDelField == true))
			document.getElementById(Dieses.id).value = sOrigDate;	// Feld loeschen
		return false;												// zurueck Fehler
	}
	return true;													// zurueck Ok
} // MyCheckDatum()


function MyCheckZeit(nTime, Dieses, sOrigTime, bDelField)
{
	var bDelField = (bDelField == null) ? true : bDelField;			// es gibt in JS kein default, deshalb hier (true) setzen, wenn nicht uebergeben

	if (nTime.length < 5)											// Falsches Format
	{
		alert('Wrong form of Time. Please use HH:MM');				// Hinweis ausgeben
		if (Dieses != '')
			document.getElementById(Dieses.id).value = "";			// Feld loeschen
		return false;												// + zurueck
	}

	if (nTime.indexOf('.', 0) > -1)									// Zeit mit . getrennt
	{
		Zeit = nTime.split('.');									// Zeit zerlegen
		Zeit[0] = parseInt(Zeit[0], 10);							// Stunde erzeugen
		Zeit[1] = parseInt(Zeit[1], 10);							// Minute erzeugen
	}
	else															// Zeit mit : getrennt
	{
		Zeit = nTime.split(':');									// Zeit zerlegen
		Zeit[0] = parseInt(Zeit[0], 10);							// Stunde erzeugen
		Zeit[1] = parseInt(Zeit[1], 10);							// Minute erzeugen
	}

	NewTime = new Date();											// Neues Datumsobjekt
	NewTime.setHours(Zeit[0], Zeit[1]);								// Zeit setzen
	if (NewTime.getHours() == Zeit[0] && NewTime.getMinutes() == Zeit[1])
	{
		//alert('Time ok.');										// Datum ok
		return true;
	}
	else															// Ungueltiges Datum
	{
		alert('Wrong Time');										// Hinweis ausgeben
		if ((Dieses != '') && (bDelField == true))
			document.getElementById(Dieses.id).value = sOrigTime;			// Feld loeschen
		return false;												// zurueck
	}
} // MyCheckZeit()


function OtherFeesInfo()
{
	alert('For example Djibouti Port Fees.');
} // OtherFeesInfo()


function SetAmount(Dieses)
{
	if (CheckNumeric(Dieses.value, Dieses.id, true) == true)		// num Wert ueberpruefen
	{
		var nAmount = GetDocumentValueById(Dieses.id, 1);			// Betrag aus Feld lesen
		nAmount		= nAmount.toFixed(2);							// Betrag mit 2 Nachkommastellen

		//alert('nAmount len=('+nAmount.length+')');

		if ((nAmount < 0) &&										// Minus Betrag
			(nAmount.length == 7))									// und 7 stellen lang
			nAmount		= number_format(nAmount, 2, ',', '');		// ergibt sonst ein -.100,00
		else
			nAmount		= number_format(nAmount, 2, ',', '.');		// Betrag formatieren

		document.getElementById(Dieses.id).value = nAmount;			// Betrag ins Feld setzen
	}
	else
		document.getElementById(Dieses.id).value = '';				// Wert loeschen

	return nAmount;													// mit Wert zurueck
} // SetAmount()


function SumFixCost(Dieses)
{
	SetAmount(Dieses);												// Summe formatieren
	var nFixCost = GetDocumentValueById(Dieses.id, 1);				// Festpreis einlesen

	CalcSecTeam(Dieses);
	CalcGrandTotal();												// Grand Total berechnen
	ComputeTax();													// Tax berechnen
} // SumFixCost()


function TeamDayInfo()
{
	alert('The number of days shown is the time period which is included in the lumpsum for team cost.\n ' +
			'Additional days to be settled as below mentioned or as to be agreed.');
} // TeamDayInfo()


function ViewTerms(sPath, sFile) 
{
	if (sPath.lastIndexOf('/') == sPath.length - 1)
		sOpenFile = sPath+sFile;
	else
		sOpenFile = sPath+'/'+sFile;

	window.open(sOpenFile);
} // ViewTerms()


