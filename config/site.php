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

    'name' => 'NKFS FinVision',
    'legal_name' => 'N K Financial Services',
    'tagline' => "Today's Awareness, Tomorrow's Protection",
    'philosophy' => 'Transparency. Integrity. Growth.',
    'experience_years' => 15,
    'clients' => 200,

    'contact' => [
        'phone' => '+91 90384 12008',
        'phone_raw' => '+919038412008',
        'email' => 'nkfsindia@gmail.com',
        'whatsapp' => 'https://wa.me/919038412008',
        'location' => 'Chandni Chowk, Kolkata, West Bengal',
        'map' => 'https://maps.google.com/?q=Chandni+Chowk+Kolkata',
        'map_embed' => 'https://maps.google.com/maps?q=Chandni%20Chowk%20Kolkata&output=embed',
        'hours' => 'Mon - Sat, 10:00 AM - 7:00 PM',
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

    'core_services' => [
        ['slug' => 'business-working-capital', 'icon' => 'lucide-building-2', 'title' => 'Business & Working Capital Solution', 'text' => 'Banking cost optimisation, optimised lending rates, treasury and cash-flow management for growing businesses.'],
        ['slug' => 'insurance-gyan-samadhan', 'icon' => 'lucide-umbrella', 'title' => 'Insurance Gyan & Samadhan', 'text' => 'Understand your cover, close protection gaps and resolve insurance grievances with IRDA.'],
        ['slug' => 'banking-gyan-samadhan', 'icon' => 'lucide-landmark', 'title' => 'Banking Gyan & Samadhan', 'text' => 'Reduce transaction fees and resolve banking grievances through RBI with expert representation.'],
        ['slug' => 'mutual-fund-insurance', 'icon' => 'lucide-chart-line', 'title' => 'Mutual Fund & All Types Insurance', 'text' => 'Goal-based mutual fund investing with life, health and general insurance under one roof.'],
        ['slug' => 'personal-business-loan', 'icon' => 'lucide-wallet', 'title' => 'Personal & Business Loan', 'text' => 'The right loan at the right rate, with guidance on eligibility and documentation.'],
        ['slug' => 'car-home-loan', 'icon' => 'lucide-house', 'title' => 'Car and Home Loan', 'text' => 'Compare lenders and secure competitive rates for your home or vehicle purchase.'],
        ['slug' => 'loan-against-securities', 'icon' => 'lucide-key-round', 'title' => 'Loan Against Securities', 'text' => 'Unlock liquidity against mutual funds, bonds and shares without selling your investments.'],
    ],

    'consultancy_services' => [
        ['slug' => 'msme-business-cost-optimisation', 'icon' => 'lucide-trending-down', 'title' => 'MSME Business Cost Optimisation', 'text' => 'Cut banking and operating costs to improve margins and liquidity.'],
        ['slug' => 'msme-regulatory-grievances-with-bank', 'icon' => 'lucide-scale', 'title' => 'MSME Regulatory Grievances with Bank', 'text' => 'Structured escalation and follow-up for unresolved banking issues.'],
        ['slug' => 'financial-planning', 'icon' => 'lucide-compass', 'title' => 'Financial Planning', 'text' => 'Step-by-step, goal-based plans from budgeting to estate planning.'],
        ['slug' => 'retirement', 'icon' => 'lucide-sun', 'title' => 'Retirement', 'text' => 'Build a dependable income for the years after work.'],
        ['slug' => 'asset-advisory', 'icon' => 'lucide-chart-pie', 'title' => 'Asset Advisory', 'text' => 'Allocation across equity, debt, mutual funds and alternative assets.'],
        ['slug' => 'sme-ipo-listing', 'icon' => 'lucide-rocket', 'title' => 'SME IPO Listing', 'text' => 'Guidance for SMEs preparing to raise capital through listing.'],
        ['slug' => 'factory-office-set-up-in-sez-campus', 'icon' => 'lucide-factory', 'title' => 'Factory / Office Set Up in SEZ Campus', 'text' => 'Support for setting up operations in Special Economic Zones.'],
        ['slug' => 'estate-planning', 'icon' => 'lucide-scroll-text', 'title' => 'Estate Planning', 'text' => 'Protect and pass on your wealth smoothly to the next generation.'],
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
     |   children_from  build the dropdown from a services list in this file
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
        ['label' => 'Core Services', 'route' => 'services', 'icon' => 'lucide-briefcase-business', 'children_from' => 'core_services', 'child_route' => 'services.show'],
        ['label' => 'Consultancy Services', 'route' => 'consultancy', 'icon' => 'lucide-lightbulb', 'children_from' => 'consultancy_services', 'child_route' => 'consultancy.show'],
        ['label' => 'Knowledge & Workshop', 'route' => 'knowledge', 'icon' => 'lucide-graduation-cap', 'children' => [
            ['label' => 'News', 'route' => 'knowledge', 'fragment' => 'news'],
            ['label' => 'Videos', 'route' => 'knowledge', 'fragment' => 'videos'],
        ]],
        ['label' => 'Compliance', 'route' => 'compliance', 'icon' => 'lucide-shield-check', 'children' => [
            ['label' => 'Grievance Mechanism', 'route' => 'compliance', 'fragment' => 'grievance'],
            ['label' => 'Terms and Conditions', 'route' => 'compliance', 'fragment' => 'terms'],
        ]],
        ['label' => 'Partner with Us', 'route' => 'partner', 'icon' => 'lucide-handshake'],
    ],

];
