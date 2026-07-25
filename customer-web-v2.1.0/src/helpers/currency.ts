/**
 * Helper utility to format numerical amounts into Indonesian Rupiah (IDR) currency string.
 *
 * @param amount - Numerical monetary value
 * @returns Formatted currency string (e.g. "Rp 150.000")
 */
export const formatIDR = (amount: number): string => {
  if (amount === null || amount === undefined || isNaN(amount)) {
    return "Rp 0";
  }

  const formatted = new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(amount);

  return formatted.replace(/\s+/g, " ");
};

/**
 * Compact Indonesian Rupiah formatter (e.g., 1.5JT, 500RB)
 *
 * @param amount - Numerical monetary value
 * @returns Compact formatted string
 */
export const formatIDRCompact = (amount: number | string | null | undefined): string => {
  const numericAmount = typeof amount === "string" ? parseFloat(amount) : amount;

  if (numericAmount === null || numericAmount === undefined || isNaN(numericAmount)) {
    return "Rp 0";
  }

  if (numericAmount >= 1_000_000_000) {
    return `Rp ${(numericAmount / 1_000_000_000).toFixed(1).replace(/\.0$/, "")} M`;
  }
  if (numericAmount >= 1_000_000) {
    return `Rp ${(numericAmount / 1_000_000).toFixed(1).replace(/\.0$/, "")} Jt`;
  }
  if (numericAmount >= 1_000) {
    return `Rp ${(numericAmount / 1_000).toFixed(0)} rb`;
  }

  return formatIDR(numericAmount);
};

/**
 * Parses formatted IDR string back into raw numerical value
 *
 * @param formattedString - Currency string (e.g. "Rp 150.000")
 * @returns Number value
 */
export const parseIDR = (formattedString: string): number => {
  if (!formattedString) return 0;
  const cleanStr = formattedString.replace(/[^0-9,-]/g, "").replace(",", ".");
  const val = parseFloat(cleanStr);
  return isNaN(val) ? 0 : val;
};
