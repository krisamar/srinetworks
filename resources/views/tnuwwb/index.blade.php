@extends('layouts.header')

@section('title', 'TNUWWB Applications')

@section('content')
<section class="page-header">
    <div><p class="page-eyebrow">Application services</p><h1 class="page-title">TNUWWB applications</h1><p class="page-subtitle">Monitor applications, payment state and processing status.</p></div>
    <div class="page-actions"><button class="btn btn-outline-secondary" id="exportApplications" type="button"><i class="fas fa-download me-2"></i>Export CSV</button><a href="{{ route('tnuwwb.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>New application</a></div>
</section>

<article class="app-card table-card">
    <div class="app-card-header"><div><h2>Application records</h2><p>{{ number_format($data->count()) }} total records</p></div><span class="status-badge status-success"><i class="fas fa-circle me-2" style="font-size:6px"></i>Live data</span></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle" id="tnuwwb-table">
            <thead><tr><th>S.No</th><th>Date</th><th>Application</th><th>Applicant</th><th>Mobile</th><th>Payment</th><th>Status</th><th>ID number</th><th>Type</th><th>Remarks</th><th class="no-sort">Actions</th></tr></thead>
            <tbody>
                @foreach($data as $item)
                    @php
                        $statusText = (int) $item->status === 4 ? ($item->others ?: 'Others') : (config('const.status')[$item->status] ?? 'Unknown');
                        $statusClass = (int) $item->status === 3 ? 'status-success' : ((int) $item->status === 1 ? 'status-warning' : ((int) $item->status === 2 ? 'status-danger' : 'status-neutral'));
                    @endphp
                    <tr>
                        <td></td>
                        <td data-order="{{ \Carbon\Carbon::parse($item->date)->format('Y-m-d') }}"><span class="cell-primary">{{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}</span></td>
                        <td><a class="record-link" href="{{ route('tnuwwb.show', $item) }}">{{ $item->application_no }}</a></td>
                        <td><span class="cell-primary">{{ $item->name }}</span></td>
                        <td>{{ $item->mobile }}</td>
                        <td><span class="status-badge {{ (int) $item->paid === 0 ? 'status-success' : 'status-warning' }}">{{ config('const.paid_details')[$item->paid] ?? 'Unknown' }}</span></td>
                        <td><span class="status-badge {{ $statusClass }}">{{ $statusText }}</span></td>
                        <td>{{ $item->id_no }}</td>
                        <td>{{ config('const.type')[$item->type] ?? 'Unknown' }}</td>
                        <td><span class="cell-secondary" title="{{ $item->remarks }}">{{ \Illuminate\Support\Str::limit($item->remarks ?: '—', 28) }}</span></td>
                        <td><div class="action-group"><a href="{{ route('tnuwwb.show', $item) }}" class="action-button" title="View" aria-label="View application"><i class="fas fa-eye"></i></a><a href="{{ route('tnuwwb.edit', $item) }}" class="action-button" title="Edit" aria-label="Edit application"><i class="fas fa-pen"></i></a><button type="button" class="action-button danger delete-application" data-id="{{ $item->id }}" data-name="{{ $item->application_no }}" title="Delete" aria-label="Delete application"><i class="fas fa-trash"></i></button></div></td>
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
    const table = initializeDataTable('#tnuwwb-table', { order: [[1, 'desc']] });
    $('#exportApplications').on('click', () => exportTableToCsv(table, 'sri-networks-tnuwwb-{{ now()->format('Y-m-d') }}.csv'));
    $('.delete-application').on('click', function () {
        const id = this.dataset.id;
        const reference = this.dataset.name;
        Swal.fire({ title: 'Delete application?', text: `Application ${reference} cannot be restored.`, icon: 'warning', showCancelButton: true, confirmButtonText: 'Delete', confirmButtonColor: '#c44242' }).then(result => {
            if (!result.isConfirmed) return;
            $.ajax({ url: "{{ route('tnuwwb.destroy', ':id') }}".replace(':id', id), type: 'DELETE', data: { _token: '{{ csrf_token() }}' } })
                .done(() => Swal.fire({ title: 'Deleted', text: 'Application removed successfully.', icon: 'success', timer: 1400, showConfirmButton: false }).then(() => location.reload()))
                .fail(() => Swal.fire('Unable to delete', 'Please try again.', 'error'));
        });
    });
});
</script>
@endpush
