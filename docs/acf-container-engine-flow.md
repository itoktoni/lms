# ACF Container Engine Implementation Flow

## 1. Core Architecture Principles
The ACF Container Engine replaces traditional Group, Repeater, and Flexible Content concepts with a unified Container model that has three modes:
- **single**: Equivalent to Group (one collection of fields)
- **multiple**: Equivalent to Repeater (repeated collection of fields)
- **flexible**: Equivalent to Flexible Content (multiple different block types)

The system only recognizes two fundamental objects:
- Field: Individual data input (text, image, number, etc.)
- Container: Composite field that can contain child fields

## 2. Database Structure
The custom_fields table has been extended with container-specific fields:
- `mode`: enum('single', 'multiple', 'flexible') - determines container behavior
- `min`: integer - minimum number of items (for multiple/flexible)
- `max`: integer - maximum number of items (for multiple/flexible)
- `collapsed`: boolean - whether container starts collapsed in UI
- `sortable`: boolean - allows drag & drop reordering
- `cloneable`: boolean - allows duplication of container items
- `layouts`: json - array of layout definitions for flexible mode
- `parent_id`: integer - foreign key to support nested containers

The hierarchy is established through the parent_id relationship, allowing unlimited nesting depth.

## 3. Model Relationships
The CustomField model defines key relationships:
- `parent()`: BelongsTo relation to parent container
- `children()`: HasMany relation to child fields
- `isContainerType()`: Determines if field is a container (has mode set)
- `getLayouts()`: Retrieves layout definitions for flexible containers
- `getLayoutFields($layoutName)`: Returns fields for a specific layout
- `getContainerFieldsForContentType()`: Fetches top-level container fields for a content type

## 4. Field Rendering Workflow
The field-renderer.blade.php component dynamically renders different container types:

### Single Mode
```blade
@if($field->mode === 'single')
    <div class="mb-6 p-4 border rounded">
        <h3 class="font-medium mb-3">{{ $field->label }}</h3>
        @foreach($field->children as $child)
            @include('components.cms.field-renderer', ['field' => $child, 'value' => $value[$child->name] ?? null])
        @endforeach
    </div>
@endif
```
Renders as a collapsible section containing all child fields.

### Multiple Mode
```blade
@if($field->mode === 'multiple')
    <div class="mb-6">
        <label class="block text-sm font-medium mb-2">{{ $field->label }}</label>
        <div class="space-y-4" id="repeater-{{ $field->name }}">
            @foreach($value as $itemIndex => $item)
                <div class="border rounded p-4 mb-4 relative">
                    <button type="button" class="absolute right-2 top-2 text-red-500 hover:text-red-700">×</button>
                    @foreach($field->children as $child)
                        @include('components.cms.field-renderer', ['field' => $child, 'value' => $item[$child->name] ?? null])
                    @endforeach
                </div>
            @endforeach
            <button type="button" class="btn-primary" onclick="addRepeaterItem('{{ $field->name }}', '{{ json_encode($field->children->toArray()) }}')">
                Add {{ $field->label }}
            </button>
        </div>
    </div>
@endif
```
Renders as a list of items with add/remove functionality.

### Flexible Mode
```blade
@if($field->mode === 'flexible')
    <div class="mb-6">
        <label class="block text-sm font-medium mb-2">{{ $field->label }}</label>
        <div class="space-y-4" id="flexible-{{ $field->name }}">
            @foreach($value as $item)
                <div class="border rounded p-4 mb-4 relative">
                    <button type="button" class="absolute right-2 top-2 text-red-500 hover:text-red-700">×</button>
                    <select class="mb-4" onchange="changeFlexibleLayout(this, '{{ $field->name }}')">
                        @foreach($field->layouts as $layout)
                            <option value="{{ $layout['name'] }}" {{ $item['layout'] === $layout['name'] ? 'selected' : '' }}>
                                {{ $layout['label'] }}
                            </option>
                        @endforeach
                    </select>
                    @if(!empty($item['layout']))
                        @foreach($field->getLayoutFields($item['layout']) as $child)
                            @include('components.cms.field-renderer', ['field' => $child, 'value' => $item[$child->name] ?? null])
                        @endforeach
                    @endif
                </div>
            @endforeach
            <div class="mt-4">
                <select onchange="addFlexibleLayout(this, '{{ $field->name }}')">
                    <option value="">-- Add Layout --</option>
                    @foreach($field->layouts as $layout)
                        <option value="{{ $layout['name'] }}">{{ $layout['label'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
@endif
```
Renders a layout selector that changes displayed child fields based on selected layout.

## 5. Data Storage and Retrieval
- Fields are stored as JSON in the content_meta table
- Nested structure is preserved in JSON format
- CustomField model provides methods like getLayoutFields() to retrieve the correct child fields for nested containers
- ContentEntry::getAllMeta() handles recursive retrieval of container data

## 6. Implementation Workflow
1. **Blueprint Creation**: Admin defines container structure with mode, min/max limits, and layouts
2. **Container Tree**: System builds a tree structure of containers and fields
3. **Dynamic Form**: Frontend renders appropriate UI for each container type
4. **Validation**: Nested JSON structure is validated against field definitions
5. **Save JSON**: Complete structure is serialized and stored as JSON in database
6. **Blade Renderer**: JSON is deserialized and rendered on front-end templates using the same component-based approach

## 7. Nested Examples
A pricing field could be implemented as:
```
Pricing (container, mode=multiple)
├── Plan Name (text)
├── Price (number)
└── Features (container, mode=multiple)
    ├── Title (text)
    └── Description (textarea)
```

This creates a JSON structure:
```json
{
  "plans": [
    {
      "name": "Basic",
      "price": 100000,
      "features": [
        {
          "title": "Unlimited Users",
          "description": "No limit"
        }
      ]
    }
  ]
}
```

## 8. Benefits
- Unified architecture reduces complexity
- Unlimited nesting depth with consistent API
- Single field type (container) replaces three different concepts
- Consistent rendering pattern across all container types
- Easy to extend with new field types
- Backward compatibility maintained through migration strategy