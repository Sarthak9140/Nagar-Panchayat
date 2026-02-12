<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Complaint Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:#f5f7fb;
    padding:20px;
}

.container{
    max-width:1100px;
    margin:auto;
    background:#ffffff;
    padding:24px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,.06);
}

/* HEADER */
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    gap:10px;
    flex-wrap:wrap;
}

.top-bar h2{
    font-size:22px;
    font-weight:600;
    color:#1f2937;
}

.btn{
    padding:8px 16px;
    border:none;
    border-radius:8px;
    font-size:13px;
    font-weight:500;
    cursor:pointer;
}

.btn-back{
    background:#e5e7eb;
    color:#111827;
    text-decoration:none;
}

.btn-view{ background:#4e73df; color:#fff; }
.btn-done{ background:#1cc88a; color:#fff; }
.btn-delete{ background:#e74a3b; color:#fff; }

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:#4e73df;
    color:#fff;
}

th, td{
    padding:14px;
    font-size:14px;
    text-align:left;
}

th:last-child,
td:last-child{
    text-align:center;
}

tbody tr{
    border-bottom:1px solid #e5e7eb;
}

tbody tr:hover{
    background:#f9fafb;
}

/* ===== MOBILE CARD VIEW ===== */
@media(max-width:768px){

    thead{
        display:none;
    }

    table, tbody, tr, td{
        display:block;
        width:100%;
    }

    tr{
        background:#fff;
        margin-bottom:15px;
        padding:15px;
        border-radius:14px;
        box-shadow:0 5px 14px rgba(0,0,0,.08);
    }

    td{
        border:none;
        padding:6px 0;
    }

    td::before{
        content: attr(data-label);
        font-weight:600;
        color:#374151;
        display:block;
        font-size:13px;
        margin-bottom:2px;
    }

    td:last-child{
        margin-top:10px;
        text-align:left;
    }
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.55);
    justify-content:center;
    align-items:center;
    z-index:9999;
    padding:15px;
}

.modal-content{
    background:#fff;
    width:100%;
    max-width:520px;
    border-radius:14px;
    padding:24px;
}

.modal-title{
    font-size:18px;
    font-weight:600;
    margin-bottom:12px;
}

.modal-text{
    font-size:14px;
    line-height:1.7;
    color:#4b5563;
    margin-bottom:20px;
    white-space:pre-line;
}

.modal-actions{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    flex-wrap:wrap;
}
</style>
</head>

<body>

<div class="container">

<div class="top-bar">
    <h2>Complaint Management</h2>
    <a href="{{ route('adminDashboard') }}" class="btn btn-back">← Back</a>
</div>

<table>
    <thead>
        <tr>
            <th>S.No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Complaint</th>
        </tr>
    </thead>

    <tbody>
    @forelse($complaints as $index => $complaint)
        <tr>
            <td data-label="S.No">{{ $index + 1 }}</td>
            <td data-label="Name">{{ $complaint->name }}</td>
            <td data-label="Email">{{ $complaint->email }}</td>
            <td data-label="Complaint">
                <button class="btn btn-view"
                    onclick="openModal(
                        `{{ addslashes($complaint->description) }}`,
                        {{ $complaint->id }},
                        '{{ $complaint->status }}'
                    )">
                    View
                </button>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center py-4">
                No complaints found
            </td>
        </tr>
    @endforelse
    </tbody>
</table>

</div>

<!-- MODAL -->
<div class="modal" id="complaintModal">
    <div class="modal-content">
        <div class="modal-title">Complaint Details</div>
        <div class="modal-text" id="modalText"></div>

        <div class="modal-actions">
            <form id="doneForm" method="POST">
                @csrf
                @method('PUT')
                <button class="btn btn-done">Mark Done</button>
            </form>

            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-delete"
                        onclick="return confirm('Delete this complaint?')">
                    Delete
                </button>
            </form>

            <button class="btn btn-back" onclick="closeModal()">Close</button>
        </div>
    </div>
</div>

<script>
function openModal(text, id, status){
    document.getElementById('modalText').innerText = text;
    document.getElementById('complaintModal').style.display = 'flex';

    document.getElementById('doneForm').action = `/admin/complaint/${id}`;
    document.getElementById('deleteForm').action = `/admin/complaint/${id}`;

    document.getElementById('doneForm').style.display =
        (status === 'done') ? 'none' : 'block';
}

function closeModal(){
    document.getElementById('complaintModal').style.display = 'none';
}
</script>

</body>
</html>
