import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";
import { useAuth } from "@/hooks/useAuth";
import {
  LayoutGrid, Building2, Users, Shirt, UserCheck, Wallet,
  MessageSquare, FileText, Settings, Bell, CreditCard, Globe,
  Plus, Download, Calendar,
} from "lucide-react";
import { useLanguage } from "@/i18n/LanguageContext";
import { dt } from "@/i18n/dashboardTranslations";
import api from "@/lib/api";
import DashboardUsers from "./DashboardUsers";
import DashboardTeams from "./DashboardTeams";
import DashboardPlayers from "./DashboardPlayers";
import DashboardFinancat from "./DashboardFinancat";
import DashboardKlubi from "./DashboardKlubi";
import DashboardKomunikimet from "./DashboardKomunikimet";
import DashboardRaportet from "./DashboardRaportet";
import DashboardCilesimet from "./DashboardCilesimet";
import DashboardAbonimi from "./DashboardAbonimi";

// ── Types ──────────────────────────────────────────────
type PageId =
  | "dashboard" | "klubi" | "perdoruesit" | "ekipet"
  | "lojtaret" | "financat" | "abonimi" | "komunikimet" | "raportet" | "cilesimet";

type ModalId =
  | "modal-user" | "modal-ekip" | "modal-export"
  | "modal-sezon" | "modal-notif" | "modal-profile";

interface DashboardData {
  stats: {
    active_players: number;
    total_teams: number;
    monthly_revenue: number;
    total_users: number;
    pending_users: number;
    pending_registrations: number;
  };
  user: {
    name: string;
    role: string;
    club: string;
    league: string;
    plan: string;
    season: string;
  };
  teams: { name: string; player_count: number; fill_pct: number }[];
  activities: { text: string; time: string; color: string }[];
  pending_approvals: { name: string; sub: string; initials: string; color: string }[];
  finances: { collected: number; expenses: number; overdue_count: number; balance: number };
  season: { name: string; status: string; matches_played: number; matches_total: number; federation: string };
}

// ── Theme palette ──────────────────────────────────────
const colors = {
  green: "#1a9e5c", greenL: "#e8f7f0", greenD: "#0d5c36",
  red: "#e24b4a", yellow: "#f5a623", blue: "#185fa5",
  txt: "#1a1a1a", txt2: "#6b6b6b", txt3: "#9a9a9a",
  bg2: "#f5f5f4", bg3: "#eeede8", border: "#e5e5e5", border2: "#d0d0d0",
};

// ── Default fallback data ─────────────────────────────
const fallback: DashboardData = {
  stats: {
    active_players: 0, total_teams: 0, monthly_revenue: 0,
    total_users: 0, pending_users: 0, pending_registrations: 0,
  },
  user: { name: "Agron", role: "Administrator", club: "FC Prishtina", league: "Superliga e Kosovës", plan: "Pro", season: "2024/25" },
  teams: [
    { name: "Ekipi i Parë", player_count: 24, fill_pct: 96 },
    { name: "U-21", player_count: 18, fill_pct: 72 },
    { name: "U-17", player_count: 16, fill_pct: 64 },
    { name: "U-15", player_count: 14, fill_pct: 56 },
    { name: "U-13", player_count: 12, fill_pct: 48 },
  ],
  activities: [
    { text: "Lojtari <b>B. Morina</b> u regjistrua në U-17", time: "5 min", color: colors.green },
    { text: "Pagesa <b>30€</b> konfirmuar nga M. Berisha", time: "22 min", color: colors.blue },
    { text: "Trajneri <b>R. Hyseni</b> ndryshoi formacionin e U-21", time: "1 orë", color: colors.yellow },
    { text: "Llogaria e <b>D. Gashi</b> u bllokua automatikisht", time: "2 orë", color: colors.red },
    { text: "Sezoni i ri <b>2024/25</b> u aktivizua", time: "1 ditë", color: colors.green },
    { text: "4 lojtarë u transferuan nga U-17 → U-21", time: "2 ditë", color: colors.blue },
  ],
  pending_approvals: [
    { name: "Ardi Krasniqi", sub: "Lojtar i ri · U-17", initials: "AK", color: colors.green },
    { name: "Besim Haliti", sub: "Prind · U-15", initials: "BH", color: colors.blue },
    { name: "Egzon Morina", sub: "Lojtar i ri · Ekipi i Parë", initials: "EM", color: "#ba7517" },
  ],
  finances: { collected: 2100, expenses: 1340, overdue_count: 4, balance: 760 },
  season: { name: "2024/25", status: "Aktiv", matches_played: 18, matches_total: 30, federation: "FFK" },
};

// ── Nav items ──────────────────────────────────────────
interface NavItem {
  id: PageId;
  label: string;
  icon: React.ElementType;
  section: "main" | "management" | "finance" | "system";
  badge?: string;
  badgeStyle?: string;
}

const navItems: NavItem[] = [
  { id: "dashboard", label: "Pasqyra", icon: LayoutGrid, section: "main" },
  { id: "klubi", label: "Klubi", icon: Building2, section: "management" },
  {
    id: "perdoruesit", label: "Përdoruesit", icon: Users, section: "management",
    badge: "3", badgeStyle: "bg-[#e24b4a] text-white",
  },
  { id: "ekipet", label: "Ekipet", icon: Shirt, section: "management" },
  { id: "lojtaret", label: "Lojtarët", icon: UserCheck, section: "management" },
  { id: "financat", label: "Financat", icon: Wallet, section: "finance" },
  {
    id: "komunikimet", label: "Komunikimet", icon: MessageSquare, section: "finance",
    badge: "5", badgeStyle: "bg-[#185fa5] text-white",
  },
  { id: "raportet", label: "Raportet", icon: FileText, section: "finance" },
  { id: "cilesimet", label: "Cilësimet", icon: Settings, section: "system" },
];

// Sidebar-only items (not in top nav)
const sidebarOnlyItems: NavItem[] = [
  { id: "abonimi", label: "Abonimi", icon: CreditCard, section: "finance" },
];

const sectionLabelKey: Record<string, keyof typeof dt.sections> = {
  main: "main",
  management: "management",
  finance: "finance",
  system: "system",
};

// Top nav tabs (excludes sidebar-only items like abonimi)
const topNavTabs: PageId[] = [
  "dashboard", "klubi", "perdoruesit", "ekipet", "lojtaret",
  "financat", "komunikimet", "raportet", "cilesimet",
];

// ── Component ──────────────────────────────────────────
export default function Dashboard() {
  const navigate = useNavigate();
  const { user: authUser, logout } = useAuth();
  const { lang, setLang, t } = useLanguage();
  const [activeTab, setActiveTab] = useState<PageId>("dashboard");
  const [toast, setToast] = useState<string | null>(null);
  const [approved, setApproved] = useState<Set<number>>(new Set());
  const [data, setData] = useState<DashboardData>(fallback);
  const [loading, setLoading] = useState(true);
  const [modals, setModals] = useState<Record<ModalId, boolean>>({
    "modal-user": false, "modal-ekip": false, "modal-export": false,
    "modal-sezon": false, "modal-notif": false, "modal-profile": false,
  });

  // ── Fetch dashboard data ─────────────────────────────
  useEffect(() => {
    (async () => {
      try {
        const res = await api.get("/dashboard/stats");
        setData(res.data);
      } catch {
        // use fallback
      } finally {
        setLoading(false);
      }
    })();
  }, []);

  // ── Subscription check ───────────────────────────────
  useEffect(() => {
    (async () => {
      try {
        const token = localStorage.getItem("auth_token");
        if (!token) { navigate("/login"); return; }
        const res = await fetch("/api/subscription", {
          headers: { Authorization: `Bearer ${token}` },
        });
        const sub = await res.json();
        if (!sub.subscribed) {
          const paymentPending = localStorage.getItem("payment_pending");
          if (!paymentPending) navigate("/setup/payment");
        } else {
          localStorage.removeItem("payment_pending");
        }
      } catch { /* ignore */ }
    })();
  }, [navigate]);

  // ── Helpers ──────────────────────────────────────────
  const openModal = (id: ModalId) => setModals((s) => ({ ...s, [id]: true }));
  const closeModal = (id: ModalId) => setModals((s) => ({ ...s, [id]: false }));

  const showToast = (msg: string) => {
    setToast(msg);
    setTimeout(() => setToast(null), 2500);
  };

  const handleNav = (id: PageId) => setActiveTab(id);

  const handleLogout = () => {
    logout();
    navigate("/");
  };

  const approveUser = (idx: number, name: string) => {
    setApproved((s) => new Set(s).add(idx));
    showToast(t(`${name} u aprovua me sukses!`, `${name} approved successfully!`));
  };

  const initials = (authUser?.name || data.user.name)
    .split(" ")
    .map((w) => w[0])
    .join("")
    .toUpperCase()
    .slice(0, 2);

  // ── Sub-components ───────────────────────────────────
  const Pill = ({ variant = "g", children }: { variant?: string; children: React.ReactNode }) => {
    const styles: Record<string, string> = {
      g: "bg-[#e8f7f0] text-[#0d5c36]",
      r: "bg-[#fce8e8] text-[#a32d2d]",
      y: "bg-[#fff3e0] text-[#854f0b]",
      b: "bg-[#e6f1fb] text-[#185fa5]",
      gr: "bg-[#eeede8] text-[#6b6b6b]",
    };
    return (
      <span className={`inline-block rounded-full text-[10px] font-bold px-2 py-0.5 ${styles[variant] || styles.g}`}>
        {children}
      </span>
    );
  };

  const Modal = ({ id, title, children }: { id: ModalId; title: string; children: React.ReactNode }) => {
    if (!modals[id]) return null;
    return (
      <div
        className="fixed inset-0 bg-black/45 flex items-center justify-center z-50"
        onClick={(e) => { if (e.target === e.currentTarget) closeModal(id); }}
      >
        <div className="bg-white rounded-xl border border-[#d0d0d0] p-5 w-[420px] max-h-[90vh] overflow-y-auto shadow-xl">
          <h3 className="text-[14px] font-bold mb-4 text-[#1a1a1a]">{title}</h3>
          {children}
        </div>
      </div>
    );
  };

  const Field = ({ label, children }: { label: string; children: React.ReactNode }) => (
    <div className="mb-2.5">
      <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{label}</label>
      {children}
    </div>
  );

  const stat = data.stats;
  const duser = data.user;

  // ── Render sidebar nav items ─────────────────────────
  const renderSidebarNav = () => (
    <aside className="hidden md:flex flex-col w-[170px] bg-white border-r border-[#e5e5e5] p-3 gap-0.5 sticky top-[46px] h-[calc(100vh-46px)] overflow-y-auto flex-shrink-0">
      <div className="pb-3 px-2 border-b border-[#e5e5e5] mb-1.5">
        <div className="flex items-center gap-2">
          <div className="w-[34px] h-[34px] rounded-lg bg-[#1a9e5c18] border border-[#1a9e5c33] flex items-center justify-center text-[11px] font-bold text-[#1a9e5c] flex-shrink-0">
            FC
          </div>
          <div>
            <div className="text-[13px] font-bold text-[#1a1a1a]">{duser.club}</div>
            <div className="text-[10px] text-[#9a9a9a] mt-px">{duser.season} · {t("Aktiv", "Active")}</div>
          </div>
        </div>
      </div>

      {(["main", "management", "finance", "system"] as const).map((section) => {
        const items = [...navItems, ...sidebarOnlyItems].filter((n) => n.section === section);
        if (!items.length) return null;
        return (
          <div key={section}>
            {sectionLabelKey[section] && (
              <div className="text-[9px] font-bold text-[#9a9a9a] uppercase tracking-wider px-2 pt-1.5 pb-0.5">
                {t(dt.sections[sectionLabelKey[section]].sq, dt.sections[sectionLabelKey[section]].en)}
              </div>
            )}
            {items.map((item) => {
              const Icon = item.icon;
              const isActive = activeTab === item.id;
              return (
                <button
                  key={item.id}
                  onClick={() => handleNav(item.id)}
                  className={`flex items-center gap-2 px-2.5 py-1.5 rounded-lg w-full text-left transition-all duration-150 ${
                    isActive
                      ? "bg-[#1a9e5c12] text-[#1a9e5c] font-bold"
                      : "text-[#6b6b6b] hover:bg-[#f5f5f4]"
                  }`}
                >
                  <Icon className="w-3.5 h-3.5 flex-shrink-0 opacity-55" />
                  <span className="text-[12px]">{t(dt.nav[item.id]?.sq || item.label, dt.nav[item.id]?.en || item.label)}</span>
                  {item.badge && (
                    <span className={`ml-auto text-[9px] rounded-full px-1.5 py-0.5 font-bold ${item.badgeStyle}`}>
                      {item.badge}
                    </span>
                  )}
                </button>
              );
            })}
          </div>
        );
      })}

      {/* Plan badge */}
      <div className="mt-auto pt-3 px-2 flex flex-col gap-1.5">
        <span className="inline-block rounded-full text-[10px] font-bold px-2.5 py-0.5 bg-[#e8f7f0] text-[#0d5c36]">
          {t(dt.nav.planBadge.sq.replace("{plan}", duser.plan), dt.nav.planBadge.en.replace("{plan}", duser.plan))}
        </span>
        {/* Sidebar language toggle */}
        <button
          onClick={() => setLang(lang === "sq" ? "en" : "sq")}
          className="flex items-center justify-center gap-1 rounded-lg text-[10px] font-bold px-2.5 py-1 bg-[#f5f5f4] text-[#6b6b6b] hover:bg-[#eeede8] transition-colors"
        >
          <Globe className="w-3 h-3" />
          {lang === "sq" ? "ENGLISH" : "SHQIP"}
        </button>
      </div>
    </aside>
  );

  // ── Render ───────────────────────────────────────────
  return (
    <div className="min-h-screen bg-[#f5f5f4] text-[#1a1a1a] text-[13px] relative">
      {/* ── Top Nav ──────────────────────────────────── */}
      <header className="sticky top-0 z-40 bg-white border-b border-[#e5e5e5] h-[46px] flex items-center px-3.5 gap-1.5 shadow-sm">
        <div className="flex items-center gap-1.5 mr-1 flex-shrink-0">
          <div className="w-6 h-6 bg-[#1a9e5c] rounded-[5px] flex items-center justify-center flex-shrink-0">
            <svg viewBox="0 0 13 13" fill="none" className="w-3.5 h-3.5">
              <circle cx="6.5" cy="6.5" r="5.5" fill="white" fillOpacity=".2" />
              <circle cx="6.5" cy="6.5" r="2.8" fill="white" fillOpacity=".9" />
            </svg>
          </div>
          <span className="text-[15px] font-bold text-[#1a1a1a]">GoalHub</span>
        </div>

        <div className="h-5 w-px bg-[#d0d0d0] mx-1" />

        <div className="flex items-center gap-0.5 overflow-x-auto">
          {topNavTabs.map((id) => {
            const item = navItems.find((n) => n.id === id)!;
            const isActive = activeTab === id;
            return (
              <button
                key={id}
                onClick={() => handleNav(id)}
                className={`px-2.5 py-1 rounded-lg text-[11.5px] font-bold whitespace-nowrap transition-all duration-150 ${
                  isActive
                    ? "bg-[#1a9e5c15] text-[#1a9e5c]"
                    : "text-[#6b6b6b] hover:bg-[#f5f5f4]"
                }`}
              >
                {t(dt.nav[item.id]?.sq || item.label, dt.nav[item.id]?.en || item.label)}
              </button>
            );
          })}
        </div>

        <div className="ml-auto flex items-center gap-2 flex-shrink-0">
          <button
            onClick={() => setLang(lang === "sq" ? "en" : "sq")}
            className="w-7 h-7 rounded-lg bg-[#f5f5f4] border border-[#e5e5e5] flex items-center justify-center cursor-pointer hover:bg-[#eeede8] transition-colors text-[11px] font-bold text-[#6b6b6b] gap-1"
          >
            <Globe className="w-3.5 h-3.5" />
            <span className="hidden sm:inline">{lang.toUpperCase()}</span>
          </button>
          <button
            onClick={() => openModal("modal-notif")}
            className="w-7 h-7 rounded-lg bg-[#f5f5f4] border border-[#e5e5e5] flex items-center justify-center relative cursor-pointer hover:bg-[#eeede8] transition-colors"
          >
            <Bell className="w-3.5 h-3.5 text-[#6b6b6b]" />
            <span className="absolute -top-1 -right-1 w-3.5 h-3.5 bg-[#e24b4a] rounded-full text-[7px] text-white font-bold flex items-center justify-center border-2 border-white">
              {stat.pending_registrations || 5}
            </span>
          </button>
          <button
            onClick={() => openModal("modal-profile")}
            className="w-7 h-7 rounded-full bg-[#1a9e5c22] text-[#1a9e5c] text-[10px] font-bold flex items-center justify-center border-[1.5px] border-[#1a9e5c44] cursor-pointer hover:opacity-85 transition-opacity flex-shrink-0"
          >
            {initials}
          </button>
        </div>
      </header>

      {/* ── Layout ───────────────────────────────────── */}
      <div className="flex min-h-[calc(100vh-46px)]">
        {/* Sidebar — only for dashboard page; modules handle their own sidebar */}
        {activeTab === "dashboard" && renderSidebarNav()}

        {/* Content area */}
        <main className={`flex-1 min-w-0 ${activeTab === "dashboard" ? "p-4 flex flex-col gap-3" : ""}`}>
          {/* Quick mobile nav */}
          {activeTab !== "dashboard" && (
            <div className="flex md:hidden gap-1 overflow-x-auto pb-1 px-4 pt-4">
              {topNavTabs.map((id) => {
                const item = navItems.find((n) => n.id === id);
                if (!item) return null;
                const isActive = activeTab === id;
                return (
                  <button
                    key={id}
                    onClick={() => handleNav(id)}
                    className={`px-2 py-1 rounded-lg text-[11px] font-bold whitespace-nowrap ${
                      isActive
                        ? "bg-[#1a9e5c18] text-[#1a9e5c]"
                        : "text-[#6b6b6b] bg-white border border-[#e5e5e5]"
                    }`}
                  >
                    {t(dt.nav[item.id]?.sq || item.label, dt.nav[item.id]?.en || item.label)}
                  </button>
                );
              })}
            </div>
          )}

          {/* ── DASHBOARD PAGE ──────────────────────── */}
          {activeTab === "dashboard" && (
            <>
              {/* Page header */}
              <div className="flex items-start justify-between gap-3 flex-wrap">
                <div>
                  <div className="text-[17px] font-bold text-[#1a1a1a]">
                    {loading
                      ? t(dt.loading.sq, dt.loading.en)
                      : t(dt.welcome.sq.replace("{name}", authUser?.name || duser.name), dt.welcome.en.replace("{name}", authUser?.name || duser.name))}
                  </div>
                  <div className="text-[11px] text-[#9a9a9a] mt-0.5">
                    {duser.club} · {duser.role} · {lang === "sq" ? `Sezoni ${duser.season}` : `Season ${duser.season}`}
                  </div>
                </div>
                <div className="flex gap-2">
                  <button
                    onClick={() => openModal("modal-export")}
                    className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4] transition-colors whitespace-nowrap"
                  >
                    <Download className="w-3 h-3 inline mr-1" />
                    {t(dt.export.sq, dt.export.en)}
                  </button>
                  <button
                    onClick={() => openModal("modal-user")}
                    className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-85 transition-opacity whitespace-nowrap"
                  >
                    <Plus className="w-3 h-3 inline mr-1" />
                    {t(dt.addUser.sq, dt.addUser.en)}
                  </button>
                </div>
              </div>

              {/* Pending registrations alert */}
              {stat.pending_registrations > 0 && (
                <div className="flex items-center gap-2 px-3 py-2 rounded-lg bg-[#fff3e0] border border-[#f5a62344] text-[12px] text-[#854f0b]">
                  <div className="w-1.5 h-1.5 rounded-full bg-[#f5a623] flex-shrink-0" />
                  {lang === "sq"
                    ? `${stat.pending_registrations} kërkesa regjistrimi të reja presin aprovimin — `
                    : `${stat.pending_registrations} new registration requests pending approval — `}
                  <button
                    onClick={() => handleNav("perdoruesit")}
                    className="font-bold underline cursor-pointer"
                  >
                    {t("shiko tani", "view now")}
                  </button>
                </div>
              )}

              {/* Stats cards */}
              <div className="grid grid-cols-2 md:grid-cols-4 gap-2.5">
                {[
                  { labelKey: "activePlayers" as const, value: String(stat.active_players), delta: t("Në sistem", "In system"), deltaStyle: "text-[#9a9a9a]" },
                  { labelKey: "totalTeams" as const, value: String(stat.total_teams), delta: data.teams.map(t => t.name.split(" ")[0]).join(" · ").slice(0, 30) || t("0 ekipe", "0 teams"), deltaStyle: "text-[#9a9a9a]" },
                  { labelKey: "monthlyRevenue" as const, value: `${stat.monthly_revenue.toLocaleString()}€`, delta: `${data.finances.collected.toLocaleString()}€ ${t("të mbledhura", "collected")}`, deltaStyle: "text-[#1a9e5c]" },
                  { labelKey: "totalUsers" as const, value: String(stat.total_users), delta: `${stat.pending_users} ${t("presin aprovim", "awaiting approval")}`, deltaStyle: stat.pending_users > 0 ? "text-[#f5a623]" : "text-[#9a9a9a]" },
                ].map((s) => (
                  <div key={s.labelKey} className="bg-[#f5f5f4] rounded-lg p-3 cursor-pointer hover:opacity-85 transition-opacity">
                    <div className="text-[10px] text-[#9a9a9a] uppercase tracking-wider font-semibold mb-1">{t(dt.stats[s.labelKey].sq, dt.stats[s.labelKey].en)}</div>
                    <div className="text-[22px] font-bold text-[#1a1a1a] leading-none">{s.value}</div>
                    <div className={`text-[10px] mt-0.5 ${s.deltaStyle}`}>{s.delta}</div>
                  </div>
                ))}
              </div>

              {/* Two-column layout */}
              <div className="grid grid-cols-1 lg:grid-cols-2 gap-3">
                {/* Activity feed */}
                <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
                  <div className="flex items-center justify-between px-3.5 py-2.5 border-b border-[#e5e5e5]">
                    <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Aktiviteti i fundit", "Recent Activity")}</span>
                    <button className="text-[11px] px-2 py-0.5 rounded-lg bg-white text-[#6b6b6b] border border-[#d0d0d0] font-medium hover:bg-[#f5f5f4] transition-colors">
                      {t("Shiko gjithë logjet", "View all logs")}
                    </button>
                  </div>
                  <div className="p-3">
                    {data.activities.map((act, i) => (
                      <div
                        key={i}
                        className="flex gap-2.5 py-1.5 border-b border-[#e5e5e5] last:border-none items-start"
                      >
                        <div className="w-[7px] h-[7px] rounded-full mt-1 flex-shrink-0" style={{ background: act.color }} />
                        <div className="flex-1 text-[12px] text-[#6b6b6b] leading-relaxed" dangerouslySetInnerHTML={{ __html: act.text }} />
                        <span className="text-[10px] text-[#9a9a9a] whitespace-nowrap flex-shrink-0">{act.time}</span>
                      </div>
                    ))}
                  </div>
                </div>

                {/* Right column */}
                <div className="flex flex-col gap-3">
                  {/* Pending approvals */}
                  <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
                    <div className="flex items-center justify-between px-3.5 py-2.5 border-b border-[#e5e5e5]">
                      <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Kërkesa që presin", "Pending Requests")}</span>
                      <Pill variant="y">{data.pending_approvals.length} {t("të reja", "new")}</Pill>
                    </div>
                    <div className="p-3">
                      {data.pending_approvals.map((pu, i) => (
                        <div key={i} className="flex items-center gap-2 py-1.5 border-b border-[#e5e5e5] last:border-none">
                          <div
                            className="w-7 h-7 rounded-full text-[10px] font-bold flex items-center justify-center flex-shrink-0"
                            style={{ background: `${pu.color}22`, color: pu.color }}
                          >
                            {pu.initials}
                          </div>
                          <div className="flex-1 min-w-0">
                            <div className="text-[12px] font-bold text-[#1a1a1a]">{pu.name}</div>
                            <div className="text-[10px] text-[#9a9a9a]">{pu.sub}</div>
                          </div>
                          {approved.has(i) ? (
                            <span className="text-[10px] font-bold text-[#1a9e5c]">{t("Aprovuar", "Approved")}</span>
                          ) : (
                            <button
                              onClick={() => approveUser(i, pu.name)}
                              className="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-[#1a9e5c] text-white hover:opacity-85 transition-opacity"
                            >
                              {t("Aprovo", "Approve")}
                            </button>
                          )}
                        </div>
                      ))}
                    </div>
                  </div>

                  {/* Team status */}
                  <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
                    <div className="px-3.5 py-2.5 border-b border-[#e5e5e5]">
                      <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Statusi i ekipeve", "Team Status")}</span>
                    </div>
                    <div className="p-3">
                      {data.teams.map((team) => (
                        <div key={team.name} className="flex items-center gap-2 py-1.5 border-b border-[#e5e5e5] last:border-none">
                          <span className="text-[12px] font-bold text-[#1a1a1a] flex-1">{team.name}</span>
                          <span className="text-[11px] text-[#9a9a9a] mr-2">{team.player_count} {t("lojt.", "pl.")}</span>
                          <div className="w-[70px] h-1 rounded-full bg-[#eeede8] flex-shrink-0">
                            <div className="h-1 rounded-full bg-[#1a9e5c]" style={{ width: `${team.fill_pct}%` }} />
                          </div>
                        </div>
                      ))}
                    </div>
                  </div>
                </div>
              </div>

              {/* Three-column bottom */}
              <div className="grid grid-cols-1 md:grid-cols-3 gap-3">
                {/* Finances */}
                <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
                  <div className="px-3.5 py-2.5 border-b border-[#e5e5e5]">
                    <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Financat — Mars", "Finances — March")}</span>
                  </div>
                  <div className="p-3">
                    <div className="flex items-center justify-between py-1.5 border-b border-[#e5e5e5]">
                      <span className="text-[12px] text-[#6b6b6b]">{t("Kuota të mbledhura", "Collected fees")}</span>
                      <span className="text-[12px] font-bold text-[#1a9e5c]">{data.finances.collected.toLocaleString()}€</span>
                    </div>
                    <div className="flex items-center justify-between py-1.5 border-b border-[#e5e5e5]">
                      <span className="text-[12px] text-[#6b6b6b]">{t("Shpenzime", "Expenses")}</span>
                      <span className="text-[12px] font-bold text-[#e24b4a]">{data.finances.expenses.toLocaleString()}€</span>
                    </div>
                    <div className="flex items-center justify-between py-1.5 border-b border-[#e5e5e5]">
                      <span className="text-[12px] text-[#6b6b6b]">{t("Pagesa të vonuara", "Overdue payments")}</span>
                      <Pill variant="r">{data.finances.overdue_count} {t("lojtarë", "players")}</Pill>
                    </div>
                    <div className="flex items-center justify-between pt-1.5">
                      <span className="text-[12px] text-[#6b6b6b]">{t("Bilanci", "Balance")}</span>
                      <span className="text-[14px] font-bold text-[#1a9e5c]">+{data.finances.balance.toLocaleString()}€</span>
                    </div>
                  </div>
                </div>

                {/* Season */}
                <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
                  <div className="px-3.5 py-2.5 border-b border-[#e5e5e5]">
                    <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Sezoni aktual", "Current Season")}</span>
                  </div>
                  <div className="p-3">
                    <div className="flex items-center justify-between py-1.5 border-b border-[#e5e5e5]">
                      <span className="text-[12px] text-[#6b6b6b]">{t("Sezoni", "Season")}</span>
                      <span className="text-[12px] font-bold text-[#1a1a1a]">{data.season.name}</span>
                    </div>
                    <div className="flex items-center justify-between py-1.5 border-b border-[#e5e5e5]">
                      <span className="text-[12px] text-[#6b6b6b]">{t("Statusi", "Status")}</span>
                      <Pill variant={data.season.status === "Aktiv" ? "g" : "y"}>{data.season.status}</Pill>
                    </div>
                    <div className="flex items-center justify-between py-1.5 border-b border-[#e5e5e5]">
                      <span className="text-[12px] text-[#6b6b6b]">{t("Ndeshje të luajtura", "Matches played")}</span>
                      <span className="text-[12px] font-bold text-[#1a1a1a]">{data.season.matches_played} / {data.season.matches_total}</span>
                    </div>
                    <div className="flex items-center justify-between pt-1.5">
                      <span className="text-[12px] text-[#6b6b6b]">{t("Federata", "Federation")}</span>
                      <span className="text-[11px] font-bold text-[#1a1a1a]">{data.season.federation}</span>
                    </div>
                  </div>
                </div>

                {/* Quick actions */}
                <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
                  <div className="px-3.5 py-2.5 border-b border-[#e5e5e5]">
                    <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Veprime të shpejta", "Quick Actions")}</span>
                  </div>
                  <div className="p-3 flex flex-col gap-1.5">
                    <button onClick={() => openModal("modal-user")} className="w-full text-left px-2.5 py-1.5 rounded-lg bg-[#1a9e5c] text-white text-[12px] font-bold hover:opacity-85 transition-opacity">
                      <Plus className="w-3 h-3 inline mr-1.5" />{t("Shto përdorues të ri", "Add new user")}
                    </button>
                    <button onClick={() => openModal("modal-ekip")} className="w-full text-left px-2.5 py-1.5 rounded-lg bg-white text-[#6b6b6b] border border-[#d0d0d0] text-[12px] font-bold hover:bg-[#f5f5f4] transition-colors">
                      <Plus className="w-3 h-3 inline mr-1.5" />{t("Krijo ekip të ri", "Create new team")}
                    </button>
                    <button onClick={() => openModal("modal-export")} className="w-full text-left px-2.5 py-1.5 rounded-lg bg-white text-[#6b6b6b] border border-[#d0d0d0] text-[12px] font-bold hover:bg-[#f5f5f4] transition-colors">
                      <Download className="w-3 h-3 inline mr-1.5" />{t("Eksporto raportin mujor", "Export monthly report")}
                    </button>
                    <button onClick={() => openModal("modal-sezon")} className="w-full text-left px-2.5 py-1.5 rounded-lg bg-white text-[#6b6b6b] border border-[#d0d0d0] text-[12px] font-bold hover:bg-[#f5f5f4] transition-colors">
                      <Calendar className="w-3 h-3 inline mr-1.5" />{t("Hap sezon të ri", "Open new season")}
                    </button>
                  </div>
                </div>
              </div>
            </>
          )}

          {/* ── PËRDORUESIT MODULE ──────────────────── */}
          {activeTab === "perdoruesit" && (
            <DashboardUsers showToast={showToast} />
          )}

          {/* ── EKIPET MODULE ────────────────────────── */}
          {activeTab === "ekipet" && (
            <DashboardTeams showToast={showToast} />
          )}

          {/* ── LOJTARET MODULE ──────────────────────── */}
          {activeTab === "lojtaret" && (
            <DashboardPlayers showToast={showToast} />
          )}
          {/* ── FINANCAT MODULE ──────────────────────── */}
          {activeTab === "financat" && (
            <DashboardFinancat showToast={showToast} />
          )}
          {/* ── ABONIMI MODULE ────────────────────────── */}
          {activeTab === "abonimi" && (
            <DashboardAbonimi showToast={showToast} />
          )}
          {/* ── KLUBI MODULE ─────────────────────────── */}
          {activeTab === "klubi" && (
            <DashboardKlubi showToast={showToast} />
          )}
          {/* ── KOMUNIKIMET MODULE ────────────────────── */}
          {activeTab === "komunikimet" && (
            <DashboardKomunikimet showToast={showToast} />
          )}
          {/* ── RAPORTET MODULE ────────────────────────── */}
          {activeTab === "raportet" && (
            <DashboardRaportet showToast={showToast} />
          )}
          {/* ── CILESIMET MODULE ─────────────────────────── */}
          {activeTab === "cilesimet" && (
            <DashboardCilesimet showToast={showToast} />
          )}
        </main>
      </div>

      {/* ── TOAST ─────────────────────────────────────── */}
      {toast && (
        <div className="fixed bottom-5 left-1/2 -translate-x-1/2 bg-[#1a1a1a] text-white text-[12px] px-4 py-2 rounded-lg z-50 shadow-lg whitespace-nowrap">
          {toast}
        </div>
      )}

      {/* ── MODALS ────────────────────────────────────── */}

      <Modal id="modal-user" title="Shto përdorues të ri">
        <Field label="Emri i plotë">
          <input id="u-name" type="text" placeholder="p.sh. Arben Gashi"
            className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white" />
        </Field>
        <Field label="Email">
          <input id="u-email" type="email" placeholder="arben@fcprishtina.com"
            className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white" />
        </Field>
        <Field label="Roli">
          <select className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
            <option>Trajner kryesor</option><option>Asistent trajner</option>
            <option>Lojtar</option><option>Prind / Kujdestar</option>
            <option>Menaxher financiar</option><option>Mjek i klubit</option>
          </select>
        </Field>
        <Field label="Ekipi">
          <select className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
            <option>Ekipi i Parë</option><option>U-21</option><option>U-17</option><option>U-15</option><option>U-13</option>
          </select>
        </Field>
        <div className="flex gap-2 justify-end mt-4">
          <button onClick={() => closeModal("modal-user")} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">Anulo</button>
          <button onClick={() => {
            const name = (document.getElementById("u-name") as HTMLInputElement)?.value || "Përdoruesi i ri";
            const role = (document.getElementById("u-role") as HTMLSelectElement)?.value || "";
            closeModal("modal-user");
            showToast(`Ftesa u dërgua te ${name} (${role})`);
            const ni = document.getElementById("u-name") as HTMLInputElement;
            const ei = document.getElementById("u-email") as HTMLInputElement;
            if (ni) ni.value = ""; if (ei) ei.value = "";
          }} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">Dërgo ftesë</button>
        </div>
      </Modal>

      <Modal id="modal-ekip" title="Krijo ekip të ri">
        <Field label="Emri i ekipit">
          <input type="text" placeholder="p.sh. U-11"
            className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white" />
        </Field>
        <Field label="Kategoria e moshës">
          <select className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
            <option>U-11</option><option>U-9</option><option>Femrat</option><option>Veteranët</option><option>Tjetër</option>
          </select>
        </Field>
        <Field label="Trajneri kryesor">
          <select className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
            <option>-- Zgjidh trajnerin --</option><option>R. Hyseni</option><option>B. Berisha</option><option>A. Morina</option>
          </select>
        </Field>
        <div className="flex gap-2 justify-end mt-4">
          <button onClick={() => closeModal("modal-ekip")} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">Anulo</button>
          <button onClick={() => { closeModal("modal-ekip"); showToast("Ekipi u krijua me sukses!"); }} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">Krijo ekipin</button>
        </div>
      </Modal>

      <Modal id="modal-export" title="Eksporto raportin">
        <Field label="Lloji i raportit">
          <select className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
            <option>Raporti mujor i plotë</option><option>Statistikat e lojtarëve</option><option>Raporti financiar</option><option>Prezenca</option><option>Aktiviteti i platformës</option>
          </select>
        </Field>
        <Field label="Periudha">
          <select className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
            <option>Mars 2025</option><option>Shkurt 2025</option><option>Janar 2025</option><option>Sezoni 2024/25</option>
          </select>
        </Field>
        <Field label="Formati">
          <select className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
            <option>PDF</option><option>Excel (.xlsx)</option><option>CSV</option>
          </select>
        </Field>
        <div className="flex gap-2 justify-end mt-4">
          <button onClick={() => closeModal("modal-export")} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">Anulo</button>
          <button onClick={() => { closeModal("modal-export"); showToast("Raporti u eksportua!"); }} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">Eksporto</button>
        </div>
      </Modal>

      <Modal id="modal-sezon" title="Hap sezon të ri">
        <div className="bg-[#fff3e0] border border-[#f5a62344] rounded-lg p-2.5 text-[11px] text-[#854f0b] mb-3">
          Sezoni aktual 2024/25 do të mbetet aktiv derisa ta mbyllni manualisht.
        </div>
        <Field label="Emri i sezonit">
          <input type="text" placeholder="p.sh. 2025/26"
            className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white" />
        </Field>
        <Field label="Data e fillimit">
          <input type="date"
            className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white" />
        </Field>
        <div className="flex gap-2 justify-end mt-4">
          <button onClick={() => closeModal("modal-sezon")} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">Anulo</button>
          <button onClick={() => { closeModal("modal-sezon"); showToast("Sezoni i ri u krijua!"); }} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">Krijo sezonin</button>
        </div>
      </Modal>

      <Modal id="modal-notif" title="Njoftimet">
        {[
          { text: "3 kërkesa regjistrimi presin aprovimin", time: "Tani", dot: colors.red },
          { text: "4 lojtarë kanë pagesa të vonuara", time: "1 orë", dot: colors.yellow },
          { text: "Kontrata e D. Hyseni skadon pas 30 ditësh", time: "Dje", dot: colors.green },
          { text: "Backup automatik u kompletua me sukses", time: "2 ditë", dot: colors.blue },
        ].map((n, i) => (
          <div key={i} className="flex gap-2.5 py-2 border-b border-[#e5e5e5] last:border-none items-start">
            <div className="w-[7px] h-[7px] rounded-full mt-1 flex-shrink-0" style={{ background: n.dot }} />
            <div className="flex-1 text-[12px] text-[#6b6b6b]">{n.text}</div>
            <span className="text-[10px] text-[#9a9a9a] whitespace-nowrap">{n.time}</span>
          </div>
        ))}
        <div className="flex gap-2 justify-end mt-4">
          <button onClick={() => closeModal("modal-notif")} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">Mbyll</button>
        </div>
      </Modal>

      <Modal id="modal-profile" title="Profili im">
        <div className="flex items-center gap-2.5 mb-3.5">
          <div className="w-11 h-11 rounded-full bg-[#1a9e5c22] text-[#1a9e5c] text-[16px] font-bold flex items-center justify-center border-2 border-[#1a9e5c44] flex-shrink-0">{initials}</div>
          <div>
            <div className="text-[14px] font-bold text-[#1a1a1a]">{authUser?.name || duser.name}</div>
            <div className="text-[11px] text-[#9a9a9a]">{duser.role} · {duser.club}</div>
          </div>
        </div>
        <div className="flex flex-col gap-1.5 mb-3.5">
          <button onClick={() => closeModal("modal-profile")} className="w-full text-left px-2.5 py-1.5 rounded-lg bg-white text-[#6b6b6b] border border-[#d0d0d0] text-[12px] font-bold hover:bg-[#f5f5f4]">Edito profilin</button>
          <button onClick={() => closeModal("modal-profile")} className="w-full text-left px-2.5 py-1.5 rounded-lg bg-white text-[#6b6b6b] border border-[#d0d0d0] text-[12px] font-bold hover:bg-[#f5f5f4]">Ndrysho fjalëkalimin</button>
          <button onClick={() => { closeModal("modal-profile"); showToast("U çkyçët me sukses!"); handleLogout(); }} className="w-full text-left px-2.5 py-1.5 rounded-lg bg-white text-[#a32d2d] border border-[#e24b4a44] text-[12px] font-bold hover:bg-[#fce8e8]">Çkyçu</button>
        </div>
      </Modal>
    </div>
  );
}
