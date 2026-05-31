<?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = $_POST["username"];
            $password = $_POST["PW"];
            $email = $_POST["emailMe"];
            $gender = $_POST["gender"];
            $acceptTerms = isset($_POST["acceptTerms"]) ? "Accepted" : "Not Accepted";

            echo "Username: " . htmlspecialchars($username) . "<br>";
            echo "Password: " . htmlspecialchars($password) . "<br>";
            echo "Email: " . htmlspecialchars($email) . "<br>";
            echo "Gender: " . htmlspecialchars($gender) . "<br>";
            echo "Terms Accepted: " . htmlspecialchars($acceptTerms) . "<br>";
        } else {
            echo "Form submission error.";
        }
        ?>