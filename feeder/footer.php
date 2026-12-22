<?php
/** Feeder site (aicarecoordinator.com) footer. See inc/feeder.php. */
if (!defined('ABSPATH')) exit;
?>
</main>
<footer class="site-footer">
  <div class="wrap">
    <div class="foot">
      <div>
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><?php echo aicc_feeder_mark(); ?><span>AI Care <b>Coordinator</b></span></a>
        <p style="margin-top:16px">Plain-language guides for US primary care practices on AI care coordinators and the Medicare programs they support.</p>
      </div>
      <div>
        <h4>Guide</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/#what-it-does')); ?>">What it does</a></li>
          <li><a href="<?php echo esc_url(home_url('/#programs')); ?>">Medicare programs</a></li>
          <li><a href="<?php echo esc_url(home_url('/#evaluate')); ?>">How to evaluate one</a></li>
          <li><a href="<?php echo esc_url(home_url('/#faq')); ?>">FAQ</a></li>
        </ul>
      </div>
      <div>
        <h4>Guides</h4>
        <ul>
          <?php foreach (aicc_feeder_pages() as $slug => $p): if (empty($p['guide'])) continue; ?>
            <li><a href="<?php echo esc_url(aicc_url($slug)); ?>"><?php echo esc_html($p['title']); ?></a></li>
          <?php endforeach; ?>
          <li><a href="<?php echo esc_url(aicc_product_url()); ?>">Orvec Health</a></li>
        </ul>
      </div>
      <div>
        <h4>Site</h4>
        <ul>
          <li><a href="<?php echo esc_url(aicc_url('directory')); ?>">Directory</a></li>
          <?php foreach (aicc_feeder_sections() as $sec => $hub): if (!aicc_feeder_articles_in($sec)) continue; ?>
          <li><a href="<?php echo esc_url(aicc_url($sec)); ?>"><?php echo esc_html($hub['title']); ?></a></li>
          <?php endforeach; ?>
          <li><a href="<?php echo esc_url(aicc_url('privacy-policy')); ?>">Privacy policy</a></li>
        </ul>
      </div>
    </div>
    <div class="legal">
      <span>© <?php echo esc_html(date('Y')); ?> <?php echo esc_html(AICC_NAME); ?></span>
      <span>General information, not medical, legal or billing advice. Check your own situation with your compliance advisor.</span>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
