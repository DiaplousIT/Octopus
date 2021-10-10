

function MyCancelContract(sOriginalFile, nMenuId, nContrRefId, nContractId, nClientId, nList)
{
	document.data.action=sOriginalFile+'?B='+nMenuId+'&s='+nClientId+'&mode=rem&li='+nList+'&s='+nClientId+'&key='+nContrRefId+'';
	document.data.submit();
} // MyCancelContract()


function MyFunOrderTab(sOriginalFile, nMenuId, nClientId, s_spalte, sFilter, sShow, sAddStr)
{
	document.data.action=sOriginalFile+'?B='+nMenuId+'&s='+nClientId+'&mode=order&orderby='+s_spalte+'&filter='+sFilter+'&a='+sShow+sAddStr+'';
	document.data.submit();
}  // MyFunOrderTab()


function MyOpenContract(nMenuID, nContractId, nList, nCancelFilter, sDbOrder, sDateFrom, sDateTo, nBack2Report)
{
 	var width	= 1535;
	var height	= 950;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('Contracts.php?B='+nMenuID+'&li='+nList+'&p=1&cl=0&CRep='+nBack2Report+'&CoId='+nContractId+'&cf='+nCancelFilter+'&orderby='+sDbOrder+'&df='+sDateFrom+'&dt='+sDateTo+'', 'Contract', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // MyOpenContract()


function MyOpenContractLastAction(nMenuID, nContrRefId, nList, nCancelFilter, nBack2Report)
{
 	var width	= 1000;
	var height	= 420;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('ContractLastAction.php?B='+nMenuID+'&CoId='+nContrRefId+'&li='+nList+'&cf='+nCancelFilter+'&CRep='+nBack2Report+'', 'LastAction', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // MyOpenContractLastAction()


function MyShowFilter(Dieses, sOriginalFile, nMenuID)
{
	document.data.action=sOriginalFile+'?B='+nMenuID+'';
	document.data.submit();
} // MyShowFilter()

