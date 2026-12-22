<?php
/** Feeder /directory/: vendor list from content/feeder/directory.json, then the page body (types, how to choose, FAQ). */
if (!defined('ABSPATH')) exit;
get_header();
while (have_posts()): the_post();
$id = get_the_ID();
$vendors = aicc_feeder_vendors();
$type_names = ['ai' => 'AI care coordinator', 'software' => 'Software', 'team' => 'Outsourced team'];
$programs = [];
foreach ($vendors as $v) foreach (($v['programs'] ?? []) as $pg) $programs[$pg] = true;
$order = ['APCM', 'CCM', 'PCM', 'TCM', 'RPM', 'RTM', 'BHI', 'AWV'];
$programs = array_values(array_filter($order, function ($p) use ($programs) { return isset($programs[$p]); }));
?>
<section class="page-hero dotted">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <span>Directory</span></nav>
    <span class="label"><?php echo esc_html(aicc_meta('aicc_label', $id) ?: 'Directory'); ?></span>
    <h1><?php echo esc_html(aicc_meta('aicc_h1', $id) ?: get_the_title()); ?></h1>
    <?php if ($a = aicc_meta('aicc_answer', $id)): ?><div class="answer"><?php echo esc_html($a); ?></div><?php endif; ?>
  </div>
</section>
<section class="dir" data-dir>
  <div class="dir-filters" role="group" aria-label="Filter vendors">
    <button type="button" class="dir-chip is-on" data-f="all">All <span><?php echo count($vendors); ?></span></button>
    <?php foreach ($type_names as $k => $n): $c = count(array_filter($vendors, function ($v) use ($k) { return in_array($k, $v['types'] ?? [], true); })); if (!$c) continue; ?>
      <button type="button" class="dir-chip" data-f="type:<?php echo esc_attr($k); ?>"><?php echo esc_html($n); ?> <span><?php echo (int) $c; ?></span></button>
    <?php endforeach; ?>
    <span class="dir-sep" aria-hidden="true"></span>
    <?php foreach ($programs as $pg): ?>
      <button type="button" class="dir-chip" data-f="prog:<?php echo esc_attr($pg); ?>"><?php echo esc_html($pg); ?></button>
    <?php endforeach; ?>
  </div>
  <ul class="dir-list">
    <?php foreach ($vendors as $v):
      $featured = !empty($v['featured']);
      $types = $v['types'] ?? []; $progs = $v['programs'] ?? [];
      $rel = $featured ? '' : ' rel="nofollow noopener" target="_blank"';
      $host = preg_replace('/^www\./', '', (string) parse_url($v['url'] ?? '', PHP_URL_HOST));
    ?>
    <li class="dir-item<?php echo $featured ? ' is-featured' : ''; ?>" data-types="<?php echo esc_attr(implode(' ', $types)); ?>" data-progs="<?php echo esc_attr(implode(' ', $progs)); ?>">
      <div class="dir-head">
        <h3><a href="<?php echo esc_url($v['url']); ?>"<?php echo $rel; ?>><?php echo esc_html($v['name']); ?></a></h3>
        <?php if ($featured): ?><span class="dir-tag dir-tag-featured">Featured</span><?php endif; ?>
        <?php foreach ($types as $t): if (isset($type_names[$t])): ?><span class="dir-tag"><?php echo esc_html($type_names[$t]); ?></span><?php endif; endforeach; ?>
      </div>
      <p><?php echo esc_html($v['summary'] ?? ''); ?></p>
      <div class="dir-meta">
        <?php if ($progs): ?><span class="dir-progs"><?php foreach ($progs as $pg): ?><b><?php echo esc_html($pg); ?></b><?php endforeach; ?></span><?php endif; ?>
        <?php if (!empty($v['for'])): ?><span>For <?php echo esc_html(lcfirst($v['for'])); ?></span><?php endif; ?>
        <span><?php echo esc_html($host); ?></span>
        <?php if (!empty($v['checked'])): ?><span>Checked <?php echo esc_html(wp_date('M j, Y', strtotime($v['checked'] . ' 12:00:00 UTC'))); ?></span><?php endif; ?>
      </div>
    </li>
    <?php endforeach; ?>
  </ul>
  <p class="dir-empty" hidden>No vendors match that filter.</p>
</section>
<article class="prose">
  <?php the_content(); ?>
  <p class="updated">Last updated <?php echo esc_html(wp_date('F j, Y', filemtime(get_template_directory() . '/content/feeder/directory.json'))); ?></p>
</article>
<script>
(function(){var r=document.querySelector('[data-dir]');if(!r)return;var chips=r.querySelectorAll('.dir-chip'),items=r.querySelectorAll('.dir-item'),empty=r.querySelector('.dir-empty');
chips.forEach(function(c){c.addEventListener('click',function(){chips.forEach(function(x){x.classList.remove('is-on')});c.classList.add('is-on');var f=c.getAttribute('data-f'),n=0;
items.forEach(function(it){var ok=f==='all'||(f.indexOf('type:')===0&&(' '+it.dataset.types+' ').indexOf(' '+f.slice(5)+' ')>-1)||(f.indexOf('prog:')===0&&(' '+it.dataset.progs+' ').indexOf(' '+f.slice(5)+' ')>-1);it.hidden=!ok;if(ok)n++;});empty.hidden=n>0;});});})();
</script>
<?php endwhile; get_footer();
