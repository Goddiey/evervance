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

$hereApiKey = trim((string) ($config['maps']['here_api_key'] ?? ''));
?>
<link rel="stylesheet" href="https://js.api.here.com/v3/3.2/mapsjs-ui.css">
<section class="corridor-section here-corridors">
<header><p class="kicker">Enterprise Route Intelligence</p><h2>Explore our regional road corridors</h2><p>Select a destination to calculate the available driving route from Dar es Salaam using HERE Maps and HERE Routing.</p></header>
<div class="real-map-shell here-map-shell">
    <div class="route-toolbar" aria-label="Select a corridor">
        <?php foreach ($routeData as $key => $route): ?>
            <button type="button" class="<?= $key === array_key_first($routeData) ? 'active' : '' ?>" data-corridor="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($route['destinationName'], ENT_QUOTES, 'UTF-8') ?></button>
        <?php endforeach; ?>
    </div>
    <?php if ($hereApiKey === ''): ?>
        <div class="maps-configuration">
            <span class="material-symbols-outlined">key</span>
            <div>
                <h3>HERE API key required</h3>
                <p>Add <code>maps.here_api_key</code> to <code>app/config.local.php</code> so the live map can load.</p>
            </div>
        </div>
    <?php else: ?>
        <div id="here-corridor-map" class="here-corridor-map" aria-label="HERE map showing the selected Evervance road corridor"></div>
        <aside id="route-summary" class="route-summary here-route-summary" aria-live="polite">
            <span class="material-symbols-outlined">route</span>
            <div>
                <small>Selected corridor</small>
                <h3>Loading road route…</h3>
                <p>Calculating the available road network.</p>
            </div>
        </aside>
        <div id="map-loading" class="map-loading"><span></span>Calculating road route…</div>
    <?php endif; ?>
</div>
<div class="route-legal"><strong>Indicative routes:</strong> Displayed roads are for planning reference only. Final acceptance depends on cargo type, vehicle dimensions and weight, border permissions, legal requirements, road conditions, documentation and commercial agreement.</div>
<?php if ($hereApiKey !== ''): ?>
<script src="https://js.api.here.com/v3/3.2/mapsjs-core.js"></script>
<script src="https://js.api.here.com/v3/3.2/mapsjs-service.js"></script>
<script src="https://js.api.here.com/v3/3.2/mapsjs-mapevents.js"></script>
<script src="https://js.api.here.com/v3/3.2/mapsjs-ui.js"></script>
<script>
window.evervanceCorridors=<?= json_encode($routeData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
(function(){
 const routes=window.evervanceCorridors;
 const mapNode=document.getElementById('here-corridor-map');
 const summary=document.getElementById('route-summary');
 const loading=document.getElementById('map-loading');
 if(!routes||!mapNode||!summary||!window.H||mapNode.dataset.initialized)return;
 mapNode.dataset.initialized='true';

 const origin={lat:-6.7924,lng:39.2083};
 const buttons=Array.from(document.querySelectorAll('[data-corridor]'));
 const platform=new H.service.Platform({apikey:<?= json_encode($hereApiKey, JSON_UNESCAPED_SLASHES) ?>});
 const defaultLayers=platform.createDefaultLayers();
 const map=new H.Map(mapNode,defaultLayers.vector.normal.map,{
  center:origin,
  zoom:6,
  pixelRatio:window.devicePixelRatio||1
 });
 const behavior=new H.mapevents.Behavior(new H.mapevents.MapEvents(map));
 H.ui.UI.createDefault(map,defaultLayers);
 const routeGroup=new H.map.Group();
 map.addObject(routeGroup);
 const originMarker=new H.map.Marker(origin);
 routeGroup.addObject(originMarker);

 function escapeHtml(value){const element=document.createElement('span');element.textContent=value;return element.innerHTML;}
 function setSummary(title, body, destinationName, key){
  summary.innerHTML=`<span class="material-symbols-outlined">local_shipping</span><div><small>Dar es Salaam → ${escapeHtml(destinationName)}</small><h3>${escapeHtml(title)}</h3><p>${escapeHtml(body)}</p><a href="/?page=contact&corridor=${encodeURIComponent(key)}">Request a quote for this corridor →</a></div>`;
 }
 function clearRoute(){
  routeGroup.removeAll();
  routeGroup.addObject(originMarker);
 }
 function showFallback(corridor, reason){
  clearRoute();
  const destinationMarker=new H.map.Marker({lat:corridor.destination[0],lng:corridor.destination[1]});
  routeGroup.addObjects([destinationMarker]);
  const line=new H.geo.LineString();
  line.pushPoint(origin);
  line.pushPoint({lat:corridor.destination[0],lng:corridor.destination[1]});
  routeGroup.addObject(new H.map.Polyline(line,{style:{strokeColor:'#f59e0b',lineWidth:4}}));
  map.getViewModel().setLookAtData({bounds:routeGroup.getBoundingBox(),padding:60});
  setSummary(corridor.name,`Live routing was unavailable. ${reason}`,corridor.destinationName,corridor.key);
 }

 async function showRoute(key){
  const selected=routes[key];
  if(!selected)return;
  const corridor={...selected,key};
  buttons.forEach(button=>button.classList.toggle('active',button.dataset.corridor===key));
  loading.classList.add('visible');
  clearRoute();
  let settled=false;
  const finish=function(){loading.classList.remove('visible');};
  const timeoutId=setTimeout(()=>{
   if(settled)return;
   settled=true;
   showFallback(corridor,'HERE routing did not respond in time.');
   finish();
  },8000);
  const closeAndSettle=function(){
   settled=true;
   clearTimeout(timeoutId);
   finish();
  };
  try{
   const request={
    routingMode:'fast',
    transportMode:'car',
    origin:`${origin.lat},${origin.lng}`,
    destination:`${corridor.destination[0]},${corridor.destination[1]}`,
    return:'polyline,summary,travelSummary'
   };
   const router=platform.getRoutingService(null,8);
   router.calculateRoute(request,function(result){
    if(settled)return;
    try{
     if(!result.routes||!result.routes.length)throw new Error('No route');
     clearRoute();
     const route=result.routes[0];
     const lineStrings=[];
     route.sections.forEach(section=>{lineStrings.push(H.geo.LineString.fromFlexiblePolyline(section.polyline));});
     const multiLineString=new H.geo.MultiLineString(lineStrings);
     const routeLine=new H.map.Polyline(multiLineString,{style:{strokeColor:'#f59e0b',lineWidth:5}});
     const destinationMarker=new H.map.Marker({lat:corridor.destination[0],lng:corridor.destination[1]});
     routeGroup.addObjects([routeLine,destinationMarker]);
     map.getViewModel().setLookAtData({bounds:routeGroup.getBoundingBox(),padding:60});
     const summaryData=route.sections.reduce((acc,section)=>{
      const sectionSummary=section.summary||section.travelSummary||{};
      acc.length+=(Number(sectionSummary.length)||0);
      acc.duration+=(Number(sectionSummary.duration)||0);
      return acc;
     },{length:0,duration:0});
     const distanceKm=Math.max(1,Math.round(summaryData.length/1000)).toLocaleString();
     const durationHours=Math.max(1,Math.round(summaryData.duration/3600));
     setSummary(corridor.name,`${distanceKm} km by road · approximately ${durationHours} driving hours`,corridor.destinationName,key);
     closeAndSettle();
    }catch(error){
     showFallback(corridor,'Routing response could not be rendered.');
     closeAndSettle();
    }finally{
     finish();
    }
   },function(){
    if(settled)return;
    showFallback(corridor,'HERE routing did not respond in time.');
    closeAndSettle();
   });
  }catch(error){
   if(!settled){
    showFallback(corridor,'HERE routing is currently unavailable.');
   }
   closeAndSettle();
  }
 }

 buttons.forEach(button=>button.addEventListener('click',()=>showRoute(button.dataset.corridor)));
 const firstKey=Object.keys(routes)[0];
 if(firstKey)showRoute(firstKey);
 window.addEventListener('resize',()=>map.getViewPort().resize(),{passive:true});
 setTimeout(()=>map.getViewPort().resize(),0);
})();
</script>
<?php endif; ?>
</section>
