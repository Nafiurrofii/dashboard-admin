@extends('layouts.dashboard')

@section('title', 'Analytics Dashboard')

@section('content')
<div id="analytics-app" class="pb-8"></div>

@push('scripts')
<script>
(() => {
/* ═══════════════════════════════════════════════════════════════
   ✏️  DATA SOURCE
   ═══════════════════════════════════════════════════════════════ */
const DATA = {
  hero: {
    greeting:   'Good Afternoon Cameron ☀️',
    subtitle:   "Stay updated with your store's performance today. Get a quick snapshot of key statistics.",
    btnLabel:   'View Full Report →',
    illustration: '🏃',
  },
  keyInsights: {
    title:        'Key Insights',
    label:        'All-time Revenue',
    value:        '$395.7k',
    changePct:    '+2.7%',
    changeDir:    'up',
    bars: [
      { label:'Asia',   color:'#1e6b52', pct:45 },
      { label:'USA',    color:'#c8f567', pct:35 },
      { label:'Europe', color:'#f59e0b', pct:20 },
    ],
  },
  websiteVisits: {
    title:       'Website Visits',
    value:       '$395.7k',
    changePct:   '+18%',
    changeDir:   'up',
    compareLabel:'than last year',
    yearOptions: [2026, 2025, 2024],
    sites: ['Site A', 'Site B'],
    months:  ['Jan','Feb','Mar','APR','MAY','JUN','JUL','AUG','SEP','OCT','NOV','DEC'],
    siteAData: [3500,4200,3800,5100,4600,6200,5800,7400,6100,5500,6800,5200],
    siteBData: [2100,2800,2400,3300,3000,4100,3700,5000,4200,3600,4500,3500],
  },
  currentVisits: {
    title: 'Current Visits',
    total: 2458,
    segments: [
      { label:'America', value:1650, color:'#1e6b52', changePct:'+4.7%', changeDir:'up'   },
      { label:'Asia',    value:350,  color:'#f59e0b', changePct:'+2.1%', changeDir:'up'   },
      { label:'Europe',  value:498,  color:'#c8f567', changePct:'-1.7%', changeDir:'down' },
    ],
  },
  stats: [
    { label: 'Visitor', value: '126,426', changePct: '+1.2%', changeDir: 'up', vsLabel: 'vs last month', icon: '👤', iconBg: '#e8f5f0' },
    { label: 'Conversion Rate', value: '5.3%', changePct: '-1.5%', changeDir: 'down', vsLabel: 'vs last month', icon: '🛒', iconBg: '#fef9c3' },
    { label: 'Ad Campaign Clicks', value: '11,510', changePct: '+1.9%', changeDir: 'up', vsLabel: 'vs last month', icon: '📦', iconBg: '#ede9fe' },
  ],
  campaigns: [
    { name:'Instagram', users:'8.49k users', icon:'📸', status:'Running',   statusColor:'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400'  },
    { name:'Google',    users:'9.12k users', icon:'🔍', status:'Paused',    statusColor:'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400'},
    { name:'Facebook',  users:'6.98k users', icon:'👥', status:'Stopped',   statusColor:'bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400'      },
    { name:'Twitter',   users:'8.92k users', icon:'🐦', status:'Completed', statusColor:'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400'},
  ],
  trafficData: {
    columns: ['Source', 'Visits', 'Bounce Rate', 'Goal (%)'],
    rows: [
      { source:'Direct',         visits:1300, bounceRate:'30%', goal:80,  goalColor:'#f59e0b' },
      { source:'Email Campaign', visits:5000, bounceRate:'45%', goal:40,  goalColor:'#c8f567' },
      { source:'Organic',        visits:3000, bounceRate:'10%', goal:55,  goalColor:'#1e6b52' },
      { source:'Social Media',   visits:2100, bounceRate:'22%', goal:70,  goalColor:'#60a5fa' },
      { source:'Referral',       visits:890,  bounceRate:'38%', goal:30,  goalColor:'#f87171' },
    ],
    itemsPerPageOptions: [3, 5, 10],
    defaultItemsPerPage: 3,
  },
};

const fmt = n => typeof n === 'number' ? n.toLocaleString() : n;

const changeBadge = (dir, pct, xs = false) => {
  const sz  = xs ? 'text-[10px] px-1.5 py-0.5' : 'text-[11px] px-2 py-0.5';
  const cls = dir === 'up'
    ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400'
    : 'bg-red-100 dark:bg-red-900/30 text-red-500 dark:text-red-400';
  return `<span class="inline-flex items-center rounded-full font-semibold ${sz} ${cls}">${pct}</span>`;
};

const card = (cls='', inner='') =>
  `<div class="bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-[0_2px_12px_rgba(0,0,0,.06)] dark:shadow-none border border-white/80 dark:border-gray-800 fu transition-colors duration-300 ${cls}">${inner}</div>`;

let tableState = {
  page:         1,
  perPage:      DATA.trafficData.defaultItemsPerPage,
  search:       '',
  selected:     new Set(),
};

function renderApp() {
  const { hero, keyInsights, websiteVisits, currentVisits, stats, campaigns, trafficData } = DATA;

  let html = `
  <div class="flex flex-wrap items-center justify-between gap-3 mb-5 fu">
    <div>
      <h1 class="text-xl font-bold text-gray-800 dark:text-gray-100">Analytics</h1>
      <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">Overview & Insights</p>
    </div>
  </div>`;

  /* ─ ROW 1: Hero + Key Insights ─ */
  html += `<div class="grid grid-cols-1 lg:grid-cols-5 gap-4 mb-4">`;

  // Hero
  html += `
  <div class="lg:col-span-3 rounded-2xl p-6 fu d1 flex items-center justify-between overflow-hidden relative"
       style="background:linear-gradient(135deg,#1e6b52 0%,#163f32 100%)">
    <div class="absolute -top-10 -right-10 w-48 h-48 rounded-full opacity-10 bg-accent pointer-events-none"></div>
    <div class="relative z-10 max-w-xs">
      <h2 class="text-xl sm:text-2xl font-extrabold text-white leading-snug">${hero.greeting}</h2>
      <p class="text-sm text-green-200/80 mt-2 leading-relaxed">${hero.subtitle}</p>
      <button class="mt-5 bg-accent text-brand-d dark:text-gray-900 font-bold text-xs px-4 py-2.5 rounded-xl hover:brightness-105 transition-all">
        ${hero.btnLabel}
      </button>
    </div>
    <div class="text-[80px] leading-none select-none hidden sm:block relative z-10 opacity-90">${hero.illustration}</div>
  </div>`;

  // Key Insights
  const barsHTML = keyInsights.bars.map(b => `<div class="h-2.5 rounded-full" style="width:${b.pct}%;background:${b.color}"></div>`).join('');
  const legendHTML = keyInsights.bars.map(b => `<span class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400"><span class="w-2 h-2 rounded-full" style="background:${b.color}"></span>${b.label}</span>`).join('');

  html += card('lg:col-span-2 d2', `
    <div class="flex items-center justify-between mb-4">
      <p class="font-bold text-gray-800 dark:text-gray-200">${keyInsights.title}</p>
      <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 text-lg leading-none">⋯</button>
    </div>
    <p class="text-xs text-gray-400 mb-1">${keyInsights.label}</p>
    <div class="flex items-center gap-2 mb-4">
      <span class="font-mono text-2xl font-extrabold text-gray-800 dark:text-gray-100">${keyInsights.value}</span>
      ${changeBadge(keyInsights.changeDir, keyInsights.changePct)}
    </div>
    <div class="flex gap-1 rounded-full overflow-hidden h-2.5 bg-gray-100 dark:bg-gray-800 mb-3">${barsHTML}</div>
    <div class="flex flex-wrap gap-3">${legendHTML}</div>
  `);

  html += `</div>`;

  /* ─ ROW 2: Website Visits + Current Visits ─ */
  html += `<div class="grid grid-cols-1 lg:grid-cols-5 gap-4 mb-4">`;

  // Year select + site legend
  const yearOpts = websiteVisits.yearOptions.map((y,i) => `<option${i===0?' selected':''}>${y}</option>`).join('');
  const siteLegend = websiteVisits.sites.map((s,i) => `<span class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400"><span class="w-2 h-2 rounded-full" style="background:${i===0?'#1e6b52':'#c8f567'}"></span>${s}</span>`).join('');

  html += card('lg:col-span-3 d3', `
    <div class="flex flex-wrap items-start justify-between gap-2 mb-4">
      <div>
        <p class="font-bold text-gray-800 dark:text-gray-200">${websiteVisits.title}</p>
        <div class="flex items-center gap-2 mt-1">
          <span class="font-mono text-2xl font-extrabold text-gray-800 dark:text-gray-100">${websiteVisits.value}</span>
          ${changeBadge(websiteVisits.changeDir, websiteVisits.changePct)}
          <span class="text-xs text-gray-400">${websiteVisits.compareLabel}</span>
        </div>
      </div>
      <div class="flex items-center gap-3">
        <div class="flex gap-2">${siteLegend}</div>
        <select class="border border-gray-100 dark:border-gray-700 rounded-xl px-2.5 py-1.5 text-xs font-semibold text-gray-600 dark:text-gray-300 bg-white dark:bg-gray-800 outline-none cursor-pointer">${yearOpts}</select>
      </div>
    </div>
    <div class="h-48"><canvas id="visitsChart"></canvas></div>
  `);

  // Donut
  const donutLegendHTML = currentVisits.segments.map(s => `
    <div class="flex items-center gap-2">
      <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:${s.color}"></span>
      <span class="flex-1 text-xs font-medium text-gray-700 dark:text-gray-300">${s.label}</span>
      <span class="font-mono font-bold text-xs text-gray-800 dark:text-gray-100">${fmt(s.value)}</span>
      ${changeBadge(s.changeDir, s.changePct, true)}
    </div>`).join('');

  html += card('lg:col-span-2 d4', `
    <p class="font-bold text-gray-800 dark:text-gray-200 mb-4">${currentVisits.title}</p>
    <div class="relative w-36 h-36 mx-auto">
      <canvas id="donutChart"></canvas>
      <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
        <span class="text-xs text-gray-400">Total</span>
        <span class="font-mono font-extrabold text-xl text-gray-800 dark:text-gray-100">${fmt(currentVisits.total)}</span>
      </div>
    </div>
    <div class="mt-5 flex flex-col gap-3">${donutLegendHTML}</div>
  `);

  html += `</div>`;

  /* ─ ROW 3: 3 Stat Cards ─ */
  html += `<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">`;
  stats.forEach((s, i) => {
    html += card(`d${i+1}`, `
      <div class="flex items-start justify-between">
        <div>
          <p class="text-xs text-gray-400 font-medium mb-1">${s.label}</p>
          <div class="flex items-center gap-2">
            <span class="font-mono text-2xl font-extrabold text-gray-800 dark:text-gray-100">${s.value}</span>
            ${changeBadge(s.changeDir, s.changePct)}
          </div>
          <p class="text-xs text-gray-400 mt-1">${s.vsLabel}</p>
        </div>
        <!-- Simple trick: override inline bg with a dark variant if needed, or keep it light for pop -->
        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl flex-shrink-0" style="background:${s.iconBg}">
           ${s.icon}
        </div>
      </div>
    `);
  });
  html += `</div>`;

  /* ─ ROW 4: Campaign Performance + Traffic Data ─ */
  html += `<div class="grid grid-cols-1 lg:grid-cols-5 gap-4">`;

  // Campaigns
  const campRows = campaigns.map(c => `
    <div class="flex items-center gap-3 py-3 border-b border-gray-50 dark:border-gray-800 last:border-0">
      <div class="w-9 h-9 rounded-full bg-gray-50 dark:bg-gray-800 flex items-center justify-center text-lg flex-shrink-0">${c.icon}</div>
      <div class="flex-1 min-w-0">
        <p class="font-semibold text-gray-800 dark:text-gray-200 text-[13px]">${c.name}</p>
        <p class="text-[11px] text-gray-400">${c.users}</p>
      </div>
      <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full ${c.statusColor}">${c.status}</span>
    </div>`).join('');

  html += card('lg:col-span-2', `
    <div class="flex items-center justify-between mb-2">
      <p class="font-bold text-gray-800 dark:text-gray-200">Campaign Performance</p>
      <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 text-lg">⋯</button>
    </div>
    ${campRows}
  `);

  // Traffic Table
  html += card('lg:col-span-3', `
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
      <p class="font-bold text-gray-800 dark:text-gray-200">Traffic Data</p>
      <div class="flex items-center gap-2 bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-xl px-3 py-2 text-xs text-gray-400">
        🔍&nbsp;<input id="tableSearch" oninput="onSearch(this.value)"
          class="bg-transparent outline-none w-28 text-gray-600 dark:text-gray-300 placeholder:text-gray-400 dark:placeholder:text-gray-500"
          placeholder="Search..." />
      </div>
    </div>
    <div id="trafficTableWrap" class="overflow-x-auto"></div>
    <div id="trafficPagination" class="mt-4"></div>
  `);

  html += `</div>`;

  document.getElementById('analytics-app').innerHTML = html;
}

/* ─ TABLE RENDER ─ */
function renderTable() {
  const { rows, columns } = DATA.trafficData;
  const { page, perPage, search, selected } = tableState;

  const filtered = rows.filter(r => r.source.toLowerCase().includes(search.toLowerCase()));
  const totalPages = Math.ceil(filtered.length / perPage);
  const start = (page - 1) * perPage;
  const paged = filtered.slice(start, start + perPage);

  const headCols = ['', ...columns].map(c => `<th class="text-left text-[11px] font-bold text-gray-400 uppercase tracking-wide pb-3 px-3 whitespace-nowrap">${c}</th>`).join('');

  const bodyRows = paged.map((r, i) => {
    const globalIdx = start + i;
    const isChecked = selected.has(globalIdx);
    return `
    <tr class="hover:bg-gray-50/70 dark:hover:bg-gray-800/70 transition-colors">
      <td class="px-3 py-3 w-10">
        <input type="checkbox" ${isChecked?'checked':''} onchange="toggleRow(${globalIdx})"
          class="w-3.5 h-3.5 rounded accent-brand cursor-pointer"/>
      </td>
      <td class="px-3 py-3 font-medium text-gray-700 dark:text-gray-300 whitespace-nowrap">${r.source}</td>
      <td class="px-3 py-3 text-gray-600 dark:text-gray-400 whitespace-nowrap">${fmt(r.visits)}</td>
      <td class="px-3 py-3 text-gray-600 dark:text-gray-400 whitespace-nowrap">${r.bounceRate}</td>
      <td class="px-3 py-3 min-w-[120px]">
        <div class="flex items-center gap-2">
          <div class="flex-1 h-1.5 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
            <div class="h-full rounded-full" style="width:${r.goal}%;background:${r.goalColor}"></div>
          </div>
          <span class="text-xs font-semibold text-gray-600 dark:text-gray-400 w-8 text-right">${r.goal}%</span>
        </div>
      </td>
    </tr>`;
  }).join('');

  document.getElementById('trafficTableWrap').innerHTML = `
    <table class="w-full border-collapse min-w-[460px]">
      <thead><tr class="border-b border-gray-100 dark:border-gray-800">${headCols}</tr></thead>
      <tbody class="divide-y divide-gray-50 dark:divide-gray-800">${bodyRows}</tbody>
    </table>`;

  const perPageOpts = DATA.trafficData.itemsPerPageOptions.map(n => `<option value="${n}"${n===perPage?' selected':''}>${n}</option>`).join('');
  const from = filtered.length ? start+1 : 0;
  const to   = Math.min(start + perPage, filtered.length);

  document.getElementById('trafficPagination').innerHTML = `
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-2 text-xs text-gray-400">
        Items per page:
        <select onchange="onPerPage(this.value)"
          class="border border-gray-100 dark:border-gray-700 rounded-lg px-2 py-1 text-xs font-semibold text-gray-600 dark:text-gray-300 bg-white dark:bg-gray-800 outline-none cursor-pointer">
          ${perPageOpts}
        </select>
        <span class="ml-1">${from} – ${to} of ${filtered.length}</span>
      </div>
      <div class="flex items-center gap-1">
        ${paginBtn('|←', 1,        page <= 1)}
        ${paginBtn('←',  page-1,   page <= 1)}
        ${paginBtn('→',  page+1,   page >= totalPages)}
        ${paginBtn('→|', totalPages, page >= totalPages)}
      </div>
    </div>`;
}

function paginBtn(label, target, disabled) {
  const base = 'w-7 h-7 rounded-lg text-xs font-bold flex items-center justify-center transition-colors';
  const en   = 'bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer';
  const dis  = 'bg-gray-50 dark:bg-gray-900 border border-transparent text-gray-300 dark:text-gray-600 cursor-not-allowed';
  return `<button onclick="goPage(${target})" ${disabled?'disabled':''} class="${base} ${disabled?dis:en}">${label}</button>`;
}

window.onSearch = val => { tableState.search = val; tableState.page = 1; renderTable(); }
window.onPerPage = val => { tableState.perPage = +val; tableState.page = 1; renderTable(); }
window.goPage = p => {
  const filtered = DATA.trafficData.rows.filter(r => r.source.toLowerCase().includes(tableState.search.toLowerCase()));
  const total = Math.ceil(filtered.length / tableState.perPage);
  tableState.page = Math.max(1, Math.min(p, total));
  renderTable();
}
window.toggleRow = idx => { tableState.selected.has(idx) ? tableState.selected.delete(idx) : tableState.selected.add(idx); }

function renderCharts() {
  const { websiteVisits, currentVisits } = DATA;
  Chart.defaults.font.family = "'DM Sans', sans-serif";
  Chart.defaults.color = "#9ca3af";

  if (document.getElementById('visitsChart')) {
      window.dashboardCharts.push(new Chart(document.getElementById('visitsChart').getContext('2d'), {
        type: 'bar',
        data: {
          labels: websiteVisits.months,
          datasets: [
            { label: websiteVisits.sites[0], data: websiteVisits.siteAData, backgroundColor: '#1e6b52', borderRadius: {topLeft:4, topRight:4}, barPercentage: 0.6, categoryPercentage: 0.7 },
            { label: websiteVisits.sites[1], data: websiteVisits.siteBData, backgroundColor: '#c8f567', borderRadius: {topLeft:4, topRight:4}, barPercentage: 0.6, categoryPercentage: 0.7 },
          ]
        },
        options: {
          responsive: true, maintainAspectRatio: false,
          plugins: { legend: { display: false }, tooltip: { mode:'index', intersect:false } },
          scales: {
            x: { grid:{display:false}, ticks:{font:{size:10}}, border:{display:false} },
            y: { grid:{color: ctx => (document.documentElement.classList.contains('dark') ? '#374151' : '#f3f4f6') }, ticks:{font:{size:10}, callback:v=>`${v/1000}k`}, border:{display:false} },
          },
          animation: { duration:1000 }
        }
      }));
  }

  if (document.getElementById('donutChart')) {
      window.dashboardCharts.push(new Chart(document.getElementById('donutChart').getContext('2d'), {
        type: 'doughnut',
        data: {
          datasets: [{
            data: currentVisits.segments.map(s=>s.value),
            backgroundColor: currentVisits.segments.map(s=>s.color),
            borderWidth: 4,
            borderColor: document.documentElement.classList.contains('dark') ? '#111827' : '#fff',
            hoverOffset: 6,
          }]
        },
        options: {
          responsive: true, maintainAspectRatio: true, cutout: '74%',
          plugins: { legend: { display:false }, tooltip: { callbacks: { label: c => ` ${c.label}: ${fmt(c.raw)}` } } },
          animation: { duration:1200 }
        }
      }));
  }
}

// Ensure init logic runs after DOM loads completely (because we generate it!)
renderApp();
renderTable();
renderCharts();
})();
</script>
@endpush
@endsection