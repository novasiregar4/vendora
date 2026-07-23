export const INDONESIA_LOCALIZATION = {
  country: "Indonesia",
  countryCode: "ID",
  language: "id",
  locale: "id-ID",
  openGraphLocale: "id_ID",
  timezone: "Asia/Jakarta",
  currency: "IDR",
  currencySymbol: "Rp",
  phone: {
    countryCode: "ID",
    prefix: "+62",
  },
  dateFormat: "DD/MM/YYYY",
  timeFormat: "24-hour",
  decimalSeparator: ",",
  thousandsSeparator: ".",
} as const;

export const DEFAULT_LOCALE = INDONESIA_LOCALIZATION.locale;
export const DEFAULT_LANGUAGE = INDONESIA_LOCALIZATION.language;

export const LANGUAGE_OPTIONS = [
  { code: "id", countryCode: "id", name: "Bahasa Indonesia" },
  { code: "en", countryCode: "us", name: "English" },
  { code: "hi", countryCode: "in", name: "हिन्दी" },
  { code: "ar", countryCode: "sa", name: "العربية" },
] as const;

export const SUPPORTED_LANGUAGE_CODES: readonly string[] = LANGUAGE_OPTIONS.map(
  ({ code }) => code,
);

export const formatLocalizedNumber = (
  value: number | string,
  options: Intl.NumberFormatOptions = {},
): string => {
  const number = Number(value);
  const normalizedValue = Number.isFinite(number) ? number : 0;

  return new Intl.NumberFormat(DEFAULT_LOCALE, options).format(normalizedValue);
};

export const formatLocalizedAmount = (value: number | string): string =>
  formatLocalizedNumber(value, {
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
  });

export const formatLocalizedCurrency = (
  value: number | string,
  currencySymbol: string = INDONESIA_LOCALIZATION.currencySymbol,
): string => `${currencySymbol} ${formatLocalizedAmount(value)}`;

export const formatLocalizedDate = (
  value: Date | string | number,
  options: Intl.DateTimeFormatOptions = {},
): string =>
  new Intl.DateTimeFormat(DEFAULT_LOCALE, {
    timeZone: INDONESIA_LOCALIZATION.timezone,
    day: "2-digit",
    month: "2-digit",
    year: "numeric",
    ...options,
  }).format(new Date(value));

export const formatLocalizedDateTime = (
  value: Date | string | number,
  options: Intl.DateTimeFormatOptions = {},
): string =>
  new Intl.DateTimeFormat(DEFAULT_LOCALE, {
    timeZone: INDONESIA_LOCALIZATION.timezone,
    day: "2-digit",
    month: "2-digit",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit",
    hour12: false,
    ...options,
  }).format(new Date(value));
