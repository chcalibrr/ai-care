<?php
/** Feeder site (aicarecoordinator.com) home: short answer, topic hubs, latest articles, then the reference guide (content/feeder/home.html). */
if (!defined('ABSPATH')) exit;
get_header();
$id = (int) get_option('page_on_front');
$chips = [
    ['APCM vs CCM vs PCM', aicc_url('apcm-vs-ccm-vs-pcm')],
    ['TCM 2-day call', aicc_url('blog/tcm-two-business-day-contact')],
    ['2027 fee schedule', aicc_url('news/cy-2027-physician-fee-schedule-final-rule')],
    ['Vendor directory', aicc_url('directory')],
];
$sections = aicc_feeder_sections();
?>
<section class="page-hero dotted">
  <div class="wrap">
    <span class="label">Guide for primary care practices</span>
    <h1>AI care coordinator: what it is and how primary care practices use one</h1>
    <div class="answer">An AI care coordinator is software that makes the routine patient calls a care coordinator would: enrolling Medicare patients in care programs with recorded consent, monthly check-ins, calls after a hospital discharge, and the notes that go with them. It follows the practice's protocols and hands anything clinical to the practice's own clinicians.</div>
    <div class="hub-chips"><span>Popular:</span><?php foreach ($chips as $c): ?><a href="<?php echo esc_url($c[1]); ?>"><?php echo esc_html($c[0]); ?></a><?php endforeach; ?></div>
  </div>
</section>
<section class="hub" id="topics">
  <div class="wrap">
    <div class="hub-title"><h2>Browse by topic</h2><p>Each topic has the guides, news and how-tos for that part of care coordination.</p></div>
    <div class="hub-grid">
      <?php foreach (aicc_feeder_topics() as $key => $t): ?>
      <div class="hub-card">
        <span class="hub-ic"><?php echo aicc_feeder_icon($t['icon']); ?></span>
        <h3><?php echo esc_html($t['title']); ?></h3>
        <p><?php echo esc_html($t['desc']); ?></p>
        <ul>
          <?php foreach (aicc_feeder_topic_links($key, 5) as $l): ?><li><a href="<?php echo esc_url($l[1]); ?>"><?php echo esc_html($l[0]); ?></a></li><?php endforeach; ?>
        </ul>
        <?php if (!empty($t['all'])): ?><a class="hub-all" href="<?php echo esc_url(home_url($t['all'][1])); ?>"><?php echo esc_html($t['all'][0]); ?> <?php echo aicc_icon('arrow'); ?></a><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="hub hub-latest">
  <div class="wrap">
    <div class="hub-title"><h2>Latest</h2><p>Medicare rule changes and practical how-tos for running care management, newest first.</p></div>
    <div class="hub-news">
      <?php foreach (aicc_feeder_latest(3) as $key => $a): $sec = strtok($key, '/'); ?>
      <a class="news-card" href="<?php echo esc_url(aicc_url($key)); ?>">
        <span class="news-meta"><b><?php echo esc_html($sections[$sec]['title'] ?? ''); ?></b> <?php echo esc_html(wp_date('M j, Y', strtotime(($a['date'] ?? gmdate('Y-m-d')) . ' 12:00:00 UTC'))); ?></span>
        <strong><?php echo esc_html($a['title']); ?></strong>
        <span class="news-desc"><?php echo esc_html($a['desc'] ?? ''); ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <p class="hub-more"><?php $first = true; foreach ($sections as $sec => $hub): if (!aicc_feeder_articles_in($sec)) continue; ?><?php if (!$first) echo '<span aria-hidden="true">·</span>'; $first = false; ?><a href="<?php echo esc_url(aicc_url($sec)); ?>"><?php echo esc_html(['news' => 'All news', 'press' => 'All press releases', 'blog' => 'All blog posts'][$sec] ?? $hub['title']); ?></a><?php endforeach; ?></p>
  </div>
</section>
<article class="prose">
  <?php
  // Read straight from the theme so the home guide can't drift from the repo.
  echo do_shortcode(file_get_contents(get_template_directory() . '/content/feeder/home.html'));
  ?>
  <h2 id="faq">Frequently asked questions</h2>
  <div class="faq">
    <?php foreach (aicc_feeder_faqs() as $f): ?>
      <details><summary><?php echo esc_html($f[0]); ?></summary><div><?php echo wp_kses_post($f[1]); ?></div></details>
    <?php endforeach; ?>
  </div>
  <div class="sources"><h2>Sources</h2><ol>
    <li><a href="https://www.cms.gov/medicare/payment/fee-schedules/physician-fee-schedule/advanced-primary-care-management-services" rel="nofollow noopener" target="_blank">CMS: Advanced Primary Care Management Services</a></li>
    <li><a href="https://www.aafp.org/practice-operations/billing-and-coding/advanced-primary-care-management" rel="nofollow noopener" target="_blank">AAFP: Using APCM codes G0556, G0557 and G0558</a></li>
    <li><a href="https://www.cms.gov/files/document/chronic-care-management-faqs.pdf" rel="nofollow noopener" target="_blank">CMS: Chronic Care Management FAQs</a></li>
    <li><a href="https://www.hhs.gov/guidance/sites/default/files/hhs-guidance-documents/CMS/mln908628_08_2025_transitional_care_management_final.pdf" rel="nofollow noopener" target="_blank">CMS: Transitional Care Management Services (MLN908628)</a></li>
    <li><a href="https://www.aafp.org/practice-operations/billing-and-coding/transitional-care-management" rel="nofollow noopener" target="_blank">AAFP: Transitional care management codes and toolkit</a></li>
  </ol></div>
  <p class="updated">Last updated <?php echo esc_html(wp_date('F j, Y', filemtime(get_template_directory() . '/content/feeder/home.html'))); ?></p>
</article>
<?php get_footer();
