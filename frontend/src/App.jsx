import { useState, useEffect } from "react";
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer, AreaChart, Area, PieChart, Pie, Cell, Legend } from "recharts";

const API = "http://localhost/lawns/api";

// ── Colour tokens ─────────────────────────────────────────────────
const C = {
  bg:"#fdf8f0", bgCard:"#ffffff", bgSoft:"#faf4e8",
  navy:"#1a2535", navyL:"#2d3f55",
  gold:"#c9a84c", goldL:"#e8c97a", goldD:"#a07830", goldBg:"#fdf3dc",
  white:"#ffffff", text:"#1a2535", textL:"#4a5568", textLL:"#8a96a8",
  border:"#e8dfc8", borderL:"#f0e8d4",
  red:"#c0392b", redBg:"#fdf0ef",
  green:"#27764a", greenBg:"#edf7f2",
  shadow:"rgba(26,37,53,0.07)", shadowM:"rgba(26,37,53,0.14)",
};

// ── Role permission map ───────────────────────────────────────────
const ROLE_TABS = {
  admin:   ["dashboard","bookings","email","analytics","shifts","loyalty","newbook","users"],
  manager: ["dashboard","bookings","email","analytics","shifts","loyalty","newbook"],
  staff:   ["dashboard","bookings","shifts","newbook"],
  waiter:  ["bookings","newbook"],
};

const ALL_TABS = [
  { id:"dashboard", icon:"📊", label:"Dashboard"       },
  { id:"bookings",  icon:"📅", label:"Bookings"        },
  { id:"email",     icon:"📧", label:"Email Marketing" },
  { id:"analytics", icon:"📈", label:"Analytics"       },
  { id:"shifts",    icon:"🗓", label:"Shifts"          },
  { id:"loyalty",   icon:"⭐", label:"Loyalty"         },
  { id:"newbook",   icon:"✚",  label:"New Booking"     },
  { id:"users",     icon:"👥", label:"Users"           },
];

const today = new Date().toISOString().split("T")[0];

// ════════════════════════════════════════════════════════════════
//  LOGIN PAGE  (matches The Lawns brand — dark, moody, gold)
// ════════════════════════════════════════════════════════════════
function LoginPage({ onLogin }) {
  const [tab, setTab]       = useState("signin");     // signin | register
  const [email, setEmail]   = useState("");
  const [password, setPw]   = useState("");
  const [name, setName]     = useState("");
  const [code, setCode]     = useState("");
  const [error, setError]   = useState("");
  const [loading, setLoading] = useState(false);
  const [showPw, setShowPw] = useState(false);

  const lsStyle = {
    minHeight:"100vh", display:"flex",
    fontFamily:"'DM Sans', 'Segoe UI', sans-serif",
    background:"#100d08",
  };

  async function handleLogin(e) {
    e.preventDefault();
    setError(""); setLoading(true);
    try {
      const r = await fetch(`${API}/auth.php?action=login`, {
        method:"POST", credentials:"include",
        headers:{"Content-Type":"application/json"},
        body: JSON.stringify({ email, password }),
      });
      const d = await r.json();
      if (d.success) { onLogin(d.user); }
      else setError(d.error || "Login failed");
    } catch { setError("Cannot connect to server"); }
    setLoading(false);
  }

  async function handleRegister(e) {
    e.preventDefault();
    setError(""); setLoading(true);
    try {
      const r = await fetch(`${API}/auth.php?action=register`, {
        method:"POST", credentials:"include",
        headers:{"Content-Type":"application/json"},
        body: JSON.stringify({ name, email, password, code }),
      });
      const d = await r.json();
      if (d.success) { onLogin(d.user); }
      else setError(d.error || "Registration failed");
    } catch { setError("Cannot connect to server"); }
    setLoading(false);
  }

  const inputStyle = {
    width:"100%", padding:"12px 14px",
    background:"rgba(255,255,255,0.06)",
    border:"1px solid rgba(201,168,76,0.25)",
    borderRadius:"8px", color:"#f0e8d8",
    fontSize:"14px", outline:"none",
    transition:"border 0.2s",
  };
  const labelStyle = { display:"block", fontSize:"11px", color:"#a07830",
    letterSpacing:"1px", textTransform:"uppercase", marginBottom:"6px", fontWeight:"600" };

  return (
    <div style={lsStyle}>
      {/* LEFT PANEL */}
      <div style={{
        width:"55%", position:"relative", overflow:"hidden",
        background:"linear-gradient(135deg,#0d0a06 0%,#1a1008 40%,#2a1a08 100%)",
      }}>
        {/* Cocktail image overlay */}
        <div style={{
          position:"absolute", inset:0,
          backgroundImage:"url('https://images.unsplash.com/photo-1551024709-8f23befc6f87?w=900&q=80')",
          backgroundSize:"cover", backgroundPosition:"center",
          opacity:0.35,
        }}/>
        {/* Dark gradient overlay */}
        <div style={{
          position:"absolute", inset:0,
          background:"linear-gradient(to right, rgba(10,7,3,0.4) 0%, rgba(10,7,3,0.7) 100%)",
        }}/>
        {/* Content */}
        <div style={{ position:"relative", height:"100%", display:"flex", flexDirection:"column", padding:"48px" }}>
          {/* Brand */}
          <div>
            <div style={{ fontSize:"10px", color:"#c9a84c", letterSpacing:"4px", textTransform:"uppercase", marginBottom:"10px", fontWeight:"600" }}>
              AUTOMATION SYSTEM
            </div>
            <div style={{ fontFamily:"Georgia, serif", fontSize:"42px", color:"#fff", fontWeight:"700", lineHeight:1.1 }}>
              The Lawns.
            </div>
          </div>
          {/* Spacer */}
          <div style={{ flex:1 }}/>
          {/* Feature list */}
          <div style={{ display:"flex", flexDirection:"column", gap:"10px" }}>
            {["🍽️  Booking Automation","📊  Analytics Dashboard","⭐  Loyalty Programme","📧  Email Marketing","🗓️  Staff Scheduling"].map(f => (
              <div key={f} style={{ fontSize:"13px", color:"rgba(240,232,216,0.75)", display:"flex", alignItems:"center", gap:"8px" }}>
                <span style={{ width:"4px", height:"4px", borderRadius:"50%", background:"#c9a84c", flexShrink:0 }}/>
                {f}
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* RIGHT PANEL */}
      <div style={{
        width:"45%", display:"flex", alignItems:"center", justifyContent:"center",
        background:"linear-gradient(160deg,#1a1008 0%,#0d0a05 100%)",
        padding:"40px",
      }}>
        <div style={{ width:"100%", maxWidth:"420px" }}>

          {/* Tabs */}
          <div style={{ display:"flex", gap:0, marginBottom:"32px", borderBottom:"1px solid rgba(201,168,76,0.2)" }}>
            {[["signin","Sign In"],["register","Create Account"]].map(([t,l]) => (
              <button key={t} onClick={() => { setTab(t); setError(""); }}
                style={{
                  background:"none", border:"none", cursor:"pointer",
                  padding:"12px 20px 14px", fontSize:"14px",
                  color: tab===t ? "#c9a84c" : "rgba(240,232,216,0.45)",
                  borderBottom: tab===t ? "2px solid #c9a84c" : "2px solid transparent",
                  fontWeight: tab===t ? "600" : "400",
                  transition:"all 0.2s", marginBottom:"-1px",
                }}>
                {l}
              </button>
            ))}
          </div>

          {/* Heading */}
          <div style={{ marginBottom:"28px" }}>
            <h1 style={{ fontFamily:"Georgia,serif", fontSize:"28px", color:"#f0e8d8", fontWeight:"700", marginBottom:"6px" }}>
              {tab === "signin" ? "Welcome back" : "Join the team"}
            </h1>
            <p style={{ color:"rgba(240,232,216,0.5)", fontSize:"13px", lineHeight:1.5 }}>
              {tab === "signin"
                ? "Access your restaurant dashboard and manage operations."
                : "Enter your invite code to create your account."}
            </p>
          </div>

          {/* Error */}
          {error && (
            <div style={{ background:"rgba(192,57,43,0.15)", border:"1px solid rgba(192,57,43,0.4)",
              borderRadius:"8px", padding:"10px 14px", marginBottom:"18px",
              color:"#e88", fontSize:"13px" }}>
              ⚠️ {error}
            </div>
          )}

          {/* SIGN IN FORM */}
          {tab === "signin" && (
            <form onSubmit={handleLogin}>
              <div style={{ marginBottom:"18px" }}>
                <label style={labelStyle}>Email Address</label>
                <input style={inputStyle} type="email" required placeholder="manager@thelawns.co.ke"
                  value={email} onChange={e=>setEmail(e.target.value)}
                  onFocus={e=>e.target.style.borderColor="#c9a84c"}
                  onBlur={e=>e.target.style.borderColor="rgba(201,168,76,0.25)"}
                />
              </div>
              <div style={{ marginBottom:"18px", position:"relative" }}>
                <label style={labelStyle}>Password</label>
                <input style={inputStyle} type={showPw?"text":"password"} required placeholder="••••••••"
                  value={password} onChange={e=>setPw(e.target.value)}
                  onFocus={e=>e.target.style.borderColor="#c9a84c"}
                  onBlur={e=>e.target.style.borderColor="rgba(201,168,76,0.25)"}
                />
                <button type="button" onClick={()=>setShowPw(!showPw)}
                  style={{ position:"absolute", right:"12px", top:"34px", background:"none", border:"none",
                    color:"#a07830", cursor:"pointer", fontSize:"12px" }}>
                  {showPw?"HIDE":"SHOW"}
                </button>
              </div>
              <button type="submit" disabled={loading} style={{
                width:"100%", padding:"14px", borderRadius:"8px", border:"none",
                background: loading ? "#8a6830" : "linear-gradient(135deg,#c9a84c,#a07830)",
                color:"#0d0a05", fontSize:"15px", fontWeight:"700",
                cursor: loading ? "not-allowed" : "pointer",
                letterSpacing:"0.5px", transition:"opacity 0.2s",
              }}>
                {loading ? "Signing in..." : "Sign In to Dashboard"}
              </button>
            </form>
          )}

          {/* REGISTER FORM */}
          {tab === "register" && (
            <form onSubmit={handleRegister}>
              <div style={{ marginBottom:"16px" }}>
                <label style={labelStyle}>Full Name</label>
                <input style={inputStyle} type="text" required placeholder="Jane Wanjiku"
                  value={name} onChange={e=>setName(e.target.value)}
                  onFocus={e=>e.target.style.borderColor="#c9a84c"}
                  onBlur={e=>e.target.style.borderColor="rgba(201,168,76,0.25)"}
                />
              </div>
              <div style={{ marginBottom:"16px" }}>
                <label style={labelStyle}>Email Address</label>
                <input style={inputStyle} type="email" required placeholder="jane@thelawns.co.ke"
                  value={email} onChange={e=>setEmail(e.target.value)}
                  onFocus={e=>e.target.style.borderColor="#c9a84c"}
                  onBlur={e=>e.target.style.borderColor="rgba(201,168,76,0.25)"}
                />
              </div>
              <div style={{ marginBottom:"16px", position:"relative" }}>
                <label style={labelStyle}>Password</label>
                <input style={inputStyle} type={showPw?"text":"password"} required placeholder="••••••••"
                  value={password} onChange={e=>setPw(e.target.value)}
                  onFocus={e=>e.target.style.borderColor="#c9a84c"}
                  onBlur={e=>e.target.style.borderColor="rgba(201,168,76,0.25)"}
                />
              </div>
              <div style={{ marginBottom:"20px" }}>
                <label style={labelStyle}>Invite Code</label>
                <input style={{...inputStyle, letterSpacing:"3px", textTransform:"uppercase"}}
                  type="text" required placeholder="e.g. A1B2C3D4" maxLength={8}
                  value={code} onChange={e=>setCode(e.target.value.toUpperCase())}
                  onFocus={e=>e.target.style.borderColor="#c9a84c"}
                  onBlur={e=>e.target.style.borderColor="rgba(201,168,76,0.25)"}
                />
                <div style={{ fontSize:"11px", color:"rgba(240,232,216,0.35)", marginTop:"5px" }}>
                  Ask your admin for an invite code to join.
                </div>
              </div>
              <button type="submit" disabled={loading} style={{
                width:"100%", padding:"14px", borderRadius:"8px", border:"none",
                background: loading ? "#8a6830" : "linear-gradient(135deg,#c9a84c,#a07830)",
                color:"#0d0a05", fontSize:"15px", fontWeight:"700",
                cursor: loading ? "not-allowed" : "pointer",
                letterSpacing:"0.5px",
              }}>
                {loading ? "Creating account..." : "Create Account"}
              </button>
            </form>
          )}

          {/* Footer */}
          <div style={{ marginTop:"32px", textAlign:"center", color:"rgba(240,232,216,0.25)", fontSize:"11px" }}>
            The Lawns Restaurant · Nairobi, Kenya
          </div>
        </div>
      </div>
    </div>
  );
}

// ════════════════════════════════════════════════════════════════
//  USER MANAGEMENT TAB  (admin only)
// ════════════════════════════════════════════════════════════════
function UsersTab({ currentUser }) {
  const [users, setUsers]       = useState([]);
  const [invites, setInvites]   = useState([]);
  const [section, setSection]   = useState("users"); // users | invites
  const [showCreate, setShowCreate] = useState(false);
  const [showReset, setShowReset]   = useState(null);
  const [showEdit, setShowEdit]     = useState(null);
  const [form, setForm]         = useState({ name:"", email:"", password:"", role:"staff" });
  const [invForm, setInvForm]   = useState({ role:"staff", uses:1, expires:"" });
  const [newPw, setNewPw]       = useState("");
  const [msg, setMsg]           = useState("");
  const [loading, setLoading]   = useState(false);

  const flash = m => { setMsg(m); setTimeout(()=>setMsg(""), 3000); };

  const loadUsers   = () => fetch(`${API}/users.php`, { credentials:"include" }).then(r=>r.json()).then(setUsers);
  const loadInvites = () => fetch(`${API}/users.php?action=invite_codes`, { credentials:"include" }).then(r=>r.json()).then(setInvites);

  useEffect(() => { loadUsers(); loadInvites(); }, []);

  const post = async (url, body) => {
    const r = await fetch(url, {
      method:"POST", credentials:"include",
      headers:{"Content-Type":"application/json"},
      body: JSON.stringify(body),
    });
    return r.json();
  };

  const handleCreate = async e => {
    e.preventDefault(); setLoading(true);
    const d = await post(`${API}/users.php?action=create`, form);
    if (d.success) { flash("✅ User created"); setShowCreate(false); setForm({name:"",email:"",password:"",role:"staff"}); loadUsers(); }
    else flash("❌ " + d.error);
    setLoading(false);
  };

  const handleUpdate = async e => {
    e.preventDefault(); setLoading(true);
    const d = await post(`${API}/users.php?action=update`, showEdit);
    if (d.success) { flash("✅ User updated"); setShowEdit(null); loadUsers(); }
    else flash("❌ " + d.error);
    setLoading(false);
  };

  const handleDelete = async id => {
    if (!window.confirm("Delete this user? This cannot be undone.")) return;
    const d = await post(`${API}/users.php?action=delete`, { id });
    if (d.success) { flash("✅ User deleted"); loadUsers(); }
    else flash("❌ " + d.error);
  };

  const handleReset = async e => {
    e.preventDefault(); setLoading(true);
    const d = await post(`${API}/users.php?action=reset_password`, { id: showReset.id, new_password: newPw });
    if (d.success) { flash("✅ Password reset"); setShowReset(null); setNewPw(""); }
    else flash("❌ " + d.error);
    setLoading(false);
  };

  const handleCreateInvite = async e => {
    e.preventDefault(); setLoading(true);
    const d = await post(`${API}/users.php?action=create_invite`, invForm);
    if (d.success) { flash(`✅ Invite code: ${d.code}`); loadInvites(); }
    else flash("❌ Error creating invite");
    setLoading(false);
  };

  const handleDeleteInvite = async id => {
    await post(`${API}/users.php?action=delete_invite`, { id });
    loadInvites();
  };

  const roleBadge = r => {
    const map = { admin:["#c9a84c","#fdf3dc"], manager:["#2563a8","#eff6ff"], staff:["#27764a","#edf7f2"], waiter:["#7c3aed","#f5f3ff"] };
    const [tc, bg] = map[r] || ["#666","#f0f0f0"];
    return <span style={{ background:bg, color:tc, padding:"2px 10px", borderRadius:"20px", fontSize:"11px", fontWeight:"600" }}>{r}</span>;
  };

  const card = { background:C.bgCard, border:`1px solid ${C.border}`, borderRadius:"12px", padding:"20px" };
  const inp  = { width:"100%", padding:"9px 12px", border:`1px solid ${C.border}`, borderRadius:"8px", fontSize:"13px", background:C.bgSoft };
  const btn  = (bg,tc) => ({ padding:"9px 18px", background:bg, color:tc, border:"none", borderRadius:"8px", cursor:"pointer", fontSize:"13px", fontWeight:"600" });

  return (
    <div>
      <div style={{ display:"flex", justifyContent:"space-between", alignItems:"center", marginBottom:"20px" }}>
        <div>
          <h2 style={{ fontFamily:"Georgia,serif", fontSize:"22px", color:C.text, marginBottom:"4px" }}>User Management</h2>
          <p style={{ color:C.textLL, fontSize:"13px" }}>Manage team access and permissions</p>
        </div>
        <div style={{ display:"flex", gap:"8px" }}>
          {["users","invites"].map(s => (
            <button key={s} onClick={()=>setSection(s)} style={{
              ...btn(section===s ? C.gold : C.bgSoft, section===s ? "#fff" : C.textL),
              textTransform:"capitalize",
            }}>{s === "users" ? "👥 Team Members" : "🔑 Invite Codes"}</button>
          ))}
        </div>
      </div>

      {msg && <div style={{ background: msg.startsWith("✅") ? C.greenBg : C.redBg,
        border:`1px solid ${msg.startsWith("✅") ? C.green : C.red}`,
        borderRadius:"8px", padding:"10px 16px", marginBottom:"16px",
        color: msg.startsWith("✅") ? C.green : C.red, fontSize:"13px" }}>{msg}</div>}

      {/* ── USERS SECTION ── */}
      {section === "users" && (
        <>
          <div style={{ display:"flex", justifyContent:"flex-end", marginBottom:"14px" }}>
            <button onClick={()=>setShowCreate(true)} style={btn(C.navy,"#fff")}>+ Create User</button>
          </div>

          {/* Create modal */}
          {showCreate && (
            <div style={{ ...card, marginBottom:"16px", borderColor:C.gold }}>
              <h3 style={{ fontSize:"15px", color:C.text, marginBottom:"16px" }}>Create New User</h3>
              <form onSubmit={handleCreate}>
                <div style={{ display:"grid", gridTemplateColumns:"1fr 1fr", gap:"12px", marginBottom:"12px" }}>
                  <div><label style={{ fontSize:"11px", color:C.textLL, display:"block", marginBottom:"4px" }}>Full Name</label>
                    <input style={inp} required value={form.name} onChange={e=>setForm({...form,name:e.target.value})} placeholder="Jane Wanjiku"/></div>
                  <div><label style={{ fontSize:"11px", color:C.textLL, display:"block", marginBottom:"4px" }}>Email</label>
                    <input style={inp} type="email" required value={form.email} onChange={e=>setForm({...form,email:e.target.value})} placeholder="jane@thelawns.co.ke"/></div>
                  <div><label style={{ fontSize:"11px", color:C.textLL, display:"block", marginBottom:"4px" }}>Password</label>
                    <input style={inp} type="password" required value={form.password} onChange={e=>setForm({...form,password:e.target.value})} placeholder="Min 6 characters"/></div>
                  <div><label style={{ fontSize:"11px", color:C.textLL, display:"block", marginBottom:"4px" }}>Role</label>
                    <select style={inp} value={form.role} onChange={e=>setForm({...form,role:e.target.value})}>
                      <option value="admin">Admin</option>
                      <option value="manager">Manager</option>
                      <option value="staff">Staff</option>
                      <option value="waiter">Waiter</option>
                    </select></div>
                </div>
                <div style={{ display:"flex", gap:"8px" }}>
                  <button type="submit" disabled={loading} style={btn(C.gold,"#fff")}>{loading?"Creating...":"Create User"}</button>
                  <button type="button" onClick={()=>setShowCreate(false)} style={btn(C.bgSoft,C.textL)}>Cancel</button>
                </div>
              </form>
            </div>
          )}

          {/* Users table */}
          <div style={card}>
            <table style={{ width:"100%", borderCollapse:"collapse", fontSize:"13px" }}>
              <thead>
                <tr style={{ borderBottom:`1px solid ${C.border}` }}>
                  {["Name","Email","Role","Status","Last Login","Actions"].map(h => (
                    <th key={h} style={{ textAlign:"left", padding:"10px 12px", fontSize:"11px", color:C.textLL, fontWeight:"600", letterSpacing:"1px", textTransform:"uppercase" }}>{h}</th>
                  ))}
                </tr>
              </thead>
              <tbody>
                {users.map(u => (
                  <tr key={u.id} style={{ borderBottom:`1px solid ${C.borderL}` }}>
                    <td style={{ padding:"12px" }}>
                      <div style={{ display:"flex", alignItems:"center", gap:"10px" }}>
                        <div style={{ width:"32px", height:"32px", borderRadius:"50%", background:C.goldBg, display:"flex", alignItems:"center", justifyContent:"center", fontSize:"13px", fontWeight:"600", color:C.goldD, flexShrink:0 }}>
                          {u.name.charAt(0).toUpperCase()}
                        </div>
                        <span style={{ fontWeight:"500", color:C.text }}>{u.name}</span>
                        {u.id === currentUser.id && <span style={{ fontSize:"10px", color:C.gold }}>(you)</span>}
                      </div>
                    </td>
                    <td style={{ padding:"12px", color:C.textL }}>{u.email}</td>
                    <td style={{ padding:"12px" }}>{roleBadge(u.role)}</td>
                    <td style={{ padding:"12px" }}>
                      <span style={{ color: u.active ? C.green : C.red, fontSize:"12px", fontWeight:"600" }}>
                        {u.active ? "● Active" : "● Inactive"}
                      </span>
                    </td>
                    <td style={{ padding:"12px", color:C.textLL, fontSize:"12px" }}>
                      {u.last_login ? new Date(u.last_login).toLocaleDateString("en-KE",{day:"numeric",month:"short",year:"2-digit"}) : "Never"}
                    </td>
                    <td style={{ padding:"12px" }}>
                      <div style={{ display:"flex", gap:"6px" }}>
                        <button onClick={()=>setShowEdit({...u})} style={{ ...btn(C.bgSoft,C.textL), padding:"5px 10px", fontSize:"12px" }}>Edit</button>
                        <button onClick={()=>{ setShowReset(u); setNewPw(""); }} style={{ ...btn(C.goldBg,C.goldD), padding:"5px 10px", fontSize:"12px" }}>Reset PW</button>
                        {u.id !== currentUser.id && (
                          <button onClick={()=>handleDelete(u.id)} style={{ ...btn(C.redBg,C.red), padding:"5px 10px", fontSize:"12px" }}>Delete</button>
                        )}
                      </div>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
            {users.length === 0 && <p style={{ textAlign:"center", color:C.textLL, padding:"20px" }}>No users found</p>}
          </div>

          {/* Edit modal */}
          {showEdit && (
            <div style={{ position:"fixed", inset:0, background:"rgba(0,0,0,0.5)", display:"flex", alignItems:"center", justifyContent:"center", zIndex:1000 }}>
              <div style={{ background:C.bgCard, borderRadius:"14px", padding:"28px", width:"420px", border:`1px solid ${C.border}` }}>
                <h3 style={{ fontSize:"16px", color:C.text, marginBottom:"18px" }}>Edit User</h3>
                <form onSubmit={handleUpdate}>
                  <div style={{ marginBottom:"12px" }}>
                    <label style={{ fontSize:"11px", color:C.textLL, display:"block", marginBottom:"4px" }}>Full Name</label>
                    <input style={inp} required value={showEdit.name} onChange={e=>setShowEdit({...showEdit,name:e.target.value})}/>
                  </div>
                  <div style={{ marginBottom:"12px" }}>
                    <label style={{ fontSize:"11px", color:C.textLL, display:"block", marginBottom:"4px" }}>Email</label>
                    <input style={inp} type="email" required value={showEdit.email} onChange={e=>setShowEdit({...showEdit,email:e.target.value})}/>
                  </div>
                  <div style={{ marginBottom:"12px" }}>
                    <label style={{ fontSize:"11px", color:C.textLL, display:"block", marginBottom:"4px" }}>Role</label>
                    <select style={inp} value={showEdit.role} onChange={e=>setShowEdit({...showEdit,role:e.target.value})} disabled={showEdit.id===currentUser.id}>
                      <option value="admin">Admin</option>
                      <option value="manager">Manager</option>
                      <option value="staff">Staff</option>
                      <option value="waiter">Waiter</option>
                    </select>
                  </div>
                  <div style={{ marginBottom:"18px", display:"flex", alignItems:"center", gap:"10px" }}>
                    <input type="checkbox" checked={!!showEdit.active} onChange={e=>setShowEdit({...showEdit,active:e.target.checked?1:0})}/>
                    <label style={{ fontSize:"13px", color:C.textL }}>Account active</label>
                  </div>
                  <div style={{ display:"flex", gap:"8px" }}>
                    <button type="submit" disabled={loading} style={btn(C.gold,"#fff")}>{loading?"Saving...":"Save Changes"}</button>
                    <button type="button" onClick={()=>setShowEdit(null)} style={btn(C.bgSoft,C.textL)}>Cancel</button>
                  </div>
                </form>
              </div>
            </div>
          )}

          {/* Reset password modal */}
          {showReset && (
            <div style={{ position:"fixed", inset:0, background:"rgba(0,0,0,0.5)", display:"flex", alignItems:"center", justifyContent:"center", zIndex:1000 }}>
              <div style={{ background:C.bgCard, borderRadius:"14px", padding:"28px", width:"380px", border:`1px solid ${C.border}` }}>
                <h3 style={{ fontSize:"16px", color:C.text, marginBottom:"6px" }}>Reset Password</h3>
                <p style={{ color:C.textLL, fontSize:"13px", marginBottom:"18px" }}>For: <strong>{showReset.name}</strong></p>
                <form onSubmit={handleReset}>
                  <div style={{ marginBottom:"18px" }}>
                    <label style={{ fontSize:"11px", color:C.textLL, display:"block", marginBottom:"4px" }}>New Password</label>
                    <input style={inp} type="password" required minLength={6} placeholder="Minimum 6 characters" value={newPw} onChange={e=>setNewPw(e.target.value)}/>
                  </div>
                  <div style={{ display:"flex", gap:"8px" }}>
                    <button type="submit" disabled={loading} style={btn(C.red,"#fff")}>{loading?"Resetting...":"Reset Password"}</button>
                    <button type="button" onClick={()=>setShowReset(null)} style={btn(C.bgSoft,C.textL)}>Cancel</button>
                  </div>
                </form>
              </div>
            </div>
          )}
        </>
      )}

      {/* ── INVITE CODES SECTION ── */}
      {section === "invites" && (
        <>
          <div style={{ ...card, marginBottom:"16px", borderColor:C.gold }}>
            <h3 style={{ fontSize:"15px", color:C.text, marginBottom:"16px" }}>Generate Invite Code</h3>
            <form onSubmit={handleCreateInvite}>
              <div style={{ display:"grid", gridTemplateColumns:"1fr 1fr 1fr auto", gap:"12px", alignItems:"end" }}>
                <div>
                  <label style={{ fontSize:"11px", color:C.textLL, display:"block", marginBottom:"4px" }}>Role</label>
                  <select style={inp} value={invForm.role} onChange={e=>setInvForm({...invForm,role:e.target.value})}>
                    <option value="manager">Manager</option>
                    <option value="staff">Staff</option>
                    <option value="waiter">Waiter</option>
                  </select>
                </div>
                <div>
                  <label style={{ fontSize:"11px", color:C.textLL, display:"block", marginBottom:"4px" }}>Max uses</label>
                  <input style={inp} type="number" min="1" max="50" value={invForm.uses} onChange={e=>setInvForm({...invForm,uses:e.target.value})}/>
                </div>
                <div>
                  <label style={{ fontSize:"11px", color:C.textLL, display:"block", marginBottom:"4px" }}>Expires (optional)</label>
                  <input style={inp} type="date" value={invForm.expires} onChange={e=>setInvForm({...invForm,expires:e.target.value})}/>
                </div>
                <button type="submit" disabled={loading} style={{ ...btn(C.navy,"#fff"), height:"38px" }}>
                  {loading ? "..." : "Generate"}
                </button>
              </div>
            </form>
          </div>

          <div style={card}>
            <table style={{ width:"100%", borderCollapse:"collapse", fontSize:"13px" }}>
              <thead>
                <tr style={{ borderBottom:`1px solid ${C.border}` }}>
                  {["Code","Role","Uses Left","Expires","Created By","Action"].map(h=>(
                    <th key={h} style={{ textAlign:"left", padding:"10px 12px", fontSize:"11px", color:C.textLL, fontWeight:"600", letterSpacing:"1px", textTransform:"uppercase" }}>{h}</th>
                  ))}
                </tr>
              </thead>
              <tbody>
                {invites.map(inv => (
                  <tr key={inv.id} style={{ borderBottom:`1px solid ${C.borderL}` }}>
                    <td style={{ padding:"12px" }}>
                      <code style={{ background:C.goldBg, color:C.goldD, padding:"4px 10px", borderRadius:"6px", fontSize:"13px", letterSpacing:"2px", fontWeight:"700" }}>{inv.code}</code>
                    </td>
                    <td style={{ padding:"12px" }}>{roleBadge(inv.role)}</td>
                    <td style={{ padding:"12px", color: inv.uses_left===0 ? C.red : C.green, fontWeight:"600" }}>{inv.uses_left}</td>
                    <td style={{ padding:"12px", color:C.textLL, fontSize:"12px" }}>{inv.expires_at ? new Date(inv.expires_at).toLocaleDateString() : "Never"}</td>
                    <td style={{ padding:"12px", color:C.textL }}>{inv.creator || "—"}</td>
                    <td style={{ padding:"12px" }}>
                      <button onClick={()=>handleDeleteInvite(inv.id)} style={{ ...btn(C.redBg,C.red), padding:"5px 10px", fontSize:"12px" }}>Revoke</button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
            {invites.length===0 && <p style={{ textAlign:"center", color:C.textLL, padding:"20px" }}>No invite codes yet</p>}
          </div>
        </>
      )}

      {/* Role permissions guide */}
      <div style={{ ...card, marginTop:"16px" }}>
        <h3 style={{ fontSize:"14px", color:C.text, marginBottom:"14px" }}>Role Permissions</h3>
        <div style={{ display:"grid", gridTemplateColumns:"repeat(4,1fr)", gap:"12px", fontSize:"12px" }}>
          {[
            { role:"admin", color:"#c9a84c", bg:"#fdf3dc", perms:["All tabs","User management","Full analytics","Email campaigns","Loyalty redeem"] },
            { role:"manager", color:"#2563a8", bg:"#eff6ff", perms:["All tabs","Full analytics","Email campaigns","Loyalty redeem","No user management"] },
            { role:"staff", color:"#27764a", bg:"#edf7f2", perms:["Dashboard","Bookings","Shifts","New booking","No analytics/marketing"] },
            { role:"waiter", color:"#7c3aed", bg:"#f5f3ff", perms:["Today's bookings","New booking only","No dashboard","No analytics","No marketing"] },
          ].map(({ role, color, bg, perms }) => (
            <div key={role} style={{ background:bg, borderRadius:"10px", padding:"14px" }}>
              <div style={{ color, fontWeight:"700", fontSize:"13px", textTransform:"capitalize", marginBottom:"10px" }}>{role}</div>
              {perms.map(p => (
                <div key={p} style={{ color: p.startsWith("No") ? "#999" : "#444", marginBottom:"4px", display:"flex", gap:"6px" }}>
                  <span>{p.startsWith("No") ? "✗" : "✓"}</span>
                  <span>{p}</span>
                </div>
              ))}
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}

// ════════════════════════════════════════════════════════════════
//  MAIN APP SHELL
// ════════════════════════════════════════════════════════════════

const normalise = (b) => ({
  ...b,
  lastVisit: b.last_visit || null,
  automations: {
    confirmation: !!b.confirmation,
    reminder:     !!b.reminder,
    upsell:       !!b.upsell,
    followup:     !!b.followup,
  },
});

// ── Demo users (swap with real PHP session auth later) ───────────
const MOCK_USERS = [
  { id:1, name:"Admin User",   email:"admin@thelawns.co.ke",  password:"admin123", role:"admin" },
  { id:2, name:"Staff Member", email:"staff@thelawns.co.ke",  password:"staff123", role:"staff" },
  { id:3, name:"Gerson Maina", email:"gersonmaina@gmail.com", password:"guest123", role:"guest" },
];

const campaignTemplates = [
  { id:"newsletter",   icon:"📰", label:"Monthly Newsletter",     color:C.blue,    desc:"New menu items, chef specials & upcoming events",   trigger:"manual",    audience:"all" },
  { id:"birthday",     icon:"🎂", label:"Birthday & Anniversary", color:C.gold,    desc:"Personalised discount to bring loyal diners back",  trigger:"auto",      audience:"occasion" },
  { id:"reengagement", icon:"💤", label:"Re-engagement",          color:C.red,     desc:"Targeted emails for guests inactive 60+ days",      trigger:"auto",      audience:"inactive" },
  { id:"festival",     icon:"🎉", label:"Festival Campaigns",     color:"#c97e4c", desc:"Eid, Diwali, Christmas, Valentine's — peak bookings",trigger:"scheduled", audience:"all" },
  { id:"menu",         icon:"🍽️", label:"New Menu Announcement",  color:C.green,   desc:"Instant broadcast to full subscriber list",         trigger:"manual",    audience:"all" },
];

// ── Atoms ────────────────────────────────────────────────────────
const Pill = ({ label, color, bg }) => (
  <span style={{ borderRadius:20, padding:"3px 10px", fontSize:10, fontWeight:700, letterSpacing:.8, color, background:bg||color+"18", border:`1px solid ${color}44`, textTransform:"uppercase" }}>{label}</span>
);

const Tag = ({ sent }) => (
  <span style={{ borderRadius:6, padding:"3px 8px", fontSize:10, fontWeight:700, color:sent?C.green:C.goldD, background:sent?C.greenBg:C.goldBg, border:`1px solid ${sent?C.green:C.gold}44` }}>
    {sent ? "✓ Sent" : "Pending"}
  </span>
);

const Stat = ({ icon, value, label, sub, color }) => (
  <div style={{ background:C.bgCard, border:`1px solid ${C.border}`, borderRadius:14, padding:"20px 22px", boxShadow:`0 2px 12px ${C.shadow}` }}>
    <div style={{ fontSize:22, marginBottom:8 }}>{icon}</div>
    <div style={{ fontFamily:"'Playfair Display',serif", fontSize:30, fontWeight:700, color:color||C.gold }}>{value}</div>
    <div style={{ color:C.textL, fontSize:12, marginTop:2, fontWeight:500 }}>{label}</div>
    {sub && <div style={{ color:color||C.green, fontSize:11, marginTop:4, fontWeight:600 }}>{sub}</div>}
  </div>
);

const Card = ({ children, style={} }) => (
  <div style={{ background:C.bgCard, border:`1px solid ${C.border}`, borderRadius:14, boxShadow:`0 2px 12px ${C.shadow}`, ...style }}>
    {children}
  </div>
);

const Btn = ({ children, onClick, variant="primary", size="md", style={} }) => {
  const vs = {
    primary: { background:C.gold,          color:C.white, border:`1px solid ${C.gold}` },
    outline: { background:"transparent",   color:C.gold,  border:`1px solid ${C.gold}` },
    danger:  { background:C.red,           color:C.white, border:`1px solid ${C.red}` },
    ghost:   { background:"transparent",   color:C.textL, border:`1px solid ${C.border}` },
    navy:    { background:C.navy,          color:C.white, border:`1px solid ${C.navy}` },
    green:   { background:C.green,         color:C.white, border:`1px solid ${C.green}` },
  };
  const ss = { sm:{padding:"5px 12px",fontSize:11}, md:{padding:"9px 18px",fontSize:13}, lg:{padding:"13px 28px",fontSize:15} };
  return (
    <button onClick={onClick} style={{ ...vs[variant], ...ss[size], borderRadius:8, fontWeight:700, cursor:"pointer", fontFamily:"'DM Sans',sans-serif", letterSpacing:.3, ...style }}>
      {children}
    </button>
  );
};

const inp = { width:"100%", background:C.bgSoft, border:`1.5px solid ${C.border}`, borderRadius:8, padding:"10px 14px", color:C.text, fontSize:13, outline:"none", boxSizing:"border-box", fontFamily:"'DM Sans',sans-serif" };
const lbl = { color:C.textL, fontSize:10, letterSpacing:1.5, fontWeight:700, marginBottom:5, display:"block", textTransform:"uppercase" };

const RoleBadge = ({ role }) => {
  const m = { admin:{color:"#a07830",bg:"#fdf3dc",label:"Admin"}, manager:{color:C.blue,bg:C.blueBg,label:"Manager"}, staff:{color:C.green,bg:C.greenBg,label:"Staff"}, waiter:{color:"#7c3aed",bg:"#f5f3ff",label:"Waiter"}, guest:{color:C.green,bg:C.greenBg,label:"Guest"} };
  const r = m[role]||m.staff;
  return <Pill label={r.label} color={r.color} bg={r.bg} />;
};

// ── Auth Page ────────────────────────────────────────────────────
const AuthPage = ({ onLogin }) => {
  const [mode, setMode]   = useState("login");
  const [form, setForm]   = useState({ name:"", email:"", password:"", role:"guest" });
  const [error, setError] = useState("");
  const [users, setUsers] = useState(MOCK_USERS);
  const set = (k,v) => setForm(f=>({...f,[k]:v}));

  const handleLogin = () => {
    const u = users.find(u => u.email===form.email && u.password===form.password);
    if (u) { setError(""); onLogin(u); }
    else setError("Incorrect email or password. Please try again.");
  };

  const handleSignup = () => {
    if (!form.name||!form.email||!form.password) { setError("Please fill in all fields."); return; }
    if (users.find(u=>u.email===form.email)) { setError("An account with this email already exists."); return; }
    const newU = { id:users.length+1, name:form.name, email:form.email, password:form.password, role:form.role };
    setUsers(u=>[...u,newU]);
    onLogin(newU);
  };

  return (
    <div style={{ minHeight:"100vh", width:"100vw", background:`linear-gradient(135deg,${C.bgSoft} 0%,#f5ead4 100%)`, display:"flex", alignItems:"center", justifyContent:"center", fontFamily:"'DM Sans',sans-serif", position:"relative", overflow:"hidden" }}>
      <style>{`@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600;700&display=swap');*{box-sizing:border-box;margin:0;padding:0}html,body,#root{width:100%;min-height:100vh;background:#faf4e8}`}</style>

      <div style={{ position:"absolute", inset:0, overflow:"hidden", zIndex:0, pointerEvents:"none" }}>
        <div style={{ position:"absolute", top:-100, right:-100, width:450, height:450, borderRadius:"50%", background:`${C.gold}12` }} />
        <div style={{ position:"absolute", bottom:-80, left:-80, width:350, height:350, borderRadius:"50%", background:`${C.gold}0e` }} />
        <div style={{ position:"absolute", top:"40%", left:"10%", width:200, height:200, borderRadius:"50%", background:`${C.gold}08` }} />
      </div>

      <div style={{ position:"relative", zIndex:1, width:"100%", maxWidth:440, padding:"0 20px" }}>
        <div style={{ textAlign:"center", marginBottom:32 }}>
          <div style={{ width:68, height:68, borderRadius:"50%", background:C.gold, display:"flex", alignItems:"center", justifyContent:"center", fontSize:30, margin:"0 auto 14px", boxShadow:`0 4px 24px ${C.gold}55` }}>🍽️</div>
          <div style={{ fontFamily:"'Playfair Display',serif", fontSize:28, fontWeight:900, color:C.navy, letterSpacing:2 }}>THE LAWNS</div>
          <div style={{ fontSize:11, color:C.textLL, letterSpacing:3.5, marginTop:3 }}>RESTAURANT AUTOMATION</div>
        </div>

        <Card style={{ padding:32 }}>
          <div style={{ display:"flex", background:C.bgSoft, borderRadius:10, padding:4, marginBottom:28 }}>
            {["login","signup"].map(m => (
              <button key={m} onClick={()=>{setMode(m);setError("");}} style={{ flex:1, padding:"9px", borderRadius:8, border:"none", background:mode===m?C.gold:"transparent", color:mode===m?C.white:C.textL, fontWeight:700, cursor:"pointer", fontSize:13, fontFamily:"'DM Sans',sans-serif" }}>
                {m==="login" ? "Sign In" : "Sign Up"}
              </button>
            ))}
          </div>

          {error && <div style={{ background:C.redBg, border:`1px solid ${C.red}33`, borderRadius:8, padding:"10px 14px", color:C.red, fontSize:13, marginBottom:18 }}>⚠️ {error}</div>}

          {mode==="signup" && <div style={{ marginBottom:16 }}><label style={lbl}>Full Name</label><input style={inp} placeholder="Your full name" value={form.name} onChange={e=>set("name",e.target.value)} /></div>}
          <div style={{ marginBottom:16 }}><label style={lbl}>Email Address</label><input style={inp} type="email" placeholder="your@email.com" value={form.email} onChange={e=>set("email",e.target.value)} /></div>
          <div style={{ marginBottom:16 }}><label style={lbl}>Password</label><input style={inp} type="password" placeholder="••••••••" value={form.password} onChange={e=>set("password",e.target.value)} /></div>

          {mode==="signup" && (
            <div style={{ marginBottom:16 }}>
              <label style={lbl}>Account Type</label>
              <select style={inp} value={form.role} onChange={e=>set("role",e.target.value)}>
                <option value="guest">Guest — View my bookings only</option>
                <option value="staff">Staff — Add & view all bookings</option>
              </select>
            </div>
          )}

          <Btn onClick={mode==="login"?handleLogin:handleSignup} size="lg" style={{ width:"100%", marginTop:4 }}>
            {mode==="login" ? "Sign In →" : "Create Account →"}
          </Btn>

          {mode==="login" && (
            <div style={{ marginTop:22, padding:"14px 16px", background:C.bgSoft, borderRadius:8, border:`1px solid ${C.border}` }}>
              <div style={{ color:C.textLL, fontSize:10, fontWeight:700, letterSpacing:1.5, marginBottom:10 }}>DEMO ACCOUNTS — click to fill</div>
              {[{role:"admin",email:"admin@thelawns.co.ke",password:"admin123"},{role:"staff",email:"staff@thelawns.co.ke",password:"staff123"},{role:"guest",email:"gersonmaina@gmail.com",password:"guest123"}].map(d=>(
                <div key={d.role} onClick={()=>setForm(f=>({...f,email:d.email,password:d.password}))} style={{ display:"flex", justifyContent:"space-between", alignItems:"center", padding:"6px 0", borderBottom:`1px solid ${C.border}`, cursor:"pointer" }}>
                  <RoleBadge role={d.role} />
                  <span style={{ color:C.textLL, fontSize:11 }}>{d.email} / {d.password}</span>
                </div>
              ))}
            </div>
          )}
        </Card>
      </div>
    </div>
  );
};

// ── Booking Modal ────────────────────────────────────────────────
const BookingModal = ({ booking, onClose, onTrigger, onDelete, user }) => {
  if (!booking) return null;
  const steps = [
    { key:"confirmation", icon:"⚡", label:"Instant Confirmation", desc:"Email sent immediately" },
    { key:"reminder",     icon:"🔔", label:"24-Hour Reminder",     desc:"Reduces no-shows by up to 60%" },
    { key:"upsell",       icon:"🍽️", label:"Pre-Arrival Upsell",   desc:"Set menu / birthday package offer" },
    { key:"followup",     icon:"💌", label:"Post-Visit Follow-Up", desc:"Thank you + return visit incentive" },
  ];
  return (
    <div style={{ position:"fixed", inset:0, background:"rgba(26,37,53,0.45)", zIndex:200, display:"flex", alignItems:"center", justifyContent:"center", backdropFilter:"blur(5px)" }}>
      <Card style={{ width:"min(540px,95vw)", maxHeight:"90vh", overflowY:"auto", padding:28 }}>
        <div style={{ display:"flex", justifyContent:"space-between", marginBottom:20 }}>
          <div>
            <div style={{ color:C.gold, fontSize:10, letterSpacing:2, fontWeight:700 }}>AUTOMATION FLOW</div>
            <div style={{ color:C.text, fontSize:18, fontWeight:700, marginTop:2 }}>{booking.name}</div>
            <div style={{ color:C.textL, fontSize:12, marginTop:2 }}>{booking.date} · {booking.time} · {booking.guests} guests · {booking.occasion}</div>
          </div>
          <button onClick={onClose} style={{ background:"none", border:"none", color:C.textLL, fontSize:20, cursor:"pointer" }}>✕</button>
        </div>

        {steps.map(s => {
          const sent = booking.automations[s.key];
          const canSend = user.role==="admin" || user.role==="staff";
          return (
            <div key={s.key} style={{ display:"flex", gap:14, alignItems:"center", background:sent?C.greenBg:C.bgSoft, borderRadius:10, padding:"12px 16px", marginBottom:10, border:`1px solid ${sent?C.green+"33":C.border}` }}>
              <div style={{ width:36, height:36, borderRadius:"50%", background:sent?C.green:C.gold, display:"flex", alignItems:"center", justifyContent:"center", fontSize:16, flexShrink:0 }}>{s.icon}</div>
              <div style={{ flex:1 }}>
                <div style={{ color:C.text, fontWeight:600, fontSize:13 }}>{s.label}</div>
                <div style={{ color:C.textL, fontSize:11 }}>{s.desc}</div>
              </div>
              <div style={{ display:"flex", flexDirection:"column", alignItems:"flex-end", gap:5 }}>
                <Tag sent={sent} />
                {!sent && canSend && <Btn size="sm" onClick={()=>onTrigger(booking.id, s.key)}>Send</Btn>}
              </div>
            </div>
          );
        })}

        {user.role==="admin" && (
          <div style={{ marginTop:16, paddingTop:16, borderTop:`1px solid ${C.border}`, display:"flex", justifyContent:"flex-end" }}>
            <Btn variant="danger" size="sm" onClick={()=>{onDelete(booking.id);onClose();}}>🗑 Delete Booking</Btn>
          </div>
        )}
      </Card>
    </div>
  );
};

// ── Campaign Modal ────────────────────────────────────────────────
const CampaignModal = ({ campaign, subscribers, onClose, onSend }) => {
  if (!campaign) return null;
  const audience = campaign.audience==="inactive"
    ? subscribers.filter(s=>s.lastVisit&&daysBetween(today,s.lastVisit)>=60)
    : campaign.audience==="occasion"
    ? subscribers.filter(s=>s.occasion==="Birthday"||s.occasion==="Anniversary")
    : subscribers;
  const [sent, setSent] = useState(false);
  return (
    <div style={{ position:"fixed", inset:0, background:"rgba(26,37,53,0.45)", zIndex:200, display:"flex", alignItems:"center", justifyContent:"center", backdropFilter:"blur(5px)" }}>
      <Card style={{ width:"min(560px,95vw)", maxHeight:"90vh", overflowY:"auto", padding:28 }}>
        <div style={{ display:"flex", justifyContent:"space-between", marginBottom:20 }}>
          <div style={{ display:"flex", gap:12, alignItems:"center" }}>
            <div style={{ fontSize:30 }}>{campaign.icon}</div>
            <div>
              <div style={{ color:C.gold, fontSize:10, letterSpacing:2, fontWeight:700 }}>EMAIL CAMPAIGN</div>
              <div style={{ color:C.text, fontSize:17, fontWeight:700 }}>{campaign.label}</div>
            </div>
          </div>
          <button onClick={onClose} style={{ background:"none", border:"none", color:C.textLL, fontSize:20, cursor:"pointer" }}>✕</button>
        </div>
        <div style={{ background:C.bgSoft, borderRadius:10, padding:"14px 18px", marginBottom:14, border:`1px solid ${C.border}` }}>
          <div style={{ color:C.text, fontSize:13, fontWeight:600, marginBottom:4 }}>{campaign.desc}</div>
          <div style={{ color:C.textLL, fontSize:12 }}>Audience: {audience.length} subscriber{audience.length!==1?"s":""}</div>
        </div>
        <div style={{ background:C.bgSoft, borderRadius:10, padding:"14px 16px", marginBottom:16, border:`1px solid ${C.border}`, maxHeight:200, overflowY:"auto" }}>
          <div style={{ color:C.textLL, fontSize:10, fontWeight:700, letterSpacing:1.5, marginBottom:10 }}>RECIPIENTS</div>
          {audience.length===0
            ? <div style={{ color:C.textLL, fontSize:13 }}>No matching subscribers right now.</div>
            : audience.map(s=>(
              <div key={s.id} style={{ display:"flex", justifyContent:"space-between", padding:"5px 0", borderBottom:`1px solid ${C.border}` }}>
                <span style={{ color:C.text, fontSize:13, fontWeight:500 }}>{s.name}</span>
                <span style={{ color:C.textLL, fontSize:12 }}>{s.email}</span>
              </div>
            ))
          }
        </div>
        {sent
          ? <div style={{ textAlign:"center", padding:16, background:C.greenBg, borderRadius:10, color:C.green, fontWeight:700, border:`1px solid ${C.green}33` }}>✅ Sent to {audience.length} subscribers!</div>
          : <Btn size="lg" style={{ width:"100%" }} onClick={()=>{onSend(campaign.id);setSent(true);}}>Send to {audience.length} Subscribers →</Btn>
        }
      </Card>
    </div>
  );
};

// ── Main App ─────────────────────────────────────────────────────

// ════════════════════════════════════════════════════════════════
//  MAIN APP — Real PHP auth, 4 roles, Users tab
// ════════════════════════════════════════════════════════════════
export default function App() {
  const [user, setUser]           = useState(null);
  const [checking, setChecking]   = useState(true);
  const [tab, setTab]             = useState("dashboard");
  const [bookings, setBookings]   = useState([]);
  const [campaigns, setCampaigns] = useState({ newsletter:0,birthday:0,reengagement:0,festival:0,menu:0 });
  const [selectedBooking, setSelectedBooking]   = useState(null);
  const [selectedCampaign, setSelectedCampaign] = useState(null);
  const [bookFilter, setBookFilter] = useState("all");
  const [form, setForm]   = useState({ name:"", phone:"", email:"", date:"", time:"", guests:"2", occasion:"None" });
  const [formDone, setFormDone] = useState(false);
  const [toasts, setToasts]     = useState([]);
  const [analytics, setAnalytics]       = useState(null);
  const [shifts, setShifts]             = useState([]);
  const [bookingsByDay, setBookingsByDay]= useState({});
  const [loyalty, setLoyalty]           = useState([]);
  const [loyaltyTx, setLoyaltyTx]       = useState([]);
  const [shiftForm, setShiftForm] = useState({ shift_date:"", staff_name:"", shift_start:"09:00", shift_end:"17:00", role:"Floor Staff", note:"" });
  const [redeemModal, setRedeemModal] = useState(null);
  const [redeemPts, setRedeemPts]     = useState(50);

  // ── Role → allowed tabs ───────────────────────────────────────
  const ROLE_TABS_MAP = {
    admin:   ["dashboard","bookings","email","analytics","shifts","loyalty","newbook","users"],
    manager: ["dashboard","bookings","email","analytics","shifts","loyalty","newbook"],
    staff:   ["dashboard","bookings","shifts","newbook"],
    waiter:  ["bookings","newbook"],
  };
  const ALL_TABS_DEF = [
    { id:"dashboard", icon:"📊", label:"Dashboard"       },
    { id:"bookings",  icon:"📅", label:"Bookings"        },
    { id:"email",     icon:"📧", label:"Email Marketing" },
    { id:"analytics", icon:"📈", label:"Analytics"       },
    { id:"shifts",    icon:"🗓", label:"Shifts"          },
    { id:"loyalty",   icon:"⭐", label:"Loyalty"         },
    { id:"newbook",   icon:"✚",  label:"New Booking"     },
    { id:"users",     icon:"👥", label:"Users"           },
  ];

  const allowed    = ROLE_TABS_MAP[user?.role] || [];
  const tabs       = ALL_TABS_DEF.filter(t => allowed.includes(t.id));
  const activeTab  = tabs.find(t=>t.id===tab) ? tab : (tabs[0]?.id || "dashboard");

  const subscribers = bookings.filter(b=>b.email);
  const inactive    = subscribers.filter(s=>s.lastVisit&&daysBetween(today,s.lastVisit)>=60);
  const upcoming    = bookings.filter(b=>b.date>=today&&b.status!=="completed");
  const autosSent   = bookings.reduce((a,b)=>a+Object.values(b.automations).filter(Boolean).length,0);
  const totalSent   = Object.values(campaigns).reduce((a,v)=>a+v,0);

  const visibleBookings = user?.role==="waiter"
    ? bookings.filter(b=>b.date===today)
    : bookings.filter(b=>bookFilter==="all"||b.status===bookFilter);

  const toast = msg => {
    const id = Date.now();
    setToasts(p=>[...p,{id,msg}]);
    setTimeout(()=>setToasts(p=>p.filter(t=>t.id!==id)),3500);
  };

  // ── Check session on mount ────────────────────────────────────
  useEffect(()=>{
    fetch(`${API}/auth.php?action=check`,{credentials:"include"})
      .then(r=>r.json())
      .then(d=>{ if(d.logged_in) setUser(d.user); setChecking(false); })
      .catch(()=>setChecking(false));
  },[]);

  // ── Load data after login ─────────────────────────────────────
  useEffect(()=>{
    if(!user) return;
    fetch(`${API}/bookings.php`,{credentials:"include"})
      .then(r=>r.json()).then(d=>{ if(Array.isArray(d)) setBookings(d.map(normalise)); });
    if(allowed.includes("analytics"))
      fetch(`${API}/analytics.php`,{credentials:"include"}).then(r=>r.json()).then(setAnalytics);
    if(allowed.includes("shifts"))
      fetch(`${API}/shifts.php`,{credentials:"include"}).then(r=>r.json())
        .then(d=>{ setShifts(d.shifts||[]); setBookingsByDay(d.bookings_by_day||{}); });
    if(allowed.includes("loyalty"))
      fetch(`${API}/loyalty.php`,{credentials:"include"}).then(r=>r.json())
        .then(d=>{ if(d.guests){ setLoyalty(d.guests); setLoyaltyTx(d.transactions); } });
  },[user]);

  const refreshBookings = ()=>
    fetch(`${API}/bookings.php`,{credentials:"include"})
      .then(r=>r.json()).then(d=>{ if(Array.isArray(d)) setBookings(d.map(normalise)); });

  const triggerAuto = async (bookingId, step) => {
    const r = await fetch(`${API}/automations.php`,{
      method:"POST", credentials:"include",
      headers:{"Content-Type":"application/json"},
      body:JSON.stringify({booking_id:bookingId,step}),
    });
    const d = await r.json();
    if(d.success){ toast(`✅ ${step} email sent to ${d.email}`); refreshBookings(); }
    else toast("❌ Email failed — check PHP server");
  };

  const deleteBooking = async id => {
    await fetch(`${API}/delete.php`,{
      method:"POST", credentials:"include",
      headers:{"Content-Type":"application/json"},
      body:JSON.stringify({booking_id:id}),
    });
    refreshBookings();
    setSelectedBooking(null);
    toast("🗑️ Booking deleted");
  };

  const sendCampaign = async type => {
    const r = await fetch(`${API}/campaigns.php`,{
      method:"POST", credentials:"include",
      headers:{"Content-Type":"application/json"},
      body:JSON.stringify({type}),
    });
    const d = await r.json();
    if(d.success){ setCampaigns(p=>({...p,[type]:d.sent})); toast(`📧 Sent to ${d.sent} subscribers`); }
  };

  const submitBooking = async () => {
    if(!form.name||!form.phone||!form.date||!form.time){ toast("⚠️ Fill all required fields"); return; }
    const r = await fetch(`${API}/bookings.php`,{
      method:"POST", credentials:"include",
      headers:{"Content-Type":"application/json"},
      body:JSON.stringify({...form, email: form.email || user.email }),
    });
    const d = await r.json();
    if(d.success){ setFormDone(true); refreshBookings(); toast("✅ Booking confirmed & email sent!"); }
    else toast("❌ "+(d.error||"Booking failed — check PHP server"));
  };

  const addShift = async () => {
    if(!shiftForm.shift_date||!shiftForm.staff_name){ toast("⚠️ Date and staff name required"); return; }
    await fetch(`${API}/shifts.php`,{
      method:"POST", credentials:"include",
      headers:{"Content-Type":"application/json"},
      body:JSON.stringify({action:"add",...shiftForm}),
    });
    fetch(`${API}/shifts.php`,{credentials:"include"}).then(r=>r.json())
      .then(d=>{ setShifts(d.shifts||[]); setBookingsByDay(d.bookings_by_day||{}); });
    toast("✅ Shift added");
  };

  const deleteShift = async id => {
    await fetch(`${API}/shifts.php`,{
      method:"POST", credentials:"include",
      headers:{"Content-Type":"application/json"},
      body:JSON.stringify({action:"delete",id}),
    });
    setShifts(p=>p.filter(s=>s.id!==id));
    toast("🗑️ Shift removed");
  };

  const redeemPoints = async () => {
    if(!redeemModal) return;
    const r = await fetch(`${API}/loyalty.php`,{
      method:"POST", credentials:"include",
      headers:{"Content-Type":"application/json"},
      body:JSON.stringify({action:"redeem",email:redeemModal.guest_email,points:redeemPts,reason:"Redeemed at restaurant"}),
    });
    const d = await r.json();
    if(d.success){
      toast(`✅ ${redeemPts} pts redeemed for ${redeemModal.guest_name}`);
      setRedeemModal(null);
      fetch(`${API}/loyalty.php`,{credentials:"include"}).then(r=>r.json())
        .then(d=>{ if(d.guests){ setLoyalty(d.guests); setLoyaltyTx(d.transactions); } });
    } else toast("❌ "+(d.error||"Redemption failed"));
  };

  const handleLogout = async () => {
    await fetch(`${API}/auth.php?action=logout`,{credentials:"include"});
    setUser(null);
  };

  if(checking) return (
    <div style={{height:"100vh",display:"flex",alignItems:"center",justifyContent:"center",background:"#0d0a05"}}>
      <div style={{color:"#c9a84c",fontSize:"18px",fontFamily:"Georgia,serif"}}>The Lawns...</div>
    </div>
  );

  if(!user) return <LoginPage onLogin={u=>{ setUser(u); setTab(ROLE_TABS_MAP[u.role]?.[0]||"dashboard"); }}/>;

  const roleColor = { admin:"#c9a84c", manager:"#2563a8", staff:"#27764a", waiter:"#7c3aed" };

  return (
    <div style={{ minHeight:"100vh", background:C.bg, fontFamily:"'DM Sans','Segoe UI',sans-serif" }}>

      {/* Toasts */}
      <div style={{ position:"fixed", top:16, right:16, zIndex:9999, display:"flex", flexDirection:"column", gap:8 }}>
        {toasts.map(t=>(
          <div key={t.id} style={{ background:C.navy, color:"#fff", padding:"10px 18px", borderRadius:10, fontSize:13,
            boxShadow:"0 4px 16px rgba(0,0,0,0.2)", borderLeft:`4px solid ${C.gold}`, maxWidth:320 }}>{t.msg}</div>
        ))}
      </div>

      {/* Modals */}
      <BookingModal booking={selectedBooking} onClose={()=>setSelectedBooking(null)} onTrigger={triggerAuto} onDelete={deleteBooking} user={user}/>
      <CampaignModal campaign={selectedCampaign} subscribers={subscribers} onClose={()=>setSelectedCampaign(null)} onSend={sendCampaign}/>

      {/* Redeem modal */}
      {redeemModal && (
        <div style={{ position:"fixed",inset:0,background:"rgba(0,0,0,0.5)",display:"flex",alignItems:"center",justifyContent:"center",zIndex:1000 }}>
          <Card style={{ width:360 }}>
            <div style={{ fontFamily:"Georgia,serif",fontSize:18,fontWeight:700,color:C.text,marginBottom:4 }}>Redeem Points</div>
            <div style={{ color:C.textLL,fontSize:13,marginBottom:16 }}>{redeemModal.guest_name} · {redeemModal.points} pts available</div>
            <div style={{ marginBottom:16 }}>
              <label style={{ fontSize:11,color:C.textLL,display:"block",marginBottom:6 }}>POINTS TO REDEEM</label>
              <input type="number" min="10" max={redeemModal.points} step="10" value={redeemPts}
                onChange={e=>setRedeemPts(Number(e.target.value))}
                style={{ width:"100%",padding:"9px 12px",border:`1px solid ${C.border}`,borderRadius:8,fontSize:14,background:C.bgSoft }}/>
              <div style={{ color:C.textLL,fontSize:12,marginTop:6 }}>= KES {(redeemPts*0.5).toFixed(0)} discount</div>
            </div>
            <div style={{ display:"flex",gap:8 }}>
              <Btn onClick={redeemPoints}>Confirm Redemption</Btn>
              <Btn variant="ghost" onClick={()=>setRedeemModal(null)}>Cancel</Btn>
            </div>
          </Card>
        </div>
      )}

      {/* NAVBAR */}
      <div style={{ background:C.navy, padding:"0 24px", display:"flex", alignItems:"center", gap:2,
        position:"sticky", top:0, zIndex:100, boxShadow:"0 2px 12px rgba(0,0,0,0.2)" }}>
        <div style={{ display:"flex",alignItems:"center",gap:10,marginRight:20,padding:"14px 0" }}>
          <div style={{ width:34,height:34,borderRadius:8,background:C.gold,display:"flex",alignItems:"center",justifyContent:"center",fontSize:17 }}>🍽️</div>
          <div>
            <div style={{ fontFamily:"Georgia,serif",fontSize:13,fontWeight:700,color:"#fff",lineHeight:1 }}>The Lawns</div>
            <div style={{ fontSize:9,color:"#8a9ab8",letterSpacing:2 }}>AUTOMATION HUB</div>
          </div>
        </div>

        {tabs.map(t=>(
          <button key={t.id} onClick={()=>setTab(t.id)} style={{
            background: activeTab===t.id?"rgba(201,168,76,0.15)":"transparent",
            border:"none", cursor:"pointer", padding:"18px 13px",
            color: activeTab===t.id?C.gold:"#8a9ab8",
            fontSize:12, fontWeight: activeTab===t.id?700:400,
            borderBottom: activeTab===t.id?`2px solid ${C.gold}`:"2px solid transparent",
            transition:"all 0.2s", display:"flex", alignItems:"center", gap:5,
          }}>
            <span style={{fontSize:13}}>{t.icon}</span>{t.label}
          </button>
        ))}

        <div style={{ marginLeft:"auto",display:"flex",alignItems:"center",gap:12 }}>
          <div style={{ textAlign:"right" }}>
            <div style={{ fontSize:13,fontWeight:600,color:"#fff" }}>{user.name}</div>
            <div style={{ fontSize:10,color:roleColor[user.role]||C.gold,textTransform:"capitalize",fontWeight:600 }}>{user.role}</div>
          </div>
          <Btn variant="ghost" size="sm" onClick={handleLogout}>Sign Out</Btn>
        </div>
      </div>

      {/* CONTENT */}
      <div style={{ padding:"28px" }}>

        {/* Users tab — admin only */}
        {activeTab==="users" && <UsersTab currentUser={user}/>}

        {activeTab==="dashboard" && (
          <div>
            <div style={{ marginBottom:24 }}>
              <div style={{ color:C.gold, fontSize:10, letterSpacing:2.5, fontWeight:700 }}>OVERVIEW</div>
              <div style={{ fontFamily:"'Playfair Display',serif", fontSize:24, fontWeight:700, color:C.navy, marginTop:2 }}>Automation Dashboard</div>
            </div>

            <div style={{ display:"grid", gridTemplateColumns:"repeat(5,1fr)", gap:16, marginBottom:24 }}>
              <Stat icon="📅" value={bookings.length}    label="Total Bookings" />
              <Stat icon="👥" value={subscribers.length} label="Subscribers"    sub="Auto-growing" />
              <Stat icon="📩" value={autosSent}          label="Emails Sent" />
              <Stat icon="📧" value={totalSent}          label="Campaigns" />
              <Stat icon="😴" value={inactive.length}    label="Inactive 60d+"  color={inactive.length>0?C.red:C.green} sub={inactive.length>0?"→ Re-engage":"All active! 🎉"} />
            </div>

            {/* Pipeline */}
            <Card style={{ padding:"20px 24px", marginBottom:24 }}>
              <div style={{ color:C.gold, fontSize:10, letterSpacing:2.5, fontWeight:700, marginBottom:18 }}>CONNECTED AUTOMATION PIPELINE</div>
              <div style={{ display:"flex", alignItems:"center", overflowX:"auto", paddingBottom:4, gap:0 }}>
                {[
                  {icon:"📋",label:"New Booking",        sub:"Form submitted",color:C.blue},
                  {icon:"⚡",label:"Confirmation",        sub:"Email sent now",color:C.gold},
                  {icon:"🔔",label:"24h Reminder",        sub:"Cuts no-shows 60%",color:C.gold},
                  {icon:"🍽️",label:"Pre-Arrival Upsell",  sub:"Occasion offer",color:C.goldD},
                  {icon:"💌",label:"Post-Visit Email",    sub:"Review + offer",color:C.green},
                  {icon:"📧",label:"Auto-subscriber",     sub:"List grows",color:C.blue},
                  {icon:"🎯",label:"Campaign Targeting",  sub:"Smart segments",color:C.gold},
                ].map((s,i)=>(
                  <div key={i} style={{ display:"flex", alignItems:"center", flexShrink:0 }}>
                    <div style={{ background:C.bgSoft, border:`1.5px solid ${s.color}33`, borderRadius:10, padding:"12px 14px", textAlign:"center", width:114 }}>
                      <div style={{ fontSize:20, marginBottom:4 }}>{s.icon}</div>
                      <div style={{ color:C.text, fontWeight:600, fontSize:11 }}>{s.label}</div>
                      <div style={{ color:C.textLL, fontSize:10, marginTop:2 }}>{s.sub}</div>
                    </div>
                    {i<6 && <div style={{ color:C.gold, fontSize:18, margin:"0 4px", opacity:.6 }}>→</div>}
                  </div>
                ))}
              </div>
            </Card>

            <div style={{ display:"grid", gridTemplateColumns:"1fr 1fr", gap:16 }}>
              <Card style={{ padding:"18px 20px" }}>
                <div style={{ color:C.gold, fontSize:10, letterSpacing:2, fontWeight:700, marginBottom:14 }}>UPCOMING RESERVATIONS</div>
                {upcoming.length===0
                  ? <div style={{ color:C.textLL, fontSize:13 }}>No upcoming reservations.</div>
                  : upcoming.slice(0,5).map(b=>(
                    <div key={b.id} style={{ display:"flex", justifyContent:"space-between", alignItems:"center", padding:"10px 0", borderBottom:`1px solid ${C.border}` }}>
                      <div>
                        <div style={{ color:C.text, fontSize:13, fontWeight:600 }}>{b.name}</div>
                        <div style={{ color:C.textLL, fontSize:11, marginTop:1 }}>{b.date} · {b.time} · {b.guests} pax</div>
                      </div>
                      <div style={{ display:"flex", gap:6, alignItems:"center" }}>
                        {b.occasion!=="None" && <Pill label={b.occasion} color={C.goldD} />}
                        <Btn size="sm" variant="outline" onClick={()=>setSelectedBooking(b)}>View</Btn>
                      </div>
                    </div>
                  ))
                }
              </Card>

              <Card style={{ padding:"18px 20px" }}>
                <div style={{ color:C.red, fontSize:10, letterSpacing:2, fontWeight:700, marginBottom:14 }}>INACTIVE GUESTS — RE-ENGAGE</div>
                {inactive.length===0
                  ? <div style={{ color:C.textLL, fontSize:13 }}>No inactive guests — great retention! 🎉</div>
                  : inactive.map(s=>(
                    <div key={s.id} style={{ display:"flex", justifyContent:"space-between", alignItems:"center", padding:"10px 0", borderBottom:`1px solid ${C.border}` }}>
                      <div>
                        <div style={{ color:C.text, fontSize:13, fontWeight:600 }}>{s.name}</div>
                        <div style={{ color:C.textLL, fontSize:11 }}>Last: {s.lastVisit} · {daysBetween(today,s.lastVisit)}d ago</div>
                      </div>
                      <Btn size="sm" variant="danger" onClick={()=>setSelectedCampaign(campaignTemplates.find(c=>c.id==="reengagement"))}>Re-engage</Btn>
                    </div>
                  ))
                }
              </Card>
            </div>
          </div>
        )}

        {/* ── BOOKINGS ── */}
        {activeTab==="bookings" && (
          <div>
            <div style={{ display:"flex", justifyContent:"space-between", alignItems:"center", marginBottom:20 }}>
              <div>
                <div style={{ color:C.gold, fontSize:10, letterSpacing:2.5, fontWeight:700 }}>RESERVATIONS</div>
                <div style={{ fontFamily:"'Playfair Display',serif", fontSize:22, fontWeight:700, color:C.navy }}>
                  {user.role==="guest" ? "My Bookings" : "Booking Management"}
                </div>
              </div>
              {user.role!=="guest" && (
                <div style={{ display:"flex", gap:6 }}>
                  {["all","pending","confirmed","completed"].map(f=>(
                    <Btn key={f} variant={bookFilter===f?"navy":"ghost"} size="sm" onClick={()=>setBookFilter(f)} style={{ textTransform:"capitalize" }}>{f}</Btn>
                  ))}
                </div>
              )}
            </div>

            {visibleBookings.length===0 ? (
              <Card style={{ padding:48, textAlign:"center" }}>
                <div style={{ fontSize:40, marginBottom:12 }}>📅</div>
                <div style={{ color:C.text, fontWeight:600, fontSize:16 }}>
                  {user.role==="guest" ? "You have no bookings yet" : "No bookings found"}
                </div>
                <div style={{ color:C.textLL, fontSize:13, marginTop:6, marginBottom:20 }}>
                  {user.role==="guest" ? "Click New Booking to reserve your table!" : "Try a different filter or add a new booking."}
                </div>
                <Btn onClick={()=>setTab("newbook")}>+ New Booking</Btn>
              </Card>
            ) : (
              <Card style={{ overflow:"hidden" }}>
                <div style={{ display:"grid", gridTemplateColumns:"1.6fr 1fr .5fr .9fr 1.4fr .8fr", padding:"11px 20px", background:C.bgSoft, borderBottom:`1px solid ${C.border}` }}>
                  {["GUEST","DATE & TIME","PAX","OCCASION","AUTOMATION","STATUS"].map(h=>(
                    <div key={h} style={{ color:C.textLL, fontSize:9, fontWeight:700, letterSpacing:1.5 }}>{h}</div>
                  ))}
                </div>
                {visibleBookings.map((b,i)=>{
                  const ac = Object.values(b.automations).filter(Boolean).length;
                  return (
                    <div key={b.id} style={{ display:"grid", gridTemplateColumns:"1.6fr 1fr .5fr .9fr 1.4fr .8fr", padding:"14px 20px", borderBottom:i<visibleBookings.length-1?`1px solid ${C.border}`:"none", alignItems:"center" }}
                      onMouseEnter={e=>e.currentTarget.style.background=C.bgSoft}
                      onMouseLeave={e=>e.currentTarget.style.background="transparent"}
                    >
                      <div>
                        <div style={{ color:C.text, fontWeight:600, fontSize:13 }}>{b.name}</div>
                        <div style={{ color:C.textLL, fontSize:11, marginTop:1 }}>{b.phone}</div>
                      </div>
                      <div>
                        <div style={{ color:C.text, fontSize:12, fontWeight:500 }}>{b.date}</div>
                        <div style={{ color:C.gold, fontSize:12, fontWeight:700 }}>{b.time}</div>
                      </div>
                      <div style={{ color:C.text, fontSize:13 }}>👥 {b.guests}</div>
                      <div style={{ color:b.occasion!=="None"?C.goldD:C.textLL, fontSize:12, fontWeight:b.occasion!=="None"?600:400 }}>{b.occasion}</div>
                      <div style={{ display:"flex", gap:3, alignItems:"center" }}>
                        {["confirmation","reminder","upsell","followup"].map(k=>(
                          <div key={k} title={k} style={{ width:22, height:22, borderRadius:5, background:b.automations[k]?C.green:C.border, display:"flex", alignItems:"center", justifyContent:"center", fontSize:10, color:b.automations[k]?C.white:C.textLL }}>
                            {b.automations[k]?"✓":"·"}
                          </div>
                        ))}
                        <span style={{ color:C.textLL, fontSize:10, marginLeft:3 }}>{ac}/4</span>
                      </div>
                      <div style={{ display:"flex", gap:6, alignItems:"center" }}>
                        <Pill label={b.status} color={b.status==="confirmed"?C.goldD:b.status==="completed"?C.green:C.textLL} />
                        <Btn size="sm" variant="outline" onClick={()=>setSelectedBooking(b)}>→</Btn>
                      </div>
                    </div>
                  );
                })}
              </Card>
            )}
          </div>
        )}

        {/* ── EMAIL MARKETING (admin only) ── */}
        {activeTab==="email" && user.role==="admin" && (
          <div>
            <div style={{ marginBottom:22 }}>
              <div style={{ color:C.gold, fontSize:10, letterSpacing:2.5, fontWeight:700 }}>EMAIL MARKETING</div>
              <div style={{ fontFamily:"'Playfair Display',serif", fontSize:22, fontWeight:700, color:C.navy }}>Campaign Manager</div>
              <div style={{ color:C.textLL, fontSize:13, marginTop:4 }}>{subscribers.length} subscribers · auto-populated from bookings</div>
            </div>

            <div style={{ display:"grid", gridTemplateColumns:"repeat(3,1fr)", gap:14, marginBottom:22 }}>
              {[{label:"Total Subscribers",value:subscribers.length,color:C.gold},{label:"Campaigns Sent",value:totalSent,color:C.blue},{label:"Inactive Guests",value:inactive.length,color:inactive.length>0?C.red:C.green,sub:inactive.length>0?"Need re-engagement":"Excellent retention!"}].map(s=>(
                <Card key={s.label} style={{ padding:"18px 22px" }}>
                  <div style={{ color:C.textLL, fontSize:11, fontWeight:600 }}>{s.label}</div>
                  <div style={{ fontFamily:"'Playfair Display',serif", fontSize:28, color:s.color, fontWeight:700, marginTop:4 }}>{s.value}</div>
                  {s.sub && <div style={{ color:s.color, fontSize:11, marginTop:2 }}>{s.sub}</div>}
                </Card>
              ))}
            </div>

            <div style={{ display:"grid", gridTemplateColumns:"repeat(2,1fr)", gap:14, marginBottom:22 }}>
              {campaignTemplates.map(c=>{
                const cnt = campaigns[c.id];
                const aud = c.audience==="inactive"?inactive.length:c.audience==="occasion"?subscribers.filter(s=>s.occasion==="Birthday"||s.occasion==="Anniversary").length:subscribers.length;
                return (
                  <Card key={c.id} style={{ padding:"18px 20px", display:"flex", gap:14, alignItems:"flex-start", cursor:"pointer" }}
                    onMouseEnter={e=>e.currentTarget.style.boxShadow=`0 6px 24px ${C.shadowM}`}
                    onMouseLeave={e=>e.currentTarget.style.boxShadow=`0 2px 12px ${C.shadow}`}
                  >
                    <div style={{ fontSize:28, flexShrink:0 }}>{c.icon}</div>
                    <div style={{ flex:1 }}>
                      <div style={{ display:"flex", justifyContent:"space-between", alignItems:"flex-start", marginBottom:4 }}>
                        <div style={{ color:C.text, fontWeight:700, fontSize:14 }}>{c.label}</div>
                        <Pill label={c.trigger} color={c.color} />
                      </div>
                      <div style={{ color:C.textL, fontSize:12, marginBottom:10 }}>{c.desc}</div>
                      <div style={{ display:"flex", justifyContent:"space-between", alignItems:"center" }}>
                        <div style={{ color:C.textLL, fontSize:11 }}>👥 {aud} recipients · sent {cnt}×</div>
                        <Btn size="sm" onClick={()=>setSelectedCampaign(c)}>{cnt>0?"Send Again":"Preview & Send"}</Btn>
                      </div>
                    </div>
                  </Card>
                );
              })}
            </div>

            {/* Subscribers */}
            <Card style={{ overflow:"hidden" }}>
              <div style={{ padding:"13px 20px", borderBottom:`1px solid ${C.border}`, display:"flex", justifyContent:"space-between", alignItems:"center", background:C.bgSoft }}>
                <div style={{ color:C.gold, fontSize:10, letterSpacing:2, fontWeight:700 }}>SUBSCRIBER LIST</div>
                <div style={{ color:C.textLL, fontSize:11 }}>Auto-populated from bookings</div>
              </div>
              {subscribers.length===0
                ? <div style={{ padding:30, textAlign:"center", color:C.textLL }}>No subscribers yet — they appear when guests book with an email.</div>
                : subscribers.map((s,i)=>{
                  const isInactive = s.lastVisit&&daysBetween(today,s.lastVisit)>=60;
                  return (
                    <div key={s.id} style={{ display:"flex", justifyContent:"space-between", alignItems:"center", padding:"12px 20px", borderBottom:i<subscribers.length-1?`1px solid ${C.border}`:"none" }}
                      onMouseEnter={e=>e.currentTarget.style.background=C.bgSoft}
                      onMouseLeave={e=>e.currentTarget.style.background="transparent"}>
                      <div>
                        <span style={{ color:C.text, fontWeight:600, fontSize:13 }}>{s.name}</span>
                        <span style={{ color:C.textLL, fontSize:12, marginLeft:10 }}>{s.email}</span>
                      </div>
                      <div style={{ display:"flex", gap:6, alignItems:"center" }}>
                        {s.occasion&&s.occasion!=="None" && <Pill label={s.occasion} color={C.goldD} />}
                        <Pill label={isInactive?"Inactive 60d+":"Active"} color={isInactive?C.red:C.green} />
                        <div style={{ color:C.textLL, fontSize:11 }}>{s.lastVisit?`Last: ${s.lastVisit}`:"New"}</div>
                      </div>
                    </div>
                  );
                })
              }
            </Card>
          </div>
        )}

        {/* ── NEW BOOKING ── */}
      {/* ── ANALYTICS ─────────────────────────────────────────── */}
      {activeTab==="analytics" && (
        <div style={{ maxWidth:960, margin:"0 auto" }}>
          {!analytics ? (
            <Card style={{ textAlign:"center", padding:60 }}>
              <div style={{ fontSize:40, marginBottom:12 }}>📊</div>
              <div style={{ color:C.textLL, fontSize:14 }}>Loading analytics...</div>
            </Card>
          ) : (
            <>
              {/* KPI Cards */}
              <div style={{ display:"grid", gridTemplateColumns:"repeat(4,1fr)", gap:14, marginBottom:20 }}>
                {[
                  { icon:"📅", label:"Total Bookings",   val:analytics.total_bookings,      sub:"all time",       color:C.gold },
                  { icon:"📆", label:"This Month",        val:analytics.this_month,           sub:"current month",  color:"#27764a" },
                  { icon:"👥", label:"Guests Served",     val:analytics.total_guests,         sub:"total covers",   color:C.navy },
                  { icon:"💳", label:"Group Bookings",    val:analytics.deposit_required,     sub:"6+ guests",      color:"#a07830" },
                ].map((k,i)=>(
                  <Card key={i} style={{ padding:"20px 16px", position:"relative", overflow:"hidden" }}>
                    <div style={{ position:"absolute", top:-10, right:-10, fontSize:52, opacity:.07 }}>{k.icon}</div>
                    <div style={{ fontSize:11, color:C.textLL, letterSpacing:1.5, fontWeight:700, marginBottom:8, textTransform:"uppercase" }}>{k.label}</div>
                    <div style={{ fontFamily:"'Playfair Display',serif", fontSize:32, fontWeight:900, color:k.color, lineHeight:1 }}>{k.val}</div>
                    <div style={{ fontSize:11, color:C.textLL, marginTop:6 }}>{k.sub}</div>
                    <div style={{ position:"absolute", bottom:0, left:0, right:0, height:3, background:`linear-gradient(90deg,${k.color},transparent)` }}/>
                  </Card>
                ))}
              </div>

              {/* Area chart — 30 day trend */}
              <Card style={{ padding:22, marginBottom:16 }}>
                <div style={{ display:"flex", justifyContent:"space-between", alignItems:"center", marginBottom:18 }}>
                  <div>
                    <div style={{ color:C.gold, fontSize:10, letterSpacing:2, fontWeight:700 }}>BOOKING TREND</div>
                    <div style={{ color:C.textLL, fontSize:11, marginTop:2 }}>Last 30 days</div>
                  </div>
                </div>
                {analytics.last_30.length === 0
                  ? <div style={{ color:C.textLL, fontSize:13, textAlign:"center", padding:20 }}>No data yet</div>
                  : <ResponsiveContainer width="100%" height={180}>
                      <AreaChart data={analytics.last_30.map(d=>({ name:d.label, bookings:+d.cnt }))} margin={{ top:5, right:10, left:-20, bottom:0 }}>
                        <defs>
                          <linearGradient id="goldGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="5%"  stopColor="#c9a84c" stopOpacity={0.3}/>
                            <stop offset="95%" stopColor="#c9a84c" stopOpacity={0}/>
                          </linearGradient>
                        </defs>
                        <CartesianGrid strokeDasharray="3 3" stroke="#e8dfc8" vertical={false}/>
                        <XAxis dataKey="name" tick={{ fontSize:10, fill:"#8a96a8" }} tickLine={false} axisLine={false} interval={4}/>
                        <YAxis tick={{ fontSize:10, fill:"#8a96a8" }} tickLine={false} axisLine={false} allowDecimals={false}/>
                        <Tooltip contentStyle={{ background:"#fff", border:"1px solid #e8dfc8", borderRadius:8, fontSize:12 }} cursor={{ stroke:"#c9a84c", strokeWidth:1, strokeDasharray:"4 4" }}/>
                        <Area type="monotone" dataKey="bookings" stroke="#c9a84c" strokeWidth={2.5} fill="url(#goldGrad)" dot={{ fill:"#c9a84c", r:3 }} activeDot={{ r:5, fill:"#a07830" }}/>
                      </AreaChart>
                    </ResponsiveContainer>
                }
              </Card>

              <div style={{ display:"grid", gridTemplateColumns:"1.2fr 1fr", gap:16, marginBottom:16 }}>
                {/* Peak hours bar chart */}
                <Card style={{ padding:22 }}>
                  <div style={{ color:C.gold, fontSize:10, letterSpacing:2, fontWeight:700, marginBottom:4 }}>PEAK BOOKING HOURS</div>
                  <div style={{ color:C.textLL, fontSize:11, marginBottom:16 }}>When guests book most</div>
                  {analytics.by_hour.length === 0
                    ? <div style={{ color:C.textLL, fontSize:13 }}>No data yet</div>
                    : <ResponsiveContainer width="100%" height={160}>
                        <BarChart data={analytics.by_hour.map(h=>({ name:`${h.hour}:00`, bookings:h.cnt }))} margin={{ top:0, right:0, left:-25, bottom:0 }}>
                          <CartesianGrid strokeDasharray="3 3" stroke="#e8dfc8" horizontal={true} vertical={false}/>
                          <XAxis dataKey="name" tick={{ fontSize:10, fill:"#8a96a8" }} tickLine={false} axisLine={false}/>
                          <YAxis tick={{ fontSize:10, fill:"#8a96a8" }} tickLine={false} axisLine={false} allowDecimals={false}/>
                          <Tooltip contentStyle={{ background:"#fff", border:"1px solid #e8dfc8", borderRadius:8, fontSize:12 }} cursor={{ fill:"#faf4e8" }}/>
                          <Bar dataKey="bookings" radius={[4,4,0,0]}>
                            {analytics.by_hour.map((_,i)=>(
                              <Cell key={i} fill={i===analytics.by_hour.reduce((mx,h,j)=>h.cnt>analytics.by_hour[mx].cnt?j:mx,0)?"#c9a84c":"#e8dfc8"}/>
                            ))}
                          </Bar>
                        </BarChart>
                      </ResponsiveContainer>
                  }
                </Card>

                {/* Occasions pie chart */}
                <Card style={{ padding:22 }}>
                  <div style={{ color:C.gold, fontSize:10, letterSpacing:2, fontWeight:700, marginBottom:4 }}>TOP OCCASIONS</div>
                  <div style={{ color:C.textLL, fontSize:11, marginBottom:16 }}>Booking purposes</div>
                  {analytics.by_occasion.length === 0
                    ? <div style={{ color:C.textLL, fontSize:13 }}>No occasion data yet</div>
                    : <>
                        <ResponsiveContainer width="100%" height={120}>
                          <PieChart>
                            <Pie data={analytics.by_occasion.map(o=>({ name:o.occasion, value:+o.cnt }))} cx="50%" cy="50%" innerRadius={30} outerRadius={55} paddingAngle={3} dataKey="value">
                              {analytics.by_occasion.map((o,i)=>(
                                <Cell key={i} fill={["#c9a84c","#1a2535","#27764a","#e8c97a","#a07830"][i%5]}/>
                              ))}
                            </Pie>
                            <Tooltip contentStyle={{ background:"#fff", border:"1px solid #e8dfc8", borderRadius:8, fontSize:12 }}/>
                          </PieChart>
                        </ResponsiveContainer>
                        <div style={{ display:"flex", flexWrap:"wrap", gap:6, marginTop:8 }}>
                          {analytics.by_occasion.map((o,i)=>(
                            <div key={i} style={{ display:"flex", alignItems:"center", gap:5, fontSize:11 }}>
                              <div style={{ width:8, height:8, borderRadius:"50%", background:["#c9a84c","#1a2535","#27764a","#e8c97a","#a07830"][i%5], flexShrink:0 }}/>
                              <span style={{ color:C.textL }}>{o.occasion}</span>
                              <span style={{ color:C.gold, fontWeight:700 }}>({o.cnt})</span>
                            </div>
                          ))}
                        </div>
                      </>
                  }
                </Card>
              </div>

              {/* Busiest days bar chart */}
              <Card style={{ padding:22 }}>
                <div style={{ color:C.gold, fontSize:10, letterSpacing:2, fontWeight:700, marginBottom:4 }}>BOOKINGS BY DAY OF WEEK</div>
                <div style={{ color:C.textLL, fontSize:11, marginBottom:16 }}>Your busiest days at a glance</div>
                {analytics.by_day.length === 0
                  ? <div style={{ color:C.textLL, fontSize:13, textAlign:"center", padding:20 }}>No data yet</div>
                  : <ResponsiveContainer width="100%" height={160}>
                      <BarChart data={analytics.by_day.map(d=>({ name:d.day.slice(0,3), bookings:+d.cnt }))} margin={{ top:0, right:10, left:-25, bottom:0 }}>
                        <CartesianGrid strokeDasharray="3 3" stroke="#e8dfc8" horizontal={true} vertical={false}/>
                        <XAxis dataKey="name" tick={{ fontSize:11, fill:"#4a5568", fontWeight:600 }} tickLine={false} axisLine={false}/>
                        <YAxis tick={{ fontSize:10, fill:"#8a96a8" }} tickLine={false} axisLine={false} allowDecimals={false}/>
                        <Tooltip contentStyle={{ background:"#fff", border:"1px solid #e8dfc8", borderRadius:8, fontSize:12 }} cursor={{ fill:"#faf4e8" }}/>
                        <Bar dataKey="bookings" radius={[6,6,0,0]}>
                          {analytics.by_day.map((_,i)=>(
                            <Cell key={i} fill={i===analytics.by_day.reduce((mx,d,j)=>+d.cnt>+analytics.by_day[mx].cnt?j:mx,0)?"#c9a84c":"#ddd4b8"}/>
                          ))}
                        </Bar>
                      </BarChart>
                    </ResponsiveContainer>
                }
              </Card>
            </>
          )}
        </div>
      )}

      {/* ── SHIFTS ────────────────────────────────────────────────── */}
      {activeTab==="shifts" && (
        <div style={{ maxWidth:860, margin:"0 auto" }}>
          {/* Add shift form - admin only */}
          {user.role==="admin" && (
            <Card style={{ padding:22, marginBottom:18 }}>
              <div style={{ color:C.gold, fontSize:10, letterSpacing:2, fontWeight:700, marginBottom:14 }}>ADD SHIFT</div>
              <div style={{ display:"grid", gridTemplateColumns:"repeat(3,1fr)", gap:12 }}>
                {[
                  { label:"Date *",       key:"shift_date",  type:"date" },
                  { label:"Staff Name *", key:"staff_name",  type:"text", ph:"Name" },
                  { label:"Role",         key:"role",        type:"select", opts:["Floor Staff","Manager","Chef","Bar Staff","Host"] },
                  { label:"Start Time",   key:"shift_start", type:"time" },
                  { label:"End Time",     key:"shift_end",   type:"time" },
                  { label:"Note",         key:"note",        type:"text", ph:"Optional note" },
                ].map(f=>(
                  <div key={f.key}>
                    <label style={lbl}>{f.label}</label>
                    {f.type==="select"
                      ? <select style={inp} value={shiftForm[f.key]} onChange={e=>setShiftForm(s=>({...s,[f.key]:e.target.value}))}>
                          {f.opts.map(o=><option key={o}>{o}</option>)}
                        </select>
                      : <input type={f.type} style={inp} placeholder={f.ph||""} value={shiftForm[f.key]} onChange={e=>setShiftForm(s=>({...s,[f.key]:e.target.value}))}/>
                    }
                  </div>
                ))}
              </div>
              <Btn style={{ marginTop:14 }} onClick={addShift}>+ Add Shift</Btn>
            </Card>
          )}

          {/* Upcoming 14 days */}
          {(() => {
            const days = [];
            for (let i=0; i<14; i++) {
              const d = new Date(); d.setDate(d.getDate()+i);
              const key = d.toISOString().split("T")[0];
              const label = d.toLocaleDateString("en-GB",{weekday:"short",day:"numeric",month:"short"});
              const dayShifts = shifts.filter(s=>s.shift_date===key);
              const dayBooks  = bookingsByDay[key] || { bookings:0, guests:0 };
              days.push({ key, label, dayShifts, dayBooks });
            }
            return days.map(({ key, label, dayShifts, dayBooks })=>(
              <Card key={key} style={{ padding:"14px 18px", marginBottom:10 }}>
                <div style={{ display:"flex", justifyContent:"space-between", alignItems:"center", marginBottom: dayShifts.length?10:0 }}>
                  <div>
                    <span style={{ fontFamily:"'Playfair Display',serif", fontWeight:700, color:C.navy, fontSize:15 }}>{label}</span>
                    {key===today && <span style={{ marginLeft:8, fontSize:10, background:C.goldBg, color:C.goldD, border:`1px solid ${C.gold}`, borderRadius:20, padding:"2px 8px", fontWeight:700 }}>TODAY</span>}
                  </div>
                  <div style={{ display:"flex", gap:10 }}>
                    {dayBooks.bookings>0 && (
                      <>
                        <Pill label={`📅 ${dayBooks.bookings} booking${dayBooks.bookings>1?"s":""}`} color={C.gold}/>
                        <Pill label={`👥 ${dayBooks.guests} guests`} color={C.navy}/>
                      </>
                    )}
                    {dayShifts.length===0 && dayBooks.bookings>0 && <Pill label="⚠️ No staff scheduled" color={C.red}/>}
                  </div>
                </div>
                {dayShifts.map(s=>(
                  <div key={s.id} style={{ display:"flex", alignItems:"center", gap:10, background:C.bgSoft, borderRadius:8, padding:"8px 12px", marginBottom:6, border:`1px solid ${C.border}` }}>
                    <span style={{ fontSize:14 }}>👤</span>
                    <div style={{ flex:1 }}>
                      <span style={{ fontWeight:700, color:C.navy, fontSize:13 }}>{s.staff_name}</span>
                      <span style={{ color:C.textLL, fontSize:12, marginLeft:8 }}>{s.role}</span>
                      <span style={{ color:C.gold, fontSize:12, fontWeight:600, marginLeft:8 }}>{s.shift_start?.slice(0,5)} – {s.shift_end?.slice(0,5)}</span>
                      {s.note && <span style={{ color:C.textLL, fontSize:11, marginLeft:8 }}>· {s.note}</span>}
                    </div>
                    {user.role==="admin" && <button onClick={()=>deleteShift(s.id)} style={{ background:"none", border:"none", color:C.red, cursor:"pointer", fontSize:16 }}>🗑</button>}
                  </div>
                ))}
                {dayShifts.length===0 && <div style={{ color:C.textLL, fontSize:12, paddingTop:dayBooks.bookings?4:0 }}>No shifts scheduled</div>}
              </Card>
            ));
          })()}
        </div>
      )}

      {/* ── LOYALTY ───────────────────────────────────────────────── */}
      {activeTab==="loyalty" && (
        <div style={{ maxWidth:860, margin:"0 auto" }}>
          {/* KPIs */}
          <div style={{ display:"grid", gridTemplateColumns:"repeat(3,1fr)", gap:14, marginBottom:20 }}>
            {[
              { icon:"⭐", label:"Enrolled Guests",     val:loyalty.length },
              { icon:"🥇", label:"Gold Members",        val:loyalty.filter(g=>g.tier==="Gold").length },
              { icon:"🎁", label:"Points Redeemed",     val:loyaltyTx.filter(t=>t.type==="redeem").reduce((a,t)=>a+Math.abs(+t.points),0) },
            ].map((k,i)=>(
              <Card key={i} style={{ textAlign:"center", padding:"18px 12px" }}>
                <div style={{ fontSize:26, marginBottom:4 }}>{k.icon}</div>
                <div style={{ fontFamily:"'Playfair Display',serif", fontSize:24, fontWeight:700, color:C.gold }}>{k.val}</div>
                <div style={{ fontSize:11, color:C.textLL, letterSpacing:1, marginTop:3 }}>{k.label}</div>
              </Card>
            ))}
          </div>

          {/* Tier legend */}
          <Card style={{ padding:"14px 20px", marginBottom:16 }}>
            <div style={{ color:C.gold, fontSize:10, letterSpacing:2, fontWeight:700, marginBottom:12 }}>TIER LEVELS</div>
            <div style={{ display:"flex", gap:14, flexWrap:"wrap" }}>
              {[{tier:"Bronze",min:0,max:399,color:"#cd7f32"},{tier:"Silver",min:400,max:999,color:"#8a9ab8"},{tier:"Gold",min:1000,max:"∞",color:C.gold}].map(t=>(
                <div key={t.tier} style={{ background:C.bgSoft, border:`1px solid ${C.border}`, borderRadius:10, padding:"10px 16px", minWidth:140 }}>
                  <div style={{ color:t.color, fontWeight:700, fontSize:14 }}>{t.tier}</div>
                  <div style={{ color:C.textLL, fontSize:11, marginTop:2 }}>{t.min}–{t.max} points</div>
                </div>
              ))}
              <div style={{ background:C.bgSoft, border:`1px solid ${C.border}`, borderRadius:10, padding:"10px 16px", minWidth:200 }}>
                <div style={{ fontWeight:700, fontSize:13, color:C.navy }}>How to Earn</div>
                <div style={{ color:C.textLL, fontSize:11, marginTop:2 }}>10 pts per guest per visit</div>
              </div>
            </div>
          </Card>

          {/* Guest loyalty list */}
          <Card style={{ padding:20, marginBottom:16 }}>
            <div style={{ color:C.gold, fontSize:10, letterSpacing:2, fontWeight:700, marginBottom:14 }}>GUEST LEADERBOARD</div>
            {loyalty.length===0
              ? <div style={{ color:C.textLL, fontSize:13 }}>No loyalty members yet. Points are awarded automatically on each booking.</div>
              : loyalty.map((g,i)=>{
                  const tierColor = g.tier==="Gold"?C.gold:g.tier==="Silver"?"#8a9ab8":"#cd7f32";
                  return (
                    <div key={g.id} style={{ display:"flex", alignItems:"center", gap:12, padding:"10px 0", borderBottom:`1px solid ${C.border}` }}>
                      <div style={{ width:28, height:28, borderRadius:"50%", background:C.bgSoft, display:"flex", alignItems:"center", justifyContent:"center", fontWeight:700, color:C.gold, fontSize:13 }}>#{i+1}</div>
                      <div style={{ flex:1 }}>
                        <div style={{ fontWeight:700, color:C.navy, fontSize:13 }}>{g.guest_name}</div>
                        <div style={{ color:C.textLL, fontSize:11 }}>{g.guest_email} · {g.total_visits} visit{g.total_visits!==1?"s":""}</div>
                      </div>
                      <Pill label={`${g.tier}`} color={tierColor}/>
                      <div style={{ textAlign:"right" }}>
                        <div style={{ fontFamily:"'Playfair Display',serif", fontWeight:700, fontSize:18, color:C.gold }}>{g.points}</div>
                        <div style={{ fontSize:10, color:C.textLL }}>points</div>
                      </div>
                      <Btn size="sm" onClick={()=>{ setRedeemModal(g); setRedeemPts(50); }}>Redeem</Btn>
                    </div>
                  );
                })
            }
          </Card>

          {/* Recent transactions */}
          <Card style={{ padding:20 }}>
            <div style={{ color:C.gold, fontSize:10, letterSpacing:2, fontWeight:700, marginBottom:14 }}>RECENT TRANSACTIONS</div>
            {loyaltyTx.length===0
              ? <div style={{ color:C.textLL, fontSize:13 }}>No transactions yet.</div>
              : loyaltyTx.slice(0,15).map((t,i)=>(
                  <div key={i} style={{ display:"flex", alignItems:"center", gap:10, padding:"8px 0", borderBottom:`1px solid ${C.border}` }}>
                    <span style={{ fontSize:16 }}>{t.type==="earn"?"⭐":"🎁"}</span>
                    <div style={{ flex:1 }}>
                      <div style={{ fontSize:13, fontWeight:600, color:C.navy }}>{t.guest_email}</div>
                      <div style={{ fontSize:11, color:C.textLL }}>{t.reason}</div>
                    </div>
                    <div style={{ fontWeight:700, color:t.type==="earn"?C.green:C.red, fontSize:14 }}>
                      {t.type==="earn"?"+":""}{t.points} pts
                    </div>
                  </div>
                ))
            }
          </Card>

          {/* Redeem modal */}
          {redeemModal && (
            <div style={{ position:"fixed", inset:0, background:"rgba(0,0,0,0.5)", display:"flex", alignItems:"center", justifyContent:"center", zIndex:100 }}>
              <Card style={{ padding:28, width:360, maxWidth:"90vw" }}>
                <div style={{ fontFamily:"'Playfair Display',serif", fontSize:18, fontWeight:700, color:C.navy, marginBottom:4 }}>Redeem Points</div>
                <div style={{ color:C.textLL, fontSize:13, marginBottom:16 }}>{redeemModal.guest_name} · <strong style={{ color:C.gold }}>{redeemModal.points} pts available</strong></div>
                <label style={lbl}>Points to Redeem</label>
                <input type="number" style={{...inp, marginBottom:16}} min="10" max={redeemModal.points} step="10" value={redeemPts} onChange={e=>setRedeemPts(+e.target.value)}/>
                <div style={{ background:C.bgSoft, borderRadius:8, padding:"10px 14px", marginBottom:16, fontSize:13, color:C.textL }}>
                  💡 {redeemPts} points ≈ <strong>KES {redeemPts * 0.5}</strong> discount
                </div>
                <div style={{ display:"flex", gap:10 }}>
                  <Btn style={{ flex:1 }} onClick={redeemPoints}>Confirm Redeem</Btn>
                  <Btn style={{ flex:1, background:C.bgSoft, color:C.textL, boxShadow:"none", border:`1px solid ${C.border}` }} onClick={()=>setRedeemModal(null)}>Cancel</Btn>
                </div>
              </Card>
            </div>
          )}
        </div>
      )}

      {activeTab==="newbook" && (
          <div style={{ maxWidth:580, margin:"0 auto" }}>
            {formDone ? (
              <Card style={{ padding:52, textAlign:"center" }}>
                <div style={{ fontSize:60, marginBottom:16 }}>✅</div>
                <div style={{ fontFamily:"'Playfair Display',serif", color:C.navy, fontSize:24, fontWeight:700, marginBottom:8 }}>Booking Confirmed!</div>
                <div style={{ color:C.textL, fontSize:14, marginBottom:6 }}>Confirmation email sent to <strong>{form.email}</strong></div>
                {form.occasion!=="None" && <div style={{ color:C.goldD, fontSize:13, marginBottom:22 }}>🎉 {form.occasion} upsell email queued</div>}
                <Btn size="lg" onClick={()=>{ setFormDone(false); setForm({name:"",phone:"",email:"",date:"",time:"",guests:"2",occasion:"None"}); setTab("bookings"); }}>
                  View All Bookings →
                </Btn>
              </Card>
            ) : (
              <Card style={{ padding:32 }}>
                <div style={{ marginBottom:24 }}>
                  <div style={{ color:C.gold, fontSize:10, letterSpacing:2.5, fontWeight:700 }}>NEW RESERVATION</div>
                  <div style={{ fontFamily:"'Playfair Display',serif", fontSize:22, fontWeight:700, color:C.navy, marginTop:2 }}>Reserve a Table</div>
                  <div style={{ color:C.textLL, fontSize:12, marginTop:4 }}>Guest auto-added to email list · Automations triggered instantly</div>
                </div>

                <div style={{ display:"grid", gridTemplateColumns:"1fr 1fr", gap:14 }}>
                  <div style={{ gridColumn:"1/-1" }}>
                    <label style={lbl}>Full Name *</label>
                    <input style={inp} placeholder="Guest full name" value={form.name} onChange={e=>setF("name",e.target.value)} />
                  </div>
                  <div>
                    <label style={lbl}>WhatsApp Number *</label>
                    <input style={inp} placeholder="0712 345 678" value={form.phone} onChange={e=>setF("phone",e.target.value)} />
                  </div>
                  <div>
                    <label style={lbl}>Email</label>
                    <input style={inp} placeholder="email@example.com" value={form.email} onChange={e=>setF("email",e.target.value)} />
                  </div>
                  <div>
                    <label style={lbl}>Date *</label>
                    <input type="date" style={inp} value={form.date} onChange={e=>setF("date",e.target.value)} />
                  </div>
                  <div>
                    <label style={lbl}>Time *</label>
                    <select style={inp} value={form.time} onChange={e=>setF("time",e.target.value)}>
                      <option value="">Select time</option>
                      {["12:00","12:30","13:00","13:30","14:00","18:00","18:30","19:00","19:30","20:00","20:30","21:00"].map(t=><option key={t}>{t}</option>)}
                    </select>
                  </div>
                  <div>
                    <label style={lbl}>Number of Guests *</label>
                    <select style={inp} value={form.guests} onChange={e=>setF("guests",e.target.value)}>
                      {[1,2,3,4,5,6,7,8,10,12].map(n=><option key={n} value={n}>{n} guest{n>1?"s":""}</option>)}
                    </select>
                  </div>
                  <div>
                    <label style={lbl}>Occasion</label>
                    <select style={inp} value={form.occasion} onChange={e=>setF("occasion",e.target.value)}>
                      {["None","Birthday","Anniversary","Business Dinner","Date Night","Family Gathering","Other"].map(o=><option key={o}>{o}</option>)}
                    </select>
                  </div>
                </div>

                {/* Automation preview */}
                <div style={{ marginTop:18, background:C.bgSoft, borderRadius:10, padding:"14px 16px", border:`1px solid ${C.border}` }}>
                  <div style={{ color:C.gold, fontSize:10, letterSpacing:2, fontWeight:700, marginBottom:10 }}>AUTOMATIONS THAT WILL TRIGGER</div>
                  {[
                    {icon:"⚡",label:"Instant Confirmation",  desc:"Email sent immediately",           fire:true},
                    {icon:"🔔",label:"24-Hour Reminder",      desc:"Sent the day before",               fire:true},
                    {icon:"📧",label:"Added to Email List",   desc:"Will receive future campaigns",     fire:!!form.email},
                    {icon:"🎉",label:"Occasion Upsell",       desc:`${form.occasion} package queued`,   fire:form.occasion!=="None"},
                  ].map((a,i)=>(
                    <div key={i} style={{ display:"flex", gap:10, alignItems:"center", padding:"7px 0", borderBottom:i<3?`1px solid ${C.border}`:"none" }}>
                      <span style={{ fontSize:15 }}>{a.icon}</span>
                      <div style={{ flex:1 }}>
                        <span style={{ color:C.text, fontSize:12, fontWeight:600 }}>{a.label}</span>
                        <span style={{ color:C.textLL, fontSize:11, marginLeft:8 }}>{a.desc}</span>
                      </div>
                      <Pill label={a.fire?"Will Fire":"Skip"} color={a.fire?C.green:C.textLL} />
                    </div>
                  ))}
                </div>

                <Btn size="lg" style={{ marginTop:20, width:"100%" }} onClick={submitBooking}>
                  Confirm & Trigger Automations →
                </Btn>
              </Card>
            )}
          </div>
        )}
      </div>

      <BookingModal booking={selectedBooking} onClose={()=>setSelectedBooking(null)} onTrigger={triggerAuto} onDelete={deleteBooking} user={user} />
      <CampaignModal campaign={selectedCampaign} subscribers={subscribers} onClose={()=>setSelectedCampaign(null)} onSend={sendCampaign} />
    </div>
  );
}
