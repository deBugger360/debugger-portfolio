/**
 * Central API client for consuming the Laravel Headless CMS (/api/v1).
 * Falls back gracefully to the original static portfolio data if the API
 * is unavailable during local development or initial setup.
 */

const API_BASE_URL =
  import.meta.env.PUBLIC_API_BASE_URL || 'http://127.0.0.1:8000/api/v1';

export const fallbackData = {
  siteSettings: {
    identity: {
      site_title: 'Churchill Emmanuel — Full-Stack Systems Engineer & Product Builder',
      owner_name: 'Churchill Emmanuel',
      designation: 'Systems Engineer',
      short_bio:
        'Churchill Emmanuel is a full-stack systems engineer and product builder who designs scalable platforms, offline-first architectures, and high-performance web applications using Laravel, PHP, Python, and modern JavaScript frameworks.',
      contact_email: 'chiboy.debugger@gmail.com',
    },
    hero: {
      eyebrow: 'Engineered For Impact.',
      headline: 'Scalable Digital Systems',
      intro:
        'Hi! My name is Churchill Emmanuel, and I design platforms, automation systems, and intelligent applications that turn ideas into reliable products.',
      primary_cta: { label: 'View Projects', url: '#work' },
      secondary_cta: { label: 'Start a Project', url: '#contact' },
      micro_line: 'Scalable Systems • Product Engineering • Offline-First Architectures',
    },
    cta: {
      heading: "Building something ambitious? Let's engineer it together.",
      subtitle: 'Turn your complex requirements into a streamlined, scalable reality.',
      button_label: 'Start a Project',
      button_url: 'mailto:chiboy.debugger@gmail.com',
    },
    availability: {
      is_available: true,
      text: 'Available for work',
    },
    social_links: [
      { platform: 'GitHub', url: 'https://github.com/deBugger360' },
      { platform: 'Dribbble', url: 'https://dribbble.com/deBugger' },
      { platform: 'LinkedIn', url: 'https://www.linkedin.com/in/churchill-emmanuel-130725130/' },
      { platform: 'Twitter', url: 'https://x.com/chiboy_debugger' },
    ],
    footer: {
      text: 'Designed & Engineered by',
      copyright_year: '2026',
    },
    seo: {
      title: 'Churchill Emmanuel — Full-Stack Systems Engineer & Product Builder',
      description:
        'Churchill Emmanuel is a full-stack systems engineer and product builder who designs scalable platforms, offline-first architectures, and high-performance web applications using Laravel, PHP, Python, and modern JavaScript frameworks.',
    },
  },
  organizations: [
    {
      name: 'Debug Lab',
      slug: 'debug-lab',
      logo_url: '/assets/images/trusted-by/logo-white.png',
      is_reversed_logo: true,
    },
    {
      name: 'Ekiti State House of Assembly',
      slug: 'ekha',
      logo_url: '/assets/images/trusted-by/ekhoalogo.svg',
      is_reversed_logo: true,
    },
    {
      name: 'Kinplus Technologies',
      slug: 'kinplus',
      logo_url: '/assets/images/trusted-by/kinplus.png',
      is_reversed_logo: false,
    },
    {
      name: 'Softicu Technologies',
      slug: 'softicu',
      logo_url: '/assets/images/trusted-by/softicu.png',
      is_reversed_logo: false,
    },
  ],
  services: [
    {
      title: 'Systems Engineering',
      slug: 'systems-engineering',
      icon: 'systems',
      short_description:
        'Architecting robust, fault-tolerant platforms that scale with your business logic and data needs.',
    },
    {
      title: 'Product Development',
      slug: 'product-development',
      icon: 'product',
      short_description:
        'Translating complex requirements into seamless, user-centric experiences from MVP to enterprise grade.',
    },
    {
      title: 'Platform Thinking',
      slug: 'platform-thinking',
      icon: 'platform',
      short_description:
        'Efficiency through code, automated workflows, and modular design patterns that reduce technical debt.',
    },
  ],
  projects: [
    {
      title: 'Invoice Generator',
      slug: 'invoice-generator',
      excerpt: 'A privacy-first, serverless invoice & receipt generator',
      description:
        "Result: This provides a professional WYSIWYG experience that works offline, requires zero login, and keeps all financial data in the user's browser.",
      cover_image_url: '/assets/images/work/invoice-generator.png',
      project_url: 'https://proinvoice-generator.vercel.app',
      source_url: null,
      technologies: [
        { name: 'JavaScript' },
        { name: 'Tailwind CSS' },
        { name: 'localStorage' },
        { name: 'serverless' },
      ],
    },
    {
      title: 'Fitness Scribe',
      slug: 'fitness-scribe',
      excerpt: 'Personal Fitness & Habit OS',
      description:
        'Result: This app bridges the gap with short fitness sessions, habit-based sugar reduction, and analytics insights – driving sustainable lifestyle change, not just motivation',
      cover_image_url: '/assets/images/work/fitness-scribe-portrait.png',
      project_url: 'https://fitness-scribe.vercel.app/',
      source_url: 'https://github.com/deBugger360/fitness-app',
      technologies: [
        { name: 'Next.js' },
        { name: 'Tailwind CSS' },
        { name: 'PWA' },
        { name: 'SQLite' },
      ],
    },
    {
      title: 'hoa.ek.gov.ng',
      slug: 'hoa-ek-gov-ng',
      excerpt: 'Ekiti State House of Assembly Offfcial Website',
      description:
        'Result: Modern interface with addon features, better user experience and accessibility',
      cover_image_url: '/assets/images/work/ekha-homepage.jpg',
      project_url: 'https://hoa.ek.gov.ng',
      source_url: null,
      technologies: [
        { name: 'PHP' },
        { name: 'Bootstrap 5' },
        { name: 'JavaScript' },
      ],
    },
    {
      title: 'temishive.com',
      slug: 'temishive-com',
      excerpt: 'A Modern Blog for Creative Writing and Lifestyle',
      description:
        'Result: A modern, responsive blog with improved user experience and accessibility',
      cover_image_url: '/assets/images/work/temisblog.jpg',
      project_url: 'https://temishive.com',
      source_url: null,
      technologies: [
        { name: 'PHP' },
        { name: 'Bootstrap 5' },
        { name: 'AJAX' },
        { name: 'JavaScript' },
        { name: 'custom CMS' },
      ],
    },
  ],
  technologies: [
    { name: 'Laravel', category: 'Backend Engineering' },
    { name: 'PHP 8+', category: 'Backend Engineering' },
    { name: 'MySQL / PostgreSQL', category: 'Backend Engineering' },
    { name: 'NoSQL', category: 'Backend Engineering' },
    { name: 'SQLite', category: 'Backend Engineering' },
    { name: 'Node.js', category: 'Backend Engineering' },
    { name: 'Redis', category: 'Backend Engineering' },
    { name: 'REST & GraphQL APIs', category: 'Backend Engineering' },
    { name: 'Next.js', category: 'Frontend Engineering' },
    { name: 'React.js', category: 'Frontend Engineering' },
    { name: 'Modern JavaScript (ES6+)', category: 'Frontend Engineering' },
    { name: 'Tailwind CSS', category: 'Frontend Engineering' },
    { name: 'Semantic HTML5', category: 'Frontend Engineering' },
    { name: 'Accessibility (WCAG)', category: 'Frontend Engineering' },
    { name: 'PWA', category: 'Frontend Engineering' },
    { name: 'CI/CD Pipelines', category: 'Infrastructure & Tools' },
    { name: 'Git & GitHub Actions', category: 'Infrastructure & Tools' },
    { name: 'Linux / Shell Scripting', category: 'Infrastructure & Tools' },
    { name: 'Docker', category: 'Infrastructure & Tools' },
    { name: 'Nginx', category: 'Infrastructure & Tools' },
  ],
  articles: [
    {
      title: 'Two Weeks Stuck on Authentication: My Headless API Journey',
      slug: 'two-weeks-stuck-on-authentication',
      excerpt:
        'Turning my Laravel blog into a Headless CMS API sounded like a simple plan. Until authentication humbled me. I’ve been debugging this for over two weeks now, and each day feels like I’m peeling another layer of confusion off the code...',
      external_url:
        'https://dev.to/debugger360/two-weeks-stuck-on-authentication-my-headless-api-journey-1m65',
      cover_image_url: '/assets/images/work/coding.svg',
      is_featured: true,
      reaction_count: 1,
    },
    {
      title: 'When Cloudflare sneezes, the internet catches a cold.',
      slug: 'when-cloudflare-sneezes',
      excerpt:
        'A breakdown of today’s outage, what it exposed, and why infrastructure still runs the world Cloudflare went down today and the internet panicked. Apps froze. Websites refused to load...',
      external_url:
        'https://dev.to/debugger360/when-cloudflare-sneezes-the-internet-catches-a-cold-5d73',
      is_featured: false,
      reaction_count: 1,
    },
    {
      title: 'The Art of Debugging',
      slug: 'the-art-of-debugging',
      excerpt:
        'Debugging is a skill that requires patience, persistence, and a deep understanding of the codebase. It can be a frustrating process, but it is also a rewarding one...',
      external_url: 'https://dev.to/debugger360/the-art-of-debugging-5bdl',
      is_featured: false,
      reaction_count: 1,
    },
    {
      title: 'What Keeps Me Coding When It Gets Tough',
      slug: 'what-keeps-me-coding-when-it-gets-tough',
      excerpt:
        'Coding isn’t always glamorous. In fact, some days, it feels like wrestling with invisible enemies. The bugs multiply, the deadlines breathe down your neck, and your confidence takes a hit with every error message on the screen...',
      external_url:
        'https://dev.to/debugger360/what-keeps-me-coding-when-it-gets-tough-11ma',
      is_featured: false,
      reaction_count: 1,
    },
  ],
  testimonials: [],
};

async function fetchEndpoint(path) {
  try {
    const response = await fetch(`${API_BASE_URL}${path}`, {
      headers: { Accept: 'application/json' },
    });

    if (!response.ok) {
      return null;
    }

    const payload = await response.json();
    return payload?.data ?? null;
  } catch {
    return null;
  }
}

function mergeSiteSettings(live, fallback) {
  if (!live) return fallback;

  return {
    identity: {
      site_title: live.identity?.site_title || fallback.identity.site_title,
      owner_name: live.identity?.owner_name || fallback.identity.owner_name,
      designation: live.identity?.designation || fallback.identity.designation,
      short_bio: live.identity?.short_bio || fallback.identity.short_bio,
      contact_email: live.identity?.contact_email || fallback.identity.contact_email,
    },
    hero: {
      eyebrow: live.hero?.eyebrow || fallback.hero.eyebrow,
      headline: live.hero?.headline || fallback.hero.headline,
      intro: live.hero?.intro || fallback.hero.intro,
      primary_cta: {
        label: live.hero?.primary_cta?.label || fallback.hero.primary_cta.label,
        url: live.hero?.primary_cta?.url || fallback.hero.primary_cta.url,
      },
      secondary_cta: {
        label: live.hero?.secondary_cta?.label || fallback.hero.secondary_cta.label,
        url: live.hero?.secondary_cta?.url || fallback.hero.secondary_cta.url,
      },
      micro_line: live.hero?.micro_line || fallback.hero.micro_line,
    },
    cta: {
      heading: live.cta?.heading || fallback.cta.heading,
      subtitle: live.cta?.subtitle || fallback.cta.subtitle,
      button_label: live.cta?.button_label || fallback.cta.button_label,
      button_url: live.cta?.button_url || fallback.cta.button_url,
    },
    availability: {
      is_available: live.availability?.is_available ?? fallback.availability.is_available,
      text: live.availability?.text || fallback.availability.text,
    },
    social_links:
      Array.isArray(live.social_links) && live.social_links.length > 0
        ? live.social_links
        : fallback.social_links,
    footer: {
      text: live.footer?.text || fallback.footer.text,
      copyright_year: live.footer?.copyright_year || fallback.footer.copyright_year,
    },
    seo: {
      title: live.seo?.title || fallback.seo.title,
      description: live.seo?.description || fallback.seo.description,
    },
  };
}

export async function fetchPortfolioData() {
  const [
    siteSettings,
    organizations,
    services,
    projects,
    technologies,
    articles,
    testimonials,
  ] = await Promise.all([
    fetchEndpoint('/site-settings'),
    fetchEndpoint('/organizations'),
    fetchEndpoint('/services'),
    fetchEndpoint('/projects'),
    fetchEndpoint('/technologies'),
    fetchEndpoint('/articles'),
    fetchEndpoint('/testimonials'),
  ]);

  const apiConnected = [
    siteSettings,
    organizations,
    services,
    projects,
    technologies,
    articles,
    testimonials,
  ].some((res) => res !== null);

  return {
    apiConnected,
    siteSettings: mergeSiteSettings(siteSettings, fallbackData.siteSettings),
    organizations:
      Array.isArray(organizations) && organizations.length > 0
        ? organizations
        : fallbackData.organizations,
    services:
      Array.isArray(services) && services.length > 0
        ? services
        : fallbackData.services,
    projects:
      Array.isArray(projects) && projects.length > 0
        ? projects
        : fallbackData.projects,
    technologies:
      Array.isArray(technologies) && technologies.length > 0
        ? technologies
        : fallbackData.technologies,
    articles:
      Array.isArray(articles) && articles.length > 0
        ? articles
        : fallbackData.articles,
    testimonials: Array.isArray(testimonials) ? testimonials : fallbackData.testimonials,
  };
}

