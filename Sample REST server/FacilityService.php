<?php

class FacilityService {

    function GET($parameters) {
        // echo '<br>';
        // echo 'FacilityService: GET function is called'.'<br>';
        // print_r($parameters);
        
        // error_reporting(0);

        require_once 'db.php';

        $apiType = array_shift($parameters);
        if ($apiType==='district') {
            // search records by district
            $districtID = array_shift($parameters);
            if (!isset($districtID)) {
                $output = array();
                $output['status'] = 'error';
                $output['code'] = '1020';
                $output['message'] = 'Missing district ID';
                echo json_encode($output);
                exit;
            }
            $sql = "SELECT * FROM facility WHERE districtID='$districtID'";
            try {
                $dbresult = $conn->query($sql);
                // successfully retrieved the records
                $output = array();
                while ($row = $dbresult->fetch_assoc()) {
                    $output[] = $row;
                }
                echo json_encode($output);
                exit;
            } 
            catch (Exception $e) {
                $output = array();
                $output['status'] = 'error';
                $output['code'] = '2001';
                $output['message'] = 'SQL execution failure';
                echo json_encode($output);
                exit;
            }
        } elseif ($apiType==='maptype') {
           // search records by district
           $maptype = array_shift($parameters);
           if (!isset($maptype)) {
               $output = array();
               $output['status'] = 'error';
               $output['code'] = '1021';
               $output['message'] = 'Missing map type';
               echo json_encode($output);
               exit;
           }
           $sql = "SELECT * FROM facility WHERE map_type='$maptype'";
           try {
               $dbresult = $conn->query($sql);
               // successfully retrieved the records
               $output = array();
               while ($row = $dbresult->fetch_assoc()) {
                   $output[] = $row;
               }
               echo json_encode($output);
               exit;
           } 
           catch (Exception $e) {
               $output = array();
               $output['status'] = 'error';
               $output['code'] = '2001';
               $output['message'] = 'SQL execution failure: SELECT failed';
               echo json_encode($output);
               exit;
           }
        } elseif ($apiType==='openhour') {

        }

    }

    function PUT() {
        $body = file_get_contents('php://input');
        $dataArray = json_decode($body, true); // true means return an array
        $mapID = $dataArray['mapID'];
        $districtID = $dataArray['districtID'];
        $map_type = $dataArray['map_type'];
        $name_e = $dataArray['name_e'];
        $address_e = $dataArray['address_e'];

        require_once 'db.php';

        $sql = "UPDATE facility SET districtID='{$districtID}', map_type='{$map_type}', name_e='{$name_e}', address_e='{$address_e}' WHERE mapID={$mapID}";
        try {
            $dbresult = $conn->query($sql);
            $output = array();
            $output['status'] = 'success';
            $output['message'] = "Facility with ID $mapID updated successfully";
            echo json_encode($output);
            exit;
        } 
        catch (Exception $e) {
            $output = array();
            $output['status'] = 'error';
            $output['code'] = '2005';
            $output['message'] = 'SQL execution failure: UPDATE failed';
            echo json_encode($output);
            exit;
        }
    }

    function POST() {
      
    }

    //localhost/restServer/index.php/facility/1
    function DELETE($parameters) {
        require_once 'db.php';
        $mapID = array_shift($parameters);
        if (!isset($mapID)) {
            $output = array();
            $output['status'] = 'error';
            $output['code'] = '1030';
            $output['message'] = 'Missing mapID';
            echo json_encode($output);
            exit;
        }

        $sql = "DELETE FROM facility WHERE mapID=$mapID";

        try {
            $dbresult = $conn->query($sql);
            // if ($dbresult===1)
            $output = array();
            $output['status'] = 'success';
            $output['message'] = "facility $mapID deleted";
            echo json_encode($output);
            exit;
        } 
        catch (Exception $e) {
            $output = array();
            $output['status'] = 'error';
            $output['code'] = '3001';
            $output['message'] = 'SQL execution failure - delete failed';
            echo json_encode($output);
            exit;
        }
    }
}