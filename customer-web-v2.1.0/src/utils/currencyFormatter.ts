/**
 * Formatter Mata Uang IDR yang Aman & Ter-sanitasi
 */
export const formatIDRCurrency = (amount: number | string | null | undefined): string => {
  if (amount === null || amount === undefined || isNaN(Number(amount))) {
    return "Rp 0";
  }

  const numericValue = typeof amount === "string" ? parseFloat(amount) : amount;

  try {
    return new Intl.NumberFormat("id-ID", {
      style: "currency",
      currency: "IDR",
      minimumFractionDigits: 0,
      maximumFractionDigits: 0,
    }).format(numericValue);
  } catch (e) {
    console.error("Format IDR Currency error:", e);
    return `Rp ${Math.floor(numericValue).toLocaleString("id-ID")}`;
  }
};
