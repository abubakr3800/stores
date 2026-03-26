<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>StoreOS — Inventory Management</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root {
  --bg:#070b12;--surf:#0d1320;--card:#111827;--elev:#161f30;
  --bdr:rgba(255,255,255,0.06);--bdr2:rgba(255,255,255,0.11);
  --acc:#00d4aa;--acc-d:rgba(0,212,170,0.12);--acc-g:rgba(0,212,170,0.22);
  --bl:#3b82f6;--bl-d:rgba(59,130,246,0.12);
  --am:#f59e0b;--am-d:rgba(245,158,11,0.12);
  --rd:#ef4444;--rd-d:rgba(239,68,68,0.12);
  --pu:#8b5cf6;--pu-d:rgba(139,92,246,0.12);
  --t1:#f0f4ff;--t2:#8892a4;--t3:#4b5563;
  --sb-w:260px;--tb-h:62px;
  --fn:'Outfit',sans-serif;--fm:'Space Mono',monospace;
  --tr:0.2s cubic-bezier(0.4,0,0.2,1);--r:12px;--rs:8px;
}
[data-theme="light"] {
  --bg:#f1f4f9;--surf:#ffffff;--card:#ffffff;--elev:#f0f2f8;
  --bdr:rgba(0,0,0,0.07);--bdr2:rgba(0,0,0,0.13);
  --t1:#0f172a;--t2:#64748b;--t3:#94a3b8;
}
*,*::before,*::after{box-sizing:border-box;}
html,body{height:100%;}
body{font-family:var(--fn);background:var(--bg);color:var(--t1);margin:0;overflow:hidden;transition:background var(--tr),color var(--tr);}
::-webkit-scrollbar{width:5px;height:5px;}
::-webkit-scrollbar-track{background:transparent;}
::-webkit-scrollbar-thumb{background:var(--bdr2);border-radius:99px;}
.app{display:flex;height:100vh;overflow:hidden;}

/* SIDEBAR */
.sidebar{width:var(--sb-w);background:var(--surf);border-right:1px solid var(--bdr);display:flex;flex-direction:column;height:100vh;flex-shrink:0;position:relative;z-index:200;transition:background var(--tr),border-color var(--tr),transform var(--tr);}
.sidebar::after{content:'';position:absolute;top:0;left:0;width:2px;height:100%;background:linear-gradient(180deg,transparent,var(--acc),transparent);opacity:.5;pointer-events:none;}
.sb-brand{padding:18px 18px 14px;border-bottom:1px solid var(--bdr);display:flex;align-items:center;gap:11px;flex-shrink:0;}
.sb-logo{width:36px;height:36px;background:linear-gradient(135deg,var(--acc),var(--bl));border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:17px;color:#fff;flex-shrink:0;box-shadow:0 4px 14px var(--acc-g);}
.sb-title{font-size:15px;font-weight:700;letter-spacing:-.3px;line-height:1.1;}
.sb-sub{font-size:10px;color:var(--t3);font-family:var(--fm);}
.sb-nav{flex:1;overflow-y:auto;padding:8px 10px 10px;}
.sb-nav::-webkit-scrollbar{width:3px;}
.sb-nav::-webkit-scrollbar-thumb{background:var(--bdr2);border-radius:99px;}
.sb-sec-lbl{font-size:9px;font-weight:700;letter-spacing:1.4px;color:var(--t3);text-transform:uppercase;padding:10px 8px 4px;display:block;}
.nav-item{display:flex;align-items:center;gap:9px;padding:8px 10px;border-radius:var(--rs);cursor:pointer;text-decoration:none;color:var(--t2);font-size:13px;font-weight:500;transition:all var(--tr);margin-bottom:1px;position:relative;user-select:none;}
.nav-item:hover{color:var(--t1);background:var(--elev);}
.nav-item.active{color:var(--acc);background:var(--acc-d);}
.nav-item.active::after{content:'';position:absolute;right:0;top:22%;height:56%;width:3px;background:var(--acc);border-radius:3px 0 0 3px;}
.nav-item .ni{font-size:15px;width:20px;text-align:center;flex-shrink:0;}
.nav-badge{margin-left:auto;font-size:9px;font-weight:700;padding:2px 6px;border-radius:99px;background:var(--rd-d);color:var(--rd);font-family:var(--fm);}
.nav-badge.g{background:var(--acc-d);color:var(--acc);}
.sb-footer{padding:10px;border-top:1px solid var(--bdr);flex-shrink:0;}
.user-card{display:flex;align-items:center;gap:9px;padding:9px 11px;border-radius:var(--rs);background:var(--elev);cursor:pointer;transition:background var(--tr);}
.user-card:hover{background:var(--card);}
.avatar{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--bl),var(--pu));display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#fff;flex-shrink:0;}
.u-name{font-size:12px;font-weight:600;line-height:1.2;}
.u-role{font-size:10px;color:var(--t3);}

/* MAIN */
.main{flex:1;display:flex;flex-direction:column;overflow:hidden;min-width:0;}
.topbar{height:var(--tb-h);background:var(--surf);border-bottom:1px solid var(--bdr);display:flex;align-items:center;padding:0 24px;gap:14px;flex-shrink:0;transition:background var(--tr),border-color var(--tr);}
.pg-title{font-size:16px;font-weight:700;letter-spacing:-.2px;margin:0;}
.pg-sub{font-size:11px;color:var(--t3);margin:1px 0 0;}
.tb-right{margin-left:auto;display:flex;align-items:center;gap:8px;}
.search-wrap{display:flex;align-items:center;gap:7px;background:var(--elev);border:1px solid var(--bdr);border-radius:var(--rs);padding:0 12px;height:34px;width:200px;transition:all var(--tr);}
.search-wrap:focus-within{border-color:var(--acc);box-shadow:0 0 0 3px var(--acc-g);width:250px;}
.search-wrap i{color:var(--t3);font-size:13px;}
.search-wrap input{background:none;border:none;outline:none;color:var(--t1);font-family:var(--fn);font-size:12.5px;width:100%;}
.search-wrap input::placeholder{color:var(--t3);}
.tb-btn{width:34px;height:34px;background:var(--elev);border:1px solid var(--bdr);border-radius:var(--rs);display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--t2);font-size:15px;transition:all var(--tr);position:relative;}
.tb-btn:hover{color:var(--t1);border-color:var(--bdr2);background:var(--card);}
.notif-dot{width:7px;height:7px;border-radius:50%;background:var(--rd);position:absolute;top:5px;right:5px;border:1.5px solid var(--surf);}
.theme-btn{display:flex;align-items:center;gap:6px;background:var(--elev);border:1px solid var(--bdr);border-radius:var(--rs);padding:0 12px;height:34px;cursor:pointer;color:var(--t2);font-size:12px;font-family:var(--fn);font-weight:600;transition:all var(--tr);}
.theme-btn:hover{color:var(--t1);border-color:var(--bdr2);}

/* CONTENT */
.content{flex:1;overflow-y:auto;padding:24px;}
.content::-webkit-scrollbar{width:5px;}
.content::-webkit-scrollbar-thumb{background:var(--bdr2);border-radius:99px;}
.page{display:none;animation:pgIn .28s ease;}
.page.active{display:block;}
@keyframes pgIn{from{opacity:0;transform:translateY(8px);}to{opacity:1;transform:translateY(0);}}

/* KPI */
.kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;}
.kpi-card{background:var(--card);border:1px solid var(--bdr);border-radius:var(--r);padding:18px;position:relative;overflow:hidden;transition:all var(--tr);}
.kpi-card:hover{border-color:var(--bdr2);transform:translateY(-2px);box-shadow:0 8px 28px rgba(0,0,0,.25);}
.kpi-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;}
.kpi-card.ca::before{background:linear-gradient(90deg,transparent,var(--acc),transparent);}
.kpi-card.cb::before{background:linear-gradient(90deg,transparent,var(--bl),transparent);}
.kpi-card.cam::before{background:linear-gradient(90deg,transparent,var(--am),transparent);}
.kpi-card.cp::before{background:linear-gradient(90deg,transparent,var(--pu),transparent);}
.kpi-card.cr::before{background:linear-gradient(90deg,transparent,var(--rd),transparent);}
.kpi-glow{position:absolute;top:-20px;right:-20px;width:80px;height:80px;border-radius:50%;opacity:.07;filter:blur(18px);pointer-events:none;}
.ca .kpi-glow{background:var(--acc);}.cb .kpi-glow{background:var(--bl);}.cam .kpi-glow{background:var(--am);}.cp .kpi-glow{background:var(--pu);}.cr .kpi-glow{background:var(--rd);}
.kpi-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:17px;margin-bottom:12px;}
.ca .kpi-icon{background:var(--acc-d);color:var(--acc);}.cb .kpi-icon{background:var(--bl-d);color:var(--bl);}.cam .kpi-icon{background:var(--am-d);color:var(--am);}.cp .kpi-icon{background:var(--pu-d);color:var(--pu);}.cr .kpi-icon{background:var(--rd-d);color:var(--rd);}
.kpi-val{font-size:24px;font-weight:700;font-family:var(--fm);letter-spacing:-1px;line-height:1;}
.kpi-lbl{font-size:11.5px;color:var(--t2);margin-top:3px;}
.kpi-chg{font-size:10.5px;font-weight:700;margin-top:9px;display:flex;align-items:center;gap:3px;font-family:var(--fm);}
.kpi-chg.up{color:var(--acc);}.kpi-chg.down{color:var(--rd);}

/* CARD */
.c-card{background:var(--card);border:1px solid var(--bdr);border-radius:var(--r);overflow:hidden;transition:background var(--tr),border-color var(--tr);}
.c-card:hover{border-color:var(--bdr2);}
.c-card-h{padding:16px 18px 0;display:flex;align-items:center;justify-content:space-between;}
.c-card-t{font-size:13.5px;font-weight:600;}
.c-card-b{padding:16px 18px;}

/* CHART */
.chart-row-21{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px;}
.chart-row-12{display:grid;grid-template-columns:2fr 1fr;gap:14px;margin-bottom:20px;}
.chart-h{position:relative;height:210px;}

/* TABLE */
.tbl-wrap{overflow-x:auto;}
.dtable{width:100%;border-collapse:collapse;font-size:12.5px;}
.dtable thead th{padding:9px 13px;text-align:left;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--t3);border-bottom:1px solid var(--bdr);background:var(--surf);white-space:nowrap;}
.dtable tbody tr{border-bottom:1px solid var(--bdr);transition:background var(--tr);}
.dtable tbody tr:last-child{border-bottom:none;}
.dtable tbody tr:hover{background:var(--elev);}
.dtable td{padding:10px 13px;vertical-align:middle;}
.td-m{color:var(--t2);font-size:12px;}

/* PILLS */
.pill{display:inline-flex;align-items:center;padding:2px 9px;border-radius:99px;font-size:10.5px;font-weight:700;white-space:nowrap;}
.pill-s{background:rgba(0,212,170,.1);color:var(--acc);}.pill-i{background:var(--bl-d);color:var(--bl);}.pill-w{background:var(--am-d);color:var(--am);}.pill-d{background:var(--rd-d);color:var(--rd);}.pill-m{background:rgba(255,255,255,.05);color:var(--t3);}.pill-p{background:var(--pu-d);color:var(--pu);}

/* BUTTONS */
.btn-accent{background:var(--acc);color:#000;border:none;border-radius:var(--rs);padding:8px 16px;font-family:var(--fn);font-size:12.5px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:5px;transition:all var(--tr);}
.btn-accent:hover{background:#00e6b8;transform:translateY(-1px);box-shadow:0 4px 16px var(--acc-g);}
.btn-ghost{background:var(--elev);color:var(--t2);border:1px solid var(--bdr);border-radius:var(--rs);padding:7px 13px;font-family:var(--fn);font-size:12px;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:5px;transition:all var(--tr);}
.btn-ghost:hover{color:var(--t1);border-color:var(--bdr2);background:var(--card);}
.btn-sm{padding:4px 10px;font-size:11px;}

/* FORMS */
.form-dark{background:var(--elev);border:1px solid var(--bdr2);color:var(--t1);border-radius:var(--rs);font-family:var(--fn);font-size:12.5px;padding:8px 12px;width:100%;outline:none;transition:border-color var(--tr);}
.form-dark:focus{border-color:var(--acc);box-shadow:0 0 0 3px var(--acc-g);}
.form-dark::placeholder{color:var(--t3);}
select.form-dark option{background:var(--card);}
textarea.form-dark{resize:none;}
.form-lbl{font-size:11px;font-weight:600;color:var(--t2);margin-bottom:5px;display:block;}

/* SEC HEADER */
.sec-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;}
.sec-header h4{font-size:16px;font-weight:700;margin:0 0 2px;letter-spacing:-.2px;}
.sec-header p{font-size:11.5px;color:var(--t3);margin:0;}

/* PRODUCT GRID */
.prod-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(155px,1fr));gap:12px;}
.prod-card{background:var(--card);border:1px solid var(--bdr);border-radius:var(--r);padding:14px;cursor:pointer;transition:all var(--tr);animation:pgIn .35s ease both;}
.prod-card:hover{border-color:var(--acc);transform:translateY(-3px);box-shadow:0 8px 28px rgba(0,212,170,.1);}
.prod-img{aspect-ratio:1;background:var(--elev);border-radius:var(--rs);display:flex;align-items:center;justify-content:center;font-size:30px;margin-bottom:10px;}
.prod-sku{font-family:var(--fm);font-size:9.5px;color:var(--t3);letter-spacing:.4px;}
.prod-name{font-size:12.5px;font-weight:600;margin:3px 0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.prod-price{font-family:var(--fm);font-size:14px;font-weight:700;color:var(--acc);}
.stock-bar{width:100%;height:3px;background:var(--elev);border-radius:99px;overflow:hidden;margin-top:7px;}
.stock-fill{height:100%;border-radius:99px;transition:width .8s cubic-bezier(.4,0,.2,1);}

/* POS */
.pos-layout{display:grid;grid-template-columns:1fr 360px;gap:18px;height:calc(100vh - var(--tb-h) - 48px);}
.pos-left{overflow-y:auto;display:flex;flex-direction:column;gap:12px;}
.pos-left::-webkit-scrollbar{width:4px;}
.pos-right{background:var(--card);border:1px solid var(--bdr);border-radius:var(--r);display:flex;flex-direction:column;overflow:hidden;}
.pos-cart-header{padding:14px 16px;border-bottom:1px solid var(--bdr);display:flex;align-items:center;justify-content:space-between;font-size:13.5px;font-weight:600;flex-shrink:0;}
.cart-items{flex:1;overflow-y:auto;padding:10px;}
.cart-items::-webkit-scrollbar{width:3px;}
.cart-item{display:flex;align-items:center;gap:9px;padding:9px;border-radius:var(--rs);background:var(--elev);margin-bottom:7px;transition:background var(--tr);}
.cart-item:hover{background:var(--surf);}
.cart-ico{width:34px;height:34px;border-radius:7px;background:var(--card);display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;}
.cart-nm{font-size:12px;font-weight:600;}
.cart-pr{font-family:var(--fm);font-size:10.5px;color:var(--t2);}
.cart-qty{margin-left:auto;display:flex;align-items:center;gap:6px;}
.qty-btn{width:22px;height:22px;border-radius:50%;border:1px solid var(--bdr2);background:var(--card);color:var(--t1);display:flex;align-items:center;justify-content:center;font-size:14px;cursor:pointer;transition:all var(--tr);line-height:1;}
.qty-btn:hover{background:var(--acc);border-color:var(--acc);color:#000;}
.qty-num{font-family:var(--fm);font-size:12.5px;font-weight:700;min-width:20px;text-align:center;}
.pos-footer{border-top:1px solid var(--bdr);padding:14px 16px;flex-shrink:0;}
.tot-row{display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:5px;}
.tot-row.grand{font-size:17px;font-weight:700;padding-top:9px;margin-top:4px;border-top:1px solid var(--bdr);}
.grand-amt{font-family:var(--fm);color:var(--acc);}
.checkout-btn{width:100%;margin-top:12px;background:var(--acc);border:none;border-radius:var(--rs);padding:12px;font-family:var(--fn);font-size:14px;font-weight:700;color:#000;cursor:pointer;transition:all var(--tr);display:flex;align-items:center;justify-content:center;gap:7px;}
.checkout-btn:hover{background:#00e6b8;box-shadow:0 5px 20px var(--acc-g);transform:translateY(-1px);}
.cart-empty{text-align:center;padding:40px 20px;color:var(--t3);}
.cart-empty i{font-size:32px;display:block;margin-bottom:10px;}

/* TOASTS */
#toast-container{position:fixed;bottom:22px;right:22px;z-index:9999;display:flex;flex-direction:column;gap:8px;}
.toast-item{background:var(--elev);border:1px solid var(--bdr2);border-radius:var(--rs);padding:11px 15px;display:flex;align-items:center;gap:9px;font-size:12.5px;min-width:240px;box-shadow:0 8px 28px rgba(0,0,0,.35);animation:toastIn .25s ease;}
@keyframes toastIn{from{opacity:0;transform:translateX(16px);}to{opacity:1;transform:translateX(0);}}
.toast-item.success{border-left:3px solid var(--acc);}.toast-item.error{border-left:3px solid var(--rd);}.toast-item.info{border-left:3px solid var(--bl);}

/* MODAL */
.modal-dark .modal-content{background:var(--card);border:1px solid var(--bdr2);border-radius:var(--r);box-shadow:0 24px 60px rgba(0,0,0,.55);}
.modal-dark .modal-header{border-bottom:1px solid var(--bdr);padding:16px 20px;}
.modal-dark .modal-title{font-size:14.5px;font-weight:600;}
.modal-dark .modal-body{padding:20px;}
.modal-dark .modal-footer{border-top:1px solid var(--bdr);padding:12px 20px;}
.modal-dark .btn-close{filter:invert(1);opacity:.5;}
.modal-dark .btn-close:hover{opacity:1;}
.modal-backdrop.show{opacity:.65!important;}

/* MISC */
.mono{font-family:var(--fm);}
.stagger>*{animation:pgIn .35s ease both;}
.stagger>*:nth-child(1){animation-delay:.04s;}.stagger>*:nth-child(2){animation-delay:.08s;}.stagger>*:nth-child(3){animation-delay:.12s;}.stagger>*:nth-child(4){animation-delay:.16s;}

@media(max-width:1100px){.kpi-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:900px){.sidebar{position:fixed;transform:translateX(-100%);z-index:300;}.sidebar.mob-open{transform:translateX(0);}.pos-layout{grid-template-columns:1fr;}.chart-row-21,.chart-row-12{grid-template-columns:1fr;}}
@media(max-width:600px){.kpi-grid{grid-template-columns:1fr;}}
</style>
</head>
<body>
<div class="app">

<aside class="sidebar" id="sidebar">
  <div class="sb-brand">
    <div class="sb-logo"><i class="bi bi-lightning-charge-fill"></i></div>
    <div><div class="sb-title">StoreOS</div><div class="sb-sub">v2.0 · inventory</div></div>
  </div>
  <div class="sb-nav">
    <span class="sb-sec-lbl">Overview</span>
    <a class="nav-item active" onclick="showPage('dashboard',this)"><i class="ni bi bi-grid-1x2"></i> Dashboard</a>
    <span class="sb-sec-lbl">Store</span>
    <a class="nav-item" onclick="showPage('pos',this)"><i class="ni bi bi-bag-plus"></i> Point of Sale<span class="nav-badge g">POS</span></a>
    <a class="nav-item" onclick="showPage('inventory',this)"><i class="ni bi bi-box-seam"></i> Inventory</a>
    <a class="nav-item" onclick="showPage('sales',this)"><i class="ni bi bi-receipt"></i> Sales</a>
    <a class="nav-item" onclick="showPage('purchases',this)"><i class="ni bi bi-truck"></i> Purchases</a>
    <a class="nav-item" onclick="showPage('customers',this)"><i class="ni bi bi-people"></i> Customers</a>
    <span class="sb-sec-lbl">Finance</span>
    <a class="nav-item" onclick="showPage('expenses',this)"><i class="ni bi bi-wallet2"></i> Expenses</a>
    <a class="nav-item" onclick="showPage('reports',this)"><i class="ni bi bi-bar-chart-line"></i> Reports</a>
    <span class="sb-sec-lbl">System</span>
    <a class="nav-item" onclick="showPage('suppliers',this)"><i class="ni bi bi-building"></i> Suppliers</a>
    <a class="nav-item" style="color:var(--rd)" onclick="showPage('inventory',this)"><i class="ni bi bi-exclamation-triangle"></i> Low Stock<span class="nav-badge">3</span></a>
    <a class="nav-item" onclick="showPage('settings',this)"><i class="ni bi bi-gear"></i> Settings</a>
    <div style="height:6px"></div>
  </div>
  <div class="sb-footer">
    <div class="user-card">
      <div class="avatar">A</div>
      <div><div class="u-name">Administrator</div><div class="u-role">Super Admin</div></div>
      <i class="bi bi-chevron-right ms-auto" style="color:var(--t3);font-size:11px"></i>
    </div>
  </div>
</aside>

<div class="main">
  <header class="topbar">
    <button class="tb-btn d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('mob-open')"><i class="bi bi-list"></i></button>
    <div><p class="pg-title" id="pgTitle">Dashboard</p><p class="pg-sub" id="pgSub">Welcome back, Administrator</p></div>
    <div class="tb-right">
      <div class="search-wrap"><i class="bi bi-search"></i><input type="text" placeholder="Search anything..."></div>
      <div class="tb-btn" title="Notifications"><i class="bi bi-bell"></i><span class="notif-dot"></span></div>
      <div class="tb-btn" title="Export" onclick="toast('Preparing export...','info')"><i class="bi bi-download"></i></div>
      <button class="theme-btn" id="themeBtn" onclick="toggleTheme()"><i class="bi bi-moon-stars-fill" id="themeIco"></i><span id="themeTxt">Dark</span></button>
    </div>
  </header>

  <div class="content" id="contentArea">

    <!-- DASHBOARD -->
    <div class="page active" id="page-dashboard">
      <div class="kpi-grid stagger">
        <div class="kpi-card ca"><div class="kpi-glow"></div><div class="kpi-icon"><i class="bi bi-currency-dollar"></i></div><div class="kpi-val"><span class="counter" data-target="84320">0</span></div><div class="kpi-lbl">Total Revenue</div><div class="kpi-chg up"><i class="bi bi-arrow-up-right"></i> +12.4% vs last month</div></div>
        <div class="kpi-card cb"><div class="kpi-glow"></div><div class="kpi-icon"><i class="bi bi-bag-check"></i></div><div class="kpi-val"><span class="counter" data-target="1248">0</span></div><div class="kpi-lbl">Total Orders</div><div class="kpi-chg up"><i class="bi bi-arrow-up-right"></i> +8.1% this month</div></div>
        <div class="kpi-card cam"><div class="kpi-glow"></div><div class="kpi-icon"><i class="bi bi-box-seam"></i></div><div class="kpi-val"><span class="counter" data-target="342">0</span></div><div class="kpi-lbl">Products in Stock</div><div class="kpi-chg down"><i class="bi bi-arrow-down-right"></i> 3 items low stock</div></div>
        <div class="kpi-card cp"><div class="kpi-glow"></div><div class="kpi-icon"><i class="bi bi-people"></i></div><div class="kpi-val"><span class="counter" data-target="189">0</span></div><div class="kpi-lbl">Active Customers</div><div class="kpi-chg up"><i class="bi bi-arrow-up-right"></i> +5 new this week</div></div>
      </div>
      <div class="chart-row-12">
        <div class="c-card"><div class="c-card-h"><span class="c-card-t">Revenue Overview</span><div class="d-flex gap-2"><button class="btn-ghost btn-sm" onclick="switchRevChart('weekly')">Week</button><button class="btn-ghost btn-sm" onclick="switchRevChart('monthly')">Month</button><button class="btn-ghost btn-sm" onclick="switchRevChart('yearly')">Year</button></div></div><div class="c-card-b"><div class="chart-h"><canvas id="revenueChart"></canvas></div></div></div>
        <div class="c-card"><div class="c-card-h"><span class="c-card-t">By Category</span></div><div class="c-card-b"><div class="chart-h" style="height:160px"><canvas id="categoryChart"></canvas></div><div id="catLegend" style="margin-top:12px"></div></div></div>
      </div>
      <div class="chart-row-21">
        <div class="c-card"><div class="c-card-h"><span class="c-card-t">Recent Sales</span><button class="btn-ghost btn-sm" onclick="showPage('sales',null)">View all</button></div><div class="tbl-wrap"><table class="dtable"><thead><tr><th>Invoice</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th></tr></thead><tbody id="dashSalesBody"></tbody></table></div></div>
        <div class="c-card"><div class="c-card-h"><span class="c-card-t">Top Products</span></div><div class="c-card-b" id="topProductsBody"></div></div>
      </div>
    </div>

    <!-- INVENTORY -->
    <div class="page" id="page-inventory">
      <div class="sec-header"><div><h4>Inventory</h4><p>Manage products and stock levels</p></div><div class="d-flex gap-2"><button class="btn-ghost"><i class="bi bi-upload"></i> Import</button><button class="btn-ghost"><i class="bi bi-download"></i> Export</button><button class="btn-accent" onclick="openModal('modalAddProduct')"><i class="bi bi-plus-lg"></i> Add Product</button></div></div>
      <div class="c-card mb-3"><div class="c-card-b" style="padding:12px 16px"><div class="row g-2 align-items-center"><div class="col-md-4"><div class="search-wrap" style="width:100%"><i class="bi bi-search"></i><input type="text" placeholder="Search products, SKU..." id="invSearch" oninput="renderInventory()"></div></div><div class="col-md-2"><select class="form-dark" id="invCat" onchange="renderInventory()"><option value="">All Categories</option><option>Electronics</option><option>Clothing</option><option>Food &amp; Drinks</option><option>Office Supplies</option></select></div><div class="col-md-2"><select class="form-dark" id="invStat" onchange="renderInventory()"><option value="">All Status</option><option value="in">In Stock</option><option value="low">Low Stock</option><option value="out">Out of Stock</option></select></div><div class="col-md-2"><select class="form-dark"><option>Sort: Name A-Z</option><option>Price High-Low</option><option>Stock: Low First</option></select></div></div></div></div>
      <div class="prod-grid" id="productGrid"></div>
    </div>

    <!-- POS -->
    <div class="page" id="page-pos">
      <div class="pos-layout">
        <div class="pos-left">
          <div class="search-wrap" style="width:100%;height:38px"><i class="bi bi-search"></i><input type="text" placeholder="Search products or scan barcode..." id="posSearch" oninput="renderPosGrid()"></div>
          <div class="prod-grid" id="posGrid"></div>
        </div>
        <div class="pos-right">
          <div class="pos-cart-header"><span><i class="bi bi-cart3 me-2" style="color:var(--acc)"></i>Current Order</span><button class="btn-ghost btn-sm" style="color:var(--rd);border-color:var(--rd-d)" onclick="clearCart()"><i class="bi bi-trash"></i> Clear</button></div>
          <div class="cart-items" id="cartItems"><div class="cart-empty"><i class="bi bi-bag"></i><div style="font-size:13px">Cart is empty</div><div style="font-size:11px;margin-top:3px">Click products to add them</div></div></div>
          <div class="pos-footer">
            <div class="tot-row"><span>Subtotal</span><span class="mono" id="posSubtotal">$0.00</span></div>
            <div class="tot-row"><span>Discount</span><span class="mono" style="color:var(--acc)">- $0.00</span></div>
            <div class="tot-row"><span>Tax (14%)</span><span class="mono" id="posTax">$0.00</span></div>
            <div class="tot-row grand"><span>Total</span><span class="grand-amt" id="posTotal">$0.00</span></div>
            <div class="row g-2 mt-1">
              <div class="col-4"><button class="btn-ghost w-100 justify-content-center" style="font-size:11px;padding:7px 4px"><i class="bi bi-cash"></i> Cash</button></div>
              <div class="col-4"><button class="btn-ghost w-100 justify-content-center" style="font-size:11px;padding:7px 4px"><i class="bi bi-credit-card"></i> Card</button></div>
              <div class="col-4"><button class="btn-ghost w-100 justify-content-center" style="font-size:11px;padding:7px 4px"><i class="bi bi-phone"></i> Transfer</button></div>
            </div>
            <button class="checkout-btn" onclick="checkout()"><i class="bi bi-bag-check-fill"></i> Complete Sale — <span id="posTotalBtn">$0.00</span></button>
          </div>
        </div>
      </div>
    </div>

    <!-- SALES -->
    <div class="page" id="page-sales">
      <div class="sec-header"><div><h4>Sales History</h4><p>All invoices and transactions</p></div><div class="d-flex gap-2"><button class="btn-ghost"><i class="bi bi-file-earmark-excel"></i> Excel</button><button class="btn-ghost"><i class="bi bi-filetype-pdf"></i> PDF</button><button class="btn-accent" onclick="showPage('pos',null)"><i class="bi bi-plus-lg"></i> New Sale</button></div></div>
      <div class="kpi-grid stagger mb-4" style="grid-template-columns:repeat(4,1fr)">
        <div class="kpi-card ca" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-calendar-day"></i></div><div class="kpi-val" style="font-size:18px">$4,820</div><div class="kpi-lbl">Today</div></div>
        <div class="kpi-card cb" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-calendar-week"></i></div><div class="kpi-val" style="font-size:18px">$22,140</div><div class="kpi-lbl">This Week</div></div>
        <div class="kpi-card cam" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-calendar-month"></i></div><div class="kpi-val" style="font-size:18px">$84,320</div><div class="kpi-lbl">This Month</div></div>
        <div class="kpi-card cp" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-receipt"></i></div><div class="kpi-val" style="font-size:18px">1,248</div><div class="kpi-lbl">Invoices</div></div>
      </div>
      <div class="c-card"><div class="c-card-h"><span class="c-card-t">All Invoices</span><div class="d-flex gap-2"><input type="date" class="form-dark" style="width:auto"><input type="date" class="form-dark" style="width:auto"><select class="form-dark" style="width:auto"><option>All Status</option><option>Completed</option><option>Refunded</option><option>Void</option></select></div></div><div class="tbl-wrap"><table class="dtable"><thead><tr><th>Invoice #</th><th>Date</th><th>Customer</th><th>Items</th><th>Subtotal</th><th>Tax</th><th>Total</th><th>Payment</th><th>Status</th><th>Actions</th></tr></thead><tbody id="salesTableBody"></tbody></table></div></div>
    </div>

    <!-- PURCHASES -->
    <div class="page" id="page-purchases">
      <div class="sec-header"><div><h4>Purchases</h4><p>Purchase orders and stock receiving</p></div><button class="btn-accent"><i class="bi bi-plus-lg"></i> New Purchase Order</button></div>
      <div class="c-card"><div class="tbl-wrap"><table class="dtable"><thead><tr><th>PO Number</th><th>Supplier</th><th>Items</th><th>Total Cost</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody id="purchasesBody"></tbody></table></div></div>
    </div>

    <!-- CUSTOMERS -->
    <div class="page" id="page-customers">
      <div class="sec-header"><div><h4>Customers</h4><p>Manage your customer base</p></div><button class="btn-accent" onclick="openModal('modalAddCustomer')"><i class="bi bi-person-plus"></i> Add Customer</button></div>
      <div class="c-card"><div class="tbl-wrap"><table class="dtable"><thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Total Purchases</th><th>Balance</th><th>Status</th><th>Actions</th></tr></thead><tbody id="customersBody"></tbody></table></div></div>
    </div>

    <!-- EXPENSES -->
    <div class="page" id="page-expenses">
      <div class="sec-header"><div><h4>Expenses</h4><p>Track your business costs</p></div><button class="btn-accent" onclick="openModal('modalAddExpense')"><i class="bi bi-plus-lg"></i> Add Expense</button></div>
      <div class="kpi-grid stagger mb-3" style="grid-template-columns:repeat(4,1fr)">
        <div class="kpi-card cr" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-cash-stack"></i></div><div class="kpi-val" style="font-size:18px">$12,440</div><div class="kpi-lbl">This Month</div></div>
        <div class="kpi-card cam" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-house"></i></div><div class="kpi-val" style="font-size:18px">$4,500</div><div class="kpi-lbl">Rent &amp; Utilities</div></div>
        <div class="kpi-card cb" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-person-badge"></i></div><div class="kpi-val" style="font-size:18px">$6,200</div><div class="kpi-lbl">Salaries</div></div>
        <div class="kpi-card cp" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-three-dots"></i></div><div class="kpi-val" style="font-size:18px">$1,740</div><div class="kpi-lbl">Other</div></div>
      </div>
      <div class="c-card"><div class="tbl-wrap"><table class="dtable"><thead><tr><th>Title</th><th>Category</th><th>Amount</th><th>Payment</th><th>Date</th><th>Actions</th></tr></thead><tbody id="expensesBody"></tbody></table></div></div>
    </div>

    <!-- REPORTS -->
    <div class="page" id="page-reports">
      <div class="sec-header"><div><h4>Analytics &amp; Reports</h4><p>Insights across all time periods</p></div><div class="d-flex gap-2"><button class="btn-ghost"><i class="bi bi-download"></i> Export</button><select class="form-dark" style="width:150px"><option>Last 30 days</option><option>Last 90 days</option><option>This year</option><option>Custom range</option></select></div></div>
      <div class="chart-row-12 stagger">
        <div class="c-card"><div class="c-card-h"><span class="c-card-t">Revenue vs Expenses</span></div><div class="c-card-b"><div class="chart-h"><canvas id="revExpChart"></canvas></div></div></div>
        <div class="c-card"><div class="c-card-h"><span class="c-card-t">Payment Methods</span></div><div class="c-card-b" style="display:flex;flex-direction:column;align-items:center"><div class="chart-h" style="height:160px;width:160px"><canvas id="paymentChart"></canvas></div><div id="paymentLegend" style="width:100%;margin-top:10px"></div></div></div>
      </div>
      <div class="c-card stagger"><div class="c-card-h"><span class="c-card-t">Monthly Profit Summary</span></div><div class="c-card-b"><div class="chart-h"><canvas id="profitChart"></canvas></div></div></div>
    </div>

    <!-- SUPPLIERS -->
    <div class="page" id="page-suppliers">
      <div class="sec-header"><div><h4>Suppliers</h4><p>Manage your vendor relationships</p></div><button class="btn-accent"><i class="bi bi-plus-lg"></i> Add Supplier</button></div>
      <div class="c-card"><div class="tbl-wrap"><table class="dtable"><thead><tr><th>Company</th><th>Contact</th><th>Phone</th><th>Email</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead><tbody id="suppliersBody"></tbody></table></div></div>
    </div>

    <!-- SETTINGS -->
    <div class="page" id="page-settings">
      <div class="sec-header"><div><h4>Settings</h4><p>System configuration</p></div></div>
      <div class="row g-4">
        <div class="col-md-6"><div class="c-card"><div class="c-card-h"><span class="c-card-t">Store Information</span></div><div class="c-card-b"><div class="mb-3"><label class="form-lbl">Store Name</label><input class="form-dark" value="My Store"></div><div class="mb-3"><label class="form-lbl">Phone</label><input class="form-dark" placeholder="+20 100 000 0000"></div><div class="mb-3"><label class="form-lbl">Email</label><input class="form-dark" placeholder="store@email.com"></div><div class="mb-3"><label class="form-lbl">Address</label><textarea class="form-dark" rows="2"></textarea></div><button class="btn-accent" onclick="toast('Store info saved!','success')"><i class="bi bi-check-lg"></i> Save Changes</button></div></div></div>
        <div class="col-md-6"><div class="c-card"><div class="c-card-h"><span class="c-card-t">Invoice &amp; Tax Settings</span></div><div class="c-card-b"><div class="mb-3"><label class="form-lbl">Currency Symbol</label><input class="form-dark" value="$"></div><div class="mb-3"><label class="form-lbl">Default Tax Rate (%)</label><input class="form-dark" type="number" value="14.00"></div><div class="mb-3"><label class="form-lbl">Invoice Prefix</label><input class="form-dark" value="INV-"></div><div class="mb-3"><label class="form-lbl">Receipt Footer Text</label><input class="form-dark" value="Thank you for your business!"></div><div class="mb-3"><label class="form-lbl">Theme</label><button class="btn-ghost w-100" onclick="toggleTheme()"><i class="bi bi-circle-half"></i> <span id="settingsThemeTxt">Switch to Light Mode</span></button></div><button class="btn-accent" onclick="toast('Settings saved!','success')"><i class="bi bi-check-lg"></i> Save Changes</button></div></div></div>
      </div>
    </div>

  </div>
</div>
</div>

<!-- MODALS -->
<div class="modal fade modal-dark" id="modalAddProduct" tabindex="-1">
  <div class="modal-dialog modal-lg"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title"><i class="bi bi-box-seam me-2" style="color:var(--acc)"></i>Add New Product</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><div class="row g-3">
      <div class="col-md-6"><label class="form-lbl">Product Name *</label><input class="form-dark" placeholder="e.g. Wireless Mouse"></div>
      <div class="col-md-3"><label class="form-lbl">SKU *</label><input class="form-dark" placeholder="PRD-001"></div>
      <div class="col-md-3"><label class="form-lbl">Barcode</label><input class="form-dark" placeholder="Scan or enter"></div>
      <div class="col-md-4"><label class="form-lbl">Category</label><select class="form-dark"><option>Electronics</option><option>Clothing</option><option>Food &amp; Drinks</option><option>Office Supplies</option></select></div>
      <div class="col-md-4"><label class="form-lbl">Supplier</label><select class="form-dark"><option>Select supplier...</option><option>TechWorld Ltd</option><option>Office Depot</option></select></div>
      <div class="col-md-4"><label class="form-lbl">Unit</label><select class="form-dark"><option>piece</option><option>kg</option><option>litre</option><option>box</option></select></div>
      <div class="col-md-3"><label class="form-lbl">Purchase Price *</label><input class="form-dark" type="number" placeholder="0.00"></div>
      <div class="col-md-3"><label class="form-lbl">Selling Price *</label><input class="form-dark" type="number" placeholder="0.00"></div>
      <div class="col-md-3"><label class="form-lbl">Initial Stock</label><input class="form-dark" type="number" placeholder="0"></div>
      <div class="col-md-3"><label class="form-lbl">Low Stock Alert</label><input class="form-dark" type="number" placeholder="5"></div>
      <div class="col-12"><label class="form-lbl">Description</label><textarea class="form-dark" rows="2" placeholder="Optional description..."></textarea></div>
    </div></div>
    <div class="modal-footer"><button class="btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn-accent" onclick="toast('Product added!','success')" data-bs-dismiss="modal"><i class="bi bi-check-lg"></i> Add Product</button></div>
  </div></div>
</div>

<div class="modal fade modal-dark" id="modalAddCustomer" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title"><i class="bi bi-person-plus me-2" style="color:var(--acc)"></i>Add Customer</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><div class="row g-3">
      <div class="col-12"><label class="form-lbl">Full Name *</label><input class="form-dark" placeholder="Customer name"></div>
      <div class="col-md-6"><label class="form-lbl">Phone</label><input class="form-dark" placeholder="+20 100..."></div>
      <div class="col-md-6"><label class="form-lbl">Email</label><input class="form-dark" placeholder="email@..."></div>
      <div class="col-12"><label class="form-lbl">Address</label><textarea class="form-dark" rows="2"></textarea></div>
    </div></div>
    <div class="modal-footer"><button class="btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn-accent" onclick="toast('Customer added!','success')" data-bs-dismiss="modal"><i class="bi bi-check-lg"></i> Add Customer</button></div>
  </div></div>
</div>

<div class="modal fade modal-dark" id="modalAddExpense" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title"><i class="bi bi-wallet2 me-2" style="color:var(--am)"></i>Add Expense</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><div class="row g-3">
      <div class="col-12"><label class="form-lbl">Title *</label><input class="form-dark" placeholder="e.g. Monthly Rent"></div>
      <div class="col-md-6"><label class="form-lbl">Amount *</label><input class="form-dark" type="number" placeholder="0.00"></div>
      <div class="col-md-6"><label class="form-lbl">Category</label><select class="form-dark"><option>Rent</option><option>Utilities</option><option>Salaries</option><option>Transport</option><option>Other</option></select></div>
      <div class="col-md-6"><label class="form-lbl">Payment Method</label><select class="form-dark"><option>Cash</option><option>Card</option><option>Transfer</option></select></div>
      <div class="col-md-6"><label class="form-lbl">Date</label><input class="form-dark" type="date"></div>
      <div class="col-12"><label class="form-lbl">Notes</label><textarea class="form-dark" rows="2"></textarea></div>
    </div></div>
    <div class="modal-footer"><button class="btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn-accent" onclick="toast('Expense saved!','success')" data-bs-dismiss="modal"><i class="bi bi-check-lg"></i> Save Expense</button></div>
  </div></div>
</div>

<div id="toast-container"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
'use strict';
const PRODUCTS=[{id:1,sku:'ELC-001',name:'Wireless Mouse',cat:'Electronics',price:29.99,cost:14,stock:48,low:10,icon:'🖱️'},{id:2,sku:'ELC-002',name:'Mech Keyboard',cat:'Electronics',price:89.99,cost:42,stock:22,low:5,icon:'⌨️'},{id:3,sku:'ELC-003',name:'USB-C Hub',cat:'Electronics',price:44.99,cost:21,stock:4,low:5,icon:'🔌'},{id:4,sku:'ELC-004',name:'Laptop Stand',cat:'Electronics',price:34.99,cost:16,stock:31,low:8,icon:'💻'},{id:5,sku:'ELC-005',name:'Webcam 1080p',cat:'Electronics',price:59.99,cost:28,stock:0,low:5,icon:'📷'},{id:6,sku:'OFF-001',name:'A4 Paper 500s',cat:'Office Supplies',price:8.99,cost:4,stock:120,low:20,icon:'📄'},{id:7,sku:'OFF-002',name:'Pens 12pk',cat:'Office Supplies',price:5.49,cost:2.5,stock:88,low:15,icon:'✏️'},{id:8,sku:'OFF-003',name:'Stapler HD',cat:'Office Supplies',price:14.99,cost:7,stock:19,low:5,icon:'📎'},{id:9,sku:'CLO-001',name:'Cotton T-Shirt',cat:'Clothing',price:19.99,cost:9,stock:64,low:10,icon:'👕'},{id:10,sku:'CLO-002',name:'Denim Jeans',cat:'Clothing',price:49.99,cost:22,stock:28,low:8,icon:'👖'},{id:11,sku:'FD-001',name:'Premium Coffee',cat:'Food & Drinks',price:12.99,cost:6,stock:72,low:15,icon:'☕'},{id:12,sku:'FD-002',name:'Green Tea Box',cat:'Food & Drinks',price:7.49,cost:3,stock:3,low:10,icon:'🍵'}];
const SALES_DATA=[{inv:'INV-2401',date:'2024-01-15',cust:'Ahmed Hassan',items:3,sub:124.97,tax:17.50,total:142.47,pay:'cash',st:'completed'},{inv:'INV-2402',date:'2024-01-15',cust:'Sara Mohamed',items:1,sub:89.99,tax:12.60,total:102.59,pay:'card',st:'completed'},{inv:'INV-2403',date:'2024-01-15',cust:'Walk-in',items:5,sub:47.45,tax:6.64,total:54.09,pay:'cash',st:'completed'},{inv:'INV-2404',date:'2024-01-14',cust:'Omar Khaled',items:2,sub:64.98,tax:9.10,total:74.08,pay:'transfer',st:'completed'},{inv:'INV-2405',date:'2024-01-14',cust:'Nadia Farouk',items:1,sub:19.99,tax:2.80,total:22.79,pay:'cash',st:'refunded'},{inv:'INV-2406',date:'2024-01-13',cust:'Karim Adel',items:4,sub:214.96,tax:30.09,total:245.05,pay:'card',st:'completed'}];
const CUSTOMERS_DATA=[{name:'Ahmed Hassan',phone:'01011111111',email:'ahmed@mail.com',pur:42,bal:0,active:true},{name:'Sara Mohamed',phone:'01022222222',email:'sara@mail.com',pur:18,bal:150,active:true},{name:'Omar Khaled',phone:'01033333333',email:'omar@mail.com',pur:31,bal:0,active:true},{name:'Nadia Farouk',phone:'01044444444',email:'nadia@mail.com',pur:7,bal:-50,active:false},{name:'Karim Adel',phone:'01055555555',email:'karim@mail.com',pur:55,bal:200,active:true}];
const EXPENSES_DATA=[{title:'Monthly Rent',cat:'Rent',amt:2500,pay:'transfer',date:'2024-01-01'},{title:'Electricity Bill',cat:'Utilities',amt:340,pay:'cash',date:'2024-01-05'},{title:'Staff Salaries',cat:'Salaries',amt:6200,pay:'transfer',date:'2024-01-10'},{title:'Delivery Fees',cat:'Transport',amt:180,pay:'cash',date:'2024-01-12'},{title:'Internet & Phone',cat:'Utilities',amt:120,pay:'card',date:'2024-01-14'}];
const PURCHASES_DATA=[{po:'PO-0041',sup:'TechWorld Ltd',items:5,total:1240,st:'received',date:'2024-01-10'},{po:'PO-0042',sup:'Office Depot',items:3,total:320,st:'partial',date:'2024-01-12'},{po:'PO-0043',sup:'Fashion House',items:8,total:640,st:'ordered',date:'2024-01-14'},{po:'PO-0044',sup:'Food Imports Co',items:2,total:180,st:'draft',date:'2024-01-15'}];
const SUPPLIERS_DATA=[{co:'TechWorld Ltd',cn:'Ali Hassan',ph:'01099991111',em:'ali@tech.com',p:24,active:true},{co:'Office Depot',cn:'Mona Sami',ph:'01099992222',em:'mona@depot.com',p:18,active:true},{co:'Fashion House',cn:'Tarek Fathy',ph:'01099993333',em:'tarek@fashion.com',p:35,active:true},{co:'Food Imports Co',cn:'Rania Magdy',ph:'01099994444',em:'rania@food.com',p:12,active:false}];
const MONTHS=['Aug','Sep','Oct','Nov','Dec','Jan'];
const CC=['#00d4aa','#3b82f6','#f59e0b','#8b5cf6','#ef4444','#06b6d4'];
const PM={'dashboard':['Dashboard','Welcome back, Administrator'],'inventory':['Inventory','Manage products and stock levels'],'pos':['Point of Sale','Create new orders and invoices'],'sales':['Sales History','Invoices and transactions'],'purchases':['Purchases','Purchase orders and receiving'],'customers':['Customers','Manage your customer base'],'expenses':['Expenses','Track business costs'],'reports':['Reports','Analytics and insights'],'suppliers':['Suppliers','Vendor management'],'settings':['Settings','System configuration']};

let isDark=true,revChart,catChart,revExpChart,payChart,profitChart;

function toggleTheme(){
  isDark=!isDark;
  document.documentElement.setAttribute('data-theme',isDark?'dark':'light');
  document.getElementById('themeIco').className=isDark?'bi bi-moon-stars-fill':'bi bi-sun-fill';
  document.getElementById('themeTxt').textContent=isDark?'Dark':'Light';
  const st=document.getElementById('settingsThemeTxt');
  if(st)st.textContent=isDark?'Switch to Light Mode':'Switch to Dark Mode';
  Chart.defaults.color=isDark?'#8892a4':'#64748b';
  [revChart,catChart,revExpChart,payChart,profitChart].forEach(c=>{if(c)c.update();});
  toast((isDark?'Dark':'Light')+' mode enabled','info');
}

function showPage(name,el){
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));
  const pg=document.getElementById('page-'+name);
  if(pg)pg.classList.add('active');
  if(el)el.classList.add('active');
  const m=PM[name]||[name,''];
  document.getElementById('pgTitle').textContent=m[0];
  document.getElementById('pgSub').textContent=m[1];
  document.getElementById('contentArea').scrollTop=0;
  if(name==='inventory')renderInventory();
  if(name==='pos')renderPosGrid();
  if(name==='sales')renderSalesTable();
  if(name==='purchases')renderPurchases();
  if(name==='customers')renderCustomers();
  if(name==='expenses')renderExpenses();
  if(name==='reports')setTimeout(initReportCharts,80);
  if(name==='suppliers')renderSuppliers();
}

function openModal(id){new bootstrap.Modal(document.getElementById(id)).show();}

function toast(msg,type='success'){
  const ic={success:'bi-check-circle-fill',error:'bi-x-circle-fill',info:'bi-info-circle-fill'};
  const cl={success:'var(--acc)',error:'var(--rd)',info:'var(--bl)'};
  const el=document.createElement('div');
  el.className='toast-item '+type;
  el.innerHTML=`<i class="bi ${ic[type]}" style="color:${cl[type]};font-size:15px"></i><span>${msg}</span>`;
  document.getElementById('toast-container').appendChild(el);
  setTimeout(()=>{el.style.opacity='0';el.style.transform='translateX(16px)';el.style.transition='all .25s';setTimeout(()=>el.remove(),260);},3000);
}

function animateCounters(){
  document.querySelectorAll('.counter').forEach(el=>{
    const t=parseInt(el.dataset.target),d=1100,s=performance.now();
    (function step(n){const p=Math.min((n-s)/d,1),e=1-Math.pow(1-p,3);el.textContent=Math.floor(e*t).toLocaleString();if(p<1)requestAnimationFrame(step);})(performance.now());
  });
}

function statusPill(s){const m={completed:'<span class="pill pill-s">Completed</span>',refunded:'<span class="pill pill-d">Refunded</span>',partial:'<span class="pill pill-w">Partial</span>',received:'<span class="pill pill-s">Received</span>',ordered:'<span class="pill pill-i">Ordered</span>',draft:'<span class="pill pill-m">Draft</span>',void:'<span class="pill pill-m">Void</span>'};return m[s]||s;}

Chart.defaults.font.family="'Outfit',sans-serif";
Chart.defaults.color='#8892a4';
function baseOpts(){return{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:{backgroundColor:'#1a1e2a',borderColor:'rgba(255,255,255,.1)',borderWidth:1,padding:10,cornerRadius:8}},scales:{x:{grid:{color:'rgba(255,255,255,.04)',drawBorder:false},ticks:{font:{size:11}}},y:{grid:{color:'rgba(255,255,255,.04)',drawBorder:false},ticks:{font:{size:11}}}}};}

const revData={weekly:[12000,15400,11200,18900,16300,22140],monthly:[42000,38000,51000,62000,74000,84320],yearly:[320000,410000,490000,550000,610000,680000]};

function initDashCharts(){
  const rc=document.getElementById('revenueChart');
  if(rc&&!revChart){
    const g=rc.getContext('2d').createLinearGradient(0,0,0,200);g.addColorStop(0,'rgba(0,212,170,.22)');g.addColorStop(1,'rgba(0,212,170,0)');
    revChart=new Chart(rc,{type:'line',data:{labels:MONTHS,datasets:[{data:revData.monthly,borderColor:'#00d4aa',borderWidth:2.5,backgroundColor:g,fill:true,tension:.4,pointRadius:4,pointBackgroundColor:'#00d4aa',pointBorderColor:'#070b12',pointBorderWidth:2}]},options:{...baseOpts(),interaction:{intersect:false,mode:'index'}}});
  }
  const cc=document.getElementById('categoryChart');
  if(cc&&!catChart){
    const lb=['Electronics','Office','Clothing','Food'],vl=[42,24,20,14];
    catChart=new Chart(cc,{type:'doughnut',data:{labels:lb,datasets:[{data:vl,backgroundColor:CC,borderWidth:0,hoverOffset:4}]},options:{responsive:true,maintainAspectRatio:false,cutout:'70%',plugins:{legend:{display:false},tooltip:{backgroundColor:'#1a1e2a',padding:10,cornerRadius:8}}}});
    document.getElementById('catLegend').innerHTML=lb.map((l,i)=>`<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;font-size:11.5px"><div style="display:flex;align-items:center;gap:6px"><span style="width:8px;height:8px;border-radius:50%;background:${CC[i]};display:inline-block"></span><span style="color:var(--t2)">${l}</span></div><span style="font-family:var(--fm);font-weight:700">${vl[i]}%</span></div>`).join('');
  }
  const sb=document.getElementById('dashSalesBody');
  if(sb)sb.innerHTML=SALES_DATA.slice(0,5).map(s=>`<tr><td><span class="mono" style="font-size:11.5px;color:var(--acc)">${s.inv}</span></td><td>${s.cust}</td><td class="td-m">${s.items}</td><td><b class="mono">$${s.total.toFixed(2)}</b></td><td>${statusPill(s.st)}</td></tr>`).join('');
  const tp=document.getElementById('topProductsBody');
  if(tp){const top=[...PRODUCTS].sort((a,b)=>b.price*b.stock-a.price*a.stock).slice(0,5);const mx=top[0].price*top[0].stock;tp.innerHTML=top.map(p=>{const v=p.price*p.stock,pc=Math.round(v/mx*100);return`<div style="margin-bottom:13px"><div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px"><span>${p.icon} ${p.name}</span><span class="mono" style="color:var(--acc);font-weight:700">$${Math.round(v).toLocaleString()}</span></div><div class="stock-bar"><div class="stock-fill" style="width:${pc}%;background:var(--acc)"></div></div></div>`;}).join('');}
}

function switchRevChart(p){if(!revChart)return;revChart.data.datasets[0].data=revData[p];revChart.update('active');}

function initReportCharts(){
  const re=document.getElementById('revExpChart');
  if(re&&!revExpChart){revExpChart=new Chart(re,{type:'bar',data:{labels:MONTHS,datasets:[{label:'Revenue',data:[42000,38000,51000,62000,74000,84320],backgroundColor:'rgba(0,212,170,.65)',borderRadius:4},{label:'Expenses',data:[12000,14000,15500,18000,19200,22000],backgroundColor:'rgba(239,68,68,.55)',borderRadius:4}]},options:{...baseOpts(),plugins:{...baseOpts().plugins,legend:{display:true,labels:{color:'#8892a4',usePointStyle:true,pointStyleWidth:8,font:{size:11}}}}}});}
  const pm=document.getElementById('paymentChart');
  if(pm&&!payChart){const pl=['Cash','Card','Transfer','Credit'],pv=[45,30,18,7];payChart=new Chart(pm,{type:'doughnut',data:{labels:pl,datasets:[{data:pv,backgroundColor:CC,borderWidth:0,hoverOffset:4}]},options:{responsive:true,maintainAspectRatio:false,cutout:'65%',plugins:{legend:{display:false},tooltip:{backgroundColor:'#1a1e2a',padding:10,cornerRadius:8}}}});document.getElementById('paymentLegend').innerHTML=pl.map((l,i)=>`<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;font-size:11.5px"><div style="display:flex;align-items:center;gap:6px"><span style="width:8px;height:8px;border-radius:50%;background:${CC[i]};display:inline-block"></span><span style="color:var(--t2)">${l}</span></div><span class="mono" style="font-weight:700">${pv[i]}%</span></div>`).join('');}
  const pf=document.getElementById('profitChart');
  if(pf&&!profitChart){profitChart=new Chart(pf,{type:'line',data:{labels:MONTHS,datasets:[{data:[30000,24000,35500,44000,54800,62320],borderColor:'#8b5cf6',borderWidth:2.5,fill:false,tension:.4,pointRadius:4,pointBackgroundColor:'#8b5cf6',pointBorderColor:'#070b12',pointBorderWidth:2}]},options:baseOpts()});}
}

function renderInventory(){
  const q=(document.getElementById('invSearch')?.value||'').toLowerCase();
  const cf=document.getElementById('invCat')?.value||'';
  const sf=document.getElementById('invStat')?.value||'';
  const list=PRODUCTS.filter(p=>{const mq=!q||p.name.toLowerCase().includes(q)||p.sku.toLowerCase().includes(q);const mc=!cf||p.cat===cf;const ms=!sf||(sf==='in'&&p.stock>p.low)||(sf==='low'&&p.stock>0&&p.stock<=p.low)||(sf==='out'&&p.stock===0);return mq&&mc&&ms;});
  const grid=document.getElementById('productGrid');
  if(!list.length){grid.innerHTML='<div style="text-align:center;padding:60px;color:var(--t3);grid-column:1/-1"><i class="bi bi-search" style="font-size:32px;display:block;margin-bottom:8px"></i>No products found</div>';return;}
  grid.innerHTML=list.map((p,i)=>{const col=p.stock===0?'var(--rd)':p.stock<=p.low?'var(--am)':'var(--acc)';const pill=p.stock===0?'<span class="pill pill-d">Out</span>':p.stock<=p.low?'<span class="pill pill-w">Low</span>':'<span class="pill pill-s">OK</span>';const pct=Math.min(Math.round(p.stock/(p.low*4)*100),100);return`<div class="prod-card" style="animation-delay:${i*.04}s" onclick="toast('${p.name} — ${p.sku}','info')"><div class="prod-img">${p.icon}</div><div class="prod-sku">${p.sku}</div><div class="prod-name">${p.name}</div><div class="prod-price">$${p.price.toFixed(2)}</div><div style="display:flex;justify-content:space-between;align-items:center;margin-top:5px">${pill}<span class="mono" style="font-size:11px;color:${col}">${p.stock} units</span></div><div class="stock-bar"><div class="stock-fill" style="width:${pct}%;background:${col}"></div></div><div style="display:flex;gap:6px;margin-top:10px"><button class="btn-accent" style="flex:1;padding:5px 8px;font-size:11px;justify-content:center" onclick="event.stopPropagation();toast('Editing ${p.name}','info')"><i class="bi bi-pencil"></i> Edit</button><button class="btn-ghost" style="padding:5px 8px" onclick="event.stopPropagation();addToCart(${p.id})"><i class="bi bi-cart-plus"></i></button></div></div>`;}).join('');
}

let cart={};
function renderPosGrid(){
  const q=(document.getElementById('posSearch')?.value||'').toLowerCase();
  const list=PRODUCTS.filter(p=>!q||p.name.toLowerCase().includes(q)||p.sku.toLowerCase().includes(q));
  document.getElementById('posGrid').innerHTML=list.map((p,i)=>`<div class="prod-card" style="animation-delay:${i*.03}s;${p.stock===0?'opacity:.45;pointer-events:none':''}" onclick="addToCart(${p.id})"><div class="prod-img" style="font-size:26px">${p.icon}</div><div class="prod-sku">${p.sku}</div><div class="prod-name">${p.name}</div><div style="display:flex;justify-content:space-between;align-items:center;margin-top:5px"><span class="prod-price">$${p.price.toFixed(2)}</span>${p.stock===0?'<span class="pill pill-d" style="font-size:9px">Out</span>':`<span class="pill pill-m" style="font-size:9px">${p.stock}</span>`}</div></div>`).join('');
}
function addToCart(id){const p=PRODUCTS.find(x=>x.id===id);if(!p||p.stock===0)return;if(cart[id])cart[id].qty=Math.min(cart[id].qty+1,p.stock);else cart[id]={...p,qty:1};renderCart();toast(p.name+' added to cart','success');}
function changeQty(id,d){if(!cart[id])return;cart[id].qty+=d;if(cart[id].qty<=0)delete cart[id];renderCart();}
function clearCart(){cart={};renderCart();}
function renderCart(){
  const items=Object.values(cart);const el=document.getElementById('cartItems');
  if(!items.length){el.innerHTML='<div class="cart-empty"><i class="bi bi-bag"></i><div style="font-size:13px">Cart is empty</div><div style="font-size:11px;margin-top:3px">Click products to add them</div></div>';updateTotals(0);return;}
  el.innerHTML=items.map(p=>`<div class="cart-item"><div class="cart-ico">${p.icon}</div><div style="flex:1;min-width:0"><div class="cart-nm">${p.name}</div><div class="cart-pr">$${(p.price*p.qty).toFixed(2)}</div></div><div class="cart-qty"><button class="qty-btn" onclick="changeQty(${p.id},-1)">−</button><span class="qty-num">${p.qty}</span><button class="qty-btn" onclick="changeQty(${p.id},+1)">+</button></div></div>`).join('');
  const sub=items.reduce((s,p)=>s+p.price*p.qty,0);updateTotals(sub);
}
function updateTotals(sub){const tax=sub*.14,tot=sub+tax;document.getElementById('posSubtotal').textContent='$'+sub.toFixed(2);document.getElementById('posTax').textContent='$'+tax.toFixed(2);document.getElementById('posTotal').textContent='$'+tot.toFixed(2);document.getElementById('posTotalBtn').textContent='$'+tot.toFixed(2);}
function checkout(){if(!Object.keys(cart).length){toast('Cart is empty','error');return;}toast('Sale completed! Invoice generated.','success');clearCart();}

function renderSalesTable(){const pi={cash:'💵',card:'💳',transfer:'🏦',credit:'📋',mixed:'🔀'};document.getElementById('salesTableBody').innerHTML=SALES_DATA.map(s=>`<tr><td><span class="mono" style="font-size:11.5px;color:var(--acc)">${s.inv}</span></td><td class="td-m">${s.date}</td><td>${s.cust}</td><td class="td-m">${s.items}</td><td class="mono">$${s.sub.toFixed(2)}</td><td class="td-m mono">$${s.tax.toFixed(2)}</td><td><b class="mono">$${s.total.toFixed(2)}</b></td><td class="td-m">${pi[s.pay]||''} ${s.pay}</td><td>${statusPill(s.st)}</td><td><button class="btn-ghost btn-sm" onclick="toast('Generating PDF...','info')"><i class="bi bi-filetype-pdf"></i></button> <button class="btn-ghost btn-sm" onclick="toast('Sent to printer','success')"><i class="bi bi-printer"></i></button></td></tr>`).join('');}
function renderCustomers(){document.getElementById('customersBody').innerHTML=CUSTOMERS_DATA.map(c=>`<tr><td><b>${c.name}</b></td><td class="td-m mono">${c.phone}</td><td class="td-m">${c.email}</td><td class="mono">${c.pur}</td><td><span class="mono" style="color:${c.bal>0?'var(--am)':c.bal<0?'var(--rd)':'var(--t3)'}">$${Math.abs(c.bal).toFixed(2)}</span></td><td>${c.active?'<span class="pill pill-s">Active</span>':'<span class="pill pill-m">Inactive</span>'}</td><td><button class="btn-ghost btn-sm"><i class="bi bi-pencil"></i></button> <button class="btn-ghost btn-sm"><i class="bi bi-eye"></i></button></td></tr>`).join('');}
function renderExpenses(){const cc={Rent:'pill-i',Utilities:'pill-w',Salaries:'pill-p',Transport:'pill-s',Other:'pill-m'};document.getElementById('expensesBody').innerHTML=EXPENSES_DATA.map(e=>`<tr><td><b>${e.title}</b></td><td><span class="pill ${cc[e.cat]||'pill-m'}">${e.cat}</span></td><td><b class="mono" style="color:var(--rd)">$${e.amt.toFixed(2)}</b></td><td class="td-m">${e.pay}</td><td class="td-m mono">${e.date}</td><td><button class="btn-ghost btn-sm"><i class="bi bi-pencil"></i></button> <button class="btn-ghost btn-sm" style="color:var(--rd)"><i class="bi bi-trash"></i></button></td></tr>`).join('');}
function renderPurchases(){document.getElementById('purchasesBody').innerHTML=PURCHASES_DATA.map(p=>`<tr><td><span class="mono" style="font-size:11.5px;color:var(--bl)">${p.po}</span></td><td><b>${p.sup}</b></td><td class="td-m">${p.items}</td><td><b class="mono">$${p.total.toFixed(2)}</b></td><td>${statusPill(p.st)}</td><td class="td-m mono">${p.date}</td><td><button class="btn-ghost btn-sm" onclick="toast('Opening PO...','info')"><i class="bi bi-eye"></i></button></td></tr>`).join('');}
function renderSuppliers(){document.getElementById('suppliersBody').innerHTML=SUPPLIERS_DATA.map(s=>`<tr><td><b>${s.co}</b></td><td>${s.cn}</td><td class="td-m mono">${s.ph}</td><td class="td-m">${s.em}</td><td class="mono">${s.p}</td><td>${s.active?'<span class="pill pill-s">Active</span>':'<span class="pill pill-m">Inactive</span>'}</td><td><button class="btn-ghost btn-sm"><i class="bi bi-pencil"></i></button></td></tr>`).join('');}

document.addEventListener('DOMContentLoaded',()=>{
  animateCounters();
  setTimeout(initDashCharts,120);
});
</script>
</body>
</html>