@extends('layouts.header')

@section('title', 'Dashboard')

@section('content')
<section class="page-header">
    <div>
        <p class="page-eyebrow">Operations overview</p>
        <h1 class="page-title">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}</h1>
        <p class="page-subtitle">Track income, transactions and daily activity from one clear workspace.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-outline-secondary" href="{{ route('tnuwwb.create') }}"><i class="fas fa-file-medical me-2"></i>New application</a>
        <a class="btn btn-primary" href="{{ route('atm.create') }}"><i class="fas fa-plus me-2"></i>Add transaction</a>
    </div>
</section>

<section class="row g-3 mb-4" aria-label="Key performance indicators">
    <div class="col-sm-6 col-xl-3">
        <article class="app-card stat-card">
            <div class="stat-top"><div><p class="stat-label">Today's transactions</p><p class="stat-value">₹{{ number_format($stats['today_transactions'], 2) }}</p><span class="stat-meta">Total processed today</span></div><span class="stat-icon"><i class="fas fa-exchange-alt"></i></span></div>
        </article>
    </div>
    <div class="col-sm-6 col-xl-3">
        <article class="app-card stat-card">
            <div class="stat-top"><div><p class="stat-label">Monthly transactions</p><p class="stat-value">₹{{ number_format($stats['month_transactions'], 2) }}</p><span class="stat-meta">{{ $stats['transaction_count'] }} records this month</span></div><span class="stat-icon"><i class="fas fa-chart-line"></i></span></div>
        </article>
    </div>
    <div class="col-sm-6 col-xl-3">
        <article class="app-card stat-card">
            <div class="stat-top"><div><p class="stat-label">Today's income</p><p class="stat-value">₹{{ number_format($stats['today_income'], 2) }}</p><span class="stat-meta">Income recorded today</span></div><span class="stat-icon"><i class="fas fa-wallet"></i></span></div>
        </article>
    </div>
    <div class="col-sm-6 col-xl-3">
        <article class="app-card stat-card">
            <div class="stat-top"><div><p class="stat-label">Monthly income</p><p class="stat-value">₹{{ number_format($stats['month_income'], 2) }}</p><span class="stat-meta">Current calendar month</span></div><span class="stat-icon"><i class="fas fa-rupee-sign"></i></span></div>
        </article>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-xl-8">
        <article class="app-card h-100">
            <div class="app-card-header">
                <div><h2>Transaction performance</h2><p>Amount processed across the selected period</p></div>
                <div class="segmented-control" role="group" aria-label="Transaction chart period">
                    <button type="button" class="active" data-chart="transaction" data-period="daily">Daily</button>
                    <button type="button" data-chart="transaction" data-period="monthly">Monthly</button>
                </div>
            </div>
            <div class="app-card-body"><div class="chart-wrap"><canvas id="transactionChart" aria-label="Transaction performance chart" role="img"></canvas></div></div>
        </article>
    </div>
    <div class="col-xl-4">
        <article class="app-card h-100">
            <div class="app-card-header"><div><h2>Record daily income</h2><p>Quickly add today's income entry</p></div></div>
            <div class="app-card-body">
                <form action="{{ route('income') }}" method="POST">
                    @csrf
                    <input type="hidden" name="date" value="{{ old('date', now()->format('Y-m-d')) }}">
                    <label for="amount" class="form-label fw-semibold">Income amount</label>
                    <div class="quick-form">
                        <div class="input-group"><span class="input-group-text">₹</span><input type="number" min="0" step="0.01" name="amount" id="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount') }}" placeholder="0.00" required></div>
                        <button class="btn btn-primary" type="submit"><i class="fas fa-plus me-2"></i>Add income</button>
                    </div>
                    @error('amount')<div class="text-danger small mt-2"><i class="fas fa-info-circle me-1"></i>{{ $message }}</div>@enderror
                </form>
                <hr class="my-4">
                <div class="d-flex align-items-center justify-content-between"><span class="text-secondary small">Today's recorded income</span><strong class="amount">₹{{ number_format($stats['today_income'], 2) }}</strong></div>
            </div>
        </article>
    </div>
</section>

<section class="row g-4">
    <div class="col-xl-8">
        <article class="app-card h-100">
            <div class="app-card-header">
                <div><h2>Income trend</h2><p>Daily and monthly income comparison</p></div>
                <div class="segmented-control" role="group" aria-label="Income chart period">
                    <button type="button" class="active" data-chart="income" data-period="daily">Daily</button>
                    <button type="button" data-chart="income" data-period="monthly">Monthly</button>
                </div>
            </div>
            <div class="app-card-body"><div class="chart-wrap"><canvas id="incomeChart" aria-label="Income trend chart" role="img"></canvas></div></div>
        </article>
    </div>
    <div class="col-xl-4">
        <article class="app-card h-100">
            <div class="app-card-header"><div><h2>Recent transactions</h2><p>Latest five records</p></div><a href="{{ route('atm.index') }}" class="small fw-bold text-decoration-none">View all</a></div>
            <div class="app-card-body pt-2 pb-2">
                @forelse($recentTransactions as $transaction)
                    <div class="recent-item">
                        <div class="d-flex align-items-center gap-2 overflow-hidden"><span class="recent-icon"><i class="fas fa-receipt"></i></span><div class="overflow-hidden"><a class="record-link d-block text-truncate" href="{{ route('atm.show', $transaction) }}">{{ $transaction->name }}</a><span class="cell-secondary">{{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}</span></div></div>
                        <strong class="amount">₹{{ number_format((float) $transaction->amount, 2) }}</strong>
                    </div>
                @empty
                    <div class="empty-state"><i class="fas fa-inbox fa-2x mb-3 d-block"></i>No transactions yet.</div>
                @endforelse
            </div>
        </article>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const currency = value => new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 }).format(value);
    const chartText = getComputedStyle(document.documentElement).getPropertyValue('--muted').trim();
    const chartGrid = getComputedStyle(document.documentElement).getPropertyValue('--border').trim();
    const commonOptions = {
        responsive: true, maintainAspectRatio: false, interaction: { intersect: false, mode: 'index' },
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: context => currency(context.parsed.y) } } },
        scales: { x: { grid: { display: false }, ticks: { color: chartText, maxRotation: 0, autoSkip: true } }, y: { beginAtZero: true, grid: { color: chartGrid }, ticks: { color: chartText, callback: value => currency(value) } } }
    };
    const buildChart = (canvas, label, labels, values, colour) => new Chart(canvas, { type: 'line', data: { labels, datasets: [{ label, data: values, borderColor: colour, backgroundColor: colour + '20', borderWidth: 3, pointRadius: 2, pointHoverRadius: 5, fill: true, tension: .35 }] }, options: commonOptions });
    try {
        const [dailyTransactions, monthlyTransactions, dailyIncome, monthlyIncome] = await Promise.all([
            fetch('{{ url('/daily-transactions') }}').then(r => r.json()), fetch('{{ url('/monthly-transactions') }}').then(r => r.json()),
            fetch('{{ url('/daily-income') }}').then(r => r.json()), fetch('{{ url('/monthly-income') }}').then(r => r.json())
        ]);
        const data = {
            transaction: { daily: [dailyTransactions.labels, dailyTransactions.totalTransactions], monthly: [monthlyTransactions.labels, monthlyTransactions.monthlyTransactions] },
            income: { daily: [dailyIncome.labels, dailyIncome.totalIncome], monthly: [monthlyIncome.labels, monthlyIncome.monthlyIncome] }
        };
        const charts = {
            transaction: buildChart(document.getElementById('transactionChart'), 'Transactions', ...data.transaction.daily, '#146c5a'),
            income: buildChart(document.getElementById('incomeChart'), 'Income', ...data.income.daily, '#e69b35')
        };
        document.querySelectorAll('[data-chart]').forEach(button => button.addEventListener('click', function () {
            const chartName = this.dataset.chart;
            const period = this.dataset.period;
            this.parentElement.querySelectorAll('button').forEach(item => item.classList.toggle('active', item === this));
            charts[chartName].data.labels = data[chartName][period][0];
            charts[chartName].data.datasets[0].data = data[chartName][period][1];
            charts[chartName].update();
        }));
    } catch (error) {
        document.querySelectorAll('.chart-wrap').forEach(item => item.innerHTML = '<div class="empty-state">Chart data is temporarily unavailable.</div>');
    }
});
</script>
@endpush
