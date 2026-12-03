<?php
/*
Template Name: Page Embed 2
*/
get_header();
$img = get_stylesheet_directory_uri() . '/img';
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Saira+Condensed:wght@300;500;700;800&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap">
<style>
/* Layout : même gabarit que la page T-MAX (hero, fiche, avant/après, chapitres numérotés, résultat). Univers BRABUS : noir laqué, rouge, carbone. Thème sombre assumé. */
:root{
  color-scheme: dark;
  --ground:#0c0c0d;
  --panel:#161618;
  --line:#2a2a2d;
  --ink:#ecebea;
  --soft:#c9c7c5;
  --muted:#95918e;
  --red:#e0323a;
  --red-deep:#9b1f25;
  --display:"Saira Condensed","Arial Narrow",Impact,sans-serif;
  --body:"IBM Plex Sans",system-ui,-apple-system,"Segoe UI",sans-serif;
  --mono:"IBM Plex Mono",ui-monospace,Menlo,Consolas,monospace;
}
*{box-sizing:border-box}
html{background:var(--ground)}
body{background:var(--ground);color:var(--ink);font:400 16px/1.65 var(--body);-webkit-font-smoothing:antialiased}
.wrap{max-width:1240px;margin:0 auto;padding-inline:clamp(16px,4vw,48px)}
img{display:block;max-width:100%}
a{color:var(--red)}
:focus-visible{outline:2px solid var(--red);outline-offset:3px}
.eyebrow{font:500 12px/1 var(--mono);letter-spacing:.14em;text-transform:uppercase;color:var(--muted)}
.eyebrow b{color:var(--red);font-weight:500}

/* HERO */
.hero{display:grid;grid-template-columns:1.05fr .95fr;gap:clamp(24px,4vw,64px);align-items:center;padding-block:clamp(32px,6vw,80px) clamp(40px,6vw,72px)}
.hero>div{min-width:0}
.hero h1{font:800 clamp(46px,6.4vw,100px)/.88 var(--display);letter-spacing:-.01em;text-transform:uppercase;margin:18px 0 0;text-wrap:balance}
.hero h1 .sub{display:block;font-weight:300;color:var(--red);font-size:.46em;letter-spacing:.02em;line-height:1.05;margin-top:.25em}
.hero .lede{max-width:34em;color:var(--soft);font-size:clamp(16px,1.4vw,18px);margin:28px 0 0}
.hero figure{margin:0;position:relative}
.hero figure img{width:100%;aspect-ratio:4/5;object-fit:cover;object-position:50% 62%;border-radius:2px}
.hero figcaption{position:absolute;left:0;bottom:0;padding:10px 14px;background:rgba(12,12,13,.8);font:500 11px/1.3 var(--mono);letter-spacing:.1em;text-transform:uppercase;color:var(--ink)}
.dates{display:flex;flex-wrap:wrap;gap:8px 22px;margin-top:26px;font:500 12px/1.4 var(--mono);letter-spacing:.08em;text-transform:uppercase;color:var(--muted)}
.dates b{color:var(--ink);font-weight:500}

/* FICHE */
.fiche{display:grid;grid-template-columns:repeat(3,1fr);border-top:1px solid var(--line);border-bottom:1px solid var(--line);margin:0}
.fiche div{padding:22px 20px 22px 0;min-width:0}
.fiche div+div{padding-left:20px;border-left:1px solid var(--line)}
.fiche dt{font:500 11px/1 var(--mono);letter-spacing:.14em;text-transform:uppercase;color:var(--muted);margin-bottom:10px}
.fiche dd{margin:0;font:600 clamp(20px,2vw,26px)/1.15 var(--display);letter-spacing:.02em;text-transform:uppercase}

/* AVANT APRES */
.ba{padding-block:clamp(56px,8vw,112px)}
.ba h2,.chap h2,.final h2,.film h2{overflow-wrap:break-word;hyphens:manual;font:700 clamp(34px,4.6vw,64px)/.94 var(--display);text-transform:uppercase;margin:14px 0 0;text-wrap:balance}
.ba-grid{display:grid;grid-template-columns:1fr 1fr;gap:clamp(8px,1.2vw,16px);margin-top:36px}
.ba-grid figure{margin:0;position:relative;overflow:hidden;background:var(--panel)}
.ba-grid img{width:100%;aspect-ratio:3/4;object-fit:cover;object-position:50% 55%}
.tag{position:absolute;top:14px;left:14px;font:500 11px/1 var(--mono);letter-spacing:.14em;text-transform:uppercase;padding:8px 10px;background:var(--ground);color:var(--ink)}
.apres .tag{background:var(--red);color:#fff}
.ba-note{display:grid;grid-template-columns:1fr 1fr;gap:clamp(8px,1.2vw,16px);margin-top:14px;color:var(--muted);font-size:14px}
.palette{display:flex;margin-top:40px;border:1px solid var(--line)}
.palette div{flex:1;padding:14px 14px 12px;min-height:92px;display:flex;flex-direction:column;justify-content:flex-end;font:500 11px/1.35 var(--mono);letter-spacing:.08em;text-transform:uppercase}
.palette span{display:block;opacity:.7;margin-bottom:4px}
.sw-black{background:#0a0a0b;color:var(--ink)}
.sw-gloss{background:linear-gradient(160deg,#3a3a3e,#0d0d0e 55%,#202023);color:var(--ink)}
.sw-red{background:var(--red);color:#fff}
.sw-carbon{background:linear-gradient(120deg,rgba(255,255,255,.14),rgba(255,255,255,0) 45%),repeating-linear-gradient(45deg,#141416 0 6px,#2c2c30 6px 12px);color:var(--ink)}

/* FILM */
.film{padding-block:clamp(56px,8vw,104px);border-top:1px solid var(--line)}
.film-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,360px);gap:clamp(24px,4vw,64px);align-items:center}
.film p{color:var(--soft);max-width:34em}
.film video{width:100%;max-width:360px;aspect-ratio:9/16;background:var(--panel);display:block;justify-self:end}

/* CHAPTERS */
.chap{padding-block:clamp(56px,8vw,104px);border-top:1px solid var(--line)}
.chap-head{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);gap:clamp(24px,4vw,64px);align-items:start}
.num{font:800 clamp(72px,9vw,128px)/.8 var(--display);color:transparent;-webkit-text-stroke:1.5px var(--red-deep);display:block}
.date{font:500 12px/1 var(--mono);letter-spacing:.1em;color:var(--red);text-transform:uppercase;margin-top:18px;display:block}
.chap-head p{margin:0 0 1em;max-width:36em;color:var(--soft)}
.chap-head ul{margin:0;padding:0;list-style:none;display:grid;gap:8px;max-width:36em}
.chap-head li{position:relative;padding-left:18px;font-size:15px}
.chap-head li::before{content:"";position:absolute;left:0;top:9px;width:8px;height:8px;background:var(--red)}
.mosaic{display:grid;gap:clamp(6px,.8vw,10px);margin-top:clamp(28px,4vw,48px);grid-template-columns:repeat(12,1fr)}
.mosaic button{all:unset;cursor:zoom-in;position:relative;overflow:hidden;background:var(--panel);display:block;max-width:100%}
.mosaic button:focus-visible{outline:2px solid var(--red);outline-offset:2px}
.mosaic img{width:100%;height:100%;object-fit:cover;transition:transform .5s ease}
.mosaic button:hover img{transform:scale(1.035)}
.mosaic>.c3{grid-column:span 3;aspect-ratio:3/4}
.mosaic>.c4{grid-column:span 4;aspect-ratio:3/4}
.mosaic>.c6{grid-column:span 6;aspect-ratio:4/3}
.mosaic>.c6t{grid-column:span 6;aspect-ratio:3/4}

/* FINAL */
.final{padding-block:clamp(64px,9vw,120px);border-top:1px solid var(--line);background:linear-gradient(180deg,var(--ground),#141011)}
.final-lede{color:var(--soft);margin:14px 0 0;max-width:36em}
.final-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:clamp(6px,.8vw,10px);margin-top:40px}
.final-grid>button{all:unset;cursor:zoom-in;position:relative;overflow:hidden;background:var(--panel);display:block;aspect-ratio:3/4}
.final-grid>button.big{grid-column:span 2;grid-row:span 2;aspect-ratio:auto}
.final-grid>button.wide{grid-column:span 2;aspect-ratio:auto}
.final-grid img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .5s ease}
.final-grid button:hover img{transform:scale(1.035)}
.final-grid button:focus-visible{outline:2px solid var(--red);outline-offset:2px}
.detail-list{display:grid;grid-template-columns:repeat(3,1fr);margin-top:48px;border-top:1px solid var(--line)}
.detail-list div{padding:22px 22px 0 0;min-width:0}
.detail-list div+div{padding-left:22px;border-left:1px solid var(--line)}
.detail-list h3{font:600 22px/1.1 var(--display);text-transform:uppercase;letter-spacing:.03em;margin:0 0 8px;color:var(--red)}
.detail-list p{margin:0;color:var(--soft);font-size:15px}

.cta{padding-block:clamp(56px,8vw,96px);border-top:1px solid var(--line)}
.cta p{font:700 clamp(32px,4.4vw,56px)/.95 var(--display);text-transform:uppercase;margin:0;max-width:15em;text-wrap:balance}
.cta p span{color:var(--red)}
.cta small{display:block;color:var(--muted);font:400 15px/1.6 var(--body);text-transform:none;margin-top:14px;max-width:34em}
.credit{padding-block:24px 40px;color:var(--muted);font:400 12px/1.5 var(--mono);letter-spacing:.06em}

/* LIGHTBOX */
.lb{position:fixed;inset:0;z-index:50;background:rgba(6,6,7,.95);display:flex;align-items:center;justify-content:center;padding:calc(env(safe-area-inset-top,0px) + 56px) 16px calc(env(safe-area-inset-bottom,0px) + 56px)}
.lb[hidden]{display:none}
.lb img{max-height:100%;max-width:100%;object-fit:contain}
.lb button{all:unset;cursor:pointer;position:absolute;font:500 12px/1 var(--mono);letter-spacing:.14em;text-transform:uppercase;color:var(--ink);padding:14px 16px;background:rgba(22,22,24,.9)}
.lb button:focus-visible{outline:2px solid var(--red)}
.lb .x{top:calc(env(safe-area-inset-top,0px) + 8px);right:8px}
.lb .p{left:8px;top:50%;transform:translateY(-50%)}
.lb .n{right:8px;top:50%;transform:translateY(-50%)}
.lb .cap{position:absolute;left:16px;bottom:calc(env(safe-area-inset-bottom,0px) + 18px);right:16px;text-align:center;font:400 13px/1.4 var(--body);color:var(--muted)}

@media (max-width:860px){
  .hero{grid-template-columns:1fr}
  .hero figure{order:-1}
  .hero figure img{aspect-ratio:1/1}
  .fiche{grid-template-columns:1fr}
  .fiche div{padding-left:0!important;border-left:0!important}
  .fiche div+div{border-top:1px solid var(--line)}
  .chap-head,.film-grid{grid-template-columns:1fr}
  .film video{justify-self:start}
  .mosaic>.c3,.mosaic>.c4{grid-column:span 6}
  .mosaic>.c6,.mosaic>.c6t{grid-column:span 12}
  .final-grid{grid-template-columns:1fr 1fr}
  .final-grid>button.big{grid-column:span 2;grid-row:auto;aspect-ratio:3/4}
  .final-grid>button.wide{aspect-ratio:16/10}
  .detail-list{grid-template-columns:1fr}
  .detail-list div+div{padding-left:0;border-left:0;border-top:1px solid var(--line);margin-top:22px}
  .palette{flex-wrap:wrap}.palette div{flex:1 1 50%}
}
@media (max-width:520px){
  .ba-grid,.ba-note{grid-template-columns:1fr}
  .ba-grid img{aspect-ratio:4/5}
  .fiche{grid-template-columns:1fr}
  .fiche div{padding-left:0!important;border-left:0!important}
  .fiche div+div{border-top:1px solid var(--line)}
}
@media (prefers-reduced-motion:reduce){.mosaic img,.final-grid img{transition:none}}
</style>

<main style="padding-top: 100px">
  <div class="wrap">
    <header class="hero">
      <div>
        <div class="eyebrow">Réalisation · <b>Kit BRABUS</b></div>
        <h1>Mercedes-AMG G63<span class="sub">Version BRABUS</span></h1>
        <p class="lede">Point de départ&nbsp;: un Mercedes-AMG G63 noir, en configuration d'origine. Les pièces du kit BRABUS sont préparées et peintes à l'atelier, puis montées sur le véhicule&nbsp;: élargisseurs d'ailes à sorties latérales, calandre à logo lumineux, capot carbone à prise d'air, spoiler de toit à LED, habillage moteur carbone et nouveau freinage.</p>
      </div>
      <figure>
        <img src="<?= $img ?>/6157.jpg" alt="Le G63 BRABUS terminé, trois-quarts avant devant l'atelier" fetchpriority="high">
        <figcaption>Le résultat · noir laqué, filets rouges, carbone</figcaption>
      </figure>
    </header>

    <dl class="fiche">
      <div><dt>Véhicule</dt><dd>Mercedes-AMG G63</dd></div>
      <div><dt>Préparation</dt><dd>Kit BRABUS</dd></div>
      <div><dt>Métiers</dt><dd>Carrosserie · Peinture</dd></div>
    </dl>

    <section class="ba" id="avant-apres">
      <div class="eyebrow">Avant / après</div>
      <h2>Du G63 de série au G63 BRABUS</h2>
      <div class="ba-grid">
        <figure class="avant"><img src="<?= $img ?>/sm/4061.jpg" alt="Le G63 d'origine, trois-quarts avant, calandre AMG"><span class="tag">Avant</span></figure>
        <figure class="apres"><img src="<?= $img ?>/sm/6157.jpg" alt="Le G63 BRABUS, trois-quarts avant, calandre à logo B et filets rouges"><span class="tag">Après</span></figure>
      </div>
      <div class="ba-note"><span>À l'arrivée&nbsp;: calandre AMG, ailes d'origine, capot lisse.</span><span>À la livraison&nbsp;: calandre BRABUS, ailes élargies, capot carbone à prise d'air.</span></div>
      <div class="palette" aria-label="Matières de la transformation">
        <div class="sw-black"><span>Origine</span>Noir AMG</div>
        <div class="sw-gloss"><span>Kit BRABUS</span>Noir laqué</div>
        <div class="sw-red"><span>BRABUS</span>Filets rouges</div>
        <div class="sw-carbon"><span>BRABUS</span>Carbone</div>
      </div>
    </section>
  </div>

  <section class="film" id="video">
    <div class="wrap film-grid">
      <div>
        <div class="eyebrow">Le chantier en vidéo</div>
        <h2>60 secondes, du départ à la livraison</h2>
        <p>Toutes les étapes de la transformation en une minute&nbsp;: état d'origine, préparation des pièces, peinture, montage du kit et sortie d'atelier.</p>
      </div>
      <video controls playsinline preload="metadata" poster="<?= $img ?>/reel-poster.jpg">
        <source src="<?= get_stylesheet_directory_uri(); ?>/img/reel-g63-brabus.mp4" type="video/mp4">
      </video>
    </div>
  </section>

  <section class="chap" id="origine">
    <div class="wrap">
      <div class="chap-head">
        <div><span class="num">01</span><h2>État d'origine</h2></div>
        <div>
          <p>Le G63 arrive en configuration AMG d'origine&nbsp;: carrosserie noire, calandre AMG à lamelles verticales, ailes de série, jantes noires et étriers rouges. Un tour photo complet est fait à l'arrivée&nbsp;; il sert de référence pour tout le chantier.</p>
        </div>
      </div>
      <div class="mosaic">
        <button class="c6" data-full="<?= $img ?>/4045.jpg" data-cap="Le G63 à son arrivée, trois-quarts avant"><img loading="lazy" src="<?= $img ?>/sm/4045.jpg" alt="G63 d'origine, trois-quarts avant"></button>
        <button class="c3" data-full="<?= $img ?>/4036.jpg" data-cap="Profil d'origine devant l'atelier"><img loading="lazy" src="<?= $img ?>/sm/4036.jpg" alt="Profil d'origine"></button>
        <button class="c3" data-full="<?= $img ?>/4056.jpg" data-cap="Face avant d'origine"><img loading="lazy" src="<?= $img ?>/sm/4056.jpg" alt="Face avant d'origine"></button>
        <button class="c4" data-full="<?= $img ?>/4077.jpg" data-cap="Calandre AMG et optique d'origine"><img loading="lazy" src="<?= $img ?>/sm/4077.jpg" alt="Calandre AMG d'origine"></button>
        <button class="c4" data-full="<?= $img ?>/4069.jpg" data-cap="Arrière et roue de secours d'origine"><img loading="lazy" src="<?= $img ?>/sm/4069.jpg" alt="Arrière d'origine"></button>
        <button class="c4" data-full="<?= $img ?>/4072.jpg" data-cap="Trois-quarts arrière d'origine"><img loading="lazy" src="<?= $img ?>/sm/4072.jpg" alt="Trois-quarts arrière d'origine"></button>
      </div>
    </div>
  </section>

  <section class="chap" id="preparation">
    <div class="wrap">
      <div class="chap-head">
        <div><span class="num">02</span><h2>Préparation des pièces</h2></div>
        <div>
          <p>Les pièces du kit arrivent brutes. Chacune est montée sur tréteaux, contrôlée, poncée et apprêtée avant la peinture. Les ajustages se font à ce stade, pièce par pièce, pour que tout tombe juste au montage.</p>
          <ul>
            <li>Contrôle et repérage de chaque pièce du kit</li>
            <li>Ponçage et apprêt</li>
            <li>Ajustage des supports, ouïes et platines</li>
          </ul>
        </div>
      </div>
      <div class="mosaic">
        <button class="c4" data-full="<?= $img ?>/3962.jpg" data-cap="Pièces du kit à l'état brut"><img loading="lazy" src="<?= $img ?>/sm/3962.jpg" alt="Pièces brutes du kit"></button>
        <button class="c4" data-full="<?= $img ?>/3966.jpg" data-cap="Mise en place sur tréteaux"><img loading="lazy" src="<?= $img ?>/sm/3966.jpg" alt="Pièces sur tréteaux"></button>
        <button class="c4" data-full="<?= $img ?>/3969.jpg" data-cap="Supports et platines avant apprêt"><img loading="lazy" src="<?= $img ?>/sm/3969.jpg" alt="Supports et platines"></button>
        <button class="c3" data-full="<?= $img ?>/3975.jpg" data-cap="Platine de sortie latérale apprêtée"><img loading="lazy" src="<?= $img ?>/sm/3975.jpg" alt="Platine apprêtée"></button>
        <button class="c3" data-full="<?= $img ?>/3979.jpg" data-cap="Encadrement poncé"><img loading="lazy" src="<?= $img ?>/sm/3979.jpg" alt="Encadrement poncé"></button>
        <button class="c3" data-full="<?= $img ?>/3984.jpg" data-cap="Pièces longues en préparation"><img loading="lazy" src="<?= $img ?>/sm/3984.jpg" alt="Pièces longues"></button>
        <button class="c3" data-full="<?= $img ?>/3987.jpg" data-cap="Lot de pièces prêt pour la cabine"><img loading="lazy" src="<?= $img ?>/sm/3987.jpg" alt="Lot de pièces prêt"></button>
      </div>
    </div>
  </section>

  <section class="chap" id="peinture">
    <div class="wrap">
      <div class="chap-head">
        <div><span class="num">03</span><h2>Peinture</h2></div>
        <div>
          <p>Les pièces passent en cabine et sortent en noir laqué, assorti à la carrosserie du G63. Les éléments carbone sont vernis pour garder la trame visible, comme le couvre-roue de secours marqué BRABUS.</p>
          <ul>
            <li>Laque noire sur élargisseurs, pare-chocs et encadrements</li>
            <li>Vernis sur les pièces carbone</li>
            <li>Séchage et contrôle avant montage</li>
          </ul>
        </div>
      </div>
      <div class="mosaic">
        <button class="c6t" data-full="<?= $img ?>/DIQP6273.jpg" data-cap="Pièces en cabine de peinture"><img loading="lazy" src="<?= $img ?>/sm/DIQP6273.jpg" alt="Pièces en cabine"></button>
        <button class="c6t" data-full="<?= $img ?>/PBBR7096.jpg" data-cap="Couvre-roue de secours carbone BRABUS"><img loading="lazy" src="<?= $img ?>/sm/PBBR7096.jpg" alt="Couvre-roue carbone BRABUS"></button>
        <button class="c4" data-full="<?= $img ?>/MVEU7350.jpg" data-cap="Pare-chocs en cabine"><img loading="lazy" src="<?= $img ?>/sm/MVEU7350.jpg" alt="Pare-chocs en cabine"></button>
        <button class="c4" data-full="<?= $img ?>/KWLY1858.jpg" data-cap="Élargisseur d'aile laqué noir"><img loading="lazy" src="<?= $img ?>/sm/KWLY1858.jpg" alt="Élargisseur laqué"></button>
        <button class="c4" data-full="<?= $img ?>/MAOS2294.jpg" data-cap="Pièce laquée au séchage"><img loading="lazy" src="<?= $img ?>/sm/MAOS2294.jpg" alt="Pièce laquée"></button>
        <button class="c3" data-full="<?= $img ?>/SBYI7742.jpg" data-cap="Entourages d'optiques laqués"><img loading="lazy" src="<?= $img ?>/sm/SBYI7742.jpg" alt="Entourages d'optiques"></button>
        <button class="c3" data-full="<?= $img ?>/PQXF3084.jpg" data-cap="Pièces au séchage"><img loading="lazy" src="<?= $img ?>/sm/PQXF3084.jpg" alt="Pièces au séchage"></button>
        <button class="c3" data-full="<?= $img ?>/KSVH0170.jpg" data-cap="Pièces prêtes pour le montage"><img loading="lazy" src="<?= $img ?>/sm/KSVH0170.jpg" alt="Pièces prêtes"></button>
        <button class="c3" data-full="<?= $img ?>/JZDR6332.jpg" data-cap="Encadrement de calandre laqué"><img loading="lazy" src="<?= $img ?>/sm/JZDR6332.jpg" alt="Encadrement de calandre"></button>
      </div>
    </div>
  </section>

  <section class="chap" id="assemblage">
    <div class="wrap">
      <div class="chap-head">
        <div><span class="num">04</span><h2>Assemblage du kit</h2></div>
        <div>
          <p>Le G63 passe sur le pont. La face avant reçoit la calandre BRABUS avec son logo lumineux et ses filets rouges. Les élargisseurs d'ailes sont montés avec leurs ouïes et les sorties d'échappement latérales, ajustés au millimètre sous adhésif de protection. Le spoiler de toit carbone à LED vient fermer la ligne.</p>
          <ul>
            <li>Calandre BRABUS, logo B lumineux et filets rouges</li>
            <li>Élargisseurs d'ailes, ouïes et sorties latérales</li>
            <li>Nouvelles jantes et pare-chocs avant</li>
            <li>Spoiler de toit carbone à LED</li>
          </ul>
        </div>
      </div>
      <div class="mosaic">
        <button class="c4" data-full="<?= $img ?>/5520.jpg" data-cap="Calandre à filets rouges en place"><img loading="lazy" src="<?= $img ?>/sm/5520.jpg" alt="Calandre à filets rouges"></button>
        <button class="c4" data-full="<?= $img ?>/5893.jpg" data-cap="Logo BRABUS lumineux"><img loading="lazy" src="<?= $img ?>/sm/5893.jpg" alt="Logo BRABUS lumineux"></button>
        <button class="c4" data-full="<?= $img ?>/5526.jpg" data-cap="Grille de pare-chocs"><img loading="lazy" src="<?= $img ?>/sm/5526.jpg" alt="Grille de pare-chocs"></button>
        <button class="c6" data-full="<?= $img ?>/5884.jpg" data-cap="Le G63 sur le pont, nouvelles jantes"><img loading="lazy" src="<?= $img ?>/sm/5884.jpg" alt="G63 sur le pont"></button>
        <button class="c3" data-full="<?= $img ?>/5984.jpg" data-cap="Élargisseur d'aile avant monté"><img loading="lazy" src="<?= $img ?>/sm/5984.jpg" alt="Élargisseur avant"></button>
        <button class="c3" data-full="<?= $img ?>/5995.jpg" data-cap="Ouïe et sortie d'échappement latérale"><img loading="lazy" src="<?= $img ?>/sm/5995.jpg" alt="Sortie latérale"></button>
        <button class="c3" data-full="<?= $img ?>/5998.jpg" data-cap="Ajustage sous adhésif de protection"><img loading="lazy" src="<?= $img ?>/sm/5998.jpg" alt="Ajustage sous adhésif"></button>
        <button class="c3" data-full="<?= $img ?>/6001.jpg" data-cap="Ouïe à filet rouge et plaque BRABUS"><img loading="lazy" src="<?= $img ?>/sm/6001.jpg" alt="Ouïe à filet rouge"></button>
        <button class="c3" data-full="<?= $img ?>/6005.jpg" data-cap="Pare-chocs avant et optique"><img loading="lazy" src="<?= $img ?>/sm/6005.jpg" alt="Pare-chocs avant"></button>
        <button class="c3" data-full="<?= $img ?>/6012.jpg" data-cap="Élargisseur arrière et feu"><img loading="lazy" src="<?= $img ?>/sm/6012.jpg" alt="Élargisseur arrière"></button>
        <button class="c6t" data-full="<?= $img ?>/5975.jpg" data-cap="Spoiler de toit carbone à LED"><img loading="lazy" src="<?= $img ?>/sm/5975.jpg" alt="Spoiler de toit"></button>
        <button class="c6t" data-full="<?= $img ?>/6026.jpg" data-cap="Carrosserie assemblée à l'atelier"><img loading="lazy" src="<?= $img ?>/sm/6026.jpg" alt="Carrosserie assemblée"></button>
      </div>
    </div>
  </section>

  <section class="chap" id="moteur">
    <div class="wrap">
      <div class="chap-head">
        <div><span class="num">05</span><h2>Moteur et freinage</h2></div>
        <div>
          <p>Le couvre-moteur AMG d'origine est habillé de carbone&nbsp;: les plaques sont collées et maintenues sous serre-joints jusqu'au séchage, puis la pièce reçoit le logo BRABUS. Le freinage d'origine est remplacé par un ensemble à disques surdimensionnés et étriers rouges.</p>
          <ul>
            <li>Habillage carbone du couvre-moteur</li>
            <li>Collage sous serre-joints et finition</li>
            <li>Disques surdimensionnés et étriers rouges</li>
          </ul>
        </div>
      </div>
      <div class="mosaic">
        <button class="c3" data-full="<?= $img ?>/6077.jpg" data-cap="Couvre-moteur AMG d'origine"><img loading="lazy" src="<?= $img ?>/sm/6077.jpg" alt="Couvre-moteur d'origine"></button>
        <button class="c3" data-full="<?= $img ?>/6081.jpg" data-cap="Première plaque carbone posée"><img loading="lazy" src="<?= $img ?>/sm/6081.jpg" alt="Plaque carbone posée"></button>
        <button class="c3" data-full="<?= $img ?>/6085.jpg" data-cap="Collage sous serre-joints"><img loading="lazy" src="<?= $img ?>/sm/6085.jpg" alt="Collage sous serre-joints"></button>
        <button class="c3" data-full="<?= $img ?>/6101.jpg" data-cap="Couvre-moteur habillé carbone"><img loading="lazy" src="<?= $img ?>/sm/6101.jpg" alt="Couvre-moteur carbone"></button>
        <button class="c4" data-full="<?= $img ?>/6032.jpg" data-cap="Freinage d'origine déposé"><img loading="lazy" src="<?= $img ?>/sm/6032.jpg" alt="Freinage d'origine"></button>
        <button class="c4" data-full="<?= $img ?>/6109.jpg" data-cap="Disque surdimensionné et étrier rouge"><img loading="lazy" src="<?= $img ?>/sm/6109.jpg" alt="Nouveau freinage"></button>
        <button class="c4" data-full="<?= $img ?>/6111.jpg" data-cap="Nouveau freinage monté"><img loading="lazy" src="<?= $img ?>/sm/6111.jpg" alt="Freinage monté"></button>
        <button class="c6" data-full="<?= $img ?>/6253.jpg" data-cap="Compartiment moteur signé BRABUS"><img loading="lazy" src="<?= $img ?>/sm/6253.jpg" alt="Compartiment moteur BRABUS"></button>
        <button class="c6t" data-full="<?= $img ?>/6250.jpg" data-cap="Couvre-moteur carbone en place"><img loading="lazy" src="<?= $img ?>/sm/6250.jpg" alt="Couvre-moteur en place"></button>
      </div>
    </div>
  </section>

  <section class="chap" id="finitions">
    <div class="wrap">
      <div class="chap-head">
        <div><span class="num">06</span><h2>Finitions</h2></div>
        <div>
          <p>Avant la livraison, le G63 est entièrement lavé et contrôlé&nbsp;: jeux de carrosserie, fixations, éclairage du logo et du spoiler de toit.</p>
        </div>
      </div>
      <div class="mosaic">
        <button class="c6t" data-full="<?= $img ?>/6117.jpg" data-cap="Lavage complet avant livraison"><img loading="lazy" src="<?= $img ?>/sm/6117.jpg" alt="Lavage avant livraison"></button>
        <button class="c6t" data-full="<?= $img ?>/6120.jpg" data-cap="Contrôle final à l'atelier"><img loading="lazy" src="<?= $img ?>/sm/6120.jpg" alt="Contrôle final"></button>
      </div>
    </div>
  </section>

  <section class="final" id="resultat">
    <div class="wrap">
      <div class="eyebrow">Le résultat</div>
      <h2>Sortie d'atelier</h2>
      <p class="final-lede">Le G63 BRABUS terminé, photographié devant l'atelier.</p>
      <div class="final-grid">
        <button class="big" data-full="<?= $img ?>/6147.jpg" data-cap="Face avant BRABUS"><img loading="lazy" src="<?= $img ?>/6147.jpg" alt="Face avant BRABUS"></button>
        <button data-full="<?= $img ?>/6205.jpg" data-cap="Capot carbone et calandre à logo B"><img loading="lazy" src="<?= $img ?>/sm/6205.jpg" alt="Capot carbone et calandre"></button>
        <button data-full="<?= $img ?>/6153.jpg" data-cap="Trois-quarts avant, carrure élargie"><img loading="lazy" src="<?= $img ?>/sm/6153.jpg" alt="Trois-quarts avant"></button>
        <button data-full="<?= $img ?>/6181.jpg" data-cap="Ouïe et sortie latérale"><img loading="lazy" src="<?= $img ?>/sm/6181.jpg" alt="Ouïe et sortie latérale"></button>
        <button data-full="<?= $img ?>/6164.jpg" data-cap="Élargisseur avant et marchepied"><img loading="lazy" src="<?= $img ?>/sm/6164.jpg" alt="Élargisseur avant"></button>
        <button class="wide" data-full="<?= $img ?>/6127.jpg" data-cap="Profil devant l'atelier"><img loading="lazy" src="<?= $img ?>/sm/6127.jpg" alt="Profil devant l'atelier"></button>
        <button data-full="<?= $img ?>/6131.jpg" data-cap="Trois-quarts arrière"><img loading="lazy" src="<?= $img ?>/sm/6131.jpg" alt="Trois-quarts arrière"></button>
        <button data-full="<?= $img ?>/6172.jpg" data-cap="Arrière et spoiler de toit"><img loading="lazy" src="<?= $img ?>/sm/6172.jpg" alt="Arrière"></button>
        <button data-full="<?= $img ?>/6188.jpg" data-cap="Spoiler de toit carbone BRABUS"><img loading="lazy" src="<?= $img ?>/sm/6188.jpg" alt="Spoiler de toit"></button>
        <button data-full="<?= $img ?>/6264.jpg" data-cap="Couvre-roue carbone BRABUS"><img loading="lazy" src="<?= $img ?>/sm/6264.jpg" alt="Couvre-roue carbone"></button>
        <button data-full="<?= $img ?>/6196.jpg" data-cap="Trois-quarts avant, lumière naturelle"><img loading="lazy" src="<?= $img ?>/sm/6196.jpg" alt="Trois-quarts avant"></button>
        <button data-full="<?= $img ?>/6258.jpg" data-cap="Aile avant, jante et étrier rouge"><img loading="lazy" src="<?= $img ?>/sm/6258.jpg" alt="Aile avant"></button>
      </div>
      <div class="detail-list">
        <div><h3>Carrosserie</h3><p>Élargisseurs d'ailes à ouïes et sorties latérales, pare-chocs avant, spoiler de toit carbone à LED.</p></div>
        <div><h3>Face avant</h3><p>Calandre BRABUS à logo B lumineux et filets rouges, capot carbone à prise d'air.</p></div>
        <div><h3>Mécanique</h3><p>Couvre-moteur habillé carbone, freinage à disques surdimensionnés et étriers rouges.</p></div>
      </div>
    </div>
  </section>

  <div class="wrap">
    <div class="cta">
      <p>Un projet de <span>préparation</span>&nbsp;?<small>Kits carrosserie, peinture, carbone, sellerie&nbsp;: chaque véhicule est traité de A à Z dans notre atelier. Contactez-nous pour en parler.</small></p>
    </div>
    <div class="credit">Photos et vidéo prises en atelier pendant le chantier · Mercedes-AMG et G63 sont des marques de Mercedes-Benz · BRABUS est une marque de son propriétaire.</div>
  </div>
</main>

<div class="lb" id="lb" hidden role="dialog" aria-modal="true" aria-label="Photo agrandie">
  <img id="lb-img" alt="">
  <button class="x" id="lb-x">Fermer</button>
  <button class="p" id="lb-p" aria-label="Photo précédente">←</button>
  <button class="n" id="lb-n" aria-label="Photo suivante">→</button>
  <div class="cap" id="lb-cap"></div>
</div>

<script>
(function(){
  var items=[].slice.call(document.querySelectorAll('button[data-full]'));
  var lb=document.getElementById('lb'),img=document.getElementById('lb-img'),cap=document.getElementById('lb-cap'),i=0,last=null;
  function show(k){i=(k+items.length)%items.length;var b=items[i];img.src=b.dataset.full;img.alt=b.querySelector('img').alt;cap.textContent=b.dataset.cap+'  ·  '+(i+1)+' / '+items.length;}
  function open(k){last=document.activeElement;show(k);lb.hidden=false;document.body.style.overflow='hidden';document.getElementById('lb-x').focus();}
  function close(){lb.hidden=true;document.body.style.overflow='';if(last)last.focus();}
  items.forEach(function(b,k){b.addEventListener('click',function(){open(k)})});
  document.getElementById('lb-x').onclick=close;
  document.getElementById('lb-p').onclick=function(){show(i-1)};
  document.getElementById('lb-n').onclick=function(){show(i+1)};
  lb.addEventListener('click',function(e){if(e.target===lb)close()});
  document.addEventListener('keydown',function(e){if(lb.hidden)return;if(e.key==='Escape')close();if(e.key==='ArrowLeft')show(i-1);if(e.key==='ArrowRight')show(i+1);});
})();
</script>



<?php
get_footer();
