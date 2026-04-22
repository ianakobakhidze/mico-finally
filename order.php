<?php
include 'data.php';
include 'functions.php';
include 'components.php';
?>


<?php


$data = [
    'name' => $_POST['inputPatientName'] ?? '',
    'doctor' => $_POST['inputDoctorName'] ?? '',
    'department' => $_POST['inputDepartmentName'] ?? '',
    'phone' => $_POST['inputPhone'] ?? '',
    'symptoms' => $_POST['inputSymptoms'] ?? '',
    'date' => $_POST['inputDate'] ?? ''
];


?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Success</title>
</head>
<body>


<h1 style="text-align:center; margin-top:100px; font-size:40px; color:green;">
    YOUR ORDER IS RECEIVED
</h1>

<p><strong>Patient Name:</strong> <?php echo $data['name']; ?></p>
<p><strong>Doctor:</strong> <?php echo $data['doctor']; ?></p>
<p><strong>Department:</strong> <?php echo $data['department']; ?></p>
<p><strong>Phone:</strong> <?php echo $data['phone']; ?></p>
<p><strong>Symptoms:</strong> <?php echo $data['symptoms']; ?></p>
<p><strong>Date:</strong> <?php echo $data['date']; ?></p>

</body>
</html>
