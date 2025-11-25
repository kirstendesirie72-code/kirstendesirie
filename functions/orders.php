<?php

include 'connectdb.php';

function getAllInvoice(){
    $conn = Connect();
    $query = 'SELECT * FROM invoice AS i INNER JOIN customer AS c ON c.cus_code = i.cus_code';
    $result= $conn->query($query); //Executes query
    $data = [];

    while($row = $result->fetch_assoc()){
        $data[]=$row;
    }
    return $data;
}

function deleteInvoice($id){
    $conn = Connect();
    $query = "DELETE FROM invoice WHERE inv_number='$id'";
    $result= $conn->query($query); //Executes query
    return $result;
}