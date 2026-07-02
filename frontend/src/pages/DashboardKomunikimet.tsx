import { useEffect, useState } from "react";
import { Bell, MessageSquare, Hash, Mail, Plus, Send, CheckCheck, Filter } from "lucide-react";
import api from "@/lib/api";
import { useLanguage } from "@/i18n/LanguageContext";

type SubPage = "njoftimet" | "mesazhet" | "kanalet" | "emailet";

interface Notification { id: number; title: string; msg: string; to: string; time: string; read: boolean; dot: string; type: string; }
interface Message { who: string; name: string; text: string; me: boolean; time: string; }
interface Conversation { id: number; name: string; role: string; initials: string; bg: string; tc: string; last: string; time: string; unread: number; messages: Message[]; }
interface Channel { id: number; name: string; members: number; color: string; messages: Message[]; }
interface EmailType { name: string; desc: string; status: string; count: number; }
interface EmailLog { to: string; type: string; time: string; status: string; }

const colors = { green: "#1a9e5c", greenL: "#e8f7f0", red: "#e24b4a", yellow: "#f5a623", blue: "#185fa5", txt: "#1a1a1a", txt2: "#666", txt3: "#999", bg: "#ffffff", bg2: "#f5f5f4", bg3: "#eeede8" };

const inputCls = "w-full px-2.5 py-[7px] rounded-lg border text-[12px] outline-none border-[#ddd] bg-[#f5f5f4] focus:border-[#1a9e5c] focus:bg-white text-[#1a1a1a]";
const pillCls = (v: string) => {
  const m: Record<string, string> = { g: "bg-[#1a9e5c18] text-[#0d6b3e]", r: "bg-[#e24b4a18] text-[#a32d2d]", y: "bg-[#f5a62318] text-[#633806]", b: "bg-[#3b8bd418] text-[#0c447c]", gr: "bg-[#eeede8] text-[#666]" };
  return `inline-block rounded-full text-[10px] font-medium px-2 py-[2px] ${m[v] || m.gr}`;
};

export default function DashboardKomunikimet({ showToast }: { showToast: (msg: string) => void }) {
  const [subPage, setSubPage] = useState<SubPage>("njoftimet");
  const [loading, setLoading] = useState(true);
  const [stats, setStats] = useState<any>(null);
  const [notifications, setNotifications] = useState<{ unread: Notification[]; history: Notification[] }>({ unread: [], history: [] });
  const [conversations, setConversations] = useState<Conversation[]>([]);
  const [channels, setChannels] = useState<Channel[]>([]);
  const [emailTypes, setEmailTypes] = useState<EmailType[]>([]);
  const [emailHistory, setEmailHistory] = useState<EmailLog[]>([]);
  const { t } = useLanguage();

  // UI state
  const [activeConvId, setActiveConvId] = useState<number | null>(null);
  const [activeChannelId, setActiveChannelId] = useState<number | null>(null);
  const [chatInput, setChatInput] = useState("");
  const [channelInput, setChannelInput] = useState("");
  const [notifFilter, setNotifFilter] = useState("");

  // modals
  const [showNotifModal, setShowNotifModal] = useState(false);
  const [showNewMsgModal, setShowNewMsgModal] = useState(false);
  const [notifForm, setNotifForm] = useState({ title: "", message: "", recipient: "klubi", team: "Ekipi i Parë" });
  const [newMsgForm, setNewMsgForm] = useState({ recipient: "Rexhep Hyseni (Trajner)", message: "" });

  useEffect(() => {
    Promise.all([
      api.get("/communication/stats"),
      api.get("/communication/notifications"),
      api.get("/communication/conversations"),
      api.get("/communication/channels"),
      api.get("/communication/emails"),
    ]).then(([s, n, c, ch, e]) => {
      setStats(s.data);
      setNotifications(n.data);
      setConversations(c.data.conversations);
      setChannels(ch.data.channels);
      setEmailTypes(e.data.types);
      setEmailHistory(e.data.history);
      if (ch.data.channels.length) setActiveChannelId(ch.data.channels[0].id);
    }).catch(() => showToast("Nuk u lidh me serverin")).finally(() => setLoading(false));
  }, []);

  if (loading) {
    return <div className="flex items-center justify-center h-48 text-[13px]" style={{ color: colors.txt2 }}>Duke ngarkuar...</div>;
  }

  const activeConv = conversations.find(c => c.id === activeConvId);
  const activeChannel = channels.find(c => c.id === activeChannelId);

  const sidebarItems: { id: SubPage; label: string; icon: React.ReactNode; badge?: number }[] = [
    { id: "njoftimet", label: t("Njoftimet", "Notifications"), icon: <Bell size={13} />, badge: notifications.unread.length },
    { id: "mesazhet", label: t("Mesazhet direkte", "Direct Messages"), icon: <MessageSquare size={13} />, badge: conversations.reduce((s, c) => s + c.unread, 0) },
    { id: "kanalet", label: t("Kanalet e ekipit", "Team Channels"), icon: <Hash size={13} /> },
    { id: "emailet", label: t("Emailet automatike", "Automated Emails"), icon: <Mail size={13} /> },
  ];

  const sendNotif = () => {
    if (!notifForm.title.trim() || !notifForm.message.trim()) { showToast("Plotëso titullin dhe mesazhin!"); return; }
    api.post("/communication/notifications", notifForm).then((r) => {
      showToast(r.data.message);
      setShowNotifModal(false);
      setNotifForm({ title: "", message: "", recipient: "klubi", team: "Ekipi i Parë" });
    }).catch(() => showToast("Gabim gjatë dërgimit"));
  };

  const markRead = (id: number) => {
    api.post(`/communication/notifications/${id}/read`).then(() => {
      setNotifications(prev => ({
        ...prev,
        unread: prev.unread.filter(n => n.id !== id),
        history: prev.history.map(n => n.id === id ? { ...n, read: true } : n),
      }));
      showToast("Njoftimi u shënua si i lexuar.");
    }).catch(() => {});
  };

  const markAllRead = () => {
    api.post("/communication/notifications/read-all").then(() => {
      setNotifications(prev => ({
        ...prev,
        unread: [],
        history: prev.history.map(n => ({ ...n, read: true })),
      }));
      showToast("Të gjitha njoftimet u shënuan si të lexuara.");
    }).catch(() => {});
  };

  const openConv = (id: number) => {
    setActiveConvId(id);
    setConversations(prev => prev.map(c => c.id === id ? { ...c, unread: 0 } : c));
  };

  const sendMsg = () => {
    if (!chatInput.trim() || !activeConvId) return;
    api.post(`/communication/conversations/${activeConvId}/messages`, { message: chatInput }).then(() => {
      const now = new Date().toLocaleTimeString("sq", { hour: "2-digit", minute: "2-digit" });
      const newMsg: Message = { who: "AG", name: "Ti (Admin)", text: chatInput, me: true, time: now };
      setConversations(prev => prev.map(c => c.id === activeConvId ? { ...c, last: chatInput, time: "Tani", messages: [...c.messages, newMsg] } : c));
      setChatInput("");
    }).catch(() => {});
  };

  const startConv = () => {
    if (!newMsgForm.message.trim()) { showToast("Shkruaj mesazhin!"); return; }
    api.post("/communication/conversations", newMsgForm).then((r) => {
      showToast(r.data.message);
      setShowNewMsgModal(false);
      setNewMsgForm({ recipient: "Rexhep Hyseni (Trajner)", message: "" });
    }).catch(() => {});
  };

  const sendChannelMsg = () => {
    if (!channelInput.trim() || !activeChannelId) return;
    api.post(`/communication/channels/${activeChannelId}/messages`, { message: channelInput }).then(() => {
      const newMsg: Message = { who: "AG", name: "Ti (Admin)", text: channelInput, me: true, time: "Tani" };
      setChannels(prev => prev.map(ch => ch.id === activeChannelId ? { ...ch, messages: [...ch.messages, newMsg] } : ch));
      setChannelInput("");
    }).catch(() => {});
  };

  const filteredHistory = notifFilter ? notifications.history.filter(n => n.type === notifFilter) : notifications.history;

  const renderChatMessages = (msgs: Message[]) => (
    <div style={{ display: "flex", flexDirection: "column", gap: 6, padding: "4px 0", minHeight: 180 }}>
      {msgs.map((m, i) => (
        <div key={i} style={{
          padding: "8px 10px", borderRadius: 8, fontSize: 12, maxWidth: "78%", lineHeight: 1.5,
          alignSelf: m.me ? "flex-end" : "flex-start",
          background: m.me ? `${colors.green}18` : colors.bg2,
          color: m.me ? "#0d6b3e" : colors.txt,
        }}>
          {!m.me && <div style={{ fontSize: 10, fontWeight: 500, marginBottom: 2, color: colors.txt3 }}>{m.name}</div>}
          {m.text}
          <div style={{ fontSize: "9.5px", color: colors.txt3, marginTop: 3, textAlign: "right" }}>{m.time}</div>
        </div>
      ))}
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
              color: subPage === item.id ? "#fff" : colors.txt2, transition: "all .15s", position: "relative",
            }}>
            {item.icon} {item.label}
            {item.badge && item.badge > 0 && (
              <span style={{ background: subPage === item.id ? "#fff" : colors.red, color: subPage === item.id ? colors.red : "#fff", fontSize: 9, fontWeight: 500, borderRadius: 20, padding: "1px 5px", lineHeight: "14px" }}>{item.badge}</span>
            )}
          </button>
        ))}
      </div>

      {/* ═══ NJOFTIMET ═══ */}
      {subPage === "njoftimet" && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 10 }}>
            <div>
              <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>Njoftimet</div>
              <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>Dërgo njoftime tek lojtarët, prindërit dhe stafi</div>
            </div>
            <button onClick={() => setShowNotifModal(true)} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer", display: "flex", alignItems: "center", gap: 4 }}>
              <Plus size={13} />Njoftim i ri
            </button>
          </div>

          {/* Stats */}
          <div style={{ display: "grid", gridTemplateColumns: "repeat(3, 1fr)", gap: 8 }}>
            {[
              { label: t("Dërguar sot", "Sent Today"), val: stats?.sent_today ?? 0 },
              { label: t("Të palexuara", "Unread"), val: stats?.unread ?? 0, color: colors.red },
              { label: t("Gjithsej këtë muaj", "This Month Total"), val: stats?.monthly_total ?? 0 },
            ].map((s, i) => (
              <div key={i} style={{ background: colors.bg2, borderRadius: 8, padding: "10px 12px" }}>
                <div style={{ fontSize: 10, color: colors.txt3, textTransform: "uppercase", letterSpacing: ".06em", marginBottom: 3 }}>{s.label}</div>
                <div style={{ fontSize: 22, fontWeight: 500, color: s.color || colors.txt, lineHeight: 1 }}>{s.val}</div>
              </div>
            ))}
          </div>

          <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12 }}>
            {/* Unread */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", display: "flex", alignItems: "center", justifyContent: "space-between" }}>
                <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>Njoftimet e fundit</span>
                <button onClick={markAllRead} style={{ padding: "3px 9px", borderRadius: 8, fontSize: 11, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer", display: "flex", alignItems: "center", gap: 4 }}>
                  <CheckCheck size={12} />Shëno të gjitha
                </button>
              </div>
              <div style={{ padding: "12px 14px" }}>
                {notifications.unread.length === 0 ? (
                  <div style={{ textAlign: "center", padding: 20, color: colors.txt3, fontSize: 12 }}>Të gjitha njoftimet janë lexuar</div>
                ) : (
                  notifications.unread.slice(0, 5).map(n => (
                    <div key={n.id} onClick={() => markRead(n.id)}
                      style={{ display: "flex", alignItems: "flex-start", gap: 10, padding: "9px 0", borderBottom: "0.5px solid #ddd", cursor: "pointer", transition: "opacity .15s" }}>
                      <div style={{ width: 7, height: 7, borderRadius: "50%", background: n.dot, marginTop: 4, flexShrink: 0 }} />
                      <div style={{ flex: 1 }}>
                        <div style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{n.title}</div>
                        <div style={{ fontSize: 11, color: colors.txt3, marginTop: 1 }}>{n.to} · {n.time}</div>
                      </div>
                      <span className={pillCls("r")} style={{ fontSize: 9 }}>Palexuar</span>
                    </div>
                  ))
                )}
              </div>
            </div>

            {/* History */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", display: "flex", alignItems: "center", justifyContent: "space-between" }}>
                <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>Historia e njoftimeve</span>
                <select value={notifFilter} onChange={e => setNotifFilter(e.target.value)}
                  style={{ fontSize: 11, padding: "4px 8px", borderRadius: 8, border: "0.5px solid #ddd", background: colors.bg2, color: colors.txt }}>
                  <option value="">Të gjitha</option>
                  <option value="klubi">Gjithë klubi</option>
                  <option value="ekipi">Ekip specifik</option>
                  <option value="roli">Rol specifik</option>
                </select>
              </div>
              <div style={{ padding: "12px 14px" }}>
                {filteredHistory.map(n => (
                  <div key={n.id} style={{ display: "flex", alignItems: "flex-start", gap: 10, padding: "9px 0", borderBottom: "0.5px solid #ddd" }}>
                    <div style={{ width: 7, height: 7, borderRadius: "50%", background: n.dot, opacity: n.read ? .4 : 1, marginTop: 4, flexShrink: 0 }} />
                    <div style={{ flex: 1, opacity: n.read ? .7 : 1 }}>
                      <div style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{n.title}</div>
                      <div style={{ fontSize: 11, color: colors.txt3, marginTop: 1 }}>{n.to} · {n.time}</div>
                    </div>
                    <span className={n.read ? pillCls("gr") : pillCls("b")}>{n.read ? "Lexuar" : "Palexuar"}</span>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      )}

      {/* ═══ MESAZHET DIREKTE ═══ */}
      {subPage === "mesazhet" && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 10 }}>
            <div>
              <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>Mesazhet direkte</div>
              <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>Biseda private mes përdoruesve</div>
            </div>
            <button onClick={() => setShowNewMsgModal(true)} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer", display: "flex", alignItems: "center", gap: 4 }}>
              <Plus size={13} />Mesazh i ri
            </button>
          </div>

          <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12 }}>
            {/* Conversation list */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>Bisedat</div>
              <div style={{ padding: 8 }}>
                {conversations.map(c => (
                  <div key={c.id} onClick={() => openConv(c.id)}
                    style={{
                      display: "flex", alignItems: "center", gap: 10, padding: "8px 10px", borderRadius: 8,
                      cursor: "pointer", border: "0.5px solid transparent", transition: "all .15s",
                      background: activeConvId === c.id ? `${colors.green}08` : "transparent",
                      borderColor: activeConvId === c.id ? `${colors.green}44` : "transparent",
                    }}>
                    <div style={{ width: 32, height: 32, borderRadius: "50%", background: c.bg, color: c.tc, fontSize: 11, fontWeight: 500, display: "flex", alignItems: "center", justifyContent: "center", flexShrink: 0 }}>{c.initials}</div>
                    <div style={{ flex: 1, minWidth: 0 }}>
                      <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center" }}>
                        <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{c.name}</span>
                        <span style={{ fontSize: 10, color: colors.txt3 }}>{c.time}</span>
                      </div>
                      <div style={{ fontSize: 11, color: colors.txt3, whiteSpace: "nowrap", overflow: "hidden", textOverflow: "ellipsis" }}>{c.last}</div>
                    </div>
                    {c.unread > 0 && (
                      <span style={{ background: colors.red, color: "#fff", fontSize: 9, fontWeight: 500, borderRadius: 20, padding: "1px 6px", flexShrink: 0 }}>{c.unread}</span>
                    )}
                  </div>
                ))}
              </div>
            </div>

            {/* Chat */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden", display: "flex", flexDirection: "column" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd" }}>
                {activeConv ? (
                  <div style={{ display: "flex", alignItems: "center", gap: 8 }}>
                    <div style={{ width: 26, height: 26, borderRadius: "50%", background: activeConv.bg, color: activeConv.tc, fontSize: 10, fontWeight: 500, display: "flex", alignItems: "center", justifyContent: "center" }}>{activeConv.initials}</div>
                    <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{activeConv.name}</span>
                    <span style={{ fontSize: 10, color: colors.txt3 }}>{activeConv.role}</span>
                  </div>
                ) : (
                  <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>Zgjidh një bisedë</span>
                )}
              </div>
              <div style={{ padding: "12px 14px", flex: 1, display: "flex", flexDirection: "column" }}>
                {activeConv ? (
                  <>
                    {renderChatMessages(activeConv.messages)}
                    <div style={{ display: "flex", gap: 8, marginTop: 10, paddingTop: 10, borderTop: "0.5px solid #ddd" }}>
                      <input value={chatInput} onChange={e => setChatInput(e.target.value)} onKeyDown={e => e.key === "Enter" && sendMsg()}
                        placeholder="Shkruaj mesazh..." className={inputCls} />
                      <button onClick={sendMsg} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer" }}>
                        <Send size={14} />
                      </button>
                    </div>
                  </>
                ) : (
                  <div style={{ textAlign: "center", color: colors.txt3, fontSize: 12, padding: "20px 0" }}>Zgjidh një bisedë nga lista</div>
                )}
              </div>
            </div>
          </div>
        </div>
      )}

      {/* ═══ KANALET E EKIPIT ═══ */}
      {subPage === "kanalet" && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 10 }}>
            <div>
              <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>Kanalet e ekipit</div>
              <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>Komunikimi i brendshëm i secilit ekip</div>
            </div>
          </div>

          <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12 }}>
            {/* Channel list */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>Kanalet aktive</div>
              <div style={{ padding: 8 }}>
                {channels.map(ch => (
                  <div key={ch.id} onClick={() => setActiveChannelId(ch.id)}
                    style={{
                      display: "flex", alignItems: "center", gap: 10, padding: "8px 10px",
                      cursor: "pointer", borderLeft: `3px solid ${ch.color}`,
                      borderRadius: "0 var(--border-radius-md) var(--border-radius-md) 0",
                      background: activeChannelId === ch.id ? `${colors.green}08` : "transparent",
                      transition: "all .15s",
                    }}>
                    <div style={{ flex: 1 }}>
                      <div style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{ch.name}</div>
                      <div style={{ fontSize: 10, color: colors.txt3 }}>{ch.members} anëtarë</div>
                    </div>
                    <span style={{ fontSize: 10, color: colors.txt3 }}>{ch.messages[ch.messages.length - 1]?.time}</span>
                  </div>
                ))}
              </div>
            </div>

            {/* Channel chat */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden", display: "flex", flexDirection: "column" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", display: "flex", alignItems: "center", justifyContent: "space-between" }}>
                {activeChannel ? (
                  <>
                    <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt, borderLeft: `3px solid ${activeChannel.color}`, paddingLeft: 8 }}>{activeChannel.name}</span>
                    <span style={{ fontSize: 11, color: colors.txt3 }}>{activeChannel.members} anëtarë</span>
                  </>
                ) : (
                  <span style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>Zgjidh një kanal</span>
                )}
              </div>
              <div style={{ padding: "12px 14px", flex: 1, display: "flex", flexDirection: "column" }}>
                {activeChannel ? (
                  <>
                    {renderChatMessages(activeChannel.messages)}
                    <div style={{ display: "flex", gap: 8, marginTop: 10, paddingTop: 10, borderTop: "0.5px solid #ddd" }}>
                      <input value={channelInput} onChange={e => setChannelInput(e.target.value)} onKeyDown={e => e.key === "Enter" && sendChannelMsg()}
                        placeholder="Shkruaj tek ekipi..." className={inputCls} />
                      <button onClick={sendChannelMsg} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer" }}>
                        <Send size={14} />
                      </button>
                    </div>
                  </>
                ) : (
                  <div style={{ textAlign: "center", color: colors.txt3, fontSize: 12, padding: "20px 0" }}>Zgjidh kanalin nga lista</div>
                )}
              </div>
            </div>
          </div>
        </div>
      )}

      {/* ═══ EMAILET AUTOMATIKE ═══ */}
      {subPage === "emailet" && (
        <div style={{ display: "flex", flexDirection: "column", gap: 12 }}>
          <div>
            <div style={{ fontSize: 16, fontWeight: 500, color: colors.txt }}>Emailet automatike</div>
            <div style={{ fontSize: 11, color: colors.txt3, marginTop: 2 }}>Historia dhe cilësimet e emaileve të sistemit</div>
          </div>

          <div style={{ display: "grid", gridTemplateColumns: "repeat(3, 1fr)", gap: 8 }}>
            {[
              { label: t("Dërguar sot", "Sent Today"), val: stats?.emails_sent_today ?? 0 },
              { label: t("Këtë muaj", "This Month"), val: stats?.emails_monthly ?? 0 },
              { label: t("Shkalla e hapjes", "Open Rate"), val: `${stats?.email_open_rate ?? 0}%` },
            ].map((s, i) => (
              <div key={i} style={{ background: colors.bg2, borderRadius: 8, padding: "10px 12px" }}>
                <div style={{ fontSize: 10, color: colors.txt3, textTransform: "uppercase", letterSpacing: ".06em", marginBottom: 3 }}>{s.label}</div>
                <div style={{ fontSize: 22, fontWeight: 500, color: colors.txt, lineHeight: 1 }}>{s.val}</div>
              </div>
            ))}
          </div>

          <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12 }}>
            {/* Email types */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>Llojet e emaileve automatike</div>
              <div style={{ padding: "12px 14px" }}>
                {emailTypes.map((e, i) => (
                  <div key={i} style={{ display: "flex", alignItems: "center", gap: 10, padding: "8px 0", borderBottom: "0.5px solid #ddd" }}>
                    <div style={{ flex: 1 }}>
                      <div style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{e.name}</div>
                      <div style={{ fontSize: 11, color: colors.txt3 }}>{e.desc}</div>
                    </div>
                    <span className={pillCls("g")} style={{ marginRight: 8 }}>{e.status}</span>
                    <span style={{ fontSize: 11, color: colors.txt2, fontWeight: 500 }}>{e.count}</span>
                  </div>
                ))}
              </div>
            </div>

            {/* Email history */}
            <div className="card" style={{ background: colors.bg, border: "0.5px solid #ddd", borderRadius: 12, overflow: "hidden" }}>
              <div style={{ padding: "10px 14px", borderBottom: "0.5px solid #ddd", fontSize: 12, fontWeight: 500, color: colors.txt }}>Emailet e dërguara së fundmi</div>
              <div style={{ padding: "12px 14px" }}>
                {emailHistory.map((e, i) => (
                  <div key={i} style={{ display: "flex", alignItems: "center", gap: 10, padding: "8px 0", borderBottom: "0.5px solid #ddd" }}>
                    <div style={{ flex: 1 }}>
                      <div style={{ fontSize: 12, fontWeight: 500, color: colors.txt }}>{e.to}</div>
                      <div style={{ fontSize: 11, color: colors.txt3 }}>{e.type} · {e.time}</div>
                    </div>
                    <span className={e.status === "Hapur" ? pillCls("g") : pillCls("gr")}>{e.status}</span>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      )}

      {/* ── MODAL: New Notification ── */}
      {showNotifModal && (
        <div style={{ position: "fixed", inset: 0, background: "rgba(0,0,0,.4)", display: "flex", alignItems: "center", justifyContent: "center", zIndex: 50 }} onClick={e => { if (e.target === e.currentTarget) setShowNotifModal(false); }}>
          <div style={{ background: colors.bg, borderRadius: 12, border: "0.5px solid #ddd", padding: 20, width: 380, maxHeight: "92vh", overflowY: "auto" }}>
            <h3 style={{ fontSize: 14, fontWeight: 500, marginBottom: 14, color: colors.txt }}>Krijo njoftim të ri</h3>
            <div className="field" style={{ marginBottom: 10 }}>
              <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Dërgo tek *</label>
              <select value={notifForm.recipient} onChange={e => setNotifForm({ ...notifForm, recipient: e.target.value })} className={inputCls}>
                <option value="klubi">Gjithë klubi (të gjitha rolet)</option>
                <option value="ekipi">Ekip specifik</option>
                <option value="roli">Rol specifik</option>
                <option value="trajneret">Trajnerët</option>
                <option value="prinderit">Prindërit</option>
                <option value="lojtaret">Të gjithë lojtarët</option>
              </select>
            </div>
            {notifForm.recipient === "ekipi" && (
              <div className="field" style={{ marginBottom: 10 }}>
                <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Zgjidh ekipin</label>
                <select value={notifForm.team} onChange={e => setNotifForm({ ...notifForm, team: e.target.value })} className={inputCls}>
                  <option>Ekipi i Parë</option><option>U-21</option><option>U-17</option><option>U-15</option><option>U-13</option>
                </select>
              </div>
            )}
            <div className="field" style={{ marginBottom: 10 }}>
              <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Titulli *</label>
              <input value={notifForm.title} onChange={e => setNotifForm({ ...notifForm, title: e.target.value })} placeholder="p.sh. Ndeshja e shtunës — informacion i rëndësishëm" className={inputCls} />
            </div>
            <div className="field" style={{ marginBottom: 0 }}>
              <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Mesazhi *</label>
              <textarea value={notifForm.message} onChange={e => setNotifForm({ ...notifForm, message: e.target.value })}
                className={inputCls} style={{ minHeight: 80, resize: "vertical" }} placeholder="Shkruaj mesazhin e njoftimit..." />
            </div>
            <div style={{ display: "flex", gap: 8, justifyContent: "flex-end", marginTop: 14 }}>
              <button onClick={() => setShowNotifModal(false)} style={{ padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" }}>Anulo</button>
              <button onClick={sendNotif} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer" }}>Dërgo njoftimin</button>
            </div>
          </div>
        </div>
      )}

      {/* ── MODAL: New Message ── */}
      {showNewMsgModal && (
        <div style={{ position: "fixed", inset: 0, background: "rgba(0,0,0,.4)", display: "flex", alignItems: "center", justifyContent: "center", zIndex: 50 }} onClick={e => { if (e.target === e.currentTarget) setShowNewMsgModal(false); }}>
          <div style={{ background: colors.bg, borderRadius: 12, border: "0.5px solid #ddd", padding: 20, width: 380, maxHeight: "92vh", overflowY: "auto" }}>
            <h3 style={{ fontSize: 14, fontWeight: 500, marginBottom: 14, color: colors.txt }}>Mesazh i ri</h3>
            <div className="field" style={{ marginBottom: 10 }}>
              <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Dërgo tek *</label>
              <select value={newMsgForm.recipient} onChange={e => setNewMsgForm({ ...newMsgForm, recipient: e.target.value })} className={inputCls}>
                <option>Rexhep Hyseni (Trajner)</option>
                <option>Ardit Llapashtica (Lojtar)</option>
                <option>Besnik Gashi (Prind)</option>
                <option>Fatmir Krasniqi (Financier)</option>
                <option>Mergim Berisha (Lojtar)</option>
              </select>
            </div>
            <div className="field" style={{ marginBottom: 0 }}>
              <label style={{ display: "block", fontSize: 11, fontWeight: 500, color: colors.txt2, marginBottom: 3 }}>Mesazhi *</label>
              <textarea value={newMsgForm.message} onChange={e => setNewMsgForm({ ...newMsgForm, message: e.target.value })}
                className={inputCls} style={{ minHeight: 80, resize: "vertical" }} placeholder="Shkruaj mesazhin..." />
            </div>
            <div style={{ display: "flex", gap: 8, justifyContent: "flex-end", marginTop: 14 }}>
              <button onClick={() => setShowNewMsgModal(false)} style={{ padding: "6px 12px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: "none", color: colors.txt2, border: "0.5px solid #ddd", cursor: "pointer" }}>Anulo</button>
              <button onClick={startConv} style={{ padding: "6px 14px", borderRadius: 8, fontSize: 12, fontWeight: 500, background: colors.green, color: "#fff", border: "none", cursor: "pointer" }}>Fillo bisedën</button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
