function validateForm() {
  let user = document.getElementById("username").value.trim();
  let pass = document.getElementById("password").value.trim();

  if (user === "" || pass === "") {
    alert("Please fill in both username and password!");
    return false;
  }
  return true;
}

function validateRegister() {
  let user = document.getElementById("reg-username").value.trim();
  let pass = document.getElementById("reg-password").value.trim();
  let confirm = document.getElementById("reg-confirm").value.trim();

  if (user === "" || pass === "" || confirm === "") {
    alert("Please fill in all fields!");
    return false;
  }
  if (pass !== confirm) {
    alert("Passwords do not match!");
    return false;
  }
  return true;
}