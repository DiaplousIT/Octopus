
/*
CalcSecTeam();
CalcGrandTotal();
CheckNumeric();
CheckOtherCostText();
CheckTaxFree();
CheckTerm();
CloseInvPartFields();
ComputeTax();
ContractPricingEdit();
ContractPricingPrint();
ContractPricingSave();
ContractPricingUnload();
DelInvPartFields();
DisableField();
GetInvPartSum();
SetAmount();
SetFromDay();
SetLumpsum();
SetTaxFree();
SumFixCost();
SumInvPart();

//----------old

	//NextField();

	//CheckTeamTime();
	//DeleteTotalRow();
	//getStyleValue();
	//PricingField();
	//xPricingField();
	//SetOldSum();
	//SetOldValue();
	//SumAmount();
	//SumAmountExpected();
*/


function CalcSecTeam(nId, nVal, sInvLabel)
{
	//alert('im CalcSecTeam - sInvLabel=('+sInvLabel+')');

	var nWrong = 0;
	var nValue = ''; //Dieses.value;
//	var nId    = Dieses.id;
	var nWert  = 0;
	var nSumme = 0;
	var bFixCost = false;

	nValue = nVal;
//	nValue = parseInt(nValue);

	var nFixCost = GetDocumentValueById('FixCost', 1);				// Festpreis einlesen
	if (nFixCost > 0)												// Wenn Festpreis
		bFixCost = true;											// merken

	if ((nId == 'SecTeamLeaderUsd24') ||
		(nId == 'SecTeamMembersUsd24') ||
		(nId == 'SecTeamTimeDez') ||
		(nId == 'SecTeamLeaderUsd24Anz') ||
		(nId == 'SecTeamMembersUsd24Anz'))
	{
		if (CheckNumeric(nValue, nId, true) == false)
			nWrong = 1;

		nSecTeamLeaderAnz	= GetDocumentValueById('SecTeamLeaderUsd24Anz', 1);		// Anz Team Leader Wert auslesen
		nSecTeamMembersAnz	= GetDocumentValueById('SecTeamMembersUsd24Anz', 1);	// Anz Team Members Wert auslesen
		nSecTeamMemberUsd24	= GetDocumentValueById('SecTeamMembersUsd24', 1);		// Team Member Wert auslesen
		nSecTeamLeaderUsd24	= GetDocumentValueById('SecTeamLeaderUsd24', 1);		// Team Leader Wert auslesen
		nSecTeamHours		= GetDocumentValueById('SecTeamTimeDez', 0);			// Team Time auslesen
		//alert('nSecTeamLeaderUsd24=('+nSecTeamLeaderUsd24+'), nSecTeamMemberUsd24=('+nSecTeamMemberUsd24+'), nSecTeamHours=('+nSecTeamHours+')');

		var nSecTeamUsdMember = 0;
		var nSecTeamUsdLeader = 0;

		if ((nSecTeamMemberUsd24 > 0) && (nSecTeamHours > 0))
		{
			nSecTeamUsdMember = nSecTeamMemberUsd24 / 24;
			//alert('nSecTeamUsdMember=('+nSecTeamUsdMember+')');
		}

		if ((nSecTeamLeaderUsd24 > 0) && (nSecTeamHours > 0))
		{
			nSecTeamUsdLeader = nSecTeamLeaderUsd24 / 24;
			//alert('nSecTeamUsdLeader=('+nSecTeamUsdLeader+')');
		}

		//alert('nSecTeamHours=('+nSecTeamHours+')');

		nWert = (nSecTeamLeaderAnz * (nSecTeamUsdLeader * nSecTeamHours)) + (nSecTeamMembersAnz * (nSecTeamUsdMember * nSecTeamHours));
	}
	else
	{
		if ((nId == 'SecTeamStandByLeaderUsd24') ||
			(nId == 'SecTeamStandByMemberUsd24') ||
			(nId == 'SecTeamStandByTime'))
		{
			if (CheckNumeric(nValue, nId, true) == false)
				nWrong = 1;

			nSecTeamLeaderAnz			= GetDocumentValueById('SecTeamLeaderUsd24Anz', 1);			// Anz Team Leader Wert auslesen
			nSecTeamMembersAnz			= GetDocumentValueById('SecTeamMembersUsd24Anz', 1);		// Anz Team Members Wert auslesen
			nSecTeamStandByLeaderUsd24	= GetDocumentValueById('SecTeamStandByLeaderUsd24', 1);		// Team Member Wert auslesen
			nSecTeamStandByMemberUsd24	= GetDocumentValueById('SecTeamStandByMemberUsd24', 1);		// Team Leader Wert auslesen
			nSecTeamStandByHours		= GetDocumentValueById('SecTeamStandByTimeDez', 0);			// Team Time auslesen

			var nSecTeamStandByMember = 0;
			var nSecTeamStandByLeader = 0;

			if ((nSecTeamStandByMemberUsd24 > 0) && (nSecTeamStandByHours > 0))
			{
				nSecTeamStandByMember = nSecTeamStandByMemberUsd24 / 24;
				//alert('nSecTeamStandByMember=('+nSecTeamStandByMember+')');
			}

			if ((nSecTeamStandByLeaderUsd24 > 0) && (nSecTeamStandByHours > 0))
			{
				nSecTeamStandByLeader = nSecTeamStandByLeaderUsd24 / 24;
				//alert('nSecTeamStandByLeader=('+nSecTeamStandByLeader+')');
			}

			//alert('nSecTeamStandByHours=('+nSecTeamStandByHours+')');

			nWert = (nSecTeamLeaderAnz * (nSecTeamStandByLeader * nSecTeamStandByHours)) + (nSecTeamMembersAnz * (nSecTeamStandByMember * nSecTeamStandByHours));
		}
		else
		{
			if (CheckNumeric(nValue, nId, true) == false)
				nWrong = 1;
			else
				var nWert = InZahl(nValue);
		}
	}
	//alert('nWert=('+nWert+')');

	if ((nId == 'SecTeamStandByLeaderUsd24') ||
		(nId == 'SecTeamStandByMemberUsd24'))
		var sSumId = sInvLabel+'StandBySum';
	else
		var sSumId = sInvLabel+'Sum';

	var sSumSaveId = sSumId+'Save';

	if (nWrong == 0)
		nSumme 	= nSumme + nWert;

	nSumme	= nSumme.toFixed(2);
	nSumme	= number_format(nSumme, 2, ',', '.');

	if ((nId == 'SecTeamLeaderUsd24Anz') ||
		(nId == 'SecTeamMembersUsd24Anz'))
	{
		nMyAmount = GetDocumentValueById(nId, 1);
	}
	else
	{
		nMyAmount = GetDocumentValueById(nId, 1);
		nMyAmount = nMyAmount.toFixed(2);
		nMyAmount = number_format(nMyAmount, 2, ',', '.');
	}

	document.getElementById(nId).value = nMyAmount;

	if (bFixCost == false)
	{
		document.getElementById(sSumId).value = nSumme;
		document.getElementById(sSumSaveId).value = nSumme;
	}

	CalcGrandTotal();
	ComputeTax('');
} // CalcSecTeam()


function CalcGrandTotal()
{
	var nGrandTotal = 0;

	var nSumSecTeam 		= GetDocumentValueById('SecTeamSum', 1);
	var nSumSecTeamStandBy	= GetDocumentValueById('SecTeamStandBySum', 1);

	var nSumMobili			= GetInvPartSum('Mobili');
	if (nSumMobili == 0)
		nSumMobili = GetDocumentValueById('MobiliSum', 1);

	nSumDemobili		= GetInvPartSum('Demobili');
	if (nSumDemobili == 0)
		nSumDemobili = GetDocumentValueById('DemobiliSum', 1);

	nSumOther			= GetInvPartSum('Other');
	if (nSumOther == 0)
		nSumOther = GetDocumentValueById('OtherSum', 1);

	nSum = nSumSecTeam + nSumSecTeamStandBy + nSumMobili + nSumDemobili + nSumOther;
	nGrandTotal = nSum;

//	alert('CalcGrandTotal: nSumSecTeam=('+nSumSecTeam+'), nSumSecTeamStandBy=('+nSumSecTeamStandBy+'), nSumMobili=('+nSumMobili+'), nSumDemobili=('+nSumDemobili+'), nSumOther=('+nSumOther+'), nSum=('+nSum+')');

	nGrandTotal = nGrandTotal.toFixed(2);
	nGrandTotal = number_format(nGrandTotal, 2, ',', '.');
	document.getElementById('GrandTotal').value = nGrandTotal;
} // CalcGrandTotal()()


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
	//alert('CheckOtherCostText: Dieses.id=('+Dieses.id+'), Dieses.value=('+Dieses.value+'), sInvLabel=('+sInvLabel+'), nInvPartKey=('+nInvPartKey+')');
	sTextFieldId  = sInvLabel+nInvPartKey+'Text';
	sValueFieldId = sInvLabel+nInvPartKey;
	//alert('CheckOtherCostText: sTextFieldId=('+sTextFieldId+'), sValueFieldId=('+sValueFieldId+')');
	sText  = GetDocumentValueById(sTextFieldId, 0);
	nValue = GetDocumentValueById(sValueFieldId, 1);

	if ((sText == "") && (nValue > 0))
	{
		//alert('CheckOtherCostText: Other costs Text needed');
		document.getElementById(sValueFieldId).value = '';
		document.getElementById('OtherSum').value = 0.00;
		
		CalcGrandTotal();
		ComputeTax('');
	}
} // CheckOtherCostText()


function CheckTaxFree()
{
	sCheck = GetDocumentValueById('TaxExemption');
	//alert('CheckTaxFree: sCheck('+sCheck+')');

	if (sCheck != '')
	{
		alert('Tax exemption exist!');
		document.getElementById('TaxDutyPercent').value = 0;
		return false;
	}

	return true;
} // CheckTaxFree()


function CheckTerm(Dieses, nContractTerm)
{
	//alert('Dieses.id=('+Dieses.id+'), Dieses.value=('+Dieses.value+'), nContractTerm=('+nContractTerm+')');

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


function CloseInvPartFields(sInvLabel, bDisable)
{
	var aArrName 	= new Array();
	var nSum		= 0;

	switch (sInvLabel)
	{
		case 'SecTeam':
			aArrName = aSecTeamPart;
			//alert('aArrName=('+dump(aArrName)+')');
			break;

		case 'Mobili':
			aArrName = aMobiliPart;
			break;

		case 'Demobili':
			aArrName = aDemobiliPart;
			break;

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
			//alert('GetInvPartSum: sFieldId=('+sFieldId+')');
			document.getElementById(sFieldId).disabled = bDisable;
		}
	} // for

	return;
} // CloseInvPartFields()


function ComputeTax(nTax)
{
	//alert('ComputeTax: nTax=('+nTax+')');
	var nTaxDutySum = 0;

	if (nTax == '')
		nTax = GetDocumentValueById('TaxDutyPercent', 1);

	//alert('ComputeTax: nTax=('+nTax+')');
	if (nTax > 0 && CheckTaxFree() == false)
		return;

	nSumFixCost	= GetDocumentValueById('FixCost', 1);

	if (nSumFixCost == 0)
	{
		nSumSecTeam 		= GetDocumentValueById('SecTeamSum', 1);
		nSumSecTeamStandBy	= GetDocumentValueById('SecTeamStandBySum', 1);

		nSumMobili			= GetInvPartSum('Mobili');
		if (nSumMobili == 0)
			nSumMobili = GetDocumentValueById('MobiliSum', 1);

		nSumDemobili		= GetInvPartSum('Demobili');
		if (nSumDemobili == 0)
			nSumDemobili = GetDocumentValueById('DemobiliSum', 1);

		nSumOther			= GetInvPartSum('Other');
		if (nSumOther == 0)
			nSumOther = GetDocumentValueById('OtherSum', 1);

		nSum = nSumSecTeam + nSumSecTeamStandBy + nSumMobili + nSumDemobili + nSumOther;
		//alert('ComputeTax: Tax=('+nTax+'), nSumSecTeam=('+nSumSecTeam+'), nSumSecTeamStandBy=('+nSumSecTeamStandBy+'), nSumMobili=('+nSumMobili+'), nSumDemobili=('+nSumDemobili+'), nSumOther=('+nSumOther+'), nSum=('+nSum+')');
	}
	else
	{
		nSum = nSumFixCost;
		//alert('ComputeTax: Tax=('+nTax+'), nSumFixCost=('+nSumFixCost+'), nSum=('+nSum+')');
	}

	nTaxDutySum = (nSum / 100) * nTax;
	nGrandTotal = nSum + nTaxDutySum;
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


function ContractPricingSave(nMenuID, ContractRefId, pi, Role, nList)
{
	var sTaxExemption	= GetDocumentValueById('TaxExemption', 0);
	var sTaxDutyText	= GetDocumentValueById('TaxDutyText', 0);
	var sTaxDutyPercent	= GetDocumentValueById('TaxDutyPercent', 0);

	if ((sTaxExemption == '') &&
		((sTaxDutyText == '') ||
		(sTaxDutyPercent == '')))
	{
		alert('Tax or Tax exemption not defined');
		return;
	}


	//alert('ContractPricingSave: ContractRefId=('+ContractRefId+'), nList=('+nList+'), pi=('+pi+'), Role=('+Role+')');
	document.data.action='ContractPricing.php?B='+nMenuID+'&key='+ContractRefId+'&pi='+pi+'&r='+Role+'&li='+nList+'&mode=save';
	document.data.submit();

	sleep(100);
	window.opener.location.reload();
} // ContractPricingSave()


function ContractPricingUnload()
{
	window.close();
} // ContractPricingUnload()


function DelInvPartFields(sInvLabel)
{
	var aArrName 	= new Array();

	switch (sInvLabel)
	{
		case 'SecTeam':
			aArrName = aSecTeamPart;
			break;

		case 'Mobili':
			aArrName = aMobiliPart;
			break;

		case 'Demobili':
			aArrName = aDemobiliPart;
			break;

		default:
			return;
			break;
	} // switch

	for (var item in aArrName) 
	{
		var sFieldId = aArrName[item]['Field'];

		if (typeof(sFieldId) == 'string')
		{
			if ((sFieldId != 'SecTeamTime') &&
				(sFieldId != 'SecTeamStandByTime'))
			//alert('sFieldId=('+sFieldId+'), nGrandTotal=('+nGrandTotal+')');
			document.getElementById(sFieldId).value = '';
		}
	} // for
} // DelInvPartFields()


function DisableField(sId, bStatus)									// Feld deaktivieren / aktivieren
{
	document.data.elements[sId].disabled = bStatus;
} // DisableField()


function GetInvPartSum(sInvLabel)
{
	//alert('im GetInvPartSum');

	var aArrName 	= new Array();
	var nSum		= 0;

	switch (sInvLabel)
	{
		case 'Mobili':
			aArrName = aMobiliPart;
			break;

		case 'Demobili':
			aArrName = aDemobiliPart;
			break;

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
			//alert('GetInvPartSum: sFieldId=('+sFieldId+')');//, nGrandTotal=('+nGrandTotal+')');
			nSum += GetDocumentValueById(sFieldId, 1);
		}
	} // for
	//alert('GetInvPartSum: nSum=('+nSum+')');

	return nSum;
} // GetInvPartSum()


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
} // SetAmount()


//function SetFromDay(Dieses)
//{
//	var nTage = 0;
//
//	if (CheckNumeric(Dieses.value, Dieses.id, true) == true)		// num Eingabe
//		nTage = InZahl(Dieses.value);
//
//	nTage++;
//	document.getElementById('SecTeamPriceFromDay').value = nTage;
//} // SetFromDay()


function SetLumpsum(Dieses, sInvLabel)
{
	//alert('SetLumpsum: Dieses.id=('+Dieses.id+', Dieses.value=('+Dieses.value+'), sInvLabel=('+sInvLabel+')');

	if (Dieses.id == 'SecTeamStandBySum')
		var sSumId = Dieses.id;
	else
		var sSumId = sInvLabel+'Sum';
	var nSumme = GetDocumentValueById(sSumId, 1);

//	if (sInvLabel == 'Other')
//	{
//		SumAmount(Dieses, sInvLabel);
//		return;
//	}

	if (sInvLabel != 'SecTeam')
		DelInvPartFields(sInvLabel);

	nSumme		= nSumme.toFixed(2);
	nSumme		= number_format(nSumme, 2, ',', '.');
	document.getElementById(sSumId).value = nSumme;

	if ((sSumId == 'SecTeamStandBySum') ||
		(sSumId == 'SecTeamSum'))
	{
		var sSumSaveId = sSumId+'Save';
		document.getElementById(sSumSaveId).value = nSumme;
	}
	CalcGrandTotal();
	ComputeTax('');
} // SetLumpsum()


function SetTaxFree(Value)
{
	if (Value != '')
	{
		document.getElementById('TaxDutyPercent').value = 0;
		ComputeTax(0);
	}
} // SetTaxFree()


function SumFixCost(Dieses, sFeld, nMenuID, ContractRefId, pi, Role, nList)
{
	var bRestoreMobili 	 = false;
	var bRestoreDemobili = false;
	var bRestoreOther 	 = false;
	var bFixCost		 = false;

	var nFixCost = GetDocumentValueById('FixCost', 1);				// Festpreis einlesen
	if (nFixCost > 0)												// Wenn Festpreis
		bFixCost = true;

	//alert('SumFixCost: value=('+Dieses.value+'), sFeld=('+sFeld+')');
	if (CheckNumeric(Dieses.value, Dieses.id, true) == false)		// num Eingabe
		nWrong = 1;													// Fehler wenn nicht num

	nMyAmount = GetDocumentValueById(Dieses.id, 1);					// Festpreis aus Feld lesen
	var nTmpMyAmount = nMyAmount;									// Festpreis merken

	if (nMyAmount == 0)												// Festpreis groesser 0
		document.getElementById('GrandTotal').value = '';			// zunaechst Grand Total loeschen


//---
//- Summary of costs Felder auslesen
//---
	nSumSecTeam 		= GetDocumentValueById('SecTeamSum', 1);
	nSumSecTeamStandBy	= GetDocumentValueById('SecTeamStandBySum', 1);

	nSumMobili			= GetInvPartSum('Mobili');
	if (nSumMobili == 0)
		nSumMobili 		= GetDocumentValueById('MobiliSum', 1);

	nSumDemobili		= GetInvPartSum('Demobili');
	if (nSumDemobili == 0)
		nSumDemobili 	 = GetDocumentValueById('DemobiliSum', 1);

	nSumOther			= GetInvPartSum('Other');
	if (nSumOther == 0)
		nSumOther 		= GetDocumentValueById('OtherSum', 1);

	nSum = nSumSecTeam + nSumSecTeamStandBy + nSumMobili + nSumDemobili + nSumOther;	// Summe errechnen

	nGrandTotal = nMyAmount;										// Summe -> Grand Total
	nMyAmount = nMyAmount.toFixed(2);								// Summe formatieren
	nMyAmount = number_format(nMyAmount, 2, ',', '.');				// Summe formatieren

	nGrandTotal	= nGrandTotal.toFixed(2);							// Grand Total formatieren
	nGrandTotal	= number_format(nGrandTotal, 2, ',', '.');			// Grand Total formatieren

	nSumMobili = nSumMobili.toFixed(2);								// Summe formatieren
	nSumMobili = number_format(nSumMobili, 2, ',', '.');			// Summe formatieren
	nSumDemobili = nSumDemobili.toFixed(2);							// Summe formatieren
	nSumDemobili = number_format(nSumDemobili, 2, ',', '.');		// Summe formatieren
	nSumOther = nSumOther.toFixed(2);								// Summe formatieren
	nSumOther = number_format(nSumOther, 2, ',', '.');				// Summe formatieren
	nSumSecTeam = nSumSecTeam.toFixed(2);							// Summe formatieren
	nSumSecTeam = number_format(nSumSecTeam, 2, ',', '.');			// Summe formatieren
	nSumSecTeamStandBy = nSumSecTeamStandBy.toFixed(2);				// Summe formatieren
	nSumSecTeamStandBy = number_format(nSumSecTeamStandBy, 2, ',', '.');	// Summe formatieren

	//alert('SumFixCost: nSum=('+nSum+'), nTmpMyAmount=('+nTmpMyAmount+')');

	if (nSum > 0 && nTmpMyAmount > 0)								// Wenn Summary of Cost Eintraege hat, ablehnen
	{
		var messagebox = 'Summary of costs has entries!\n ' +
							'Ignore these entries ?';

		if (confirm(messagebox) == true)							// Messagebox ok bestaetigt
		{
			document.getElementById('SecTeamSum').value = '';
			document.getElementById('SecTeamStandBySum').value = '';
			document.getElementById('MobiliSum').value = '';
			document.getElementById('DemobiliSum').value = '';
			document.getElementById('OtherSum').value = '';

			document.getElementById(Dieses.id).value = nMyAmount;
			document.getElementById('GrandTotal').value = nMyAmount;
//			document.data.action='ContractPricing.php?B='+nMenuID+'&key='+ContractRefId+'&pi='+pi+'&r='+Role+'&li='+nList+'&mode=rn';
//			document.data.submit();
		}
		else														// Messagebox Abbruch
		{
			document.getElementById('FixCost').value = '';			// Festpreis wieder loeschen
			return;													// und zurueck
		}
	}

	if (nTmpMyAmount > 0)											// Festpreis eingetragen ?
	{
		bDisable = true;

		if (bFixCost == false)
			DelInvPartFields('SecTeam');
		DelInvPartFields('Mobili');
		DelInvPartFields('Demobili');
		DisableField('SecTeamSum', false);							// TeamSum Feld oeffnen
		DisableField('SecTeamStandBySum', false);					// TeamStandBySum Feld oeffnen
		DisableField('SecTeamPriceUp2Days', false);					// Tagesfeld oeffnen

		document.getElementById('SecTeamSum').value = nSumSecTeam;					// Sec Team Summe einsetzen
		document.getElementById('SecTeamStandBySum').value = nSumSecTeamStandBy;	// Sec Team Standby Summe einsetzen
		document.getElementById('SecTeamSumSave').value = nSumSecTeam;					// Sec Team Summe einsetzen
		document.getElementById('SecTeamStandBySumSave').value = nSumSecTeamStandBy;	// Sec Team Standby Summe einsetzen
		document.getElementById('OtherSum').value = nSumOther;						// Other Summe einsetzen
		document.getElementById('MobiliSum').value = nSumMobili;					// Mobili Summe einsetzen
		document.getElementById('DemobiliSum').value = nSumDemobili;				// Demobile Summe einsetzen

		document.getElementById(Dieses.id).value = nMyAmount;		// Betrag einsetzen
		document.getElementById('GrandTotal').value = nGrandTotal;	// Grand Total einsetzen
//		document.getElementById('TaxExemption').focus();			// Focus setzen
		document.getElementById('SecTeamPriceUp2Days').focus();		// Focus setzen
		ComputeTax('');												// Tax berechnen
	}
	else															// Kein Festpreis
	{
		bDisable = false;
		DisableField('SecTeamSum', true);							// TeamSum Feld sperren
		DisableField('SecTeamStandBySum', true);					// TeamStandBySum Feld sperren
		CalcSecTeam('SecTeamLeaderUsd24', '0', 'SecTeam');			// Sec Team neu berechnen
		CalcSecTeam('SecTeamStandByLeaderUsd24', '0', 'SecTeam');	// Sec Team neu berechnen
		document.getElementById('SecTeamPriceUp2Days').value = '';	// Tagesfeld loeschen
		DisableField('SecTeamPriceUp2Days', true);					// Tagesfeld sperren
		CalcGrandTotal();											// Grand Total berechnen
		ComputeTax('');												// Tax berechnen
	}

//	CloseInvPartFields('SecTeam', bDisable);						// Sec Team Felder sperren/oeffnen
	CloseInvPartFields('Mobili', bDisable);							// Mobili Felder sperren/oeffnen
	CloseInvPartFields('Demobili', bDisable);						// Demobili Felder sperren/oeffnen
} // SumFixCost()


function SumInvPart(nId, nValue, sInvLabel)
{
	var nNoText = false;

	//alert('SumInvPart: sInvLabel=('+sInvLabel+')');

//	var nFixCost = GetDocumentValueById('FixCost', 1);				// Festpreis einlesen
//	if (nFixCost > 0)												// Wenn Festpreis
//		return;														// zurueck

	var sSumId = sInvLabel+'Sum';
	//alert('SumInvPart: sSumId=('+sSumId+')');

	//alert('SumInvPart: nOldSumValue=('+nOldSumValue+')');


	if (sInvLabel == 'Other')
	{
		for (var i = 1; i <= 6; i++)
		{
			var sChkId = sInvLabel+i;
			var sChkTxt = sInvLabel+i+'Text';
			//alert('SumInvPart: nId=('+nId+'), sChkId=('+sChkId+'), sChkTxt=('+sChkTxt+'), nNoText=('+nNoText+'), nValue=('+nValue+')');
			var sText = GetDocumentValueById(sChkTxt, 0);
	
			if (((nId == sChkId) || (nId == sChkTxt)) && (sText.trim(sText) == '') && (GetDocumentValueById(sChkId, 1) > 0.0))
			{
				alert('Other costs Text needed...');
				document.getElementById(sChkId).value = '';
			}
		} // for
	
		if (nNoText == true)
		{
			alert('Other costs Text needed');
			//return;
		}
	}
	else
	{
		if (CheckNumeric(nValue, nId, true) == false)
			nWrong = 1;
	}

	nMyAmount = GetDocumentValueById(nId, 1);						// geaendertes Feld einlesen
	nMyAmount = nMyAmount.toFixed(2);								// Summe formatieren
	nMyAmount = number_format(nMyAmount, 2, ',', '.');				// Summe formatieren

	var nSumme = GetInvPartSum(sInvLabel);
	//alert('SumInvPart: nSumme=('+nSumme+')');

	nSumme		= nSumme.toFixed(2);
	nSumme		= number_format(nSumme, 2, ',', '.');

	var bSetLeer = false;

	for (var i = 1; i <= 6; i++)
	{
		var sChkTxt = sInvLabel+i+'Text';
		
		if (sChkTxt == nId)
			bSetLeer = true;
	} // for

	if (bSetLeer == false)
		document.getElementById(nId).value = nMyAmount;
	else
		document.getElementById(nId).value = '';

	document.getElementById(sSumId).value = nSumme;
	CalcGrandTotal();
	ComputeTax('');
} // SumInvPart()


function ViewTerms(sPath, sFile) 
{
	//alert('sPath=('+sPath+'), sFile=('+sFile+')');
	if (sPath.lastIndexOf('/') == sPath.length - 1)
		sOpenFile = sPath+sFile;
	else
		sOpenFile = sPath+'/'+sFile;
	//alert('ViewTerms - sOpenFile=('+sOpenFile+')');
	window.open(sOpenFile);
} // ViewTerms()


//-- Old / save


//
//function CheckTeamTime(nSecTeamTimeDez)
//{
//	//alert('nSecTeamTimeDez=('+nSecTeamTimeDez+')');
//
//	if (nSecTeamTimeDez.indexOf(':', 0) > -1)						// Zeit mit . getrennt
//	{
//		Zeit = nTime.split(':');									// Zeit zerlegen
//		Zeit[0] = parseInt(Zeit[0], 10);							// Stunde erzeugen
//		Zeit[1] = parseInt(Zeit[1], 10);							// Minute erzeugen
//	}
//	else
//		nSecTeamHours = nSecTeamTimeDez;
//
//	//alert('nSecTeamHours=('+nSecTeamHours+')');
//	return nSecTeamHours;
//} // CheckTeamTime()
//

//
//function DeleteTotalRow(sRowName)
//{
////	var sRowName 	= 'RowPmscName['+nId+']';
//	var TbRow = window.opener.document.getElementById(sRowName);
//	TbRow.parentNode.removeChild(TbRow);
//} // DeleteContractedInputRow()
//
//
//function getStyleValue (element, cssProperty) 
//{
//  var value = '';
////  if (window.getComputedStyle) 
////  {
////      value = getComputedStyle(element, null)[cssProperty];
////  } 
////  else 
//  if (element.currentStyle) 
//  {
//      value = element.currentStyle[cssProperty];
//  }
//  return value;
//} // getStyleValue()
//
//
//function NextField(sNextField, sInvLabel)
//{
//	//alert('sNextField=('+sNextField+')');
//	if (sNextField == '')
//	{
//		if (sInvLabel != 'SecTeam')
//		{
//			sFieldId = sInvLabel+'Lumpsum';
//			document.getElementById(sFieldId).focus();
//		}
//	}
//	else
//		document.getElementById(sNextField).focus();
//} // NextField()
//
//
//function PricingField(sFieldName)
//{
//	var sCelName 			= 'SecTeamPlus';						// Cell ID
//
//	var sFieldNameText 		= sFieldName+'Leader[]';				// Field ID Leader
//	var sFieldNameSteps 	= sFieldName+'Members[]';				// Field ID Members
//	var sFieldNameAmount 	= sFieldName+'Time[]';					// Field ID Time
//	var sFieldNameLeer	 	= sFieldName+'StandBy[]';				// Field ID StandBy
//
//	var VTb 		= document.getElementById('datentabelle2');		// Tabelle lokalisieren
//	var nLfdFeldNr	= nLfdSecTeamNr;								// Laufende Row zuweisen
//
//	var sRowName 	= 'Row'+sFieldName+'['+nLfdFeldNr+']';			// Row ID
//	//alert('sRowName=('+sRowName+')');
//
//	var VTbRow 		= VTb.insertRow(nLfdFeldNr);					// Row erzeugen
//	VTbRow.setAttribute('id', sRowName);							// Row ID festlegen
//
//	var VTbElement = document.createTextNode('');
//
//
////--------------------
//
////x = document.getElementById('SecTeamLeader[1]');
////if (window.getComputedStyle)
////	Size = window.getComputedStyle(x, "" ).getPropertyValue("font-size");
////else 
////	Size = getStyleValue(document.getElementById("SecTeamLeader[1]"), "fontSize");
////	
////alert('SizeSize=('+Size+')');
//
////--------------------
//
//	var VTbCell1 	= VTbRow.insertCell(0);							// Tab Zelle einfuegen
//	VTbCell1.style.border='0px solid';								// Zellenrahmen
//	VTbCell1.colSpan = 2;											// Colspan
////	VTbCell1.style.fontWeight='bold';								// Bold
//	VTbCell1.appendChild(VTbElement);								// Element anlegen
//
//	var VTbElement = document.createTextNode('Team leader / per hour');
//
//	var VTbCell1 	= VTbRow.insertCell(1);							// Tab Zelle einfuegen
//	VTbCell1.style.border='0px solid';								// Zellenrahmen
//	VTbCell1.colSpan = 3;											// Colspan
////	VTbCell1.style.fontWeight='bold';								// Bold
//	VTbCell1.appendChild(VTbElement);								// Element anlegen
//
//
//
//
////	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
////	VTbElement.setAttribute('name', sFieldNameText);				// Input Feld Name
////	VTbElement.setAttribute('id', sFieldNameText);					// Input Feld ID
//////	VTbElement.style.width='450px';									// Spaltenbreite
////	
////	var VTbCell1 	= VTbRow.insertCell(0);							// Tab Zelle einfuegen
////	VTbCell1.style.border='0px solid';								// Zellenrahmen
////	VTbCell1.colSpan = 3;											// Colspan
////	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
////	VTbCell1.appendChild(VTbElement);								// Element anlegen
////
////	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
////	VTbElement.setAttribute('name', sFieldNameSteps);				// Input Feld Name
////	VTbElement.setAttribute('id', sFieldNameSteps);					// Input Feld ID
////	
////	var VTbCell1 	= VTbRow.insertCell(1);							// Tab Zelle einfuegen
////	VTbCell1.style.border='0px solid';								// Zellenrahmen
////	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
////	VTbCell1.appendChild(VTbElement);								// Element anlegen
////
////	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
////	VTbElement.setAttribute('name', sFieldNameAmount);				// Input Feld Name
////	VTbElement.setAttribute('id', sFieldNameAmount);				// Input Feld ID
////	VTbElement.style.textAlign='right';								// Rechtsbuendig
////	VTbElement.style.width='80px';									// Spaltenbreite
////
////	var VTbCell1 	= VTbRow.insertCell(2);							// Tab Zelle einfuegen
////	VTbCell1.style.border='0px solid';								// Zellenrahmen
////	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
////	VTbCell1.appendChild(VTbElement);								// Element anlegen
////
////	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
////	VTbElement.setAttribute('name', sFieldNameLeer);				// Input Feld Name
////	VTbElement.setAttribute('id', sFieldNameLeer);					// Input Feld ID
////
////	var VTbCell1 	= VTbRow.insertCell(3);							// Tab Zelle einfuegen
////	VTbCell1.style.border='0px solid';								// Zellenrahmen
////	VTbCell1.style.visibility='hidden';								// Verdeckt
////	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
////	VTbCell1.appendChild(VTbElement);								// Element anlegen
////
////	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
////	VTbElement.setAttribute('name', sFieldNameLeer);				// Input Feld Name
////	VTbElement.setAttribute('id', sFieldNameLeer);					// Input Feld ID
////
////	var VTbCell1 	= VTbRow.insertCell(4);							// Tab Zelle einfuegen
////	VTbCell1.style.border='0px solid';								// Zellenrahmen
////	VTbCell1.style.visibility='hidden';								// Verdeckt
////	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
////	VTbCell1.appendChild(VTbElement);								// Element anlegen
//	nLfdFeldNr++;													// Laufende Zeile erhoehen
//	nLfdSecTeamNr = nLfdFeldNr;
//} // PricingField()
//
//
//function xPricingField(sFieldName)
//{
////alert('sFieldName=('+sFieldName+')');
////	var sRowName 			= 'RowPricing';							// Row ID
//	var sCelName 			= 'CelPricing';							// Cell ID
//	var sCelTotal 			= 'CelTotal';							// Cell ID
//
//	var sFieldNameText 		= sFieldName+'Text[]';					// Field ID Text
//	var sFieldNameSteps 	= sFieldName+'Steps[]';					// Field ID Steps
//	var sFieldNameAmount 	= sFieldName+'Amount[]';				// Field ID Amount
//	var sFieldNameLeer	 	= sFieldName+'Leer[]';					// Field ID Leer
//	var sFieldTotal		 	= sFieldName+'Total[]';					// Field ID Leer
//
//	switch (sFieldName)
//	{
//		case 'Demobili':
//			var VTb 		= document.getElementById('Demobilisation');		// Tabelle lokalisieren
//			var nLfdFeldNr	= nLfdDemobiliNr;									// Laufende Row zuweisen
//			break;
//
//		case 'Mobili':
//			var VTb 		= document.getElementById('Mobilisation');			// Tabelle lokalisieren
//			var nLfdFeldNr	= nLfdMobiliNr;										// Laufende Row zuweisen
//			break;
//
//		case 'OtherCo':
//			var VTb 		= document.getElementById('OtherCosts');			// Tabelle lokalisieren
//			var nLfdFeldNr	= nLfdOtherCoNr;									// Laufende Row zuweisen
//			break;
//
//		case 'Pab':
//			var VTb 		= document.getElementById('PortAgencyBoarding');	// Tabelle lokalisieren
//			var nLfdFeldNr	= nLfdPabNr;										// Laufende Row zuweisen
//			break;
//
//		case 'Pado':
//			var VTb 		= document.getElementById('PortAgencyDropOff');		// Tabelle lokalisieren
//			var nLfdFeldNr	= nLfdPadoNr;										// Laufende Row zuweisen
//			break;
//
//		case 'SecTeam':
//			var VTb 		= document.getElementById('SecurityTeam');			// Tabelle lokalisieren
//			var nLfdFeldNr	= nLfdSecTeamNr;									// Laufende Row zuweisen
//			break;
//
//	} // switch
//
//	var sRowName 	= 'Row'+sFieldName+'['+nLfdFeldNr+']';			// Row ID
//	//alert('sRowName=('+sRowName+')');
//
//	var VTbRow 		= VTb.insertRow(nLfdFeldNr);					// Row erzeugen
//	VTbRow.setAttribute('id', sRowName);							// Row ID festlegen
//
//	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
//	VTbElement.setAttribute('name', sFieldNameText);				// Input Feld Name
//	VTbElement.setAttribute('id', sFieldNameText);					// Input Feld ID
//	VTbElement.style.width='450px';									// Spaltenbreite
//	
//	var VTbCell1 	= VTbRow.insertCell(0);							// Tab Zelle einfuegen
//	VTbCell1.style.border='0px solid';								// Zellenrahmen
//	VTbCell1.colSpan = 3;											// Colspan
//	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
//	VTbCell1.appendChild(VTbElement);								// Element anlegen
//
//	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
//	VTbElement.setAttribute('name', sFieldNameSteps);				// Input Feld Name
//	VTbElement.setAttribute('id', sFieldNameSteps);					// Input Feld ID
//	
//	var VTbCell1 	= VTbRow.insertCell(1);							// Tab Zelle einfuegen
//	VTbCell1.style.border='0px solid';								// Zellenrahmen
//	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
//	VTbCell1.appendChild(VTbElement);								// Element anlegen
//
//	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
//	VTbElement.setAttribute('name', sFieldNameAmount);				// Input Feld Name
//	VTbElement.setAttribute('id', sFieldNameAmount);				// Input Feld ID
//	VTbElement.style.textAlign='right';								// Rechtsbuendig
//	VTbElement.style.width='80px';									// Spaltenbreite
//
//	var VTbCell1 	= VTbRow.insertCell(2);							// Tab Zelle einfuegen
//	VTbCell1.style.border='0px solid';								// Zellenrahmen
//	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
//	VTbCell1.appendChild(VTbElement);								// Element anlegen
//
//	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
//	VTbElement.setAttribute('name', sFieldNameLeer);				// Input Feld Name
//	VTbElement.setAttribute('id', sFieldNameLeer);					// Input Feld ID
//
//	var VTbCell1 	= VTbRow.insertCell(3);							// Tab Zelle einfuegen
//	VTbCell1.style.border='0px solid';								// Zellenrahmen
//	VTbCell1.style.visibility='hidden';								// Verdeckt
//	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
//	VTbCell1.appendChild(VTbElement);								// Element anlegen
//
//	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
//	VTbElement.setAttribute('name', sFieldNameLeer);				// Input Feld Name
//	VTbElement.setAttribute('id', sFieldNameLeer);					// Input Feld ID
//
//	var VTbCell1 	= VTbRow.insertCell(4);							// Tab Zelle einfuegen
//	VTbCell1.style.border='0px solid';								// Zellenrahmen
//	VTbCell1.style.visibility='hidden';								// Verdeckt
//	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
//	VTbCell1.appendChild(VTbElement);								// Element anlegen
//
//	nLfdFeldNr++;													// Laufende Zeile erhoehen
//
//
////---
////- Zeile Total
////---
//	var sRowName 	= 'Row'+sFieldName+'['+nLfdFeldNr+']';			// Row ID
//	if (nLfdFeldNr != 3)
//		DeleteTotalRow(sRowName);
//
//	var VTbRow 		= VTb.insertRow(nLfdFeldNr);					// Row erzeugen
//	VTbRow.setAttribute('id', sRowName);							// Row ID festlegen
//	var VTbElement = document.createTextNode('Total:');
//
//	var VTbCell1 	= VTbRow.insertCell(0);							// Tab Zelle einfuegen
//	VTbCell1.style.border='0px solid';								// Zellenrahmen
//	VTbCell1.colSpan = 3;											// Colspan
//	VTbCell1.style.fontWeight='bold';								// Bold
//	VTbCell1.appendChild(VTbElement);								// Element anlegen
//
//	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
//	VTbElement.setAttribute('name', sFieldNameLeer);				// Input Feld Name
//	VTbElement.setAttribute('id', sFieldNameLeer);					// Input Feld ID
//
//	var VTbCell1 	= VTbRow.insertCell(1);							// Tab Zelle einfuegen
//	VTbCell1.style.border='0px solid';								// Zellenrahmen
//	VTbCell1.colSpan = 2;											// Colspan
//	VTbCell1.style.visibility='hidden';								// Verdeckt
//	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
//	VTbCell1.appendChild(VTbElement);								// Element anlegen
//
//	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
//	VTbElement.setAttribute('name', sFieldNameLeer);				// Input Feld Name
//	VTbElement.setAttribute('id', sFieldNameLeer);					// Input Feld ID
//	VTbElement.style.fontWeight='bold';								// Bold
//	VTbElement.style.textAlign = 'right';							// Rechtsbuendig
//
//	var VTbCell1 	= VTbRow.insertCell(2);							// Tab Zelle einfuegen
//	VTbCell1.style.border='0px solid';								// Zellenrahmen
////	VTbCell1.style.visibility='hidden';								// Verdeckt
//	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
//	VTbCell1.appendChild(VTbElement);								// Element anlegen
//
//	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
//	VTbElement.setAttribute('name', sFieldNameLeer);				// Input Feld Name
//	VTbElement.setAttribute('id', sFieldNameLeer);					// Input Feld ID
//
//	var VTbCell1 	= VTbRow.insertCell(3);							// Tab Zelle einfuegen
//	VTbCell1.style.border='0px solid';								// Zellenrahmen
//	VTbCell1.style.visibility='hidden';								// Verdeckt
//	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
//	VTbCell1.appendChild(VTbElement);								// Element anlegen
//
//	switch (sFieldName)
//	{
//		case 'Demobili':
//			nLfdDemobiliNr = nLfdFeldNr;
//			break;
//
//		case 'Mobili':
//			nLfdMobiliNr = nLfdFeldNr;
//			break;
//
//		case 'OtherCo':
//			nLfdOtherCoNr = nLfdFeldNr;
//			break;
//
//		case 'Pab':
//			nLfdPabNr = nLfdFeldNr;
//			break;
//
//		case 'Pado':
//			nLfdPadoNr = nLfdFeldNr;
//			break;
//
//		case 'SecTeam':
//			nLfdSecTeamNr = nLfdFeldNr;
//			break;
//	} // switch
//
//} // xPricingField()
//
//
//function SetOldSum(Dieses, sInvLabel)
//{
//	//alert('SetOldSum: sInvLabel=('+sInvLabel+')');
//
//	var nFixCost = GetDocumentValueById('FixCost', 1);				// Festpreis einlesen
//	if (nFixCost > 0)												// Wenn Festpreis
//		return;														// zurueck
//
//	if ((Dieses.id == 'SecTeamStandByLeaderUsd24') ||
//		(Dieses.id == 'SecTeamStandByMemberUsd24'))
//		var sSumId = sInvLabel+'StandBySum';
//	else
//		var sSumId = sInvLabel+'Sum';
//
//	switch (sInvLabel)
//	{
//		case 'Mobili':
//			nOldMobiliSum = InZahl(document.getElementById(sSumId).value);
//			break;
//
//		case 'Demobili':
//			nOldDemobiliSum = InZahl(document.getElementById(sSumId).value);
//			break;
//
//		case 'Other':
//			nOldOtherSum = InZahl(document.getElementById(sSumId).value);
//			break;
//
//		default:
//			nOldValue = InZahl(document.getElementById(sSumId).value);
//			break;
//	} // switch
//} // SetOldSum()
//
//
//function SetOldValue(Dieses)
//{
//	//alert('SetOldValue - Dieses.id=('+Dieses.id+')');
//
//	var nFixCost = GetDocumentValueById('FixCost', 1);				// Festpreis einlesen
//	if (nFixCost > 0)												// Wenn Festpreis
//	{
//		alert('Not possible. Lumpsum Aggrement has amount!');	// Hinweis ausgeben
//		return;													// zurueck
//	}
//
//	if ((Dieses.id == 'SecTeamLeaderUsd24') ||
//		(Dieses.id == 'SecTeamMembersUsd24') ||
//		(Dieses.id == 'SecTeamTimeDez') ||
//		(Dieses.id == 'SecTeamLeaderUsd24Anz') ||
//		(Dieses.id == 'SecTeamMembersUsd24Anz'))
//	{
//		nSecTeamLeaderAnz	= GetDocumentValueById('SecTeamLeaderUsd24Anz', 1);		// Anz Team Leader Wert auslesen
//		nSecTeamMembersAnz	= GetDocumentValueById('SecTeamMembersUsd24Anz', 1);	// Anz Team Members Wert auslesen
//		nSecTeamMemberUsd24 = GetDocumentValueById('SecTeamMembersUsd24', 1);		// Team Member Wert auslesen
//		nSecTeamLeaderUsd24	= GetDocumentValueById('SecTeamLeaderUsd24', 1);		// Team Leader Wert auslesen
//		nSecTeamHours		= GetDocumentValueById('SecTeamTimeDez', 0);			// Team Time auslesen
////		nSecTeamTimeDez		= GetDocumentValueById('SecTeamTimeDez', 1);			// Team Time auslesen
////		nSecTeamHours 		= CheckTeamTime(nSecTeamTimeDez);
//
//		var nSecTeamUsdMember = 0;
//		var nSecTeamUsdLeader = 0;
//
//		if ((nSecTeamMemberUsd24 > 0) && (nSecTeamHours > 0))
//		{
//			nSecTeamUsdMember = nSecTeamMemberUsd24 / 24;
//		}
//
//		if ((nSecTeamLeaderUsd24 > 0) && (nSecTeamHours > 0))
//		{
//			nSecTeamUsdLeader = nSecTeamLeaderUsd24 / 24;
//		}
//
//		nWert = (nSecTeamLeaderAnz * (nSecTeamUsdLeader * nSecTeamHours)) + (nSecTeamMembersAnz * (nSecTeamUsdMember * nSecTeamHours));
////		nWert = (nSecTeamUsdLeader * nSecTeamHours) + (nSecTeamUsdMember * nSecTeamHours);
////		nWert = (nSecTeamLeader * nSecTeamHours) + (nSecTeamMember * nSecTeamHours);
//		nOldValue = nWert;
//	}
//	else if ((Dieses.id == 'SecTeamStandByLeaderUsd24') ||
//			 (Dieses.id == 'SecTeamStandByMemberUsd24') ||
//			 (Dieses.id == 'SecTeamStandByTimeDez'))
//	{
//
//		nSecTeamLeaderAnz			= GetDocumentValueById('SecTeamLeaderUsd24Anz', 1);		// Anz Team Leader Wert auslesen
//		nSecTeamMembersAnz			= GetDocumentValueById('SecTeamMembersUsd24Anz', 1);	// Anz Team Members Wert auslesen
//		nSecTeamStandByLeaderUsd24	= GetDocumentValueById('SecTeamStandByLeaderUsd24', 1);		// Team Member Wert auslesen
//		nSecTeamStandByMemberUsd24	= GetDocumentValueById('SecTeamStandByMemberUsd24', 1);		// Team Leader Wert auslesen
//		nSecTeamStandByHours		= GetDocumentValueById('SecTeamStandByTimeDez', 0);		// Team Time auslesen
//
//		var nSecTeamStandByMember = 0;
//		var nSecTeamStandByLeader = 0;
//
//		if ((nSecTeamStandByMemberUsd24 > 0) && (nSecTeamStandByHours > 0))
//		{
//			nSecTeamStandByMember = nSecTeamStandByMemberUsd24 / 24;
//		}
//
//		if ((nSecTeamStandByLeaderUsd24 > 0) && (nSecTeamStandByHours > 0))
//		{
//			nSecTeamStandByLeader = nSecTeamStandByLeaderUsd24 / 24;
//		}
//
//		nWert = (nSecTeamLeaderAnz * (nSecTeamStandByLeader * nSecTeamStandByHours)) + (nSecTeamMembersAnz * (nSecTeamStandByMember * nSecTeamStandByHours));
//		nOldValue = nWert;
//	}
//	else
//	{
//		nOldValue = InZahl(Dieses.value);
//	}
//} // SetOldValue()
//

//function SumAmount(Dieses, sInvLabel)
//{
//	//alert('im SumAmount');
//
//	var nWrong = 0;
//	var nValue = Dieses.value;
//	var nId    = Dieses.id;
//	var nWert  = 0;
//
//	//alert('nOldValue=('+nOldValue+')');
//	//alert('nId=('+nId+')');
//
//	if ((nId == 'SecTeamLeaderUsd24') ||
//		(nId == 'SecTeamMembersUsd24') ||
//		(nId == 'SecTeamTimeDez') ||
//		(nId == 'SecTeamLeaderUsd24Anz') ||
//		(nId == 'SecTeamMembersUsd24Anz'))
//	{
//		if (CheckNumeric(nValue, nId, true) == false)
//			nWrong = 1;
//
//		nSecTeamLeaderAnz	= GetDocumentValueById('SecTeamLeaderUsd24Anz', 1);		// Anz Team Leader Wert auslesen
//		nSecTeamMembersAnz	= GetDocumentValueById('SecTeamMembersUsd24Anz', 1);	// Anz Team Members Wert auslesen
//		nSecTeamMemberUsd24	= GetDocumentValueById('SecTeamMembersUsd24', 1);		// Team Member Wert auslesen
//		nSecTeamLeaderUsd24	= GetDocumentValueById('SecTeamLeaderUsd24', 1);		// Team Leader Wert auslesen
//		nSecTeamHours		= GetDocumentValueById('SecTeamTimeDez', 0);			// Team Time auslesen
//		//alert('nSecTeamLeaderUsd24=('+nSecTeamLeaderUsd24+'), nSecTeamMemberUsd24=('+nSecTeamMemberUsd24+'), nSecTeamHours=('+nSecTeamHours+')');
//
//		var nSecTeamUsdMember = 0;
//		var nSecTeamUsdLeader = 0;
//
//		if ((nSecTeamMemberUsd24 > 0) && (nSecTeamHours > 0))
//		{
//			nSecTeamUsdMember = nSecTeamMemberUsd24 / 24;
//			//alert('nSecTeamUsdMember=('+nSecTeamUsdMember+')');
//		}
//
//		if ((nSecTeamLeaderUsd24 > 0) && (nSecTeamHours > 0))
//		{
//			nSecTeamUsdLeader = nSecTeamLeaderUsd24 / 24;
//			//alert('nSecTeamUsdLeader=('+nSecTeamUsdLeader+')');
//		}
//
//		//alert('nSecTeamHours=('+nSecTeamHours+')');
//
//		nWert = (nSecTeamLeaderAnz * (nSecTeamUsdLeader * nSecTeamHours)) + (nSecTeamMembersAnz * (nSecTeamUsdMember * nSecTeamHours));
//	}
//	else
//	{
//		if ((nId == 'SecTeamStandByLeaderUsd24') ||
//			(nId == 'SecTeamStandByMemberUsd24') ||
//			(nId == 'SecTeamStandByTime'))
//		{
//			if (CheckNumeric(nValue, nId, true) == false)
//				nWrong = 1;
//
//			nSecTeamLeaderAnz			= GetDocumentValueById('SecTeamLeaderUsd24Anz', 1);		// Anz Team Leader Wert auslesen
//			nSecTeamMembersAnz			= GetDocumentValueById('SecTeamMembersUsd24Anz', 1);	// Anz Team Members Wert auslesen
//			nSecTeamStandByLeaderUsd24	= GetDocumentValueById('SecTeamStandByLeaderUsd24', 1);		// Team Member Wert auslesen
//			nSecTeamStandByMemberUsd24	= GetDocumentValueById('SecTeamStandByMemberUsd24', 1);		// Team Leader Wert auslesen
//			nSecTeamStandByHours		= GetDocumentValueById('SecTeamStandByTimeDez', 0);		// Team Time auslesen
//
//			var nSecTeamStandByMember = 0;
//			var nSecTeamStandByLeader = 0;
//
//			if ((nSecTeamStandByMemberUsd24 > 0) && (nSecTeamStandByHours > 0))
//			{
//				nSecTeamStandByMember = nSecTeamStandByMemberUsd24 / 24;
//				//alert('nSecTeamStandByMember=('+nSecTeamStandByMember+')');
//			}
//
//			if ((nSecTeamStandByLeaderUsd24 > 0) && (nSecTeamStandByHours > 0))
//			{
//				nSecTeamStandByLeader = nSecTeamStandByLeaderUsd24 / 24;
//				//alert('nSecTeamStandByLeader=('+nSecTeamStandByLeader+')');
//			}
//
//			//alert('nSecTeamStandByHours=('+nSecTeamStandByHours+')');
//
//			nWert = (nSecTeamLeaderAnz * (nSecTeamStandByLeader * nSecTeamStandByHours)) + (nSecTeamMembersAnz * (nSecTeamStandByMember * nSecTeamStandByHours));
//		}
//		else
//		{
//			if (CheckNumeric(nValue, nId, true) == false)
//				nWrong = 1;
//			else
//				var nWert = InZahl(nValue);
//		}
//	}
//	//alert('nWert=('+nWert+')');
//
//	if ((nId == 'SecTeamStandByLeaderUsd24') ||
//		(nId == 'SecTeamStandByMemberUsd24'))
//		var sSumId = sInvLabel+'StandBySum';
//	else
//		var sSumId = sInvLabel+'Sum';
//
//	//alert('SumAmount - Dieses id=('+Dieses.id+'), Dieses Value=('+Dieses.value+'), sInvLabel=('+sInvLabel+'), sSumId=('+sSumId+')');
//
//	var nSumme 		= GetDocumentValueById(sSumId, 1);
//	var nGrandTotal = GetDocumentValueById('GrandTotal', 1);
//
//	//alert('1 nOldValue=('+nOldValue+'), nWert=('+nWert+'), nSumme=('+nSumme+'), nGrandTotal=('+nGrandTotal+'), nWrong=('+nWrong+')');
//
//	if ((nOldValue > 0) && (nSumme > 0))
//	{
//		nSumme = nSumme - nOldValue;
//		nGrandTotal = nGrandTotal - nOldValue;
//		//alert('2 nOldValue=('+nOldValue+'), nWert=('+nWert+'), nSumme=('+nSumme+'), nGrandTotal=('+nGrandTotal+'), nWrong=('+nWrong+')');
//	}
//
//	if (nWrong == 0)
//	{
//		nGrandTotal = nGrandTotal - nSumme;
//		nSumme 		= nSumme + nWert;
//		nGrandTotal = nGrandTotal + nSumme;
//
//		nWert	= nWert.toFixed(2);
//		nWert	= number_format(nWert, 2, ',', '.');
//	}
//
//	nSumme	= nSumme.toFixed(2);
//	nSumme	= number_format(nSumme, 2, ',', '.');
//	nGrandTotal	= nGrandTotal.toFixed(2);
//	nGrandTotal	= number_format(nGrandTotal, 2, ',', '.');
//
//	if (nWrong == 0)
//		nValue = nWert;
//
//	if ((nId == 'SecTeamLeaderUsd24Anz') ||
//		(nId == 'SecTeamMembersUsd24Anz'))
//	{
//		nMyAmount = GetDocumentValueById(Dieses.id, 1);
//	}
//	else
//	{
//		nMyAmount = GetDocumentValueById(Dieses.id, 1);
//		nMyAmount = nMyAmount.toFixed(2);
//		nMyAmount = number_format(nMyAmount, 2, ',', '.');
//	}
//	document.getElementById(Dieses.id).value = nMyAmount;
//
//	document.getElementById(sSumId).value = nSumme;
//	document.getElementById('GrandTotal').value = nGrandTotal;
//} // SumAmount()
//
//
//function SumAmountExpected(Dieses, sInvLabel)
//{
//	var nSumme = 0;
//
//	var aJson = new Array(); 
//	aJson = js_html_entity_decode(aInvLabel, 0);
//	aTemp = aJson.split(',');
//
//	for (i = 0; i < aTemp.length; i++)
//	{
//		//alert('aTemp[i]=('+aTemp[i]+')');
//		if (aTemp[i] != 'SecTeam')
//		{
//			var sSumId = aTemp[i]+'Lumpsum';
//			//alert('sSumId=('+sSumId+')');
//			nSumme += GetDocumentValueById(sSumId, 1);
//		}
//	} // for
//
//	nSumme	= nSumme.toFixed(2);
//	nSumme	= number_format(nSumme, 2, ',', '.');
//	document.getElementById('GrandTotalExpected').value = nSumme;
//} //SumAmountExpected()
//
//function CalcGrandTotalWithSum()
//{
//	var nGrandTotal = 0;
//
//	var nSumSecTeam 		= GetDocumentValueById('SecTeamSum', 1);
//	var nSumSecTeamStandBy	= GetDocumentValueById('SecTeamStandBySum', 1);
//	var	nSumMobili = GetDocumentValueById('MobiliSum', 1);
//	var	nSumDemobili = GetDocumentValueById('DemobiliSum', 1);
//	var	nSumOther = GetDocumentValueById('OtherSum', 1);
//
//	nSum = nSumSecTeam + nSumSecTeamStandBy + nSumMobili + nSumDemobili + nSumOther;
//	nGrandTotal = nSum;
//
//	alert('CalcGrandTotalWithSum: nSumSecTeam=('+nSumSecTeam+'), nSumSecTeamStandBy=('+nSumSecTeamStandBy+'), nSumMobili=('+nSumMobili+'), nSumDemobili=('+nSumDemobili+'), nSumOther=('+nSumOther+'), nSum=('+nSum+')');
//
//	nGrandTotal = nGrandTotal.toFixed(2);
//	nGrandTotal = number_format(nGrandTotal, 2, ',', '.');
//	document.getElementById('GrandTotal').value = nGrandTotal;
//} // CalcGrandTotalWithSum()
