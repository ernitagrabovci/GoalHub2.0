import { useEffect, useState } from "react";
import { Shield, Bell, User, Calendar, Settings, Save, X } from "lucide-react";
import api from "@/lib/api";
import { useLanguage } from "@/i18n/LanguageContext";

type SubPage = "klubi" | "sezoni" | "llogaria" | "njoftimet" | "siguria";

interface Session { device: string; location: string; time: string; current: boolean; }
interface ToggleSetting { label: string; desc: string; on: boolean; }

const colors = { green: "#1a9e5c", greenL: "#e8f7f0", red: "#e24b4a", yellow: "#f5a623", blue: "#185fa5", txt: "#1a1a1a", txt2: "#666", txt3: "#999", bg: "#ffffff", bg2: "#f5f5f4", bg3: "#eeede8" };

const inputCls = "w-full px-2.5 py-[7px] rounded-lg border text-[12px] outline-none border-[#ddd] bg-[#f5f5f4] focus:border-[#1a9e5c] focus:bg-white text-[#1a1a1a]";
const inputDisabled = "w-full px-2.5 py-[7px] rounded-lg border text-[12px] outline-none border-[#ddd] bg-[#f5f5f4] text-[#999] cursor-not-allowed";
const pillCls = (v: string) => {
  const m: Record<string, string> = { g: "bg-[#1a9e5c18] text-[#0d6b3e]", r: "bg-[#e24b4a18] text-[#a32d2d]", gr: "bg-[#eeede8] text-[#666]" };
  return `inline-block rounded-full text-[10px] font-medium px-2 py-[2px] ${m[v] || m.gr}`;
};

export default function DashboardCilesimet({ showToast }: { showToast: (msg: string) => void }) {
  const { t } = useLanguage();
  const [subPage, setSubPage] = useState<SubPage>("llogaria");
  const [loading, setLoading] = useState(true);
  const [club, setClub] = useState<any>(null);
  const [seasons, setSeasons] = useState<any>(null);
  const [account, setAccount] = useState<any>(null);
  const [notifData, setNotifData] = useState<{ notifications: ToggleSetting[]; emails: ToggleSetting[]; quiet_hours: { from: string; to: string } } | null>(null);
  const [security, setSecurity] = useState<any>(null);

  // account form
  const [accName, setAccName] = useState("");
  const [accLang, setAccLang] = useState("sq");
  const [emailForm, setEmailForm] = useState({ new_email: "", password: "" });
  const [pwForm, setPwForm] = useState({ current_password: "", new_password: "", confirm_password: "" });

  // club form
  const [clubForm, setClubForm] = useState<any>(null);

  // season modals
  const [showNewSeason, setShowNewSeason] = useState(false);
  const [showCloseSeason, setShowCloseSeason] = useState(false);
  const [newSeason, setNewSeason] = useState({ name: "", start_date: "", end_date: "" });
  const [closeConfirm, setCloseConfirm] = useState("");

  // notification toggles
  const [notifToggles, setNotifToggles] = useState<ToggleSetting[]>([]);
  const [emailToggles, setEmailToggles] = useState<ToggleSetting[]>([]);
  const [quietHours, setQuietHours] = useState({ from: "22:00", to: "07:00" });

  // security
  const [tfaActive, setTfaActive] = useState(false);
  const [sessions, setSessions] = useState<Session[]>([]);
  const [loginLog, setLoginLog] = useState<any[]>([]);

  useEffect(() => {
    Promise.all([
      api.get("/settings/club"),
      api.get("/settings/seasons"),
      api.get("/settings/account"),
      api.get("/settings/notifications"),
      api.get("/settings/security"),
    ]).then(([c, s, a, n, sec]) => {
      setClub(c.data);
      setClubForm(c.data);
      setSeasons(s.data);
      setAccount(a.data);
      setAccName(a.data.name);
      setAccLang(a.data.language);
      setNotifData(n.data);
      setNotifToggles(n.data.notifications);
      setEmailToggles(n.data.emails);
      setQuietHours(n.data.quiet_hours);
      setSecurity(sec.data);
      setTfaActive(sec.data.tfa_active);
      setSessions(sec.data.sessions);
      setLoginLog(sec.data.login_log);
    }).catch(() => showToast("Nuk u lidh me serverin")).finally(() => setLoading(false));
  }, []);

  if (loading) {
    return <div className="flex items-center justify-center h-48 text-[13px]" style={{ color: colors.txt2 }}>{t("Duke ngarkuar", "Loading")}...</div>;
  }

  const sidebarItems: { id: SubPage; label: string; icon: React.ReactNode }[] = [
    { id: "klubi", label: t("Cilësimet e klubit", "Club Settings"), icon: <Settings size={13} /> },
    { id: "sezoni", label: t("Cilësimet e sezonit", "Season Settings"), icon: <Calendar size={13} /> },
    { id: "llogaria", label: t("Cilësimet e llogarisë", "Account Settings"), icon: <User size={13} /> },
    { id: "njoftimet", label: t("Njoftimet", "Notifications"), icon: <Bell size={13} /> },
    { id: "siguria", label: t("Siguria", "Security"), icon: <Shield size={13} /> },
  ];

  const saveClub = () => {
    if (!clubForm) return;
    api.put("/settings/club", clubForm).then(r => {
      setClub(clubForm);
      showToast(r.data.message);
    }).catch(() => showToast("Gabim gjatë ruajtjes"));
  };

  const saveAccount = () => {
    api.put("/settings/account", { name: accName, language: accLang }).then(r => {
      showToast(r.data.message);
    }).catch(() => showToast("Gabim gjatë ruajtjes"));
  };

  const changeEmail = () => {
    if (!emailForm.new_email || !emailForm.password) { showToast("Plotëso të gjitha fushat!"); return; }
    api.post("/settings/account/change-email", emailForm).then(r => {
      showToast(r.data.message);
      setEmailForm({ new_email: "", password: "" });
    }).catch(() => showToast("Gabim gjatë ndryshimit"));
  };

  const changePassword = () => {
    if (!pwForm.current_password || !pwForm.new_password || !pwForm.confirm_password) { showToast("Plotëso të gjitha fushat!"); return; }
    if (pwForm.new_password !== pwForm.confirm_password) { showToast("Fjalëkalimet nuk përputhen!"); return; }
    if (pwForm.new_password.length < 8) { showToast("Fjalëkalimi duhet të ketë min. 8 karaktere!"); return; }
    api.post("/settings/account/change-password", pwForm).then(r => {
      showToast(r.data.message);
      setPwForm({ current_password: "", new_password: "", confirm_password: "" });
    }).catch(() => showToast("Gabim gjatë ndryshimit"));
  };

  const saveNotifPrefs = () => {
    api.put("/settings/notifications", { notifications: notifToggles, emails: emailToggles, quiet_hours: quietHours }).then(r => {
      showToast(r.data.message);
    }).catch(() => showToast("Gabim gjatë ruajtjes"));
  };

  const toggleTfa = () => {
    api.post("/settings/security/toggle-2fa").then(r => {
      setTfaActive(!tfaActive);
      showToast(r.data.message);
    }).catch(() => {});
  };

  const revokeSession = (idx: number) => {
    api.delete(`/settings/security/sessions/${idx}`).then(r => {
      setSessions(prev => prev.filter((_, i) => i !== idx));
      showToast(r.data.message);
    }).catch(() => {});
  };

  const addSeason = () => {
    if (!newSeason.name.trim()) { showToast("Plotëso emrin e sezonit!"); return; }
    api.post("/settings/seasons", newSeason).then(r => {
      showToast(r.data.message);
      setShowNewSeason(false);
      setNewSeason({ name: "", start_date: "", end_date: "" });
    }).catch(() => showToast("Gabim gjatë krijimit"));
  };

  const closeSeasonFn = () => {
    if (closeConfirm !== "MBYLL") { showToast(t('Shkruaj "MBYLL" për të konfirmuar!', 'Type "MBYLL" to confirm!')); return; }
    api.post("/settings/seasons/close").then(r => {
      showToast(r.data.message);
      setShowCloseSeason(false);
      setCloseConfirm("");
    }).catch(() => {});
  };

  const Toggle = ({ on, onChange }: { on: boolean; onChange: () => void }) => (
    <button onClick={onChange}
      style={{ width: 36, height: 20, borderRadius: 20, background: on ? colors.green : "#ddd", position: "relative", border: "none", cursor: "pointer", flexShrink: 0, transition: "background .2s" }}>
      <div style={{ width: 14, height: 14, borderRadius: "50%", background: "#fff", position: "absolute", top: 3, left: on ? 19 : 3, transition: "left .2s" }} />
    </button>
  );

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

      {/* ═══ 1. KLUBI ═══ */}
      {subPage === "klubi" && clubForm && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 10 }}>
            <div>
              <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>{t("Cilësimet e klubit", "Club Settings")}</div>
              <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>{t("Informacioni zyrtar i", "Official information of")} {club?.name}</div>
            </div>
            <button onClick={saveClub} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer", display: "flex", alignItems: "center", gap: 4 }}>
              <Save size={13} />{t("Ruaj ndryshimet", "Save changes")}
            </button>
          </div>
          <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12, alignItems: "start" }}>
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Identiteti i klubit", "Club Identity")}</div>
              <div style={{ padding: "12px 14px" }}>
                <div className="field" style={{ marginBottom: 12 }}>
                  <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Emri i klubit *</label>
                  <input value={clubForm.name} onChange={e => setClubForm({ ...clubForm, name: e.target.value })} className={inputCls} />
                </div>
                <div className="field" style={{ marginBottom: 12 }}>
                  <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Viti i themelimit</label>
                  <input value={clubForm.founded_year} onChange={e => setClubForm({ ...clubForm, founded_year: e.target.value })} className={inputCls} />
                </div>
                <div className="field" style={{ marginBottom: 12 }}>
                  <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Federata e lidhur</label>
                  <select value={clubForm.federation} onChange={e => setClubForm({ ...clubForm, federation: e.target.value })} className={inputCls}>
                    <option>FFK — Federata e Futbollit të Kosovës</option>
                    <option>UEFA</option>
                  </select>
                </div>
                <div className="field" style={{ marginBottom: 0 }}>
                  <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Ngjyrat e klubit</label>
                  <div style={{ display: "flex", gap: 8, marginTop: 4 }}>
                    {(["primary", "secondary"] as const).map(k => (
                      <div key={k}>
                        <input type="color" value={clubForm.colors[k]} onChange={e => setClubForm({ ...clubForm, colors: { ...clubForm.colors, [k]: e.target.value } })}
                          style={{ width: 36, height: 30, borderRadius: 6, border: "0.5px solid #ddd", cursor: "pointer", padding: 2 }} />
                        <div style={{ fontSize: 9, color: colors.txt3, textAlign: "center", marginTop: 1 }}>{k === "primary" ? t("Kryesore", "Primary") : t("Dytësore", "Secondary")}</div>
                      </div>
                    ))}
                  </div>
                </div>
              </div>
            </div>
            <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
              <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
                <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Logo e klubit", "Club Logo")}</div>
                <div style={{ padding: "12px 14px" }}>
                  <div style={{ display: "flex", alignItems: "center", gap: 12, marginBottom: 10 }}>
                    <div style={{ width: 56, height: 56, borderRadius: 10, background: `${colors.green}22`, border: `0.5px solid ${colors.green}44`, display: "flex", alignItems: "center", justifyContent: "center", fontSize: 18, fontWeight: 500, color: colors.green, flexShrink: 0 }}>FC</div>
                    <div>
                      <div style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{club?.name}</div>
                      <div style={{ fontSize: 10, color: colors.txt3 }}>{t("Logo aktuale", "Current logo")}</div>
                    </div>
                  </div>
                  <div style={{ border: "1px dashed #ddd", borderRadius: 8, padding: 16, textAlign: "center", background: colors.bg2, cursor: "pointer", fontSize: 11, color: colors.txt2 }}
                    onClick={() => showToast("Duke ngarkuar logon...")}>
                    {t("Ndrysho logon", "Change logo")} · PNG, SVG · Max 2MB
                  </div>
                </div>
              </div>
              <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
                <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Kontakti zyrtar", "Official Contact")}</div>
                <div style={{ padding: "12px 14px" }}>
                  <div className="field" style={{ marginBottom: 12 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Email zyrtar</label>
                    <input type="email" value={clubForm.email} onChange={e => setClubForm({ ...clubForm, email: e.target.value })} className={inputCls} />
                  </div>
                  <div className="field" style={{ marginBottom: 12 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Telefon</label>
                    <input type="tel" value={clubForm.phone} onChange={e => setClubForm({ ...clubForm, phone: e.target.value })} className={inputCls} />
                  </div>
                  <div className="field" style={{ marginBottom: 0 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Adresa</label>
                    <input value={clubForm.address} onChange={e => setClubForm({ ...clubForm, address: e.target.value })} className={inputCls} />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* ═══ 2. SEZONI ═══ */}
      {subPage === "sezoni" && seasons && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 10 }}>
            <div>
              <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>{t("Cilësimet e sezonit", "Season Settings")}</div>
              <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>{t("Menaxhimi i sezoneve sportive", "Sport season management")}</div>
            </div>
            <button onClick={() => setShowNewSeason(true)} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer", display: "flex", alignItems: "center", gap: 4 }}>
              + {t("Hap sezon të ri", "Open new season")}
            </button>
          </div>

          <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
            <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", display: "flex", alignItems: "center", justifyContent: "space-between" }}>
              <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Sezoni aktual", "Current Season")}</span>
              <span className={pillCls("g")}>{t("Aktiv", "Active")}</span>
            </div>
            <div style={{ padding: "12px 14px" }}>
              <div style={{ display: "flex", alignItems: "center", justifyContent: "space-between", flexWrap: "wrap", gap: 10 }}>
                <div>
                  <div style={{ fontSize: 18, fontWeight: 500, color: colors.txt }}>{seasons.current.name}</div>
                  <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>
                    {new Date(seasons.current.start_date).toLocaleDateString("sq", { day: "numeric", month: "long", year: "numeric" })} — {new Date(seasons.current.end_date).toLocaleDateString("sq", { day: "numeric", month: "long", year: "numeric" })}
                  </div>
                </div>
                <button onClick={() => setShowCloseSeason(true)} style={{ padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.red, color: "#fff", border: "none", cursor: "pointer" }}>{t("Mbyll sezonin", "Close season")}</button>
              </div>
            </div>
          </div>

          <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
            <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Historia e sezoneve", "Season History")}</div>
            <div style={{ padding: "12px 14px" }}>
              {seasons.history.map((s: any, i: number) => (
                <div key={i} style={{ display: "flex", alignItems: "center", justifyContent: "space-between", padding: "8px 0", borderBottom: "0.5px solid #ddd" }}>
                  <div>
                    <div style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{s.name}</div>
                    <div style={{ fontSize: 10, color: colors.txt3 }}>{s.start} — {s.end}</div>
                  </div>
                  <span className={pillCls("gr")}>{s.status}</span>
                </div>
              ))}
            </div>
          </div>
        </div>
      )}

      {/* ═══ 3. LLOGARIA ═══ */}
      {subPage === "llogaria" && account && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div>
            <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>{t("Cilësimet e llogarisë", "Account Settings")}</div>
            <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>{t("Profili dhe preferencat personale", "Profile and personal preferences")}</div>
          </div>
          <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12, alignItems: "start" }}>
            {/* Personal data */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Të dhënat personale", "Personal Data")}</div>
              <div style={{ padding: "12px 14px" }}>
                <div style={{ display: "flex", flexDirection: "column", alignItems: "center", gap: 8, padding: "12px 0", marginBottom: 14, borderBottom: "0.5px solid #ddd" }}>
                  <div style={{ width: 56, height: 56, borderRadius: "50%", background: `${colors.green}22`, color: colors.green, fontSize: 18, fontWeight: 500, display: "flex", alignItems: "center", justifyContent: "center", border: `2px solid ${colors.green}44` }}>{account.initials}</div>
                  <div style={{ textAlign: "center" }}>
                    <div style={{ fontSize: 13, fontWeight: 500, color: colors.txt }}>{accName}</div>
                    <div style={{ fontSize: 11, color: colors.txt3 }}>{account.email}</div>
                  </div>
                  <button className="btn-sm" style={{ padding: "3px 9px", borderRadius: 8, fontSize: 11, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" }}
                    onClick={() => showToast("Duke ngarkuar foton e profilit...")}>{t("Ndrysho foton e profilit", "Change profile photo")}</button>
                </div>
                <div className="field" style={{ marginBottom: 12 }}>
                  <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Emri i plotë</label>
                  <input value={accName} onChange={e => setAccName(e.target.value)} className={inputCls} />
                </div>
                <div className="field" style={{ marginBottom: 0 }}>
                  <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Gjuha e platformës</label>
                  <select value={accLang} onChange={e => { setAccLang(e.target.value); showToast(e.target.value === "en" ? t("Language changed to English", "Language changed to English!") : t("Gjuha u ndryshua në Shqip", "Language changed to Albanian!")); }} className={inputCls}>
                    <option value="sq">Shqip</option>
                    <option value="en">English</option>
                  </select>
                </div>
                <button onClick={saveAccount} style={{ marginTop: 12, padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer", width: "100%" }}>{t("Ruaj profilin", "Save profile")}</button>
              </div>
            </div>

            <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
              {/* Change email */}
              <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
                <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Ndrysho email adresën", "Change email address")}</div>
                <div style={{ padding: "12px 14px" }}>
                  <div className="field" style={{ marginBottom: 12 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Email aktual</label>
                    <input value={account.email} className={inputDisabled} disabled />
                  </div>
                  <div className="field" style={{ marginBottom: 12 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Email i ri *</label>
                    <input value={emailForm.new_email} onChange={e => setEmailForm({ ...emailForm, new_email: e.target.value })} placeholder="email@fcprishtina.com" className={inputCls} />
                  </div>
                  <div className="field" style={{ marginBottom: 0 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Konfirmo fjalëkalimin *</label>
                    <input type="password" value={emailForm.password} onChange={e => setEmailForm({ ...emailForm, password: e.target.value })} placeholder="Fjalëkalimi aktual" className={inputCls} />
                  </div>
                  <button onClick={changeEmail} style={{ marginTop: 10, padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer", width: "100%" }}>{t("Ndrysho email adresën", "Change email address")}</button>
                </div>
              </div>

              {/* Change password */}
              <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
                <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Ndrysho fjalëkalimin", "Change password")}</div>
                <div style={{ padding: "12px 14px" }}>
                  <div className="field" style={{ marginBottom: 12 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Fjalëkalimi aktual *</label>
                    <input type="password" value={pwForm.current_password} onChange={e => setPwForm({ ...pwForm, current_password: e.target.value })} placeholder="••••••••" className={inputCls} />
                  </div>
                  <div className="field" style={{ marginBottom: 12 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Fjalëkalimi i ri *</label>
                    <input type="password" value={pwForm.new_password} onChange={e => setPwForm({ ...pwForm, new_password: e.target.value })} placeholder="Min. 8 karaktere" className={inputCls} />
                  </div>
                  <div className="field" style={{ marginBottom: 0 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Konfirmo fjalëkalimin e ri *</label>
                    <input type="password" value={pwForm.confirm_password} onChange={e => setPwForm({ ...pwForm, confirm_password: e.target.value })} placeholder="Përsërit fjalëkalimin" className={inputCls} />
                  </div>
                  <button onClick={changePassword} style={{ marginTop: 10, padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer", width: "100%" }}>{t("Ndrysho fjalëkalimin", "Change password")}</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* ═══ 4. NJOFTIMET ═══ */}
      {subPage === "njoftimet" && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 10 }}>
            <div>
              <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>{t("Njoftimet dhe preferencat", "Notifications & Preferences")}</div>
              <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>{t("Kontrollo se çfarë njoftimesh merr", "Control what notifications you receive")}</div>
            </div>
            <button onClick={saveNotifPrefs} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer", display: "flex", alignItems: "center", gap: 4 }}>
              <Save size={13} />{t("Ruaj preferencat", "Save preferences")}
            </button>
          </div>

          <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12, alignItems: "start" }}>
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Njoftimet në platformë", "In-App Notifications")}</div>
              <div style={{ padding: "12px 14px" }}>
                {notifToggles.map((s, i) => (
                  <div key={i} style={{ display: "flex", alignItems: "center", justifyContent: "space-between", padding: "10px 0", borderBottom: i < notifToggles.length - 1 ? "0.5px solid #ddd" : "none" }}>
                    <div>
                      <div style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{s.label}</div>
                      <div style={{ fontSize: 11, color: colors.txt3, marginTop: 1 }}>{s.desc}</div>
                    </div>
                    <Toggle on={s.on} onChange={() => setNotifToggles(prev => prev.map((x, j) => j === i ? { ...x, on: !x.on } : x))} />
                  </div>
                ))}
              </div>
            </div>

            <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
              <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
                <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Emailet automatike", "Automatic Emails")}</div>
                <div style={{ padding: "12px 14px" }}>
                  {emailToggles.map((s, i) => (
                    <div key={i} style={{ display: "flex", alignItems: "center", justifyContent: "space-between", padding: "10px 0", borderBottom: i < emailToggles.length - 1 ? "0.5px solid #ddd" : "none" }}>
                      <div>
                        <div style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{s.label}</div>
                        <div style={{ fontSize: 11, color: colors.txt3, marginTop: 1 }}>{s.desc}</div>
                      </div>
                      <Toggle on={s.on} onChange={() => setEmailToggles(prev => prev.map((x, j) => j === i ? { ...x, on: !x.on } : x))} />
                    </div>
                  ))}
                </div>
              </div>

              <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
                <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Orari i njoftimeve", "Notification Schedule")}</div>
                <div style={{ padding: "12px 14px" }}>
                  <div className="field" style={{ marginBottom: 0 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>{t("Mos disturbo nga ora", "Do not disturb from")}</label>
                    <div style={{ display: "flex", gap: 8, alignItems: "center", marginTop: 4 }}>
                      <select value={quietHours.from} onChange={e => setQuietHours({ ...quietHours, from: e.target.value })} className={inputCls} style={{ flex: 1 }}>
                        <option>22:00</option><option>21:00</option><option>23:00</option>
                      </select>
                      <span style={{ fontSize: 12, color: colors.txt2 }}>{t("deri në", "until")}</span>
                      <select value={quietHours.to} onChange={e => setQuietHours({ ...quietHours, to: e.target.value })} className={inputCls} style={{ flex: 1 }}>
                        <option>07:00</option><option>06:00</option><option>08:00</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* ═══ 5. SIGURIA ═══ */}
      {subPage === "siguria" && security && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div>
            <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>{t("Siguria", "Security")}</div>
            <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>{t("Mbroje llogarinë tënde", "Protect your account")}</div>
          </div>

          <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12, alignItems: "start" }}>
            <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
              {/* 2FA */}
              <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
                <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", display: "flex", alignItems: "center", justifyContent: "space-between" }}>
                  <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Autentikimi me dy hapa (2FA)", "Two-Factor Authentication (2FA)")}</span>
                  <span className={tfaActive ? pillCls("g") : pillCls("r")}>{tfaActive ? t("Aktiv", "Active") : t("Joaktiv", "Inactive")}</span>
                </div>
                <div style={{ padding: "12px 14px" }}>
                  <div style={{ fontSize: 12, color: colors.txt2, marginBottom: 12, lineHeight: 1.6 }}>
                    {t("2fa_description", "Two-factor authentication adds an extra layer of security. Once enabled, each login will also require a code from your authentication app.")}
                  </div>
                  <button onClick={toggleTfa}
                    style={tfaActive ? { padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" } : { padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer" }}>
                    {tfaActive ? t("Çaktivizo 2FA", "Disable 2FA") : t("Aktivizo 2FA", "Enable 2FA")}
                  </button>
                </div>
              </div>

              {/* Login log */}
              <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
                <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Log-u i hyrjeve", "Login Log")}</div>
                <div style={{ padding: "12px 14px" }}>
                  {loginLog.map((l, i) => (
                    <div key={i} style={{ display: "flex", alignItems: "flex-start", gap: 10, padding: "7px 0", borderBottom: "0.5px solid #ddd" }}>
                      <div style={{ width: 7, height: 7, borderRadius: "50%", background: l.dot, marginTop: 4, flexShrink: 0 }} />
                      <div style={{ flex: 1, fontSize: 12, color: colors.txt2 }}>{l.text}</div>
                      <div style={{ fontSize: 10, color: colors.txt3, whiteSpace: "nowrap" }}>{l.time}</div>
                    </div>
                  ))}
                </div>
              </div>
            </div>

            {/* Active sessions */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", display: "flex", alignItems: "center", justifyContent: "space-between" }}>
                <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Seancat aktive", "Active Sessions")}</span>
                <span style={{ fontSize: 11, color: colors.txt3 }}>{t("Pajisjet e kyçura", "Connected Devices")}</span>
              </div>
              <div style={{ padding: "12px 14px" }}>
                {sessions.map((s, i) => (
                  <div key={i} style={{ display: "flex", alignItems: "center", gap: 10, padding: "8px 0", borderBottom: "0.5px solid #ddd" }}>
                    <div style={{ flex: 1 }}>
                      <div style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{s.device}</div>
                      <div style={{ fontSize: 10, color: colors.txt3 }}>{s.location} · {s.time}</div>
                    </div>
                    {s.current ? (
                      <span className={pillCls("g")}>{t("Ky pajisje", "This device")}</span>
                    ) : (
                      <button onClick={() => revokeSession(i)} style={{ padding: "3px 9px", borderRadius: 8, fontSize: 11, fontWeight: 500, background: "none", color: "#a32d2d", border: "0.5px solid #e24b4a44", cursor: "pointer" }}>{t("Shkyç", "Log out")}</button>
                    )}
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      )}

      {/* ── MODAL: New Season ── */}
      {showNewSeason && (
        <div style={{ position: "fixed", inset: 0, background: "rgba(0,0,0,.4)", display: "flex", alignItems: "center", justifyContent: "center", zIndex: 50 }} onClick={e => { if (e.target === e.currentTarget) setShowNewSeason(false); }}>
          <div style={{ background: colors.bg, borderRadius: 12, border: "0.5px solid #ddd", padding: 20, width: 360 }}>
            <h3 style={{ fontSize: 14, fontWeight: 500, marginBottom: 14, color: colors.txt }}>{t("Hap sezon të ri", "Open new season")}</h3>
            <div className="field" style={{ marginBottom: 12 }}>
              <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Emri i sezonit *</label>
              <input value={newSeason.name} onChange={e => setNewSeason({ ...newSeason, name: e.target.value })} placeholder="p.sh. Sezoni 2025/26" className={inputCls} />
            </div>
            <div style={{ display: "flex", gap: 10, marginBottom: 12 }}>
              <div className="field" style={{ flex: 1 }}>
                <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Data e fillimit *</label>
                <input type="date" value={newSeason.start_date} onChange={e => setNewSeason({ ...newSeason, start_date: e.target.value })} className={inputCls} />
              </div>
              <div className="field" style={{ flex: 1 }}>
                <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Data e mbarimit *</label>
                <input type="date" value={newSeason.end_date} onChange={e => setNewSeason({ ...newSeason, end_date: e.target.value })} className={inputCls} />
              </div>
            </div>
            <div style={{ background: `${colors.yellow}18`, borderRadius: 8, padding: "10px 12px", fontSize: 11, color: "#633806", borderLeft: "3px solid #f5a623" }}>
              {t("Hapja e sezonit të ri do të arkivojë sezonin aktual 2024/25.", "Opening a new season will archive the current season 2024/25.")}
            </div>
            <div style={{ display: "flex", gap: 8, justifyContent: "flex-end", marginTop: 14 }}>
              <button onClick={() => setShowNewSeason(false)} style={{ padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" }}>{t("Anulo", "Cancel")}</button>
              <button onClick={addSeason} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer" }}>{t("Hap sezonin", "Open season")}</button>
            </div>
          </div>
        </div>
      )}

      {/* ── MODAL: Close Season ── */}
      {showCloseSeason && (
        <div style={{ position: "fixed", inset: 0, background: "rgba(0,0,0,.4)", display: "flex", alignItems: "center", justifyContent: "center", zIndex: 50 }} onClick={e => { if (e.target === e.currentTarget) setShowCloseSeason(false); }}>
          <div style={{ background: colors.bg, borderRadius: 12, border: "0.5px solid #ddd", padding: 20, width: 360 }}>
            <h3 style={{ fontSize: 14, fontWeight: 500, marginBottom: 14, color: colors.txt }}>{t("Mbyll sezonin 2024/25", "Close season 2024/25")}</h3>
            <div style={{ background: `${colors.red}18`, borderRadius: 8, padding: "12px 14px", fontSize: 12, color: "#a32d2d", borderLeft: "3px solid #e24b4a", marginBottom: 14 }}>
              {t("close_season_warning", "This action is irreversible. The season will be archived and all teams will return to inactive status.")}
            </div>
            <div className="field" style={{ marginBottom: 0 }}>
              <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>{t('Shkruaj "MBYLL" për të konfirmuar', 'Type "MBYLL" to confirm')}</label>
              <input value={closeConfirm} onChange={e => setCloseConfirm(e.target.value)} placeholder="MBYLL" className={inputCls} />
            </div>
            <div style={{ display: "flex", gap: 8, justifyContent: "flex-end", marginTop: 14 }}>
              <button onClick={() => { setShowCloseSeason(false); setCloseConfirm(""); }} style={{ padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" }}>{t("Anulo", "Cancel")}</button>
              <button onClick={closeSeasonFn} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.red, color: "#fff", border: "none", cursor: "pointer" }}>{t("Mbyll sezonin", "Close season")}</button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
