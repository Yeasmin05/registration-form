// validate.js — client-side checks (ID + DOB)
function validateForm() {
  const fullName = document.querySelector('input[name="full_name"]').value.trim();
  const idNumber = document.querySelector('input[name="id_number"]').value.trim();
  const email    = document.querySelector('input[name="email"]').value.trim();
  const dob      = document.querySelector('input[name="dob"]').value;
  const password = document.querySelector('input[name="password"]').value;

  const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,}$/i;
  const idPattern    = /^[A-Za-z0-9._-]{4,20}$/;

  if (!fullName || !idNumber || !email || !dob || !password) {
    alert("All fields are required.");
    return false;
  }
  if (!idPattern.test(idNumber)) {
    alert("ID Number must be 4–20 characters (letters, numbers, dash, underscore, dot).");
    return false;
  }
  if (!emailPattern.test(email)) {
    alert("Invalid email address.");
    return false;
  }
  if (password.length < 6) {
    alert("Password must be at least 6 characters.");
    return false;
  }
  return true;
}
