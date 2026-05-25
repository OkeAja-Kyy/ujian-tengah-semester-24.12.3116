# TODO - CRUD Categories & Partners lengkap

## Categories (Bobot 25%)
- [ ] Update migration `create_categories_table` agar kolom min: `id`, `name`, `logo_url`, `created_at`, `updated_at`.
- [ ] Tambahkan soft marker tidak digunakan (delete hard mengikuti pola existing).
- [ ] Update model `Category`:
  - [ ] fillable: `name`, `logo_url`, (opsional) `slug`.
- [ ] Update controller `App\Http\Controllers\Admin\CategoryController`:
  - [ ] Read (index) pakai search `where('name','LIKE',...)`.
  - [ ] Store: validasi `name` & `logo_url`.
  - [ ] Update: validasi `name` & `logo_url`.
  - [ ] Destroy: `$category->delete()`.
- [ ] Update routes `routes/web.php`: tambah `Route::resource('categories', CategoryController::class)` di group admin.
- [ ] Buat views CRUD lengkap:
  - [ ] `resources/views/admin/categories/index.blade.php` (tabel read + form search + aksi edit/delete)
  - [ ] `resources/views/admin/categories/create.blade.php` (form create)
  - [ ] `resources/views/admin/categories/edit.blade.php` (form update/edit)

## Partners (Bobot 25%)
- [ ] Lengkapi CRUD Partners:
  - [ ] index: tambah form search
  - [ ] create: sudah ada
  - [ ] edit: belum ada
  - [ ] destroy: belum ada
  - [ ] update: belum ada

## Fitur Filter & Pencarian (Bobot 25%)
- [ ] Modifikasi controller partner + kategori untuk pakai query LIKE pada input search.

## Render Tampilan Publik (Bobot 25%)
- [ ] Ambil data partners di `WelcomeController`.
- [ ] Render grid/list partners di halaman publik.

