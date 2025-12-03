<?php include ("header-footer/header.php"); ?>
<div class="container hero-section mt-4 mb-4">
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <h2>Task Update Form</h2>
                </div>
                <div class="card-body">
                    <form action="insert.php" method="post">
                    <div class="mb-3">
                        <label for="name" class="form-label">Employee Name</label>
                        <input type="text" class="form-control" placeholder="Enter Employee Name" id="name" name="employeeName">
                    </div>
                    <div class="mb-3">
                        <label for="title" class="form-label">Task Title</label>
                        <input type="text" class="form-control" placeholder="Enter task title" id="title" name="taskName">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Task Description</label>
                        <input type="text" class="form-control" placeholder="Enter task description" id="description" name="description">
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
                        <input type="date" class="form-control" placeholder="Task assign date" id="date" name="createdDate">
                    </div>
                    <button type="submit" class="btn btn-primary" name="submit">Add Task</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>