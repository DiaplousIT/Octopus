function GetValue(fn) 
{
 	var o = document.getElementById(fn);
 	if (o) 
 	{
 		return o.value;
 	}
 	return '';
} // GetValue

function SaveShipTypes(ajax, mode, key) 
{
	var content = ajax.response;
 
	if (content != '' && content != key) 
	{
		var o = document.getElementById('checking');
		if (o) 
		{
			o.innerHTML = '';
		}
		alert('Ship type already exists!');
		return;
	}
 
	SubmitShipTypes(mode, key);
} // SaveShipTypes

function PerformShipTypes(mode, key) 
{
	if (mode == 'save') 
	{
		var ajax = new sack();
		var type = GetValue('ShipType');
		var url = 'ajax-get-data.php?src=ShipTypeIDByName&type='+type;

		ajax.requestFile = url;
		ajax.onCompletion = function() {
			SaveShipTypes(ajax, mode, key); 
		};
		var o = document.getElementById('checking');
		if (o) 
		{
			o.innerHTML = 'checking data ...';
		}
		ajax.runAJAX();
		return; 
	}
	SubmitShipTypes(mode, key);
} // PerformShipTypes
