<?php

/*
|--------------------------------------------------------------------------
| Service detail pages
|--------------------------------------------------------------------------
|
| Long-form content for /core-services/{slug} and /consultancy-services/{slug},
| based on the pages at nkfsindia.com. Keys match the 'slug' of each item in
| config('site.core_services') and config('site.consultancy_services').
|
| Every section is optional; the template skips any key that is missing.
|   headline, intro      page hero
|   points               "At a glance" checklist beside the intro
|   blocks_title, blocks feature cards [icon, title, text]
|   body                 free-text paragraphs (long-form pages)
|   list_title, list     checklist section
|   process_title, process  numbered steps [title, text]
|   why_title, why       reasons [icon, title, text]
|   cta                  [title, text, button]
|
*/

return [

    /* ---------------------------------------------------------------- Core */

    'business-working-capital' => [
        'headline' => 'Business Working Capital Solutions',
        'intro' => 'NKFS Fin Vision helps businesses sustain and grow with the right working capital, guidance on government-subsidised schemes and support with regulatory matters, all from a team that has worked inside the banking system.',
        'points' => [
            'All types of working capital loans for domestic, export and import businesses',
            'Govt. sponsored subsidised schemes consultancy for manufacturers',
            'RBI and IRDA regulatory grievance consultancy for business units',
            'Customs, GST and SEZ factory / office set-up consultancy',
        ],
        'blocks_title' => 'What we do for your business',
        'blocks' => [
            ['lucide-wallet', 'Working Capital Optimisation', 'We review your cash cycle, limits and banking charges, then structure cash credit, overdraft, export packing credit or bill discounting facilities that fit how your business actually runs.'],
            ['lucide-landmark', 'Subsidy & Scheme Consultancy', 'Manufacturers can benefit from central and state schemes such as CGTMSE, PMEGP and interest subvention. We identify what you qualify for and help you apply.'],
            ['lucide-shield-check', 'Regulatory Compliance Support', 'From RBI and IRDA grievances to GST and customs questions, we help business units stay compliant and resolve disputes with banks and insurers.'],
        ],
        'process_title' => 'Our simplified process',
        'process' => [
            ['Assessment', 'We study your financials, banking relationships and funding needs.'],
            ['Structuring', 'We design the right mix of facilities and terms for your cash cycle.'],
            ['Documentation', 'We prepare and check every document the lender will ask for.'],
            ['Approval & Monitoring', 'We follow up until sanction and keep reviewing the facility after.'],
        ],
        'cta' => ['Optimise your business capital with NKFS Fin Vision', 'Speak to an ex-banker about your limits, rates and charges. The first consultation is free.', 'Consult Now'],
    ],

    'insurance-gyan-samadhan' => [
        'headline' => 'Insurance Gyan & Samadhan',
        'intro' => 'Rejected claim, short settlement or a mis-sold policy? Our team of insurance experts helps you understand your cover and takes your case to the insurer and, if needed, to IRDAI and the Insurance Ombudsman.',
        'points' => [
            'Claim rejection and short-settlement cases',
            'Mis-selling and policy disputes',
            'Representation with IRDAI and the Insurance Ombudsman',
            'No upfront charges',
        ],
        'blocks_title' => 'Why NKFS Fin Vision?',
        'blocks' => [
            ['lucide-users', 'Team of Industry Experts', 'Professionals who know how insurers assess claims, working with full transparency and ethics on every case.'],
            ['lucide-wallet', 'No Upfront Charges', 'No success fee is charged until your case is resolved and the claim amount reaches your bank account.'],
        ],
        'process_title' => 'Our hassle-free process',
        'process' => [
            ['Reach out to us', 'Send a query through the website or message us on WhatsApp.'],
            ['Share case documents', 'Policy, claim forms and insurer correspondence. We review everything.'],
            ['Get your issue resolved', 'We represent you with the insurer and regulator until it is settled.'],
        ],
        'list_title' => 'Our commitment',
        'list' => [
            'Latest technology for efficient, trackable case handling',
            'Success fee only after the claim amount reaches your bank account',
            'Professionals with over 100 years of combined experience in insurance claims',
            '24x7 customer support for insurance queries',
        ],
        'cta' => ['Is your insurance claim stuck?', 'Share your case with us. We will tell you honestly whether it can be won.', 'Share My Case'],
    ],

    'banking-gyan-samadhan' => [
        'headline' => 'Banking Gyan & Samadhan',
        'intro' => 'Unfair charges, EMI overcharges, credit card billing errors or a loan dispute that goes nowhere: our banking experts help you resolve it with your bank and, where needed, through the RBI.',
        'points' => [
            'Loan disputes and EMI overcharges',
            'Credit card billing issues',
            'Hidden charges and unfair fees',
            'Escalation through the RBI Ombudsman',
        ],
        'blocks_title' => 'Why Banking Gyan & Samadhan?',
        'blocks' => [
            ['lucide-landmark', 'Team of Banking Experts', 'Former bankers who understand internal processes, rules and the right people to escalate to.'],
            ['lucide-shield-check', 'Transparent & Ethical Solutions', 'We tell you clearly what is achievable, what it costs and how long it will take.'],
        ],
        'process_title' => 'Our hassle-free process',
        'process' => [
            ['Reach out to us', 'Tell us about the issue by phone, WhatsApp or the enquiry form.'],
            ['Share your details', 'Bank statements, sanction letters and any correspondence so far.'],
            ['Get your issue resolved', 'We handle the communication and follow-up until it is closed.'],
        ],
        'list_title' => 'Our commitment',
        'list' => [
            'Assistance with loan disputes, EMI overcharges, credit card billing and banking grievance redressal',
            'One-on-one consultation with banking experts',
            'End-to-end support for documentation, communication and follow-up',
            '24x7 dedicated helpline',
        ],
        'cta' => ['Facing a problem with your bank?', 'Get expert help and resolve it the right way.', 'Talk to an Expert'],
    ],

    'mutual-fund-insurance' => [
        'headline' => 'Mutual Funds & All Types of Insurance',
        'intro' => 'Growth, protection and long-term wealth, planned together. As an AMFI registered mutual fund distributor and IRDA registered consultant, we help you invest with discipline and stay properly covered.',
        'points' => [
            'AMFI Registered MFD (ARN-280175)',
            'Goal-based SIP planning',
            'Life, health, motor and general insurance',
            'Periodic portfolio review',
        ],
        'blocks_title' => 'Mutual fund investment solutions',
        'blocks' => [
            ['lucide-calendar-check', 'Systematic Investment Plans (SIP)', 'Invest a fixed amount every month from as little as ₹500 and let compounding do the work.'],
            ['lucide-chart-line', 'Equity Mutual Funds', 'Diversified exposure to Indian and global equities for long-term wealth creation.'],
            ['lucide-layers', 'Debt & Hybrid Funds', 'Steadier returns and lower volatility for shorter goals and conservative investors.'],
            ['lucide-scroll-text', 'Tax Saving Funds (ELSS)', 'Save tax under Section 80C with the shortest lock-in of any 80C option.'],
        ],
        'why_title' => 'Insurance solutions we offer',
        'why' => [
            ['lucide-shield-check', 'Life Insurance', 'Term, endowment and ULIP plans to secure your family\'s future.'],
            ['lucide-users', 'Health Insurance', 'Individual and family floater cover for rising medical costs.'],
            ['lucide-key-round', 'Motor Insurance', 'Car and two-wheeler cover with cashless claims and 24x7 assistance.'],
            ['lucide-umbrella', 'General Insurance', 'Home, travel and business asset protection.'],
        ],
        'list_title' => 'Why choose NKFS Fin Vision?',
        'list' => [
            'Expert advisors with 15+ years of experience',
            'Personalised solutions built around your goals',
            'Transparency and trust in every recommendation',
            'Seamless service from KYC to claims',
        ],
        'cta' => ['Plan. Protect. Prosper.', 'Start a SIP or review your insurance cover with a free consultation.', 'Get in Touch'],
    ],

    'personal-business-loan' => [
        'headline' => 'Personal & Business Loans',
        'intro' => 'Fast, flexible and transparent loans for your personal needs and business growth, arranged through a trusted network of banks and NBFCs.',
        'points' => [
            'Collateral-free personal loans',
            'Working capital, machinery and expansion loans',
            'Comparison across lenders',
            'Help with eligibility and documents',
        ],
        'blocks_title' => 'Loans for every need',
        'blocks' => [
            ['lucide-wallet', 'Personal Loans', 'Collateral-free loans for weddings, education, travel, medical needs or debt consolidation, at competitive rates.'],
            ['lucide-building-2', 'Business Loans', 'Funding for working capital, machinery purchase and business expansion, structured around your cash flow.'],
        ],
        'why_title' => 'Why choose NKFS Fin Vision?',
        'why' => [
            ['lucide-shield-check', 'Transparent Process', 'Clear rates, fees and terms with no surprises.'],
            ['lucide-clock', 'Quick Approvals', 'Well-prepared files move faster through credit.'],
            ['lucide-layers', 'Tailored Solutions', 'The loan structure that suits your repayment capacity.'],
            ['lucide-handshake', 'Trusted Lender Network', 'Leading banks and NBFCs under one roof.'],
        ],
        'process_title' => 'Simple loan process',
        'process' => [
            ['Consultation', 'We understand your requirement and check eligibility.'],
            ['Documentation', 'We help you put together a complete, clean file.'],
            ['Approval', 'We coordinate with the lender through credit appraisal.'],
            ['Disbursal', 'Funds are credited and we stay available for any servicing need.'],
        ],
        'cta' => ['Need funds for your next step?', 'Tell us what you need and we will find the right lender.', 'Apply Now'],
    ],

    'car-home-loan' => [
        'headline' => 'Car & Home Loans with NKFS Fin Vision',
        'intro' => 'Drive home your new car or move into your dream home with transparent guidance and trusted lender partnerships that get you competitive rates.',
        'points' => [
            'Lender comparison for the lowest rates',
            'EMI optimisation',
            'PMAY subsidy guidance',
            'Balance transfer options',
        ],
        'blocks_title' => 'Our loan solutions',
        'blocks' => [
            ['lucide-key-round', 'Car Loans', 'Low-interest options for new and used cars, with lender comparison and an EMI that fits your monthly budget.'],
            ['lucide-house', 'Home Loans', 'Best available rates for purchase, construction or renovation, help with PMAY government subsidies and complete document processing.'],
        ],
        'why_title' => 'Why choose NKFS Fin Vision?',
        'why' => [
            ['lucide-trending-down', 'Lowest Interest Rates', 'We negotiate on your behalf across multiple lenders.'],
            ['lucide-compass', 'End-to-End Guidance', 'From eligibility to disbursal, we handle the details.'],
            ['lucide-clock', 'Fast Processing', 'Complete files and direct lender contacts save time.'],
            ['lucide-landmark', 'Trusted Bank Network', 'Partnerships with leading banks and housing finance companies.'],
        ],
        'process_title' => 'Our simple 4-step loan process',
        'process' => [
            ['Consultation', 'Understand your budget, eligibility and preferred lenders.'],
            ['Documentation', 'Income, property or vehicle documents, checked before submission.'],
            ['Bank Coordination', 'We liaise with the bank through valuation and credit.'],
            ['Approval & Disbursal', 'Sanction, agreement and disbursal, tracked to completion.'],
        ],
        'cta' => ['Ready to get your dream car or home?', 'Compare offers from top lenders with one conversation.', 'Apply Now'],
    ],

    'loan-against-securities' => [
        'headline' => 'Loan Against Securities: Mutual Funds, Bonds & Shares',
        'intro' => 'Unlock the value of your investments without selling them. A Loan Against Securities (LAS) lets you pledge shares, mutual funds or bonds and raise funds quickly, while your portfolio stays invested.',
        'points' => [
            'Keep your investments and their growth',
            'Lower interest than personal loans',
            'Pay interest only on what you use',
            'Approvals in 24 to 48 hours',
        ],
        'blocks_title' => 'Eligible securities',
        'blocks' => [
            ['lucide-chart-pie', 'Mutual Funds', 'Equity and debt mutual fund units can be pledged online with most lenders.'],
            ['lucide-scroll-text', 'Bonds & Debentures', 'Government securities, PSU and corporate bonds with approved ratings.'],
            ['lucide-chart-candlestick', 'Equity Shares', 'Shares from the lender\'s approved list, held in your demat account.'],
        ],
        'why_title' => 'Why choose NKFS Fin Vision?',
        'why' => [
            ['lucide-trending-down', 'Lowest Interest Rates', 'Competitive rates from multiple lenders.'],
            ['lucide-clock', 'Fast Processing', 'Approvals typically within 24 to 48 hours.'],
            ['lucide-award', 'Expert Advisory', 'Guidance on loan-to-value and margin calls.'],
            ['lucide-handshake', 'Trusted Bank Partnerships', 'Leading banks and NBFCs on our panel.'],
        ],
        'process_title' => 'Simple loan process',
        'process' => [
            ['Consultation', 'We review your portfolio and how much you can raise.'],
            ['Document Submission', 'KYC and pledge forms, mostly completed online.'],
            ['Lender Matching', 'We match you with the lender offering the best terms.'],
            ['Quick Disbursal', 'Funds credited within a few working days.'],
        ],
        'cta' => ['Need immediate liquidity?', 'Find out how much you can raise against your portfolio today.', 'Apply Now'],
    ],

    /* ---------------------------------------------------------- Consultancy */

    'msme-business-cost-optimisation' => [
        'headline' => 'MSME Business Cost Optimisation',
        'intro' => 'We help micro, small and medium enterprises improve profitability by cutting unnecessary costs, using resources better and getting more from their banking relationships.',
        'blocks_title' => 'Challenges we solve',
        'blocks' => [
            ['lucide-trending-down', 'Financial Inefficiency', 'High banking charges, idle cash and costly borrowing that quietly eat into margins.'],
            ['lucide-compass', 'Lack of Strategic Planning', 'Decisions made without budgets, forecasts or a clear view of cash flow.'],
            ['lucide-factory', 'Underutilised Resources', 'Capacity, people and capital that are not working as hard as they could.'],
        ],
        'why_title' => 'Our optimisation solutions',
        'why' => [
            ['lucide-chart-line', 'Financial Planning & Control', 'Budgets, MIS and cash-flow forecasting.'],
            ['lucide-sparkles', 'Process Automation', 'Digital banking and payment tools that save time and fees.'],
            ['lucide-layers', 'Business Restructuring', 'Simplify operations and cost structures.'],
            ['lucide-landmark', 'Credit & Loan Optimisation', 'Lower rates and better-structured limits.'],
            ['lucide-scroll-text', 'Tax & Compliance Advisory', 'Stay compliant while using available benefits.'],
        ],
        'process_title' => 'How we help your MSME grow',
        'process' => [
            ['Business Assessment', 'A detailed review of costs, banking and operations.'],
            ['Optimisation Blueprint', 'A prioritised plan with expected savings.'],
            ['Implementation Support', 'We work with your team and bankers to put it in place.'],
            ['Continuous Monitoring', 'Regular reviews to keep the gains.'],
        ],
        'cta' => ['Ready to optimise your MSME?', 'Book a free consultation and find out where your business is losing money.', 'Get a Free Consultation'],
    ],

    'msme-regulatory-grievances-with-bank' => [
        'headline' => 'MSME Regulatory Grievances with Bank',
        'intro' => 'We support MSMEs facing issues with banks and lenders, from loan delays and excessive charges to collateral disputes, with structured escalation grounded in RBI rules.',
        'blocks_title' => 'Common grievances faced by MSMEs',
        'blocks' => [
            ['lucide-clock', 'Loan Rejection or Delay', 'Applications rejected without reason or stuck for months.'],
            ['lucide-wallet', 'Excessive Charges or Interest', 'Charges and rate resets that do not match the sanction terms.'],
            ['lucide-key-round', 'Collateral or Security Issues', 'Excess collateral demands or delays in releasing security.'],
            ['lucide-scroll-text', 'Improper Documentation', 'Miscommunication and documentation gaps that hold up decisions.'],
        ],
        'list_title' => 'Our support framework',
        'list' => [
            'Guidance on filing complaints with the RBI Ombudsman through the CMS portal',
            'Formal representation and documentation support',
            'Help interpreting the relevant regulations and circulars',
            'One-on-one advice from certified experts and banking consultants',
            'Confidential handling of your data',
        ],
        'body_title' => 'Our approach',
        'body' => [
            'Every case is built on the RBI Master Directions, the MSMED Act and the Fair Practices Code that lenders are bound by. We document facts carefully, escalate in the right order and follow up until the matter is closed.',
        ],
        'cta' => ['Get assistance', 'Facing an issue with your bank? Talk to our MSME banking experts.', 'Contact NKFS FinVision'],
    ],

    'financial-planning' => [
        'headline' => 'Financial Planning',
        'intro' => 'If you don\'t know where you are going, any road will take you there. Financial planning is the step-by-step process of understanding your present finances, setting goals and building a plan to reach them.',
        'body_title' => 'Why financial planning?',
        'body' => [
            'Income is rarely certain, while wants and needs keep changing. Financial products have become more complex, and inflation steadily reduces what your savings can buy.',
            'A written financial plan brings budgeting, saving, investing, insurance and tax together, so each decision supports your goals instead of working against them.',
        ],
        'process_title' => 'Our financial planning process',
        'process' => [
            ['Introductory Meeting', 'A no-obligation first meeting to understand you and your goals.'],
            ['Data Gathering', 'Income, expenses, assets, liabilities, insurance and existing investments.'],
            ['Analysis & Plan', 'Gaps identified and a written plan with clear recommendations.'],
            ['Implementation', 'We help you put the plan into action, product by product.'],
            ['Review', 'Periodic reviews as your life and the markets change.'],
        ],
        'cta' => ['Start your financial plan', 'Your first one-hour consultation is free.', 'Contact Us'],
    ],

    'retirement' => [
        'headline' => 'Retirement Planning: How Early is Early?',
        'intro' => 'Most people delay retirement planning because it feels far away. But with longer lives, rising medical costs and inflation, the earlier you start, the more time compounding has to work for you.',
        'body_title' => 'Why start now',
        'body' => [
            'In your 30s and 40s, home loans and children\'s education take priority. By your 50s, many realise that PPF and EPF alone will not be enough to maintain their lifestyle for 25 or more years after work.',
            'Starting early means smaller monthly contributions, more room for growth assets and less pressure later on.',
        ],
        'list_title' => 'Our goal-based approach',
        'list' => [
            'Set the target retirement corpus you will need',
            'Choose the right equity and debt asset allocation',
            'Build a strategy around your income, age and lifestyle',
            'Review periodically and rebalance as you approach retirement',
        ],
        'blocks_title' => 'After retirement',
        'blocks' => [
            ['lucide-wallet', 'Post-retirement income', 'Structure withdrawals, annuities and SWPs for a dependable monthly income.'],
            ['lucide-shield-check', 'Health cover', 'Adequate health insurance so medical costs do not erode your corpus.'],
            ['lucide-sun', 'Peace of mind', 'Our mission is your financial security and independence in retirement.'],
        ],
        'cta' => ['How early is early? Today.', 'Find out how much you need for retirement in a free consultation.', 'Plan My Retirement'],
    ],

    'asset-advisory' => [
        'headline' => 'Financial Life Managers',
        'intro' => 'We don\'t call ourselves wealth managers. What we do is Financial Life Management: planning your money around the events of your life, not around products.',
        'blocks_title' => 'How we work',
        'blocks' => [
            ['lucide-compass', 'Our Approach', 'We start with your life events, such as marriage, a home, children\'s education and retirement, and allocate across equity, debt, mutual funds and alternative assets to fund them.'],
            ['lucide-target', 'Our Focus', 'Your behaviour and spending patterns matter as much as returns. We help you build habits that keep the plan on track.'],
            ['lucide-shield-check', 'What We Avoid', 'Emotional decisions in volatile markets and sales-driven advice. Every recommendation must serve your goals.'],
        ],
        'list_title' => 'What asset advisory covers',
        'list' => [
            'Asset allocation across equity, debt and alternatives',
            'Risk profiling and suitability assessment',
            'Periodic portfolio review and rebalancing',
            'Transparent reporting and direct access to your advisor',
        ],
        'cta' => ['Let\'s manage your financial life', 'Book a free one-hour consultation with our advisors.', 'Book Consultation'],
    ],

    'sme-ipo-listing' => [
        'headline' => 'SME IPO Listing: Unlock New Growth Opportunities',
        'intro' => 'Listing on the SME platforms of BSE and NSE gives growing businesses access to capital, visibility and credibility. We guide you through every stage of the journey.',
        'blocks_title' => 'How we support your listing',
        'blocks' => [
            ['lucide-compass', 'Expert IPO Planning', 'Readiness assessment, timelines and the right issue size for your business.'],
            ['lucide-shield-check', 'Regulatory Compliance', 'Guidance on SEBI ICDR requirements, disclosures and exchange norms.'],
            ['lucide-handshake', 'End-to-End Support', 'Coordination with merchant bankers, auditors, legal advisors and registrars.'],
        ],
        'process_title' => 'Our IPO process: a structured approach',
        'process' => [
            ['Business Evaluation', 'Financial health, governance and eligibility for SME listing.'],
            ['Documentation & Compliance', 'Restated financials, DRHP preparation and approvals.'],
            ['Valuation & Structuring', 'Fair valuation and the right issue structure.'],
            ['Marketing & Listing', 'Investor outreach, subscription and listing day.'],
        ],
        'why_title' => 'Why choose NKFS FinVision?',
        'why' => [
            ['lucide-award', 'Experienced Advisors', 'Capital markets and banking expertise in one team.'],
            ['lucide-chart-line', 'Proven Track Record', 'Practical experience with growing SMEs.'],
            ['lucide-users', 'Personalised Support', 'A dedicated point of contact through the process.'],
        ],
        'cta' => ['Thinking about an SME IPO?', 'Find out if your business is ready to list.', 'Talk to Our Experts'],
    ],

    'factory-office-set-up-in-sez-campus' => [
        'headline' => 'Factory / Office Set Up in SEZ Campus',
        'intro' => 'Special Economic Zones offer tax incentives, discounted infrastructure and simplified clearances. We help you plan, set up and run your factory or office in an SEZ.',
        'points' => [
            'Comprehensive SEZ set-up services',
            'Exclusive financial benefits',
            'Support from Export Promotion Council & Ministry of Commerce',
        ],
        'body_title' => 'From site selection to operations',
        'body' => [
            'We guide you through site selection, approvals from the Development Commissioner, and infrastructure planning, so you can start operations faster and with fewer surprises.',
        ],
        'blocks_title' => 'Benefits of setting up in an SEZ',
        'blocks' => [
            ['lucide-building-2', 'Premium Infrastructure', 'Ready plots and built-up space with reliable power, water and logistics.'],
            ['lucide-check', 'Single-Window Clearance', 'Faster approvals through a single point of contact.'],
            ['lucide-chart-pie', 'Financial Guidance', 'SEZ financial modelling, funding and structuring.'],
            ['lucide-scroll-text', 'Tax Incentives', 'Income tax benefits, GST relief and customs duty exemptions for export-oriented units.'],
        ],
        'cta' => ['Looking to establish your business in an SEZ?', 'Our experts will walk you through eligibility, costs and approvals.', 'Talk to Our Experts'],
    ],

    'estate-planning' => [
        'headline' => 'Estate Planning',
        'intro' => 'You build assets over a lifetime. Estate planning makes sure they are protected and pass smoothly to the people you choose. Simply put, it is deciding who gets what, and how much.',
        'body_title' => 'Why it matters',
        'body' => [
            'Young couples often put off estate planning, assuming there is plenty of time. Yet an unexpected event can leave a family facing legal delays just when they need access to funds.',
            'Many also believe estate planning is only for the wealthy. In reality, anyone with a bank account, a home, investments or insurance benefits from a clear plan.',
            'Nominations alone are not enough. A nominee is often only a trustee; a proper will and estate plan legally define ownership and greatly reduce the risk of family disputes.',
        ],
        'list_title' => 'What we help with',
        'list' => [
            'Drafting a will with legal partners',
            'Reviewing and updating nominations across assets',
            'Structuring assets and insurance for smooth transfer',
            'Planning for minor children and dependants',
        ],
        'cta' => ['Protect what you have built', 'Start your estate plan with a free consultation.', 'Book Consultation'],
    ],

];
