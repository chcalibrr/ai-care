<?php
// Guides hub (/guides/): evergreen reference pages from inc/pages.php. Dated posts live on the blog (home.php).
get_header(); $pid = get_queried_object_id(); ?>
<section class="page-hero dotted">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <span>Guides</span></nav>
    <span class="label">Guides</span>
    <h1><?php echo esc_html(aicc_meta('aicc_h1', $pid) ?: 'Guides'); ?></h1>
    <p class="lead"><?php echo esc_html(aicc_meta('aicc_desc', $pid)); ?></p>
  </div>
</section>
<section class="section-tight" style="padding-top:20px">
  <div class="wrap">
    <div class="grid-3">
      <?php $aicc_g = array_keys(array_filter(aicc_pages(), function ($p) { return !empty($p['guide']); })); foreach (array_merge($aicc_g, ['apcm', 'apcm-software', 'solutions/chronic-care-management', 'solutions/transitional-care-management', 'solutions/remote-patient-monitoring', 'solutions/referral-follow-up', 'patient-care-coordination']) as $slug): $p = aicc_pages()[$slug]; ?>
        <a class="card" href="<?php echo esc_url(aicc_url($slug)); ?>"><span class="top"></span><h3 style="margin-top:14px"><?php echo esc_html($p['h1'] ?? $p['title']); ?></h3><p><?php echo esc_html($p['desc']); ?></p><span class="arrow">Read →</span></a>
      <?php endforeach; ?>
    </div>
    <?php $recent = get_posts(['numberposts' => 3, 'post_status' => 'publish']); if ($recent): ?>
      <h2 style="margin:64px 0 20px">From the blog</h2>
      <div class="posts">
        <?php foreach ($recent as $rp): ?>
          <a class="card" href="<?php echo esc_url(get_permalink($rp)); ?>"><span class="top"></span>
            <div class="code" style="margin-top:14px"><?php echo esc_html(get_the_date('M j, Y', $rp)); ?></div>
            <h3><?php echo esc_html(get_the_title($rp)); ?></h3>
            <p><?php echo esc_html(get_post_meta($rp->ID, 'aicc_desc', true)); ?></p>
            <span class="arrow">Read →</span></a>
        <?php endforeach; ?>
      </div>
      <p style="margin-top:24px"><a href="<?php echo esc_url(aicc_url('blog')); ?>">All blog posts →</a></p>
    <?php endif; ?>
  </div>
</section>
<?php get_footer();
