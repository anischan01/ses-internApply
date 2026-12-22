document.addEventListener('DOMContentLoaded', () => {
  const search = document.querySelector('[data-position-search]');
  if (search) {
    search.addEventListener('input', () => {
      const term = search.value.trim().toLowerCase();
      let matches = 0;
      document.querySelectorAll('[data-position-card]').forEach((card) => {
        const text = card.dataset.search || card.textContent;
        const visible = text.toLowerCase().includes(term);
        card.hidden = !visible;
        if (visible) matches += 1;
      });
      document.querySelectorAll('.position-section').forEach((section) => {
        const cards = section.querySelectorAll('[data-position-card]');
        const visible = section.querySelectorAll('[data-position-card]:not([hidden])').length;
        if (cards.length) section.hidden = visible === 0;
      });
      const noResults = document.querySelector('[data-position-empty]');
      if (noResults) noResults.classList.toggle('d-none', matches > 0);
    });
  }

  const start = document.querySelector('input[name="target_start_date"]');
  const end = document.querySelector('input[name="target_end_date"]');
  if (start && end) {
    start.addEventListener('change', () => {
      if (start.value) {
        const [year, month, day] = start.value.split('-').map(Number);
        const nextDay = new Date(year, month - 1, day);
        nextDay.setDate(nextDay.getDate() + 1);
        const mm = String(nextDay.getMonth() + 1).padStart(2, '0');
        const dd = String(nextDay.getDate()).padStart(2, '0');
        end.min = `${nextDay.getFullYear()}-${mm}-${dd}`;
        if (end.value && end.value <= start.value) end.value = '';
      }
    });
  }

  document.querySelectorAll('input[type="file"][multiple]').forEach((input) => {
    input.addEventListener('change', () => {
      if (input.files.length > 10) {
        alert('Maksimum 10 fail boleh dipilih.');
        input.value = '';
      }
    });
  });

  document.querySelectorAll('.quota-step').forEach((button) => {
    button.addEventListener('click', () => {
      const input = document.getElementById(button.dataset.target);
      if (!input) return;
      const current = Number(input.value || 0);
      const step = Number(button.dataset.step || 0);
      input.value = Math.max(0, Math.min(10000, current + step));
    });
  });
});
