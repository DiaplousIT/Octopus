
/*
	CalcSecTeam();
	CalcGrandTotal();
	CheckNumeric();
	CheckOtherCostText();
	CheckInvoice();
	CheckTaxFree();
	CheckTerm();
	CheckUp2Days();
	CloseInvPartFields();
	ComputeFinalAdd();
	ComputeTax();
	ComputeTeamLumsum();
FinalInvoiceAddEdit();
	FinalInvoiceAddPrint();
FinalInvoiceAddSave();
FinalInvoiceAddUnload();
	DelInvPartFields();
	DisableField();
	GetInvPartSum();
	SetAmount();
	SetLumpsum();
	SetTaxFree();
	SumFixCost();
	SumInvPart();
	TeamDayInfo();
	ViewTerms();
*/


	function CalcSecTeam(nId, nVal, sInvLabel)
	{
		//alert('im CalcSecTeam - sInvLabel=('+sInvLabel+')');
	
		var nWrong = 0;
		var nValue = ''; //Dieses.value;
		var nWert  = 0;
		var nSumme = 0;
		var bFixCost = false;
	
		nValue = nVal;
	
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
	

function CalcGrandTotal(bWithTrOther)
{
	var bWithTrOther = (bWithTrOther == null) ? false : bWithTrOther;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
	var nTotal  	 = 0;
	var nGrandTotal  = 0;

	var nSumSecTeam 		= GetDocumentValueById('SecTeamSum', 1);
	var nSumSecTeamStandBy	= GetDocumentValueById('SecTeamStandBySum', 1);
	var nSecTeamLumpSum		= GetDocumentValueById('SecTeamLumpSum', 1);
	var nFinalAddSum1		= GetDocumentValueById('FinalAddSum1', 1);
	var nPaidSo 			= GetDocumentValueById('PaidSo', 1);

	var nSumMobili			= GetInvPartSum('Mobili');
	if (nSumMobili == 0)
		nSumMobili = GetDocumentValueById('MobiliSum', 1);

	nSumDemobili		= GetInvPartSum('Demobili');
	if (nSumDemobili == 0)
		nSumDemobili = GetDocumentValueById('DemobiliSum', 1);

	nSumOther			= GetInvPartSum('Other');
	if (nSumOther == 0)
		nSumOther = GetDocumentValueById('OtherSum', 1);

	nSumTrOther			= GetInvPartSum('TrOther', bWithTrOther);
	if (nSumTrOther == 0)
		nSumTrOther = GetDocumentValueById('TrOtherSum', 1);

	if (bWithTrOther == true)
	{
		//alert('CalcGrandTotal: nFinalAddSum1=('+nFinalAddSum1+')');
//			if (nSecTeamLumpSum > 0)
//				nSum = nSecTeamLumpSum + nSumMobili + nSumDemobili + nSumOther + nSumTrOther + nFinalAddSum1;
//			else
//				nSum = nSumSecTeam + nSumSecTeamStandBy + nSumMobili + nSumDemobili + nSumOther + nSumTrOther + nFinalAddSum1;
		nSum = nSumSecTeam + nSumSecTeamStandBy + nSecTeamLumpSum + nSumMobili + nSumDemobili + nSumOther + nSumTrOther + nFinalAddSum1;

		nSumTrOtherView = nSumTrOther;
		nSumTrOtherView = nSumTrOtherView.toFixed(2);
		nSumTrOtherView = number_format(nSumTrOtherView, 2, ',', '.');
		document.getElementById('TrOtherSum').value = nSumTrOtherView;
	}
	else
		nSum = nSumSecTeam + nSumSecTeamStandBy + nSecTeamLumpSum + nSumMobili + nSumDemobili + nSumOther + nSumTrOther + nFinalAddSum1;
//			nSum = nSumSecTeam + nSumSecTeamStandBy + nSumMobili + nSumDemobili + nSumOther + nSumTrOther + nFinalAddSum1;

	nTotal = nSum;
	nGrandTotal = nTotal - nPaidSo,

	//alert('CalcGrandTotal: nSumSecTeam=('+nSumSecTeam+'), nSumSecTeamStandBy=('+nSumSecTeamStandBy+'), nSecTeamLumpSum=('+nSecTeamLumpSum+'), nSumMobili=('+nSumMobili+'), nSumDemobili=('+nSumDemobili+'), nSumOther=('+nSumOther+'), nSumTrOther=('+nSumTrOther+'), nFinalAddSum1=('+nFinalAddSum1+'), nSum=('+nSum+')');

	nTotal = nTotal.toFixed(2);
	nTotal = number_format(nTotal, 2, ',', '.');
	//alert('CalcGrandTotal: nTotal=('+nTotal+')');
	document.getElementById('Total').value = nTotal;

	nGrandTotal = nGrandTotal.toFixed(2);
	nGrandTotal = number_format(nGrandTotal, 2, ',', '.');
	//alert('CalcGrandTotal: nTotal=('+nTotal+')');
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
	
			if (sInvLabel == 'TrOther')
				document.getElementById('TrOtherSum').value = 0.00;
			else
				document.getElementById('OtherSum').value = 0.00;
			
			CalcGrandTotal();
			ComputeTax('');
		}
	} // CheckOtherCostText()
	
	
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
		//alert('nFixCost=('+nFixCost+')');
	
		if (nFixCost > 0)
		{
			var sSecTeamPriceUp2Days		= GetDocumentValueById('SecTeamPriceUp2Days', 0);
			if (sSecTeamPriceUp2Days == '')
			{
				alert('Missing: Team prices are valid up to days');
				return false;
			}
				
			var sSecTeamLeaderUsd24Anz		= GetDocumentValueById('SecTeamLeaderUsd24Anz', 0);
			var sSecTeamLeaderUsd24			= GetDocumentValueById('SecTeamLeaderUsd24', 0);
			var sSecTeamMembersUsd24Anz		= GetDocumentValueById('SecTeamMembersUsd24Anz', 0);
			var sSecTeamMembersUsd24		= GetDocumentValueById('SecTeamMembersUsd24', 0);
			var sSecTeamStandByLeaderUsd24	= GetDocumentValueById('SecTeamStandByLeaderUsd24', 0);
			var sSecTeamStandByMemberUsd24	= GetDocumentValueById('SecTeamStandByMemberUsd24', 0);
	
			//alert('sSecTeamLeaderUsd24Anz=('+sSecTeamLeaderUsd24Anz+'), sSecTeamLeaderUsd24=('+sSecTeamLeaderUsd24+'), sSecTeamMembersUsd24Anz=('+sSecTeamMembersUsd24Anz+'), sSecTeamMembersUsd24Anz=('+sSecTeamMembersUsd24Anz+'), sSecTeamStandByLeaderUsd24=('+sSecTeamStandByLeaderUsd24+'), sSecTeamStandByMemberUsd24=('+sSecTeamStandByMemberUsd24+')');
			if ((sSecTeamLeaderUsd24Anz == '') ||
				(sSecTeamLeaderUsd24 == '') ||
				(sSecTeamMembersUsd24Anz == '') ||
				(sSecTeamMembersUsd24 == '') ||
				(sSecTeamStandByLeaderUsd24 == '') ||
				(sSecTeamStandByMemberUsd24 == ''))
			{
				alert('Please insert Team Cost for additional days');
				return false;
			}
		}
	
		return true;
	} // CheckInvoice()
	
	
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
	
	
	function CheckUp2Days(Dieses)
	{
		//alert('CheckUp2Days: value=('+Dieses.value+')');
	
		if (CheckNumeric(Dieses.value, Dieses.id, true) == true)
		{
			var nAnz = GetDocumentValueById(Dieses.id, 1);
			//alert('CheckUp2Days: nAnz=('+nAnz+')');
	
	//		for (var i = 1; i <= 6; i++)
	//		{
	//			var sTextFieldName = 'TrOther'+i+'Text';
	//			var sAnzFieldName  = 'TrOtherEach'+i;
	//			//alert('CheckUp2Days: sTextFieldName=('+sTextFieldName+'), sAnzFieldName=('+sAnzFieldName+')');
	//
	//			if (nAnz > 0)
	//			{
	//				DisableField(sTextFieldName, false);
	//				DisableField(sAnzFieldName, false);
	//			}
	//			else
	//			{
	//				document.getElementById(sTextFieldName).value = '';
	//				document.getElementById(sAnzFieldName).value = '';
	//				DisableField(sTextFieldName, true);
	//				DisableField(sAnzFieldName, true);
	//			}
	//		} // for
		}
		else
		{
			document.getElementById(Dieses.id).value = 0;
			CheckUp2Days(Dieses);
		}
	} // CheckUp2Days()
	
	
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
	
			case 'TrOther':
				aArrName = aTrOtherPart;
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
	
	
	function ComputeFinalAdd(Dieses)
	{
		if (CheckNumeric(Dieses.value, Dieses.id, true) == true)
		{
			nMySum = InZahl(Dieses.value);
	
			//alert('nMySum=('+nMySum+')');
	
			nSum = nMySum.toFixed(2);									// Summe formatieren
			nSum = number_format(nSum, 2, ',', '.');					// Summe formatieren
			document.getElementById(Dieses.id).value = nSum;			// Summe einsetzen
		}
	
		CalcGrandTotal(true);											// Grand Total berechnen
		ComputeTax('', true);											// Tax berechnen
	} // ComputeFinalAdd()
	

function ComputeTax(nTax, bWithTrOther)
{
	var bWithTrOther = (bWithTrOther == null) ? false : bWithTrOther;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben

	//alert('ComputeTax: nTax=('+nTax+')');
	var nTaxDutySum = 0;
	var nPaidSo 	= GetDocumentValueById('PaidSo', 1);

	if (nTax == '')
		nTax = GetDocumentValueById('TaxDutyPercent', 1);

	//alert('ComputeTax: nTax=('+nTax+')');
	if (nTax > 0 && CheckTaxFree() == false)
		return;

	nSumFixCost		  = GetDocumentValueById('FixCost', 1);
	var nFinalAddSum1 = GetDocumentValueById('FinalAddSum1', 1);

//	if (nSumFixCost == 0)
//	{
		var nSumSecTeam 		= GetDocumentValueById('SecTeamSum', 1);
		var nSumSecTeamStandBy	= GetDocumentValueById('SecTeamStandBySum', 1);
		var nSecTeamLumpSum		= GetDocumentValueById('SecTeamLumpSum', 1);

		nSumMobili			= GetInvPartSum('Mobili');
		if (nSumMobili == 0)
			nSumMobili = GetDocumentValueById('MobiliSum', 1);

		nSumDemobili		= GetInvPartSum('Demobili');
		if (nSumDemobili == 0)
			nSumDemobili = GetDocumentValueById('DemobiliSum', 1);

		nSumOther			= GetInvPartSum('Other');
		if (nSumOther == 0)
			nSumOther = GetDocumentValueById('OtherSum', 1);

		nSumTrOther			= GetInvPartSum('TrOther', bWithTrOther);
		if (nSumTrOther == 0)
			nSumTrOther = GetDocumentValueById('TrOtherSum', 1);

		if (bWithTrOther == true)
		{
//			if (nSecTeamLumpSum > 0)
//				nSum = nSecTeamLumpSum + nSumMobili + nSumDemobili + nSumOther + nSumTrOther + nFinalAddSum1;
//			else
//				nSum = nSumSecTeam + nSumSecTeamStandBy + nSumMobili + nSumDemobili + nSumOther + nSumTrOther + nFinalAddSum1;
			nSum = nSumSecTeam + nSumSecTeamStandBy + nSecTeamLumpSum + nSumMobili + nSumDemobili + nSumOther + nSumTrOther + nFinalAddSum1;
		}
		else
			nSum = nSumSecTeam + nSumSecTeamStandBy + nSecTeamLumpSum + nSumMobili + nSumDemobili + nSumOther + nSumTrOther + nFinalAddSum1;
//		nSum = nSumSecTeam + nSumSecTeamStandBy + nSumMobili + nSumDemobili + nSumOther + nSumTrOther + nFinalAddSum1;
		//alert('ComputeTax: Tax=('+nTax+'), nSumSecTeam=('+nSumSecTeam+'), nSumSecTeamStandBy=('+nSumSecTeamStandBy+'), nSumMobili=('+nSumMobili+'), nSumDemobili=('+nSumDemobili+'), nSumOther=('+nSumOther+'), nSumTrOther=('+nSumTrOther+'), nFinalAddSum1=('+nFinalAddSum1+'), nSum=('+nSum+')');
//	}
//	else
//	{
//		nSumTrOther			= GetInvPartSum('TrOther', bWithTrOther);
//		if (nSumTrOther == 0)
//			nSumTrOther = GetDocumentValueById('TrOtherSum', 1);
//
//		nSum = nSumFixCost + nSumTrOther + nFinalAddSum1;
//		//alert('ComputeTax: Tax=('+nTax+'), nSumFixCost=('+nSumFixCost+'), nSum=('+nSum+')');
//	}


	nTaxDutySum = (nSum / 100) * nTax;
	nTotal = nSum + nTaxDutySum;
	nGrandTotal = nTotal - nPaidSo;

	sTaxDutySum = nTaxDutySum.toFixed(2);
	sTaxDutySum = number_format(sTaxDutySum, 2, ',', '.');
	sTotal 		= nTotal.toFixed(2);
	sTotal 		= number_format(sTotal, 2, ',', '.');
	sGrandTotal = nGrandTotal.toFixed(2);
	sGrandTotal = number_format(sGrandTotal, 2, ',', '.');

	document.getElementById('TaxDutySum').value = sTaxDutySum;
	document.getElementById('Total').value = sTotal;
	document.getElementById('GrandTotal').value = sGrandTotal;
} // ComputeTax()


function ComputeTeamLumsum()
{
	nSumFixCost	= GetDocumentValueById('FixCost', 1);
	//alert('nSumFixCost=('+nSumFixCost+')');

	if (nSumFixCost > 0)
	{
		var nNull = 0;
		nNull = nNull.toFixed(2);
		nNull = number_format(nNull, 2, ',', '.');

//		document.getElementById('SecTeamSum').value = nNull;		// Sec Team Summe einsetzen
//		document.getElementById('SecTeamStandBySum').value = nNull;	// Sec Team Standby Summe einsetzen

		nSumMobili = GetInvPartSum('Mobili');
		if (nSumMobili == 0)
			nSumMobili = GetDocumentValueById('MobiliSum', 1);

		nSumDemobili = GetInvPartSum('Demobili');
		if (nSumDemobili == 0)
			nSumDemobili = GetDocumentValueById('DemobiliSum', 1);

		nSumOther = GetInvPartSum('Other');
		if (nSumOther == 0)
			nSumOther = GetDocumentValueById('OtherSum', 1);

		nSumTrOther = GetInvPartSum('TrOther');
		if (nSumTrOther == 0)
			nSumTrOther = GetDocumentValueById('TrOtherSum', 1);

		nSum = nSumFixCost - (nSumMobili + nSumDemobili + nSumOther + nSumTrOther);
		//alert('ComputeTax: nSumFixCost=('+nSumFixCost+'), nSumMobili=('+nSumMobili+'), nSumDemobili=('+nSumDemobili+'), nSumOther=('+nSumOther+'), nSumTrOther=('+nSumTrOther+'), nSum=('+nSum+')');
	}
	else if (nSumFixCost == 0)
		nSum = 0;

	nSum = nSum.toFixed(2);
	nSum = number_format(nSum, 2, ',', '.');
	document.getElementById('SecTeamLumpSum').value = nSum;
	document.getElementById('SecTeamLumpSumSave').value = nSum;
} // ComputeTeamLumsum()


function ComputeTrOther(DiesesId, DiesesValue, sInvLabel, nInvPartKey)
{
	//alert('DiesesId=('+DiesesId+'), DiesesValue=('+DiesesValue+'), sInvLavel=('+sInvLabel+'), nInvPartKey=('+nInvPartKey+')');

	if (CheckNumeric(DiesesValue, DiesesId, true) == true)
	{
		nAnzahl = InZahl(DiesesValue);

		sWertFeld   = 'TrOtherEach'+nInvPartKey;
		sSumFeld	= sInvLabel+nInvPartKey;
		var nWert   = GetDocumentValueById(sWertFeld, 1);
		var nMySum  = nAnzahl * nWert;
		//alert('nAnzahl=('+nAnzahl+') * nWert=('+nWert+'), nMySum=('+nMySum+'), sWertFeld=('+sWertFeld+'), sSumFeld=('+sSumFeld+')');

		nSum = nMySum.toFixed(2);									// Summe formatieren
		nSum = number_format(nSum, 2, ',', '.');					// Summe formatieren
		document.getElementById(sSumFeld).value = nSum;				// Summe einsetzen

		SumInvPart(DiesesId, DiesesValue, sInvLabel, true);
		CalcGrandTotal(true);										// Grand Total berechnen
		ComputeTax('', true);										// Tax berechnen
	}
} // ComputeTrOther()


function FinalInvoiceAddEdit(nMenuID, nContractRefId, nList)
{
	document.data.action='FinalInvoiceAdd.php?B='+nMenuID+'&key='+nContractRefId+'&li='+nList+'&mode=edit';
	document.data.submit();
} // FinalInvoiceAddEdit()


function FinalInvoiceAddLock(nMenuID, nContractRefId, nList, nFinalInvoiceLocked, nFinalInvoiceId)
{
	//alert('nMenuID=('+nMenuID+'), nContractRefId=('+nContractRefId+'), nList=('+nList+'), nFinalInvoiceLocked=('+nFinalInvoiceLocked+'), nFinalInvoiceId=('+nFinalInvoiceId+')');

	var messagebox =	'Final Invoice will be locked, there are no further changes be possible!\n ' +
						'Do you really want to lock?';
	if (confirm(messagebox) == false)
		return;

	document.data.action='FinalInvoiceAdd.php?B='+nMenuID+'&key='+nContractRefId+'&li='+nList+'&i='+nFinalInvoiceId+'&mode=lock';
	document.data.submit();
} // FinalInvoiceAddLock()

	
function FinalInvoiceAddPrint(nMenuID, nContractRefId, nList)
{
	window.print();
//	document.data.action='FinalInvoiceAdd.php?B='+nMenuID+'&key='+nContractRefId+'&mode=print';
//	document.data.submit();
} // FinalInvoiceAddPrint()
	

function FinalInvoiceAddSave(nMenuID, nContractRefId, nList)
{
	if (CheckInvoice() == false)
		return;

	document.data.action='FinalInvoiceAdd.php?B='+nMenuID+'&key='+nContractRefId+'&li='+nList+'&mode=save';
	document.data.submit();

	sleep(100);

	if (bWithTimeSheet == false)
		window.opener.location.reload();
} // FinalInvoiceAddSave()


function FinalInvoiceAddUnload()
{
	window.close();
} // FinalInvoiceAddUnload()

	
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
				//alert('sFieldId=('+sFieldId+')');
				document.getElementById(sFieldId).value = '';
			}
		} // for
	} // DelInvPartFields()
	
	
	function DisableField(sId, bStatus)									// Feld deaktivieren / aktivieren
	{
		document.data.elements[sId].disabled = bStatus;
	} // DisableField()
	
	
	function GetInvPartSum(sInvLabel, bWithTrOther)
	{
		var bWithTrOther = (bWithTrOther == null) ? false : bWithTrOther;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
	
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
	
			case 'TrOther':
				if (bWithTrOther == true)
					aArrName = aTrOtherPart;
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
	
	
function SetLumpsum(Dieses, sInvLabel)
{
	//alert('SetLumpsum: Dieses.id=('+Dieses.id+', Dieses.value=('+Dieses.value+'), sInvLabel=('+sInvLabel+')');

	if (Dieses.id == 'SecTeamStandBySum')
		var sSumId = Dieses.id;
	else
		var sSumId = sInvLabel+'Sum';
	var nSumme = GetDocumentValueById(sSumId, 1);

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
	CalcGrandTotal();												// Grand Total berechnen
	ComputeTax('');													// Tax berechnen
//	ComputeTeamLumsum();											// Team Lumpsum berechnen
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
		var bRestoreTrOther	 = false;
		var bFixCost		 = false;
	
		var nPaidSo  = GetDocumentValueById('PaidSo', 1);
		var nFixCost = GetDocumentValueById('FixCost', 1);				// Festpreis einlesen
		if (nFixCost > 0)												// Wenn Festpreis
			bFixCost = true;
	
		//alert('SumFixCost: value=('+Dieses.value+'), sFeld=('+sFeld+')');
		if (CheckNumeric(Dieses.value, Dieses.id, true) == false)		// num Eingabe
			nWrong = 1;													// Fehler wenn nicht num
	
		nMyAmount = GetDocumentValueById(Dieses.id, 1);					// Festpreis aus Feld lesen
		var nTmpMyAmount = nMyAmount;									// Festpreis merken
	
		if (nMyAmount == 0)												// Festpreis groesser 0
			document.getElementById('Total').value = '';				// zunaechst Grand Total loeschen
	
	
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
	
		nSumTrOther			= GetInvPartSum('TrOther');
		if (nSumTrOther == 0)
			nSumTrOther 	= GetDocumentValueById('TrOtherSum', 1);
	
		nSum = nSumSecTeam + nSumSecTeamStandBy + nSumMobili + nSumDemobili + nSumOther + nSumTrOther;	// Summe errechnen
	
		nTotal 	  = nMyAmount;											// Summe -> Total
		nMyAmount = nMyAmount.toFixed(2);								// Summe formatieren
		nMyAmount = number_format(nMyAmount, 2, ',', '.');				// Summe formatieren
	
		nTotal	= nTotal.toFixed(2);									// Total formatieren
		nTotal	= number_format(nTotal, 2, ',', '.');					// Total formatieren
	
		nSumMobili = nSumMobili.toFixed(2);								// Summe formatieren
		nSumMobili = number_format(nSumMobili, 2, ',', '.');			// Summe formatieren
		nSumDemobili = nSumDemobili.toFixed(2);							// Summe formatieren
		nSumDemobili = number_format(nSumDemobili, 2, ',', '.');		// Summe formatieren
		nSumOther = nSumOther.toFixed(2);								// Summe formatieren
		nSumOther = number_format(nSumOther, 2, ',', '.');				// Summe formatieren
		nSumTrOther = nSumTrOther.toFixed(2);							// Summe formatieren
		nSumTrOther = number_format(nSumTrOther, 2, ',', '.');			// Summe formatieren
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
				document.getElementById('TrOtherSum').value = '';
	
				document.getElementById(Dieses.id).value = nMyAmount;
				document.getElementById('Total').value = nMyAmount;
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
			DisableField('SecTeamPriceUp2Days', false);					// Tagesfeld oeffnen
	
			document.getElementById('SecTeamSum').value = nSumSecTeam;					// Sec Team Summe einsetzen
			document.getElementById('SecTeamStandBySum').value = nSumSecTeamStandBy;	// Sec Team Standby Summe einsetzen
			document.getElementById('SecTeamSumSave').value = nSumSecTeam;					// Sec Team Summe einsetzen
			document.getElementById('SecTeamStandBySumSave').value = nSumSecTeamStandBy;	// Sec Team Standby Summe einsetzen
			document.getElementById('OtherSum').value = nSumOther;						// Other Summe einsetzen
			document.getElementById('TrOtherSum').value = nSumTrOther;					// Other Summe einsetzen
			document.getElementById('MobiliSum').value = nSumMobili;					// Mobili Summe einsetzen
			document.getElementById('DemobiliSum').value = nSumDemobili;				// Demobile Summe einsetzen
	
			document.getElementById(Dieses.id).value = nMyAmount;		// Betrag einsetzen
			document.getElementById('Total').value = nTotal;			// Total einsetzen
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
	
		ComputeTeamLumsum();											// Team Lumpsum berechnen
	
		CloseInvPartFields('Mobili', bDisable);							// Mobili Felder sperren/oeffnen
		CloseInvPartFields('Demobili', bDisable);						// Demobili Felder sperren/oeffnen
	} // SumFixCost()
	

function SumInvPart(nId, nValue, sInvLabel, bWithTrOther)
{
	var bWithTrOther = (bWithTrOther == null) ? false : bWithTrOther;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben

	var nNoText = false;

	//alert('SumInvPart: sInvLabel=('+sInvLabel+'), bWithTrOther=('+bWithTrOther+')');

	var sSumId = sInvLabel+'Sum';
	//alert('SumInvPart: sSumId=('+sSumId+')');
	//alert('SumInvPart: nOldSumValue=('+nOldSumValue+')');
	//alert('SumInvPart: nId=('+nId+')');


	if ((sInvLabel == 'Other') ||
		(sInvLabel == 'TrOther'))
	{
		for (var i = 1; i <= 6; i++)
		{
			var sChkId = sInvLabel+i;
			var sChkTxt = sInvLabel+i+'Text';
			//alert('SumInvPart: nId=('+nId+'), sChkId=('+sChkId+'), sChkTxt=('+sChkTxt+'), nNoText=('+nNoText+'), nValue=('+nValue+')');
			var sText = GetDocumentValueById(sChkTxt, 0);
	
			if (((nId == sChkId) || (nId == sChkTxt)) && (sText.trim(sText) == '') && (GetDocumentValueById(sChkId, 1) > 0.0))
			{
				if (sInvLabel == 'Other')
					alert('Fixed other costs Text needed...');
				else
					alert('Time related other costs Text needed...');
				document.getElementById(sChkId).value = '';
			}
		} // for
	
		if (nNoText == true)
		{
			if (sInvLabel == 'Other')
				alert('Fixed other costs Text needed...');
			else
				alert('Time related other costs Text needed...');
			//return;
		}
	}
	else
	{
		if (CheckNumeric(nValue, nId, true) == false)
			nWrong = 1;
	}

	nMyAmount = GetDocumentValueById(nId, 1);						// geaendertes Feld einlesen
	//alert('SumInvPart: nMyAmount=('+nMyAmount+')');
	//alert('SumInvPart: nId=('+nId+')');

	if (nId.substr(0, 10) != 'TrOtherAnz')							// Ausser bei TrOtherAnz
	{
		nMyAmount = nMyAmount.toFixed(2);							// Summe formatieren
		nMyAmount = number_format(nMyAmount, 2, ',', '.');			// Summe formatieren
	}

	var nSumme = GetInvPartSum(sInvLabel, bWithTrOther);
	//alert('SumInvPart: nSumme=('+nSumme+'), bWithTrOther=('+bWithTrOther+')');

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

	if (sSumId != 'TrOtherSum')
		document.getElementById(sSumId).value = nSumme;
	else if (bWithTrOther == true)
		document.getElementById(sSumId).value = nSumme;

	CalcGrandTotal(bWithTrOther);
	ComputeTax('');
	if (bWithTrOther == false)
		ComputeTeamLumsum();										// Team Lumpsum berechnen
} // SumInvPart()


function TeamDayInfo()
{
	alert('The number of days shown is the time period which is included in the lumpsum for team cost.\n ' +
			'Additional days to be settled as below mentioned or as to be agreed.');
} // TeamDayInfo()

	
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



