@extends ('layouts.app')

@section('content')

<div class="container mt-4" style="max-width: 600px ;">
    <h2>Edit - {{ $fruit->name }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error )
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('fruits.update',$fruit) }}" method="POST" >
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Fruit Name</label>
            <input type="name" name="name" class="form-control" value="{{ old('name', $fruit->name) }}" placeholder="e.g mango">
        </div>

        <div class="mb-3">
            <label>Category--</label>
            <select name="category" class="form-select">
                <option value="">--Select Category--</option>
                @foreach (['Citrus', 'Berry','Tropical' , 'Stone Fruit' , 'Melon' , 'Other'] as $cat )
                    <option value="{{ $cat }}" {{ old('category',$fruit->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Price per kg</label>
            <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price',$fruit->price) }}" placeholder="e.g 150.00">
        </div>

        <div class="mb-3">
            <label>Stock</label>
            <input type="number" name="stock" class="form-control" value="{{ old('stock',$fruit->stock) }}" placeholder="e.g 100.00">
        </div>

        <div class="mb-3">
            <label> Description </label>
            <textarea name="description" class="form-control" value="{{ old('description',$fruit->description) }}"></textarea>
        </div>

        <div class="mb-3">
            <div>
                <label class="form-check-label">Available for sale</label>
                <input class="form-check" type="checkbox" name="is_available" value="1" {{ old('is_available', $fruit->is_available) ? 'checked' : '' }} >
            </div>
        </div>

        <button type="submit" class="btn btn-success">Update fruit</button>
        <a href="{{ route('fruits.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

</div>

@endsection