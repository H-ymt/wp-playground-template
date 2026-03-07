import { defineConfig } from "vite";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
  plugins: [tailwindcss()],
  build: {
    outDir: "dist",
    rollupOptions: {
      input: {
        main: "src/main.css",
      },
      output: {
        assetFileNames: "[name].[ext]",
      },
    },
    manifest: true,
  },
});
