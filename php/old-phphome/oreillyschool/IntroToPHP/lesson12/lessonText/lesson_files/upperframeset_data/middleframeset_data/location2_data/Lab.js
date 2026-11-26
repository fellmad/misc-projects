function createCookie(name,value,days) {
	if (days) {
		var date = new Date();
		date.setTime(date.getTime()+(days*24*60*60*1000));
		var expires = "; expires="+date.toGMTString();
	}
	else var expires = "";
	document.cookie = name+"="+value+expires+"; path=/";
}

function readCookie(name) {
	var nameEQ = name + "=";
	var ca = document.cookie.split(';');
	for(var i=0;i < ca.length;i++) {
		var c = ca[i];
		while (c.charAt(0)==' ') c = c.substring(1,c.length);
		if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
	}
	return null;
}



function changeSize(size)
{
	var body=document.getElementById("body");
	if (body.currentStyle)
		var y = body.currentStyle["fontSize"];
	else if (window.getComputedStyle)
		var y = document.defaultView.getComputedStyle(body,null).getPropertyValue("fontSize");
	if (null == y || "" == y)
	{
		if (body.currentStyle)
		var y = body.currentStyle["font-size"];
			else if (window.getComputedStyle)
		var y = document.defaultView.getComputedStyle(body,null).getPropertyValue("font-size");
	}

	var s = parseInt( y.replace("px","") );
	if ("smaller" == size && s > 8)
		s--;
	else if ("larger" == size)
		s++;
	else if ("set" == size)
	{
		s = parseInt(readCookie("textSize"));
		if (null == s || isNaN(s) || "NaN" == s || s < 8)
			s = 12;
	}
	body.style.fontSize = s+"px";
	createCookie("textSize",s,360);
}

function bodyLoaded()
{
	changeSize("set");
}

 if (top && top.frames && top.frames.length > 0)
 {
	 try
	 {
		 if(!((top.frames[0].frames[0].location == 'http://' + window.location.hostname + '/certificate/backmenu/backmenu.php3')||
			 (top.frames[0].frames[0].location == 'http://' + window.location.hostname + '/certificate/backmenu/backmenu.php3')))
		 {
			 top.frames[0].frames[0].location = 'http://' + window.location.hostname +'/certificate/backmenu/backmenu.php3';
		 }
	 }
	 catch(e)
	 {
	 }
}

try
{
	top.frames[1].frames[0].checksize();
	flagit = top.frames[1].frames[0].flagit;
}
catch(e)
{
	
}

function appendScript(name)
{
	eval(flagit + ".document.info.words.value=" + flagit + ".document.info.words.value + document.scriptsform.elements[name].value;");
}

function insertScript(name)
{
	eval(flagit + ".document.info.words.value=document.scriptsform.elements[name].value;");
}

function getQueryVariable(variable)
{
	var query = window.location.search.substring(1);
	var vars = query.split("&");
	for (var i=0;i<vars.length;i++)
	{
		var pair = vars[i].split("=");
		if (pair[0] == variable) 
		{
			return pair[1];
		}
	}
	return null;
} 

function s(link)
{
	if ("" == window.location.hostname)
	{
		window.location="index.html";
		return false;
	} 
	else if (-1 == window.location.href.toLowerCase().indexOf("coderunner"))
	{
		window.location = "https://oreillyschool.com/student/" + link;
	}
}