<?php

// Start the session to store user data
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $response = array(
        'status' => 'logged_in',
        'user_id' => $_SESSION['user_id'],
        'username' => $_SESSION['username']
    );
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the form data is valid
    if (isset($_POST['username']) && isset($_POST['password']) && isset($_POST['confirm_password'])) {
        // Sanitize the input data
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
        $confirm_password = filter_var($_POST['confirm_password'], FILTER_SANITIZE_STRING);

        // Check if the password and confirm password match
        if ($password == $confirm_password) {
            // Hash the password using password_hash()
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Prepare the SQL query to insert the user data
            $stmt = $mysqli->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hashed_password);

            // Execute the query
            if ($stmt->execute()) {
                // If the user is registered successfully, return a JSON response
                $response = array(
                    'status' => 'registered',
                    'message' => 'User registered successfully'
                );
                echo json_encode($response);
            } else {
                // If there's an error, return a JSON response with the error message
                $response = array(
                    'status' => 'error',
                    'message' => 'Error registering user'
                );
                echo json_encode($response);
            }
        } else {
            // If the password and confirm password don't match, return a JSON response with an error message
            $response = array(
                'status' => 'error',
                'message' => 'Passwords do not match'
            );
            echo json_encode($response);
        }
    } else {
        // If the form data is not valid, return a JSON response with an error message
        $response = array(
            'status' => 'error',
            'message' => 'Invalid form data'
        );
        echo json_encode($response);
    }
}

// Check if the user is trying to login
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the form data is valid
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input data
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Prepare the SQL query to select the user data
        $stmt = $mysqli->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);

        // Execute the query
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if the user exists
        if ($result->num_rows > 0) {
            // Get the user data
            $user_data = $result->fetch_assoc();

            // Verify the password using password_verify()
            if (password_verify($password, $user_data['password'])) {
                // If the password is correct, start a session and store the user data
                $_SESSION['user_id'] = $user_data['id'];
                $_SESSION['username'] = $user_data['username'];

                // Return a JSON response with the user details
                $response = array(
                    'status' => 'logged_in',
                    'user_id' => $_SESSION['user_id'],
                    'username' => $_SESSION['username']
                );
                echo json_encode($response);
            } else {
                // If the password is incorrect, return a JSON response with an error message
                $response = array(
                    'status' => 'error',
                    'message' => 'Incorrect password'
                );
                echo json_encode($response);
            }
        } else {
            // If the user doesn't exist, return a JSON response with an error message
            $response = array(
                'status' => 'error',
                'message' => 'User not found'
            );
            echo json_encode($response);
        }
    } else {
        // If the form data is not valid, return a JSON response with an error message
        $response = array(
            'status' => 'error',
            'message' => 'Invalid form data'
        );
        echo json_encode($response);
    }
}

// Check if the user is trying to logout
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log out the user
    session_destroy();

    // Return a JSON response with a success message
    $response = array(
        'status' => 'logged_out',
        'message' => 'User logged out successfully'
    );
    echo json_encode($response);
}

// Close the database connection
$mysqli->close();

?>