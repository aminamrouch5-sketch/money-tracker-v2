 function checkName(input, errorSpan, regex) {
  const val = input.value.trim();
  if (!val || !regex.test(val)) {
    errorSpan.textContent = 'Enter valid name.';
    return false;
  }
  errorSpan.textContent = '';
  return true;
}

 function checkEmail(input, errorSpan, regex) {
  const val = input.value.trim();
  if (!regex.test(val)) {
    errorSpan.textContent = 'Enter a valid email.';
    return false;
  }
  errorSpan.textContent = '';
  return true;
}

 function checkPassword(input, errorSpan, regex) {
  if (!regex.test(input.value)) {
    errorSpan.textContent = 'At least 8 chars, 1 letter, and 1 number.';
    return false;
  }
  errorSpan.textContent = '';
  return true;
}

export{checkEmail,checkPassword,checkName}