
<link href="../assets/css/datatable.css" rel="stylesheet">

<table id="example" class="table display" style="width:100%">
        <thead>
            <tr>
                <th>Profile</th>
                <th>Phone</th>
                <th>Email/Password Hash</th>
                <th>Ip Address</th>
                <th>Signup time</th>
            </tr>
        </thead>
        <tbody>
            <!-- Fetch Lost item from database  -->
            <?php 
               $seLP= mysqli_query($dbc,"SELECT * FROM `users` WHERE 1=1  ORDER BY `users`.`id` DESC");
                // while loop
               while($lPRow=mysqli_fetch_array($seLP)){
                    
            ?>
            <tr>
                <td>
                <img src="../assets/img/users/<?php if(!empty(user($lPRow['id'])['avatar'])){ echo user($lPRow['lostBy'])['avatar']; } else{
                    echo "default_user.jpeg";
                } ?>" style="width:50px;height:50px;border-radius:50%">
                <br>
               <b class='mt-2'> <?=user($lPRow['id'])['name']?></b>
                </td>
                <td><?=$lPRow['phone']?>
                </td>

                <td>
                    <?= $lPRow['email']; ?></br>
                    <?= md5($lPRow['password']); ?>
                </td>
                <td>
                    <?= $lPRow['userIp']; ?>
                </td>
                <td>
                    <?= date("h:i:s A d/m/Y",$lPRow['registerTime']); ?>
                </td>
            </tr>
            <?php }?>
        </tbody>
        <tfoot>
            <tr>
                <th>Profile</th>
                <th>Phone</th>
                <th>Email/Password Hash</th>
                <th>Ip Address</th>
                <th>Signup time</th>
            </tr>
        </tfoot>
    </table>
<script src="../assets/js/datatable.js"></script>
    <script>
        // $('#example').DataTable();
        new DataTable('#example', {
    responsive: true,
});
    </script>