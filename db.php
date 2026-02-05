<?php
// 1. Maelezo ya Muunganisho
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "phone_store";

// 2. Kuanzisha muunganisho kwa kutumia MySQLi
$conn = new mysqli($servername, $username, $password, $dbname);

// 3. Kukata kusuasua: Uhakiki kama database imekubali
if ($conn->connect_error) {
    die("<div style='color:white; background:red; padding:20px; font-family:sans-serif;'>
            <h3>❌ Hitilafu ya Database!</h3>
            <b>Sababu:</b> " . $conn->connect_error . "<br>
            <i>Hakikisha MySQL imewashwa kwenye XAMPP na jina la database ni sahihi.</i>
         </div>");
}

// 4. Kuweka herufi (Character Set) sawa
$conn->set_charset("utf8mb4");

// Kama umefika hapa, muunganisho upo imara!
?>