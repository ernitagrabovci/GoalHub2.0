import { useEffect, useState, useRef } from "react";
import { motion, AnimatePresence } from "framer-motion";
import { Check, Sparkles, CreditCard, X, ShieldCheck } from "lucide-react";
import { useLanguage } from "@/i18n/LanguageContext";

declare global {
  interface Window {
    Paddle: any;
  }
}

interface Plan {
  id: string;
  name: string;
  price: string;
  annualPrice: string;
  period: string;
  desc: string;
  features: string[];
  popular?: boolean;
}

const plans: Plan[] = [
  {
    id: "professional",
    name: "Professional",
    price: "€49",
    annualPrice: "€39",
    period: "/month",
    desc: "Complete toolkit for active clubs and academies",
    popular: true,
    features: [
      "Unlimited players and teams",
      "Full access to all 14+ modules",
      "AI-powered tactical board",
      "Advanced reports and data exports",
      "Parent and player portal",
      "Priority 24/7 technical support",
    ],
  },
  {
    id: "enterprise",
    name: "Enterprise",
    price: "€99",
    annualPrice: "€79",
    period: "/month",
    desc: "For leagues, federations, and multi-club organizations",
    features: [
      "Everything in Professional",
      "Multi-club management",
      "Custom API and third-party integrations",
      "Dedicated onboarding and migration",
      "99.9% guaranteed SLA",
      "Personal account manager",
    ],
  },
];

const paddleClientToken = import.meta.env.VITE_PADDLE_CLIENT_TOKEN || "";
const paddleEnvironment = import.meta.env.VITE_PADDLE_ENVIRONMENT || "";
const paddlePriceIds: Record<string, string> = {
  professional: import.meta.env.VITE_PADDLE_PRICE_PRO || "",
  enterprise: import.meta.env.VITE_PADDLE_PRICE_ENTERPRISE || "",
};

const containerVariants = {
  hidden: { opacity: 0 },
  visible: { opacity: 1, transition: { staggerChildren: 0.07 } },
};

const cardVariants = {
  hidden: { opacity: 0, y: 20 },
  visible: { opacity: 1, y: 0, transition: { duration: 0.5, ease: [0.22, 1, 0.36, 1] } },
};

const modalOverlayVariants = {
  hidden: { opacity: 0 },
  visible: { opacity: 1, transition: { duration: 0.3 } },
};

const modalPanelVariants = {
  hidden: { opacity: 0, y: 30, scale: 0.97 },
  visible: { opacity: 1, y: 0, scale: 1, transition: { duration: 0.4, ease: [0.22, 1, 0.36, 1] } },
  exit: { opacity: 0, y: 20, scale: 0.97, transition: { duration: 0.25, ease: [0.22, 1, 0.36, 1] } },
};

const successVariants = {
  hidden: { scale: 0.9, opacity: 0 },
  visible: { scale: 1, opacity: 1, transition: { duration: 0.5, ease: [0.22, 1, 0.36, 1] } },
};

const checkVariants = {
  hidden: { pathLength: 0, opacity: 0 },
  visible: { pathLength: 1, opacity: 1, transition: { duration: 0.6, delay: 0.2, ease: [0.22, 1, 0.36, 1] } },
};

export default function PaymentSetup() {
  const { lang } = useLanguage();
  const [billing, setBilling] = useState<"monthly" | "annual">("monthly");
  const [success, setSuccess] = useState(false);
  const [paddleReady, setPaddleReady] = useState(false);
  const [checkoutPlan, setCheckoutPlan] = useState<string | null>(null);
  const handledRef = useRef(false);
  const openedRef = useRef(false);

  useEffect(() => {
    if (!paddleClientToken) return;
    if (window.Paddle) { initPaddle(); return; }

    const script = document.createElement("script");
    script.src = "https://cdn.paddle.com/paddle/v2/paddle.js";
    script.onload = initPaddle;
    document.body.appendChild(script);

    async function initPaddle() {
      try {
        if (paddleEnvironment === "sandbox") {
          window.Paddle.Environment.set("sandbox");
        }
        await window.Paddle.Initialize({
          token: paddleClientToken,
          checkout: {
            settings: {
              displayMode: "inline",
              frameTarget: "checkout-container",
              frameInitialHeight: "450",
              frameStyle:
                "width: 100%; min-width: 312px; background-color: transparent; border: none;",
              theme: "dark",
              variant: "one-page",
            },
          },
          eventCallback: (e: any) => {
            if (e.name === "checkout.completed" && !handledRef.current) {
              handledRef.current = true;
              try { window.Paddle.Checkout.close(); } catch (_) {}
              setCheckoutPlan(null);
              setSuccess(true);
              localStorage.setItem("payment_pending", "true");

              // Upgrade role to administrator after payment
              const token = localStorage.getItem("auth_token");
              if (token) {
                fetch("/api/auth/complete-signup", {
                  method: "POST",
                  headers: {
                    "Authorization": `Bearer ${token}`,
                    "Accept": "application/json",
                  },
                }).then(() => {
                  localStorage.setItem("auth_user", JSON.stringify({ role: "administrator" }));
                  setTimeout(() => {
                    window.location.href = `http://localhost:8000/auth/bridge/${token}`;
                  }, 500);
                }).catch(() => {
                  setTimeout(() => {
                    window.location.href = `http://localhost:8000/auth/bridge/${token}`;
                  }, 500);
                });
              } else {
                setTimeout(() => window.location.href = "http://localhost:8000/login", 1000);
              }
            }
            if (e.name === "checkout.closed") {
              setCheckoutPlan(null);
              openedRef.current = false;
            }
          },
        });
        setPaddleReady(true);
      } catch (_) {}
    }
  }, []);

  const handleChoosePlan = (planId: string) => {
    if (!paddleReady) return;
    handledRef.current = false;
    openedRef.current = false;
    setCheckoutPlan(planId);
  };

  useEffect(() => {
    if (!checkoutPlan || !paddleReady || openedRef.current) return;
    openedRef.current = true;

    const priceId = paddlePriceIds[checkoutPlan];
    if (!priceId) { openedRef.current = false; return; }

    requestAnimationFrame(() => {
      try {
        window.Paddle.Checkout.open({
          items: [{ priceId, quantity: 1 }],
        });
      } catch (_) {
        openedRef.current = false;
      }
    });
  }, [checkoutPlan, paddleReady]);

  const selectedPlan = plans.find((p) => p.id === checkoutPlan);
  const price = selectedPlan
    ? (billing === "annual" ? selectedPlan.annualPrice : selectedPlan.price)
    : "";

  // ── Success ───────────────────────────────────
  if (success) {
    return (
      <div className="min-h-screen bg-[#091413] flex items-center justify-center px-6">
        <motion.div variants={successVariants} initial="hidden" animate="visible" className="text-center">
          <motion.div
            initial={{ scale: 0, opacity: 0 }}
            animate={{ scale: 1, opacity: 1 }}
            transition={{ delay: 0.1, duration: 0.4, ease: [0.22, 1, 0.36, 1] }}
            className="mx-auto w-16 h-16 rounded-full bg-gradient-to-br from-[#408A71] to-[#B0E4CC] flex items-center justify-center mb-6 shadow-lg shadow-[#408A71]/30"
          >
            <Check className="w-7 h-7 text-[#091413]" />
          </motion.div>
          <motion.h1
            initial={{ opacity: 0, y: 8 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ delay: 0.25, duration: 0.4 }}
            className="text-xl text-[#B0E4CC] font-semibold tracking-tight"
          >
            {lang === "sq" ? "Pagesa u konfirmua" : "Payment confirmed"}
          </motion.h1>
          <motion.p
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            transition={{ delay: 0.4, duration: 0.4 }}
            className="text-sm text-[#408A71] mt-1.5"
          >
            {lang === "sq" ? "Duke të çojmë në panel..." : "Redirecting to dashboard..."}
          </motion.p>
        </motion.div>
      </div>
    );
  }

  // ── Main ──────────────────────────────────────
  return (
    <div className="min-h-screen bg-[#091413] flex items-center justify-center px-6 py-16">
      <motion.div variants={containerVariants} initial="hidden" animate="visible" className="w-full max-w-4xl">
        {/* Header */}
        <motion.div variants={cardVariants} className="text-center mb-12">
          <motion.span
            initial={{ opacity: 0, y: -4 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ delay: 0.1, duration: 0.4 }}
            className="inline-block text-[11px] font-semibold text-[#408A71] uppercase tracking-[0.15em] mb-3"
          >
            {lang === "sq" ? "Çmimet" : "Pricing"}
          </motion.span>
          <h1 className="text-3xl md:text-4xl text-[#B0E4CC] font-bold tracking-tight">
            {lang === "sq" ? "Zgjidh paketën" : "Pick your plan"}
          </h1>
          <p className="text-sm text-[#408A71] mt-2">
            {lang === "sq" ? "Asnjë fshehtësi. Anulo kur të duash." : "No hidden fees. Cancel anytime."}
          </p>
        </motion.div>

        {/* Billing toggle */}
        <motion.div variants={cardVariants} className="flex items-center justify-center mb-10">
          <div className="inline-flex items-center bg-[#0D1F1C] rounded-lg p-0.5 border border-[#285A48] shadow-inner shadow-black/20">
            <button
              onClick={() => setBilling("monthly")}
              className={`relative px-5 py-1.5 rounded-md text-sm font-medium transition-all duration-300 ${
                billing === "monthly"
                  ? "text-[#B0E4CC]"
                  : "text-[#408A71]/60 hover:text-[#B0E4CC]/70"
              }`}
            >
              {billing === "monthly" && (
                <motion.div
                  layoutId="toggle-bg"
                  className="absolute inset-0 bg-[#285A48] rounded-md"
                  transition={{ type: "spring", stiffness: 400, damping: 30 }}
                />
              )}
              <span className="relative z-10">{lang === "sq" ? "Mujore" : "Monthly"}</span>
            </button>
            <button
              onClick={() => setBilling("annual")}
              className={`relative px-5 py-1.5 rounded-md text-sm font-medium transition-all duration-300 ${
                billing === "annual"
                  ? "text-[#B0E4CC]"
                  : "text-[#408A71]/60 hover:text-[#B0E4CC]/70"
              }`}
            >
              {billing === "annual" && (
                <motion.div
                  layoutId="toggle-bg"
                  className="absolute inset-0 bg-[#285A48] rounded-md"
                  transition={{ type: "spring", stiffness: 400, damping: 30 }}
                />
              )}
              <span className="relative z-10">
                {lang === "sq" ? "Vjetore" : "Annual"}
                <span className="text-[#B0E4CC] ml-1">-20%</span>
              </span>
            </button>
          </div>
        </motion.div>

        {/* Plan cards */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          {plans.map((p, i) => {
            const planPrice = billing === "annual" ? p.annualPrice : p.price;
            return (
              <motion.div
                key={p.id}
                variants={cardVariants}
                className="relative group"
              >
                {/* Popular badge */}
                {p.popular && (
                  <motion.div
                    initial={{ opacity: 0, y: -8 }}
                    animate={{ opacity: 1, y: 0 }}
                    transition={{ delay: 0.3 + i * 0.1, duration: 0.4 }}
                    className="absolute -top-3 left-1/2 -translate-x-1/2 z-10"
                  >
                    <span className="flex items-center gap-1 text-[10px] font-semibold text-[#091413] bg-gradient-to-r from-[#B0E4CC] to-[#408A71] px-4 py-1 rounded-full shadow-lg shadow-[#408A71]/20">
                      <Sparkles className="w-3 h-3" />
                      {lang === "sq" ? "Më i pëlqyeri" : "Most popular"}
                    </span>
                  </motion.div>
                )}

                <div
                  className={`relative bg-[#0D1F1C] rounded-xl p-7 border transition-all duration-500 ${
                    p.popular
                      ? "border-[#408A71] shadow-lg shadow-[#408A71]/5 group-hover:shadow-[#408A71]/15"
                      : "border-[#285A48] group-hover:border-[#408A71]/50"
                  } group-hover:-translate-y-0.5`}
                >
                  {/* Card glow */}
                  {p.popular && (
                    <div className="absolute -inset-px rounded-xl bg-gradient-to-b from-[#408A71]/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none" />
                  )}

                  <div className="relative">
                    <h2 className="text-lg text-[#B0E4CC] font-bold tracking-tight">{p.name}</h2>
                    <p className="text-xs text-[#408A71]/70 mt-0.5">{p.desc}</p>

                    <div className="mt-5 mb-6">
                      <span className="text-4xl text-[#B0E4CC] font-bold tracking-tight">{planPrice}</span>
                      <span className="text-sm text-[#408A71] ml-0.5">{p.period}</span>
                      {billing === "annual" && (
                        <motion.span
                          initial={{ opacity: 0, y: -4 }}
                          animate={{ opacity: 1, y: 0 }}
                          className="block text-xs text-[#408A71] mt-1"
                        >
                          {lang === "sq" ? "Faturuar çdo vit" : "Billed annually"}
                        </motion.span>
                      )}
                    </div>

                    <div className="space-y-1.5 mb-7">
                      {p.features.map((f) => (
                        <div key={f} className="flex items-center gap-2.5 py-0.5">
                          <div className="w-4 h-4 rounded-full bg-[#408A71]/10 flex items-center justify-center flex-shrink-0">
                            <Check className="w-2.5 h-2.5 text-[#408A71]" />
                          </div>
                          <span className="text-sm text-[#408A71]">{f}</span>
                        </div>
                      ))}
                    </div>

                    <motion.button
                      whileHover={{ scale: 1.015 }}
                      whileTap={{ scale: 0.985 }}
                      onClick={() => handleChoosePlan(p.id)}
                      disabled={!!checkoutPlan}
                      className={`relative w-full py-2.5 rounded-lg text-sm font-semibold transition-all duration-300 overflow-hidden ${
                        p.popular
                          ? "bg-gradient-to-r from-[#408A71] to-[#285A48] text-[#B0E4CC] shadow-lg shadow-[#408A71]/20 hover:shadow-[#408A71]/30"
                          : "bg-[#285A48]/50 text-[#408A71] hover:bg-[#285A48] hover:text-[#B0E4CC] border border-[#285A48]"
                      } disabled:opacity-50 disabled:cursor-not-allowed`}
                    >
                      <span className="relative z-10">
                        {lang === "sq" ? "Zgjidh paketën" : "Choose plan"}
                      </span>
                    </motion.button>
                  </div>
                </div>
              </motion.div>
            );
          })}
        </div>

        {/* Footer */}
        <motion.div
          initial={{ opacity: 0 }}
          animate={{ opacity: 1 }}
          transition={{ delay: 0.6, duration: 0.5 }}
          className="flex items-center justify-center gap-5 mt-10 text-xs text-[#408A71]/50"
        >
          <span className="flex items-center gap-1.5">
            <CreditCard className="w-3 h-3" />
            {lang === "sq" ? "Pagesa të sigurta" : "Secure payments"}
          </span>
          <span className="w-1 h-1 rounded-full bg-[#408A71]/30" />
          <span className="flex items-center gap-1.5">
            <ShieldCheck className="w-3 h-3" />
            {lang === "sq" ? "I mbrojtur nga Paddle" : "Powered by Paddle"}
          </span>
        </motion.div>
      </motion.div>

      {/* ── Checkout modal ──────────────────────── */}
      <AnimatePresence>
        {checkoutPlan && selectedPlan && (
          <motion.div
            variants={modalOverlayVariants}
            initial="hidden"
            animate="visible"
            exit="hidden"
            className="fixed inset-0 z-50 flex items-start justify-center pt-10 px-4"
          >
            {/* Backdrop */}
            <motion.div
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              exit={{ opacity: 0 }}
              className="absolute inset-0 bg-[#091413]/70 backdrop-blur-md"
              onClick={() => {
                try { window.Paddle.Checkout.close(); } catch (_) {}
                setCheckoutPlan(null);
                openedRef.current = false;
              }}
            />

            {/* Panel */}
            <motion.div
              variants={modalPanelVariants}
              initial="hidden"
              animate="visible"
              exit="exit"
              className="relative w-full max-w-lg bg-[#0D1F1C] border border-[#285A48] rounded-xl shadow-2xl shadow-black/40 overflow-hidden"
            >
              {/* Accent bar */}
              <div className="h-0.5 bg-gradient-to-r from-[#B0E4CC] via-[#408A71] to-[#285A48]" />

              {/* Header */}
              <div className="flex items-center justify-between px-5 py-4">
                <div className="flex items-center gap-3">
                  <div className="w-9 h-9 rounded-lg bg-gradient-to-br from-[#408A71] to-[#285A48] flex items-center justify-center">
                    <CreditCard className="w-4 h-4 text-[#B0E4CC]" />
                  </div>
                  <div>
                    <h2 className="text-sm text-[#B0E4CC] font-semibold tracking-tight">{selectedPlan.name}</h2>
                    <p className="text-xs text-[#408A71]">{price}<span className="text-[#408A71]/60">{selectedPlan.period}</span></p>
                  </div>
                </div>
                <motion.button
                  whileHover={{ scale: 1.05 }}
                  whileTap={{ scale: 0.95 }}
                  onClick={() => {
                    try { window.Paddle.Checkout.close(); } catch (_) {}
                    setCheckoutPlan(null);
                    openedRef.current = false;
                  }}
                  className="w-7 h-7 rounded-lg bg-[#285A48]/30 flex items-center justify-center hover:bg-[#285A48]/60 transition-colors"
                >
                  <X className="w-3.5 h-3.5 text-[#408A71]" />
                </motion.button>
              </div>

              {/* Divider */}
              <div className="border-t border-[#285A48]/50" />

              {/* Paddle checkout */}
              <div className="checkout-container" />
            </motion.div>
          </motion.div>
        )}
      </AnimatePresence>
    </div>
  );
}
