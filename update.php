<?php include ("header-footer/header.php"); ?>
<?php include ("connection.php");?>

<?php
    if(isset($_GET['id'])){
        $task_id = $_GET['id'];

        $query = "SELECT * FROM tasks WHERE id='$task_id'";
        $query_run = mysqli_query($conn, $query);

        if(mysqli_num_rows($query_run) > 0){
            $task = mysqli_fetch_array($query_run);
        }
    }

?>

<div class="container hero-section mt-4 mb-4">
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <h2>Task Update Form</h2>
                </div>
                <div class="card-body">
                    <form action="" method="post">
                    <!-- Hidden ID -->
                    <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
                    <div class="mb-3">
                        <label for="name" class="form-label">Employee Name</label>
                        <input type="text" class="form-control" placeholder="Enter Employee Name" id="name" name="employeeName" value="<?php echo $task['name']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="title" class="form-label">Task Title</label>
                        <input type="text" class="form-control" placeholder="Enter task title" id="title" name="taskName" value="<?php echo $task['taskName']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Task Description</label>
                        <input type="text" class="form-control" placeholder="Enter task description" id="description" name="description" value="<?php echo $task['description']; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Status</label>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="completed" value="completed">
                            <label class="form-check-label" for="completed">Completed</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="pending" value="pending">
                            <label class="form-check-label" for="pending">Pending</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="date" class="form-label">Assign Date</label>
                        <input type="date" class="form-control" placeholder="Task assign date" id="date" name="createdDate" value="<?php echo $task['createdDate']; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary" name="update">Update Added Task</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    if(isset($_POST['update'])){
        $task_id = $_POST['id'];
        $employee_name = $_POST['employeeName'];
        $task_title = $_POST['taskName'];
        $task_description = $_POST['description'];
        $task_status = $_POST['status'];
        $task_assign_date = $_POST['createdDate'];

        $query = "UPDATE  tasks SET 
                 name = '$employee_name',
                 taskName = '$task_title',
                 description = '$task_description',
                 status = '$task_status',
                 createdDate = '$task_assign_date'

                WHERE id = '$task_id'";

        $query_run = mysqli_query($conn, $query);

        if($query_run){
            header("Location: index.php");
            exit;
        }else {
        echo "Update Failed!";
    }

    }
?>
<?php include ("header-footer/footer.php"); ?>