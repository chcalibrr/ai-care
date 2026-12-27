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
      <?php $aicc_topics = aicc_feeder_topics(); foreach (aicc_feeder_menus() as $menu => $menu_title): $cols = array_filter($aicc_topics, function ($t) use ($menu) { return $t['menu'] === $menu; }); if (!$cols) continue; ?>
      <li class="has-sub has-mega"><a href="<?php echo esc_url(home_url('/#topics')); ?>" aria-haspopup="true"><?php echo esc_html($menu_title); ?></a>
        <div class="mega">
          <?php foreach ($cols as $key => $t): ?>
          <div class="mega-col">
            <p class="mega-head"><span class="mega-ic"><?php echo aicc_feeder_icon($t['icon']); ?></span><?php echo esc_html($t['title']); ?></p>
            <p class="mega-desc"><?php echo esc_html($t['desc']); ?></p>
            <ul>
              <?php foreach (aicc_feeder_topic_links($key, 4) as $l): ?>
              <li><a href="<?php echo esc_url($l[1]); ?>"><?php echo esc_html($l[0]); ?></a></li>
              <?php endforeach; ?>
              <?php if (!empty($t['all'])): ?><li><a class="mega-all" href="<?php echo esc_url(home_url($t['all'][1])); ?>"><?php echo esc_html($t['all'][0]); ?></a></li><?php endif; ?>
            </ul>
          </div>
          <?php endforeach; ?>
        </div>
      </li>
      <?php endforeach; ?>
      <li><a href="<?php echo esc_url(aicc_url('directory')); ?>">Directory</a></li>
      <?php foreach (['news', 'blog'] as $sec): if (!aicc_feeder_articles_in($sec)) continue; ?>
      <li><a href="<?php echo esc_url(aicc_url($sec)); ?>"><?php echo esc_html(aicc_feeder_sections()[$sec]['title']); ?></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="nav-cta">
      <a class="btn btn-ghost" href="<?php echo esc_url(aicc_product_url()); ?>">See an example</a>
      <button class="nav-toggle" type="button" aria-label="Open menu" data-toggle><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
<main id="main">
