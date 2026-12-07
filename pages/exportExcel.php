<?php
  session_start();
  if(isset($_SESSION['library_admin']) ){

    if(time()>$_SESSION['expire']){ //if the page is inactive for 30 minutes
        session_destroy(); // destroy session. 
    }else {        
        $_SESSION['expire'] =time()+3600; // update 'login_time' to the last time a page containing this code was accessed.
    }
    
    include '../classes/class.php';
    $page=new Page();
    $booki=new Book();
    $useri=new User();
    $loani=new Loan();

    $tablename=$_POST['dbtableExcel'];
    
    $columns= array_keys($pdo->query("SELECT * FROM $tablename LIMIT 1")->fetch(PDO::FETCH_ASSOC));
    
    
    $results=$pdo->query("SELECT * FROM $tablename")->fetchAll(PDO::FETCH_ASSOC);
    
    echo '<table id="xlsData">';
      //first row with column names
      echo '<tr>';
      foreach($columns as $th){
        echo '<td>'.$th.'</td>';
      }
      echo '</tr>';
      //table data
      foreach($results as $row){
        echo '<tr>';
					foreach($columns as $td){
            $row[$td] = str_replace('<p>','', $row[$td]) ;
            $row[$td] = str_replace('</p>','', $row[$td]) ;
						echo '<td>'.$row[$td].'</td>';
					}
				echo '</tr>';
        }

    echo '</table>';
  }
?>
<script src="../js/jquery.min.js"></script>
<script src="../js/table2excel.js"></script>
<script src="../js/table2csv.js"></script>
  <script>
    $("#xlsData").table2excel({
    			name: "sheet1",
    			filename: "table.xls" 
  	})
  </script>
