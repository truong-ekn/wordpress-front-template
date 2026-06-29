import { defineConfig } from "vite";
import { resolve } from "path";

export default ({ mode }: { mode: string }) => {
  const isProduction = mode === "production";

  return defineConfig({
    plugins: [
      {
        name: "twig-reload",
        hotUpdate({ file, server }) {
          if (file.endsWith(".twig")) {
            server.ws.send({ type: "full-reload", path: "*" });
          }
        },
      },
    ],
    base: isProduction ? "/app/themes/THEME_NAME/dist/" : "/",
    build: {
      sourcemap: !isProduction,
      outDir: "dist",
      rollupOptions: {
        input: {
          main: resolve(import.meta.dirname, "assets/ts/main.ts"),
          style: resolve(import.meta.dirname, "assets/styles/main.css"),
        },
      },
      manifest: true,
    },
  });
};
