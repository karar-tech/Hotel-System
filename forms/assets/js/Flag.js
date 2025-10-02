const select = document.querySelector('.custom-select');
const selectedItem = select.querySelector('.selected-item');
const dropdown = select.querySelector('.alaa');
const arrow = select.querySelector('.arrow');
const options = dropdown.querySelectorAll('.option');

// Toggle dropdown visibility
selectedItem.addEventListener('click', () => {
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    arrow.classList.toggle('open');
});

// Handle option selection
options.forEach(option => {
    option.addEventListener('click', () => {
        const imgSrc = option.querySelector('img').src;
        const text = option.querySelector('span').textContent;
        selectedItem.querySelector('img').src = imgSrc;
        selectedItem.querySelector('span').textContent = text;
        dropdown.style.display = 'none';
        arrow.classList.remove('open');
    });
});

// Close dropdown when clicking outside
document.addEventListener('click', (e) => {
    if (!select.contains(e.target)) {
        dropdown.style.display = 'none';
        arrow.classList.remove('open');
    }
});
function toggleDropdown() {
    var dropdown = document.getElementById("alaa");
    dropdown.style.display = dropdown.style.display === "none" ? "block" : "none";
}

function selectCountry(countryKey, countryName) {
    document.getElementById("countryKey").value = countryKey;
    document.querySelector(".selected-item span").innerText = countryName;
    toggleDropdown();
}


// 
function checkPasswordMatch() {
        const passwordInput1 = document.getElementById("pass").value;
        const confirmPassword = document.getElementById("confirmPassword").value;
        const confirmPasswordField = document.getElementById("confirmPassword");
    
        if (passwordInput1 === confirmPassword) {
            confirmPasswordField.classList.remove("invalid");
            confirmPasswordField.classList.add("valid");
        } else {
            confirmPasswordField.classList.remove("valid");
            confirmPasswordField.classList.add("invalid");
        }
    }
    