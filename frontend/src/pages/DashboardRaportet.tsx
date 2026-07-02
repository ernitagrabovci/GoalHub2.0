import { useEffect, useState } from "react";
import { Download, FileText, Filter } from "lucide-react";
import { useLanguage } from "@/i18n/LanguageContext";
import api from "@/lib/api";

type SubPage = "lojtaret" | "ndeshjet" | "financiare" | "aktiviteti";

interface PlayerRep { name: string; team: string; pos: string; matches: number; goals: number; assists: number; minutes: number; yellow: number; red: number; attendance: number; rating: number; }
interface MatchRep { opponent: string; competition: string; result: string; goals_for: number; goals_against: number; status: string; }
interface ActivityLog { dot: string; text: string; time: string; type: string; }

const colors = { green: "#1a9e5c", greenL: "#e8f7f0", red: "#e24b4a", yellow: "#f5a623", blue: "#185fa5", txt: "#1a1a1a", txt2: "#666", txt3: "#999", bg: "#ffffff", bg2: "#f5f5f4", bg3: "#eeede8" };

const pillCls = (v: string) => {
  const m: Record<string, string> = { g: "bg-[#1a9e5c18] text-[#0d6b3e]", r: "bg-[#e24b4a18] text-[#a32d2d]", y: "bg-[#f5a62318] text-[#633806]", b: "bg-[#3b8bd418] text-[#0c447c]", gr: "bg-[#eeede8] text-[#666]" };
  return `inline-block rounded-full text-[10px] font-medium px-2 py-[2px] ${m[v] || m.gr}`;
};

const scardCls = "bg-[#f5f5f4] rounded-lg p-[10px_12px]";
const slabelCls = "text-[10px] text-[#999] uppercase tracking-[.06em] mb-[3px]";
const svalCls = "text-[22px] font-medium text-[#1a1a1a] leading-none";
const fselCls = "px-[10px] py-[6px] rounded-lg border border-[#ddd] bg-[#f5f5f4] text-[12px] text-[#1a1a1a] outline-none";

export default function DashboardRaportet({ showToast }: { showToast: (msg: string) => void }) {
  const { t } = useLanguage();
  const [subPage, setSubPage] = useState<SubPage>("lojtaret");
  const [loading, setLoading] = useState(true);
  const [players, setPlayers] = useState<PlayerRep[]>([]);
  const [attendanceTrend, setAttendanceTrend] = useState<{ labels: string[]; present: number[]; absent: number[] } | null>(null);
  const [goalsByPos, setGoalsByPos] = useState<{ labels: string[]; data: number[]; colors: string[] } | null>(null);
  const [matchData, setMatchData] = useState<{ totals: any; matches: MatchRep[]; results_by_competition: any[] } | null>(null);
  const [finData, setFinData] = useState<any>(null);
  const [activity, setActivity] = useState<any>(null);

  // Filters
  const [playerTeamFilter, setPlayerTeamFilter] = useState("");
  const [playerPosFilter, setPlayerPosFilter] = useState("");
  const [matchFilter, setMatchFilter] = useState("");
  const [logFilter, setLogFilter] = useState("");

  useEffect(() => {
    Promise.all([
      api.get("/reports/players"),
      api.get("/reports/matches"),
      api.get("/reports/financial"),
      api.get("/reports/activity"),
    ]).then(([p, m, f, a]) => {
      setPlayers(p.data.players);
      setAttendanceTrend(p.data.attendance_trend);
      setGoalsByPos(p.data.goals_by_position);
      setMatchData(m.data);
      setFinData(f.data);
      setActivity(a.data);
    }).catch(() => showToast("Nuk u lidh me serverin")).finally(() => setLoading(false));
  }, []);

  if (loading) {
    return <div className="flex items-center justify-center h-48 text-[13px]" style={{ color: colors.txt2 }}>{t("Duke ngarkuar...", "Loading...")}</div>;
  }

  const exportRep = (fmt: string, type: string) => showToast(`Raporti i ${type} u eksportua si ${fmt}!`);

  const sidebarItems: { id: SubPage; label: string; icon: React.ReactNode }[] = [
    { id: "lojtaret", label: t("Lojtarët", "Players"), icon: <FileText size={13} /> },
    { id: "ndeshjet", label: t("Ndeshjet", "Matches"), icon: <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="6.5" r="5.5" stroke="currentColor" strokeWidth="1.2"/><path d="M4 6.5h2.5M6.5 4v2.5" stroke="currentColor" strokeWidth="1.2" strokeLinecap="round"/></svg> },
    { id: "financiare", label: t("Financiare", "Financial"), icon: <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><rect x="1" y="3" width="11" height="8" rx="1.5" stroke="currentColor" strokeWidth="1.2"/><path d="M1 6h11" stroke="currentColor" strokeWidth="1.2"/></svg> },
    { id: "aktiviteti", label: t("Aktiviteti", "Activity"), icon: <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><rect x="2" y="1" width="9" height="11" rx="1.5" stroke="currentColor" strokeWidth="1.2"/><path d="M4 4.5h5M4 6.5h5M4 8.5h3" stroke="currentColor" strokeWidth="1.2" strokeLinecap="round"/></svg> },
  ];

  const filteredPlayers = players.filter(p => {
    if (playerTeamFilter && p.team !== playerTeamFilter) return false;
    if (playerPosFilter && p.pos !== playerPosFilter) return false;
    return true;
  });

  const filteredMatches = matchFilter ? matchData!.matches.filter(m => m.status === matchFilter) : matchData!.matches;
  const filteredLogs = logFilter ? activity.logs.filter((l: ActivityLog) => l.type === logFilter) : activity.logs;

  const teams = [...new Set(players.map(p => p.team))];
  const positions = [...new Set(players.map(p => p.pos))];

  return (
    <div style={{ display: "flex", flexDirection: "column", gap: 0, height: "100%" }}>
      {/* Sub-navigation */}
      <div style={{ display: "flex", gap: 4, marginBottom: 12, flexWrap: "wrap" }}>
        {sidebarItems.map(item => (
          <button key={item.id} onClick={() => setSubPage(item.id)}
            style={{
              display: "flex", alignItems: "center", gap: 6, padding: "5px 12px", borderRadius: 20,
              fontSize: "11.5px", fontWeight: 500, cursor: "pointer", border: "0.5px solid #ddd",
              background: subPage === item.id ? colors.green : "transparent",
              color: subPage === item.id ? "#fff" : colors.txt2, transition: "all .15s",
            }}>
            {item.icon} {item.label}
          </button>
        ))}
      </div>

      {/* ═══ 1. RAPORTET E LOJTARËVE ═══ */}
      {subPage === "lojtaret" && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 10 }}>
            <div>
              <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>{t("Raportet e lojtarëve", "Players Reports")}</div>
              <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>{t("Statistikat individuale dhe prezenca", "Individual statistics and attendance")}</div>
            </div>
            <div style={{ display: "flex", gap: 8 }}>
              <button onClick={() => exportRep("Excel", "Lojtarëve")} className="btn-o" style={{ padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" }}>{t("Excel", "Excel")}</button>
              <button onClick={() => exportRep("PDF", "Lojtarëve")} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer" }}>{t("Eksporto PDF", "Export PDF")}</button>
            </div>
          </div>

          {/* Filters */}
          <div style={{ display: "flex", gap: 8, flexWrap: "wrap" }}>
            <select value={playerTeamFilter} onChange={e => setPlayerTeamFilter(e.target.value)} className={fselCls} style={{ flex: 1 }}>
              <option value="">{t("Të gjitha ekipet", "All teams")}</option>
              {teams.map(t => <option key={t} value={t}>{t}</option>)}
            </select>
            <select value={playerPosFilter} onChange={e => setPlayerPosFilter(e.target.value)} className={fselCls} style={{ flex: 1 }}>
              <option value="">{t("Të gjitha pozicionet", "All positions")}</option>
              {positions.map(p => <option key={p} value={p}>{p}</option>)}
            </select>
            <select className={fselCls} style={{ flex: 1 }}>
              <option>{t("Sezoni 2024/25", "Season 2024/25")}</option>
              <option>{t("Sezoni 2023/24", "Season 2023/24")}</option>
            </select>
          </div>

          {/* Player table */}
          <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
            <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Raporti individual i lojtarëve", "Individual Player Report")}</div>
            <div style={{ overflowX: "auto" }}>
              <table style={{ width: "100%", borderCollapse: "collapse", minWidth: 700 }}>
                <thead>
                  <tr>
                    {["Lojtari", "Ekipi", "Ndeshje", "Gola", "Asiste", "Min", "Karton i verdhë", "Karton i kuq", "Prani %", "Vlerësimi"].map(h => {
                      const thEn: Record<string, string> = {
                        "Lojtari": "Player", "Ekipi": "Team", "Ndeshje": "Matches", "Gola": "Goals",
                        "Asiste": "Assists", "Min": "Min", "Karton i verdhë": "Yellow Card",
                        "Karton i kuq": "Red Card", "Prani %": "Attend. %", "Vlerësimi": "Rating"
                      };
                      return (
                      <th key={h} style={{ fontSize: 10, color: colors.txt3, textTransform: "uppercase", letterSpacing: ".06em", padding: "7px 10px", borderBottom: "0.5px solid #ddd", textAlign: "left", fontWeight: 500, background: colors.bg2 }}>
                        {h === "Karton i verdhë" ? <span style={{ color: colors.yellow }}>{t(h, thEn[h])}</span> : h === "Karton i kuq" ? <span style={{ color: colors.red }}>{t(h, thEn[h])}</span> : t(h, thEn[h])}
                      </th>
                    );})}
                  </tr>
                </thead>
                <tbody>
                  {filteredPlayers.map((p, i) => {
                    const rtColor = p.rating >= 8 ? colors.green : p.rating >= 7 ? "#ba7517" : colors.red;
                    return (
                      <tr key={i}>
                        <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, color: colors.txt, fontWeight: 500 }}>{p.name}</td>
                        <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, color: colors.txt2 }}>{p.team}</td>
                        <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, color: colors.txt2 }}>{p.matches}</td>
                        <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, color: colors.green, fontWeight: 500 }}>{p.goals}</td>
                        <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, color: colors.blue, fontWeight: 500 }}>{p.assists}</td>
                        <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, color: colors.txt2 }}>{p.minutes}</td>
                        <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, color: colors.yellow, fontWeight: 500 }}>{p.yellow}</td>
                        <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, color: colors.red, fontWeight: 500 }}>{p.red}</td>
                        <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, color: colors.txt2 }}>
                          <div style={{ display: "flex", alignItems: "center", gap: 6 }}>
                            <div style={{ width: 50, background: colors.bg3, borderRadius: 3, height: 5 }}><div style={{ background: colors.green, width: `${p.attendance}%`, height: 5, borderRadius: 3 }} /></div>
                            {p.attendance}%
                          </div>
                        </td>
                        <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: rtColor }}>{p.rating.toFixed(1)}</td>
                      </tr>
                    );
                  })}
                </tbody>
              </table>
            </div>
          </div>

          {/* Charts row */}
          <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12 }}>
            {/* Attendance chart */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", display: "flex", alignItems: "center", justifyContent: "space-between" }}>
                <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Prezenca në stërvitje", "Training Attendance")}</span>
                <span style={{ fontSize: 11, color: colors.txt3 }}>{t("Sezoni 2024/25", "Season 2024/25")}</span>
              </div>
              <div style={{ padding: "12px 14px" }}>
                <div style={{ display: "flex", gap: 12, marginBottom: 10, fontSize: 11 }}>
                  <span style={{ display: "flex", alignItems: "center", gap: 4, color: colors.txt2 }}><span style={{ width: 8, height: 8, borderRadius: 2, background: colors.green, display: "inline-block" }} />{t("Prezent", "Present")}</span>
                  <span style={{ display: "flex", alignItems: "center", gap: 4, color: colors.txt2 }}><span style={{ width: 8, height: 8, borderRadius: 2, background: colors.red, display: "inline-block" }} />{t("Mungesë", "Absent")}</span>
                </div>
                <div style={{ display: "flex", alignItems: "flex-end", gap: 6, height: 160, paddingTop: 10 }}>
                  {attendanceTrend?.labels.map((l, i) => {
                    const total = attendanceTrend.present[i] + attendanceTrend.absent[i];
                    const ph = (attendanceTrend.present[i] / total) * 160;
                    const ah = (attendanceTrend.absent[i] / total) * 160;
                    return (
                      <div key={l} style={{ flex: 1, display: "flex", flexDirection: "column", alignItems: "center", gap: 2 }}>
                        <div style={{ fontSize: 10, color: colors.txt3 }}>{attendanceTrend.present[i]}</div>
                        <div style={{ width: "70%", display: "flex", flexDirection: "column-reverse", height: 140, background: colors.bg3, borderRadius: 4, position: "relative" }}>
                          <div style={{ background: colors.green, width: "100%", height: `${ph}px`, borderRadius: 4, transition: "height .3s" }} />
                          <div style={{ background: `${colors.red}88`, width: "100%", height: `${ah}px`, borderRadius: 4, transition: "height .3s" }} />
                        </div>
                        <div style={{ fontSize: 10, color: colors.txt3 }}>{l}</div>
                      </div>
                    );
                  })}
                </div>
              </div>
            </div>

            {/* Goals by position */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Golat sipas pozicionit", "Goals by Position")}</div>
              <div style={{ padding: "12px 14px" }}>
                <div style={{ display: "flex", gap: 10, marginBottom: 10, fontSize: 11, flexWrap: "wrap" }}>
                  {goalsByPos?.labels.map((l, i) => (
                    <span key={l} style={{ display: "flex", alignItems: "center", gap: 4, color: colors.txt2 }}>
                      <span style={{ width: 8, height: 8, borderRadius: 2, background: goalsByPos.colors[i], display: "inline-block" }} />{l}
                    </span>
                  ))}
                </div>
                <div style={{ display: "flex", alignItems: "center", justifyContent: "center", height: 160 }}>
                  <svg width="160" height="160" viewBox="0 0 160 160">
                    {goalsByPos && (() => {
                      const total = goalsByPos.data.reduce((a: number, b: number) => a + b, 0);
                      let cumulative = 0;
                      const r = 70;
                      const segments: React.ReactNode[] = [];
                      goalsByPos.data.forEach((val: number, i: number) => {
                        const pct = val / total;
                        const angle = pct * 360;
                        const startAngle = (cumulative / total) * 360 - 90;
                        const endAngle = ((cumulative + val) / total) * 360 - 90;
                        const sRad = (startAngle * Math.PI) / 180;
                        const eRad = (endAngle * Math.PI) / 180;
                        const x1 = 80 + r * Math.cos(sRad);
                        const y1 = 80 + r * Math.sin(sRad);
                        const x2 = 80 + r * Math.cos(eRad);
                        const y2 = 80 + r * Math.sin(eRad);
                        const largeArc = angle > 180 ? 1 : 0;
                        segments.push(
                          <path key={i} d={`M80,80 L${x1},${y1} A${r},${r} 0 ${largeArc},1 ${x2},${y2} Z`} fill={goalsByPos.colors[i]} />
                        );
                        cumulative += val;
                      });
                      return segments;
                    })()}
                    <circle cx="80" cy="80" r="42" fill={colors.bg} />
                    <text x="80" y="76" textAnchor="middle" fill={colors.txt} fontSize="20" fontWeight="500">{goalsByPos?.data.reduce((a: number, b: number) => a + b, 0)}</text>
                    <text x="80" y="92" textAnchor="middle" fill={colors.txt3} fontSize="10">{t("gola", "goals")}</text>
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* ═══ 2. RAPORTET E NDESHJEVE ═══ */}
      {subPage === "ndeshjet" && matchData && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 10 }}>
            <div>
              <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>{t("Raportet e ndeshjeve", "Match Reports")}</div>
              <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>{t("Statistikat dhe rezultatet e ndeshjeve", "Match statistics and results")}</div>
            </div>
            <button onClick={() => exportRep("PDF", "Ndeshjeve")} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer", display: "flex", alignItems: "center", gap: 4 }}>
              <Download size={13} />{t("Eksporto PDF", "Export PDF")}
            </button>
          </div>

          {/* Stat cards */}
          <div style={{ display: "grid", gridTemplateColumns: "repeat(4, 1fr)", gap: 8 }}>
            <div className={scardCls}><div className={slabelCls}>{t("Ndeshje gjithsej", "Total matches")}</div><div className={svalCls}>{matchData.totals.matches}</div></div>
            <div className={scardCls}><div className={slabelCls}>{t("Fitore", "Wins")}</div><div className={svalCls} style={{ color: colors.green }}>{matchData.totals.wins}</div><div style={{ fontSize: 10, color: colors.green, marginTop: 2 }}>{matchData.totals.win_pct}%</div></div>
            <div className={scardCls}><div className={slabelCls}>{t("Gola shënuar", "Goals scored")}</div><div className={svalCls} style={{ color: colors.green }}>{matchData.totals.goals_for}</div><div style={{ fontSize: 10, color: colors.green, marginTop: 2 }}>{matchData.totals.goals_per_match}/{t("ndeshje", "match")}</div></div>
            <div className={scardCls}><div className={slabelCls}>{t("Gola pësuar", "Goals conceded")}</div><div className={svalCls}>{matchData.totals.goals_against}</div><div style={{ fontSize: 10, color: colors.txt3, marginTop: 2 }}>{matchData.totals.conceded_per_match}/{t("ndeshje", "match")}</div></div>
          </div>

          <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12 }}>
            {/* Matches table */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", display: "flex", alignItems: "center", justifyContent: "space-between" }}>
                <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Rezultatet e ndeshjeve", "Match Results")}</span>
                <select value={matchFilter} onChange={e => setMatchFilter(e.target.value)} className={fselCls} style={{ fontSize: 11 }}>
                  <option value="">{t("Të gjitha", "All")}</option>
                  <option value="Fitore">{t("Fitore", "Wins")}</option>
                  <option value="Barazim">{t("Barazime", "Draws")}</option>
                  <option value="Humbje">{t("Humbje", "Losses")}</option>
                </select>
              </div>
              <table style={{ width: "100%", borderCollapse: "collapse" }}>
                <thead>
                  <tr>
                    {["Kundërshtari", "Kompeticion", "Rez.", "Gola +", "Gola -", "Statusi"].map(h => {
                      const mhEn: Record<string, string> = {
                        "Kundërshtari": "Opponent", "Kompeticion": "Competition", "Rez.": "Result",
                        "Gola +": "GF", "Gola -": "GA", "Statusi": "Status"
                      };
                      return (
                      <th key={h} style={{ fontSize: 10, color: colors.txt3, textTransform: "uppercase", letterSpacing: ".06em", padding: "7px 10px", borderBottom: "0.5px solid #ddd", textAlign: "left", fontWeight: 500, background: colors.bg2 }}>{t(h, mhEn[h])}</th>
                    );})}
                  </tr>
                </thead>
                <tbody>
                  {filteredMatches.map((m: MatchRep, i: number) => (
                    <tr key={i}>
                      <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, color: colors.txt, fontWeight: 500 }}>{m.opponent}</td>
                      <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, color: colors.txt2 }}>{m.competition}</td>
                      <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: m.status === "Fitore" ? colors.green : m.status === "Humbje" ? colors.red : colors.yellow }}>{m.result}</td>
                      <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, color: colors.green, fontWeight: 500 }}>{m.goals_for}</td>
                      <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12, color: colors.red }}>{m.goals_against}</td>
                      <td style={{ padding: "7px 10px", borderBottom: "0.5px solid #ddd", fontSize: 12 }}><span className={m.status === "Fitore" ? pillCls("g") : m.status === "Humbje" ? pillCls("r") : pillCls("y")}>{m.status}</span></td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>

            {/* Results by competition chart */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Rezultatet sipas kompeticionit", "Results by Competition")}</div>
              <div style={{ padding: "12px 14px" }}>
                <div style={{ display: "flex", gap: 12, marginBottom: 10, fontSize: 11 }}>
                  <span style={{ display: "flex", alignItems: "center", gap: 4, color: colors.txt2 }}><span style={{ width: 8, height: 8, borderRadius: 2, background: colors.green, display: "inline-block" }} />{t("Fitore", "Wins")}</span>
                  <span style={{ display: "flex", alignItems: "center", gap: 4, color: colors.txt2 }}><span style={{ width: 8, height: 8, borderRadius: 2, background: colors.yellow, display: "inline-block" }} />{t("Barazim", "Draw")}</span>
                  <span style={{ display: "flex", alignItems: "center", gap: 4, color: colors.txt2 }}><span style={{ width: 8, height: 8, borderRadius: 2, background: colors.red, display: "inline-block" }} />{t("Humbje", "Loss")}</span>
                </div>
                <div style={{ display: "flex", gap: 16, height: 180, alignItems: "flex-end", padding: "10px 0" }}>
                  {matchData.results_by_competition.map((rc: any, i: number) => {
                    const total = rc.wins + rc.draws + rc.losses;
                    const maxH = 150;
                    return (
                      <div key={i} style={{ flex: 1, display: "flex", flexDirection: "column", alignItems: "center", gap: 4 }}>
                        <div style={{ fontSize: 10, color: colors.txt3 }}>{total}</div>
                        <div style={{ width: "60%", display: "flex", flexDirection: "column-reverse", height: maxH, background: colors.bg3, borderRadius: 4 }}>
                          <div style={{ background: `${colors.green}88`, width: "100%", height: `${(rc.wins / Math.max(total, ...matchData.results_by_competition.map((r: any) => r.wins + r.draws + r.losses))) * maxH}px`, borderRadius: 4 }} />
                          <div style={{ background: `${colors.yellow}88`, width: "100%", height: `${(rc.draws / Math.max(total, ...matchData.results_by_competition.map((r: any) => r.wins + r.draws + r.losses))) * maxH}px`, borderRadius: 4 }} />
                          <div style={{ background: `${colors.red}88`, width: "100%", height: `${(rc.losses / Math.max(total, ...matchData.results_by_competition.map((r: any) => r.wins + r.draws + r.losses))) * maxH}px`, borderRadius: 4 }} />
                        </div>
                        <div style={{ fontSize: 10, color: colors.txt3 }}>{rc.competition}</div>
                      </div>
                    );
                  })}
                </div>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* ═══ 3. RAPORTET FINANCIARE ═══ */}
      {subPage === "financiare" && finData && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 10 }}>
            <div>
              <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>{t("Raportet financiare", "Financial Reports")}</div>
              <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>{t("Analiza financiare e klubit", "Club financial analysis")}</div>
            </div>
            <div style={{ display: "flex", gap: 8 }}>
              <button onClick={() => exportRep("Excel", "Financiar")} className="btn-o" style={{ padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" }}>{t("Excel", "Excel")}</button>
              <button onClick={() => exportRep("PDF", "Financiar")} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer" }}>{t("Eksporto PDF", "Export PDF")}</button>
            </div>
          </div>

          <div style={{ display: "flex", gap: 8 }}>
            <select className={fselCls} style={{ flex: 1 }}><option>{t("Mars 2025", "March 2025")}</option><option>{t("Shkurt 2025", "February 2025")}</option></select>
            <select className={fselCls} style={{ flex: 1 }}><option>{t("Sezoni 2024/25", "Season 2024/25")}</option><option>{t("Sezoni 2023/24", "Season 2023/24")}</option></select>
          </div>

          <div style={{ display: "grid", gridTemplateColumns: "repeat(4, 1fr)", gap: 8 }}>
            <div className={scardCls}><div className={slabelCls}>{t("Të ardhura totale", "Total Income")}</div><div className={svalCls} style={{ color: colors.green }}>{finData.totals.total_income.toLocaleString()}€</div></div>
            <div className={scardCls}><div className={slabelCls}>{t("Shpenzime totale", "Total Expenses")}</div><div className={svalCls} style={{ color: colors.red }}>{finData.totals.total_expenses.toLocaleString()}€</div></div>
            <div className={scardCls}><div className={slabelCls}>{t("Kuota të mbledhura", "Collected Quotas")}</div><div className={svalCls}>{finData.totals.collected_quotas.toLocaleString()}€</div></div>
            <div className={scardCls}><div className={slabelCls}>{t("Bilanci neto", "Net Balance")}</div><div className={svalCls} style={{ color: colors.green }}>+{finData.totals.net_balance.toLocaleString()}€</div></div>
          </div>

          {/* Financial trend chart */}
          <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
            <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Trendet financiare", "Financial Trends")} — {t("Sezoni 2024/25", "Season 2024/25")}</div>
            <div style={{ padding: "12px 14px" }}>
              <div style={{ display: "flex", gap: 16, marginBottom: 10, fontSize: 11 }}>
                <span style={{ display: "flex", alignItems: "center", gap: 5, color: colors.txt2 }}><span style={{ width: 10, height: 10, borderRadius: 2, background: colors.green, display: "inline-block" }} />{t("Të ardhura", "Income")}</span>
                <span style={{ display: "flex", alignItems: "center", gap: 5, color: colors.txt2 }}><span style={{ width: 10, height: 10, borderRadius: 2, background: colors.red, display: "inline-block" }} />{t("Shpenzime", "Expenses")}</span>
              </div>
              <div style={{ height: 200, display: "flex", alignItems: "flex-end", gap: 6 }}>
                {finData.months.map((m: string, i: number) => {
                  const maxVal = Math.max(...finData.trends.income, ...finData.trends.expenses);
                  const ih = (finData.trends.income[i] / maxVal) * 170;
                  const eh = (finData.trends.expenses[i] / maxVal) * 170;
                  return (
                    <div key={m} style={{ flex: 1, display: "flex", flexDirection: "column", alignItems: "center", gap: 2 }}>
                      <div style={{ fontSize: 9, color: colors.green }}>{finData.trends.income[i]}€</div>
                      <div style={{ width: "70%", display: "flex", flexDirection: "column-reverse", height: 180, background: colors.bg3, borderRadius: 3, position: "relative" }}>
                        <div style={{ background: colors.green, width: "100%", height: `${ih}px`, borderRadius: 3, transition: "height .3s", opacity: 0.85 }} />
                        <div style={{ background: colors.red, width: "100%", height: `${eh}px`, borderRadius: 3, transition: "height .3s", opacity: 0.75, position: "absolute", bottom: 0 }} />
                      </div>
                      <div style={{ fontSize: 10, color: colors.txt3 }}>{m}</div>
                    </div>
                  );
                })}
              </div>
            </div>
          </div>

          <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12 }}>
            {/* Quotas */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Kuotat", "Quotas")} — {t("Mars 2025", "March 2025")}</div>
              <div style={{ padding: "12px 14px" }}>
                {[
                  { label: t("Kuota të mbledhura", "Collected Quotas"), val: `${finData.quotas.collected}€`, color: colors.green },
                  { label: t("Kuota të vonuara", "Overdue Quotas"), val: `${finData.quotas.overdue}€ (${finData.quotas.overdue_count} ${t("lojt.", "players")})`, color: colors.red },
                  { label: t("Kuota të papaguara", "Unpaid Quotas"), val: `${finData.quotas.unpaid}€ (${finData.quotas.unpaid_count} ${t("lojt.", "players")})`, color: colors.yellow },
                  { label: t("Norma e mbledhjes", "Collection Rate"), val: `${finData.quotas.collection_rate}%`, color: colors.green, last: true },
                ].map((r, i) => (
                  <div key={i} style={{ display: "flex", justifyContent: "space-between", alignItems: "center", padding: "5px 0", borderBottom: r.last ? "none" : "0.5px solid #ddd" }}>
                    <span style={{ fontSize: 11, color: colors.txt2 }}>{r.label}</span>
                    <span style={{ fontSize: 12, fontWeight: 500, color: r.color }}>{r.val}</span>
                  </div>
                ))}
              </div>
            </div>

            {/* Expense distribution */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Shpenzimet sipas kategorisë", "Expenses by Category")}</div>
              <div style={{ padding: "12px 14px" }}>
                {finData.expense_distribution.map((e: any, i: number) => (
                  <div key={i} style={{ display: "flex", justifyContent: "space-between", alignItems: "center", padding: "5px 0", borderBottom: "0.5px solid #ddd" }}>
                    <span style={{ fontSize: 11, color: colors.txt2 }}>{e.label}</span>
                    <div style={{ display: "flex", alignItems: "center", gap: 8 }}>
                      <div style={{ width: 80, background: colors.bg3, borderRadius: 3, height: 5 }}><div style={{ background: e.color, width: `${e.pct}%`, height: 5, borderRadius: 3 }} /></div>
                      <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{e.pct}%</span>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      )}

      {/* ═══ 4. AKTIVITETI I PLATFORMËS ═══ */}
      {subPage === "aktiviteti" && activity && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 10 }}>
            <div>
              <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>{t("Aktiviteti i platformës", "Platform Activity")}</div>
              <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>{t("Hyrjet dhe veprimet e përdoruesve", "User logins and actions")}</div>
            </div>
            <button onClick={() => exportRep("PDF", "Aktivitetit")} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer", display: "flex", alignItems: "center", gap: 4 }}>
              <Download size={13} />{t("Eksporto PDF", "Export PDF")}
            </button>
          </div>

          <div style={{ display: "grid", gridTemplateColumns: "repeat(4, 1fr)", gap: 8 }}>
            <div className={scardCls}><div className={slabelCls}>{t("Hyrje sot", "Logins Today")}</div><div className={svalCls}>{activity.totals.logins_today}</div></div>
            <div className={scardCls}><div className={slabelCls}>{t("Aktivë këtë javë", "Active This Week")}</div><div className={svalCls}>{activity.totals.active_week}</div><div style={{ fontSize: 10, color: colors.green, marginTop: 2 }}>{activity.totals.active_pct}% {t("e total", "of total")}</div></div>
            <div className={scardCls}><div className={slabelCls}>{t("Joaktivë", "Inactive")}</div><div className={svalCls} style={{ color: colors.yellow }}>{activity.totals.inactive}</div></div>
            <div className={scardCls}><div className={slabelCls}>{t("Veprime sot", "Actions Today")}</div><div className={svalCls}>{activity.totals.actions_today}</div></div>
          </div>

          <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12 }}>
            {/* Logins by role chart */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Hyrjet sipas rolit", "Logins by Role")}</div>
              <div style={{ padding: "12px 14px" }}>
                <div style={{ display: "flex", gap: 10, marginBottom: 10, fontSize: 11, flexWrap: "wrap" }}>
                  {activity.logins_by_role.datasets.map((d: any, i: number) => (
                    <span key={i} style={{ display: "flex", alignItems: "center", gap: 4, color: colors.txt2 }}>
                      <span style={{ width: 8, height: 8, borderRadius: 2, background: d.color, display: "inline-block" }} />{d.label}
                    </span>
                  ))}
                </div>
                <div style={{ display: "flex", alignItems: "flex-end", gap: 8, height: 180, paddingTop: 10 }}>
                  {activity.logins_by_role.labels.map((l: string, di: number) => {
                    const datasets = activity.logins_by_role.datasets;
                    const maxTotal = Math.max(...datasets[0].data.map((_: number, i: number) => datasets.reduce((s: number, ds: any) => s + ds.data[i], 0)));
                    const maxH = 150;
                    return (
                      <div key={l} style={{ flex: 1, display: "flex", flexDirection: "column", alignItems: "center", gap: 4 }}>
                        <div style={{ width: "80%", display: "flex", flexDirection: "column-reverse", height: maxH, background: colors.bg3, borderRadius: 4 }}>
                          {datasets.map((ds: any, dsi: number) => {
                            const h = (ds.data[di] / maxTotal) * maxH;
                            return <div key={dsi} style={{ background: `${ds.color}88`, width: "100%", height: `${h}px`, borderRadius: dsi === datasets.length - 1 ? 4 : 0 }} />;
                          })}
                        </div>
                        <div style={{ fontSize: 10, color: colors.txt3 }}>{l}</div>
                      </div>
                    );
                  })}
                </div>
              </div>
            </div>

            {/* Activity log */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", display: "flex", alignItems: "center", justifyContent: "space-between" }}>
                <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Log-u i aktivitetit", "Activity Log")}</span>
                <select value={logFilter} onChange={e => setLogFilter(e.target.value)} className={fselCls} style={{ fontSize: 11 }}>
                  <option value="">{t("Të gjitha", "All")}</option>
                  <option value="hyrje">{t("Hyrje", "Logins")}</option>
                  <option value="ndryshim">{t("Ndryshime", "Changes")}</option>
                  <option value="aprovim">{t("Aprovime", "Approvals")}</option>
                </select>
              </div>
              <div style={{ padding: "12px 14px" }}>
                {filteredLogs.map((l: ActivityLog, i: number) => (
                  <div key={i} style={{ display: "flex", alignItems: "flex-start", gap: 10, padding: "7px 0", borderBottom: "0.5px solid #ddd" }}>
                    <div style={{ width: 7, height: 7, borderRadius: "50%", background: l.dot, marginTop: 4, flexShrink: 0 }} />
                    <div style={{ flex: 1, fontSize: 12, color: colors.txt2 }}>{l.text}</div>
                    <div style={{ fontSize: 10, color: colors.txt3, whiteSpace: "nowrap" }}>{l.time}</div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
