/*
 * Funktionen fuer das Modul 'My Brokers' (MyBrokersDetails).
 * Detaildaten aus den Tabellen lov_clients und client_clients.
 * Funktionen zum Pruefen der Daten vor dem Speichern und uebernahme von Detaildaten nach einem Autosuggest-Event.
 */

function NN(value) 
{
	return (value == null || value == 'null') ? '' : value;  
} // NN

function GetValue(fn) 
{
 	var o = document.getElementById(fn);
 	if (o) 
 	{
 		return o.value;
 	}
 	return '';
} // GetValue

function CheckMandatory(fn, errmsg) 
{
 	var o = document.getElementById(fn);
 	if (o && !o.readOnly) 
 	{
 		var val = o.value;
 		if (!val || val == '' || val == 0) 
 		{
 			o.style.backgroundColor ='#FF0000'; // error
 			return errmsg;
 		}
		o.style.backgroundColor ='#FFFFFF'; // ok
 	}
 	return '';
} // CheckMandatory

function PushClientData(ajax) 
{
	var content = ajax.response;
	var aJson = json_decode(content);
	for (var fn in aJson) 
	{
		// Sonderbehandlung TelNr und TelNr2
		switch (fn) 
		{
		case 'TelNr':
		case 'TelNr2':
			var s = NN(aJson[fn]);
			var aTel = s.split('/');
			o = document.getElementById(fn+'Co');
			if (o) 
			{
				o.value = aTel[0];
			}
			o = document.getElementById(fn+'Ci');
			if (o) 
			{
				o.value = aTel[1] ? aTel[1] : '';
			}
			o = document.getElementById(fn+'No');
			if (o) 
			{
				o.value = aTel[2] ? aTel[2] : '';
			}
			continue;
		} // switch fn
		
		o = document.getElementById(fn);
		if (!o) {
			continue;
		}
		switch (fn) 
		{
		case 'LfdNr':
			o.value = 'B' + NN(aJson[fn]) + '';
			break;
		case 'Contact':
		case 'Email':
			o.value = '' + NN(aJson[fn]) + '';
			break;
		default:
			o.value = '' + NN(aJson[fn]) + '';
			o.readOnly = true;
			//alert('['+o.className+']');
			// falls die Class schon gesetzt sein sollte, dies zun�chst l�schen
			o.className = o.className.replace('background_inactive', '');
			if (!o.className || o.className == '') 
			{
				//alert('['+o.className+']');
				o.className = 'background_inactive';
			} else {
				o.className += ' background_inactive';
			}
			break;
		} // switch fn
	} // for var fn
	
} // PushClientData

//call back von einem autosuggest-Feld
function ajax_call_back(name, value) {
	switch (name) 
	{
	case 'Name':
		var dst = document.getElementById('fk_client');
		dst.value = value;
		break;
	default: // unknown
		break;
	} // switch name

	switch (name) 
	{
	case 'Name':
		var ajax = new sack();
		var myid = GetValue('fk_myid');
		var url = 'ajax-get-data.php?src=ClientClientDataById&ownerid='+myid+'&clid='+value;
		//alert(url);
		ajax.requestFile = url;
		var o = document.getElementById('reading');
		if (o) 
		{
			o.innerHTML = 'reading data ...';
		}
		ajax.onCompletion = function() {
			PushClientData(ajax);
		};
		ajax.runAJAX();
		break;
	default: // unknown
		break;
	}  // switch name
} // ajax_call_back

function SaveBrokerDetails3(ajax, key) 
{
	var content = ajax.response;
	var o = document.getElementById('checking');
	if (o) 
	{
		o.innerHTML = '';
	}
	if (content != '' && content != key) 
	{
		alert('This broker is already in your broker\'s list!');
		return;
	}
 
	SubmitBrokerDetails('save', '\'' + GetValue('fk_client') + '\'');
} // SaveBrokerDetails3

function SaveBrokerDetails2(ajax, key) 
{
	var content = ajax.response;
 
	if (content != '' && content != key) 
	{
		var o = document.getElementById('checking');
		if (o) 
		{
			o.innerHTML = '';
		}
		// nur bei Neuanlage eines Clients n�tig !!
		var o = document.getElementById('fk_client');
		if (o && !(o.value > 0)) 
		{
			alert('Company name already exists!');
			return;
		}
	}
 
	SubmitBrokerDetails('save', '\'' + GetValue('fk_client') + '\'');
} // SaveBrokerDetails2

function SaveBrokerDetails(nClientID, roleid, key, sMandatory) 
{
	var aMandatory = json_decode(sMandatory);
	for (var fi in aMandatory) 
	{
		var fn = aMandatory[fi];
		var msg = CheckMandatory(fn, 'Missing mandatory data!');
		if (msg != '') 
		{
			alert(msg);
			return;
		}
	}

	var ajax = new sack();
	var o = document.getElementById('fk_client');

	if (o && !(o.value > 0)) 
	{
		var name = GetValue('Name');
		var url = 'ajax-get-data.php?src=ClientName&name='+name+'&role='+roleid;

		ajax.requestFile = url;
		ajax.onCompletion = function() {
			SaveBrokerDetails2(ajax, key); // hier wird ggf. ein submit ausgel�st!
		};
	} else {
		var clid = GetValue('fk_client');
		var url = 'ajax-get-data.php?src=ClientClient&owner='+nClientID+'&client='+clid;

		ajax.requestFile = url;
		ajax.onCompletion = function() {
			SaveBrokerDetails3(ajax, key); // hier wird ggf. ein submit ausgel�st!
		};
	}
	var o = document.getElementById('checking');
	if (o) 
	{
		o.innerHTML = 'checking data ...';
	}
	ajax.runAJAX();
} // SaveBrokerDetails
