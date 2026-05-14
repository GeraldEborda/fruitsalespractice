@extends ('layouts.app')

@section('content')

<div class="container mt-4" style="max-width: 600px ;">
    <h2>{{ $fruit->name }}</h2>

    <div class=" card p-4 mb-3">
        <p><strong>Category: </strong>{{$fruit->category}}</p>
        <p><strong>Price Per KG: </strong> ₱{{ number_format($fruit->price, 2) }}</p>
        <p><strong>Stock: </strong> {{ $fruit->stock }} kg</p>
        <p><strong>Description: </strong>{{ $fruit->description ??'No description provided.'  }}</p>
    
        <p>
            <strong>Status:</strong>
            @if ($fruit->is_available)
                <span class="badge bg-success">Available</span>
            @else
                <span class="badge bg-danger">Out of Stock</span>
            @endif
        </p>

        <p>
            <strong>Added: </strong> {{ $fruit->created_at->format('F,d,Y') }}
        </p>
    </div>
    
    <a href="{{ route('fruits.edit' , $fruit) }}" class=" btn btn-warning">Edit</a>
    <a href="{{ route('fruits.index' , $fruit) }}" class=" btn btn-secondary">Back</a>
</div>

@endsection