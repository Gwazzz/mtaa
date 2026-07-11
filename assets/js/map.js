let map = L.map('businessMap').setView([-1.286389, 36.817223], 6);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
    attribution:'© OpenStreetMap'
}).addTo(map);

let marker;

map.on('click', function(e){

    if(marker){

        map.removeLayer(marker);

    }

    marker = L.marker(e.latlng).addTo(map);

    document.getElementById("latitude").value =
        e.latlng.lat.toFixed(6);

    document.getElementById("longitude").value =
        e.latlng.lng.toFixed(6);

});