<?php
$conn = mysqli_connect('localhost','root','');
if(!$conn)
    echo('DB connection failed.');

mysqli_query($conn , 'CREATE DATABASE IF NOT EXISTS movie');
$conn = mysqli_connect('localhost','root','','movie');
if(!$conn)
    echo('DB connection failed.');

mysqli_query($conn , "CREATE TABLE IF NOT EXISTS movie_t (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255),
    customer_email VARCHAR(255),
    movie_title VARCHAR(255),
    show_date VARCHAR(255),
    show_time VARCHAR(255),
    number_of_seats INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

if(isset($_POST['insert'])){
    $customerName = $_POST['customer_name'];
    $customeremail = $_POST['customer_email'];
    $movieTitle = $_POST['movie_title'];
    $showDate = $_POST['show_date'];
    $showTime = $_POST['show_time'];
    $Seat = $_POST['number_of_seats'];

    if(empty($customerName) || empty($customeremail) || empty($movieTitle) || empty($showDate) || empty($showTime) || $Seat <= 0)
        {
            echo 'Enter valid reservation details.';
        }
    else{
        mysqli_query($conn,"INSERT INTO movie_t (
            customer_name,customer_email,movie_title,show_date,show_time,number_of_seats)
            VALUES('$customerName','$customeremail','$movieTitle','$showDate','$showTime',$Seat)");
            echo 'Reservation successful.';
}

}

if(isset($_POST['delete'])){
    $id = $_POST['id'];
    mysqli_query($conn , "DELETE FROM movie_t WHERE id = $id");
    echo 'delete record succcessful.';
}
?>

<h3> Movie insert</h3>
<form method = "POST">
    customer name:<input type = "text" name = "customer_name">
    customer email:<input type = "text" name = "customer_email">
    movie title:<input type = "text" name = "movie_title">
    show date:<input type = "text" name = "show_date">
    show time:<input type = "text" name = "show_time">
    seat: <input type = "number" name = "number_of_seats">
    <input type = "submit" name = "insert"  value = "insert movie">
</form>

<h3>movie delete</h3>
<form method = "POST">
    id : <input type = "number" name = "id">
    <input type = "submit" name = "delete" value = "delete movie">
</form>

<h3>all reservation</h3>
<table border = "1">
    <tr>
        <th>ID</th>
        <th>name</th>
        <th>email</th>
        <th>title</th>
        <th>date</th>
        <th>time</th>
        <th>seat</th>
        <th>create</th>
    </tr>

    <?php
    $result = mysqli_query($conn,'SELECT * FROM movie_t');
    while($row = mysqli_fetch_assoc($result)){
        echo  '<tr>';
        echo  '<td>' . $row['id'] . '</td>';
        echo  '<td>' . $row['customer_name'] . '</td>';
        echo  '<td>' . $row['customer_email'] . '</td>';
        echo  '<td>' . $row['movie_title'] . '</td>';
        echo  '<td>' . $row['show_date'] . '</td>';
        echo  '<td>' . $row['show_time'] . '</td>';
        echo  '<td>' . $row['number_of_seats'] . '</td>';
        echo  '<td>' . $row['created_at'] . '</td>';
        echo '</tr>';
    }
    ?>
</table>


