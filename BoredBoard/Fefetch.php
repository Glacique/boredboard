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
                    <td><?php echo htmlspecialchars($row["name"], ENT_QUOTES, 'UFT-8');?></td>
                    <td><?php echo htmlspecialchars($row["year"], ENT_QUOTES, 'UFT-8');?></td>
                    <td><?php echo htmlspecialchars($row["GPA"], ENT_QUOTES, 'UFT-8');?></td>
                </tr>
            <?php } ?>
        </table>
        <?php mysqli_close($conn);?>