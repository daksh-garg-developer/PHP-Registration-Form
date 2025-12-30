<?php include("connection.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM</title>
</head>

<body>
    <style>
        .body {
            background-color: yellowgreen
        }

        .container {
            width: 75vw;
            height: 80vh;
            border: 2px solid black;
            padding: 20px;
            margin: 20px;
            box-shadow: 5px 10px 18px #888888;
            /* position: relative; */
            display: grid;
            background-color: aqua
        }

        h1 {
            Background-color: red;
            margin: 10.44px;
            border: 2px solid black;
            padding: 1px;
            text-align: center;
            margin-right: -2.56px;
            margin-left: -2.56px;
        }
        .fname, .lname,.gender,.personal,.friend {
            margin: 40px;
            font-style: italic;
        }

        div.btn {
            margin: 40px;
            /* background-color: red; */
        }
    </style>
    <div class="container">
        <form action="" method="post">
        <h1>Bharde Mitrr Kimme na hove</h1>
        <div class="first_name">
            First Name <input type="text" name="first_name" placeholder="Enter your first name">
        </div>
        <div class="last_name">
            Last Name <input type="text" name="last_name" placeholder="Enter your last name">
        </div>
        <div class="gender">
            <select name="gender" id="">
                <option value="">select</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="crush_name">
            <input type="text" name="crush_name" placeholder="Enter your crush name">
        </div>
        <div class="best_friend_name">
            <input type="text" name="best_friend_name" placeholder="Enter your best friend name">
        </div>
        <div class="checkbox">
            <input type="checkbox">Agree to terms and conditions
        </div>
        <div class="btn">
            <b>Click Here-></b><input type="Submit" name="submit_btn" value="Submit">
        </div>
        </form>
    </div>

</body>

</html>
<?php
if (isset($_POST['submit_btn'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $gender = $_POST['gender'];
    $crush_name = $_POST['crush_name'];
    $_best_friend_name = $_POST['best_friend_name'];
    // Process the form data as needed
    echo "Form submitted successfully!";
}
else {
    echo "Form not submitted.";
}
$_query="INSERT INTO form_first(First_name, Last_name, Gender, Crush_name, Best_friend_name) VALUES ('$first_name', '$last_name', '$gender', '$crush_name', '$_best_friend_name')";
  $data=mysqli_query($conn, $_query);
  
  if($data){
    echo "Data inserted into database";
  }
  else{
    echo "Failed to insert data into database";
  }
?>
