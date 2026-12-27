@extends('layouts.app')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="welcome-row">
        <div>
            <h1>Selamat Datang, {{ auth()->user()->name }}</h1>
            <p class="muted">Berikut ringkasan bisnis Sabana hari ini ({{ now()->translatedFormat('d F Y') }}).</p>
        </div>
        <a class="btn primary" href="{{ route('transactions.pos') }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Transaksi Baru
        </a>
    </div>

    @php
        $salesDelta = $yesterdayTotal > 0 ? round((($total - $yesterdayTotal) / $yesterdayTotal) * 100, 1) : null;
        $trxDelta = $yesterdayCount > 0 ? $count - $yesterdayCount : null;
        $itemsDelta = $yesterdayItems > 0 ? $items - $yesterdayItems : null;
    @endphp

    <div class="stats-grid">
        <div class="stat-card red">
            <div class="stat-card-top">
                <span>Total Penjualan Hari Ini</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </span>
            </div>
            <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
            @if(! is_null($salesDelta))
                <small class="{{ $salesDelta >= 0 ? 'delta-up' : 'delta-down' }}">
                    {{ $salesDelta >= 0 ? '+' : '' }}{{ $salesDelta }}% dibanding kemarin
                </small>
            @else
                <small>{{ $count }} transaksi selesai hari ini</small>
            @endif
        </div>

        <div class="stat-card cream">
            <div class="stat-card-top">
                <span>Jumlah Transaksi</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </span>
            </div>
            <strong>{{ $count }}</strong>
            @if(! is_null($trxDelta))
                <small class="{{ $trxDelta >= 0 ? 'delta-up' : 'delta-down' }}">
                    {{ $trxDelta >= 0 ? '+' : '' }}{{ $trxDelta }} transaksi vs kemarin
                </small>
            @else
                <small>Transaksi selesai hari ini</small>
            @endif
        </div>

        <div class="stat-card yellow">
            <div class="stat-card-top">
                <span>Produk Terjual</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </span>
            </div>
            <strong>{{ $items }}</strong>
            @if(! is_null($itemsDelta))
                <small class="{{ $itemsDelta >= 0 ? 'delta-up' : 'delta-down' }}">
                    {{ $itemsDelta >= 0 ? '+' : '' }}{{ $itemsDelta }} item vs kemarin
                </small>
            @else
                <small>Total item terjual hari ini</small>
            @endif
        </div>

        <div class="stat-card green">
            <div class="stat-card-top">
                <span>Estimasi Keuntungan</span>
                <span class="stat-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                </span>
            </div>
            <strong>Rp {{ number_format($profit, 0, ',', '.') }}</strong>
            <small>Pengeluaran hari ini: Rp {{ number_format($expenses, 0, ',', '.') }}</small>
        </div>
    </div>

    <div class="two-col">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Grafik Penjualan ({{ $range }} Hari Terakhir)</h3>
                    <p class="muted">Pergerakan omzet transaksi selesai dari database</p>
                </div>
                <form method="GET" action="{{ route('dashboard') }}">
                    <select name="range" class="range-select" onchange="this.form.submit()" aria-label="Rentang hari grafik">
                        <option value="7" @selected($range === 7)>7 Hari</option>
                        <option value="14" @selected($range === 14)>14 Hari</option>
                        <option value="30" @selected($range === 30)>30 Hari</option>
                    </select>
                </form>
            </div>
            <div class="chart-wrap" id="salesChartWrap">
                <svg class="chart-svg" id="salesChartSvg"></svg>
                <div class="chart-tooltip" id="salesChartTip"></div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Stok Menipis</h3>
                    <p class="muted">Produk aktif dengan stok &le; 10 pcs</p>
                </div>
                @if(auth()->user()->isOwner())
                    <a class="text-link" href="{{ route('products.index', ['stock' => 'low']) }}">Lihat Semua →</a>
                @endif
            </div>
            @forelse($low as $p)
                <div class="stock-row">
                    @include('partials.product-thumb', ['product' => $p, 'size' => 'sm'])
                    <div class="stock-row-info">
                        <b>{{ $p->name }}</b>
                        <small>{{ $p->category->name ?? 'Menu' }}</small>
                    </div>
                    <span class="stock-badge {{ $p->stock > 5 ? 'warn' : '' }}">
                        Stok: {{ $p->stock }} pcs
                    </span>
                </div>
            @empty
                <p class="empty">Semua stok menu dalam kondisi aman.</p>
            @endforelse
        </div>
    </div>

    <div class="two-col" style="grid-template-columns: 1fr 1.55fr;">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Produk Terlaris</h3>
                    <p class="muted">Berdasarkan total penjualan selesai</p>
                </div>
                <span class="tag">Bulan ini: Rp {{ number_format($monthProfit, 0, ',', '.') }}</span>
            </div>

            @forelse($topProducts as $idx => $tp)
                <div class="stock-row">
                    @if($tp->image_url)
                        <div class="product-visual sm has-photo">
                            <img src="{{ $tp->image_url }}" alt="{{ $tp->name }}">
                        </div>
                    @else
                        <div class="product-visual sm is-placeholder">
                            <span style="font-weight:800;font-size:12px;color:var(--red);">#{{ $idx + 1 }}</span>
                        </div>
                    @endif
                    <div class="stock-row-info">
                        <b>{{ $tp->name }}</b>
                        <small>{{ $tp->total_qty }} porsi terjual</small>
                    </div>
                    <strong style="font-size:12.5px;color:var(--ink);">Rp {{ number_format($tp->total_revenue, 0, ',', '.') }}</strong>
                </div>
            @empty
                <p class="empty">Belum ada data produk terjual.</p>
            @endforelse

            <div class="summary-rows" style="margin-top:16px;padding-top:14px;border-top:1px solid var(--line);">
                <div class="summary-row">
                    <span class="muted">Pemasukan Bulan Ini</span>
                    <strong style="font-size:13.5px;">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</strong>
                </div>
                <div class="summary-row">
                    <span class="muted">Pengeluaran Bulan Ini</span>
                    <strong style="font-size:13.5px;color:var(--red);">Rp {{ number_format($monthExpenses, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Transaksi Terbaru</h3>
                    <p class="muted">Aktivitas penjualan terakhir</p>
                </div>
                <a class="text-link" href="{{ route('transactions.index') }}">Lihat Semua →</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent as $s)
                            <tr>
                                <td>
                                    <a href="{{ route('transactions.show', $s) }}">
                                        <b>{{ $s->invoice_number }}</b>
                                    </a>
                                    <small>{{ (int) ($s->items_sum_quantity ?? 0) }} item · {{ strtoupper($s->payment_method) }}</small>
                                </td>
                                <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $s->cashier->name }}</td>
                                <td><b>Rp {{ number_format($s->total, 0, ',', '.') }}</b></td>
                                <td>
                                    <span class="status {{ $s->status }}">
                                        {{ $s->status === 'completed' ? 'Selesai' : 'Dibatalkan' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty">Belum ada transaksi tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@php
    $chartPayload = $chart->map(function ($d) {
        return [
            'label' => $d->label,
            'short' => $d->short_label,
            'total' => $d->total,
            'count' => $d->trx_count,
        ];
    })->values();
@endphp
<script>
(function () {
    const data = @json($chartPayload);
    const svg = document.getElementById('salesChartSvg');
    const tip = document.getElementById('salesChartTip');
    const wrap = document.getElementById('salesChartWrap');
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

        const maxVal = Math.max(10000, ...data.map(d => d.total));
        const ns = 'http://www.w3.org/2000/svg';
        const defs = document.createElementNS(ns, 'defs');
        defs.innerHTML = `
            <linearGradient id="sabanaAreaGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#cf2028" stop-opacity="0.22"/>
                <stop offset="100%" stop-color="#cf2028" stop-opacity="0.01"/>
            </linearGradient>
        `;
        svg.appendChild(defs);

        const ticks = 4;
        for (let i = 0; i <= ticks; i++) {
            const val = (maxVal / ticks) * i;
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
            const y = pad.top + ih - (d.total / maxVal) * ih;
            return { x, y, ...d };
        });

        const lineD = pts.map((p, i) => `${i === 0 ? 'M' : 'L'} ${p.x.toFixed(1)} ${p.y.toFixed(1)}`).join(' ');
        const areaD = `${lineD} L ${pts[pts.length - 1].x.toFixed(1)} ${(pad.top + ih).toFixed(1)} L ${pts[0].x.toFixed(1)} ${(pad.top + ih).toFixed(1)} Z`;

        const area = document.createElementNS(ns, 'path');
        area.setAttribute('d', areaD);
        area.setAttribute('fill', 'url(#sabanaAreaGrad)');
        svg.appendChild(area);

        const path = document.createElementNS(ns, 'path');
        path.setAttribute('d', lineD);
        path.setAttribute('fill', 'none');
        path.setAttribute('stroke', '#cf2028');
        path.setAttribute('stroke-width', '2.5');
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('stroke-linejoin', 'round');
        svg.appendChild(path);

        const step = data.length > 14 ? 4 : (data.length > 8 ? 2 : 1);
        pts.forEach((p, idx) => {
            if (idx % step === 0 || idx === pts.length - 1) {
                const lbl = document.createElementNS(ns, 'text');
                lbl.setAttribute('x', p.x);
                lbl.setAttribute('y', h - 8);
                lbl.setAttribute('text-anchor', 'middle');
                lbl.setAttribute('fill', '#7b8391');
                lbl.setAttribute('font-size', '10.5');
                lbl.textContent = data.length <= 7 ? p.label : p.short;
                svg.appendChild(lbl);
            }

            const dot = document.createElementNS(ns, 'circle');
            dot.setAttribute('cx', p.x);
            dot.setAttribute('cy', p.y);
            dot.setAttribute('r', data.length > 14 ? '3' : '4');
            dot.setAttribute('fill', '#fff');
            dot.setAttribute('stroke', '#cf2028');
            dot.setAttribute('stroke-width', '2');
            dot.style.cursor = 'pointer';

            dot.addEventListener('mouseenter', () => {
                dot.setAttribute('r', '6');
                tip.innerHTML = `<b>${p.label}</b><br>${fmtRp(p.total)} (${p.count} trx)`;
                tip.style.left = `${p.x}px`;
                tip.style.top = `${p.y}px`;
                tip.style.opacity = '1';
            });
            dot.addEventListener('mouseleave', () => {
                dot.setAttribute('r', data.length > 14 ? '3' : '4');
                tip.style.opacity = '0';
            });
            svg.appendChild(dot);
        });
    }

    render();
    window.addEventListener('resize', render);
})();
</script>
@endpush
