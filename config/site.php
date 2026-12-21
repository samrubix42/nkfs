<?php

/*
|--------------------------------------------------------------------------
| NKFS FinVision site configuration
|--------------------------------------------------------------------------
|
| All public website content lives here so it can be edited without
| touching the Blade templates. Set 'emoji' to false to keep the UI
| free of emoji characters (icons are rendered as inline SVG instead).
|
*/

return [

    'emoji' => false,

    /*
     | Inbox that receives an email whenever someone submits the enquiry or partner form.
     | Set CONTACT_MAIL_ADDRESS in .env; leave it empty to stop the emails.
     */
    'contact_mail' => env('CONTACT_MAIL_ADDRESS'),

    'name' => 'NKFS FinVision',
    'legal_name' => 'N K Financial Services',
    'tagline' => "Today's Awareness, Tomorrow's Protection",
    'philosophy' => 'Transparency. Integrity. Growth.',
    'experience_years' => 15,
    'clients' => 200,

    /*
     | Contact details and social links below are defaults: values saved in
     | Admin → Settings (settings table) override them at boot (App\Models\Setting).
     */
    'contact' => [
        'phone' => '+91 90384 12008',
        'phone_raw' => '+919038412008',
        'email' => 'nkfsindia@gmail.com',
        'whatsapp_number' => '+91 90384 12008',
        'whatsapp' => 'https://wa.me/919038412008', // derived from whatsapp_number when it is changed in Admin → Settings
        'location' => 'Chandni Chowk, Kolkata, West Bengal',
        'map' => 'https://maps.google.com/?q=Chandni+Chowk+Kolkata',
        'map_embed' => 'https://maps.google.com/maps?q=Chandni%20Chowk%2C%20Kolkata&z=15&output=embed',
        'support_email' => 'info@nkfsindia.in',
        'support_hours' => '9 AM - 6 PM (Mon - Sat)',
        'offices' => [
            ['label' => 'Registered Office', 'address' => '253, B. M. Road, Garia, Kolkata, West Bengal - 700084'],
            ['label' => 'Branch Office', 'address' => 'Gagan Apartment, 603, Exhibition Road, Patna, Bihar - 800001'],
        ],
    ],

    'mf_login' => 'https://nkfsindia.investwell.app/app/#/login',

    'social' => [
        'facebook' => 'https://www.facebook.com/profile.php?id=61575210883299',
        'instagram' => 'https://www.instagram.com/nkfs_finvision/',
        'x' => 'https://x.com/NAVINKUMAR16171',
        'youtube' => 'https://www.youtube.com/@nkfsfinvision',
        'whatsapp' => 'https://whatsapp.com/channel/0029VbAkDGDCRs1gLs5sVJ04',
    ],

    'founder' => [
        'name' => 'Mr. Navin Kumar',
        'role' => 'Founder & Principal Officer',
        'bio' => 'Ex veteran banker and MSME expert with more than 15 years of experience in banking, credit and financial advisory.',
    ],

    'registrations' => [
        'AMFI Registered Mutual Fund Distributor (ARN-280175)',
        'BSE MF Distributor Member ID - 60871',
        'IRDA Registered Financial Consultant',
    ],

    'categories' => 'MF, All Categories Insurance, Banking, Loans, Corporate Consultancy',

    'mission' => 'To empower individuals and organisations to make informed financial decisions that create long-term wealth, stability and peace of mind, bridging the gap between financial knowledge and real-world implementation.',
    'vision' => "To be India's most trusted financial advisory network, recognised for ethical practices, client-first service and excellence in financial innovation.",

    'values' => [
        ['icon' => 'lucide-shield-check', 'title' => 'Integrity', 'text' => 'We uphold the highest ethical standards, with complete transparency and trust in every recommendation.'],
        ['icon' => 'lucide-users', 'title' => 'Client-Centric Approach', 'text' => 'Your goals come first. We listen, analyse and customise solutions around them.'],
        ['icon' => 'lucide-sparkles', 'title' => 'Innovation', 'text' => 'Modern tools and analytics for smarter, faster, data-driven financial advice.'],
        ['icon' => 'lucide-target', 'title' => 'Commitment', 'text' => 'We stay your partner through every stage of your financial journey.'],
    ],

    'features' => [
        ['icon' => 'lucide-award', 'title' => 'Expert Guidance', 'text' => 'Certified financial advisors backed by real banking experience.'],
        ['icon' => 'lucide-layers', 'title' => 'Tailored Solutions', 'text' => 'Customised strategies built around your income, risk and goals.'],
        ['icon' => 'lucide-shield-check', 'title' => 'Integrity & Transparency', 'text' => 'Clear disclosures, honest costs and no hidden agendas.'],
        ['icon' => 'lucide-layout-grid', 'title' => 'Comprehensive Services', 'text' => 'From personal wealth to business growth, all under one roof.'],
    ],

    'advisory' => [
        'offer' => [
            'Tailored investment strategies across equity, debt and mutual funds',
            'Goal-based planning for retirement, education, wealth creation and tax',
            'Periodic portfolio review and rebalancing',
            'Risk profiling and suitability assessment',
            'Transparent reporting with direct access to your advisor',
        ],
        'governance' => [
            'Every engagement starts with a formal advisory agreement.',
            'Operations comply with applicable SEBI regulations.',
            'Our team holds the relevant NISM certifications.',
        ],
        'disclosures' => [
            'Investments in securities markets are subject to market risks. Read all related documents carefully before investing.',
            'Registration granted by SEBI and certification from NISM in no way guarantee performance of the intermediary or provide any assurance of returns to investors.',
            'Advice is based on information available at the time it is issued.',
        ],
    ],

    'process' => [
        ['title' => 'Free Consultation', 'text' => 'A one-hour conversation to understand where you are and where you want to be.'],
        ['title' => 'Risk & Goal Profiling', 'text' => 'We map your goals, timelines and risk appetite.'],
        ['title' => 'Personalised Plan', 'text' => 'A clear, written strategy covering investments, protection and credit.'],
        ['title' => 'Ongoing Review', 'text' => 'Periodic portfolio reviews to keep you on track as life changes.'],
    ],

    'testimonials' => [
        ['name' => 'Mr. S. Pan', 'role' => 'Head of Accounts, DCIPL, Kolkata', 'quote' => 'NKFS helped us bring structure to our banking costs and working capital. Their guidance is practical, prompt and always in our interest.'],
        ['name' => 'Mr. K. Kundu', 'role' => 'MD & CEO, NLK Engineering, Kolkata', 'quote' => 'Over the past three years NKFS has been a dependable partner for our financial decisions. Their banking expertise has made a real difference.'],
        ['name' => 'Mr. U. Kundu', 'role' => 'CFO, NLK Engineering & Director, DCIPL', 'quote' => 'A partnership of two years built on trust. Clear advice, transparent communication and excellent follow-up on every issue.'],
    ],

    'articles' => [
        ['title' => 'Understanding Goal-Based Financial Planning', 'tag' => 'Planning', 'image' => 'financial-planning', 'text' => 'Why tying every investment to a specific goal, amount and date leads to better decisions and fewer surprises.', 'url' => 'https://nkfsfinvision.in/goal-based-financial-planning/'],
        ['title' => 'MSME Loan Eligibility & Best Practices', 'tag' => 'MSME', 'image' => 'msme-regulatory-grievances-with-bank', 'text' => 'What lenders look for in an MSME loan application, and how to prepare a file that gets approved faster.', 'url' => 'https://nkfsfinvision.in/msme-regulatory-grievances-with-bank/'],
        ['title' => 'Investment Options for Beginners', 'tag' => 'Investing', 'image' => 'mutual-fund-insurance', 'text' => 'From SIPs to debt funds: a simple guide to the first investments every beginner should understand.', 'url' => 'https://nkfsfinvision.in/investment-advisory/'],
        ['title' => 'Understanding Personal vs Business Loans', 'tag' => 'Loans', 'image' => 'personal-business-loan', 'text' => 'How the two differ in eligibility, rates, documentation and tax treatment, and when to choose each.', 'url' => 'https://nkfsfinvision.in/personal-and-business-loan/'],
        ['title' => 'Retirement Planning: How Early is Early?', 'tag' => 'Retirement', 'image' => 'retirement', 'text' => 'Why starting in your 30s changes everything, and what PF and EPF alone may not cover.', 'url' => 'https://nkfsfinvision.in/retirement-planning/'],
    ],

    'resources_url' => 'https://nkfsfinvision.in/resources/',

    'profiles' => [
        'Salaried',
        'Business',
        'Self Employed Professional (Doctor, Lawyer, CA etc.)',
        'Others',
    ],

    /*
     | Main menu, mirroring nkfsindia.com. Each item may have:
     |   route          named page route (the link becomes "#" while that route is switched off)
     |   fragment       anchor on that page
     |   url            external link
     |   action         'enquiry' opens the free-counselling pop-up
     |   children       dropdown items
     |   children_from  build the dropdown from active services of this type (services table)
     |   child_route    route those dropdown items link to (takes the service slug)
     |   icon           Blade Icons name shown in the phone menu
     */
    'menu' => [
        ['label' => 'Home', 'route' => 'home', 'icon' => 'lucide-house'],
        ['label' => 'About', 'route' => 'about', 'icon' => 'lucide-info', 'children' => [
            ['label' => 'About Us', 'route' => 'about'],
            ['label' => 'Financial Health Quiz', 'route' => 'quiz'],
            ['label' => 'Free One Hour Consultation', 'action' => 'enquiry'],
            ['label' => 'Compatibility Check', 'route' => 'compatibility-check'],
        ]],
        ['label' => 'Core Services', 'route' => 'services', 'icon' => 'lucide-briefcase-business', 'children_from' => 'core', 'child_route' => 'services.show'],
        ['label' => 'Consultancy Services', 'route' => 'consultancy', 'icon' => 'lucide-lightbulb', 'children_from' => 'consultancy', 'child_route' => 'consultancy.show'],
        ['label' => 'Knowledge & Workshop', 'route' => 'knowledge', 'icon' => 'lucide-graduation-cap', 'children' => [
            ['label' => 'Knowledge Centre', 'route' => 'knowledge'],
            ['label' => 'News & Workshops', 'route' => 'news'],
            ['label' => 'Videos', 'route' => 'videos'],
        ]],
        ['label' => 'Compliance', 'route' => 'compliance', 'icon' => 'lucide-shield-check', 'children' => [
            ['label' => 'Grievance Mechanism', 'route' => 'compliance', 'fragment' => 'grievance'],
            ['label' => 'Terms and Conditions', 'route' => 'compliance', 'fragment' => 'terms'],
        ]],
        ['label' => 'Partner with Us', 'route' => 'partner', 'icon' => 'lucide-handshake'],
    ],

    /*
     | Admin panel login created by `php artisan db:seed` (AdminSeeder).
     | Set ADMIN_EMAIL / ADMIN_PASSWORD in .env before seeding production.
     */
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@nkfsindia.in'),
        'password' => env('ADMIN_PASSWORD', 'password'),
    ],

];
