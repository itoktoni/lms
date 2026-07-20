# Alur Implementasi ACF Container Engine

## 1. Prinsip Arsitektur Inti
Engine ACF Container menggantikan konsep Tradisional Group, Repeater, dan Flexible Content dengan model Container terpadu yang memiliki tiga mode:
- **single**: Setara dengan Group (satu kumpulan field)
- **multiple**: Setara dengan Repeater (kumpulan field yang bisa diulang)
- **flexible**: Setara dengan Flexible Content (beberapa jenis blok berbeda)

Sistem hanya mengenali dua objek dasar:
- Field: Input data individu (teks, gambar, angka, dll)
- Container: Field komposit yang dapat berisi field anak

## 2. Struktur Database
Tabel custom_fields telah diperluas dengan field spesifik container:
- `mode`: enum('single', 'multiple', 'flexible') - menentukan perilaku container
- `min`: integer - jumlah minimum item (untuk multiple/flexible)
- `max`: integer - jumlah maksimum item (untuk multiple/flexible)
- `collapsed`: boolean - apakah container mulai dalam keadaan terlipat
- `sortable`: boolean - memungkinkan pengurutan drag & drop
- `cloneable`: boolean - memungkinkan duplikasi item container
- `layouts`: json - array definisi layout untuk mode flexible
- `parent_id`: integer - kunci asing untuk mendukung nesting tak terbatas

Hierarki ditentukan melalui hubungan parent_id, memungkinkan kedalaman nesting tanpa batas.

## 3. Hubungan Model
Model CustomField mendefinisikan hubungan penting:
- `parent()`: Hubungan BelongsTo ke container induk
- `children()`: Hubungan HasMany ke field anak
- `isContainerType()`: Menentukan apakah field adalah container (memiliki mode)
- `getLayouts()`: Mengambil definisi layout untuk container flexible
- `getLayoutFields($layoutName)`: Mengembalikan field untuk layout tertentu
- `getContainerFieldsForContentType()`: Mengambil field container tingkat atas untuk tipe konten

## 4. Alur Rendering Field
Komponen field-renderer.blade.php secara dinamis merender berbagai jenis container:

### Mode Single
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
Ditampilkan sebagai bagian yang bisa dikembangkan/terlipat yang berisi semua field anak.

### Mode Multiple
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
                Tambah {{ $field->label }}
            </button>
        </div>
    </div>
@endif
```
Ditampilkan sebagai daftar item dengan fungsi tambah/hapus.

### Mode Flexible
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
                    <option value="">-- Pilih Layout --</option>
                    @foreach($field->layouts as $layout)
                        <option value="{{ $layout['name'] }}">{{ $layout['label'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
@endif
```
Menampilkan pemilih layout yang mengubah field anak yang ditampilkan berdasarkan layout yang dipilih.

## 5. Penyimpanan dan Pengambilan Data
- Field disimpan sebagai JSON di tabel content_meta
- Struktur bersarang dipertahankan dalam format JSON
- Model CustomField menyediakan metode seperti getLayoutFields() untuk mengambil field anak yang benar untuk container bersarang
- ContentEntry::getAllMeta() menangani pengambilan rekursif data container

## 6. Alur Implementasi
1. **Pembuatan Blueprint**: Admin definisikan struktur container dengan mode, batas min/max, dan layout
2. **Tree Container**: Sistem membangun struktur pohon dari container dan field
3. **Form Dinamis**: UI frontend ditampilkan sesuai jenis container
4. **Validasi**: Struktur JSON bersarang divalidasi terhadap definisi field
5. **Simpan JSON**: Struktur lengkap diserialisasi dan disimpan sebagai JSON di database
6. **Blade Renderer**: JSON di-deserialisasi dan ditampilkan di template frontend menggunakan pendekatan komponen yang sama

## 7. Contoh Bersarang
Field harga bisa diimplementasikan sebagai:
```
Harga (container, mode=multiple)
├── Nama Paket (teks)
├── Harga (angka)
└── Fitur (container, mode=multiple)
    ├── Judul (teks)
    └── Deskripsi (textarea)
```

Ini menciptakan struktur JSON:
```json
{
  "plans": [
    {
      "name": "Basic",
      "price": 100000,
      "features": [
        {
          "title": "Pengguna Tanpa Batas",
          "description": "Tidak ada batasan"
        }
      ]
    }
  ]
}
```

## 8. Manfaat
- Arsitektur terpadu mengurangi kompleksitas
- Kedalaman nesting tak terbatas dengan API konsisten
- Satu jenis field (container) menggantikan tiga konsep berbeda
- Pola rendering konsisten di semua jenis container
- Mudah diperluas dengan jenis field baru
- Kompatibilitas mundur dipertahankan melalui strategi migrasi