import { useEffect, useState } from "react";
import {
  Search, X, Check, Filter, Download, UserPlus,
  Shield, AlertTriangle, Trash2, Lock, Unlock, RotateCcw,
} from "lucide-react";
import api from "@/lib/api";
import { useLanguage } from "@/i18n/LanguageContext";

// ── Types ──────────────────────────────────────────────
type SubPage = "lista" | "krijo" | "rolet" | "aprovimi" | "statusi" | "loga";

interface MockUser {
  id: number;
  initials: string;
  name: string;
  email: string;
  role: string;
  team: string;
  status: string;
  last_login: string;
}

interface Approval {
  id: number;
  initials: string;
  name: string;
  email: string;
  role: string;
  team: string;
  submitted: string;
}

interface Role {
  role: string;
  count: number;
  access: string;
}

interface LogEntry {
  dot: string;
  user: string;
  action: string;
  time: string;
  type: string;
}

// ── Color helpers ──────────────────────────────────────
const colors = {
  green: "#1a9e5c", blue: "#185fa5", yellow: "#f5a623",
  red: "#e24b4a", purple: "#3c3489",
};

const roleColor = (role: string): string => {
  if (role.includes("Trajner")) return colors.green;
  if (role === "Lojtar") return colors.yellow;
  if (role.includes("Prind")) return colors.blue;
  if (role === "Financier") return colors.purple;
  return "#6b6b6b";
};

const statusPill = (status: string): string => {
  switch (status) {
    case "Aktiv": return "bg-[#e8f7f0] text-[#0d5c36]";
    case "Bllokuar": return "bg-[#fce8e8] text-[#a32d2d]";
    default: return "bg-[#fff3e0] text-[#854f0b]";
  }
};

const rolePillClass = (role: string): string => {
  if (role.includes("Trajner")) return "bg-[#e8f7f0] text-[#0d5c36]";
  if (role === "Lojtar") return "bg-[#fff3e0] text-[#854f0b]";
  if (role.includes("Prind")) return "bg-[#e6f1fb] text-[#185fa5]";
  if (role === "Financier") return "bg-[#eeedfe] text-[#3c3489]";
  return "bg-[#eeede8] text-[#6b6b6b]";
};

// ── Component ──────────────────────────────────────────
interface Props {
  showToast: (msg: string) => void;
  openModal?: (id: string) => void;
}

export default function DashboardUsers({ showToast }: Props) {
  const { t } = useLanguage();
  const [subPage, setSubPage] = useState<SubPage>("lista");

  // Data states
  const [users, setUsers] = useState<MockUser[]>([]);
  const [statsData, setStatsData] = useState({ total: 0, active: 0, blocked: 0, pending: 0 });
  const [approvals, setApprovals] = useState<Approval[]>([]);
  const [roles, setRoles] = useState<Role[]>([]);
  const [logs, setLogs] = useState<LogEntry[]>([]);
  const [loading, setLoading] = useState(true);

  // Filter state
  const [search, setSearch] = useState("");
  const [filRole, setFilRole] = useState("");
  const [filTeam, setFilTeam] = useState("");
  const [filStatus, setFilStatus] = useState("");

  // Form state (create user)
  const [newName, setNewName] = useState("");
  const [newEmail, setNewEmail] = useState("");
  const [newRole, setNewRole] = useState("");
  const [newTeam, setNewTeam] = useState("");

  // Role change state
  const [roleUserId, setRoleUserId] = useState("");
  const [roleNew, setRoleNew] = useState("");

  // Status management
  const [statusSearch, setStatusSearch] = useState("");
  const [currentActionId, setCurrentActionId] = useState<number | null>(null);

  // Log filter
  const [logFilter, setLogFilter] = useState("");

  // ── Data fetching ────────────────────────────────────
  const fetchUsers = async () => {
    try {
      const params: any = {};
      if (search) params.search = search;
      if (filRole) params.role = filRole;
      if (filTeam) params.team = filTeam;
      if (filStatus) params.status = filStatus;
      const res = await api.get("/users", { params });
      setUsers(res.data);
    } catch { setUsers([]); }
  };

  const fetchStats = async () => {
    try {
      const res = await api.get("/users/stats");
      setStatsData(res.data);
    } catch { /* ignore */ }
  };

  const fetchApprovals = async () => {
    try {
      const res = await api.get("/users/approvals");
      setApprovals(res.data);
    } catch { setApprovals([]); }
  };

  const fetchRoles = async () => {
    try {
      const res = await api.get("/users/roles");
      setRoles(res.data);
    } catch { setRoles([]); }
  };

  const fetchLogs = async () => {
    try {
      const params: any = {};
      if (logFilter) params.type = logFilter;
      const res = await api.get("/users/logs", { params });
      setLogs(res.data);
    } catch { setLogs([]); }
  };

  useEffect(() => {
    (async () => {
      setLoading(true);
      await Promise.all([
        fetchUsers(),
        fetchStats(),
        fetchApprovals(),
        fetchRoles(),
        fetchLogs(),
      ]);
      setLoading(false);
    })();
  }, []);

  useEffect(() => { fetchUsers(); }, [search, filRole, filTeam, filStatus]);
  useEffect(() => { fetchLogs(); }, [logFilter]);

  // ── Handlers ─────────────────────────────────────────
  const navigateTo = (page: SubPage) => {
    setSubPage(page);
    if (page === "lista") fetchUsers();
    if (page === "rolet") fetchRoles();
    if (page === "loga") fetchLogs();
    if (page === "aprovimi") fetchApprovals();
  };

  const handleCreateUser = async () => {
    if (!newName || !newEmail || !newRole) {
      showToast("Plotëso fushat e detyrueshme!");
      return;
    }
    try {
      await api.post("/users", { name: newName, email: newEmail, role: newRole, team: newTeam });
      showToast(`Llogaria e ${newName} u krijua. Ftesa u dërgua me email!`);
      setNewName(""); setNewEmail(""); setNewRole(""); setNewTeam("");
      fetchUsers();
      fetchStats();
      navigateTo("lista");
    } catch {
      showToast("Ndodhi një gabim. Provo përsëri.");
    }
  };

  const handleChangeRole = async () => {
    if (!roleUserId || !roleNew) {
      showToast("Zgjidh përdoruesin dhe rolin e ri!");
      return;
    }
    try {
      await api.put(`/users/${roleUserId}/role`, { role: roleNew });
      showToast("Roli u ndryshua me sukses!");
      setRoleUserId(""); setRoleNew("");
      fetchUsers();
      fetchLogs();
      fetchRoles();
    } catch { showToast("Ndodhi një gabim."); }
  };

  const handleApprove = async (id: number, name: string) => {
    try {
      await api.post(`/users/${id}/approve`);
      showToast(`${name} u aprovua! Ftesa u dërgua me email.`);
      fetchApprovals();
      fetchStats();
      fetchLogs();
    } catch { showToast("Ndodhi një gabim."); }
  };

  const handleReject = async (id: number, name: string) => {
    const reason = prompt("Arsyeja e refuzimit:");
    if (!reason) return;
    try {
      await api.post(`/users/${id}/reject`, { reason });
      showToast(`${name} u refuzua. Njoftimi u dërgua me email.`);
      fetchApprovals();
      fetchLogs();
    } catch { showToast("Ndodhi një gabim."); }
  };

  const handleBlockUser = async (id: number, name: string) => {
    const reason = prompt("Arsyeja e bllokimit:");
    if (!reason) return;
    try {
      await api.put(`/users/${id}/status`, { status: "Bllokuar", reason });
      showToast(`Llogaria e ${name} u bllokua.`);
      fetchUsers();
      fetchStats();
      fetchLogs();
    } catch { showToast("Ndodhi një gabim."); }
  };

  const handleUnblockUser = async (id: number, name: string) => {
    try {
      await api.put(`/users/${id}/status`, { status: "Aktiv" });
      showToast(`Llogaria e ${name} u zhbllokua.`);
      fetchUsers();
      fetchStats();
    } catch { showToast("Ndodhi një gabim."); }
  };

  const handleDeleteUser = async (id: number, name: string) => {
    if (!confirm(`A jeni i sigurt që doni të fshini llogarinë e ${name}? Ky veprim është i pakthyeshëm.`)) return;
    try {
      await api.delete(`/users/${id}`);
      showToast(`Llogaria e ${name} u fshi përgjithmonë.`);
      fetchUsers();
      fetchStats();
      fetchLogs();
    } catch { showToast("Ndodhi një gabim."); }
  };

  const handleResetPassword = async (id: number, name: string) => {
    try {
      await api.post(`/users/${id}/reset-password`);
      showToast(`Fjalëkalimi i ri u dërgua me email te ${name}`);
      fetchLogs();
    } catch { showToast("Ndodhi një gabim."); }
  };

  // ── Sub-nav items ────────────────────────────────────
  const subNavItems: { id: SubPage; label: string; icon: React.ElementType; badge?: string }[] = [
    { id: "lista", label: t("Lista e përdoruesve", "User List"), icon: Search },
    { id: "krijo", label: t("Krijo llogari", "Create Account"), icon: UserPlus },
    { id: "rolet", label: t("Menaxhimi i roleve", "Role Management"), icon: Shield },
    { id: "aprovimi", label: t("Aprovimi", "Approval"), icon: Check, badge: String(approvals.length) },
    { id: "statusi", label: t("Statusi i llogarisë", "Account Status"), icon: Lock },
    { id: "loga", label: t("Loga e aktivitetit", "Activity Log"), icon: Filter },
  ];

  const filteredStatusUsers = users.filter(
    (u) =>
      !statusSearch ||
      u.name.toLowerCase().includes(statusSearch.toLowerCase()) ||
      u.email.toLowerCase().includes(statusSearch.toLowerCase()),
  );

  // ── Pill component ───────────────────────────────────
  const Pill = ({ variant = "g", children }: { variant?: string; children: React.ReactNode }) => {
    const styles: Record<string, string> = {
      g: "bg-[#e8f7f0] text-[#0d5c36]",
      r: "bg-[#fce8e8] text-[#a32d2d]",
      y: "bg-[#fff3e0] text-[#854f0b]",
      b: "bg-[#e6f1fb] text-[#185fa5]",
      p: "bg-[#eeedfe] text-[#3c3489]",
      gr: "bg-[#eeede8] text-[#6b6b6b]",
    };
    return (
      <span className={`inline-block rounded-full text-[10px] font-bold px-2 py-0.5 ${styles[variant] || styles.g}`}>
        {children}
      </span>
    );
  };

  return (
    <div className="flex gap-3.5 min-h-[500px]">
      {/* ── Sub-navigation sidebar ───────────────────── */}
      <div className="hidden lg:flex flex-col w-[180px] bg-white border border-[#e5e5e5] rounded-xl p-2.5 gap-0.5 flex-shrink-0 h-fit sticky top-[106px]">
        <div className="text-[9px] font-bold text-[#9a9a9a] uppercase tracking-wider px-2 pt-1 pb-1">
          Nënmodulet
        </div>
        {subNavItems.map((item) => {
          const Icon = item.icon;
          const isActive = subPage === item.id;
          return (
            <button
              key={item.id}
              onClick={() => navigateTo(item.id)}
              className={`flex items-center gap-2 px-2.5 py-1.5 rounded-lg w-full text-left text-[11.5px] transition-all duration-150 ${
                isActive
                  ? "bg-[#1a9e5c12] text-[#1a9e5c] font-bold"
                  : "text-[#6b6b6b] hover:bg-[#f5f5f4]"
              }`}
            >
              <Icon className="w-3 h-3 flex-shrink-0 opacity-55" />
              <span>{item.label}</span>
              {item.badge && (
                <span className="ml-auto bg-[#e24b4a] text-white text-[9px] rounded-full px-1.5 py-0.5 font-bold">
                  {item.badge}
                </span>
              )}
            </button>
          );
        })}

        {/* Quick mobile sub-nav */}
        <div className="lg:hidden flex gap-1 overflow-x-auto mt-2 pb-1">
          {subNavItems.map((item) => {
            const isActive = subPage === item.id;
            return (
              <button
                key={item.id}
                onClick={() => navigateTo(item.id)}
                className={`px-2 py-1 rounded-lg text-[10px] font-bold whitespace-nowrap ${
                  isActive
                    ? "bg-[#1a9e5c18] text-[#1a9e5c]"
                    : "text-[#6b6b6b] bg-white border border-[#e5e5e5]"
                }`}
              >
                {item.label}{item.badge ? ` (${item.badge})` : ""}
              </button>
            );
          })}
        </div>
      </div>

      {/* Mobile sub-nav - outside sidebar */}
      <div className="flex lg:hidden gap-1 overflow-x-auto pb-1 w-full">
        {subNavItems.map((item) => {
          const Icon = item.icon;
          const isActive = subPage === item.id;
          return (
            <button
              key={item.id}
              onClick={() => navigateTo(item.id)}
              className={`flex items-center gap-1 px-2 py-1 rounded-lg text-[10px] font-bold whitespace-nowrap ${
                isActive
                  ? "bg-[#1a9e5c18] text-[#1a9e5c]"
                  : "text-[#6b6b6b] bg-white border border-[#e5e5e5]"
              }`}
            >
              <Icon className="w-3 h-3" />
              {item.label}
              {item.badge ? ` (${item.badge})` : ""}
            </button>
          );
        })}
      </div>

      {/* ── Content ───────────────────────────────────── */}
      <div className="flex-1 min-w-0 flex flex-col gap-3">

        {/* ═══ 1. LISTA E PËRDORUESVE ═══════════════════ */}
        {subPage === "lista" && (
          <>
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[17px] font-bold text-[#1a1a1a]">Lista e përdoruesve</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">{statsData.total} përdorues gjithsej në platformë</div>
              </div>
              <button
                onClick={() => navigateTo("krijo")}
                className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-85 transition-opacity whitespace-nowrap"
              >
                <UserPlus className="w-3 h-3 inline mr-1" />Shto përdorues
              </button>
            </div>

            {/* Stats */}
            <div className="grid grid-cols-2 md:grid-cols-4 gap-2">
              <div className="bg-[#f5f5f4] rounded-lg p-2.5">
                <div className="text-[10px] text-[#9a9a9a] uppercase tracking-wider font-semibold mb-1">{t("Gjithsej", "Total")}</div>
                <div className="text-[22px] font-bold text-[#1a1a1a] leading-none">{statsData.total}</div>
                <div className="text-[10px] text-[#9a9a9a] mt-0.5">të gjitha rolet</div>
              </div>
              <div className="bg-[#f5f5f4] rounded-lg p-2.5">
                <div className="text-[10px] text-[#9a9a9a] uppercase tracking-wider font-semibold mb-1">{t("Aktivë", "Active")}</div>
                <div className="text-[22px] font-bold text-[#1a1a1a] leading-none">{statsData.active}</div>
                <div className="text-[10px] text-[#1a9e5c] mt-0.5">në platformë</div>
              </div>
              <div className="bg-[#f5f5f4] rounded-lg p-2.5">
                <div className="text-[10px] text-[#9a9a9a] uppercase tracking-wider font-semibold mb-1">{t("Bllokuar", "Blocked")}</div>
                <div className="text-[22px] font-bold text-[#1a1a1a] leading-none">{statsData.blocked}</div>
                <div className="text-[10px] text-[#e24b4a] mt-0.5">akses i ndaluar</div>
              </div>
              <div className="bg-[#f5f5f4] rounded-lg p-2.5">
                <div className="text-[10px] text-[#9a9a9a] uppercase tracking-wider font-semibold mb-1">{t("Pret aprovim", "Pending Approval")}</div>
                <div className="text-[22px] font-bold text-[#1a1a1a] leading-none">{statsData.pending}</div>
                <div className="text-[10px] text-[#f5a623] mt-0.5">kërkesa aktive</div>
              </div>
            </div>

            {/* Table */}
            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              {/* Filters */}
              <div className="p-3 border-b border-[#e5e5e5]">
                <div className="flex gap-2 items-center flex-wrap">
                  <div className="relative flex-1 min-w-[140px]">
                    <Search className="absolute left-2.5 top-1/2 -translate-y-1/2 w-3 h-3 text-[#9a9a9a]" />
                    <input
                      type="text"
                      placeholder="Kërko me emër ose email..."
                      value={search}
                      onChange={(e) => setSearch(e.target.value)}
                      className="w-full pl-7 pr-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white"
                    />
                  </div>
                  <select value={filRole} onChange={(e) => setFilRole(e.target.value)}
                    className="px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                    <option value="">Të gjitha rolet</option>
                    <option>Trajner</option><option>Lojtar</option><option>Prind</option><option>Financier</option><option>Mjek</option>
                  </select>
                  <select value={filTeam} onChange={(e) => setFilTeam(e.target.value)}
                    className="px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                    <option value="">Të gjitha ekipet</option>
                    <option>Ekipi i Parë</option><option>U-21</option><option>U-17</option><option>U-15</option><option>U-13</option>
                  </select>
                  <select value={filStatus} onChange={(e) => setFilStatus(e.target.value)}
                    className="px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                    <option value="">Të gjitha statuset</option>
                    <option>Aktiv</option><option>Bllokuar</option><option>Pret aprovim</option>
                  </select>
                  <button onClick={() => { showToast("Lista u eksportua si Excel me " + users.length + " përdorues."); }}
                    className="px-2 py-1.5 rounded-lg text-[11px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4] whitespace-nowrap">
                    <Download className="w-3 h-3 inline mr-1" />Eksporto
                  </button>
                </div>
              </div>

              {/* Table */}
              <div className="overflow-x-auto">
                <table className="w-full border-collapse">
                  <thead>
                    <tr className="text-[10px] text-[#9a9a9a] uppercase tracking-wider font-semibold bg-[#f5f5f4]">
                      <th className="p-2.5 text-left w-8"></th>
                      <th className="p-2.5 text-left">{t("Emri", "Name")}</th>
                      <th className="p-2.5 text-left hidden sm:table-cell">{t("Email", "Email")}</th>
                      <th className="p-2.5 text-left">{t("Roli", "Role")}</th>
                      <th className="p-2.5 text-left hidden md:table-cell">Ekipi</th>
                      <th className="p-2.5 text-left">{t("Statusi", "Status")}</th>
                      <th className="p-2.5 text-left hidden md:table-cell">{t("Hyrja e fundit", "Last Login")}</th>
                    </tr>
                  </thead>
                  <tbody>
                    {users.length === 0 ? (
                      <tr><td colSpan={7} className="text-center py-5 text-[12px] text-[#9a9a9a]">Asnjë përdorues nuk u gjet</td></tr>
                    ) : (
                      users.map((u) => (
                        <tr key={u.id} className="border-b border-[#e5e5e5] last:border-none hover:bg-[#f5f5f4] cursor-pointer">
                          <td className="p-2.5">
                            <div
                              className="w-[26px] h-[26px] rounded-full text-[10px] font-bold flex items-center justify-center flex-shrink-0"
                              style={{ background: `${roleColor(u.role)}22`, color: roleColor(u.role) }}
                            >
                              {u.initials}
                            </div>
                          </td>
                          <td className="p-2.5 text-[12px] font-bold text-[#1a1a1a]">{u.name}</td>
                          <td className="p-2.5 text-[12px] text-[#6b6b6b] hidden sm:table-cell">{u.email}</td>
                          <td className="p-2.5">
                            <span className={`inline-block rounded-full text-[10px] font-bold px-2 py-0.5 ${rolePillClass(u.role)}`}>
                              {u.role}
                            </span>
                          </td>
                          <td className="p-2.5 text-[12px] text-[#6b6b6b] hidden md:table-cell">{u.team}</td>
                          <td className="p-2.5">
                            <span className={`inline-block rounded-full text-[10px] font-bold px-2 py-0.5 ${statusPill(u.status)}`}>
                              {u.status}
                            </span>
                          </td>
                          <td className="p-2.5 text-[12px] text-[#6b6b6b] hidden md:table-cell">{u.last_login}</td>
                        </tr>
                      ))
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </>
        )}

        {/* ═══ 2. KRIJO LLOGARI ══════════════════════════ */}
        {subPage === "krijo" && (
          <>
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[17px] font-bold text-[#1a1a1a]">Krijo llogari të re</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">Shto një përdorues të ri dhe dërgo ftesë</div>
              </div>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-3 items-start">
              {/* Personal data */}
              <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
                <div className="px-3.5 py-2.5 border-b border-[#e5e5e5]">
                  <span className="text-[12px] font-bold text-[#1a1a1a]">Të dhënat personale</span>
                </div>
                <div className="p-3">
                  <div className="grid grid-cols-2 gap-2.5">
                    <div className="mb-2.5">
                      <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Emri *</label>
                      <input type="text" placeholder="p.sh. Arben" value={newName}
                        onChange={(e) => setNewName(e.target.value)}
                        className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white" />
                    </div>
                    <div className="mb-2.5">
                      <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Mbiemri</label>
                      <input type="text" placeholder="p.sh. Gashi"
                        className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white" />
                    </div>
                  </div>
                  <div className="mb-2.5">
                    <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Email adresa *</label>
                    <input type="email" placeholder="arben.gashi@email.com" value={newEmail}
                      onChange={(e) => setNewEmail(e.target.value)}
                      className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white" />
                    <div className="text-[10px] text-[#9a9a9a] mt-1">Ftesa do të dërgohet në këtë email</div>
                  </div>
                  <div className="mb-2.5">
                    <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Numri i telefonit</label>
                    <input type="tel" placeholder="+383 44 123 456"
                      className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white" />
                  </div>
                </div>
              </div>

              {/* Role & actions */}
              <div className="flex flex-col gap-3">
                <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
                  <div className="px-3.5 py-2.5 border-b border-[#e5e5e5]">
                    <span className="text-[12px] font-bold text-[#1a1a1a]">Roli dhe ekipi</span>
                  </div>
                  <div className="p-3">
                    <div className="mb-2.5">
                      <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Roli *</label>
                      <select value={newRole} onChange={(e) => setNewRole(e.target.value)}
                        className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
                        <option value="">-- Zgjidh rolin --</option>
                        <option>Trajner kryesor</option><option>Asistent trajner</option>
                        <option>Trajner portierësh</option><option>Lojtar</option>
                        <option>Prind / Kujdestar</option><option>Financier</option>
                        <option>Mjek i klubit</option><option>Fizioterapist</option><option>Analist</option>
                      </select>
                    </div>
                    <div className="mb-2.5">
                      <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Ekipi i lidhur</label>
                      <select value={newTeam} onChange={(e) => setNewTeam(e.target.value)}
                        className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
                        <option value="">-- Zgjidh ekipin --</option>
                        <option>Ekipi i Parë</option><option>U-21</option><option>U-17</option><option>U-15</option><option>U-13</option>
                        <option>Të gjitha ekipet</option>
                      </select>
                    </div>
                  </div>
                </div>

                <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
                  <div className="px-3.5 py-2.5 border-b border-[#e5e5e5]">
                    <span className="text-[12px] font-bold text-[#1a1a1a]">Metoda e hyrjes</span>
                  </div>
                  <div className="p-3">
                    <div className="flex flex-col gap-2 mb-3">
                      <label className="flex items-start gap-2 cursor-pointer text-[12px]">
                        <input type="radio" name="login-method" value="link" defaultChecked className="mt-0.5" />
                        <div>
                          <div className="font-bold text-[#1a1a1a]">Link aktivizimi</div>
                          <div className="text-[10px] text-[#9a9a9a]">Përdoruesi vendos fjalëkalimin vetë</div>
                        </div>
                      </label>
                      <label className="flex items-start gap-2 cursor-pointer text-[12px]">
                        <input type="radio" name="login-method" value="pass" className="mt-0.5" />
                        <div>
                          <div className="font-bold text-[#1a1a1a]">Fjalëkalim i përkohshëm</div>
                          <div className="text-[10px] text-[#9a9a9a]">Sistemi gjeneron fjalëkalim automatik</div>
                        </div>
                      </label>
                    </div>
                    <div className="bg-[#e8f7f0] rounded-lg p-2 text-[11px] text-[#0d5c36]">
                      Ftesa me email do të dërgohet automatikisht pas krijimit të llogarisë.
                    </div>
                  </div>
                </div>

                <div className="flex gap-2">
                  <button onClick={() => navigateTo("lista")}
                    className="flex-1 px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">
                    Anulo
                  </button>
                  <button onClick={handleCreateUser}
                    className="flex-[2] px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-85">
                    Krijo llogari dhe dërgo ftesë
                  </button>
                </div>
              </div>
            </div>
          </>
        )}

        {/* ═══ 3. MENAXHIMI I ROLEVE ════════════════════════ */}
        {subPage === "rolet" && (
          <>
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[17px] font-bold text-[#1a1a1a]">Menaxhimi i roleve</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">Rolet e disponueshme dhe qasjet e tyre</div>
              </div>
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              <div className="px-3.5 py-2.5 border-b border-[#e5e5e5] flex items-center justify-between">
                <span className="text-[12px] font-bold text-[#1a1a1a]">Rolet e platformës</span>
                <span className="text-[11px] text-[#9a9a9a]">Çdo përdorues ka vetëm 1 rol</span>
              </div>
              <div className="overflow-x-auto">
                <table className="w-full border-collapse">
                  <thead>
                    <tr className="text-[10px] text-[#9a9a9a] uppercase tracking-wider font-semibold bg-[#f5f5f4]">
                      <th className="p-2.5 text-left">Roli</th>
                      <th className="p-2.5 text-left">Përdoruesit</th>
                      <th className="p-2.5 text-left">Qasja kryesore</th>
                    </tr>
                  </thead>
                  <tbody>
                    {roles.map((r) => (
                      <tr key={r.role} className="border-b border-[#e5e5e5] last:border-none">
                        <td className="p-2.5"><Pill variant={r.role.includes("Trajner") ? "g" : r.role === "Lojtar" ? "y" : r.role.includes("Prind") ? "b" : r.role === "Financier" ? "p" : "gr"}>{r.role}</Pill></td>
                        <td className="p-2.5 text-[12px] text-[#6b6b6b]">{r.count} përdorues</td>
                        <td className="p-2.5 text-[11px] text-[#6b6b6b]">{r.access}</td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              <div className="px-3.5 py-2.5 border-b border-[#e5e5e5]">
                <span className="text-[12px] font-bold text-[#1a1a1a]">Ndrysho rolin e një përdoruesi</span>
              </div>
              <div className="p-3">
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mb-2.5">
                  <div>
                    <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Zgjidh përdoruesin</label>
                    <select value={roleUserId} onChange={(e) => setRoleUserId(e.target.value)}
                      className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
                      <option value="">-- Kërko përdoruesin --</option>
                      {users.map((u) => (
                        <option key={u.id} value={u.id}>{u.name} ({u.role})</option>
                      ))}
                    </select>
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Rol i ri</label>
                    <select value={roleNew} onChange={(e) => setRoleNew(e.target.value)}
                      className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
                      <option value="">-- Zgjidh rolin e ri --</option>
                      <option>Trajner kryesor</option><option>Asistent trajner</option>
                      <option>Lojtar</option><option>Prind / Kujdestar</option>
                      <option>Financier</option><option>Mjek i klubit</option>
                    </select>
                  </div>
                </div>
                <div className="bg-[#fff3e0] border border-[#f5a62344] rounded-lg p-2 text-[11px] text-[#854f0b] mb-2.5">
                  Ndryshimi i rolit ndikon direkt në çfarë sheh ky përdorues. Veprimi regjistrohet në log.
                </div>
                <button onClick={handleChangeRole}
                  className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-85">
                  Ruaj ndryshimin e rolit
                </button>
              </div>
            </div>
          </>
        )}

        {/* ═══ 4. APROVIMI I KËRKESAVE ═══════════════════ */}
        {subPage === "aprovimi" && (
          <>
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[17px] font-bold text-[#1a1a1a]">Aprovimi i kërkesave</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">Regjistrimet që presin aprovimin tuaj</div>
              </div>
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              <div className="px-3.5 py-2.5 border-b border-[#e5e5e5] flex items-center justify-between">
                <span className="text-[12px] font-bold text-[#1a1a1a]">Kërkesat aktive</span>
                <Pill variant="y">{approvals.length} në pritje</Pill>
              </div>
              <div className="p-3">
                {approvals.length === 0 ? (
                  <div className="text-center py-5 text-[12px] text-[#9a9a9a]">Nuk ka kërkesa në pritje</div>
                ) : (
                  approvals.map((req) => (
                    <div key={req.id} className="flex items-center gap-2.5 py-2.5 border-b border-[#e5e5e5] last:border-none">
                      <div
                        className="w-[36px] h-[36px] rounded-full text-[11px] font-bold flex items-center justify-center flex-shrink-0"
                        style={{ background: `${roleColor(req.role)}22`, color: roleColor(req.role) }}
                      >
                        {req.initials}
                      </div>
                      <div className="flex-1 min-w-0">
                        <div className="text-[12px] font-bold text-[#1a1a1a]">{req.name}</div>
                        <div className="text-[10px] text-[#9a9a9a]">{req.email} · {req.role} · {req.team}</div>
                        <div className="text-[10px] text-[#9a9a9a] mt-px">Dorëzuar: {req.submitted}</div>
                      </div>
                      <div className="flex gap-1.5 flex-col items-end">
                        <button onClick={() => handleApprove(req.id, req.name)}
                          className="px-3 py-1 rounded-lg text-[11px] font-bold bg-[#1a9e5c] text-white hover:opacity-85">
                          Aprovo
                        </button>
                        <button onClick={() => handleReject(req.id, req.name)}
                          className="px-3 py-1 rounded-lg text-[11px] font-bold bg-white text-[#a32d2d] border border-[#e24b4a44] hover:bg-[#fce8e8]">
                          Refuzo
                        </button>
                      </div>
                    </div>
                  ))
                )}
              </div>
            </div>
          </>
        )}

        {/* ═══ 5. STATUSI I LLOGARISË ════════════════════ */}
        {subPage === "statusi" && (
          <>
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[17px] font-bold text-[#1a1a1a]">Statusi i llogarisë</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">Aktivizo, blloko, fshi ose rivendos fjalëkalimin</div>
              </div>
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              <div className="px-3.5 py-2.5 border-b border-[#e5e5e5]">
                <span className="text-[12px] font-bold text-[#1a1a1a]">Zgjidh përdoruesin</span>
              </div>
              <div className="p-3">
                <div className="relative mb-3">
                  <Search className="absolute left-2.5 top-1/2 -translate-y-1/2 w-3 h-3 text-[#9a9a9a]" />
                  <input type="text" placeholder="Kërko emrin ose email-in..." value={statusSearch}
                    onChange={(e) => setStatusSearch(e.target.value)}
                    className="w-full pl-7 pr-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white" />
                </div>
                <div>
                  {filteredStatusUsers.length === 0 ? (
                    <div className="text-center py-5 text-[12px] text-[#9a9a9a]">Asnjë përdorues nuk u gjet</div>
                  ) : (
                    filteredStatusUsers.map((u) => (
                      <div key={u.id} className="flex items-center gap-2.5 py-2 border-b border-[#e5e5e5] last:border-none">
                        <div className="w-[30px] h-[30px] rounded-full text-[10px] font-bold flex items-center justify-center flex-shrink-0"
                          style={{ background: `${roleColor(u.role)}22`, color: roleColor(u.role) }}>
                          {u.initials}
                        </div>
                        <div className="flex-1 min-w-0">
                          <div className="text-[12px] font-bold text-[#1a1a1a]">{u.name}</div>
                          <div className="text-[10px] text-[#9a9a9a]">{u.role} · {u.email}</div>
                        </div>
                        <span className={`inline-block rounded-full text-[10px] font-bold px-2 py-0.5 ${statusPill(u.status)}`}>
                          {u.status}
                        </span>
                        <div className="flex gap-1">
                          {u.status === "Bllokuar" ? (
                            <button onClick={() => handleUnblockUser(u.id, u.name)}
                              className="px-2 py-1 rounded-lg text-[10px] font-bold bg-white text-[#0d5c36] border border-[#1a9e5c44] hover:bg-[#e8f7f0]">
                              <Unlock className="w-3 h-3 inline mr-0.5" />Zhblloko
                            </button>
                          ) : (
                            <button onClick={() => handleBlockUser(u.id, u.name)}
                              className="px-2 py-1 rounded-lg text-[10px] font-bold bg-white text-[#a32d2d] border border-[#e24b4a44] hover:bg-[#fce8e8]">
                              <Lock className="w-3 h-3 inline mr-0.5" />Blloko
                            </button>
                          )}
                          <button onClick={() => handleResetPassword(u.id, u.name)}
                            className="px-2 py-1 rounded-lg text-[10px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">
                            <RotateCcw className="w-3 h-3 inline mr-0.5" />Rivendos
                          </button>
                          <button onClick={() => handleDeleteUser(u.id, u.name)}
                            className="px-2 py-1 rounded-lg text-[10px] font-bold bg-white text-[#a32d2d] border border-[#e24b4a44] hover:bg-[#fce8e8]">
                            <Trash2 className="w-3 h-3 inline mr-0.5" />Fshi
                          </button>
                        </div>
                      </div>
                    ))
                  )}
                </div>
              </div>
            </div>
          </>
        )}

        {/* ═══ 6. LOGA E AKTIVITETIT ════════════════════ */}
        {subPage === "loga" && (
          <>
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[17px] font-bold text-[#1a1a1a]">Loga e aktivitetit</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">Historiku i veprimeve të të gjithë përdoruesve</div>
              </div>
              <div className="flex gap-2">
                <select value={logFilter} onChange={(e) => setLogFilter(e.target.value)}
                  className="px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-white text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option value="">Të gjitha veprimet</option>
                  <option value="hyrje">Hyrje në sistem</option>
                  <option value="ndryshim">Ndryshime profili</option>
                  <option value="aprovim">Aprovime</option>
                  <option value="bllokuar">Bllokime</option>
                  <option value="fjalëkalim">Fjalëkalim</option>
                </select>
                <button onClick={() => { showToast("Loga u eksportua si PDF."); }}
                  className="px-2.5 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">
                  <Download className="w-3 h-3 inline mr-1" />Eksporto log
                </button>
              </div>
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              <div className="px-3.5 py-2.5 border-b border-[#e5e5e5] flex items-center justify-between">
                <span className="text-[12px] font-bold text-[#1a1a1a]">Regjistri i veprimeve</span>
                <span className="text-[11px] text-[#9a9a9a]">{logs.length} veprime</span>
              </div>
              <div className="p-3">
                {logs.length === 0 ? (
                  <div className="text-center py-5 text-[12px] text-[#9a9a9a]">Nuk ka veprime të regjistruara</div>
                ) : (
                  logs.map((l, i) => (
                    <div key={i} className="flex gap-2.5 py-2 border-b border-[#e5e5e5] last:border-none items-start">
                      <div className="w-[7px] h-[7px] rounded-full mt-1 flex-shrink-0" style={{ background: l.dot }} />
                      <div className="flex-1 text-[12px] text-[#6b6b6b]" dangerouslySetInnerHTML={{ __html: `<span style="font-weight:500;color:#1a1a1a">${l.user}</span> · ${l.action}` }} />
                      <span className="text-[10px] text-[#9a9a9a] whitespace-nowrap">{l.time}</span>
                    </div>
                  ))
                )}
              </div>
            </div>
          </>
        )}
      </div>
    </div>
  );
}
