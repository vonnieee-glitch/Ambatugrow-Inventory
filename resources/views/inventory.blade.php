<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>AmbatuGrow ERP - Inventory Tracking Terminal</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          brand: {
            50: '#f0f6ea',
            600: '#3f6b1f',
            700: '#2f5216',
            800: '#254011',
          }
        }
      }
    }
  }
</script>
<style>
  body { font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
  .scrollbar-thin::-webkit-scrollbar { height: 6px; width: 6px; }
  .scrollbar-thin::-webkit-scrollbar-thumb { background: #cbd5c9; border-radius: 4px; }
</style>
</head>
<body class="bg-slate-50 text-slate-800">

<div class="flex min-h-screen">

  <!-- Sidebar -->
  <aside class="w-64 shrink-0 bg-brand-700 text-white flex flex-col">
    <div class="flex flex-col items-center pt-8 pb-6 px-4 border-b border-white/10">
      <div class="w-20 h-20 rounded-2xl bg-white flex items-center justify-center mb-3 shadow">
        <!-- logo -->
        <img src="{{ asset('images/logo.png') }}" alt="AmbatuGrow logo" class="w-12 h-12 object-contain" />
      </div>
      <h1 class="text-xl font-extrabold tracking-wide">AMBATUGROW</h1>
      <p class="text-[11px] tracking-[0.25em] text-white/70 mt-1">ERP SYSTEM</p>
    </div>

    <nav class="flex-1 py-4">
      <ul class="space-y-1 px-2">
        <li>
          <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-brand-600/70 border-l-4 border-white font-semibold">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="1"/><path d="M3 9h18"/></svg>
            Inventory Tracking
          </a>
        </li>
        <li>
          <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition text-white/90">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M7 7h13M7 7l4-4M7 7l4 4M17 17H4M17 17l-4 4M17 17l-4-4"/></svg>
            Stock Transactions
          </a>
        </li>
        <li>
          <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition text-white/90">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
            <span>Warehouse Location Tracking</span>
          </a>
        </li>
        <li>
          <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition text-white/90">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2 1 21h22L12 2z"/><path d="M12 9v5M12 17h.01"/></svg>
            Inventory Reporting &amp; Alerts
          </a>
        </li>
      </ul>
    </nav>

    <div class="px-2 pb-6 space-y-1 border-t border-white/10 pt-4">
      <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition text-white/90">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/></svg>
        Settings
      </a>
      <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition text-white/90">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 2-3 4"/><path d="M12 17h.01"/></svg>
        Support
      </a>
    </div>
  </aside>

  <!-- Main content -->
  <div class="flex-1 flex flex-col">

    <!-- Top bar -->
    <header class="bg-white border-b border-slate-200 px-8 py-5 flex items-center justify-between gap-6">
      <h2 class="text-2xl font-bold text-brand-700 whitespace-nowrap">Inventory Tracking Terminal</h2>

      <div class="flex-1 max-w-xl relative">
        <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="text" placeholder="Search inventory..." class="w-full pl-11 pr-4 py-3 rounded-lg border border-slate-300 text-slate-500 focus:outline-none focus:ring-2 focus:ring-brand-600/40" />
      </div>

      <div class="flex items-center gap-5 shrink-0">
        <button class="text-slate-500 hover:text-slate-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"/></svg>
        </button>
        <button class="text-slate-500 hover:text-slate-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/><circle cx="5" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="19" cy="5" r="1.5"/><circle cx="5" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><circle cx="19" cy="19" r="1.5"/></svg>
        </button>
        <div class="flex items-center gap-2">
          <div class="w-9 h-9 rounded-full bg-slate-300"></div>
          <span class="font-medium text-slate-700 whitespace-nowrap">Inventory Officer</span>
        </div>
      </div>
    </header>

    <!-- Body -->
    <main class="flex-1 p-6 grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-6">

      <!-- Left column -->
      <div class="space-y-6 min-w-0">

        <!-- Controls -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 flex flex-wrap items-end justify-between gap-4">
          <button class="flex items-center gap-2 bg-brand-600 hover:bg-brand-700 transition text-white font-semibold px-5 py-3 rounded-lg shadow-sm">
            <span class="text-lg leading-none">+</span> Add New Inventory Item
          </button>

          <div class="flex gap-6">
            <div>
              <label class="block text-sm text-slate-500 mb-1">Category</label>
              <select class="border border-slate-300 rounded-lg px-4 py-2.5 pr-8 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-600/40">
                <option>All Categories</option>
                <option>Agriculture</option>
                <option>Equipment</option>
              </select>
            </div>
            <div>
              <label class="block text-sm text-slate-500 mb-1">Status</label>
              <select class="border border-slate-300 rounded-lg px-4 py-2.5 pr-8 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-600/40">
                <option>All Statuses</option>
                <option>Active</option>
                <option>Obsolete</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Table card -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
          <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200">
            <h3 class="font-bold text-slate-800">Master Inventory Tracking</h3>
            <button class="flex items-center gap-1 text-sm font-semibold text-brand-700 hover:text-brand-800">
              Export CSV
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 21h16"/></svg>
            </button>
          </div>

          <div class="overflow-x-auto scrollbar-thin">
            <table class="w-full text-sm">
              <thead>
                <tr class="bg-slate-50 text-slate-500 text-left">
                  <th class="px-6 py-3 font-medium">SKU</th>
                  <th class="px-4 py-3 font-medium">Item Name</th>
                  <th class="px-4 py-3 font-medium">Description</th>
                  <th class="px-4 py-3 font-medium">Category</th>
                  <th class="px-4 py-3 font-medium">Shelf No.</th>
                  <th class="px-4 py-3 font-medium text-right">Stock Qty</th>
                  <th class="px-4 py-3 font-medium">UoM</th>
                  <th class="px-4 py-3 font-medium">Status</th>
                  <th class="px-6 py-3 font-medium text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100" id="inventory-tbody">
                <!-- rows injected by JS -->
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Right column -->
      <div class="space-y-6">

        <!-- Low stock warning -->
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-5">
          <div class="flex items-center gap-2 text-amber-800 font-bold">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2 1 21h22L12 2z"/><path d="M12 9v5M12 17h.01"/></svg>
            Low Stock Warning
          </div>
          <p class="text-sm text-amber-800 mt-2 leading-relaxed">
            2 items below minimum threshold. Action required for replenishment.
          </p>
        </div>

        <!-- Zone density -->
        <div class="bg-white rounded-xl border border-slate-200 p-5">
          <div class="flex items-center gap-2 font-bold text-slate-800 mb-4">
            <svg class="w-5 h-5 text-brand-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
            Zone Density
          </div>

          <div class="space-y-4">
            <div>
              <div class="flex justify-between text-sm mb-1">
                <span class="font-medium text-slate-700">Warehouse A - Zone 1</span>
                <span class="text-slate-500">45 items</span>
              </div>
              <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-brand-600 rounded-full" style="width: 90%"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between text-sm mb-1">
                <span class="font-medium text-slate-700">Warehouse B - Zone 3</span>
                <span class="text-slate-500">12 items</span>
              </div>
              <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-green-500 rounded-full" style="width: 30%"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between text-sm mb-1">
                <span class="font-medium text-slate-700">Warehouse A - Zone 2</span>
                <span class="text-slate-500">8 items</span>
              </div>
              <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-orange-400 rounded-full" style="width: 18%"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent logs -->
        <div class="bg-white rounded-xl border border-slate-200 p-5">
          <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2 font-bold text-slate-800">
              <svg class="w-5 h-5 text-brand-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/><path d="M12 8v4l3 2"/></svg>
              Recent Logs
            </div>
            <a href="#" class="text-sm font-semibold text-brand-700 hover:text-brand-800">View All</a>
          </div>

          <ol class="relative border-l-2 border-slate-100 ml-2 space-y-6">
            <li class="ml-5">
              <span class="absolute -left-[9px] flex items-center justify-center w-4 h-4 rounded-full bg-green-100 ring-4 ring-white">
                <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 5v14m0 0-6-6m6 6 6-6"/></svg>
              </span>
              <p class="font-semibold text-green-600">Stock-In +5</p>
              <p class="text-sm text-slate-600">SKU: COMP-LPT-001</p>
              <p class="text-xs text-slate-400">2 mins ago by Admin</p>
            </li>
            <li class="ml-5">
              <span class="absolute -left-[9px] flex items-center justify-center w-4 h-4 rounded-full bg-orange-100 ring-4 ring-white">
                <svg class="w-3 h-3 text-orange-500" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 19V5m0 0-6 6m6-6 6 6"/></svg>
              </span>
              <p class="font-semibold text-orange-500">Stock-Out -10</p>
              <p class="text-sm text-slate-600">SKU: AGRI-SEED-042</p>
              <p class="text-xs text-slate-400">1 hour ago by Warehouse Staff</p>
            </li>
            <li class="ml-5">
              <span class="absolute -left-[9px] flex items-center justify-center w-4 h-4 rounded-full bg-slate-100 ring-4 ring-white">
                <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M11 4h9M11 4 4 11v5h5l7-7-5-5Z"/></svg>
              </span>
              <p class="font-semibold text-slate-800">Updated Details</p>
              <p class="text-sm text-slate-600">SKU: COMP-MNT-012</p>
              <p class="text-xs text-slate-400">3 hours ago by IT Dept</p>
            </li>
          </ol>
        </div>

      </div>
    </main>
  </div>
</div>

<script>
  const items = [
    { sku: "AGRI-PROD-001", name: "Honey", desc: "1 Liter Bottle", cat: "Agriculture", shelf: "A-101", qty: 15, uom: "Units", status: "Active" },
    { sku: "AGRI-SEED-042", name: "Hybrid Rice Seeds", desc: "25kg Sacks", cat: "Agriculture", shelf: "B-205", qty: 120, uom: "Sacks", status: "Active" },
    { sku: "COMP-MNT-012", name: 'Dell 24" Monitor', desc: "Full HD IPS Display", cat: "Equipment", shelf: "A-102", qty: 0, uom: "Units", status: "Obsolete" },
    { sku: "AGRI-FERT-009", name: "Organic Fertilizer", desc: "Nitrogen-rich 50lb", cat: "Agriculture", shelf: "C-301", qty: 45, uom: "Bags", status: "Active" },
    { sku: "COMP-PRN-005", name: "HP LaserJet Pro", desc: "Monochrome Printer", cat: "Equipment", shelf: "B-204", qty: 8, uom: "Units", status: "Active" },
    { sku: "AGRI-PROD-002", name: "Almond Oil", desc: "500ml Bottle", cat: "Agriculture", shelf: "A-103", qty: 30, uom: "Units", status: "Active" },
    { sku: "AGRI-FERT-010", name: "Phosphate Fertilizer", desc: "50lb Bags", cat: "Agriculture", shelf: "C-302", qty: 60, uom: "Bags", status: "Active" },
    { sku: "COMP-MNT-013", name: 'Samsung 32" Monitor', desc: "4K UHD Display", cat: "Equipment", shelf: "A-104", qty: 5, uom: "Units", status: "Active" },
    { sku: "AGRI-PROD-003", name: "Coconut Oil", desc: "1 Liter Bottle", cat: "Agriculture", shelf: "A-105", qty: 20, uom: "Units", status: "Active" },
    { sku: "COMP-TOOL-007", name: "Cordless Drill", desc: "20V Lithium-Ion", cat: "Equipment", shelf: "B-206", qty: 15, uom: "Units", status: "Active" },
    { sku: "AGRI-PROD-004", name: "Maple Syrup", desc: "500ml Bottle", cat: "Agriculture", shelf: "A-106", qty: 10, uom: "Units", status: "Active" },
    { sku: "COMP-PRN-006", name: "Canon ImageClass", desc: "Color Laser Printer", cat: "Equipment", shelf: "B-207", qty: 3, uom: "Units", status: "Active" },
  ];

  const statusBadge = (status) => {
    if (status === "Active") {
      return `<span class="inline-block px-3 py-1 text-xs font-semibold rounded-md bg-green-100 text-green-700">Active</span>`;
    }
    return `<span class="inline-block px-3 py-1 text-xs font-semibold rounded-md bg-slate-200 text-slate-500">Obsolete</span>`;
  };

  const rowActions = (status) => {
    if (status === "Obsolete") {
      return `<span class="text-slate-400">Edit</span> <a href="#" class="text-red-500 font-semibold hover:underline">Delete</a>`;
    }
    return `<a href="#" class="text-slate-600 font-semibold hover:underline">Edit</a> <a href="#" class="text-orange-500 font-semibold hover:underline">Archive</a>`;
  };

  const tbody = document.getElementById("inventory-tbody");
  tbody.innerHTML = items.map(item => `
    <tr class="hover:bg-slate-50 transition ${item.status === 'Obsolete' ? 'text-slate-400' : ''}">
      <td class="px-6 py-4 font-medium ${item.status === 'Obsolete' ? 'text-slate-400' : 'text-slate-700'}">${item.sku}</td>
      <td class="px-4 py-4 ${item.status === 'Obsolete' ? 'text-slate-400' : 'text-slate-700'}">${item.name}</td>
      <td class="px-4 py-4 text-slate-500">${item.desc}</td>
      <td class="px-4 py-4 text-slate-600">${item.cat}</td>
      <td class="px-4 py-4 text-slate-600">${item.shelf}</td>
      <td class="px-4 py-4 text-right ${item.status === 'Obsolete' ? 'text-slate-400' : 'text-slate-700 font-medium'}">${item.qty}</td>
      <td class="px-4 py-4 text-slate-600">${item.uom}</td>
      <td class="px-4 py-4">${statusBadge(item.status)}</td>
      <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">${rowActions(item.status)}</td>
    </tr>
  `).join("");
</script>

</body>
</html>