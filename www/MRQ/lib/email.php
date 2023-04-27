<?php

//---------------------------------------------------------------------------
//- Name	: 	email.php													-
//- Descript:	Versand per EMail mit dem PHPMailer 						-
//- created	:	 8.01.2013 - A. Bruckardt									-
//- change	:	25.04.2013 - B. Fischer										-
//-					- _SendeMail()			geaendert						-
//-					- PostMail()			geaendert						-
//-				22.05.2013 - B. Fischer										-
//-					- PostMail()			geaendert						-
//-				22.09.2014 - B. Fischer										-
//-					- _SendeMail()			geaendert						-
//-				 8.10.2014 - B. Fischer										-
//-					- Neue AbsenderAdressen definiert						-
//-					- _SendeMail()			geaendert						-
//-				 9.10.2014 - B. Fischer										-
//-					- GetMailAbsenderByTyp()			zugefuegt			-
//-					- PostMail()						geaendert			-
//-					- _SendeMail()						geaendert			-
//-																			-
//- 			 7.01.2015 - B. Fischer										-
//-					- Umstellung auf MySql									-
//-																			-
//-				14.01.2015 - B. Fischer										-
//-					- PostMail()						geaendert			-
//-				29.07.2015 - B. Fischer										-
//-					- PostMail()						geaendert			-
//-					- _SendeMail()						geaendert			-
//-				19.08.2015 - B. Fischer										-
//-					- PostMail()						geaendert			-
//-				 7.09.2015 - B. Fischer										-
//-					- PostMail()						geaendert			-
//-				16.03.2018 - B. Fischer										-
//-					- _SendeMail()						geaendert			-
//-				18.10.2018 - B. Fischer										-
//-					- Neue eMail Serveradresse eingetragen					-
//-																			-
//-	CAVE	:	DERZEIT NUR FUER TEXTE 										-
//---------------------------------------------------------------------------

//---
//- In diesem Modul enthaltene Funktionen
//---
/*
_SendeMail();
PostMail();
GetMailAbsenderByTyp();
*/


define("EMAILABSENDER", 	'octopus@mrquality.de');			// eMail Absenderadresse
define("EMAILABS_CONTRACT",	'octopus-info-contract@mrquality.de');		// eMail Absenderadresse Contracts
define("EMAILABS_SYSTEM",	'octopus-info-system@mrquality.de');		// eMail Absenderadresse System
define("EMAILABS_LOGIN",	'octopus-info-login@mrquality.de');			// eMail Absenderadresse Login
define("EMAILABS_TRANSIT",	'octopus-info-transit@mrquality.de');		// eMail Absenderadresse Transit
//define("EMAILVERT_OPERATIONS",	'octopus-info-operations@mrquality.de');		// eMail Verteiler Operations - In Config Mail Operations
//define("EMAILVERT_BUCHHALTUNG",	'octopus-info-buchhaltung@mrquality.de');		// eMail Verteiler Buchhaltung - In Config Mail Bookkeeping

//define("sEMAILSERVER", 	'10.0.0.115');						// smtp_server bei L+S
//define("sEMAILPORT", 	25000);								// smtp_server Port bei L+S
//define("sEMAILSERVER", 	'10.1.0.26');						// smtp_server bei L+S
//define("sEMAILPORT", 	25);								// smtp_server Port bei L+S

require_once('lib/constant.php');  							// Datenbankverbindung aufbauen (Wenn login mit eMail auskommentieren)
require_once('lib/wuerth.php');								// Lib Funktionen
require_once('PHPMailer/class.phpmailer.php');

$bDebug 	= false;										// Debug Modus


//---------------------------------------------------------------------------
//- Name		:	_SendeMail												-
//- Descript	:	Versenden eines Textes per Mail							-
//- Args		:	(string) $sEmpfaenger		- Mailempfaenger			-
//-					(string) $sCcEmpaenger		- CC Empfaenger				-
//-					(string) $sBccEmpfaenger	- BCC Empfaenger			-
//-					(string) $sBetreff			- Betreff der Nachricht		-
//-					(string) $sText				- Message					-
//-					(string) $sTyp				- Mail Typ					-
//-					(array)	 $aMailAttachment	- Anhaenge					-
//- Ret-Values	:	'' bei Erfolg, sonst Fehlermeldung						-
//- created		:	08.01.2013 - A. Bruckardt								-
//-	change		:	25.04.2013 - B. Fischer									-
//-						- $sMailAttachment zugefuegt						-
//-					22.09.2014 - B. Fischer									-
//-						- $sMailAttachment (string) gegen 					-
//-							$aMailAttachment (array) ausgetauscht			-
//-					 8.10.2014 - B. Fischer									-
//-						- Typ Selektion fuer Auswahl Absender eingebunden	-
//-					 9.10.2014 - B. Fischer									-
//-						- GetMailAbsenderByTyp()	eingebunden				-
//-					29.07.2015 - B. Fischer									-
//-						- $sCcEmpaenger + $sBccEmpfaenger zugefuegt			-
//-					16.03.2018 - B. Fischer									-
//-						- $sCcEmpaenger + $sBccEmpfaenger nur wenn vorhanden-
//---------------------------------------------------------------------------

function _SendeMail($sEmpfaenger, $sCcEmpaenger, $sBccEmpfaenger, $sBetreff, $sText, $sTyp, $aMailAttachment = [])
{
	global $bDebug;
	global $bSendMail;

	if ($bSendMail == 0)											// Mail deaktiviert
		return;														// direkt zurueck

	$mail = new phpmailer();

	if ($sTyp == "")
		$sTyp = 'NULL';
	else
		$mail->From = GetMailAbsenderByTyp($sTyp);

	$mail->IsSMTP();                // per SMTP verschicken
	//$mail->Host     = sEMAILSERVER; // SMTP-Server
	//$mail->Port		= sEMAILPORT;	// Server Port
	//$mail->SMTPAuth = false;     	// SMTP OHNE Authentifizierung benutzen
	$mail->Mailer = "sendmail";
	$mail->FromName = "Don't reply to this mail";


//---
//- Empfaenger - ggf. mehrere Empfaenger durch ';' oder ',' (wahlweise, dann aber einheitlich) getrennt
//---
	if ($sEmpfaenger != "")										// Nur wenn Empfaenger vorhanden
	{
		$i = strchr((string) $sEmpfaenger, ';');

		if ($i !== false)
		{
			$aAddr = explode(';', $sEmpfaenger);
		}
		else
		{
			$i = strchr((string) $sEmpfaenger, ',');

			if ($i !== false)
				$aAddr = explode(',', $sEmpfaenger);
			else
				$aAddr = [$sEmpfaenger];
		}

		if (count($aAddr) > 0)											// Nur wenn Adr vorhanden
		{
			for ($i = 0; $i < count($aAddr); $i++)
			{
				$mail->AddAddress($aAddr[$i]);
			} // for
		}
	}


//---
//- CC - ggf. mehrere Empfaenger durch ';' oder ',' (wahlweise, dann aber einheitlich) getrennt
//---
	if ($sCcEmpaenger != "")										// Nur wenn CC vorhanden
	{
		$i = strchr((string) $sCcEmpaenger, ';');

		if ($i !== false)
		{
			$aCcAddr = explode(';', $sCcEmpaenger);
		}
		else
		{
			$i = strchr((string) $sCcEmpaenger, ',');

			if ($i !== false)
				$aCcAddr = explode(',', $sCcEmpaenger);
			else
				$aCcAddr = [$sCcEmpaenger];
		}

		if (count($aCcAddr) > 0)										// Nur wenn CC vorhanden
		{
			for ($i = 0; $i < count($aCcAddr); $i++)
			{
				$mail->AddCC($aCcAddr[$i]);
			} // for
		}
	}


//---
//- BCC - ggf. mehrere Empfaenger durch ';' oder ',' (wahlweise, dann aber einheitlich) getrennt
//---
	if ($sBccEmpfaenger != "")										// Nur wenn BCC vorhanden
	{
		$i = strchr((string) $sBccEmpfaenger, ';');

		if ($i !== false)
		{
			$aBccAddr = explode(';', $sBccEmpfaenger);
		}
		else
		{
			$i = strchr((string) $sBccEmpfaenger, ',');

			if ($i !== false)
				$aBccAddr = explode(',', $sBccEmpfaenger);
			else
				$aBccAddr = [$sBccEmpfaenger];
		}

		if (count($aBccAddr) > 0)										// Nur wenn BCC vorhanden
		{
			for ($i = 0; $i < count($aBccAddr); $i++)
			{
				$mail->AddBCC($aBccAddr[$i]);
			} // for
		}
	}

	$mail->Subject  =  $sBetreff;
	$mail->IsHTML(false);                               			// als HTML-E-Mail senden
	$mail->Body     =  str_replace("\n", "<br>\n", mb_convert_encoding($sText, 'ISO-8859-1'));
	$mail->AltBody  =  $sText;


	if ((is_countable($aMailAttachment) ? count($aMailAttachment) : 0) > 0)								// Attachment vorhanden?
	{
		foreach ($aMailAttachment AS $aMailAttach)
		{
			$mail->AddAttachment($aMailAttach);      				// attachment
		} // foreach
	}

	$sMsg = '';
	$bRet = false;

	if ($bDebug == true)
	{
		$sMsg = 'DEBUG Mode - no mail sent !';
		$bRet = true;
	}
	else
	{
		$bRet = $mail->Send();
	}

	if (!$bRet)
	    $sMsg = 'Error: ' . $mail->ErrorInfo;

	$mail->SmtpClose();
	return $sMsg;
} // _SendeMail()


//---------------------------------------------------------------------------
//- Name		:	PostMail												-
//- Descript	:	Versenden eines Textes per Mail,						-
//-					im Erfolgsfall wird die Mail in der DB protokolliert	-
//- Args		:	(string) $sEmpfaenger		- Mailempfaenger			-
//-					(string) $sCcEmpaenger		- CC Empfaenger				-
//-					(string) $sBccEmpfaenger	- BCC Empfaenger			-
//-					(string) $sBetreff			- Betreff der Nachricht		-
//-					(string) $sText				- Message					-
//-					(int) 	 $nContractId		- optional, contract id		-
//-					(string) $sTyp				- Dokumententyp				-
//-					(array)	 $aAddArgs			- Argumenten Array			-
//-					(bool)	 $bDbProtoc			- Datenbankprotokoll		-
//- Ret-Values	:	'' bei Erfolg, sonst Fehlermeldung						-
//- created		:	10.01.2013 - A. Bruckardt								-
//-	change		:	25.04.2013 - B. Fischer									-
//-						- $sPath + $sFileName zugefuegt						-
//-					22.05.2013 - B. Fischer									-
//-						- eMail Testmodus mit $bActivateTestEmail + 		-
//-								$sTestEmailAddress zugefuegt				-
//-					 9.10.2014 - B. Fischer									-
//-						- GetMailAbsenderByTyp()	eingebunden				-
//-					14.01.2015 - B. Fischer									-
//-						- URL wird in eMail Text eingetragen				-
//-					29.07.2015 - B. Fischer									-
//-						- $sCcEmpaenger + $sBccEmpfaenger zugefuegt			-
//-					19.08.2015 - B. Fischer									-
//-						- $sPath + $sFilename aus Argumentenlisten entfernt	-
//-							dafuer $aAddArgs (Argumentenarray) zugefuegt	-
//-					 7.09.2015 - B. Fischer									-
//-						- CorrectPathName() eingebunden						-
//-					14.09.2015 - B. Fischer									-
//-						- Bcc Empfaenger in Postlog speichern				-
//-					29.10.2015 - B. Fischer									-
//-						- $bDbProtoc zugefuegt (Datenbankprotokoll)			-
//---------------------------------------------------------------------------

function PostMail($sEmpfaenger, $sCcEmpaenger, $sBccEmpfaenger, $sBetreff, $sText, $nContractId = 0, $sTyp = "", $aAddArgs = [], $bDbProtoc = true)
{
	global $bDebug;													// Debug Modus
	global $bSendMail;												// Mail Versand
	global $bActivateTestEmail;										// Test Email Adresse aktivieren
	global $sTestEmailAddress;										// Test Email Adresse

	$aMailAttachment = [];
	$sErr = "";


	ProtocN("eMail: sEmpfaenger",	 $sEmpfaenger, 		false, __FUNCTION__, __LINE__, "mail.log");
	ProtocN("eMail: sCcEmpaenger",	 $sCcEmpaenger, 	false, __FUNCTION__, __LINE__, "mail.log");
	ProtocN("eMail: sBccEmpfaenger", $sBccEmpfaenger,	false, __FUNCTION__, __LINE__, "mail.log");

	if ($bActivateTestEmail == 1)									// Test Email aktiviert ?
	{
		ProtocN("eMail: Send to -> sEmpfaenger ". $sTestEmailAddress ." statt an ", $sEmpfaenger, false, __FUNCTION__, __LINE__, "mail.log");
		$sEmpfaenger = $sTestEmailAddress;							// Test eMail Adresse benutzen
		$sCcEmpaenger = "";
		$sBccEmpfaenger = "";
	}

	if ((is_countable($aAddArgs['Attachment']) ? count($aAddArgs['Attachment']) : 0) > 0)
	{
		foreach ($aAddArgs['Attachment'] AS $aAttachment)
		{
			$aMailAttachment[] = $aAttachment;
		} // foreach
	}

	if ($aAddArgs['FileName'] != "")
	{
		$aMailAttachment[] = CorrectPathName($aAddArgs['Path']).$aAddArgs['FileName'];
	}

	$sText .= "\n\n <a href=\"". MY_URL ."\">". MY_URL ."</a>";

	$sErr = _SendeMail($sEmpfaenger, $sCcEmpaenger, $sBccEmpfaenger, $sBetreff, $sText, $sTyp, $aMailAttachment);

	$sMailAbsender = GetMailAbsenderByTyp($sTyp);
	ProtocN("eMail: sMailAbsender", $sMailAbsender,	false, __FUNCTION__, __LINE__, "mail.log");

	if ((($sErr == '') ||
		 ($sErr == 0)) &&											// Fehlerfrei ?
		($bDbProtoc == true)) 										// Protokollieren ?
	{
		$nUID 	  = $_SESSION['UID'];								// User ID
		$sBetreff = sqlPrepareText($sBetreff);
		$sText 	  = sqlPrepareText($sText);
		$sText 	  = str_replace("\n", "<br>", (string) $sText);

		if ($nContractId == 0)
			$nContractId = 'NULL';

		if ($sTyp == "")
			$sTyp = 'NULL';

		$sSql = "INSERT INTO postlog
							(
								dispatched
								, fk_user
								, fk_contract
								, Sender
								, Receiver
								, Bcc
								, Subject
								, Text
								, Path
								, FileName
								, Typ
							)
							VALUES
							(
								CURRENT_TIMESTAMP
								, $nUID
								, $nContractId
								, '". $sMailAbsender ."'
								, '". $sEmpfaenger ."'
								, '". $sBccEmpfaenger ."'
								, '". $sBetreff ."'
								, '". $sText ."'
								, '". $aAddArgs['Path'] ."'
								, '". $aAddArgs['FileName'] ."'
								, '". $sTyp ."'
							)
			;";
		//ProtocN("email: sSql", $sSql, false, __FUNCTION__, __LINE__, "mail.log");

		if (!$bDebug)
		{
			$db 		= new db();
			$aDbResult	= $db->execute($sSql);
			unset($db);

			if ($aDbResult == false)
				ProtocN("eMail: error saving posted mail to ". $sEmpfaenger ." in data base", $sSql, false, __FUNCTION__, __LINE__, "Err.log");
		}
	}
	else
		ProtocN("email: sErr", $sErr, true, __FUNCTION__, __LINE__, "mail.log");

	return $sErr;
} // PostMail


//---------------------------------------------------------------------------
//- Name		:	GetMailAbsenderByTyp									-
//- Descript	:	Mail Absenderadresse anhand des Mailtyp festlegen		-
//- Args		:	(string) $sTyp			- Mailtyp						-
//- Ret-Values	:	(string) $sMailAbs		- Mail Absenderadresse			-
//- created		:	 9.10.2014 - B. Fischer									-
//-	change		:															-
//---------------------------------------------------------------------------

function GetMailAbsenderByTyp($sTyp)
{
	$sMailAbs = match ($sTyp) {
     "CDM", "CI" => EMAILABS_CONTRACT,
     "CA", "LOG" => EMAILABS_LOGIN,
     "SYS" => EMAILABS_SYSTEM,
     "TF" => EMAILABS_TRANSIT,
     default => EMAILABS_SYSTEM,
 }; // switch

	return $sMailAbs;
} // GetMailAbsenderByTyp()



?>
