
//---
//- In diesem Modul enthaltene Funktionen
//---
/*
CrmCheckDatum();
SaveCrm();
SelClient();
*/


function CrmCheckDatum(nDate, Dieses, nWithFuture, nWithPast)
{
	if (nDate.length < 9)											// Falsches Format
	{
		alert('Wrong form of Date. Please use DD.MM.YYYY');			// Hinweis ausgeben
		if (Dieses != '')
			document.getElementById(Dieses.id).value = "";			// Feld loeschen
		return false;												// + zurueck
	}

	if (nDate.indexOf(':', 0) > -1)									// Datum mit : getrennt
	{
		nDate = nDate.replace(/:/g, '.');							// Alle : gegen . austauschen
		document.getElementById(Dieses.id).value = nDate;
	}

	Datum = nDate.split('.');										// Datum zerlegen
	Datum[0] = parseInt(Datum[0], 10);								// Tag erzeugen
	Datum[1] = parseInt(Datum[1], 10) - 1;							// Monat korrigieren + erzeugen

	NewDate = new Date(Datum[2], Datum[1], Datum[0]);				// Neues Datumsobjekt

	if (NewDate.getDate() == Datum[0] && NewDate.getMonth() == Datum[1] && NewDate.getFullYear() == Datum[2])
	{
		if (nWithFuture == 1)										// Auf Zukunft pruefen
		{
			Jetzt = new Date();										// Aktuelles Daten 
			if (NewDate > Jetzt)									// Datum > akt. Datum
			{
				alert('Date in the future.');						// Zukunft
				document.getElementById(Dieses.id).value = "";		// Feld loeschen
			}
		}

		if (nWithPast == 1)											// Auf Vergangenheit pruefen
		{
			Jetzt = new Date();										// Aktuelles Daten 
			if (NewDate < Jetzt)									// Datum < akt. Datum
			{
				alert('Date cannot be in the past.');				// Vergangenheit
				document.getElementById(Dieses.id).value = "";		// Feld loeschen
			}
		}
	}
	else															// Ungueltiges Datum
	{
		alert('Wrong Date');										// Hinweis ausgeben
		if (Dieses != '')
			document.getElementById(Dieses.id).value = "";			// Feld loeschen
		return false;												// zurueck Fehler
	}
	return true;													// zurueck Ok
} // CrmCheckDatum()


function SaveCrm(nMenuId, nClientId)
{
	document.data.action='Crm.php?B='+nMenuId+'&C='+nClientId+'&mode=save';	// URL
	document.data.submit();												// Aufrufen
} // SaveCrm()


function SelClient(Dieses, nMenuId)
{
	var sDatum = new Date();										// Neues Datums Object
	var sYear = sDatum.getFullYear();								// Jahr ermitteln
	var df = GetDocumentValueById('FromDate', 0);					// From Feld auslesen

	if (df == '')													// Date From leer
	{
		df = '01.01.'+sYear;										// Auf 01.01 des Jahres 
		document.getElementById('FromDate').value = df;				//	setzen
	}

	document.data.action='Crm.php?B='+nMenuId+'&C='+Dieses.value+'';	// URL
	document.data.submit();												// Aufrufen
} // SelClient()


