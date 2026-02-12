<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Officer Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Segoe UI',sans-serif;
}

body{
  background:#f4f7fb;
  padding:25px;
}

/* ===== TOP BAR ===== */
.top-bar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px;
  gap:10px;
  flex-wrap:wrap;
}

.back-btn{
  text-decoration:none;
  border:1px solid #cfd8dc;
  padding:8px 16px;
  border-radius:8px;
  color:#333;
  background:#fff;
  font-weight:600;
}

.add-btn{
  text-decoration:none;
  background:#0d6efd;
  color:#fff;
  padding:10px 20px;
  border-radius:8px;
  font-weight:600;
  box-shadow:0 6px 18px rgba(13,110,253,.3);
}

/* ===== CARD ===== */
.card{
  background:#fff;
  border-radius:16px;
  padding:25px;
  box-shadow:0 14px 40px rgba(0,0,0,0.08);
}

.card h2{
  margin-bottom:18px;
  font-size:26px;
  font-weight:700;
  color:#1f2a37;
}

/* ===== TABLE ===== */
.table-wrap{
  overflow-x:auto;
}

table{
  width:100%;
  border-collapse:collapse;
  min-width:900px;
}

thead{
  background:#1f2a37;
  color:#fff;
}

th,td{
  padding:14px 12px;
  text-align:center;
  border:1px solid #e3e8ef;
}

th{
  font-weight:600;
  font-size:15px;
}

td{
  font-size:14px;
  color:#333;
}

tbody tr:hover{
  background:#f8fafc;
}

/* Image */
.officer-img{
  width:55px;
  height:55px;
  object-fit:cover;
  border-radius:50%;
  border:2px solid #e0e0e0;
}

/* ===== ACTION BUTTONS ===== */
.action-btns{
  display:flex;
  justify-content:center;
  gap:8px;
}

.edit-btn{
  background:#ffc107;
  color:#000;
  text-decoration:none;
  padding:6px 14px;
  border-radius:6px;
  font-size:13px;
  font-weight:600;
}

.delete-btn{
  background:#dc3545;
  color:#fff;
  border:none;
  padding:6px 14px;
  border-radius:6px;
  font-size:13px;
  font-weight:600;
  cursor:pointer;
}

/* ===== EMPTY STATE ===== */
.empty{
  text-align:center;
  padding:30px;
  color:#777;
  font-weight:500;
}

/* ===== MOBILE RESPONSIVE ===== */
@media (max-width: 768px){

  body{
    padding:15px;
  }

  table{
    min-width:100%;
    border:none;
  }

  thead{
    display:none;
  }

  tbody tr{
    display:block;
    background:#fff;
    margin-bottom:18px;
    border-radius:16px;
    padding:18px;
    box-shadow:0 10px 28px rgba(0,0,0,0.08);
  }

  tbody td{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:10px 0;
    border:none;
    font-size:14px;
  }

  tbody td::before{
    content: attr(data-label);
    font-weight:600;
    color:#64748b;
  }

  tbody td:first-child{
    display:none; /* hide S.No */
  }

  .officer-img{
    width:65px;
    height:65px;
  }

  .action-btns{
    flex-direction:column;
    width:50%;
    gap:10px;
  }

  .edit-btn,
  .delete-btn{
    width:100%;
    padding:10px;
    font-size:14px;
    text-align:center;
  }
}
</style>
</head>

<body>

<!-- TOP BAR -->
<div class="top-bar">
  <a href="{{ route('adminDashboard') }}" class="back-btn">← Back</a>
  <a href="{{ route('admin.officer.create') }}" class="add-btn">+ Add Officer</a>
</div>

<!-- CARD -->
<div class="card">
<h2>Officer Management</h2>

<div class="table-wrap">
<table>
<thead>
<tr>
  <th>S.No</th>
  <th>Image</th>
  <th>Name</th>
  <th>Designation</th>
  <th>Mobile</th>
  <th>Action</th>
</tr>
</thead>

<tbody>
@forelse($officer as $item)
<tr>
  <td>{{ $loop->iteration }}</td>

  <td data-label="Image">
    <img src="{{ asset('upload/officers/'.$item->image) }}"
         class="officer-img"
         onerror="this.src='https://via.placeholder.com/55'">
  </td>

  <td data-label="Name">{{ $item->name }}</td>
  <td data-label="Designation">{{ $item->title }}</td>
  <td data-label="Mobile">{{ $item->mobile }}</td>

  <td data-label="Action">
    <div class="action-btns">
      <a href="{{ route('admin.officer.edit',$item->id) }}" class="edit-btn">
        Edit
      </a>

      <form action="{{ route('admin.officer.delete',$item->id) }}"
            method="POST"
            onsubmit="return confirm('Are you sure you want to delete this officer?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="delete-btn">Delete</button>
      </form>
    </div>
  </td>
</tr>
@empty
<tr>
  <td colspan="6" class="empty">No Officers Found</td>
</tr>
@endforelse
</tbody>

</table>
</div>
</div>

</body>
</html>
