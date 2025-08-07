
const urlParams = new URLSearchParams(window.location.search);
document.getElementById('reservaID').textContent = urlParams.get('id');
document.getElementById('precio').textContent = urlParams.get('precio');
