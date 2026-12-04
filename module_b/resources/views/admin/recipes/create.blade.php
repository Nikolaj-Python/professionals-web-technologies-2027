@extends('admin.layout')

@section('title', 'Новый рецепт')

@section('content')
<h1 class="h3 mb-4">Новый рецепт</h1>

<form action="{{ route('admin.recipes.store') }}" method="POST" enctype="multipart/form-data" class="card card-body">
    @csrf

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Название *</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" maxlength="20" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Категория *</label>
            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                <option value="">Выберите...</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id')==$cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label class="form-label">Описание * (50–250 символов)</label>
            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" required>{{ old('description') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
            <label class="form-label">Время (мин) *</label>
            <input type="number" name="cooking_time" class="form-control" value="{{ old('cooking_time') }}" min="1" required>
        </div>

        <div class="col-md-3">
            <label class="form-label">Сложность *</label>
            <select name="difficulty" class="form-select" required>
                <option value="легко">Легко</option>
                <option value="средне" selected>Средне</option>
                <option value="сложно">Сложно</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Цена (0 = бесплатно)</label>
            <input type="number" name="price" class="form-control" value="{{ old('price', 0) }}" min="0" step="0.01">
        </div>

        <div class="col-md-3">
            <label class="form-label">Изображения * (мин. 2)</label>
            <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Создать рецепт</button>
        <a href="{{ route('admin.recipes.index') }}" class="btn btn-outline-secondary">Отмена</a>
    </div>
</form>
@endsection
