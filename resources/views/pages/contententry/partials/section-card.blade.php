<div class="section-card border border-gray-200 rounded-lg bg-white shadow-sm" data-group-id="{{ $group->id }}">
    <div class="flex items-center justify-between px-4 py-3 bg-gray-50 rounded-t-lg section-handle select-none">
        <div class="flex items-center gap-3">
            <i class="fas fa-grip-vertical text-gray-300"></i>
            <span class="text-sm font-semibold text-gray-800">{{ $group->name }}</span>
        </div>
        <button type="button" onclick="removeGroupSection(this)" class="p-1.5 text-gray-400 hover:text-red-600 rounded hover:bg-red-50 transition-colors" title="Remove Section">
            <i class="fas fa-trash-can text-xs"></i>
        </button>
    </div>
    <div class="p-4 space-y-4">
        @foreach($group->fields as $field)
            @php
                $fieldValue = $field->default_value;
                if (is_string($fieldValue)) {
                    $decoded = json_decode($fieldValue, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $fieldValue = $decoded;
                    }
                }
            @endphp
            @if($field->type === 'container')
                @include('pages.contententry.partials.container-field', ['field' => $field, 'value' => $fieldValue])
            @else
                @include('pages.contententry.partials.basic-field', ['field' => $field, 'value' => $fieldValue])
            @endif
        @endforeach
    </div>
</div>