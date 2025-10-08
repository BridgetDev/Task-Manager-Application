    <?php
    session_start();
    include 'db.php';
    
$user_name = $_SESSION['name'] ?? 'User';


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['task_id'], $_POST['status'])) {
    $task_id = $_POST['task_id'];
    $status = $_POST['status'];
    $user_id = $_SESSION['user_id'];

    // Ensure the task belongs to the logged-in user
    $check = $conn->query("SELECT * FROM tasks WHERE id = $task_id AND assigned_to = $user_id");
    
    if ($check->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $task_id);
        $stmt->execute();

        // Optional: flash message (for now, redirect)
        header("Location: index.php");
        exit;
    }
}




    if (!isset($_SESSION['user_id'])) {
        header("Location: auth.php");
        exit;
    }
    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['role'];
    $name = $_SESSION['name'];


    ?>


    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Task App</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    </head>

    <body>
        <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <a class="navbar-brand" href="index.php">Task App</a>
  
  <div class="ms-auto">
    <div class="dropdown">
      <button class="btn btn-secondary dropdown-toggle" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <?= htmlspecialchars($user_name) ?>
      </button>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
        <li><a class="dropdown-item disabled">Role: <?= $_SESSION['role'] ?></a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>


        <div class="container mt-4 ">
             <div class="p-5 bg-light rounded shadow-lg">
            <h2 class="mb-4 text-left">
                <?php echo 'Welcome, ' . htmlspecialchars($name); ?>
            </h2>

            <!-- Admin Dashboard -->
            <?php if ($role === 'admin'): ?>
                <div class="mb-4 text-end">
                    <button type="button" class="btn btn-success " data-bs-toggle="modal" data-bs-target="#addTaskModal">
                        + Add Task
                    </button>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">+ Add User </button>
                </div>

                <h4>User Summary</h4>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>All Tasks</th>
                            <th>Completed</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $users = $conn->query("SELECT * FROM users WHERE role='user'");
                        while ($u = $users->fetch_assoc()) {
                            $uid = $u['id'];
                            $all = $conn->query("SELECT COUNT(*) AS total FROM tasks WHERE assigned_to=$uid")->fetch_assoc()['total'];
                            $done = $conn->query("SELECT COUNT(*) AS done FROM tasks WHERE assigned_to=$uid AND status='Completed'")->fetch_assoc()['done'];
                            echo "<tr>
            <td>{$u['name']}</td>
            <td>$all</td>
            <td>$done</td>
            <td>
              <a href='user.php?id={$uid}' class='btn btn-sm btn-primary'>View</a>
<a href='user.php?edit_id=<?= $uid ?>' class='btn btn-sm btn-secondary'>Edit</a>

              
            </td>
          </tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <h4 class="mt-5">Task Overview</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Assigned To</th>
                            <th>Deadline</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $tasks = $conn->query("SELECT tasks.*, users.name FROM tasks JOIN users ON tasks.assigned_to = users.id");
                        while ($t = $tasks->fetch_assoc()) {
                            echo "<tr>
            <td>{$t['title']}</td>
            <td>{$t['name']}</td>
            <td>{$t['deadline']}</td>
            <td>{$t['status']}</td>
            
          </tr>";
                        }
                        ?>
                    </tbody>
                </table>
        </div>

        <!-- User Dashboard -->
<?php else: ?>
    <h4 class="mt-5">My Tasks</h4>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>Task</th>
      <th>Deadline</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $tasks = $conn->query("SELECT * FROM tasks WHERE assigned_to = $user_id");
    while ($t = $tasks->fetch_assoc()):
    ?>
      <tr>
        <td><?= $t['title'] ?></td>
        <td><?= $t['deadline'] ?></td>
        <td><?= $t['status'] ?></td>
        <td>
          <button 
            class="btn btn-sm btn-warning"
            data-bs-toggle="modal"
            data-bs-target="#updateTaskModal<?= $t['id'] ?>"
          >
            View / Update 
          </button>
        </td>
      </tr>
      <!--  Update Task Modal -->
      <div class="modal fade" id="updateTaskModal<?= $t['id'] ?>" tabindex="-1" aria-labelledby="updateTaskLabel<?= $t['id'] ?>" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="POST" action="">
              <div class="modal-header">
                <h5 class="modal-title" id="updateTaskLabel<?= $t['id'] ?>">Update Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                <input type="hidden" name="task_id" value="<?= $t['id'] ?>">

                <div class="mb-3">
                  <label>Title</label>
                  <input type="text" class="form-control" value="<?= $t['title'] ?>" readonly>
                </div>

                <div class="mb-3">
                  <label>Description</label>
                  <textarea class="form-control" readonly><?= $t['description'] ?></textarea>
                </div>

                <div class="mb-3">
                  <label>Deadline</label>
                  <input type="date" class="form-control" value="<?= $t['deadline'] ?>" readonly>
                </div>

                <div class="mb-3">
                  <label>Status</label>
                  <select name="status" class="form-select" required>
                    <?php
                      $status = $t['status'];
                      $options = [];

                      if ($status == 'Pending') {
                        $options = ['Pending', 'In Progress'];
                      } elseif ($status == 'In Progress') {
                        $options = ['In Progress', 'Completed'];
                      } else {
                        $options = ['Completed'];
                      }

                      foreach ($options as $opt) {
                        $selected = ($status == $opt) ? 'selected' : '';
                        echo "<option value='$opt' $selected>$opt</option>";
                      }
                      
                    ?>
                  </select>
                </div>
              </div>

              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
              </div>
            </form>
          </div>
        </div>
      </div>

    <?php endwhile; ?>
  </tbody>
</table>
<?php endif; ?>




        <!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="user.php">
        <div class="modal-header">
          <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label for="name">Full Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="email">Email Address</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="password">Password</label>
            <input type="text" name="password" class="form-control" required>
          </div>

          <input type="hidden" name="add_user" value="1"> <!-- Action flag -->
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Add User</button>
        </div>
      </form>
    </div>
  </div>
</div>



            <!-- Add Task Modal -->
            <div class="modal fade" id="addTaskModal" tabindex="-1" aria-labelledby="addTaskModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="POST" action="/taskManager/add_task.php">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addTaskModalLabel">Add New Task</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Task Title</label>
                                    <input type="text" name="title" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control" required></textarea>
                                </div>

                                <div class="mb-3">
                                    <label>Deadline</label>
                                    <input type="date" name="deadline" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label>Assign To</label>
                                    <select name="assigned_to" class="form-select">
                                        <?php
                                        $users = $conn->query("SELECT * FROM users WHERE role='user'");
                                        while ($user = $users->fetch_assoc()) {
                                            echo "<option value='{$user['id']}'>{$user['name']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Add Task</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
                                    </div>
                                    <footer class="bg-light text-center text-muted py-3 mt-5">
  <small>&copy; 2025 Bridget. All rights reserved.</small>
</footer>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    </body>
    <!-- <Script src="script.js"></Script> -->

    </html>