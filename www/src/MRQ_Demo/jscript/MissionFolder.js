
/*
CancelEdit();
TfFileDelete();
MfDl();
EditModus();
MailMissionFolder();
MissionFolderClose();
MfFilesUpload();
MfPcaspDelete();
MfPcaspUpload();
MfPcaspDetails();
MfWeaponDelete();
MfWeaponUpload();
MfWeaponDetails();
MissionWeaponsSelect();
MissionPcaspSelect();
OpenWindowShowFile();
OpenWindowPersWaiver();
SendMailMissionFolder();
SetMfPcaspDoc();
SetTfFileAccess();
SaveMissionFolder();
*/


function CancelEdit(nMenuID, nListe, nContractRefId)
{
	var messagebox = 'Cancelling means the data you have entered since the last saving will be lost!\n ' +
    				 'Do you really want to cancel?';
	if (confirm(messagebox) == false)
		return;

	document.data.action='MissionFolder.php?B='+nMenuID+'&mode=cancel&li='+nListe+'&c='+nContractRefId+'';
	document.data.submit();
} // CancelEdit()


function TfFileDelete(Dieses, nMenuId, nContractRefId, nListe, nFileId, sOriginalFile)
{
	document.data.action=sOriginalFile+'?B='+nMenuId+'&c='+nContractRefId+'&li='+nListe+'&key='+nFileId+'&mode=TfFileDel';
	document.data.submit();
} // MfPcaspDelete()


function MfDl(nMenuId, sFile)
{
	switch (sFile)
	{
		case 'MFBlankEmbForm':
			sOpenFile = '/MRQ/Documents/div/Embarkation_Form_Formular.doc';
			break;

		default:
			sOpenFile = '';
			break;
	} // switch

	if (sOpenFile != '')
		window.open(sOpenFile, 'Name');
} // MfDl()


function EditModus(nMenuID, nListe, nContractRefId)
{
	document.data.action='MissionFolder.php?B='+nMenuID+'&mode=edit&li='+nListe+'&c='+nContractRefId+'';
	document.data.submit();
} // EditModus()


function MailMissionFolder(nMenuID, nListe, nContractRefId)
{
	document.data.action='MissionFolder.php?B='+nMenuID+'&mode=mail&li='+nListe+'&c='+nContractRefId+'';
	document.data.submit();
} // MailMissionFolder()


function MissionFolderClose()
{
	window.close();
} // MissionFolderClose()


function MfFilesUpload(nMenuID, nListe, sFileKat, nPmscId, nSmId, sRoleID, nContractRefId, sOriginalFile, sFilesFrom)
{
	if (sRoleID == "")												// MRQ
	{
		if (sFilesFrom == "SM")
			sRoleID = "A";
		else if (sFilesFrom == "PMSC")
			sRoleID = "C";
	}
	return window.open('SimpleUpload.php?B='+nMenuID+'&lst='+sOriginalFile+'&filekat='+sFileKat+'&client='+nContractRefId+'&p='+nPmscId+'&sm='+nSmId+'&ro='+sRoleID+'&li='+nListe+'', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=240');
} // MfFilesUpload()


function MfPcaspDelete(nMenuID, nListe, PcaspId, nContractId)
{
	document.data.action='MissionFolder.php?B='+nMenuID+'&mode=MfPcaspDel&mfrm='+PcaspId+'&c='+nContractId+'&li='+nListe+'&l=0';
	document.data.submit();
} // MfPcaspDelete()


function MfPcaspUpload(nMenuID, nListe, sFileKat, nPmscId, nPcaspId, nContractId, sOriginalfile)
{
	return window.open('SimpleUpload.php?B='+nMenuID+'&lst='+sOriginalfile+'&filekat='+sFileKat+'&client='+nContractId+'&p='+nPmscId+'&pc='+nPcaspId+'&li='+nListe+'', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=240');
} // MfPcaspUpload()


function MfPcaspDetails(nMenuId, PcaspId, nContractRefId, sFile)
{
	window.open('ShowPdfFile.php?B='+nMenuId+'&f='+sFile+'&key='+nContractRefId+'&Fix=1', 'ShowFile','left=80,width=1240,height=890,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
} // MfPcaspDetails()


function MfWeaponDelete(nMenuID, nListe, WeaponId, nContractId)
{
	document.data.action='MissionFolder.php?B='+nMenuID+'&mode=MfWeaponDel&mfrm='+WeaponId+'&c='+nContractId+'&li='+nListe+'&l=0';
	document.data.submit();
} // MfWeaponDelete()


function MfWeaponUpload(nMenuID, nListe, sFileKat, nPmscId, nWeaponId, nContractId, sOriginalfile)
{
	return window.open('SimpleUpload.php?B='+nMenuID+'&lst='+sOriginalfile+'&filekat='+sFileKat+'&client='+nContractId+'&p='+nPmscId+'&pc='+nWeaponId+'&li='+nListe+'', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=240');
} // MfPcaspUpload()


function MfWeaponDetails(nMenuId, PcaspId, nContractRefId, sFile)
{
	window.open('ShowPdfFile.php?B='+nMenuId+'&f='+sFile+'&key='+nContractRefId+'&Fix=1', 'ShowFile','left=80,width=1240,height=890,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
} // MfWeaponDetails()


function MissionWeaponsSelect(nMenuID, nList, nContractRefId, nPmscDbId, nAnz)
{
 	var width	= 1535;
	var height	= 950;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('Weapons.php?B='+nMenuID+'&li='+nList+'&p='+nPmscDbId+'&c='+nContractRefId+'&a='+nAnz+'&cmf=1', 'MyPcasp', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // MissionWeaponsSelect()


function MissionPcaspSelect(nMenuID, nList, nContractRefId, nPmscDbId, nAnz)
{
 	var width	= 1535;
	var height	= 950;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('MyPcasp.php?B='+nMenuID+'&li='+nList+'&p='+nPmscDbId+'&c='+nContractRefId+'&a='+nAnz+'&cmf=1', 'MyPcasp', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // MissionPcaspSelect()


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


function OpenWindowPersWaiver(nMenuId, nPcaspId, nContractRefId)
{
	window.open('ShowPdfFile.php?B='+nMenuId+'&key='+nContractRefId+'&p='+nPcaspId+'&Typ=TFPW', 'ShowFile','left=80,width=1240,height=890,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
} // OpenWindowPersWaiver()


function SaveMfPcaspDoku(nMenuID, nContractRefId, nList)
{
	window.opener.document.data.action='MissionFolder.php?B='+nMenuID+'&mode=save&li='+nList+'&c='+nContractRefId+'';
	window.opener.document.data.submit();

	document.data.action='MfPcaspDoku.php?B='+nMenuID+'&c='+nContractRefId+'&li='+nList+'&mode=save';
	document.data.submit();
} // SaveMfPcaspDoku()


function SaveMissionFolder(nMenuID, nListe, nContractRefId)
{
	document.data.action='MissionFolder.php?B='+nMenuID+'&mode=save&li='+nListe+'&c='+nContractRefId+'';
	document.data.submit();
} // SaveMissionFolder()


function SendMailMissionFolder(nMenuID, nListe, nContractRefId)
{
	document.data.action='MissionFolder.php?B='+nMenuID+'&mode=sendmail&li='+nListe+'&c='+nContractRefId+'';
	document.data.submit();
} // SendMailMissionFolder()


function SetMfPcaspDoc(nMenuId, nContractRefId, nListe)
{
	var width	= 400;
	var height	= 700;
	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('MfPcaspDoku.php?B='+nMenuId+'&c='+nContractRefId+'&li='+nListe+'', 'SetMfPcaspDoc', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no,dependent=no,');
} // SetMfPcaspDoc()


function SetTfFileAccess(Dieses, nMenuId, nContractRefId, nListe, sSwitchAcc, nDsId, nPmscId, nSmId, sMode, sOriginalFile)
{
	var nSet   = 0;
	var nModus = 0;

	sMode == 'edit' ? nModus = 1 : nModus = 0;

	if (Dieses.type == 'checkbox')
	{
		if (Dieses.checked == true)
		{
			nSet = 1;
		}
		else
		{
			nSet = 0;
		}
	}
	document.data.action=sOriginalFile+'?B='+nMenuId+'&c='+nContractRefId+'&li='+nListe+'&key='+nDsId+'&s='+nSet+'&a='+sSwitchAcc+'&m='+nModus+'&mode=sw';
	document.data.submit();
} // SetTfFileAccess()

