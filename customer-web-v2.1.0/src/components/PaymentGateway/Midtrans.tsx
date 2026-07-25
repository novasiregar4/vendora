import { handleCheckout } from "@/helpers/functionalHelpers";
import { getCartDataFromRedux } from "@/helpers/getters";
import { addToast, Button } from "@heroui/react";
import React, { FC, useEffect, useState } from "react";
import { useDispatch } from "react-redux";

export interface MidtransSnapResult {
  status_code: string;
  status_message: string;
  transaction_id: string;
  order_id: string;
  gross_amount: string;
  payment_type: string;
  transaction_time: string;
  transaction_status: string;
  pdf_url?: string;
  finish_redirect_url?: string;
}

declare global {
  interface Window {
    snap?: {
      pay: (
        token: string,
        options?: {
          onSuccess?: (result: MidtransSnapResult) => void;
          onPending?: (result: MidtransSnapResult) => void;
          onError?: (result: MidtransSnapResult) => void;
          onClose?: () => void;
        }
      ) => void;
    };
  }
}

export interface MidtransProps {
  onSuccess: () => void;
  onError: () => void;
  setIsLoading: (value: boolean) => void;
  isLoading: boolean;
  usageType?: "order" | "wallet";
  walletOrderData?: any;
  triggerRef?: React.MutableRefObject<(() => void) | null>;
  clientKey?: string;
  isProduction?: boolean;
}

const Midtrans: FC<MidtransProps> = ({
  onSuccess,
  onError,
  isLoading,
  setIsLoading,
  usageType = "order",
  walletOrderData,
  triggerRef,
  clientKey = (globalThis as any).process?.env?.NEXT_PUBLIC_MIDTRANS_CLIENT_KEY || "",
  isProduction = false,
}: MidtransProps) => {
  const [sdkReady, setSdkReady] = useState(false);
  const [isProcessing, setIsProcessing] = useState(false);
  const dispatch = useDispatch();

  useEffect(() => {
    const snapScriptId = "midtrans-snap-sdk";

    if (document.getElementById(snapScriptId)) {
      setSdkReady(true);
      return;
    }

    const scriptUrl = isProduction
      ? "https://app.midtrans.com/snap/snap.js"
      : "https://app.sandbox.midtrans.com/snap/snap.js";

    const script = document.createElement("script");
    script.id = snapScriptId;
    script.src = scriptUrl;
    if (clientKey) {
      script.setAttribute("data-client-key", clientKey);
    }
    script.async = true;
    script.onload = () => setSdkReady(true);
    script.onerror = () => {
      console.error("Midtrans Snap SDK failed to load.");
      addToast({ title: "Midtrans SDK Error", color: "danger" });
    };
    document.body.appendChild(script);

    return () => {
      const existing = document.getElementById(snapScriptId);
      if (existing) existing.remove();
    };
  }, [clientKey, isProduction]);

  const handlePayment = React.useCallback(async () => {
    if (!sdkReady || !window.snap) {
      addToast({
        title: "Midtrans payment system is initializing. Please try again.",
        color: "warning",
      });
      return;
    }

    setIsLoading(true);
    setIsProcessing(true);

    try {
      const cartData = getCartDataFromRedux();
      const payload = usageType === "wallet" ? walletOrderData : cartData;

      const response = await fetch("/api/payment/midtrans/token", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          usage_type: usageType,
          order_data: payload,
        }),
      });

      const data = await response.json();

      if (!data?.snap_token) {
        throw new Error(data?.message || "Failed to retrieve Midtrans Snap token");
      }

      window.snap.pay(data.snap_token, {
        onSuccess: (result: MidtransSnapResult) => {
          setIsLoading(false);
          setIsProcessing(false);
          addToast({ title: "Pembayaran Berhasil!", color: "success" });
          onSuccess();
        },
        onPending: (result: MidtransSnapResult) => {
          setIsLoading(false);
          setIsProcessing(false);
          addToast({
            title: "Menunggu Pembayaran",
            description: "Silakan selesaikan instruksi pembayaran Anda.",
            color: "warning",
          });
        },
        onError: (result: MidtransSnapResult) => {
          setIsLoading(false);
          setIsProcessing(false);
          addToast({ title: "Pembayaran Gagal!", color: "danger" });
          onError();
        },
        onClose: () => {
          setIsLoading(false);
          setIsProcessing(false);
          addToast({ title: "Pembayaran Dibatalkan", color: "default" });
        },
      });
    } catch (err: any) {
      console.error("Midtrans Payment Error:", err);
      setIsLoading(false);
      setIsProcessing(false);
      addToast({
        title: "Midtrans Payment Failed",
        description: err?.message || "Internal payment error",
        color: "danger",
      });
      onError();
    }
  }, [sdkReady, usageType, walletOrderData, setIsLoading, onSuccess, onError]);

  useEffect(() => {
    if (triggerRef) {
      triggerRef.current = handlePayment;
    }
  }, [triggerRef, handlePayment]);

  return (
    <div className="w-full space-y-4">
      <div className="p-4 rounded-xl border border-gray-200 dark:border-gray-800 bg-gradient-to-r from-blue-50/50 to-indigo-50/50 dark:from-blue-950/20 dark:to-indigo-950/20 flex flex-col items-center text-center">
        <div className="mb-2 font-semibold text-gray-800 dark:text-gray-200">
          Midtrans Payment (GoPay, QRIS, Virtual Account, Credit Card)
        </div>
        <p className="text-xs text-gray-500 dark:text-gray-400 max-w-sm mb-4">
          Bayar dengan cepat dan aman menggunakan metode pembayaran lokal Indonesia via Midtrans.
        </p>

        <Button
          color="primary"
          className="w-full max-w-md font-medium"
          isLoading={isLoading || isProcessing || !sdkReady}
          isDisabled={!sdkReady}
          onPress={handlePayment}
        >
          {!sdkReady
            ? "Memuat Midtrans SDK..."
            : isProcessing
            ? "Memproses Pembayaran..."
            : "Bayar via Midtrans"}
        </Button>
      </div>
    </div>
  );
};

export default Midtrans;
