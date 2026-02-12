<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Management</title>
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
    background:#f1f5f9;
    padding:16px;
}

.container{
    max-width:1100px;
    margin:auto;
    background:#ffffff;
    padding:22px;
    border-radius:16px;
    box-shadow:0 12px 28px rgba(0,0,0,.08);
}

/* HEADER */
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    flex-wrap:wrap;
}

.top-bar h2{
    font-size:20px;
    font-weight:600;
    color:#0f172a;
}

/* BUTTONS */
.btn{
    padding:8px 16px;
    border:none;
    border-radius:10px;
    font-size:13px;
    font-weight:500;
    cursor:pointer;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
}

.btn-back{ background:#e5e7eb; color:#111827; }
.btn-view{ background:#2563eb; color:#fff; }
.btn-action{ background:#16a34a; color:#fff; }
.btn-delete{ background:#dc2626; color:#fff; }

/* TABLE */
.table-wrap{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:#2563eb;
    color:#fff;
}

th, td{
    padding:14px;
    font-size:14px;
    text-align:center;
    vertical-align:middle;
}

th{
    font-weight:600;
}

td{
    color:#334155;
}

tbody tr{
    border-bottom:1px solid #e5e7eb;
}

tbody tr:hover{
    background:#f8fafc;
}

/* ALIGN TEXT */
td[data-label="Name"],
td[data-label="Email"]{
    text-align:left;
}

/* ACTION ALIGNMENT */
.action-box{
    display:flex;
    justify-content:center;
    gap:10px;
}

.action-box .btn{
    min-width:80px;
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(15,23,42,.55);
    display:flex;
    justify-content:center;
    align-items:center;
    z-index:9999;
    padding:15px;
}

.modal-content{
    background:#fff;
    width:100%;
    max-width:480px;
    border-radius:16px;
    padding:22px;
}

.modal-title{
    font-size:18px;
    font-weight:600;
    margin-bottom:10px;
}

.modal-text{
    font-size:14px;
    line-height:1.7;
    margin-bottom:20px;
    white-space:pre-line;
}

.modal-actions{
    display:flex;
    gap:10px;
    justify-content:flex-end;
}

/* mob VIEW */
@media(max-width:768px){

    thead{ display:none; }

    tbody tr{
        display:block;
        background:#fff;
        margin-bottom:14px;
        padding:16px;
        border-radius:14px;
        box-shadow:0 6px 18px rgba(0,0,0,.08);
    }

    tbody td{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:8px 0;
        font-size:13px;
        text-align:left;
    }

    tbody td::before{
        content:attr(data-label);
        font-weight:600;
        color:#475569;
    }

    .action-box{
        width:100%;
        justify-content:space-between;
    }

    .action-box .btn{
        width:48%;
    }
}

</style>
</head>

<body>

<div class="container">

<div class="top-bar">
    <h2>Contact Management</h2>
    <a href="{{ route('adminDashboard') }}" class="btn btn-back">← Back</a>
</div>

<div class="table-wrap">
<table>
<thead>
<tr>
    <th>S No</th>
    <th>Name</th>
    <th>Mobile</th>
    <th>Email</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
@forelse($contacts as $index => $contact)
<tr>
    <td data-label="S No">{{ $index + 1 }}</td>
    <td data-label="Name">{{ $contact->name }}</td>
    <td data-label="mob">{{ $contact->mob }}</td>
    <td data-label="Email">{{ $contact->email }}</td>
    <td data-label="Action">
        <div class="action-box">
            <button class="btn btn-view viewBtn"
                    data-message="{{ $contact->message }}"
                    data-id="{{ $contact->id }}">
                View
            </button>
            <a href="{{ route('admin.sms', $contact->id) }}"
                class="btn btn-action">
                Action
            </a>


        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="5" style="text-align:center;">No messages found</td>
</tr>
@endforelse
</tbody>
</table>
</div>

</div>

<!-- MODAL -->
<div class="modal" id="contactModal" style="display:none">
    <div class="modal-content">
        <div class="modal-title">Contact Message</div>
        <div class="modal-text" id="modalText"></div>

        <div class="modal-actions">
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-delete"
                        onclick="return confirm('Delete this message?')">
                    Delete
                </button>
            </form>
            <button class="btn btn-back" onclick="closeModal()">Close</button>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.viewBtn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('modalText').innerText = btn.dataset.message;
        document.getElementById('deleteForm').action =
            `/admin/contact/${btn.dataset.id}`;
        document.getElementById('contactModal').style.display = 'flex';
    });
});

function closeModal(){
    document.getElementById('contactModal').style.display = 'none';
}

document.getElementById('contactModal').addEventListener('click', e => {
    if(e.target.id === 'contactModal'){
        closeModal();
    }
});
</script>

</body>
</html>
