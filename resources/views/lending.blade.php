<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <title>Inventaris Wikrama</title>
</head>
<body>
    <div class="nav navbar navbar-expand-lg navbar-dark bg-dark d-flex justify-content-between">
        <div class="Navbar-brand p-2">
            <a class="navbar-brand" href="#">Inventaris Wikrama</a>
        </div>
        <div class="navbar-nav p-2">
            <a class="btn btn-primary" href="{{ route('login') }}">Login</a>
        </div>
    </div>
    <div class="container mt-5 text-center">
        <h1>Welcome to the Lending Page</h1>
        <p>This is a placeholder page for lending items.</p>
        <img src="{{ asset('images/lending.png')}}" alt="">
    </div>
    <div class="div" style="height: 100px"></div>

    <div class="container d-flex">
        <div class="container text-center">
            <img src="{{ asset('images/barang.png') }}" alt="" style="height: 250px">
            <h5>Items</h5>
        </div>
        <div class="container text-center">
            <img src="{{ asset('images/notes.png') }}" alt="" style="height: 250px">
            <h5>Inventory</h5>
        </div>
        <div class="container text-center">
            <img src="{{ asset('images/meeting.png') }}" alt="" style="height: 250px">
            <h5>Management</h5>
        </div>
        <div class="container text-center">
            <img src="{{ asset('images/all.png') }}" alt="" style="height: 250px">
            <h5>For All</h5>
        </div>
    </div>
      <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>