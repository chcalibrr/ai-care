<?php
/**
 * Two sites, one theme.
 *
 * orvec.ai is the product site (Orvec Health). aicarecoordinator.com is a neutral guide site (the "feeder")
 * that teaches practices about AI care coordinators and links to Orvec Health. Both WordPress installs run
 * this same theme; which site we are is decided by the install's home URL, so nothing has to be configured.
 *
 * On the feeder:
 *  - pages come from aicc_feeder_pages() and content/feeder/{slug}.html instead of the product manifest,
 *  - header, footer and home page come from feeder/*.php,
 *  - any old product page, blog post or the blog index still in its database redirects (301) to the same
 *    path on orvec.ai, so old links and Search Console history carry over and nothing is duplicated,
 *  - there are no demo forms, prices or "book a demo" buttons; the one outbound call to action is a plain
 *    link to orvec.ai.
 */
if (!defined('ABSPATH')) exit;

define('AICC_PRODUCT_URL', 'https://orvec.ai');
define('AICC_FEEDER_URL', 'https://aicarecoordinator.com');

function aicc_is_feeder() {
    static $is = null;
    if ($is === null) {
        $host = strtolower((string) parse_url(home_url(), PHP_URL_HOST));
        $is = (bool) preg_match('/(^|\.)aicarecoordinator\.com$/', $host);
    }
    return $is;
}

/** Link to a page on the product site, e.g. aicc_product_url('apcm'). */
function aicc_product_url($slug = '') {
    $slug = trim($slug, '/');
    return AICC_PRODUCT_URL . '/' . ($slug === '' || $slug === 'home' ? '' : $slug . '/');
}

/** Link to a page on the feeder site. */
function aicc_feeder_url($slug = '') {
    $slug = trim($slug, '/');
    return AICC_FEEDER_URL . '/' . ($slug === '' || $slug === 'home' ? '' : $slug . '/');
}

/**
 * Feeder page manifest. Same fields as aicc_pages(). Bodies live in content/feeder/{slug}.html.
 * Add a guide: add an entry with 'guide' => true and write content/feeder/{slug}.html.
 */
function aicc_feeder_pages() {
    return [
        'home' => [
            'title' => 'Home',
            'seo_title' => 'AI Care Coordinator: What It Is and How Primary Care Practices Use One',
            'desc' => 'What an AI care coordinator does for a primary care practice, which Medicare programs it supports (APCM, CCM, TCM, RPM), what stays with your clinicians and how to evaluate one.',
            'order' => 0,
        ],
        'directory' => [
            'title' => 'Directory',
            'h1' => 'AI care coordinator and care management vendors',
            'seo_title' => 'AI Care Coordinator Directory: APCM, CCM and RPM Vendors for Primary Care',
            'desc' => 'Vendors that run care management for primary care practices: AI care coordinators, care management software and outsourced care teams, with the Medicare programs each one names.',
            'label' => 'Directory',
            'answer' => 'Care management vendors fall into three groups: AI care coordinators that make the patient calls themselves, software your own staff uses, and outsourced nurse teams that work in your EHR. Most name the Medicare programs they support (APCM, CCM, TCM, RPM) on their own sites; the list below shows which.',
            'order' => 150, 'section' => 'directory',
        ],
        'apcm-vs-ccm-vs-pcm' => [
            'title' => 'APCM vs CCM vs PCM',
            'h1' => 'APCM vs CCM vs PCM: the differences, codes and same-month rules',
            'seo_title' => 'APCM vs CCM vs PCM: Differences, Codes and Billing Rules',
            'desc' => 'APCM, CCM and PCM compared: who qualifies, codes, time requirements, who bills them, and whether they can be billed in the same month for one patient.',
            'label' => 'Medicare programs',
            'answer' => 'APCM (G0556-G0558) is a monthly bundle for any consenting Medicare patient whose practitioner runs their primary care, with no minutes to count. CCM (99490 and related codes) is time-based care management for patients with two or more chronic conditions. PCM (99424-99427) is time-based care management for one complex condition, often billed by specialists. The practitioner who bills APCM cannot bill CCM or PCM for the same patient in the same month.',
            'blurb' => 'Who qualifies, codes and same-month rules',
            'order' => 20, 'guide' => true, 'topic' => 'programs',
        ],
        'care-coordination-technology' => [
            'title' => 'Care coordination technology',
            'h1' => 'Care coordination technology: what it is, the main tools and how they fit together',
            'seo_title' => 'What Is Care Coordination Technology? Tools and Standards',
            'desc' => 'What care coordination technology is: EHR care management modules, HIE and ADT alerts, referral tracking, population health platforms, RPM, outreach tools and AI care coordinators.',
            'label' => 'Care coordination',
            'answer' => 'Care coordination technology is the software that moves patient information between care settings and turns follow-up into assigned, documented work: EHR care management modules, health information exchange and hospital discharge alerts, referral tracking, population health platforms, remote monitoring, patient outreach tools and AI care coordinators. Most primary care practices use several of these together, connected to the EHR.',
            'blurb' => 'The main tools, standards and how to choose',
            'order' => 30, 'guide' => true, 'topic' => 'choosing',
        ],
        'privacy-policy' => [
            'title' => 'Privacy Policy',
            'h1' => 'Privacy policy',
            'seo_title' => 'Privacy Policy | AI Care Coordinator',
            'desc' => 'How this website handles information.',
            'order' => 200, 'noindex' => true,
        ],
    ] + aicc_feeder_section_pages();
}

/**
 * Feeder news and blog. One entry per article, keyed 'news/{slug}' or 'blog/{slug}', body in
 * content/feeder/news/{slug}.html or content/feeder/blog/{slug}.html. 'date' is the publish date (Y-m-d).
 * News: dated, factual updates (CMS rules, new codes, payment changes) with the source linked.
 * Blog: practical how-to articles for practices. Both stay neutral, like the guides (skill section 0).
 * Press ('press/{slug}'): either another company's release, summarized in our own words with
 * 'source' => ['name' => publisher, 'url' => original release, 'date' => Y-m-d] (never the full text), or an
 * Orvec Health release in full with 'publisher' => 'Orvec Health'.
 * A section's hub page (/news/, /blog/) and its menu link appear once it has at least one article.
 */
function aicc_feeder_articles() {
    return [
        'blog/colorectal-cancer-screening-outreach-call' => [
            'topic' => 'programs',
            'title' => 'What to say when calling a patient about an overdue colorectal cancer screening',
            'h1' => 'What to say when calling a patient about an overdue colorectal cancer screening',
            'seo_title' => 'Colorectal Cancer Screening Outreach Call: What to Say',
            'desc' => 'A step-by-step call script for patients overdue for colorectal cancer screening: opening, identity check, test options, objections, voicemail, Medicare coverage.',
            'label' => 'Care gaps',
            'answer' => 'Say who you are and which doctor\'s office is calling, confirm you have the right person, then say the doctor wants every patient their age up to date and their record shows the screening is due. Offer the tests your clinicians approve (usually a home stool test or a colonoscopy), book it or mail the kit during the call, and record the outcome. Leave the test name out of voicemails.',
            'date' => '2027-01-01',
        ],
        'blog/how-many-patients-can-one-care-coordinator-manage' => [
            'topic' => 'choosing',
            'title' => 'How many patients can one care coordinator manage?',
            'h1' => 'How many patients can one care coordinator manage?',
            'seo_title' => 'How Many Patients Can One Care Coordinator Manage?',
            'desc' => 'Care coordinator caseload benchmarks from AHRQ and state guides (25 to 500 patients), assigned vs active patients, and how to size CCM and APCM caseloads by time.',
            'label' => 'Staffing',
            'answer' => 'Published guides put one full-time care coordinator at about 50 to 150 patients when patients are complex and contact is often in person, and about 200 to 500 when most patients are moderate risk and contact is by phone. For monthly Medicare programs like CCM and APCM, divide the coordinator\'s patient hours by the time one patient-month really takes; at about 30 minutes per patient-month that is roughly 240 patients.',
            'date' => '2026-12-31',
        ],
        'blog/why-patients-dont-answer-calls-from-doctors-office' => [
            'topic' => 'programs',
            'title' => 'Why Medicare patients don\'t answer calls from their doctor\'s office',
            'h1' => 'Why Medicare patients don\'t answer calls from their doctor\'s office, and what helps',
            'seo_title' => 'Why Patients Don\'t Answer Calls From the Doctor\'s Office',
            'desc' => 'Why older patients ignore calls from their practice (unknown number, Spam Likely labels, scam fear) and what helps: one known number, the right voicemail, an attempt routine.',
            'label' => 'Patient outreach',
            'answer' => 'Most Medicare patients don\'t answer because they can\'t tell the call is from their doctor: an unknown number, a "Spam Likely" label and years of scam calls aimed at older adults. What helps most is calling from one number the patient knows, leaving a short voicemail that names the doctor and gives the office number to call back, and telling the patient at the visit that the call is coming.',
            'date' => '2026-12-29',
        ],
        'blog/canceled-specialist-appointment-referral' => [
            'topic' => 'transitions',
            'title' => 'How to catch a canceled specialist appointment and reopen the referral',
            'h1' => 'How to catch a canceled specialist appointment and reopen the referral',
            'seo_title' => 'Canceled Specialist Appointment: How to Reopen the Referral',
            'desc' => 'How a referring practice detects canceled or missed specialist visits (four checks on open referrals) and reopens the referral: call, rebook, recheck auth, close with a reason.',
            'label' => 'Referrals',
            'answer' => 'Keep every referral open until a consult note or a "did not attend" notice comes back, and check open referrals on a schedule: was a date booked, is it still on, did the visit happen, did the note arrive. When a check turns up a cancellation, set the status, call the patient within a few days, rebook or redirect, recheck any prior authorization, and tell the referring clinician if it matters clinically.',
            'date' => '2026-12-28',
        ],
        'blog/care-coordinator-after-prior-authorization' => [
            'topic' => 'transitions',
            'title' => 'Do care coordinators stay involved after prior authorization is approved?',
            'h1' => 'Do patient care coordinators stay involved after prior authorization is approved?',
            'seo_title' => 'Care Coordinators After Prior Authorization Is Approved',
            'desc' => 'What a care coordinator does after a prior authorization is approved: check the approval, book inside the window, track expiry, confirm the visit.',
            'label' => 'Referrals and prior auth',
            'answer' => 'Yes. Approval only covers a specific service, provider, site and date range, so the care coordinator usually stays involved: checking the approval matches the order, telling the patient, booking the service before the authorization expires, sending the authorization number to the performing office, tracking renewals and confirming the service actually happened.',
            'date' => '2026-12-27',
        ],
        'blog/tcm-two-business-day-contact' => [
            'topic' => 'transitions',
            'title' => 'How to make the TCM call within 2 business days of discharge',
            'h1' => 'How to call patients within 2 business days of hospital discharge for TCM',
            'seo_title' => 'TCM 2 Business Day Contact: How to Call After Discharge',
            'desc' => 'How to count the TCM two-business-day window (with 2027 holiday dates), an attempt routine, what the call must cover and what to document.',
            'label' => 'Transitional care',
            'answer' => 'For TCM (99495, 99496) you must reach the patient or caregiver by the end of the second business day after discharge, not counting the discharge day, weekends or holidays. The call has to be made by a practitioner or clinical staff and cover the patient\'s status and needs, not just scheduling. If you can\'t reach them, two or more separate, timely, documented attempts still let you bill when the rest of TCM is done.',
            'date' => '2026-12-26',
        ],
        'news/access-model-new-tracks-co-management-payment' => [
            'topic' => 'payment',
            'title' => 'CMS adds ACCESS Model tracks; what primary care can bill',
            'h1' => 'CMS opens new ACCESS Model tracks: what primary care practices can bill',
            'seo_title' => 'ACCESS Model New Tracks and Co-Management Payment (G0676)',
            'desc' => 'CMS opened ACCESS Model tracks for heart failure, COPD, SUD and tobacco cessation (start April 1, 2027). How primary care bills the $30 co-management fee.',
            'label' => 'Medicare models',
            'answer' => 'On December 18, 2026 CMS opened applications for five new ACCESS Model tracks (heart failure, COPD, substance use disorder, tobacco cessation, MSK follow-on) that start April 1, 2027. Primary care practices do not need to join ACCESS: they can bill a $30 Co-Management Payment (G0676, G0677, G0678) up to three times per patient per track a year for reviewing an ACCESS care update and doing at least 5 minutes of care coordination.',
            'date' => '2026-12-23',
        ],
        'news/2027-medicare-physician-payment-cut-averted' => [
            'topic' => 'payment',
            'title' => 'Congress offsets the 2027 Medicare physician payment cut',
            'h1' => 'Congress passes bill that offsets the 2027 Medicare physician payment cut',
            'seo_title' => '2027 Medicare Physician Payment Cut Averted: What Passed',
            'desc' => 'The Health Care Extenders and Improvement Act offsets the 2.31% fee schedule cut for 2027. What it means for APCM, CCM, TCM, RPM and primary care billing.',
            'label' => 'Medicare payment',
            'answer' => 'Congress passed the Health Care Extenders and Improvement Act on December 20, 2026. It adds 2.365% to the 2027 Medicare conversion factor (1.864% for qualifying APM participants), which offsets the 2.31% cut in the final rule for all of 2027. It does not change APCM, CCM, TCM or RPM billing rules. It was signed into law in late December 2026 (reported December 29).',
            'date' => '2026-12-22',
        ],
        'news/cy-2027-physician-fee-schedule-final-rule' => [
            'topic' => 'payment',
            'title' => 'CY 2027 Physician Fee Schedule final rule and care management',
            'h1' => 'CY 2027 Physician Fee Schedule final rule: what changes for APCM, CCM and RPM',
            'seo_title' => '2027 Physician Fee Schedule Final Rule: APCM, CCM and RPM',
            'desc' => 'The CY 2027 Physician Fee Schedule final rule (effective Jan 1, 2027): lower conversion factor, G2211 to modifier B1/B2, new RPM rules, APCM and CCM.',
            'label' => 'Medicare rules',
            'answer' => 'CMS released the CY 2027 Physician Fee Schedule final rule on November 4, 2026, effective January 1, 2027. The conversion factor drops to $32.6286 (-2.31%) for most clinicians, G2211 becomes modifier B1, and RPM and RTM now need an initiating visit. The CMS fact sheet lists no changes to APCM, CCM, PCM or TCM requirements.',
            'date' => '2026-12-22',
        ],
        'press/coachcare-joins-cms-access-model' => [
            'title' => 'CoachCare joins the CMS ACCESS Model',
            'h1' => 'CoachCare joins the CMS ACCESS Model for chronic care between visits',
            'seo_title' => 'CoachCare Joins CMS ACCESS Model: Press Summary',
            'desc' => 'CoachCare announced approval to join the CMS ACCESS Model for chronic care. What was announced, who it covers and how practices bill, with the original release linked.',
            'label' => 'Press summary',
            'answer' => 'CoachCare, a remote care management company, announced on December 7, 2026 that it joined the CMS ACCESS Model, a 10-year voluntary model that pays for chronic care outcomes. It says practices bill CMS for care coordination and CoachCare does not bill them.',
            'date' => '2026-12-22',
            'source' => ['name' => 'EIN Presswire', 'url' => 'https://www.einnews.com/pr_news/961021591/coachcare-joins-cms-access-model-giving-physicians-a-new-way-to-extend-ongoing-chronic-care-to-more-medicare-patients', 'date' => '2026-12-07'],
        ],
        'press/harmonycares-clinical-intelligence-ai-documentation' => [
            'title' => 'HarmonyCares adds clinical intelligence and AI documentation',
            'h1' => 'HarmonyCares adds a clinical intelligence tool and AI documentation for in-home primary care',
            'seo_title' => 'HarmonyCares AI Documentation and Beacon: Press Summary',
            'desc' => 'HarmonyCares announced Beacon, a pre-visit clinical intelligence platform, and AI visit documentation for 250+ in-home primary care providers. Summary with the original release linked.',
            'label' => 'Press summary',
            'answer' => 'HarmonyCares, an in-home primary care provider, announced on December 8, 2026 two tools for its 250+ providers: Beacon, a pre-visit patient history platform, and Marvix AI, an ambient documentation tool. It reports a 13% cut in documentation time for some providers.',
            'date' => '2026-12-22',
            'source' => ['name' => 'PR Newswire', 'url' => 'https://finance.yahoo.com/healthcare/articles/harmonycares-medical-group-advances-value-140000695.html', 'date' => '2026-12-08'],
        ],
    ];
}

/**
 * Topic hubs, laid out like a reference site: each topic has an icon, a one-line description, a few
 * hand-picked 'links', then every guide or article tagged with its key ('topic' => key in the manifests),
 * then 'also' (deep links into other pages).
 * 'menu' says which header dropdown it sits in: 'apcm' (APCM and Medicare) or 'care' (the other care
 * coordination work). The same data draws the dropdowns and the "Browse by topic" cards on the home page.
 * A new article shows up in its topic by itself once it has a 'topic'.
 */
function aicc_feeder_topics() {
    return [
        'programs' => [
            'menu' => 'apcm', 'icon' => 'clipboard',
            'title' => 'APCM and Medicare care programs',
            'desc' => 'What APCM, CCM, PCM, TCM and RPM pay for, who qualifies and which ones can be billed together.',
            'links' => [
                ['Which Medicare programs an AI care coordinator supports', '/#programs'],
            ],
            'also' => [
                ['What APCM is and who qualifies', '/apcm-vs-ccm-vs-pcm/#apcm'],
                ['Billing APCM and CCM in the same month', '/apcm-vs-ccm-vs-pcm/#same-month'],
                ['Switching patients from CCM to APCM', '/apcm-vs-ccm-vs-pcm/#switching'],
            ],
            'all' => ['Compare APCM, CCM and PCM', '/apcm-vs-ccm-vs-pcm/'],
        ],
        'payment' => [
            'menu' => 'apcm', 'icon' => 'receipt',
            'title' => 'Medicare payment and rule changes',
            'desc' => 'The 2027 fee schedule, new billing codes and payment models, with what changes for primary care.',
            'links' => [],
            'all' => ['All news', '/news/'],
        ],
        'transitions' => [
            'menu' => 'care', 'icon' => 'route',
            'title' => 'Discharges, referrals and prior auth',
            'desc' => 'The calls and follow-up after a hospital stay, a referral or an approval, and who on the team does them.',
            'links' => [],
            'also' => [
                ['Where TCM fits next to APCM, CCM and RPM', '/#programs'],
            ],
            'all' => ['All blog posts', '/blog/'],
        ],
        'choosing' => [
            'menu' => 'care', 'icon' => 'compass',
            'title' => 'Choosing an AI care coordinator',
            'desc' => 'What the software does, what stays with your clinicians, what to ask vendors and who offers one.',
            'links' => [
                ['What an AI care coordinator does', '/#what-it-does'],
                ['What stays with your clinicians', '/#clinicians'],
                ['How to evaluate an AI care coordinator', '/#evaluate'],
                ['Directory of AI care coordinator vendors', '/directory/'],
            ],
            'all' => ['Browse the directory', '/directory/'],
        ],
    ];
}

/** The two header dropdowns. */
function aicc_feeder_menus() {
    return [
        'apcm' => 'APCM and Medicare',
        'care' => 'Care coordination',
    ];
}

/** Links in one topic: hand-picked first, then tagged guides, then tagged articles newest first. [label, url]. */
function aicc_feeder_topic_links($key, $max = 5) {
    $t = aicc_feeder_topics()[$key] ?? null;
    if (!$t) return [];
    $out = [];
    foreach ($t['links'] as $l) $out[] = [$l[0], home_url($l[1])];
    foreach (aicc_feeder_pages() as $slug => $p) {
        if (($p['topic'] ?? '') === $key && empty($p['parent'])) $out[] = [$p['title'], aicc_url($slug)];
    }
    $arts = array_filter(aicc_feeder_articles(), function ($a) use ($key) { return ($a['topic'] ?? '') === $key; });
    uasort($arts, function ($a, $b) { return strcmp($b['date'] ?? '', $a['date'] ?? ''); });
    foreach ($arts as $slug => $a) $out[] = [$a['title'], aicc_url($slug)];
    foreach ($t['also'] ?? [] as $l) $out[] = [$l[0], home_url($l[1])];
    return array_slice($out, 0, $max);
}

/** Newest articles across news, blog and press. */
function aicc_feeder_latest($n = 3) {
    $all = aicc_feeder_articles();
    uasort($all, function ($a, $b) { return strcmp($b['date'] ?? '', $a['date'] ?? ''); });
    return array_slice($all, 0, $n, true);
}

/** Line icons for the topic hubs (24px grid, stroke follows currentColor). */
function aicc_feeder_icon($name) {
    $a = '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">';
    $i = [
        'clipboard' => '<rect x="5" y="4.5" width="14" height="16" rx="2"/><path d="M9 4.5V3.8c0-.4.3-.8.8-.8h4.4c.5 0 .8.4.8.8v.7M9 11h6M9 15h4"/>',
        'receipt'   => '<path d="M6 3h12v18l-2-1.4-2 1.4-2-1.4-2 1.4-2-1.4L6 21z"/><path d="M9.5 8h5M9.5 12h5M9.5 16h3"/>',
        'route'     => '<circle cx="6" cy="18" r="2.2"/><circle cx="18" cy="6" r="2.2"/><path d="M8.2 18H15a3 3 0 0 0 0-6H9a3 3 0 0 1 0-6h6.8"/>',
        'compass'   => '<circle cx="12" cy="12" r="8.5"/><path d="M15.5 8.5l-2 5-5 2 2-5z"/>',
    ];
    return isset($i[$name]) ? $a . $i[$name] . '</svg>' : '';
}

/** The two article sections on the feeder. */
function aicc_feeder_sections() {
    return [
        'news' => [
            'title' => 'News',
            'h1' => 'Care management news for primary care practices',
            'seo_title' => 'APCM, CCM and Care Management News for Primary Care | AI Care Coordinator',
            'desc' => 'Medicare rule changes, new billing codes and payment updates that affect care management in primary care, explained with the source linked.',
            'label' => 'News',
            'order' => 160,
        ],
        'press' => [
            'title' => 'Press',
            'h1' => 'Press releases on AI care coordination and APCM',
            'seo_title' => 'Press Releases: AI Care Coordination, APCM and Care Management | AI Care Coordinator',
            'desc' => 'Announcements from companies working on care management for primary care, summarized with the original release linked, and press releases from Orvec Health.',
            'label' => 'Press',
            'order' => 165,
        ],
        'blog' => [
            'title' => 'Blog',
            'h1' => 'Running care management in a primary care practice',
            'seo_title' => 'Care Management Blog for Primary Care Practices | AI Care Coordinator',
            'desc' => 'Practical articles for primary care practices on running APCM, CCM, TCM and RPM programs, patient outreach and the work between visits.',
            'label' => 'Blog',
            'order' => 170,
        ],
    ];
}

/** Articles of one section, newest first. */
function aicc_feeder_articles_in($section) {
    $out = array_filter(aicc_feeder_articles(), function ($a, $key) use ($section) {
        return strpos($key, $section . '/') === 0;
    }, ARRAY_FILTER_USE_BOTH);
    uasort($out, function ($a, $b) { return strcmp($b['date'] ?? '', $a['date'] ?? ''); });
    return $out;
}

/** Hub pages for sections that have articles, then the articles (parents first, so the installer can nest them). */
function aicc_feeder_section_pages() {
    $pages = [];
    foreach (aicc_feeder_sections() as $sec => $hub) {
        $arts = aicc_feeder_articles_in($sec);
        if (!$arts) continue;
        $pages[$sec] = $hub + ['section' => $sec];
        foreach ($arts as $key => $a) {
            $pages[$key] = $a + ['parent' => $sec, 'section' => $sec, 'order' => 300];
        }
    }
    return $pages;
}

/**
 * Vendors for /directory/, from content/feeder/directory.json. Orvec Health ("featured": true) is always
 * first, with a quiet "Featured" tag; everyone else follows A to Z. No scores, ranks or "best" claims,
 * and the site never calls itself independent or unbiased.
 */
function aicc_feeder_vendors() {
    $f = get_template_directory() . '/content/feeder/directory.json';
    $data = is_readable($f) ? json_decode(file_get_contents($f), true) : null;
    $list = is_array($data['vendors'] ?? null) ? $data['vendors'] : [];
    usort($list, function ($a, $b) {
        $fa = !empty($a['featured']); $fb = !empty($b['featured']);
        if ($fa !== $fb) return $fa ? -1 : 1;
        return strcasecmp($a['name'] ?? '', $b['name'] ?? '');
    });
    return $list;
}

/** Which feeder template renders a page: directory hub, section hub, article, or the normal page. */
add_filter('template_include', function ($t) {
    if (!aicc_is_feeder() || !is_page() || is_front_page()) return $t;
    $uri = get_page_uri(get_queried_object_id());
    $p = aicc_feeder_pages()[$uri] ?? null;
    if (!$p || empty($p['section'])) return $t;
    if ($uri === 'directory') $file = 'feeder/directory.php';
    elseif (!empty($p['parent'])) $file = 'feeder/article.php';
    else $file = 'feeder/section.php';
    $path = get_template_directory() . '/' . $file;
    return file_exists($path) ? $path : $t;
}, 20);

/** Home page FAQ on the feeder (also used for FAQPage schema). */
function aicc_feeder_faqs() {
    return [
        ['What is an AI care coordinator?', '<p>Software that does the routine patient contact a care coordinator does: calling patients, enrolling them in care programs with recorded consent, monthly check-ins, follow-up after discharge and documentation. It works under a practice\'s protocols and hands anything clinical to the practice\'s own staff.</p>'],
        ['Does an AI care coordinator replace nurses or care managers?', '<p>No. It takes on the repetitive outreach that most practices can\'t staff, so nurses and care managers spend their time on the patients who need clinical judgment. Clinical decisions, medication changes and escalations stay with the practice\'s clinicians.</p>'],
        ['Which Medicare programs can it support?', '<p>Mostly Advanced Primary Care Management (APCM, codes G0556, G0557 and G0558), Transitional Care Management (TCM), Remote Patient Monitoring (RPM) follow-up and referral follow-up. For Chronic Care Management (CCM), software time doesn\'t count toward the clinical staff minutes CCM pays for.</p>'],
        ['Can a practice bill APCM when an AI makes the calls?', '<p>APCM is billed by the practitioner responsible for the patient\'s primary care. CMS lets clinical staff and auxiliary personnel provide APCM services under general supervision, and APCM is not time-based, so there are no minutes to count. The practitioner stays responsible and bills. A compliance advisor should review the setup.</p>'],
        ['Is an AI care coordinator HIPAA compliant?', '<p>It has to be. Before any patient data is shared, the vendor should sign a Business Associate Agreement (BAA), and you should ask for its security audit reports, such as SOC 2 Type II.</p>'],
    ];
}

/** Old URLs on the feeder go to the same path on orvec.ai. */
add_action('template_redirect', function () {
    if (!aicc_is_feeder() || is_admin() || is_preview()) return;
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    $to = null;
    if (is_home()) {
        $to = AICC_PRODUCT_URL . '/blog/';
    } elseif (is_singular('post')) {
        $to = AICC_PRODUCT_URL . $path;
    } elseif (is_singular('page') && !is_front_page()) {
        $uri = get_page_uri(get_queried_object_id());
        if (!array_key_exists($uri, aicc_feeder_pages())) $to = AICC_PRODUCT_URL . $path;
    } elseif (is_category() || is_author() || is_date()) {
        $to = AICC_PRODUCT_URL . '/blog/';
    }
    if ($to) {
        wp_redirect($to, 301, 'AI Care Coordinator');
        exit;
    }
}, 1);

/** Feeder sitemap: only feeder pages (old product pages and posts redirect, so they stay out). */
add_filter('wp_sitemaps_post_types', function ($types) {
    if (aicc_is_feeder()) unset($types['post']);
    return $types;
});
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
    return (aicc_is_feeder() && $name === 'taxonomies') ? false : $provider;
}, 20, 2);
add_filter('wp_sitemaps_posts_query_args', function ($args, $type) {
    if (aicc_is_feeder() && $type === 'page') {
        $ids = [];
        foreach (aicc_feeder_pages() as $uri => $p) {
            if (!empty($p['noindex'])) continue;
            $pg = get_page_by_path($uri === 'home' ? 'home' : $uri);
            if ($pg && $pg->post_status === 'publish') $ids[] = $pg->ID;
        }
        $args['post__in'] = $ids ?: [0];
    }
    return $args;
}, 20, 2);

/** Quiet green accent on the feeder so it doesn't look like the product site. */
add_filter('body_class', function ($c) { if (aicc_is_feeder()) $c[] = 'site-feeder'; return $c; });

/** Feeder logo mark (small green rounded square with a plus). */
function aicc_feeder_mark() {
    return '<svg aria-hidden="true" viewBox="0 0 64 64" width="28" height="28"><rect x="4" y="4" width="56" height="56" rx="16" fill="#0E7C6B"/><path d="M32 19v26M19 32h26" stroke="#fff" stroke-width="6" stroke-linecap="round"/></svg>';
}

/**
 * Let WordPress auto-update this theme on both sites when Git Updater sees a new version on GitHub,
 * so a push reaches orvec.ai and aicarecoordinator.com even when nobody calls a deploy webhook.
 */
add_filter('auto_update_theme', function ($update, $item) {
    return (isset($item->theme) && $item->theme === 'ai-care') ? true : $update;
}, 10, 2);
