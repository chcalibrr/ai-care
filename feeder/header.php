<?php
/** Feeder site (aicarecoordinator.com) header. See inc/feeder.php. */
if (!defined('ABSPATH')) exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sr-only" href="#main">Skip to content</a>
<header class="site-header" data-header>
  <div class="wrap nav">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(AICC_NAME); ?> home"><?php echo aicc_feeder_mark(); ?><span>AI Care <b>Coordinator</b></span></a>
    <ul class="menu" data-menu>
      <li><a href="<?php echo esc_url(home_url('/#what-it-does')); ?>">What it does</a></li>
      <li><a href="<?php echo esc_url(home_url('/#programs')); ?>">Medicare programs</a></li>
      <li><a href="<?php echo esc_url(home_url('/#evaluate')); ?>">How to evaluate one</a></li>
      <?php $aicc_guides = array_filter(aicc_feeder_pages(), function ($p) { return !empty($p['guide']); }); if ($aicc_guides): ?>
      <li class="has-sub"><a href="<?php echo esc_url(home_url('/#guides')); ?>">Guides</a>
        <ul class="sub">
          <?php foreach ($aicc_guides as $slug => $p): ?>
            <li><a href="<?php echo esc_url(aicc_url($slug)); ?>"><strong><?php echo esc_html($p['title']); ?></strong><span><?php echo esc_html($p['blurb'] ?? ''); ?></span></a></li>
          <?php endforeach; ?>
        </ul>
      </li>
      <?php endif; ?>
      <li><a href="<?php echo esc_url(aicc_url('directory')); ?>">Directory</a></li>
      <?php foreach (aicc_feeder_sections() as $sec => $hub): if (!aicc_feeder_articles_in($sec)) continue; ?>
      <li><a href="<?php echo esc_url(aicc_url($sec)); ?>"><?php echo esc_html($hub['title']); ?></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="nav-cta">
      <a class="btn btn-ghost" href="<?php echo esc_url(aicc_product_url()); ?>">See an example</a>
      <button class="nav-toggle" type="button" aria-label="Open menu" data-toggle><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
<main id="main">
