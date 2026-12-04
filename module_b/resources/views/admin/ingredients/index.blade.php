@extends('admin.layout')

@section('title', 'Ингредиенты')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Ингредиенты</h1>
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card card-body">
            <h5>Добавить ингредиент</h5>
            <form action="{{ route('admin.ingredients.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <input type="text" name="title" class="form-control" placeholder="Название" maxlength="20" required>
                </div>
                <div class="mb-3">
                    <select name="unit" class="form-select" required>
                        <option value="шт">шт</option>
                        <option value="л">л</option>
                        <option value="кг">кг</option>
                        <option value="мг">мг</option>
                        <option value="ст.л.">ст.л.</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Добавить</button>
            </form>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <table class="table mb-0">
                <thead>
                    <tr><th>Название</th><th>Единица</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($ingredients as $ing)
                    <tr>
                        <td>{{ $ing->title }}</td>
                        <td>{{ $ing->unit }}</td>
                        <td class="text-end">
                            <form action="{{ route('admin.ingredients.destroy', $ing) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Удалить</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $ingredients->links() }}</div>
    </div>
</div>
@endsection
