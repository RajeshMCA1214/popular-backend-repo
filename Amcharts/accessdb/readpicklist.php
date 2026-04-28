<?php
/*
$fileNm = "F:\popular.mdb";
$conn = new COM("ADODB.Connection") or die("ADODB Connection Faild!");
$conn->Open("DRIVER={Microsoft Access Driver (*.mdb)};DBQ=$fileNm");
    if($conn){
        $data = $conn->Execute("SELECT * FROM student");
     }
	 print_r($data);
*/
$dbName = "F:\popular.mdb";
if (!file_exists($dbName)) {
    die("Could not find database file.");
}
$db = new PDO("odbc:DRIVER={Microsoft Access Driver (*.mdb)}; DBQ=$dbName; Uid=; Pwd=;");

    if($db){
	
		$sql="SELECT * FROM student");
		 $sql .= " WHERE ".implode(" AND ", $conditions);
			$attr= Array(":name" => "viji");
		if($prep->execute($attr)){

            if($results = $prep->fetchAll()){

                echo "<pre>".	print_r($results, true)."</pre>";

            }

        } else {

            echo "Failed to execute";

        }
     }
	 
?>