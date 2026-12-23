import { checkEmail, checkName, checkPassword } from './validation.js';

const form = document.getElementById('registerForm');
const params = new URLSearchParams(document.location.search);
const ErrorEmail = params.get('error')
console.log(ErrorEmail)
const firstName = document.getElementById('first_name');
const nickName = document.getElementById('nick_name');
const email = document.getElementById('email');
const password = document.getElementById('password');
const EmailSpan = document.getElementById('ErrorEmail')
const firstError = document.getElementById('firstError');
const nickError = document.getElementById('nickError');
const emailError = document.getElementById('emailError');
const passwordError = document.getElementById('passwordError');

const EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const PASSWORD_REGEX = /^(?=.*[A-Za-z])(?=.*\d).{8,}$/;
const LETTER_REGEX = /^[A-Za-z]{5,12}$/;

if(!ErrorEmail!==null){
    EmailSpan.classList.remove('hidden')
    console.log(1)
}
else{
    EmailSpan.classList.add('hidden')
}


form.addEventListener('submit', (e) => {
  const ok1 = checkName(firstName, firstError, LETTER_REGEX);
  const ok2 = checkName(nickName, nickError, LETTER_REGEX);
  const ok3 = checkEmail(email, emailError, EMAIL_REGEX);
  const ok4 = checkPassword(password, passwordError, PASSWORD_REGEX);

  if (!ok1 || !ok2 || !ok3 || !ok4) {
    e.preventDefault();
  }
});