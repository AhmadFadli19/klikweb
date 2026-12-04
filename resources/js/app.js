import Alpine from "alpinejs";

import websiteBuilder from "./builder/editor.js";
import projectShowcase from "./showcase.js";

Alpine.data("websiteBuilder", websiteBuilder);
Alpine.data("projectShowcase", projectShowcase);
window.Alpine = Alpine;

Alpine.start();
