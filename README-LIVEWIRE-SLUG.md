# Laravel Livewire - Slug Otomatis dari Title

## 📋 Deskripsi
Implementasi slug otomatis yang dibuat dari title menggunakan Laravel Livewire dengan real-time update.

## 📁 File yang Dibuat

1. **PostForm.php** - Livewire Component
2. **post-form.blade.php** - Blade View untuk form
3. **create_posts_table.php** - Migration file
4. **Post.php** - Model Eloquent

## 🚀 Cara Implementasi

### 1. Setup File

#### a. Pindahkan Livewire Component
```bash
# Pindahkan PostForm.php ke:
app/Http/Livewire/PostForm.php
```

#### b. Pindahkan Blade View
```bash
# Pindahkan post-form.blade.php ke:
resources/views/livewire/post-form.blade.php
```

#### c. Pindahkan Migration
```bash
# Pindahkan create_posts_table.php ke:
database/migrations/2024_01_01_000000_create_posts_table.php
# (Sesuaikan tanggal dengan format: YYYY_MM_DD_HHMMSS)
```

#### d. Pindahkan Model
```bash
# Pindahkan Post.php ke:
app/Models/Post.php
```

### 2. Jalankan Migration
```bash
php artisan migrate
```

### 3. Tambahkan Route
Buka `routes/web.php` dan tambahkan:
```php
use App\Http\Livewire\PostForm;

Route::get('/posts/create', PostForm::class);
```

### 4. Gunakan di Blade Template
Atau gunakan sebagai component di blade lain:
```blade
<livewire:post-form />
```

## 🎯 Cara Kerja

### Fitur Utama:
1. **Real-time Slug Generation**: Saat user mengetik title, slug otomatis dibuat
2. **Editable Slug**: User masih bisa mengedit slug jika diperlukan
3. **Validation**: Validasi untuk memastikan data yang benar
4. **Flash Message**: Notifikasi sukses setelah menyimpan

### Method Penting:

#### `updatedTitle($value)`
```php
public function updatedTitle($value)
{
    $this->slug = Str::slug($value);
}
```
- Method ini otomatis dipanggil saat property `title` berubah
- Menggunakan `Str::slug()` untuk convert title ke slug format
- Contoh: "Belajar Laravel Livewire" → "belajar-laravel-livewire"

#### `save()`
```php
public function save()
{
    $this->validate([...]);
    // Simpan ke database
}
```
- Validasi input
- Simpan data ke database
- Reset form setelah berhasil

## 🎨 Styling
Form menggunakan Tailwind CSS. Pastikan Tailwind sudah terinstall di project Laravel Anda.

## 📝 Contoh Penggunaan

### Variasi 1: Slug Otomatis dengan Timestamp (untuk unique slug)
```php
public function updatedTitle($value)
{
    $this->slug = Str::slug($value) . '-' . time();
}
```

### Variasi 2: Cek Duplicate Slug
```php
public function updatedTitle($value)
{
    $slug = Str::slug($value);
    $count = Post::where('slug', 'like', $slug . '%')->count();
    
    if ($count > 0) {
        $slug = $slug . '-' . ($count + 1);
    }
    
    $this->slug = $slug;
}
```

### Variasi 3: Debounce (delay update)
Di blade view, tambahkan `.debounce`:
```blade
<input 
    type="text" 
    wire:model.debounce.500ms="title"
    ...
>
```

## 🔧 Kustomisasi

### Mengubah Separator Slug
```php
// Default: belajar-laravel-livewire
$this->slug = Str::slug($value);

// Dengan underscore: belajar_laravel_livewire
$this->slug = Str::slug($value, '_');
```

### Limit Panjang Slug
```php
public function updatedTitle($value)
{
    $slug = Str::slug($value);
    $this->slug = Str::limit($slug, 50, '');
}
```

## ⚡ Tips & Best Practices

1. **Gunakan `wire:model.lazy`** untuk performa lebih baik jika tidak perlu real-time:
   ```blade
   <input wire:model.lazy="title" ...>
   ```

2. **Tambahkan Loading State**:
   ```blade
   <div wire:loading wire:target="title">
       Generating slug...
   </div>
   ```

3. **Validasi Unique Slug** di database level:
   ```php
   $table->string('slug')->unique();
   ```

## 🐛 Troubleshooting

### Slug tidak update otomatis?
- Pastikan Livewire sudah terinstall: `composer require livewire/livewire`
- Cek apakah `@livewireScripts` ada di layout

### Error "Class Str not found"?
- Import: `use Illuminate\Support\Str;`

### Slug dengan karakter aneh?
- `Str::slug()` otomatis handle karakter special dan spasi
- Untuk bahasa Indonesia, slug akan tetap work dengan baik

## 📚 Referensi
- [Laravel Livewire Documentation](https://laravel-livewire.com)
- [Laravel Str Helper](https://laravel.com/docs/strings#method-str-slug)
