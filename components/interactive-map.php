<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/CorridorService.php';

$corridors = CorridorService::listActive();
$routeData = [];
foreach ($corridors as $corridor) {
    if ($corridor['destination_latitude'] === null || $corridor['destination_longitude'] === null) {
        continue;
    }

    $routeData[$corridor['route_key']] = [
        'name' => $corridor['route_name'],
        'destinationName' => $corridor['destination_name'],
        'destination' => [(float) $corridor['destination_latitude'], (float) $corridor['destination_longitude']],
    ];
}
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@10.3.1/ol.css">
<section class="corridor-section openlayers-corridors">
<header><p class="kicker">Open Road Network</p><h2>Explore our regional road corridors</h2><p>Select a destination to calculate the available driving route from Dar es Salaam using OpenStreetMap road data.</p></header>
<div class="real-map-shell ol-map-shell">
    <div class="route-toolbar" aria-label="Select a corridor">
        <?php foreach ($routeData as $key => $route): ?>
            <button type="button" class="<?= $key === array_key_first($routeData) ? 'active' : '' ?>" data-corridor="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($route['destinationName'], ENT_QUOTES, 'UTF-8') ?></button>
        <?php endforeach; ?>
    </div>
    <div id="ol-corridor-map" class="ol-corridor-map" aria-label="OpenStreetMap showing the selected Evervance road corridor"></div>
    <aside id="route-summary" class="route-summary ol-route-summary" aria-live="polite">
        <span class="material-symbols-outlined">route</span>
        <div>
            <small>Selected corridor</small>
            <h3>Loading road route…</h3>
            <p>Calculating the available road network.</p>
        </div>
    </aside>
    <div id="map-loading" class="map-loading"><span></span>Calculating road route…</div>
</div>
<div class="route-legal"><strong>Indicative routes:</strong> Displayed roads are for planning reference only. Final acceptance depends on cargo type, vehicle dimensions and weight, border permissions, legal requirements, road conditions, documentation and commercial agreement.</div>
<script src="https://cdn.jsdelivr.net/npm/ol@10.3.1/dist/ol.js"></script>
<script>
window.evervanceCorridors=<?= json_encode($routeData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
(function(){
 const routes=window.evervanceCorridors;
 const mapNode=document.getElementById('ol-corridor-map');
 const summary=document.getElementById('route-summary');
 const loading=document.getElementById('map-loading');
 if(!routes||!mapNode||!summary||!window.ol||mapNode.dataset.initialized)return;
 mapNode.dataset.initialized='true';

 const origin=[39.2083,-6.7924];
 const originText='Dar es Salaam';
 const buttons=Array.from(document.querySelectorAll('[data-corridor]'));
 const formatDistance=kilometers=>`${kilometers.toLocaleString()} km by road`;
 const escapeHtml=value=>{
  const element=document.createElement('span');
  element.textContent=value;
  return element.innerHTML;
 };

 const originFeature=new ol.Feature({
  geometry:new ol.geom.Point(ol.proj.fromLonLat(origin)),
  kind:'origin'
 });
 originFeature.setStyle(new ol.style.Style({
  image:new ol.style.Circle({
   radius:9,
   fill:new ol.style.Fill({color:'#dc2626'}),
   stroke:new ol.style.Stroke({color:'#ffffff',width:3})
  })
 }));

 const destinationFeature=new ol.Feature({geometry:new ol.geom.Point(ol.proj.fromLonLat(origin)),kind:'destination'});
 destinationFeature.setStyle(new ol.style.Style({
  image:new ol.style.Circle({
   radius:8,
   fill:new ol.style.Fill({color:'#1e293b'}),
   stroke:new ol.style.Stroke({color:'#ffffff',width:3})
  })
 }));

 const routeFeature=new ol.Feature({geometry:new ol.geom.LineString([ol.proj.fromLonLat(origin),ol.proj.fromLonLat(origin)]),kind:'route'});
 routeFeature.setStyle(new ol.style.Style({
  stroke:new ol.style.Stroke({color:'#f59e0b',width:5})
 }));

 const vectorSource=new ol.source.Vector({features:[routeFeature,originFeature,destinationFeature]});
 const vectorLayer=new ol.layer.Vector({source:vectorSource});
 const tileLayer=new ol.layer.Tile({
  source:new ol.source.OSM({
   url:'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
   crossOrigin:'anonymous'
  })
 });

 const map=new ol.Map({
  target:mapNode,
  layers:[tileLayer,vectorLayer],
  view:new ol.View({
   center:ol.proj.fromLonLat(origin),
   zoom:6,
   maxZoom:18
  }),
  controls:ol.control.defaults({zoom:true,attribution:true})
 });

 function setSummary(corridor, kilometres, hours){
  summary.innerHTML=`<span class="material-symbols-outlined">local_shipping</span><div><small>Dar es Salaam → ${escapeHtml(corridor.destinationName)}</small><h3>${escapeHtml(corridor.name)}</h3><p>${formatDistance(kilometres)} · approximately ${hours} driving hours</p><a href="/?page=contact&corridor=${encodeURIComponent(corridor.key)}">Request a quote for this corridor →</a></div>`;
 }

 async function showRoute(key){
  const corridor=routes[key];
  if(!corridor)return;
  buttons.forEach(button=>button.classList.toggle('active',button.dataset.corridor===key));
  loading.classList.add('visible');
  const controller=new AbortController();
  const timeoutId=setTimeout(()=>controller.abort(),8000);
  try{
   const response=await fetch(`https://router.project-osrm.org/route/v1/driving/${origin[0]},${origin[1]};${corridor.destination[1]},${corridor.destination[0]}?overview=full&geometries=geojson&steps=false`,{signal:controller.signal});
   if(!response.ok)throw new Error(`Routing service returned ${response.status}`);
   const result=await response.json();
   if(result.code!=='Ok'||!result.routes||!result.routes.length)throw new Error('No road route is available.');
   const route=result.routes[0];
   const coordinates=route.geometry.coordinates.map(point=>ol.proj.fromLonLat(point));
   routeFeature.setGeometry(new ol.geom.LineString(coordinates));
   destinationFeature.setGeometry(new ol.geom.Point(ol.proj.fromLonLat(corridor.destination.slice().reverse())));
   const view=map.getView();
   const extent=routeFeature.getGeometry().getExtent();
   view.fit(extent,{padding:[60,60,60,60],maxZoom:8,duration:350});
   setSummary(corridor,Math.round(route.distance/1000),Math.round(route.duration/3600));
  }catch(error){
   const fallbackCoordinates=[ol.proj.fromLonLat(origin),ol.proj.fromLonLat(corridor.destination.slice().reverse())];
   routeFeature.setGeometry(new ol.geom.LineString(fallbackCoordinates));
   destinationFeature.setGeometry(new ol.geom.Point(ol.proj.fromLonLat(corridor.destination.slice().reverse())));
   map.getView().fit(routeFeature.getGeometry().getExtent(),{padding:[60,60,60,60],maxZoom:6,duration:0});
   summary.innerHTML=`<span class="material-symbols-outlined">warning</span><div><small>Route limited</small><h3>${escapeHtml(corridor.name)}</h3><p>The live routing service did not respond in time, so we are showing a direct corridor preview instead.</p></div>`;
  }finally{
   clearTimeout(timeoutId);
   loading.classList.remove('visible');
  }
 }

 buttons.forEach(button=>button.addEventListener('click',()=>showRoute(button.dataset.corridor)));
 const firstKey=Object.keys(routes)[0];
 if(firstKey)showRoute(firstKey);
 setTimeout(()=>map.updateSize(),0);
 window.addEventListener('resize',()=>map.updateSize(),{passive:true});
})();
</script>
</section>
