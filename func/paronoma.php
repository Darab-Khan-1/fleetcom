<!DOCTYPE html>
<html>
<head>
  <title>Street View Availability</title>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDA4ueZpkjTQ24eeFq9o9Sc0XtOLu0Yb1M"></script>
  <script>
    function checkStreetView(lat, lng) {
      var streetViewService = new google.maps.StreetViewService();
      var latLng = new google.maps.LatLng(lat, lng);
      streetViewService.getPanorama({location: latLng, radius: 50}, function(data, status) {
        if (status === 'OK') {
          console.log(status);
        } else {
          console.log(data);
        }
      });
    }
  </script>
</head>
<body onload="checkStreetView(11, 11)">
</body>
</html>