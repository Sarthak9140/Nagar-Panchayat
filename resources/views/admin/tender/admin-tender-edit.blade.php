<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Tender Update Form</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#eef2f3,#dfe9f3);
    min-height:100vh;
    font-family:"Segoe UI", Tahoma, sans-serif;
}

/* Card */
.card{
    border-radius:18px;
    transition:0.3s;
}
.card:hover{
    transform: translateY(-5px);
    box-shadow:0 15px 35px rgba(0,0,0,0.1);
}

/* Inputs */
.form-control{
    border-radius:10px;
    padding:12px;
}
.form-control:focus{
    border-color:#198754;
    box-shadow:0 0 0 0.2rem rgba(25,135,84,.25);
}

/* Buttons */
.btn{
    border-radius:10px;
    padding:10px 18px;
    font-weight:500;
}

/* PDF Preview */
iframe{
    border-radius:12px;
    border:2px solid #e9ecef;
}

/* ===== BUTTON RESPONSIVE FIX ===== */
.form-actions{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
}

/* Mobile */
@media (max-width:768px){
    .form-actions{
        flex-direction:column;
        align-items:stretch;
    }

    .form-actions a,
    .form-actions button{
        width:100%;
    }

    .right-btns{
        display:flex;
        flex-direction:column;
        gap:10px;
    }
}
</style>
</head>

<body>

<div class="container py-5">

    <div class="text-center mb-4">
        <h2 class="fw-bold">Update Tender</h2>
        <p class="text-muted">Update Your Tender (PDF Only)</p>
    </div>

    <div class="card shadow-lg border-0">
        <div class="card-body p-4">

            <form method="POST"
                  action="{{ route('adminTenderUpdate', $tender->id) }}"
                  enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- Tender Name -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Tender Name</label>
                <input type="text"
                       name="name"
                       value="{{ $tender->name }}"
                       class="form-control form-control-lg"
                       required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Tender Ref_no </label>
                <input type="text"
                       name="ref_no"
                       value="{{ $tender->ref_no }}"
                       class="form-control form-control-lg"
                       required>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea class="form-control"
                          rows="4"
                          name="description"
                          required>{{ $tender->description }}</textarea>
            </div>

            <!-- Current PDF -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Current Tender PDF</label><br>

                @if($tender->tender_file)
                    <a href="{{ asset('upload/tender/'.$tender->tender_file) }}"
                       target="_blank"
                       class="btn btn-outline-primary btn-sm mb-2">
                        📄 View Current PDF
                    </a>

                    <iframe src="{{ asset('upload/tender/'.$tender->tender_file) }}"
                            class="w-100 mt-2"
                            style="height:350px;"></iframe>
                @else
                    <p class="text-muted">No PDF uploaded</p>
                @endif
            </div>

            <!-- Upload New PDF -->
            <div class="mb-4">
                <label class="form-label fw-semibold">Change Tender PDF</label>
                <input type="file"
                       name="tender_file"
                       class="form-control"
                       accept="application/pdf"
                       onchange="previewTender(event)">

                <iframe id="previewTender"
                        class="w-100 mt-3 d-none"
                        style="height:350px;"></iframe>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="form-actions">
                <a href="{{ route('adminTender') }}" class="btn btn-secondary">
                    ⬅ Back
                </a>

                <div class="right-btns">
                    <button type="reset" class="btn btn-outline-secondary">
                        Reset
                    </button>

                    <button type="submit" class="btn btn-success">
                        Save Tender
                    </button>
                </div>
            </div>

            </form>

        </div>
    </div>

</div>

<script>
function previewTender(event){
    const file = event.target.files[0];
    const preview = document.getElementById('previewTender');

    if(file && file.type === "application/pdf"){
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    }else{
        preview.classList.add('d-none');
        alert("Please upload PDF file only");
    }
}
</script>

</body>
</html>
