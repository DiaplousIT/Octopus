//---------------------------------------------------------------------------
//- Name	:	ContractDetails.js											-
//- Descript:	JScripte zu ContractDetails									-
//- created	:	25.04.2013 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
CdmMailHistory();
ContractDetailsSendMail();
OpenWindowShowFile();
PreviewContractDetails();
SelectContractDetails();
SelVessel();
SendContractDetailsMail();
TestSendThisPage();
UnloadContractDetailsSendMail();
*/


function CdmMailHistory(nMenuID, nId)
{
 	var width	= 724;
	var height	= 430;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;
	window.open('ContractDetailsMailHistory.php?B='+nMenuID+'&key='+nId+'&MailHistory=1', 'ContractDetailsMailHistory', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // CdmMailHistory()


function ContractDetailsSendMail(nMenuID, nId)
{
 	var width	= 480;
	var height	= 200;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;
	window.open('ContractDetailsSendMail.php?B='+nMenuID+'&key='+nId+'&mail=1', 'ContractDetailsSendMail','top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // ContractDetailsSendMail()


function OpenWindowShowFile(sPath, sFile) 
{
	if (sPath.lastIndexOf('/') == sPath.length - 1)
		sOpenFile = sPath+sFile;
	else
		sOpenFile = sPath+'/'+sFile;
	window.open(sOpenFile, 'Name');
} // OpenWindowShowFile()


function PreviewContractDetails(nMenuID, nId)
{
	document.data.action='ContractDetailsMail.php?B='+nMenuID+'&key='+nId+'&prev=1';
	document.data.submit();
} // PreviewContractDetails()


function SelectContractDetails(nMenuID, nId)
{
	 self.location='ContractDetailsMail.php?B='+nMenuID+'&key='+nId+''; 
} // SelectContractDetails()


function SelVessel(obj, nMenuID)
{
	var idx = obj.selectedIndex;
	var selected = obj.options[idx].value;

	var o = document.getElementById('reading');
	if (o)
		o.innerHTML = 'reading data ...';
	 self.location='ContractDetailsMail.php?B='+nMenuID+'&i='+selected+''; 
} // SelVessel()


function SendContractDetailsMail(nMenuID, nId)
{
	var sMailAddress = GetDocumentValueById('MailAddress', 0);
	window.opener.document.data.MailAdresse.value = sMailAddress;
	window.opener.document.data.action='ContractDetailsMail.php?B='+nMenuID+'&key='+nId+'&mail=1';
	window.opener.document.data.submit();
	window.close();
} // SendContractDetailsMail()


function TestSendThisPage(nMenuID, nId)
{
	document.data.action='ContractDetailsMail.php?B='+nMenuID+'&key='+nId+''; 
	document.data.submit();
} // TestSendThisPage()


function UnloadContractDetailsSendMail()
{
	window.close();
} // UnloadContractDetailsSendMail()
