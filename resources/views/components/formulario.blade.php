<div class="mb-3">
    <label class="form-label" for="{{ $id }}"> {{ $label }} </label>
    @if ($type === 'textarea')
        <textarea
            class="form-control"
            name="{{ $name }}"
            id="{{ $id }}"
            cols="30"
            rows="10">{{ old($name ,$value ?? '') }}
        </textarea>
    @else
        <input
            class="form-control"
            type="{{ $type }}"
            id="{{ $id }}"
            name="{{ $name }}"
            @if($type === 'file')
                accept="image/*"
            @else    
                value="{{ old($name,$value ?? '') }}"
            @endif    
        />
    @endif
</div>
