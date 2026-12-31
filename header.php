<?php if (aicc_is_feeder()) { get_template_part('feeder/header'); return; } ?>
<!doctype html>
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
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(AICC_NAME); ?> home"><?php echo aicc_logo_svg(); ?><span>Orvec <b>Health</b></span></a>
    <ul class="menu" data-menu>
      <li><a href="<?php echo esc_url(aicc_url('apcm')); ?>">APCM</a></li>
      <li class="has-sub has-mega"><a href="<?php echo esc_url(aicc_url('solutions')); ?>" aria-haspopup="true">Solutions</a>
        <div class="mega sol-mega">
          <a class="mega-feature" href="<?php echo esc_url(aicc_url('apcm')); ?>"><span class="mega-ic"><?php echo aicc_feeder_icon('compass'); ?></span><span><strong>APCM, end to end</strong><span>Enrollment, monthly check-ins and billing reports for G0556, G0557 and G0558. Where most practices start.</span></span></a>
          <?php foreach (aicc_solution_groups() as $g => $t): ?>
          <div class="mega-col">
            <p class="mega-head"><span class="mega-ic"><?php echo aicc_feeder_icon($t['icon']); ?></span><?php echo esc_html($t['title']); ?></p>
            <ul>
              <?php foreach (aicc_solutions_in($g) as $slug => $p): ?>
              <li><a href="<?php echo esc_url(aicc_url($slug)); ?>"><?php echo esc_html($p['title']); ?></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php endforeach; ?>
          <a class="mega-all" href="<?php echo esc_url(aicc_url('solutions')); ?>">All solutions <?php echo aicc_icon('arrow'); ?></a>
        </div>
      </li>
      <li><a href="<?php echo esc_url(home_url('/#how')); ?>">How it works</a></li>
      <li class="has-sub"><a href="<?php echo esc_url(aicc_url('guides')); ?>">Resources</a>
        <ul class="sub">
          <?php foreach (aicc_pages() as $slug => $p): if (($p['nav'] ?? '') !== 'resources') continue; ?>
            <li><a href="<?php echo esc_url(aicc_url($slug)); ?>"><strong><?php echo esc_html($p['title']); ?></strong><span><?php echo esc_html($p['blurb']); ?></span></a></li>
          <?php endforeach; ?>
          <li><a href="<?php echo esc_url(aicc_url('guides')); ?>"><strong>Guides</strong><span>APCM billing, eligibility and consent</span></a></li>
          <li><a href="<?php echo esc_url(aicc_url('blog')); ?>"><strong>Blog</strong><span>Outreach, wellness visits and follow-up</span></a></li>
        </ul>
      </li>
      <li><a href="<?php echo esc_url(aicc_url('pricing')); ?>">Pricing</a></li>
      <li><a href="<?php echo esc_url(aicc_url('security')); ?>">Security</a></li>
    </ul>
    <div class="nav-cta">
      <a class="btn btn-text" href="<?php echo esc_url(home_url('/#listen')); ?>">Hear a call</a>
      <a class="btn btn-primary" href="<?php echo esc_url(aicc_url('book-a-demo')); ?>">Book a demo</a>
      <button class="nav-toggle" type="button" aria-label="Open menu" data-toggle><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
<main id="main">
