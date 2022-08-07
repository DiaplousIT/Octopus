
/*
OpenBW_Report();
OpenContract();
OpenContractPostReports();
OpenMrqToDo();
OpenNotApprovedInvoices();
OpenPcasp();
OpenPersContactInfo();
OpenPuI();
OpenTerm();
OpenWeapon();
*/


function OpenBW_Report(sPath, sFile, nAccess)
{
	if (nAccess == 0)
	{
		alert('For more information please contact the MRQ Team\n' +
				'Tel.: +49 421 5907140\n' +
				'Email: contact@mrquality.de\n');
		return;
	}

	if (sPath.lastIndexOf('/') == sPath.length - 1)
		sOpenFile = sPath+sFile;
	else
		sOpenFile = sPath+'/'+sFile;

	window.open(sOpenFile, 'Name');
} // OpenBW_Report()


function OpenContract(nMenuID, nContractId, nList, nSCNo)
{
 	var width	= 1535;
	var height	= 950;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('Contracts.php?B='+nMenuID+'&li='+nList+'&p=1&CRep=1&CoId='+nContractId+'&SCNo='+nSCNo+'&df=0', 'Contract', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // OpenContract()


function OpenContractPostReports(nMenuID, nContractId, nList)
{
 	var width	= 1200;
	var height	= 800;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	popup = window.open('ContractPostReports.php?B='+nMenuID+'&CRep=1&c='+nContractId+'&li='+nList+'', 'PostReports', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // OpenContractPostReports()


function OpenMrqToDo(nMenuID)
{
 	var width	= 1535;
	var height	= 950;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('MrqToDo.php?B='+nMenuID+'&CRep=1', 'MrqToDo', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // OpenMrqToDo()


function OpenNotApprovedInvoices(nMenuID)
{
	document.data.action='NotApprovedInvoices.php?B='+nMenuID+'';
	document.data.submit();
} // OpenNotApprovedInvoices()


function OpenPcasp(nMenuID, PmscId, PcaspId)
{
 	var width	= 1535;
	var height	= 950;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('MyPcasp.php?B='+nMenuID+'&CRep=1&key='+PcaspId+'&p='+PmscId+'', 'Pcasp', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // OpenPcasp()


function OpenPersContactInfo(nMenuID, nPersContactInfoId)
{
 	var width	= 950;
	var height	= 450;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('PersContactReqInfo.php?B='+nMenuID+'&key='+nPersContactInfoId+'', 'PersContactInfo', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // OpenPersContactInfo


function OpenPuI(nMenuID, ReederId, PuIId)
{
	var width	= 800;
	var height	= 440;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	popup = window.open('PuIDetails.php?B='+nMenuID+'&CRep=1&key='+PuIId+'&u='+ReederId+'', 'PuIDetails', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // OpenPuI()


function OpenTerm(nMenuID, sRoleId, nClientId)
{
 	var width	= 1535;
	var height	= 950;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('ClientTerms.php?B='+nMenuID+'&CRep=1&r='+sRoleId+'&client='+nClientId+'', 'ClientTerm', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // OpenTerm()


function OpenWeapon(nMenuID, PmscId, WeaponId)
{
 	var width	= 1535;
	var height	= 950;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('Weapons.php?B='+nMenuID+'&CRep=1&key='+WeaponId+'&p='+PmscId+'', 'Pcasp', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // OpenWeapon()
