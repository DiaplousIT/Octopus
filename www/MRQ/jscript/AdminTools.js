
function AdmToolsDeleteLoginImage(nMenuId, sOriginalFile)
{
	document.data.action='AdmTools.php?B='+nMenuId+'&Dli=1';
	document.data.submit();
} // AdmToolsDeleteLoginImage()


function AdmToolsEmailAlert(nMenuId) 
{
	document.data.action='EmailAlertConf.php?B='+nMenuId+'';
	document.data.submit();
} // AdmToolsEmailAlert()


function AdmToolsReportHistory(nMenuId)
{
	document.data.action='ReportHistory.php?B='+nMenuId+'';
	document.data.submit();
} // AdmToolsReportHistory()


function AdmToolsUploadLoginImage(nMenuId, sOriginalfile, sFileKat, sTyp) 
{
	var messagebox = 'Please make sure that the file name is Login.png or Login.jpg. In particular, large and small letters.!\n' +
					 'Files will be overwritten consistently.';
	if (confirm(messagebox) == false)
		return;
	
	return window.open('SimpleUpload.php?B='+nMenuId+'&lst='+sOriginalfile+'&filekat='+sFileKat+'&t='+sTyp+'', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=240');
} // AdmToolsUploadHelpfiles()


function AdmToolsUploadHelpfiles(nMenuId, sOriginalfile, sFileKat, sTyp) 
{
	var messagebox = 'Please make sure that the file name is correct. In particular, large and small letters.!\n' +
					 'Files will be overwritten consistently.';
	if (confirm(messagebox) == false)
		return;
	
	return window.open('SimpleUpload.php?B='+nMenuId+'&lst='+sOriginalfile+'&filekat='+sFileKat+'&t='+sTyp+'', '_blank', 'dependent=no, resizable=no, left=80, width=600, height=240');
} // AdmToolsUploadHelpfiles()


function AdmGuardconP1Change(nMenuId)
{
	document.data.action='AdmGuardconP1Change.php?B='+nMenuId+'';
	document.data.submit();
} // AdmGuardconP1Change()


function Hte_Perform(sOriginalFile, nMenuId, sMode, nKatId, sKey, nTmp, nStatus)
{
	var nTmp	= (nTmp == null) 	? 0 : nTmp;							// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
	var nStatus = (nStatus == null) ? 0 : nStatus;						// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
	var bGo		= false;
	var bReload = false;

	switch (sMode)
	{
		case 'Back':
		case 'Cancel':
		case 'Edit':
		case 'New':
			bGo = true;
			break;

		case 'Save':
			showHTML(); 
			showDesign(); 
			bGo = true;
			break;
	}

	if (bGo == true)
	{
		document.data.action=sOriginalFile+'?B='+nMenuId+'&mode='+sMode+'&k='+nKatId;
		if (sKey !== undefined) {
			document.data.action += '&key='+sKey;
		}
		document.data.submit();
	}
} // Hte_Perform()


function HtmlTxtEdit(nMenuId)
{
	document.data.action='AdmHtmlTxtEd.php?B='+nMenuId+'';
	document.data.submit();
} // HtmlTxtEdit()
