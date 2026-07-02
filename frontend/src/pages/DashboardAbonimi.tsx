import { useEffect, useState } from "react";
import { useLanguage } from "@/i18n/LanguageContext";
import api from "@/lib/api";
import {
  CreditCard, FileText, ShieldCheck, ArrowLeftRight,
  Download, Check, X, AlertCircle, ChevronRight,
} from "lucide-react";

const colors = {
  green: "#1a9e5c", greenL: "#e8f7f0", greenD: "#0d5c36",
  red: "#e24b4a", yellow: "#f5a623", blue: "#185fa5",
  txt: "#1a1a1a", txt2: "#6b6b6b", txt3: "#9a9a9a",
  bg2: "#f5f5f4", bg3: "#eeede8", border: "#e5e5e5",
};

interface Props {
  showToast: (msg: string) => void;
}

type SubPage = "plani" | "faturat" | "pagesa";

export default function DashboardAbonimi({ showToast }: Props) {
  const [subPage, setSubPage] = useState<SubPage>("plani");
  const { t } = useLanguage();

  const pills: { id: SubPage; label: string; icon: React.ElementType }[] = [
    { id: "plani", label: t("Plani im", "My Plan"), icon: ShieldCheck },
    { id: "faturat", label: t("Faturat", "Invoices"), icon: FileText },
    { id: "pagesa", label: t("Pagesa", "Payment"), icon: CreditCard },
  ];

  return (
    <div className="flex flex-col gap-4">
      {/* Sub-navigation */}
      <div className="flex gap-1 overflow-x-auto pb-0.5">
        {pills.map((p) => {
          const act = subPage === p.id;
          return (
            <button
              key={p.id}
              onClick={() => setSubPage(p.id)}
              className={`flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[12px] font-bold whitespace-nowrap transition-all ${
                act ? "bg-[#1a1a1a] text-white shadow-sm" : "bg-[#f5f5f4] text-[#6b6b6b] hover:bg-[#eeede8]"
              }`}
            >
              <p.icon className="w-3.5 h-3.5" />
              {p.label}
            </button>
          );
        })}
      </div>

      {subPage === "plani" && <PlanSubPage showToast={showToast} />}
      {subPage === "faturat" && <InvoicesSubPage showToast={showToast} />}
      {subPage === "pagesa" && <PaymentSubPage showToast={showToast} />}
    </div>
  );
}

/* ─── Plani im ───────────────────────────────── */

function UsageBar({ pct, color }: { pct: number; color: string }) {
  return (
    <div className="w-full h-1.5 rounded-full bg-[#eeede8] overflow-hidden">
      <div className="h-full rounded-full transition-all" style={{ width: `${Math.min(pct, 100)}%`, backgroundColor: color }} />
    </div>
  );
}

function PlanSubPage({ showToast }: Props) {
  const [data, setData] = useState<any>(null);
  const [plans, setPlans] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [showChangeModal, setShowChangeModal] = useState(false);
  const [cancelling, setCancelling] = useState(false);
  const { t } = useLanguage();

  useEffect(() => {
    (async () => {
      try {
        const [cur, pl] = await Promise.all([
          api.get("/subscription/current"),
          api.get("/subscription/plans"),
        ]);
        setData(cur.data);
        setPlans(pl.data.plans);
      } catch {
        setData({
          plan: "Pro", status: "active", amount: 29.99, currency: "EUR",
          interval: "monthly", next_billing: "2026-07-01", started_at: "2024-09-01",
          seats: { used: 8, limit: 15 },
          features: {
            teams: { limit: 10, used: 5 },
            players: { limit: 200, used: 64 },
            storage: { limit: "10 GB", used: "2.4 GB" },
            reports: true, api_access: true, priority_support: false,
          },
        });
        setPlans([
          {
            id: "free", name: t("Falas", "Free"), price: 0, currency: "EUR",
            features: [
              { label: t("Deri në 1 ekip", "Up to 1 team"), included: true },
              { label: t("Deri në 20 lojtarë", "Up to 20 players"), included: true },
              { label: "API Access", included: false },
            ],
          },
          {
            id: "pro", name: "Pro", price: 29.99, currency: "EUR",
            features: [
              { label: t("Deri në 10 ekipe", "Up to 10 teams"), included: true },
              { label: t("Deri në 200 lojtarë", "Up to 200 players"), included: true },
              { label: "API Access", included: true },
            ],
          },
          {
            id: "enterprise", name: "Enterprise", price: 79.99, currency: "EUR",
            features: [
              { label: t("Ekipe të pakufizuara", "Unlimited teams"), included: true },
              { label: t("Lojtarë të pakufizuar", "Unlimited players"), included: true },
              { label: "API Access", included: true },
            ],
          },
        ]);
      } finally {
        setLoading(false);
      }
    })();
  }, []);

  const handleCancel = async () => {
    try {
      await api.post("/subscription/cancel");
      showToast(t("Abonimi u anulua", "Subscription cancelled"));
      setCancelling(true);
    } catch { /* ignore */ }
  };

  const handleResume = async () => {
    try {
      await api.post("/subscription/resume");
      showToast(t("Abonimi u riaktivizua", "Subscription reactivated"));
      setCancelling(false);
    } catch { /* ignore */ }
  };

  if (loading) {
    return (
      <div className="flex items-center justify-center py-16 text-[13px] text-[#9a9a9a]">
        {t("Duke u ngarkuar...", "Loading...")}
      </div>
    );
  }

  const planLabel = data.plan;
  const isActive = data.status === "active";
  const statusColor = isActive ? colors.green : colors.red;
  const features = data.features;

  return (
    <div className="flex flex-col gap-4">
      {/* Current plan card */}
      <div className="rounded-xl bg-white border border-[#e5e5e5] p-4 flex flex-col gap-3">
        <div className="flex items-start justify-between">
          <div>
            <div className="text-[11px] font-bold text-[#9a9a9a] uppercase tracking-wide">
              {t("Plani aktual", "Current Plan")}
            </div>
            <div className="text-[22px] font-bold text-[#1a1a1a] mt-0.5">{planLabel}</div>
            <div className="flex items-center gap-2 mt-1">
              <span className="inline-block rounded-full text-[10px] font-bold px-2 py-0.5" style={{ backgroundColor: statusColor + "18", color: statusColor }}>
                {isActive ? t("Aktiv", "Active") : t("Jo aktiv", "Inactive")}
              </span>
              <span className="text-[11px] text-[#6b6b6b]">
                {data.amount}€ / {data.interval === "monthly" ? t("muaj", "month") : t("vit", "year")}
              </span>
            </div>
          </div>
          <div className="flex gap-1.5">
            {isActive && !cancelling && (
              <button
                onClick={handleCancel}
                className="px-3 py-1.5 rounded-lg text-[11px] font-bold text-[#e24b4a] bg-[#fce8e8] hover:bg-[#f9d0d0] transition-colors"
              >
                {t("Anulo", "Cancel")}
              </button>
            )}
            {cancelling && (
              <button
                onClick={handleResume}
                className="px-3 py-1.5 rounded-lg text-[11px] font-bold text-[#1a9e5c] bg-[#e8f7f0] hover:bg-[#d0efde] transition-colors"
              >
                {t("Riakrivizo", "Reactivate")}
              </button>
            )}
            <button
              onClick={() => setShowChangeModal(true)}
              className="px-3 py-1.5 rounded-lg text-[11px] font-bold bg-[#1a1a1a] text-white hover:opacity-85 transition-all"
            >
              <ArrowLeftRight className="w-3 h-3 inline mr-1" />
              {t("Ndrysho planin", "Change Plan")}
            </button>
          </div>
        </div>

        <div className="flex flex-wrap gap-x-6 gap-y-1 text-[11px] text-[#6b6b6b]">
          <span>{t("Filloi:", "Started:")} {data.started_at}</span>
          <span>{t("Faturimi i ardhshëm:", "Next Billing:")} {data.next_billing}</span>
          <span>{t("Vende të përdorura:", "Seats Used:")} {data.seats.used} / {data.seats.limit}</span>
        </div>
      </div>

      {/* Usage bars */}
      <div className="rounded-xl bg-white border border-[#e5e5e5] p-4">
        <div className="text-[13px] font-bold text-[#1a1a1a] mb-3">{t("Përdorimi i burimeve", "Resource Usage")}</div>
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
          {[
            { label: t("Ekipet", "Teams"), used: features.teams.used, limit: features.teams.limit, color: colors.blue },
            { label: t("Lojtarët", "Players"), used: features.players.used, limit: features.players.limit, color: colors.green },
            { label: t("Hapsira", "Storage"), used: features.storage.used, limit: features.storage.limit, color: colors.yellow },
            { label: t("Përdoruesit aktivë", "Active Users"), used: data.seats.used, limit: data.seats.limit, color: "#ba7517" },
          ].map((item) => {
            const pct = typeof item.used === "number" && typeof item.limit === "number"
              ? Math.round((item.used / item.limit) * 100) : 50;
            return (
              <div key={item.label}>
                <div className="flex justify-between text-[11px] mb-1">
                  <span className="text-[#6b6b6b]">{item.label}</span>
                  <span className="font-bold text-[#1a1a1a]">{item.used} / {item.limit}</span>
                </div>
                <UsageBar pct={pct} color={item.color} />
              </div>
            );
          })}
        </div>
      </div>

      {/* Feature access */}
      <div className="rounded-xl bg-white border border-[#e5e5e5] p-4">
        <div className="text-[13px] font-bold text-[#1a1a1a] mb-3">{t("Funksionalitetet e planit", "Plan Features")}</div>
        <div className="grid grid-cols-2 sm:grid-cols-3 gap-2">
          {[
            { label: t("Raporte të detajuara", "Detailed Reports"), on: features.reports },
            { label: "API Access", on: features.api_access },
            { label: t("Prioritet mbështetje", "Priority Support"), on: features.priority_support },
          ].map((f) => (
            <div key={f.label} className="flex items-center gap-1.5 text-[12px]">
              {f.on ? (
                <Check className="w-3.5 h-3.5" style={{ color: colors.green }} />
              ) : (
                <X className="w-3.5 h-3.5" style={{ color: colors.txt3 }} />
              )}
              <span style={{ color: f.on ? colors.txt : colors.txt3 }}>{f.label}</span>
            </div>
          ))}
        </div>
      </div>

      {/* Change plan modal */}
      {showChangeModal && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/30 px-3" onClick={() => setShowChangeModal(false)}>
          <div className="bg-white rounded-xl w-full max-w-lg max-h-[80vh] overflow-y-auto shadow-xl" onClick={(e) => e.stopPropagation()}>
            <div className="sticky top-0 bg-white z-10 flex items-center justify-between px-4 pt-4 pb-3 border-b border-[#e5e5e5]">
              <div className="text-[15px] font-bold text-[#1a1a1a]">{t("Ndrysho planin", "Change Plan")}</div>              <button onClick={() => setShowChangeModal(false)} className="text-[#9a9a9a] hover:text-[#1a1a1a] text-[18px] leading-none">&times;</button>
            </div>
            <div className="p-4 flex flex-col gap-3">
              {plans.map((plan: any) => {
                const isCurrent = plan.id === "pro";
                return (
                  <div
                    key={plan.id}
                    className={`rounded-xl border p-4 transition-all ${
                      isCurrent
                        ? "border-[#1a9e5c] bg-[#e8f7f0]"
                        : "border-[#e5e5e5] hover:border-[#b0b0b0]"
                    }`}
                  >
                    <div className="flex items-start justify-between mb-2">
                      <div>
                        <div className="text-[14px] font-bold text-[#1a1a1a]">{plan.name}</div>
                        <div className="text-[18px] font-bold text-[#1a1a1a] mt-0.5">
                          {plan.price > 0 ? `${plan.price}€` : t("Falas", "Free")}
                          <span className="text-[11px] font-normal text-[#6b6b6b]"> {t("/muaj", "/month")}</span>
                        </div>
                      </div>
                      {isCurrent && (
                        <span className="inline-block rounded-full text-[10px] font-bold px-2 py-0.5 bg-[#1a9e5c] text-white">{t("Aktual", "Current")}</span>
                      )}
                    </div>
                    <div className="flex flex-col gap-1.5 mt-2">
                      {plan.features.map((f: any) => (
                        <div key={f.label} className="flex items-center gap-1.5 text-[12px]">
                          {f.included ? (
                            <Check className="w-3 h-3" style={{ color: colors.green }} />
                          ) : (
                            <X className="w-3 h-3" style={{ color: colors.txt3 }} />
                          )}
                          <span style={{ color: f.included ? colors.txt : colors.txt3 }}>{f.label}</span>
                        </div>
                      ))}
                    </div>
                    {!isCurrent && (
                      <button
                        onClick={async () => {
                          try {
                            await api.post("/subscription/change-plan", { plan_id: plan.id });
                            showToast(t("Plani u ndryshua në", "Plan changed to") + ` "${plan.name}"`);
                            setShowChangeModal(false);
                          } catch { /* ignore */ }
                        }}
                        className="mt-3 w-full py-1.5 rounded-lg text-[12px] font-bold bg-[#1a1a1a] text-white hover:opacity-85 transition-opacity"
                      >
                        {plan.id === "enterprise" ? t("Përmirëso", "Upgrade") : t("Kalo në këtë plan", "Switch to this plan")}
                      </button>
                    )}
                  </div>
                );
              })}
            </div>
          </div>
        </div>
      )}
    </div>
  );
}

/* ─── Faturat ────────────────────────────────── */

function InvoicesSubPage({ showToast }: Props) {
  const { t } = useLanguage();
  const [invoices, setInvoices] = useState<any[]>([]);
  const [totals, setTotals] = useState<any>(null);
  const [loading, setLoading] = useState(true);
  const [statusFilter, setStatusFilter] = useState<string>("all");

  useEffect(() => {
    (async () => {
      try {
        const res = await api.get("/subscription/invoices");
        setInvoices(res.data.invoices);
        setTotals(res.data.totals);
      } catch {
        setInvoices([
          { id: "INV-2026-06", date: "01 " + t("Qer", "Jun") + " 2026", amount: 29.99, status: "paid" },
          { id: "INV-2026-05", date: "01 " + t("Maj", "May") + " 2026", amount: 29.99, status: "paid" },
          { id: "INV-2026-04", date: "01 " + t("Pri", "Apr") + " 2026", amount: 29.99, status: "paid" },
          { id: "INV-2026-03", date: "01 " + t("Mar", "Mar") + " 2026", amount: 29.99, status: "paid" },
        ]);
        setTotals({ total_paid: 119.96, total_pending: 0, currency: "EUR" });
      } finally {
        setLoading(false);
      }
    })();
  }, []);

  const filtered = statusFilter === "all" ? invoices : invoices.filter((inv) => inv.status === statusFilter);

  if (loading) {
    return (
      <div className="flex items-center justify-center py-16 text-[13px] text-[#9a9a9a]">
        {t("Duke u ngarkuar...", "Loading...")}
      </div>
    );
  }

  return (
    <div className="flex flex-col gap-4">
      {/* Summary cards */}
      <div className="grid grid-cols-3 gap-2.5">
        {[
          { label: t("Gjithsej paguar", "Total Paid"), value: `${totals?.total_paid?.toFixed(2) || "0.00"}€`, color: colors.green },
          { label: t("Në pritje", "Pending"), value: `${totals?.total_pending?.toFixed(2) || "0.00"}€`, color: colors.yellow },
          { label: t("Faturat", "Invoices"), value: String(invoices.length), color: colors.blue },
        ].map((s) => (
          <div key={s.label} className="rounded-xl bg-white border border-[#e5e5e5] p-3 text-center">
            <div className="text-[10px] font-bold text-[#9a9a9a] uppercase tracking-wide">{s.label}</div>
            <div className="text-[18px] font-bold mt-0.5" style={{ color: s.color }}>{s.value}</div>
          </div>
        ))}
      </div>

      {/* Filter + list */}
      <div className="rounded-xl bg-white border border-[#e5e5e5] overflow-hidden">
        <div className="flex items-center justify-between px-4 pt-3 pb-2">
          <div className="text-[13px] font-bold text-[#1a1a1a]]">{t("Historiku i faturave", "Invoice History")}</div>
          <div className="flex gap-1">
            {["all", "paid", "pending", "overdue"].map((f) => (
              <button
                key={f}
                onClick={() => setStatusFilter(f)}
                className={`px-2 py-0.5 rounded-lg text-[10px] font-bold transition-colors ${
                  statusFilter === f
                    ? "bg-[#1a1a1a] text-white"
                    : "bg-[#f5f5f4] text-[#6b6b6b] hover:bg-[#eeede8]"
                }`}
              >
                {f === "all" ? t("Të gjitha", "All") : f === "paid" ? t("Paguar", "Paid") : f === "pending" ? t("Në pritje", "Pending") : t("Mbipagesë", "Overdue")}
              </button>
            ))}
          </div>
        </div>
        <div className="divide-y divide-[#e5e5e5]">
          {filtered.length === 0 && (
            <div className="px-4 py-8 text-center text-[12px] text-[#9a9a9a]">{t("Nuk ka fatura.", "No invoices.")}</div>
          )}
          {filtered.map((inv) => {
            const statusStyles: Record<string, { label: string; bg: string; color: string }> = {
              paid: { label: t("Paguar", "Paid"), bg: "#e8f7f0", color: colors.green },
              pending: { label: t("Në pritje", "Pending"), bg: "#fff3e0", color: colors.yellow },
              overdue: { label: t("Mbipagesë", "Overdue"), bg: "#fce8e8", color: colors.red },
            };
            const st = statusStyles[inv.status] || statusStyles.paid;
            return (
              <div key={inv.id} className="flex items-center justify-between px-4 py-2.5 hover:bg-[#fafaf9] transition-colors">
                <div className="flex items-center gap-3">
                  <div className="w-7 h-7 rounded-lg bg-[#f5f5f4] flex items-center justify-center">
                    <FileText className="w-3.5 h-3.5" style={{ color: colors.txt2 }} />
                  </div>
                  <div>
                    <div className="text-[12px] font-bold text-[#1a1a1a]">{inv.id}</div>
                    <div className="text-[10px] text-[#9a9a9a]">{inv.date}</div>
                  </div>
                </div>
                <div className="flex items-center gap-3">
                  <span className="inline-block rounded-full text-[10px] font-bold px-2 py-0.5" style={{ backgroundColor: st.bg, color: st.color }}>
                    {st.label}
                  </span>
                  <span className="text-[12px] font-bold text-[#1a1a1a]">{inv.amount.toFixed(2)}€</span>
                  <button
                    onClick={() => showToast(t("Fatura u shkarkua", "Invoice downloaded"))}
                    className="p-1.5 rounded-lg hover:bg-[#f5f5f4] text-[#6b6b6b] transition-colors"
                  >
                    <Download className="w-3.5 h-3.5" />
                  </button>
                </div>
              </div>
            );
          })}
        </div>
      </div>

      {/* Info note */}
      <div className="flex items-center gap-2 px-3 py-2 rounded-lg bg-[#e6f1fb] border border-[#185fa530] text-[12px] text-[#0c447c]">
        <AlertCircle className="w-3.5 h-3.5 flex-shrink-0" />
        {t("Faturat dërgohen automatikisht në email në çdo fillim muaji.", "Invoices are automatically sent via email at the start of each month.")}
      </div>
    </div>
  );
}

/* ─── Pagesa ─────────────────────────────────── */

function PaymentSubPage({ showToast }: Props) {
  const { t } = useLanguage();
  const [pm, setPm] = useState<any>(null);
  const [loading, setLoading] = useState(true);
  const [editing, setEditing] = useState(false);
  const [form, setForm] = useState({ card_number: "", expiry: "", cvc: "", holder: "" });

  useEffect(() => {
    (async () => {
      try {
        const res = await api.get("/subscription/payment-method");
        setPm(res.data);
      } catch {
        setPm({ brand: "Visa", last4: "4242", expiry: "12/27", holder: "Agron Gashi", is_default: true });
      } finally {
        setLoading(false);
      }
    })();
  }, []);

  const handleSave = async () => {
    try {
      await api.post("/subscription/payment-method", form);
      showToast(t("Mënyra e pagesës u përditësua", "Payment method updated"));
      setPm((prev: any) => ({ ...prev, last4: form.card_number.slice(-4), expiry: form.expiry, holder: form.holder }));
      setEditing(false);
    } catch { /* ignore */ }
  };

  if (loading) {
    return (
      <div className="flex items-center justify-center py-16 text-[13px] text-[#9a9a9a]">
        {t("Duke u ngarkuar...", "Loading...")}
      </div>
    );
  }

  return (
    <div className="flex flex-col gap-4 max-w-xl">
      {/* Current payment method */}
      <div className="rounded-xl bg-white border border-[#e5e5e5] p-4">
        <div className="flex items-center justify-between mb-3">
          <div className="text-[13px] font-bold text-[#1a1a1a]">{t("Mënyra e pagesës", "Payment Method")}</div>
          {!editing && (
            <button
              onClick={() => {
                setForm({ card_number: "", expiry: "", cvc: "", holder: pm?.holder || "" });
                setEditing(true);
              }}
              className="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#f5f5f4] text-[#6b6b6b] hover:bg-[#eeede8] transition-colors"
            >
              {t("Ndrysho", "Edit")}
            </button>
          )}
        </div>

        {!editing ? (
          <div className="flex items-center gap-3 p-3 rounded-lg bg-[#f5f5f4]">
            <div className="w-10 h-7 rounded-md bg-[#185fa5] flex items-center justify-center">
              <CreditCard className="w-4 h-4 text-white" />
            </div>
            <div>
              <div className="text-[13px] font-bold text-[#1a1a1a]">
                {pm?.brand} ···· {pm?.last4}
              </div>
              <div className="text-[11px] text-[#6b6b6b]">
                {t("Skadon më", "Expires")} {pm?.expiry} · {pm?.holder}
              </div>
            </div>
          </div>
        ) : (
          <div className="flex flex-col gap-3">
            <div>
              <label className="text-[11px] font-bold text-[#6b6b6b] mb-1 block">{t("Mbajtësi i kartelës", "Cardholder")}</label>
              <input
                value={form.holder}
                onChange={(e) => setForm({ ...form, holder: e.target.value })}
                className="w-full px-3 py-1.5 rounded-lg border border-[#d0d0d0] text-[12px] outline-none focus:border-[#1a9e5c]"
                placeholder={t("Emri Mbiemri", "First Last")}
              />
            </div>
            <div>
              <label className="text-[11px] font-bold text-[#6b6b6b] mb-1 block">{t("Numri i kartelës", "Card Number")}</label>
              <input
                value={form.card_number}
                onChange={(e) => setForm({ ...form, card_number: e.target.value.replace(/\D/g, "").slice(0, 16) })}
                className="w-full px-3 py-1.5 rounded-lg border border-[#d0d0d0] text-[12px] outline-none focus:border-[#1a9e5c]"
                placeholder="1234 5678 9012 3456"
              />
            </div>
            <div className="grid grid-cols-2 gap-3">
              <div>
                <label className="text-[11px] font-bold text-[#6b6b6b] mb-1 block">{t("Skadon (MM/VV)", "Expiry (MM/YY)")}</label>
                <input
                  value={form.expiry}
                  onChange={(e) => {
                    let v = e.target.value.replace(/\D/g, "");
                    if (v.length >= 3) v = v.slice(0, 2) + "/" + v.slice(2, 4);
                    setForm({ ...form, expiry: v });
                  }}
                  className="w-full px-3 py-1.5 rounded-lg border border-[#d0d0d0] text-[12px] outline-none focus:border-[#1a9e5c]"
                  placeholder="MM/VV"
                />
              </div>
              <div>
                <label className="text-[11px] font-bold text-[#6b6b6b] mb-1 block">CVC</label>
                <input
                  value={form.cvc}
                  onChange={(e) => setForm({ ...form, cvc: e.target.value.replace(/\D/g, "").slice(0, 3) })}
                  className="w-full px-3 py-1.5 rounded-lg border border-[#d0d0d0] text-[12px] outline-none focus:border-[#1a9e5c]"
                  placeholder="123"
                />
              </div>
            </div>
            <div className="flex gap-2 pt-1">
              <button
                onClick={handleSave}
                className="px-4 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-85 transition-opacity"
              >
                {t("Ruaj", "Save")}
              </button>
              <button
                onClick={() => setEditing(false)}
                className="px-4 py-1.5 rounded-lg text-[12px] font-bold bg-[#f5f5f4] text-[#6b6b6b] hover:bg-[#eeede8] transition-colors"
              >
                {t("Anulo", "Cancel")}
              </button>
            </div>
          </div>
        )}
      </div>

      {/* Billing info */}
      <div className="rounded-xl bg-white border border-[#e5e5e5] p-4">
        <div className="text-[13px] font-bold text-[#1a1a1a] mb-2">{t("Informacioni i faturimit", "Billing Information")}</div>
        <div className="text-[12px] text-[#6b6b6b] leading-relaxed">
          FC Prishtina<br />
          Stadiumi i Qytetit, Prishtinë<br />
          Kosovo<br />
          NF: 123456789
        </div>
      </div>

      {/* Subscription history note */}
      <div className="flex items-center gap-2 px-3 py-2 rounded-lg bg-[#e6f1fb] border border-[#185fa530] text-[12px] text-[#0c447c]">
        <ShieldCheck className="w-3.5 h-3.5 flex-shrink-0" />
        {t("Pagesat përpunohen përmes Paddle.com. Ne nuk ruajmë të dhëna të kartelës suaj.", "Payments are processed through Paddle.com. We do not store your card details.")}
      </div>
    </div>
  );
}
