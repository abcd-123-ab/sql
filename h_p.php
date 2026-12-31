<?php
$conn = mysqli_connect('localhost' , 'root' , '');
if(!$conn)
    die("DB connection failed.");

mysqli_query($conn,"CREATE DATABASE IF NOT EXISTS hotel_d");
$conn = mysqli_connect('localhost' , 'root' , '','hotel_d');
if(!$conn)
    die("DB connection failed.");

mysqli_query($conn,"CREATE TABLE IF NOT EXISTS hotel_t(
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number INT UNIQUE,
    room_type VARCHAR(255),
    floor_number INT,
    bed_count INT,
    nightly_rate INT,
    room_status VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

if(isset($_POST['insert'])){
    $roomnumber=$_POST['room_number'];
    $roomtype=$_POST['room_type'];
    $floornumber=$_POST['floor_number'];
    $bedCount = $_POST['bed_count'];
    $nightlyRate = $_POST['nightly_rate'];
    $roomStatus = $_POST['room_status'];

    if(empty($roomtype) || $nightlyRate <= 0){
        echo "please enter valid room details.";
    }else{
        $sql = "INSERT INTO hotel_t(room_number,room_type,floor_number,bed_count,nightly_rate,room_status)
        VALUES('$roomnumber','$roomtype','$floornumber','$bedCount','$nightlyRate','$roomStatus')";

        if(mysqli_query($conn,$sql))
            echo 'room insert successfully.';
        else
            echo 'room not exits.';
        
    }

}

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $new_status = $_POST['new_status'];

    $check = mysqli_query($conn,"SELECT * FROM hotel_t WHERE id = $id");
    if(mysqli_num_rows($check) == 0){
        echo 'room id does not exits.';
    }
    else{
        mysqli_query($conn,"UPDATE hotel_t SET room_status = '$new_status' WHERE id = $id");
        $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM hotel_t WHERE id = $id"));
        echo "update room:";
        echo $row['id'] . '|' . $row['room_status'] . ' | ' . $row['room_number'] . " | " . $row['room_type'] . '<br>' ;
     }
}
?>
<h3>insert</h3>
<form method = "post">
    room number:<input type='number' name='room_number'><br>
    room type:<input type='text' name='room_type'><br>
    floor number:<input type='number' name='floor_number'><br>
    bed count:<input type='number' name='bed_count'><br>
    nioghtly rate:<input type='number' name='nightly_rate'><br>
    room status: <select name = 'room_status'>
        <option>available</option>
        <option>occupied</option>
        <option>Maintenance</option>
    </select>
    <input type='submit' name='insert' value='insert data'>
</form>

<h3> update</h3>
<form method = 'post'>
    id:<input type = 'number' name = 'id'><br>
    room status: <select name = 'new_status'>
        <option>available</option>
        <option>occupied</option>
        <option>Maintenance</option>
    </select>
    <input type = 'submit' name = 'update' value = 'update data'>
</form>
