
<style>
body{
   background: linear-gradient(135deg, #acf0b1, #E3F2FD);
}

.complaint-header{
    text-align:center;
    margin-bottom:30px;
}

.complaint-header h1{
    font-weight:800;
    color:#0d6efd;
}

.complaint-header p{
    color:#6c757d;
}

.complaint-card{
    background:white;
    border-radius:15px;
    padding:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.form-control{
    border-radius:10px;
    padding:12px;
}

.form-control:focus{
    border-color:#0d6efd;
    box-shadow:none;
}

.submit-btn{
    background:#0d6efd;
    color:white;
    padding:12px;
    border-radius:30px;
    font-weight:600;
    transition:0.3s;
}

.submit-btn:hover{
    background:#0b5ed7;
    transform:translateY(-2px);
}
</style> 

<div class="container py-5">

    <div class="complaint-header">
        <h1>Union Council Complaint Portal</h1>
        <p>Submit your complaints regarding municipal or council services</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show text-center">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

        
            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="complaint-card">

                <form action="{{ route('complaintStore') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="tel" name="mobile" class="form-control"
                               value="{{ old('mobile') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email (Optional)</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Complaint Details</label>
                        <textarea name="description" class="form-control"
                                  rows="5" required>{{ old('description') }}</textarea>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn submit-btn w-50">
                            Submit Complaint
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

</div>


