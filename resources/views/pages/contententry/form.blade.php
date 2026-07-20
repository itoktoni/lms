<?php
$allMeta = $model->exists ? $model->getAllMeta() : [];

// Also load container field meta directly (not in field groups)
$containerMetaValues = [];
if ($model->exists) {
    $containerMetaRows = \Illuminate\Support\Facades\DB::table('content_meta')
        ->where('content_entry_id', $model->id)
        ->get();
    foreach ($containerMetaRows as $row) {
        $containerMetaValues[$row->custom_field_id] = $row->value;
    }
}

// Determine content type
$contentTypeId = old('content_type_id', $model->content_type_id ?? request('content_type_id'));
$contentType = $contentTypeId ? \App\Models\ContentType::find($contentTypeId) : null;

// Load field groups for the selected content type
$fieldGroups = $contentType
    ? $contentType->fieldGroups()->where('is_active', true)->orderBy('sort_order')->get()
    : collect();


// Determine active field groups (sections)
// If _active_field_groups key exists in meta (even as empty array), it means user has explicitly managed sections.
// Only auto-detect from meta values if the key has NEVER been set (brand new entry, never saved with this feature).
$hasExplicitActiveGroups = array_key_exists('_active_field_groups', $model->meta ?? []);

$activeFieldGroups = $model->meta['_active_field_groups'] ?? [];
$requestedGroups = (array) request('add_field_group', []);
if (!empty($requestedGroups)) {
    $activeFieldGroups = array_merge($activeFieldGroups, $requestedGroups);
}
// Only auto-detect on brand new entries that have never had sections explicitly managed
if ($model->exists && empty($activeFieldGroups) && !$hasExplicitActiveGroups) {
    foreach ($fieldGroups as $group) {
        foreach ($group->fields as $field) {
            $value = $allMeta[$field->name] ?? null;
            if (!empty($value)) {
                $activeFieldGroups[] = $group->id;
                break;
            }
        }
    }
    $activeFieldGroups = array_values(array_unique($activeFieldGroups));
}
$activeFieldGroups = array_map('intval', $activeFieldGroups);
$activeGroups = $fieldGroups->whereIn('id', $activeFieldGroups);

$categories = \App\Models\Category::pluck('name', 'id');
$tags = \App\Models\Tag::pluck('name', 'id');

// Layout icons
$layoutIcons = [
    'hero' => 'fa-image',
    'slider' => 'fa-images',
    'cta' => 'fa-bullhorn',
    'image_left_right' => 'fa-columns',
    'text_block' => 'fa-align-left',
    'gallery' => 'fa-photo-film',
    'faq' => 'fa-circle-question',
    'pricing' => 'fa-tags',
    'footer' => 'fa-shoe-prints',
];

$layoutColors = [
    'hero' => 'bg-purple-100 text-purple-700 border-purple-200',
    'slider' => 'bg-blue-100 text-blue-700 border-blue-200',
    'cta' => 'bg-green-100 text-green-700 border-green-200',
    'image_left_right' => 'bg-orange-100 text-orange-700 border-orange-200',
    'text_block' => 'bg-gray-100 text-gray-700 border-gray-200',
    'gallery' => 'bg-pink-100 text-pink-700 border-pink-200',
    'faq' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
    'pricing' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
    'footer' => 'bg-slate-100 text-slate-700 border-slate-200',
];

?>
<x-layouts::app>
    <x-breadcrumb :items="[['url' => moduleRoute('getTable'), 'label' => ucfirst(module())], ['url' => '', 'label' => isset($model) && $model->exists ? 'Update' : 'Create']]" />

    <x-form :model="$model">
        {{-- Main Content Card --}}
        <x-card label="Content">
            @bind($model ?? null)
                <x-select col="6" name="content_type_id" :options="$contentTypes" label="Type" />
                <x-input col="6" name="title" />
                <x-input col="6" name="slug" />
                <x-select col="6" name="status" :options="['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']" />
                <x-input col="12" name="excerpt" type="textarea" />
                <x-input col="12" name="content" type="textarea" />
                <x-input col="6" name="featured_image" />
                <x-input col="6" name="menu_order" type="number" />
                <x-input col="6" name="published_at" type="datetime-local" />
            @endbind
        </x-card>

        {{-- Dynamic Field Group Sections --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 form-card mt-6">
            <h3 class="font-headline-md text-headline-md text-on-surface pb-4 mb-4 border-b border-outline-variant flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-xl">layers</span>
                Sections
            </h3>

            @if(!$contentType)
                <div class="text-center py-8 text-gray-400">
                    <i class="fas fa-arrow-up text-3xl mb-3 block opacity-30"></i>
                    <p class="text-sm font-medium">Select a content type above</p>
                    <p class="text-xs mt-1">Choose a content type to see available sections</p>
                </div>
            @elseif($fieldGroups->isEmpty())
                <div class="text-center py-8 text-gray-400">
                    <i class="fas fa-folder-open text-3xl mb-3 block opacity-30"></i>
                    <p class="text-sm font-medium">No sections available for this content type</p>
                    <p class="text-xs mt-1 mb-3">Create a section and assign it to <strong>{{ $contentType->name }}</strong></p>
                    <a href="{{ route('field-group.getCreate') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors border border-blue-200">
                        <i class="fas fa-plus text-[10px]"></i> Create Section
                    </a>
                </div>
            @else
                {{-- Active sections container --}}
                <div id="active-sections" class="space-y-4">
                    @foreach($activeGroups as $group)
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
                                    $fieldValue = $allMeta[$field->name] ?? $field->default_value;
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
                    @endforeach
                </div>

                {{-- Hidden inputs to track active group IDs --}}
                <div id="active-group-ids">
                    @foreach($activeGroups as $group)
                        <input type="hidden" name="active_field_groups[]" value="{{ $group->id }}" data-group-id="{{ $group->id }}">
                    @endforeach
                </div>

                {{-- Available Sections List --}}
                <div class="mt-4">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-3">Available Sections</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($fieldGroups as $group)
                            @php
                                $isAdded = in_array($group->id, $activeFieldGroups);
                            @endphp
                            <button type="button"
                                data-group-id="{{ $group->id }}"
                                data-group-name="{{ $group->name }}"
                                onclick="addGroupSection(this)"
                                {{ $isAdded ? 'disabled' : '' }}
                                class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg {{ $isAdded ? 'opacity-60 cursor-not-allowed border-green-200 bg-green-50' : 'hover:border-blue-500 hover:text-blue-600 hover:bg-blue-50 cursor-pointer' }} transition-colors text-left group shadow-sm">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full {{ $isAdded ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-500 group-hover:bg-blue-100 group-hover:text-blue-600' }} text-xs">
                                    <i class="fas {{ $isAdded ? 'fa-check' : 'fa-plus' }}"></i>
                                </span>
                                <span class="text-sm font-medium {{ $isAdded ? 'text-green-700' : 'text-gray-800 group-hover:text-blue-600' }} transition-colors">{{ $group->name }}{{ $isAdded ? ' (added)' : '' }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                @if($activeGroups->isEmpty())
                <div id="empty-sections-state" class="text-center py-12 text-gray-400">
                    <i class="fas fa-layer-group text-4xl mb-3 block opacity-30"></i>
                    <p class="text-sm font-medium">No sections yet</p>
                    <p class="text-xs mt-1">Choose a section above to start building this content</p>
                </div>
                @endif
            @endif
        </div>

        {{-- Categories --}}
        <x-card label="Categories">
            @foreach($categories as $catId => $catName)
            <label class="inline-flex items-center mr-4 mb-2">
                <input type="checkbox" name="category_ids[]" value="{{ $catId }}" {{ in_array($catId, $model->categories->pluck('id')->toArray()) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                <span class="ml-2 text-sm">{{ $catName }}</span>
            </label>
            @endforeach
        </x-card>

        {{-- Tags --}}
        <x-card label="Tags">
            <div class="flex flex-wrap gap-2">
                @foreach($tags as $tagId => $tagName)
                <label class="inline-flex items-center">
                    <input type="checkbox" name="tag_ids[]" value="{{ $tagId }}" {{ in_array($tagId, $model->tags->pluck('id')->toArray()) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                    <span class="ml-2 text-sm">{{ $tagName }}</span>
                </label>
                @endforeach
            </div>
        </x-card>

        <x-action :model="$model" :action="['save']"/>
    </x-form>

    <style>
        .section-item.collapsed .section-fields { display: none; }
        .section-item.collapsed .section-handle .fa-chevron-up { transform: rotate(180deg); }
    </style>

    <script>
        // Reload form when content type changes
        document.addEventListener('DOMContentLoaded', function() {
            var contentTypeSelect = document.querySelector('select[name="content_type_id"]');
            if (contentTypeSelect) {
                contentTypeSelect.addEventListener('change', function() {
                    var url = new URL(window.location.href);
                    url.searchParams.set('content_type_id', this.value);
                    window.location.href = url.toString();
                });
            }

            // Close menus when clicking outside
            document.addEventListener('click', function(e) {
                document.querySelectorAll('[id^="add-menu-"]').forEach(function(menu) {
                    var wrapper = menu.closest('[id^="add-section-wrapper-"]');
                    if (wrapper && !wrapper.contains(e.target)) {
                        menu.classList.add('hidden');
                    }
                });
            });
        });

        // Toggle add section dropdown menu
        function toggleAddMenu(fieldName) {
            var menu = document.getElementById('add-menu-' + fieldName);
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }

        // Add a field group section via AJAX (no page refresh)
        async function addGroupSection(btn) {
            var groupId = btn.dataset.groupId;

            // Check if already active
            var existing = document.querySelector('.section-card[data-group-id="' + groupId + '"]');
            if (existing) {
                existing.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            try {
                var res = await fetch('/api/field-group/' + groupId + '/html', {
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    }
                });
                var data = await res.json();

                if (data.html) {
                    // Remove empty state if visible
                    var emptyState = document.getElementById('empty-sections-state');
                    if (emptyState) emptyState.classList.add('hidden');

                    // Append the new section card
                    var container = document.getElementById('active-sections');
                    container.insertAdjacentHTML('beforeend', data.html);

                    // Add hidden input for tracking
                    var hiddenInputs = document.getElementById('active-group-ids');
                    hiddenInputs.insertAdjacentHTML('beforeend',
                        '<input type="hidden" name="active_field_groups[]" value="' + groupId + '" data-group-id="' + groupId + '">'
                    );

                    // Disable the add button
                    btn.disabled = true;
                    btn.classList.add('opacity-60', 'cursor-not-allowed', 'border-green-200', 'bg-green-50');
                    btn.classList.remove('hover:border-blue-500', 'hover:text-blue-600', 'hover:bg-blue-50', 'cursor-pointer');
                    var iconSpan = btn.querySelector('span:first-child');
                    if (iconSpan) {
                        iconSpan.classList.remove('bg-gray-100', 'text-gray-500');
                        iconSpan.classList.add('bg-green-100', 'text-green-600');
                        var icon = iconSpan.querySelector('i');
                        if (icon) {
                            icon.classList.remove('fa-plus');
                            icon.classList.add('fa-check');
                        }
                    }
                    var textSpan = btn.querySelector('span:last-child');
                    if (textSpan) {
                        textSpan.classList.remove('text-gray-800');
                        textSpan.classList.add('text-green-700');
                        textSpan.textContent = textSpan.textContent.replace(' (added)', '') + ' (added)';
                    }

                    // Scroll to the new section
                    var newCard = container.lastElementChild;
                    if (newCard) {
                        newCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            } catch (e) {
                console.error('Failed to load section:', e);
                alert('Failed to load section. Please try again.');
            }
        }

        // Remove a field group section
        function removeGroupSection(btn) {
            var card = btn.closest('.section-card');
            if (!card) return;

            var groupId = card.dataset.groupId;

            // Remove hidden input
            var hiddenInput = document.querySelector('#active-group-ids input[data-group-id="' + groupId + '"]');
            if (hiddenInput) {
                hiddenInput.remove();
            }

            card.style.opacity = '0.5';
            setTimeout(function() {
                card.remove();
                var container = document.getElementById('active-sections');
                if (container.children.length === 0) {
                    var emptyState = document.getElementById('empty-sections-state');
                    if (emptyState) {
                        emptyState.classList.remove('hidden');
                    }
                }

                // Re-enable the "add" button for this section
                var addBtn = document.querySelector('button[data-group-id="' + groupId + '"][onclick="addGroupSection(this)"]');
                if (addBtn) {
                    addBtn.disabled = false;
                    addBtn.classList.remove('opacity-60', 'cursor-not-allowed', 'border-green-200', 'bg-green-50');
                    addBtn.classList.add('hover:border-blue-500', 'hover:text-blue-600', 'hover:bg-blue-50', 'cursor-pointer');
                    // Update icon
                    var iconSpan = addBtn.querySelector('span:first-child');
                    if (iconSpan) {
                        iconSpan.classList.remove('bg-green-100', 'text-green-600');
                        iconSpan.classList.add('bg-gray-100', 'text-gray-500');
                        var icon = iconSpan.querySelector('i');
                        if (icon) {
                            icon.classList.remove('fa-check');
                            icon.classList.add('fa-plus');
                        }
                    }
                    // Update text
                    var textSpan = addBtn.querySelector('span:last-child');
                    if (textSpan) {
                        textSpan.classList.remove('text-green-700');
                        textSpan.classList.add('text-gray-800');
                        textSpan.textContent = textSpan.textContent.replace(' (added)', '');
                    }
                }
            }, 200);
        }

        // Toggle section collapse/expand
        function toggleSection(btn) {
            var section = btn.closest('.section-item');
            if (section) {
                section.classList.toggle('collapsed');
            }
        }

        // Remove section
        function removeSection(btn) {
            var section = btn.closest('.section-item');
            if (section) {
                section.style.opacity = '0.5';
                section.style.transition = 'opacity 0.2s';
                setTimeout(function() {
                    section.remove();
                    checkEmptyStates();
                }, 200);
            }
        }

        // Check empty states
        function checkEmptyStates() {
            document.querySelectorAll('.container-builder').forEach(function(container) {
                var list = container.querySelector('.sections-list');
                var emptyState = container.querySelector('[id^="empty-state-"]');
                if (list && emptyState) {
                    if (list.children.length === 0) {
                        emptyState.classList.remove('hidden');
                    } else {
                        emptyState.classList.add('hidden');
                    }
                }
            });
        }

        // Store for subFields data (avoids JSON in HTML attributes)
        const subFieldsStore = {};

        // Section index tracker
        const sectionIndexes = {};

        function initSectionIndex(fieldName) {
            if (!(fieldName in sectionIndexes)) {
                sectionIndexes[fieldName] = document.querySelectorAll('#container-' + fieldName + ' .section-item').length;
            }
            return sectionIndexes[fieldName]++;
        }

        // Layout icon/color maps
        const layoutIcons = @json($layoutIcons);
        const layoutColors = @json($layoutColors);

        // Escape HTML
        function escHtml(str) {
            var div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        function handleAddSection(btn) {
            var fieldName = btn.dataset.container;
            var layoutName = btn.dataset.layout;
            var layoutLabel = btn.dataset.label;
            var fields = JSON.parse(btn.dataset.fields || '[]');
            addSection(fieldName, layoutName, layoutLabel, fields);
            toggleAddMenu(fieldName);
        }

        function handleAddRepeaterItem(btn) {
            var repeaterId = btn.dataset.repeater;
            var containerField = btn.dataset.container;
            var secIdx = parseInt(btn.dataset.secIdx);
            var fName = btn.dataset.fname;
            // Store subFields from PHP data attribute for future use
            if (!subFieldsStore[repeaterId] && btn.dataset.subfields) {
                subFieldsStore[repeaterId] = JSON.parse(btn.dataset.subfields || '[]');
            }
            addRepeaterItem(repeaterId, containerField, secIdx, fName);
        }

        function addSection(fieldName, layoutName, layoutLabel, fields) {
            const idx = initSectionIndex(fieldName);
            const list = document.querySelector('#container-' + fieldName + ' .sections-list');

            var emptyState = document.getElementById('empty-state-' + fieldName);
            if (emptyState) emptyState.classList.add('hidden');

            const icon = layoutIcons[layoutName] || 'fa-puzzle-piece';
            const colorClass = layoutColors[layoutName] || 'bg-gray-100 text-gray-700 border-gray-200';

            // Build fields HTML
            let fieldsHtml = '';
            if (fields && fields.length > 0) {
                fields.forEach(function(f) {
                    const fName = f.name;
                    const fType = f.type || 'text';
                    const fLabel = f.label || fName;

                    // Check if this is a repeater (container with mode multiple)
                    if (fType === 'container' && f.mode === 'multiple') {
                        const repeaterId = fieldName + '_' + idx + '_' + fName;
                        const subFields = f.fields || [];
                        fieldsHtml += buildRepeaterHtml(repeaterId, fieldName, idx, fName, fLabel, subFields, []);
                    } else {
                        const inputName = 'meta[' + fieldName + '][' + idx + '][' + fName + ']';
                        fieldsHtml += '<div>' + buildFieldHtml(fName, fType, fLabel, inputName, '', f) + '</div>';
                    }
                });
            }

            const html = '<div class="section-item border border-gray-200 rounded-lg bg-white shadow-sm" data-index="' + idx + '">'
                + '<div class="flex items-center justify-between px-4 py-3 bg-gray-50 rounded-t-lg cursor-move section-handle select-none">'
                + '<div class="flex items-center gap-3">'
                + '<i class="fas fa-grip-vertical text-gray-300"></i>'
                + '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium rounded-full border ' + colorClass + '">'
                + '<i class="fas ' + icon + ' text-[10px]"></i> ' + escHtml(layoutLabel)
                + '</span>'
                + '</div>'
                + '<div class="flex items-center gap-1">'
                + '<button type="button" onclick="toggleSection(this)" class="p-1.5 text-gray-400 hover:text-gray-600 rounded hover:bg-gray-200 transition-colors" title="Collapse/Expand">'
                + '<i class="fas fa-chevron-up text-xs transition-transform"></i>'
                + '</button>'
                + '<button type="button" onclick="removeSection(this)" class="p-1.5 text-gray-400 hover:text-red-600 rounded hover:bg-red-50 transition-colors" title="Remove Section">'
                + '<i class="fas fa-trash-can text-xs"></i>'
                + '</button>'
                + '</div>'
                + '</div>'
                + '<input type="hidden" name="meta[' + fieldName + '][' + idx + '][_layout]" value="' + escHtml(layoutName) + '" />'
                + '<div class="section-fields px-4 py-4 space-y-3 border-t border-gray-100">'
                + fieldsHtml
                + '</div>'
                + '</div>';

            list.insertAdjacentHTML('beforeend', html);

            var newItem = list.lastElementChild;
            if (newItem) {
                newItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        // Build a single field HTML
        function buildFieldHtml(fName, fType, fLabel, inputName, value, fieldDef) {
            value = value || '';
            let inputHtml = '';
            const esc = escHtml;
            const lbl = esc(fLabel);
            const nm = esc(inputName);

            if (['text', 'url', 'email', 'color', 'slug'].includes(fType)) {
                inputHtml = '<input type="' + (fType === 'slug' ? 'text' : fType) + '" name="' + nm + '" value="' + esc(value) + '" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="' + lbl + '" />';
            } else if (['textarea', 'wysiwyg'].includes(fType)) {
                inputHtml = '<textarea name="' + nm + '" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="' + lbl + '">' + esc(value) + '</textarea>';
            } else if (fType === 'toggle') {
                inputHtml = '<label class="relative inline-flex items-center cursor-pointer"><input type="hidden" name="' + nm + '" value="0"><input type="checkbox" name="' + nm + '" value="1" class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"><span class="ml-2 text-sm text-gray-600">' + lbl + '</span></label>';
            } else if (fType === 'image') {
                inputHtml = '<input type="text" name="' + nm + '" value="' + esc(value) + '" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="https://example.com/image.jpg" />';
            } else if (fType === 'select') {
                const opts = fieldDef && fieldDef.config && fieldDef.config.options ? fieldDef.config.options : {};
                let optHtml = '<option value="">-- Select --</option>';
                for (const [v, l] of Object.entries(opts)) {
                    optHtml += '<option value="' + esc(v) + '">' + esc(l) + '</option>';
                }
                inputHtml = '<select name="' + nm + '" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">' + optHtml + '</select>';
            } else if (['number', 'integer', 'float'].includes(fType)) {
                inputHtml = '<input type="number" name="' + nm + '" value="' + esc(value) + '" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" />';
            } else if (fType === 'assets') {
                inputHtml = '<input type="text" name="' + nm + '" value="' + esc(value) + '" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="File URLs" />';
            } else {
                inputHtml = '<input type="text" name="' + nm + '" value="' + esc(value) + '" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" />';
            }

            if (fType === 'toggle') {
                return inputHtml;
            }
            return '<label class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1.5">' + lbl + '</label>' + inputHtml;
        }

        // Build repeater HTML
        function buildRepeaterHtml(repeaterId, containerField, secIdx, fName, fLabel, subFields, items) {
            const esc = escHtml;
            // Store subFields in JS object (not in HTML attribute)
            subFieldsStore[repeaterId] = subFields;

            let html = '<div class="repeater-wrapper border border-gray-200 rounded-lg bg-gray-50 p-3" id="repeater-' + esc(repeaterId) + '">';
            html += '<div class="flex items-center mb-3">';
            html += '<label class="text-xs font-semibold text-gray-600 uppercase tracking-wider"><i class="fas fa-list mr-1"></i> ' + esc(fLabel) + '</label>';
            html += '</div>';
            html += '<div class="repeater-items space-y-2" id="repeater-items-' + esc(repeaterId) + '">';

            items.forEach(function(item, itemIdx) {
                html += buildRepeaterItemHtml(repeaterId, containerField, secIdx, fName, subFields, itemIdx, item);
            });

            html += '</div>';

            if (items.length === 0) {
                html += '<div class="repeater-empty text-center py-4 text-gray-400 text-xs" id="repeater-empty-' + esc(repeaterId) + '"><i class="fas fa-inbox mb-1 block text-lg opacity-30"></i>No items yet. Click "Add" below.</div>';
            }

            html += '<div class="mt-3 text-right">';
            html += '<button type="button" onclick="addRepeaterItem(\'' + esc(repeaterId) + '\', \'' + esc(containerField) + '\', ' + secIdx + ', \'' + esc(fName) + '\')" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-blue-600 bg-blue-50 rounded-md hover:bg-blue-100 transition-colors border border-blue-200"><i class="fas fa-plus text-[10px]"></i> Add ' + esc(fLabel.replace(/s$/, '')) + '</button>';
            html += '</div>';

            html += '</div>';
            return html;
        }

        // Build a single repeater item
        function buildRepeaterItemHtml(repeaterId, containerField, secIdx, fName, subFields, itemIdx, item) {
            const esc = escHtml;
            let html = '<div class="repeater-item bg-white border border-gray-200 rounded-md p-3 space-y-3" data-index="' + itemIdx + '">';
            html += '<div class="flex items-center justify-between"><span class="text-xs text-gray-400 font-medium">#' + (itemIdx + 1) + '</span>';
            html += '<button type="button" onclick="this.closest(\'.repeater-item\').remove()" class="text-gray-300 hover:text-red-500 transition-colors"><i class="fas fa-times text-xs"></i></button></div>';

            subFields.forEach(function(sf) {
                const sfName = sf.name;
                const sfType = sf.type || 'text';
                const sfLabel = sf.label || sfName;
                const sfValue = item[sfName] || sf.default_value || '';
                const sfFieldName = 'meta[' + containerField + '][' + secIdx + '][' + fName + '][' + itemIdx + '][' + sfName + ']';
                html += '<div>' + buildFieldHtml(sfName, sfType, sfLabel, sfFieldName, sfValue, sf) + '</div>';
            });

            html += '</div>';
            return html;
        }

        // Track repeater item indexes
        function getRepeaterItemCount(repeaterId) {
            var container = document.getElementById('repeater-items-' + repeaterId);
            return container ? container.children.length : 0;
        }

        // Add a repeater item
        function addRepeaterItem(repeaterId, containerField, secIdx, fName) {
            var subFields = subFieldsStore[repeaterId] || [];
            var container = document.getElementById('repeater-items-' + repeaterId);
            var emptyState = document.getElementById('repeater-empty-' + repeaterId);
            if (emptyState) emptyState.remove();

            var itemIdx = getRepeaterItemCount(repeaterId);
            var html = buildRepeaterItemHtml(repeaterId, containerField, secIdx, fName, subFields, itemIdx, {});
            container.insertAdjacentHTML('beforeend', html);

            // Scroll to new item
            var newItem = container.lastElementChild;
            if (newItem) {
                newItem.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        // Add a repeater item for server-rendered multiple containers (clones last item or empty template)
        function addRepeaterItemFromServer(fieldName) {
            var container = document.getElementById('repeater-items-' + fieldName);
            var emptyState = document.getElementById('repeater-empty-' + fieldName);
            if (!container) return;

            if (emptyState) emptyState.classList.add('hidden');

            var lastItem = container.lastElementChild;
            var newItem;
            if (lastItem) {
                newItem = lastItem.cloneNode(true);
                // Update all name attributes with new index
                var itemIdx = container.children.length;
                newItem.querySelectorAll('[name]').forEach(function(input) {
                    input.name = input.name.replace(/\[(\d+)\]/, function(match, p1) {
                        return '[' + itemIdx + ']';
                    });
                    input.value = input.type === 'checkbox' || input.type === 'radio' ? input.checked : '';
                    if (input.tagName === 'TEXTAREA') input.value = '';
                });
                newItem.querySelectorAll('[data-index]').forEach(function(el) {
                    el.dataset.index = itemIdx;
                });
                newItem.querySelectorAll('.text-xs.text-gray-400.font-medium').forEach(function(el) {
                    el.textContent = '#' + (itemIdx + 1);
                });
            } else {
                // Fallback: reload page to add an empty item
                var url = new URL(window.location.href);
                url.searchParams.append('add_repeater_item[' + fieldName + ']', '1');
                window.location.href = url.toString();
                return;
            }

            container.appendChild(newItem);
            newItem.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    </script>
</x-layouts::app>