// Progressive enhancement only: every page works without JS.

// Only the Bootstrap components we use.
import 'bootstrap/js/src/collapse.js';
import 'bootstrap/js/src/dropdown.js';

import { initToasts } from './ui/toasts';
import { initSearchShortcut } from './ui/search-shortcut';
import { initAutoSubmit } from './ui/auto-submit';
import { initRatingInputs } from './ui/rating-input';
import { initCoverPreview } from './ui/cover-preview';
import { initClamps } from './ui/clamp';

initToasts();
initSearchShortcut();
initAutoSubmit();
initRatingInputs();
initCoverPreview();
initClamps();
