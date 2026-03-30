/**
 * Address Service - Handles API calls for Philippine address data
 * Uses Laravel backend API endpoints
 */

const API_BASE_URL = '/api/address'; // Adjust based on your Laravel API URL

class AddressService {
  /**
   * Get all regions
   * @returns {Promise<Array>}
   */
  static async getRegions() {
    try {
      const response = await fetch(`${API_BASE_URL}/regions`);
      if (!response.ok) {
        throw new Error('Failed to fetch regions');
      }
      const data = await response.json();
      return data.data || data;
    } catch (error) {
      console.error('Error fetching regions:', error);
      throw error;
    }
  }

  /**
   * Get provinces by region code
   * @param {string} regionCode
   * @returns {Promise<Array>}
   */
  static async getProvincesByRegion(regionCode) {
    try {
      const response = await fetch(
        `${API_BASE_URL}/provinces?region_code=${regionCode}`
      );
      if (!response.ok) {
        throw new Error('Failed to fetch provinces');
      }
      const data = await response.json();
      return data.data || data;
    } catch (error) {
      console.error('Error fetching provinces:', error);
      throw error;
    }
  }

  /**
   * Get cities by province code
   * @param {string} provinceCode
   * @returns {Promise<Array>}
   */
  static async getCitiesByProvince(provinceCode) {
    try {
      const response = await fetch(
        `${API_BASE_URL}/cities?province_code=${provinceCode}`
      );
      if (!response.ok) {
        throw new Error('Failed to fetch cities');
      }
      const data = await response.json();
      return data.data || data;
    } catch (error) {
      console.error('Error fetching cities:', error);
      throw error;
    }
  }

  /**
   * Get barangays by city code
   * @param {string} cityCode
   * @returns {Promise<Array>}
   */
  static async getBarangaysByCity(cityCode) {
    try {
      const response = await fetch(
        `${API_BASE_URL}/barangays?city_code=${cityCode}`
      );
      if (!response.ok) {
        throw new Error('Failed to fetch barangays');
      }
      const data = await response.json();
      return data.data || data;
    } catch (error) {
      console.error('Error fetching barangays:', error);
      throw error;
    }
  }

  /**
   * Get full address by codes
   * @param {Object} codes - { region_code, province_code, city_code, barangay_code }
   * @returns {Promise<Object>}
   */
  static async getFullAddress(codes) {
    try {
      const queryParams = new URLSearchParams(codes).toString();
      const response = await fetch(`${API_BASE_URL}/full-address?${queryParams}`);
      if (!response.ok) {
        throw new Error('Failed to fetch full address');
      }
      const data = await response.json();
      return data.data || data;
    } catch (error) {
      console.error('Error fetching full address:', error);
      throw error;
    }
  }
}

export default AddressService;
