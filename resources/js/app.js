import './bootstrap';

window.toggleDropdown = function(id) {
    const dropdown = document.getElementById(id);
    dropdown.classList.toggle("hidden");
}

window.selectOption = function(labelId, value, dropdownId) {
    document.getElementById(labelId).innerText = value;
    document.getElementById(dropdownId).classList.add("hidden");
}

document.addEventListener("click", function (event) {

    const dropdowns = document.querySelectorAll(".dropdown-wrapper");

    dropdowns.forEach(function(wrapper){

        const dropdown = wrapper.querySelector("#kategoriDropdown");

        if (!wrapper.contains(event.target)) {

            dropdown.classList.add("hidden");

        }

    });

});

document.addEventListener("click", function (event) {
    const dropdowns = document.querySelectorAll(".dropdown-wrapper");
    dropdowns.forEach(function(wrapper){
        const dropdown = wrapper.querySelector(".dropdown-menu");
        if (!wrapper.contains(event.target)) {
            dropdown.classList.add("hidden");
        }
    });
});



/* ── Dropdown toggle ── */
window.toggleSub = function(subId, chevronId) {
const sub     = document.getElementById(subId);
const chevron = document.getElementById(chevronId);
if(!sub || !chevron) return;

const isOpen  = sub.style.maxHeight && sub.style.maxHeight !== '0px';

// Close all
document.querySelectorAll('[id^="sub-"]').forEach(s => s.style.maxHeight = '0px');
document.querySelectorAll('[id^="chevron-"]').forEach(c => c.style.transform = '');

if (!isOpen) {
    sub.style.maxHeight = sub.scrollHeight + 'px';
    chevron.style.transform = 'rotate(180deg)';
}
}

// Handle Sidebar Toggle visually
window.addEventListener('sidebar-toggle', (e) => {
const sidebar = document.getElementById('sidebar');
const open = e.detail.open;
if(open){
    sidebar.classList.remove('-translate-x-full');
} else {
    sidebar.classList.add('-translate-x-full');
}
});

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