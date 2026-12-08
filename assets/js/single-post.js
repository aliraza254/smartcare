/**
 * Smartcare Single Post Interactive Scripts
 * Handles reading progress, 1-click clipboard copy, and toast notifications.
 */

document.addEventListener('DOMContentLoaded', function () {
  // 1. Reading Progress Bar
  const progressBar = document.getElementById('svReadingProgress');
  const articleContent = document.querySelector('.sv-post-body-sec');

  if (progressBar && articleContent) {
    window.addEventListener('scroll', function () {
      const rect = articleContent.getBoundingClientRect();
      const contentHeight = articleContent.offsetHeight;
      const windowHeight = window.innerHeight;
      
      // Calculate start and end points
      const topOffset = rect.top;
      let progress = 0;

      if (topOffset <= 0) {
        progress = Math.min(100, Math.max(0, (Math.abs(topOffset) / (contentHeight - windowHeight + 200)) * 100));
      }

      progressBar.style.width = progress + '%';
    }, { passive: true });
  }

  // 2. 1-Click Copy Link Toast Notification
  const copyButtons = document.querySelectorAll('.sv-copy-btn');
  const toast = document.getElementById('svCopyToast');
  let toastTimer = null;

  function showToast(message) {
    if (!toast) return;
    
    if (message) {
      const textSpan = toast.querySelector('span');
      if (textSpan) textSpan.textContent = message;
    }

    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      toast.classList.remove('show');
    }, 3200);
  }

  copyButtons.forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const url = btn.getAttribute('data-url') || window.location.href;

      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(url).then(function () {
          showToast('Article link copied to clipboard!');
        }).catch(function () {
          fallbackCopyText(url);
        });
      } else {
        fallbackCopyText(url);
      }
    });
  });

  function fallbackCopyText(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.top = '-9999px';
    textArea.style.left = '-9999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();

    try {
      const successful = document.execCommand('copy');
      if (successful) {
        showToast('Article link copied to clipboard!');
      }
    } catch (err) {
      console.error('Fallback copy failed', err);
    }
    document.body.removeChild(textArea);
  }
});
