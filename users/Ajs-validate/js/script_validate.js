document.getElementById("reg").onsubmit = function () {
    let emin = document.getElementById("email").value;
    let emiR = /\w+@+(gmail|yahoo|hotmail|alaa)+.+(com|net|org|info|edu)$/is.test(emin);
    // let va = emiR.test(emin);
    function isStrongPassword(password) {
        const minLength = 8;
        const hasUpperCase = /[A-Z]/.test(password);
        const hasLowerCase = /[a-z]/.test(password);
        const hasNumbers = /[0-9]/.test(password);
        const hasSpecialCharacters = /[!@#$%^&*(),.?":{}|<>]/.test(password);
    
        return (
            password.length >= minLength &&
            hasUpperCase &&
            hasLowerCase &&
            hasNumbers &&
            hasSpecialCharacters
        );
    }
    
    // مثال على كيفية استخدام الدالة
   /* const passwor = document.querySelector("#pass").value;
    if (isStrongPassword(passwor)) {
        console.log("كلمة المرور قوية.");
    } else {
        console.log("كلمة المرور ليست قوية بما يكفي.");
    }
    */

    if (document.querySelector("#name").value == "") {
        alert("يجب عليك إدخال الاسم");
        return false;
    }
    if (/^[A-Za-z\u0600-\u06FF\s]+$/.test(document.querySelector("#name").value) == false) {
        alert("يجب عليك إدخال الاسم مع اللقب");
        return false;
    }
   
    const password = document.querySelector("#pass").value;
    if ( !evaluatePasswordStrength(password)) {
        alert(" يجب عليك إدخال كلمة مرور قوية");
        return false;
        console.log();
        
    }
    if (document.querySelector("#pass1").value.length == 0) {
        alert("يجب عليك إعادة كلمة المرور");
        return false;
    }
    if (document.querySelector("#pass1").value != document.querySelector("#pass").value) {
        alert("إعادة كلمة المرور غير صحيحة");
        return false;
    }
    if (emin === "") {
        alert("يجب عليك إدخال البريد الالكتروني");
        return false;
    }
    if (emiR === false) {
        alert("يجب عليك إدخال البريد الالكتروني بشكل صحيح");
        return false;
    }
    if (document.getElementById("tel").value== "" || isNaN(document.getElementById("tel").value)){
        alert("يجب عليك إدخال الرقم ويجب ان يكون بشكل صحيح");
        return false;
    }
    if (document.Register.user_gender[0].checked == false && document.Register.user_gender[1].checked == false) {
        alert("يجب عليك إختيار الجنس");
        return false;
    }
    if (document.querySelector("#country").selectedIndex == 0) {
        alert("يجب عليك إختيار الدولة");
        return false;
    }
    if (document.querySelector("#user_uplode").selectedIndex == 0 &&  validateFile() == true) { 
        alert(" يجب عليك إختيار صورة");
        return false;
    }
    if (/.+(JPEG|BMP|GIF|PNG|SVG)$/is.test(document.querySelector("#user_comment").value.length) == true) { 
        alert(" يجب عليك كتابة تعليق");
        return false;
    }
    return true;
}
function validateFile() {
    var fileInput = document.getElementById('fileInput');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpeg|\.jpg|\.bmp|\.gif|\.png|\.svg)$/i;
    if (!allowedExtensions.exec(filePath)) {
        alert('Please upload a file with one of the following extensions: JPEG, BMP, GIF, PNG, SVG.');
        fileInput.value = '';
        return false;
    } else {
        alert('File is valid!');
    }
}

function theChecker() {
    if (document.Register.agree.checked == true)
        document.Register.ok.disabled = false;
    else
        document.Register.ok.disabled = true;
}
function evaluatePasswordStrength(password) {
    let strength = 0;
    if (password.length >= 8) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[@$!%*?&]/.test(password)) strength++;
    return strength;
}

function updatePasswordInputStyle(event) {
    const password = event.target.value;
    const strength = evaluatePasswordStrength(password);
    const inputField = event.target;
    const label = event.target;
    const message = document.getElementById('Register');
    const message0 = document.getElementById('passwordInput1');

    // Reset classes
    inputField.classList.remove('weak', 'medium', 'strong');
    label.classList.remove('weak1', 'medium', 'strong');
    if (strength <= 2) {
        inputField.classList.add('weak');
        label.classList.add('weak1');
       // message.textContent = 'قوة كلمة المرور: ضعيفة';
        message.style.color = 'red' ;
        message0.style.color = 'rgb(170, 23, 23)' ;
      
    } else if (strength === 3) {
        inputField.classList.add('medium');
      //  message.textContent = 'قوة كلمة المرور: متوسطة';
        message.style.color = 'orange';
        
    } else if (strength >= 4) {
        inputField.classList.add('strong');
      //  message.textContent = 'قوة كلمة المرور: قوية';
        message.style.color = 'green';
     } else if (strength <= 2) {
            label.classList.add('weak');
            message.style.color = 'red'
    } else if (strength === 3) {
            label.classList.add('medium');
          //  message.textContent = 'قوة كلمة المرور: متوسطة';
            message.style.color = 'orange';
            
     } else if (strength >= 4) {
            label.classList.add('strong');
          //  message.textContent = 'قوة كلمة المرور: قوية';
            message.style.color = 'green';
    } else {
        message.textContent = '';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('pass')
    passwordInput.addEventListener('input', updatePasswordInputStyle);
    
});



