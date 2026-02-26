<link href="../assets/css/datatable.css" rel="stylesheet">

<table id="example" class="table display" style="width:100%">
        <thead>
            <tr>
                <th>Title/Category</th>
                <th>image</th>
                <th>Description</th>
                <th>Status</th>
                <th>Messages</th>
                <!-- <th>Action</th> -->
            </tr>
        </thead>
        <tbody>
            <!-- Fetch Lost item from database  -->
            <?php 
               $seLP= mysqli_query($dbc,"SELECT * FROM `lostpost` WHERE `lostBy`='$user_id'  ORDER BY `lostpost`.`id` DESC");
                // while loop
               while($lPRow=mysqli_fetch_array($seLP)){
                    
            ?>
            <tr>
                <td><b><?=$lPRow['title']?></b></br>
                <?=$lPRow['category']?>
                </td>
                <td><img src="../assets/img/lostImg/<?=$lPRow['Picture']?>" style="width:50px;height:30px"></td>
                <td><?=$lPRow['description']?></td>
                <td><?php if($lPRow['Status']=="0"){?> <div class="badge bg-info">Pending</div><?php } elseif($lPRow['Status']=="1"){?><div class="badge bg-success">Approved</div><?php } elseif($lPRow['Status']=="2") { ?>
                        <div class="badge bg-danger">Admin Rejected</div>
                    <?php } elseif($lPRow['Status']=="5"){?>
                        <div class="badge bg-primary">Founded</div>
                    <?php }?>
                    
                </td>
                <td>
                    <?php
                        $postId=$lPRow['id'];
                     $selectPost=mysqli_num_rows(mysqli_query($dbc,"SELECT * FROM `messegelog` WHERE `PostBy`='$user_id' AND `PostId`='$postId'"));
                    ?>
                    <div class="badge bg-warning w-100" onclick="location.href='?page=Messege_List&&postId=<?=base64_encode($postId);?>'"><?= $selectPost;?></div>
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
                <th>Messages</th>
                <!-- <th>Action</th> -->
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