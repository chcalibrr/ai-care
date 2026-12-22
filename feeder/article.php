<?php
/** Feeder news or blog article (/news/{slug}/, /blog/{slug}/). */
if (!defined('ABSPATH')) exit;
get_header();
while (have_posts()): the_post();
$id = get_the_ID();
$uri = get_page_uri($id);
$a = aicc_feeder_pages()[$uri] ?? [];
$sec = $a['parent'] ?? '';
$hub = aicc_feeder_sections()[$sec]['title'] ?? '';
?>
<section class="page-hero dotted">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <a href="<?php echo esc_url(aicc_url($sec)); ?>"><?php echo esc_html($hub); ?></a></nav>
    <span class="label"><?php echo esc_html((aicc_meta('aicc_label', $id) ?: $hub) . ' · ' . get_the_date('F j, Y')); ?></span>
    <h1><?php echo esc_html(aicc_meta('aicc_h1', $id) ?: get_the_title()); ?></h1>
    <?php if ($ans = aicc_meta('aicc_answer', $id)): ?><div class="answer"><?php echo esc_html($ans); ?></div><?php endif; ?>
  </div>
</section>
<article class="prose">
  <?php the_content(); ?>
  <?php echo aicc_cta_html(); ?>
  <p class="updated">Updated <?php echo esc_html(get_the_modified_date('F j, Y')); ?></p>
</article>
<?php endwhile; get_footer();
