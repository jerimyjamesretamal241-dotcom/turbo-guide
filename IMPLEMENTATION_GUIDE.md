# Vue & Laravel Implementation Guide

This guide will help you integrate the Philippine Address Selector with Vue.js and Laravel.

## Files Created

1. **PhAddressSelector.vue** - Vue single-file component (for use with webpack/Vue CLI)
2. **services/AddressService.js** - Service to handle API calls
3. **Laravel_AddressController.php** - Laravel backend controller
4. **Laravel_routes_api.php** - API routes configuration
5. **VueApp.html** - Standalone HTML file with inline Vue component

---

## Installation Options

### Option 1: Laravel + Vue CLI/Webpack (Recommended)

#### Prerequisites
- Laravel 8+ installation
- Node.js and npm

#### Steps

1. **Move JSON files to Laravel storage:**
   ```bash
   mkdir -p storage/ph-json
   cp ph-json/*.json storage/ph-json/
   ```

2. **Create the controller:**
   ```bash
   php artisan make:controller AddressController
   ```
   Then copy the contents of `Laravel_AddressController.php` into `app/Http/Controllers/AddressController.php`

3. **Add routes:**
   Add the routes from `Laravel_routes_api.php` to your `routes/api.php` file.

4. **Install Vue component:**
   ```bash
   npm install
   ```

5. **In your Laravel Blade template:**
   ```blade
   <div id="app">
     <ph-address-selector></ph-address-selector>
   </div>

   @vueScript
   ```

6. **In your Vue app entry point (e.g., `resources/js/app.js`):**
   ```javascript
   import Vue from 'vue'
   import PhAddressSelector from './components/PhAddressSelector.vue'

   Vue.component('PhAddressSelector', PhAddressSelector)

   const app = new Vue({
     el: '#app'
   })
   ```

7. **Compile Vue:**
   ```bash
   npm run dev  # development
   npm run prod # production
   ```

---

### Option 2: Standalone HTML with Inline Vue

Use `VueApp.html` for quick implementation without build tools.

1. **Copy JSON files to public directory:**
   ```bash
   cp ph-json/ public/ph-json/
   ```

2. **Create Laravel API routes:**
   Add the routes from `Laravel_routes_api.php` to `routes/api.php`

3. **Create the controller:**
   Copy `Laravel_AddressController.php` to `app/Http/Controllers/AddressController.php`

4. **Open `VueApp.html` in a web browser:**
   Make sure your Laravel app is running on `localhost:8000` (or adjust the API base URL in the Vue component)

---

## API Endpoints

All endpoints return JSON data sorted alphabetically by name.

### Get All Regions
```
GET /api/address/regions
```

Response:
```json
{
  "data": [
    {
      "region_code": "0101",
      "region_name": "Region I (Ilocos Region)"
    },
    ...
  ]
}
```

### Get Provinces by Region
```
GET /api/address/provinces?region_code=0101
```

Response:
```json
{
  "data": [
    {
      "province_code": "0128",
      "province_name": "Ilocos Norte",
      "region_code": "0101"
    },
    ...
  ]
}
```

### Get Cities by Province
```
GET /api/address/cities?province_code=0128
```

Response:
```json
{
  "data": [
    {
      "city_code": "012839",
      "city_name": "Laoag City",
      "province_code": "0128"
    },
    ...
  ]
}
```

### Get Barangays by City
```
GET /api/address/barangays?city_code=012839
```

Response:
```json
{
  "data": [
    {
      "brgy_code": "012839001",
      "brgy_name": "Barangay I",
      "city_code": "012839"
    },
    ...
  ]
}
```

### Get Full Address by Codes
```
GET /api/address/full-address?region_code=0101&province_code=0128&city_code=012839&barangay_code=012839001
```

Response:
```json
{
  "data": {
    "region": {...},
    "province": {...},
    "city": {...},
    "barangay": {...}
  }
}
```

---

## Vue Component Usage

### Basic Usage in a Form

```html
<form @submit="submitForm">
  <ph-address-selector ref="addressSelector"></ph-address-selector>
  <button type="submit" class="btn btn-primary mt-3">Submit</button>
</form>
```

### Access Selected Address

```javascript
methods: {
  submitForm() {
    const address = this.$refs.addressSelector.selectedAddress;
    console.log(address);
    // Sends to your form with hidden inputs
  }
}
```

### Customize Styling

Modify the `<style scoped>` section in the component or override classes:

```css
.address-selector .form-group label {
  font-weight: bold;
  color: #1a73e8;
}
```

---

## Advanced Configuration

### Custom API Base URL

Edit `services/AddressService.js`:
```javascript
const API_BASE_URL = 'https://your-api-domain.com/api/address';
```

### Add Search/Filter Functionality

Extend the Vue component:
```javascript
data() {
  return {
    searchQuery: '',
    ...
  }
},
computed: {
  filteredRegions() {
    return this.regions.filter(r =>
      r.region_name.toLowerCase().includes(this.searchQuery.toLowerCase())
    )
  }
}
```

### Error Handling with Notifications

```javascript
async loadRegions() {
  try {
    // ... loading logic
  } catch (err) {
    this.$notify({
      type: 'error',
      title: 'Error',
      message: 'Failed to load regions'
    });
  }
}
```

---

## Testing

### Test API Endpoints

```bash
# Using curl
curl "http://localhost:8000/api/address/regions"

curl "http://localhost:8000/api/address/provinces?region_code=0101"

curl "http://localhost:8000/api/address/cities?province_code=0128"

curl "http://localhost:8000/api/address/barangays?city_code=012839"
```

### Test Vue Component

Create a test file `tests/unit/PhAddressSelector.spec.js`:

```javascript
import { shallowMount } from '@vue/test-utils'
import PhAddressSelector from '@/components/PhAddressSelector.vue'

describe('PhAddressSelector.vue', () => {
  it('renders properly', () => {
    const wrapper = shallowMount(PhAddressSelector)
    expect(wrapper.find('.address-selector').exists()).toBe(true)
  })

  it('loads regions on mount', async () => {
    const wrapper = shallowMount(PhAddressSelector)
    await wrapper.vm.$nextTick()
    expect(wrapper.vm.regions.length).toBeGreaterThan(0)
  })
})
```

---

## Troubleshooting

### Issue: API returns 404

**Solution:** Ensure:
- Routes are properly configured in `routes/api.php`
- Controller is in `app/Http/Controllers/AddressController.php`
- JSON files are in `storage/ph-json/` directory

### Issue: Vue component not rendering

**Solution:**
- Check if Vue is properly imported in your Vue app
- Verify the component is correctly registered globally or locally
- Check browser console for JavaScript errors

### Issue: CORS errors when calling API

**Solution:** Add CORS middleware to Laravel:
```php
// In app/Http/Kernel.php
protected $middlewareGroups = [
    'api' => [
        'throttle:60,1',
        'bindings',
        \Illuminate\Http\Middleware\HandleCors::class,
    ],
];
```

Or use a CORS package:
```bash
composer require fruitcake/laravel-cors
```

### Issue: Data not loading after selection

**Solution:**
- Check browser DevTools → Network tab for failed requests
- Verify query parameters are being sent correctly
- Check Laravel logs: `tail -f storage/logs/laravel.log`

---

## Migration from jQuery

### Old jQuery Implementation
```javascript
$('#city').on('change', function () {
  loadBarangays($(this).val());
});
```

### New Vue Implementation
```javascript
onCityChange() {
  await this.loadBarangays();
}
```

**Benefits:**
- ✅ Reactive data binding
- ✅ Better state management
- ✅ Easier to test
- ✅ Better performance
- ✅ Modern JavaScript (ES6+)

---

## Support Data

- **Region count:** 17 regions
- **Province count:** 81 provinces  
- **City count:** 1,489 cities/municipalities
- **Barangay count:** 42,046 barangays

Data source: Philippine Statistics Authority (PSA) PSGC

---

## License

Same as the original Philippine Address Selector project.
