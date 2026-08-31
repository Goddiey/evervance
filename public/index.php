<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/QuoteService.php';
require_once __DIR__ . '/../app/SiteSettingsService.php';
require_once __DIR__ . '/../app/LegalPageService.php';

$config = require __DIR__ . '/../app/config.php';
$managedSettings = SiteSettingsService::all();
foreach (['legal_name' => 'company.name', 'address' => 'company.address', 'phone' => 'company.phone', 'whatsapp' => 'company.whatsapp', 'email' => 'company.email', 'business_hours' => 'company.business_hours'] as $configKey => $settingKey) {
    if (array_key_exists($settingKey, $managedSettings)) {
        $config['company'][$configKey] = (string) $managedSettings[$settingKey]['setting_value'];
    }
}
$page = (string) ($_GET['page'] ?? 'home');
$allowedPages = ['home', 'about', 'services', 'routes', 'contact', 'privacy-policy', 'terms-of-service'];
$page = in_array($page, $allowedPages, true) ? $page : 'home';

const ASSETS = [
    'logo' => '/assets/brand/evervance-mark.png',
    'hero' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCF9k4GZFJqrJu5fQyVgoouJbS5ybdxBiZLyDyGD3yQMFNrhaY4oohxVisOJV3AD3JcRQbeK2bCyYa9HYWM5991gmI49N5DNfFD-asstxYSBCOryAHEX59t0wjpaiAW_2M7R4IAyVEbXb3kfCQkbxONayeFq9iMSHX-yEooO0uudG_sYuoUh78mb77EiVCrX5jkpujewYFAdJJVxZAiP5Me-KjY37t2G21BLwiGR9Skx0HP7srfinCt',
    'cross_border' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBGECuLpDMlPDUCsSReCz9Qn4Ou4NoZe7UkprX3A2hLaEdfsLhP9tAr9xjVwI5YVCd8twmG8rUReZpZlh0vqxOp7jmg7K8bd6jcZXPAXYIGyD2DqBoRttkQ4KbAsCH3kvVvfOp2yP5weUtwRwgb6qMICaNKYR_jqsxfHJnfHw5-BSlVfhkEzQiFNkuwArT8VFjRdSEN-gZ88SxVusu3nGnBBxzeh3-ewsy-iXW9FGsb3BR1x34bwyRY',
    'domestic' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAJa3V7b6KTO601HMwXwo2fa41H3aoBXXa3YyZr_FHR660h_YgMdt3vH4J2i-gBn1poFs3mQLLIT89N9Gl7b8Vg0YYwT5sEOihQujSPto3M6LmI1GVOes1ErnHMtO1eVICw33jMnZwKtRQp6yX9iwHg_G6gp7WSvQJnJi5g3JIcU210glZAr_D-3lXwGPIXvCMP1i1tZdZtNjMJMWP2qS45QYonOmBnMFpQpGwKUBI6A8wZKVloH6DO',
    'container' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBOO-8bBY0gUPVzv5VRsHxlznzPL3CFe3yFsY7agMp4gX9J_qV-pklvJLHQrdhqVYQsHMRIl3MJBF9oNpR6cwrCw5f-vzvDJmVUhQia1aA4dOuw2WI2XBVyzK4ZxmRdnN454pRUQdtslGkGRVKszGKYctsLtlq3IvbX_8ii8v0jYlB6W-STCtjPxLInsgjeIUxMwJHNYQt7ZZNHEIvFtLSjHS6ZCm68bj5brGUnGWKrDlrmhfqi0jBO',
    'about_fleet' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD4OMoJbT6eAyJ_KLHOYAduD-JmncB80x0RkCDpRlrJiSPZ4JGJQgclNT115wKFeOs6qK8fDUR-bq4iEbKYsH7tcxU_p6tz4ziKEdAHOrwHjw6lqdde-ZLje0JWYJHqsuaQR13b063lUpFjgW-b0fjEOe2h3e5FxdU2Qn6-fWi9yvbSGh1fNHW43MtFlPAQyrEqe_MxltNDQW0jXzum2eCQuFWv7SzNBTM-0GnkKcviD2RhAYUibvTM',
    'standard' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuABD6dJE3nSeAhmTcugn3YyvFOYlYADEcftdOXzEK9P3AxfwgUfNuCpuCWxyG1E0BLrMCw6qrbKMIbI-rPRQkEFaWcgNTxpcGex8U7D7Q_ITWEhbo2rVLmDniPTeln2v_5WpCkKA4BitNlyn0RW1GIOM74f31B_q3SlyKe5zKSLLVH4kCeZ2nhSGPoCSwg_O0heBKrHavuayhARP8IHAOmaQe4rMtGZFY9B-P9TJo3nnqJcxn4467Qf',
    'map' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAwJf1GRWGkoSF-vtqdBvPOUd8RIiVq44QahW-qTaTZUsFceXlvLenRNtltJI7xtcDez6FtFnBg63FtfMqBx0DC3L7yl1nXCmwmCPXMtugdvVC5lpPqC1WTfLmiC9jTD7kftpVXPa4q-xQ34kEegklxv78a9pSZx085HjJRqI8uYRqNf-z4xmiVzkjrEplC8_-fultriuhgDJEOCd0M31fh6GFV-s8V956ZwhFXxrsbjVxJDqdcxKTr',
];

const SERVICE_IMAGES = [
    'https://lh3.googleusercontent.com/aida-public/AB6AXuCfGYUj8rta0-EkMaGJH-r2-8H_zBJeuwCsmMi0rqwIvw-b3Pwt4P1OGH7Ed4jGoT0Iv-pCWO7roDkVRF-kU1KsDD02NOzSTpVvpNmlVjE9R6l6ihrhNQ7IfzKGGC2EnGaTyJulMA7zjszU4ss4HJV1cFcMVI6oDxMVOAZCCuPKf9o0p-wvZtIP7qKPBRtmg0vcjf4W3mwxwvzo18d-RrLzKDKpG5id60rTwA-dQyLgT_7AQVyo8Ga0',
    'https://lh3.googleusercontent.com/aida-public/AB6AXuDrXmTlPw0LZ87z6fn8ImkwV-hbxqIKKBTHntqbg4m8ukDbqVitIl9u_GRqKQTdIq4SM3csU4j_lhUsOhjdvyFPR992lsxdX3kc2ePBADcLQiM3qDDKjRjkWGTR9qHyTsetUK2UXmVgNEKogoYruSz7ygCF9XZFvkUSceqVxnEZ5jJW10AKktWnmIj-QGz7GjU7vMbW35aai5dAR-hJUjQ-8QRLnBYIxOB1i3bE_JyjzSrkId73FksL',
    'https://lh3.googleusercontent.com/aida-public/AB6AXuADqiPKerChRZZmo5dDlwanjTPqQM3dGU8APRN3FcxlWIf3s1P18pNrf8eHGB9-kEKb6WRxGBw-2GBhJbZt8abPM1Z_dHXF5OcDHWvOwrx_ayrBSZ7kSNgJqAgQIcBV2BoYcQHkgXWmmqNL-ItrPI7_8IyYv11abddVWRsHX--KmOVvaA9nP7aMfoMwwiTjIThzeVwRoQnl231jc3I1zsqLjEXxGxXvgwQC5_vHDYL_bo_U5PY3tlLb',
    'https://lh3.googleusercontent.com/aida-public/AB6AXuAigkBEdskwYqHVRXyqs6F-r_hhaHxKl41ZDQQHHn5xF-XuxNAO8C41dY4wDopUnAEYRVCc4xixrl0e3l1SEP9ygTSazGOO0wOLVZKaTyj8vFu2aZHcyc6Lh1hYBLipOUaRk4nR_MCtAqAcbzbJPunqDz2bgk5M-w2q-FyN0mWCWsIZu-hJAJ0h0_5z8hZ8hIbOzG_Zq0xLX9xGVww2BOEkthS2s43vxg5ybXX5xY-d0smOnEY9faHZ',
    'https://lh3.googleusercontent.com/aida-public/AB6AXuDa9VgXsXuH0KYTEP0Xp3TU5k06h3A2aRYI0NaMA4bza1LGeEcFAz-YPktk69fkTGmwXDzqS5TriZWyupGcgxw6Ys6sT7yWQDcBoHwfFsIdi-RIPZJzDWWSWoAQO8l4aMsHQ2JAegnS09NUIApiGLGlUjGeN7dp4qprqtvRlvjCi77fGj0TODlIPgAtouLKkd1CxyAjsc2PW6YLMtT5NciOFCyErx5Mt3WV-CoSDEK5PWphkPo__E1D',
    'https://lh3.googleusercontent.com/aida-public/AB6AXuAoFh5OI13AQ66Mxu_--WqEAX75aNNK1_v3KdUf6RZO32cMFdYPUC4wHa2HPFw_EXNXFgiPUMaqackgbj2FGUh3emPY7zjZSiiaaJjZ7V4EusoBrccOQ6PS_m52a2mf1U2LWzGXLy5xACGCUKkjeFKzz5xcCibTc3x10vk62CL7ZlV3ogoy8ArUU4zJoebFv2iaBWD5C35mdJ3AnqwOM_jfv9iRxrc7w7SSDhIXhReOZAx4wb7KrNAr',
    'https://lh3.googleusercontent.com/aida-public/AB6AXuDy4oibfI6IvVRyGEb3c-yJnlspU0IueYR-95IR7F7qkSr9fHTJpjjkqjSsTFETIwSIcdoYXMiTOoUMQNDXPturT05XKQcfAvWhkPQczyneUPksdGM5lGgj8irgqxJPzo4jxRAhnFXWXQjm5RLcB7qwY_tmT8uVW8gfOMdS7sv7pcpBhUGj28_0XFENopB09fLOeMn85pRwFmu1f14Z9QfFbRkoTEca1yJoBWiPYo345lS1FAJ6vffY',
    'https://lh3.googleusercontent.com/aida-public/AB6AXuB_92iS1GJXKaxzEZwHykLm4LU5cizXk2PR0GYTGpDyRqzNWBTxxnsfSEP_G3auOMpxJnOWawIOD5ERlcJ04ZuLbXueWkX0w9pisAqeIAThAuY8XMSpOmr3VlmV6JlsYuHg1sElyeRyxF8X-BMa0WW4mozmjL0-_Ni_rgi0n02aAbgggGjBr-Ia4U_5tjJQVHH6r0c_wTR2r2e6OQTLOJzOixQBhg6zlKZoRb2QoSW4bu7c5mYehZ7u',
    'https://lh3.googleusercontent.com/aida-public/AB6AXuBsCwXPmG-1a-I3xqPpf4feCcjX-oKUB8N0Hb6pSYv5lIPCiTaUH8FJ1bMkhBIg9zA0fs8QbumH4dInoGhOnnXyL78ZvmQ-W0wXGdX6YJxARehCI2hVPKpjLfENm2QNT2GcaQpluBjPRfrdJHuy5zT77jf5q3zCzfVJmgmJqB9uStDzqdf_8GnuLQvd3nPBnpobnIf3kEDctqIS8RAKd20G2N1wvk8PpstKYk44bIvUQFDn_U_pU76Y',
    'https://lh3.googleusercontent.com/aida-public/AB6AXuDYDz0v9hEnYtj3V25Gnlj5Sr0zPxGdgKdURO52_o3H4-L-n_MU08eHAn_HbkzqJXtyoQZ3OdPpPxFOcChimhwvJ5fJgsg0KA6-ZcSibamwYTh9IQ1bYoh7I3r1-9AGoBJdmWYHL4LBxahubnxrNznW7AuDnNrRhKgmWJJQEPzYhnKFTxuSJJxBXiyrKTcBvwXkabHz1ngKdPqSRVenynE762-edT66As1ewj5WWwKvENj_b4mhWXnV',
];

function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function linkTo(string $page): string { return $page === 'home' ? '/' : '/?page=' . $page; }
function renderLegalText(string $content): string
{
    $html='';foreach(preg_split('/\R{2,}/',trim($content))?:[] as $block){$lines=preg_split('/\R/',trim($block),2);$heading=$lines[0]??'';$body=$lines[1]??'';if(preg_match('/^\d+\.\s+/', $heading)){$html.='<section><h2>'.e($heading).'</h2>';if($body!==''){$html.='<p>'.nl2br(e($body)).'</p>';}$html.='</section>';}else{$html.='<p>'.nl2br(e($block)).'</p>';}}return $html;
}

function quoteForm(): string
{
    return <<<'HTML'
    <form class="quote-form" hx-post="/api/quote.php" hx-target="#quote-result" hx-swap="innerHTML">
        <fieldset><legend>Client Information</legend><div class="form-grid two">
            <label><span>Customer Name / Company</span><input name="customer_name" placeholder="Enter company name" required></label>
            <label><span>Contact Person</span><input name="contact_person" placeholder="Full name" required></label>
        </div></fieldset>
        <fieldset><div class="form-grid two">
            <label><span>Tel / WhatsApp No.</span><input name="telephone" placeholder="+255 ..." required></label>
            <label><span>Email</span><input type="email" name="email" placeholder="contact@company.com" required></label>
        </div></fieldset>
        <fieldset><legend>Cargo Specifications</legend><div class="form-grid three">
            <label class="span-all"><span>Description of Goods</span><textarea name="cargo_description" rows="4" placeholder="Briefly describe the cargo..." required></textarea></label>
            <label><span>Weight (KG/Tons)</span><input name="cargo_weight" placeholder="e.g. 500 KG" required></label>
            <label><span>Dimensions (L x W x H)</span><input name="cargo_dimensions" placeholder="cm or m"></label>
            <label><span>Packaging / Container</span><input name="packaging" placeholder="20ft / palletised"></label>
        </div></fieldset>
        <fieldset><legend>Logistics Routing</legend><div class="form-grid two">
            <label><span>Loading Location</span><input name="loading_location" placeholder="City, Country" required></label>
            <label><span>Delivery Destination</span><input name="delivery_destination" placeholder="City, Country" required></label>
            <label><span>Expected Loading Date</span><input type="date" name="preferred_loading_date" required></label>
            <label><span>Required Delivery Date</span><input type="date" name="required_delivery_date" required></label>
        </div></fieldset>
        <div class="form-submit"><button class="button orange" type="submit">Submit Request <span>➤</span></button></div>
        <div id="quote-result" aria-live="polite"></div>
    </form>
    HTML;
}

function renderPage(string $page, array $config): string
{
    if ($page === 'home') {
        $cards = [
            ['cross_border', 'International', 'Cross-border Freight', 'Seamless transit across regional borders with comprehensive documentation support and shipment tracking.', 'Explore routes'],
            ['domestic', 'National', 'Domestic Transport', 'Reliable nationwide distribution connecting industrial hubs, ports and commercial centres across Tanzania.', 'View coverage'],
            ['container', 'Port-to-Door', 'Container Transport', 'Secure movement of 20ft and 40ft containers directly from port terminals to your facility.', 'Service details'],
        ];
        ob_start(); ?>
        <section class="home-hero" style="--hero-image:url('<?= ASSETS['hero'] ?>')">
            <div class="content hero-content"><h1>Reliable Road Freight Across Tanzania and Regional Corridors</h1><p>Moving business forward—safely, reliably and across borders. Engineered for precision in the logistics industry.</p><div class="button-row"><a class="button orange" href="/?page=contact">Request a Transport Quote →</a><a class="button outline-light" href="/?page=contact">Talk to Operations</a></div></div>
            <div class="trust-strip"><span>⌁ Planned routes</span><i>•</i><span>◇ Shipment coordination</span><i>•</i><span>◷ Responsive updates</span><i>•</i><span>◉ Delivery accountability</span></div>
        </section>
        <section class="content section"><p class="kicker">Core Capabilities</p><h2>Integrated Transport Solutions</h2><div class="card-grid home-services">
            <?php foreach ($cards as [$image, $tag, $title, $copy, $link]): ?><article class="image-card"><div class="card-image"><img src="<?= ASSETS[$image] ?>" alt="<?= e($title) ?>"><span class="tag"><?= e($tag) ?></span></div><div class="card-body"><h3><?= e($title) ?></h3><p><?= e($copy) ?></p><a href="/?page=services"><?= e($link) ?> →</a></div></article><?php endforeach; ?>
        </div></section>
        <section class="cta-band"><div><p class="mono">✉ &nbsp; Ready to move?</p><h2>Tell us what you are moving.</h2><p>Provide us with your cargo details, origin and destination, and our operations team will structure a tailored logistics plan.</p></div><a class="button orange" href="/?page=contact">Contact Operations</a></section>
        <?php return (string) ob_get_clean();
    }

    if ($page === 'about') {
        $values = [['shield','Safety','Rigorous adherence to compliance and structural integrity in every transit.'],['verified','Reliability','Consistent delivery schedules anchored by technical efficiency.'],['gavel','Integrity','Operational transparency and disciplined business conduct.'],['fact_check','Accountability','Taking ownership from origin to destination.'],['group','Customer Focus','Tailoring manageable, actionable logistics solutions.'],['hub','Teamwork','Cross-functional collaboration across corridors and borders.'],['trending_up','Continuous Improvement','Relentlessly optimising fleet technology and routing protocols.']];
        ob_start(); ?>
        <section class="content about-intro"><div><span class="pill">Our Heritage</span><h1>Precision Logistics.<br>Dependable Routes.</h1><p>Evervance Company Limited is built on a foundation of industrial rigour and operational transparency. We don't just move freight; we engineer dependable cross-border logistics solutions tailored for complex supply chains.</p></div><img src="<?= ASSETS['about_fleet'] ?>" alt="Evervance transport fleet"></section>
        <section class="content vision-grid"><article><h2>◉ Vision</h2><p>To be the foremost architectural backbone of cross-border trade, setting the industry benchmark for dependable, data-driven freight forwarding.</p></article><article class="dark"><h2>⚑ Mission</h2><p>We deliver structural clarity to complex supply chains through precise, transparent and heavy-duty logistics operations.</p></article></section>
        <section class="content values"><header><h2>Core Values</h2><p>The uncompromising principles that dictate our daily operations and strategic decisions.</p></header><div class="value-grid"><?php foreach($values as [$icon,$title,$copy]): ?><article><span class="material-symbols-outlined"><?= $icon ?></span><h3><?= e($title) ?></h3><p><?= e($copy) ?></p></article><?php endforeach; ?></div></section>
        <section class="content standard"><div><h2>The Evervance Standard</h2><p>What our clients expect when integrating their supply chain with our corridor networks.</p><img src="<?= ASSETS['standard'] ?>" alt="Evervance route monitoring"></div><ul><li><b>Predictable Transit Times</b><span>Engineered routing that minimises unexpected delays.</span></li><li><b>Transparent Reporting</b><span>Clear, data-driven updates straight to your team.</span></li><li><b>Regulatory Compliance</b><span>Strict adherence to cross-border documentation protocols.</span></li><li><b>Dedicated Account Management</b><span>Direct access to logistics specialists.</span></li></ul></section>
        <?php return (string) ob_get_clean();
    }

    if ($page === 'services') {
        $services = [['local_shipping','Overland Freight','Reliable and efficient road transport solutions across major corridors, ensuring timely delivery of goods.'],['directions_boat','Ocean Shipping','Cost-effective global sea freight services for large volumes, connecting key international ports.'],['flight','Air Cargo','Expedited air transport for time-sensitive shipments, guaranteeing the fastest delivery.'],['warehouse','Warehousing','Secure, strategically located storage facilities equipped with modern inventory systems.'],['description','Customs Brokerage','Expert navigation of complex international trade regulations for smoother border crossings.'],['precision_manufacturing','Project Cargo','Tailored planning and execution for oversized, heavy or complex industrial shipments.'],['trending_up','Supply Chain Consulting','Strategic analysis and optimisation of your entire supply chain.'],['ac_unit','Cold Chain Logistics','End-to-end temperature-controlled transport and storage for sensitive goods.'],['local_shipping','Last Mile Delivery','Efficient and traceable final-leg delivery directly to the destination.']];
        ob_start(); ?>
        <header class="page-heading"><h1>Our Comprehensive Services</h1><p>Delivering precision and reliability across all modes of transport.</p></header><section class="content service-grid"><?php foreach($services as $i=>[$icon,$title,$copy]): ?><article class="service-card"><img src="<?= SERVICE_IMAGES[$i] ?>" alt="<?= e($title) ?>"><div><h2><span class="material-symbols-outlined"><?= $icon ?></span><?= e($title) ?></h2><p><?= e($copy) ?></p><a class="button orange" href="/?page=contact">Request a Quote</a></div></article><?php endforeach; ?></section>
        <section class="content dedicated"><div><h2>Dedicated Transport Solutions</h2><p>When standard routes aren't enough, we offer dedicated fleet operations tailored specifically to your unique operational requirements.</p><div class="button-row"><a class="button orange" href="/?page=contact">Consult an Expert</a><a class="button outline-light" href="/?page=about">Our Standard</a></div></div><img src="<?= SERVICE_IMAGES[9] ?>" alt="Dedicated freight truck"></section>
        <?php return (string) ob_get_clean();
    }

    if ($page === 'routes') {
        ob_start();
        ?>
        <header class="page-heading"><h1>Regional Freight Corridors</h1><p>Planned connections from Tanzania to key destinations across East and Southern Africa.</p></header>
        <div class="content"><?php require dirname(__DIR__) . '/components/interactive-map.php'; ?></div>
        <?php
        return (string) ob_get_clean();
    }

    if (in_array($page, ['privacy-policy', 'terms-of-service'], true)) {
        $legal=LegalPageService::find($page);
        if(!$legal){return '<section class="content legal-page"><h1>Page unavailable</h1><p>This legal page is not currently published.</p></section>';}
        return '<header class="page-heading legal-heading"><p class="kicker">Legal</p><h1>'.e($legal['title']).'</h1><p>'.e((string)$legal['summary']).'</p><small>Last updated '.e(date('F j, Y',strtotime($legal['updated_at']))).'</small></header><article class="content legal-page">'.renderLegalText($legal['content']).'</article>';
    }

    $company = array_map(static fn($value): string => e((string) $value), $config['company']);
    ob_start(); ?>
    <header class="page-heading contact-heading"><h1>Start Your Shipment Today</h1><p>Request a comprehensive quotation for your cross-border logistics needs or reach out to our operations team directly.</p></header>
    <section class="content contact-layout"><article class="form-card"><h2><span class="material-symbols-outlined">description</span> Quotation Request Form</h2><?= quoteForm() ?></article><aside><div class="operations"><h2>☏ Operations Center</h2><dl><dt>Headquarters</dt><dd><?= $company['address'] ?: 'Dar es Salaam, Tanzania' ?></dd><dt>Phone Line</dt><dd><?= $company['phone'] ?: 'Available on request' ?></dd><dt>WhatsApp Direct</dt><dd><?= $company['whatsapp'] ?: 'Available on request' ?></dd><dt>Dispatch Email</dt><dd><?= $company['email'] ?: 'Available on request' ?></dd><dt>Business Hours</dt><dd><?= $company['business_hours'] ?: 'Monday–Friday, 08:00–17:00' ?></dd></dl></div><a class="map-card" href="/?page=routes"><img src="<?= ASSETS['map'] ?>" alt="Logistics corridor map"><span>▧<b>View Regional Corridors</b></span></a></aside></section>
    <?php return (string) ob_get_clean();
}

if (($_SERVER['HTTP_HX_REQUEST'] ?? '') === 'true') { echo renderPage($page, $config); return; }
$nav = ['home'=>'Home','about'=>'About Us','services'=>'Services','routes'=>'Routes','contact'=>'Contact'];
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($config['app']['name']) ?></title><link rel="icon" href="/favicon.ico" sizes="any"><link rel="icon" type="image/png" sizes="32x32" href="/assets/brand/favicon-32.png"><link rel="apple-touch-icon" href="/assets/brand/apple-touch-icon.png"><script src="https://unpkg.com/htmx.org@2.0.2"></script><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&family=Material+Symbols+Outlined" rel="stylesheet"><link rel="stylesheet" href="/styles.css"></head><body>
<header class="site-header"><div class="content nav"><a class="brand" href="/"><img src="<?= ASSETS['logo'] ?>" alt=""><b>EVERVANCE</b></a><nav><?php foreach($nav as $key=>$label): ?><a class="<?= $page===$key?'active':'' ?>" href="<?= linkTo($key) ?>"><?= $label ?></a><?php endforeach; ?></nav><a class="button orange nav-cta" href="/?page=contact">Request a Quote</a><button class="menu" aria-label="Toggle navigation" onclick="this.parentElement.classList.toggle('open')">☰</button></div></header>
<main id="content"><?= renderPage($page, $config) ?></main>
<footer><div class="content footer-grid"><div><img class="footer-logo" src="/assets/brand/evervance-logo.png" alt="Evervance Company Limited — Driving progress. Building futures"><p>Delivering dependability, precision and operational transparency across borders.</p><small>© <?= date('Y') ?> Evervance Company Limited. All rights reserved.</small></div><div><b>Legal</b><a href="/?page=privacy-policy">Privacy Policy</a><a href="/?page=terms-of-service">Terms of Service</a></div><div><b>Operations</b><a href="/?page=routes">Regional Coverage</a><a href="/?page=about">Fleet Tech</a></div></div></footer>
</body></html>
