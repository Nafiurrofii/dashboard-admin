@extends('layouts.dashboard')

@section('title', 'Main Dashboard')

@section('content')
<div id="main-dashboard-app" class="pb-8"></div>

@push('scripts')
<script>
(() => {
/* ═══════════════════════════════════════════════════════════════════
   ✏️  DATA SOURCE
   ═══════════════════════════════════════════════════════════════════ */
const getUser = () => { try { return JSON.parse(localStorage.getItem('jwt_user') || '{}'); } catch(e) { return {}; } };
const userGreetName = () => {
  const u = getUser();
  return u.first_name || u.username || 'Admin';
};
const DATA = {
  header: { greeting: `Good ${(new Date().getHours()<12 ? 'Morning' : new Date().getHours()<18 ? 'Afternoon' : 'Evening')} ${userGreetName()} ☀️`, yearOptions: [2026, 2025, 2024], selectedYear: 2026 },
  banner: { label: 'Update', date: '10 Maret 2026', message: 'Sales revenue increased', highlight: '40% in 1 week', btnLabel: 'View all orders →' },
  totalSales: {
    title: 'Total Sales', value: '$12,450.00', changePct: '+22%', changeDir: 'up', compareLabel: 'compared to last year', yearOptions: [2026, 2025, 2024],
    channels: [
      { label:'Online store', value:'$8,750.00', changePct:'+10%', changeDir:'up', icon:'🌐' },
      { label:'Offline store', value:'$3,700.00', changePct:'-5%', changeDir:'down', icon:'🏪' },
    ],
    chart: { labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul'], area: [3200, 5800, 4100, 8200, 5100, 4300, 3600], bar: [2800, 4500, 3700, 6100, 4200, 3900, 3100] },
  },
  assets: {
    title: 'Total Assets',
    items: [
      { label:'Employees', value:'96', icon:'👤', bg:'bg-green-50 dark:bg-green-900/20', iconBg:'bg-green-100 dark:bg-green-800' },
      { label:'Projects', value:'356', icon:'📋', bg:'bg-purple-50 dark:bg-purple-900/20', iconBg:'bg-purple-100 dark:bg-purple-800' },
      { label:'Clients', value:'3,650', icon:'💼', bg:'bg-blue-50 dark:bg-blue-900/20', iconBg:'bg-blue-100 dark:bg-blue-800' },
      { label:'Payroll', value:'356', icon:'💰', bg:'bg-yellow-50 dark:bg-yellow-900/20', iconBg:'bg-yellow-100 dark:bg-yellow-800' },
      { label:'Events', value:'356', icon:'🔖', bg:'bg-pink-50 dark:bg-pink-900/20', iconBg:'bg-pink-100 dark:bg-pink-800' },
    ],
  },
  kpi: [
    { label: 'Total Sales', value: '$45,320.75', change: '+$1,470', changePct: '+18%', changeDir: 'up', spark: [4,6,5,8,7,9,6,8,7,10,9,11], sparkColor:'#1e6b52' },
    { label: 'Total Profit', value: '$18,260.50', change: '-$680', changePct: '-14%', changeDir: 'down', spark: [9,7,8,6,7,5,8,6,5,7,6,8], sparkColor:'#c8f567' },
    { label: 'Advertising costs', value: '$45,320.75', change: '+$1,470', changePct: '+18%', changeDir: 'up', spark: [5,8,4,9,3,8,5,7,4,8,5,9], sparkColor:'#f87171', sparkType: 'line' },
  ],
  topProjects: {
    title: 'Top Projects', columns: ['Project','Assigned','Timeline','Budget','Status'],
    rows: [
      { name: 'Modernize', assignee: 'Emily Carter', role: 'Project Manager', avatar: '👩', timeline: '4–6 weeks', budget: '$10K', status: 'On Track', statusColor: 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' },
      { name: 'Spike Admin', assignee: 'Jason Miller', role: 'Web Developer', avatar: '👨', timeline: '6–8 weeks', budget: '$40K', status: 'Delayed', statusColor: 'bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400' },
      { name: 'Material Pro', assignee: 'Ryan Scott', role: 'UI/UX Designer', avatar: '🧑', timeline: '3–5 weeks', budget: '$25K', status: 'Submitted', statusColor: 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400' },
      { name: 'Xtreme Admin', assignee: 'Olivia Williams', role: 'Frontend Developer', avatar: '👩‍💻', timeline: '2–4 weeks', budget: '$8K', status: 'Submitted', statusColor: 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400' },
    ],
  },
  assetsDistribution: {
    title: 'Total Assets', value: '$478,230.90', changePct: '+15.7%', changeDir: 'up', changeNote: '+$65,000 compared to last year',
    distribution: [
      { label:'Product Sales', value:'$312,500.45', pct:65, color:'#1e6b52' },
      { label:'Service Revenue', value:'$125,000.25', pct:26, color:'#f59e0b' },
      { label:'Other Income', value:'$40,730.20', pct:9, color:'#c8f567' },
    ],
  },
};

const card = (cls='', inner='') =>
  `<div class="bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-[0_2px_12px_rgba(0,0,0,.06)] dark:shadow-none border border-gray-100/80 dark:border-gray-800 fu transition-colors duration-300 ${cls}">${inner}</div>`;

const badge = (dir, label) => {
  const cls = dir==='up' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : 'bg-red-100 dark:bg-red-900/30 text-red-500 dark:text-red-400';
  return `<span class="inline-flex items-center text-[11px] font-semibold px-2 py-0.5 rounded-full ${cls}">${label}</span>`;
};

function renderApp() {
  const { header, banner, totalSales, assets, kpi, topProjects, assetsDistribution } = DATA;

  const yearOpts = header.yearOptions.map((y,i)=> `<option${i===0?' selected':''}>${y}</option>`).join('');

  let html = `
  <div class="flex flex-wrap items-center justify-between gap-3 mb-4 fu">
    <h1 class="text-xl sm:text-2xl font-extrabold text-gray-800 dark:text-gray-100 tracking-tight">${header.greeting}</h1>
    <div class="flex items-center gap-2">
      <button class="w-8 h-8 bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-xl flex items-center justify-center text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700 shadow-sm text-base">↻</button>
      <select class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-xl px-3 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 shadow-sm outline-none cursor-pointer">${yearOpts}</select>
      <button class="bg-accent text-brand-d dark:text-gray-900 font-bold text-sm px-4 py-2 rounded-xl flex items-center gap-2 hover:brightness-105 transition-all shadow-sm">
        Download <span class="text-base">⬇</span>
      </button>
    </div>
  </div>`;

  html += `
  <div class="rounded-2xl px-5 py-4 mb-4 flex flex-wrap items-center justify-between gap-3 fu d1"
       style="background:linear-gradient(135deg,#1e6b52,#163f32)">
    <div class="flex items-center gap-3 flex-wrap">
      <span class="flex items-center gap-1.5 text-xs font-bold">
        <span class="w-2 h-2 rounded-full bg-red-400 animate-pulse"></span>
        <span class="text-white">${banner.label}</span>
        <span class="text-green-300/70">• ${banner.date}</span>
      </span>
      <p class="text-white font-semibold text-sm sm:text-base">
        ${banner.message}
        <span class="text-accent font-extrabold">${banner.highlight}</span>
      </p>
    </div>
    <button class="bg-accent text-brand-d dark:text-gray-900 font-bold text-xs px-4 py-2.5 rounded-xl hover:brightness-105 transition-all flex-shrink-0">
      ${banner.btnLabel}
    </button>
  </div>`;

  const salesYearOpts = totalSales.yearOptions.map((y,i)=> `<option${i===0?' selected':''}>${y}</option>`).join('');
  const channelRows = totalSales.channels.map(c => `
    <div class="flex items-center justify-between py-2 border-b border-gray-50 dark:border-gray-800 last:border-0">
      <span class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400"><span>${c.icon}</span>${c.label}</span>
      <span class="flex items-center gap-2 text-xs font-semibold text-gray-700 dark:text-gray-200">${c.value} ${badge(c.changeDir, c.changePct)}</span>
    </div>`).join('');

  html += `<div class="grid grid-cols-1 lg:grid-cols-5 gap-4 mb-4">`;

  html += card('lg:col-span-3 d2', `
    <div class="flex flex-wrap items-start justify-between gap-2 mb-3">
      <div>
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">${totalSales.title}</p>
        <div class="flex items-center gap-2 flex-wrap">
          <span class="font-mono text-2xl font-extrabold text-gray-800 dark:text-gray-100">${totalSales.value}</span>
          ${badge(totalSales.changeDir, totalSales.changePct)}
          <span class="text-xs text-gray-400">${totalSales.compareLabel}</span>
        </div>
      </div>
      <select class="border border-gray-100 dark:border-gray-700 rounded-xl px-2.5 py-1.5 text-xs font-semibold text-gray-600 dark:text-gray-300 bg-white dark:bg-gray-800 outline-none cursor-pointer">
        ${salesYearOpts}
      </select>
    </div>
    <div class="mb-3">${channelRows}</div>
    <div class="h-40 relative"><canvas id="salesChart"></canvas></div>
  `);

  const assetCards = assets.items.map(a => `
    <div class="rounded-xl p-4 ${a.bg} flex items-start justify-between">
      <div>
        <p class="text-xs font-medium text-gray-500 mb-1">${a.label}</p>
        <p class="font-mono text-xl font-extrabold text-gray-800 dark:text-gray-100">${a.value}</p>
      </div>
      <div class="w-8 h-8 ${a.iconBg} rounded-lg flex items-center justify-center text-base flex-shrink-0">${a.icon}</div>
    </div>`).join('');

  html += card('lg:col-span-2 d3', `
    <p class="font-bold text-gray-800 dark:text-gray-200 mb-3">${assets.title}</p>
    <div class="grid grid-cols-2 gap-3">${assetCards}</div>
  `);

  html += `</div>`;

  html += `<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">`;
  kpi.forEach((k, i) => {
    html += card(`d${i+2}`, `
      <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">${k.label}</p>
      <p class="font-mono text-xl font-extrabold text-gray-800 dark:text-gray-100 mb-1">${k.value}</p>
      <div class="flex items-center gap-2 mb-3">
        <span class="text-xs text-gray-400">${k.change}</span>
        ${badge(k.changeDir, k.changePct)}
      </div>
      <div class="h-10 relative"><canvas id="spark${i}"></canvas></div>
    `);
  });
  html += `</div>`;

  html += `<div class="grid grid-cols-1 lg:grid-cols-5 gap-4">`;

  const projRows = topProjects.rows.map(r => `
    <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/60 transition-colors">
      <td class="py-3 px-3 font-semibold text-gray-800 dark:text-gray-200 text-[13px] whitespace-nowrap">${r.name}</td>
      <td class="py-3 px-3">
        <div class="flex items-center gap-2">
          <span class="text-xl">${r.avatar}</span>
          <div>
            <p class="text-[13px] font-semibold text-gray-700 dark:text-gray-300 leading-tight">${r.assignee}</p>
            <p class="text-[11px] text-gray-400">${r.role}</p>
          </div>
        </div>
      </td>
      <td class="py-3 px-3 text-[13px] text-gray-600 dark:text-gray-400 whitespace-nowrap">${r.timeline}</td>
      <td class="py-3 px-3 font-mono font-bold text-gray-700 dark:text-gray-300 text-[13px] whitespace-nowrap">${r.budget}</td>
      <td class="py-3 px-3">
        <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full ${r.statusColor}">${r.status}</span>
      </td>
    </tr>`).join('');

  html += card('lg:col-span-3 d5 overflow-x-auto', `
    <p class="font-bold text-gray-800 dark:text-gray-200 mb-4">${topProjects.title}</p>
    <div class="overflow-x-auto -mx-1">
      <table class="w-full border-collapse min-w-[520px]">
        <thead>
          <tr class="border-b border-gray-100 dark:border-gray-800">
            ${topProjects.columns.map(c=>`<th class="text-left text-[11px] font-bold text-gray-400 uppercase tracking-wide pb-3 px-3 whitespace-nowrap">${c}</th>`).join('')}
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50 dark:divide-gray-800">${projRows}</tbody>
      </table>
    </div>
  `);

  const ad = assetsDistribution;
  const distBars = ad.distribution.map(d => `<div class="h-full" style="width:${d.pct}%;background:${d.color}"></div>`).join('');
  const distList = ad.distribution.map(d => `
    <div class="flex items-center gap-2 text-[12.5px]">
      <span class="w-2 h-2 rounded-full flex-shrink-0" style="background:${d.color}"></span>
      <span class="flex-1 text-gray-600 dark:text-gray-400 font-medium">${d.label}</span>
      <span class="font-mono font-bold text-gray-800 dark:text-gray-100">${d.value}</span>
      <span class="text-[11px] text-gray-400">(${d.pct}%)</span>
    </div>`).join('');

  html += card('lg:col-span-2 d6', `
    <p class="font-bold text-gray-800 dark:text-gray-200 mb-1">${ad.title}</p>
    <p class="font-mono text-2xl font-extrabold text-gray-800 dark:text-gray-100 mt-2">${ad.value}</p>
    <div class="flex items-center gap-2 mt-1 mb-4 flex-wrap">
      ${badge(ad.changeDir, ad.changePct)}
      <span class="text-xs text-gray-400">${ad.changeNote}</span>
    </div>
    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wide mb-2">Distribution</p>
    <div class="flex h-2 rounded-full overflow-hidden bg-gray-100 dark:bg-gray-800 mb-4">${distBars}</div>
    <div class="flex flex-col gap-3">${distList}</div>
  `);

  html += `</div>`;

  document.getElementById('main-dashboard-app').innerHTML = html;
}

function renderCharts() {
  Chart.defaults.font.family = "'DM Sans', sans-serif";
  Chart.defaults.color = "#9ca3af";
  const { totalSales, kpi } = DATA;
  
  const salesEl = document.getElementById('salesChart');
  if(!salesEl) return;

  const sCtx = salesEl.getContext('2d');
  const areaGrad = sCtx.createLinearGradient(0,0,0,160);
  areaGrad.addColorStop(0,'rgba(30,107,82,.18)');
  areaGrad.addColorStop(1,'rgba(30,107,82,0)');

  window.dashboardCharts.push(new Chart(sCtx, {
    data: {
      labels: totalSales.chart.labels,
      datasets: [
        { type: 'bar', label: 'Bar', data: totalSales.chart.bar, backgroundColor: 'rgba(30,107,82,.12)', borderRadius: 4, barPercentage: 0.55, order: 2 },
        { type: 'line', label: 'Trend', data: totalSales.chart.area, borderColor: '#1e6b52', borderWidth: 2.5, fill: true, backgroundColor: areaGrad, tension: 0.45, pointRadius: 3, pointBackgroundColor: '#1e6b52', pointBorderColor: '#fff', pointBorderWidth: 2, order: 1 },
      ]
    },
    options: {
      responsive: true, maintainAspectRatio: false, interaction: { mode:'index', intersect:false }, plugins: { legend:{ display:false } },
      scales: {
        x: { grid:{ display:false }, ticks:{ font:{size:10} }, border:{ display:false } },
        y: { grid:{ color: ctx => (document.documentElement.classList.contains('dark') ? '#374151' : '#f3f4f6') }, ticks:{ font:{size:10}, callback:v=>'$'+(v/1000).toFixed(0)+'k' }, border:{ display:false } },
      },
      animation:{ duration:1000 }
    }
  }));

  kpi.forEach((k, i) => {
    const el = document.getElementById(`spark${i}`);
    if(!el) return;
    const ctx = el.getContext('2d');
    if (k.sparkType === 'line') {
      window.dashboardCharts.push(new Chart(ctx, {
        type: 'line',
        data: { labels: k.spark.map((_,j)=>j), datasets:[{ data:k.spark, borderColor:k.sparkColor, borderWidth:2, fill:false, tension:.5, pointRadius:0 }] },
        options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false},tooltip:{enabled:false}}, scales:{x:{display:false},y:{display:false}}, animation:{duration:800} }
      }));
    } else {
      window.dashboardCharts.push(new Chart(ctx, {
        type: 'bar',
        data: {
          labels: k.spark.map((_,j)=>j),
          datasets:[{
            data: k.spark,
            backgroundColor: (ctx) => {
              const max = Math.max(...k.spark);
              return k.spark[ctx.dataIndex] === max ? k.sparkColor : k.sparkColor+'55';
            },
            borderRadius: 3, borderSkipped: false,
          }]
        },
        options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false},tooltip:{enabled:false}}, scales:{x:{display:false},y:{display:false}}, animation:{duration:800} }
      }));
    }
  });
}

renderApp();
renderCharts();
})();
</script>
@endpush
@endsection