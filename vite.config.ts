import Symfony from "@symfony/reprise/vite";
import tailwindcss from "@tailwindcss/vite";
import { defineConfig } from "vite";

export default defineConfig({
    input: {
        app: "./assets/app.js",
    },
    plugins: [
        tailwindcss(),
        Symfony({
            stimulus: {
                controllersJson: "assets/controllers.json",
                controllersDir: "assets/controllers",
            },
            copy: [{ from: "assets/img", to: "img" }],
        }),
    ],
});
