// STADIUM — bold sport-inspired dashboard.
// Dark by default, big jersey-style numbers, team color as primary accent.
// Display font for numbers (Anton), grotesque for UI (Manrope), mono for tabular.

const StadiumDashboard = ({ primary, secondary, dark }) => {
  const [active, setActive] = React.useState('dashboard');
  const [search, setSearch] = React.useState('');

  const fg     = dark ? '#f5f5f4' : '#0c0c0d';
  const bg     = dark ? '#0a0a0b' : '#f5f4f0';
  const panel  = dark ? '#111113' : '#ffffff';
  const sub    = dark ? '#26262a' : '#e6e3da';
  const muted  = dark ? '#7a7a82' : '#6b6963';
  const line   = dark ? '#1d1d20' : '#e6e3da';
  const accent = primary;
  const accent2 = secondary;

  // Helper: status pill colors per the spec
  const STATUS_COLORS = {
    pending:   dark ? '#3b82f6' : '#2563eb',
    won:       '#16a34a',
    lost:      '#dc2626',
    draw:      '#ca8a04',
    cancelled: '#71717a',
  };

  const css = `
    .sd { font-family: 'Manrope', ui-sans-serif, system-ui, sans-serif;
          color: ${fg}; background: ${bg}; height: 100%; display: grid;
          grid-template-columns: 220px 1fr; font-size: 13px; letter-spacing: -0.005em; }
    .sd-display { font-family: 'Anton', 'Manrope', sans-serif; font-weight: 400; letter-spacing: 0.02em; }
    .sd-mono { font-family: 'JetBrains Mono', ui-monospace, monospace; font-variant-numeric: tabular-nums; }

    /* SIDEBAR ------------------------------------------------- */
    .sd-side { background: ${dark ? '#070708' : '#0c0c0d'}; color: #e5e5e5;
               display: flex; flex-direction: column; border-right: 1px solid ${dark ? '#1a1a1c' : 'transparent'}; }
    .sd-brand { padding: 16px 18px 18px; display:flex; align-items:center; gap:10px;
                border-bottom: 1px solid #1a1a1c; }
    .sd-crest { width: 32px; height: 32px; border-radius: 6px; background: ${accent};
                position: relative; display: grid; place-items: center;
                color: #fff; font-weight: 800; font-size: 11px; letter-spacing: 0.05em; }
    .sd-crest::after { content: ''; position: absolute; inset: 4px; border: 1.5px solid rgba(255,255,255,.35); border-radius: 3px; }
    .sd-brand-name { font-family: 'Anton', sans-serif; font-size: 16px; letter-spacing: 0.06em; text-transform: uppercase; }
    .sd-brand-sub { font-size: 10px; color: #8a8a92; letter-spacing: 0.12em; text-transform: uppercase; margin-top: 1px; }

    .sd-nav { padding: 10px 8px; flex: 1; overflow: auto; }
    .sd-grp { font-size: 9.5px; letter-spacing: 0.14em; color: #555560; padding: 14px 10px 6px; text-transform: uppercase; font-weight: 700; }
    .sd-nav-item { display:flex; align-items:center; gap:10px; padding: 7px 10px; border-radius:6px;
                   color: #b8b8c0; font-size: 12.5px; font-weight: 500; cursor: pointer;
                   border-left: 2px solid transparent; margin-left: -2px; }
    .sd-nav-item:hover { background: #16161a; color: #fff; }
    .sd-nav-item.active { background: ${accent}1f; color: #fff; border-left-color: ${accent}; }
    .sd-nav-dot { width:5px; height:5px; border-radius:50%; background: currentColor; opacity:.6; }

    .sd-user { display:flex; align-items:center; gap:10px; padding: 12px 14px; border-top: 1px solid #1a1a1c; }
    .sd-avatar { width:30px; height:30px; border-radius:50%; background: ${accent2}; display:grid; place-items:center;
                 color:#fff; font-weight:700; font-size:11px; }
    .sd-user-name { font-size: 12px; color:#e5e5e5; font-weight:600; }
    .sd-user-sub { font-size: 10.5px; color:#7a7a82; }

    /* MAIN ---------------------------------------------------- */
    .sd-main { display: flex; flex-direction: column; min-width: 0; overflow: hidden; }
    .sd-top { display:flex; align-items:center; justify-content:space-between;
              padding: 14px 24px; border-bottom: 1px solid ${line}; background: ${bg}; }
    .sd-top-l { display:flex; align-items:baseline; gap: 16px; min-width: 0; }
    .sd-h1 { font-family:'Anton'; font-size: 26px; letter-spacing: 0.04em; text-transform: uppercase; white-space: nowrap; }
    .sd-date { font-size: 11px; color: ${muted}; letter-spacing: 0.08em; text-transform: uppercase; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sd-search { display:flex; align-items:center; gap:8px; padding: 7px 12px;
                 background: ${panel}; border: 1px solid ${line}; border-radius: 8px; width: 280px; }
    .sd-search input { background:transparent; border:0; outline:0; color:${fg}; font:inherit; flex:1; min-width:0; }
    .sd-search input::placeholder { color: ${muted}; }
    .sd-top-btn { padding: 7px 14px; background: ${accent}; color:#fff; border:0; border-radius:8px;
                  font: 600 12px 'Manrope'; letter-spacing:0.03em; cursor:pointer; text-transform: uppercase; white-space: nowrap; flex: 0 0 auto; }
    .sd-top-r { display:flex; gap:10px; align-items:center; flex: 0 0 auto; }

    .sd-content { padding: 18px 24px; overflow:auto; flex:1; display:grid;
                  grid-template-columns: 1fr 1fr 1fr; gap: 14px; align-content: start; }

    /* CARDS --------------------------------------------------- */
    .sd-card { background: ${panel}; border: 1px solid ${line}; border-radius: 10px; padding: 16px; min-width: 0; }
    .sd-card-h { display:flex; align-items:center; justify-content:space-between; margin-bottom: 12px; }
    .sd-card-title { font-size: 10.5px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:${muted}; }
    .sd-card-link { font-size: 11px; color: ${accent}; cursor:pointer; font-weight:600; letter-spacing: 0.04em; text-transform: uppercase; }

    /* KPI strip */
    .sd-kpis { grid-column: 1 / -1; display:grid; grid-template-columns: repeat(6, 1fr); gap: 12px; }
    .sd-kpi { background: ${panel}; border: 1px solid ${line}; border-radius: 10px; padding: 14px 16px;
              position:relative; overflow:hidden; min-width:0; }
    .sd-kpi-side { position:absolute; left:0; top:0; bottom:0; width: 3px; background: ${accent}; opacity:.6; }
    .sd-kpi-label { font-size: 9.5px; letter-spacing:0.14em; color:${muted}; text-transform:uppercase; font-weight:700; }
    .sd-kpi-value { font-family:'Anton'; font-size: 34px; line-height: 1.1; margin-top: 6px;
                    color: ${fg}; letter-spacing: 0.02em; }
    .sd-kpi-meta { font-size: 10.5px; color:${muted}; margin-top: 2px; }
    .sd-kpi-delta { display:inline-block; font: 600 10.5px 'JetBrains Mono'; padding: 1px 6px; border-radius: 4px;
                    background: ${dark ? '#1a3a25' : '#dcfce7'}; color: ${dark ? '#86efac' : '#15803d'}; margin-left: 6px; }

    /* CHART */
    .sd-chart-wrap { grid-column: span 2; }
    .sd-chart { display:grid; grid-template-columns: 64px 1fr; gap: 14px; align-items: stretch; min-height: 220px; }
    .sd-chart-y { display:flex; flex-direction: column; justify-content: space-between; padding: 6px 0;
                  font: 500 10px 'JetBrains Mono'; color: ${muted}; text-align: right; }
    .sd-chart-bars { display:grid; grid-template-columns: repeat(${RECORD_BY_CAT.length}, 1fr); gap: 18px;
                     align-items: end; padding: 6px 0; border-left: 1px solid ${line}; padding-left: 14px;
                     position: relative; }
    .sd-chart-bars::before { content:''; position:absolute; left: 14px; right:0; top: 50%; height:1px;
                             background: ${dark ? '#1a1a1c' : '#eeebe1'}; }
    .sd-bar-col { display:flex; flex-direction: column; align-items:center; gap: 6px; height: 100%; }
    .sd-bar-stack { width: 100%; max-width: 38px; display:flex; flex-direction: column-reverse; height: 180px;
                    gap: 2px; }
    .sd-bar { width: 100%; }
    .sd-bar-w { background: ${accent}; }
    .sd-bar-d { background: ${accent2}; }
    .sd-bar-l { background: ${dark ? '#3a3a40' : '#d4d0c6'}; }
    .sd-bar-label { font: 700 10px 'Manrope'; color: ${muted}; letter-spacing: 0.06em; text-transform: uppercase; }
    .sd-chart-legend { display:flex; gap: 14px; margin-top: 10px; font-size: 11px; color: ${muted}; }
    .sd-legend-sw { width: 10px; height: 10px; border-radius:2px; display:inline-block; margin-right: 6px; vertical-align: middle; }

    /* QUICK CONFIG */
    .sd-qc-row { display:flex; justify-content:space-between; align-items:center; padding: 10px 0;
                 border-bottom: 1px dashed ${line}; cursor:pointer; }
    .sd-qc-row:last-child { border-bottom: 0; }
    .sd-qc-row:hover .sd-qc-label { color: ${accent}; }
    .sd-qc-label { font-weight: 600; font-size: 13px; }
    .sd-qc-meta { font: 500 11px 'JetBrains Mono'; color: ${muted}; }
    .sd-qc-arrow { color: ${muted}; }

    /* MATCH LIST */
    .sd-match { display:grid; grid-template-columns: 56px 1fr auto; gap:12px; padding: 10px 0;
                border-bottom: 1px solid ${line}; align-items:center; }
    .sd-match:last-child { border-bottom: 0; }
    .sd-match-date { font: 700 14px 'Anton'; letter-spacing: 0.04em; color: ${accent}; line-height: 1.1; }
    .sd-match-time { font: 500 10.5px 'JetBrains Mono'; color: ${muted}; }
    .sd-match-opp { font-weight: 700; font-size: 13px; }
    .sd-match-meta { font-size: 11px; color: ${muted}; margin-top: 1px; }
    .sd-match-cat { font: 700 9.5px 'Manrope'; letter-spacing: 0.1em; text-transform: uppercase;
                   background: ${dark ? '#1a1a1c' : '#eeebe1'}; padding: 3px 7px; border-radius:4px; color: ${fg}; }

    /* PAYMENTS list */
    .sd-pay { display:grid; grid-template-columns: 1fr auto; gap:8px; padding: 9px 0;
              border-bottom: 1px solid ${line}; align-items:center; }
    .sd-pay:last-child { border-bottom: 0; }
    .sd-pay-name { font-size: 12.5px; font-weight: 600; }
    .sd-pay-sub { font-size: 10.5px; color: ${muted}; margin-top: 1px; }
    .sd-pay-amt { font: 700 13px 'JetBrains Mono'; color: ${fg}; }
    .sd-pay-when { font-size: 10px; color: ${muted}; text-align: right; margin-top: 1px; }

    /* OVERDUE */
    .sd-overdue-card { border-color: ${dark ? '#4a1d1d' : '#fecaca'}; background: ${dark ? '#1a0e0e' : '#fef2f2'}; }
    .sd-overdue { display:grid; grid-template-columns: 1fr auto auto; gap:10px; padding: 8px 0; align-items:center;
                  border-bottom: 1px dashed ${dark ? '#3a1818' : '#fecaca'}; }
    .sd-overdue:last-child { border-bottom:0; }
    .sd-overdue-name { font-size: 12.5px; font-weight: 600; }
    .sd-overdue-sub { font-size: 10.5px; color: ${muted}; }
    .sd-overdue-amt { font: 700 12.5px 'JetBrains Mono'; color: ${dark ? '#fca5a5' : '#b91c1c'}; }
    .sd-overdue-due { font: 600 10px 'JetBrains Mono'; color: ${muted}; }
  `;

  const totalGames = MAX_GAMES;

  return (
    <div className="sd">
      <style>{css}</style>

      {/* Sidebar */}
      <aside className="sd-side">
        <div className="sd-brand">
          <div className="sd-crest">{TEAM.abbrev.slice(0,2)}</div>
          <div>
            <div className="sd-brand-name">{TEAM.name}</div>
            <div className="sd-brand-sub">{TEAM.city} · est. {TEAM.founded}</div>
          </div>
        </div>
        <nav className="sd-nav">
          {NAV.map((item, i) => {
            const prev = NAV[i - 1];
            const showGroup = item.group && item.group !== prev?.group;
            return (
              <React.Fragment key={item.id}>
                {showGroup && <div className="sd-grp">— {item.group} —</div>}
                <div
                  className={`sd-nav-item ${active === item.id ? 'active' : ''}`}
                  onClick={() => setActive(item.id)}
                >
                  <span className="sd-nav-dot" />
                  {item.label}
                </div>
              </React.Fragment>
            );
          })}
        </nav>
        <div className="sd-user">
          <div className="sd-avatar">CB</div>
          <div style={{ flex: 1 }}>
            <div className="sd-user-name">Coach Bravo</div>
            <div className="sd-user-sub">Cerrar sesión</div>
          </div>
        </div>
      </aside>

      {/* Main */}
      <main className="sd-main">
        <div className="sd-top">
          <div className="sd-top-l">
            <div className="sd-h1">Dashboard</div>
            <div className="sd-date">{TODAY_STR_ES}</div>
          </div>
          <div className="sd-top-r">
            <div className="sd-search">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke={muted} strokeWidth="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
              <input placeholder="Buscar jugador, tutor…" value={search} onChange={e => setSearch(e.target.value)} />
            </div>
            <button className="sd-top-btn">+ Nuevo cargo</button>
          </div>
        </div>

        <div className="sd-content">
          {/* KPI strip */}
          <div className="sd-kpis">
            {KPIS.map(k => (
              <div key={k.id} className="sd-kpi">
                <div className="sd-kpi-side" />
                <div className="sd-kpi-label">{k.label}</div>
                <div className="sd-kpi-value">{k.value}</div>
                <div className="sd-kpi-meta">
                  {k.hint}
                  <span className="sd-kpi-delta">{k.delta}</span>
                </div>
              </div>
            ))}
          </div>

          {/* Chart */}
          <div className="sd-card sd-chart-wrap">
            <div className="sd-card-h">
              <div className="sd-card-title">Récord por categoría · Temporada 2026</div>
              <div className="sd-card-link">Ver torneos →</div>
            </div>
            <div className="sd-chart">
              <div className="sd-chart-y">
                <span>{totalGames}</span>
                <span>{Math.round(totalGames/2)}</span>
                <span>0</span>
              </div>
              <div className="sd-chart-bars">
                {RECORD_BY_CAT.map(r => {
                  const h = 180;
                  const total = r.w + r.l + r.d;
                  const pxW = (r.w / totalGames) * h;
                  const pxD = (r.d / totalGames) * h;
                  const pxL = (r.l / totalGames) * h;
                  return (
                    <div key={r.cat} className="sd-bar-col">
                      <div className="sd-bar-stack">
                        {r.l > 0 && <div className="sd-bar sd-bar-l" style={{ height: pxL }} />}
                        {r.d > 0 && <div className="sd-bar sd-bar-d" style={{ height: pxD }} />}
                        {r.w > 0 && <div className="sd-bar sd-bar-w" style={{ height: pxW }} />}
                      </div>
                      <div className="sd-bar-label">{r.cat}</div>
                    </div>
                  );
                })}
              </div>
            </div>
            <div className="sd-chart-legend">
              <span><span className="sd-legend-sw" style={{ background: accent }} /> Ganados</span>
              <span><span className="sd-legend-sw" style={{ background: accent2 }} /> Empates</span>
              <span><span className="sd-legend-sw" style={{ background: dark ? '#3a3a40' : '#d4d0c6' }} /> Perdidos</span>
            </div>
          </div>

          {/* Quick config */}
          <div className="sd-card">
            <div className="sd-card-h">
              <div className="sd-card-title">Configuración rápida</div>
            </div>
            {QUICK_CONFIG.map(q => (
              <div key={q.id} className="sd-qc-row">
                <div>
                  <div className="sd-qc-label">{q.label}</div>
                  <div className="sd-qc-meta">{q.meta}</div>
                </div>
                <span className="sd-qc-arrow">→</span>
              </div>
            ))}
          </div>

          {/* Upcoming matches */}
          <div className="sd-card">
            <div className="sd-card-h">
              <div className="sd-card-title">Próximos partidos</div>
              <div className="sd-card-link">Ver todos →</div>
            </div>
            {UPCOMING_MATCHES.slice(0, 4).map((m, i) => (
              <div key={i} className="sd-match">
                <div>
                  <div className="sd-match-date">{m.date}</div>
                  <div className="sd-match-time">{m.time}</div>
                </div>
                <div>
                  <div className="sd-match-opp">vs. {m.opp}</div>
                  <div className="sd-match-meta">{m.venue}</div>
                </div>
                <div className="sd-match-cat">{m.cat}</div>
              </div>
            ))}
          </div>

          {/* Recent payments */}
          <div className="sd-card">
            <div className="sd-card-h">
              <div className="sd-card-title">Pagos recientes</div>
              <div className="sd-card-link">Historial →</div>
            </div>
            {RECENT_PAYMENTS.slice(0, 4).map((p, i) => (
              <div key={i} className="sd-pay">
                <div>
                  <div className="sd-pay-name">{p.player}</div>
                  <div className="sd-pay-sub">{p.concept} · {p.method}</div>
                </div>
                <div>
                  <div className="sd-pay-amt">${p.amount.toLocaleString()}</div>
                  <div className="sd-pay-when">{p.when}</div>
                </div>
              </div>
            ))}
          </div>

          {/* Overdue */}
          <div className="sd-card sd-overdue-card">
            <div className="sd-card-h">
              <div className="sd-card-title" style={{ color: dark ? '#fca5a5' : '#b91c1c' }}>Saldos vencidos · {OVERDUE.length}</div>
              <div className="sd-card-link" style={{ color: dark ? '#fca5a5' : '#b91c1c' }}>Cobrar →</div>
            </div>
            {OVERDUE.map((o, i) => (
              <div key={i} className="sd-overdue">
                <div>
                  <div className="sd-overdue-name">{o.player}</div>
                  <div className="sd-overdue-sub">{o.concept}</div>
                </div>
                <div className="sd-overdue-amt">${o.amount.toLocaleString()}</div>
                <div className="sd-overdue-due">venció {o.due}</div>
              </div>
            ))}
          </div>
        </div>
      </main>
    </div>
  );
};

window.StadiumDashboard = StadiumDashboard;
