import Alpine from "alpinejs";

import websiteBuilder from "./builder/editor.js";
import projectShowcase from "./showcase.js";
import { publishedWebsite } from './builder/publishing.js';
import klikwebHelp from './support.js';

Alpine.data("websiteBuilder", websiteBuilder);
Alpine.data("projectShowcase", projectShowcase);
Alpine.data('publishedWebsite', publishedWebsite);
Alpine.data('klikwebHelp', klikwebHelp);
window.Alpine = Alpine;

Alpine.start();
