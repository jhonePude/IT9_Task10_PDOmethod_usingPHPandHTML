<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


<?php

require 'insert.php';

require 'update.php';

require 'delete.php';

require 'join.php';

?>



<h2>Simple PDO CRUD</h2>

<?php

// CHECK IF EDIT MODE

$editUser = null;



if (isset($_GET['edit'])) {

  $users_id = $_GET['edit'];

  $stmt = $pdo->prepare("SELECT * FROM users WHERE users_id = ?");

  $stmt->execute([$users_id]);

  $editUser = $stmt->fetch(PDO::FETCH_ASSOC);

}

?>



<!-- ADD / UPDATE FORM -->

<h3><?= $editUser ? 'Update User' : 'Add User' ?></h3>



<form method="POST">

  

  <?php if (!empty($editUser)): ?>

    <input type="hidden" name="users_id" value="<?= $editUser['users_id'] ?>">

  <?php endif; ?>



  

  <label>Name:</label>

  <input type="text" name="name" value="<?= !empty($editUser) ? $editUser['name'] : '' ?>" required><br>



  

  <label>Email:</label>

  <input type="email" name="email" value="<?= !empty($editUser) ? $editUser['email'] : '' ?>" required><br>



  

  <label>Product:</label>

  <input type="text" name="product" placeholder="Product" required><br>



  

  <label>Amount:</label>

  <input type="number" step="0.01" name="amount" placeholder="Amount" required><br>



  <!-- Submit buttons -->

  <?php if (!empty($editUser)): ?>

    <button type="submit" name="update">Update</button>

    <a href="landing.php">Cancel</a>

  <?php else: ?>

    <button type="submit" name="add">Add</button>

  <?php endif; ?>

</form>



<hr>



<!-- USER TABLE -->

<h3>User List<img 
    src="https://media1.giphy.com/media/v1.Y2lkPTc5MGI3NjExMGI4OTJpZHo2ZHV6amcyZnR4YmZvNWs4a2Z6ZXRpNnRyamlmanZwYyZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/gXXFrjHFJIMoqKr8UT/giphy.gif" 
    alt="Transparent Cat GIF"
    style="max-width:100px; max-height:50px; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.2);"
  /></h3>



<table border="1" cellpadding="10">

  <tr>

    <th>ID</th>

    <th>Name</th>

    <th>Email</th>

    <th>Product</th>

    <th>Amount</th>

    <th>Action</th>

  </tr>



  <?php foreach ($users as $user): ?>

  <tr>

    <td><?= $user['users_id'] ?></td>

    <td><?= $user['name'] ?></td>

    <td><?= $user['email'] ?></td>

    <td><?= $user['product'] ?></td>
    
    <td><?= $user['amount'] ?></td>
    

    <td>
      
      <a href="?edit=<?= $user['users_id'] ?>"><i class="fa fa-pencil"></i></a> |

      <a href="?delete=<?= $user['users_id'] ?>"><i class="fa fa-trash"></i></a>

    </td>

  </tr>

  <?php endforeach; ?>

</table>