import { useEffect, useState } from "react";
import {
  LayoutGrid, CreditCard, TrendingDown, FileText, Download,
  Plus, DollarSign, Send, BarChart3, PieChart, ArrowUp, ArrowDown,
  Mail,
} from "lucide-react";
import api from "@/lib/api";
import { useLanguage } from "@/i18n/LanguageContext";

// ── Types ──────────────────────────────────────────────
type SubPage = "pasqyra" | "kuotat" | "shpenzimet" | "faturat" | "raportet";

interface Overview {
  income: number; expenses: number; balance: number; overdue_count: number;
  income_change: string; expense_change: string;
  income_trend: number[]; expense_trend: number[];
  expense_distribution: { label: string; pct: number; color: string }[];
  overdue_players: { name: string; amount: number }[];
}

interface Quota {
  player: string; team: string; amount: number; due: string;
  status: string; paid: string;
}

interface QuotasData {
  collected: number; overdue_total: number; unpaid_total: number; quotas: Quota[];
}

interface Expense {
  desc: string; cat: string; amount: number; date: string;
  approved_by: string; status: string;
}

interface ExpensesData {
  total: number; salaries: number; equipment: number; other: number; expenses: Expense[];
}

interface Invoice {
  nr: string; client: string; amount: number; date: string;
  due: string; status: string;
}

interface InvoicesData {
  active: number; paid: number; overdue: number; invoices: Invoice[];
}

interface ReportsData {
  monthly: { income: number; expenses: number; balance: number };
  season: { total_income: number; total_expenses: number; collected_quotas: number; net_balance: number };
  trends: { income: number[]; expenses: number[] };
}

interface Props {
  showToast: (msg: string) => void;
}

// ── Shared helpers ─────────────────────────────────────
const Pill = ({ variant = "g", children }: { variant?: string; children: React.ReactNode }) => {
  const styles: Record<string, string> = {
    g: "bg-[#e8f7f0] text-[#0d5c36]",
    r: "bg-[#fce8e8] text-[#a32d2d]",
    y: "bg-[#fff3e0] text-[#854f0b]",
    b: "bg-[#e6f1fb] text-[#185fa5]",
    gr: "bg-[#eeede8] text-[#6b6b6b]",
  };
  return <span className={`inline-block rounded-full text-[10px] font-bold px-2 py-0.5 ${styles[variant] || styles.g}`}>{children}</span>;
};

const StatCard = ({ label, value, color, delta }: { label: string; value: string; color?: string; delta?: string }) => (
  <div className="bg-[#f5f5f4] rounded-lg p-3">
    <div className="text-[10px] text-[#9a9a9a] uppercase tracking-wider font-semibold mb-1">{label}</div>
    <div className="text-[22px] font-bold leading-none" style={{ color: color || "#1a1a1a" }}>{value}</div>
    {delta && <div className="text-[10px] mt-0.5" style={{ color: color || "#9a9a9a" }}>{delta}</div>}
  </div>
);

const colors = { green: "#1a9e5c", red: "#e24b4a", blue: "#185fa5", yellow: "#f5a623", txt3: "#9a9a9a", border: "#e5e5e5", bg2: "#f5f5f4" };

// Simple bar chart as div elements
const BarChart = ({ data, color, labels, height = 140 }: { data: number[]; color: string; labels: string[]; height?: number }) => {
  const max = Math.max(...data, 1);
  return (
    <div className="flex items-end gap-2" style={{ height }}>
      {data.map((v, i) => (
        <div key={i} className="flex-1 flex flex-col items-center gap-1">
          <div className="w-full rounded-t-sm transition-all" style={{ height: `${(v / max) * (height - 20)}px`, background: `${color}44`, border: `1px solid ${color}` }} />
          <span className="text-[9px] text-[#9a9a9a]">{labels[i]}</span>
        </div>
      ))}
    </div>
  );
};

// ── Component ──────────────────────────────────────────
export default function DashboardFinancat({ showToast }: Props) {
  const { t } = useLanguage();
  const [subPage, setSubPage] = useState<SubPage>("pasqyra");
  const [overview, setOverview] = useState<Overview | null>(null);
  const [quotasData, setQuotasData] = useState<QuotasData>({ collected: 0, overdue_total: 0, unpaid_total: 0, quotas: [] });
  const [expensesData, setExpensesData] = useState<ExpensesData>({ total: 0, salaries: 0, equipment: 0, other: 0, expenses: [] });
  const [invoicesData, setInvoicesData] = useState<InvoicesData>({ active: 0, paid: 0, overdue: 0, invoices: [] });
  const [reportsData, setReportsData] = useState<ReportsData>({ monthly: { income: 0, expenses: 0, balance: 0 }, season: { total_income: 0, total_expenses: 0, collected_quotas: 0, net_balance: 0 }, trends: { income: [], expenses: [] } });
  const [loading, setLoading] = useState(true);

  // Filters
  const [qTeam, setQTeam] = useState("");
  const [qStatus, setQStatus] = useState("");
  const [expCat, setExpCat] = useState("");
  const [invStatus, setInvStatus] = useState("");

  // Modals
  const [showQuotaModal, setShowQuotaModal] = useState(false);
  const [showExpModal, setShowExpModal] = useState(false);
  const [showInvModal, setShowInvModal] = useState(false);
  const [qPlayer, setQPlayer] = useState("");
  const [qAmount, setQAmount] = useState("30");
  const [qDue, setQDue] = useState("");
  const [shDesc, setShDesc] = useState("");
  const [shAmount, setShAmount] = useState("");
  const [shCat, setShCat] = useState("Paga");
  const [shDate, setShDate] = useState("");
  const [shNote, setShNote] = useState("");
  const [ftClient, setFtClient] = useState("");
  const [ftAmount, setFtAmount] = useState("");
  const [ftDue, setFtDue] = useState("");
  const [ftDesc, setFtDesc] = useState("");

  const navItems: { id: SubPage; label: string; icon: React.ElementType }[] = [
    { id: "pasqyra", label: t("Pasqyra", "Overview"), icon: LayoutGrid },
    { id: "kuotat", label: t("Kuotat", "Quotas"), icon: CreditCard },
    { id: "shpenzimet", label: t("Shpenzimet", "Expenses"), icon: TrendingDown },
    { id: "faturat", label: t("Faturat", "Invoices"), icon: FileText },
    { id: "raportet", label: t("Raportet", "Reports"), icon: BarChart3 },
  ];

  // ── Fetch ──────────────────────────────────────────
  useEffect(() => {
    (async () => {
      try {
        const [ovRes, quRes, exRes, invRes, repRes] = await Promise.all([
          api.get("/finance/overview"),
          api.get("/finance/quotas"),
          api.get("/finance/expenses"),
          api.get("/finance/invoices"),
          api.get("/finance/reports"),
        ]);
        setOverview(ovRes.data);
        setQuotasData(quRes.data);
        setExpensesData(exRes.data);
        setInvoicesData(invRes.data);
        setReportsData(repRes.data);
      } catch { /* empty */ }
      finally { setLoading(false); }
    })();
  }, []);

  const filteredQuotas = quotasData.quotas.filter(q => {
    if (qTeam && q.team !== qTeam) return false;
    if (qStatus && q.status !== qStatus) return false;
    return true;
  });

  const filteredExpenses = expensesData.expenses.filter(e => {
    if (expCat && e.cat !== expCat) return false;
    return true;
  });

  const filteredInvoices = invoicesData.invoices.filter(f => {
    if (invStatus && f.status !== invStatus) return false;
    return true;
  });

  const teams = [...new Set(quotasData.quotas.map(q => q.team))];

  // ── Actions ────────────────────────────────────────
  const addQuota = async () => {
    if (!qPlayer) { showToast("Zgjidh lojtarin!"); return; }
    try {
      await api.post("/finance/quotas", { player: qPlayer, amount: parseFloat(qAmount) });
      const newQ: Quota = { player: qPlayer, team: "Ekipi i Parë", amount: parseFloat(qAmount), due: qDue || "30 Prill", status: "Papaguar", paid: "—" };
      setQuotasData(prev => ({ ...prev, quotas: [newQ, ...prev.quotas] }));
      setShowQuotaModal(false);
      showToast(`Kuota për ${qPlayer} u shtua!`);
    } catch { showToast("Ndodhi një gabim."); }
  };

  const markPaid = async (player: string) => {
    try {
      await api.post(`/finance/quotas/${encodeURIComponent(player)}/paid`);
      setQuotasData(prev => ({
        ...prev,
        quotas: prev.quotas.map(q => q.player === player ? { ...q, status: "Paguar", paid: "Sot" } : q),
      }));
      showToast(`${player} u shënua si e paguar!`);
    } catch { showToast("Ndodhi një gabim."); }
  };

  const addExpense = async () => {
    if (!shDesc.trim() || !shAmount) { showToast("Plotëso fushat e detyrueshme!"); return; }
    try {
      await api.post("/finance/expenses", { desc: shDesc, amount: parseFloat(shAmount), cat: shCat });
      const newE: Expense = { desc: shDesc, cat: shCat, amount: parseFloat(shAmount), date: shDate || "Sot", approved_by: "Pending", status: "Pending" };
      setExpensesData(prev => ({ ...prev, expenses: [newE, ...prev.expenses] }));
      setShowExpModal(false); setShDesc(""); setShAmount(""); setShCat("Paga"); setShDate(""); setShNote("");
      showToast("Shpenzimi u shtua dhe pret aprovimin!");
    } catch { showToast("Ndodhi një gabim."); }
  };

  const addInvoice = async () => {
    if (!ftClient.trim() || !ftAmount) { showToast("Plotëso fushat e detyrueshme!"); return; }
    try {
      await api.post("/finance/invoices", { client: ftClient, amount: parseFloat(ftAmount), desc: ftDesc });
      const nr = `F-2025-00${invoicesData.invoices.length + 1}`;
      const newF: Invoice = { nr, client: ftClient, amount: parseFloat(ftAmount), date: "Sot", due: ftDue || "30 Prill 2025", status: "E papaguar" };
      setInvoicesData(prev => ({ ...prev, invoices: [newF, ...prev.invoices] }));
      setShowInvModal(false); setFtClient(""); setFtAmount(""); setFtDue(""); setFtDesc("");
      showToast(`Fatura ${nr} u krijua dhe u dërgua me email!`);
    } catch { showToast("Ndodhi një gabim."); }
  };

  const sendReminders = async () => {
    try {
      await api.post("/finance/send-reminders");
      showToast("Kujtesa u dërgua tek lojtarët me pagesa të vonuara!");
    } catch { showToast("Ndodhi një gabim."); }
  };

  // ── Render helpers ────────────────────────────────────
  const renderPie = (data: { label: string; pct: number; color: string }[]) => {
    const total = data.reduce((s, d) => s + d.pct, 0);
    let cumulative = 0;
    const segments = data.map(d => {
      const start = cumulative;
      cumulative += (d.pct / total) * 100;
      return { ...d, start, end: cumulative };
    });
    return (
      <div className="flex items-center gap-3">
        <svg width="100" height="100" viewBox="0 0 100 100">
          {segments.map((s, i) => {
            const r = 40;
            const cx = 50, cy = 50;
            const a1 = (s.start / 100) * 360 - 90;
            const a2 = (s.end / 100) * 360 - 90;
            const x1 = cx + r * Math.cos((a1 * Math.PI) / 180);
            const y1 = cy + r * Math.sin((a1 * Math.PI) / 180);
            const x2 = cx + r * Math.cos((a2 * Math.PI) / 180);
            const y2 = cy + r * Math.sin((a2 * Math.PI) / 180);
            const largeArc = s.end - s.start > 50 ? 1 : 0;
            const path = `M ${cx} ${cy} L ${x1} ${y1} A ${r} ${r} 0 ${largeArc} 1 ${x2} ${y2} Z`;
            return <path key={i} d={path} fill={s.color} />;
          })}
          <circle cx={50} cy={50} r="22" fill="white" />
        </svg>
        <div className="flex flex-col gap-1">
          {data.map(d => (
            <div key={d.label} className="flex items-center gap-1.5 text-[10px] text-[#6b6b6b]">
              <span className="w-2 h-2 rounded-sm" style={{ background: d.color }} />
              {d.label} {d.pct}%
            </div>
          ))}
        </div>
      </div>
    );
  };

  return (
    <div className="flex gap-3.5 min-h-[calc(100vh-130px)]">
      {/* Sidebar */}
      <aside className="hidden sm:flex flex-col w-[170px] bg-white border border-[#e5e5e5] rounded-xl p-2 gap-0.5 flex-shrink-0 h-fit shadow-sm">
        <div className="px-2 py-1.5 border-b border-[#e5e5e5] mb-1">
          <div className="text-[12px] font-bold text-[#1a1a1a]">FC Prishtina</div>
          <div className="text-[10px] text-[#9a9a9a]">Moduli: Financat</div>
        </div>
        <div className="text-[9px] font-bold text-[#9a9a9a] uppercase tracking-wider px-2 pt-1 pb-0.5">Nënmodulet</div>
        {navItems.map(item => {
          const Icon = item.icon;
          return (
            <button key={item.id} onClick={() => setSubPage(item.id)}
              className={`flex items-center gap-2 px-2.5 py-1.5 rounded-lg w-full text-left transition-all duration-150 ${
                subPage === item.id ? "bg-[#1a9e5c12] text-[#1a9e5c] font-bold" : "text-[#6b6b6b] hover:bg-[#f5f5f4]"
              }`}
            >
              <Icon className="w-3 h-3 flex-shrink-0 opacity-55" />
              <span className="text-[11.5px]">{item.label}</span>
            </button>
          );
        })}
      </aside>

      {/* Main */}
      <div className="flex-1 min-w-0 space-y-3">
        {/* Mobile nav */}
        <div className="flex sm:hidden gap-1 overflow-x-auto pb-1">
          {navItems.map(item => (
            <button key={item.id} onClick={() => setSubPage(item.id)}
              className={`px-2 py-1 rounded-lg text-[11px] font-bold whitespace-nowrap ${
                subPage === item.id ? "bg-[#1a9e5c18] text-[#1a9e5c]" : "bg-white text-[#6b6b6b] border border-[#e5e5e5]"
              }`}
            >
              {item.label}
            </button>
          ))}
        </div>

        {/* ── PASQYRA ────────────────────────────── */}
        {subPage === "pasqyra" && (
          <div className="space-y-3">
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Pasqyra financiare", "Financial Overview")}</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">{t("FC Prishtina")} · {t("Mars 2025")}</div>
              </div>
              <select className="px-2 py-1.5 rounded-lg border border-[#d0d0d0] bg-white text-[12px] text-[#1a1a1a]" onChange={e => showToast(`Duke ngarkuar të dhënat për: ${e.target.value}`)}>
                <option>Mars 2025</option><option>Shkurt 2025</option><option>Janar 2025</option><option>Sezoni 2024/25</option>
              </select>
            </div>

            <div className="grid grid-cols-2 md:grid-cols-4 gap-2.5">
              <StatCard label={t("Të ardhura", "Income")} value={`${overview?.income.toLocaleString() || 0}€`} color="#1a9e5c" delta={overview?.income_change} />
              <StatCard label={t("Shpenzime", "Expenses")} value={`${overview?.expenses.toLocaleString() || 0}€`} color="#e24b4a" delta={overview?.expense_change} />
              <StatCard label={t("Bilanci", "Balance")} value={`+${(overview?.balance || 0).toLocaleString()}€`} color="#1a9e5c" delta={t("Fitim", "Profit")} />
              <StatCard label={t("Kuota të vonuara", "Overdue Quotas")} value={String(overview?.overdue_count || 0)} color="#e24b4a" delta={t("lojtarë", "players")} />
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-3">
              <div className="bg-white border border-[#e5e5e5] rounded-xl shadow-sm">
                <div className="flex items-center justify-between px-3.5 py-2.5 border-b border-[#e5e5e5]">
                  <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Të ardhura vs Shpenzime", "Income vs Expenses")}</span>
                  <span className="text-[11px] text-[#9a9a9a]">{t("6 muajt e fundit", "Last 6 months")}</span>
                </div>
                <div className="p-3.5">
                  <div className="flex gap-3 mb-2.5 text-[10px] text-[#6b6b6b]">
                    <span className="flex items-center gap-1"><span className="w-2.5 h-2.5 rounded-sm bg-[#1a9e5c]" />{t("Të ardhura", "Income")}</span>
                    <span className="flex items-center gap-1"><span className="w-2.5 h-2.5 rounded-sm bg-[#e24b4a]" />{t("Shpenzime", "Expenses")}</span>
                  </div>
                  <div className="flex items-end gap-2" style={{ height: 140 }}>
                    {[2100, 2300, 1800, 2400, 2540, 2840].map((v, i) => {
                      const maxVal = 2840;
                      const h1 = (v / maxVal) * 120;
                      const h2 = ([1500, 1600, 1200, 1700, 1410, 1340][i] / maxVal) * 120;
                      return (
                        <div key={i} className="flex-1 flex flex-col items-center gap-0.5 justify-end">
                          <div className="w-full rounded-t-sm" style={{ height: h2, background: "#e24b4a44", border: "1px solid #e24b4a" }} />
                          <div className="w-full rounded-t-sm" style={{ height: h1, background: "#1a9e5c44", border: "1px solid #1a9e5c" }} />
                          <span className="text-[9px] text-[#9a9a9a]">{["Tet","Nen","Dhj","Jan","Shk","Mar"][i]}</span>
                        </div>
                      );
                    })}
                  </div>
                </div>
              </div>

              <div className="flex flex-col gap-3">
                <div className="bg-white border border-[#e5e5e5] rounded-xl p-3.5 shadow-sm">
                  <div className="text-[12px] font-bold text-[#1a1a1a] mb-2">{t("Shpërndarja e shpenzimeve", "Expense Distribution")}</div>
                  {overview && renderPie(overview.expense_distribution)}
                </div>

                <div className="bg-white border border-[#e5e5e5] rounded-xl p-3.5 shadow-sm">
                  <div className="flex items-center justify-between mb-2">
                    <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Kuotat e vonuara", "Overdue Quotas")}</span>
                    <button onClick={sendReminders} className="px-2 py-1 rounded-lg text-[10px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">
                      <Send className="w-3 h-3 inline mr-0.5" />{t("Dërgo kujtesa", "Send Reminders")}
                    </button>
                  </div>
                  <div className="space-y-1.5">
                    {(overview?.overdue_players || []).map(p => (
                      <div key={p.name} className="flex items-center justify-between text-[12px]">
                        <span className="font-medium text-[#1a1a1a]">{p.name}</span>
                        <span className="font-bold text-[#e24b4a]">{p.amount}€</span>
                      </div>
                    ))}
                    {(!overview?.overdue_players || overview.overdue_players.length === 0) && (
                      <div className="text-[12px] text-[#9a9a9a] text-center py-2">{t("Nuk ka kuota të vonuara.", "No overdue quotas.")}</div>
                    )}
                  </div>
                </div>
              </div>
            </div>
          </div>
        )}

        {/* ── KUOTAT ──────────────────────────────── */}
        {subPage === "kuotat" && (
          <div className="space-y-3">
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Kuotat e anëtarësisë", "Membership Quotas")}</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">{t("Menaxhimi i pagesave të lojtarëve", "Player payment management")}</div>
              </div>
              <div className="flex gap-2">
                <select value={qTeam} onChange={e => setQTeam(e.target.value)} className="px-2 py-1.5 rounded-lg border border-[#d0d0d0] bg-white text-[12px] text-[#1a1a1a]">
                  <option value="">{t("Të gjitha ekipet", "All teams")}</option>
                  {teams.map(t => <option key={t} value={t}>{t}</option>)}
                </select>
                <select value={qStatus} onChange={e => setQStatus(e.target.value)} className="px-2 py-1.5 rounded-lg border border-[#d0d0d0] bg-white text-[12px] text-[#1a1a1a]">
                  <option value="">{t("Të gjitha statuset", "All statuses")}</option>
                  <option>{t("Paguar", "Paid")}</option><option>{t("Vonuar", "Overdue")}</option><option>{t("Papaguar", "Unpaid")}</option>
                </select>
              </div>
            </div>

            <div className="grid grid-cols-3 gap-2.5">
              <StatCard label={t("Kuota të mbledhura", "Collected Quotas")} value={`${quotasData.collected.toLocaleString()}€`} color="#1a9e5c" delta={t("70% e totalit", "70% of total")} />
              <StatCard label={t("Kuota të vonuara", "Overdue Quotas")} value={`${quotasData.overdue_total}€`} color="#e24b4a" delta={t("4 lojtarë", "4 players")} />
              <StatCard label={t("Kuota të papaguara", "Unpaid Quotas")} value={`${quotasData.unpaid_total}€`} color="#f5a623" delta={t("3 lojtarë", "3 players")} />
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              <div className="flex items-center justify-between px-3.5 py-2.5 border-b border-[#e5e5e5]">
                <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Lista e kuotave", "Quota List")} — {t("Mars 2025")}</span>
                <button onClick={() => setShowQuotaModal(true)} className="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">
                  <Plus className="w-3 h-3 inline mr-0.5" />{t("Shto kuotë", "Add Quota")}
                </button>
              </div>
              <div className="overflow-x-auto">
                <table className="w-full">
                  <thead>
                    <tr className="text-[10px] text-[#9a9a9a] uppercase tracking-wider border-b border-[#e5e5e5]">
                      <th className="text-left py-2 px-3 font-medium">{t("Lojtari", "Player")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Ekipi", "Team")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Shuma", "Amount")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Afati", "Due Date")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Statusi", "Status")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Data pagesës", "Payment Date")}</th>
                      <th className="text-left py-2 px-3 font-medium"></th>
                    </tr>
                  </thead>
                  <tbody>
                    {filteredQuotas.length === 0 ? (
                      <tr><td colSpan={7} className="py-4 text-center text-[12px] text-[#9a9a9a]">{t("Nuk ka kuota.", "No quotas.")}</td></tr>
                    ) : (
                      filteredQuotas.map((q, i) => (
                        <tr key={i} className="border-b border-[#e5e5e5] last:border-none hover:bg-[#f5f5f4]">
                          <td className="py-2 px-3 text-[12px] font-medium text-[#1a1a1a]">{q.player}</td>
                          <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{q.team}</td>
                          <td className="py-2 px-3 text-[12px] font-bold text-[#1a1a1a]">{q.amount}€</td>
                          <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{q.due}</td>
                          <td className="py-2 px-3"><Pill variant={q.status === "Paguar" ? "g" : q.status === "Vonuar" ? "r" : "y"}>{q.status}</Pill></td>
                          <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{q.paid}</td>
                          <td className="py-2 px-3">
                            {q.status !== "Paguar" && (
                              <button onClick={() => markPaid(q.player)} className="px-2 py-0.5 rounded-lg text-[10px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">
                                {t("Shëno paguar", "Mark Paid")}
                              </button>
                            )}
                          </td>
                        </tr>
                      ))
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        )}

        {/* ── SHPENZIMET ──────────────────────────── */}
        {subPage === "shpenzimet" && (
          <div className="space-y-3">
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Shpenzimet", "Expenses")}</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">{t("Menaxhimi i shpenzimeve të klubit", "Club expense management")}</div>
              </div>
              <button onClick={() => setShowExpModal(true)} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88 whitespace-nowrap">
                <Plus className="w-3 h-3 inline mr-1" />{t("Shto shpenzim", "Add Expense")}
              </button>
            </div>

            <div className="grid grid-cols-2 md:grid-cols-4 gap-2.5">
              <StatCard label={t("Gjithsej Mars", "Total March")} value={`${expensesData.total.toLocaleString()}€`} color="#e24b4a" />
              <StatCard label={t("Paga stafi", "Staff Salaries")} value={`${expensesData.salaries}€`} delta={`${Math.round((expensesData.salaries / (expensesData.total || 1)) * 100)}%`} />
              <StatCard label={t("Pajisje", "Equipment")} value={`${expensesData.equipment}€`} delta={`${Math.round((expensesData.equipment / (expensesData.total || 1)) * 100)}%`} />
              <StatCard label={t("Të tjera", "Other")} value={`${expensesData.other}€`} delta={`${Math.round((expensesData.other / (expensesData.total || 1)) * 100)}%`} />
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              <div className="flex items-center justify-between px-3.5 py-2.5 border-b border-[#e5e5e5]">
                <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Historia e shpenzimeve", "Expense History")}</span>
                <select value={expCat} onChange={e => setExpCat(e.target.value)} className="px-2 py-1 rounded-lg border border-[#d0d0d0] bg-white text-[11px] text-[#1a1a1a]">
                  <option value="">{t("Të gjitha kategoritë", "All categories")}</option>
                  <option>Paga</option><option>Pajisjet</option><option>Udhëtimi</option><option>Mirëmbajtja</option><option>Tjetër</option>
                </select>
              </div>
              <div className="overflow-x-auto">
                <table className="w-full">
                  <thead>
                    <tr className="text-[10px] text-[#9a9a9a] uppercase tracking-wider border-b border-[#e5e5e5]">
                      <th className="text-left py-2 px-3 font-medium">{t("Përshkrimi", "Description")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Kategoria", "Category")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Shuma", "Amount")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Data", "Date")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Aprovuar nga", "Approved By")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Statusi", "Status")}</th>
                    </tr>
                  </thead>
                  <tbody>
                    {filteredExpenses.length === 0 ? (
                      <tr><td colSpan={6} className="py-4 text-center text-[12px] text-[#9a9a9a]">{t("Nuk ka shpenzime.", "No expenses.")}</td></tr>
                    ) : (
                      filteredExpenses.map((e, i) => {
                        const catStyle: Record<string, string> = { Paga: "b", Pajisjet: "y", Udhëtimi: "gr", Mirëmbajtja: "gr", Tjetër: "gr" };
                        return (
                          <tr key={i} className="border-b border-[#e5e5e5] last:border-none hover:bg-[#f5f5f4]">
                            <td className="py-2 px-3 text-[12px] font-medium text-[#1a1a1a]">{e.desc}</td>
                            <td className="py-2 px-3"><Pill variant={catStyle[e.cat] || "gr"}>{e.cat}</Pill></td>
                            <td className="py-2 px-3 text-[12px] font-bold text-[#e24b4a]">{e.amount}€</td>
                            <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{e.date}</td>
                            <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{e.approved_by}</td>
                            <td className="py-2 px-3"><Pill variant={e.status === "Aprovuar" ? "g" : "y"}>{e.status}</Pill></td>
                          </tr>
                        );
                      })
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        )}

        {/* ── FATURAT ──────────────────────────────── */}
        {subPage === "faturat" && (
          <div className="space-y-3">
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Faturat", "Invoices")}</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">{t("Faturat zyrtare të klubit", "Official club invoices")}</div>
              </div>
              <button onClick={() => setShowInvModal(true)} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88 whitespace-nowrap">
                <Plus className="w-3 h-3 inline mr-1" />{t("Krijo faturë", "Create Invoice")}
              </button>
            </div>

            <div className="grid grid-cols-3 gap-2.5">
              <StatCard label={t("Faturat aktive", "Active Invoices")} value={String(invoicesData.active)} />
              <StatCard label={t("Të paguara", "Paid")} value={String(invoicesData.paid)} color="#1a9e5c" />
              <StatCard label={t("Të vonuara", "Overdue")} value={String(invoicesData.overdue)} color="#e24b4a" />
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              <div className="flex items-center justify-between px-3.5 py-2.5 border-b border-[#e5e5e5]">
                <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Lista e faturave", "Invoice List")}</span>
                <select value={invStatus} onChange={e => setInvStatus(e.target.value)} className="px-2 py-1 rounded-lg border border-[#d0d0d0] bg-white text-[11px] text-[#1a1a1a]">
                  <option value="">{t("Të gjitha", "All")}</option>
                  <option>{t("E paguar", "Paid")}</option><option>{t("E papaguar", "Unpaid")}</option><option>{t("E vonuar", "Overdue")}</option>
                </select>
              </div>
              <div className="overflow-x-auto">
                <table className="w-full">
                  <thead>
                    <tr className="text-[10px] text-[#9a9a9a] uppercase tracking-wider border-b border-[#e5e5e5]">
                      <th className="text-left py-2 px-3 font-medium">{t("Nr. Faturës", "Invoice No.")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Klienti", "Client")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Shuma", "Amount")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Data", "Date")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Afati", "Due Date")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Statusi", "Status")}</th>
                      <th className="text-left py-2 px-3 font-medium"></th>
                    </tr>
                  </thead>
                  <tbody>
                    {filteredInvoices.length === 0 ? (
                      <tr><td colSpan={7} className="py-4 text-center text-[12px] text-[#9a9a9a]">{t("Nuk ka fatura.", "No invoices.")}</td></tr>
                    ) : (
                      filteredInvoices.map(f => (
                        <tr key={f.nr} className="border-b border-[#e5e5e5] last:border-none hover:bg-[#f5f5f4]">
                          <td className="py-2 px-3 text-[12px] font-medium text-[#1a1a1a]">{f.nr}</td>
                          <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{f.client}</td>
                          <td className="py-2 px-3 text-[12px] font-bold text-[#1a1a1a]">{f.amount}€</td>
                          <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{f.date}</td>
                          <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{f.due}</td>
                          <td className="py-2 px-3"><Pill variant={f.status === "E paguar" ? "g" : f.status === "E vonuar" ? "r" : "y"}>{f.status}</Pill></td>
                          <td className="py-2 px-3">
                            <div className="flex gap-1">
                              <button onClick={() => showToast(t("Duke shkarkuar faturën...", "Downloading invoice..."))} className="px-2 py-0.5 rounded-lg text-[10px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">{t("PDF")}</button>
                              <button onClick={() => showToast(t("Fatura u dërgua me email!", "Invoice sent by email!"))} className="px-2 py-0.5 rounded-lg text-[10px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]"><Mail className="w-3 h-3" /></button>
                            </div>
                          </td>
                        </tr>
                      ))
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        )}

        {/* ── RAPORTET ────────────────────────────── */}
        {subPage === "raportet" && (
          <div className="space-y-3">
            <div>
              <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Raportet financiare", "Financial Reports")}</div>
              <div className="text-[11px] text-[#9a9a9a] mt-0.5">{t("Analizë e plotë financiare", "Full financial analysis")}</div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-3">
              <div className="bg-white border border-[#e5e5e5] rounded-xl p-3.5 shadow-sm">
                <div className="text-[12px] font-bold text-[#1a1a1a] mb-3 border-b border-[#e5e5e5] pb-2">{t("Raporti mujor", "Monthly Report")}</div>
                <div className="mb-2">
                  <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Muaji", "Month")}</label>
                  <select className="w-full px-2 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px]">
                    <option>Mars 2025</option><option>Shkurt 2025</option><option>Janar 2025</option>
                  </select>
                </div>
                <div className="bg-[#f5f5f4] rounded-lg p-2.5 mb-3 space-y-1.5">
                  <div className="flex justify-between text-[12px] border-b border-[#e5e5e5] pb-1">
                    <span className="text-[#6b6b6b]">{t("Të ardhura", "Income")}</span>
                    <span className="font-bold text-[#1a9e5c]">{reportsData.monthly.income.toLocaleString()}€</span>
                  </div>
                  <div className="flex justify-between text-[12px] border-b border-[#e5e5e5] pb-1">
                    <span className="text-[#6b6b6b]">{t("Shpenzime", "Expenses")}</span>
                    <span className="font-bold text-[#e24b4a]">{reportsData.monthly.expenses.toLocaleString()}€</span>
                  </div>
                  <div className="flex justify-between text-[12px]">
                    <span className="text-[#6b6b6b]">{t("Bilanci neto", "Net Balance")}</span>
                    <span className="font-bold text-[#1a9e5c]">+{reportsData.monthly.balance.toLocaleString()}€</span>
                  </div>
                </div>
                <div className="flex gap-2">
                  <button onClick={() => showToast(t("Raporti Mujor u eksportua si PDF!", "Monthly Report exported as PDF!"))} className="flex-1 px-3 py-1.5 rounded-lg text-[11px] font-bold bg-[#1a9e5c] text-white hover:opacity-88"><Download className="w-3 h-3 inline mr-1" />{t("PDF")}</button>
                  <button onClick={() => showToast(t("Raporti Mujor u eksportua si Excel!", "Monthly Report exported as Excel!"))} className="flex-1 px-3 py-1.5 rounded-lg text-[11px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]"><Download className="w-3 h-3 inline mr-1" />{t("Excel")}</button>
                </div>
              </div>

              <div className="bg-white border border-[#e5e5e5] rounded-xl p-3.5 shadow-sm">
                <div className="text-[12px] font-bold text-[#1a1a1a] mb-3 border-b border-[#e5e5e5] pb-2">{t("Raporti i sezonit", "Season Report")}</div>
                <div className="mb-2">
                  <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Sezoni", "Season")}</label>
                  <select className="w-full px-2 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px]">
                    <option>Sezoni 2024/25</option><option>Sezoni 2023/24</option>
                  </select>
                </div>
                <div className="bg-[#f5f5f4] rounded-lg p-2.5 mb-3 space-y-1.5">
                  <div className="flex justify-between text-[12px] border-b border-[#e5e5e5] pb-1">
                    <span className="text-[#6b6b6b]">{t("Të ardhura totale", "Total Income")}</span>
                    <span className="font-bold text-[#1a9e5c]">{reportsData.season.total_income.toLocaleString()}€</span>
                  </div>
                  <div className="flex justify-between text-[12px] border-b border-[#e5e5e5] pb-1">
                    <span className="text-[#6b6b6b]">{t("Shpenzime totale", "Total Expenses")}</span>
                    <span className="font-bold text-[#e24b4a]">{reportsData.season.total_expenses.toLocaleString()}€</span>
                  </div>
                  <div className="flex justify-between text-[12px] border-b border-[#e5e5e5] pb-1">
                    <span className="text-[#6b6b6b]">{t("Kuota të mbledhura", "Collected Quotas")}</span>
                    <span className="font-bold">{reportsData.season.collected_quotas.toLocaleString()}€</span>
                  </div>
                  <div className="flex justify-between text-[12px]">
                    <span className="text-[#6b6b6b]">{t("Bilanci neto", "Net Balance")}</span>
                    <span className="font-bold text-[#1a9e5c]">+{reportsData.season.net_balance.toLocaleString()}€</span>
                  </div>
                </div>
                <div className="flex gap-2">
                  <button onClick={() => showToast(t("Raporti i Sezonit u eksportua si PDF!", "Season Report exported as PDF!"))} className="flex-1 px-3 py-1.5 rounded-lg text-[11px] font-bold bg-[#1a9e5c] text-white hover:opacity-88"><Download className="w-3 h-3 inline mr-1" />{t("PDF")}</button>
                  <button onClick={() => showToast(t("Raporti i Sezonit u eksportua si Excel!", "Season Report exported as Excel!"))} className="flex-1 px-3 py-1.5 rounded-lg text-[11px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]"><Download className="w-3 h-3 inline mr-1" />{t("Excel")}</button>
                </div>
              </div>
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl shadow-sm">
              <div className="px-3.5 py-2.5 border-b border-[#e5e5e5]">
                <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Trendet mujore", "Monthly Trends")} — {t("Sezoni 2024/25", "Season 2024/25")}</span>
              </div>
              <div className="p-3.5">
                <div className="flex gap-3 mb-2.5 text-[10px] text-[#6b6b6b]">
                  <span className="flex items-center gap-1"><span className="w-2.5 h-2.5 rounded-sm bg-[#1a9e5c]" />{t("Të ardhura", "Income")}</span>
                  <span className="flex items-center gap-1"><span className="w-2.5 h-2.5 rounded-sm bg-[#e24b4a]" />{t("Shpenzime", "Expenses")}</span>
                </div>
                <div className="flex items-end gap-2" style={{ height: 160 }}>
                  {reportsData.trends.income.map((v, i) => {
                    const maxVal = Math.max(...reportsData.trends.income, ...reportsData.trends.expenses, 1);
                    const h1 = (v / maxVal) * 140;
                    const h2 = ((reportsData.trends.expenses[i] || 0) / maxVal) * 140;
                    return (
                      <div key={i} className="flex-1 flex flex-col items-center gap-0.5 justify-end">
                        <div className="w-full rounded-t-sm" style={{ height: h2, background: "#e24b4a44", border: "1px solid #e24b4a" }} />
                        <div className="w-full rounded-t-sm" style={{ height: h1, background: "#1a9e5c44", border: "1px solid #1a9e5c" }} />
                        <span className="text-[9px] text-[#9a9a9a]">{["Sht","Tet","Nen","Dhj","Jan","Shk","Mar"][i]}</span>
                      </div>
                    );
                  })}
                </div>
              </div>
            </div>
          </div>
        )}

      </div>

      {/* ── Quota modal ──────────────────────────── */}
      {showQuotaModal && (
        <div className="fixed inset-0 bg-black/45 flex items-center justify-center z-50" onClick={e => { if (e.target === e.currentTarget) setShowQuotaModal(false); }}>
          <div className="bg-white rounded-xl border border-[#d0d0d0] p-5 w-[380px] shadow-xl">
            <h3 className="text-[14px] font-bold mb-4 text-[#1a1a1a]">{t("Shto kuotë të re", "Add New Quota")}</h3>
            <div className="space-y-2.5">
              <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Lojtari", "Player")} *</label>
                <select value={qPlayer} onChange={e => setQPlayer(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option value="">-- {t("Zgjidh lojtarin", "Select player")} --</option>
                  {quotasData.quotas.map(q => <option key={q.player} value={q.player}>{q.player}</option>)}
                </select>
              </div>
              <div className="grid grid-cols-2 gap-2.5">
                <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Shuma (€)", "Amount (€)")} *</label>
                  <input value={qAmount} onChange={e => setQAmount(e.target.value)} type="number" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" />
                </div>
                <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Afati i pagesës", "Payment Due Date")}</label>
                  <input value={qDue} onChange={e => setQDue(e.target.value)} type="date" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" />
                </div>
              </div>
            </div>
            <div className="flex gap-2 justify-end mt-4">
              <button onClick={() => setShowQuotaModal(false)} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">{t("Anulo", "Cancel")}</button>
              <button onClick={addQuota} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">{t("Shto kuotën", "Add Quota")}</button>
            </div>
          </div>
        </div>
      )}

      {/* ── Expense modal ────────────────────────── */}
      {showExpModal && (
        <div className="fixed inset-0 bg-black/45 flex items-center justify-center z-50" onClick={e => { if (e.target === e.currentTarget) setShowExpModal(false); }}>
          <div className="bg-white rounded-xl border border-[#d0d0d0] p-5 w-[380px] shadow-xl">
            <h3 className="text-[14px] font-bold mb-4 text-[#1a1a1a]">{t("Shto shpenzim të ri", "Add New Expense")}</h3>
            <div className="space-y-2.5">
              <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Përshkrimi", "Description")} *</label>
                <input value={shDesc} onChange={e => setShDesc(e.target.value)} placeholder={t("p.sh. Blerje topaësh", "e.g. Buying balls")} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" />
              </div>
              <div className="grid grid-cols-2 gap-2.5">
                <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Shuma (€)", "Amount (€)")} *</label>
                  <input value={shAmount} onChange={e => setShAmount(e.target.value)} type="number" placeholder="150" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" />
                </div>
                <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Data", "Date")}</label>
                  <input value={shDate} onChange={e => setShDate(e.target.value)} type="date" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" />
                </div>
              </div>
              <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Kategoria", "Category")} *</label>
                <select value={shCat} onChange={e => setShCat(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option>{t("Paga", "Salary")}</option><option>{t("Pajisjet", "Equipment")}</option><option>{t("Udhëtimi", "Travel")}</option><option>{t("Mirëmbajtja", "Maintenance")}</option><option>{t("Tjetër", "Other")}</option>
                </select>
              </div>
              <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Shënime", "Notes")}</label>
                <textarea value={shNote} onChange={e => setShNote(e.target.value)} placeholder={t("Opsional...", "Optional...")} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] resize-vertical min-h-[50px]" />
              </div>
            </div>
            <div className="flex gap-2 justify-end mt-4">
              <button onClick={() => setShowExpModal(false)} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">{t("Anulo", "Cancel")}</button>
              <button onClick={addExpense} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">{t("Shto shpenzimin", "Add Expense")}</button>
            </div>
          </div>
        </div>
      )}

      {/* ── Invoice modal ────────────────────────── */}
      {showInvModal && (
        <div className="fixed inset-0 bg-black/45 flex items-center justify-center z-50" onClick={e => { if (e.target === e.currentTarget) setShowInvModal(false); }}>
          <div className="bg-white rounded-xl border border-[#d0d0d0] p-5 w-[380px] shadow-xl">
            <h3 className="text-[14px] font-bold mb-4 text-[#1a1a1a]">{t("Krijo faturë të re", "Create New Invoice")}</h3>
            <div className="space-y-2.5">
              <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Klienti / Destinatari", "Client / Recipient")} *</label>
                <input value={ftClient} onChange={e => setFtClient(e.target.value)} placeholder={t("p.sh. Bashkia e Prishtinës", "e.g. Municipality of Pristina")} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" />
              </div>
              <div className="grid grid-cols-2 gap-2.5">
                <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Shuma (€)", "Amount (€)")} *</label>
                  <input value={ftAmount} onChange={e => setFtAmount(e.target.value)} type="number" placeholder="500" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" />
                </div>
                <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Afati i pagesës", "Payment Due Date")}</label>
                  <input value={ftDue} onChange={e => setFtDue(e.target.value)} type="date" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" />
                </div>
              </div>
              <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Përshkrimi i shërbimit", "Service Description")}</label>
                <textarea value={ftDesc} onChange={e => setFtDesc(e.target.value)} placeholder={t("Shërbime sportive...", "Sports services...")} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] resize-vertical min-h-[50px]" />
              </div>
              <label className="flex items-center gap-2 text-[12px] text-[#6b6b6b] cursor-pointer">
                <input type="checkbox" defaultChecked className="accent-[#1a9e5c]" /> {t("Dërgo faturën me email pas krijimit", "Send invoice by email after creation")}
              </label>
            </div>
            <div className="flex gap-2 justify-end mt-4">
              <button onClick={() => setShowInvModal(false)} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">{t("Anulo", "Cancel")}</button>
              <button onClick={addInvoice} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">{t("Krijo faturën", "Create Invoice")}</button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
