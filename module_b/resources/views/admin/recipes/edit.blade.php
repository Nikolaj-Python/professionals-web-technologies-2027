@extends('admin.layout')

@section('title', 'Редактировать рецепт')

@section('content')
<h1 class="h3 mb-4">Редактировать: {{ $recipe->title }}</h1>

<form action="{{ route('admin.recipes.update', $recipe) }}" method="POST" enctype="multipart/form-data" class="card card-body">
    @csrf
    @method('PUT')

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Название *</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title', $recipe->title) }}" maxlength="20" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Категория *</label>
            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $recipe->category_id)==$cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label class="form-label">Описание * (50–250)</label>
            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" required>{{ old('description', $recipe->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
            <label class="form-label">Время (мин) *</label>
            <input type="number" name="cooking_time" class="form-control" value="{{ old('cooking_time', $recipe->cooking_time) }}" min="1" required>
        </div>

        <div class="col-md-3">
            <label class="form-label">Сложность *</label>
            <select name="difficulty" class="form-select" required>
                @foreach(['легко','средне','сложно'] as $d)
                    <option value="{{ $d }}" @selected(old('difficulty', $recipe->difficulty)==$d)>{{ ucfirst($d) }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Цена (0 = бесплатно)</label>
            <input type="number" name="price" class="form-control" value="{{ old('price', $recipe->price) }}" min="0" step="0.01">
            <div class="form-text">Платный: больше 100</div>
        </div>

        <div class="col-md-3">
            <label class="form-label">Добавить изображения</label>
            <input type="file" name="images[]" class="form-control" accept="image/jpeg,image/png,image/webp,image/jpg" multiple>
        </div>
    </div>

    @if($recipe->images->count())
    <div class="mt-4">
        <label class="form-label">Изображения (выберите по умолчанию)</label>
        <div class="d-flex flex-wrap gap-3">
            @foreach($recipe->images as $img)
            <label class="border rounded p-2 text-center" style="width:160px">
                <img src="{{ asset('storage/'.$img->thumbnail) }}" alt="" class="img-fluid mb-2" style="max-height:80px">
                <div>
                    <input type="radio" name="default_image_id" value="{{ $img->id }}" @checked($img->is_default)>
                    По умолчанию
                </div>
            </label>
            @endforeach
        </div>
    </div>
    @endif

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="{{ route('admin.recipes.index') }}" class="btn btn-outline-secondary">Отмена</a>
    </div>
</form>
@endsection
