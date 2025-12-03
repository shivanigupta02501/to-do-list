<?php include ("connection.php");?>

<?php
    if(isset($_GET['id'])){
        $task_id = $_GET['id'];

        $query = "DELETE FROM tasks WHERE id='$task_id'";
        $query_run = mysqli_query($conn, $query);

        if($query_run){
            header("Location: index.php");
            exit();
        }
        else{
            header("Location: index.php");
        }
            
    }

?>