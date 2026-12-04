/**
 * Shared form validation and loading state.
 * Add data-validate to a <form> to use it. Field rules come from normal HTML
 * attributes (required, type, minlength, pattern) plus two extras:
 *   data-match="otherFieldId"    value must equal that field
 *   data-pattern-message="..."   custom text when the pattern fails
 * Button text while sending comes from data-loading-text on the form.
 * The server still checks everything again, so this is only for convenience.
 * @author Franca
 */
(function () {
  'use strict';

  function messageFor(field) {
    var v = field.validity;
    if (v.valueMissing) return 'This field is required.';
    if (v.typeMismatch && field.type === 'email') return 'Please enter a valid email address.';
    if (v.tooShort) return 'Must be at least ' + field.minLength + ' characters.';
    if (v.patternMismatch) return field.getAttribute('data-pattern-message') || 'Please use the correct format.';
    return 'Please check this field.';
  }

  function clearError(field) {
    field.classList.remove('invalid');
    field.removeAttribute('aria-invalid');
    var next = field.nextElementSibling;
    if (next && next.classList.contains('field-error')) {
      next.remove();
    }
  }

  function showError(field, message) {
    clearError(field);
    field.classList.add('invalid');
    field.setAttribute('aria-invalid', 'true');
    var note = document.createElement('small');
    note.className = 'field-error';
    note.setAttribute('role', 'alert');
    note.textContent = message;
    field.insertAdjacentElement('afterend', note);
  }

  /** Returns true if the field is fine, false if an error was shown. */
  function validateField(field) {
    var message = '';
    if (!field.checkValidity()) {
      message = messageFor(field);
    } else if (field.dataset.match) {
      var other = document.getElementById(field.dataset.match);
      if (other && field.value !== other.value) {
        message = 'The two values do not match.';
      }
    }
    if (message) {
      showError(field, message);
      return false;
    }
    clearError(field);
    return true;
  }

  function setBusy(form, busy) {
    var button = form.querySelector('button[type="submit"]');
    if (!button) return;
    if (busy) {
      button.dataset.originalText = button.textContent;
      button.textContent = form.dataset.loadingText || 'Please wait...';
      button.disabled = true;
      form.setAttribute('aria-busy', 'true');
    } else {
      if (button.dataset.originalText) {
        button.textContent = button.dataset.originalText;
      }
      button.disabled = false;
      form.removeAttribute('aria-busy');
    }
  }

  function setup(form) {
    form.setAttribute('novalidate', 'novalidate');
    var fields = Array.prototype.slice.call(form.elements).filter(function (el) {
      return el.name && el.type !== 'submit' && el.type !== 'hidden';
    });

    fields.forEach(function (field) {
      field.addEventListener('blur', function () {
        if (field.value !== '' || field.classList.contains('invalid')) {
          validateField(field);
        }
      });
      field.addEventListener('input', function () {
        if (field.classList.contains('invalid')) {
          validateField(field);
        }
        // Re-check any field that must match this one
        fields.forEach(function (other) {
          if (other.dataset.match === field.id && other.value !== '') {
            validateField(other);
          }
        });
      });
    });

    form.addEventListener('submit', function (event) {
      if (form.getAttribute('aria-busy') === 'true') {
        event.preventDefault();
        return;
      }
      var firstBad = null;
      fields.forEach(function (field) {
        if (!validateField(field) && !firstBad) {
          firstBad = field;
        }
      });
      if (firstBad) {
        event.preventDefault();
        firstBad.focus();
        return;
      }
      setBusy(form, true);
    });

    // Back button can restore the page with the button still disabled
    window.addEventListener('pageshow', function (event) {
      if (event.persisted) {
        setBusy(form, false);
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    var forms = document.querySelectorAll('form[data-validate]');
    Array.prototype.forEach.call(forms, setup);
  });
})();
