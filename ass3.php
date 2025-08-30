<?php 
$students = [
 [ 
    'stdNo' => '20003',
    'stdName' => 'Ahmed Ali',
    'stdEmail' => 'ahmed@gmail.com',
    'stdGAP' => 88.7
 ],
 [
    'stdNo' => '30304',
    'stdName' => 'Mona Khalid',
    'stdEmail' => 'mona@gmail.com',
    'stdGAP' => 78.5
 ],
 [
    'stdNo' => '10002',
    'stdName' => 'Bilal Hmaza',
    'stdEmail' => 'bilal@gmail.com',
    'stdGAP' => 98.7
 ],
 [
    'stdNo' => '10007',
    'stdName' => 'Mohammed Ahmed',
    'stdEmail' => 'mohamed@gmail.com',
    'stdGAP' => 98.7
 ],
 [
    'stdNo' => '10005',
    'stdName' => 'Said Ali',
    'stdEmail' => 'said@gmail.com',
    'stdGAP' => 98.7
 ],
 [
    'stdNo' =>'22023',
    'stdName' =>'Lara Omar',
    'stdEmail' => 'lara@gmail.com',
    'stdGAP' => 83.9
 ],
 ];
 ?>
 <!DOCTYPE html>
 <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <title>Students Table</title>
        <!-- Bootstrap CDN -->
         <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<style>
body { 
    font-family: 'Cairo', sans-serif;
      background: linear-gradient(135deg, #556b2f, #8f9779); /* زيتي غامق × زيتي فاتح */
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .table-container {
      background: #fff;
      padding: 25px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      width: 85%;
      max-width: 950px;
      animation: fadeIn 1s ease-in-out;
    }
    h2 {
      text-align: center;
      color: #556b2f; /* زيتي غامق */
      margin-bottom: 20px;
      font-size: 28px;
    }
    h2 i {
      color: #b5a642; /* ذهبي زيتي */
    }
    table {
      width: 100%;
      border-collapse: collapse;
      overflow: hidden;
      border-radius: 15px;
    }
    th, td {
      padding: 14px 18px;
      text-align: center;
      font-size: 16px;
    }
    th {
      background: linear-gradient(90deg, #556b2f, #6b8e23, #b5a642);
      color: #fff;
      font-weight: bold;
      letter-spacing: 1px;
    }
    tr:nth-child(even) {
      background-color: #f0f4e3; /* زيتي فاتح جداً */
    }
    tr:nth-child(odd) {
      background-color: #fafaf5; /* أبيض مخلوط زيتي */
    }
    tr:hover {
      background: #e6ecda;
      box-shadow: 0 0 10px rgba(85,107,47,0.5);
      transform: scale(1.01);
      transition: 0.3s;
    }
    td a {
      color: #6b8e23;
      text-decoration: none;
      font-weight: bold;
    }
    td a:hover {
      color: #556b2f;
      text-decoration: underline;
    }
    .footer {
      margin-top: 18px;
      text-align: center;
      font-weight: bold;
      font-size: 18px;
      color: #556b2f;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
    </style>
<body>
    <div class="table-container">
        <h2><i class="fa-solid fa-users"></i>Students Data</h2>
 <table>
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Student id </th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">GAP</th>
    </tr>
  </thead>
  <tbody>
  <?php

  $i = 1;
  foreach ($students as $value) {
     echo '<tr>';
    echo  '<th scope="row">'.$i++.'</th>';
     echo '<td>' .$value['stdNo']. '</td>';
      echo '<td>' .$value['stdName']. '</td>';
      echo '<td>'.'<a href="#">'.$value['stdEmail'].'</a>'.'</td>';
      echo '<td>'.$value['stdGAP'].'</td>';
    echo '</tr>';
  }
 ?> 
    </tbody>
    </table>
    <div class="footer">Total number of students :<?php echo count($students) ?></div>
  </div>
</body>
</html>

      

        
