<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Slider Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:'Segoe UI', sans-serif;
}

.page-wrapper{
    background:#fff;
    border-radius:14px;
    padding:25px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

.top-actions{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    gap:10px;
}

h4{
    font-weight:600;
}

.table-img{
    width:80px;
    height:60px;
    object-fit:cover;
    border-radius:8px;
    border:1px solid #ddd;
}

.btn-delete{
    background:#dc3545;
    color:#fff;
    font-size:0.8rem;
    padding:6px 14px;
    border-radius:6px;
}

/* ===== Mobile Card Layout ===== */
@media (max-width: 768px){

    table thead{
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
        border-radius:12px;
        box-shadow:0 4px 12px rgba(0,0,0,0.08);
    }

    td{
        border:none;
        padding:6px 0;
        text-align:left;
    }

    td::before{
        content: attr(data-label);
        font-weight:600;
        font-size:13px;
        color:#555;
        display:block;
        margin-bottom:2px;
    }

    .table-img{
        width:100%;
        height:160px;
        margin-top:5px;
    }

    .action-btns{
        margin-top:10px;
        display:flex;
        gap:10px;
    }
}
</style>
</head>

<body>

<div class="container mt-4">

    <!-- TOP BAR -->
    <div class="top-actions">
        <a href="{{ route('adminDashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>

        <a href="{{ route('admin.slider.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Image
        </a>
    </div>

    <!-- CONTENT -->
    <div class="page-wrapper">
        <h4 class="mb-4">Slider Images</h4>

        <table class="table table-bordered align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th style="width:60px">S.No</th>
                    <th style="width:150px">Image</th>
                    <th style="width:150px">Date</th>
                    <th style="width:150px">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($sliders as $index => $slider)
                <tr>
                    <td data-label="S.No">{{ $index + 1 }}</td>

                    <td data-label="Image">
                        <img src="{{ asset($slider->image) }}" class="table-img">
                    </td>

                    <td data-label="Date">
                        {{ $slider->created_at->format('d M Y') }}
                    </td>

                    <td data-label="Action">
                        <div class="action-btns justify-content-center">
                            <form action="{{ route('admin.slider.destroy', $slider->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this image?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-delete">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        No slider images found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
