<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <title>Return Lending</title>
</head>

<body>
    <div class="container text-center mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Return Lending</h3>
                    </div>
                    <div class="card-body">
                        <p>Are you sure you want to return this lending?</p>
                        <p><strong>Name:</strong> {{ $lending->name }}</p>
                        <p><strong>Description:</strong> {{ $lending->description }}</p>
                        <p><strong>Items:</strong></p>
                        <ul>
                            @foreach ($lending->items as $item)
                                <li>{{ $item->name }} ({{ $item->pivot->total }})</li>
                            @endforeach
                        </ul>
                        <form action="{{ route('edit.lending', $lending->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success">Confirm Return</button>
                            <a href="{{ route('show.lending') }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>