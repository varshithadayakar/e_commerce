<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Event Registration</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(120deg, #1d2671, #c33764);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .wrapper {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            padding: 35px;
            border-radius: 18px;
            width: 460px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        h2 {
            text-align: center;
            color: #fff;
            margin-bottom: 25px;
            letter-spacing: 1px;
        }

        .form-row {
            margin-bottom: 14px;
        }

        label {
            color: #eee;
            font-size: 14px;
            margin-bottom: 6px;
            display: block;
        }

        input,
        select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: none;
            outline: none;
            font-size: 14px;
        }

        input:focus,
        select:focus {
            box-shadow: 0 0 0 2px #ff7aa2;
        }

        .gender {
            display: flex;
            gap: 15px;
            color: #fff;
            margin-top: 5px;
        }

        .gender input {
            width: auto;
        }

        button {
            margin-top: 18px;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(120deg, #ff758c, #ff7eb3);
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>

<body>

    <div class="wrapper">
        <h2>Student Event Registration</h2>

        <form id="registrationForm">

            <div class="form-row">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>

            <div class="form-row">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-row">
                <label>Year</label>
                <select name="year" required>
                    <option value="">Select Year</option>
                    <option>1st Year</option>
                    <option>2nd Year</option>
                    <option>3rd Year</option>
                    <option>4th Year</option>
                </select>
            </div>

            <div class="form-row">
                <label>Department</label>
                <select name="dept" required>
                    <option value="">Select Department</option>
                    <option>CSE</option>
                    <option>ECE</option>
                    <option>EEE</option>
                </select>
            </div>

            <div class="form-row">
                <label>Phone</label>
                <input type="text" name="phone" required>
            </div>

            <div class="form-row">
                <label>Gender</label>
                <div class="gender">
                    <label><input type="radio" name="gender" value="Male" required> Male</label>
                    <label><input type="radio" name="gender" value="Female" required> Female</label>
                </div>
            </div>

            <div class="form-row">
                <label>Event Category</label>
                <select id="category" name="category" required onchange="loadEvents()">
                    <option value="">Select Category</option>
                    <option value="Technical">Technical</option>
                    <option value="Workshops">Workshops</option>
                    <option value="Non Technical">Non Technical</option>
                    <option value="Cultural">Cultural</option>
                    <option value="Sports">Sports</option>
                </select>
            </div>

            <div class="form-row">
                <label>Event Name</label>
                <select id="event_name" name="event_name" required onchange="toggleOtherEvent()">
                    <option value="">Select Event</option>
                </select>
            </div>

            <div class="form-row" id="otherEventRow" style="display:none;">
                <label>Other Event Name</label>
                <input type="text" name="other_event">
            </div>

            <button type="submit">Register Now</button>

        </form>
    </div>

    <script>
        function loadEvents() {
            const category = document.getElementById("category").value;
            const eventSelect = document.getElementById("event_name");

            eventSelect.innerHTML = "<option value=''>Select Event</option>";

            const events = {
                "Technical": ["Code Hunt", "Debugging Contest", "Hackathon"],
                "Workshops": ["AI Workshop", "Web Development"],
                "Non Technical": ["Quiz", "Treasure Hunt"],
                "Cultural": ["Dance", "Singing"],
                "Sports": ["Cricket", "Football"]
            };

            if (events[category]) {
                events[category].forEach(event => {
                    const option = document.createElement("option");
                    option.value = event;
                    option.textContent = event;
                    eventSelect.appendChild(option);
                });
            }

            const otherOption = document.createElement("option");
            otherOption.value = "Other";
            otherOption.textContent = "Other";
            eventSelect.appendChild(otherOption);
        }

        function toggleOtherEvent() {
            const eventSelect = document.getElementById("event_name");
            const otherRow = document.getElementById("otherEventRow");
            otherRow.style.display = (eventSelect.value === "Other") ? "block" : "none";
        }

        document.getElementById("registrationForm").addEventListener("submit", function (e) {
            e.preventDefault();

            fetch("auth/register.php", {
                method: "POST",
                body: new FormData(this)
            })
                .then(response => response.text())
                .then(data => {
                    if (data.trim() === "success") {
                        alert("Registered Successfully!");
                        window.location.href = "view.php";  // redirect after success
                    } else {
                        alert("Registration success!");
                    }
                })
                .catch(() => {
                    alert("Server Error!");
                });
        });
    </script>

</body>

</html>