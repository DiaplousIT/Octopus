<?php
//---------------------------------------------------------------------------
//- Name	: 	changelog.php												-
//- Descript:	Aenderungshistorie											-
//-				Versionssnummer Zusammensetzung	 w.x.y-z					-
//-					w - major		- signifikant							-
//-					x - minor		- funktionelle Erweiterung				-
//-					y - patchlevel	- Fehlerbehebung						-
//-					z - buildnummer	- Kompilationsprodukt					-
//-																			-
//-					Hauptversionsnummer										-
//-					(englisch: major release) indiziert meist aeußerst 		-
//-					signifikante Aenderung am Programm – zum Beispiel wenn 	-
//-					das Programm komplett neu geschrieben wurde (zum 		-
//-					Beispiel GIMP 1.x nach 2.x) oder sich bei Bibliotheken 	-
//-					keine Schnittstellenkompatibilität aufrechterhalten		-
//-					lässt.													-
//-																			-
//-					Nebenversionsnummer										-
//-					(englisch: minor release) bezeichnet meistens die 		-
//-					funktionelle Erweiterung des Programms.					-
//-																			-
//-					Revisionsnummer											-
//-					(englisch: patch level) enthält meist Fehlerbehebungen.	-
//-																			-
//-					Buildnummer												-
//-					(englisch: build number) kennzeichnet in der Regel den 	-
//-					Fortschritt der Entwicklungsarbeit in Einzelschritten, 	-
//-					wird also zum Beispiel bei 0001 beginnend mit jedem 	-
//-					Kompilieren des Codes um eins erhöht. 					-
//-					Version 5.0.0-3242 stünde also für das 3242. 			-
//-					Kompilationsprodukt einer Software. 					-
//-																			-
//-					Wir verwenden w.x-z										-
//-																			-
//- created	:	22.07.2009 - B. Fischer										-
//- change	:																-
//---------------------------------------------------------------------------

require_once ('lib/constant.php');  								// Datenbankverbindung aufbauen
require_once ('lib/wuerth.php');									// Lib Funktionen
require_once ('lib/functions.php');									// Lib Funktionen

if ($position != "admin") 
	die();


//---
//- Vars belegen
//---
$sName			= "ChangeLog";										// Name HTML Funktion
$sHelpFile		= "";												// Hilfedatei
$sOriginalFile  = basename(__FILE__);								// Original Filename
$sTitle			= "ChangeLog";										// Tabellentitel


//---
//- HTML Bereich erzeugen
//---
HtmlHeader($sName, $sOriginalFile, $sTitle, $nMenuID);
HtmlBody($aBerechtigung, $nBerID, $nMenuID, $sName, $sTitle, "", $sOriginalFile, $sHelpFile, "", "", "");

echo "</TABLE>\n";
echo "</form>\n";

echo "<TABLE width=100% border=1>\n";
echo "	<TR>\n";
echo "		<TD colspan=2 class=historytext>\n";
echo "			<h4>History</h4>\n";
echo "			<UL>\n";



/*	Tmp Ablage



*/


echo "				<LI><b> 7.07.2021: 2.9-33 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Logo HR Maritime Consultants entfernt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.07.2021: 2.9-32 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - PCASP Suche auf aktive PMSC eingeschraenkt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.05.2021: 2.9-31 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Zu langen c/o kuerzen und 2zeilig ausgeben.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.02.2021: 2.9-30 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: AdmGuardconP1Change - Zeichenanzahl Block 8 + 10 erhoeht.</LI>\n";
echo "						<LI>Bugfix: ContractDetailsFunctions - Block 8 Anzeige Degree korrigiert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.02.2021: 2.9-29 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: ContractDetailsFunctions - Block 10 Anzeige Degree korrigiert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.01.2021: 2.9-28 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login\n";
echo "							<UL>\n";
echo "								<LI>Logo LGS_LOGO eingebunden.</LI>\n";
echo "								<LI>Logo Securewest_Logo eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>30.09.2020: 2.9-27 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login\n";
echo "							<UL>\n";
echo "								<LI>Links aus Logos herausgenommen.</LI>\n";
echo "								<LI>Logo M1 – Marine One, CITADEL entfernt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>25.08.2020: 2.9-26 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Logo ESS-SA gegen EOS Risk Group ausgetauscht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.07.2020: 2.9-25 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Logo IBS gegen Diaplus ausgetauscht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.06.2020: 2.9-24 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - Feld eMail auf 350 Zeichen erhoeht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 2.06.2020: 2.9-23 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - Feld eMail auf 250 Zeichen erhoeht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.05.2020: 2.9-22 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Solace + LSS rausgenommen & PVI + IBS Logo eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.04.2020: 2.9-21 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: FinalInvoiceAdd - Erzeugung PartialBillNr groesser 10.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>25.03.2020: 2.9-20 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload - Upload Corona News zugefuegt.</LI>\n";
echo "						<LI>New: CoronaNew - Verwaltung + Anzeige Corona News zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.03.2020: 2.9-19 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: Contracts - Fehler beim Speichern PmscTermsId in Temp Contracts fixed.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.03.2020: 2.9-18 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing - File Upload eingebunden.</LI>\n";
echo "						<LI>Change: SimpleUpload\n";
echo "							<UL>\n";
echo "								<LI>Alert Email bei File Upload in Proposal eingebunden.</LI>\n";
echo "								<LI>Proposal File Upload zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";

echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.02.2020: 2.9-17 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: ContractPricing - Duty Percent mit Nachkommastellen.</LI>\n";
echo "						<LI>Bugfix: FinalInvoiceAdd - Duty Percent mit Nachkommastellen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.02.2020: 2.9-16 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: NotApprovedInvoices - Button 'Hide' zugefuegt.</LI>\n";
echo "						<LI>Change: UnpaidInvoices - Feld fuer Invoice ID vergroessert.</LI>\n";
echo "						<LI>Change: FinalInvoiceAdd\n";
echo "							<UL>\n";
echo "								<LI>Invoice Nr (Partitional Invoice Nr) startet immer mit 1.</LI>\n";
echo "								<LI>eMail Alert bei Change der Invoice.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 8.01.2020: 2.9-15 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - PCASP Aenderung in Masterdata Protokoll vermerken.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 7.01.2020: 2.9-14 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: FinalInvoiceAdd - Add. Days mit 4 Nachkommastellen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.11.2019: 2.9-13 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractTerms - Text Templates mit Unterscheidung Westafrica / Indian Ocean.</LI>\n";
echo "						<LI>Change: Contracts - Text Templates mit Unterscheidung Westafrica / Indian Ocean.</LI>\n";
echo "						<LI>Change: TextTemplates - Textkennzeichnung Westafrica / Indian Ocean zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.11.2019: 2.9-12 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: ContractPricing - Sonderzeichen fuer Degree in HTML Version konvertiert.</LI>\n";
echo "						<LI>Bugfix: InvoiceFunctions - Sonderzeichen fuer Degree in HTML Version konvertiert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>12.11.2019: 2.9-11 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Weapons - Remark Felder MRQ + PMSC fuer concerns eingebunden.</LI>\n";
echo "						<LI>Change: StatusReport - Button PCASP bei Urgent Rot.</LI>\n";
echo "						<LI>Change: MyPcasp\n";
echo "							<UL>\n";
echo "								<LI>PCASP mit CheckUrgent werden Rot dargestellt.</LI>\n";
echo "								<LI>PCASP Check Urgent Alert Mail eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ProgConfig - MailPcaspCheck Adressfeld zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 1.11.2019: 2.9-10 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: FinalInvoiceAdd - Payment Due ist nun Pflichtfeld.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.10.2019: 2.9-9 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions\n";
echo "							<UL>\n";
echo "								<LI>Entry Point + Exit Point jeweils eine eigene Zeile.</LI>\n";
echo "								<LI>Payment due in die Invoice eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ContractPricing - Selektion (Dropdown) fuer Payment Due eingebunden.</LI>\n";
echo "						<LI>Change: FinalInvoiceAdd - Selektion (Dropdown) fuer Payment Due eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>  8.10.2019: 2.9-8 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - Laenge Feld Zip Code auf 15 Zeichen erhoeht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>23.09.2019: 2.9-7 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Disclaimer Text Westafrica / Indian Ocean ausgetauscht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.09.2019: 2.9-6 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Commission Berechnung nach Region Westafrica / Indian Ocean.</LI>\n";
echo "						<LI>Change: PmscShareOfCommission - Erfassung Indian Ocean / Westafrica getrennt.</LI>\n";
echo "						<LI>Change: ClientDetails - Button fuer Erfassung Commission Westafrica + IndianOcean eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.08.2019: 2.9-5 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Regionauswahl durch Einstellung in Client Details voreingestellt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.08.2019: 2.9-4 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Disclaimer Text in Westafrica Button eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>12.08.2019: 2.9-3 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Int.Ref.Nr 2 Zeilig.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>24.07.2019: 2.9-2 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: Contracts - Fehler bei Anzeige 'reopen' Button behoben.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.07.2019: 2.9-1 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Westafrica / Indian Ocean Buttons zentriert.</LI>\n";
echo "						<LI>Bugfix: ContractPricing - Westafrica Term bei Indian Ocean wird nicht mehr angezeigt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 8.07.2019: 2.9-0 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ReederMyPmsc - Term Westafrica Anzeige zugefuegt.</LI>\n";
echo "						<LI>Change: MissionFolder - Westafrica ohne Buttons fuer edit, cancel, save und Auswahl PCASP + Weapons.</LI>\n";
echo "						<LI>Change: InvoiceFunctions - Embarkation/Disembarkation in Entry/Exit umbenannt.</LI>\n";
echo "						<LI>Change: FinalInvoiceAdd - Westafrica eingebunden.</LI>\n";
echo "						<LI>Change: ContractPricing - Westafrica eingebunden.</LI>\n";
echo "						<LI>Change: ContractDetailsFunctions - Embarkation/Disembarkation in Entry/Exit umbenannt.</LI>\n";
echo "						<LI>Change: ContractPrint - Bei Westafrica wird nur eigener Term angeboten/gedruckt.</LI>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Auswahl Westafrica + IndianOcean vor New Transit eingebunden.</LI>\n";
echo "								<LI>Filter Westafrica + IndianOcean eingebunden.</LI>\n";
echo "								<LI>Speichern Westafrica + IndianOcean eingebunden.</LI>\n";
echo "								<LI>Amended Files bei Indian Ocean transits entfernt.</LI>\n";
echo "								<LI>Amended Files bei Westafrica transits auf Add.Information eingeschraenkt.</LI>\n";
echo "								<LI>Change Guardcon Button bei Westafrica entfernt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ClientTerms - Auswahl fuer Indian Ocean zugefuegt.</LI>\n";
echo "						<LI>Change: lov_PMSC - Westafrica + Idian Ocean in Tabelle eingebunden.</LI>\n";
echo "						<LI>Change: lov_clients_code - Regionen Filter eingebunden.</LI>\n";
echo "						<LI>Change: ClientDetails - Westafrica + IndianOcean eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.06.2019: 2.8-104 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: ContractDetailsFunctions - Fehler im Box 3 Print behoben.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.05.2019: 2.8-103 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Vesselname in Invoice bei Ueberlaenge zweizeilig.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>21.05.2019: 2.8-102 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Reminder Invoice Nr um Partial Bill Nr erweitert.</LI>\n";
echo "						<LI>Change: UnpaidInvoices - Partial Bill Nr in Button Bezeichnung eingebunden.</LI>\n";
echo "						<LI>Change: Contracts - Invoice Button Bezeichnung inkl. Partial Bill Nr.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.05.2019: 2.8-101 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: NotApprovedInvoices - Open Proposal Fehler behoben.</LI>\n";
echo "						<LI>Change: InvoiceFunctions - Invoice Nr um Partial Bill Nr erweitert.</LI>\n";
echo "						<LI>Change: FinalInvoiceAdd - Partial Bill Nr (Teilrechnung) eingebunden.</LI>\n";
echo "						<LI>Change: Contracts - Invoice Add Button fuer Teilrechnung eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 2.05.2019: 2.8-100 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyVesselA - 'eMail alert copy to' zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.04.2019: 2.8-99 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - Farbverhalten Contracts nicht mehr nach Zeit, sondern Existenz eines Mission Folders.</LI>\n";
echo "						<LI>Change: ContractPricing - Mailversand inkl. Company, Reisedaten + Preis.</LI>\n";
echo "						<LI>Change: GenRemark2Contract - Remark beinhaltet nun auch den Company Name.</LI>\n";
echo "						<LI>Change: Contracts - Remark beinhaltet nun auch den Company Name.</LI>\n";
echo "						<LI>Change: BiannualReports - StartDate geaendert (1.1 vor 2 Jahren).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.04.2019: 2.8-98 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - Bei Status wechsel wird Approved Flag von Int. Quali. ueberprueft.</LI>\n";
echo "						<LI>Change: ClientDetails\n";
echo "							<UL>\n";
echo "								<LI>MRQ Bank Adresse bei neu Anlage vorbelegt.</LI>\n";
echo "								<LI>Mobile, Bankname, Bankaddress, Account, Bankcode, SWIFT + IBAN keine Pflichtfelder mehr.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 9.04.2019: 2.8-97 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: PrintMissionFolder - Zusammenstellen der PDF Dokumente fuer PCASP nach Auswahl in MfPcastDoku.</LI>\n";
echo "						<LI>Change: MissionFolder - Button 'Select PCASP Data' zugefuegt.</LI>\n";
echo "						<LI>New: MfPcaspDoku - Auswahl der PCASP Dokumente fuer Mission Folder.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.03.2019: 2.8-96 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractDetailsFunctions - Mehrfach eMail Adressen Box 20 eingebunden.</LI>\n";
echo "						<LI>Change: AdmGuardconP1Change - eMail Adr Bereich Box 20 vergroessert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.03.2019: 2.8-95 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - ESS & SA Logo eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.03.2019: 2.8-94 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - HMRC Logo eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.03.2019: 2.8-93 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: userprot - Max 2000 Datensaetze aus DB lesen.</LI>\n";
echo "						<LI>Change: stammprot - Max 2000 Datensaetze aus DB lesen.</LI>\n";
echo "						<LI>Change: Postlog - Max 2000 Datensaetze aus DB lesen.</LI>\n";
echo "						<LI>Bugfix: Contracts - Keine ReederID bei PMSC.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.02.2019: 2.8-92 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: email - Neue eMail Serveradresse + Port eingesetzt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>24.01.2019: 2.8-91 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: Contracts - Datensatz aendern ohne speichern der User ID.</LI>\n";
echo "						<LI>Change: StatusReport - DB Suche optimiert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.01.2019: 2.8-90 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: FinalInvoiceAdd - Terms korrigiert (null beruecksichtigt).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 7.01.2019: 2.8-89 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: PersContInfo - Nadav Goldenberg aus Info raus genommen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.12.2018: 2.8-88 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: General - New Final Invoice + Correction mit Bank Info als Attachment.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.11.2018: 2.8-87 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: UnpaidInvoices - Empfaenger der Storno Mail falsche Zuordnung geaendert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.11.2018: 2.8-86 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - HMRC Logo eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.10.2018: 2.8-85 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: email - Neue eMail Serveradresse eingesetzt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 4.08.2018: 2.8-84 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Embarkation Point + Disembarkation Point mit ' speichern.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.09.2018: 2.8-83 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UnpaidInvoices - EmailAlert fuer Storno eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>21.09.2018: 2.8-82 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Recipient Text geaendert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>21.09.2018: 2.8-81 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - MRQ Bankdaten geaendert.</LI>\n";
echo "						<LI>Change: cl_InvoiceDetailsPdf - MRQ Bankdaten im Footer geaendert.</LI>\n";
echo "						<LI>Change: ClientDetails - MRQ Bankdaten geaendert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.09.2018: 2.8-80 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: BalanceOnAccount - Korrektur der Stornoeintraege.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.09.2018: 2.8-79 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions\n";
echo "							<UL>\n";
echo "								<LI>Aufbau StornoKz geaendert.</LI>\n";
echo "								<LI>Storno SO mit PMSC als Absender.</LI>\n";
echo "								<LI>Text korrekturen.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: UnpaidInvoices\n";
echo "							<UL>\n";
echo "								<LI>Storno PA + MRQ setzt So Invoice nur auf 'Unpaid'.</LI>\n";
echo "								<LI>Status Filter um 'Correction entry' erweitert.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: cl_InvoiceDetailsPdf - PDF Footer geaendert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.08.2018: 2.8-78 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UnpaidInvoices - Filter PMSC zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>31.07.2018: 2.8-77 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Button Uncomplete fuer MRQ User in Completed Contracts eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>23.07.2018: 2.8-76 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Storno PDF zugefuegt.</LI>\n";
echo "						<LI>Change: UnpaidInvoices - Invoice Storno eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.07.2018: 2.8-75 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - Automatischer Reeder/PMSC Update eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 9.07.2018: 2.8-74 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractDetailsFunction - Box 3 Name 2 zugefuegt + Zeilenumbruch.</LI>\n";
echo "						<LI>Change: ContrctGuardconB3 - Box 2 Name 2 (C/O) zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.07.2018: 2.8-73 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: DataPrivacy - Matomo Hinweis eingebunden.</LI>\n";
echo "						<LI>Change: Login - Matomo Code integriert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.07.2018: 2.8-72 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Sapu Logo ausgetauscht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 3.07.2018: 2.8-71 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Sapu + Zeal Logo eingebunden. 3te Logo Zeile.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.06.2018: 2.8-70 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractDetailsFunctions\n";
echo "							<UL>\n";
echo "								<LI>Box 20 Name mit Zeilenumbruch.</LI>\n";
echo "								<LI>Box 15 Recipient geaendert.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: InvoiceFunctions - Recipient geaendert.</LI>\n";
echo "						<LI>Change: ContractGuardconB3 - Laenge des Namen in Box 3 + 20 auf 85 Stellen erhoeht.</LI>\n";
echo "						<LI>Change: UnpaidInvoices - PMSC darf MRQ Invoices sehen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.06.2018: 2.8-69 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Button 'Change Guardcon' nur fuer Reeder + MRQ.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>23.05.2018: 2.8-68 - New/Change/Bugfix:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Menu - Imprint eingebunden.</LI>\n";
echo "						<LI>Change: Login - Imprint + DataPrivacy eingebunden.</LI>\n";
echo "						<LI>New: DataPrivacy - Datenschutzbestimmungen zugefuegt.</LI>\n";
echo "						<LI>New: Imprint - Neues Impressum zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.05.2018: 2.8-67 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractDetailsFunctions - Praeamble geaendert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.05.2018: 2.8-66 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: PmscVetting\n";
echo "							<UL>\n";
echo "								<LI>Last ISO Audit eingebunden.</LI>\n";
echo "								<LI>Nur aktive PMSC anzeigen und Deposit PMSC unterdruecken.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Login - Impressum (Imprint) und Datenschutzrichtlinien (Data Privacy) eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.05.2018: 2.8-65 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Button 'Print pricelist' zugefuegt.</LI>\n";
echo "						<LI>Change: InvoiceFunctions - Liste alle Proposals (Pricelist) als PDF eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 9.05.2018: 2.8-64 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: PmscVetting - Erfassung / Verwaltung von PMSC Vetting.</LI>\n";
echo "						<LI>Change: SimpleUpload - Upload von PMSC Vetting File eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 7.05.2018: 2.8-63 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractGuardconB3\n";
echo "							<UL>\n";
echo "								<LI>Separater Hinweis bei Aenderung Box 3 / Box 20.</LI>\n";
echo "								<LI>eMail alert bei Aenderung des Guardcon eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ContractPrint - 'Change Guardcon B3 Address' nur uebernehmen, wenn vorhanden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 3.05.2018: 2.8-62 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractGuardconB3\n";
echo "							<UL>\n";
echo "								<LI>Erfassung Guardcon Box 20 Daten im Contract durch Direktaufruf.</LI>\n";
echo "								<LI>Contract Notice schreiben bei Aenderung der Box 3 / Box 20 Daten.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ContractPrint - Box 20 Daten aus ContractGuardconB3, wenn vorhanden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>26.04.2018: 2.8-61 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractGuardconB3 - Erfassung Guardcon Box 3 Daten im Contract durch Direktaufruf.</LI>\n";
echo "						<LI>Change: Contracts - Button 'Change Guardcon B3 Address' eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.04.2018: 2.8-60 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: ContractPrint - Selektion der Client Vessel Daten korrigiert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.03.2018: 2.8-59 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - SalamaFikira Logo ausgetauscht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.03.2018: 2.8-58 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Button 'Select all PMSC' eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 7.03.2018: 2.8-57 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: Contracts - Spalte 'Price' in Liste Propose Contracts wieder eingebunden.</LI>\n";
echo "						<LI>Change: Login - Logo Neptune gegen Mast ausgetauscht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 1.03.2018: 2.8-56 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UserVerwaltung - Last Login in Tabelle zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.02.2018: 2.8-55 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Invoice kann direkt aus der Liste Completed Contract angezeigt werden.</LI>\n";
echo "						<LI>Change: InvoiceFunctions - Interne Reference No in Invoice eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.02.2018: 2.8-54 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: MissionFolder - Fehler beim Versand der Weapon Zip Files behoben.</LI>\n";
echo "						<LI>Change: InvoiceFunctions - Emb-/Disembarkation Point + Date/Time aus Final Invoice eingebunden.</LI>\n";
echo "						<LI>Change: FinalInvoiceAdd - Emb-/Disembarkation Point + Date/Time editierbar.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>26.02.2018: 2.8-53 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: MissionFolder - Fehler beim Zusammenstellen der PCASP + Weapon Dokumente behoben.</LI>\n";
echo "						<LI>Bugfix: BalanceOnAccount - Berechnung ohne stornierte Eintraege.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.02.2018: 2.8-52 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Weapons - Volltextsuche integriert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.02.2018: 2.8-51 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: Contracts - Doppelte Anzeige von Contracts entfernt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 7.02.2018: 2.8-50 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - PCASP Button in Grau, Check Urgent in Rot.</LI>\n";
echo "						<LI>Change: ReportPdfFunctions - Bei Expired setzen 'Changed by and Changed at' loeschen .</LI>\n";
echo "						<LI>Change: MyPcasp\n";
echo "							<UL>\n";
echo "								<LI>Status changed at und changed by eingebunden.</LI>\n";
echo "								<LI>Check Urgent eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.02.2018: 2.8-49 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - 'Box Embarkation ETA Update' bei Without PMSC entfernt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.02.2018: 2.8-48 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: Contracts - Speicherfehler und Verweis auf Liste bei Without PMSC behoben.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>30.01.2018: 2.8-47 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - Contracts ohne PMSC Beteiligung herausgefiltert.</LI>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Contracts ohne PMSC Beteiligung aus Listen Concluded/Declined/Completed herausgefiltert.</LI>\n";
echo "								<LI>Anzeige von Contracts ohne PMSC Beteiligung angepasst.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>New: ContractsWP - Auflistung / Anzeige von Contracts ohne PMSC Beteiligung.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.01.2018: 2.8-46 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Weapons - Select fuer Mission Folder eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>25.01.2018: 2.8-45 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: Contracts - Erfassen von Contracts ohne PMSC Beteiligung eingebunden.</LI>\n";
echo "						<LI>Change: ClientDetails - Bei ShipManager Flag 'Without PMSC' zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.01.2018: 2.8-44 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - Selection PCASP (Depot) in Mission Folder eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.01.2018: 2.8-43 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - 'PCASP Depot for' eingefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.01.2018: 2.8-42 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MissionFolder - Weapon zugefuegt.</LI>\n";
echo "						<LI>Change: SimpleUpload - Upload fuer Mission Folder Weapon Files zugefuegt.</LI>\n";
echo "						<LI>Change: Weapons - Select fuer Mission Folder eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>12.01.2018: 2.8-41 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MrqNews - Set Seen deaktiviert die Nachricht fuer den User.</LI>\n";
echo "						<LI>Change: Weapon EUC/OGCTL in EUC + OGCTL getrennt.</LI>\n";
echo "						<LI>Change: Menu - News Banner jetzt starrer Text.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.01.2018: 2.8-40 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: MrqNews - Anzeigen von News.</LI>\n";
echo "						<LI>Change: Menu - News Banner als Lauftext eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 9.01.2018: 2.8-39 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: AdmHtmlTxtEd - Html Editor fuer New zugefuegt.</LI>\n";
echo "						<LI>Change: AdmTools - HtmlTextEdit zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 8.01.2018: 2.8-38 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Login: Login Image statt Werbelogos einblenden, wenn vorhanden.</LI>\n";
echo "						<LI>Change: SimpleUpload - Upload fuer Login Image zugefuegt.</LI>\n";
echo "						<LI>Change: AdmTools - Upload/Delete Login Image zugefuegt.</LI>\n";
echo "						<LI>Reminder: Mail an alle am Contract beteiligten.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.12.2017: 2.8-37 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Login: Infotext statt Werbelogos eingeblendet.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.11.2017: 2.8-36 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: Contracts - Fehler beim Erstellen des Timestamp, bei fehlender Dis.Emb.Time, behoben.</LI>\n";
echo "						<LI>Change: GenRemark2Contract - eMail wird mit Remark Text versendet.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>24.11.2017: 2.8-35 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractDetailsFunctions - Box 3 Daten aus ContractGuarconB3 eingebunden.</LI>\n";
echo "						<LI>Change: Contracts - Change Button fuer direkte Erfassung Alt.Guardcon Contact zugefuegt.</LI>\n";
echo "						<LI>New: ContractGuardconB3 - Erfassung Guardcon Box 3 Daten im Contract.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>21.11.2017: 2.8-34 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: BorderoSo - Storno korrigiert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.11.2017: 2.8-33 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Neues Personal Contact Info eingebunden.</LI>\n";
echo "						<LI>Change: lov_clients_code - Neues Personal Contact Info eingebunden.</LI>\n";
echo "						<LI>Change: MyVesselA - Neues Personal Contact Info eingebunden.</LI>\n";
echo "						<LI>Change: PMSC_points - Neues Personal Contact Info eingebunden.</LI>\n";
echo "						<LI>New: PersContInfo - Personal Contact Info neu zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.11.2017: 2.8-32 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractShowAccess - Upload Berechtigung fuer Transit Folder eingebunden.</LI>\n";
echo "						<LI>Change: MissionFolder - Tmp Access mit Upload Berechtigung.</LI>\n";
echo "						<LI>Change: Login - Tmp Access mit TransitFolder Upload.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.11.2017: 2.8-31 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: Crm - Crm (Notice) zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.11.2017: 2.8-30 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: UnpaidInvoices - Select Shipmanager zeigt jetzt alle SM.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.11.2017: 2.8-29 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload\n";
echo "							<UL>\n";
echo "								<LI>Weapon Approved Flag nach Upload loeschen.</LI>\n";
echo "								<LI>Weapon Status nach Upload auf Pending.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.10.2017: 2.8-28 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Weapons\n";
echo "							<UL>\n";
echo "								<LI>Approved by zugefuegt.</LI>\n";
echo "								<LI>MRQ bekommt Pmsc Name in Details angezeigt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: StatusReport - Weapon Status eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.10.2017: 2.8-27 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload - Upload fuer Weapon Documents zugefuegt.</LI>\n";
echo "						<LI>New: Weapons - Waffendatenbank Stammdaten Erfassung zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.10.2017: 2.8-26 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - Feld Recipient zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.10.2017: 2.8-25 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Term MRQ Guardcon zeigt ausgefuellte Page 1.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.10.2017: 2.8-24 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - New Remark Mail incl. Remark Text fuer alle.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.10.2017: 2.8-23 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: userprot - Company des Users wird mit angezeigt.</LI>\n";
echo "						<LI>Change: login - Protokolleintrag inkl. Company.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.09.2017: 2.8-22 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractDetailsFunctions - Teamkosten Layout an Proposal angepasst.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>26.07.2017: 2.8-21 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - MRQ bekommt New Remark Mail incl. Remark Text.</LI>\n";
echo "						<LI>New: StatisticGrap - Anzeigen von Conclude + Invoice Sum Charts.</LI>\n";
echo "						<LI>New: makeBarChart - Erzeugen von Bar Charts eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>24.07.2017: 2.8-20 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: InvoiceFunctions - Client ID wird bei Invoice To Abfrage mit verwendet.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.07.2017: 2.8-19 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - Zugang fuer andere Clients ueber Clients Access eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>12.07.2017: 2.8-18 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Zugang fuer andere Clients ueber Clients Access eingebunden.</LI>\n";
echo "						<LI>Change: MyVesselA - Erfassung eines Client Access fuer ein Vessel (Nur fuer MRQ).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>24.05.2017: 2.8-17 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Neues CastorVali Logo eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>12.05.2017: 2.8-16 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractDetailsFunctions - Ship Daten Guardcon Address Box 3 c/o zugefuegt.</LI>\n";
echo "						<LI>Change: MyVesselA - Guardcon Box Adresse c/o zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.05.2017: 2.8-15 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Reference (Zahlungsangabe) besteht nur noch aus IMO/LfdNr.</LI>\n";
echo "						<LI>Change: ContractDetailsFunctions - Ship Daten Guardcon Address Box 3 eingebunden.</LI>\n";
echo "						<LI>Change: MyVesselA - Guardcon Box Adresse zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.05.2017: 2.8-14 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Concluded Liste mit Spalte 'Concluded' erweitert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 8.05.2017: 2.8-13 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractDetailsFunctions - Guardcon Special Box 8 + 8 eingebunden.</LI>\n";
echo "						<LI>Change: AdmGuardconP1Change - Guardcon Special Box 8 ViaPorts + Box 9 Date Embarkation eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 2.05.2017: 2.8-12 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: PuIClub - MRQ kann auch neue anlegen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.04.2017: 2.8-11 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Proposed Liste fuer Tmp Access eingebunden.</LI>\n";
echo "						<LI>Change: ContractShowAccess\n";
echo "							<UL>\n";
echo "								<LI>eMail Betreff geaendert zu 'OCTOPUS temporary access'.</LI>\n";
echo "								<LI>Checkbox fuer Proposed List Only zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Login - Setzen des 'Only Proposed List' Flags.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>26.04.2017: 2.8-10 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ReportPdfFunctions - Auswerten des Schalters  se  + automatisches setzen des PCASP auf expired.</LI>\n";
echo "						<LI>Change: Report\n";
echo "							<UL>\n";
echo "								<LI>'Military Discharge papers' werden ausgefiltert / nicht geprueft.</LI>\n";
echo "								<LI>Schalter  se 'SetExpired' zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>25.04.2017: 2.8-9 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MissionFolder - Leserechte fuer Tmp Access eingestellt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.11.2016: 2.8-8 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractDetailsFunctions - Guardcon Special in Box 5 eingebunden.</LI>\n";
echo "						<LI>Change: AdmGuardconP1Change - Guardcon Special Box 5 P&I Club.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.03.2017: 2.8-7 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - BMS Logo eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.03.2017: 2.8-6 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Bugfix: Contracts - Fehler beim withdraw einzelner Contracts behoben.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 3.02.2017: 2.8-5 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Liste incl. Declined by PMSC anzeigen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>26.01.2017: 2.8-4 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Vesselname in Betreff der New Invoice + Reminder eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.12.2016: 2.8-3 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Recipient aus ClientDetails Recipient oder wenn nicht gefuellt der Firmenname.</LI>\n";
echo "						<LI>Change: ClientDetails - Feld Recipient zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>29.11.2016: 2.8-2 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Links der Partnergrafiken wieder eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.11.2016: 2.8-1 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: AdmGuardconP1Change - Guardcon Special Box 10 zugefuegt.</LI>\n";
echo "						<LI>Change: ContractDetailsFunctions - Guardcon Special in Box 10 eingebunden.</LI>\n";
echo "						<LI>Change: Contracts - Conclude eMail -> Shipmanager mit eigenem Text (Winning).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>21.09.2016: 2.8-0 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: AdmGuardconP1Change - Guardcon Special Box 3, 4, 20 zugefuegt.</LI>\n";
echo "						<LI>Change: ContractDetailsFunctions - Guardcon Special eingebund.</LI>\n";
echo "						<LI>Change: General - PHP5.x -> PHP7.0.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.07.2016: 2.7-15 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Reminder Anschrift bei Ueberlaenge auf 2 Zeilen umbrechen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.06.2016: 2.7-14 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Wenn Minimum oder Minimum Fix, werden keine % Commission angezeigt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.06.2016: 2.7-13 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Minimum Fix / Commission eingebunden.</LI>\n";
echo "						<LI>Change: PmscShareOfCommission - Minimum Fix / Commission zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.05.2016: 2.7-12 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Georg Kloecker als Geschaeftsfuehrer ausgetragen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 2.05.2016: 2.7-11 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: PrintMissionFolder - Text geaendert. Name des SO gegen PMSC getauscht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.04.2016: 2.7-10 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Neues Sloace Logo eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.03.2016: 2.7-9 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Lange Companynamen auf 2 Zeilen umgebrochen.</LI>\n";
echo "						<LI>Change: MyVesselA - Company Name (Invoice to) auf 100 Zeichen verlaengert.</LI>\n";
echo "						<LI>Change: Menu - Weiteres Werbebanner eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 9.02.2016: 2.7-8 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Menu - Werbung eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.01.2016: 2.7-7 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: userprot\n";
echo "							<UL>\n";
echo "								<LI>Filter (Company + Date from) in Statistik + Export fuer Loginanzahl je User pro Company zugefuegt.</LI>\n";
echo "								<LI>Statistik Export (CSV) fuer Loginanzahl je User pro Company zugefuegt.</LI>\n";
echo "								<LI>Statistik fuer Loginanzahl je User pro Company zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.01.2016: 2.7-6 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: FinalInvoiceAdd - Berechnungsfehler Add Days behoben.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 4.01.2016: 2.7-5 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Hinweis bei Close/Back ueber evtl. Datenverlust, weil nicht gespeichert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 9.12.2015: 2.7-4 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyVesselA - ShipManager darf eMail, SatPhone und Flag veraendern.</LI>\n";
echo "						<LI>Change: InvoiceFunctions - c/o wird nur ausgegeben, wenn gefuellt.</LI>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Flag wird aus Contract und nicht mehr aus Country ausgelesen.</LI>\n";
echo "								<LI>Operations Ship Manager wird erst beim Propose mit dem Login Namen gefuellt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: PrintMissionFolder - Landscape PDF Format in Portrait PDF Format umformatiert.</LI>\n";
echo "						<LI>Change: ContractPrint\n";
echo "							<UL>\n";
echo "								<LI>Guardcon Box 20 Operations wird mit User Daten gefuellt.</LI>\n";
echo "								<LI>Signature Box Text zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 4.12.2015: 2.7-3 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: FinalInvoiceAdd - Final alteration muss Summe + Text enthalten.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>30.11.2015: 2.7-2 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: NotApprovedInvoices - Approved/Send getrennt. Eigene Buttons fuer Send, Approve, Unapprove, unlock.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.11.2015: 2.7-1 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Edit bei ConcludedBySo zugelassen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>12.11.2015: 2.7-0 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: Charterer - Erfassung und Verwaltung von Charterer zugefuegt.</LI>\n"; 
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Operations nicht mehr editierbar (Daten nur noch aus Stammdaten).</LI>\n";
echo "								<LI>Charterer 'alt. Guardcon Adress' in Dropdownbox geaendert.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ContractPrint\n";
echo "							<UL>\n";
echo "								<LI>Guardcon1 Box 20 + 21 mit kompletter Anschrift.</LI>\n";
echo "								<LI>Guardcon1 Box 3 enthaelt Charterer wenn vorhanden, sonst Ship Owner.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.11.2015: 2.6-1 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - PMSC darf PCASP aktivieren / deaktivieren.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.11.2015: 2.6-0 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: GenRemark2Contract - General Remark an alle Contracts mit Same Contract No senden.</LI>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Send General Remark in Propose Liste eingebunden.</LI>\n";
echo "								<LI>Withdraw whole Contract in Propose Liste eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.11.2015: 2.5-5 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - PCASP Status expired (Cyan) zugefuegt.</LI>\n";
echo "						<LI>Change: ReportPdfFunctions - PCASP Status expired zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 4.11.2015: 2.5-4 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Report - Schalter  Old  zugefuegt. Default Valid ab heute.</LI>\n";
echo "						<LI>Change: FinalInvoiceAdd - Remarks werden direkt in Invoice erfasst und nicht mehr aus Proposal uebernommen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 3.11.2015: 2.5-3 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: AdmTools - ReportHistory eingebunden.</LI>\n";
echo "						<LI>Change: ReportHistory - Anzeige und loeschen von Reports eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 2.11.2015: 2.5-2 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - IMO in Invoice Header eingebunden.</LI>\n";
echo "						<LI>Change: FinalInvoiceAdd - Add Days Erfassung mit einer Nachkommastelle moeglich.</LI>\n";
echo "						<LI>Change: ContractPricing - Nr of Days Erfassung mit einer Nachkommastelle moeglich.</LI>\n";
echo "						<LI>Change: ClientDetails - Feld InvoiceTo auf 160 Stellen erweitert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>30.10.2015: 2.5-1 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - Upload und Edit fuer MRQ freigegeben.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>29.10.2015: 2.5-0 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: Report - Report (naechtlicher Lauf) mit eMail Versand neu zugefuegt.</LI>\n";
echo "						<LI>New: ReportPdfFunctions - PDF Ausgabe des Reports neu zugefuegt.</LI>\n";
echo "						<LI>New: ReportHistory - Report Verwaltung neu zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.10.2015: 2.4-9 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Neues Bowlinde Defence Logo eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>30.09.2015: 2.4-8 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UnpaidInvoices - ID Button Farbe geaendert. INV=Gruen, PA=Orange, MRQ=Blau.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>24.09.2015: 2.4-7 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - eMailAlert in Withdrawn eingebunden.</LI>\n";
echo "						<LI>Change: InvoiceFunctions\n";
echo "							<UL>\n";
echo "								<LI>Bankdetails Schriftgroesse 10 Pixel statt 8.</LI>\n";
echo "								<LI>Bankdetails Reference zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.09.2015: 2.4-6 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoiceFunctions - Final Alteration Text mehrzeilig ausgeben.</LI>\n";
echo "						<LI>Change: Contracts - Mouseover Info fuer Vessel Mail + Phone in Feld IMO eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.09.2015: 2.4-5 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Postlog - BCC Empfaenger an Mouseover Tip Empfaenger angehaengt.</LI>\n";
echo "						<LI>Change: General - eMail Alert NewTransit + DeclinedBySm versandt ueber BCC Adressen.</LI>\n";
echo "						<LI>Change: Login - Bowlinde Defence Logo eingebunden. L&S Logo entfernt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 8.09.2015: 2.4-4 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - Not Approved Invoices in MRQ Sicht eingebunden.</LI>\n";
echo "						<LI>Change: PuIDetails - PuI Until aus Tabelle entfernt. Daten sind immer aktiv und approved.</LI>\n";
echo "						<LI>Change: MyVesselA - PuI Until aus Tabelle entfernt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 7.09.2015: 2.4-3 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - eMail declined Contracts (PMSC ohne Zuschlag) nur Einmal versenden.</LI>\n";
echo "						<LI>Change: InvoiceFunctions - Invoices SO, PMSC Layout Bankdetails Ausgabe geaendert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>21.08.2015: 2.4-2 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - Terms Abfrage auf Aktiv eingebunden.</LI>\n";
echo "						<LI>Change: ClientTerms - Aktiv Schalter in Tabelle eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.08.2015: 2.4-1 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Reminder - Aendert Buttonfarbe. Rot - Reminder faellig, Gruen - Reminder vorhanden, noch nicht abgelaufen, Grau - kein Reminder vorhanden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.08.2015: 2.4-0 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UnpaidInvoices - Reminder eingebunden.</LI>\n";
echo "						<LI>New: Reminder - Reminder Funktion zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.08.2015: 2.3-3 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UnpaidInvoices\n";
echo "							<UL>\n";
echo "								<LI>eMail Alert in Resend eingebunden eingebunden.</LI>\n";
echo "								<LI>Neues Invoice Verfahren eingebunden.</LI>\n";
echo "								<LI>Umbennen der Invoice (INV_ = SO Invoice, PA_ = PMSC Invoice, MRQ_ = MRQ Invoice).</LI>\n";
echo "								<LI>eMail Alert fuer Invoice aufgebaut und eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.08.2015: 2.3-2 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ProgConfig - eMail Verteiler MailBookkeeping zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.08.2015: 2.3-1 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload - DOC Files in TransitFolderFiles zugelassen.</LI>\n";
echo "						<LI>Change: MyVesselA - Vessel Vat Id zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.08.2015: 2.3-0 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: NotApprovedInvoices - Liste mit not approved Invoices zugefuegt.</LI>\n";
echo "						<LI>Change: UnpaidInvoices\n";
echo "							<UL>\n";
echo "								<LI>Contract ID = Button.</LI>\n";
echo "								<LI>Unbezahlte Invoices = Contract ID Button Gruen, bezahlte Schwarz.</LI>\n";
echo "								<LI>Interne Referenz Nr in Tabelle eingebunden.</LI>\n";
echo "								<LI>Buttonspalte formatiert.</LI>\n";
echo "								<LI>Button Proposal eingefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: InvoiceFunctions - Invoices SO, PMSC, MRQ + Commission Attachment neu aufgebaut.</LI>\n";
echo "						<LI>Change: MyPcasp - PCASP Auswahl in Mission Folder nur, wenn Int Qualification approved.</LI>\n";
echo "						<LI>Change: Contracts - eMail Alert bei New Transit nur, wenn Contract korrekt angelegt wurde.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>30.07.2015: 2.2-5 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Invoice Button eingefuegt.</LI>\n";
echo "								<LI>TimeSheet aus Contract entfernt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: FinalInvoiceAdd - Final Invoice komplett neu aufgebaut.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>29.07.2015: 2.2-4 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UserVerwaltung - Select nach Company zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.07.2015: 2.2-3 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Provisional Invoices deaktiviert.</LI>\n";
echo "						<LI>Change: ClientDetails - Part Payment Bereich aus Details des ShipManagers entfernt.</LI>\n";
echo "						<LI>Change: ContractPricing - Neues Contract Pricing Formular eingebunden (Layout + Ablauf geaendert).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.07.2015: 2.2-2 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - eMail Adr Feld auf 150 Zeichen verlaengert.</LI>\n";
echo "						<LI>Change: lov_Reeder - ZipCode + Street aus Tabelle entfernt und eMail Feld Anzeige auf 30 Stellen reduziert</LI>\n";
echo "						<LI>Change: lov_PMSC - ZipCode + Street aus Tabelle entfernt und eMail Feld Anzeige auf 30 Stellen reduziert</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.07.2015: 2.2-1 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - SM + PMSC Feld 'Send Invoice To' zugefuegt.</LI>\n";
echo "						<LI>Change: Contracts - Feld 'Internal Reference No' zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 8.07.2015: 2.2-0 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing - Email Alert eingebunden.</LI>\n";
echo "						<LI>Change: Contracts - Email Alert eingebunden (New Transit / Conclude / Decline / New Remark / ETA Upadate).</LI>\n";
echo "						<LI>Change: AdmTools - EmailAlertConf eingebunden.</LI>\n";
echo "						<LI>New: EmailAlertConf - Bearbeiten der eMail Alert Text-/Betreffzeilen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.06.2015: 2.1-4 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - SM Status Report zeigt unter New gruppierte Button und von dort auf Contract ID Liste.</LI>\n";
echo "						<LI>Change: StatusReport - MRQ Status Report zeigt unter Proposal gruppierte Button und von dort auf Contract ID Liste.</LI>\n";
echo "						<LI>Change: StatusReport - SM Status Report zeigt unter Proposal gruppierte Button und von dort auf Contract ID Liste.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.06.2015: 2.1-3 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - MRQ Status Report zeigt unter New gruppierte Button und von dort auf Contract ID Liste.</LI>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Proposed Contracts geht bei Sicht MRQ + SM auf gruppierte Liste und von dort auf Contract ID Liste.</LI>\n";
echo "								<LI>Price + Proposals in Proposed Contract List Tabelle neu aufgenommen.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.06.2015: 2.1-2 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Editbutton fuer MRQ freigegeben (Nur Remarks).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.06.2015: 2.1-1 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - P&I Club + Terms Ship Manager aus MRQ Status Report entfernt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.06.2015: 2.1-0 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - Block fuer Biannual + Weekly Report eingebunden.</LI>\n";
echo "						<LI>Change: SimpleUpload - Upload Biannual + Weekly Report zugefuegt.</LI>\n";
echo "						<LI>New: BiannualReports - Verwaltung + Anzeige Biannual Reports zugefuegt.</LI>\n";
echo "						<LI>New: WeeklyReports - Verwaltung + Anzeige Weekly Reports zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.06.2015: 2.0-20 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Print auch in Completed Contracts eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.05.2015: 2.0-19 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Salama Fikira Logo eingebunden. Lloyds Logo entfernt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>21.05.2015: 2.0-18 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - MRQ darf Contract withdrawn.</LI>\n";
echo "						<LI>Change: InvoicePrint - Kommissionsberechnung fuer Final Alteration eingebunden.</LI>\n";
echo "						<LI>Change: PmscShareOfCommission - Erfassung des Kommissionswertes fuer Final Alteration zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.04.2015: 2.0-17 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Bei Preliminary Invoice mit Betrag 0 wird keine Benachrichtigung versandt.</LI>\n";
echo "						<LI>Change: UnpaidInvoices - Preliminary Invoice mit Betrag 0 wird nur fuer MRQ angezeigt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 1.04.2015: 2.0-16 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - MRQ Bankdaten bei Neuanlage Reeder vorbelegen.</LI>\n";
echo "						<LI>Change: UnpaidInvoices - Contract Complete Button eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.03.2015: 2.0-15 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientTerms - MRQ darf PMSC Terms hochladen / bearbeiten.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.03.2015: 2.0-14 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Markieren als URGENT zugefuegt. (Setzt URGENT in Subject der eMail).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>  3.03.2015: 2.0-13 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>BMP4 + Firearms default YES.</LI>\n";
echo "								<LI>freboard (meter) + max Speed (knots) keine Pflichtfelder mehr.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>23.02.2015: 2.0-12 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Menu - Button Farbe, Schriftart und Schriftwert konfigurierbar.</LI>\n";
echo "						<LI>Change: ProgConfig - Main Menue Button Farbe, Schriftart und Schriftwert zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.02.2015: 2.0-11 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: General - Farbverlauf als Hintergrund eingebunden.</LI>\n";
echo "						<LI>Change: ProgConfig - BgColor Gradiant. (zweiter Farbwert fuer Hintergrundverlauf Farbe to) zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.02.2015: 2.0-10 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ReederMyPmsc - Anzeige der PMSC Terms zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 12.02.2015: 2.0-9 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Temporaeres speichern von Contracts eingebunden.</LI>\n";
echo "								<LI>Erfassung eines Contracts kann durch MRQ erfolgen. (Aber nur Temp. speichern. Propose muss vom ShipManager erfolgen).</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.02.2015: 2.0-8 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPrint - Amended Files in Druckausgabe eingebunden.</LI>\n";
echo "						<LI>Change: ReederMyPmsc - PMSC default aktiv - Neue PMSC werden automatisch in die Liste aufgenommen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 3.02.2015: 2.0-7 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport\n";
echo "							<UL>\n";
echo "								<LI>MRQ - Filter fuer Client + Vessel zugefuegt.</LI>\n";
echo "								<LI>ShipManager - Filter fuer Vessel zugefuegt.</LI>\n";
echo "								<LI>PMSC - Filter fuer ShipManager zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Menu - Button Registrations faerbt sich Rot, wenn neu Eintragungen vorliegen.</LI>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>PMSC Auswahl nur, wenn alle Terms fuer den PMSC vorliegen.</LI>\n";
echo "								<LI>Label fuer Amended Files werden nur angezeigt, wenn Files vorhanden sind.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 2.02.2015: 2.0-6 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - MRQ kann Client fuer Contractdaten selektieren.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>30.01.2015: 2.0-5 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Registrierungsbutton zugefuegt.</LI>\n";
echo "						<LI>New: Regist - Erfassung von Registrierungsdaten eingebunden.</LI>\n";
echo "						<LI>New: RegistManage - Verwaltung von Registrierungsdaten zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>29.01.2015: 2.0-4 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UnpaidInvoices - Resend Button zugefuegt. Erzeugt eine Invoice mit akt. Stammdaten nochmal.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.01.2015: 2.0-3 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload - Upload Amende Files zugefuegt.</LI>\n";
echo "						<LI>Change: Contracts - Amended Files Upload / View zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>23.01.2015: 2.0-2 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>PCASP Auswahl eingebunden.</LI>\n";
echo "								<LI>Auswahl nach Region entfernt.</LI>\n";
echo "								<LI>Layout geaendert.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.01.2015: 2.0-1 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - PCASP mit Status Negativ von Selektion fuer Transit Folder ausschliessen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "</BR>\n";
echo "				<LI><b>15.01.2015: 2.0-0 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI><b>Change: General - Programm + DB Migration auf LINUX.</b></LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";
echo "</BR>\n";

echo "				<LI><b>14.01.2015: 1.1-24 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: General - Link des Servers wird in eMail Text eingetragen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.12.2014: 1.1-23 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractTerms - Uebernahme der Text Template in Contract eingebunden.</LI>\n";
echo "						<LI>Change: Contracts - Uebernahme der Text Template in Contract eingebunden.</LI>\n";
echo "						<LI>New: TextTemplates - Verwalten von Text Vorlagen zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 3.12.2014: 1.1-22 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - Fehlerkorrektur beim Speichern der Qualifications.</LI>\n";
echo "						<LI>Change: SimpleUpload - Fehlerkorrektur beim Speichern der Qualifications.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 2.12.2014: 1.1-21 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoicePrint - Anteilige Vorauszahlung in Prelimary Invoice SM eingebunden.</LI>\n";
echo "						<LI>Change: ClientDetails - Anteilige Vorauszahlung der Prelimary Invoice SM (OfPreInvoice) eingefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 1.12.2014: 1.1-20 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MissionFolder - Anpassung/Optimierung an neue FPDI mit PDF Dokumenten > Version 1.5.</LI>\n";
echo "						<LI>Change: General - commercial FPDI eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>24.11.2014: 1.1-19 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MissionFolder\n";
echo "							<UL>\n";
echo "								<LI>From Embarkation Point to Disembarkation Point + Via Ports in Text eingetragen.</LI>\n";
echo "								<LI>MRQ darf Transit Folder Files nicht mehr loeschen.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: MyVesselA - MRQ darf Invoice To + Bankfelder editieren.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.11.2014: 1.1-18 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: PrintMissionFolder - Fehlende Daten im Text des Waivers aus DB gefuellt.</LI>\n";
echo "						<LI>Change: General - MRQ bekommt bei von jeder Mail eine Kopie.</LI>\n";
echo "						<LI>Change: Contracts - Infomail bei Conclude durch ShipManager eingebunden.</LI>\n";
echo "						<LI>Change: ProgConfig - Mail Operations zugefuegt.</LI>\n";
echo "						<LI>Change: ContractPricing - Info Button und Message fuer Team Days eingebunden.</LI>\n";
echo "						<LI>Change: FinalInvoiceAdd - Info Button und Message fuer Team Days eingebunden.</LI>\n";
echo "						<LI>Change: ContractPrint - Ship Adresse (wenn vorhanden) statt Reeder Adresse in Block 3 eingefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.11.2014: 1.1-17 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - Aktivieren / Deaktivieren eines PCASP zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.11.2014: 1.1-16 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ProgConfig - Status Report Refresh Zeit Konfigurierbar.</LI>\n";
echo "						<LI>Change: MyVesselA - c/o in Adressdaten eingefuegt.</LI>\n";
echo "						<LI>Change: InvoicePrint\n";
echo "							<UL>\n";
echo "								<LI>Vessel Adress + Bankdaten in Invoice, wenn vorhanden.</LI>\n";
echo "								<LI>Invoice recipient VAT zugefuegt.</LI>\n";
echo "								<LI>Absender VAT in Fusszeile eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.11.2014: 1.1-15 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: FinalInvoiceAdd - Zeitenberechnung ohne Beruecksichtigung der Sommer-/Winterzeit.</LI>\n";
echo "						<LI>Change: ContractTimeSheet - Zeitenberechnung ohne Beruecksichtigung der Sommer-/Winterzeit.</LI>\n";
echo "						<LI>Change: InvoicePrint\n";
echo "							<UL>\n";
echo "								<LI>Final Invoice nun mit Hinweis unter Contract Header Daten.</LI>\n";
echo "								<LI>Comment aus Final Invoice herausgenommen.</LI>\n";
echo "								<LI>Noticeeintraege in Final Invoice Druck mit anzeigen.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Contracts - Lock eines Contracts in TimeSheet verschoben.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 7.11.2014: 1.1-14 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: FinalInvoiceAdd \n";
echo "							<UL>\n";
echo "								<LI>Terms Auswahl entfernt.</LI>\n";
echo "								<LI>Editierbare Felder gelb eingefaerbt.</LI>\n";
echo "								<LI>Hinweis auf auszufuellende Felder aus Ueberschrift entfernt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: PrintMissionFolder - PCASP CV (Lebenslauf) eingebunden.</LI>\n";
echo "						<LI>Change: SimpleUpload - Upload CV (PCASP Lebenslauf) zugefuegt.</LI>\n";
echo "						<LI>Change: MyPcasp \n";
echo "							<UL>\n";
echo "								<LI>Block CV (Lebenslauf) eingebunden.</LI>\n";
echo "								<LI>Neu in Stammdaten aufgenommene Qualifications werden mit angeboten.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: StatusReport - Mouseouver Tooltip bei Contractbuttons erweitert mit Vessel + Company Infos.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.11.2014: 1.1-13 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Links der Partnergrafiken entfernt.</LI>\n";
echo "						<LI>Change: FinalInvoiceAdd - Paid Provisional in die Anzeige eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 4.11.2014: 1.1-12 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing - Hinweis mit Anzahl Kalkulierter Stunden eingebunden. Add Days in Rot.</LI>\n";
echo "						<LI>Change: FinalInvoiceAdd - Hinweis mit Anzahl Kalkulierter Stunden eingebunden. Add Days in Rot.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 3.11.2014: 1.1-11 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractTimeSheet - Fehlerhinweis, wenn Zeitreihenfolge nicht korrekt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>31.10.2014: 1.1-10 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractTimeSheet - Erzeugung der Final Invoice angehaengt.</LI>\n";
echo "						<LI>New: FinalInvoiceAdd - Anlage + Bearbeitung der Final Invoice.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.10.2014: 1.1-9 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - Neue Spalte 'Proposed with Proposal' eingefuegt.</LI>\n";
echo "						<LI>Change: ProgConfig - Help Button Anzeige konfigurierbar.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.10.2014: 1.1-8 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SelectPmsc4Contract - Selektion der PMSC nicht mehr ueber Dropdown, sondern ueber klappbare Listboxen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.10.2014: 1.1-7 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Menu - Dynamische Anpassung der Tabellenanzahl an Erfordernissen gem. Access.</LI>\n";
echo "						<LI>Change: Contracts - Conclude Hinweis wird im Notice Feld eingetragen.</LI>\n";
echo "						<LI>Change: General - Bei Systemsperre durch Admin wird ein Hinweis ausgegeben und der Reset Button entfernt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>09.10.2014: 1.1-6 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MissionFolder \n";
echo "							<UL>\n";
echo "								<LI>An den Mission Folder wird der hochgeladene Signed Waiver angehaengt.</LI>\n";
echo "								<LI>Download personal Waiver angefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: MyPcasp \n";
echo "							<UL>\n";
echo "								<LI>PMSC darf bei Status concerns ebenfall einen Remark schreiben.</LI>\n";
echo "								<LI>Button fuer Klapptechnik der Qualification Boxen durch Grafikbuttons ersetzt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>08.10.2014: 1.1-5 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MissionFolder - PCASP Daten koennen fuer den Mail versand selektiert werden.</LI>\n";
echo "						<LI>Change: LIB - Emailversand wertet Typ Kennzeichen fuer Absender Adress Auswahl aus.</LI>\n";
echo "						<LI>Change: MyPcasp \n";
echo "							<UL>\n";
echo "								<LI>PMSC darf MRQ Status Eintrag lesen, wenn Status auf concerns gesetzt ist.</LI>\n";
echo "								<LI>Layout fuer klappbare Qualification Boxen geaendert.</LI>\n";
echo "								<LI>Status der Qualification Boxen (offen/geschlossen) wird gespeichert.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>07.10.2014: 1.1-4 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: PrintMissionFolder - PCASP Passport als Additional File verketten.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>06.10.2014: 1.1-3 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Feld Disembarkation Point jetzt editierbar.</LI>\n";
echo "						<LI>Change: SelectPmsc4Contract - Feld Disembarkation Point jetzt editierbar.</LI>\n";
echo "						<LI>Change: MyVesselA - Invoice Adressdaten + Acount Daten zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>02.10.2014: 1.1-2 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MissionFolder \n";
echo "							<UL>\n";
echo "								<LI>Mail Attachment als ZIP Archive.</LI>\n";
echo "								<LI>PCASP JPG + JPEG Files werden zu PDF umgewandelt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>01-10.2014: 1-1-1 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: PrintMissionFolder - PCASP Flagstate requirements eingebunden.</LI>\n";
echo "						<LI>Change: MissionFolder - PCASP Flagstate requirements eingebunden.</LI>\n";
echo "						<LI>Change: PcaspMdQuali - Aendern des Qualification type zugefuegt.</LI>\n";
echo "						<LI>Change: MyPcasp \n";
echo "							<UL>\n";
echo "								<LI>Language in Box Rechts verschoben.</LI>\n";
echo "								<LI>Default Qualifications in Box Rechts verschoben.</LI>\n";
echo "								<LI>Qualifications Approved (checkbox) zugefuegt.</LI>\n";
echo "								<LI>Default Qualifications klappbar.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>30.09.2014: 1.1-0 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload - PCASP Flagstate requirements zugefuegt.</LI>\n";
echo "						<LI>Change: MyPcasp \n";
echo "							<UL>\n";
echo "								<LI>Block Language neu eingebunden.</LI>\n";
echo "								<LI>View in Flagstate requirements klappt die Liste der Requirements auf.</LI>\n";
echo "								<LI>Erfassung Flagstate requirements eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: PcaspMdQuali - Erfassung new Qualification type zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>25.09.2014: 1.0-30 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Operations Erfassung in den Contract eingebunden.</LI>\n";
echo "						<LI>Delete: ContractOperations - Erfassung der Operations Daten bei Conclude entfernt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";


echo "				<LI><b>24.09.2014: 1.0-29 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Countries - Flagstate PCASP in Tabelle eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>23.09.2014: 1.0-28 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: DlBlankForm - Verwaltung von Blank Forms zugefuegt.</LI>\n";
echo "						<LI>Change: MissionFolder - Absender User Daten in Mailtext eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.09.2014: 1.0-27 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MissionFolder \n";
echo "							<UL>\n";
echo "								<LI>Sicht MRQ mit Upload + File Verwaltung eingebunden.</LI>\n";
echo "								<LI>Delete von Transit Folder Files eingebunden.</LI>\n";
echo "								<LI>Mail Versand eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.09.2014: 1.0-26 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MissionFolder \n";
echo "							<UL>\n";
echo "								<LI>Format umgestellt.</LI>\n";
echo "								<LI>Embarkation Form herausgenommen.</LI>\n";
echo "								<LI>Upload fuer Transit Folder Files angefuegt (Aktensack).</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: PrintMissionFolder \n";
echo "							<UL>\n";
echo "								<LI>Ueberschrift geaendert auf PCASP Information.</LI>\n";
echo "								<LI>Given Names zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ContractPricing - Bei Lumpsum sind Angabe der Tage + Teampreise pflicht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.09.2014: 1.0-25 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - Aufruf DisplayShareOfCommissions() im Edit Modus deaktiviert.</LI>\n";
echo "						<LI>Change: SelectPmsc4Contract - MRQ Terms werden nur angeboten, wenn vorhanden.</LI>\n";
echo "						<LI>Change: ContractPricing - MRQ Terms werden nur angeboten, wenn vorhanden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.09.2014: 1.0-24 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: ContractOperations - Erfassung der Operations Daten eingebunden.</LI>\n";
echo "						<LI>Change: ImportantContacts - Menureihenfolge sortierbar.</LI>\n";
echo "						<LI>Change: ContractPrint - Operations in Guardcon Page 1 eingebunden.</LI>\n";
echo "						<LI>Change: ClientDetails - Operations in Details zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.09.2014: 1.0-23 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoicePrint - Wenn keine Zahlung vom ShipManager, dann keine Commission berechnen.</LI>\n";
echo "						<LI>Change: BorderoSo - Berechnung ueberarbeitet.</LI>\n";
echo "						<LI>Change: BalanceOnAccount - Accountliste wird alphabetisch sortiert, wobei das MRQ Zwischenkonto immer oben in der Liste steht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.09.2014: 1.0-22 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: kalender - Englischsprachig, Jahr + Monat mit Dropdownbox.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.09.2014: 1.0-21 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Sort in die Listen (Tabellen) eingebunden.</LI>\n";
echo "						<LI>Change: SelectPmsc4Contract \n";
echo "							<UL>\n";
echo "								<LI>Select PMSC zugefuegt. Erst Auswahl eines PMSC, erst dann Liste mit Boarding/Dropoff Points anzeigen.</LI>\n";
echo "								<LI>Aktiv/Deaktiv Anzeige mit gruenem/rotem Punkt statt checkbox.</LI>\n";
echo "								<LI>Spalte Ready to operate aus Tabelle entfernt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: PMSC_points \n";
echo "							<UL>\n";
echo "								<LI>Aktiv/Deaktiv Anzeige mit gruenem/rotem Punkt statt checkbox.</LI>\n";
echo "								<LI>Spalte Ready to operate aus Tabelle entfernt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 9.09.2014: 1.0-20 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp \n";
echo "							<UL>\n";
echo "								<LI>Nach Save der Details auf Details Seite bleiben (Kein Ruecksprung auf Uebersicht).</LI>\n";
echo "								<LI>Bei Delete muss ein Warnhinweis (Messagebox) bestaetigt werden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>New: ImportantContacts - Important Adress Erfassung/Anzeige zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 3.09.2014: 1.0-19 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - Seamans Card zusaetzlich mit ValidFrom + Until Erfassung.</LI>\n";
echo "						<LI>Change: PMSC_points - Deaktivieren eines Dropoff Points, setzt Ready to operate auf Rot.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.08.2014: 1.0-18 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - Aktivieren/Deaktivieren der Sektion 10 Datenerfassung.</LI>\n";
echo "						<LI>Change: StatusReport \n";
echo "							<UL>\n";
echo "								<LI>(Sicht MRQ) Not Approved PCASP Files in Sektion 10 wird nur ausgewertet, wenn aktiv.</LI>\n";
echo "								<LI>(Sicht MRQ) Fehlende Approved fuer uploaded PCASP Files werden unter PCASP angezeigt.</LI>\n";
echo "								<LI>(Sicht MRQ) Fehlende Approved fuer uploaded Terms Files werden unter Terms angezeigt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>25.08.2014: 1.0-17 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - Aenderungen an den Daten durch PMSC setzt PCASP auf Pending.</LI>\n";
echo "						<LI>Change: Countries - Anzeige + Upload fuer Flagstate Details eingebunden.</LI>\n";
echo "						<LI>Change: SimpleUpload - Flagstate Details zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.08.2014: 1.0-16 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: PrintMissionFolder - Seamans Book + Seamans Card eingebunden.</LI>\n";
echo "						<LI>Change: SimpleUpload - Upload fuer PCASP Seamans Card zugefuegt.</LI>\n";
echo "						<LI>Change: MyPcasp - Seamans Card eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>21.08.2014: 1.0-15 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: General - Personal Contact Info als Fix Text eingebunden.</LI>\n";
echo "						<LI>Change: ContractPrint - Ausgabe Pricing an neues Proposallayout angepasst.</LI>\n";
echo "						<LI>Change: MissionFolder \n";
echo "							<UL>\n";
echo "								<LI>Selection des benutzen Passes eingebunden.</LI>\n";
echo "								<LI>Embarkation Form Download/Upload + View eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: SimpleUpload \n";
echo "							<UL>\n";
echo "								<LI>Upload fuer Pass 2 + Visa 2 zugefuegt.</LI>\n";
echo "								<LI>Embarkation Form Upload zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: PrintMissionFolder - Selektierte Pass + Visa Daten in PCASP Druck eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.08.2014: 1.0-14 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - Erfassung der Passport Details 2 + Visa zu Passport 2 zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.08.2014: 1.0-13 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Speichern des Charterers eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.08.2014: 1.0-12 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoicePrint - Anzahl Tage werden bei Agreement mit angezeigt.</LI>\n";
echo "						<LI>Change: ContractPricing - Ship Manager bekommt Teamkosten Aufstellung auch bei Festpreis angezeigt.</LI>\n";
echo "						<LI>Change: lov_Reeder - Liste alphabetisch sortiert.</LI>\n";
echo "						<LI>Change: lov_PMSC - Liste alphabetisch sortiert.</LI>\n";
echo "						<LI>Change: BorderoSo - Accountliste wird alphabetisch sortiert, wobei das MRQ Zwischenkonto immer oben in der Liste steht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>12.08.2014: 1.0-11 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoicePrint - Time Related Cost + Final alteration eingebunden.</LI>\n";
echo "						<LI>Change: Contracts - Invoice mit Time Related Cost + Final alteration erweitert.</LI>\n";
echo "						<LI>Change: ContractTimeSheet - Invoice mit Time Related Cost + Final alteration erweitert.</LI>\n";
echo "						<LI>Change: ContractPricing - Invoice mit Time Related Cost + Final alteration erweitert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.08.2014: 1.0-10 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MissionFolder - Adressdaten geaendert und Mission gegen Transit ausgetauscht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>29.07.2014: 1.0-9 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - VAT eingebunden. VAT + Bankcode keine Pflichtfelder.</LI>\n";
echo "						<LI>Change: ContractPricing - Additional Final zugefuegt (Nur bei Aufruf ueber Timesheet).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.07.2014: 1.0-8 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyVesselA - Shipspeed Ueberpruefung geaendert.</LI>\n";
echo "						<LI>Change: ClientFlagstateReg - regulations -> certificate umbenannt + Titel geaendert.</LI>\n";
echo "						<LI>Change: PMSC_points - Delete in activate/deactivate umgestellt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>25.07.2014: 1.0-7 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MissionFolder - Mission in Transit umbenannt.</LI>\n";
echo "						<LI>Change: ContractShowAccess - ueberarbeitet.</LI>\n";
echo "						<LI>Change: MyVesselA - Dropdownfilter fuer Active/Non active bei edit + insert entfernt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>24.06.2014: 1.0-6 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Terms aus Proposal werden bei Conclude in den Contract uebernommen.</LI>\n";
echo "						<LI>Change: ContractPricing - Hinweis anzeigen, wenn Term geaendert wurden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>23.06.2014: 1.0-5 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing - Terms Auswahl/Anzeige in Pricing eingebunden.</LI>\n";
echo "						<LI>Change: MyPcasp \n";
echo "							<UL>\n";
echo "								<LI>Block 'Work Relation' Anz.Jobs entfernt.</LI>\n";
echo "								<LI>Block 'Job Qualification' deaktiviert.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.06.2014: 1.0-4 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: BalanceOnAccount - Ballance on Account zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.06.2014: 1.0-3 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Datumsfilter in den Listen zugefuegt. Default Date from = heute - 3 Monate.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.06.2014: 1.0-2 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: TimeSheetPrint - (PrintDivFunctions) Ausgabe des individuellen Start Points.</LI>\n";
echo "						<LI>Change: ContractTimeSheet - Erfassung eines individuellen Starting Points eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "</BR>\n";
echo "				<LI><b>17.06.2014: 1.0-1 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI><b>Change: General - Live Schaltung.</b></LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";
echo "</BR>\n";

echo "				<LI><b>16.06.2014: 0.0-178 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SelectPmsc4Contract - Nur aktivierte PMSC auflisten.</LI>\n";
echo "						<LI>Change: Contracts - Filter (declined/withdrawn) aus Concluded Contracts nach Declined Contracts verschoben.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.06.2014: 0.0-177 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Bezeichnungen Notice zu Remarks geaendert.</LI>\n";
echo "						<LI>Change: MyPcasp - Feldbezeichnungen in der Rubik Jobs geaendert.</LI>\n";
echo "						<LI>Change: Postlog - Tabellenueberschrift geaendert.</LI>\n";
echo "						<LI>Change: ContractTerms - Last Action Hinweis, wenn Aenderungen an den Modifications vorgenommen wurden.</LI>\n";
echo "						<LI>Change: ContractPricing \n";
echo "							<UL>\n";
echo "								<LI>Bezeichnungen bei Mobilisation + Demobilisation geaendert (Transfer fee).</LI>\n";
echo "								<LI>Hinweis wenn Tax und Tax exemption nicht gefuellt sind.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: BorderoSo \n";
echo "							<UL>\n";
echo "								<LI>Bei Aufruf aus Paid + Unpaid wird der Balance Button deaktiviert.</LI>\n";
echo "								<LI>Vorzeichenbestimmung +/- ueberarbeitet.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>12.06.2014: 0.0-176 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoicePrint \n";
echo "							<UL>\n";
echo "								<LI>Komplette Umstellung des Layouts.</LI>\n";
echo "								<LI>Commission Detals werden als Attachment an Invoice Ship Manger + Credit Note PMSC angehaengt.</LI>\n";
echo "								<LI>Berechnung der Commission pro Invoice Rubrik eingebunden (Team, Mobilisation, Demobilisation, Other).</LI>\n";
echo "								<LI>Footer in PDF Methoden eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ContractPricing - Umstellung des Formulars (Layout) fuer Erfassung Lumpsum mit Details.</LI>\n";
echo "						<LI>Change: UnpaidInvoices - Pruefung auf numerische Eingabe optimiert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.06.2014: 0.0-175 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Feld fuer Erfassung eines Charterers zugefuegt.</LI>\n";
echo "						<LI>Change: Postlog - Eigenen Namen aus Filterliste herausgenommen (Ausser bei MRQ).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 4.06.2014: 0.0-174 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UnpaidInvoices - Startdate default leer.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.05.2014: 0.0-173 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: userprot - Filter fuer Ausgabe true + false login zugefuegt.</LI>\n";
echo "						<LI>Change: MyPcasp - Bei Neuanlage wird ein Rahmen um die Passport Daten gelegt.</LI>\n";
echo "						<LI>Change: SelectPmsc4Contract - Fehlerbehebung bei Selektion fuer Remark.</LI>\n";
echo "						<LI>Change: ContractTerms - Button Texte geaendert.</LI>\n";
echo "						<LI>Change: ChPw - Button Exit (logout) entfernt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";


echo "				<LI><b>28.05.2014: 0.0-172 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: userprot - Ausgabe der gespeicherten Remote IP + Remote Port.</LI>\n";
echo "						<LI>Change: Login - Remote IP + Remote Port werden beim Login mit gespeichert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.05.2014: 0.0-171 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: PmscShareOfCommission - Erfassung der Kommissionswerte zugefuegt.</LI>\n";
echo "						<LI>Change: General - Zugriff auf _Demo + _Play DB eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>26.05.2014: 0.0-170 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing - Additional Team Cost Info bei ueberschreiten von n Tagen zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>23.05.2014: 0.0-169 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing - Reeder bekommt bei FixCost keine Einzelaufstellung angezeigt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.05.2014: 0.0-168 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing - Layout umgestellt. Ausgaben + Berechnungen (JS) komplett neu aufgebaut.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.05.2014: 0.0-167 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: PersContactReqInfo - Anzeige der Personal Contact Request Informationen.</LI>\n";
echo "						<LI>Change: StatusReport - (Sicht MRQ) Block 'Personal Contact Request Info' zugefuegt.</LI>\n";
echo "						<LI>Change: AjxServer - Personal Contact Request Info speichern.</LI>\n";
echo "						<LI>Change: PMSC_points - Personal Contact Info Daten -> Ajax.</LI>\n";
echo "						<LI>Change: MyVesselA - Personal Contact Info Daten -> Ajax.</LI>\n";
echo "						<LI>Change: Clients (Ship Manager, Broker, PMSC, Logistic) - Personal Contact Info Daten -> Ajax.</LI>\n";
echo "						<LI>Change: Contracts - Personal Contact Info Daten -> Ajax.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.05.2014: 0.0-166 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: AdmStartSystem - System Start / Restart.</LI>\n";
echo "						<LI>Change: Login - 'System Start Button' Berechtigung eingebunden.</LI>\n";
echo "						<LI>Change: UserVerwaltung - Berechtigung fuer Button 'System Start Button' eingebunden.</LI>\n";
echo "						<LI>Change: MyPcasp - Bei Neuanlage wird nur der Block 'Passport Details' erfasst. Rest ueber aendern (edit).</LI>\n";
echo "						<LI>New: LogisticServices - Bestell-Annahme/-Anzeige eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 8.05.2014: 0.0-165 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: LogisticOffer - Logistic Offer/Service Erfassung zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 7.05.2014: 0.0-164 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: LogisticPorts - Logistic Port Verwaltung zugefuegt.</LI>\n";
echo "						<LI>Change: MenuPosManagement - Verwaltung fuer Logistic User zugelassen.</LI>\n";
echo "						<LI>Change: MenuAuthManagement - Verwaltung fuer Logistic User zugelassen.</LI>\n";
echo "						<LI>Change: UserVerwaltung - Logistic User eingebunden.</LI>\n";
echo "						<LI>New: lov_Logistic - Logistic Client Erfassung (Role D).</LI>\n";
echo "						<LI>Change: ClientDetails - Details Erfassung fuer Logistic Clients eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.05.2014: 0.0-163 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload - Upload fuer PCASP Seamansbook zugefuegt.</LI>\n";
echo "						<LI>Change: MyPcasp - Block Seamansbook zugefuegt.</LI>\n";
echo "						<LI>Change: StatusReport - Assessments Status an neue Bezeichnungen angepasst.</LI>\n";
echo "						<LI>Change: ContractPostReports - Assessment Bezeichnungen geaendert.</LI>\n";
echo "						<LI>Change: PMSC_points - 'Minimum Teamsize on Hand' aus Tabelle entfernt.</LI>\n";
echo "						<LI>Change: MyPcasp - Block Insurance deaktiviert.</LI>\n";
echo "						<LI>Change: InvoicePrint - Bezeichnung Provisional gegen Preliminary ausgetauscht.</LI>\n";
echo "						<LI>Change: ContractPricing - Bezeichnung Provisional gegen Preliminary ausgetauscht.</LI>\n";
echo "						<LI>Change: ProvisionalInvoices - Bezeichnung Provisional gegen Preliminary ausgetauscht.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>30.04.2014: 0.0-162 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractTerms - Propose Box sperren, wenn Contract einseitig concluded wurde.</LI>\n";
echo "						<LI>Change: UnpaidInvoices - Dropdownfilter Ship Manager fuer MRQ eingebunden.</LI>\n";
echo "						<LI>Change: MyPcasp - Nach Erfassung eines neuen PCASP bleiben auf der PCASP Stammdaten Seite.</LI>\n";
echo "						<LI>Change: StatusReport - PMSC + ShipOwner bekommt nur seine Assessments angezeigt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>29.04.2014: 0.0-161 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - Mouseouver Tooltip bei Contractbuttons eingebunden.</LI>\n";
echo "						<LI>Change: ContractPricing \n";
echo "							<UL>\n";
echo "								<LI>Focus nach erfassen der FixCost auf Tax gesetzt.</LI>\n";
echo "								<LI>Bei Erfassung (und Bestaetigung) eines FixCost werden alle anderen Betraege geloescht.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: MyVessel \n";
echo "							<UL>\n";
echo "								<LI>Erfassung von Speed mit Punkt oder Komma moeglich.</LI>\n";
echo "								<LI>Selektion von P&I ohne Autosubmit.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.04.2014: 0.0-160 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - Auswertung fuer Terms Shipmanager + Terms PMSC eingebunden.</LI>\n";
echo "						<LI>Change: ClientDetails - Ruecksprung zu Status Report eingebunden.</LI>\n";
echo "						<LI>Change: SimpleUpload - Upload fuer Client Logo eingebunden.</LI>\n";
echo "						<LI>Change: ClientDetails - Company Logo Upload Button zugefuegt.</LI>\n";
echo "						<LI>Change: InvoicePrint - Wenn kein Company Logo vorhanden, leeres Image setzen.</LI>\n";
echo "						<LI>Change: General - Company Logo Verzeichnis eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>24.04.2014: 0.0-159 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UnpaidInvoices - Contract ID farbig. I = Gruen, C = Orange, M = Blau.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.04.2014: 0.0-158 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPostReports - Assessment PMSC zugefuegt.</LI>\n";
echo "						<LI>Change: StatusReport - Assessment PMSC in Auswertung Assessment eingebunden.</LI>\n";
echo "						<LI>Change: InvoicePrint - Provisionsabrechnung an PMSC sind Invoices, nicht Credit Note.</LI>\n";
echo "						<LI>Change: Login \n";
echo "							<UL>\n";
echo "								<LI>Max False Login aus DB zur Ueberpruefung verwenden.</LI>\n";
echo "								<LI>Bei Systemsperre wird eine Info Mail an die Admins versand.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ProgConfig - Max False Login Anzahl nun konfigurierbar.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.04.2014: 0.0-157 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload - Helpfilename als Info fuer Upload anzeigen.</LI>\n";
echo "						<LI>Change: Button 'Admin Set Help' in alle Sites eingebunden.</LI>\n";
echo "						<LI>Change: UserVerwaltung - Berechtigung fuer Button 'Admin Set Help' eingebunden.</LI>\n";
echo "						<LI>Change: ContractPricing - Berechnung Tax ueberarbeitet.</LI>\n";
echo "						<LI>Change: SelectPmsc4Contract - Wenn kein Flagstate approval erforderlich, wird Spalte 'Flagstate approval until' nicht gefuellt.</LI>\n";
echo "						<LI>Change: StatusReport - Buttonfarben geaendert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 9.04.2014: 0.0-156 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: AdmTools zugefuegt. (Upload Helpfiles).</LI>\n";
echo "						<LI>Change: SimpleUpload - Upload Helpfiles mit AdminTools zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 3.04.2014: 0.0-155 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPostReports - Contract ID in Title zugefuegt.</LI>\n";
echo "						<LI>Change: StatusReport \n";
echo "							<UL>\n";
echo "								<LI>Report fuer Ship Owner zugefuegt.</LI>\n";
echo "								<LI>Report fuer PMSC zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 3.04.2014: 0.0-154 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - Assessment eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 2.04.2014: 0.0-153 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPostReports - Assessment zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 1.04.2014: 0.0-152 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UnpaidInvoices - Suchfunktion 'search for' eingebunden. Suche erfolgt auf Teilstring ueber IncoiceNo, ShipManager, Vessel, IMO.</LI>\n";
echo "						<LI>Change: SimpleUpload - Upload PCASP Vaccination, Visa + Qualifications setzt Approval Flag zurueck.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>31.03.2014: 0.0-151 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - Bezeichnung 2. Team Leader gegen Deputy Team leader getauscht.</LI>\n";
echo "						<LI>Change: Stat_ContractShip - Filter Withdrawn + Declined zugefuegt.</LI>\n";
echo "						<LI>Change: Contracts - Embarkation ETA update um Approx 120 + Approx 96 erweitert.</LI>\n";
echo "						<LI>Change: InvoicePrint - Textaenderung im Footer.</LI>\n";
echo "						<LI>Change: ContractPrint - MRQ Guardcon Part 1 Contract ID in Header eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.03.2014: 0.0-150 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoicePrint \n";
echo "							<UL>\n";
echo "								<LI>Layout geaendert (Footer, Header, Adressdaten vom PMSC bei Invoice an SO).</LI>\n";
echo "								<LI>Tax in Invoice eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ContractPricing - Erfassung Tax eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>26.03.2014: 0.0-149 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SelectPmsc4Contract - Nur selektierte/aktivierte PMSC aus ReederMyPmsc zur Auswahl heranziehen.</LI>\n";
echo "						<LI>New: ReederMyPmsc - Selektion der PMSC eines Shipowners.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>25.03.2014: 0.0-148 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: General - Button 'Your Personal Contact' in alle Sites eingebunden.</LI>\n";
echo "						<LI>Change: SimpleUpload - Upload Post Reports eingebunden.</LI>\n";
echo "						<LI>Change: Contracts - Button Post Reports eingebunden.</LI>\n";
echo "						<LI>New: ContractPostReports - Post Reports Upload zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.03.2014: 0.0-147 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPrint - MRQ Guardcom (ohne Seite 1) zugefuegt.</LI>\n";
echo "						<LI>Change: SimpleUpload - Signed Waiver eingebunden.</LI>\n";
echo "						<LI>Change: MissionFolder \n";
echo "							<UL>\n";
echo "								<LI>Layout ueberarbeitet.</LI>\n";
echo "								<LI>Upload/Anzeige Signed Waiver zugefuegt.</LI>\n";
echo "								<LI>Rank zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.03.2014: 0.0-146 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MissionFolder - Contract ID wird in alle PCASP PDF Anhaenge nachgetragen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.03.2014: 0.0-145 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MissionFolder - PCASP Individual Waiver eingebunden.</LI>\n";
echo "						<LI>Change: PrintMissionFolder - Erzeugen der PCASP Individual Waiver zugefuegt.</LI>\n";
echo "						<LI>Change: Contracts - Fire arms in Contractformular eingebunden.</LI>\n";
echo "						<LI>Change: ContractPrint \n";
echo "							<UL>\n";
echo "								<LI>Guardcom Block 7 'Fire arms' Checkbox ankreuzen mit Daten aus DB.</LI>\n";
echo "								<LI>Guardcom Praeambel zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.03.2014: 0.0-144 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPrint - Ausdruck eigener Terms eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.03.2014: 0.0-143 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: PcaspMdQuali - Einfuegen neuer MD Qualifications eingebunden.</LI>\n";
echo "						<LI>Change: StatusReport - P&I eingebunden. Box 'ToDo' gegen 'P&I' getauscht.</LI>\n";
echo "						<LI>Change: PuIDetails - Nur MRQ darf approven, jede Aenderung durch Reeder loescht das Approval Flag.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>12.03.2014: 0.0-142 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Mission Folder Button in Gruen, wenn Mission Folder vorhanden ist.</LI>\n";
echo "						<LI>Change: UserVerwaltung - Datum Change PW in Tabelle zugefuegt.</LI>\n";
echo "						<LI>Change: UserVerwaltung - Filter fuer Anzeige PW zugefuegt.</LI>\n";
echo "						<LI>Change: ChPw - Zeitstempel Passwortaenderung eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>07.03.2014: 0.0-141 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: PrintMissionFolder - Erzeugen der PCASP Default Qualifications + Section 10 PDF zugefuegt.</LI>\n";
echo "						<LI>Change: MissionFolder - PDF mit PCASP Default Qualifications + Section 10 zugefuegt.</LI>\n";
echo "						<LI>Change: MyPcasp - Section 10 eingebunden.</LI>\n";
echo "						<LI>Change: SimpleUpload - PCASP Section 10 eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>06.03.2014: 0.0-140 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - Qualification in 'Default Qualification' + 'Eigene Qualification' getrennt.</LI>\n";
echo "						<LI>Change: SimpleUpload - PCASP Def_Qualification eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>04.03.2014: 0.0-139 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: PcaspMdQuali - Verwalten der PCASP Qualifications.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>03.03.2014: 0.0-138 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyVessel - P&I Club From + Until kommen aus PuI Stammdaten.</LI>\n";
echo "						<LI>Change: PuIClub - From + Until in Tabelle eingefuegt.</LI>\n";
echo "						<LI>Change: PuIDetails - From + Until zugefuegt.</LI>\n";
echo "						<LI>New: PrintMissionFolder - Erzeugen der PCASP Mission Folder PDF.</LI>\n";
echo "						<LI>Change: MissionFolder - PDF mit PCASP Mission Folder Details erzeugen (view).</LI>\n";
echo "						<LI>Change: SimpleUpload - PCASP Details Upload auf PDF Files eingeschraenkt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>25.02.2014: 0.0-137 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: MissionFolder - In eigene Seite gelegt.</LI>\n";
echo "						<LI>Change: Contracts - Mission Folder Block aus Contracts entfernt und dafuer Button Mission Folder zugefuegt.</LI>\n";
echo "						<LI>Change: lov_vessels - Vessels Base Data Equasis Link entfernt.</LI>\n";
echo "						<LI>Change: MyVessel - Equasis Link entfernt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>24.02.2014: 0.0-136 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: ChPw - ChangePasswort zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.02.2014: 0.0-135 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Layout (P&I Club + Vessel conform BMP4) geaendert um Contract Seite zu kuerzen.</LI>\n";
echo "						<LI>Change: lov_Reeder - Flagstate Button entfernt.</LI>\n";
echo "						<LI>Change: SimpleUpload - P&I Upload zugefuegt.</LI>\n";
echo "						<LI>Change: PuIDetails \n";
echo "							<UL>\n";
echo "								<LI>Approved Felder zugefuegt. (Nur von MRQ zu aendern).</LI>\n";
echo "								<LI>Upload eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.02.2014: 0.0-134 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload - Upload Mission Folder zugefuegt.</LI>\n";
echo "						<LI>Change: Contracts - Mission Folder eingebunden.</LI>\n";
echo "						<LI>Change: MyPcasp - Selektion der PCASP fuer Mission Folder eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.02.2014: 0.0-133 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyVessel - MRQ darf P&I Daten aendern.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.02.2014: 0.0-132 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyVessel - P&I Club Daten eingebunden.</LI>\n";
echo "						<LI>Change: Contracts - Zusaetzliche Zeile fuer P&I Club Daten in Vessel Daten Anzeige.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.02.2014: 0.0-131 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: PuIDetails - Aenderung/Neuanlage P&I Details.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.02.2014: 0.0-130 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: PuIClub - Stammdatenverwaltung P&I zugefuegt.</LI>\n";
echo "						<LI>Change: GeneralTerm - Ausgabeart Anhand der Fileextension bestimmt.</LI>\n";
echo "						<LI>Change: BorderoSo \n";
echo "							<UL>\n";
echo "								<LI>Bei Aufruf aus Unpaid Invoices werden Erfassungsfelder vorbelegt.</LI>\n";
echo "								<LI>Bei Aufruf aus Unpaid Invoices wird der Button Back zu Close.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: InvoicePrint - PDF Druck der MRQ Provisionsrechnung zugefuegt.</LI>\n";
echo "						<LI>Change: UnpaidInvoices \n";
echo "							<UL>\n";
echo "								<LI>Bei Save wird das BorderoSo als PopUp Fenster geoeffnet und die Editfelder werden vorbelegt.</LI>\n";
echo "								<LI>Ansicht fuer alle geoeffnet.</LI>\n";
echo "								<LI>Nur MRQ darf editieren.</LI>\n";
echo "								<LI>SO bekommt keine PMSC Invoices zu sehen.</LI>\n";
echo "								<LI>MRQ Provisionsrechnungen werden mit aufgelistet. (Ansicht nur fuer MRQ).</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.02.2014: 0.0-129 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: GeneralTerm - Images werden direkt angezeigt, andere Dokumente erzeugen das Fenster 'oeffnen mit'.</LI>\n";
echo "						<LI>Change: MyPcasp \n";
echo "							<UL>\n";
echo "								<LI>Delete in Visa, Vaccination und Qualification eingebunden.</LI>\n";
echo "								<LI>Leere Visa, Vaccination + Qualification werden nicht gespeichert.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.02.2014: 0.0-128 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload \n";
echo "							<UL>\n";
echo "								<LI>Upload Qualification eingebunden.</LI>\n";
echo "								<LI>Upload Visa eingebunden.</LI>\n";
echo "								<LI>Upload PCASP 1st Page + 2nd Page eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: MyPcasp \n";
echo "							<UL>\n";
echo "								<LI>Block Qualification zugefuegt. Visa koennen selbst eingestellt werden.</LI>\n";
echo "								<LI>Block Visa zugefuegt. Visa koennen selbst eingestellt werden.</LI>\n";
echo "								<LI>Family Name in Listentabelle zugefuegt.</LI>\n";
echo "								<LI>Vaccination 1st Page + 2nd Page zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.02.2014: 0.0-127 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload - Upload PCASP Vaccination eingebunden.</LI>\n";
echo "						<LI>Change: MyPcasp \n";
echo "							<UL>\n";
echo "								<LI>Layout geaendert.</LI>\n";
echo "								<LI>Block Home Adress entfernt.</LI>\n";
echo "								<LI>Block Vaccination neu aufgebaut. Impfungen koennen selbst eingestellt werden.</LI>\n";
echo "								<LI>Block Jobs Done entfernt bzw. in Jobs/Qualification eingebunden.</LI>\n";
echo "								<LI>Block MRQ Approval / comment umbenannt.</LI>\n";
echo "								<LI>Block Work Relation Layout geaendert.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 3.02.2014: 0.0-126 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: BorderoSo - MRQ Zwischenkonto zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>31.01.2014: 0.0-125 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractTimeSheet - Anzeige Bilder / Dokumente getrennt. Bilder werden proportional zur Fenstergroesse dargestellt.</LI>\n";
echo "						<LI>Change: MyPcasp - Anzeige Bilder / Dokumente getrennt. Bilder werden proportional zur Fenstergroesse dargestellt.</LI>\n";
echo "						<LI>Change: ShowPic - Darstellung von Bilder proportional zur Fenstergroesse.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.01.2014: 0.0-124 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UnpaidInvoices - Anzeige PDF File geaendert.</LI>\n";
echo "						<LI>Change: FinalInvoices - Anzeige PDF File geaendert.</LI>\n";
echo "						<LI>Change: ProvisionalInvoices - Anzeige PDF File geaendert.</LI>\n";
echo "						<LI>Change: Invoice Dokumentverzeichnis gegen Direktzugriff gesperrt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.01.2014: 0.0-124 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Debug + Error Protokollausgaben ueberarbeitet.</LI>\n";
echo "						<LI>Change: Contracts - Creating temporary Access Button in Gelb, wenn Tmp Access vorhanden ist.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.01.2014: 0.0-123 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Additional Information - Nationality Captain, Officers, Crew + BMP 4 zugefuegt.</LI>\n";
echo "						<LI>Change: UserVerwaltung - CSRF Abwehr eingebunden.</LI>\n";
echo "						<LI>Change: MenuPosManagement \n";
echo "							<UL>\n";
echo "								<LI>CSRF Abwehr eingebunden.</LI>\n";
echo "								<LI>Zugriff nur fuer Intern + Admin zugelassen.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: MenuAuthManagement \n";
echo "							<UL>\n";
echo "								<LI>CSRF Abwehr eingebunden.</LI>\n";
echo "								<LI>Extern bekommt nur Zugriff auf Extern User.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>23.01.2014: 0.0-122 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoicePrint - Layout geaendert (Footer, Header, Adressdaten).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>21.01.2014: 0.0-121 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Loginpruefung mit verschluesseltem Passwort.</LI>\n";
echo "						<LI>Change: UserVerwaltung - Passwortverschluesselung eingebunden.</LI>\n";
echo "						<LI>Change: Contracts - Wenn Festpreis, wird der Timesheet Button zu Lock Contract Button.</LI>\n";
echo "						<LI>Change: InvoicePrint - Berechnung mit Festpreisen zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.01.2014: 0.0-120 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing - Erfassung Festpreis eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.01.2014: 0.0-119 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Layout geaendert. Schrifttyp 'Copperplate Gothic Bold' eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.01.2014: 0.0-118 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Declined by PMSC erzeugt Info Mail an MRQ (edit_intern).</LI>\n";
echo "								<LI>MRQ, Shipowner + PMSC Terms Auswahl nur zugelassen, wenn auch Aktive gesetzt ist.</LI>\n";
echo "								<LI>In der Auflistung 'Declined Contracts' kann durch MRQ 'declined by PMSC' auf Approved gesetzt werden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: StatusReport \n";
echo "							<UL>\n";
echo "								<LI>Button in Proposed + Concluded by SO wechselt die Farbe je nach ueberschreiten des Datums. Grau < 4 Std. Gelb 4-8 Std. Rot > 8 Std.</LI>\n";
echo "								<LI>Button in Declined by PMSC wechselt die Farbe. Grau = Approved, Rot = not approved.</LI>\n";
echo "								<LI>Grauer Button in Declined by PMSC bleibt 7 Tage in der Box.</LI>\n";
echo "								<LI>Buttons innerhalb der Boxen werden 2spaltig aufgelistet.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.01.2014: 0.0-117 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - Button in Concluded Contracts wechselt die Farbe je nach ueberschreiten des Disembarkation Date. Grau vor Embarkation. Gruen zwischen Embarkation/Disambarkation. Gelb < 10 Tg. nach Disambarkation. Rot > 10 Tg. nach Disbarkation.</LI>\n";
echo "						<LI>Change: UnpaidInvoices \n";
echo "							<UL>\n";
echo "								<LI>Edit Button aus bezahlten Eintraegen entfernt.</LI>\n";
echo "								<LI>Im Edit Mode wird das Feld Paid mit der Summe vorbelegt, sofern dieses leer ist.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Contracts - In der Auflistung 'Declined Contracts' wird der Status 'declined by PMSC' farbl. hervorgehoben.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.01.2014: 0.0-116 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Login - Layout geaendert. Kooperationspartner und Octopus Schriftzug eingebunden.</LI>\n";
echo "						<LI>Change: FinalInvoices - MRQ / PMSC / SO mit unterschiedlichen Tabellen.</LI>\n";
echo "						<LI>Change: InvoicePrint - Berechnung mit den erhaltenen Betraegen durchfuehren.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.01.2014: 0.0-115 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ProvisionalInvoices - MRQ / PMSC / SO mit unterschiedlichen Tabellen.</LI>\n";
echo "						<LI>Change: UnpaidInvoices - Differenz Invoice Betrag zu Paid Betrag darf nicht groesser als $ 25,00 sein.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>02.01.2014: 0.0-114 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Sicherheits Ueberpruefungen/Aenderungen gem. PenTest.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.12.2013: 0.0-113 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: StatusReport - PCASP eingebunden.</LI>\n";
echo "						<LI>Change: SimpleUpload \n";
echo "							<UL>\n";
echo "								<LI>Upload fuer Vaccination Files eingebunden.</LI>\n";
echo "								<LI>Upload fuer Pcasp Pass eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: MyPcasp \n";
echo "							<UL>\n";
echo "								<LI>Unter Vaccination koennen mehrere Files Uploaded werden.</LI>\n";
echo "								<LI>Upload + View Pass zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.12.2013: 0.0-112 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: StatusReport - Programm Status Report zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.12.2013: 0.0-111 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SelectPmsc4Contract \n";
echo "							<UL>\n";
echo "								<LI>Wenn Flagstate Regulations noetig und PMSC ohne Flagstate Reg selektiert wird, erscheint ein Warnhinweis.</LI>\n";
echo "								<LI>Wenn Flagstate Regulations noetig, werden PMSC ohne Flagstate Reg rot angezeigt</LI>\n";
echo "								<LI>Additional costs + Minimum Teamsize aus Tabelle entfernt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Wenn Flagstate Regulations noetig und PMSC ohne Flagstate Reg selektiert wurde, erscheint eine Warnung beim proposen.</LI>\n";
echo "								<LI>Wenn Flagstate Regulations noetig und PMSC Flagstate verfaellt vor Dropout Datum, erscheint eine Warnung beim proposen.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: PMSC_points - cost aus Tabelle entfernt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.12.2013: 0.0-110 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - Flagstate Button wird gruen eingefaerbt, wenn gueltige Regulations vorhanden sind.</LI>\n";
echo "						<LI>Change: SelectPmsc4Contract - Wenn Flagstate Regulations noetig, koennen nur PMSC mit Flagstate Reg selektiert werden.</LI>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Select PMSC nur moeglich, wenn vorher ein Vessel selektiert wurde.</LI>\n";
echo "								<LI>Auswahl Ship legt Flag (State) ID fuer die Auswahl Select PMSC fest.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.12.2013: 0.0-109 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload - Upload fuer Flagstate Regulations eingebunden.</LI>\n";
echo "						<LI>Change: ClientDetails - Own Flagstate Regulations an PMSC angebunden.</LI>\n";
echo "						<LI>New: ClientFlagstateReg - Own Flagstate Regulations Verwaltung zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.12.2013: 0.0-108 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Vessels Base Data - eMail + SatPhone keine Pflichtfelder mehr.</LI>\n";
echo "						<LI>Change: MyVessel - eMail + SatPhone keine Pflichtfelder mehr.</LI>\n";
echo "						<LI>Change: UnpaidInvoices \n";
echo "							<UL>\n";
echo "								<LI>Mail mit Hinweise auf Final Credit Note an PMSC versenden.</LI>\n";
echo "								<LI>PMSC Final Invoice/Creditnote erzeugen, wenn ShipOwner Final Invoice auf Paid gesetzt wird.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.12.2013: 0.0-107 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoicePrint - Share of commissions aus PMSC Details (Stammdaten) eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 9.12.2013: 0.0-106 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UnpaidInvoices - Last Action Eintrag beim Erzeugen der Provisional Invoice gesetzt.</LI>\n";
echo "						<LI>Change: Contracts - Last Action Eintrag beim Erzeugen der Provisional Invoice gesetzt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.12.2013: 0.0-105 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ProvisionalInvoices - Set Seen ueberarbeitet.</LI>\n";
echo "						<LI>Change: UnpaidInvoices \n";
echo "							<UL>\n";
echo "								<LI>Mail mit Hinweise auf Provisional Credit Note an PMSC versenden.</LI>\n";
echo "								<LI>PMSC Provisional Invoice/Creditnote erzeugen, wenn ShipOwner Provisional Invoice auf Paid gesetzt wird.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 4.12.2013: 0.0-104 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - MRQ kann bei PMSC Share Of Commission pro Shipowner erfassen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.11.2013: 0.0-103 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Countries - Schalter fuer 'Own Flagstate regulations' eingefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.11.2013: 0.0-102 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload - Bei TERM Upload wird ein Hinweis in MrqToDo geschrieben.</LI>\n";
echo "						<LI>Change: Contracts - Auswahl fuer eigene Terms steht nur ueber vorhandene zur Verfuegung.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>26.11.2013: 0.0-101 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - MRQ, Shipowner + PMSC koennen eigene Terms in den Contract einbringen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.11.2013: 0.0-100 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientTerms - ShipOwner + PMSC koennen eigene Terms speichern. Nur MRQ darf diese approven.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.11.2013: 0.0-99 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Druckauswahl zugefuegt.</LI>\n";
echo "								<LI>Notice wird getrennt gespeichert (kann so sortiert dargestellt werden).</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.11.2013: 0.0-98 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - 'This contract is subject to following Standard Terms.' Kann jetzt bis zu 3 Term Buttons enthalten. Der Button Text wird in ClientTerms festgelegt.</LI>\n";
echo "						<LI>Change: ClientTerms - 'Button ID' + 'Button text' in Tabelle zugefuegt, zur Verwaltung von bis zu 3 Term Buttons.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>12.11.2013: 0.0-97 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Declined Listenansicht zugefuegt.</LI>\n";
echo "								<LI>Nach Save eines New Contracts wechselt die Ansicht in Listenmodus Proposed Contracts.</LI>\n";
echo "								<LI>Last Action Eintrag beim Erzeugen der Final Invoice gesetzt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: PMSC_points - GMT Erfassung wird nicht mehr benoetigt. Entfernt.</LI>\n";
echo "						<LI>Change: FinalInvoices - Timesheet an PDF Anzeige der Final Invoice angehaengt.</LI>\n";
echo "						<LI>New: ShowPdfFile - PDF Anzeigetool mit Merge zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.11.2013: 0.0-96 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload - TimeSheetUpload fuer Dateitypen 'DOCX', 'PDF', 'TXT', 'XLS', 'XLSX' zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 8.11.2013: 0.0-95 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: FinalInvoices \n";
echo "							<UL>\n";
echo "								<LI>Standby Ausgaben unterdruecken wenn keine vorhanden.</LI>\n";
echo "								<LI>Bei Gutschrift, Bankdaten von ShipOwner verwenden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: TimeSheetPrint \n";
echo "							<UL>\n";
echo "								<LI>PDF Filename, PDF Subject + PDF Titel in Druckausgabe eingebunden.</LI>\n";
echo "								<LI>Download Empty Form erzeugt ein leeres TimeSheet PDF Formular.</LI>\n";
echo "								<LI>Leere Datum/Zeitfelder nicht anzeigen.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 7.11.2013: 0.0-94 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: TimeSheetPrint - 2 Zeilig (From / Until to) + Ueberschrift farbig unterlegt.</LI>\n";
echo "						<LI>Change: ContractTimeSheet - Tabelle 2 Zeilig (From / Until to).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 6.11.2013: 0.0-93 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractTimeSheet - Hours in Tabelle (mit Berechnung) zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.11.2013: 0.0-92 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: BorderoSo \n";
echo "							<UL>\n";
echo "								<LI>Tabelle erweitert um set by + at.</LI>\n";
echo "								<LI>Storno nur fuer MRQ mit RW Berechtigung.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 4.11.2013: 0.0-91 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractTimeSheet \n";
echo "							<UL>\n";
echo "								<LI>Spaltenposition von Type + Comment getauscht.</LI>\n";
echo "								<LI>Personen Anzahl, From + To werden aus Contract entnommen. Nicht mehr editierbar.</LI>\n";
echo "								<LI>Date + Time Formatvorgabe in Header der Tabelle anzeigen.</LI>\n";
echo "								<LI>Erfasstes Zeittrennzeichen '.' in ':' umwandeln.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: FinalInvoices - Shipmanager + Pmsc duerfen alle Invoices zu ihrem Contract sehen.</LI>\n";
echo "						<LI>Change: ProvisionalInvoices - Shipmanager + Pmsc duerfen alle Invoices zu ihrem Contract sehen.</LI>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Contractstatus (conclude / decline etc.) mit Uhrzeit anzeigen.</LI>\n";
echo "								<LI>Time Sheet Button farbig unterlegt. Gelb = unlocked, Gruen = locked.</LI>\n";
echo "								<LI>Notice Aenderung auch nach conclude moeglich.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ContractLastAction \n";
echo "							<UL>\n";
echo "								<LI>ActionTime + SeenTime in Tabelle zugefuegt.</LI>\n";
echo "								<LI>Eigene Aenderungen werden sofort als gelesen markiert.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ContractPricing - Pricing 'Edit' Button entfernen, sobald eine Partei concluded hat.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>29.10.2013: 0.0-90 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UnpaidInvoices \n";
echo "							<UL>\n";
echo "								<LI>View + Edit Button nur anzeigen, wenn Invoice File vorhanden ist.</LI>\n";
echo "								<LI>Getrennte Files fuer Shipmanager + PMSC auswerten.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ContractTimeSheet - Print Funktion integriert.</LI>\n";
echo "						<LI>New: TimeSheetPrint - Neu zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.10.2013: 0.0-89 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoicePrint - Final Invoice an Timesheet angepasst.</LI>\n";
echo "						<LI>Change: ContractTimeSheet \n";
echo "							<UL>\n";
echo "								<LI>Contract Info Massage ueber unlock eingebunden.</LI>\n";
echo "								<LI>Unlock setzt Final Invoice auf Canceled.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: FinalInvoices \n";
echo "							<UL>\n";
echo "								<LI>Speichern des Datums an dem sich der PMSC / Shipmanager die Final Invoice das erste mal angesehen hat.</LI>\n";
echo "								<LI>Unterschiedliche Ansichten je Role.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Statement Erfassung/Anzeige/Verarbeitung deaktiviert. (Ersetzt durch Time Sheet).</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>25.10.2013: 0.0-88 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ProgConfig - Max Diff Time (fuer erlaubte Differenz by Contract Statements Standby + Onboard) entfernt.</LI>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>eMail Benachrichtigung an Reeder ueber die Final Invoice.</LI>\n";
echo "								<LI>Final Invoice fuer Shipmanager wird bei Lock des Timesheets durch PMSC automatisch erzeugt.</LI>\n";
echo "								<LI>Umstellung von Contract Statements auf Time Sheet.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>23.10.2013: 0.0-87 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractTimeSheet - Fehlerpruefung, Add Button, Lock/Unloack Button zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.10.2013: 0.0-86 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: SimpleUpload - Upload von TimeSheets zugefuegt.</LI>\n";
echo "						<LI>New: ContractTimeSheet - Contract Time Sheet Erfassung eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>21.10.2013: 0.0-85 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractTerms - eMail Benachrichtigung an MRQ bei Aenderung der 'Specific Contract Modifications'.</LI>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Freigeben aller zusammenhaengenden Contracts bei ReOpen.</LI>\n";
echo "								<LI>ReOpen wird nicht zur Verfuegung gestellt, wenn bereits eine Provisional Invoice existiert.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: UserVerwaltung - ManageAccount auch fuer edit_intern geoeffnet.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.10.2013: 0.0-84 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Provisional Invoice fuer Shipmanager wird bei conclude durch PMSC erzeugt.</LI>\n";
echo "								<LI>Erstellen der Provisional Invoice durch PMSC erzeugt eine eMail an Shipmanager.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ProvisionalInvoices \n";
echo "							<UL>\n";
echo "								<LI>Speichern des Datums an dem sich der PMSC / Shipmanager die Provisional Invoice das erste mal angesehen hat.</LI>\n";
echo "								<LI>Unterschiedliche Ansichten je Role.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.10.2013: 0.0-83 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractLastAction - Farben veraendert. Weisse Schrift auf roten Hintergrund.</LI>\n";
echo "						<LI>Change: ContractPricing - Sicherheitsueberpruefung gegen veraendern des Proposals nach conclude eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.10.2013: 0.0-82 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Erfassung der PMSC Embarkation/Disembarkation Zeiten erfolgt nun direkt in GMT, somit keine Zeitzonenberechnung mehr.</LI>\n";
echo "								<LI>Headline PMSC angepasst. GMT statt local und Hinweis auf Format.</LI>\n";
echo "								<LI>Block 'Statement' + 'Embarkation Time Update' wird nur noch bei Concluded Contracts angeboten.</LI>\n";
echo "								<LI>UTF8 Umwandlung bei Autosuggest Felder fuer Anzeige der Umlaute.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ContractPricing - Zeitzonenberechnung entfernt, da Erfassung der Zeiten direkt in GMT erfolgt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.10.2013: 0.0-81 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoicePrint \n";
echo "							<UL>\n";
echo "								<LI>Bei Final Invoice kein Hinweis auf 'No Provisional Invoice' anzeigen.</LI>\n";
echo "								<LI>Bei Prov. Invoice Embarkation/Disambarkation Date Time anzeigen.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Contracts - Button 'Proposal' bei aktiven Contract default in Gelb.</LI>\n";
echo "						<LI>Change: ContractPricing - Nicht ausgefuellte Felder werden bei der Anzeige des Proposals unterdrueckt.</LI>\n";
echo "						<LI>Change: MenuAuthManagement - Verwaltung fuer edit_intern zugelassen, ohne Zugriff auf Admins.</LI>\n";
echo "						<LI>Change: UserVerwaltung - Verwaltung fuer edit_intern zugelassen, ohne Zugriff auf Admins.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 8.10.2013: 0.0-80 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: UserVerwaltung - Sub-Admin Verwaltung deaktiviert.</LI>\n";
echo "						<LI>Change: PMSC_points - Remarks werden je dropoff Point getrennt verwaltet.</LI>\n";
echo "						<LI>Change: Countries - Edit von deaktivierten Flags eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 7.10.2013: 0.0-79 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: GeneralTerms - Terms Anzeige mit Auswahl der Region eingebunden.</LI>\n";
echo "						<LI>Change: ManageGeneralTerms - Upload mit Bestimmung der Region eingebunden.</LI>\n";
echo "						<LI>Change: ManageGeneralTerms - Select (dropdown) an Menue angepasst.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 2.10.2013: 0.0-78 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Separate Helpfiles je Role (ShipOwner, PMSC, MRQ) eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 1.10.2013: 0.0-77 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: MyPcasp - Status Pending + Status Remark zugefuegt.</LI>\n";
echo "						<LI>Change: ManageGeneralTerms - Term ID 12 + 13 zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>24.09.2013: 0.0-76 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Button 'Mission Folder' in Concluded Contracts eingebunden.</LI>\n";
echo "						<LI>Change: MyVessel - Broker aus der Maske herausgenommen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.09.2013: 0.0-75 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: BorderoSo - Filter fuer Contract zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.09.2013: 0.0-74 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: BorderoSo - Bordero Shipmanager Liste zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.09.2013: 0.0-73 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: MrqToDo - Todo Liste ueber Account zugefuegt.</LI>\n";
echo "						<LI>Change: UserVerwaltung - Manage Account (Nur MRQ) in User Verwaltung eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 3.09.2013: 0.0-72 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ClientDetails - MRQ Bankdaten fuer jeden Reeder/Broker separat verwalten.</LI>\n";
echo "						<LI>Change: MyPcasp - Upload von Passbildern eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 2.09.2013: 0.0-71 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: MyPcasp - Auflistung/Bearbeitung PCASP zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.08.2013: 0.0-70 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: UnpaidInvoices - Auflistung/Bearbeitung unbezahlter Rechnungen zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.08.2013: 0.0-69 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoicePrint - Berechnung Final Invoice eingebunden.</LI>\n";
echo "						<LI>Change: InvoicePrint - Invoice No zugefuegt.</LI>\n";
echo "						<LI>New: lov_MRQ - MRQ Stammdaten zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.08.2013: 0.0-68 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ProvisionalInvoices - View zeigt gespeicherte Invoice an.</LI>\n";
echo "						<LI>Change: InvoicePrint - Berechnung Provisional Invoice eingebunden.</LI>\n";
echo "						<LI>Change: InvoicePrint - Zwei Durchlaeufe fuer Invoice Druck Provisional. 1 = Reeder (Invoice), 2 = Pmsc (Credit Note).</LI>\n";
echo "						<LI>Change: InvoicePrint - Speichern der erstellten Invoice (Issued).</LI>\n";
echo "						<LI>Change: ClientDetails - Share of Commission in Tabelle eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.08.2013: 0.0-67 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: InvoicePrint - Zeitstempel (Issue Date) wird in DB Tabelle eingetragen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.08.2013: 0.0-66 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Bei Statements Zeitvergleich erlaubte Differenz aus Config beruecksichtigen.</LI>\n";
echo "						<LI>Change: ProgConfig - Max Diff Time (fuer erlaubte Differenz by Contract Statements Standby + Onboard) eingebunden.</LI>\n";
echo "						<LI>Change: FinalInvoices - Ausgabe des Wasserzeichens 'draft' zugefuegt.</LI>\n";
echo "						<LI>Change: ProvisionalInvoices - Ausgabe des Wasserzeichens 'draft' zugefuegt.</LI>\n";
echo "						<LI>Change: Stat_ContractShip - Filter (Ship + Contract Status) aktiviert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.08.2013: 0.0-65 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: InvoicePrint - Ausgabe der Provisional + Final Invoice als PDF.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.08.2013: 0.0-64 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Wenn PMSC + Ship Owner Statements Lock durchfuehren, werden die echten Zeiten in Invoice eingetragen und aus der Provisional Invoice eine Final Invoice.</LI>\n";
echo "								<LI>Wenn PMSC + Ship Owner concluded haben, wird eine Provisional Invoice angelegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 8.08.2013: 0.0-63 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Unlock Statements Button fuer MRQ eingebunden.</LI>\n";
echo "								<LI>Lock Statement Buttons fuer PMSC + Ship Owner eingebunden.</LI>\n";
echo "								<LI>eMail Versand bei Differenz in Statement Times eingebunden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ProgConfig - Mail Adressen fuer Intern1, Intern2 + Admin zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 1.08.2013: 0.0-62 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: FinalInvoices - Auflistung Final Invoices zugefuegt.</LI>\n";
echo "						<LI>Change: ProvisionalInvoices - Filter eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>26.07.2013: 0.0-61 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: ShowTimezones - Zeitzonen Anzeige zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>25.07.2013: 0.0-60 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: ProvisionalInvoices - Auflistung Provision Invoices zugefuegt.</LI>\n";
echo "						<LI>Change: InvoicePrint - Anzeige Provisional Invoice eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>24.07.2013: 0.0-59 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Menu - Zweite Headline (Subheadline) in Menuspalte eingefuegt.</LI>\n";
echo "						<LI>Change: Contracts - Button 'Statement times completed / Lock' eingefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.07.2013: 0.0-58 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: ContractShowAccess - Access Info Mail mit Login Daten wird versandt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.07.2013: 0.0-57 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Tabelle erweitert mit 'Granted access expire date'.</LI>\n";
echo "						<LI>New: ContractShowAccess - Anlegen eines temporaeren Logins fuer EIN Contract.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.07.2013: 0.0-56 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractTerms - Temp Session darf nicht aendern.</LI>\n";
echo "						<LI>Change: Contracts - Temp Session fuer EIN Contract eingebunden.</LI>\n";
echo "						<LI>Change: Login - Temp Session fuer EIN Contract eingebunden.</LI>\n";
echo "						<LI>Change: ManageGeneralTerms - Upload von DOCX, XLS + XLSX zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.07.2013: 0.0-55 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPrint \n";
echo "							<UL>\n";
echo "								<LI>Concluded Pricing im Anschluss an den Contract mit im PDF ausgeben.</LI>\n";
echo "								<LI>Specific Terms werden im Anschluss an den Contract mit im PDF ausgegeben.</LI>\n";
echo "								<LI>Ausgabe des Wasserzeichens 'draft' zugefuegt, wenn Contract nicht komplett concluded.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.07.2013: 0.0-54 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ProgConfig - Mail versand kann aktiviert/deaktiviert werden.</LI>\n";
echo "						<LI>Change: Contracts - LastAction Status wird gesetzt bei ReOpen.</LI>\n";
echo "						<LI>New: ContractPrint - Single Transit Contract PDF eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.07.2013: 0.0-53 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Der Conclude Button bleibt fuer PMSC solange gesperrt, bis der Reeder concluded hat.</LI>\n";
echo "								<LI>Approx ETA in Via Ports Tabelle zugefuegt.</LI>\n";
echo "								<LI>Layout Umstellung. Button Block vor Statements verschoben.</LI>\n";
echo "								<LI>Embarkation 24 hour Time Update wird 60 Minuten nach letzter Aenderung gesperrt.</LI>\n";
echo "								<LI>LastAction Status wird gesetzt bei Decline, Withdrawn + Conclude.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>12.07.2013: 0.0-52 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Embarkation Time Update zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.07.2013: 0.0-51 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: LIB - Source beautify.</LI>\n";
echo "						<LI>Change: ContractTerms - Fuehrt bei close ein refresh auf das Opener Window durch.</LI>\n";
echo "						<LI>Change: Contracts - Conclude Button steht erst zur Verfuegung, wenn alle Specific Terms bearbeitet wurden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.07.2013: 0.0-50 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing - Beim Neuanlage/Aendern eines Proposals wird ein Status in ContractLastAction gesetzt.</LI>\n";
echo "						<LI>New: ContractLastAction - Last Action in Contractlisten anzeigen mit rotem Hintergrund der ungelesenen Eintraege und Button fuer Lesebestaetigung.</LI>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Beim Aendern der Notice wird ein Status in ContractLastAction gesetzt.</LI>\n";
echo "								<LI>Spalte Last Action in Tabelle eingebunden mit Button zur Anzeige der letzten Aktionen im Contract. Bei ungelesenen Eintraegen ist der Button rot.</LI>\n";
echo "								<LI>Contract ID in eMail Message eingebunden.</LI>\n";
echo "								<LI>Contracts - Statustext fuer Declined + Conclude auf So + PMSC separiert.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 9.07.2013: 0.0-49 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing - Bei Concluded Contracts, Proposal Buttons eingefaerbt. Concluded Proposal gruen, ungueltiges Proposal rot.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 8.07.2013: 0.0-48 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing \n";
echo "							<UL>\n";
echo "								<LI>Header mit Contract Daten in Pricing Details eingebunden.</LI>\n";
echo "								<LI>Add Proposal Button nur bei Propose Contracts.</LI>\n";
echo "								<LI>Team Stand By Time mit Uebernahme aus Statements in Pricing eingebunden.</LI>\n";
echo "								<LI>Other Cost Text muss vorhanden sein, sonst wird der Betrag geloescht.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 5.07.2013: 0.0-47 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Dropdown fuer Conclude Proposol eingebunden. (Auswahl aktiviert den Conclude Button).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 3.07.2013: 0.0-46 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing \n";
echo "							<UL>\n";
echo "								<LI>Print aktiviert.</LI>\n";
echo "								<LI>Berechnung umgestellt. Spalte Lumpsum + expected entfernt.</LI>\n";
echo "								<LI>Erfassung von Remarks zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: E-Mail Protocol - fuer PMSC + ShipOwner zugaengig gemacht, aber eingeschraenkt fuer eigene Eintraege.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 1.07.2013: 0.0-45 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Beim Speichern Timedifferenz (Boarding / Dropoff) mit Beruecksichtigung auf Zeitverschiebung pruefen (Mindestzeit 8 Stunden).</LI>\n";
echo "								<LI>Dropdown Label 'Boarding region'' umbenannt in 'Select PMSC'.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Vessels Base Data - Sat Phone zugefuegt.</LI>\n";
echo "						<LI>Change: My Ships - Sat Phone zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>26.06.2013: 0.0-44 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: ShowFile - Dateianzeige zugefuegt.</LI>\n";
echo "						<LI>Change: SimpleUpload - Anzeige erlaubter Dateiextensions eingebunden.</LI>\n";
echo "						<LI>Change: SimpleUpload - Upload von General Terms eingebunden.</LI>\n";
echo "						<LI>New: ManageGeneralTerms - Verwaltung fuer MRQ General Terms zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>06.06.2013: 0.0-43 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing \n";
echo "							<UL>\n";
echo "								<LI>Pricing Edit/Save eingebunden.</LI>\n";
echo "								<LI>Team Leader Anzahl + Team Member Anzahl in 'Security Team' + Berechnung zugefuegt.</LI>\n";
echo "								<LI>Team Leader + Team Member in 'Security Team' + Berechnung zugefuegt.</LI>\n";
echo "								<LI>Stand by rate Team Leader in 'Security Team' + Berechnung zugefuegt.</LI>\n";
echo "								<LI>Stand by rate Team Member in 'Security Team' + Berechnung zugefuegt.</LI>\n";
echo "								<LI>Neues Layout (Mobilisation + Demobilisation).</LI>\n";
echo "								<LI>Erfassung fuer Summe Lumpum zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Contracts \n";
echo "							<UL>\n";
echo "								<LI>Hours fuer Captain + Pmsc in Statements zu On Board Hours geaendert.</LI>\n";
echo "								<LI>Stand By Date + Time fuer Captain + Pmsc in Statements zugefuegt.</LI>\n";
echo "								<LI>Stand By Hours fuer Captain + Pmsc in Statements zugefuegt.</LI>\n";
echo "								<LI>Pricing Details kann mehrere Proposals enthalten.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.05.2013: 0.0-42 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ProgConfig - Test eMail Adresse zugefuegt. (Im Testmodus werden alle eMails an eine definierte Testadresse gesandt.)</LI>\n";
echo "						<LI>Change: Contracts - Cancel Filter in Concluded Contracts eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 8.05.2013: 0.0-41 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Ships Base Data - Tabellenlayout geaendert.</LI>\n";
echo "						<LI>Change: My Ships - Tabellenlayout geaendert.</LI>\n";
echo "						<LI>Change: Contract Details Send Mail - Infotext fuer additional address zugefuegt.</LI>\n";
echo "						<LI>Contracts\n";
echo "							<UL>\n";
echo "								<LI>eMail Versand in Contracts eingebunden.</LI>\n";
echo "								<LI>Hinweis wenn Diff von Speed zu Base Data Speed zu gross.</LI>\n";
echo "								<LI>Contract Creator wird im Contract angezeigt.</LI>\n";
echo "								<LI>Via Ports mit 'none' vorbelegt.</LI>\n";
echo "								<LI>Bei New Contracts keine Statements.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: ContractTerms - Nur in Proposed Contracts duerfen Specific Terms angelegt werden.</LI>\n";
echo "						<LI>Change: UserVerwaltung - Sort der Tabellenspalten eingebunden.</LI>\n";
echo "						<LI>Change: MenuAuthManagement - Save gibt Rueckmeldung auf den Bildschirm.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>29.04.2013: 0.0-40 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Wird ein Contract vom Shipowner Concluded, werden alle anderen Contracts auf withdrawn gesetzt.</LI>\n";
echo "						<LI>Change: Contract Details Send Mail - Ship eMail Adresse als Default Adresse eingebunden.</LI>\n";
echo "						<LI>Change: Ships Base Data - eMail Adresse eingebunden.</LI>\n";
echo "						<LI>Change: My Ships - eMail Adresse eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>26.04.2013: 0.0-39 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contract Details Mail - Mail History.</LI>\n";
echo "						<LI>Change: Contract Details Mail - Email Attachment zugefuegt.</LI>\n";
echo "						<LI>New: Contract Details Send Mail - eMail Adresserfassungsfenster zugefuegt.</LI>\n";
echo "						<LI>New: Contract Details Mail eingebunden (Selektion der Capt. Info) mit Preview als PDF.</LI>\n";
echo "						<LI>Change: Contracts - Felder fuer 'Statements actual Time on Board' zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.04.2013: 0.0-38 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: Stat_ContractShip - neu eingebunden (nur Shipowner).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 8.03.2013: 0.0-37 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Countries - Mouseover Flaggen Vergroesserung deaktiviert.</LI>\n";
echo "						<LI>Change: My Ships - Mouseover Flaggen Vergroesserung deaktiviert.</LI>\n";
echo "						<LI>Change: Ships Base Data - Mouseover Flaggen Vergroesserung deaktiviert.</LI>\n";
echo "						<LI>Contracts\n";
echo "							<UL>\n";
echo "								<LI>Specific Modifications Button in gruen wenn Terms vorliegen und Tooltip auf Button gelegt.</LI>\n";
echo "								<LI>Filter Reeder eingebunden. Es koennen nur Reeder ausgewaehlt werden, die in den Contracten enthalten sind.</LI>\n";
echo "								<LI>Button Pricing Details aus Header entfernt und neben MRQ Terms gesetzt.</LI>\n";
echo "								<LI>Erstansicht auf Listenmodus umgestellt.</LI>\n";
echo "								<LI>Mouseover Flaggen Vergroesserung deaktiviert.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b> 1.03.2013: 0.0-36 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: ContractPricing - Berechnung der Team/Stunden eingefuegt.</LI>\n";
echo "						<LI>Change: Countries - Filter fuer Anzeige activ/non active zugefuegt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>24.01.2013: 0.0-35 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: My Brokers - Ship Manager verwalten jeweils ihre eigenen Broker. Die Broker werden aus den vorhandenen Stammdaten ausgew&auml;hlt oder zu diesen hinzugef&uuml;gt. Die Kontaktdaten (Person, Phone, Mobile, EMail) k&ouml;nnen von den Stammdaten abweichen. Die &uuml;brigen Daten k&ouml;nnen vom Ship Manager nur dann g&auml;ndert werde, wenn von diesem selbst angelegt.</LI>\n";
echo "						<LI>Change: My Ships - Es sind nur noch diejenigen Broker ausw&auml;hlbar, die in der My Brokers-Liste des betreffenden Ship Managers vorhanden und dort aktiviert (enabled) sind.</LI>\n";
echo "						<LI>Change: Ships Base Data - Ein Filter 'active (default) / non active / all' bestimmt den Umfang der jeweiligen Liste.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>21.01.2013: 0.0-34 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Contract Pricing eingebunden.</LI>\n";
echo "						<LI>New: ContractPricing - Invoice fuer Contract zugefuegt.</LI>\n";
echo "						<LI>New: My Users - Ein Sub-Admin darf User f&uuml;r seine Company anlegen und f&uuml;r diese auch Zugriffsrechte vergeben, jedoch nicht mehr Rechte als er selbst besitzt.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.01.2013: 0.0-33 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts - Reopen fuer MRQ eingebunden.</LI>\n";
echo "						<LI>Change: My Ships\n";
echo "							<UL>\n";
echo "								<LI>Datens&auml;tze werden nicht mehr gel&ouml;scht sondern deaktiviert oder aktiviert.</LI>\n";
echo "								<LI>Es gibt einen Filter - View: 'active' (default), 'non active' oder 'all'. Der Filter ist nur dann sichtbar, wenn ein Ship Manager ausgew&auml;hlt ist.</LI>\n";
echo "								<LI>Es k&ouml;nnen keine leeren S&auml;tze mehr gespeichert werden.</LI>\n";
echo "								<LI>Fuer die Neuaufnahme in die Liste und das &Auml;ndern von Details gibt es jetzt ein &auml;hnliches Formular wie in den Stammdaten.</LI>\n";
echo "								<LI>Bei 'Add new ship' kann auch direkt ein neues Schiff mit allen erforderlichen Daten angelegt werden. Es kann aber auch ein bereits vorhandenes ausgew�hlt werden durch Eingabe des Namens oder der IMO-Nummer.</LI>\n";
echo "								<LI>Bei der Neuaufnahme gibt es einen Button 'Clear all fields', der die Daten in allen Feldern zur&uuml;cksetzt und vorhandene Sperren aufhebt.</LI>\n";
echo "								<LI>Wenn beim Erfassen/&Auml;ndern ein vorhandenes Schiff ueber den Namen oder die IMO-Nummer ausgew&auml;hlt wird, dann sind die zentralen Stammdatenfelder gesperrt. Dies gilt f&uuml;r alle, um versehentliche &Auml;nderungen zu verhindern. Nur MRQ oder ein Admin kann diese Sperre aufheben (Button 'Edit all fields').</LI>\n";
echo "								<LI>Ship Manager d&uuml;rfen ihre vorhandenen Daten nur (de-)aktivieren und den Broker &auml;ndern.</LI>\n";
echo "								<LI>Im Formular-Titel wird der Name des Ship Managers angezeigt, wenn dieser feststeht.</LI>\n";
echo "								<LI>Deaktivierte Schiffe m&uuml;ssen erst aktiviert werden, um ihre Daten zu &auml;ndern.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.01.2013: 0.0-32 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Withdraw, Conclude, Decline eingebunden.</LI>\n";
echo "								<LI>PMSC Daten bleiben bei SaveFehler erhalten.</LI>\n";
echo "								<LI>Freeboard + Speed eingaben werden auf numeric ueberprueft.</LI>\n";
echo "								<LI>Flagstate wird bei New Contract aus Stammdaten uebernommen.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: PMSC_points - Title (Ueberschrift) geaendert.</LI>\n";
echo "						<LI>Change: SelectPmsc4Contract - Remark (PMSC) mit anzeigen.</LI>\n";
echo "						<LI>Change: SelectPmsc4Contract - Tabellenspalten umbenannt + neu positioniert.</LI>\n";
echo "						<LI>Change: PmscRemarks - Lesemodus zugefuegt (Nur lesen kein aendern).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>15.01.2013: 0.0-31 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>PMSC Daten (Datum/Uhrzeit) auf Format und Gueltigkeit ueberpruefen.</LI>\n";
echo "								<LI>Additional information in PMSC Daten entfernt.</LI>\n";
echo "								<LI>Additional information Feld 'Any other information' zugefuegt.</LI>\n";
echo "								<LI>Additional information Felder 3 - 8 entfernt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.01.2013: 0.0-30 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Layout + Text der Term Button geaendert.</LI>\n";
echo "								<LI>Flag mit Ausgabe des Countries.</LI>\n";
echo "								<LI>Additional Information mit Headline.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Ships (My Ships und Ships Base Data)\n";
echo "							<UL>\n";
echo "								<LI>Neben den Flaggen in den Listen werden auch die L&auml;ndernamen angezeigt.</LI>\n";
echo "								<LI>Pr&uuml;fungen f&uuml;r Baujahr und Breite modifiziert. Auch die Flagge ist jetzt ein Pflichtfeld.</LI>\n";
echo "								<LI>Auswahl und Reihenfolge der Felder von My Ships und Ships Base Data wurde angeglichen.</LI>\n";
echo "								<LI>Der Button f&uuml;r das &Ouml;ffnen der Ships Base Data aus My Ships heraus befindet sich jetzt in der Kopfzeile.</LI>\n";
echo "								<LI>Beschriftungen von Length, Breadth und Speed um Ma&szlig;einheit erg&auml;nzt.</LI>\n";
echo "								<LI>Direktes &Ouml;ffnen der Ship Types aus Ships Base Data heraus entfernt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.01.2013: 0.0-29 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contract - Datumsfelder bei der Erfassung ueberprueft.</LI>\n";
echo "						<LI>Change: Contract - Reihenfolge der Eingabefelder fuer TAB festgelegt.</LI>\n";
echo "						<LI>New: Postlog - E-Mail Protocol f&uuml;r versandte Mails.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.01.2013: 0.0-28 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: ContractTerms - Dialogseite fuer Terms zugefuegt.</LI>\n";
echo "						<LI>Change: Contract - Terms Dialog eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>07.01.2013: 0.0-27 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: lov_countries - Es gibt eine Liste mit 224 L&auml;ndern und ihren Flaggen. Wegen der vorgegebenen Zuordnung der Flaggen sind &Auml;nderungen (derzeit) nur eingeschr&auml;nkt m&ouml;glich.</LI>\n";
echo "						<LI>Change: lov_vessels - In den Ships Base Data kann jedem Schiff seine Flagge zugeordnet werden. Es k&ouml;nnen nur Flaggen ausgew&auml;hlt werden, deren L&auml;nder als 'active' gekennzeichnet sind.</LI>\n";
echo "						<LI>Change: lov_vessels - Die Schiffsflagge wird auch hier angezeigt, sofern in den Stammdaten (Shpis Base Data) zugeordnet.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>04.01.2013: 0.0-26 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Umbenennungen: 'Ship' statt 'Vessel' und 'Building Year' statt 'Year of Building'.</LI>\n";
echo "						<LI>Change: Keine Terms f&uuml;r Ship Manager, Broker und PMSC.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>03.01.2013: 0.0-25 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: PMSC Details - Die Minimum Teamsize und das zugeh&ouml;rige ready-to-operate-Kennzeichen ist jetzt jeweils den Drop Off Points zugeordnet statt wie bisher den Boarding Points.</LI>\n";
echo "						<LI>Change: lov_vessels - Der Link zu Equasis ist nur fuer MRQ (admin, intern) sichtbar.</LI>\n";
echo "						<LI>Change: UserVerwaltung - Umstellung auf Buttons statt Links.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>02.01.2013: 0.0-24 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: PMSC Details\n";
echo "							<UL>\n";
echo "								<LI>Wenn ein  Point angelegt wird, muss auch ein Drop Off Point  benannt werden.</LI>\n";
echo "								<LI>Wenn ein Drop Off Point hinzugef&uuml;gt wird, kann jetzt auch die Minimum Teamsize und das ready-to-operate-Kennzeichen des zugeh&ouml;rigen Boarding Points angepasst werden.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: lov_vessels - Wenn eine bereits vorhandene IMO-Nummer eingegeben wird, dann werden auf Wunsch dann die zugeh&ouml;rigen Daten zum &Auml;ndern ins Formular &uuml;bernommen.</LI>\n";
echo "						<LI>Change: My Vessels - Neues Feld 'Speed' aus den Basisdaten zur Anzeige hinzugef&uuml;gt. Daf&uuml;r entf&auml;llt 'Gauge'.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>28.12.2012: 0.0-23 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Kompatibilitaetsmodus fuer IE8 eingestellt.</LI>\n";
echo "								<LI>Layout Anpassungen.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Client Details (Ship Manager, Broker, PMSC)\n";
echo "							<UL>\n";
echo "								<LI>&Uuml;berpr&uuml;fung der Pflichtfelder aktiviert.</LI>\n";
echo "								<LI>&Auml;nderungen von Daten werden detailliert im Masterdata Protocol vermerkt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Vessels Base Data\n";
echo "							<UL>\n";
echo "								<LI>Neues Feld 'Speed' mit Norm-Wertebereich von 10 bis 30 (Knoten).</LI>\n";
echo "								<LI>Alle Felder sind Pflichtfelder.</LI>\n";
echo "								<LI>Vessels werden standardm&auml;&szlig;ig nach Namen sortiert.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: Regions of the World\n";
echo "							<UL>\n";
echo "								<LI>Neues Feld 'Sort' zur Festlegung einer Sortierfolge (optional).</LI>\n";
echo "								<LI>Daten werden nicht wirklich gel&ouml;scht sondern ggf. nur als gel&ouml;scht gekennzeichnet.</LI>\n";
echo "								<LI>Der Name der Region darf nicht leer sein.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.12.2012: 0.0-22 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Withdrawn Contract zugefuegt.</LI>\n";
echo "								<LI>Vertragsbuttons zugefuegt.</LI>\n";
echo "								<LI>Erzeugen der Contract ID zugefuegt.</LI>\n";
echo "								<LI>MRQ bekommt Auflistung der Proposed Contracts zur Auswahl.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>21.12.2012: 0.0-21 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Kennzeichnen und Ueberpruefen der Mandatory Fields eingebunden.</LI>\n";
echo "								<LI>Berechnung der Onboard Zeit (Total Time) eingebunden.</LI>\n";
echo "								<LI>Textboxen fuer Dialog zugefuegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.12.2012: 0.0-20 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contracts\n";
echo "							<UL>\n";
echo "								<LI>Felder fuer ETA + ETD in Via Port Erfassung zugefuegt.</LI>\n";
echo "								<LI>Die zum Zeitpunkt der Contract Erzeugung aktuellen Terms werden gespeichert.</LI>\n";
echo "								<LI>Anzeige Contract Erzeugers.</LI>\n";
echo "								<LI>Zusaetzliche Freitextfelder fuer Additional Travel data eingebunden.</LI>\n";
echo "								<LI>PMSC Drop Off Time wird default mit 12:00 vorbelegt.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>18.12.2012: 0.0-19 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Clients (Ship Manager, Broker, PMSC) -  Filter 'active (default) / non active / all' f&uuml;r den Umfang der jeweiligen Liste.</LI>\n";
echo "						<LI>Change: Client Details (Ship Manager, Broker, PMSC)\n";
echo "							<UL>\n";
echo "								<LI>Getrennte Felder jeweils f&uuml;r Zip Code/Town und Street/Number.</LI>\n";
echo "								<LI>Zus&auml;tzliches Feld f&uuml;r Mobil-Telefonnummer.</LI>\n";
echo "								<LI>Getrennte Felder f&uuml;r country code, city code und number bei den Telefonnummern.</LI>\n";
echo "								<LI>Kennzeichen 'activated' statt 'approved' mit Anzeige von Datum und User-Login.</LI>\n";
echo "								<LI>Anzeige von Anlage- und &Auml;nderungszeitpunkt (sofern vorhanden) mit User-Login.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>17.12.2012: 0.0-18 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Terms (MRQ, Ship Manager, Broker, PMSC)\n";
echo "							<UL>\n";
echo "								<LI>Das neue Feld 'active from' erhaelt bei Freigabe den jeweils gr&ouml;&szlig;eren Wert von 'valid from' und 'approved at'.<br>Solange die Freigabe erteilt ist, kann 'valid from' nicht ge&auml;ndert werden.</LI>\n";
echo "								<LI>Datum und Login-Namen des Users, der die Freigabe erteilt, anzeigen.</LI>\n";
echo "								<LI>Login-Namen des Uploaders anzeigen.</LI>\n";
echo "							</UL>\n";
echo "						</LI>\n";
echo "						<LI>Change: PMSC_points - Erfassung von Remarks eingebunden.</LI>\n";
echo "						<LI>New: PmscRemarks - Remarks edit fuer PMSC_points zugefuegt.</LI>\n";
echo "						<LI>Change: VesselBaseData - Equasis Link eingebunden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>16.12.2012: 0.0-17 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Regions - ID aus Tabelle entfernt.</LI>\n";
echo "						<LI>Change: VesselBaseData - Vessel Min/Max Daten geaendert. ID aus Tabelle entfernt.</LI>\n";
echo "						<LI>Change: ClientTerms - Lfdnr aus Tabelle entfernt, Filenamen aus Tabelle entfernt + Comments jetzt Contents und an Pos. von Filename gesetzt.</LI>\n";
echo "						<LI>Change: ShipTypes - ID aus Tabelle entfernt. Default Sortierung nach Schiffstyp alphabetisch.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>14.12.2012: 0.0-16 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: Master Data Vessels Base Data - Aufruf der Master Data Ship Types m&ouml;glich per Button 'new'.</LI>\n";
echo "						<LI>Change: Master Data Ship Types - L&ouml;schkennzeichen eingef&uuml;hrt, Pr&uuml;fung auf Eindeutigkeit und Links in Buttons ge&auml;ndert.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>13.12.2012: 0.0-15 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contract - Via Port eingebunden.</LI>\n";
echo "						<LI>Change: Contract - Terms eingebunden.</LI>\n";
echo "						<LI>Change: PMSC boarding/drop off points mit Abweichung +/- gegen&uuml;ber GMT.</LI>\n";
echo "						<LI>Change: PMSC Details - Audit Rates (%) sind jetzt Audited Transits (Anzahl).</LI>\n";
echo "						<LI>Change: Vessels Base Data - Layout f&uuml;r das Editieren ge&auml;ndert.</LI>\n";
echo "						<LI>Change: My Vessels - IMO und Vessel(name) sind Pflichtfelder &amp; die IMO darf nur einmal in jeder Liste sein.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>12.12.2012: 0.0-14 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Contract - Layout geaendert.</LI>\n";
echo "						<LI>Verwaltung fuer My Vessels (ship owners) vervollst&auml;ndigt mit M&ouml;glichkeit der Neuaufnahme von Vessel Base Data.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>11.12.2012: 0.0-13 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Stammdatenverwaltung fuer Vessels vervollst&auml;ndigt und Plausibilit&auml;tspr&uuml;fungen beim Speichern eingebaut.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>10.12.2012: 0.0-12 - New:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: Contract - Contractformular eingebunden.</LI>\n";
echo "						<LI>New: Master Data Reeder/Broker/PMSC: Upload der Terms mit G&uuml;ltigkeitsdatum und Kommentaren.</LI>\n";
echo "						<LI>New: Jeder Client (auch MRQ) kann seine Terms selbst verwalten.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>06.12.2012: 0.0-11 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Reeder/Broker/PMSC sind Pflichtfelder besitzen ein Freigabe-Kennzeichnen ('approved').</LI>\n";
echo "						<LI>Nur diejenigen Reeder/Broker/PMSC, die freigegeben und nicht gel&ouml;scht sind, sollen verwendet werden k&ouml;nnen.</LI>\n";
echo "						<LI>Master Data Reeder/Broker/PMSC: Aufruf zu den hochgeladenen Terms eingebaut (under construction).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>05.12.2012: 0.0-11 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Umstellung der Stammdaten f&uuml;r Broker und PMSC auf Popup-Details und differenzierte Bankdaten wie f&uuml;r Reeder.</LI>\n";
echo "						<LI>Die Namen der Reeder/Broker/PMSC sind Pflichtfelder und werden vor dem Speichern auf Eindeutigkeit gepr&uuml;ft.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>04.12.2012: 0.0-10 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Die Stammdaten der Reeder enthalten jetzt differenzierte Bankdaten.</LI>\n";
echo "						<LI>Zum &Auml;ndern der Reeder-Stammdaten wird jetzt ein Popup-Fenster ge&ouml;ffnet.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>30.11.2012: 0.0-9 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>PMSC Details (Boarding Points): Fuer die Drop off-Points gibt es ein zus&auml;tzliches Freitextfeld 'cost' f&uuml;r max. 80 Zeichen.</LI>\n";
echo "						<LI>Es wird vor dem Speichern gepr&uuml;ft, ob ein Drop off-Point bezogen auf seinen Boarding Point nur einmal vorhanden ist.</LI>\n";
echo "						<LI>PMSC Details werden nicht wirklich gel&ouml;scht sondern nur als gel&ouml;scht gekennzeichnet.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>29.11.2012: 0.0-8 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: Menu - Ausgabe des MRQ Logos links im Header und des Kundenlogos rechts im Header.</LI>\n";
echo "						<LI>PMSC Boarding Points werden gruppiert in der Liste angezeigt. Beim Editieren wird jeweils die nur die betreffende Gruppe angezeigt.</LI>\n";
echo "						<LI>Es wird vor dem Speichern gepr&uuml;ft, ob ein Boarding Point bereits vorhanden ist.</LI>\n";
echo "						<LI>Die Sortierung der Boarding Points ist fest vorgegeben nach Region, PMSC, Boarding Pont und Drop off Point (alphabetisch).</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>27.11.2012: 0.0-7 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>PMSC Boarding Points jeweils mit mehreren Drop Off-Points</LI>\n";
echo "						<LI>Stammdatenverwaltung Regionen jetzt ohne Google Maps</LI>\n";
echo "						<LI>Die Menues sind maximal nur 4-spaltig</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>23.11.2012: 0.0-6 - New:</b>\n";
echo "					<UL>\n";
echo "						<LI>Stammdatenverwaltung fuer Basisdaten von Schiffen</LI>\n";
echo "						<LI>Stammdatenverwaltung fuer Schiffstypen</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>22.11.2012: 0.0-5 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Anwender eines Reeders/PMSC koennen jeweils nur die Daten ihrer eigenen Company sehen.</LI>\n";
echo "						<LI>Reeder, Makler und PMSC haben jeweils ihre eigenen Menues und Zugriffsberechtigungen.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>21.11.2012: 0.0-4 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>Change: lov_Reeder - Reeder, Makler und PMSC haben jeweils ihre eigenen Nummernkreise mit vorangestellten Kennzeichen A, B oder C.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>20.11.2012: 0.0-3 - New/Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: lov_Reeder- Neue Stammdatenerfassung f&uuml;r Makler (Agents).</LI>\n";
echo "						<LI>Change: UserVerwaltung - Die User k&ouml;nnen im Usermanagement einer Company zugeordnet werden.</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>19.11.2012: 0.0-2 - Change:</b>\n";
echo "					<UL>\n";
echo "						<LI>New: lov_PMSC - PMSC Details umgestellt auf zweifachen Filter f&uuml;r Regions und PMSC</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "				<LI><b>31.10.2012: 0.0-1 - New:</b>\n";
echo "					<UL>\n";
echo "						<LI>Initial version - the very first beginning</LI>\n";
echo "					</UL>\n";
echo "				</LI>\n";

echo "			</UL>\n";
echo "		</TD>\n";
echo "	</TR>\n";
echo "</TABLE>\n";


//---
//- HTML End Bereich erzeugen
//---
echo "	</body>\n";
HtmlFoot($sName);													// HTML Seitenende (lib)

?>
