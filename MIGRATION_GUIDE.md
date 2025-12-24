# Panduan Migrasi: React ke Laravel Herd

Dokumen ini menjelaskan konversi proyek SI-UMKM Pintar dari React TypeScript menjadi Laravel PHP.

## Perubahan Struktural

### 1. Frontend Architecture

**Dari:**
```
React Components (TSX) + TypeScript Interfaces
↓
Recharts untuk charts
↓
Font Awesome via CDN
```

**Menjadi:**
```
Blade Templates (PHP) + Tailwind CSS
↓
Tabel HTML standar
↓
Font Awesome 6.4.0 dari CDN
```

### 2. State Management

**Dari:**
```typescript
// React State
const [cart, setCart] = useState([]);
const [paymentMethod, setPaymentMethod] = useState('tunai');
```

**Menjadi:**
```php
// Server-side dengan form submission
<form action="{{ route('pos.process') }}" method="POST">
    <input type="hidden" name="items" id="itemsInput">
</form>
```

Catatan: POS masih menggunakan JavaScript vanilla untuk interaktivitas real-time karena kompleksitasnya.

### 3. Data Flow

**Dari:**
```
Mock Data (constants.tsx) → React Components → State Management
```

**Menjadi:**
```
Database → Eloquent Models → Controllers → Blade Views
```

## Mapping Komponen React ke Blade Templates

| React Component | Blade Template | Controller |
|---|---|---|
| `<Dashboard />` | `dashboard/index.blade.php` | `DashboardController` |
| `<POS />` | `pos/index.blade.php` | `POSController` |
| `<Sidebar />` | `layout.blade.php` (navbar) | - |
| Inventory page | `inventory/index.blade.php` | `InventoryController` |
| Customers page | `customers/index.blade.php` | `CustomerController` |
| Finance page | `finance/index.blade.php` | `FinanceController` |
| Logs page | `logs/index.blade.php` | `LogController` |

## Konversi TypeScript ke PHP

### Types → Models

**TypeScript:**
```typescript
export interface Produk {
  id_produk: number;
  nama_produk: string;
  harga: number;
  stok: number;
}
```

**PHP Eloquent Model:**
```php
class Produk extends Model {
    protected $primaryKey = 'id_produk';
    protected $fillable = ['nama_produk', 'harga', 'stok'];
}
```

### Service → Service Class

**TypeScript Gemini Service:**
```typescript
export const getFinancialAdvice = async (history: LaporanKeuangan[])
```

**PHP Service:**
```php
class GeminiService {
    public function getFinancialAdvice(array $financialData): string
}
```

## Database Configuration

### Tabel Mapping

Original design tetap digunakan dengan penyesuaian untuk Laravel conventions:

```
produk → id_produk (primary key)
pelanggan → id_pelanggan (primary key)
pengguna → users tabel dengan id_user
transaksi → id_transaksi (primary key)
detail_transaksi → composite key (id_transaksi, id_produk)
pembayaran → id_pembayaran (primary key)
laporan_keuangan → id_laporan (primary key)
log_aktivitas → id_log (primary key)
```

## Fitur-fitur yang Dikonversi

### 1. Real-time Search Products (POS)
```javascript
// Dari React onChange
document.getElementById('searchProducts').addEventListener('input', (e) => {
    const query = e.target.value.toLowerCase();
    document.querySelectorAll('.product-card').forEach(card => {
        const name = card.dataset.name.toLowerCase();
        card.style.display = name.includes(query) ? '' : 'none';
    });
});
```

### 2. Shopping Cart Logic
```javascript
const cart = {};

function addToCart(id, name, price) {
    if (cart[id]) {
        cart[id].qty += 1;
    } else {
        cart[id] = { id, name, price, qty: 1 };
    }
    updateCart();
}
```

### 3. Payment Calculation
```javascript
function updateCart() {
    const subtotal = items.reduce((sum, item) => sum + (item.price * item.qty), 0);
    const tax = subtotal * 0.11;
    const total = subtotal + tax;
    // Update DOM...
}
```

### 4. Form Submission
```html
<form id="transactionForm" action="{{ route('pos.process') }}" method="POST">
    @csrf
    <input type="hidden" name="items" value="">
    <input type="hidden" name="metode_pembayaran" value="">
    <input type="hidden" name="jumlah_bayar" value="">
</form>
```

## Authentication

**Catatan:** Versi saat ini tidak memiliki middleware authentication. Untuk production, tambahkan:

```bash
php artisan make:auth
```

Kemudian wrap routes dengan middleware:

```php
Route::middleware('auth')->group(function () {
    // Semua routes aplikasi
});
```

## Styling Approach

**Dari:** Tailwind + CSS-in-JS
**Menjadi:** Tailwind langsung di Blade dengan CDN

File styling tetap menggunakan class Tailwind yang sama untuk konsistensi visual.

## Icon System

**Dari:** lucide-react
**Menjadi:** Font Awesome 6.4.0

```html
<!-- React -->
<LayoutDashboard size={20} />

<!-- Blade -->
<i class="fas fa-home"></i>
```

## API Integration (Gemini)

### Sebelumnya:
```typescript
const response = await ai.models.generateContent({
    model: 'gemini-3-flash-preview',
    contents: prompt,
});
```

### Sekarang:
```php
$response = Http::post($this->apiUrl . '?key=' . $this->apiKey, [
    'contents' => [['parts' => [['text' => $prompt]]]],
    'systemInstruction' => [...],
]);
```

## Development Workflow

1. **Local Development:**
   ```bash
   php artisan serve
   ```
   Akses: http://localhost:8000

2. **Database Changes:**
   ```bash
   php artisan make:migration name_of_migration
   php artisan migrate
   ```

3. **Add New Feature:**
   ```bash
   php artisan make:controller FeatureController
   php artisan make:model Feature
   # Edit routes, create views
   ```

## Performa Considerations

### vs React Version:
- ✅ Server-side rendering lebih cepat
- ✅ Tidak perlu build step
- ✅ Lebih ringan untuk mobile networks
- ⚠️ Full page reload untuk navigasi (bisa ditambah AJAX)
- ⚠️ POS memerlukan JavaScript untuk interaktivitas

### Optimizations:
```php
// Eager loading
$laporan->load('transaksi.details.produk');

// Pagination
$products = Produk::paginate(15);

// Caching
Cache::rememberForever('products', function () {
    return Produk::all();
});
```

## Testing

### Unit Test Model:
```bash
php artisan make:test Models/ProdukTest
```

### Feature Test Controller:
```bash
php artisan make:test Feature/POSTest
```

## Deployment untuk Production

1. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

2. **Database:**
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   ```

3. **Optimizations:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

4. **Security:**
   - Set `APP_DEBUG=false`
   - Set `APP_ENV=production`
   - Gunakan HTTPS
   - Protect `.env` file

## Troubleshooting Migration

### Issue: "Model not found"
Solusi: Pastikan primary key sesuai dengan migration
```php
$table->id('id_produk'); // Jangan $table->id();
```

### Issue: "Table doesn't exist"
Solusi: 
```bash
php artisan migrate:fresh --seed
```

### Issue: Blade tidak render
Solusi: Pastikan return statement di Controller:
```php
return view('dashboard.index', ['data' => $data]);
```

## Fitur Tambahan untuk Laravel

### Real-time Notifications (Broadcast)
```php
// App/Events/TransactionCreated.php
event(new TransactionCreated($transaksi));
```

### Job Queue untuk Heavy Operations
```php
// Database seeder dalam queue
dispatch(new SeedLargeData());
```

### API Endpoints (untuk mobile app)
```php
Route::api('/products', 'ProductController@index');
```

## Kesimpulan

Migrasi dari React ke Laravel Herd menghasilkan:
- ✅ Kode backend yang lebih terstruktur
- ✅ Database integration yang native
- ✅ Maintenance yang lebih mudah
- ✅ Performance yang kompetitif
- ⚠️ Memerlukan learning curve untuk framework baru

Aplikasi tetap mempertahankan fungsionalitas dan UX yang sama dengan arsitektur yang lebih scalable.
