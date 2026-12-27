  const incomeForm = document.getElementById('incomeForm');
  const rules = {
    descriptions: /^.{2,100}$/,
    amount: /^(?:[1-4]?\d{1,3}(?:\.\d{1,2})?|5000(?:\.0{1,2})?)$/
  };

  incomeForm.addEventListener('submit', (e) => {
    let valid = true;

    for (const [name, regex] of Object.entries(rules)) {
      const input = incomeForm.elements[name];
      const err = input.nextElementSibling;
      const value = input.value.trim();
      const ok = regex.test(value) && Number(value) <= 5000;

      err.classList.toggle('hidden', ok);
      input.classList.toggle('border-red-500', !ok);
      if (!ok) valid = false;
    }

    if (!valid) e.preventDefault();
  });
