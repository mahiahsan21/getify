<?php
    
    if($_SERVER['REQUEST_METHOD']=="POST"){
        include("../php/env.php");
        session_start();
        $user_id=$_SESSION['user_id'];
        $name=mysqli_real_escape_string($dbc,$_POST['name']);
        $phone=mysqli_real_escape_string($dbc,$_POST['phone']);
        $email=mysqli_real_escape_string($dbc,$_POST['email']);
        $Class=mysqli_real_escape_string($dbc,$_POST['Class']);
        $Year=mysqli_real_escape_string($dbc,$_POST['Year']);
        $Roll=mysqli_real_escape_string($dbc,$_POST['Roll']);
        $address=mysqli_real_escape_string($dbc,$_POST['address']);
        $imageName=$_FILES['image']['name'];
        $imageName=rand(5065650,506373000).$imageName;
        $imageTmp=$_FILES['image']['tmp_name'];
        if(empty($name)){
            exit("Please Enter Your name.!");
        }
        elseif(empty($phone)){
            exit("Enter a Phone Number.!");
        }
        elseif(empty($email)){
            exit("Enter a Email.!");
        }
        elseif(empty($imageName)){
            exit("Please Upload profile picture.!");
        }
        else{
            $nowTime=time();
            $UpdateData=mysqli_query($dbc,"UPDATE `users` SET `name`='$name',`email`='$email',
            `phone`='$phone',`class`='$Class',`Year`='$Year',`Roll`='$Roll',`avatar`='$imageName',`address`='$address' WHERE `id`='$user_id'");
            if($UpdateData){
                $folder="../assets/img/users/";
                move_uploaded_file($imageTmp,$folder.$imageName);
                exit("done");
            }
        }
    }
?>
<div class="card">
    <div class="card-body">
        <form class="" id="profileUpdate" enctype="multipart/form-data">
            <div class="row col-md-12">
                <div class="col-md-12 d-block">
                    <div class="form-group">
                        <label class="my-2" for="image">User Image</label>
                        <input type="file" id="image" name="image" class="d-none" accept=".png,.jpeg,.jpg">
                        <div class="card rounded-2 bg-dark-light" id="previewLabel" style="width:200px;">
                                <label class="card-body p-0" for="image" style="height: 170px;position:relative;overflow:hidden">
                                    <img src="../assets/img/users/<?=user($user_id)['avatar']?>" id="imagePriview" width="100%" height="100%" style="padding:10px;border-radius:20px;" alt="">
                                    <img style="width:50px;height:50px; position: absolute;bottom: 50%;left: 50%;
                                        transform: translate(-50%, 25px);z-index: 3;
                                        text-align: center;border-radius: 9px;font-size: 14px;padding: 5px;color: white;" src="
                                        ../assets/img/camera_icon.webp">
                                </label>
                            </div>
                    </div>
                </div>
                <div class="col-md-6 d-block">
                    <div class="form-group">
                    <label class="my-2">Name</label>
                    <input type="text" name="name" class="form-control" value="<?=user($user_id)['name']?>" id="">
                    </div>
                </div>
                <div class="col-md-6 d-block">
                    <div class="form-group">
                    <label class="my-2">Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="<?=user($user_id)['phone']?>" id="">
                    </div>
                </div>
                <div class="col-md-6 d-block">
                    <div class="form-group">
                    <label class="my-2">Email</label>
                    <input type="text" name="email" class="form-control" value="<?=user($user_id)['email']?>" id="">
                    </div>
                </div>
                <div class="col-md-6 d-block">
                    <div class="form-group">
                    <label class="my-2">Address</label>
                    <input type="text" name="address" class="form-control" placeholder="Enter your address.!" value="<?=user($user_id)['address']?>" id="">
                    </div>
                </div>
                
                <!-- <div class="col-md-6 d-block">
                    <div class="form-group">
                    <label class="my-2">Class</label> -->
                    <input type="hidden" name="Class" class="form-control" value="<?=user($user_id)['class']?>" id="">
                    <!-- </div>
                </div> -->
                <!-- <div class="col-md-6 d-block">
                    <div class="form-group">
                    <label class="my-2">Year</label> -->
                    <input type="hidden" name="Year" class="form-control" value="<?=user($user_id)['Year']?>" id="">
                    <!-- </div>
                </div> -->
                <!-- <div class="col-md-6 d-block">
                    <div class="form-group">
                    <label class="my-2">Roll</label> -->
                    <input type="hidden" name="Roll" class="form-control" value="<?=user($user_id)['Roll']?>" id="">
                    <!-- </div>
                </div> -->
                <div class="col-md-4 d-block">
                    <div class="form-group">
                    <label class="my-2 d-block">&nbsp;</label>
                    <button type="submit" id="updateP" class="btn btn-primary">Update Profile</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    // js jquery code
    $(document).ready(function(){

        // image preview code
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
        // form prevent default
        $('#profileUpdate').on("submit",function(e){
            e.preventDefault();
        });
        $("#updateP").click(function(){
            var Data= new FormData($('#profileUpdate')[0]);
             // ajax using for send to data php file
            $.ajax({
                url:'Profile_Edit.php',
                method:'post',
                data:Data,
                processData:false,
                contentType:false,
                success:function(st){
                    if(st=="done"){
                        swal("Success","Profile Update Success.!","success");
                        setTimeout(function(){
                            location.reload();
                        },500);
                    }
                    else{
                        swal("Failed.!",st,"error");
                    }
                }
            });
        });
        
    });
</script>