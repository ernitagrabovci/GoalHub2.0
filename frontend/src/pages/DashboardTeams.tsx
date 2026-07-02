import { useEffect, useState } from "react";
import {
  LayoutGrid, Plus, Users, UserCheck, ArrowRight, Shirt,
  MapPin, Award, TrendingUp, Calendar, Edit3, Search, BarChart3,
} from "lucide-react";
import api from "@/lib/api";
import { useLanguage } from "@/i18n/LanguageContext";

// ── Types ──────────────────────────────────────────────
type SubPage = "lista" | "krijo" | "menaxho" | "transferimet" | "statistikat";

interface Team {
  id: number; name: string; cat: string; coach: string; asist: string;
  field: string; players: number; status: string; color: string;
}

interface TeamPlayer {
  id: number; team_id: number; initials: string; name: string;
  nr: number; position: string; prani: number; color: string;
}

interface Transfer {
  player: string; from: string; to: string; reason: string; date: string;
}

interface StatRow {
  team: string; ndeshje: number; f: number; b: number; h: number;
  gp: number; gm: number; prani: number; ljs: string;
}

interface TeamStats {
  total_teams: number; total_players: number; total_coaches: number;
  season: string; status: string;
}

interface Props {
  showToast: (msg: string) => void;
}

// ── Color helpers ──────────────────────────────────────
const colors = {
  green: "#1a9e5c", greenL: "#e8f7f0",
  blue: "#185fa5", yellow: "#f5a623", red: "#e24b4a",
  txt: "#1a1a1a", txt2: "#6b6b6b", txt3: "#9a9a9a",
  bg2: "#f5f5f4", bg3: "#eeede8", border: "#e5e5e5", border2: "#d0d0d0",
};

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

const positionPill = (pos: string) => {
  const map: Record<string, string> = {
    SU: "y", ML: "b", MB: "g", PO: "gr",
  };
  return <Pill variant={map[pos] || "gr"}>{pos}</Pill>;
};

// ── Component ──────────────────────────────────────────
export default function DashboardTeams({ showToast }: Props) {
  const { t } = useLanguage();
  const [subPage, setSubPage] = useState<SubPage>("lista");
  const [teams, setTeams] = useState<Team[]>([]);
  const [teamStats, setTeamStats] = useState<TeamStats>({ total_teams: 0, total_players: 0, total_coaches: 0, season: "2024/25", status: "Aktiv" });
  const [selectedTeam, setSelectedTeam] = useState<Team | null>(null);
  const [teamPlayers, setTeamPlayers] = useState<TeamPlayer[]>([]);
  const [transfers, setTransfers] = useState<Transfer[]>([]);
  const [statsData, setStatsData] = useState<StatRow[]>([]);
  const [statsFilter, setStatsFilter] = useState("");
  const [loading, setLoading] = useState(true);

  // Form state
  const [newName, setNewName] = useState("");
  const [newCat, setNewCat] = useState("");
  const [newCoach, setNewCoach] = useState("");
  const [newField, setNewField] = useState("");
  const [trPlayer, setTrPlayer] = useState("");
  const [trTeam, setTrTeam] = useState("");
  const [trReason, setTrReason] = useState("Promovim");

  // Edit modal state
  const [editModal, setEditModal] = useState(false);
  const [editId, setEditId] = useState<number | null>(null);
  const [editName, setEditName] = useState("");
  const [editCoach, setEditCoach] = useState("");
  const [editStatus, setEditStatus] = useState("Aktiv");

  const navItems: { id: SubPage; label: string; icon: React.ElementType }[] = [
    { id: "lista", label: t("Lista e ekipeve", "Team List"), icon: LayoutGrid },
    { id: "krijo", label: t("Krijo ekip të ri", "Create New Team"), icon: Plus },
    { id: "menaxho", label: t("Menaxhimi i ekipit", "Team Management"), icon: UserCheck },
    { id: "transferimet", label: t("Transferimet", "Transfers"), icon: ArrowRight },
    { id: "statistikat", label: t("Statistikat", "Statistics"), icon: BarChart3 },
  ];

  // ── Data fetching ───────────────────────────────────
  useEffect(() => {
    (async () => {
      try {
        const [teamsRes, statsRes, transfersRes, statsDataRes] = await Promise.all([
          api.get("/teams"),
          api.get("/teams/stats"),
          api.get("/teams/transfers"),
          api.get("/teams/statistics"),
        ]);
        setTeams(teamsRes.data);
        setTeamStats(statsRes.data);
        setTransfers(transfersRes.data);
        setStatsData(statsDataRes.data);
      } catch { /* use empty */ }
      finally { setLoading(false); }
    })();
  }, []);

  const fetchTeamDetail = async (id: number) => {
    try {
      const [teamRes, playersRes] = await Promise.all([
        api.get(`/teams/${id}`),
        api.get(`/teams/${id}/players`),
      ]);
      setSelectedTeam(teamRes.data);
      setTeamPlayers(playersRes.data);
      setSubPage("menaxho");
    } catch { showToast(t("Nuk mund të ngarkoheshin detajet e ekipit.", "Could not load team details.")); }
  };

  // ── Actions ──────────────────────────────────────────
  const createTeam = async () => {
    if (!newName.trim() || !newCat || !newCoach) {
      showToast(t("Plotëso fushat e detyrueshme!", "Fill in the required fields!"));
      return;
    }
    try {
      const res = await api.post("/teams", { name: newName, cat: newCat, coach: newCoach, field: newField });
      const newTeam: Team = {
        id: Date.now(), name: newName, cat: newCat, coach: newCoach,
        asist: "—", field: newField || "—", players: 0,
        status: "Aktiv", color: ["#1a9e5c","#185fa5","#ba7517","#993556","#534ab7"][teams.length % 5],
      };
      setTeams(prev => [...prev, newTeam]);
      setNewName(""); setNewCat(""); setNewCoach(""); setNewField("");
      showToast(res.data.message || t("Ekipi u krijua!", "Team created!") + ` "${newName}"`);
      setSubPage("lista");
    } catch { showToast(t("Ndodhi një gabim.", "An error occurred.")); }
  };

  const quickTransfer = async () => {
    if (!trPlayer || !trTeam) { showToast(t("Zgjidh lojtarin dhe ekipin!", "Select player and team!")); return; }
    try {
      const res = await api.post("/teams/transfers", {
        player: trPlayer, from: trPlayer.includes("(") ? trPlayer.split("(")[1].replace(")", "") : "", to: trTeam, reason: trReason,
      });
      const newTransfer: Transfer = {
        player: trPlayer.split(" (")[0], from: trPlayer.includes("(") ? trPlayer.split("(")[1].replace(")", "") : "—",
        to: trTeam, reason: trReason.split(" ")[0], date: "Sot",
      };
      setTransfers(prev => [newTransfer, ...prev]);
      setTrPlayer(""); setTrTeam("");
      showToast(res.data.message || t("Transferimi u regjistrua!", "Transfer recorded!"));
    } catch { showToast(t("Ndodhi një gabim.", "An error occurred.")); }
  };

  const toggleStatus = async (id: number) => {
    try {
      await api.put(`/teams/${id}/status`);
      setTeams(prev => prev.map(t => t.id === id ? { ...t, status: t.status === "Aktiv" ? "Joaktiv" : "Aktiv" } : t));
      if (selectedTeam?.id === id) setSelectedTeam(prev => prev ? { ...prev, status: prev.status === "Aktiv" ? "Joaktiv" : "Aktiv" } : null);
      showToast(t("Statusi i ekipit u ndryshua.", "Team status changed."));
    } catch { showToast(t("Ndodhi një gabim.", "An error occurred.")); }
  };

  const saveEdit = async () => {
    if (editId === null) return;
    try {
      await api.put(`/teams/${editId}`, { name: editName, coach: editCoach, status: editStatus });
      setTeams(prev => prev.map(t => t.id === editId ? { ...t, name: editName || t.name, coach: editCoach || t.coach, status: editStatus } : t));
      if (selectedTeam?.id === editId) setSelectedTeam(prev => prev ? { ...prev, name: editName || prev.name, coach: editCoach || prev.coach, status: editStatus } : null);
      setEditModal(false);
      showToast(t("Ekipi u përditësua!", "Team updated!"));
    } catch { showToast(t("Ndodhi një gabim.", "An error occurred.")); }
  };

  const openEdit = (team: Team) => {
    setEditId(team.id); setEditName(team.name); setEditCoach(team.coach); setEditStatus(team.status);
    setEditModal(true);
  };

  // ── Render helpers ────────────────────────────────────
  const filteredStats = statsFilter ? statsData.filter(s => s.team === statsFilter) : statsData;

  const teamColors = ["#1a9e5c","#185fa5","#ba7517","#993556","#534ab7"];

  const playersForTeam = (teamId: number) => {
    const known: Record<number, { ini: string; name: string; nr: number; pos: string; prani: number; color: string }[]> = {
      1: [
        { ini: "AL", name: "Ardit Llapashtica", nr: 9, pos: "SU", prani: 87, color: "#f5a623" },
        { ini: "MB", name: "Mergim Berisha", nr: 8, pos: "ML", prani: 92, color: "#185fa5" },
        { ini: "DH", name: "Dren Hyseni", nr: 5, pos: "MB", prani: 78, color: "#1a9e5c" },
        { ini: "FK", name: "Fatmir Krasniqi", nr: 1, pos: "PO", prani: 95, color: "#3c3489" },
        { ini: "ES", name: "Endrit Shabani", nr: 10, pos: "ML", prani: 83, color: "#185fa5" },
      ],
      2: [
        { ini: "DG", name: "Dren Gashi", nr: 7, pos: "SU", prani: 82, color: "#f5a623" },
        { ini: "BH", name: "Besim Haliti", nr: 4, pos: "MB", prani: 79, color: "#1a9e5c" },
      ],
      3: [
        { ini: "AK", name: "Ardi Krasniqi", nr: 11, pos: "SU", prani: 85, color: "#f5a623" },
      ],
    };
    return known[teamId] || [];
  };

  const renderTeamCards = () => (
    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
      {teams.map(tm => {
        const sc = tm.status === "Aktiv" ? "g" : "r";
        return (
          <div key={tm.id} className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
            <div className="p-3.5">
              <div className="flex items-center gap-2.5 mb-3">
                <div
                  className="w-9 h-9 rounded-lg flex items-center justify-center text-[11px] font-bold flex-shrink-0 border"
                  style={{ background: `${tm.color}22`, color: tm.color, borderColor: `${tm.color}44` }}
                >
                  {tm.name.substring(0, 3)}
                </div>
                <div className="flex-1 min-w-0">
                  <div className="text-[13px] font-bold text-[#1a1a1a]">{tm.name}</div>
                  <div className="text-[10px] text-[#9a9a9a]">{tm.cat}</div>
                </div>
                <Pill variant={sc}>{tm.status}</Pill>
              </div>
              <div className="border-t border-[#e5e5e5] pt-2.5 space-y-1.5">
                <div className="flex items-center justify-between text-[12px]">
                  <span className="text-[#6b6b6b]">{t("Trajneri", "Coach")}</span>
                  <span className="font-medium text-[#1a1a1a]">{tm.coach}</span>
                </div>
                <div className="flex items-center justify-between text-[12px]">
                  <span className="text-[#6b6b6b]">{t("Lojtarët", "Players")}</span>
                  <span className="font-medium text-[#1a1a1a]">{tm.players}</span>
                </div>
                <div className="flex items-center justify-between text-[12px]">
                  <span className="text-[#6b6b6b]">{t("Fusha", "Field")}</span>
                  <span className="font-medium text-[#6b6b6b]">{tm.field}</span>
                </div>
              </div>
              <div className="flex gap-2 mt-3 pt-2.5 border-t border-[#e5e5e5]">
                <button onClick={() => openEdit(tm)} className="flex-1 px-2 py-1 rounded-lg text-[11px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4] transition-colors">
                  <Edit3 className="w-3 h-3 inline mr-1" />{t("Edito", "Edit")}
                </button>
                <button onClick={() => fetchTeamDetail(tm.id)} className="flex-1 px-2 py-1 rounded-lg text-[11px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4] transition-colors">
                  <UserCheck className="w-3 h-3 inline mr-1" />{t("Menaxho", "Manage")}
                </button>
              </div>
            </div>
          </div>
        );
      })}
    </div>
  );

  const renderTeamDetail = () => {
    if (!selectedTeam) return null;
    const team = selectedTeam;
    const players = playersForTeam(team.id);
    return (
      <div className="space-y-3">
        {/* Detail header */}
        <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
          <div className="flex items-center justify-between px-3.5 py-2.5 border-b border-[#e5e5e5]">
            <div className="flex items-center gap-2">
              <div className="w-7 h-7 rounded-lg flex items-center justify-center text-[10px] font-bold" style={{ background: `${team.color}22`, color: team.color }}>
                {team.name.substring(0, 3)}
              </div>
              <span className="text-[12px] font-bold text-[#1a1a1a]">{team.name}</span>
              <Pill variant={team.status === "Aktiv" ? "g" : "r"}>{team.status}</Pill>
            </div>
            <div className="flex gap-2">
              <button onClick={() => openEdit(team)} className="px-2 py-1 rounded-lg text-[11px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]"><Edit3 className="w-3 h-3 inline mr-1" />{t("Edito", "Edit")}</button>
              <button onClick={() => toggleStatus(team.id)} className="px-2 py-1 rounded-lg text-[11px] font-medium bg-white text-[#a32d2d] border border-[#e24b4a44] hover:bg-[#fce8e8]">
                {team.status === "Aktiv" ? t("Deaktivizo", "Deactivate") : t("Aktivo", "Activate")}
              </button>
            </div>
          </div>
          <div className="p-3.5">
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3.5">
              <div className="space-y-1.5">
                {[
                  [t("Kategoria", "Category"), team.cat],
                  [t("Trajneri kryesor", "Head Coach"), team.coach],
                  [t("Asistenti", "Assistant"), team.asist],
                  [t("Fusha e stërvitjes", "Training Field"), team.field],
                  [t("Lojtarët", "Players"), String(team.players)],
                ].map(([label, val]) => (
                  <div key={String(label)} className="flex justify-between items-center border-b border-[#e5e5e5] pb-1 last:border-none">
                    <span className="text-[11px] text-[#6b6b6b]">{label}</span>
                    <span className="text-[12px] font-medium text-[#1a1a1a]">{val}</span>
                  </div>
                ))}
              </div>
              <div>
                <div className="text-[11px] font-bold text-[#6b6b6b] mb-2">{t("Statistikat e sezonit", "Season Statistics")}</div>
                <div className="grid grid-cols-3 gap-1.5">
                  {[
                    { label: t("Ndeshje", "Matches"), val: "18" },
                    { label: t("Fitore", "Wins"), val: "12", color: "#1a9e5c" },
                    { label: t("Gola", "Goals"), val: "41" },
                  ].map(s => (
                    <div key={s.label} className="bg-[#f5f5f4] rounded-lg p-2">
                      <div className="text-[9px] text-[#9a9a9a] uppercase tracking-wider">{s.label}</div>
                      <div className="text-[18px] font-bold text-[#1a1a1a]" style={s.color ? { color: s.color } : {}}>{s.val}</div>
                    </div>
                  ))}
                </div>
              </div>
            </div>

            <div className="border-t border-[#e5e5e5] pt-3">
              <div className="text-[12px] font-bold text-[#1a1a1a] mb-2">{t("Lojtarët e ekipit", "Team Players")}</div>
              <div className="overflow-x-auto">
                <table className="w-full">
                  <thead>
                    <tr className="text-[10px] text-[#9a9a9a] uppercase tracking-wider border-b border-[#e5e5e5]">
                      <th className="text-left py-2 px-2 font-medium">{t("Lojtari", "Player")}</th>
                      <th className="text-left py-2 px-2 font-medium">{t("Nr", "No.")}</th>
                      <th className="text-left py-2 px-2 font-medium">{t("Pozicioni", "Position")}</th>
                      <th className="text-left py-2 px-2 font-medium">{t("Prani", "Attendance")}</th>
                      <th className="text-left py-2 px-2 font-medium">%</th>
                      <th className="text-left py-2 px-2 font-medium"></th>
                    </tr>
                  </thead>
                  <tbody>
                    {players.map(p => (
                      <tr key={p.ini} className="border-b border-[#e5e5e5] last:border-none hover:bg-[#f5f5f4]">
                        <td className="py-1.5 px-2">
                          <div className="flex items-center gap-2">
                            <div className="w-6 h-6 rounded-full text-[9px] font-bold flex items-center justify-center" style={{ background: `${p.color}22`, color: p.color }}>{p.ini}</div>
                            <span className="text-[12px] font-medium text-[#1a1a1a]">{p.name}</span>
                          </div>
                        </td>
                        <td className="py-1.5 px-2 text-[12px] text-[#6b6b6b]">{p.nr}</td>
                        <td className="py-1.5 px-2">{positionPill(p.pos)}</td>
                        <td className="py-1.5 px-2">
                          <div className="w-16 h-1.5 rounded-full bg-[#eeede8]">
                            <div className="h-1.5 rounded-full bg-[#1a9e5c]" style={{ width: `${p.prani}%` }} />
                          </div>
                        </td>
                        <td className="py-1.5 px-2 text-[12px] text-[#6b6b6b]">{p.prani}%</td>
                        <td className="py-1.5 px-2">
                          <button onClick={() => showToast(t("Duke hapur profilin...", "Opening profile..."))} className="px-2 py-0.5 rounded-lg text-[10px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">{t("Profili", "Profile")}</button>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    );
  };

  return (
    <div className="flex gap-3.5 min-h-[calc(100vh-130px)]">
      {/* Sidebar navigation */}
      <aside className="hidden sm:flex flex-col w-[170px] bg-white border border-[#e5e5e5] rounded-xl p-2 gap-0.5 flex-shrink-0 h-fit shadow-sm">
        <div className="px-2 py-1.5 border-b border-[#e5e5e5] mb-1">
          <div className="text-[12px] font-bold text-[#1a1a1a]">FC Prishtina</div>
          <div className="text-[10px] text-[#9a9a9a]">{t("Moduli: Ekipet", "Module: Teams")}</div>
        </div>
        <div className="text-[9px] font-bold text-[#9a9a9a] uppercase tracking-wider px-2 pt-1 pb-0.5">{t("Nënmodulet", "Submodules")}</div>
        {navItems.map(item => {
          const Icon = item.icon;
          const isActive = subPage === item.id;
          return (
            <button
              key={item.id}
              onClick={() => setSubPage(item.id)}
              className={`flex items-center gap-2 px-2.5 py-1.5 rounded-lg w-full text-left transition-all duration-150 ${
                isActive ? "bg-[#1a9e5c12] text-[#1a9e5c] font-bold" : "text-[#6b6b6b] hover:bg-[#f5f5f4]"
              }`}
            >
              <Icon className="w-3 h-3 flex-shrink-0 opacity-55" />
              <span className="text-[11.5px]">{item.label}</span>
            </button>
          );
        })}
      </aside>

      {/* Main content */}
      <div className="flex-1 min-w-0 space-y-3">

        {/* Mobile sub-nav */}
        <div className="flex sm:hidden gap-1 overflow-x-auto pb-1">
          {navItems.map(item => (
            <button
              key={item.id}
              onClick={() => setSubPage(item.id)}
              className={`px-2 py-1 rounded-lg text-[11px] font-bold whitespace-nowrap ${
                subPage === item.id ? "bg-[#1a9e5c18] text-[#1a9e5c]" : "bg-white text-[#6b6b6b] border border-[#e5e5e5]"
              }`}
            >
              {item.label}
            </button>
          ))}
        </div>

        {/* ── LISTA ──────────────────────────────────── */}
        {subPage === "lista" && (
          <div className="space-y-3">
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Lista e ekipeve", "Team List")}</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">FC Prishtina — {t("Sezoni 2024/25", "Season 2024/25")}</div>
              </div>
              <button onClick={() => setSubPage("krijo")} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88 transition-opacity whitespace-nowrap">
                <Plus className="w-3 h-3 inline mr-1" />{t("Ekip i ri", "New Team")}
              </button>
            </div>

            <div className="grid grid-cols-2 md:grid-cols-4 gap-2.5">
              {[
                { label: t("Ekipet gjithsej", "Total Teams"), value: String(teamStats.total_teams), delta: t("kategori aktive", "active categories") },
                { label: t("Lojtarët total", "Total Players"), value: String(teamStats.total_players), delta: t("të gjitha ekipet", "all teams") },
                { label: t("Trajnerët", "Coaches"), value: String(teamStats.total_coaches), delta: t("staf teknik", "technical staff") },
                { label: t("Sezoni", "Season"), value: teamStats.season, delta: teamStats.status, deltaStyle: "text-[#1a9e5c]" },
              ].map(s => (
                <div key={s.label} className="bg-[#f5f5f4] rounded-lg p-3">
                  <div className="text-[10px] text-[#9a9a9a] uppercase tracking-wider font-semibold mb-1">{s.label}</div>
                  <div className="text-[22px] font-bold text-[#1a1a1a] leading-none">{s.value}</div>
                  <div className={`text-[10px] mt-0.5 ${(s as any).deltaStyle || "text-[#9a9a9a]"}`}>{s.delta}</div>
                </div>
              ))}
            </div>

            {loading ? (
              <div className="text-[13px] text-[#9a9a9a] py-8 text-center">{t("Duke u ngarkuar...", "Loading...")}</div>
            ) : teams.length === 0 ? (
              <div className="text-[13px] text-[#9a9a9a] py-8 text-center">{t("Nuk ka ekipe për të shfaqur.", "No teams to display.")}</div>
            ) : (
              renderTeamCards()
            )}
          </div>
        )}

        {/* ── KRIJO ──────────────────────────────────── */}
        {subPage === "krijo" && (
          <div className="space-y-3">
            <div>
              <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Krijo ekip të ri", "Create New Team")}</div>
              <div className="text-[11px] text-[#9a9a9a] mt-0.5">{t("Shto kategori të re në FC Prishtina", "Add new category to FC Prishtina")}</div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-3 items-start">
              <div className="bg-white border border-[#e5e5e5] rounded-xl p-3.5 shadow-sm">
                <div className="text-[12px] font-bold text-[#1a1a1a] mb-3 border-b border-[#e5e5e5] pb-2">{t("Informacioni bazë", "Basic Information")}</div>
                <div className="space-y-2.5">
                  <div>
                    <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Emri i ekipit", "Team Name")} *</label>
                    <input value={newName} onChange={e => setNewName(e.target.value)} placeholder={t("p.sh. U-11", "e.g. U-11")} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white" />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Kategoria e moshës", "Age Category")} *</label>
                    <select value={newCat} onChange={e => setNewCat(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
                      <option value="">{t("-- Zgjidh kategorinë --", "-- Select category --")}</option>
                      <option>{t("Ekipi i Parë", "First Team")}</option><option>U-21</option><option>U-19</option>
                      <option>U-17</option><option>U-15</option><option>U-13</option>
                      <option>U-11</option><option>U-9</option><option>{t("Femrat", "Women")}</option><option>{t("Veteranët", "Veterans")}</option>
                    </select>
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Sezoni aktiv", "Active Season")}</label>
                    <select className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
                      <option>{t("Sezoni 2024/25", "Season 2024/25")}</option><option>{t("Sezoni 2025/26", "Season 2025/26")}</option>
                    </select>
                  </div>
                </div>
              </div>

              <div className="flex flex-col gap-3">
                <div className="bg-white border border-[#e5e5e5] rounded-xl p-3.5 shadow-sm">
                  <div className="text-[12px] font-bold text-[#1a1a1a] mb-3 border-b border-[#e5e5e5] pb-2">{t("Stafi teknik", "Technical Staff")}</div>
                  <div className="space-y-2.5">
                    <div>
                      <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Trajneri kryesor", "Head Coach")} *</label>
                      <select value={newCoach} onChange={e => setNewCoach(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
                        <option value="">{t("-- Zgjidh trajnerin --", "-- Select coach --")}</option>
                        <option>Rexhep Hyseni</option><option>Agim Berisha</option>
                        <option>Blerim Morina</option><option>Faton Krasniqi</option>
                      </select>
                    </div>
                    <div>
                      <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Asistent trajner", "Assistant Coach")}</label>
                      <select className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
                        <option value="">{t("-- Opsional --", "-- Optional --")}</option>
                        <option>Agon Berisha</option><option>Burim Gashi</option>
                      </select>
                    </div>
                  </div>
                </div>

                <div className="bg-white border border-[#e5e5e5] rounded-xl p-3.5 shadow-sm">
                  <div className="text-[12px] font-bold text-[#1a1a1a] mb-3 border-b border-[#e5e5e5] pb-2">{t("Infrastruktura", "Infrastructure")}</div>
                  <div>
                    <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Fusha e stërvitjes", "Training Field")}</label>
                    <select value={newField} onChange={e => setNewField(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white">
                      <option value="">{t("-- Zgjidh fushën --", "-- Select field --")}</option>
                      <option>Fusha Prishtina A</option><option>Fusha Akademia B</option><option>Salla e brendshme</option>
                    </select>
                  </div>
                </div>

                <div className="flex gap-2">
                  <button onClick={() => setSubPage("lista")} className="flex-1 px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4] transition-colors">{t("Anulo", "Cancel")}</button>
                  <button onClick={createTeam} className="flex-[2] px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88 transition-opacity">{t("Krijo ekipin", "Create Team")}</button>
                </div>
              </div>
            </div>
          </div>
        )}

        {/* ── MENAXHO ────────────────────────────────── */}
        {subPage === "menaxho" && (
          <div className="space-y-3">
            <div>
              <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Menaxhimi i ekipit", "Team Management")}</div>
              <div className="text-[11px] text-[#9a9a9a] mt-0.5">{t("Zgjidh ekipin që dëshiron të menaxhosh", "Select the team you want to manage")}</div>
            </div>

            <div className="flex gap-2 flex-wrap">
              {teams.map(t => (
                <button
                  key={t.id}
                  onClick={() => { fetchTeamDetail(t.id); }}
                  className={`px-3 py-1 rounded-lg text-[12px] font-medium transition-colors ${
                    selectedTeam?.id === t.id
                      ? "bg-[#1a9e5c] text-white"
                      : "bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]"
                  }`}
                  style={selectedTeam?.id !== t.id ? { borderLeft: `3px solid ${t.color}`, borderRadius: "0 8px 8px 0" } : {}}
                >
                  {t.name}
                </button>
              ))}
            </div>

            {!selectedTeam ? (
              <div className="bg-white border border-[#e5e5e5] rounded-xl p-8 text-center text-[13px] text-[#9a9a9a] shadow-sm">
                {t("Zgjidh një ekip nga lista për të parë detajet.", "Select a team from the list to view details.")}
              </div>
            ) : (
              renderTeamDetail()
            )}
          </div>
        )}

        {/* ── TRANSFERIMET ───────────────────────────── */}
        {subPage === "transferimet" && (
          <div className="space-y-3">
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Transferimet e lojtarëve", "Player Transfers")}</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">{t("Lëviz lojtarë ndërmjet ekipeve", "Move players between teams")}</div>
              </div>
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl p-3.5 shadow-sm">
              <div className="text-[12px] font-bold text-[#1a1a1a] mb-3 border-b border-[#e5e5e5] pb-2">{t("Transferim i shpejtë", "Quick Transfer")}</div>
              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 items-end">
                <div>
                  <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Lojtari", "Player")}</label>
                  <select value={trPlayer} onChange={e => setTrPlayer(e.target.value)} className="w-full px-2 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                    <option value="">{t("-- Zgjidh lojtarin --", "-- Select player --")}</option>
                    <option>Ardit Llapashtica (Ekipi i Parë)</option>
                    <option>Mergim Berisha (Ekipi i Parë)</option>
                    <option>Dren Gashi (U-21)</option>
                    <option>Ardi Krasniqi (U-17)</option>
                    <option>Besim Haliti (U-21)</option>
                  </select>
                </div>
                <div className="hidden lg:block text-center text-[18px] text-[#9a9a9a] pb-2">→</div>
                <div>
                  <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Ekipi i ri", "New Team")}</label>
                  <select value={trTeam} onChange={e => setTrTeam(e.target.value)} className="w-full px-2 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                    <option value="">{t("-- Ekipi destinacion --", "-- Destination team --")}</option>
                    <option>Ekipi i Parë</option><option>U-21</option><option>U-17</option><option>U-15</option><option>U-13</option>
                  </select>
                </div>
                <button onClick={quickTransfer} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88 transition-opacity">{t("Transfero", "Transfer")}</button>
              </div>
              <div className="mt-2.5">
                <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Arsyeja", "Reason")}</label>
                <select value={trReason} onChange={e => setTrReason(e.target.value)} className="w-full px-2 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option>{t("Promovim (kalim në ekip më të lartë)", "Promotion (move to higher team)")}</option>
                  <option>{t("Degradim (kalim në ekip më të ulët)", "Demotion (move to lower team)")}</option>
                  <option>{t("Hua nga klubi tjetër", "Loan from other club")}</option>
                  <option>{t("Kthim nga huaja", "Return from loan")}</option>
                  <option>{t("Riorganizim i ekipit", "Team reorganization")}</option>
                  <option>{t("Tjetër", "Other")}</option>
                </select>
              </div>
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              <div className="flex items-center justify-between px-3.5 py-2.5 border-b border-[#e5e5e5]">
                <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Historia e transferimeve", "Transfer History")}</span>
                <span className="text-[11px] text-[#9a9a9a]">{t("Sezoni 2024/25", "Season 2024/25")}</span>
              </div>
              <div className="overflow-x-auto">
                <table className="w-full">
                  <thead>
                    <tr className="text-[10px] text-[#9a9a9a] uppercase tracking-wider border-b border-[#e5e5e5]">
                      <th className="text-left py-2 px-3 font-medium">{t("Lojtari", "Player")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Nga ekipi", "From Team")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Tek ekipi", "To Team")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Arsyeja", "Reason")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Data", "Date")}</th>
                    </tr>
                  </thead>
                  <tbody>
                    {transfers.length === 0 ? (
                      <tr><td colSpan={5} className="py-4 text-center text-[12px] text-[#9a9a9a]">{t("Nuk ka transferime.", "No transfers.")}</td></tr>
                    ) : (
                      transfers.map((tr, i) => (
                        <tr key={i} className="border-b border-[#e5e5e5] last:border-none hover:bg-[#f5f5f4]">
                          <td className="py-2 px-3 text-[12px] font-medium text-[#1a1a1a]">{tr.player}</td>
                          <td className="py-2 px-3"><Pill variant="gr">{tr.from}</Pill></td>
                          <td className="py-2 px-3"><Pill variant="g">{tr.to}</Pill></td>
                          <td className="py-2 px-3 text-[11px] text-[#6b6b6b]">{tr.reason}</td>
                          <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{tr.date}</td>
                        </tr>
                      ))
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        )}

        {/* ── STATISTIKAT ────────────────────────────── */}
        {subPage === "statistikat" && (
          <div className="space-y-3">
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Statistikat e ekipeve", "Team Statistics")}</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">{t("Performanca e sezonit 2024/25", "Season 2024/25 Performance")}</div>
              </div>
              <select value={statsFilter} onChange={e => setStatsFilter(e.target.value)} className="px-2 py-1.5 rounded-lg border border-[#d0d0d0] bg-white text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                <option value="">{t("Të gjitha ekipet", "All teams")}</option>
                {teams.map(t => <option key={t.id} value={t.name}>{t.name}</option>)}
              </select>
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              <div className="px-3.5 py-2.5 border-b border-[#e5e5e5]">
                <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Krahasimi i ekipeve", "Team Comparison")}</span>
              </div>
              <div className="overflow-x-auto">
                <table className="w-full">
                  <thead>
                    <tr className="text-[10px] text-[#9a9a9a] uppercase tracking-wider border-b border-[#e5e5e5]">
                      <th className="text-left py-2 px-3 font-medium">{t("Ekipi", "Team")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Ndeshje", "Matches")}</th>
                      <th className="text-left py-2 px-3 font-medium">F</th>
                      <th className="text-left py-2 px-3 font-medium">B</th>
                      <th className="text-left py-2 px-3 font-medium">H</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Gola +", "GF")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Gola -", "GA")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Prani %", "Attend. %")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Lojtari i sezonit", "Player of the Season")}</th>
                    </tr>
                  </thead>
                  <tbody>
                    {filteredStats.length === 0 ? (
                      <tr><td colSpan={9} className="py-4 text-center text-[12px] text-[#9a9a9a]">{t("Nuk ka statistika.", "No statistics.")}</td></tr>
                    ) : (
                      filteredStats.map(s => (
                        <tr key={s.team} className="border-b border-[#e5e5e5] last:border-none hover:bg-[#f5f5f4]">
                          <td className="py-2 px-3 text-[12px] font-medium text-[#1a1a1a]">{s.team}</td>
                          <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{s.ndeshje}</td>
                          <td className="py-2 px-3 text-[12px] font-medium text-[#1a9e5c]">{s.f}</td>
                          <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{s.b}</td>
                          <td className="py-2 px-3 text-[12px] font-medium text-[#e24b4a]">{s.h}</td>
                          <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{s.gp}</td>
                          <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{s.gm}</td>
                          <td className="py-2 px-3">
                            <div className="flex items-center gap-2">
                              <div className="w-12 h-1.5 rounded-full bg-[#eeede8]">
                                <div className="h-1.5 rounded-full bg-[#1a9e5c]" style={{ width: `${s.prani}%` }} />
                              </div>
                              <span className="text-[11px] text-[#6b6b6b]">{s.prani}%</span>
                            </div>
                          </td>
                          <td className="py-2 px-3 text-[11px] font-medium text-[#ba7517]">{s.ljs}</td>
                        </tr>
                      ))
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        )}

      </div>

      {/* ── Edit modal ──────────────────────────────── */}
      {editModal && (
        <div className="fixed inset-0 bg-black/45 flex items-center justify-center z-50" onClick={e => { if (e.target === e.currentTarget) setEditModal(false); }}>
          <div className="bg-white rounded-xl border border-[#d0d0d0] p-5 w-[380px] shadow-xl">
            <h3 className="text-[14px] font-bold mb-4 text-[#1a1a1a]">{t("Edito", "Edit")} — {editName}</h3>
            <div className="space-y-2.5">
              <div>
                <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Emri i ekipit", "Team Name")}</label>
                <input value={editName} onChange={e => setEditName(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" />
              </div>
              <div>
                <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Trajneri kryesor", "Head Coach")}</label>
                <select value={editCoach} onChange={e => setEditCoach(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option>Rexhep Hyseni</option><option>Agim Berisha</option>
                  <option>Blerim Morina</option><option>Faton Krasniqi</option>
                </select>
              </div>
              <div>
                <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Statusi", "Status")}</label>
                <select value={editStatus} onChange={e => setEditStatus(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option>{t("Aktiv", "Active")}</option><option>{t("Joaktiv", "Inactive")}</option>
                </select>
              </div>
            </div>
            <div className="flex gap-2 justify-end mt-4">
              <button onClick={() => setEditModal(false)} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">{t("Anulo", "Cancel")}</button>
              <button onClick={saveEdit} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">{t("Ruaj ndryshimet", "Save Changes")}</button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
