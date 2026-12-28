      const form = document.getElementById("register")
      
      form.addEventListener("submit", (event) =>{
        let ok = true
        let email = form.elements.email
        let name = form.elements.name
        let lname = form.elements.last_name
        let phone = form.elements.phone
        let birth = form.elements.birth_date
        let pass = form.elements.password
        let passc = form.elements.confirm_password
        let textpass = pass.value
        let textpassc = passc.value
        
        for (const el of [email, name, lname, phone, birth, pass, passc]) {
          el.setCustomValidity("");
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
          email.setCustomValidity("Enter a valid email.");
        }
        
        const namePattern = /^[\p{L}\p{M} '-]+$/u;
        
        if (!namePattern.test(name.value.trim())) {
          name.setCustomValidity("Enter your name using letters only.");
        }
        if (!namePattern.test(lname.value.trim())) {
          lname.setCustomValidity("Enter your last name using letters only.");
        }
        
        if (!/^\+213\d{9}$/.test(phone.value)) {
          phone.setCustomValidity("Use the format +213 followed by 9 digits.");
        }
        
        if (birth.value === "") {
          birth.setCustomValidity("Enter your date of birth.");
        } else if (new Date(birth.value) > new Date()) {
          birth.setCustomValidity("Date of birth can't be in the future.");
        }
        
        if (!/^.{8,32}$/.test(textpass)) {
          pass.setCustomValidity("Must be between 8 and 32 characters.");
        } else if (!/[0-9]/.test(textpass)) {
          pass.setCustomValidity("At least one number.");
        } else if (!/[A-Z]/.test(textpass)) {
          pass.setCustomValidity("At least one uppercase character.");
        } else if (!/[a-z]/.test(textpass)) { 
          pass.setCustomValidity("At least one lowercase character.");
        }
        if(textpass !== textpassc)
          passc.setCustomValidity("Must match the password.");

        if(!form.reportValidity()){
          event.preventDefault()
        }
      }
    )
    