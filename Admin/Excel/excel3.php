<?php
include 'excel_controller.php';
$clinic = new DbController();
$productResult = $clinic->runQuery("select c.ownername,c.contactno,c.proof,c.email,d.districtname,t.locationname 
                            from tbl_owner c INNER join tbllocation t ON t.location_id=c.location_id INNER join 
                            tbldistrict d ON d.district_id=c.district_id ");
  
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

