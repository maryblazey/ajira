# Development Prompt: Ajira Digital Kenya Landing Page

Copy everything below the line into your AI coding tool (or hand it to a developer) as the build brief.

---

## Build me a single-page marketing website for "Ajira Digital," Kenya's government digital-jobs program, using **plain HTML + Tailwind CSS only** (no React, no build step — Tailwind via the CDN `<script src="https://cdn.tailwindcss.com"></script>` is fine). One `index.html` file, mobile-first, fully responsive.

### 1. Context the design should reflect
Ajira Digital is a Ministry of ICT initiative that trains young Kenyans for digital and gig-economy work (virtual assistance, data entry, content writing, transcription, software development, etc.) and connects them to paid online jobs. The tone of the TVC/ad campaign this site should echo is: hopeful, energetic, "ordinary young Kenyan turns a smartphone/laptop into a livelihood." Recurring themes to channel into copy and imagery: dignified work, opportunity for youth (including women and persons with disabilities), free training and mentorship at walk-in centres, and the line "the future works online." Keep copy short, punchy, and aspirational — written like a TV spot's voiceover, not a government memo.

> If you have the actual TVC script, storyboard, or video link, swap it in here so the hero headline and section order can mirror it beat-for-beat.

### 2. Brand colors — Kenyan flag palette
Use these as Tailwind custom colors (add via `tailwind.config` inline script):

| Name | Hex | Usage |
|---|---|---|
| `kenya-black` | `#000000` | Header/footer background, primary text |
| `kenya-red` | `#BB0000` | Primary CTA buttons, accents, highlights |
| `kenya-green` | `#006600` | Secondary accents, icons, success states |
| `kenya-white` | `#FFFFFF` | Page background, text on dark sections |

Guidance: don't just stripe black/red/green literally (avoid looking like a flag graphic) — use white as the dominant background for readability, black for strong headers/footer, red as the "action" color (buttons, links, badges), and green as a secondary accent (icons, underlines, success/stat highlights). Maintain WCAG AA contrast (red/green text needs a light or dark backing, never red-on-green or green-on-red).

### 3. Tech requirements
- Single `index.html`, Tailwind CDN, no frameworks, no npm.
- Vanilla JS only for interactivity (mobile nav toggle, FAQ accordion, smooth scroll).
- Google Fonts: a bold display font for headlines (e.g. Poppins or Montserrat) + a clean body font (e.g. Inter).
- Use `lucide` icons via CDN script, or simple inline SVGs — no broken icon-font dependencies.
- Images: use descriptive placeholder `<img>` tags pointing to `https://placehold.co/` with realistic dimensions/alt text, so they're easy to swap for real photography later. Alt text should describe young Kenyans working on laptops/phones, training sessions, celebrating milestones, etc.
- Fully responsive: mobile nav collapses into a hamburger menu; sections stack cleanly under `md:` breakpoints.
- Semantic HTML5 (`header`, `nav`, `main`, `section`, `footer`), accessible labels, alt text on every image, visible focus states.

### 4. Page sections (in order)

1. **Sticky header** — logo/wordmark "Ajira Digital", nav links (About, Programs, How It Works, Success Stories, FAQ), a red "Register Now" button, hamburger menu on mobile.
2. **Hero** — big bold headline built around the TVC's hook (e.g. "Your Next Job Is Online"), one-line subhead about free training + real income, two CTAs ("Register for Free Training" in red, "Watch the Story" outlined), hero image/illustration of a young Kenyan working on a laptop, subtle Kenyan-flag-colored accent shape in the background.
3. **Stats bar** — 3–4 quick numbers in a dark (black) strip with white text and red/green accents (e.g. youth trained, counties reached, training centres, average monthly earnings) — clearly marked as illustrative placeholder figures for the developer to replace with verified data.
4. **About / Why Ajira** — 2–3 short paragraphs + a 3-column feature grid (Free Training, Mentorship, Access to Real Gigs), each with an icon in green or red.
5. **How It Works** — a 4-step horizontal/vertical timeline (Register → Train → Get Certified → Start Earning), numbered circles in red/green/black alternating, connecting line.
6. **Programs / Skills tracks** — card grid (Virtual Assistance, Data Entry & Transcription, Content Writing & Translation, Web & Software Development, Digital Marketing) — each card: icon, title, one-line description, "Learn more" link.
7. **Success stories** — 3-card testimonial carousel or grid with placeholder photo, name, county, a short quote about how the program changed their life, and a small national-flag-colored quote mark accent.
8. **Partners strip** — logo row placeholder for Ministry of ICT, KEPSA, Mastercard Foundation, etc. (grayscale placeholder logos, label "Powered by").
9. **FAQ** — accordion (vanilla JS toggle) with 5–6 common questions (Is it free? Do I need a degree? What equipment do I need? How do I get paid? Is there a centre near me?).
10. **Final CTA banner** — full-width red or black band, bold headline ("Ready to start earning online?"), email/phone capture form (front-end only, no backend) + register button.
11. **Footer** — black background, white text, columns for Quick Links, Programs, Contact, social icons (use simple inline SVGs), bottom bar with Kenyan-flag-colored thin border and copyright line.

### 5. Interaction & polish
- Smooth-scroll anchor nav.
- Mobile menu slide-down/toggle via vanilla JS.
- FAQ accordion expand/collapse via vanilla JS.
- Hover/focus states on all buttons and cards (subtle scale or shadow lift).
- Section reveal-on-scroll is a nice-to-have (IntersectionObserver), not required.
- Keep total page performant and lightweight — no unused libraries.

### 6. Deliverable
One self-contained `index.html` file with inline `<script>` for the Tailwind config + interactivity, ready to open directly in a browser with no build step.
