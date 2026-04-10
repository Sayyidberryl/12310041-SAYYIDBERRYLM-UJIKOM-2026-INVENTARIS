@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Lendings for Item: <strong>{{ $item->name }}</strong></h1>
                <a href="{{ route('show.lending') }}" class="btn btn-secondary mb-3">Back to All Lendings</a>

                @if ($lendings->isEmpty())
                    <div class="alert alert-info">
                        No lendings found for this item.
                    </div>
                @else
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Lending Name</th>
                                <th>Description</th>
                                <th>Date Borrowed</th>
                                <th>Date Returned</th>
                                <th>Quantity</th>
                                <th>Total Items in Lending</th>
                                @if (auth()->user()->role == 'operator')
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
                                    <td>
                                        {{ \Carbon\Carbon::parse($lending->date_borrowed)->timezone('Asia/Jakarta')->format('Y-m-d H:i') }}
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($lending->date_returned)->timezone('Asia/Jakarta')->format('Y-m-d H:i') }}
                                    </td>
                                    </td>
                                    <td>
                                        @php
                                            $quantity = 0;
                                            foreach ($lending->items as $lendedItem) {
                                                if ($lendedItem->id === $item->id) {
                                                    $quantity = $lendedItem->pivot->total;
                                                    break;
                                                }
                                            }
                                        @endphp
                                        {{ $quantity }}
                                    </td>
                                    <td>{{ $lending->items->count() }}</td>
                                    @if (auth()->user()->role == 'operator')
                                        <td>
                                            @if (!$lending->date_returned)
                                                <a href="{{ route('edit.lending.form', $lending->id) }}"
                                                    class="btn btn-success btn-sm">Return</a>
                                            @endif
                                            <form action="{{ route('delete.lending', $lending->id) }}" method="POST"
                                                style="display:inline;">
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
                @endif
            </div>
        </div>
    </div>
@endsection
