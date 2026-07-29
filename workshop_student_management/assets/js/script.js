function confirmDelete(){return confirm("Are you sure you want to delete this student?");}
const form=document.getElementById("registerForm");
if(form){form.addEventListener("submit",e=>{const p=document.getElementById("password").value;const c=document.getElementById("confirm_password").value;if(p!==c){e.preventDefault();alert("Passwords do not match");}})}