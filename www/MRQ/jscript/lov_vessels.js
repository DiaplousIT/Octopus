function funOpenShiptypes(nMenuID, sOriginalfile) 
{
	return window.open('lov_ship_types.php?B='+nMenuID+'&lst='+sOriginalfile+'&mode=insert&m=close', 'lov_ship_types', 'dependent=no, resizable=no, left=20, width=1200, height=440');
} // funOpenShiptypes()


function GetValue(fn) 
{
 	var o = document.getElementById(fn);
 	if (o)
 		return o.value;

 	return '';
} // GetValue


function CheckType(value)
{
	//alert('value=('+value+')');
} // CheckType()


function _FlagChanged(ajax, sFn, sSize) 
{
	var o = document.getElementById('reading');
	if (o)
		o.innerHTML = '';

	// Antwort von Ajax abholen
	var content = ajax.response;
	var o = document.getElementById(sFn);

	if (o)
	{
		var stitle = js_html_entity_decode(content, 0);
		var src = 'images/flags/'+sSize+'/' + stitle;
		o.src = src;
		o.title = stitle;
		o.alt = stitle;

		var sImg = '<img src="images/flags/medium/'+stitle+'" title="'+stitle+'" alt="'+stitle+'" border=0>';
		var s = "XBT(this, {text: '"+sImg+"', className: 'xbtooltip'})";
		o.onmouseover = new Function(s);
	}	
} // _FlagChanged


function CheckFlag(value, sFn, sSize)
{
	var o = document.getElementById(sFn);
	if (o)
		o.src = 'images/spacer.gif';

	var ajax = new sack();
	var url = 'ajax-get-data.php?src=FlagById&id='+value;

	ajax.requestFile = url;
	ajax.onCompletion = function()
	{
		_FlagChanged(ajax, sFn, sSize);
	};

	o = document.getElementById('reading');

	if (o)
		o.innerHTML = 'reading data ...';

	ajax.runAJAX();
} // CheckType()


function funUnload_Me(wert) 
{
	document.cc.action='Menu.php';
	document.cc.submit();
} // funUnload_Me()


function CheckData(current_year, sFn) 
{
	var val = '';
	var o = null;

	if (!sFn || sFn == '' || sFn == 'IMO') 
	{
		val = GetValue('IMO');

		if (val.length != 7) 
		{
			o = document.getElementById('IMO');
			if (o) o.style.backgroundColor ='#FF0000';
			alert('Length of IMO number must be exact 7!');
			return false;
		}

		if (sFn == 'IMO')
			return true;
	}

	if (!sFn || sFn == '' || sFn == 'name') 
	{
		val = GetValue('name');
		val = val.trim();

		if (!val || val.length < 1)
		{
			alert('Missing name of ship!');
			return false;
		}
	}

	if (!sFn || sFn == '' || sFn == 'year_of_building') 
	{
		val = GetValue('year_of_building');
		if (val != '' && (current_year - val) > 35) 				// Baujahr nicht aelter als 30 Jahre
		{
			if (!confirm('Please check building year, it\'s older than 35 years. Are you sure?')) 
				return false;
		}
		else if (val != '' && (current_year - val) > 25) 			// Baujahr nicht aelter als 25 Jahre
		{
			if (!confirm('Building year of ship older than 25 years? Are you sure?'))
				return false;
		}
	}

	if (!sFn || sFn == '' || sFn == 'length') 
	{
		val = GetValue('length');
		if ((val != '') && (val > 400))								// Laenge > 400
		{
			if (!confirm('Length of ship more than 400 meters? Are you sure?'))
				return false;
		}
		
		if ((val != '') && (val < 100))								// oder < 100
		{
			if (!confirm('Length of ship less than 100 meters? Are you sure?'))
				return false;
		}
	}
	
	if (!sFn || sFn == '' || sFn == 'width') 
	{
		val = GetValue('width');
		if (val != '' && val > 50) 									// Breite > 50 m
		{
			if (!confirm('Breadth of ship more than 50 meters? Are you sure?'))
				return false;
		}
		if (val != '' && val < 10)	 								// Breite < 10 m
		{
			if (!confirm('Breadth of ship less than 10 meters? Are you sure?'))
				return false;
		}
	}

	if (!sFn || sFn == '' || sFn == 'speed') 
	{
		val = GetValue('speed');
		if (val != '' && val > 30) 									// Speed > 30 knots
		{
			if (!confirm('Speed of ship more than 30 knots? Are you sure?'))
				return false;
		}
		if (val != '' && val < 10)	 								// Speed < 10 knots
		{
			if (!confirm('Speed of ship less than 10 knots? Are you sure?'))
				return false;
		}
	}

	return true;
} // CheckData


function _SaveVessels2(ajax, mode, key) 
{
	var content = ajax.response;

	if (content != '' && content != key) 
	{
		var o = document.getElementById('reading');
		if (o)
			o.innerHTML = '';

		alert('IMO number already exists!');
		return;
	}

	SubmitVessels(mode, key);
} // _SaveVessels2


function PerformVessels(mode, key) 
{
	if (mode == 'save') 
	{
		var ajax = new sack();
		var imo = GetValue('IMO');

		key = GetValue('VesselID');
		var url = 'ajax-get-data.php?src=VesselIDByIMO&imo='+imo;

		ajax.requestFile = url;
		ajax.onCompletion = function()
		{
			_SaveVessels2(ajax, mode, key);
		};

		var o = document.getElementById('reading');

		if (o)
			o.innerHTML = 'checking data ...';

		ajax.runAJAX();
		return;
	}
	SubmitVessels(mode, key);
} // PerformVessels


function _CheckMandatory(fn, errmsg) 
{
 	var o = document.getElementById(fn);
 	if (o) 
 	{
 		var val = o.value;
 		if (!val || val == '' || val == 0) 
 		{
 			o.style.backgroundColor ='#FF0000'; 					// error
 			return errmsg;
 		}
		o.style.backgroundColor ='#FFFFFF'; 						// ok
 	}
 	return '';
} // _CheckMandatory


function CheckMandatories(sMandatory) 
{
	var aMandatory = json_decode(sMandatory);

	for (var fi in aMandatory) 
	{
		var fn = aMandatory[fi];
		var msg = _CheckMandatory(fn, 'Missing mandatory data!');
		if (msg != '') 
		{
			alert(msg);
			return false;
		}
	} // for

	return true;
} // CheckMandatories


/*
 * Wenn ein Vessel per IMO gefunden wurde, dann werden dessen Daten in die Formularfelder uebertragen
 * und seine ID in dem hidden Feld 'VesselID' vermerkt.
 * Ein anschliessendes Testen+Speichern muss also diese neue ID beuecksichtigen!
 */
function _IMOChanged2(ajax, sFn, sFields) 
{
	var content = ajax.response;
	var sMsg = '';

	if (content != '')												// es wurden Daten gefunden
		sMsg = 'Current ship data for IMO!';
 
	var o = document.getElementById('reading');
	if (o)
		o.innerHTML = sMsg;

	if (content == '')
		return true;

	if (!confirm('IMO already exists! Do you want to edit the related ship data?'))
		return false;

	var aFields = json_decode(sFields);
	var aValues = json_decode(content);

	for (var fi in aFields) 
	{
		var fn = aFields[fi];
		o = document.getElementById(fn);
		if (o)
			o.value = aValues[fn];
	} // for fi

	o = document.getElementById('VesselID');
	if (o)
		o.value = aValues['ID'];
} // _IMOChanged2


function IMOChanged(sFn, sFields)
{
	if (!CheckData(0, sFn))
		return false;

	var imo = GetValue(sFn);
	var ajax = new sack();
	var url = 'ajax-get-data.php?src=VesselBaseDataByImo&imo='+imo;

	ajax.requestFile = url;
	ajax.onCompletion = function() 
	{
		_IMOChanged2(ajax, sFn, sFields);
	};

	var o = document.getElementById('reading');

	if (o)
		o.innerHTML = 'reading data ...';

	ajax.runAJAX();
	return true;
} // IMOChanged

