function CheckGroup(value)
{
	if ((value == 'admin') ||
		(value == 'edit_intern'))
		document.data.elements['Export'].checked = true;
	else
		document.data.elements['Export'].checked = false;
} // CheckGroup()

function _showRole(ajax) 
{
	var content = ajax.response;
	var o = document.getElementById('role');
	if (o)
	 	o.innerHTML = content;
} // _showRole()


function AdjustRole(obj) 
{
	var idx	  = obj.selectedIndex;
	var value = obj.options[idx].value;
	var o 	  = document.getElementById('role');

	if (!o) 
	 	return;

	if (value == 0) 
	{
		o.innerHTML = '';
	 	return;
	}

	o.innerHTML = '...';
	var ajax = new sack();
	var url  = 'ajax-get-data.php?src=clientrole&id='+value;

	ajax.requestFile  = url;
	ajax.onCompletion = function() 
	{
		_showRole(ajax);
	};
	ajax.runAJAX();
} // AdjustRole()


function perform(mode, key, sViewPw, sActiv, nCompanyId)
{
	if (mode == 'delete') // this mode is not implemented
	{
		if (!confirm('Do you really want to delete this user?') == true)
			return;
	}

	if (mode == 'cancel')
	{
		var s = 'Cancelling means the data you have entered since the last saving will be lost!\n' +
		        'Do you really want to cancel?';
		if (confirm(s) == false)
		return;
	}

	if (mode == 'UserMsg') 
	{
		UserMsg(key);
		return;
	}

	if (mode == 'MenuAuthManagement') 
	{
		MenuAuthManagement(key);
		return;
	}

	if (mode == 'edit')
	{
		SubmitEdit(mode, key, sViewPw, sActiv, nCompanyId);
		return;
	}

	SubmitMe(mode, key, sViewPw, sActiv, nCompanyId);
} // perform()
