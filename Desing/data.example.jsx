// Shared mock data for the 3 dashboard variants.
// All variants render the same numbers — only the visual treatment differs.

const TEAM = {
  name: 'Halcones',
  city: 'Monterrey',
  abbrev: 'HMTY',
  founded: 2018,
};

const KPIS = [
  { id: 'players',  label: 'Jugadores activos',  value: 142, delta: '+8',  hint: 'vs. temporada pasada' },
  { id: 'tutors',   label: 'Tutores',            value: 118, delta: '+6',  hint: 'con acceso al portal' },
  { id: 'overdue',  label: 'Saldos vencidos',    value: '$48,210', delta: '−12%', hint: '17 cargos vencidos' },
  { id: 'paid',     label: 'Cobrado este mes',   value: '$182,450', delta: '+22%', hint: 'meta $200k' },
  { id: 'matches',  label: 'Partidos próximos',  value: 6, delta: '7 días', hint: 'siguiente: sáb 23' },
  { id: 'record',   label: 'Récord temporada',   value: '12–4–2', delta: '.667', hint: '18 partidos jugados' },
];

// Wins / Losses / Draws by category — drives the bar chart.
const RECORD_BY_CAT = [
  { cat: 'Sub-8',  w: 4, l: 1, d: 1 },
  { cat: 'Sub-10', w: 3, l: 0, d: 1 },
  { cat: 'Sub-12', w: 2, l: 2, d: 0 },
  { cat: 'Sub-14', w: 2, l: 1, d: 0 },
  { cat: 'Juvenil', w: 1, l: 0, d: 0 },
];

const UPCOMING_MATCHES = [
  { date: '23 MAY', time: '10:00', cat: 'Sub-10',  opp: 'Toros FC',      venue: 'Estadio Norte',  status: 'pending' },
  { date: '23 MAY', time: '12:30', cat: 'Sub-12',  opp: 'Águilas',       venue: 'Estadio Norte',  status: 'pending' },
  { date: '24 MAY', time: '09:00', cat: 'Sub-8',   opp: 'Pumas Jr.',     venue: 'Cancha Sur',     status: 'pending' },
  { date: '30 MAY', time: '11:00', cat: 'Sub-14',  opp: 'Lobos Marinos', venue: 'Visita',         status: 'pending' },
  { date: '06 JUN', time: '10:00', cat: 'Juvenil', opp: 'Cardenales',    venue: 'Estadio Norte',  status: 'pending' },
];

const RECENT_PAYMENTS = [
  { player: 'D. Ramírez',   concept: 'Inscripción 2026', amount: 1500, method: 'Transferencia', when: 'hace 2h' },
  { player: 'A. Mendoza',   concept: 'Mensualidad May',  amount: 850,  method: 'Efectivo',      when: 'hace 4h' },
  { player: 'L. Hernández', concept: 'Uniforme',         amount: 2200, method: 'Tarjeta',       when: 'ayer' },
  { player: 'M. Soto',      concept: 'Mensualidad May',  amount: 850,  method: 'Transferencia', when: 'ayer' },
  { player: 'R. Vega',      concept: 'Torneo Liga X',    amount: 600,  method: 'Efectivo',      when: 'hace 2d' },
];

const OVERDUE = [
  { player: 'J. Castillo',  concept: 'Mensualidad May',  amount: 850,  due: '15 may' },
  { player: 'P. Ortega',    concept: 'Inscripción',      amount: 1500, due: '01 may' },
  { player: 'N. Fuentes',   concept: 'Torneo Liga X',    amount: 600,  due: '10 may' },
  { player: 'K. Rivas',     concept: 'Mensualidad Abr',  amount: 850,  due: '15 abr' },
];

const QUICK_CONFIG = [
  { id: 'cats',     label: 'Categorías',      meta: '5 activas' },
  { id: 'seasons',  label: 'Temporadas',      meta: '2026 actual' },
  { id: 'concepts', label: 'Conceptos',       meta: '9 conceptos' },
  { id: 'team',     label: 'Equipo & Colores', meta: 'Halcones' },
];

const NAV = [
  { id: 'dashboard', label: 'Dashboard', group: null },
  { id: 'tutores',   label: 'Tutores',   group: 'EQUIPO' },
  { id: 'jugadores', label: 'Jugadores', group: 'EQUIPO' },
  { id: 'cargos',    label: 'Cargos',    group: 'FINANZAS' },
  { id: 'pagos',     label: 'Pagos',     group: 'FINANZAS' },
  { id: 'torneos',   label: 'Torneos',   group: 'COMPETENCIA' },
  { id: 'partidos',  label: 'Partidos',  group: 'COMPETENCIA' },
  { id: 'team',      label: 'Equipo & Colores', group: 'SISTEMA' },
];

const TODAY = new Date(2026, 4, 19); // 19 May 2026
const TODAY_STR_ES = TODAY.toLocaleDateString('es-MX', {
  weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
});
const TODAY_SHORT = TODAY.toLocaleDateString('es-MX', { day: '2-digit', month: 'short' });

// Total stats for chart axis
const MAX_GAMES = Math.max(...RECORD_BY_CAT.map(r => r.w + r.l + r.d));

Object.assign(window, {
  TEAM, KPIS, RECORD_BY_CAT, UPCOMING_MATCHES, RECENT_PAYMENTS,
  OVERDUE, QUICK_CONFIG, NAV, TODAY_STR_ES, TODAY_SHORT, MAX_GAMES,
});
