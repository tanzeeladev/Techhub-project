
    // ===================== HAMBURGER TOGGLE =====================
    const hamburgerWhite = document.getElementById('hamburgerWhite');
    const navbarDark     = document.getElementById('navbarDark');
    const closeDarkBtn   = document.getElementById('closeDarkBtn');

    hamburgerWhite.addEventListener('click', () => {
        navbarDark.classList.add('th-open');
    });

    closeDarkBtn.addEventListener('click', () => {
        navbarDark.classList.remove('th-open');
    });

    document.addEventListener('click', (e) => {
        if (navbarDark.classList.contains('th-open') &&
            !navbarDark.contains(e.target) &&
            !hamburgerWhite.contains(e.target)) {
            navbarDark.classList.remove('th-open');
        }
    });

    // ===================== SERVICES DATA =====================
    const services = {
        'web-dev': {
            title: 'Website Development',
            intro: 'Establish a dominant online presence with websites that don\'t just look good, but perform at the highest level. We combine high-end aesthetics with clean, efficient, and enterprise-grade code to ensure your brand stands out.',
            why: [
                { icon: 'fa-trophy',     title: '10+ Years of Expertise',       text: 'Our team has over a decade of experience building websites for businesses of all sizes, from startups to Fortune 500 companies.' },
                { icon: 'fa-rocket',     title: 'Results-Driven Approach',      text: 'We don\'t just build beautiful websites — we build websites that convert visitors into customers and drive measurable business growth.' },
                { icon: 'fa-headset',    title: '24/7 Dedicated Support',       text: 'Our support team is always available. We monitor your website around the clock and fix any issues before they affect your business.' },
                { icon: 'fa-shield',     title: 'Enterprise-Grade Security',    text: 'Every website we build comes with SSL, firewall protection, malware scanning, and regular security audits built right in.' },
                { icon: 'fa-chart-line', title: 'SEO-First Development',        text: 'We integrate technical SEO from day one, ensuring your site is indexed properly and ranks higher on Google from launch.' },
                { icon: 'fa-pen',        title: '100% Custom Design',           text: 'No templates. Every pixel is crafted uniquely to match your brand identity, giving you a truly one-of-a-kind online presence.' }
            ],
            process: [
                { num: '01', title: 'Discovery & Strategy',   text: 'We start with an in-depth consultation to understand your business goals, target audience, and competitors to create the perfect blueprint.' },
                { num: '02', title: 'UI/UX Design',           text: 'Our designers craft wireframes and high-fidelity mockups, presenting multiple creative directions for you to choose from.' },
                { num: '03', title: 'Development & Coding',   text: 'Our engineers build your site using modern, clean code with performance, accessibility, and scalability as top priorities.' },
                { num: '04', title: 'Testing & QA',           text: 'We rigorously test across all browsers, devices, and screen sizes before a single line of code goes live.' },
                { num: '05', title: 'Launch & Deployment',    text: 'We handle the complete launch process — server setup, domain configuration, and DNS propagation with zero downtime.' },
                { num: '06', title: 'Ongoing Maintenance',    text: 'Post-launch, we monitor performance, apply updates, and continuously optimize your site for speed and conversions.' }
            ],
            industries: [
                { icon: 'fa-hospital',          name: 'Healthcare' },
                { icon: 'fa-graduation-cap',    name: 'Education' },
                { icon: 'fa-cart-shopping',     name: 'E-Commerce' },
                { icon: 'fa-building-columns',  name: 'Finance & Banking' },
                { icon: 'fa-hotel',             name: 'Hospitality' },
                { icon: 'fa-house',             name: 'Real Estate' },
                { icon: 'fa-gavel',             name: 'Legal & Law' },
                { icon: 'fa-dumbbell',          name: 'Fitness & Wellness' },
                { icon: 'fa-utensils',          name: 'Food & Restaurant' }
            ],
            techStack: [
                { icon: 'fa-html5',      name: 'HTML5',      fab: true },
                { icon: 'fa-css3-alt',   name: 'CSS3',       fab: true },
                { icon: 'fa-js',         name: 'JavaScript', fab: true },
                { icon: 'fa-react',      name: 'React.js',   fab: true },
                { icon: 'fa-node-js',    name: 'Node.js',    fab: true },
                { icon: 'fa-php',        name: 'PHP',        fab: true },
                { icon: 'fa-wordpress',  name: 'WordPress',  fab: true },
                { icon: 'fa-database',   name: 'MySQL',      fab: false }
            ]
        },
        'web-apps': {
            title: 'Web Apps',
            intro: 'We build complex, browser-based tools and SaaS solutions designed for massive scale and long-term reliability.',
            why: [
                { icon: 'fa-layer-group',       title: 'Scalable Architecture', text: 'We design web apps from the ground up to handle millions of users without compromising speed or stability.' },
                { icon: 'fa-lock',              title: 'Security First',        text: 'We perform penetration testing and security audits at every stage, ensuring your app and user data are never at risk.' },
                { icon: 'fa-plug',              title: 'API-First Approach',    text: 'Our robust API-first design makes it easy to connect your app to mobile apps, third-party tools, and future platforms.' },
                { icon: 'fa-gauge-high',        title: 'High Performance',      text: 'Optimized queries, caching strategies, and efficient code ensure lightning-fast response times even under heavy load.' },
                { icon: 'fa-clock-rotate-left', title: 'Agile Delivery',        text: 'We deliver in iterative sprints, so you see progress quickly and can provide feedback that shapes the final product.' },
                { icon: 'fa-headset',           title: 'Post-Launch Support',   text: 'Our team stays with you after launch, handling bug fixes, updates, and new feature rollouts with zero disruption.' }
            ],
            process: [
                { num: '01', title: 'Requirements Analysis',      text: 'We map out all user stories, roles, and system flows to create a detailed technical specification document.' },
                { num: '02', title: 'System Architecture Design', text: 'We architect the database schema, API structure, and microservices layout before writing a single line of code.' },
                { num: '03', title: 'Frontend Development',       text: 'Building interactive, responsive UI components using React or Vue.js with real-time data binding capabilities.' },
                { num: '04', title: 'Backend & API Development',  text: 'Developing the server-side logic, authentication systems, and database interactions with high security standards.' },
                { num: '05', title: 'Integration & Testing',      text: 'Unit testing, integration testing, and end-to-end QA to ensure every feature works perfectly under all conditions.' },
                { num: '06', title: 'Deployment & Monitoring',    text: 'CI/CD pipeline setup and cloud deployment with 24/7 monitoring, error tracking, and performance alerts.' }
            ],
            industries: [
                { icon: 'fa-briefcase',         name: 'SaaS Startups' },
                { icon: 'fa-building-columns',  name: 'Fintech' },
                { icon: 'fa-truck',             name: 'Logistics' },
                { icon: 'fa-hospital',          name: 'HealthTech' },
                { icon: 'fa-graduation-cap',    name: 'EdTech' },
                { icon: 'fa-chart-bar',         name: 'Business Analytics' },
                { icon: 'fa-gear',              name: 'Manufacturing' },
                { icon: 'fa-store',             name: 'Retail & E-Commerce' },
                { icon: 'fa-landmark',          name: 'Government & Public' }
            ],
            techStack: [
                { icon: 'fa-react',    name: 'React.js',   fab: true },
                { icon: 'fa-vuejs',    name: 'Vue.js',     fab: true },
                { icon: 'fa-node-js',  name: 'Node.js',    fab: true },
                { icon: 'fa-python',   name: 'Python',     fab: true },
                { icon: 'fa-database', name: 'PostgreSQL', fab: false },
                { icon: 'fa-server',   name: 'Redis',      fab: false },
                { icon: 'fa-docker',   name: 'Docker',     fab: true },
                { icon: 'fa-infinity', name: 'CI/CD',      fab: false }
            ]
        },
        'mobile-apps': {
            title: 'iOS/Android Apps',
            intro: 'Bring your business to the palms of your customers\' hands with native and cross-platform mobile excellence.',
            why: [
                { icon: 'fa-mobile-screen', title: 'Cross-Platform Expertise',  text: 'Using Flutter and React Native, we deliver one high-quality codebase that works flawlessly on both iOS and Android.' },
                { icon: 'fa-star',          title: 'Award-Winning UI/UX',       text: 'Our mobile designers follow Apple HIG and Material Design guidelines to create intuitive, beautiful experiences.' },
                { icon: 'fa-bolt',          title: 'Lightning Performance',     text: 'Optimized animations, efficient state management, and native modules ensure your app feels buttery smooth.' },
                { icon: 'fa-upload',        title: 'App Store Submission',      text: 'We handle the full App Store and Google Play submission process, metadata, screenshots, and review compliance.' },
                { icon: 'fa-wifi',          title: 'Offline Capability',        text: 'Our apps sync seamlessly and work even without internet, ensuring a great experience for all users everywhere.' },
                { icon: 'fa-bell',          title: 'Push Notification Systems', text: 'Smart, personalized push notifications built to drive retention, re-engagement, and ultimately more revenue.' }
            ],
            process: [
                { num: '01', title: 'Concept & Strategy',       text: 'Defining the app\'s core value proposition, user personas, and monetization strategy before designing anything.' },
                { num: '02', title: 'Wireframing & Prototyping', text: 'Interactive prototypes are built so you can test the user flow and navigation before any code is written.' },
                { num: '03', title: 'UI Design & Branding',     text: 'Creating a pixel-perfect design system with consistent colors, typography, icons, and component library.' },
                { num: '04', title: 'App Development',          text: 'Coding the frontend, integrating APIs, implementing push notifications, and configuring analytics SDKs.' },
                { num: '05', title: 'Testing on Real Devices',  text: 'Testing on 20+ real iOS and Android devices to catch any performance, compatibility, or UX issues.' },
                { num: '06', title: 'Launch & ASO',             text: 'Publishing your app and optimizing your store listing with keywords, visuals, and descriptions for organic growth.' }
            ],
            industries: [
                { icon: 'fa-cart-shopping', name: 'E-Commerce' },
                { icon: 'fa-heart-pulse',   name: 'Healthcare' },
                { icon: 'fa-utensils',      name: 'Food Delivery' },
                { icon: 'fa-dumbbell',      name: 'Fitness' },
                { icon: 'fa-graduation-cap',name: 'Education' },
                { icon: 'fa-taxi',          name: 'Transportation' },
                { icon: 'fa-money-bill',    name: 'Fintech' },
                { icon: 'fa-gamepad',       name: 'Gaming' },
                { icon: 'fa-hotel',         name: 'Travel & Hotels' }
            ],
            techStack: [
                { icon: 'fa-react',       name: 'React Native', fab: true },
                { icon: 'fa-mobile',      name: 'Flutter',      fab: false },
                { icon: 'fa-swift',       name: 'Swift',        fab: true },
                { icon: 'fa-android',     name: 'Kotlin',       fab: true },
                { icon: 'fa-fire',        name: 'Firebase',     fab: false },
                { icon: 'fa-node-js',     name: 'Node.js',      fab: true },
                { icon: 'fa-apple',       name: 'Xcode',        fab: true },
                { icon: 'fa-google-play', name: 'Play Store',   fab: true }
            ]
        },
        'ai-trans': {
            title: 'AI Transformation',
            intro: 'Revolutionize your entire business ecosystem with the power of Artificial Intelligence. We help you integrate advanced machine learning and automation into your existing workflow.',
            why: [
                { icon: 'fa-brain',           title: 'Deep AI Expertise',         text: 'Our team includes ML engineers, data scientists, and AI architects who have built real-world AI systems across multiple industries.' },
                { icon: 'fa-gears',           title: 'End-to-End Integration',    text: 'We don\'t just build AI models — we integrate them seamlessly into your existing tools, workflows, and business processes.' },
                { icon: 'fa-chart-line',      title: 'Measurable ROI',            text: 'Every AI solution we deliver is tied to real business KPIs — cost savings, revenue increase, or operational efficiency gains.' },
                { icon: 'fa-shield-halved',   title: 'Ethical AI Practices',      text: 'We build transparent, explainable, and bias-free AI systems that comply with data privacy laws and ethical standards.' },
                { icon: 'fa-bolt',            title: 'Rapid Prototyping',         text: 'We deliver working AI proof-of-concept prototypes within weeks, not months, so you see value faster.' },
                { icon: 'fa-user-tie',        title: 'Dedicated AI Consultants',  text: 'You get a dedicated AI consultant who guides your organization through the full transformation journey from day one.' }
            ],
            process: [
                { num: '01', title: 'AI Readiness Audit',          text: 'Assessing your current data infrastructure, processes, and team capabilities to identify the best AI opportunities.' },
                { num: '02', title: 'Use Case Prioritization',     text: 'Defining high-impact, low-risk AI use cases that deliver quick wins and build internal confidence in AI adoption.' },
                { num: '03', title: 'Data Preparation',            text: 'Cleaning, labeling, and structuring your data pipelines to feed the machine learning models accurately.' },
                { num: '04', title: 'Model Development & Training', text: 'Building, training, and fine-tuning custom AI models on your specific business data for maximum accuracy.' },
                { num: '05', title: 'Integration & Deployment',    text: 'Embedding AI models into your existing software systems, dashboards, or APIs with minimal disruption.' },
                { num: '06', title: 'Monitoring & Retraining',     text: 'Continuously monitoring model performance and retraining with new data to ensure accuracy stays high over time.' }
            ],
            industries: [
                { icon: 'fa-hospital',          name: 'Healthcare & Diagnostics' },
                { icon: 'fa-building-columns',  name: 'Finance & Insurance' },
                { icon: 'fa-cart-shopping',     name: 'Retail & E-Commerce' },
                { icon: 'fa-gear',              name: 'Manufacturing' },
                { icon: 'fa-truck',             name: 'Supply Chain' },
                { icon: 'fa-graduation-cap',    name: 'Education' },
                { icon: 'fa-landmark',          name: 'Government' },
                { icon: 'fa-tower-broadcast',   name: 'Media & Telecom' },
                { icon: 'fa-seedling',          name: 'Agriculture' }
            ],
            techStack: [
                { icon: 'fa-python',       name: 'Python',       fab: true },
                { icon: 'fa-brain',        name: 'TensorFlow',   fab: false },
                { icon: 'fa-fire',         name: 'PyTorch',      fab: false },
                { icon: 'fa-robot',        name: 'OpenAI GPT',   fab: false },
                { icon: 'fa-database',     name: 'Vector DBs',   fab: false },
                { icon: 'fa-cloud',        name: 'AWS SageMaker',fab: false },
                { icon: 'fa-chart-simple', name: 'Scikit-Learn', fab: false },
                { icon: 'fa-server',       name: 'Apache Spark', fab: false }
            ]
        },
        'data-analytics': {
            title: 'Data & Analytics',
            intro: 'Uncover the hidden patterns and untapped potential within your business data. We transform raw, messy data into beautiful, actionable insights.',
            why: [
                { icon: 'fa-magnifying-glass-chart', title: 'Proven Data Methodology',   text: 'We follow industry-standard data frameworks — from ingestion to visualization — ensuring accuracy and reliability at every step.' },
                { icon: 'fa-clock',                  title: 'Real-Time Insights',         text: 'Our dashboards update in real-time, giving your team the most current picture of your business performance at any moment.' },
                { icon: 'fa-lock',                   title: 'GDPR & HIPAA Compliant',    text: 'We implement rigorous compliance standards and encryption protocols to keep your sensitive data legally protected.' },
                { icon: 'fa-people-group',           title: 'Cross-Team Collaboration',  text: 'Our analytics solutions are designed to be used by both technical and non-technical teams with intuitive interfaces.' },
                { icon: 'fa-arrows-rotate',          title: 'Automated Reporting',       text: 'Eliminate manual reporting forever. We automate daily, weekly, and monthly reports delivered straight to your inbox.' },
                { icon: 'fa-trophy',                 title: 'Competitive Benchmarking',  text: 'We help you measure your performance against industry leaders so you always know where you stand in the market.' }
            ],
            process: [
                { num: '01', title: 'Data Discovery & Audit',      text: 'Mapping all your data sources — CRMs, ERPs, social media, databases — to understand what data you have and what\'s missing.' },
                { num: '02', title: 'Data Warehouse Setup',        text: 'Building a centralized, structured data warehouse that acts as the single source of truth for your entire organization.' },
                { num: '03', title: 'ETL Pipeline Development',    text: 'Creating automated Extract, Transform, Load pipelines that clean and normalize data from all sources continuously.' },
                { num: '04', title: 'Dashboard & Visualization',   text: 'Designing interactive BI dashboards using Tableau, Power BI, or custom tools with drill-down capabilities.' },
                { num: '05', title: 'Advanced Analytics & Modeling', text: 'Applying statistical models and predictive analytics to forecast trends and identify growth opportunities.' },
                { num: '06', title: 'Training & Handover',         text: 'Training your team to interpret dashboards and use analytical tools independently after project completion.' }
            ],
            industries: [
                { icon: 'fa-building-columns', name: 'Finance' },
                { icon: 'fa-hospital',         name: 'Healthcare' },
                { icon: 'fa-cart-shopping',    name: 'Retail' },
                { icon: 'fa-gear',             name: 'Manufacturing' },
                { icon: 'fa-graduation-cap',   name: 'Education' },
                { icon: 'fa-truck',            name: 'Logistics' },
                { icon: 'fa-tower-broadcast',  name: 'Media' },
                { icon: 'fa-seedling',         name: 'Agriculture' },
                { icon: 'fa-landmark',         name: 'Government' }
            ],
            techStack: [
                { icon: 'fa-python',    name: 'Python',        fab: true },
                { icon: 'fa-database',  name: 'SQL / BigQuery',fab: false },
                { icon: 'fa-chart-pie', name: 'Power BI',      fab: false },
                { icon: 'fa-chart-bar', name: 'Tableau',       fab: false },
                { icon: 'fa-server',    name: 'Apache Kafka',  fab: false },
                { icon: 'fa-cloud',     name: 'Google Cloud',  fab: false },
                { icon: 'fa-snowflake', name: 'Snowflake',     fab: false },
                { icon: 'fa-shuffle',   name: 'Apache Airflow',fab: false }
            ]
        },
        'digital-marketing': {
            title: 'Digital Marketing & SEO',
            intro: 'Increase your reach and convert casual visitors into loyal, paying customers using scientific, data-driven strategies.',
            why: [
                { icon: 'fa-magnifying-glass', title: 'Proven SEO Track Record',   text: 'We have helped dozens of businesses rank on Page 1 of Google within 3–6 months using white-hat SEO strategies.' },
                { icon: 'fa-bullseye',         title: 'Laser-Targeted Campaigns',  text: 'Our paid campaigns are built on detailed audience research, ensuring your budget reaches only your ideal customers.' },
                { icon: 'fa-chart-line',       title: 'Transparent Reporting',     text: 'Monthly reports with clear, honest data — no jargon, just the numbers that matter to your bottom line.' },
                { icon: 'fa-pen-nib',          title: 'Creative Content Team',     text: 'Our in-house writers, designers, and video editors produce content that tells your brand story and builds authority.' },
                { icon: 'fa-arrows-rotate',    title: 'Continuous Optimization',   text: 'We test, analyze, and refine campaigns weekly to ensure your ROI keeps improving month after month.' },
                { icon: 'fa-handshake',        title: 'Long-Term Partnership',     text: 'We work as an extension of your team, aligned with your business goals and growing with you for the long term.' }
            ],
            process: [
                { num: '01', title: 'Brand & Competitor Audit',   text: 'Deep analysis of your current online presence and a competitive study to find gaps and opportunities in your market.' },
                { num: '02', title: 'Strategy & Goal Setting',    text: 'Setting clear, measurable KPIs and building a comprehensive multi-channel digital marketing roadmap.' },
                { num: '03', title: 'SEO & Content Execution',    text: 'Implementing on-page, off-page, and technical SEO while producing high-quality content that ranks and converts.' },
                { num: '04', title: 'Paid Campaign Launch',       text: 'Launching optimized PPC campaigns on Google, Meta, and LinkedIn with tight budget controls and A/B testing.' },
                { num: '05', title: 'Community & Social Growth',  text: 'Growing your social media presence through consistent, platform-specific content and community engagement.' },
                { num: '06', title: 'Reporting & Optimization',   text: 'Monthly performance reviews with strategic pivots based on data to continuously improve results.' }
            ],
            industries: [
                { icon: 'fa-cart-shopping',  name: 'E-Commerce' },
                { icon: 'fa-hospital',       name: 'Healthcare' },
                { icon: 'fa-house',          name: 'Real Estate' },
                { icon: 'fa-graduation-cap', name: 'Education' },
                { icon: 'fa-utensils',       name: 'Restaurants' },
                { icon: 'fa-dumbbell',       name: 'Fitness & Wellness' },
                { icon: 'fa-gavel',          name: 'Legal Services' },
                { icon: 'fa-hotel',          name: 'Travel & Tourism' },
                { icon: 'fa-shirt',          name: 'Fashion & Lifestyle' }
            ],
            techStack: [
                { icon: 'fa-google',       name: 'Google Ads',      fab: true },
                { icon: 'fa-meta',         name: 'Meta Ads',        fab: true },
                { icon: 'fa-chart-bar',    name: 'Google Analytics',fab: false },
                { icon: 'fa-magnifying-glass', name: 'SEMrush',     fab: false },
                { icon: 'fa-link',         name: 'Ahrefs',          fab: false },
                { icon: 'fa-envelope',     name: 'Mailchimp',       fab: false },
                { icon: 'fa-share-nodes',  name: 'Hootsuite',       fab: false },
                { icon: 'fa-bullhorn',     name: 'HubSpot',         fab: false }
            ]
        },
        'cloud': {
            title: 'Cloud Computing',
            intro: 'Migrate your business to the future. Our cloud solutions provide extreme scalability, flexibility, and bulletproof security.',
            why: [
                { icon: 'fa-certificate',       title: 'Certified Cloud Architects', text: 'Our team holds AWS, Azure, and GCP certifications, ensuring your cloud infrastructure is built to industry best practices.' },
                { icon: 'fa-piggy-bank',        title: 'Cost Optimization Experts',  text: 'We analyze your cloud billing, eliminate waste, and regularly save clients 30–50% on their monthly infrastructure costs.' },
                { icon: 'fa-shield-halved',     title: 'Zero-Trust Security',        text: 'We implement zero-trust architecture, identity management, and 24/7 threat monitoring to protect your cloud environment.' },
                { icon: 'fa-arrows-up-to-line', title: 'Infinite Scalability',       text: 'Our cloud solutions auto-scale with your traffic, handling sudden spikes without any manual intervention or downtime.' },
                { icon: 'fa-clock-rotate-left', title: 'Disaster Recovery Ready',   text: 'Comprehensive backup and recovery plans ensure your data is back online within minutes, even in worst-case scenarios.' },
                { icon: 'fa-handshake',         title: 'Vendor-Neutral Advice',     text: 'We recommend the right cloud platform for your specific needs — not the one with the biggest commission.' }
            ],
            process: [
                { num: '01', title: 'Cloud Readiness Assessment', text: 'Auditing your current infrastructure, workloads, and data to create a detailed cloud migration roadmap.' },
                { num: '02', title: 'Architecture Design',        text: 'Designing a secure, scalable cloud architecture with proper networking, IAM roles, and resource grouping.' },
                { num: '03', title: 'Migration Execution',        text: 'Executing the migration in phases — starting with low-risk workloads — with zero data loss guaranteed.' },
                { num: '04', title: 'Security Hardening',         text: 'Implementing encryption, firewall rules, intrusion detection, and compliance controls after migration.' },
                { num: '05', title: 'DevOps & Automation',        text: 'Setting up CI/CD pipelines, infrastructure as code, and auto-scaling policies for smooth ongoing operations.' },
                { num: '06', title: 'Monitoring & Optimization',  text: 'Continuous cost analysis, performance monitoring, and monthly optimization reviews to keep your cloud lean.' }
            ],
            industries: [
                { icon: 'fa-hospital',         name: 'Healthcare' },
                { icon: 'fa-building-columns', name: 'Finance & Banking' },
                { icon: 'fa-cart-shopping',    name: 'E-Commerce' },
                { icon: 'fa-graduation-cap',   name: 'Education' },
                { icon: 'fa-gear',             name: 'Manufacturing' },
                { icon: 'fa-truck',            name: 'Logistics' },
                { icon: 'fa-gamepad',          name: 'Gaming' },
                { icon: 'fa-landmark',         name: 'Government' },
                { icon: 'fa-briefcase',        name: 'SaaS Companies' }
            ],
            techStack: [
                { icon: 'fa-aws',          name: 'AWS',        fab: true },
                { icon: 'fa-microsoft',    name: 'Azure',      fab: true },
                { icon: 'fa-google',       name: 'Google Cloud',fab: true },
                { icon: 'fa-docker',       name: 'Docker',     fab: true },
                { icon: 'fa-dharmachakra', name: 'Kubernetes', fab: false },
                { icon: 'fa-infinity',     name: 'Terraform',  fab: false },
                { icon: 'fa-code-branch',  name: 'GitLab CI',  fab: false },
                { icon: 'fa-chart-simple', name: 'Datadog',    fab: false }
            ]
        }
    };

    // ===================== TAB SWITCHER =====================
    function switchTab(btn, tabId) {
        const allBtns = btn.closest('.th-section-tabs').querySelectorAll('.th-tab-btn');
        const allTabs = document.querySelectorAll('.th-tab-content');
        allBtns.forEach(b => b.classList.remove('th-active'));
        allTabs.forEach(t => t.classList.remove('th-active'));
        btn.classList.add('th-active');
        document.getElementById(tabId).classList.add('th-active');
    }

    // ===================== RENDER SERVICE =====================
    function renderService(id) {
        const s = services[id];
        if (!s) {
            document.getElementById('detailContent').innerHTML = `
                <div class="th-not-found">
                    <h2>Service not found</h2>
                    <p><a href="index.html">← Go back to all services</a></p>
                </div>`;
            return;
        }

        document.title = s.title + ' - TechHub';

        document.querySelectorAll('.th-sidebar-item').forEach(el => el.classList.remove('th-active'));
        const active = document.getElementById('sidebar-' + id);
        if (active) active.classList.add('th-active');

        const whyHtml = `<div class="th-why-list">${s.why.map(w => `
            <div class="th-why-row">
                <div class="th-why-row-icon"><i class="fas ${w.icon}"></i></div>
                <div class="th-why-row-text"><h4>${w.title}</h4><p>${w.text}</p></div>
            </div>`).join('')}</div>`;

        const processHtml = `<div class="th-process-list">${s.process.map(p => `
            <div class="th-process-step">
                <div class="th-step-num">${p.num}</div>
                <div class="th-step-text"><h4>${p.title}</h4><p>${p.text}</p></div>
            </div>`).join('')}</div>`;

        const industriesHtml = `<div class="th-industries-grid">${s.industries.map(i => `
            <div class="th-industry-item">
                <i class="fas ${i.icon}"></i>
                <span>${i.name}</span>
            </div>`).join('')}</div>`;

        const techHtml = `<div class="th-tech-grid">${s.techStack.map(t => `
            <div class="th-tech-item">
                <i class="${t.fab ? 'fab' : 'fas'} ${t.icon}"></i>
                <span>${t.name}</span>
            </div>`).join('')}</div>`;

        document.getElementById('detailContent').innerHTML = `
            <h1>${s.title}</h1>
            <p>${s.intro}</p>

            <div class="th-section-tabs">
                <button class="th-tab-btn th-active" onclick="switchTab(this, 'tab-why')">Why Choose Us?</button>
                <button class="th-tab-btn" onclick="switchTab(this, 'tab-process')">Our Process</button>
                <button class="th-tab-btn" onclick="switchTab(this, 'tab-industries')">Industries Served</button>
                <button class="th-tab-btn" onclick="switchTab(this, 'tab-tech')">Tech Stack</button>
            </div>

            <div class="th-tab-content th-active" id="tab-why">
                <div class="th-section-heading">Why Choose Our ${s.title} Services?</div>
                ${whyHtml}
            </div>
            <div class="th-tab-content" id="tab-process">
                <div class="th-section-heading">Our ${s.title} Process</div>
                ${processHtml}
            </div>
            <div class="th-tab-content" id="tab-industries">
                <div class="th-section-heading">Industries We Have Served</div>
                ${industriesHtml}
            </div>
            <div class="th-tab-content" id="tab-tech">
                <div class="th-section-heading">Our Tech Stack</div>
                ${techHtml}
            </div>

            <div class="th-cta-container">
                <h2 style="margin-bottom:20px; font-weight:800;">Let's Build Something Great Together</h2>
                <a href="./servicecontact.html" class="th-main-contact-btn">Contact Us</a>
            </div>`;
    }

    // ===================== INIT =====================
    const params = new URLSearchParams(window.location.search);
    const serviceId = params.get('service') || 'web-dev';
    renderService(serviceId);
