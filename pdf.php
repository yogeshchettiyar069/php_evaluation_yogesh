<?php
include "db.php";
require "vendor/autoload.php";

$result = $conn -> query("select * from menu_items");
$pdf = new TCPDF();
$pdf -> AddPage();
$pdf -> SetFont('times', 'B', 12);
$pdf -> Cell('0','10','Menu Details','0','1','C');
$html = '<table border="1" cellpadding="4">
<tr>
<td>Id</td>
<td>Item</td>
<td>Description</td>
<td>Price</td>
<td>Category</td>
</tr>';
while($row = $result -> fetch_assoc()){
    $html .= '<tr>
    <td>'.$row["id"].'</td>
    <td>'.$row["item_name"].'</td>
    <td>'.$row["description"].'</td>
    <td>'.$row["price"].'</td>
    <td>'.$row["category"].'</td>
    </tr>';
}
$html .= '</table>';
$pdf -> writeHTML($html, true, false, true, false, '');
$pdf -> Output('Menu.pdf','D');
?>
