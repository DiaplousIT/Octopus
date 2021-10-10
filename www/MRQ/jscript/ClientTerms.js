function funOpenUpload(nMenuID, sFileKat, nClientId, sOriginalfile) 
{
	return window.open('SimpleUpload.php?B='+nMenuID+'&lst='+sOriginalfile+'&filekat='+sFileKat+'&client='+nClientId, '_blank', 'dependent=no, resizable=no, left=80, width=600, height=240');
} // funOpenUpload()


function OpenWindowShowFile(sPath, sFile) 
{
	if (sPath.lastIndexOf('/') == sPath.length - 1)
		sOpenFile = sPath+sFile;
	else
		sOpenFile = sPath+'/'+sFile;
	window.open(sOpenFile, 'Name');
} // OpenWindowShowFile()
