let attempts = 0;
let locked = false;
let lockTime;

function validateLogin() {
    const user = document.getElementById("username").value.trim();
    const pass = document.getElementById("password").value.trim();
    const msg = document.getElementById("message");

    if (locked) {
        msg.innerHTML = "You are locked for 5 minutes.";
        return false;
    }

    if (user === "" || pass === "") {
        msg.innerHTML = "Please fill in both fields.";
        return false;
    }

    if (user === "AIUB" && pass === "$student") {
        msg.innerHTML = "Successfully Logged In";
        attempts = 0;
        return false;
    } else {
        attempts++;
        if (attempts === 1) {
            msg.innerHTML = "You have 3 attempts left.";
        } else if (attempts === 2) {
            msg.innerHTML = "You have 2 attempts left.";
        } else if (attempts === 3) {
            msg.innerHTML = "You have 1 attempt left. You are locked for 5 minutes.";
            locked = true;
            lockTime = setTimeout(() => {
                locked = false;
                attempts = 0;
                msg.innerHTML = "You can try again now.";
            }, 5 * 60 * 1000);
        }
        return false;
    }
}