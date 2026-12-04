@extends('admin.layout')

@section('title', 'Категории')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Категории</h1>
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card card-body">
            <h5>Добавить категорию</h5>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Название" maxlength="40" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary">Добавить</button>
            </form>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Рецептов</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $cat)
                    <tr>
                        <td>{{ $cat->name }}</td>
                        <td>{{ $cat->recipes_count }}</td>
                        <td class="text-end">
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" {{ $cat->recipes_count > 0 ? 'disabled title=Есть рецепты' : '' }}>Удалить</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $categories->links() }}</div>
    </div>
</div>
@endsection
