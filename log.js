
// document.addEventListener("DOMContentLoaded", function () {
//     alert("Welcome to Dream Agency ! please Contact us if you have any problem .");
// });



function showForm(formId) {
    document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
    document.getElementById(formId).classList.add("active");
}