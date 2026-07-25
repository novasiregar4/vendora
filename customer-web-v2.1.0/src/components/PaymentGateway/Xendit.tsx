import { handleCheckout } from "@/helpers/functionalHelpers";
import { getCartDataFromRedux } from "@/helpers/getters";
import { addToast, Button } from "@heroui/react";
import React, { FC, useEffect, useState } from "react";
import { useDispatch } from "react-redux";

export interface XenditProps {
  onSuccess: () => void;
  onError: () => void;
  setIsLoading: (value: boolean) => void;
  isLoading: boolean;
  usageType?: "order" | "wallet";
  walletOrderData?: any;
  triggerRef?: React.MutableRefObject<(() => void) | null>;
}

const Xendit: FC<XenditProps> = ({
  onSuccess,
  onError,
  isLoading,
  setIsLoading,
  usageType = "order",
  walletOrderData,
  triggerRef,
}: XenditProps) => {
  const [isProcessing, setIsProcessing] = useState(false);
  const dispatch = useDispatch();

  const handlePayment = React.useCallback(async () => {
    setIsLoading(true);
    setIsProcessing(true);

    try {
      const cartData = getCartDataFromRedux();
      const payload = usageType === "wallet" ? walletOrderData : cartData;

      const response = await fetch("/api/payment/xendit/invoice", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          usage_type: usageType,
          order_data: payload,
        }),
      });

      const data = await response.json();

      if (!data?.invoice_url) {
        throw new Error(data?.message || "Failed to generate Xendit Invoice URL");
      }

      addToast({
        title: "Mengarahkan ke Xendit...",
        description: "Anda akan diarahkan ke halaman pembayaran Xendit Invoice.",
        color: "info",
      });

      window.location.href = data.invoice_url;
    } catch (err: any) {
      console.error("Xendit Payment Error:", err);
      setIsLoading(false);
      setIsProcessing(false);
      addToast({
        title: "Xendit Payment Failed",
        description: err?.message || "Internal server error creating Xendit invoice",
        color: "danger",
      });
      onError();
    }
  }, [usageType, walletOrderData, setIsLoading, onError]);

  useEffect(() => {
    if (triggerRef) {
      triggerRef.current = handlePayment;
    }
  }, [triggerRef, handlePayment]);

  return (
    <div className="w-full space-y-4">
      <div className="p-4 rounded-xl border border-gray-200 dark:border-gray-800 bg-gradient-to-r from-purple-50/50 to-pink-50/50 dark:from-purple-950/20 dark:to-pink-950/20 flex flex-col items-center text-center">
        <div className="mb-2 font-semibold text-gray-800 dark:text-gray-200">
          Xendit Payment (E-Wallet, QRIS, Virtual Account, Retail Outlet)
        </div>
        <p className="text-xs text-gray-500 dark:text-gray-400 max-w-sm mb-4">
          Bayar melalui platform Xendit yang mendukung OVO, DANA, ShopeePay, LinkAja, dan VA Bank Utama.
        </p>

        <Button
          color="secondary"
          className="w-full max-w-md font-medium"
          isLoading={isLoading || isProcessing}
          onPress={handlePayment}
        >
          {isProcessing ? "Menyiapkan Tagihan Xendit..." : "Bayar via Xendit"}
        </Button>
      </div>
    </div>
  );
};

export default Xendit;
