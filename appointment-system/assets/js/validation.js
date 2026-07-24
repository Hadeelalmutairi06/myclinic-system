/**
 * validation.js — client-side validation, mirrored by server-side
 * checks in PHP (never trust the client alone).
 */
(function () {
  'use strict';

  const phonePattern = /^[0-9+\-\s()]{7,20}$/;
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  function showError(input, message) {
    input.classList.add('is-invalid');
    let feedback = input.parentElement.querySelector('.invalid-feedback');
    if (!feedback) {
      feedback = document.createElement('div');
      feedback.className = 'invalid-feedback';
      input.parentElement.appendChild(feedback);
    }
    feedback.textContent = message;
  }

  function clearError(input) {
    input.classList.remove('is-invalid');
  }

  function validateField(input) {
    const value = input.value.trim();
    const type = input.dataset.validate;

    if (input.hasAttribute('required') && value === '') {
      showError(input, 'This field is required.');
      return false;
    }

    if (value !== '') {
      if (type === 'phone' && !phonePattern.test(value)) {
        showError(input, 'Enter a valid phone number.');
        return false;
      }
      if (type === 'email' && !emailPattern.test(value)) {
        showError(input, 'Enter a valid email address.');
        return false;
      }
      if (type === 'future-date') {
        const chosen = new Date(value + 'T00:00:00');
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        if (chosen < today) {
          showError(input, 'Date cannot be in the past.');
          return false;
        }
      }
      if (type === 'number-positive' && (isNaN(value) || Number(value) < 0)) {
        showError(input, 'Enter a valid positive number.');
        return false;
      }
    }

    clearError(input);
    return true;
  }

  document.querySelectorAll('form.needs-validation').forEach(form => {
    form.setAttribute('novalidate', 'novalidate');

    form.querySelectorAll('input, select, textarea').forEach(input => {
      input.addEventListener('blur', () => validateField(input));
      input.addEventListener('input', () => {
        if (input.classList.contains('is-invalid')) validateField(input);
      });
    });

    form.addEventListener('submit', function (e) {
      let valid = true;
      form.querySelectorAll('input, select, textarea').forEach(input => {
        if (!validateField(input)) valid = false;
      });
      if (!valid) {
        e.preventDefault();
        e.stopPropagation();
        const firstInvalid = form.querySelector('.is-invalid');
        if (firstInvalid) firstInvalid.focus();
      }
    });
  });
})();
