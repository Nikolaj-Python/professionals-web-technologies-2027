@extends('admin.layout')

@section('title', 'Рецепты')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Рецепты</h1>
    <a href="{{ route('admin.recipes.create') }}" class="btn btn-primary">+ Добавить рецепт</a>
</div>

{{-- Фильтры --}}
<form method="GET" class="card card-body mb-4">
    <div class="row g-3">
        <div class="col-md-2">
            <select name="difficulty" class="form-select">
                <option value="">Сложность</option>
                <option value="легко" @selected(request('difficulty')=='легко')>Легко</option>
                <option value="средне" @selected(request('difficulty')=='средне')>Средне</option>
                <option value="сложно" @selected(request('difficulty')=='сложно')>Сложно</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="time" class="form-select">
                <option value="">Время</option>
                <option value="to15" @selected(request('time')=='to15')>до 15 мин</option>
                <option value="60-120" @selected(request('time')=='60-120')>60–120 мин</option>
                <option value="over120" @selected(request('time')=='over120')>свыше 120 мин</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="sort" class="form-select">
                <option value="newest_desc" @selected(request('sort','newest_desc')=='newest_desc')>Сначала новые</option>
                <option value="newest_asc" @selected(request('sort')=='newest_asc')>Сначала старые</option>
                <option value="time_asc" @selected(request('sort')=='time_asc')>Время ↑</option>
                <option value="time_desc" @selected(request('sort')=='time_desc')>Время ↓</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-outline-primary w-100">Применить</button>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Время</th>
                    <th>Сложность</th>
                    <th>Цена</th>
                    <th>Статус</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recipes as $recipe)
                <tr class="{{ $recipe->trashed() ? 'table-secondary' : '' }}">
                    <td>{{ $recipe->id }}</td>
                    <td>{{ $recipe->title }}</td>
                    <td>{{ $recipe->category?->name }}</td>
                    <td>{{ $recipe->formatted_time }}</td>
                    <td>{{ $recipe->difficulty }}</td>
                    <td>{{ $recipe->price > 0 ? $recipe->price . ' ₽' : 'Бесплатно' }}</td>
                    <td>
                        @if($recipe->trashed())
                            <span class="badge bg-secondary">Удалён</span>
                        @else
                            <span class="badge bg-success">Активен</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($recipe->trashed())
                            <form action="{{ route('admin.recipes.restore', $recipe->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-success">Восстановить</button>
                            </form>
                            <form action="{{ route('admin.recipes.force', $recipe->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Окончательно удалить?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Удалить навсегда</button>
                            </form>
                        @else
                            <a href="{{ route('admin.recipes.edit', $recipe) }}" class="btn btn-sm btn-outline-primary">Изменить</a>
                            <form action="{{ route('admin.recipes.destroy', $recipe) }}" method="POST" class="d-inline" onsubmit="return confirm('В корзину?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Удалить</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Рецептов пока нет</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $recipes->links() }}
</div>
@endsection
