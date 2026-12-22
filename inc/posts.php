<?php
/**
 * Blog post manifest. Blog posts are dated WordPress posts (category Blog) installed from content/blog/{slug}.html.
 * 'date' is site time (America/New_York); a future date is clamped to now so posts never sit as scheduled.
 * Guides stay as evergreen pages in inc/pages.php ('guide' => true). The blog can go broader than APCM:
 * anything a primary care practice runs between visits (wellness visits, no-shows, care gaps, follow-up calls).
 */
if (!defined('ABSPATH')) exit;

function aicc_posts() {
    return [
        'annual-wellness-visit-outreach' => [
            'title' => 'How to get more Medicare patients to book their annual wellness visit',
            'seo_title' => 'Annual Wellness Visit Outreach: Getting Patients to Book',
            'desc' => 'Most eligible Medicare patients never book their annual wellness visit. Who is due, what the visit must include, and an outreach routine that fills the schedule.',
            'label' => 'Wellness visits',
            'answer' => 'Most practices fill more annual wellness visits by working a list instead of waiting for patients to ask: pull every Medicare patient who is 12 months past their last AWV, call them in a set order, book the visit on the call and collect the health risk assessment before the appointment.',
            'date' => '2026-12-21 19:00:00',
        ],
        'reduce-patient-no-shows' => [
            'title' => 'How to reduce no-shows in a primary care practice',
            'seo_title' => 'How to Reduce Patient No-Shows in Primary Care',
            'desc' => 'What the trials say about reminder calls and texts, why two reminders beat one, and how to spend staff time on the patients most likely to miss.',
            'label' => 'Front desk',
            'answer' => 'Send every patient two reminders, about three days and one day before the visit, and give the patients most likely to miss a real phone call about a week ahead with an easy way to reschedule. In trials, that pairing cut missed visits more than a single reminder.',
            'date' => '2026-12-21 19:30:00',
        ],
    ];
}
