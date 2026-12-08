<label for="name">Name</label>
<input type="text" id="name" name="name" value="{{ old('name', $ulam->name ?? '') }}">

<label for="category_id">Category</label>
<select id="category_id" name="category_id">
    <option value="">-- choose a category --</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}" @selected(old('category_id', $ulam->category_id ?? '') == $category->id)>{{ $category->name }}</option>
    @endforeach
</select>

<label for="description">Description</label>
<textarea id="description" name="description" rows="3">{{ old('description', $ulam->description ?? '') }}</textarea>

<label for="price">Price (PHP)</label>
<input type="number" step="0.01" id="price" name="price" value="{{ old('price', $ulam->price ?? '') }}">

<label for="servings_left">Servings left</label>
<input type="number" id="servings_left" name="servings_left" value="{{ old('servings_left', $ulam->servings_left ?? '') }}">

<label>
    <input type="hidden" name="is_available" value="0">
    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $ulam->is_available ?? true))>
    Available today
</label>
