<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/CorridorService.php';
$corridors = CorridorService::listActive();
$routeData = [];
foreach ($corridors as $corridor) {
    if ($corridor['destination_latitude'] === null || $corridor['destination_longitude'] === null) continue;
    $routeData[$corridor['route_key']] = [
        'name' => $corridor['route_name'],
        'destinationName' => $corridor['destination_name'],
        'destination' => [(float) $corridor['destination_latitude'], (float) $corridor['destination_longitude']],
    ];
}
$tileUrl = (string) $config['maps']['tile_url'];
$routingUrl = (string) $config['maps']['routing_url'];
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIINfQ3ynhZ8FQ3xIJwMZ5pA9xF1HGdTkwM=" crossorigin="">
<section class="corridor-section osm-corridors">
<header><p class="kicker">Open Road Network</p><h2>Explore our regional road corridors</h2><p>Select a destination to calculate the available driving route from Dar es Salaam using OpenStreetMap road data.</p></header>
<div class="real-map-shell"><div class="route-toolbar" aria-label="Select a corridor"><?php foreach($routeData as $key=>$route):?><button type="button" data-corridor="<?= htmlspecialchars($key,ENT_QUOTES,'UTF-8') ?>"><?= htmlspecialchars($route['destinationName'],ENT_QUOTES,'UTF-8') ?></button><?php endforeach;?></div><div id="osm-corridor-map" aria-label="OpenStreetMap showing the selected Evervance road corridor"></div><aside id="route-summary" class="route-summary" aria-live="polite"><span class="material-symbols-outlined">route</span><div><small>Selected corridor</small><h3>Loading road route…</h3><p>Calculating the available road network.</p></div></aside><div id="map-loading" class="map-loading"><span></span>Calculating road route…</div></div>
<div class="route-legal"><strong>Indicative routes:</strong> Displayed roads are for planning reference only. Final acceptance depends on cargo type, vehicle dimensions and weight, border permissions, legal requirements, road conditions, documentation and commercial agreement.</div>
<script>
window.evervanceCorridors=<?= json_encode($routeData,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?>;
window.evervanceMapConfig=<?= json_encode(['tileUrl'=>$tileUrl,'routingUrl'=>$routingUrl],JSON_UNESCAPED_SLASHES) ?>;
window.initEvervanceOsmMap=function(){
 const origin=[-6.7924,39.2083],routes=window.evervanceCorridors,config=window.evervanceMapConfig,mapNode=document.getElementById('osm-corridor-map'),summary=document.getElementById('route-summary'),loading=document.getElementById('map-loading');
 if(!mapNode||!routes||!window.L||mapNode.dataset.initialized)return;mapNode.dataset.initialized='true';
 let map=null,routeLayer=null,destinationMarker=null,requestController=null,layoutWatcher=null;
 const syncMapView=function(){if(map){map.invalidateSize(true);map.setView(origin,6,{animate:false});}};
 const scheduleSync=function(){if(map){requestAnimationFrame(()=>requestAnimationFrame(syncMapView));}};
 const waitForSize=function(attemptsLeft){
  const rect=mapNode.getBoundingClientRect();
  if(rect.width>=300&&rect.height>=300){
   map=L.map(mapNode,{zoomControl:true,worldCopyJump:true}).setView(origin,6);L.tileLayer(config.tileUrl,{maxZoom:19,attribution:'&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'}).addTo(map);
   L.circleMarker(origin,{radius:8,color:'#fff',weight:3,fillColor:'#dc2626',fillOpacity:1}).addTo(map).bindTooltip('Dar es Salaam · Origin Hub');
   if('ResizeObserver' in window){layoutWatcher=new ResizeObserver(scheduleSync);layoutWatcher.observe(mapNode);}window.addEventListener('resize',scheduleSync,{passive:true});
   if(document.readyState==='complete'){setTimeout(scheduleSync,50);}else{window.addEventListener('load',scheduleSync,{once:true});}
   scheduleSync();
   const firstKey=Object.keys(routes)[0];if(firstKey)showRoute(firstKey);
   return;
  }
  if(attemptsLeft<=0)return;
  setTimeout(()=>waitForSize(attemptsLeft-1),50);
 };
 async function showRoute(key){
  if(!map)return;
  const corridor=routes[key];if(!corridor)return;document.querySelectorAll('[data-corridor]').forEach(button=>button.classList.toggle('active',button.dataset.corridor===key));if(requestController)requestController.abort();requestController=new AbortController();loading.classList.add('visible');if(routeLayer)map.removeLayer(routeLayer);if(destinationMarker)map.removeLayer(destinationMarker);
  try{const destination=corridor.destination,coordinates=`${origin[1]},${origin[0]};${destination[1]},${destination[0]}`,response=await fetch(`${config.routingUrl}/route/v1/driving/${coordinates}?overview=full&geometries=geojson&steps=false`,{signal:requestController.signal});if(!response.ok)throw new Error(`Routing service returned ${response.status}`);const result=await response.json();if(result.code!=='Ok'||!result.routes||!result.routes.length)throw new Error('No road route is available.');const route=result.routes[0],latLngs=route.geometry.coordinates.map(point=>[point[1],point[0]]);routeLayer=L.polyline(latLngs,{color:'#f59e0b',weight:6,opacity:.95,lineJoin:'round'}).addTo(map);destinationMarker=L.circleMarker(destination,{radius:7,color:'#fff',weight:3,fillColor:'#1e293b',fillOpacity:1}).addTo(map).bindTooltip(corridor.destinationName);map.fitBounds(routeLayer.getBounds(),{padding:[45,45],maxZoom:8});const kilometres=Math.round(route.distance/1000).toLocaleString(),hours=Math.round(route.duration/3600);summary.innerHTML=`<span class="material-symbols-outlined">local_shipping</span><div><small>Dar es Salaam → ${escapeHtml(corridor.destinationName)}</small><h3>${escapeHtml(corridor.name)}</h3><p>${kilometres} km by road · approximately ${hours} driving hours</p><a href="/?page=contact&corridor=${encodeURIComponent(key)}">Request a quote for this corridor →</a></div>`;
  }catch(error){if(error.name==='AbortError')return;summary.innerHTML=`<span class="material-symbols-outlined">warning</span><div><small>Route unavailable</small><h3>${escapeHtml(corridor.name)}</h3><p>The road-routing service is temporarily unavailable. Please try again.</p></div>`;}finally{loading.classList.remove('visible');}
 }
 function escapeHtml(value){const element=document.createElement('span');element.textContent=value;return element.innerHTML;}document.querySelectorAll('[data-corridor]').forEach(button=>button.addEventListener('click',()=>showRoute(button.dataset.corridor)));waitForSize(40);
};
</script><script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="" onload="initEvervanceOsmMap()"></script>
</section>
