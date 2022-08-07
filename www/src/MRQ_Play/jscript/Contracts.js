//---------------------------------------------------------------------------
//- Name	:	Contracts.js												-
//- Descript:	JScripte zu Contracts										-
//- created	:	30.11.2012 - B. Fischer										-
//- change	:	11.12.2012 - B. Fischer										-
//-					- FillVesselFields() erweitert um gauge + speed			-
//-					- DeleteVesselFields() erweitert um gauge + speed		-
//-				12.12.2012 - B. Fischer										-
//-					- ViewTerms()				zugefuegt					-
//-					- AddViaPortField()			zugefuegt					-
//-				19.12.2012 - B. Fischer										-
//-					- AddViaPortField() Felder fuer ETA + ETD zugefuegt		-
//-				20.12.2012 - B. Fischer										-
//-					- CancelEdit()				zugefuegt					-
//-				27.12.2012 - B. Fischer										-
//-					- ContractClose()			zugefuegt					-
//-					- OpenContract()			zugefuegt					-
//-					- DisableButton()			zugefuegt					-
//-					- ShowTitleAdd()			zugefuegt					-
//-				10.01.2013 - B. Fischer										-
//-					- OpenTerms()				zugefuegt					-
//-				11.01.2013 - B. Fischer										-
//-					- ContractDateOk()			zugefuegt					-
//-					- CheckContractDate()		zugefuegt					-
//-				15.01.2013 - B. Fischer										-
//-					- CheckFreeboard()			zugefuegt					-
//-					- CheckSpeed()				zugefuegt					-
//-				16.01.2013 - B. Fischer										-
//-					- CheckNumeric()			zugefuegt					-
//-					- CheckFreeboard()	- CheckNumeric() eingebunden		-
//-					- CheckSpeed()		- CheckNumeric() eingebunden		-
//-				17.01.2013 - B. Fischer										-
//-					- ContractReOpen()			zugefuegt					-
//-					- ContractConcluded()		zugefuegt					-
//-					- ContractDeclined()		zugefuegt					-
//-					- ContractWithdrawn()		zugefuegt					-
//-				 7.03.2013 - B. Fischer										-
//-					- SelReeder()				zugefuegt					-
//-				19.04.2013 - B. Fischer										-
//-					- AddStateField()			zugefuegt					-
//-				 7.05.2013 - B. Fischer										-
//-					- AddViaPortField()			geaendert					-
//-						Port mit none vorbelegt								-
//-				 8.05.2013- B. Fischer										-
//-					- CheckSpeed()				geaendert					-
//-						Hinweis wenn Diff Speed zu Base Data Speed zu gross	-
//-				22.05.2013 - B. Fischer										-
//-					- CancelFilter()			zugefuegt					-
//-					- OpenFrameContract()		zugefuegt					-
//-				 3.06.2013 - B. Fischer										-
//-					- AddStateField()			geaendert					-
//-						sFieldNamePmscStandByHours + 						-
//-						sFieldNamePmscStandByHours   neu integriert			-
//-				 4.06.2013 - B. Fischer										-
//-					- AddStateField()			geaendert					-
//-						StateCaptStandByDate + StateCaptStandByTime	und		-
//-						StatePmscStandByDate + StatePmscStandByDate neu		-
//-						StatePmscBoardPort + StatePmscLeavePort raus		-
//-				 7.07.2013 - B. Fischer										-
//-					- ActivateConcludeButton()	zugefuegt					-
//-				10.07.2013 - B. Fischer										-
//-					- OpenContractLastAction()	zugefuegt					-
//-					- ContractSaveSend()		zugefuegt					-
//-					- ChkLastAction()			zugefuegt					-
//-				11.07.2013 - B. Fischer										-
//-					- ContractClose() 			geaendert					-
//-						Refresh auf opener Window							-
//-					- ActivateConcludeButton()	geaendert					-
//-						pruefen auf unbearbeitete Specific Terms			-
//-				15.07.2013 - B. Fischer										-
//-					- CheckConcludeWithProposal()	zugefuegt				-
//-					- AddViaPortField()			geaendert					-
//-							sFieldNameApxEta zugefuegt						-
//-				16.07.2013 - B. Fischer										-
//-					- PrintContract()			zugefuegt					-
//-					- ContractReOpen()			geaendert					-
//-							ChkLastAction() eingebunden						-
//-				19.07.2013 - B. Fischer										-
//-					- CreateTmpShowAccess()		zugefuegt					-
//-				24.07.2013 - B. Fischer										-
//-					- LockStatement()			zugefuegt					-
//-				26.07.2013 - B. Fischer										-
//-					- OpenTimezones()			zugefuegt					-
//-				 8.08.2013 - B. Fischer										-
//-					- UnlockStatement()			zugefuegt					-
//-				24.09.2013 - B. Fischer										-
//-					- OpenMissionFolder()		zugefuegt					-
//-				21.10.2013 - B. Fischer										-
//-					- OpenTimeSheet()			zugefuegt					-
//-				29.10.2013 - B. Fischer										-
//-					- CancelContract()			zugefuegt					-
//-				12.11.2013 - B. Fischer										-
//-					- ProposeContract()			zugefuegt					-
//-					- OpenContract()			geaendert 					-
//-						nCancelFilter zugefuegt								-
//-					- ContractClose()			geaendert					-
//-						nCancelFilter zugefuegt								-
//-				16.12.2013 - B. Fischer										-
//-					- FillVesselFields() FlagId  zugefuegt					-
//-					- ShowPmsc()				geaendert					-
//-						Es muss ein Vessel selektiert sein					-
//-				16.01.2014 - B. Fischer										-
//-					- SetApproveByPmsc()		zugefuegt					-
//-				20.01.2014 - B. Fischer										-
//-					- LockLumpsumAgreement()	zugefuegt					-
//-				17.02.2014 - B. Fischer										-
//-					- FillVesselFields() PuIClub, PuIFrom + PuIUntil zugef.	-
//-				18.02.2014 - B. Fischer										-
//-					- MissionPcaspSelect()		zugefuegt					-
//-					- MfPcaspDetails()			zugefuegt					-
//-					- MfPcaspUpload()			zugefuegt					-
//-				19.02.2014 - B. Fischer										-
//-					- OpenWindowShowFile()		zugefuegt					-
//-					- MfPcaspDelete()			zugefuegt					-
//-					- MfPcaspUpload()			zugefuegt					-
//-				24.03.2014 - B. Fischer										-
//-					- OpenPostReports()			zugefuegt					-
//-				 4.06.2014 - B. Fischer										-
//-					- Messagetexte geaendert in:							-
//-							- ContractConcluded()							-
//-							- ContractDeclined()							-
//-							- ContractReOpen()								-
//-							- ContractWithdrawn()							-
//-				19.06.2014 - B. Fischer										-
//-					- ShowFilter()				zugefuegt					-
//-				10.09.2014 - B. Fischer										-
//-					- ContractClose() geaendert - sDbOrder zugefuegt		-
//-				17.09.2014 - B. Fischer										-
//-					- ContractConcluded() geaendert - ContractOperations neu-
//-				17.12.2014 - B. Fischer										-
//-					- ViewTextTemplates() zugefuegt							-
//-				21.01.2015 - B. Fischer										-
//-					- CalcBordingTimeDiff() 	zugefuegt					-
//-					- isMESZ()					zugefuegt					-
//-				26.01.2015 - B. Fischer										-
//-					- ContractOpenUpload()		zugefuegt					-
//-				10.02.2015 - B. Fischer										-
//-					- OpenTmpContract()			zugefuegt					-
//-					- TempSaveContract()		zugefuegt					-
//-				11.02.2015 - B. Fischer										-
//-					- DeleteTmpContract()		zugefuegt					-
//-				18.06.2015 - B. Fischer										-
//-					- ListContractSCNo()		zugefuegt					-
//-				19.06.2015 - B. Fischer										-
//-					- ContractClose() geaendert (SCNo zugefuegt)			-
//-				22.06.2015 - B. Fischer										-
//-					- ListPricings()			zugefuegt					-
//-				20.07.2015 - B. Fischer										-
//-					- ContractConcluded() geaendert. Int Ref Nr. abfrage	-
//-				21.07.2015 - B. Fischer										-
//-					- OpenContractLastAction() geaendert. nBack2Report zugef-
//-				29.07.2015 - B. Fischer										-
//-					- OpenTimeSheet()			deaktiviert					-
//-					- OpenInvoice()				zugefuegt					-
//-				 6.11.2015 - B. Fischer										-
//-					- ContractWithdrawnSCNo()	zugefuegt					-
//-					- SendGeneralRemark()		zugefuegt					-
//-				11.12.2015 - B. Fischer										-
//-					- ShowComplRemHistory()		zugefuegt					-
//-				 4.01.2016 - B. Fischer										-
//-					- ContractBack2Menu()		zugefuegt					-
//-				11.10.2017 - B. Fischer										-
//-					- ViewTermGuardconP1()		zugefuegt					-
//-				23.11.2017 - B. Fischer										-
//-					- PerformContractGuardcon() zugefuegt					-
//-					- ChangeGuardconContact()	zugefuegt					-
//-				27.11.2017 - B. Fischer										-
//-					- RemoveOptions()			zugefuegt					-
//-					- PerformContractGuardcon() geaendert (RemoveOption)	-
//-				24.01.2018 - B. Fischer										-
//-					- SelReeder() geaendert (nCtrWithoutPmsc zugefuegt)		-
//-					- CalcBordingTimeDiff() geaendert 						-
//-							nCtrWithoutPmsc zugefuegt. Berechnung Tage		-
//-				28.02.2018 - B. Fischer										-
//-					- ViewInvoices()			zugefuegt					-
//-				20.03.2018 - B. Fischer										-
//-					- SetAllPmscCheck()			zugefuegt					-
//-				26.04.2018 - B. Fischer										-
//-					- PerformContractGuardcon() geaendert  nDirekt zugefuegt-
//-				15.05.2018 - B. Fischer										-
//-					- PrintPriceList()			zugefuegt					-
//-				31.07.2018 - B. Fischer										-
//-					- UncompleteContract()		zugefuegt					-
//-				 4.07.2019 - B. Fischer										-
//-					- SetWaIoRegion()			zugefuegt					-
//-					- ContrRegLineMouseOut()	zugefuegt					-
//-					- ContrRegLineMouseOver()	zugefuegt					-
//-					- SelReeder() nRegFilterId zugefuegt					-
//-				20.11.2019 - B. Fischer										-
//-					- ViewTextTemplates() nWestafrica+nIndianOcean zugefuegt-
//-					- OpenTerms() nWestafrica+nIndianOcean zugefuegt		-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
ActivateConcludeButton();
AddStateField();
AddViaPortField();
ajax_call_back();
CalcBordingTimeDiff();
isMESZ();
CancelEdit();
CancelFilter();
ChangeGuardconContact();
CheckConcludeWithProposal();
CheckContractDate();
CheckEntryDate();
CheckFreeboard();
CheckNumeric();
CheckSpeed();
ChkLastAction();
ContractCancelYesNo();
ContractClose();
ContractConcluded();
ContractDateOk();
ContractDeclined();
ContractOpenUpload();
ContractPricingDetails();
ContrRegLineMouseOut();
ContrRegLineMouseOver(); 
ContractReOpen();
ContractSaveSend();
ContractWithdrawn();
ContractWithdrawnSCNo();
CreateTmpShowAccess();
DeleteTmpContract();
DeleteVesselFields();
DisableButton();
EditModus();
FillVesselFields();
ListContractSCNo();
ListPricings();
LockLumpsumAgreement();
LockStatement();
MfPcaspDelete();
MfPcaspDetails();
MfPcaspUpload();
OpenContract();
OpenContractLastAction();
OpenFrameContract();
OpenInvoice();
OpenMissionFolder();
OpenPostReports();
OpenTerms();
OpenTmpContract();
OpenTimezones();
OpenWindowShowFile();
PerformContractGuardcon();
PrintContract();
PrintPriceList();
ProposeContract();
SelReeder();
SendGeneralRemark();
SetAllPmscCheck();
SetApproveByPmsc();
SetWaIoRegion();
ShowComplRemHistory();
ShowFilter();
ShowPmsc();
ShowTitleAdd();
TempSaveContract();
UnlockStatement();
ViewInvoices();
ViewTermGuardconP1();
ViewTerms();
ViewTextTemplates();
*/

//var CcPop = null; // dies ist das Detailfenster falls nicht null


function ActivateConcludeButton(wert)
{
	nAnzOpenTerms = GetDocumentValueById('AnzOpenTerms', 1);

	if ((wert == true) || ((wert == false) && (nAnzOpenTerms == 0)))
		document.data.elements['Concluded'].disabled = wert;
} // ActivateConcludeButton()


function AddStateField(nZeile, sEditNewFields)
{
	if (nLfdStateNr == 4)
	{
		nLfdStateNr = nZeile;
	}

	var STb 				= document.getElementById('StateActTimeOnBoard');	// Tabelle lokalisieren

	var sRowName 					= 'RowState';					// Row ID
	var sCelName 					= 'CelState';					// Cell ID
	var sFieldNameCaptStandByDate 	= 'StateCaptStandByDate[]';		// Field Capt Stand By Date
	var sFieldNameCaptStandByTime 	= 'StateCaptStandByTime[]';		// Field Capt Stand By Time
	var sFieldNameCaptBoardPort 	= 'StateCaptBoardPort[]';		// Field Capt Board Port
	var sFieldNameCaptBoardDate 	= 'StateCaptBoardDate[]';		// Field Capt Board Date
	var sFieldNameCaptBoardTime 	= 'StateCaptBoardTime[]';		// Field Capt Board Time
	var sFieldNameCaptLeavePort 	= 'StateCaptLeavePort[]';		// Field Capt Leave Port
	var sFieldNameCaptLeaveDate 	= 'StateCaptLeaveDate[]';		// Field Capt Leave Date
	var sFieldNameCaptLeaveTime 	= 'StateCaptLeaveTime[]';		// Field Capt Leave Time
	var sFieldNameCaptStandByHours	= 'StateCaptStandByHours[]';	// Field Capt StandBy Hours
	var sFieldNameCaptOnBoardHours 	= 'StateCaptOnBoardHours[]';	// Field Capt On Board Hours

	var sFieldNamePmscStandByDate 	= 'StatePmscStandByDate[]';		// Field Pmsc Stand By Date
	var sFieldNamePmscStandByTime 	= 'StatePmscStandByTime[]';		// Field Pmsc Stand By Time
	var sFieldNamePmscBoardDate 	= 'StatePmscBoardDate[]';		// Field Pmsc Board Date
	var sFieldNamePmscBoardTime 	= 'StatePmscBoardTime[]';		// Field Pmsc Board Time
	var sFieldNamePmscLeaveDate 	= 'StatePmscLeaveDate[]';		// Field Pmsc Leave Date
	var sFieldNamePmscLeaveTime 	= 'StatePmscLeaveTime[]';		// Field Pmsc StandBy Hours
	var sFieldNamePmscStandByHours	= 'StatePmscStandByHours[]';	// Field Capt StandBy Hours
	var sFieldNamePmscOnBoardHours	= 'StatePmscOnBoardHours[]';	// Field Pmsc On Board Hours

	var STbRow 		= STb.insertRow(nLfdStateNr);					// Row erzeugen
	STbRow.setAttribute('id', sRowName);							// Row ID festlegen

//-- Capt Fields
	var sBgColor = sEditNewFields != 'capt' ? '#dcdcdc' : '';

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNameCaptStandByDate);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNameCaptStandByDate);		// Input Feld ID
	sEditNewFields != 'capt' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.width = '70px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(0);							// Tab Zelle einfuegen
	STbCell1.style.border = '0px solid';							// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNameCaptStandByTime);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNameCaptStandByTime);		// Input Feld ID
	sEditNewFields != 'capt' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.width = '40px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(1);							// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNameCaptBoardPort);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNameCaptBoardPort);			// Input Feld ID
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe
	sEditNewFields != 'capt' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt

	var STbCell1 	= STbRow.insertCell(2);							// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNameCaptBoardDate);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNameCaptBoardDate);			// Input Feld ID
	sEditNewFields != 'capt' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.width = '70px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(3);							// Tab Zelle einfuegen
	STbCell1.style.border = '0px solid';							// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNameCaptBoardTime);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNameCaptBoardTime);			// Input Feld ID
	sEditNewFields != 'capt' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.width = '40px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(4);							// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNameCaptLeavePort);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNameCaptLeavePort);			// Input Feld ID
	sEditNewFields != 'capt' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(5);							// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNameCaptLeaveDate);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNameCaptLeaveDate);			// Input Feld ID
	sEditNewFields != 'capt' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.width = '70px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(6);							// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNameCaptLeaveTime);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNameCaptLeaveTime);			// Input Feld ID
	sEditNewFields != 'capt' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.width = '40px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(7);							// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNameCaptStandByHours);	// Input Feld Name
	STbElement.setAttribute('id', sFieldNameCaptStandByHours);		// Input Feld ID
	STbElement.setAttribute('readonly', 'readonly');				// Nur Lesen
	STbElement.style.width = '40px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(8);							// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNameCaptOnBoardHours);	// Input Feld Name
	STbElement.setAttribute('id', sFieldNameCaptOnBoardHours);		// Input Feld ID
	STbElement.setAttribute('readonly', 'readonly');				// Nur Lesen
	STbElement.style.width = '40px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(9);							// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen


//-- Pmsc Fields
	var sBgColor = sEditNewFields != 'pmsc' ? '#dcdcdc' : '';

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNamePmscStandByDate);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNamePmscStandByDate);		// Input Feld ID
	sEditNewFields != 'pmsc' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.width = '70px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(10);						// Tab Zelle einfuegen
	STbCell1.style.border = '0px solid';							// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNamePmscStandByTime);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNamePmscStandByTime);		// Input Feld ID
	sEditNewFields != 'pmsc' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.width = '40px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(11);						// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNamePmscBoardDate);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNamePmscBoardDate);			// Input Feld ID
	sEditNewFields != 'pmsc' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.width = '70px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(12);						// Tab Zelle einfuegen
	STbCell1.style.border = '0px solid';							// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNamePmscBoardTime);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNamePmscBoardTime);			// Input Feld ID
	sEditNewFields != 'pmsc' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.width = '40px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(13);						// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNamePmscLeaveDate);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNamePmscLeaveDate);			// Input Feld ID
	sEditNewFields != 'pmsc' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.width = '70px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(14);						// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNamePmscLeaveTime);		// Input Feld Name
	STbElement.setAttribute('id', sFieldNamePmscLeaveTime);			// Input Feld ID
	sEditNewFields != 'pmsc' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.width = '40px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(15);						// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNamePmscStandByHours);	// Input Feld Name
	STbElement.setAttribute('id', sFieldNamePmscStandByHours);		// Input Feld ID
	STbElement.setAttribute('readonly', 'readonly');				// Nur Lesen
	//sEditNewFields != 'pmsc' ? STbElement.setAttribute('readonly', 'readonly') : '';	// Schreibberechtigt
	STbElement.style.width = '40px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(16);						// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	var STbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	STbElement.setAttribute('name', sFieldNamePmscOnBoardHours);	// Input Feld Name
	STbElement.setAttribute('id', sFieldNamePmscOnBoardHours);		// Input Feld ID
	STbElement.setAttribute('readonly', 'readonly');				// Nur Lesen
	STbElement.style.width = '40px';								// Input Feld Style
	STbElement.style.backgroundColor = sBgColor;					// Hintergrundfarbe

	var STbCell1 	= STbRow.insertCell(17);						// Tab Zelle einfuegen
	STbCell1.style.border='0px solid';								// Zellenrahmen
	STbCell1.setAttribute('id', sCelName);							// Zellen ID
	STbCell1.appendChild(STbElement);								// Element anlegen

	nLfdStateNr++;
} // AddStateField()


function AddViaPortField()
{
	var VTb 				= document.getElementById('ViaPortTable');	// Tabelle lokalisieren
	var sRowName 			= 'RowViaPort';							// Row ID
	var sCelName 			= 'CelViaPort';							// Cell ID
	var sFieldNamePort 		= 'ViaPort[]';							// Field ID Port
	var sFieldNameEta 		= 'ViaPortEta[]';						// Field ID ETA
	var sFieldNameEtd 		= 'ViaPortEtd[]';						// Field ID ETD
	var VTbRow 				= VTb.insertRow(nLfdPortNr);			// Row erzeugen
	VTbRow.setAttribute('id', sRowName);							// Row ID festlegen

	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	VTbElement.setAttribute('name', sFieldNamePort);				// Input Feld Name
	VTbElement.setAttribute('id', sFieldNamePort);					// Input Feld ID
	VTbElement.value = 'none';										// Input Feld Default Value

	var VTbCell1 	= VTbRow.insertCell(0);							// Tab Zelle einfuegen
	VTbCell1.style.border='0px solid';								// Zellenrahmen
	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
	VTbCell1.appendChild(VTbElement);								// Element anlegen

	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	VTbElement.setAttribute('name', sFieldNameEta);					// Input Feld Name
	VTbElement.setAttribute('id', sFieldNameEta);					// Input Feld ID
	VTbElement.style.width = '70px';

	var VTbCell1 	= VTbRow.insertCell(1);							// Tab Zelle einfuegen
	VTbCell1.style.border='0px solid';								// Zellenrahmen
	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
	VTbCell1.appendChild(VTbElement);								// Element anlegen

	var VTbElement 	= document.createElement('input'); 				// Input Feld erzeugen
	VTbElement.setAttribute('name', sFieldNameEtd);					// Input Feld Name
	VTbElement.setAttribute('id', sFieldNameEtd);					// Input Feld ID
	VTbElement.style.width = '70px';

	var VTbCell1 	= VTbRow.insertCell(2);							// Tab Zelle einfuegen
	VTbCell1.style.border='0px solid';								// Zellenrahmen
	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
	VTbCell1.appendChild(VTbElement);								// Element anlegen

	var VTbElement 	= document.createElement('leer'); 				// Feld erzeugen
	VTbElement.setAttribute('name', 'leer');						// Feld Name
	VTbElement.setAttribute('id', 'leer');							// Feld ID

	var VTbCell1 	= VTbRow.insertCell(3);							// Tab Zelle einfuegen
	VTbCell1.style.border='0px solid';								// Zellenrahmen
	VTbCell1.setAttribute('id', sCelName);							// Zellen ID
	VTbCell1.appendChild(VTbElement);								// Element anlegen

	nLfdPortNr++;
} // AddViaPortField()


function ajax_call_back(name, value) 
{
	switch (name) 
	{
		case 'IMO':
			var ajax = new sack();
			var url = 'ajax-get-data.php?src=ImoByVesselName&vesselname='+value;
			ajax.requestFile = url;
			ajax.onCompletion = function() 
			{
				// Antwort von Ajax abholen
				var content = ajax.response;
				DeleteVesselFields();
				var o = document.getElementById('IMO');
				if (o) 
				{
					o.value = content;
					ajax_call_back('vessel_data', content);
				}
			};
			ajax.runAJAX();
			break;

		case 'vessel':
			var ajax = new sack();
			var url = 'ajax-get-data.php?src=VesselNameByImo&imo='+value;
			ajax.requestFile = url;
			ajax.onCompletion = function() 
			{
				// Antwort von Ajax abholen
				var content = ajax.response;
			 	DeleteVesselFields();
				var o = document.getElementById('VesselInContract');
				if (o) 
				{
				 	o.value = content;
					ajax_call_back('vessel_data', value);
				}
			};
			ajax.runAJAX();
			break;

		case 'VesselInContract':
			var ajax = new sack();
			var url = 'ajax-get-data.php?src=VesselInContract&ID='+value;
			ajax.requestFile = url;
			ajax.onCompletion = function() 
			{
				// Antwort von Ajax abholen
				var content = ajax.response;
				DeleteVesselFields();
				var o = document.getElementById('IMO');
				if (o) 
				{
					o.value = content;
					ajax_call_back('vessel_data', content);
				}
			};
			ajax.runAJAX();
			break;

		case 'vessel_data':
			var ajax = new sack();
			var url = 'ajax-get-data.php?src=VesselDataByImo&imo='+value;
			ajax.requestFile = url;
			ajax.onCompletion = function() 
			{
				// Antwort von Ajax abholen
				var content = ajax.response;
				var aContent = new Array();
				aContent = json_decode(content);
				FillVesselFields(aContent);
			};
			ajax.runAJAX();
			break;

		default: 													// unknown
			break;
	} // switch()
} // ajax_call_back()


function CalcBordingTimeDiff()
{
	var sBoardingEta	= GetDocumentValueById('BoardingEta', 0);		// Entry Point Day
	var sBoardingTime	= GetDocumentValueById('BoardingTime', 0);		// Entry Point Time
	var sDropOffEta		= GetDocumentValueById('DropOffEta', 0);		// Drop Off Day
	var sDropOffTime	= GetDocumentValueById('DropOffTime', 0);		// Drop Off Time
	var nCtrWithoutPmsc = GetDocumentValueById('CtrWithoutPmsc', 0);	// Flag Mit/Ohne PMSC

	if (nCtrWithoutPmsc == 1)										// Ohne PMSC + Abrechnung
	{
		sBoardingTime = '00:00';									// Zeit fix setzen
		sDropOffTime  = '00:00';									// Zeit fix setzen
	}

	if ((sBoardingEta	!= '') 	&&
		(sBoardingTime	!= '')	&&
		(sDropOffEta 	!= '')	&&
		(sDropOffTime	!= ''))
	{
		sBoardingEta = sBoardingEta.split('.');						// Datum zerlegen
		sBoardingEta[0] = parseInt(sBoardingEta[0], 10);			// Tag erzeugen
		sBoardingEta[1] = parseInt(sBoardingEta[1], 10) - 1;		// Monat korrigieren + erzeugen

		if (sBoardingTime.indexOf('.', 0) > -1)						// Zeit mit . getrennt
		{
			sBoardingTime = sBoardingTime.split('.');				// Zeit zerlegen
			sBoardingTime[0] = parseInt(sBoardingTime[0], 10);		// Stunde erzeugen
			sBoardingTime[1] = parseInt(sBoardingTime[1], 10);		// Minute erzeugen
		}
		else														// Zeit mit : getrennt
		{
			sBoardingTime = sBoardingTime.split(':');				// Zeit zerlegen
			sBoardingTime[0] = parseInt(sBoardingTime[0], 10);		// Stunde erzeugen
			sBoardingTime[1] = parseInt(sBoardingTime[1], 10);		// Minute erzeugen
		}

		sDropOffEta = sDropOffEta.split('.');						// Datum zerlegen
		sDropOffEta[0] = parseInt(sDropOffEta[0], 10);				// Tag erzeugen
		sDropOffEta[1] = parseInt(sDropOffEta[1], 10) - 1;			// Monat korrigieren + erzeugen

		if (sDropOffTime.indexOf('.', 0) > -1)						// Zeit mit . getrennt
		{
			sDropOffTime = sDropOffTime.split('.');					// Zeit zerlegen
			sDropOffTime[0] = parseInt(sDropOffTime[0], 10);		// Stunde erzeugen
			sDropOffTime[1] = parseInt(sDropOffTime[1], 10);		// Minute erzeugen
		}
		else														// Zeit mit . getrennt
		{
			sDropOffTime = sDropOffTime.split(':');					// Zeit zerlegen
			sDropOffTime[0] = parseInt(sDropOffTime[0], 10);		// Stunde erzeugen
			sDropOffTime[1] = parseInt(sDropOffTime[1], 10);		// Minute erzeugen
		}

		var StartDate	= new Date(sBoardingEta[2], sBoardingEta[1], sBoardingEta[0], sBoardingTime[0], sBoardingTime[1]);	// Neues Datumsobjekt
		var EndDate		= new Date(sDropOffEta[2], sDropOffEta[1], sDropOffEta[0], sDropOffTime[0], sDropOffTime[1]);	// Neues Datumsobjekt

		if (EndDate < StartDate)
		{
			alert('Incorrect date/time order.');					// Fehlerhinweis
		}
		else
		{
			if (nCtrWithoutPmsc == 0)								// Mit PMSC + Abrechnung
			{
				var nDatediff 	= (EndDate - StartDate) / 1000;		// Weil millisek, durch 1000
				var nStd 	= Math.floor(nDatediff / 3600);			// Stunden berechnen
				var nMin 	= Math.floor((nDatediff % 3600) / 60);	// Minuten berechnen

				if ((isMESZ(StartDate) == true) && (isMESZ(EndDate) == false))	// Start Sommerzeit - End Winterzeit
					nStd--;

				if ((isMESZ(EndDate) == true) && (isMESZ(StartDate) == false))	// Start Winterzeit - End Sommerzeit
					nStd++;

				if (nStd < 0)
					document.getElementById('TotalTime').value = '';			// Total Time loeschen
				else
					document.getElementById('TotalTime').value = nStd+':'+nMin;	// Total Time setzen
			}
			else													// Ohne PMSC + Abrechnung
			{
				var nDatediff 	= Math.round((EndDate - StartDate)/(1000*60*60*24));
				document.getElementById('TotalTime').value = nDatediff;		// Total Time loeschen
			}
		}
	}
	else
		document.getElementById('TotalTime').value = '';			// Total Time loeschen
} // CalcBordingTimeDiff()


function isMESZ(d)													// Sommer-/ Winterzeit
{
	var df = typeof(d) == "object" ? d : d == "" ? new Date() : new Date(d);
	return (df.getTimezoneOffset() - (new Date("2000/1/1")).getTimezoneOffset() != 0);
} // isMESZ()


function CancelContract(nMenuID, nContrRefId, nContractId, nList)
{
	var width	= 1535;
	var height	= 950;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('Contracts.php?B='+nMenuID+'&li='+nList+'&p=1&cl=0&CoId='+nContractId+'&mode=can', 'Contract', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // CancelContract()


function CancelEdit(nMenuID, nList, nCRep)
{
	var messagebox = 'Cancelling means the data you have entered since the last saving will be lost!\n ' +
    				 'Do you really want to cancel?';
	if (confirm(messagebox) == false)
		return;

	document.data.action='Contracts.php?B='+nMenuID+'&mode=cancel&cl=0&li='+nList+'&CRep='+nCRep+'';
	document.data.submit();
} // CancelEdit()


function CancelFilter(obj, nMenuID, nList, nReederID) 
{
	var idx = obj.selectedIndex;
	var selected = obj.options[idx].value;
	var o = document.getElementById('reading');
	if (o) 
	{
		o.innerHTML = 'reading data ...';
	}
	document.data.action='Contracts.php?B='+nMenuID+'&li='+nList+'&cf='+selected+'&sm='+nReederID+'';
	document.data.submit();
} // CancelFilter()


function ChangeGuardconContact(nMenuId, nReederId, nId, nContractRefId, nDirekt)
{
	var nDirekt = (nDirekt == null) ? 0 : nDirekt;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben

	if (nDirekt == '1')
	{
		var width	= 600;
		var height	= 670;
	}
	else
	{
		var width	= 600;
		var height	= 400;
	}
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('ContractGuardconB3.php?B='+nMenuId+'&u='+nReederId+'&key='+nId+'&c='+nContractRefId+'&d='+nDirekt+'', 'ContrGuardconB3', 'top='+top+', left='+left+', width='+width+'px, height='+height+'px, alwaysRaised=yes, scrollbars=yes, resizable=yes, toolbar=no, menubar=no, titlebar=no, location=no, status=no');
} // ChangeGuardconContact()


function CheckConcludeWithProposal(nValue)
{
	if (nValue > 0)
		ActivateConcludeButton(false);
	else
		ActivateConcludeButton(true);
} // CheckConcludeWithProposal()


function CheckContractDate(nDate, Dieses)
{
	if (nDate.length < 9)								// Falsches Format
	{
		alert('Wrong form of Date. Please use DD.MM.YYYY');		// Hinweis ausgeben
		if (Dieses != '')
			document.getElementById(Dieses.id).value = "";		// Feld loeschen
		return false;											// + zurueck
	}
	
	Datum = nDate.split('.');							// Datum zerlegen
	Datum[0] = parseInt(Datum[0], 10);					// Tag erzeugen
	Datum[1] = parseInt(Datum[1], 10) - 1;				// Monat korrigieren + erzeugen

	NewDate = new Date(Datum[2], Datum[1], Datum[0]);		// Neues Datumsobjekt
	if (NewDate.getDate() == Datum[0] && NewDate.getMonth() == Datum[1] && NewDate.getFullYear() == Datum[2])
	{
		Jetzt = new Date();

		if (NewDate < Jetzt)
		{
			alert('Date in past.');						// Vergangenheit

			if (Dieses != '')
				document.getElementById(Dieses.id).value = "";	// Feld loeschen

			return false;								// zurueck mit Fehler
		}
	}
	else												// Ungueltiges Datum
	{
		alert('Wrong Date');							// Hinweis ausgeben
		if (Dieses != '')
			document.getElementById(Dieses.id).value = "";	// Feld loeschen
		return false;									// zurueck
	}
	return true;
} // CheckContractDate()


function CheckEntryDate(nDate, Dieses, nWithFuture, bDelField)
{
	var bDelField = (bDelField == null) ? true : bDelField;			// es gibt in JS kein default, deshalb hier (true) setzen, wenn nicht uebergeben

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
			if (Jetzt > NewDate)									// Datum > akt. Datum
				alert('Must be Future Date.');						// Zukunft
		}
	}
	else															// Ungueltiges Datum
	{
		alert('Wrong Date');										// Hinweis ausgeben
		if ((Dieses != '') && (bDelField == true))
			document.getElementById(Dieses.id).value = "";			// Feld loeschen
		return false;												// zurueck Fehler
	}

	return true;													// zurueck Ok
} // CheckEntryDate()


function CheckFreeboard(value, id)
{
	value = value.replace(",", ".");
	CheckNumeric(value, id, true);

	if (value > 15)
		alert('Please Check Freeboard Value!');
} // CheckFreeboard()


function CheckNumeric(value, id, bDelField)
{
	var bDelField = (bDelField == null) ? true : bDelField;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben

	if (value.match('^([-]?[0-9]{1,}[,.]?[0-9]{0,2})$'))
	{
		return true;
	}
	else
	{
		alert('please use numeric character!');
		if (bDelField == true)
			document.getElementById(id).value = "";

		return false;
	}
} // CheckNumeric()


function CheckSpeed(value, id)
{
	value = value.replace(",", ".");
	CheckNumeric(value, id, true);

	if (value > 30)
		alert('Speed of ship more than 30 knots!');

	if (value < 10)
		alert('Speed of ship less than 10 knots!');

	var nDefSpeed = GetDocumentValueById('VesselSpeed', 0);
	if (Math.abs(nDefSpeed - value) > 2)
		alert('Check Speed! (Difference to base data is too large)');
} // CheckFreeboard()


function ChkLastAction(sFieldId)
{
	document.getElementById(sFieldId).value = '1';
} // ChkLastAction()


function ContractBack2Menu()
{
	var s = 'You will loose your changes which are not yet saved! \n' +
    'Still proceed?';

	if (confirm(s) == false)
		return;

	document.data.action='Menu.php';
	document.data.submit();
} // ContractBack2Menu()


function ContractCancelYesNo(Dieses, nMenuID, nList, nContractId)
{
	document.data.action='Contracts.php?B='+nMenuID+'&li='+nList+'&p=1&cl=0&CoId='+nContractId+'&mode=can';
	document.data.submit();
} // ContractCancelYesNo()


function ContractClose(nMenuID, nListe, nCancelFilter, sDbOrder, nSCNo, sDateFrom, sDateTo)
{
	var sDbOrder 	  = (sDbOrder == 'c.ID DESC') 	? '' : sDbOrder;
	var nCancelFilter = (nCancelFilter == null) 	? '' : nCancelFilter;
	var nSCNo		  = (nSCNo == null) 			? '' : nSCNo;

	if ((nCancelFilter != '9') &&
		(nCancelFilter != '11'))
	{
		if ((nCancelFilter != null) &&
			(nSCNo == null))
		{
			window.opener.document.data.action='Contracts.php?B='+nMenuID+'&x=1&li='+nListe+'&orderby='+sDbOrder+'&cf='+nCancelFilter+''; // Refresh des Opener Windows
		}
		else
		{
			window.opener.document.data.action='Contracts.php?B='+nMenuID+'&x=1&li='+nListe+'&orderby='+sDbOrder+'&SCNo='+nSCNo+'&df='+sDateFrom+'&dt='+sDateTo+'&cf='+nCancelFilter+'';		// Refresh des Opener Windows
		}

		window.opener.document.data.submit();
	}

	window.close();
} // ContractClose()


function ContractConcluded(nMenuID, nCDBID, nListe, sWer)
{
	var messagebox = 'Are you sure you want to conclude this contract?';
	if (confirm(messagebox) == false)
		return;

	document.data.action='Contracts.php?B='+nMenuID+'&mode=con&con='+nCDBID+'&li='+nListe+'&cl=0&sw='+sWer+'';
	document.data.submit();
} // ContractConcluded()


function ContractDateOk(Dieses)
{
	if (CheckContractDate(Dieses.value, Dieses) == false)
		return;

	Etd = new String();
	Etd = Dieses.id;
	Eta = new String();
	Eta = Dieses.id;

	if (Etd.substr(0, 10) == 'ViaPortEtd')
		Eta = Etd.replace('ViaPortEtd', 'ViaPortEta');

	sEtaDate = document.getElementById(Eta).value;
	sEtdDate = Dieses.value;
	sEtaDatum = sEtaDate.split('.');								// Datum zerlegen
	sEtaDatum[0] = parseInt(sEtaDatum[0], 10);						// Tag erzeugen
	sEtaDatum[1] = parseInt(sEtaDatum[1], 10) - 1;					// Monat korrigieren + erzeugen
	EtaDate = new Date(sEtaDatum[2], sEtaDatum[1], sEtaDatum[0]);	// Neues Datumsobjekt

	sEtdDatum = sEtdDate.split('.');								// Datum zerlegen
	sEtdDatum[0] = parseInt(sEtdDatum[0], 10);						// Tag erzeugen
	sEtdDatum[1] = parseInt(sEtdDatum[1], 10) - 1;					// Monat korrigieren + erzeugen
	EtdDate = new Date(sEtdDatum[2], sEtdDatum[1], sEtdDatum[0]);	// Neues Datumsobjekt

	if (EtaDate > EtdDate)
	{
		alert('ETA date must be before ETD!');
		document.getElementById(Dieses.id).value = '';
		return;
	}	

	return;
} // ContractDateOk()


function ContractDeclined(nMenuID, nCDBID, nListe, sWer)
{
	var messagebox = 'Are you sure you want to decline this contract?';
	if (confirm(messagebox) == false)
		return;

	document.data.action='Contracts.php?B='+nMenuID+'&mode=dec&dec='+nCDBID+'&cl=0&li='+nListe+'&sw='+sWer+'';
	document.data.submit();
} // ContractDeclined()


function ContractOpenUpload(nMenuID, sFileKat, nClientId, sOriginalfile) 
{
	return window.open('SimpleUpload.php?B='+nMenuID+'&lst='+sOriginalfile+'&filekat='+sFileKat+'&client='+nClientId, '_blank', 'dependent=no, resizable=no, left=80, width=600, height=240');
} // ContractOpenUpload()


function ContractPricingDetails(nMenuID, sRoleID, nPricingID, nList, nCancelFilter)
{
 	var width	= 1340;
	var height	= 890;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	nDbId = document.getElementById('cDbId').value;
	window.open('ContractPricing.php?B='+nMenuID+'&key='+nDbId+'&pi='+nPricingID+'&r='+sRoleID+'&li='+nList+'&cf='+nCancelFilter+'', 'ContractPricing', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
} // ContractPricingDetails()


function ContrRegLineMouseOut(Dieses) 
{
	Dieses.style.color = "#000000";
} // ContrRegLineMouseOut()


function ContrRegLineMouseOver(Dieses) 
{
	Dieses.style.color = "#FF0000";
} // ContrRegLineMouseOver()


function ContractReOpen(nMenuID, nCDBID, nListe, sReopenArt)
{
	var messagebox = 'Are you sure you want to reopen this contract?';
	if (confirm(messagebox) == false)
		return;

	ChkLastAction('ReOpenChange');
	document.data.action='Contracts.php?B='+nMenuID+'&mode='+sReopenArt+'&'+sReopenArt+'='+nCDBID+'&li='+nListe+'&cl=0';
	document.data.submit();

	alert('Contract is reopen now!');
} // ContractReOpen()


function ContractSaveSend(nMenuID, nListe, nLock)
{
	var nLock = (nLock == null) ? 0 : nLock;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben

	document.data.action='Contracts.php?B='+nMenuID+'&mode=save&cl=0&li='+nListe+'&l='+nLock+'';
	document.data.submit();

	if (nListe != '11')
	{
		window.opener.document.data.action='Contracts.php?B='+nMenuID+'&x=1&li='+nListe+'';		// Refresh des Opener Windows
		window.opener.document.data.submit();
	}
} // ContractSaveSend()


function ContractWithdrawn(nMenuID, nCDBID, nListe, sWer)
{
	var messagebox = 'Are you sure you want to withdraw this contract?';
	if (confirm(messagebox) == false)
		return;

	document.data.action='Contracts.php?B='+nMenuID+'&mode=cwd&cwd='+nCDBID+'&cl=0&li='+nListe+'&sw='+sWer+'';
	document.data.submit();
} // ContractWithdrawn()


function ContractWithdrawnSCNo(nMenuID, nSCNo, nListe, sWer, nBack2Report)
{
	var messagebox = 'Are you sure you want to withdraw this contract?';
	if (confirm(messagebox) == false)
		return;

	document.data.action='Contracts.php?B='+nMenuID+'&mode=cwdscno&SCNo='+nSCNo+'&li='+nListe+'&sw='+sWer+'&CRep='+nBack2Report+'&cf=0';
	document.data.submit();
} // ContractWithdrawnSCNo()


function CreateTmpShowAccess(nMenuID, sCoId, nContractRefId, nCompanyID)
{
 	var width	= 600;
	var height	= 500;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('ContractsShowAccess.php?B='+nMenuID+'&CoId='+sCoId+'&key='+nContractRefId+'&cpy='+nCompanyID+'', 'ContractAccess', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // CreateTmpShowAccess()


function DeleteTmpContract(nMenuID, nTmpId)
{
	self.location='Contracts.php?B='+nMenuID+'&mode=rtc&li=10&rv='+nTmpId+''; 
} // DeleteTmpContract()


function DeleteVesselFields()
{
	document.getElementById('YearBuild').value = "";
	document.getElementById('VesselType').value = "";
	document.getElementById('VesselLength').value = "";
	document.getElementById('VesselWidth').value = "";
} // DeleteVesselFields()


function DisableButton(nButtonId, way, info)
{
	document.getElementById(nButtonId).disabled = way;
} // DisableButton()


function EditModus(nMenuID, nListe, sCoId, nCRep)
{
	document.data.action='Contracts.php?B='+nMenuID+'&mode=edit&cl=0&li='+nListe+'&CRep='+nCRep+'';
	document.data.submit();
} // EditModus()


function FillVesselFields(aContent)
{
	document.getElementById('YearBuild').value 		= aContent['year_of_building']	!= "" ?  aContent['year_of_building']	: document.getElementById('YearBuild').value 	= "";
	document.getElementById('VesselType').value 	= aContent['ShipType'] 			!= "" ?  aContent['ShipType'] 			: document.getElementById('VesselType').value 	= "";
	document.getElementById('VesselLength').value 	= aContent['length']			!= "" ?  aContent['length'] 			: document.getElementById('VesselLength').value = "";
	document.getElementById('VesselWidth').value 	= aContent['width']				!= "" ?  aContent['width'] 				: document.getElementById('VesselWidth').value 	= "";
	document.getElementById('VesselSpeed').value 	= aContent['speed']				!= "" ?  aContent['speed'] 				: document.getElementById('VesselSpeed').value 	= "";
	document.getElementById('VesselFlag').value 	= aContent['Country']			!= "" ?  aContent['Country'] 			: document.getElementById('VesselFlag').value 	= "";
	document.getElementById('FlagId').value 		= aContent['flag']				!= "" ?  aContent['flag'] 				: document.getElementById('FlagId').value 		= "0";
	document.getElementById('PuIClub').value 		= aContent['PuIName']			!= "" ?  aContent['PuIName'] 			: document.getElementById('PuIClub').value 		= "";
} // FillVesselFields()


function ListContractSCNo(nMenuID, nSCNo, nList, nCancelFilter, sDateFrom, sDateTo, sDbOrder, nBack2Report)
{
	self.location='Contracts.php?B='+nMenuID+'&li='+nList+'&CRep='+nBack2Report+'&SCNo='+nSCNo+'&df='+sDateFrom+'&dt='+sDateTo+'&cf='+nCancelFilter+''; 
} // ListContractSCNo()


function ListPricings(aPricingSum, nAnz, nContrRefId)
{
	var sText = '';
	nAnz = parseInt(nAnz);
	nContrRefId = parseInt(nContrRefId);

	for (i = 1; i <= nAnz; i++)
	{
		var nSum = aPricingSum[nContrRefId][i]['GrandTotal'];
		nSum = parseInt(nSum);
		nSum = showNumber(nSum, 2, ',', '.');

		sText = sText +'Proposal'+i+' = ';
		sText = sText +nSum+'\n';
	} // for

	alert(sText);
} // ListPricings()


function LockLumpsumAgreement(nMenuID, nList, nContractRefId)
{
	document.data.action='Contracts.php?B='+nMenuID+'&li='+nList+'&CRep=0&cl=0&p=1&CoId='+nContractRefId+'&l=1&fix=1';
	document.data.submit();
} // LockLumpsumAgreement()


function LockStatement(nMenuID, nListe, sField)
{
	var messagebox = 'This will lock the Statement Fields and initiate an invoice if times are equal.!\n ' +
					 'You really want to lock Statement times now ?';

	if (confirm(messagebox) == false)
		return;

	if (sField == 'capt')
		ChkLastAction('StatementLockSo');
	else if (sField == 'pmsc')
		ChkLastAction('StatementLockPmsc');

	ContractSaveSend(nMenuID, nListe, 1);
} // LockStatement()


function OpenContract(nMenuID, nContractId, nList, nCancelFilter, sDbOrder, nSCNo, sDateFrom, sDateTo, nBack2Report)
{
 	var width	= 1535;
	var height	= 950;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('Contracts.php?B='+nMenuID+'&li='+nList+'&p=1&cl=0&CRep='+nBack2Report+'&CoId='+nContractId+'&cf='+nCancelFilter+'&orderby='+sDbOrder+'&SCNo='+nSCNo+'&df='+sDateFrom+'&dt='+sDateTo+'', 'Contract', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // OpenContract()


function OpenContractLastAction(nMenuID, nContrRefId, nList, nCancelFilter, nBack2Report)
{
 	var width	= 1000;
	var height	= 420;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('ContractLastAction.php?B='+nMenuID+'&CoId='+nContrRefId+'&li='+nList+'&cf='+nCancelFilter+'&CRep='+nBack2Report+'', 'LastAction', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // OpenContractLastAction()


function OpenFrameContract(nMenuID, nList)
{
 	var width	= 724;
	var height	= 430;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('FrameContracts.php?B='+nMenuID+'&li='+nList+'','FrameContract', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
} // OpenFrameContract()


function OpenInvoice(nMenuId, nContractRefId, nList, sBack, nInvId, sAdd)
{
	var nAdd	= (sAdd == null) 	? 0 : 1;					// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
	sBack == '' ? sBack = 0 : '';
	var width	= 1350;
	var height	= 890;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('FinalInvoiceAdd.php?B='+nMenuId+'&key='+nContractRefId+'&li='+nList+'&i='+nInvId+'&a='+nAdd+'', 'FinalInvoiceAdd', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
} // OpenInvoice()


function OpenMissionFolder(nMenuID, sCoId, nList)
{
 	var width	= 1420; //1280;
	var height	= 800;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('MissionFolder.php?B='+nMenuID+'&c='+sCoId+'&li='+nList+'','MissionFolder', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
} // OpenMissionFolder()


function OpenPostReports(nMenuID, sCoId, nList)
{
 	var width	= 1200;
	var height	= 800;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('ContractPostReports.php?B='+nMenuID+'&c='+sCoId+'&li='+nList+'','PostReports', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
} // OpenPostReports()


function OpenTerms(nMenuID, nContractId, nList, sP, cId, sBack, nWestafrica, nIndianOcean)
{
	sBack == '' ? sBack = 0 : '';

	window.open('ContractTerms.php?B='+nMenuID+'&li='+nList+'&p='+sP+'&cl=0&CoId='+nContractId+'&CRep='+sBack+'&cId='+cId+'&wa='+nWestafrica+'&io='+nIndianOcean+'','ContractTerms','left=80,width=1350,height=900,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no'); 
} // OpenTerms()


function OpenTmpContract(nMenuID, nTmpId, nList, nReederId, sDbOrder)
{
	self.location='Contracts.php?B='+nMenuID+'&li='+nList+'&CoId='+nTmpId+'&sm='+nReederId+'&orderby='+sDbOrder+''; 
} // OpenTmpContract()


function OpenTimezones(nMenuID)
{
 	var width	= 400;
	var height	= 315;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('ShowTimezones.php?B='+nMenuID+'','Timezones', 'top='+top+',left='+left+',width='+width+'px,height='+height+'px,scrollbars=yes,resizable=yes,toolbar=no,menubar=no,location=no,status=no');
} // OpenTimezones()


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


function PerformContractGuardcon(sMode, nMenuId, nTmp, nChange, nSaved, nDirekt)
{
	var nTmp	= (nTmp == null) 	? 0 : nTmp;							// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
	var nChange	= (nChange == null) ? 0 : nChange;						// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
	var nSaved	= (nSaved == null)  ? 0 : nSaved;						// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
	var nDirekt	= (nDirekt == null)  ? 0 : nDirekt;						// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
	var sFile	= "ContractGuardconB3.php";
	var bGo		= false;

	switch (sMode)
	{
		case 'Cancel':
			bGo = true;
			break;
	
		case 'Close':
			window.opener.document.getElementById('GuardconBox3ID').value = document.getElementById('NewID').value;
			window.opener.document.getElementById('GuardconBox3Typ').value = '2';
			window.opener.document.getElementById('ChartererID').value = document.getElementById('NewID').value; //'0';

			if ((document.getElementById('B3NameL1').value != '') && (nSaved == '1') && (nDirekt == '0'))
			{
				RemoveOptions(window.opener.document.getElementById('ChartererID')); // Box loeschen
				var dd = window.opener.document.getElementById('ChartererID');		// Neuen Eintrag in Dropdown
				var aryOptions = dd.getElementsByTagName('OPTION');					//	Box schreiben
				var opt = document.createElement('OPTION');
				opt.appendChild(document.createTextNode(document.getElementById('B3NameL1').value));
				opt.value = aryOptions.length;
				dd.appendChild(opt);
				dd.selectedIndex = opt.value
			}
			window.close();
			break;
	
		case 'Save':
			bGo = true;
			break
	} // switch

	if (bGo == true)
	{
		document.data.action=sFile+'?B='+nMenuId+'&mode='+sMode+'&u='+nTmp+'&key='+nChange+'';
		document.data.submit();
	}
} // PerformContractGuardcon()


function PrintContract(nMenuID, nListe, sCoId, nCDbId)
{
 	var width	= 900;
	var height	= 900;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('ContractPrint.php?B='+nMenuID+'&mode=print&cl=0&CoId='+sCoId+'&key='+nCDbId+'&li='+nListe+'', 'ContractPrint', 'top='+top+', left='+left+', width='+width+'px, height='+height+'px, alwaysRaised=yes, scrollbars=yes, resizable=yes, toolbar=no, menubar=no, titlebar=no, location=no, status=no');
} // PrintContract()


function PrintPriceList(nMenuID, nSCNo, nListe, sWer, nBack2Report)
{
	document.data.action='Contracts.php?B='+nMenuID+'&mode=ppl&SCNo='+nSCNo+'&li='+nListe+'&sw='+sWer+'&CRep='+nBack2Report+'&cf=0';
	document.data.submit();
} // PrintPriceList()


function ProposeContract(nMenuID, nListe, nCoId)
{
	document.data.action='Contracts.php?B='+nMenuID+'&mode=save&li='+nListe+'&CoId='+nCoId+'';
	document.data.submit();
} // ProposeContract()


function RemoveOptions(selectbox)
{
    var i;
    for(i = selectbox.options.length - 1 ; i >= 0 ; i--)
    {
        selectbox.remove(i);
    } // for
} // RemoveOptions()


function SelReeder(obj, nMenuID, nList, nCancelFilter, nCtrWithoutPmsc, nRegFilterId)
{
	var idx		 = obj.selectedIndex;
	var selected = obj.options[idx].value;
	var sPar	 = nCtrWithoutPmsc == 1 ? '&CwoP=y' : '';
	var o = document.getElementById('reading');
	if (o)
		o.innerHTML = 'reading data ...';
	 self.location='Contracts.php?B='+nMenuID+'&li='+nList+'&sm='+selected+'&cf='+nCancelFilter+sPar+'&RF='+nRegFilterId+''; 
} // SelReeder()


function SendGeneralRemark(nMenuId, nList, nSCNo)
{
 	var width	= 1000;
	var height	= 400;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('GenRemark2Contract.php?B='+nMenuId+'&scn='+nSCNo+'&li='+nList+'', 'TextTemplates', 'top='+top+', left='+left+', width='+width+'px, height='+height+'px, alwaysRaised=yes, scrollbars=yes, resizable=yes, toolbar=no, menubar=no, titlebar=no, location=no, status=no');
} // SendGeneralRemark()


function SetAllPmscCheck(Dieses, nPmscKey)
{
	for (var item in aPmscKeys)
	{
		var sId = aPmscKeys[item];
		var PmscId = 'PmscId['+sId+']';
		document.getElementById(PmscId).checked = true;
	} // for
} // SetAllPmscCheck()


function SetApproveByPmsc(nMenuID, nContrRefId, nId, nList, nCancelFilter)
{
	document.data.action='Contracts.php?B='+nMenuID+'&li='+nList+'&cf='+nCancelFilter+'';
	document.data.submit();
} // SetApproveByPmsc()


function SetWaIoRegion(Dieses, nMenuID, nList)
{
	var nRF = 0;

	switch (Dieses.id)
	{
		case "SelWestafrica":
			nRF = 1;
			break;

		case "SelIndianOcean":
			nRF = 2;
			break;

	} // switch

	document.data.action='Contracts.php?B='+nMenuID+'&li='+nList+'&RF='+nRF+'';
	document.data.submit();
} // SetWaIoRegion()


function ShowComplRemHistory(nContrRefId)
{
	var nContrRefId = parseInt(nContrRefId);

//	alert('Contracts: ShowComplRemHistor - nContrRefId('+nContrRefId+')');
} // ShowComplRemHistory()


function ShowFilter(nList, nMenuID)
{
	document.data.action='Contracts.php?B='+nMenuID+'&li='+nList+'';
	document.data.submit();
}


function ShowPmsc(nMenuId, nRegionId)
{
	if (nRegionId == 0)
		return;

	nFlagId = document.data.FlagId.value;

	if ((nFlagId == '') || 
		(nFlagId == '0') ||
		(nFlagId == 'undefined'))
	{
		alert('Please select ship before selecting PMSC.');
		return;
	}

	Pmsc4Contractfenster = window.open('SelectPmsc4Contract.php?B='+nMenuId+'&key='+nRegionId+'&f='+nFlagId+'', 'ContractPMSC', "dependent=yes, width=1061, height=658, status=no, scrollbars=yes, resizable=no");
	Pmsc4Contractfenster.focus();

} // ShowPmsc()


function ShowTitleAdd(sText, sId)
{
	document.getElementById(sId).innerHTML = sText;
} // ShowTitleAdd()


function TempSaveContract(nMenuID, nListe, nCoId, nReederId)
{
	if (nCoId == '')
	{
		var sEingabe;
		sEingabe = window.prompt("Save as","Temp Contract");

		if ((sEingabe != null) &&
				(sEingabe != ''))
		{
			document.data.action='Contracts.php?B='+nMenuID+'&mode=tsv&li='+nListe+'&tsn='+sEingabe+'&sm='+nReederId+'';
			document.data.submit();
		}
	}
	else
	{
		document.data.action='Contracts.php?B='+nMenuID+'&mode=tsv&li='+nListe+'&CoId='+nCoId+'&sm='+nReederId+'';
		document.data.submit();
	}
} // TempSaveContract()


function TogglePmscNoPmsc(Dieses, sOriginalFile, nMenuID, nListe, nReederId)
{
	if (document.getElementById(Dieses.id).checked == true)
	{
		//alert('Contract - TogglePmscNoPmsc: checked');
		var tp = 1;
	}
	else
	{
		//alert('Contract - TogglePmscNoPmsc:not checked');
		var tp = 0;
	}

	document.getElementById('CtrWithoutPmsc').value = tp;
	document.data.action=sOriginalFile+'?B='+nMenuID+'&li='+nListe+'&sm='+nReederId+'&tp='+tp+'';
	document.data.submit();
} // TogglePmscNoPmsc(()


function UncompleteContract(nMenuID, nContrRefId, nContractId, nList, nReederId)
{
	document.data.action='Contracts.php?B='+nMenuID+'&mode=uncom&li='+nList+'&sm='+nReederId+'&CoId='+nContractId+'&cDbId='+nContrRefId+'';
	document.data.submit();
} // UncompleteContract()


function UnlockStatement(nMenuID, nListe, sField)
{
	var messagebox = 'This will Unlock the Statement Fields!\n ' +
					 'You really want to Unlock these Statements now ?';

	if (confirm(messagebox) == false)
		return;

	if (sField == 'capt')
		ChkLastAction('StatementUnLockSo');
	else if (sField == 'pmsc')
		ChkLastAction('StatementUnLockPmsc');

	document.data.action='Contracts.php?B='+nMenuID+'&cl=0&li='+nListe+'&ul='+sField+'';
	document.data.submit();
} // UnlockStatement()


function ViewInvoices(nMenuId, nRoleId, nInvoiceId, nContrRefId, sSo, sPmsc, sMrq)
{
	switch (nRoleId)
	{
		case 'A':													// Shipmanager
			window.open('ShowPdfFile.php?B='+nMenuId+'&f='+sSo+'&key='+nContrRefId+'&Fix=1', 	'ShowFileSo',   'left=80, width=1240, height=890, scrollbars=yes, resizable=yes, toolbar=no, menubar=no, location=no, status=no');
			break;
		case 'C':													// PMSC
			window.open('ShowPdfFile.php?B='+nMenuId+'&f='+sPmsc+'&key='+nContrRefId+'&Fix=1',	'ShowFilePmsc', 'left=80, width=1240, height=890, scrollbars=yes, resizable=yes, toolbar=no, menubar=no, location=no, status=no');
			break;
		case '':													// MRQ
			window.open('ShowPdfFile.php?B='+nMenuId+'&f='+sSo+'&key='+nContrRefId+'&Fix=1', 	'ShowFileSo',   'left=80, width=1240, height=890, scrollbars=yes, resizable=yes, toolbar=no, menubar=no, location=no, status=no');
			window.open('ShowPdfFile.php?B='+nMenuId+'&f='+sPmsc+'&key='+nContrRefId+'&Fix=1',	'ShowFilePmsc', 'left=80, width=1240, height=890, scrollbars=yes, resizable=yes, toolbar=no, menubar=no, location=no, status=no');
			window.open('ShowPdfFile.php?B='+nMenuId+'&f='+sMrq+'&key='+nContrRefId+'&Fix=1',	'ShowFileMrq',  'left=80, width=1240, height=890, scrollbars=yes, resizable=yes, toolbar=no, menubar=no, location=no, status=no');
			break;
	}
} // ViewInvoices()


function ViewTermGuardconP1(nMenuID, nList, sCoId, nCDBID)
{
	var form = window.document.data;
	var hiddenField = document.createElement('input');

	form.setAttribute('method', 'post');
	hiddenField.setAttribute('type', 'hidden');
	hiddenField.setAttribute('name', 'Guardcon');
	hiddenField.setAttribute('value', '1');
	form.appendChild(hiddenField);
	document.body.appendChild(form);
	form.action='ContractPrint.php?B='+nMenuID+'&mode=print&cl=0&CoId='+sCoId+'&key='+nCDBID+'&li='+nList+'';
	form.submit();
} // ViewTermGuardconP1()


function ViewTerms(sPath, sFile) 
{
	if (sPath.lastIndexOf('/') == sPath.length - 1)
		sOpenFile = sPath+sFile;
	else
		sOpenFile = sPath+'/'+sFile;

	window.open(sOpenFile);
} // ViewTerms()


function ViewTextTemplates(nMenuId, nList, nReederId, nWestafrica, nIndianOcean)
{
 	var width	= 1380;
	var height	= 800;
 	var left	= (screen.width  - width) / 2;
	var top		= (screen.height - height) / 2;

	window.open('TextTemplates.php?B='+nMenuId+'&bk=1&u='+nReederId+'&d=Noti&wa='+nWestafrica+'&io='+nIndianOcean+'', 'TextTemplates', 'top='+top+', left='+left+', width='+width+'px, height='+height+'px, alwaysRaised=yes, scrollbars=yes, resizable=yes, toolbar=no, menubar=no, titlebar=no, location=no, status=no');
} // ViewTextTemplates()

