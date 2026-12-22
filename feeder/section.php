<?php
/** Feeder section hub (/news/, /blog/): intro from the page body, then its articles newest first. */
if (!defined('ABSPATH')) exit;
get_header();
while (have_posts()): the_post();
$id = get_the_ID();
$sec = get_page_uri($id);
$arts = aicc_feeder_articles_in($sec);
?>
<section class="page-hero dotted">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <span><?php the_title(); ?></span></nav>
    <span class="label"><?php echo esc_html(aicc_meta('aicc_label', $id) ?: get_the_title()); ?></span>
    <h1><?php echo esc_html(aicc_meta('aicc_h1', $id) ?: get_the_title()); ?></h1>
    <?php if ($d = aicc_meta('aicc_desc', $id)): ?><div class="answer"><?php echo esc_html($d); ?></div><?php endif; ?>
  </div>
</section>
<section class="art-list">
  <?php if (trim(get_the_content())): ?><div class="prose" style="padding:0 0 24px"><?php the_content(); ?></div><?php endif; ?>
  <ul>
    <?php foreach ($arts as $key => $a): ?>
      <li>
        <a href="<?php echo esc_url(aicc_url($key)); ?>">
          <span class="art-meta"><?php echo esc_html(($a['label'] ?? get_the_title()) . ' · ' . wp_date('M j, Y', strtotime(($a['date'] ?? gmdate('Y-m-d')) . ' 12:00:00 UTC'))); ?></span>
          <strong><?php echo esc_html($a['h1'] ?? $a['title']); ?></strong>
          <?php if (!empty($a['desc'])): ?><span class="art-desc"><?php echo esc_html($a['desc']); ?></span><?php endif; ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endwhile; get_footer();
