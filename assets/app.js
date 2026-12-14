import "@hotwired/turbo";
import { startStimulusApp } from "@symfony/reprise/stimulus";
import "flyonui/flyonui.js";
import "./styles/app.css";

startStimulusApp();

document.addEventListener("turbo:load", () => {
    window.HSStaticMethods.autoInit();
});
