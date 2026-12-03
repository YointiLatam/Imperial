import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import { bunny } from "laravel-vite-plugin/fonts";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js", "resources/js/login.js", "resources/js/users.js", "resources/js/products.js", "resources/js/product-detail.js"],
            refresh: true,
            fonts: [bunny("Ruda", { weights: [400, 500, 600, 700, 800] })],
        }),
        tailwindcss(),
    ],
    server: {
        watch: { ignored: ["**/storage/framework/views/**"] },
    },
});
