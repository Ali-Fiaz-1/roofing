<?php
require __DIR__ . '/config.php';
$page = 'home';
include __DIR__ . '/partials/header.php';

$services = [
  ['Roof Replacement', 'tearoff', 'Full tear-off and new roof system, built to your home and budget.', '01'],
  ['Roof Repair', 'crew-two', 'Leaks, storm damage and missing shingles fixed fast, often same day.', '02'],
  ['Metal Roofing', 'metal-fasten', 'Standing-seam and panel systems that last 50 years and shrug off hail.', '03'],
  ['Tile Roofing', 'tile-crew', 'Clay and concrete tile installed, re-laid and repaired by specialists.', '04'],
  ['Shingle Roofing', 'shingles-carry', 'Architectural shingles in every colour, with a full workmanship warranty.', '05'],
  ['Inspections', 'aerial-home', 'Photo-documented inspections for buyers, sellers and insurance claims.', '06'],
];
$faqs = [
  ['How much does a new roof cost?', 'It depends on size, pitch, materials and access. After a free inspection you get a fixed written quote with no hidden extras, so you know the total before work starts.'],
  ['How long does a roof replacement take?', 'Most homes are finished in one to three days. Larger or complex roofs can take longer, and we will give you a schedule before we begin.'],
  ['Do you help with insurance claims?', 'Yes. We document damage with photos, meet your adjuster on site if needed, and provide the paperwork insurers ask for.'],
  ['What warranty do you offer?', 'Every roof carries a workmanship warranty from us, plus the manufacturer material warranty. Details are written into your quote.'],
  ['Can you repair a leak quickly?', 'Emergency leaks are our priority. Call us and we will tarp or repair as soon as crews can reach you, then plan the permanent fix.'],
  ['Are you licensed and insured?', 'Yes, fully licensed, bonded and insured, with proof available on request before any work begins.'],
];
$areas = ['Downtown', 'Northside', 'Riverside', 'Oak Hills', 'Lakeview', 'Westfield', 'Maple Heights', 'Eastgate', 'Cedar Park', 'Brookfield', 'Highland', 'Southport'];
?>

<!-- HERO -->
<section class="hero" id="hero">
  <div class="hero__bg" data-parallax="0.18"><img src="assets/img/hero-roofer.jpg" alt="Roofer inspecting a brick home during a roof replacement" fetchpriority="high"></div>
  <div class="hero__shade"></div>
  <canvas class="rain" id="rain" aria-hidden="true"></canvas>
  <div class="hero__chip glass hero__chip--a" aria-hidden="true"><i class="ic ic-award"></i><div><b>4.9 ★★★★★</b><small>312 Google reviews</small></div></div>
  <div class="hero__chip glass hero__chip--b" aria-hidden="true"><i class="ic ic-shield"></i><div><b>Licensed &amp; insured</b><small>Emergency 24/7</small></div></div>
  <div class="wrap hero__in">
    <div class="hero__copy">
      <span class="eyebrow" data-hero="up"><i></i>Trusted local roofers</span>
      <h1 class="hero__title">
        <span class="line"><span data-hero="line">Roofs built</span></span>
        <span class="line"><span data-hero="line">to outlast</span></span>
        <span class="line"><span data-hero="line"><em>every storm.</em></span></span>
      </h1>
      <p class="hero__lead" data-hero="up">Replacement, repair and new installs by an insured, local crew. Honest fixed-price quotes and a workmanship warranty on every roof.</p>
      <div class="hero__btns" data-hero="up">
        <a class="btn" href="#contact" data-magnet><span>Get Free Quote</span></a>
        <a class="btn btn--ghost" href="tel:<?= e(SITE['tel']) ?>" data-magnet><span><i class="ic ic-phone"></i><?= e(SITE['phone']) ?></span></a>
      </div>
      <ul class="hero__trust" data-hero="up">
        <li><b>25+</b> years</li><li><b>5,000+</b> roofs</li><li><b>10-year</b> warranty</li>
      </ul>
    </div>
    <aside class="quote glass" id="quick" data-hero="card">
      <h3>Free Roof Inspection</h3>
      <p>Reply within 1 business hour.</p>
      <form class="js-form" action="api/contact.php" method="post" novalidate>
        <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off">
        <label><span>Name</span><input name="name" required autocomplete="name" placeholder="Your name"></label>
        <label><span>Phone</span><input name="phone" required type="tel" autocomplete="tel" placeholder="(555) 000-0000"></label>
        <label><span>Service</span>
          <select name="service"><option>Roof Replacement</option><option>Roof Repair</option><option>Metal Roofing</option><option>Tile Roofing</option><option>Inspection</option><option>Emergency Leak</option></select>
        </label>
        <button class="btn btn--full" type="submit"><span>Request My Quote</span></button>
        <p class="form__msg" role="status"></p>
      </form>
    </aside>
  </div>
  </section>

<!-- ABOUT -->
<section class="sec about" id="about">
  <div class="wrap about__grid">
    <div class="about__media" data-reveal="left">
      <div class="cut about__img1"><img src="assets/img/drill.jpg" alt="Roofer fastening shingles with a power drill" loading="lazy"></div>
      <div class="cut about__img2"><img src="assets/img/houses.jpg" alt="Row of homes with finished shingle roofs" loading="lazy"></div>
      <div class="badge glass"><b data-count="25" data-suffix="+">25+</b><span>Years of<br>experience</span></div>
    </div>
    <div class="about__copy">
      <span class="eyebrow" data-reveal><i></i>About us</span>
      <h2 class="h2" data-reveal>Your local roofing team, from first look to final clean-up</h2>
      <p data-reveal>We are a family-run roofing company that treats every home like our own. No pushy sales, no surprises: a clear inspection, a fixed price and a crew that shows up on time and leaves the site spotless.</p>
      <ul class="ticks" data-reveal>
        <li>Fixed written quotes, no hidden extras</li>
        <li>Own trained crews, never random subcontractors</li>
        <li>Photo report of your roof before and after</li>
        <li>Workmanship warranty in writing</li>
      </ul>
      <div class="about__foot" data-reveal>
        <a class="btn" href="#contact" data-magnet><span>Book an Inspection</span></a>
        <a class="call" href="tel:<?= e(SITE['tel']) ?>"><i class="ic ic-phone"></i><span>Call anytime<b><?= e(SITE['phone']) ?></b></span></a>
      </div>
    </div>
  </div>
</section>

<!-- COUNTERS -->
<section class="stats" id="stats">
  <div class="stats__bg" data-parallax="0.12"><img src="assets/img/tile-pattern.jpg" alt="" loading="lazy"></div>
  <div class="wrap stats__grid">
    <div class="stat glass" data-reveal><b data-count="5200" data-suffix="+">0</b><span>Roofs completed</span></div>
    <div class="stat glass" data-reveal><b data-count="25" data-suffix="+">0</b><span>Years in business</span></div>
    <div class="stat glass" data-reveal><b data-count="98" data-suffix="%">0</b><span>Customers recommend us</span></div>
    <div class="stat glass" data-reveal><b data-count="10" data-suffix="">0</b><span>Year workmanship warranty</span></div>
  </div>
</section>

<!-- SERVICES -->
<section class="sec services" id="services">
  <div class="wrap">
    <div class="sec__head">
      <span class="eyebrow" data-reveal><i></i>What we do</span>
      <h2 class="h2" data-reveal>Every roof service, under one roof</h2>
      <p data-reveal>From a single leak to a complete new roof system, our crews handle it with the right materials and the right care.</p>
    </div>
    <div class="cards">
      <?php foreach ($services as [$t, $img, $d, $n]): ?>
      <a class="card cut" href="#contact" data-reveal>
        <div class="card__img"><img src="assets/img/<?= $img ?>.jpg" alt="<?= e($t) ?>" loading="lazy"></div>
        <div class="card__body">
          <span class="card__n"><?= $n ?></span>
          <h3><?= e($t) ?></h3>
          <p><?= e($d) ?></p>
          <span class="card__more">Get a quote <svg viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- MATERIALS -->
<section class="sec materials" id="materials">
  <div class="wrap">
    <div class="sec__head">
      <span class="eyebrow" data-reveal><i></i>Roofing materials</span>
      <h2 class="h2" data-reveal>Find the right roof for your home</h2>
    </div>
    <div class="mat" data-reveal>
      <div class="mat__tabs" role="tablist">
        <button class="on" role="tab" data-mat="0">Asphalt Shingle</button>
        <button role="tab" data-mat="1">Metal</button>
        <button role="tab" data-mat="2">Clay &amp; Tile</button>
      </div>
      <div class="mat__body">
        <div class="mat__img cut"><img id="matImg" src="assets/img/houses.jpg" alt="Shingle roof"></div>
        <div class="mat__info">
          <h3 id="matTitle">Asphalt Shingle</h3>
          <p id="matText">The most popular roof in the country. Great looks, fast install and the best value for most homes.</p>
          <div class="bars">
            <div><span>Lifespan</span><i><b id="bLife" style="--v:45%"></b></i><em id="tLife">20–30 yrs</em></div>
            <div><span>Durability</span><i><b id="bDur" style="--v:65%"></b></i><em id="tDur">Good</em></div>
            <div><span>Budget friendly</span><i><b id="bCost" style="--v:92%"></b></i><em id="tCost">$</em></div>
          </div>
          <a class="btn" href="#estimator"><span>Estimate My Roof</span></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- WHY US -->
<section class="sec why" id="why">
  <div class="wrap why__grid">
    <div class="why__copy">
      <span class="eyebrow" data-reveal><i></i>Why choose us</span>
      <h2 class="h2" data-reveal>The roofer you call once and recommend forever</h2>
      <div class="why__list">
        <div class="why__item" data-reveal><i class="ic ic-shield"></i><div><h4>Licensed &amp; fully insured</h4><p>Your home and our crew are protected on every job.</p></div></div>
        <div class="why__item" data-reveal><i class="ic ic-award"></i><div><h4>Premium materials</h4><p>We install proven systems from leading manufacturers.</p></div></div>
        <div class="why__item" data-reveal><i class="ic ic-clock"></i><div><h4>On time, every time</h4><p>Clear schedules, daily updates and a tidy site.</p></div></div>
        <div class="why__item" data-reveal><i class="ic ic-tag"></i><div><h4>Honest, fixed pricing</h4><p>The price you sign is the price you pay.</p></div></div>
      </div>
    </div>
    <div class="why__media" data-reveal="right">
      <div class="cut why__img"><img src="assets/img/metal-roof.jpg" alt="Finished grey metal roof with dormer window" loading="lazy"></div>
      <div class="why__float glass"><b>4.9<small>/5</small></b><span>★★★★★<br>Rated by homeowners</span></div>
    </div>
  </div>
</section>

<!-- PHONE MIRROR -->
<section class="sec phone" id="phone">
  <div class="wrap phone__grid">
    <div class="phone__copy">
      <span class="eyebrow" data-reveal><i></i>Photo inspection report</span>
      <h2 class="h2" data-reveal>Your roof inspection, delivered to your phone</h2>
      <p data-reveal>We photograph every problem area, pin it on your roof and explain it in plain English. Review your findings and your fixed written quote from the couch, with no pressure and no surprises.</p>
      <ul class="ticks" data-reveal>
        <li>Every problem photographed and pinned</li>
        <li>Plain-English findings, no jargon</li>
        <li>Your fixed quote, ready to review</li>
      </ul>
      <a class="btn" href="#contact" data-reveal><span>Book a Free Inspection</span></a>
    </div>
    <div class="phone__stage" id="phoneStage" aria-hidden="true">
      <div class="pchip glass pchip--a"><i class="ic ic-shield"></i><div><b>Report ready</b><small>14 photos · 3 findings</small></div></div>
      <div class="pchip glass pchip--b"><i class="ic ic-tag"></i><div><b>Fixed quote</b><small>No hidden extras</small></div></div>
      <div class="pchip glass pchip--c"><i class="ic ic-clock"></i><div><b>Crew arrives 8:00 AM</b><small>Day one of two</small></div></div>
      <div class="iphone__rot" id="iphoneRot"><div class="iphone__tilt" id="iphoneTilt">
        <div class="iphone">
          <span class="iphone__btn iphone__btn--a"></span><span class="iphone__btn iphone__btn--b"></span><span class="iphone__btn iphone__btn--c"></span><span class="iphone__btn iphone__btn--d"></span>
          <div class="iphone__body"><div class="iphone__screen">
            <div class="di"></div>
            <div class="sb"><b id="phTime">9:41</b><span class="sb__r"><i class="sig"></i><i class="wifi"></i><i class="bat"></i></span></div>
            <div class="app" id="app"><div class="app__track" id="appTrack">
              <header class="app__h"><small>Sample inspection report</small><h4>Apex Ridge Roofing</h4></header>
              <div class="app__photo"><img src="assets/img/aerial-home.jpg" alt="" loading="lazy">
                <span class="pin" style="--x:30%;--y:46%"><em>Flashing</em></span><span class="pin" style="--x:64%;--y:28%"><em>Ridge</em></span><span class="pin" style="--x:48%;--y:68%"><em>Shingles</em></span></div>
              <div class="app__card"><h5>Findings</h5>
                <div class="row"><span>Storm damage</span><u class="bar"><b style="--w:70%"></b></u><em>Moderate</em></div>
                <div class="row"><span>Missing shingles</span><u class="bar"><b style="--w:45%"></b></u><em>6 found</em></div>
                <div class="row"><span>Flashing wear</span><u class="bar"><b style="--w:30%"></b></u><em>Minor</em></div>
              </div>
              <div class="app__card app__card--q"><small>Your fixed quote</small><b id="appPrice">$9,400</b><p>Materials, labour and clean-up included.</p>
                <button class="app__btn" id="appBtn" tabindex="-1"><span class="a">Approve quote</span><span class="b">Approved ✓</span></button><i class="tap"></i></div>
              <div class="app__card"><h5>What happens next</h5>
                <div class="step2"><i></i>Crew protects your property</div>
                <div class="step2"><i></i>Tear-off and new roof installed</div>
                <div class="step2"><i></i>Final walk-through and warranty</div>
              </div>
            </div></div>
            <div class="homebar"></div>
            <div class="iphone__shine"></div>
          </div></div>
        </div>
      </div></div>
    </div>
  </div>
</section>

<!-- GUARANTEE -->
<section class="sec guar" id="guarantee">
  <div class="wrap guar__grid">
    <div class="guar__seal" data-reveal>
      <svg viewBox="0 0 200 200" aria-hidden="true"><defs><path id="circ" d="M100,100 m-78,0 a78,78 0 1,1 156,0 a78,78 0 1,1 -156,0"/></defs>
        <circle cx="100" cy="100" r="96" fill="none" stroke="currentColor" stroke-width="2" stroke-dasharray="3 6"/>
        <text class="guar__ring"><textPath href="#circ" startOffset="0" textLength="486" lengthAdjust="spacing">WORKMANSHIP WARRANTY ★ SATISFACTION GUARANTEED ★ </textPath></text></svg>
      <div class="guar__core"><b>10</b><span>Year<br>Warranty</span></div>
    </div>
    <div>
      <span class="eyebrow" data-reveal><i></i>Our promise</span>
      <h2 class="h2" data-reveal>If it is not right, we make it right</h2>
      <p data-reveal>Every roof we install is backed by a written workmanship warranty. If anything we did fails, we come back and fix it at no cost to you.</p>
      <div class="guar__cols">
        <div data-reveal><i class="ic ic-shield"></i><h4>Written warranty</h4><p>Clear terms, handed to you on completion day.</p></div>
        <div data-reveal><i class="ic ic-award"></i><h4>Manufacturer backed</h4><p>Material warranties registered for you.</p></div>
        <div data-reveal><i class="ic ic-clock"></i><h4>Fast call-backs</h4><p>Any issue answered within 24 hours.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- EMERGENCY -->
<section class="sos" id="sos">
  <div class="wrap sos__in">
    <div class="sos__ring"><span></span><span></span><i class="ic ic-phone"></i></div>
    <div class="sos__txt">
      <b>Storm damage or an active leak?</b>
      <span>24/7 emergency tarping and repair. A real person answers every call.</span>
    </div>
    <a class="btn btn--light" href="tel:<?= e(SITE['tel']) ?>"><span><?= e(SITE['phone']) ?></span></a>
  </div>
</section>

<!-- PROCESS -->
<section class="sec process" id="process">
  <div class="wrap">
    <div class="sec__head sec__head--c">
      <span class="eyebrow" data-reveal><i></i>How it works</span>
      <h2 class="h2" data-reveal>Four simple steps to a roof you can trust</h2>
    </div>
    <div class="steps" id="steps">
      <div class="steps__line"><span id="stepsFill"></span></div>
      <div class="step" data-reveal><b>1</b><h4>Free inspection</h4><p>We inspect your roof and photograph every problem area.</p></div>
      <div class="step" data-reveal><b>2</b><h4>Clear quote</h4><p>A fixed written price with material options, within 24 hours.</p></div>
      <div class="step" data-reveal><b>3</b><h4>Expert install</h4><p>Our crew protects your property and builds it right.</p></div>
      <div class="step" data-reveal><b>4</b><h4>Final check</h4><p>We clean up, walk the roof with you and hand over your warranty.</p></div>
    </div>
  </div>
</section>

<!-- ESTIMATOR -->
<section class="sec est" id="estimator">
  <div class="wrap est__grid">
    <div>
      <span class="eyebrow" data-reveal><i></i>Instant estimate</span>
      <h2 class="h2" data-reveal>What will my new roof cost?</h2>
      <p data-reveal>Slide to your roof size and pick a material for a rough price range. Your exact fixed quote comes after a free inspection.</p>
    </div>
    <div class="est__card cut glass" data-reveal>
      <label class="est__row"><span>Roof size <b id="szOut">2,000</b> sq ft</span><input id="sz" type="range" min="800" max="5000" step="100" value="2000"></label>
      <div class="est__row"><span>Material</span>
        <div class="seg" id="estMat"><button class="on" data-r="4.5,7.5">Shingle</button><button data-r="9,15">Metal</button><button data-r="11,18">Tile</button></div>
      </div>
      <div class="est__row"><span>Home height</span>
        <div class="seg" id="estSt"><button class="on" data-m="1">1 story</button><button data-m="1.1">2 stories</button><button data-m="1.2">3 stories</button></div>
      </div>
      <div class="est__out"><small>Estimated range</small><b id="estOut">$9,000 – $15,000</b><em>Rough guide only. Final price is confirmed in your free written quote.</em></div>
      <a class="btn btn--full" href="#contact"><span>Lock In My Free Quote</span></a>
    </div>
  </div>
</section>

<!-- PROJECTS -->
<section class="sec projects" id="projects">
  <div class="wrap">
    <div class="sec__head">
      <span class="eyebrow" data-reveal><i></i>Recent work</span>
      <h2 class="h2" data-reveal>Roofs we are proud of</h2>
    </div>
    <div class="gallery">
      <figure class="cut g1" data-reveal><img src="assets/img/aerial-home.jpg" alt="Aerial view of a home with a new grey roof" loading="lazy"><figcaption>Shingle replacement</figcaption></figure>
      <figure class="cut g2" data-reveal><img src="assets/img/metal-roof.jpg" alt="Metal roof installation" loading="lazy"><figcaption>Metal roof</figcaption></figure>
      <figure class="cut g3" data-reveal><img src="assets/img/tile-crew.jpg" alt="Crew installing roof tiles" loading="lazy"><figcaption>Tile install</figcaption></figure>
      <figure class="cut g4" data-reveal><img src="assets/img/tearoff.jpg" alt="Old shingles being removed" loading="lazy"><figcaption>Full tear-off</figcaption></figure>
      <figure class="cut g5" data-reveal><img src="assets/img/houses.jpg" alt="Neighbourhood homes with new roofs" loading="lazy"><figcaption>Neighbourhood re-roof</figcaption></figure>
    </div>
  </div>
</section>

<!-- REVIEWS / GMB -->
<section class="sec reviews" id="reviews">
  <div class="wrap">
    <div class="sec__head">
      <span class="eyebrow" data-reveal><i></i>Google reviews</span>
      <h2 class="h2" data-reveal>Neighbours say it best</h2>
    </div>
    <div class="reviews__grid">
      <div class="gmb cut" data-reveal>
        <svg class="gmb__g" viewBox="0 0 24 24"><path fill="#4285F4" d="M22 12.2c0-.7-.1-1.3-.2-1.9H12v3.7h5.6a4.8 4.8 0 0 1-2.1 3.1v2.6h3.4c2-1.8 3.1-4.5 3.1-7.5z"/><path fill="#34A853" d="M12 22c2.8 0 5.1-.9 6.9-2.5l-3.4-2.6c-.9.6-2.1 1-3.5 1-2.7 0-5-1.8-5.8-4.3H2.7v2.7A10 10 0 0 0 12 22z"/><path fill="#FBBC05" d="M6.2 13.6a6 6 0 0 1 0-3.8V7.1H2.7a10 10 0 0 0 0 9.1z"/><path fill="#EA4335" d="M12 6c1.5 0 2.9.5 4 1.6l3-3A10 10 0 0 0 2.7 7.1l3.5 2.7C7 7.8 9.3 6 12 6z"/></svg>
        <b class="gmb__score"><?= e(SITE['rating']) ?></b>
        <div class="stars">★★★★★</div>
        <p>Based on <b><?= e(SITE['reviews']) ?></b> Google reviews</p>
        <a class="btn btn--sm" href="#" target="_blank" rel="noopener"><span>Write a review</span></a>
      </div>
      <div class="rv-wrap" data-reveal>
        <!-- SAMPLE reviews: replace with the client's real Google reviews before launch -->
        <div class="rv-track" id="rvTrack">
          <article class="rv cut glass"><div class="stars">★★★★★</div><p>“They found the leak other roofers missed and had a new roof on in two days. Crew was polite and the yard was spotless.”</p><footer><i>JM</i><div><b>James M.</b><small>Roof replacement</small></div></footer></article>
          <article class="rv cut glass"><div class="stars">★★★★★</div><p>“Honest quote, no pressure. Came in under two other bids and the quality is obvious. Highly recommend.”</p><footer><i>SR</i><div><b>Sarah R.</b><small>Shingle roofing</small></div></footer></article>
          <article class="rv cut glass"><div class="stars">★★★★★</div><p>“Storm damage on a Friday night, tarped Saturday morning, fixed the next week. They handled the insurance too.”</p><footer><i>DK</i><div><b>David K.</b><small>Storm repair</small></div></footer></article>
          <article class="rv cut glass"><div class="stars">★★★★★</div><p>“Our new metal roof looks incredible and the house is noticeably cooler. Professional from start to finish.”</p><footer><i>LP</i><div><b>Linda P.</b><small>Metal roofing</small></div></footer></article>
        </div>
        <div class="rv-nav"><button id="rvPrev" aria-label="Previous">←</button><button id="rvNext" aria-label="Next">→</button></div>
      </div>
    </div>
  </div>
</section>

<!-- AREAS -->
<section class="sec areas" id="areas">
  <div class="wrap areas__grid">
    <div>
      <span class="eyebrow" data-reveal><i></i>Service areas</span>
      <h2 class="h2" data-reveal>Roofing across your city and nearby towns</h2>
      <p data-reveal>Fast response from crews based close to you. If your neighbourhood is not listed, call us. We probably cover it.</p>
      <div class="chips">
        <?php foreach ($areas as $a): ?><span class="chip" data-reveal><?= e($a) ?></span><?php endforeach; ?>
      </div>
    </div>
    <div class="map cut" data-reveal="right">
      <iframe title="Service area map" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.openstreetmap.org/export/embed.html?bbox=-97.0%2C32.6%2C-96.5%2C32.95&amp;layer=mapnik"></iframe>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="sec faq" id="faq">
  <div class="wrap faq__grid">
    <div class="faq__intro">
      <span class="eyebrow" data-reveal><i></i>FAQ</span>
      <h2 class="h2" data-reveal>Questions homeowners ask us</h2>
      <p data-reveal>Cannot find your answer? Call us and talk to a real roofer.</p>
      <a class="btn" href="tel:<?= e(SITE['tel']) ?>" data-reveal><span>Call <?= e(SITE['phone']) ?></span></a>
    </div>
    <div class="acc">
      <?php foreach ($faqs as $i => [$q, $a]): ?>
      <div class="acc__item<?= $i === 0 ? ' open' : '' ?>" data-reveal>
        <button class="acc__q" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>"><?= e($q) ?><i></i></button>
        <div class="acc__a"><p><?= e($a) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section class="sec contact" id="contact">
  <div class="contact__bg" data-parallax="0.15"><img src="assets/img/shingles-carry.jpg" alt="" loading="lazy"></div>
  <div class="wrap contact__grid">
    <div class="contact__copy">
      <span class="eyebrow" data-reveal><i></i>Get in touch</span>
      <h2 class="h2" data-reveal>Ready for a roof you never worry about?</h2>
      <p data-reveal>Tell us a little about your roof. We will call you back within one business hour with next steps.</p>
      <ul class="contact__list" data-reveal>
        <li><i class="ic ic-phone"></i><a href="tel:<?= e(SITE['tel']) ?>"><?= e(SITE['phone']) ?></a></li>
        <li><i class="ic ic-mail"></i><a href="mailto:<?= e(SITE['email']) ?>"><?= e(SITE['email']) ?></a></li>
        <li><i class="ic ic-pin"></i><span><?= e(SITE['address']) ?></span></li>
        <li><i class="ic ic-clock"></i><span><?= e(SITE['hours']) ?></span></li>
      </ul>
    </div>
    <form class="cform cut js-form" action="api/contact.php" method="post" novalidate data-reveal>
      <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off">
      <div class="row2">
        <label><span>Full name</span><input name="name" required autocomplete="name"></label>
        <label><span>Phone</span><input name="phone" type="tel" required autocomplete="tel"></label>
      </div>
      <div class="row2">
        <label><span>Email</span><input name="email" type="email" autocomplete="email"></label>
        <label><span>Service</span>
          <select name="service"><option>Roof Replacement</option><option>Roof Repair</option><option>Metal Roofing</option><option>Tile Roofing</option><option>Inspection</option><option>Emergency Leak</option></select>
        </label>
      </div>
      <label><span>How can we help?</span><textarea name="message" rows="4"></textarea></label>
      <button class="btn btn--full" type="submit"><span>Send Request</span></button>
      <p class="form__msg" role="status"></p>
    </form>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
