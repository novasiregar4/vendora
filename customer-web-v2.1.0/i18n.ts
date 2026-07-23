import i18n from "i18next";
import { initReactI18next } from "react-i18next";
import { getCookieFromContext } from "@/helpers/getters";
import { GetServerSidePropsContext } from "next";
import { getCookie, setCookie } from "@/lib/cookies";
import {
  DEFAULT_LANGUAGE,
  SUPPORTED_LANGUAGE_CODES,
} from "@/config/localization";

// Languages
import enTranslation from "./public/locales/en.json";
import hiTranslation from "./public/locales/hi.json";
import arTranslation from "./public/locales/ar.json";
import idTranslation from "./public/locales/id.json";

const LANGUAGE_KEY = "i18nextLng";

const DEFAULT_LANG = DEFAULT_LANGUAGE;

const languages = {
  id: {
    translation: idTranslation,
  },
  en: {
    translation: enTranslation,
  },
  hi: {
    translation: hiTranslation,
  },
  ar: {
    translation: arTranslation,
  },
};

const getSupportedLanguage = (language: unknown): string =>
  typeof language === "string" && SUPPORTED_LANGUAGE_CODES.includes(language)
    ? language
    : DEFAULT_LANG;

// Initialize i18n with static defaults. Client-specific detection will run later.
i18n.use(initReactI18next).init({
  resources: languages,
  // Default language on server - client will override if a cookie is present
  lng: getSupportedLanguage(getCookie<string>(LANGUAGE_KEY)),
  fallbackLng: "en",
  interpolation: {
    escapeValue: false,
  },
});

// Function to change language and persist in cookie
export const changeLanguage = (lng: string) => {
  const language = getSupportedLanguage(lng);

  // Persist cookie only in browser
  if (typeof window !== "undefined") {
    setCookie(LANGUAGE_KEY, language, { expires: 365 });
  }
  i18n.changeLanguage(language);

  // Ensure this code runs only in the browser
  if (typeof document !== "undefined") {
    document.documentElement.setAttribute("lang", language);
    if (language === "ar") {
      document.documentElement.setAttribute("dir", "rtl");
    } else {
      document.documentElement.setAttribute("dir", "ltr");
    }
  }
};

export const loadTranslations = async (context: GetServerSidePropsContext) => {
  const lang = getSupportedLanguage(
    getCookieFromContext(context, LANGUAGE_KEY),
  );

  // Initialize i18next with the loaded resources
  i18n.init({
    resources: languages,
    lng: lang,
    fallbackLng: "en",
    interpolation: {
      escapeValue: false,
    },
  });
};

export default i18n;
