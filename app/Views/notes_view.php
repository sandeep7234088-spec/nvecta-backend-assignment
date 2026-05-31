<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nvecta — Notes</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#07080b;
  --bg2:#0c0e13;
  --panel:#0f1117;
  --panel2:#131620;
  --panel3:#181b24;
  --panel4:#1d2130;
  --panel5:#222739;
  --line:#ffffff08;
  --line2:#ffffff0e;
  --line3:#ffffff18;
  --line4:#ffffff26;
  --tx:#eef0f5;
  --tx2:#8d94a6;
  --tx3:#555d72;
  --tx4:#353c4e;
  --ink:#7c5af0;
  --ink2:#9674f5;
  --ink3:#b39af8;
  --ink-fill:#7c5af010;
  --ink-stroke:#7c5af028;
  --jade:#00c9a7;
  --jade-fill:#00c9a710;
  --sky:#3b9eff;
  --sky-fill:#3b9eff10;
  --flame:#ff6b35;
  --flame-fill:#ff6b3510;
  --rose:#f43f5e;
  --rose-fill:#f43f5e10;
  --amber:#f59e0b;
  --amber-fill:#f59e0b10;
  --r3:3px;--r6:6px;--r8:8px;--r10:10px;--r12:12px;--r14:14px;--r16:16px;--r20:20px;--r24:24px;--r32:32px;
  --sb:248px;
  --bar:52px;
  --ease:cubic-bezier(0.4,0,0.2,1);
  --spring:cubic-bezier(0.34,1.56,0.64,1);
}

html{height:100%;scroll-behavior:smooth}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--tx);min-height:100vh;font-size:14px;line-height:1.5;-webkit-font-smoothing:antialiased;overflow-x:hidden}

::-webkit-scrollbar{width:3px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:var(--panel4);border-radius:99px}

/* ── LAYOUT ── */
.layout{display:flex;min-height:100vh}

/* ── SIDEBAR ── */
.sidebar{
  width:var(--sb);min-width:var(--sb);
  background:var(--panel);
  border-right:1px solid var(--line2);
  display:flex;flex-direction:column;
  position:fixed;left:0;top:0;bottom:0;z-index:200;
  overflow:hidden;
}

.sb-brand{
  height:var(--bar);display:flex;align-items:center;
  padding:0 14px;border-bottom:1px solid var(--line);
  gap:10px;flex-shrink:0;
}
.brand-icon{
  width:26px;height:26px;border-radius:var(--r8);
  background:linear-gradient(140deg,var(--ink) 0%,var(--sky) 100%);
  display:flex;align-items:center;justify-content:center;
  flex-shrink:0;font-size:12px;color:#fff;
  box-shadow:0 0 0 1px rgba(124,90,240,0.4);
}
.brand-name{font-size:14px;font-weight:600;letter-spacing:-0.3px;color:var(--tx)}
.brand-pill{
  margin-left:auto;font-size:9px;font-weight:600;letter-spacing:1.8px;
  text-transform:uppercase;color:var(--ink3);
  background:var(--ink-fill);border:1px solid var(--ink-stroke);
  padding:2px 7px;border-radius:99px;
}

.sb-nav{flex:1;padding:10px 8px;overflow-y:auto;display:flex;flex-direction:column;gap:24px}
.nav-group-label{
  font-size:9px;font-weight:600;letter-spacing:2px;text-transform:uppercase;
  color:var(--tx4);padding:0 8px;margin-bottom:3px;
}
.nav-group{display:flex;flex-direction:column;gap:1px}
.nav-link{
  display:flex;align-items:center;gap:10px;
  padding:7px 8px;border-radius:var(--r8);
  font-size:13px;font-weight:400;color:var(--tx3);cursor:pointer;
  transition:all 0.15s var(--ease);border:1px solid transparent;
  text-decoration:none;position:relative;
}
.nav-link:hover{background:var(--panel3);color:var(--tx2);border-color:var(--line)}
.nav-link.active{background:var(--panel3);color:var(--tx);border-color:var(--line2);font-weight:500}
.nav-link.active i{color:var(--ink2)}
.nav-link i{font-size:16px;flex-shrink:0}
.nav-pill{margin-left:auto;font-size:10px;font-weight:500;background:var(--panel4);color:var(--tx3);padding:1px 7px;border-radius:99px}
.nav-dot{margin-left:auto;width:5px;height:5px;background:var(--ink);border-radius:50%}

.sb-footer{padding:8px;border-top:1px solid var(--line);flex-shrink:0}
.user-row{
  display:flex;align-items:center;gap:9px;
  padding:8px;border-radius:var(--r10);
  cursor:pointer;transition:background 0.15s;
}
.user-row:hover{background:var(--panel3)}
.ava{
  width:28px;height:28px;border-radius:50%;flex-shrink:0;
  background:linear-gradient(140deg,var(--ink),var(--sky));
  display:flex;align-items:center;justify-content:center;
  font-size:10px;font-weight:600;color:#fff;
}
.u-name{font-size:12.5px;font-weight:500;color:var(--tx)}
.u-sub{font-size:11px;color:var(--tx4)}
.u-dots{margin-left:auto;font-size:15px;color:var(--tx4)}

/* ── MAIN ── */
.main{margin-left:var(--sb);flex:1;display:flex;flex-direction:column;min-height:100vh;background:var(--bg2)}

/* ── TOPBAR ── */
.topbar{
  height:var(--bar);display:flex;align-items:center;justify-content:space-between;
  padding:0 24px;
  background:rgba(7,8,11,0.7);
  backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);
  border-bottom:1px solid var(--line2);
  position:sticky;top:0;z-index:100;
  gap:16px;
}
.crumb{display:flex;align-items:center;gap:6px;font-size:12.5px;color:var(--tx3)}
.crumb i{font-size:13px}
.crumb-sep{color:var(--tx4);font-size:11px}
.crumb-cur{color:var(--tx2);font-weight:500}
.tb-right{display:flex;align-items:center;gap:6px}
.tb-btn{
  display:flex;align-items:center;gap:6px;
  background:transparent;border:1px solid var(--line3);
  color:var(--tx3);padding:5px 11px;border-radius:var(--r8);
  font-size:12px;font-family:'DM Sans',sans-serif;cursor:pointer;
  transition:all 0.15s;white-space:nowrap;letter-spacing:0.1px;
}
.tb-btn:hover{background:var(--panel3);color:var(--tx2);border-color:var(--line4)}
.tb-btn i{font-size:14px}
.tb-icon{
  width:30px;height:30px;display:flex;align-items:center;justify-content:center;
  background:transparent;border:1px solid var(--line3);border-radius:var(--r8);
  color:var(--tx3);cursor:pointer;font-size:15px;transition:all 0.15s;
}
.tb-icon:hover{background:var(--panel3);color:var(--tx2)}
.tb-sep{width:1px;height:18px;background:var(--line3);margin:0 2px}
.btn-new{
  display:flex;align-items:center;gap:6px;
  background:var(--ink);border:1px solid rgba(124,90,240,0.4);
  color:#fff;padding:6px 14px;border-radius:var(--r8);
  font-size:12px;font-weight:500;font-family:'DM Sans',sans-serif;
  cursor:pointer;transition:all 0.15s;letter-spacing:0.1px;
}
.btn-new:hover{background:var(--ink2);box-shadow:0 0 20px rgba(124,90,240,0.25)}
.btn-new i{font-size:14px}

/* ── CONTENT ── */
.content{flex:1;padding:28px 28px 48px}

/* ── PAGE HEAD ── */
.ph{margin-bottom:28px}
.ph-tag{
  display:inline-flex;align-items:center;gap:6px;
  font-size:10px;font-weight:600;letter-spacing:2px;text-transform:uppercase;
  color:var(--ink3);margin-bottom:10px;
}
.ph-tag::before{content:'';width:14px;height:1px;background:var(--ink2);border-radius:99px}
.ph-title{font-size:24px;font-weight:700;color:var(--tx);letter-spacing:-0.6px;line-height:1.2;margin-bottom:5px}
.ph-desc{font-size:13px;color:var(--tx3);line-height:1.6}

/* ── STATS STRIP ── */
.stats-strip{
  display:grid;grid-template-columns:repeat(4,1fr);
  gap:12px;margin-bottom:24px;
}
.stat{
  background:var(--panel);
  border:1px solid var(--line2);
  border-radius:var(--r14);
  padding:16px 18px;
  position:relative;overflow:hidden;
  transition:all 0.2s var(--ease);
}
.stat:hover{border-color:var(--line4);transform:translateY(-1px)}
.stat-accent{position:absolute;top:0;left:0;right:0;height:2px;border-radius:var(--r14) var(--r14) 0 0}
.stat-accent.purple{background:linear-gradient(90deg,var(--ink),transparent)}
.stat-accent.sky{background:linear-gradient(90deg,var(--sky),transparent)}
.stat-accent.jade{background:linear-gradient(90deg,var(--jade),transparent)}
.stat-accent.amber{background:linear-gradient(90deg,var(--amber),transparent)}
.stat-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
.stat-icon{
  width:30px;height:30px;border-radius:var(--r8);
  display:flex;align-items:center;justify-content:center;font-size:14px;
}
.stat-icon.purple{background:var(--ink-fill);color:var(--ink3)}
.stat-icon.sky{background:var(--sky-fill);color:var(--sky)}
.stat-icon.jade{background:var(--jade-fill);color:var(--jade)}
.stat-icon.amber{background:var(--amber-fill);color:var(--amber)}
.stat-badge{
  font-size:10.5px;font-weight:500;display:flex;align-items:center;gap:3px;
  padding:2px 7px;border-radius:99px;
}
.stat-badge.up{background:var(--jade-fill);color:var(--jade)}
.stat-badge.neu{background:var(--panel3);color:var(--tx4)}
.stat-val{font-size:26px;font-weight:700;letter-spacing:-0.6px;color:var(--tx);font-family:'DM Mono',monospace;line-height:1;margin-bottom:3px}
.stat-lbl{font-size:11.5px;color:var(--tx3)}

/* ── SEARCH ── */
.search-wrap{
  display:flex;align-items:center;
  background:var(--panel);border:1px solid var(--line3);
  border-radius:var(--r12);
  transition:all 0.15s;
  margin-bottom:20px;
  overflow:hidden;
}
.search-wrap:focus-within{border-color:var(--ink);box-shadow:0 0 0 3px var(--ink-fill)}
.s-icon{padding:0 14px 0 16px;font-size:16px;color:var(--tx4);flex-shrink:0}
.s-input{
  flex:1;border:none;outline:none;background:transparent;
  padding:13px 0;font-size:13.5px;color:var(--tx);
  font-family:'DM Sans',sans-serif;
}
.s-input::placeholder{color:var(--tx4)}
.s-sep{width:1px;height:24px;background:var(--line3)}
.s-ai{
  display:flex;align-items:center;gap:5px;margin:0 12px;
  background:var(--ink-fill);border:1px solid var(--ink-stroke);
  color:var(--ink3);font-size:10px;font-weight:600;letter-spacing:0.5px;
  padding:3px 9px;border-radius:99px;white-space:nowrap;cursor:default;
}
.s-sep2{width:1px;height:24px;background:var(--line3)}
.s-go{
  display:flex;align-items:center;gap:6px;
  background:var(--ink);color:#fff;border:none;
  padding:0 18px;height:46px;
  font-size:12.5px;font-weight:500;font-family:'DM Sans',sans-serif;
  cursor:pointer;transition:background 0.15s;white-space:nowrap;flex-shrink:0;
}
.s-go:hover{background:var(--ink2)}
.s-go i{font-size:15px}
.s-reset{
  display:flex;align-items:center;gap:5px;
  background:transparent;color:var(--tx3);
  border:none;border-left:1px solid var(--line3);
  padding:0 14px;height:46px;
  font-size:12px;font-family:'DM Sans',sans-serif;
  cursor:pointer;transition:all 0.15s;flex-shrink:0;
}
.s-reset:hover{background:var(--panel3);color:var(--tx2)}

/* AI HINT */
.ai-hint{
  display:none;margin-bottom:16px;
  background:var(--ink-fill);border:1px solid var(--ink-stroke);
  border-radius:var(--r10);padding:10px 14px;
  font-size:12.5px;color:var(--ink3);align-items:center;gap:8px;
}
.ai-hint.show{display:flex}
.ai-hint i{font-size:15px;flex-shrink:0}

/* ── SECTION HEAD ── */
.sec-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
.sec-left{display:flex;align-items:center;gap:8px}
.sec-title{font-size:12.5px;font-weight:600;color:var(--tx2);letter-spacing:0.2px}
.sec-chip{font-size:10px;font-weight:500;background:var(--panel3);color:var(--tx3);padding:2px 8px;border-radius:99px;border:1px solid var(--line2)}
.sec-right{display:flex;gap:4px}

/* ── GRID ── */
.notes-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(288px,1fr));
  gap:12px;
  padding-bottom:40px;
}

/* ── NOTE CARD ── */
.note-card{
  background:var(--panel);
  border:1px solid var(--line2);
  border-radius:var(--r16);
  display:flex;flex-direction:column;
  cursor:default;overflow:hidden;
  transition:all 0.2s var(--ease);
  animation:rise 0.3s var(--ease) both;
  position:relative;
}
.note-card:hover{
  border-color:var(--line4);
  transform:translateY(-3px);
  box-shadow:0 24px 64px rgba(0,0,0,0.45);
}
@keyframes rise{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:none}}

.nc-stripe{height:2.5px;flex-shrink:0}
.nc-stripe.purple{background:linear-gradient(90deg,var(--ink),var(--ink3))}
.nc-stripe.sky{background:linear-gradient(90deg,var(--sky),#74bcff)}
.nc-stripe.jade{background:linear-gradient(90deg,#00a088,var(--jade))}
.nc-stripe.flame{background:linear-gradient(90deg,var(--flame),#ffaa76)}

.nc-body{padding:16px 16px 14px;flex:1}
.nc-head{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:10px;gap:8px}
.nc-num{
  font-family:'DM Mono',monospace;font-size:10px;font-weight:500;
  color:var(--tx4);letter-spacing:0.5px;padding-top:2px;
}
.nc-tag{font-size:10px;font-weight:600;padding:2px 8px;border-radius:99px}
.nc-tag.purple{background:var(--ink-fill);color:var(--ink3);border:1px solid var(--ink-stroke)}
.nc-tag.sky{background:var(--sky-fill);color:var(--sky);border:1px solid rgba(59,158,255,0.2)}
.nc-tag.jade{background:var(--jade-fill);color:var(--jade);border:1px solid rgba(0,201,167,0.2)}
.nc-tag.flame{background:var(--flame-fill);color:var(--flame);border:1px solid rgba(255,107,53,0.2)}
.nc-title{font-size:14.5px;font-weight:600;color:var(--tx);line-height:1.4;letter-spacing:-0.2px;margin-bottom:8px}
.nc-preview{font-size:12.5px;color:var(--tx3);line-height:1.7;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}

.nc-foot{
  padding:10px 16px 14px;
  border-top:1px solid var(--line);
  display:flex;align-items:center;justify-content:space-between;
}
.nc-date{display:flex;align-items:center;gap:5px;font-size:11px;color:var(--tx4)}
.nc-date i{font-size:12px}
.nc-actions{display:flex;gap:2px;opacity:0;transition:opacity 0.15s}
.note-card:hover .nc-actions{opacity:1}
.na{
  background:transparent;border:none;cursor:pointer;
  padding:5px 7px;border-radius:var(--r6);
  color:var(--tx3);font-size:14px;
  display:flex;align-items:center;transition:all 0.15s;
}
.na:hover{background:var(--panel3);color:var(--tx)}
.na.sparkle:hover{background:var(--ink-fill);color:var(--ink3)}
.na.danger:hover{background:var(--rose-fill);color:var(--rose)}

/* ── EMPTY ── */
.empty{
  grid-column:1/-1;display:flex;flex-direction:column;
  align-items:center;padding:80px 20px;text-align:center;
}
.empty-ico{
  width:52px;height:52px;border-radius:var(--r14);
  background:var(--panel3);border:1px solid var(--line2);
  display:flex;align-items:center;justify-content:center;
  font-size:22px;color:var(--tx3);margin-bottom:16px;
}
.empty-h{font-size:15px;font-weight:600;color:var(--tx2);margin-bottom:6px}
.empty-p{font-size:13px;color:var(--tx3);max-width:260px;line-height:1.6}

/* ── MODALS ── */
.overlay{
  display:none;position:fixed;inset:0;z-index:1000;
  background:rgba(0,0,0,0.75);
  backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
  align-items:center;justify-content:center;padding:20px;
}
.overlay.open{display:flex}
.modal{
  background:var(--panel);
  border:1px solid var(--line3);
  border-radius:var(--r24);
  width:100%;max-width:460px;
  animation:pop 0.22s var(--spring);
  position:relative;overflow:hidden;
}
@keyframes pop{from{opacity:0;transform:scale(0.94) translateY(10px)}to{opacity:1;transform:none}}

.modal-top-bar{height:3px;background:linear-gradient(90deg,var(--ink),var(--sky))}
.mh{padding:20px 22px 0;display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px}
.mh-left{display:flex;flex-direction:column;gap:2px}
.mh-tag{font-size:9px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--ink3)}
.mh-title{font-size:18px;font-weight:700;color:var(--tx);letter-spacing:-0.3px}
.m-close{
  width:26px;height:26px;border-radius:var(--r6);
  background:var(--panel3);border:1px solid var(--line2);
  display:flex;align-items:center;justify-content:center;
  cursor:pointer;color:var(--tx3);font-size:14px;transition:all 0.15s;flex-shrink:0;
}
.m-close:hover{background:var(--panel4);color:var(--tx)}
.mb{padding:0 22px}
.field{margin-bottom:14px}
.field label{
  display:block;font-size:10px;font-weight:600;letter-spacing:1.2px;
  text-transform:uppercase;color:var(--tx3);margin-bottom:6px;
}
.field input,.field textarea{
  width:100%;background:var(--panel2);
  border:1px solid var(--line3);border-radius:var(--r10);
  padding:10px 13px;font-size:13.5px;color:var(--tx);
  font-family:'DM Sans',sans-serif;outline:none;
  transition:all 0.15s;
}
.field input:focus,.field textarea:focus{border-color:var(--ink);box-shadow:0 0 0 3px var(--ink-fill)}
.field input::placeholder,.field textarea::placeholder{color:var(--tx4)}
.field textarea{resize:vertical;min-height:110px;line-height:1.65}
.mf{padding:18px 22px 22px;display:flex;gap:8px;justify-content:flex-end}
.btn-cancel{
  background:transparent;color:var(--tx2);
  border:1px solid var(--line3);
  padding:8px 18px;border-radius:var(--r8);
  font-size:12.5px;font-family:'DM Sans',sans-serif;cursor:pointer;transition:all 0.15s;
}
.btn-cancel:hover{background:var(--panel3);color:var(--tx)}
.btn-save{
  background:var(--ink);color:#fff;border:none;
  padding:8px 20px;border-radius:var(--r8);
  font-size:12.5px;font-weight:500;font-family:'DM Sans',sans-serif;
  cursor:pointer;display:flex;align-items:center;gap:6px;transition:all 0.15s;
}
.btn-save:hover{background:var(--ink2)}

/* Summary modal */
.sum-pill{
  display:inline-flex;align-items:center;gap:5px;
  background:var(--ink-fill);color:var(--ink3);
  border:1px solid var(--ink-stroke);
  font-size:9px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;
  padding:3px 9px;border-radius:99px;margin-bottom:10px;
}
.sum-note-title{font-size:15px;font-weight:600;color:var(--tx);margin-bottom:12px;letter-spacing:-0.2px;line-height:1.4}
.sum-body{
  background:var(--panel2);
  border:1px solid var(--line3);
  border-radius:0 var(--r10) var(--r10) 0;
  border-left:2px solid var(--ink);
  padding:14px 16px;
  font-size:13.5px;color:var(--tx2);line-height:1.8;
}
.loader{display:flex;flex-direction:column;align-items:center;justify-content:center;padding:24px;gap:10px;color:var(--tx3);font-size:12px}
.ring{width:20px;height:20px;border:1.5px solid var(--line3);border-top-color:var(--ink);border-radius:50%;animation:spin 0.7s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}

/* ── RESPONSIVE ── */
@media(max-width:900px){
  .sidebar{transform:translateX(-100%)}
  .main{margin-left:0}
  .stats-strip{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:580px){
  .content{padding:16px}
  .stats-strip{grid-template-columns:1fr 1fr}
  .topbar{padding:0 14px}
  .notes-grid{grid-template-columns:1fr}
  .s-ai{display:none}
}
</style>
</head>
<body>
<div class="layout">

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sb-brand">
    <div class="brand-icon"><i class="ti ti-notes" aria-hidden="true"></i></div>
    <span class="brand-name">Nvecta</span>
    <span class="brand-pill">Pro</span>
  </div>
  <nav class="sb-nav">
    <div>
      <div class="nav-group-label">Workspace</div>
      <div class="nav-group">
        <div class="nav-link active">
          <i class="ti ti-notes" aria-hidden="true"></i>
          Notes
          <span class="nav-pill" id="sidebarCount">—</span>
        </div>
      </div>
    </div>
  </nav>
  <div class="sb-footer">
    <div class="user-row">
      <div class="ava">SK</div>
      <div>
        <div class="u-name">Sarthak K.</div>
        <div class="u-sub">Pro workspace</div>
      </div>
      <i class="ti ti-dots u-dots" aria-hidden="true"></i>
    </div>
  </div>
</aside>

<!-- MAIN -->
<div class="main">
  <header class="topbar">
    <div class="crumb">
      <i class="ti ti-home" aria-hidden="true"></i>
      <span class="crumb-sep">/</span>
      <span class="crumb-cur">Notes</span>
    </div>
    <div class="tb-right">
      <button class="btn-new" onclick="openCreate()"><i class="ti ti-plus" aria-hidden="true"></i> New note</button>
    </div>
  </header>

  <div class="content">
    <div class="ph">
      <div class="ph-tag">AI Workspace</div>
      <h1 class="ph-title">Your notes</h1>
      <p class="ph-desc">Capture ideas, build knowledge — let AI do the rest.</p>
    </div>

    <!-- STATS -->
    <div class="stats-strip">
      <div class="stat">
        <div class="stat-accent purple"></div>
        <div class="stat-top">
          <div class="stat-icon purple"><i class="ti ti-notes" aria-hidden="true"></i></div>
          <span class="stat-badge neu" id="trendTotal"><i class="ti ti-minus"></i> —</span>
        </div>
        <div class="stat-val" id="statTotal">—</div>
        <div class="stat-lbl">Total notes</div>
      </div>
      <div class="stat">
        <div class="stat-accent sky"></div>
        <div class="stat-top">
          <div class="stat-icon sky"><i class="ti ti-calendar-week" aria-hidden="true"></i></div>
          <span class="stat-badge up" id="trendWeek"><i class="ti ti-trending-up"></i> —</span>
        </div>
        <div class="stat-val" id="statWeek">—</div>
        <div class="stat-lbl">This week</div>
      </div>
      <div class="stat">
        <div class="stat-accent jade"></div>
        <div class="stat-top">
          <div class="stat-icon jade"><i class="ti ti-sparkles" aria-hidden="true"></i></div>
          <span class="stat-badge up"><i class="ti ti-trending-up"></i></span>
        </div>
        <div class="stat-val" id="statSummaries">0</div>
        <div class="stat-lbl">AI summaries</div>
      </div>
      <div class="stat">
        <div class="stat-accent amber"></div>
        <div class="stat-top">
          <div class="stat-icon amber"><i class="ti ti-search" aria-hidden="true"></i></div>
          <span class="stat-badge neu"><i class="ti ti-minus"></i></span>
        </div>
        <div class="stat-val" id="statSearch">—</div>
        <div class="stat-lbl">Search results</div>
      </div>
    </div>

    <!-- SEARCH -->
    <div class="search-wrap">
      <i class="ti ti-search s-icon" aria-hidden="true"></i>
      <input class="s-input" type="text" id="searchInput" placeholder="Search notes or ask AI anything…">
      <div class="s-sep"></div>
      <div class="s-ai"><i class="ti ti-sparkles" aria-hidden="true"></i> AI Search</div>
      <div class="s-sep2"></div>
      <button class="s-go" onclick="performSearch()"><i class="ti ti-arrow-right" aria-hidden="true"></i> Search</button>
      <button class="s-reset" onclick="loadNotes()" title="Reset"><i class="ti ti-refresh" aria-hidden="true"></i></button>
    </div>

    <div class="ai-hint" id="aiHint">
      <i class="ti ti-sparkles" aria-hidden="true"></i>
      <span id="aiHintText"></span>
    </div>

    <div class="sec-head">
      <div class="sec-left">
        <span class="sec-title" id="sectionLabel">All notes</span>
        <span class="sec-chip" id="notesCount">0</span>
      </div>
    </div>

    <div class="notes-grid" id="notesGrid"></div>
  </div>
</div>
</div>

<!-- NOTE MODAL -->
<div class="overlay" id="noteModal">
  <div class="modal">
    <div class="modal-top-bar"></div>
    <div class="mh">
      <div class="mh-left">
        <span class="mh-tag" id="modalBadge">Create</span>
        <span class="mh-title" id="modalHeading">New note</span>
      </div>
      <button class="m-close" onclick="closeNoteModal()"><i class="ti ti-x" aria-hidden="true"></i></button>
    </div>
    <input type="hidden" id="noteId">
    <div class="mb">
      <div class="field"><label>Title</label><input type="text" id="noteTitle" placeholder="Give your note a title…"></div>
      <div class="field"><label>Content</label><textarea id="noteContent" placeholder="Start writing your thoughts…"></textarea></div>
    </div>
    <div class="mf">
      <button class="btn-cancel" onclick="closeNoteModal()">Cancel</button>
      <button class="btn-save" onclick="saveNote()"><i class="ti ti-device-floppy" aria-hidden="true"></i> Save note</button>
    </div>
  </div>
</div>

<!-- SUMMARY MODAL -->
<div class="overlay" id="summaryModal">
  <div class="modal">
    <div class="modal-top-bar"></div>
    <div class="mh">
      <div class="mh-left">
        <span class="mh-tag">AI Generated</span>
        <span class="mh-title">Summary</span>
      </div>
      <button class="m-close" onclick="closeSummary()"><i class="ti ti-x" aria-hidden="true"></i></button>
    </div>
    <div class="mb">
      <div class="sum-pill"><i class="ti ti-sparkles" aria-hidden="true"></i> Powered by AI</div>
      <div class="sum-note-title" id="sumNoteTitle"></div>
      <div class="sum-body" id="sumBody"><div class="loader"><div class="ring"></div>Generating summary…</div></div>
    </div>
    <div class="mf">
      <button class="btn-cancel" onclick="closeSummary()">Close</button>
    </div>
  </div>
</div>

<script>
const baseUrl='<?= base_url() ?>index.php/api/';
let summaryCount=0,allNotes=[];
const stripe=['purple','sky','jade','flame'];
const tags=['Note','Idea','Journal','Draft'];

function esc(s){return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');}
function fmtDate(d){if(!d)return '';const dt=new Date(d);if(isNaN(dt))return d;return dt.toLocaleDateString('en-IN',{day:'numeric',month:'short',year:'numeric'});}

function updateStats(notes,sc){
  allNotes=notes||allNotes;
  const t=allNotes.length;
  document.getElementById('statTotal').textContent=t||'0';
  document.getElementById('sidebarCount').textContent=t||'0';
  document.getElementById('notesCount').textContent=t||'0';
  const wk=new Date(Date.now()-7*86400000);
  document.getElementById('statWeek').textContent=allNotes.filter(n=>n.created_at&&new Date(n.created_at)>wk).length||'0';
  document.getElementById('statSummaries').textContent=summaryCount;
  document.getElementById('statSearch').textContent=sc!==undefined?sc:'—';
}

function renderNotes(notes){
  const g=document.getElementById('notesGrid');
  g.innerHTML='';
  if(!notes||!notes.length){
    g.innerHTML=`<div class="empty"><div class="empty-ico"><i class="ti ti-notes"></i></div><div class="empty-h">No notes yet</div><p class="empty-p">Create your first note to get started. Your ideas deserve a home.</p></div>`;
    document.getElementById('notesCount').textContent='0';
    return;
  }
  document.getElementById('notesCount').textContent=notes.length;
  notes.forEach((n,i)=>{
    const preview=esc((n.content||'').substring(0,155))+((n.content||'').length>155?'…':'');
    const num=String(i+1).padStart(2,'0');
    const c=stripe[i%stripe.length];
    const tag=tags[i%tags.length];
    g.innerHTML+=`<div class="note-card" style="animation-delay:${i*0.04}s">
      <div class="nc-stripe ${c}"></div>
      <div class="nc-body">
        <div class="nc-head">
          <span class="nc-num">#${num}</span>
          <span class="nc-tag ${c}">${tag}</span>
        </div>
        <h3 class="nc-title">${esc(n.title)}</h3>
        <p class="nc-preview">${preview}</p>
      </div>
      <div class="nc-foot">
        <div class="nc-date"><i class="ti ti-clock"></i>${fmtDate(n.created_at||n.date||'')}</div>
        <div class="nc-actions">
          <button class="na sparkle" title="AI Summary" onclick="viewSummary(${n.id})"><i class="ti ti-sparkles"></i></button>
          <button class="na" title="Edit" onclick="editNote(${n.id})"><i class="ti ti-edit"></i></button>
          <button class="na danger" title="Delete" onclick="deleteNote(${n.id})"><i class="ti ti-trash"></i></button>
        </div>
      </div>
    </div>`;
  });
}

function loadNotes(){
  document.getElementById('aiHint').classList.remove('show');
  document.getElementById('searchInput').value='';
  document.getElementById('sectionLabel').textContent='All notes';
  fetch(baseUrl+'notes').then(r=>r.json()).then(d=>{renderNotes(d.notes);updateStats(d.notes||[]);}).catch(console.error);
}

function openCreate(){
  document.getElementById('noteId').value='';
  document.getElementById('noteTitle').value='';
  document.getElementById('noteContent').value='';
  document.getElementById('modalBadge').textContent='Create';
  document.getElementById('modalHeading').textContent='New note';
  document.getElementById('noteModal').classList.add('open');
  setTimeout(()=>document.getElementById('noteTitle').focus(),130);
}

function editNote(id){
  const n=allNotes.find(x=>x.id==id);if(!n)return;
  document.getElementById('noteId').value=n.id;
  document.getElementById('noteTitle').value=n.title;
  document.getElementById('noteContent').value=n.content;
  document.getElementById('modalBadge').textContent='Edit';
  document.getElementById('modalHeading').textContent='Edit note';
  document.getElementById('noteModal').classList.add('open');
  setTimeout(()=>document.getElementById('noteTitle').focus(),130);
}

function closeNoteModal(){document.getElementById('noteModal').classList.remove('open');}

function saveNote(){
  const id=document.getElementById('noteId').value;
  const title=document.getElementById('noteTitle').value.trim();
  const content=document.getElementById('noteContent').value.trim();
  if(!title||!content){alert('Title and content are required.');return;}
  const url=id?baseUrl+'notes/'+id:baseUrl+'notes';
  const method=id?'PUT':'POST';
  fetch(url,{method,headers:{'Content-Type':'application/json'},body:JSON.stringify({title,content})})
    .then(r=>r.json()).then(()=>{closeNoteModal();loadNotes();}).catch(console.error);
}

function deleteNote(id){
  if(!confirm('Delete this note permanently?'))return;
  fetch(baseUrl+'notes/'+id,{method:'DELETE'}).then(r=>r.json()).then(()=>loadNotes()).catch(console.error);
}

function viewSummary(id){
  const note=allNotes.find(n=>n.id==id)||{title:''};
  document.getElementById('sumNoteTitle').textContent=note.title||'Note';
  document.getElementById('sumBody').innerHTML='<div class="loader"><div class="ring"></div>Generating summary…</div>';
  document.getElementById('summaryModal').classList.add('open');
  fetch(baseUrl+'notes/'+id+'/summary',{method:'POST'})
    .then(r=>r.json())
    .then(d=>{
      summaryCount++;updateStats();
      document.getElementById('sumBody').innerHTML=d.summary?`<p>${esc(d.summary)}</p>`:'<p style="color:var(--rose)">Could not generate summary.</p>';
    })
    .catch(()=>{document.getElementById('sumBody').innerHTML='<p style="color:var(--rose)">Error occurred.</p>';});
}

function closeSummary(){document.getElementById('summaryModal').classList.remove('open');}

function performSearch(){
  const q=document.getElementById('searchInput').value.trim();if(!q)return;
  fetch(baseUrl+'search?q='+encodeURIComponent(q))
    .then(r=>r.json())
    .then(d=>{
      const results=d.data||[];
      document.getElementById('sectionLabel').textContent='Search results';
      const hint=document.getElementById('aiHint');
      hint.classList.add('show');
      document.getElementById('aiHintText').textContent='AI expanded keywords: '+(d.ai_words||'—');
      renderNotes(results);updateStats(undefined,results.length);
    }).catch(console.error);
}

document.getElementById('searchInput').addEventListener('keydown',e=>{if(e.key==='Enter')performSearch();});
document.getElementById('noteModal').addEventListener('click',function(e){if(e.target===this)closeNoteModal();});
document.getElementById('summaryModal').addEventListener('click',function(e){if(e.target===this)closeSummary();});

loadNotes();
</script>
</body>
</html>