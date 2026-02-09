$conn = new mysqli("localhost","root","","helpdesk_system");
if($conn->connect_error){
    die("DB Error");
}
