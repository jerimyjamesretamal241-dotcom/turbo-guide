<template>
  <div class="address-selector">
    <div class="row">
      <div class="col-md-6">
        <h3>Address Selector - Philippines</h3>
      </div>
    </div>
    <hr>

    <!-- Region Select -->
    <div class="form-group">
      <label for="region">Region:</label>
      <select
        id="region"
        v-model="selectedRegion"
        @change="onRegionChange"
        class="form-control"
      >
        <option value="" disabled>Choose Region</option>
        <option
          v-for="region in regions"
          :key="region.region_code"
          :value="region.region_code"
        >
          {{ region.region_name }}
        </option>
      </select>
      <input
        type="hidden"
        id="region-text"
        v-model="selectedRegionText"
        name="region_text"
      >
    </div>

    <!-- Province Select -->
    <div class="form-group">
      <label for="province">Province:</label>
      <select
        id="province"
        v-model="selectedProvince"
        @change="onProvinceChange"
        class="form-control"
        :disabled="!selectedRegion"
      >
        <option value="" disabled>Choose Province</option>
        <option
          v-for="province in provinces"
          :key="province.province_code"
          :value="province.province_code"
        >
          {{ province.province_name }}
        </option>
      </select>
      <input
        type="hidden"
        id="province-text"
        v-model="selectedProvinceText"
        name="province_text"
      >
    </div>

    <!-- City Select -->
    <div class="form-group">
      <label for="city">City/Municipality:</label>
      <select
        id="city"
        v-model="selectedCity"
        @change="onCityChange"
        class="form-control"
        :disabled="!selectedProvince"
      >
        <option value="" disabled>Choose City/Municipality</option>
        <option
          v-for="city in cities"
          :key="city.city_code"
          :value="city.city_code"
        >
          {{ city.city_name }}
        </option>
      </select>
      <input
        type="hidden"
        id="city-text"
        v-model="selectedCityText"
        name="city_text"
      >
    </div>

    <!-- Barangay Select -->
    <div class="form-group">
      <label for="barangay">Barangay:</label>
      <select
        id="barangay"
        v-model="selectedBarangay"
        @change="onBarangayChange"
        class="form-control"
        :disabled="!selectedCity"
      >
        <option value="" disabled>Choose Barangay</option>
        <option
          v-for="barangay in barangays"
          :key="barangay.brgy_code"
          :value="barangay.brgy_code"
        >
          {{ barangay.brgy_name }}
        </option>
      </select>
      <input
        type="hidden"
        id="barangay-text"
        v-model="selectedBarangayText"
        name="barangay_text"
      >
    </div>
  </div>
</template>

<script>
import AddressService from './services/AddressService';

export default {
  name: 'PhAddressSelector',
  data() {
    return {
      regions: [],
      provinces: [],
      cities: [],
      barangays: [],
      selectedRegion: '',
      selectedProvince: '',
      selectedCity: '',
      selectedBarangay: '',
      selectedRegionText: '',
      selectedProvinceText: '',
      selectedCityText: '',
      selectedBarangayText: '',
      loading: false,
      error: null,
    };
  },
  computed: {
    selectedAddress() {
      return {
        region_code: this.selectedRegion,
        region_name: this.selectedRegionText,
        province_code: this.selectedProvince,
        province_name: this.selectedProvinceText,
        city_code: this.selectedCity,
        city_name: this.selectedCityText,
        barangay_code: this.selectedBarangay,
        barangay_name: this.selectedBarangayText,
      };
    },
  },
  methods: {
    async loadRegions() {
      try {
        this.loading = true;
        this.regions = await AddressService.getRegions();
      } catch (err) {
        this.error = 'Failed to load regions';
        console.error(err);
      } finally {
        this.loading = false;
      }
    },

    async onRegionChange() {
      this.selectedProvince = '';
      this.selectedCity = '';
      this.selectedBarangay = '';
      this.selectedProvinceText = '';
      this.selectedCityText = '';
      this.selectedBarangayText = '';
      this.provinces = [];
      this.cities = [];
      this.barangays = [];

      // Update region text
      const region = this.regions.find(r => r.region_code === this.selectedRegion);
      this.selectedRegionText = region ? region.region_name : '';

      // Load provinces
      await this.loadProvinces();
    },

    async loadProvinces() {
      if (!this.selectedRegion) return;

      try {
        this.loading = true;
        this.provinces = await AddressService.getProvincesByRegion(
          this.selectedRegion
        );
      } catch (err) {
        this.error = 'Failed to load provinces';
        console.error(err);
      } finally {
        this.loading = false;
      }
    },

    async onProvinceChange() {
      this.selectedCity = '';
      this.selectedBarangay = '';
      this.selectedCityText = '';
      this.selectedBarangayText = '';
      this.cities = [];
      this.barangays = [];

      // Update province text
      const province = this.provinces.find(
        p => p.province_code === this.selectedProvince
      );
      this.selectedProvinceText = province ? province.province_name : '';

      // Load cities
      await this.loadCities();
    },

    async loadCities() {
      if (!this.selectedProvince) return;

      try {
        this.loading = true;
        this.cities = await AddressService.getCitiesByProvince(
          this.selectedProvince
        );
      } catch (err) {
        this.error = 'Failed to load cities';
        console.error(err);
      } finally {
        this.loading = false;
      }
    },

    async onCityChange() {
      this.selectedBarangay = '';
      this.selectedBarangayText = '';
      this.barangays = [];

      // Update city text
      const city = this.cities.find(c => c.city_code === this.selectedCity);
      this.selectedCityText = city ? city.city_name : '';

      // Load barangays
      await this.loadBarangays();
    },

    async loadBarangays() {
      if (!this.selectedCity) return;

      try {
        this.loading = true;
        this.barangays = await AddressService.getBarangaysByCity(
          this.selectedCity
        );
      } catch (err) {
        this.error = 'Failed to load barangays';
        console.error(err);
      } finally {
        this.loading = false;
      }
    },

    onBarangayChange() {
      // Update barangay text
      const barangay = this.barangays.find(
        b => b.brgy_code === this.selectedBarangay
      );
      this.selectedBarangayText = barangay ? barangay.brgy_name : '';
    },
  },

  async mounted() {
    await this.loadRegions();
  },
};
</script>

<style scoped>
.address-selector {
  padding: 20px;
}

.address-selector h3 {
  margin-bottom: 20px;
  color: #333;
}

.form-group {
  margin-bottom: 15px;
}

.form-group label {
  font-weight: 500;
  color: #555;
  margin-bottom: 5px;
  display: block;
}

.form-control:disabled {
  background-color: #e9ecef;
  cursor: not-allowed;
}

select.form-control {
  border: 1px solid #ced4da;
  border-radius: 4px;
  padding: 8px 12px;
  font-size: 14px;
}

select.form-control:focus {
  border-color: #80bdff;
  outline: 0;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}
</style>
