// bestimmte dinge gehen im IE nicht!
var bMSIE = false;

if (navigator.userAgent.indexOf('MSIE') >= 0 && 
	navigator.userAgent.indexOf('Opera') <0 ) 
{
	bMSIE=true;
}


function OnEnter(sFn) 
{
	//alert(sFn + ' entered');
} // OnEnter()


function funOpenVessels(nMenuID, nClientId, sOriginalfile) 
{
	return window.open('lov_vessels.php?B='+nMenuID+'&lst='+sOriginalfile+'&client='+nClientId+'&m=close', 'lov_vessels', 'dependent=no, resizable=no, left=20, width=1200, height=440');
} // funOpenVessels()


function funUnload_Me() 
{
	document.cc.action = 'Menu.php';
	document.cc.submit();
} // funUnload_Me()


function GetValue(fn) 
{
	var o = document.getElementById(fn);
	if (o) 
		return o.value;

	return '';
} // GetValue


function NN(value)													// NN = not null
{
	return (value == null || value == 'null') ? '' : value;  
} // NN


function PushVesselData(ajax) 
{
	var content = ajax.response;									// Antwort von Ajax abholen
	var o = document.getElementById('reading');

	if (o) 
		o.innerHTML = '';

	var aJson = json_decode(content);

	for (var fn in aJson) 
	{
		o = document.getElementById(fn);
		if (!o) 
			continue;

		switch (fn) 
		{
			case 'flag':
				var sflag = aJson['flag'];
				var stitle = aJson['country'];

				if (sflag && sflag != '') 
				{
					o.src = 'images/flags/small/' + sflag;

					var sImg = '<img src="images/flags/medium/'+sflag+'" title="'+sflag+'" alt="'+sflag+'" border=0>';
					var s = "XBT(this, {text: '"+sImg+"', className: 'xbtooltip'})";
					o.onmouseover = new Function(s);
				} 
				else 
				{
					o.src = 'images/spacer.gif';
				}

				//alert(o.src);
				o.title = stitle;
				o.alt = stitle;
				break;

			case 'name':
			case 'IMO':
				o.value = '' + NN(aJson[fn]) + '';
				break;

			case 'fk_flag':
				o.value = '' + NN(aJson[fn]) + '';
				o.title = '' + NN(aJson['country']) + '';;
				o.disabled = true;
				o.style.visibility = 'hidden';
				o = document.getElementById('fk_flag_ro');

				if (o) 
				{
					if (bMSIE) 
					{
						var s = '<INPUT id="fk_flag_ro" readonly="readonly" class="background_inactive" type="text" value="'+ NN(aJson['country']) + '">';
						var nelem = document.createElement(s);
						o.parentNode.replaceChild(nelem, o);
					} 
					else 
					{					
						o.value = '' + NN(aJson['country']) + '';
						o.setAttribute('type','text');  // geht nicht im IE !!
					}
				}
				break;

			case 'fk_type':
				o.value = '' + NN(aJson[fn]) + '';
				o.title = '' + NN(aJson['type']) + '';
				o.disabled = true;
				o.style.visibility = 'hidden';
				o = document.getElementById('fk_type_ro');

				if (o) 
				{
					if (bMSIE) 
					{
						var s = '<INPUT id="fk_type_ro" readonly="readonly" class="background_inactive" type="text" value="'+ NN(aJson['type']) + '">';
						var nelem = document.createElement(s);
						o.parentNode.replaceChild(nelem, o);
					} 
					else 
					{
						o.value = '' + NN(aJson['type']) + '';
						o.setAttribute('type','text'); // geht nicht im IE !!
					}
				}
				break;

			default:
				o.value = '' + NN(aJson[fn]) + '';
				o.readOnly = true;
				o.className = o.className.replace('background_inactive', '');

				if (!o.className || o.className == '')
				{
					o.className = 'background_inactive';
				} 
				else 
				{
					o.className += ' background_inactive';
				}
				break;
		} // switch fn
	} // for

	o = document.getElementById('btnUnlock');

	if (o)															// Button verstecken
		o.disabled = false;
} // PushVesselData


function ajax_call_back(name, value)								//call back von einem autosuggest-Feld
{
	switch (name) 													// die ID des gewaehlten vessel muss in das hidden Feld 'fk_vessel' geschrieben werden
	{
		case 'IMO':
		case 'name':
			var dst = document.getElementById('fk_vessel');
			dst.value = value;
			break;

		default: 													// unknown
			break;
	} // switch name
	 
	switch (name)													// hier werden die jeweils korrespondierenden Stammdatenfelder gefuellt 
	{
		case 'IMO':
		case 'name':
			var ajax = new sack();
			var url = 'ajax-get-data.php?src=VesselDataById&id='+value;
			ajax.requestFile = url;
			var o = document.getElementById('reading');

			if (o)
				o.innerHTML = 'reading data ...';

			ajax.onCompletion = function() 
			{
				PushVesselData(ajax);
			};
			ajax.runAJAX();
			break;

		default: 													// unknown
			break;
	}  // switch name
} // ajax_call_back


function SaveMyVessels2(ajax, mode, key) 
{
	var content = ajax.response;									// Antwort von Ajax abholen

	if (content != '' && content != key) 
	{
		var o = document.getElementById('reading');
		if (o)
			o.innerHTML = '';

		alert('A ship with this IMO number already exists in your list!');
		return;
	}

	o = document.getElementById('btnUnlock');

	if (o && o.disabled)											// edit-all war geklickt
		mode = 'saveall';
 
	SubmitMyVessels(mode, key);										// alle Pruefungen sind ok - nun also submit
} // SaveMyVessels2


function CheckMandatory(fn, errmsg) 
{
	var val = GetValue(fn);
	if (!val || 
		val == '' || 
		val == 0) 
	{
		return errmsg;
	}

	return '';
} // CheckMandatory


function _CheckMandatory(fn, errmsg) 
{
	var o = document.getElementById(fn);

	if (o && !o.readOnly) 
	{
		var val = o.value;

		if (!val 
			|| val == '' 
			|| val == 0) 
		{
			o.style.backgroundColor ='#FF0000'; 					// error
			return errmsg;
		}
		o.style.backgroundColor ='#FFFFFF';							// ok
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
	}

	return true;
} // CheckMandatories


function UnlockAll(sFields) 
{
	var aJson = json_decode(sFields);

	for (var fi in aJson) 
	{
		var fn = aJson[fi];
		var o = document.getElementById(fn);		

		if (!o) 
			continue;

		switch (fn) 
		{
			case 'fk_flag':
			case 'fk_type':
				o.disabled = false;
				o.className = o.className.replace('background_inactive', '');
				o.style.visibility = '';
				var o = document.getElementById(fn + '_ro');		

				if (o) 
				{
					if (bMSIE) 
					{
						var s = '<INPUT id="'+ fn + '_ro" readonly="readonly" class="background_inactive" type="hidden" value="">';
						var nelem = document.createElement(s);
						o.parentNode.replaceChild(nelem, o);
					} 
					else 
					{
						o.value = '';
						o.setAttribute('type','hidden'); // geht nicht im IE !!
					}
				}
				break;

			default:
				o.readOnly = false;
				o.className = o.className.replace('background_inactive', '');
				break;
		}
	} // for
	o = document.getElementById('btnUnlock');

	if (o)															// Edit-All-Button disabeln
		o.disabled = true;

	return true;
} // UnlockAll


function PerformMyVessels(mode, key, nClientID) 
{
	switch (mode) 
	{
		case 'save':
			var msg = '';
			var s = '';
			s = CheckMandatory('name', 'Ship\'s name missing!');

			if (s != '') 
			{
				if (msg != '') 
					msg += '\n';

				msg += s;
			}

			s = CheckMandatory('IMO', 'IMO number missing!');

			if (s != '') 
			{
				if (msg != '') 
					msg += '\n';

				msg += s;
			}

			if (msg && msg != '') 
			{
				alert(msg);
				return;
			}

			var ajax = new sack();
			var imo = GetValue('IMO');
			var url = 'ajax-get-data.php?src=MyVesselIDByIMO&imo='+imo+'&clid='+nClientID;

			ajax.requestFile = url;
			ajax.onCompletion = function() 
			{
				SaveMyVessels2(ajax, mode, key); // hier wird ggf. ein submit ausgeloest!
			};

			var o = document.getElementById('reading');

			if (o)
				o.innerHTML = 'checking data ...';

			ajax.runAJAX();
			return; 

		default:
			SubmitMyVessels(mode, key);
			break;
	} // switch mode
} // PerformMyVessels


function CheckData(current_year, sFn, bDelField) 
{
	var bDelField = (bDelField == null) ? false : bDelField;		// es gibt in JS kein default, deshalb hier setzen, wenn nicht uebergeben
	var val = '';
	var o = null;

	if (!sFn || 
		sFn == '' || 
		sFn == 'IMO') 
	{
		o = document.getElementById('IMO');

		if (o && !o.readOnly) 
		{
			val = o.value;

			if (!val || val.length != 7) 
			{
				o = document.getElementById('IMO');

				if (o) 
					o.style.backgroundColor ='#FF0000';

				alert('Length of IMO number must be exact 7!');
				return false;
			}
		}

		if (sFn == 'IMO')
			return true;

	}

	if (!sFn || 
		sFn == '' || 
		sFn == 'name') 
	{
		o = document.getElementById('name');

		if (o && !o.readOnly) 
		{
			val = o.value;
			val = val.trim();

			if (!val || 
				val.length < 1) 
			{
				alert('Missing name of ship!');
				return false;
			}
		}

		if (sFn == 'name') 
			return true;
	}

	if (!sFn || 
		sFn == '' || 
		sFn == 'year_of_building')	
	{
		o = document.getElementById('year_of_building');

		if (o && !o.readOnly) 
		{
			val = o.value;

			if (val && val != '') 
			{
				if ((current_year - val) > 35) 						// Baujahr nicht aelter als 35 Jahre
				{
					if (!confirm('Please check building year, it\'s older than 35 years. Are you sure?'))
						return false;
				} 
				else if ((current_year - val) > 25) 				// Baujahr nicht aelter als 25 Jahre
				{
					if (!confirm('Building year of ship older than 25 years? Are you sure?'))
						return false;
				}
			}
		}

		if (sFn == 'year_of_building') 
			return true;
	}

	if (!sFn || 
		sFn == '' || 
		sFn == 'length') 
	{
		o = document.getElementById('length');

		if (o && !o.readOnly) 
		{
			val = o.value;

			if (val && val != '') 
			{
				if (val > 499)										// Laenge > 499
				{
					if (bDelField == false)
					{
						if (!confirm('Length of ship more than 499 meters? Are you sure?')) 
							return false;
					}
					else
					{
						alert('Length of ship more than 499 meters!');
						document.getElementById('length').value = '';
					}
				}			
				else if (val < 100)									// oder < 100
				{
					if (!confirm('Length of ship less than 100 meters? Are you sure?'))
						return false;
				}
			}
		}

		if (sFn == 'length')
			return true;
	}


	if (!sFn || 
		sFn == '' || 
		sFn == 'width') 
	{
		o = document.getElementById('width');

		if (o && !o.readOnly) 
		{
			val = o.value;
			val	= toNumber(val);

			if (val && val != '') 
			{
				if (val > 65) 										// Breite > 65 m   vorher 50 m
				{
					if (bDelField == false)
					{
						if (!confirm('Breadth of ship more than 65 meters? Are you sure?')) 
							return false;
					}
					else
					{
						alert('Breadth of ship more than 65 meters!');
						document.getElementById('width').value = '';
					}
				} 
				else if (val < 10)	 								// Breite < 10 m
				{
					if (!confirm('Breadth of ship less than 10 meters? Are you sure?'))
						return false;
				}
			}
		}

		if (sFn == 'width') 
			return true;
	}


	if (!sFn || 
		sFn == '' || 
		sFn == 'speed') 
	{
		o = document.getElementById('speed');

		if (o && !o.readOnly) 
		{
			val = o.value;

			var PosKomma = val.indexOf(',', 0);

			if (PosKomma < 0)
			{
				val = number_format(val, 2, '.', ',');
			}
			
			var PosPunkt = val.indexOf('.', 0);

			if (PosPunkt < 0)
			{
				val	= toNumber(val);
			}

			if (val && val != '') 
			{
				if (val > 39.9) 									// Speed > 39,9 knots
				{
					if (bDelField == false)
					{
						if (!confirm('Speed of ship more than 40 knots? Are you sure?'))
							return false;
					}
					else
					{
						alert('Speed of ship more than 39,9 knots!');
						document.getElementById('speed').value = '';
					}
				} 
				else if (val < 10)	 								// Speed < 10 knots
				{
					if (!confirm('Speed of ship less than 10 knots? Are you sure?'))
						return false;
				}
			}
		}

		if (sFn == 'speed')
			return true;
	}

	return true;
} // CheckData


function _FlagChanged(ajax, sFn, sSize) 
{
	var o = document.getElementById('reading');

	if (o)
		o.innerHTML = '';

	var content = ajax.response;									// Antwort von Ajax abholen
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
	var url = 'ajax-get-data.php?src=FlagById&id='+value;			// nach einem Vessel mit der angegebenen IMO suchen

	ajax.requestFile = url;
	ajax.onCompletion = function()
	{
		_FlagChanged(ajax, sFn, sSize);
	};

	o = document.getElementById('reading');

	if (o)
		o.innerHTML = 'reading data ...';

	ajax.runAJAX();
} // CheckFlag()


function CheckType(dummy)
{
	// do nothing
} // CheckType


/*
 * Wenn ein Vessel per IMO gefunden wurde, dann werden dessen Daten in die Formularfelder uebertragen
 * und seine ID in dem hidden Feld 'VesselID' vermerkt.
 * Ein anschliessendes Testen+Speichern muss also diese neue ID beruecksichtigen!
 */
function _IMOChanged2(ajax, sFn, sFields) 
{
	var content = ajax.response;									// Antwort von Ajax abholen
	var sMsg = '';

	if (content != '')												// es wurden Daten gefunden
		sMsg = 'Current ship data for IMO!';
 
	var o = document.getElementById('reading');

	if (o)
		o.innerHTML = sMsg;

	if (content == '')
		return true;

	if (!confirm('IMO already exists! Do you want to load the related ship data?')) 
		return false;

	PushVesselData(ajax);

	return true;
} // _IMOChanged2


function IMOChanged(sFn, sFields) 
{
	var imo = GetValue(sFn);
	var ajax = new sack();
	var url = 'ajax-get-data.php?src=VesselBaseDataByImo&imo='+imo;	// nach einem Vessel mit der angegebenen IMO suchen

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


function _NameChanged2(ajax, sFn, sFields) 
{
	var content = ajax.response;									// Antwort von Ajax abholen
	var sMsg = '';
	var o = document.getElementById('reading');

	if (o)
		o.innerHTML = sMsg;

	return true;
} // _NameChanged2


function NameChanged(sFn, sFields) 
{
	if (!CheckData(0, sFn))
		return false;

	return true;
} // IMOChanged

function MyVesselsA_isNumber(Dieses)
{
	sValue	= Dieses.value;
	sId		= Dieses.id;
	sValue = sValue.replace('.', '');
	sValue = sValue.replace(',', '.');

	if ((sValue != parseFloat(sValue)) ||
		(sValue == ''))
	{
		alert('Not a number ('+sValue+')');
		document.getElementById(sId).value = "";
	}
	else
		document.getElementById(sId).value = sValue;
} // MyVesselsA_isNumber()

