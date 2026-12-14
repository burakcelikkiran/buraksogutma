(function () {
  'use strict';

  var forms = document.querySelectorAll('.js-burak-service-form');
  if (!forms.length) return;

  forms.forEach(function (form) {
    var submitBtn = form.querySelector('button[type="submit"]');
    var alertBox = form.querySelector('.js-form-alert');

    function showAlert(type, html) {
      if (!alertBox) return;
      alertBox.className = 'bs-form-alert js-form-alert ' + (type === 'success' ? 'is-success' : 'is-error');
      alertBox.innerHTML = html;
      alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      var originalText = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span>Gönderiliyor...</span>';
      }

      var formData = new FormData(form);
      fetch(form.getAttribute('action') || '/api/servis-talebi', {
        method: 'POST',
        body: formData,
        headers: {
          Accept: 'application/json',
        },
      })
        .then(function (res) {
          return res.json().then(function (data) {
            return { ok: res.ok, data: data };
          });
        })
        .then(function (result) {
          if (result.ok && result.data && result.data.ok) {
            var waBtn = '';
            if (result.data.whatsapp_url) {
              waBtn =
                '<div style="margin-top:12px;"><a href="' +
                result.data.whatsapp_url +
                '" target="_blank" rel="noopener" class="bs-btn bs-btn--whatsapp bs-btn--sm"><i class="fa-brands fa-whatsapp"></i> Talebi WhatsApp\'tan da İlet</a></div>';
            }
            showAlert('success', '<strong>Talebiniz alındı!</strong> ' + result.data.message + waBtn);
            form.reset();
            if (window.turnstile && typeof window.turnstile.reset === 'function') {
              try { window.turnstile.reset(); } catch (err) {}
            }
          } else {
            var msg = (result.data && result.data.message) || 'Gönderim sırasında bir hata oluştu.';
            showAlert('error', '<strong>Uyarı:</strong> ' + msg);
            if (window.turnstile && typeof window.turnstile.reset === 'function') {
              try { window.turnstile.reset(); } catch (err) {}
            }
          }
        })
        .catch(function () {
          showAlert(
            'error',
            '<strong>Bağlantı hatası:</strong> Talebiniz şu an iletilemedi. Dilerseniz doğrudan <a href="tel:+905379400121" style="color:#fff;text-decoration:underline;">0537 940 01 21</a> numarasından arayabilirsiniz.'
          );
        })
        .finally(function () {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
          }
        });
    });
  });
})();
