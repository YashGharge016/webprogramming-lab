const form = document.getElementById("contactForm");

form.addEventListener("submit", (event) => {
    event.preventDefault();

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const message = document.getElementById("message").value.trim();

    document.getElementById("nameError").textContent = "";
    document.getElementById("emailError").textContent = "";
    document.getElementById("messageError").textContent = "";
    document.getElementById("successMsg").textContent = "";

    let isValid = true;

    if (name === "") {
        document.getElementById("nameError").textContent = "Name is required";
        isValid = false;
    }

    if (email === "") {
        document.getElementById("emailError").textContent = "Email is required";
        isValid = false;
    } else if (!email.includes("@")) {
        document.getElementById("emailError").textContent = "Invalid email format";
        isValid = false;
    }

    if (message === "") {
        document.getElementById("messageError").textContent = "Message cannot be empty";
        isValid = false;
    }

    if (isValid) {
        document.getElementById("successMsg").textContent =
            "Form submitted successfully!";
        form.reset();
    }
});


