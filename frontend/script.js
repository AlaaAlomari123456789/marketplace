// check that the two passwords are the same
const password = document.getElementById("newPassword") || document.getElementById("password");
const confirmation = document.getElementById("confirmation");

if (password && confirmation) {
    function checkMatch() {
        if (confirmation.value === password.value) {
            confirmation.setCustomValidity("");
        } else {
            confirmation.setCustomValidity("Passwords do not match");
        }
    }
    password.addEventListener("input", checkMatch);
    confirmation.addEventListener("input", checkMatch);
}

// ask before removing a product
document.querySelectorAll(".remove-form").forEach(function (form) {
    form.addEventListener("submit", function (event) {
        if (!confirm("Remove this product?")) {
            event.preventDefault();
        }
    });
});
