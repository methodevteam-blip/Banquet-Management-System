@extends('layouts.app')

@section('title', 'Journal Entries')

@section('content')
<div class="pagetitle">
    <h1>Journal Entries</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Chart of Accounts</li>
            <li class="breadcrumb-item active">Journal Entries</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Entries List</h5>
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.create-journal-entries') }}"
                   class="btn btn-outline-primary">
                    Create Journal Entries
                </a>
            </div>

            <!-- Filters -->
            <form method="GET" class="row g-2 mt-3 mb-3">
                <div class="col-md-3">
                    <select name="reference_type" class="form-select">
                        <option value="">Reference Type</option>
                        @foreach(['asset','liability','equity','income','expense'] as $type)
                            <option value="{{ $type }}" {{ request('reference_type') == $type ? 'selected' : '' }}>
                                {{ ucfirst($type) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="coa_id" class="form-select">
                        <option value="">All Accounts</option>
                        @foreach($accounts as $acc)
                            <option value="{{ $acc->id }}" {{ request('coa_id') == $acc->id ? 'selected' : '' }}>
                                {{ $acc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>

            <!-- Totals -->
            <div class="row mb-3">
                <div class="col-md-6"><strong>Total Debit:</strong> {{ number_format($totalDebit, 2) }}</div>
                <div class="col-md-6"><strong>Total Credit:</strong> {{ number_format($totalCredit, 2) }}</div>
            </div>

            @if($entries->count())
            <!-- Export Buttons -->
            <div class="d-flex justify-content-end mb-2">
                <button id="printJournal" class="btn btn-secondary me-2">🖨️ Print</button>
                <button id="exportJournalExcel" class="btn btn-success me-2">📤 Excel</button>
                <button id="exportJournalPdf" class="btn btn-danger">📄 PDF</button>
            </div>

            <!-- Table -->
            <div class="table-responsive" id="journalContent">
                <table class="table table-striped table-hover align-middle" id="journalTable">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Account</th>
                            <th>Description</th>
                            <th>Debit</th>
                            <th>Credit</th>
                            <th>Reference</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                         @foreach ($entries as $entry)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($entry->date)->format('d M Y') }}</td>
                            <td>{{ $entry->account->name ?? '-' }}</td>
                            <td>{{ $entry->description }}</td>
                            <td class="text-success">{{ $entry->debit > 0 ? number_format($entry->debit, 2) : '-' }}</td>
                            <td class="text-danger">{{ $entry->credit > 0 ? number_format($entry->credit, 2) : '-' }}</td>
                            <td>{{ $entry->reference_type }} #{{ $entry->reference_id }}</td>
                            <td class="text-center">
                            <div class="dropdown">
                                <button class="btn btn-secondary btn-sm dropdown-toggle p-1" 
                                        type="button" 
                                        id="actionsDropdown{{ $entry->id }}" 
                                        data-bs-toggle="dropdown" 
                                        aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu dropdown-menu-sm p-1" aria-labelledby="actionsDropdown{{ $entry->id }}">
                                    <!-- Edit Button -->
                                    <li>
                                        <a class="dropdown-item py-1" href="{{ route('admin.journal-entries.edit', $entry->id) }}">
                                             Edit
                                        </a>
                                    </li>
                                    <!-- Delete Button -->
                                    <li>
                                        <form id="deleteJEForm-{{ $entry->id }}" 
                                              action="{{ route('admin.journal-entries.delete', $entry->id) }}" 
                                              method="POST" 
                                              style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" 
                                                    class="dropdown-item text-danger py-1 delete-je-button" 
                                                    data-id="{{ $entry->id }}">
                                            ️ Delete
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

        </div>
    </div>
</section>

<!-- Export JS Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#journalTable').DataTable({
            "paging": true,  // pagination
            "searching": true,  // search
            "ordering": true,  // sorting
        });
    });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('.delete-je-button').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            let id = this.getAttribute('data-id');
            let form = document.getElementById('deleteJEForm-' + id);

            Swal.fire({
                title: 'Are you sure?',
                text: "This Journal Entry will be permanently deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
<script>
document.getElementById("printJournal")?.addEventListener("click", function () {
    let content = document.getElementById("journalContent").innerHTML;
    let win = window.open('', '', 'height=700,width=900');
    win.document.write('<html><head><title>Journal Entries</title>');
    win.document.write('</head><body>');
    win.document.write(content);
    win.document.write('</body></html>');
    win.document.close();
    win.print();
});

document.getElementById("exportJournalExcel")?.addEventListener("click", function () {
    let table = document.getElementById("journalTable");
    let wb = XLSX.utils.table_to_book(table, {sheet:"Journal"});
    XLSX.writeFile(wb, "journal_entries.xlsx");
});

document.getElementById("exportJournalPdf")?.addEventListener("click", function () {
    let element = document.getElementById("journalContent");
    html2pdf().set({
        margin: 0.5,
        filename: 'journal_entries.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    }).from(element).save();
});
</script>
@endsection
