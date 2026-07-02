import { useEffect, useState } from "react";
import { User, Calendar, MapPin, CircleOff, Plus, Save, X, Trash2, ChevronDown, ChevronRight, AlertTriangle } from "lucide-react";
import api from "@/lib/api";
import { useLanguage } from "@/i18n/LanguageContext";

type SubPage = "profili" | "sezoni" | "fushat";

interface ClubProfile {
  name: string; abbreviation: string; founded_year: number;
  license_number: string; city: string; country: string;
  address: string; federation: string; category: string;
  email: string; phone: string; website: string;
  description: string; status: string; plan: string; league: string;
  colors: { primary: string; secondary: string; accent: string };
  social: { facebook: string; instagram: string; youtube: string; twitter: string };
}

interface SeasonStats { matches: number; goals: number; players?: number; wins?: number; draws?: number; losses?: number; record?: string; }
interface SeasonHistory { name: string; start_date: string; end_date: string; is_active: boolean; is_closed: boolean; stats: SeasonStats; achievements: string[]; }
interface SeasonData { current: { name: string; start_date: string; end_date: string; is_active: boolean; competitions: string[]; stats: SeasonStats }; history: SeasonHistory[]; }

interface AvailabilitySlot { day: string; pct: number; hours: string; }
interface TrainingField { id: number; name: string; type: string; status: string; address: string; capacity: number; surface: string; dimensions: string; has_lighting: boolean; lighting_detail: string; locker_rooms: number; notes: string; teams?: string[]; maintenance_until?: string; availability: AvailabilitySlot[]; }

const colors = { green: "#1a9e5c", greenL: "#e8f7f0", greenD: "#0d5c36", red: "#e24b4a", yellow: "#f5a623", blue: "#185fa5", txt: "#1a1a1a", txt2: "#666", txt3: "#999", bg: "#ffffff", bg2: "#f5f5f4", bg3: "#eeede8" };

const inputCls = "w-full px-2.5 py-[7px] rounded-lg border text-[12px] outline-none transition-[border-color] duration-150";
const inputBase = (err?: boolean) => `${inputCls} ${err ? "border-red-400" : "border-[#ddd]"} bg-[#f5f5f4] focus:border-[#1a9e5c] focus:bg-white text-[#1a1a1a]`;

const pillCls = (variant: string) => {
  const m: Record<string, string> = {
    g: "bg-[#1a9e5c18] text-[#0d6b3e]", r: "bg-[#e24b4a18] text-[#a32d2d]",
    y: "bg-[#f5a62318] text-[#633806]", b: "bg-[#3b8bd418] text-[#0c447c]", gr: "bg-[#eeede8] text-[#666]",
  };
  return `inline-block rounded-full text-[10px] font-medium px-2 py-[2px] ${m[variant] || m.gr}`;
};

const statusPill = (s: string) => {
  if (s === "Aktive" || s === "Aktiv") return pillCls("g");
  if (s === "Mirëmbajtje") return pillCls("y");
  if (s === "Joaktive" || s === "Jo aktive") return pillCls("r");
  return pillCls("gr");
};

export default function DashboardKlubi({ showToast }: { showToast: (msg: string) => void }) {
  const { t } = useLanguage();
  const [subPage, setSubPage] = useState<SubPage>("profili");
  const [loading, setLoading] = useState(true);
  const [profile, setProfile] = useState<ClubProfile | null>(null);
  const [seasons, setSeasons] = useState<SeasonData | null>(null);
  const [fields, setFields] = useState<TrainingField[]>([]);

  // modals
  const [showSeasonModal, setShowSeasonModal] = useState(false);
  const [showCloseSeasonModal, setShowCloseSeasonModal] = useState(false);
  const [showFieldModal, setShowFieldModal] = useState(false);

  // form state
  const [newSeason, setNewSeason] = useState({ name: "", start_date: "", end_date: "", competitions: ["Superliga", "Kupa e Kosovës"] });
  const [closeConfirm, setCloseConfirm] = useState("");
  const [newField, setNewField] = useState({ name: "", type: "Artificiale", status: "Aktive", address: "", capacity: "", dimensions: "", has_lighting: true, locker_rooms: "" });

  // collapsed seasons
  const [collapsedSeasons, setCollapsedSeasons] = useState<Record<string, boolean>>({});

  // profile edit
  const [editProfile, setEditProfile] = useState<ClubProfile | null>(null);

  useEffect(() => {
    Promise.all([
      api.get("/club/profile"),
      api.get("/club/seasons"),
      api.get("/club/fields"),
    ]).then(([p, s, f]) => {
      setProfile(p.data);
      setEditProfile(p.data);
      setSeasons(s.data);
      setFields(f.data.fields);
    }).catch(() => showToast(t("Nuk u lidh me serverin", "Could not connect to server"))).finally(() => setLoading(false));
  }, []);

  if (loading) {
    return <div className="flex items-center justify-center h-48 text-[13px]" style={{ color: colors.txt2 }}>{t("Duke ngarkuar...", "Loading...")}</div>;
  }

  const saveProfile = () => {
    if (!editProfile) return;
    api.put("/club/profile", editProfile).then(() => {
      setProfile(editProfile);
      showToast(t("Ndryshimet u ruajtën me sukses!", "Changes saved successfully!"));
    }).catch(() => showToast(t("Gabim gjatë ruajtjes", "Error during saving")));
  };

  const handleCreateSeason = () => {
    if (!newSeason.name.trim()) { showToast(t("Shkruaj emrin e sezonit!", "Enter the season name!")); return; }
    api.post("/club/seasons", newSeason).then((r) => {
      showToast(r.data.message);
      setShowSeasonModal(false);
      setNewSeason({ name: "", start_date: "", end_date: "", competitions: ["Superliga", "Kupa e Kosovës"] });
    }).catch(() => showToast(t("Gabim gjatë krijimit", "Error during creation")));
  };

  const handleCloseSeason = () => {
    if (closeConfirm !== "MBYLL") { showToast(t("Shkruaj 'MBYLL' për të konfirmuar!", "Type 'CLOSE' to confirm!")); return; }
    api.post("/club/seasons/close").then((r) => {
      showToast(r.data.message);
      setShowCloseSeasonModal(false);
      setCloseConfirm("");
    }).catch(() => showToast(t("Gabim gjatë mbylljes", "Error during closing")));
  };

  const handleAddField = () => {
    if (!newField.name.trim()) { showToast(t("Shkruaj emrin e fushës!", "Enter the field name!")); return; }
    api.post("/club/fields", newField).then((r) => {
      showToast(r.data.message);
      setShowFieldModal(false);
      setNewField({ name: "", type: "Artificiale", status: "Aktive", address: "", capacity: "", dimensions: "", has_lighting: true, locker_rooms: "" });
    }).catch(() => showToast(t("Gabim gjatë shtimit", "Error during addition")));
  };

  const deleteField = (id: number, name: string) => {
    api.delete(`/club/fields/${id}`).then(() => {
      setFields(fields.filter(f => f.id !== id));
      showToast(`"${name}" u fshi me sukses.`);
    }).catch(() => showToast(t("Gabim gjatë fshirjes", "Error during deletion")));
  };

  const toggleSeasonCollapse = (name: string) => {
    setCollapsedSeasons(prev => ({ ...prev, [name]: !prev[name] }));
  };

  const sidebarItems: { id: SubPage; label: string; icon: React.ReactNode }[] = [
    { id: "profili", label: t("Profili i klubit", "Club Profile"), icon: <User size={13} /> },
    { id: "sezoni", label: t("Sezoni", "Season"), icon: <Calendar size={13} /> },
    { id: "fushat", label: t("Fushat e stërvitjes", "Training Fields"), icon: <MapPin size={13} /> },
  ];

  const renderStat = (val: string | number, label: string) => (
    <div style={{ background: colors.bg2, borderRadius: 8, padding: "8px 10px", textAlign: "center" }}>
      <div style={{ fontSize: 18, fontWeight: 500, color: colors.txt, lineHeight: 1 }}>{val}</div>
      <div style={{ fontSize: "9.5px", color: colors.txt3, marginTop: 2 }}>{label}</div>
    </div>
  );

  const dayBar = (pct: number, color: string = colors.green) => (
    <div style={{ flex: 1, background: colors.bg3, borderRadius: 3, height: 8 }}>
      <div style={{ background: pct === 0 ? colors.red : color, width: `${pct}%`, height: 8, borderRadius: 3 }} />
    </div>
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

      {/* ═══ PROFILI I KLUBIT ═══ */}
      {subPage === "profili" && editProfile && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 10 }}>
            <div>
              <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>{t("Profili i klubit", "Club Profile")}</div>
              <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>{t("Informacioni zyrtar i", "Official information for")} {profile?.name}</div>
            </div>
            <div style={{ display: "flex", gap: 8 }}>
              <button onClick={() => setEditProfile(profile)} className="btn-o" style={{ padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" }}>
                <X size={13} style={{ marginRight: 4 }} />Anullo
              </button>
              <button onClick={saveProfile} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer", display: "flex", alignItems: "center", gap: 4 }}>
                <Save size={13} />Ruaj ndryshimet
              </button>
            </div>
          </div>

          <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12 }}>
            {/* Left column */}
            <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
              {/* Visual Identity */}
              <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
                <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Identiteti vizual", "Visual Identity")}</div>
                <div style={{ padding: 14 }}>
                  <div className="field" style={{ marginBottom: 12 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Logo e klubit", "Club Logo")}</label>
                    <div style={{ border: "1px dashed #ddd", borderRadius: 12, padding: 16, textAlign: "center", background: colors.bg2 }}>
                      <div style={{ width: 52, height: 52, borderRadius: 10, background: `${colors.green}22`, margin: "0 auto 8px", display: "flex", alignItems: "center", justifyContent: "center", fontSize: 16, fontWeight: 500, color: colors.green }}>{profile?.abbreviation || "FC"}</div>
                      <div style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Ndrysho logon", "Change Logo")}</div>
                      <div style={{ fontSize: 10, color: colors.txt3, marginTop: 2 }}>{t("PNG, SVG · Rekomandohet 512×512px", "PNG, SVG · 512×512px recommended")}</div>
                    </div>
                  </div>
                  <div className="field" style={{ marginBottom: 12 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Ngjyrat zyrtare", "Official Colors")}</label>
                    <div style={{ display: "flex", gap: 8, alignItems: "center" }}>
                      {(["primary", "secondary", "accent"] as const).map(k => (
                        <div key={k}>
                          <input type="color" value={editProfile.colors[k]} onChange={e => setEditProfile({ ...editProfile, colors: { ...editProfile.colors, [k]: e.target.value } })}
                            style={{ width: 36, height: 32, borderRadius: 6, border: "0.5px solid #ddd", cursor: "pointer", padding: 2 }} />
                          <div style={{ fontSize: "9.5px", color: colors.txt3, textAlign: "center", marginTop: 2 }}>{k === "primary" ? t("Kryesore", "Primary") : k === "secondary" ? t("Dytësore", "Secondary") : t("Aksent", "Accent")}</div>
                        </div>
                      ))}
                    </div>
                  </div>
                  <div className="field" style={{ marginBottom: 0 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Fanella kryesore", "Primary Kit")}</label>
                    <div style={{ border: "1px dashed #ddd", borderRadius: 12, padding: 10, textAlign: "center", background: colors.bg2, cursor: "pointer" }}>
                      <div style={{ fontSize: 11, color: colors.txt2 }}>{t("Ngarko foton e fanellës", "Upload Kit Photo")}</div>
                      <div style={{ fontSize: 10, color: colors.txt3 }}>PNG, JPG · Max 2MB</div>
                    </div>
                  </div>
                </div>
              </div>

              {/* Social Networks */}
              <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
                <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Rrjetet sociale", "Social Networks")}</div>
                <div style={{ padding: 14 }}>
                  {(["facebook", "instagram", "youtube", "twitter"] as const).map(s => (
                    <div className="field" key={s} style={{ marginBottom: s === "twitter" ? 0 : 12 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{s.charAt(0).toUpperCase() + s.slice(1)}</label>
                      <input type="url" value={editProfile.social[s]} onChange={e => setEditProfile({ ...editProfile, social: { ...editProfile.social, [s]: e.target.value } })} className={inputBase()} placeholder={`https://${s}.com/...`} />
                    </div>
                  ))}
                </div>
              </div>
            </div>

            {/* Right column */}
            <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
              {/* Basic Info */}
              <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
                <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Informacioni bazë", "Basic Information")}</div>
                <div style={{ padding: 14 }}>
                  <div style={{ display: "flex", gap: 10 }}>
                    <div className="field" style={{ flex: 1, marginBottom: 12 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Emri zyrtar i klubit *", "Official Club Name *")}</label>
                      <input value={editProfile.name} onChange={e => setEditProfile({ ...editProfile, name: e.target.value })} className={inputBase()} />
                    </div>
                    <div className="field" style={{ maxWidth: 90, marginBottom: 12 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Shkurtesa", "Abbreviation")}</label>
                      <input value={editProfile.abbreviation} onChange={e => setEditProfile({ ...editProfile, abbreviation: e.target.value })} maxLength={5} className={inputBase()} />
                    </div>
                  </div>
                  <div style={{ display: "flex", gap: 10 }}>
                    <div className="field" style={{ flex: 1, marginBottom: 12 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Viti i themelimit", "Year Founded")}</label>
                      <input type="number" value={editProfile.founded_year} onChange={e => setEditProfile({ ...editProfile, founded_year: +e.target.value })} className={inputBase()} />
                    </div>
                    <div className="field" style={{ flex: 1, marginBottom: 12 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Nr. i licencës", "License No.")}</label>
                      <input value={editProfile.license_number} onChange={e => setEditProfile({ ...editProfile, license_number: e.target.value })} className={inputBase()} />
                    </div>
                  </div>
                  <div style={{ display: "flex", gap: 10 }}>
                    <div className="field" style={{ flex: 1, marginBottom: 12 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Qyteti *", "City *")}</label>
                      <input value={editProfile.city} onChange={e => setEditProfile({ ...editProfile, city: e.target.value })} className={inputBase()} />
                    </div>
                    <div className="field" style={{ flex: 1, marginBottom: 12 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Shteti", "Country")}</label>
                      <input value={editProfile.country} onChange={e => setEditProfile({ ...editProfile, country: e.target.value })} className={inputBase()} />
                    </div>
                  </div>
                  <div className="field" style={{ marginBottom: 12 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Adresa e selisë", "Headquarters Address")}</label>
                    <input value={editProfile.address} onChange={e => setEditProfile({ ...editProfile, address: e.target.value })} className={inputBase()} />
                  </div>
                  <div style={{ display: "flex", gap: 10 }}>
                    <div className="field" style={{ flex: 1, marginBottom: 0 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Federata *", "Federation *")}</label>
                      <select value={editProfile.federation} onChange={e => setEditProfile({ ...editProfile, federation: e.target.value })} className={inputBase()}>
                        <option>{t("FFK — Federata e Futbollit të Kosovës", "FFK — Football Federation of Kosovo")}</option>
                        <option>{t("FSHF — Federata Shqiptare", "FSHF — Albanian Football Federation")}</option>
                        <option>UEFA</option>
                        <option>{t("Tjetër", "Other")}</option>
                      </select>
                    </div>
                    <div className="field" style={{ flex: 1, marginBottom: 0 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Kategoria", "Category")}</label>
                      <select value={editProfile.category} onChange={e => setEditProfile({ ...editProfile, category: e.target.value })} className={inputBase()}>
                        <option>{t("Superliga", "Super League")}</option>
                        <option>{t("Liga e parë", "First League")}</option>
                        <option>{t("Liga e dytë", "Second League")}</option>
                        <option>{t("Amatore", "Amateur")}</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              {/* Contacts */}
              <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
                <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Kontaktet zyrtare", "Official Contacts")}</div>
                <div style={{ padding: 14 }}>
                  <div style={{ display: "flex", gap: 10 }}>
                    <div className="field" style={{ flex: 1, marginBottom: 12 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Email zyrtar *", "Official Email *")}</label>
                      <input type="email" value={editProfile.email} onChange={e => setEditProfile({ ...editProfile, email: e.target.value })} className={inputBase()} />
                    </div>
                    <div className="field" style={{ flex: 1, marginBottom: 12 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Telefon", "Phone")}</label>
                      <input type="tel" value={editProfile.phone} onChange={e => setEditProfile({ ...editProfile, phone: e.target.value })} className={inputBase()} />
                    </div>
                  </div>
                  <div className="field" style={{ marginBottom: 0 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Faqja e internetit", "Website")}</label>
                    <input type="url" value={editProfile.website} onChange={e => setEditProfile({ ...editProfile, website: e.target.value })} className={inputBase()} />
                  </div>
                </div>
              </div>

              {/* History */}
              <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
                <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Historia e klubit", "Club History")}</div>
                <div style={{ padding: 14 }}>
                  <div className="field" style={{ marginBottom: 0 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Përshkrimi / Historia", "Description / History")}</label>
                    <textarea value={editProfile.description} onChange={e => setEditProfile({ ...editProfile, description: e.target.value })}
                      style={{ ...inputBase(), minHeight: 72, resize: "vertical" }} />
                    <div style={{ fontSize: 10, color: colors.txt3, marginTop: 3 }}>{t("Ky tekst do të shfaqet në profilin publik të klubit", "This text will appear on the club's public profile")}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* ═══ SEZONI ═══ */}
      {subPage === "sezoni" && seasons && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 10 }}>
            <div>
              <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>{t("Menaxhimi i sezonit", "Season Management")}</div>
              <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>{t("Sezoni aktual dhe historia e sezoneve", "Current season and season history")}</div>
            </div>
            <button onClick={() => setShowSeasonModal(true)} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer", display: "flex", alignItems: "center", gap: 4 }}>
              <Plus size={13} />Hap sezon të ri
            </button>
          </div>

          {/* Current Season */}
          <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
            <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", display: "flex", alignItems: "center", justifyContent: "space-between" }}>
              <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Sezoni aktual", "Current Season")}</span>
              <span className={pillCls("g")}>{t("Aktiv", "Active")}</span>
            </div>
            <div style={{ padding: 14 }}>
              <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 16, marginBottom: 14 }}>
                <div>
                  <div style={{ display: "flex", gap: 10, marginBottom: 12 }}>
                    <div className="field" style={{ flex: 1 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Emri i sezonit", "Season Name")}</label>
                      <input value={seasons.current.name} className={inputBase()} readOnly />
                    </div>
                  </div>
                  <div style={{ display: "flex", gap: 10 }}>
                    <div className="field" style={{ flex: 1, marginBottom: 12 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Data e fillimit", "Start Date")}</label>
                      <input type="date" value={seasons.current.start_date} className={inputBase()} readOnly />
                    </div>
                    <div className="field" style={{ flex: 1, marginBottom: 12 }}>
                      <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Data e mbarimit", "End Date")}</label>
                      <input type="date" value={seasons.current.end_date} className={inputBase()} readOnly />
                    </div>
                  </div>
                  <div className="field" style={{ marginBottom: 0 }}>
                    <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Kompeticionet aktive", "Active Competitions")}</label>
                    <div style={{ display: "flex", flexWrap: "wrap", gap: 5, marginTop: 4 }}>
                      {seasons.current.competitions.map((c: string, i: number) => (
                        <span key={i} className={i === 0 ? pillCls("g") : pillCls("b")}>{c}</span>
                      ))}
                      <span className={pillCls("gr")}>+ Shto</span>
                    </div>
                  </div>
                </div>
                <div>
                  <div style={{ fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 8 }}>{t("Statistikat e sezonit", "Season Statistics")}</div>
                  <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr 1fr", gap: 8 }}>
                    {renderStat(seasons.current.stats.matches, "Ndeshje")}
                    {renderStat(seasons.current.stats.goals, "Gola")}
                    {renderStat(seasons.current.stats.players ?? 0, "Lojtarë")}
                  </div>
                  <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr 1fr", gap: 8, marginTop: 8 }}>
                    {renderStat(seasons.current.stats.wins ?? 0, "Fitore")}
                    {renderStat(seasons.current.stats.draws ?? 0, "Barazime")}
                    {renderStat(seasons.current.stats.losses ?? 0, "Humbje")}
                  </div>
                </div>
              </div>
              <div style={{ display: "flex", gap: 8, paddingTop: 12, borderTop: "0.5px solid #ddd" }}>
                <button className="btn-o" style={{ padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" }}>{t("Ruaj ndryshimet", "Save Changes")}</button>
                <button onClick={() => setShowCloseSeasonModal(true)} style={{ padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.red, color: "#fff", border: "none", cursor: "pointer" }}>{t("Mbyll sezonin", "Close Season")}</button>
              </div>
            </div>
          </div>

          {/* Season History */}
          <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
            <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>{t("Historia e sezoneve", "Season History")}</div>
            <div style={{ padding: 14 }}>
              {seasons.history.map((s: SeasonHistory) => {
                const isOpen = collapsedSeasons[s.name];
                return (
                  <div key={s.name} onClick={() => toggleSeasonCollapse(s.name)}
                    style={{
                      background: colors.bg2, borderRadius: 8, padding: "10px 12px", marginBottom: 8,
                      cursor: "pointer", border: "0.5px solid transparent", transition: "all .15s",
                      ...(isOpen ? { borderColor: "#ddd" } : {}),
                    }}>
                    <div style={{ display: "flex", alignItems: "center", justifyContent: "space-between" }}>
                      <div>
                        <div style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{s.name}</div>
                        <div style={{ fontSize: 10, color: colors.txt3, marginTop: 1 }}>
                          {new Date(s.start_date).toLocaleDateString("sq", { day: "numeric", month: "long", year: "numeric" })} — {new Date(s.end_date).toLocaleDateString("sq", { day: "numeric", month: "long", year: "numeric" })}
                        </div>
                      </div>
                      <div style={{ display: "flex", gap: 6, alignItems: "center" }}>
                        <span className={pillCls("gr")}>I mbyllur</span>
                        {isOpen ? <ChevronDown size={12} style={{ color: colors.txt3 }} /> : <ChevronRight size={12} style={{ color: colors.txt3 }} />}
                      </div>
                    </div>
                    {isOpen && (
                      <div style={{ marginTop: 10, paddingTop: 10, borderTop: "0.5px solid #ddd" }}>
                        <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr 1fr", gap: 8 }}>
                          {renderStat(s.stats.matches, "Ndeshje")}
                          {renderStat(s.stats.goals, "Gola")}
                          {renderStat(s.stats.record ?? "—", "Rezultati")}
                        </div>
                        {s.achievements.length > 0 && (
                          <div style={{ marginTop: 8, display: "flex", gap: 5 }}>
                            {s.achievements.map((a: string, i: number) => (
                              <span key={i} className={i === 0 ? pillCls("g") : pillCls("b")}>{a}</span>
                            ))}
                          </div>
                        )}
                      </div>
                    )}
                  </div>
                );
              })}
            </div>
          </div>
        </div>
      )}

      {/* ═══ FUSHAT E STËRVITJES ═══ */}
      {subPage === "fushat" && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 10 }}>
            <div>
              <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>{t("Fushat e stërvitjes", "Training Fields")}</div>
              <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>{t("Menaxhimi i infrastrukturës sportive", "Sports Infrastructure Management")}</div>
            </div>
            <button onClick={() => setShowFieldModal(true)} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer", display: "flex", alignItems: "center", gap: 4 }}>
              <Plus size={13} />{t("Shto fushë", "Add Field")}
            </button>
          </div>

          {fields.map((f: TrainingField) => (
            <div key={f.id} className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden", marginBottom: 0 }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", display: "flex", alignItems: "center", justifyContent: "space-between" }}>
                <div style={{ display: "flex", alignItems: "center", gap: 8 }}>
                  <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{f.name}</span>
                  <span className={statusPill(f.status)}>{f.status}</span>
                  <span className={f.type === "Artificiale" ? pillCls("b") : f.type === "Sallë" ? pillCls("gr") : pillCls("gr")}>{f.type}</span>
                </div>
                <div style={{ display: "flex", gap: 6 }}>
                  <button className="btn-o" style={{ fontSize: 11, padding: "4px 10px", borderRadius: 8, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" }}>{t("Edito", "Edit")}</button>
                  <button onClick={() => deleteField(f.id, f.name)} style={{ fontSize: 11, padding: "4px 10px", borderRadius: 8, background: "none", color: "#a32d2d", border: "0.5px solid #e24b4a44", cursor: "pointer" }}>
                    <Trash2 size={12} />
                  </button>
                </div>
              </div>
              <div style={{ padding: 14 }}>
                {f.status === "Mirëmbajtje" && (
                  <div style={{ background: `${colors.yellow}18`, border: "0.5px solid #f5a62344", borderRadius: 8, padding: "8px 12px", fontSize: "11.5px", color: "#633806", display: "flex", gap: 8, alignItems: "center", marginBottom: 10 }}>
                    <AlertTriangle size={14} />{f.notes}
                  </div>
                )}
                <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 16 }}>
                  <div>
                    <InfoRow label="Adresa" val={f.address} />
                    <InfoRow label="Kapaciteti" val={`${f.capacity?.toLocaleString() ?? "—"} spektatorë`} />
                    <InfoRow label="Lloji i sipërfaqes" val={f.surface} />
                    <InfoRow label="Dimensionet" val={f.dimensions} />
                    <InfoRow label="Ndriçimi" val={f.lighting_detail} />
                    <InfoRow label="Zhveshtorja" val={`${f.locker_rooms} dhoma`} last />
                  </div>
                  <div>
                    {f.teams && (
                      <>
                        <div style={{ fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 6 }}>{t("Ekipet që e përdorin", "Teams Using It")}</div>
                        <div style={{ display: "flex", flexWrap: "wrap", gap: 5, marginBottom: 10 }}>
                          {f.teams.map((t: string, i: number) => <span key={i} className={pillCls("b")}>{t}</span>)}
                        </div>
                      </>
                    )}
                    {f.availability.length > 0 && (
                      <>
                        <div style={{ fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 6 }}>{t("Disponueshmëria javore", "Weekly Availability")}</div>
                        <div style={{ display: "flex", flexDirection: "column", gap: 4 }}>
                          {f.availability.map((a: AvailabilitySlot, i: number) => (
                            <div key={i} style={{ display: "flex", gap: 6, alignItems: "center" }}>
                              <span style={{ fontSize: 11, color: colors.txt2, minWidth: 48 }}>{a.day}</span>
                              {dayBar(a.pct, a.pct === 100 ? colors.green : a.pct >= 50 ? colors.blue : colors.green)}
                              <span style={{ fontSize: 10, color: colors.txt3, minWidth: 100, textAlign: "right" }}>{a.hours}</span>
                            </div>
                          ))}
                        </div>
                      </>
                    )}
                    {f.notes && !f.maintenance_until && (
                      <div style={{ marginTop: 10, paddingTop: 10, borderTop: "0.5px solid #ddd", fontSize: 11, color: colors.txt2 }}>{f.notes}</div>
                    )}
                  </div>
                </div>
              </div>
            </div>
          ))}
        </div>
      )}

      {/* ── MODAL: New Season ── */}
      {showSeasonModal && (
        <div style={{ position: "fixed", inset: 0, background: "rgba(0,0,0,.4)", display: "flex", alignItems: "center", justifyContent: "center", zIndex: 50 }} onClick={e => { if (e.target === e.currentTarget) setShowSeasonModal(false); }}>
          <div style={{ background: colors.bg, borderRadius: 12, border: "0.5px solid #ddd", padding: 20, width: 340, maxHeight: "90vh", overflowY: "auto" }}>
            <h3 style={{ fontSize: 14, fontWeight: 500, marginBottom: 14, color: colors.txt }}>{t("Hap sezon të ri", "Open New Season")}</h3>
            <div style={{ background: `${colors.yellow}18`, border: "0.5px solid #f5a62344", borderRadius: 8, padding: "8px 12px", fontSize: "11.5px", color: "#633806", marginBottom: 12 }}>
              {t("Sezoni aktual", "Current season")} 2024/25 {t("do të mbetet aktiv derisa ta mbyllni manualisht.", "will remain active until manually closed.")}
            </div>
            <div className="field" style={{ marginBottom: 12 }}>
              <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Emri i sezonit *", "Season Name *")}</label>
              <input value={newSeason.name} onChange={e => setNewSeason({ ...newSeason, name: e.target.value })} placeholder="p.sh. Sezoni 2025/26" className={inputBase()} />
            </div>
            <div style={{ display: "flex", gap: 10 }}>
              <div className="field" style={{ flex: 1, marginBottom: 12 }}>
                <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Data e fillimit", "Start Date")}</label>
                <input type="date" value={newSeason.start_date} onChange={e => setNewSeason({ ...newSeason, start_date: e.target.value })} className={inputBase()} />
              </div>
              <div className="field" style={{ flex: 1, marginBottom: 12 }}>
                <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Data e mbarimit", "End Date")}</label>
                <input type="date" value={newSeason.end_date} onChange={e => setNewSeason({ ...newSeason, end_date: e.target.value })} className={inputBase()} />
              </div>
            </div>
            <div className="field" style={{ marginBottom: 0 }}>
              <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Kompeticionet", "Competitions")}</label>
              <div style={{ display: "flex", flexDirection: "column", gap: 5, marginTop: 4 }}>
                {["Superliga", "Kupa e Kosovës", "Turne miqësor"].map((comp, i) => (
                  <label key={i} style={{ display: "flex", alignItems: "center", gap: 6, fontSize: "11.5px", fontWeight: 400, cursor: "pointer", color: colors.txt }}>
                    <input type="checkbox" checked={newSeason.competitions.includes(comp)}
                      onChange={e => {
                        if (e.target.checked) setNewSeason({ ...newSeason, competitions: [...newSeason.competitions, comp] });
                        else setNewSeason({ ...newSeason, competitions: newSeason.competitions.filter(c => c !== comp) });
                      }} /> {comp}
                  </label>
                ))}
              </div>
            </div>
            <div style={{ display: "flex", gap: 8, justifyContent: "flex-end", marginTop: 14 }}>
              <button onClick={() => setShowSeasonModal(false)} style={{ padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" }}>{t("Anulo", "Cancel")}</button>
              <button onClick={handleCreateSeason} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer" }}>{t("Krijo sezonin", "Create Season")}</button>
            </div>
          </div>
        </div>
      )}

      {/* ── MODAL: Close Season ── */}
      {showCloseSeasonModal && (
        <div style={{ position: "fixed", inset: 0, background: "rgba(0,0,0,.4)", display: "flex", alignItems: "center", justifyContent: "center", zIndex: 50 }} onClick={e => { if (e.target === e.currentTarget) setShowCloseSeasonModal(false); }}>
          <div style={{ background: colors.bg, borderRadius: 12, border: "0.5px solid #ddd", padding: 20, width: 340 }}>
            <h3 style={{ fontSize: 14, fontWeight: 500, marginBottom: 14, color: colors.txt }}>{t("Mbyll sezonin", "Close Season")}</h3>
            <div style={{ background: `${colors.red}12`, border: "0.5px solid #e24b4a44", borderRadius: 8, padding: 10, fontSize: "11.5px", color: "#a32d2d", marginBottom: 12 }}>
              Kjo veprim është e pakthyeshme. Të gjitha të dhënat do të arkivohen.
            </div>
            <div className="field" style={{ marginBottom: 0 }}>
              <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t('Shkruaj "MBYLL" për të konfirmuar', 'Type "CLOSE" to confirm')}</label>
              <input value={closeConfirm} onChange={e => setCloseConfirm(e.target.value)} placeholder="MBYLL" className={inputBase()} />
            </div>
            <div style={{ display: "flex", gap: 8, justifyContent: "flex-end", marginTop: 14 }}>
              <button onClick={() => { setShowCloseSeasonModal(false); setCloseConfirm(""); }} style={{ padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" }}>{t("Anulo", "Cancel")}</button>
              <button onClick={handleCloseSeason} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.red, color: "#fff", border: "none", cursor: "pointer" }}>{t("Mbyll sezonin", "Close Season")}</button>
            </div>
          </div>
        </div>
      )}

      {/* ── MODAL: Add Field ── */}
      {showFieldModal && (
        <div style={{ position: "fixed", inset: 0, background: "rgba(0,0,0,.4)", display: "flex", alignItems: "center", justifyContent: "center", zIndex: 50 }} onClick={e => { if (e.target === e.currentTarget) setShowFieldModal(false); }}>
          <div style={{ background: colors.bg, borderRadius: 12, border: "0.5px solid #ddd", padding: 20, width: 340, maxHeight: "90vh", overflowY: "auto" }}>
            <h3 style={{ fontSize: 14, fontWeight: 500, marginBottom: 14, color: colors.txt }}>{t("Shto fushë të re", "Add New Field")}</h3>
            <div className="field" style={{ marginBottom: 12 }}>
              <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Emri i fushës *", "Field Name *")}</label>
              <input value={newField.name} onChange={e => setNewField({ ...newField, name: e.target.value })} placeholder="p.sh. Fusha C" className={inputBase()} />
            </div>
            <div style={{ display: "flex", gap: 10, marginBottom: 12 }}>
              <div className="field" style={{ flex: 1 }}>
                <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Lloji", "Type")}</label>
                <select value={newField.type} onChange={e => setNewField({ ...newField, type: e.target.value })} className={inputBase()}>
                  <option>{t("Artificiale", "Artificial")}</option><option>{t("Natyrale", "Natural")}</option><option>{t("Sallë", "Indoor")}</option>
                </select>
              </div>
              <div className="field" style={{ flex: 1 }}>
                <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Statusi", "Status")}</label>
                <select value={newField.status} onChange={e => setNewField({ ...newField, status: e.target.value })} className={inputBase()}>
                  <option>{t("Aktive", "Active")}</option><option>{t("Joaktive", "Inactive")}</option><option>{t("Mirëmbajtje", "Maintenance")}</option>
                </select>
              </div>
            </div>
            <div className="field" style={{ marginBottom: 12 }}>
              <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Adresa", "Address")}</label>
              <input value={newField.address} onChange={e => setNewField({ ...newField, address: e.target.value })} placeholder="Adresa e fushës" className={inputBase()} />
            </div>
            <div style={{ display: "flex", gap: 10, marginBottom: 12 }}>
              <div className="field" style={{ flex: 1 }}>
                <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Kapaciteti", "Capacity")}</label>
                <input type="number" value={newField.capacity} onChange={e => setNewField({ ...newField, capacity: e.target.value })} placeholder="p.sh. 500" className={inputBase()} />
              </div>
              <div className="field" style={{ flex: 1 }}>
                <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Dimensionet", "Dimensions")}</label>
                <input value={newField.dimensions} onChange={e => setNewField({ ...newField, dimensions: e.target.value })} placeholder="p.sh. 105×68 m" className={inputBase()} />
              </div>
            </div>
            <div style={{ display: "flex", gap: 10, marginBottom: 12 }}>
              <div className="field" style={{ flex: 1 }}>
                <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Ndriçimi", "Lighting")}</label>
                <select value={newField.has_lighting ? "Po" : "Jo"} onChange={e => setNewField({ ...newField, has_lighting: e.target.value === "Po" })} className={inputBase()}>
                  <option>Po</option><option>Jo</option>
                </select>
              </div>
              <div className="field" style={{ flex: 1 }}>
                <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 4 }}>{t("Zhveshtorja", "Locker Room")}</label>
                <input type="number" value={newField.locker_rooms} onChange={e => setNewField({ ...newField, locker_rooms: e.target.value })} placeholder="2" className={inputBase()} />
              </div>
            </div>
            <div style={{ display: "flex", gap: 8, justifyContent: "flex-end", marginTop: 14 }}>
              <button onClick={() => setShowFieldModal(false)} style={{ padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" }}>{t("Anulo", "Cancel")}</button>
              <button onClick={handleAddField} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer" }}>{t("Shto fushën", "Add Field")}</button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}

function InfoRow({ label, val, last }: { label: string; val: string; last?: boolean }) {
  return (
    <div style={{ display: "flex", alignItems: "center", justifyContent: "space-between", padding: "6px 0", borderBottom: last ? "none" : "0.5px solid #ddd" }}>
      <span style={{ fontSize: 11, color: "#666" }}>{label}</span>
      <span style={{ fontSize: 12, fontWeight: 500, color: "#1a1a1a", textAlign: "right" }}>{val}</span>
    </div>
  );
}
