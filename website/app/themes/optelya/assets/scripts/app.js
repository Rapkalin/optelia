// Self-hosted typefaces: the CSP allows `font-src 'self'` only, and no visitor
// IP reaches a font CDN. Variable files as Google Fonts serves them to the
// mockup (the mono: one fixed weight), latin subsets only (fonts.css).
import '../styles/fonts.css';

import '../styles/app.scss';

import { initComingSoon } from './coming-soon';
import { initFilterBar } from './filter-bar';
import { initHeroVideo } from './hero-video';
import { initIssueFilter } from './issue-filter';
import { initNavToggle } from './nav-toggle';
import { initScrollers } from './scroller';
import { initSubmenus } from './submenu';
import { initVideoCards } from './video-card';

initNavToggle();
initSubmenus();
initComingSoon();
initVideoCards();
initHeroVideo();
initIssueFilter();
initFilterBar();
initScrollers();
