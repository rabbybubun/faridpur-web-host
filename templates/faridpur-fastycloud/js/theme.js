/**
 * Faridpur FastyCloud WHMCS Theme - Interactive JavaScript
 * Handles mobile drawer, pricing switcher, FAQ accordion & domain helpers
 */

document.addEventListener('DOMContentLoaded', function() {
  'use strict';

  // 1. Mobile Drawer Navigation Toggle
  const mobileToggle = document.getElementById('mobileNavToggle');
  const mobileDrawer = document.getElementById('fastyMobileDrawer');
  const drawerBackdrop = document.getElementById('fastyDrawerBackdrop');
  const drawerClose = document.getElementById('drawerCloseBtn');

  function openDrawer() {
    if (mobileDrawer && drawerBackdrop) {
      mobileDrawer.classList.add('active');
      drawerBackdrop.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeDrawer() {
    if (mobileDrawer && drawerBackdrop) {
      mobileDrawer.classList.remove('active');
      drawerBackdrop.classList.remove('active');
      document.body.style.overflow = '';
    }
  }

  if (mobileToggle) mobileToggle.addEventListener('click', openDrawer);
  if (drawerClose) drawerClose.addEventListener('click', closeDrawer);
  if (drawerBackdrop) drawerBackdrop.addEventListener('click', closeDrawer);

  // 2. Billing Cycle Switcher (Monthly vs Annually)
  const billingToggle = document.getElementById('billingCycleToggle');
  const labelMonthly = document.getElementById('labelMonthly');
  const labelAnnually = document.getElementById('labelAnnually');
  const monthlyPrices = document.querySelectorAll('.price-monthly');
  const annualPrices = document.querySelectorAll('.price-annual');
  const periodTexts = document.querySelectorAll('.plan-period-text');
  const orderButtons = document.querySelectorAll('.btn-order-plan[data-pid]');

  function updatePricingCycle(isAnnual) {
    if (billingToggle) {
      billingToggle.checked = isAnnual;
    }
    if (labelMonthly && labelAnnually) {
      if (isAnnual) {
        labelMonthly.classList.remove('active');
        labelAnnually.classList.add('active');
      } else {
        labelMonthly.classList.add('active');
        labelAnnually.classList.remove('active');
      }
    }

    monthlyPrices.forEach(function(el) {
      el.style.display = isAnnual ? 'none' : 'inline';
    });

    annualPrices.forEach(function(el) {
      el.style.display = isAnnual ? 'inline' : 'none';
    });

    periodTexts.forEach(function(el) {
      el.textContent = isAnnual ? '/Yr' : '/mo';
    });

    orderButtons.forEach(function(btn) {
      const currentHref = btn.getAttribute('href');
      if (currentHref) {
        const cycle = isAnnual ? 'annually' : 'monthly';
        const newHref = currentHref.replace(/&billingcycle=(monthly|annually)/i, '') + '&billingcycle=' + cycle;
        btn.setAttribute('href', newHref);
      }
    });
  }

  if (billingToggle) {
    billingToggle.addEventListener('change', function() {
      updatePricingCycle(this.checked);
    });
  }

  if (labelMonthly) {
    labelMonthly.style.cursor = 'pointer';
    labelMonthly.addEventListener('click', function() {
      updatePricingCycle(false);
    });
  }

  if (labelAnnually) {
    labelAnnually.style.cursor = 'pointer';
    labelAnnually.addEventListener('click', function() {
      updatePricingCycle(true);
    });
  }

  // 3. FAQ Accordion
  const faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach(function(item) {
    const question = item.querySelector('.faq-question');
    if (question) {
      question.addEventListener('click', function() {
        const isActive = item.classList.contains('active');
        
        // Close other FAQs
        faqItems.forEach(function(other) {
          other.classList.remove('active');
        });

        // Toggle current
        if (!isActive) {
          item.classList.add('active');
        }
      });
    }
  });

  // 4. Sticky Header Shadow on Scroll
  const header = document.querySelector('.fasty-header');
  window.addEventListener('scroll', function() {
    if (header) {
      if (window.scrollY > 20) {
        header.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.1)';
      } else {
        header.style.boxShadow = 'var(--header-shadow)';
      }
    }
  });

  // 5. Domain Search TLD Click Helper
  const tldItems = document.querySelectorAll('.tld-item');
  const domainInput = document.getElementById('inputDomainSearch');
  if (domainInput && tldItems.length > 0) {
    tldItems.forEach(function(item) {
      item.addEventListener('click', function(e) {
        e.preventDefault();
        const tld = this.getAttribute('data-tld');
        if (tld) {
          let currentVal = domainInput.value.trim();
          if (currentVal === '') {
            domainInput.value = 'mywebsite' + tld;
          } else {
            // strip existing dot extension if present
            currentVal = currentVal.replace(/\.[a-zA-Z.]+$/, '');
            domainInput.value = currentVal + tld;
          }
          domainInput.focus();
        }
      });
    });
  }

  // 6. Relocate Cart Popups (#modalRemoveItem, #modalEmptyCart) to Body
  // Prevents stacking context clipping and header overlap
  if (typeof jQuery !== 'undefined') {
    jQuery(function($) {
      function relocateCartModals() {
        $('#modalRemoveItem, #modalEmptyCart').each(function() {
          var $form = $(this).closest('form');
          if ($form.length && $form.parent()[0] !== document.body) {
            $form.appendTo('body');
          } else if (!$(this).parent().is('form') && $(this).parent()[0] !== document.body) {
            $(this).appendTo('body');
          }
        });
      }
      relocateCartModals();
      $(document).on('show.bs.modal shown.bs.modal', '#modalRemoveItem, #modalEmptyCart', function() {
        relocateCartModals();
      });

      // 7. Password Generator Modal & Delegated Interaction Handler
      function generateSecurePassword(len) {
        len = parseInt(len, 10) || 14;
        if (len < 8) len = 8;
        if (len > 64) len = 64;

        if (typeof WHMCS !== 'undefined' && WHMCS.utils && typeof WHMCS.utils.generatePassword === 'function') {
          try {
            return WHMCS.utils.generatePassword(len);
          } catch (err) {}
        }

        var uppercase = "ABCDEFGHJKLMNPQRSTUVWXYZ";
        var lowercase = "abcdefghijkmnopqrstuvwxyz";
        var numbers = "23456789";
        var symbols = "!@#$%*+=-?";
        var all = uppercase + lowercase + numbers + symbols;

        var pw = [];
        pw.push(uppercase.charAt(Math.floor(Math.random() * uppercase.length)));
        pw.push(lowercase.charAt(Math.floor(Math.random() * lowercase.length)));
        pw.push(numbers.charAt(Math.floor(Math.random() * numbers.length)));
        pw.push(symbols.charAt(Math.floor(Math.random() * symbols.length)));

        for (var i = 4; i < len; i++) {
          pw.push(all.charAt(Math.floor(Math.random() * all.length)));
        }

        for (var j = pw.length - 1; j > 0; j--) {
          var k = Math.floor(Math.random() * (j + 1));
          var temp = pw[j];
          pw[j] = pw[k];
          pw[k] = temp;
        }

        return pw.join('');
      }

      function relocatePasswordModal() {
        var $modal = $('#modalGeneratePassword');
        if ($modal.length) {
          var $form = $modal.closest('form#frmGeneratePassword');
          if ($form.length && $form.parent()[0] !== document.body) {
            $form.appendTo('body');
          } else if (!$modal.parent().is('form') && $modal.parent()[0] !== document.body) {
            $modal.appendTo('body');
          }
        }
      }
      relocatePasswordModal();

      // Open modal on click of any .generate-password button
      $(document).on('click', '.generate-password', function(e) {
        e.preventDefault();
        e.stopPropagation();

        relocatePasswordModal();

        var targetFields = $(this).data('targetfields') || 'inputNewPassword1,inputNewPassword2';
        var $modal = $('#modalGeneratePassword');

        if ($modal.length) {
          $modal.data('targetfields', targetFields);

          var len = parseInt($('#inputGeneratePasswordLength').val(), 10) || 14;
          var newPassword = generateSecurePassword(len);
          $('#inputGeneratePasswordOutput').val(newPassword);
          $('#generatePwLengthError').addClass('w-hidden').hide();

          $modal.modal('show');
        }
      });

      // Handle "Generate New" submission inside the modal
      $(document).on('submit', '#frmGeneratePassword', function(e) {
        e.preventDefault();
        var len = parseInt($('#inputGeneratePasswordLength').val(), 10) || 14;
        if (len < 8 || len > 64) {
          $('#generatePwLengthError').removeClass('w-hidden').show();
          return;
        }
        $('#generatePwLengthError').addClass('w-hidden').hide();
        var newPw = generateSecurePassword(len);
        $('#inputGeneratePasswordOutput').val(newPw);
      });

      // Handle "Generate New" button direct click
      $(document).on('click', '#btnGeneratePasswordRefresh', function(e) {
        e.preventDefault();
        $('#frmGeneratePassword').trigger('submit');
      });

      // Handle Copy button inside modal
      $(document).on('click', '.copy-to-clipboard, #btnCopyGeneratedPassword', function(e) {
        e.preventDefault();
        var targetSelector = $(this).data('clipboard-target') || '#inputGeneratePasswordOutput';
        var textToCopy = $(targetSelector).val();
        var $btn = $(this);
        var origHtml = $btn.data('orig-html') || $btn.html();
        $btn.data('orig-html', origHtml);

        if (textToCopy) {
          function markCopied() {
            $btn.html('<i class="fas fa-check text-success"></i> Copied!');
            setTimeout(function() {
              $btn.html(origHtml);
            }, 2000);
          }

          if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(textToCopy).then(markCopied).catch(function() {
              fallbackExecCopy(textToCopy, markCopied);
            });
          } else {
            fallbackExecCopy(textToCopy, markCopied);
          }
        }
      });

      function fallbackExecCopy(text, onSuccess) {
        try {
          var $temp = $('<textarea>').css({position: 'fixed', top: '-9999px', left: '-9999px'}).val(text).appendTo('body');
          $temp[0].select();
          document.execCommand('copy');
          $temp.remove();
          if (typeof onSuccess === 'function') onSuccess();
        } catch (err) {}
      }

      // Handle "Copy and Insert" button
      $(document).on('click', '#btnGeneratePasswordInsert', function(e) {
        e.preventDefault();
        var $modal = $('#modalGeneratePassword');
        var targetFields = $modal.data('targetfields') || 'inputNewPassword1,inputNewPassword2';
        var generatedPassword = $('#inputGeneratePasswordOutput').val();

        if (generatedPassword) {
          if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(generatedPassword).catch(function() {});
          }

          var fields = targetFields.split(',');
          for (var i = 0; i < fields.length; i++) {
            var fieldId = $.trim(fields[i]);
            var $target = $('#' + fieldId);
            if (!$target.length) {
              $target = $('input[name="' + fieldId + '"]');
            }
            if ($target.length) {
              $target.val(generatedPassword)
                .trigger('input')
                .trigger('keyup')
                .trigger('change');
            }
          }
        }

        $modal.modal('hide');
      });
    });
  }
});

