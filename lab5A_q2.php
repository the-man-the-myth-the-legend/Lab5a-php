<?php
$students = [
     [
	     'name' => 'Alice',
		 'program' => 'BIP',
		 'age' => 21
	 ],
	 
	 [
	    'name' => 'Bob',
		'program' => 'BIS',
		'age' => 20
	 ],
	 
	 [
	    'name' => 'Raju',
		'program' => 'BIT',
		'age' => 22
	 ]
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Question 2 </title>
</head>
<body>
<table border="1">

<tr>
     <th>Name</th>
	 <th>Program</th>
	 <th>Age</th>
	 
</tr>


<?php foreach ($students as $students) { ?>
  <tr>
      <td><?php echo $students['name']; ?></td>
	  <td><?php echo $students['program']; ?></td>
	  <td><?php echo $students['age']; ?></td>
  </tr>
<?php } ?>



</table>
</body>
</html>
