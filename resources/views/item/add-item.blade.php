<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <title>Add Category</title>
</head>

<body>
    <div class="container text-center mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Add Item</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('add.item') }}" method="POST">
                            @csrf
                            <div class="form-group p-1">
                                <label for="name">Item Name</label>
                                <input type="text" id="name" name="name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="total">Total</label>
                                <input type="number" id="total" name="total" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="category_ids">Categories (Max 2)</label>
                                <select id="category_ids" name="category_ids[]" class="form-control" multiple required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Add Item</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.getElementById('category_ids').addEventListener('change', function() {
            const selected = this.selectedOptions;
            if (selected.length > 2) {
                alert('Maksimal 2 kategori yang bisa dipilih');
                // Remove the last selected option
                selected[selected.length - 1].selected = false;
            }
        });
    </script>
</body>

</html>
