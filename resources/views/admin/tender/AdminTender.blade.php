<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Tender Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f3f6fb;
    font-family: "Segoe UI", Tahoma, sans-serif;
}

/* Main Card */
.tender-box{
    background:#ffffff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 8px 22px rgba(0,0,0,0.08);
}

/* Table */
.table{
    margin-bottom:0;
}

.table th{
    background:#1f2933;
    color:#ffffff;
    font-weight:600;
    text-align:center;
    vertical-align:middle;
}

.table td{
    vertical-align:middle;
    font-size:15px;
}

/* Description column */
.desc-cell{
    text-align:left;
    white-space:normal;
    word-break:break-word;
    line-height:1.6;
    padding:14px 18px;
    color:#333;
}

/* Action buttons */
.action-btns{
    display:flex;
    flex-direction:column;
    gap:6px;
    align-items:center;
}

/* ================= MOBILE VIEW ================= */
@media (max-width: 768px){

    /* Remove table layout */
    table thead{
        display:none;
    }

    table, tbody, tr, td{
        display:block;
        width:100%;
    }

    tbody tr{
        background:#ffffff;
        border-radius:14px;
        margin-bottom:18px;
        padding:16px 16px 14px;
        box-shadow:0 6px 16px rgba(0,0,0,0.08);
    }

    tbody td{
        border:none;
        padding:6px 0;
        text-align:left;
        font-size:14px;
    }

    tbody td::before{
        content: attr(data-label);
        display:block;
        font-weight:600;
        color:#6b7280;
        margin-bottom:2px;
        font-size:13px;
    }

    /* Mobile description */
    .desc-cell{
        padding:8px 0;
        font-size:14px;
        line-height:1.5;
    }

    /* Mobile action buttons */
    .action-btns{
        flex-direction:row;
        width: 50%;
        margin-top:8px;
        margin-left: 55px;
    }

    .action-btns .btn{
        width:100%;
    }
}
</style>
</head>

<body>

<div class="container mt-4 mb-4">

    <!-- Header Buttons -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('adminDashboard') }}" class="btn btn-outline-secondary btn-sm">
            ⬅ Back
        </a>

        <a href="{{ route('adminTenderCreate') }}" class="btn btn-primary btn-sm">
            + Add Tender
        </a>
    </div>

    <!-- Tender Box -->
    <div class="tender-box">

        <h4 class="fw-bold mb-4">Tender Management</h4>

        <table class="table table-bordered align-middle">

            <thead>
                <tr>
                    <th style="width:80px;">S.No</th>
                    <th style="width:220px;">Name</th>
                    <th style="width:220px;">Ref_no</th>
                    <th>Description</th>
                    <th style="width:140px;">Date</th>
                    <th style="width:130px;">Action</th>
                </tr>
            </thead>

            <tbody>
            @forelse($tender as $item)
                <tr>
                    <td data-label="S.No" class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td data-label="Name" class="text-center fw-semibold">
                        {{ $item->name }}
                    </td>
                    <td data-label="Name" class="text-center fw-semibold">
                        {{ $item->ref_no }}
                    </td>

                    <td data-label="Description" class="desc-cell">
                        {{ $item->description }}
                    </td>

                    <td data-label="Date" class="text-center">
                        {{ $item->created_at->format('d M Y') }}
                    </td>

                    <td data-label="Action" class="text-center">
                        <div class="action-btns">
                            <a href="{{ route('adminTenderEdit', $item->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('adminTenderDelete', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        No Tender Found
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
