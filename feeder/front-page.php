<?php
/** Feeder site (aicarecoordinator.com) home: one long reference guide. Body is content/feeder/home.html. */
if (!defined('ABSPATH')) exit;
get_header();
$id = (int) get_option('page_on_front');
$guides = array_filter(aicc_feeder_pages(), function ($p) { return !empty($p['guide']); });
?>
<section class="page-hero dotted">
  <div class="wrap">
    <span class="label">Guide for primary care practices</span>
    <h1>AI care coordinator: what it is and how primary care practices use one</h1>
    <div class="answer">An AI care coordinator is software that makes the routine patient calls a care coordinator would: enrolling Medicare patients in care programs with recorded consent, monthly check-ins, calls after a hospital discharge, and the notes that go with them. It follows the practice's protocols and hands anything clinical to the practice's own clinicians.</div>
  </div>
</section>
<article class="prose">
  <?php
  // Read straight from the theme so the home guide can't drift from the repo.
  echo do_shortcode(file_get_contents(get_template_directory() . '/content/feeder/home.html'));
  ?>
  <?php if ($guides): ?>
  <h2 id="guides">Guides</h2>
  <ul>
    <?php foreach ($guides as $slug => $p): ?>
      <li><a href="<?php echo esc_url(aicc_url($slug)); ?>"><?php echo esc_html($p['h1'] ?? $p['title']); ?></a><?php if (!empty($p['blurb'])) echo ': ' . esc_html($p['blurb']); ?></li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>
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
