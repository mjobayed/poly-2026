<?php
session_start();
$conn = include "../db.php";
if ($_SESSION['ulogin'] != true) {
    header('location:../login.php');
}

include "./header.php";
include "./sidebar.php";
?>
        <!-- Content Start -->
        <div class="content">
        <?php include "./top-header.php"; ?>


            <!-- Form Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4 justify-content-center">
                    <div class="col-sm-12 col-xl-8">
                    <?php
                    if (isset($_POST["save"])) {
                        $pname = $conn->real_escape_string($_POST["pname"]);
                        $pdes = $conn->real_escape_string($_POST["pdes"]);
                        $furl = $conn->real_escape_string($_POST["furl"]);
                        $turl = $conn->real_escape_string($_POST["turl"]);
                        $lurl = $conn->real_escape_string($_POST["lurl"]);
                        $iurl = $conn->real_escape_string($_POST["iurl"]);

                        $pimage_name = $_FILES["pimg"]["name"];
                        $pimage_size = $_FILES["pimg"]["size"];
                        $pimage_tmp = $_FILES["pimg"]["tmp_name"];
                        $upload_img = "upload/$pimage_name";

                        $pstatus = "Active";
                        $pslug = uniqid();

                        $psql = "INSERT INTO personal (ps_id, ps_name, ps_des, ps_img, ps_furl, ps_turl, ps_lurl, ps_iurl, ps_status, ps_slug) VALUES ('$pname', '$pdes', '$upload_img', '$furl', '$turl', '$lurl', '$iurl', '$pstatus', '$pslug')";

                        $presult = $conn->query($psql);

                        if ($presult) {
                            move_uploaded_file($pimage_tmp, $upload_img);
                            echo '<div class="alert alert-success" role="alert">
                            Data successfully inserted!
                            </div>';
                        } else {
                            echo '<div class="alert alert-warning" role="alert">
                            Data insertion failed!
                            </div>';
                        }
                    }
                    ?>
                        <div class="bg-secondary rounded h-100 p-4">
                            <form action="" method="post" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" placeholder="Enter Name" name="pname">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Desination</label>
                                    <input type="text" class="form-control" placeholder="Enter Desination" name="pdes">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Image</label>
                                    <input type="file" class="form-control" name="pimg">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Facebook</label>
                                    <input type="text" class="form-control" placeholder="Enter Facebook" name="furl">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Twitter/X</label>
                                    <input type="text" class="form-control" placeholder="Enter Twitter/X" name="turl">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">LinkedIn</label>
                                    <input type="text" class="form-control" placeholder="Enter LinkedIn" name="lurl">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Instagram</label>
                                    <input type="text" class="form-control" placeholder="Enter Instagram" name="iurl">
                                </div>
                                <button type="submit" name="save" class="btn btn-primary">Save</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Form End -->


            <?php include "./footer.php"; ?>
