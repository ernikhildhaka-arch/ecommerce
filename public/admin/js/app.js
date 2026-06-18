/*
==========================================================================
  FRESHCART ADMIN - INTERACTIVE BEHAVIORS AND ALERTS
==========================================================================
*/

// Set Topbar Date
function initApp() {
  const dateEl = document.getElementById('tb-date');
  if (dateEl) {
    const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
    dateEl.textContent = new Date().toLocaleDateString('en-US', options);
  }

  // Load Saved Theme
  const savedTheme = localStorage.getItem('admin-theme') || 'light';
  document.documentElement.setAttribute('data-theme', savedTheme);
  updateThemeIcon(savedTheme);

  // Auto-close Alerts after 4 seconds
  const sessionSuccess = document.getElementById('session-success-message');
  const sessionError = document.getElementById('session-error-message');
  if (sessionSuccess) {
    showToast(sessionSuccess.textContent, 'success');
  }
  if (sessionError) {
    showToast(sessionError.textContent, 'danger');
  }

  // Inject custom delete confirmation modal into body
  injectDeleteModal();

  // Intercept all delete forms that use confirmDelete
  interceptDeleteForms();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initApp);
} else {
  initApp();
}

// Toggle Sidebar for mobile responsive view
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  if (sidebar) {
    sidebar.classList.toggle('show');
  }
}

// Dark Mode Toggle
function toggleDark() {
  const html = document.documentElement;
  const currentTheme = html.getAttribute('data-theme') || 'light';
  const newTheme = currentTheme === 'light' ? 'dark' : 'light';
  
  html.setAttribute('data-theme', newTheme);
  localStorage.setItem('admin-theme', newTheme);
  updateThemeIcon(newTheme);
}

function updateThemeIcon(theme) {
  const icon = document.getElementById('dark-icon');
  if (icon) {
    if (theme === 'dark') {
      icon.className = 'ti ti-sun';
    } else {
      icon.className = 'ti ti-moon';
    }
  }
}

// Toast Alert System
function showToast(message, type = 'success') {
  const container = document.getElementById('toast-container');
  if (!container) return;

  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  
  let iconClass = 'ti ti-circle-check';
  if (type === 'danger') {
    iconClass = 'ti ti-alert-triangle';
  } else if (type === 'warning') {
    iconClass = 'ti ti-alert-circle';
  }
  
  toast.innerHTML = `
    <i class="${iconClass}"></i>
    <span>${message}</span>
  `;
  
  container.appendChild(toast);

  // Fade out and remove
  setTimeout(() => {
    toast.classList.add('fade-out');
    toast.addEventListener('animationend', () => {
      toast.remove();
    });
  }, 4000);
}

// ============================================================
//  CUSTOM DELETE CONFIRMATION MODAL (replaces browser confirm)
// ============================================================

function injectDeleteModal() {
  if (document.getElementById('admin-delete-modal')) return;

  const styles = `
    <style id="admin-delete-modal-styles">
      #admin-delete-modal-overlay {
        position: fixed; inset: 0; z-index: 99990;
        background: rgba(10, 18, 14, 0.55);
        backdrop-filter: blur(3px);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; visibility: hidden;
        transition: opacity .25s ease, visibility .25s ease;
      }
      #admin-delete-modal-overlay.active {
        opacity: 1; visibility: visible;
      }
      #admin-delete-modal {
        background: var(--surface, #fff);
        border-radius: 16px;
        padding: 32px 28px 24px;
        max-width: 400px; width: 90%;
        box-shadow: 0 24px 60px rgba(0,0,0,0.22);
        transform: translateY(20px) scale(0.97);
        transition: transform .28s cubic-bezier(.22,1,.36,1);
        text-align: center;
        border: 1px solid var(--border, #e2e8e3);
      }
      #admin-delete-modal-overlay.active #admin-delete-modal {
        transform: translateY(0) scale(1);
      }
      #admin-delete-modal .dm-icon {
        width: 60px; height: 60px; border-radius: 50%;
        background: rgba(220, 53, 69, 0.1);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px;
        font-size: 26px; color: #dc3545;
      }
      #admin-delete-modal h3 {
        font-size: 18px; font-weight: 700;
        color: var(--text, #2b3a30); margin-bottom: 8px;
      }
      #admin-delete-modal p {
        font-size: 13.5px; color: var(--text-muted, #6b7a70);
        line-height: 1.6; margin-bottom: 24px;
      }
      #admin-delete-modal .dm-actions {
        display: flex; gap: 12px; justify-content: center;
      }
      #admin-delete-modal .dm-cancel-btn {
        flex: 1; padding: 10px 20px; border-radius: 10px;
        border: 1.5px solid var(--border, #e2e8e3);
        background: transparent; font-size: 14px; font-weight: 600;
        color: var(--text-muted, #6b7a70); cursor: pointer;
        transition: background .2s, color .2s;
      }
      #admin-delete-modal .dm-cancel-btn:hover {
        background: var(--bg, #f8faf7); color: var(--text, #2b3a30);
      }
      #admin-delete-modal .dm-confirm-btn {
        flex: 1; padding: 10px 20px; border-radius: 10px;
        border: none; background: #dc3545;
        font-size: 14px; font-weight: 700; color: #fff; cursor: pointer;
        transition: background .2s, transform .1s;
        display: flex; align-items: center; justify-content: center; gap: 7px;
      }
      #admin-delete-modal .dm-confirm-btn:hover { background: #b02a37; }
      #admin-delete-modal .dm-confirm-btn:active { transform: scale(0.97); }
    </style>
  `;

  const html = `
    <div id="admin-delete-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="dm-title">
      <div id="admin-delete-modal">
        <div class="dm-icon"><i class="ti ti-trash"></i></div>
        <h3 id="dm-title">Delete Confirmation</h3>
        <p id="dm-body">Are you sure you want to permanently delete this item? This action cannot be undone.</p>
        <div class="dm-actions">
          <button class="dm-cancel-btn" id="dm-cancel-btn">
            <i class="ti ti-x"></i> Cancel
          </button>
          <button class="dm-confirm-btn" id="dm-confirm-btn">
            <i class="ti ti-trash"></i> Yes, Delete
          </button>
        </div>
      </div>
    </div>
  `;

  document.head.insertAdjacentHTML('beforeend', styles);
  document.body.insertAdjacentHTML('beforeend', html);

  // Wire up close on overlay click
  const overlay = document.getElementById('admin-delete-modal-overlay');
  overlay.addEventListener('click', (e) => {
    if (e.target === overlay) closeDeleteModal();
  });
  document.getElementById('dm-cancel-btn').addEventListener('click', closeDeleteModal);

  // Close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeDeleteModal();
  });
}

let _pendingDeleteForm = null;

function openDeleteModal(form, itemName) {
  _pendingDeleteForm = form;
  const body = document.getElementById('dm-body');
  if (body && itemName) {
    body.textContent = `Are you sure you want to permanently delete this ${itemName}? This action cannot be undone.`;
  }
  const overlay = document.getElementById('admin-delete-modal-overlay');
  if (overlay) overlay.classList.add('active');

  // Wire confirm button once
  const confirmBtn = document.getElementById('dm-confirm-btn');
  const newBtn = confirmBtn.cloneNode(true); // remove old listeners
  confirmBtn.parentNode.replaceChild(newBtn, confirmBtn);
  newBtn.addEventListener('click', () => {
    const formToSubmit = _pendingDeleteForm;
    closeDeleteModal();
    if (formToSubmit) {
      formToSubmit.submit();
    }
  });
}

function closeDeleteModal() {
  const overlay = document.getElementById('admin-delete-modal-overlay');
  if (overlay) overlay.classList.remove('active');
  _pendingDeleteForm = null;
}

// Intercept all forms using the old confirmDelete pattern
function interceptDeleteForms() {
  document.addEventListener('submit', function(e) {
    const form = e.target;
    // Look for forms that have a DELETE method field and a confirm-delete button
    const methodField = form.querySelector('input[name="_method"][value="DELETE"]');
    if (!methodField) return; // not a delete form, ignore

    // Check if the form uses old onsubmit="return confirmDelete(...)"
    // We'll handle it ourselves only if it has data-confirm-item or the old pattern
    const onsubmitAttr = form.getAttribute('onsubmit');
    if (!onsubmitAttr || !onsubmitAttr.includes('confirmDelete')) return;

    // Prevent the default submit AND the inline onsubmit
    e.preventDefault();
    e.stopImmediatePropagation();

    // Extract item name from onsubmit attr e.g. confirmDelete(event, 'customer')
    let itemName = 'item';
    const match = onsubmitAttr.match(/confirmDelete\(event,\s*'([^']+)'\)/);
    if (match) itemName = match[1];

    openDeleteModal(form, itemName);
  }, true); // use capture phase so we run before inline handlers
}

// Legacy shim — keep old function signature working (just in case any view still calls it inline)
function confirmDelete(event, itemName = 'item') {
  // This is now handled by the interceptDeleteForms listener above
  // But as a safety net, prevent the form from submitting synchronously
  if (event) event.preventDefault();
  return false;
}
