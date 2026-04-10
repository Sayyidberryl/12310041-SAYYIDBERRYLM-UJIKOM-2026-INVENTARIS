@extends('layouts.app')

@section('content')
    <div class="container text-center mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Item</h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ route('edit.item', $item->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-group p-1">
                                <label for="name">Item Name</label>
                                <input type="text" id="name" name="name" class="form-control" value="{{ $item->name }}" required>
                            </div>
                            <div class="form-group">
                                <label for="total">Total</label>
                                <input type="number" id="total" name="total" class="form-control" value="{{ $item->total }}" required>
                            </div>
                            <div class="form-group">
                                <label for="broke_items">Broke Items (Repair Total)</label>
                                <input type="number" id="broke_items" name="broke_items" class="form-control" value="{{ $item->repair_total ?? 0 }}" min="0">
                            </div>
                            <div class="form-group">
                                <label for="category_ids">Categories (Max 2)</label>
                                <select id="category_ids" name="category_ids[]" class="form-control" multiple required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ $item->categories->pluck('id')->contains($category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Update Item</button>
                            <a href="{{ route('show.item') }}" class="btn btn-secondary mt-3">Cancel</a>
                        </form>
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
@endsection