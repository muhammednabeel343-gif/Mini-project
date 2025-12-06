<?php
include 'excel_controller.php';
$clinic = new DbController();
 $productResult = $clinic->runQuery("select f.turfname,d.districtname,l.locationname,o.ownername from tblturf f inner join tbl_owner o on o.owner_id=f.owner_id inner join 
                             tbllocation l on l.location_id=f.location_id inner join tbldistrict d on d.district_id=l.district_id");
    $filename = "Export_turfexcel.xls";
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



