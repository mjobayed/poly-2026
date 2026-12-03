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
                        $aname = $conn->real_escape_string($_POST["aname"]);
                        $ades = $conn->real_escape_string($_POST["ades"]);
                        $adeg = $conn->real_escape_string($_POST["adeg"]);
                        $aphone = $conn->real_escape_string($_POST["aphone"]);
                        $aadd = $conn->real_escape_string($_POST["aadd"]);
                        $abirthday = $conn->real_escape_string($_POST["abirthday"]);
                        $aexp = $conn->real_escape_string($_POST["aexp"]);
                        $aemail = $conn->real_escape_string($_POST["aemail"]);
                        $afree = $conn->real_escape_string($_POST["afree"]);

                        $pstatus = "Active";
                        $pslug = uniqid();

                        $asql = "INSERT INTO about (a_name, a_des, a_deg, a_phone, a_add, a_birthday, a_exp, a_email, a_free, a_status, a_slug) VALUES ('$aname', '$ades', '$adeg', '$aphone', '$aadd', '$abirthday', '$aexp', '$aemail', '$afree', '$pstatus', '$pslug')";

                        $aresult = $conn->query($asql);

                        if ($aresult) {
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
                                    <input type="text" class="form-control" placeholder="Enter Name" name="aname">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" placeholder="Write description" style="height: 150px;" name="ades"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Degree</label>
                                    <input type="text" class="form-control" placeholder="Enter Desination" name="adeg">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" placeholder="Enter Phone" name="aphone">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" placeholder="Enter Address" name="aadd">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Birthday</label>
                                    <input type="text" class="form-control" placeholder="Enter Birthday" name="abirthday">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Experience</label>
                                    <input type="text" class="form-control" placeholder="Enter Experience" name="aexp">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="text" class="form-control" placeholder="Enter Email" name="aemail">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Freelance</label>
                                    <input type="text" class="form-control" placeholder="Enter Freelance" name="afree">
                                </div>
                                <button type="submit" name="save" class="btn btn-primary">Save</button>
                            </form>
                        </div>
                    </div>
                    <div class="row g-4 justify-content-center">
                        <div class="col-sm-12 col-xl-12">
                            <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Bordered Table</h6>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">Name</th>
                                            <th scope="col">Description</th>
                                            <th scope="col">Degree</th>
                                            <th scope="col">Phone</th>
                                            <th scope="col">Address</th>
                                            <th scope="col">Birthday</th>
                                            <th scope="col">Experience</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Freelance</th>
                                            <th scope="col">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php
$asql = "SELECT * FROM about";
$aresult = $conn->query($asql);

while ($arows = $aresult->fetch_assoc()) {
    $name = $arows["a_name"];
    $des = $arows["a_des"];
    $deg = $arows["a_deg"];
    $phone = $arows["a_phone"];
    $add = $arows["a_add"];
    $birthday = $arows["a_birthday"];
    $exp = $arows["a_exp"];
    $email = $arows["a_email"];
    $free = $arows["a_free"];
    $status = $arows["a_status"];

    echo "
    <tr>
        <td>$name</td>
        <td>$des</td>
        <td>$deg</td>
        <td>$phone</td>
        <td>$add</td>
        <td>$birthday</td>
        <td>$exp</td>
        <td>$email</td>
        <td>$free</td>
        <td>$status</td>
    </tr>";
}
?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Form End -->


            <?php include "./footer.php"; ?>
