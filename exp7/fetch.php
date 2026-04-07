<?php
include "db.php";

$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'id';
$order = $_GET['order'] ?? 'DESC';

$allowed = ['id','name','email'];
if(!in_array($sort,$allowed)) $sort='id';
$order = $order === 'ASC' ? 'ASC' : 'DESC';

$searchTerm = "%$search%";

$stmt = $conn->prepare("SELECT * FROM students 
WHERE name LIKE ? OR email LIKE ? OR phone LIKE ?
ORDER BY $sort $order");

$stmt->bind_param("sss",$searchTerm,$searchTerm,$searchTerm);
$stmt->execute();

$result = $stmt->get_result();

$output="";

while($row=$result->fetch_assoc()){
    $output.="<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['email']}</td>
    <td>{$row['phone']}</td>
    <td>
        <button class='btn btn-sm btn-success editBtn'
        data-id='{$row['id']}'
        data-name='{$row['name']}'
        data-email='{$row['email']}'
        data-phone='{$row['phone']}'>Edit</button>

        <button class='btn btn-sm btn-danger deleteBtn'
        data-id='{$row['id']}'>Delete</button>
    </td>
    </tr>";
}

$count = $conn->query("SELECT COUNT(*) as t FROM students")->fetch_assoc();

echo json_encode([
    "table"=>$output ?: "<tr><td colspan='5'>No Data</td></tr>",
    "count"=>$count['t']
]);
?>