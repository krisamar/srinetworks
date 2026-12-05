@extends('layouts.header')

@section('title', 'Employees')

@section('content')
<section class="page-header">
    <div><p class="page-eyebrow">Team directory</p><h1 class="page-title">Employees</h1><p class="page-subtitle">Manage employee profiles, roles and contact information.</p></div>
    <div class="page-actions">
        <button class="btn btn-outline-secondary" id="exportEmployees" type="button"><i class="fas fa-download me-2"></i>Export CSV</button>
        @if((int) session('role') === 2)<a href="{{ route('create') }}" class="btn btn-primary"><i class="fas fa-user-plus me-2"></i>Add employee</a>@endif
    </div>
</section>

<article class="app-card table-card">
    <div class="app-card-header"><div><h2>Employee records</h2><p>{{ number_format($employee->count()) }} total records</p></div><span class="status-badge status-success"><i class="fas fa-circle me-2" style="font-size:6px"></i>Active directory</span></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle" id="employee-table">
            <thead><tr><th>S.No</th><th>Employee ID</th><th class="no-sort">Profile</th><th>Name</th><th>Email</th><th>Role</th><th>City</th><th>Salary</th><th class="no-sort">Actions</th></tr></thead>
            <tbody>
                @foreach($employee as $item)
                    @php
                        $employeeId = data_get($item, 'empid');
                        $profileImage = data_get($item, 'image');
                        $salary = (float) (data_get($item, 'Salary') ?? data_get($item, 'salary') ?? 0);
                    @endphp
                    <tr>
                        <td></td>
                        <td><span class="cell-primary">{{ $employeeId ?: '—' }}</span></td>
                        <td>@if($profileImage)<img src="{{ asset('images/' . $profileImage) }}" alt="{{ $item->name }}" width="44" height="44" style="object-fit:cover;border-radius:11px;border:1px solid var(--border)">@else<span class="profile-avatar">{{ strtoupper(substr($item->name, 0, 1)) }}</span>@endif</td>
                        <td><a class="record-link" href="{{ route('show', $item) }}">{{ $item->name }}</a></td>
                        <td>{{ $item->email }}</td>
                        <td><span class="status-badge status-neutral">{{ config('const.role')[$item->role] ?? 'Unknown' }}</span></td>
                        <td>{{ data_get($item, 'city') ?: '—' }}</td>
                        <td data-order="{{ $salary }}"><span class="amount">₹{{ number_format($salary, 2) }}</span></td>
                        <td><div class="action-group"><a href="{{ route('show', $item) }}" class="action-button" title="View" aria-label="View employee"><i class="fas fa-eye"></i></a>@if((int) session('role') === 2)<a href="{{ route('edit', $item) }}" class="action-button" title="Edit" aria-label="Edit employee"><i class="fas fa-pen"></i></a><button type="button" class="action-button danger delete-employee" data-id="{{ $item->id }}" data-name="{{ $item->name }}" title="Delete" aria-label="Delete employee"><i class="fas fa-trash"></i></button>@endif</div></td>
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
    const table = initializeDataTable('#employee-table', { order: [[3, 'asc']] });
    $('#exportEmployees').on('click', () => exportTableToCsv(table, 'sri-networks-employees-{{ now()->format('Y-m-d') }}.csv'));
    $('.delete-employee').on('click', function () {
        const id = this.dataset.id;
        const name = this.dataset.name;
        Swal.fire({ title: 'Delete employee?', text: `${name}'s profile cannot be restored.`, icon: 'warning', showCancelButton: true, confirmButtonText: 'Delete', confirmButtonColor: '#c44242' }).then(result => {
            if (!result.isConfirmed) return;
            $.ajax({ url: "{{ route('destroy', ':id') }}".replace(':id', id), type: 'DELETE', data: { _token: '{{ csrf_token() }}' } })
                .done(() => Swal.fire({ title: 'Deleted', text: 'Employee removed successfully.', icon: 'success', timer: 1400, showConfirmButton: false }).then(() => location.reload()))
                .fail(() => Swal.fire('Unable to delete', 'Please try again.', 'error'));
        });
    });
});
</script>
@endpush
