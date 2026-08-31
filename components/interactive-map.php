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

$staticMapImage = 'https://lh3.googleusercontent.com/aida-public/AB6AXuAwJf1GRWGkoSF-vtqdBvPOUd8RIiVq44QahW-qTaTZUsFceXlvLenRNtltJI7xtcDez6FtFnBg63FtfMqBx0DC3L7yl1nXCmwmCPXMtugdvVC5lpPqC1WTfLmiC9jTD7kftpVXPa4q-xQ34kEegklxv78a9pSZx085HjJRqI8uYRqNf-z4xmiVzkjrEplC8_-fultriuhgDJEOCd0M31fh6GFV-s8V956ZwhFXxrsbjVxJDqdcxKTr';
?>
<section class="corridor-section static-corridors">
<header><p class="kicker">Open Road Network</p><h2>Explore our regional road corridors</h2><p>Select a destination to review the available driving route from Dar es Salaam using a static road map preview.</p></header>
<div class="real-map-shell static-map-shell">
    <div class="route-toolbar" aria-label="Select a corridor">
        <?php foreach ($routeData as $key => $route): ?>
            <button type="button" class="<?= $key === array_key_first($routeData) ? 'active' : '' ?>" data-corridor="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($route['destinationName'], ENT_QUOTES, 'UTF-8') ?></button>
        <?php endforeach; ?>
    </div>
    <div class="static-map-frame">
        <img class="static-map-image" src="<?= htmlspecialchars($staticMapImage, ENT_QUOTES, 'UTF-8') ?>" alt="Static road corridor map">
        <div class="static-map-overlay">
            <div class="static-map-pin origin">Dar es Salaam</div>
            <?php foreach ($routeData as $key => $route): ?>
                <div class="static-map-pin destination" data-pin="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($route['destinationName'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endforeach; ?>
        </div>
    </div>
    <aside id="route-summary" class="route-summary static-route-summary" aria-live="polite">
        <span class="material-symbols-outlined">route</span>
        <div>
            <small>Selected corridor</small>
            <h3>Loading road route…</h3>
            <p>Choose a corridor to preview the route summary.</p>
        </div>
    </aside>
</div>
<div class="route-legal"><strong>Indicative routes:</strong> Displayed roads are for planning reference only. Final acceptance depends on cargo type, vehicle dimensions and weight, border permissions, legal requirements, road conditions, documentation and commercial agreement.</div>
<script>
window.evervanceCorridors=<?= json_encode($routeData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
(function(){
 const routes=window.evervanceCorridors,summary=document.getElementById('route-summary');
 if(!routes||!summary)return;
 const buttons=Array.from(document.querySelectorAll('[data-corridor]'));
 const pins=Array.from(document.querySelectorAll('[data-pin]'));
 function escapeHtml(value){const element=document.createElement('span');element.textContent=value;return element.innerHTML;}
 function selectCorridor(key){
  const corridor=routes[key];
  if(!corridor)return;
  buttons.forEach(button=>button.classList.toggle('active',button.dataset.corridor===key));
  pins.forEach(pin=>pin.classList.toggle('active',pin.dataset.pin===key));
  summary.innerHTML=`<span class="material-symbols-outlined">local_shipping</span><div><small>Dar es Salaam → ${escapeHtml(corridor.destinationName)}</small><h3>${escapeHtml(corridor.name)}</h3><p>${escapeHtml(corridor.destinationName)} corridor preview</p><a href="/?page=contact&corridor=${encodeURIComponent(key)}">Request a quote for this corridor →</a></div>`;
 }
 buttons.forEach(button=>button.addEventListener('click',()=>selectCorridor(button.dataset.corridor)));
 const firstKey=Object.keys(routes)[0];
 if(firstKey)selectCorridor(firstKey);
})();
</script>
</section>
