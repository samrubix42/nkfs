<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Seed the core and consultancy services shown on the website.
     * Existing services (matched by slug) are left untouched so admin edits survive a re-seed.
     */
    public function run(): void
    {
        foreach ($this->services() as $service) {
            Service::firstOrCreate(['slug' => $service['slug']], $service + ['is_active' => true]);
        }
    }

    /**
     * @return list<array{type: string, title: string, slug: string, icon: string, excerpt: string, meta_title: string, meta_description: string, sort_order: int, content: string}>
     */
    protected function services(): array
    {
        return [
            [
                'type' => 'core',
                'title' => 'Business & Working Capital Solution',
                'slug' => 'business-working-capital',
                'icon' => 'lucide-building-2',
                'excerpt' => 'Banking cost optimisation, optimised lending rates, treasury and cash-flow management for growing businesses.',
                'meta_title' => 'Business Working Capital Solutions',
                'meta_description' => 'NKFS Fin Vision helps businesses sustain and grow with the right working capital, guidance on government-subsidised schemes and support with regulatory matters, all from a team that has worked inside the banking system.',
                'sort_order' => 1,
                'content' => <<<'HTML'
                <p>NKFS Fin Vision helps businesses sustain and grow with the right working capital, guidance on government-subsidised schemes and support with regulatory matters, all from a team that has worked inside the banking system.</p>
                <h2>At a glance</h2>
                <ul>
                    <li>All types of working capital loans for domestic, export and import businesses</li>
                    <li>Govt. sponsored subsidised schemes consultancy for manufacturers</li>
                    <li>RBI and IRDA regulatory grievance consultancy for business units</li>
                    <li>Customs, GST and SEZ factory / office set-up consultancy</li>
                </ul>
                <h2>What we do for your business</h2>
                <h3>Working Capital Optimisation</h3>
                <p>We review your cash cycle, limits and banking charges, then structure cash credit, overdraft, export packing credit or bill discounting facilities that fit how your business actually runs.</p>
                <h3>Subsidy &amp; Scheme Consultancy</h3>
                <p>Manufacturers can benefit from central and state schemes such as CGTMSE, PMEGP and interest subvention. We identify what you qualify for and help you apply.</p>
                <h3>Regulatory Compliance Support</h3>
                <p>From RBI and IRDA grievances to GST and customs questions, we help business units stay compliant and resolve disputes with banks and insurers.</p>
                <h2>Our simplified process</h2>
                <ol>
                    <li><strong>Assessment</strong>: We study your financials, banking relationships and funding needs.</li>
                    <li><strong>Structuring</strong>: We design the right mix of facilities and terms for your cash cycle.</li>
                    <li><strong>Documentation</strong>: We prepare and check every document the lender will ask for.</li>
                    <li><strong>Approval &amp; Monitoring</strong>: We follow up until sanction and keep reviewing the facility after.</li>
                </ol>
                <h2>Optimise your business capital with NKFS Fin Vision</h2>
                <p>Speak to an ex-banker about your limits, rates and charges. The first consultation is free.</p>
                HTML,
            ],
            [
                'type' => 'core',
                'title' => 'Insurance Gyan & Samadhan',
                'slug' => 'insurance-gyan-samadhan',
                'icon' => 'lucide-umbrella',
                'excerpt' => 'Understand your cover, close protection gaps and resolve insurance grievances with IRDA.',
                'meta_title' => 'Insurance Gyan & Samadhan',
                'meta_description' => 'Rejected claim, short settlement or a mis-sold policy? Our team of insurance experts helps you understand your cover and takes your case to the insurer and, if needed, to IRDAI and the Insurance Ombudsman.',
                'sort_order' => 2,
                'content' => <<<'HTML'
                <p>Rejected claim, short settlement or a mis-sold policy? Our team of insurance experts helps you understand your cover and takes your case to the insurer and, if needed, to IRDAI and the Insurance Ombudsman.</p>
                <h2>At a glance</h2>
                <ul>
                    <li>Claim rejection and short-settlement cases</li>
                    <li>Mis-selling and policy disputes</li>
                    <li>Representation with IRDAI and the Insurance Ombudsman</li>
                    <li>No upfront charges</li>
                </ul>
                <h2>Why NKFS Fin Vision?</h2>
                <h3>Team of Industry Experts</h3>
                <p>Professionals who know how insurers assess claims, working with full transparency and ethics on every case.</p>
                <h3>No Upfront Charges</h3>
                <p>No success fee is charged until your case is resolved and the claim amount reaches your bank account.</p>
                <h2>Our hassle-free process</h2>
                <ol>
                    <li><strong>Reach out to us</strong>: Send a query through the website or message us on WhatsApp.</li>
                    <li><strong>Share case documents</strong>: Policy, claim forms and insurer correspondence. We review everything.</li>
                    <li><strong>Get your issue resolved</strong>: We represent you with the insurer and regulator until it is settled.</li>
                </ol>
                <h2>Our commitment</h2>
                <ul>
                    <li>Latest technology for efficient, trackable case handling</li>
                    <li>Success fee only after the claim amount reaches your bank account</li>
                    <li>Professionals with over 100 years of combined experience in insurance claims</li>
                    <li>24x7 customer support for insurance queries</li>
                </ul>
                <h2>Is your insurance claim stuck?</h2>
                <p>Share your case with us. We will tell you honestly whether it can be won.</p>
                HTML,
            ],
            [
                'type' => 'core',
                'title' => 'Banking Gyan & Samadhan',
                'slug' => 'banking-gyan-samadhan',
                'icon' => 'lucide-landmark',
                'excerpt' => 'Reduce transaction fees and resolve banking grievances through RBI with expert representation.',
                'meta_title' => 'Banking Gyan & Samadhan',
                'meta_description' => 'Unfair charges, EMI overcharges, credit card billing errors or a loan dispute that goes nowhere: our banking experts help you resolve it with your bank and, where needed, through the RBI.',
                'sort_order' => 3,
                'content' => <<<'HTML'
                <p>Unfair charges, EMI overcharges, credit card billing errors or a loan dispute that goes nowhere: our banking experts help you resolve it with your bank and, where needed, through the RBI.</p>
                <h2>At a glance</h2>
                <ul>
                    <li>Loan disputes and EMI overcharges</li>
                    <li>Credit card billing issues</li>
                    <li>Hidden charges and unfair fees</li>
                    <li>Escalation through the RBI Ombudsman</li>
                </ul>
                <h2>Why Banking Gyan &amp; Samadhan?</h2>
                <h3>Team of Banking Experts</h3>
                <p>Former bankers who understand internal processes, rules and the right people to escalate to.</p>
                <h3>Transparent &amp; Ethical Solutions</h3>
                <p>We tell you clearly what is achievable, what it costs and how long it will take.</p>
                <h2>Our hassle-free process</h2>
                <ol>
                    <li><strong>Reach out to us</strong>: Tell us about the issue by phone, WhatsApp or the enquiry form.</li>
                    <li><strong>Share your details</strong>: Bank statements, sanction letters and any correspondence so far.</li>
                    <li><strong>Get your issue resolved</strong>: We handle the communication and follow-up until it is closed.</li>
                </ol>
                <h2>Our commitment</h2>
                <ul>
                    <li>Assistance with loan disputes, EMI overcharges, credit card billing and banking grievance redressal</li>
                    <li>One-on-one consultation with banking experts</li>
                    <li>End-to-end support for documentation, communication and follow-up</li>
                    <li>24x7 dedicated helpline</li>
                </ul>
                <h2>Facing a problem with your bank?</h2>
                <p>Get expert help and resolve it the right way.</p>
                HTML,
            ],
            [
                'type' => 'core',
                'title' => 'Mutual Fund & All Types Insurance',
                'slug' => 'mutual-fund-insurance',
                'icon' => 'lucide-chart-line',
                'excerpt' => 'Goal-based mutual fund investing with life, health and general insurance under one roof.',
                'meta_title' => 'Mutual Funds & All Types of Insurance',
                'meta_description' => 'Growth, protection and long-term wealth, planned together. As an AMFI registered mutual fund distributor and IRDA registered consultant, we help you invest with discipline and stay properly covered.',
                'sort_order' => 4,
                'content' => <<<'HTML'
                <p>Growth, protection and long-term wealth, planned together. As an AMFI registered mutual fund distributor and IRDA registered consultant, we help you invest with discipline and stay properly covered.</p>
                <h2>At a glance</h2>
                <ul>
                    <li>AMFI Registered MFD (ARN-280175)</li>
                    <li>Goal-based SIP planning</li>
                    <li>Life, health, motor and general insurance</li>
                    <li>Periodic portfolio review</li>
                </ul>
                <h2>Mutual fund investment solutions</h2>
                <h3>Systematic Investment Plans (SIP)</h3>
                <p>Invest a fixed amount every month from as little as ₹500 and let compounding do the work.</p>
                <h3>Equity Mutual Funds</h3>
                <p>Diversified exposure to Indian and global equities for long-term wealth creation.</p>
                <h3>Debt &amp; Hybrid Funds</h3>
                <p>Steadier returns and lower volatility for shorter goals and conservative investors.</p>
                <h3>Tax Saving Funds (ELSS)</h3>
                <p>Save tax under Section 80C with the shortest lock-in of any 80C option.</p>
                <h2>Insurance solutions we offer</h2>
                <h3>Life Insurance</h3>
                <p>Term, endowment and ULIP plans to secure your family&apos;s future.</p>
                <h3>Health Insurance</h3>
                <p>Individual and family floater cover for rising medical costs.</p>
                <h3>Motor Insurance</h3>
                <p>Car and two-wheeler cover with cashless claims and 24x7 assistance.</p>
                <h3>General Insurance</h3>
                <p>Home, travel and business asset protection.</p>
                <h2>Why choose NKFS Fin Vision?</h2>
                <ul>
                    <li>Expert advisors with 15+ years of experience</li>
                    <li>Personalised solutions built around your goals</li>
                    <li>Transparency and trust in every recommendation</li>
                    <li>Seamless service from KYC to claims</li>
                </ul>
                <h2>Plan. Protect. Prosper.</h2>
                <p>Start a SIP or review your insurance cover with a free consultation.</p>
                HTML,
            ],
            [
                'type' => 'core',
                'title' => 'Personal & Business Loan',
                'slug' => 'personal-business-loan',
                'icon' => 'lucide-wallet',
                'excerpt' => 'The right loan at the right rate, with guidance on eligibility and documentation.',
                'meta_title' => 'Personal & Business Loans',
                'meta_description' => 'Fast, flexible and transparent loans for your personal needs and business growth, arranged through a trusted network of banks and NBFCs.',
                'sort_order' => 5,
                'content' => <<<'HTML'
                <p>Fast, flexible and transparent loans for your personal needs and business growth, arranged through a trusted network of banks and NBFCs.</p>
                <h2>At a glance</h2>
                <ul>
                    <li>Collateral-free personal loans</li>
                    <li>Working capital, machinery and expansion loans</li>
                    <li>Comparison across lenders</li>
                    <li>Help with eligibility and documents</li>
                </ul>
                <h2>Loans for every need</h2>
                <h3>Personal Loans</h3>
                <p>Collateral-free loans for weddings, education, travel, medical needs or debt consolidation, at competitive rates.</p>
                <h3>Business Loans</h3>
                <p>Funding for working capital, machinery purchase and business expansion, structured around your cash flow.</p>
                <h2>Simple loan process</h2>
                <ol>
                    <li><strong>Consultation</strong>: We understand your requirement and check eligibility.</li>
                    <li><strong>Documentation</strong>: We help you put together a complete, clean file.</li>
                    <li><strong>Approval</strong>: We coordinate with the lender through credit appraisal.</li>
                    <li><strong>Disbursal</strong>: Funds are credited and we stay available for any servicing need.</li>
                </ol>
                <h2>Why choose NKFS Fin Vision?</h2>
                <h3>Transparent Process</h3>
                <p>Clear rates, fees and terms with no surprises.</p>
                <h3>Quick Approvals</h3>
                <p>Well-prepared files move faster through credit.</p>
                <h3>Tailored Solutions</h3>
                <p>The loan structure that suits your repayment capacity.</p>
                <h3>Trusted Lender Network</h3>
                <p>Leading banks and NBFCs under one roof.</p>
                <h2>Need funds for your next step?</h2>
                <p>Tell us what you need and we will find the right lender.</p>
                HTML,
            ],
            [
                'type' => 'core',
                'title' => 'Car and Home Loan',
                'slug' => 'car-home-loan',
                'icon' => 'lucide-house',
                'excerpt' => 'Compare lenders and secure competitive rates for your home or vehicle purchase.',
                'meta_title' => 'Car & Home Loans with NKFS Fin Vision',
                'meta_description' => 'Drive home your new car or move into your dream home with transparent guidance and trusted lender partnerships that get you competitive rates.',
                'sort_order' => 6,
                'content' => <<<'HTML'
                <p>Drive home your new car or move into your dream home with transparent guidance and trusted lender partnerships that get you competitive rates.</p>
                <h2>At a glance</h2>
                <ul>
                    <li>Lender comparison for the lowest rates</li>
                    <li>EMI optimisation</li>
                    <li>PMAY subsidy guidance</li>
                    <li>Balance transfer options</li>
                </ul>
                <h2>Our loan solutions</h2>
                <h3>Car Loans</h3>
                <p>Low-interest options for new and used cars, with lender comparison and an EMI that fits your monthly budget.</p>
                <h3>Home Loans</h3>
                <p>Best available rates for purchase, construction or renovation, help with PMAY government subsidies and complete document processing.</p>
                <h2>Our simple 4-step loan process</h2>
                <ol>
                    <li><strong>Consultation</strong>: Understand your budget, eligibility and preferred lenders.</li>
                    <li><strong>Documentation</strong>: Income, property or vehicle documents, checked before submission.</li>
                    <li><strong>Bank Coordination</strong>: We liaise with the bank through valuation and credit.</li>
                    <li><strong>Approval &amp; Disbursal</strong>: Sanction, agreement and disbursal, tracked to completion.</li>
                </ol>
                <h2>Why choose NKFS Fin Vision?</h2>
                <h3>Lowest Interest Rates</h3>
                <p>We negotiate on your behalf across multiple lenders.</p>
                <h3>End-to-End Guidance</h3>
                <p>From eligibility to disbursal, we handle the details.</p>
                <h3>Fast Processing</h3>
                <p>Complete files and direct lender contacts save time.</p>
                <h3>Trusted Bank Network</h3>
                <p>Partnerships with leading banks and housing finance companies.</p>
                <h2>Ready to get your dream car or home?</h2>
                <p>Compare offers from top lenders with one conversation.</p>
                HTML,
            ],
            [
                'type' => 'core',
                'title' => 'Loan Against Securities',
                'slug' => 'loan-against-securities',
                'icon' => 'lucide-key-round',
                'excerpt' => 'Unlock liquidity against mutual funds, bonds and shares without selling your investments.',
                'meta_title' => 'Loan Against Securities: Mutual Funds, Bonds & Shares',
                'meta_description' => 'Unlock the value of your investments without selling them. A Loan Against Securities (LAS) lets you pledge shares, mutual funds or bonds and raise funds quickly, while your portfolio stays invested.',
                'sort_order' => 7,
                'content' => <<<'HTML'
                <p>Unlock the value of your investments without selling them. A Loan Against Securities (LAS) lets you pledge shares, mutual funds or bonds and raise funds quickly, while your portfolio stays invested.</p>
                <h2>At a glance</h2>
                <ul>
                    <li>Keep your investments and their growth</li>
                    <li>Lower interest than personal loans</li>
                    <li>Pay interest only on what you use</li>
                    <li>Approvals in 24 to 48 hours</li>
                </ul>
                <h2>Eligible securities</h2>
                <h3>Mutual Funds</h3>
                <p>Equity and debt mutual fund units can be pledged online with most lenders.</p>
                <h3>Bonds &amp; Debentures</h3>
                <p>Government securities, PSU and corporate bonds with approved ratings.</p>
                <h3>Equity Shares</h3>
                <p>Shares from the lender&apos;s approved list, held in your demat account.</p>
                <h2>Simple loan process</h2>
                <ol>
                    <li><strong>Consultation</strong>: We review your portfolio and how much you can raise.</li>
                    <li><strong>Document Submission</strong>: KYC and pledge forms, mostly completed online.</li>
                    <li><strong>Lender Matching</strong>: We match you with the lender offering the best terms.</li>
                    <li><strong>Quick Disbursal</strong>: Funds credited within a few working days.</li>
                </ol>
                <h2>Why choose NKFS Fin Vision?</h2>
                <h3>Lowest Interest Rates</h3>
                <p>Competitive rates from multiple lenders.</p>
                <h3>Fast Processing</h3>
                <p>Approvals typically within 24 to 48 hours.</p>
                <h3>Expert Advisory</h3>
                <p>Guidance on loan-to-value and margin calls.</p>
                <h3>Trusted Bank Partnerships</h3>
                <p>Leading banks and NBFCs on our panel.</p>
                <h2>Need immediate liquidity?</h2>
                <p>Find out how much you can raise against your portfolio today.</p>
                HTML,
            ],
            [
                'type' => 'consultancy',
                'title' => 'MSME Business Cost Optimisation',
                'slug' => 'msme-business-cost-optimisation',
                'icon' => 'lucide-trending-down',
                'excerpt' => 'Cut banking and operating costs to improve margins and liquidity.',
                'meta_title' => 'MSME Business Cost Optimisation',
                'meta_description' => 'We help micro, small and medium enterprises improve profitability by cutting unnecessary costs, using resources better and getting more from their banking relationships.',
                'sort_order' => 1,
                'content' => <<<'HTML'
                <p>We help micro, small and medium enterprises improve profitability by cutting unnecessary costs, using resources better and getting more from their banking relationships.</p>
                <h2>Challenges we solve</h2>
                <h3>Financial Inefficiency</h3>
                <p>High banking charges, idle cash and costly borrowing that quietly eat into margins.</p>
                <h3>Lack of Strategic Planning</h3>
                <p>Decisions made without budgets, forecasts or a clear view of cash flow.</p>
                <h3>Underutilised Resources</h3>
                <p>Capacity, people and capital that are not working as hard as they could.</p>
                <h2>How we help your MSME grow</h2>
                <ol>
                    <li><strong>Business Assessment</strong>: A detailed review of costs, banking and operations.</li>
                    <li><strong>Optimisation Blueprint</strong>: A prioritised plan with expected savings.</li>
                    <li><strong>Implementation Support</strong>: We work with your team and bankers to put it in place.</li>
                    <li><strong>Continuous Monitoring</strong>: Regular reviews to keep the gains.</li>
                </ol>
                <h2>Our optimisation solutions</h2>
                <h3>Financial Planning &amp; Control</h3>
                <p>Budgets, MIS and cash-flow forecasting.</p>
                <h3>Process Automation</h3>
                <p>Digital banking and payment tools that save time and fees.</p>
                <h3>Business Restructuring</h3>
                <p>Simplify operations and cost structures.</p>
                <h3>Credit &amp; Loan Optimisation</h3>
                <p>Lower rates and better-structured limits.</p>
                <h3>Tax &amp; Compliance Advisory</h3>
                <p>Stay compliant while using available benefits.</p>
                <h2>Ready to optimise your MSME?</h2>
                <p>Book a free consultation and find out where your business is losing money.</p>
                HTML,
            ],
            [
                'type' => 'consultancy',
                'title' => 'MSME Regulatory Grievances with Bank',
                'slug' => 'msme-regulatory-grievances-with-bank',
                'icon' => 'lucide-scale',
                'excerpt' => 'Structured escalation and follow-up for unresolved banking issues.',
                'meta_title' => 'MSME Regulatory Grievances with Bank',
                'meta_description' => 'We support MSMEs facing issues with banks and lenders, from loan delays and excessive charges to collateral disputes, with structured escalation grounded in RBI rules.',
                'sort_order' => 2,
                'content' => <<<'HTML'
                <p>We support MSMEs facing issues with banks and lenders, from loan delays and excessive charges to collateral disputes, with structured escalation grounded in RBI rules.</p>
                <h2>Our approach</h2>
                <p>Every case is built on the RBI Master Directions, the MSMED Act and the Fair Practices Code that lenders are bound by. We document facts carefully, escalate in the right order and follow up until the matter is closed.</p>
                <h2>Common grievances faced by MSMEs</h2>
                <h3>Loan Rejection or Delay</h3>
                <p>Applications rejected without reason or stuck for months.</p>
                <h3>Excessive Charges or Interest</h3>
                <p>Charges and rate resets that do not match the sanction terms.</p>
                <h3>Collateral or Security Issues</h3>
                <p>Excess collateral demands or delays in releasing security.</p>
                <h3>Improper Documentation</h3>
                <p>Miscommunication and documentation gaps that hold up decisions.</p>
                <h2>Our support framework</h2>
                <ul>
                    <li>Guidance on filing complaints with the RBI Ombudsman through the CMS portal</li>
                    <li>Formal representation and documentation support</li>
                    <li>Help interpreting the relevant regulations and circulars</li>
                    <li>One-on-one advice from certified experts and banking consultants</li>
                    <li>Confidential handling of your data</li>
                </ul>
                <h2>Get assistance</h2>
                <p>Facing an issue with your bank? Talk to our MSME banking experts.</p>
                HTML,
            ],
            [
                'type' => 'consultancy',
                'title' => 'Financial Planning',
                'slug' => 'financial-planning',
                'icon' => 'lucide-compass',
                'excerpt' => 'Step-by-step, goal-based plans from budgeting to estate planning.',
                'meta_title' => 'Financial Planning',
                'meta_description' => 'If you don\'t know where you are going, any road will take you there. Financial planning is the step-by-step process of understanding your present finances, setting goals and building a plan to reach them.',
                'sort_order' => 3,
                'content' => <<<'HTML'
                <p>If you don&apos;t know where you are going, any road will take you there. Financial planning is the step-by-step process of understanding your present finances, setting goals and building a plan to reach them.</p>
                <h2>Why financial planning?</h2>
                <p>Income is rarely certain, while wants and needs keep changing. Financial products have become more complex, and inflation steadily reduces what your savings can buy.</p>
                <p>A written financial plan brings budgeting, saving, investing, insurance and tax together, so each decision supports your goals instead of working against them.</p>
                <h2>Our financial planning process</h2>
                <ol>
                    <li><strong>Introductory Meeting</strong>: A no-obligation first meeting to understand you and your goals.</li>
                    <li><strong>Data Gathering</strong>: Income, expenses, assets, liabilities, insurance and existing investments.</li>
                    <li><strong>Analysis &amp; Plan</strong>: Gaps identified and a written plan with clear recommendations.</li>
                    <li><strong>Implementation</strong>: We help you put the plan into action, product by product.</li>
                    <li><strong>Review</strong>: Periodic reviews as your life and the markets change.</li>
                </ol>
                <h2>Start your financial plan</h2>
                <p>Your first one-hour consultation is free.</p>
                HTML,
            ],
            [
                'type' => 'consultancy',
                'title' => 'Retirement',
                'slug' => 'retirement',
                'icon' => 'lucide-sun',
                'excerpt' => 'Build a dependable income for the years after work.',
                'meta_title' => 'Retirement Planning: How Early is Early?',
                'meta_description' => 'Most people delay retirement planning because it feels far away. But with longer lives, rising medical costs and inflation, the earlier you start, the more time compounding has to work for you.',
                'sort_order' => 4,
                'content' => <<<'HTML'
                <p>Most people delay retirement planning because it feels far away. But with longer lives, rising medical costs and inflation, the earlier you start, the more time compounding has to work for you.</p>
                <h2>Why start now</h2>
                <p>In your 30s and 40s, home loans and children&apos;s education take priority. By your 50s, many realise that PPF and EPF alone will not be enough to maintain their lifestyle for 25 or more years after work.</p>
                <p>Starting early means smaller monthly contributions, more room for growth assets and less pressure later on.</p>
                <h2>After retirement</h2>
                <h3>Post-retirement income</h3>
                <p>Structure withdrawals, annuities and SWPs for a dependable monthly income.</p>
                <h3>Health cover</h3>
                <p>Adequate health insurance so medical costs do not erode your corpus.</p>
                <h3>Peace of mind</h3>
                <p>Our mission is your financial security and independence in retirement.</p>
                <h2>Our goal-based approach</h2>
                <ul>
                    <li>Set the target retirement corpus you will need</li>
                    <li>Choose the right equity and debt asset allocation</li>
                    <li>Build a strategy around your income, age and lifestyle</li>
                    <li>Review periodically and rebalance as you approach retirement</li>
                </ul>
                <h2>How early is early? Today.</h2>
                <p>Find out how much you need for retirement in a free consultation.</p>
                HTML,
            ],
            [
                'type' => 'consultancy',
                'title' => 'Asset Advisory',
                'slug' => 'asset-advisory',
                'icon' => 'lucide-chart-pie',
                'excerpt' => 'Allocation across equity, debt, mutual funds and alternative assets.',
                'meta_title' => 'Financial Life Managers',
                'meta_description' => 'We don\'t call ourselves wealth managers. What we do is Financial Life Management: planning your money around the events of your life, not around products.',
                'sort_order' => 5,
                'content' => <<<'HTML'
                <p>We don&apos;t call ourselves wealth managers. What we do is Financial Life Management: planning your money around the events of your life, not around products.</p>
                <h2>How we work</h2>
                <h3>Our Approach</h3>
                <p>We start with your life events, such as marriage, a home, children&apos;s education and retirement, and allocate across equity, debt, mutual funds and alternative assets to fund them.</p>
                <h3>Our Focus</h3>
                <p>Your behaviour and spending patterns matter as much as returns. We help you build habits that keep the plan on track.</p>
                <h3>What We Avoid</h3>
                <p>Emotional decisions in volatile markets and sales-driven advice. Every recommendation must serve your goals.</p>
                <h2>What asset advisory covers</h2>
                <ul>
                    <li>Asset allocation across equity, debt and alternatives</li>
                    <li>Risk profiling and suitability assessment</li>
                    <li>Periodic portfolio review and rebalancing</li>
                    <li>Transparent reporting and direct access to your advisor</li>
                </ul>
                <h2>Let&apos;s manage your financial life</h2>
                <p>Book a free one-hour consultation with our advisors.</p>
                HTML,
            ],
            [
                'type' => 'consultancy',
                'title' => 'SME IPO Listing',
                'slug' => 'sme-ipo-listing',
                'icon' => 'lucide-rocket',
                'excerpt' => 'Guidance for SMEs preparing to raise capital through listing.',
                'meta_title' => 'SME IPO Listing: Unlock New Growth Opportunities',
                'meta_description' => 'Listing on the SME platforms of BSE and NSE gives growing businesses access to capital, visibility and credibility. We guide you through every stage of the journey.',
                'sort_order' => 6,
                'content' => <<<'HTML'
                <p>Listing on the SME platforms of BSE and NSE gives growing businesses access to capital, visibility and credibility. We guide you through every stage of the journey.</p>
                <h2>How we support your listing</h2>
                <h3>Expert IPO Planning</h3>
                <p>Readiness assessment, timelines and the right issue size for your business.</p>
                <h3>Regulatory Compliance</h3>
                <p>Guidance on SEBI ICDR requirements, disclosures and exchange norms.</p>
                <h3>End-to-End Support</h3>
                <p>Coordination with merchant bankers, auditors, legal advisors and registrars.</p>
                <h2>Our IPO process: a structured approach</h2>
                <ol>
                    <li><strong>Business Evaluation</strong>: Financial health, governance and eligibility for SME listing.</li>
                    <li><strong>Documentation &amp; Compliance</strong>: Restated financials, DRHP preparation and approvals.</li>
                    <li><strong>Valuation &amp; Structuring</strong>: Fair valuation and the right issue structure.</li>
                    <li><strong>Marketing &amp; Listing</strong>: Investor outreach, subscription and listing day.</li>
                </ol>
                <h2>Why choose NKFS FinVision?</h2>
                <h3>Experienced Advisors</h3>
                <p>Capital markets and banking expertise in one team.</p>
                <h3>Proven Track Record</h3>
                <p>Practical experience with growing SMEs.</p>
                <h3>Personalised Support</h3>
                <p>A dedicated point of contact through the process.</p>
                <h2>Thinking about an SME IPO?</h2>
                <p>Find out if your business is ready to list.</p>
                HTML,
            ],
            [
                'type' => 'consultancy',
                'title' => 'Factory / Office Set Up in SEZ Campus',
                'slug' => 'factory-office-set-up-in-sez-campus',
                'icon' => 'lucide-factory',
                'excerpt' => 'Support for setting up operations in Special Economic Zones.',
                'meta_title' => 'Factory / Office Set Up in SEZ Campus',
                'meta_description' => 'Special Economic Zones offer tax incentives, discounted infrastructure and simplified clearances. We help you plan, set up and run your factory or office in an SEZ.',
                'sort_order' => 7,
                'content' => <<<'HTML'
                <p>Special Economic Zones offer tax incentives, discounted infrastructure and simplified clearances. We help you plan, set up and run your factory or office in an SEZ.</p>
                <h2>At a glance</h2>
                <ul>
                    <li>Comprehensive SEZ set-up services</li>
                    <li>Exclusive financial benefits</li>
                    <li>Support from Export Promotion Council &amp; Ministry of Commerce</li>
                </ul>
                <h2>From site selection to operations</h2>
                <p>We guide you through site selection, approvals from the Development Commissioner, and infrastructure planning, so you can start operations faster and with fewer surprises.</p>
                <h2>Benefits of setting up in an SEZ</h2>
                <h3>Premium Infrastructure</h3>
                <p>Ready plots and built-up space with reliable power, water and logistics.</p>
                <h3>Single-Window Clearance</h3>
                <p>Faster approvals through a single point of contact.</p>
                <h3>Financial Guidance</h3>
                <p>SEZ financial modelling, funding and structuring.</p>
                <h3>Tax Incentives</h3>
                <p>Income tax benefits, GST relief and customs duty exemptions for export-oriented units.</p>
                <h2>Looking to establish your business in an SEZ?</h2>
                <p>Our experts will walk you through eligibility, costs and approvals.</p>
                HTML,
            ],
            [
                'type' => 'consultancy',
                'title' => 'Estate Planning',
                'slug' => 'estate-planning',
                'icon' => 'lucide-scroll-text',
                'excerpt' => 'Protect and pass on your wealth smoothly to the next generation.',
                'meta_title' => 'Estate Planning',
                'meta_description' => 'You build assets over a lifetime. Estate planning makes sure they are protected and pass smoothly to the people you choose. Simply put, it is deciding who gets what, and how much.',
                'sort_order' => 8,
                'content' => <<<'HTML'
                <p>You build assets over a lifetime. Estate planning makes sure they are protected and pass smoothly to the people you choose. Simply put, it is deciding who gets what, and how much.</p>
                <h2>Why it matters</h2>
                <p>Young couples often put off estate planning, assuming there is plenty of time. Yet an unexpected event can leave a family facing legal delays just when they need access to funds.</p>
                <p>Many also believe estate planning is only for the wealthy. In reality, anyone with a bank account, a home, investments or insurance benefits from a clear plan.</p>
                <p>Nominations alone are not enough. A nominee is often only a trustee; a proper will and estate plan legally define ownership and greatly reduce the risk of family disputes.</p>
                <h2>What we help with</h2>
                <ul>
                    <li>Drafting a will with legal partners</li>
                    <li>Reviewing and updating nominations across assets</li>
                    <li>Structuring assets and insurance for smooth transfer</li>
                    <li>Planning for minor children and dependants</li>
                </ul>
                <h2>Protect what you have built</h2>
                <p>Start your estate plan with a free consultation.</p>
                HTML,
            ],
        ];
    }
}
