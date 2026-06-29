import { defineConfig } from "vite";
import { resolve } from "path";
import dotenv from "dotenv";

dotenv.config();

export default ({ mode }: { mode: string }) => {
  const isProduction = mode === "production";
  const originPath = process.env.VITE_ORIGIN_PATH || "http://localhost:3000";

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
    base: isProduction ? "/app/themes/%THEME_URI_DASH%/dist/" : "/",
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
    server: {
      port: 3000,
      host: "0.0.0.0",
      strictPort: true,
      cors: {
        origin: originPath,
      },
    },
  });
};
