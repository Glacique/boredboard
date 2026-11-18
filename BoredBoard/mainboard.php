<?php
session_start();
/* connects to SQL through Fefetch */
require_once "Fefetch.php";

$student_id = $_SESSION["student_id"];

$sql = "SELECT email FROM students WHERE id = $student_id";
$result = mysqli_query($conn, $sql);
$student_email = mysqli_fetch_assoc($result);

/* grabs all important class data, primarily for calendar and grades*/
$sql_schedule = "SELECT c.class_name, c.teacher, s.weekday, s.start_time, s.end_time
                 FROM class_schedule s
                 JOIN classes c ON s.class_id = c.id
                 WHERE c.student_id = $student_id
                 ORDER BY s.start_time";

$result = mysqli_query($conn, $sql_schedule);
$schedule = [];
while ($row = mysqli_fetch_assoc($result)) {
    $schedule[$row["weekday"]][] = $row;
}
/* same exact thing for the assignment data, its being grabbed and organized in an array */
$sql_assignments = "SELECT a.title, a.description, a.due_date, c.class_name
                    FROM assignments a
                    JOIN classes c ON a.class_id = c.id
                    WHERE c.student_id = $student_id
                    ORDER BY a.due_date";

$assignment_result = mysqli_query($conn, $sql_assignments);
$assignments = [];

while ($row = mysqli_fetch_assoc($assignment_result)) {
    $day = date("l", strtotime($row["due_date"]));
    $assignments[$day][] = $row; 
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<link rel="stylesheet" href="mainboardstyle.css">

<body>    

    <header class = "site-header">
        <h1 class="logo">
            <span>bored</span>
            <span>board</span>
        </h1>
        <div class="header-right">
            <p><?php echo($student_email["email"])?></p>
            <a href="index.html">Log Out</a>
        </div> 
    </header>

    <top-row>
        
        <div class="outlook panel">
            <h1>OutLook</h1>

            <div class="outlook-content stack">
                <div style="height: 100px; overflow: auto; border: 1px solid #ccc;">
                <div class="email-preview content-card">
                    <div class="email-info space">
                        <strong>New Emails</strong>
                        <small>Yesterday</small>
                    </div>
                    <h5>New Grade Posted</h5>
                    <small>Your instructor has posted a new grade...</small>
                </div> 
                </div>
                <div class="email-preview content-card">
                    <div class="email-info space">
                        <strong>Prof. Johnson</strong>
                        <small>Yesterday</small>
                    </div>
                    <h5>Lecture Materials</h5>
                    <small>This week's lecture slides are now available...</small>
               
                </div>
            </div>
        </div>   

        <div class="weekdays">

            <?php
            //shorterning all day names to what is displayed on calendar
            $days = ["Sunday" => "Sun", "Monday" => "Mon", "Tuesday" => "Tue", "Wednesday" => "Wed", "Thursday" => "Thur", "Friday" => "Fri", "Saturday" => "Sat"];

                foreach ($days as $day => $shortDay) {
                    //just taking the data in sql and outputting it for each day, if there is data to be presented.
                    ?>
                        <div class="day">
                            <h1><?php echo $shortDay; ?></h1> 
                            <?php
                            if (isset($schedule[$day])) {
                                foreach ($schedule[$day] as $class) {
                                    //prints class name, and underneat the start time, hyphen, finish time.
                            ?>
                                <div class="schedule-card">
                                    <strong><?php echo htmlspecialchars($class["class_name"]); ?></strong><br>
                                    <small> <?php echo date("g:i A", strtotime($class["start_time"])); ?> - <?php echo date("g:i A", strtotime($class["end_time"])); ?></small>
                                </div>

                            <?php
                                }
                            }
                            if (isset($assignments[$day])) {
                                foreach ($assignments[$day] as $work) {
                                    //prints class name, and underneat the start time, hyphen, finish time.
                            ?>
                                <div class="assignment-card">
                                    <strong><?php echo htmlspecialchars($work["title"]); ?></strong><br>
                                    <small> <?php echo htmlspecialchars($work["class_name"]); ?></small><br>
                                    <small><?php echo date("g:i A", strtotime($work["due_date"])); ?></small>
                                </div>

                            <?php
                                }
                            }
                            ?>

                        </div>

                    <?php
                }
            ?>

        </div>
        

        <div class="grades panel">
            <h1>Classes</h1>
            <?php
                include "Fefetch.php";
                $student_id = $_SESSION["student_id"];

                $sql = "SELECT GPA FROM students WHERE id = $student_id";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                
                echo ("GPA: ");
                echo $row["GPA"];
            ?>  
            <form action="Fefetch.php" method="POST"></form>

            <div class="grade-card">
                <h2>MATH 217</h2>
                <p>Ian Stra Ucktor</p>
                <h2>B+</h2>
            </div>

            <div class="grade-card">
                <h2>CMST 191</h2>
                <p>Tia Cher</p>
                <h2>A</h2>
            </div>

            <div class="grade-card">
                <h2>SE 250</h2>
                <p>Prophe S. Orr</p>
                <h2>A-</h2>
            </div>

            <div class="grade-card">
                <h2>CSCI 212</h2>
                <p>Ed U. Cater</p>
                <h2>A</h2>
            </div>
        </div>

    </top-row>

    <bottom-row>
        
        <div class="announcements panel">
                <h2>Announcements</h2>
                <div style="height: 100px; overflow: auto; border: 1px solid #ccc;">`
                <div class="announcement-card content-card">
                    <div class="announcement-header">
                        <strong>Math 217 Announcement</strong>
                        <small>Today, 9:13 AM</small>
                    </div>
                    <h5>No class this afternoon</h5>
                    <small>Today is Labor Day and we will not be meeting...</small>
                </div> 
                </div>


        </div>

        <div class="pinboard panel">
            <h2>Your Pin Board</h2>

            <div class="pinboard-content">
                <div class="pin content-card">
                <h4>Study</h4>
                <p>Review chapters 4 through 6 for the chemistry exam</p>
            </div>

            <div class="pin content-card">
                <h4>Resource</h4>
                <p>Link to useful course material</p>
            </div>
        </div>
        </div>



        <div class="discussions">

            <div class="discussion-section panel">
                <h2>Active Discussions</h2>

                <div class="discussion-content stack">

                    <div class="discussion-card content-card">
                        <div class="discussion-info space">
                            <strong>CSCI 212</strong>
                            <small>2 hours ago</small>
                        </div>
                        <h5>Chapter 5 Review</h5>
                        <small>Sarah commented on your discussion...</small>
                    </div>

                    <div class="discussion-card content-card">
                        <div class="discussion-info space">
                            <strong>SE 250</strong>
                            <small>Yesterday</small>
                        </div>
                        <h5>Project Planning</h5>
                        <small>3 new replies in this discussion...</small>
                    </div>

                </div>
            </div>
        </div>



    </bottom-row>


</body>
</html>
