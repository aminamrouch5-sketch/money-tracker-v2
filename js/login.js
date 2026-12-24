import { checkEmail, checkPassword } from './validation.js';

const form = document.getElementById('loginForm');
const params = new URLSearchParams(window.location.search)
const email = document.getElementById('email');
const password = document.getElementById('password');
const Error = params.get('error')
const emailError = document.getElementById('emailError');
const passwordError = document.getElementById('passwordError');
const errorSpan = document.getElementById('Error')
const EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const PASSWORD_REGEX = /^(?=.*[A-Za-z])(?=.*\d).{8,}$/;

if(Error==1){
    errorSpan.textContent = `Empty Email or Password`
}
if(Error==2){
  errorSpan.textContent = `Invalid Password or Email`
}
else if(Error==null){
    errorSpan.textContent = ``
}

form?.addEventListener('submit', (e) => {
  const okEmail = checkEmail(email, emailError, EMAIL_REGEX);
  const okPassword = checkPassword(password, passwordError, PASSWORD_REGEX);

  if (!okEmail || !okPassword) {
    e.preventDefault();
  }
});