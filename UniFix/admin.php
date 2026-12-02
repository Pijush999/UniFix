<?php session_start(); if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin'){ header('Location: index.php'); exit; } ?><!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>UniFix — Campus Complaint Management System</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            brand: {
              50: '#eef2ff',
              100: '#e0e7ff',
              500: '#6366f1',
              600: '#4f46e5',
              700: '#4338ca',
              900: '#312e81',
            }
          }
        }
      }
    };
  </script>
  <style>
    /* Custom subtle scrollbars and smooth transitions */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f5f9;
    }

    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 9999px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }

    .drawer-enter {
      transform: translateX(100%);
    }

    .drawer-open {
      transform: translateX(0);
    }

    .logo {
      width: 42px;
      height: 42px;
      border-radius: 12px;
    }
  </style>
</head>

<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex flex-col">

  <!-- Top Navigation — Admin Dashboard Only -->
  <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between py-3 sm:h-16">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl overflow-hidden flex items-center justify-center shadow-md shadow-brand-600/20">
            <img src="logo.jpeg" alt="UniFix Logo" class="w-full h-full object-cover">
          </div>
          <div>
            <h1 class="text-lg font-bold text-slate-900 tracking-tight leading-none">UniFix</h1>
            <p class="text-xs text-slate-500 mt-0.5">Campus Complaint Management System</p>
          </div>
        </div>
        <button type="button" onclick="handleLogout()"
          class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-md shadow-brand-600/20 transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2"
          aria-label="Log out">
          <i data-lucide="log-out" class="w-4 h-4"></i>
          <span>Logout</span>
        </button>
      </div>
    </div>
  </header>

  <!-- Context Banner -->
  <div id="role-banner" class="bg-brand-900 text-white text-xs sm:text-sm py-2.5 px-4 transition-colors duration-300">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-1">
      <div class="flex items-center gap-2">
        <i id="role-banner-icon" data-lucide="info" class="w-4 h-4 text-brand-100 shrink-0"></i>
        <span id="role-banner-text">You are viewing the <strong>Admin / Authority Dashboard</strong>. Click
          <em>Manage</em> on any ticket to assign staff and post resolutions.</span>
      </div>
      <span class="text-brand-100/80 text-xs hidden md:inline">Tip: Use <em>Manage</em> on any ticket to update status,
        priority, staff member, and official remarks.</span>
    </div>
  </div>

  <!-- Main Content Container -->
  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

    <!-- ========================================== -->
    <!-- VIEW 2: ADMIN / AUTHORITY DASHBOARD        -->
    <!-- ========================================== -->
    <section id="view-admin" class="space-y-6">

      <!-- KPI Summary Cards -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Tickets</p>
            <p id="kpi-total" class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">0</p>
            <p class="text-xs text-slate-500 mt-1">All campus categories</p>
          </div>
          <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center">
            <i data-lucide="layers" class="w-6 h-6"></i>
          </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Pending Review</p>
            <p id="kpi-pending" class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">0</p>
            <p class="text-xs text-slate-500 mt-1">Awaiting action</p>
          </div>
          <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <i data-lucide="clock" class="w-6 h-6"></i>
          </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">In Progress</p>
            <p id="kpi-progress" class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">0</p>
            <p class="text-xs text-slate-500 mt-1">Assigned to teams</p>
          </div>
          <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <i data-lucide="wrench" class="w-6 h-6"></i>
          </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Resolved</p>
            <p id="kpi-resolved" class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">0</p>
            <p id="kpi-rate" class="text-xs text-emerald-600 font-medium mt-1">0% resolution rate</p>
          </div>
          <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <i data-lucide="check-circle-2" class="w-6 h-6"></i>
          </div>
        </div>
      </div>

      <!-- Category Distribution Visual Bar -->
      <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs">
        <div class="flex items-center justify-between mb-3">
          <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
            <i data-lucide="bar-chart-3" class="w-4 h-4 text-brand-600"></i>
            Complaints Breakdown by Category
          </h3>
          <span class="text-xs text-slate-400">Live distribution</span>
        </div>
        <div id="category-breakdown-bar" class="w-full h-3 rounded-full bg-slate-100 overflow-hidden flex gap-0.5">
        </div>
        <div id="category-breakdown-legend" class="flex flex-wrap gap-x-5 gap-y-2 mt-3 text-xs text-slate-600"></div>
      </div>

      <!-- Search & Filter Toolbar -->
      <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col md:flex-row gap-3">
        <div class="relative flex-1">
          <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
          <input type="text" id="admin-search" oninput="renderAdminDashboard()"
            placeholder="Search by Ticket ID, title, student name, or block..."
            class="w-full pl-10 pr-4 py-2 text-sm rounded-xl border border-slate-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none transition" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <select id="admin-filter-status" onchange="renderAdminDashboard()"
            class="px-3 py-2 text-sm rounded-xl border border-slate-200 bg-white focus:border-brand-500 outline-none">
            <option value="ALL">All Statuses</option>
            <option value="Pending">Pending</option>
            <option value="Assigned">Assigned</option>
            <option value="In Progress">In Progress</option>
            <option value="Resolved">Resolved</option>
          </select>

          <select id="admin-filter-category" onchange="renderAdminDashboard()"
            class="px-3 py-2 text-sm rounded-xl border border-slate-200 bg-white focus:border-brand-500 outline-none">
            <option value="ALL">All Categories</option>
            <option value="IT & Wi-Fi">IT & Wi-Fi</option>
            <option value="Hostel & Mess">Hostel & Mess</option>
            <option value="Academic & Labs">Academic & Labs</option>
            <option value="Infrastructure & Maintenance">Infrastructure & Maintenance</option>
            <option value="Library">Library</option>
            <option value="Transport">Transport</option>
            <option value="Security">Security</option>
          </select>

          <select id="admin-filter-priority" onchange="renderAdminDashboard()"
            class="px-3 py-2 text-sm rounded-xl border border-slate-200 bg-white focus:border-brand-500 outline-none">
            <option value="ALL">All Priorities</option>
            <option value="Urgent">Urgent</option>
            <option value="High">High</option>
            <option value="Medium">Medium</option>
            <option value="Low">Low</option>
          </select>
        </div>
      </div>

      <!-- Complaints Table (Desktop) & Cards (Mobile) -->
      <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr
                class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <th class="py-3.5 px-4">Ticket ID</th>
                <th class="py-3.5 px-4">Complaint & Location</th>
                <th class="py-3.5 px-4 hidden md:table-cell">Category</th>
                <th class="py-3.5 px-4 hidden sm:table-cell">Priority</th>
                <th class="py-3.5 px-4">Status</th>
                <th class="py-3.5 px-4 hidden lg:table-cell">Assigned Staff</th>
                <th class="py-3.5 px-4 text-right">Action</th>
              </tr>
            </thead>
            <tbody id="admin-table-body" class="divide-y divide-slate-100 text-sm">
              <!-- Populated dynamically -->
            </tbody>
          </table>
        </div>
        <div id="admin-empty-state" class="hidden py-12 px-4 text-center">
          <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
            <i data-lucide="inbox" class="w-6 h-6"></i>
          </div>
          <p class="text-sm font-semibold text-slate-700">No matching complaints found</p>
          <p class="text-xs text-slate-500 mt-1">Try clearing your search query or adjusting the filter dropdowns.</p>
        </div>
      </div>

    </section>

  </main>

  <!-- ========================================== -->
  <!-- ADMIN SLIDE-OVER DRAWER (MANAGE TICKET)    -->
  <!-- ========================================== -->
  <div id="manage-drawer-backdrop" onclick="closeManageDrawer()"
    class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-40 hidden transition-opacity"></div>
  <aside id="manage-drawer"
    class="fixed top-0 right-0 h-full w-full max-w-lg bg-white shadow-2xl z-50 transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col">

    <!-- Drawer Header -->
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
      <div>
        <div class="flex items-center gap-2">
          <span id="drawer-ticket-id"
            class="text-xs font-mono font-bold px-2.5 py-0.5 rounded-md bg-brand-100 text-brand-800">CMP-2026-101</span>
          <span id="drawer-ticket-date" class="text-xs text-slate-500">Nov 12, 2026</span>
        </div>
        <h3 class="text-base font-bold text-slate-900 mt-1">Manage & Resolve Complaint</h3>
      </div>
      <button onclick="closeManageDrawer()"
        class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/70 transition">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <!-- Drawer Body -->
    <div class="flex-1 overflow-y-auto p-6 space-y-6">

      <!-- Complaint Read-Only Details Card -->
      <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/80 space-y-3">
        <div class="flex items-start justify-between gap-2">
          <h4 id="drawer-title" class="font-bold text-slate-900 text-base leading-snug">Title</h4>
          <span id="drawer-category-badge"
            class="shrink-0 text-xs font-medium px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-700">Category</span>
        </div>
        <p id="drawer-desc" class="text-sm text-slate-600 leading-relaxed">Description goes here...</p>

        <div class="pt-2 border-t border-slate-200/80 grid grid-cols-2 gap-2 text-xs">
          <div>
            <span class="text-slate-400 block">Submitted By</span>
            <span id="drawer-student" class="font-semibold text-slate-800">Student Name</span>
          </div>
          <div>
            <span class="text-slate-400 block">Campus Location</span>
            <span id="drawer-location" class="font-semibold text-slate-800">Block / Room</span>
          </div>
        </div>
      </div>

      <!-- Authority Action Form -->
      <form id="manage-form" onsubmit="saveTicketChanges(event)" class="space-y-4">
        <input type="hidden" id="edit-ticket-id" />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Ticket Status</label>
            <select id="edit-status"
              class="w-full px-3.5 py-2.5 text-sm font-medium rounded-xl border border-slate-300 bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none">
              <option value="Pending">Pending</option>
              <option value="Assigned">Assigned</option>
              <option value="In Progress">In Progress</option>
              <option value="Resolved">Resolved</option>
              
            </select>
          </div>

          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Priority Level</label>
            <select id="edit-priority"
              class="w-full px-3.5 py-2.5 text-sm font-medium rounded-xl border border-slate-300 bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none">
              <option value="Low">Low</option>
              <option value="Medium">Medium</option>
              <option value="High">High</option>
              <option value="Urgent">Urgent</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Assign Staff Member</label>
          <select id="edit-staff"
            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none">
            <option value="">Unassigned</option>
          </select>
        </div>

        <div>
          <div class="flex items-center justify-between mb-1.5">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Official Authority
              Remarks</label>
            <span class="text-[11px] text-slate-400">Visible to student</span>
          </div>
          <textarea id="edit-remarks" rows="4"
            placeholder="Enter action taken, technician dispatch ETA, or resolution notes..."
            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 outline-none resize-none"></textarea>
        </div>

        <!-- Quick Canned Responses for Easy Testing -->
        <div>
          <span class="text-[11px] font-semibold text-slate-400 block mb-1.5">Quick Fill Templates:</span>
          <div class="flex flex-wrap gap-1.5">
            <button type="button"
              onclick="applyQuickRemark('Technician has been assigned and will inspect the site within 4 hours.')"
              class="text-xs px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">+ Assign
              Technician</button>
            <button type="button"
              onclick="applyQuickRemark('Issue has been resolved and verified on-site. Please reopen if problem persists.')"
              class="text-xs px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 transition">+
              Mark Resolved</button>
          </div>
        </div>
      </form>

    </div>

    <!-- Drawer Footer -->
    <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex items-center justify-end gap-3">
      <button type="button" onclick="closeManageDrawer()"
        class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-300 rounded-xl transition">Cancel</button>
      <button type="submit" form="manage-form"
        class="px-5 py-2 text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-md shadow-brand-600/20 flex items-center gap-2 transition">
        <i data-lucide="check" class="w-4 h-4"></i>
        <span>Update Ticket</span>
      </button>
    </div>
  </aside>

  <!-- ========================================== -->
  <!-- TOAST NOTIFICATION CONTAINER               -->
  <!-- ========================================== -->
  <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 pointer-events-none"></div>

  <!-- ========================================== -->
  <!-- APPLICATION SUPPORT FUNCTIONS              -->
  <!-- ========================================== -->
  <script>
    let complaints = [];
    let staffList = [];

    // Category colors used by the admin dashboard breakdown.
    // Kept consistent with the original working admin portal.
    const CATEGORY_COLORS = {
      'IT & Wi-Fi': 'bg-indigo-500',
      'Hostel & Mess': 'bg-amber-500',
      'Academic & Labs': 'bg-sky-500',
      'Infrastructure & Maintenance': 'bg-emerald-500',
      'Library': 'bg-purple-500',
      'Transport': 'bg-rose-500',
      'Security': 'bg-slate-600'
    };

    function getStatusBadgeHTML(status) {
      const styles = {
        'Pending': 'bg-amber-50 text-amber-700 border-amber-200 dot-amber',
        'Assigned': 'bg-violet-50 text-violet-700 border-violet-200 dot-violet',
        'In Progress': 'bg-blue-50 text-blue-700 border-blue-200 dot-blue',
        'Resolved': 'bg-emerald-50 text-emerald-700 border-emerald-200 dot-emerald',
        'Rejected': 'bg-rose-50 text-rose-700 border-rose-200 dot-rose'
      };
      const dots = {
        'Pending': 'bg-amber-500',
        'Assigned': 'bg-violet-500',
        'In Progress': 'bg-blue-500',
        'Resolved': 'bg-emerald-500',
        'Rejected': 'bg-rose-500'
      };
      const cls = styles[status] || styles['Pending'];
      const dotCls = dots[status] || 'bg-slate-400';

      return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border ${cls}">
        <span class="w-1.5 h-1.5 rounded-full ${dotCls}"></span>
        ${status}
      </span>`;
    }

    function getPriorityBadgeHTML(priority) {
      const map = {
        'Low': 'bg-slate-100 text-slate-600',
        'Medium': 'bg-sky-50 text-sky-700',
        'High': 'bg-orange-50 text-orange-700',
        'Urgent': 'bg-rose-100 text-rose-700 font-bold'
      };
      return `<span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold ${map[priority] || map['Medium']}">${priority}</span>`;
    }


    function renderStudentTickets() {
      // Intentionally empty: this standalone page contains only the Admin Dashboard.
    }

    // Admin Dashboard KPIs, Chart & Table Rendering
    function updateNavBadge() {
      const pendingCount = complaints.filter(c => c.status === 'Pending').length;
      document.getElementById('nav-pending-badge').textContent = pendingCount;
    }

    function renderAdminDashboard() {
      const total = complaints.length;
      const pending = complaints.filter(c => c.status === 'Pending').length;
      const inProgress = complaints.filter(c => c.status === 'In Progress').length;
      const resolved = complaints.filter(c => c.status === 'Resolved').length;
      const rate = total > 0 ? Math.round((resolved / total) * 100) : 0;

      document.getElementById('kpi-total').textContent = total;
      document.getElementById('kpi-pending').textContent = pending;
      document.getElementById('kpi-progress').textContent = inProgress;
      document.getElementById('kpi-resolved').textContent = resolved;
      document.getElementById('kpi-rate').textContent = `${rate}% resolution rate`;

      renderCategoryBreakdown();

      // Filter logic
      const query = document.getElementById('admin-search').value.toLowerCase().trim();
      const statusFilter = document.getElementById('admin-filter-status').value;
      const categoryFilter = document.getElementById('admin-filter-category').value;
      const priorityFilter = document.getElementById('admin-filter-priority').value;

      const filtered = complaints.filter(c => {
        const matchesQuery = !query ||
          c.id.toLowerCase().includes(query) ||
          c.title.toLowerCase().includes(query) ||
          c.studentName.toLowerCase().includes(query) ||
          c.location.toLowerCase().includes(query);
        const matchesStatus = statusFilter === 'ALL' || c.status === statusFilter;
        const matchesCat = categoryFilter === 'ALL' || c.category === categoryFilter;
        const matchesPrio = priorityFilter === 'ALL' || c.priority === priorityFilter;
        return matchesQuery && matchesStatus && matchesCat && matchesPrio;
      });

      const tbody = document.getElementById('admin-table-body');
      const emptyState = document.getElementById('admin-empty-state');

      if (filtered.length === 0) {
        tbody.innerHTML = '';
        emptyState.classList.remove('hidden');
        return;
      }

      emptyState.classList.add('hidden');
      tbody.innerHTML = filtered.map(c => `
        <tr class="hover:bg-slate-50/90 transition-colors group">
          <td class="py-3.5 px-4 align-top">
            <span class="font-mono text-xs font-bold text-slate-800">${c.id}</span>
            <span class="block text-[11px] text-slate-400 mt-0.5">${c.createdAt.split('·')[0]}</span>
          </td>
          <td class="py-3.5 px-4 align-top max-w-xs">
            <p class="font-semibold text-slate-900 line-clamp-1">${escapeHTML(c.title)}</p>
            <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">${escapeHTML(c.location)} · <span class="text-slate-600 font-medium">${escapeHTML(c.studentName)}</span></p>
          </td>
          <td class="py-3.5 px-4 align-top hidden md:table-cell">
            <span class="text-xs font-medium px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700">${c.category}</span>
          </td>
          <td class="py-3.5 px-4 align-top hidden sm:table-cell">
            ${getPriorityBadgeHTML(c.priority)}
          </td>
          <td class="py-3.5 px-4 align-top">
            ${getStatusBadgeHTML(c.status)}
          </td>
          <td class="py-3.5 px-4 align-top hidden lg:table-cell">
            <span class="text-xs ${c.assignedDept === 'Unassigned' ? 'text-slate-400 italic' : 'text-slate-700 font-medium'}">${escapeHTML(c.assignedDept)}</span>
          </td>
          <td class="py-3.5 px-4 align-top text-right">
            <button onclick="openManageDrawer('${c.id}')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-brand-50 text-brand-700 hover:bg-brand-600 hover:text-white border border-brand-200/70 transition">
              <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
              <span>Manage</span>
            </button>
          </td>
        </tr>
      `).join('');

      lucide.createIcons();
    }

    function renderCategoryBreakdown() {
      const bar = document.getElementById('category-breakdown-bar');
      const legend = document.getElementById('category-breakdown-legend');
      const total = complaints.length;

      if (total === 0) {
        bar.innerHTML = '';
        legend.innerHTML = '<span class="text-slate-400">No tickets available.</span>';
        return;
      }

      const counts = {};
      complaints.forEach(c => {
        counts[c.category] = (counts[c.category] || 0) + 1;
      });

      const entries = Object.entries(counts).sort((a, b) => b[1] - a[1]);

      bar.innerHTML = entries.map(([cat, count]) => {
        const pct = (count / total) * 100;
        const color = CATEGORY_COLORS[cat] || 'bg-slate-400';
        return `<div style="width: ${pct}%" class="${color} h-full transition-all duration-500" title="${cat}: ${count}"></div>`;
      }).join('');

      legend.innerHTML = entries.map(([cat, count]) => {
        const color = CATEGORY_COLORS[cat] || 'bg-slate-400';
        return `
          <div class="flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-full ${color}"></span>
            <span class="font-medium text-slate-700">${cat}</span>
            <span class="text-slate-400">(${count})</span>
          </div>`;
      }).join('');
    }

    // Slide-Over Drawer Controls
    function openManageDrawer(ticketId) {
      const ticket = complaints.find(c => c.id === ticketId);
      if (!ticket) return;

      document.getElementById('edit-ticket-id').value = ticket.id;
      document.getElementById('drawer-ticket-id').textContent = ticket.id;
      document.getElementById('drawer-ticket-date').textContent = ticket.createdAt;
      document.getElementById('drawer-title').textContent = ticket.title;
      document.getElementById('drawer-desc').textContent = ticket.description;
      document.getElementById('drawer-category-badge').textContent = ticket.category;
      document.getElementById('drawer-student').textContent = ticket.isAnonymous
        ? 'Anonymous Student'
        : `${ticket.studentName} (${ticket.studentId})`;
      document.getElementById('drawer-location').textContent = ticket.location;

      document.getElementById('edit-status').value = ticket.status;
      document.getElementById('edit-priority').value = ticket.priority;
      document.getElementById('edit-department').value = ticket.assignedDept;
      document.getElementById('edit-remarks').value = ticket.remarks || '';

      const backdrop = document.getElementById('manage-drawer-backdrop');
      const drawer = document.getElementById('manage-drawer');
      backdrop.classList.remove('hidden');
      requestAnimationFrame(() => {
        drawer.classList.remove('translate-x-full');
      });
      lucide.createIcons();
    }

    function closeManageDrawer() {
      const backdrop = document.getElementById('manage-drawer-backdrop');
      const drawer = document.getElementById('manage-drawer');
      drawer.classList.add('translate-x-full');
      setTimeout(() => {
        backdrop.classList.add('hidden');
      }, 280);
    }

    function applyQuickRemark(text) {
      const textarea = document.getElementById('edit-remarks');
      textarea.value = text;
      textarea.focus();
    }

    function saveTicketChanges(event) {
      event.preventDefault();
      const id = document.getElementById('edit-ticket-id').value;
      const index = complaints.findIndex(c => c.id === id);
      if (index === -1) return;

      complaints[index].status = document.getElementById('edit-status').value;
      complaints[index].priority = document.getElementById('edit-priority').value;
      complaints[index].assignedDept = document.getElementById('edit-department').value;
      complaints[index].remarks = document.getElementById('edit-remarks').value.trim();
      complaints[index].updatedAt = getFormattedTimestamp();

      saveComplaints();
      renderAll();
      closeManageDrawer();
      showToast(`Updated <strong>${id}</strong> to <strong>${complaints[index].status}</strong>.`, 'info');
    }

    //  controls are intentionally disabled on this standalone Admin Dashboard.

    // Toast Notification Utility
    function showToast(htmlMessage, type = 'success') {
      const container = document.getElementById('toast-container');
      const toast = document.createElement('div');
      const iconName = type === 'success' ? 'check-circle-2' : 'info';
      const accent = type === 'success' ? 'border-emerald-500 text-emerald-600' : 'border-brand-500 text-brand-600';

      toast.className = `pointer-events-auto bg-white border-l-4 ${accent} shadow-xl rounded-xl px-4 py-3 flex items-center gap-3 text-sm text-slate-800 max-w-sm transition-all duration-300 translate-y-2 opacity-0`;
      toast.innerHTML = `
        <i data-lucide="${iconName}" class="w-5 h-5 shrink-0"></i>
        <span class="leading-snug">${htmlMessage}</span>
      `;

      container.appendChild(toast);
      lucide.createIcons();

      requestAnimationFrame(() => {
        toast.classList.remove('translate-y-2', 'opacity-0');
      });

      setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => toast.remove(), 300);
      }, 3500);
    }

    // Prevent XSS on user inputs
    function escapeHTML(str) {
      if (!str) return '';
      return str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }
  </script>


<script>
(function(){
 let staffList=[];
 function mapComplaint(c){return {id:'CMP-'+String(c.id).padStart(5,'0'),dbId:Number(c.id),studentName:c.student_name||'Student',studentId:c.student_code||'',location:c.location||'',category:c.category||'',priority:c.priority||'Medium',title:c.title||'',description:c.description||'',status:c.status||'Pending',assignedDept:c.staff_name||'Unassigned',assignedStaffId:c.assigned_staff_id?String(c.assigned_staff_id):'',remarks:c.resolution_remarks||'',createdAt:c.created_at||'',updatedAt:c.updated_at||''};}
 async function api(url,opt){const r=await fetch(url,opt);const d=await r.json();if(!r.ok&&!d.message)throw new Error('Request failed');return d;}
 function populateStaff(){const el=document.getElementById('edit-staff');if(!el)return;el.innerHTML='<option value="">Unassigned</option>'+staffList.map(s=>`<option value="${s.id}">${escapeHTML(s.name)} (${escapeHTML(s.user_code)})</option>`).join('');}
 window.loadComplaints=async function(){try{const [c,db]=await Promise.all([api('api/get_complaints.php'),api('api/dashboard.php')]);if(!c.success)throw new Error(c.message);complaints=c.complaints.map(mapComplaint);staffList=db.staff_list||[];populateStaff();renderAdminDashboard();lucide.createIcons();}catch(e){console.error(e);showToast('Unable to load admin data from the database.','error');}};
 window.renderAll=function(){renderAdminDashboard();lucide.createIcons();};
 window.renderAdminDashboard=function(){
  const total=complaints.length,pending=complaints.filter(c=>c.status==='Pending').length,assigned=complaints.filter(c=>c.status==='Assigned').length,progress=complaints.filter(c=>c.status==='In Progress').length,resolved=complaints.filter(c=>c.status==='Resolved').length;
  document.getElementById('kpi-total').textContent=total;document.getElementById('kpi-pending').textContent=pending;document.getElementById('kpi-progress').textContent=progress;document.getElementById('kpi-resolved').textContent=resolved;document.getElementById('kpi-rate').textContent=total?Math.round(resolved/total*100)+'% resolution rate':'0% resolution rate';
  if(typeof renderCategoryBreakdown==='function')renderCategoryBreakdown();
  const q=(document.getElementById('admin-search')?.value||'').toLowerCase().trim(), sf=document.getElementById('admin-filter-status')?.value||'ALL', cf=document.getElementById('admin-filter-category')?.value||'ALL', pf=document.getElementById('admin-filter-priority')?.value||'ALL';
  const filtered=complaints.filter(c=>(!q||[c.id,c.title,c.studentName,c.location,c.category,c.assignedDept].join(' ').toLowerCase().includes(q))&&(sf==='ALL'||c.status===sf)&&(cf==='ALL'||c.category===cf)&&(pf==='ALL'||c.priority===pf));
  const body=document.getElementById('admin-table-body'),empty=document.getElementById('admin-empty-state');if(!filtered.length){body.innerHTML='';empty.classList.remove('hidden');return;}empty.classList.add('hidden');
  body.innerHTML=filtered.map(c=>`<tr class="hover:bg-slate-50/90 transition-colors"><td class="py-3.5 px-4"><span class="font-mono text-xs font-bold">${escapeHTML(c.id)}</span><span class="block text-[11px] text-slate-400 mt-0.5">${escapeHTML(c.createdAt)}</span></td><td class="py-3.5 px-4"><p class="font-semibold text-slate-900">${escapeHTML(c.title)}</p><p class="text-xs text-slate-500 mt-0.5">${escapeHTML(c.location)} · ${escapeHTML(c.studentName)}</p></td><td class="py-3.5 px-4 hidden md:table-cell"><span class="text-xs font-medium px-2.5 py-1 rounded-lg bg-slate-100">${escapeHTML(c.category)}</span></td><td class="py-3.5 px-4 hidden sm:table-cell">${getPriorityBadgeHTML(c.priority)}</td><td class="py-3.5 px-4">${getStatusBadgeHTML(c.status)}</td><td class="py-3.5 px-4 hidden lg:table-cell"><span class="text-xs ${c.assignedStaffId?'text-slate-700 font-medium':'text-slate-400 italic'}">${escapeHTML(c.assignedDept)}</span></td><td class="py-3.5 px-4 text-right"><button onclick="openManageDrawer('${escapeHTML(c.id)}')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-brand-50 text-brand-700 border border-brand-200">Manage</button></td></tr>`).join('');lucide.createIcons();
 };
 window.openManageDrawer=async function(ticketId){const t=complaints.find(c=>c.id===ticketId);if(!t)return;try{const db=await api('api/dashboard.php');if(db.success&&Array.isArray(db.staff_list)){staffList=db.staff_list;}}catch(e){console.warn('Unable to refresh staff list:',e);}populateStaff();document.getElementById('edit-ticket-id').value=t.dbId;document.getElementById('drawer-ticket-id').textContent=t.id;document.getElementById('drawer-ticket-date').textContent=t.createdAt;document.getElementById('drawer-title').textContent=t.title;document.getElementById('drawer-desc').textContent=t.description;document.getElementById('drawer-category-badge').textContent=t.category;document.getElementById('drawer-student').textContent=`${t.studentName} (${t.studentId})`;document.getElementById('drawer-location').textContent=t.location;document.getElementById('edit-status').value=t.status;document.getElementById('edit-priority').value=t.priority;populateStaff();document.getElementById('edit-staff').value=t.assignedStaffId||'';document.getElementById('edit-remarks').value=t.remarks||'';document.getElementById('manage-drawer-backdrop').classList.remove('hidden');requestAnimationFrame(()=>document.getElementById('manage-drawer').classList.remove('translate-x-full'));lucide.createIcons();};
 window.saveTicketChanges=async function(event){event.preventDefault();const fd=new FormData();fd.append('complaint_id',document.getElementById('edit-ticket-id').value);fd.append('status',document.getElementById('edit-status').value);fd.append('priority',document.getElementById('edit-priority').value);fd.append('assigned_staff_id',document.getElementById('edit-staff').value);fd.append('remarks',document.getElementById('edit-remarks').value.trim());try{const d=await api('api/update_status.php',{method:'POST',body:fd});if(!d.success)throw new Error(d.message);closeManageDrawer();showToast(d.message,'info');await loadComplaints();}catch(e){alert(e.message);}};
 window.handleLogout=function(){if(confirm('Are you sure you want to log out?'))window.location.href='api/logout.php';};
 document.addEventListener('DOMContentLoaded',()=>loadComplaints());
})();
</script>

</body>



</html>
