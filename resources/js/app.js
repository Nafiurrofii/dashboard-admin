import './bootstrap';
import './dropdown';
import './editor';

// Setting/Profile Page
// Handle Password Toggle
window.togglePwd = function(inputId, btn) {
    const input  = document.getElementById(inputId);
    const eyeOff = btn.querySelector('.eye-off');
    const eyeOn  = btn.querySelector('.eye-on');
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    eyeOff.classList.toggle('hidden', isHidden);
    eyeOn.classList.toggle('hidden', !isHidden);
  }