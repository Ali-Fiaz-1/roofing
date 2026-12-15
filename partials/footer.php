</main>

<footer class="footer">
  <div class="footer__top wrap">
    <div class="footer__brand">
      <a class="brand" href="<?= home_url($root) ?>">
        <svg class="brand__mark" viewBox="0 0 40 40" aria-hidden="true"><path d="M2 21 20 5l18 16h-6v14H8V21z" fill="currentColor"/><path d="M14 35V24h12v11" fill="#0e1620"/></svg>
        <span class="brand__txt"><b><?= e(SITE['short']) ?></b><small>ROOFING</small></span>
      </a>
      <p><?= e(SITE['tagline']) ?>. Family-run crews, honest quotes and a workmanship warranty on every roof.</p>
      <div class="social">
        <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M14 9V7c0-.6.4-1 1-1h2V3h-3c-2.2 0-4 1.8-4 4v2H7v3h3v9h4v-9h3l1-3z"/></svg></a>
        <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24"><path d="M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4zm0 2a2 2 0 0 0-2 2v10c0 1.1.9 2 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H7zm5 2.5a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9zm0 2a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM17.2 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/></svg></a>
        <a href="#" aria-label="Google"><svg viewBox="0 0 24 24"><path d="M12 10.2v3.9h5.5c-.2 1.3-1.7 3.8-5.5 3.8a6 6 0 0 1 0-12c1.9 0 3.1.8 3.8 1.5l2.6-2.5A9.6 9.6 0 0 0 12 2.4a9.6 9.6 0 1 0 0 19.2c5.5 0 9.2-3.9 9.2-9.4 0-.6-.1-1.1-.2-2z"/></svg></a>
      </div>
    </div>
    <div class="footer__col">
      <h4>Services</h4>
      <?php foreach (services() as $sv): ?><a href="<?= $root . e(service_url($sv['slug'])) ?>"><?= e($sv['name']) ?></a>
      <?php endforeach; ?><a href="<?= $root ?>services.php">All services</a>
    </div>
    <div class="footer__col">
      <h4>Company</h4>
      <a href="<?= $root ?>about.php">About Us</a><a href="<?= home_url($root) ?>#process">Our Process</a><a href="<?= home_url($root) ?>#projects">Projects</a>
      <a href="<?= home_url($root) ?>#reviews">Reviews</a><a href="<?= home_url($root) ?>#areas">Service Areas</a><a href="<?= home_url($root) ?>#faq">FAQ</a>
    </div>
    <div class="footer__col">
      <h4>Contact</h4>
      <a href="tel:<?= e(SITE['tel']) ?>"><?= e(SITE['phone']) ?></a>
      <a href="mailto:<?= e(SITE['email']) ?>"><?= e(SITE['email']) ?></a>
      <span><?= e(SITE['address']) ?></span>
      <span><?= e(SITE['hours']) ?></span>
    </div>
  </div>
  <div class="footer__bar wrap">
    <span>© <?= date('Y') ?> <?= e(SITE['name']) ?>. All rights reserved.</span>
    <span><?= e(SITE['license']) ?></span>
    <a href="#top" class="totop" id="totop">Back to top ↑</a>
  </div>
</footer>

<a class="fquote" href="<?= $root ?>contact.php" aria-label="Free quote"><span>Free Quote</span></a>
<div class="lb" id="lb" role="dialog" aria-hidden="true"><button class="lb__x" id="lbx" aria-label="Close">×</button><img id="lbi" alt=""></div>

<a class="callbar" href="tel:<?= e(SITE['tel']) ?>"><i class="ic ic-phone"></i> Call Now · Free Estimate</a>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="https://unpkg.com/lenis@1.1.13/dist/lenis.min.js"></script>
<script src="<?= $root ?>assets/js/main.js?v=8"></script>
<script src="<?= $root ?>assets/js/fx.js?v=3"></script>
<?php foreach (($extraJs ?? []) as $j): ?><script src="<?= $root . e($j) ?>"></script>
<?php endforeach; ?>
</body>
</html>
