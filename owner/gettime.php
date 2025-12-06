<?php
require_once("../dboperation.php");
$obj = new dboperation();
$turfid = $_POST["turfid"]; // Get district ID from POST request
$sqlquery = "SELECT * FROM tblturftime WHERE turf_id = '$turfid'";
$result = $obj->executequery($sqlquery);
$s = 1;
?>



<div class="container">
    <div class="contact">
        <h3>Turf Time</h3>
        <table>
            <tr>
                <th>Sl No</th>
                <th>Turf Time</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>

            <?php
            while ($display = mysqli_fetch_array($result)) {
                ?>

                <tr>
                    <td><?php echo $s++ ?></td>
                    <td><?php echo $display['time']; ?></td>

                    <td>
                        <a href="edittime.php?id=<?php echo $display['time_id']; ?>" class="text-primary" aria-label="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                    </td>
                    <td>
                        <a href="deletetime.php?id=<?php echo $display["time_id"]; ?>"
                            onclick="return confirm('Are you sure you want to delete?')" class="text-danger"
                            aria-label="Delete">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>

                <?php
            }
            ?>

            <!-- Additional rows can be added here -->
        </table>
    </div>
</div>