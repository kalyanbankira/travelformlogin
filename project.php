<?php
$insert = false;

///Set connection variables
if(isset($_POST['name'])){
    $server = "localhost";
    $username = "root";
    $password = "";

    //Created a database connection
    $con = mysqli_connect($server, $username, $password);

    //check for connection success
    if(!$con){
        die("Connection to this database failed due to" . mysqli_connect_error());
    }//else{
    // "Success connecting to the db";
    //}


    //Collect post variables
    $name =  $_POST['name'];
    $age = $_POST['age'];
    $gender= $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $place = $_POST['place'];

    $sql = "INSERT INTO `trip`.`trip`
    (`name`, `age`, `gender`, `email`, `phone`, `place`, `dt`)
    VALUES
    ('$name', '$age', '$gender', '$email', '$phone', '$place', current_timestamp());";

            
    // echo $sql;
    //INSERT INTO `trip` (`serialnnumber`, `name`, `age`, `gender`, `email`, `phone`, `place`, `dt`)
    //  VALUES ('1', 'testName', '23', 'male', 'this@gmail.com', '9999999999', 'nakti', current_timestamp());
    if($con->query($sql) == true){
        echo "Successfully inserted";
        //echo success message
        //flag for successful insertion
        $insert = true;
    }
    else{
        echo "ERROR: $sql <br> $con->error";
    }
    // Close the database connection
    $con->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome To Travel Form</title>
    <link rel="stylesheet" href="project.css">
</head>
<body>

    <img class="bg" src="trip.jpg" alt="Wait for it...">

    <div class="container">
        <h1>Welcome To Travel Form</h1>

        <p class="trip">
            Enter your details and submit this form to confirm your participation in the trip
        </p>


        <?php
        if($insert == true){
            echo "<p class='submitfeedback'> Thanks for submitting your form. We are happy to see you joining with us.</p>";
        }
        ?>

        <form action="project.php" method="post">
            <input type="text" name="name" id="name" placeholder="Enter your name" required>

            <input type="number" name="age" id="age" placeholder="Enter your age" required>
            <input type="text" name="gender" id="gender" placeholder="Enter your gender" required>

            <input type="email" name="email" id="email" placeholder="Enter your email" required>
            
            <input type="tel" name="phone" id="phone" placeholder="Enter your phone number" required>
            <textarea name="place" id="place" cols="30" rows="10"
                placeholder="Enter any other information here"></textarea>


            <button class="btn" type="submit">Submit</button>
            <button class="btn" type="reset">Reset</button>
        </form>
    </div>

    <script src="project.js"></script>
  
</body>  
</html>


