<!-- Quick Start Guide -->
# Quick Start: Vue + Laravel Setup

## 🚀 Fast Setup (5 minutes)

### Step 1: Copy Files to Your Laravel Project

```bash
# Copy the address selector files
cp -r ph-json/ YOUR_LARAVEL_PROJECT/storage/

# Option A: For Laravel Mix (recommended)
cp PhAddressSelector.vue YOUR_LARAVEL_PROJECT/resources/js/components/
cp services/ YOUR_LARAVEL_PROJECT/resources/js/

# Option B: For standalone use
cp VueApp.html YOUR_LARAVEL_PROJECT/public/
```

### Step 2: Create the Controller

```bash
cd YOUR_LARAVEL_PROJECT
php artisan make:controller AddressController
```

Copy the contents of `Laravel_AddressController.php` into `app/Http/Controllers/AddressController.php`

### Step 3: Add Routes

Add this to `routes/api.php`:

```php
use App\Http\Controllers\AddressController;

Route::prefix('address')->group(function () {
    Route::get('regions', [AddressController::class, 'getRegions']);
    Route::get('provinces', [AddressController::class, 'getProvinces']);
    Route::get('cities', [AddressController::class, 'getCities']);
    Route::get('barangays', [AddressController::class, 'getBarangays']);
    Route::get('full-address', [AddressController::class, 'getFullAddress']);
});
```

### Step 4: Register Vue Component

In `resources/js/app.js`:

```javascript
import Vue from 'vue'
import PhAddressSelector from './components/PhAddressSelector.vue'

Vue.component('PhAddressSelector', PhAddressSelector)
```

### Step 5: Use in Your Blade Template

```blade
<div id="app">
    <ph-address-selector></ph-address-selector>
</div>

@vueScript
```

### Step 6: Compile

```bash
npm run dev
# or for production
npm run prod
```

---

## ✅ Verification

Test the API:

```bash
# Test regions endpoint
curl http://localhost:8000/api/address/regions

# Test provinces endpoint
curl "http://localhost:8000/api/address/provinces?region_code=0101"
```

If you see JSON data, everything is working! 🎉

---

## 📋 What Each File Does

| File | Purpose |
|------|---------|
| `PhAddressSelector.vue` | Vue component (for webpack/build tools) |
| `VueApp.html` | Standalone HTML (no build tools needed) |
| `services/AddressService.js` | API call handler |
| `Laravel_AddressController.php` | Backend logic |
| `Laravel_routes_api.php` | API routes |
| `Laravel_StoreAddressRequest.php` | Form validation |
| `Laravel_Blade_Example.blade.php` | Complete form example |

---

## 🔧 Troubleshooting

### API returns 404
- Check that `routes/api.php` has the routes added
- Verify controller file is in correct location
- Check that JSON files are in `storage/ph-json/`

### Component not showing
- Run `npm run dev` to compile Vue
- Check that component is registered in `app.js`
- Verify the div with id="app" exists in your blade template

### CORS errors
Add to `app/Http/Middleware/HandleCors.php` or install a CORS package

### No data in dropdowns
- Check browser Developer Tools → Network tab for failed requests
- Verify API URL in AddressService.js matches your Laravel app URL
- Check Laravel logs for errors

---

## 📚 Additional Resources

- [Vue.js Documentation](https://v2.vuejs.org/)
- [Laravel Documentation](https://laravel.com/docs)
- [PSA PSGC Data](https://www.psa.gov.ph/classification/psgc)

---

## 💡 Tips

1. **Caching**: Add Laravel caching to improve performance
   ```php
   $data = Cache::remember('regions', now()->addDays(7), function () {
       return $this->loadJson('region');
   });
   ```

2. **Pagination**: Add pagination for large datasets
   ```php
   return response()->json(['data' => array_slice($sorted, 0, 100)]);
   ```

3. **Search**: Add search functionality in the component
   ```javascript
   filteredRegions() {
       return this.regions.filter(r => 
           r.region_name.toLowerCase().includes(this.searchQuery.toLowerCase())
       )
   }
   ```

---

**You're all set! Start building with Vue + Laravel! 🚀**
