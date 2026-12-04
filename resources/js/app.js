import Alpine from "alpinejs";

import websiteBuilder from "./builder/editor.js";

Alpine.data("websiteBuilder", websiteBuilder);
window.Alpine = Alpine;

Alpine.start();
