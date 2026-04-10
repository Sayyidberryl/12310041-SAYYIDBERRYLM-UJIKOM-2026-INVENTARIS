<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <title>Add Lending</title>
</head>

<body>
    <div class="container text-center mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Add Lending</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('add.lending') }}" method="POST">
                            @csrf
                            <div class="form-group p-1">
                                <label for="name">Lending Name</label>
                                <input type="text" id="name" name="name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" class="form-control"></textarea>
                            </div>
                            <div id="items-container">
                                <div class="item-row form-row mb-2">
                                    <div class="col">
                                        <select name="items[0][item_id]" class="form-control" required>
                                            <option value="">Select Item</option>
                                            @foreach ($items as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }} (Available: {{ $item->available_total }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col">
                                        <input type="number" name="items[0][total]" class="form-control" placeholder="Total" min="1" required>
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-danger remove-item">Remove</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="add-item" class="btn btn-secondary mb-3">Add Item</button>
                            <br>
                            <button type="submit" class="btn btn-primary">Add Lending</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        let itemIndex = 1;
        document.getElementById('add-item').addEventListener('click', function() {
            const container = document.getElementById('items-container');
            const row = document.createElement('div');
            row.className = 'item-row form-row mb-2';
            row.innerHTML = `
                <div class="col">
                    <select name="items[${itemIndex}][item_id]" class="form-control" required>
                        <option value="">Select Item</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }} (Available: {{ $item->available_total }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col">
                    <input type="number" name="items[${itemIndex}][total]" class="form-control" placeholder="Total" min="1" required>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-danger remove-item">Remove</button>
                </div>
            `;
            container.appendChild(row);
            itemIndex++;
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-item')) {
                e.target.closest('.item-row').remove();
            }
        });
    </script>
</body>

</html>