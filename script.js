// script.js

document.addEventListener('DOMContentLoaded', function () {

    // Form validation
    const form = document.querySelector('form');

    form.addEventListener('submit', function (e) {
        const mobile = document.querySelector('input[name="mobile"]').value.trim();
        const quantity = document.querySelector('input[name="quantity"]').value.trim();
        const price = document.querySelector('input[name="price"]').value.trim();

        // Validate mobile number (10 digits)
        if (!/^\d{10}$/.test(mobile)) {
            alert("Please enter a valid 10-digit mobile number.");
            e.preventDefault();
            return;
        }

        // Validate quantity > 0
        if (quantity <= 0) {
            alert("Quantity must be greater than 0.");
            e.preventDefault();
            return;
        }

        // Validate price > 0
        if (price <= 0) {
            alert("Price must be greater than 0.");
            e.preventDefault();
            return;
        }
    });

    // Confirm deletion for links with class 'delete-btn'
    const deleteLinks = document.querySelectorAll('.delete-btn');
    deleteLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (!confirm('Are you sure you want to delete this farmer record?')) {
                e.preventDefault();
            }
        });
    });

});
