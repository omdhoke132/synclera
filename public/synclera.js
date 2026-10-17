document.addEventListener('DOMContentLoaded', () => {

  const form = document.querySelector('[data-recovery-form]');
  if (form) {
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const attendedInput = form.querySelector('[name="attended"]');
      const conductedInput = form.querySelector('[name="conducted"]');
      const targetInput = form.querySelector('[name="target"]');
      const attended = Number(attendedInput.value);
      const conducted = Number(conductedInput.value);
      const target = Number(targetInput.value);
      const current = form.querySelector('[data-current-rate]');
      const message = form.querySelector('[data-plan-message]');
      if (!Number.isInteger(attended) || !Number.isInteger(conducted) || attended < 0 || conducted < 1 || attended > conducted || target <= 0 || target >= 100) {
        message.textContent = 'Please enter valid counts: attended must be between 0 and total classes.';
        current.textContent = 'Check inputs';
        return;
      }
      const rate = attended / conducted * 100;
      const needed = Math.max(0, Math.ceil((target * conducted - 100 * attended) / (100 - target)));
      current.textContent = `${rate.toFixed(1)}%`;
      if (rate >= target) {
        message.textContent = `You are at or above ${target}%. Keep attending to maintain your buffer.`;
      } else {
        message.textContent = `Attend the next ${needed} consecutive class${needed === 1 ? '' : 'es'} to reach ${target}%.`;
      }
    });
  }
});

// Phase 3: convenient bulk status selection for the attendance register.
document.addEventListener('click', function (event) {
    const button = event.target.closest('[data-attendance-mark-all]');
    if (!button) return;
    const form = button.closest('.panel')?.querySelector('.attendance-form');
    if (!form) return;
    const status = button.getAttribute('data-attendance-mark-all');
    form.querySelectorAll('select[name^="attendance["]').forEach(function (select) {
        select.value = status;
    });
});

// Phase 3: convenient bulk status selection for the attendance register.
document.addEventListener('click', function (event) {
    const button = event.target.closest('[data-attendance-mark-all]');
    if (!button) return;
    const form = button.closest('.panel')?.querySelector('.attendance-form');
    if (!form) return;
    const status = button.getAttribute('data-attendance-mark-all');
    form.querySelectorAll('select[name^="attendance["]').forEach(function (select) {
        select.value = status;
    });
});

// Synclera Phase 5: subject-specific, database-backed recovery planner
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('[data-subject-recovery-form]');
  if (!form) return;

  const subject = form.querySelector('[data-recovery-subject]');
  const attendedInput = form.querySelector('[name="attended"]');
  const totalInput = form.querySelector('[name="conducted"]');
  const targetInput = form.querySelector('[name="target"]');
  const rateOutput = form.querySelector('[data-subject-current-rate]');
  const messageOutput = form.querySelector('[data-subject-plan-message]');

  const calculate = () => {
    const attended = Number(attendedInput.value);
    const total = Number(totalInput.value);
    const target = Number(targetInput.value);

    if (!Number.isInteger(attended) || !Number.isInteger(total) || attended < 0 || total < 0 || attended > total) {
      rateOutput.textContent = 'Check data';
      messageOutput.textContent = 'The attendance counts look invalid. Refresh the page and try again.';
      return;
    }

    if (!Number.isFinite(target) || target < 1 || target > 99) {
      rateOutput.textContent = 'Check target';
      messageOutput.textContent = 'Choose a target between 1% and 99%.';
      return;
    }

    if (total === 0) {
      rateOutput.textContent = '—';
      messageOutput.textContent = 'No attendance records for this subject yet. Check again after a class register is saved.';
      return;
    }

    const rate = (attended / total) * 100;
    const needed = Math.max(0, Math.ceil((target * total - 100 * attended) / (100 - target)));
    rateOutput.textContent = `${rate.toFixed(1)}%`;

    if (rate >= target) {
      messageOutput.textContent = `You're at or above the ${target}% target. Keep attending to maintain your buffer.`;
    } else {
      messageOutput.textContent = `Attend the next ${needed} consecutive class${needed === 1 ? '' : 'es'} to reach ${target}%.`;
    }
  };

  const loadSubject = () => {
    const option = subject.selectedOptions[0];
    if (!option || !option.value) {
      attendedInput.value = '0';
      totalInput.value = '0';
      rateOutput.textContent = '—';
      messageOutput.textContent = 'Link a subject to your student profile to start.';
      return;
    }

    attendedInput.value = option.dataset.attended ?? '0';
    totalInput.value = option.dataset.total ?? '0';
    targetInput.value = option.dataset.target ?? '75';
    calculate();
  };

  subject.addEventListener('change', loadSubject);
  targetInput.addEventListener('input', calculate);
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    calculate();
  });
  loadSubject();
});


/* SYNCLERA NAV INTERACTIONS v2 — robust mobile drawer for every role */
(function () {
  'use strict';
  if (window.__syncleraNavigationV2) return;
  window.__syncleraNavigationV2 = true;

  function isMobile() {
    return window.matchMedia('(max-width: 900px)').matches;
  }
  function getShell(from) {
    return (from && from.closest && (from.closest('[data-app-shell]') || from.closest('.app-shell')))
      || document.querySelector('[data-app-shell]')
      || document.querySelector('.app-shell');
  }
  function getSidebar(shell) {
    return (shell && shell.querySelector && shell.querySelector('#sidebar'))
      || document.getElementById('sidebar');
  }
  function setOpen(shell, button, sidebar, open) {
    if (!sidebar) return;
    if (shell && shell.classList) shell.classList.toggle('sidebar-open', open);
    // Keep compatibility with both the older .sidebar.sidebar-open rule and
    // the newer .app-shell.sidebar-open .sidebar rule.
    sidebar.classList.toggle('sidebar-open', open);
    if (button) button.setAttribute('aria-expanded', open ? 'true' : 'false');
    sidebar.setAttribute('aria-hidden', isMobile() && !open ? 'true' : 'false');
    document.body.style.overflow = open && isMobile() ? 'hidden' : '';
  }
  function closeAnyOpenMenu() {
    document.querySelectorAll('.app-shell.sidebar-open, [data-app-shell].sidebar-open').forEach(function (shell) {
      setOpen(shell, shell.querySelector('[data-menu-toggle]'), getSidebar(shell), false);
    });
    // Fallback when a page contains the shared sidebar without a marked shell.
    document.querySelectorAll('#sidebar.sidebar-open').forEach(function (sidebar) {
      sidebar.classList.remove('sidebar-open');
      sidebar.setAttribute('aria-hidden', isMobile() ? 'true' : 'false');
    });
    document.body.style.overflow = '';
  }

  document.addEventListener('click', function (event) {
    var target = event.target && event.target.closest ? event.target : null;
    if (!target) return;

    var openButton = target.closest('[data-menu-toggle]');
    if (openButton) {
      var shell = getShell(openButton);
      var sidebar = getSidebar(shell);
      if (!sidebar) return;
      event.preventDefault();
      event.stopPropagation();
      setOpen(shell, openButton, sidebar, !((shell && shell.classList.contains('sidebar-open')) || sidebar.classList.contains('sidebar-open')));
      return;
    }

    var closeButton = target.closest('[data-menu-close]');
    if (closeButton) {
      var closeShell = getShell(closeButton);
      event.preventDefault();
      event.stopPropagation();
      setOpen(closeShell, closeShell && closeShell.querySelector('[data-menu-toggle]'), getSidebar(closeShell), false);
      return;
    }

    var shellAtTarget = target.closest('.app-shell, [data-app-shell]');
    if (shellAtTarget && target === shellAtTarget && shellAtTarget.classList.contains('sidebar-open')) {
      setOpen(shellAtTarget, shellAtTarget.querySelector('[data-menu-toggle]'), getSidebar(shellAtTarget), false);
      return;
    }

    var navLink = target.closest('#sidebar .nav-link, .sidebar .nav-link');
    if (navLink && isMobile()) {
      var navShell = getShell(navLink);
      setOpen(navShell, navShell && navShell.querySelector('[data-menu-toggle]'), getSidebar(navShell), false);
    }
  }, true);

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeAnyOpenMenu();
  });
  window.addEventListener('resize', function () {
    if (!isMobile()) closeAnyOpenMenu();
  });
  function syncInitialState() {
    var shell = document.querySelector('[data-app-shell]') || document.querySelector('.app-shell');
    var sidebar = getSidebar(shell);
    if (sidebar && !sidebar.classList.contains('sidebar-open')) sidebar.setAttribute('aria-hidden', isMobile() ? 'true' : 'false');
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', syncInitialState, { once: true });
  else syncInitialState();
})();


/* SYNCLERA DARK MODE CONTROLLER v3 */
(function () {
  'use strict';
  var key = 'synclera-theme';
  function getTheme() {
    var current = document.documentElement.getAttribute('data-theme');
    if (current === 'dark' || current === 'light') return current;
    try {
      var saved = localStorage.getItem(key);
      if (saved === 'dark' || saved === 'light') return saved;
    } catch (e) {}
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }
  function apply(theme, persist) {
    document.documentElement.setAttribute('data-theme', theme);
    var dark = theme === 'dark';
    document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
      var label = dark ? 'Switch to light mode' : 'Switch to dark mode';
      button.setAttribute('aria-label', label);
      button.setAttribute('title', label);
      button.setAttribute('aria-pressed', dark ? 'true' : 'false');
    });
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', dark ? '#0b1220' : '#172554');
    if (persist) { try { localStorage.setItem(key, theme); } catch (e) {} }
  }
  apply(getTheme(), false);
  // Delegation also works if the header is replaced dynamically by later UI code.
  document.addEventListener('click', function (event) {
    var button = event.target && event.target.closest ? event.target.closest('[data-theme-toggle]') : null;
    if (!button) return;
    event.preventDefault();
    event.stopPropagation();
    apply(getTheme() === 'dark' ? 'light' : 'dark', true);
  }, true);
})();


/* SYNCLERA WELCOME ANIMATION CONTROLLER */
(function () {
  'use strict';
  function initSyncleraWelcome() {
    var overlay = document.querySelector('[data-synclera-welcome]');
    if (!overlay || overlay.dataset.initialized === 'true') return;
    overlay.dataset.initialized = 'true';
    overlay.hidden = false;
    document.documentElement.classList.add('synclera-welcome-visible');
    var dismissed = false;
    var leaving = false;
    var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var displayDuration = reduced ? 800 : 2450;
    var removeDelay = reduced ? 160 : 460;
    function closeWelcome() {
      if (dismissed) return;
      dismissed = true;
      if (leaving) return;
      leaving = true;
      overlay.classList.add('is-leaving');
      window.setTimeout(function () {
        overlay.hidden = true;
        overlay.classList.remove('is-leaving');
        document.documentElement.classList.remove('synclera-welcome-visible');
      }, removeDelay);
    }
    overlay.querySelectorAll('[data-welcome-dismiss]').forEach(function (el) {
      el.addEventListener('click', closeWelcome);
    });
    document.addEventListener('keydown', function onKey(event) {
      if (event.key === 'Escape' && !overlay.hidden) {
        closeWelcome();
        document.removeEventListener('keydown', onKey);
      }
    });
    window.setTimeout(closeWelcome, displayDuration);
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSyncleraWelcome, { once: true });
  } else {
    initSyncleraWelcome();
  }
})();
