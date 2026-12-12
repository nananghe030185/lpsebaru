<x-form.text name="name" :required="true" :value="$category->name ?? old('name')">Name</x-form.text>

<x-form.textarea name="description" :required="true" :value="$category->description ?? old('description')">Description</x-form.textarea>
{{-- 
<div class="col-12">
    <label class="form-label" for="">Description</label>
    <textarea class="form-control" name="description" placeholder="Enter Description">{{ isset($cat->description) ? $cat->description : old('description') }}</textarea>
    @error('description')
        <span class="text-danger">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div> --}}
<div class="col-12">
    <label class="form-label" for="">Parent</label>
    <select class="form-select js-example-basic-single" name="parent_id">
        <option value="" disabled hidden selected>Select Parent</option>
        {{-- @foreach($parent as $key => $category)
            @if($key != @$cat?->id)
                <option class="option" @selected(old("parent_id", @$cat->parent_id) == $key)
                    value="{{$key}}">{{ $category }}
                </option>
            @endif
        @endforeach --}}
    </select>
</div>

<x-form.text name="meta_title" :required="true" :value="$category->meta_title ?? old('meta_title')">Meta Title</x-form.text>


<x-form.textarea name="meta_description" :required="true" :value="$category->meta_description ?? old('meta_description')">Meta Description</x-form.textarea>

<div class="row">
    <div class="col-6">
        <x-form.image type="file" name="image" :required="false" :value="old('image', $category->image ?? '')" :item="$category" routeremove="admin.category.removeImage">Image</x-form.image>
    </div>
    <div class="col-6">
        <div class="mt-3">
            <x-form.toggle name="status" :toggle="old('status', $category ?? '')" :value="old('status', $category->status ?? '')">Status</x-form.toggle>
        </div>
    </div>
</div>

