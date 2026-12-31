<?php
$conn = mysqli_connect('localhost','root','');
if (!$conn)
    die ('DB connection failed.');

mysqli_query($conn,'CREATE DATABASE IF NOT EXISTS hotel');
$conn = mysqli_connect('localhost','root','','hotel');
if(!$conn)
    die ('DB connection failed.');

mysqli_query($conn,"CREATE TABLE IF NOT EXISTS hotel_room
(id INT AUTO_INCREMENT PRIMARY KEY,
room_number INT UNIQUE,
room_type VARCHAR(255),
floor_number INT,
bed_count INT,
nightly_rate INT,
room_status VARCHAR(255),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

if(isset($_POST['insert']))
    {
        $roomNumber = $_POST['room_number'];
        $roomType = $_POST['room_type'];
        $floorNumber = $_POST['floor_number'];
        $bedCount = $_POST['bed_count'];
        $nightlyRate = $_POST['nightly_rate'];
        $roomStatus = $_POST['room_status'];
       
        if(empty($roomType)||$nightlyRate <= 0){
            echo 'please valid room details.';
        }
        else{
            $sql = "INSERT INTO hotel_room (
            room_number,room_type,floor_number,bed_count,nightly_rate,room_status)
            VALUES($roomNumber,'$roomType',$floorNumber,$bedCount,$nightlyRate,'$roomStatus')";
        
        if(mysqli_query($conn , $sql))
            echo 'room insert successfully.<br>';
        
        else
            echo 'room already exists.<br>';
        
        }
    }

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $newStatus = $_POST['new_status'];

    $check = mysqli_query($conn,"SELECT * FROM hotel_room WHERE id = $id");
    if(mysqli_num_rows($check) == 0){
        echo 'ID does not exists.';
    }
    else{
        mysqli_query($conn,"UPDATE hotel_room SET room_status = '$newStatus' WHERE id = $id");
        $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM hotel_room WHERE id = $id"));
        echo 'update table:';
        echo $row['id'] . ' | ' . $row['room_number'] . ' | ' . $row['room_type'] . ' | ' . $row['room_status'] . '<br>';
        // echo $row['id'] . ' | ' . $row['room_number'] . ' | ' . $row['room_type'] . ' | ' . $row['room_status'] . '<br>';
    }
}
?>
<h3> insert hotel reservation </h3>
<form method = "POST">
    room number:<input type = "number" name = "room_number">
    room type:<input type="text" name = "room_type">
    floor number:<input type="number" name = "floor_number">
    bed count:<input type="number" name="bed_count">
    nightly rate:<input type = "number" name ="nightly_rate">
    room status:
    <select name="room_status">
        <option>available</option>
        <option>Occupied</option>
        <option>Maintenance</option>
    </select>
    <input type = "submit" name="insert" value = "insert room">
</form>

<h3> update hotel reservation </h3>
<form method = "POST">
    id:<input type="number" name="id">
    new status:
    <select name="new_status">
        <option>available</option>
        <option>Occupied</option>
        <option>Maintenance</option>
    </select>
    <input type = "submit" name="update" value = "update room">
</form>

<table border = "1">
    <tr>
        <th>id</th>
        <th>room number</th>
        <th>room type</th>
        <th>floor number</th>
        <th>bedcount</th>
        <th>nightlyRate</th>
        <th>room status</th>
        <th>create at</th>
    </tr>
    <?php
    $result = mysqli_query($conn, 'SELECT * FROM hotel_room');
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<tr>';
        echo '<td>' . $row['id'] . '</td>';
        echo '<td>' . $row['room_number'] . '</td>';
        echo '<td>' . $row['room_type'] . '</td>';
        echo '<td>' . $row['floor_number'] . '</td>';
        echo '<td>' . $row['bed_count'] . '</td>';
        echo '<td>' . $row['nightly_rate'] . '</td>';
        echo '<td>' . $row['room_status'] . '</td>';
        echo '<td>' . $row['created_at'] . '</td>';
        echo '</tr>';
    }
    ?>
</table>