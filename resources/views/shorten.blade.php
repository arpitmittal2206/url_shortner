<!DOCTYPE html>
<html>
<head>
    <title>Shorten URL</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-5">

<div class="container">

    <h2 class="mb-4">Shorten a URL</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('shorten') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Enter Long URL:</label>
            <input type="text" name="original_url" class="form-control" required>
        </div>

        <button class="btn btn-primary">Shorten Now</button>
    </form>

</div>

</body>
</html>
