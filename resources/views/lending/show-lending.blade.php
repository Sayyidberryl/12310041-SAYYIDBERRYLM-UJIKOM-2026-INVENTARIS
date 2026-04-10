@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Lending List</h1>
        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('export.lendings') }}" class="btn btn-success">Export</a>
            @if(auth()->user()->role == 'operator')
            <a href="{{ route('add.lending.form') }}" class="btn btn-primary">Add Lending</a>
            @endif
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Date Borrowed</th>
                    <th>Date Returned</th>
                    <th>Items</th>
                    @if(auth()->user()->role == 'operator')
                    <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($lendings as $lending)
                    <tr>
                        <td>{{ $lending->id }}</td>
                        <td>{{ $lending->name }}</td>
                        <td>{{ $lending->description }}</td>
                        <td>{{ $lending->date_borrowed->format('Y-m-d H:i') }}</td>
                        <td>{{ $lending->date_returned ? $lending->date_returned->format('Y-m-d H:i') : '' }}</td>
                        <td>
                            @foreach ($lending->items as $item)
                                {{ $item->name }} ({{ $item->pivot->total }}), 
                            @endforeach
                        </td>
                        @if(auth()->user()->role == 'operator')
                        <td>
                            @if (!$lending->date_returned)
                                <a href="{{ route('edit.lending.form', $lending->id) }}" class="btn btn-success btn-sm">Return</a>
                            @endif
                            <form action="{{ route('delete.lending', $lending->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection