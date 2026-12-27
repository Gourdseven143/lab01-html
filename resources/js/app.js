import './bootstrap';

import './modules/event-filter.js';
import './modules/registration-form.js';
import './modules/event-availability.js';

import { createApp } from 'vue';
import EventExplorer from './vue/EventExplorer.vue';

// Mount Vue only when the explorer element exists.
const explorerElement = document.getElementById('event-explorer');

if (explorerElement) {
    createApp(EventExplorer).mount(explorerElement);
}