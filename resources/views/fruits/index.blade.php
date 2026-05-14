@extends ('layouts.app')

@section('content')

<div class="container mt-4">
    <div class="d-flex justify-content-between">
        <h2> Fruit Product</h2>
        <a href="{{ route('fruits.create') }}" class="btn btn-success">+ Add Fruit</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <br>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($fruits as $fruit)
                <tr>
                    <td>{{ $fruit->name }}</td>
                    <td>{{ $fruit->category }}</td>
                    <td>{{ number_format($fruit->price,2) }}</td>
                    <td>{{ $fruit->stock }} kg</td>

                    <td>
                        @if($fruit->is_available)
                            <span class="badge bg-success">Available</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('fruits.show', $fruit) }}" class="btn-sm btn-info"> View </a>
                        <a href="{{ route('fruits.edit', $fruit) }}" class="btn-sm btn-warning"> Edit </a>
                    
                        <form action="{{ route('fruits.destroy', $fruit) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this fruit?')">
                            @csrf
                            @method ('DELETE')

                            <button class="btn btn-sm btn-danger"> Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center-muted">No Fruits yet. Add one!</td>
                </tr>

            @endforelse
        </tbody>
    </table>
</div>

{{$fruits->links() }}

@endsection