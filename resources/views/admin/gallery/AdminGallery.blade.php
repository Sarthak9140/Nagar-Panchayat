<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Gallery</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f5f7fa;
}

.gallery-box{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.gallery-img{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:8px;
}

/* ===== Mobile Responsive Table ===== */
@media (max-width: 768px){

    table thead{
        display:none;
    }

    table, tbody, tr, td{
        display:block;
        width:100%;
    }

    tr{
        margin-bottom:15px;
        background:#fff;
        border-radius:10px;
        padding:15px;
        box-shadow:0 4px 10px rgba(0,0,0,0.08);
    }

    td{
        text-align:left;
        border:none;
        padding:6px 0;
    }

    td::before{
        content: attr(data-label);
        font-weight:600;
        display:block;
        color:#555;
        font-size:14px;
    }

    .action-btns{
        display:flex;
        gap:10px;
        margin-top:8px;
    }

    .gallery-img{
        width:80px;
        height:80px;
        margin-top:5px;
    }
}
</style>

</head>

<body>

<div class="container mt-4">

<!-- Top Buttons -->
<div class="d-flex justify-content-between mb-3">
    <a href="{{ route('adminDashboard') }}" class="btn btn-secondary">⬅ Back</a>
    <a href="{{ route('adminGalleryCreate') }}" class="btn btn-primary">+ Add Image</a>
</div>

<div class="gallery-box">

<h4 class="mb-4">Gallery Management</h4>

<table class="table table-bordered table-hover align-middle text-center">

<thead class="table-dark">
<tr>
    <th>S.No</th>
    <th>Image</th>
    <th>Name</th>
    <th>Description</th>
    <th>Date</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

@forelse($gallery as $item)
<tr>
    <td data-label="S.No">{{ $loop->iteration }}</td>

    <td data-label="Image">
        <img src="{{ asset('upload/gallery/'.$item->image) }}" class="gallery-img">
    </td>

    <td data-label="Name">{{ $item->name }}</td>

    <td data-label="Description">{{ $item->description }}</td>

    <td data-label="Date">{{ $item->created_at->format('d M Y') }}</td>

    <td data-label="Action">
        <div class="action-btns justify-content-center">
            <a href="{{ route('adminGalleryEdit',$item->id) }}" 
               class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('adminGalleryDelete',$item->id) }}" 
                  method="POST" 
                  onsubmit="return confirm('Are you sure?')">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger btn-sm">
                    Delete
                </button>
            </form>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="text-center">No Gallery Found</td>
</tr>
@endforelse

</tbody>

</table>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
