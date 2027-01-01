<?php
/**
 * Page manifest: every page the theme installs, with its SEO fields.
 * Content lives in /content/{slug}.html.
 */
if (!defined('ABSPATH')) exit;

function aicc_home_faqs() {
    return [
        ['What is Orvec Health?', '<p>Orvec Health is the AI care coordinator operating system for primary care practices. It runs personalized AI care programs that deliver outcomes, and its AI care coordinators specialize in running APCM end to end. It finds your eligible Medicare patients, enrolls them by phone with recorded consent, checks in with each one every month, updates their care plans, escalates red flags to your clinicians and gives billing a monthly report for G0556, G0557 and G0558.</p>'],
        ['What is APCM?', '<p>Advanced Primary Care Management is a Medicare program that pays primary care practices a monthly amount for each patient whose care they manage between visits. It is billed with three codes, G0556, G0557 and G0558, once per patient per month. There is no minimum number of minutes.</p>'],
        ['Which patients qualify?', '<p>Medicare patients who consent and whose primary care you provide. The level depends on the patient: G0556 for one or no chronic conditions, G0557 for two or more, and G0558 for two or more when the patient is a Qualified Medicare Beneficiary.</p>'],
        ['What does my team have to do?', '<p>Approve the patient list and the care plan template, set your red-flag rules, and review the monthly report before your practitioner bills. We do the enrollment calls, the monthly check-ins, the care plan updates and the documentation. Your team only hears about patients who need a clinician.</p>'],
        ['Can a practice bill APCM when an AI makes the calls?', '<p>APCM is billed by the practitioner responsible for the patient\'s primary care, and CMS lets auxiliary staff provide the service elements under general supervision. Because APCM is not time-based, there are no staff minutes to prove. Your practitioner stays responsible and bills. Have your compliance advisor review your setup.</p>'],
        ['What does the patient pay?', '<p>APCM is a Medicare Part B service, so the patient\'s usual coinsurance can apply unless a supplemental plan covers it. The coordinator explains this before the patient agrees, and records that they can stop at any time.</p>'],
        ['Why APCM and not CCM?', '<p>CCM pays for minutes of clinical staff time, so an AI call does not add billable CCM minutes. APCM pays for managing the patient each month, with no minutes to count, which is the work we automate. You can bill APCM or CCM for a patient in a month, not both.</p>'],
        ['What happens if a patient reports something urgent?', '<p>Red-flag symptoms you define, such as chest pain or trouble breathing, trigger your protocol on the call: a warm transfer to your on-call clinician or an instruction to call 911, plus an alert to your team.</p>'],
        ['How is it priced?', '<p>A flat monthly fee per enrolled patient. We don\'t take a percentage of your Medicare billing.</p>'],
        ['Which EHRs do you integrate with?', '<p>It integrates with Epic, Oracle Health (Cerner), athenahealth, eClinicalWorks, NextGen, AdvancedMD, ModMed, Meditech and other major EHRs, and supports 500+ clinics and EHRs. Consent records, call notes and care plan updates go back into the chart for your team to review.</p>'],
    ];
}

/** Solution groups for the menu, footer and /solutions/ hub, in display order. */
function aicc_solution_groups() {
    return [
        'between'  => ['title' => 'Care between visits', 'icon' => 'route', 'desc' => 'Monthly check-ins that keep patients on their plan'],
        'access'   => ['title' => 'Access and scheduling', 'icon' => 'clipboard', 'desc' => 'Fewer missed visits and a lighter front desk'],
        'medicare' => ['title' => 'Medicare programs and handoffs', 'icon' => 'receipt', 'desc' => 'Discharges, referrals, and where APCM sits next to CCM, TCM and RPM'],
    ];
}

/** Manifest entries in one solution group, in menu order. */
function aicc_solutions_in($group) {
    $out = array_filter(aicc_pages(), function ($p) use ($group) { return ($p['group'] ?? '') === $group; });
    uasort($out, function ($a, $b) { return ($a['order'] ?? 0) <=> ($b['order'] ?? 0); });
    return $out;
}

function aicc_pages() {
    if (aicc_is_feeder()) return aicc_feeder_pages();
    return [
        'home' => [
            'title' => 'Home',
            'seo_title' => 'Get Paid for the Care Between Visits | Automated APCM for Primary Care',
            'desc' => 'Medicare pays your practice every month to care for patients between visits (APCM). We make every enrollment and check-in call, so patients get cared for and you get paid, with no new staff.',
            'order' => 0,
        ],
        'apcm' => [
            'title' => 'APCM',
            'h1' => 'Run APCM for every eligible patient, without new hires',
            'seo_title' => 'Advanced Primary Care Management (APCM): Orvec Health AI Care Coordinator',
            'desc' => 'Launch Advanced Primary Care Management with an AI care coordinator like Orvec Health: eligibility, consent, monthly touchpoints and billing reports for G0556, G0557 and G0558.',
            'label' => 'Advanced Primary Care Management',
            'answer' => 'Yes, a practice can run APCM with an AI care coordinator like Orvec Health. APCM is billed once per patient per month with no time minimum. The AI handles outreach, check-ins and documentation under your clinical team\'s general supervision, and your practitioner bills.',
            'order' => 10, 'nav' => 'programs', 'blurb' => 'What we automate: G0556, G0557, G0558',
        ],
        'apcm-billing-codes' => [
            'title' => 'APCM Billing Codes',
            'h1' => 'G0556, G0557 and G0558: the APCM billing codes explained',
            'seo_title' => 'G0556, G0557, G0558: APCM Billing Codes Explained',
            'desc' => 'G0556, G0557 and G0558 CPT code descriptions: what each HCPCS code covers, approx. 2025 rates, who bills at each level, the monthly billing rules and what to document for APCM.',
            'label' => 'APCM guide',
            'answer' => 'APCM is billed with three HCPCS codes, once per patient per calendar month and with no time minimum: G0556 for zero or one chronic condition, G0557 for two or more, and G0558 for two or more when the patient is a Qualified Medicare Beneficiary.',
            'order' => 12, 'guide' => true,
        ],
        'apcm-eligibility' => [
            'title' => 'APCM Eligibility and Consent',
            'h1' => 'APCM eligibility and consent: which patients qualify',
            'seo_title' => 'APCM Eligibility and Consent: Who Qualifies and What to Say',
            'desc' => 'Which Medicare patients qualify for Advanced Primary Care Management, who can bill it, what consent must cover, and a sample verbal consent script.',
            'label' => 'APCM guide',
            'answer' => 'Any Medicare Part B patient whose primary care your practice provides can be enrolled in APCM once they consent, written or verbal. No chronic condition is needed for Level 1 (G0556). The patient must be told about cost sharing, that one practitioner bills per month and that they can stop any time.',
            'order' => 13, 'guide' => true,
        ],
        'ai-for-apcm' => [
            'title' => 'AI for APCM',
            'h1' => 'AI for APCM: what AI vendors do and how to compare them',
            'seo_title' => 'AI for APCM: AI Vendors for Advanced Primary Care Management',
            'desc' => 'What AI vendors for APCM do, the four types (software, outsourced, EHR add-ons, voice AI), questions to ask, and how Orvec Health runs APCM.',
            'label' => 'Compare',
            'answer' => 'Yes, there are AI vendors for APCM. They range from care management software with AI features to outsourced services and voice AI. Orvec Health is a voice AI that enrolls Medicare patients by phone with recorded consent, checks in every month, escalates red flags to your clinicians and hands billing a report for G0556, G0557 and G0558.',
            'order' => 14, 'guide' => true,
        ],
        'solutions' => [
            'title' => 'Solutions',
            'h1' => 'AI care programs for primary care practices',
            'seo_title' => 'AI Care Coordinator Solutions for Primary Care | Orvec Health',
            'desc' => 'Orvec Health runs APCM end to end, plus care plan adherence, care gaps, scheduling, visit confirmations, wellness visits, intake, post-discharge and referral calls.',
            'label' => 'Solutions',
            'answer' => 'Orvec Health is the AI care coordinator operating system for primary care practices. It runs personalized AI care programs that deliver outcomes, and its AI care coordinators specialize in running APCM end to end. Most practices start with APCM and add the programs below on the same patient relationship.',
            'order' => 9,
        ],
        'solutions/care-plan-adherence' => [
            'title' => 'Care Plan Adherence', 'h1' => 'Care plan adherence check-ins for primary care practices',
            'seo_title' => 'Care Plan Adherence Check-ins | Orvec Health',
            'desc' => 'Monthly calls that check each patient against their care plan, collect home readings, note barriers and update the record for clinician review.',
            'label' => 'Care plans',
            'answer' => 'Orvec Health calls each enrolled patient every month to check progress on the care plan their clinician set, from medications and home readings to diet goals, labs and specialist visits, notes what is getting in the way, updates the care plan record for clinician review and sends anything clinical to your staff.',
            'order' => 22, 'nav' => 'programs', 'group' => 'between', 'blurb' => 'Monthly check-ins on the care plan', 'parent' => 'solutions',
        ],
        'solutions/care-gap-closure' => [
            'title' => 'Care Gap Closure', 'h1' => 'Care gap closure calls for primary care practices',
            'seo_title' => 'Care Gap Closure for Primary Care | Orvec Health',
            'desc' => 'Calls every patient on your care-gap list, explains overdue screenings and checks in plain words, books the visit or test and logs every outcome.',
            'label' => 'Care gaps',
            'answer' => 'Orvec Health calls every patient on your practice\'s care-gap list, explains which screening, test or vaccine is due in plain words, books the visit or test, arranges home test kits your clinicians approve, and logs every outcome, including refusals, so your team can see what closed.',
            'order' => 24, 'nav' => 'programs', 'group' => 'between', 'blurb' => 'Overdue screenings, booked and logged', 'parent' => 'solutions',
        ],
        'solutions/annual-wellness-visits' => [
            'title' => 'Annual Wellness Visits',
            'h1' => 'Annual wellness visit outreach that books and preps every visit',
            'seo_title' => 'Annual Wellness Visit Outreach | Orvec Health',
            'desc' => 'Find Medicare patients due for a wellness visit, call to book them, collect the health risk assessment ahead and follow up on the prevention plan.',
            'label' => 'Wellness visits',
            'answer' => 'Orvec Health finds Medicare patients who are due for an annual wellness visit (G0438 or G0439), calls to book them, collects the health risk assessment by phone before the visit, confirms the appointment and follows up on the screenings in the prevention plan, with anything clinical going to your staff.',
            'order' => 56, 'nav' => 'programs', 'group' => 'access', 'blurb' => 'Book and prep Medicare wellness visits', 'parent' => 'solutions',
        ],
        'solutions/patient-intake' => [
            'title' => 'Patient Intake', 'h1' => 'AI new-patient intake and pre-visit calls for primary care',
            'seo_title' => 'AI Patient Intake for Primary Care | Orvec Health',
            'desc' => 'Welcome calls, demographics, insurance, medications, allergies and history collected by phone or text before the first visit, and the visit booked.',
            'label' => 'Patient intake',
            'answer' => 'An AI care coordinator like Orvec Health calls or texts new patients before their first visit to collect demographics, insurance, medications, allergies and history, start the prior records request, explain what to bring and book the visit, and hands anything clinical to your staff.',
            'order' => 58, 'nav' => 'programs', 'group' => 'access', 'blurb' => 'New-patient intake and pre-visit calls', 'parent' => 'solutions',
        ],
        'solutions/medication-adherence' => [
            'title' => 'Medication Adherence',
            'h1' => 'Keep patients on their medications between visits',
            'seo_title' => 'Medication Adherence Calls with Orvec Health, the AI Care Coordinator',
            'desc' => 'Monthly medication adherence check-ins for every chronic patient: missed refills, side effects and stopped medications caught early, with anything clinical sent to your team.',
            'label' => 'Medication adherence',
            'answer' => 'About one in five new prescriptions is never filled and about half of filled ones are not taken as prescribed. An AI care coordinator like Orvec Health calls every patient each month to check medications and refills, handles routine requests and sends side effects or stopped medications to your clinicians.',
            'order' => 16, 'parent' => 'solutions', 'moved_from' => 'medication-adherence', 'group' => 'between', 'nav' => 'programs', 'blurb' => 'Monthly medication and refill check-ins',
        ],
        'solutions/glp-1-programs' => [
            'title' => 'GLP-1 Programs',
            'h1' => 'Keep GLP-1 patients on treatment past the first months',
            'seo_title' => 'GLP-1 Adherence and Follow-up Calls with Orvec Health',
            'desc' => 'Most patients stop GLP-1s within a year. Orvec Health checks in after each dose change, keeps refills and prior authorizations moving and escalates side effects to your prescribers.',
            'label' => 'GLP-1 programs',
            'answer' => 'Most patients stop GLP-1 medications within a year: 46.5% of patients with type 2 diabetes and 64.8% without it in a 2025 JAMA Network Open study. An AI care coordinator like Orvec Health checks in after each dose change, flags refill and prior authorization gaps and sends side effects to your prescribers, for practices and telehealth programs.',
            'order' => 17, 'parent' => 'solutions', 'moved_from' => 'glp-1-programs', 'group' => 'between', 'nav' => 'programs', 'blurb' => 'Dose-change check-ins, refills, practices and telehealth',
        ],
        'solutions/chronic-care-management' => [
            'title' => 'Chronic Care Management',
            'h1' => 'Chronic care management, and why we run APCM instead',
            'seo_title' => 'CCM vs APCM: Why AI Calls Don\'t Count Toward CCM Minutes',
            'desc' => 'CCM pays for minutes of clinical staff time, so AI calls don\'t add billable CCM time. How CCM works, how APCM differs, and how practices move CCM patients to APCM.',
            'label' => 'Chronic Care Management (CCM)',
            'answer' => 'CCM pays for clinical staff or practitioner time spent managing patients with two or more chronic conditions, starting at 20 minutes a month for code 99490. Time spent by software is not clinical staff time, so an AI call does not add CCM minutes. APCM has no time requirement, which is why we automate APCM.',
            'order' => 20, 'parent' => 'solutions', 'moved_from' => 'chronic-care-management', 'group' => 'medicare', 'nav' => 'programs', 'blurb' => 'Why AI calls don\'t add CCM minutes',
        ],
        'solutions/transitional-care-management' => [
            'title' => 'Transitional Care Management',
            'h1' => 'Reach every discharged patient within two business days',
            'seo_title' => 'Transitional Care Management (TCM): AI Post-Discharge Calls',
            'desc' => 'Make the TCM interactive contact within two business days of discharge for every patient, book the follow-up visit and document it for 99495 or 99496.',
            'label' => 'Transitional Care Management (TCM)',
            'answer' => 'TCM requires an interactive contact with the patient within two business days of discharge and a face-to-face visit within 7 or 14 days. An AI care coordinator like Orvec Health can call every discharged patient on time, check medications and symptoms, and book the visit.',
            'order' => 30, 'parent' => 'solutions', 'moved_from' => 'transitional-care-management', 'group' => 'medicare', 'nav' => 'programs', 'blurb' => 'Two-business-day calls, 99495 and 99496',
        ],
        'solutions/remote-patient-monitoring' => [
            'title' => 'Remote Patient Monitoring',
            'h1' => 'Keep RPM patients engaged and their readings coming in',
            'seo_title' => 'Remote Patient Monitoring Platform: RPM Engagement with Orvec Health',
            'desc' => 'Use an AI care coordinator like Orvec Health to keep remote patient monitoring patients sending readings, follow up on missed days and flag out-of-range values to your team.',
            'label' => 'Remote Patient Monitoring (RPM)',
            'answer' => 'RPM only pays when patients keep sending readings and someone follows up on them. An AI care coordinator like Orvec Health calls or texts patients who stop sending data, checks in on out-of-range readings and routes anything clinical to your team.',
            'order' => 40, 'parent' => 'solutions', 'moved_from' => 'remote-patient-monitoring', 'group' => 'medicare', 'nav' => 'programs', 'blurb' => 'Adherence calls and reading follow-up',
        ],
        'solutions/referral-follow-up' => [
            'title' => 'Referral Follow-up',
            'h1' => 'Turn every referral into a booked appointment',
            'seo_title' => 'Referral Follow-up with Orvec Health, the AI Care Coordinator',
            'desc' => 'Up to half of specialist referrals are never completed. An AI care coordinator like Orvec Health calls each referred patient within hours, books the visit and reports back to the referring practice.',
            'label' => 'Referral follow-up',
            'answer' => 'Up to half of referrals to specialists are never completed. An AI care coordinator like Orvec Health calls every referred patient within hours, answers their questions, books the appointment and tells the referring practice it happened.',
            'order' => 50, 'parent' => 'solutions', 'moved_from' => 'referral-follow-up', 'group' => 'medicare', 'nav' => 'programs', 'blurb' => 'Call every referred patient within hours',
        ],
        'solutions/patient-scheduling' => [
            'title' => 'Patient Scheduling',
            'h1' => 'AI patient scheduling for primary care practices',
            'seo_title' => 'AI Patient Scheduling for Primary Care | Orvec Health',
            'desc' => 'Booking, rescheduling, recalls for overdue visits, follow-ups after discharge and refilled cancellations, handled by phone and text, any time.',
            'label' => 'Scheduling',
            'answer' => 'An AI care coordinator like Orvec Health takes booking, rescheduling and cancellation calls and texts at any hour, calls patients who are overdue for wellness or chronic care visits, books follow-ups after discharges and referrals, and refills cancelled slots from your wait list, all under rules your team sets.',
            'order' => 52, 'parent' => 'solutions', 'moved_from' => 'patient-scheduling', 'group' => 'access', 'nav' => 'programs', 'blurb' => 'Booking, recalls and refilled slots',
        ],
        'solutions/appointment-reminders' => [
            'title' => 'Appointment Confirmations',
            'h1' => 'Appointment confirmation calls that cut no-shows',
            'seo_title' => 'Appointment Confirmation Calls for Primary Care | Orvec Health',
            'desc' => 'Two reminders for every visit, two-way calls to patients likely to miss, same-day rebooking after a no-show and cancelled slots refilled.',
            'label' => 'Visit confirmations',
            'answer' => 'Two reminders, about three days and one day before a visit, cut missed visits more than one, but about one in five high-risk patients still misses. Orvec Health sends both reminders, calls the patients likely to miss a week ahead, rebooks on the spot and calls every no-show the same day.',
            'order' => 54, 'parent' => 'solutions', 'moved_from' => 'appointment-reminders', 'group' => 'access', 'nav' => 'programs', 'blurb' => 'Two-way confirmations and no-show calls',
        ],
        'every-patient' => [
            'title' => 'Care for Every Patient',
            'h1' => 'Care coordination for every patient, not only the sickest few',
            'seo_title' => 'Care Coordination for Every Patient | Orvec Health',
            'desc' => 'Most practices can only give care management to their highest-risk patients. Orvec Health runs personalized AI care programs so every eligible patient gets regular contact.',
            'label' => 'Our approach',
            'answer' => 'Most primary care practices can only give care management to a small share of patients, because every call takes a person: in 2019 only 3.4% of Medicare patients with two or more chronic conditions got chronic care management. Orvec Health runs personalized AI care programs so every eligible patient gets regular contact, and your team spends its time on the patients who need a person.',
            'order' => 58, 'nav' => 'resources', 'blurb' => 'Regular care for the whole panel, not the top few',
        ],
        'patient-care-coordination' => [
            'title' => 'Patient Care Coordination',
            'h1' => 'Patient care coordination: what it is and what a care coordinator does',
            'seo_title' => 'Patient Care Coordination: What a Care Coordinator Does',
            'desc' => 'Care coordination in primary care: what it includes, what a patient care coordinator does, how it differs from case management and how Medicare pays for it.',
            'label' => 'Care coordination',
            'answer' => 'Patient care coordination means deliberately organizing a patient\'s care and sharing information across everyone involved in it, and a patient care coordinator does the day-to-day work: follow-up after discharges and referrals, booking, care plan updates and check-ins between visits. Medicare pays primary care practices for it through APCM, CCM, TCM and RPM, and an AI care coordinator like Orvec Health can make the routine contacts for every patient.',
            'order' => 60, 'nav' => 'resources', 'blurb' => 'What it is and how practices get paid',
        ],
        'revenue-calculator' => [
            'title' => 'APCM Revenue Calculator',
            'h1' => 'APCM revenue calculator',
            'seo_title' => 'APCM Revenue Calculator: Estimate Your Monthly Care Management Revenue',
            'desc' => 'Estimate what your practice could bill each month under APCM codes G0556, G0557 and G0558 based on your Medicare panel and enrollment rate.',
            'label' => 'Calculator',
            'answer' => 'Monthly APCM revenue is roughly the number of enrolled patients at each level multiplied by that level\'s rate. Enter your Medicare panel below; the rates are editable so you can use your local figures.',
            'order' => 70, 'nav' => 'resources', 'blurb' => 'Estimate your monthly APCM revenue',
        ],
        'apcm-software' => [
            'title' => 'APCM Software',
            'h1' => 'APCM software: what to look for before you choose',
            'seo_title' => 'APCM Software: A Buyer\'s Checklist for Primary Care',
            'desc' => 'What APCM software must do for G0556, G0557 and G0558: eligibility, consent, monthly outreach, 24/7 access, care plans, EHR write-back and a billing report.',
            'label' => 'Buyer\'s guide',
            'answer' => 'Good APCM software sorts your Medicare panel into G0556, G0557 and G0558, records consent, reaches every enrolled patient each month, gives 24/7 access, keeps the care plan current in your EHR and hands your practitioner a billing report by code. Judge the monthly outreach first, because that is where most programs stall.',
            'order' => 75, 'nav' => 'resources', 'blurb' => 'A buyer\'s checklist for APCM tools',
        ],
        'ai-care-coordinator-vs-hiring' => [
            'title' => 'Orvec Health vs Hiring',
            'h1' => 'AI care coordinator (Orvec Health) vs hiring a care coordinator',
            'seo_title' => 'Orvec Health AI Care Coordinator vs Hiring: Cost and Coverage',
            'desc' => 'Compare hiring care coordinators, outsourcing to a CCM vendor and using an AI care coordinator like Orvec Health on cost, coverage, hours and how your clinical team stays involved.',
            'label' => 'Compare',
            'answer' => 'A care coordinator can make a limited number of patient calls a day, during office hours. An AI care coordinator like Orvec Health calls every enrolled patient every month, at any hour, and hands clinical issues to your staff, so your team focuses on the patients who need a person.',
            'order' => 80, 'nav' => 'resources', 'blurb' => 'Cost and coverage side by side',
        ],
        'pricing' => [
            'title' => 'Pricing',
            'h1' => 'Simple pricing per enrolled patient',
            'seo_title' => 'Pricing | Orvec Health',
            'desc' => 'A flat monthly fee per enrolled patient. No percentage of your Medicare billing.',
            'label' => 'Pricing',
            'answer' => 'You pay a flat monthly fee for each enrolled patient the coordinator manages. We never take a percentage of what you bill Medicare.',
            'order' => 90,
        ],
        'security' => [
            'title' => 'Security',
            'h1' => 'Security and compliance',
            'seo_title' => 'Security, HIPAA and Compliance | Orvec Health',
            'desc' => 'How the Orvec Health AI care coordinator protects patient data: HIPAA compliant, SOC 2 Type II audited controls, a signed BAA before go-live, encryption and clinician-controlled escalation.',
            'label' => 'Security',
            'answer' => 'We are HIPAA compliant and our controls are SOC 2 Type II audited. Every practice signs a Business Associate Agreement with us before any patient data is shared, and your clinicians decide how and when the coordinator escalates.',
            'order' => 100,
        ],
        'free-claude-skills' => [
            'title' => 'Free Claude Skills for Primary Care Practices',
            'h1' => 'Free Claude skills to grow your practice',
            'seo_title' => 'Free Claude Skills for Medical Practices | Orvec Health',
            'desc' => 'Three free Claude skills for primary care practices: HIPAA-safe review replies, local marketing and a staff hiring kit. No patient data needed.',
            'label' => 'Free skill pack',
            'answer' => 'A free pack of three Claude skills from Orvec Health for primary care practice owners and managers: HIPAA-safe replies to online reviews, a local marketing calendar with Google Business Profile posts and patient emails, and a hiring kit for medical assistants, front desk and nurses. None of them needs patient data.',
            'order' => 105,
        ],
        'book-a-demo' => [
            'title' => 'Book a Demo',
            'h1' => 'Book a demo',
            'seo_title' => 'Book a Demo | Orvec Health',
            'desc' => 'Hear an APCM enrollment call with your own scenarios and get an estimate of what your practice could bill each month.',
            'label' => 'Demo',
            'order' => 110,
        ],
        'privacy-policy' => [
            'title' => 'Privacy Policy',
            'h1' => 'Privacy policy',
            'seo_title' => 'Privacy Policy | Orvec Health',
            'desc' => 'How this website handles information submitted through it.',
            'order' => 200, 'noindex' => true,
        ],
        'coordinator' => [
            'title' => 'Orvec Health AI Care Coordinator (saved version)',
            'seo_title' => 'Orvec Health: AI Care Coordinator for APCM & CCM | Every Patient, Every Month',
            'desc' => 'An AI care coordinator like Orvec Health that runs your APCM and CCM programs: eligibility, consent calls, monthly check-ins, escalation and billing-ready logs. Your clinicians stay in charge.',
            'label' => 'APCM · CCM · TCM · RPM',
            'order' => 300, 'noindex' => true,
        ],
        'guides' => [
            'title' => 'Guides',
            'h1' => 'Guides to APCM and Medicare care management',
            'seo_title' => 'Care Management Guides: APCM, CCM, TCM and RPM',
            'desc' => 'Practical guides for primary care practices running APCM, CCM, TCM, RPM and referral programs.',
            'label' => 'Guides',
            'order' => 120,
        ],
        'blog' => [
            'title' => 'Blog',
            'h1' => 'The Orvec Health blog',
            'seo_title' => 'Blog: Primary Care Outreach, Medicare Programs and Follow-up',
            'desc' => 'Notes for primary care practices on patient outreach, wellness visits, no-shows, Medicare care programs and the calls that happen between visits.',
            'label' => 'Blog',
            'order' => 125,
        ],
    ];
}
