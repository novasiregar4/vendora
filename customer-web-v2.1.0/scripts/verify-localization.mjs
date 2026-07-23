import { readFileSync } from "node:fs";
import { join } from "node:path";

const root = process.cwd();
const read = (path) => readFileSync(join(root, path), "utf8");
const failures = [];

const localizationSource = read("src/config/localization.ts");
const expectedDefaults = [
  ['country: "Indonesia"', "country"],
  ['language: "id"', "language"],
  ['locale: "id-ID"', "locale"],
  ['timezone: "Asia/Jakarta"', "timezone"],
  ['currency: "IDR"', "currency"],
  ['currencySymbol: "Rp"', "currency symbol"],
  ['prefix: "+62"', "phone prefix"],
];

for (const [value, label] of expectedDefaults) {
  if (!localizationSource.includes(value)) {
    failures.push(`Missing Indonesia ${label} default: ${value}`);
  }
}

const forbiddenDefaults = [
  ["src/components/Modals/AddressModal.tsx", /country:\s*"India"|country_code:\s*"IN"/],
  ["src/components/Location/LocationSelector.tsx", /Bhuj\s*,?\s*Gujrat\s*,?\s*India/i],
  ["src/pages/my-account/notifications/index.tsx", /RelativeTimeFormat\(["']en["']/],
  ["src/pages/my-account/refer-and-earn/index.tsx", /currencySymbol\s*=\s*["']\$["']/],
];

for (const [path, pattern] of forbiddenDefaults) {
  if (pattern.test(read(path))) {
    failures.push(`Legacy localization default remains in ${path}`);
  }
}

const english = JSON.parse(read("public/locales/en.json"));
const indonesian = JSON.parse(read("public/locales/id.json"));
const missingIndonesianKeys = Object.keys(english).filter(
  (key) => !(key in indonesian),
);

if (missingIndonesianKeys.length > 0) {
  console.warn(
    `Indonesian catalogue uses English fallback for ${missingIndonesianKeys.length} keys.`,
  );
}

const numberExample = new Intl.NumberFormat("id-ID", {
  minimumFractionDigits: 0,
  maximumFractionDigits: 2,
}).format(1234.56);
const dateExample = new Intl.DateTimeFormat("id-ID", {
  timeZone: "Asia/Jakarta",
  day: "2-digit",
  month: "2-digit",
  year: "numeric",
}).format(new Date("2026-07-20T00:00:00Z"));

if (numberExample !== "1.234,56") {
  failures.push(`Unexpected Indonesian number format: ${numberExample}`);
}
if (dateExample !== "20/07/2026") {
  failures.push(`Unexpected Indonesian date format: ${dateExample}`);
}

if (failures.length > 0) {
  console.error(failures.join("\n"));
  process.exit(1);
}

console.log("Indonesia localization defaults and formatting verified.");
