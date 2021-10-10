//---------------------------------------------------------------------------
//- Name	:	LogisticServices.js											-
//- Descript:	JScripte zu LogisticServices								-
//- created	:	14.05.2014 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
CheckNumeric();
GetLsGrandTotal();
LsFilter();
LsPerform();
SetLsPrice();
*/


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


function GetLsGrandTotal(Dieses)
{
	elements = document.data.elements;
	var sPriceTotalStr = 'PriceTotal:';
	var sMyString = '';
	var nGrandTotal = 0;
	var nSum = 0;

	for (var i = 0; i < elements.length; i++)
	{
		id =  elements[i].id

		if (id.substr(0, 11) == sPriceTotalStr)
		{
			nSum = GetDocumentValueById(id, 1);
			nGrandTotal += nSum;
		}
	} // for

	return nGrandTotal;
} // GetLsGrandTotal()


function LsFilter(obj, sOriginalFile, nMenuID, sFilterAdd)
{
	 var idx = obj.selectedIndex;
	 var selected = obj.options[idx].value;
	 var o = document.getElementById('reading');

	 if (o)
	 	o.innerHTML = 'reading data ...';

	 self.location=sOriginalFile+'?B='+nMenuID+'&'+obj.id+'='+selected+'&'+sFilterAdd; 
} // LsFilter()


function LsPerform(sOriginalFile, nMenuId, sMode, nVendor, nPort, nKey)
{
	switch (sMode) 
	{
		case 'cancel':
			document.data.action=sOriginalFile+'?B='+nMenuId+'&Ve='+nVendor+'&Po='+nPort+'&key='+nKey+'';
			document.data.submit();
			break;

		case 'edit':
		case 'new':
		case 'save':
		case 'view':
			document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'&Ve='+nVendor+'&Po='+nPort+'&key='+nKey+'';
			document.data.submit();
			break;
	} // switch
} // LsPerform()


function SetLsPrice(Dieses, nEinzelpreis, sTotalFeldId)
{
	if (CheckNumeric(Dieses.value, Dieses.id, true) == true)
	{
		var nTotal	= Dieses.value * nEinzelpreis;

		nTotal		= nTotal.toFixed(2);
		nTotal		= number_format(nTotal, 2, ',', '.');
		document.getElementById(sTotalFeldId).value = nTotal;

		nGrandTotal = GetLsGrandTotal(Dieses);
		nGrandTotal	= nGrandTotal.toFixed(2);
		nGrandTotal	= number_format(nGrandTotal, 2, ',', '.');

		document.getElementById('GrandTotal').value = nGrandTotal;
	}
} // SetLsPrice()


