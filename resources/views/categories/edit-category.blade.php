<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <title>Edit Category</title>
</head>
<body>
    <div class="container text-center mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Category</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('edit.category', $category->id) }}" method="POST">
                            @csrf
                            @method('PUT') 
                            <div class="form-group p-1">
                                <label for="name">Category Name</label>
                                <input type="text" id="name" name="name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="division_pj_id">Division PJ</label>
                                <select id="division_pj_id" name="division_pj_id" class="form-control" required>
                                    <option value="">Select Division PJ</option>
                                    @foreach($divisionPj as $item)
                                        <option value="{{ $item->id }}" {{ $category->division_pj_id == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Update Category</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
              <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>