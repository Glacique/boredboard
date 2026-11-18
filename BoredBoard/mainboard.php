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
$sql_assignments = "SELECT a.id, a.title, a.description, a.due_date, a.completed, c.class_name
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

$sql_classes = "SELECT class_name, teacher, grade FROM classes WHERE student_id = $student_id ORDER BY id";

$class_result = mysqli_query($conn, $sql_classes);



?>


          <?php
                $conn = new mysqli("localhost", "root", "", "students");
                if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
                }
                
                $result = $conn->query("SELECT * FROM posts");
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
                    $stmt->bind_param("ss", $_POST["title"], $_POST["content"]);
                    $stmt->execute();

                    // Reload the page so refreshing doesn't add the post twice
                    header("Location: " . $_SERVER["PHP_SELF"]);
                exit;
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
<script src="theme.js"></script>

<body>    

    <header class = "site-header">
        <h1 class="logo">
            <span>bored</span>
            <span>board</span>
        </h1>
        <div class="header-right">
            <div class="theme-picker">
                <label>Board <input type="color" data-var="--board"></label>
                <label>Back <input type="color" data-var="--back"></label>
                <label>Accent <input type="color" data-var="--accent"></label>
                <button type="button" id="theme-reset">Reset</button>
            </div>
            <p><?php echo($student_email["email"])?></p>
            <a href="index.html">Log Out</a>
        </div> 
    </header>

    <top-row>
        
        <div class="outlook panel">
            <h1>OutLook</h1>
            <div style="height: 250px; overflow: auto; border: 1px solid #ccc;">
            <div class="outlook-content stack">
                
                <div class="email-preview content-card">
                    <div class="email-info space">
                        <strong>New Emails</strong>
                        <small>Yesterday</small>
                    </div>
                    <h5>New Grade Posted</h5>
                    <small>Your instructor has posted a new grade...</small>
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
                                <form method="POST" action="complete_assignment.php" class="assignment-form">
                                    <input type="hidden" name="assignment_id" value="<?php echo (int)$work["id"]; ?>">
                                    <button type="submit" class="assignment-card <?php echo $work["completed"] ? "done" : ""; ?>"
                                            title="<?php echo $work["completed"] ? "Click to mark not complete" : "Click to mark complete"; ?>">
                                        <strong><?php echo $work["completed"] ? "✓ " : ""; ?><?php echo htmlspecialchars($work["title"]); ?></strong><br>
                                        <small> <?php echo htmlspecialchars($work["class_name"]); ?></small><br>
                                        <small><?php echo date("g:i A", strtotime($work["due_date"])); ?></small>
                                    </button>
                                </form>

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
            
            while ($class = mysqli_fetch_assoc($class_result)) {
                ?>
                    <div class="grade-card">
                        <h2><?php echo htmlspecialchars($class["class_name"]); ?></h2>
                        <p><?php echo htmlspecialchars($class["teacher"]); ?></p>
                        <h2><?php echo htmlspecialchars($class["grade"] ?? "—"); ?></h2>
                    </div>

                <?php
            }
                ?>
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
            <?php
                $result = $conn->query("SELECT * FROM posts ORDER BY id DESC");
            ?>
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                    <title>Posts</title>
                    <style>
                        form { background: white; padding: 5px; border-radius: 8px; max-width: 200px;
                        margin: 20 0 0px auto; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
                        input, textarea {width: 100%; margin-top: 10px; padding: 3px; box-sizing: border-box;}
                        .container {display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;}
                        .card {background: white; width: 200px; padding: 5px; border-radius: 8px;}
                    </style>
            </head>
                <body>
                    <h1>Posts</h1>

    <form method="POST">
        <input type="text" name="title" placeholder="Title" required>
        <textarea name="content" placeholder="Content" required></textarea>
        <button type="submit">Add Post</button>
    </form>

    <div class="container">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <h3><?= htmlspecialchars($row["title"]) ?></h3>
                <p><?= htmlspecialchars($row["content"]) ?></p>
            </div>
        <?php endwhile; ?>
    </div>
                </body>
            </html>
            <?php $conn->close(); ?>    
        </div>

        <div class="discussions">

            <details class="discussion-section panel" open>
                <summary><h2>Active Discussions</h2></summary>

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
            </details>
        </div>



    </bottom-row>


</body>
</html>
