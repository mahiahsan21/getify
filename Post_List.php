
<link href="../assets/css/datatable.css" rel="stylesheet">

<table id="example" class="table display" style="width:100%">
        <thead>
            <tr>
                <th>Profile</th>
                <th>Title/Category</th>
                <th>image</th>
                <th>Description</th>
                <th>Status</th>
                <th>Post time</th>
            </tr>
        </thead>
        <tbody>
            <!-- Fetch Lost item from database  -->
            <?php 
               $seLP= mysqli_query($dbc,"SELECT * FROM `lostpost` WHERE 1=1  ORDER BY `lostpost`.`id` DESC");
                // while loop
               while($lPRow=mysqli_fetch_array($seLP)){
                    
            ?>
            <tr>
                <td>
                <img src="../assets/img/users/<?php if(!empty(user($lPRow['lostBy'])['avatar'])){ echo user($lPRow['lostBy'])['avatar']; } else{
                    echo "default_user.jpeg";
                } ?>" style="width:50px;height:50px;border-radius:50%">
                <br>
               <b class='mt-2'> <?=user($lPRow['lostBy'])['name']?></b>
                </td>
                <td><b><?=$lPRow['title']?></b></br>
                <?=$lPRow['category']?>
                </td>
                <td><img src="../assets/img/lostImg/<?=$lPRow['Picture']?>" style="width:50px;height:30px"></td>
                <td><?=$lPRow['description']?></td>
                <td><?php if($lPRow['Status']=="0"){?> <div class="badge bg-info">Pending</div><?php } elseif($lPRow['Status']=="1"){?><div class="badge bg-success">Approved</div><?php } elseif($lPRow['Status']=="2") { ?>
                        <div class="badge bg-danger">Admin Rejected</div>
                    <?php }?>
                    
                </td>
                <td>
                    <?= date("h:i:s A d/m/Y",$lPRow['PostTime'])?>
                </td>
            </tr>
            <?php }?>
        </tbody>
        <tfoot>
            <tr>
                <th>Title/Category</th>
                <th>image</th>
                <th>Description</th>
                <th>Status</th>
                <th>Post time</th>
            </tr>
        </tfoot>
    </table>
<script src="../assets/js/datatable.js"></script>
    <script>
        // $('#example').DataTable();
        new DataTable('#example', {
    responsive: true
});
    </script>