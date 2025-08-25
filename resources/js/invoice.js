'use strict';

// Form validation
(function() {
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

// Real-time character counter for product name
(function () {
    var productInput = document.getElementById('product');
    if (!productInput) return;

    productInput.addEventListener('input', function() {
        var maxLength = 15;
        var currentLength = this.value.length;
        var remaining = maxLength - currentLength;
        var validationInfo = this.parentNode.nextElementSibling;

        if (!validationInfo) return;

        if (remaining < 3) {
            validationInfo.innerHTML = '<i class="fas fa-exclamation-triangle me-1 text-warning"></i>' + remaining + ' characters remaining';
        } else {
            validationInfo.innerHTML = '<i class="fas fa-info-circle me-1"></i>Maximum 15 characters';
        }
    });
})();

// Format currency input
(function () {
    var unitPriceInput = document.getElementById('unit_price');
    if (!unitPriceInput) return;

    unitPriceInput.addEventListener('input', function() {
        var value = parseFloat(this.value);
        if (isNaN(value)) value = 0;
        if (value > 99999) {
            this.value = 99999;
        }
    });
})();
