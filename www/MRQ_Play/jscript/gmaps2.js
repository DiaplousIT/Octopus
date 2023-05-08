
var gMap;
// Was soll gezeichnet werden?
var figur = 2; // 0 = none, 1 = Polyline, 2 = Polygon
var gPolyline;
var gInfoWindow;
var gPolygon;
var markers0 = []; // Marker fuer Punkte
var markers1 = []; // Marker fuer Polyline
var markers2 = []; // Marker fuer Polygon
var nGZoom = 0;

function initialize(){
	var nLat = 0.0; //53.542;
	var nLng = 0.0; //8.575; // BHV
	var nZoom = 3;
	var bEditMode = false;
	
	var elem = document.getElementById('AreaLat');
	if (elem) nLat = elem.value;
	elem = document.getElementById('AreaLng');
	if (elem) nLng = elem.value;
	elem = document.getElementById('AreaZoom');
	if (elem) nZoom = elem.value;
	if (!(nZoom > 0)) nZoom = 4;
	var latlngA = null;

	if (nLat != 0.0 && nLng != 0.0) { 
		latlngA = new google.maps.LatLng(nLat, nLng);
	}

	nLat = 0.0; //53.542;
	nLng = 0.0; //8.575; // BHV
	elem = document.getElementById('Lat');
	if (elem) {
		nLat = elem.value;
		bEditMode = true;
	}	
	elem = document.getElementById('Lng');
	if (elem) nLng = elem.value;
	elem = document.getElementById('Zoom');
	if (elem) nZoom = elem.value;
	if (!(nZoom > 0)) nZoom = 4;
	//alert(nZoom);	
	var latlng = null;
	if (nLat != 0.0 && nLng != 0.0) { 
		latlng = new google.maps.LatLng(nLat, nLng);
	}
	if (!latlng) {
		latlng = latlngA;
	}
	if (!latlng) {
		return; // nothing to do
	}
	var myOptions = {
		zoom: 3,
		center: latlng,
		mapTypeId: google.maps.MapTypeId.TERRAIN,
		streetViewControl: false
	};
	gMap = new google.maps.Map(document.getElementById("map_canvas"), myOptions);

	if (bEditMode) { // Editieren einer Zeile
		var title = 'N.N.';
		elem = document.getElementById('Name');
		if (elem) title = elem.value;
		var marker = MakeMarker0(latlng, title);
		markers0.push(marker);
	} else { // nur Anzeige
		zReadPoints();
	}
	
//	MakePolyline();		
//	gPolyline.setMap(gMap);
		
//			google.maps.event.addListener(gMap, 'click', function(event){
//				placeMarker(event.latLng);
//			});
	 // Add a listener for the click event
	if (bEditMode) {
		google.maps.event.addListener(gMap, 'click', onMapClick);
	    google.maps.event.addListener(gMap, 'zoom_changed', function() {
	        var zoomLevel = gMap.getZoom();
	        //alert(zoomLevel);
	        onZoomChanged();
	      });
	    google.maps.event.addListener(gMap, 'center_changed', function() {
	        var latlng = gMap.getCenter();
	        onCenterChanged(latlng);
	      });
	}
//	var listener = google.maps.event.addListener(gMap, "idle", function() { 
//		  gMap.setZoom(nZoom); 
//		  google.maps.event.removeListener(listener); 
//	});	
	//gMap.setZoom(nZoom);

//	gInfoWindow = new google.maps.InfoWindow();
//		
	MakePolygon();
	gPolygon.setMap(gMap);

//	var longitudes = MakeLongitudes();
//	longitudes.setMap(gMap);
	
/*
		// Aequator
		var latitude = MakeLatitude(0);
		latitude.setMap(gMap);
		
		// N�rdlicher Wendekreis
		latitude = MakeLatitude(23.437778);
		latitude.setMap(gMap);

		// S�dl Wendekreis
		latitude = MakeLatitude(-23.437778);
		latitude.setMap(gMap);
*/
    
} // initialize

function onMapClick(event) {
	switch (figur) {
		case 0: // none
			//showLatLng(event);
			addLatLng0(event);
			pushLatLng(event);
			break;
		case 1: // Polyline
			addLatLng1(event);
			break;
		case 2: // Polygon
			addLatLng2(event);
			break;
	} // switch
} // onMapClick

function onZoomChanged() {
	var elem = document.getElementById('Zoom');
	if (elem) elem.value = gMap.getZoom();
} // onZoomChange

function onCenterChanged(latlng) {
	// es soll hiervon nur jeweils 1 geben
    for (var i = 0; i < markers0.length; i++) {
        markers0[i].setMap(null);
    } // for i     
    markers0 =  [];
  // in addition place a marker 		
//	var title = '?';
//	var elem = document.getElementById('Name');
//	if (elem) title = elem.value;
	var marker = MakeMarker0(latlng, '');
	markers0.push(marker);
	var elem = document.getElementById('Lat');
	if (elem) elem.value = latlng.lat();
	elem = document.getElementById('Lng');
	if (elem) elem.value = latlng.lng();
	elem = document.getElementById('Zoom');
	if (elem) elem.value = gMap.getZoom();
} // onZoomChange

function zReadPoints() {
	var elem = null;
	var nLat = 0.0;
	var nLng = 0.0;
	for (var i = 0; ; i++) {
		elem = document.getElementById('Lat'+i);
		if (!elem) return;
		nLat = elem.value;
		elem = document.getElementById('Lng'+i);
		if (!elem) return;
		nLng = elem.value;
		var latlng = new google.maps.LatLng(nLat, nLng); // BHV
		var marker = MakeMarker0(latlng, 'NN');
		markers0.push(marker);
	} // for i
}

function MakeLongitudes() {
	var longs = [];
	var pt;
	// nach Ost
	for (var l = 0; l <= 180; l += 20) {
		pt = new google.maps.LatLng(90, l); // Nordpol
		longs.push(pt);
		pt = new google.maps.LatLng(0, l); // Equator
		longs.push(pt);
		pt = new google.maps.LatLng(-90, l); // Suedpol
		longs.push(pt);
		pt = new google.maps.LatLng(0, l+10); // Aequator
		longs.push(pt);
	}
	// nach West
	for (var l = -10; l >= -180; l -= 20) {
		pt = new google.maps.LatLng(90, l); // Nordpol
		longs.push(pt);
		pt = new google.maps.LatLng(0, l); // Equator
		longs.push(pt);
		pt = new google.maps.LatLng(-90, l); // Suedpol
		longs.push(pt);
		pt = new google.maps.LatLng(0, l-10); // Aequator
		longs.push(pt);
	} 
	var polyOptions = {
		path: longs,
		strokeColor: '#888888',
		strokeOpacity: 1.0,
		strokeWeight: 1,
		geodesic: true
	}
	return google.maps.Polyline(polyOptions);
}

function MakeLatitude(lat) {
	var pt;
	var points = [
	    new google.maps.LatLng(lat, 0),
	    new google.maps.LatLng(lat, 90),
	    new google.maps.LatLng(lat, 180),
	    new google.maps.LatLng(lat, -90),
	    new google.maps.LatLng(lat, 0)
	  ];
	var polyOptions = {
		path: points,
		strokeColor: '#888888',
		strokeOpacity: 1.0,
		strokeWeight: 1,
		geodesic: true // !!!
	}
	return new google.maps.Polyline(polyOptions);
}

function MakePolyline() {
	var polyOptions = {
		strokeColor: '#0000FF',
		strokeOpacity: 1.0,
		strokeWeight: 4,
		geodesic: true
	}
	gPolyline = new google.maps.Polyline(polyOptions);
} // MakePolyline

function MakeMarker1(location, title) {

	var marker = new google.maps.Marker({
		position: location,
		title: title,
		map: gMap,
		draggable: true
	});

/*
		  // Add dragging event listeners.
		  google.maps.event.addListener(marker, 'dragstart', function() {
		    dragstart1(marker);
		  });
		  
		  google.maps.event.addListener(marker, 'drag', function() {
		  	dragging1(marker);
		  });
		  
		  google.maps.event.addListener(marker, 'dragend', function() {
		    dragend1(marker);
		  });
*/
	return marker;
}

function update1() {
	var path = gPolyline.getPath();
	gPolyline.setPath(path);
}

function dragstart1(marker) {
}

function dragging1(marker) {
}

function dragend1(marker) {
	gPolyline.setMap(null);
	MakePolyline();
	gPolyline.setMap(gMap);
  	var path = gPolyline.getPath();
	  // Because path is an MVCArray, we can simply append a new coordinate
	  // and it will automatically appear
    for (var i = 0; i < markers1.length; i++) {
      path.push(markers1[i].getPosition());
    }
  	//showPathLen(path, 'length1');
}

function MakePolygon() {
	// Construct the polygon
	// Note that we don't specify an array or arrays, but instead just
	// a simple array of LatLngs in the paths property
	gPolygon = new google.maps.Polygon({
		//paths: triangleCoords,
		strokeColor: "#FF0000",
		strokeOpacity: 0.8,
		strokeWeight: 1,
		fillColor: "#FF0000",
		fillOpacity: 0.25, 
		geodesic: true,
		dragging: true
	});
}

function MakeMarker2(location, title) {
	// Origins, anchor positions and coordinates of the marker
	// increase in the X direction to the right and in
	// the Y direction down.
	var image = new google.maps.MarkerImage('images/beachflag.png',
		  // This marker is 20 pixels wide by 32 pixels tall.
		  new google.maps.Size(20, 32),
		  // The origin for this image is 0,0.
		  new google.maps.Point(0,0),
		  // The anchor for this image is the base of the flagpole at 0,32.
		  new google.maps.Point(0, 32));

	var marker = new google.maps.Marker({
		position: location,
		title: title,
		map: gMap,
		draggable: true,
		icon: image //"images/beachflag.png"
	});

	  // Add dragging event listeners.
	  google.maps.event.addListener(marker, 'dragstart', function() {
	    dragstart2(marker);
	  });
	  
	  google.maps.event.addListener(marker, 'drag', function() {
	  	dragging2(marker);
	  });
	  
	  google.maps.event.addListener(marker, 'dragend', function() {
	    dragend2(marker);
	  });

	return marker;
} // MakeMarker2

function dragstart2(marker) {
}

function dragging2(marker) {
}

function dragend2(marker) {
	gPolygon.setMap(null);
	MakePolygon();
	gPolygon.setMap(gMap);
	var path = gPolygon.getPath();
    for (var i = 0; i < markers2.length; i++) {
      path.push(markers2[i].getPosition());
    }
  	//showPathLen(path, 'length2');
  	//showPathArea(path, 'area2');
}

/**
 * Handles click events on a map, and adds a new point to the Polygon.
 * @param {MouseEvent} mouseEvent
 */
function addLatLng2(event) {

  var path = gPolygon.getPath();

  // Because path is an MVCArray, we can simply append a new coordinate
  // and it will automatically appear
  path.push(event.latLng);
//  showPathLen(path, 'length2');
//  showPathArea(path, 'area2');

  // in addition place a marker 		
  var title = '#' + path.getLength();
  var marker = MakeMarker2(event.latLng, title);
  markers2.push(marker);
} // addLatLng2
			
/**
 * Handles click events on a map, and adds a new point to the Polyline.
 * @param {MouseEvent} mouseEvent
 */
function addLatLng1(event) {

  var path = gPolyline.getPath();

  // Because path is an MVCArray, we can simply append a new coordinate
  // and it will automatically appear
  path.push(event.latLng);
  //showPathLen(path, 'length1');
  // Add a new marker at the new plotted point on the polyline.
  var marker = MakeMarker1(event.latLng, '#' + path.getLength());
  markers1.push(marker);
  google.maps.event.addListener(marker, 'position_changed', update1);

} // addLatLng1
			
function MakeMarker0(location, title) {
	return MakeCircle(location, title);
	// Origins, anchor positions and coordinates of the marker
	// increase in the X direction to the right and in
	// the Y direction down.
	var image = new google.maps.MarkerImage('images/beachflag.png',
		  // This marker is 20 pixels wide by 32 pixels tall.
		  new google.maps.Size(20, 32),
		  // The origin for this image is 0,0.
		  new google.maps.Point(0,0),
		  // The anchor for this image is the base of the flagpole at 0,32.
		  new google.maps.Point(0, 32));

	var marker = new google.maps.Marker({
		position: location,
		title: title,
		map: gMap,
		draggable: false,
		icon: image //"images/beachflag.png"
	});

	return marker;
} // MakeMarker0

function MakeCircle(location, title) {
	// Origins, anchor positions and coordinates of the marker
	// increase in the X direction to the right and in
	// the Y direction down.
    var oOptions = {
            strokeColor: '#0000FF',
            strokeOpacity: 0.8,
            strokeWeight: 1,
            fillColor: '#0000FF',
            fillOpacity: 0.10,
            map: gMap,
            center: location,
            radius: 500000
          };
    var oCircle = new google.maps.Circle(oOptions);

	return oCircle;
} // MakeCircle


/**
 * Handles click events on a map, and adds a new point to the Polygon.
 * @param {MouseEvent} mouseEvent
 */
function addLatLng0(event) {
	// es oll hiervon nur jeweils 1 geben
    for (var i = 0; i < markers0.length; i++) {
        markers0[i].setMap(null);
    } // for i     
    markers0 =  [];
  // in addition place a marker 		
	var title = '?';
	var elem = document.getElementById('Name');
	if (elem) title = elem.value;
	var marker = MakeMarker0(event.latLng, title);
	markers0.push(marker);
} // addLatLng2
			
function showLatLng(event) {

  var contentString = "<b>Location</b><br />";
  contentString += "Clicked on: <br />" + event.latLng.lat() + ", " + event.latLng.lng() + "<br />";

  // Replace our Info Window's content and position
  gInfoWindow.setContent(contentString);
  gInfoWindow.setPosition(event.latLng);

  gInfoWindow.open(gMap);
} // showLatLng

function pushLatLng(event) {
//	document.getElementById('Lat').value = event.latLng.lat();
//	document.getElementById('Lng').value = event.latLng.lng();
	var elem = document.getElementById('Lat');
	if (elem) elem.value = event.latLng.lat();
	elem = document.getElementById('Lng');
	if (elem) elem.value = event.latLng.lng();
	elem = document.getElementById('Zoom');
	if (elem) elem.value = gMap.getZoom();
} // showLatLng

function placeMarker_xxx(location){
	var marker = new google.maps.Marker({
		position: location,
		map: gMap,
		draggable: true
	});
	
	gMap.setCenter(location);
}
			
  // Sets the map on all markers in the array.
  function setAllMap(map) {
    for (var i = 0; i < markers2.length; i++) {
      markers2[i].setMap(map);
    }
  }
  // Removes the overlays from the map, but keeps them in the array.
  function clearOverlays() {
    setAllMap(null);
	gPolygon.setMap(null);
  }

  // Shows any overlays currently in the array.
  function showOverlays() {
    setAllMap(gMap);
	gPolygon.setMap(gMap);
  }

  // Deletes all markers in the array by removing references to them.
  function deleteOverlays() {
    clearOverlays();
	markers2 = [];
	MakePolygon();
 }

	function figurChanged() {
		var ele = document.getElementsByName('figur');
		for (var i = 0; i < ele.length; i++) {
		    if (ele[i].checked) {
				figur = i;
				return;
		    }
		}
	}
	
  function showPathLen(path, sname) {
	var len = google.maps.geometry.spherical.computeLength(path);
	len /= 1000; // in km
	document.getElementById(sname).innerHTML = len.toFixed(1) + ' km';
  }
  
  function showPathArea(path, sname) {
	var len = google.maps.geometry.spherical.computeArea(path);
	len /= 1000000; // in qkm
	document.getElementById(sname).innerHTML = len.toFixed(1) + ' km�';
  }
  
  google.maps.event.addDomListener(window, 'load', initialize);
  
