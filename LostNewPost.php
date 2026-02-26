<?php
    
    if($_SERVER['REQUEST_METHOD']=="POST"){
        session_start();
        include("../php/env.php");
 $user_id=$_SESSION['user_id'];
        $title=mysqli_real_escape_string($dbc,$_REQUEST['title']);
        $category=mysqli_real_escape_string($dbc,$_REQUEST['category']);
        $phone=mysqli_real_escape_string($dbc,$_REQUEST['phone']);
        $description=mysqli_real_escape_string($dbc,$_REQUEST['description']);
        $image=$_FILES['image'];
        $imageName=$image['name'];
        $imageTemp=$image['tmp_name'];
        if(empty($title)){
            exit("Please write a Title.!");
        }
        elseif(empty($category)){
            exit("Please Select a Category.!");
        }
        elseif(empty($phone)){
            exit("Please Give Your phone number.!");
        }
        elseif(empty($description)){
            exit("Please write a description.!");
        }

        else{   $time=time();
            $imageName=rand(52857289,59208509285).$imageName;
                $save_POSt=mysqli_query($dbc,"INSERT INTO `lostpost`(`title`, `phone`, `description`, `category`, `lostBy`, `Status`, `PostTime`, `Picture`) 
                VALUES ('$title','$phone','$description','$category','$user_id','0','$time','$imageName')");
                if($save_POSt){
                    
                    move_uploaded_file($imageTemp,"../assets/img/lostImg/".$imageName);
                    exit("done");
                }
        }
    }
?>
<div class="card">
    <div class="card-header">
        Add new Lost post
    </div>
    <div class="card-body">
        <form id="addNewLostPost" enctype="multipart/form-data">
            <div class="row col-md-12">
            <div class="col-md-4">
                    <div class="form-group">
                        <label class="my-2">Title</label>
                        <input type="text" class="form-control" name="title" placeholder="Write a title for post">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="my-2">Category</label>
                        <select class="form-select" name="category">
                            <option value="">Select a Category</option>
                            <option value="Book">Book</option>
                            <option value="Laptop">Laptop</option>
                            <option value="RoomKey">Room key</option>
                            <option value="BikeKey">BikeKey</option>
                            <option value="Money">Money</option>
                            <option value="Phone">Phone</option>
                            <option value="Watch">Watch</option>
                            <option value="Pen">Pen</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                            <label class="my-2">Contact Number</label>
                            <input type="text" class="form-control" name="phone" placeholder="Contact Number">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                            <label class="my-2">Description</label>
                            <textarea name="description" placeholder="Write Description" class="form-control" id="" style="resize: none;" cols="30" rows="2"></textarea>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                            <label class="my-2">Add Pictures</label>
                            <input type="file" name="image" id="image" class="form-control" accept=".png,.jpg,.jpeg">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                            <label class="my-2">Image Preview</label>
                            <div class="card rounded-2 bg-dark-light" id="previewLabel">
                                <div class="card-body p-0" style="height: 170px;position:relative;overflow:hidden">
                                    <img src="" id="imagePriview" width="100%" height="100%" style="padding:10px;border-radius:20px;display:none" alt="">
                                    <p style="    position: absolute;bottom: 0;left: 50%;
    transform: translate(-50%, 10px);z-index: 3;background: #0000007d;width: 100%;
    text-align: center;border-radius: 9px;font-size: 14px;padding: 5px;color: white;">
    Image Preview</p>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                    <div class="form-group">
                            <label class="my-2">&nbsp;</label>
                            <button type="submit" id="Post" class="btn btn-primary">Post</button>
                    </div>
                </div>
        </form>
    </div>
</div>
<script>
    // js code
    $(document).ready(function() {
        $('#image').change(function() {
            var file = this.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#imagePriview').attr('src', e.target.result).show();
                };
                reader.readAsDataURL(file);
            } else {
                $('#imagePriview').attr('src', '#').hide();
            }
        });
        $('#previewLabel').click(function(){
            $('#image').click();
        });
        $('#addNewLostPost').on("submit",function(e){
            e.preventDefault();
        })
        $('#Post').click(function(){
            var data = new FormData($('#addNewLostPost')[0]); 
            // ajax using for send to data php file
            $.ajax({
                url: 'LostNewPost.php',
                method: 'post',
                data: data,
                processData: false,
                contentType: false, 
                success: function(result){
                    if(result == "done"){
                        swal("Success", "Post Successful! Pending for admin approval", "success");
                        setTimeout(function(){
                            location.href="?page=Lost_Post_List";
                        },1000);
                    } else {
                        swal("Failed", result, "error");
                    }
                }
            });
});

});

</script>