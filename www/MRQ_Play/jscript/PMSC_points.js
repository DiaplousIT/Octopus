function GetValue(fn) 
{
 	var o = document.getElementById(fn);

 	if (o)
 		return o.value;

 	return '';
} // GetValue


function CheckGMT(label, fn) 
{
 	var o = document.getElementById(fn);
 	var msg = label + ': Missing GMT offset';

 	if (o) 
 	{
 		var s = o.value;

 		if (s.length < 1) 
 			return msg;

 		var vz = s.substr(0,1);
 		if (vz == '-') 
 		{
 			s = s.substr(1);

 			if (s.length < 1) 
 	 			return msg;
 		}

 		var parts = s.split(',');

 		if (parts.length < 1) 
 			return msg;

 		msg = label + ': GMT offset must be between 0,0 and (+)12,0 or -12,0';

 		if (parts.length > 2 || !is_numeric(parts[0])) 
 			return msg;

 		if (parts[0] > 12)
 			return msg;

 		if (parts.length == 2)
 		{
 	 		if (parts[0] == 12 && parts[1] == 5) 
 	 			return msg;

 			if (parts[1] != 0 && parts[1] != 5)
 				return label + ': The fractional part of GMT offset must be 0 or 5';
 		}
 	}

 	return '';
} // CheckGMT


function GMTChanged(label, fn) 
{
	// GMT2 nur wenn dropoff point angegeben
	if (fn == 'GMT2' && GetValue('dropoff') != '')
		return true;

	var msg = CheckGMT(label, fn);

	if (msg != '') 
	{
	 	var o = document.getElementById(fn);

	 	if (o)
	 		o.style.backgroundColor = '#FF0000';

		alert(msg);

		if (o)
	 		o.focus();

		return false;
	}

	return true;
} // GMTChanged


function CheckMandatory(fn, errmsg) 
{
 	var o = document.getElementById(fn);

 	if (o)
 	{
 		var val = o.value;

 		if (!val || val == '' || val == 0)
 			return errmsg;

 	}

 	return '';
} // CheckMandatory


function SaveBoarding2(ajax, mode, k1, k2, menu) 
{
	var content = ajax.response;

	if (content != '' && content != k2) 
	{
		var o = document.getElementById('checking');

		if (o)
			o.innerHTML = '';

		alert('Drop off point already exists for this boarding point!');

		return;
	}

	SubmitBoarding(mode, k1, k2, menu);
} // SaveBoarding2


function SaveBoarding1(ajax, mode, k1, k2, menu) 
{
	var content = ajax.response;

	if (content != '' && content != k1) 
	{
		var o = document.getElementById('checking');

		if (o)
			o.innerHTML = '';

		alert('Boarding point already exists!');

		return;
	}

	var ajax = new sack();
	var drop = GetValue('dropoff');
	var url = 'ajax-get-data.php?src=dropoffs&bid='+k1+'&drop='+drop;

	ajax.requestFile = url;
	ajax.onCompletion = function() {
		SaveBoarding2(ajax, mode, k1, k2, menu); // hier wird ggf. ein submit ausgeloest!
	};

	var o = document.getElementById('checking');

	if (o)
		o.innerHTML = 'checking data ...';

	ajax.runAJAX();
} // SaveBoarding1


function perform(mode, k1, k2, menu, nDelete)
{
	var nDelete = (nDelete == null) ? 0 : nDelete;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben

	if (mode == 'delete') 
	{
		if (nDelete == 0)
		{
			if (!confirm('Do you really want to activate this data?') == true)
				return;
		}
		else
		{
			if (!confirm('Do you really want to deactivate this data?') == true)
				return;
		}
	}

	var msg = '';
	if (mode == 'save') 
	{
		var s = '';
		s = CheckMandatory('fk_region', 'You must specify a region!');

		if (s != '') 
		{
 			if (msg != '') msg += '\n';
 			msg += s;
		}

		s = CheckMandatory('fk_pmsc', 'You must specify a PMSC!');

		if (s != '') 
		{
 			if (msg != '') msg += '\n';
 			msg += s;
		}

		s = CheckMandatory('port', 'You must specify a boarding point!');

		if (s != '') 
		{
 			if (msg != '') msg += '\n';
 			msg += s;
		}

		if (GetValue('port') != '') 
		{
			s = CheckGMT('Boarding point', 'GMT1');

			if (s != '')
			{
	 			if (msg != '') msg += '\n';
	 			msg += s;
			}
		}

		s = CheckMandatory('dropoff', 'You must specify a drop off point!');

		if (s != '') 
		{
 			if (msg != '') 
 				msg += '\n';
 			msg += s;
		}

		if (GetValue('dropoff') != '') 
		{
			s = CheckGMT('Drop off point', 'GMT2');

			if (s != '') 
			{
	 			if (msg != '') msg += '\n';
	 			msg += s;
			}
		}

		if (msg == '') 
		{ 
			var ajax = new sack();
			var region = GetValue('fk_region');

			if (region == '')
				region = GetDefaultRegionId();

			var pmsc = GetValue('fk_pmsc');

			if (pmsc == '')
				pmsc = GetDefaultPmscId();

			var port = GetValue('port');
			var url = 'ajax-get-data.php?src=boardings&rid='+region+'&pmsc='+pmsc+'&port='+port;
			//alert(url);
			ajax.requestFile = url;
			ajax.onCompletion = function() {
				SaveBoarding1(ajax, mode, k1, k2, menu); // hier wird ggf. ein submit ausgeloest!
			};

			var o = document.getElementById('checking');

			if (o) 
 				o.innerHTML = 'checking data ...';

			ajax.runAJAX();
			return;
		}
	}

	if (msg && msg != '')
		alert(msg);
	else
		SubmitBoarding(mode, k1, k2, menu, nDelete);

} // perform()

function Go2Remark(nMenuID, nId)
{
	window.open('PmscRemarks.php?B='+nMenuID+'&C='+nId+'', '_blank', 'dependent=no, resizable=yes, scrollbar=yes, left=80, width=710, height=250');
} // Go2Remark()

