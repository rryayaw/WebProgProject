// Site-wide behaviour. Everything here is progressive enhancement: every
// page works without JavaScript, this only makes it nicer.

// Only the Bootstrap components we use (collapse for the mobile menu and
// review editor, dropdown for the user menu), straight from the ES sources
// so the rest of Bootstrap's JS isn't bundled.
import 'bootstrap/js/src/collapse.js';
import 'bootstrap/js/src/dropdown.js';

import { initToasts } from './ui/toasts';
import { initSearchShortcut } from './ui/search-shortcut';
import { initAutoSubmit } from './ui/auto-submit';
import { initRatingInputs } from './ui/rating-input';
import { initCoverPreview } from './ui/cover-preview';
import { initClamps } from './ui/clamp';
import { initCarousels } from './ui/carousel';

initToasts();
initSearchShortcut();
initAutoSubmit();
initRatingInputs();
initCoverPreview();
initClamps();
initCarousels();
