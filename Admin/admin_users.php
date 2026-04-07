<?php
    include("../dbconfig.php");
    if(isset($_POST['user_id'])){
        $user_id = $_POST['user_id'];
        // Get current role
        $roleSql = "SELECT role FROM users WHERE uId=$user_id";
        $roleResult = $conn->query($roleSql);
        if($roleResult->num_rows > 0){
            $roleRow = $roleResult->fetch_assoc();
            $newRole = ($roleRow['role'] === 'admin') ? 'customer' : 'admin';
            // Update role
            $updateSql = "UPDATE users SET role='$newRole' WHERE uId=$user_id";
            if($conn->query($updateSql) === TRUE){
                echo "<p style='color: white; background-color:Green;'>User role updated successfully.</p>";
            }
            else{
                echo "<p style='color: red;'>Error updating role: " . $conn->error . "</p>";
            }
        }
    }
?>
<div>
    <table>
        <tr>
            <th>Username</th>
            <th>Role</th>
            <th>Created Date</th>
            <th>Options</th>
        </tr>
        <?php
            $sql = "SELECT * FROM users";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                while($row=$result->fetch_assoc()){
                    ?>
                        <tr>
                            <td><?php echo $row['uName']; ?></td>
                            <td>
                                <?php echo $row['role']; ?>
                                <br>
                                <form method="POST">
                                    <input type="hidden" name="user_id" value="<?php echo $row['uId']; ?>">
                                    <button type="submit" name="admin_page" value="users" class="roleBtn">
                                        <?php 
                                            if($row['role'] === 'admin'){
                                                echo "Make User";
                                            }
                                            else{
                                                echo "Make Admin";
                                            }
                                        ?>
                                    </button>
                                </form>
                            </td>
                            <td><?php echo $row['created_at']; ?></td>
                            <td>
                                <?php if($row['role'] !== 'admin'){ ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="userId" value="<?php echo $row['uId']; ?>">
                                        <button type="submit" class="roleBtn" name="admin_page" value="user_orders">
                                            Orders
                                        </button>
                                    </form>
                                <?php } else { ?>
                                    <em>N/A</em>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php
                }
            }
            else{
                echo "<tr><td colspan='4'>No users found.</td></tr>";
            }
        ?>
        
    </table>
</div>