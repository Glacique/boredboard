<?php
$conn = mysqli_connect("localhost", "root", "", "students");
        if(!$conn){
            die("Connection failed:" . mysqli_connect_error());
        }
        $sql = "SELECT id, name, email, year, GPA FROM students";

        $result = mysqli_query($conn, $sql);
?>
        <table border="1">
            <tr><th>Name</th><th>year</th><th>GPA</th></tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row["name"];?></td>
                    <td><?php echo $row["year"];?></td>
                    <td><?php echo $row["GPA"];?></td>
                </tr>
            <?php } ?>
        </table>
        <?php mysqli_close($conn);?>