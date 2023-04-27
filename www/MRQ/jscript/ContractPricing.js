
/*
CalcGrandTotal();
CalcOther();
CalcSecTeam();
CheckOtherCostText();
CheckPricing();
CheckUp2Days();
CheckTax();
CheckTaxFree();
CheckTerm();
ComputeTax();
ContractPricingEdit();
ContractPricingPrint();
ContractPricingSave();
ContractPricingUnload();
DisableField();
GetInvPartSum();
OtherFeesInfo();
SetAmount();
SumFixCost();
TeamDayInfo();
ToggleProposalUplApprove();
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

	nGrandTotal = nSecTeamTotal + nMobiliTotal + nDemobiliTotal + nSumOther;	// Grand Total berechnen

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
		nSecTeamTotal = nFixCost - nMobiliTotal - nDemobiliTotal - nSumOther;		// Sec Team Total berechnen
	else																			// kein Festpreis
	{
		var nTeamPerDay		= GetDocumentValueById('TeamPerDay', 1);				// Teamkosten
		var nOnBoard 		= nSecTeamPriceUp2Days * nTeamPerDay;					// Tage * Team
		nSecTeamTotal = nOnBoard;
	}
		
	nSecTeamTotal = nSecTeamTotal.toFixed(2);						// Wert formatieren
	nSecTeamTotal = number_format(nSecTeamTotal, 2, ',', '.');		// 2 stellig Dezimal
	document.getElementById('SecTeamTotal').value = nSecTeamTotal;	// Wert anzeigen

	CalcGrandTotal();												// Grand Total berechnen
	ComputeTax();													// Tax berechnen
} // CalcSecTeam()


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


function CheckPricing()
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

	var sSecTeamPriceUp2Days = GetDocumentValueById('SecTeamPriceUp2Days', 0);

	if ((sSecTeamPriceUp2Days == '') ||
		(sSecTeamPriceUp2Days < 1))
	{
		alert('Missing: Team prices days');
		return false;
	}

	var sTeamPerDay	= GetDocumentValueById('TeamPerDay', 0);

	if (sTeamPerDay == '')
	{
		alert('Please insert Team Cost for additional days');
		return false;
	}

	var sStandbyPerDay	= GetDocumentValueById('StandbyPerDay', 0);

	if (sStandbyPerDay == '')
		{
			alert('Please insert Team Standby Cost for additional days');
			return false;
		}

	return true;
} // CheckPricing()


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


function ComputeTax()
{
	var nTaxDutySum 	= 0;
	var nSecTeamTotal	= GetDocumentValueById('SecTeamTotal', 1);
	var nMobiliTotal	= GetDocumentValueById('MobiliTotal', 1);
	var nDemobiliTotal	= GetDocumentValueById('DemobiliTotal', 1);
	var nSumOther		= GetInvPartSum('Other');
	var nTax 			= GetDocumentValueById('TaxDutyPercent', 1);

	if (nTax > 0 && CheckTaxFree() == false)
		return;

	nGrandTotal = nSecTeamTotal + nMobiliTotal + nDemobiliTotal + nSumOther;
	nTaxDutySum = (nGrandTotal / 100) * nTax;
	nGrandTotal = nGrandTotal + nTaxDutySum;
	sTaxDutySum = nTaxDutySum.toFixed(2);
	sTaxDutySum = number_format(sTaxDutySum, 2, ',', '.');
	sGrandTotal = nGrandTotal.toFixed(2);
	sGrandTotal = number_format(sGrandTotal, 2, ',', '.');

	document.getElementById('TaxDutySum').value = sTaxDutySum;
	document.getElementById('GrandTotal').value = sGrandTotal;
} // ComputeTax()


function ContractPricingEdit(nMenuID, ContractRefId, pi, Role, nList)
{
	document.data.action='ContractPricing.php?B='+nMenuID+'&key='+ContractRefId+'&pi='+pi+'&r='+Role+'&li='+nList+'&mode=edit';
	document.data.submit();
} // ContractPricingEdit()


function ContractPricingPrint(nMenuID, ContractRefId, pi, Role, nList)
{
	window.print();
//	document.data.action='ContractPricing.php?B='+nMenuID+'&key='+ContractRefId+'&pi='+pi+'&r='+Role+'&mode=print';
//	document.data.submit();
} // ContractPricingPrint()


function ContractPricingSave(nMenuID, ContractRefId, pi, Role, nList, bWithTimeSheet)
{
	if (CheckPricing() == false)
		return;

	var bWithTimeSheet = (bWithTimeSheet == null) ? false : bWithTimeSheet;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben

	bWithTimeSheet == true ? sModal = 1 : sModal = 0;
	document.data.action='ContractPricing.php?B='+nMenuID+'&key='+ContractRefId+'&pi='+pi+'&r='+Role+'&li='+nList+'&mo='+sModal+'&mode=save&tsl='+bWithTimeSheet+'';
	document.data.submit();

	sleep(100);

	if (bWithTimeSheet == false)
		window.opener.location.reload();
} // ContractPricingSave()


function ContractPricingUnload()
{
	window.close();
} // ContractPricingUnload()


function ContractPricingUpload(nMenuID, nPricingId, sFileKat, nContractRefId, nList, sPi, sRole, sOriginalFile, bWithTimeSheet)
{
	var bWithTimeSheet = (bWithTimeSheet == null) ? false : bWithTimeSheet;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
	return window.open('SimpleUpload.php?B='+nMenuID+'&lst='+sOriginalFile+'&filekat='+sFileKat+'&key='+nContractRefId+'&li='+nList+'&tmp='+sPi+'&ro='+sRole+'&client='+nPricingId, '_blank', 'dependent=no, resizable=no, left=80, width=600, height=240');
} // ContractPricingUpload()


function DisableField(sId, bStatus)									// Feld deaktivieren / aktivieren
{
	document.data.elements[sId].disabled = bStatus;
} // DisableField()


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
	//alert('GetInvPartSum: nSum=('+nSum+')');

	return nSum;
} // GetInvPartSum()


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


function OtherFeesInfo()
{
	alert('For example Djibouti Port Fees.');
} // OtherFeesInfo()


function SetAmount(Dieses)
{
	if (CheckNumeric(Dieses.value, Dieses.id, true) == true)
	{
		var nAmount = GetDocumentValueById(Dieses.id, 1);
		nAmount		= nAmount.toFixed(2);
		nAmount		= number_format(nAmount, 2, ',', '.');
		document.getElementById(Dieses.id).value = nAmount;
	}
	else
		document.getElementById(Dieses.id).value = '';

	return nAmount;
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


function ToggleProposalUplApprove(Dieses, nMenuID, nId, nPricingId, sOriginalFile, nContractRefId, nList, sPi, sRole)
{
	var tp = 0;

	if (document.getElementById(Dieses.id).checked == true)
	{
		var tp = 1;
	}

	document.data.action=sOriginalFile+'?B='+nMenuID+'&key='+nContractRefId+'&pi='+sPi+'&r='+sRole+'&li='+nList+'&FId='+nId+'&PId='+nPricingId+'&tp='+tp+'&mode=sa';
	document.data.submit();
} // ToggleProposalUplApprove()


function ViewTerms(sPath, sFile) 
{
	if (sPath.lastIndexOf('/') == sPath.length - 1)
		sOpenFile = sPath+sFile;
	else
		sOpenFile = sPath+'/'+sFile;

	window.open(sOpenFile);
} // ViewTerms()

