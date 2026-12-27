@extends('layouts.app')
@section('title', 'Laporan Keuangan')
@section('heading', 'Laporan Keuangan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Laporan Keuangan</h1>
            <p class="muted">Pantau pemasukan, pengeluaran, dan estimasi keuntungan usaha Sabana.</p>
        </div>
        <div class="export-actions">
            <a class="btn secondary" href="{{ route('reports.csv', request()->query()) }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Export CSV
            </a>
            <a class="btn primary" href="{{ route('reports.pdf', request()->query()) }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Export PDF
            </a>
        </div>
    </div>

    <div class="panel">
        <form class="filters" style="margin-bottom:0;" method="GET" action="{{ route('reports.index') }}">
            <input name="search" value="{{ request('search') }}" placeholder="Cari no. transaksi...">
            <div class="filter-field">
                <label>Dari Tanggal</label>
                <input type="date" name="from" value="{{ $from }}">
            </div>
            <div class="filter-field">
                <label>Sampai Tanggal</label>
                <input type="date" name="to" value="{{ $to }}">
            </div>
            <button class="btn secondary" type="submit">Tampilkan</button>
        </form>
    </div>

    <div class="stats-grid">
        <div class="stat-card red">
            <div class="stat-card-top">
                <span>Total Penjualan</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </span>
            </div>
            <strong>Rp {{ number_format($revenue, 0, ',', '.') }}</strong>
            <small>Periode {{ $from }} s/d {{ $to }}</small>
        </div>

        <div class="stat-card yellow">
            <div class="stat-card-top">
                <span>Total Pengeluaran</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                </span>
            </div>
            <strong>Rp {{ number_format($expenses, 0, ',', '.') }}</strong>
            <small>{{ $expenseList->count() }} catatan pengeluaran</small>
        </div>

        <div class="stat-card green">
            <div class="stat-card-top">
                <span>Estimasi Keuntungan</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                </span>
            </div>
            <strong>Rp {{ number_format($profit, 0, ',', '.') }}</strong>
            <small>Penjualan dikurangi pengeluaran tercatat</small>
        </div>

        <div class="stat-card cream">
            <div class="stat-card-top">
                <span>Transaksi Selesai</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </span>
            </div>
            <strong>{{ $count }}</strong>
            <small>Total invoice pada periode</small>
        </div>
    </div>

    <div class="two-col">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Grafik Keuangan</h3>
                    <p class="muted">Perbandingan pemasukan dan pengeluaran harian</p>
                </div>
                <div class="chart-legend">
                    <span><i class="legend-dot" style="background:#cf2028;"></i>Pemasukan</span>
                    <span><i class="legend-dot" style="background:#f5a623;"></i>Pengeluaran</span>
                </div>
            </div>
            <div class="chart-wrap" id="reportChartWrap">
                <svg class="chart-svg" id="reportChartSvg"></svg>
                <div class="chart-tooltip" id="reportChartTip"></div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Ringkasan Bulanan</h3>
                    <p class="muted">{{ now()->translatedFormat('F Y') }}</p>
                </div>
            </div>
            <div class="summary-rows">
                <div class="summary-row">
                    <span>Penjualan Bulan Ini</span>
                    <strong style="color:var(--red);">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</strong>
                </div>
                <div class="summary-row">
                    <span>Pengeluaran Bulan Ini</span>
                    <strong style="color:#b45309;">Rp {{ number_format($monthExpenses, 0, ',', '.') }}</strong>
                </div>
                <div class="summary-row">
                    <span>Estimasi Keuntungan</span>
                    <strong class="text-success">Rp {{ number_format($monthProfit, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h3>Detail Transaksi Penjualan</h3>
                <p class="muted">Periode {{ $from }} sampai {{ $to }}</p>
            </div>
            <span class="tag">{{ $sales->count() }} transaksi</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal &amp; Waktu</th>
                        <th>Kasir</th>
                        <th>Item</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $s)
                        <tr>
                            <td><b>{{ $s->invoice_number }}</b></td>
                            <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $s->cashier->name }}</td>
                            <td>{{ (int) ($s->items_sum_quantity ?? 0) }} item</td>
                            <td>{{ $s->payment_method === 'cash' ? 'Tunai' : 'QRIS' }}</td>
                            <td><b>Rp {{ number_format($s->total, 0, ',', '.') }}</b></td>
                            <td><a class="btn secondary sm" href="{{ route('transactions.show', $s) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">Tidak ada transaksi penjualan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($expenseList->isNotEmpty())
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Rincian Pengeluaran Periode Ini</h3>
                    <p class="muted">Data biaya operasional yang dicatat</p>
                </div>
                <a class="text-link" href="{{ route('expenses.index') }}">Kelola Pengeluaran →</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Pengeluaran</th>
                            <th>Kategori</th>
                            <th>Dicatat Oleh</th>
                            <th>Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expenseList as $exp)
                            <tr>
                                <td>{{ $exp->expense_date->format('d/m/Y') }}</td>
                                <td><b>{{ $exp->name }}</b>@if($exp->notes)<small>{{ $exp->notes }}</small>@endif</td>
                                <td>{{ $exp->category }}</td>
                                <td>{{ $exp->user->name }}</td>
                                <td><b class="text-danger">Rp {{ number_format($exp->amount, 0, ',', '.') }}</b></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
@php
    $reportChartPayload = $chartSeries->map(function ($d) {
        return [
            'label' => $d->label,
            'income' => $d->income,
            'expense' => $d->expense,
        ];
    })->values();
@endphp
<script>
(function () {
    const data = @json($reportChartPayload);
    const svg = document.getElementById('reportChartSvg');
    const tip = document.getElementById('reportChartTip');
    const wrap = document.getElementById('reportChartWrap');
    if (!svg || !data.length) return;

    function fmtRp(v) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(v));
    }
    function fmtShort(v) {
        if (v >= 1000000) return (v / 1000000).toFixed(1).replace('.0', '') + 'jt';
        if (v >= 1000) return Math.round(v / 1000) + 'rb';
        return String(Math.round(v));
    }

    function render() {
        const w = wrap.clientWidth || 560;
        const h = wrap.clientHeight || 225;
        const pad = { top: 18, right: 16, bottom: 30, left: 46 };
        const iw = Math.max(100, w - pad.left - pad.right);
        const ih = Math.max(80, h - pad.top - pad.bottom);

        svg.setAttribute('viewBox', `0 0 ${w} ${h}`);
        svg.innerHTML = '';

        const maxVal = Math.max(10000, ...data.map(d => Math.max(d.income, d.expense)));
        const ns = 'http://www.w3.org/2000/svg';

        for (let i = 0; i <= 4; i++) {
            const val = (maxVal / 4) * i;
            const y = pad.top + ih - (val / maxVal) * ih;
            const line = document.createElementNS(ns, 'line');
            line.setAttribute('x1', pad.left);
            line.setAttribute('x2', w - pad.right);
            line.setAttribute('y1', y);
            line.setAttribute('y2', y);
            line.setAttribute('stroke', '#eef0f4');
            line.setAttribute('stroke-dasharray', i === 0 ? '' : '3 3');
            svg.appendChild(line);

            const txt = document.createElementNS(ns, 'text');
            txt.setAttribute('x', pad.left - 8);
            txt.setAttribute('y', y + 4);
            txt.setAttribute('text-anchor', 'end');
            txt.setAttribute('fill', '#8b93a1');
            txt.setAttribute('font-size', '10.5');
            txt.textContent = fmtShort(val);
            svg.appendChild(txt);
        }

        const pts = data.map((d, i) => {
            const x = data.length === 1 ? pad.left + iw / 2 : pad.left + (i / (data.length - 1)) * iw;
            return {
                x,
                yIn: pad.top + ih - (d.income / maxVal) * ih,
                yEx: pad.top + ih - (d.expense / maxVal) * ih,
                ...d,
            };
        });

        const drawSeries = (key, color) => {
            const dStr = pts.map((p, i) => `${i === 0 ? 'M' : 'L'} ${p.x.toFixed(1)} ${p[key].toFixed(1)}`).join(' ');
            const path = document.createElementNS(ns, 'path');
            path.setAttribute('d', dStr);
            path.setAttribute('fill', 'none');
            path.setAttribute('stroke', color);
            path.setAttribute('stroke-width', '2.5');
            path.setAttribute('stroke-linecap', 'round');
            path.setAttribute('stroke-linejoin', 'round');
            svg.appendChild(path);
        };

        drawSeries('yIn', '#cf2028');
        drawSeries('yEx', '#f5a623');

        const step = data.length > 14 ? 4 : (data.length > 8 ? 2 : 1);
        pts.forEach((p, idx) => {
            if (idx % step === 0 || idx === pts.length - 1) {
                const lbl = document.createElementNS(ns, 'text');
                lbl.setAttribute('x', p.x);
                lbl.setAttribute('y', h - 8);
                lbl.setAttribute('text-anchor', 'middle');
                lbl.setAttribute('fill', '#7b8391');
                lbl.setAttribute('font-size', '10.5');
                lbl.textContent = p.label;
                svg.appendChild(lbl);
            }

            const dot = document.createElementNS(ns, 'circle');
            dot.setAttribute('cx', p.x);
            dot.setAttribute('cy', p.yIn);
            dot.setAttribute('r', '4');
            dot.setAttribute('fill', '#fff');
            dot.setAttribute('stroke', '#cf2028');
            dot.setAttribute('stroke-width', '2');
            dot.style.cursor = 'pointer';
            dot.addEventListener('mouseenter', () => {
                tip.innerHTML = `<b>${p.label}</b><br>Pemasukan: ${fmtRp(p.income)}<br>Pengeluaran: ${fmtRp(p.expense)}`;
                tip.style.left = `${p.x}px`;
                tip.style.top = `${p.yIn}px`;
                tip.style.opacity = '1';
            });
            dot.addEventListener('mouseleave', () => { tip.style.opacity = '0'; });
            svg.appendChild(dot);
        });
    }

    render();
    window.addEventListener('resize', render);
})();
</script>
@endpush
