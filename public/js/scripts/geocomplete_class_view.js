   $(function(){

    if (latitude_view==0) {
        latitude_view=25.3694451;
    }
     if (longitude_view==0) {
        longitude_view=45.1910066;
    }

        var options = {
            country: ["YEM","SA","EGP"],
      types: ['geocode','establishment'],
      map: ".map_canvas",
         details: "form",
            detailsAttribute: "data-geo",

       location: [latitude_view,longitude_view],
      mapOptions: {
        zoom: 10,
        streetViewControl: false,
        fullscreenControl: false,
        mapTypeControl: false
      },
      markerOptions: {
        draggable: true
      }
    };


        $("#address").geocomplete({
            country: ["YEM","SA","EGP"],
          map: ".map_canvas",
           details: "form",
            detailsAttribute: "data-geo",

          markerOptions: {
            draggable: true
          },
           types: ["geocode", "establishment"],
  location: [latitude_view,longitude_view],
      mapOptions: {
        zoom: 10,
        streetViewControl: false,
        fullscreenControl: false,
        mapTypeControl: false
      }


        });
  // What to do when the user inputs address and uses the geocomplete form
    $("#address").geocomplete(options).bind("geocode:result", function(event, result){
      var map = $("#address").geocomplete("map");
      var pcd = "";
      for(var i=0; i < result.address_components.length; i++){
        var component = result.address_components[i];
        if(component.types[0] == "postal_code") {
          pcd = component.long_name;
        }
      }

      // Input the values to the limesurvey's answer field
      $("input[name=latitude]").val(result.geometry.location.lat).trigger('keyup');
      $("input[name=longitude]").val(result.geometry.location.lng).trigger('keyup');
      $("input[name=formatted_address]").val(pcd).trigger('keyup');
      $("#address").val(result.formatted_address).trigger('keyup');
    });
        // $("#address").bind("geocode:dragged", function(event, latLng){
        //    $("input[name=latitude]").val(latLng.lat());
        //   $("input[name=longitude]").val(latLng.lng());
        //   $("#address").geocomplete("find", latLng.toString());
        //   $("#address").val(result.formatted_address);

        //   // $("#reset").show();
        // });
  $("#address").bind("geocode:dragged", function(event, latLng){

     ///  $("address").geocomplete("find", latLng.lat() + "," + latLng.lng());
      var map = $("#address").geocomplete("map");
      map.panTo(latLng);
      var geocoder = new google.maps.Geocoder();
      $("input[name=latitude]").val(latLng.lat).trigger('keyup');
      $("input[name=longitude]").val(latLng.lng).trigger('keyup');
      geocoder.geocode({ 'latLng': latLng }, function(results, status){
        if (status == google.maps.GeocoderStatus.OK) {
          for(var i=0; i < results[0].address_components.length; i++){
            var carikodepos = results[0].address_components[i];
            if(carikodepos.types[0] == "postal_code"){
              $("input[name=formatted_address]").val(carikodepos.long_name).trigger('keyup');
            }
          }
            if (results[0]) {
        var road = results[0].address_components[1].long_name;
        var town = results[0].address_components[2].long_name;
         var county="";
          if (results[0].address_components[3].long_name) {
           county = results[0].address_components[3].long_name;
          }
          var country="";
          if (results[0].address_components[3].long_name) {
           country = results[0].address_components[4].long_name;
          }

        $("input[name=formatted_address]").val(road+' '+town+' '+county+' '+country);
        $("#address").val(road+' '+town+' '+county+' '+country);
      }
          var alamat = results[0].formatted_address;
          //$("#address").val(alamat).trigger('keyup');
         // $("input[name=formatted_address]").val(alamat).trigger('keyup');
        }


      });
    })

        $("#reset").click(function(){
          $("#address").geocomplete("resetMarker");
          $("#reset").hide();
          return false;
        });

        $("#find").click(function(){
          $("#address").trigger("geocode");

        });


      });
