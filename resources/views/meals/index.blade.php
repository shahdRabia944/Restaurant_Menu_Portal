
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Meals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Manage Meals</h2>

    <form action="{{ route('meals.store') }}" method="POST">
        @csrf

        <label>Category</label>
        <select name="category_id" class="form-control mb-3">
            <option value="">Select Category</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Meal Name</label>
        <input type="text" name="name" class="form-control mb-3">

        <label>Price</label>
        <input type="number" name="price" class="form-control mb-3">

        <button type="submit" class="btn btn-primary">
            Add Meal
        </button>
    </form>

    <hr>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Meal Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Action</th>
        </tr>

        @foreach ($meals as $meal)
        <tr>
            <td>{{ $meal->id }}</td>
            <td>{{ $meal->name }}</td>
            <td>{{ $meal->category->name }}</td>
            <td>{{ $meal->price }}</td>
            <td>
                <form action="{{ route('meals.destroy', $meal->id) }}" method="POST"
                      onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
        Categories
    </a>

</div>

</body>
</html>
