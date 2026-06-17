/* ===== TASKU APP - MAIN JAVASCRIPT ===== */

// ===== DATA STORE =====
const AppData = {
  user: {
    name: 'Deni Maulana',
    email: 'deni.maulana@mahasiswa.ac.id',
    nim: '22112345',
    jurusan: 'Teknik Informatika',
    semester: 4,
    angkatan: 2022
  },

  tasks: [
    { id: 1, name: 'Laporan Praktikum', course: 'Basis Data', deadline: '2026-06-18', priority: 'high', done: false, color: '#DC2626', desc: 'Laporan praktikum minggu ke-8 tentang normalisasi database.' },
    { id: 2, name: 'Proyek Akhir', course: 'Pemrograman Web', deadline: '2026-06-21', priority: 'medium', done: false, color: '#E9840A', desc: 'Membuat aplikasi web full-stack dengan Laravel dan Vue.' },
    { id: 3, name: 'Makalah', course: 'Kecerdasan Buatan', deadline: '2026-06-23', priority: 'low', done: false, color: '#4361EE', desc: 'Makalah tentang implementasi machine learning dalam kesehatan.' },
    { id: 4, name: 'Tugas 2', course: 'Matematika Diskrit', deadline: '2026-06-28', priority: 'low', done: false, color: '#7C3AED', desc: 'Mengerjakan soal-soal graf dan pohon.' },
    { id: 5, name: 'Quiz Bab 3', course: 'Basis Data', deadline: '2026-06-15', priority: 'high', done: true, color: '#DC2626', desc: 'Quiz tentang SQL advanced.' },
    { id: 6, name: 'Presentasi Kelompok', course: 'Pemrograman Web', deadline: '2026-06-14', priority: 'medium', done: true, color: '#E9840A', desc: 'Presentasi progress proyek akhir.' },
    { id: 7, name: 'Tugas 1', course: 'Kecerdasan Buatan', deadline: '2026-06-10', priority: 'low', done: true, color: '#4361EE', desc: 'Implementasi algoritma pencarian.' },
    { id: 8, name: 'Resume Kuliah', course: 'Matematika Diskrit', deadline: '2026-06-12', priority: 'low', done: true, color: '#7C3AED', desc: 'Resume materi kuliah pertemuan 1-5.' },
  ],

  reminders: [
    { id: 1, name: 'Tugas Basis Data', detail: '1 hari sebelum deadline', active: true },
    { id: 2, name: 'Tugas Pemrograman Web', detail: '3 jam sebelum deadline', active: true },
    { id: 3, name: 'Tugas Kecerdasan Buatan', detail: '2 hari sebelum deadline', active: false },
    { id: 4, name: 'Presentasi Pemrograman Web', detail: '1 hari sebelum acara', active: true },
    { id: 5, name: 'Quiz Matematika Diskrit', detail: '12 jam sebelum ujian', active: false },
  ],

  courses: [
    { id: 1, name: 'Basis Data', code: 'IF301', sks: 3, dosen: 'Dr. Andi Susanto', color: '#DC2626', tasks: 3, done: 2 },
    { id: 2, name: 'Pemrograman Web', code: 'IF302', sks: 4, dosen: 'Ir. Siti Rahayu', color: '#E9840A', tasks: 3, done: 2 },
    { id: 3, name: 'Kecerdasan Buatan', code: 'IF303', sks: 3, dosen: 'Prof. Budi Santoso', color: '#4361EE', tasks: 2, done: 1 },
    { id: 4, name: 'Matematika Diskrit', code: 'IF201', sks: 3, dosen: 'Dr. Citra Dewi', color: '#7C3AED', tasks: 2, done: 2 },
    { id: 5, name: 'Sistem Operasi', code: 'IF304', sks: 3, dosen: 'Dr. Reza Firmansyah', color: '#16A34A', tasks: 1, done: 0 },
    { id: 6, name: 'Jaringan Komputer', code: 'IF305', sks: 3, dosen: 'Ir. Maya Putri', color: '#0891B2', tasks: 1, done: 1 },
  ],

  notes: [
    { id: 1, title: 'Normalisasi Database', content: 'Normalisasi database adalah proses mengorganisasi tabel agar mengurangi redundansi data. 1NF, 2NF, 3NF, BCNF...', date: '14 Jun 2026', color: '#DC2626' },
    { id: 2, title: 'Algoritma Greedy', content: 'Algoritma greedy membuat pilihan optimal lokal di setiap langkah dengan harapan mendapatkan solusi optimal global.', date: '12 Jun 2026', color: '#4361EE' },
    { id: 3, title: 'CSS Flexbox Tips', content: 'justify-content: space-between membagi ruang secara merata. align-items: center untuk vertikal centering.', date: '10 Jun 2026', color: '#E9840A' },
    { id: 4, title: 'Graf dan Pohon', content: 'Graf adalah kumpulan vertex dan edge. Pohon adalah graf connected tanpa siklus. Traversal: BFS, DFS.', date: '8 Jun 2026', color: '#7C3AED' },
    { id: 5, title: 'Neural Network Basics', content: 'Neural network terinspirasi dari otak manusia. Terdiri dari input layer, hidden layers, dan output layer.', date: '5 Jun 2026', color: '#16A34A' },
  ]
};

// ===== CURRENT STATE =====
let currentPage = 'dashboard';
let currentCalendarMonth = new Date(2026, 5, 1); // June 2026
let currentFullCalMonth = new Date(2026, 5, 1);
let taskFilter = 'all';
let editingTask = null;

// ===== NAVIGATION =====
function navigate(page) {
  // Hide all pages
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));

  // Show target page
  const pageEl = document.getElementById('page-' + page);
  if (pageEl) pageEl.classList.add('active');

  // Activate nav item
  const navEl = document.querySelector(`.nav-item[data-page="${page}"]`);
  if (navEl) navEl.classList.add('active');

  currentPage = page;

  // Render page-specific content
  renderPage(page);
}

function renderPage(page) {
  switch(page) {
    case 'dashboard': renderDashboard(); break;
    case 'tugas': renderTugas(); break;
    case 'kalender': renderFullCalendar(); break;
    case 'statistik': renderStatistik(); break;
    case 'reminder': renderReminder(); break;
    case 'matakuliah': renderMataKuliah(); break;
    case 'catatan': renderCatatan(); break;
    case 'profil': renderProfil(); break;
    case 'pengaturan': renderPengaturan(); break;
  }
}

// ===== DASHBOARD =====
function renderDashboard() {
  const done = AppData.tasks.filter(t => t.done).length;
  const undone = AppData.tasks.filter(t => !t.done).length;
  const total = AppData.tasks.length;
  const today = new Date();
  const nearDeadline = AppData.tasks.filter(t => {
    if (t.done) return false;
    const dl = new Date(t.deadline);
    const diff = (dl - today) / (1000 * 60 * 60 * 24);
    return diff <= 5 && diff >= 0;
  }).length;
  const overdue = AppData.tasks.filter(t => {
    if (t.done) return false;
    return new Date(t.deadline) < today;
  }).length;

  document.getElementById('stat-total').textContent = total;
  document.getElementById('stat-selesai').textContent = done;
  document.getElementById('stat-deadline').textContent = nearDeadline;
  document.getElementById('stat-tertunda').textContent = overdue;

  renderDeadlineList();
  renderMiniCalendar();
  renderReminderSidebar();
}

function renderDeadlineList() {
  const container = document.getElementById('deadline-list');
  if (!container) return;

  const today = new Date();
  const upcoming = AppData.tasks
    .filter(t => !t.done)
    .sort((a, b) => new Date(a.deadline) - new Date(b.deadline))
    .slice(0, 4);

  container.innerHTML = upcoming.map(task => {
    const dl = new Date(task.deadline);
    const diff = Math.ceil((dl - today) / (1000 * 60 * 60 * 24));
    const timeStr = diff === 0 ? 'Hari ini' : diff === 1 ? 'Besok' : diff < 0 ? 'Terlambat' : `${diff} Hari Lagi`;
    const dateStr = dl.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    const badgeClass = task.priority === 'high' ? 'badge-high' : task.priority === 'medium' ? 'badge-medium' : 'badge-low';
    const badgeText = task.priority === 'high' ? 'Tinggi' : task.priority === 'medium' ? 'Sedang' : 'Rendah';

    return `
      <div class="deadline-item">
        <div class="deadline-dot" style="background:${task.color}"></div>
        <div class="deadline-info">
          <div class="deadline-name">${task.name}</div>
          <div class="deadline-sub">${task.course}</div>
        </div>
        <div style="text-align:right">
          <div class="deadline-time">${timeStr}</div>
          <div class="deadline-date">${dateStr}</div>
        </div>
        <span class="badge ${badgeClass}">${badgeText}</span>
      </div>
    `;
  }).join('');
}

function renderReminderSidebar() {
  const container = document.getElementById('reminder-sidebar-list');
  if (!container) return;

  const active = AppData.reminders.slice(0, 3);
  container.innerHTML = active.map(r => `
    <div class="reminder-item">
      <div class="reminder-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
          <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
      </div>
      <div class="reminder-info">
        <div class="reminder-name">${r.name}</div>
        <div class="reminder-time">${r.detail}</div>
      </div>
      <label class="toggle">
        <input type="checkbox" ${r.active ? 'checked' : ''} onchange="toggleReminder(${r.id})">
        <span class="toggle-track"></span>
      </label>
    </div>
  `).join('');
}

// ===== MINI CALENDAR =====
function renderMiniCalendar() {
  const container = document.getElementById('mini-cal-grid');
  const title = document.getElementById('mini-cal-title');
  if (!container) return;

  const year = currentCalendarMonth.getFullYear();
  const month = currentCalendarMonth.getMonth();

  title.textContent = currentCalendarMonth.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });

  const firstDay = new Date(year, month, 1).getDay();
  const daysInMonth = new Date(year, month + 1, 0).getDate();
  const daysInPrev = new Date(year, month, 0).getDate();

  const today = new Date();
  const taskDays = new Set(
    AppData.tasks.map(t => {
      const d = new Date(t.deadline);
      if (d.getFullYear() === year && d.getMonth() === month) return d.getDate();
      return null;
    }).filter(Boolean)
  );

  let html = '';
  const dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
  dayNames.forEach(d => { html += `<div class="cal-day-header">${d}</div>`; });

  // Prev month days
  for (let i = firstDay - 1; i >= 0; i--) {
    html += `<div class="cal-day other-month">${daysInPrev - i}</div>`;
  }

  // Current month days
  for (let d = 1; d <= daysInMonth; d++) {
    const isToday = today.getFullYear() === year && today.getMonth() === month && today.getDate() === d;
    const hasTask = taskDays.has(d);
    const classes = ['cal-day', isToday ? 'today' : '', hasTask ? 'has-task' : ''].filter(Boolean).join(' ');
    html += `<div class="${classes}">${d}</div>`;
  }

  // Next month days
  const totalCells = Math.ceil((firstDay + daysInMonth) / 7) * 7;
  for (let d = 1; d <= totalCells - firstDay - daysInMonth; d++) {
    html += `<div class="cal-day other-month">${d}</div>`;
  }

  container.innerHTML = html;
}

function prevMiniMonth() {
  currentCalendarMonth = new Date(currentCalendarMonth.getFullYear(), currentCalendarMonth.getMonth() - 1, 1);
  renderMiniCalendar();
}

function nextMiniMonth() {
  currentCalendarMonth = new Date(currentCalendarMonth.getFullYear(), currentCalendarMonth.getMonth() + 1, 1);
  renderMiniCalendar();
}

// ===== TUGAS PAGE =====
function renderTugas() {
  let filtered = AppData.tasks;
  if (taskFilter === 'undone') filtered = filtered.filter(t => !t.done);
  if (taskFilter === 'done') filtered = filtered.filter(t => t.done);

  const container = document.getElementById('task-list');
  if (!container) return;

  if (filtered.length === 0) {
    container.innerHTML = `
      <div class="empty-state">
        <div class="empty-state-icon">📝</div>
        <h3>Tidak ada tugas</h3>
        <p>Belum ada tugas yang sesuai filter. Tambahkan tugas baru untuk memulai.</p>
      </div>
    `;
    return;
  }

  container.innerHTML = filtered.map(task => {
    const dl = new Date(task.deadline);
    const dateStr = dl.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    const badgeClass = task.priority === 'high' ? 'badge-high' : task.priority === 'medium' ? 'badge-medium' : 'badge-low';
    const badgeText = task.priority === 'high' ? 'Tinggi' : task.priority === 'medium' ? 'Sedang' : 'Rendah';

    return `
      <div class="task-row ${task.done ? 'task-done' : ''}" onclick="toggleTaskDone(${task.id})">
        <div class="task-name-cell">
          <div class="task-color-dot" style="background:${task.color}"></div>
          <div>
            <div class="task-name">${task.name}</div>
            <div class="task-course">${task.course}</div>
          </div>
        </div>
        <div class="task-date">${dateStr}</div>
        <span class="badge ${badgeClass}">${badgeText}</span>
        <span class="badge ${task.done ? 'badge-done' : 'badge-green'}">${task.done ? 'Selesai' : 'Aktif'}</span>
        <div class="task-actions" onclick="event.stopPropagation()">
          <button class="task-action-btn" onclick="openEditTask(${task.id})" title="Edit">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
              <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
          </button>
          <button class="task-action-btn delete" onclick="deleteTask(${task.id})" title="Hapus">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <polyline points="3 6 5 6 21 6"/>
              <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
              <path d="M10 11v6M14 11v6"/>
              <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
            </svg>
          </button>
        </div>
      </div>
    `;
  }).join('');
}

function setTaskFilter(filter) {
  taskFilter = filter;
  document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
  document.querySelector(`.filter-tab[data-filter="${filter}"]`)?.classList.add('active');
  renderTugas();
}

function toggleTaskDone(id) {
  const task = AppData.tasks.find(t => t.id === id);
  if (task) {
    task.done = !task.done;
    renderTugas();
    showToast(task.done ? '✅ Tugas ditandai selesai!' : '🔄 Tugas diaktifkan kembali', 'success');
  }
}

function deleteTask(id) {
  const idx = AppData.tasks.findIndex(t => t.id === id);
  if (idx > -1) {
    AppData.tasks.splice(idx, 1);
    renderTugas();
    showToast('🗑️ Tugas dihapus', 'success');
  }
}

// ===== TASK MODAL =====
function openAddTask() {
  editingTask = null;
  document.getElementById('modal-title').textContent = 'Tambah Tugas';
  document.getElementById('task-form').reset();
  setSelectedPriority('medium');
  document.getElementById('task-modal').classList.add('open');
}

function openEditTask(id) {
  editingTask = AppData.tasks.find(t => t.id === id);
  if (!editingTask) return;

  document.getElementById('modal-title').textContent = 'Edit Tugas';
  document.getElementById('f-name').value = editingTask.name;
  document.getElementById('f-course').value = editingTask.course;
  document.getElementById('f-deadline').value = editingTask.deadline;
  document.getElementById('f-desc').value = editingTask.desc || '';
  setSelectedPriority(editingTask.priority);
  document.getElementById('task-modal').classList.add('open');
}

function closeTaskModal() {
  document.getElementById('task-modal').classList.remove('open');
  editingTask = null;
}

function setSelectedPriority(priority) {
  document.querySelectorAll('.radio-option').forEach(el => {
    el.classList.remove('selected-high', 'selected-medium', 'selected-low');
  });
  const el = document.querySelector(`.radio-option[data-priority="${priority}"]`);
  if (el) el.classList.add(`selected-${priority}`);
  document.getElementById('f-priority').value = priority;
}

function saveTask() {
  const name = document.getElementById('f-name').value.trim();
  const course = document.getElementById('f-course').value.trim();
  const deadline = document.getElementById('f-deadline').value;
  const priority = document.getElementById('f-priority').value;
  const desc = document.getElementById('f-desc').value.trim();

  if (!name || !course || !deadline) {
    showToast('⚠️ Lengkapi semua field yang diperlukan', 'warning');
    return;
  }

  const colorMap = { high: '#DC2626', medium: '#E9840A', low: '#4361EE' };
  const color = colorMap[priority];

  if (editingTask) {
    Object.assign(editingTask, { name, course, deadline, priority, desc, color });
    showToast('✅ Tugas berhasil diperbarui!', 'success');
  } else {
    const newTask = {
      id: Date.now(),
      name, course, deadline, priority, desc, color,
      done: false
    };
    AppData.tasks.unshift(newTask);
    showToast('✅ Tugas berhasil ditambahkan!', 'success');
  }

  closeTaskModal();
  renderTugas();
  if (currentPage === 'dashboard') renderDashboard();
}

// ===== FULL CALENDAR =====
function renderFullCalendar() {
  const container = document.getElementById('full-cal-grid');
  const title = document.getElementById('full-cal-title');
  if (!container) return;

  const year = currentFullCalMonth.getFullYear();
  const month = currentFullCalMonth.getMonth();

  title.textContent = currentFullCalMonth.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });

  const firstDay = new Date(year, month, 1).getDay();
  const daysInMonth = new Date(year, month + 1, 0).getDate();
  const daysInPrev = new Date(year, month, 0).getDate();
  const today = new Date();

  const tasksByDay = {};
  AppData.tasks.forEach(task => {
    const d = new Date(task.deadline);
    if (d.getFullYear() === year && d.getMonth() === month) {
      const day = d.getDate();
      if (!tasksByDay[day]) tasksByDay[day] = [];
      tasksByDay[day].push(task);
    }
  });

  const dayHeaders = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
  let html = dayHeaders.map(d => `<div class="full-cal-day-header">${d}</div>`).join('');

  // Prev month
  for (let i = firstDay - 1; i >= 0; i--) {
    html += `<div class="full-cal-cell other-month"><div class="cell-date">${daysInPrev - i}</div></div>`;
  }

  // Current month
  for (let d = 1; d <= daysInMonth; d++) {
    const isToday = today.getFullYear() === year && today.getMonth() === month && today.getDate() === d;
    const dayTasks = tasksByDay[d] || [];
    const eventsHtml = dayTasks.slice(0, 2).map(t =>
      `<span class="cal-event ${t.priority}">${t.name}</span>`
    ).join('');
    const moreHtml = dayTasks.length > 2 ? `<span class="cal-event green">+${dayTasks.length - 2} lagi</span>` : '';

    html += `
      <div class="full-cal-cell ${isToday ? 'today' : ''}">
        <div class="cell-date">${d}</div>
        ${eventsHtml}${moreHtml}
      </div>
    `;
  }

  // Next month
  const totalCells = Math.ceil((firstDay + daysInMonth) / 7) * 7;
  for (let d = 1; d <= totalCells - firstDay - daysInMonth; d++) {
    html += `<div class="full-cal-cell other-month"><div class="cell-date">${d}</div></div>`;
  }

  container.innerHTML = html;
}

function prevFullMonth() {
  currentFullCalMonth = new Date(currentFullCalMonth.getFullYear(), currentFullCalMonth.getMonth() - 1, 1);
  renderFullCalendar();
}

function nextFullMonth() {
  currentFullCalMonth = new Date(currentFullCalMonth.getFullYear(), currentFullCalMonth.getMonth() + 1, 1);
  renderFullCalendar();
}

// ===== STATISTIK =====
let donutChart = null;
let barChart = null;

function renderStatistik() {
  const done = AppData.tasks.filter(t => t.done).length;
  const undone = AppData.tasks.filter(t => !t.done).length;
  const total = AppData.tasks.length;
  const today = new Date();
  const overdue = AppData.tasks.filter(t => !t.done && new Date(t.deadline) < today).length;

  document.getElementById('stat-done-pct').textContent = total ? Math.round(done/total*100) + '%' : '0%';
  document.getElementById('stat-done-count').textContent = done + ' Tugas';
  document.getElementById('stat-undone-count').textContent = (undone - overdue) + ' Tugas';
  document.getElementById('stat-overdue-count').textContent = overdue + ' Tugas';

  setTimeout(() => {
    // Donut Chart
    const ctx1 = document.getElementById('donutChart')?.getContext('2d');
    if (ctx1) {
      if (donutChart) donutChart.destroy();
      donutChart = new Chart(ctx1, {
        type: 'doughnut',
        data: {
          labels: ['Selesai', 'Belum Selesai', 'Terlambat'],
          datasets: [{
            data: [done, undone - overdue, overdue],
            backgroundColor: ['#40916C', '#95D5B2', '#E63946'],
            borderWidth: 0,
            hoverOffset: 8,
          }]
        },
        options: {
          cutout: '70%',
          plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.raw} tugas` } } },
          animation: { animateRotate: true, duration: 800 }
        }
      });
    }

    // Bar Chart
    const ctx2 = document.getElementById('barChart')?.getContext('2d');
    if (ctx2) {
      if (barChart) barChart.destroy();
      const labels = AppData.courses.map(c => c.name.split(' ').slice(0,2).join(' '));
      const data = AppData.courses.map(c => c.tasks > 0 ? Math.round(c.done / c.tasks * 100) : 0);
      const colors = AppData.courses.map(c => c.color);

      barChart = new Chart(ctx2, {
        type: 'bar',
        data: {
          labels,
          datasets: [{
            data,
            backgroundColor: colors.map(c => c + '22'),
            borderColor: colors,
            borderWidth: 2,
            borderRadius: 6,
            borderSkipped: false,
          }]
        },
        options: {
          responsive: true,
          plugins: { legend: { display: false } },
          scales: {
            y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%', font: { size: 11 } }, grid: { color: '#f0f0f0' } },
            x: { ticks: { font: { size: 11 } }, grid: { display: false } }
          },
          animation: { duration: 800 }
        }
      });
    }
  }, 100);

  // Progress bars
  renderProgressBars();
}

function renderProgressBars() {
  const container = document.getElementById('progress-list');
  if (!container) return;

  container.innerHTML = AppData.courses.map(c => {
    const pct = c.tasks > 0 ? Math.round(c.done / c.tasks * 100) : 0;
    return `
      <div class="progress-item">
        <div class="progress-header">
          <span class="progress-name">${c.name}</span>
          <span class="progress-pct">${pct}%</span>
        </div>
        <div class="progress-bar">
          <div class="progress-fill" style="width:0%;background:${c.color}" data-width="${pct}%"></div>
        </div>
      </div>
    `;
  }).join('');

  // Animate progress bars
  setTimeout(() => {
    document.querySelectorAll('.progress-fill').forEach(el => {
      el.style.width = el.dataset.width;
    });
  }, 100);
}

// ===== REMINDER PAGE =====
function renderReminder() {
  const container = document.getElementById('reminder-list-full');
  if (!container) return;

  container.innerHTML = AppData.reminders.map(r => `
    <div class="reminder-card-item">
      <div class="reminder-card-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
          <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
      </div>
      <div class="reminder-card-info">
        <div class="reminder-card-name">${r.name}</div>
        <div class="reminder-card-detail">${r.detail}</div>
      </div>
      <div class="reminder-card-actions">
        <label class="toggle">
          <input type="checkbox" ${r.active ? 'checked' : ''} onchange="toggleReminder(${r.id})">
          <span class="toggle-track"></span>
        </label>
      </div>
    </div>
  `).join('');
}

function toggleReminder(id) {
  const r = AppData.reminders.find(r => r.id === id);
  if (r) {
    r.active = !r.active;
    showToast(r.active ? '🔔 Reminder diaktifkan' : '🔕 Reminder dinonaktifkan', 'success');
  }
}

// ===== MATA KULIAH PAGE =====
function renderMataKuliah() {
  const container = document.getElementById('matkul-grid');
  if (!container) return;

  container.innerHTML = AppData.courses.map(c => {
    const pct = c.tasks > 0 ? Math.round(c.done / c.tasks * 100) : 0;
    return `
      <div class="matkul-card">
        <div class="matkul-card-top" style="background:${c.color}"></div>
        <div class="matkul-card-body">
          <div class="matkul-name">${c.name}</div>
          <div class="matkul-code">${c.code} · ${c.sks} SKS · ${c.dosen}</div>
          <div style="margin-top:12px">
            <div class="progress-header" style="margin-bottom:6px">
              <span style="font-size:12px;color:var(--text-500)">Progress Tugas</span>
              <span style="font-size:12px;font-weight:700">${pct}%</span>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" style="width:${pct}%;background:${c.color}"></div>
            </div>
          </div>
          <div class="matkul-stats">
            <div class="matkul-stat">
              <div class="matkul-stat-value">${c.tasks}</div>
              <div class="matkul-stat-label">Total Tugas</div>
            </div>
            <div class="matkul-stat">
              <div class="matkul-stat-value" style="color:var(--success)">${c.done}</div>
              <div class="matkul-stat-label">Selesai</div>
            </div>
            <div class="matkul-stat">
              <div class="matkul-stat-value" style="color:var(--danger)">${c.tasks - c.done}</div>
              <div class="matkul-stat-label">Aktif</div>
            </div>
          </div>
        </div>
      </div>
    `;
  }).join('');
}

// ===== CATATAN PAGE =====
function renderCatatan() {
  const container = document.getElementById('notes-grid');
  if (!container) return;

  const notesHtml = AppData.notes.map(n => `
    <div class="note-card">
      <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px">
        <div style="width:12px;height:12px;border-radius:50%;background:${n.color};flex-shrink:0"></div>
        <div class="note-title" style="margin:0">${n.title}</div>
      </div>
      <div class="note-content">${n.content}</div>
      <div class="note-footer">
        <span class="note-date">${n.date}</span>
        <div style="display:flex;gap:4px">
          <button class="task-action-btn" onclick="deleteNote(${n.id})" title="Hapus">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <polyline points="3 6 5 6 21 6"/>
              <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
            </svg>
          </button>
        </div>
      </div>
    </div>
  `).join('');

  const addCard = `
    <div class="note-card note-card-add" onclick="openAddNote()">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <circle cx="12" cy="12" r="10"/>
        <line x1="12" y1="8" x2="12" y2="16"/>
        <line x1="8" y1="12" x2="16" y2="12"/>
      </svg>
      <span>Catatan Baru</span>
    </div>
  `;

  container.innerHTML = notesHtml + addCard;
}

function deleteNote(id) {
  const idx = AppData.notes.findIndex(n => n.id === id);
  if (idx > -1) {
    AppData.notes.splice(idx, 1);
    renderCatatan();
    showToast('🗑️ Catatan dihapus', 'success');
  }
}

function openAddNote() {
  document.getElementById('note-modal').classList.add('open');
  document.getElementById('note-form').reset();
}

function closeNoteModal() {
  document.getElementById('note-modal').classList.remove('open');
}

function saveNote() {
  const title = document.getElementById('n-title').value.trim();
  const content = document.getElementById('n-content').value.trim();
  if (!title || !content) {
    showToast('⚠️ Isi judul dan konten catatan', 'warning');
    return;
  }

  const colors = ['#DC2626', '#E9840A', '#4361EE', '#7C3AED', '#16A34A', '#0891B2'];
  const color = colors[Math.floor(Math.random() * colors.length)];
  const now = new Date();
  const dateStr = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });

  AppData.notes.unshift({ id: Date.now(), title, content, date: dateStr, color });
  closeNoteModal();
  renderCatatan();
  showToast('✅ Catatan berhasil disimpan!', 'success');
}

// ===== PROFIL PAGE =====
function renderProfil() {
  const u = AppData.user;
  document.getElementById('prof-name').textContent = u.name;
  document.getElementById('prof-email').textContent = u.email;
  document.getElementById('prof-nim').textContent = u.nim;
  document.getElementById('prof-jurusan').textContent = u.jurusan;
  document.getElementById('prof-semester').textContent = 'Semester ' + u.semester;
  document.getElementById('prof-angkatan').textContent = u.angkatan;
  document.getElementById('prof-initials').textContent = u.name.split(' ').map(n => n[0]).join('').slice(0, 2);
  document.getElementById('prof-topbar-initials').textContent = u.name.split(' ').map(n => n[0]).join('').slice(0, 2);
  document.getElementById('topbar-name').textContent = u.name;
}

// ===== PENGATURAN PAGE =====
function renderPengaturan() {
  // Already static HTML
}

// ===== LOCALSTORAGE PERSISTENCE =====
const STORAGE_KEY = 'tasku_data_v1';

function saveToStorage() {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify({
      tasks: AppData.tasks,
      reminders: AppData.reminders,
      courses: AppData.courses,
      notes: AppData.notes,
      user: AppData.user,
    }));
  } catch(e) {}
}

function loadFromStorage() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) return;
    const saved = JSON.parse(raw);
    if (saved.tasks) AppData.tasks = saved.tasks;
    if (saved.reminders) AppData.reminders = saved.reminders;
    if (saved.courses) AppData.courses = saved.courses;
    if (saved.notes) AppData.notes = saved.notes;
    if (saved.user) AppData.user = saved.user;
  } catch(e) {}
}

// ===== DYNAMIC NAV BADGE =====
function updateNavBadge() {
  const badge = document.querySelector('.nav-item[data-page="tugas"] .nav-badge');
  if (badge) {
    const pending = AppData.tasks.filter(t => !t.done).length;
    badge.textContent = pending;
    badge.style.display = pending > 0 ? '' : 'none';
  }
}

// ===== TOAST =====
function showToast(message, type = 'success') {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  toast.className = `toast ${type}`;

  const icons = {
    success: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
    error: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
    warning: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>'
  };

  toast.innerHTML = (icons[type] || '') + `<span>${message}</span>`;
  toast.onclick = () => toast.remove();
  container.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(20px)';
    toast.style.transition = 'all 0.3s ease';
    setTimeout(() => toast.remove(), 300);
  }, 3000);
}

// ===== SEARCH =====
let searchQuery = '';

function handleSearch(query) {
  searchQuery = query.trim().toLowerCase();
  if (!searchQuery) {
    renderTugas();
    return;
  }

  const results = AppData.tasks.filter(t =>
    t.name.toLowerCase().includes(searchQuery) ||
    t.course.toLowerCase().includes(searchQuery) ||
    (t.desc || '').toLowerCase().includes(searchQuery)
  );

  const container = document.getElementById('task-list');
  if (!container) return;

  if (results.length === 0) {
    container.innerHTML = `
      <div class="empty-state">
        <div class="empty-state-icon">🔍</div>
        <h3>Tidak ada hasil</h3>
        <p>Tidak ditemukan tugas yang cocok dengan "<strong>${query}</strong>".</p>
      </div>
    `;
  } else {
    navigate('tugas');
    const today = new Date();
    container.innerHTML = results.map(task => {
      const dl = new Date(task.deadline);
      const dateStr = dl.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
      const badgeClass = task.priority === 'high' ? 'badge-high' : task.priority === 'medium' ? 'badge-medium' : 'badge-low';
      const badgeText = task.priority === 'high' ? 'Tinggi' : task.priority === 'medium' ? 'Sedang' : 'Rendah';
      return `
        <div class="task-row ${task.done ? 'task-done' : ''}" onclick="toggleTaskDone(${task.id})">
          <div class="task-name-cell">
            <div class="task-color-dot" style="background:${task.color}"></div>
            <div>
              <div class="task-name">${task.name}</div>
              <div class="task-course">${task.course}</div>
            </div>
          </div>
          <div class="task-date">${dateStr}</div>
          <span class="badge ${badgeClass}">${badgeText}</span>
          <span class="badge ${task.done ? 'badge-done' : 'badge-green'}">${task.done ? 'Selesai' : 'Aktif'}</span>
          <div class="task-actions" onclick="event.stopPropagation()">
            <button class="task-action-btn" onclick="openEditTask(${task.id})" title="Edit">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            </button>
            <button class="task-action-btn delete" onclick="deleteTask(${task.id})" title="Hapus">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
            </button>
          </div>
        </div>
      `;
    }).join('');
    showToast(`🔍 Ditemukan ${results.length} tugas`, 'success');
  }
}

// ===== REMINDER MODAL =====
function openAddReminder() {
  document.getElementById('reminder-form').reset();
  document.getElementById('reminder-modal').classList.add('open');
}

function closeReminderModal() {
  document.getElementById('reminder-modal').classList.remove('open');
}

function saveReminder() {
  const name = document.getElementById('r-name').value.trim();
  const detail = document.getElementById('r-detail').value.trim();
  const activeVal = document.querySelector('input[name="r-active"]:checked')?.value;

  if (!name || !detail) {
    showToast('⚠️ Lengkapi nama dan keterangan waktu reminder', 'warning');
    return;
  }

  const newReminder = {
    id: Date.now(),
    name,
    detail,
    active: activeVal === 'true',
  };

  AppData.reminders.unshift(newReminder);
  saveToStorage();
  closeReminderModal();
  renderReminder();
  updateNavBadge();
  showToast('🔔 Reminder baru berhasil ditambahkan!', 'success');
}

// Override saveTask to also persist and update badge
const _origSaveTask = saveTask;
saveTask = function() {
  _origSaveTask();
  saveToStorage();
  updateNavBadge();
};

// Override deleteTask to persist
const _origDeleteTask = deleteTask;
deleteTask = function(id) {
  _origDeleteTask(id);
  saveToStorage();
  updateNavBadge();
};

// Override toggleTaskDone to persist
const _origToggleTaskDone = toggleTaskDone;
toggleTaskDone = function(id) {
  _origToggleTaskDone(id);
  saveToStorage();
  updateNavBadge();
};

// Override toggleReminder to persist
const _origToggleReminder = toggleReminder;
toggleReminder = function(id) {
  _origToggleReminder(id);
  saveToStorage();
};

// Override saveNote to persist
const _origSaveNote = saveNote;
saveNote = function() {
  _origSaveNote();
  saveToStorage();
};

// Override deleteNote to persist
const _origDeleteNote = deleteNote;
deleteNote = function(id) {
  _origDeleteNote(id);
  saveToStorage();
};

// ===== INIT =====
document.addEventListener('DOMContentLoaded', () => {
  // Load persisted data
  loadFromStorage();

  // Set greeting
  const hour = new Date().getHours();
  let greeting = 'Selamat pagi';
  if (hour >= 12 && hour < 17) greeting = 'Selamat siang';
  else if (hour >= 17 && hour < 20) greeting = 'Selamat sore';
  else if (hour >= 20) greeting = 'Selamat malam';

  const greetEl = document.getElementById('greeting-text');
  if (greetEl) greetEl.textContent = `${greeting}, ${AppData.user.name.split(' ')[0]}! 🌿`;

  const greetSubEl = document.getElementById('greeting-sub');
  if (greetSubEl) {
    const today = new Date();
    const dateStr = today.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    greetSubEl.textContent = `${dateStr} • Tetap semangat! Jangan lupa selesaikan tugas hari ini.`;
  }

  // Set topbar initials
  const u = AppData.user;
  const initials = u.name.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase();
  const topbarInitials = document.getElementById('prof-topbar-initials');
  if (topbarInitials) topbarInitials.textContent = initials;

  // Nav click handlers
  document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', () => {
      const page = item.dataset.page;
      if (page) navigate(page);
    });
  });

  // Priority radio options
  document.querySelectorAll('.radio-option').forEach(el => {
    el.addEventListener('click', () => {
      setSelectedPriority(el.dataset.priority);
    });
  });

  // Live search — real-time filter as user types
  const searchInput = document.getElementById('topbar-search-input');
  if (searchInput) {
    let searchTimer;
    searchInput.addEventListener('input', e => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => handleSearch(e.target.value), 280);
    });
    searchInput.addEventListener('keydown', e => {
      if (e.key === 'Escape') {
        e.target.value = '';
        searchQuery = '';
        renderTugas();
      }
    });
  }

  // Also search in task page
  const taskSearch = document.getElementById('task-search');
  if (taskSearch) {
    let taskTimer;
    taskSearch.addEventListener('input', e => {
      clearTimeout(taskTimer);
      taskTimer = setTimeout(() => {
        const q = e.target.value.trim().toLowerCase();
        taskFilter = 'all';
        document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
        document.querySelector('.filter-tab[data-filter="all"]')?.classList.add('active');

        const container = document.getElementById('task-list');
        if (!q) { renderTugas(); return; }

        const results = AppData.tasks.filter(t =>
          t.name.toLowerCase().includes(q) ||
          t.course.toLowerCase().includes(q) ||
          (t.desc || '').toLowerCase().includes(q)
        );

        if (!container) return;
        if (results.length === 0) {
          container.innerHTML = `<div class="empty-state"><div class="empty-state-icon">🔍</div><h3>Tidak ditemukan</h3><p>Tidak ada tugas yang cocok dengan pencarian Anda.</p></div>`;
        } else {
          const today = new Date();
          container.innerHTML = results.map(task => {
            const dl = new Date(task.deadline);
            const dateStr = dl.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            const badgeClass = task.priority === 'high' ? 'badge-high' : task.priority === 'medium' ? 'badge-medium' : 'badge-low';
            const badgeText = task.priority === 'high' ? 'Tinggi' : task.priority === 'medium' ? 'Sedang' : 'Rendah';
            return `<div class="task-row ${task.done ? 'task-done' : ''}" onclick="toggleTaskDone(${task.id})">
              <div class="task-name-cell"><div class="task-color-dot" style="background:${task.color}"></div><div><div class="task-name">${task.name}</div><div class="task-course">${task.course}</div></div></div>
              <div class="task-date">${dateStr}</div>
              <span class="badge ${badgeClass}">${badgeText}</span>
              <span class="badge ${task.done ? 'badge-done' : 'badge-green'}">${task.done ? 'Selesai' : 'Aktif'}</span>
              <div class="task-actions" onclick="event.stopPropagation()">
                <button class="task-action-btn" onclick="openEditTask(${task.id})"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></button>
                <button class="task-action-btn delete" onclick="deleteTask(${task.id})"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg></button>
              </div>
            </div>`;
          }).join('');
        }
      }, 280);
    });
  }

  // Modal close on overlay click
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', e => {
      if (e.target === overlay) {
        overlay.classList.remove('open');
        editingTask = null;
      }
    });
  });

  // Update nav badge on load
  updateNavBadge();

  // Init dashboard
  navigate('dashboard');
});
