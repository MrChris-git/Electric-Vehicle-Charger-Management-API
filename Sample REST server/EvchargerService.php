<?php

function output($code, $status, $message)
{
    $output = array();
    $output['status'] = $status;
    $output['code'] = $code;
    $output['message'] = $message;
    echo json_encode($output);
    exit;
}


class EvchargerService
{


    private $RESULT_CODE = [
        'Missing' => 4004,
        'SQL' => 4050,
        'NotFound' => 2010,
    ];
    /**
     * Handles GET requests to the evcharger API.
     * Supported paths are:
     * - /evcharger
     * - /evcharger/id/<id>
     * - /evcharger/address/<address>
     * - /evcharger/district/<district>
     * - /evcharger/editdistrict
     * - /evcharger/editlocation
     * - /evcharger/radius/<latitude>/<longitude>/<radius>
     *
     * @param array $parameters The parameters of the request, which will be an array of strings.
     * @return void
     */
    function GET($parameters)
    {

        require_once 'db.php';

        $searchType = array_shift($parameters);
        $query = "SELECT * FROM evchargerlocations";
        $queryParams = [];
        $paramTypes = "";

        if (!$conn) {
            output(4050, 'error', 'Database connection is not established. Please check your MySQL connection settings.');

        }

        switch ($searchType) {
            case 'id':
                $id = array_shift($parameters);
                if (!isset($id)) {
                    output(4004, 'error', 'Missing district ID');
                }
                $query .= " WHERE id = ?";
                $paramTypes = "i";
                $queryParams[] = $id;
                break;

            case 'address':
                $address = array_shift($parameters);
                if (!isset($address)) {
                    output(4004, 'error', 'Missing district address');
                }
                $query .= " WHERE address_en LIKE ? OR address_tc LIKE ? OR address_sc LIKE ?";
                $paramTypes = "sss";
                $wildcardAddress = "%{$address}%";
                $queryParams = array_fill(0, 3, $wildcardAddress);
                break;

            case 'district':
                $district = array_shift($parameters);
                if (!isset($district)) {
                    output(4004, 'error', 'District information is required.');

                }
                $query .= " WHERE district_en LIKE ? OR district_tc LIKE ? OR district_sc LIKE ?";
                $paramTypes = "sss";
                $wildcardDistrict = "%{$district}%";
                $queryParams = array_fill(0, 3, $wildcardDistrict);
                break;

            case 'location':
                $location = array_shift($parameters);
                if (!isset($location)) {
                    output(4004, 'error', 'Location information is required.');

                }
                $query .= " WHERE location_en LIKE ? OR location_tc LIKE ? OR location_sc LIKE ?";
                $paramTypes = "sss";
                $wildcardLocation = "%{$location}%";
                $queryParams = array_fill(0, 3, $wildcardLocation);
                break;
            case 'fullAddress':
                $fullAddress = array_shift($parameters);
                if (!isset($fullAddress)) {
                    output(4004, 'error', 'Full address information is required.');
                }
                $query .= " WHERE CONCAT(district_en, location_en, address_en) LIKE ? OR CONCAT(district_tc, location_tc, address_tc) LIKE ? OR CONCAT(district_sc, location_sc, address_sc) LIKE ?;";
                $paramTypes = "sss";
                $wildcardFullAddress = "%{$fullAddress}%";
                $queryParams = array_fill(0, 3, $wildcardFullAddress);
                break;

            case 'radius':
                $latitude = array_shift($parameters);
                $longitude = array_shift($parameters);
                $radius = array_shift($parameters);
                if (!isset($latitude) || !isset($longitude) || !isset($radius)) {
                    output(4004, "error", "Missing latitude, longitude or radius, path/radius/<latitude>/<longitude>/<radius>");

                }
                if (!is_numeric($latitude) || !is_numeric($longitude) || !is_numeric($radius)) {
                    output(1021, 'error', 'Latitude, longitude, and radius must be numeric');

                }
                if ($latitude > 90 || $latitude < -90 || $longitude > 180 || $longitude < -180) {
                    output(1021, 'error', 'Latitude must be between -90 and 90, and longitude must be between -180 and 180');

                }
                $query = "SELECT *, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance
                      FROM evchargerlocations
                      HAVING distance < ?
                      ORDER BY distance;";
                $paramTypes = "dddd";
                $queryParams = [$latitude, $longitude, $latitude, $radius];
                break;
            case "editdistrict":
                $query = "SELECT DISTINCT district_en, district_tc, district_sc FROM evchargerlocations";
                $stmt = $conn->prepare($query);
                $stmt->execute();
                $result = $stmt->get_result();

                $output = array('en' => [], 'tc' => [], 'sc' => []);
                while ($row = $result->fetch_assoc()) {
                    $output['en'][] = $row['district_en'];
                    $output['tc'][] = $row['district_tc'];
                    $output['sc'][] = $row['district_sc'];
                }
                echo json_encode($output);
                exit;

            case "editlocation":
                $query = "SELECT DISTINCT location_en, location_tc, location_sc FROM evchargerlocations";
                $stmt = $conn->prepare($query);
                $stmt->execute();
                $result = $stmt->get_result();

                $output = array('en' => [], 'tc' => [], 'sc' => []);
                while ($row = $result->fetch_assoc()) {
                    $output['en'][] = $row['location_en'];
                    $output['tc'][] = $row['location_tc'];
                    $output['sc'][] = $row['location_sc'];
                }
                echo json_encode($output);
                exit;

        }

        try {
            if (!empty($paramTypes)) {
                $stmt = $conn->prepare($query);
                $stmt->bind_param($paramTypes, ...$queryParams);
                $stmt->execute();
                $result = $stmt->get_result();
            } else {
                $result = $conn->query($query);
            }

            if ($result === false) {
                output(4050, 'error', 'SQL execution failure\n' . $conn->error);

            }

            $output = [];
            while ($row = $result->fetch_assoc()) {
                $output[] = $row;
            }
            echo json_encode($output);
            exit;

        } catch (Exception $e) {
            output(4050, 'error', 'SQL execution failure\n' . $e->getMessage());

        }
    }



    function PUT($parameters)
    {
        // Include the database connection
        require_once 'db.php';

        $id = array_shift($parameters);

        // Get the raw POST data and decode it into an associative array
        $body = file_get_contents('php://input');
        $data = json_decode($body, true);

        // Check if the ID is provided
        if (!isset($id)) {
            output(4004, 'error', 'Missing district ID');
        }

        // Prepare the SELECT query to check if the ID exists
        $query = "SELECT * FROM evchargerlocations WHERE id = ?";
        $paramTypes = "i";
        $queryParams = [$id];

        $stmt = $conn->prepare($query);
        $stmt->bind_param($paramTypes, ...$queryParams);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if the record exists
        if ($result->num_rows === 0) {
            output(4004, "error", "Can't find the $id EV charger");
        }

        // Prepare the UPDATE query
        $updateQuery = "UPDATE `evchargerlocations`
        SET
            `district_en` = ?,
            `location_en` = ?,
            `address_en` = ?,
            `district_tc` = ?,
            `location_tc` = ?,
            `address_tc` = ?,
            `district_sc` = ?,
            `location_sc` = ?,
            `address_sc` = ?,
            `standard_bs1363_no` = ?,
            `medium_iec62196_no` = ?,
            `medium_sa_ej1772_no` = ?,
            `medium_others_no` = ?,
            `quick_chademo_no` = ?,
            `quick_ccs_dc_combo_no` = ?,
            `quick_iec62196_no` = ?,
            `quick_gb_t20234_3_dc_no` = ?,
            `quick_others_no` = ?,
            `remark_for_others` = ?,
            `data_path` = ?,
            `latitude` = ?,
            `longitude` = ?
        WHERE
            `id` = ?;";

        if ($stmt = $conn->prepare($updateQuery)) {
            // Bind parameters to the SQL query
            $stmt->bind_param(
                "sssssssssiiiiiiiiissddi",
                $data['district_en'],
                $data['location_en'],
                $data['address_en'],
                $data['district_tc'],
                $data['location_tc'],
                $data['address_tc'],
                $data['district_sc'],
                $data['location_sc'],
                $data['address_sc'],
                $data['standard_bs1363_no'],
                $data['medium_iec62196_no'],
                $data['medium_sa_ej1772_no'],
                $data['medium_others_no'],
                $data['quick_chademo_no'],
                $data['quick_ccs_dc_combo_no'],
                $data['quick_iec62196_no'],
                $data['quick_gb_t20234_3_dc_no'],
                $data['quick_others_no'],
                $data['remark_for_others'],
                $data['data_path'],
                $data['latitude'],
                $data['longitude'],
                $id
            );

            // Execute the statement
            $stmt->execute();

            // Check if the record was successfully updated
            if ($stmt->affected_rows > 0) {
                output(2001, "success", "EV charger location is updated");
            } else {
                output(4001, "error", "Failed to update EV charger location");
            }
        } else {
            // Output an error if the statement preparation failed
            output(4050, "error", "SQL prepare failed - " . $conn->error);
        }
    }


    // ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    // sssssssssiiiiiiiiissdd 
    /**
     * Handles POST requests to insert a new EV charger location into the database.
     * Supported paths are:
     * - /evcharger
     *
     * @param array $parameters The parameters of the request, which will be an array of strings.
     * @param array $data The data of the request, which will be an array of key-value pairs.
     * @return void
     */
    function post()
    {
        try {
            // Include the database connection
            require_once 'db.php';

            // Get the raw POST data and decode it into an associative array
            $body = file_get_contents('php://input');
            $data = json_decode($body, true);

            // Validate required fields
            if (empty($data['latitude']) || empty($data['longitude']) || empty($data['address_en'])) {
                output(4004, 'error', 'Latitude, Longitude and Address information is required.');
            }

            // Prepare the SQL query for inserting a new record
            $query = "INSERT INTO `evchargerlocations` (
                `district_en`, `location_en`, `address_en`, `district_tc`, `location_tc`, `address_tc`, `district_sc`, `location_sc`, `address_sc`, 
                `standard_bs1363_no`, `medium_iec62196_no`, `medium_sa_ej1772_no`, `medium_others_no`, `quick_chademo_no`, `quick_ccs_dc_combo_no`, 
                `quick_iec62196_no`, `quick_gb_t20234_3_dc_no`, `quick_others_no`, `remark_for_others`, `data_path`, `latitude`, `longitude`
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )";

            // Prepare the statement
            if ($stmt = $conn->prepare($query)) {
                // Bind parameters to the SQL query
                $stmt->bind_param(
                    "sssssssssiiiiiiiiissdd",
                    $data['district_en'],
                    $data['location_en'],
                    $data['address_en'],
                    $data['district_tc'],
                    $data['location_tc'],
                    $data['address_tc'],
                    $data['district_sc'],
                    $data['location_sc'],
                    $data['address_sc'],
                    $data['standard_bs1363_no'],
                    $data['medium_iec62196_no'],
                    $data['medium_sa_ej1772_no'],
                    $data['medium_others_no'],
                    $data['quick_chademo_no'],
                    $data['quick_ccs_dc_combo_no'],
                    $data['quick_iec62196_no'],
                    $data['quick_gb_t20234_3_dc_no'],
                    $data['quick_others_no'],
                    $data['remark_for_others'],
                    $data['data_path'],
                    $data['latitude'],
                    $data['longitude']
                );
                // Execute the statement
                $stmt->execute();

                // Check if the record was successfully inserted
                if ($stmt->affected_rows > 0) {
                    output(2001, "success", "EV charger location is added");
                } else {
                    output(4001, "error", "Failed to add EV charger location");
                }
            } else {
                // Output an error if the statement preparation failed
                output(4050, "error", "SQL prepare failed - " . $db->error);
            }
        } catch (Exception $e) {
            // Output an error if any exception occurs
            output(4050, "error", "SQL execution failure - create failed - " . $e->getMessage());
        }

        $example_body = '{
                        "district_en": "Islands",
                        "location_en": "Yat Tung Car Park 1 (Mei Yat)",
                        "address_en": "Yat Tung Shopping Centre, 8 Yat Tung Street, Tung Chung, New Territories",
                        "district_tc": "離島區",
                        "location_tc": "逸東1號(美逸)停車場",
                        "address_tc": "新界東涌逸東街8號逸東商場",
                        "district_sc": "离岛区",
                        "location_sc": "逸东1号(美逸)停车场",
                        "address_sc": "新界东涌逸东街8号逸东商场",
                        "standard_bs1363_no": 0,
                        "medium_iec62196_no": 18,
                        "medium_sa_ej1772_no": 0,
                        "medium_others_no": 0,
                        "quick_chademo_no": 2,
                        "quick_ccs_dc_combo_no": 2,
                        "quick_iec62196_no": 0,
                        "quick_gb_t20234_3_dc_no": 0,
                        "quick_others_no": 0,
                        "remark_for_others": "-",
                        "data_path": "-",
                        "latitude": 22.281096,
                        "longitude": 113.938629
                        }';
    }


    //localhost/AWD/index.php/evcharger/1
    function DELETE($parameters)
    {
        $conn = null;
        require_once 'db.php';
        $id = array_shift($parameters);
        if (!isset($id)) {
            output(4004, "error", "Missing ID");
        }

        $query = "SELECT * FROM evchargerlocations WHERE id=$id";



        if (!$conn) {
            output(4050, 'error', 'Database connection is not established.');

        }

        try {
            $dbresult = $conn->query($query);
            if ($dbresult->num_rows > 0) {
                $query = "DELETE FROM evchargerlocations WHERE id=$id";
                $dbresult = $conn->query($query);
                output(2001, "success", "evcharger $id deleted");
            } elseif ($dbresult->num_rows === 0) {
                echo
                    output(4004, "error", "evcharger $id does not exist");

            }
        } catch (Exception $e) {
            output(4050, "error", "SQL execution failure - delete failed - " . $e->getMessage());
        }
    }
}