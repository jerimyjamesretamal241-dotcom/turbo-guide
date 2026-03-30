$(function () {

    const PROVINCE_DEFAULT = "0215"; // Cagayan

    // ---------- CITY ----------
    function loadCities(province_code) {
        const dropdown = $('#city');

        $('#city-text, #barangay-text').val('');

        dropdown.empty().append('<option disabled selected>Choose City/Municipality</option>');
        resetDropdown('#barangay');

        $.getJSON('ph-json/city.json', function (data) {

            const result = data
                .filter(c => c.province_code === province_code)
                .sort((a, b) => a.city_name.localeCompare(b.city_name));

            $.each(result, function (_, entry) {
                dropdown.append(
                    $('<option></option>')
                        .val(entry.city_code)
                        .text(entry.city_name)
                );
            });
        });
    }

    // ---------- BARANGAY ----------
    function loadBarangays(city_code) {
        const dropdown = $('#barangay');

        $('#barangay-text').val('');

        dropdown.empty().append('<option disabled selected>Choose Barangay</option>');

        $.getJSON('ph-json/barangay.json', function (data) {

            const result = data
                .filter(b => b.city_code === city_code)
                .sort((a, b) => a.brgy_name.localeCompare(b.brgy_name));

            $.each(result, function (_, entry) {
                dropdown.append(
                    $('<option></option>')
                        .val(entry.brgy_code)
                        .text(entry.brgy_name)
                );
            });
        });
    }

    // ---------- HELPERS ----------
    function resetDropdown(selector) {
        $(selector).empty().append('<option disabled selected></option>');
    }

    // ---------- EVENTS ----------
    $('#city').on('change', function () {
        loadBarangays($(this).val());
        $('#city-text').val($('#city option:selected').text());
    });

    $('#barangay').on('change', function () {
        $('#barangay-text').val($('#barangay option:selected').text());
    });

    // ---------- INIT ----------
    loadCities(PROVINCE_DEFAULT); // ✅ Direct load (no region/province)

});