<div class="dashboard_content_main">
    <?php 
        if(isset($_GET['status'])){
            if($_GET['status'] == 'success'){
                echo '<div style="background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 20px; text-align: center; font-weight: bold;">
                        <i class="fa fa-check-circle"></i> User Registered Successfully!
                      </div>';
            } elseif($_GET['status'] == 'deleted'){
                echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 20px; text-align: center; font-weight: bold;">
                        <i class="fa fa-trash"></i> User Deleted Successfully!
                      </div>';
            } elseif($_GET['status'] == 'updated'){
                echo '<div style="background: #d1ecf1; color: #0c5460; padding: 15px; border: 1px solid #bee5eb; border-radius: 5px; margin-bottom: 20px; text-align: center; font-weight: bold;">
                        <i class="fa fa-check-circle"></i> User Updated Successfully!
                      </div>';
            }
        }
    ?>

    <div style="text-align: center; margin-bottom: 35px;">
        <h2 style="color: #1E3A8A; font-size: 26px; font-weight: 800;">ADD NEW USER</h2>
        <p style="color: #888; font-size: 14px;">Enter the details of the new system user below.</p>
    </div>

    <form action="database/save-user.php" method="POST" class="appForm">
        
        <div class="appFormInputContainer">
            <label>First Name</label>
            <input type="text" name="first_name" placeholder="e.g. Jonalyn" required />
        </div>

        <div class="appFormInputContainer">
            <label>Last Name</label>
            <input type="text" name="last_name" placeholder="e.g. Santos" required />
        </div>

        <div class="appFormInputContainer">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="user@inventory.com" required />
        </div>

        <div class="appFormInputContainer">
            <label>Password</label>
            <input type="password" name="password" placeholder="Create a secure password" required />
        </div>

        <button type="submit" class="appBtn">
            <i class="fa fa-save"></i> Register User
        </button>
    </form>
</div>

<div class="userListSection" style="margin-top: 50px;">
    <h3 style="color: #1E3A8A; margin-bottom: 20px;">
        <i class="fa fa-users"></i> System Users List
    </h3>
    
    <div class="tableContainer" style="overflow-x: auto;">
        <table class="userListTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email Address</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include('database/connection.php');

                    try {
                        $stmt = $conn->prepare("SELECT * FROM users ORDER BY created_at DESC");
                        $stmt->execute();
                        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if ($users) {
                            foreach ($users as $index => $user) {
                                echo "<tr>";
                                echo "<td>" . ($index + 1) . "</td>";
                                echo "<td>" . htmlspecialchars($user['first_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($user['last_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                                echo "<td>" . date('M d, Y', strtotime($user['created_at'])) . "</td>";
                                echo "<td>
                                        <a href='dashboard.php?page=edit-user&id=" . $user['id'] . "' class='actionBtn editBtn'><i class='fa fa-pencil'></i></a>
                                        <a href='database/delete-user.php?id=" . $user['id'] . "' class='actionBtn deleteBtn' onclick='return confirm(\"Are you sure you want to delete this user?\");'><i class='fa fa-trash'></i></a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center;'>No users found in the system.</td></tr>";
                        }
                    } catch(PDOException $e) {
                        echo "<tr><td colspan='6' style='color:red;'>Error fetching users: " . $e->getMessage() . "</td></tr>";
                    }
                ?>
            </tbody>
        </table>
    </div>
</div>