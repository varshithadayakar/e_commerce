window.onload = function () {

    const params = new URLSearchParams(window.location.search);

    if (params.get("success")) {
        alert("Registration Successful ✅");
    }

    if (params.get("error")) {
        alert("Registration Failed ❌");
    }
}