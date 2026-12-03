/** Copies translations and seed data from the Next.js app into the WordPress plugin, so both stay in step. */
import { writeFileSync, copyFileSync, readdirSync } from "node:fs";
import { LOCALES } from "../src/i18n/config";
import { COMPETITIONS } from "./competitions-seed";

const out = new URL("../wordpress/eea-core/data/", import.meta.url).pathname;
for (const l of LOCALES) {
  const mod = await import(`../src/i18n/dictionaries/${l.code}.ts`);
  const d = mod.default ?? Object.values(mod)[0];
  writeFileSync(`${out}i18n/public.${l.code}.json`, JSON.stringify(d));
}
writeFileSync(`${out}i18n/locales.json`, JSON.stringify(LOCALES));
const app = new URL("../src/i18n/app/", import.meta.url).pathname;
for (const f of readdirSync(app)) if (/^(portal|admin)\.\w+\.json$/.test(f)) copyFileSync(app + f, `${out}i18n/${f}`);
writeFileSync(`${out}competitions-seed.json`, JSON.stringify(COMPETITIONS, null, 1));
console.log("exported", LOCALES.map((l) => l.code).join(","));
