:root{--g:#1f6b40;--gd:#14452b;--gl:#e4f0e8;--bg:#faf7f0;--o:#f5a623;--ink:#1a2a20;--mut:#7b867f;--line:#eee8d9;--red:#d94b4b}
*{box-sizing:border-box}
body{margin:0;font-family:Inter,system-ui,sans-serif;background:var(--bg);color:var(--ink)}
a{color:inherit;text-decoration:none}
.grad{background:linear-gradient(160deg,#2b8a57,var(--gd))}
.btn{display:block;width:100%;padding:16px;border:0;border-radius:16px;font-weight:700;font-size:15px;font-family:inherit;color:#fff;text-align:center;cursor:pointer;background:linear-gradient(#2b8a57,var(--gd))}
.btn.or{background:var(--o);color:var(--ink)}
.btn.out{background:#fff;color:var(--g);border:2px solid var(--g)}
.btn.sm{display:inline-block;width:auto;padding:8px 14px;border-radius:10px;font-size:13px}
.btn.red{background:#fff;color:var(--red);border:2px solid var(--red)}
.card{background:#fff;border:1px solid var(--line);border-radius:20px;padding:18px}
.badge{display:inline-block;padding:4px 10px;border-radius:99px;font-size:11px;font-weight:700;white-space:nowrap;line-height:1.3;vertical-align:middle}
.badge.green{background:var(--gl);color:var(--g)}.badge.red{background:#fde4e4;color:var(--red)}
.badge.yellow{background:#fff0c9;color:#8a5a00}.badge.blue{background:#e1ecf8;color:#2b5d9b}.badge.gray{background:#eee8dc;color:#666}
.mut{color:var(--mut);font-size:13px}.green{color:var(--g)}.b{font-weight:700}
input,select,textarea{width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:12px;background:var(--bg);font-size:14px;font-family:inherit}
label{display:block;font-size:12px;font-weight:700;margin:12px 0 6px}
.alert{padding:12px 14px;border-radius:14px;font-size:13px;margin:12px 0}
.alert.ok{background:var(--gl);color:var(--g)}.alert.warn{background:#fff0d3;color:#7a4b00}.alert.err{background:#fde4e4;color:var(--red)}
.row{display:flex;justify-content:space-between;align-items:center;gap:10px}
.tabs{display:flex;gap:8px;flex-wrap:wrap}
.tab{padding:9px 18px;border-radius:99px;background:#fff;border:1px solid var(--line);font-weight:700;font-size:13px;color:var(--mut)}
.tab.on{background:var(--g);color:#fff;border-color:var(--g)}
/* Pelanggan (mobile) */
.m{max-width:430px;margin:0 auto;min-height:100vh;padding:0 20px 110px}
.m .head{margin:0 -20px 18px;padding:34px 24px 26px;color:#fff;border-radius:0 0 28px 28px}
.m .head h1{margin:0;font-size:22px}.m .head p{margin:4px 0 0;font-size:13px;opacity:.85}
.m .card{margin-bottom:12px}
.item{display:flex;gap:14px;align-items:center}
.ico{width:74px;height:74px;border-radius:16px;background:#fff0d3;display:grid;place-items:center;font-size:34px;flex:none}
.item .info{flex:1;min-width:0}.item .row h3{min-width:0;overflow-wrap:anywhere}.item .row .badge{flex:none}.item h3{margin:0 0 2px;font-size:16px}
.qty{display:inline-flex;align-items:center;gap:12px;background:var(--gl);border-radius:99px;padding:4px}
.qty button,.plus{width:28px;height:28px;border-radius:50%;border:0;background:var(--g);color:#fff;font-size:16px;cursor:pointer}
.qty button.m1{background:#fff;color:var(--g)}
.plus{width:38px;height:38px;font-size:20px}.plus:disabled{background:#ccc}
.bar{position:fixed;left:50%;transform:translateX(-50%);bottom:18px;width:calc(100% - 40px);max-width:390px;background:var(--gd);color:#fff;border-radius:20px;padding:12px 14px 12px 20px;display:flex;justify-content:space-between;align-items:center}
.bar .btn{width:auto;padding:14px 22px}
.line{display:flex;justify-content:space-between;padding:7px 0}
.total{font-size:26px;font-weight:800;color:var(--g)}
.pay{display:flex;gap:14px;align-items:center;cursor:pointer;border:2px solid var(--line);border-radius:18px;padding:14px;margin-bottom:10px;background:#fff}
.pay input{width:auto}.pay:has(input:checked){border-color:var(--g);background:#f0f7f2}
.steps{display:flex;justify-content:space-between;margin:18px 0 4px;text-align:center;font-size:12px;font-weight:700}
.dot{width:34px;height:34px;border-radius:50%;margin:0 auto 6px;display:grid;place-items:center;border:2px solid var(--line);background:#fff;color:var(--mut)}
.dot.on{background:var(--g);color:#fff;border-color:var(--g)}
.stars{display:flex;justify-content:center;gap:8px;flex-direction:row-reverse}
.stars input{display:none}.stars label{font-size:44px;color:#e4dfd0;cursor:pointer;margin:0}
.stars input:checked~label,.stars label:hover,.stars label:hover~label{color:var(--o)}
.qris{border:2px dashed var(--g);border-radius:18px;padding:22px;text-align:center;color:var(--mut);font-size:13px}
/* Login */
.login{display:grid;grid-template-columns:1fr 1fr;min-height:100vh}
.login .l{color:#fff;padding:110px 64px}.login .l h1{font-size:44px;margin:30px 0 4px}
.login .r{display:grid;place-items:center}.login .r .card{width:440px;max-width:92vw;padding:36px 40px;border-radius:28px}
.logo{width:72px;height:72px;border-radius:50%;background:#fff;display:grid;place-items:center;font-size:36px}
.login ul{list-style:none;padding:0;margin:40px 0}.login li{margin:20px 0}
/* Admin */
.adm{display:grid;grid-template-columns:240px 1fr;height:100vh;overflow:hidden}
.side{background:var(--gd);color:#fff;padding:30px 16px;display:flex;flex-direction:column;height:100vh;overflow-y:auto}
.side .brand{display:flex;gap:12px;align-items:center;padding:0 14px 36px}.side .logo{width:44px;height:44px;font-size:22px}
.side nav a{display:block;padding:14px 16px;border-radius:14px;margin-bottom:6px}
.side nav a.on{background:rgba(255,255,255,.14);font-weight:700}
.side .me{margin-top:auto;background:rgba(255,255,255,.12);border-radius:16px;padding:14px;display:flex;gap:12px;align-items:center}
.av{width:38px;height:38px;border-radius:50%;background:var(--o);color:var(--ink);display:grid;place-items:center;font-weight:800;flex:none}
.main{padding:40px 32px;height:100vh;overflow-y:auto;scrollbar-width:thin;scrollbar-color:#c2c9c4 transparent}
.main::-webkit-scrollbar{width:8px}
.main::-webkit-scrollbar-track{background:transparent}
.main::-webkit-scrollbar-thumb{background:#c2c9c4;border-radius:99px}
.main::-webkit-scrollbar-thumb:hover{background:#9aa39d}
.main h1{margin:0 0 4px;font-size:28px}
.grid2{display:grid;grid-template-columns:1fr 360px;gap:18px;margin-top:20px;align-items:start}
.tbl{width:100%;border-collapse:collapse}.tbl.fx{table-layout:fixed}.tbl th{font-size:11px;color:var(--mut);text-align:left;padding:10px;letter-spacing:.05em;white-space:nowrap;vertical-align:middle}
.tbl td{padding:12px 10px;border-top:1px solid var(--line);vertical-align:middle;text-align:left}
.tbl td.nm{overflow-wrap:anywhere;line-height:1.35}.tbl td.nw{white-space:nowrap}
.tbl .c-menu{width:34%}.tbl .c-kat{width:15%}.tbl .c-harga{width:17%}.tbl .c-stok{width:18%}.tbl .c-qty{width:16%}.tbl .c-aksi{width:16%}
.grid2>*{min-width:0}.tbl tr.sel td{background:#f0f7f2}
.ord{display:flex;gap:16px;align-items:center;margin-bottom:12px;padding:16px}.ord.sel{border:2px solid var(--g)}
.meja{width:56px;height:56px;border-radius:14px;background:var(--gl);color:var(--g);display:grid;place-items:center;font-weight:800;font-size:20px;flex:none}
.kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:20px}.kpis b{font-size:24px;display:block}
.chart{display:flex;align-items:flex-end;gap:16px;height:260px;padding-top:10px}
.chart div{flex:1;text-align:center;font-size:12px;font-weight:700;display:flex;flex-direction:column;justify-content:flex-end;height:100%}
.chart i{display:block;background:#c0e0cb;border-radius:10px 10px 0 0;margin-bottom:6px}.chart i.top{background:linear-gradient(var(--g),var(--gd))}
.prog{display:flex;height:14px;border-radius:99px;overflow:hidden;margin:12px 0}
.top4 div{display:flex;justify-content:space-between;background:var(--bg);padding:12px 14px;border-radius:12px;margin-bottom:8px;font-weight:700}
.star{color:var(--o)}
@media(max-width:900px){.adm{grid-template-columns:1fr;height:auto;overflow:visible}.login{grid-template-columns:1fr}.grid2{grid-template-columns:1fr}.kpis{grid-template-columns:1fr 1fr}.side{flex-direction:row;overflow:auto;height:auto}.main{height:auto;overflow:visible}}

.mejabox{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px}.mejabox .badge{font-size:12px}.mejabox .none{font-size:12px;color:var(--mut)}
.alert.warnbox{background:#fff0d3;color:#7a4b00;margin:8px 0 0}
.stat{display:flex;align-items:center;justify-content:space-between;gap:10px}