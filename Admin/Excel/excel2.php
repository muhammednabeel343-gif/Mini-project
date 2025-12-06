<?php
include 'excel_controller.php';
$clinic = new DbController();
$productResult = $clinic->runQuery("select categoryname,count(c.booking_id) as bookingcount from tblbooking c INNER join tblturf t ON t.turf_id=c.turf_id inner join tblcategory e on e.category_id=t.category_id inner join tbllocation l on t.location_id=l.location_id inner join tbldistrict d on
 d.district_id=l.district_id group by e.categoryname");
  
    $filename = "Export_doctorexcel.xls";
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    $isPrintHeader = false;
    if (! empty($productResult)) {
        foreach ($productResult as $row) {
            if (! $isPrintHeader) {
                echo implode("\t", array_keys($row)) . "\n";
                $isPrintHeader = true;
            }
            echo implode("\t", array_values($row)) . "\n";
        }
    }
    exit();

?>

