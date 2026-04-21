const button = document.getElementById('myButton');
const welcomeMessage = document.getElementById('welcomeMessage');

button.addEventListener('click', () => {
  welcomeMessage.classList.add('show');
});