@extends('layouts.app', ['title' => 'Statistik Sumber Informasi'])

@section('content')
<style>
  html, body { overflow-x: hidden; }
  body { background: #eef5ff; }
  body::before {
    content: "";
    position: fixed;
    inset: 0;
    z-index: -1;
    pointer-events: none;
    background:
      radial-gradient(1100px 460px at 88% -8%, #d4e9ff 0%, rgba(212, 233, 255, 0) 72%),
      linear-gradient(180deg, #e3f0fd 0%, #eef5ff 34%, #f7fbff 68%, #e9f7ee 100%);
  }
  .container { max-width: 100% !important; width: 100%; margin: 0 auto; padding: 1rem 1.25rem .5rem; }

  .ls-shell { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.25rem; align-items: start; min-height: calc(100vh - 6rem); padding-left: 252px; }
  .ls-main { display: grid; gap: 1.05rem; align-content: start; min-width: 0; padding: 0 0 1rem; }

  .ls-shell > .dashboard-sidebar {
    display: flex; flex-direction: column; position: fixed; top: 0; left: 0; bottom: 0;
    width: 252px; height: 100vh; max-height: none; margin: 0; border: none; border-radius: 0;
    padding: 1.1rem .9rem 1.25rem; overflow-y: auto; overflow-x: hidden; z-index: 60; color: #fff;
    background: linear-gradient(170deg, #1f63e8 0%, #0d4cd0 42%, #093fa9 100%);
    box-shadow: 6px 0 24px rgba(9, 63, 169, .16);
  }
  .ls-shell > .dashboard-sidebar::after {
    content: ""; display: block; flex: 0 0 auto; margin-top: 1.25rem; height: 168px; border-radius: 14px;
    background:
      linear-gradient(180deg, rgba(31, 99, 232, 0) 0%, rgba(9, 63, 169, .35) 100%),
      url('{{ asset('assets/img/gedung-sate-drive.png') }}') 14% 82% / 200% auto no-repeat;
  }
  .ls-shell .dashboard-brand { display: flex; flex-direction: column; align-items: flex-start; gap: .45rem; padding: 0 .3rem 1rem; margin-bottom: .75rem; border-bottom: 1px solid rgba(255, 255, 255, .18); }
  .ls-shell .dashboard-brand img { width: 142px; height: auto; padding: .3rem .45rem; border-radius: 10px; background: #fff; object-fit: contain; }
  .ls-shell .dashboard-brand h3 { margin: 0; font-size: 1.15rem; font-weight: 800; color: #fff; }
  .ls-shell .dashboard-brand .subtitle { font-size: .82rem; color: rgba(255, 255, 255, .82); }
  .ls-shell .dashboard-section-label { margin: .85rem .3rem .4rem; padding: 0; font-size: .68rem; font-weight: 800; letter-spacing: .13em; text-transform: uppercase; color: rgba(255, 255, 255, .6); }
  .ls-shell .dashboard-menu { list-style: none; margin: 0; padding: 0; display: grid; gap: .12rem; }
  .ls-shell .dashboard-menu a,
  .ls-shell .dashboard-menu button {
    display: flex; align-items: center; gap: .6rem; width: 100%; padding: .48rem .55rem; border: none;
    border-radius: 11px; background: transparent; color: #e9f1ff; font-family: inherit; font-size: .87rem;
    font-weight: 600; text-align: left; text-decoration: none; cursor: pointer; transition: background .15s ease, color .15s ease;
  }
  .ls-shell .dashboard-menu a:hover,
  .ls-shell .dashboard-menu button:hover { background: rgba(255, 255, 255, .12); color: #fff; }
  .ls-shell .dashboard-menu a.active { background: #fff; color: #0b4fd6; box-shadow: 0 6px 14px rgba(4, 33, 90, .22); }
  .ls-shell .dashboard-menu .nav-icon { flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 8px; background: rgba(255, 255, 255, .14); color: #fff; font-size: .9rem; }
  .ls-shell .dashboard-menu a.active .nav-icon { background: #e7f0ff; color: #0b4fd6; }

  .ls-topbar { display: flex; align-items: center; justify-content: space-between; gap: .85rem; padding: .65rem .85rem; border: 1px solid #e8f0fb; border-radius: 18px; background: rgba(255, 255, 255, .94); box-shadow: 0 8px 22px rgba(13, 43, 82, .05); }
  .ls-topbar-left { display: flex; align-items: center; gap: .65rem; min-width: 0; }
  .ls-menu-btn { display: none; align-items: center; justify-content: center; width: 38px; height: 38px; border: 1px solid #e6eef9; border-radius: 12px; background: #f6faff; color: #0b4fd6; cursor: pointer; flex: 0 0 auto; }
  .ls-page-label { display: flex; align-items: center; gap: .5rem; font-weight: 800; color: #0b2545; font-size: .95rem; }
  .ls-page-label i { color: #1565c0; }
  .ls-topbar-right { display: flex; align-items: center; gap: .5rem; }
  .ls-icon-btn { display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; border-radius: 12px; border: 1px solid #e6eef9; background: #f6faff; color: #475569; text-decoration: none; transition: all .15s ease; }
  .ls-icon-btn:hover { background: #e8f1ff; color: #0b4fd6; border-color: #cfe0f7; }

  .ls-hero { display: flex; align-items: center; justify-content: space-between; gap: 1.25rem; padding: 1.4rem 1.75rem; border-radius: 24px; background: linear-gradient(115deg, #f3f8ff 0%, #e9f2ff 45%, #f9fcff 100%); border: 1px solid #dcebfb; box-shadow: 0 12px 28px rgba(13, 43, 82, .06); }
  .ls-hero-eyebrow { font-size: .76rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; color: #1565c0; margin-bottom: .3rem; }
  .ls-hero h2 { margin: 0 0 .25rem; font-size: 1.85rem; letter-spacing: -.03em; color: #0b2545; font-weight: 800; }
  .ls-hero p { margin: 0; color: #475569; font-size: .92rem; }
  .ls-hero-actions { display: flex; flex-direction: column; gap: .6rem; flex: 0 0 auto; }
  .ls-btn { display: inline-flex; align-items: center; justify-content: center; gap: .45rem; padding: .62rem 1rem; border-radius: 12px; font-size: .86rem; font-weight: 700; text-decoration: none; border: 1px solid #cfe0f7; background: #fff; color: #0b4fd6; white-space: nowrap; transition: all .15s ease; }
  .ls-btn:hover { background: #f6faff; }
  .ls-btn-primary { background: #0b4fd6; color: #fff; border-color: transparent; }
  .ls-btn-primary:hover { background: #093fa9; }

  .ls-status-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: .85rem; }
  .ls-status-card { display: flex; align-items: center; gap: .8rem; padding: .95rem 1rem; border-radius: 18px; border: 1px solid transparent; box-shadow: 0 10px 24px rgba(13, 43, 82, .05); }
  .ls-status-icon { flex: 0 0 auto; width: 42px; height: 42px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.15rem; background: #fff; box-shadow: 0 4px 10px rgba(15, 23, 42, .08); }
  .ls-status-label { font-size: .82rem; font-weight: 700; color: #334155; }
  .ls-status-value { font-size: 1.45rem; font-weight: 800; letter-spacing: -.02em; color: #0f172a; line-height: 1.15; }
  .ls-status-card--blue { background: #eff6ff; border-color: #dbeafe; }
  .ls-status-card--blue .ls-status-icon { color: #2563eb; }
  .ls-status-card--amber { background: #fffbeb; border-color: #fef3c7; }
  .ls-status-card--amber .ls-status-icon { color: #d97706; }
  .ls-status-card--green { background: #f0fdf4; border-color: #dcfce7; }
  .ls-status-card--green .ls-status-icon { color: #16a34a; }
  .ls-status-card--purple { background: #faf5ff; border-color: #ede9fe; }
  .ls-status-card--purple .ls-status-icon { color: #a855f7; }

  .ls-card { background: #fff; border: 1px solid #e8f0fb; border-radius: 20px; padding: 1.1rem 1.2rem; box-shadow: 0 10px 24px rgba(13, 43, 82, .06); min-width: 0; }
  .ls-card-head { display: flex; justify-content: space-between; align-items: center; gap: .6rem; flex-wrap: wrap; margin-bottom: .85rem; }
  .ls-card-head h3 { margin: 0; display: flex; align-items: center; gap: .45rem; font-size: .98rem; font-weight: 800; color: #0b2545; letter-spacing: -.01em; }
  .ls-card-head h3 i { color: #1565c0; font-size: 1rem; }

  .ls-toolbar { display: flex; flex-wrap: wrap; gap: .55rem; align-items: center; padding: .7rem; margin-bottom: .85rem; background: #f7faff; border: 1px solid #e8f0fb; border-radius: 14px; }
  .ls-field { display: flex; align-items: center; gap: .35rem; }
  .ls-toolbar label { margin: 0; font-size: .74rem; font-weight: 700; color: #64748b; white-space: nowrap; }
  .ls-toolbar select, .ls-toolbar input { padding: .45rem .6rem; border: 1px solid #dbe7f6; border-radius: 10px; background: #fff; color: #0b2545; font-size: .8rem; outline: none; }
  .ls-toolbar select:focus, .ls-toolbar input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, .14); }
  .ls-toolbar button { padding: .45rem 1rem; border-radius: 10px; font-size: .8rem; font-weight: 700; border: none; background: #0b4fd6; color: #fff; cursor: pointer; }
  .ls-toolbar button:hover { filter: brightness(1.05); }
  .period-btn { padding: .45rem .9rem; font-size: .82rem; background: #fff; color: #334155; border: 1px solid #dbe7f6 !important; border-radius: 8px; cursor: pointer; font-weight: 600; }
  .period-btn:hover { background: #f8fafc; }
  .period-btn.active { background: #2563eb; border-color: #2563eb !important; color: #fff; }

  .ls-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; border: 1px solid #e8f0fb; border-radius: 14px; }
  .ls-table { width: 100%; border-collapse: separate; border-spacing: 0; }
  .ls-table thead th { text-align: left; padding: .68rem .8rem; background: #f7faff; border-bottom: 1px solid #e8f0fb; font-size: .72rem; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; color: #64748b; white-space: nowrap; }
  .ls-table tbody td { padding: .68rem .8rem; border-bottom: 1px solid #eef4fc; font-size: .85rem; color: #1f3a5f; vertical-align: middle; word-break: break-word; }
  .ls-table tbody tr:last-child td { border-bottom: none; }
  .ls-table tbody tr:hover td { background: #f9fbff; }
  .usage-bar { background: #e2e8f0; border-radius: 999px; height: 8px; overflow: hidden; min-width: 80px; }
  .usage-bar > span { display: block; height: 100%; background: #2563eb; border-radius: 999px; }

  .ls-chart-box { position: relative; height: 300px; }
  .ls-charts-row { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr); gap: 1rem; align-items: stretch; }

  @media (max-width: 1200px) {
    .ls-shell { padding-left: 0; }
    .ls-shell > .dashboard-sidebar { display: none !important; }
    .ls-menu-btn { display: inline-flex; }
    .ls-status-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .ls-charts-row { grid-template-columns: minmax(0, 1fr); }
    body.mobile-sidebar-open .ls-shell > .dashboard-sidebar {
      display: flex !important; position: fixed; top: 0; left: 0; bottom: 0; width: 270px;
      max-height: none; z-index: 120; overflow-y: auto; border-radius: 0;
    }
    body.mobile-sidebar-open::after { content: ""; position: fixed; inset: 0; background: rgba(15, 23, 42, .5); z-index: 110; }
  }
  @media (max-width: 768px) {
    .ls-hero { flex-direction: column; align-items: stretch; gap: .9rem; padding: 1.15rem; border-radius: 18px; }
    .ls-hero h2 { font-size: 1.45rem; }
    .ls-hero-actions { width: 100%; }
    .ls-status-grid { grid-template-columns: minmax(0, 1fr); }
    .ls-status-value { font-size: 1.3rem; }
    .ls-toolbar { flex-direction: column; align-items: stretch; }
    .ls-field { width: 100%; }
    .ls-chart-box { height: 240px; }
  }
</style>

<div class="ls-shell">
  @include('partials.admin-sidebar')

  <main class="ls-main">
    <div class="ls-topbar">
      <div class="ls-topbar-left">
        <button class="ls-menu-btn" id="lsMenuBtn" type="button" aria-label="Buka menu">
          <i class="bi bi-list"></i>
        </button>
        <div class="ls-page-label"><i class="bi bi-megaphone"></i><span>Statistik Sumber Informasi</span></div>
      </div>
      <div class="ls-topbar-right">
        <a class="ls-icon-btn" href="{{ route('dashboard') }}" title="Kembali ke Dashboard" aria-label="Kembali ke Dashboard">
          <i class="bi bi-house-door"></i>
        </a>
        <a class="ls-icon-btn" href="{{ route('laporan-negara.index') }}" title="Statistik Negara" aria-label="Statistik Negara">
          <i class="bi bi-globe2"></i>
        </a>
      </div>
    </div>

    <section class="ls-hero">
      <div>
        <div class="ls-hero-eyebrow">MONITORING SUMBER INFORMASI</div>
        <h2>Statistik Sumber Informasi</h2>
        <p>Pantau dari mana pelanggan mendapatkan informasi tentang layanan Anda.</p>
      </div>
      <div class="ls-hero-actions">
        <a class="ls-btn ls-btn-primary" href="{{ route('dashboard') }}"><i class="bi bi-house-door"></i> Dashboard</a>
        <a class="ls-btn" href="{{ route('bookings.index') }}"><i class="bi bi-layers"></i> Manage Bookings</a>
      </div>
    </section>

    <div class="ls-status-grid">
      <div class="ls-status-card ls-status-card--blue">
        <div class="ls-status-icon"><i class="bi bi-calendar-check"></i></div>
        <div>
          <div class="ls-status-label">Total Booking</div>
          <div class="ls-status-value">{{ number_format($totalBookings, 0, ',', '.') }}</div>
        </div>
      </div>
      <div class="ls-status-card ls-status-card--green">
        <div class="ls-status-icon"><i class="bi bi-diagram-3"></i></div>
        <div>
          <div class="ls-status-label">Jumlah Sumber</div>
          <div class="ls-status-value">{{ $uniqueSources }}</div>
        </div>
      </div>
      <div class="ls-status-card ls-status-card--amber">
        <div class="ls-status-icon"><i class="bi bi-trophy"></i></div>
        <div>
          <div class="ls-status-label">Sumber Terbanyak</div>
          <div class="ls-status-value">{{ $topSource['source'] ?? '-' }}</div>
        </div>
      </div>
      <div class="ls-status-card ls-status-card--purple">
        <div class="ls-status-icon"><i class="bi bi-question-circle"></i></div>
        <div>
          <div class="ls-status-label">Tanpa Sumber</div>
          <div class="ls-status-value">{{ $unknownCount }}</div>
        </div>
      </div>
    </div>

    <div class="ls-card">
      <div class="ls-card-head">
        <h3><i class="bi bi-funnel"></i>Filter</h3>
      </div>
      <form method="GET" action="{{ route('laporan-sumber.index') }}" id="filterForm" class="ls-toolbar">
        <div class="ls-field">
          <label>Periode</label>
          <div style="display:flex; gap:.4rem; flex-wrap:wrap;">
            <button type="submit" name="period" value="all" class="period-btn {{ $period === 'all' ? 'active' : '' }}">Semua</button>
            <button type="submit" name="period" value="day" class="period-btn {{ $period === 'day' ? 'active' : '' }}">Hari</button>
            <button type="submit" name="period" value="week" class="period-btn {{ $period === 'week' ? 'active' : '' }}">Minggu</button>
            <button type="submit" name="period" value="month" class="period-btn {{ $period === 'month' ? 'active' : '' }}">Bulan</button>
            <button type="submit" name="period" value="year" class="period-btn {{ $period === 'year' ? 'active' : '' }}">Tahun</button>
          </div>
        </div>
        <div class="ls-field">
          <label for="start_date">Dari Tanggal</label>
          <input id="start_date" name="start_date" type="date" value="{{ request('start_date', $rangeStart?->format('Y-m-d')) }}" {{ $period !== 'custom' ? 'disabled' : '' }}>
        </div>
        <div class="ls-field">
          <label for="end_date">Sampai Tanggal</label>
          <input id="end_date" name="end_date" type="date" value="{{ request('end_date', $rangeEnd?->format('Y-m-d')) }}" {{ $period !== 'custom' ? 'disabled' : '' }}>
        </div>
        <button type="submit" name="period" value="custom" class="period-btn {{ $period === 'custom' ? 'active' : '' }}">Rentang Kustom</button>
        <button type="submit" name="period" value="{{ $period }}">Terapkan</button>
        @if(request()->hasAny(['period', 'start_date', 'end_date']))
          <a href="{{ route('laporan-sumber.index') }}">Reset</a>
        @endif
      </form>
    </div>

    @if($chartData->isNotEmpty())
    <div class="ls-charts-row">
      <div class="ls-card">
        <div class="ls-card-head">
          <h3><i class="bi bi-bar-chart"></i>10 Sumber Terbanyak</h3>
        </div>
        <div class="ls-chart-box">
          <canvas id="sourceBarChart"></canvas>
        </div>
      </div>
      <div class="ls-card">
        <div class="ls-card-head">
          <h3><i class="bi bi-pie-chart"></i>Proporsi Booking</h3>
        </div>
        <div class="ls-chart-box">
          <canvas id="sourceDonutChart"></canvas>
        </div>
      </div>
    </div>
    @endif

    <div class="ls-card">
      <div class="ls-card-head">
        <h3><i class="bi bi-table"></i>Daftar Data</h3>
      </div>
      <div class="ls-card-head" style="margin-bottom:.85rem;">
        <h3 style="font-size:.85rem; font-weight:700; color:#475569;">
          <i class="bi bi-info-circle"></i> Rentang: <strong style="color:#0f172a;">{{ $rangeLabel }}</strong> &middot; berdasarkan tanggal booking dibuat
        </h3>
      </div>

      <div class="ls-table-wrap">
        <table class="ls-table">
          <thead>
            <tr>
              <th style="width:40px;">No</th>
              <th>Sumber Informasi</th>
              <th style="text-align:right;">Jumlah Booking</th>
              <th style="text-align:right;">Penumpang</th>
              <th style="min-width:150px;">Proporsi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($rows as $index => $row)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td style="font-weight:600;">{{ $row['source'] }}</td>
              <td style="text-align:right; font-weight:600;">{{ number_format($row['count'], 0, ',', '.') }}</td>
              <td style="text-align:right;">{{ number_format($row['passengers'], 0, ',', '.') }}</td>
              <td>
                <div style="display:flex; align-items:center; gap:.5rem;">
                  <div class="usage-bar" style="flex:1;"><span style="width:{{ min(100, $row['share']) }}%;"></span></div>
                  <span style="font-size:.8rem; color:#475569; white-space:nowrap;">{{ rtrim(rtrim(number_format($row['share'], 1, ',', '.'), '0'), ',') }}%</span>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" style="padding:2rem; text-align:center; color:#94a3b8;">Belum ada data sumber informasi pada rentang ini.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($unknownCount > 0)
        <p style="margin:.75rem 0 0; font-size:.8rem; color:#94a3b8;">
          {{ $unknownCount }} booking ({{ number_format($unknownPassengers, 0, ',', '.') }} penumpang) belum mengisi sumber informasi.
        </p>
      @endif
    </div>
  </main>
</div>

@if($chartData->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
  const data = @json($chartData);
  if (typeof Chart === 'undefined') return;

  const barCanvas = document.getElementById('sourceBarChart');
  if (barCanvas) {
    new Chart(barCanvas, {
      type: 'bar',
      data: {
        labels: data.map(d => d.label),
        datasets: [{
          label: 'Jumlah Booking',
          data: data.map(d => d.count),
          backgroundColor: 'rgba(37, 99, 235, .75)',
          borderRadius: 6
        }]
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
        scales: {
          x: { beginAtZero: true, ticks: { precision: 0 } },
          y: { ticks: { autoSkip: false } }
        }
      }
    });
  }

  const donutCanvas = document.getElementById('sourceDonutChart');
  if (donutCanvas) {
    const palette = ['#2563eb', '#16a34a', '#f59e0b', '#a855f7', '#ef4444', '#06b6d4', '#ec4899', '#84cc16', '#6366f1', '#f97316'];
    new Chart(donutCanvas, {
      type: 'doughnut',
      data: {
        labels: data.map(d => d.label),
        datasets: [{
          data: data.map(d => d.count),
          backgroundColor: data.map((_, i) => palette[i % palette.length]),
          borderWidth: 2,
          borderColor: '#ffffff'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } }
      }
    });
  }
})();
</script>
@endif

<script>
(function () {
  const menuBtn = document.getElementById('lsMenuBtn');
  if (menuBtn) {
    menuBtn.addEventListener('click', () => document.body.classList.toggle('mobile-sidebar-open'));
    document.addEventListener('click', (e) => {
      if (!document.body.classList.contains('mobile-sidebar-open')) return;
      const sidebar = document.querySelector('.ls-shell > .dashboard-sidebar');
      if (sidebar && !sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
        document.body.classList.remove('mobile-sidebar-open');
      }
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') document.body.classList.remove('mobile-sidebar-open');
    });
  }

  const startInput = document.getElementById('start_date');
  const endInput = document.getElementById('end_date');
  if (!startInput || !endInput) return;
  document.querySelectorAll('button[name="period"]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const enabled = this.value === 'custom';
      startInput.disabled = !enabled;
      endInput.disabled = !enabled;
    });
  });
})();
</script>
@endsection
