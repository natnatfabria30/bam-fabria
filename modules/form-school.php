<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "school_db"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FORM SCHOOL - Admission Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-5">

<div class="container">
  <div class="col-lg-12 mt-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="card-title text-center mb-4 text-primary">FORM SCHOOL - Admission Form</h4>

        <form method="POST" action="">
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Full Name</label>
            <div class="col-sm-9">
              <input type="text" name="fullname" class="form-control" placeholder="Enter full name" required>
            </div>
          </div>

          <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Date of Birth</label>
            <div class="col-sm-9">
              <input type="date" name="dob" class="form-control" required>
            </div>
          </div>

          <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Gender</label>
            <div class="col-sm-9">
              <select name="gender" class="form-select" required>
                <option value="">Select Gender</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Grade Level</label>
            <div class="col-sm-9">
              <select name="grade" class="form-select" required>
                <option value="">Select Grade</option>
                <option>Grade 1</option>
                <option>Grade 2</option>
                <option>Grade 3</option>
                <option>Grade 4</option>
                <option>Grade 5</option>
                <option>Grade 6</option>
                <option>Junior High</option>
                <option>Senior High</option>
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Guardian's Name</label>
            <div class="col-sm-9">
              <input type="text" name="guardian" class="form-control" placeholder="Enter guardian's name" required>
            </div>
          </div>

          <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Contact Number</label>
            <div class="col-sm-9">
              <input type="tel" name="contact" class="form-control" placeholder="Enter contact number" required pattern="[0-9]{11}">
              <small class="text-muted">Format: 11 digits (e.g. 09123456789)</small>
            </div>
          </div>

          <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Address</label>
            <div class="col-sm-9">
              <textarea name="address" rows="3" class="form-control" placeholder="Enter address" required></textarea>
            </div>
          </div>

          <div class="text-center">
            <button type="submit" name="submit" class="btn btn-primary px-4">Submit Application</button>
          </div>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $fullname = $conn->real_escape_string($_POST['fullname']);
            $dob = $conn->real_escape_string($_POST['dob']);
            $gender = $conn->real_escape_string($_POST['gender']);
            $grade = $conn->real_escape_string($_POST['grade']);
            $guardian = $conn->real_escape_string($_POST['guardian']);
            $contact = $conn->real_escape_string($_POST['contact']);
            $address = $conn->real_escape_string($_POST['address']);

            $sql = "INSERT INTO students (fullname, dob, gender, grade, guardian, contact, address)
                    VALUES ('$fullname', '$dob', '$gender', '$grade', '$guardian', '$contact', '$address')";

            if ($conn->query($sql) === TRUE) {
                echo "<div class='alert alert-success mt-4'>";
                echo "<h5>Application Submitted Successfully!</h5>";
                echo "<p><strong>Full Name:</strong> $fullname</p>";
                echo "<p><strong>Date of Birth:</strong> $dob</p>";
                echo "<p><strong>Gender:</strong> $gender</p>";
                echo "<p><strong>Grade Level:</strong> $grade</p>";
                echo "<p><strong>Guardian's Name:</strong> $guardian</p>";
                echo "<p><strong>Contact Number:</strong> $contact</p>";
                echo "<p><strong>Address:</strong> $address</p>";
                echo "</div>";
            } else {
                echo "<div class='alert alert-danger mt-4'>Error: " . $conn->error . "</div>";
            }
        }
        $conn->close();
        ?>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>