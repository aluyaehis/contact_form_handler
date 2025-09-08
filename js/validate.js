document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('contactForm');
  const name = document.getElementById('name');
  const email = document.getElementById('email');
  const message = document.getElementById('message');

  const nameError = document.getElementById('nameError');
  const emailError = document.getElementById('emailError');
  const messageError = document.getElementById('messageError');

  function validateName() {
    if (name.value.trim() === '') {
      nameError.textContent = 'Name is required.';
      return false;
    } else {
      nameError.textContent = '';
      return true;
    }
  }

  function validateEmail() {
    const emailpatterns = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email.value.trim() === '') {
      emailError.textContent = 'Email is required';
      return false;
    } else if (!emailpatterns.test(email.value.trim())) {
      emailError.textContent = 'Enter a valid email address';
      return false;
    } else {
      email.textContent = '';
      return true;
    }
  }

  function validateMessage() {
    if (message.value.trim() === '') {
      messageError.textContent = 'Message is required.';
    } else if (message.value.trim().length < 10) {
      messageError.textContent = 'Message is at least 10 characters';
      return false;
    } else {
      messageError.textContent = '';
      return true;
    }
  }

  //Validate events

  name.addEventListener('input', validateName);
  email.addEventListener('input', validateEmail);
  message.addEventListener('input', validateMessage);

  //form submit validate

  form.addEventListener(
    'submit',
    (e) =>
      !validateName() ||
      !validateEmail() ||
      (!validateMessage() && e.preventDefault())
  );
});
