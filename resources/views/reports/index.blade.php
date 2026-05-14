@extends ('layouts.app')

@section('content')

<div class="container mt-4">
    <h2>Fruit Reports</h2>
    <form method="get" action="{{ route('reports.index') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <label >Filter by Category</label>
            <select name="category" class="form-select">
                <option value="">--All Categories--</option>
                @foreach ( $categories as $cat )
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label >Filter by Availability</label>
            <select name="availability" class="form-select">
                <option value="">--All --</option>
                <option data="1" {{ request('availability') =='1' ? 'selected' : ''}}>Available</option>
                <option data="0" {{ request('availability') =='0' ? 'selected' : ''}}>Out of Stock</option>
            </select>
        </div>

        <div class="mb-3">
            <a href="{{ route('reports.pdf', request()->query()) }}" class="btn btn-danger"> Export PDF</a>
            <a href="{{ route('reports.csv', request()->query()) }}" class="btn btn-danger"> Export CSV</a>
        </div>

        <p>Showing<strong>{{ $fruits->count() }}</strong> results(s)</p>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($fruits as $fruit)
                    <tr>
                        <td>{{ $fruit->name }}</td>
                        <td>{{ $fruit->category }}</td>
                        <td>₱ {{ number_format($fruit->price,2) }}</td>
                        <td>{{ $fruit->stock }} kg</td>

                        <td>
                            @if($fruit->is_available)
                                <span class="badge bg-success">Available</span>
                            @else
                                <span class="badge bg-danger">Out of Stock</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No results Found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </form>
</div>
@endsection