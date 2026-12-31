<?php
/**
 * The whole screen. One page, passive presentation — no navigation, no
 * buttons, no interaction of any kind (brief §11). Meant to run unattended
 * for days on a lobby TV, so every external fetch happens server-side
 * (functions.php) and there is no CORS/CSP wall to work around.
 *
 * v7 — "Otzma Signage" (brief of 9.9.2026): a four-card dashboard over a
 * full-width Ynet ticker. This deliberately reverses the v5 brief's "not a
 * dashboard" rule; see the note at the top of style.css.
 *
 * v7.1 follows the client mockup (mockups/v7-client-mockup.png), which arrived
 * after the first pass and corrected two things the written brief got backwards:
 * the logo belongs on the RIGHT with the clock on the LEFT (§3 says the
 * opposite in words, but the mockup is RTL-correct), and the cards read right
 * to left.
 *
 * v7.2 (Aviv's sketch, mockups/v7-2-layout-sketch.png): the Ynet card is gone —
 * the ticker along the bottom already carries Ynet, so a whole card of it was
 * the same feed twice. What is left moves to two side columns with the middle
 * deliberately empty, so the background footage is a real part of the screen
 * rather than something buried under four panels.
 *
 * Architecture (brief §19): this file holds only the per-building config
 * ($lobby) and the zone composition. Every panel is an independent widget
 * under template-parts/widgets/, and the two news cards share one body
 * partial (template-parts/parts/feed-card.php) rather than duplicating it.
 * Swapping a panel for a given building = editing one line of $lobby.
 */

$lobby = array(
	'company'  => 'עוצמה · ניהול ואחזקת מבנים',
	'building' => 'נחל חבר 16-18',
	'city'     => 'באר שבע',
	// 'classic' (the design signed off through v8.8) or 'contrast' (the
	// separated-surfaces variant at the foot of style.css). One word here
	// switches the whole screen and nothing else has to move.
	'design'   => 'classic',
	// Hebcal city key — see lobby_screens_shabbat_cities()
	'shabbat_city' => 'beersheva',
	// the mockup sets the greeting on two lines rather than using the brief's
	// optional one-line motto
	'welcome'  => 'ברוכים הבאים',
	'motto'    => 'לבניין שלנו',

	/*
	 * BACKGROUND MUSIC (v10.0). Aviv's call. I argued against putting sound in
	 * the page — the screen reloads itself every 15 minutes and a track played
	 * from here would restart on every one of them — and he asked for it
	 * anyway, so the restart is solved rather than used as a reason to refuse.
	 * See the music block in the script below.
	 *
	 * The licensing is Aviv's, separately: music in a managed building's lobby
	 * is a public performance and wants ACUM and the Federation, or a library
	 * whose licence already covers public playback.
	 *
	 * THE FILE IS NOT IN THE REPO and I did not choose one — the track is a
	 * licensing decision, not a technical one. Drop an audio file at the path
	 * below and it plays; with nothing there the page emits no <audio> at all,
	 * so the screen never requests a file that does not exist.
	 */
	'music'    => array(
		'file'   => 'assets/audio/lobby-loop.m4a',
		'volume' => 0.35,
	),

	/*
	 * v9.9 — the building's house rules, from the poster עוצמה printed
	 * ("שכנים יקרים", 29.12.2026). The four placeholder notices this replaces
	 * were sample text from the first day and their dates were months past.
	 *
	 * NO DATES AND NO ICONS, both on purpose. These are standing rules rather
	 * than events, so a date would say the rule expires; and Aviv asked for
	 * the text alone. The panel draws each only when one is given.
	 *
	 * The text is the poster's, joined from its two printed lines per item
	 * into one sentence. The only reconstruction is the quiet hours: the PDF's
	 * right-to-left extraction put the digits in front of the words.
	 */
	'notices'  => array(
		array(
			'title'  => 'עישון בבניין',
			'detail' => 'אין לעשן בשטח הלובי, המדרגות והמעלית. הקפידו על כך!',
		),
		array(
			'title'  => 'פינוי אשפה',
			'detail' => 'את הזבל יש לזרוק בפח המיועד בלבד! כך נוכל להנות מסביבה נקיה.',
		),
		array(
			'title'  => 'הסדרי חניה',
			'detail' => 'חנו את רכבכם בחניה בצורה מסודרת כך שהמעבר יהיה נוח לכולם.',
		),
		array(
			'title'  => 'שימוש במעלית',
			'detail' => 'אין להחזיק את המעלית שלא לצורך, ישנם שכנים אחרים שממתינים לה.',
		),
		array(
			'title'  => 'בטיחות בחלונות',
			'detail' => 'נא לא להשליך חפצים/לכלוך מהחלון, הדבר מסוכן מאוד.',
		),
		array(
			'title'  => 'בעלי כלבים',
			'detail' => 'הכלב הוא ידידנו הטוב, לכן נקפיד להרים את צרכיו ולהשליך לפח.',
		),
		array(
			'title'  => 'שעות מנוחה',
			'detail' => 'שימרו על השקט בין השעות 14:00-16:00.',
		),
	),

	// The seed of the future per-building widget config (show/hide/order).
	// 'lead' is the full-height column on the reading side; 'stack' is the
	// shorter column on the far side, top to bottom. The empty middle between
	// them is the point of the layout, not a gap left over from it.
	// v8.2.1 — Aviv struck the whole left column: the ONE card and the Shabbat
	// card both come off. The screen is now the header rail, one announcements
	// card, and the Ynet ticker.
	//
	// The widgets themselves are untouched and still in template-parts/widgets/
	// (sports-panel.php, shabbat-panel.php, and the Shabbat countdown in
	// functions.php with it). Putting either back is this one line, which is
	// the whole point of composing the screen here — not a rebuild.
	'zones'    => array(
		'lead'  => array( 'residents-panel' ),
		// v8.6 — the slot above the Shabbat card is filled, exactly as the
		// architecture promised: one word in this array, no other change. The
		// ONE card and its feed parser have been here since v7 and were only
		// ever unlisted.
		'stack' => array( 'sports-panel', 'shabbat-panel' ),
	),
);

$theme_uri = get_stylesheet_directory_uri();
?>
<!doctype html>
<?php
/* Design variant switch. $lobby['design'] is the building's own setting and
 * 'classic' is the default, so the original design is what ships unless
 * somebody asks for otherwise. ?theme= overrides it for PREVIEW only — it is
 * read, never stored, and changes nothing but which stylesheet rules apply,
 * which is how the two designs can be rendered side by side for comparison.
 * Whitelisted rather than echoed, so the attribute can only ever be one of
 * two known values. */
$designs = array( 'classic', 'contrast' );
$design  = $lobby['design'] ?? 'classic';
if ( isset( $_GET['theme'] ) && in_array( $_GET['theme'], $designs, true ) ) {
	$design = $_GET['theme'];
}
?>
<html <?php language_attributes(); ?> data-theme="<?php echo esc_attr( $design ); ?>">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php /* Not bloginfo('name'): a fresh Playground install is called "My WordPress
         Website", and that string was reaching the published snapshot as the
         browser-tab title. The building's own identity is the right title and
         it already lives in $lobby. */ ?>
<title><?php echo esc_html( $lobby['company'] . ' · ' . $lobby['building'] ); ?></title>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <linearGradient id="sunGrad" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#e8d9a8"/><stop offset="100%" stop-color="#B9A87E"/>
    </linearGradient>
    <linearGradient id="cloudGrad" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="#e3e2dd"/><stop offset="100%" stop-color="#b0afa8"/>
    </linearGradient>
    <linearGradient id="rainGrad" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="#c0bdb2"/><stop offset="100%" stop-color="#94908a"/>
    </linearGradient>
    <symbol id="wxSun" viewBox="0 0 40 40">
      <circle cx="20" cy="20" r="10" fill="url(#sunGrad)"/>
      <g stroke="url(#sunGrad)" stroke-width="2.2" stroke-linecap="round">
        <path d="M20 3v4M20 33v4M37 20h-4M7 20H3M32 8l-2.8 2.8M10.8 29.2 8 32M32 32l-2.8-2.8M10.8 10.8 8 8"/>
      </g>
    </symbol>
    <symbol id="wxCloud" viewBox="0 0 40 40">
      <circle cx="24" cy="17" r="8.5" fill="url(#cloudGrad)"/>
      <circle cx="14" cy="20" r="7" fill="url(#cloudGrad)"/>
      <rect x="7" y="19" width="26" height="10" rx="5" fill="url(#cloudGrad)"/>
    </symbol>
    <symbol id="wxRain" viewBox="0 0 40 40">
      <circle cx="24" cy="13" r="7" fill="url(#cloudGrad)"/>
      <circle cx="14" cy="16" r="6" fill="url(#cloudGrad)"/>
      <rect x="7" y="15" width="26" height="9" rx="4.5" fill="url(#cloudGrad)"/>
      <g stroke="url(#rainGrad)" stroke-width="2" stroke-linecap="round">
        <path d="M14 28v5M22 28v5M30 28v5"/>
      </g>
    </symbol>
  </defs>
</svg>

<div class="fit" id="fitCanvas">
  <!-- ambient background, built from the client's own brand material
       instead of stock footage: their charcoal, their champagne gold, and
       the topographic contour field lifted from their printed signage.
       Nothing here is licensed from a third party, nothing gets upscaled
       badly, and the luminance is fully under our control — which is what
       finally lets the cards be properly transparent (see style.css). -->
  <div class="bg-base"></div>
  <img class="bg-contours bg-contours-a" src="<?php echo esc_url( lobby_screens_asset( 'assets/images/otzma-contours.png' ) ); ?>" alt="">
  <img class="bg-contours bg-contours-b" src="<?php echo esc_url( lobby_screens_asset( 'assets/images/otzma-contours.png' ) ); ?>" alt="">
  <img class="bg-watermark" src="<?php echo esc_url( lobby_screens_asset( 'assets/images/otzma-mark.png' ) ); ?>" alt="">
  <div class="bg-scrim"></div>

  <div class="frame" dir="rtl" lang="he">

    <!-- v8.1 — the header rail.
         Until now this was two groups pinned to the two edges: logo + greeting
         on the right, clock on the left, and roughly 990px of nothing between
         them. That emptiness was deliberate in v7.2 — a video played behind the
         header and the gap was the window you saw it through. v8 removed the
         clip, and what had been a window became a hole.

         So the header's own content is redistributed across the full width as
         cells sharing two horizontal bands (see .hdr-cell in style.css).

         v8.1.1 — Aviv cut the building-name cell and asked for everything left
         to be bigger. Both halves of that are one decision: four cells instead
         of five frees ~260px of width, which is what pays for the type going up
         roughly a third. The screen is read standing in a lobby, from metres
         away, with nobody to lean in — the 19px second lines were decoration at
         that distance. The city moved onto the weather line, since it left the
         screen with the building cell and the temperature needs it.

         RTL: the first child lands on the right, so the logo still holds the
         reading side and the clock still holds the far side, exactly as the
         client mockup stages them. -->
    <header class="zone-top">

      <div class="hdr-cell hdr-brand reveal"><?php get_template_part( 'template-parts/widgets/brand' ); ?></div>

      <div class="hdr-rule" aria-hidden="true"></div>

      <div class="hdr-cell hdr-greet reveal"><?php get_template_part( 'template-parts/widgets/welcome', null, array(
        'title' => $lobby['welcome'],
        'sub'   => $lobby['motto'],
      ) ); ?></div>

      <div class="hdr-rule" aria-hidden="true"></div>

      <?php $geo = lobby_screens_weather_coords(); ?>
      <div class="hdr-cell hdr-wx reveal"
           data-lat="<?php echo esc_attr( $geo['lat'] ); ?>"
           data-lon="<?php echo esc_attr( $geo['lon'] ); ?>"
           data-tz="<?php echo esc_attr( $geo['tz'] ); ?>"
           data-city="<?php echo esc_attr( $lobby['city'] ); ?>"><?php get_template_part( 'template-parts/widgets/weather-now', null, array(
        'city' => $lobby['city'],
      ) ); ?></div>

      <div class="hdr-rule" aria-hidden="true"></div>

      <div class="hdr-cell hdr-time reveal"><?php get_template_part( 'template-parts/widgets/clock' ); ?></div>

    </header>

    <?php
    // Two layouts, chosen by whether a stack is configured — not three tracks
    // with empty ones claiming width. With a stack: notices right, stack left,
    // a 30px channel between (.is-pair). Without: the notices card alone on
    // its half (.is-single). The notices card is 906px either way and does not
    // move between the two.
    $has_stack = ! empty( $lobby['zones']['stack'] );
    ?>
    <main class="zone-grid <?php echo $has_stack ? 'is-pair' : 'is-single'; ?>">
      <?php foreach ( $lobby['zones']['lead'] as $panel ) : ?>
        <?php get_template_part( 'template-parts/widgets/' . $panel, null, $lobby ); ?>
      <?php endforeach; ?>

      <?php if ( $has_stack ) : ?>
        <div class="zone-stack">
          <?php foreach ( $lobby['zones']['stack'] as $panel ) : ?>
            <?php get_template_part( 'template-parts/widgets/' . $panel, null, $lobby ); ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </main>

    <footer class="zone-ticker">
      <?php get_template_part( 'template-parts/widgets/ticker' ); ?>
    </footer>

  </div>

  <!-- brief §18: when the feeds can't be reached the screen keeps showing the
       last good render; this is the only hint that anything is stale. -->
  <div class="stale-badge" id="staleBadge">הנתונים מתעדכנים…</div>

  <?php
  /* Emitted only when the file is actually there: an <audio> pointing at a
     missing track would have the screen fetch a 404 on every reload, forever,
     and leave a broken element in the DOM for anyone debugging later. */
  $music      = $lobby['music'] ?? array();
  $music_rel  = $music['file'] ?? '';
  $music_abs  = $music_rel ? get_stylesheet_directory() . '/' . ltrim( $music_rel, '/' ) : '';
  if ( $music_rel && file_exists( $music_abs ) ) : ?>
  <audio id="lobbyMusic" loop preload="auto"
         src="<?php echo esc_url( lobby_screens_asset( $music_rel ) ); ?>"
         data-volume="<?php echo esc_attr( (float) ( $music['volume'] ?? 0.35 ) ); ?>"></audio>
  <?php endif; ?>
</div><!-- /.fit -->

<script>
/* ---- weather fallback ----
   The temperature is server-rendered (lobby_screens_get_current_weather), and
   that is the path a real WordPress install takes — this block then does
   nothing, because the cell is already full.

   The public demo is a different animal: it is rebuilt by a GitHub Actions
   runner, and Open-Meteo is the one source that does not answer from there.
   Ynet, ONE and Hebcal all render from CI over the same transport and the same
   8s timeout, so it is specific to that host; a rate limit on GitHub's shared
   egress IPs is the likeliest explanation, but it is NOT proven. Rather than
   guess at the cause, the page tops the cell up itself — Open-Meteo is one of
   the three sources that sends CORS (measured against the Pages origin), so
   this is the one feed that can be fetched client-side at all. It also keeps
   the temperature current between the 15-minute rebuilds.

   If this fails too, the cell stays empty and removes itself along with its
   separator (.hdr-cell:empty) — no error text on a lobby wall, brief §18. */
(function(){
  var cell = document.querySelector('.hdr-wx');
  if (!cell) return;

  var url = 'https://api.open-meteo.com/v1/forecast'
          + '?latitude='  + encodeURIComponent(cell.dataset.lat)
          + '&longitude=' + encodeURIComponent(cell.dataset.lon)
          + '&current_weather=true'
          + '&timezone='  + encodeURIComponent(cell.dataset.tz);

  /* v9.5 — this used to bail out when the cell was already full, which made it
     a fallback only. On the published screen the cell is never already full
     (Open-Meteo is the one source that does not answer the build server), but
     a temperature is a reading, not a headline: served from a WordPress
     install it was as old as the page. It now repaints on a timer from the
     same request, so what is on the wall is the current hour's weather rather
     than the hour the page was built. */
  function paint(){
  fetch(url, {cache:'no-store'})
    .then(function(r){ return r.ok ? r.json() : null; })
    .then(function(d){
      var now = d && d.current_weather;
      if (!now) return;
      /* mirrors lobby_screens_weather_icon_kind() — keep the two in step */
      var code = Number(now.weathercode), kind = 'cloud';
      if (code === 0 || code === 1) { kind = 'sun'; }
      else if ([61,63,65,80,81,82,95].indexOf(code) !== -1) { kind = 'rain'; }
      var words = {sun:'בהיר', cloud:'מעונן', rain:'גשום'};
      var temp  = Math.round(Number(now.temperature));
      if (!isFinite(temp)) return;
      /* the spans go in empty and their text is set below, so the only values
         interpolated into markup here are ones this file wrote itself */
      var city = cell.dataset.city ? '<span class="w-wx-now-city"></span>' : '';
      cell.innerHTML =
        '<div class="w-wx-now">'
      +   '<div class="w-wx-now-main">'
      +     '<svg class="w-wx-now-icon"><use href="#wx'
      +       kind.charAt(0).toUpperCase() + kind.slice(1) + '"></use></svg>'
      +     '<span class="w-wx-now-temp num"><span class="t"></span>'
      +       '<span class="num-x">\u00B0</span></span>'
      +   '</div>'
      +   '<div class="w-wx-now-cond">' + city + '<span>' + words[kind] + '</span></div>'
      + '</div>';
      cell.querySelector('.w-wx-now-temp .t').textContent = temp;
      if (cell.dataset.city) {
        cell.querySelector('.w-wx-now-city').textContent = cell.dataset.city;
      }
    })
    .catch(function(){ /* leave whatever is on screen alone */ });
  }
  paint();
  setInterval(paint, 10*60*1000);
})();

/* ---- fit-to-screen ----
   Scale the fixed 1920x1080 canvas to the window so the whole frame is
   visible on any monitor or TV (letterboxed when the aspect differs).
   This is what makes the design responsive without a second layout. */
function fitScreen(){
  var s=Math.min(window.innerWidth/1920, window.innerHeight/1080);
  document.getElementById('fitCanvas').style.transform=
    'translate(-50%,-50%) scale('+s+')';
}
window.addEventListener('resize',fitScreen);
fitScreen();

/* ---- Shabbat countdown ----
   Hebcal hands us offset-aware timestamps, so Date parses them against the
   screen's own clock and the arithmetic stays correct wherever the screen sits.
   Three states, because a countdown that runs past zero is worse than none:
     before candle lighting  -> time remaining
     between candles+havdalah -> the greeting ("שבת שלום ומבורך")
     after havdalah           -> hold, the 15-minute reload brings next week
   Updates on the minute; seconds would draw the eye for no reason at this
   distance, and the brief asks for calm movement only. */
(function(){
  var el=document.querySelector('.w-shabbat-count');
  if(!el) return;
  var candle=new Date(el.dataset.candle);
  var havdalah=el.dataset.havdalah ? new Date(el.dataset.havdalah) : null;
  if(isNaN(candle)) return;
  var labelEl=el.querySelector('.w-shabbat-count-label');
  var valEl=el.querySelector('.w-shabbat-count-val');

  function plural(n,one,many){ return n===1 ? one : n+' '+many; }
  /* Hebrew joins the last pair with vav. It takes a hyphen before a numeral
     ("יומיים ו-8 שעות") but not before a word ("שעה ודקה") — joining with a
     fixed " ו-" produced "שעה ו-דקה". */
  function joinHe(parts){
    if(parts.length<2) return parts[0]||'';
    var tail=parts[parts.length-1];
    var vav=/^\d/.test(tail) ? ' ו-' : ' ו';
    return parts.slice(0,-1).join(', ')+vav+tail;
  }

  function render(){
    var now=new Date();
    if(havdalah && now>=candle && now<havdalah){
      el.classList.add('is-in');
      labelEl.textContent='';
      valEl.textContent=el.dataset.greeting;
      return;
    }
    if(now>=candle){ el.classList.add('is-done'); return; }

    el.classList.remove('is-in','is-done');
    var mins=Math.floor((candle-now)/60000);
    var d=Math.floor(mins/1440), h=Math.floor((mins%1440)/60), m=mins%60;
    var parts=[];
    if(d) parts.push(plural(d,'יום','ימים'));
    if(h) parts.push(plural(h,'שעה','שעות'));
    if(!d && m) parts.push(plural(m,'דקה','דקות'));
    labelEl.textContent='הדלקת הנרות בעוד';
    valEl.textContent=joinHe(parts) || 'רגעים ספורים';
  }
  render();
  setInterval(render,30000);
})();

/* ---- ClockWidget ---- the only value rendered client-side.
   Hours and minutes are two spans either side of a coloured colon. The old
   per-digit cells are gone with the old display face: Heebo's digits are
   naturally monospaced, so there is nothing to hold still. The spans are
   built once and only their text is touched afterwards, so 59 ticks out of
   60 — when nothing changed — do no DOM work at all. */
var clockParts=null, clockLast='';
function tick(){
  var el=document.getElementById('clockTime');
  if(!el) return;
  var d=new Date();
  var p=function(n){return String(n).padStart(2,'0');};
  var now=p(d.getHours())+':'+p(d.getMinutes());
  if(now===clockLast) return;
  clockLast=now;
  if(!clockParts){
    el.textContent='';
    var hh=document.createElement('span');
    var sep=document.createElement('span'); sep.className='num-sep'; sep.textContent=':';
    var mm=document.createElement('span');
    el.appendChild(hh); el.appendChild(sep); el.appendChild(mm);
    clockParts=[hh,mm];
  }
  clockParts[0].textContent=now.slice(0,2);
  clockParts[1].textContent=now.slice(3);
}
tick();setInterval(tick,1000);

/* ---- ticker speed ----
   The marquee must cross at a constant 90.5 px/sec whatever is in it. Its
   track length changes with the headlines, so the duration is derived from
   the measured width rather than written down — a written-down duration is
   only right for the news that was in it the day it was measured. The CSS
   keeps a fallback for a page where this never runs. */
(function(){
  var track=document.querySelector('.w-ticker-track');
  if(!track) return;
  /* design-px per second. This is the one dial on the ticker: lower is
     easier to read, higher fits more headlines per hour. 90.5 is what the
     bar was calibrated at; a lobby with older residents may want 70-80. */
  var SPEED=90.5;
  function pace(){
    var fit=document.querySelector('.fit');
    var scale=fit ? fit.getBoundingClientRect().width/1920 : 1;
    if(!scale) return;
    var designWidth=track.getBoundingClientRect().width/scale;
    if(designWidth>0) track.style.animationDuration=((designWidth/2)/SPEED).toFixed(1)+'s';
  }
  if(document.fonts && document.fonts.ready) document.fonts.ready.then(pace); else pace();
  addEventListener('resize',pace);
})();

/* ---- rotators ----
   One generic driver for every crossfading block on the screen. A container
   marked data-rotator="<hold ms>" cycles .is-active across its element
   children; a container with a single child never animates, which is why the
   notices card sits still in a building with only one notice to show.

   data-rotator-dots="<element id>" optionally mirrors the position onto a row
   of dots. The alternative was a second timer next to this one, which is how
   the dots and the panel end up disagreeing after a few hours. */
/* v9.5 — a function rather than a one-shot, because a card can now be filled
   by the browser after load: a rotator armed over an empty box would never
   start, and one left running over replaced children would be out of phase
   with them. Re-arming is therefore both allowed and idempotent — the old
   timer is cleared and the cycle restarts from the item now showing. */
function armRotators(){
  document.querySelectorAll('[data-rotator]').forEach(function(box){
    if(box._rot){ clearInterval(box._rot); box._rot=null; }
    var items=box.children;
    if(items.length<2) return;
    var hold=parseInt(box.getAttribute('data-rotator'),10)||12000;
    var dotBox=document.getElementById(box.getAttribute('data-rotator-dots')||'');
    var dots=dotBox?dotBox.children:null;
    var i=0;
    box._rot=setInterval(function(){
      items[i].classList.remove('is-active');
      if(dots&&dots[i]) dots[i].classList.remove('is-active');
      i=(i+1)%items.length;
      items[i].classList.add('is-active');
      if(dots&&dots[i]) dots[i].classList.add('is-active');
    },hold);
  });
}
armRotators();

/* ---- live feeds (v9.5) ----
   Three of the four sources send CORS headers, so the screen can read them
   itself instead of waiting for a rebuild. Measured against the Pages origin
   on 13.10.2026: ONE answered in 312ms, Hebcal in 475ms, Ynet refused
   outright — which is why the ticker is the build's job and always will be.

   WHY THIS EXISTS. The published screen is a static render, refreshed when
   GitHub Actions runs. The workflow asks for every 15 minutes; measured over
   the preceding 48 hours it actually ran seven times, between 3.5 and 9.5
   hours apart. The TV reloads itself diligently every 15 minutes and gets the
   same hours-old headlines back. These two blocks are the fix for the two
   feeds that can be fixed, and they fix the ONE card's other failure with the
   same stroke: when the build server cannot reach ONE at all, the card is
   published empty and hidden, and the screen — which is in Israel, where ONE
   answers — fills it in within five minutes.

   THE RULES ARE THE WEATHER BLOCK'S RULES. The server's render is the
   baseline; this only ever replaces it with something newer, and a failed
   fetch changes nothing on screen. No feed text is ever interpolated into
   markup: elements are created empty and filled with textContent, and the one
   attribute that comes from a feed is an image URL, used only when it is
   https. Feed HTML that has to be reduced to text goes through DOMParser,
   which is inert, rather than through an element's innerHTML, which is not. */
(function(){
  var ONE_EVERY = 5*60*1000, SHABBAT_EVERY = 30*60*1000;

  function el(tag,cls){ var n=document.createElement(tag); if(cls) n.className=cls; return n; }
  function clear(n){ while(n.firstChild) n.removeChild(n.firstChild); }
  function set(root,sel,val){ var n=root.querySelector(sel); if(n) n.textContent=val; }
  function strip(html){
    return new DOMParser().parseFromString(html||'','text/html').body.textContent.trim();
  }
  function photo(url,cls){
    if(!/^https:\/\//.test(url||'')) return null;
    var i=el('img',cls); i.loading='lazy'; i.alt=''; i.src=url; return i;
  }
  function pad(n){ return String(n).padStart(2,'0'); }

  /* ---- ONE ----------------------------------------------------------
     Rebuilt rather than patched, because the feed can reorder: matching
     old rows to new ones would be guesswork, and the card is six elements.

     One thing changes for the better on the way through. The server renders
     each row's time with the SITE's timezone, and the build server's is UTC,
     so the published card has been three hours behind all along — 09:36 on a
     story filed at 12:36. Built here it is the screen's own clock, which in
     a Be'er Sheva lobby is the right one. */
  function one(){
    var card=document.querySelector('[data-live="one"]');
    if(!card) return;
    var want=parseInt(card.dataset.count,10)||4,
        heroN=parseInt(card.dataset.hero,10)||2,
        thumbs=card.dataset.thumbs==='1',
        heroBox=card.querySelector('.w-feed-hero'),
        listBox=card.querySelector('.w-feed-list');
    if(!heroBox||!listBox) return;

    fetch('https://www.one.co.il/rss',{cache:'no-store'})
      .then(function(r){ return r.ok ? r.text() : null; })
      .then(function(xml){
        if(!xml) return;
        var doc=new DOMParser().parseFromString(xml,'application/xml');
        if(doc.querySelector('parsererror')) return;
        var nodes=[].slice.call(doc.querySelectorAll('item')).slice(0,want);
        if(!nodes.length) return;               /* keep what is on screen */

        var frag=document.createDocumentFragment(), rows=document.createDocumentFragment();
        nodes.forEach(function(n,i){
          var t=n.querySelector('title'), d=n.querySelector('description'),
              e=n.querySelector('enclosure'), p=n.querySelector('pubDate');
          var title=t?t.textContent.trim():'';
          if(!title) return;
          var image=e?e.getAttribute('url'):'';
          var when=p?new Date(p.textContent):null;
          var time=(when&&!isNaN(when))?pad(when.getHours())+':'+pad(when.getMinutes()):'';

          if(i<heroN){
            var art=el('article','w-feed-hero-item'+(i===0?' is-active':''));
            var media=el('div','w-feed-media'), im=photo(image,'kb');
            if(im) media.appendChild(im);
            var copy=el('div','w-feed-copy'), h=el('h2','w-feed-title');
            h.textContent=title; copy.appendChild(h);
            var sum=strip(d?d.textContent:'');
            if(sum){ var sf=el('p','w-feed-standfirst'); sf.textContent=sum; copy.appendChild(sf); }
            art.appendChild(media); art.appendChild(copy); frag.appendChild(art);
          } else {
            var row=el('article','w-feed-item');
            if(thumbs){
              var th=el('div','w-feed-thumb'), ti=photo(image,'');
              if(ti){ th.appendChild(ti); row.appendChild(th); }
            }
            var body=el('div','w-feed-item-body');
            if(time){ var tm=el('div','w-feed-time'); tm.textContent=time; body.appendChild(tm); }
            var ht=el('div','w-feed-item-title'); ht.textContent=title; body.appendChild(ht);
            row.appendChild(body); rows.appendChild(row);
          }
        });
        if(!frag.childNodes.length) return;

        clear(heroBox); heroBox.appendChild(frag);
        clear(listBox); listBox.appendChild(rows);
        card.classList.remove('is-empty');
        armRotators();
      })
      .catch(function(){ /* leave the server's render alone */ });
  }

  /* ---- Shabbat ------------------------------------------------------
     Mirrors lobby_screens_get_shabbat_times() item for item — the eve of a
     chag listed before the chag itself, the havdalah that must fall after
     the candles, the parasha taken from `hebrew`. Keep the two in step.

     Only the values move; the card is Aviv's image and nothing here touches
     it. Nothing is written unless a candle-lighting time came back, so a
     half-answer cannot blank the card. */
  function shabbat(){
    var card=document.querySelector('[data-live="shabbat"]');
    if(!card) return;
    var id=card.dataset.geonameid;
    if(!id||id==='0') return;

    fetch('https://www.hebcal.com/shabbat?cfg=json&geonameid='+encodeURIComponent(id)+'&M=on',
          {cache:'no-store'})
      .then(function(r){ return r.ok ? r.json() : null; })
      .then(function(d){
        var items=d&&d.items;
        if(!items||!items.length) return;
        var candle='',candleTs=0,hav='',parasha='',yomtov='',holiday='',isYomtov=false;
        items.forEach(function(it){
          var ts=it.date?Date.parse(it.date):0;
          if(it.category==='candles'&&!candle){ candle=String(it.title||'').slice(-5); candleTs=ts; }
          else if(it.category==='havdalah'&&!hav&&ts>=candleTs){ hav=String(it.title||'').slice(-5); }
          else if(it.category==='parashat'&&!parasha){ parasha=it.hebrew||''; }
          else if(it.category==='holiday'){
            if(it.yomtov){ isYomtov=true; if(!yomtov) yomtov=it.hebrew||''; }
            else if(!holiday){ holiday=it.hebrew||''; }
          }
        });
        if(!candle) return;
        var occasion=(parasha||yomtov||holiday).replace(/^פרשת\s+/,'').trim();
        set(card,'.f-time-candle',candle);
        set(card,'.f-time-hav',hav);
        set(card,'.f-lbl-hav',isYomtov?'צאת החג':'צאת השבת');
        set(card,'.f-lbl-parasha',parasha?'פרשת':'המועד');
        set(card,'.f-val-parasha',occasion);
        card.classList.remove('is-empty');
      })
      .catch(function(){ /* leave the server's render alone */ });
  }

  one();      setInterval(one, ONE_EVERY);
  shabbat();  setInterval(shabbat, SHABBAT_EVERY);
})();

/* ---- background music (v10.0) ----
   Aviv asked for it in the page. The reason I argued against that is the one
   thing this block has to solve: the screen reloads itself every 15 minutes,
   and a track started fresh on each load is not "one long piece running by
   itself" — it is the same opening bar, four times an hour, forever.

   So the position is carried across reloads in localStorage and the audio
   picks up where the previous page left off. What a listener in the lobby
   hears is one continuous piece; what the browser does is play four fifteen-
   minute excerpts of it per hour.

   AUTOPLAY WORKS HERE, which is not true of the open web. The kiosk app sets
   mediaPlaybackRequiresUserGesture = false on its WebView (read in its
   source, app/WebViewManager.kt:52), so no one has to press anything. In an
   ordinary browser the play() promise is rejected and this block goes quiet
   — the demo page is silent by design, not broken.

   It also fades. The 700ms the refresh spends fading the page out is spent
   fading the sound down with it, so the seam at each reload reads as the
   screen breathing rather than as the music cutting. */
(function(){
  var el = document.getElementById('lobbyMusic');
  if (!el) return;                       /* no track configured — nothing to do */

  var KEY = 'lobbyMusicAt';
  var TARGET = parseFloat(el.dataset.volume);
  if (!isFinite(TARGET)) TARGET = 0.35;

  function remember(v){ try { localStorage.setItem(KEY, v); } catch (e) {} }
  function recall(){ try { return parseFloat(localStorage.getItem(KEY)); } catch (e) { return NaN; } }

  /* one fader for both directions, so a fade already running is replaced
     rather than fought over */
  var fading = null;
  function fade(to, ms){
    if (fading) cancelAnimationFrame(fading);
    var from = el.volume, t0 = performance.now();
    (function step(now){
      var k = Math.min(1, (now - t0) / ms);
      el.volume = Math.max(0, Math.min(1, from + (to - from) * k));
      if (k < 1) fading = requestAnimationFrame(step); else fading = null;
    })(t0);
  }
  window.lobbyFadeMusic = fade;          /* the refresh cycle calls this */

  el.volume = 0;

  /* THE RESUME CANNOT HANG OFF ONE EVENT. Whether loadedmetadata has already
     fired by the time this script runs depends on whether the file was in
     cache, and testing caught it both ways: on a cold load the event arrives
     after play() has already started the track at zero, and on a warm one it
     fired before the listener existed and the seek never happened at all.
     So the seek is a function called from every point it could become
     possible, and a flag makes the extra calls free. */
  var restored = false;
  function restore(){
    if (restored || !el.duration || !isFinite(el.duration)) return;
    restored = true;
    var at = recall();
    /* guard against a track swapped for a shorter one: seeking past the end
       leaves some browsers stuck at zero */
    if (isFinite(at) && at > 0 && at < el.duration - 1) {
      try { el.currentTime = at; } catch (e) {}
    }
  }
  el.addEventListener('loadedmetadata', restore);
  el.addEventListener('canplay', restore);
  restore();                              /* already loaded? then now */

  el.addEventListener('playing', function(){ fade(TARGET, 5000); }, { once: true });

  var p = el.play();
  if (p && p.catch) p.catch(function(){
    /* A BROWSER REFUSED IT — "play() failed because the user didn't interact
       with the document first". The kiosk never takes this path, because its
       WebView ships with mediaPlaybackRequiresUserGesture = false. This is
       for the screen opened on a desktop, which is how Aviv checks it, and
       without it there is no way to hear the track to judge its volume.

       The first click, key or tap anywhere starts it, and the listeners
       remove themselves once they have done their job. Capture phase, so a
       click landing on any element still counts. */
    var kick = function(){
      el.play().then(function(){
        ['pointerdown', 'keydown', 'touchstart'].forEach(function(t){
          document.removeEventListener(t, kick, true);
        });
      }).catch(function(){});
    };
    ['pointerdown', 'keydown', 'touchstart'].forEach(function(t){
      document.addEventListener(t, kick, true);
    });
  });

  setInterval(function(){ if (!el.paused) remember(el.currentTime.toFixed(1)); }, 5000);
  window.addEventListener('pagehide', function(){ remember(el.currentTime.toFixed(1)); });
})();

/* ---- page refresh (brief §17-18) ----
   The page reloads itself so that new code, a new design and a fresh ynet
   ticker reach a screen nobody will ever touch. (The other feeds no longer
   need this — v9.5 made ONE, Hebcal and the weather fetch themselves.)

   Two rules make that safe for an unattended display:
     1. never reload blind. If the probe fails the network is down and a
        reload would replace a good screen with a browser error page — the
        exact "broken screen" the brief rules out. The last good render stays
        up and a small badge admits the data is stale.
     2. fade out first, so the refresh reads as a transition and not a flash.

   v9.8 FIXES THE TWO REASONS THE TV STOPPED SEEING UPDATES. Aviv reported it
   from the wall: the browser was current, the kiosk app was a week behind.
   Both causes were ours.

   ONE — navigator.onLine was a hard gate. Android's WebView answers it from
   the device's idea of connectivity, which on a TV can be wrong and sticky;
   when it says false this function returned before even trying, so the page
   never reloaded and the wall froze on whatever it last had. That is the
   exact failure the gate was written to prevent. The HEAD probe is the real
   test and always was — onLine is a hint now, used only to paint the badge.

   TWO — the reload was cacheable. GitHub Pages serves the HTML with
   `cache-control: max-age=600` (measured), and a WebView is free to answer
   location.reload() from that cache; between the edge, the app and the
   device there is no one place to clear. So the URL carries a timestamp now
   and every reload is an address nothing has ever seen. The stylesheet and
   every asset are already content-hashed, so a fresh document pulls the
   right versions of everything else with it. */
(function(){
  var REFRESH=15*60*1000;
  var badge=document.getElementById('staleBadge');
  function stale(on){ if(badge) badge.classList.toggle('is-on',on); }

  /* same page, same query, new address. The old stamp is dropped rather than
     appended to, so the URL cannot grow without bound over days of uptime —
     split-and-filter rather than a regex, because the regex version left a
     dangling separator on two of the five cases and the unit test caught it. */
  function freshUrl(){
    var q=location.search.slice(1).split('&').filter(function(kv){
      return kv && kv.indexOf('_t=') !== 0;
    }).join('&');
    return location.pathname + '?' + (q ? q+'&' : '') + '_t=' + Date.now();
  }

  function cycle(){
    var url=freshUrl();
    fetch(url,{method:'HEAD',cache:'no-store'})
      .then(function(r){
        if(!r.ok) throw new Error('bad status');
        stale(false);
        document.body.classList.add('is-refreshing');
        /* take the sound down with the picture, so the reload is one gesture
           rather than a fade plus an audible cut */
        if (window.lobbyFadeMusic) window.lobbyFadeMusic(0, 650);
        setTimeout(function(){ location.replace(url); },700);
      })
      .catch(function(){ stale(true); });
  }
  setInterval(cycle,REFRESH);
  window.addEventListener('online',function(){ stale(false); });
  window.addEventListener('offline',function(){ stale(true); });
})();
</script>
<?php wp_footer(); ?>
</body>
</html>
