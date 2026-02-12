<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Contact Us</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#eef2f3,#dfe9f3);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* Card */
.contact-card{
    background:#fff;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    max-width:520px;
    width:100%;
    padding:30px;
}

/* Heading */
.contact-card h2{
    font-weight:700;
    letter-spacing:0.5px;
}

.contact-card p{
    font-size:14px;
}

/* Inputs */
.form-control{
    border-radius:10px;
    padding:12px 14px;
    font-size:15px;
}

/* Button */
.btn-send{
    background:#0d6efd;
    border:none;
    border-radius:12px;
    padding:12px;
    font-weight:600;
    font-size:16px;
    transition:0.3s;
}

.btn-send:hover{
    background:#0b5ed7;
    transform:translateY(-2px);
}

/* ALERT */
.alert-success{
    background:#dcfce7;
    color:#166534;
    padding:12px 14px;
    border-radius:12px;
    font-size:14px;
    margin-bottom:16px;
}

.alert-error{
    background:#fee2e2;
    color:#991b1b;
    padding:12px 14px;
    border-radius:12px;
    font-size:14px;
    margin-bottom:16px;
}
</style>
</head>

<body>

<div class="contact-card">

    <!-- ✅ SUCCESS ALERT -->
    @if(session('success'))
        <div class="alert-success" id="alertBox">
            ✅ {{ session('success') }}
        </div>
    @endif

    <!-- ❌ ERROR ALERT -->
    @if($errors->any())
        <div class="alert-error">
            ❌ Please fill all required fields correctly
        </div>
    @endif

    <div class="text-center mb-4">
        <h2>Contact Us</h2>
        <p class="text-muted">Message reply from admin side</p>
    </div>

    <form action="{{ route('admin.smsSend') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Full Name</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $contact->name) }}"
                   readonly>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Mobile Number</label>
            <input type="text"
                   name="mob"
                   class="form-control"
                   value="{{ old('mob', $contact->mob) }}">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Message</label>
            <textarea name="message"
                      class="form-control"
                      rows="4"
                      placeholder="Write your message..."
                      required></textarea>
        </div>

        <button type="submit" class="btn btn-send w-100">
            Send Message
        </button>

    </form>

</div>

<!-- AUTO HIDE ALERT -->
<script>
setTimeout(() => {
    const alert = document.getElementById('alertBox');
    if(alert){
        alert.style.display = 'none';
    }
}, 3000);
</script>

</body>
</html>
