<?php  include ("connection.php"); ?>
<?php
     if(isset($_POST['submit'])){
        $employee_name = $_POST['employeeName'];
        $task_title = $_POST['taskName'];
        $task_description = $_POST['description'];
        $task_status = $_POST['status'];
        $task_assign_date = $_POST['createdDate'];

       $query = "INSERT INTO tasks (name,taskName, description, status, createdDate)
                 VALUES ('$employee_name','$task_title', '$task_description', '$task_status', '$task_assign_date')";
                  
        $query_run = mysqli_query($conn, $query);

        if($query_run){
            header("Location: index.php");
            exit();
        }
        else{
            echo "Failed to add task";
        }
     }
?>