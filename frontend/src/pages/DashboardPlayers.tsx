import { useEffect, useState } from "react";
import { useLanguage } from "@/i18n/LanguageContext";
import {
  UserPlus, LayoutGrid, User, BarChart3, Plus, Heart, FileText,
  Star, Search, ArrowLeft, Download, Eye, Upload,
} from "lucide-react";
import api from "@/lib/api";

// ── Types ──────────────────────────────────────────────
type SubPage = "regjistro" | "lista" | "profili" | "statistikat" | "mjekesore" | "dokumentet" | "vlereesimet";

interface Player {
  id: number; ini: string; name: string; nr: number; pos: string;
  team: string; status: string; bday: string; nat: string; email: string;
  phone: string; kontr: string; lic: string; bg: string; tc: string;
  nd: number; min: number; gola: number; asist: number; kv: number;
  kk: number; prani: number; vlr: number;
}

interface Injury {
  player: string; type: string; date: string; return: string; status: string; note: string;
}

interface Rating {
  player: string; teknika: number; fiziku: number; taktikat: number;
  qend: number; puna: number; comment: string; date: string;
}

interface Doc {
  name: string; type: string; date: string; skad: string; status: string;
}

interface PlayerStats {
  total: number; active: number; injured: number; suspended: number;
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
  return <span className={`inline-block rounded-full text-[10px] font-bold px-2 py-0.5 ${styles[variant] || styles.g}`}>{children}</span>;
};

const posPill = (pos: string) => {
  const map: Record<string, string> = { SU: "y", ML: "b", MB: "g", PO: "gr" };
  return <Pill variant={map[pos] || "gr"}>{pos}</Pill>;
};

const statusPill = (s: string) => {
  if (s === "Aktiv") return <Pill variant="g">{s}</Pill>;
  if (s === "Lënduar") return <Pill variant="r">{s}</Pill>;
  return <Pill variant="y">{s}</Pill>;
};

// ── Component ──────────────────────────────────────────
export default function DashboardPlayers({ showToast }: Props) {
  const { t } = useLanguage();
  const [subPage, setSubPage] = useState<SubPage>("lista");
  const [players, setPlayers] = useState<Player[]>([]);
  const [statsData, setStatsData] = useState<PlayerStats>({ total: 0, active: 0, injured: 0, suspended: 0 });
  const [injuries, setInjuries] = useState<Injury[]>([]);
  const [ratings, setRatings] = useState<Rating[]>([]);
  const [loading, setLoading] = useState(true);

  // List filters
  const [lSearch, setLSearch] = useState("");
  const [lTeam, setLTeam] = useState("");
  const [lPos, setLPos] = useState("");
  const [lStatus, setLStatus] = useState("");

  // Profile / detail
  const [selectedPlayer, setSelectedPlayer] = useState<Player | null>(null);

  // Stats filter
  const [statsFilter, setStatsFilter] = useState("");

  // Docs
  const [docPlayerId, setDocPlayerId] = useState("");
  const [docType, setDocType] = useState("");
  const [docs, setDocs] = useState<Doc[]>([]);

  // Ratings detail
  const [selectedRatingPlayer, setSelectedRatingPlayer] = useState<Player | null>(null);

  // Registration wizard
  const [regStep, setRegStep] = useState(1);
  const [rFname, setRFname] = useState("");
  const [rLname, setRLname] = useState("");
  const [rBday, setRBday] = useState("");
  const [rNat, setRNat] = useState("");
  const [rEmail, setREmail] = useState("");
  const [rPhone, setRPhone] = useState("");
  const [rNr, setRNr] = useState("");
  const [rPos, setRPos] = useState("");
  const [rTeam, setRTeam] = useState("");
  const [rCs, setRCs] = useState("");
  const [rCe, setRCe] = useState("");
  const [rLic, setRLic] = useState("");

  // Injury modal
  const [injModal, setInjModal] = useState(false);
  const [injPlayer, setInjPlayer] = useState("");
  const [injType, setInjType] = useState("Lëndim muskuli");
  const [injDate, setInjDate] = useState("");
  const [injReturn, setInjReturn] = useState("");
  const [injStatus, setInjStatus] = useState("Lënduar");
  const [injNotes, setInjNotes] = useState("");

  // Rating modal
  const [ratModal, setRatModal] = useState(false);
  const [ratPlayer, setRatPlayer] = useState("");
  const [ratTek, setRatTek] = useState(8);
  const [ratFiz, setRatFiz] = useState(7.5);
  const [ratTak, setRatTak] = useState(7.2);
  const [ratQend, setRatQend] = useState(9.1);
  const [ratPuna, setRatPuna] = useState(8.3);
  const [ratComment, setRatComment] = useState("");

  const navItems: { id: SubPage; label: string; icon: React.ElementType }[] = [
    { id: "regjistro", label: t("Regjistro lojtar", "Register player"), icon: UserPlus },
    { id: "lista", label: t("Lista e lojtarëve", "Player list"), icon: LayoutGrid },
    { id: "profili", label: t("Profili i lojtarit", "Player profile"), icon: User },
    { id: "statistikat", label: t("Statistikat", "Statistics"), icon: BarChart3 },
    { id: "mjekesore", label: t("Kartela mjekësore", "Medical record"), icon: Heart },
    { id: "dokumentet", label: t("Dokumentet", "Documents"), icon: FileText },
    { id: "vlereesimet", label: t("Vlerësimet", "Ratings"), icon: Star },
  ];

  const allTeams = [...new Set(players.map(p => p.team))];
  const allPositions = [...new Set(players.map(p => p.pos))];

  // ── Fetch ──────────────────────────────────────────
  useEffect(() => {
    (async () => {
      try {
        const [pRes, sRes, iRes, rRes] = await Promise.all([
          api.get("/players"), api.get("/players/stats"),
          api.get("/players/injuries"), api.get("/players/ratings"),
        ]);
        setPlayers(pRes.data);
        setStatsData(sRes.data);
        setInjuries(iRes.data);
        setRatings(rRes.data);
      } catch { /* empty */ }
      finally { setLoading(false); }
    })();
  }, []);

  const loadDocs = async (pid: string, type: string) => {
    if (!pid) { setDocs([]); return; }
    try {
      const params: Record<string, string> = {};
      if (type) params.type = type;
      const res = await api.get(`/players/${pid}/documents`, { params });
      setDocs(res.data);
    } catch { setDocs([]); }
  };

  // ── Actions ────────────────────────────────────────
  const handleRegSubmit = async () => {
    if (!rFname.trim() || !rLname.trim() || !rNr || !rPos || !rTeam) {
      showToast("Plotëso fushat e detyrueshme!"); return;
    }
    const fullName = `${rFname} ${rLname}`;
    try {
      await api.post("/players", { name: fullName, nr: parseInt(rNr), pos: rPos, team: rTeam });
      const inis = (rFname[0] || '') + (rLname[0] || '');
      const colorsList = [['#f5a62322','#ba7517'],['#3b8bd422','#185fa5'],['#1a9e5c22','#1a9e5c'],['#eeedfe','#3c3489']];
      const ci = players.length % 4;
      const newPlayer: Player = {
        id: Date.now(), ini: inis, name: fullName, nr: parseInt(rNr), pos: rPos,
        team: rTeam, status: 'Aktiv', bday: rBday || '—', nat: rNat || '—',
        email: rEmail || '—', phone: rPhone || '—', kontr: rCe || '—', lic: rLic || '',
        bg: colorsList[ci][0], tc: colorsList[ci][1], nd: 0, min: 0, gola: 0,
        asist: 0, kv: 0, kk: 0, prani: 0, vlr: 0,
      };
      setPlayers(prev => [...prev, newPlayer]);
      setStatsData(prev => ({ ...prev, total: prev.total + 1, active: prev.active + 1 }));
      setRegStep(1);
      setRFname(""); setRLname(""); setRBday(""); setRNat(""); setREmail(""); setRPhone("");
      setRNr(""); setRPos(""); setRTeam(""); setRCs(""); setRCe(""); setRLic("");
      showToast(`${fullName} u regjistrua me sukses!`);
      setSubPage("lista");
    } catch { showToast("Ndodhi një gabim."); }
  };

  const saveInjury = async () => {
    if (!injPlayer) { showToast("Zgjidh lojtarin!"); return; }
    try {
      await api.post("/players/injuries", { player: injPlayer, type: injType, date: injDate, status: injStatus, note: injNotes });
      setInjuries(prev => [{ player: injPlayer, type: injType, date: injDate || 'Sot', return: injReturn || 'E papërcaktuar', status: injStatus, note: injNotes || 'Pa shënime' }, ...prev]);
      setInjModal(false);
      showToast(`Lëndimi i ${injPlayer} u regjistrua!`);
    } catch { showToast("Ndodhi një gabim."); }
  };

  const saveRating = async () => {
    if (!ratPlayer) { showToast("Zgjidh lojtarin!"); return; }
    try {
      await api.post("/players/ratings", { player: ratPlayer, teknika: ratTek, fiziku: ratFiz, taktikat: ratTak, qend: ratQend, puna: ratPuna });
      const existing = ratings.findIndex(r => r.player === ratPlayer);
      const newRat: Rating = { player: ratPlayer, teknika: ratTek, fiziku: ratFiz, taktikat: ratTak, qend: ratQend, puna: ratPuna, comment: ratComment || 'Pa koment.', date: 'Sot' };
      if (existing >= 0) setRatings(prev => { const c = [...c]; c[existing] = newRat; return c; });
      else setRatings(prev => [...prev, newRat]);
      setRatModal(false);
      showToast(`Vlerësimi i ${ratPlayer} u ruajt!`);
    } catch { showToast("Ndodhi një gabim."); }
  };

  // ── Derived ────────────────────────────────────────
  const filteredPlayers = players.filter(p => {
    const matchSearch = !lSearch || p.name.toLowerCase().includes(lSearch.toLowerCase()) || String(p.nr).includes(lSearch);
    const matchTeam = !lTeam || p.team === lTeam;
    const matchPos = !lPos || p.pos === lPos;
    const matchStatus = !lStatus || p.status === lStatus;
    return matchSearch && matchTeam && matchPos && matchStatus;
  });

  const filteredStats = statsFilter ? players.filter(p => p.team === statsFilter) : players;

  const ratingForPlayer = (name: string) => ratings.find(r => r.player === name);

  const initBg = (bg: string) => bg || "#f5f5f4";
  const initTc = (tc: string) => tc || "#6b6b6b";

  const StatCard = ({ label, value, color }: { label: string; value: string | number; color?: string }) => (
    <div className="bg-[#f5f5f4] rounded-lg p-3">
      <div className="text-[10px] text-[#9a9a9a] uppercase tracking-wider font-semibold mb-1">{label}</div>
      <div className="text-[22px] font-bold leading-none" style={{ color: color || colors.txt }}>{value}</div>
    </div>
  );

  return (
    <div className="flex gap-3.5 min-h-[calc(100vh-130px)]">
      {/* Sidebar */}
      <aside className="hidden sm:flex flex-col w-[170px] bg-white border border-[#e5e5e5] rounded-xl p-2 gap-0.5 flex-shrink-0 h-fit shadow-sm">
        <div className="px-2 py-1.5 border-b border-[#e5e5e5] mb-1">
          <div className="text-[12px] font-bold text-[#1a1a1a]">{t("FC Prishtina")}</div>
          <div className="text-[10px] text-[#9a9a9a]">{t("Moduli: Lojtarët", "Module: Players")}</div>
        </div>
        <div className="text-[9px] font-bold text-[#9a9a9a] uppercase tracking-wider px-2 pt-1 pb-0.5">{t("Nënmodulet", "Sub-modules")}</div>
        {navItems.map(item => {
          const Icon = item.icon;
          const isActive = subPage === item.id;
          return (
            <button key={item.id} onClick={() => setSubPage(item.id)}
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

        {/* ── REGJISTRO ──────────────────────────────── */}
        {subPage === "regjistro" && (
          <div className="space-y-3">
            <div>
              <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Regjistro lojtar të ri", "Register new player")}</div>
              <div className="text-[11px] text-[#9a9a9a] mt-0.5">{t("Hapi", "Step")} {regStep} {t("nga", "of")} 3 — {regStep === 1 ? t("Të dhënat personale", "Personal data") : regStep === 2 ? t("Dokumentet", "Documents") : t("Konfirmimi", "Confirmation")}</div>
            </div>

            {/* Progress steps */}
            <div className="flex gap-1.5">
              {[1, 2, 3].map(s => (
                <div key={s} className={`flex-1 h-1 rounded-full ${
                  s < regStep ? "bg-[#1a9e5c]" : s === regStep ? "bg-[#1a9e5c88]" : "bg-[#e5e5e5]"
                }`} />
              ))}
            </div>

            {regStep === 1 && (
              <>
                <div className="grid grid-cols-1 md:grid-cols-2 gap-3 items-start">
                  <div className="bg-white border border-[#e5e5e5] rounded-xl p-3.5 shadow-sm">
                    <div className="text-[12px] font-bold text-[#1a1a1a] mb-3 border-b border-[#e5e5e5] pb-2">{t("Të dhënat personale", "Personal data")}</div>
                    <div className="space-y-2.5">
                      <div className="grid grid-cols-2 gap-2.5">
                        <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Emri", "Name")} *</label><input value={rFname} onChange={e => setRFname(e.target.value)} placeholder="p.sh. Ardit" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white" /></div>
                        <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Mbiemri", "Surname")} *</label><input value={rLname} onChange={e => setRLname(e.target.value)} placeholder="p.sh. Berisha" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] focus:bg-white" /></div>
                      </div>
                      <div className="grid grid-cols-2 gap-2.5">
                        <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Data e lindjes", "Date of birth")} *</label><input value={rBday} onChange={e => setRBday(e.target.value)} type="date" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" /></div>
                        <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Nacionaliteti", "Nationality")}</label><input value={rNat} onChange={e => setRNat(e.target.value)} placeholder="p.sh. Kosovar" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" /></div>
                      </div>
                      <div className="grid grid-cols-2 gap-2.5">
                        <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Email")}</label><input value={rEmail} onChange={e => setREmail(e.target.value)} type="email" placeholder="ardit@email.com" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" /></div>
                        <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Telefon", "Phone")}</label><input value={rPhone} onChange={e => setRPhone(e.target.value)} type="tel" placeholder="+383 44..." className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" /></div>
                      </div>
                      <div>
                        <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Fotografia", "Photo")}</label>
                        <div className="border border-dashed border-[#d0d0d0] rounded-lg p-3 text-center cursor-pointer hover:border-[#1a9e5c] bg-[#f5f5f4] text-[11px] text-[#6b6b6b] transition-colors"
                          onClick={() => showToast("Foto e ngarkuar!")}>
                          <Upload className="w-4 h-4 inline mr-1" />Ngarko foton · PNG, JPG · Max 5MB
                        </div>
                      </div>
                    </div>
                  </div>

                  <div className="bg-white border border-[#e5e5e5] rounded-xl p-3.5 shadow-sm">
                    <div className="text-[12px] font-bold text-[#1a1a1a] mb-3 border-b border-[#e5e5e5] pb-2">{t("Të dhënat sportive", "Sports data")}</div>
                    <div className="space-y-2.5">
                      <div className="grid grid-cols-2 gap-2.5">
                        <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Numri i fanellës", "Jersey number")} *</label><input value={rNr} onChange={e => setRNr(e.target.value)} type="number" placeholder="p.sh. 10" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" /></div>
                        <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Pozicioni", "Position")} *</label>
                          <select value={rPos} onChange={e => setRPos(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                            <option value="">{t("-- Zgjidh --", "-- Select --")}</option><option>PO</option><option>MB</option><option>ML</option><option>SU</option>
                          </select>
                        </div>
                      </div>
                      <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Ekipi", "Team")} *</label>
                        <select value={rTeam} onChange={e => setRTeam(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                          <option value="">{t("-- Zgjidh ekipin --", "-- Select team --")}</option>
                          {allTeams.map(t => <option key={t} value={t}>{t}</option>)}
                        </select>
                      </div>
                      <div className="grid grid-cols-2 gap-2.5">
                        <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Fillimi kontratës", "Contract start")}</label><input value={rCs} onChange={e => setRCs(e.target.value)} type="date" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" /></div>
                        <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Mbarimi kontratës", "Contract end")}</label><input value={rCe} onChange={e => setRCe(e.target.value)} type="date" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" /></div>
                      </div>
                      <div>
                        <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Nr. licencës / kartela federale", "License no. / federal card")}</label>
                        <input value={rLic} onChange={e => setRLic(e.target.value)} placeholder="p.sh. FFK-2024-0234" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" />
                        <div className="text-[10px] text-[#9a9a9a] mt-0.5">Lëhet bosh nëse nuk është licencuar ende</div>
                      </div>
                    </div>
                  </div>
                </div>
                <div className="flex gap-2">
                  <button onClick={() => setSubPage("lista")} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">{t("Anulo", "Cancel")}</button>
                  <button onClick={() => {
                    if (!rFname.trim() || !rLname.trim() || !rNr || !rPos || !rTeam) { showToast("Plotëso fushat e detyrueshme!"); return; }
                    setRegStep(2);
                  }} className="ml-auto px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">{t("Vazhdo → Dokumentet", "Continue → Documents")}</button>
                </div>
              </>
            )}

            {regStep === 2 && (
              <>
                <div className="bg-white border border-[#e5e5e5] rounded-xl p-3.5 shadow-sm">
                  <div className="flex items-center justify-between border-b border-[#e5e5e5] pb-2 mb-3">
                    <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Dokumentet", "Documents")}</span>
                    <span className="text-[11px] text-[#9a9a9a]">Opsional — mund të shtohen edhe më vonë</span>
                  </div>
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    {["Kontrata", "Kartela federale / licenca", "Pasaporta / Letërnjoftimi", "Çertifikata e lindjes"].map(d => (
                      <div key={d}>
                        <label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{d}</label>
                        <div className="border border-dashed border-[#d0d0d0] rounded-lg p-3 text-center cursor-pointer hover:border-[#1a9e5c] bg-[#f5f5f4] text-[11px] text-[#6b6b6b] transition-colors"
                          onClick={() => showToast(`${d} u ngarkua!`)}>
                          <Upload className="w-4 h-4 inline mr-1" />Ngarko PDF
                        </div>
                      </div>
                    ))}
                  </div>
                </div>
                <div className="flex gap-2">
                  <button onClick={() => setRegStep(1)} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">{t("← Kthehu", "← Back")}</button>
                  <button onClick={() => setRegStep(3)} className="ml-auto px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">{t("Vazhdo → Konfirmimi", "Continue → Confirmation")}</button>
                </div>
              </>
            )}

            {regStep === 3 && (
              <>
                <div className="bg-white border border-[#e5e5e5] rounded-xl p-3.5 shadow-sm">
                  <div className="text-[12px] font-bold text-[#1a1a1a] mb-3 border-b border-[#e5e5e5] pb-2">{t("Konfirmo regjistrimin", "Confirm registration")}</div>
                  <div className="space-y-1.5">
                    {[
                      ["Emri i plotë", `${rFname} ${rLname}`],
                      ["Nr. fanellës", rNr], ["Pozicioni", rPos], ["Ekipi", rTeam],
                    ].map(([label, val]) => (
                      <div key={String(label)} className="flex justify-between items-center border-b border-[#e5e5e5] pb-1">
                        <span className="text-[11px] text-[#6b6b6b]">{label}</span>
                        <span className="text-[12px] font-medium text-[#1a1a1a]">{val}</span>
                      </div>
                    ))}
                  </div>
                </div>
                <div className="flex gap-2">
                  <button onClick={() => setRegStep(2)} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">{t("← Kthehu", "← Back")}</button>
                  <button onClick={handleRegSubmit} className="ml-auto px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">{t("Regjistro lojtar", "Register player")}</button>
                </div>
              </>
            )}
          </div>
        )}

        {/* ── LISTA ──────────────────────────────────── */}
        {subPage === "lista" && (
          <div className="space-y-3">
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Lista e lojtarëve", "Player list")}</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">{statsData.total} lojtarë gjithsej</div>
              </div>
              <button onClick={() => setSubPage("regjistro")} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88 transition-opacity whitespace-nowrap">
                <UserPlus className="w-3 h-3 inline mr-1" />{t("Regjistro lojtar", "Register player")}
              </button>
            </div>

            <div className="grid grid-cols-2 md:grid-cols-4 gap-2.5">
              <StatCard label={t("Gjithsej", "Total")} value={statsData.total} />
              <StatCard label={t("Aktivë", "Active")} value={statsData.active} color="#1a9e5c" />
              <StatCard label={t("Lënduar", "Injured")} value={statsData.injured} color="#e24b4a" />
              <StatCard label={t("Pezulluar", "Suspended")} value={statsData.suspended} color="#f5a623" />
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              <div className="flex gap-2 p-2.5 border-b border-[#e5e5e5] flex-wrap bg-[#f5f5f4]">
                <div className="flex-1 min-w-[120px]">
                  <div className="flex items-center gap-1 px-2 py-1 rounded-lg border border-[#d0d0d0] bg-white text-[12px]">
                    <Search className="w-3 h-3 text-[#9a9a9a]" />
                    <input value={lSearch} onChange={e => setLSearch(e.target.value)} placeholder={t("Kërko emër ose nr. fanelle...", "Search name or jersey no...")} className="w-full bg-transparent outline-none text-[12px] text-[#1a1a1a]" />
                  </div>
                </div>
                <select value={lTeam} onChange={e => setLTeam(e.target.value)} className="px-2 py-1 rounded-lg border border-[#d0d0d0] bg-white text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option value="">{t("Të gjitha ekipet", "All teams")}</option>
                  {allTeams.map(t => <option key={t} value={t}>{t}</option>)}
                </select>
                <select value={lPos} onChange={e => setLPos(e.target.value)} className="px-2 py-1 rounded-lg border border-[#d0d0d0] bg-white text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option value="">{t("Të gjitha pozicionet", "All positions")}</option>
                  {allPositions.map(p => <option key={p} value={p}>{p}</option>)}
                </select>
                <select value={lStatus} onChange={e => setLStatus(e.target.value)} className="px-2 py-1 rounded-lg border border-[#d0d0d0] bg-white text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option value="">{t("Të gjitha statuset", "All statuses")}</option>
                  <option>Aktiv</option><option>Lënduar</option><option>Pezulluar</option>
                </select>
              </div>
              <div className="overflow-x-auto">
                <table className="w-full">
                  <thead>
                    <tr className="text-[10px] text-[#9a9a9a] uppercase tracking-wider border-b border-[#e5e5e5]">
                      <th className="text-left py-2 px-3 font-medium"></th>
                      <th className="text-left py-2 px-3 font-medium">{t("Nr", "No.")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Emri", "Name")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Pozicioni", "Position")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Ekipi", "Team")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Statusi", "Status")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Kontr. skadon", "Contract expires")}</th>
                      <th className="text-left py-2 px-3 font-medium"></th>
                    </tr>
                  </thead>
                  <tbody>
                    {loading ? (
                      <tr><td colSpan={8} className="py-4 text-center text-[12px] text-[#9a9a9a]">{t("Duke u ngarkuar...", "Loading...")}</td></tr>
                    ) : filteredPlayers.length === 0 ? (
                      <tr><td colSpan={8} className="py-4 text-center text-[12px] text-[#9a9a9a]">{t("Asnjë lojtar", "No players")}</td></tr>
                    ) : (
                      filteredPlayers.map(p => (
                        <tr key={p.id} className="border-b border-[#e5e5e5] last:border-none hover:bg-[#f5f5f4] cursor-pointer" onClick={() => { setSelectedPlayer(p); setSubPage("profili"); }}>
                          <td className="py-1.5 px-3">
                            <div className="w-7 h-7 rounded-full text-[9px] font-bold flex items-center justify-center" style={{ background: initBg(p.bg), color: initTc(p.tc) }}>{p.ini}</div>
                          </td>
                          <td className="py-1.5 px-3 text-[12px] font-bold text-[#1a1a1a]">{p.nr}</td>
                          <td className="py-1.5 px-3 text-[12px] font-medium text-[#1a1a1a]">{p.name}</td>
                          <td className="py-1.5 px-3">{posPill(p.pos)}</td>
                          <td className="py-1.5 px-3 text-[12px] text-[#6b6b6b]">{p.team}</td>
                          <td className="py-1.5 px-3">{statusPill(p.status)}</td>
                          <td className="py-1.5 px-3 text-[11px] text-[#6b6b6b]">{p.kontr}</td>
                          <td className="py-1.5 px-3">
                            <button onClick={(e) => { e.stopPropagation(); setSelectedPlayer(p); setSubPage("profili"); }} className="px-2 py-0.5 rounded-lg text-[10px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">Profili</button>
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

        {/* ── PROFILI ────────────────────────────────── */}
        {subPage === "profili" && (
          <div className="space-y-3">
            <div>
              <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Profili i lojtarit", "Player profile")}</div>
              <div className="text-[11px] text-[#9a9a9a] mt-0.5">{t("Zgjidh lojtarin nga lista", "Select player from list")}</div>
            </div>

            <div className="flex gap-2 flex-wrap">
              {players.slice(0, 8).map(p => (
                <button key={p.id} onClick={() => setSelectedPlayer(p)}
                  className={`px-2.5 py-1 rounded-lg text-[11px] font-medium transition-colors ${
                    selectedPlayer?.id === p.id
                      ? "bg-[#1a9e5c] text-white"
                      : "bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]"
                  }`}
                  style={selectedPlayer?.id !== p.id ? { borderLeft: `3px solid ${initTc(p.tc)}`, borderRadius: "0 8px 8px 0" } : {}}
                >
                  {p.name}
                </button>
              ))}
            </div>

            {!selectedPlayer ? (
              <div className="bg-white border border-[#e5e5e5] rounded-xl p-8 text-center text-[13px] text-[#9a9a9a] shadow-sm">
                {t("Zgjidh një lojtar nga lista për të parë profilin.", "Select a player from the list to view profile.")}
              </div>
            ) : (
              <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
                <div className="flex items-center justify-between px-3.5 py-2.5 border-b border-[#e5e5e5]">
                  <div className="flex items-center gap-2.5">
                    <div className="w-10 h-10 rounded-full text-[14px] font-bold flex items-center justify-center border-2" style={{ background: initBg(selectedPlayer.bg), color: initTc(selectedPlayer.tc), borderColor: `${initTc(selectedPlayer.tc)}44` }}>
                      {selectedPlayer.ini}
                    </div>
                    <div>
                      <div className="text-[14px] font-bold text-[#1a1a1a]">{selectedPlayer.name}</div>
                      <div className="text-[10px] text-[#9a9a9a]">Nr. {selectedPlayer.nr} · {selectedPlayer.team}</div>
                    </div>
                    <div className="flex gap-1 ml-2">{statusPill(selectedPlayer.status)}{posPill(selectedPlayer.pos)}</div>
                  </div>
                  <button onClick={() => showToast("Duke hapur editimin...")} className="px-2 py-1 rounded-lg text-[11px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">{t("Edito", "Edit")}</button>
                </div>
                <div className="p-3.5">
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div className="space-y-1.5">
                      {[
                        ["Data e lindjes", selectedPlayer.bday],
                        ["Nacionaliteti", selectedPlayer.nat],
                        ["Email", selectedPlayer.email, "text-[#185fa5] text-[11px]"],
                        ["Telefon", selectedPlayer.phone],
                        ["Kontrata skadon", selectedPlayer.kontr, selectedPlayer.kontr === "30/06/2025" ? "text-[#e24b4a]" : ""],
                        ["Licenca", selectedPlayer.lic || "Pa licencë", selectedPlayer.lic ? "" : "text-[#9a9a9a]"],
                      ].map(([label, val, extra]) => (
                        <div key={String(label)} className="flex justify-between items-center border-b border-[#e5e5e5] pb-1">
                          <span className="text-[11px] text-[#6b6b6b]">{label}</span>
                          <span className={`text-[12px] font-medium text-[#1a1a1a] ${extra || ""}`}>{val}</span>
                        </div>
                      ))}
                    </div>
                    <div>
                      <div className="text-[11px] font-bold text-[#6b6b6b] mb-2">{t("Statistikat këtë sezon", "Statistics this season")}</div>
                      <div className="grid grid-cols-4 gap-1.5">
                        {[
                          { label: "Ndeshje", val: String(selectedPlayer.nd) },
                          { label: "Gola", val: String(selectedPlayer.gola), color: "#1a9e5c" },
                          { label: "Asiste", val: String(selectedPlayer.asist), color: "#185fa5" },
                          { label: "Vlerësimi", val: String(selectedPlayer.vlr.toFixed(1)), color: "#ba7517" },
                        ].map(s => (
                          <div key={s.label} className="bg-[#f5f5f4] rounded-lg p-2">
                            <div className="text-[9px] text-[#9a9a9a] uppercase tracking-wider">{s.label}</div>
                            <div className="text-[18px] font-bold" style={{ color: s.color || colors.txt }}>{s.val}</div>
                          </div>
                        ))}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            )}
          </div>
        )}

        {/* ── STATISTIKAT ────────────────────────────── */}
        {subPage === "statistikat" && (
          <div className="space-y-3">
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Statistikat e lojtarëve", "Player statistics")}</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">{t("Sezoni 2024/25", "Season 2024/25")}</div>
              </div>
              <select value={statsFilter} onChange={e => setStatsFilter(e.target.value)} className="px-2 py-1.5 rounded-lg border border-[#d0d0d0] bg-white text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                <option value="">{t("Të gjitha ekipet", "All teams")}</option>
                {allTeams.map(t => <option key={t} value={t}>{t}</option>)}
              </select>
            </div>
            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              <div className="px-3.5 py-2.5 border-b border-[#e5e5e5]"><span className="text-[12px] font-bold text-[#1a1a1a]">{t("Statistikat individuale", "Individual statistics")}</span></div>
              <div className="overflow-x-auto">
                <table className="w-full">
                  <thead>
                    <tr className="text-[10px] text-[#9a9a9a] uppercase tracking-wider border-b border-[#e5e5e5]">
                      <th className="text-left py-2 px-3 font-medium">{t("Lojtari", "Player")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Ekipi", "Team")}</th>
                      <th className="text-left py-2 px-3 font-medium">Nd</th>
                      <th className="text-left py-2 px-3 font-medium">Min</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Gola", "Goals")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Asiste", "Assists")}</th>
                      <th className="text-left py-2 px-3 font-medium">KV</th>
                      <th className="text-left py-2 px-3 font-medium">KK</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Prani %", "Attendance %")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Vlerësimi", "Rating")}</th>
                    </tr>
                  </thead>
                  <tbody>
                    {filteredStats.length === 0 ? (
                      <tr><td colSpan={10} className="py-4 text-center text-[12px] text-[#9a9a9a]">{t("Nuk ka statistika.", "No statistics.")}</td></tr>
                    ) : (
                      filteredStats.map(p => {
                        const vc = p.vlr >= 8 ? "#1a9e5c" : p.vlr >= 7 ? "#ba7517" : "#e24b4a";
                        return (
                          <tr key={p.id} className="border-b border-[#e5e5e5] last:border-none hover:bg-[#f5f5f4]">
                            <td className="py-1.5 px-3">
                              <div className="flex items-center gap-2">
                                <div className="w-6 h-6 rounded-full text-[9px] font-bold flex items-center justify-center" style={{ background: initBg(p.bg), color: initTc(p.tc) }}>{p.ini}</div>
                                <span className="text-[12px] font-medium text-[#1a1a1a]">{p.name}</span>
                              </div>
                            </td>
                            <td className="py-1.5 px-3 text-[12px] text-[#6b6b6b]">{p.team}</td>
                            <td className="py-1.5 px-3 text-[12px] text-[#6b6b6b]">{p.nd}</td>
                            <td className="py-1.5 px-3 text-[12px] text-[#6b6b6b]">{p.min}</td>
                            <td className="py-1.5 px-3 text-[12px] font-medium text-[#1a9e5c]">{p.gola}</td>
                            <td className="py-1.5 px-3 text-[12px] font-medium text-[#185fa5]">{p.asist}</td>
                            <td className="py-1.5 px-3 text-[12px] text-[#f5a623]">{p.kv}</td>
                            <td className="py-1.5 px-3 text-[12px] text-[#e24b4a]">{p.kk}</td>
                            <td className="py-1.5 px-3">
                              <div className="flex items-center gap-2">
                                <div className="w-12 h-1.5 rounded-full bg-[#eeede8]">
                                  <div className="h-1.5 rounded-full bg-[#1a9e5c]" style={{ width: `${p.prani}%` }} />
                                </div>
                                <span className="text-[11px] text-[#6b6b6b]">{p.prani}%</span>
                              </div>
                            </td>
                            <td className="py-1.5 px-3 text-[12px] font-bold" style={{ color: vc }}>{p.vlr.toFixed(1)}</td>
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

        {/* ── MJEKËSORE ──────────────────────────────── */}
        {subPage === "mjekesore" && (
          <div className="space-y-3">
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Kartela mjekësore", "Medical record")}</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">Statusi shëndetësor i lojtarëve</div>
              </div>
              <button onClick={() => setInjModal(true)} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88 transition-opacity whitespace-nowrap">
                <Plus className="w-3 h-3 inline mr-1" />{t("Regjistro lëndim", "Register injury")}
              </button>
            </div>

            <div className="grid grid-cols-3 gap-2.5">
              <StatCard label={t("Aktivë", "Active")} value={statsData.active} color="#1a9e5c" />
              <StatCard label={t("Lënduar", "Injured")} value={statsData.injured} color="#e24b4a" />
              <StatCard label={t("Në rehabilitim", "In rehabilitation")} value={injuries.filter(i => i.status === 'Rehabilitim').length || 2} color="#f5a623" />
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl p-3.5 shadow-sm">
              <div className="text-[12px] font-bold text-[#1a1a1a] mb-3 border-b border-[#e5e5e5] pb-2">{t("Lojtarët me probleme mjekësore", "Players with medical issues")}</div>
              {injuries.length === 0 ? (
                <div className="text-[12px] text-[#9a9a9a] py-4 text-center">{t("Nuk ka lëndime të regjistruara.", "No injuries recorded.")}</div>
              ) : (
                <div className="space-y-2">
                  {injuries.map((inj, i) => (
                    <div key={i} className="flex items-start gap-2.5 py-2 border-b border-[#e5e5e5] last:border-none">
                      <div className="flex-1">
                        <div className="flex items-center gap-2 mb-0.5">
                          <span className="text-[12px] font-bold text-[#1a1a1a]">{inj.player}</span>
                          <Pill variant={inj.status === 'Lënduar' ? 'r' : 'y'}>{inj.status}</Pill>
                        </div>
                        <div className="text-[11px] text-[#6b6b6b]">{inj.type}</div>
                        <div className="text-[10px] text-[#9a9a9a] mt-0.5">Lëndim: {inj.date} · Kthim: {inj.return}</div>
                        <div className="text-[11px] text-[#6b6b6b] italic mt-0.5">"{inj.note}"</div>
                      </div>
                      <button onClick={() => showToast('Duke hapur kartelën mjekësore...')} className="px-2 py-1 rounded-lg text-[10px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4] flex-shrink-0">{t("Detajet", "Details")}</button>
                    </div>
                  ))}
                </div>
              )}
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
              <div className="px-3.5 py-2.5 border-b border-[#e5e5e5]">
                <span className="text-[12px] font-bold text-[#1a1a1a]">{t("Historia e lëndimeve — Sezoni 2024/25", "Injury history — Season 2024/25")}</span>
              </div>
              <div className="overflow-x-auto">
                <table className="w-full">
                  <thead>
                    <tr className="text-[10px] text-[#9a9a9a] uppercase tracking-wider border-b border-[#e5e5e5]">
                      <th className="text-left py-2 px-3 font-medium">{t("Lojtari", "Player")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Lëndimi", "Injury")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Data", "Date")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Kthimi", "Return")}</th>
                      <th className="text-left py-2 px-3 font-medium">{t("Statusi", "Status")}</th>
                    </tr>
                  </thead>
                  <tbody>
                    {injuries.map((inj, i) => (
                      <tr key={i} className="border-b border-[#e5e5e5] last:border-none hover:bg-[#f5f5f4]">
                        <td className="py-2 px-3 text-[12px] font-medium text-[#1a1a1a]">{inj.player}</td>
                        <td className="py-2 px-3 text-[11px] text-[#6b6b6b]">{inj.type}</td>
                        <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{inj.date}</td>
                        <td className="py-2 px-3 text-[12px] text-[#6b6b6b]">{inj.return}</td>
                        <td className="py-2 px-3"><Pill variant={inj.status === 'Lënduar' ? 'r' : 'y'}>{inj.status}</Pill></td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        )}

        {/* ── DOKUMENTET ─────────────────────────────── */}
        {subPage === "dokumentet" && (
          <div className="space-y-3">
            <div>
              <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Dokumentet", "Documents")}</div>
              <div className="text-[11px] text-[#9a9a9a] mt-0.5">Kontratat dhe dokumentet zyrtare të lojtarëve</div>
            </div>

            <div className="bg-white border border-[#e5e5e5] rounded-xl shadow-sm">
              <div className="flex gap-2 p-2.5 border-b border-[#e5e5e5] flex-wrap bg-[#f5f5f4]">
                <select value={docPlayerId} onChange={e => { setDocPlayerId(e.target.value); loadDocs(e.target.value, docType); }} className="flex-1 px-2 py-1 rounded-lg border border-[#d0d0d0] bg-white text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option value="">{t("— Zgjidh lojtarin —", "— Select player —")}</option>
                  {players.map(p => <option key={p.id} value={p.id}>{p.name}</option>)}
                </select>
                <select value={docType} onChange={e => { setDocType(e.target.value); loadDocs(docPlayerId, e.target.value); }} className="flex-1 px-2 py-1 rounded-lg border border-[#d0d0d0] bg-white text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option value="">{t("Të gjitha llojet", "All types")}</option>
                  <option>Kontrata</option><option>Licenca</option><option>Pasaporta</option><option>Çertifikata</option>
                </select>
              </div>
              <div className="p-3.5">
                {!docPlayerId ? (
                  <div className="text-center py-5 text-[12px] text-[#9a9a9a]">{t("Zgjidh lojtarin për të parë dokumentet", "Select a player to view documents")}</div>
                ) : docs.length === 0 ? (
                  <div className="text-center py-5 text-[12px] text-[#9a9a9a]">{t("Nuk ka dokumente për këtë lojtar.", "No documents for this player.")}</div>
                ) : (
                  <div className="space-y-2">
                    <div className="text-[12px] font-medium text-[#1a1a1a] mb-2">
                      {players.find(p => String(p.id) === docPlayerId)?.name} · {docType || "Të gjitha dokumentet"} ({docs.length})
                    </div>
                    {docs.map((d, i) => (
                      <div key={i} className="flex items-center gap-2.5 py-2 border-b border-[#e5e5e5] last:border-none">
                        <div className="w-8 h-8 rounded-lg bg-[#f5f5f4] flex items-center justify-center flex-shrink-0">
                          <FileText className="w-3.5 h-3.5 text-[#9a9a9a]" />
                        </div>
                        <div className="flex-1">
                          <div className="text-[12px] font-medium text-[#1a1a1a]">{d.name}</div>
                          <div className="text-[10px] text-[#9a9a9a]">{d.type} · Ngarkuar: {d.date} · Skadon: {d.skad}</div>
                        </div>
                        <Pill variant={d.status === 'valid' ? 'g' : 'r'}>{d.status === 'valid' ? 'Valid' : 'Skadon shpejt'}</Pill>
                        <button onClick={() => showToast('Duke shkarkuar...')} className="px-2 py-1 rounded-lg text-[10px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]"><Download className="w-3 h-3" /></button>
                        <button onClick={() => showToast('Duke hapur...')} className="px-2 py-1 rounded-lg text-[10px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]"><Eye className="w-3 h-3" /></button>
                      </div>
                    ))}
                  </div>
                )}
              </div>
            </div>
          </div>
        )}

        {/* ── VLERËSIMET ─────────────────────────────── */}
        {subPage === "vlereesimet" && (
          <div className="space-y-3">
            <div className="flex items-start justify-between gap-3 flex-wrap">
              <div>
                <div className="text-[19px] font-bold text-[#1a1a1a]">{t("Vlerësimet e trajnerit", "Coach ratings")}</div>
                <div className="text-[11px] text-[#9a9a9a] mt-0.5">Performanca individuale sipas kategorive</div>
              </div>
              <button onClick={() => setRatModal(true)} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88 transition-opacity whitespace-nowrap">
                <Star className="w-3 h-3 inline mr-1" />{t("Vlerësim i ri", "New rating")}
              </button>
            </div>

            <div className="flex gap-2 flex-wrap">
              {players.slice(0, 6).map(p => (
                <button key={p.id} onClick={() => setSelectedRatingPlayer(p)}
                  className={`px-2.5 py-1 rounded-lg text-[11px] font-medium transition-colors ${
                    selectedRatingPlayer?.id === p.id
                      ? "bg-[#1a9e5c] text-white"
                      : "bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]"
                  }`}
                  style={selectedRatingPlayer?.id !== p.id ? { borderLeft: `3px solid ${initTc(p.tc)}`, borderRadius: "0 8px 8px 0" } : {}}
                >
                  {p.name}
                </button>
              ))}
            </div>

            {!selectedRatingPlayer ? (
              <div className="bg-white border border-[#e5e5e5] rounded-xl p-8 text-center text-[13px] text-[#9a9a9a] shadow-sm">
                {t("Zgjidh një lojtar për të parë vlerësimet.", "Select a player to view ratings.")}
              </div>
            ) : (() => {
              const v = ratingForPlayer(selectedRatingPlayer.name);
              if (!v) {
                return (
                  <div className="bg-white border border-[#e5e5e5] rounded-xl p-8 text-center shadow-sm">
                    <div className="text-[12px] text-[#9a9a9a] mb-3">{t("Nuk ka vlerësim për", "No rating for")} {selectedRatingPlayer.name}</div>
                    <button onClick={() => { setRatPlayer(selectedRatingPlayer.name); setRatModal(true); }} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">
                      <Plus className="w-3 h-3 inline mr-1" />{t("Shto vlerësim", "Add rating")}
                    </button>
                  </div>
                );
              }
              const avg = ((v.teknika + v.fiziku + v.taktikat + v.qend + v.puna) / 5).toFixed(1);
              const bar = (val: number) => (
                <div className="flex items-center gap-2 mb-1.5">
                  <div className="flex-1 h-2 rounded-full bg-[#eeede8]">
                    <div className="h-2 rounded-full bg-[#1a9e5c]" style={{ width: `${val * 10}%` }} />
                  </div>
                  <span className="text-[12px] font-bold text-[#1a1a1a] min-w-[30px] text-right">{val.toFixed(1)}</span>
                </div>
              );
              return (
                <div className="bg-white border border-[#e5e5e5] rounded-xl overflow-hidden shadow-sm">
                  <div className="flex items-center justify-between px-3.5 py-2.5 border-b border-[#e5e5e5]">
                    <div className="flex items-center gap-2">
                      <div className="w-7 h-7 rounded-full text-[9px] font-bold flex items-center justify-center" style={{ background: initBg(selectedRatingPlayer.bg), color: initTc(selectedRatingPlayer.tc) }}>{selectedRatingPlayer.ini}</div>
                      <span className="text-[12px] font-bold text-[#1a1a1a]">{selectedRatingPlayer.name}</span>
                      <span className="text-[10px] text-[#9a9a9a]">{v.date}</span>
                      <span className="text-[18px] font-bold text-[#ba7517]">{avg}</span>
                    </div>
                    <button onClick={() => { setRatPlayer(selectedRatingPlayer.name); setRatModal(true); }} className="px-2 py-1 rounded-lg text-[10px] font-medium bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">
                      <Plus className="w-3 h-3 inline mr-0.5" />{t("Vlerësim i ri", "New rating")}
                    </button>
                  </div>
                  <div className="p-3.5">
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <div>
                        <div className="text-[11px] font-bold text-[#6b6b6b] mb-2">{t("Vlerësimet sipas kategorive", "Ratings by category")}</div>
                        {[
                          [t("Teknika", "Technique"), v.teknika], [t("Fiziku", "Physique"), v.fiziku],
                          [t("Taktikat", "Tactics"), v.taktikat], [t("Qëndrueshmëria", "Endurance"), v.qend],
                          [t("Puna ekipore", "Teamwork"), v.puna],
                        ].map(([label, val]) => (
                          <div key={String(label)} className="flex items-center gap-2 mb-1.5">
                            <span className="text-[11px] text-[#6b6b6b] min-w-[90px]">{label}</span>
                            <div className="flex-1">{bar(val as number)}</div>
                          </div>
                        ))}
                      </div>
                      <div>
                        <div className="text-[11px] font-bold text-[#6b6b6b] mb-2">{t("Komenti i trajnerit", "Coach comment")}</div>
                        <div className="bg-[#f5f5f4] rounded-lg p-2.5 text-[12px] text-[#6b6b6b] italic border-l-[3px] border-[#1a9e5c]">
                          "{v.comment}"
                        </div>
                        <div className="text-[11px] font-bold text-[#6b6b6b] mt-3 mb-1.5">Historia</div>
                        <div className="bg-[#f5f5f4] rounded-lg p-2">
                          <div className="flex justify-between">
                            <span className="text-[11px] text-[#6b6b6b]">{v.date}</span>
                            <span className="text-[15px] font-bold text-[#ba7517]">{avg}</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              );
            })()}
          </div>
        )}

      </div>

      {/* ── Injury modal ────────────────────────────── */}
      {injModal && (
        <div className="fixed inset-0 bg-black/45 flex items-center justify-center z-50" onClick={e => { if (e.target === e.currentTarget) setInjModal(false); }}>
          <div className="bg-white rounded-xl border border-[#d0d0d0] p-5 w-[400px] shadow-xl">
            <h3 className="text-[14px] font-bold mb-4 text-[#1a1a1a]">{t("Regjistro lëndim", "Register injury")}</h3>
            <div className="space-y-2.5">
              <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Lojtari *</label>
                <select value={injPlayer} onChange={e => setInjPlayer(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option value="">{t("-- Zgjidh lojtarin --", "-- Select player --")}</option>
                  {players.map(p => <option key={p.id} value={p.name}>{p.name}</option>)}
                </select>
              </div>
              <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Lloji i lëndimit *</label>
                <select value={injType} onChange={e => setInjType(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option>Lëndim muskuli</option><option>Thyerje</option><option>Çezim</option><option>Lëndim koke</option><option>Tjetër</option>
                </select>
              </div>
              <div className="grid grid-cols-2 gap-2.5">
                <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Data e lëndimit</label><input value={injDate} onChange={e => setInjDate(e.target.value)} type="date" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" /></div>
                <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Kthimi i pritshëm</label><input value={injReturn} onChange={e => setInjReturn(e.target.value)} type="date" className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]" /></div>
              </div>
              <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Statusi</label>
                <select value={injStatus} onChange={e => setInjStatus(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option>Lënduar</option><option>Në rehabilitim</option>
                </select>
              </div>
              <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Shënime nga mjeku</label>
                <textarea value={injNotes} onChange={e => setInjNotes(e.target.value)} placeholder="Rekomandime..." className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] resize-vertical min-h-[60px]" />
              </div>
            </div>
            <div className="flex gap-2 justify-end mt-4">
              <button onClick={() => setInjModal(false)} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">{t("Anulo", "Cancel")}</button>
              <button onClick={saveInjury} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">{t("Regjistro", "Register")}</button>
            </div>
          </div>
        </div>
      )}

      {/* ── Rating modal ────────────────────────────── */}
      {ratModal && (
        <div className="fixed inset-0 bg-black/45 flex items-center justify-center z-50" onClick={e => { if (e.target === e.currentTarget) setRatModal(false); }}>
          <div className="bg-white rounded-xl border border-[#d0d0d0] p-5 w-[400px] shadow-xl">
            <h3 className="text-[14px] font-bold mb-4 text-[#1a1a1a]">{t("Vlerësim i ri", "New rating")}</h3>
            <div className="space-y-2.5">
              <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">Lojtari *</label>
                <select value={ratPlayer} onChange={e => setRatPlayer(e.target.value)} className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c]">
                  <option value="">{t("-- Zgjidh lojtarin --", "-- Select player --")}</option>
                  {players.map(p => <option key={p.id} value={p.name}>{p.name}</option>)}
                </select>
              </div>
              <div className="space-y-1.5">
                {[
                  { id: "vl-teknika", label: t("Teknika", "Technique"), val: ratTek, set: setRatTek },
                  { id: "vl-fiziku", label: t("Fiziku", "Physique"), val: ratFiz, set: setRatFiz },
                  { id: "vl-taktikat", label: t("Taktikat", "Tactics"), val: ratTak, set: setRatTak },
                  { id: "vl-qend", label: t("Qëndrueshmëria", "Endurance"), val: ratQend, set: setRatQend },
                  { id: "vl-puna", label: t("Puna ekipore", "Teamwork"), val: ratPuna, set: setRatPuna },
                ].map(r => (
                  <div key={r.id} className="flex items-center gap-2">
                    <span className="text-[11px] text-[#6b6b6b] min-w-[90px]">{r.label}</span>
                    <input type="range" min="1" max="10" step="0.1" value={r.val}
                      onChange={e => r.set(parseFloat(e.target.value))}
                      className="flex-1 accent-[#1a9e5c]" />
                    <span className="text-[12px] font-bold text-[#1a1a1a] min-w-[30px] text-right">{r.val.toFixed(1)}</span>
                  </div>
                ))}
              </div>
              <div><label className="block text-[11px] font-bold text-[#6b6b6b] mb-1">{t("Komenti i trajnerit", "Coach comment")}</label>
                <textarea value={ratComment} onChange={e => setRatComment(e.target.value)} placeholder="Vërejtje dhe rekomandime..." className="w-full px-2.5 py-1.5 rounded-lg border border-[#d0d0d0] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] focus:outline-none focus:border-[#1a9e5c] resize-vertical min-h-[60px]" />
              </div>
            </div>
            <div className="flex gap-2 justify-end mt-4">
              <button onClick={() => setRatModal(false)} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-white text-[#6b6b6b] border border-[#d0d0d0] hover:bg-[#f5f5f4]">{t("Anulo", "Cancel")}</button>
              <button onClick={saveRating} className="px-3 py-1.5 rounded-lg text-[12px] font-bold bg-[#1a9e5c] text-white hover:opacity-88">{t("Ruaj vlerësimin", "Save rating")}</button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
