<?php
/** /solutions/: APCM first, then every other program by group, then the page body (FAQ, sources). */
get_header();
while (have_posts()): the_post();
    $id = get_the_ID();
    $h1 = aicc_meta('aicc_h1', $id) ?: get_the_title();
    $label = aicc_meta('aicc_label', $id);
    $answer = aicc_meta('aicc_answer', $id);
?>
<section class="page-hero dotted">
  <span class="blob b2" style="opacity:.4"></span>
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <span><?php the_title(); ?></span></nav>
    <?php if ($label): ?><span class="label"><?php echo esc_html($label); ?></span><?php endif; ?>
    <h1><?php echo esc_html($h1); ?></h1>
    <?php if ($answer): ?><div class="answer"><?php echo esc_html($answer); ?></div><?php endif; ?>
    <div class="hero-ctas" style="margin-top:28px"><a class="btn btn-primary" href="<?php echo esc_url(aicc_url('book-a-demo')); ?>">Book a demo <?php echo aicc_icon('arrow'); ?></a><a class="btn btn-ghost" href="<?php echo esc_url(home_url('/#listen')); ?>"><span class="dot"><?php echo aicc_icon('play'); ?></span>Hear a call</a></div>
  </div>
</section>
<section class="section-tight">
  <div class="wrap">
    <div class="fluted soft sol-feature reveal">
      <div class="fl-ribs" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
      <div>
        <span class="label">Start here</span>
        <h2>APCM, run end to end</h2>
        <p>Medicare pays your practice every month to manage care between visits for each patient who agrees. Most eligible patients never get it because the calls take too many staff. Orvec Health makes every one of them.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="<?php echo esc_url(aicc_url('apcm')); ?>">How we run APCM <?php echo aicc_icon('arrow'); ?></a><a class="btn btn-ghost" href="<?php echo esc_url(aicc_url('revenue-calculator')); ?>">Estimate your revenue</a></div>
      </div>
      <ul>
        <li><?php echo aicc_icon('check'); ?>Finds eligible Medicare patients and enrolls them by phone with recorded consent</li>
        <li><?php echo aicc_icon('check'); ?>Checks in with every enrolled patient each month and updates the care plan</li>
        <li><?php echo aicc_icon('check'); ?>Sends red flags to your clinicians and gives billing a monthly report for G0556, G0557 and G0558</li>
      </ul>
    </div>
    <?php foreach (aicc_solution_groups() as $g => $t): $items = aicc_solutions_in($g); if (!$items) continue; ?>
    <div class="sol-group reveal">
      <div class="sol-group-head"><span class="mega-ic"><?php echo aicc_feeder_icon($t['icon']); ?></span><h2><?php echo esc_html($t['title']); ?></h2></div>
      <p><?php echo esc_html($t['desc']); ?></p>
      <div class="sol-grid">
        <?php foreach ($items as $slug => $p): ?>
        <a class="sol-card" href="<?php echo esc_url(aicc_url($slug)); ?>"><strong><?php echo esc_html($p['title']); ?></strong><span><?php echo esc_html($p['blurb']); ?></span><em>Learn more <?php echo aicc_icon('arrow'); ?></em></a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<article class="prose">
  <?php the_content(); ?>
  <p class="updated">Last updated <?php echo esc_html(get_the_modified_date('F j, Y')); ?></p>
</article>
<?php endwhile; get_footer();
