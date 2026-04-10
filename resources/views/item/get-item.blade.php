@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Items</h1>
                <div class="container justify-content-end d-flex mb-1">
                    <a href="{{ route('export.items') }}" class="btn btn-success m-1">Export</a>
                    @if(auth()->user()->role == 'admin')
                    <a href="{{ route('add.item.form') }}" class="btn btn-primary m-1">Add</a>
                    @endif
                </div>

                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Total</th>
                            <th>Categories</th>
                            <th>Available</th>
                            <th>Repair</th>
                            <th>Lending</th>
                            @if(auth()->user()->role == 'admin')
                            <th>Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items->load('categories') as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->total }}</td>
                                <td>
                                    @foreach($item->categories as $category)
                                        <span class="badge bg-secondary">{{ $category->name }}</span>
                                    @endforeach
                                </td>
                                <td>{{ $item->available_total }}</td>
                                <td>{{ $item->repair_total }}</td>
                                <td>
                                    @if($item->lending_total > 0)
                                        <a href="{{ route('show.lending.by.item', $item->id) }}" class="btn btn-sm btn-info">
                                            {{ $item->lending_total }}
                                        </a>
                                    @else
                                        {{ $item->lending_total }}
                                    @endif
                                </td>
                                @if(auth()->user()->role == 'admin')
                                <td>
                                    <a href="{{ route('edit.item.form', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <form action="{{ route('delete.item', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role == 'admin' ? 8 : 7 }}" class="text-center">No items found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
