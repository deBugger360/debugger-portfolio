# Frontend Architecture (Astro 7)

The public portfolio in `frontend/` is an Astro 7 application that preserves the original static portfolio's HTML structure, CSS (`src/styles/portfolio.css`), JavaScript interactions (`public/scripts/portfolio.js`), and media assets (`public/assets/`).

## Data Flow

1. `src/lib/api.js` exports `fetchPortfolioData()`, which fetches all `/api/v1/*` endpoints in parallel from `PUBLIC_API_BASE_URL` (default `http://127.0.0.1:8000/api/v1`).
2. If the Laravel API is unreachable or returns empty collections (e.g. before initial seeding), `fetchPortfolioData()` falls back to `fallbackData` (the original portfolio content) so the site always renders cleanly.
3. `src/pages/index.astro` passes the fetched data as props to section components under `src/components/`:
   - `HeroHeader.astro`
   - `Organizations.astro`
   - `Capabilities.astro`
   - `SelectedWork.astro`
   - `ApproachPhilosophy.astro`
   - `SkillsStack.astro`
   - `ArticlesSection.astro`
   - `TestimonialsSection.astro` (rendered only when published testimonials exist)
   - `NowPlaying.astro`
   - `FooterSection.astro`

