@extends('layouts.header')

@section('title', 'Transactions')

@section('content')
<section class="page-header">
    <div><p class="page-eyebrow">Financial operations</p><h1 class="page-title">Transactions</h1><p class="page-subtitle">Search, review and manage every customer transaction.</p></div>
    <div class="page-actions">
        <button class="btn btn-outline-secondary" id="exportTransactions" type="button"><i class="fas fa-download me-2"></i>Export CSV</button>
        <a href="{{ route('atm.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add transaction</a>
    </div>
</section>

<article class="app-card table-card">
    <div class="app-card-header"><div><h2>Transaction records</h2><p>{{ number_format($transaction->count()) }} total records</p></div><span class="status-badge status-success"><i class="fas fa-circle me-2" style="font-size:6px"></i>Live data</span></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle" id="transaction-table">
            <thead><tr><th>S.No</th><th>Date</th><th>Customer account</th><th>Customer</th><th>Amount</th><th>Channel</th><th>Bank</th><th>Sender</th><th>Mobile</th><th>Remarks</th><th class="no-sort">Actions</th></tr></thead>
            <tbody>
                @foreach($transaction as $item)
                    <tr>
                        <td></td>
                        <td data-order="{{ \Carbon\Carbon::parse($item->date)->format('Y-m-d') }}"><span class="cell-primary">{{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}</span></td>
                        <td>@if((int) $item->method === 0)<span class="cell-primary">{{ $item->mobile_number ?: '—' }}</span><span class="cell-secondary">Mobile number</span>@else<span class="cell-primary">{{ $item->acc_no ?: '—' }}</span><span class="cell-secondary">{{ $item->ifsc ?: 'Bank account' }}</span>@endif</td>
                        <td><a class="record-link" href="{{ route('atm.show', $item) }}">{{ $item->name }}</a></td>
                        <td data-order="{{ (float) $item->amount }}"><span class="amount">₹{{ number_format((float) $item->amount, 2) }}</span></td>
                        <td><span class="status-badge status-neutral">{{ config('const.via_app')[$item->via_app] ?? 'Unknown' }}</span></td>
                        <td>{{ config('const.via_bank')[$item->via_bank] ?? 'Unknown' }}</td>
                        <td>{{ $item->sender_name }}</td>
                        <td>{{ $item->sender_mobile ?: '—' }}</td>
                        <td><span class="cell-secondary" title="{{ $item->remarks }}">{{ \Illuminate\Support\Str::limit($item->remarks ?: '—', 28) }}</span></td>
                        <td><div class="action-group"><a href="{{ route('atm.show', $item) }}" class="action-button" title="View" aria-label="View transaction"><i class="fas fa-eye"></i></a><a href="{{ route('atm.edit', $item) }}" class="action-button" title="Edit" aria-label="Edit transaction"><i class="fas fa-pen"></i></a><button type="button" class="action-button danger delete-transaction" data-id="{{ $item->id }}" data-name="{{ $item->name }}" title="Delete" aria-label="Delete transaction"><i class="fas fa-trash"></i></button></div></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</article>
@endsection

@push('scripts')
<script>
$(function () {
    const table = initializeDataTable('#transaction-table', { order: [[1, 'desc']] });
    $('#exportTransactions').on('click', () => exportTableToCsv(table, 'sri-networks-transactions-{{ now()->format('Y-m-d') }}.csv'));
    $('.delete-transaction').on('click', function () {
        const id = this.dataset.id;
        const name = this.dataset.name;
        Swal.fire({ title: 'Delete transaction?', text: `The record for ${name} cannot be restored.`, icon: 'warning', showCancelButton: true, confirmButtonText: 'Delete', confirmButtonColor: '#c44242' }).then(result => {
            if (!result.isConfirmed) return;
            $.ajax({ url: "{{ route('atm.destroy', ':id') }}".replace(':id', id), type: 'DELETE', data: { _token: '{{ csrf_token() }}' } })
                .done(() => Swal.fire({ title: 'Deleted', text: 'Transaction removed successfully.', icon: 'success', timer: 1400, showConfirmButton: false }).then(() => location.reload()))
                .fail(() => Swal.fire('Unable to delete', 'Please try again.', 'error'));
        });
    });
});
</script>
@endpush
