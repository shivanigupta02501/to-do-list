<?php include ("header-footer/header.php"); ?>
<?php include ("connection.php");?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body bg-dark text-light d-flex justify-content-between">
                    <h3 >Task Updated Form</h3>
                    <a href="form.php" class="btn btn-primary">Add Task</a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container mt-2">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h2>Task List</h2>
                </div>
                <div class="card-body">
                <table class="table">
                <?php
                    $query = "SELECT * FROM tasks";
                    $query_run = mysqli_query($conn, $query);
                    if(mysqli_num_rows($query_run)>0){
                ?>
                <thead>
                    <tr>
                    <th scope="col">Sno</th>
                    <th scope="col">Employee Name</th>
                    <th scope="col">Task Title</th>
                    <th scope="col">Task Description</th>
                    <th scope="col">Task Status</th>
                    <th scope="col">Task Assign Date</th>
                    <th scope="col">Edit</th>
                    <th scope="col">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                    <?php
                    $sno=1;
                        while($row = mysqli_fetch_array($query_run)){
                    ?>
                    <td><?php echo $sno++; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['taskName']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><?php echo $row['createdDate']; ?></td>
                    <td>
                        <a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                    </td>   
                    <td>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                    </tr>
                    <?php
                        }
                    ?>
                </tbody>
                <?php
                 }
                    else{
                        echo "No records found";
                    }
                ?>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include ("header-footer/footer.php"); ?>
